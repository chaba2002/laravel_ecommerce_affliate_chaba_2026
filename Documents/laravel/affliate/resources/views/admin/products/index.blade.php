{{-- resources/views/admin/products/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Manage Products')

@section('content_header')
    <h1>Products</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.products.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Ongeza Bidhaa Mpya
        </a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Jina</th>
                    <th>Kategoria</th>
                    <th>Bei</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products ?? [] as $product)
                <tr>
                    <td>
                        {{-- Angalia kama bidhaa ina picha yoyote --}}
                        @if($product->images && $product->images->count() > 0)
                            {{-- Chukua picha ya kwanza kabisa --}}
                            <img src="{{ asset('storage/' . $product->images->first()->image) }}" 
                                 width="50" 
                                 height="50" 
                                 class="rounded object-cover">
                        @else
                            {{-- Picha isipokuwepo ionyeshe icon au picha ya placeholder --}}
                            <div class="bg-gray-200 text-center rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-image text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td>Tsh {{ number_format($product->price) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <span class="badge bg-{{ $product->is_active ? 'success' : 'danger' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-primary" title="Hariri">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="{{ route('admin.products.duplicate', $product) }}" class="btn btn-sm btn-secondary" title="Nakili (Duplicate)">
                            <i class="fas fa-copy"></i>
                        </a>
                        <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-info" title="Angalia">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4">Hakuna bidhaa bado</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Footer --}}
    @if(isset($products) && method_exists($products, 'hasPages') && $products->hasPages())
        <div class="card-footer clearfix">
            <div class="float-right">
                {{ $products->withQueryString()->links() }}
            </div>
        </div>
    @endif
</div>
@endsection