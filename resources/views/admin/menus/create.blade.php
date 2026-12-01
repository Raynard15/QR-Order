<x-admin-layout>
    <x-slot name="header">Tambah Menu</x-slot>

    <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data"
          class="max-w-xl rounded-lg bg-white p-6 shadow-sm">
        @include('admin.menus._form')
    </form>
</x-admin-layout>edit.blade.php