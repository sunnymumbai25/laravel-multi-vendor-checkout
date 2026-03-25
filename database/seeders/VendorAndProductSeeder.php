<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;
use App\Models\Product;

class VendorAndProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample vendors
        $vendors = [
            ['name' => 'Vendor A', 'email' => 'vendorA@example.com'],
            ['name' => 'Vendor B', 'email' => 'vendorB@example.com'],
            ['name' => 'Vendor C', 'email' => 'vendorC@example.com'],
        ];

        foreach ($vendors as $vendorData) {
            $vendor = Vendor::create($vendorData);

            // Create sample products for each vendor
            $products = [
                ['name' => 'Product 1', 'description' => 'Description for Product 1', 'price' => 100.00, 'stock' => 50],
                ['name' => 'Product 2', 'description' => 'Description for Product 2', 'price' => 200.00, 'stock' => 30],
                ['name' => 'Product 3', 'description' => 'Description for Product 3', 'price' => 300.00, 'stock' => 20],
            ];

            foreach ($products as $productData) {
                $productData['vendor_id'] = $vendor->id;
                Product::create($productData);
            }
        }
    }
}
