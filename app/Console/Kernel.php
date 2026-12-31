<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('orders:expire-unpaid')->everyFiveMinutes()->withoutOverlapping();

        $schedule->call(function () {
    \App\Models\Cart::whereHas('items')
        ->whereDoesntHave('items', fn ($q) => $q->where('updated_at', '>', now()->subMinutes(15)))
        ->get()
        ->each(fn ($cart) => $cart->items()->delete());
})->everyMinute()->name('futa-cart-za-zamani')->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
