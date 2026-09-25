{{-- resources/views/profile/password.blade.php --}}
@extends('adminlte::page')

@section('title', 'Badilisha Nenosiri')

@section('content')
<div class="max-w-md mx-auto px-6 py-12">
    <h1 class="text-3xl font-bold mb-8 text-center">Badilisha Nenosiri</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow p-8">
        <form action="{{ route('profile.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Nenosiri la Sasa</label>
                    <input type="password" name="current_password" required
                           class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Nenosiri Jipya</label>
                    <input type="password" name="password" required
                           class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:border-green-500">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Rudia Nenosiri Jipya</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:border-green-500">
                </div>
            </div>

            <button type="submit" 
                    class="mt-10 w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl font-semibold transition">
                Badilisha Nenosiri
            </button>
        </form>
    </div>

    <div class="text-center mt-6">
        <a href="{{ route('profile.edit') }}" class="text-gray-500 hover:text-gray-700">← Rudi kwenye Profile</a>
    </div>
</div>
@endsection