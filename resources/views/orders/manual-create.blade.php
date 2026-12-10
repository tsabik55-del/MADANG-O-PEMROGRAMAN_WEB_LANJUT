<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Pesanan</p>
                <h2 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Catat pesanan manual</h2>
                <p class="mt-0.5 text-xs text-ink-soft">Untuk pesanan yang masuk lewat telepon atau WhatsApp.</p>
            </div>
            <a href="{{ $backRoute }}" class="btn-ghost px-3 py-2 text-xs">← Kembali</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="nota nota-accent mb-5 px-4 py-3">
            <p class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">Cara pakai</p>
            <p class="mt-1 text-xs leading-relaxed text-ink-soft">
                Isi data pemesan, lalu jumlahkan menu yang dipesan. Harga dan total dihitung otomatis oleh sistem dari data menu.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-md border-[1.5px] border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-900">{{ $errors->first() }}</div>
        @endif

        <form action="{{ $action }}" method="POST" class="panel p-5 sm:p-6">
            @csrf

            <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="customer_name" :value="__('Nama pemesan')" />
                    <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" required class="field mt-1">
                </div>

                <div>
                    <x-input-label for="phone" :value="__('Nomor telepon / WA')" />
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required class="field mt-1">
                </div>

                <div>
                    <x-input-label for="pickup_datetime" :value="__('Waktu ambil')" />
                    <input id="pickup_datetime" type="datetime-local" name="pickup_datetime" required
                           value="{{ old('pickup_datetime', now()->addHour()->format('Y-m-d\TH:i')) }}" class="field mt-1">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <x-input-label for="payment_method" :value="__('Metode bayar')" />
                        <select id="payment_method" name="payment_method" class="field mt-1">
                            @foreach(['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'] as $value => $label)
                                <option value="{{ $value }}" {{ old('payment_method', 'tunai') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="payment_status" :value="__('Status bayar')" />
                        <select id="payment_status" name="payment_status" class="field mt-1">
                            <option value="belum_lunas" {{ old('payment_status', 'lunas') === 'belum_lunas' ? 'selected' : '' }}>Belum lunas</option>
                            <option value="lunas" {{ old('payment_status', 'lunas') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="notes" :value="__('Catatan')" />
                    <textarea id="notes" name="notes" rows="2" class="field mt-1">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="mb-3 flex items-baseline justify-between border-t-[1.5px] border-dashed border-paper-line pt-4">
                <h3 class="font-display text-base font-extrabold text-ink">Pilih menu</h3>
                <span class="font-term text-[9px] uppercase tracking-[0.18em] text-ink-faint">{{ $menus->count() }} menu</span>
            </div>

            <div class="overflow-x-auto rounded-md border-[1.5px] border-paper-line">
                <table class="madang-table min-w-full divide-y divide-paper-line">
                    <thead class="bg-paper-deep">
                        <tr>
                            <th class="px-4 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Menu</th>
                            <th class="px-4 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Harga</th>
                            <th class="px-4 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Varian</th>
                            <th class="px-4 py-2.5 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-paper-line bg-white">
                        @foreach($menus as $menu)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="text-xs font-bold text-ink">{{ $menu->name }}</div>
                                    <div class="text-[10px] text-ink-faint">{{ $menu->category?->name }}</div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-term text-xs text-ink-soft">Rp{{ number_format($menu->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    @php $choices = $menu->options['choices'] ?? []; @endphp
                                    @if(! empty($choices))
                                        <select name="items[{{ $menu->id }}][option]" class="field field-sm max-w-[14rem]" aria-label="Varian {{ $menu->name }}">
                                            @foreach($choices as $choice)
                                                <option value="{{ $choice['key'] }}" {{ old('items.'.$menu->id.'.option') === $choice['key'] ? 'selected' : '' }}>
                                                    {{ $choice['label'] }}{{ ($choice['delta'] ?? 0) > 0 ? ' (+Rp'.number_format($choice['delta'], 0, ',', '.').')' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input type="hidden" name="items[{{ $menu->id }}][option]" value="">
                                        <span class="text-xs text-ink-faint">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="items[{{ $menu->id }}][quantity]" min="0" max="99"
                                           value="{{ old('items.'.$menu->id.'.quantity', 0) }}"
                                           class="field field-num" aria-label="Jumlah {{ $menu->name }}">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="mt-2 text-[11px] text-ink-faint">Isi jumlah lebih dari 0 untuk menu yang dipesan. Total dihitung otomatis saat disimpan.</p>

            <div class="mt-6 flex justify-end gap-2 border-t-[1.5px] border-dashed border-paper-line pt-4">
                <a href="{{ $backRoute }}" class="btn-ghost px-4 py-2 text-xs">Batal</a>
                <button type="submit" class="btn-ink px-4 py-2 text-xs">Simpan pesanan</button>
            </div>
        </form>
    </div>
</x-app-layout>
