<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>
<div class="admin-page-head">
    <a class="btn btn-soft" href="<?= site_url('admin/pesan') ?>">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke daftar pesan
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <span class="eyebrow">Pesan Masuk</span>
                    <h2 class="admin-card-title mb-1"><?= esc($message['topik']) ?></h2>
                    <small class="text-muted-2">Diterima <?= esc(tanggal_id($message['created_at'], true)) ?></small>
                </div>
                <span class="chip <?= (int) $message['is_read'] ? 'chip-neutral' : 'chip-warning' ?>">
                    <?= (int) $message['is_read'] ? 'Sudah dibaca' : 'Baru' ?>
                </span>
            </div>
            <div class="message-body mb-4"><?= nl2br(esc($message['pesan'])) ?></div>
            <hr>
            <dl class="admin-meta-list mb-0">
                <div><dt>Nama</dt><dd><?= esc($message['nama']) ?></dd></div>
                <div><dt>Email</dt><dd><a href="mailto:<?= esc($message['email'], 'attr') ?>?subject=<?= rawurlencode('Re: ' . $message['topik']) ?>"><?= esc($message['email']) ?></a></dd></div>
                <div><dt>Telepon</dt><dd><?= esc($message['telepon'] ?: '—') ?></dd></div>
                <div><dt>IP</dt><dd><code><?= esc($message['ip_address'] ?: '—') ?></code></dd></div>
            </dl>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card admin-sticky">
            <h2 class="admin-card-title">Aksi</h2>
            <a class="btn btn-puncu w-100" href="mailto:<?= esc($message['email'], 'attr') ?>?subject=<?= rawurlencode('Re: ' . $message['topik']) ?>">
                <i class="bi bi-reply me-1" aria-hidden="true"></i>Balas via Email
            </a>
            <?php if (! empty($message['telepon']) && portal_wa_number($message['telepon']) !== ''): ?>
                <a class="btn btn-soft w-100 mt-2" href="<?= esc(portal_wa_link($message['telepon'], 'Halo ' . $message['nama'] . ', terima kasih telah menghubungi Kecamatan Puncu.')) ?>" target="_blank" rel="noopener">
                    <i class="bi bi-whatsapp me-1" aria-hidden="true"></i>Balas via WhatsApp
                </a>
            <?php endif; ?>
            <form class="mt-2" method="post" action="<?= site_url('admin/pesan/' . $message['id'] . '/baca') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-soft w-100">
                    <i class="bi bi-envelope me-1" aria-hidden="true"></i>Tandai Belum Dibaca
                </button>
            </form>
            <form class="mt-2" method="post" action="<?= site_url('admin/pesan/' . $message['id'] . '/hapus') ?>"
                  data-confirm="Hapus pesan ini secara permanen?">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline-danger w-100">
                    <i class="bi bi-trash3 me-1" aria-hidden="true"></i>Hapus Pesan
                </button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
