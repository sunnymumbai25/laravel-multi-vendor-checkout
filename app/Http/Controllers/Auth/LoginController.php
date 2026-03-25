namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
// ...existing code...

class LoginController extends Controller
{
    // ...existing code...

    public function logout(Request $request)
    {
        // Clear the cart
        \Cart::clear(); // Replace with your cart clearing logic if using a custom cart package

        // Perform the logout
        $this->guard()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // ...existing code...
}
