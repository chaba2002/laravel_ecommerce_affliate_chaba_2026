<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Services\ClickPesaService;
use App\Services\PaymentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CancelStaleOrders extends Command
{
    protected $signature = 'orders:cancel-stale {--minutes=120}';
    protected $description = 'Rudisha stock na futa kabisa oda za pending ambazo hazikulipwa kwa muda mrefu.';

    public function handle(ClickPesaService $clickPesa, PaymentService $paymentService)
    {
        $minutes = (int) $this->option('minutes');

        // Pata oda zote za pending ambazo zimezidi muda
        $staleOrders = Order::with('items')
            ->where('payment_status', 'pending')
            ->where('created_at', '<', now()->subMinutes($minutes))
            ->get();

        if ($staleOrders->isEmpty()) {
            $this->info('Hakuna order za kughairi au kufuta kwa sasa.');
            return;
        }

        $deleted   = 0;
        $recovered = 0;
        $skipped   = 0;

        foreach ($staleOrders as $order) {
            // Tunachukua malipo ya mwisho au ya kwanza kwa ajili ya kuangalia status tu
            $payment = Payment::where('order_id', $order->id)->first();
            $queryReference = $payment->transaction_id ?? $order->order_number;

            $status = '';
            try {
                $response = $clickPesa->queryPaymentStatus($queryReference);
                $latest = is_array($response) && isset($response[0]) ? $response[0] : $response;
                $status = strtoupper($latest['status'] ?? $latest['transactionStatus'] ?? '');
            } catch (\Exception $e) {
                Log::error("ClickPesa Status Check Error kwa Order #{$order->order_number}: " . $e->getMessage());
            }

            // 1. KAMA ILILIPWA CLICKPESA (Lakini Webhook haikufika): Iokoe na uiweke PAID
            if (in_array($status, ['SUCCESS', 'SUCCESSFUL', 'SETTLED', 'COMPLETED', 'PAID'])) {
                DB::transaction(function () use ($order, $payment, $paymentService) {
                    $order->update([
                        'payment_status' => 'paid',
                        'order_status'   => 'processing',
                    ]);

                    if ($payment) {
                        $payment->update([
                            'status'  => 'success',
                            'paid_at' => now(),
                        ]);
                    }

                    $paymentService->generateCommission($order->fresh());
                });

                Log::info("Order #{$order->order_number}: Ilikuwa imelipwa ClickPesa. Imewekwa PAID.");
                $recovered++;
                continue;
            }

            // 2. BADO INAPROCESS CLICKPESA: Acha kwanza kwa usalama
            if (in_array($status, ['PENDING', 'PROCESSING', 'INITIATED'])) {
                $skipped++;
                continue;
            }

            // 3. FAILED / EXPIRED / HAKUNA MALIPO: Restock kisha Futa (Hard Delete) kwenye Database
            DB::transaction(function () use ($order, &$deleted) {
                $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->first();

                if (!$lockedOrder) {
                    return; // Tayari ilishafutwa
                }

                // A. Rudisha Stock Stoo
                foreach ($lockedOrder->items as $item) {
                    Product::where('id', $item->product_id)
                        ->lockForUpdate()
                        ->increment('stock', $item->quantity);
                }

                // B. Futa malipo YOTE yanayohusiana na hii order kwanza (Kuzuia Foreign Key Error)
                Payment::where('order_id', $lockedOrder->id)->delete();

                // C. Futa Order Items na Order yenyewe
                $lockedOrder->items()->delete();
                $lockedOrder->delete();

                $deleted++;
            });
        }

        $this->info("Kazi Imekamilika: Oda {$deleted} zimerudishiwa stock na kufutwa kabisa | {$recovered} zilipatikana zilishalipwa | {$skipped} zinasubiriwa.");
    }
}