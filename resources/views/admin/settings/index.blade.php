@extends('adminlte::page')

@section('title', 'Settings')

@section('content_header')
    <h1>Settings za Mfumo</h1>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">

        {{-- ===== KUSHOTO: COL-MD-8 ===== --}}
        <div class="col-md-8">
            
            {{-- SEHEMU 1: Taarifa za Msingi (Nav Tabs za Swahili & English) --}}
            <div class="card card-primary card-outline card-tabs">
                <div class="card-header p-0 pt-1 border-bottom-0">
                    <ul class="nav nav-tabs" id="basic-info-tabs" role="tablist">
                        <li class="pt-2 px-3"><h5 class="card-title text-bold"><i class="fas fa-info-circle mr-2 text-primary"></i> Taarifa za Msingi</h5></li>
                        <li class="nav-item">
                            <a class="nav-link active" id="basic-sw-tab" data-toggle="pill" href="#basic-sw" role="tab">🇹🇿 Kiswahili</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="basic-en-tab" data-toggle="pill" href="#basic-en" role="tab">🇬🇧 English</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="basic-info-tabContent">
                        
                        {{-- Swahili Tab --}}
                        <div class="tab-pane fade show active" id="basic-sw" role="tabpanel">
                            <div class="form-group">
                                <label>Jina la Tovuti (Kiswahili) <span class="text-danger">*</span></label>
                                <input type="text" name="site_name[sw]" class="form-control @error('site_name.sw') is-invalid @enderror"
                                       value="{{ old('site_name.sw', $settings['site_name']['sw'] ?? ($settings['site_name'] ?? 'Leafellow')) }}" required>
                                @error('site_name.sw')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-group">
                                <label>Maelezo Mafupi ya Tovuti (Kiswahili)</label>
                                <textarea name="site_description[sw]" rows="2" class="form-control"
                                          placeholder="Biashara ya mayai, kuku na vifaranga...">{{ old('site_description.sw', $settings['site_description']['sw'] ?? '') }}</textarea>
                            </div>
                        </div>

                        {{-- English Tab --}}
                        <div class="tab-pane fade" id="basic-en" role="tabpanel">
                            <div class="form-group">
                                <label>Jina la Tovuti (English)</label>
                                <input type="text" name="site_name[en]" class="form-control"
                                       value="{{ old('site_name.en', $settings['site_name']['en'] ?? '') }}">
                            </div>

                            <div class="form-group">
                                <label>Maelezo Mafupi ya Tovuti (English)</label>
                                <textarea name="site_description[en]" rows="2" class="form-control"
                                          placeholder="Eggs, poultry and chick supply business...">{{ old('site_description.en', $settings['site_description']['en'] ?? '') }}</textarea>
                            </div>
                        </div>

                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Barua Pepe <span class="text-danger">*</span></label>
                                <input type="email" name="site_email" class="form-control @error('site_email') is-invalid @enderror"
                                       value="{{ old('site_email', $settings['site_email'] ?? '') }}" required>
                                @error('site_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Namba ya Simu</label>
                                <input type="text" name="site_phone" class="form-control"
                                       value="{{ old('site_phone', $settings['site_phone'] ?? '') }}"
                                       placeholder="+255 123 456 789">
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label>Anwani ya Ofisi</label>
                        <input type="text" name="site_address" class="form-control"
                               value="{{ old('site_address', $settings['site_address'] ?? '') }}"
                               placeholder="Morogoro, Tanzania">
                    </div>

                </div>
            </div>

            {{-- SEHEMU 2: Mipangilio ya Biashara na Withdrawal --}}
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-cogs mr-2 text-warning"></i> Mipangilio ya Biashara na Makato</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sarafu</label>
                                <input type="text" name="currency" class="form-control"
                                       value="{{ old('currency', $settings['currency'] ?? 'Tsh') }}"
                                       placeholder="Tsh">
                            </div>
                        </div>
                       <div class="col-md-4">
    <div class="form-group">
        <label>Asilimia ya Usafiri / Delivery (%)</label>
        <div class="input-group">
            <input type="number" 
                   name="shipping_percentage" 
                   class="form-control"
                   value="{{ old('shipping_percentage', $settings['shipping_percentage'] ?? 10) }}"
                   min="0" 
                   max="100" 
                   step="0.01" 
                   placeholder="10">
            <span class="input-group-text">%</span>
        </div>
        <small class="text-muted">Kiwango hiki cha asilimia kitakokotolewa kutoka kwenye jumla ya bidhaa alizonunua mteja.</small>
    </div>
</div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kiwango cha Commission (%)</label>
                                <input type="number" name="commission_rate" class="form-control"
                                       value="{{ old('commission_rate', $settings['commission_rate'] ?? 10) }}"
                                       min="0" max="100" step="0.5">
                            </div>
                        </div>

                        <div class="col-md-4">
                        <div class="form-group">
                            <label>Makato ya Vendor (%)</label>
                            <input type="number" name="vendor_commission_rate" class="form-control"
                                value="{{ old('vendor_commission_rate', $settings['vendor_commission_rate'] ?? 10) }}"
                                min="0" max="100" step="0.5">
                        </div>
                    </div>
                    </div>

                    <hr>
                    <h6 class="font-weight-bold text-secondary mb-3"><i class="fas fa-wallet mr-1"></i> Mipangilio ya Utoaji Pesa (Withdrawal Settings)</h6>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kiwango cha Chini cha Kutoa Pesa</label>
                                <div class="input-group">
                                    <input type="number" name="min_withdrawal" class="form-control"
                                           value="{{ old('min_withdrawal', $settings['min_withdrawal'] ?? 10000) }}"
                                           min="0" step="500">
                                    <div class="input-group-append">
                                        <span class="input-group-text">{{ $settings['currency'] ?? 'Tsh' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Makato ya Utoaji Pesa (%)</label>
                                <div class="input-group">
                                    <input type="number" name="withdrawal_fee" class="form-control"
                                           value="{{ old('withdrawal_fee', $settings['withdrawal_fee'] ?? 0) }}"
                                           min="0" step="0.1">
                                    <div class="input-group-append">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label>Njia za Malipo za Utoaji Pesa</label>
                        <div class="d-flex flex-wrap gap-3">
                            @php
                                $methodsRaw = $settings['withdrawal_methods'] ?? ['mpesa', 'tigopesa', 'airtelmoney', 'halopesa'];
                                $activeMethods = is_array($methodsRaw) ? $methodsRaw : [];
                            @endphp

                            <div class="custom-control custom-checkbox mr-3">
                                <input class="custom-control-input" type="checkbox" id="method_mpesa" name="withdrawal_methods[]" value="mpesa" {{ in_array('mpesa', $activeMethods, true) ? 'checked' : '' }}>
                                <label for="method_mpesa" class="custom-control-label">M-Pesa</label>
                            </div>
                            <div class="custom-control custom-checkbox mr-3">
                                <input class="custom-control-input" type="checkbox" id="method_tigo" name="withdrawal_methods[]" value="tigopesa" {{ in_array('tigopesa', $activeMethods, true) ? 'checked' : '' }}>
                                <label for="method_tigo" class="custom-control-label">Tigo Pesa</label>
                            </div>
                            <div class="custom-control custom-checkbox mr-3">
                                <input class="custom-control-input" type="checkbox" id="method_airtel" name="withdrawal_methods[]" value="airtelmoney" {{ in_array('airtelmoney', $activeMethods, true) ? 'checked' : '' }}>
                                <label for="method_airtel" class="custom-control-label">Airtel Money</label>
                            </div>
                            <div class="custom-control custom-checkbox mr-3">
                                <input class="custom-control-input" type="checkbox" id="method_halo" name="withdrawal_methods[]" value="halopesa" {{ in_array('halopesa', $activeMethods, true) ? 'checked' : '' }}>
                                <label for="method_halo" class="custom-control-label">Halotel (HaloPesa)</label>
                            </div>
                        </div>
                    </div>

            <label>Njia za Malipo kwa Wanunuzi</label>
            @php
                $allPay = ['Mpesa' => 'M-Pesa', 'Tigo' => 'Mix by Yas', 'Airtel' => 'Airtel Money', 'Halopesa' => 'HaloPesa'];
                $activePay = is_array($settings['payment_methods'] ?? null) ? $settings['payment_methods'] : array_keys($allPay);
            @endphp
            <div class="d-flex flex-wrap">
                @foreach($allPay as $value => $label)
                    <div class="custom-control custom-checkbox mr-3">
                        <input class="custom-control-input" type="checkbox" id="pay_{{ $value }}"
                            name="payment_methods[]" value="{{ $value }}"
                            {{ in_array($value, $activePay) ? 'checked' : '' }}>
                        <label for="pay_{{ $value }}" class="custom-control-label">{{ $label }}</label>
                    </div>
                @endforeach
            </div>
            <small class="text-muted">Mtandao usiowekwa tiki hautaonekana kwa mnunuzi. Angalau mmoja lazima uchaguliwe.</small>
        </div>
                </div>
            </div>

            {{-- SEHEMU 3: Welcome Page — Hero Section (Lugha Mbili) --}}
            <div class="card card-success card-outline card-tabs mt-4">
                <div class="card-header p-0 pt-1 border-bottom-0">
                    <ul class="nav nav-tabs" id="hero-tabs" role="tablist">
                        <li class="pt-2 px-3"><h5 class="card-title text-bold"><i class="fas fa-home mr-2 text-success"></i> Hero Section</h5></li>
                        <li class="nav-item">
                            <a class="nav-link active" id="hero-sw-tab" data-toggle="pill" href="#hero-sw" role="tab">🇹🇿 Kiswahili</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="hero-en-tab" data-toggle="pill" href="#hero-en" role="tab">🇬🇧 English</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="hero-tabContent">
                        
                        {{-- Swahili Tab --}}
                        <div class="tab-pane fade show active" id="hero-sw" role="tabpanel">
                            <div class="form-group">
                                <label>Kichwa Kikuu (Kiswahili)</label>
                                <input type="text" id="hero_title_sw" name="hero_title[sw]" class="form-control hero-input-trigger"
                                       value="{{ old('hero_title.sw', $settings['hero_title']['sw'] ?? 'Mayai Mabichi, Kuku Bora & Vifaranga') }}">
                            </div>

                            <div class="form-group">
                                <label>Maelezo ya Hero (Kiswahili)</label>
                                <textarea id="hero_subtitle_sw" name="hero_subtitle[sw]" rows="2" class="form-control hero-input-trigger">{{ old('hero_subtitle.sw', $settings['hero_subtitle']['sw'] ?? 'Nunua bidhaa bora za kuku na mayai moja kwa moja kutoka kwa wafugaji') }}</textarea>
                            </div>

                            <div class="form-group">
                                <label>Maandishi ya Kitufe (Kiswahili)</label>
                                <input type="text" id="hero_btn_label_sw" name="hero_btn_label[sw]" class="form-control hero-input-trigger"
                                       value="{{ old('hero_btn_label.sw', $settings['hero_btn_label']['sw'] ?? 'Nunua Sasa') }}">
                            </div>
                        </div>

                        {{-- English Tab --}}
                        <div class="tab-pane fade" id="hero-en" role="tabpanel">
                            <div class="form-group">
                                <label>Kichwa Kikuu (English)</label>
                                <input type="text" name="hero_title[en]" class="form-control"
                                       value="{{ old('hero_title.en', $settings['hero_title']['en'] ?? 'Fresh Eggs, Healthy Chicken & Chicks') }}">
                            </div>

                            <div class="form-group">
                                <label>Maelezo ya Hero (English)</label>
                                <textarea name="hero_subtitle[en]" rows="2" class="form-control">{{ old('hero_subtitle.en', $settings['hero_subtitle']['en'] ?? 'Buy quality poultry and egg products directly from farmers') }}</textarea>
                            </div>

                            <div class="form-group">
                                <label>Maandishi ya Kitufe (English)</label>
                                <input type="text" name="hero_btn_label[en]" class="form-control"
                                       value="{{ old('hero_btn_label.en', $settings['hero_btn_label']['en'] ?? 'Shop Now') }}">
                            </div>
                        </div>

                    </div>

                    <hr>

                    {{-- Colors Selection --}}
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Rangi ya Mwanzo</label>
                                <div class="input-group">
                                    <input type="color" id="hero_from_picker" class="form-control form-control-sm p-0 border-0" style="height:38px; cursor:pointer"
                                           value="{{ $settings['hero_color_from'] ?? '#16a34a' }}"
                                           oninput="document.getElementById('hero_from_text').value=this.value; updatePreview();">
                                    <input type="text" id="hero_from_text" name="hero_color_from" class="form-control"
                                           value="{{ old('hero_color_from', $settings['hero_color_from'] ?? '#16a34a') }}"
                                           oninput="document.getElementById('hero_from_picker').value=this.value; updatePreview();">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Rangi ya Mwisho</label>
                                <div class="input-group">
                                    <input type="color" id="hero_to_picker" class="form-control form-control-sm p-0 border-0" style="height:38px; cursor:pointer"
                                           value="{{ $settings['hero_color_to'] ?? '#059669' }}"
                                           oninput="document.getElementById('hero_to_text').value=this.value; updatePreview();">
                                    <input type="text" id="hero_to_text" name="hero_color_to" class="form-control"
                                           value="{{ old('hero_color_to', $settings['hero_color_to'] ?? '#059669') }}"
                                           oninput="document.getElementById('hero_to_picker').value=this.value; updatePreview();">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Background ya Button</label>
                                <div class="input-group">
                                    <input type="color" id="btn_bg_picker" class="form-control form-control-sm p-0 border-0" style="height:38px; cursor:pointer"
                                           value="{{ $settings['hero_btn_bg'] ?? '#ffffff' }}"
                                           oninput="document.getElementById('btn_bg_text').value=this.value; updatePreview();">
                                    <input type="text" id="btn_bg_text" name="hero_btn_bg" class="form-control"
                                           value="{{ old('hero_btn_bg', $settings['hero_btn_bg'] ?? '#ffffff') }}"
                                           oninput="document.getElementById('btn_bg_picker').value=this.value; updatePreview();">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Maandishi ya Button</label>
                                <div class="input-group">
                                    <input type="color" id="btn_text_picker" class="form-control form-control-sm p-0 border-0" style="height:38px; cursor:pointer"
                                           value="{{ $settings['hero_btn_text'] ?? '#15803d' }}"
                                           oninput="document.getElementById('btn_text_text').value=this.value; updatePreview();">
                                    <input type="text" id="btn_text_text" name="hero_btn_text" class="form-control"
                                           value="{{ old('hero_btn_text', $settings['hero_btn_text'] ?? '#15803d') }}"
                                           oninput="document.getElementById('btn_text_picker').value=this.value; updatePreview();">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Live Preview --}}
                    <div class="mt-2">
                        <label class="d-block mb-2">Live Preview (Kiswahili)</label>
                        <div id="hero-preview"
                             style="background: linear-gradient(to right, {{ $settings['hero_color_from'] ?? '#16a34a' }}, {{ $settings['hero_color_to'] ?? '#059669' }});
                                    padding: 25px; border-radius: 10px; text-align:center; color:white;">
                            <h4 id="prev-title" style="font-weight:bold; margin-bottom:8px;">
                                {{ $settings['hero_title']['sw'] ?? 'Mayai Mabichi, Kuku Bora & Vifaranga' }}
                            </h4>
                            <p id="prev-subtitle" style="margin-bottom:14px; opacity:0.9;">
                                {{ $settings['hero_subtitle']['sw'] ?? 'Nunua bidhaa bora za kuku na mayai moja kwa moja kutoka kwa wafugaji' }}
                            </p>
                            <span id="prev-btn"
                                  style="padding: 8px 20px; border-radius: 6px; font-weight:bold; display:inline-block;
                                         background: {{ $settings['hero_btn_bg'] ?? '#ffffff' }};
                                         color: {{ $settings['hero_btn_text'] ?? '#15803d' }};">
                                {{ $settings['hero_btn_label']['sw'] ?? 'Nunua Sasa' }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            {{-- SEHEMU 4: Mitandao ya Kijamii --}}
            <div class="card mt-4 mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-share-alt mr-2 text-info"></i> Mitandao ya Kijamii</h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label><i class="fab fa-facebook text-primary mr-1"></i> Facebook URL</label>
                        <input type="url" name="facebook_url" class="form-control"
                               value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}">
                    </div>
                    <div class="form-group">
                        <label><i class="fab fa-instagram text-danger mr-1"></i> Instagram URL</label>
                        <input type="url" name="instagram_url" class="form-control"
                               value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}">
                    </div>
                    <div class="form-group">
                        <label><i class="fab fa-youtube text-danger mr-1"></i> YouTube URL</label>
                        <input type="url" name="youtube_url" class="form-control"
                               value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}">
                    </div>
                                        <div class="form-group">
                        <label><i class="fab fa-tiktok text-dark mr-1"></i> TikTok URL</label>
                        <input type="url" name="tiktok_url" class="form-control"
                               value="{{ old('tiktok_url', $settings['tiktok_url'] ?? '') }}"
                               placeholder="https://www.tiktok.com/@username">
                    </div>

                    <div class="form-group mb-0">
                        <label><i class="fab fa-whatsapp text-success mr-1"></i> WhatsApp Namba</label>
                        <input type="text" name="whatsapp_number" class="form-control"
                               value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}"
                               placeholder="255712345678">
                    </div>
                </div>
            </div>

            {{-- SEHEMU: Muonekano wa Navbar --}}
