@extends('adminlte::page')

@section('title', 'Vendor Dashboard')

@section('content_header')
    <h1>Dashibodi ya Duka Langu</h1>
@stop

@section('content')
<div class="row">
    <!-- Jumla ya Bidhaa -->
    <div class="col-lg-4 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalProducts ?? 0 }}</h3>
                <p>Bidhaa Zangu</p>
            </div>
            <div class="icon">
                <i class="fas fa-boxes"></i>
            </div>
            <a href="{{ route('vendor.products.index') }}" class="small-box-footer">
                Angalia zote <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Jumla ya Oda -->
    <div class="col-lg-4 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalOrders ?? 0 }}</h3>
                <p>Oda Zilizopokelewa</p>
            </div>
            <div class="icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <a href="{{ route('vendor.orders.index') }}" class="small-box-footer">
                Angalia oda <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Pochi / Salio -->
    <div class="col-lg-4 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>Pochi</h3>
                <p>Simamia Pato Lako</p>
            </div>
            <div class="icon">
                <i class="fas fa-wallet"></i>
            </div>
            <a href="{{ route('vendor.wallet.index') }}" class="small-box-footer">
                Ingia kwenye Pochi <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Orodha ya Bidhaa Zinazofanya Vizuri (Top Products) -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Bidhaa Zinazouzwa Zaidi</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>Jina la Bidhaa</th>
                            <th>Bei</th>
                            <th>Stoku Iliyobaki</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts ?? [] as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>Tsh {{ number_format($product->price) }}</td>
                                <td>{{ $product->stock }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">Hakuna bidhaa zilizouzwa bado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop