<?php
/**
 * @var array  $spec
 * @var string $resource
 * @var array  $rows
 * @var int    $total
 * @var int    $page
 * @var int    $pages
 * @var string $search
 * @var array  $query
 * @var array  $options
 */
$columns = (array) $spec['columns'];

/** Resolve an options set given either inline or by name. */
$opts = static function (mixed $map) use ($options): array {
    return is_string($map) ? ($options[$map] ?? []) : (array) $map;
};

$pageLink = static function (int $n) use ($resource, $query): string {
    $q = $query;
    if ($n <= 1) { unset($q['page']); } else { $q['page'] = $n; }
    return url('/admin/' . $resource . ($q ? '?' . http_build_query($q) : ''));
};
?>

<?php if (!empty($spec['notice'])): ?>
    <div class="alert alert--warn">
        <?= icon('alert') ?>
        <span><?= e((string) $spec['notice']) ?></span>
    </div>
<?php endif; ?>

<form class="adm-toolbar" action="<?= e(url('/admin/' . $resource)) ?>" method="get">
    <div class="adm-search">
        <?= icon('search') ?>
        <label class="visually-hidden" for="admSearch">Search <?= e(strtolower((string) $spec['label'])) ?></label>
        <input class="input" type="search" id="admSearch" name="q" value="<?= e($search) ?>"
               placeholder="Search <?= e(strtolower((string) $spec['label'])) ?>…">
    </div>

    <?php foreach ((array) ($spec['filters'] ?? []) as $column => $filter): ?>
        <?php $values = $opts($filter['options']); ?>
        <label class="visually-hidden" for="filter-<?= e((string) $column) ?>"><?= e((string) $filter['label']) ?></label>
        <select class="select" id="filter-<?= e((string) $column) ?>" name="<?= e((string) $column) ?>" data-adm-filter>
            <option value="">All <?= e(strtolower((string) $filter['label'])) ?></option>
            <?php foreach ($values as $value => $label): ?>
                <option value="<?= e((string) $value) ?>" <?= (string) str_input((string) $column) === (string) $value ? 'selected' : '' ?>>
                    <?= e(is_array($label) ? (string) ($label['label'] ?? $value) : (string) $label) ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php endforeach; ?>

    <noscript><button class="btn btn--ghost btn--sm" type="submit">Filter</button></noscript>

    <span class="adm-toolbar__spacer"></span>

    <?php if ($search !== '' || count($query) > 0): ?>
        <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/' . $resource)) ?>">Clear</a>
    <?php endif; ?>
    <a class="btn btn--ocean btn--sm" href="<?= e(url('/admin/' . $resource . '/create')) ?>">
        <?= icon('plus') ?> New <?= e(strtolower((string) $spec['singular'])) ?>
    </a>
</form>

