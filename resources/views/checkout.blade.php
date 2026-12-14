@include('layout.header')

@php
    $cartItems = session('cart', []);
    $total = 0;
    foreach ($cartItems as $details) {
        $total += $details['quantity'] * $details['price'];
    }
    $itemCount = array_sum(array_column($cartItems, 'quantity'));
    $couponPercent = (float) session('coupon_percent', 0);
    $discount = $couponPercent > 0 ? round($total * ($couponPercent / 100), 2) : 0;
    $payable = max(0, $total - $discount);
@endphp

<section class="border-b border-ink/5 bg-mesh py-10">
    <div class="container-store space-y-6">
        <div>
            <p class="font-display text-xs font-semibold uppercase tracking-[0.25em] text-gold-dim">Almost yours</p>
            <h1 class="mt-2 font-display text-4xl font-semibold tracking-tight">Checkout</h1>
            <p class="mt-3 text-mist">COD · Razorpay (Card / UPI / Netbanking / Wallet) · Instant booking</p>
        </div>
        @include('partials.checkout-steps', ['current' => 'checkout'])
    </div>
</section>

<section class="py-12">
    <div class="container-store">
        @if (session('success'))
            <div class="mb-6 border border-gold/40 bg-gold/10 px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(empty($cartItems))
            <div class="mx-auto max-w-xl border border-dashed border-ink/15 bg-white px-6 py-16 text-center">
                <p class="font-display text-2xl font-semibold">Nothing to checkout</p>
                <p class="mt-3 text-mist">Add jewelry to your cart first.</p>
                <a href="{{ route('products') }}" class="btn-gold mt-8">Browse jewelry</a>
            </div>
        @else
            <form id="checkout-form" action="{{ route('checkout.process') }}" method="POST" class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_24rem]">
                @csrf

                <div class="space-y-6">
                    <div class="border border-ink/8 bg-white p-6 sm:p-8">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="font-display text-2xl font-semibold">Contact</h2>
                            @guest
                                <a href="{{ route('login') }}" class="text-sm text-gold-dim hover:underline">Already have an account? Login</a>
                            @endguest
                        </div>
                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            <label class="block text-sm sm:col-span-2">
                                <span class="text-mist">Email *</span>
                                <input type="email" name="email" value="{{ auth()->user()->email ?? old('email') }}" required class="input-store mt-1" placeholder="you@example.com">
                            </label>
                            <label class="block text-sm sm:col-span-2">
                                <span class="text-mist">Phone *</span>
                                <input type="text" name="phone" value="{{ auth()->user()->phone ?? old('phone') }}" required class="input-store mt-1" placeholder="+91">
                            </label>
                        </div>
                    </div>

                    <div class="border border-ink/8 bg-white p-6 sm:p-8">
                        <h2 class="font-display text-2xl font-semibold">Shipping address</h2>
                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            <label class="block text-sm">
                                <span class="text-mist">First name *</span>
                                <input type="text" name="first_name" value="{{ old('first_name', explode(' ', auth()->user()->name ?? '')[0] ?? '') }}" required class="input-store mt-1">
                            </label>
                            <label class="block text-sm">
                                <span class="text-mist">Last name *</span>
                                <input type="text" name="last_name" value="{{ old('last_name', explode(' ', auth()->user()->name ?? '', 2)[1] ?? '') }}" required class="input-store mt-1">
                            </label>
                            <label class="block text-sm sm:col-span-2">
                                <span class="text-mist">Street address *</span>
                                <input type="text" name="street_address" value="{{ old('street_address') }}" required class="input-store mt-1" placeholder="House number and street name">
                            </label>
                            <label class="block text-sm sm:col-span-2">
                                <span class="text-mist">Apartment, suite (optional)</span>
                                <input type="text" name="apartment" value="{{ old('apartment') }}" class="input-store mt-1">
                            </label>
                            <label class="block text-sm">
                                <span class="text-mist">Town / City *</span>
                                <input type="text" name="city" value="{{ old('city') }}" required class="input-store mt-1">
                            </label>
                            <label class="block text-sm">
                                <span class="text-mist">State *</span>
                                <input type="text" name="state" value="{{ old('state') }}" required class="input-store mt-1">
                            </label>
                            <label class="block text-sm">
                                <span class="text-mist">PIN / ZIP</span>
                                <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="input-store mt-1">
                            </label>
                            <label class="block text-sm">
                                <span class="text-mist">Country *</span>
                                <select name="country" required class="input-store mt-1">
                                    <option value="India" {{ old('country', 'India') == 'India' ? 'selected' : '' }}>India</option>
                                    <option value="USA" {{ old('country') == 'USA' ? 'selected' : '' }}>USA</option>
                                    <option value="UK" {{ old('country') == 'UK' ? 'selected' : '' }}>UK</option>
                                </select>
                            </label>
                        </div>
                    </div>

                    <div class="border border-ink/8 bg-white p-6 sm:p-8">
                        <h2 class="font-display text-2xl font-semibold">Delivery & notes</h2>
                        <div class="mt-5 space-y-4">
                            <label class="flex cursor-pointer items-start gap-3 border border-ink/10 p-4 has-[:checked]:border-gold has-[:checked]:bg-gold/5">
                                <input type="radio" name="shipping_method" value="standard" checked class="mt-1 accent-gold">
                                <span>
                                    <span class="block font-display text-sm font-semibold">Standard delivery — Free</span>
                                    <span class="mt-1 block text-sm text-mist">7–10 business days across India</span>
                                </span>
                            </label>
                            <label class="flex cursor-pointer items-start gap-3 border border-ink/10 p-4 has-[:checked]:border-gold has-[:checked]:bg-gold/5">
                                <input type="radio" name="shipping_method" value="express" class="mt-1 accent-gold">
                                <span>
                                    <span class="block font-display text-sm font-semibold">Express delivery — ₹499</span>
                                    <span class="mt-1 block text-sm text-mist">3–5 business days (metro cities)</span>
                                </span>
                            </label>
                            <label class="block text-sm">
                                <span class="text-mist">Order notes (optional)</span>
                                <textarea name="order_notes" rows="3" class="input-store mt-1" placeholder="Gift message, delivery instructions…">{{ old('order_notes') }}</textarea>
                            </label>
                        </div>
                    </div>

                    <div class="border border-ink/8 bg-white p-6 sm:p-8">
                        <h2 class="font-display text-2xl font-semibold">Payment</h2>
                        @unless($razorpayConfigured)
                            <p class="mt-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-900">
                                Razorpay keys are not set yet — online methods need <code class="font-mono text-xs">RAZORPAY_KEY_ID</code> / <code class="font-mono text-xs">RAZORPAY_KEY_SECRET</code> in <code class="font-mono text-xs">.env</code>. COD still works.
                            </p>
                        @endunless
                        <div class="mt-5 space-y-3">
                            <label class="flex cursor-pointer items-start gap-3 border border-ink/10 p-4 has-[:checked]:border-emerald-400 has-[:checked]:bg-emerald-50/60">
                                <input id="payment_cod" type="radio" name="payment_method" value="cash_on_delivery" required checked class="mt-1 accent-gold">
                                <span class="flex min-w-0 flex-1 items-start gap-3">
                                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" /></svg>
                                    </span>
                                    <span>
                                        <span class="block font-display text-sm font-semibold">Cash on delivery</span>
                                        <span class="mt-1 block text-sm text-mist">Book now, pay when your jewelry arrives</span>
                                    </span>
                                </span>
                            </label>

                            @foreach ([
                                'card' => ['Card', 'Visa, Mastercard, RuPay via Razorpay', 'bg-sky-100 text-sky-700', 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z'],
                                'upi' => ['UPI', 'GPay, PhonePe, Paytm & more', 'bg-violet-100 text-violet-700', 'M7.5 7.5h9v9h-9v-9z'],
                                'netbanking' => ['Netbanking', 'All major Indian banks', 'bg-amber-100 text-amber-800', 'M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.069 48.069 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z'],
                                'wallet' => ['Wallet', 'Paytm, PhonePe & other wallets', 'bg-rose-100 text-rose-700', 'M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3'],
                            ] as $value => [$title, $hint, $tone, $path])
                                <label class="flex cursor-pointer items-start gap-3 border border-ink/10 p-4 has-[:checked]:border-gold has-[:checked]:bg-gold/5 {{ $razorpayConfigured ? '' : 'opacity-60' }}">
                                    <input type="radio" name="payment_method" value="{{ $value }}" @disabled(! $razorpayConfigured) class="mt-1 accent-gold">
                                    <span class="flex min-w-0 flex-1 items-start gap-3">
                                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $tone }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" /></svg>
                                        </span>
                                        <span>
                                            <span class="block font-display text-sm font-semibold">{{ $title }}</span>
                                            <span class="mt-1 block text-sm text-mist">{{ $hint }}</span>
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        <label class="mt-6 flex items-start gap-3 text-sm text-mist">
                            <input type="checkbox" name="terms" value="1" required class="mt-1 accent-gold">
                            <span>I agree to the terms of sale and confirm my shipping details are correct.</span>
                        </label>
                    </div>
                </div>

                <aside class="space-y-5 lg:sticky lg:top-28 lg:self-start">
                    <div class="border border-ink/8 bg-white p-6">
                        <div class="flex items-center justify-between">
                            <h2 class="font-display text-xl font-semibold">Order summary</h2>
                            <a href="{{ route('cart.index') }}" class="text-xs text-gold-dim hover:underline">Edit cart</a>
                        </div>

                        <ul class="mt-5 max-h-72 space-y-4 overflow-y-auto">
                            @foreach($cartItems as $id => $details)
                                @php $line = $details['quantity'] * $details['price']; @endphp
                                <li class="flex gap-3">
                                    <div class="relative h-16 w-14 shrink-0 overflow-hidden bg-stone">
                                        <img src="{{ \App\Support\ProductImage::url((int) $id, $details['image'] ?? null) }}" alt="" class="h-full w-full object-cover" referrerpolicy="no-referrer">
                                        <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-ink px-1 text-[10px] text-white">{{ $details['quantity'] }}</span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium">{{ $details['name'] }}</p>
                                        <p class="mt-1 text-sm font-semibold">₹{{ number_format($line, 2) }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-5 space-y-3 border-t border-ink/10 pt-4 text-sm">
                            <div class="flex justify-between">
                                <span class="text-mist">Subtotal ({{ $itemCount }} items)</span>
                                <span>₹{{ number_format($total, 2) }}</span>
                            </div>
                            @if($discount > 0)
                                <div class="flex justify-between text-emerald-700">
                                    <span>Promo ({{ session('coupon_code') }})</span>
                                    <span>−₹{{ number_format($discount, 2) }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between">
                                <span class="text-mist">Shipping</span>
                                <span id="shipping-label" class="text-emerald-700">Free</span>
                            </div>
                            <div class="flex justify-between border-t border-ink/10 pt-3 font-display text-lg font-semibold">
                                <span>Total</span>
                                <span id="payable-total">₹{{ number_format($payable, 2) }}</span>
                            </div>
                        </div>

                        <button type="submit" id="place-order-btn" class="btn-gold mt-6 w-full">
                            Place order &amp; book
                        </button>
                        <p id="checkout-status" class="mt-3 hidden text-center text-sm text-mist"></p>
                        <p class="mt-3 text-center text-xs text-mist">Stock reserved with row-level locking · Payments via Razorpay</p>
                    </div>

                    @include('partials.store-trust')
                </aside>
            </form>
        @endif
    </div>
</section>

@if(!empty($cartItems))
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(() => {
    const form = document.getElementById('checkout-form');
    const btn = document.getElementById('place-order-btn');
    const statusEl = document.getElementById('checkout-status');
    const payableEl = document.getElementById('payable-total');
    const shippingLabel = document.getElementById('shipping-label');
    const basePayable = {{ $payable }};
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    const setBusy = (busy, message = '') => {
        btn.disabled = busy;
        btn.classList.toggle('opacity-70', busy);
        btn.textContent = busy ? 'Processing…' : 'Place order & book';
        if (message) {
            statusEl.textContent = message;
            statusEl.classList.remove('hidden');
        } else {
            statusEl.classList.add('hidden');
        }
    };

    const updateShipping = () => {
        const express = form.querySelector('input[name="shipping_method"]:checked')?.value === 'express';
        const ship = express ? 499 : 0;
        shippingLabel.textContent = express ? '₹499' : 'Free';
        shippingLabel.classList.toggle('text-emerald-700', !express);
        payableEl.textContent = '₹' + (basePayable + ship).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    };

    form.querySelectorAll('input[name="shipping_method"]').forEach((el) => el.addEventListener('change', updateShipping));
    updateShipping();

    const razorpayDisplayConfig = (method) => ({
        display: {
            blocks: {
                preferred: {
                    name: 'Pay using ' + method.toUpperCase(),
                    instruments: [{ method }],
                },
            },
            sequence: ['block.preferred'],
            preferences: { show_default_blocks: false },
        },
    });

    const openRazorpay = async (payload) => {
        const options = {
            key: payload.razorpay.key,
            amount: payload.razorpay.amount,
            currency: payload.razorpay.currency,
            name: payload.razorpay.name,
            description: payload.razorpay.description,
            order_id: payload.razorpay.order_id,
            prefill: payload.razorpay.prefill,
            notes: payload.razorpay.notes,
            theme: payload.razorpay.theme,
            method: payload.razorpay.method,
            config: razorpayDisplayConfig(form.querySelector('input[name="payment_method"]:checked').value),
            handler: async function (response) {
                setBusy(true, 'Confirming payment…');
                try {
                    const verifyRes = await fetch(payload.verify_url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({
                            order_id: payload.order_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_signature: response.razorpay_signature,
                        }),
                    });
                    const data = await verifyRes.json();
                    if (!verifyRes.ok || !data.ok) {
                        throw new Error(data.message || 'Payment verification failed');
                    }
                    window.location.href = data.redirect;
                } catch (err) {
                    setBusy(false, err.message || 'Payment verification failed');
                }
            },
            modal: {
                ondismiss: async function () {
                    try {
                        await fetch(payload.cancel_url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ order_id: payload.order_id }),
                        });
                    } catch (_) {}
                    setBusy(false, 'Payment cancelled. You can try again.');
                },
            },
        };

        const rzp = new Razorpay(options);
        rzp.on('payment.failed', function (response) {
            setBusy(false, response.error?.description || 'Payment failed');
            fetch(payload.cancel_url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ order_id: payload.order_id }),
            }).catch(() => {});
        });
        rzp.open();
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        setBusy(true, 'Creating booking…');

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf,
                },
                body: new FormData(form),
            });

            const data = await res.json().catch(() => ({}));

            if (!res.ok || !data.ok) {
                if (res.status === 422 && data.errors) {
                    const first = Object.values(data.errors).flat()[0];
                    throw new Error(first || data.message || 'Validation failed');
                }
                throw new Error(data.message || 'Could not place order');
            }

            if (data.mode === 'cod') {
                window.location.href = data.redirect;
                return;
            }

            setBusy(true, 'Opening Razorpay…');
            await openRazorpay(data);
        } catch (err) {
            setBusy(false, err.message || 'Checkout failed');
        }
    });
})();
</script>
@endif

@include('layout.footer')
