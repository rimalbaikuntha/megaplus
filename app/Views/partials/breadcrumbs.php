<?php
use App\Core\Seo;

$crumbs = Seo::breadcrumbs();
if (count($crumbs) < 2) { return; }
$last = count($crumbs) - 1;
?>
<nav class="crumbs" aria-label="Breadcrumb">
    <ol>
        <?php foreach ($crumbs as $i => $crumb): ?>
            <li>
                <?php if ($i === $last): ?>
                    <span aria-current="page"><?= e($crumb['name']) ?></span>
                <?php else: ?>
                    <a href="<?= e(url($crumb['url'])) ?>"><?= e($crumb['name']) ?></a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
