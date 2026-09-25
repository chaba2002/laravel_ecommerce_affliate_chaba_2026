@extends('adminlte::page')

@section('title', 'Pochi na Mapato')

@section('content_header')
    <h1>Mapato na Pesa Zangu (Wallet & Payouts)</h1>
@stop

@section('content')
<div class="row">
    <!-- Jumla ya Mapato -->
    <div class="col-lg-4 col-12">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>Tsh {{ number_format($totalEarnings ?? 0) }}</h3>
                <p>Jumla ya Mapato (Total Earnings)</p>
            </div>
            <div class="icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
    </div>

    <!-- Makato ya Mfumo -->
    <div class="col-lg-4 col-12">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>Tsh {{ number_format($platformFee ?? 0) }}</h3>
                <p>Makato ya Mfumo (10%)</p>
            </div>
            <div class="icon">
                <i class="fas fa-percentage"></i>
            </div>
        </div>
    </div>

    <!-- Salio Halisi -->
    <div class="col-lg-4 col-12">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>Tsh {{ number_format($netBalance ?? 0) }}</h3>
                <p>Salio Linaloweza Kutolewa (Net Balance)</p>
            </div>
            <div class="icon">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
    </div>
</div>

<!-- Fomu ya Kuomba Kutoa Pesa -->
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Omba Kutoa Pesa (Request Payout)</h3>
    </div>
    <form action="{{ route('vendor.wallet.payout') }}" method="POST">
        @csrf
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label for="amount">Kiasi cha Kutoa (Tsh)</label>
                <input type="number" name="amount" class="form-control" id="amount" placeholder="Weka kiasi, mfano: 10000" required>
            </div>
            <div class="form-group">
                <label for="phone_or_bank">Namba ya Simu au Benki (Mfano: Tigo Pesa, M-Pesa)</label>
                <input type="text" name="phone_or_bank" class="form-control" id="phone_or_bank" placeholder="Weka namba ya simu au jina la benki na akaunti" required>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Tuma Ombi la Malipo</button>
        </div>
    </form>
</div>

<!-- Historia ya Malipo -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Historia ya Malipo (Withdrawal History)</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kiasi</th>
                    <th>Namba/Mtumwa</th>
                    <th>Hali (Status)</th>
                    <th>Tarehe</th>
                </tr>
            </thead>
            <tbody>
                @forelse($withdrawals ?? [] as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>Tsh {{ number_format($item->amount) }}</td>
                        <td>{{ $item->destination ?? $item->phone_or_bank ?? '-' }}</td>
                        <td>
                            @if($item->status == 'Approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($item->status == 'Rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-warning">Pending</span>
                            @endif
                        </td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Huna historia ya malipo kwa sasa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        {{ $withdrawals->links() ?? '' }}
    </div>
</div>
@stop