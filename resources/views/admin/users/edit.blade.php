{{-- resources/views/admin/users/edit.blade.php --}}
@extends('adminlte::page')

@section('title', 'Edit User')

@section('content_header')
    <h1>Edit User</h1>
@endsection

@section('content')
    @include('admin.users.form', [
        'mode' => 'edit',
        'user' => $user,
        'roles' => $roles
    ])
@endsection