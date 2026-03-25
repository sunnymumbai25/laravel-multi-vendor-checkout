<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email'];

    // Relationship with products
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Relationship with orders (via products)
    public function orders()
    {
        return $this->hasManyThrough(
            \App\Models\OrderItem::class,
            \App\Models.Product::class,
            'vendor_id', // Foreign key on products table
            'product_id', // Foreign key on order_items table
            'id', // Local key on vendors table
            'id' // Local key on products table
        );
    }

    // Scope to filter active vendors
    public function scopeActive($query)
    {
        return $query->where('status', 1); // Assuming a 'status' column exists
    }

    // Check if the vendor has any products
    public function hasProducts()
    {
        return $this->products()->exists();
    }
}
