<div class="bg-white rounded-2xl shadow p-8 sticky top-8">
    <h3 class="font-semibold text-xl mb-6">{{ __('Maelezo Ya Manunuzi') }}</h3>
    
    <div class="space-y-4">
        @php
            $subtotal = $cart->items->sum(fn($i) => $i->quantity * $i->price);
            $defaultShippingFee = 0; 
        @endphp

        @foreach($cart->items as $item)
        <div class="flex justify-between text-sm">
            <span>{{ $item->product->name }} (x{{ $item->quantity }})</span>
            <span>Tsh {{ number_format($item->quantity * $item->price) }}</span>
        </div>
        @endforeach

        <hr class="my-4">

        {{-- Option ya Kuongeza Usafirishaji --}}
        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" id="needs_shipping_checkbox" name="needs_shipping" value="1" {{ old('needs_shipping', 1) ? 'checked' : '' }} class="w-5 h-5 mt-0.5 text-green-600 rounded focus:ring-green-500" onchange="updateSummaryTotals()">
                <div>
                    <span class="font-semibold text-sm block text-gray-800">{{ __('Nahitaji Usafirishaji') }}</span>
                    <span class="text-xs text-gray-500 block mt-0.5">{{ __('Ukiacha bila kuweka tick, utachukua mzigo mwenyewe.') }}</span>
                </div>
            </label>
        </div>

        <div class="flex justify-between pt-2">
            <span class="text-gray-600">{{ __('Subtotal') }}</span>
            <span class="font-medium">Tsh <span id="summary-subtotal" data-value="{{ $subtotal }}">{{ number_format($subtotal) }}</span></span>
        </div>

        <div class="flex justify-between">
            <span class="text-gray-600">{{ __('Gharama ya Usafirishaji') }}</span>
            <span class="font-medium">Tsh <span id="summary-delivery-fee" data-base-fee="{{ $defaultShippingFee }}">{{ number_format($defaultShippingFee) }}</span></span>
        </div>

        <hr>

        <div class="flex justify-between text-lg font-bold">
            <span>{{ __('Jumla ya Malipo') }}</span>
            <span class="text-green-600">Tsh <span id="summary-total">{{ number_format($subtotal + $defaultShippingFee) }}</span></span>
        </div>
    </div>
</div>