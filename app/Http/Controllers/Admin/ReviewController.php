<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $product->reviews()->create([
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Asante kwa maoni yako!');
    }

    // Admin - View All Reviews
    public function adminIndex()
    {
        $reviews = \App\Models\Review::with(['user', 'product'])
                                    ->latest()
                                    ->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }
}