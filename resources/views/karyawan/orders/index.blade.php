
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">
                Semua Pesanan
            </h2>

            <a href="{{ route('karyawan.orders.create') }}"
               class="rounded-lg bg-brand-700 px-4 py-2 text-sm font-bold text-white transition hover:bg-brand-800">
                + Pesanan Manual
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded-lg border border-green-400 bg-green-100 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-lg border border-red-400 bg-red-100 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-400 bg-red-100 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="GET"
                  action="{{ route('karyawan.orders.index') }}"
                  class="mb-5 grid grid-cols-1 gap-3 rounded-xl bg-white p-4 shadow md:grid-cols-5">

                <div class="md:col-span-2">
                    <label class="mb-1 block text-xs font-bold text-gray-600">Cari Pesanan</label>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="No. pesanan, nama, telepon"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-gray-600">Status Alur</label>
                    <select name="status"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        <option value="">Semua</option>
                        @foreach([
                            'menunggu_pembayaran' => 'Menunggu Pembayaran',
                            'diproses' => 'Diproses',
                            'siap' => 'Siap',
                            'dikirim' => 'Dikirim',
                            'selesai' => 'Selesai',
                            'dibatalkan' => 'Dibatalkan'
                        ] as $value => $label)
                            <option value="{{ $value }}"
                                {{ request('status') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-gray-600">Pembayaran</label>
                    <select name="payment_status"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        <option value="">Semua</option>
                        @foreach([
                            'belum_lunas' => 'Belum Lunas',
                            'menunggu_verifikasi' => 'Menunggu Verifikasi',
                            'lunas' => 'Lunas'
                        ] as $value => $label)
                            <option value="{{ $value }}"
                                {{ request('payment_status') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-gray-600">Tanggal Ambil</label>
                    <div class="flex gap-2">
                        <input type="date"
                               name="date"
                               value="{{ request('date') }}"
                               class="min-w-0 w-full rounded-lg border border-gray-300 px-2 py-2 text-sm">

                        <button type="submit"
                                class="rounded-lg bg-brand-700 px-3 py-2 text-sm font-bold text-white hover:bg-brand-800">
                            Filter
                        </button>
                    </div>
                </div>
            </form>

            <div class="overflow-hidden rounded-xl bg-white shadow">
                <div class="overflow-x-auto">
                    <table class="madang-table min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">No. Pesanan</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">Pelanggan</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">Alur</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">Pembayaran</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">Ambil</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($orders as $order)
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-bold text-gray-900">
                                        {{ $order->order_number }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                        {{ $order->customer_name }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-bold text-brand-800">
                                        Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-bold
                                            @if($order->status === 'selesai')
                                                bg-green-100 text-green-800
                                            @elseif($order->status === 'dibatalkan')
                                                bg-red-100 text-red-800
                                            @else
                                                bg-indigo-100 text-indigo-800
                                            @endif">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <form action="{{ route('karyawan.orders.update-status', $order) }}"
                                              method="POST">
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
                                                    'belum_lunas' => 'Belum Lunas',
                                                    'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                                    'lunas' => 'Lunas'
                                                ];
                                            @endphp

                                            <select name="payment_status"
                                                    onchange="this.form.submit()"
                                                    class="rounded border border-gray-300 px-2 py-1 text-xs
                                                    @if($order->payment_status === 'lunas')
                                                        bg-green-100 text-green-800
                                                    @elseif($order->payment_status === 'menunggu_verifikasi')
                                                        bg-blue-100 text-blue-800
                                                    @else
                                                        bg-yellow-100 text-yellow-800
                                                    @endif">
                                                @foreach($allowedPayment as $value)
                                                    <option value="{{ $value }}"
                                                        {{ $order->payment_status === $value ? 'selected' : '' }}>
                                                        {{ $paymentLabels[$value] ?? $value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <form action="{{ route('karyawan.orders.update-status', $order) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="payment_status" value="{{ $order->payment_status }}">
                                            <input type="hidden" name="status" value="{{ $order->status }}">

                                            <select name="pickup_status"
                                                    onchange="this.form.submit()"
                                                    class="rounded border border-gray-300 px-2 py-1 text-xs
                                                    @if($order->pickup_status === 'sudah_diambil')
                                                        bg-green-100 text-green-800
                                                    @else
                                                        bg-blue-100 text-blue-800
                                                    @endif">
                                                <option value="belum_diambil"
                                                    {{ $order->pickup_status === 'belum_diambil' ? 'selected' : '' }}>
                                                    Belum Diambil
                                                </option>

                                                <option value="sudah_diambil"
                                                    {{ $order->pickup_status === 'sudah_diambil' ? 'selected' : '' }}>
                                                    Sudah Diambil
                                                </option>
                                            </select>
                                        </form>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-bold">
                                        <a href="{{ route('karyawan.orders.show', $order) }}"
                                           class="text-blue-600 hover:underline">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">
                                        Belum ada pesanan yang cocok.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t px-6 py-4">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
