@props(['active' => 'dashboard'])

@php
    $links = [
        'dashboard' => [
            'label' => 'Dashboard',
            'route' => route('profile.show'),
            'color' => 'bg-amber-100 text-amber-700',
            'active' => 'bg-amber-500 text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75V19.5A2.25 2.25 0 006.75 21.75h10.5A2.25 2.25 0 0019.5 19.5V9.75M8.25 21.75V15a.75.75 0 01.75-.75h6a.75.75 0 01.75.75v6.75" />',
        ],
        'orders' => [
            'label' => 'Orders',
            'route' => route('orders.index'),
            'color' => 'bg-sky-100 text-sky-700',
            'active' => 'bg-sky-600 text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />',
        ],
        'wishlist' => [
            'label' => 'Wishlist',
            'route' => route('wishlist.index'),
            'color' => 'bg-rose-100 text-rose-700',
            'active' => 'bg-rose-500 text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />',
        ],
        'cart' => [
            'label' => 'Cart',
            'route' => route('cart.index'),
            'color' => 'bg-emerald-100 text-emerald-700',
            'active' => 'bg-emerald-600 text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />',
        ],
        'edit' => [
            'label' => 'Edit profile',
            'route' => route('profile.edit'),
            'color' => 'bg-violet-100 text-violet-700',
            'active' => 'bg-violet-600 text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />',
        ],
    ];
@endphp

<aside class="overflow-hidden rounded-xl border border-ink/8 bg-white shadow-sm">
    <div class="bg-gradient-to-br from-ink via-ink-soft to-[#243044] px-5 py-5 text-white">
        <p class="font-display text-sm font-semibold">Account menu</p>
        <p class="mt-1 truncate text-xs text-white/70">{{ Auth::user()->email }}</p>
    </div>
    <nav class="space-y-1 p-3">
        @foreach($links as $key => $link)
            <a href="{{ $link['route'] }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
               {{ $active === $key ? $link['active'] . ' shadow-sm' : 'text-ink/80 hover:bg-stone-soft' }}">
                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $active === $key ? 'bg-white/20 text-white' : $link['color'] }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">{!! $link['icon'] !!}</svg>
                </span>
                {{ $link['label'] }}
            </a>
        @endforeach
        <a href="{{ route('logout') }}"
           class="mt-2 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-mist transition hover:bg-rose-50 hover:text-rose-700"
           onclick="event.preventDefault(); document.getElementById('account-logout-form').submit();">
            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-100 text-rose-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                </svg>
            </span>
            Logout
        </a>
        <form id="account-logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
    </nav>
</aside>
