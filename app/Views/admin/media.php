<?php
/**
 * @var array $uploads
 * @var array $shipped
 * @var int   $bytes
 * @var int   $maxBytes
 * @var bool   $writable
 * @var string $driver
 */
$size = static function (int $b): string {
    if ($b >= 1048576) { return round($b / 1048576, 1) . ' MB'; }
    if ($b >= 1024)    { return round($b / 1024) . ' KB'; }
    return $b . ' B';
};
$shippedCount = 0;
foreach ($shipped as $group) { $shippedCount += count($group['items']); }
?>

<?php if (!$writable): ?>
    <div class="alert alert--error">
        <?= icon('alert') ?>
        <span>
            <?php if ($driver === 'database'): ?>
                The <code>media</code> table is missing, so nothing can be saved. Run the installer
                against this database, or import the schema file, and reload.
            <?php else: ?>
                The uploads folder is not writable, so nothing can be saved. On cPanel set
                <code>public/uploads</code> to permissions 755 and make sure it is owned by the web user.
            <?php endif; ?>
        </span>
    </div>
<?php endif; ?>

<div class="adm-split">
    <div class="adm-gap">
        <div class="adm-card">
            <div class="adm-card__head">
                <h2><?= count($uploads) ?> uploaded file<?= count($uploads) === 1 ? '' : 's' ?></h2>
                <span class="adm-note"><?= e($size($bytes)) ?> in total</span>
            </div>

            <?php if ($uploads): ?>
                <div class="adm-card__body">
                    <div class="adm-media">
                        <?php foreach ($uploads as $file): ?>
                            <div class="adm-media__item">
                                <img src="<?= e(url((string) $file['url'])) ?>" alt="" loading="lazy">
                                <div class="adm-media__meta">
                                    <?= e((string) $file['name']) ?><br>
                                    <?= e($size((int) $file['size'])) ?> &middot; <?= e(nice_date(date('Y-m-d H:i:s', (int) $file['modified']))) ?>
                                </div>
                                <div class="adm-media__bar">
                                    <button class="btn btn--ghost btn--sm" type="button"
                                            data-copy="<?= attr((string) $file['url']) ?>">Copy path</button>
                                    <form action="<?= e(url('/admin/media/delete')) ?>" method="post"
                                          data-confirm="Delete <?= attr((string) $file['name']) ?>? Pages using it will show a blank image.">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="url" value="<?= attr((string) $file['url']) ?>">
                                        <button class="adm-iconbtn adm-iconbtn--danger" type="submit" title="Delete"><?= icon('trash') ?></button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="adm-empty">
                    <?= icon('upload') ?>
                    <p>Nothing uploaded yet. The shipped photo library on the right is available in every image picker.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="adm-card">
            <div class="adm-card__head">
                <h2>Photos shipped with the site</h2>
                <span class="adm-note"><?= (int) $shippedCount ?> images</span>
            </div>
            <div class="adm-card__body">
                <p class="adm-note" style="margin-bottom:1rem">
                    These live in the codebase under <code>public/assets/img</code>, already resized and
                    saved as both JPG and WebP. Pick them in any image field; they cannot be deleted here.
                    Replace a photo with a real one of your own trips whenever you can — your own
                    photography converts better than any stock image.
                </p>
                <?php foreach ($shipped as $group): ?>
                    <h3 style="font-size:.78rem;letter-spacing:.1em;text-transform:uppercase;color:var(--ink-400);margin:1.1rem 0 .6rem">
                        <?= e(ucfirst((string) $group['folder'])) ?> (<?= count($group['items']) ?>)
                    </h3>
                    <div class="adm-media">
                        <?php foreach ($group['items'] as $path): ?>
                            <div class="adm-media__item">
                                <img src="<?= e(url($path)) ?>" alt="" loading="lazy">
                                <div class="adm-media__meta"><?= e(basename($path)) ?></div>
                                <div class="adm-media__bar">
                                    <button class="btn btn--ghost btn--sm" type="button" data-copy="<?= attr($path) ?>">Copy path</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <aside class="adm-sticky adm-gap">
        <form class="adm-card" action="<?= e(url('/admin/media')) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="adm-card__head"><h2>Upload images</h2></div>
            <div class="adm-card__body">
                <div class="field">
                    <label class="field__label" for="m-files">Choose files</label>
                    <input class="input" type="file" id="m-files" name="files[]" multiple
                           accept="image/jpeg,image/png,image/webp,image/avif,image/gif" required>
                </div>
                <div class="field" style="margin-top:.8rem">
                    <label class="field__label" for="m-folder">Folder</label>
                    <select class="select" id="m-folder" name="folder">
                        <option value="media">media</option>
                        <option value="destinations">destinations</option>
                        <option value="packages">packages</option>
                        <option value="experiences">experiences</option>
                        <option value="blog">blog</option>
                        <option value="banners">banners</option>
                        <option value="testimonials">testimonials</option>
                    </select>
                </div>
                <p class="adm-note" style="margin-top:.8rem">
                    JPG, PNG, WebP, AVIF or GIF, up to <?= e((string) round($maxBytes / 1048576, 1)) ?> MB each.
                    <?php if ($driver === 'database'): ?>
                        Stored in the database and served from <code>/media/…</code> with a one-year
                        cache header, because this host has no disk that survives a restart.
                    <?php else: ?>
                        Stored by month under <code>public/uploads</code>.
                    <?php endif; ?>
                </p>
            </div>
            <div class="adm-card__foot">
                <button class="btn btn--ocean btn--sm" type="submit" <?= $writable ? '' : 'disabled' ?>>
                    <?= icon('upload') ?> Upload
                </button>
            </div>
        </form>

        <div class="adm-card">
            <div class="adm-card__head"><h2>Before you upload</h2></div>
            <div class="adm-card__body">
                <ul class="adm-note" style="display:grid;gap:.5rem;padding-left:1.1rem;list-style:disc">
                    <li>Resize to about 1600px wide first. A 4 MB phone photo will slow every page it appears on, and this server does not resize for you.</li>
                    <li>Landscape 3:2 suits destination and package cards; the hero wants 16:9 or wider.</li>
                    <li>Only upload photos you have the right to use. Stock sites and other agencies' images are not yours.</li>
                    <li>Name files for what they show — <code>pokhara-phewa-sunrise.jpg</code>, not <code>IMG_0412.jpg</code>.</li>
                </ul>
            </div>
        </div>
    </aside>
</div>
