<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryShippingRateController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(20);
        return view('admin.category_shipping_rates.index', compact('categories'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'extra_shipping_cost'    => 'required|numeric|min:0',
            'min_qty_for_extra_cost' => 'required|integer|min:1',
            'discount_qty_threshold' => 'nullable|integer|min:1',
            'discount_percentage'    => 'nullable|numeric|min:0|max:100',
            'free_delivery_qty'      => 'nullable|integer|min:1',
        ]);

        $category->update([
            'extra_shipping_cost'    => $request->extra_shipping_cost,
            'min_qty_for_extra_cost' => $request->min_qty_for_extra_cost,
            'discount_qty_threshold' => $request->discount_qty_threshold,
            'discount_percentage'    => $request->discount_percentage ?? 0,
            'free_delivery_qty'      => $request->free_delivery_qty,
        ]);

        return redirect()->back()->with('success', 'Sheria za usafiri kwa kategoria zimesasishwa kikamilifu!');
    }
}