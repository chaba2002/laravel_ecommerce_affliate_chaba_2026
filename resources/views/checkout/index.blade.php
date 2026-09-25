@extends('layouts.app')

@section('title', __('Checkout') . ' - Leafellow')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="text-4xl font-bold mb-10">{{ __('Checkout') }}</h1>

    {{-- Fomu kuu imefungwa hapa ili ijumuishe taarifa zote na oda summary kwa pamoja --}}
    <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            <!-- Safu ya Kwanza: Form ya Taarifa za Oda na Malipo -->
            <div>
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

                {{-- Anwani ya Mteja --}}
                <div class="bg-white rounded-2xl shadow p-8">
                    <h2 class="text-2xl font-semibold mb-2">{{ __('Taarifa za Eneo') }}</h2>
                    <p class="text-sm text-gray-500 mb-6">{{ __('Tafadhali jaza taarifa za eneo lako kikamilifu.') }}</p>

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
                        <div>
                            <label class="block text-sm font-medium mb-2">{{ __('Namba ya Simu ya Malipo') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="phone"
                                   value="{{ old('phone', auth()->user()?->phone) }}" required
                                   placeholder="07XXXXXXXX"
                                   class="w-full border rounded-2xl px-4 py-3 focus:outline-none focus:border-green-500">
                            <span class="text-xs text-gray-500 mt-1 block">{{ __('Weka namba itakayotumika kupokea MNO Prompt ya kuweka PIN.') }}</span>
                        </div>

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

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @php $selectedProvider = old('provider', 'Mpesa'); @endphp

                        <label class="payment-card border rounded-2xl p-4 cursor-pointer transition">
                            <input type="radio" name="provider" value="Mpesa" {{ strtolower($selectedProvider) == 'mpesa' ? 'checked' : '' }} class="hidden" onchange="highlightCard(this)">
                            <div class="text-center">
                                <i class="fas fa-mobile-alt text-2xl text-red-600 mb-1"></i>
                                <p class="font-semibold text-sm">M-Pesa</p>
                            </div>
                        </label>

                        <label class="payment-card border rounded-2xl p-4 cursor-pointer transition">
                            <input type="radio" name="provider" value="Tigo" {{ strtolower($selectedProvider) == 'tigo' ? 'checked' : '' }} class="hidden" onchange="highlightCard(this)">
                            <div class="text-center">
                                <i class="fas fa-mobile-alt text-2xl text-blue-600 mb-1"></i>
                                <p class="font-semibold text-sm">Mix by Yas</p>
                            </div>
                        </label>

                        <label class="payment-card border rounded-2xl p-4 cursor-pointer transition">
                            <input type="radio" name="provider" value="Airtel" {{ strtolower($selectedProvider) == 'airtel' ? 'checked' : '' }} class="hidden" onchange="highlightCard(this)">
                            <div class="text-center">
                                <i class="fas fa-mobile-alt text-2xl text-red-500 mb-1"></i>
                                <p class="font-semibold text-sm">Airtel Money</p>
                            </div>
                        </label>

                        <label class="payment-card border rounded-2xl p-4 cursor-pointer transition">
                            <input type="radio" name="provider" value="Halopesa" {{ strtolower($selectedProvider) == 'halopesa' ? 'checked' : '' }} class="hidden" onchange="highlightCard(this)">
                            <div class="text-center">
                                <i class="fas fa-mobile-alt text-2xl text-orange-500 mb-1"></i>
                                <p class="font-semibold text-sm">HaloPesa</p>
                            </div>
                        </label>
                    </div>

                    {{-- Kitufe cha Kulipa kimehamishwa hapa chini ya sehemu ya mitandao ya simu --}}
                    <button type="submit"
                            class="w-full mt-8 bg-green-600 hover:bg-green-700 text-white py-5 rounded-2xl text-xl font-semibold transition shadow-lg">
                        {{ __('Thibitisha & Lipa') }}
                    </button>
                </div>
            </div>

            <!-- Safu ya Pili: Order Summary (Imebaki peke yake upande wa kulia) -->
            <div>
                @include('cart.partials.summary')
            </div>
        </div>
    </form>
</div>

<script>
const locationsData = @json($locations);
const shippingRatesData = @json($shippingRates);
const originRegionData = "{{ $originRegion ?? 'Dar es Salaam' }}";

@php
    $cartCategories = [];
    if (isset($cart) && $cart->items) {
        foreach ($cart->items as $item) {
            if ($item->product && $item->product->category) {
                $cat = $item->product->category;
                $catId = $cat->id;
                if (!isset($cartCategories[$catId])) {
                    $cartCategories[$catId] = [
                        'qty'              => 0,
                        'extra_cost'       => (float) ($cat->extra_shipping_cost ?? 0),
                        'min_qty'          => (int) ($cat->min_qty_for_extra_cost ?? 1),
                        'threshold'        => (int) ($cat->discount_qty_threshold ?? 0),
                        'discount_percent' => (float) ($cat->discount_percentage ?? 0),
                    ];
                }
                $cartCategories[$catId]['qty'] += $item->quantity;
            }
        }
    }
@endphp

const cartCategoriesData = @json(array_values($cartCategories));

function calculateCategoryExtraCost() {
    let totalExtra = 0;
    cartCategoriesData.forEach(cat => {
        if (cat.qty >= cat.min_qty) {
            let catCost = cat.qty * cat.extra_cost;
            if (cat.threshold > 0 && cat.qty >= cat.threshold && cat.discount_percent > 0) {
                let discountAmount = catCost * (cat.discount_percent / 100);
                catCost -= discountAmount;
            }
            totalExtra += catCost;
        }
    });
    return totalExtra;
}

function getShippingFeeForRegion(userSelectedRegion) {
    if (!userSelectedRegion || !shippingRatesData || !Array.isArray(shippingRatesData)) {
        return 0;
    }
    
    let foundRate = shippingRatesData.find(rate => 
        rate.to_region && rate.to_region.trim().toLowerCase() === userSelectedRegion.trim().toLowerCase() &&
        rate.from_region && rate.from_region.trim().toLowerCase() === originRegionData.trim().toLowerCase()
    );

    if (!foundRate) {
        foundRate = shippingRatesData.find(rate => 
            rate.to_region && rate.to_region.trim().toLowerCase() === userSelectedRegion.trim().toLowerCase()
        );
    }

    return foundRate ? parseFloat(foundRate.cost) : 0;
}

function updateSummaryTotals() {
    const shippingCheckbox = document.getElementById('needs_shipping_checkbox');
    const subtotalEl = document.getElementById('summary-subtotal');
    const deliveryFeeEl = document.getElementById('summary-delivery-fee');
    const totalEl = document.getElementById('summary-total');
    const regionSelect = document.getElementById('region');

    if (!subtotalEl || !deliveryFeeEl || !totalEl) return;

    const subtotal = parseFloat(subtotalEl.getAttribute('data-value')) || 0;
    const isChecked = shippingCheckbox ? shippingCheckbox.checked : true;

    let currentFee = 0;
    if (isChecked) {
        let baseFee = (regionSelect && regionSelect.value) ? getShippingFeeForRegion(regionSelect.value) : 0;
        let categoryExtraCost = calculateCategoryExtraCost();
        currentFee = baseFee + categoryExtraCost;
    }

    deliveryFeeEl.textContent = new Intl.NumberFormat().format(currentFee);
    
    let grandTotal = subtotal + currentFee;
    totalEl.textContent = new Intl.NumberFormat().format(grandTotal);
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

document.addEventListener('DOMContentLoaded', function() {
    const regionSelect = document.getElementById('region');
    const oldDistrict = "{{ old('district') }}";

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