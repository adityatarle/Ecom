@include('layout.header')

@php
    $products = is_array($order->products) ? $order->products : (json_decode($order->products, true) ?: []);
@endphp

<section class="border-b border-ink/5 bg-mesh py-12">
    <div class="container-store flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="font-display text-xs font-semibold uppercase tracking-[0.25em] text-gold-dim">Order details</p>
            <h1 class="mt-2 font-display text-4xl font-semibold tracking-tight">
                {{ $order->booking_number ? $order->booking_number : 'Order #'.$order->id }}
            </h1>
            <p class="mt-3 text-mist">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>
        <a href="{{ route('orders.booking', $order->id) }}" class="btn-ghost text-sm">View booking</a>
    </div>
</section>

<section class="py-12">
    <div class="container-store grid gap-8 lg:grid-cols-2">
        <div class="rounded-2xl border border-ink/8 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="font-display text-xl font-semibold">Billing & payment</h2>
            <dl class="mt-4 space-y-2 text-sm">
                <div><dt class="inline text-mist">Name:</dt> <dd class="inline">{{ $order->first_name }} {{ $order->last_name }}</dd></div>
                <div><dt class="inline text-mist">Email:</dt> <dd class="inline">{{ $order->email }}</dd></div>
                <div><dt class="inline text-mist">Phone:</dt> <dd class="inline">{{ $order->phone }}</dd></div>
                <div><dt class="inline text-mist">Address:</dt> <dd class="inline">{{ $order->street_address }}{{ $order->apartment ? ', '.$order->apartment : '' }}, {{ $order->city }}, {{ $order->state }} {{ $order->postal_code }}, {{ $order->country }}</dd></div>
                <div><dt class="inline text-mist">Payment:</dt> <dd class="inline">{{ $order->paymentLabel() }}</dd></div>
                <div><dt class="inline text-mist">Payment status:</dt> <dd class="inline">{{ $order->paymentStatusLabel() }}</dd></div>
                <div>
                    <dt class="inline text-mist">Status:</dt>
                    <dd class="inline">
                        <span class="ml-1 inline-flex bg-stone px-2 py-0.5 text-xs uppercase tracking-wide">{{ $order->status }}</span>
                    </dd>
                </div>
                @if($order->razorpay_payment_id)
                    <div><dt class="inline text-mist">Razorpay:</dt> <dd class="inline font-mono text-xs">{{ $order->razorpay_payment_id }}</dd></div>
                @endif
            </dl>
        </div>

        <div class="rounded-2xl border border-ink/8 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="font-display text-xl font-semibold">Order summary</h2>
            <ul class="mt-4 divide-y divide-ink/5 text-sm">
                @foreach($products as $item)
                    <li class="flex justify-between gap-3 py-2">
                        <span class="min-w-0 truncate">{{ $item['name'] ?? 'Item' }} × {{ $item['quantity'] ?? 1 }}</span>
                        <span class="shrink-0 font-semibold">₹{{ number_format(((float) ($item['price'] ?? 0)) * ((int) ($item['quantity'] ?? 1)), 2) }}</span>
                    </li>
                @endforeach
            </ul>
            <p class="mt-4 font-display text-2xl font-semibold">₹{{ number_format($order->total_price, 2) }}</p>
            <a href="{{ route('orders.index') }}" class="btn-ghost mt-6">Back to orders</a>
        </div>
    </div>
</section>

@include('layout.footer')
