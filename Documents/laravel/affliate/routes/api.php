<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Api\PublicProductController;

/*
|--------------------------------------------------------------------------
| ClickPesa Routes & Testing
|--------------------------------------------------------------------------
*/

Route::get('/clickpesa/test-token', function () {
    // Futa cache iliyohifadhiwa ya ClickPesa Token
    Cache::forget('clickpesa_bearer_token');

    $url      = env('CLICKPESA_URL', 'https://api.clickpesa.com') . '/third-party/generate-token';
    $apiKey   = env('CLICKPESA_API_KEY');
    $checksum = env('CLICKPESA_CHECKSUM_KEY');

    $response = Http::withHeaders([
        'api-key'      => $apiKey,
        'checksum-key' => $checksum,
        'Accept'       => 'application/json',
    ])->post($url);

    if ($response->successful()) {
        $data = $response->json();
        
        // Hifadhi Token kwenye Cache (ClickPesa token inakaa active kwa muda mrefu/saa 1+)
        if (isset($data['token'])) {
            Cache::put('clickpesa_bearer_token', $data['token'], now()->addMinutes(50));
        }

        return response()->json([
            'status'  => 'SUCCESS',
            'message' => 'Token ya ClickPesa imetengenezwa kikamilifu!',
            'data'    => $data
        ], 200);
    }

    return response()->json([
        'status'  => 'FAILED',
        'code'    => $response->status(),
        'message' => $response->body()
    ], $response->status() ?: 400);
});

// Route ya Checkout/Push Payment kupitia PaymentController
Route::post('/clickpesa/checkout/{order}', [PaymentController::class, 'processClickPesa'])->name('clickpesa.checkout');



Route::middleware(['portfolio.token', 'throttle:60,1'])
    ->prefix('public')
    ->group(function () {
        Route::get('/products', [PublicProductController::class, 'index']);
    });