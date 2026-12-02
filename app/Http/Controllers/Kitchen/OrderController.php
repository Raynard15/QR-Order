<?php

namespace App\Http\Controllers\Kitchen;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['table', 'items', 'payment'])
            ->whereIn('status', [
                OrderStatus::Pending->value,
                OrderStatus::Diproses->value,
                OrderStatus::Siap->value,
            ])
            ->oldest()
            ->get();

        $allowedStatuses = [
            OrderStatus::Diproses,
            OrderStatus::Siap,
            OrderStatus::Selesai,
        ];

        return view('kitchen.index', compact('orders', 'allowedStatuses'));
    }

    public function poll()
    {
        $latestId = (int) Order::max('id');
        $activeCount = Order::whereIn('status', [
            OrderStatus::Pending->value,
            OrderStatus::Diproses->value,
        ])->count();

        return response()->json([
            'latest_id' => $latestId,
            'active_count' => $activeCount,
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([
                OrderStatus::Diproses->value,
                OrderStatus::Siap->value,
                OrderStatus::Selesai->value,
            ])],
        ]);

        $order->update(['status' => $data['status']]);

        return back()->with('success', "Pesanan {$order->kode_order} diperbarui menjadi ".OrderStatus::from($data['status'])->label().'.');
    }
}