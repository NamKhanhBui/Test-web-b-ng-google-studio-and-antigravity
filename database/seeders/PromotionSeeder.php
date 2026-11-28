<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run()
    {
        $promotions = [
            [
                'code' => 'CHAO20',
                'name' => 'Ưu đãi khách hàng mới 20%',
                'description' => 'Giảm 20% tối đa 30.000đ cho đơn hàng từ 80.000đ.',
                'discount_type' => Promotion::TYPE_PERCENT,
                'discount_value' => 20,
                'min_order_amount' => 80000,
                'max_discount_amount' => 30000,
                'usage_limit' => 500,
                'used_count' => 1,
                'per_user_limit' => 2,
                'starts_at' => now()->subDays(10),
                'ends_at' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'FREESHIP15',
                'name' => 'Miễn phí vận chuyển 15K',
                'description' => 'Giảm ngay 15.000đ phí giao hàng cho đơn từ 50.000đ.',
                'discount_type' => Promotion::TYPE_FIXED,
                'discount_value' => 15000,
                'min_order_amount' => 50000,
                'max_discount_amount' => 15000,
                'usage_limit' => 1000,
                'used_count' => 0,
                'per_user_limit' => 5,
                'starts_at' => now()->subDays(5),
                'ends_at' => now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'TIEC50K',
                'name' => 'Giảm 50K cho đơn nhóm',
                'description' => 'Giảm trực tiếp 50.000đ cho đơn đặt từ 250.000đ.',
                'discount_type' => Promotion::TYPE_FIXED,
                'discount_value' => 50000,
                'min_order_amount' => 250000,
                'max_discount_amount' => 50000,
                'usage_limit' => 200,
                'used_count' => 0,
                'per_user_limit' => 3,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addMonths(2),
                'is_active' => true,
            ],
        ];

        foreach ($promotions as $promo) {
            Promotion::updateOrCreate(
                ['code' => $promo['code']],
                $promo
            );
        }
    }
}
