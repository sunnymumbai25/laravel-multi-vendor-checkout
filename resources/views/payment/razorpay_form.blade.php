@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Payment Page</h1>

    <!-- User Information -->
    <div class="mb-4">
        <h3>User Information</h3>
        <p><strong>Name:</strong> {{ $order->name }}</p>
        <p><strong>Contact Number:</strong> {{ $order->contact }}</p>
        <p><strong>Shipping Address:</strong> {{ $order->shipping_address }}</p>
    </div>

    <!-- Product Details -->
    <div class="mb-4">
        <h3>Product Details</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Vendor Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cart as $productId => $item)
                    @php
                        $product = $products->get($productId);
                    @endphp
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->vendor->name }}</td> <!-- Display vendor name -->
                        <td>₹{{ number_format($product->price, 2) }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>₹{{ number_format($product->price * $item['quantity'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end"><strong>Total:</strong></td>
                    <td><strong>₹{{ number_format($total, 2) }}</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Razorpay Payment Button -->
    <button id="rzp-button" class="btn btn-success">Pay with Razorpay</button>
</div>

<!-- Razorpay Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const options = {
            key: "{{ $key }}", // Razorpay API Key
            amount: "{{ $total * 100 }}", // Amount in paise (₹1 = 100 paise)
            currency: "INR",
            name: "Multi-Vendor Checkout",
            description: "Order Payment",
            image: "{{ asset('images/logo.png') }}", // Optional: Add your logo URL
            order_id: "{{ $razorpayOrderId }}", // Razorpay Order ID
            handler: function (response) {
                // Handle successful payment
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('payment.process') }}";

                // Add CSRF token
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = "{{ csrf_token() }}";
                form.appendChild(csrfInput);

                // Add Razorpay payment details
                const razorpayPaymentIdInput = document.createElement('input');
                razorpayPaymentIdInput.type = 'hidden';
                razorpayPaymentIdInput.name = 'razorpay_payment_id';
                razorpayPaymentIdInput.value = response.razorpay_payment_id;
                form.appendChild(razorpayPaymentIdInput);

                const razorpayOrderIdInput = document.createElement('input');
                razorpayOrderIdInput.type = 'hidden';
                razorpayOrderIdInput.name = 'razorpay_order_id';
                razorpayOrderIdInput.value = response.razorpay_order_id;
                form.appendChild(razorpayOrderIdInput);

                const razorpaySignatureInput = document.createElement('input');
                razorpaySignatureInput.type = 'hidden';
                razorpaySignatureInput.name = 'razorpay_signature';
                razorpaySignatureInput.value = response.razorpay_signature;
                form.appendChild(razorpaySignatureInput);

                // Add order_id
                const orderIdInput = document.createElement('input');
                orderIdInput.type = 'hidden';
                orderIdInput.name = 'order_id';
                orderIdInput.value = "{{ $order->id }}";
                form.appendChild(orderIdInput);

                document.body.appendChild(form);
                form.submit();
            },
            prefill: {
                name: "{{ $order->name }}",
                email: "{{ $user->email }}",
                contact: "{{ $order->contact }}"
            },
            theme: {
                color: "#3399cc"
            }
        };

        const rzp = new Razorpay(options);

        document.getElementById('rzp-button').addEventListener('click', function (e) {
            rzp.open();
            e.preventDefault();
        });
    });
</script>
@endsection
