{{-- resources/views/admin/categories/create.blade.php --}}
@extends('adminlte::page')

@section('title', 'Ongeza Kategoria')

@section('content_header')
    <h1>Ongeza Kategoria Mpya</h1>
@endsection

@section('content')
    @include('admin.categories.form', ['mode' => 'create'])
@endsection