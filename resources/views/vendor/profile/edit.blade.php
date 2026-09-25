@extends('adminlte::page')

@section('title', 'Wasifu wa Duka')

@section('content_header')
    <h1>Wasifu na Mipangilio ya Duka</h1>
@stop

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Badilisha Taarifa za Duka Lako</h3>
    </div>

    <form action="{{ route('vendor.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Jina la Duka -->
            <div class="form-group">
                <label for="store_name">Jina la Duka (Store Name)</label>
                <input type="text" name="store_name" class="form-control" id="store_name" value="{{ old('store_name', $vendor->store_name ?? '') }}" required>
            </div>

            <!-- Maelezo ya Duka -->
            <div class="form-group">
                <label for="store_description">Maelezo Mafupi (Store Description)</label>
                <textarea name="store_description" class="form-control" id="store_description" rows="3">{{ old('store_description', $vendor->store_description ?? '') }}</textarea>
            </div>

            <!-- Namba ya Simu -->
            <div class="form-group">
                <label for="phone">Namba ya Simu ya Biashara</label>
                <input type="text" name="phone" class="form-control" id="phone" value="{{ old('phone', $vendor->phone ?? '') }}" required>
            </div>

            <!-- Logo ya Duka -->
            <div class="form-group">
                <label for="logo">Logo ya Duka</label>
                @if(!empty($vendor->logo))
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $vendor->logo) }}" alt="Logo" width="80" class="img-thumbnail">
                    </div>
                @endif
                <input type="file" name="logo" class="form-control-file" id="logo">
                <small class="text-muted">Aina za picha zinazokubaliwa: jpeg, png, jpg (Max: 2MB)</small>
            </div>

            <!-- Banner ya Duka -->
            <div class="form-group">
                <label for="banner">Banner ya Duka (Inayofurika Juu)</label>
                @if(!empty($vendor->banner))
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $vendor->banner) }}" alt="Banner" width="200" class="img-thumbnail">
                    </div>
                @endif
                <input type="file" name="banner" class="form-control-file" id="banner">
                <small class="text-muted">Aina za picha zinazokubaliwa: jpeg, png, jpg (Max: 4MB)</small>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Hifadhi Mabadiliko</button>
        </div>
    </form>
</div>
@stop