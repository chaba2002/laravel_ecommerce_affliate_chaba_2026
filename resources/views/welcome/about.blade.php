{{-- resources/views/welcome/about.blade.php --}}
@extends('layouts.app')

@section('title', 'Kuhusu Sisi - Leafellow')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-16">
    <h1 class="text-4xl font-bold text-center mb-10">Kuhusu Leafellow</h1>
    
    <div class="prose prose-lg max-w-none">
        <p class="text-lg leading-relaxed">
            Leafellow ni jukwaa la kisasa la kuuza bidhaa za kuku, mayai na vifaranga moja kwa moja kutoka kwa wafugaji.
            Tunakusaidia kupata bidhaa safi na bei nafuu huku ukiwawezesha wafugaji kupata soko moja kwa moja.
        </p>
        
        <h2 class="text-2xl font-semibold mt-12 mb-4">Kwa Nini Upende Leafellow?</h2>
        <ul class="space-y-4 text-lg">
            <li class="flex items-start gap-3">
                <span class="text-green-600 text-2xl">✓</span>
                Bidhaa Bora na Safi
            </li>
            <li class="flex items-start gap-3">
                <span class="text-green-600 text-2xl">✓</span>
                Bei za Ushindani
            </li>
            <li class="flex items-start gap-3">
                <span class="text-green-600 text-2xl">✓</span>
                Affiliate Program - Pata Pesa kwa Kurejea Wateja
            </li>
            <li class="flex items-start gap-3">
                <span class="text-green-600 text-2xl">✓</span>
                Uwasilishaji wa Haraka
            </li>
        </ul>
    </div>
</div>
@endsection