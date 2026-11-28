<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Food;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'name'      => 'Admin Test',
            'email'     => 'admin@test.com',
            'password'  => bcrypt('Admin@123'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        $this->customer = User::factory()->create([
            'name'      => 'Customer Test',
            'email'     => 'customer@test.com',
            'password'  => bcrypt('12345678'),
            'role'      => 'customer',
            'is_active' => true,
        ]);
    }

    // ─── Access Control ────────────────────────────────────────────

    public function test_guest_cannot_access_admin()
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }

    public function test_customer_cannot_access_admin()
    {
        $response = $this->actingAs($this->customer)->get('/admin');
        $response->assertForbidden();
    }

    public function test_admin_can_access_dashboard()
    {
        $response = $this->actingAs($this->admin)->get('/admin');
        $response->assertOk();
        $response->assertSee('Dashboard');
    }

    // ─── Category Management ───────────────────────────────────────

    public function test_admin_can_view_categories()
    {
        Category::factory()->create(['name' => 'Cơm', 'slug' => 'com-test-1']);

        $response = $this->actingAs($this->admin)->get('/admin/categories');
        $response->assertOk()->assertSee('Cơm');
    }

    public function test_admin_can_create_category()
    {
        $response = $this->actingAs($this->admin)->post('/admin/categories', [
            'name'        => 'Đồ uống',
            'slug'        => 'do-uong-new',
            'description' => 'Các loại đồ uống',
            'is_active'   => 1,
            'sort_order'  => 1,
        ]);
        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', ['name' => 'Đồ uống', 'slug' => 'do-uong-new']);
    }

    public function test_admin_can_update_category()
    {
        $cat = Category::factory()->create(['name' => 'Cũ', 'slug' => 'cu-cat']);

        $response = $this->actingAs($this->admin)->put("/admin/categories/{$cat->id}", [
            'name'       => 'Mới',
            'slug'       => 'moi-cat',
            'is_active'  => 1,
            'sort_order' => 1,
        ]);
        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', ['id' => $cat->id, 'name' => 'Mới']);
    }

    public function test_admin_can_delete_empty_category()
    {
        // Category with no foods can be deleted (soft-delete)
        $cat = Category::factory()->create(['name' => 'Xóa Test', 'slug' => 'xoa-test-cat']);

        $response = $this->actingAs($this->admin)->delete("/admin/categories/{$cat->id}");
        $response->assertRedirect('/admin/categories');
        // SoftDeletes: record stays in DB but deleted_at is set
        $this->assertSoftDeleted('categories', ['id' => $cat->id]);
    }

    public function test_admin_cannot_delete_category_with_foods()
    {
        $cat  = Category::factory()->create(['name' => 'Có món', 'slug' => 'co-mon-cat']);
        Food::factory()->create(['category_id' => $cat->id]);

        $response = $this->actingAs($this->admin)->delete("/admin/categories/{$cat->id}");
        // Should redirect back with error
        $response->assertRedirect();
        $this->assertDatabaseHas('categories', ['id' => $cat->id, 'deleted_at' => null]);
    }

    // ─── Food Management ───────────────────────────────────────────

    public function test_admin_can_view_foods()
    {
        $cat = Category::factory()->create(['slug' => 'com-view-foods']);
        Food::factory()->create(['name' => 'Cơm Sườn Đặc Biệt', 'slug' => 'com-suon-dac-biet', 'category_id' => $cat->id]);

        $response = $this->actingAs($this->admin)->get('/admin/foods');
        $response->assertOk()->assertSee('Cơm Sườn Đặc Biệt');
    }

    public function test_admin_can_create_food()
    {
        $cat = Category::factory()->create(['slug' => 'com-create-food']);

        $response = $this->actingAs($this->admin)->post('/admin/foods', [
            'name'         => 'Phở Gà Test',
            'category_id'  => $cat->id,
            'price'        => 50000,          // DB column = price
            'description'  => 'Phở ngon',
            'is_available' => 1,
            'is_featured'  => 0,
            'sort_order'   => 1,
        ]);
        $response->assertRedirect('/admin/foods');
        $this->assertDatabaseHas('foods', ['name' => 'Phở Gà Test', 'price' => 50000]);
    }

    public function test_admin_can_toggle_food_availability()
    {
        $cat  = Category::factory()->create(['slug' => 'com-toggle-food']);
        $food = Food::factory()->create([
            'name'         => 'Cơm Toggle Test',
            'slug'         => 'com-toggle-test-unique',
            'category_id'  => $cat->id,
            'is_available' => true,
        ]);

        $response = $this->actingAs($this->admin)->patch("/admin/foods/{$food->id}/toggle-availability");
        $response->assertRedirect();
        $this->assertDatabaseHas('foods', ['id' => $food->id, 'is_available' => false]);
    }

    // ─── Order Management ──────────────────────────────────────────

    private function makeOrder(): Order
    {
        $cat  = Category::factory()->create(['slug' => 'com-order-' . rand(1000,9999)]);
        $food = Food::factory()->create([
            'name'        => 'Món Test ' . rand(1,999),
            'category_id' => $cat->id,
        ]);

        $order = Order::create([
            'order_code'       => 'BV' . time() . rand(10,99),
            'user_id'          => $this->customer->id,
            'customer_name'    => $this->customer->name,
            'customer_phone'   => '0900000001',
            'delivery_address' => '123 Đường Test',
            'status'           => Order::STATUS_PENDING,
            'payment_method'   => 'cod',
            'payment_status'   => 'unpaid',
            'subtotal'         => 50000,
            'shipping_fee'     => 15000,
            'discount_amount'  => 0,
            'total_amount'     => 65000,
        ]);

        OrderItem::create([
            'order_id'    => $order->id,
            'food_id'     => $food->id,
            'food_name'   => $food->name,
            'quantity'    => 1,
            'unit_price'  => 50000,
            'extra_price' => 0,
            'total_price' => 50000,
        ]);

        OrderStatusHistory::create([
            'order_id'   => $order->id,
            'status'     => Order::STATUS_PENDING,
            'title'      => 'Đơn hàng đã được đặt',
            'actor_id'   => $this->customer->id,
            'actor_type' => 'customer',
        ]);

        return $order;
    }

    public function test_admin_can_view_orders_list()
    {
        $order = $this->makeOrder();
        $response = $this->actingAs($this->admin)->get('/admin/orders');
        $response->assertOk()->assertSee($order->order_code);
    }

    public function test_admin_can_view_order_detail()
    {
        $order = $this->makeOrder();
        $response = $this->actingAs($this->admin)->get("/admin/orders/{$order->order_code}");
        $response->assertOk()->assertSee($order->order_code);
    }

    public function test_admin_can_advance_order_status()
    {
        $order = $this->makeOrder();

        $response = $this->actingAs($this->admin)->patch("/admin/orders/{$order->order_code}/status", [
            'status' => Order::STATUS_CONFIRMED,
            'note'   => 'Xác nhận đơn hàng',
        ]);
        $response->assertRedirect("/admin/orders/{$order->order_code}");
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => Order::STATUS_CONFIRMED]);
    }

    public function test_admin_cannot_skip_order_status()
    {
        $order = $this->makeOrder();

        // Try to skip from pending directly to preparing (not allowed)
        $this->actingAs($this->admin)->patch("/admin/orders/{$order->order_code}/status", [
            'status' => Order::STATUS_PREPARING,
        ]);
        // Status should remain pending
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => Order::STATUS_PENDING]);
    }

    public function test_admin_can_cancel_order()
    {
        $order = $this->makeOrder();

        $response = $this->actingAs($this->admin)->patch("/admin/orders/{$order->order_code}/status", [
            'status' => Order::STATUS_CANCELLED,
            'note'   => 'Admin hủy đơn',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => Order::STATUS_CANCELLED]);
    }

    public function test_status_poll_endpoint_returns_json()
    {
        $order = $this->makeOrder();

        $response = $this->actingAs($this->customer)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get("/orders/{$order->order_code}/status-poll");

        $response->assertOk()->assertJson([
            'status'          => Order::STATUS_PENDING,
            'histories_count' => 1,
        ]);
    }

    // ─── Customer Management ───────────────────────────────────────

    public function test_admin_can_view_customers()
    {
        $response = $this->actingAs($this->admin)->get('/admin/customers');
        $response->assertOk()->assertSee('Customer Test');
    }

    public function test_admin_can_lock_and_unlock_customer()
    {
        // Lock
        $this->actingAs($this->admin)->patch("/admin/customers/{$this->customer->id}/toggle-status");
        $this->assertDatabaseHas('users', ['id' => $this->customer->id, 'is_active' => false]);

        // Unlock
        $this->actingAs($this->admin)->patch("/admin/customers/{$this->customer->id}/toggle-status");
        $this->assertDatabaseHas('users', ['id' => $this->customer->id, 'is_active' => true]);
    }

    public function test_admin_cannot_lock_own_account()
    {
        $response = $this->actingAs($this->admin)
            ->patch("/admin/customers/{$this->admin->id}/toggle-status");
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $this->admin->id, 'is_active' => true]);
    }

    // ─── Promotion Management ──────────────────────────────────────

    public function test_admin_can_view_promotions()
    {
        Promotion::factory()->create(['code' => 'TESTCODE99', 'name' => 'Test Promo 99']);
        $response = $this->actingAs($this->admin)->get('/admin/promotions');
        $response->assertOk()->assertSee('TESTCODE99');
    }

    public function test_admin_can_create_promotion()
    {
        $response = $this->actingAs($this->admin)->post('/admin/promotions', [
            'code'               => 'NEWCODE99',
            'name'               => 'New Promo 99',
            'discount_type'      => 'percent',
            'discount_value'     => 20,
            'min_order_amount'   => 100000,
            'max_discount_amount'=> 30000,
            'usage_limit'        => 50,
            'per_user_limit'     => 1,
            'is_active'          => 1,
        ]);
        $response->assertRedirect('/admin/promotions');
        $this->assertDatabaseHas('promotions', ['code' => 'NEWCODE99', 'discount_value' => 20]);
    }

    public function test_admin_can_delete_promotion()
    {
        $promo = Promotion::factory()->create(['code' => 'DELCODE99', 'name' => 'Del Promo 99']);
        $response = $this->actingAs($this->admin)->delete("/admin/promotions/{$promo->id}");
        $response->assertRedirect('/admin/promotions');
        // SoftDeletes: record is soft-deleted
        $this->assertSoftDeleted('promotions', ['id' => $promo->id]);
    }
}
