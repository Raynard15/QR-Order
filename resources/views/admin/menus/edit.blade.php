<x-admin-layout>
    <x-slot name="header">Edit Menu</x-slot>

    <form method="POST" action="{{ route('admin.menus.update', $menu) }}" enctype="multipart/form-data"
          class="max-w-xl rounded-lg bg-white p-6 shadow-sm">
        @method('PUT')
        @include('admin.menus._form')
    </form>
</x-admin-layout>