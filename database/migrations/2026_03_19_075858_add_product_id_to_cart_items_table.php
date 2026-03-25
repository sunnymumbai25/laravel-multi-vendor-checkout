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
        Schema::table('cart_items', function (Blueprint $table) {
            if (!Schema::hasColumn('cart_items', 'product_id')) {
                $table->unsignedBigInteger('product_id')->after('cart_id');
                $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            }
            if (!Schema::hasColumn('cart_items', 'quantity')) {
                $table->integer('quantity')->default(1)->after('product_id'); // Add the 'quantity' column
            }
            if (!Schema::hasColumn('cart_items', 'vendor_id')) {
                $table->unsignedBigInteger('vendor_id')->after('product_id');
            }
            if (!Schema::hasColumn('cart_items', 'price')) {
                $table->decimal('price', 10, 2)->after('quantity'); // Add price column
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            // Drop the foreign key for product_id if it exists
            if (Schema::hasColumn('cart_items', 'product_id')) {
                $foreignKeys = Schema::getConnection()->getDoctrineSchemaManager()->listTableForeignKeys('cart_items');
                foreach ($foreignKeys as $foreignKey) {
                    if ($foreignKey->getColumns()[0] === 'product_id') {
                        $table->dropForeign(['product_id']);
                        break;
                    }
                }
                $table->dropColumn('product_id');
            }

            // Drop the quantity column if it exists
            if (Schema::hasColumn('cart_items', 'quantity')) {
                $table->dropColumn('quantity');
            }

            // Drop the vendor_id column if it exists
            if (Schema::hasColumn('cart_items', 'vendor_id')) {
                $table->dropColumn('vendor_id');
            }

            // Drop the price column if it exists
            if (Schema::hasColumn('cart_items', 'price')) {
                $table->dropColumn('price');
            }
        });
    }
};
