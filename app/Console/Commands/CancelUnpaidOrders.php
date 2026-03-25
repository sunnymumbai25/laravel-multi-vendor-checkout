<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Order;

#[Signature('app:cancel-unpaid-orders')]
#[Description('Cancel unpaid orders after a certain time period')]
class CancelUnpaidOrders extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $unpaidOrders = Order::where('status', 'pending')
            ->where('created_at', '<', now()->subHours(2)) // Orders older than 2 hours
            ->get();

        foreach ($unpaidOrders as $order) {
            $order->update(['status' => 'cancelled']);
            $this->info("Cancelled Order ID: {$order->id}");
        }

        $this->info('Unpaid orders have been cancelled.');
    }
}
