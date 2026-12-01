@csrf

<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
        <input type="text" id="name" name="name" required maxlength="120"
               value="{{ old('name', $user->name ?? '') }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" id="email" name="email" required maxlength="150"
               value="{{ old('email', $user->email ?? '') }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
        @php
            $currentRole = old('role', isset($user) ? $user->role->value : 'kasir');
        @endphp
        <select id="role" name="role" required
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
            @foreach ($roles as $role)
                <option value="{{ $role->value }}" @selected($currentRole === $role->value)>
                    {{ ucfirst($role->value) }}
                </option>
            @endforeach
        </select>
        @error('role') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-gray-700">
            Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}
        </label>
        <input type="password" id="password" name="password" {{ isset($user) ? '' : 'required' }}
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" {{ isset($user) ? '' : 'required' }}
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
        Simpan
    </button>
    <a href="{{ route('admin.users.index') }}"
       class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Batal</a>
</div>