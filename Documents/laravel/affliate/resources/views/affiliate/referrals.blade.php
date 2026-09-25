{{-- resources/views/affiliate/referrals.blade.php --}}
@extends('adminlte::page')

@section('title', 'My Referrals')

@section('content_header')
    <h1>My Referrals</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Jina</th>
                    <th>Email</th>
                    <th>Simu</th>
                    <th>Orders</th>
                    <th>Date Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse($referrals ?? [] as $ref)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $ref->name }}</td>
                    <td>{{ $ref->email }}</td>
                    <td>{{ $ref->phone }}</td>
                    <td><span class="badge bg-primary">{{ $ref->affiliate_orders_count ?? 0 }}</span></td>
                    <td>{{ $ref->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">Hakuna referrals bado</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection