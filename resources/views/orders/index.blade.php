@include('layout.header')

<section class="border-b border-ink/5 bg-mesh py-10">
    <div class="container-store">
        <p class="font-display text-xs font-semibold uppercase tracking-[0.25em] text-gold-dim">Account</p>
        <h1 class="mt-2 font-display text-4xl font-semibold tracking-tight">My orders</h1>
        <p class="mt-3 text-mist">Track purchases and view order history.</p>
    </div>
</section>

<section class="py-12">
    <div class="container-store grid gap-8 lg:grid-cols-[16rem_minmax(0,1fr)]">
        @include('partials.account-nav', ['active' => 'orders'])

        <div class="space-y-6">
            @if(session('success'))
                <div class="border border-gold/40 bg-gold/10 px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif

            @if($orders->isEmpty())
                <div class="border border-dashed border-ink/15 bg-white px-6 py-16 text-center">
                    <p class="font-display text-xl font-semibold">No orders yet</p>
                    <p class="mt-2 text-sm text-mist">Your jewelry orders will show up here with status and details.</p>
                    <a href="{{ route('products') }}" class="btn-gold mt-6">Start shopping</a>
                </div>
            @else
                <div class="overflow-x-auto border border-ink/8 bg-white">
                    <table class="w-full min-w-[36rem] text-left text-sm">
                        <thead class="border-b border-ink/10 text-xs uppercase tracking-[0.15em] text-mist">
                            <tr>
                                <th class="px-4 py-4 font-medium">Booking</th>
                                <th class="px-4 py-4 font-medium">Date</th>
                                <th class="px-4 py-4 font-medium">Payment</th>
                                <th class="px-4 py-4 font-medium">Total</th>
                                <th class="px-4 py-4 font-medium">Status</th>
                                <th class="px-4 py-4 font-medium"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr class="border-b border-ink/5">
                                    <td class="px-4 py-4">
                                        <p class="font-semibold">{{ $order->booking_number ?? '#'.$order->id }}</p>
                                        <p class="mt-0.5 text-xs text-mist">Order #{{ $order->id }}</p>
                                    </td>
                                    <td class="px-4 py-4 text-mist">{{ $order->created_at->format('d M Y') }}</td>
                                    <td class="px-4 py-4 text-sm">
                                        <p>{{ $order->paymentLabel() }}</p>
                                        <p class="mt-0.5 text-xs text-mist">{{ $order->paymentStatusLabel() }}</p>
                                    </td>
                                    <td class="px-4 py-4 font-semibold">₹{{ number_format($order->total_price, 2) }}</td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex rounded-md bg-stone px-2 py-1 text-xs font-medium uppercase tracking-wide">{{ $order->status }}</span>
                                    </td>
                                    <td class="px-4 py-4 text-right">
                                        <a href="{{ route('orders.booking', $order->id) }}" class="text-gold-dim hover:underline">View booking</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @include('partials.store-trust')
        </div>
    </div>
</section>

@include('layout.footer')
