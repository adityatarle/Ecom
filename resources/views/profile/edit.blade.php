@include('layout.header')

<section class="relative overflow-hidden border-b border-ink/5 bg-gradient-to-br from-[#fff8ef] via-stone-soft to-[#f3eefe] py-10">
    <div class="pointer-events-none absolute -right-10 top-0 h-36 w-36 rounded-full bg-violet-200/40 blur-3xl"></div>
    <div class="container-store relative">
        <p class="inline-flex items-center gap-2 font-display text-xs font-semibold uppercase tracking-[0.25em] text-violet-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
            </svg>
            Account
        </p>
        <h1 class="mt-2 font-display text-4xl font-semibold tracking-tight">Edit profile</h1>
        <p class="mt-3 text-mist">Update your details, address, and password.</p>
    </div>
</section>

<section class="py-12">
    <div class="container-store grid gap-8 lg:grid-cols-[16rem_minmax(0,1fr)]">
        @include('partials.account-nav', ['active' => 'edit'])

        <div class="max-w-2xl space-y-6">
            @if ($errors->any())
                <div class="border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    Please fix the highlighted fields and try again.
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-8">
                @csrf
                @method('PUT')

                <div class="rounded-2xl border border-violet-100 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="flex items-center gap-2 font-display text-xl font-semibold">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-violet-100 text-violet-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        </span>
                        Personal details
                    </h2>
                    <div class="mt-5 space-y-4">
                        <label class="block text-sm">
                            <span class="text-mist">Full name *</span>
                            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required autofocus
                                   class="input-store mt-1 @error('name') border-red-400 @enderror">
                            @error('name')
                                <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="block text-sm">
                            <span class="text-mist">Email *</span>
                            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="input-store mt-1 @error('email') border-red-400 @enderror">
                            @error('email')
                                <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="block text-sm">
                            <span class="text-mist">Phone</span>
                            <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="input-store mt-1 @error('phone') border-red-400 @enderror" placeholder="+91">
                            @error('phone')
                                <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>
                </div>

                <div class="rounded-2xl border border-teal-100 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="flex items-center gap-2 font-display text-xl font-semibold">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-teal-100 text-teal-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                        </span>
                        Shipping address
                    </h2>
                    <p class="mt-2 text-sm text-mist">Saved as your default address for faster checkout.</p>
                    <label class="mt-5 block text-sm">
                        <span class="text-mist">Full address</span>
                        <textarea id="address" name="address" rows="4"
                                  class="input-store mt-1 @error('address') border-red-400 @enderror"
                                  placeholder="House / flat, street, area, city, state, PIN">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <div id="password" class="rounded-2xl border border-amber-100 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="flex items-center gap-2 font-display text-xl font-semibold">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-amber-100 text-amber-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                        </span>
                        Change password
                    </h2>
                    <p class="mt-2 text-sm text-mist">Leave blank to keep your current password.</p>
                    <div class="mt-5 space-y-4">
                        <label class="block text-sm">
                            <span class="text-mist">Current password</span>
                            <input type="password" name="current_password" class="input-store mt-1 @error('current_password') border-red-400 @enderror" autocomplete="current-password">
                            @error('current_password')
                                <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </label>
                        <label class="block text-sm">
                            <span class="text-mist">New password</span>
                            <input type="password" name="password" class="input-store mt-1 @error('password') border-red-400 @enderror" autocomplete="new-password">
                            @error('password')
                                <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </label>
                        <label class="block text-sm">
                            <span class="text-mist">Confirm new password</span>
                            <input type="password" name="password_confirmation" class="input-store mt-1" autocomplete="new-password">
                        </label>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="btn-gold">Save changes</button>
                    <a href="{{ route('profile.show') }}" class="btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>

@include('layout.footer')
