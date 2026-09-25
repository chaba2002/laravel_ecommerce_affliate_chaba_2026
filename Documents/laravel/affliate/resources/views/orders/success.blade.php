@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto text-center py-16">
    <div class="text-green-600 text-6xl mb-6">✓</div>
    <h1 class="text-4xl font-bold mb-4">Asante! Order Imefanikiwa</h1>
    <p class="text-xl mb-8">Namba ya Order yako ni: <strong>{{ $order->order_number }}</strong></p>

    @if(!auth()->check())
        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-8 mb-10">
            <h4 class="font-semibold text-yellow-800 mb-3">Jisajili ili uweze kufuatilia order yako</h4>
            <p class="text-yellow-700 mb-6">
                Jisajili kwa email yako ili uweze kuona historia yako yote ya manunuzi na kufuatilia maendeleo ya order.
            </p>
            <a href="{{ route('register') }}" class="btn btn-warning btn-lg">
                Jisajili Sasa (Inachukua sekunde 30)
            </a>
        </div>
    @endif

    <a href="{{ route('welcome') }}" class="btn btn-primary">
        Rudi Kununu Bidhaa Zaidi
    </a>
</div>
@endsection