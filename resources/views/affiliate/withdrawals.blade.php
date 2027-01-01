@extends('adminlte::page')

@section('title', 'Toa Pesa')

@section('content_header')
    <h1><i class="fas fa-wallet mr-2 text-success"></i> Utoaji wa Pesa</h1>
@endsection

@section('content')
@php
    $minimum   = (float) $minWithdrawal;
    $maximum   = floor((float) $availableBalance);
    $canAsk    = $maximum >= $minimum && !empty($enabledMethods);
    $methods   = [
        'mpesa'   => ['M-Pesa', '#e91e63'],
        'mix'     => ['Mix by Yas', '#6f42c1'],
        'airtel'  => ['Airtel Money', '#c62828'],
        'halotel' => ['HaloPesa', '#ff6f00'],
    ];
    $quickAmounts = array_filter(
        array_unique([$minimum, $minimum * 2, $minimum * 5, $minimum * 10]),
        fn ($amount) => $amount <= $maximum
    );
@endphp

@foreach(['success' => 'check-circle', 'error' => 'exclamation-circle'] as $type => $icon)
    @if(session($type))
        <div class="alert alert-{{ $type === 'error' ? 'danger' : 'success' }} alert-dismissible fade show" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Funga">
                <span aria-hidden="true">&times;</span>
            </button>
            <i class="fas fa-{{ $icon }} mr-2"></i> {{ session($type) }}
        </div>
    @endif
@endforeach

