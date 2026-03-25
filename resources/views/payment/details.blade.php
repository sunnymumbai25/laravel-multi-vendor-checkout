@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Payment Page</h1>
    <p>Please review your cart details and proceed with the payment.</p>

    <h3>Cart Summary</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach ($cart as $productId => $item)
                @php
                    $product = $products->get($productId);
                    $itemTotal = $product->price * $item['quantity'];
                    $total += $itemTotal;
                @endphp
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>${{ $product->price }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>${{ $itemTotal }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Total: ${{ $total }}</h3>

    <form action="{{ route('payment.process') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success">Proceed to Payment</button>
    </form>
</div>
@endsection
