<x-admin-layout>
    <x-slot name="header">Tambah Pengguna</x-slot>

    <div class="max-w-xl rounded-lg bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @include('admin.users._form')
        </form>
    </div>
</x-admin-layout>