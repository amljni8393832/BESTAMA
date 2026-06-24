<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Réclamation</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f1f5f9; margin: 0; padding: 20px; color: #1e293b; }
        .email-wrap { max-width: 600px; margin: 0 auto; }
        .header {
            background: #1a56db; color: #fff;
            padding: 24px 32px; border-radius: 12px 12px 0 0;
        }
        .header h1 { margin: 0; font-size: 20px; font-weight: 700; }
        .header p { margin: 4px 0 0; font-size: 13px; opacity: .8; }
        .body { background: #fff; padding: 32px; }
        .ref-box {
            background: #eff6ff; border-left: 4px solid #1a56db;
            padding: 16px 20px; border-radius: 0 8px 8px 0;
            margin-bottom: 24px;
        }
        .ref-label { font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: #64748b; }
        .ref-number { font-family: monospace; font-size: 20px; font-weight: 700; color: #1a56db; margin-top: 4px; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        .info-table tr:nth-child(odd) td { background: #f8fafc; }
        .info-table td { padding: 10px 14px; font-size: 14px; border: none; }
        .info-table td:first-child { font-weight: 600; color: #64748b; width: 180px; font-size: 12px; text-transform: uppercase; letter-spacing: .04em; }
        .desc-box { background: #f8fafc; border-radius: 8px; padding: 16px; margin-bottom: 24px; }
        .desc-label { font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: #94a3b8; margin-bottom: 8px; }
        .footer { background: #f8fafc; padding: 16px 32px; border-radius: 0 0 12px 12px; text-align: center; font-size: 12px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="email-wrap">
        <div class="header">
            <h1>🚌 BESTAMA — Nouvelle Réclamation</h1>
            <p>Une nouvelle réclamation passager a été soumise</p>
        </div>

        <div class="body">
            <div class="ref-box">
                <div class="ref-label">Numéro de référence</div>
                <div class="ref-number"><?php echo e($complaint->reference_number); ?></div>
            </div>

            <table class="info-table">
                <tr>
                    <td>Véhicule</td>
                    <td><strong><?php echo e($complaint->vehicle->code); ?></strong> — <?php echo e($complaint->vehicle->name); ?></td>
                </tr>
                <tr>
                    <td>Conducteur</td>
                    <td><?php echo e($complaint->vehicle->driver_name); ?></td>
                </tr>
                <tr>
                    <td>Passager</td>
                    <td><?php echo e($complaint->full_name); ?></td>
                </tr>
                <tr>
                    <td>Code passager</td>
                    <td><?php echo e($complaint->passenger_code); ?></td>
                </tr>
                <tr>
                    <td>Type de réclamation</td>
                    <td><strong><?php echo e($complaint->complaint_type); ?></strong></td>
                </tr>
                <tr>
                    <td>Date de l'incident</td>
                    <td><?php echo e($complaint->incident_date->format('d/m/Y')); ?></td>
                </tr>
                <tr>
                    <td>Heure de l'incident</td>
                    <td><?php echo e($complaint->incident_time); ?></td>
                </tr>
                <tr>
                    <td>Soumis le</td>
                    <td><?php echo e($complaint->created_at->format('d/m/Y à H:i')); ?></td>
                </tr>
            </table>

            <div class="desc-box">
                <div class="desc-label">Description de la réclamation</div>
                <p style="margin:0; font-size:14px; line-height:1.6;"><?php echo e($complaint->description); ?></p>
            </div>

            <p style="font-size:13px; color:#64748b; text-align:center;">
                Connectez-vous au tableau de bord admin pour traiter cette réclamation.
            </p>
        </div>

        <div class="footer">
            © <?php echo e(date('Y')); ?> BESTAMA — Système de Gestion des Réclamations<br>
            Cet e-mail a été envoyé automatiquement, merci de ne pas y répondre.
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\BESTAMA_fixed\resources\views/emails/complaint-notification.blade.php ENDPATH**/ ?>