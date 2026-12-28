<?php
/**
 * Admin shell: sidebar, topbar, content.
 *
 * @var string      $content
 * @var string|null $title
 * @var bool|null   $bare     login and error screens render without the chrome
 */
use App\Core\Auth;
use App\Core\Flash;
use App\Core\Seo;
use App\Models\Inquiry;

$bare = (bool) ($bare ?? false);
$user = Auth::user();
$path = (string) ($GLOBALS['mp_path'] ?? '/admin');

$newInquiries = 0;
if (!$bare && Auth::can('inquiries')) {
    $counts = Inquiry::statusCounts();
    $newInquiries = (int) ($counts['new'] ?? 0);
}

/** Sidebar link, active when the current path starts with it. */
$link = static function (string $href, string $icon, string $label, int $badge = 0) use ($path): string {
    $target = rtrim($href, '/');
    $active = $path === $target || ($target !== '/admin' && str_starts_with($path, $target . '/'));
    return sprintf(
        '<a href="%s" class="%s">%s<span>%s</span>%s</a>',
        e(url($href)),
        $active ? 'is-active' : '',
        icon($icon),
        e($label),
        $badge > 0 ? '<em class="adm-nav__count">' . $badge . '</em>' : ''
    );
};

$initials = '';
foreach (preg_split('/\s+/', (string) ($user['name'] ?? 'Staff')) ?: [] as $word) {
    if ($word !== '') {
        $initials .= mb_strtoupper(mb_substr($word, 0, 1));
    }
}
$initials = mb_substr($initials, 0, 2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e(($title ?? Seo::title()) . ' — ' . config('app.name') . ' admin') ?></title>
    <meta name="theme-color" content="#0C2135">
    <link rel="icon" href="<?= e(url('/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= e(asset('/assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('/assets/css/admin.css')) ?>">
</head>
<body class="admin<?= $bare ? ' admin--bare' : '' ?>">

<?php if ($bare): ?>
    <?= $content ?>
<?php else: ?>
<div class="adm">

    <!-- ------------------------------------------------------- sidebar -->
    <aside class="adm-side" data-side>
        <a class="adm-side__brand" href="<?= e(url('/admin')) ?>">
            <img src="<?= e(url('/assets/img/brand/logo-mark.png')) ?>" alt="" width="34" height="34">
            <span>
                <b><?= e(config('app.short_name', 'Mega Plus')) ?></b>
                <span>Dashboard</span>
            </span>
        </a>

        <nav class="adm-nav">
            <?= $link('/admin', 'grid', 'Overview') ?>
            <?php if (Auth::can('inquiries')): ?>
                <?= $link('/admin/inquiries', 'inbox', 'Inquiries', $newInquiries) ?>
            <?php endif; ?>
            <?php if (Auth::can('analytics')): ?>
                <?= $link('/admin/analytics', 'chart', 'Analytics') ?>
            <?php endif; ?>

            <p class="adm-nav__title">Catalogue</p>
            <?php if (Auth::can('destinations')): ?><?= $link('/admin/destinations', 'map-pin', 'Destinations') ?><?php endif; ?>
            <?php if (Auth::can('packages')): ?><?= $link('/admin/packages', 'compass', 'Packages') ?><?php endif; ?>
            <?php if (Auth::can('experiences')): ?><?= $link('/admin/experiences', 'sparkles', 'Experiences') ?><?php endif; ?>

            <p class="adm-nav__title">Content</p>
            <?php if (Auth::can('blog')): ?><?= $link('/admin/blog', 'file-text', 'Blog') ?><?php endif; ?>
            <?php if (Auth::can('testimonials')): ?><?= $link('/admin/testimonials', 'star', 'Testimonials') ?><?php endif; ?>
            <?php if (Auth::can('banners')): ?><?= $link('/admin/banners', 'image', 'Banners') ?><?php endif; ?>
            <?php if (Auth::can('media')): ?><?= $link('/admin/media', 'upload', 'Media') ?><?php endif; ?>

            <p class="adm-nav__title">Audience</p>
            <?php if (Auth::can('subscribers')): ?><?= $link('/admin/subscribers', 'mail', 'Subscribers') ?><?php endif; ?>

            <?php if (Auth::isAdmin()): ?>
                <p class="adm-nav__title">Administration</p>
                <?= $link('/admin/staff', 'users', 'Staff accounts') ?>
                <?= $link('/admin/settings', 'settings', 'Settings') ?>
            <?php endif; ?>
        </nav>

        <div class="adm-side__foot">
            <a href="<?= e(url('/')) ?>" target="_blank" rel="noopener"><?= icon('external') ?> View the website</a><br>
            <span>v1.0 &middot; <?= e(ucfirst((string) config('app.env'))) ?></span>
        </div>
    </aside>

    <!-- ---------------------------------------------------------- main -->
    <div class="adm-main">
        <header class="adm-top">
            <button class="adm-burger" type="button" data-side-toggle aria-label="Toggle navigation" aria-expanded="false">
                <?= icon('menu') ?>
            </button>
            <h1><?= e($title ?? 'Dashboard') ?></h1>

            <div class="adm-top__right">
                <a class="btn btn--ghost btn--sm" href="<?= e(url('/')) ?>" target="_blank" rel="noopener">
                    <?= icon('external') ?> Site
                </a>
                <a class="adm-user" href="<?= e(url('/admin/account')) ?>">
                    <span>
                        <?= e((string) ($user['name'] ?? 'Staff')) ?>
                        <span class="adm-user__role"><?= e(Auth::roleLabel()) ?></span>
                    </span>
                    <span class="adm-user__avatar"><?= e($initials) ?></span>
                </a>
                <form action="<?= e(url('/admin/logout')) ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="adm-iconbtn" type="submit" title="Sign out" aria-label="Sign out"><?= icon('logout') ?></button>
                </form>
            </div>
        </header>

        <main class="adm-body">
            <?php foreach (Flash::pull() as $flash): ?>
                <div class="alert alert--<?= e($flash['type'] === 'error' ? 'error' : ($flash['type'] === 'info' ? 'info' : 'success')) ?>">
                    <?= icon($flash['type'] === 'error' ? 'alert' : 'check') ?>
                    <span><?= e($flash['message']) ?></span>
                </div>
            <?php endforeach; ?>

            <?= $content ?>
        </main>
    </div>
</div>
<?php endif; ?>

<script src="<?= e(asset('/assets/js/admin.js')) ?>" defer></script>
</body>
</html>
