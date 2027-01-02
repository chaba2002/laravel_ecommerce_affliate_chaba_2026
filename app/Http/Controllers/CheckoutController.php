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

class CheckoutController extends Controller
{
    private const SELF_PICKUP_TAG = ' [Self Pickup / Kuchukua Mwenyewe]';

    private function getTanzaniaLocations(): array
    {
        return [
            'Arusha' => ['Arusha Mjini', 'Arusha Vijijini', 'Karatu', 'Longido', 'Monduli', 'Ngorongoro', 'Meru'],
            'Dar es Salaam' => ['Ilala', 'Kinondoni', 'Temeke', 'Kigamboni', 'Ubungo'],
            'Dodoma' => ['Dodoma Mjini', 'Bahi', 'Chamwino', 'Chemba', 'Kondoa', 'Kongwa', 'Mpwapwa'],
            'Geita' => ['Geita', 'Bukombe', 'Chato', 'Mbogwe', 'Nyang\'hwale'],
            'Iringa' => ['Iringa Mjini', 'Iringa Vijijini', 'Kilolo', 'Mufindi'],
            'Kagera' => ['Bukoba Mjini', 'Bukoba Vijijini', 'Karagwe', 'Kyerwa', 'Missenyi', 'Muleba', 'Ngara'],
            'Katavi' => ['Mpanda Mjini', 'Mpanda Vijijini', 'Mlele'],
            'Kigoma' => ['Kigoma-Ujiji', 'Kigoma Vijijini', 'Kasulu Mjini', 'Kasulu Vijijini', 'Kibondo', 'Kakonko', 'Uvinza'],
            'Kilimanjaro' => ['Moshi Mjini', 'Moshi Vijijini', 'Hai', 'Siha', 'Rombo', 'Mwanga', 'Same'],
            'Lindi' => ['Lindi Mjini', 'Kilwa', 'Lindi Vijijini', 'Liwale', 'Nachingwea', 'Ruangwa'],
            'Manyara' => ['Babati Mjini', 'Babati Vijijini', 'Hanang', 'Kiteto', 'Mbulu', 'Simanjiro'],
            'Mara' => ['Musoma Mjini', 'Bunda', 'Butiama', 'Rorya', 'Serengeti', 'Tarime'],
            'Mbeya' => ['Mbeya Mjini', 'Mbeya Vijijini', 'Chunya', 'Kyela', 'Rungwe'],
            'Morogoro' => ['Morogoro Mjini', 'Gairo', 'Kilombero', 'Kilosa', 'Morogoro Vijijini', 'Mvomero', 'Ulanga', 'Malinyi'],
            'Mtwara' => ['Mtwara Mjini', 'Masasi', 'Nanyumbu', 'Newala', 'Tandahimba'],
            'Mwanza' => ['Ilemela', 'Nyamagana', 'Kwimba', 'Magu', 'Misungwi', 'Sengerema', 'Ukerewe'],
            'Njombe' => ['Njombe Mjini', 'Makambako', 'Ludewa', 'Makete', 'Wanging\'ombe'],
            'Pwani' => ['Kibaha Mjini', 'Bagamoyo', 'Kibiti', 'Kisarawe', 'Mafia', 'Mkuranga', 'Rufiji'],
            'Rukwa' => ['Sumbawanga Mjini', 'Kalambo', 'Nkasi'],
            'Ruvuma' => ['Songea Mjini', 'Mbinga', 'Namtumbo', 'Nyasa', 'Tunduru'],
            'Shinyanga' => ['Shinyanga Mjini', 'Kahama Mjini', 'Kishapu', 'Ushetu'],
            'Simiyu' => ['Bariadi', 'Busega', 'Itilima', 'Maswa', 'Meatu'],
            'Singida' => ['Singida Mjini', 'Ikungi', 'Iramba', 'Manyoni', 'Mkalama'],
            'Songwe' => ['Vwawa', 'Ileje', 'Mbozi', 'Momba'],
            'Tabora' => ['Tabora Mjini', 'Igunga', 'Kaliua', 'Nzega', 'Sikonge', 'Urambo'],
            'Tanga' => ['Tanga Mjini', 'Handeni', 'Kilindi', 'Korogwe', 'Lushoto', 'Mkinga', 'Muheza', 'Pangani'],
            'Kaskazini Pemba' => ['Wete', 'Micheweni'],
            'Kusini Pemba' => ['Chake Chake', 'Mkoani'],
            'Kaskazini Unguja' => ['Kaskazini A', 'Kaskazini B'],
            'Kusini Unguja' => ['Kati', 'Kusini'],
            'Mjini Magharibi' => ['Mjini', 'Magharibi'],
        ];
    }

    public function index()
    {
        $cart = $this->getCart();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Cart yako ni tupu');
        }

        $cart->load('items.product.category');
        $cart->syncPrices();

        $addresses     = auth()->check() ? auth()->user()->addresses : collect();
        $shippingRates = ShippingRate::all();
        $locations     = $this->getTanzaniaLocations();
        $originRegion  = $this->getSetting('default_origin_region', 'Dar es Salaam');

        return view('checkout.index', compact('cart', 'addresses', 'shippingRates', 'locations', 'originRegion'));
    }

    private function mapProvider($provider): ?string
    {
        if ($provider === null || trim((string) $provider) === '') {
            return null;
        }

        $input = strtolower(trim((string) $provider));

        return match (true) {
            str_contains($input, 'voda') || str_contains($input, 'mpesa') || str_contains($input, 'm-pesa') => 'Mpesa',
            str_contains($input, 'tigo') || str_contains($input, 'yas') || str_contains($input, 'mix') => 'Tigo',
            str_contains($input, 'airtel') => 'Airtel',
            str_contains($input, 'halo') => 'Halopesa',
            default => null,
        };
    }

    public function store(Request $request)
    {
        $rawProvider = $request->input('provider') ?? $request->input('payment_method');
        $provider    = $this->mapProvider($rawProvider);

        $needsShipping = $request->has('needs_shipping')
            ? filter_var($request->input('needs_shipping'), FILTER_VALIDATE_BOOLEAN)
            : false;

        $request->merge([
            'provider'       => $provider,
            'payment_method' => $provider,
            'needs_shipping' => $needsShipping,
        ]);

        $request->validate([
            'name'           => auth()->check() ? 'nullable|string|max:255' : 'required|string|max:255',
            'email'          => 'nullable|email',
            'phone'          => 'required|string',
            'region'         => 'required|string|max:255',
            'district'       => 'required|string|max:255',
            'ward'           => 'nullable|string|max:255',
            'street'         => 'nullable|string|max:255',
            'address_notes'  => 'nullable|string|max:500',
            'provider'       => 'nullable|in:Mpesa,Tigo,Airtel,Halopesa',
            'needs_shipping' => 'boolean',
            'save_address'   => 'nullable',
        ]);

        $cart = $this->getCart();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Cart yako ni tupu');
        }

        $cart->load('items.product.category');
        $cart->syncPrices();

        $phoneNumber = $this->formatPhoneNumber($request->phone);
        if (!$phoneNumber) {
            return back()->withInput()->with('error', 'Namba ya simu si sahihi. Mfano: 0712345678');
        }

        $subtotal = $cart->items->sum(fn($item) => $item->quantity * $item->price);

        try {
            $deliveryFee = $this->computeDeliveryFee($cart, $request->region, $needsShipping);
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $totalAmount = $subtotal + $deliveryFee;
        $fullAddress = $this->buildFullAddress($request, $needsShipping);

        $affiliateId = $this->resolveAffiliateId();
        $userId      = auth()->id();

        try {
            $order = DB::transaction(function () use (
                $request,
                $cart,
                $subtotal,
                $deliveryFee,
                $totalAmount,
                $phoneNumber,
                $provider,
                $fullAddress,
                $affiliateId,
                $userId
            ) {
                $this->cancelPendingCheckoutOrder();

                $lockedProducts = [];
                foreach ($cart->items as $item) {
                    $product = $item->product()->lockForUpdate()->first();
                    $name    = $product?->name ?? 'Bidhaa';

                    if (!$product || !$product->is_active) {
                        throw new \RuntimeException("Bidhaa '{$name}' haipatikani kwa sasa.");
                    }

                    if ($product->stock < $item->quantity) {
                        throw new \RuntimeException("Stock haitoshi kwa bidhaa '{$name}'. Zimebaki {$product->stock}.");
                    }

                    $lockedProducts[$item->id] = $product;
                }

                if ($userId && filter_var($request->input('save_address'), FILTER_VALIDATE_BOOLEAN)) {
                    $user = auth()->user();
                    $user->addresses()->create([
                        'region'     => $request->region,
                        'district'   => $request->district,
                        'ward'       => $request->ward,
                        'street'     => $request->street,
                        'is_default' => $user->addresses()->count() === 0,
                    ]);
                }

                if ($userId && $affiliateId) {
                    $this->attachReferralToLoggedInCustomer($affiliateId);
                }

                $customerName = auth()->check() ? auth()->user()->name : $request->name;

                $order = Order::create([
                    'order_number'     => 'ORD-' . Str::upper(Str::random(8)),
                    'user_id'          => $userId,
                    'guest_name'       => $userId ? null : $request->name,
                    'affiliate_id'     => $affiliateId,
                    'subtotal'         => $subtotal,
                    'delivery_fee'     => $deliveryFee,
                    'total'            => $totalAmount,
                    'shipping_address' => $fullAddress,
                    'phone'            => $phoneNumber,
                    'payment_method'   => $provider,
                    'payment_status'   => 'pending',
                    'order_status'     => 'pending',
                    'notes'            => 'Customer: ' . $customerName,
                ]);

                foreach ($cart->items as $item) {
                    $product = $lockedProducts[$item->id];

                    $order->items()->create([
                        'product_id'            => $item->product_id,
                        'quantity'              => $item->quantity,
                        'price'                 => $item->price,
                        'total'                 => $item->quantity * $item->price,
                        'chick_age_at_purchase' => $product->age ?? $product->chick_age_days ?? null,
                        'hatch_date'            => $product->hatch_date ?? null,
                        'item_specifications' => $product->formatted_weight,
                        'vendor_price' => $product->isVendorProduct() ? $product->base_price : null,
                    ]);

                    $product->decrement('stock', $item->quantity);
                }

                $cart->items()->delete();

                return $order;
            }, 5);

            // SMS ya malipo hutumwa na PaymentService baada ya uthibitisho wa malipo.
            session()->push('guest_orders', $order->id);
            session(['checkout_order_id' => $order->id]);

            return redirect()
                ->route('payment.initiate', $order->id)
                ->with('success', 'Order imetengenezwa kikamilifu! Tafadhali kamilisha malipo.');
        } catch (\Throwable $e) {
            Log::error('Checkout Store Error: ' . $e->getMessage());

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function calculateShipping(Request $request)
    {
        $cart = $this->getCart();
        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['delivery_fee' => 0, 'subtotal' => 0, 'total' => 0, 'free_delivery' => false]);
        }

        $cart->load('items.product.category');
        $cart->syncPrices();

        $needsShipping = $request->has('needs_shipping')
            ? filter_var($request->input('needs_shipping'), FILTER_VALIDATE_BOOLEAN)
            : false;

        $region   = trim((string) $request->input('region', ''));
        $subtotal = $cart->items->sum(fn($item) => $item->quantity * $item->price);

        try {
            $deliveryFee = $this->computeDeliveryFee($cart, $region, $needsShipping);
        } catch (\RuntimeException $e) {
            return response()->json([
                'delivery_fee'  => 0,
                'subtotal'      => $subtotal,
                'total'         => $subtotal,
                'free_delivery' => false,
                'error'         => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'delivery_fee'  => $deliveryFee,
            'subtotal'      => $subtotal,
            'total'         => $subtotal + $deliveryFee,
            'free_delivery' => $needsShipping && $region !== '' && $deliveryFee == 0,
        ]);
    }

    public function updateShipping(Request $request, Order $order)
    {
        $request->validate(['needs_shipping' => 'required|boolean']);
        $this->authorizeOrder($order);
        abort_if($order->payment_status === 'paid', 422, 'Oda hii imeshalipiwa.');

        $needs = $request->boolean('needs_shipping');

        try {
            $fee = $needs ? $this->deliveryFeeFor($order) : 0;
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $address = str_replace(self::SELF_PICKUP_TAG, '', (string) $order->shipping_address);

        $order->update([
            'delivery_fee'     => $fee,
            'total'            => $order->subtotal + $fee,
            'shipping_address' => $needs ? $address : $address . self::SELF_PICKUP_TAG,
        ]);

        return response()->json(['delivery_fee' => $fee, 'total' => $order->total]);
    }

    private function cancelPendingCheckoutOrder(): void
    {
        $oldId = session('checkout_order_id');
        if (!$oldId) {
            return;
        }

        $old = Order::with('items.product')->lockForUpdate()->find($oldId);
        if (!$old || $old->payment_status !== 'pending') {
            return;
        }

        foreach ($old->items as $item) {
            if ($item->product) {
                $item->product()->lockForUpdate()->first()?->increment('stock', $item->quantity);
            }
        }

        $old->update(['payment_status' => 'failed', 'order_status' => 'cancelled']);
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

    private function buildFullAddress(Request $request, bool $needsShipping): string
    {
        $parts = array_filter([
            trim((string) $request->region),
            trim((string) $request->district),
            trim((string) $request->ward),
        ]);

        $address = implode(', ', $parts);

        if ($request->filled('street')) {
            $address .= ', Mtaa: ' . trim((string) $request->street);
        }

        if ($request->filled('address_notes')) {
            $address .= ' (' . trim((string) $request->address_notes) . ')';
        }

        if (!$needsShipping) {
            $address .= self::SELF_PICKUP_TAG;
        }

        return $address;
    }

    private function formatPhoneNumber(string $rawPhone): ?string
    {
        $normalized = method_exists($this, 'normalizePhone')
            ? $this->normalizePhone($rawPhone)
            : preg_replace('/[^0-9]/', '', $rawPhone);

        if (!$normalized) {
            return null;
        }

        if (str_starts_with($normalized, '0')) {
            $normalized = '255' . substr($normalized, 1);
        } elseif (!str_starts_with($normalized, '255')) {
            $normalized = '255' . $normalized;
        }

        return strlen($normalized) >= 12 ? $normalized : null;
    }

    private function getSetting(string $key, string $default): string
    {
        return (string) (Setting::where('key', $key)->value('value') ?? $default);
    }

    private function getCart()
    {
        if (auth()->check()) {
            return auth()->user()->cart()->with('items.product.category')->firstOrCreate([]);
        }

        if (!session()->has('guest_cart_token')) {
            session()->put('guest_cart_token', Str::random(40));
            session()->save();
        }

        $guestToken = session()->get('guest_cart_token');

        return Cart::with('items.product.category')->firstOrCreate(['session_id' => $guestToken]);
    }

    private function deliveryFeeFor(Order $order): float
    {
        $region = trim(Str::before((string) $order->shipping_address, ','));

        $cart = (object) [
            'id'    => $order->id,
            'items' => $order->items()->with('product.category')->get(),
        ];

        return $this->computeDeliveryFee($cart, $region, true);
    }

    private function computeDeliveryFee($cart, ?string $region, bool $needsShipping): float
    {
        $userRegion = trim((string) $region);

        if (!$needsShipping || $userRegion === '') {
            return 0;
        }

        $items = $cart->items->filter(fn($i) => $i->product);

        $qtyByCategory = $items
            ->filter(fn($i) => $i->product->category)
            ->groupBy(fn($i) => $i->product->category->id)
            ->map(fn($g) => $g->sum('quantity'));

        $chargeable = $items->filter(function ($item) use ($qtyByCategory) {
            if ($item->product->free_delivery) {
                return false;
            }

            $cat = $item->product->category;
            if ($cat) {
                $freeQty = (int) ($cat->free_delivery_qty ?? 0);
                if ($freeQty > 0 && ($qtyByCategory[$cat->id] ?? 0) >= $freeQty) {
                    return false;
                }
            }

            return true;
        });

        if ($chargeable->isEmpty()) {
            Log::info('Delivery BURE: bidhaa zote ni za bure au kategoria imefikia kiwango', [
                'cart_id' => $cart->id,
            ]);

            return 0;
        }

        $subtotal  = $items->sum(fn($i) => $i->quantity * $i->price);
        $totalQty  = $items->sum('quantity');
        $minAmount = (float) $this->getSetting('free_delivery_min_amount', '0');
        $minQty    = (int) $this->getSetting('free_delivery_min_qty', '0');

        if (($minAmount > 0 && $subtotal >= $minAmount) || ($minQty > 0 && $totalQty >= $minQty)) {
            Log::info('Delivery BURE: sheria ya cart nzima', [
                'cart_id'   => $cart->id,
                'subtotal'  => $subtotal,
                'qty'       => $totalQty,
                'minAmount' => $minAmount,
                'minQty'    => $minQty,
            ]);

            return 0;
        }

        $originRegion = $this->getSetting('default_origin_region', 'Dar es Salaam');

        $rate = ShippingRate::whereRaw('LOWER(TRIM(from_region)) = ?', [strtolower(trim($originRegion))])
            ->whereRaw('LOWER(TRIM(to_region)) = ?', [strtolower($userRegion)])
            ->first();

        if (!$rate) {
            $rate = ShippingRate::whereRaw('LOWER(TRIM(to_region)) = ?', [strtolower($userRegion)])->first();
        }

        if (!$rate) {
            throw new \RuntimeException(
                "Bei ya usafiri kwenda {$userRegion} haijawekwa. Tafadhali wasiliana nasi au chagua Self Pickup."
            );
        }

        $baseRate = (float) $rate->cost;

        $categoryTotals = [];
        foreach ($chargeable as $item) {
            $cat = $item->product->category;
            if (!$cat) {
                continue;
            }

            if (!isset($categoryTotals[$cat->id])) {
                $categoryTotals[$cat->id] = [
                    'qty'              => 0,
                    'extra_cost'       => (float) ($cat->extra_shipping_cost ?? 0),
                    'min_qty'          => (int) ($cat->min_qty_for_extra_cost ?? 1),
                    'threshold'        => (int) ($cat->discount_qty_threshold ?? 0),
                    'discount_percent' => (float) ($cat->discount_percentage ?? 0),
                ];
            }
            $categoryTotals[$cat->id]['qty'] += $item->quantity;
        }

        $categoryExtraCost = 0;
        foreach ($categoryTotals as $c) {
            if ($c['qty'] < $c['min_qty']) {
                continue;
            }

            $catCost = $c['qty'] * $c['extra_cost'];

            if ($c['threshold'] > 0 && $c['qty'] >= $c['threshold'] && $c['discount_percent'] > 0) {
                $catCost -= $catCost * ($c['discount_percent'] / 100);
            }

            $categoryExtraCost += $catCost;
        }

        return $baseRate + $categoryExtraCost;
    }
}
