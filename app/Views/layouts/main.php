<?php

use App\Core\Lang;
use App\Core\Money;
use App\Core\Seo;

/** @var string $content */
$locale = Lang::locale();
$ga     = (string) config('seo.google_analytics');
$verify = (string) config('seo.google_site_verify');
?>
<!DOCTYPE html>
<html lang="<?= e($locale === 'ne' ? 'ne-NP' : 'en') ?>" dir="<?= e(Lang::direction()) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e(Seo::title()) ?></title>
<meta name="description" content="<?= e(Seo::description()) ?>">
<meta name="robots" content="<?= e(Seo::robots()) ?>">
<link rel="canonical" href="<?= e(Seo::canonical()) ?>">
<meta name="theme-color" content="#102A43">
<meta name="format-detection" content="telephone=no">
<meta name="author" content="<?= e((string) config('app.name')) ?>">
<?php if ($verify !== ''): ?>
<meta name="google-site-verification" content="<?= e($verify) ?>">
<?php endif; ?>

<!-- Open Graph -->
<meta property="og:type" content="<?= e(Seo::type()) ?>">
<meta property="og:site_name" content="<?= e((string) config('app.name')) ?>">
<meta property="og:title" content="<?= e(Seo::title()) ?>">
<meta property="og:description" content="<?= e(Seo::description()) ?>">
<meta property="og:url" content="<?= e(Seo::canonical()) ?>">
<meta property="og:image" content="<?= e(Seo::image()) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="<?= e($locale === 'ne' ? 'ne_NP' : 'en_US') ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="<?= e((string) config('seo.twitter_handle')) ?>">
<meta name="twitter:title" content="<?= e(Seo::title()) ?>">
<meta name="twitter:description" content="<?= e(Seo::description()) ?>">
<meta name="twitter:image" content="<?= e(Seo::image()) ?>">

<!-- icons -->
<link rel="icon" href="<?= e(url('/favicon.svg')) ?>" type="image/svg+xml">
<link rel="alternate icon" href="<?= e(url('/favicon.ico')) ?>">
<link rel="apple-touch-icon" href="<?= e(url('/assets/img/brand/apple-touch-icon.png')) ?>">
<link rel="manifest" href="<?= e(url('/site.webmanifest')) ?>">

<!-- language alternates -->
<?php foreach ((array) config('locales') as $code => $meta):
    $query = $_GET; $query['lang'] = $code; ?>
<link rel="alternate" hreflang="<?= e($code === 'ne' ? 'ne-NP' : 'en') ?>" href="<?= e(absolute_url(($GLOBALS['mp_path'] ?? '/') . '?' . http_build_query($query))) ?>">
<?php endforeach; ?>

<!-- fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"></noscript>

<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<?= \App\Core\View::section('head') ?>

<!-- structured data -->
<?= Seo::renderJsonLd() ?>

<?php if ($ga !== ''): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '<?= e($ga) ?>', { anonymize_ip: true });
</script>
<?php endif; ?>
</head>
<body class="<?= e($bodyClass ?? '') ?>">

<a class="skip-link" href="#main">Skip to content</a>

<?= partial('partials/announcement') ?>
<?= partial('partials/header') ?>
<?= partial('partials/mobile-nav') ?>

<main id="main">
<?php if (\App\Core\Flash::any()): ?>
    <div class="shell" style="padding-top:1.2rem">
        <?= partial('partials/flash') ?>
    </div>
<?php endif; ?>
<?= $content ?>
</main>

<?= partial('partials/footer') ?>
<?= partial('partials/dock') ?>

<button class="to-top" data-to-top type="button" aria-label="Back to top"><?= icon('arrow-up') ?></button>

<script>
    window.MP_CURRENCY = <?= Money::clientRates() ?>;
</script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
<?= \App\Core\View::section('scripts') ?>
</body>
</html>
