<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\Order;

class OrderStatusController extends Controller
{
    public function show(Cafe $cafe, string $kodeOrder)
    {
        $order = Order::withoutGlobalScopes()
            ->where('cafe_id', $cafe->id)
            ->where('kode_order', $kodeOrder)
            ->with(['table', 'items', 'payment'])
            ->firstOrFail();

        return view('customer.status', compact('cafe', 'order'));
    }
}
