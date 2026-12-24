@extends('layouts.app')

@section('title', __('Fuatilia Mzigo') . ' - Leafellow')

@section('content')
<!-- Leaflet CSS/JS kutoka CDN (hauhitaji API key) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>

<div class="max-w-4xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-bold mb-2">{{ __('Fuatilia Mzigo Wako') }}</h1>
    <p class="text-gray-500 mb-8">{{ __('Oda Namba') }}: <span class="font-semibold">{{ $order->order_number }}</span></p>

    {{-- Status Timeline --}}
    @php
        $steps = ['pending' => 'Imepokelewa', 'processing' => 'Inaandaliwa', 'shipped' => 'Imesafirishwa', 'delivered' => 'Imefikishwa'];
        $stepKeys = array_keys($steps);
        $currentIndex = array_search($order->order_status, $stepKeys);
        $currentIndex = $currentIndex === false ? 0 : $currentIndex;
    @endphp

    <div class="flex items-center justify-between mb-10">
        @foreach($steps as $key => $label)
            @php $isDone = $loop->index <= $currentIndex; @endphp
            <div class="flex-1 text-center relative">
                <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center text-white text-sm font-bold
                            {{ $isDone ? 'bg-green-600' : 'bg-gray-300' }}">
                    @if($isDone) ✓ @else {{ $loop->iteration }} @endif
                </div>
                <p class="text-xs mt-2 {{ $isDone ? 'text-green-700 font-semibold' : 'text-gray-400' }}">{{ __($label) }}</p>
                @if(!$loop->last)
                    <div class="absolute top-4 left-1/2 w-full h-0.5 {{ $isDone ? 'bg-green-600' : 'bg-gray-300' }}" style="z-index:-1;"></div>
                @endif
            </div>
        @endforeach
    </div>

    {{-- Ramani --}}
    <div class="bg-white rounded-2xl shadow p-4 mb-6">
        @if($lastLocation)
            <div id="tracking-map" style="height: 400px; border-radius: 1rem;"></div>
            <p class="text-xs text-gray-500 mt-3">
                {{ __('Eneo la mwisho kujulikana') }}:
                {{ $lastLocation->note ? $lastLocation->note . ' — ' : '' }}
                {{ $lastLocation->created_at->diffForHumans() }}
            </p>
        @else
            <div class="text-center py-16 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <p>{{ __('Bado hakuna taarifa za eneo. Mzigo wako haujaanza safari.') }}</p>
            </div>
        @endif
    </div>

    {{-- Bidhaa za oda --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-lg font-semibold mb-4">{{ __('Bidhaa Zako') }}</h2>
        @foreach($order->items as $item)
            <div class="flex justify-between py-2 border-b last:border-0 text-sm">
                <span>{{ $item->product->name ?? __('Bidhaa') }} (x{{ $item->quantity }})</span>
                <span class="font-medium">Tsh {{ number_format($item->total) }}</span>
            </div>
        @endforeach
    </div>
</div>

@if($lastLocation)
<script>
document.addEventListener('DOMContentLoaded', function () {
    const map = L.map('tracking-map').setView([{{ $lastLocation->lat }}, {{ $lastLocation->lng }}], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(map);

    // Historia ya njia (polyline) ikiwa kuna ping zaidi ya moja
    const history = @json($locationHistory->map(fn($l) => [$l->lat, $l->lng]));

    if (history.length > 1) {
        L.polyline(history, { color: '#16a34a', weight: 4, opacity: 0.7 }).addTo(map);
    }

    // Pini ya eneo la mwisho
    const truckIcon = L.divIcon({
        html: '🚚',
        className: 'text-2xl',
        iconSize: [30, 30],
    });

    L.marker([{{ $lastLocation->lat }}, {{ $lastLocation->lng }}], { icon: truckIcon })
        .addTo(map)
        .bindPopup(@json($lastLocation->note ?? __('Mzigo wako uko hapa')))
        .openPopup();
});
</script>
@endif
@endsection
