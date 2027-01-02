<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Cart;
use App\Models\Commission;
use App\Services\ClickPesaService;
use App\Services\NextSmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected ClickPesaService $clickPesa;
    protected NextSmsService $sms;

    public function __construct(ClickPesaService $clickPesa, NextSmsService $sms)
    {
        $this->clickPesa = $clickPesa;
        $this->sms = $sms;
    }

        private function sendPaidSms(Order $order): void
    {
        try {
            $order->loadMissing('user');

            $name = $order->user->name ?? $order->guest_name ?? null;
            if (!$name) {
                $name = trim(str_replace('Customer:', '', (string) $order->notes)) ?: 'Mteja';
            }

            $amount = number_format((float) $order->total, 0);

            $message = "Habari {$name}, malipo yako ya TZS {$amount} kwa oda namba {$order->order_number} yamepokelewa Kikamilifu. Oda yako inaandaliwa. Asante kwa kuchagua Rode Poultry Tanzania";

            $this->sms->sendSms($order->phone, $message);
        } catch (\Throwable $e) {
            Log::error('Paid SMS Failed for Order #' . $order->id . ': ' . $e->getMessage());
        }
    }

    public function initiateClickPesa(Order $order, string $phone, ?string $reference = null): array
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '255' . substr($cleanPhone, 1);
        } elseif (!str_starts_with($cleanPhone, '255')) {
            $cleanPhone = '255' . $cleanPhone;
        }

        try {
            $rawOrderRef = (string) $order->order_number; 

            $cleanOrderRef = preg_replace('/[^A-Za-z0-9]/', '', $rawOrderRef);
            if (!str_starts_with(strtoupper($cleanOrderRef), 'ORD')) {
                $cleanOrderRef = 'ORD' . $cleanOrderRef;
            }
            $cleanOrderRef = strtoupper(substr($cleanOrderRef, 0, 20));
            $cleanOrderRef = $reference ?? $cleanOrderRef;

            // Hifadhi transaction_id inayolingana na ClickPesa Reference
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'user_id'        => $order->user_id,
                    'method'         => $order->payment_method ?? 'mobile_money',
                    'amount'         => $order->total,
                    'transaction_id' => $cleanOrderRef,
                    'status'         => 'pending',
                ]
            );

            if (app()->environment('local')) {
                return [
                    'status'  => 'success',
                    'message' => 'TEST: hakuna pesa iliyoombwa.',
                    'data'    => [],
                ];
            }

            // Tuma ombi ClickPesa
            $response = $this->clickPesa->mobileCheckout(
                phone: $cleanPhone,
                amount: (float) $order->total,
                referenceId: $cleanOrderRef
            );

            if (isset($response['success']) && $response['success'] === true) {
                return [
                    'status'  => 'success',
                    'message' => 'Ombi la malipo limetumwa kwenye simu yako. Weka PIN kukamilisha.',
                    'data'    => $response['data'] ?? []
                ];
            }

            return [
                'status'  => 'error',
                'message' => $response['message'] ?? 'Imeshindikana kuanzisha malipo ya ClickPesa.'
            ];

        } catch (\Exception $e) {
            Log::error('ClickPesa Initiate Exception: ' . $e->getMessage());

            return [
                'status'  => 'error',
                'message' => 'Hitilafu kwenye mawasiliano ya ClickPesa: ' . $e->getMessage()
            ];
        }
    }

public function handleClickPesaCallback(Request $request): array
{
    $payload = $request->all();
    Log::info('ClickPesa Callback Received Raw:', $payload);
    if (!$this->clickPesa->verifyChecksum($payload)) {
    Log::warning('ClickPesa Callback: checksum si sahihi', ['ip' => $request->ip()]);
    return ['status' => 'failed', 'message' => 'Checksum si sahihi'];
    }

    $data = $payload['data'] ?? $payload;

    $orderReference = $data['orderReference'] ?? $data['order_reference'] ?? $data['orderId'] ?? null;

    if (!$orderReference) {
        Log::error('ClickPesa Callback Error: Order Reference haijapatikana kwenye payload');
        return ['status' => 'failed', 'message' => 'Order Reference haijapatikana'];
    }

    $orderReference = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $orderReference));

    // 1. Tafuta order (Payment kwanza, kisha order_number bila dashi)
    $payment = Payment::where('transaction_id', $orderReference)->first();
    $order   = $payment?->order;

    if (!$order) {
        $baseRef = preg_replace('/^(ORD[A-Z0-9]{8})R\d+$/', '$1', $orderReference);
        $order = Order::whereRaw("REPLACE(order_number, '-', '') = ?", [$baseRef])->first();

    }

    if (!$order) {
        Log::error("ClickPesa Callback Error: Order haijapatikana kwa Reference: {$orderReference}");
        return ['status' => 'failed', 'message' => 'Order haijapatikana'];
    }

    // 2. Kama tayari imelipwa, ni webhook iliyorudiwa. Jibu success bila kufanya chochote.
    if ($order->payment_status === 'paid') {
        return ['status' => 'success', 'order_id' => $order->id];
    }

    // 3. Hakiki hali halisi moja kwa moja ClickPesa (usiamini payload)
    $verified = $this->clickPesa->queryPaymentStatus($orderReference);
    $record   = isset($verified[0]) ? $verified[0] : ($verified['data'] ?? $verified);
    $status   = strtolower((string) ($record['status'] ?? ''));

    Log::info("ClickPesa verified status for {$orderReference}: {$status}", (array) $record);

    if ($status === '') {
        Log::warning("ClickPesa: imeshindikana kuhakiki status ya {$orderReference}");
        return ['status' => 'failed', 'order_id' => $order->id, 'message' => 'Imeshindikana kuhakiki malipo'];
    }

    // 4. SUCCESS
    if (in_array($status, ['success', 'successful', 'completed', 'paid', 'settled'])) {

        // Kagua kiasi kama ClickPesa wamekirudisha
        $collected = $record['collectedAmount'] ?? null;
        if ($collected !== null && (float) $collected + 1 < (float) $order->total) {
            Log::error("ClickPesa amount mismatch Order #{$order->id}: lipwa {$collected}, inatakiwa {$order->total}");
            return ['status' => 'failed', 'order_id' => $order->id, 'message' => 'Kiasi hakilingani'];
        }

        $justPaid = DB::transaction(function () use ($order, $record) {
            $locked = Order::lockForUpdate()->find($order->id);

            if ($locked->payment_status === 'paid') {
                return false; // webhook nyingine imeshashughulikia
            }

            $wasFailed = $locked->payment_status === 'failed';

            $paymentToUpdate = Payment::where('order_id', $locked->id)->first();
            if ($paymentToUpdate) {
                $paymentToUpdate->update([
                    'status'         => 'success',
                    'paid_at'        => now(),
                    'transaction_id' => $record['paymentReference'] ?? $record['id'] ?? $paymentToUpdate->transaction_id,
                ]);
            }

            $locked->update([
                'payment_status' => 'paid',
                'order_status'   => 'processing',
            ]);

            // Stock ilishapunguzwa wakati wa kuweka oda.
            // Ilirudishwa ikiwa malipo ya awali yalifeli, kwa hiyo ipunguze tena.
            if ($wasFailed) {
                $locked->loadMissing('items.product');
                foreach ($locked->items as $item) {
                    $item->product?->decrement('stock', $item->quantity);
                }
            }

            $this->generateCommission($locked);

            return true;
        });

        if ($justPaid) {
            $this->sendPaidSms($order->fresh());
            Log::info("SUCCESS: Order #{$order->id} ({$order->order_number}) imelipwa.");
        }

        return ['status' => 'success', 'order_id' => $order->id];
    }

    // 5. FAILED / CANCELLED
    if (in_array($status, ['failed', 'cancelled', 'canceled', 'rejected', 'expired'])) {
        $base    = strtoupper(str_replace('-', '', $order->order_number));
        $current = (string) Payment::where('order_id', $order->id)->value('transaction_id');

        // Webhook ya jaribio la zamani isifute jaribio jipya
        if (str_starts_with($current, $base) && $current !== $orderReference) {
            return ['status' => 'pending', 'order_id' => $order->id];
        }

        $attempt  = $orderReference === $base ? 0 : (int) substr($orderReference, strlen($base) + 1);
        $wrongPin = preg_match('/\bpin\b/i', (string) ($record['message'] ?? ''));

        if ($wrongPin && $attempt < 2) {
            if (!\Illuminate\Support\Facades\Cache::add("ussd-retry:{$orderReference}", 1, 3600)) {
                return ['status' => 'pending', 'order_id' => $order->id];
            }

            $retry = $this->initiateClickPesa($order, $order->phone, $base . 'R' . ($attempt + 1));

            if ($retry['status'] === 'success') {
                return ['status' => 'pending', 'order_id' => $order->id];
            }
        }
        DB::transaction(function () use ($order) {
            $locked = Order::lockForUpdate()->find($order->id);

            // Usibadilishe oda iliyolipwa au iliyokwisha kuwa failed
            if (in_array($locked->payment_status, ['paid', 'failed'])) {
                return;
            }

            Payment::where('order_id', $locked->id)->update(['status' => 'failed']);
            $locked->update(['payment_status' => 'failed']);

            // Rudisha stock (ilipunguzwa wakati wa kuweka oda)
            $locked->loadMissing('items.product');
            foreach ($locked->items as $item) {
                $item->product?->increment('stock', $item->quantity);
            }
        });

        return ['status' => 'failed', 'order_id' => $order->id];
    }

    // 6. Bado inasubiri (PROCESSING / PENDING): usibadilishe chochote
    return ['status' => 'pending', 'order_id' => $order->id, 'message' => 'Malipo bado yanasubiriwa'];
}

    public function createPayment(Order $order)
    {
        return Payment::create([
            'order_id'       => $order->id,
            'user_id'        => $order->user_id,
            'method'         => $order->payment_method ?? 'mobile_money',
            'amount'         => $order->total,
            'transaction_id' => $order->order_number,
            'status'         => 'pending',
        ]);
    }

    public function generateCommission(Order $order)
    {
        if (!$order->affiliate_id) {
            return;
        }

        if ($order->commissions()->exists()) {
            return;
        }
        $rate  = (float) (\App\Models\Setting::where('key', 'commission_rate')->value('value') ?? 10);
        $share = (float) (\App\Models\Setting::where('key', 'affiliate_share_rate')->value('value') ?? 50);


      $order->loadMissing('items');

        $amount = round($order->items->sum(fn ($item) => $item->vendor_price === null
            ? $item->price * $item->quantity * $rate / 100                            // bidhaa ya admin
            : ($item->price - $item->vendor_price) * $item->quantity * $share / 100   // bidhaa ya vendor
        ), 2);

        $commissionRate = $order->subtotal > 0 ? round($amount / $order->subtotal * 100, 2) : 0;

        Commission::create([
            'affiliate_id' => $order->affiliate_id,
            'order_id'     => $order->id,
            'customer_id'  => $order->user_id ?? null,
            'amount'       => $amount,
            'percentage'   => $commissionRate,
            'status'       => 'pending',
        ]);

        $affiliate = $order->affiliate;
        if ($affiliate) {
            $affiliate->increment('commission_balance', $amount);
            $affiliate->increment('total_earned', $amount);
        }

        $order->update(['commission_amount' => $amount]);
    }

    private function clearUserOrGuestCart(Order $order): void
    {
        if ($order->user_id) {
            $cart = Cart::where('user_id', $order->user_id)->first();
            if ($cart) {
                $cart->items()->delete();
            }
        }
    }
}