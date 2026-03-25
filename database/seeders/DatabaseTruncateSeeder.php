<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseTruncateSeeder extends Seeder
{
    /**
     * Run the database truncation.
     */
    public function run(): void
    {
        // Disable foreign key checks to avoid constraint violations
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Disable safe update mode
        DB::statement('SET SQL_SAFE_UPDATES = 0;');

        // List of tables to truncate (excluding users, products, and vendors)
        $tables = [
            'transactions',
            'payments',
            'order_items',
            'orders',
            'cart_items',
            'carts',
        ];

        // Truncate each table
        foreach ($tables as $table) {
            DB::table($table)->truncate();
        }

        // Re-enable safe update mode
        DB::statement('SET SQL_SAFE_UPDATES = 1;');

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('All tables truncated successfully, except users, products, and vendors.');
    }
}
