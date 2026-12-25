<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<?php
$crumbs = [
    ['label' => 'Beranda', 'url' => base_url('/')],
    ['label' => 'Wisata'],
];
$wa = setting('whatsapp');
?>
<section class="page-header bg-soft">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10">
                <?= $this->include('partials/breadcrumb') ?>
                <span class="chip chip-success mb-3 reveal active">
                    <i class="bi bi-compass-fill me-1" aria-hidden="true"></i>Wisata Alam Kecamatan Puncu
                </span>
                <h1 class="page-title reveal active reveal-delay-1">Pendakian Gunung Kelud via Laharpang</h1>
                <p class="page-subtitle reveal active reveal-delay-2">
                    Rute pendakian ikonik di wilayah Kecamatan Puncu dengan udara sejuk lereng Gunung Kelud.
                </p>

                <ul class="nav nav-pills justify-content-center gap-2 mt-4 puncu-tabs reveal active reveal-delay-2" id="wisataTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-rute-btn" data-bs-toggle="pill" data-bs-target="#tab-rute"
                                type="button" role="tab" aria-controls="tab-rute" aria-selected="true">
                            <i class="bi bi-signpost-split me-1" aria-hidden="true"></i>Rute &amp; Pos
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-checklist-btn" data-bs-toggle="pill" data-bs-target="#tab-checklist"
                                type="button" role="tab" aria-controls="tab-checklist" aria-selected="false">
                            <i class="bi bi-check2-square me-1" aria-hidden="true"></i>Checklist
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-legenda-btn" data-bs-toggle="pill" data-bs-target="#tab-legenda"
                                type="button" role="tab" aria-controls="tab-legenda" aria-selected="false">
                            <i class="bi bi-book-half me-1" aria-hidden="true"></i>Lembu Suro
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-galeri-btn" data-bs-toggle="pill" data-bs-target="#tab-galeri"
                                type="button" role="tab" aria-controls="tab-galeri" aria-selected="false">
                            <i class="bi bi-images me-1" aria-hidden="true"></i>Galeri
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

            <div class="tab-pane fade show active" id="tab-rute" role="tabpanel" aria-labelledby="tab-rute-btn" tabindex="0">
                <div class="row justify-content-center">
                    <div class="col-lg-9 col-xl-8">
                        <?php if (empty($posList)): ?>
                            <div class="empty-state"><i class="bi bi-signpost" aria-hidden="true"></i><p class="mb-0">Data rute belum tersedia.</p></div>
                        <?php else: ?>
                            <div class="timeline-list">
                                <?php foreach ($posList as $pos): ?>
                                    <?php
                                    $isFinish  = $pos['tipe'] === 'finish';
                                    $isStart   = $pos['tipe'] === 'start';
                                    $chipClass = $isFinish ? 'chip-coffee' : ($isStart ? 'chip-success' : 'chip-neutral');
                                    $chipLabel = $isFinish ? 'Finish' : ($isStart ? 'Start' : ($pos['estimasi'] ?: 'Pos'));
                                    ?>
                                    <div class="timeline-item<?= $isFinish ? ' is-finish' : '' ?>">
                                        <div class="panel-card timeline-card">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                                <h2 class="h6 fw-bold text-green mb-0"><?= esc($pos['nama']) ?></h2>
                                                <span class="chip <?= $chipClass ?>"><?= esc($chipLabel) ?></span>
                                            </div>
                                            <p class="card-text mb-0"><?= esc($pos['deskripsi']) ?></p>
                                            <?php if (! $isStart && ! $isFinish && $pos['estimasi']): ?>
                                                <p class="small text-muted-2 mb-0 mt-2"><i class="bi bi-clock me-1" aria-hidden="true"></i>Estimasi dari basecamp: <?= esc($pos['estimasi']) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="tab-checklist" role="tabpanel" aria-labelledby="tab-checklist-btn" tabindex="0">
                <div class="row justify-content-center">
                    <div class="col-lg-9 col-xl-8">
                        <div class="panel-card checklist-card">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                                <div>
                                    <h2 class="panel-title mb-1">Checklist Perlengkapan Pendaki</h2>
                                    <p class="card-text mb-0">Centang barang yang sudah siap dibawa. Progres tersimpan di perangkat Anda.</p>
                                </div>
                                <span class="chip chip-success" id="checklistCount">0 / <?= count($checklistItems) ?> Siap</span>
                            </div>

                            <div class="progress checklist-progress mb-4" id="checklistProgress" role="progressbar"
                                 aria-label="Progres checklist perlengkapan" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                                <div class="progress-bar" id="checklistBar" style="width: 0%;"></div>
                            </div>

                            <?php if (empty($checklistItems)): ?>
                                <div class="empty-state"><i class="bi bi-check2-square" aria-hidden="true"></i><p class="mb-0">Checklist belum tersedia.</p></div>
                            <?php else: ?>
                                <div class="row g-3">
                                    <?php foreach ($checklistItems as $item): ?>
                                        <div class="col-sm-6">
                                            <div class="check-row">
                                                <input class="form-check-input check-item" type="checkbox"
                                                       id="check-<?= (int) $item['id'] ?>" data-key="puncu-check-<?= (int) $item['id'] ?>">
                                                <label for="check-<?= (int) $item['id'] ?>"><?= esc($item['label']) ?></label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="d-flex flex-wrap gap-2 mt-4">
                                    <button type="button" class="btn btn-soft btn-sm" id="checklistReset">
                                        <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>Reset checklist
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="tab-legenda" role="tabpanel" aria-labelledby="tab-legenda-btn" tabindex="0">
                <div class="row justify-content-center">
                    <div class="col-lg-9 col-xl-8">
                        <div class="panel-card p-4 p-md-5">
                            <span class="eyebrow">Cerita Rakyat</span>
                            <h2 class="panel-title">Legenda Lembu Suro Gunung Kelud</h2>
                            <p class="section-text">
                                Dalam cerita rakyat Jawa, <strong>Dewi Kilisuci</strong> dilamar oleh <strong>Mahesa Suro</strong> dan
                                <strong>Lembu Suro</strong>. Untuk menolak secara halus, ia memberi sayembara membuat dua sumur di puncak
                                Gunung Kelud dalam satu malam.
                            </p>
                            <p class="section-text mb-4">
                                Saat keduanya berhasil, Dewi Kilisuci meminta mereka masuk ke dalam sumur lalu memerintahkan prajurit
                                menimbunnya dengan batu dan tanah.
                            </p>
                            <blockquote class="legend-quote mb-0">
                                <p class="fst-italic fw-semibold mb-2">
                                    &ldquo;Yoh wong Kediri besuk bakal pethuk piwalesku sing makaping-kaping, yaiku Kediri bakal dadi kali,
                                    Blitar dadi latar, Tulungagung dadi kedung.&rdquo;
                                </p>
                                <footer class="small text-muted-2">— Sumpah Lembu Suro</footer>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="tab-galeri" role="tabpanel" aria-labelledby="tab-galeri-btn" tabindex="0">
                <?php if (empty($galleryItems)): ?>
                    <div class="empty-state"><i class="bi bi-images" aria-hidden="true"></i><p class="mb-0">Belum ada foto galeri.</p></div>
                <?php else: ?>
                    <div class="filter-row justify-content-center mb-4" role="group" aria-label="Filter kategori galeri">
                        <button type="button" class="filter-chip active" data-filter="all" aria-pressed="true">Semua</button>
                        <?php foreach ($galleryCategories as $cat): ?>
                            <button type="button" class="filter-chip" data-filter="<?= esc(strtolower($cat), 'attr') ?>" aria-pressed="false"><?= esc($cat) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <div class="gallery-grid" id="galleryGrid">
                        <?php foreach ($galleryItems as $item): ?>
                            <?php $imgUrl = portal_media($item['image'] ?? null); ?>
                            <button type="button" class="gallery-card"
                                    data-gallery-category="<?= esc(strtolower((string) $item['kategori']), 'attr') ?>"
                                    data-lightbox="<?= esc($imgUrl, 'attr') ?>"
                                    data-caption="<?= esc($item['judul'] . ($item['caption'] ? ' — ' . $item['caption'] : ''), 'attr') ?>"
                                    aria-label="Perbesar gambar: <?= esc($item['judul'], 'attr') ?>">
                                <img src="<?= esc($imgUrl, 'attr') ?>" width="1200" height="800" alt="<?= esc($item['judul'], 'attr') ?>" loading="lazy" decoding="async">
                                <span class="gallery-caption">
                                    <strong><?= esc($item['judul']) ?></strong>
                                    <small><?= esc($item['kategori']) ?></small>
                                </span>
                                <span class="gallery-zoom" aria-hidden="true"><i class="bi bi-arrows-fullscreen"></i></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="info-strip">
            <div class="d-flex align-items-start gap-3">
                <span class="icon-badge" aria-hidden="true"><i class="bi bi-info-circle-fill"></i></span>
                <div>
                    <h2 class="h6 fw-bold text-green mb-1">Persiapan sebelum mendaki</h2>
                    <p class="card-text mb-0">Daftarkan diri di basecamp, cek kondisi cuaca, bawa perlengkapan sesuai checklist, dan jaga kelestarian jalur dengan membawa turun sampah pribadi.</p>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-puncu" href="<?= base_url('/kontak') ?>#peta"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Lihat Peta Lokasi</a>
                <?php if (portal_wa_number($wa) !== ''): ?>
                    <a class="btn btn-soft" href="<?= esc(portal_wa_link($wa, 'Halo, saya ingin bertanya seputar pendakian Jalur Laharpang.')) ?>" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp me-1" aria-hidden="true"></i>Tanya via WhatsApp
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
