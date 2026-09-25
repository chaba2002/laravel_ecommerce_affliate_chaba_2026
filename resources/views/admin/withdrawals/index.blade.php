{{-- resources/views/admin/withdrawals/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Manage Withdrawals')

@section('content_header')
    <h1>Withdrawal Requests</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Affiliate</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Account Number</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($withdrawals ?? [] as $withdrawal)
                <tr>
                    <td>{{ method_exists($withdrawals, 'firstItem') ? $withdrawals->firstItem() + $loop->index : $loop->iteration }}</td>
                    <td>{{ $withdrawal->affiliate->name ?? 'N/A' }}</td>
                    <td class="font-weight-bold">Tsh {{ number_format($withdrawal->amount) }}</td>
                    <td>{{ strtoupper($withdrawal->method) }}</td>
                    <td>{{ $withdrawal->account_number }}</td>
                    <td>
                        <span class="badge bg-{{ $withdrawal->status == 'paid' ? 'success' : ($withdrawal->status == 'approved' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($withdrawal->status) }}
                        </span>
                    </td>
                    <td>{{ $withdrawal->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.withdrawals.show', $withdrawal) }}" class="btn btn-sm btn-primary" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if($withdrawal->status == 'pending')
                            <form action="{{ route('admin.withdrawals.approve', $withdrawal) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this withdrawal?')" title="Approve">
                                    Approve
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4">Hakuna maombi ya withdrawal bado</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Footer --}}
    @if(isset($withdrawals) && method_exists($withdrawals, 'hasPages') && $withdrawals->hasPages())
        <div class="card-footer clearfix">
            <div class="float-left">
                <span class="text-muted">Inaonyesha {{ $withdrawals->firstItem() }} hadi {{ $withdrawals->lastItem() }} ya jumla ya {{ $withdrawals->total() }}</span>
            </div>
            <div class="float-right">
                {{ $withdrawals->withQueryString()->links('pagination::bootstrap-4') }}
            </div>
        </div>
    @endif
</div>
@endsection