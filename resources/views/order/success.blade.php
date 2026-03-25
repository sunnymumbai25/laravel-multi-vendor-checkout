@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Order Success</h1>
    <p>Your order has been placed successfully!</p>
    <p><strong>Order ID:</strong> {{ $order->id }}</p>
    <p><strong>Total Amount:</strong> ₹{{ number_format($order->total_amount, 2) }}</p>
    <p>Thank you for shopping with us. You will receive an email confirmation shortly.</p>
    <a href="{{ route('products.index') }}" class="btn btn-primary">Continue Shopping</a>
</div>
@endsection