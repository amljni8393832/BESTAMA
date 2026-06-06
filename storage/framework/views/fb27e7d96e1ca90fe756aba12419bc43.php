<?php $__env->startSection('title', 'Tableau de bord'); ?>
<?php $__env->startSection('page-title', 'Tableau de bord'); ?>

<?php $__env->startSection('content'); ?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#eff6ff; color:#2563eb;"><i class="bi bi-chat-left-dots"></i></div>
            <div class="stat-value text-dark"><?php echo e($total); ?></div>
            <div class="stat-label">Total Réclamations</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#f0fdf4; color:#16a34a;"><i class="bi bi-calendar-week"></i></div>
            <div class="stat-value text-dark"><?php echo e($thisWeek); ?></div>
            <div class="stat-label">Cette Semaine</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#fffbeb; color:#d97706;"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-value text-dark"><?php echo e($pending); ?></div>
            <div class="stat-label">En Attente</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="icon-wrap" style="background:#f0fdf4; color:#059669;"><i class="bi bi-check2-circle"></i></div>
            <div class="stat-value text-dark"><?php echo e($resolutionRate); ?>%</div>
            <div class="stat-label">Taux de Résolution</div>
        </div>
    </div>
</div>

<div class="row g-4">
    
    <div class="col-lg-4">
        <div class="stat-card h-100">
            <h6 class="mb-4" style="font-size:.875rem; font-weight:600; color:#111827;">Répartition par Type</h6>
            <?php
                $colors = [
                    'Comportement de conducteur' => '#ef4444',
                    'Retard'                     => '#f59e0b',
                    'État de la voiture'         => '#8b5cf6',
                    'Point de ramassage'          => '#2563eb',
                    'GPS / Géolocalisation'       => '#10b981',
                ];
                $totalBar = max(array_sum($byType), 1);
            ?>
            <?php $__currentLoopData = $colors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $count = $byType[$type] ?? 0; $pct = round($count / $totalBar * 100); ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:.78rem; color:#374151;"><?php echo e($type); ?></span>
                        <span style="font-size:.78rem; font-weight:600; color:#111827;"><?php echo e($count); ?></span>
                    </div>
                    <div class="progress" style="height:5px; border-radius:10px; background:#f3f4f6;">
                        <div class="progress-bar" style="width:<?php echo e($pct); ?>%; background:<?php echo e($color); ?>; border-radius:10px;"></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="col-lg-8">
        <div class="data-table">
            <div class="d-flex align-items-center justify-content-between p-3 border-bottom" style="background:#fff;">
                <h6 class="mb-0" style="font-size:.875rem; font-weight:600; color:#111827;">Réclamations Récentes</h6>
                <a href="<?php echo e(route('admin.complaints.index')); ?>" class="btn btn-sm btn-primary" style="font-size:.75rem; border-radius:7px; padding:.3rem .8rem;">
                    Voir tout <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Passager</th>
                            <th>Type</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <a href="<?php echo e(route('admin.complaints.show', $c)); ?>"
                                   style="font-family:'JetBrains Mono',monospace; font-size:.76rem; color:#2563eb; text-decoration:none; font-weight:500;">
                                    <?php echo e($c->reference_number); ?>

                                </a>
                            </td>
                            <td style="font-size:.845rem;"><?php echo e(Str::limit($c->full_name, 20)); ?></td>
                            <td style="font-size:.78rem; color:#6b7280;"><?php echo e(Str::limit($c->complaint_type, 22)); ?></td>
                            <td><span class="badge bg-<?php echo e($c->status_badge_class); ?>"><?php echo e($c->status); ?></span></td>
                            <td style="font-size:.78rem; color:#9ca3af;"><?php echo e($c->created_at->format('d/m/Y')); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4" style="font-size:.845rem;">Aucune réclamation</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\BESTAMA_fixed\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>