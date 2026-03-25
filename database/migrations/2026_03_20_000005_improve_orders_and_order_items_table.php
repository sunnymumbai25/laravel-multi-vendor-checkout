<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Improve the orders table
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'name')) {
                $table->string('name')->after('user_id');
            }
            if (!Schema::hasColumn('orders', 'contact')) {
                $table->string('contact')->after('name');
            }
            if (!Schema::hasColumn('orders', 'shipping_address')) {
                $table->text('shipping_address')->nullable()->after('contact');
            }
            if (!Schema::hasColumn('orders', 'cart_id')) {
                $table->unsignedBigInteger('cart_id')->nullable()->after('user_id');
                $table->foreign('cart_id')->references('id')->on('carts')->onDelete('set null');
            }
            if (Schema::hasColumn('orders', 'total_amount')) {
                $table->decimal('total_amount', 10, 2)->change(); // Ensure total_amount exists and is correct
            } else {
                $table->decimal('total_amount', 10, 2)->after('user_id'); // Add total_amount if it doesn't exist
            }
        });

        // Improve the order_items table
        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'total')) {
                $table->decimal('total', 10, 2)->after('price'); // Ensure total column exists
            }
        });
    }

    public function down(): void
    {
        // Revert changes to the orders table
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('orders', 'contact')) {
                $table->dropColumn('contact');
            }
            if (Schema::hasColumn('orders', 'shipping_address')) {
                $table->dropColumn('shipping_address');
            }
            if (Schema::hasColumn('orders', 'cart_id')) {
                $table->dropForeign(['cart_id']);
                $table->dropColumn('cart_id');
            }
            if (Schema::hasColumn('orders', 'total_amount')) {
                $table->dropColumn('total_amount');
            }
        });

        // Revert changes to the order_items table
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'total')) {
                $table->dropColumn('total');
            }
        });
    }
};
