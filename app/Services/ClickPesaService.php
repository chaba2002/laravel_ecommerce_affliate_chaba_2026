<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Exception;
use Throwable;

class ClickPesaService
{
    protected string $baseUrl;
    protected string $clientId;
    protected string $apiKey;
    protected string $checksumKey;

    public function __construct()
    {
        $rawUrl = config('services.clickpesa.base_url', env('CLICKPESA_BASE_URL', 'https://api.clickpesa.com'));
        $this->baseUrl  = rtrim(preg_replace('/\/third-parties.*$/i', '', $rawUrl), '/');
        
        $this->clientId = (string) config('services.clickpesa.client_id', env('CLICKPESA_CLIENT_ID'));
        $this->apiKey   = (string) config('services.clickpesa.api_key', env('CLICKPESA_API_KEY'));
        $this->checksumKey = (string) config('services.clickpesa.checksum_key', env('CLICKPESA_CHECKSUM_KEY'));
    }

    private function canonicalize($data)
    {
        if ($data === null || !is_array($data)) {
            return $data;
        }
        if (array_values($data) === $data) {
            return array_map([$this, 'canonicalize'], $data);
        }
        ksort($data);
        $result = [];
        foreach ($data as $key => $value) {
            $result[$key] = $this->canonicalize($value);
        }
        return $result;
    }

