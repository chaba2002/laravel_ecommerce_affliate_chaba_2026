{{-- resources/views/profile/edit.blade.php --}}
@extends('adminlte::page')

@section('title', 'Edit Profile - Leafellow')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-bold mb-8">Edit Profile</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow p-8">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Jina Kamili</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Simu</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                           class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Picha ya Profile</label>
                    <input type="file" name="avatar" accept="image/*"
                           class="w-full border rounded-xl px-4 py-3">
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium mb-2">Anwani</label>
                <textarea name="address" rows="3" class="w-full border rounded-xl px-4 py-3">{{ old('address', $user->address) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Mkoa</label>
                    <input type="text" name="region" value="{{ old('region', $user->region) }}"
                           class="w-full border rounded-xl px-4 py-3">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Wilaya</label>
                    <input type="text" name="district" value="{{ old('district', $user->district) }}"
                           class="w-full border rounded-xl px-4 py-3">
                </div>
            </div>

            <button type="submit" 
                    class="mt-10 w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl font-semibold transition">
                Sasisha Profile
            </button>
        </form>
    </div>

    <div class="mt-8 text-center">
        <a href="{{ route('profile.password.update') }}" class="text-blue-600 hover:underline">
            Badilisha Nenosiri
        </a>
    </div>
</div>
@endsection