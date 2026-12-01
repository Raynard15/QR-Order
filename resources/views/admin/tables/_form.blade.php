@csrf

<div class="space-y-4">
    <div>
        <label for="nomor_meja" class="block text-sm font-medium text-gray-700">Nomor / nama meja</label>
        <input type="text" id="nomor_meja" name="nomor_meja" required maxlength="20"
               value="{{ old('nomor_meja', $table->nomor_meja ?? '') }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        <p class="mt-1 text-xs text-gray-500">Contoh: 1, 12, atau A3.</p>
        @error('nomor_meja') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-2">
        <input type="hidden" name="aktif" value="0">
        <input type="checkbox" id="aktif" name="aktif" value="1" class="rounded border-gray-300"
               @checked(old('aktif', $table->aktif ?? true))>
        <label for="aktif" class="text-sm text-gray-700">Aktif (QR bisa dipakai memesan)</label>
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
        Simpan
    </button>
    <a href="{{ route('admin.tables.index') }}"
       class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Batal</a>
</div>