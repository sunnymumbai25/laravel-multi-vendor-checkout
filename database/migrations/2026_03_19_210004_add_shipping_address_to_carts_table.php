<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            if (Schema::hasColumn('carts', 'shipping_address')) {
                $table->dropColumn('shipping_address');
            }
        });
    }
};
