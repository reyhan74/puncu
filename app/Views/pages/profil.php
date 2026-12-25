<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<?php
$crumbs = [
    ['label' => 'Beranda', 'url' => base_url('/')],
    ['label' => 'Profil'],
];
$stats = [
    ['target' => (int) setting('stat_jarak_kelud', '7'), 'unit' => 'km', 'label' => 'Jarak ke Gunung Kelud'],
    ['target' => (int) setting('stat_rw', '13'), 'unit' => 'RW', 'label' => 'Rukun Warga'],
    ['target' => (int) setting('stat_rt', '43'), 'unit' => 'RT', 'label' => 'Rukun Tetangga'],
    ['target' => (int) setting('stat_mdpl', '1731'), 'unit' => 'mdpl', 'label' => 'Ketinggian Gunung Kelud'],
];
$batas = [
    ['arah' => 'Utara', 'wilayah' => setting('batas_utara', 'Desa Asmorobangun')],
    ['arah' => 'Selatan', 'wilayah' => setting('batas_selatan', 'Desa Kampungbaru')],
    ['arah' => 'Timur', 'wilayah' => setting('batas_timur', 'Kebonrejo')],
    ['arah' => 'Barat', 'wilayah' => setting('batas_barat', 'Perkebunan Mangli')],
];
?>
<section class="page-header bg-soft">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10">
                <?= $this->include('partials/breadcrumb') ?>
                <span class="chip chip-success mb-3 reveal active">
                    <i class="bi bi-building me-1" aria-hidden="true"></i>Profil Wilayah
                </span>
                <h1 class="page-title reveal active reveal-delay-1">Profil Kecamatan Puncu</h1>
                <p class="page-subtitle reveal active reveal-delay-2">
                    Kabupaten Kediri, Jawa Timur — kawasan sejuk di lereng Gunung Kelud (±7 km) dengan tradisi agraris yang kuat.
                </p>

                <ul class="nav nav-pills justify-content-center gap-2 mt-4 puncu-tabs reveal active reveal-delay-2" id="profilTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-sejarah-btn" data-bs-toggle="pill" data-bs-target="#tab-sejarah"
                                type="button" role="tab" aria-controls="tab-sejarah" aria-selected="true">
                            <i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Sejarah &amp; Wilayah
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-struktur-btn" data-bs-toggle="pill" data-bs-target="#tab-struktur"
                                type="button" role="tab" aria-controls="tab-struktur" aria-selected="false">
                            <i class="bi bi-diagram-3 me-1" aria-hidden="true"></i>Struktur
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-lembaga-btn" data-bs-toggle="pill" data-bs-target="#tab-lembaga"
                                type="button" role="tab" aria-controls="tab-lembaga" aria-selected="false">
                            <i class="bi bi-people me-1" aria-hidden="true"></i>Lembaga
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

            <div class="tab-pane fade show active" id="tab-sejarah" role="tabpanel" aria-labelledby="tab-sejarah-btn" tabindex="0">
                <div class="row g-3 text-center mb-4">
                    <?php foreach ($stats as $stat): ?>
                        <div class="col-6 col-lg-3">
                            <div class="stat-card h-100 justify-content-center text-center flex-column">
                                <h2 class="stat-value counter mb-1" data-target="<?= (int) $stat['target'] ?>"><?= number_format($stat['target'], 0, ',', '.') ?></h2>
                                <p class="stat-label mb-1"><?= esc($stat['label']) ?></p>
                                <span class="stat-unit"><?= esc($stat['unit']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="panel-card h-100">
                            <h2 class="panel-title">Sejarah &amp; Gambaran Wilayah</h2>
                            <p class="section-text"><?= esc(setting('profil_sejarah_1')) ?></p>
                            <p class="section-text mb-0"><?= esc(setting('profil_sejarah_2')) ?></p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="panel-card h-100">
                            <h2 class="panel-title"><i class="bi bi-compass-fill text-fresh me-2" aria-hidden="true"></i>Batas Wilayah</h2>
                            <ul class="border-list list-unstyled mb-0">
                                <?php foreach ($batas as $b): ?>
                                    <li>
                                        <span class="text-muted-2"><?= esc($b['arah']) ?></span>
                                        <strong><?= esc($b['wilayah']) ?></strong>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="tab-struktur" role="tabpanel" aria-labelledby="tab-struktur-btn" tabindex="0">
                <div class="section-head text-center mb-4">
                    <span class="eyebrow">Pemerintahan Desa</span>
                    <h2 class="section-title">Struktur Organisasi</h2>
                    <p class="section-sub">Perangkat desa beserta tugas dan fungsinya.</p>
                </div>
                <?php if (empty($perangkat)): ?>
                    <div class="empty-state"><i class="bi bi-people" aria-hidden="true"></i><p class="mb-0">Data perangkat belum tersedia.</p></div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($perangkat as $row): ?>
                            <div class="col-md-6 col-lg-4">
                                <article class="panel-card h-100">
                                    <span class="icon-badge" aria-hidden="true"><i class="bi bi-person-badge-fill"></i></span>
                                    <h3 class="card-title h6 mb-2"><?= esc($row['jabatan']) ?></h3>
                                    <p class="card-text mb-0"><?= esc($row['tugas']) ?></p>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="tab-pane fade" id="tab-lembaga" role="tabpanel" aria-labelledby="tab-lembaga-btn" tabindex="0">
                <div class="section-head text-center mb-4">
                    <span class="eyebrow">Kemasyarakatan</span>
                    <h2 class="section-title">Lembaga Desa</h2>
                    <p class="section-sub">Organisasi dan relawan yang bergerak bersama warga.</p>
                </div>
                <?php if (empty($lembaga)): ?>
                    <div class="empty-state"><i class="bi bi-people" aria-hidden="true"></i><p class="mb-0">Data lembaga belum tersedia.</p></div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($lembaga as $row): ?>
                            <div class="col-sm-6 col-lg-3">
                                <article class="panel-card h-100 text-center">
                                    <span class="icon-badge icon-badge-lg mx-auto" aria-hidden="true">
                                        <i class="<?= esc(portal_icon($row['icon']), 'attr') ?>"></i>
                                    </span>
                                    <h3 class="card-title h6 mb-2"><?= esc($row['nama']) ?></h3>
                                    <p class="card-text mb-0"><?= esc($row['deskripsi']) ?></p>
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
