<?php
// filepath: app/Http/Controllers/CheckoutController.php
namespace App\Http\Controllers;

use App\Services\CheckoutService;

class CheckoutController extends Controller
{
    protected $checkoutService;

    public function __construct(CheckoutService $checkoutService)
    {
        $this->checkoutService = $checkoutService;
    }

    public function checkout()
    {
        $this->checkoutService->checkout(auth()->id());
        return redirect('/orders')->with('success', 'Checkout successful!');
    }
}