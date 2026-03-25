<?php
namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Cart; // Assuming you are using a cart package

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        // Clear the cart
        Cart::clear();

        // Logout the user
        Auth::logout();

        // Redirect to the login page or home
        return redirect('/login');
    }
}
