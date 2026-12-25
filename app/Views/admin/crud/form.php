<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>
<?php
$errors = session()->getFlashdata('errors') ?? [];
$action = $isEdit
    ? site_url('admin/' . $resource . '/' . $item['id'])
    : site_url('admin/' . $resource);
?>
<form method="post" action="<?= $action ?>" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="admin-card">
                <div class="row g-3">
                    <?php foreach ($cfg['fields'] as $name => $field): ?>
                        <?php
                        $type  = $field['type'] ?? 'text';
                        $label = $field['label'] ?? $name;
                        $id    = 'field-' . $name;
                        $value = old($name, $item[$name] ?? ($field['default'] ?? ''));
                        $error = $errors[$name] ?? null;
                        $full  = in_array($type, ['textarea', 'image'], true);
                        $help  = $field['help'] ?? '';
                        ?>
                        <div class="<?= $full ? 'col-12' : 'col-md-6' ?>">
                            <?php if ($type === 'checkbox'): ?>
                                <?php
                                $rawVal  = old($name, (string) ($item[$name] ?? ($field['default'] ?? 0)));
                                $checked = (string) $rawVal === '1';
                                ?>
                                <input type="hidden" name="<?= esc($name, 'attr') ?>" value="0">
                                <div class="form-check form-switch admin-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           id="<?= esc($id, 'attr') ?>" name="<?= esc($name, 'attr') ?>" value="1"<?= $checked ? ' checked' : '' ?>>
                                    <label class="form-check-label" for="<?= esc($id, 'attr') ?>"><?= esc($label) ?></label>
                                </div>
                            <?php elseif ($type === 'image'): ?>
                                <label class="form-label" for="<?= esc($id, 'attr') ?>"><?= esc($label) ?></label>
                                <div class="image-field">
                                    <div class="image-preview" id="imagePreviewBox-<?= esc($name, 'attr') ?>">
                                        <?php
                                        $current = $item[$name] ?? null;
                                        $previewUrl = ! empty($current) ? portal_media($current) : '';
                                        ?>
                                        <?php if ($previewUrl !== ''): ?>
                                            <img src="<?= esc($previewUrl, 'attr') ?>" alt="Pratinjau <?= esc($label, 'attr') ?>" id="imagePreview-<?= esc($name, 'attr') ?>">
                                        <?php else: ?>
                                            <img src="" alt="Pratinjau <?= esc($label, 'attr') ?>" id="imagePreview-<?= esc($name, 'attr') ?>" hidden>
                                            <span class="image-placeholder" id="imagePlaceholder-<?= esc($name, 'attr') ?>"><i class="bi bi-image" aria-hidden="true"></i></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <input class="form-control<?= $error ? ' is-invalid' : '' ?>" type="file"
                                               id="<?= esc($id, 'attr') ?>" name="<?= esc($name, 'attr') ?>"
                                               accept="image/jpeg,image/png,image/webp" data-preview-target="<?= esc($name, 'attr') ?>">
                                        <?php if ($error): ?><div class="invalid-feedback d-block"><?= esc($error) ?></div><?php endif; ?>
                                        <?php if ($help !== ''): ?><div class="form-text"><?= esc($help) ?></div><?php endif; ?>
                                        <?php if (! empty($current)): ?>
                                            <div class="form-text">Gambar saat ini: <code><?= esc((string) $current) ?></code>. Kosongkan jika tidak ingin mengganti.</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php elseif ($type === 'textarea'): ?>
                                <label class="form-label" for="<?= esc($id, 'attr') ?>"><?= esc($label) ?></label>
                                <textarea class="form-control<?= $error ? ' is-invalid' : '' ?><?= $name === 'content' ? ' font-monospace' : '' ?>"
                                          id="<?= esc($id, 'attr') ?>" name="<?= esc($name, 'attr') ?>"
                                          rows="<?= (int) ($field['rows'] ?? 3) ?>"><?= esc((string) $value) ?></textarea>
                                <?php if ($error): ?><div class="invalid-feedback d-block"><?= esc($error) ?></div><?php endif; ?>
                                <?php if ($help !== ''): ?><div class="form-text"><?= esc($help) ?></div><?php endif; ?>
                            <?php elseif ($type === 'select'): ?>
                                <label class="form-label" for="<?= esc($id, 'attr') ?>"><?= esc($label) ?></label>
                                <?php $options = $field['options'] ?? []; ?>
                                <select class="form-select<?= $error ? ' is-invalid' : '' ?>" id="<?= esc($id, 'attr') ?>" name="<?= esc($name, 'attr') ?>">
                                    <?php if ($name === 'category_id'): ?>
                                        <option value="">— Tanpa kategori —</option>
                                    <?php endif; ?>
                                    <?php foreach ($options as $optValue => $optLabel): ?>
                                        <option value="<?= esc((string) $optValue, 'attr') ?>"<?= (string) $value === (string) $optValue ? ' selected' : '' ?>>
                                            <?= esc((string) $optLabel) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if ($error): ?><div class="invalid-feedback d-block"><?= esc($error) ?></div><?php endif; ?>
                                <?php if ($help !== ''): ?><div class="form-text"><?= esc($help) ?></div><?php endif; ?>
                            <?php elseif ($type === 'datetime-local'): ?>
                                <label class="form-label" for="<?= esc($id, 'attr') ?>"><?= esc($label) ?></label>
                                <input class="form-control<?= $error ? ' is-invalid' : '' ?>" type="datetime-local"
                                       id="<?= esc($id, 'attr') ?>" name="<?= esc($name, 'attr') ?>"
                                       value="<?= esc(portal_date_input(is_string($value) ? $value : null), 'attr') ?>">
                                <?php if ($error): ?><div class="invalid-feedback d-block"><?= esc($error) ?></div><?php endif; ?>
                                <?php if ($help !== ''): ?><div class="form-text"><?= esc($help) ?></div><?php endif; ?>
                            <?php elseif ($type === 'number'): ?>
                                <label class="form-label" for="<?= esc($id, 'attr') ?>"><?= esc($label) ?></label>
                                <input class="form-control<?= $error ? ' is-invalid' : '' ?>" type="number" min="0" step="1"
                                       id="<?= esc($id, 'attr') ?>" name="<?= esc($name, 'attr') ?>"
                                       value="<?= esc((string) $value, 'attr') ?>">
                                <?php if ($error): ?><div class="invalid-feedback d-block"><?= esc($error) ?></div><?php endif; ?>
                                <?php if ($help !== ''): ?><div class="form-text"><?= esc($help) ?></div><?php endif; ?>
                            <?php else: ?>
                                <label class="form-label" for="<?= esc($id, 'attr') ?>"><?= esc($label) ?></label>
                                <input class="form-control<?= $error ? ' is-invalid' : '' ?>" type="<?= esc($type, 'attr') ?>"
                                       id="<?= esc($id, 'attr') ?>" name="<?= esc($name, 'attr') ?>"
                                       value="<?= esc((string) $value, 'attr') ?>">
                                <?php if ($error): ?><div class="invalid-feedback d-block"><?= esc($error) ?></div><?php endif; ?>
                                <?php if ($help !== ''): ?><div class="form-text"><?= esc($help) ?></div><?php endif; ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="admin-card admin-sticky">
                <h2 class="admin-card-title">Aksi</h2>
                <button type="submit" class="btn btn-puncu w-100">
                    <i class="bi bi-save me-1" aria-hidden="true"></i><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?>
                </button>
                <a class="btn btn-soft w-100 mt-2" href="<?= site_url('admin/' . $resource) ?>">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke daftar
                </a>
                <?php if ($isEdit): ?>
                    <hr>
                    <dl class="admin-meta-list mb-0">
                        <div><dt>ID</dt><dd>#<?= (int) $item['id'] ?></dd></div>
                        <?php if (! empty($item['created_at'])): ?>
                            <div><dt>Dibuat</dt><dd><?= esc(tanggal_id($item['created_at'], true)) ?></dd></div>
                        <?php endif; ?>
                        <?php if (! empty($item['updated_at'])): ?>
                            <div><dt>Diperbarui</dt><dd><?= esc(tanggal_id($item['updated_at'], true)) ?></dd></div>
                        <?php endif; ?>
                    </dl>
                <?php endif; ?>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection(); ?>
