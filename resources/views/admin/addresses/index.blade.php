{{-- resources/views/admin/addresses/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Anwani za Delivery & Usafirishaji')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-shipping-fast mr-2"></i> Anwani za Delivery</h1>
        <span class="badge badge-warning px-3 py-2 font-weight-bold" style="font-size: 1rem;">
            {{ $orders->total() }} Orders Jumla
        </span>
    </div>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="icon fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

{{-- Filters Card --}}
<div class="card card-outline card-primary shadow-sm mb-4">
    <div class="card-header bg-white">
        <h3 class="card-title font-weight-bold text-dark"><i class="fas fa-filter mr-1"></i> Chuja Oda (Filters)</h3>
    </div>
    <div class="card-body">
        <form method="GET" class="row align-items-end">
            <div class="col-md-3 mb-3 mb-md-0">
                <label class="font-weight-semibold text-secondary">Mkoa</label>
                <select name="region" class="form-control select2">
                    <option value="">-- Mkoa Wote --</option>
                    @foreach($regions as $region)
                        <option value="{{ $region }}" {{ request('region') == $region ? 'selected' : '' }}>
                            {{ $region }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-3 mb-md-0">
                <label class="font-weight-semibold text-secondary">Wilaya</label>
                <input type="text" name="district" class="form-control"
                       value="{{ request('district') }}" placeholder="Tafuta wilaya...">
            </div>
            <div class="col-md-3 mb-3 mb-md-0">
                <label class="font-weight-semibold text-secondary">Status ya Oda</label>
                <select name="status" class="form-control">
                    <option value="">-- Status Zote --</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary mr-2 flex-grow-1 shadow-sm">
                    <i class="fas fa-search mr-1"></i> Tafuta
                </button>
                <a href="{{ route('admin.addresses.index') }}" class="btn btn-outline-secondary shadow-sm" title="Ondoa Vichungi">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Orders Table Card --}}
<div class="card card-outline card-secondary shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="bg-light text-uppercase" style="font-size: 0.85rem;">
                    <tr>
                        <th class="py-3">Order #</th>
                        <th class="py-3">Customer</th>
                        <th class="py-3">Simu</th>
                        <th class="py-3">Anwani Kamili (Shipping Address)</th>
                        <th class="py-3">Msafirishaji (Courier)</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-center">Vitendo & Badilisha Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="align-middle">
                            <span class="font-weight-bold text-primary">{{ $order->order_number }}</span>
                            <br><small class="text-muted"><i class="far fa-clock"></i> {{ $order->created_at->format('d M Y, H:i') }}</small>
                        </td>
                        <td class="align-middle">
                            <span class="font-weight-semibold">{{ $order->customer_name }}</span>
                        </td>
                        <td class="align-middle text-nowrap">
                            <a href="tel:{{ $order->phone }}" class="text-dark">
                                <i class="fas fa-phone-alt text-success mr-1"></i> {{ $order->phone }}
                            </a>
                        </td>
                        <td class="align-middle" style="max-width: 250px;">
                            <span class="text-dark font-weight-medium">
                                <i class="fas fa-map-marker-alt text-danger mr-1"></i> {{ $order->shipping_address ?? '—' }}
                            </span>
                        </td>
                        <td class="align-middle text-nowrap">
                            <form action="{{ route('admin.orders.assign-courier', $order) }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                @method('PATCH')
                                <select name="courier_id" class="form-control form-control-sm shadow-sm" style="width:140px;" required>
                                    <option value="">-- Chagua --</option>
                                    @foreach($couriers as $courier)
                                        <option value="{{ $courier->id }}" {{ $order->courier_id == $courier->id ? 'selected' : '' }}>
                                            {{ $courier->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-info ml-1 shadow-sm" title="Kabidhi Mzigo">
                                    <i class="fas fa-user-check"></i>
                                </button>
                            </form>
                            @if($order->courier)
                                <small class="text-success font-weight-bold mt-1 d-block">
                                    <i class="fas fa-truck"></i> {{ $order->courier->name }}
                                </small>
                            @else
                                <small class="text-danger mt-1 d-block">Bado haijakabidhiwa</small>
                            @endif
                        </td>
                        <td class="align-middle">
                            @php
                                $badges = [
                                    'pending'    => 'warning',
                                    'processing' => 'info',
                                    'shipped'    => 'primary',
                                    'delivered'  => 'success',
                                    'cancelled'  => 'danger',
                                ];
                            @endphp
                            <span class="badge badge-{{ $badges[$order->order_status] ?? 'secondary' }} px-2 py-1" style="font-size: 0.8rem;">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </td>
                        <td class="align-middle text-center text-nowrap">
                            {{-- Update Status Form --}}
                            <form action="{{ route('admin.addresses.update-status', $order) }}" method="POST" class="d-inline-flex align-items-center justify-content-center">
                                @csrf
                                @method('PATCH')
                                <select name="order_status" class="form-control form-control-sm shadow-sm mr-1" style="width:110px;">
                                    <option value="pending"    {{ $order->order_status == 'pending'    ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped"    {{ $order->order_status == 'shipped'    ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered"  {{ $order->order_status == 'delivered'  ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled"  {{ $order->order_status == 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-success shadow-sm" title="Hifadhi Status">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <div class="py-4">
                                <i class="fas fa-folder-open fa-3x text-secondary mb-3"></i>
                                <p class="mb-0">Hakuna orders za delivery zilizopatikana.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    {{-- Card Footer na Pagination --}}
    @if($orders->hasPages())
        <div class="card-footer bg-white clearfix">
            <div class="float-right m-0">
                {{ $orders->withQueryString()->links() }}
            </div>
        </div>
    @endif
</div>

@endsection