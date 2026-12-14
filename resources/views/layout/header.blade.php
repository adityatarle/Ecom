<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SK Ornaments — Jaipur Gems')</title>
    <meta name="description" content="Handcrafted jewelry from Jaipur. Rings, necklaces, and heirloom pieces by SK Ornaments.">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Syne:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-soft text-ink">
    <header class="sticky top-0 z-50 border-b border-ink/8 bg-white/95 backdrop-blur-md">
        {{-- Primary bar --}}
        <div class="container-store">
            <div class="flex h-[4.25rem] items-center gap-3 sm:gap-5 lg:h-[4.75rem]">
                <button type="button" id="mobile-nav-toggle" class="inline-flex h-10 w-10 shrink-0 items-center justify-center text-ink transition hover:text-gold-dim md:hidden" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-nav">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>

                <a href="{{ route('home') }}" class="shrink-0 font-display text-xl font-bold tracking-tight text-ink sm:text-2xl">
                    SK <span class="text-gold-dim">Ornaments</span>
                </a>

                <div class="ml-auto flex shrink-0 items-center gap-0.5 sm:gap-1">
                    <button type="button" id="search-toggle" class="inline-flex h-10 w-10 items-center justify-center text-ink transition hover:text-gold-dim" aria-label="Search" aria-expanded="false" aria-controls="header-search">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M11 18a7 7 0 1 1 0-14 7 7 0 0 1 0 14z" />
                        </svg>
                    </button>

                    <a href="{{ route('wishlist.index') }}" class="relative inline-flex h-10 w-10 items-center justify-center text-ink transition hover:text-gold-dim" aria-label="Wishlist">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                        <span class="badge-count" id="wishlist_count">
                            @auth
                                {{ \App\Models\Wishlist::where('user_id', Auth::id())->count() }}
                            @else
                                {{ count(session('wishlist', [])) }}
                            @endauth
                        </span>
                    </a>

                    <a href="{{ route('cart.index') }}" class="relative inline-flex h-10 w-10 items-center justify-center text-ink transition hover:text-gold-dim" aria-label="Cart">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <span class="badge-count" id="cart_count">{{ count(session('cart', [])) }}</span>
                    </a>

                    <a href="{{ Auth::check() ? route('profile.show') : route('login') }}" class="inline-flex h-10 w-10 items-center justify-center text-ink transition hover:text-gold-dim" aria-label="Account">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- Category row — always visible, scrolls on narrow screens --}}
        <nav class="border-t border-ink/8" aria-label="Primary">
            <div class="container-store">
                <div class="flex items-center gap-1 overflow-x-auto py-2 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    <a href="{{ route('products') }}"
                       class="shrink-0 rounded-sm px-3 py-2 font-display text-[13px] font-semibold tracking-wide transition {{ request()->routeIs('products') && !request('category') && !request('subcategory') ? 'bg-ink text-white' : 'text-ink/75 hover:bg-stone-soft hover:text-ink' }}">
                        All
                    </a>

                    @foreach($categories as $category)
                        <div class="group relative shrink-0">
                            <a href="{{ route('products', ['category' => $category->name]) }}"
                               class="inline-flex items-center gap-1 rounded-sm px-3 py-2 font-display text-[13px] font-semibold tracking-wide transition {{ request('category') === $category->name ? 'bg-ink text-white' : 'text-ink/75 hover:bg-stone-soft hover:text-ink' }}">
                                {{ $category->name }}
                                @if($category->subcategories->count() > 0)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                    </svg>
                                @endif
                            </a>

                            @if($category->subcategories->count() > 0)
                                <div class="invisible absolute left-0 top-full z-50 hidden pt-2 opacity-0 transition duration-150 md:block group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                                    <div class="min-w-[13rem] border border-ink/8 bg-white py-2 shadow-[0_12px_40px_rgba(10,15,26,0.12)]">
                                        @foreach($category->subcategories as $subcategory)
                                            <a href="{{ route('products', ['subcategory' => $subcategory->name]) }}"
                                               class="block px-4 py-2.5 text-sm text-ink/80 transition hover:bg-stone-soft hover:text-ink {{ request('subcategory') === $subcategory->name ? 'bg-stone-soft text-ink' : '' }}">
                                                {{ $subcategory->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </nav>

        {{-- Expandable search --}}
        <div id="header-search" class="hidden border-t border-ink/8 bg-stone-soft">
            <div class="container-store py-3">
                <form action="{{ route('products') }}" method="GET" class="relative mx-auto max-w-2xl">
                    <label class="sr-only" for="nav-search-input">Search products</label>
                    <input id="nav-search-input" type="search" name="q" value="{{ request('q') }}" placeholder="Search rings, necklaces, earrings…"
                           class="input-store w-full !rounded-sm !border-ink/10 !py-3 pl-4 pr-12 text-sm">
                    <button type="submit" class="absolute inset-y-0 right-0 flex items-center pr-4 text-mist hover:text-ink" aria-label="Submit search">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M11 18a7 7 0 1 1 0-14 7 7 0 0 1 0 14z" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- Mobile drawer --}}
    <div id="mobile-nav" class="fixed inset-0 z-[60] hidden md:hidden" role="dialog" aria-modal="true" aria-label="Navigation menu">
        <div class="absolute inset-0 bg-ink/50 transition" data-close-nav></div>
        <aside class="absolute inset-y-0 left-0 flex w-[min(20rem,90vw)] flex-col bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-ink/8 px-5 py-4">
                <a href="{{ route('home') }}" class="font-display text-lg font-bold">SK <span class="text-gold-dim">Ornaments</span></a>
                <button type="button" class="flex h-9 w-9 items-center justify-center text-2xl leading-none text-mist hover:text-ink" data-close-nav aria-label="Close menu">&times;</button>
            </div>

            <div class="flex-1 overflow-y-auto px-2 py-3">
                <a href="{{ route('products') }}" class="block rounded-sm px-3 py-3 font-display text-sm font-semibold {{ request()->routeIs('products') && !request('category') ? 'bg-stone-soft text-gold-dim' : 'text-ink' }}">
                    All jewelry
                </a>

                @foreach($categories as $category)
                    <div class="border-t border-ink/5">
                        <a href="{{ route('products', ['category' => $category->name]) }}" class="block px-3 py-3 font-display text-sm font-semibold {{ request('category') === $category->name ? 'text-gold-dim' : 'text-ink' }}">
                            {{ $category->name }}
                        </a>
                        @foreach($category->subcategories as $subcategory)
                            <a href="{{ route('products', ['subcategory' => $subcategory->name]) }}" class="block px-3 py-2 pl-5 text-sm text-mist hover:text-ink {{ request('subcategory') === $subcategory->name ? 'text-ink' : '' }}">
                                {{ $subcategory->name }}
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <div class="border-t border-ink/8 px-5 py-4 text-sm">
                <a href="{{ Auth::check() ? route('profile.show') : route('login') }}" class="font-display font-semibold text-ink hover:text-gold-dim">
                    {{ Auth::check() ? 'My account' : 'Login / Register' }}
                </a>
            </div>
        </aside>
    </div>

    <script>
        (function () {
            const mobileNav = document.getElementById('mobile-nav');
            const toggle = document.getElementById('mobile-nav-toggle');
            const searchPanel = document.getElementById('header-search');
            const searchToggle = document.getElementById('search-toggle');
            const searchInput = document.getElementById('nav-search-input');

            function openMobile() {
                mobileNav?.classList.remove('hidden');
                toggle?.setAttribute('aria-expanded', 'true');
                document.body.classList.add('overflow-hidden');
            }
            function closeMobile() {
                mobileNav?.classList.add('hidden');
                toggle?.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('overflow-hidden');
            }

            toggle?.addEventListener('click', openMobile);
            document.querySelectorAll('[data-close-nav]').forEach((el) => el.addEventListener('click', closeMobile));

            searchToggle?.addEventListener('click', () => {
                const open = searchPanel?.classList.toggle('hidden') === false;
                searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) searchInput?.focus();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeMobile();
                    searchPanel?.classList.add('hidden');
                    searchToggle?.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>

    <main>
