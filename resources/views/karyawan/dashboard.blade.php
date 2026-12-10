<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Dasbor karyawan</p>
                <h2 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Meja operasional</h2>
                <p class="mt-0.5 text-xs text-ink-soft">Terima pesanan, verifikasi bayar, tandai pengambilan.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="hidden rounded-sm border-[1.5px] border-paper-line bg-white px-2.5 py-1 font-term text-[9px] font-bold uppercase tracking-[0.14em] text-ink-soft sm:inline-block">
                    {{ now()->format('d/m/Y') }}
                </span>
                <span class="stamp text-brand-700">Karyawan</span>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Ringkasan --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="panel panel-accent p-4 [--accent:#b91c1c]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Total pesanan</p>
                        <p class="mt-1 font-display text-3xl font-extrabold leading-none text-ink">{{ $stats['total_orders'] }}</p>
                    </div>
                    <span class="icon-tile [--tile-bg:#fee2e2] [--tile-ink:#b91c1c]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a4 4 0 118 0v2M5 7h14l1 13H4L5 7z"/></svg>
                    </span>
                </div>
                <p class="mt-2 text-[11px] text-ink-faint">Semua pesanan tercatat</p>
            </div>

            <div class="panel panel-accent p-4 [--accent:#f2a007]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Belum lunas</p>
                        <p class="mt-1 font-display text-3xl font-extrabold leading-none text-brand-800">{{ $stats['orders_belum_lunas'] }}</p>
                    </div>
                    <span class="icon-tile [--tile-bg:#fdf0d5] [--tile-ink:#c97e00]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M10.3 4l-8 14h19.4l-8-14a1.5 1.5 0 00-2.6 0z"/></svg>
                    </span>
                </div>
                <p class="mt-2 text-[11px] text-ink-faint">
                    <span class="font-bold text-brand-800">{{ $stats['orders_menunggu_verifikasi'] }}</span> menunggu verifikasi
                </p>
            </div>

            <div class="panel panel-accent p-4 [--accent:#0369a1]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Belum diambil</p>
                        <p class="mt-1 font-display text-3xl font-extrabold leading-none text-ink">{{ $stats['orders_belum_diambil'] }}</p>
                    </div>
                    <span class="icon-tile [--tile-bg:#e0f2fe] [--tile-ink:#0369a1]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M6 7l1.5 12h9L18 7M9 7V5a3 3 0 016 0v2"/></svg>
                    </span>
                </div>
                <p class="mt-2 text-[11px] text-ink-faint">Siap diserahkan di loket</p>
            </div>
        </div>

        {{-- Aksi cepat --}}
        <div class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <a href="{{ route('karyawan.orders.index') }}" class="panel group flex items-center gap-3 p-4 transition hover:-translate-y-0.5 hover:border-brand-700">
                <span class="icon-tile [--tile-bg:#fee2e2] [--tile-ink:#b91c1c]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a4 4 0 118 0v2M5 7h14l1 13H4L5 7z"/></svg>
                </span>
                <span class="min-w-0">
                    <span class="block font-display text-sm font-extrabold text-ink group-hover:text-brand-800">Semua pesanan</span>
                    <span class="block text-[11px] text-ink-soft">Lihat dan proses antrean</span>
                </span>
                <span class="ml-auto text-sm text-ink-faint transition group-hover:translate-x-0.5 group-hover:text-brand-800">→</span>
            </a>

            <a href="{{ route('karyawan.orders.create') }}" class="panel group flex items-center gap-3 p-4 transition hover:-translate-y-0.5 hover:border-brand-700">
                <span class="icon-tile [--tile-bg:#d1fae5] [--tile-ink:#047857]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>
                </span>
                <span class="min-w-0">
                    <span class="block font-display text-sm font-extrabold text-ink group-hover:text-brand-800">Pesanan manual</span>
                    <span class="block text-[11px] text-ink-soft">Catat pesanan telepon/WA</span>
                </span>
                <span class="ml-auto text-sm text-ink-faint transition group-hover:translate-x-0.5 group-hover:text-brand-800">→</span>
            </a>

            <a href="{{ route('karyawan.orders.index') }}?payment_status=menunggu_verifikasi" class="panel group flex items-center gap-3 p-4 transition hover:-translate-y-0.5 hover:border-brand-700">
                <span class="icon-tile [--tile-bg:#fdf0d5] [--tile-ink:#c97e00]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </span>
                <span class="min-w-0">
                    <span class="block font-display text-sm font-extrabold text-ink group-hover:text-brand-800">Verifikasi bayar</span>
                    <span class="block text-[11px] text-ink-soft">Cek konfirmasi pelanggan</span>
                </span>
                <span class="ml-auto text-sm text-ink-faint transition group-hover:translate-x-0.5 group-hover:text-brand-800">→</span>
            </a>
        </div>

        {{-- Pesanan terbaru --}}
        <div class="panel overflow-hidden">
            <div class="flex items-center justify-between border-b-[1.5px] border-paper-line px-5 py-3">
                <h3 class="font-display text-base font-extrabold text-ink">Pesanan terbaru</h3>
                <a href="{{ route('karyawan.orders.index') }}" class="link-ink text-[11px]">Lihat semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="madang-table table-tinted table-red min-w-full divide-y divide-paper-line">
                    <thead class="bg-paper-deep">
                        <tr>
                            <th class="px-5 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">No. pesanan</th>
                            <th class="px-5 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Pelanggan</th>
                            <th class="px-5 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Total</th>
                            <th class="px-5 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Bayar</th>
                            <th class="px-5 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Ambil</th>
                            <th class="px-5 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-paper-line">
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-3 font-term text-xs font-bold text-ink">{{ $order->order_number }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-xs text-ink-soft">{{ $order->customer_name }}</td>
                                <td class="whitespace-nowrap px-5 py-3 font-term text-xs font-bold text-brand-800">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-5 py-3">
                                    <span class="stamp
                                        @if($order->payment_status === 'lunas') text-emerald-700
                                        @elseif($order->payment_status === 'menunggu_verifikasi') text-amber-700
                                        @else text-brand-700 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3">
                                    <span class="stamp {{ $order->pickup_status === 'sudah_diambil' ? 'text-emerald-700' : 'text-sky-700' }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->pickup_status)) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3">
                                    <a href="{{ route('karyawan.orders.show', $order) }}" class="link-ink text-xs">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center">
                                    <p class="font-display text-sm font-extrabold text-ink-soft">Belum ada pesanan.</p>
                                    <p class="mt-1 text-[11px] text-ink-faint">Pesanan baru akan muncul di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
