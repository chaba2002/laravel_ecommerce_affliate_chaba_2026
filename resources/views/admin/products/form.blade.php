<div class="card">
    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $mode == 'create' ? route('admin.products.store') : route('admin.products.update', $product) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @if($mode == 'edit')
                @method('PUT')
            @endif

            {{-- Ongeza hidden input ya parent_id ili isipotee wakati wa ku-duplicate au kuwasilisha fomu --}}
            <input type="hidden" name="parent_id" value="{{ old('parent_id', $product->parent_id ?? '') }}">

            {{-- Majina ya Bidhaa --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Jina la Bidhaa (Kiswahili) <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" class="form-control" placeholder="Mfano: Kuku wa Kienyeji" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Product Name (English)</label>
                        <input type="text" name="name_en" value="{{ old('name_en', $product->name_en ?? '') }}" class="form-control" placeholder="Mfano: Local Chicken">
                    </div>
                </div>
            </div>

            {{-- Kategoria, Bei, Discount & Stock --}}
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Kategoria <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-control" required>
                            <option value="">Chagua Kategoria</option>
                            @foreach($categories ?? [] as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->display_name ?? $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Bei (Tsh) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price ?? '') }}" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="text-danger font-weight-bold">Bei ya Discount (Optional)</label>
                        <input type="number" step="0.01" name="discount_price"
                               value="{{ old('discount_price', $product->discount_price ?? '') }}"
                               class="form-control border-danger text-danger font-weight-bold">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Stock <span class="text-danger">*</span></label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? '') }}" class="form-control" required>
                    </div>
                </div>
            </div>

            {{-- Taarifa za Ziada za Mifugo (Vifaranga, Kuku Wakubwa n.k.) --}}
            <div class="card card-outline card-info mt-3 mb-3">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-dark" style="font-size: 1rem;">
                        <i class="fas fa-kiwi-bird mr-1"></i> Taarifa za Ziada za Umri / Uzito (Si lazima)
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        {{-- Tarehe ya Kuanguliwa (Hatch Date) --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tarehe ya Kuanguliwa</label>
                                <input type="date" name="hatch_date" value="{{ old('hatch_date', $product->hatch_date ?? '') }}" class="form-control">
                            </div>
                        </div>

                        {{-- Umri Maalum wa Vifaranga au Kuku --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Umri (Siku / Wiki / Miezi)</label>
                                <input type="text" name="chick_age_days" value="{{ old('chick_age_days', $product->chick_age_days ?? '') }}" class="form-control" placeholder="Mfano: Siku 1, Wiki 2">
                            </div>
                        </div>

                        {{-- Uzito wa Wastani (Average Weight) --}}
                            <div class="form-group">
                                <label>Uzito wa Wastani</label>
                                <input type="text" name="average_weight" value="{{ old('average_weight', $product->average_weight ?? '') }}" class="form-control" placeholder="Mfano: 45 g au 1.5 kg">
                                <small class="text-muted">Andika na kipimo (g au kg). Mfumo utaonyesha gram kwa uzito chini ya kilo 1.</small>
                            </div>
                        {{-- Sifa za Ziada (Product Attributes) --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Sifa / Maelezo Mengine</label>
                                <input type="text" name="product_attributes" value="{{ old('product_attributes', $product->product_attributes ?? '') }}" class="form-control" placeholder="Mfano: Kuku huru / Pafleti">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="d-block">Hali ya Bidhaa</label>
                        <label class="font-weight-normal mr-3">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                            Bidhaa Inaonekana (Active)
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="d-block">Uendeshaji wa Usafiri</label>
                        <label class="font-weight-normal text-success">
                            <input type="checkbox" name="free_delivery" value="1" {{ old('free_delivery', $product->free_delivery ?? false) ? 'checked' : '' }}>
                            <i class="fas fa-shipping-fast mr-1"></i> Delivery ya bure kwa bidhaa hii
                        </label>
                    </div>
                </div>
            </div>

            {{-- Maelezo --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Maelezo (Kiswahili)</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Description (English)</label>
                        <textarea name="description_en" class="form-control" rows="4">{{ old('description_en', $product->description_en ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Picha za Bidhaa</label>
                <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                <small class="d-block mt-1 text-muted">Max size: 2MB kwa kila picha</small>
            </div>

            <div class="form-group">
    <label>Video Fupi ya Bidhaa (Si lazima)</label>
    <input type="file" name="video" class="form-control" accept="video/mp4,video/webm">
    <small class="d-block mt-1 text-muted">MP4 au WebM, juu ya MB 20, sekunde 15 hadi 45.</small>

    @if(isset($product) && $product->video)
        <div class="mt-2">
            <video src="{{ Storage::url($product->video) }}" controls preload="metadata" style="max-width: 320px; border-radius: 8px;"></video>
            <label class="d-block font-weight-normal text-danger mt-1">
                <input type="checkbox" name="remove_video" value="1"> Futa video hii
            </label>
        </div>
    @endif
</div>

            <button type="submit" class="btn btn-success mt-3">
                <i class="fas fa-save"></i> {{ $mode == 'create' ? 'Ongeza Bidhaa' : 'Sasisha Bidhaa' }}
            </button>
        </form>

        @if(isset($product) && $product->images && $product->images->count())
            <div class="mt-4 border-top pt-3">
                <label class="d-block font-weight-bold mb-2">Picha za sasa:</label>
                <div class="row">
                    @foreach($product->images as $image)
                        <div class="col-md-3 mb-3">
                            <div class="card">
                                <img src="{{ Storage::url($image->image) }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                                <div class="card-body p-2 text-center">
                                    <form action="{{ route('admin.products.delete-image', $image->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Futa picha hii?')">
                                            <i class="fas fa-trash"></i> Futa Picha
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>