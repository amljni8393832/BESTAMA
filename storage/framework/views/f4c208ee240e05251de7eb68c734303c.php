<?php $__env->startSection('title', 'Ajouter un véhicule'); ?>
<?php $__env->startSection('page-title', 'Ajouter un Véhicule'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-3">
    <a href="<?php echo e(route('admin.vehicles.index')); ?>" class="btn btn-sm" style="border:1px solid #d1d5db; border-radius:7px; color:#374151; font-size:.82rem;">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="stat-card">
            <h6 class="mb-4" style="font-size:.9rem; font-weight:600; color:#111827;">Informations du véhicule</h6>
            <form method="POST" action="<?php echo e(route('admin.vehicles.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label" style="font-size:.8rem; font-weight:500; color:#374151;">
                        Code Véhicule <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="code" class="form-control <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        value="<?php echo e(old('code')); ?>" placeholder="BUS-001"
                        style="font-family:'JetBrains Mono',monospace; text-transform:uppercase; font-size:.875rem;">
                    <div class="form-text" style="font-size:.74rem; color:#9ca3af;">Majuscules, chiffres et tirets. Ex: BUS-001</div>
                    <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size:.8rem; font-weight:500; color:#374151;">
                        Nom du véhicule <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        value="<?php echo e(old('name')); ?>" placeholder="Mercedes Citaro 001" style="font-size:.875rem;">
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="mb-4">
                    <label class="form-label" style="font-size:.8rem; font-weight:500; color:#374151;">
                        Nom du conducteur <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="driver_name" class="form-control <?php $__errorArgs = ['driver_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        value="<?php echo e(old('driver_name')); ?>" placeholder="Ahmed Benjelloun" style="font-size:.875rem;">
                    <?php $__errorArgs = ['driver_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill" style="border-radius:8px; font-size:.875rem;">
                        <i class="bi bi-plus-lg me-2"></i>Ajouter le véhicule
                    </button>
                    <a href="<?php echo e(route('admin.vehicles.index')); ?>" class="btn" style="border:1px solid #d1d5db; border-radius:8px; color:#374151; font-size:.875rem;">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\BESTAMA_fixed\resources\views/admin/vehicles/create.blade.php ENDPATH**/ ?>