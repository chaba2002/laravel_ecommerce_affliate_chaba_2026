@extends('layouts.app')

@section('title', __('Cart Yangu') . ' - Leafellow')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="text-4xl font-bold mb-8">{{ __('Cart Yangu') }}</h1>

    @if($cart && $cart->items->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow overflow-hidden">
                    @foreach($cart->items as $item)
                    <div class="flex flex-col sm:flex-row gap-6 p-6 border-b last:border-0 items-start sm:items-center">
                        <img src="{{ asset('storage/' . ($item->product->images->first()?->image ?? 'placeholder.jpg')) }}" 
                            alt="{{ $item->product->name }}"
                            class="w-24 h-24 object-cover rounded-xl">

                        <div class="flex-1">
                            <h3 class="font-semibold text-lg">{{ $item->product->display_name ?? $item->product->name }}</h3>
                            <p class="text-green-600 font-medium mb-2">
                                Tsh {{ number_format($item->price) }}
                            </p>
                            
                            {{-- Kuonyesha Taarifa za Umri na Tarehe ya Kuanguliwa --}}
                            <div class="flex flex-wrap gap-2 my-2">
                                @if(!empty($item->product->chick_age_days))
                                    <span class="inline-flex items-center gap-1 bg-indigo-50 text-indigo-700 border border-indigo-200 px-2.5 py-0.5 rounded-lg text-xs font-medium">
                                        <i class="fas fa-clock"></i> Umri: siku {{ $item->product->chick_age_days }}
                                    </span>
                                @endif

                                @if(!empty($item->product->hatch_date))
                                    <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-0.5 rounded-lg text-xs font-medium">
                                        <i class="fas fa-calendar-alt"></i> Siku ya vifaranga: {{ \Carbon\Carbon::parse($item->product->hatch_date)->format('d/m/Y') }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between mt-4">
                                <div class="flex items-center gap-3">
                                    <button onclick="changeQuantityByButton({{ $item->id }}, -1)" 
                                            class="w-8 h-8 border rounded-lg flex items-center justify-center hover:bg-gray-100 font-bold">-</button>
                                    
                                    <input type="number" 
                                           id="qty-input-{{ $item->id }}"
                                           value="{{ $item->quantity }}" 
                                           min="1" 
                                           max="100000"
                                           onchange="updateQuantityDirectly({{ $item->id }}, this.value)"
                                           class="w-20 text-center border rounded-lg py-1 font-medium focus:outline-none focus:ring-2 focus:ring-green-500 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                    
                                    <button onclick="changeQuantityByButton({{ $item->id }}, 1)" 
                                            class="w-8 h-8 border rounded-lg flex items-center justify-center hover:bg-gray-100 font-bold">+</button>
                                </div>
                                
                                <button onclick="removeItem({{ $item->id }})" 
                                        class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>

                        <div class="text-right sm:self-center">
                            <p class="font-semibold text-lg">
                                Tsh {{ number_format($item->quantity * $item->price) }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="bg-white rounded-2xl shadow p-8 sticky top-24">
                    <h3 class="font-semibold text-xl mb-6">{{ __('Muhtasari wa Cart') }}</h3>
                    
                    @php
                        $subtotal = $cart->items->sum(fn($i) => $i->quantity * $i->price);
                    @endphp

                    <div class="space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ __('Jumla ya Bidhaa') }}</span>
                            <span class="font-medium">Tsh {{ number_format($subtotal) }}</span>
                        </div>
                        
                        <hr>
                        <div class="flex justify-between text-lg font-bold">
                            <span>{{ __('Jumla') }}</span>
                            <span class="text-green-600">Tsh {{ number_format($subtotal) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" 
                       class="block text-center bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl mt-8 font-semibold text-lg transition">
                        {{ __('Endelea na Malipo') }}
                    </a>

                    <a href="{{ route('products.index') }}" 
                       class="block text-center text-gray-500 hover:text-gray-700 mt-4">
                        ← {{ __('Endelea Kununua') }}
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-24">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-6"></i>
            <h2 class="text-3xl font-semibold text-gray-500">{{ __('Cart yako ni tupu') }}</h2>
            <p class="text-gray-400 mt-3">{{ __('Anza kuongeza bidhaa zako') }}</p>
            <a href="{{ route('products.index') }}" 
               class="inline-block mt-8 bg-green-600 text-white px-8 py-4 rounded-2xl font-medium">
                {{ __('Angalia Bidhaa') }}
            </a>
        </div>
    @endif
</div>

<script>
function updateQuantityDirectly(itemId, newQty) {
    const qty = parseInt(newQty);
    
    if (isNaN(qty) || qty <= 0) {
        alert('Tafadhali weka idadi halali kuanzia 1');
        window.location.reload();
        return;
    }

    sendQuantityPayload(itemId, qty);
}

function changeQuantityByButton(itemId, change) {
    const inputField = document.getElementById(`qty-input-${itemId}`);
    let currentQty = parseInt(inputField.value) || 1;
    let newQty = currentQty + change;

    if (newQty <= 0) {
        if(confirm('Una uhakika unataka kuondoa bidhaa hii kwenye kikapu?')) {
            removeItem(itemId);
        } else {
            inputField.value = 1;
        }
        return;
    }

    inputField.value = newQty;
    sendQuantityPayload(itemId, newQty);
}

function sendQuantityPayload(itemId, quantity) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                || document.querySelector('input[name="_token"]')?.value 
                || '';

    fetch('/cart/update-quantity', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': token
        },
        body: JSON.stringify({
            item_id: itemId,
            quantity: quantity
        })
    })
    .then(async res => {
        const data = await res.json();

        if (!res.ok) {
            const errorMessage = data.message || 'Imeshindwa kubadili idadi.';
            alert(errorMessage);
            window.location.reload();
            return;
        }

        if (data.success) {
            const badge = document.getElementById('cart-count');
            if (badge) {
                badge.textContent = data.count;
                badge.style.display = data.count > 0 ? 'flex' : 'none';
            }
            window.location.reload();
        }
    })
    .catch(err => {
        console.error('Shida imetokea:', err);
        alert('Kutokea kosa la kiutendaji. Tafadhali refresh ukurasa na ujaribu tena.');
    });
}

function removeItem(id) {
    if(confirm('Una uhakika unataka kuondoa bidhaa hii?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/cart/remove/${id}`;
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value || '';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection