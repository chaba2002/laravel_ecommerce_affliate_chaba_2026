@extends('layouts.app')

@section('title', __('Lipa Sasa') . ' - Order #' . $order->order_number)

@section('content')
@php
    $method = strtolower((string) ($order->payment_method ?? 'mpesa'));
    
    $preselected = match(true) {
        str_contains($method, 'voda') || str_contains($method, 'mpesa') || str_contains($method, 'm-pesa') => 'Mpesa',
        str_contains($method, 'tigo') || str_contains($method, 'yas') || str_contains($method, 'mix') => 'Tigo',
        str_contains($method, 'airtel') => 'Airtel',
        str_contains($method, 'halo') => 'Halopesa',
        default => 'Mpesa',
    };

    $prefillPhone = $order->phone ?? (auth()->check() ? auth()->user()->phone : '');
@endphp

<div class="max-w-2xl mx-auto px-4 py-10">
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
        
        <!-- Header -->
        <div class="bg-slate-900 text-white p-8 text-center">
            <span class="inline-block bg-blue-600/30 text-blue-300 text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full mb-3">
                {{ __('ClickPesa Checkout') }}
            </span>
            <h1 class="text-2xl font-bold">{{ __('Kamilisha Malipo Ya Order') }} #{{ $order->order_number }}</h1>
            
            <!-- Mchanganuo wa Malipo -->
            <div class="mt-6 bg-slate-800/80 rounded-2xl p-4 text-sm max-w-md mx-auto space-y-2">
                <div class="flex justify-between text-gray-300">
                    <span>{{ __('Subtotal (Bidhaa)') }}:</span>
                    <span>Tsh {{ number_format($order->subtotal) }}</span>
                </div>
                <div class="flex justify-between text-gray-300">
                    <span>{{ __('Gharama ya Usafiri') }}:</span>
                    <span>Tsh {{ number_format($order->delivery_fee) }}</span>
                </div>
                <hr class="border-gray-700">
                <div class="flex justify-between font-bold text-base text-white">
                    <span>{{ __('Jumla ya Malipo') }}:</span>
                    <span class="text-green-400">Tsh {{ number_format($order->total) }}</span>
                </div>
            </div>
        </div>

        <div class="p-8">
            <div id="alert-box" class="hidden mb-6 p-4 rounded-2xl text-sm font-medium"></div>

            <form id="clickpesa-form" class="space-y-6">
                @csrf

                <!-- 1. Chagua Mtandao wa Simu -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        1. {{ __('Chagua Mtandao wa Simu') }}:
                    </label>
                    <p class="text-xs text-gray-400 mb-4">{{ __('Tumejaza kile ulichochagua wakati wa checkout — unaweza kubadilisha ukitaka.') }}</p>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        
                        <!-- M-Pesa -->
                        <label class="cursor-pointer">
                            <input type="radio" name="provider" value="Mpesa" class="peer hidden" {{ $preselected === 'Mpesa' ? 'checked' : '' }}>
                            <div class="border-2 border-gray-200 peer-checked:border-red-600 peer-checked:bg-red-50 rounded-2xl p-4 text-center transition hover:border-gray-300">
                                <span class="block font-bold text-gray-800 peer-checked:text-red-600">M-Pesa</span>
                                <span class="text-xs text-gray-500">Vodacom</span>
                            </div>
                        </label>

                        <!-- Mix by Yas -->
                        <label class="cursor-pointer">
                            <input type="radio" name="provider" value="Tigo" class="peer hidden" {{ $preselected === 'Tigo' ? 'checked' : '' }}>
                            <div class="border-2 border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 rounded-2xl p-4 text-center transition hover:border-gray-300">
                                <span class="block font-bold text-gray-800 peer-checked:text-blue-600">Mix by Yas</span>
                                <span class="text-xs text-gray-500">Tigo / Yas</span>
                            </div>
                        </label>

                        <!-- Airtel Money -->
                        <label class="cursor-pointer">
                            <input type="radio" name="provider" value="Airtel" class="peer hidden" {{ $preselected === 'Airtel' ? 'checked' : '' }}>
                            <div class="border-2 border-gray-200 peer-checked:border-red-500 peer-checked:bg-red-50 rounded-2xl p-4 text-center transition hover:border-gray-300">
                                <span class="block font-bold text-gray-800 peer-checked:text-red-500">Airtel Money</span>
                                <span class="text-xs text-gray-500">Airtel</span>
                            </div>
                        </label>

                        <!-- HaloPesa -->
                        <label class="cursor-pointer">
                            <input type="radio" name="provider" value="Halopesa" class="peer hidden" {{ $preselected === 'Halopesa' ? 'checked' : '' }}>
                            <div class="border-2 border-gray-200 peer-checked:border-orange-500 peer-checked:bg-orange-50 rounded-2xl p-4 text-center transition hover:border-gray-300">
                                <span class="block font-bold text-gray-800 peer-checked:text-orange-500">HaloPesa</span>
                                <span class="text-xs text-gray-500">Halotel</span>
                            </div>
                        </label>

                    </div>
                </div>

                <!-- 2. Weka Namba ya Simu -->
                <div>
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                        2. {{ __('Namba ya Simu ya Kulipia') }}:
                    </label>
                    <div class="relative">
                        <input type="text" 
                               name="phone" 
                               id="phone" 
                               placeholder="{{ __('Mfano: 0712345678') }}" 
                               value="{{ old('phone', $prefillPhone) }}"
                               class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition text-gray-800 text-lg font-medium"
                               required>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">{{ __('Hakikisha simu ipo karibu ili kuweka PIN mara tu ombi linapofika.') }}</p>
                </div>

                <!-- Button ya Kutuma Request -->
                <button type="submit" 
                        id="submit-btn"
                        class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold py-4 rounded-2xl transition duration-200 shadow-lg shadow-blue-500/20 flex justify-center items-center gap-2">
                    <span id="btn-text">📱 {{ __('Tuma Ombi la Malipo') }}</span>
                    <span id="btn-spinner" class="hidden flex items-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        {{ __('Inatuma ombi...') }}
                    </span>
                </button>
            </form>

            <div class="mt-6 border-t pt-4 text-center">
                <p class="text-xs text-gray-400">
                    🔒 {{ __('Malipo yote yanalindwa kwa usalama kupitia ClickPesa Payment Gateway.') }}
                </p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentForm = document.getElementById('clickpesa-form');
    
    if (paymentForm) {
        paymentForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const submitBtn = document.getElementById('submit-btn');
            const btnText = document.getElementById('btn-text');
            const btnSpinner = document.getElementById('btn-spinner');
            const alertBox = document.getElementById('alert-box');

            submitBtn.disabled = true;
            btnText.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
            alertBox.classList.add('hidden');

            const formData = new FormData(form);

            fetch("{{ route('clickpesa.pay', $order->id) }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    throw new Error(data.message || 'Kuna tatizo limetokea. Jaribu tena.');
                }
                return data;
            })
            .then(data => {
                alertBox.className = "mb-6 p-4 rounded-2xl text-sm font-medium bg-green-100 border border-green-300 text-green-800";
                alertBox.innerHTML = "✅ " + (data.message || "Ombi limetumwa! Angalia simu yako uweke PIN.");
                alertBox.classList.remove('hidden');

                setTimeout(() => {
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    } else {
                        window.location.href = "{{ route('payment.success', $order->id) }}";
                    }
                }, 3000);
            })
            .catch(error => {
                alertBox.className = "mb-6 p-4 rounded-2xl text-sm font-medium bg-red-100 border border-red-300 text-red-800";
                alertBox.innerHTML = "❌ " + error.message;
                alertBox.classList.remove('hidden');
            })
            .finally(() => {
                submitBtn.disabled = false;
                btnText.classList.remove('hidden');
                btnSpinner.classList.add('hidden');
            });
        });
    }
});
</script>
@endsection