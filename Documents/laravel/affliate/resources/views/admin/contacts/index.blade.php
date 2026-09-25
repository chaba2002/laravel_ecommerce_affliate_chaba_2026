@extends('adminlte::page')

@section('title', 'Jumbe za Mawasiliano')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-envelope mr-2"></i>Jumbe za Mawasiliano</h1>
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') ?? '#' }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Mawasiliano</li>
        </ol>
    </div>
@endsection

@section('content')
<div class="container-fluid">

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="icon fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
            <h3 class="card-title">Orodha ya Jumbe Zote</h3>
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Jina Kamili</th>
                        <th>Mawasiliano</th>
                        <th>Mada (Subject)</th>
                        <th>Hali (Status)</th>
                        <th>Tarehe</th>
                        <th class="text-center" style="width: 150px;">Vitendo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $key => $message)
                        <tr class="{{ !$message->is_read ? 'font-weight-bold bg-light' : '' }}">
                            <td>{{ $messages->firstItem() + $key }}</td>
                            <td>
                                {{ $message->name }}
                                @if(!$message->is_read)
                                    <span class="badge badge-danger badge-pill ml-1">Mpya</span>
                                @endif
                            </td>
                            <td>
                                <div><i class="fas fa-envelope text-muted mr-1"></i>{{ $message->email }}</div>
                                <small class="text-muted"><i class="fas fa-phone text-muted mr-1"></i>{{ $message->phone }}</small>
                            </td>
                            <td>{{ Str::limit($message->subject, 35) }}</td>
                            <td>
                                @if($message->is_read)
                                    <span class="badge badge-secondary"><i class="fas fa-envelope-open mr-1"></i>Imesomwa</span>
                                @else
                                    <span class="badge badge-warning text-dark"><i class="fas fa-envelope mr-1"></i>Hujasoma</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted" title="{{ $message->created_at }}">
                                    {{ $message->created_at->diffForHumans() }}
                                </small>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    {{-- View Button --}}
                                    <a href="{{ route('admin.contacts.show', $message->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Soma Ujumbe">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- Delete Form --}}
                                    <form action="{{ route('admin.contacts.destroy', $message->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Je, una uhakika unataka kufuta ujumbe huu?');"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Futa Ujumbe">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                Hakuna ujumbe wowote wa mawasiliano uliopokelewa kwa sasa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($messages->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">
                    {{ $messages->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection