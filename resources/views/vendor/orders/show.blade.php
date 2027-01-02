@extends('adminlte::page')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Taarifa za Oda #{{ $order->id }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('vendor.dashboard') }}">Dashibodi</a></li>
        <li class="breadcrumb-item"><a href="{{ route('vendor.orders.index') }}">Oda</a></li>
        <li class="breadcrumb-item active">Oda #{{ $order->id }}</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-shopping-cart me-1"></i>
            Maelezo ya Oda na Bidhaa Zako
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    {{-- Tumia customer_name kuona jina la mteja aliejisajili au Guest --}}
                    <p><strong>Jina la Mteja:</strong> {{ $order->customer_name }}</p>
                    
                    <p><strong>Barua Pepe:</strong> {{ $order->user->email ?? ($order->email ?? 'N/A') }}</p>
                    
                    @if(!empty($order->phone))
                        <p><strong>Namba ya Simu:</strong> {{ $order->phone }}</p>
                    @endif
                </div>
                <div class="col-md-6 text-md-end">
                    <p><strong>Tarehe ya Oda:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Hali ya Oda:</strong> 
                        <span class="badge bg-{{ ($order->order_status == 'completed' || $order->order_status == 'delivered') ? 'success' : 'warning' }}">
                            {{ ucfirst($order->order_status ?? 'Pending') }}
                        </span>
                    </p>
                </div>
            </div>

            {{-- SEHEMU MPYA: Address na Location ya Mteja kwa ajili ya Vendor --}}
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="card bg-light border">
                        <div class="card-body">
                            <h6 class="font-weight-bold text-dark"><i class="fas fa-map-marker-alt text-danger"></i> Taarifa za Eneo la Mteja (Delivery Location)</h6>
                            <hr class="my-2">
                            <div class="row">
                                <div class="col-md-4">
                                    <p class="mb-1"><strong>Mkoa (Region):</strong> {{ $order->region ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-1"><strong>Wilaya (District):</strong> {{ $order->district ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-1"><strong>Mtaa / Anuani:</strong> {{ $order->street ?? ($order->shipping_address ?? 'N/A') }}</p>
                                </div>
                            </div>
                            @if(!empty($order->address_notes))
                                <p class="mb-0 mt-2"><strong>Maelezo ya Ziada ya Eneo:</strong> {{ $order->address_notes }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <h5>Bidhaa Zilizomo Kwenye Oda Hii (Zako Pekee):</h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Picha</th>
                            <th>Jina la Bidhaa</th>
                            <th>Idadi (Qty)</th>
                            <th>Bei</th>
                            <th>Jumla</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            {{-- Onyesha bidhaa ambazo ni za vendor huyu pekee --}}
                            @if($item->product && $item->product->user_id == auth()->id())
                                <tr>
                                    <td>
                                        @if($item->product->images && $item->product->images->count() > 0)
                                            <img src="{{ asset('storage/' . $item->product->images->first()->image) }}" alt="" width="50" class="img-thumbnail">
                                        @else
                                            <span class="text-muted">Haina Picha</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>TZS {{ number_format($item->vendor_price ?? $item->price, 2) }}</td>
                                    <td>TZS {{ number_format(($item->vendor_price ?? $item->price) * $item->quantity, 2) }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <a href="{{ route('vendor.orders.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Rudi Kwenye Oda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection