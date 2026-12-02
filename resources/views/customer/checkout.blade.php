<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - {{ $cafe->nama }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 py-6">
    <div class="mx-auto max-w-3xl px-4">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold">Keranjang & Checkout</h1>
                <p class="text-sm text-gray-500">
                    {{ $cafe->nama }} · {{ $table ? 'Meja '.$table->nomor_meja : 'Tanpa nomor meja' }}
                </p>
            </div>
            <a href="{{ route('customer.menu', $cafe) }}" class="text-sm text-blue-600 hover:underline">
                + Tambah Menu
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-md bg-red-100 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        <div class="space-y-4">
            <div class="rounded-lg bg-white p-4 shadow-sm">
                <h2 class="mb-3 text-base font-semibold">Daftar Item</h2>
                <div class="divide-y divide-gray-100">
                    @foreach ($cart as $item)
                        <div class="flex items-center justify-between gap-3 py-3 text-sm">
                            <div>
                                <div class="font-medium">{{ $item['nama'] }}</div>
                                <div class="text-xs text-gray-500">
                                    Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                    @if (!empty($item['catatan']))
                                        · Catatan: {{ $item['catatan'] }}
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('customer.cart.update', [$cafe, $item['key']]) }}" class="flex items-center gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="qty" min="0" max="50" value="{{ $item['qty'] }}"
                                           class="w-16 rounded-md border-gray-300 px-2 py-1 text-sm">
                                    <button type="submit" class="rounded border border-gray-300 px-2 py-1 text-xs hover:bg-gray-50">
                                        Update
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('customer.cart.remove', [$cafe, $item['key']]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 space-y-1 border-t border-gray-200 pt-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if ($cafe->pajak_persen > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Pajak ({{ $cafe->pajak_persen }}%)</span>
                            <span>Rp {{ number_format($pajak, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if ($cafe->service_persen > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Service Charge ({{ $cafe->service_persen }}%)</span>
                            <span>Rp {{ number_format($service, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-bold">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('customer.checkout.store', $cafe) }}"
                  class="rounded-lg bg-white p-4 shadow-sm space-y-4">
                @csrf
                <h2 class="text-base font-semibold">Data Pemesan & Pembayaran (Tunai)</h2>

                <div>
                    <label for="nama_customer" class="block text-sm font-medium text-gray-700">Nama Anda</label>
                    <input type="text" id="nama_customer" name="nama_customer" required maxlength="120"
                           value="{{ old('nama_customer') }}"
                           class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">
                    @error('nama_customer') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="catatan" class="block text-sm font-medium text-gray-700">Catatan Pesanan (opsional)</label>
                    <textarea id="catatan" name="catatan" rows="2" maxlength="500"
                              class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">{{ old('catatan') }}</textarea>
                    @error('catatan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="rounded-md bg-gray-50 px-3 py-2 text-xs text-gray-600">
                    Metode pembayaran: <strong>Tunai di Kasir</strong>. Pesanan akan masuk ke antrean dan dibayar di kasir.
                </div>

                <button type="submit"
                        class="w-full rounded-md bg-gray-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-gray-700">
                    Buat Pesanan
                </button>
            </form>
        </div>
    </div>
</body>
</html>