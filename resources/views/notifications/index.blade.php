@extends('adminlte::page')
@section('title', 'Arifa Zangu')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            
            {{-- Header & Summary --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1"><i class="bi bi-bell text-warning me-2"></i> Arifa Zangu</h3>
                    <p class="text-muted small mb-0">Hapa unapata taarifa zote za oda, tume za affiliate, na mfumo.</p>
                </div>

                @if($unreadCount > 0)
                    <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill">
                            <i class="bi bi-check-all me-1"></i> Weka Zote Kama Zimesomwa ({{ $unreadCount }})
                        </button>
                    </form>
                @endif
            </div>

            {{-- Flash Alert --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Main Notifications Card --}}
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-0">
                    @if($notifications->count() > 0)
                        <div class="list-group list-group-flush rounded-3">
                            @foreach($notifications as $notification)
                                @php
                                    $data = $notification->data;
                                    $isUnread = is_null($notification->read_at);
                                    $type = $data['type'] ?? 'info';

                                    // Rangi za aina ya arifa
                                    $borderColors = [
                                        'info'    => '#0d6efd',
                                        'success' => '#198754',
                                        'warning' => '#ffc107',
                                        'danger'  => '#dc3545'
                                    ];
                                @endphp

                                <div class="list-group-item p-3 {{ $isUnread ? 'bg-light' : '' }}" 
                                     style="border-left: 4px solid {{ $borderColors[$type] ?? '#0d6efd' }}; transition: background 0.2s;">
                                    
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h6 class="mb-0 fw-bold {{ $isUnread ? 'text-dark' : 'text-secondary' }}">
                                            @if($isUnread)
                                                <span class="badge bg-primary me-1" style="font-size: 0.75rem;">Mpya</span>
                                            @endif
                                            {{ $data['title'] ?? 'Arifa ya Mfumo' }}
                                        </h6>
                                        <small class="text-muted" style="font-size: 0.8rem;">
                                            <i class="bi bi-clock me-1"></i> {{ $notification->created_at->diffForHumans() }}
                                        </small>
                                    </div>

                                    <p class="mb-2 text-muted" style="font-size: 0.92rem;">
                                        {{ $data['message'] ?? ($data['body'] ?? 'Hakuna maelezo zaidi.') }}
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <div>
                                            @if(isset($data['link']) && $data['link'])
                                                <a href="{{ $data['link'] }}" class="btn btn-sm btn-light border text-primary rounded-pill me-2" style="font-size: 0.8rem;">
                                                    <i class="bi bi-box-arrow-up-right me-1"></i> Fungua Hapa
                                                </a>
                                            @endif
                                        </div>

                                        @if($isUnread)
                                            <form action="{{ route('notifications.mark-read', $notification->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-link text-decoration-none text-muted p-0" style="font-size: 0.82rem;">
                                                    <i class="bi bi-check2"></i> Weka kama imesomwa
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        {{-- Sehemu ikiwa hana arifa yoyote --}}
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-bell-slash text-muted" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="fw-bold text-muted">Huna Arifa Yoyote</h5>
                            <p class="text-muted small mb-0">Arifa mpya zitakazotumwa zitaonekana hapa.</p>
                        </div>
                    @endif
                </div>

                {{-- Pagination --}}
                @if($notifications->hasPages())
                    <div class="card-footer bg-white border-0 py-3">
                        <div class="d-flex justify-content-end">
                            {{ $notifications->links() }}
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection