<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use App\Models\User;
use App\Models\Setting;
use App\Models\Address;
use App\Models\ShippingRate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Services\NextSmsService; // Ongeza hii kwa ajili ya SMS Service

class CheckoutController extends Controller
{
    private function getTanzaniaLocations()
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

        $addresses = auth()->check() ? auth()->user()->addresses : collect();
        $shippingRates = ShippingRate::all();
        $locations = $this->getTanzaniaLocations();
        $originRegion = Setting::where('key', 'default_origin_region')->value('value') ?? 'Dar es Salaam';

        return view('checkout.index', compact('cart', 'addresses', 'shippingRates', 'locations', 'originRegion'));
    }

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

    // Ingiza NextSmsService kwenye method ya store
    public function store(Request $request, NextSmsService $smsService) 
    {
        $rawProvider = $request->input('provider') ?? $request->input('payment_method');
        $provider = $this->mapProvider($rawProvider);

        $needsShipping = $request->has('needs_shipping') ? filter_var($request->input('needs_shipping'), FILTER_VALIDATE_BOOLEAN) : false;

        $request->merge([
            'provider'       => $provider,
            'payment_method' => $provider,
            'needs_shipping' => $needsShipping,
        ]);

        $request->validate([
            'name'            => auth()->check() ? 'nullable|string|max:255' : 'required|string|max:255',
            'email'           => 'nullable|email',
            'phone'           => 'required|string',
            'region'          => 'required|string|max:255',
            'district'        => 'required|string|max:255',
            'ward'            => 'required|string|max:255',
            'street'          => 'nullable|string|max:255',
            'address_notes'   => 'nullable|string|max:500',
            'provider'        => 'required|in:Mpesa,Tigo,Airtel,Halopesa',
            'needs_shipping'  => 'boolean',
            'save_address'    => 'nullable',
        ]);

        $cart = $this->getCart();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Cart yako ni tupu');
        }

        $cart->load('items.product.category');

        $phoneNumber = preg_replace('/[^0-9]/', '', $request->phone);
        if (str_starts_with($phoneNumber, '0')) {
            $phoneNumber = '255' . substr($phoneNumber, 1);
        } elseif (!str_starts_with($phoneNumber, '255')) {
            $phoneNumber = '255' . $phoneNumber;
        }

        $fullAddress = "{$request->region}, {$request->district}, {$request->ward}";
        if ($request->filled('street')) {
            $fullAddress .= ", Mtaa: {$request->street}";
        }
        if ($request->filled('address_notes')) {
            $fullAddress .= " ({$request->address_notes})";
        }

        $subtotal = $cart->items->sum(fn($item) => $item->quantity * $item->price);
        $deliveryFee = 0;

        if ($needsShipping && $request->filled('region')) {
            $originRegion = Setting::where('key', 'default_origin_region')->value('value') ?? 'Dar es Salaam';
            $userRegion = trim($request->region);
            
            $rate = ShippingRate::whereRaw('LOWER(TRIM(from_region)) = ?', [strtolower(trim($originRegion))])
                                ->whereRaw('LOWER(TRIM(to_region)) = ?', [strtolower($userRegion)])
                                ->first();

            if (!$rate) {
                $rate = ShippingRate::whereRaw('LOWER(TRIM(to_region)) = ?', [strtolower($userRegion)])->first();
            }

            $baseRate = $rate ? (float) $rate->cost : 0;

            $categoryExtraCost = 0;
            $categoryTotals = [];

            foreach ($cart->items as $item) {
                if ($item->product && $item->product->category) {
                    $cat = $item->product->category;
                    $catId = $cat->id;

                    if (!isset($categoryTotals[$catId])) {
                        $categoryTotals[$catId] = [
                            'qty'              => 0,
                            'extra_cost'       => (float) ($cat->extra_shipping_cost ?? 0),
                            'min_qty'          => (int) ($cat->min_qty_for_extra_cost ?? 1),
                            'threshold'        => (int) ($cat->discount_qty_threshold ?? 0),
                            'discount_percent' => (float) ($cat->discount_percentage ?? 0),
                        ];
                    }
                    $categoryTotals[$catId]['qty'] += $item->quantity;
                }
            }

            foreach ($categoryTotals as $catData) {
                if ($catData['qty'] >= $catData['min_qty']) {
                    $catCost = $catData['qty'] * $catData['extra_cost'];

                    if ($catData['threshold'] > 0 && $catData['qty'] >= $catData['threshold'] && $catData['discount_percent'] > 0) {
                        $discountAmount = $catCost * ($catData['discount_percent'] / 100);
                        $catCost -= $discountAmount;
                    }

                    $categoryExtraCost += $catCost;
                }
            }

            $deliveryFee = $baseRate + $categoryExtraCost;
        } else {
            $fullAddress .= " [Self Pickup / Kuchukua Mwenyewe]";
        }

        $totalAmount = $subtotal + $deliveryFee;

        try {
            // Tumia kutofautisha transaction result (kupata namba ya order)
            $order = DB::transaction(function () use ($request, $cart, $subtotal, $deliveryFee, $totalAmount, $phoneNumber, $provider, $fullAddress) {
                
                foreach ($cart->items as $item) {
                    $product = $item->product()->lockForUpdate()->first();

                    if (!$product || !$product->is_active) {
                        throw new \Exception("Bidhaa '{$item->product->name}' haipatikani kwa sasa.");
                    }

                    if ($product->stock < $item->quantity) {
                        throw new \Exception("Stock haitoshi kwa bidhaa '{$product->name}'. Zimebaki {$product->stock}.");
                    }
                }

                if (auth()->check() && filter_var($request->input('save_address'), FILTER_VALIDATE_BOOLEAN)) {
                    auth()->user()->addresses()->create([
                        'region'     => $request->region,
                        'district'   => $request->district,
                        'ward'       => $request->ward,
                        'street'     => $request->street,
                        'is_default' => auth()->user()->addresses()->count() === 0,
                    ]);
                }

                $customerName = auth()->check() ? auth()->user()->name : $request->name;

                $order = Order::create([
                    'order_number'     => 'ORD-' . Str::upper(Str::random(8)),
                    'user_id'          => auth()->id(),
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
                    $product = $item->product;

                    $order->items()->create([
                        'product_id'            => $item->product_id,
                        'quantity'              => $item->quantity,
                        'price'                 => $item->price,
                        'total'                 => $item->quantity * $item->price,
                        'chick_age_at_purchase' => $product->age ?? $product->chick_age_days ?? null, 
                        'hatch_date'            => $product->hatch_date ?? null, 
                        'item_specifications'   => $product->weight ?? null, 
                    ]);
                    
                    $item->product()->decrement('stock', $item->quantity);
                }

                $cart->items()->delete();

                // Rudisha order baada ya transaction
                return $order; 
            }, 5);

            // Tuma SMS Hapa (Nje ya Database Transaction)
            $customerName = auth()->check() ? auth()->user()->name : $request->name;
            $smsMessage = "Habari {$customerName}, oda yako Namba: {$order->order_number} imepokelewa na ShitaBrand. Tafadhali kamilisha malipo yako. Asante!";
            
            try {
                $smsService->sendSms($phoneNumber, $smsMessage);
            } catch (\Exception $e) {
                // Log kosa la SMS lakini usizuie process ya order kuendelea
                Log::error('SMS Sending Failed: ' . $e->getMessage());
            }

            // Mwelekeze mteja kwenye malipo
            return redirect()->route('payment.initiate', $order->id)
                             ->with('success', 'Order imetengenezwa kikamilifu!');
                             
        } catch (\Exception $e) {
            Log::error('Checkout Store Error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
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

    // Njia ya kukokotoa usafiri kupitia JS (AJAX)
    public function calculateShipping(Request $request)
    {
        $cart = $this->getCart();
        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['delivery_fee' => 0, 'total' => 0]);
        }

        $cart->load('items.product.category');
        
        $needsShipping = $request->has('needs_shipping') ? filter_var($request->input('needs_shipping'), FILTER_VALIDATE_BOOLEAN) : false;
        $userRegion = trim($request->input('region', ''));

        $deliveryFee = 0;

        if ($needsShipping && !empty($userRegion)) {
            $originRegion = Setting::where('key', 'default_origin_region')->value('value') ?? 'Dar es Salaam';
            
            $rate = ShippingRate::whereRaw('LOWER(TRIM(from_region)) = ?', [strtolower(trim($originRegion))])
                                ->whereRaw('LOWER(TRIM(to_region)) = ?', [strtolower($userRegion)])
                                ->first();

            if (!$rate) {
                $rate = ShippingRate::whereRaw('LOWER(TRIM(to_region)) = ?', [strtolower($userRegion)])->first();
            }

            $baseRate = $rate ? (float) $rate->cost : 0;
            $categoryExtraCost = 0;
            $categoryTotals = [];

            foreach ($cart->items as $item) {
                if ($item->product && $item->product->category) {
                    $cat = $item->product->category;
                    $catId = $cat->id;

                    if (!isset($categoryTotals[$catId])) {
                        $categoryTotals[$catId] = [
                            'qty'              => 0,
                            'extra_cost'       => (float) ($cat->extra_shipping_cost ?? 0),
                            'min_qty'          => (int) ($cat->min_qty_for_extra_cost ?? 1),
                            'threshold'        => (int) ($cat->discount_qty_threshold ?? 0),
                            'discount_percent' => (float) ($cat->discount_percentage ?? 0),
                        ];
                    }
                    $categoryTotals[$catId]['qty'] += $item->quantity;
                }
            }

            foreach ($categoryTotals as $catData) {
                if ($catData['qty'] >= $catData['min_qty']) {
                    $catCost = $catData['qty'] * $catData['extra_cost'];

                    if ($catData['threshold'] > 0 && $catData['qty'] >= $catData['threshold'] && $catData['discount_percent'] > 0) {
                        $discountAmount = $catCost * ($catData['discount_percent'] / 100);
                        $catCost -= $discountAmount;
                    }

                    $categoryExtraCost += $catCost;
                }
            }

            $deliveryFee = $baseRate + $categoryExtraCost;
        }

        $subtotal = $cart->items->sum(fn($item) => $item->quantity * $item->price);
        $total = $subtotal + $deliveryFee;

        return response()->json([
            'delivery_fee' => $deliveryFee,
            'subtotal'     => $subtotal,
            'total'        => $total
        ]);
    }
}