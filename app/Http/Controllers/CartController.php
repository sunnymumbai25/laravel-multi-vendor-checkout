<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class CartController extends Controller
{
    // Add product to cart
    public function addToCart(Request $request)
    {
        \Log::info('addToCart method called.', ['request' => $request->all()]);

        // Validate the incoming request
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            // Retrieve or create the cart for the authenticated user
            $cartId = session()->get('cart_id');
            \Log::info('Cart ID retrieved from session.', ['cart_id' => $cartId]);

            if (!$cartId) {
                $cart = Cart::create(['user_id' => auth()->id()]);
                $cartId = $cart->id;
                session()->put('cart_id', $cartId);
                \Log::info('New cart created.', ['cart_id' => $cartId]);
            } else {
                $cart = Cart::where('id', $cartId)->where('user_id', auth()->id())->first();
                if (!$cart) {
                    $cart = Cart::create(['user_id' => auth()->id()]);
                    $cartId = $cart->id;
                    session()->put('cart_id', $cartId);
                    \Log::info('New cart created after session cart not found.', ['cart_id' => $cartId]);
                }
            }

            // Retrieve the product and its vendor
            $product = \App\Models\Product::findOrFail($request->product_id);
            \Log::info('Product retrieved.', ['product' => $product]);

            // Check if the product already exists in the cart
            $cartItem = $cart->items()->where('product_id', $request->product_id)->first();
            \Log::info('Cart item check.', ['cart_item' => $cartItem]);

            if ($cartItem) {
                // Update the quantity and price if the item already exists
                $cartItem->update([
                    'quantity' => $cartItem->quantity + $request->quantity,
                    'price' => $product->price, // Ensure price is explicitly set
                    'vendor_id' => $product->vendor_id,
                ]);
                \Log::info('Cart item updated.', ['cart_item' => $cartItem]);
            } else {
                // Create a new cart item if it doesn't exist
                $cartItem = new \App\Models\CartItem();
                $cartItem->cart_id = $cart->id;
                $cartItem->product_id = $request->product_id;
                $cartItem->vendor_id = $product->vendor_id;
                $cartItem->quantity = $request->quantity;
                $cartItem->price = $product->price; // Ensure price is explicitly set
                $cartItem->save();
                \Log::info('New cart item created.', ['cart_item' => $cartItem]);
            }

            // Update the session cart
            $sessionCart = session()->get('cart', []);
            if (isset($sessionCart[$request->product_id])) {
                $sessionCart[$request->product_id]['quantity'] += $request->quantity;
            } else {
                $sessionCart[$request->product_id] = [
                    'product_id' => $request->product_id,
                    'quantity' => $request->quantity,
                ];
            }
            session()->put('cart', $sessionCart);
            \Log::info('Session cart updated.', ['session_cart' => $sessionCart]);

            \Log::info('Cart updated in session:', $sessionCart);

            return redirect()->route('cart.index')->with('success', 'Product added to cart.');
        } catch (\Exception $e) {
            \Log::error('Error in addToCart method.', ['error' => $e->getMessage()]);
            return redirect()->route('cart.index')->withErrors(['error' => 'Unable to add product to cart. Please try again later.']);
        }
    }

    // View cart grouped by vendor
    public function viewCart()
    {
        $sessionCart = session()->get('cart', []);
        \Log::info('Session cart in viewCart:', $sessionCart);

        if (empty($sessionCart)) {
            return view('cart.index', ['cart' => [], 'total' => 0]);
        }

        $total = 0;
        $groupedCart = [];

        foreach ($sessionCart as $productId => $item) {
            $product = \App\Models\Product::find($productId);
            if ($product) {
                $vendorName = $product->vendor->name;
                $groupedCart[$vendorName][] = (object) [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                ];
                $total += $product->price * $item['quantity'];
            }
        }

        return view('cart.index', ['cart' => $groupedCart, 'total' => $total]);
    }

    // Process checkout
    public function processCheckout(Request $request)
    {
        \Log::info('processCheckout method called.', ['request' => $request->all()]);

        // Validate the request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/', // Only letters and spaces allowed
            'contact' => 'required|string|max:15|regex:/^[0-9]+$/', // Only numbers allowed
            'address' => 'required|string|max:500',
        ]);

        \Log::info('Checkout form validated successfully.', ['validated_data' => $validatedData]);

        $cartId = session()->get('cart_id');
        \Log::info('Cart ID retrieved from session.', ['cart_id' => $cartId]);

        if (!$cartId) {
            \Log::warning('Cart ID not found in session.');
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $cart = Cart::with('items')->where('id', $cartId)->where('user_id', auth()->id())->first();
        \Log::info('Cart retrieved.', ['cart' => $cart]);

        if (!$cart || $cart->items->isEmpty()) {
            \Log::warning('Cart is empty or not found.', ['cart_id' => $cartId]);
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        try {
            // Calculate total amount
            $totalAmount = $cart->items->sum(fn($item) => $item->quantity * $item->price);

            // Create an order
            $order = new Order();
            $order->user_id = auth()->id();
            $order->total_amount = $totalAmount;
            $order->total = $totalAmount;
            $order->status = 'pending';
            $order->payment_status = 'unpaid';
            $order->name = $validatedData['name'];
            $order->contact = $validatedData['contact'];
            $order->shipping_address = $validatedData['address'];
            $order->save();
            \Log::info('Order created.', ['order' => $order]);

            // Prepare data for bulk insert
            $orderItemsData = [];
            foreach ($cart->items as $cartItem) {
                $orderItemsData[] = [
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'vendor_id' => $cartItem->vendor_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                    'total' => $cartItem->quantity * $cartItem->price,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Insert order items in bulk
            \App\Models\OrderItem::insert($orderItemsData);
            \Log::info('Order items inserted for order ID: ' . $order->id);

            return redirect()->route('payment.page')->with('success', 'Order created. Proceed to payment.');
        } catch (\Exception $e) {
            \Log::error('Error in processCheckout method.', ['error' => $e->getMessage()]);
            return redirect()->route('cart.index')->withErrors(['error' => 'Unable to process checkout. Please try again later.']);
        }
    }

    // Group cart items by vendor
    private function groupCartByVendor($cartItems)
    {
        $groupedCart = [];
        foreach ($cartItems as $item) {
            $vendorId = $item->product->vendor->id;
            $groupedCart[$vendorId][] = [
                'product' => $item->product,
                'quantity' => $item->quantity,
            ];
        }

        return $groupedCart;
    }

    // Clear the cart
    public function clearCart()
    {
        $cart = Cart::where('user_id', auth()->id())->first();

        if ($cart) {
            $cart->items()->delete();
            $cart->delete();
        }

        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart has been cleared.');
    }

    // Remove a specific product from the cart
    public function removeFromCart($productId)
    {
        $cart = Cart::where('user_id', auth()->id())->first();

        if ($cart) {
            $cart->items()->where('product_id', $productId)->delete();
        }

        $sessionCart = session()->get('cart', []);
        if (isset($sessionCart[$productId])) {
            unset($sessionCart[$productId]);
            session()->put('cart', $sessionCart);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    // Checkout page
    public function checkout()
    {
        $sessionCart = session()->get('cart', []);
        \Log::info('Session cart during checkout page access:', $sessionCart);

        if (empty($sessionCart)) {
            \Log::warning('Cart is empty during checkout page access.');
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        return view('cart.checkout', ['cart' => $sessionCart]);
    }
}