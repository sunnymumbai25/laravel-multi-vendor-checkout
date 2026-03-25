@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Payment Failed</h1>
    <p>{{ $errors->first('error') }}</p>

    <a href="{{ route('cart.index') }}" class="btn btn-primary">Go Back to Cart</a>
</div>
@endsection
