<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>
<div class="admin-page-head">
    <p class="admin-page-sub mb-0">Pesan yang dikirim melalui formulir kontak situs.</p>
</div>

<div class="admin-card p-0 overflow-hidden">
    <?php if (empty($messages)): ?>
        <div class="empty-state py-5">
            <i class="bi bi-inbox" aria-hidden="true"></i>
            <p class="mb-0">Belum ada pesan masuk.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Status</th>
                        <th scope="col">Pengirim</th>
                        <th scope="col">Topik</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                        <tr class="<?= ! (int) $msg['is_read'] ? 'row-unread' : '' ?>">
                            <td>
                                <span class="chip <?= ! (int) $msg['is_read'] ? 'chip-warning' : 'chip-neutral' ?>">
                                    <?= ! (int) $msg['is_read'] ? 'Baru' : 'Dibaca' ?>
                                </span>
                            </td>
                            <td>
                                <strong class="d-block"><?= esc($msg['nama']) ?></strong>
                                <small class="text-muted-2"><?= esc($msg['email']) ?></small>
                            </td>
                            <td><?= esc($msg['topik']) ?></td>
                            <td class="text-nowrap small"><?= esc(tanggal_id($msg['created_at'], true)) ?></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-soft btn-sm" href="<?= site_url('admin/pesan/' . $msg['id']) ?>">
                                    <i class="bi bi-envelope-open me-1" aria-hidden="true"></i>Detail
                                </a>
                                <form class="d-inline" method="post" action="<?= site_url('admin/pesan/' . $msg['id'] . '/hapus') ?>"
                                      data-confirm="Hapus pesan ini secara permanen?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Hapus pesan dari <?= esc($msg['nama'], 'attr') ?>">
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
            <span class="small text-muted-2">Total <?= count($messages) ?> pesan.</span>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection(); ?>
