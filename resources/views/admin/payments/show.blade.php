{{-- resources/views/admin/payments/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Payment Details')

@section('content_header')
    <h1>Payment Details</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Order Number</th>
                <td>{{ $payment->order->order_number }}</td>
            </tr>
            <tr>
                <th>Customer</th>
                <td>{{ $payment->user->name ?? 'Guest Customer' }}</td>
            </tr>
            <tr>
                <th>Amount</th>
                <td class="text-success font-bold">Tsh {{ number_format($payment->amount) }}</td>
            </tr>
            <tr>
                <th>Payment Method</th>
                <td>{{ strtoupper($payment->method) }}</td>
            </tr>
            <tr>
                <th>Transaction ID</th>
                <td><code>{{ $payment->transaction_id }}</code></td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge bg-{{ $payment->status == 'success' ? 'success' : 'warning' }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Paid At</th>
                <td>{{ $payment->paid_at ? $payment->paid_at->format('d M Y H:i') : 'Not Paid' }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection