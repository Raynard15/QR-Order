@csrf

<div class="space-y-4">
    <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700">Kategori</label>
        <select id="category_id" name="category_id" required
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $menu->category_id ?? '') == $category->id)>
                    {{ $category->nama }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="nama" class="block text-sm font-medium text-gray-700">Nama menu</label>
        <input type="text" id="nama" name="nama" required maxlength="150"
               value="{{ old('nama', $menu->nama ?? '') }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="1000"
                  class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
        @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="harga" class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" required min="0" step="500"
               value="{{ old('harga', $menu->harga ?? '') }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        @error('harga') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="foto" class="block text-sm font-medium text-gray-700">Foto (maks 2 MB, JPG/PNG/WEBP)</label>
        @if (!empty($menu->foto))
            <img src="{{ asset('storage/'.$menu->foto) }}" alt="Foto saat ini"
                 class="mb-2 mt-1 h-24 w-24 rounded-md object-cover">
        @endif
        <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp"
               class="mt-1 block w-full text-sm text-gray-700">
        @error('foto') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-2">
        <input type="hidden" name="tersedia" value="0">
        <input type="checkbox" id="tersedia" name="tersedia" value="1"
               class="rounded border-gray-300"
               @checked(old('tersedia', $menu->tersedia ?? true))>
        <label for="tersedia" class="text-sm text-gray-700">Tersedia (tampil dan bisa dipesan)</label>
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
        Simpan
    </button>
    <a href="{{ route('admin.menus.index') }}"
       class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Batal</a>
</div>