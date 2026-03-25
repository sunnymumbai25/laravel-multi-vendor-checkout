document.addEventListener('DOMContentLoaded', function () {
    const clearCartBtn = document.getElementById('clear-cart-btn');

    if (clearCartBtn) {
        clearCartBtn.addEventListener('click', function () {
            if (confirm('Are you sure you want to clear the cart?')) {
                // Clear cart logic
                fetch('/cart/clear', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Cart cleared successfully!..........');
                        location.reload(); // Reload the page to reflect changes
                    } else {
                        alert('Failed to clear the cart.');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        });
    }
});
