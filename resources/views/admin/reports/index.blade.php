@extends('adminlte::page')

@section('title', 'Reports Dashboard')

@section('content_header')
    <h1><i class="fas fa-chart-bar mr-2"></i> Ripoti za Mauzo</h1>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        {{-- Kitufe Kipya cha DomPDF --}}
        <a href="{{ route('admin.reports.salesPdf', ['year' => date('Y')]) }}" id="pdf-download-link" class="btn btn-danger">
            <i class="fas fa-file-pdf mr-1"></i> Pakua Kama PDF
        </a>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        {{-- Period Toggle --}}
        <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-success active" id="btn-monthly" onclick="setPeriod('monthly')">
                <i class="fas fa-calendar-alt mr-1"></i> Kila Mwezi
            </button>
            <button type="button" class="btn btn-outline-success" id="btn-weekly" onclick="setPeriod('weekly')">
                <i class="fas fa-calendar-week mr-1"></i> Kila Wiki
            </button>
        </div>

        {{-- Chart Type Toggle --}}
        <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-info active" id="btn-bar" onclick="setChartType('bar')">
                <i class="fas fa-chart-bar"></i>
            </button>
            <button type="button" class="btn btn-outline-info" id="btn-line" onclick="setChartType('line')">
                <i class="fas fa-chart-line"></i>
            </button>
        </div>

        {{-- Year Selector --}}
        <select id="year-select" class="form-control form-control-sm" style="width:100px" onchange="loadData()">
            @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
    </div>
</div>

