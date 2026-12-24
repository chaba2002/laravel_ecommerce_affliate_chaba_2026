@extends('layouts.app')

@section('title', __('Hongera!'))

@section('content')
<div class="max-w-md mx-auto text-center py-16 px-4">
    <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full mx-auto flex items-center justify-center text-4xl mb-6 shadow-sm">
        ✓
    </div>
    
    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ __('Hongera!') }}</h1>
    <p class="text-lg text-gray-600 mb-6">{{ __('Tumepokea order, jaza PIN kuthibitisha malipo kwa simu.') }}</p>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-8">
        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">{{ __('Namba ya Order') }}</p>
        <p class="text-2xl font-mono font-bold text-green-600">#{{ $order->order_number }}</p>
    </div>

    <a href="{{ route('home') }}" 
       class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold px-8 py-3.5 rounded-xl transition">
        {{ __('Rudi Nyumbani') }}
    </a>
</div>
@endsection
