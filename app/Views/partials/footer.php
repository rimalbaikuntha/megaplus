<?php

$company = (array) config('company');
$social = [
    'facebook'  => 'facebook',
    'instagram' => 'instagram',
    'tiktok'    => 'tiktok',
    'youtube'   => 'youtube',
    'linkedin'  => 'linkedin',
    'twitter'   => 'twitter',
];
?>
<footer class="site-footer">

    <div class="shell footer-top">
        <div class="footer-grid">

            <div class="footer-brand">
                <a class="logo" href="<?= e(url('/')) ?>">
                    <span class="logo__mark">
                        <svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <path d="M4 23.5L13 9l5 8 3-4.5 7 11z" fill="#E5AD4A"/>
                            <path d="M4 23.5L13 9l5 8z" fill="#fff" fill-opacity=".9"/>
                            <circle cx="23" cy="8" r="2.6" fill="#fff" fill-opacity=".85"/>
                        </svg>
                    </span>
                    <span>
                        <span class="logo__text">Mega Plus</span>
                        <span class="logo__tag">Tours &amp; Travels</span>
                    </span>
                </a>
                <p>
                    A travel company in Kathmandu planning domestic and international journeys
                    since <?= e((string) $company['founded']) ?> — honest pricing, real itineraries,
                    and consultants who answer the phone.
                </p>
                <div class="socials">
                    <?php foreach ($social as $key => $iconName):
                        $href = (string) ($company['social'][$key] ?? '');
                        if ($href === '') continue; ?>
                        <a class="social" href="<?= e($href) ?>" target="_blank" rel="noopener noreferrer"
                           aria-label="<?= e(ucfirst($key)) ?>"><?= icon($iconName) ?></a>
                    <?php endforeach; ?>
                </div>
                <div class="footer-badges">
                    <?php foreach ((array) ($company['memberships'] ?? []) as $badge): ?>
                        <span class="footer-badge"><?= e($badge) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="footer-col">
                <h4><?= e(__('footer.explore')) ?></h4>
                <ul class="footer-list">
                    <li><a href="<?= e(url('/destinations')) ?>"><?= e(__('nav.destinations')) ?></a></li>
                    <li><a href="<?= e(url('/packages')) ?>"><?= e(__('nav.packages')) ?></a></li>
                    <li><a href="<?= e(url('/experiences')) ?>"><?= e(__('nav.experiences')) ?></a></li>
                    <li><a href="<?= e(url('/offers')) ?>"><?= e(__('nav.offers')) ?></a></li>
                    <li><a href="<?= e(url('/packages?category=honeymoon')) ?>">Honeymoon packages</a></li>
                    <li><a href="<?= e(url('/packages?category=pilgrimage')) ?>">Pilgrimage tours</a></li>
                    <li><a href="<?= e(url('/blog')) ?>"><?= e(__('nav.blog')) ?></a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4><?= e(__('footer.services')) ?></h4>
                <ul class="footer-list">
                    <li><a href="<?= e(url('/flights')) ?>"><?= e(__('nav.flights')) ?></a></li>
                    <li><a href="<?= e(url('/hotels')) ?>"><?= e(__('nav.hotels')) ?></a></li>
                    <li><a href="<?= e(url('/visa-services')) ?>"><?= e(__('nav.visa')) ?></a></li>
                    <li><a href="<?= e(url('/visa-services/travel-insurance')) ?>">Travel insurance</a></li>
                    <li><a href="<?= e(url('/plan-your-trip')) ?>">Build your own trip</a></li>
                    <li><a href="<?= e(url('/packages?category=corporate')) ?>">Corporate &amp; MICE</a></li>
                    <li><a href="<?= e(url('/track-inquiry')) ?>"><?= e(__('nav.track')) ?></a></li>
                </ul>
            </div>

            <div class="footer-col footer-contact-col">
                <h4><?= e(__('footer.contact')) ?></h4>
                <div class="footer-contact">
                    <div>
                        <?= icon('map-pin') ?>
                        <span><?= e((string) $company['address']) ?><br><?= e((string) $company['city']) ?> <?= e((string) $company['postal_code']) ?>, <?= e((string) $company['country']) ?></span>
                    </div>
                    <div>
                        <?= icon('phone') ?>
                        <span>
                            <a href="<?= e(tel_link((string) $company['phone'])) ?>"><?= e((string) $company['phone']) ?></a><br>
                            <a href="<?= e(tel_link((string) $company['phone_alt'])) ?>"><?= e((string) $company['phone_alt']) ?></a>
                        </span>
                    </div>
                    <div>
                        <?= icon('mail') ?>
                        <span><a href="mailto:<?= e((string) $company['email']) ?>"><?= e((string) $company['email']) ?></a></span>
                    </div>
                    <div>
                        <?= icon('whatsapp') ?>
                        <span><a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= e(__('whatsapp.label')) ?></a></span>
                    </div>
                </div>

                <h4 class="mt-lg"><?= e(__('footer.hours')) ?></h4>
                <div class="footer-hours">
                    <?php foreach ((array) $company['hours'] as $days => $time): ?>
                        <div><span><?= e($days) ?></span><span><?= e($time) ?></span></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="shell footer-bottom">
        <div>
            &copy; <?= date('Y') ?> <?= e((string) $company['legal_name']) ?>. <?= e(__('footer.rights')) ?><br>
            <span class="small"><?= e((string) $company['license_no']) ?> &middot; PAN <?= e((string) $company['pan_no']) ?></span>
        </div>
        <nav aria-label="Legal">
            <a href="<?= e(url('/privacy-policy')) ?>"><?= e(__('footer.privacy')) ?></a>
            <a href="<?= e(url('/terms')) ?>"><?= e(__('footer.terms')) ?></a>
            <a href="<?= e(url('/sitemap.xml')) ?>"><?= e(__('footer.sitemap')) ?></a>
            <a href="<?= e(url('/admin')) ?>">Staff login</a>
        </nav>
    </div>
</footer>
