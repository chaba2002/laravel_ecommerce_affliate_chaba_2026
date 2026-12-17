<div class="bg-white rounded-2xl shadow p-8 sticky top-8">
    <h3 class="font-semibold text-xl mb-6">{{ __('Maelezo Ya Manunuzi') }}</h3>

    <div class="space-y-4">
        @foreach($cart->items as $item)
            <div class="flex justify-between text-sm">
                <span>{{ $item->product->name }} (x{{ $item->quantity }})</span>
                <span>Tsh {{ number_format($item->quantity * $item->price) }}</span>
            </div>
        @endforeach

        <hr>

        <div class="flex justify-between text-lg font-bold">
            <span>{{ __('Jumla ya Bidhaa') }}</span>
            <span class="text-green-600">Tsh {{ number_format($cart->items->sum(fn($i) => $i->quantity * $i->price)) }}</span>
        </div>
        <p class="text-xs text-gray-500">{{ __('Ukihitaji usafiri, utauchagua kwenye ukurasa wa malipo.') }}</p>
    </div>
</div>