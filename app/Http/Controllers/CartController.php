<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getCart();
        $cart->load('items.product');
        $cart->syncPrices();

        $deliveryFee = (float) (optional(Setting::where('key', 'delivery_fee')->first())->value ?? 0);

        return view('cart.index', compact('cart', 'deliveryFee'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if (isset($product->is_active) && !$product->is_active) {
            return $this->respondWithError($request, 'Bidhaa hii haipatikani kwa sasa.');
        }

        $qtyToAdd = (int) ($request->quantity ?? 1);
        $cart = $this->getCart();

        $existingItem = $cart->items()->where('product_id', $product->id)->first();
        $currentQtyInCart = $existingItem ? $existingItem->quantity : 0;
        $newTotalQty = $currentQtyInCart + $qtyToAdd;

        if (isset($product->stock) && $newTotalQty > $product->stock) {
            $remainingAllowed = $product->stock - $currentQtyInCart;

            if ($remainingAllowed <= 0) {
                return $this->respondWithError($request, "Umeshaweka bidhaa zote zilizopo stoo kwenye cart. Stock iliyopo ni vipande {$product->stock} tu.");
            }

            return $this->respondWithError(
                $request, 
                "Umechagua bidhaa nyingi kuliko stock iliyopo stoo. Unaweza kuongeza vipande {$remainingAllowed} tu zaidi."
            );
        }

        $effectivePrice = $product->final_price;

        if ($existingItem) {
            $existingItem->update([
                'quantity' => $newTotalQty,
                'price'    => $effectivePrice,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity'   => $qtyToAdd,
                'price'      => $effectivePrice,
            ]);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "{$product->name} imeongezwa kwenye cart!",
                'count'   => $cart->items()->sum('quantity')
            ]);
        }

        return redirect()->back()->with('success', "{$product->name} imeongezwa kwenye cart!");
    }

    public function remove($id)
    {
        $cart = $this->getCart();
        $cart->items()->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Bidhaa imeondolewa');
    }

    public function updateQuantity(Request $request)
    {
        $request->validate([
            'item_id'  => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->getCart();
        
        $item = $cart->items()->with('product')->where('id', $request->item_id)->first();

        if ($item) {
            $requestedQty = (int) $request->quantity;

            if (isset($item->product->stock) && $requestedQty > $item->product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => "Umechagua idadi kubwa (vipande {$requestedQty}) kuliko stock iliyopo stoo. Zimebaki vipande {$item->product->stock} tu."
                ], 422);
            }

            $item->update(['quantity' => $requestedQty]);
        }

        return response()->json([
            'success' => true,
            'count'   => $cart->items()->sum('quantity')
        ]);
    }

    public function count()
    {
        $cart = $this->getCart();
        $count = $cart->items()->sum('quantity');
        return response()->json(['count' => $count]);
    }

    private function getCart()
    {
        if (auth()->check()) {
            return auth()->user()->cart()->firstOrCreate([]);
        }

        if (!session()->has('guest_cart_token')) {
            session()->put('guest_cart_token', Str::random(40));
            session()->save(); 
        }

        $guestToken = session()->get('guest_cart_token');
        
        return Cart::firstOrCreate(['session_id' => $guestToken]);
    }

    private function respondWithError(Request $request, string $message)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        return redirect()->back()->with('error', $message);
    }
}