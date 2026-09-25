@extends('adminlte::page')

@section('title', 'My Orders')

@section('content_header')
    <h1>My Orders</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Tarehe</th>
                    <th>Jumla</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->created_at->format('d M Y') }}</td>
                    <td>Tsh {{ number_format($order->total) }}</td>
                    <td>
                        <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td>
                        <a href="#" class="btn btn-sm btn-info">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-8">Bado huna order yoyote.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection