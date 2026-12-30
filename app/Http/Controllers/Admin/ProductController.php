<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        // Inachuja kuleta bidhaa ambazo zimetengenezwa na admin pekee (mfano: user_id ni null)
        $products = Product::whereNull('user_id')
                            ->with(['category', 'images'])
                            ->latest()
                            ->paginate(15);
                            
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        return view('admin.products.create', [
            'categories' => $categories,
            'product' => new Product(),
            'mode' => 'create'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:255',
            'name_en'            => 'nullable|string|max:255',
            'category_id'        => 'required|exists:categories,id',
            'parent_id'          => 'nullable|exists:products,id',
            'price'              => 'required|numeric|min:0',
            'discount_price'     => 'nullable|numeric|min:0',
            'stock'              => 'required|integer|min:0',
            'description'        => 'nullable|string',
            'description_en'     => 'nullable|string',
            'hatch_date'         => 'nullable|date',
            'chick_age_days'     => 'nullable|string|max:255',
            'average_weight'     => 'nullable|string|max:255',
            'product_attributes' => 'nullable|string',
            'images.*'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'video'        => 'nullable|file|mimetypes:video/mp4,video/webm|max:20480', // MB 20
            'remove_video' => 'nullable|boolean',
        ]);

        // Kutengeneza Slug ya kipekee bila kugongana
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $i = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $i++;
        }
        $finalSlug = $slug;

        $product = Product::create([
            'name'               => $request->name,
            'name_en'            => $request->name_en,
            'slug'               => $finalSlug,
            'category_id'        => $request->category_id,
            'parent_id'          => $request->parent_id,
            'price'              => $request->price,
            'discount_price'     => $request->discount_price,
            'stock'              => $request->stock,
            'description'        => $request->description,
            'description_en'     => $request->description_en,
            'hatch_date'         => $request->hatch_date,
            'chick_age_days'     => $request->chick_age_days,
            'average_weight'     => $request->average_weight,
            'product_attributes' => $request->product_attributes,
            'is_active'          => $request->has('is_active'),
            'free_delivery' => $request->has('free_delivery'),
        ]);

        if ($request->hasFile('video')) {
    $product->update(['video' => $request->file('video')->store('products/videos', 'public')]);
}

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $path,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Bidhaa imeongezwa vizuri!');
    }

    public function edit(Product $product)
    {
        abort_if($product->isVendorProduct(), 404);
        $categories = Category::where('status', 'active')->get();
        return view('admin.products.edit', [
            'product'    => $product,
            'categories' => $categories,
            'mode'       => 'edit'
        ]);
    }

    public function update(Request $request, Product $product)
    {
        abort_if($product->isVendorProduct(), 404);
        $request->validate([
            'name'               => 'required|string|max:255',
            'name_en'            => 'nullable|string|max:255',
            'category_id'        => 'required|exists:categories,id',
            'parent_id'          => 'nullable|exists:products,id',
            'price'              => 'required|numeric|min:0',
            'discount_price'     => 'nullable|numeric|min:0',
            'stock'              => 'required|integer|min:0',
            'description'        => 'nullable|string',
            'description_en'     => 'nullable|string',
            'hatch_date'         => 'nullable|date',
            'chick_age_days'     => 'nullable|string|max:255',
            'average_weight'     => 'nullable|string|max:255',
            'product_attributes' => 'nullable|string',
            'images.*'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'video'        => 'nullable|file|mimetypes:video/mp4,video/webm|max:20480', // MB 20
            'remove_video' => 'nullable|boolean',
        ]);

        // Kutengeneza Slug ya kipekee wakati wa update (bila kujihusisha na yenyewe)
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $i = 1;
        while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
            $slug = $originalSlug . '-' . $i++;
        }
        $finalSlug = $slug;

        $product->update([
            'name'               => $request->name,
            'name_en'            => $request->name_en,
            'slug'               => $finalSlug,
            'category_id'        => $request->category_id,
            'parent_id'          => $request->parent_id,
            'price'              => $request->price,
            'discount_price'     => $request->discount_price,
            'stock'              => $request->stock,
            'description'        => $request->description,
            'description_en'     => $request->description_en,
            'hatch_date'         => $request->hatch_date,
            'chick_age_days'     => $request->chick_age_days,
            'average_weight'     => $request->average_weight,
            'product_attributes' => $request->product_attributes,
            'is_active'          => $request->has('is_active'),
            'free_delivery'      => $request->has('free_delivery'),
        ]);

        if ($request->hasFile('video')) {
            if ($product->video) {
                Storage::disk('public')->delete($product->video);
            }
            $product->update(['video' => $request->file('video')->store('products/videos', 'public')]);
        } elseif ($request->boolean('remove_video') && $product->video) {
            Storage::disk('public')->delete($product->video);
            $product->update(['video' => null]);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $path,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Bidhaa imesasishwa vizuri!');
    }

    public function show($id)
    {
        $product = Product::with(['category', 'images'])->findOrFail($id);
        abort_if($product->isVendorProduct(), 404);
        return view('admin.products.show', compact('product'));
    }

    public function duplicate($id)
    {
        
        $product = Product::findOrFail($id);
        abort_if($product->isVendorProduct(), 404);
        
        $newProduct = $product->replicate();
        $newProduct->video = null;
        $newProduct->parent_id = $product->parent_id ? $product->parent_id : $product->id;
        $newProduct->name = $product->name ;
        $newProduct->slug = Str::slug($newProduct->name) . '-' . time();
        
        $categories = Category::where('status', 'active')->get();

        return view('admin.products.create', [
            'product'    => $newProduct,
            'categories' => $categories,
            'mode'       => 'create'
        ]);
    }

    public function deleteImage(ProductImage $image)
    {
        $image->delete();
        return redirect()->back()->with('success', 'Picha imefutwa!');
    }
}