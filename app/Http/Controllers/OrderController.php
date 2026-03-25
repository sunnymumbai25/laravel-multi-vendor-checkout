<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index()
    {
        return view('order.index'); // Ensure the 'order.index' view exists
    }
    public function store(Request $request)
    {
        // Example: Process the order
        $orderData = $request->all();

        // You can add logic to save the order to the database here
        return response()->json([
            'message' => 'Order has been initiated successfully. Please proceed to payment.',
            'order' => $orderData,
        ]);
    }

    public function createOrder(Request $request)
    {
        // ...existing code...

        // Remove product validation logic
        \Log::info('Creating order without product validation.');

        // Proceed with order creation and payment
        // ...existing code...
    }

    public function processCheckout(Request $request)
    {
        // Remove product validation logic
        \Log::info('Processing checkout without product validation.');

        // Proceed with order creation
        // ...existing code...
    }

    public function handleRazorpayPayment(Request $request)
    {
        // Remove product validation logic
        \Log::info('Handling Razorpay payment without product validation.');

        // Proceed with Razorpay payment and order creation
        // ...existing code...
    }

    public function removeItemFromOrder(Request $request, $orderId, $itemId)
    {
        $order = Order::where('id', $orderId)->where('user_id', auth()->id())->first();

        if (!$order) {
            return redirect()->route('order.index')->withErrors(['error' => 'Order not found.']);
        }

        if ($order->status !== 'pending') {
            return redirect()->route('order.index')->withErrors(['error' => 'Items cannot be removed from an order that is not pending.']);
        }

        $orderItem = $order->orderItems()->where('id', $itemId)->first();

        if (!$orderItem) {
            return redirect()->route('order.index')->withErrors(['error' => 'Order item not found.']);
        }

        // Remove the item from the order
        $orderItem->delete();

        // Recalculate the total amount for the order
        $newTotal = $order->orderItems()->sum(\DB::raw('quantity * price'));
        $order->update(['total' => $newTotal]);

        \Log::info("Item removed from order. Order ID: {$orderId}, Item ID: {$itemId}, New Total: {$newTotal}");

        return redirect()->route('order.index')->with('success', 'Item removed from the order successfully.');
    }

    public function success($order_id)
    {
        \Log::info('Accessing success page.', ['order_id' => $order_id]);

        $order = Order::find($order_id);

        if (!$order) {
            \Log::error('Order not found for success page.', ['order_id' => $order_id]);
            return redirect()->route('order.index')->withErrors(['error' => 'Order not found.']);
        }

        return view('order.success', ['order' => $order]);
    }
}