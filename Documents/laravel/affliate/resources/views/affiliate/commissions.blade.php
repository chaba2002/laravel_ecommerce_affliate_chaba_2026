{{-- resources/views/affiliate/commissions.blade.php --}}
@extends('adminlte::page')

@section('title', 'Commissions')

@section('content_header')
    <h1>Commissions Zangu</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Percentage</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($commissions ?? [] as $commission)
                <tr>
                    <td>{{ $commission->order->order_number }}</td>
                    <td>{{ $commission->customer->name ?? 'N/A' }}</td>
                    <td class="text-success font-semibold">Tsh {{ number_format($commission->amount) }}</td>
                    <td>{{ $commission->percentage }}%</td>
                    <td>
                        <span class="badge bg-{{ $commission->status == 'paid' ? 'success' : ($commission->status == 'approved' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($commission->status) }}
                        </span>
                    </td>
                    <td>{{ $commission->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-10">Hakuna commission bado</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection