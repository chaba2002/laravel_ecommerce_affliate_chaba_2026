@extends('adminlte::page')

@section('title', 'Edit Coupon')

@section('content_header')
    <h1>Edit Coupon: {{ $coupon->code }}</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label>Coupon Code</label>
                <input type="text" name="code" class="form-control" value="{{ $coupon->code }}" required>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Discount Type</label>
                        <select name="discount_type" class="form-control">
                            <option value="percentage" {{ $coupon->discount_type == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                            <option value="fixed" {{ $coupon->discount_type == 'fixed' ? 'selected' : '' }}>Fixed Amount (Tsh)</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Value</label>
                        <input type="number" name="discount_value" class="form-control" value="{{ $coupon->discount_value }}" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Expiry Date</label>
                <input type="date" name="expiry_date" class="form-control" value="{{ $coupon->expiry_date }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update Coupon</button>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-default">Back</a>
        </form>
    </div>
</div>
@endsection