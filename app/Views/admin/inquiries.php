<?php
/**
 * @var array $items
 * @var int   $total
 * @var int   $page
 * @var int   $pages
 * @var array $filters
 * @var array $query
 * @var array $statusCounts
 * @var array $staff
 */
use App\Core\Auth;
use App\Models\Inquiry;

$tabLink = static function (string $status) use ($query): string {
    $q = $query;
    unset($q['page']);
    if ($status === '') { unset($q['status']); } else { $q['status'] = $status; }
    return url('/admin/inquiries' . ($q ? '?' . http_build_query($q) : ''));
};

$pageLink = static function (int $n) use ($query): string {
    $q = $query;
    if ($n <= 1) { unset($q['page']); } else { $q['page'] = $n; }
    return url('/admin/inquiries' . ($q ? '?' . http_build_query($q) : ''));
};

$allCount = array_sum($statusCounts);
?>

<div class="chip-scroll" style="margin-bottom:1.1rem">
    <div class="chip-row">
        <a class="chip <?= $filters['status'] === '' ? 'is-active' : '' ?>" href="<?= e($tabLink('')) ?>">
            All <span class="muted"><?= (int) $allCount ?></span>
        </a>
        <?php foreach (Inquiry::STATUSES as $key => $meta): ?>
            <a class="chip <?= $filters['status'] === $key ? 'is-active' : '' ?>" href="<?= e($tabLink($key)) ?>">
                <?= e((string) $meta['label']) ?> <span class="muted"><?= (int) ($statusCounts[$key] ?? 0) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<form class="adm-toolbar" action="<?= e(url('/admin/inquiries')) ?>" method="get">
    <?php if ($filters['status'] !== ''): ?>
        <input type="hidden" name="status" value="<?= e((string) $filters['status']) ?>">
    <?php endif; ?>

    <div class="adm-search">
        <?= icon('search') ?>
        <label class="visually-hidden" for="inqSearch">Search inquiries</label>
        <input class="input" type="search" id="inqSearch" name="q" value="<?= e((string) $filters['q']) ?>"
               placeholder="Name, email, phone, reference…">
    </div>

    <label class="visually-hidden" for="inqType">Type</label>
    <select class="select" id="inqType" name="type" data-adm-filter>
        <option value="">All types</option>
        <?php foreach (Inquiry::TYPES as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $filters['type'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>

    <label class="visually-hidden" for="inqPriority">Priority</label>
    <select class="select" id="inqPriority" name="priority" data-adm-filter>
        <option value="">Any priority</option>
        <?php foreach (Inquiry::PRIORITIES as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $filters['priority'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>

    <label class="visually-hidden" for="inqSort">Sort</label>
    <select class="select" id="inqSort" name="sort" data-adm-filter>
        <option value="newest"   <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Newest first</option>
        <option value="oldest"   <?= $filters['sort'] === 'oldest' ? 'selected' : '' ?>>Oldest first</option>
        <option value="priority" <?= $filters['sort'] === 'priority' ? 'selected' : '' ?>>Most urgent</option>
        <option value="name"     <?= $filters['sort'] === 'name' ? 'selected' : '' ?>>By name</option>
    </select>

    <span class="adm-toolbar__spacer"></span>

    <?php if ($filters['q'] !== '' || $filters['type'] !== '' || $filters['priority'] !== ''): ?>
        <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/inquiries')) ?>">Clear</a>
    <?php endif; ?>

    <?php if (Auth::can('export')): ?>
        <a class="btn btn--ghost btn--sm"
           href="<?= e(url('/admin/inquiries/export' . ($query ? '?' . http_build_query($query) : ''))) ?>">
            <?= icon('download') ?> Export to Excel
        </a>
    <?php endif; ?>
</form>

<form action="<?= e(url('/admin/inquiries/bulk')) ?>" method="post">
    <?= csrf_field() ?>

    <div class="adm-card">
        <div class="adm-card__head">
            <h2><?= (int) $total ?> <?= $total === 1 ? 'inquiry' : 'inquiries' ?></h2>
            <div class="adm-row hide" data-bulk-bar>
                <span class="adm-note"><b data-bulk-count>0</b> selected</span>
                <label class="visually-hidden" for="bulkAction">Apply to selected</label>
                <select class="select" id="bulkAction" name="action" style="padding:.45rem .7rem;font-size:.84rem">
                    <?php foreach (Inquiry::STATUSES as $key => $meta): ?>
                        <option value="<?= e($key) ?>">Mark as <?= e(strtolower((string) $meta['label'])) ?></option>
                    <?php endforeach; ?>
                    <option value="delete">Delete permanently</option>
                </select>
                <button class="btn btn--ocean btn--sm" type="submit">Apply</button>
            </div>
        </div>

        <?php if (!$items): ?>
            <div class="adm-card__body adm-empty">
                <?= icon('inbox') ?>
                <h3>No inquiries match</h3>
                <p>Loosen the filters, or wait — they arrive here the moment someone submits a form.</p>
            </div>
        <?php else: ?>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th style="width:36px">
                                <input type="checkbox" data-check-all aria-label="Select all">
                            </th>
                            <th>Reference</th>
                            <th>Who</th>
                            <th>About</th>
                            <th>Travel</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Received</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="ids[]" value="<?= (int) $item['id'] ?>" data-check-row
                                           aria-label="Select <?= e((string) $item['reference']) ?>">
                                </td>
                                <td><code style="font-size:.78rem"><?= e((string) $item['reference']) ?></code></td>
                                <td>
                                    <a class="adm-table__title" href="<?= e(url('/admin/inquiries/' . $item['id'])) ?>">
                                        <?= e((string) $item['name']) ?>
                                    </a>
                                    <span class="adm-table__sub"><?= e((string) ($item['phone'] ?: $item['email'])) ?></span>
                                </td>
                                <td>
                                    <span class="pill pill--plain pill--slate"><?= e(Inquiry::typeLabel((string) $item['type'])) ?></span>
                                    <span class="adm-table__sub"><?= e(excerpt((string) ($item['destination'] ?: $item['subject']), 30)) ?></span>
                                </td>
                                <td class="adm-table__sub">
                                    <?= e($item['travel_date'] ? nice_date((string) $item['travel_date']) : '—') ?><br>
                                    <?= (int) $item['travellers_adults'] ?>A<?= (int) $item['travellers_children'] > 0 ? ' + ' . (int) $item['travellers_children'] . 'C' : '' ?>
                                </td>
                                <td>
                                    <?php $tone = match ($item['priority']) { 'urgent' => 'red', 'high' => 'amber', 'low' => 'slate', default => 'blue' }; ?>
                                    <span class="pill pill--<?= e($tone) ?>"><?= e(Inquiry::PRIORITIES[$item['priority']] ?? 'Normal') ?></span>
                                </td>
                                <td>
                                    <span class="pill pill--<?= e(Inquiry::statusTone((string) $item['status'])) ?>">
                                        <?= e(Inquiry::statusLabel((string) $item['status'])) ?>
                                    </span>
                                </td>
                                <td class="adm-table__sub"><?= e(time_ago((string) $item['created_at'])) ?></td>
                                <td class="adm-table__actions">
                                    <a class="adm-iconbtn" href="<?= e(url('/admin/inquiries/' . $item['id'])) ?>" title="Open"><?= icon('arrow-right') ?></a>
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
</form>
