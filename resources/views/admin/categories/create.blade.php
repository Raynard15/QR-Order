<x-admin-layout>
    <x-slot name="header">Tambah Kategori</x-slot>

    <form method="POST" action="{{ route('admin.categories.store') }}"
          class="max-w-xl rounded-lg bg-white p-6 shadow-sm">
        @include('admin.categories._form')
    </form>
</x-admin-layout>