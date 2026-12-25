<?php if (! empty($crumbs)): ?>
    <nav aria-label="Breadcrumb">
        <ol class="breadcrumb breadcrumb-portal justify-content-center mb-3">
            <?php $lastIndex = count($crumbs) - 1; ?>
            <?php foreach ($crumbs as $i => $crumb): ?>
                <li class="breadcrumb-item<?= $i === $lastIndex ? ' active' : '' ?>"<?= $i === $lastIndex ? ' aria-current="page"' : '' ?>>
                    <?php if ($i !== $lastIndex && ! empty($crumb['url'])): ?>
                        <a href="<?= esc($crumb['url']) ?>"><?= esc($crumb['label']) ?></a>
                    <?php else: ?>
                        <?= esc($crumb['label']) ?>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </nav>
<?php endif; ?>
