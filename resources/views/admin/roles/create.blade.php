{{-- resources/views/admin/roles/create.blade.php --}}
@extends('adminlte::page')

@section('title', 'Ongeza Role')

@section('content_header')
    <h1>Ongeza Role Mpya</h1>
@endsection

@section('content')
    @include('admin.roles.form', [
        'mode' => 'create',
        'role' => null,
        'permissions' => $permissions
    ])
@endsection