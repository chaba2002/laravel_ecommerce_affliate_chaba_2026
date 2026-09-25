{{-- resources/views/welcome/search.blade.php --}}
@extends('layouts.app')

@section('title', 'Matokeo ya Utafutaji')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-bold mb-2">Matokeo ya: <span class="text-green-600">"{{ $query ?? '' }}"</span></h1>
    
    @if($products->count() > 0)
        <p class="text-gray-600 mb-8">{{ $products->total() }} bidhaa zimepatikana</p>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>

        {{ $products->links() }}
    @else
        <div class="text-center py-20">
            <h3 class="text-2xl font-semibold text-gray-500">Hakuna bidhaa inayolingana na utafutaji wako.</h3>
        </div>
    @endif
</div>
@endsection