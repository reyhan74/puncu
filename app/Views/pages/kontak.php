<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<?php
$crumbs = [
    ['label' => 'Beranda', 'url' => base_url('/')],
    ['label' => 'Kontak'],
];
$fieldErrors = session()->getFlashdata('errors') ?? [];
$wa      = setting('whatsapp');
$email   = setting('email');
$phone   = setting('phone');
$hours   = setting('hours');
$address = setting('address');
$mapUrl  = 'https://www.google.com/maps?q=' . rawurlencode(setting('map_query', 'Puncu, Kediri, East Java, Indonesia')) . '&output=embed';
$topikOptions = ['Info Jalur Laharpang', 'Kopi Lokal Puncu', 'Layanan & UMKM', 'Informasi Kecamatan', 'Lainnya'];
$selectedTopik = old('topik', 'Info Jalur Laharpang');
?>
<section class="page-header bg-soft">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-9">
                <?= $this->include('partials/breadcrumb') ?>
                <span class="chip chip-success mb-3 reveal active">
                    <i class="bi bi-envelope-fill me-1" aria-hidden="true"></i>Hubungi Kami
                </span>
                <h1 class="page-title reveal active reveal-delay-1">Kontak &amp; Peta</h1>
                <p class="page-subtitle reveal active reveal-delay-2">
                    Punya pertanyaan seputar Kecamatan Puncu, jalur Laharpang, atau kopi lokal? Kirim pesan atau kunjungi kami.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section pt-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="contact-info-list">
                    <?php if ($address !== ''): ?>
                        <div class="contact-info-card">
                            <span class="icon-badge" aria-hidden="true"><i class="bi bi-geo-alt-fill"></i></span>
                            <div>
                                <h2 class="h6 fw-bold text-green mb-1">Alamat</h2>
                                <p class="card-text mb-0"><?= esc($address) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if ($hours !== ''): ?>
                        <div class="contact-info-card">
                            <span class="icon-badge" aria-hidden="true"><i class="bi bi-clock-fill"></i></span>
                            <div>
                                <h2 class="h6 fw-bold text-green mb-1">Jam Layanan</h2>
                                <p class="card-text mb-0"><?= esc($hours) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if ($phone !== ''): ?>
                        <div class="contact-info-card">
                            <span class="icon-badge" aria-hidden="true"><i class="bi bi-telephone-fill"></i></span>
                            <div>
                                <h2 class="h6 fw-bold text-green mb-1">Telepon</h2>
                                <p class="card-text mb-0"><?= esc($phone) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if ($email !== ''): ?>
                        <div class="contact-info-card">
                            <span class="icon-badge" aria-hidden="true"><i class="bi bi-envelope-fill"></i></span>
                            <div>
                                <h2 class="h6 fw-bold text-green mb-1">Email</h2>
                                <p class="card-text mb-0"><a href="mailto:<?= esc($email, 'attr') ?>"><?= esc($email) ?></a></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (portal_wa_number($wa) !== ''): ?>
                        <div class="contact-info-card">
                            <span class="icon-badge" aria-hidden="true"><i class="bi bi-whatsapp"></i></span>
                            <div>
                                <h2 class="h6 fw-bold text-green mb-1">WhatsApp</h2>
                                <p class="card-text mb-2">Respon cepat pada jam layanan.</p>
                                <a class="btn btn-puncu btn-sm" href="<?= esc(portal_wa_link($wa, 'Halo, saya ingin bertanya seputar Kecamatan Puncu.')) ?>" target="_blank" rel="noopener">
                                    <i class="bi bi-whatsapp me-1" aria-hidden="true"></i>Chat sekarang
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="panel-card h-100" id="form-kontak">
                    <span class="eyebrow">Formulir Pesan</span>
                    <h2 class="panel-title">Kirim Pesan Cepat</h2>
                    <p class="card-text mb-4">Isi formulir berikut. Pesan akan tersimpan di sistem dan dibaca oleh pengelola layanan.</p>

                    <form id="contactForm" action="<?= site_url('kontak') ?>" method="post" novalidate>
                        <?= csrf_field() ?>
                        <div class="hp-field" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="nama">Nama Lengkap <span class="required-mark">*</span></label>
                                <input type="text" class="form-control<?= isset($fieldErrors['nama']) ? ' is-invalid' : '' ?>"
                                       id="nama" name="nama" value="<?= esc(old('nama'), 'attr') ?>" placeholder="Contoh: Budi Santoso"
                                       required autocomplete="name">
                                <?php if (isset($fieldErrors['nama'])): ?><div class="invalid-feedback"><?= esc($fieldErrors['nama']) ?></div><?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">Email <span class="required-mark">*</span></label>
                                <input type="email" class="form-control<?= isset($fieldErrors['email']) ? ' is-invalid' : '' ?>"
                                       id="email" name="email" value="<?= esc(old('email'), 'attr') ?>" placeholder="nama@email.com"
                                       required autocomplete="email">
                                <?php if (isset($fieldErrors['email'])): ?><div class="invalid-feedback"><?= esc($fieldErrors['email']) ?></div><?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="telepon">Telepon / WhatsApp <span class="text-muted-2 fw-normal">(opsional)</span></label>
                                <input type="tel" class="form-control<?= isset($fieldErrors['telepon']) ? ' is-invalid' : '' ?>"
                                       id="telepon" name="telepon" value="<?= esc(old('telepon'), 'attr') ?>" placeholder="0812xxxxxxx"
                                       autocomplete="tel">
                                <?php if (isset($fieldErrors['telepon'])): ?><div class="invalid-feedback"><?= esc($fieldErrors['telepon']) ?></div><?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="topik">Topik <span class="required-mark">*</span></label>
                                <select class="form-select<?= isset($fieldErrors['topik']) ? ' is-invalid' : '' ?>" id="topik" name="topik" required>
                                    <?php foreach ($topikOptions as $option): ?>
                                        <option value="<?= esc($option, 'attr') ?>"<?= $selectedTopik === $option ? ' selected' : '' ?>><?= esc($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($fieldErrors['topik'])): ?><div class="invalid-feedback"><?= esc($fieldErrors['topik']) ?></div><?php endif; ?>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="pesan">Pesan <span class="required-mark">*</span></label>
                                <textarea class="form-control<?= isset($fieldErrors['pesan']) ? ' is-invalid' : '' ?>"
                                          id="pesan" name="pesan" rows="5" placeholder="Tulis pertanyaan Anda di sini…" required minlength="10" maxlength="2000"><?= esc(old('pesan')) ?></textarea>
                                <?php if (isset($fieldErrors['pesan'])): ?><div class="invalid-feedback"><?= esc($fieldErrors['pesan']) ?></div><?php endif; ?>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-puncu">
                                    <i class="bi bi-send-fill me-2" aria-hidden="true"></i>Kirim Pesan
                                </button>
                                <p class="small text-muted-2 mt-3 mb-0">
                                    <i class="bi bi-shield-check me-1" aria-hidden="true"></i>Data Anda hanya digunakan untuk menindaklanjuti pesan ini.
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-4" id="peta">
            <div class="col-lg-7">
                <div class="panel-card p-2 h-100">
                    <div class="map-frame">
                        <iframe src="<?= esc($mapUrl, 'attr') ?>" title="Peta lokasi Kecamatan Puncu, Kabupaten Kediri"
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                    <p class="small text-muted-2 mb-0 px-2 py-3">
                        <i class="bi bi-geo-alt-fill text-fresh me-1" aria-hidden="true"></i><?= esc($address) ?>
                        <a class="ms-1" href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode(setting('map_query')) ?>" target="_blank" rel="noopener">Buka di Google Maps</a>
                    </p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="panel-card h-100">
                    <span class="eyebrow">Sebelum Menghubungi</span>
                    <h2 class="panel-title">Jam Layanan</h2>
                    <p class="section-text mb-3"><?= esc($hours ?: 'Silakan hubungi melalui formulir kapan saja.') ?></p>
                    <h3 class="h6 fw-bold text-green mb-2">Topik yang sering ditanyakan</h3>
                    <ul class="feature-list list-unstyled mb-0">
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Informasi rute dan persiapan Jalur Laharpang</span></li>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Pemesanan kopi lokal dan produk UMKM</span></li>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Layanan administrasi dan informasi kecamatan</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (! empty($faqs)): ?>
    <section class="section section-soft pb-5" id="faq" aria-labelledby="faq-title">
        <div class="container">
            <div class="section-head text-center">
                <span class="eyebrow">FAQ</span>
                <h2 class="section-title" id="faq-title">Pertanyaan Umum</h2>
                <p class="section-sub">Jawaban singkat untuk pertanyaan yang paling sering diajukan.</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="accordion faq-accordion" id="faqAccordion">
                        <?php foreach ($faqs as $i => $faq): ?>
                            <?php $isFirst = $i === 0; ?>
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="faqHeading-<?= (int) $faq['id'] ?>">
                                    <button class="accordion-button<?= $isFirst ? '' : ' collapsed' ?>" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faqCollapse-<?= (int) $faq['id'] ?>"
                                            aria-expanded="<?= $isFirst ? 'true' : 'false' ?>" aria-controls="faqCollapse-<?= (int) $faq['id'] ?>">
                                        <?= esc($faq['pertanyaan']) ?>
                                    </button>
                                </h3>
                                <div id="faqCollapse-<?= (int) $faq['id'] ?>" class="accordion-collapse collapse<?= $isFirst ? ' show' : '' ?>"
                                     aria-labelledby="faqHeading-<?= (int) $faq['id'] ?>" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <?= esc($faq['jawaban']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?= $this->endSection(); ?>
