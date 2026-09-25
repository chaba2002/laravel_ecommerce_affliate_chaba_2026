@extends('adminlte::page')

@section('title', 'Ripoti za Commissions')

@section('content_header')
    <h1><i class="fas fa-chart-pie mr-2"></i> Ripoti za Commissions</h1>
@endsection

@section('content')

{{-- Summary Cards --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="info-box bg-gradient-info">
            <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Jumla Yote</span>
                <span class="info-box-number">Tsh {{ number_format($totalCommissions) }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-gradient-success">
            <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Zililipwa</span>
                <span class="info-box-number">Tsh {{ number_format($totalPaid) }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-gradient-warning">
            <span class="info-box-icon"><i class="fas fa-clock"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Zinasubiri</span>
                <span class="info-box-number">Tsh {{ number_format($totalPending) }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-gradient-primary">
            <span class="info-box-icon"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Affiliates</span>
                <span class="info-box-number">{{ $totalAffiliates }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row mb-4">

    {{-- Monthly Commission Trend --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-line mr-2"></i> Commissions kwa Mwezi</h3>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="100"></canvas>
            </div>
        </div>
    </div>

    {{-- Paid vs Pending Pie --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-pie mr-2"></i> Hali ya Commissions</h3>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="200"></canvas>
                <div class="mt-3">
                    <div class="d-flex justify-content-between">
                        <span><span class="badge" style="background:#28a745">&nbsp;</span> Zilizolipwa</span>
                        <strong>Tsh {{ number_format($totalPaid) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span><span class="badge" style="background:#ffc107">&nbsp;</span> Zinasubiri</span>
                        <strong>Tsh {{ number_format($totalPending) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Top Affiliates Bar Chart --}}
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-trophy mr-2"></i> Top Affiliates (Commission Kubwa)</h3>
            </div>
            <div class="card-body">
                <canvas id="affiliateChart" height="60"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Commissions Table --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list mr-2"></i> Orodha ya Commissions</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-hover">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Affiliate</th>
                    <th>Order #</th>
                    <th>Kiasi</th>
                    <th>Asilimia</th>
                    <th>Status</th>
                    <th>Tarehe</th>
                </tr>
            </thead>
            <tbody>
                @forelse($commissions as $commission)
                <tr>
                    <td>{{ $commissions->firstItem() + $loop->index }}</td>
                    <td>
                        <strong>{{ $commission->affiliate?->name ?? 'N/A' }}</strong>
                    </td>
                    <td>
                        <code>{{ $commission->order?->order_number ?? 'N/A' }}</code>
                    </td>
                    <td class="text-success font-weight-bold">
                        Tsh {{ number_format($commission->amount) }}
                    </td>
                    <td>{{ $commission->percentage }}%</td>
                    <td>
                        <span class="badge badge-{{ $commission->status == 'paid' ? 'success' : ($commission->status == 'cancelled' ? 'danger' : 'warning') }}">
                            {{ ucfirst($commission->status) }}
                        </span>
                    </td>
                    <td>{{ $commission->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        Hakuna commissions bado
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $commissions->links() }}
    </div>
</div>

@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// ===== 1. Monthly Trend Chart =====
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($monthlyData->pluck('month')) !!},
        datasets: [{
            label: 'Commission (Tsh)',
            data: {!! json_encode($monthlyData->pluck('total')) !!},
            borderColor: '#007bff',
            backgroundColor: 'rgba(0,123,255,0.08)',
            borderWidth: 2.5,
            pointBackgroundColor: '#007bff',
            pointRadius: 5,
            tension: 0.4,
            fill: true,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' Tsh ' + Number(ctx.raw).toLocaleString()
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: val => 'Tsh ' + Number(val).toLocaleString()
                }
            }
        }
    }
});

// ===== 2. Status Pie Chart =====
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Zilizolipwa', 'Zinasubiri'],
        datasets: [{
            data: [{{ $totalPaid }}, {{ $totalPending }}],
            backgroundColor: ['#28a745', '#ffc107'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' Tsh ' + Number(ctx.raw).toLocaleString()
                }
            }
        }
    }
});

// ===== 3. Top Affiliates Bar Chart =====
const affCtx = document.getElementById('affiliateChart').getContext('2d');
new Chart(affCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($topAffiliates->pluck('name')) !!},
        datasets: [{
            label: 'Jumla ya Commission (Tsh)',
            data: {!! json_encode($topAffiliates->pluck('total_commission')) !!},
            backgroundColor: [
                '#007bff','#28a745','#ffc107','#dc3545','#17a2b8',
                '#6610f2','#fd7e14','#20c997','#e83e8c','#6c757d'
            ],
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' Tsh ' + Number(ctx.raw).toLocaleString()
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: val => 'Tsh ' + Number(val).toLocaleString()
                }
            }
        }
    }
});
</script>
@endsection