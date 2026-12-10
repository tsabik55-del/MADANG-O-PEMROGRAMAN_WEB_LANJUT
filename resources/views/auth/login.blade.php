<x-guest-layout>
    <div class="mb-6">
        <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Masuk</p>
        <h1 class="mt-1 font-display text-2xl font-extrabold tracking-tight text-ink">Selamat datang <span class="marker">kembali</span></h1>
        <p class="mt-1 text-xs text-ink-soft">Masuk untuk memesan menu favoritmu.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2">
            <input id="remember_me" type="checkbox" class="rounded border-paper-line text-brand-700 shadow-sm focus:ring-brand-600" name="remember">
            <span class="text-xs text-ink-soft">Ingat saya</span>
        </label>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            @if (Route::has('password.request'))
                <a class="link-ink text-xs" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif

            <x-primary-button class="ms-auto">
                Masuk
            </x-primary-button>
        </div>
    </form>

    <p class="mt-6 border-t-[1.5px] border-dashed border-paper-line pt-4 text-center text-xs text-ink-soft">
        Belum punya akun?
        <a href="{{ route('register') }}" class="link-ink">Daftar sebagai pelanggan</a>
    </p>
</x-guest-layout>
