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

    public function store(Request $request)
    {
        // 1. Chukua mtandao kutoka kwenye request
        $rawProvider = $request->input('provider')
            ?? $request->input('payment_method')
            ?? $request->input('payment_provider');

        $provider = $this->mapProvider($rawProvider);

        $needsShipping = $request->has('needs_shipping')
            ? filter_var($request->input('needs_shipping'), FILTER_VALIDATE_BOOLEAN)
            : true;

        $request->merge([
            'payment_method' => $provider,
            'provider'       => $provider,
            'needs_shipping' => $needsShipping,
        ]);

        // 2. Validation
        $request->validate([
            'name'           => auth()->check() ? 'nullable|string|max:255' : 'required|string|max:255',
            'email'          => 'nullable|email',
            'phone'          => 'required|string',
            'region'         => 'required|string|max:255',
            'district'       => 'required|string|max:255',
            'ward'           => 'required|string|max:255',
            'street'         => 'nullable|string|max:255',
            'delivery_notes' => 'nullable|string',
            'payment_method' => 'required|in:Mpesa,Tigo,Airtel,Halopesa,cash',
            'needs_shipping' => 'boolean',
        ]);

        $cart = $this->getCart();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Cart yako ni tupu');
        }

        $cart->load('items.product');

        $phoneNumber = $this->normalizeTanzanianPhone($request->phone);
        if (!$phoneNumber) {
            return back()->withInput()->with('error', 'Namba ya simu si sahihi. Mfano: 0712345678');
        }

        $subtotal = $cart->items->sum(fn ($item) => $item->quantity * $item->price);

        // --- REKEBISHO LA USAFIRISHAJI (SHIPPING RATE) ---
        $deliveryFee = $needsShipping ? $this->computeShippingRate($request->region) : 0.0;
        $totalAmount = $subtotal + $deliveryFee;

        $affiliateId = $this->resolveAffiliateId();
        $userId      = auth()->id();

        try {
            $order = DB::transaction(function () use (
                $request,
                $cart,
                $subtotal,
                $deliveryFee,
                $totalAmount,
                $affiliateId,
                $provider,
                $needsShipping,
                $phoneNumber,
                $userId
            ) {
                $lockedProducts = [];

                foreach ($cart->items as $item) {
                    $product = $item->product()->lockForUpdate()->first();
                    $name    = $product?->name ?? 'Bidhaa';

                    if (!$product || !$product->is_active) {
                        throw new \RuntimeException("Bidhaa '{$name}' haipatikani kwa sasa.");
                    }

                    if ($product->stock < $item->quantity) {
                        throw new \RuntimeException(
                            "Stock haitoshi kwa bidhaa '{$name}'. Zimebaki vipande {$product->stock} tu."
                        );
                    }

                    $lockedProducts[$item->id] = $product;
                }

                if ($userId && $affiliateId) {
                    $this->attachReferralToLoggedInCustomer($affiliateId);
                }

                $customerName = auth()->check() ? auth()->user()->name : $request->name;

                // Anwani kamili
                $fullAddress = "{$request->region}, {$request->district}, {$request->ward}";
                if ($request->filled('street')) {
                    $fullAddress .= ', Mtaa: ' . trim((string) $request->street);
                }

                // Kutengeneza Order
                $order = Order::create([
                    'order_number'     => 'ORD-' . Str::upper(Str::random(8)),
                    'user_id'          => $userId,
                    'guest_name'       => $userId ? null : $request->name,
                    'affiliate_id'     => $affiliateId,
                    'subtotal'         => $subtotal,
                    'delivery_fee'     => $deliveryFee,
                    'total'            => $totalAmount,
                    'needs_shipping'   => $needsShipping,
                    'shipping_address' => $fullAddress,
                    'region'           => $request->region,
                    'district'         => $request->district,
                    'ward'             => $request->ward,
                    'street'           => $request->street,
                    'address_notes'    => $request->delivery_notes,
                    'payment_method'   => $provider,
                    'phone'            => $phoneNumber,
                    'payment_status'   => 'pending',
                    'order_status'     => 'pending',
                    'notes'            => 'Customer: ' . $customerName,
                ]);

                // Save Order Items pamoja na taarifa za vifaranga (Umri, Tarehe ya Kuanguliwa, Uzito)
                foreach ($cart->items as $item) {
                    $product = $lockedProducts[$item->id];

                    $order->items()->create([
                        'product_id' => $item->product_id,
                        'quantity'   => $item->quantity,
                        'price'      => $item->price,
                        'total'      => $item->quantity * $item->price,
                        'age'        => $product->age ?? null,
                        'hatch_date' => $product->hatch_date ?? null,
                        'weight'     => $product->weight ?? null,
                    ]);

                    $product->decrement('stock', $item->quantity);
                }

                // Futa Cart
                $cart->items()->delete();

                return $order;
            }, 5);

            session()->push('guest_orders', $order->id);

            return redirect()
                ->route('payment.initiate', $order->id)
                ->with('success', 'Order imetengenezwa kikamilifu!');
        } catch (\Throwable $e) {
            Log::error('Order Store Error: ' . $e->getMessage());

            return back()->withInput()->with('error', $e->getMessage());
        }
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

    private function getAffiliateIdFromSession(): ?int
    {
        if (session('referral_affiliate_id')) {
            return (int) session('referral_affiliate_id');
        }

        $code = session('referral');
        if (!$code) {
            return null;
        }

        $id = User::where('referral_code', $code)->value('id');

        return $id ? (int) $id : null;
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
