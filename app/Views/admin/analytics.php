<?php
/**
 * @var int      $days
 * @var array    $ranges
 * @var array    $totals
 * @var float|null $change
 * @var array    $series
 * @var array    $topPages
 * @var array    $devices
 * @var array    $referrers
 * @var int      $inquiries
 * @var float|null $conversion
 * @var array    $byType
 * @var array    $topPackages
 * @var array    $topDestinations
 * @var array    $topPosts
 * @var string   $firstView
 */
use App\Models\Inquiry;

$maxDay = 1;
foreach ($series as $count) { $maxDay = max($maxDay, (int) $count); }
$deviceTotal = array_sum($devices) ?: 1;
?>

<div class="adm-toolbar">
    <?php foreach ($ranges as $value => $label): ?>
        <a class="btn btn--sm <?= $days === (int) $value ? 'btn--ocean' : 'btn--ghost' ?>"
           href="<?= e(url('/admin/analytics?days=' . (int) $value)) ?>"><?= e((string) $label) ?></a>
    <?php endforeach; ?>
    <span class="adm-toolbar__spacer"></span>
    <span class="adm-note">
        Counted on this server<?= $firstView !== '' ? ', since ' . e(nice_date($firstView)) : '' ?>.
    </span>
</div>

<div class="adm-stats">
    <div class="adm-stat">
        <div class="adm-stat__icon"><?= icon('eye') ?></div>
        <span class="adm-stat__label">Page views</span>
        <span class="adm-stat__value"><?= number_format((int) $totals['views']) ?></span>
        <span class="adm-stat__note">
            <?php if ($change === null): ?>
                No earlier period to compare with
            <?php else: ?>
                <span class="adm-trend adm-trend--<?= $change >= 0 ? 'up' : 'down' ?>">
                    <?= $change >= 0 ? '+' : '' ?><?= (int) $change ?>%
                </span>
                vs the <?= (int) $days ?> days before
            <?php endif; ?>
        </span>
    </div>
    <div class="adm-stat adm-stat--gold">
        <div class="adm-stat__icon"><?= icon('users') ?></div>
        <span class="adm-stat__label">Visitors</span>
        <span class="adm-stat__value"><?= number_format((int) $totals['visitors']) ?></span>
        <span class="adm-stat__note">Counted once a day each, approximately</span>
    </div>
    <div class="adm-stat adm-stat--green">
        <div class="adm-stat__icon"><?= icon('inbox') ?></div>
        <span class="adm-stat__label">Inquiries</span>
        <span class="adm-stat__value"><?= number_format($inquiries) ?></span>
        <span class="adm-stat__note">
            <?= $conversion === null ? 'Needs traffic to compare' : e((string) $conversion) . '% of visitors asked for something' ?>
        </span>
    </div>
    <div class="adm-stat">
        <div class="adm-stat__icon"><?= icon('clock') ?></div>
        <span class="adm-stat__label">Today</span>
        <span class="adm-stat__value"><?= number_format((int) $totals['today']) ?></span>
        <span class="adm-stat__note">Views since midnight</span>
    </div>
</div>

<div class="adm-card" style="margin-top:1.2rem">
    <div class="adm-card__head">
        <h2>Daily page views</h2>
        <span class="adm-note">Peak <?= number_format($maxDay) ?> in a day</span>
    </div>
    <div class="adm-card__body">
        <div class="adm-chart">
            <?php foreach ($series as $date => $count): ?>
                <span class="adm-chart__bar" data-value="<?= (int) $count ?>"
                      style="height:<?= max(2, (int) round((int) $count / $maxDay * 100)) ?>%"
                      title="<?= e(nice_date((string) $date)) ?>: <?= (int) $count ?> views"></span>
            <?php endforeach; ?>
        </div>
        <div class="adm-chart__axis">
            <span><?= e(nice_date((string) array_key_first($series))) ?></span>
            <span><?= e(nice_date((string) array_key_last($series))) ?></span>
        </div>
    </div>
</div>

