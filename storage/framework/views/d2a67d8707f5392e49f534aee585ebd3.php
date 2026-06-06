<?php $__env->startSection('title', 'Réclamation ' . $complaint->reference_number); ?>
<?php $__env->startSection('page-title', 'Détail Réclamation'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-3">
    <a href="<?php echo e(route('admin.complaints.index')); ?>" class="btn btn-sm" style="border:1px solid #d1d5db; border-radius:7px; color:#374151; font-size:.82rem;">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="stat-card mb-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h6 class="mb-0" style="font-size:.9rem; font-weight:600; color:#111827;">Informations de la réclamation</h6>
                <span class="badge bg-<?php echo e($complaint->status_badge_class); ?>" style="font-size:.78rem;"><?php echo e($complaint->status); ?></span>
            </div>

            <div class="mb-4 p-3 rounded" style="background:#f9fafb; border:1px solid #f3f4f6;">
                <div style="font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; margin-bottom:.4rem;">Référence</div>
                <div style="font-family:'JetBrains Mono',monospace; font-size:1.05rem; font-weight:700; color:#2563eb;">
                    <?php echo e($complaint->reference_number); ?>

                </div>
            </div>

            <div class="row g-3">
                <?php $__currentLoopData = [
                    ['Passager', $complaint->full_name],
                    ['Code Passager', $complaint->passenger_code],
                    ['Véhicule', ($complaint->vehicle->code ?? '') . ' — ' . ($complaint->vehicle->name ?? '')],
                    ['Conducteur', $complaint->vehicle->driver_name ?? ''],
                    ['Date incident', $complaint->incident_date->format('d/m/Y')],
                    ['Heure incident', $complaint->incident_time],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6">
                    <div style="font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#9ca3af; margin-bottom:.25rem;"><?php echo e($label); ?></div>
                    <div style="font-size:.845rem; font-weight:500; color:#111827;"><?php echo e($value); ?></div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <div class="col-12">
                    <div style="font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#9ca3af; margin-bottom:.4rem;">Type de réclamation</div>
                    <span class="badge" style="background:#eff6ff; color:#2563eb; font-size:.78rem; padding:.35em .75em;"><?php echo e($complaint->complaint_type); ?></span>
                </div>
                <div class="col-12">
                    <div style="font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:#9ca3af; margin-bottom:.5rem;">Description</div>
                    <div class="p-3 rounded" style="background:#f9fafb; font-size:.845rem; line-height:1.75; color:#374151; border:1px solid #f3f4f6;">
                        <?php echo e($complaint->description); ?>

                    </div>
                </div>
            </div>

            <div class="mt-3 pt-3 border-top" style="font-size:.76rem; color:#9ca3af;">
                Soumis le <?php echo e($complaint->created_at->format('d/m/Y à H:i')); ?>

                <?php if($complaint->status_updated_at): ?>
                    · Mis à jour le <?php echo e($complaint->status_updated_at->format('d/m/Y à H:i')); ?>

                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="stat-card mb-3">
            <h6 class="mb-4" style="font-size:.875rem; font-weight:600; color:#111827;">Mettre à jour</h6>
            <form method="POST" action="<?php echo e(route('admin.complaints.update', $complaint)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <div class="mb-3">
                    <label class="form-label" style="font-size:.78rem; font-weight:500; color:#374151;">Statut</label>
                    <select name="status" class="form-select" style="font-size:.845rem;">
                        <?php $__currentLoopData = \App\Models\Complaint::getStatuses(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($s); ?>" <?php echo e($complaint->status == $s ? 'selected' : ''); ?>><?php echo e($s); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label" style="font-size:.78rem; font-weight:500; color:#374151;">Note interne</label>
                    <textarea name="internal_note" rows="5" class="form-control"
                        style="font-size:.845rem;"
                        placeholder="Notes internes (non visibles par le passager)…"><?php echo e(old('internal_note', $complaint->internal_note)); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100" style="border-radius:8px; font-size:.875rem;">
                    <i class="bi bi-check-lg me-2"></i>Enregistrer les modifications
                </button>
            </form>
        </div>

        <?php if($complaint->internal_note): ?>
        <div class="stat-card" style="border-left:3px solid #2563eb;">
            <div style="font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; margin-bottom:.5rem;">Note interne actuelle</div>
            <p class="mb-0" style="font-size:.845rem; color:#374151; line-height:1.65;"><?php echo e($complaint->internal_note); ?></p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\BESTAMA_fixed\resources\views/admin/complaints/show.blade.php ENDPATH**/ ?>