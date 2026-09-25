<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['products'])->latest()->paginate(20);

        return view('admin.categories.index', compact('categories'));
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

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'name_en'        => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'description_en' => 'nullable|string',
            'status'         => 'nullable|in:active,inactive',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $data = [
            'name'           => $request->name,
            'name_sw'        => $request->name,
            'name_en'        => $request->name_en,
            'slug'           => Str::slug($request->name),
            'description'    => $request->description,
            'description_sw' => $request->description,
            'description_en' => $request->description_en,
            'status'         => $request->status ?? 'active',
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Kategoria imeongezwa vizuri!');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'name_en'        => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'description_en' => 'nullable|string',
            'status'         => 'nullable|in:active,inactive',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $data = [
            'name'           => $request->name,
            'name_sw'        => $request->name,
            'name_en'        => $request->name_en,
            'slug'           => Str::slug($request->name),
            'description'    => $request->description,
            'description_sw' => $request->description,
            'description_en' => $request->description_en,
            'status'         => $request->status ?? $category->status,
        ];

        if ($request->hasFile('image')) {
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Kategoria imesasishwa vizuri!');
    }

    public function destroy(Category $category)
    {
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->back()->with('success', 'Kategoria imefutwa!');
    }
}