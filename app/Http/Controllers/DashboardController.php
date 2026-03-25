public function index()
{
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.orders.index');
    }

    if (auth()->check() && auth()->user()->isVendor()) {
        return redirect()->route('vendor.products.index');
    }

    return view('dashboard');
}
