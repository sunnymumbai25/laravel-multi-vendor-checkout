<?php
namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\CancelUnpaidOrders::class, // Register the command here
    ];

    protected function schedule(Schedule $schedule)
    {
        // Schedule the command to run hourly
        $schedule->command('app:cancel-unpaid-orders')->hourly();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}