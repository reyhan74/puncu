<?php
$active  = $active ?? '';
$potensi = in_array($active, ['wisata', 'kopi', 'umkm'], true);
$site    = setting('site_name', 'Kecamatan Puncu');
$wa      = setting('whatsapp');
?>
<header>
    <nav class="navbar navbar-expand-lg navbar-portal fixed-top py-2" id="mainNav" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
                <span class="brand-mark" aria-hidden="true"><i class="bi bi-tree-fill"></i></span>
                <span class="brand-text"><?= esc($site) ?></span>
            </a>

            <div class="d-flex align-items-center gap-2 order-lg-3">
                <button class="theme-toggle" id="themeToggle" type="button" aria-label="Ganti mode terang atau gelap" aria-pressed="false" title="Ganti tema">
                    <i class="bi bi-moon-stars-fill" id="themeIcon" aria-hidden="true"></i>
                </button>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu navigasi">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse order-lg-2" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link<?= $active === 'home' ? ' active' : '' ?>" href="<?= base_url('/') ?>"<?= $active === 'home' ? ' aria-current="page"' : '' ?>>Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?= $active === 'profil' ? ' active' : '' ?>" href="<?= base_url('/profil') ?>"<?= $active === 'profil' ? ' aria-current="page"' : '' ?>>Profil</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle<?= $potensi ? ' active' : '' ?>" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">Potensi</a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 p-2">
                            <li>
                                <a class="dropdown-item rounded-3 py-2<?= $active === 'wisata' ? ' active' : '' ?>" href="<?= base_url('/wisata') ?>">
                                    <i class="bi bi-compass me-2 text-fresh" aria-hidden="true"></i>Jalur Laharpang
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-3 py-2<?= $active === 'kopi' ? ' active' : '' ?>" href="<?= base_url('/kopi') ?>">
                                    <i class="bi bi-cup-hot me-2 text-coffee" aria-hidden="true"></i>Kopi Lokal
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item rounded-3 py-2<?= $active === 'umkm' ? ' active' : '' ?>" href="<?= base_url('/umkm') ?>">
                                    <i class="bi bi-shop me-2 text-fresh" aria-hidden="true"></i>Layanan &amp; UMKM
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?= $active === 'berita' ? ' active' : '' ?>" href="<?= base_url('/berita') ?>"<?= $active === 'berita' ? ' aria-current="page"' : '' ?>>Berita</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link nav-cta<?= $active === 'kontak' ? ' active' : '' ?>" href="<?= base_url('/kontak') ?>"<?= $active === 'kontak' ? ' aria-current="page"' : '' ?>>
                            <i class="bi bi-envelope me-1" aria-hidden="true"></i>Kontak
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
