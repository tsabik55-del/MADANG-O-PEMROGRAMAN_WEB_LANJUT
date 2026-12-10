<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Pesanan</p>
            <h2 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Edit pesanan</h2>
            <p class="mt-0.5 font-term text-xs text-ink-soft">#{{ $order->order_number }}</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="panel p-5 sm:p-6">
            <form action="{{ route('owner.orders.update', $order) }}" method="POST" class="space-y-4">
                @csrf @method('PUT')

                <div>
                    <x-input-label for="payment_status" :value="__('Status pembayaran')" />
                    <select id="payment_status" name="payment_status" required class="field">
                        @foreach(['belum_lunas' => 'Belum lunas', 'menunggu_verifikasi' => 'Menunggu verifikasi', 'lunas' => 'Lunas'] as $value => $label)
                            <option value="{{ $value }}" {{ $order->payment_status === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="status" :value="__('Status alur pesanan')" />
                    <select id="status" name="status" required class="field">
                        @foreach(['menunggu_pembayaran' => 'Menunggu pembayaran', 'diproses' => 'Diproses', 'siap' => 'Siap', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $value => $label)
                            <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="pickup_status" :value="__('Status ambil')" />
                    <select id="pickup_status" name="pickup_status" required class="field">
                        <option value="belum_diambil" {{ $order->pickup_status === 'belum_diambil' ? 'selected' : '' }}>Belum diambil</option>
                        <option value="sudah_diambil" {{ $order->pickup_status === 'sudah_diambil' ? 'selected' : '' }}>Sudah diambil</option>
                    </select>
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Catatan')" />
                    <textarea id="notes" name="notes" rows="3" class="field">{{ $order->notes }}</textarea>
                </div>

                <div class="flex justify-end gap-2 border-t-[1.5px] border-dashed border-paper-line pt-4">
                    <a href="{{ route('owner.orders.index') }}" class="btn-ghost px-4 py-2 text-xs">Batal</a>
                    <button type="submit" class="btn-ink px-4 py-2 text-xs">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
