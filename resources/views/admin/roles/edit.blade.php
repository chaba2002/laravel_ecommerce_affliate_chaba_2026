{{-- resources/views/admin/roles/edit.blade.php --}}
@extends('adminlte::page')

@section('title', 'Edit Role')

@section('content_header')
    <h1>Edit Role</h1>
@endsection

@section('content')
    @include('admin.roles.form', [
        'mode' => 'edit',
        'role' => $role,
        'permissions' => $permissions
    ])
@endsection