<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('session_id', 100)->nullable()->index();
            $table->foreignId('food_id')->constrained('foods')->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->string('note', 255)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'food_id']);
            $table->index(['session_id', 'food_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('cart_items');
    }
};
