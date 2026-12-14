<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\ProductImage;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $product = Product::with('images')->find($request->product_id);

        if (! $product) {
            return response()->json(['status' => 'error', 'message' => 'Product not found!']);
        }

        $cart = session()->get('cart', []);
        $currentQty = isset($cart[$product->id]) ? (int) $cart[$product->id]['quantity'] : 0;
        $nextQty = $currentQty + 1;

        if ($product->stock < $nextQty) {
            return response()->json([
                'status' => 'error',
                'message' => $product->stock < 1
                    ? 'Out of stock'
                    : "Only {$product->stock} left in stock",
            ]);
        }

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $nextQty;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => ProductImage::url($product->id, $product->images->first()->image_path ?? null),
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return response()->json(['status' => 'success', 'message' => 'Added to cart!', 'cart_count' => count($cart)]);
    }

    public function cart()
    {
        $cart = session()->get('cart', []);

        return view('cart.index', compact('cart'));
    }

    public function increaseQuantity($id)
    {
        $cart = session()->get('cart', []);
        if (! isset($cart[$id])) {
            return redirect()->route('cart.index')->with('error', 'Product not found in cart.');
        }

        $product = Product::find($id);
        $nextQty = (int) $cart[$id]['quantity'] + 1;

        if (! $product || $product->stock < $nextQty) {
            return redirect()->route('cart.index')->with(
                'error',
                $product ? "Only {$product->stock} left in stock." : 'Product not found.'
            );
        }

        $cart[$id]['quantity'] = $nextQty;
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Quantity increased!');
    }

    public function decreaseQuantity($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity']--;
                session()->put('cart', $cart);

                return redirect()->route('cart.index')->with('success', 'Quantity decreased!');
            }

            return redirect()->route('cart.index')->with('warning', 'Quantity cannot be less than 1. Remove the item if you want to delete it.');
        }

        return redirect()->route('cart.index')->with('error', 'Product not found in cart.');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);

            return redirect()->route('cart.index')->with('success', 'Product removed from cart!');
        }

        return redirect()->route('cart.index')->with('error', 'Product not found in cart.');
    }
}
