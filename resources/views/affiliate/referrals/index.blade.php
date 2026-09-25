{{-- resources/views/affiliate/referrals/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'My Referrals')

@section('content_header')
    <h1 class="font-bold">My Referrals</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Watu Uliowarejea ({{ $referrals->total() }})</h3>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Jina</th>
                    <th>Email</th>
                    <th>Simu</th>
                    <th>Orders</th>
                    <th>Alijiunga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($referrals as $referral)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $referral->name }}</td>
                    <td>{{ $referral->email }}</td>
                    <td>{{ $referral->phone ?? '-' }}</td>
                    <td>
                        <span class="badge bg-success">
                            {{ $referral->affiliate_orders_count ?? 0 }}
                        </span>
                    </td>
                    <td>{{ $referral->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-12 text-gray-500">
                        <i class="fas fa-users text-4xl mb-3"></i><br>
                        Bado huna referrals. Shiriki referral link yako!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $referrals->links() }}
    </div>
</div>
@endsection