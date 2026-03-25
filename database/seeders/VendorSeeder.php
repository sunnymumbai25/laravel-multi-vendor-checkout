<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        Vendor::create([
            'name' => 'Vendor User',
            'email' => 'vendor@example.com',
        ]);

        Vendor::create([
            'id' => 13, // Ensure the ID is explicitly set
            'name' => 'Vendor 13',
            'email' => 'vendor13@example.com',
        ]);
    }
}
