<?php
/**
 * The create/edit form for every catalogue resource, generated from the
 * field map in app/Admin/resources.php.
 *
 * @var array  $spec
 * @var string $resource
 * @var array  $record
 * @var bool   $isNew
 * @var array  $options
 */
$id     = (int) ($record['id'] ?? 0);
$action = $isNew
    ? url('/admin/' . $resource)
    : url('/admin/' . $resource . '/' . $id);

$opts = static function (mixed $map) use ($options): array {
    return is_string($map) ? ($options[$map] ?? []) : (array) $map;
};

/** Render one field. */
$field = function (string $name, array $meta) use ($record, $opts, $resource): void {
    $value = $record[$name] ?? '';
    $domId = 'f-' . $name;
    $type  = (string) $meta['type'];
    $req   = !empty($meta['required']);
    $full  = in_array($type, ['textarea', 'richtext', 'list', 'repeater', 'gallery', 'image', 'tags'], true);
    ?>
    <div class="field <?= $full ? 'field--full' : '' ?>">
        <label class="field__label <?= !empty($meta['maxlength']) ? 'field__label--split' : '' ?>" for="<?= e($domId) ?>">
            <span><?= e((string) $meta['label']) ?><?= $req ? ' <span class="req">*</span>' : '' ?></span>
            <?php if (!empty($meta['maxlength'])): ?>
                <output class="adm-count" data-count-for="<?= e($domId) ?>" data-count-max="<?= (int) $meta['maxlength'] ?>"></output>
            <?php endif; ?>
        </label>

        <?php switch ($type):

            case 'textarea':
            case 'richtext': ?>
                <textarea class="textarea" id="<?= e($domId) ?>" name="<?= e($name) ?>"
                          rows="<?= (int) ($meta['rows'] ?? ($type === 'richtext' ? 14 : 4)) ?>"
                          <?= $req ? 'required' : '' ?>
                          <?= $type === 'richtext' ? 'style="font-family:var(--font-mono);font-size:.86rem"' : '' ?>
                          placeholder="<?= attr($meta['placeholder'] ?? '') ?>"><?= e((string) $value) ?></textarea>
            <?php break;

            case 'select': ?>
                <select class="select" id="<?= e($domId) ?>" name="<?= e($name) ?>" <?= $req ? 'required' : '' ?>>
                    <?php if (!empty($meta['empty'])): ?>
                        <option value=""><?= e((string) $meta['empty']) ?></option>
                    <?php endif; ?>
                    <?php foreach ($opts($meta['options'] ?? []) as $key => $label): ?>
                        <option value="<?= e((string) $key) ?>" <?= (string) $value === (string) $key ? 'selected' : '' ?>>
                            <?= e(is_array($label) ? (string) ($label['label'] ?? $key) : (string) $label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php break;

            case 'checkbox': ?>
                <label class="check">
                    <input type="checkbox" id="<?= e($domId) ?>" name="<?= e($name) ?>" value="1" <?= !empty($value) ? 'checked' : '' ?>>
                    <span><?= e((string) ($meta['hint'] ?? 'Yes')) ?></span>
                </label>
            <?php break;

            case 'number':
            case 'money': ?>
                <input class="input" type="number" id="<?= e($domId) ?>" name="<?= e($name) ?>"
                       value="<?= e((string) ($value === '' ? '' : (float) $value + 0)) ?>"
                       step="<?= e((string) ($meta['step'] ?? ($type === 'money' ? '100' : '1'))) ?>"
                       min="<?= e((string) ($meta['min'] ?? 0)) ?>"
                       <?= isset($meta['max']) ? 'max="' . e((string) $meta['max']) . '"' : '' ?>
                       <?= $req ? 'required' : '' ?>>
            <?php break;

            case 'date': ?>
                <input class="input" type="date" id="<?= e($domId) ?>" name="<?= e($name) ?>"
                       value="<?= e(substr((string) $value, 0, 10)) ?>">
            <?php break;

            case 'datetime': ?>
                <input class="input" type="datetime-local" id="<?= e($domId) ?>" name="<?= e($name) ?>"
                       value="<?= e(str_replace(' ', 'T', substr((string) $value, 0, 16))) ?>">
            <?php break;

            case 'slug': ?>
                <input class="input" type="text" id="<?= e($domId) ?>" name="<?= e($name) ?>"
                       value="<?= attr($value) ?>" data-slug-from="<?= attr($meta['from'] ?? 'title') ?>"
                       pattern="[a-z0-9-]+" style="font-family:var(--font-mono);font-size:.88rem">
            <?php break;

            case 'tags': ?>
                <input class="input" type="text" id="<?= e($domId) ?>" name="<?= e($name) ?>"
                       value="<?= attr(implode(', ', (array) $value)) ?>"
                       placeholder="trekking, himalaya, teahouse">
            <?php break;

            case 'list':
            case 'gallery': ?>
                <textarea class="textarea" id="<?= e($domId) ?>" name="<?= e($name) ?>" rows="<?= $type === 'gallery' ? 4 : 6 ?>"
                          style="font-family:var(--font-mono);font-size:.84rem"
                          placeholder="<?= $type === 'gallery' ? '/assets/img/destinations/pokhara.jpg' : 'One item per line' ?>"><?= e(implode("\n", (array) $value)) ?></textarea>
            <?php break;

            case 'image': ?>
                <div class="adm-image" data-image-field>
                    <div class="adm-image__preview">
                        <img src="<?= $value ? e(url((string) $value)) : '' ?>" alt="" style="<?= $value ? '' : 'display:none' ?>">
                        <?= icon('image') ?>
                    </div>
                    <div class="adm-image__fields">
                        <input class="input" type="text" id="<?= e($domId) ?>" name="<?= e($name) ?>" value="<?= attr($value) ?>"
                               placeholder="/assets/img/destinations/pokhara.jpg"
                               style="font-family:var(--font-mono);font-size:.84rem">
                        <div class="adm-row">
                            <button class="btn btn--ghost btn--sm" type="button" data-image-pick><?= icon('image') ?> Choose from library</button>
                            <button class="btn btn--ghost btn--sm" type="button" data-image-clear>Clear</button>
                        </div>
                    </div>
                </div>
            <?php break;

            case 'repeater': ?>
                <div class="adm-repeater" data-repeater="<?= e($name) ?>">
                    <div data-repeater-list class="adm-repeater">
                        <?php foreach ((array) $value as $i => $row): ?>
                            <div class="adm-repeater__row">
                                <span class="adm-repeater__n"><?= (int) $i + 1 ?></span>
                                <div class="adm-repeater__fields">
                                    <?php foreach ((array) $meta['fields'] as $sub => $label): ?>
                                        <?php $isLong = in_array($sub, ['detail', 'a'], true); ?>
                                        <?php if ($isLong): ?>
                                            <textarea class="textarea" rows="3" data-name="<?= e((string) $sub) ?>"
                                                      name="<?= e($name) ?>[<?= (int) $i ?>][<?= e((string) $sub) ?>]"
                                                      placeholder="<?= attr($label) ?>"><?= e((string) ($row[$sub] ?? '')) ?></textarea>
                                        <?php else: ?>
                                            <input class="input" type="text" data-name="<?= e((string) $sub) ?>"
                                                   name="<?= e($name) ?>[<?= (int) $i ?>][<?= e((string) $sub) ?>]"
                                                   value="<?= attr($row[$sub] ?? '') ?>" placeholder="<?= attr($label) ?>">
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                                <button class="adm-repeater__remove" type="button" data-repeater-remove aria-label="Remove">
                                    <?= icon('close') ?>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <template data-repeater-template>
                        <span class="adm-repeater__n">+</span>
                        <div class="adm-repeater__fields">
                            <?php foreach ((array) $meta['fields'] as $sub => $label): ?>
                                <?php if (in_array($sub, ['detail', 'a'], true)): ?>
                                    <textarea class="textarea" rows="3" data-name="<?= e((string) $sub) ?>" placeholder="<?= attr($label) ?>"></textarea>
                                <?php else: ?>
                                    <input class="input" type="text" data-name="<?= e((string) $sub) ?>" placeholder="<?= attr($label) ?>">
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <button class="adm-repeater__remove" type="button" data-repeater-remove aria-label="Remove"><?= icon('close') ?></button>
                    </template>

                    <button class="btn btn--ghost btn--sm" style="margin-top:.7rem" type="button" data-repeater-add>
                        <?= icon('plus') ?> Add a row
                    </button>
                </div>
            <?php break;

            default: ?>
                <input class="input" type="text" id="<?= e($domId) ?>" name="<?= e($name) ?>"
                       value="<?= attr($value) ?>"
                       <?= isset($meta['maxlength']) ? 'maxlength="' . (int) $meta['maxlength'] * 2 . '"' : '' ?>
                       placeholder="<?= attr($meta['placeholder'] ?? '') ?>"
                       <?= $req ? 'required' : '' ?>>
        <?php endswitch; ?>

        <?php if (!empty($meta['hint']) && $type !== 'checkbox'): ?>
            <p class="field__hint"><?= $meta['hint'] ?></p>
        <?php endif; ?>
    </div>
    <?php
};

/* The first group goes in the main column; short groups go in the sidebar. */
$groups  = (array) $spec['groups'];
$sideKeys = ['Publishing', 'Search engines', 'Media', 'Placement & schedule', 'Reputation'];
$main    = array_diff_key($groups, array_flip($sideKeys));
$side    = array_intersect_key($groups, array_flip($sideKeys));
?>

<div class="adm-toolbar">
    <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/' . $resource)) ?>">
        <?= icon('arrow-left') ?> All <?= e(strtolower((string) $spec['label'])) ?>
    </a>
    <span class="adm-toolbar__spacer"></span>
    <?php if (!$isNew && !empty($spec['public_url']) && !empty($record['slug'])): ?>
        <a class="btn btn--ghost btn--sm" target="_blank" rel="noopener"
           href="<?= e(url(str_replace('{slug}', (string) $record['slug'], (string) $spec['public_url']))) ?>">
            <?= icon('external') ?> View on the site
        </a>
    <?php endif; ?>
</div>

<?php if (!empty($spec['notice'])): ?>
    <div class="alert alert--warn">
        <?= icon('alert') ?>
        <span><?= e((string) $spec['notice']) ?></span>
    </div>
<?php endif; ?>

<form action="<?= e($action) ?>" method="post" data-guard>
    <?= csrf_field() ?>

    <div class="adm-form">
        <div>
            <?php foreach ($main as $legend => $fields): ?>
                <div class="adm-card adm-fieldset">
                    <div class="adm-card__head"><h2><?= e((string) $legend) ?></h2></div>
                    <div class="adm-card__body">
                        <div class="adm-grid">
                            <?php foreach ($fields as $name => $meta) { $field($name, $meta); } ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="adm-sticky">
            <div class="adm-card adm-fieldset">
                <div class="adm-card__body">
                    <button class="btn btn--ocean btn--block" type="submit">
                        <?= icon('check') ?> <?= $isNew ? 'Create' : 'Save changes' ?>
                    </button>
                    <?php if (!$isNew): ?>
                        <p class="adm-note" style="text-align:center;margin-top:.7rem">
                            Last updated <?= e($record['updated_at'] ? time_ago((string) $record['updated_at']) : 'never') ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <?php foreach ($side as $legend => $fields): ?>
                <div class="adm-card adm-fieldset">
                    <div class="adm-card__head"><h2><?= e((string) $legend) ?></h2></div>
                    <div class="adm-card__body">
                        <div class="adm-grid" style="grid-template-columns:1fr">
                            <?php foreach ($fields as $name => $meta) { $field($name, $meta); } ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (!$isNew): ?>
                <div class="adm-card adm-fieldset">
                    <div class="adm-card__body adm-gap" style="gap:.6rem">
                        <p class="adm-note">Danger zone</p>
                        <button class="btn btn--ghost btn--sm btn--block" type="submit"
                                form="duplicateForm"><?= icon('layers') ?> Duplicate as a draft</button>
                        <button class="btn btn--ghost btn--sm btn--block" type="submit" form="deleteForm"
                                style="color:var(--danger);border-color:var(--danger)">
                            <?= icon('trash') ?> Delete permanently
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</form>

<?php if (!$isNew): ?>
    <form id="duplicateForm" action="<?= e(url('/admin/' . $resource . '/' . $id . '/duplicate')) ?>" method="post" hidden>
        <?= csrf_field() ?>
    </form>
    <form id="deleteForm" action="<?= e(url('/admin/' . $resource . '/' . $id . '/delete')) ?>" method="post" hidden
          data-confirm="Delete this permanently? This cannot be undone.">
        <?= csrf_field() ?>
    </form>
<?php endif; ?>
