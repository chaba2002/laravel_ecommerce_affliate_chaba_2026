@extends('adminlte::page')

@section('title', 'Sheria za Usafiri kwa Kategoria')

@section('content_header')
    <h1>Sheria na Ongezeko la Usafiri Kulingana na Kategoria</h1>
@endsection

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Viwango na Sheria za Punguzo la Kategoria</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Picha</th>
                            <th>Kategoria</th>
                            <th>Ongezeko la Bei (Tsh)</th>
                            <th>Idadi ya Chini (Min Qty)</th>
                            <th>Idadi ya Punguzo (Threshold)</th>
                            <th>Punguzo (%)</th>
                            <th>Delivery Bure Kuanzia</th>
                            <th>Hifadhi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            @php $formId = 'cat-form-' . $category->id; @endphp
                            <tr>
                                <td class="align-middle">
                                    <img src="{{ $category->image ? asset('storage/' . $category->image) : asset('images/default-category.png') }}"
                                         alt="{{ $category->name }}" class="img-thumbnail"
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                </td>

                                <td class="align-middle">
                                    <strong>{{ $category->name }}</strong>
                                    <span class="badge badge-{{ $category->status == 'active' ? 'success' : 'danger' }} d-block" style="width: fit-content;">
                                        {{ ucfirst($category->status) }}
                                    </span>
                                </td>

                                <td class="align-middle">
                                    <div class="input-group input-group-sm" style="width: 140px;">
                                        <div class="input-group-prepend"><span class="input-group-text">+Tsh</span></div>
                                        <input form="{{ $formId }}" type="number" name="extra_shipping_cost"
                                               value="{{ (int)($category->extra_shipping_cost ?? 0) }}" class="form-control" min="0" required>
                                    </div>
                                </td>

                                <td class="align-middle">
                                    <input form="{{ $formId }}" type="number" name="min_qty_for_extra_cost"
                                           value="{{ $category->min_qty_for_extra_cost ?? 1 }}"
                                           class="form-control form-control-sm" style="width: 90px;" min="1" required>
                                    <small class="text-muted d-block">Chini ya hapa, ongezeko halipo</small>
                                </td>

                                <td class="align-middle">
                                    <input form="{{ $formId }}" type="number" name="discount_qty_threshold"
                                           value="{{ $category->discount_qty_threshold }}"
                                           class="form-control form-control-sm" style="width: 90px;" min="1" placeholder="Mfano: 5">
                                    <small class="text-muted d-block">Akifikisha idadi hii</small>
                                </td>

                                <td class="align-middle">
                                    <div class="input-group input-group-sm" style="width: 100px;">
                                        <input form="{{ $formId }}" type="number" name="discount_percentage"
                                               value="{{ $category->discount_percentage ?? 0 }}" class="form-control" min="0" max="100">
                                        <div class="input-group-append"><span class="input-group-text">%</span></div>
                                    </div>
                                    <small class="text-muted d-block">Punguzo la nauli</small>
                                </td>

                                <td class="align-middle">
                                    <input form="{{ $formId }}" type="number" name="free_delivery_qty"
                                           value="{{ $category->free_delivery_qty }}"
                                           class="form-control form-control-sm" style="width: 90px;" min="1" placeholder="Mfano: 20">
                                    <small class="text-muted d-block">Idadi hii au zaidi = usafiri BURE (acha tupu kuzima)</small>
                                </td>

                                <td class="align-middle">
                                    <form id="{{ $formId }}" action="{{ route('admin.category-shipping-rates.update', $category->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-save"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">Hakuna kategoria zozote kwenye database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card-footer">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection