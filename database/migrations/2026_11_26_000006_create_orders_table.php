<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('promotion_id')->nullable()->constrained()->nullOnDelete();
            $table->string('coupon_code', 50)->nullable();

            $table->string('customer_name', 120);
            $table->string('customer_phone', 20);
            $table->string('customer_email', 150)->nullable();
            $table->string('delivery_address', 500);
            $table->text('note')->nullable();

            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->unsignedBigInteger('shipping_fee')->default(0);
            $table->unsignedBigInteger('total_amount');

            $table->string('payment_method', 30)->default('cod'); // cod, sandbox_vnpay, sandbox_momo, sandbox_card
            $table->string('payment_status', 30)->default('unpaid')->index(); // unpaid, paid, failed, refunded
            $table->string('status', 30)->default('pending')->index(); // pending, confirmed, preparing, delivering, completed, cancelled
            $table->string('cancel_reason', 255)->nullable();

            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('preparing_at')->nullable();
            $table->timestamp('delivering_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
