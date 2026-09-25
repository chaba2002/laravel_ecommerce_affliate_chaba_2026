<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use App\Models\Setting;
use App\Models\User;
use App\Models\ShippingRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Ramani ya kubadilisha thamani zozote za mtandao kuwa jina rasmi la ClickPesa
     */
    private function mapProvider($provider)
    {
        $input = strtolower(trim((string)$provider));

        return match(true) {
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

        $request->merge([
            'payment_method' => $provider,
            'provider'       => $provider,
            'needs_shipping' => filter_var($request->input('needs_shipping', true), FILTER_VALIDATE_BOOLEAN),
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

        // 3. Kukagua stock
        foreach ($cart->items as $item) {
            $product = $item->product;

            if (!$product || !$product->is_active) {
                return redirect()->route('cart.index')->with('error', "Bidhaa '{$product->name}' haipatikani kwa sasa.");
            }

            if ($product->stock < $item->quantity) {
                return redirect()->route('cart.index')->with(
                    'error', 
                    "Stock haitoshi kwa bidhaa '{$product->name}'. Zimebaki vipande {$product->stock} tu."
                );
            }
        }

        $subtotal = $cart->items->sum(fn($item) => $item->quantity * $item->price);

        // --- REKEBISHO LA USAFIRISHAJI (SHIPPING RATE) ---
        $needsShipping = $request->boolean('needs_shipping');
        $deliveryFee = 0;

        if ($needsShipping && $request->filled('region')) {
            $originRegion = Setting::where('key', 'default_origin_region')->value('value') ?? 'Dar es Salaam';
            $userRegion = trim($request->region);
            
            // Tafuta bei ya usafiri kwa usahihi (bila kujali herufi kubwa au ndogo)
            $rate = ShippingRate::whereRaw('LOWER(TRIM(from_region)) = ?', [strtolower(trim($originRegion))])
                                ->whereRaw('LOWER(TRIM(to_region)) = ?', [strtolower($userRegion)])
                                ->first();

            // Kama haijapatikana kwa kulinganisha from_region, jaribu kutafta to_region pekee
            if (!$rate) {
                $rate = ShippingRate::whereRaw('LOWER(TRIM(to_region)) = ?', [strtolower($userRegion)])->first();
            }

            if ($rate) {
                $deliveryFee = (float) $rate->cost;
            }
        }

        $totalAmount = $subtotal + $deliveryFee;
        $affiliateId = $this->getAffiliateIdFromSession();

        if (auth()->check() && $affiliateId) {
            $this->attachReferralToLoggedInCustomer($affiliateId);
        }

        $customerName = auth()->check() ? auth()->user()->name : $request->name;

        return DB::transaction(function () use ($request, $cart, $subtotal, $deliveryFee, $totalAmount, $affiliateId, $customerName, $provider, $needsShipping) {
            
            // Format namba ya simu
            $phoneNumber = preg_replace('/[^0-9]/', '', $request->phone);
            if (str_starts_with($phoneNumber, '0')) {
                $phoneNumber = '255' . substr($phoneNumber, 1);
            } elseif (!str_starts_with($phoneNumber, '255')) {
                $phoneNumber = '255' . $phoneNumber;
            }

            // Anwani kamili
            $fullAddress = "{$request->region}, {$request->district}, {$request->ward}";
            if ($request->filled('street')) {
                $fullAddress .= ", Mtaa: {$request->street}";
            }

            // Kutengeneza Order
            $order = Order::create([
                'order_number'     => 'ORD-' . Str::upper(Str::random(8)),
                'user_id'          => auth()->id(),
                'guest_name'       => auth()->check() ? null : $request->name,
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
                $product = $item->product;

                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->price,
                    'total'      => $item->quantity * $item->price,
                    'age'        => $product->age ?? null,         // Umri wa vifaranga
                    'hatch_date' => $product->hatch_date ?? null, // Siku ya kuanguliwa
                    'weight'     => $product->weight ?? null,     // Uzito
                ]);

                // Kupunguza stock
                $product->decrement('stock', $item->quantity);
            }

            // Futa Cart
            $cart->items()->delete();

            return redirect()->route('payment.initiate', $order->id)
                             ->with('success', 'Order imetengenezwa kikamilifu!');
        });
    }

    private function getAffiliateIdFromSession()
    {
        if (session('referral_affiliate_id')) {
            return session('referral_affiliate_id');
        }

        return session('referral')
            ? User::where('referral_code', session('referral'))->value('id')
            : null;
    }

    private function attachReferralToLoggedInCustomer(?int $affiliateId): void
    {
        if (! auth()->check() || ! $affiliateId || auth()->id() === $affiliateId || auth()->user()->referred_by) {
            return;
        }

        auth()->user()->forceFill(['referred_by' => $affiliateId])->save();
    }

    public function success($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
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