<div id="report-content" class="p-2">
    {{-- Summary Cards --}}
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3 mb-md-0">
            <div class="info-box bg-gradient-success">
                <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Jumla ya Mauzo</span>
                    <span class="info-box-number">Tsh {{ number_format($totalSales) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3 mb-md-0">
            <div class="info-box bg-gradient-info">
                <span class="info-box-icon"><i class="fas fa-shopping-cart"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Jumla ya Orders</span>
                    <span class="info-box-number">{{ $totalOrders }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="info-box bg-gradient-warning">
                <span class="info-box-icon"><i class="fas fa-handshake"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Jumla ya Commission</span>
                    <span class="info-box-number">Tsh {{ number_format($totalCommissionPaid) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="info-box bg-gradient-primary">
                <span class="info-box-icon"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Jumla ya Affiliates</span>
                    <span class="info-box-number">{{ $totalAffiliates }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Chart Card --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light">
            <h3 class="card-title mb-0 font-weight-bold text-secondary">
                <i class="fas fa-chart-bar mr-2 text-success"></i>
                <span id="chart-title">Mauzo ya Kila Mwezi</span>
            </h3>
        </div>
        <div class="card-body p-3">
            <div id="chart-loading" class="text-center py-4" style="display:none">
                <i class="fas fa-spinner fa-spin fa-2x text-muted"></i>
                <p class="text-muted mt-2">Inapakia data...</p>
            </div>
            
            <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                <div id="chart-container" style="position: relative; height: 320px; width: 100%;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Stats Row --}}
    <div class="row">
        <div class="col-4">
            <div class="card border">
                <div class="card-body text-center p-2">
                    <span class="text-muted small d-block mb-1">Wastani kwa Mwezi</span>
                    <h5 class="text-success font-weight-bold mb-0 text-sm-md">
                        Tsh {{ $totalOrders > 0 ? number_format($totalSales / max(1, $monthlySales->count())) : 0 }}
                    </h5>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border">
                <div class="card-body text-center p-2">
                    <span class="text-muted small d-block mb-1">Wastani wa Order</span>
                    <h5 class="text-info font-weight-bold mb-0 text-sm-md">
                        Tsh {{ $totalOrders > 0 ? number_format($totalSales / $totalOrders) : 0 }}
                    </h5>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border">
                <div class="card-body text-center p-2">
                    <span class="text-muted small d-block mb-1">Wastani wa Commission</span>
                    <h5 class="text-warning font-weight-bold mb-0 text-sm-md">
                        {{ $totalSales > 0 ? number_format(($totalCommissionPaid / $totalSales) * 100, 1) : 0 }}%
                    </h5>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Links to Detailed Reports --}}
<div class="row mt-4">
    <div class="col-md-4">
        <a href="{{ route('admin.reports.sales') }}" class="card text-white bg-gradient-info text-decoration-none hover-shadow">
            <div class="card-body d-flex align-items-center gap-3 py-4">
                <i class="fas fa-chart-line fa-2x"></i>
                <div>
                    <div class="font-weight-bold">Ripoti ya Mauzo</div>
                    <small class="opacity-75">Maelezo kamili ya mauzo</small>
                </div>
                <i class="fas fa-arrow-right ml-auto"></i>
            </div>
        </a>
    </div>
    <div class="col-md-4 mt-3 mt-md-0">
        <a href="{{ route('admin.reports.commissions') }}" class="card text-white bg-gradient-warning text-decoration-none">
            <div class="card-body d-flex align-items-center gap-3 py-4">
                <i class="fas fa-money-check-alt fa-2x"></i>
                <div>
                    <div class="font-weight-bold">Ripoti ya Commissions</div>
                    <small class="opacity-75">Commissions za affiliates</small>
                </div>
                <i class="fas fa-arrow-right ml-auto"></i>
            </div>
        </a>
    </div>
    <div class="col-md-4 mt-3 mt-md-0">
        <a href="{{ route('admin.reports.affiliates') }}" class="card text-white bg-gradient-primary text-decoration-none">
            <div class="card-body d-flex align-items-center gap-3 py-4">
                <i class="fas fa-users fa-2x"></i>
                <div>
                    <div class="font-weight-bold">Ripoti ya Affiliates</div>
                    <small class="opacity-75">Utendaji wa affiliates</small>
                </div>
                <i class="fas fa-arrow-right ml-auto"></i>
            </div>
        </a>
    </div>
</div>

@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const monthlyData = {
    labels: {!! json_encode($monthlyLabels) !!},
    values: {!! json_encode($monthlyValues) !!},
};

const weeklyData = {
    labels: {!! json_encode($weeklyLabels) !!},
    values: {!! json_encode($weeklyValues) !!},
};

let currentPeriod = 'monthly';
let currentType   = 'bar';
let salesChart    = null;

function initChart(labels, values, type) {
    const ctx = document.getElementById('salesChart').getContext('2d');
    if (salesChart) salesChart.destroy();

    const isBar = type === 'bar';
    const container = document.getElementById('chart-container');
    
    if (labels.length > 6) {
        container.style.width = (labels.length * 65) + 'px'; 
    } else {
        container.style.width = '100%';
    }

    salesChart = new Chart(ctx, {
        type: type,
        data: {
            labels: labels,
            datasets: [{
                label: 'Mauzo (Tsh)',
                data: values,
                backgroundColor: isBar
                    ? labels.map(function(_, i) { return 'hsla(' + (140 + i * 5) + ', 60%, 50%, 0.75)'; })
                    : 'rgba(40,167,69,0.08)',
                borderColor: isBar
                    ? labels.map(function(_, i) { return 'hsla(' + (140 + i * 5) + ', 60%, 40%, 1)'; })
                    : '#28a745',
                borderWidth: isBar ? 1.5 : 2.5,
                borderRadius: isBar ? 6 : 0,
                pointBackgroundColor: '#28a745',
                pointRadius: isBar ? 0 : 4,
                tension: 0.3,
                fill: !isBar,
                barThickness: isBar ? 18 : undefined, 
                maxBarThickness: 22
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 400 },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) { return ' Tsh ' + Number(context.raw).toLocaleString(); }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) { return 'Tsh ' + Number(value).toLocaleString(); }
                    },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: { grid: { display: false } }
            }
        }
    });
}

function setPeriod(period) {
    currentPeriod = period;
    document.getElementById('btn-monthly').className = period === 'monthly' ? 'btn btn-success btn-sm active' : 'btn btn-outline-success btn-sm';
    document.getElementById('btn-weekly').className = period === 'weekly' ? 'btn btn-success btn-sm active' : 'btn btn-outline-success btn-sm';
    document.getElementById('chart-title').textContent = period === 'monthly' ? 'Mauzo ya Kila Mwezi' : 'Mauzo ya Kila Wiki';

    if (period === 'monthly') {
        initChart(monthlyData.labels, monthlyData.values, currentType);
    } else {
        initChart(weeklyData.labels, weeklyData.values, currentType);
    }
}

function setChartType(type) {
    currentType = type;
    document.getElementById('btn-bar').className = type === 'bar' ? 'btn btn-info btn-sm active' : 'btn btn-outline-info btn-sm';
    document.getElementById('btn-line').className = type === 'line' ? 'btn btn-info btn-sm active' : 'btn btn-outline-info btn-sm';

    const data = currentPeriod === 'monthly' ? monthlyData : weeklyData;
    initChart(data.labels, data.values, type);
}

function loadData() {
    const year = document.getElementById('year-select').value;
    document.getElementById('chart-loading').style.display = 'block';
    document.getElementById('salesChart').style.display = 'none';

    fetch('/admin/reports/chart-data?year=' + year + '&period=' + currentPeriod)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            document.getElementById('chart-loading').style.display = 'none';
            document.getElementById('salesChart').style.display = 'block';
            initChart(data.labels, data.values, currentType);
        })
        .catch(function() {
            document.getElementById('chart-loading').style.display = 'none';
            document.getElementById('salesChart').style.display = 'block';
        });
}

// Inasikiliza mabadiliko ya mwaka na kusasisha link ya PDF kwenda na mwaka sahihi
document.getElementById('year-select').addEventListener('change', function() {
    const selectedYear = this.value;
    document.getElementById('pdf-download-link').href = "/admin/reports/sales-pdf?year=" + selectedYear;
});

document.addEventListener('DOMContentLoaded', () => {
    initChart(monthlyData.labels, monthlyData.values, 'bar');
});
</script>
@endsection