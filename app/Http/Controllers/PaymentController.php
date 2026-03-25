<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function showPaymentPage(Request $request)
    {
        try {
            \Log::info('Step 1: Accessing payment page for user.', ['user_id' => auth()->id()]);

            $razorpayKey = env('RAZORPAY_KEY');
            $razorpaySecret = env('RAZORPAY_SECRET');
            \Log::info('Step 2: Razorpay credentials loaded.', ['key' => $razorpayKey]);

            $cart = session()->get('cart', []);
            \Log::info('Step 3: Cart retrieved from session.', ['cart' => $cart]);

            if (empty($cart)) {
                \Log::warning('Cart is empty. Redirecting to cart page.');
                return redirect()->route('cart.index')->withErrors(['error' => 'Your cart is empty.']);
            }

            $databaseOrder = Order::where('user_id', auth()->id())->latest()->first();
            if (!$databaseOrder) {
                \Log::error('No database order found for the user.', ['user_id' => auth()->id()]);
                return redirect()->route('cart.index')->withErrors(['error' => 'No order found. Please try again.']);
            }

            // Check if the payment_status field exists and if the payment is already completed
            if (isset($databaseOrder->payment_status) && $databaseOrder->payment_status === 'paid') {
                \Log::info('Step 4: Payment already completed. Redirecting to success page.', ['order_id' => $databaseOrder->id]);
                return redirect()->route('order.success', ['order_id' => $databaseOrder->id])
                    ->with('message', 'Payment successful. Your order has been placed.');
            }

            $productIds = array_keys($cart);
            $products = Product::with('vendor')->whereIn('id', $productIds)->get()->keyBy('id'); // Include vendor details
            \Log::info('Step 5: Fetched products for payment page.', ['products' => $products->toArray()]);

            $total = 0;
            foreach ($cart as $productId => $item) {
                $product = $products->get($productId);
                $total += $product->price * $item['quantity'];
            }
            \Log::info('Step 6: Total amount calculated for payment.', ['total' => $total]);

            $api = new Api($razorpayKey, $razorpaySecret);

            $razorpayOrder = $api->order->create([
                'receipt' => 'order_rcpt_' . time(),
                'amount' => $total * 100,
                'currency' => 'INR',
            ]);
            \Log::info('Step 7: Razorpay order created successfully.', ['razorpay_order' => $razorpayOrder->toArray()]);

            $user = auth()->user(); // Retrieve the authenticated user

            $viewData = [
                'cart' => $cart,
                'products' => $products,
                'total' => $total,
                'amount' => $total,
                'razorpayOrderId' => $razorpayOrder->id,
                'orderId' => $razorpayOrder->id,
                'databaseOrderId' => $databaseOrder->id,
                'key' => $razorpayKey,
                'user' => $user, // Pass user information to the view
                'contact' => $user->contact, // Pass contact information to the view
                'shipping_address' => $user->shipping_address, // Pass shipping address to the view
                'order' => $databaseOrder, // Pass the order details to the view
            ];
            \Log::info('Step 8: Data passed to the view.', $viewData);

            return view('payment.razorpay_form', $viewData);
        } catch (\Exception $e) {
            \Log::error('Error creating Razorpay order.', ['error' => $e->getMessage()]);
            return redirect()->route('cart.index')->withErrors(['error' => 'Unable to create payment. Please try again later.']);
        }
    }

    public function handleRazorpayPayment(Request $request)
    {
        \Log::info('Step 1: Handling Razorpay payment request.', ['request_data' => $request->all()]);

        try {
            // Validate the order_id and razorpay_order_id
            $orderId = $request->input('order_id');
            $razorpayOrderId = $request->input('razorpay_order_id');
            $razorpayPaymentId = $request->input('razorpay_payment_id');

            if (!$orderId || !$razorpayOrderId || !$razorpayPaymentId) {
                \Log::warning('Missing required payment details.', [
                    'order_id' => $orderId,
                    'razorpay_order_id' => $razorpayOrderId,
                    'razorpay_payment_id' => $razorpayPaymentId,
                ]);
                return redirect()->route('cart.index')->with('error', 'Missing payment details. Please try again.');
            }

            \Log::info('Step 2: Validating order existence.', ['order_id' => $orderId]);

            // Retrieve the order using the order_id
            $order = Order::find($orderId);
            if (!$order) {
                \Log::warning('Order not found.', ['order_id' => $orderId]);
                return redirect()->route('cart.index')->with('error', 'The order you are trying to pay for does not exist. Please try again.');
            }

            \Log::info('Step 3: Order found.', ['order_id' => $order->id, 'order_status' => $order->status]);

            // Fetch payment details from Razorpay
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $payment = $api->payment->fetch($razorpayPaymentId);

            \Log::info('Step 4: Fetched payment details from Razorpay.', ['payment' => $payment->toArray()]);

            if ($payment->status === 'captured') {
                \Log::info('Step 5: Payment captured successfully.', ['payment_id' => $payment->id, 'amount' => $payment->amount]);

                // Use a database transaction to ensure atomicity
                \DB::transaction(function () use ($order) {
                    // Update the order status and payment status
                    $order->update([
                        'payment_status' => 'paid',
                        'status' => 'confirmed',
                    ]);

                    \Log::info('Step 6: Order updated after successful payment.', ['order_id' => $order->id]);

                    // Clear the cart from the session
                    session()->forget('cart');
                    session()->forget('cart_id');
                    \Log::info('Step 7: Cart cleared from session after successful payment.');
                });

                // Redirect to the success page
                \Log::info('Step 8: Redirecting to success page.', ['order_id' => $order->id]);
                return redirect()->route('order.success', ['order_id' => $order->id])
                    ->with('success', 'Your payment was successful, and your order has been placed.');
            }

            \Log::warning('Payment not captured.', ['payment_status' => $payment->status]);
            return redirect()->route('cart.index')->with('error', 'Your payment could not be captured. Please try again or contact support.');
        } catch (\Exception $e) {
            \Log::error('Error processing Razorpay payment.', ['error' => $e->getMessage()]);
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }

    public function processPayment(Request $request)
    {
        \Log::info('Processing payment.', ['request_data' => $request->all()]);

        try {
            // Add your payment processing logic here
            return redirect()->route('order.success', ['order_id' => $request->order_id])
                ->with('success', 'Payment processed successfully.');
        } catch (\Exception $e) {
            \Log::error('Error processing payment.', ['error' => $e->getMessage()]);
            return redirect()->route('cart.index')->withErrors(['error' => 'Unable to process payment. Please try again later.']);
        }
    }
}