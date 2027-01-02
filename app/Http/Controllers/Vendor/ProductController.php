<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        // Inaonyesha bidhaa za huyu vendor pekee aliyelogin kwa sasa
        $products = Product::where('user_id', auth()->id())->with(['category','owner', 'images'])->latest()->paginate(15);
        
        return view('vendor.products.index', compact('products'));
    }

    public function create()
    {
        $mode = 'create';
        $product = null;
        $categories = Category::all();

        return view('vendor.products.form', compact('mode', 'product', 'categories'));
    }

    public function store(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Jaribio la kuongeza bidhaa limeanza na data hizi:', $request->all());
            $request->validate([
                'name'               => 'required|string|max:255',
                'name_en'            => 'nullable|string|max:255',
                'category_id'        => 'required|exists:categories,id',
                'price'              => 'required|numeric|min:0',
                'parent_id'      => ['nullable', Rule::exists('products', 'id')->where('user_id', auth()->id())],
                'discount_price'     => 'nullable|numeric|min:0',
                'stock'              => 'required|integer|min:0',
                'hatch_date'         => 'nullable|date',
                'chick_age_days'     => 'nullable|string|max:255',
                'average_weight'     => 'nullable|string|max:255',
                'product_attributes' => 'nullable|string|max:255',
                'description'        => 'nullable|string',
                'description_en'     => 'nullable|string',
                'images.*'           => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);
        try {
            

            \Illuminate\Support\Facades\Log::info('Validation imepita vizuri.');

            $product = Product::create([
                'user_id'            => auth()->id(),
                'parent_id'          => $request->parent_id,
                'name'               => $request->name,
                'name_en'            => $request->name_en,
                'slug'               => Str::slug($request->name) . '-' . time(),
                'category_id'        => $request->category_id,
                'price'              => $request->price,
                'discount_price'     => $request->discount_price,
                'stock'              => $request->stock,
                'hatch_date'         => $request->hatch_date,
                'chick_age_days'     => $request->chick_age_days,
                'average_weight'     => $request->average_weight,
                'product_attributes' => $request->product_attributes,
                'is_active'          => $request->has('is_active') ? 1 : 0,
                'description'        => $request->description,
                'description_en'     => $request->description_en,
            ]);

            \Illuminate\Support\Facades\Log::info('Bidhaa imetengenezwa na ID: ' . $product->id);

            // Kuhifadhi picha nyingi kama zipo
            if ($request->hasFile('images')) {
                \Illuminate\Support\Facades\Log::info('Picha zimeonekana kwenye ombi (request). Idadi ya picha: ' . count($request->file('images')));
                
                foreach ($request->file('images') as $image) {
                    $path = $image->store('products', 'public');
                    $product->images()->create([
                        'image' => $path
                    ]);
                    \Illuminate\Support\Facades\Log::info('Picha imehifadhiwa kwenye path: ' . $path);
                }
            } else {
                \Illuminate\Support\Facades\Log::info('Hakuna picha zilizopatikana kwenye request au hasFile imegoma.');
            }

            return redirect()->route('vendor.products.index')->with('success', 'Bidhaa imeongezwa mafanikio!');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Kosa limetokea wakati wa kuhifadhi bidhaa: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->withInput()->with('error', 'Kosa limetokea: ' . $e->getMessage());
        }
    }

    public function show(Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            abort(403);
        }

        return view('vendor.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            abort(403);
        }

        $mode = 'edit';
        $categories = Category::all();

        return view('vendor.products.form', compact('mode', 'product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'name'               => 'required|string|max:255',
            'name_en'            => 'nullable|string|max:255',
            'category_id'        => 'required|exists:categories,id',
            'price'              => 'required|numeric|min:0',
            'parent_id'      => ['nullable', Rule::exists('products', 'id')->where('user_id', auth()->id())],
            'discount_price'     => 'nullable|numeric|min:0',
            'stock'              => 'required|integer|min:0',
            'hatch_date'         => 'nullable|date',
            'chick_age_days'     => 'nullable|string|max:255',
            'average_weight'     => 'nullable|string|max:255',
            'product_attributes' => 'nullable|string|max:255',
            'description'        => 'nullable|string',
            'description_en'     => 'nullable|string',
            'images.*'           => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $product->update([
            'parent_id'          => $request->parent_id,
            'name'               => $request->name,
            'name_en'            => $request->name_en,
            'category_id'        => $request->category_id,
            'price'              => $request->price,
            'discount_price'     => $request->discount_price,
            'stock'              => $request->stock,
            'hatch_date'         => $request->hatch_date,
            'chick_age_days'     => $request->chick_age_days,
            'average_weight'     => $request->average_weight,
            'product_attributes' => $request->product_attributes,
            'is_active'          => $request->has('is_active') ? 1 : 0,
            'description'        => $request->description,
            'description_en'     => $request->description_en,
        ]);

        // Kuongeza picha mpya kama zimechaguliwa
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image' => $path
                ]);
            }
        }

        return redirect()->route('vendor.products.index')->with('success', 'Bidhaa imebadilishwa mafanikio!');
    }

    public function deleteImage($id)
    {
        $image = ProductImage::findOrFail($id);
        
        // Hakikisha bidhaa ya picha hii inamilikiwa na vendor aliyelogin
        if ($image->product->user_id !== auth()->id()) {
            abort(403);
        }

        if (Storage::disk('public')->exists($image->image)) {
            Storage::disk('public')->delete($image->image);
        }

        $image->delete();

        return back()->with('success', 'Picha imefutwa mafanikio!');
    }

public function destroy(Product $product)
{
    if ($product->user_id !== auth()->id()) {
        abort(403);
    }

    if ($product->orderItems()->exists() || $product->children()->exists()) {
        return $this->deactivate($product);
    }

    $paths = $product->images()->pluck('image')->all();

    try {
        \Illuminate\Support\Facades\DB::transaction(function () use ($product) {
            \App\Models\CartItem::where('product_id', $product->id)->delete();
            $product->images()->delete();
            $product->delete();
        });
    } catch (\Illuminate\Database\QueryException $e) {
        report($e);

        return $this->deactivate($product); // ina uhusiano mwingine
    }

    Storage::disk('public')->delete($paths); // baada tu ya kufuta kufaulu

    return redirect()->route('vendor.products.index')->with('success', 'Bidhaa imefutwa!');
}

private function deactivate(Product $product)
{
    \App\Models\CartItem::where('product_id', $product->id)->delete();
    $product->update(['is_active' => false]);

    return redirect()->route('vendor.products.index')
        ->with('success', 'Bidhaa ina historia, kwa hiyo imezimwa badala ya kufutwa.');
}
}