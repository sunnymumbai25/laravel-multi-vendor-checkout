<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminOrderController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/payment', [PaymentController::class, 'showPaymentPage'])->name('payment.page');
    Route::post('/process-payment', [PaymentController::class, 'handleRazorpayPayment'])->name('payment.process');
    // Route::post('/payment/razorpay', [PaymentController::class, 'handleRazorpayPayment'])->name('payment.razorpay');

    Route::delete('/order/{orderId}/item/{itemId}', [OrderController::class, 'removeItemFromOrder'])->name('order.item.remove');
});

Route::middleware(['auth', 'normal.user'])->group(function () {
    Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/clear', [CartController::class, 'clearCart'])->name('cart.clear');
    Route::delete('/cart/remove/{productId}', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/cart/checkout', [CartController::class, 'processCheckout'])->name('cart.processCheckout');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show'); // Add this route
    Route::patch('/admin/orders/{order}', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');
});

Route::middleware(['auth', 'vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/products', [\App\Http\Controllers\VendorController::class, 'index'])->name('products.index');
    Route::get('/products/create', [\App\Http\Controllers\VendorController::class, 'create'])->name('products.create');
    Route::post('/products', [\App\Http\Controllers\VendorController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [\App\Http\Controllers\VendorController::class, 'edit'])->name('products.edit');
    Route::patch('/products/{product}', [\App\Http\Controllers\VendorController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [\App\Http\Controllers\VendorController::class, 'destroy'])->name('products.destroy');
});

Route::middleware(['auth', 'vendor'])->group(function () {
    Route::get('/vendor/products', function () {
        \Log::info('Route /vendor/products accessed.');
        return app(\App\Http\Controllers\VendorController::class)->index();
    })->name('vendor.products.index');
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [\App\Http\Controllers\VendorController::class, 'create'])->name('products.create');
Route::post('/checkout', [CheckoutController::class, 'checkout'])->name('checkout');
Route::get('/order', [OrderController::class, 'index'])->name('order.index');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/order-success/{order_id}', function ($order_id) {
    $order = \App\Models\Order::find($order_id);

    if (!$order) {
        return redirect()->route('order.failed')->withErrors(['error' => 'Order not found.']);
    }

    $payment = \App\Models\Payment::where('order_id', $order->id)->first();

    return view('order.success', compact('order', 'payment'));
})->name('order.success');

Route::get('/order-failed', function () {
    return view('order.failed');
})->name('order.failed');

// Razorpay payment routes
// Route::post('/payment/razorpay', [PaymentController::class, 'handleRazorpayPayment'])->name('payment.razorpay');

Route::post('/logout', function () {
    // Clear cart session on logout
    session()->forget('cart');
    Auth::logout();
    return redirect('/');
})->name('logout');

Route::get('/order/success/{order_id}', [OrderController::class, 'success'])->name('order.success');

require __DIR__.'/auth.php';