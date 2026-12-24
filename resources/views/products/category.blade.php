@extends('layouts.app')

@section('title', ($category->display_name ?? $category->name ?? __('Kategoria')) . ' - Leafellow')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="mb-10">
        <h1 class="text-4xl font-bold">{{ $category->display_name ?? $category->name ?? __('Kategoria') }}</h1>
        @if($category->description)
            <p class="text-gray-600 mt-3">{{ $category->description }}</p>
        @endif
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            @include('components.product-card', ['product' => $product])
        @empty
            <p class="col-span-full text-center py-20 text-gray-500">{{ __('Hakuna bidhaa katika kategoria hii kwa sasa.') }}</p>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $products->links() }}
    </div>
</div>
@endsection
