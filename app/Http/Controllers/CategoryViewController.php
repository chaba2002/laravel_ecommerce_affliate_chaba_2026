<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryViewController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', 'active')
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }])
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function show($slug)
    {
        $category = Category::where('slug', $slug)
                            ->where('status', 'active')
                            ->firstOrFail();

        $products = Product::where('category_id', $category->id)
                        ->where('is_active', true)
                        ->with('category')
                        ->latest()
                        ->paginate(12);

        return view('categories.show', compact('category', 'products'));
    }
}