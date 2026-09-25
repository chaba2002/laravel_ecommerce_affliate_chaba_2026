<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CleanupExpiredOrders extends Command
{
    protected $signature = 'orders:cleanup-expired';
    protected $description = 'Rudisha stock na ghairi oda zilizopitiliza masaa 24 zikiwa pending';

    public function handle()
    {
        // Pata oda zote za pending zilizozidi masaa 24
        $expiredOrders = Order::where('payment_status', 'pending')
            ->where('order_status', 'pending')
            ->where('created_at', '<=', Carbon::now()->subHours(24))
            ->get();

        foreach ($expiredOrders as $order) {
            DB::transaction(function () use ($order) {
                foreach ($order->items as $item) {
                    Product::where('id', $item->product_id)
                        ->lockForUpdate()
                        ->increment('stock', $item->quantity);
                }

                $order->update([
                    'order_status'   => 'cancelled',
                    'payment_status' => 'expired',
                ]);
            });
            
            $this->info("Order {$order->order_number} imekuwa expired na stock imerudishwa.");
        }
    }
}