<?php
$current     = trim(uri_string(), '/');
$segments    = explode('/', $current);
$activeRes   = $segments[0] === 'admin' ? ($segments[1] ?? '') : '';
$adminName   = session('admin_name') ?? 'Administrator';
$adminEmail  = session('admin_email') ?? '';
$initial     = mb_strtoupper(mb_substr($adminName, 0, 1));
$resources   = \App\Libraries\AdminResources::all();
$unreadCount = 0;
try {
    $unreadCount = model(\App\Models\ContactMessageModel::class)->where('is_read', 0)->countAllResults();
} catch (\Throwable) {
}
$groups = ['Konten', 'Profil', 'Potensi'];
?>
<!doctype html>
<html lang="id" data-theme="light" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= esc($title ?? 'Panel Admin') ?> — Admin <?= esc(setting('site_name')) ?></title>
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
<body class="admin-body">
    <a class="skip-link" href="#adminContent">Lewati ke konten utama</a>

    <div class="admin-shell">
        <aside class="offcanvas-lg offcanvas-start admin-sidebar" tabindex="-1" id="adminSidebar" aria-label="Navigasi panel admin">
            <div class="offcanvas-header d-lg-none">
                <span class="fw-bold text-green">Menu Admin</span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup menu"></button>
            </div>
            <div class="admin-sidebar-inner">
                <a class="admin-brand" href="<?= site_url('admin') ?>">
                    <span class="brand-mark" aria-hidden="true"><i class="bi bi-tree-fill"></i></span>
                    <span>
                        <strong><?= esc(setting('site_name')) ?></strong>
                        <small>Panel Admin</small>
                    </span>
                </a>

                <nav class="admin-nav" aria-label="Menu panel admin">
                    <a class="admin-nav-link<?= $current === 'admin' ? ' active' : '' ?>" href="<?= site_url('admin') ?>"<?= $current === 'admin' ? ' aria-current="page"' : '' ?>>
                        <i class="bi bi-speedometer2" aria-hidden="true"></i>Dashboard
                    </a>

                    <?php foreach ($groups as $group): ?>
                        <span class="admin-nav-label"><?= esc($group) ?></span>
                        <?php foreach ($resources as $key => $res): ?>
                            <?php if (($res['group'] ?? '') !== $group) { continue; } ?>
                            <a class="admin-nav-link<?= $activeRes === $key ? ' active' : '' ?>" href="<?= site_url('admin/' . $key) ?>"<?= $activeRes === $key ? ' aria-current="page"' : '' ?>>
                                <i class="bi <?= esc(portal_icon($res['icon'] ?? null, 'bi-grid-3x3-gap'), 'attr') ?>" aria-hidden="true"></i>
                                <span><?= esc($res['label']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    <?php endforeach; ?>

                    <span class="admin-nav-label">Situs</span>
                    <a class="admin-nav-link<?= $current === 'admin/pesan' || str_starts_with($current, 'admin/pesan/') ? ' active' : '' ?>" href="<?= site_url('admin/pesan') ?>">
                        <i class="bi bi-inbox" aria-hidden="true"></i><span>Pesan Masuk</span>
                        <?php if ($unreadCount > 0): ?>
                            <span class="badge rounded-pill text-bg-danger ms-auto"><?= $unreadCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a class="admin-nav-link<?= $current === 'admin/pengaturan' ? ' active' : '' ?>" href="<?= site_url('admin/pengaturan') ?>">
                        <i class="bi bi-sliders" aria-hidden="true"></i>Pengaturan Situs
                    </a>
                    <a class="admin-nav-link<?= $current === 'admin/akun' ? ' active' : '' ?>" href="<?= site_url('admin/akun') ?>">
                        <i class="bi bi-person-gear" aria-hidden="true"></i>Akun Saya
                    </a>
                </nav>

                <div class="admin-sidebar-footer">
                    <a class="btn btn-soft btn-sm w-100" href="<?= base_url('/') ?>" target="_blank" rel="noopener">
                        <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>Lihat Situs
                    </a>
                    <form method="post" action="<?= site_url('admin/logout') ?>" class="mt-2">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <button class="btn btn-soft btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Buka menu admin">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
                <h1 class="admin-page-title"><?= esc($title ?? 'Panel Admin') ?></h1>

                <div class="d-flex align-items-center gap-2 ms-auto">
                    <button class="theme-toggle" id="themeToggle" type="button" aria-label="Ganti mode terang atau gelap" aria-pressed="false" title="Ganti tema">
                        <i class="bi bi-moon-stars-fill" id="themeIcon" aria-hidden="true"></i>
                    </button>

                    <div class="dropdown">
                        <button class="admin-user-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="admin-avatar" aria-hidden="true"><?= esc($initial) ?></span>
                            <span class="d-none d-md-flex flex-column text-start lh-sm">
                                <strong><?= esc($adminName) ?></strong>
                                <small><?= esc($adminEmail) ?></small>
                            </span>
                            <i class="bi bi-chevron-down small" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 p-2">
                            <li><a class="dropdown-item rounded-3 py-2" href="<?= site_url('admin/akun') ?>"><i class="bi bi-person me-2" aria-hidden="true"></i>Akun Saya</a></li>
                            <li><a class="dropdown-item rounded-3 py-2" href="<?= base_url('/') ?>" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-2" aria-hidden="true"></i>Lihat Situs</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="post" action="<?= site_url('admin/logout') ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item rounded-3 py-2 text-danger"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="admin-content" id="adminContent" tabindex="-1">
                <?= $this->include('admin/partials/flash') ?>
                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
    <script src="<?= base_url('assets/js/admin.js') ?>"></script>
</body>
</html>
