<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>
<?php
$errors = session()->getFlashdata('errors') ?? [];
$val = static function (string $key) use ($settings, $errors): string {
    return (string) old($key, $settings[$key] ?? '');
};
$err = static function (string $key) use ($errors): void {
    if (isset($errors[$key])) {
        echo '<div class="invalid-feedback d-block">' . esc($errors[$key]) . '</div>';
    }
};
$invalid = static fn (string $key): string => isset($errors[$key]) ? ' is-invalid' : '';
?>
<form method="post" action="<?= site_url('admin/pengaturan') ?>" novalidate>
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="admin-card">
                <h2 class="admin-card-title">Identitas Situs</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="site_name">Nama Situs</label>
                        <input class="form-control<?= $invalid('site_name') ?>" id="site_name" name="site_name" value="<?= esc($val('site_name'), 'attr') ?>">
                        <?php $err('site_name'); ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="site_tagline">Tagline</label>
                        <input class="form-control<?= $invalid('site_tagline') ?>" id="site_tagline" name="site_tagline" value="<?= esc($val('site_tagline'), 'attr') ?>">
                        <?php $err('site_tagline'); ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="hero_badge">Teks Badge Hero</label>
                        <input class="form-control" id="hero_badge" name="hero_badge" value="<?= esc($val('hero_badge'), 'attr') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="site_description">Deskripsi Situs (meta description &amp; pengantar)</label>
                        <textarea class="form-control" id="site_description" name="site_description" rows="3"><?= esc($val('site_description')) ?></textarea>
                    </div>
                </div>
            </div>

            <div class="admin-card mt-4">
                <h2 class="admin-card-title">Kontak &amp; Peta</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control<?= $invalid('email') ?>" type="email" id="email" name="email" value="<?= esc($val('email'), 'attr') ?>">
                        <?php $err('email'); ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Telepon</label>
                        <input class="form-control<?= $invalid('phone') ?>" id="phone" name="phone" value="<?= esc($val('phone'), 'attr') ?>">
                        <?php $err('phone'); ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="whatsapp">Nomor WhatsApp</label>
                        <input class="form-control<?= $invalid('whatsapp') ?>" id="whatsapp" name="whatsapp" value="<?= esc($val('whatsapp'), 'attr') ?>" placeholder="6281234567890">
                        <?php $err('whatsapp'); ?>
                        <div class="form-text">Format 62xxxxxxxxxx. Dipakai untuk tombol WhatsApp di situs.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="hours">Jam Layanan</label>
                        <input class="form-control<?= $invalid('hours') ?>" id="hours" name="hours" value="<?= esc($val('hours'), 'attr') ?>">
                        <?php $err('hours'); ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="address">Alamat</label>
                        <input class="form-control" id="address" name="address" value="<?= esc($val('address'), 'attr') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="map_query">Query Peta Google Maps</label>
                        <input class="form-control" id="map_query" name="map_query" value="<?= esc($val('map_query'), 'attr') ?>" placeholder="Puncu, Kediri, East Java, Indonesia">
                    </div>
                </div>
            </div>

            <div class="admin-card mt-4">
                <h2 class="admin-card-title">Konten Profil Wilayah</h2>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="profil_sejarah_1">Paragraf Sejarah 1</label>
                        <textarea class="form-control" id="profil_sejarah_1" name="profil_sejarah_1" rows="3"><?= esc($val('profil_sejarah_1')) ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="profil_sejarah_2">Paragraf Sejarah 2</label>
                        <textarea class="form-control" id="profil_sejarah_2" name="profil_sejarah_2" rows="3"><?= esc($val('profil_sejarah_2')) ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="batas_utara">Batas Utara</label>
                        <input class="form-control" id="batas_utara" name="batas_utara" value="<?= esc($val('batas_utara'), 'attr') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="batas_selatan">Batas Selatan</label>
                        <input class="form-control" id="batas_selatan" name="batas_selatan" value="<?= esc($val('batas_selatan'), 'attr') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="batas_timur">Batas Timur</label>
                        <input class="form-control" id="batas_timur" name="batas_timur" value="<?= esc($val('batas_timur'), 'attr') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="batas_barat">Batas Barat</label>
                        <input class="form-control" id="batas_barat" name="batas_barat" value="<?= esc($val('batas_barat'), 'attr') ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="admin-card admin-sticky">
                <h2 class="admin-card-title">Aksi</h2>
                <button type="submit" class="btn btn-puncu w-100">
                    <i class="bi bi-save me-1" aria-hidden="true"></i>Simpan Pengaturan
                </button>
                <hr>
                <h3 class="admin-card-title">Statistik Wilayah</h3>
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label small" for="stat_jarak_kelud">Jarak ke Kelud (km)</label>
                        <input class="form-control<?= $invalid('stat_jarak_kelud') ?>" type="number" min="1" id="stat_jarak_kelud" name="stat_jarak_kelud" value="<?= esc($val('stat_jarak_kelud'), 'attr') ?>">
                        <?php $err('stat_jarak_kelud'); ?>
                    </div>
                    <div class="col-6">
                        <label class="form-label small" for="stat_rw">Jumlah RW</label>
                        <input class="form-control<?= $invalid('stat_rw') ?>" type="number" min="1" id="stat_rw" name="stat_rw" value="<?= esc($val('stat_rw'), 'attr') ?>">
                        <?php $err('stat_rw'); ?>
                    </div>
                    <div class="col-6">
                        <label class="form-label small" for="stat_rt">Jumlah RT</label>
                        <input class="form-control<?= $invalid('stat_rt') ?>" type="number" min="1" id="stat_rt" name="stat_rt" value="<?= esc($val('stat_rt'), 'attr') ?>">
                        <?php $err('stat_rt'); ?>
                    </div>
                    <div class="col-6">
                        <label class="form-label small" for="stat_mdpl">Mdpl Kelud</label>
                        <input class="form-control<?= $invalid('stat_mdpl') ?>" type="number" min="1" id="stat_mdpl" name="stat_mdpl" value="<?= esc($val('stat_mdpl'), 'attr') ?>">
                        <?php $err('stat_mdpl'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection(); ?>
