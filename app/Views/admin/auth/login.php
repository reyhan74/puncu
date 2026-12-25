<?php
$error  = session()->getFlashdata('error');
$errors = session()->getFlashdata('errors') ?? [];
?>
<!doctype html>
<html lang="id" data-theme="light" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= esc($title ?? 'Masuk Admin') ?> — <?= esc(setting('site_name')) ?></title>
    <link rel="icon" href="<?= base_url('favicon.ico') ?>">
    <script>
        (function () {
            var root = document.documentElement;
            root.classList.add('js');
            var theme = 'light';
            try { theme = localStorage.getItem('puncu-theme') || 'light'; } catch (e) {}
            root.setAttribute('data-theme', theme === 'dark' ? 'dark' : 'light');
            root.setAttribute('data-bs-theme', theme === 'dark' ? 'dark' : 'light');
        })();
    </script>
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body class="admin-login-body">
    <main class="login-wrap">
        <div class="login-card">
            <a class="login-brand" href="<?= base_url('/') ?>">
                <span class="brand-mark" aria-hidden="true"><i class="bi bi-tree-fill"></i></span>
                <span><?= esc(setting('site_name')) ?></span>
            </a>
            <span class="eyebrow">Panel Admin</span>
            <h1 class="login-title">Masuk ke Panel Admin</h1>
            <p class="login-sub">Kelola berita, profil, potensi, galeri, dan pesan kontak portal Kecamatan Puncu.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger rounded-3 small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i><?= esc($error) ?>
                </div>
            <?php endif; ?>
            <?php if (! empty($errors)): ?>
                <div class="alert alert-danger rounded-3 small" role="alert">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $message): ?><li><?= esc($message) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('admin/login') ?>" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="loginEmail">Email</label>
                    <input type="email" class="form-control form-control-lg" id="loginEmail" name="email"
                           value="<?= esc(old('email'), 'attr') ?>" placeholder="nama@domain.com" required autocomplete="username" autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="loginPassword">Kata Sandi</label>
                    <input type="password" class="form-control form-control-lg" id="loginPassword" name="password"
                           placeholder="Masukkan kata sandi" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-puncu btn-lg w-100">
                    <i class="bi bi-box-arrow-in-right me-2" aria-hidden="true"></i>Masuk
                </button>
            </form>

            <div class="login-footer">
                <a href="<?= base_url('/') ?>"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke situs</a>
            </div>
        </div>
    </main>
</body>
</html>
