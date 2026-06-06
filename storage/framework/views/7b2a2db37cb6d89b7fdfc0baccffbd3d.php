<?php $__env->startSection('title', $vehicle->code); ?>
<?php $__env->startSection('page-title', 'Véhicule ' . $vehicle->code); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-3 d-flex gap-2">
    <a href="<?php echo e(route('admin.vehicles.index')); ?>" class="btn btn-sm" style="border:1px solid #d1d5db; border-radius:7px; color:#374151; font-size:.82rem;">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
    <a href="<?php echo e(route('admin.vehicles.edit', $vehicle)); ?>" class="btn btn-sm"
       style="border:1px solid #bfdbfe; background:#eff6ff; color:#2563eb; border-radius:7px; font-size:.82rem;">
        <i class="bi bi-pencil me-1"></i>Modifier
    </a>
    <a href="<?php echo e(route('admin.vehicles.print-qr', $vehicle)); ?>" class="btn btn-sm" target="_blank"
       style="border:1px solid #bbf7d0; background:#f0fdf4; color:#15803d; border-radius:7px; font-size:.82rem;">
        <i class="bi bi-printer me-1"></i>Imprimer QR
    </a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="icon-wrap mx-auto mb-3" style="background:#eff6ff; color:#2563eb; width:56px; height:56px; border-radius:13px; font-size:1.4rem; display:flex; align-items:center; justify-content:center;">
                <i class="bi bi-bus-front"></i>
            </div>
            <h5 style="font-weight:700; font-size:1.05rem; color:#111827; margin-bottom:.2rem;"><?php echo e($vehicle->code); ?></h5>
            <p style="color:#6b7280; font-size:.845rem; margin-bottom:.2rem;"><?php echo e($vehicle->name); ?></p>
            <p style="color:#9ca3af; font-size:.82rem; margin-bottom:1.25rem;"><i class="bi bi-person me-1"></i><?php echo e($vehicle->driver_name); ?></p>

            <div class="p-3 rounded mb-3" style="background:#f9fafb; border:1px solid #f3f4f6;">
                <div class="mb-2" style="font-size:.7rem; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af;">QR Code</div>
                <?php if(isset($qr)): ?>
                    <img src="<?php echo e($qr); ?>" alt="QR Code" style="width:150px; height:150px;">
                <?php else: ?>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo e(urlencode(url('/reclamation/' . $vehicle->code))); ?>"
                         alt="QR Code" style="width:150px; height:150px;">
                <?php endif; ?>
                <div class="mt-2" style="font-size:.68rem; color:#9ca3af; word-break:break-all; font-family:'JetBrains Mono',monospace;">
                    <?php echo e(url('/reclamation/' . $vehicle->code)); ?>

                </div>
            </div>

            <div class="p-3 rounded" style="background:#eff6ff;">
                <div style="font-weight:700; color:#2563eb; font-size:1.75rem; line-height:1;"><?php echo e($vehicle->complaints->count()); ?></div>
                <div style="color:#6b7280; font-size:.78rem;">réclamations totales</div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="data-table">
            <div class="p-3 border-bottom">
                <h6 class="mb-0" style="font-size:.875rem; font-weight:600; color:#111827;">Réclamations du véhicule</h6>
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
                        <?php $__empty_1 = true; $__currentLoopData = $vehicle->complaints->sortByDesc('created_at')->take(20); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <a href="<?php echo e(route('admin.complaints.show', $c)); ?>"
                                   style="font-family:'JetBrains Mono',monospace; font-size:.76rem; color:#2563eb; text-decoration:none; font-weight:500;">
                                    <?php echo e($c->reference_number); ?>

                                </a>
                            </td>
                            <td style="font-size:.845rem; color:#111827;"><?php echo e($c->full_name); ?></td>
                            <td style="font-size:.78rem; color:#6b7280;"><?php echo e(Str::limit($c->complaint_type, 20)); ?></td>
                            <td><span class="badge bg-<?php echo e($c->status_badge_class); ?>"><?php echo e($c->status); ?></span></td>
                            <td style="font-size:.76rem; color:#9ca3af;"><?php echo e($c->created_at->format('d/m/Y')); ?></td>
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\BESTAMA_fixed\resources\views/admin/vehicles/show.blade.php ENDPATH**/ ?>