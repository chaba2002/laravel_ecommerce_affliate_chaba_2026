@extends('adminlte::page')

@section('title', $product->name)

@section('content')
<div class="card shadow-sm">
    <div class="card-body">

        <div class="row">
            {{-- Maelezo ya Juu ya Bidhaa --}}
            <div class="col-md-6">
                <h2 class="font-weight-bold text-dark mb-3">{{ $product->name }}</h2>
                
                <p class="mb-2">
                    <strong>Kategoria:</strong> 
                    <span class="badge badge-info">{{ $product->category->name ?? '-' }}</span>
                </p>

                <p class="mb-2">
                    <strong>Bei:</strong> 
                    <span class="text-success font-weight-bold" style="font-size: 1.2rem;">Tsh {{ number_format($product->price) }}</span>
                </p>

                <p class="mb-2">
                    <strong>Stock:</strong> 
                    <span class="badge badge-{{ $product->stock > 0 ? 'success' : 'danger' }}">{{ $product->stock }} zimebaki</span>
                </p>

                <div class="mt-4">
                    <h5 class="font-weight-bold text-secondary">Maelezo:</h5>
                    <p class="text-muted">{{ $product->description ?? 'Hakuna maelezo ya ziada.' }}</p>
                </div>
            </div>

            {{-- Sehemu ya Video ya Bidhaa --}}
            <div class="col-md-6">
                @if($product->video)
                    <div class="card bg-light border-0 p-3 rounded-lg shadow-sm">
                        <h5 class="font-weight-bold mb-3 text-dark">
                            <i class="fas fa-video text-danger mr-1"></i> Video ya Bidhaa
                        </h5>
                        <div class="text-center bg-black rounded overflow-hidden" style="max-height: 350px;">
                            <video src="{{ Storage::url($product->video) }}"
                                   controls playsinline preload="metadata"
                                   class="w-100 rounded shadow" style="max-height: 320px; object-fit: contain; background: #000;"></video>
                        </div>
                    </div>
                @else
                    <div class="alert alert-secondary text-center py-4">
                        <i class="fas fa-video-slash fa-2x mb-2 text-muted"></i>
                        <p class="mb-0 text-muted">Bidhaa hii haina video fupi iliyowekwa.</p>
                    </div>
                @endif
            </div>
        </div>

        <hr class="my-4">

        {{-- Sehemu ya Picha za Bidhaa --}}
        <div>
            <h4 class="font-weight-bold mb-3 text-dark">
                <i class="fas fa-images mr-1"></i> Picha za Bidhaa
            </h4>
            <div class="row">
                @if($product->images && $product->images->count())
                    @foreach($product->images as $image)
                        <div class="col-md-3 mb-3">
                            <div class="card shadow-sm border">
                                <img src="{{ Storage::url($image->image) }}"
                                     class="card-img-top img-fluid rounded"
                                     style="height: 180px; object-fit: cover;">
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <p class="text-muted">Hakuna picha za bidhaa hii.</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Rudi Kwenye Orodha
            </a>
            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Hariri Bidhaa
            </a>
        </div>

    </div>
</div>
@endsection