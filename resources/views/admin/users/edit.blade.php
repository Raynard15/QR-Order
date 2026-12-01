<x-admin-layout>
    <x-slot name="header">Edit Pengguna</x-slot>

    <div class="max-w-xl rounded-lg bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @method('PUT')
            @include('admin.users._form')
        </form>
    </div>
</x-admin-layout>