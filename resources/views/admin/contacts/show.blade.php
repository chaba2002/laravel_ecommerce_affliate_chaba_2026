@extends('adminlte::page')

@section('title', 'Soma Ujumbe')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-envelope-open mr-2"></i>Ujumbe kutoka kwa {{ $message->name }}</h1>
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') ?? '#' }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.contacts.index') }}">Mawasiliano</a></li>
            <li class="breadcrumb-item active">Soma Ujumbe</li>
        </ol>
    </div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="mb-3">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Rudi Kwenye Orodha
        </a>
    </div>

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
            <h3 class="card-title"><strong>Mada:</strong> {{ $message->subject }}</h3>
            <div class="card-tools text-muted">
                <i class="far fa-clock mr-1"></i> {{ $message->created_at->format('d M, Y - h:i A') }}
            </div>
        </div>

        <div class="card-body">
            <div class="row mb-4 border-bottom pb-3">
                <div class="col-md-4">
                    <strong>Jina:</strong> {{ $message->name }}
                </div>
                <div class="col-md-4">
                    <strong>Email:</strong> <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                </div>
                <div class="col-md-4">
                    <strong>Simu:</strong> <a href="tel:{{ $message->phone }}">{{ $message->phone }}</a>
                </div>
            </div>

            <h5><strong>Ujumbe:</strong></h5>
            <div class="p-3 bg-light rounded border">
                {!! nl2br(e($message->message)) !!}
            </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
            <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="btn btn-primary">
                <i class="fas fa-reply mr-1"></i> Mjibu Mteja (Email)
            </a>

            <form action="{{ route('admin.contacts.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Je, una uhakika unataka kufuta ujumbe huu?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash-alt mr-1"></i> Futa Ujumbe
                </button>
            </form>
        </div>
    </div>
</div>
@endsection