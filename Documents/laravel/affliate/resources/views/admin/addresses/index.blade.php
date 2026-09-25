{{-- resources/views/admin/addresses/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Anwani za Delivery')

@section('content_header')
    <h1>Anwani za Delivery <span class="badge badge-warning ml-2">{{ $orders->total() }} Orders</span></h1>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        {{ session('success') }}
    </div>
@endif

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row align-items-end">
            <div class="col-md-3">
                <label>Mkoa</label>
                <select name="region" class="form-control">
                    <option value="">-- Mkoa Wote --</option>
                    @foreach($regions as $region)
                        <option value="{{ $region }}" {{ request('region') == $region ? 'selected' : '' }}>
                            {{ $region }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label>Wilaya</label>
                <input type="text" name="district" class="form-control"
                       value="{{ request('district') }}" placeholder="Tafuta wilaya...">
            </div>
            <div class="col-md-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="">-- Status Zote --</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary mr-2">
                    <i class="fas fa-search"></i> Tafuta
                </button>
                <a href="{{ route('admin.addresses.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Orders Table --}}
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Simu</th>
                    <th>Mkoa</th>
                    <th>Wilaya</th>
                    <th>Kata / Mtaa</th>
                    <th>Maelezo</th>
                    <th>Status</th>
                    <th>Vitendo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>
                        <strong>{{ $order->order_number }}</strong>
                        <br><small class="text-muted">{{ $order->created_at->format('d M Y') }}</small>
                    </td>
                    <td>
                        {{ $order->customer_name }}
                    </td>
                    <td>
                        <a href="tel:{{ $order->phone }}">{{ $order->phone }}</a>
                    </td>
                    <td>{{ $order->region ?? '—' }}</td>
                    <td>{{ $order->district ?? '—' }}</td>
                    <td>
                        {{ $order->ward ?? '—' }}
                        @if($order->street)
                            <br><small class="text-muted">{{ $order->street }}</small>
                        @endif
                    </td>
                    <td>
                        @if($order->address_notes)
                            <small class="text-muted">{{ Str::limit($order->address_notes, 40) }}</small>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $badges = [
                                'pending'    => 'warning',
                                'processing' => 'info',
                                'shipped'    => 'primary',
                                'delivered'  => 'success',
                                'cancelled'  => 'danger',
                            ];
                        @endphp
                        <span class="badge badge-{{ $badges[$order->order_status] ?? 'secondary' }}">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </td>
                    <td>
                        {{-- Update Status --}}
                        <form action="{{ route('admin.addresses.update-status', $order) }}" method="POST"
                              class="d-flex gap-1">
                            @csrf
                            @method('PATCH')
                            <select name="order_status" class="form-control form-control-sm" style="width:120px">
                                <option value="pending"    {{ $order->order_status == 'pending'    ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped"    {{ $order->order_status == 'shipped'    ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered"  {{ $order->order_status == 'delivered'  ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled"  {{ $order->order_status == 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-success ml-1" title="Hifadhi">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-5">Hakuna orders za delivery</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        <div class="float-right">
            {{ $orders->withQueryString()->links() }}
        </div>
    </div>
</div>

@endsection