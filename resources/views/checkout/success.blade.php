{{-- resources/views/checkout/success.blade.php --}}
@extends('layouts.app')

@section('title', __('Order Imefanikiwa!'))

@section('content')
<div class="max-w-lg mx-auto text-center py-20">
    <div class="w-24 h-24 bg-green-100 text-green-600 rounded-full mx-auto flex items-center justify-center text-5xl mb-8">
        ✓
    </div>
    
    <h1 class="text-4xl font-bold text-green-600 mb-4">{{ __('Hongera!') }}</h1>
    <p class="text-2xl text-gray-700">{{ __('Order yako imepokelewa vizuri.') }}</p>
    
    <div class="bg-white rounded-2xl shadow p-8 my-10">
        <p class="text-sm text-gray-500">{{ __('Namba ya Order') }}</p>
        <p class="text-3xl font-mono font-bold text-green-600">{{ $order->order_number }}</p>
    </div>

    <p class="text-gray-600 mb-8">{{ __('Tumekutumia maelezo kwa simu yako. Utapata update ya malipo na uwasilishaji.') }}</p>

    <a href="{{ route('dashboard') }}" 
       class="inline-block bg-green-600 text-white px-10 py-4 rounded-2xl font-semibold">
        {{ __('Angalia Dashboard') }}
    </a>
</div>
@endsection