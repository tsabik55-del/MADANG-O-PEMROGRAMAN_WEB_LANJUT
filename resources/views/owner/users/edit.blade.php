<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Pengguna</p>
                <h2 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Ubah pengguna</h2>
                <p class="mt-0.5 text-xs text-ink-soft">{{ $user->name }} · {{ '@'.$user->username }}</p>
            </div>
            <span class="stamp
                @if($user->role === 'owner') text-brand-800
                @elseif($user->role === 'karyawan') text-sky-700
                @else text-emerald-700 @endif">
                {{ ucfirst($user->role) }}
            </span>
        </div>
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="panel p-5 sm:p-6">
            @if($errors->any())
                <div class="mb-4 rounded-md border-[1.5px] border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-900">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('owner.users.update', $user) }}" class="space-y-4">
                @csrf @method('PUT')

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="name" :value="__('Nama lengkap')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="username" :value="__('Username')" />
                        <x-text-input id="username" name="username" type="text" class="mt-1 block w-full" :value="old('username', $user->username)" required />
                        <x-input-error :messages="$errors->get('username')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email (opsional)')" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="wa_number" :value="__('Nomor WhatsApp')" />
                        <x-text-input id="wa_number" name="wa_number" type="text" class="mt-1 block w-full" :value="old('wa_number', $user->wa_number)" required />
                        <x-input-error :messages="$errors->get('wa_number')" class="mt-2" />
                    </div>

                    <div class="sm:col-span-2">
                        <x-input-label for="role" :value="__('Peran')" />
                        <select id="role" name="role" class="field mt-1" required @if($user->id === auth()->id()) disabled @endif>
                            <option value="pelanggan" @selected(old('role', $user->role) === 'pelanggan')>Pelanggan</option>
                            <option value="karyawan" @selected(old('role', $user->role) === 'karyawan')>Karyawan</option>
                            <option value="owner" @selected(old('role', $user->role) === 'owner')>Pemilik</option>
                        </select>
                        @if($user->id === auth()->id())
                            <p class="mt-1 text-[11px] text-ink-faint">Peran akun sendiri tidak dapat diubah.</p>
                            <input type="hidden" name="role" value="owner">
                        @endif
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Password baru (kosongkan bila tidak diubah)')" />
                        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" :value="__('Konfirmasi password baru')" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" />
                    </div>
                </div>

                <div class="flex justify-end gap-2 border-t-[1.5px] border-dashed border-paper-line pt-4">
                    <a href="{{ route('owner.users.index') }}" class="btn-ghost px-4 py-2 text-xs">Batal</a>
                    <x-primary-button>Simpan perubahan</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
