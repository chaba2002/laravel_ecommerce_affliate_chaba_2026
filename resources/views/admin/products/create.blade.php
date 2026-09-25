{{-- resources/views/admin/products/create.blade.php --}}
@extends('adminlte::page')
@section('title', 'Ongeza Bidhaa Mpya')
@section('content_header') <h1>Ongeza Bidhaa</h1> @endsection
@section('content')
    @include('admin.products.form', ['mode' => 'create'])
@endsection