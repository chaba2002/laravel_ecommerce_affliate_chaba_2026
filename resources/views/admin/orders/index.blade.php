{{-- resources/views/admin/orders/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Manage Orders')

@section('content_header')
    <h1>All Orders</h1>
@endsection

@section('content')
{{-- Sehemu ya ujumbe wa mafanikio --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="icon fas fa-check"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Product Details</th>
                    <th>Affiliate</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders ?? [] as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->customer_name ?? $order->notes }}</td>
                    <td>
                        {{-- Onyesha taarifa kulingana na aina ya bidhaa (vifaranga vina umri/hatch date, vingine vina uzito/maelezo) --}}
                        @if($order->items && $order->items->count() > 0)
                            <ul class="list-unstyled mb-0" style="font-size: 13px;">
                                @foreach($order->items as $item)
                                    <li>
                                        <strong>{{ $item->product->name ?? 'Bidhaa' }}</strong> (x{{ $item->quantity }})<br>
                                        <small class="text-muted">
                                            @if(!empty($item->chick_age_at_purchase) || !empty($item->hatch_date))
                                                @if($item->hatch_date)
                                                    Hatch: {{ \Carbon\Carbon::parse($item->hatch_date)->format('d M Y') }} |
                                                @endif
                                                @if($item->chick_age_at_purchase)
                                                    Umri: {{ $item->chick_age_at_purchase }}
                                                @endif
                                            @elseif(!empty($item->item_specifications))
                                                Uzito/Maelezo: {{ $item->item_specifications }}
                                            @endif
                                        </small>
                                    </li>
                                    @if(!$loop->last) <hr class="my-1"> @endif
                                @endforeach
                            </ul>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $order->affiliate?->name ?? '-' }}</td>
                    <td><strong>Tsh {{ number_format($order->total) }}</strong></td>
                    <td>
                        <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $order->order_status == 'delivered' ? 'success' : 'info' }}">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </td>
                    <td>{{ $order->created_at->format('d M Y') }}</td>
                    <td>
                        {{-- Kitufe cha Kuangalia Oda (Show) --}}
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary" title="View Order">
                            <i class="fas fa-eye"></i>
                        </a>

                        {{-- KITUFE KIPYA: Kikamilishe Oda kama bado haijawa Delivered --}}
                        @if($order->order_status !== 'delivered')
                            <form action="{{ route('admin.orders.complete', $order->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success" title="Mark as Completed/Delivered" onclick="return confirm('Je, una uhakika unataka kukamilisha oda hii na kuidhinisha kamisheni ya affiliate?')">
                                    <i class="fas fa-check-double"></i> Complete
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-4">Hakuna orders bado</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination Footer --}}
    @if(isset($orders) && method_exists($orders, 'hasPages') && $orders->hasPages())
        <div class="card-footer clearfix">
            <div class="float-right">
                {{ $orders->withQueryString()->links() }}
            </div>
        </div>
    @endif
</div>
@endsection