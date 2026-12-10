<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Pesanan</p>
                <h2 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Detail pesanan</h2>
                <p class="mt-0.5 font-term text-xs text-ink-soft">#{{ $order->order_number }}</p>
            </div>
            <a href="{{ route('karyawan.orders.index') }}" class="btn-ghost px-3 py-2 text-xs">← Kembali</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 rounded-md border-[1.5px] border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-900">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded-md border-[1.5px] border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-900">{{ $errors->first() }}</div>
        @endif

        <div class="panel mb-5">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b-[1.5px] border-dashed border-paper-line p-5">
                <div>
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Pelanggan</p>
                    <p class="mt-0.5 font-display text-lg font-extrabold text-ink">{{ $order->customer_name }}</p>
                    <p class="font-term text-xs text-ink-soft">{{ $order->phone }}</p>
                </div>
                <div class="text-right">
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Total</p>
                    <p class="font-display text-2xl font-extrabold text-brand-800">Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
                    <span class="stamp mt-1
                        @if($order->payment_status === 'lunas') text-emerald-700
                        @elseif($order->payment_status === 'menunggu_verifikasi') text-amber-700
                        @else text-brand-700 @endif">
                        {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 p-5 sm:grid-cols-3">
                <div>
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Waktu ambil</p>
                    <p class="mt-0.5 text-xs font-bold text-ink">{{ $order->pickup_datetime->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Sumber</p>
                    <p class="mt-0.5 text-xs font-bold capitalize text-ink">{{ $order->source }}</p>
                </div>
                <div>
                    <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Metode bayar</p>
                    <p class="mt-0.5 text-xs font-bold capitalize text-ink">{{ $order->payment_method }}</p>
                </div>
            </div>

            {{-- Ubah status --}}
            <div class="border-t-[1.5px] border-dashed border-paper-line p-5">
                @php
                    $allowedPayment = array_unique(array_merge([$order->payment_status], $order->allowedNextPaymentStatuses()));
                    $paymentLabels = ['belum_lunas' => 'Belum lunas', 'menunggu_verifikasi' => 'Menunggu verifikasi', 'lunas' => 'Lunas'];
                    $statusLabels = ['menunggu_pembayaran' => 'Menunggu pembayaran', 'diproses' => 'Diproses', 'siap' => 'Siap', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
                    $allowedStatus = array_unique(array_merge([$order->status], $order->allowedNextStatuses()));
                @endphp

                <form action="{{ route('karyawan.orders.update-status', $order) }}" method="POST">
                    @csrf @method('PATCH')

                    <div class="mb-3 grid grid-cols-1 gap-3 md:grid-cols-3">
                        <div>
                            <x-input-label for="payment_status" :value="__('Status pembayaran')" />
                            <select id="payment_status" name="payment_status" class="field mt-1">
                                @foreach($allowedPayment as $value)
                                    <option value="{{ $value }}" {{ $order->payment_status === $value ? 'selected' : '' }}>{{ $paymentLabels[$value] ?? $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="pickup_status" :value="__('Status ambil')" />
                            <select id="pickup_status" name="pickup_status" class="field mt-1">
                                <option value="belum_diambil" {{ $order->pickup_status === 'belum_diambil' ? 'selected' : '' }}>Belum diambil</option>
                                <option value="sudah_diambil" {{ $order->pickup_status === 'sudah_diambil' ? 'selected' : '' }}>Sudah diambil</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="status" :value="__('Status alur pesanan')" />
                            <select id="status" name="status" class="field mt-1">
                                @foreach($allowedStatus as $value)
                                    <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $statusLabels[$value] ?? $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-[11px] text-ink-faint">Status hanya bisa maju satu tahap. Hubungi pemilik untuk koreksi.</p>
                        <button type="submit" class="btn-ink px-4 py-2 text-xs">Simpan status</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="panel overflow-hidden">
            <div class="border-b-[1.5px] border-paper-line px-5 py-3">
                <h3 class="font-display text-base font-extrabold text-ink">Item pesanan</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="madang-table min-w-full divide-y divide-paper-line">
                    <thead class="bg-paper-deep">
                        <tr>
                            <th class="px-5 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Menu</th>
                            <th class="px-5 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Qty</th>
                            <th class="px-5 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Harga</th>
                            <th class="px-5 py-2.5 text-right font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-paper-line bg-white">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="px-5 py-3 text-xs">
                                    <span class="font-bold text-ink">{{ $item->display_name }}</span>
                                    @if($item->options)
                                        <span class="block text-[10px] text-ink-faint">{{ $item->options['label'] ?? '' }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 font-term text-xs">{{ $item->quantity }}</td>
                                <td class="px-5 py-3 font-term text-xs text-ink-soft">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-right font-term text-xs font-bold text-ink">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="px-5 py-3 text-right font-term text-[10px] uppercase tracking-[0.15em] text-ink-faint">Total</td>
                            <td class="px-5 py-3 text-right font-display text-lg font-extrabold text-brand-800">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
