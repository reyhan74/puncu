<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>
<div class="admin-page-head">
    <div>
        <p class="admin-page-sub mb-0">Kelola data <?= esc(strtolower($cfg['label'])) ?> yang tampil di portal.</p>
    </div>
    <a class="btn btn-puncu" href="<?= site_url('admin/' . $resource . '/baru') ?>">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah <?= esc($cfg['singular']) ?>
    </a>
</div>

<div class="admin-card p-0 overflow-hidden">
    <?php if (empty($rows)): ?>
        <div class="empty-state py-5">
            <i class="bi <?= esc(portal_icon($cfg['icon'] ?? null, 'bi-grid-3x3-gap'), 'attr') ?>" aria-hidden="true"></i>
            <p class="mb-3">Belum ada data <?= esc(strtolower($cfg['label'])) ?>.</p>
            <a class="btn btn-puncu btn-sm" href="<?= site_url('admin/' . $resource . '/baru') ?>">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah sekarang
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <?php foreach ($cfg['listFields'] as $columnLabel): ?>
                            <th scope="col"><?= esc($columnLabel) ?></th>
                        <?php endforeach; ?>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php foreach ($cfg['listFields'] as $fieldKey => $columnLabel): ?>
                                <?php $value = $row[$fieldKey] ?? null; ?>
                                <td>
                                    <?php if ($fieldKey === 'image'): ?>
                                        <?php if (! empty($value)): ?>
                                            <img class="admin-thumb" src="<?= esc(portal_media($value), 'attr') ?>" alt="" width="64" height="42" loading="lazy">
                                        <?php else: ?>
                                            <span class="admin-thumb admin-thumb-empty" aria-hidden="true"><i class="bi bi-image"></i></span>
                                        <?php endif; ?>
                                    <?php elseif ($fieldKey === 'aktif'): ?>
                                        <span class="chip <?= (int) $value === 1 ? 'chip-success' : 'chip-neutral' ?>"><?= (int) $value === 1 ? 'Aktif' : 'Nonaktif' ?></span>
                                    <?php elseif ($fieldKey === 'status'): ?>
                                        <span class="chip <?= $value === 'published' ? 'chip-success' : 'chip-neutral' ?>"><?= $value === 'published' ? 'Terbit' : 'Draf' ?></span>
                                    <?php elseif ($fieldKey === 'published_at'): ?>
                                        <span class="text-nowrap small"><?= esc(tanggal_id(is_string($value) ? $value : null)) ?></span>
                                    <?php elseif ($fieldKey === 'slug'): ?>
                                        <code class="small"><?= esc((string) $value) ?></code>
                                    <?php elseif ($fieldKey === 'views'): ?>
                                        <?= number_format((int) $value, 0, ',', '.') ?>
                                    <?php elseif ($value === null || $value === ''): ?>
                                        <span class="text-muted-2">—</span>
                                    <?php else: ?>
                                        <?= esc(excerpt_text((string) $value, 70)) ?>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-soft btn-sm" href="<?= site_url('admin/' . $resource . '/' . $row['id'] . '/edit') ?>"
                                   aria-label="Ubah <?= esc($cfg['singular'], 'attr') ?>">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                </a>
                                <form class="d-inline" method="post" action="<?= site_url('admin/' . $resource . '/' . $row['id'] . '/hapus') ?>"
                                      data-confirm="Hapus data ini? Tindakan ini tidak dapat dibatalkan.">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Hapus <?= esc($cfg['singular'], 'attr') ?>">
                                        <i class="bi bi-trash3" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="admin-table-foot">
            <span class="small text-muted-2">Menampilkan <?= count($rows) ?> data <?= esc(strtolower($cfg['label'])) ?>.</span>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection(); ?>
