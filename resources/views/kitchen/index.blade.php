<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Halaman Dapur</h2>
            <span class="text-xs text-gray-500">Auto-polling aktif tiap 8 detik</span>
        </div>
    </x-slot>

    <div class="py-8" x-data="kitchenPoller('{{ route('kitchen.poll') }}', {{ $orders->max('id') ?? 0 }})">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div x-show="hasNewOrder" x-cloak
                 class="flex items-center justify-between rounded-lg bg-amber-100 border border-amber-300 px-4 py-3 text-sm text-amber-900">
                <span>Ada pesanan baru untuk dapur!</span>
                <button type="button" @click="window.location.reload()"
                        class="rounded-md bg-amber-900 px-3 py-1 text-xs font-medium text-white hover:bg-amber-800">
                    Muat Ulang Antrean
                </button>
            </div>

            @if (session('success'))
                <div class="rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse ($orders as $order)
                    <div class="bg-white shadow-sm sm:rounded-lg p-5 border border-gray-100 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between border-b border-gray-100 pb-2.5">
                                <div>
                                    <div class="font-bold text-gray-900">{{ $order->kode_order }}</div>
                                    <div class="text-xs text-gray-500">
                                        Meja {{ $order->table->nomor_meja ?? '-' }} · {{ $order->nama_customer }}
                                    </div>
                                </div>
                                <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-800">
                                    {{ $order->status->label() }}
                                </span>
                            </div>

                            @if ($order->catatan)
                                <div class="mt-2 rounded bg-amber-50 px-2.5 py-1.5 text-xs text-amber-800">
                                    Catatan order: {{ $order->catatan }}
                                </div>
                            @endif

                            <ul class="my-3 space-y-2 text-sm">
                                @foreach ($order->items as $item)
                                    <li class="flex justify-between gap-2">
                                        <div>
                                            <span class="font-semibold">{{ $item->qty }}x</span>
                                            <span>{{ $item->nama_menu }}</span>
                                            @if ($item->catatan)
                                                <div class="text-xs text-gray-500">Catatan: {{ $item->catatan }}</div>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <form method="POST" action="{{ route('kitchen.orders.status', $order) }}" class="pt-3 border-t border-gray-100 flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="flex-1 rounded-md border-gray-300 text-xs py-1.5">
                                @foreach ($allowedStatuses as $st)
                                    <option value="{{ $st->value }}" @selected($order->status === $st)>
                                        {{ $st->label() }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit"
                                    class="rounded-md bg-gray-900 px-3 py-1.5 text-xs font-medium text-white hover:bg-gray-700">
                                Simpan
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="col-span-full bg-white shadow-sm sm:rounded-lg p-8 text-center text-sm text-gray-500">
                        Antrean pesanan dapur kosong.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        function kitchenPoller(pollUrl, initialLatestId) {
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
                        osc.frequency.value = 740;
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