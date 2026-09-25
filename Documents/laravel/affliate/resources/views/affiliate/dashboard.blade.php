@extends('adminlte::page')

@section('title', 'Affiliate Dashboard')

@section('content_header')
    <h1 class="text-3xl font-bold">Affiliate Dashboard</h1>
@endsection

@section('content')
<div class="row">
    <!-- Stats Cards -->
    <div class="col-md-3">
        <div class="info-box bg-info">
            <span class="info-box-icon"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Referrals</span>
                <span class="info-box-number">{{ $totalReferrals ?? 0 }}</span>
                <span class="info-box-text">{{ $totalReferralClicks ?? 0 }} link clicks</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-shopping-cart"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Sales</span>
                <span class="info-box-number">{{ $totalSales ?? 0 }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-warning">
            <span class="info-box-icon"><i class="fas fa-wallet"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pending Commission</span>
                <span class="info-box-number">Tsh {{ number_format($pendingCommission ?? 0) }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-primary">
            <span class="info-box-icon"><i class="fas fa-hand-holding-usd"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Earned</span>
                <span class="info-box-number">Tsh {{ number_format($totalCommission ?? 0) }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Referral Link Yangu</h3>
            </div>
            <div class="card-body">
                <div class="input-group">
                    <input type="text" id="referralLink" class="form-control" value="{{ $referralLink ?? url('/?ref=' . auth()->user()->referral_code) }}" readonly>
                    <button class="btn btn-success" onclick="copyLink()">Copy</button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <a href="{{ route('affiliate.withdrawals') }}" class="btn btn-lg btn-warning w-full">
                    <i class="fas fa-money-bill-wave"></i> Omba Payout
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Referrals -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Referrals</h3>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentReferrals ?? [] as $referral)
                        <tr>
                            <td>{{ $referral->name }}</td>
                            <td>{{ $referral->email }}</td>
                            <td>{{ $referral->phone ?? '-' }}</td>
                            <td>{{ $referral->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">Bado hakuna customer aliyelogin/kuregister kupitia link yako</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Recent Commissions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Commissions</h3>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCommissions ?? [] as $comm)
                        <tr>
                            <td>{{ $comm->order->order_number }}</td>
                            <td>{{ $comm->order->user->name ?? 'N/A' }}</td>
                            <td class="text-success">Tsh {{ number_format($comm->amount) }}</td>
                            <td>
                                <span class="badge bg-{{ $comm->status == 'paid' ? 'success' : 'warning' }}">
                                    {{ ucfirst($comm->status) }}
                                </span>
                            </td>
                            <td>{{ $comm->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">Hakuna commission bado</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
function copyLink() {
    var link = document.getElementById("referralLink");
    link.select();
    document.execCommand("copy");
    alert("Referral link imekopiwa!");
}
</script>
@endsection
