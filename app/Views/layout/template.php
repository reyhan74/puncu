<?php
$metaDescription = $metaDescription ?? setting('site_description');
$ogImage         = $ogImage ?? portal_media('assets/img/hero-kelud.jpg');
$ogType          = $ogType ?? 'website';
$canonical       = $canonical ?? current_url();
$waNumber        = setting('whatsapp');
?>
<!doctype html>
<html lang="id" data-theme="light" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? setting('site_tagline')) ?></title>
    <meta name="description" content="<?= esc($metaDescription) ?>">
    <meta name="theme-color" content="#1B4332">
    <link rel="canonical" href="<?= esc($canonical) ?>">

    <meta property="og:type" content="<?= esc($ogType) ?>">
    <meta property="og:site_name" content="<?= esc(setting('site_name')) ?>">
    <meta property="og:title" content="<?= esc($title ?? setting('site_tagline')) ?>">
    <meta property="og:description" content="<?= esc($metaDescription) ?>">
    <meta property="og:url" content="<?= esc($canonical) ?>">
    <meta property="og:image" content="<?= esc($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="<?= base_url('favicon.ico') ?>">

    <script>
        (function () {
            var root = document.documentElement;
            root.classList.add('js');
            var theme = 'light';
            try {
                theme = localStorage.getItem('puncu-theme') || 'light';
            } catch (e) {}
            root.setAttribute('data-theme', theme === 'dark' ? 'dark' : 'light');
            root.setAttribute('data-bs-theme', theme === 'dark' ? 'dark' : 'light');
        })();
    </script>

    <link rel="preload" href="<?= base_url('assets/vendor/fonts/plus-jakarta-sans-400.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <noscript><style>.reveal{opacity:1 !important;transform:none !important}</style></noscript>
</head>
<body id="top">
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    <?= $this->include('partials/navbar') ?>

    <?= $this->include('partials/flash') ?>

    <main id="main-content">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('partials/footer') ?>

    <?= $this->include('partials/lightbox') ?>

    <?php if (portal_wa_number($waNumber) !== ''): ?>
        <a class="wa-float" href="<?= esc(portal_wa_link($waNumber, 'Halo, saya ingin bertanya seputar Kecamatan Puncu.')) ?>"
           target="_blank" rel="noopener" aria-label="Chat via WhatsApp" title="Chat via WhatsApp">
            <i class="bi bi-whatsapp" aria-hidden="true"></i>
        </a>
    <?php endif; ?>

    <button class="back-to-top" id="backToTop" type="button" aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
