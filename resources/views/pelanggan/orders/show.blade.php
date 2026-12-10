<x-pelanggan-layout title="Detail Pesanan">
    <div class="mx-auto w-full max-w-3xl">

        <div class="mb-6 flex flex-wrap items-end justify-between gap-3 border-b-[1.5px] border-paper-line pb-3">
            <div>
                <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Nota pesanan</p>
                <h1 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Detail pesanan</h1>
                <p class="mt-0.5 font-term text-xs text-ink-soft">#{{ $order->order_number }}</p>
            </div>
            <a href="{{ route('pelanggan.orders.index') }}" class="btn-ghost px-3 py-2 text-xs">
                ← Kembali
            </a>
        </div>

        <div class="nota rounded-md">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b-[1.5px] border-dashed border-paper-line p-5">
                <div>
                    <p class="font-term text-[9px] uppercase tracking-[0.2em] text-ink-faint">Pelanggan</p>
                    <p class="mt-0.5 font-display text-lg font-extrabold text-ink">{{ $order->customer_name }}</p>
                    <p class="text-xs text-ink-soft">{{ $order->phone }}</p>
                </div>
                <div class="text-right">
                    <p class="font-term text-[9px] uppercase tracking-[0.2em] text-ink-faint">Total</p>
                    <p class="font-display text-2xl font-extrabold text-brand-800">
                        Rp{{ number_format($order->total_price, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-x-4 gap-y-4 p-5 sm:grid-cols-3">
                <div>
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Waktu ambil</p>
                    <p class="mt-0.5 text-xs font-bold text-ink">{{ $order->pickup_datetime->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Metode bayar</p>
                    <p class="mt-0.5 text-xs font-bold capitalize text-ink">{{ $order->payment_method }}</p>
                </div>
                <div>
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Status pesanan</p>
                    <span class="stamp mt-1
                        @if($order->status === 'selesai') text-emerald-700
                        @elseif($order->status === 'dibatalkan') text-brand-700
                        @else text-indigo-700 @endif">
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </div>
                <div>
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Status bayar</p>
                    <span class="stamp mt-1
                        @if($order->payment_status === 'lunas') text-emerald-700
                        @elseif($order->payment_status === 'menunggu_verifikasi') text-amber-700
                        @else text-brand-700 @endif">
                        {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                    </span>
                </div>
                <div>
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Status ambil</p>
                    <span class="stamp mt-1 {{ $order->pickup_status === 'sudah_diambil' ? 'text-emerald-700' : 'text-sky-700' }}">
                        {{ ucfirst(str_replace('_', ' ', $order->pickup_status)) }}
                    </span>
                </div>
            </div>

            @if($order->payment && $order->payment->status === 'menunggu_verifikasi')
                <div class="mx-5 mb-5 rounded-md border-[1.5px] border-paper-line border-l-4 border-l-ember bg-ember-soft px-3 py-2 text-[11px] font-semibold text-ink">
                    Konfirmasi pembayaran sudah diterima dan sedang menunggu verifikasi kasir.
                </div>
            @endif

            <div class="border-t-[1.5px] border-dashed border-paper-line p-5">
                <h3 class="font-display text-base font-extrabold text-ink">Item pesanan</h3>
                <div class="mt-2 overflow-x-auto">
                    <table class="madang-table min-w-full divide-y divide-paper-line">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Menu</th>
                                <th class="px-3 py-2 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Qty</th>
                                <th class="px-3 py-2 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Harga</th>
                                <th class="px-3 py-2 text-right font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-paper-line">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-3 py-3 text-xs">
                                        <span class="font-bold text-ink">{{ $item->display_name }}</span>
                                        @if($item->options)
                                            <span class="block text-[10px] text-ink-faint">{{ $item->options['label'] ?? '' }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 font-term text-xs">{{ $item->quantity }}</td>
                                    <td class="px-3 py-3 font-term text-xs text-ink-soft">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="px-3 py-3 text-right font-term text-xs font-bold text-ink">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="px-3 py-3 text-right font-term text-[10px] uppercase tracking-[0.15em] text-ink-faint">Total</td>
                                <td class="px-3 py-3 text-right font-display text-lg font-extrabold text-brand-800">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($order->notes)
                    <div class="mt-4 rounded-md border-l-2 border-ember bg-paper-deep px-3 py-2">
                        <p class="text-[11px] text-ink-soft"><span class="font-bold text-ink">Catatan:</span> {{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <p class="mt-4 text-center font-term text-[9px] uppercase tracking-[0.2em] text-ink-faint">
            Terima kasih · Sego Sambel Mbak Tatik
        </p>
    </div>

    @if(session('cart_cleared'))
        @push('scripts')
            <script>
                try {
                    localStorage.removeItem('madango_cart_{{ Auth::id() }}');
                } catch (e) {
                    // localStorage tidak tersedia (mode privat) — abaikan saja.
                }
            </script>
        @endpush
    @endif
</x-pelanggan-layout>
