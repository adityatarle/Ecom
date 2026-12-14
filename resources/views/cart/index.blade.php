@include('layout.header')

@php
    $recommended = \App\Models\Product::with(['images', 'category'])->inRandomOrder()->take(4)->get();
    $itemCount = !empty($cart) ? array_sum(array_column($cart, 'quantity')) : 0;
@endphp

<section class="border-b border-ink/5 bg-mesh py-10">
    <div class="container-store space-y-6">
        <div>
            <p class="font-display text-xs font-semibold uppercase tracking-[0.25em] text-gold-dim">Your bag</p>
            <h1 class="mt-2 font-display text-4xl font-semibold tracking-tight">Shopping cart</h1>
            <p class="mt-3 text-mist">{{ $itemCount }} {{ Str::plural('item', $itemCount) }} ready for checkout</p>
        </div>
        @include('partials.checkout-steps', ['current' => 'cart'])
    </div>
</section>

<section class="py-12">
    <div class="container-store">
        @if(session('success'))
            <div class="mb-6 border border-gold/40 bg-gold/10 px-4 py-3 text-sm text-ink">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-6 border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        @if(!empty($cart) && count($cart) > 0)
            @php
                $total = 0;
                $couponPercent = (int) session('coupon_percent', 0);
            @endphp

            <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_22rem] xl:grid-cols-[minmax(0,1fr)_24rem]">
                <div class="space-y-4">
                    <div class="hidden items-center justify-between border-b border-ink/10 pb-3 text-xs uppercase tracking-[0.15em] text-mist sm:flex">
                        <span>Product</span>
                        <div class="grid w-[18rem] grid-cols-3 text-center">
                            <span>Price</span>
                            <span>Qty</span>
                            <span>Total</span>
                        </div>
                    </div>

                    @foreach($cart as $id => $details)
                        @php $subtotal = $details['quantity'] * $details['price']; $total += $subtotal; @endphp
                        <article class="border border-ink/8 bg-white p-4 sm:p-5">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex min-w-0 flex-1 gap-4">
                                    <a href="{{ route('product.details', $id) }}" class="h-28 w-24 shrink-0 overflow-hidden bg-stone">
                                        <img src="{{ \App\Support\ProductImage::url((int) $id, $details['image'] ?? null) }}" alt="{{ $details['name'] }}" class="h-full w-full object-cover" referrerpolicy="no-referrer">
                                    </a>
                                    <div class="min-w-0">
                                        <a href="{{ route('product.details', $id) }}" class="product-card-title block hover:text-gold-dim">{{ $details['name'] }}</a>
                                        <p class="mt-2 text-sm text-mist">Hallmarked jewelry · Ships in 7–10 days</p>
                                        <p class="mt-1 text-sm text-emerald-700">In stock</p>
                                        <a href="{{ route('cart.remove', $id) }}" class="mt-3 inline-block text-sm text-mist underline-offset-2 hover:text-ink hover:underline">Remove</a>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 items-center gap-3 sm:w-[18rem] sm:text-center">
                                    <div>
                                        <p class="text-xs uppercase tracking-wide text-mist sm:hidden">Price</p>
                                        <p class="font-medium">₹{{ number_format($details['price'], 2) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs uppercase tracking-wide text-mist sm:hidden">Qty</p>
                                        <div class="inline-flex items-center border border-ink/10">
                                            <a href="{{ route('cart.decrease', $id) }}" class="px-3 py-2 hover:bg-stone" aria-label="Decrease quantity">−</a>
                                            <span class="min-w-[2rem] text-center text-sm font-semibold">{{ $details['quantity'] }}</span>
                                            <a href="{{ route('cart.increase', $id) }}" class="px-3 py-2 hover:bg-stone" aria-label="Increase quantity">+</a>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-xs uppercase tracking-wide text-mist sm:hidden">Total</p>
                                        <p class="font-display font-semibold">₹{{ number_format($subtotal, 2) }}</p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <a href="{{ route('products') }}" class="btn-ghost">← Continue shopping</a>
                        <a href="{{ route('wishlist.index') }}" class="text-sm font-medium text-gold-dim hover:underline">View wishlist</a>
                    </div>
                </div>

                <aside class="space-y-5 lg:sticky lg:top-28 lg:self-start">
                    <div class="border border-ink/8 bg-white p-6">
                        <h2 class="font-display text-xl font-semibold">Order summary</h2>

                        <div class="mt-5 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-mist">Subtotal ({{ $itemCount }} items)</span>
                                <span>₹{{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-mist">Shipping</span>
                                <span class="text-emerald-700">Free</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-mist">Estimated tax</span>
                                <span>Included</span>
                            </div>
                            @if($couponPercent > 0)
                                @php $discount = $total * ($couponPercent / 100); @endphp
                                <div class="flex justify-between text-emerald-700">
                                    <span>Promo ({{ session('coupon_code') }})</span>
                                    <span>−₹{{ number_format($discount, 2) }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between border-t border-ink/10 pt-3 font-display text-lg font-semibold">
                                <span>Total</span>
                                <span>₹{{ number_format($total - ($total * ($couponPercent / 100)), 2) }}</span>
                            </div>
                        </div>

                        <div class="mt-5 rounded-sm bg-stone-soft p-3 text-xs text-mist">
                            Free shipping unlocked · Estimated delivery in <span class="font-semibold text-ink">7–10 business days</span>
                        </div>

                        <form method="POST" action="{{ route('apply.coupon') }}" class="mt-5 space-y-2">
                            @csrf
                            <label class="block text-xs font-semibold uppercase tracking-[0.15em] text-mist">Promo code</label>
                            <div class="flex gap-2">
                                <input type="text" name="coupon_code" placeholder="Enter code" class="input-store !py-2.5 text-sm">
                                <button type="submit" class="btn-ghost shrink-0 !px-4 !py-2.5 text-xs">Apply</button>
                            </div>
                        </form>

                        <a href="{{ route('checkout') }}" class="btn-gold mt-6 w-full">Proceed to checkout</a>
                        <p class="mt-3 text-center text-xs text-mist">Secure checkout · COD & online payments available</p>
                    </div>

                    @include('partials.store-trust')
                </aside>
            </div>

            @if($recommended->count())
                <section class="mt-16 border-t border-ink/5 pt-12">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <h2 class="section-title">You may also like</h2>
                            <p class="section-copy">Complete the look with these pieces.</p>
                        </div>
                        <a href="{{ route('products') }}" class="nav-link text-gold-dim">Shop all →</a>
                    </div>
                    <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach($recommended as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                </section>
            @endif
        @else
            <div class="mx-auto max-w-xl border border-dashed border-ink/15 bg-white px-6 py-16 text-center">
                <p class="font-display text-2xl font-semibold">Your cart is empty</p>
                <p class="mt-3 text-mist">Discover rings, necklaces, and heirloom sets from the atelier.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('products') }}" class="btn-gold">Browse jewelry</a>
                    <a href="{{ route('wishlist.index') }}" class="btn-ghost">View wishlist</a>
                </div>
            </div>

            @if($recommended->count())
                <section class="mt-16">
                    <h2 class="section-title text-center">Start with these</h2>
                    <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach($recommended as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                </section>
            @endif
        @endif
    </div>
</section>

@include('layout.footer')
