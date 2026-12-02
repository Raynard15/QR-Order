<?php

namespace App\Http\Controllers\Customer;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create(Request $request, Cafe $cafe)
    {
        if (! $cafe->aktif) {
            abort(403, 'Kafe sedang tidak aktif menerima pesanan.');
        }

        $cart = array_values($request->session()->get("qr_cart.{$cafe->id}", []));
        if (empty($cart)) {
            return redirect()->route('customer.menu', $cafe)
                ->with('error', 'Keranjang masih kosong.');
        }

        $tableId = $request->session()->get("qr_table.{$cafe->id}");
        $table = $tableId
            ? Table::withoutGlobalScopes()->where('cafe_id', $cafe->id)->where('id', $tableId)->first()
            : null;

        $summary = $this->calculateSummary($cart, $cafe);

        return view('customer.checkout', compact('cafe', 'table', 'cart') + $summary);
    }

    public function store(Request $request, Cafe $cafe)
    {
        if (! $cafe->aktif) {
            abort(403, 'Kafe sedang tidak aktif menerima pesanan.');
        }

        $cart = array_values($request->session()->get("qr_cart.{$cafe->id}", []));
        if (empty($cart)) {
            return redirect()->route('customer.menu', $cafe)
                ->with('error', 'Keranjang masih kosong.');
        }

        $data = $request->validate([
            'nama_customer' => ['required', 'string', 'max:120'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $tableId = $request->session()->get("qr_table.{$cafe->id}");
        $table = $tableId
            ? Table::withoutGlobalScopes()->where('cafe_id', $cafe->id)->where('id', $tableId)->where('aktif', true)->first()
            : null;

        // Re-validasi menu & harga dari database agar tidak bisa dimanipulasi dari session/client
        $freshItems = [];
        foreach ($cart as $item) {
            $menu = Menu::withoutGlobalScopes()
                ->where('cafe_id', $cafe->id)
                ->where('id', $item['menu_id'])
                ->where('tersedia', true)
                ->first();

            if (! $menu) {
                return redirect()->route('customer.menu', $cafe)
                    ->with('error', "Menu \"{$item['nama']}\" tidak tersedia. Silakan periksa kembali keranjang.");
            }

            $freshItems[] = [
                'menu_id' => $menu->id,
                'nama_menu' => $menu->nama,
                'harga' => (int) $menu->harga,
                'qty' => (int) $item['qty'],
                'catatan' => $item['catatan'] ?? null,
            ];
        }

        $summary = $this->calculateSummary($freshItems, $cafe);

        $order = DB::transaction(function () use ($cafe, $table, $data, $freshItems, $summary) {
            $kodeOrder = 'ORD-'.now()->format('ymd').'-'.strtoupper(Str::random(5));

            $order = Order::create([
                'cafe_id' => $cafe->id,
                'table_id' => $table?->id,
                'kode_order' => $kodeOrder,
                'nama_customer' => $data['nama_customer'],
                'status' => OrderStatus::Pending->value,
                'subtotal' => $summary['subtotal'],
                'pajak' => $summary['pajak'],
                'service' => $summary['service'],
                'total' => $summary['total'],
                'catatan' => $data['catatan'] ?? null,
            ]);

            foreach ($freshItems as $row) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $row['menu_id'],
                    'nama_menu' => $row['nama_menu'],
                    'harga' => $row['harga'],
                    'qty' => $row['qty'],
                    'catatan' => $row['catatan'],
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'metode' => PaymentMethod::Tunai->value,
                'status' => PaymentStatus::Pending->value,
                'jumlah' => $summary['total'],
            ]);

            return $order;
        });

        $request->session()->forget("qr_cart.{$cafe->id}");

        return redirect()->route('customer.orders.show', [$cafe, $order->kode_order])
            ->with('success', 'Pesanan berhasil dibuat. Silakan bayar di kasir.');
    }

    private function calculateSummary(array $items, Cafe $cafe): array
    {
        $subtotal = collect($items)->sum(fn ($item) => (int) $item['harga'] * (int) $item['qty']);
        $pajak = (int) round($subtotal * ((int) $cafe->pajak_persen / 100));
        $service = (int) round($subtotal * ((int) $cafe->service_persen / 100));
        $total = $subtotal + $pajak + $service;

        return compact('subtotal', 'pajak', 'service', 'total');
    }
}