<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductViewController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images'])
                    ->where('is_active', true)
                    ->whereNull('parent_id'); // Inazuia bidhaa za child kuonekana kwenye duka

        // 1. Filter by category
        $categoryId = $request->input('category_id') ?? $request->input('category');

        if (!empty($categoryId)) {
            if (is_numeric($categoryId)) {
                $query->where('category_id', $categoryId);
            } else {
                $query->whereHas('category', function ($q) use ($categoryId) {
                    $q->where('slug', $categoryId)
                      ->orWhere('name', $categoryId);
                });
            }
        }

        // 2. Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->latest()->paginate(12);

        $categories = Category::when(
            \Schema::hasColumn('categories', 'status'),
            fn($q) => $q->where('status', 'active')
        )->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
                    ->where('is_active', true)
                    ->with(['category', 'images', 'parent', 'children' => function($q) {
                        $q->where('is_active', true);
                    }])
                    ->firstOrFail();

        // 🌟 Tumeondoa ile `redirect()` ili mtumiaji aweze kuona ukurasa wa child moja kwa moja 
        // ikiwa atatumia kiungo chake, huku akiwa na uwezo wa kuona bado bidhaa kuu na ndugu zake.

        // Related products (Zinazoleta bidhaa kuu/parent za category moja pekee)
        $relatedProducts = Product::where('category_id', $product->category_id)
                                    ->where('id', '!=', $product->id)
                                    ->whereNull('parent_id')
                                    ->where('is_active', true)
                                    ->limit(4)
                                    ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}