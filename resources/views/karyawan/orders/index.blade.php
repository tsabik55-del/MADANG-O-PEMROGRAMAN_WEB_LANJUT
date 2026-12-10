<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Operasional</p>
                <h2 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Antrean pesanan</h2>
                <p class="mt-0.5 text-xs text-ink-soft">Verifikasi pembayaran dan tandai pesanan yang sudah diambil.</p>
            </div>
            <a href="{{ route('karyawan.orders.create') }}" class="btn-ink px-4 py-2 text-xs">Pesanan manual</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 rounded-md border-[1.5px] border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-900">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 rounded-md border-[1.5px] border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-900">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded-md border-[1.5px] border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-900">{{ $errors->first() }}</div>
        @endif

        {{-- Filter --}}
        <form method="GET" action="{{ route('karyawan.orders.index') }}" class="panel mb-5 grid grid-cols-1 gap-3 p-4 md:grid-cols-5">
            <div class="md:col-span-2">
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">Cari pesanan</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="No. pesanan, nama, telepon" class="field">
            </div>

            <div>
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">Status alur</label>
                <select name="status" class="field">
                    <option value="">Semua</option>
                    @foreach(['menunggu_pembayaran' => 'Menunggu pembayaran', 'diproses' => 'Diproses', 'siap' => 'Siap', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $value => $label)
                        <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">Pembayaran</label>
                <select name="payment_status" class="field">
                    <option value="">Semua</option>
                    @foreach(['belum_lunas' => 'Belum lunas', 'menunggu_verifikasi' => 'Menunggu verifikasi', 'lunas' => 'Lunas'] as $value => $label)
                        <option value="{{ $value }}" {{ request('payment_status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-ink-faint">Tanggal ambil</label>
                <div class="flex gap-2">
                    <input type="date" name="date" value="{{ request('date') }}" class="field min-w-0">
                    <button type="submit" class="btn-ink shrink-0 px-3 py-2 text-xs">Filter</button>
                </div>
            </div>
        </form>

        {{-- Tabel antrean --}}
        <div class="panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="madang-table table-tinted table-red min-w-full divide-y divide-paper-line">
                    <thead class="bg-paper-deep">
                        <tr>
                            <th class="px-5 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">No. pesanan</th>
                            <th class="px-5 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Pelanggan</th>
                            <th class="px-5 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Total</th>
                            <th class="px-5 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Alur</th>
                            <th class="px-5 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Bayar</th>
                            <th class="px-5 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Ambil</th>
                            <th class="px-5 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-paper-line">
                        @forelse($orders as $order)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-3 font-term text-xs font-bold text-ink">{{ $order->order_number }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-xs text-ink-soft">{{ $order->customer_name }}</td>
                                <td class="whitespace-nowrap px-5 py-3 font-term text-xs font-bold text-brand-800">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>

                                <td class="whitespace-nowrap px-5 py-3">
                                    <span class="stamp
                                        @if($order->status === 'selesai') text-emerald-700
                                        @elseif($order->status === 'dibatalkan') text-brand-700
                                        @else text-indigo-700 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-3">
                                    <form action="{{ route('karyawan.orders.update-status', $order) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="pickup_status" value="{{ $order->pickup_status }}">
                                        <input type="hidden" name="status" value="{{ $order->status }}">

                                        @php
                                            $allowedPayment = array_unique(array_merge(
                                                [$order->payment_status],
                                                $order->allowedNextPaymentStatuses()
                                            ));

                                            $paymentLabels = [
                                                'belum_lunas' => 'Belum lunas',
                                                'menunggu_verifikasi' => 'Menunggu verifikasi',
                                                'lunas' => 'Lunas'
                                            ];
                                        @endphp

                                        <select name="payment_status" onchange="this.form.submit()" class="field field-sm" aria-label="Status pembayaran {{ $order->order_number }}">
                                            @foreach($allowedPayment as $value)
                                                <option value="{{ $value }}" {{ $order->payment_status === $value ? 'selected' : '' }}>
                                                    {{ $paymentLabels[$value] ?? $value }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>

                                <td class="whitespace-nowrap px-5 py-3">
                                    <form action="{{ route('karyawan.orders.update-status', $order) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="payment_status" value="{{ $order->payment_status }}">
                                        <input type="hidden" name="status" value="{{ $order->status }}">

                                        <select name="pickup_status" onchange="this.form.submit()" class="field field-sm" aria-label="Status ambil {{ $order->order_number }}">
                                            <option value="belum_diambil" {{ $order->pickup_status === 'belum_diambil' ? 'selected' : '' }}>Belum diambil</option>
                                            <option value="sudah_diambil" {{ $order->pickup_status === 'sudah_diambil' ? 'selected' : '' }}>Sudah diambil</option>
                                        </select>
                                    </form>
                                </td>

                                <td class="whitespace-nowrap px-5 py-3 text-xs">
                                    <a href="{{ route('karyawan.orders.show', $order) }}" class="link-ink">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <p class="font-display text-sm font-extrabold text-ink-soft">Belum ada pesanan yang cocok.</p>
                                    <p class="mt-1 text-[11px] text-ink-faint">Coba ubah filter atau kata kunci.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t-[1.5px] border-paper-line px-5 py-3">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
