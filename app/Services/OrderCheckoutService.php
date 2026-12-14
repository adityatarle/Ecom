<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class OrderCheckoutService
{
    public function __construct(private RazorpayService $razorpay)
    {
    }

    /**
     * Create an order with row-level stock locking to prevent overselling.
     *
     * @param  array<int, array{name:string,price:float|int|string,quantity:int,image?:string|null}>  $cart
     * @param  array<string, mixed>  $payload
     */
    public function createOrder(array $cart, array $payload, int $userId): Order
    {
        if (empty($cart)) {
            throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
        }

        return DB::transaction(function () use ($cart, $payload, $userId) {
            $lineItems = [];
            $subtotal = 0.0;

            // Lock products in stable ID order to reduce deadlock risk.
            $productIds = collect(array_keys($cart))->map(fn ($id) => (int) $id)->sort()->values();

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($cart as $productId => $item) {
                $id = (int) $productId;
                $qty = (int) ($item['quantity'] ?? 0);
                $product = $products->get($id);

                if (! $product || $qty < 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'One or more cart items are invalid.',
                    ]);
                }

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'stock' => "Only {$product->stock} left in stock for {$product->name}.",
                    ]);
                }

                $unitPrice = (float) $product->price;
                $lineTotal = $unitPrice * $qty;
                $subtotal += $lineTotal;

                $lineItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $qty,
                    'price' => $unitPrice,
                    'image' => $item['image'] ?? null,
                ];

                // Reserve inventory inside the same locked transaction.
                $product->decrement('stock', $qty);
            }

            $shippingMethod = $payload['shipping_method'] ?? 'standard';
            $shippingAmount = $shippingMethod === 'express' ? 499.0 : 0.0;

            $couponCode = session('coupon_code');
            $couponPercent = (float) session('coupon_percent', 0);
            $discountAmount = $couponPercent > 0
                ? round($subtotal * ($couponPercent / 100), 2)
                : 0.0;

            $total = max(0, round($subtotal - $discountAmount + $shippingAmount, 2));
            $paymentMethod = $payload['payment_method'];
            $isCod = $paymentMethod === 'cash_on_delivery';

            $order = Order::create([
                'user_id' => $userId,
                'booking_number' => $this->generateBookingNumber(),
                'products' => collect($lineItems)->mapWithKeys(fn ($row) => [
                    $row['product_id'] => [
                        'name' => $row['product_name'],
                        'price' => $row['price'],
                        'quantity' => $row['quantity'],
                        'image' => $row['image'],
                    ],
                ])->all(),
                'total_price' => $total,
                'discount_amount' => $discountAmount,
                'coupon_code' => $couponCode,
                'status' => $isCod ? 'booked' : 'awaiting_payment',
                'payment_status' => $isCod ? 'cod_pending' : 'pending',
                'first_name' => $payload['first_name'],
                'last_name' => $payload['last_name'],
                'email' => $payload['email'],
                'phone' => $payload['phone'],
                'street_address' => $payload['street_address'],
                'apartment' => $payload['apartment'] ?? null,
                'city' => $payload['city'],
                'state' => $payload['state'],
                'country' => $payload['country'],
                'postal_code' => $payload['postal_code'] ?? null,
                'payment_method' => $paymentMethod,
                'shipping_method' => $shippingMethod,
                'shipping_amount' => $shippingAmount,
                'order_notes' => $payload['order_notes'] ?? null,
            ]);

            foreach ($lineItems as $row) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $row['product_id'],
                    'product_name' => $row['product_name'],
                    'quantity' => $row['quantity'],
                    'price' => $row['price'],
                ]);
            }

            if (! $isCod) {
                if (! $this->razorpay->configured()) {
                    throw new RuntimeException('Online payments require Razorpay keys in .env (RAZORPAY_KEY_ID / RAZORPAY_KEY_SECRET). Use COD meanwhile.');
                }

                $rzOrder = $this->razorpay->createOrder(
                    (int) round($total * 100),
                    'booking_'.$order->booking_number,
                    [
                        'booking_number' => $order->booking_number,
                        'order_id' => (string) $order->id,
                        'payment_method' => $paymentMethod,
                    ]
                );

                $order->update([
                    'razorpay_order_id' => $rzOrder['id'],
                ]);
            }

            return $order->fresh();
        });
    }

    public function confirmRazorpayPayment(Order $order, string $paymentId, string $signature): Order
    {
        if ($order->payment_status === 'paid') {
            return $order;
        }

        if (! $order->razorpay_order_id) {
            throw ValidationException::withMessages(['payment' => 'Missing Razorpay order for this booking.']);
        }

        if (! $this->razorpay->verifyPaymentSignature($order->razorpay_order_id, $paymentId, $signature)) {
            throw ValidationException::withMessages(['payment' => 'Payment signature verification failed.']);
        }

        $order->update([
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
            'payment_status' => 'paid',
            'status' => 'booked',
            'paid_at' => now(),
        ]);

        return $order->fresh();
    }

    public function cancelUnpaidAndRestock(Order $order): void
    {
        if (in_array($order->payment_status, ['paid', 'cod_pending'], true)) {
            return;
        }

        DB::transaction(function () use ($order) {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->first();
            if (! $locked || in_array($locked->payment_status, ['paid', 'cod_pending', 'cancelled'], true)) {
                return;
            }

            $items = OrderItem::query()->where('order_id', $locked->id)->get();
            $productIds = $items->pluck('product_id')->sort()->values();

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {
                if ($product = $products->get($item->product_id)) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $locked->update([
                'status' => 'cancelled',
                'payment_status' => 'failed',
            ]);
        });
    }

    private function generateBookingNumber(): string
    {
        do {
            $number = 'SK-'.now()->format('ymd').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        } while (Order::where('booking_number', $number)->exists());

        return $number;
    }
}
