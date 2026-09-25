@extends('layouts.app')

@section('title', 'Anwani Zangu')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-12">

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Anwani Zangu</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        @forelse($addresses as $address)
        <div class="bg-white rounded-2xl shadow p-6 relative border-2 {{ $address->is_default ? 'border-green-500' : 'border-transparent' }}">

            @if($address->is_default)
                <span class="absolute top-4 right-4 bg-green-500 text-white text-xs px-3 py-1 rounded-full">
                    Kuu
                </span>
            @endif

            <div class="space-y-1 text-gray-700">
                <p><span class="font-medium">Mkoa:</span> {{ $address->region }}</p>
                <p><span class="font-medium">Wilaya:</span> {{ $address->district }}</p>
                <p><span class="font-medium">Kata:</span> {{ $address->ward }}</p>
                @if($address->street)
                    <p><span class="font-medium">Mtaa:</span> {{ $address->street }}</p>
                @endif
                @if($address->notes)
                    <p class="text-gray-500 text-sm mt-2">{{ $address->notes }}</p>
                @endif
            </div>

            <div class="flex gap-3 mt-5">
                @if(!$address->is_default)
                    <form action="{{ route('addresses.default', $address) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="text-sm text-green-600 hover:text-green-800 font-medium">
                            Weka Kuu
                        </button>
                    </form>
                @endif

                <form action="{{ route('addresses.destroy', $address) }}" method="POST"
                      onsubmit="return confirm('Futa anwani hii?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-500 hover:text-red-700">
                        Futa
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-2 text-center py-16 text-gray-400">
            <i class="fas fa-map-marker-alt text-5xl mb-4"></i>
            <p class="text-xl">Huna anwani bado</p>
        </div>
        @endforelse
    </div>

    {{-- Fomu ya Kuongeza Anwani --}}
    <div class="bg-white rounded-2xl shadow p-8">
        <h2 class="text-xl font-semibold mb-6">Ongeza Anwani Mpya</h2>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('addresses.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Mkoa <span class="text-red-500">*</span></label>
                    <input type="text" name="region"
                           value="{{ old('region') }}"
                           class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:border-green-500"
                           placeholder="Mfano: Dar es Salaam" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Wilaya <span class="text-red-500">*</span></label>
                    <input type="text" name="district"
                           value="{{ old('district') }}"
                           class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:border-green-500"
                           placeholder="Mfano: Kinondoni" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Kata <span class="text-red-500">*</span></label>
                    <input type="text" name="ward"
                           value="{{ old('ward') }}"
                           class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:border-green-500"
                           placeholder="Mfano: Mikocheni" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Mtaa</label>
                    <input type="text" name="street"
                           value="{{ old('street') }}"
                           class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:border-green-500"
                           placeholder="Mfano: Barabara ya Bagamoyo">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Maelezo Zaidi</label>
                    <textarea name="notes" rows="2"
                              class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:border-green-500"
                              placeholder="Mfano: Nyumba ya rangi ya bluu, karibu na msikiti">{{ old('notes') }}</textarea>
                </div>
            </div>

            <button type="submit"
                    class="mt-6 bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl font-medium transition">
                <i class="fas fa-plus mr-2"></i> Ongeza Anwani
            </button>
        </form>
    </div>

</div>
@endsection