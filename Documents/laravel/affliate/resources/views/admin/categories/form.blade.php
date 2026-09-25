<div class="card">
    <div class="card-body">
        <form action="{{ $mode == 'create' ? route('admin.categories.store') : route('admin.categories.update', $category) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            @if($mode == 'edit')
                @method('PUT')
            @endif

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Jina la Kategoria (Kiswahili) <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" class="form-control" required placeholder="Mfano: Vyakula">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Category Name (English) <small class="text-muted">- Hiari</small></label>
                        <input type="text" name="name_en" value="{{ old('name_en', $category->name_en ?? '') }}" class="form-control" placeholder="Mfano: Foods">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Maelezo (Kiswahili)</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description ?? '') }}</textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Description (English)</label>
                        <textarea name="description_en" class="form-control" rows="3">{{ old('description_en', $category->description_en ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="active" {{ old('status', $category->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $category->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Picha ya Kategoria</label>
                        <input type="file" name="image" class="form-control">
                        @if(isset($category) && $category->image)
                            <small class="d-block mt-2">
                                <strong>Picha ya sasa:</strong>
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->display_name }}" width="80" class="mt-1 rounded">
                            </small>
                        @endif
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-success mt-2">
                <i class="fas fa-save"></i> {{ $mode == 'create' ? 'Ongeza Kategoria' : 'Sasisha Kategoria' }}
            </button>
        </form>
    </div>
</div>