<section class="space-y-4">
    <header>
        <h2 class="font-display text-base font-extrabold text-brand-900">
            Hapus akun
        </h2>

        <p class="mt-1 text-xs leading-relaxed text-ink-soft">
            Setelah akun dihapus, seluruh data dan riwayatnya ikut terhapus permanen. Unduh dulu data yang masih kamu butuhkan.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Hapus akun</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <p class="font-term text-[9px] uppercase tracking-[0.2em] text-brand-700">Konfirmasi</p>
            <h2 class="mt-1 font-display text-lg font-extrabold text-ink">
                Yakin ingin menghapus akun?
            </h2>

            <p class="mt-1 text-xs leading-relaxed text-ink-soft">
                Semua data akun akan terhapus permanen. Masukkan password untuk melanjutkan.
            </p>

            <div class="mt-5">
                <label for="password" class="sr-only">{{ __('Password') }}</label>

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="{{ __('Password') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-2 border-t-[1.5px] border-dashed border-paper-line pt-4">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Batal
                </x-secondary-button>

                <x-danger-button>
                    Hapus akun
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
