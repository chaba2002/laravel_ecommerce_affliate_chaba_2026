@extends('adminlte::page')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>{{ $category->name }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold">Jina:</h6>
                            <p>{{ $category->name }}</p>

                            <h6 class="font-weight-bold">Slug:</h6>
                            <p>{{ $category->slug }}</p>

                            <h6 class="font-weight-bold">Hali:</h6>
                            <p>
                                <span class="badge badge-{{ $category->status === 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($category->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            @if ($category->image)
                                <h6 class="font-weight-bold">Picha:</h6>
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" 
                                     class="img-fluid" style="max-width: 300px;">
                            @endif
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="font-weight-bold">Maelezo:</h6>
                            <p>{{ $category->description ?? 'Hakuna maelezo' }}</p>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="font-weight-bold">Bidhaa:</h6>
                            @if ($category->products->count())
                                <ul>
                                    @foreach ($category->products as $product)
                                        <li>{{ $product->name }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-muted">Hakuna bidhaa katika kategoria hii.</p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Hariri
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Rudi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
