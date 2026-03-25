<?php
// filepath: /Users/santoshkumarvishwakarma/projects/laravel-multi-vendor-checkout/app/Services/CartService.php
namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;

class CartService
{
    public function addToCart($userId, $productId, $quantity)
    {
        $product = Product::findOrFail($productId);

        if ($quantity > $product->stock) {
            throw new \Exception('Quantity exceeds available stock.');
        }

        $cart = Cart::firstOrCreate(['user_id' => $userId]);

        $cartItem = $cart->items()->updateOrCreate(
            ['product_id' => $productId],
            ['quantity' => $quantity]
        );

        return $cartItem;
    }

    public function getCartGroupedByVendor($userId)
    {
        $cart = Cart::with('items.product.vendor')->where('user_id', $userId)->first();

        return $cart->items->groupBy(function ($item) {
            return $item->product->vendor->name;
        });
    }

    public function getCartItems($userId)
    {
        // Example logic to fetch cart items for the user
        return \App\Models\CartItem::where('user_id', $userId)->get();
    }

    public function getCartItemsByUser($userId)
    {
        // Fetch cart items from the database for the given user ID
        return Cart::where('user_id', $userId)->with('product')->get();
    }
}