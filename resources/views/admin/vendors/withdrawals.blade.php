@extends('adminlte::page')

@section('title', 'Maombi ya Malipo ya Vendors')

@section('content_header')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Maombi ya Malipo ya Vendors (Vendor Payouts)</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashibodi</a></li>
            <li class="breadcrumb-item active">Maombi ya Vendors</li>
        </ol>
    </div>
@endsection

@section('content')
<div class="container-fluid px-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-wallet me-1"></i>
            Orodha ya Maombi ya Pesa Kutoka kwa Vendors
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Jina la Vendor</th>
                            <th>Barua Pepe</th>
                            <th>Kiasi (TZS)</th>
                            <th>Njia ya Malipo</th>
                            <th>Akaunti / Namba</th>
                            <th>Hali (Status)</th>
                            <th>Tarehe Iliyombwa</th>
                            <th>Vitendo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($withdrawals as $withdrawal)
                            @php
                                $status = strtolower($withdrawal->status ?? 'pending');
                                $badgeColor = match ($status) {
                                    'approved', 'paid' => 'success',
                                    'pending' => 'warning',
                                    default => 'danger',
                                };
                                $hakiki = $status === 'approved' && str_starts_with((string) $withdrawal->notes, 'HAKIKI');
                                $buttons = [];
                                if ($status === 'pending') {
                                    $buttons = [
                                        ['pay', 'Lipa kwa ClickPesa', 'success', 'Tuma pesa sasa?'],
                                        ['approve', 'Nimeshalipa kwa mkono', 'primary', 'Umeshamlipa vendor?'],
                                    ];
                                } elseif ($hakiki) {
                                    $buttons = [
                                        ['approve', 'Pesa imefika', 'success', 'Umethibitisha ClickPesa?'],
                                        ['revert', 'Haikutumwa', 'warning', 'Una uhakika pesa HAIKUTUMWA?'],
                                    ];
                                }
                            @endphp
                            <tr>
                                <td>#{{ $withdrawal->id }}</td>
                                <td>{{ $withdrawal->user->name ?? 'Vendor Asiyejulikana' }}</td>
                                <td>{{ $withdrawal->user->email ?? 'N/A' }}</td>
                                <td><strong>TZS {{ number_format($withdrawal->amount, 2) }}</strong></td>
                                <td><span class="badge badge-info">{{ strtoupper($withdrawal->method) }}</span></td>
                                <td>{{ $withdrawal->account_number }}</td>
                                <td>
                                    <span class="badge badge-{{ $badgeColor }}">{{ ucfirst($status) }}</span>
                                    @if($withdrawal->notes)
                                        <small class="d-block text-muted mt-1">{{ $withdrawal->notes }}</small>
                                    @endif
                                </td>
                                <td>{{ optional($withdrawal->created_at)->format('d/m/Y H:i') }}</td>
                                <td>
                                    @foreach($buttons as [$action, $label, $btnColor, $ask])
                                        <form action="{{ route('admin.vendors.withdrawals.' . $action, $withdrawal) }}"
                                              method="POST"
                                              class="d-inline"
                                              data-confirm="{{ $ask }}"
                                              onsubmit="return confirm(this.dataset.confirm)">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-{{ $btnColor }} mb-1">{{ $label }}</button>
                                        </form>
                                    @endforeach

                                    @if($status === 'pending')
                                        <form action="{{ route('admin.vendors.withdrawals.reject', $withdrawal) }}"
                                              method="POST"
                                              class="d-flex mt-1">
                                            @csrf
                                            <input type="text" name="reason" class="form-control form-control-sm mr-1" placeholder="Sababu" required>
                                            <button type="submit" class="btn btn-sm btn-danger">Kataa</button>
                                        </form>
                                    @elseif(! $hakiki)
                                        <span class="text-muted"><i class="fas fa-check text-success"></i> Imekamilika</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Hakuna maombi ya malipo ya vendors yaliyopatikana kwa sasa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $withdrawals->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
