<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Dasbor pemilik</p>
                <h2 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Pusat komando warung</h2>
                <p class="mt-0.5 text-xs text-ink-soft">Kelola menu, pantau pesanan, dan lihat pemasukan.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="hidden rounded-sm border-[1.5px] border-paper-line bg-white px-2.5 py-1 font-term text-[9px] font-bold uppercase tracking-[0.14em] text-ink-soft sm:inline-block">
                    {{ now()->format('d/m/Y') }}
                </span>
                <span class="stamp text-brand-700">Pemilik</span>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Papan ringkasan --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="panel panel-accent p-4 [--accent:#b91c1c]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Total menu</p>
                        <p class="mt-1 font-display text-3xl font-extrabold leading-none text-ink">{{ $stats['total_menus'] }}</p>
                    </div>
                    <span class="icon-tile [--tile-bg:#fee2e2] [--tile-ink:#b91c1c]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
                    </span>
                </div>
                <p class="mt-2 text-[11px] text-ink-faint">Menu aktif dan nonaktif</p>
            </div>

            <div class="panel panel-accent p-4 [--accent:#0369a1]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Total pesanan</p>
                        <p class="mt-1 font-display text-3xl font-extrabold leading-none text-ink">{{ $stats['total_orders'] }}</p>
                    </div>
                    <span class="icon-tile [--tile-bg:#e0f2fe] [--tile-ink:#0369a1]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a4 4 0 118 0v2M5 7h14l1 13H4L5 7z"/></svg>
                    </span>
                </div>
                <p class="mt-2 text-[11px] text-ink-faint">
                    <span class="font-bold text-brand-800">{{ $stats['pesanan_hari_ini'] }}</span> pesanan hari ini
                </p>
            </div>

            <div class="panel panel-accent p-4 [--accent:#047857]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Pelanggan</p>
                        <p class="mt-1 font-display text-3xl font-extrabold leading-none text-ink">{{ $stats['total_pelanggan'] }}</p>
                    </div>
                    <span class="icon-tile [--tile-bg:#d1fae5] [--tile-ink:#047857]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2M9.5 11a3.5 3.5 0 100-7 3.5 3.5 0 000 7z"/></svg>
                    </span>
                </div>
                <p class="mt-2 text-[11px] text-ink-faint">Akun pelanggan terdaftar</p>
            </div>

            <div class="panel panel-accent p-4 [--accent:#f2a007]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Pendapatan lunas</p>
                        <p class="mt-1 font-display text-2xl font-extrabold leading-none text-brand-800">Rp{{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</p>
                    </div>
                    <span class="icon-tile [--tile-bg:#fdf0d5] [--tile-ink:#c97e00]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M15 9.5c0-1-1.3-1.8-3-1.8s-3 .8-3 1.8 1.3 1.7 3 2 3 1 3 2-1.3 1.8-3 1.8-3-.8-3-1.8"/></svg>
                    </span>
                </div>
                <p class="mt-2 text-[11px] text-ink-faint">Dari pembayaran terverifikasi</p>
            </div>
        </div>

        {{-- Pintasan --}}
        <div class="panel">
            <div class="flex items-center justify-between border-b-[1.5px] border-paper-line px-5 py-3">
                <h3 class="font-display text-base font-extrabold text-ink">Pintasan kerja</h3>
                <span class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">4 tujuan</span>
            </div>

            <div class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $pintasan = [
                        ['Menu', 'Atur katalog, harga, foto, dan ketersediaan.', 'owner.menus.index', 'M4 6h16M4 12h16M4 18h10', '#fee2e2', '#b91c1c'],
                        ['Pesanan', 'Pantau alur pesanan dan verifikasi bayar.', 'owner.orders.index', 'M8 7V5a4 4 0 118 0v2M5 7h14l1 13H4L5 7z', '#e0f2fe', '#0369a1'],
                        ['Laporan', 'Rekap harian, bulanan, dan menu terlaris.', 'owner.reports.index', 'M5 19V9m7 10V4m7 15v-6', '#d1fae5', '#047857'],
                        ['Pengguna', 'Kelola akun pelanggan, karyawan, owner.', 'owner.users.index', 'M16 21v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2M9.5 11a3.5 3.5 0 100-7 3.5 3.5 0 000 7z', '#fdf0d5', '#c97e00'],
                    ];
                @endphp

                @foreach($pintasan as [$judul, $ket, $rute, $ikon, $tileBg, $tileInk])
                    <a href="{{ route($rute) }}" class="group rounded-md border-[1.5px] border-paper-line bg-paper p-4 transition hover:-translate-y-0.5 hover:border-brand-700 hover:bg-white hover:shadow-[3px_3px_0_0_rgba(27,19,16,0.08)]">
                        <div class="flex items-start justify-between">
                            <span class="icon-tile" style="--tile-bg: {{ $tileBg }}; --tile-ink: {{ $tileInk }};">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/>
                                </svg>
                            </span>
                            <span class="text-sm text-ink-faint transition group-hover:translate-x-0.5 group-hover:text-brand-800">→</span>
                        </div>
                        <h4 class="mt-3 font-display text-sm font-extrabold text-ink group-hover:text-brand-800">{{ $judul }}</h4>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-ink-soft">{{ $ket }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
