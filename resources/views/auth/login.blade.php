@extends('layouts.app')

@section('content')
<div class="w-full max-w-md border border-white/10 bg-ink-soft/80 p-8 shadow-2xl backdrop-blur">
    <h1 class="font-display text-3xl font-semibold tracking-tight">Welcome back</h1>
    <p class="mt-2 text-sm text-stone/70">Sign in to SK Ornaments</p>

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <label class="block text-sm">
            <span class="text-stone/70">Email</span>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                   class="input-store mt-1 @error('email') border-red-400 @enderror">
            @error('email')
                <span class="mt-1 block text-xs text-red-300">{{ $message }}</span>
            @enderror
        </label>

        <label class="block text-sm">
            <span class="text-stone/70">Password</span>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="input-store mt-1 @error('password') border-red-400 @enderror">
            @error('password')
                <span class="mt-1 block text-xs text-red-300">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex items-center gap-2 text-sm text-stone/70">
            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} class="accent-gold">
            Remember me
        </label>

        <button type="submit" class="btn-gold w-full">Login</button>

        @if (Route::has('password.request'))
            <a class="block text-center text-sm text-stone/60 hover:text-gold" href="{{ route('password.request') }}">
                Forgot your password?
            </a>
        @endif
    </form>
</div>
@endsection
