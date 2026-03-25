<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\CartItem;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $carts = Cart::with('items')->get();

        foreach ($carts as $cart) {
            $order = Order::create([
                'user_id' => $cart->user_id,
                'vendor_id' => $cart->items->first()->vendor_id ?? 0,
                'total_amount' => $cart->items->sum(fn($item) => $item->quantity * $item->price),
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'cart_id' => $cart->id,
            ]);

            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'vendor_id' => $cartItem->vendor_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                    'total' => $cartItem->quantity * $cartItem->price,
                ]);
            }
        }
    }
}
