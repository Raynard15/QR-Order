<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Status Pesanan {{ $order->kode_order }} - {{ $cafe->nama }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 py-6">
    <div class="mx-auto max-w-xl px-4">
        @if (session('success'))
            <div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif

        <div class="rounded-lg bg-white p-6 shadow-sm space-y-4">
            <div class="border-b border-gray-100 pb-3">
                <div class="text-xs text-gray-500">{{ $cafe->nama }}</div>
                <h1 class="text-xl font-bold">Kode: {{ $order->kode_order }}</h1>
                <p class="text-sm text-gray-600">
                    Pemesan: <strong>{{ $order->nama_customer }}</strong>
                    @if ($order->table)
                        · <strong>Meja {{ $order->table->nomor_meja }}</strong>
                    @endif
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 text-sm">
                <div class="rounded-md bg-gray-50 p-3">
                    <div class="text-xs text-gray-500">Status Pesanan</div>
                    <div class="mt-0.5 font-semibold">{{ $order->status->label() }}</div>
                </div>
                <div class="rounded-md bg-gray-50 p-3">
                    <div class="text-xs text-gray-500">Pembayaran</div>
                    <div class="mt-0.5 font-semibold">
                        {{ strtoupper($order->payment->metode->value ?? 'tunai') }} · {{ strtoupper($order->payment->status->value ?? 'pending') }}
                    </div>
                </div>
            </div>

            <div class="divide-y divide-gray-100 border-t border-b border-gray-100 text-sm">
                @foreach ($order->items as $item)
                    <div class="flex justify-between py-2">
                        <div>
                            <span class="font-medium">{{ $item->nama_menu }}</span>
                            <span class="text-gray-500">x{{ $item->qty }}</span>
                        </div>
                        <span>Rp {{ number_format($item->harga * $item->qty, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="space-y-1 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if ($order->pajak > 0)
                    <div class="flex justify-between text-gray-600">
                        <span>Pajak</span>
                        <span>Rp {{ number_format($order->pajak, 0, ',', '.') }}</span>
                    </div>
                @endif
                @if ($order->service > 0)
                    <div class="flex justify-between text-gray-600">
                        <span>Service</span>
                        <span>Rp {{ number_format($order->service, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-bold">
                    <span>Total Bayar</span>
                    <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="pt-2">
                <a href="{{ route('customer.menu', $cafe) }}"
                   class="inline-block rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    Pesan Lagi
                </a>
            </div>
        </div>
    </div>
</body>
</html>