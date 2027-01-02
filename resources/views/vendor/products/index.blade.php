@extends('adminlte::page')

@section('title', 'Simamia Bidhaa Zangu')

@section('content_header')
    <h1>Bidhaa Zangu</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('vendor.products.create') }}" class="btn btn-success">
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
                        @if($product->images && $product->images->count() > 0)
                            <img src="{{ asset('storage/' . $product->images->first()->image) }}" 
                                 width="50" 
                                 height="50" 
                                 class="rounded object-cover">
                        @else
                            <div class="bg-gray-200 text-center rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-image text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td>
                        Tsh {{ number_format($product->base_price) }}
                        <small class="d-block text-muted">Mnunuzi ataona: Tsh {{ number_format($product->final_price) }}</small>
                    </td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <span class="badge bg-{{ $product->is_active ? 'success' : 'danger' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('vendor.products.edit', $product) }}" class="btn btn-sm btn-primary" title="Hariri">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="{{ route('vendor.products.show', $product) }}" class="btn btn-sm btn-info" title="Angalia">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="{{ route('vendor.products.destroy', $product) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Una uhakika unataka kufuta bidhaa hii?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Futa">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4">Huna bidhaa zilizosajiliwa bado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($products) && method_exists($products, 'hasPages') && $products->hasPages())
        <div class="card-footer clearfix">
            <div class="float-right">
                {{ $products->withQueryString()->links() }}
            </div>
        </div>
    @endif
</div>
@endsection