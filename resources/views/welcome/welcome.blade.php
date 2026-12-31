{{-- resources/views/welcome/welcome.blade.php --}}
@extends('layouts.app')
@section('title', 'Karibu - ' . ($settings['site_name'] ?? 'Leafellow'))

@php
    if (!function_exists('parseTrans')) {
        function parseTrans($value, $default = '') {
            if (empty($value)) return $default;
            if (is_array($value)) {
                return $value[app()->getLocale()] ?? $value['sw'] ?? $value['en'] ?? $default;
            }
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded[app()->getLocale()] ?? $decoded['sw'] ?? $decoded['en'] ?? $default;
            }
            return $value;
        }
    }
@endphp

@section('styles')
<style>
    :root {
        --hero-from: {{ $settings['hero_color_from'] ?? '#16a34a' }};
        --hero-to:   {{ $settings['hero_color_to']   ?? '#059669' }};
    }
    .hero-gradient {
        background: linear-gradient(to right, var(--hero-from), var(--hero-to));
    }
</style>
@endsection

@section('content')
<div class="min-h-screen">

    {{-- Hero Section --}}
    <section class="hero-gradient text-white py-20">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-5xl font-bold mb-4">
                {{ parseTrans($settings['hero_title'] ?? null, __('Fresh Eggs, Healthy Chicken & Chicks')) }}
            </h1>
            <p class="text-xl mb-8">
                {{ parseTrans($settings['hero_subtitle'] ?? null, __('Nunua bidhaa bora za kuku na mayai moja kwa moja kutoka kwa wafugaji')) }}
            </p>
            <a href="{{ route('products.index') }}"
               class="inline-block px-8 py-4 rounded-xl font-semibold text-lg transition"
               style="background-color: {{ $settings['hero_btn_bg'] ?? '#ffffff' }};
                      color: {{ $settings['hero_btn_text'] ?? '#15803d' }};">
                {{ parseTrans($settings['hero_btn_label'] ?? null, __('Nunua Sasa')) }}
            </a>
        </div>
    </section>

    {{-- Banners --}}
{{-- Banners Section --}}
    @if(isset($banners) && $banners->count())
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="space-y-4">
            @foreach($banners as $banner)
                @if($banner->link)
                    <a href="{{ $banner->link }}" target="_blank" class="block overflow-hidden rounded-2xl shadow-lg">
                @endif
                
                <div class="w-full h-48 md:h-80 overflow-hidden rounded-2xl shadow-lg bg-gray-100">
                    <img src="{{ asset('storage/' . $banner->image) }}"
                         alt="{{ parseTrans($banner->title) }}"
                         class="w-full h-full object-cover object-center transform hover:scale-105 transition-transform duration-500">
                </div>

                @if($banner->link)
                    </a>
                @endif
            @endforeach
        </div>
    </div>
    @endif

    {{-- Categories Section --}}
    <section class="max-w-7xl mx-auto px-6 py-12">
        <h2 class="text-3xl font-bold mb-8">
            {{ parseTrans($settings['categories_title'] ?? null, __('Kategoria')) }}
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($categories ?? [] as $category)
            <a href="{{ route('categories.show', $category->slug) }}"
               class="group bg-white rounded-2xl shadow hover:shadow-xl transition-all duration-300 overflow-hidden">
                {{-- Category Image --}}
                <div class="relative h-40 bg-gray-100 overflow-hidden">
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}"
                             alt="{{ $category->display_name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-green-50 to-emerald-100">
                            <i class="fas fa-tag text-green-400 text-4xl"></i>
                        </div>
                    @endif
                    {{-- Product count badge --}}
                    @if($category->products_count ?? false)
                    <div class="absolute bottom-2 right-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded-full">
                        {{ $category->products_count }} {{ __('bidhaa') }}
                    </div>
                    @endif
                </div>
                {{-- Category Name --}}
                <div class="p-4 text-center">
                    <h3 class="font-semibold text-gray-800 group-hover:text-green-600 transition-colors text-lg">
                        {{ $category->display_name }}
                    </h3>
                    @if($category->display_description)
                    <p class="text-sm text-gray-500 mt-1 line-clamp-1">{{ $category->display_description }}</p>
                    @endif
                </div>
            </a>
            @empty
            <p class="col-span-full text-center text-gray-400 py-8">{{ __('Hakuna kategoria bado.') }}</p>
            @endforelse
        </div>
    </section>

    {{-- Latest Products --}}
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold">
        {{ app()->getLocale() == 'en'
            ? (parseTrans($settings['latest_title_en'] ?? null) ?: 'New Products')
            : (parseTrans($settings['latest_title'] ?? null) ?: 'Bidhaa Mpya') }}
    </h2>
    <a href="{{ route('products.index') }}"
       class="text-green-600 hover:text-green-700 font-medium text-sm">
        {{ app()->getLocale() == 'en' ? 'View All' : 'Ona Zote' }} <i class="fas fa-arrow-right ml-1"></i>
    </a>
</div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($latestProducts ?? [] as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

</div>
@endsection