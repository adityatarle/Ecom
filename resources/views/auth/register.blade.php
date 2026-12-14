@extends('layouts.app')

@section('content')
<div class="w-full max-w-md border border-white/10 bg-ink-soft/80 p-8 shadow-2xl backdrop-blur">
    <h1 class="font-display text-3xl font-semibold tracking-tight">Create account</h1>
    <p class="mt-2 text-sm text-stone/70">Join SK Ornaments</p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf

        <label class="block text-sm">
            <span class="text-stone/70">Name</span>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="input-store mt-1 @error('name') border-red-400 @enderror">
            @error('name')
                <span class="mt-1 block text-xs text-red-300">{{ $message }}</span>
            @enderror
        </label>

        <label class="block text-sm">
            <span class="text-stone/70">Email</span>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                   class="input-store mt-1 @error('email') border-red-400 @enderror">
            @error('email')
                <span class="mt-1 block text-xs text-red-300">{{ $message }}</span>
            @enderror
        </label>

        <label class="block text-sm">
            <span class="text-stone/70">Password</span>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="input-store mt-1 @error('password') border-red-400 @enderror">
            @error('password')
                <span class="mt-1 block text-xs text-red-300">{{ $message }}</span>
            @enderror
        </label>

        <label class="block text-sm">
            <span class="text-stone/70">Confirm password</span>
            <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="input-store mt-1">
        </label>

        <button type="submit" class="btn-gold w-full">Register</button>
    </form>
</div>
@endsection
