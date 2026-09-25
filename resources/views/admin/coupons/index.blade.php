{{-- resources/views/admin/coupons/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Promo Coupons')

@section('content_header')
    <h1>Promo Coupons</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        @can('create-coupons')
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create New Coupon
        </a>
        @endcan
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Type</th>
                    <th>Value</th>
                    <th>Expiry</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                <tr>
                    <td><strong>{{ strtoupper($coupon->code) }}</strong></td>
                    <td>{{ ucfirst($coupon->discount_type) }}</td>
                    <td>{{ $coupon->discount_type == 'percentage' ? $coupon->discount_value.'%' : 'Tsh '.number_format($coupon->discount_value) }}</td>
                    <td>{{ \Carbon\Carbon::parse($coupon->expiry_date)->format('d M Y') }}</td>
                    <td>
                        @if(\Carbon\Carbon::parse($coupon->expiry_date)->isPast())
                            <span class="badge badge-danger">Expired</span>
                        @else
                            <span class="badge badge-success">Active</span>
                        @endif
                    </td>
                    <td>
                        @can('edit-coupons')
                        <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn btn-xs btn-info">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-xs btn-danger" onclick="return confirm('Futa coupon hii?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @else
                        <span class="text-muted text-xs"><i class="fas fa-eye"></i> View Only</span>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4">No coupons found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination Footer --}}
    @if($coupons->hasPages())
        <div class="card-footer clearfix">
            <div class="float-right">
                {{ $coupons->links() }}
            </div>
        </div>
    @endif
</div>
@endsection