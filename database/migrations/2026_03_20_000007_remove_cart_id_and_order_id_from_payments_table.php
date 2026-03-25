<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Remove the cart_id column if it exists
            if (Schema::hasColumn('payments', 'cart_id')) {
                $table->dropForeign(['cart_id']);
                $table->dropColumn('cart_id');
            }

            // Remove the order_id column if it exists
            if (Schema::hasColumn('payments', 'order_id')) {
                $table->dropForeign(['order_id']);
                $table->dropColumn('order_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Add the cart_id column back if necessary
            if (!Schema::hasColumn('payments', 'cart_id')) {
                $table->unsignedBigInteger('cart_id')->nullable()->after('id');
                $table->foreign('cart_id')->references('id')->on('carts')->onDelete('set null');
            }

            // Add the order_id column back if necessary
            if (!Schema::hasColumn('payments', 'order_id')) {
                $table->unsignedBigInteger('order_id')->nullable()->after('id');
                $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            }
        });
    }
};
