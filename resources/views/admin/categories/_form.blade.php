@csrf

<div class="space-y-4">
    <div>
        <label for="nama" class="block text-sm font-medium text-gray-700">Nama kategori</label>
        <input type="text" id="nama" name="nama" required maxlength="100"
               value="{{ old('nama', $category->nama ?? '') }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="urutan" class="block text-sm font-medium text-gray-700">Urutan tampil</label>
        <input type="number" id="urutan" name="urutan" min="0"
               value="{{ old('urutan', $category->urutan ?? 0) }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        <p class="mt-1 text-xs text-gray-500">Angka kecil tampil lebih dulu di menu pelanggan.</p>
        @error('urutan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
        Simpan
    </button>
    <a href="{{ route('admin.categories.index') }}"
       class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Batal</a>
</div>create.blade.php