<div class="adm-card">
    <div class="adm-card__head">
        <h2><?= (int) $total ?> <?= e(strtolower((string) ($total === 1 ? $spec['singular'] : $spec['label']))) ?></h2>
        <?php if ($pages > 1): ?>
            <span class="adm-note">Page <?= (int) $page ?> of <?= (int) $pages ?></span>
        <?php endif; ?>
    </div>

    <?php if (!$rows): ?>
        <div class="adm-card__body adm-empty">
            <?= icon((string) $spec['icon']) ?>
            <h3>Nothing here</h3>
            <p><?= $search !== '' ? 'Nothing matched that search.' : 'Create the first one and it will appear in this list.' ?></p>
            <a class="btn btn--ocean" style="margin-top:1.2rem" href="<?= e(url('/admin/' . $resource . '/create')) ?>">
                <?= icon('plus') ?> New <?= e(strtolower((string) $spec['singular'])) ?>
            </a>
        </div>
    <?php else: ?>
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <?php foreach ($columns as $column => $meta): ?>
                            <th class="<?= in_array($meta['type'], ['number', 'money'], true) ? 'num' : '' ?>">
                                <?= e((string) $meta['label']) ?>
                            </th>
                        <?php endforeach; ?>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php foreach ($columns as $column => $meta): ?>
                                <?php $value = $row[$column] ?? ''; ?>
                                <td class="<?= in_array($meta['type'], ['number', 'money'], true) ? 'num' : '' ?>">
                                    <?php switch ($meta['type']):
                                        case 'thumb': ?>
                                            <?php if ($value): ?>
                                                <img class="adm-table__thumb" src="<?= e(url((string) $value)) ?>" alt="" loading="lazy">
                                            <?php else: ?>
                                                <span class="adm-table__thumb" aria-hidden="true"></span>
                                            <?php endif; ?>
                                        <?php break; case 'title': ?>
                                            <a class="adm-table__title" href="<?= e(url('/admin/' . $resource . '/' . $row['id'] . '/edit')) ?>">
                                                <?= e(excerpt((string) $value, 54)) ?>
                                            </a>
                                            <?php if (!empty($meta['sub']) && !empty($row[$meta['sub']])): ?>
                                                <span class="adm-table__sub"><?= e(excerpt((string) $row[$meta['sub']], 54)) ?></span>
                                            <?php endif; ?>
                                        <?php break; case 'map': ?>
                                            <?php
                                            $map = $opts($meta['map']);
                                            $label = $map[$value] ?? $value;
                                            echo e(is_array($label) ? (string) ($label['label'] ?? $value) : (string) $label);
                                            ?>
                                        <?php break; case 'money': ?>
                                            <span data-npr="<?= price_attr((float) $value) ?>"><?= e((float) $value > 0 ? money((float) $value) : '—') ?></span>
                                        <?php break; case 'number': ?>
                                            <?= e(compact_number((float) $value)) ?>
                                        <?php break; case 'date': ?>
                                            <span class="adm-table__sub"><?= e($value ? nice_date((string) $value) : '—') ?></span>
                                        <?php break; case 'rating': ?>
                                            <?= stars((float) $value) ?>
                                        <?php break; case 'toggle': ?>
                                            <form action="<?= e(url('/admin/' . $resource . '/' . $row['id'] . '/toggle')) ?>" method="post">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="column" value="<?= e((string) $column) ?>">
                                                <button class="pill pill--<?= $value ? 'gold' : 'slate' ?>" type="submit"
                                                        style="border:0;cursor:pointer"
                                                        title="<?= $value ? 'Remove from featured' : 'Mark as featured' ?>">
                                                    <?= $value ? 'Yes' : 'No' ?>
                                                </button>
                                            </form>
                                        <?php break; case 'status': ?>
                                            <?php $live = in_array($value, ['published', 'approved', 'active'], true); ?>
                                            <form action="<?= e(url('/admin/' . $resource . '/' . $row['id'] . '/toggle')) ?>" method="post">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="column" value="status">
                                                <button class="pill pill--<?= $live ? 'green' : ($value === 'pending' ? 'amber' : 'slate') ?>"
                                                        type="submit" style="border:0;cursor:pointer"
                                                        title="<?= $live ? 'Unpublish' : 'Publish' ?>">
                                                    <?= e(ucfirst((string) $value)) ?>
                                                </button>
                                            </form>
                                        <?php break; default: ?>
                                            <?= e(excerpt((string) $value, 36)) ?>
                                    <?php endswitch; ?>
                                </td>
                            <?php endforeach; ?>

                            <td>
                                <div class="adm-table__actions">
                                    <?php if (!empty($spec['public_url']) && !empty($row['slug'])): ?>
                                        <a class="adm-iconbtn" target="_blank" rel="noopener"
                                           href="<?= e(url(str_replace('{slug}', (string) $row['slug'], (string) $spec['public_url']))) ?>"
                                           title="View on the site"><?= icon('eye') ?></a>
                                    <?php endif; ?>
                                    <a class="adm-iconbtn" href="<?= e(url('/admin/' . $resource . '/' . $row['id'] . '/edit')) ?>" title="Edit"><?= icon('edit') ?></a>
                                    <form action="<?= e(url('/admin/' . $resource . '/' . $row['id'] . '/duplicate')) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button class="adm-iconbtn" type="submit" title="Duplicate as a draft"><?= icon('layers') ?></button>
                                    </form>
                                    <form action="<?= e(url('/admin/' . $resource . '/' . $row['id'] . '/delete')) ?>" method="post"
                                          data-confirm="Delete this permanently? This cannot be undone.">
                                        <?= csrf_field() ?>
                                        <button class="adm-iconbtn adm-iconbtn--danger" type="submit" title="Delete"><?= icon('trash') ?></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pages > 1): ?>
            <div class="adm-card__foot">
                <nav class="pager" style="margin:0;justify-content:flex-start">
                    <a class="<?= $page <= 1 ? 'is-disabled' : '' ?>" href="<?= e($pageLink($page - 1)) ?>"><?= icon('chevron-left') ?></a>
                    <?php for ($n = max(1, $page - 2); $n <= min($pages, $page + 2); $n++): ?>
                        <a class="<?= $n === $page ? 'is-current' : '' ?>" href="<?= e($pageLink($n)) ?>"><?= (int) $n ?></a>
                    <?php endfor; ?>
                    <a class="<?= $page >= $pages ? 'is-disabled' : '' ?>" href="<?= e($pageLink($page + 1)) ?>"><?= icon('chevron-right') ?></a>
                </nav>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