    private function createChecksum(array $payload): string
    {
        if ($this->checksumKey === '') {
            throw new Exception('CLICKPESA_CHECKSUM_KEY haijawekwa kwenye .env');
        }

        unset($payload['checksum'], $payload['checksumMethod']);

        $canonical  = $this->canonicalize($payload);
        $jsonString = json_encode($canonical, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return hash_hmac('sha256', $jsonString, $this->checksumKey);
    }

    /**
     * Hakiki checksum ya webhook inayotoka ClickPesa.
     */
    public function verifyChecksum(array $payload): bool
    {
        $received = $payload['checksum'] ?? null;
        if (!$received || $this->checksumKey === '') {
            return false;
        }

        // Jaribu payload nzima (bila checksum), kisha 'data' pekee
        $candidates = [$payload];
        if (isset($payload['data']) && is_array($payload['data'])) {
            $candidates[] = $payload['data'];
        }

        foreach ($candidates as $candidate) {
            if (hash_equals($this->createChecksum($candidate), (string) $received)) {
                return true;
            }
        }

        return false;
    }
    public function getAccessToken(): string
    {
        return Cache::remember('clickpesa_token', 3500, function () {
            $endpoint = "{$this->baseUrl}/third-parties/generate-token";

            $response = Http::withHeaders([
                'client-id' => $this->clientId,
                'api-key'   => $this->apiKey,
                'Accept'    => 'application/json',
            ])
            ->connectTimeout(10)
            ->timeout(20)
            ->post($endpoint);

            $json = $response->json();

            Log::info('ClickPesa Token Response', [
                'status' => $response->status(),
                'json'   => $json
            ]);

            $rawToken = $json['token'] ?? $json['activeToken'] ?? null;

            if ($response->successful() && $rawToken) {
                return preg_replace('/^Bearer\s+/i', '', trim($rawToken));
            }

            Cache::forget('clickpesa_token');
            throw new Exception('Imeshindikana kupata Token ya ClickPesa');
        });
    }

    public function mobileCheckout(string $phone, float $amount, string $referenceId): array
    {
        try {
            $token = $this->getAccessToken();

            $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
            if (str_starts_with($cleanPhone, '0')) {
                $cleanPhone = '255' . substr($cleanPhone, 1);
            } elseif (!str_starts_with($cleanPhone, '255')) {
                $cleanPhone = '255' . $cleanPhone;
            }

            $cleanRef = preg_replace('/[^A-Za-z0-9]/', '', $referenceId);
            $orderReference = strtoupper(substr($cleanRef, 0, 20));

            // Hakikisha amount imekuwa formatted vyema
            $formattedAmount = number_format($amount, 2, '.', '');

            $payload = [
                'amount'         => $formattedAmount,
                'currency'       => 'TZS',
                'orderReference' => $orderReference,
                'phoneNumber'    => $cleanPhone,
            ];

            $payload['checksum'] = $this->createChecksum($payload);

            $endpoint = "{$this->baseUrl}/third-parties/payments/initiate-ussd-push-request";

            Log::info('Sending ClickPesa Payment Request', [
                'endpoint' => $endpoint,
                'payload'  => $payload,
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ])
            ->connectTimeout(10)
            ->timeout(20)
            ->post($endpoint, $payload);

            $json = $response->json();

            Log::info('ClickPesa Payment Response', [
                'status' => $response->status(),
                'json'   => $json,
            ]);

            if ($response->successful()) {
                return [
                    'success'         => true,
                    'transaction_id'  => $orderReference,
                    'order_reference' => $orderReference,
                    'message'         => 'Ombi limetumwa! Angalia simu yako uweke PIN.',
                    'data'            => $json,
                ];
            }

            $errMsg = $json['message'] ?? 'ClickPesa imekataa ombi la malipo.';
            if (is_array($errMsg)) {
                $errMsg = implode(', ', $errMsg);
            }

            return [
                'success' => false,
                'message' => $errMsg,
                'data'    => $json,
            ];

        } catch (Throwable $e) {
            Log::error('ClickPesa Service Exception', ['message' => $e->getMessage()]);

            return [
                'success' => false,
                'message' => 'Hitilafu ya muunganisho: ' . $e->getMessage(),
            ];
        }
    }

    public function processPayout($withdrawal): array
    {
        try {
            $token = $this->getAccessToken();

            $rawPhone = is_object($withdrawal) 
                ? ($withdrawal->account_number ?? $withdrawal->phone_number ?? $withdrawal->phone ?? '') 
                : ($withdrawal['account_number'] ?? $withdrawal['phone_number'] ?? $withdrawal['phone'] ?? '');

            $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);

            if (str_starts_with($cleanPhone, '0')) {
                $cleanPhone = '255' . substr($cleanPhone, 1);
            } elseif (!str_starts_with($cleanPhone, '255') && strlen($cleanPhone) === 9) {
                $cleanPhone = '255' . $cleanPhone;
            }

            if (strlen($cleanPhone) < 12) {
                return [
                    'success' => false,
                    'message' => "Namba ya simu siyo sahihi: {$cleanPhone}",
                ];
            }

            $rawAmount = is_object($withdrawal) ? $withdrawal->amount : ($withdrawal['amount'] ?? 0);
            $formattedAmount = number_format((float) $rawAmount, 2, '.', '');

            $orderReference = 'PAY' . strtoupper(substr(md5(uniqid()), 0, 10));

            $payload = [
                'amount'         => $formattedAmount,
                'currency'       => 'TZS',
                'phoneNumber'    => $cleanPhone,
                'orderReference' => $orderReference,
            ];

            $payload['checksum'] = $this->createChecksum($payload);

            $endpoint = "{$this->baseUrl}/third-parties/payouts/create-mobile-money-payout";

            Log::info('Sending ClickPesa Payout Request', [
                'endpoint' => $endpoint,
                'payload'  => $payload,
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ])
            ->connectTimeout(10)
            ->timeout(20)
            ->post($endpoint, $payload);

            $data = $response->json();

            Log::info('ClickPesa Payout Response', [
                'status' => $response->status(),
                'json'   => $data,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'message' => 'Payout imetumwa kikamilifu!',
                    'data'    => $data
                ];
            }

            $rawMsg = $data['message'] ?? ($data['error'] ?? 'ClickPesa Payout Imeshindikana');
            $errorMessage = is_array($rawMsg) ? implode(', ', $rawMsg) : (string) $rawMsg;

            return [
                'success' => false,
                'message' => $errorMessage,
                'data'    => $data
            ];

        } catch (Throwable $e) {
            Log::error('ClickPesa Payout Exception', ['message' => $e->getMessage()]);

            return [
                'success' => false,
                'message' => 'Hitilafu ya Payout: ' . $e->getMessage(),
            ];
        }
    }

    public function processPayment(array $data): array
    {
        $phone     = $data['phone'] ?? '';
        $amount    = (float) ($data['amount'] ?? 0);
        $reference = $data['reference'] ?? ($data['order_id'] ?? rand(1000, 9999));

        return $this->mobileCheckout($phone, $amount, $reference);
    }

    public function queryPaymentStatus(string $orderReference): array
    {
        try {
            $token = $this->getAccessToken();

            $endpoint = "{$this->baseUrl}/third-parties/payments/{$orderReference}";

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept'        => 'application/json',
            ])
            ->connectTimeout(10)
            ->timeout(20)
            ->get($endpoint);

            if ($response->successful()) {
                return $response->json() ?? [];
            }

            Log::warning('ClickPesa Query Payment Status Failed', [
                'orderReference' => $orderReference,
                'status'         => $response->status(),
                'body'           => $response->body(),
            ]);

            return [];

        } catch (Throwable $e) {
            Log::error('ClickPesa Query Payment Status Exception', [
                'orderReference' => $orderReference,
                'message'        => $e->getMessage(),
            ]);
            return [];
        }
    }

    public function payout($withdrawal): array
    {
        return $this->processPayout($withdrawal);
    }
}