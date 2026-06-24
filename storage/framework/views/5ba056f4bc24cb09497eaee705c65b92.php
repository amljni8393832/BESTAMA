<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réclamation enregistrée | BESTAMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 2rem 1rem;
        }
        .card {
            background: #fff; border: 1px solid #e5e7eb;
            border-radius: 14px; padding: 2.5rem 2rem;
            width: 100%; max-width: 480px; text-align: center;
            box-shadow: 0 2px 20px rgba(0,0,0,.05);
        }
        .check-ring {
            width: 68px; height: 68px; border-radius: 50%;
            background: #f0fdf4; margin: 0 auto 1.25rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.75rem; color: #16a34a;
            animation: pop .45s cubic-bezier(.175,.885,.32,1.275);
        }
        @keyframes pop { 0%{transform:scale(0);opacity:0} 100%{transform:scale(1);opacity:1} }
        h3 { font-size: 1.15rem; font-weight: 700; color: #111827; margin-bottom: .3rem; }
        .sub { color: #6b7280; font-size: .82rem; margin-bottom: 1.75rem; }
        .ref-box {
            background: #f9fafb; border: 1.5px dashed #e5e7eb;
            border-radius: 10px; padding: 1.25rem; margin-bottom: 1.5rem;
        }
        .ref-label { font-size: .68rem; text-transform: uppercase; letter-spacing: .08em; color: #9ca3af; margin-bottom: .4rem; }
        .ref-num { font-family: 'JetBrains Mono', monospace; font-size: 1.3rem; font-weight: 700; color: #2563eb; }
        .info-grid {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: .65rem; margin-bottom: 1.75rem; text-align: left;
        }
        .info-item { background: #f9fafb; border-radius: 8px; padding: .7rem .9rem; }
        .info-label { color: #9ca3af; font-size: .68rem; text-transform: uppercase; letter-spacing: .06em; }
        .info-val { color: #111827; font-size: .8rem; font-weight: 500; margin-top: .15rem; }
        .btn-new {
            background: #2563eb; color: #fff; border: none;
            border-radius: 9px; padding: .7rem 1.75rem;
            font-family: 'Inter', sans-serif; font-weight: 600; font-size: .875rem;
            text-decoration: none; display: inline-block; transition: background .18s;
        }
        .btn-new:hover { background: #1d4ed8; color: #fff; }
        .note { color: #9ca3af; font-size: .74rem; margin-top: 1.25rem; line-height: 1.6; }
    </style>
</head>
<body>
    <div class="card">
        <div class="check-ring"><i class="bi bi-check-lg"></i></div>
        <h3>Réclamation enregistrée !</h3>
        <p class="sub">Votre réclamation a bien été transmise au département concerné.</p>

        <div class="ref-box">
            <div class="ref-label">Numéro de référence</div>
            <div class="ref-num"><?php echo e($complaint->reference_number); ?></div>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Véhicule</div>
                <div class="info-val"><?php echo e($complaint->vehicle->code); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Type</div>
                <div class="info-val"><?php echo e(Str::limit($complaint->complaint_type, 22)); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Date incident</div>
                <div class="info-val"><?php echo e($complaint->incident_date->format('d/m/Y')); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Statut</div>
                <div class="info-val" style="color:#d97706;">● <?php echo e($complaint->status); ?></div>
            </div>
        </div>

        <a href="<?php echo e(route('complaint.show', $complaint->vehicle->code)); ?>" class="btn-new">
            <i class="bi bi-plus-circle me-2"></i>Nouvelle réclamation
        </a>

        <p class="note">
            <i class="bi bi-info-circle me-1"></i>
            Conservez votre référence <strong style="color:#2563eb;"><?php echo e($complaint->reference_number); ?></strong> pour le suivi de votre dossier.
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\BESTAMA_fixed\resources\views/public/success.blade.php ENDPATH**/ ?>