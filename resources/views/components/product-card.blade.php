<div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col justify-between border border-gray-100">
    <div>
        {{-- Picha na Badges --}}
        <div class="relative h-36 sm:h-48 bg-gray-100 overflow-hidden">
            @if($product->images?->isNotEmpty())
                <img 
                    src="{{ Storage::url($product->images->first()->image) }}" 
                    alt="{{ $product->display_name ?? $product->name }}"
                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                    onerror="this.src='{{ asset('images/placeholder.jpg') }}'"
                >
            @else
                <div class="w-full h-full flex items-center justify-center">
                    <i class="fas fa-image text-gray-400 text-3xl"></i>
                </div>
            @endif

            {{-- 🌟 Video Badge --}}
                       {{-- Badges za juu-kushoto: Usafiri Bure + Video --}}
            <div class="absolute top-2 left-2 flex flex-col items-start gap-1 z-10">

                @if($product->free_delivery)
                    <span class="bg-green-600 text-white text-[10px] sm:text-xs font-semibold px-2 py-1 rounded-full flex items-center gap-1 shadow">
                        <i class="fas fa-shipping-fast text-[10px]"></i>
                        {{ app()->getLocale() == 'en' ? 'Free Delivery' : 'Usafiri BURE' }}
                    </span>
                @elseif(($product->category->free_delivery_qty ?? 0) > 0)
                    <span class="bg-white/90 text-green-700 border border-green-200 text-[10px] sm:text-xs font-medium px-2 py-1 rounded-full flex items-center gap-1 shadow-sm">
                        <i class="fas fa-shipping-fast text-[10px]"></i>
                        {{ app()->getLocale() == 'en'
                            ? 'Free delivery from ' . $product->category->free_delivery_qty
                            : 'Bure ukinunua ' . $product->category->free_delivery_qty . '+' }}
                    </span>
                @endif

                @if($product->video)
                    <a href="{{ route('products.show', $product->slug) }}#video"
                       title="{{ app()->getLocale() == 'en' ? 'Watch video' : 'Tazama video' }}"
                       class="bg-black/70 hover:bg-black text-white text-[10px] sm:text-xs px-2 py-1 rounded-full flex items-center gap-1 shadow transition">
                        <i class="fas fa-play text-[10px]"></i> Video
                    </a>
                @endif
            </div>

            {{-- Discount Badge --}}
            @if($product->discount_price && $product->discount_price < $product->price)
                <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-bold">
                    -{{ number_format(((($product->price - $product->discount_price) / $product->price) * 100)) }}%
                </div>
            @endif

            {{-- Stock Badge (Kama haipo au imebaki chache) --}}
            <div class="absolute bottom-2 left-2">
                @if($product->stock <= 0)
                    <span class="bg-red-600 text-white px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-bold shadow">
                        {{ app()->getLocale() == 'en' ? 'Out of Stock' : 'Haipo' }}
                    </span>
                @elseif($product->stock <= 5)
                    <span class="bg-yellow-500 text-white px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-bold shadow">
                        {{ app()->getLocale() == 'en' ? 'Low Stock' : 'Imebaki Chache' }}
                    </span>
                @endif
            </div>
        </div>

        {{-- Maelezo ya Bidhaa --}}
        <div class="p-2.5 sm:p-4">
            <h3 class="text-xs sm:text-base font-semibold text-gray-800 truncate hover:text-blue-600 mb-1" title="{{ $product->display_name ?? $product->name }}">
                {{ $product->display_name ?? (app()->getLocale() == 'en' ? ($product->name_en ?? $product->name) : $product->name) }}
            </h3>

            @if($product->category)
                <p class="text-[11px] sm:text-xs text-gray-500 mb-1.5 truncate">
                    {{ $product->category->display_name ?? (app()->getLocale() == 'en' ? ($product->category->name_en ?? $product->category->name) : $product->category->name) }}
                </p>
            @endif

           {{-- Kuonyesha Tarehe ya Kuanguliwa kwenye Kadi ya Bidhaa --}}
           {{-- Kuonyesha Tarehe ya Kuanguliwa kwenye Kadi ya Bidhaa --}}
            @if($product->hatch_date)
                <p class="text-[11px] sm:text-xs text-blue-600 font-medium mb-1.5">
                    <i class="fas fa-calendar-alt"></i>
                    {{ app()->getLocale() == 'en' ? 'Hatch date' : 'Tarehe ya vifaranga' }}:
                    {{ is_string($product->hatch_date) ? \Carbon\Carbon::parse($product->hatch_date)->format('Y-m-d') : $product->hatch_date->format('Y-m-d') }}
                </p>
            @endif

            @if($product->chick_age_days)
                <p class="text-[11px] sm:text-xs text-indigo-600 font-medium mb-1.5">
                    <i class="fas fa-clock"></i>
                    {{ app()->getLocale() == 'en' ? 'Age: ' . $product->chick_age_days . ' ' . ($product->chick_age_days == 1 ? 'day' : 'days') : 'Umri: siku ' . $product->chick_age_days }}
                </p>
            @endif


            @if($product->formatted_weight)
                <p class="text-[11px] sm:text-xs text-orange-600 font-medium mb-1.5">
                    <i class="fas fa-weight-hanging"></i> {{ app()->getLocale() == 'en' ? 'Weight' : 'Uzito' }}: {{ $product->formatted_weight }}
                </p>
            @endif

            {{-- Bei --}}
            <div class="flex flex-wrap items-baseline gap-1 mb-2">
                @if($product->discount_price && $product->discount_price < $product->price)
                    <span class="text-sm sm:text-lg font-bold text-red-600">
                        Tsh {{ number_format($product->discount_price, 0) }}
                    </span>
                    <span class="text-[10px] sm:text-xs line-through text-gray-400">
                        {{ number_format($product->price, 0) }}
                    </span>
                @else
                    <span class="text-sm sm:text-lg font-bold text-gray-800">
                        Tsh {{ number_format($product->price, 0) }}
                    </span>
                @endif
            </div>

            @if($product->display_description || $product->description)
                <p class="hidden sm:block text-xs text-gray-600 mb-3 line-clamp-2">
                    {{ $product->display_description ?? (app()->getLocale() == 'en' ? ($product->description_en ?? $product->description) : $product->description) }}
                </p>
            @endif
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="p-2.5 sm:p-4 pt-0">
        <div class="flex gap-1.5 sm:gap-2">
            <a href="{{ route('products.show', $product->slug) }}"
               class="flex-1 bg-gray-100 text-gray-700 hover:bg-blue-600 hover:text-white py-1.5 sm:py-2 px-2 rounded-lg text-center text-xs font-semibold transition-colors flex items-center justify-center gap-1">
                <i class="fas fa-eye text-xs"></i>
                <span class="hidden sm:inline">{{ app()->getLocale() == 'en' ? 'View' : 'Tazama' }}</span>
            </a>

            @if($product->stock > 0)
                <form action="{{ route('cart.add') }}" method="POST" class="flex-1 add-to-cart-form">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit"
                            class="w-full bg-green-600 text-white py-1.5 sm:py-2 px-2 rounded-lg text-xs font-semibold hover:bg-green-700 transition-colors flex items-center justify-center gap-1">
                        <i class="fas fa-shopping-cart text-xs"></i>
                        <span class="hidden sm:inline">{{ app()->getLocale() == 'en' ? 'Add to Cart' : 'Weka Kikapuni' }}</span>
                    </button>
                </form>
            @else
                <button class="flex-1 bg-gray-200 text-gray-400 py-1.5 sm:py-2 px-2 rounded-lg text-xs font-semibold cursor-not-allowed flex items-center justify-center gap-1" disabled>
                    <i class="fas fa-ban text-xs"></i>
                    <span class="hidden sm:inline">{{ app()->getLocale() == 'en' ? 'Out of stock' : 'Haipo' }}</span>
                </button>
            @endif
        </div>
    </div>
</div>