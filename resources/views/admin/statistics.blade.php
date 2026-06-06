@extends('layouts.admin')
@section('title', 'Statistiques')
@section('page-title', 'Statistiques & Analyses')

@push('styles')
<style>
    .chart-card { background:#fff; border-radius:10px; border:1px solid #e5e7eb; padding:1.35rem; }
    .chart-card h6 { font-size:.845rem; font-weight:600; color:#111827; margin-bottom:1.1rem; }
</style>
@endpush

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="chart-card">
            <h6><i class="bi bi-graph-up me-2" style="color:#2563eb;"></i>Tendance mensuelle (6 derniers mois)</h6>
            <canvas id="chartMonthly" height="75"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="chart-card h-100">
            <h6><i class="bi bi-bar-chart-horizontal me-2" style="color:#d97706;"></i>Réclamations par Type</h6>
            <canvas id="chartByType" height="190"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="chart-card h-100">
            <h6><i class="bi bi-pie-chart me-2" style="color:#059669;"></i>Distribution des Statuts</h6>
            <canvas id="chartStatus" height="190"></canvas>
        </div>
    </div>
    <div class="col-12">
        <div class="chart-card">
            <h6><i class="bi bi-bus-front me-2" style="color:#dc2626;"></i>Top 5 Véhicules — Plus de Réclamations</h6>
            <canvas id="chartTopVehicles" height="75"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Inter', sans-serif";
Chart.defaults.color = '#6b7280';

const gridColor = '#f3f4f6';

new Chart(document.getElementById('chartMonthly'), {
    type: 'line',
    data: {
        labels: @json($monthly['labels']),
        datasets: [{
            label: 'Réclamations',
            data: @json($monthly['data']),
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37,99,235,.06)',
            borderWidth: 2, pointBackgroundColor: '#2563eb',
            pointRadius: 4, fill: true, tension: .4
        }]
    },
    options: {
        responsive: true, plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: gridColor }, border: { display: false } },
            x: { grid: { display: false }, border: { display: false } }
        }
    }
});

new Chart(document.getElementById('chartByType'), {
    type: 'bar',
    data: {
        labels: @json($byType->pluck('complaint_type')),
        datasets: [{
            label: 'Nombre',
            data: @json($byType->pluck('count')),
            backgroundColor: ['#ef4444','#f59e0b','#8b5cf6','#2563eb','#10b981'],
            borderRadius: 5, borderSkipped: false
        }]
    },
    options: {
        indexAxis: 'y', responsive: true, plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, grid: { color: gridColor }, border: { display: false } },
            y: { grid: { display: false }, border: { display: false } }
        }
    }
});

new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: @json($byStatus->pluck('status')),
        datasets: [{
            data: @json($byStatus->pluck('count')),
            backgroundColor: ['#f59e0b','#3b82f6','#10b981'],
            borderWidth: 0, hoverOffset: 5
        }]
    },
    options: {
        responsive: true, cutout: '68%',
        plugins: { legend: { position: 'bottom', labels: { padding: 16, font: { size: 12 } } } }
    }
});

new Chart(document.getElementById('chartTopVehicles'), {
    type: 'bar',
    data: {
        labels: @json($topVehicles->map(fn($v) => $v->vehicle->code ?? 'N/A')),
        datasets: [{
            label: 'Réclamations',
            data: @json($topVehicles->pluck('count')),
            backgroundColor: '#ef4444',
            borderRadius: 6, borderSkipped: false
        }]
    },
    options: {
        responsive: true, plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: gridColor }, border: { display: false } },
            x: { grid: { display: false }, border: { display: false } }
        }
    }
});
</script>
@endpush
