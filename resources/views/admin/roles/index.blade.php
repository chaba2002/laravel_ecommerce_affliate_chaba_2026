{{-- resources/views/admin/roles/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Manage Roles')

@section('content_header')
    <h1>Roles Management</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        @can('add-roles-permissions')
        <a href="{{ route('admin.roles.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Ongeza Role Mpya
        </a>
        @endcan
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Role Name</th>
                    <th>Permissions</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $role->name }}</strong></td>
                    <td>
                        @foreach($role->permissions as $permission)
                            <span class="badge bg-secondary">{{ $permission->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        @can('edit-roles-permissions')
                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        
                        @if($role->name != 'admin')
                        <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Una uhakika?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                        @else
                        <span class="text-muted text-sm"><i class="fas fa-lock"></i> Locked</span>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center">Hakuna roles</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection