@extends('adminlte::page')

@section('title', $product->name)

@section('content')
<div class="card">
    <div class="card-body">

        <h3>{{ $product->name }}</h3>

        <p>
            Category:
            {{ $product->category->name ?? '-' }}
        </p>

        <p>
            Price:
            Tsh {{ number_format($product->price) }}
        </p>

        <p>
            Stock:
            {{ $product->stock }}
        </p>

        <p>
            {{ $product->description }}
        </p>

        <div class="row">
            @if($product->images && $product->images->count())
                @foreach($product->images as $image)
                    <div class="col-md-3">
                        <img
                            src="{{ Storage::url($image->image) }}"
                            class="img-fluid rounded"
                        >
                    </div>
                @endforeach
            @else
                <div class="col-12">
                    <p class="text-muted">Hakuna picha za bidhaa hii.</p>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection