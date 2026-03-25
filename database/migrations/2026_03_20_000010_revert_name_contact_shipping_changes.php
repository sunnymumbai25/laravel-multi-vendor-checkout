<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add columns back to the orders table
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'name')) {
                $table->string('name')->after('vendor_id');
            }
            if (!Schema::hasColumn('orders', 'contact')) {
                $table->string('contact')->after('name');
            }
            if (!Schema::hasColumn('orders', 'shipping_address')) {
                $table->text('shipping_address')->nullable()->after('contact');
            }
        });

        // Remove columns from the carts table
        Schema::table('carts', function (Blueprint $table) {
            if (Schema::hasColumn('carts', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('carts', 'contact')) {
                $table->dropColumn('contact');
            }
            if (Schema::hasColumn('carts', 'shipping_address')) {
                $table->dropColumn('shipping_address');
            }
        });
    }

    public function down(): void
    {
        // Remove columns from the orders table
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
        });

        // Add columns back to the carts table
        Schema::table('carts', function (Blueprint $table) {
            if (!Schema::hasColumn('carts', 'name')) {
                $table->string('name')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('carts', 'contact')) {
                $table->string('contact')->nullable()->after('name');
            }
            if (!Schema::hasColumn('carts', 'shipping_address')) {
                $table->text('shipping_address')->nullable()->after('contact');
            }
        });
    }
};
