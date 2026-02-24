<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIMPEG</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --accent: #4f7cff; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #1a1f2e 0%, #2d3561 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 60px rgba(0,0,0,.3);
        }
        .login-logo {
            font-size: 2rem;
            color: var(--accent);
        }
        .login-title { font-size: 1.5rem; font-weight: 800; margin-bottom: 4px; }
        .login-sub   { color: #64748b; font-size: .875rem; }
        .form-label  { font-weight: 600; font-size: .85rem; }
        .form-control {
            border-radius: 10px; padding: .65rem 1rem;
            border: 1.5px solid #e2e6f0;
            transition: border .2s;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,124,255,.15);
        }
        .btn-login {
            background: var(--accent); color: #fff; border: none;
            border-radius: 10px; padding: .7rem; font-weight: 700;
            font-size: .95rem; width: 100%;
            transition: background .2s;
        }
        .btn-login:hover { background: #3b6cf5; }
        .demo-info {
            background: #f8fafc;
            border: 1px solid #e2e6f0;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .8rem;
        }
        .demo-info code {
            background: #e8eaf0;
            padding: 1px 5px;
            border-radius: 4px;
            font-size: .8rem;
        }
        .alert { border-radius: 10px; font-size: .875rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="login-logo mb-2"><i class="bi bi-buildings-fill"></i></div>
            <div class="login-title">SIMPEG</div>
            <div class="login-sub">Sistem Manajemen Pegawai Berbasis Web</div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger mb-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success mb-3">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form action="/login" method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Alamat Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@perusahaan.com"
                       value="<?= old('email') ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
