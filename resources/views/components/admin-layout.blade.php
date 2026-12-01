@props(['header' => null])

@php
    $nav = [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
        ['Kategori', 'admin.categories.index', 'admin.categories.*'],
        ['Menu', 'admin.menus.index', 'admin.menus.*'],
        ['Meja & QR', 'admin.tables.index', 'admin.tables.*'],
        ['Pengguna', 'admin.users.index', 'admin.users.*'],
        ['Pengaturan', 'admin.settings.edit', 'admin.settings.*'],
        ['Laporan', null, null],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 antialiased" x-data="{ open: false }">

    <div x-show="open" x-cloak @click="open = false"
         class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>

    <aside class="fixed inset-y-0 left-0 z-40 w-64 bg-gray-900 text-gray-200 flex flex-col transform transition-transform lg:translate-x-0"
           :class="open ? 'translate-x-0' : '-translate-x-full'">
        <div class="px-6 py-5 border-b border-gray-800">
            <div class="text-lg font-bold text-white">{{ config('app.name') }}</div>
            <div class="text-xs text-gray-400 truncate">{{ auth()->user()->cafe->nama ?? '-' }}</div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
            @foreach ($nav as [$label, $route, $pattern])
                @if ($route)
                    <a href="{{ route($route) }}"
                       class="block rounded-md px-3 py-2 text-sm font-medium
                       {{ request()->routeIs($pattern) ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        {{ $label }}
                    </a>
                @else
                    <span class="block rounded-md px-3 py-2 text-sm text-gray-500 cursor-not-allowed">
                        {{ $label }} <span class="text-xs">(segera)</span>
                    </span>
                @endif
            @endforeach
        </nav>

        <div class="border-t border-gray-800 px-4 py-4 text-sm">
            <div class="text-gray-300 truncate">{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="text-gray-400 hover:text-white">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex items-center gap-3 bg-white px-4 py-4 shadow-sm sm:px-6">
            <button type="button" @click="open = true" class="lg:hidden text-gray-600" aria-label="Menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <h1 class="text-xl font-semibold text-gray-800">{{ $header }}</h1>
        </header>

        <main class="p-4 sm:p-6">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-md bg-red-100 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>