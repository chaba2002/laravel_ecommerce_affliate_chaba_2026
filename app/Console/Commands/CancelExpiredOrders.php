<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use Carbon\Carbon;

class CancelExpiredOrders extends Command
{
    protected $signature = 'orders:clean-expired';
    protected $description = 'Ghairi oda zote zilizokaa zaidi ya masaa 2 bila kulipwa';

    public function handle()
    {
        // Tafuta oda ambazo ziko pending zaidi ya masaa 2 (au muda unaotaka)
        $expiredHours = 2;
        $cutoffTime = Carbon::now()->subHours($expiredHours);

        $affectedRows = Order::where('payment_status', 'pending')
            ->where('order_status', 'pending')
            ->where('created_at', '<=', $cutoffTime)
            ->update([
                'order_status'   => 'cancelled',
                'payment_status' => 'failed',
                'notes'          => 'System Auto-Cancelled: Order expired after ' . $expiredHours . ' hours of non-payment.',
            ]);

        $this->info("Kazi imekamilika: Oda {$affectedRows} zimeghairiwa kiotomatiki.");
    }
}