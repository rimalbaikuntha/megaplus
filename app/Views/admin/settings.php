<?php
/**
 * @var array  $groups
 * @var array  $values
 * @var array  $rates
 * @var string $base
 * @var array  $company
 * @var string $driver
 * @var string $env
 */
$val = static fn (string $key, string $default = ''): string
    => array_key_exists($key, $values) ? (string) $values[$key] : $default;
?>

<form class="adm-split" action="<?= e(url('/admin/settings')) ?>" method="post">
    <?= csrf_field() ?>

    <div class="adm-gap">
        <?php foreach ($groups as $group => $fields): ?>
            <div class="adm-card">
                <div class="adm-card__head"><h2><?= e((string) $group) ?></h2></div>
                <div class="adm-card__body">
                    <?php foreach ($fields as $key => $meta): ?>
                        <div class="field" style="margin-bottom:1.1rem">
                            <?php if ((string) $meta['type'] === 'bool'): ?>
                                <label class="check">
                                    <input type="checkbox" name="<?= e((string) $key) ?>" value="1"
                                           <?= $val($key, (string) ($meta['default'] ?? '0')) === '1' ? 'checked' : '' ?>>
                                    <span><?= e((string) $meta['label']) ?></span>
                                </label>
                            <?php else: ?>
                                <label class="field__label" for="s-<?= e((string) $key) ?>"><?= e((string) $meta['label']) ?></label>
                                <input class="input"
                                       type="<?= e((string) $meta['type'] === 'email' ? 'email' : ((string) $meta['type'] === 'url' ? 'url' : 'text')) ?>"
                                       id="s-<?= e((string) $key) ?>" name="<?= e((string) $key) ?>"
                                       value="<?= e($val($key)) ?>">
                            <?php endif; ?>
                            <?php if (!empty($meta['hint'])): ?>
                                <p class="adm-note"><?= e((string) $meta['hint']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="adm-card">
            <div class="adm-card__head"><h2>Currency display rates</h2></div>
            <div class="adm-card__body">
                <p class="adm-note" style="margin-bottom:1rem">
                    Every price is stored in <?= e($base) ?>. These rates are used to <em>show</em> an
                    approximate figure in other currencies — the site says so next to the switcher, and no
                    one is ever charged in them. Update them when they drift; nothing here calls a live
                    rates feed.
                </p>
                <div class="adm-grid">
                    <?php foreach ($rates as $code => $meta): ?>
                        <?php if ((string) $code === $base) { continue; } ?>
                        <div class="field">
                            <label class="field__label" for="r-<?= e((string) $code) ?>">
                                1 <?= e($base) ?> = ? <?= e((string) $code) ?>
                                <span class="adm-note">(<?= e((string) ($meta['label'] ?? $code)) ?>)</span>
                            </label>
                            <input class="input" type="text" inputmode="decimal"
                                   id="r-<?= e((string) $code) ?>" name="rate_<?= e((string) $code) ?>"
                                   value="<?= e((string) ($meta['rate'] ?? '')) ?>">
                            <p class="adm-note">
                                Rs. 100,000 shows as <?= e(money(100000.0, (string) $code)) ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="adm-card__foot adm-row">
                <button class="btn btn--ocean btn--sm" type="submit"><?= icon('check') ?> Save settings</button>
                <span class="adm-note">Changes take effect on the next page load.</span>
            </div>
        </div>
    </div>

    <aside class="adm-sticky adm-gap">
        <div class="adm-card">
            <div class="adm-card__head"><h2>Edited in the code</h2></div>
            <div class="adm-card__body">
                <p class="adm-note">
                    Contact details, opening hours, social links and licence numbers live in one marked
                    block at the top of <code>app/config.php</code>. They are not in the database on
                    purpose: they belong with the deployment, and keeping one copy means the footer,
                    schema markup, WhatsApp button and email signatures can never disagree.
                </p>
                <dl class="kv" style="margin-top:.9rem">
                    <div class="kv__row"><dt>Phone</dt><dd><?= e((string) ($company['phone'] ?? '')) ?></dd></div>
                    <div class="kv__row"><dt>Email</dt><dd><?= e((string) ($company['email'] ?? '')) ?></dd></div>
                    <div class="kv__row"><dt>WhatsApp</dt><dd><?= e((string) ($company['whatsapp'] ?? '')) ?></dd></div>
                    <div class="kv__row"><dt>Address</dt><dd><?= e(trim((string) ($company['address'] ?? '') . ', ' . (string) ($company['city'] ?? ''), ', ')) ?></dd></div>
                </dl>
                <p class="adm-note" style="margin-top:.6rem">
                    These are placeholders until someone replaces them.
                </p>
            </div>
        </div>

        <div class="adm-card">
            <div class="adm-card__head"><h2>This installation</h2></div>
            <div class="adm-card__body">
                <dl class="kv">
                    <div class="kv__row"><dt>Environment</dt><dd><?= e(ucfirst($env)) ?></dd></div>
                    <div class="kv__row"><dt>Database</dt><dd><?= e(strtoupper($driver)) ?></dd></div>
                    <div class="kv__row"><dt>PHP</dt><dd><?= e(PHP_VERSION) ?></dd></div>
                    <div class="kv__row"><dt>Email</dt><dd><?= config('mail.enabled') ? 'Sending' : 'Logging only' ?></dd></div>
                </dl>
                <?php if ($env !== 'production'): ?>
                    <p class="adm-note" style="margin-top:.7rem">
                        Not in production mode, so <code>robots.txt</code> asks search engines to stay away.
                        Set <code>APP_ENV=production</code> in <code>.env</code> when you go live.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </aside>
</form>
