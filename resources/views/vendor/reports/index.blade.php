@extends('adminlte::page')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Ripoti na Takwimu za Duka Langu</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('vendor.dashboard') }}">Dashibodi</a></li>
        <li class="breadcrumb-item active">Ripoti</li>
    </ol>

    {{-- Kadi za Ufupisho (Summary Cards) --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>TZS {{ number_format($totalEarnings, 2) }}</h3>
                    <p>Jumla ya Mauzo (Delivered)</p>
                </div>
                <div class="icon"><i class="fas fa-shopping-cart"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>TZS {{ number_format($platformFee, 2) }}</h3>
                    <p>Makato ya Mfumo (10%)</p>
                </div>
                <div class="icon"><i class="fas fa-percent"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>TZS {{ number_format($netBalance, 2) }}</h3>
                    <p>Salio Halisi (Net Balance)</p>
                </div>
                <div class="icon"><i class="fas fa-wallet"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>TZS {{ number_format($totalWithdrawn, 2) }}</h3>
                    <p>Pesa Zilizotolewa</p>
                </div>
                <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
            </div>
        </div>
    </div>

    {{-- Orodha ya Bidhaa Zilizouza Zaidi --}}
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-star me-1"></i> Bidhaa Zilizouza Zaidi (Top Products)
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Jina la Bidhaa</th>
                        <th>Idadi Iliyouzwa</th>
                        <th>Jumla ya Mapato</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topProducts as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->total_qty }}</td>
                            <td>TZS {{ number_format($product->total_revenue, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Hakuna bidhaa zilizouzwa bado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection