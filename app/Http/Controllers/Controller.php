<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function authorizeOrder(\App\Models\Order $order): void
{
    $owns = $order->user_id
        ? $order->user_id === auth()->id()
        : in_array($order->id, session('guest_orders', []));

    abort_unless($owns, 403);
}

protected function normalizePhone(string $phone): ?string
{
    $digits = preg_replace('/\D/', '', $phone);

    return preg_match('/^(?:255)?0?([67]\d{8})$/', $digits, $m)
        ? '255' . $m[1]
        : null;
}

protected function getAffiliateIdFromSession()
{
    if (session('referral_affiliate_id')) {
        return session('referral_affiliate_id');
    }

    return session('referral')
        ? \App\Models\User::where('referral_code', session('referral'))->value('id')
        : null;
}
}
