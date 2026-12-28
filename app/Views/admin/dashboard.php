<?php
/**
 * @var array      $statusCounts
 * @var array      $typeCounts
 * @var int        $openCount
 * @var int        $week
 * @var int|null   $weekChange
 * @var array      $daily
 * @var array      $recent
 * @var array      $needsAction
 * @var array      $analytics
 * @var array      $topPages
 * @var array      $activity
 * @var array      $catalogue
 * @var array      $topPackages
 * @var array      $expiring
 */
use App\Core\Auth;
use App\Models\Inquiry;

$peak = max(1, max($daily ?: [1]));
?>

<!-- ------------------------------------------------------------- tiles -->
<div class="adm-stats">
    <div class="adm-stat adm-stat--gold">
        <span class="adm-stat__icon"><?= icon('inbox') ?></span>
        <p class="adm-stat__label">Open inquiries</p>
        <p class="adm-stat__value"><?= (int) $openCount ?></p>
        <p class="adm-stat__note">
            <?= (int) ($statusCounts['new'] ?? 0) ?> new, <?= (int) ($statusCounts['in_progress'] ?? 0) ?> in progress
        </p>
    </div>

    <div class="adm-stat">
        <span class="adm-stat__icon"><?= icon('mail') ?></span>
        <p class="adm-stat__label">Last 7 days</p>
        <p class="adm-stat__value"><?= (int) $week ?></p>
        <p class="adm-stat__note">
            <?php if ($weekChange === null): ?>
                No comparison period yet
            <?php else: ?>
                <span class="adm-trend adm-trend--<?= $weekChange >= 0 ? 'up' : 'down' ?>">
                    <?= $weekChange >= 0 ? '+' : '' ?><?= (int) $weekChange ?>%
                </span>
                on the week before
            <?php endif; ?>
        </p>
    </div>

    <div class="adm-stat adm-stat--green">
        <span class="adm-stat__icon"><?= icon('check') ?></span>
        <p class="adm-stat__label">Confirmed</p>
        <p class="adm-stat__value"><?= (int) ($statusCounts['confirmed'] ?? 0) ?></p>
        <p class="adm-stat__note"><?= (int) ($statusCounts['quoted'] ?? 0) ?> awaiting a decision</p>
    </div>

    <div class="adm-stat">
        <span class="adm-stat__icon"><?= icon('eye') ?></span>
        <p class="adm-stat__label">Page views (30 days)</p>
        <p class="adm-stat__value"><?= e(compact_number((int) $analytics['views'])) ?></p>
        <p class="adm-stat__note"><?= e(compact_number((int) $analytics['visitors'])) ?> visitors · <?= (int) $analytics['today'] ?> today</p>
    </div>
</div>

<div class="adm-split" style="margin-top:1.4rem">
    <div class="adm-gap">

        <!-- ------------------------------------------------- chart -->
        <div class="adm-card">
            <div class="adm-card__head">
                <h2>Inquiries, last 30 days</h2>
                <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/inquiries')) ?>">Open the pipeline</a>
            </div>
            <div class="adm-card__body">
                <div class="adm-chart">
                    <?php foreach ($daily as $day => $count): ?>
                        <span class="adm-chart__bar"
                              data-value="<?= (int) $count ?>"
                              style="height:<?= max(2, (int) round(($count / $peak) * 100)) ?>%"
                              title="<?= e(nice_date($day)) ?>: <?= (int) $count ?>"></span>
                    <?php endforeach; ?>
                </div>
                <div class="adm-chart__axis">
                    <span><?= e(nice_date((string) array_key_first($daily), 'j M')) ?></span>
                    <span>Peak <?= (int) $peak ?> in a day</span>
                    <span>Today</span>
                </div>
            </div>
        </div>

        <!-- --------------------------------------- needs attention -->
        <div class="adm-card">
            <div class="adm-card__head">
                <h2>Waiting on a first reply</h2>
                <span class="pill pill--<?= $needsAction ? 'amber' : 'green' ?>">
                    <?= $needsAction ? count($needsAction) . ' waiting' : 'All clear' ?>
                </span>
            </div>

            <?php if (!$needsAction): ?>
                <div class="adm-card__body adm-empty">
                    <?= icon('check') ?>
                    <p>Nothing is sitting unanswered. Good.</p>
                </div>
            <?php else: ?>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Reference</th><th>Who</th><th>About</th><th>Received</th><th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($needsAction as $item): ?>
                                <tr>
                                    <td><code style="font-size:.8rem"><?= e((string) $item['reference']) ?></code></td>
                                    <td>
                                        <span class="adm-table__title"><?= e((string) $item['name']) ?></span>
                                        <span class="adm-table__sub"><?= e((string) $item['email']) ?></span>
                                    </td>
                                    <td>
                                        <span class="pill pill--plain pill--slate"><?= e(Inquiry::typeLabel((string) $item['type'])) ?></span>
                                        <span class="adm-table__sub"><?= e(excerpt((string) $item['subject'], 40)) ?></span>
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
            <?php endif; ?>
        </div>

        <!-- ------------------------------------------ recent inquiries -->
        <div class="adm-card">
            <div class="adm-card__head">
                <h2>Latest inquiries</h2>
                <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/inquiries')) ?>">See all</a>
            </div>
            <?php if (!$recent): ?>
                <div class="adm-card__body adm-empty">
                    <?= icon('inbox') ?>
                    <p>No inquiries yet. They will appear here the moment one arrives.</p>
                </div>
            <?php else: ?>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr><th>Reference</th><th>Who</th><th>Type</th><th>Status</th><th>When</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent as $item): ?>
                                <tr>
                                    <td><code style="font-size:.8rem"><?= e((string) $item['reference']) ?></code></td>
                                    <td>
                                        <span class="adm-table__title"><?= e((string) $item['name']) ?></span>
                                        <span class="adm-table__sub"><?= e((string) ($item['phone'] ?: $item['email'])) ?></span>
                                    </td>
                                    <td class="adm-table__sub"><?= e(Inquiry::typeLabel((string) $item['type'])) ?></td>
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
            <?php endif; ?>
        </div>
    </div>

    <!-- ------------------------------------------------------ sidebar -->
    <div class="adm-gap">

        <?php if ($expiring): ?>
            <div class="adm-card">
                <div class="adm-card__head"><h2>Offers ending soon</h2></div>
                <div class="adm-card__body adm-gap" style="gap:.7rem">
                    <?php foreach ($expiring as $offer): ?>
                        <div class="adm-row" style="justify-content:space-between">
                            <a href="<?= e(url('/admin/packages/' . $offer['id'] . '/edit')) ?>" style="font-weight:600;font-size:.88rem">
                                <?= e(excerpt((string) $offer['title'], 34)) ?>
                            </a>
                            <span class="pill pill--amber"><?= e(nice_date((string) $offer['valid_until'], 'j M')) ?></span>
                        </div>
                    <?php endforeach; ?>
                    <p class="adm-note">An expired offer stops showing on the site by itself, but the discount stays on the record until you clear it.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="adm-card">
            <div class="adm-card__head"><h2>Catalogue</h2></div>
            <div class="adm-card__body">
                <dl class="kv">
                    <div class="kv__row"><dt>Destinations live</dt><dd><?= (int) $catalogue['destinations'] ?></dd></div>
                    <div class="kv__row"><dt>Packages live</dt><dd><?= (int) $catalogue['packages'] ?></dd></div>
                    <div class="kv__row"><dt>Articles live</dt><dd><?= (int) $catalogue['posts'] ?></dd></div>
                    <div class="kv__row"><dt>Drafts waiting</dt><dd><?= (int) $catalogue['drafts'] ?></dd></div>
                    <div class="kv__row"><dt>Reviews to approve</dt><dd><?= (int) $catalogue['pending'] ?></dd></div>
                    <div class="kv__row"><dt>Newsletter list</dt><dd><?= (int) $catalogue['subscribers'] ?></dd></div>
                </dl>
            </div>
        </div>

        <?php if ($typeCounts): ?>
            <div class="adm-card">
                <div class="adm-card__head"><h2>What people ask for</h2></div>
                <div class="adm-card__body adm-bars">
                    <?php $maxType = max(1, max($typeCounts)); ?>
                    <?php foreach ($typeCounts as $type => $count): ?>
                        <div>
                            <div class="adm-bars__row">
                                <span><?= e(Inquiry::typeLabel((string) $type)) ?></span>
                                <b><?= (int) $count ?></b>
                            </div>
                            <div class="adm-bars__track">
                                <div class="adm-bars__fill" style="width:<?= (int) round(($count / $maxType) * 100) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($topPackages): ?>
            <div class="adm-card">
                <div class="adm-card__head"><h2>Most viewed trips</h2></div>
                <div class="adm-card__body adm-gap" style="gap:.6rem">
                    <?php foreach ($topPackages as $package): ?>
                        <div class="adm-row" style="justify-content:space-between">
                            <a href="<?= e(url('/admin/packages/' . $package['id'] . '/edit')) ?>" style="font-size:.88rem">
                                <?= e(excerpt((string) $package['title'], 32)) ?>
                            </a>
                            <span class="adm-note"><?= e(compact_number((int) $package['views'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($topPages): ?>
            <div class="adm-card">
                <div class="adm-card__head">
                    <h2>Busiest pages</h2>
                    <?php if (Auth::can('analytics')): ?>
                        <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/analytics')) ?>">More</a>
                    <?php endif; ?>
                </div>
                <div class="adm-card__body adm-gap" style="gap:.5rem">
                    <?php foreach ($topPages as $page): ?>
                        <div class="adm-row" style="justify-content:space-between">
                            <code style="font-size:.78rem"><?= e(excerpt((string) $page['path'], 30)) ?></code>
                            <span class="adm-note"><?= e(compact_number((int) $page['views'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($activity): ?>
            <div class="adm-card">
                <div class="adm-card__head"><h2>Recent activity</h2></div>
                <div class="adm-card__body adm-gap" style="gap:.6rem">
                    <?php foreach ($activity as $entry): ?>
                        <div>
                            <div style="font-size:.85rem"><?= e((string) $entry['action']) ?>
                                <span class="adm-note">· <?= e((string) ($entry['user_name'] ?? 'system')) ?></span>
                            </div>
                            <div class="adm-note"><?= e(excerpt((string) $entry['detail'], 54)) ?> · <?= e(time_ago((string) $entry['created_at'])) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
