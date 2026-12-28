<?php
/**
 * Minimal layout for the printable itinerary sheet. No header, no footer,
 * no JavaScript beyond a print trigger — this exists to become a PDF.
 *
 * @var string $content
 */
use App\Core\Seo;
?>
<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::locale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(Seo::title()) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="<?= e(url('/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= e(asset('/assets/css/style.css')) ?>">
    <style>
        body { background: #fff; }
        .sheet { max-width: 820px; margin: 0 auto; padding: 2.5rem 1.5rem 4rem; }
        .sheet__bar {
            display: flex; flex-wrap: wrap; gap: .6rem; align-items: center; justify-content: space-between;
            padding-bottom: 1.4rem; margin-bottom: 2rem; border-bottom: 2px solid var(--navy-700);
        }
        @media print {
            .sheet { max-width: none; padding: 0; }
            .sheet__bar { border-bottom-width: 1.5px; }
        }
    </style>
</head>
<body>
    <main class="sheet"><?= $content ?></main>

    <script>
        // Offer the print dialog straight away when arriving with ?print=1
        if (new URLSearchParams(location.search).get('print') === '1') {
            window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 350); });
        }
        document.addEventListener('click', function (e) {
            if (e.target.closest('[data-print]')) { e.preventDefault(); window.print(); }
        });
    </script>
</body>
</html>
