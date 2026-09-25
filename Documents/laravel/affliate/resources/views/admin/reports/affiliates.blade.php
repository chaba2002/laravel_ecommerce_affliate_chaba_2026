@extends('adminlte::page')

@section('title', 'Ripoti za Affiliates')

@section('content_header')
    <h1><i class="fas fa-users mr-2"></i> Ripoti za Affiliates</h1>
@endsection

@section('content')

<div class="row mb-4">
    <div class="col-md-3">
        <div class="info-box bg-gradient-primary">
            <span class="info-box-icon"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Affiliates Wote</span>
                <span class="info-box-number">{{ $totalAffiliates }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-gradient-success">
            <span class="info-box-icon"><i class="fas fa-user-check"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Wanaofanya Kazi</span>
                <span class="info-box-number">{{ $activeAffiliates }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-gradient-info">
            <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Jumla Walilopata</span>
                <span class="info-box-number">Tsh {{ number_format($totalEarned) }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-gradient-warning">
            <span class="info-box-icon"><i class="fas fa-hand-holding-usd"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Kilicholipwa</span>
                <span class="info-box-number">Tsh {{ number_format($totalPaidOut) }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-trophy text-warning mr-2"></i> Top 10 Affiliates
                </h3>
            </div>
            <div class="card-body">
                <div style="max-width: {{ max(400, count($topAffiliates) * 80) }}px; margin: 0 auto; position: relative; height: 230px;">
                    <canvas id="topAffiliatesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-pie mr-2"></i> Hali ya Affiliates
                </h3>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <canvas id="activeChart" height="220"></canvas>
                <div class="mt-3 w-100">
                    <div class="d-flex justify-content-between mb-1">
                        <span><span class="badge" style="background:#28a745">&nbsp;&nbsp;</span> Wanaofanya kazi</span>
                        <strong>{{ $activeAffiliates }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span><span class="badge" style="background:#dee2e6">&nbsp;&nbsp;</span> Hawajaanza</span>
                        <strong>{{ ($totalAffiliates - $activeAffiliates) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line text-info mr-2"></i> Mauzo ya Kila Mwezi (Ulinganishaji)
                </h3>
            </div>
            <div class="card-body">
                <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <div style="position: relative; height: 280px; width: {{ max(450, count($monthlyEarnings) * 90) }}px;">
                        <canvas id="earningsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-plus text-success mr-2"></i> Affiliates Wapya kwa Mwezi
                </h3>
            </div>
            <div class="card-body">
                <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <div style="position: relative; height: 280px; width: {{ max(450, count($monthlyAffiliates) * 90) }}px;">
                        <canvas id="newAffiliatesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list mr-2"></i> Orodha ya Affiliates</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Jina</th>
                    <th>Barua Pepe</th>
                    <th>Commissions</th>
                    <th>Jumla Walilopata</th>
                    <th>Zililipwa</th>
                    <th>Asilimia Iliyolipwa</th>
                    <th>Alijisajili</th>
                </tr>
            </thead>
            <tbody>
                @forelse($affiliates as $affiliate)
                <tr>
                    <td class="align-middle">{{ $affiliates->firstItem() + $loop->index }}</td>
                    <td class="align-middle">
                        <strong>{{ $affiliate->name }}</strong>
                        @if($affiliate->commissions_count > 0)
                            <span class="badge badge-success ml-1">Active</span>
                        @else
                            <span class="badge badge-secondary ml-1">Inactive</span>
                        @endif
                    </td>
                    <td class="align-middle">{{ $affiliate->email }}</td>
                    <td class="text-center align-middle">
                        <span class="badge badge-info">{{ $affiliate->commissions_count }}</span>
                    </td>
                    <td class="text-success font-weight-bold align-middle">
                        Tsh {{ number_format(($affiliate->commissions_sum_amount ?? 0)) }}
                    </td>
                    <td class="text-primary align-middle">
                        Tsh {{ number_format(($affiliate->paid_amount ?? 0)) }}
                    </td>
                    <td class="align-middle" style="min-width: 130px;">
                        @php
                            $total_amt = $affiliate->commissions_sum_amount ?? 0;
                            $paid_amt  = $affiliate->paid_amount ?? 0;
                            $percentage   = $total_amt > 0 ? round(($paid_amt / $total_amt) * 100) : 0;
                        @endphp
                        
                        <div class="progress position-relative" style="height: 20px; border-radius: 10px; background-color: #e9ecef; box-shadow: inset 0 1px 2px rgba(0,0,0,.1);">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percentage }}%; border-radius: 10px;" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                            <small class="justify-content-center d-flex position-absolute w-100 font-weight-bold" style="color: {{ $percentage > 40 ? '#fff' : '#495057' }}; line-height: 20px;">
                                {{ $percentage }}%
                            </small>
                        </div>
                    </td>
                    <td class="align-middle">{{ $affiliate->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                        Hakuna affiliates bado
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $affiliates->links() }}
    </div>
</div>

@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const colors = [
    '#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b',
    '#858796','#5a5c69','#2e59d9','#17a673','#2c9faf'
];

new Chart(document.getElementById('topAffiliatesChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($topAffiliates->pluck('name')) !!},
        datasets: [{
            label: 'Jumla (Tsh)',
            data: {!! json_encode($topAffiliates->pluck('total_earned')) !!},
            backgroundColor: colors,
            borderRadius: 6,
            barThickness: 25, 
            maxBarThickness: 30
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false, 
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return ' Tsh ' + Number(context.raw).toLocaleString();
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { 
                    callback: function(value) {
                        return 'Tsh ' + Number(value).toLocaleString();
                    }
                }
            }
        }
    }
});

new Chart(document.getElementById('activeChart'), {
    type: 'doughnut',
    data: {
        labels: ['Wanaofanya kazi', 'Hawajaanza'],
        datasets: [{
            data: [{{ $activeAffiliates }}, {{ ($totalAffiliates - $activeAffiliates) }}],
            backgroundColor: ['#28a745', '#dee2e6'],
            borderWidth: 0,
        }]
    },
    options: {
        cutout: '68%',
        plugins: {
            legend: { display: false }
        }
    }
});

new Chart(document.getElementById('earningsChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($monthlyEarnings->pluck('month')) !!},
        datasets: [{
            label: 'Mapato (Tsh)',
            data: {!! json_encode($monthlyEarnings->pluck('total')) !!},
            borderColor: '#17a2b8',
            backgroundColor: 'rgba(23,162,184,0.08)',
            borderWidth: 2.5,
            pointBackgroundColor: '#17a2b8',
            pointRadius: 5,
            tension: 0.2, 
            fill: true,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false, 
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: { 
                    label: function(context) {
                        return ' Tsh ' + Number(context.raw).toLocaleString();
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { 
                    callback: function(value) {
                        return 'Tsh ' + Number(value).toLocaleString();
                    }
                }
            }
        }
    }
});

new Chart(document.getElementById('newAffiliatesChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($monthlyAffiliates->pluck('month')) !!},
        datasets: [{
            label: 'Affiliates Wapya',
            data: {!! json_encode($monthlyAffiliates->pluck('total')) !!},
            backgroundColor: 'rgba(40,167,69,0.7)',
            borderColor: '#28a745',
            borderWidth: 1.5,
            borderRadius: 6,
            barThickness: 25, 
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false, 
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});
</script>
@endsection