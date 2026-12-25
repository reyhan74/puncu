<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<?php
$crumbs = [
    ['label' => 'Beranda', 'url' => base_url('/')],
    ['label' => 'Layanan & UMKM'],
];
?>
<section class="page-header bg-soft">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10">
                <?= $this->include('partials/breadcrumb') ?>
                <span class="chip chip-success mb-3 reveal active">
                    <i class="bi bi-shop me-1" aria-hidden="true"></i>Layanan &amp; Ekonomi
                </span>
                <h1 class="page-title reveal active reveal-delay-1">Layanan &amp; UMKM Puncu</h1>
                <p class="page-subtitle reveal active reveal-delay-2">
                    Fasilitas layanan masyarakat serta unit usaha kreatif milik warga di Kecamatan Puncu.
                </p>

                <ul class="nav nav-pills justify-content-center gap-2 mt-4 puncu-tabs reveal active reveal-delay-2" id="umkmTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-fasilitas-btn" data-bs-toggle="pill" data-bs-target="#tab-fasilitas"
                                type="button" role="tab" aria-controls="tab-fasilitas" aria-selected="true">
                            <i class="bi bi-building-check me-1" aria-hidden="true"></i>Fasilitas
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-umkm-btn" data-bs-toggle="pill" data-bs-target="#tab-umkm-lain"
                                type="button" role="tab" aria-controls="tab-umkm-lain" aria-selected="false">
                            <i class="bi bi-bag-heart me-1" aria-hidden="true"></i>UMKM Lain
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section pt-4">
    <div class="container">
        <div class="tab-content">

            <div class="tab-pane fade show active" id="tab-fasilitas" role="tabpanel" aria-labelledby="tab-fasilitas-btn" tabindex="0">
                <?php if (empty($fasilitasList)): ?>
                    <div class="empty-state"><i class="bi bi-building" aria-hidden="true"></i><p class="mb-0">Data fasilitas belum tersedia.</p></div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($fasilitasList as $row): ?>
                            <div class="col-md-6 col-lg-4">
                                <article class="panel-card h-100">
                                    <span class="icon-badge icon-badge-lg" aria-hidden="true">
                                        <i class="<?= esc(portal_icon($row['icon']), 'attr') ?>"></i>
                                    </span>
                                    <h2 class="card-title h5"><?= esc($row['nama']) ?></h2>
                                    <p class="card-text mb-0"><?= esc($row['deskripsi']) ?></p>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="tab-pane fade" id="tab-umkm-lain" role="tabpanel" aria-labelledby="tab-umkm-btn" tabindex="0">
                <?php if (empty($umkmList)): ?>
                    <div class="empty-state"><i class="bi bi-shop" aria-hidden="true"></i><p class="mb-0">Belum ada data UMKM.</p></div>
                <?php else: ?>
                    <div class="toolbar">
                        <div class="search-field">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <label class="visually-hidden" for="umkmSearch">Cari UMKM</label>
                            <input type="search" id="umkmSearch" class="form-control" placeholder="Cari nama, kategori, atau produk UMKM…" autocomplete="off">
                        </div>
                        <?php if (! empty($umkmCategories)): ?>
                            <div class="filter-row" role="group" aria-label="Filter kategori UMKM">
                                <button type="button" class="filter-chip active" data-filter="all" aria-pressed="true">Semua</button>
                                <?php foreach ($umkmCategories as $cat): ?>
                                    <button type="button" class="filter-chip" data-filter="<?= esc(strtolower($cat), 'attr') ?>" aria-pressed="false"><?= esc($cat) ?></button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <p class="empty-state d-none" id="umkmEmpty">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <span class="mb-0">Tidak ada UMKM yang cocok dengan pencarian atau filter.</span>
                    </p>

                    <div class="row g-4" id="umkmGrid">
                        <?php foreach ($umkmList as $row): ?>
                            <?php
                            $category = strtolower(trim((string) ($row['kategori'] ?? '')));
                            $search   = strtolower($row['nama'] . ' ' . ($row['kategori'] ?? '') . ' ' . $row['deskripsi']);
                            ?>
                            <div class="col-md-6 col-lg-4 umkm-item"
                                 data-umkm-category="<?= esc($category, 'attr') ?>"
                                 data-umkm-search="<?= esc($search, 'attr') ?>">
                                <article class="card-modern h-100">
                                    <div class="card-media">
                                        <img src="<?= esc(portal_media($row['image'] ?? null, 'assets/img/umkm-kreatif.jpg'), 'attr') ?>"
                                             width="1200" height="800" alt="<?= esc($row['nama'], 'attr') ?>" loading="lazy" decoding="async">
                                    </div>
                                    <div class="card-body-p">
                                        <?php if (! empty($row['kategori'])): ?>
                                            <span class="chip chip-success mb-2"><?= esc($row['kategori']) ?></span>
                                        <?php endif; ?>
                                        <h2 class="card-title h5"><?= esc($row['nama']) ?></h2>
                                        <p class="card-text"><?= esc($row['deskripsi']) ?></p>
                                        <?php if (! empty($row['alamat'])): ?>
                                            <p class="card-text small mb-2"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= esc($row['alamat']) ?></p>
                                        <?php endif; ?>
                                        <?php if (! empty($row['kontak']) && portal_wa_number($row['kontak']) !== ''): ?>
                                            <a class="card-link" href="<?= esc(portal_wa_link($row['kontak'], 'Halo, saya ingin bertanya tentang ' . $row['nama'] . '.')) ?>" target="_blank" rel="noopener">
                                                <i class="bi bi-whatsapp me-1" aria-hidden="true"></i>Hubungi via WhatsApp
                                            </a>
                                        <?php elseif (! empty($row['kontak'])): ?>
                                            <p class="card-text small mb-0"><i class="bi bi-telephone me-1" aria-hidden="true"></i><?= esc($row['kontak']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection(); ?>
