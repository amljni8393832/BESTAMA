<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'BESTAMA'); ?> — Gestion des Réclamations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-soft: #eff6ff;
            --sidebar-bg: #ffffff;
            --sidebar-border: #e5e7eb;
            --sidebar-width: 252px;
            --header-height: 60px;
            --body-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --border: #e5e7eb;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--body-bg);
            color: var(--text-main);
            margin: 0;
        }

        /* ── Sidebar ── */
        #sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            overflow-y: auto;
            z-index: 1040;
            display: flex; flex-direction: column;
            transition: transform .25s ease;
        }
        .sidebar-brand {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; gap: .6rem;
        }
        .logo-badge {
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            font-size: .72rem;
            padding: .3rem .55rem;
            border-radius: 7px;
            letter-spacing: .06em;
        }
        .brand-name {
            font-weight: 700; font-size: .95rem; color: var(--text-main);
        }
        .brand-sub {
            font-size: .68rem; color: var(--text-muted); font-weight: 400;
            display: block; margin-top: 1px;
        }
        .sidebar-nav { flex: 1; padding: .75rem 0; }
        .nav-section-label {
            color: #9ca3af;
            font-size: .62rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            padding: .75rem 1.25rem .3rem;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: .65rem;
            padding: .55rem 1.25rem;
            color: var(--text-muted);
            text-decoration: none;
            font-size: .845rem;
            font-weight: 400;
            border-radius: 0;
            border-left: 3px solid transparent;
            transition: all .15s;
            margin: .05rem 0;
        }
        .sidebar-link:hover {
            color: var(--primary);
            background: var(--primary-soft);
        }
        .sidebar-link.active {
            color: var(--primary);
            background: var(--primary-soft);
            border-left-color: var(--primary);
            font-weight: 600;
        }
        .sidebar-link i { font-size: .95rem; width: 1.1rem; text-align: center; flex-shrink: 0; }
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border);
            background: #f9fafb;
        }
        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .8rem; flex-shrink: 0;
        }
        .user-name { font-size: .82rem; font-weight: 600; color: var(--text-main); }
        .user-email { font-size: .72rem; color: var(--text-muted); }

        /* ── Main ── */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }
        .top-bar {
            height: var(--header-height);
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 1.75rem;
            position: sticky; top: 0; z-index: 100;
        }
        .page-title-text {
            font-size: .95rem; font-weight: 600; color: var(--text-main);
        }
        .page-content { flex: 1; padding: 1.75rem; }

        /* ── Stat Cards ── */
        .stat-card {
            background: var(--card-bg);
            border-radius: 10px;
            padding: 1.35rem;
            border: 1px solid var(--border);
            transition: box-shadow .2s;
        }
        .stat-card:hover { box-shadow: 0 2px 16px rgba(0,0,0,.06); }
        .icon-wrap {
            width: 44px; height: 44px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.15rem;
            margin-bottom: .9rem;
        }
        .stat-value { font-size: 1.75rem; font-weight: 700; line-height: 1; margin-bottom: .2rem; }
        .stat-label { color: var(--text-muted); font-size: .8rem; }

        /* ── Data Table ── */
        .data-table {
            background: var(--card-bg);
            border-radius: 10px;
            border: 1px solid var(--border);
            overflow: hidden;
        }
        .data-table .table { margin: 0; font-size: .845rem; }
        .data-table .table thead th {
            background: #f9fafb;
            color: #6b7280;
            font-size: .72rem; font-weight: 600;
            letter-spacing: .05em; text-transform: uppercase;
            border-bottom: 1px solid var(--border);
            padding: .8rem 1rem;
        }
        .data-table .table td {
            padding: .85rem 1rem; vertical-align: middle;
            border-color: #f3f4f6;
        }
        .data-table .table tbody tr:hover { background: #fafafa; }

        /* ── Badges ── */
        .badge { font-weight: 500; font-size: .7rem; padding: .3em .65em; border-radius: 20px; }

        /* ── Form controls ── */
        .form-control, .form-select {
            border-color: var(--border);
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: .875rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        /* ── Buttons ── */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; }

        /* ── Alert ── */
        .alert { border-radius: 9px; border: none; font-size: .875rem; }

        /* ── Mobile sidebar ── */
        @media (max-width: 991px) {
            #sidebar { transform: translateX(-100%); box-shadow: none; }
            #sidebar.show { transform: translateX(0); box-shadow: 4px 0 24px rgba(0,0,0,.12); }
            #main-content { margin-left: 0; }
        }
        .sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.35);
            z-index: 1039;
        }
        .sidebar-overlay.show { display: block; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<nav id="sidebar">
    <div class="sidebar-brand">
        <span class="logo-badge">BST</span>
        <div>
            <span class="brand-name">BESTAMA</span>
            <span class="brand-sub">Gestion des Réclamations</span>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-section-label">Navigation</div>

        <a href="<?php echo e(route('admin.dashboard')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
            <i class="bi bi-speedometer2"></i> Tableau de bord
        </a>
        <a href="<?php echo e(route('admin.complaints.index')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.complaints.*') ? 'active' : ''); ?>">
            <i class="bi bi-chat-left-dots"></i> Réclamations
        </a>
        <a href="<?php echo e(route('admin.vehicles.index')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.vehicles.*') ? 'active' : ''); ?>">
            <i class="bi bi-bus-front"></i> Véhicules
        </a>
        <a href="<?php echo e(route('admin.statistics')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('admin.statistics') ? 'active' : ''); ?>">
            <i class="bi bi-bar-chart-line"></i> Statistiques
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2 mb-2">
            <div class="user-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></div>
            <div>
                <div class="user-name"><?php echo e(auth()->user()->name); ?></div>
                <div class="user-email"><?php echo e(auth()->user()->email); ?></div>
            </div>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-sm w-100"
                style="background:#f3f4f6; color:#6b7280; border:1px solid #e5e7eb; font-size:.78rem; border-radius:7px;">
                <i class="bi bi-box-arrow-left me-1"></i>Déconnexion
            </button>
        </form>
    </div>
</nav>

<div id="main-content">
    <div class="top-bar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm d-lg-none" onclick="openSidebar()" style="padding:.35rem .55rem; border:1px solid #e5e7eb; border-radius:7px; background:#fff;">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="page-title-text"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge" style="background:#eff6ff; color:#2563eb; font-size:.72rem;">Admin</span>
            <span class="text-muted" style="font-size:.78rem;"><?php echo e(now()->format('d/m/Y')); ?></span>
        </div>
    </div>

    <div class="page-content">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert"
                 style="background:#f0fdf4; color:#166534; border-left:4px solid #22c55e;">
                <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.add('show');
        document.getElementById('sidebarOverlay').classList.add('show');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('show');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\BESTAMA_fixed\resources\views/layouts/admin.blade.php ENDPATH**/ ?>