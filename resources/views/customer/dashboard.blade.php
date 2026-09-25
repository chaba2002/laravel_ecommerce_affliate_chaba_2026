{{-- resources/views/customer/dashboard.blade.php --}}
@extends('adminlte::page')

@section('title', 'Dashboard Yangu')

@section('content_header')
    <h1 class="font-bold">Karibu, {{ auth()->user()->name }} 👋</h1>
@endsection

@section('content')
<div class="row">

    <!-- Welcome Card -->
    <div class="col-md-12">
        <div class="card card-primary card-outline">
            <div class="card-body">
                <h4 class="text-center">Asante kwa kuwa nasi kwenye Leafellow!</h4>
                <p class="text-center text-muted">Hapa unaweza kuona orders zako na kufuatilia maendeleo yako.</p>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="col-md-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalOrders ?? 0 }}</h3>
                <p>Total Orders</p>
            </div>
            <div class="icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $recentOrders->count() ?? 0 }}</h3>
                <p>Recent Orders</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>0</h3>
                <p>Pending Orders</p>
            </div>
            <div class="icon">
                <i class="fas fa-hourglass-half"></i>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Orders Zangu za Hivi Karibuni</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Tarehe</th>
                            <th>Jumla</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders ?? [] as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td><strong>Tsh {{ number_format($order->total) }}</strong></td>
                            <td>
                                <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-muted">
                                Bado huna order yoyote. Anza kununua sasa!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Quick Links -->
<div class="row mt-4">
    <!-- <div class="col-md-6">
        <a href="{{ route('welcome') }}" class="btn btn-lg btn-block btn-primary">
            <i class="fas fa-shopping-cart"></i> Nunua Bidhaa Mpya
        </a>
    </div>-->
    <div class="col-md-6">
        <a href="{{ route('profile.edit') }}" class="btn btn-lg btn-block btn-outline-primary">
            <i class="fas fa-user-edit"></i> Sasisha Profile Yangu
        </a>
    </div>
</div>
@endsection