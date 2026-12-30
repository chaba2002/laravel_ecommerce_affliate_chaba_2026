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
                                $color = match ($status) {
                                    'approved', 'paid' => 'success',
                                    'pending' => 'warning',
                                    default => 'danger',
                                };
                            @endphp
                            <span class="badge badge-{{ $color }}">{{ ucfirst($status) }}</span>

                            <tr>
                                <td>#{{ $withdrawal->id }}</td>
                                <td>{{ $withdrawal->user->name ?? 'Vendor Asiyejulikana' }}</td>
                                <td>{{ $withdrawal->user->email ?? 'N/A' }}</td>
                                <td><strong>TZS {{ number_format($withdrawal->amount, 2) }}</strong></td>
                                <td><span class="badge badge-info">{{ strtoupper($withdrawal->method) }}</span></td>
                                <td>{{ $withdrawal->account_number }}</td>
                                <td>
                                    <span class="badge bg-{{ 
                                        ($withdrawal->status == 'Approved' || $withdrawal->status == 'approved') ? 'success' : 
                                        (($withdrawal->status == 'Pending' || $withdrawal->status == 'pending') ? 'warning' : 'danger') 
                                    }}">
                                        {{ ucfirst($withdrawal->status) }}
                                    </span>
                                </td>
                                <td>{{ $withdrawal->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if(strtolower($withdrawal->status) == 'pending')
                                        <form action="{{ route('admin.vendors.withdrawals.approve', $withdrawal->id) }}" method="POST"
                                            onsubmit="return confirm('Mfumo HAUTUMI pesa. Je, umeshamlipa vendor huyu?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-check-circle"></i> Nimeshalipa
                                            </button>
                                        </form>
                                    @else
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

            {{-- Sehemu ya Pagination --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $withdrawals->links() }}
            </div>
        </div>
    </div>
</div>
@endsection