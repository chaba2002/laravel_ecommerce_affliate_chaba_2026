<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Setting;
use App\Models\ShippingRate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Ramani ya kubadilisha thamani zozote za mtandao kuwa jina rasmi la ClickPesa
     */
    private function mapProvider($provider): string
    {
        $input = strtolower(trim((string) $provider));

        return match (true) {
            str_contains($input, 'voda') || str_contains($input, 'mpesa') || str_contains($input, 'm-pesa') => 'Mpesa',
            str_contains($input, 'tigo') || str_contains($input, 'yas') || str_contains($input, 'mix') => 'Tigo',
            str_contains($input, 'airtel') => 'Airtel',
            str_contains($input, 'halo') => 'Halopesa',
            default => 'Mpesa',
        };
    }


    private function computeShippingRate(?string $region): float
    {
        $userRegion = trim((string) $region);
        if ($userRegion === '') {
            return 0.0;
        }

        $originRegion = Setting::where('key', 'default_origin_region')->value('value') ?? 'Dar es Salaam';

        $rate = ShippingRate::whereRaw('LOWER(TRIM(from_region)) = ?', [strtolower(trim($originRegion))])
            ->whereRaw('LOWER(TRIM(to_region)) = ?', [strtolower($userRegion)])
            ->first();

        if (!$rate) {
            $rate = ShippingRate::whereRaw('LOWER(TRIM(to_region)) = ?', [strtolower($userRegion)])->first();
        }

        return $rate ? (float) $rate->cost : 0.0;
    }

    private function normalizeTanzanianPhone(string $rawPhone): ?string
    {
        $digits = preg_replace('/[^0-9]/', '', $rawPhone);
        if (!$digits) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '255' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '255')) {
            $digits = '255' . $digits;
        }

        return strlen($digits) >= 12 ? $digits : null;
    }

    private function resolveAffiliateId(): ?int
    {
        $affiliateId = $this->getAffiliateIdFromSession();
        if (!$affiliateId) {
            return null;
        }

        $affiliateId = (int) $affiliateId;
        if (auth()->check() && $affiliateId === (int) auth()->id()) {
            return null;
        }

        return $affiliateId;
    }

    private function attachReferralToLoggedInCustomer(int $affiliateId): void
    {
        $user = auth()->user();
        if (!$user || (int) $user->id === $affiliateId || $user->referred_by) {
            return;
        }

        $user->forceFill(['referred_by' => $affiliateId])->save();
    }

    public function success($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        $this->authorizeOrder($order);

        $isOwner      = auth()->check() && (int) $order->user_id === (int) auth()->id();
        $isGuestOrder = in_array($order->id, session('guest_orders', []), true);

        abort_unless($isOwner || $isGuestOrder, 403);

        return view('checkout.success', compact('order'));
    }

    public function myOrders()
    {
        $orders = auth()->user()->orders()
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('customer.orders', compact('orders'));
    }

    private function getCart()
    {
        if (auth()->check()) {
            return auth()->user()->cart()->with('items.product')->firstOrCreate([]);
        }

        if (!session()->has('guest_cart_token')) {
            session()->put('guest_cart_token', Str::random(40));
            session()->save();
        }

        $guestToken = session()->get('guest_cart_token');

        return Cart::with('items.product')->firstOrCreate(['session_id' => $guestToken]);
    }
}
