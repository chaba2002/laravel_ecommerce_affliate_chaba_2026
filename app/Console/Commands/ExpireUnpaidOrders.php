<?php

namespace App\Console\Commands;

use App\Models\{Order, Payment};
use App\Services\{ClickPesaService, PaymentService};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\{DB, Log};

class ExpireUnpaidOrders extends Command
{
    protected $signature = 'orders:expire-unpaid {--minutes=20} {--dry-run}';
    protected $description = 'Ghairi order zisizolipwa na rudisha stock';

    public function handle(ClickPesaService $clickPesa, PaymentService $payments): void
    {
        $orders = Order::where('payment_status', 'pending')
            ->where('order_status', 'pending')
            ->where('created_at', '<=', now()->subMinutes((int) $this->option('minutes')))
            ->get();

        foreach ($orders as $order) {
            if ($this->option('dry-run')) {
                $this->line("{$order->order_number} | {$order->created_at}");
                continue;
            }

            $payment = Payment::where('order_id', $order->id)->first();
            $status = '';
            $collected = null;

            if ($payment) {
                try {
                    $r = $clickPesa->queryPaymentStatus($payment->transaction_id);
                    $record = $r[0] ?? $r['data'] ?? $r;
                    $status = strtolower((string) ($record['status'] ?? ''));
                    $collected = $record['collectedAmount'] ?? null;
                } catch (\Throwable $e) {
                    Log::warning("Status {$order->order_number}: {$e->getMessage()}");
                }
            }

            if (in_array($status, ['success', 'successful', 'completed', 'paid', 'settled'])) {
                if ($collected !== null && (float) $collected + 1 < (float) $order->total) {
                    Log::error("Kiasi hakilingani: {$order->order_number}");
                    continue;
                }
                $this->markPaid($order->id, $payments);
                continue;
            }

            if (in_array($status, ['pending', 'processing', 'initiated'])) {
                continue;
            }

            // Jibu halieleweki: subiri hadi saa 2
            if ($payment && $status === '' && $order->created_at->gt(now()->subHours(2))) {
                continue;
            }

            $this->expire($order->id);
        }
    }

    private function markPaid(int $id, PaymentService $payments): void
    {
        DB::transaction(function () use ($id, $payments) {
            $order = Order::lockForUpdate()->find($id);
            if ($order->payment_status !== 'pending') {
                return;
            }
            $order->update(['payment_status' => 'paid', 'order_status' => 'processing']);
            Payment::where('order_id', $id)->update(['status' => 'success', 'paid_at' => now()]);
            $payments->generateCommission($order);
        });
    }

    private function expire(int $id): void
    {
        DB::transaction(function () use ($id) {
            $order = Order::with('items.product')->lockForUpdate()->find($id);
            if ($order->payment_status !== 'pending' || $order->order_status !== 'pending') {
                return;
            }
            foreach ($order->items as $item) {
                $item->product?->increment('stock', $item->quantity);
            }
            $order->update(['payment_status' => 'failed', 'order_status' => 'cancelled']);
            Payment::where('order_id', $id)->update(['status' => 'failed']);
        });
    }
}