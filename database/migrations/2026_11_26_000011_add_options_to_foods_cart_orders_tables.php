<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('foods', function (Blueprint $table) {
            if (!Schema::hasColumn('foods', 'options')) {
                $table->json('options')->nullable();
            }
        });

        Schema::table('cart_items', function (Blueprint $table) {
            if (!Schema::hasColumn('cart_items', 'selected_options')) {
                $table->json('selected_options')->nullable();
            }
            if (!Schema::hasColumn('cart_items', 'options_hash')) {
                $table->string('options_hash', 64)->nullable()->index();
            }
            if (!Schema::hasColumn('cart_items', 'extra_price')) {
                $table->unsignedBigInteger('extra_price')->default(0);
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'selected_options')) {
                $table->json('selected_options')->nullable();
            }
            if (!Schema::hasColumn('order_items', 'extra_price')) {
                $table->unsignedBigInteger('extra_price')->default(0);
            }
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $cols = array_filter(['selected_options', 'extra_price'], fn ($col) => Schema::hasColumn('order_items', $col));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $cols = array_filter(['selected_options', 'options_hash', 'extra_price'], fn ($col) => Schema::hasColumn('cart_items', $col));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('foods', function (Blueprint $table) {
            if (Schema::hasColumn('foods', 'options')) {
                $table->dropColumn('options');
            }
        });
    }
};
