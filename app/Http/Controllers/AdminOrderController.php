<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{

    public function index(Request $request)
    {
        \Log::info('AdminOrderController@index method called.');

        try {
            $query = Order::with('user', 'orderItems.product');

            // Apply filters
            if ($request->has('vendor_id') && $request->vendor_id) {
                $query->whereHas('orderItems', function ($q) use ($request) {
                    $q->where('vendor_id', $request->vendor_id);
                });
            }

            if ($request->has('customer_id') && $request->customer_id) {
                $query->where('user_id', $request->customer_id);
            }

            if ($request->has('status') && $request->status) {
                $query->where('status', $request->status);
            }

            $orders = $query->paginate(10); // Add pagination
            \Log::info('Orders retrieved successfully.', ['orders_count' => $orders->total()]);
        } catch (\Exception $e) {
            \Log::error('Error retrieving orders.', ['error' => $e->getMessage()]);
            return redirect('/')->withErrors(['error' => 'Unable to retrieve orders.']);
        }

        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        \Log::info('AdminOrderController@updateStatus method called.', ['order_id' => $order->id]);

        $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,delivered,cancelled',
        ]);

        try {
            $order->update(['status' => $request->status]);
            \Log::info('Order status updated successfully.', ['order_id' => $order->id, 'status' => $request->status]);
        } catch (\Exception $e) {
            \Log::error('Error updating order status.', ['error' => $e->getMessage()]);
            return redirect()->route('admin.orders.index')->withErrors(['error' => 'Unable to update order status.']);
        }

        return redirect()->route('admin.orders.index')->with('success', 'Order status updated successfully.');
    }

    public function show(Order $order)
    {
        \Log::info('AdminOrderController@show method called.', ['order_id' => $order->id]);

        $order->load('orderItems.product', 'user'); // Eager load related data

        return view('admin.orders.show', compact('order'));
    }
}
