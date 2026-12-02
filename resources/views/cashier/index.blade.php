<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Halaman Kasir</h2>
            <span class="text-xs text-gray-500">Auto-polling aktif tiap 8 detik</span>
        </div>
    </x-slot>

    <div class="py-8" x-data="orderPoller('{{ route('cashier.poll') }}', {{ $orders->max('id') ?? 0 }})">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div x-show="hasNewOrder" x-cloak
                 class="flex items-center justify-between rounded-lg bg-amber-100 border border-amber-300 px-4 py-3 text-sm text-amber-900">
                <span>Ada pesanan baru masuk!</span>
                <button type="button" @click="window.location.reload()"
                        class="rounded-md bg-amber-900 px-3 py-1 text-xs font-medium text-white hover:bg-amber-800">
                    Muat Ulang Daftar
                </button>
            </div>

            @if (session('success'))
                <div class="rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="rounded-md bg-red-100 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
            @endif

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('cashier.index') }}"
                   class="rounded-md px-3 py-1.5 text-xs font-medium {{ empty($statusFilter) ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-300' }}">
                    Semua
                </a>
                @foreach ($statuses as $st)
                    <a href="{{ route('cashier.index', ['status' => $st->value]) }}"
                       class="rounded-md px-3 py-1.5 text-xs font-medium {{ $statusFilter === $st->value ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-300' }}">
                        {{ $st->label() }}
                    </a>
                @endforeach
            </div>

            <div class="space-y-3">
                @forelse ($orders as $order)
                    <div class="bg-white shadow-sm sm:rounded-lg p-5 border border-gray-100">
                        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 pb-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-base text-gray-900">{{ $order->kode_order }}</span>
                                    <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-800">
                                        {{ $order->status->label() }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mt-0.5">
                                    Pemesan: <strong>{{ $order->nama_customer }}</strong>
                                    · Meja: <strong>{{ $order->table->nomor_meja ?? '-' }}</strong>
                                    · {{ $order->created_at?->format('H:i') }}
                                </p>
                                @if ($order->catatan)
                                    <p class="text-xs text-amber-700 mt-1">Catatan: {{ $order->catatan }}</p>
                                @endif
                            </div>

                            <div class="text-right">
                                <div class="text-base font-bold text-gray-900">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </div>
                                @php
                                    $payMethod = $order->payment?->metode->value ?? 'tunai';
                                    $payStatus = $order->payment?->status->value ?? 'pending';
                                @endphp
                                <div class="text-xs mt-0.5 {{ $payStatus === 'paid' ? 'text-green-700 font-semibold' : 'text-amber-700 font-semibold' }}">
                                    {{ strtoupper($payMethod) }} · {{ strtoupper($payStatus) }}
                                </div>
                            </div>
                        </div>

                        <div class="my-3 divide-y divide-gray-100 text-sm">
                            @foreach ($order->items as $item)
                                <div class="flex justify-between py-1.5">
                                    <div>
                                        <span class="font-medium">{{ $item->nama_menu }}</span>
                                        <span class="text-gray-500">x{{ $item->qty }}</span>
                                        @if ($item->catatan)
                                            <span class="text-xs text-gray-500">({{ $item->catatan }})</span>
                                        @endif
                                    </div>
                                    <span>Rp {{ number_format($item->harga * $item->qty, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-gray-100">
                            <div>
                                @if ($payStatus !== 'paid')
                                    <form method="POST" action="{{ route('cashier.orders.pay-cash', $order) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-md bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-700">
                                            Tandai Lunas (Tunai)
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-emerald-700">
                                        Lunas {{ $order->payment?->paid_at ? '('.$order->payment->paid_at->format('H:i').')' : '' }}
                                    </span>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('cashier.orders.status', $order) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="rounded-md border-gray-300 text-xs py-1.5">
                                    @foreach ($statuses as $st)
                                        <option value="{{ $st->value }}" @selected($order->status === $st)>
                                            {{ $st->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                        class="rounded-md bg-gray-900 px-3 py-1.5 text-xs font-medium text-white hover:bg-gray-700">
                                    Update Status
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white shadow-sm sm:rounded-lg p-8 text-center text-sm text-gray-500">
                        Belum ada pesanan masuk.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        function orderPoller(pollUrl, initialLatestId) {
            return {
                latestId: initialLatestId,
                hasNewOrder: false,
                init() {
                    setInterval(async () => {
                        try {
                            const res = await fetch(pollUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                            if (!res.ok) return;
                            const data = await res.json();
                            if (data.latest_id && data.latest_id > this.latestId && !this.hasNewOrder) {
                                this.hasNewOrder = true;
                                this.playBeep();
                            }
                        } catch (e) {}
                    }, 8000);
                },
                playBeep() {
                    try {
                        const ctx = new (window.AudioContext || window.webkitAudioContext)();
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'sine';
                        osc.frequency.value = 880;
                        gain.gain.value = 0.08;
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start();
                        setTimeout(() => { osc.stop(); ctx.close(); }, 220);
                    } catch (e) {}
                }
            };
        }
    </script>
</x-app-layout>