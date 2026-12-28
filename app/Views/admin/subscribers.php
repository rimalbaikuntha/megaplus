<?php
/**
 * @var array  $rows
 * @var int    $total
 * @var int    $page
 * @var int    $pages
 * @var string $status
 * @var string $search
 * @var array  $query
 * @var array  $counts
 * @var array  $sources
 */
use App\Core\Auth;

$pageLink = static function (int $n) use ($query): string {
    $q = $query;
    if ($n <= 1) { unset($q['page']); } else { $q['page'] = $n; }
    return url('/admin/subscribers' . ($q ? '?' . http_build_query($q) : ''));
};
?>

<div class="adm-stats" style="margin-bottom:1.2rem">
    <div class="adm-stat">
        <div class="adm-stat__icon"><?= icon('mail') ?></div>
        <span class="adm-stat__label">Subscribed</span>
        <span class="adm-stat__value"><?= number_format((int) $counts['subscribed']) ?></span>
        <span class="adm-stat__note">People you may email</span>
    </div>
    <div class="adm-stat adm-stat--gold">
        <div class="adm-stat__icon"><?= icon('plus') ?></div>
        <span class="adm-stat__label">Last 30 days</span>
        <span class="adm-stat__value"><?= number_format((int) $counts['month']) ?></span>
        <span class="adm-stat__note">New signups</span>
    </div>
    <div class="adm-stat adm-stat--red">
        <div class="adm-stat__icon"><?= icon('x-circle') ?></div>
        <span class="adm-stat__label">Unsubscribed</span>
        <span class="adm-stat__value"><?= number_format((int) $counts['unsubscribed']) ?></span>
        <span class="adm-stat__note">Never email these again</span>
    </div>
</div>

<form class="adm-toolbar" action="<?= e(url('/admin/subscribers')) ?>" method="get">
    <div class="adm-search">
        <?= icon('search') ?>
        <label class="visually-hidden" for="subSearch">Search subscribers</label>
        <input class="input" type="search" id="subSearch" name="q" value="<?= e($search) ?>" placeholder="Search name or email…">
    </div>
    <label class="visually-hidden" for="subStatus">Status</label>
    <select class="select" id="subStatus" name="status" data-adm-filter>
        <option value="">All</option>
        <option value="subscribed" <?= $status === 'subscribed' ? 'selected' : '' ?>>Subscribed</option>
        <option value="unsubscribed" <?= $status === 'unsubscribed' ? 'selected' : '' ?>>Unsubscribed</option>
    </select>
    <noscript><button class="btn btn--ghost btn--sm" type="submit">Filter</button></noscript>

    <span class="adm-toolbar__spacer"></span>

    <?php if ($search !== '' || $status !== ''): ?>
        <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/subscribers')) ?>">Clear</a>
    <?php endif; ?>
    <?php if (Auth::can('export')): ?>
        <a class="btn btn--ocean btn--sm" href="<?= e(url('/admin/subscribers/export')) ?>">
            <?= icon('download') ?> Export subscribed (CSV)
        </a>
    <?php endif; ?>
</form>

<div class="adm-split">
    <div class="adm-card">
        <div class="adm-card__head">
            <h2><?= number_format($total) ?> record<?= $total === 1 ? '' : 's' ?></h2>
            <?php if ($pages > 1): ?>
                <span class="adm-note">Page <?= (int) $page ?> of <?= (int) $pages ?></span>
            <?php endif; ?>
        </div>

        <?php if ($rows): ?>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Source</th>
                            <th>Signed up</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td>
                                <a class="adm-table__title" href="mailto:<?= e((string) $row['email']) ?>"><?= e((string) $row['email']) ?></a>
                                <?php if (!empty($row['name'])): ?>
                                    <span class="adm-table__sub"><?= e((string) $row['name']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="pill <?= (string) $row['status'] === 'subscribed' ? 'pill--green' : 'pill--slate' ?>">
                                    <?= e(ucfirst((string) $row['status'])) ?>
                                </span>
                            </td>
                            <td><span class="adm-note"><?= e((string) ($row['source'] ?: '—')) ?></span></td>
                            <td>
                                <?= e(nice_date((string) $row['created_at'])) ?>
                                <span class="adm-table__sub"><?= e(time_ago((string) $row['created_at'])) ?></span>
                            </td>
                            <td>
                                <div class="adm-table__actions">
                                    <form action="<?= e(url('/admin/subscribers/' . (int) $row['id'] . '/delete')) ?>" method="post"
                                          data-confirm="Delete <?= attr((string) $row['email']) ?> from the list?">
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
                <div class="adm-card__foot adm-row">
                    <?php if ($page > 1): ?>
                        <a class="btn btn--ghost btn--sm" href="<?= e($pageLink($page - 1)) ?>">Previous</a>
                    <?php endif; ?>
                    <span class="adm-note">Page <?= (int) $page ?> of <?= (int) $pages ?></span>
                    <?php if ($page < $pages): ?>
                        <a class="btn btn--ghost btn--sm" href="<?= e($pageLink($page + 1)) ?>">Next</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="adm-empty">
                <?= icon('mail') ?>
                <p>No subscribers match this view yet. The signup form sits in the footer of every page.</p>
            </div>
        <?php endif; ?>
    </div>

    <aside class="adm-sticky adm-gap">
        <div class="adm-card">
            <div class="adm-card__head"><h2>Where they signed up</h2></div>
            <div class="adm-card__body">
                <?php if ($sources): ?>
                    <div class="adm-bars">
                        <?php
                        $max = 1;
                        foreach ($sources as $s) { $max = max($max, (int) $s['c']); }
                        ?>
                        <?php foreach ($sources as $source): ?>
                            <div class="adm-bars__row">
                                <span><?= e((string) ($source['source'] ?: 'unknown')) ?></span>
                                <strong><?= (int) $source['c'] ?></strong>
                                <span class="adm-bars__track">
                                    <span class="adm-bars__fill" style="width:<?= (int) round((int) $source['c'] / $max * 100) ?>%"></span>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="adm-note">Nothing yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="adm-card">
            <div class="adm-card__head"><h2>Emailing this list</h2></div>
            <div class="adm-card__body">
                <p class="adm-note">
                    The site collects consent and handles unsubscribes; it does not send campaigns.
                    Export the CSV and load it into a mail tool that does — every message you send must
                    carry a working unsubscribe link and your postal address.
                </p>
                <p class="adm-note" style="margin-top:.7rem">
                    Export gives you subscribed addresses only. Never email anyone in the unsubscribed
                    list, and never buy a list and merge it in here.
                </p>
            </div>
        </div>
    </aside>
</div>
