<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;
use App\Models\Product;

class VendorProductSeeder extends Seeder
{
    public function run()
    {
        // Create Vendors
        $vendors = Vendor::factory()->count(3)->create();

        // Create Products for each Vendor
        $vendors->each(function ($vendor) {
            Product::factory()->count(5)->create([
                'vendor_id' => $vendor->id,
            ]);
        });
    }
}
