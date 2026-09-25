{{-- resources/views/admin/users/create.blade.php --}}
@extends('adminlte::page')

@section('title', 'Ongeza User')

@section('content_header')
    <h1>Ongeza User Mpya</h1>
@endsection

@section('content')
    @include('admin.users.form', [
        'mode' => 'create',
        'user' => null,
        'roles' => $roles
    ])
@endsection