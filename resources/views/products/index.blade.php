@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Products</h1>
    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card {{ $product->stock === 0 ? 'bg-light text-muted' : '' }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">Price: ₹{{ number_format($product->price, 2) }}</p>
                        <p class="card-text">Stock: {{ $product->stock > 0 ? $product->stock : 'Out of Stock' }}</p>
                        @if ($product->stock > 0)
                            <form method="POST" action="{{ route('cart.add') }}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control mb-2">

                                <button type="submit" class="btn btn-primary">Add to Cart</button>
                            </form>
                        @else
                            <button class="btn btn-secondary" disabled>Out of Stock</button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection