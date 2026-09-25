<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;
use App\Models\Setting;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        // 1. Chukua settings na kusafisha JSON za lugha (sw/en)
        $rawSettings = Setting::pluck('value', 'key')->toArray();
        $locale = app()->getLocale();
        $settings = [];

        foreach ($rawSettings as $key => $val) {
            $decoded = json_decode($val, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $settings[$key] = $decoded[$locale] ?? $decoded['sw'] ?? $decoded['en'] ?? $val;
            } else {
                $settings[$key] = $val;
            }
        }

        // Featured products (Zinazuia child kuonekana)
        $featuredProducts = Product::where('featured', true)
                                    ->where('is_active', true)
                                    ->whereNull('parent_id')
                                    ->with('category')
                                    ->limit(8)
                                    ->get();

        // Latest products (Zinazuia child kuonekana)
        $latestProducts = Product::where('is_active', true)
                                    ->whereNull('parent_id')
                                    ->with('category')
                                    ->latest()
                                    ->limit(12)
                                    ->get();

        // Categories
        $categories = Category::where('status', 'active')
                            ->limit(6)
                            ->get();

        // Banners / Sliders
        $banners = Banner::where('status', true)
                        ->orderBy('order')
                        ->get();

        return view('welcome.welcome', compact(
            'settings',
            'featuredProducts', 
            'latestProducts', 
            'categories', 
            'banners'
        ));
    }
}