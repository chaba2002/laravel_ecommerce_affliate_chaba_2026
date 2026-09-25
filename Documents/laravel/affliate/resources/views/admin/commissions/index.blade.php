{{-- resources/views/admin/commissions/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'All Commissions')

@section('content_header')
    <h1>Commissions Management</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Affiliate</th>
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
                    <td>{{ $commission->affiliate->name ?? 'N/A' }}</td>
                    <td>{{ $commission->order->order_number ?? 'N/A' }}</td>
                    <td>{{ $commission->customer->name ?? 'N/A' }}</td>
                    <td class="text-success font-weight-bold">Tsh {{ number_format($commission->amount) }}</td>
                    <td>{{ $commission->percentage ?? 'N/A' }}%</td>
                    <td>
                        <span class="badge bg-{{ $commission->status == 'paid' ? 'success' : 'warning' }}">
                            {{ ucfirst($commission->status) }}
                        </span>
                    </td>
                    <td>{{ $commission->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4">Hakuna commissions bado</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Footer --}}
    @if(isset($commissions) && method_exists($commissions, 'hasPages') && $commissions->hasPages())
        <div class="card-footer clearfix">
            <div class="float-left">
                <span class="text-muted">Inaonyesha {{ $commissions->firstItem() }} hadi {{ $commissions->lastItem() }} ya jumla ya {{ $commissions->total() }}</span>
            </div>
            <div class="float-right">
                {{ $commissions->withQueryString()->links('pagination::bootstrap-4') }}
            </div>
        </div>
    @endif
</div>
@endsection