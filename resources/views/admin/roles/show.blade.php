{{-- resources/views/admin/roles/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'View Role - ' . $role->name)

@section('content_header')
    <h1>{{ $role->name }} - Role Details</h1>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Role Information</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label><strong>Role Name:</strong></label>
                    <p>{{ $role->name }}</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Permissions</h3>
            </div>
            <div class="card-body">
                @forelse($role->permissions as $permission)
                    <span class="badge bg-success mb-2">{{ $permission->name }}</span>
                @empty
                    <p class="text-muted">Hakuna permissions kwa role hii.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
