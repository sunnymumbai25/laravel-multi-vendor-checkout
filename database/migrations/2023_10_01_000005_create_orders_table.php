<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->decimal('total_amount', 10, 2)->default(0.00); // Ensure default value for total_amount
            $table->decimal('total', 10, 2)->default(0.00); // Ensure default value for total
            $table->text('shipping_address')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'])->default('pending'); // Ensure default value for status
            $table->enum('payment_status', ['unpaid', 'paid', 'failed'])->default('unpaid'); // Ensure default value for payment_status
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
