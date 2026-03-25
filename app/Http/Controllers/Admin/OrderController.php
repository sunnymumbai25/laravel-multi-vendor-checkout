<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();

        // Filter by status
        if ($request->has('status') && $request->status !== null) {
            $query->where('status', $request->status);
        }

        // Filter by vendor
        if ($request->has('vendor_id') && $request->vendor_id !== null) {
            $query->where('vendor_id', $request->vendor_id);
        }

        // Filter by customer
        if ($request->has('customer_id') && $request->customer_id !== null) {
            $query->where('user_id', $request->customer_id);
        }

        $orders = $query->with(['user', 'vendor', 'orderItems'])->paginate(10);

        $vendors = Vendor::all();
        $customers = User::where('role', 'customer')->get();

        return view('admin.orders.index', compact('orders', 'vendors', 'customers'));
    }
}
