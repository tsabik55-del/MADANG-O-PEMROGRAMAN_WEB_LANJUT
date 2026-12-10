<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-term text-[10px] uppercase tracking-[0.22em] text-ink-faint">Pengguna</p>
                <h2 class="mt-0.5 font-display text-[1.7rem] font-extrabold leading-tight tracking-tight text-ink">Manajemen pengguna</h2>
                <p class="mt-1 text-sm text-ink-soft">Kelola akun pelanggan, karyawan, dan pemilik warung.</p>
            </div>
            <a href="{{ route('owner.users.create') }}" class="btn-ink px-4 py-2.5 text-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                </svg>
                Tambah pengguna
            </a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 rounded-md border-[1.5px] border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded-md border-[1.5px] border-red-300 bg-red-50 px-4 py-3 text-sm font-semibold text-red-900">{{ $errors->first() }}</div>
        @endif

        {{-- Filter peran & pencarian --}}
        <div class="panel mb-5 flex flex-col gap-3 p-4 sm:p-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('owner.users.index') }}" class="chip chip-lg" data-active="{{ !request('role') ? 'true' : 'false' }}">Semua</a>
                <a href="{{ route('owner.users.index', ['role' => 'pelanggan']) }}" class="chip chip-lg" data-active="{{ request('role') === 'pelanggan' ? 'true' : 'false' }}">
                    Pelanggan <span class="font-term text-[10px] opacity-70">{{ $counts['pelanggan'] }}</span>
                </a>
                <a href="{{ route('owner.users.index', ['role' => 'karyawan']) }}" class="chip chip-lg" data-active="{{ request('role') === 'karyawan' ? 'true' : 'false' }}">
                    Karyawan <span class="font-term text-[10px] opacity-70">{{ $counts['karyawan'] }}</span>
                </a>
                <a href="{{ route('owner.users.index', ['role' => 'owner']) }}" class="chip chip-lg" data-active="{{ request('role') === 'owner' ? 'true' : 'false' }}">
                    Pemilik <span class="font-term text-[10px] opacity-70">{{ $counts['owner'] }}</span>
                </a>
            </div>

            <form method="GET" action="{{ route('owner.users.index') }}" class="flex gap-2.5">
                <input type="hidden" name="role" value="{{ request('role') }}">
                <div class="relative w-full sm:w-72">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-faint" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, username, email"
                           class="field field-lg field-icon">
                </div>
                <button type="submit" class="btn-ghost shrink-0 px-4 py-2.5 text-sm">Cari</button>
            </form>
        </div>

        {{-- Komposisi peran --}}
        @php
            $totalPeran = max(1, (int) array_sum($counts));
        @endphp
        <div class="panel mb-5 p-4 sm:p-5">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <p class="font-term text-[10px] uppercase tracking-[0.18em] text-ink-faint">Komposisi peran</p>
                <p class="font-term text-[11px] text-ink-faint">{{ $totalPeran }} pengguna terdaftar</p>
            </div>

            <div class="mt-2.5 flex h-3 overflow-hidden rounded-full border-[1.5px] border-paper-line bg-paper-deep">
                <div class="bg-brand-700" style="width: {{ round($counts['pelanggan'] / $totalPeran * 100) }}%" title="Pelanggan {{ $counts['pelanggan'] }}"></div>
                <div class="bg-sky-600" style="width: {{ round($counts['karyawan'] / $totalPeran * 100) }}%" title="Karyawan {{ $counts['karyawan'] }}"></div>
                <div class="bg-ember" style="width: {{ round($counts['owner'] / $totalPeran * 100) }}%" title="Pemilik {{ $counts['owner'] }}"></div>
            </div>

            <div class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs font-semibold text-ink-soft">
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-brand-700"></span>Pelanggan {{ $counts['pelanggan'] }}</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-sky-600"></span>Karyawan {{ $counts['karyawan'] }}</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-ember"></span>Pemilik {{ $counts['owner'] }}</span>
            </div>
        </div>

        {{-- Daftar pengguna --}}
        <div class="panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="madang-table min-w-[760px] w-full divide-y divide-paper-line">
                    <thead class="bg-paper-deep">
                        <tr>
                            <th class="px-6 py-4 text-left font-term text-[10px] uppercase tracking-[0.16em] text-ink-faint">Pengguna</th>
                            <th class="px-6 py-4 text-left font-term text-[10px] uppercase tracking-[0.16em] text-ink-faint">Kontak</th>
                            <th class="px-6 py-4 text-left font-term text-[10px] uppercase tracking-[0.16em] text-ink-faint">Peran</th>
                            <th class="px-6 py-4 text-left font-term text-[10px] uppercase tracking-[0.16em] text-ink-faint">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-paper-line bg-white">
                        @forelse($users as $user)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full border-[1.5px] border-paper-line bg-paper font-display text-base font-extrabold text-brand-800 shadow-[2px_2px_0_0_rgba(27,19,16,0.05)]">
                                            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <div class="font-display text-[0.95rem] font-extrabold leading-snug text-ink">{{ $user->name }}</div>
                                            <div class="mt-0.5 font-term text-[11px] text-ink-faint">{{ '@'.$user->username }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-ink-soft">
                                    <div>{{ $user->email ?? '—' }}</div>
                                    <div class="mt-0.5 font-term text-[11px] text-ink-faint">{{ $user->wa_number ?? '—' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="stamp stamp-lg
                                        @if($user->role === 'owner') text-brand-800
                                        @elseif($user->role === 'karyawan') text-sky-700
                                        @else text-emerald-700 @endif">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-3 text-sm">
                                        <a href="{{ route('owner.users.edit', $user) }}" class="link-ink">Edit</a>
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('owner.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengguna {{ $user->name }}? Pesanannya tetap tersimpan.')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="font-bold text-red-700 hover:underline">Hapus</button>
                                            </form>
                                        @else
                                            <span class="text-[11px] text-ink-faint">(akun Anda)</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <p class="font-display text-base font-extrabold text-ink-soft">Belum ada pengguna.</p>
                                    <p class="mt-1 text-xs text-ink-faint">Tambahkan akun karyawan atau pelanggan baru.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t-[1.5px] border-paper-line px-6 py-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
