<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'name')) {
                $table->string('name')->after('id');
            }
            if (!Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
            if (!Schema::hasColumn('products', 'price')) {
                $table->decimal('price', 8, 2)->after('name');
            }
            if (!Schema::hasColumn('products', 'stock')) {
                $table->integer('stock')->after('price');
            }
            if (!Schema::hasColumn('products', 'vendor_id')) {
                $table->foreignId('vendor_id')->constrained()->after('stock');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop the foreign key constraint before dropping the column
            if (Schema::hasColumn('products', 'vendor_id')) {
                try {
                    $table->dropForeign(['vendor_id']);
                } catch (\Exception $e) {
                    \Log::warning('Foreign key "products_vendor_id_foreign" does not exist or cannot be dropped.');
                }
                $table->dropColumn('vendor_id');
            }
            if (Schema::hasColumn('products', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('products', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('products', 'price')) {
                $table->dropColumn('price');
            }
            if (Schema::hasColumn('products', 'stock')) {
                $table->dropColumn('stock');
            }
        });
    }
};
