// ...existing code...

<div class="cart-actions">
    <!-- Ensure this section is visible -->
    <form action="{{ route('cart.clear') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="btn btn-danger">Clear Cart</button>
    </form>
</div>

// ...existing code...
