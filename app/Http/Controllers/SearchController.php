<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
        public function search(Request $request)
    {
        $query        = trim((string) $request->input('q', ''));
        $freeDelivery = $request->boolean('free_delivery');

        // Bila neno na bila kichujio, hakuna cha kutafuta
        if ($query === '' && !$freeDelivery) {
            return redirect()->back();
        }

        $products = Product::where('is_active', true)
            ->when($query !== '', function ($q) use ($query) {
                $q->where(function ($qq) use ($query) {
                    $qq->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('description', 'LIKE', "%{$query}%")
                    ->orWhere('sku', 'LIKE', "%{$query}%");
                });
            })
            ->when($freeDelivery, fn($q) => $q->where('free_delivery', true))
            ->with(['category', 'images'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('products.search-results', compact('products', 'query', 'freeDelivery'));
    }
}