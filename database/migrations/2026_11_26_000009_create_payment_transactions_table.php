<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('transaction_code', 80)->unique();
            $table->string('gateway', 30); // cod, sandbox_vnpay, sandbox_momo, sandbox_card
            $table->unsignedBigInteger('amount');
            $table->string('status', 30)->default('pending')->index(); // pending, success, failed, cancelled
            $table->boolean('is_sandbox')->default(true);
            $table->json('payload')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_transactions');
    }
};
