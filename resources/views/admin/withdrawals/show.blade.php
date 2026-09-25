{{-- resources/views/admin/withdrawals/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Withdrawal Details')

@section('content_header')
    <h1>Withdrawal #{{ $withdrawal->id }}</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Affiliate</th>
                <td>{{ $withdrawal->affiliate->name }}</td>
            </tr>
            <tr>
                <th>Amount</th>
                <td class="text-success font-bold text-2xl">Tsh {{ number_format($withdrawal->amount) }}</td>
            </tr>
            <tr>
                <th>Payment Method</th>
                <td>{{ strtoupper($withdrawal->method) }}</td>
            </tr>
            <tr>
                <th>Account Number</th>
                <td>{{ $withdrawal->account_number }}</td>
            </tr>
            <tr>
                <th>Account Name</th>
                <td>{{ $withdrawal->account_name }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge bg-{{ $withdrawal->status == 'paid' ? 'success' : ($withdrawal->status == 'approved' ? 'warning' : 'secondary') }} text-lg">
                        {{ ucfirst($withdrawal->status) }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Requested On</th>
                <td>{{ $withdrawal->created_at->format('d M Y - H:i') }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection