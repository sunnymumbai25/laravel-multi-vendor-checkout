<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id');
                $table->string('gateway_name', 50); // Correct column name for the payment gateway
                $table->string('gateway_transaction_id', 150); // Correct column name for the payment gateway transaction ID
                $table->decimal('amount', 10, 2);
                $table->enum('status', ['initiated', 'paid', 'failed'])->default('initiated'); // Ensure default value for status
                $table->string('razorpay_payment_id', 255)->nullable();
                $table->string('razorpay_order_id', 255)->nullable();
                $table->string('razorpay_signature', 255)->nullable();
                $table->timestamps();

                $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            });
        } else {
            Schema::table('payments', function (Blueprint $table) {
                if (Schema::hasColumn('payments', 'cart_id')) {
                    $table->dropForeign(['cart_id']);
                }

                $table->dropColumn('cart_id');
                $table->string('gateway_name', 50)->nullable(); // Correct column name for the payment gateway
                $table->string('gateway_transaction_id', 150)->nullable(); // Correct column name for the payment gateway transaction ID
                $table->string('razorpay_payment_id', 255)->nullable();
                $table->string('razorpay_order_id', 255)->nullable();
                $table->string('razorpay_signature', 255)->nullable();

                if (!Schema::hasColumn('payments', 'order_id')) {
                    $table->unsignedBigInteger('order_id');
                    $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropForeign(['order_id']);
                $table->dropColumn(['gateway_name', 'gateway_transaction_id', 'razorpay_payment_id', 'razorpay_order_id', 'razorpay_signature', 'order_id']);
            });

            Schema::dropIfExists('payments');
        }
    }
};
