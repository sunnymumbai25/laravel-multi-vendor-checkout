@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Your Cart</h1>

    @if ($errors->has('cart'))
        <div class="alert alert-danger">
            {{ $errors->first('cart') }}
        </div>
    @endif

    @if (empty($cart))
        <p>Your cart is empty.</p>
    @else
        @foreach ($cart as $vendorName => $items)
            <h2>Vendor: {{ $vendorName }}</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>${{ $item->product->price }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ $item->product->price * $item->quantity }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $item->product->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
        <div class="cart-total">
            <h3>Total: ${{ $total }}</h3>
        </div>
        <form action="{{ route('cart.clear') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-danger">Clear Cart</button>
        </form>
        <div class="text-end mt-4">
            <a href="{{ route('cart.checkout') }}" class="btn btn-primary">Checkout</a>
        </div>
    @endif
</div>
@endsection