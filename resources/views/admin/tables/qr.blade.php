<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak QR Meja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            .qr-card { break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-gray-100 p-6">
    <div class="no-print mb-6 flex items-center gap-3">
        <button onclick="window.print()"
                class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
            Cetak
        </button>
        <a href="{{ route('admin.tables.index') }}" class="text-sm text-gray-600 hover:underline">Kembali</a>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($items as $item)
            <div class="qr-card rounded-lg border border-gray-300 bg-white p-6 text-center">
                <div class="text-sm text-gray-500">{{ $item['cafe'] }}</div>
                <div class="mt-1 text-2xl font-bold">Meja {{ $item['meja'] }}</div>
                <div class="mx-auto my-4 w-fit">{!! $item['svg'] !!}</div>
                <div class="text-sm text-gray-700">Scan untuk memesan</div>
            </div>
        @endforeach
    </div>
</body>
</html>