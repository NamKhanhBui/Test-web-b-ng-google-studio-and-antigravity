<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class OrderTrackingController extends Controller
{
    public function trackForm(Request $request)
    {
        $order = null;
        $lookupError = null;

        if ($request->filled('order_code')) {
            $code = strtoupper(trim($request->input('order_code')));
            $phone = trim((string) $request->input('phone', ''));

            $candidate = Order::where('order_code', $code)->first();
            if (!$candidate) {
                $lookupError = "Không tìm thấy đơn hàng với mã {$code}.";
            } else {
                $isOwner = Auth::check() && (Auth::user()->isAdmin() || (int) $candidate->user_id === (int) Auth::id());
                $inSession = in_array($candidate->order_code, session('recent_order_codes', []), true);
                $phoneMatches = $phone !== '' && $candidate->customer_phone === $phone;

                if ($isOwner || $inSession || $phoneMatches) {
                    $verified = session('verified_tracked_orders', []);
                    $verified[] = $candidate->order_code;
                    session(['verified_tracked_orders' => array_values(array_unique($verified))]);

                    return redirect()->route('orders.show', $candidate->order_code);
                }

                $lookupError = 'Vui lòng nhập đúng số điện thoại đặt hàng để xem chi tiết đơn hàng.';
            }
        }

        $recentOrders = Auth::check()
            ? Auth::user()->orders()->latest()->take(5)->get()
            : Order::whereIn('order_code', session('recent_order_codes', []))->latest()->get();

        return view('orders.track', compact('order', 'lookupError', 'recentOrders'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrderView($order);

        $order->load(['items.food', 'statusHistories.actor', 'paymentTransactions', 'promotion']);

        return view('orders.show', compact('order'));
    }

    public function statusPoll(Order $order)
    {
        $this->authorizeOrderView($order);

        return response()->json([
            'status' => $order->status,
            'status_label' => $order->status_label,
            'payment_status' => $order->payment_status,
            'payment_status_label' => $order->payment_status_label,
            'histories_count' => $order->statusHistories()->count(),
            'updated_at' => $order->updated_at?->toIso8601String(),
        ]);
    }

    public function cancel(Request $request, Order $order, OrderService $orderService)
    {
        $this->authorizeOrderView($order);

        $validated = $request->validate([
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $orderService->cancelOrder(
                $order,
                $validated['cancel_reason'] ?? null,
                Auth::id()
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order->order_code)
            ->with('success', "Đơn hàng {$order->order_code} đã được hủy.");
    }

    private function authorizeOrderView(Order $order): void
    {
        $user = Auth::user();
        if ($user && ($user->isAdmin() || (int) $order->user_id === (int) $user->id)) {
            return;
        }

        $allowedCodes = array_merge(
            session('recent_order_codes', []),
            session('verified_tracked_orders', [])
        );

        if (in_array($order->order_code, $allowedCodes, true)) {
            return;
        }

        abort(403, 'Bạn cần đăng nhập hoặc tra cứu bằng mã đơn + số điện thoại để xem đơn hàng này.');
    }
}
