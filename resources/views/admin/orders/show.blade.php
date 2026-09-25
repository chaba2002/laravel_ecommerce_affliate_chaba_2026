{{-- resources/views/admin/orders/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Order Details')

@section('content_header')
    <h1>Order #{{ $order->order_number }}</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                {{-- Sehemu ya Mteja --}}
                <h4>Customer: 
                    @if($order->user)
                        <span class="badge badge-info">Registered</span> {{ $order->customer_name }}
                    @else
                        <span class="badge badge-secondary">Guest</span> 
                        {{ Str::limit($order->notes, 50) ?? 'Guest Customer' }}
                    @endif
                </h4>
                <p><strong>Namba ya Simu:</strong> {{ $order->phone }}</p>
                <p><strong>Anwani:</strong> {{ $order->shipping_address }}</p>
            </div>
            <div class="col-md-6 text-right">
                <h4>Total: <span class="text-success">Tsh {{ number_format($order->total) }}</span></h4>
                <h4>Status: 
                    <span class="badge {{ $order->order_status == 'pending' ? 'badge-warning' : 'badge-success' }}">
                        {{ ucfirst($order->order_status) }}
                    </span>
                </h4>
                <p><strong>Tarehe:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <hr>

        <h5>Order Items</h5>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Bidhaa & Maelezo</th>
                    <th>Kiasi</th>
                    <th>Bei ya Kitengo</th>
                    <th>Jumla</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->product->name ?? 'Bidhaa' }}</strong><br>
                        <small class="text-muted">
                            {{-- Inaonyesha Umri moja kwa moja kama upo --}}
                            @if(!empty($item->chick_age_at_purchase))
                                Umri: {{ $item->chick_age_at_purchase }} | 
                            @endif

                            {{-- Inaonyesha Tarehe ya kuanguliwa kama ipo --}}
                            @if(!empty($item->hatch_date))
                                Hatch Date: {{ \Carbon\Carbon::parse($item->hatch_date)->format('d M Y') }}
                            @endif

                            {{-- Kama hakuna umri wala tarehe, inaangalia kama kuna uzito au maelezo ya ziada --}}
                            @if(empty($item->chick_age_at_purchase) && empty($item->hatch_date) && !empty($item->item_specifications))
                                Uzito/Maelezo: {{ $item->item_specifications }}
                            @endif
                        </small>
                    </td>
                    <td>{{ $item->quantity }}</td>
                    <td>Tsh {{ number_format($item->price) }}</td>
                    <td>Tsh {{ number_format($item->total) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-right">Subtotal:</th>
                    <td>Tsh {{ number_format($order->subtotal) }}</td>
                </tr>
                <tr>
                    <th colspan="3" class="text-right">Gharama ya Usafirishaji:</th>
                    <td>Tsh {{ number_format($order->delivery_fee) }}</td>
                </tr>
                <tr class="table-success">
                    <th colspan="3" class="text-right">Jumla Kuu:</th>
                    <th>Tsh {{ number_format($order->total) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection