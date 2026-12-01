<x-admin-layout>
    <x-slot name="header">Edit Meja</x-slot>

    <form method="POST" action="{{ route('admin.tables.update', $table) }}"
          class="max-w-xl rounded-lg bg-white p-6 shadow-sm">
        @method('PUT')
        @include('admin.tables._form')
    </form>
</x-admin-layout>