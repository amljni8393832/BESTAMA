<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BESTAMA — Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .login-wrap {
            width: 100%; max-width: 400px;
            padding: 1rem;
        }
        .login-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 2.25rem 2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,.06);
        }
        .logo-badge {
            background: #2563eb;
            color: #fff;
            font-weight: 700; font-size: 1.2rem;
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1.25rem;
        }
        h2 { font-size: 1.25rem; font-weight: 700; color: #111827; margin-bottom: .2rem; }
        .subtitle { color: #6b7280; font-size: .82rem; margin-bottom: 1.75rem; }
        .form-label { font-size: .82rem; font-weight: 500; color: #374151; }
        .form-control {
            border-color: #d1d5db; border-radius: 8px;
            font-family: 'Inter', sans-serif; font-size: .875rem;
            padding: .6rem .9rem;
        }
        .form-control:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
        .btn-login {
            background: #2563eb; color: #fff; border: none;
            border-radius: 8px; padding: .7rem;
            font-family: 'Inter', sans-serif; font-weight: 600;
            font-size: .875rem; width: 100%;
            transition: background .2s; cursor: pointer;
        }
        .btn-login:hover { background: #1d4ed8; }
        .form-check-label { font-size: .8rem; color: #6b7280; }
        .alert-error {
            background: #fef2f2; color: #991b1b;
            border: 1px solid #fecaca; border-radius: 8px;
            padding: .7rem 1rem; font-size: .82rem; margin-bottom: 1rem;
        }
        .footer-note { text-align: center; margin-top: 1.5rem; color: #9ca3af; font-size: .75rem; }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-card">
            <div class="logo-badge">B</div>
            <h2>Connexion Admin</h2>
            <p class="subtitle">BESTAMA — Système de gestion des réclamations</p>

            <?php if($errors->any()): ?>
                <div class="alert-error">
                    <i class="bi bi-exclamation-circle me-1"></i><?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label">Adresse e-mail</label>
                    <input type="email" name="email"
                        class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        value="<?php echo e(old('email')); ?>" placeholder="admin@bestama.ma" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password"
                        class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        placeholder="••••••••" required>
                </div>
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Se souvenir de moi</label>
                    </div>
                </div>
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                </button>
            </form>
        </div>
        <p class="footer-note">Accès réservé au personnel BESTAMA autorisé</p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\BESTAMA_fixed\resources\views/auth/login.blade.php ENDPATH**/ ?>