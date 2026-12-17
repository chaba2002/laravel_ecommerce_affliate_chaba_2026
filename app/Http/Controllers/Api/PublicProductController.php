<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Str;

class PublicProductController extends Controller
{
    public function index()
    {
        $products = Product::query()
            ->with(['images' => fn ($q) => $q->orderBy('order'), 'category:id,name'])
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderByDesc('featured')
            ->orderBy('name')
            ->get()
            ->map(fn ($p) => [
                'id'             => $p->id,
                'name'           => $p->name,
                'slug'           => $p->slug,
                'category'       => $p->category?->name,
                'description'    => Str::limit(strip_tags((string) $p->description), 160),
                'price'          => (float) $p->price,
                'discount_price' => $p->discount_price ? (float) $p->discount_price : null,
                'unit'           => $p->unit,
                'in_stock'       => $p->stock > 0,
                'featured'       => (bool) $p->featured,
                'free_delivery'  => (bool) $p->free_delivery,
                'chick_age_days' => $p->chick_age_days,
                'average_weight' => $p->average_weight,
                'image_url' => ($img = $p->images->first())
                ? (Str::startsWith($img->image, ['http://', 'https://'])
                    ? $img->image
                    : asset('storage/'.ltrim(Str::after($img->image, 'storage/'), '/')))
                : null,
                'url'            => url('/products/'.$p->slug), // rekebisha kulingana na URL halisi ya duka
            ]);

        return response()->json(['data' => $products]);
    }
}