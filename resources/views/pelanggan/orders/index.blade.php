<x-pelanggan-layout title="Riwayat Pesanan">
    <div class="mx-auto w-full max-w-7xl">

        <div class="mb-6 flex flex-wrap items-end justify-between gap-3 border-b-[1.5px] border-paper-line pb-3">
            <div>
                <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Arsip nota</p>
                <h1 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Riwayat pesanan</h1>
                <p class="mt-0.5 text-xs text-ink-soft">Semua pesanan yang pernah kamu buat.</p>
            </div>

            <a href="{{ route('pelanggan.dashboard') }}" class="btn-ink px-4 py-2 text-xs">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16M4 12h16M4 19h10"/>
                </svg>
                Pesan lagi
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-md border-[1.5px] border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 rounded-md border-[1.5px] border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-900">
                {{ session('error') }}
            </div>
        @endif

        <div class="nota overflow-hidden rounded-md">
            <div class="overflow-x-auto">
                <table class="madang-table table-tinted table-red min-w-full divide-y divide-paper-line">
                    <thead class="bg-paper-deep">
                        <tr>
                            <th class="px-4 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">No. pesanan</th>
                            <th class="px-4 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Waktu ambil</th>
                            <th class="px-4 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Total</th>
                            <th class="px-4 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Pembayaran</th>
                            <th class="px-4 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Pengambilan</th>
                            <th class="px-4 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Status</th>
                            <th class="px-4 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-paper-line">
                        @forelse($orders as $order)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 font-term text-xs font-bold text-ink">
                                    {{ $order->order_number }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-3 text-xs text-ink-soft">
                                    {{ $order->pickup_datetime->format('d/m/Y H:i') }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-3 font-term text-xs font-bold text-brand-800">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-3">
                                    <span class="stamp
                                        @if($order->payment_status === 'lunas') text-emerald-700
                                        @elseif($order->payment_status === 'menunggu_verifikasi') text-amber-700
                                        @else text-brand-700 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-4 py-3">
                                    <span class="stamp {{ $order->pickup_status === 'sudah_diambil' ? 'text-emerald-700' : 'text-sky-700' }}">
                                        {{ ucfirst(str_replace('_', ' ', $order->pickup_status)) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-4 py-3">
                                    <span class="stamp
                                        @if($order->status === 'selesai') text-emerald-700
                                        @elseif($order->status === 'dibatalkan') text-brand-700
                                        @else text-indigo-700 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-4 py-3 text-xs">
                                    <a href="{{ route('pelanggan.orders.show', $order) }}"
                                       class="font-bold text-brand-800 hover:underline">
                                        Detail
                                    </a>

                                    @can('delete', $order)
                                        <form action="{{ route('pelanggan.orders.destroy', $order) }}"
                                              method="POST"
                                              class="ml-3 inline"
                                              onsubmit="return confirm('Batalkan pesanan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="font-bold text-red-600 hover:underline">
                                                Batal
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-14 text-center">
                                    <p class="font-display text-base font-extrabold text-ink-soft">Belum ada pesanan.</p>
                                    <p class="mt-1 text-xs text-ink-faint">Yuk pesan menu favoritmu dulu.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="border-t-[1.5px] border-paper-line bg-paper-deep px-4 py-3">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</x-pelanggan-layout>
