{{-- resources/views/admin/categories/edit.blade.php --}}
@extends('adminlte::page')

@section('title', 'Edit Kategoria')

@section('content_header')
    <h1>Edit Kategoria</h1>
@endsection

@section('content')
    @include('admin.categories.form', ['mode' => 'edit'])
@endsection