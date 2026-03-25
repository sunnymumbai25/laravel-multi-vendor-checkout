<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update invalid values in the 'status' column to valid ENUM values
        DB::table('payments')->whereNotIn('status', ['initiated', 'success', 'failed', 'paid'])->update(['status' => 'initiated']);

        Schema::table('payments', function (Blueprint $table) {
            // Add the payment_gateway column if it doesn't exist
            if (!Schema::hasColumn('payments', 'payment_gateway')) {
                $table->string('payment_gateway', 50)->default('Razorpay')->after('id');
            }

            // Add the payment_gateway_id column if it doesn't exist and set a default value
            if (!Schema::hasColumn('payments', 'payment_gateway_id')) {
                $table->string('payment_gateway_id', 150)->default('default_gateway_id')->after('payment_gateway');
            }

            // Add the attempt_no column if it doesn't exist
            if (!Schema::hasColumn('payments', 'attempt_no')) {
                $table->integer('attempt_no')->default(1)->after('status');
            }

            // Modify the status column to include the 'paid' value
            if (Schema::hasColumn('payments', 'status')) {
                $table->enum('status', ['initiated', 'success', 'failed', 'paid'])->default('initiated')->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Drop the payment_gateway column if it exists
            if (Schema::hasColumn('payments', 'payment_gateway')) {
                $table->dropColumn('payment_gateway');
            }

            // Drop the payment_gateway_id column if it exists
            if (Schema::hasColumn('payments', 'payment_gateway_id')) {
                $table->dropColumn('payment_gateway_id');
            }

            // Drop the attempt_no column if it exists
            if (Schema::hasColumn('payments', 'attempt_no')) {
                $table->dropColumn('attempt_no');
            }

            // Revert the status column to its original ENUM values
            if (Schema::hasColumn('payments', 'status')) {
                $table->enum('status', ['initiated', 'success', 'failed'])->default('initiated')->change();
            }
        });
    }
};
