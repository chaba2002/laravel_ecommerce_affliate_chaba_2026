{{-- resources/views/admin/commissions/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Commission Details')

@section('content_header')
    <h1>Commission Details</h1>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Commission Information</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="200">Affiliate</th>
                        <td>{{ $commission->affiliate->name }} ({{ $commission->affiliate->email }})</td>
                    </tr>
                    <tr>
                        <th>Order Number</th>
                        <td>{{ $commission->order->order_number }}</td>
                    </tr>
                    <tr>
                        <th>Customer</th>
                        <td>{{ $commission->customer->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Amount</th>
                        <td class="text-success font-bold text-xl">Tsh {{ number_format($commission->amount) }}</td>
                    </tr>
                    <tr>
                        <th>Percentage</th>
                        <td>{{ $commission->percentage }}%</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge bg-{{ $commission->status == 'paid' ? 'success' : ($commission->status == 'approved' ? 'warning' : 'secondary') }} text-lg">
                                {{ ucfirst($commission->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Date Created</th>
                        <td>{{ $commission->created_at->format('d M Y - H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                @if($commission->status == 'pending')
                    <form action="{{ route('admin.commissions.approve', $commission) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg w-full">
                            <i class="fas fa-check"></i> Approve Commission
                        </button>
                    </form>
                @elseif($commission->status == 'approved')
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Commission imeidhinishwa
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection