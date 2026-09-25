<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Cart;
use App\Models\Commission;
use App\Services\ClickPesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected ClickPesaService $clickPesa;

    public function __construct(ClickPesaService $clickPesa)
    {
        $this->clickPesa = $clickPesa;
    }

public function initiateClickPesa(Order $order, string $phone): array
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

        $data = $payload['data'] ?? $payload;

        $orderReference = $data['orderReference'] ?? $data['order_reference'] ?? $data['orderId'] ?? null;
        $status         = strtolower((string)($data['status'] ?? ''));

        if (!$orderReference) {
            Log::error('ClickPesa Callback Error: Order Reference haijapatikana kwenye payload');
            return ['status' => 'failed', 'message' => 'Order Reference haijapatikana'];
        }

        Log::info("Processing Callback for Ref: {$orderReference}, Status: {$status}");

        // 1. Tafuta kwanza kwenye Payments Table kwa transaction_id
        $payment = Payment::where('transaction_id', $orderReference)->first();
        
        $order = null;
        if ($payment) {
            $order = $payment->order;
        } 
        
        // 2. Kama haijapatikana, tafuta kwenye Orders Table kwa njia mbalimbali za dashi na herufi
        if (!$order) {
            // Chukua code ya mwisho (mfano kutoka ORD40ISVHW7 tunapata 40ISVHW7)
            $codeOnly = preg_replace('/^ORD/i', '', $orderReference); 

            $order = Order::where('order_number', $orderReference)                   // Mfano: ORD40ISVHW7
                ->orWhere('order_number', 'ORD-' . $codeOnly)                        // Mfano: ORD-40ISVHW7
                ->orWhere('order_number', $codeOnly)                                 // Mfano: 40ISVHW7
                ->orWhere('id', $codeOnly)                                           // Mfano: ID 43
                ->orWhereRaw("REPLACE(order_number, '-', '') = ?", [$orderReference])// Ondoa dashi kwenye DB na ulinganishe
                ->first();
        }

        if (!$order) {
            Log::error("ClickPesa Callback Error: Order haijapatikana DB kwa Reference: {$orderReference}");
            return ['status' => 'failed', 'message' => 'Order haijapatikana'];
        }

        // Hakiki Kama Malipo Yamefanikiwa (ClickPesa wanatuma "SUCCESS")
        if (in_array($status, ['success', 'successful', 'completed', 'paid', 'settled'])) {
            
            if ($order->payment_status !== 'paid') {
                DB::transaction(function () use ($order, $payment, $data) {
                    
                    // Update Payment Record
                    $paymentToUpdate = $payment ?? Payment::where('order_id', $order->id)->first();
                    if ($paymentToUpdate) {
                        $paymentToUpdate->update([
                            'status'         => 'success',
                            'paid_at'        => now(),
                            'transaction_id' => $data['paymentReference'] ?? $data['id'] ?? $paymentToUpdate->transaction_id,
                        ]);
                    }

                    // Update Order Status kwenye Dashboard
                    $order->update([
                        'payment_status' => 'paid',
                        'order_status'   => 'processing',
                    ]);

                    // Punguza stock
                    $order->loadMissing('items.product');
                    foreach ($order->items as $item) {
                        if ($item->product) {
                            $item->product->decrement('stock', $item->quantity);
                        }
                    }

                    $this->clearUserOrGuestCart($order);
                    $this->generateCommission($order);
                });

                Log::info("SUCCESS: Order #{$order->id} ({$order->order_number}) status updated to PAID on Admin Dashboard!");
            }

            return ['status' => 'success', 'order_id' => $order->id];
        }

        // Ikiwa Malipo Yamefeli / Cancelled
        Payment::where('order_id', $order->id)->update(['status' => 'failed']);
        $order->update(['payment_status' => 'failed']);

        return ['status' => 'failed', 'order_id' => $order->id];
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

    public function verifyPayment(Request $request)
    {
        $orderId = $request->input('order_id');
        $order = Order::findOrFail($orderId);

        $payment = Payment::where('order_id', $order->id)->firstOrFail();

        if ($order->payment_status !== 'paid') {
            DB::transaction(function () use ($order, $payment) {
                $payment->update([
                    'status'  => 'success',
                    'paid_at' => now(),
                ]);

                $order->update([
                    'payment_status' => 'paid',
                    'order_status'   => 'processing',
                ]);

                $order->loadMissing('items.product');
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->decrement('stock', $item->quantity);
                    }
                }

                $this->clearUserOrGuestCart($order);

                $this->generateCommission($order);
            });
        }

        return [
            'status'   => 'success',
            'order_id' => $order->id,
        ];
    }

    public function generateCommission(Order $order)
    {
        if (!$order->affiliate_id) {
            return;
        }

        if ($order->commissions()->exists()) {
            return;
        }

        $commissionRate = 10;
        $amount = ($order->total * $commissionRate) / 100;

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