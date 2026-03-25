<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Check if the foreign key exists before attempting to drop it
            if (Schema::hasColumn('payments', 'order_id')) {
                try {
                    $table->dropForeign(['order_id']);
                } catch (\Exception $e) {
                    \Log::warning('Foreign key "payments_order_id_foreign" does not exist or cannot be dropped.');
                }
            }

            // Add the foreign key with ON DELETE CASCADE
            if (Schema::hasColumn('payments', 'order_id')) {
                $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Check if the foreign key exists before attempting to drop it
            if (Schema::hasColumn('payments', 'order_id')) {
                try {
                    $table->dropForeign(['order_id']);
                } catch (\Exception $e) {
                    \Log::warning('Foreign key "payments_order_id_foreign" does not exist or cannot be dropped.');
                }
            }

            // Restore the original foreign key without ON DELETE CASCADE
            if (Schema::hasColumn('payments', 'order_id')) {
                $table->foreign('order_id')->references('id')->on('orders');
            }
        });
    }
};
