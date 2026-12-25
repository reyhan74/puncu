<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>
<?php
$cards = [
    ['label' => 'Total Berita', 'value' => $counts['posts'], 'icon' => 'bi-newspaper', 'tone' => 'green', 'hint' => $counts['published'] . ' terbit · ' . $counts['draft'] . ' draf', 'link' => 'admin/posts'],
    ['label' => 'UMKM Terdaftar', 'value' => $counts['umkm'], 'icon' => 'bi-shop', 'tone' => 'coffee', 'hint' => 'Usaha warga tampil di portal', 'link' => 'admin/umkm'],
    ['label' => 'Varian Kopi', 'value' => $counts['kopi'], 'icon' => 'bi-cup-hot', 'tone' => 'amber', 'hint' => 'Katalog kopi lokal', 'link' => 'admin/kopi'],
    ['label' => 'Foto Galeri', 'value' => $counts['gallery'], 'icon' => 'bi-images', 'tone' => 'blue', 'hint' => 'Galeri wisata & potensi', 'link' => 'admin/gallery'],
];
?>
<div class="row g-3 g-xl-4">
    <?php foreach ($cards as $card): ?>
        <div class="col-sm-6 col-xl-3">
            <a class="admin-stat-card tone-<?= esc($card['tone'], 'attr') ?>" href="<?= site_url($card['link']) ?>">
                <span class="admin-stat-icon" aria-hidden="true"><i class="bi <?= esc($card['icon'], 'attr') ?>"></i></span>
                <span class="admin-stat-label"><?= esc($card['label']) ?></span>
                <strong class="admin-stat-value"><?= number_format((int) $card['value'], 0, ',', '.') ?></strong>
                <span class="admin-stat-hint"><?= esc($card['hint']) ?></span>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-7">
        <div class="admin-card h-100">
            <div class="admin-card-head">
                <h2 class="admin-card-title mb-0">Berita Terbaru</h2>
                <a href="<?= site_url('admin/posts') ?>" class="btn btn-soft btn-sm">Kelola berita</a>
            </div>
            <?php if (empty($recentPosts)): ?>
                <div class="empty-state py-4">
                    <i class="bi bi-newspaper" aria-hidden="true"></i>
                    <p class="mb-2">Belum ada berita.</p>
                    <a href="<?= site_url('admin/posts/baru') ?>" class="btn btn-puncu btn-sm">Tulis berita pertama</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table admin-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Judul</th>
                                <th scope="col">Status</th>
                                <th scope="col">Tanggal</th>
                                <th scope="col" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPosts as $post): ?>
                                <tr>
                                    <td>
                                        <strong class="d-block"><?= esc($post['title']) ?></strong>
                                        <small class="text-muted-2"><?= esc($post['category_name'] ?: 'Tanpa kategori') ?></small>
                                    </td>
                                    <td>
                                        <span class="chip <?= $post['status'] === 'published' ? 'chip-success' : 'chip-neutral' ?>">
                                            <?= $post['status'] === 'published' ? 'Terbit' : 'Draf' ?>
                                        </span>
                                    </td>
                                    <td class="text-nowrap small"><?= esc(tanggal_id($post['published_at'] ?: $post['created_at'])) ?></td>
                                    <td class="text-end">
                                        <a class="btn btn-soft btn-sm" href="<?= site_url('admin/posts/' . $post['id'] . '/edit') ?>" aria-label="Ubah berita <?= esc($post['title'], 'attr') ?>">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="admin-card h-100">
            <div class="admin-card-head">
                <h2 class="admin-card-title mb-0">Pesan Terbaru</h2>
                <a href="<?= site_url('admin/pesan') ?>" class="btn btn-soft btn-sm">
                    Semua pesan<?= $counts['unread'] > 0 ? ' (' . $counts['unread'] . ' baru)' : '' ?>
                </a>
            </div>
            <?php if (empty($recentMessages)): ?>
                <div class="empty-state py-4">
                    <i class="bi bi-inbox" aria-hidden="true"></i>
                    <p class="mb-0">Belum ada pesan masuk.</p>
                </div>
            <?php else: ?>
                <ul class="message-mini-list list-unstyled mb-0">
                    <?php foreach ($recentMessages as $msg): ?>
                        <li>
                            <a class="message-mini<?= ! (int) $msg['is_read'] ? ' is-unread' : '' ?>" href="<?= site_url('admin/pesan/' . $msg['id']) ?>">
                                <span class="message-mini-avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($msg['nama'], 0, 1))) ?></span>
                                <span class="message-mini-body">
                                    <strong><?= esc($msg['nama']) ?><?= ! (int) $msg['is_read'] ? ' <span class="badge rounded-pill text-bg-danger">Baru</span>' : '' ?></strong>
                                    <small><?= esc($msg['topik']) ?></small>
                                    <small class="text-muted-2"><?= esc(tanggal_id($msg['created_at'], true)) ?></small>
                                </span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="admin-card mt-4">
    <div class="admin-card-head">
        <h2 class="admin-card-title mb-0">Pintasan Cepat</h2>
    </div>
    <div class="row g-2">
        <?php
        $shortcuts = [
            ['Tulis Berita', 'admin/posts/baru', 'bi-plus-circle', 'puncu'],
            ['Tambah UMKM', 'admin/umkm/baru', 'bi-shop-window', 'soft'],
            ['Tambah Varian Kopi', 'admin/kopi/baru', 'bi-cup-hot', 'soft'],
            ['Unggah Galeri', 'admin/gallery/baru', 'bi-image', 'soft'],
            ['Pengaturan Situs', 'admin/pengaturan', 'bi-sliders', 'soft'],
            ['Akun & Kata Sandi', 'admin/akun', 'bi-person-gear', 'soft'],
        ];
        ?>
        <?php foreach ($shortcuts as [$label, $link, $icon, $style]): ?>
            <div class="col-sm-6 col-xl-4">
                <a class="shortcut-link" href="<?= site_url($link) ?>">
                    <i class="bi <?= esc($icon, 'attr') ?>" aria-hidden="true"></i><?= esc($label) ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection(); ?>
