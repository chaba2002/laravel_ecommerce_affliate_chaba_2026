{{-- resources/views/admin/permissions/create.blade.php --}}
@extends('adminlte::page')

@section('title', 'Ongeza Permission')
@section('content_header') <h1>Ongeza Permission Mpya</h1> @endsection
@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.permissions.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Permission Name (e.g. products.create)</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Ongeza</button>
        </form>
    </div>
</div>
@endsection