<div class="card mt-4">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="fas fa-paint-brush mr-2 text-primary"></i> Muonekano wa Navbar</h5>
    </div>
    <div class="card-body">
        <div class="row">
            @php
                $navFields = [
                    'nav_bg'              => ['Background ya Navbar', '#ffffff'],
                    'nav_link_bg'         => ['Rangi ya Kiboksi cha Link', '#dcfce7'],
                    'nav_link_text'       => ['Rangi ya Maandishi ya Link', '#166534'],
                    'nav_link_hover_bg'   => ['Kiboksi (Hover / Active)', '#16a34a'],
                    'nav_link_hover_text' => ['Maandishi (Hover / Active)', '#ffffff'],
                    'logo_ring_color'     => ['Rangi ya Ring ya Logo', '#16a34a'],
                ];
            @endphp

            @foreach($navFields as $key => [$label, $default])
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{{ $label }}</label>
                        <div class="input-group">
                            <input type="color" id="{{ $key }}_picker"
                                   class="form-control form-control-sm p-0 border-0" style="height:38px; cursor:pointer"
                                   value="{{ $settings[$key] ?? $default }}"
                                   oninput="document.getElementById('{{ $key }}_text').value=this.value">
                            <input type="text" id="{{ $key }}_text" name="{{ $key }}" class="form-control"
                                   value="{{ old($key, $settings[$key] ?? $default) }}"
                                   oninput="document.getElementById('{{ $key }}_picker').value=this.value">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <small class="text-muted">Tip: Logo itaonekana kwenye duara lenye ring ya rangi hapo juu, hata kama ina background nyeupi.</small>
    </div>
