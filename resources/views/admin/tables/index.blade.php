<x-admin-layout>
    <x-slot name="header">Meja & QR</x-slot>

    <div class="mb-4 flex flex-wrap justify-end gap-2">
        <a href="{{ route('admin.tables.print') }}" target="_blank"
           class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
            Cetak semua QR
        </a>
        <a href="{{ route('admin.tables.create') }}"
           class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
            + Tambah Meja
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Nomor meja</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Jumlah pesanan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($tables as $table)
                    <tr>
                        <td class="px-4 py-3 font-medium">Meja {{ $table->nomor_meja }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-3 py-1 text-xs font-medium
                                {{ $table->aktif ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                {{ $table->aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $table->orders_count }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.tables.qr', $table) }}" target="_blank"
                               class="text-gray-700 hover:underline">QR</a>
                            <a href="{{ route('admin.tables.edit', $table) }}"
                               class="ml-3 text-blue-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.tables.regenerate', $table) }}" class="inline"
                                  onsubmit="return confirm('Buat ulang QR meja ini? QR lama yang sudah dicetak tidak akan berlaku lagi.')">
                                @csrf
                                <button type="submit" class="ml-3 text-amber-600 hover:underline">Reset QR</button>
                            </form>
                            <form method="POST" action="{{ route('admin.tables.destroy', $table) }}" class="inline"
                                  onsubmit="return confirm('Hapus meja {{ $table->nomor_meja }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada meja.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>