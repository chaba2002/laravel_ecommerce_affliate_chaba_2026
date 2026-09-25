{{-- resources/views/admin/payments/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Manage Payments')

@section('content_header')
    <h1>Payments Management</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Transaction ID</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments ?? [] as $payment)
                <tr>
                    <td>{{ $payments->firstItem() + $loop->index ?? $loop->iteration }}</td>
                    <td>{{ $payment->order->order_number ?? 'N/A' }}</td>
                    <td>{{ $payment->order?->customer_name ?? 'Guest' }}</td>
                    <td><strong>Tsh {{ number_format($payment->amount) }}</strong></td>
                    <td>{{ strtoupper($payment->method) }}</td>
                    <td><code>{{ $payment->transaction_id }}</code></td>
                    <td>
                        <span class="badge bg-{{ $payment->status == 'success' ? 'success' : ($payment->status == 'pending' ? 'warning' : 'danger') }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </td>
                    <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-4">Hakuna malipo bado</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Footer --}}
    @if(isset($payments) && method_exists($payments, 'hasPages') && $payments->hasPages())
        <div class="card-footer clearfix">
            <div class="float-right">
                {{ $payments->withQueryString()->links() }}
            </div>
        </div>
    @endif
</div>
@endsection