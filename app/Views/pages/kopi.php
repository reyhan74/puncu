<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<?php
$crumbs = [
    ['label' => 'Beranda', 'url' => base_url('/')],
    ['label' => 'Kopi Lokal'],
];
?>
<section class="page-header bg-soft">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10">
                <?= $this->include('partials/breadcrumb') ?>
                <span class="chip chip-coffee mb-3 reveal active">
                    <i class="bi bi-cup-hot-fill me-1" aria-hidden="true"></i>Kopi Lokal Kecamatan Puncu
                </span>
                <h1 class="page-title reveal active reveal-delay-1">Kopi Asli Lereng Gunung Kelud</h1>
                <p class="page-subtitle reveal active reveal-delay-2">
                    Dipetik dari kebun warga di kaki Gunung Kelud dan diolah secara telaten untuk menghasilkan aroma khas pegunungan.
                </p>

                <ul class="nav nav-pills justify-content-center gap-2 mt-4 puncu-tabs reveal active reveal-delay-2" id="kopiTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-varian-btn" data-bs-toggle="pill" data-bs-target="#tab-varian"
                                type="button" role="tab" aria-controls="tab-varian" aria-selected="true">
                            <i class="bi bi-cup-hot me-1" aria-hidden="true"></i>Varian Kopi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-olahan-btn" data-bs-toggle="pill" data-bs-target="#tab-olahan"
                                type="button" role="tab" aria-controls="tab-olahan" aria-selected="false">
                            <i class="bi bi-flower1 me-1" aria-hidden="true"></i>Tentang Olahan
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

            <div class="tab-pane fade show active" id="tab-varian" role="tabpanel" aria-labelledby="tab-varian-btn" tabindex="0">
                <?php if (empty($kopiList)): ?>
                    <div class="empty-state"><i class="bi bi-cup-hot" aria-hidden="true"></i><p class="mb-0">Belum ada varian kopi yang ditampilkan.</p></div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($kopiList as $kopi): ?>
                            <div class="col-md-6 col-lg-4">
                                <article class="card-modern h-100">
                                    <div class="card-media">
                                        <img src="<?= esc(portal_media($kopi['image'] ?? null, 'assets/img/kopi-seduh.jpg'), 'attr') ?>"
                                             width="1200" height="800" alt="<?= esc($kopi['nama'], 'attr') ?>" loading="lazy" decoding="async">
                                    </div>
                                    <div class="card-body-p">
                                        <?php if (! empty($kopi['olahan'])): ?>
                                            <span class="chip chip-coffee mb-2"><?= esc($kopi['olahan']) ?></span>
                                        <?php endif; ?>
                                        <h2 class="card-title h5"><?= esc($kopi['nama']) ?></h2>
                                        <p class="card-text mb-0"><?= esc($kopi['deskripsi']) ?></p>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="tab-pane fade" id="tab-olahan" role="tabpanel" aria-labelledby="tab-olahan-btn" tabindex="0">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="panel-card p-4 p-md-5">
                            <span class="eyebrow">Dari Kebun ke Cangkir</span>
                            <h2 class="panel-title">Dari Kebun Warga ke Cangkir Kopi</h2>
                            <p class="section-text">
                                Tanah vulkanik lereng Gunung Kelud di Kecamatan Puncu memberikan karakter rasa khas pada biji kopi lokal.
                                Proses panen hingga penyangraian dilakukan langsung oleh petani dan pelaku UMKM setempat.
                            </p>

                            <div class="row g-3 mt-1 mb-4">
                                <div class="col-md-4">
                                    <div class="step-card h-100">
                                        <span class="step-num">01</span>
                                        <h3 class="h6 fw-bold text-green mt-2 mb-1">Panen Biji Merah</h3>
                                        <p class="card-text mb-0">Petani memetik buah kopi yang sudah matang di kebun lereng Kelud.</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="step-card h-100">
                                        <span class="step-num">02</span>
                                        <h3 class="h6 fw-bold text-green mt-2 mb-1">Pascapanen &amp; Sangrai</h3>
                                        <p class="card-text mb-0">Biji diolah dan disangrai untuk memunculkan aroma khas pegunungan.</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="step-card h-100">
                                        <span class="step-num">03</span>
                                        <h3 class="h6 fw-bold text-green mt-2 mb-1">Siap Dinikmati</h3>
                                        <p class="card-text mb-0">Dikemas sebagai bubuk atau biji sangrai oleh UMKM warga setempat.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="info-strip mt-0">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="icon-badge" aria-hidden="true"><i class="bi bi-compass-fill"></i></span>
                                    <div>
                                        <h3 class="h6 fw-bold text-green mb-1">Habis Ngopi, Mau Naik Kelud?</h3>
                                        <p class="card-text mb-0">Cek rute Jalur Laharpang, checklist pendaki, dan galeri pemandangan.</p>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="<?= base_url('/wisata') ?>" class="btn btn-puncu btn-sm">
                                        <i class="bi bi-compass me-1" aria-hidden="true"></i>Jalur Laharpang
                                    </a>
                                    <a href="<?= base_url('/umkm') ?>" class="btn btn-soft btn-sm">
                                        <i class="bi bi-shop me-1" aria-hidden="true"></i>UMKM Lain
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection(); ?>
