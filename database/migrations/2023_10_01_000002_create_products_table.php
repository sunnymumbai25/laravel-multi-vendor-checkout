<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('vendor_id');
                $table->string('name');
                $table->decimal('price', 10, 2);
                $table->integer('stock')->default(0); // Add stock column
                $table->tinyInteger('status')->default(1); // Add status column
                $table->timestamps();

                $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                // Check if the foreign key exists before attempting to drop it
                if (Schema::hasColumn('products', 'vendor_id')) {
                    try {
                        $table->dropForeign(['vendor_id']);
                    } catch (\Exception $e) {
                        \Log::warning('Foreign key "products_vendor_id_foreign" does not exist or cannot be dropped.');
                    }
                }

                $table->dropColumn('vendor_id');
            });

            Schema::dropIfExists('products');
        }
    }
};
