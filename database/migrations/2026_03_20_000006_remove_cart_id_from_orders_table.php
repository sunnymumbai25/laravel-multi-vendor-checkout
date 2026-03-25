<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'cart_id')) {
                $table->dropForeign(['cart_id']);
                $table->dropColumn('cart_id');
            }

            if (Schema::hasColumn('orders', 'vendor_id')) {
                $table->dropForeign(['vendor_id']);
                $table->dropColumn('vendor_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'cart_id')) {
                $table->unsignedBigInteger('cart_id')->nullable()->after('user_id');
                $table->foreign('cart_id')->references('id')->on('carts')->onDelete('set null');
            }

            if (!Schema::hasColumn('orders', 'vendor_id')) {
                $table->unsignedBigInteger('vendor_id')->nullable()->after('user_id');
                $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('set null');
            }
        });
    }
};
