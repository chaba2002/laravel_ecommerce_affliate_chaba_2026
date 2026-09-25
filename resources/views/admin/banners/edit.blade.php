@extends('adminlte::page')

@section('title', 'Hariri Banner')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Hariri Banner</h1>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Rudi
        </a>
    </div>
@endsection

@section('content')
<div class="card">
    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Kichwa --}}
            <div class="form-group">
                <label for="title">Kichwa cha Banner <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $banner->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Picha ya Sasa --}}
            <div class="form-group">
                <label>Picha ya Sasa</label><br>
                @if($banner->image)
                    <img id="preview-img"
                         src="{{ asset('storage/' . $banner->image) }}"
                         alt="{{ $banner->title }}"
                         style="max-height:200px; border-radius:8px; border:1px solid #dee2e6;">
                @else
                    <p class="text-muted">Hakuna picha</p>
                @endif
            </div>

            {{-- Picha Mpya --}}
            <div class="form-group">
                <label for="image">Badilisha Picha <span class="text-muted">(optional)</span></label>
                <input type="file" name="image" id="image"
                       class="form-control @error('image') is-invalid @enderror"
                       accept="image/jpg,image/jpeg,image/png,image/webp"
                       onchange="previewImage(this)">
                <small class="text-muted">Formats: JPG, JPEG, PNG, WEBP. Max: 4MB. Acha wazi kama hutabadilisha.</small>
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Link --}}
            <div class="form-group">
                <label for="link">Link (optional)</label>
                <input type="url" name="link" id="link"
                       class="form-control @error('link') is-invalid @enderror"
                       value="{{ old('link', $banner->link) }}"
                       placeholder="https://example.com/page">
                @error('link')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Order --}}
            <div class="form-group">
                <label for="order">Order ya Kuonyesha</label>
                <input type="number" name="order" id="order"
                       class="form-control @error('order') is-invalid @enderror"
                       value="{{ old('order', $banner->order) }}" min="1" style="width:120px;">
                <small class="text-muted">Namba ndogo = inaonekana kwanza</small>
                @error('order')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

{{-- Status --}}
<div class="form-group">
    <label>Status</label>
    <div class="d-flex gap-4">
        <div class="custom-control custom-radio">
            <input type="radio" id="active" name="status" value="1"
                   class="custom-control-input"
                   {{ old('status', $banner->status ?? $banner->is_active) == '1' ? 'checked' : '' }}>
            <label class="custom-control-label" for="active">
                <span class="badge badge-success">Active</span>
            </label>
        </div>
        <div class="custom-control custom-radio">
            <input type="radio" id="inactive" name="status" value="0"
                   class="custom-control-input"
                   {{ old('status', $banner->status ?? $banner->is_active) == '0' ? 'checked' : '' }}>
            <label class="custom-control-label" for="inactive">
                <span class="badge badge-secondary">Inactive</span>
            </label>
        </div>
    </div>
    @error('status')
        <small class="text-danger d-block mt-1">{{ $message }}</small>
    @enderror
</div>

            <hr>

            <button type="submit" class="btn btn-primary px-5">
                <i class="fas fa-save"></i> Hifadhi Mabadiliko
            </button>
            <a href="{{ route('admin.banners.index') }}" class="btn btn-light ml-2">Ghairi</a>

        </form>
    </div>
</div>
@endsection

@section('js')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection