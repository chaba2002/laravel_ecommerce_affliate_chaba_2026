{{-- resources/views/checkout/failed.blade.php --}}
@extends('layouts.app')

@section('title', 'Order Imeshindwa')

@section('content')
<div class="max-w-lg mx-auto text-center py-20">
    <div class="w-24 h-24 bg-red-100 text-red-600 rounded-full mx-auto flex items-center justify-center text-5xl mb-8">
        ✕
    </div>
    
    <h1 class="text-4xl font-bold text-red-600 mb-4">Samahani</h1>
    <p class="text-xl text-gray-700">Kuna tatizo limetokea wakati wa kushughulikia order yako.</p>
    
    <div class="mt-12">
        <a href="{{ route('checkout') }}" 
           class="inline-block bg-gray-800 text-white px-10 py-4 rounded-2xl font-semibold">
            Jaribu Tena
        </a>
    </div>
</div>
@endsection