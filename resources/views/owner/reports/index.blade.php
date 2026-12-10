<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Laporan</p>
                <h2 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Rekap penjualan</h2>
                <p class="mt-0.5 text-xs text-ink-soft">Rekap harian dan bulanan dari pesanan yang tidak dibatalkan.</p>
            </div>
            <button type="button" onclick="window.print()" class="no-print btn-ghost px-4 py-2 text-xs">
                Cetak laporan
            </button>
        </div>
    </x-slot>

    <style>
        @media print {
            nav, .no-print { display: none !important; }
            header { border: 0 !important; }
            body { background: #fff !important; }
            .panel { box-shadow: none !important; }
        }
    </style>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Periode --}}
        <form method="GET" action="{{ route('owner.reports.index') }}" class="no-print panel mb-6 p-4">
            <div class="mb-3 flex flex-wrap items-center gap-1.5">
                @php
                    $presets = [
                        ['Hari ini', now()->toDateString(), now()->toDateString()],
                        ['7 hari', now()->subDays(6)->toDateString(), now()->toDateString()],
                        ['30 hari', now()->subDays(29)->toDateString(), now()->toDateString()],
                        ['Bulan ini', now()->startOfMonth()->toDateString(), now()->toDateString()],
                    ];
                @endphp
                @foreach($presets as [$label, $dari, $sampai])
                    <a href="{{ route('owner.reports.index', ['from' => $dari, 'to' => $sampai]) }}"
                       class="chip"
                       data-active="{{ $from->toDateString() === $dari && $to->toDateString() === $sampai ? 'true' : 'false' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 gap-3 md:grid-cols-4">
                <div>
                    <label for="from" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">Dari tanggal</label>
                    <input id="from" type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="field">
                </div>
                <div>
                    <label for="to" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">Sampai tanggal</label>
                    <input id="to" type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="field">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-ink w-full px-4 py-2 text-xs">Tampilkan</button>
                </div>
                <div class="flex items-end">
                    <p class="font-term text-[10px] leading-relaxed text-ink-faint">
                        Periode<br>
                        <span class="text-xs font-bold text-ink">{{ $from->format('d/m/Y') }} — {{ $to->format('d/m/Y') }}</span>
                    </p>
                </div>
            </div>
        </form>

        {{-- Ringkasan --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <div class="panel panel-accent p-4 [--accent:#b91c1c]">
                <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Total pesanan</p>
                <p class="mt-1 font-display text-3xl font-extrabold leading-none text-ink">{{ $summary['total_orders'] }}</p>
                <p class="mt-1 text-[11px] text-ink-faint">{{ $summary['total_cancelled'] }} dibatalkan</p>
            </div>

            <div class="panel panel-accent p-4 [--accent:#f2a007]">
                <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Pendapatan</p>
                <p class="mt-1 font-display text-2xl font-extrabold leading-none text-brand-800">Rp{{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
                <p class="mt-1 text-[11px] text-ink-faint">Hanya pembayaran lunas</p>
            </div>

            <div class="panel panel-accent p-4 [--accent:#047857]">
                <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Menu terjual</p>
                <p class="mt-1 font-display text-3xl font-extrabold leading-none text-ink">{{ $summary['total_items'] }}</p>
                <p class="mt-1 text-[11px] text-ink-faint">Total porsi</p>
            </div>

            <div class="panel panel-accent p-4 [--accent:#0369a1]">
                <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Rata-rata order</p>
                <p class="mt-1 font-display text-2xl font-extrabold leading-none text-ink">Rp{{ number_format($summary['average_order'], 0, ',', '.') }}</p>
                <p class="mt-1 text-[11px] text-ink-faint">Pendapatan per pesanan</p>
            </div>

            <div class="panel p-4">
                <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Periode</p>
                <p class="mt-1 font-display text-xl font-extrabold leading-none text-ink">{{ $from->format('d/m') }}–{{ $to->format('d/m/Y') }}</p>
                <p class="mt-1 text-[11px] text-ink-faint">Rekap bulanan {{ $to->year }}</p>
            </div>
        </div>

        @php
            $maksHarian = max(1, (int) $daily->max('revenue'));
            $maksBulanan = max(1, (int) collect($monthly)->max('revenue'));
        @endphp

        {{-- Rekap harian & menu terlaris --}}
        <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="panel overflow-hidden">
                <div class="flex items-baseline justify-between border-b-[1.5px] border-paper-line px-5 py-3">
                    <h3 class="font-display text-base font-extrabold text-ink">Rekap harian</h3>
                    <span class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">{{ $daily->count() }} hari</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="madang-table min-w-full divide-y divide-paper-line">
                        <thead class="bg-paper-deep">
                            <tr>
                                <th class="px-5 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Tanggal</th>
                                <th class="px-5 py-2.5 text-right font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Pesanan</th>
                                <th class="px-5 py-2.5 text-right font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-paper-line bg-white">
                            @forelse($daily as $row)
                                <tr>
                                    <td class="whitespace-nowrap px-5 py-3 font-term text-xs text-ink-soft">{{ $row['tanggal']->format('d/m/Y') }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right font-term text-xs text-ink-soft">{{ $row['orders'] }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right">
                                        <span class="block font-term text-xs font-bold text-ink">Rp{{ number_format($row['revenue'], 0, ',', '.') }}</span>
                                        <span class="bar-track mt-1 ml-auto flex w-24">
                                            <span class="bar-fill" style="width: {{ (int) round($row['revenue'] / $maksHarian * 100) }}%"></span>
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-10 text-center">
                                        <p class="font-display text-sm font-extrabold text-ink-soft">Belum ada data.</p>
                                        <p class="mt-1 text-[11px] text-ink-faint">Tidak ada pesanan pada periode ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel overflow-hidden">
                <div class="flex items-baseline justify-between border-b-[1.5px] border-paper-line px-5 py-3">
                    <h3 class="font-display text-base font-extrabold text-ink">Menu terlaris</h3>
                    <span class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">5 teratas</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="madang-table min-w-full divide-y divide-paper-line">
                        <thead class="bg-paper-deep">
                            <tr>
                                <th class="px-5 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Menu</th>
                                <th class="px-5 py-2.5 text-right font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Porsi</th>
                                <th class="px-5 py-2.5 text-right font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-paper-line bg-white">
                            @forelse($topMenus as $menu)
                                <tr>
                                    <td class="px-5 py-3 text-xs font-bold text-ink">{{ $menu['name'] }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right font-term text-xs text-ink-soft">{{ $menu['quantity'] }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right font-term text-xs font-bold text-brand-800">Rp{{ number_format($menu['subtotal'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-10 text-center">
                                        <p class="font-display text-sm font-extrabold text-ink-soft">Belum ada menu terjual.</p>
                                        <p class="mt-1 text-[11px] text-ink-faint">Data muncul setelah ada pesanan lunas.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Rekap bulanan --}}
        <div class="panel overflow-hidden">
            <div class="flex items-baseline justify-between border-b-[1.5px] border-paper-line px-5 py-3">
                <h3 class="font-display text-base font-extrabold text-ink">Rekap bulanan {{ $to->year }}</h3>
                <span class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">12 bulan</span>
            </div>
            <div class="overflow-x-auto">
                <table class="madang-table min-w-full divide-y divide-paper-line">
                    <thead class="bg-paper-deep">
                        <tr>
                            <th class="px-5 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Bulan</th>
                            <th class="px-5 py-2.5 text-right font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Pesanan</th>
                            <th class="px-5 py-2.5 text-right font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-paper-line bg-white">
                        @foreach($monthly as $row)
                            <tr class="{{ $row['orders'] === 0 ? 'text-ink-faint' : '' }}">
                                <td class="px-5 py-3 text-xs font-bold {{ $row['orders'] === 0 ? 'text-ink-faint' : 'text-ink' }}">{{ $row['bulan'] }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right font-term text-xs">{{ $row['orders'] }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <span class="block font-term text-xs font-bold">Rp{{ number_format($row['revenue'], 0, ',', '.') }}</span>
                                    <span class="bar-track mt-1 ml-auto flex w-24">
                                        <span class="bar-fill" style="width: {{ (int) round($row['revenue'] / $maksBulanan * 100) }}%"></span>
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <p class="mt-4 font-term text-[10px] leading-relaxed text-ink-faint">
            Catatan: pesanan berstatus dibatalkan tidak dihitung. Pendapatan hanya dari pembayaran berstatus lunas.
        </p>
    </div>
</x-app-layout>
