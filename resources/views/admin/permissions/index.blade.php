{{-- resources/views/admin/permissions/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Manage Permissions')

@section('content_header')
    <h1>Permissions Management</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        @can('add-roles-permissions')
        <a href="{{ route('admin.permissions.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Ongeza Permission
        </a>
        @endcan
    </div>
    <div class="card-body">
        <div class="row">
            @forelse($permissions as $permission)
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5>{{ $permission->name }}</h5>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <p class="text-center text-muted">Hakuna permissions bado</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection