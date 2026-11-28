<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\PaymentTransaction;
use App\Models\Promotion;
use App\Models\PromotionUsage;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $customer1 = User::where('email', 'khachhang@foodorder.vn')->first();
        $customer2 = User::where('email', 'minhanh@example.com')->first();
        $promo = Promotion::where('code', 'CHAO20')->first();

        $comTam = Food::where('slug', 'com-tam-suon-bi-cha')->first();
        $phoBo = Food::where('slug', 'pho-bo-tai-nam')->first();
        $bunBoHue = Food::where('slug', 'bun-bo-hue-dac-biet')->first();
        $traDao = Food::where('slug', 'tra-dao-cam-sa')->first();
        $banhMi = Food::where('slug', 'banh-mi-thit-nuong')->first();
        $caPhe = Food::where('slug', 'ca-phe-sua-da-sai-gon')->first();

        if (!$customer1 || !$comTam || !$phoBo || !$traDao) {
            return;
        }

        // Order 1: Completed order with promotion & sandbox payment
        $order1 = Order::updateOrCreate(
            ['order_code' => 'FO-20261126-1001'],
            [
                'user_id' => $customer1->id,
                'promotion_id' => $promo?->id,
                'coupon_code' => $promo?->code,
                'customer_name' => $customer1->name,
                'customer_phone' => $customer1->phone,
                'customer_email' => $customer1->email,
                'delivery_address' => $customer1->address,
                'note' => 'Ít cay, giao giờ trưa',
                'subtotal' => 133000,
                'discount_amount' => 26600,
                'shipping_fee' => 15000,
                'total_amount' => 121400,
                'payment_method' => 'sandbox_vnpay',
                'payment_status' => Order::PAYMENT_PAID,
                'status' => Order::STATUS_COMPLETED,
                'confirmed_at' => now()->subHours(5),
                'preparing_at' => now()->subHours(4)->subMinutes(50),
                'delivering_at' => now()->subHours(4)->subMinutes(20),
                'completed_at' => now()->subHours(3)->subMinutes(55),
            ]
        );

        if ($order1->items()->count() === 0) {
            OrderItem::create([
                'order_id' => $order1->id,
                'food_id' => $comTam->id,
                'food_name' => $comTam->name,
                'food_image' => $comTam->image,
                'unit_price' => $comTam->effective_price,
                'quantity' => 2,
                'total_price' => $comTam->effective_price * 2,
            ]);
            OrderItem::create([
                'order_id' => $order1->id,
                'food_id' => $traDao->id,
                'food_name' => $traDao->name,
                'food_image' => $traDao->image,
                'unit_price' => $traDao->effective_price,
                'quantity' => 1,
                'total_price' => $traDao->effective_price,
            ]);
        }

        if ($order1->statusHistories()->count() === 0) {
            $histories = [
                [Order::STATUS_PENDING, 'Đơn hàng đã được tạo', 'Khách hàng đặt đơn thành công', $customer1->id],
                [Order::STATUS_CONFIRMED, 'Nhà hàng đã xác nhận', 'Đơn hàng đã được tiếp nhận', $admin?->id],
                [Order::STATUS_PREPARING, 'Bếp đang chế biến', 'Đầu bếp đang chuẩn bị món ăn', $admin?->id],
                [Order::STATUS_DELIVERING, 'Shipper đang giao hàng', 'Tài xế đã nhận món và đang trên đường giao', $admin?->id],
                [Order::STATUS_COMPLETED, 'Giao hàng thành công', 'Khách hàng đã nhận đủ món ăn', $admin?->id],
            ];
            foreach ($histories as [$st, $title, $note, $actorId]) {
                OrderStatusHistory::create([
                    'order_id' => $order1->id,
                    'status' => $st,
                    'title' => $title,
                    'note' => $note,
                    'changed_by' => $actorId,
                ]);
            }
        }

        PaymentTransaction::updateOrCreate(
            ['transaction_code' => 'SBX-VNPAY-1001'],
            [
                'order_id' => $order1->id,
                'gateway' => 'sandbox_vnpay',
                'amount' => $order1->total_amount,
                'status' => 'success',
                'is_sandbox' => true,
                'payload' => ['mode' => 'sandbox', 'bank_code' => 'NCB', 'response_code' => '00'],
                'paid_at' => now()->subHours(5),
            ]
        );

        if ($promo && PromotionUsage::where('order_id', $order1->id)->count() === 0) {
            PromotionUsage::create([
                'promotion_id' => $promo->id,
                'user_id' => $customer1->id,
                'order_id' => $order1->id,
                'discount_amount' => 26600,
            ]);
        }

        // Order 2: Delivering order (COD)
        $order2 = Order::updateOrCreate(
            ['order_code' => 'FO-20261126-1002'],
            [
                'user_id' => $customer2?->id ?? $customer1->id,
                'customer_name' => $customer2?->name ?? $customer1->name,
                'customer_phone' => $customer2?->phone ?? $customer1->phone,
                'customer_email' => $customer2?->email ?? $customer1->email,
                'delivery_address' => $customer2?->address ?? $customer1->address,
                'note' => 'Gọi khi tới cổng',
                'subtotal' => 114000,
                'discount_amount' => 0,
                'shipping_fee' => 15000,
                'total_amount' => 129000,
                'payment_method' => 'cod',
                'payment_status' => Order::PAYMENT_UNPAID,
                'status' => Order::STATUS_DELIVERING,
                'confirmed_at' => now()->subMinutes(40),
                'preparing_at' => now()->subMinutes(30),
                'delivering_at' => now()->subMinutes(10),
            ]
        );

        if ($order2->items()->count() === 0 && $bunBoHue && $banhMi) {
            OrderItem::create([
                'order_id' => $order2->id,
                'food_id' => $bunBoHue->id,
                'food_name' => $bunBoHue->name,
                'food_image' => $bunBoHue->image,
                'unit_price' => $bunBoHue->effective_price,
                'quantity' => 1,
                'total_price' => $bunBoHue->effective_price,
            ]);
            OrderItem::create([
                'order_id' => $order2->id,
                'food_id' => $banhMi->id,
                'food_name' => $banhMi->name,
                'food_image' => $banhMi->image,
                'unit_price' => $banhMi->effective_price,
                'quantity' => 2,
                'total_price' => $banhMi->effective_price * 2,
            ]);
        }

        // Order 3: Pending order (Sandbox MoMo)
        $order3 = Order::updateOrCreate(
            ['order_code' => 'FO-20261126-1003'],
            [
                'user_id' => $customer1->id,
                'customer_name' => $customer1->name,
                'customer_phone' => $customer1->phone,
                'customer_email' => $customer1->email,
                'delivery_address' => $customer1->address,
                'subtotal' => 84000,
                'discount_amount' => 0,
                'shipping_fee' => 15000,
                'total_amount' => 99000,
                'payment_method' => 'sandbox_momo',
                'payment_status' => Order::PAYMENT_PAID,
                'status' => Order::STATUS_PENDING,
            ]
        );

        if ($order3->items()->count() === 0 && $caPhe) {
            OrderItem::create([
                'order_id' => $order3->id,
                'food_id' => $phoBo->id,
                'food_name' => $phoBo->name,
                'food_image' => $phoBo->image,
                'unit_price' => $phoBo->effective_price,
                'quantity' => 1,
                'total_price' => $phoBo->effective_price,
            ]);
            OrderItem::create([
                'order_id' => $order3->id,
                'food_id' => $caPhe->id,
                'food_name' => $caPhe->name,
                'food_image' => $caPhe->image,
                'unit_price' => $caPhe->effective_price,
                'quantity' => 1,
                'total_price' => $caPhe->effective_price,
            ]);
        }
    }
}
