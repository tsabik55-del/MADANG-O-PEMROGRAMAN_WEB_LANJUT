
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">
                Semua Pesanan
            </h2>

            <a href="{{ route('owner.orders.create') }}"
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

            {{-- FILTER PESANAN --}}
            <form method="GET"
                  action="{{ route('owner.orders.index') }}"
                  class="mb-5 grid grid-cols-1 gap-3 rounded-xl bg-white p-4 shadow md:grid-cols-6">

                <div class="md:col-span-2">
                    <label class="mb-1 block text-xs font-bold text-gray-600">
                        Cari Pesanan
                    </label>

                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="No. pesanan, nama, telepon"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-gray-600">
                        Status Alur
                    </label>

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
                    <label class="mb-1 block text-xs font-bold text-gray-600">
                        Pembayaran
                    </label>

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
                    <label class="mb-1 block text-xs font-bold text-gray-600">
                        Sumber
                    </label>

                    <select name="source"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        <option value="">Semua</option>

                        <option value="online" {{ request('source') === 'online' ? 'selected' : '' }}>
                            Online
                        </option>

                        <option value="manual" {{ request('source') === 'manual' ? 'selected' : '' }}>
                            Manual
                        </option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-gray-600">
                        Tanggal Ambil
                    </label>

                    <div class="flex gap-2">
                        <input type="date"
                               name="date"
                               value="{{ request('date') }}"
                               class="min-w-0 w-full rounded-lg border border-gray-300 px-2 py-2 text-sm">

                        <button type="submit"
                                class="rounded-lg bg-brand-700 px-3 py-2 text-sm font-bold text-white transition hover:bg-brand-800">
                            Filter
                        </button>
                    </div>
                </div>
            </form>

            {{-- TABEL PESANAN --}}
            <div class="overflow-hidden rounded-xl bg-white shadow">
                <div class="overflow-x-auto">
                    <table class="madang-table min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">
                                    No. Pesanan
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">
                                    Pelanggan
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">
                                    Total
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">
                                    Pembayaran
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">
                                    Ambil
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">
                                    Alur
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">
                                    Sumber
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-bold uppercase text-gray-500">
                                    Aksi
                                </th>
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

                                    {{-- STATUS PEMBAYARAN --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold
                                            @if($order->payment_status === 'lunas')
                                                bg-green-100 text-green-800
                                            @elseif($order->payment_status === 'menunggu_verifikasi')
                                                bg-blue-100 text-blue-800
                                            @else
                                                bg-yellow-100 text-yellow-800
                                            @endif">
                                            {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                        </span>
                                    </td>

                                    {{-- STATUS PENGAMBILAN --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold
                                            @if($order->pickup_status === 'sudah_diambil')
                                                bg-green-100 text-green-800
                                            @else
                                                bg-blue-100 text-blue-800
                                            @endif">
                                            {{ ucfirst(str_replace('_', ' ', $order->pickup_status)) }}
                                        </span>
                                    </td>

                                    {{-- STATUS ALUR --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold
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

                                    {{-- SUMBER PESANAN --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold
                                            @if($order->source === 'online')
                                                bg-purple-100 text-purple-800
                                            @else
                                                bg-gray-100 text-gray-800
                                            @endif">
                                            {{ ucfirst($order->source ?? 'Tidak diketahui') }}
                                        </span>
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-bold">
                                        <a href="{{ route('owner.orders.show', $order) }}"
                                           class="mr-3 text-blue-600 hover:underline">
                                            Detail
                                        </a>

                                        <a href="{{ route('owner.orders.edit', $order) }}"
                                           class="text-green-600 hover:underline">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-sm text-gray-500">
                                        Belum ada pesanan yang cocok.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="border-t border-gray-200 px-6 py-4">
                    {{ $orders->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
