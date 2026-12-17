@extends('layouts.app')

@section('title', __('Checkout') . ' - Leafellow')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="text-4xl font-bold mb-10">{{ __('Checkout') }}</h1>

    <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
        @csrf

        {{-- Tumetumia flex au grid maalum ili kudhibiti mpangilio kwenye simu na kompyuta --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            <!-- Safu ya Kwanza: Form ya Taarifa za Oda na Malipo -->
            <div class="flex flex-col">
                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
                        <ul class="list-disc list-inside text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
                        {{ session('error') }}
                    </div>
                @endif
                        
                {{-- Guest fields --}}
                @guest
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">{{ __('Jina Lako') }} <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full border rounded-2xl px-4 py-3 focus:outline-none focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">{{ __('Barua Pepe') }}</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('Mfano: jina@gmail.com') }}"
                            class="w-full border rounded-2xl px-4 py-3 focus:outline-none focus:border-green-500">
                    </div>
                </div>
                @else
                <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                @endguest

                            <div>
                            <label class="block text-sm font-medium mb-2">{{ __('Namba ya Simu') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="phone"
                                   value="{{ old('phone', auth()->user()?->phone) }}" required
                                   placeholder="07XXXXXXXX"
                                   class="w-full border rounded-2xl px-4 py-3 focus:outline-none focus:border-green-500">
                            <span class="text-xs text-gray-500 mt-1 block">{{ __('Weka namba itakayotumika kupokea MNO Prompt ya kuweka PIN.') }}</span>
                        </div>

                {{-- Anwani ya Mteja --}}
                <div class="bg-white rounded-2xl shadow p-8">
                    <h2 class="text-2xl font-semibold mb-2">{{ __('Taarifa za Eneo') }}</h2>
                    <p class="text-sm text-gray-500 mb-6">{{ __('Tafadhali jaza taarifa za eneo lako au tumia GPS ya simu yako kujaza moja kwa moja.') }}</p>

                    {{-- Kitufe cha GPS --}}
                    <div class="mb-6">
                        <button type="button" onclick="getCurrentLocation()"
                                class="w-full sm:w-auto flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-medium transition shadow">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ __('Tumia Eneo Langu la Sasa (GPS/Simu)') }}
                        </button>
                        <span id="gps-status" class="text-xs text-gray-500 mt-2 block"></span>
                    </div>

                    <div class="relative my-4">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                        <div class="relative flex justify-center text-sm"><span class="px-2 bg-white text-gray-500">au jaza wewe mwenyewe hapa chini</span></div>
                    </div>

                    @auth
                        @if($addresses && $addresses->count() > 0)
                        <div class="mb-6">
                            <label class="block text-sm font-medium mb-3">{{ __('Tumia Anwani Iliyohifadhiwa') }}</label>
                            <div class="space-y-3">
                                @foreach($addresses as $addr)
                                <label class="flex items-start gap-3 border rounded-xl p-4 cursor-pointer hover:border-green-400 transition address-card {{ $addr->is_default ? 'border-green-500 bg-green-50' : '' }}"
                                       onclick="fillAddress('{{ addslashes($addr->region) }}','{{ addslashes($addr->district) }}','{{ addslashes($addr->ward) }}','{{ addslashes($addr->street) }}', this)">
                                    <input type="radio" name="saved_address_id" value="{{ $addr->id }}"
                                           class="mt-1" {{ $addr->is_default ? 'checked' : '' }}>
                                    <div class="text-sm">
                                        <p class="font-medium">{{ $addr->region }}, {{ $addr->district }}</p>
                                        <p class="text-gray-500">{{ $addr->ward }}{{ $addr->street ? ', ' . $addr->street : '' }}</p>
                                        @if($addr->is_default)
                                            <span class="text-xs text-green-600 font-medium">★ {{ __('Kuu') }}</span>
                                        @endif
                                    </div>
                                </label>
                                @endforeach
                                <label class="flex items-center gap-3 border rounded-xl p-4 cursor-pointer hover:border-green-400 transition address-card"
                                       onclick="clearAddress(this)">
                                    <input type="radio" name="saved_address_id" value="">
                                    <span class="text-sm font-medium text-green-600">+ {{ __('Ingiza Anwani Mpya') }}</span>
                                </label>
                            </div>
                        </div>
                        <hr class="my-6">
                        @endif
                    @endauth

                    <div class="space-y-5">
                        {{-- Mkoa Dropdown --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">{{ __('Mkoa') }} <span class="text-red-500">*</span></label>
                            <select id="region" name="region" required onchange="onRegionChange()"
                                    class="w-full border rounded-2xl px-4 py-3 focus:outline-none focus:border-green-500 bg-white">
                                <option value="">{{ __('-- Chagua Mkoa --') }}</option>
                                @if(is_array($locations))
                                    @foreach($locations as $regionKey => $districts)
                                        @php
                                            $regionName = is_string($regionKey) ? $regionKey : (is_array($districts) && isset($districts['name']) ? $districts['name'] : $districts);
                                        @endphp
                                        <option value="{{ $regionName }}" {{ old('region') == $regionName ? 'selected' : '' }}>
                                            {{ __($regionName) }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        {{-- Wilaya Dropdown --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">{{ __('Wilaya') }} <span class="text-red-500">*</span></label>
                            <select id="district" name="district" required
                                    class="w-full border rounded-2xl px-4 py-3 focus:outline-none focus:border-green-500 bg-white">
                                <option value="">{{ __('-- Chagua Wilaya --') }}</option>
                            </select>
                        </div>

                        {{-- Kata --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">{{ __('Kata') }} <span class="text-red-500">*</span></label>
                            <input type="text" id="ward" name="ward"
                                   value="{{ old('ward') }}" required
                                   placeholder="{{ __('Mfano: Mikocheni') }}"
                                   class="w-full border rounded-2xl px-4 py-3 focus:outline-none focus:border-green-500">
                        </div>

                        {{-- Mtaa --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">{{ __('Mtaa / Barabara') }}</label>
                            <input type="text" id="street" name="street"
                                   value="{{ old('street') }}"
                                   placeholder="{{ __('Mfano: Barabara ya Bagamoyo') }}"
                                   class="w-full border rounded-2xl px-4 py-3 focus:outline-none focus:border-green-500">
                        </div>

                        {{-- Maelezo --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">{{ __('Maelezo ya Ziada (Maelekezo)') }}</label>
                            <textarea id="address_notes" name="address_notes" rows="2"
                                    placeholder="{{ __('Mfano: Nyumba ya bluu, karibu na msikiti au kanisa') }}"
                                    class="w-full border rounded-2xl px-4 py-3 focus:outline-none focus:border-green-500">{{ old('address_notes') }}</textarea>
                        </div>

                        {{-- Simu ya Malipo --}}
                        

                        @auth
                        <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                            <input type="checkbox" name="save_address" value="1" class="rounded">
                            {{ __('Hifadhi anwani hii kwa matumizi ya baadaye') }}
                        </label>
                        @endauth
                    </div>
                </div>

                <!-- Payment Method Selection -->
                <div class="bg-white rounded-2xl shadow p-8 mt-8">
                    <h2 class="text-2xl font-semibold mb-2">{{ __('Njia ya Malipo (ClickPesa)') }}</h2>
                    <p class="text-sm text-gray-500 mb-6">{{ __('Chagua mtandao wa simu unaotumia kufanya malipo:') }}</p>

                

                    {{-- 🌟 Kitufe hiki kimeondolewa hapa kwenye simu ili kije kukaa chini ya Order Summary --}}
                    <div class="hidden lg:block mt-8">
                        <button type="submit"
                                class="w-full bg-green-600 hover:bg-green-700 text-white py-5 rounded-2xl text-xl font-semibold transition shadow-lg">
                            {{ __('Endelea na Malipo') }}
                        </button>
                    </div>
                </div>
            </div>

       
                {{-- 🌟 Kitufe hiki kinaonekana chini ya Order Summary kwenye simu (mobile), na kinajificha kwenye kompyuta (desktop) --}}
                <div class="block lg:hidden mt-6">
                    <button type="submit"
                            class="w-full bg-green-600 hover:bg-green-700 text-white py-5 rounded-2xl text-xl font-semibold transition shadow-lg">
                        {{ __('Thibitisha & Lipa') }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
const locationsData = @json($locations);
const calculateShippingUrl = "{{ Route::has('checkout.calculate-shipping') ? route('checkout.calculate-shipping') : url('/checkout/calculate-shipping') }}";
let shippingReqId = 0;

function fmtNumber(n) {
    return new Intl.NumberFormat().format(n);
}

async function updateSummaryTotals() {
    const shippingCheckbox = document.getElementById('needs_shipping_checkbox');
    const subtotalEl    = document.getElementById('summary-subtotal');
    const deliveryFeeEl = document.getElementById('summary-delivery-fee');
    const totalEl       = document.getElementById('summary-total');
    const regionSelect  = document.getElementById('region');

    if (!subtotalEl || !deliveryFeeEl || !totalEl) return;

    let errEl = document.getElementById('shipping-error');
    if (!errEl) {
        errEl = document.createElement('p');
        errEl.id = 'shipping-error';
        errEl.className = 'text-xs text-red-600 mt-1';
        const row = deliveryFeeEl.parentElement;
        if (row && row.parentElement) row.parentElement.insertBefore(errEl, row.nextSibling);
    }
    errEl.textContent = '';

    const subtotal = parseFloat(subtotalEl.getAttribute('data-value')) || 0;
    const needs    = shippingCheckbox ? shippingCheckbox.checked : true;
    const region   = regionSelect ? regionSelect.value : '';

    if (!needs || !region) {
        shippingReqId++;
        deliveryFeeEl.textContent = fmtNumber(0);
        totalEl.textContent = fmtNumber(subtotal);
        return;
    }

    const myReq = ++shippingReqId;

    try {
        const token = document.querySelector('#checkout-form input[name="_token"]')?.value || '';

        const res = await fetch(calculateShippingUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new URLSearchParams({ region: region, needs_shipping: '1', _token: token })
        });
        const data = await res.json();

        if (myReq !== shippingReqId) return;

        if (data.error || !res.ok || typeof data.delivery_fee === 'undefined') {
            console.error('Shipping calc failed:', res.status, data);
            deliveryFeeEl.textContent = fmtNumber(0);
            totalEl.textContent = fmtNumber(subtotal);
            errEl.textContent = data.error || 'Imeshindikana kukokotoa usafiri. Tafadhali jaribu tena.';
            return;
        }

        deliveryFeeEl.textContent = fmtNumber(data.delivery_fee) + (data.free_delivery ? ' (BURE)' : '');
        totalEl.textContent = fmtNumber(data.total);
    } catch (e) {
        console.error('Shipping calc error:', e);
        errEl.textContent = 'Imeshindikana kukokotoa usafiri. Tafadhali jaribu tena.';
    }
}

function populateDistricts(selectedRegion, selectedDistrict = '') {
    const districtSelect = document.getElementById('district');
    if (!districtSelect) return;

    districtSelect.innerHTML = '<option value="">-- Chagua Wilaya --</option>';

    if (!selectedRegion || !locationsData) return;

    let districts = locationsData[selectedRegion];

    if (!districts && typeof locationsData === 'object') {
        for (let key in locationsData) {
            if (key.toLowerCase() === selectedRegion.toLowerCase()) {
                districts = locationsData[key];
                break;
            }
        }
    }

    if (!districts && Array.isArray(locationsData)) {
        const found = locationsData.find(item => (item.name || item.region || '').toLowerCase() === selectedRegion.toLowerCase());
        if (found) districts = found.districts;
    }

    if (!districts || !Array.isArray(districts)) return;

    districts.forEach(district => {
        const option = document.createElement('option');
        const districtName = typeof district === 'string' ? district : (district.name || district.district || '');

        if (!districtName) return;

        option.value = districtName;
        option.textContent = districtName;

        if (selectedDistrict && selectedDistrict.toLowerCase() === districtName.toLowerCase()) {
            option.selected = true;
        }

        districtSelect.appendChild(option);
    });
}

function onRegionChange() {
    const regionSelect = document.getElementById('region');
    if (regionSelect) {
        populateDistricts(regionSelect.value);
    }
    updateSummaryTotals();
}

function fillAddress(region, district, ward, street, labelEl) {
    document.querySelectorAll('.address-card').forEach(card => {
        card.classList.remove('border-green-500', 'bg-green-50');
    });
    if (labelEl) {
        labelEl.classList.add('border-green-500', 'bg-green-50');
    }

    const regionSelect = document.getElementById('region');
    if (regionSelect) {
        regionSelect.value = region;
    }

    populateDistricts(region, district);

    const wardEl = document.getElementById('ward');
    if (wardEl) wardEl.value = ward || '';

    const streetEl = document.getElementById('street');
    if (streetEl) streetEl.value = street || '';

    updateSummaryTotals();
}

function clearAddress(labelEl) {
    document.querySelectorAll('.address-card').forEach(card => {
        card.classList.remove('border-green-500', 'bg-green-50');
    });
    if (labelEl) {
        labelEl.classList.add('border-green-500', 'bg-green-50');
    }

    const regionSelect = document.getElementById('region');
    if (regionSelect) regionSelect.value = '';

    populateDistricts('');

    const districtEl = document.getElementById('district');
    if (districtEl) districtEl.value = '';

    const wardEl = document.getElementById('ward');
    if (wardEl) wardEl.value = '';

    const streetEl = document.getElementById('street');
    if (streetEl) streetEl.value = '';

    updateSummaryTotals();
}

function highlightCard(input) {
    document.querySelectorAll('.payment-card').forEach(card => {
        card.classList.remove('border-2', 'border-green-500', 'bg-green-50');
        card.classList.add('border');
    });

    if (input && input.checked) {
        const parent = input.closest('.payment-card');
        if (parent) {
            parent.classList.add('border-2', 'border-green-500', 'bg-green-50');
            parent.classList.remove('border');
        }
    }
}

function getCurrentLocation() {
    const statusEl = document.getElementById('gps-status');

    if (!navigator.geolocation) {
        statusEl.textContent = "Kifaa chako hakihimili huduma ya GPS.";
        statusEl.className = "text-xs text-red-500 mt-2 block";
        return;
    }

    statusEl.textContent = "Inatafuta eneo lako la sasa... Tafadhali ruhusu kupata eneo.";
    statusEl.className = "text-xs text-blue-500 mt-2 block";

    navigator.geolocation.getCurrentPosition(function(position) {
        const lat = position.coords.latitude;
        const lng = position.coords.longitude;

        statusEl.textContent = "Eneo limepatikana! Linatafuta Mkoa na Wilaya...";

        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
            headers: { 'Accept-Language': 'en' }
        })
        .then(response => response.json())
        .then(data => {
            if (data && data.address) {
                const addr = data.address;
                let detectedRegion = addr.state || addr.region || addr.county || addr.city || "";
                let detectedDistrict = addr.city || addr.town || addr.county || addr.municipality || addr.suburb || "";
                let detectedWard = addr.suburb || addr.neighbourhood || addr.quarter || addr.city_district || addr.village || addr.hamlet || addr.borough || "";
                let detectedStreet = addr.road || addr.residential || addr.pedestrian || addr.footway || addr.path || "";

                let cleanRegion = "";
                const regLower = detectedRegion.toLowerCase();

                if (regLower.includes("dar es salaam") || regLower.includes("dar")) cleanRegion = "Dar es Salaam";
                else if (regLower.includes("arusha")) cleanRegion = "Arusha";
                else if (regLower.includes("dodoma")) cleanRegion = "Dodoma";
                else if (regLower.includes("mwanza")) cleanRegion = "Mwanza";
                else if (regLower.includes("mbeya")) cleanRegion = "Mbeya";
                else if (regLower.includes("kilimanjaro") || regLower.includes("moshi")) cleanRegion = "Kilimanjaro";
                else if (regLower.includes("morogoro")) cleanRegion = "Morogoro";
                else if (regLower.includes("tanga")) cleanRegion = "Tanga";
                else if (regLower.includes("tabora")) cleanRegion = "Tabora";
                else if (regLower.includes("iringa")) cleanRegion = "Iringa";
                else {
                    cleanRegion = detectedRegion.replace("Region", "").replace("Province", "").trim();
                }

                const regionSelect = document.getElementById('region');
                let regionFound = false;
                if (regionSelect && cleanRegion) {
                    for (let i = 0; i < regionSelect.options.length; i++) {
                        let optVal = regionSelect.options[i].value.trim();
                        if (!optVal) continue;
                        if (optVal.toLowerCase() === cleanRegion.toLowerCase() || optVal.toLowerCase().includes(cleanRegion.toLowerCase()) || cleanRegion.toLowerCase().includes(optVal.toLowerCase())) {
                            regionSelect.selectedIndex = i;
                            onRegionChange();
                            regionFound = true;
                            break;
                        }
                    }
                }

                setTimeout(() => {
                    const districtSelect = document.getElementById('district');
                    let districtFound = false;
                    if (districtSelect && detectedDistrict) {
                        for (let j = 0; j < districtSelect.options.length; j++) {
                            let distVal = districtSelect.options[j].value.trim();
                            if (!distVal) continue;
                            if (distVal.toLowerCase() === detectedDistrict.toLowerCase() || distVal.toLowerCase().includes(detectedDistrict.toLowerCase()) || detectedDistrict.toLowerCase().includes(distVal.toLowerCase())) {
                                districtSelect.selectedIndex = j;
                                districtFound = true;
                                break;
                            }
                        }
                    }

                    if (regionFound) {
                        const chosenRegion = regionSelect.options[regionSelect.selectedIndex].text;
                        if (districtFound) {
                            const chosenDistrict = districtSelect.options[districtSelect.selectedIndex].text;
                            statusEl.textContent = `Eneo limepatikana: Mkoa wa ${chosenRegion}, Wilaya ya ${chosenDistrict}.`;
                        } else {
                            statusEl.textContent = `Mkoa umepatikana: ${chosenRegion}. Tafadhali chagua Wilaya mwenyewe.`;
                        }
                        statusEl.className = "text-xs text-green-600 mt-2 block font-medium";
                    } else {
                        statusEl.textContent = "Imeshindikana kutambua Mkoa wako moja kwa moja. Tafadhali chagua Mkoa na Wilaya mwenyewe.";
                        statusEl.className = "text-xs text-orange-600 mt-2 block font-medium";
                    }
                }, 400);

                if (detectedWard) document.getElementById('ward').value = detectedWard;
                if (detectedStreet) document.getElementById('street').value = detectedStreet;
            } else {
                statusEl.textContent = "Imeshindikana kusoma maelezo ya eneo.";
                statusEl.className = "text-xs text-red-500 mt-2 block";
            }
        })
        .catch(err => {
            console.error("GPS Fetch Error:", err);
            statusEl.textContent = "Kosa limetokea wakati wa kuunganisha na mtandao.";
            statusEl.className = "text-xs text-red-500 mt-2 block";
        });

    }, function(error) {
        statusEl.textContent = "Imeshindikana kupata eneo lako. Ruhusu GPS kwenye kivinjari.";
        statusEl.className = "text-xs text-red-500 mt-2 block";
    }, { timeout: 10000, enableHighAccuracy: true });
}

document.addEventListener('DOMContentLoaded', function() {
    const regionSelect = document.getElementById('region');
    const oldDistrict = @json(old('district', ''));

    if (regionSelect && regionSelect.value) {
        populateDistricts(regionSelect.value, oldDistrict);
    } else {
        const defaultRadio = document.querySelector('input[name="saved_address_id"]:checked');
        if (defaultRadio) {
            const label = defaultRadio.closest('label');
            if (label) label.click();
        }
    }

    const checkedRadio = document.querySelector('input[name="provider"]:checked');
    if (checkedRadio) {
        highlightCard(checkedRadio);
    }

    const shippingCheckbox = document.getElementById('needs_shipping_checkbox');
    if (shippingCheckbox) {
        shippingCheckbox.addEventListener('change', updateSummaryTotals);
    }

    updateSummaryTotals();
});
</script>
@endsection