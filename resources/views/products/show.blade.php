@extends('layouts.app')

@section('title', ($product->display_name ?? $product->name) . ' - Rode Poultry')

@section('meta')
    @php
        $productImg = ($product->images?->first()) ? Storage::url($product->images->first()->image) : asset('images/placeholder.jpg');
        $prodTitle = ($product->display_name ?? $product->name) . ' - Tsh ' . number_format($product->final_price);
        $prodDesc = Str::limit(strip_tags((string) ($product->display_description ?: $product->description)), 120)
        ?: 'Agiza ' . ($product->display_name ?? $product->name) . ' kutoka Rode Poultry Tanzania.';
        $prodImageUrl = $product->images?->first()
    ? \App\Support\OgImage::url($product->images->first()->image)
    : asset('images/placeholder.jpg');
    @endphp

    <meta name="description" content="{{ $prodDesc }}">
    <meta property="og:title" content="{{ $prodTitle }}">
    <meta property="og:description" content="{{ $prodDesc }}">
    <meta property="og:image" content="{{ $prodImageUrl }}">
    <meta property="og:url" content="{{ url()->full() }}">
    <meta property="og:type" content="product">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $prodTitle }}">
    <meta name="twitter:description" content="{{ $prodDesc }}">
    <meta name="twitter:image" content="{{ $prodImageUrl }}">
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

        <!-- Product Images & Video -->
        <div>
            <div class="bg-white rounded-2xl overflow-hidden shadow-lg">
                @if($product->images?->first())
                    <img src="{{ Storage::url($product->images->first()->image) }}"
                         alt="{{ $product->display_name ?? $product->name }}"
                         class="w-full h-[450px] object-cover">
                @else
                    <img src="{{ asset('images/placeholder.jpg') }}"
                         alt="{{ $product->display_name ?? $product->name }}"
                         class="w-full h-[450px] object-cover">
                @endif
            </div>

            @if($product->images && $product->images->count() > 1)
            <div class="grid grid-cols-4 gap-3 mt-4">
                @foreach($product->images as $image)
                <img src="{{ Storage::url($image->image) }}"
                     alt="{{ $product->display_name ?? $product->name }}"
                     class="rounded-xl cursor-pointer hover:ring-2 hover:ring-green-500 h-24 object-cover">
                @endforeach
            </div>
            @endif

            {{-- Video ya bidhaa --}}
            @if($product->video)
            <div class="mt-6 bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="fas fa-video text-green-600"></i> {{ __('Tazama Video ya Bidhaa') }}
                </h3>
                <video src="{{ Storage::url($product->video) }}"
                       controls playsinline preload="metadata"
                       @if($product->images?->first()) poster="{{ Storage::url($product->images->first()->image) }}" @endif
                       class="w-full rounded-xl shadow-inner bg-black max-h-[400px] object-contain">
                    {{ __('Kivinjari chako hakiwezi kucheza video hii.') }}
                </video>
            </div>
            @endif
        </div>

        <!-- Product Info -->
        <div>
            <h1 class="text-4xl font-bold mb-2">
                {{ $product->display_name ?? (app()->getLocale() == 'en' ? ($product->name_en ?? $product->name) : $product->name) }}
            </h1>

            <p class="text-green-600 text-2xl font-semibold mb-4">
                Tsh {{ number_format($product->final_price) }}
            </p>

            {{-- Chagua umri / batch nyingine --}}
            @php
                $mainProduct = $product->parent_id ? $product->parent : $product;
                $variants = $mainProduct ? $mainProduct->children : collect();
            @endphp

            @if($mainProduct && ($variants->count() > 0 || $mainProduct->id))
            <div class="mb-6 p-4 bg-gray-50 rounded-2xl border border-gray-200">
                <label class="block font-semibold text-gray-700 mb-2">{{ __('Chagua Umri / Tarehe Nyingine:') }}</label>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('products.show', $mainProduct->slug) }}"
                       class="px-4 py-2 rounded-xl text-sm font-medium border {{ $product->id == $mainProduct->id ? 'bg-green-600 text-white border-green-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100' }}">
                        @if($mainProduct->chick_age_days)
                            {{ __('Umri') }}: {{ trans_choice(':count Siku|:count Siku', (int) $mainProduct->chick_age_days, ['count' => (int) $mainProduct->chick_age_days]) }}
                        @else
                            {{ __('Kawaida') }}
                        @endif
                        (Tsh {{ number_format($mainProduct->final_price) }})
                    </a>

                    @foreach($variants as $variant)
                        <a href="{{ route('products.show', $variant->slug) }}"
                           class="px-4 py-2 rounded-xl text-sm font-medium border {{ $product->id == $variant->id ? 'bg-green-600 text-white border-green-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-green-50 hover:border-green-500 hover:text-green-700' }} transition">
                            @if($variant->chick_age_days)
                                {{ trans_choice(':count Siku|:count Siku', (int) $variant->chick_age_days, ['count' => (int) $variant->chick_age_days]) }}
                            @elseif($variant->hatch_date)
                                {{ $variant->hatch_date->format('d/m/Y') }}
                            @else
                                {{ __('Kundi jingine') }}
                            @endif
                            (Tsh {{ number_format($variant->final_price) }})
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Sifa za vifaranga --}}
            @if($product->hatch_date || $product->chick_age_days || $product->average_weight)
            <div class="flex flex-wrap gap-3 mb-6">
                @if(!empty($product->hatch_date))
                    <span class="bg-blue-50 text-blue-700 border border-blue-200 px-3 py-1 rounded-xl text-sm font-medium flex items-center gap-1.5">
                        <i class="fas fa-calendar-alt"></i> {{ __('Tarehe ya vifaranga') }}: {{ is_string($product->hatch_date) ? $product->hatch_date : $product->hatch_date->format('Y-m-d') }}
                    </span>
                @endif

                @if(!empty($product->chick_age_days))
                    <span class="bg-indigo-50 text-indigo-700 border border-indigo-200 px-3 py-1 rounded-xl text-sm font-medium flex items-center gap-1.5">
                        <i class="fas fa-clock"></i> {{ __('Umri') }}: {{ trans_choice(':count Siku|:count Siku', (int) $product->chick_age_days, ['count' => (int) $product->chick_age_days]) }}
                    </span>
                @endif

                @if(!empty($product->formatted_weight))
                    <span class="bg-orange-50 text-orange-700 border border-orange-200 px-3 py-1 rounded-xl text-sm font-medium flex items-center gap-1.5">
                        <i class="fas fa-weight-hanging"></i> {{ __('Uzito') }}: {{ $product->formatted_weight }}
                    </span>
                @endif
            </div>
            @endif

            <div class="prose mb-8 text-gray-700">
                {!! nl2br(e($product->display_description ?? (app()->getLocale() == 'en' ? ($product->description_en ?? $product->description) : $product->description))) !!}
            </div>

            <div class="flex items-center gap-4 mb-8">
                <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm">
                    {{ $product->category->display_name ?? $product->category->name ?? __('Jumla') }}
                </span>
                <span class="text-sm text-gray-600">
                    <i class="fas fa-box"></i> {{ __('Inapatikana') }}: <strong>{{ $product->stock }}</strong>
                </span>
            </div>

            <!-- Add to Cart Form -->
            <form action="{{ route('cart.add') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="flex items-center gap-4">
                    <label class="font-medium text-gray-700">{{ __('Kiasi') }}:</label>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                           class="w-24 border border-gray-300 rounded-xl px-4 py-3 text-center focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>

                <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl font-semibold text-lg transition flex items-center justify-center gap-2 shadow-lg shadow-green-600/20">
                    <i class="fas fa-cart-plus"></i>
                    {{ __('Ongeza Kwenye Kikapu') }}
                </button>
            </form>

            <!-- Related Products -->
            @if(isset($relatedProducts) && $relatedProducts->count())
            <div class="mt-12 border-t pt-8">
                <h3 class="font-semibold text-lg mb-4 text-gray-800">{{ __('Bidhaa Zinazohusiana') }}</h3>
                <div class="grid grid-cols-2 gap-4">
                    @foreach($relatedProducts as $related)
                        @include('components.product-card', ['product' => $related])
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
