<x-admin-layout>
    <x-slot name="header">Dashboard</x-slot>

    <p class="mb-6 text-gray-600">
        Halo, {{ auth()->user()->name }}. Kafe: <strong>{{ auth()->user()->cafe->nama }}</strong>.
    </p>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-lg bg-white p-5 shadow-sm">
            <div class="text-sm text-gray-500">Kategori</div>
            <div class="mt-1 text-3xl font-bold">{{ $totalKategori }}</div>
        </div>
        <div class="rounded-lg bg-white p-5 shadow-sm">
            <div class="text-sm text-gray-500">Menu</div>
            <div class="mt-1 text-3xl font-bold">{{ $totalMenu }}</div>
        </div>
        <div class="rounded-lg bg-white p-5 shadow-sm">
            <div class="text-sm text-gray-500">Meja</div>
            <div class="mt-1 text-3xl font-bold">{{ $totalMeja }}</div>
        </div>
    </div>
</x-admin-layout>