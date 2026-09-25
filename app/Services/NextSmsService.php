<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NextSmsService
{
    public function sendSms($toPhone, $message)
    {
        $url = env('NEXTSMS_URL');
        $token = env('NEXTSMS_TOKEN');
        $senderId = env('NEXTSMS_SENDER_ID', 'ShitaBrand');

        // Andika log kuonyesha tunajaribu kutuma SMS
        Log::info("NextSMS: Jaribio la kutuma kwenda namba {$toPhone}", [
            'url' => $url,
            'sender' => $senderId,
            'message' => $message
        ]);

        try {
            $response = Http::withToken($token)
                ->post($url, [
                    'from' => $senderId,
                    'to' => $toPhone,
                    'text' => $message,
                ]);

            // Andika log ya majibu kutoka NextSMS (hata kama ni mafanikio au kosa la kiufundi)
            Log::info("NextSMS Response Status: " . $response->status(), [
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error("NextSMS Error Response: " . $response->body());
            return false;

        } catch (\Exception $e) {
            // Andika log kama kosa limetokea wakati wa kuunganisha (Connection Error, n.k)
            Log::error("NextSMS Exception Error: " . $e->getMessage());
            return false;
        }
    }
}