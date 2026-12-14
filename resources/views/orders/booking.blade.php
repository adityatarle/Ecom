@include('layout.header')

@php
    $products = is_array($order->products) ? $order->products : (json_decode($order->products, true) ?: []);
@endphp

<section class="relative overflow-hidden border-b border-ink/5 bg-gradient-to-br from-[#f0fff4] via-stone-soft to-[#eef6ff] py-12">
    <div class="pointer-events-none absolute -right-10 top-0 h-40 w-40 rounded-full bg-emerald-200/50 blur-3xl"></div>
    <div class="container-store relative">
        @include('partials.checkout-steps', ['current' => 'done'])
        <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="inline-flex items-center gap-2 font-display text-xs font-semibold uppercase tracking-[0.25em] text-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Booking confirmed
                </p>
                <h1 class="mt-2 font-display text-4xl font-semibold tracking-tight">{{ $order->booking_number ?? 'Order #'.$order->id }}</h1>
                <p class="mt-3 text-mist">Placed {{ $order->created_at->format('d M Y, h:i A') }} · {{ $order->paymentLabel() }}</p>
            </div>
            <div class="rounded-2xl border border-emerald-200 bg-white px-5 py-4 shadow-sm">
                <p class="text-xs uppercase tracking-[0.15em] text-mist">Payment</p>
                <p class="mt-1 font-display text-lg font-semibold text-emerald-800">{{ $order->paymentStatusLabel() }}</p>
            </div>
        </div>
    </div>
</section>

<section class="py-12">
    <div class="container-store grid gap-8 lg:grid-cols-[minmax(0,1fr)_22rem]">
        <div class="space-y-6">
            <div class="rounded-2xl border border-ink/8 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="font-display text-xl font-semibold">Booking summary</h2>
                <dl class="mt-5 grid gap-4 sm:grid-cols-2 text-sm">
                    <div>
                        <dt class="text-mist">Booking number</dt>
                        <dd class="mt-1 font-semibold">{{ $order->booking_number ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-mist">Order ID</dt>
                        <dd class="mt-1 font-semibold">#{{ $order->id }}</dd>
                    </div>
                    <div>
                        <dt class="text-mist">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex rounded-md bg-emerald-100 px-2 py-1 text-xs font-semibold uppercase tracking-wide text-emerald-800">{{ $order->status }}</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-mist">Payment method</dt>
                        <dd class="mt-1 font-semibold">{{ $order->paymentLabel() }}</dd>
                    </div>
                    @if($order->razorpay_payment_id)
                        <div class="sm:col-span-2">
                            <dt class="text-mist">Razorpay payment ID</dt>
                            <dd class="mt-1 font-mono text-xs">{{ $order->razorpay_payment_id }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="rounded-2xl border border-ink/8 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="font-display text-xl font-semibold">Items booked</h2>
                <ul class="mt-5 divide-y divide-ink/5">
                    @forelse($products as $id => $item)
                        <li class="flex items-center justify-between gap-4 py-3 text-sm">
                            <div class="min-w-0">
                                <p class="truncate font-medium">{{ $item['name'] ?? 'Item' }}</p>
                                <p class="mt-1 text-mist">Qty {{ $item['quantity'] ?? 1 }} × ₹{{ number_format((float) ($item['price'] ?? 0), 2) }}</p>
                            </div>
                            <p class="shrink-0 font-semibold">₹{{ number_format(((float) ($item['price'] ?? 0)) * ((int) ($item['quantity'] ?? 1)), 2) }}</p>
                        </li>
                    @empty
                        <li class="py-6 text-sm text-mist">No line items found.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-2xl border border-sky-100 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="font-display text-xl font-semibold">Ship to</h2>
                <p class="mt-4 text-sm leading-relaxed">
                    {{ $order->first_name }} {{ $order->last_name }}<br>
                    {{ $order->street_address }}{{ $order->apartment ? ', '.$order->apartment : '' }}<br>
                    {{ $order->city }}, {{ $order->state }} {{ $order->postal_code }}<br>
                    {{ $order->country }}<br>
                    {{ $order->phone }} · {{ $order->email }}
                </p>
                @if($order->order_notes)
                    <p class="mt-4 rounded-lg bg-stone-soft px-3 py-2 text-sm text-mist">Note: {{ $order->order_notes }}</p>
                @endif
            </div>
        </div>

        <aside class="space-y-5">
            <div class="rounded-2xl border border-gold/30 bg-gradient-to-br from-ink to-[#1d3348] p-6 text-white shadow-lg">
                <p class="text-xs uppercase tracking-[0.2em] text-white/60">Amount</p>
                <p class="mt-2 font-display text-3xl font-semibold">₹{{ number_format($order->total_price, 2) }}</p>
                @if($order->discount_amount > 0)
                    <p class="mt-2 text-sm text-emerald-300">Promo saved ₹{{ number_format($order->discount_amount, 2) }}</p>
                @endif
                <p class="mt-3 text-sm text-white/70">
                    Shipping: {{ $order->shipping_method === 'express' ? 'Express (₹'.number_format($order->shipping_amount, 2).')' : 'Standard (Free)' }}
                </p>
                <div class="mt-6 flex flex-col gap-3">
                    <a href="{{ route('orders.show', $order->id) }}" class="inline-flex items-center justify-center rounded-lg bg-gold px-4 py-2.5 text-sm font-semibold text-ink">View order details</a>
                    <a href="{{ route('orders.index') }}" class="inline-flex items-center justify-center rounded-lg border border-white/20 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/10">All bookings</a>
                    <a href="{{ route('products') }}" class="text-center text-xs text-white/60 hover:text-gold">Continue shopping</a>
                </div>
            </div>
            @include('partials.store-trust')
        </aside>
    </div>
</section>

@include('layout.footer')
