<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'SIMPEG') ?> — SIMPEG</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary:     #1a1f2e;
            --accent:      #4f7cff;
            --accent-light:#eef2ff;
            --success:     #22c55e;
            --danger:      #ef4444;
            --warning:     #f59e0b;
            --sidebar-w:   260px;
            --font:        'Plus Jakarta Sans', sans-serif;
            --mono:        'DM Mono', monospace;
        }

        * { box-sizing: border-box; }

        body {
            font-family: var(--font);
            background: #f5f7ff;
            color: var(--primary);
            min-height: 100vh;
        }

        /* ── Sidebar ─────────────────────────────── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--primary);
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 1.5rem 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .sidebar-brand .brand-name {
            font-size: 1.25rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
        }

        .sidebar-brand .brand-sub {
            font-size: .7rem;
            color: rgba(255,255,255,.4);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 2px;
        }

        .sidebar-user {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.06);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-user .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--accent);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: .85rem;
            color: #fff;
            flex-shrink: 0;
        }

        .sidebar-user .user-info .name { font-size: .85rem; font-weight: 600; color: #fff; }
        .sidebar-user .user-info .role-badge {
            font-size: .65rem;
            padding: 1px 8px;
            border-radius: 20px;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
        }
        .role-badge.admin  { background: rgba(79,124,255,.25); color: #7fa8ff; }
        .role-badge.pegawai{ background: rgba(34,197,94,.2);   color: #4ade80; }

        .sidebar-nav { padding: .75rem 1rem; flex: 1; }

        .nav-section-title {
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,.25);
            padding: .75rem .5rem .3rem;
            font-weight: 600;
        }

        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: .55rem .75rem;
            border-radius: 8px;
            color: rgba(255,255,255,.6);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            transition: all .15s;
            margin-bottom: 2px;
        }

        .sidebar-link:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }

        .sidebar-link.active {
            background: var(--accent);
            color: #fff;
        }

        .sidebar-link i { font-size: 1rem; flex-shrink: 0; }

        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,.06);
        }

        .sidebar-footer a {
            display: flex; align-items: center; gap: 8px;
            color: rgba(255,255,255,.4);
            text-decoration: none;
            font-size: .85rem;
            font-weight: 500;
            transition: color .15s;
        }
        .sidebar-footer a:hover { color: #ef4444; }

        /* ── Main Content ─────────────────────────── */
        .main-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            background: #fff;
            border-bottom: 1px solid #e8eaf0;
            padding: 0 2rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .page-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary);
        }

        .content {
            padding: 2rem;
            flex: 1;
        }

        /* ── Cards ────────────────────────────────── */
        .card {
            border: 1px solid #e8eaf0;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(26,31,46,.04);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #e8eaf0;
            border-radius: 12px 12px 0 0 !important;
            padding: 1rem 1.5rem;
            font-weight: 700;
            font-size: .95rem;
        }

        /* ── Stat Cards ───────────────────────────── */
        .stat-card {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            display: flex; align-items: center; gap: 1rem;
        }

        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.35rem;
        }

        .stat-icon.blue   { background: #eef2ff; color: var(--accent); }
        .stat-icon.green  { background: #dcfce7; color: #16a34a; }
        .stat-icon.orange { background: #fff7ed; color: #ea580c; }
        .stat-icon.purple { background: #f3e8ff; color: #9333ea; }

        .stat-value { font-size: 1.75rem; font-weight: 800; line-height: 1; }
        .stat-label { font-size: .8rem; color: #64748b; margin-top: 3px; font-weight: 500; }

        /* ── Tables ───────────────────────────────── */
        .table { font-size: .875rem; }
        .table th { font-weight: 700; font-size: .75rem; text-transform: uppercase; letter-spacing: .5px; color: #64748b; background: #f8fafc; }
        .table-hover tbody tr:hover { background: #f8fafc; }

        /* ── Buttons ──────────────────────────────── */
        .btn { font-weight: 600; font-size: .85rem; border-radius: 8px; }
        .btn-primary { background: var(--accent); border-color: var(--accent); }
        .btn-primary:hover { background: #3b6cf5; border-color: #3b6cf5; }

        /* ── Forms ────────────────────────────────── */
        .form-label { font-weight: 600; font-size: .85rem; margin-bottom: .35rem; }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #d4d8e8;
            font-size: .9rem;
            padding: .55rem .85rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,124,255,.15);
        }

        /* ── Alerts ───────────────────────────────── */
        .alert { border-radius: 10px; font-size: .875rem; font-weight: 500; border: none; }
        .alert-success { background: #dcfce7; color: #15803d; }
        .alert-danger  { background: #fee2e2; color: #b91c1c; }

        /* ── Badge ────────────────────────────────── */
        .badge { font-weight: 600; }

        /* ── Photo preview ────────────────────────── */
        .photo-preview {
            width: 80px; height: 80px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid var(--accent-light);
        }

        .employee-avatar {
            width: 40px; height: 40px;
            object-fit: cover;
            border-radius: 50%;
        }

        .nip-badge {
            font-family: var(--mono);
            font-size: .75rem;
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 5px;
            color: #475569;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<nav class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-name"><i class="bi bi-buildings-fill me-2" style="color:var(--accent)"></i>SIMPEG</div>
        <div class="brand-sub">Sistem Manajemen Pegawai</div>
    </div>

    <div class="sidebar-user">
        <div class="avatar"><?= strtoupper(substr(session()->get('name') ?? 'U', 0, 1)) ?></div>
        <div class="user-info">
            <div class="name"><?= esc(session()->get('name')) ?></div>
            <span class="role-badge <?= session()->get('role') ?>"><?= ucfirst(session()->get('role')) ?></span>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-section-title">Menu</div>
        <a href="/dashboard" class="sidebar-link <?= uri_string() === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="/profile" class="sidebar-link <?= str_starts_with(uri_string(), 'profile') ? 'active' : '' ?>">
            <i class="bi bi-person-circle"></i> Profil Saya
        </a>

        <?php if (session()->get('role') === 'admin'): ?>
        <div class="nav-section-title">Master Data</div>
        <a href="/departments" class="sidebar-link <?= str_starts_with(uri_string(), 'departments') ? 'active' : '' ?>">
            <i class="bi bi-diagram-3"></i> Departemen
        </a>
        <a href="/positions" class="sidebar-link <?= str_starts_with(uri_string(), 'positions') ? 'active' : '' ?>">
            <i class="bi bi-briefcase"></i> Jabatan
        </a>

        <div class="nav-section-title">Pegawai</div>
        <a href="/employees" class="sidebar-link <?= str_starts_with(uri_string(), 'employees') ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Data Pegawai
        </a>
        <?php endif; ?>
    </div>

    <div class="sidebar-footer">
        <a href="/logout"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>
</nav>

<!-- Main Content -->
<div class="main-wrap">
    <div class="top-bar">
        <div class="page-title"><?= esc($title ?? 'Dashboard') ?></div>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted" style="font-size:.8rem"><?= date('D, d M Y') ?></span>
        </div>
    </div>

    <div class="content">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors') || isset($errors)): ?>
            <?php $errList = session()->getFlashdata('errors') ?? $errors ?? []; ?>
            <?php if (!empty($errList)): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-1">
                    <?php foreach ($errList as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
