@extends('adminlte::page')

@section('title', 'Mfumo wa Arifa (Notifications)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-bell text-warning mr-2"></i> Arifa na Notisi</h1>
        <div>
            @if($unreadCount > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill shadow-sm">
                        <i class="fas fa-check-double mr-1"></i> Weka Zote Kama Zimesomwa ({{ $unreadCount }})
                    </button>
                </form>
            @endif
            <button class="btn btn-success btn-sm rounded-pill shadow-sm ml-2" data-toggle="modal" data-target="#sendNotificationModal">
                <i class="fas fa-paper-plane mr-1"></i> Tuma Arifa Mpya
            </button>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header border-bottom-0">
                    <h3 class="card-title text-bold"><i class="fas fa-list mr-1"></i> Orodha ya Arifa</h3>
                </div>
                
                <div class="card-body p-0">
                    @if($notifications->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($notifications as $notification)
                                @php
                                    $data = $notification->data;
                                    $isUnread = is_null($notification->read_at);
                                    $bgColor = $isUnread ? 'bg-light border-left-primary' : '';
                                    $type = $data['type'] ?? 'info';
                                    
                                    $badgeColors = [
                                        'info' => 'badge-info',
                                        'success' => 'badge-success',
                                        'warning' => 'badge-warning',
                                        'danger' => 'badge-danger'
                                    ];
                                @endphp
                                <div class="list-group-item list-group-item-action flex-column align-items-start p-3 {{ $bgColor }}" style="border-left: 4px solid {{ $isUnread ? '#007bff' : 'transparent' }};">
                                    <div class="d-flex w-100 justify-content-between align-items-center">
                                        <h5 class="mb-1 text-bold {{ $isUnread ? 'text-dark' : 'text-muted' }}">
                                            @if($isUnread)
                                                <span class="badge badge-pill badge-primary mr-1">Mpya</span>
                                            @endif
                                            {{ $data['title'] ?? 'Arifa ya Mfumo' }}
                                        </h5>
                                        <small class="text-muted">
                                            <i class="far fa-clock mr-1"></i> {{ $notification->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                    
                                    <p class="mb-2 text-secondary" style="font-size: 0.95rem;">
                                        {{ $data['message'] ?? ($data['body'] ?? 'Hapana maelezo zaidi.') }}
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <div>
                                            @if(isset($data['link']) && $data['link'])
                                                <a href="{{ $data['link'] }}" class="btn btn-xs btn-outline-info rounded-pill mr-2">
                                                    <i class="fas fa-external-link-alt mr-1"></i> Fungua Kiungo
                                                </a>
                                            @endif
                                            <span class="badge {{ $badgeColors[$type] ?? 'badge-secondary' }} text-capitalize">
                                                {{ $type }}
                                            </span>
                                        </div>

                                        <div class="btn-group">
                                            @if($isUnread)
                                                <form action="{{ route('admin.notifications.mark-read', $notification->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-xs btn-light text-primary mr-1" title="Mark as Read">
                                                        <i class="fas fa-check"></i> Soma
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Je, una uhakika unataka kufuta arifa hii?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-light text-danger" title="Futa Arifa">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="far fa-bell-slash fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">Huna arifa au notisi yoyote kwa sasa.</p>
                        </div>
                    @endif
                </div>

                @if($notifications->hasPages())
                    <div class="card-footer clearfix bg-white">
                        <div class="float-right">
                            {{ $notifications->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal ya Tuma Notification (Admin) -->
    <div class="modal fade" id="sendNotificationModal" tabindex="-1" role="dialog" aria-labelledby="sendModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="sendModalLabel"><i class="fas fa-paper-plane mr-1"></i> Tuma Arifa Mpya</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.notifications.send') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Mlengwa (Target Audience)</label>
                            <select name="target" id="targetSelect" class="form-control" required>
                                <option value="all">Watumiaji Wote (All Users)</option>
                                <option value="specific">Mtumiaji Mmoja Maalum</option>
                            </select>
                        </div>

                        <div class="form-group d-none" id="userSelectGroup">
                            <label>Chagua Mtumiaji</label>
                            <select name="user_id" class="form-control select2" style="width: 100%;">
                                <option value="">-- Chagua Mtumiaji --</option>
                                @foreach(\App\Models\User::select('id', 'name', 'email')->get() as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Aina ya Arifa (Type)</label>
                            <select name="type" class="form-control" required>
                                <option value="info">Taarifa (Info - Blue)</option>
                                <option value="success">Mafanikio (Success - Green)</option>
                                <option value="warning">Onyo (Warning - Yellow)</option>
                                <option value="danger">Hatari/Uharaka (Danger - Red)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Kichwa cha Arifa (Title)</label>
                            <input type="text" name="title" class="form-control" placeholder="Mf: Punguza la Bei la Mwezi!" required>
                        </div>

                        <div class="form-group">
                            <label>Ujumbe (Message)</label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Andika maelezo ya arifa hapa..." required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Kiungo / Link (Hiari)</label>
                            <input type="url" name="link" class="form-control" placeholder="https://mfumo.com/products/example">
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Ghairi</button>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-paper-plane mr-1"></i> Tuma Sasa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
    $(document).ready(function() {
        // Kuonyesha/Kuficha mtumiaji maalum kulingana na chaguo
        $('#targetSelect').on('change', function() {
            if ($(this).val() === 'specific') {
                $('#userSelectGroup').removeClass('d-none').find('select').attr('required', true);
            } else {
                $('#userSelectGroup').addClass('d-none').find('select').attr('required', false);
            }
        });
    });
</script>
@stop