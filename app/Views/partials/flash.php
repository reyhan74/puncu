<?php
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');
$errors  = session()->getFlashdata('errors');
?>
<?php if ($success): ?>
    <div class="container flash-wrap" role="status">
        <div class="alert alert-success alert-dismissible fade show portal-alert" role="status">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i><?= esc($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="container flash-wrap" role="alert">
        <div class="alert alert-danger alert-dismissible fade show portal-alert" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i><?= esc($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    </div>
<?php endif; ?>

<?php if (! empty($errors)): ?>
    <div class="container flash-wrap" role="alert">
        <div class="alert alert-danger alert-dismissible fade show portal-alert" role="alert">
            <strong><i class="bi bi-exclamation-circle-fill me-2" aria-hidden="true"></i>Mohon periksa kembali isian Anda:</strong>
            <ul class="mb-0 mt-2 ps-3 small">
                <?php foreach ($errors as $message): ?>
                    <li><?= esc($message) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    </div>
<?php endif; ?>
