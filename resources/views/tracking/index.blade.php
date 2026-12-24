@extends('layouts.app')

@section('title', __('Fuatilia Mizigo Yako') . ' - Leafellow')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-bold mb-2">{{ __('Fuatilia Mizigo Yako') }}</h1>
    <p class="text-gray-500 mb-8">
        {{ __('Weka namba ya simu uliyotumia kununua, au namba ya oda (mfano: ORD-ABC12345), uone mizigo yako.') }}
    </p>

    <form action="{{ route('tracking.search') }}" method="POST" class="bg-white rounded-2xl shadow p-6 mb-8">
        @csrf
        <label class="block text-sm font-medium mb-2">{{ __('Namba ya Simu au Namba ya Oda') }}</label>
        <div class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="query" value="{{ old('query', $query ?? '') }}" required
                   placeholder="{{ __('07XXXXXXXX au ORD-XXXXXXXX') }}"
                   class="flex-1 border rounded-2xl px-4 py-3 focus:outline-none focus:border-green-500">
            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-2xl font-semibold transition">
                <i class="fas fa-search mr-1"></i> {{ __('Tafuta') }}
            </button>
        </div>
        @error('query')
            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
        @enderror
    </form>

    @if(!is_null($orders))
        @php
            $labels = [
                'pending'    => ['Imepokelewa', 'bg-yellow-100 text-yellow-700'],
                'confirmed'  => ['Imethibitishwa', 'bg-yellow-100 text-yellow-700'],
                'processing' => ['Inaandaliwa', 'bg-blue-100 text-blue-700'],
                'shipped'    => ['Njiani', 'bg-indigo-100 text-indigo-700'],
                'delivered'  => ['Imefikishwa', 'bg-green-100 text-green-700'],
                'cancelled'  => ['Imeghairiwa', 'bg-red-100 text-red-700'],
            ];
        @endphp

        @if($orders->isEmpty())
            <div class="bg-white rounded-2xl shadow p-8 text-center text-gray-400">
                {{ __('Hakuna oda iliyopatikana kwa namba hii.') }}
            </div>
        @else
            <div class="space-y-4">
                @foreach($orders as $order)
                    @php [$label, $classes] = $labels[$order->order_status] ?? [ucfirst($order->order_status), 'bg-gray-100 text-gray-700']; @endphp
                    <div class="bg-white rounded-2xl shadow p-5 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold">{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $order->created_at->format('d M Y, H:i') }} &middot; Tsh {{ number_format($order->total) }}
                            </p>
                            <span class="inline-block mt-2 text-xs px-2 py-1 rounded-full {{ $classes }}">
                                {{ __($label) }}
                            </span>
                        </div>
                        <a href="{{ route('tracking.show', $order->order_number) }}"
                           class="bg-green-600 hover:bg-green-700 text-white text-sm px-4 py-2 rounded-xl font-medium transition whitespace-nowrap">
                            <i class="fas fa-map-marker-alt mr-1"></i> {{ __('Fuatilia') }}
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
</div>
@endsection
