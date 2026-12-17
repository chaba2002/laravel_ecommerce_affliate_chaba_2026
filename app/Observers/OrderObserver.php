<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\NextSmsService;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    public function updated(Order $order): void
    {
        // Tuma SMS tu kama order_status imebadilika kweli
        if (!$order->wasChanged('order_status')) {
            return;
        }

        $message = $this->messageFor($order);
        if (!$message || !$order->phone) {
            return;
        }

        try {
            app(NextSmsService::class)->sendSms($order->phone, $message);
        } catch (\Throwable $e) {
            Log::error("Status SMS Failed Order #{$order->id}: " . $e->getMessage());
        }
    }

    private function customerName(Order $order): string
    {
        $order->loadMissing('user');

        $name = $order->user->name ?? $order->guest_name ?? null;

        if (!$name) {
            $name = trim(str_replace('Customer:', '', (string) $order->notes));
        }

        return $name ?: 'Mteja';
    }

    private function messageFor(Order $order): ?string
    {
        $name     = $this->customerName($order);
        $no       = $order->order_number;
        $isPickup = str_contains((string) $order->shipping_address, 'Self Pickup');

        return match ($order->order_status) {
            'confirmed' => "Habari {$name}, oda yako {$no} imethibitishwa. Tunaiandaa sasa.",

            'shipped' => $isPickup
                ? "Habari {$name}, oda yako {$no} iko tayari kuchukuliwa. Asante!"
                : "Habari {$name}, oda yako {$no} imetoka na iko njiani kuja kwako. Msafirishaji atawasiliana nawe.",

            'delivered' => "Habari {$name}, oda yako {$no} imefika. Asante kwa kununua RodePoultry!",

            'cancelled' => "Habari {$name}, oda yako {$no} imeghairiwa. Kwa maelezo zaidi tafadhali wasiliana nasi.",

            default => null, // 'pending' na 'processing' hazitumi SMS
        };
    }
}