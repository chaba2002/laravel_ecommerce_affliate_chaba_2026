@extends('adminlte::page')

@section('title', 'Manage Categories')

@section('content_header')
    <h1>Categories Management</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        @can('add-categories')
        <a href="{{ route('admin.categories.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Ongeza Kategoria Mpya
        </a>
        @endcan
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Picha</th>
                    <th>Jina</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>{{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}</td>
                    <td>
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" 
                                 alt="{{ $category->name }}"
                                 width="65" height="65" 
                                 class="rounded object-cover border shadow-sm">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width:65px; height:65px;">
                                <i class="fas fa-image fa-2x text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td><strong>{{ $category->name }}</strong></td>
                    <td><code>{{ $category->slug }}</code></td>
                    <td>
                        <span class="badge bg-{{ $category->status == 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($category->status) }}
                        </span>
                    </td>
                    <td>
                        @can('manage-view-categories')
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        @else
                        <span class="text-muted text-sm"><i class="fas fa-lock"></i> View Only</span>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5">Hakuna kategoria bado</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Ongeza Pagination Hapa --}}
    <div class="card-footer">
        {{ $categories->links() }}
    </div>
</div>
@endsection