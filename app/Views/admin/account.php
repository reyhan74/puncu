<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="row g-4">
    <div class="col-lg-7">
        <form method="post" action="<?= site_url('admin/akun') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="admin-card">
                <h2 class="admin-card-title">Data Administrator</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="name">Nama</label>
                        <input class="form-control<?= isset($errors['name']) ? ' is-invalid' : '' ?>" id="name" name="name"
                               value="<?= esc(old('name', $user['name'] ?? ''), 'attr') ?>">
                        <?php if (isset($errors['name'])): ?><div class="invalid-feedback d-block"><?= esc($errors['name']) ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="emailReadonly">Email</label>
                        <input class="form-control" id="emailReadonly" value="<?= esc($user['email'] ?? '', 'attr') ?>" readonly>
                    </div>
                    <?php if (! empty($user['last_login_at'])): ?>
                        <div class="col-12">
                            <p class="small text-muted-2 mb-0"><i class="bi bi-clock-history me-1" aria-hidden="true"></i>Login terakhir: <?= esc(tanggal_id($user['last_login_at'], true)) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="admin-card mt-4">
                <h2 class="admin-card-title">Ubah Kata Sandi</h2>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="current_password">Kata Sandi Saat Ini</label>
                        <input class="form-control<?= isset($errors['current_password']) ? ' is-invalid' : '' ?>" type="password" id="current_password" name="current_password" required autocomplete="current-password">
                        <?php if (isset($errors['current_password'])): ?><div class="invalid-feedback d-block"><?= esc($errors['current_password']) ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="new_password">Kata Sandi Baru</label>
                        <input class="form-control<?= isset($errors['new_password']) ? ' is-invalid' : '' ?>" type="password" id="new_password" name="new_password" required autocomplete="new-password" minlength="8">
                        <?php if (isset($errors['new_password'])): ?><div class="invalid-feedback d-block"><?= esc($errors['new_password']) ?></div><?php endif; ?>
                        <div class="form-text">Minimal 8 karakter.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="confirm_password">Konfirmasi Kata Sandi Baru</label>
                        <input class="form-control<?= isset($errors['confirm_password']) ? ' is-invalid' : '' ?>" type="password" id="confirm_password" name="confirm_password" required autocomplete="new-password">
                        <?php if (isset($errors['confirm_password'])): ?><div class="invalid-feedback d-block"><?= esc($errors['confirm_password']) ?></div><?php endif; ?>
                    </div>
                </div>
                <button type="submit" class="btn btn-puncu mt-4">
                    <i class="bi bi-save me-1" aria-hidden="true"></i>Simpan Perubahan Akun
                </button>
            </div>
        </form>
    </div>

    <div class="col-lg-5">
        <div class="admin-card">
            <h2 class="admin-card-title">Tips Keamanan</h2>
            <ul class="feature-list list-unstyled mb-0">
                <li><i class="bi bi-shield-check" aria-hidden="true"></i><span>Gunakan kata sandi minimal 8 karakter dengan kombinasi huruf, angka, dan simbol.</span></li>
                <li><i class="bi bi-shield-check" aria-hidden="true"></i><span>Jangan bagikan akses panel admin kepada orang yang tidak berkepentingan.</span></li>
                <li><i class="bi bi-shield-check" aria-hidden="true"></i><span>Selalu keluar dari panel setelah selesai menggunakan perangkat bersama.</span></li>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
