@include('layout.header')

@php
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
    $orderCount = $orders ? $orders->count() : 0;
@endphp

<section class="relative overflow-hidden border-b border-ink/5 bg-gradient-to-br from-[#fff8ef] via-stone-soft to-[#eef6ff] py-10">
    <div class="pointer-events-none absolute -right-16 top-0 h-40 w-40 rounded-full bg-gold/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -left-10 bottom-0 h-32 w-32 rounded-full bg-sky-200/40 blur-3xl"></div>
    <div class="container-store relative">
        <p class="inline-flex items-center gap-2 font-display text-xs font-semibold uppercase tracking-[0.25em] text-gold-dim">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            Account
        </p>
        <h1 class="mt-2 font-display text-4xl font-semibold tracking-tight">My account</h1>
        <p class="mt-3 text-mist">Manage profile, orders, addresses, and wishlist.</p>
    </div>
</section>

<section class="py-12">
    <div class="container-store grid gap-8 lg:grid-cols-[16rem_minmax(0,1fr)]">
        @include('partials.account-nav', ['active' => 'dashboard'])

        <div class="space-y-6">
            @if (session('success'))
                <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Profile hero --}}
            <div class="overflow-hidden rounded-2xl border border-gold/20 bg-gradient-to-r from-ink via-[#162033] to-[#1d3348] p-6 text-white shadow-lg sm:p-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-gold to-amber-600 font-display text-xl font-bold text-ink shadow-md">
                            {{ $initials ?: 'SK' }}
                        </div>
                        <div>
                            <h2 class="font-display text-2xl font-semibold">Hello, {{ $user->name }}</h2>
                            <p class="mt-1 flex items-center gap-2 text-sm text-white/70">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                                {{ $user->email }}
                            </p>
                            <p class="mt-1 flex items-center gap-2 text-xs text-white/55">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-sky-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                                Member since {{ optional($user->created_at)->format('M Y') ?? '—' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-white/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                            </svg>
                            Edit profile
                        </a>
                        <a href="{{ route('products') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold px-4 py-2.5 text-xs font-semibold text-ink transition hover:bg-gold-bright">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z" />
                            </svg>
                            Continue shopping
                        </a>
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <a href="{{ route('orders.index') }}" class="group rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-sky-500 text-white shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-wide text-sky-600">Orders</span>
                    </div>
                    <p class="mt-4 font-display text-3xl font-semibold text-sky-950">{{ $orderCount }}</p>
                    <p class="mt-1 text-xs text-sky-700/70 group-hover:underline">View all orders →</p>
                </a>

                <a href="{{ route('wishlist.index') }}" class="group rounded-2xl border border-rose-100 bg-gradient-to-br from-rose-50 to-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-rose-500 text-white shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-wide text-rose-600">Wishlist</span>
                    </div>
                    <p class="mt-4 font-display text-3xl font-semibold text-rose-950">{{ $wishlistCount }}</p>
                    <p class="mt-1 text-xs text-rose-700/70 group-hover:underline">Saved pieces →</p>
                </a>

                <a href="{{ route('cart.index') }}" class="group rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                            </svg>
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-wide text-emerald-600">Cart</span>
                    </div>
                    <p class="mt-4 font-display text-3xl font-semibold text-emerald-950">{{ $cartCount }}</p>
                    <p class="mt-1 text-xs text-emerald-700/70 group-hover:underline">Go to cart →</p>
                </a>

                <div class="rounded-2xl border border-amber-100 bg-gradient-to-br from-amber-50 to-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-amber-500 text-white shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-wide text-amber-700">Spent</span>
                    </div>
                    <p class="mt-4 font-display text-2xl font-semibold text-amber-950">₹{{ number_format($totalSpent ?? 0, 0) }}</p>
                    <p class="mt-1 text-xs text-amber-700/70">Across all orders</p>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-2">
                {{-- Personal details --}}
                <div class="rounded-2xl border border-violet-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="flex items-center gap-2 font-display text-xl font-semibold">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-violet-100 text-violet-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            </span>
                            Personal details
                        </h3>
                        <a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-violet-600 hover:underline">Edit</a>
                    </div>
                    <dl class="mt-5 space-y-4 text-sm">
                        <div class="flex items-center justify-between gap-4 rounded-xl bg-violet-50/70 px-3 py-3">
                            <dt class="flex items-center gap-2 text-mist">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-violet-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                                Full name
                            </dt>
                            <dd class="text-right font-medium">{{ $user->name }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 rounded-xl bg-sky-50/70 px-3 py-3">
                            <dt class="flex items-center gap-2 text-mist">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                                Email
                            </dt>
                            <dd class="text-right font-medium">{{ $user->email }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 rounded-xl bg-emerald-50/70 px-3 py-3">
                            <dt class="flex items-center gap-2 text-mist">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                                Phone
                            </dt>
                            <dd class="text-right font-medium">{{ $user->phone ?: 'Not added' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 rounded-xl bg-amber-50/70 px-3 py-3">
                            <dt class="flex items-center gap-2 text-mist">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                                Password
                            </dt>
                            <dd class="text-right">
                                <a href="{{ route('profile.edit') }}#password" class="font-medium text-amber-700 hover:underline">Change</a>
                            </dd>
                        </div>
                    </dl>
                </div>

                {{-- Address --}}
                <div class="rounded-2xl border border-teal-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="flex items-center gap-2 font-display text-xl font-semibold">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-teal-100 text-teal-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                            </span>
                            Default address
                        </h3>
                        <a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-teal-600 hover:underline">Update</a>
                    </div>
                    @if($user->address)
                        <div class="mt-5 rounded-xl bg-teal-50/80 p-4 text-sm leading-relaxed text-ink">
                            <p class="font-semibold">{{ $user->name }}</p>
                            <p class="mt-2 text-mist">{{ $user->address }}</p>
                            @if($user->phone)
                                <p class="mt-2 flex items-center gap-2 text-mist">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                                    {{ $user->phone }}
                                </p>
                            @endif
                        </div>
                    @else
                        <div class="mt-5 rounded-xl border border-dashed border-teal-200 bg-teal-50/50 px-4 py-8 text-center">
                            <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-teal-100 text-teal-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <p class="text-sm text-mist">No shipping address saved yet.</p>
                            <a href="{{ route('profile.edit') }}" class="btn-ghost mt-4 !border-teal-200 !py-2 text-xs !text-teal-700 hover:!bg-teal-50">Add address</a>
                        </div>
                    @endif
                    <p class="mt-5 text-xs text-mist">Used as a default at checkout. You can still enter a different address when placing an order.</p>
                </div>
            </div>

            {{-- Recent orders --}}
            <div class="rounded-2xl border border-sky-100 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h3 class="flex items-center gap-2 font-display text-xl font-semibold">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-sky-100 text-sky-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                            </svg>
                        </span>
                        Recent orders
                    </h3>
                    @if($orderCount > 0)
                        <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-sky-600 hover:underline">View order history</a>
                    @endif
                </div>

                @if($orderCount > 0)
                    <div class="mt-5 overflow-x-auto">
                        <table class="w-full min-w-[32rem] text-left text-sm">
                            <thead class="border-b border-ink/10 text-xs uppercase tracking-[0.12em] text-mist">
                                <tr>
                                    <th class="py-3 font-medium">Order</th>
                                    <th class="py-3 font-medium">Date</th>
                                    <th class="py-3 font-medium">Status</th>
                                    <th class="py-3 font-medium">Total</th>
                                    <th class="py-3 font-medium"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders->take(5) as $order)
                                    <tr class="border-b border-ink/5">
                                        <td class="py-3 font-semibold">#{{ $order->id }}</td>
                                        <td class="py-3 text-mist">{{ $order->created_at->format('d M Y') }}</td>
                                        <td class="py-3">
                                            <span class="inline-flex items-center gap-1 rounded-full bg-sky-100 px-2.5 py-1 text-xs font-semibold uppercase tracking-wide text-sky-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                        <td class="py-3 font-semibold text-amber-800">₹{{ number_format($order->total_price, 2) }}</td>
                                        <td class="py-3 text-right">
                                            <a href="{{ route('orders.show', $order->id) }}" class="inline-flex items-center gap-1 font-medium text-sky-600 hover:underline">
                                                Details
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="mt-5 rounded-2xl border border-dashed border-sky-200 bg-sky-50/60 px-6 py-12 text-center">
                        <span class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-100 text-sky-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z" />
                            </svg>
                        </span>
                        <p class="font-display text-lg font-semibold">No orders yet</p>
                        <p class="mt-2 text-sm text-mist">When you place an order, it will appear here with tracking and details.</p>
                        <div class="mt-6 flex flex-wrap justify-center gap-3">
                            <a href="{{ route('products') }}" class="btn-gold inline-flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5A.75.75 0 0114.25 12.75h5.25a.75.75 0 01.75.75v7.5m-15-7.5h6.75a.75.75 0 01.75.75V21m-8.25-6.75h.008v.008H4.5v-.008z" /></svg>
                                Browse jewelry
                            </a>
                            <a href="{{ route('wishlist.index') }}" class="btn-ghost inline-flex items-center gap-2 !border-rose-200 !text-rose-700 hover:!bg-rose-50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                                View wishlist
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Quick links --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <a href="{{ route('wishlist.index') }}" class="group flex items-start gap-4 rounded-2xl border border-rose-100 bg-gradient-to-br from-rose-50 to-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-rose-500 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                    </span>
                    <div>
                        <p class="font-display font-semibold text-rose-950">Wishlist</p>
                        <p class="mt-1 text-sm text-rose-700/80">{{ $wishlistCount }} saved {{ Str::plural('piece', $wishlistCount) }}</p>
                    </div>
                </a>
                <a href="{{ route('cart.index') }}" class="group flex items-start gap-4 rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" /></svg>
                    </span>
                    <div>
                        <p class="font-display font-semibold text-emerald-950">Shopping cart</p>
                        <p class="mt-1 text-sm text-emerald-700/80">{{ $cartCount }} {{ Str::plural('item', $cartCount) }} ready to checkout</p>
                    </div>
                </a>
                <a href="{{ route('checkout') }}" class="group flex items-start gap-4 rounded-2xl border border-amber-100 bg-gradient-to-br from-amber-50 to-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-500 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" /></svg>
                    </span>
                    <div>
                        <p class="font-display font-semibold text-amber-950">Checkout</p>
                        <p class="mt-1 text-sm text-amber-700/80">Complete your purchase securely</p>
                    </div>
                </a>
            </div>

            @include('partials.store-trust')
        </div>
    </div>
</section>

@include('layout.footer')
