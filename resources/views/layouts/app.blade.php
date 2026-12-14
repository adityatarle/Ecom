<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SK Ornaments') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Syne:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-atelier text-white">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-white/10">
            <div class="container-store flex h-16 items-center justify-between">
                <a href="{{ url('/') }}" class="font-display text-xl font-bold tracking-tight">
                    SK <span class="text-gold">Ornaments</span>
                </a>
                <nav class="flex items-center gap-4 text-sm">
                    @guest
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="text-stone/80 hover:text-gold">Login</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-stone/80 hover:text-gold">Register</a>
                        @endif
                    @else
                        <a href="{{ route('profile.show') }}" class="text-stone/80 hover:text-gold">{{ Auth::user()->name }}</a>
                        <a href="{{ route('logout') }}"
                           class="text-stone/80 hover:text-gold"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                    @endguest
                </nav>
            </div>
        </header>

        <main class="flex flex-1 items-center justify-center px-4 py-12">
            @yield('content')
        </main>
    </div>
</body>
</html>
