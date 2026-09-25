{{-- resources/views/admin/reports/sales.blade.php --}}
@extends('adminlte::page')

@section('title', 'Sales Report')

@section('content_header')
    <h1>Sales Report</h1>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        {{-- Total Sales Card --}}
        <div class="col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Tsh {{ number_format($totalSales ?? 0) }}</h3>
                    <p>Total Sales (Paid)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
        
        {{-- Total Orders Card --}}
        <div class="col-md-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalOrders ?? 0 }}</h3>
                    <p>Total Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Monthly Sales Trend</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Mwezi</th>
                                <th>Sales (Tsh)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($monthlySales ?? [] as $sale)
                            <tr>
                                <td>{{ $sale->month }}</td>
                                <td><strong>Tsh {{ number_format($sale->total) }}</strong></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center">No monthly data.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Paid Orders</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders ?? [] as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->user->name ?? 'Guest' }}</td>
                                <td>Tsh {{ number_format($order->total) }}</td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Hakuna mauzo yaliyolipwa bado.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection