<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Katalog</p>
                <h2 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Menu warung</h2>
                <p class="mt-0.5 text-xs text-ink-soft">Atur nama, harga, foto, dan ketersediaan menu.</p>
            </div>
            <a href="{{ route('owner.menus.create') }}" class="btn-ink px-4 py-2 text-xs">Tambah menu</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 rounded-md border-[1.5px] border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-900">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 rounded-md border-[1.5px] border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-900">{{ session('error') }}</div>
        @endif

        <div class="panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="madang-table table-tinted min-w-full divide-y divide-paper-line">
                    <thead class="bg-paper-deep">
                        <tr>
                            <th class="px-5 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Menu</th>
                            <th class="px-5 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Kategori</th>
                            <th class="px-5 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Harga</th>
                            <th class="px-5 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Status</th>
                            <th class="px-5 py-3 text-left font-term text-[9px] uppercase tracking-[0.15em] text-ink-faint">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-paper-line">
                        @forelse($menus as $menu)
                            <tr>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        @if($menu->image_url)
                                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="h-11 w-11 rounded-sm border border-paper-line object-cover">
                                        @else
                                            <div class="grid h-11 w-11 place-items-center rounded-sm border border-paper-line bg-paper-deep text-[10px] text-ink-faint">foto</div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="font-display text-sm font-extrabold text-ink">{{ $menu->name }}</div>
                                            <div class="max-w-xs truncate text-[11px] text-ink-soft">{{ $menu->description }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-sm border-[1.5px] border-paper-line bg-paper px-2 py-0.5 font-term text-[10px] font-bold uppercase tracking-[0.08em] text-ink-soft">{{ $menu->category->name }}</span>
                                </td>
                                <td class="px-5 py-3 font-term text-xs font-bold text-brand-800">Rp{{ number_format($menu->price, 0, ',', '.') }}</td>
                                <td class="px-5 py-3">
                                    <span class="stamp {{ $menu->status_ketersediaan ? 'text-emerald-700' : 'text-brand-700' }}">
                                        {{ $menu->status_ketersediaan ? 'Tersedia' : 'Kosong' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-xs">
                                    <a href="{{ route('owner.menus.edit', $menu) }}" class="link-ink mr-3">Edit</a>
                                    <form action="{{ route('owner.menus.destroy', $menu) }}" method="POST" class="inline" onsubmit="return confirm('Hapus menu ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="font-bold text-red-700 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center">
                                    <p class="font-display text-sm font-extrabold text-ink-soft">Belum ada menu.</p>
                                    <p class="mt-1 text-[11px] text-ink-faint">Tambahkan menu pertama untuk mulai berjualan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t-[1.5px] border-paper-line px-5 py-3">
                {{ $menus->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
