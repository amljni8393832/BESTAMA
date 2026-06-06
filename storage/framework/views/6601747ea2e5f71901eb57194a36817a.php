<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>QR Code — <?php echo e($vehicle->code); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #fff;
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh;
        }
        .wrap { text-align: center; }
        .card {
            border: 2px solid #2563eb;
            border-radius: 16px; padding: 2.5rem 2rem;
            max-width: 320px; width: 100%;
            display: inline-block;
        }
        .brand { font-weight: 700; font-size: 1.3rem; color: #2563eb; margin-bottom: .2rem; }
        .subtitle { color: #6b7280; font-size: .78rem; margin-bottom: 1.5rem; }
        .qr-wrap { background: #f9fafb; border-radius: 10px; padding: 1.25rem; display: inline-block; margin-bottom: 1.5rem; }
        .code { font-family: 'JetBrains Mono', monospace; font-size: 1.5rem; font-weight: 700; color: #111827; margin-bottom: .4rem; }
        .vname { color: #6b7280; font-size: .845rem; margin-bottom: .2rem; }
        .driver { color: #9ca3af; font-size: .78rem; margin-bottom: 1.5rem; }
        .url-label { font-size: .68rem; color: #9ca3af; text-transform: uppercase; letter-spacing: .08em; margin-bottom: .3rem; }
        .url { font-family: 'JetBrains Mono', monospace; font-size: .7rem; color: #2563eb; word-break: break-all; margin-bottom: 1.5rem; }
        .cta { background: #eff6ff; border-radius: 8px; padding: .75rem 1rem; font-size: .8rem; color: #2563eb; font-weight: 500; }
        .actions { margin-top: 1.5rem; }
        @media print { .actions { display: none; } body { background: #fff; } }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <div class="brand">BESTAMA</div>
            <div class="subtitle">Scannez pour signaler une réclamation</div>

            <div class="qr-wrap">
                <?php if(isset($qr)): ?>
                    <img src="<?php echo e($qr); ?>" alt="QR Code" style="width:200px; height:200px;">
                <?php else: ?>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo e(urlencode(url('/reclamation/' . $vehicle->code))); ?>"
                         alt="QR Code" style="width:200px; height:200px;">
                <?php endif; ?>
            </div>

            <div class="code"><?php echo e($vehicle->code); ?></div>
            <div class="vname"><?php echo e($vehicle->name); ?></div>
            <div class="driver">Conducteur: <?php echo e($vehicle->driver_name); ?></div>

            <div class="url-label">Lien de réclamation</div>
            <div class="url"><?php echo e(url('/reclamation/' . $vehicle->code)); ?></div>

            <div class="cta">📱 Scannez ce QR code avec votre téléphone pour soumettre une réclamation</div>
        </div>

        <div class="actions">
            <button onclick="window.print()"
                style="margin-top:1.25rem; padding:.65rem 1.5rem; background:#2563eb; color:#fff; border:none; border-radius:8px; cursor:pointer; font-family:'Inter',sans-serif; font-weight:600; font-size:.875rem;">
                🖨️ Imprimer
            </button>
            <a href="<?php echo e(route('admin.vehicles.index')); ?>"
               style="margin-left:1rem; color:#6b7280; font-size:.845rem; text-decoration:none;">
                ← Retour
            </a>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\BESTAMA_fixed\resources\views/admin/vehicles/print-qr.blade.php ENDPATH**/ ?>