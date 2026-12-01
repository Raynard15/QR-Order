<x-admin-layout>
    <x-slot name="header">Tambah Meja</x-slot>

    <form method="POST" action="{{ route('admin.tables.store') }}"
          class="max-w-xl rounded-lg bg-white p-6 shadow-sm">
        @include('admin.tables._form')
    </form>
</x-admin-layout>