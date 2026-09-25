@extends('layouts.app')

@section('title', 'Bidhaa Zote - Leafellow')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold">Bidhaa Zote</h1>
        
        <div class="flex gap-4">
            <select id="category-filter" class="border rounded-xl px-4 py-2 cursor-pointer">
                <option value="">Kategoria Zote</option>
                @foreach($categories ?? [] as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->display_name ?? $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            @include('components.product-card', ['product' => $product])
        @empty
            <p class="col-span-full text-center text-gray-500 py-12">Hakuna bidhaa katika kategoria hii kwa sasa.</p>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>

<script>
    document.getElementById('category-filter').addEventListener('change', function() {
        let categoryId = this.value;
        let url = new URL(window.location.href);

        if (categoryId) {
            url.searchParams.set('category_id', categoryId);
        } else {
            url.searchParams.delete('category_id');
        }

        // Elekeza ukurasa kwenye URL mpya yenye query string
        window.location.href = url.toString();
    });
</script>
@endsection