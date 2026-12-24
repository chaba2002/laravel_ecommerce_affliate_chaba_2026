@extends('layouts.app')

@section('title', $category->display_name . ' - Leafellow')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">

    {{-- Category Header --}}
    <div class="flex items-center gap-6 mb-10">
        @if($category->image)
            <img src="{{ asset('storage/' . $category->image) }}"
                 alt="{{ $category->display_name }}"
                 class="w-20 h-20 rounded-2xl object-cover shadow"
                 onerror="this.style.display='none'">
        @endif
        <div>
            <div class="text-sm text-gray-400 mb-1">
                <a href="{{ route('categories.index') }}" class="hover:text-green-600">{{ __('Kategoria') }}</a>
                <span class="mx-2">›</span>
                {{ $category->display_name }}
            </div>
            <h1 class="text-4xl font-bold">{{ $category->display_name }}</h1>
            @if($category->display_description)
                <p class="text-gray-500 mt-1">{{ $category->display_description }}</p>
            @endif
            @php $total = (int) $products->total(); @endphp
            <p class="text-green-600 font-medium mt-1">
                {{ trans_choice(':count bidhaa inapatikana|:count bidhaa zinapatikana', $total, ['count' => $total]) }}
            </p>
        </div>
    </div>

    {{-- Products Grid --}}
    @if($products->count())
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-10">
            {{ $products->links() }}
        </div>
    @else
        <div class="text-center py-20">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <p class="text-xl text-gray-500">{{ __('Hakuna bidhaa katika kategoria hii bado.') }}</p>
            <a href="{{ route('products.index') }}"
               class="inline-block mt-6 bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700 transition">
                {{ __('Angalia Bidhaa Zote') }}
            </a>
        </div>
    @endif

</div>
@endsection