<div class="row mb-4">
    @foreach([
        ['success', $availableBalance, 'Salio linalopatikana', 'check-circle'],
        ['warning', $pendingWithdrawals, 'Inasubiri idhini', 'clock'],
        ['info', $totalWithdrawn, 'Jumla uliyopokea', 'coins'],
    ] as [$color, $value, $label, $icon])
        <div class="col-md-4">
            <div class="small-box bg-{{ $color }}">
                <div class="inner">
                    <h3>Tsh {{ number_format($value) }}</h3>
                    <p>{{ $label }}</p>
                </div>
                <div class="icon"><i class="fas fa-{{ $icon }}"></i></div>
            </div>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-paper-plane mr-2"></i> Ombi jipya</h3>
            </div>
            <div class="card-body">
                @if(empty($enabledMethods))
                    <div class="alert alert-secondary">Utoaji wa pesa umesimamishwa kwa sasa.</div>
                @elseif($maximum < $minimum)
                    <div class="alert alert-warning">
                        Salio lako ni dogo kuliko kiwango cha chini cha
                        <strong>Tsh {{ number_format($minimum) }}</strong>.
                    </div>
                @endif

                <form action="{{ route('affiliate.withdrawals.store') }}" method="POST" id="withdrawal-form">
                    @csrf
                    <fieldset {{ $canAsk ? '' : 'disabled' }}>
                        <div class="form-group">
                            <label for="amount">Kiasi cha kutoa <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Tsh</span>
                                </div>
                                <input type="number" name="amount" id="amount" inputmode="numeric"
                                       class="form-control @error('amount') is-invalid @enderror"
                                       min="{{ $minimum }}" max="{{ $maximum }}" step="1"
                                       placeholder="{{ $minimum }}" value="{{ old('amount') }}" required>
                            </div>
                            @error('amount')<span class="text-danger small">{{ $message }}</span>@enderror

                            <div class="mt-2">
                                @foreach($quickAmounts as $amount)
                                    <button type="button" class="btn btn-sm btn-outline-success mb-1"
                                            data-amount="{{ $amount }}">{{ number_format($amount) }}</button>
                                @endforeach
                                @if($canAsk)
                                    <button type="button" class="btn btn-sm btn-outline-primary mb-1"
                                            data-amount="{{ $maximum }}">Toa yote</button>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Njia ya kupokea <span class="text-danger">*</span></label>
                            <div class="row">
                                @foreach($methods as $value => [$label, $color])
                                    @continue(!in_array($value, $enabledMethods))
                                    <div class="col-6 mb-2">
                                        <label class="method-card border rounded p-2 m-0 w-100">
                                            <input type="radio" name="method" value="{{ $value }}"
                                                   data-label="{{ $label }}" class="mr-2"
                                                   @checked(old('method') === $value) required>
                                            <i class="fas fa-mobile-alt mr-1" style="color: {{ $color }}"></i>
                                            <span class="small font-weight-bold">{{ $label }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            @error('method')<span class="text-danger small">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="account_number">
                                <span id="account-label">Namba ya simu</span> <span class="text-danger">*</span>
                            </label>
                            <input type="tel" name="account_number" id="account_number" inputmode="tel"
                                   class="form-control @error('account_number') is-invalid @enderror"
                                   pattern="(0|\+?255)[67][0-9]{8}" placeholder="07XXXXXXXX"
                                   title="Mfano: 0712345678 au 255712345678"
                                   value="{{ old('account_number') }}" required>
                            @error('account_number')<span class="text-danger small">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="account_name">Jina la mmiliki <span class="text-danger">*</span></label>
                            <input type="text" name="account_name" id="account_name" maxlength="255"
                                   class="form-control @error('account_name') is-invalid @enderror"
                                   value="{{ old('account_name', auth()->user()->name) }}" required>
                            @error('account_name')<span class="text-danger small">{{ $message }}</span>@enderror
                        </div>

                        <button type="submit" id="submit-button" class="btn btn-success btn-block btn-lg">
                            <i class="fas fa-paper-plane mr-2"></i> Wasilisha ombi
                        </button>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-history mr-2"></i> Historia ya maombi</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr><th>Tarehe</th><th>Kiasi</th><th>Njia</th><th>Akaunti</th><th>Hali</th></tr>
                    </thead>
                    <tbody>
                        @forelse($withdrawals as $w)
                            @php
                                [$badge, $statusLabel] = match ($w->status) {
                                    'approved', 'paid' => ['success', 'Imelipwa'],
                                    'rejected' => ['danger', 'Imekataliwa'],
                                    default => ['warning', 'Inasubiri'],
                                };
                            @endphp
                            <tr>
                                <td>
                                    {{ $w->created_at->format('d M Y') }}
                                    <small class="d-block text-muted">{{ $w->created_at->format('H:i') }}</small>
                                </td>
                                <td><strong class="text-success">Tsh {{ number_format($w->amount) }}</strong></td>
                                <td>{{ $methods[$w->method][0] ?? strtoupper($w->method) }}</td>
                                <td>
                                    <code>{{ $w->account_number }}</code>
                                    <small class="d-block text-muted">{{ $w->account_name }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $badge }}">{{ $statusLabel }}</span>
                                    @if($w->processed_at)
                                        <small class="d-block text-muted">
                                            {{ \Carbon\Carbon::parse($w->processed_at)->format('d M Y') }}
                                        </small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">Bado hujaomba kutoa pesa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($withdrawals->hasPages())
                <div class="card-footer">{{ $withdrawals->links('pagination::bootstrap-4') }}</div>
            @endif
        </div>

        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i> Kanuni za utoaji</h3>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Kiwango cha chini ni <strong>Tsh {{ number_format($minimum) }}</strong>.</li>
                    <li>Ombi hulipwa baada ya admin kuliidhinisha.</li>
                    <li>Hakikisha namba na jina la mmiliki ni sahihi.</li>
                    <li>Ombi linalosubiri haliwezi kufutwa. Wasiliana na admin.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
    .method-card { cursor: pointer; }
    .method-card.selected { border-color: #28a745 !important; background: rgba(40, 167, 69, .1); }
</style>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('withdrawal-form');
    const amount = document.getElementById('amount');
    const button = document.getElementById('submit-button');

    form.querySelectorAll('[data-amount]').forEach(function (quick) {
        quick.addEventListener('click', function () {
            amount.value = quick.dataset.amount;
        });
    });

    function showSelectedMethod() {
        form.querySelectorAll('input[name="method"]').forEach(function (radio) {
            radio.closest('.method-card').classList.toggle('selected', radio.checked);
            if (radio.checked) {
                document.getElementById('account-label').textContent = 'Namba ya ' + radio.dataset.label;
            }
        });
    }
    form.addEventListener('change', showSelectedMethod);
    showSelectedMethod();

    // Hufanya kazi baada tu ya browser kuhakiki fomu
    form.addEventListener('submit', function (event) {
        const question = 'Unataka kutoa Tsh ' + Number(amount.value).toLocaleString() + '?';
        if (!confirm(question)) {
            event.preventDefault();
            return;
        }
        button.disabled = true; // zuia kubonyeza mara mbili
    });
});
</script>
@endsection