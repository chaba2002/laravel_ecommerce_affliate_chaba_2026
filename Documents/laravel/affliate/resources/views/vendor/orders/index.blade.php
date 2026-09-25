@extends('adminlte::page')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Oda Zangu (Vendor Orders)</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('vendor.dashboard') }}">Dashibodi</a></li>
        <li class="breadcrumb-item active">Oda</li>
    </ol>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Orodha ya Oda Zilizopokelewa
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#ID ya Oda</th>
                            <th>Mteja</th>
                            <th>Jumla ya Bei</th>
                            <th>Hali (Status)</th>
                            <th>Tarehe</th>
                            <th>Vitendo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                {{-- Tumia customer_name kuona jina la mteja au Guest --}}
                                <td>{{ $order->customer_name }}</td>
                                <td>
                                    TZS {{ number_format($order->total ?? 0, 2) }}
                                </td>
                                <td>
                                    <span class="badge bg-{{ 
                                        ($order->order_status == 'completed' || $order->order_status == 'delivered') ? 'success' : 
                                        (($order->order_status == 'pending') ? 'warning' : 'info') 
                                    }}">
                                        {{ ucfirst($order->order_status ?? 'Pending') }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('vendor.orders.show', $order->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> Angalia
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Hakuna oda zilizopatikana kwa sasa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Sehemu ya Pagination --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection