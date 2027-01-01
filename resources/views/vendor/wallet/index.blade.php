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
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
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
                <input type="number" name="amount" id="amount" class="form-control"
                        value="{{ old('amount') }}" min="{{ $minWithdrawal }}" max="{{ floor($netBalance) }}" step="1" required>
                    <small class="text-muted">Kiwango cha chini: Tsh {{ number_format($minWithdrawal) }}</small>
            </div>
            <div class="form-group">
                <label for="method">Mtandao</label>
                <select name="method" id="method" class="form-control" required>
                    <option value="">-- Chagua --</option>
                    @foreach(['Mpesa' => 'M-Pesa', 'Tigo' => 'Mix by Yas', 'Airtel' => 'Airtel Money', 'Halopesa' => 'HaloPesa'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('method') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="phone_or_bank">Namba ya Simu</label>
                <input type="text" name="phone_or_bank" id="phone_or_bank" class="form-control"
                    value="{{ old('phone_or_bank') }}" placeholder="07XXXXXXXX" required>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary" @disabled($netBalance < $minWithdrawal)>Tuma Ombi la Malipo</button>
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
                        <td>{{ strtoupper($item->method) }} - {{ $item->account_number }}</td>
                        <td>
                            @php
                                $status = strtolower($item->status);
                                $color = ['approved' => 'success', 'paid' => 'success', 'rejected' => 'danger'][$status] ?? 'warning';
                            @endphp
                            <span class="badge badge-{{ $color }}">{{ ucfirst($status) }}</span>
                            @if($item->status === 'rejected')
                                <small class="d-block text-muted">{{ $item->notes }}</small>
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
