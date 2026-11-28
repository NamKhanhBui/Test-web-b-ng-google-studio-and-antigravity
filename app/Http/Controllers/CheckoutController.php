<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class CheckoutController extends Controller
{
    public function index(CartService $cartService)
    {
        $summary = $cartService->getSummary();
        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Giỏ hàng của bạn đang trống. Hãy chọn món trước khi đặt hàng.');
        }

        $user = Auth::user();
        $addresses = $user ? $user->addresses()->orderByDesc('is_default')->get() : collect();

        return view('checkout.index', compact('summary', 'user', 'addresses'));
    }

    public function store(Request $request, OrderService $orderService)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cod,sandbox_vnpay,sandbox_momo,sandbox_card'],
        ], [
            'customer_name.required' => 'Vui lòng nhập họ tên người nhận.',
            'customer_phone.required' => 'Vui lòng nhập số điện thoại nhận hàng.',
            'delivery_address.required' => 'Vui lòng nhập địa chỉ giao hàng.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
        ]);

        try {
            $order = $orderService->createFromCart(
                $validated,
                $validated['payment_method'],
                Auth::id()
            );
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        // Remember order codes created in this browser session for guest tracking
        $recent = session('recent_order_codes', []);
        $recent[] = $order->order_code;
        session(['recent_order_codes' => array_values(array_unique($recent))]);

        if ($order->payment_method === 'cod') {
            return redirect()->route('orders.show', $order->order_code)
                ->with('success', "Đặt hàng thành công! Mã đơn của bạn là {$order->order_code}.");
        }

        return redirect()->route('sandbox.payment', $order->order_code);
    }

    public function sandboxShow(Order $order)
    {
        $this->authorizeOrderSession($order);

        if ($order->payment_method === 'cod') {
            return redirect()->route('orders.show', $order->order_code);
        }

        $order->load(['items', 'paymentTransactions']);

        return view('checkout.sandbox', compact('order'));
    }

    public function sandboxComplete(Request $request, Order $order, OrderService $orderService)
    {
        $this->authorizeOrderSession($order);

        $validated = $request->validate([
            'outcome' => ['required', 'in:success,failed,cancelled'],
        ]);

        if ($order->payment_status === Order::PAYMENT_PAID) {
            return redirect()->route('orders.show', $order->order_code)
                ->with('success', 'Đơn hàng này đã được thanh toán trước đó.');
        }

        $orderService->processSandboxPayment($order, $validated['outcome'], Auth::id());

        if ($validated['outcome'] === 'success') {
            return redirect()->route('orders.show', $order->order_code)
                ->with('success', "Thanh toán Sandbox thành công cho đơn {$order->order_code}!");
        }

        return redirect()->route('orders.show', $order->order_code)
            ->with('error', 'Thanh toán Sandbox chưa hoàn tất. Bạn có thể thanh toán lại hoặc theo dõi đơn.');
    }

    private function authorizeOrderSession(Order $order): void
    {
        $user = Auth::user();
        $recent = session('recent_order_codes', []);

        if ($user && ($user->isAdmin() || (int) $order->user_id === (int) $user->id)) {
            return;
        }

        if (in_array($order->order_code, $recent, true)) {
            return;
        }

        abort(403, 'Bạn không có quyền truy cập giao dịch này.');
    }
}