<div class="adm-split" style="margin-top:1.2rem">
    <div class="adm-card">
        <div class="adm-card__head"><h2>Most-visited pages</h2></div>
        <?php if ($topPages): ?>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead><tr><th>Path</th><th class="num">Views</th><th class="num">Share</th></tr></thead>
                    <tbody>
                    <?php foreach ($topPages as $row): ?>
                        <tr>
                            <td>
                                <a class="adm-table__title" href="<?= e(url((string) $row['path'])) ?>" target="_blank" rel="noopener">
                                    <?= e((string) $row['path']) ?>
                                </a>
                            </td>
                            <td class="num"><?= number_format((int) $row['views']) ?></td>
                            <td class="num"><?= (int) $totals['views'] > 0 ? round((int) $row['views'] / (int) $totals['views'] * 100) : 0 ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="adm-empty"><?= icon('chart') ?><p>No traffic recorded in this period yet.</p></div>
        <?php endif; ?>
    </div>

    <aside class="adm-gap">
        <div class="adm-card">
            <div class="adm-card__head"><h2>Devices</h2></div>
            <div class="adm-card__body">
                <div class="adm-bars">
                    <?php foreach ($devices as $device => $count): ?>
                        <div class="adm-bars__row">
                            <span><?= e(ucfirst((string) $device)) ?></span>
                            <strong><?= (int) round((int) $count / $deviceTotal * 100) ?>%</strong>
                            <span class="adm-bars__track">
                                <span class="adm-bars__fill" style="width:<?= (int) round((int) $count / $deviceTotal * 100) ?>%"></span>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p class="adm-note" style="margin-top:.8rem">
                    Most travel research in Nepal happens on a phone. Check anything you change on a
                    narrow screen first.
                </p>
            </div>
        </div>

        <div class="adm-card">
            <div class="adm-card__head"><h2>Where visitors came from</h2></div>
            <div class="adm-card__body">
                <?php if ($referrers): ?>
                    <dl class="kv">
                        <?php foreach ($referrers as $host => $count): ?>
                            <div class="kv__row"><dt><?= e((string) $host) ?></dt><dd><?= (int) $count ?></dd></div>
                        <?php endforeach; ?>
                    </dl>
                    <p class="adm-note" style="margin-top:.7rem">
                        Visitors with no referrer — typed the address, a bookmark, or a link in a chat app —
                        are not listed.
                    </p>
                <?php else: ?>
                    <p class="adm-note">Nothing recorded yet. Referrers appear once people arrive from other sites.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="adm-card">
            <div class="adm-card__head"><h2>Inquiries by type</h2></div>
            <div class="adm-card__body">
                <?php if ($byType): ?>
                    <dl class="kv">
                        <?php foreach ($byType as $row): ?>
                            <div class="kv__row">
                                <dt><?= e(Inquiry::typeLabel((string) $row['type'])) ?></dt>
                                <dd><?= (int) $row['c'] ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                <?php else: ?>
                    <p class="adm-note">No inquiries in this period.</p>
                <?php endif; ?>
            </div>
        </div>
    </aside>
</div>

<div class="adm-split" style="margin-top:1.2rem">
    <div class="adm-card">
        <div class="adm-card__head"><h2>Most-viewed packages</h2></div>
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead><tr><th>Package</th><th class="num">Views</th><th class="num">From</th></tr></thead>
                <tbody>
                <?php foreach ($topPackages as $row): ?>
                    <tr>
                        <td>
                            <a class="adm-table__title" href="<?= e(url('/admin/packages/' . (int) $row['id'] . '/edit')) ?>">
                                <?= e((string) $row['title']) ?>
                            </a>
                            <span class="adm-table__sub"><?= e((string) $row['duration_days']) ?> days &middot; <?= e((string) $row['category']) ?></span>
                        </td>
                        <td class="num"><?= number_format((int) $row['views']) ?></td>
                        <td class="num"><?= e(money((float) $row['price'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="adm-card__foot">
            <p class="adm-note">
                Counted from detail-page visits since launch, not just this period. A package with
                plenty of views and no inquiries usually needs a clearer price or a better photo.
            </p>
        </div>
    </div>

    <aside class="adm-gap">
        <div class="adm-card">
            <div class="adm-card__head"><h2>Most-viewed destinations</h2></div>
            <div class="adm-card__body">
                <dl class="kv">
                    <?php foreach ($topDestinations as $row): ?>
                        <div class="kv__row">
                            <dt><a href="<?= e(url('/admin/destinations/' . (int) $row['id'] . '/edit')) ?>"><?= e((string) $row['name']) ?></a></dt>
                            <dd><?= number_format((int) $row['views']) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>
        </div>

        <div class="adm-card">
            <div class="adm-card__head"><h2>Most-read posts</h2></div>
            <div class="adm-card__body">
                <?php if ($topPosts): ?>
                    <dl class="kv">
                        <?php foreach ($topPosts as $row): ?>
                            <div class="kv__row">
                                <dt><a href="<?= e(url('/admin/blog/' . (int) $row['id'] . '/edit')) ?>"><?= e(excerpt((string) $row['title'], 44)) ?></a></dt>
                                <dd><?= number_format((int) $row['views']) ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                <?php else: ?>
                    <p class="adm-note">Nothing published yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </aside>
</div>
