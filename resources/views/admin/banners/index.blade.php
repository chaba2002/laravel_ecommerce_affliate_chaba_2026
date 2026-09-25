@extends('adminlte::page')

@section('title', 'Banners')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Banners</h1>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ongeza Banner
        </a>
    </div>
@endsection

@section('content')
<div class="card">
    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Picha</th>
                    <th>Kichwa</th>
                    <th>Link</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Vitendo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $banner)
                <tr>
                    {{-- Kama unatumia pagination, tumia $banners->firstItem + loop ili namba ziendelee kwa usahihi kila ukurasa --}}
                    <td>{{ $loop->iteration + ($banners->currentPage() - 1) * $banners->perPage() }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $banner->image) }}" 
                             alt="{{ $banner->title }}" 
                             style="height:60px; object-fit:cover; border-radius:6px;">
                    </td>
                    <td>{{ $banner->title }}</td>
                    <td>
                        @if($banner->link)
                            <a href="{{ $banner->link }}" target="_blank">{{ Str::limit($banner->link, 30) }}</a>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>{{ $banner->order }}</td>
                    <td>
                        @if($banner->status == 1 || $banner->status === 'active' || (isset($banner->is_active) && $banner->is_active))
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.banners.edit', $banner) }}" 
                           class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.banners.destroy', $banner) }}" 
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Una uhakika?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Hakuna banners bado</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
    
    {{-- Ongeza Pagination Hapa chini --}}
    <div class="card-footer clearfix">
        {{ $banners->links() }}
    </div>
</div>
@endsection