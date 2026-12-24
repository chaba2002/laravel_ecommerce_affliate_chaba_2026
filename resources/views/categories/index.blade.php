@extends('layouts.app')

@section('title', __('Kategoria Zote') . ' - Leafellow')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">

    <h1 class="text-4xl font-bold mb-10 text-center">{{ __('Kategoria Zote') }}</h1>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @forelse($categories as $category)
        @php $count = (int) ($category->products_count ?? 0); @endphp
        <a href="{{ route('categories.show', $category->slug) }}"
           class="group block bg-white rounded-2xl overflow-hidden shadow hover:shadow-xl transition-all duration-300">

            <div class="h-48 bg-gray-200 relative overflow-hidden">
                @if($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}"
                         alt="{{ $category->display_name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">

                    <div class="w-full h-full bg-gradient-to-br from-green-400 to-emerald-600 items-center justify-center hidden">
                        <i class="fas fa-tags text-6xl text-white opacity-75"></i>
                    </div>
                @else
                    <div class="w-full h-full bg-gradient-to-br from-green-400 to-emerald-600 flex items-center justify-center">
                        <i class="fas fa-tags text-6xl text-white opacity-75"></i>
                    </div>
                @endif
            </div>

            <div class="p-6">
                <h3 class="text-xl font-semibold mb-2 text-gray-800">{{ $category->display_name }}</h3>
                <p class="text-green-600 font-medium">
                    {{ trans_choice(':count Bidhaa|:count Bidhaa', $count, ['count' => $count]) }}
                </p>
                @if($category->display_description)
                    <p class="text-sm text-gray-500 mt-2 line-clamp-2">
                        {{ Str::limit($category->display_description, 80) }}
                    </p>
                @endif
            </div>
        </a>
        @empty
            <div class="col-span-full text-center py-20">
                <p class="text-gray-500 text-xl">{{ __('Hakuna kategoria bado.') }}</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
