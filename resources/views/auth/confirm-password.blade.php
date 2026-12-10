<x-guest-layout>
    <div class="mb-6">
        <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Keamanan</p>
        <h1 class="mt-1 font-display text-2xl font-extrabold tracking-tight text-ink">Konfirmasi password</h1>
        <p class="mt-1 text-xs text-ink-soft">
            Area ini dilindungi. Masukkan password untuk melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end">
            <x-primary-button>
                Konfirmasi
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
