<?php
/**
 * @var int $page
 * @var int $pages
 * @var string $baseUrl   path without query
 * @var array $query      current query params
 */
if (($pages ?? 1) < 2) { return; }

$query = $query ?? [];
$link = static function (int $n) use ($baseUrl, $query): string {
    $q = $query;
    if ($n <= 1) { unset($q['page']); } else { $q['page'] = $n; }
    return url($baseUrl . ($q ? '?' . http_build_query($q) : ''));
};

$window = 2;
$from = max(1, $page - $window);
$to   = min($pages, $page + $window);
?>
<nav class="pager" aria-label="Pagination">
    <a class="<?= $page <= 1 ? 'is-disabled' : '' ?>" href="<?= e($link($page - 1)) ?>" rel="prev" aria-label="<?= e(__('common.previous')) ?>"><?= icon('chevron-left') ?></a>

    <?php if ($from > 1): ?>
        <a href="<?= e($link(1)) ?>">1</a>
        <?php if ($from > 2): ?><span class="is-disabled">…</span><?php endif; ?>
    <?php endif; ?>

    <?php for ($i = $from; $i <= $to; $i++): ?>
        <?php if ($i === $page): ?>
            <span class="is-current" aria-current="page"><?= $i ?></span>
        <?php else: ?>
            <a href="<?= e($link($i)) ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($to < $pages): ?>
        <?php if ($to < $pages - 1): ?><span class="is-disabled">…</span><?php endif; ?>
        <a href="<?= e($link($pages)) ?>"><?= $pages ?></a>
    <?php endif; ?>

    <a class="<?= $page >= $pages ? 'is-disabled' : '' ?>" href="<?= e($link($page + 1)) ?>" rel="next" aria-label="<?= e(__('common.next')) ?>"><?= icon('chevron-right') ?></a>
</nav>
