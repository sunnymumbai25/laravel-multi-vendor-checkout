<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $products = Product::where('vendor_id', auth()->id())->get();
        return view('vendor.products.index', compact('products'));
    }

    public function create()
    {
        return view('vendor.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $vendorId = auth()->id(); // Ensure the vendor_id is set to the authenticated vendor's ID

        \Log::info('Creating product for vendor...', ['vendor_id' => $vendorId]);

        Product::create([
            'vendor_id' => $vendorId,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'status' => 1,
        ]);

        return redirect()->route('vendor.products.index')->with('success', 'Product added successfully.');
    }

    public function edit(Product $product)
    {
        if ($product->vendor_id !== auth()->id()) {
            return redirect()->route('vendor.products.index')->withErrors(['error' => 'Unauthorized access.']);
        }

        return view('vendor.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->vendor_id !== auth()->id()) {
            return redirect()->route('vendor.products.index')->withErrors(['error' => 'Unauthorized access.']);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product->update($request->only(['name', 'price', 'stock']));

        return redirect()->route('vendor.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->vendor_id !== auth()->id()) {
            return redirect()->route('vendor.products.index')->withErrors(['error' => 'Unauthorized access.']);
        }

        $product->delete();
        return redirect()->route('vendor.products.index')->with('success', 'Product deleted successfully.');
    }
}
