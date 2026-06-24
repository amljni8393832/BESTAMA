<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réclamation — <?php echo e($vehicle->code); ?> | BESTAMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #2563eb; --primary-soft: #eff6ff; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            min-height: 100vh; display: flex; flex-direction: column;
        }
        .header {
            background: #fff; border-bottom: 1px solid #e5e7eb;
            padding: .9rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
        }
        .brand { font-weight: 700; font-size: 1rem; color: var(--primary); }
        .vehicle-tag {
            background: var(--primary-soft); color: var(--primary);
            font-size: .75rem; font-weight: 600; padding: .3rem .75rem;
            border-radius: 20px; font-family: 'JetBrains Mono', monospace;
        }
        .form-wrap {
            flex: 1; display: flex; align-items: center; justify-content: center;
            padding: 2rem 1rem;
        }
        .form-card {
            background: #fff; border-radius: 14px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 20px rgba(0,0,0,.05);
            padding: 2rem 1.75rem;
            width: 100%; max-width: 540px;
        }
        /* Steps */
        .steps {
            display: flex; align-items: center; margin-bottom: 1.75rem;
        }
        .step-dot {
            width: 32px; height: 32px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .78rem; font-weight: 600; flex-shrink: 0;
            transition: all .25s;
        }
        .step-dot.active { background: var(--primary); color: #fff; box-shadow: 0 0 0 4px rgba(37,99,235,.15); }
        .step-dot.done { background: #10b981; color: #fff; }
        .step-dot.pending { background: #f3f4f6; color: #9ca3af; border: 1px solid #e5e7eb; }
        .step-line { flex: 1; height: 2px; background: #f3f4f6; margin: 0 .4rem; transition: background .25s; }
        .step-line.done { background: #10b981; }
        /* Type cards */
        .type-option { display: none; }
        .type-label {
            display: flex; align-items: center; gap: .75rem;
            padding: .8rem 1rem; border: 1.5px solid #e5e7eb;
            border-radius: 10px; cursor: pointer; margin-bottom: .65rem;
            transition: all .18s;
        }
        .type-label:hover { border-color: var(--primary); background: var(--primary-soft); }
        .type-option:checked + .type-label { border-color: var(--primary); background: var(--primary-soft); }
        .type-icon {
            width: 38px; height: 38px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0;
        }
        .type-name { font-size: .845rem; font-weight: 500; color: #111827; }
        /* Fields */
        .form-label { font-size: .8rem; font-weight: 500; color: #374151; }
        .form-control, .form-select {
            border-color: #d1d5db; border-radius: 8px;
            font-family: 'Inter', sans-serif; font-size: .875rem;
            padding: .6rem .9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }
        textarea.form-control { resize: vertical; min-height: 120px; }
        /* Buttons */
        .btn-next {
            background: var(--primary); color: #fff; border: none;
            border-radius: 9px; padding: .7rem 1.25rem;
            font-family: 'Inter', sans-serif; font-weight: 600; font-size: .875rem;
            width: 100%; cursor: pointer; transition: background .18s;
        }
        .btn-next:hover { background: #1d4ed8; }
        .btn-back {
            background: #fff; color: #6b7280; border: 1.5px solid #e5e7eb;
            border-radius: 9px; padding: .7rem 1.25rem;
            font-family: 'Inter', sans-serif; font-weight: 500; font-size: .875rem;
            cursor: pointer; transition: all .18s;
        }
        .btn-back:hover { background: #f9fafb; border-color: #d1d5db; }
        /* Panels */
        .step-panel { display: none; animation: fadeUp .25s ease; }
        .step-panel.active { display: block; }
        @keyframes fadeUp { from { opacity:0; transform: translateY(6px); } to { opacity:1; transform:translateY(0); } }
        footer { text-align: center; padding: 1rem; color: #9ca3af; font-size: .74rem; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">BESTAMA</div>
        <span class="vehicle-tag"><i class="bi bi-bus-front me-1"></i><?php echo e($vehicle->code); ?></span>
    </div>

    <div class="form-wrap">
        <div class="form-card">
            <h4 style="font-size:1.1rem; font-weight:700; color:#111827; margin-bottom:.2rem;">Soumettre une Réclamation</h4>
            <p style="color:#6b7280; font-size:.8rem; margin-bottom:1.5rem;">
                <?php echo e($vehicle->name); ?> · Conducteur: <?php echo e($vehicle->driver_name); ?>

            </p>

            
            <div class="mb-4">
                <div class="steps">
                    <div><div class="step-dot active" id="dot1">1</div></div>
                    <div class="step-line" id="line1"></div>
                    <div><div class="step-dot pending" id="dot2">2</div></div>
                    <div class="step-line" id="line2"></div>
                    <div><div class="step-dot pending" id="dot3">3</div></div>
                </div>
                <div class="d-flex justify-content-between" style="font-size:.68rem; color:#9ca3af;">
                    <span>Type</span><span>Informations</span><span>Description</span>
                </div>
            </div>

            <?php if($errors->any()): ?>
            <div class="mb-3 p-3 rounded" style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; font-size:.82rem;">
                <i class="bi bi-exclamation-circle me-1"></i>Veuillez corriger les erreurs ci-dessous.
            </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('complaint.store', $vehicle->code)); ?>">
                <?php echo csrf_field(); ?>

                
                <div class="step-panel active" id="step1">
                    <h6 style="font-size:.875rem; font-weight:600; color:#111827; margin-bottom:1rem;">Quel type de réclamation ?</h6>
                    <?php
                        $tc = [
                            'Comportement de conducteur' => ['icon'=>'bi-person-x','color'=>'#ef4444','bg'=>'#fef2f2'],
                            'Retard'                     => ['icon'=>'bi-clock-history','color'=>'#d97706','bg'=>'#fffbeb'],
                            'État de la voiture'         => ['icon'=>'bi-wrench','color'=>'#8b5cf6','bg'=>'#f5f3ff'],
                            'Point de ramassage'          => ['icon'=>'bi-geo-alt','color'=>'#2563eb','bg'=>'#eff6ff'],
                            'GPS / Géolocalisation'       => ['icon'=>'bi-map','color'=>'#059669','bg'=>'#f0fdf4'],
                        ];
                    ?>
                    <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $cfg = $tc[$type] ?? ['icon'=>'bi-chat','color'=>'#6b7280','bg'=>'#f9fafb']; ?>
                    <input type="radio" name="complaint_type" id="t<?php echo e($loop->index); ?>"
                           class="type-option" value="<?php echo e($type); ?>"
                           <?php echo e(old('complaint_type') == $type ? 'checked' : ''); ?>>
                    <label class="type-label" for="t<?php echo e($loop->index); ?>">
                        <div class="type-icon" style="background:<?php echo e($cfg['bg']); ?>; color:<?php echo e($cfg['color']); ?>;">
                            <i class="bi <?php echo e($cfg['icon']); ?>"></i>
                        </div>
                        <span class="type-name"><?php echo e($type); ?></span>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php $__errorArgs = ['complaint_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div style="color:#dc2626; font-size:.78rem; margin-top:.25rem;">
                        <i class="bi bi-exclamation-circle me-1"></i><?php echo e($message); ?>

                    </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <div class="mt-4">
                        <button type="button" class="btn-next" onclick="goStep(2)">
                            Suivant <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>

                
                <div class="step-panel" id="step2">
                    <h6 style="font-size:.875rem; font-weight:600; color:#111827; margin-bottom:1rem;">Vos informations</h6>
                    <div class="mb-3">
                        <label class="form-label">Nom complet <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control <?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('full_name')); ?>" placeholder="Votre nom et prénom">
                        <?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Code Passager <span class="text-danger">*</span></label>
                        <input type="text" name="passenger_code" class="form-control <?php $__errorArgs = ['passenger_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('passenger_code')); ?>" placeholder="PASS-XXXX">
                        <?php $__errorArgs = ['passenger_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">Date de l'incident <span class="text-danger">*</span></label>
                            <input type="date" name="incident_date" class="form-control <?php $__errorArgs = ['incident_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('incident_date')); ?>" max="<?php echo e(date('Y-m-d')); ?>">
                            <?php $__errorArgs = ['incident_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Heure <span class="text-danger">*</span></label>
                            <input type="time" name="incident_time" class="form-control <?php $__errorArgs = ['incident_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('incident_time')); ?>">
                            <?php $__errorArgs = ['incident_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="button" class="btn-back flex-fill" onclick="goStep(1)">
                            <i class="bi bi-arrow-left me-2"></i>Retour
                        </button>
                        <button type="button" class="btn-next flex-fill" onclick="goStep(3)">
                            Suivant <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>

                
                <div class="step-panel" id="step3">
                    <h6 style="font-size:.875rem; font-weight:600; color:#111827; margin-bottom:1rem;">Décrivez votre réclamation</h6>
                    <div class="mb-4">
                        <label class="form-label">Description détaillée <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                  placeholder="Décrivez en détail ce qui s'est passé…" rows="6"><?php echo e(old('description')); ?></textarea>
                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="form-text" style="font-size:.72rem; color:#9ca3af;">Minimum 10 caractères.</div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn-back flex-fill" onclick="goStep(2)">
                            <i class="bi bi-arrow-left me-2"></i>Retour
                        </button>
                        <button type="submit" class="btn-next flex-fill">
                            <i class="bi bi-send me-2"></i>Soumettre
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <footer>© <?php echo e(date('Y')); ?> BESTAMA — Système de gestion des réclamations</footer>

    <script>
        let cur = 1;
        function goStep(s) {
            if (s === 2 && !document.querySelector('input[name="complaint_type"]:checked')) {
                alert('Veuillez sélectionner un type de réclamation.');
                return;
            }
            if (s === 3) {
                const name = document.querySelector('[name="full_name"]').value.trim();
                const code = document.querySelector('[name="passenger_code"]').value.trim();
                const date = document.querySelector('[name="incident_date"]').value;
                const time = document.querySelector('[name="incident_time"]').value;
                if (!name || !code || !date || !time) {
                    alert('Veuillez remplir tous les champs obligatoires.');
                    return;
                }
            }
            document.getElementById('step' + cur).classList.remove('active');
            for (let i = 1; i <= 3; i++) {
                const d = document.getElementById('dot' + i);
                if (i < s) { d.className = 'step-dot done'; d.innerHTML = '<i class="bi bi-check"></i>'; }
                else if (i === s) { d.className = 'step-dot active'; d.innerHTML = i; }
                else { d.className = 'step-dot pending'; d.innerHTML = i; }
            }
            for (let i = 1; i <= 2; i++) {
                document.getElementById('line' + i).className = 'step-line' + (i < s ? ' done' : '');
            }
            cur = s;
            document.getElementById('step' + s).classList.add('active');
        }

        <?php if($errors->any()): ?>
            <?php if(old('description')): ?> goStep(3);
            <?php elseif(old('full_name')): ?> goStep(2);
            <?php endif; ?>
        <?php endif; ?>
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
<?php /**PATH C:\xampp\htdocs\BESTAMA_fixed\resources\views/public/complaint-form.blade.php ENDPATH**/ ?>