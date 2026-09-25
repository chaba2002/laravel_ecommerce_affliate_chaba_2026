{{-- resources/views/admin/users/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'User Details - ' . $user->name)

@section('content_header')
    <h1>User Details: {{ $user->name }}</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">Jina</th>
                <td>{{ $user->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $user->email }}</td>
            </tr>
            <tr>
                <th>Simu</th>
                <td>{{ $user->phone }}</td>
            </tr>
            <tr>
                <th>Referral Code</th>
                <td><code>{{ $user->referral_code ?? 'Hakuna' }}</code></td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge bg-{{ $user->status == 'active' ? 'success' : 'danger' }}">
                        {{ ucfirst($user->status) }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Roles</th>
                <td>
                    @foreach($user->roles as $role)
                        <span class="badge bg-primary">{{ ucfirst($role->name) }}</span>
                    @endforeach
                </td>
            </tr>
            <tr>
                <th>Alijiunga</th>
                <td>{{ $user->created_at->format('d M Y H:i') }}</td>
            </tr>
        </table>
    </div>
    
    <div class="card-footer">
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit User
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left"></i> Rudi Nyuma
        </a>
    </div>
</div>
@endsection