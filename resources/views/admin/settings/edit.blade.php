<x-admin-layout>
    <x-slot name="header">Pengaturan Kafe</x-slot>

    <div class="max-w-2xl rounded-lg bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Kafe</label>
                <input type="text" id="nama" name="nama" required maxlength="150"
                       value="{{ old('nama', $cafe->nama) }}"
                       class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
                @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700">Slug URL Kafe</label>
                <input type="text" id="slug" name="slug" required maxlength="100"
                       value="{{ old('slug', $cafe->slug) }}"
                       class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
                <p class="mt-1 text-xs text-gray-500">
                    Dipakai pada link QR: <span class="font-mono">{{ url('/m/'.$cafe->slug) }}</span>. Mengubah slug akan mengubah link QR yang sudah ada.
                </p>
                @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                <input type="text" id="alamat" name="alamat" maxlength="255"
                       value="{{ old('alamat', $cafe->alamat) }}"
                       class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
                @error('alamat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="pajak_persen" class="block text-sm font-medium text-gray-700">Pajak (%)</label>
                    <input type="number" id="pajak_persen" name="pajak_persen" required min="0" max="100"
                           value="{{ old('pajak_persen', $cafe->pajak_persen) }}"
                           class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
                    @error('pajak_persen') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="service_persen" class="block text-sm font-medium text-gray-700">Service Charge (%)</label>
                    <input type="number" id="service_persen" name="service_persen" required min="0" max="100"
                           value="{{ old('service_persen', $cafe->service_persen) }}"
                           class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
                    @error('service_persen') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="logo" class="block text-sm font-medium text-gray-700">Logo Kafe (maks 2 MB, JPG/PNG/WEBP)</label>
                @if ($cafe->logo)
                    <img src="{{ asset('storage/'.$cafe->logo) }}" alt="Logo {{ $cafe->nama }}"
                         class="mb-2 mt-1 h-20 w-20 rounded-md object-cover">
                @endif
                <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp"
                       class="mt-1 block w-full text-sm text-gray-700">
                @error('logo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="hidden" name="aktif" value="0">
                <input type="checkbox" id="aktif" name="aktif" value="1"
                       class="rounded border-gray-300"
                       @checked(old('aktif', $cafe->aktif))>
                <label for="aktif" class="text-sm text-gray-700">Kafe aktif (menerima pesanan)</label>
            </div>

            <div class="pt-2 flex gap-3">
                <button type="submit" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>