<x-guest-layout>
    <div class="mb-6">
        <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Reset password</p>
        <h1 class="mt-1 font-display text-2xl font-extrabold tracking-tight text-ink">Lupa password?</h1>
        <p class="mt-1 text-xs leading-relaxed text-ink-soft">
            Masukkan email akunmu. Kami kirim tautan untuk membuat password baru.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex justify-end">
            <x-primary-button>
                Kirim tautan reset
            </x-primary-button>
        </div>
    </form>

    <p class="mt-6 border-t-[1.5px] border-dashed border-paper-line pt-4 text-center text-xs text-ink-soft">
        <a href="{{ route('login') }}" class="link-ink">Kembali ke halaman masuk</a>
    </p>
</x-guest-layout>
