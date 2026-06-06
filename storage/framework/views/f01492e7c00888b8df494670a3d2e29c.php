<?php $__env->startSection('title', 'Réclamations'); ?>
<?php $__env->startSection('page-title', 'Gestion des Réclamations'); ?>

<?php $__env->startSection('content'); ?>
<div class="stat-card mb-4">
    <form method="GET" action="<?php echo e(route('admin.complaints.index')); ?>" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label" style="font-size:.78rem; font-weight:500; color:#374151;">Recherche</label>
            <div class="input-group">
                <span class="input-group-text" style="background:#f9fafb; border-color:#d1d5db; border-radius:8px 0 0 8px;">
                    <i class="bi bi-search" style="color:#9ca3af; font-size:.85rem;"></i>
                </span>
                <input type="text" name="search" class="form-control" placeholder="Nom ou référence…"
                       value="<?php echo e(request('search')); ?>" style="border-color:#d1d5db; border-radius:0 8px 8px 0;">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label" style="font-size:.78rem; font-weight:500; color:#374151;">Type</label>
            <select name="type" class="form-select" style="border-color:#d1d5db; font-size:.845rem;">
                <option value="">Tous les types</option>
                <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t); ?>" <?php echo e(request('type') == $t ? 'selected' : ''); ?>><?php echo e($t); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" style="font-size:.78rem; font-weight:500; color:#374151;">Statut</label>
            <select name="status" class="form-select" style="border-color:#d1d5db; font-size:.845rem;">
                <option value="">Tous les statuts</option>
                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php echo e(request('status') == $s ? 'selected' : ''); ?>><?php echo e($s); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill" style="border-radius:8px; font-size:.845rem;">
                <i class="bi bi-funnel me-1"></i>Filtrer
            </button>
            <a href="<?php echo e(route('admin.complaints.index')); ?>" class="btn btn-outline-secondary" style="border-radius:8px; border-color:#d1d5db;" title="Réinitialiser">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>
    </form>
</div>

<div class="data-table">
    <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
        <span style="font-size:.845rem; font-weight:600; color:#111827;">
            <?php echo e($complaints->total()); ?> réclamation(s)
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Véhicule</th>
                    <th>Passager</th>
                    <th>Type</th>
                    <th>Date incident</th>
                    <th>Statut</th>
                    <th>Soumis le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <span style="font-family:'JetBrains Mono',monospace; font-size:.76rem; font-weight:500; color:#2563eb;">
                            <?php echo e($c->reference_number); ?>

                        </span>
                    </td>
                    <td>
                        <span class="badge" style="background:#f3f4f6; color:#374151; font-weight:500;">
                            <?php echo e($c->vehicle->code ?? 'N/A'); ?>

                        </span>
                    </td>
                    <td>
                        <div style="font-size:.845rem; font-weight:500; color:#111827;"><?php echo e($c->full_name); ?></div>
                        <div style="font-size:.75rem; color:#9ca3af;"><?php echo e($c->passenger_code); ?></div>
                    </td>
                    <td style="font-size:.78rem; color:#6b7280;"><?php echo e($c->complaint_type); ?></td>
                    <td style="font-size:.78rem; color:#6b7280;"><?php echo e($c->incident_date->format('d/m/Y')); ?></td>
                    <td><span class="badge bg-<?php echo e($c->status_badge_class); ?>"><?php echo e($c->status); ?></span></td>
                    <td style="font-size:.76rem; color:#9ca3af;"><?php echo e($c->created_at->format('d/m/Y H:i')); ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="<?php echo e(route('admin.complaints.show', $c)); ?>"
                               class="btn btn-sm" style="border:1px solid #d1d5db; border-radius:6px; padding:.28rem .55rem; font-size:.78rem; color:#374151;" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form method="POST" action="<?php echo e(route('admin.complaints.destroy', $c)); ?>"
                                  onsubmit="return confirm('Supprimer cette réclamation ?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm"
                                    style="border:1px solid #fecaca; border-radius:6px; padding:.28rem .55rem; font-size:.78rem; color:#dc2626;" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-muted py-5" style="font-size:.845rem;">Aucune réclamation trouvée</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($complaints->hasPages()): ?>
    <div class="p-3 border-top" style="background:#f9fafb;"><?php echo e($complaints->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\BESTAMA_fixed\resources\views/admin/complaints/index.blade.php ENDPATH**/ ?>