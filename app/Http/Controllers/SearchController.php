<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');

        if (empty($query)) {
            return redirect()->back();
        }

        $products = Product::where('is_active', true)
                        ->where(function($q) use ($query) {
                            $q->where('name', 'LIKE', "%{$query}%")
                              ->orWhere('description', 'LIKE', "%{$query}%")
                              ->orWhere('sku', 'LIKE', "%{$query}%");
                        })
                        ->with('category')
                        ->latest()
                        ->paginate(12);

        return view('products.search-results', compact('products', 'query'));
    }
}