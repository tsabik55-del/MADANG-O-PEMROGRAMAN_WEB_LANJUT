<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-term text-[9px] uppercase tracking-[0.22em] text-ink-faint">Katalog</p>
            <h2 class="mt-0.5 font-display text-2xl font-extrabold tracking-tight text-ink">Edit menu</h2>
            <p class="mt-0.5 text-xs text-ink-soft">{{ $menu->name }}</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="panel p-5 sm:p-6">
            @if($errors->any())
                <div class="mb-4 rounded-md border-[1.5px] border-red-300 bg-red-50 px-4 py-3 text-xs font-semibold text-red-900">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('owner.menus.update', $menu) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('PUT')
                <input type="hidden" name="image" value="{{ $menu->image }}">

                <div>
                    <x-input-label for="category_id" :value="__('Kategori')" />
                    <select id="category_id" name="category_id" required class="field">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $menu->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="name" :value="__('Nama menu')" />
                    <input id="name" type="text" name="name" value="{{ $menu->name }}" required class="field">
                </div>

                <div>
                    <x-input-label for="description" :value="__('Deskripsi')" />
                    <textarea id="description" name="description" rows="3" class="field">{{ $menu->description }}</textarea>
                </div>

                <div>
                    <x-input-label for="image_file" :value="__('Foto menu (opsional)')" />
                    @if($menu->image_url)
                        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="mb-2 h-20 w-20 rounded-sm border border-paper-line object-cover">
                    @endif
                    <input id="image_file" type="file" name="image_file" accept="image/jpeg,image/png,image/webp" class="field text-xs">
                    <p class="mt-1 text-[11px] text-ink-faint">Format JPG, PNG, atau WEBP. Maksimal 2 MB. Kosongkan bila tidak mengganti foto.</p>
                </div>

                <div>
                    <x-input-label for="price" :value="__('Harga (Rp)')" />
                    <input id="price" type="number" name="price" value="{{ $menu->price }}" required min="0" class="field">
                </div>

                <label for="status_ketersediaan" class="flex items-center gap-2">
                    <input id="status_ketersediaan" type="checkbox" name="status_ketersediaan" value="1" {{ $menu->status_ketersediaan ? 'checked' : '' }} class="h-4 w-4 rounded border-paper-line text-brand-700 focus:ring-brand-600">
                    <span class="text-xs font-semibold text-ink-soft">Tersedia untuk dipesan</span>
                </label>

                <div class="flex justify-end gap-2 border-t-[1.5px] border-dashed border-paper-line pt-4">
                    <a href="{{ route('owner.menus.index') }}" class="btn-ghost px-4 py-2 text-xs">Batal</a>
                    <button type="submit" class="btn-ink px-4 py-2 text-xs">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
