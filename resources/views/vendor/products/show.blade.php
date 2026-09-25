@extends('adminlte::page')

@section('title', $product->name)

@section('content_header')
    <h1>Taarifa za Bidhaa: {{ $product->name }}</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <h3>{{ $product->name }}</h3>
        <p class="text-muted">{{ $product->name_en }}</p>

        <p><strong>Kategoria:</strong> {{ $product->category->name ?? '-' }}</p>
        <p><strong>Bei:</strong> Tsh {{ number_format($product->price) }}</p>
        @if($product->discount_price)
            <p><strong>Bei ya Discount:</strong> <span class="text-danger">Tsh {{ number_format($product->discount_price) }}</span></p>
        @endif
        <p><strong>Stock:</strong> {{ $product->stock }}</p>
        <p><strong>Hali (Status):</strong> 
            <span class="badge bg-{{ $product->is_active ? 'success' : 'danger' }}">
                {{ $product->is_active ? 'Active' : 'Inactive' }}
            </span>
        </p>

        <hr>
        <h5>Maelezo (Kiswahili):</h5>
        <p>{{ $product->description ?? 'Hakuna maelezo.' }}</p>

        <h5>Description (English):</h5>
        <p>{{ $product->description_en ?? 'No description.' }}</p>

        <hr>
        <h5>Picha za Bidhaa:</h5>
        <div class="row">
            @if($product->images && $product->images->count())
                @foreach($product->images as $image)
                    <div class="col-md-3 mb-3">
                        <img src="{{ Storage::url($image->image) }}" class="img-fluid rounded shadow-sm" style="height: 200px; object-fit: cover; width: 100%;">
                    </div>
                @endforeach
            @else
                <div class="col-12">
                    <p class="text-muted">Hakuna picha za bidhaa hii.</p>
                </div>
            @endif
        </div>

        <div class="mt-4">
            <a href="{{ route('vendor.products.edit', $product) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Hariri Bidhaa
            </a>
            <a href="{{ route('vendor.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Rudi Kwenye Orodha
            </a>
        </div>
    </div>
</div>
@endsection