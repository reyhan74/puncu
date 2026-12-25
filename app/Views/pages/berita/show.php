<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<?php
$crumbs = [
    ['label' => 'Beranda', 'url' => base_url('/')],
    ['label' => 'Berita', 'url' => base_url('/berita')],
    ['label' => excerpt_text($post['title'], 40)],
];
$categoryColor = $post['category_color'] ?: 'success';
?>
<article>
    <section class="page-header bg-soft pb-4">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-9">
                    <?= $this->include('partials/breadcrumb') ?>
                    <span class="chip chip-<?= esc($categoryColor, 'attr') ?> mb-3"><?= esc($post['category_name'] ?: 'Umum') ?></span>
                    <h1 class="page-title article-title reveal active"><?= esc($post['title']) ?></h1>
                    <div class="article-meta justify-content-center reveal active reveal-delay-1">
                        <span><i class="bi bi-calendar3 me-1" aria-hidden="true"></i><time datetime="<?= esc((string) ($post['published_at'] ?? ''), 'attr') ?>"><?= esc(tanggal_id($post['published_at'])) ?></time></span>
                        <span><i class="bi bi-person-circle me-1" aria-hidden="true"></i>Admin Puncu</span>
                        <span><i class="bi bi-eye me-1" aria-hidden="true"></i><?= number_format((int) $post['views'], 0, ',', '.') ?> dilihat</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section pt-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <figure class="article-hero mb-4">
                        <img src="<?= esc(portal_media($post['image'] ?? null, 'assets/img/berita-sedekah.jpg'), 'attr') ?>"
                             width="1200" height="800" alt="<?= esc($post['title'], 'attr') ?>" decoding="async">
                    </figure>

                    <div class="article-body">
                        <?= $post['content'] ?>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-5 pt-4 border-top">
                        <a href="<?= base_url('/berita') ?>" class="btn btn-soft">
                            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Semua berita
                        </a>
                        <a href="<?= base_url('/kontak') ?>" class="btn btn-puncu">
                            <i class="bi bi-envelope me-1" aria-hidden="true"></i>Tanya Informasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if (! empty($related)): ?>
        <section class="section section-soft pb-5" aria-labelledby="related-title">
            <div class="container">
                <div class="section-head d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                    <div>
                        <span class="eyebrow">Baca Juga</span>
                        <h2 class="section-title mb-0" id="related-title">Berita Terkait</h2>
                    </div>
                    <a href="<?= base_url('/berita') ?>" class="btn btn-soft btn-sm">Semua berita <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                </div>
                <div class="row g-4">
                    <?php foreach ($related as $item): ?>
                        <div class="col-md-6 col-lg-4 reveal">
                            <article class="card-modern h-100">
                                <a class="card-media d-block" href="<?= base_url('/berita/' . $item['slug']) ?>" tabindex="-1" aria-hidden="true">
                                    <img src="<?= esc(portal_media($item['image'] ?? null, 'assets/img/berita-longsor.jpg'), 'attr') ?>"
                                         width="1200" height="800" alt="<?= esc($item['title'], 'attr') ?>" loading="lazy" decoding="async">
                                </a>
                                <div class="card-body-p">
                                    <div class="card-meta">
                                        <span class="chip chip-<?= esc($item['category_color'] ?: 'success', 'attr') ?>"><?= esc($item['category_name'] ?: 'Umum') ?></span>
                                        <time datetime="<?= esc((string) ($item['published_at'] ?? ''), 'attr') ?>"><?= esc(tanggal_id($item['published_at'])) ?></time>
                                    </div>
                                    <h3 class="card-title h6">
                                        <a href="<?= base_url('/berita/' . $item['slug']) ?>" class="card-title-link"><?= esc($item['title']) ?></a>
                                    </h3>
                                    <p class="card-text small mb-0"><?= esc(excerpt_text($item['excerpt'] ?: $item['content'], 100)) ?></p>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</article>

<?= $this->endSection(); ?>
