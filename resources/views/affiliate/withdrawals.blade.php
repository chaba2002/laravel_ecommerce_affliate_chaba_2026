@extends('adminlte::page')

@section('title', 'Toa Pesa')

@section('content_header')
    <h1><i class="fas fa-wallet mr-2 text-success"></i> Utoaji wa Pesa</h1>
@endsection

@section('content')

{{-- Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
    </div>
@endif

{{-- Balance Cards --}}
<div class="row mb-4">
    <div class="col-md-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>Tsh {{ number_format($availableBalance) }}</h3>
                <p>Salio Inayopatikana</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>Tsh {{ number_format($pendingWithdrawals) }}</h3>
                <p>Inasubiri Idhini</p>
            </div>
            <div class="icon"><i class="fas fa-clock"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>Tsh {{ number_format($totalWithdrawn) }}</h3>
                <p>Jumla Uliyopokea</p>
            </div>
            <div class="icon"><i class="fas fa-coins"></i></div>
        </div>
    </div>
</div>

<div class="row">

    {{-- ===== FOMU ===== --}}
    <div class="col-md-5">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-paper-plane mr-2"></i> Ombi Jipya
                </h3>
            </div>
            <div class="card-body">

                @if($availableBalance < $minWithdrawal)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Salio yako <strong>Tsh {{ number_format($availableBalance) }}</strong>
                        ni chini ya kiwango cha chini cha <strong>Tsh {{ number_format($minWithdrawal) }}</strong>.
                        Endelea kupata commissions zaidi.
                    </div>
                @endif

                <form action="{{ route('affiliate.withdrawals.store') }}" method="POST" id="withdrawal-form">
                    @csrf

                    {{-- Kiasi --}}
                    <div class="form-group">
                        <label class="font-weight-bold">
                            Kiasi cha Kutoa <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-lg">
                            <div class="input-group-prepend">
                                <span class="input-group-text font-weight-bold bg-light">Tsh</span>
                            </div>
                            <input type="number"
                                   name="amount"
                                   id="amount"
                                   class="form-control @error('amount') is-invalid @enderror"
                                   placeholder="{{ $minWithdrawal }}"
                                   min="{{ $minWithdrawal }}"
                                   max="{{ $availableBalance }}"
                                   step="1000"
                                   value="{{ old('amount') }}"
                                   oninput="updatePreview(this.value)"
                                   {{ $availableBalance < $minWithdrawal ? 'disabled' : '' }}
                                   required>
                        </div>
                        @error('amount')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror

                        {{-- Quick Buttons --}}
                        <div class="mt-2 d-flex flex-wrap" style="gap:6px">
                            @foreach([$minWithdrawal, $minWithdrawal * 2, $minWithdrawal * 5, $minWithdrawal * 10] as $amt)
                                @if($amt <= $availableBalance)
                                    <button type="button"
                                            class="btn btn-sm btn-outline-success"
                                            onclick="setAmount({{ $amt }})">
                                        {{ number_format($amt) }}
                                    </button>
                                @endif
                            @endforeach
                            @if($availableBalance >= $minWithdrawal)
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        onclick="setAmount({{ $availableBalance }})">
                                    <i class="fas fa-star mr-1"></i>Toa Yote
                                </button>
                            @endif
                        </div>

                        {{-- Preview --}}
                        <div id="amount-preview" class="mt-2 p-2 rounded small"
                             style="display:none; background:#f0fff4; border:1px solid #c3e6cb">
                            <i class="fas fa-info-circle mr-1 text-success"></i>
                            Unatoa: <strong class="text-success" id="preview-text"></strong>
                        </div>
                    </div>

                    {{-- Njia ya Malipo --}}
                    <div class="form-group">
                        <label class="font-weight-bold">
                            Njia ya Kupokea <span class="text-danger">*</span>
                        </label>
                        <div class="row">
                            @php
                                $methods = [
                                    'mpesa'   => ['M-Pesa',      '#e91e63', 'fa-mobile-alt'],
                                    'mix'     => ['Mix by Yas',  '#6f42c1', 'fa-mobile-alt'],
                                    'airtel'  => ['Airtel Money','#c62828', 'fa-mobile-alt'],
                                    'halotel' => ['Halopesa',    '#ff6f00', 'fa-mobile-alt'],
                                ];
                            @endphp
                            @foreach($methods as $val => [$label, $color, $icon])
                                @continue(!in_array($val, $enabledMethods))
                            <div class="col-6 mb-2">
                                <label class="d-flex align-items-center p-2 border rounded m-0"
                                       style="cursor:pointer; gap:8px"
                                       id="card_{{ $val }}"
                                       for="method_{{ $val }}">
                                    <input type="radio" name="method" id="method_{{ $val }}"
                                           value="{{ $val }}"
                                           {{ old('method') == $val ? 'checked' : '' }}
                                           onchange="selectMethod('{{ $val }}', '{{ $label }}')"
                                           style="display:none">
                                    <i class="fas {{ $icon }}" style="color:{{ $color }}; font-size:20px"></i>
                                    <span class="font-weight-bold small">{{ $label }}</span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                        @error('method')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Account Number --}}
                    <div class="form-group">
                        <label class="font-weight-bold" id="acct-label">
                            Namba ya Simu / Akaunti <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-phone" id="acct-icon"></i>
                                </span>
                            </div>
                            <input type="text" name="account_number" id="account_number"
                                   class="form-control @error('account_number') is-invalid @enderror"
                                   placeholder="0712345678"
                                   value="{{ old('account_number') }}" required>
                        </div>
                        @error('account_number')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Account Name --}}
                    <div class="form-group">
                        <label class="font-weight-bold">
                            Jina la Mmiliki <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" name="account_name"
                                   class="form-control @error('account_name') is-invalid @enderror"
                                   placeholder="Jina kama kwenye akaunti"
                                   value="{{ old('account_name', auth()->user()->name) }}" required>
                        </div>
                        @error('account_name')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit"
                            class="btn btn-success btn-block btn-lg"
                            {{ ($availableBalance < $minWithdrawal || empty($enabledMethods)) ? 'disabled' : '' }}
                            onclick="return confirmSubmit()">
                        <i class="fas fa-paper-plane mr-2"></i> Wasilisha Ombi
                    </button>
                </form>
            </div>
            <div class="card-footer text-muted small">
                <i class="fas fa-info-circle mr-1"></i>
                Kiwango cha chini: <strong>Tsh {{ number_format($minWithdrawal) }}</strong> &bull;
                Ombi linashughulikiwa papo hapo / masaa machache.
            </div>
        </div>
    </div>

    {{-- ===== HISTORIA ===== --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history mr-2"></i> Historia ya Maombi
                </h3>
            </div>
            <div class="card-body p-0">
                @if(empty($enabledMethods))
                    <div class="alert alert-secondary">Utoaji wa pesa umesimamishwa kwa sasa.</div>
                @endif
                        <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Tarehe</th>
                            <th>Kiasi</th>
                            <th>Njia</th>
                            <th>Akaunti</th>
                            <th>Hali</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($withdrawals as $w)
                        <tr>
                            <td>
                                {{ $w->created_at->format('d M Y') }}
                                <br><small class="text-muted">{{ $w->created_at->format('H:i') }}</small>
                            </td>
                            <td>
                                <strong class="text-success">
                                    Tsh {{ number_format($w->amount) }}
                                </strong>
                            </td>
                            <td>
                                @php
                                    $colors = ['mpesa'=>'#e91e63', 'mix'=>'#6f42c1', 'airtel'=>'#c62828', 'halotel'=>'#ff6f00'];
                                @endphp
                                <i class="fas fa-mobile-alt mr-1"
                                   style="color:{{ $colors[$w->method] ?? '#555' }}"></i>
                                {{ strtoupper($w->method == 'mix' ? 'MIX BY YAS' : $w->method) }}
                            </td>
                            <td>
                                <code>{{ $w->account_number }}</code>
                                <br><small class="text-muted">{{ $w->account_name }}</small>
                            </td>
                            <td>
                                @if($w->status === 'pending')
                                    <span class="badge badge-warning">
                                        <i class="fas fa-spinner fa-spin mr-1"></i> processing
                                    </span>
                                @elseif($w->status === 'approved')
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle mr-1"></i> Imelipwa
                                    </span>
                                    @if($w->processed_at)
                                        <br><small class="text-muted">
                                            {{ \Carbon\Carbon::parse($w->processed_at)->format('d M Y') }}
                                        </small>
                                    @endif
                                @else
                                    <span class="badge badge-danger">
                                        <i class="fas fa-times-circle mr-1"></i> Imekataliwa
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                Bado hujaomba kutoa pesa
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($withdrawals->hasPages())
            <div class="card-footer clearfix">
                {{ $withdrawals->links('pagination::bootstrap-4') }}
            </div>
            @endif
        </div>

        {{-- Kanuni --}}
        <div class="card card-info card-outline mt-3">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle mr-2"></i> Kanuni za Utoaji
                </h3>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Kiwango cha chini cha kutoa ni <strong>Tsh {{ number_format($minWithdrawal) }}</strong></li>
                    <li>Ombi linashughulikiwa papo hapo au ndani ya muda mfupi</li>
                    <li>Hakikisha jina la akaunti linafanana na laini yako</li>
                    <li>Ombi likiwa <em>pending</em> haliwezi kufutwa — wasiliana na admin</li>
                </ul>
            </div>
        </div>
    </div>

</div>

@endsection

@section('js')
<script>
const minWithdrawal = {{ $minWithdrawal }};

function setAmount(val) {
    document.getElementById('amount').value = val;
    updatePreview(val);
}

function updatePreview(val) {
    const preview = document.getElementById('amount-preview');
    const text    = document.getElementById('preview-text');
    if (val && Number(val) >= minWithdrawal) {
        text.textContent = 'Tsh ' + Number(val).toLocaleString();
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
}

function selectMethod(val, label) {
    document.querySelectorAll('[id^="card_"]').forEach(el => {
        el.style.borderColor = '';
        el.style.background  = '';
    });
    
    const card = document.getElementById('card_' + val);
    if (card) {
        card.style.borderColor = '#28a745';
        card.style.background  = '#f0fff4';
    }

    const placeholders = {
        mpesa: '0712345678', 
        mix: '0712345678',
        airtel: '0780345678', 
        halotel: '0621234567'
    };
    const labels = {
        mpesa: 'Namba ya M-Pesa', 
        mix: 'Namba ya Mix by Yas',
        airtel: 'Namba ya Airtel Money', 
        halotel: 'Namba ya Halopesa'
    };
    const icons = {
        mpesa: 'fa-mobile-alt', 
        mix: 'fa-mobile-alt',
        airtel: 'fa-mobile-alt', 
        halotel: 'fa-mobile-alt'
    };

    document.getElementById('account_number').placeholder = placeholders[val] || '0712345678';
    document.getElementById('acct-label').innerHTML =
        (labels[val] || 'Namba ya Simu') + ' <span class="text-danger">*</span>';
    document.getElementById('acct-icon').className = 'fas ' + (icons[val] || 'fa-phone');
}

function confirmSubmit() {
    const amount = document.getElementById('amount').value;
    const method = document.querySelector('input[name="method"]:checked');

    if (!amount || Number(amount) < minWithdrawal) {
        alert('Tafadhali ingiza kiasi cha angalau Tsh ' + minWithdrawal.toLocaleString());
        return false;
    }
    if (!method) {
        alert('Tafadhali chagua njia ya malipo');
        return false;
    }
    return confirm(
        `Una uhakika unataka kutoa Tsh ${Number(amount).toLocaleString()}?\n` +
        `Ombi litashughulikiwa hivi punde.`
    );
}

document.addEventListener("DOMContentLoaded", function() {
    const selectedMethod = document.querySelector('input[name="method"]:checked');
    if (selectedMethod) {
        selectMethod(selectedMethod.value, '');
    }
    const currentAmount = document.getElementById('amount').value;
    if (currentAmount) {
        updatePreview(currentAmount);
    }
});
</script>
@endsection