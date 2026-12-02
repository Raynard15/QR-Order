<?php

namespace App\Http\Controllers\Cashier;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');

        $query = Order::with(['table', 'items', 'payment'])
            ->latest();

        if ($statusFilter && in_array($statusFilter, array_column(OrderStatus::cases(), 'value'), true)) {
            $query->where('status', $statusFilter);
        }

        $orders = $query->take(50)->get();
        $statuses = OrderStatus::cases();

        return view('cashier.index', compact('orders', 'statuses', 'statusFilter'));
    }

    public function poll(Request $request)
    {
        $latestId = (int) Order::max('id');
        $pendingCount = Order::where('status', OrderStatus::Pending->value)->count();

        return response()->json([
            'latest_id' => $latestId,
            'pending_count' => $pendingCount,
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_column(OrderStatus::cases(), 'value'))],
        ]);

        $order->update(['status' => $data['status']]);

        return back()->with('success', "Status pesanan {$order->kode_order} diubah menjadi ".OrderStatus::from($data['status'])->label().'.');
    }

    public function markCashPaid(Order $order)
    {
        $payment = $order->payment;

        if (! $payment) {
            return back()->with('error', 'Data pembayaran pesanan tidak ditemukan.');
        }

        $payment->update([
            'status' => PaymentStatus::Paid->value,
            'paid_at' => now(),
        ]);

        if ($order->status === OrderStatus::Pending) {
            $order->update(['status' => OrderStatus::Diproses->value]);
        }

        return back()->with('success', "Pembayaran tunai pesanan {$order->kode_order} ditandai LUNAS.");
    }
}