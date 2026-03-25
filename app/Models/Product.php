<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Vendor; // Import the Vendor model is imported

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['vendor_id', 'name', 'price', 'stock', 'status'];

    public static function boot()
    {
        parent::boot();

        static::saving(function ($product) {
            \Log::info('Saving product...', ['vendor_id' => $product->vendor_id]);

            // Ensure the vendor_id exists in the vendors table
            if (!Vendor::where('id', $product->vendor_id)->exists()) {
                \Log::error('Invalid vendor_id detected.', ['vendor_id' => $product->vendor_id]);
                throw new \Exception('Invalid vendor_id: Vendor does not exist.');
            }
        });
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
