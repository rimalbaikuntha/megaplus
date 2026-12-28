<?php
use App\Models\Banner;
use App\Models\Setting;

if (!Setting::bool('announcement_enabled', true)) { return; }
$banner = Banner::announcement();
if (!$banner) { return; }
?>
<div class="announce" data-announce="<?= e((string) $banner['id']) ?>">
    <div class="announce__inner">
        <?= icon('sparkles') ?>
        <span><?= e((string) $banner['title']) ?></span>
        <?php if (!empty($banner['link_url'])): ?>
            <a href="<?= e(url((string) $banner['link_url'])) ?>"><?= e((string) ($banner['link_text'] ?: 'Learn more')) ?></a>
        <?php endif; ?>
    </div>
    <button class="announce__close" type="button" aria-label="Dismiss"><?= icon('close') ?></button>
</div>
