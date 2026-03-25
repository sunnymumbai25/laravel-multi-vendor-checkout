@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Order Page</h1>
    <p>Your order has been processed successfully!</p>

    <h1>Payment Gateway</h1>
    <p>Please complete your payment to proceed with the order.</p>

    <h2>Shipping Details</h2>
    <p><strong>Name:</strong> {{ session('shippingDetails.name') }}</p>
    <p><strong>Mobile:</strong> {{ session('shippingDetails.mobile') }}</p>
    <p><strong>Address:</strong> {{ session('shippingDetails.address') }}</p>

    <form action="{{ route('payment.process') }}" method="POST">
        @csrf
        <button type="submit">Pay Now</button>
    </form>
    </div>
    @endsection