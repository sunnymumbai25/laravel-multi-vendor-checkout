<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', // Updated from 'cart_id' to 'order_id'
        'gateway_name', // Correct column name for the payment gateway
        'gateway_transaction_id', // Correct column name for the payment gateway transaction ID
        'amount',
        'status',
        'razorpay_payment_id',
        'razorpay_order_id',
        'razorpay_signature',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
