<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('foods', function (Blueprint $table) {
            $table->json('options')->nullable()->after('calories');
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->json('selected_options')->nullable()->after('quantity');
            $table->string('options_hash', 64)->nullable()->index()->after('selected_options');
            $table->unsignedBigInteger('extra_price')->default(0)->after('options_hash');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->json('selected_options')->nullable()->after('quantity');
            $table->unsignedBigInteger('extra_price')->default(0)->after('selected_options');
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['selected_options', 'extra_price']);
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropColumn(['selected_options', 'options_hash', 'extra_price']);
        });

        Schema::table('foods', function (Blueprint $table) {
            $table->dropColumn('options');
        });
    }
};
