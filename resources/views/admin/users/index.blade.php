{{-- resources/views/admin/users/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Manage Users')

@section('content_header')
    <h1>Users Management</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        {{-- Kitufe hiki kitaonekana kwa Admin tu mwenye uwezo wa ku-manage users --}}
        @can('manage-add-users')
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Ongeza User Mpya
        </a>
        @endcan
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Jina</th>
                    <th>Email</th>
                    <th>Simu</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users ?? [] as $user)
                <tr>
                    <td>{{ method_exists($users, 'firstItem') ? $users->firstItem() + $loop->index : $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>
                        @foreach($user->roles as $role)
                            <span class="badge bg-primary">{{ $role->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        <span class="badge bg-{{ $user->status == 'active' ? 'success' : 'danger' }}">
                            {{ ucfirst($user->status) }}
                        </span>
                    </td>
                    <td>
                        {{-- Kila mtu (pamoja na Sub-Admin) anaweza ku-view --}}
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        
                        {{-- Kitufe hiki cha kuedit kitaonekana kwa admin mwenye mamlaka tu --}}
                        @can('manage-edit-users')
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4">Hakuna users</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Footer --}}
    @if(isset($users) && method_exists($users, 'hasPages') && $users->hasPages())
        <div class="card-footer clearfix">
            <div class="float-right">
                {{ $users->withQueryString()->links() }}
            </div>
        </div>
    @endif
</div>
@endsection