@extends('adminlte::page')

@section('title', 'Gharama za Usafiri wa Mikoa')

@section('content_header')
    <h1>Gharama za Usafiri (Mkoa kwa Mkoa)</h1>
@endsection

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        {{-- Form ya Kuongeza Route --}}
        <div class="col-md-4">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Weka Route ya Mkoa Mpya</h3>
                </div>
                <form action="{{ route('admin.shipping-rates.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>Mkoa Unakotoka Mzigo</label>
                            <select name="from_region" class="form-control select2" required>
                                <option value="">-- Chagua Mkoa --</option>
                                @foreach($regions as $region)
                                    <option value="{{ $region }}">{{ $region }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Mkoa Unakokwenda Mzigo</label>
                            <select name="to_region" class="form-control select2" required>
                                <option value="">-- Chagua Mkoa --</option>
                                @foreach($regions as $region)
                                    <option value="{{ $region }}">{{ $region }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Gharama ya Usafiri (Tsh)</label>
                            <input type="number" name="cost" class="form-control" placeholder="Mf. 5000" min="0" required>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary btn-block">Hifadhi Route</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Orodha ya Routes --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Routes Zilizopo</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Kutoka</th>
                                    <th>Kwenda</th>
                                    <th>Gharama (Tsh)</th>
                                    <th>Hifadhi</th>
                                    <th>Futa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rates as $rate)
                                    <tr>
                                        <form action="{{ route('admin.shipping-rates.update', $rate->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <td>{{ $rate->from_region }}</td>
                                            <td>{{ $rate->to_region }}</td>
                                            <td>
                                                <input type="number" name="cost" value="{{ (int)$rate->cost }}" class="form-control form-control-sm" style="width: 130px;" required min="0">
                                            </td>
                                            <td>
                                                <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-save"></i></button>
                                            </td>
                                        </form>
                                        <td>
                                            <form action="{{ route('admin.shipping-rates.destroy', $rate->id) }}" method="POST" onsubmit="return confirm('Una uhakika unataka kufuta route hii?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-3">Hakuna route zilizowekwa bado.</td>
                                    </tr>
                                @endempty
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    {{ $rates->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection