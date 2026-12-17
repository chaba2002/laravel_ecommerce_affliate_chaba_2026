@extends('adminlte::page')

@section('title', __('Mizigo Niliyokabidhiwa') . ' - Leafellow')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center">
            <div class="header-icon">
                <i class="fas fa-truck-fast"></i>
            </div>
            <div class="ml-3">
                <h1 class="mb-0">{{ __('Mizigo Niliyokabidhiwa') }}</h1>
                <small class="text-muted">{{ __('Simamia usafirishaji wako kwa urahisi') }}</small>
            </div>
        </div>
        <span class="count-badge">
            <i class="fas fa-box"></i>
            {{ count($orders) }} {{ __('Oda') }}
        </span>
    </div>
@endsection

@section('content')
<style>
    :root {
        --primary: #4f46e5;
        --primary-dark: #4338ca;
        --success: #10b981;
        --success-dark: #059669;
        --warning: #f59e0b;
        --info: #3b82f6;
        --dark: #1e293b;
        --light-bg: #f8fafc;
        --border: #e2e8f0;
    }

    .header-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.4rem;
        box-shadow: 0 8px 20px -6px rgba(79, 70, 229, 0.5);
    }

    .count-badge {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: #fff;
        padding: 10px 20px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.9rem;
        box-shadow: 0 8px 20px -6px rgba(245, 158, 11, 0.5);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .delivery-wrapper {
        max-width: 720px;
        margin: 0 auto;
        padding: 8px 16px 40px;
    }

    .info-banner {
        background: linear-gradient(135deg, #eff6ff 0%, #e0e7ff 100%);
        border: 1px solid #c7d2fe;
        border-radius: 16px;
        padding: 14px 18px;
        color: #3730a3;
        font-size: 0.875rem;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
    }

    .info-banner i {
        font-size: 1.1rem;
        margin-top: 2px;
        color: #4f46e5;
    }

    #ping-status {
        border-radius: 14px;
        border: none;
        padding: 14px 18px;
        font-weight: 500;
        box-shadow: 0 10px 25px -10px rgba(0, 0, 0, 0.15);
        animation: slideDown 0.35s ease-out;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .order-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid var(--border);
        padding: 22px;
        margin-bottom: 18px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }

    .order-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg, #6366f1 0%, #8b5cf6 100%);
    }

    .order-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 40px -15px rgba(79, 70, 229, 0.2);
        border-color: #c7d2fe;
    }

    .order-number {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 8px;
        letter-spacing: 0.3px;
    }

    .order-number i {
        color: var(--primary);
        font-size: 0.95rem;
    }

    .order-meta {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-top: 12px;
    }

    .order-meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        color: #64748b;
    }

    .order-meta-item i {
        width: 16px;
        text-align: center;
        font-size: 0.85rem;
    }

    .order-meta-item .icon-address { color: #ef4444; }
    .order-meta-item .icon-phone { color: var(--success); }

    .order-meta-item a {
        color: var(--dark);
        font-weight: 600;
        text-decoration: none;
    }

    .order-meta-item a:hover {
        color: var(--primary);
    }

    .status-pill {
        font-size: 0.72rem;
        padding: 6px 14px;
        border-radius: 999px;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-pill::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }

    .status-shipped {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-processing {
        background: #fef3c7;
        color: #b45309;
    }

    .action-stack {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 18px;
    }

    .btn-action {
        width: 100%;
        padding: 13px 20px;
        border-radius: 14px;
        font-weight: 600;
        font-size: 0.88rem;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .btn-action::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .btn-action:hover::after {
        left: 100%;
    }

    .btn-action:active {
        transform: scale(0.97);
    }

    .btn-primary {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        box-shadow: 0 8px 20px -8px rgba(79, 70, 229, 0.6);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        box-shadow: 0 12px 25px -8px rgba(79, 70, 229, 0.7);
        transform: translateY(-1px);
    }

    .btn-dark {
        background: linear-gradient(135deg, #334155 0%, #1e293b 100%);
        box-shadow: 0 8px 20px -8px rgba(30, 41, 59, 0.5);
    }

    .btn-dark:hover {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        box-shadow: 0 12px 25px -8px rgba(30, 41, 59, 0.6);
        transform: translateY(-1px);
    }

    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 8px 20px -8px rgba(16, 185, 129, 0.6);
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        box-shadow: 0 12px 25px -8px rgba(16, 185, 129, 0.7);
        transform: translateY(-1px);
    }

    .auto-ping-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        background: #f1f5f9;
        border-radius: 12px;
        border: 1px solid var(--border);
        transition: all 0.2s;
    }

    .auto-ping-row:hover {
        background: #e2e8f0;
    }

    .auto-ping-row input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--success);
        cursor: pointer;
        border-radius: 6px;
    }

    .auto-ping-row label {
        font-size: 0.8rem;
        color: #475569;
        cursor: pointer;
        user-select: none;
        font-weight: 500;
        margin: 0;
    }

    .empty-state {
        background: #ffffff;
        border-radius: 24px;
        border: 2px dashed #cbd5e1;
        padding: 60px 24px;
        text-align: center;
        color: #94a3b8;
        transition: all 0.3s;
    }

    .empty-state:hover {
        border-color: #a5b4fc;
        background: #f8faff;
    }

    .empty-state-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        border-radius: 24px;
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6366f1;
        font-size: 2rem;
    }

    .empty-state h5 {
        color: #334155;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .empty-state p {
        color: #94a3b8;
        font-size: 0.875rem;
        margin: 0;
    }

    @media (max-width: 576px) {
        .header-icon { width: 44px; height: 44px; font-size: 1.15rem; }
        .order-card { padding: 18px; border-radius: 16px; }
        .count-badge { padding: 8px 16px; font-size: 0.8rem; }
    }
</style>

<div class="delivery-wrapper">

    <div class="info-banner">
        <i class="fas fa-satellite-dish"></i>
        <div>
            {{ __('Bofya vitufe hapa chini kutuma eneo lako la GPS ili mteja aone mzigo unavyosafiri.') }}
        </div>
    </div>

    {{-- Sehemu ya kuonyesha ujumbe wa hali ya GPS --}}
    <div id="ping-status" class="alert d-none" role="alert"></div>

    @forelse($orders as $order)
        <div class="order-card" data-order-id="{{ $order->id }}">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <div class="order-number">
                        <i class="fas fa-receipt"></i>
                        {{ $order->order_number }}
                    </div>
                    <div class="order-meta">
                        <div class="order-meta-item">
                            <i class="fas fa-map-marker-alt icon-address"></i>
                            <span>{{ $order->shipping_address }}</span>
                        </div>
                        <div class="order-meta-item">
                            <i class="fas fa-phone-alt icon-phone"></i>
                            <a href="tel:{{ $order->phone }}">{{ $order->phone }}</a>
                        </div>
                    </div>
                </div>
                <div>
                    <span class="status-pill {{ $order->order_status === 'shipped' ? 'status-shipped' : 'status-processing' }}">
                        {{ $order->order_status === 'shipped' ? __('Njiani') : __('Inaandaliwa') }}
                    </span>
                </div>
            </div>

            <div class="action-stack">
                @if($order->order_status === 'processing')
                    <button type="button" onclick="sendPing({{ $order->id }}, 'Ameondoka')" class="btn-action btn-primary">
                        <i class="fas fa-shipping-fast"></i> {{ __('Nimeondoka') }}
                    </button>
                @else
                    <button type="button" onclick="sendPing({{ $order->id }}, 'Njiani')" class="btn-action btn-dark">
                        <i class="fas fa-location-arrow"></i> {{ __('Tuma Eneo Langu Sasa') }}
                    </button>

                    <div class="auto-ping-row">
                        <input type="checkbox" id="autoPing_{{ $order->id }}" class="auto-ping"
                               data-order-id="{{ $order->id }}" onchange="toggleAutoPing(this)">
                        <label for="autoPing_{{ $order->id }}">
                            <i class="fas fa-sync-alt text-success mr-1"></i>
                            {{ __('Tuma eneo kiotomatiki kila dakika 2') }}
                        </label>
                    </div>

                    <button type="button" onclick="confirmArrival({{ $order->id }})" class="btn-action btn-success">
                        <i class="fas fa-check-circle"></i> {{ __('Nimefika kwa Mteja') }}
                    </button>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-box-open"></i>
            </div>
            <h5>{{ __('Hakuna Mizigo') }}</h5>
            <p>{{ __('Huna mzigo uliokabidhiwa kwa sasa.') }}</p>
        </div>
    @endforelse
</div>

<script>
const pingUrlTemplate = "{{ route('courier.ping', ['order' => '__ID__']) }}";
const csrfToken = "{{ csrf_token() }}";
const autoPingTimers = {};

function showStatus(message, isError = false) {
    const el = document.getElementById('ping-status');
    el.textContent = message;
    el.classList.remove('d-none', 'alert-success', 'alert-danger');
    el.classList.add(isError ? 'alert-danger' : 'alert-success');
    el.style.display = 'block';

    // Auto-hide success message after 4s
    if (!isError) {
        clearTimeout(el._timer);
        el._timer = setTimeout(() => {
            el.classList.add('d-none');
        }, 4000);
    }
}

function sendPing(orderId, note, reloadAfter = true) {
    if (!navigator.geolocation) {
        showStatus('Kifaa chako hakihimili huduma za GPS.', true);
        return;
    }

    showStatus('Inatafuta eneo lako la sasa...');

    navigator.geolocation.getCurrentPosition(function (position) {
        fetch(pingUrlTemplate.replace('__ID__', orderId), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                lat: position.coords.latitude,
                lng: position.coords.longitude,
                note: note,
            }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showStatus('✓ Eneo limetumwa kwa mafanikio: ' + note);
                if (reloadAfter && (note === 'Ameondoka' || note.startsWith('Amefika'))) {
                    setTimeout(() => window.location.reload(), 1000);
                }
            } else {
                showStatus('Imeshindikana kutuma eneo.', true);
            }
        })
        .catch(err => {
            console.error('Ping error:', err);
            showStatus('Kosa la mtandao. Tafadhali jaribu tena.', true);
        });
    }, function () {
        showStatus('Imeshindikana kupata eneo. Tafadhali ruhusu GPS kwenye kivinjari chako.', true);
    }, { timeout: 15000, enableHighAccuracy: true });
}

function confirmArrival(orderId) {
    if (!confirm('Una uhakika umefika kwa mteja? Oda itawekwa rasmi kama imefikishwa.')) return;
    stopAutoPing(orderId);
    sendPing(orderId, 'Amefika kwa mteja');
}

function toggleAutoPing(checkbox) {
    const orderId = checkbox.dataset.orderId;
    if (checkbox.checked) {
        sendPing(orderId, 'Njiani', false);
        autoPingTimers[orderId] = setInterval(() => sendPing(orderId, 'Njiani', false), 120000);
    } else {
        stopAutoPing(orderId);
    }
}

function stopAutoPing(orderId) {
    if (autoPingTimers[orderId]) {
        clearInterval(autoPingTimers[orderId]);
        delete autoPingTimers[orderId];
    }
}
</script>
@endsection