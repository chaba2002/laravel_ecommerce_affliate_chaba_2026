{{-- resources/views/admin/products/edit.blade.php --}}
@extends('adminlte::page')
@section('title', 'Edit Bidhaa')
@section('content_header') <h1>Edit Bidhaa</h1> @endsection
@section('content')
    @include('admin.products.form', ['mode' => 'edit'])
@endsection