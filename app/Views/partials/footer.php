<?php
$site  = setting('site_name', 'Kecamatan Puncu');
$wa    = setting('whatsapp');
$email = setting('email');
$phone = setting('phone');
$hours = setting('hours');
$addr  = setting('address');
?>
<footer class="footer-portal">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4">
                <a class="footer-brand d-inline-flex align-items-center gap-2 mb-3" href="<?= base_url('/') ?>">
                    <span class="brand-mark" aria-hidden="true"><i class="bi bi-tree-fill"></i></span>
                    <span><?= esc($site) ?></span>
                </a>
                <p class="footer-text mb-3">
                    Portal informasi resmi wilayah Kecamatan Puncu, Kabupaten Kediri, Jawa Timur — lereng Gunung Kelud
                    dengan pesona Jalur Laharpang, kopi lokal, dan UMKM warga.
                </p>
                <?php if (portal_wa_number($wa) !== ''): ?>
                    <a class="btn btn-outline-light btn-sm rounded-pill px-3" href="<?= esc(portal_wa_link($wa)) ?>" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp me-1" aria-hidden="true"></i>Chat WhatsApp
                    </a>
                <?php endif; ?>
            </div>

            <div class="col-6 col-lg-2">
                <h2 class="footer-heading">Jelajahi</h2>
                <ul class="footer-list list-unstyled mb-0">
                    <li><a href="<?= base_url('/') ?>">Beranda</a></li>
                    <li><a href="<?= base_url('/profil') ?>">Profil</a></li>
                    <li><a href="<?= base_url('/berita') ?>">Berita</a></li>
                    <li><a href="<?= base_url('/kontak') ?>">Kontak</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h2 class="footer-heading">Potensi &amp; Layanan</h2>
                <ul class="footer-list list-unstyled mb-0">
                    <li><a href="<?= base_url('/wisata') ?>">Wisata Jalur Laharpang</a></li>
                    <li><a href="<?= base_url('/kopi') ?>">Kopi Lokal</a></li>
                    <li><a href="<?= base_url('/umkm') ?>">Layanan &amp; UMKM</a></li>
                    <li><a href="<?= base_url('/kontak') ?>#faq">Pertanyaan Umum</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h2 class="footer-heading">Kontak</h2>
                <ul class="footer-contact list-unstyled mb-0">
                    <?php if ($addr !== ''): ?>
                        <li><i class="bi bi-geo-alt" aria-hidden="true"></i><span><?= esc($addr) ?></span></li>
                    <?php endif; ?>
                    <?php if ($hours !== ''): ?>
                        <li><i class="bi bi-clock" aria-hidden="true"></i><span><?= esc($hours) ?></span></li>
                    <?php endif; ?>
                    <?php if ($phone !== ''): ?>
                        <li><i class="bi bi-telephone" aria-hidden="true"></i><span><?= esc($phone) ?></span></li>
                    <?php endif; ?>
                    <?php if ($email !== ''): ?>
                        <li><i class="bi bi-envelope" aria-hidden="true"></i><a href="mailto:<?= esc($email, 'attr') ?>"><?= esc($email) ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <hr class="footer-divider">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 footer-bottom">
            <span>&copy; <?= date('Y') ?> Portal Informasi <?= esc($site) ?>. Seluruh hak cipta dilindungi.</span>
            <a href="<?= site_url('admin/login') ?>" class="footer-admin"><i class="bi bi-shield-lock me-1" aria-hidden="true"></i>Panel Admin</a>
        </div>
    </div>
</footer>
