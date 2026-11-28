<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items'])->latest();

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('order_code', 'like', "%{$keyword}%")
                    ->orWhere('customer_name', 'like', "%{$keyword}%")
                    ->orWhere('customer_phone', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status') && array_key_exists($request->input('status'), Order::STATUS_LABELS)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('payment_status') && array_key_exists($request->input('payment_status'), Order::PAYMENT_STATUS_LABELS)) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        $orders = $query->paginate(12)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.food', 'statusHistories.actor', 'paymentTransactions', 'promotion']);

        $nextStepMap = [
            Order::STATUS_PENDING => Order::STATUS_CONFIRMED,
            Order::STATUS_CONFIRMED => Order::STATUS_PREPARING,
            Order::STATUS_PREPARING => Order::STATUS_DELIVERING,
            Order::STATUS_DELIVERING => Order::STATUS_COMPLETED,
        ];

        $nextStatus = $nextStepMap[$order->status] ?? null;

        return view('admin.orders.show', compact('order', 'nextStatus'));
    }

    public function updateStatus(Request $request, Order $order, OrderService $orderService)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', array_keys(Order::STATUS_LABELS))],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $orderService->updateOrderStatus(
                $order,
                $validated['status'],
                $validated['note'] ?? null,
                Auth::id()
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $label = Order::STATUS_LABELS[$validated['status']] ?? $validated['status'];

        return redirect()->route('admin.orders.show', $order->order_code)
            ->with('success', "Đã cập nhật đơn {$order->order_code} sang trạng thái \"{$label}\".");
    }
}
