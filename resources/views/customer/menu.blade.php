<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $cafe->nama }} - Menu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 pb-24">
    <header class="sticky top-0 z-20 bg-white shadow-sm">
        <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-3">
            <div class="flex items-center gap-3">
                @if ($cafe->logo)
                    <img src="{{ asset('storage/'.$cafe->logo) }}" alt="{{ $cafe->nama }}"
                         class="h-10 w-10 rounded-full object-cover">
                @endif
                <div>
                    <h1 class="text-base font-bold">{{ $cafe->nama }}</h1>
                    <p class="text-xs text-gray-500">
                        {{ $table ? 'Meja '.$table->nomor_meja : 'Scan QR meja untuk menautkan meja' }}
                    </p>
                </div>
            </div>
            <a href="{{ route('customer.checkout.create', $cafe) }}"
               class="rounded-md bg-gray-900 px-3 py-2 text-xs font-medium text-white hover:bg-gray-700">
                Keranjang ({{ $cartCount }})
            </a>
        </div>

        <div class="mx-auto flex max-w-4xl gap-2 overflow-x-auto border-t border-gray-100 px-4 py-2 text-sm">
            <a href="{{ route('customer.menu', $cafe) }}"
               class="shrink-0 rounded-full px-3 py-1 {{ empty($activeCategoryId) ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700' }}">
                Semua
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('customer.menu', [$cafe, 'category' => $category->id]) }}"
                   class="shrink-0 rounded-full px-3 py-1 {{ (string) $activeCategoryId === (string) $category->id ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700' }}">
                    {{ $category->nama }}
                </a>
            @endforeach
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 pt-4">
        @if (session('success'))
            <div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-md bg-red-100 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        @foreach ($categories as $category)
            @if (!empty($activeCategoryId) && (string) $activeCategoryId !== (string) $category->id)
                @continue
            @endif

            <section class="mb-6">
                <h2 class="mb-3 text-lg font-semibold text-gray-800">{{ $category->nama }}</h2>

                @if ($category->menus->isEmpty())
                    <p class="rounded-lg bg-white p-4 text-sm text-gray-500">Belum ada menu tersedia di kategori ini.</p>
                @else
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach ($category->menus as $menu)
                            <div class="flex gap-3 rounded-lg bg-white p-3 shadow-sm">
                                @if ($menu->foto)
                                    <img src="{{ asset('storage/'.$menu->foto) }}" alt="{{ $menu->nama }}"
                                         class="h-20 w-20 shrink-0 rounded-md object-cover">
                                @else
                                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-md bg-gray-100 text-xs text-gray-400">
                                        No Foto
                                    </div>
                                @endif

                                <div class="flex flex-1 flex-col justify-between">
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $menu->nama }}</div>
                                        @if ($menu->deskripsi)
                                            <p class="line-clamp-2 text-xs text-gray-500">{{ $menu->deskripsi }}</p>
                                        @endif
                                    </div>

                                    <div class="mt-2 flex items-center justify-between">
                                        <span class="text-sm font-bold text-gray-900">
                                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                        </span>

                                        <form method="POST" action="{{ route('customer.cart.add', $cafe) }}">
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                            <input type="hidden" name="qty" value="1">
                                            <button type="submit"
                                                    class="rounded-md bg-gray-900 px-3 py-1.5 text-xs font-medium text-white hover:bg-gray-700">
                                                + Tambah
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endforeach
    </main>

    @if ($cartCount > 0)
        <div class="fixed inset-x-0 bottom-0 z-20 border-t border-gray-200 bg-white p-3 shadow-lg">
            <div class="mx-auto flex max-w-4xl items-center justify-between">
                <div class="text-sm">
                    <span class="font-semibold">{{ $cartCount }} item</span> di keranjang
                </div>
                <a href="{{ route('customer.checkout.create', $cafe) }}"
                   class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    Lanjut Checkout
                </a>
            </div>
        </div>
    @endif
</body>
</html>