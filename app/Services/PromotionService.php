<?php

namespace App\Services;

use App\Models\Promotion;
use App\Models\PromotionUsage;

class PromotionService
{
    public function validateAndCalculate(string $code, int $subtotal, ?int $userId = null): array
    {
        $normalizedCode = strtoupper(trim($code));
        if ($normalizedCode === '') {
            return $this->fail('Vui lòng nhập mã khuyến mãi.');
        }

        $promotion = Promotion::where('code', $normalizedCode)->first();
        if (!$promotion || !$promotion->is_active) {
            return $this->fail('Mã khuyến mãi không tồn tại hoặc đã ngừng áp dụng.');
        }

        $now = now();
        if ($promotion->starts_at && $now->lt($promotion->starts_at)) {
            return $this->fail('Mã khuyến mãi chưa đến thời gian áp dụng.');
        }

        if ($promotion->ends_at && $now->gt($promotion->ends_at)) {
            return $this->fail('Mã khuyến mãi đã hết hạn sử dụng.');
        }

        if ($promotion->usage_limit !== null && $promotion->used_count >= $promotion->usage_limit) {
            return $this->fail('Mã khuyến mãi đã hết lượt sử dụng.');
        }

        if ($userId !== null && $promotion->per_user_limit !== null) {
            $userUsedCount = PromotionUsage::where('promotion_id', $promotion->id)
                ->where('user_id', $userId)
                ->count();
            if ($userUsedCount >= $promotion->per_user_limit) {
                return $this->fail('Bạn đã dùng hết lượt áp dụng cho mã này.');
            }
        }

        if ($subtotal < $promotion->min_order_amount) {
            $minFormatted = number_format($promotion->min_order_amount, 0, ',', '.');
            return $this->fail("Đơn hàng cần tối thiểu {$minFormatted}đ để áp dụng mã {$promotion->code}.");
        }

        $discount = $promotion->calculateDiscount($subtotal);

        return [
            'valid' => true,
            'message' => "Áp dụng mã {$promotion->code} thành công!",
            'promotion' => $promotion,
            'discount' => $discount,
        ];
    }

    private function fail(string $message): array
    {
        return [
            'valid' => false,
            'message' => $message,
            'promotion' => null,
            'discount' => 0,
        ];
    }
}
