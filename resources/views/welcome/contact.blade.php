@extends('layouts.app')

@section('title', __('Wasiliana Nasi'))

@section('content')
<div class="max-w-2xl mx-auto px-6 py-16">
    <h1 class="text-4xl font-bold text-center mb-10">{{ __('Wasiliana Nasi') }}</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-8">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contact') }}" method="POST" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-2">{{ __('Jina Kamili') }}</label>
            <input type="text" name="name" required
                   class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-green-500">
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">{{ __('Email') }}</label>
                <input type="email" name="email" required
                       class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">{{ __('Simu') }}</label>
                <input type="text" name="phone" required
                       class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-green-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">{{ __('Mada') }}</label>
            <input type="text" name="subject" required
                   class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">{{ __('Ujumbe') }}</label>
            <textarea name="message" rows="6" required
                      class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-green-500"></textarea>
        </div>

        <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-4 rounded-xl transition">
            {{ __('Tuma Ujumbe') }}
        </button>
    </form>
</div>
@endsection
