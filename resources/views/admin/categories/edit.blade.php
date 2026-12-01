<x-admin-layout>
    <x-slot name="header">Edit Kategori</x-slot>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}"
          class="max-w-xl rounded-lg bg-white p-6 shadow-sm">
        @method('PUT')
        @include('admin.categories._form')
    </form>
</x-admin-layout>