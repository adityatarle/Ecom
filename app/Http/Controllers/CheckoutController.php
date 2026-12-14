<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderCheckoutService;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(
        private OrderCheckoutService $checkoutService,
        private RazorpayService $razorpay
    ) {
    }

    public function checkout()
    {
        $cart = session('cart', []);
        $cartTotal = session('cart_total', 0);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout', [
            'cart' => $cart,
            'cartTotal' => $cartTotal,
            'razorpayConfigured' => $this->razorpay->configured(),
            'razorpayKey' => $this->razorpay->configured() ? $this->razorpay->keyId() : null,
        ]);
    }

    public function placeOrder(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return $this->checkoutResponse($request, [
                'ok' => false,
                'message' => 'Your cart is empty.',
            ], 422, redirect()->route('cart.index')->with('error', 'Your cart is empty.'));
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:30',
            'street_address' => 'required|string|max:500',
            'apartment' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'shipping_method' => 'required|in:standard,express',
            'order_notes' => 'nullable|string|max:1000',
            'payment_method' => 'required|in:cash_on_delivery,card,upi,netbanking,wallet',
            'terms' => 'accepted',
        ]);

        try {
            $order = $this->checkoutService->createOrder($cart, $validated, (int) Auth::id());
        } catch (ValidationException $e) {
            throw $e;
        } catch (RuntimeException $e) {
            return $this->checkoutResponse($request, [
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422, back()->withInput()->with('error', $e->getMessage()));
        } catch (Throwable $e) {
            report($e);

            return $this->checkoutResponse($request, [
                'ok' => false,
                'message' => 'Could not place order. Please try again.',
            ], 500, back()->withInput()->with('error', 'Could not place order. Please try again.'));
        }

        if ($validated['payment_method'] === 'cash_on_delivery') {
            session()->forget(['cart', 'cart_total', 'cart_backup', 'coupon_code', 'coupon_percent']);

            return $this->checkoutResponse($request, [
                'ok' => true,
                'mode' => 'cod',
                'redirect' => route('orders.booking', $order->id),
                'booking_number' => $order->booking_number,
            ], 200, redirect()
                ->route('orders.booking', $order->id)
                ->with('success', 'Booking confirmed! Pay cash on delivery.'));
        }

        // Keep cart until Razorpay payment is verified; stock is already reserved.
        session()->put('pending_order_id', $order->id);

        return $this->checkoutResponse($request, [
            'ok' => true,
            'mode' => 'razorpay',
            'order_id' => $order->id,
            'booking_number' => $order->booking_number,
            'razorpay' => [
                'key' => $this->razorpay->keyId(),
                'amount' => (int) round($order->total_price * 100),
                'currency' => 'INR',
                'name' => 'SK Ornaments',
                'description' => 'Booking '.$order->booking_number,
                'order_id' => $order->razorpay_order_id,
                'prefill' => [
                    'name' => trim($order->first_name.' '.$order->last_name),
                    'email' => $order->email,
                    'contact' => $order->phone,
                ],
                'notes' => [
                    'booking_number' => $order->booking_number,
                    'payment_method' => $order->payment_method,
                ],
                'theme' => [
                    'color' => '#C6A75E',
                ],
                'method' => $this->razorpayMethodFlags($order->payment_method),
            ],
            'verify_url' => route('checkout.razorpay.verify'),
            'cancel_url' => route('checkout.razorpay.cancel'),
        ]);
    }

    public function verifyRazorpay(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $order = Order::where('id', $validated['order_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->razorpay_order_id !== $validated['razorpay_order_id']) {
            return response()->json(['ok' => false, 'message' => 'Order mismatch.'], 422);
        }

        try {
            $order = $this->checkoutService->confirmRazorpayPayment(
                $order,
                $validated['razorpay_payment_id'],
                $validated['razorpay_signature']
            );
        } catch (ValidationException $e) {
            return response()->json([
                'ok' => false,
                'message' => collect($e->errors())->flatten()->first() ?? 'Payment verification failed.',
            ], 422);
        }

        session()->forget(['cart', 'cart_total', 'cart_backup', 'coupon_code', 'coupon_percent', 'pending_order_id']);

        return response()->json([
            'ok' => true,
            'redirect' => route('orders.booking', $order->id),
            'booking_number' => $order->booking_number,
        ]);
    }

    public function cancelRazorpay(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
        ]);

        $order = Order::where('id', $validated['order_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $this->checkoutService->cancelUnpaidAndRestock($order);
        session()->forget(['pending_order_id']);

        return response()->json([
            'ok' => true,
            'message' => 'Payment cancelled. Stock has been released.',
        ]);
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string|max:50',
        ]);

        $code = strtoupper(trim($request->coupon_code));
        $validCoupons = [
            'SK10' => 10,
            'JAIPUR15' => 15,
            'WELCOME5' => 5,
        ];

        if (! isset($validCoupons[$code])) {
            return back()->with('error', 'Invalid promo code. Try SK10, JAIPUR15, or WELCOME5.');
        }

        session([
            'coupon_code' => $code,
            'coupon_percent' => $validCoupons[$code],
        ]);

        return back()->with('success', "Promo code {$code} applied ({$validCoupons[$code]}% off).");
    }

    public function showOrder($orderId)
    {
        $order = Order::where('id', $orderId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('order_details', compact('order'));
    }

    public function booking($orderId)
    {
        $order = Order::where('id', $orderId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('orders.booking', compact('order'));
    }

    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();

        return view('orders.index', compact('orders'));
    }

    /**
     * @return array<string, bool>
     */
    private function razorpayMethodFlags(string $method): array
    {
        $all = [
            'card' => false,
            'upi' => false,
            'netbanking' => false,
            'wallet' => false,
        ];

        if (isset($all[$method])) {
            $all[$method] = true;
        }

        return $all;
    }

    private function checkoutResponse(Request $request, array $json, int $status, $redirect)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($json, $status);
        }

        return $redirect;
    }
}
