<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

if (app()->environment('local')) {
    Artisan::command('test:lipa {orderId}', function ($orderId) {
        $order = \App\Models\Order::findOrFail($orderId);

        $order->update(['payment_status' => 'paid', 'order_status' => 'processing']);

        \App\Models\Payment::where('order_id', $order->id)
            ->update(['status' => 'success', 'paid_at' => now()]);

        app(\App\Services\PaymentService::class)->generateCommission($order);

        $this->info("Order #{$order->id}, affiliate: " . ($order->affiliate_id ?? 'HAKUNA'));
    });
}

Artisan::command('commissions:sync', function () {
    \App\Models\Order::whereNotNull('affiliate_id')->get()
        ->each(fn ($o) => app(\App\Observers\OrderObserver::class)->sync($o));
    $this->info('Imekamilika');
});