</div>

        </div> {{-- mwisho wa col-md-8 --}}

        {{-- ===== KULIA: COL-MD-4 ===== --}}
        <div class="col-md-4">
            
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-image mr-2 text-success"></i> Logo & Favicon</h5>
                </div>
                <div class="card-body text-center">

                    <div class="mb-4">
                        <label class="d-block font-weight-bold mb-2">Logo ya Tovuti</label>
                        <div id="logo-preview-container" class="mb-2">
                            @if(!empty($settings['logo']))
                                <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" style="max-height:80px; object-fit:contain;">
                            @else
                                <div class="border rounded p-4 text-muted" style="min-height:80px; display:flex; align-items:center; justify-content:center;">
                                    <i class="fas fa-image fa-2x"></i>
                                </div>
                            @endif
                        </div>
                        <input type="file" name="logo" id="logo_input" class="form-control-file" accept="image/*">
                        @error('logo')<span class="text-danger small">{{ $message }}</span>@enderror
                    </div>

                    <hr>

                    <div class="mb-2">
                        <label class="d-block font-weight-bold mb-2">Favicon (Icon ya Tab)</label>
                        <div id="favicon-preview-container" class="mb-2">
                            @if(!empty($settings['favicon']))
                                <img src="{{ asset('storage/' . $settings['favicon']) }}" alt="Favicon" style="width:32px; height:32px; object-fit:contain;">
                            @else
                                <div class="border rounded p-2 text-muted mx-auto" style="width:40px; height:40px; display:flex; align-items:center; justify-content:center;">
                                    <i class="fas fa-globe"></i>
                                </div>
                            @endif
                        </div>
                        <input type="file" name="favicon" id="favicon_input" class="form-control-file" accept="image/*">
                        @error('favicon')<span class="text-danger small">{{ $message }}</span>@enderror
                    </div>

                </div>
            </div>

            <div class="card mt-4">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary btn-block btn-lg font-weight-bold">
                        <i class="fas fa-save mr-2"></i> Hifadhi Mipangilio
                    </button>
                </div>
            </div>

        </div> {{-- mwisho wa col-md-4 --}}

    </div>
