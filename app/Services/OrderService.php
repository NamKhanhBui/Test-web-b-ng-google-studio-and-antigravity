<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\PaymentTransaction;
use App\Models\Promotion;
use App\Models\PromotionUsage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function createFromCart(array $customerData, string $paymentMethod, ?int $userId = null): Order
    {
        $summary = $this->cartService->getSummary();

        if ($summary['items']->isEmpty()) {
            throw new RuntimeException('Giỏ hàng của bạn đang trống.');
        }

        return DB::transaction(function () use ($summary, $customerData, $paymentMethod, $userId) {
            /** @var Promotion|null $promotion */
            $promotion = $summary['promotion'];
            $discountAmount = $summary['discount_amount'];

            if ($promotion) {
                $promotion = Promotion::lockForUpdate()->find($promotion->id);
                if (!$promotion || ($promotion->usage_limit !== null && $promotion->used_count >= $promotion->usage_limit)) {
                    throw new RuntimeException('Mã giảm giá vừa hết lượt sử dụng. Vui lòng kiểm tra lại.');
                }
            }

            $orderCode = $this->generateOrderCode();

            $order = Order::create([
                'order_code' => $orderCode,
                'user_id' => $userId,
                'promotion_id' => $promotion?->id,
                'coupon_code' => $promotion?->code,
                'customer_name' => $customerData['customer_name'],
                'customer_phone' => $customerData['customer_phone'],
                'customer_email' => $customerData['customer_email'] ?? null,
                'delivery_address' => $customerData['delivery_address'],
                'note' => $customerData['note'] ?? null,
                'subtotal' => $summary['subtotal'],
                'discount_amount' => $discountAmount,
                'shipping_fee' => $summary['shipping_fee'],
                'total_amount' => $summary['total_amount'],
                'payment_method' => $paymentMethod,
                'payment_status' => Order::PAYMENT_UNPAID,
                'status' => Order::STATUS_PENDING,
            ]);

            foreach ($summary['items'] as $cartItem) {
                $food = $cartItem->food;
                OrderItem::create([
                    'order_id' => $order->id,
                    'food_id' => $food->id,
                    'food_name' => $food->name,
                    'food_image' => $food->image,
                    'unit_price' => $cartItem->unit_price,
                    'quantity' => $cartItem->quantity,
                    'selected_options' => $cartItem->selected_options,
                    'extra_price' => $cartItem->extra_price,
                    'total_price' => $cartItem->line_total,
                    'note' => $cartItem->note,
                ]);

                $food->increment('sold_count', $cartItem->quantity);
            }

            $paymentNote = $paymentMethod === 'cod'
                ? 'Đơn hàng COD đã được tạo, đang chờ nhà hàng xác nhận.'
                : 'Đơn hàng đã được tạo, chờ hoàn tất thanh toán Sandbox (' . (Order::PAYMENT_METHOD_LABELS[$paymentMethod] ?? $paymentMethod) . ').';

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => Order::STATUS_PENDING,
                'title' => 'Đơn hàng đã được tạo',
                'note' => $paymentNote,
                'changed_by' => $userId,
            ]);

            PaymentTransaction::create([
                'order_id' => $order->id,
                'transaction_code' => $this->generateTransactionCode($paymentMethod),
                'gateway' => $paymentMethod,
                'amount' => $order->total_amount,
                'status' => 'pending',
                'is_sandbox' => $paymentMethod !== 'cod',
                'payload' => [
                    'mode' => $paymentMethod === 'cod' ? 'cod' : 'sandbox',
                    'initiated_at' => now()->toIso8601String(),
                ],
            ]);

            if ($promotion && $discountAmount > 0) {
                $promotion->increment('used_count');
                PromotionUsage::create([
                    'promotion_id' => $promotion->id,
                    'user_id' => $userId,
                    'order_id' => $order->id,
                    'discount_amount' => $discountAmount,
                ]);
            }

            $this->cartService->clear();

            return $order;
        });
    }

    public function processSandboxPayment(Order $order, string $outcome, ?int $actorId = null): Order
    {
        return DB::transaction(function () use ($order, $outcome, $actorId) {
            $transaction = $order->paymentTransactions()->latest()->first();

            if ($outcome === 'success') {
                $order->update(['payment_status' => Order::PAYMENT_PAID]);

                if ($transaction) {
                    $transaction->update([
                        'status' => 'success',
                        'paid_at' => now(),
                        'payload' => array_merge($transaction->payload ?? [], [
                            'response_code' => '00',
                            'simulated_result' => 'success',
                            'completed_at' => now()->toIso8601String(),
                        ]),
                    ]);
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => $order->status,
                    'title' => 'Thanh toán Sandbox thành công',
                    'note' => 'Đã ghi nhận thanh toán qua ' . $order->payment_method_label,
                    'changed_by' => $actorId,
                ]);
            } else {
                $order->update(['payment_status' => Order::PAYMENT_FAILED]);

                if ($transaction) {
                    $transaction->update([
                        'status' => $outcome === 'cancelled' ? 'cancelled' : 'failed',
                        'payload' => array_merge($transaction->payload ?? [], [
                            'response_code' => $outcome === 'cancelled' ? '24' : '99',
                            'simulated_result' => $outcome,
                            'completed_at' => now()->toIso8601String(),
                        ]),
                    ]);
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => $order->status,
                    'title' => 'Thanh toán Sandbox chưa hoàn tất',
                    'note' => 'Khách hàng có thể thử thanh toán lại hoặc chuyển sang COD khi nhận hàng.',
                    'changed_by' => $actorId,
                ]);
            }

            return $order->fresh();
        });
    }

    public function cancelOrder(Order $order, ?string $reason = null, ?int $actorId = null): Order
    {
        if (!$order->canBeCancelled()) {
            throw new RuntimeException('Chỉ có thể hủy đơn hàng khi đang ở trạng thái Chờ xác nhận.');
        }

        return DB::transaction(function () use ($order, $reason, $actorId) {
            $cleanReason = $reason ? trim($reason) : 'Khách hàng yêu cầu hủy đơn';

            $order->update([
                'status' => Order::STATUS_CANCELLED,
                'cancel_reason' => mb_substr($cleanReason, 0, 255),
                'cancelled_at' => now(),
                'payment_status' => $order->payment_status === Order::PAYMENT_PAID
                    ? Order::PAYMENT_REFUNDED
                    : $order->payment_status,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => Order::STATUS_CANCELLED,
                'title' => 'Đơn hàng đã bị hủy',
                'note' => $cleanReason,
                'changed_by' => $actorId,
            ]);

            foreach ($order->items()->with('food')->get() as $item) {
                if ($item->food && $item->food->sold_count >= $item->quantity) {
                    $item->food->decrement('sold_count', $item->quantity);
                }
            }

            if ($order->promotion_id) {
                $promotion = Promotion::find($order->promotion_id);
                if ($promotion && $promotion->used_count > 0) {
                    $promotion->decrement('used_count');
                }
                PromotionUsage::where('order_id', $order->id)->delete();
            }

            return $order->fresh();
        });
    }

    public function updateOrderStatus(Order $order, string $newStatus, ?string $note = null, ?int $actorId = null): Order
    {
        if (!array_key_exists($newStatus, Order::STATUS_LABELS)) {
            throw new RuntimeException('Trạng thái đơn hàng không hợp lệ.');
        }

        if ($order->status === $newStatus) {
            return $order;
        }

        $allowedTransitions = [
            Order::STATUS_PENDING => [Order::STATUS_CONFIRMED, Order::STATUS_CANCELLED],
            Order::STATUS_CONFIRMED => [Order::STATUS_PREPARING, Order::STATUS_CANCELLED],
            Order::STATUS_PREPARING => [Order::STATUS_DELIVERING, Order::STATUS_CANCELLED],
            Order::STATUS_DELIVERING => [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED],
            Order::STATUS_COMPLETED => [],
            Order::STATUS_CANCELLED => [],
        ];

        $allowed = $allowedTransitions[$order->status] ?? [];
        if (!in_array($newStatus, $allowed, true)) {
            $fromLabel = Order::STATUS_LABELS[$order->status] ?? $order->status;
            $toLabel = Order::STATUS_LABELS[$newStatus] ?? $newStatus;
            throw new RuntimeException("Không thể chuyển đơn hàng từ \"{$fromLabel}\" sang \"{$toLabel}\".");
        }

        return DB::transaction(function () use ($order, $newStatus, $note, $actorId) {
            $updates = ['status' => $newStatus];
            $now = now();

            $timestampField = match ($newStatus) {
                Order::STATUS_CONFIRMED => 'confirmed_at',
                Order::STATUS_PREPARING => 'preparing_at',
                Order::STATUS_DELIVERING => 'delivering_at',
                Order::STATUS_COMPLETED => 'completed_at',
                Order::STATUS_CANCELLED => 'cancelled_at',
                default => null,
            };

            if ($timestampField && !$order->{$timestampField}) {
                $updates[$timestampField] = $now;
            }

            if ($newStatus === Order::STATUS_CANCELLED) {
                $cleanReason = $note ? mb_substr(trim($note), 0, 255) : 'Admin đã hủy đơn hàng';
                $updates['cancel_reason'] = $cleanReason;
                if ($order->payment_status === Order::PAYMENT_PAID) {
                    $updates['payment_status'] = Order::PAYMENT_REFUNDED;
                }

                foreach ($order->items()->with('food')->get() as $item) {
                    if ($item->food && $item->food->sold_count >= $item->quantity) {
                        $item->food->decrement('sold_count', $item->quantity);
                    }
                }

                if ($order->promotion_id) {
                    $promotion = Promotion::find($order->promotion_id);
                    if ($promotion && $promotion->used_count > 0) {
                        $promotion->decrement('used_count');
                    }
                    PromotionUsage::where('order_id', $order->id)->delete();
                }
            }

            if ($newStatus === Order::STATUS_COMPLETED && $order->payment_method === 'cod' && $order->payment_status !== Order::PAYMENT_PAID) {
                $updates['payment_status'] = Order::PAYMENT_PAID;
                $order->paymentTransactions()->where('status', 'pending')->update([
                    'status' => 'success',
                    'paid_at' => $now,
                ]);
            }

            $order->update($updates);

            $titles = [
                Order::STATUS_CONFIRMED => 'Nhà hàng đã xác nhận',
                Order::STATUS_PREPARING => 'Bếp đang chế biến món ăn',
                Order::STATUS_DELIVERING => 'Shipper đang giao hàng',
                Order::STATUS_COMPLETED => 'Đơn hàng đã giao thành công',
                Order::STATUS_CANCELLED => 'Đơn hàng đã bị hủy',
            ];

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $newStatus,
                'title' => $titles[$newStatus] ?? (Order::STATUS_LABELS[$newStatus] ?? $newStatus),
                'note' => $note ? trim($note) : null,
                'changed_by' => $actorId,
            ]);

            return $order->fresh();
        });
    }

    private function generateOrderCode(): string
    {
        do {
            $code = 'FO-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }

    private function generateTransactionCode(string $gateway): string
    {
        $prefix = strtoupper(str_replace('sandbox_', 'SBX-', $gateway));
        return $prefix . '-' . now()->format('His') . '-' . strtoupper(Str::random(5));
    }
}
