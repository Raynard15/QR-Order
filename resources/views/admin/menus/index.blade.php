<x-admin-layout>
    <x-slot name="header">Menu</x-slot>

    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.menus.create') }}"
           class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
            + Tambah Menu
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Foto</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($menus as $menu)
                    <tr>
                        <td class="px-4 py-3">
                            @if ($menu->foto)
                                <img src="{{ asset('storage/'.$menu->foto) }}" alt="{{ $menu->nama }}"
                                     class="h-12 w-12 rounded-md object-cover">
                            @else
                                <div class="flex h-12 w-12 items-center justify-center rounded-md bg-gray-100 text-xs text-gray-400">-</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $menu->nama }}</td>
                        <td class="px-4 py-3">{{ $menu->category->nama ?? '-' }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.menus.toggle', $menu) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="rounded-full px-3 py-1 text-xs font-medium
                                        {{ $menu->tersedia ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $menu->tersedia ? 'Tersedia' : 'Habis' }}
                                </button>
                            </form>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.menus.edit', $menu) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" class="inline"
                                  onsubmit="return confirm('Hapus menu {{ $menu->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada menu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>