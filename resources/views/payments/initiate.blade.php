@extends('layouts.app')

@section('title', __('Lipa Sasa') . ' - Order #' . $order->order_number)

@section('content')
@php
    $method = strtolower((string) ($order->payment_method ?? 'mpesa'));

    $preselected = match(true) {
        str_contains($method, 'tigo') || str_contains($method, 'yas') || str_contains($method, 'mix') => 'Tigo',
        str_contains($method, 'airtel') => 'Airtel',
        str_contains($method, 'halo') => 'Halopesa',
        default => 'Mpesa',
    };

    $prefillPhone = $order->phone ?? auth()->user()?->phone;

    // Majina kamili ya class ili Tailwind isiyaondoe
   $providers = [
    'Mpesa'    => ['M-Pesa', 'vodacom.png', 'peer-checked:border-red-600 peer-checked:bg-red-50'],
    'Tigo'     => ['Mix by Yas', 'mixx-by-yas.png', 'peer-checked:border-blue-600 peer-checked:bg-blue-50'],
    'Airtel'   => ['Airtel Money', 'airtel.png', 'peer-checked:border-red-500 peer-checked:bg-red-50'],
    'Halopesa' => ['HaloPesa', 'halopesa.png', 'peer-checked:border-orange-500 peer-checked:bg-orange-50'],
];

$preselected = in_array($preselected, $enabledProviders) ? $preselected : $enabledProviders[0];
@endphp

<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold mb-6">{{ __('Kamilisha Malipo Ya Oda') }} #{{ $order->order_number }}</h1>

    <div id="alert-box" role="alert" class="hidden mb-6 p-4 rounded-2xl text-sm font-medium"></div>

    <form id="clickpesa-form" class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">
        @csrf

        {{-- Muhtasari na usafiri: juu kwenye simu, kulia kwenye kompyuta --}}
        <div class="lg:col-span-2 lg:order-2 bg-slate-900 text-white rounded-3xl p-6 space-y-4">
            <h2 class="text-lg font-semibold">{{ __('Muhtasari wa Oda') }}</h2>

            @if(Route::has('payment.shipping'))
                <label class="flex items-center gap-3 bg-slate-800 rounded-xl p-4 cursor-pointer">
                    <input type="checkbox" id="needs_shipping" class="h-5 w-5 rounded"
                           {{ $order->delivery_fee > 0 ? 'checked' : '' }}>
                    <span class="font-medium">{{ __('Nahitaji usafiri') }}</span>
                </label>
            @endif

            <div class="flex justify-between text-gray-300">
                <span>{{ __('Bidhaa') }}</span>
                <span>Tsh {{ number_format($order->subtotal) }}</span>
            </div>
            <div class="flex justify-between text-gray-300">
                <span>{{ __('Usafiri') }}</span>
                <span id="fee">Tsh {{ number_format($order->delivery_fee) }}</span>
            </div>
            <hr class="border-gray-700">
            <div class="flex justify-between font-bold text-lg">
                <span>{{ __('Jumla') }}</span>
                <span id="total" class="text-green-400">Tsh {{ number_format($order->total) }}</span>
            </div>
        </div>

        {{-- Simu na mtandao --}}
        <div class="lg:col-span-3 lg:order-1 bg-white rounded-3xl shadow-xl border border-gray-100 p-6 space-y-6">
            <div>
                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">{{ __('Namba ya Simu ya Malipo') }}</label>
                <input type="tel" name="phone" id="phone" required placeholder="0712345678"
                       value="{{ old('phone', $prefillPhone) }}"
                       class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl text-lg">
            </div>

            <fieldset>
                <legend class="text-sm font-semibold text-gray-700 mb-2">{{ __('Chagua Mtandao wa Simu') }}</legend>
                <div class="grid grid-cols-2 gap-3">
                    @foreach($providers as $value => [$label, $image, $classes])
                        @continue(!in_array($value, $enabledProviders))
                        <label class="cursor-pointer">
                            <input type="radio" name="provider" value="{{ $value }}" class="peer sr-only" {{ $preselected === $value ? 'checked' : '' }}>
                            <div class="h-full border-2 border-gray-200 rounded-2xl p-3 flex flex-col items-center gap-2 peer-focus-visible:ring-2 {{ $classes }}">
                                <img src="{{ asset('images/payments/' . $image) }}" alt="" class="h-12 w-full object-contain">
                                <span class="text-sm font-bold text-gray-800">{{ $label }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <button type="submit" id="submit-btn"
                    class="w-full bg-green-600 hover:bg-green-700 disabled:opacity-60 text-white font-bold py-4 rounded-2xl text-lg">
                {{ __('Lipa Sasa') }}
            </button>

            <p class="text-xs text-gray-500 text-center">{{ __('Utapokea ombi la kuweka PIN kwenye simu yako.') }}</p>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('clickpesa-form');
    const btn = document.getElementById('submit-btn');
    const ship = document.getElementById('needs_shipping');
    const alertBox = document.getElementById('alert-box');
    const headers = { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' };
    const money = n => 'Tsh ' + Number(n).toLocaleString('en-US');

    function lock(state) {
        btn.disabled = state;
        if (ship) ship.disabled = state;
    }

    function showAlert(message, ok) {
        alertBox.className = 'mb-6 p-4 rounded-2xl text-sm font-medium ' + (ok ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800');
        alertBox.textContent = message;
    }

    @if(Route::has('payment.shipping'))
    ship.addEventListener('change', async () => {
        lock(true);
        try {
            const res = await fetch("{{ route('payment.shipping', $order->id) }}", {
                method: 'POST',
                headers: { ...headers, 'Content-Type': 'application/json' },
                body: JSON.stringify({ needs_shipping: ship.checked })
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message);
            document.getElementById('fee').textContent = money(data.delivery_fee);
            document.getElementById('total').textContent = money(data.total);
        } catch (e) {
            ship.checked = !ship.checked;
            showAlert('Imeshindikana kukokotoa usafiri. Jaribu tena.', false);
        } finally {
            lock(false);
        }
    });
    @endif

    form.addEventListener('submit', async e => {
        e.preventDefault();
        const body = new FormData(form);
        lock(true);
        btn.textContent = 'Inatuma ombi...';
        try {
            const res = await fetch("{{ route('clickpesa.pay', $order->id) }}", { method: 'POST', headers, body });
            const data = await res.json();
            if (!res.ok) throw new Error(res.status + ': ' + data.message);
            showAlert(data.message || 'Ombi limetumwa! Angalia simu yako uweke PIN.', true);
            // Kitufe kinabaki kimefungwa ili mteja asilipe mara mbili
            setTimeout(() => {
                window.location.href = data.redirect_url || "{{ route('payment.success', $order->id) }}";
            }, 3000);
        } catch (err) {
            showAlert('Usafiri umeshindikana. ' + err.message, false);
            btn.textContent = 'Lipa Sasa';
            lock(false);
        }
    });
});
</script>
@endsection