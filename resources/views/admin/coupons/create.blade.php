@extends('adminlte::page')

@section('title', 'Create Coupon')

@section('content_header')
    <h1>Create New Coupon</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.coupons.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Coupon Code</label>
                <input type="text" name="code" class="form-control" placeholder="Mfano: SHITA20" required>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Discount Type</label>
                        <select name="discount_type" class="form-control">
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed Amount (Tsh)</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Value</label>
                        <input type="number" name="discount_value" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Expiry Date</label>
                <input type="date" name="expiry_date" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Save Coupon</button>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-default">Cancel</a>
        </form>
    </div>
</div>
@endsection