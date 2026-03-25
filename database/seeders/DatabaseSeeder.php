<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->truncateTables();

        // Seed only users, vendors, and products
        $this->call(UserSeeder::class);
        $this->call(VendorAndProductSeeder::class);
    }

    private function truncateTables(): void
    {
        // Disable foreign key checks to avoid constraint violations
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // List of tables to truncate (excluding users, products, and vendors)
        $tables = [
            'transactions',
            'payments',
            'order_items',
            'orders',
            'cart_items',
            'carts',
        ];

        // Truncate each table if it exists
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
            }
        }

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('All tables truncated successfully, except users, products, and vendors.');
    }
}
