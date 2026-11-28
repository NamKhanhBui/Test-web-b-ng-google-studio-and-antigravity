<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Food;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\FoodSeeder;
use Database\Seeders\OrderSeeder;
use Database\Seeders\PromotionSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerStorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            UserSeeder::class,
            CategorySeeder::class,
            FoodSeeder::class,
            PromotionSeeder::class,
            OrderSeeder::class,
        ]);
    }

    public function test_home_menu_filters_and_food_detail_pages_load(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Bếp Việt')
            ->assertSee('Cơm Tấm Sườn Bì Chả');

        $this->get(route('menu.index', ['category' => 'pho', 'sort' => 'price_asc']))
            ->assertOk()
            ->assertSee('Phở Bò Tái Nạm');

        $this->get(route('menu.index', ['q' => 'Bún Bò Huế', 'price_range' => '40_60']))
            ->assertOk()
            ->assertSee('Bún Bò Huế Đặc Biệt');

        $this->get(route('foods.show', 'com-tam-suon-bi-cha'))
            ->assertOk()
            ->assertSee('Chọn kích cỡ (Size)')
            ->assertSee('Chọn thêm Topping');
    }

    public function test_customer_register_profile_and_address_management(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Test Khách Hàng',
            'email' => 'test_khach@example.com',
            'phone' => '0909888777',
            'address' => '100 Hai Bà Trưng, Q1',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $user = User::where('email', 'test_khach@example.com')->firstOrFail();

        $this->get(route('account.index'))->assertOk()->assertSee('Test Khách Hàng');

        $this->put(route('account.profile.update'), [
            'name' => 'Test Khách Hàng Updated',
            'phone' => '0909888666',
            'address' => '200 Pasteur, Q3',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Test Khách Hàng Updated',
            'phone' => '0909888666',
        ]);

        $this->post(route('account.addresses.store'), [
            'label' => 'Công ty',
            'recipient_name' => 'Test Khách Hàng',
            'recipient_phone' => '0909888666',
            'address_line' => '200 Pasteur',
            'ward' => 'Phường 6',
            'district' => 'Quận 3',
            'city' => 'TP. Hồ Chí Minh',
            'is_default' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('user_addresses', [
            'user_id' => $user->id,
            'label' => 'Công ty',
            'is_default' => 1,
        ]);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_cart_coupon_and_sandbox_checkout_and_cancel_flow(): void
    {
        $customer = User::where('email', 'khachhang@foodorder.vn')->firstOrFail();
        $food = Food::where('slug', 'com-tam-suon-bi-cha')->firstOrFail();

        $this->actingAs($customer);

        // Add with Size + Topping
        $this->post(route('cart.add'), [
            'food_id' => $food->id,
            'quantity' => 2,
            'size' => 'Phần lớn (+cơm & thịt)',
            'toppings' => ['Trứng ốp la'],
            'note' => 'Ít hành',
        ])->assertRedirect();

        $cartItem = CartItem::where('user_id', $customer->id)->where('food_id', $food->id)->firstOrFail();
        // Base 49000 + size 12000 + topping 8000 = 69000
        $this->assertEquals(69000, $cartItem->unit_price);
        $this->assertEquals(138000, $cartItem->line_total);

        // Apply CHAO20 (20% max 30000 => 27600)
        $this->post(route('cart.coupon.apply'), ['code' => 'CHAO20'])
            ->assertRedirect();

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('CHAO20')
            ->assertSee('125.400đ'); // 138000 - 27600 + 15000 ship

        // Checkout with VNPay Sandbox
        $checkoutRes = $this->post(route('checkout.store'), [
            'customer_name' => $customer->name,
            'customer_phone' => $customer->phone,
            'customer_email' => $customer->email,
            'delivery_address' => $customer->address,
            'payment_method' => 'sandbox_vnpay',
        ]);

        $order = Order::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $checkoutRes->assertRedirect(route('sandbox.payment', $order->order_code));
        $this->assertEquals(Order::STATUS_PENDING, $order->status);
        $this->assertEquals(Order::PAYMENT_UNPAID, $order->payment_status);

        // Simulate Sandbox success
        $this->post(route('sandbox.payment.complete', $order->order_code), [
            'outcome' => 'success',
        ])->assertRedirect(route('orders.show', $order->order_code));

        $order->refresh();
        $this->assertEquals(Order::PAYMENT_PAID, $order->payment_status);

        // View 6-status tracking page
        $this->get(route('orders.show', $order->order_code))
            ->assertOk()
            ->assertSee('Chờ xác nhận')
            ->assertSee('Đang giao')
            ->assertSee('Hủy đơn hàng');

        // Cancel pending order
        $this->post(route('orders.cancel', $order->order_code), [
            'cancel_reason' => 'Đổi ý',
        ])->assertRedirect(route('orders.show', $order->order_code));

        $order->refresh();
        $this->assertEquals(Order::STATUS_CANCELLED, $order->status);
        $this->assertEquals(Order::PAYMENT_REFUNDED, $order->payment_status);
    }

    public function test_cannot_cancel_non_pending_order(): void
    {
        $deliveringOrder = Order::where('order_code', 'FO-20261126-1002')->firstOrFail();
        $owner = User::findOrFail($deliveringOrder->user_id);

        $this->actingAs($owner)
            ->post(route('orders.cancel', $deliveringOrder->order_code))
            ->assertRedirect();

        $deliveringOrder->refresh();
        $this->assertEquals(Order::STATUS_DELIVERING, $deliveringOrder->status);
    }
}
