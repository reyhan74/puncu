<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<?php
$stats = [
    ['target' => (int) setting('stat_jarak_kelud', '7'), 'label' => 'km ke Gunung Kelud', 'icon' => 'bi-signpost-2'],
    ['target' => (int) setting('stat_rw', '13'), 'label' => 'RW', 'icon' => 'bi-diagram-3'],
    ['target' => (int) setting('stat_rt', '43'), 'label' => 'RT', 'icon' => 'bi-grid-3x3-gap'],
    ['target' => (int) setting('stat_mdpl', '1731'), 'label' => 'mdpl ketinggian Kelud', 'icon' => 'bi-triangle'],
];
$wa = setting('whatsapp');
$kopi = $kopiFeatures[0] ?? null;
$umkm = $umkmFeatures[0] ?? null;
?>

<section class="hero" aria-labelledby="hero-title">
    <div class="hero-bg" style="background-image: linear-gradient(135deg, rgba(11, 44, 29, 0.94), rgba(27, 67, 50, 0.66)), url('<?= base_url('assets/img/hero-kelud.jpg') ?>');"></div>
    <div class="container position-relative">
        <div class="row">
            <div class="col-xl-9 col-lg-10">
                <span class="hero-badge reveal active">
                    <i class="bi bi-geo-alt-fill" aria-hidden="true"></i><?= esc(setting('hero_badge', 'Kabupaten Kediri, Jawa Timur')) ?>
                </span>
                <h1 id="hero-title" class="hero-title reveal active reveal-delay-1">
                    Portal Informasi<br><span class="text-gradient">Kecamatan Puncu</span>
                </h1>
                <p class="hero-lead reveal active reveal-delay-2">
                    Asrinya lereng Gunung Kelud, gerbang pendakian via Jalur Laharpang, serta rumah bagi kopi dan hasil bumi lokal masyarakat Puncu.
                </p>
                <div class="d-flex flex-wrap gap-3 reveal active reveal-delay-2">
                    <a class="btn btn-puncu btn-lg" href="<?= base_url('/wisata') ?>">
                        <i class="bi bi-compass me-2" aria-hidden="true"></i>Jelajahi Jalur Laharpang
                    </a>
                    <a class="btn btn-puncu-outline btn-lg" href="<?= base_url('/berita') ?>">
                        <i class="bi bi-newspaper me-2" aria-hidden="true"></i>Kabar Terbaru
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container hero-stats-wrap">
    <div class="row g-3">
        <?php foreach ($stats as $i => $stat): ?>
            <div class="col-6 col-lg-3 reveal active reveal-delay-<?= $i % 2 + 1 ?>">
                <div class="stat-card h-100">
                    <span class="stat-icon" aria-hidden="true"><i class="bi <?= esc($stat['icon'], 'attr') ?>"></i></span>
                    <div>
                        <h2 class="stat-value counter mb-0" data-target="<?= (int) $stat['target'] ?>"><?= number_format($stat['target'], 0, ',', '.') ?></h2>
                        <p class="stat-label mb-0"><?= esc($stat['label']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6 reveal">
                <div class="media-frame">
                    <img src="<?= base_url('assets/img/puncu-view.jpg') ?>" width="1200" height="800"
                         alt="Pemandangan hijau perbukitan Kecamatan Puncu di lereng Gunung Kelud" loading="lazy" decoding="async">
                    <div class="media-badge">
                        <i class="bi bi-tree-fill" aria-hidden="true"></i>
                        <div>
                            <strong>Lereng Gunung Kelud</strong>
                            <span>Sejuk, asri, dan agraris</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 reveal reveal-delay-1">
                <span class="eyebrow">Selamat Datang</span>
                <h2 class="section-title">Mengenal Kecamatan Puncu</h2>
                <p class="section-text"><?= esc(setting('site_description')) ?></p>
                <ul class="feature-list list-unstyled mb-4">
                    <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Informasi profil wilayah, struktur, dan lembaga desa</span></li>
                    <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Panduan rute, checklist, dan galeri Jalur Laharpang</span></li>
                    <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Katalog kopi lokal, UMKM, fasilitas, dan kabar terbaru</span></li>
                </ul>
                <a href="<?= base_url('/profil') ?>" class="btn btn-puncu">
                    Lihat Profil Wilayah <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft" aria-labelledby="potensi-title">
    <div class="container">
        <div class="section-head text-center reveal">
            <span class="eyebrow">Potensi Wilayah</span>
            <h2 class="section-title" id="potensi-title">Daya Tarik Utama</h2>
            <p class="section-sub">Tiga potensi yang menjadi identitas Kecamatan Puncu di lereng Gunung Kelud.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4 reveal">
                <article class="card-modern h-100">
                    <div class="card-media">
                        <img src="<?= base_url('assets/img/gallery-trail.jpg') ?>" width="1200" height="800"
                             alt="Jalur pendakian Laharpang yang teduh" loading="lazy" decoding="async">
                    </div>
                    <div class="card-body-p">
                        <span class="chip chip-success"><i class="bi bi-compass me-1" aria-hidden="true"></i>Wisata Alam</span>
                        <h3 class="card-title">Jalur Pendakian Laharpang</h3>
                        <p class="card-text">
                            <?= esc($wisataStart['deskripsi'] ?? 'Rute pendakian Gunung Kelud lengkap dengan estimasi pos, checklist perlengkapan, dan legenda Lembu Suro.') ?>
                        </p>
                        <a href="<?= base_url('/wisata') ?>" class="card-link">Jelajahi rute <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                    </div>
                </article>
            </div>

            <div class="col-md-6 col-lg-4 reveal reveal-delay-1">
                <article class="card-modern h-100">
                    <div class="card-media">
                        <img src="<?= esc(portal_media($kopi['image'] ?? null, 'assets/img/kopi-seduh.jpg'), 'attr') ?>" width="1200" height="800"
                             alt="<?= esc($kopi['nama'] ?? 'Kopi lokal Puncu', 'attr') ?>" loading="lazy" decoding="async">
                    </div>
                    <div class="card-body-p">
                        <span class="chip chip-coffee"><i class="bi bi-cup-hot me-1" aria-hidden="true"></i>Kopi Lokal</span>
                        <h3 class="card-title"><?= esc($kopi['nama'] ?? 'Kopi Lereng Kelud') ?></h3>
                        <p class="card-text">
                            <?= esc($kopi['deskripsi'] ?? 'Kopi pilihan yang ditanam dan diolah langsung oleh petani lokal di kaki Gunung Kelud.') ?>
                        </p>
                        <a href="<?= base_url('/kopi') ?>" class="card-link card-link-coffee">Lihat varian <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                    </div>
                </article>
            </div>

            <div class="col-md-6 col-lg-4 reveal reveal-delay-2">
                <article class="card-modern h-100">
                    <div class="card-media">
                        <img src="<?= esc(portal_media($umkm['image'] ?? null, 'assets/img/umkm-kreatif.jpg'), 'attr') ?>" width="1200" height="800"
                             alt="<?= esc($umkm['nama'] ?? 'UMKM Kecamatan Puncu', 'attr') ?>" loading="lazy" decoding="async">
                    </div>
                    <div class="card-body-p">
                        <span class="chip chip-info"><i class="bi bi-shop me-1" aria-hidden="true"></i>Layanan &amp; UMKM</span>
                        <h3 class="card-title"><?= esc($umkm['nama'] ?? 'Fasilitas & Usaha Warga') ?></h3>
                        <p class="card-text">
                            <?= esc($umkm['deskripsi'] ?? 'Informasi fasilitas umum serta UMKM kreatif seperti anggrek dan kerajinan rajut milik warga.') ?>
                        </p>
                        <a href="<?= base_url('/umkm') ?>" class="card-link card-link-info">Selengkapnya <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="berita-title">
    <div class="container">
        <div class="section-head d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 reveal">
            <div>
                <span class="eyebrow">Kabar Wilayah</span>
                <h2 class="section-title mb-0" id="berita-title">Berita Terbaru</h2>
            </div>
            <a href="<?= base_url('/berita') ?>" class="btn btn-soft">Semua berita <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
        </div>

        <?php if (empty($latestPosts)): ?>
            <div class="empty-state">
                <i class="bi bi-newspaper" aria-hidden="true"></i>
                <p class="mb-0">Belum ada berita yang diterbitkan.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($latestPosts as $i => $post): ?>
                    <div class="col-md-6 col-lg-4 reveal reveal-delay-<?= $i + 1 ?>">
                        <article class="card-modern h-100">
                            <a class="card-media d-block" href="<?= base_url('/berita/' . $post['slug']) ?>" tabindex="-1" aria-hidden="true">
                                <img src="<?= esc(portal_media($post['image'] ?? null, 'assets/img/berita-sedekah.jpg'), 'attr') ?>" width="1200" height="800"
                                     alt="<?= esc($post['title'], 'attr') ?>" loading="lazy" decoding="async">
                            </a>
                            <div class="card-body-p">
                                <div class="card-meta">
                                    <span class="chip chip-<?= esc($post['category_color'] ?: 'success', 'attr') ?>"><?= esc($post['category_name'] ?: 'Umum') ?></span>
                                    <time datetime="<?= esc((string) ($post['published_at'] ?? ''), 'attr') ?>"><?= esc(tanggal_id($post['published_at'])) ?></time>
                                </div>
                                <h3 class="card-title h5">
                                    <a href="<?= base_url('/berita/' . $post['slug']) ?>" class="card-title-link"><?= esc($post['title']) ?></a>
                                </h3>
                                <p class="card-text"><?= esc(excerpt_text($post['excerpt'] ?: $post['content'], 130)) ?></p>
                                <a href="<?= base_url('/berita/' . $post['slug']) ?>" class="card-link">Baca selengkapnya <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="cta-panel reveal">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="eyebrow eyebrow-light">Layanan Informasi</span>
                    <h2 class="cta-title">Ada pertanyaan seputar Kecamatan Puncu?</h2>
                    <p class="cta-text mb-0">
                        Sampaikan pertanyaan Anda mengenai Jalur Laharpang, kopi lokal, UMKM, atau layanan wilayah.
                        Tim kami siap membantu melalui formulir kontak atau WhatsApp.
                    </p>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex flex-column flex-sm-row flex-lg-column gap-2 justify-content-lg-end">
                        <a href="<?= base_url('/kontak') ?>" class="btn btn-light rounded-pill px-4 fw-semibold">
                            <i class="bi bi-envelope me-2" aria-hidden="true"></i>Kirim Pesan
                        </a>
                        <?php if (portal_wa_number($wa) !== ''): ?>
                            <a href="<?= esc(portal_wa_link($wa, 'Halo, saya ingin bertanya seputar Kecamatan Puncu.')) ?>" target="_blank" rel="noopener"
                               class="btn btn-outline-light rounded-pill px-4 fw-semibold">
                                <i class="bi bi-whatsapp me-2" aria-hidden="true"></i>WhatsApp
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
