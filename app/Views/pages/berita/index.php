<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<?php
$crumbs = [
    ['label' => 'Beranda', 'url' => base_url('/')],
    ['label' => 'Berita'],
];
$query = [];
if ($currentCategory !== '') {
    $query['kategori'] = $currentCategory;
}
if ($search !== '') {
    $query['q'] = $search;
}
$pageUrl = static function (int $page) use ($query): string {
    $params = $query;
    if ($page > 1) {
        $params['page'] = $page;
    }

    return base_url('/berita') . ($params === [] ? '' : '?' . http_build_query($params));
};
?>
<section class="page-header bg-soft">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-9">
                <?= $this->include('partials/breadcrumb') ?>
                <span class="chip chip-success mb-3 reveal active">
                    <i class="bi bi-newspaper me-1" aria-hidden="true"></i>Kabar Wilayah
                </span>
                <h1 class="page-title reveal active reveal-delay-1">Berita &amp; Informasi</h1>
                <p class="page-subtitle reveal active reveal-delay-2">
                    Kabar terbaru kegiatan, informasi layanan, inovasi warga, dan potensi Kecamatan Puncu.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section pt-4">
    <div class="container">
        <div class="toolbar">
            <form class="search-field" method="get" action="<?= base_url('/berita') ?>" role="search">
                <?php if ($currentCategory !== ''): ?>
                    <input type="hidden" name="kategori" value="<?= esc($currentCategory, 'attr') ?>">
                <?php endif; ?>
                <i class="bi bi-search" aria-hidden="true"></i>
                <label class="visually-hidden" for="beritaSearch">Cari berita</label>
                <input type="search" id="beritaSearch" name="q" class="form-control"
                       value="<?= esc($search, 'attr') ?>" placeholder="Cari berita, kegiatan, atau inovasi…" autocomplete="off">
                <button type="submit" class="btn btn-puncu btn-sm">Cari</button>
            </form>

            <div class="filter-row" role="group" aria-label="Filter kategori berita">
                <a class="filter-chip<?= $currentCategory === '' ? ' active' : '' ?>" href="<?= esc($pageUrl(1), 'attr') ?>"
                   <?= $currentCategory === '' ? 'aria-current="true"' : '' ?>>Semua</a>
                <?php foreach ($categories as $cat): ?>
                    <?php
                    $catParams = $query;
                    $catParams['kategori'] = $cat['slug'];
                    unset($catParams['page']);
                    $catUrl = base_url('/berita') . '?' . http_build_query($catParams);
                    $isActive = $currentCategory === $cat['slug'];
                    ?>
                    <a class="filter-chip<?= $isActive ? ' active' : '' ?>" href="<?= esc($catUrl, 'attr') ?>"
                       <?= $isActive ? 'aria-current="true"' : '' ?>><?= esc($cat['nama']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (! empty($search) || $currentCategory !== ''): ?>
            <p class="small text-muted-2 mb-4">
                Menampilkan <?= (int) $pagination['total'] ?> berita
                <?php if ($search !== ''): ?> untuk pencarian <strong>&ldquo;<?= esc($search) ?>&rdquo;</strong><?php endif; ?>
                <?php if ($currentCategory !== ''): ?> pada kategori <strong><?= esc($currentCategory) ?></strong><?php endif; ?>.
                <a href="<?= base_url('/berita') ?>" class="ms-1">Hapus filter</a>
            </p>
        <?php endif; ?>

        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <i class="bi bi-newspaper" aria-hidden="true"></i>
                <p class="mb-2">Belum ada berita yang sesuai.</p>
                <a href="<?= base_url('/berita') ?>" class="btn btn-soft btn-sm">Lihat semua berita</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6 col-lg-4 reveal">
                        <article class="card-modern h-100">
                            <a class="card-media d-block" href="<?= base_url('/berita/' . $post['slug']) ?>" tabindex="-1" aria-hidden="true">
                                <img src="<?= esc(portal_media($post['image'] ?? null, 'assets/img/berita-sedekah.jpg'), 'attr') ?>"
                                     width="1200" height="800" alt="<?= esc($post['title'], 'attr') ?>" loading="lazy" decoding="async">
                            </a>
                            <div class="card-body-p">
                                <div class="card-meta">
                                    <span class="chip chip-<?= esc($post['category_color'] ?: 'success', 'attr') ?>"><?= esc($post['category_name'] ?: 'Umum') ?></span>
                                    <time datetime="<?= esc((string) ($post['published_at'] ?? ''), 'attr') ?>"><?= esc(tanggal_id($post['published_at'])) ?></time>
                                </div>
                                <h2 class="card-title h5">
                                    <a href="<?= base_url('/berita/' . $post['slug']) ?>" class="card-title-link"><?= esc($post['title']) ?></a>
                                </h2>
                                <p class="card-text"><?= esc(excerpt_text($post['excerpt'] ?: $post['content'], 140)) ?></p>
                                <a href="<?= base_url('/berita/' . $post['slug']) ?>" class="card-link">
                                    Baca selengkapnya <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($pagination['totalPages'] > 1): ?>
                <nav class="mt-5" aria-label="Navigasi halaman berita">
                    <ul class="pagination pagination-portal justify-content-center mb-0">
                        <li class="page-item<?= $pagination['page'] <= 1 ? ' disabled' : '' ?>">
                            <?php if ($pagination['page'] > 1): ?>
                                <a class="page-link" href="<?= esc($pageUrl($pagination['page'] - 1), 'attr') ?>" aria-label="Halaman sebelumnya">
                                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                                </a>
                            <?php else: ?>
                                <span class="page-link" aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
                            <?php endif; ?>
                        </li>
                        <?php
                        $current = $pagination['page'];
                        $total   = $pagination['totalPages'];
                        $start   = max(1, $current - 2);
                        $end     = min($total, $start + 4);
                        $start   = max(1, $end - 4);
                        ?>
                        <?php for ($p = $start; $p <= $end; $p++): ?>
                            <li class="page-item<?= $p === $current ? ' active' : '' ?>">
                                <?php if ($p === $current): ?>
                                    <span class="page-link" aria-current="page"><?= $p ?></span>
                                <?php else: ?>
                                    <a class="page-link" href="<?= esc($pageUrl($p), 'attr') ?>" aria-label="Halaman <?= $p ?>"><?= $p ?></a>
                                <?php endif; ?>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item<?= $current >= $total ? ' disabled' : '' ?>">
                            <?php if ($current < $total): ?>
                                <a class="page-link" href="<?= esc($pageUrl($current + 1), 'attr') ?>" aria-label="Halaman berikutnya">
                                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                </a>
                            <?php else: ?>
                                <span class="page-link" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                            <?php endif; ?>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection(); ?>
