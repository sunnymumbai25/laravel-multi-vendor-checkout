@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Dashboard</h1>
    <div class="row">
        <!-- Orders Card (Visible only to Admins) -->
        @can('view-admin-orders') <!-- Use a policy or role check -->
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Orders</div>
                <div class="card-body">
                    <h5 class="card-title">Manage Your Orders</h5>
                    <p class="card-text">View and manage all your orders in one place.</p>
                    <a href="{{ route('order.index') }}" class="btn btn-light">View Orders</a>
                </div>
            </div>
        </div>
        @endcan

        <!-- Products Card -->
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Products</div>
                <div class="card-body">
                    <h5 class="card-title">Browse Products</h5>
                    <p class="card-text">Explore and manage products available for purchase.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-light">View Products</a>
                </div>
            </div>
        </div>

    </div>

    <!-- Additional Section -->
    <div class="row">
        <div class="col-md-12">
            <div class="card bg-light">
                <div class="card-body">
                    <h5 class="card-title">Welcome to the Multi-Vendor Checkout System</h5>
                    <p class="card-text">This is your dashboard where you can manage your orders, browse products, and review your cart. Use the navigation above to explore more features.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
