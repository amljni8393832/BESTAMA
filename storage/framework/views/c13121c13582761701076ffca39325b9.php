<?php $__env->startSection('title', 'Statistiques'); ?>
<?php $__env->startSection('page-title', 'Statistiques & Analyses'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .chart-card { background:#fff; border-radius:10px; border:1px solid #e5e7eb; padding:1.35rem; }
    .chart-card h6 { font-size:.845rem; font-weight:600; color:#111827; margin-bottom:1.1rem; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Inter', sans-serif";
Chart.defaults.color = '#6b7280';

const gridColor = '#f3f4f6';

new Chart(document.getElementById('chartMonthly'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($monthly['labels'], 15, 512) ?>,
        datasets: [{
            label: 'Réclamations',
            data: <?php echo json_encode($monthly['data'], 15, 512) ?>,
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
        labels: <?php echo json_encode($byType->pluck('complaint_type'), 15, 512) ?>,
        datasets: [{
            label: 'Nombre',
            data: <?php echo json_encode($byType->pluck('count'), 15, 512) ?>,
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
        labels: <?php echo json_encode($byStatus->pluck('status'), 15, 512) ?>,
        datasets: [{
            data: <?php echo json_encode($byStatus->pluck('count'), 15, 512) ?>,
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
        labels: <?php echo json_encode($topVehicles->map(fn($v) => $v->vehicle->code ?? 'N/A'), 15, 512) ?>,
        datasets: [{
            label: 'Réclamations',
            data: <?php echo json_encode($topVehicles->pluck('count'), 15, 512) ?>,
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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\BESTAMA_fixed\resources\views/admin/statistics.blade.php ENDPATH**/ ?>