</form>

@endsection

@push('js')
<script>
    function updatePreview() {
        var colorFrom = document.getElementById('hero_from_text').value || '#16a34a';
        var colorTo = document.getElementById('hero_to_text').value || '#059669';
        var btnBg = document.getElementById('btn_bg_text').value || '#ffffff';
        var btnText = document.getElementById('btn_text_text').value || '#15803d';

        var heroPreview = document.getElementById('hero-preview');
        var btnPreview = document.getElementById('prev-btn');

        if(heroPreview) {
            heroPreview.style.background = 'linear-gradient(to right, ' + colorFrom + ', ' + colorTo + ')';
        }
        if(btnPreview) {
            btnPreview.style.background = btnBg;
            btnPreview.style.color = btnText;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var titleInput = document.getElementById('hero_title_sw');
        var subtitleInput = document.getElementById('hero_subtitle_sw');
        var btnLabelInput = document.getElementById('hero_btn_label_sw');

        if(titleInput) {
            titleInput.addEventListener('input', function() {
                document.getElementById('prev-title').innerText = this.value || 'Mayai Mabichi, Kuku Bora & Vifaranga';
            });
        }

        if(subtitleInput) {
            subtitleInput.addEventListener('input', function() {
                document.getElementById('prev-subtitle').innerText = this.value || 'Nunua bidhaa bora za kuku na mayai moja kwa moja kutoka kwa wafugaji';
            });
        }

        if(btnLabelInput) {
            btnLabelInput.addEventListener('input', function() {
                document.getElementById('prev-btn').innerText = this.value || 'Nunua Sasa';
            });
        }
    });
</script>
@endpush