@extends('layouts.app')

@section('title', __('Matokeo ya Utafutaji') . ($query !== '' ? ': ' . $query : '') . ' - Leafellow')

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-6 py-6 sm:py-12">

    {{-- Header ya Matokeo --}}
    <div class="mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
            {{ __('Matokeo ya utafutaji wa:') }} <span class="text-green-600">"{{ $query }}"</span>
        </h1>
        @php $totalResults = (int) $products->total(); @endphp
        <p class="text-sm text-gray-500 mt-1">
            {{ trans_choice('Imepatikana bidhaa :count|Zimepatikana bidhaa :count', $totalResults, ['count' => $totalResults]) }}
        </p>

        <form action="{{ route('search') }}" method="GET" class="mt-4">
            <input type="hidden" name="q" value="{{ $query }}">
            <label class="inline-flex items-center gap-2 border rounded-xl px-4 py-2 cursor-pointer bg-white">
                <input type="checkbox" name="free_delivery" value="1"
                       {{ $freeDelivery ? 'checked' : '' }} onchange="this.form.submit()">
                <i class="fas fa-shipping-fast text-green-600"></i>
                <span class="text-sm font-medium">{{ __('Usafirishaji wa bure tu') }}</span>
            </label>
        </form>
    </div>

    {{-- Orodha ya Bidhaa --}}
    @if($products->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">
            @foreach($products as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8 sm:mt-10">
            {{ $products->appends(['q' => $query])->links() }}
        </div>
    @else
        {{-- Hakuna Matokeo --}}
        <div class="text-center py-16 bg-white rounded-2xl border border-gray-100 shadow-sm my-6">
            <div class="w-20 h-20 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
                <i class="fas fa-search-minus"></i>
            </div>
            <h2 class="text-xl font-semibold text-gray-700 mb-2">{{ __('Samahani, hakuna bidhaa iliyopatikana!') }}</h2>
            <p class="text-gray-500 text-sm max-w-md mx-auto mb-6">
                {{ __('Jaribu kutafuta kwa kutumia jina jingine au angalia kama umeandika neno kwa usahihi.') }}
            </p>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 bg-green-600 text-white px-6 py-2.5 rounded-xl font-medium text-sm hover:bg-green-700 transition">
                <i class="fas fa-shopping-bag"></i> {{ __('Tazama Bidhaa Zote') }}
            </a>
        </div>
    @endif

</div>
@endsection
