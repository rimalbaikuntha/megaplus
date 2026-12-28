<?php
/**
 * @var array $inquiry
 * @var array $staff
 * @var array $related
 */
use App\Models\Inquiry;
use App\Models\Package;

$q       = $inquiry;
$payload = (array) $q['payload'];
$waText  = 'Hello ' . $q['name'] . ', this is ' . config('app.name') . ' about your inquiry ' . $q['reference'] . '.';
$package = !empty($q['package_id']) ? Package::find((int) $q['package_id']) : null;

$labels = [
    'trip_type' => 'Trip type', 'cabin_class' => 'Cabin', 'flight_from' => 'From', 'flight_to' => 'To',
    'rooms' => 'Rooms', 'hotel_category' => 'Hotel category', 'meal_plan' => 'Meal plan',
    'visa_service' => 'Visa service', 'previous_refusal' => 'Previous refusal',
    'occasion' => 'Occasion', 'pace' => 'Pace', 'accommodation' => 'Accommodation',
    'interests' => 'Interests', 'preferred_contact' => 'Prefers', 'budget_band' => 'Budget band',
    'region' => 'Estimator region', 'days' => 'Estimator days', 'people' => 'Estimator travellers',
    'style' => 'Comfort level', 'estimate_total' => 'Their own estimate', 'flexible_dates' => 'Flexible dates',
    'package_title' => 'Package', 'package_url' => 'Package link', 'newsletter' => 'Newsletter opt-in',
];
?>

<div class="adm-toolbar">
    <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/inquiries')) ?>"><?= icon('arrow-left') ?> All inquiries</a>
    <span class="adm-toolbar__spacer"></span>
    <?php if (!empty($q['phone'])): ?>
        <a class="btn btn--ghost btn--sm" href="<?= e(tel_link((string) $q['phone'])) ?>"><?= icon('phone') ?> Call</a>
        <a class="btn btn--whatsapp btn--sm" target="_blank" rel="noopener"
           href="https://wa.me/<?= e(preg_replace('/\D+/', '', (string) $q['phone'])) ?>?text=<?= e(rawurlencode($waText)) ?>">
            <?= icon('whatsapp') ?> WhatsApp
        </a>
    <?php endif; ?>
    <?php if (!empty($q['email'])): ?>
        <a class="btn btn--ghost btn--sm" href="mailto:<?= e((string) $q['email']) ?>?subject=<?= e(rawurlencode('Re: ' . $q['reference'])) ?>">
            <?= icon('mail') ?> Email client
        </a>
    <?php endif; ?>
</div>

<div class="adm-split">
    <div class="adm-gap">

        <!-- -------------------------------------------------- the inquiry -->
        <div class="adm-card">
            <div class="adm-card__head">
                <div>
                    <h2><?= e((string) $q['subject']) ?></h2>
                    <p class="adm-note">
                        <code><?= e((string) $q['reference']) ?></code> ·
                        <?= e(Inquiry::typeLabel((string) $q['type'])) ?> ·
                        <?= e(nice_date((string) $q['created_at'], 'j M Y, g:i a')) ?>
                    </p>
                </div>
                <span class="pill pill--<?= e(Inquiry::statusTone((string) $q['status'])) ?>">
                    <?= e(Inquiry::statusLabel((string) $q['status'])) ?>
                </span>
            </div>

            <div class="adm-card__body adm-gap">
                <?php if (!empty($q['message'])): ?>
                    <blockquote style="margin:0;padding:1rem 1.2rem;background:var(--mist);border-left:3px solid var(--ocean-500);border-radius:0 10px 10px 0;line-height:1.7">
                        <?= nl2br(e((string) $q['message'])) ?>
                    </blockquote>
                <?php endif; ?>

                <dl class="kv">
                    <div class="kv__row"><dt>Name</dt><dd><?= e((string) $q['name']) ?></dd></div>
                    <div class="kv__row">
                        <dt>Email</dt>
                        <dd><a href="mailto:<?= e((string) $q['email']) ?>"><?= e((string) $q['email']) ?></a></dd>
                    </div>
                    <?php if (!empty($q['phone'])): ?>
                        <div class="kv__row"><dt>Phone</dt><dd><a href="<?= e(tel_link((string) $q['phone'])) ?>"><?= e((string) $q['phone']) ?></a></dd></div>
                    <?php endif; ?>
                    <?php if (!empty($q['country'])): ?>
                        <div class="kv__row"><dt>Country</dt><dd><?= e((string) $q['country']) ?></dd></div>
                    <?php endif; ?>
                    <?php if (!empty($q['destination'])): ?>
                        <div class="kv__row"><dt>Destination</dt><dd><?= e((string) $q['destination']) ?></dd></div>
                    <?php endif; ?>
                    <?php if (!empty($q['departure_city'])): ?>
                        <div class="kv__row"><dt>Departing from</dt><dd><?= e((string) $q['departure_city']) ?></dd></div>
                    <?php endif; ?>
                    <?php if (!empty($q['travel_date'])): ?>
                        <div class="kv__row">
                            <dt>Travel dates</dt>
                            <dd><?= e(nice_date((string) $q['travel_date'])) ?><?= !empty($q['return_date']) ? ' → ' . e(nice_date((string) $q['return_date'])) : '' ?></dd>
                        </div>
                    <?php endif; ?>
                    <div class="kv__row">
                        <dt>Travellers</dt>
                        <dd><?= (int) $q['travellers_adults'] ?> adults<?= (int) $q['travellers_children'] > 0 ? ', ' . (int) $q['travellers_children'] . ' children' : '' ?></dd>
                    </div>
                    <?php if ($q['budget_min'] !== null || $q['budget_max'] !== null): ?>
                        <div class="kv__row">
                            <dt>Budget</dt>
                            <dd>
                                <?php if ($q['budget_min'] !== null && $q['budget_max'] !== null): ?>
                                    <?= e(money((float) $q['budget_min'])) ?> – <?= e(money((float) $q['budget_max'])) ?>
                                <?php elseif ($q['budget_min'] !== null): ?>
                                    <?= e(money((float) $q['budget_min'])) ?> and up
                                <?php else: ?>
                                    up to <?= e(money((float) $q['budget_max'])) ?>
                                <?php endif; ?>
                            </dd>
                        </div>
                    <?php endif; ?>
                    <?php if ($package): ?>
                        <div class="kv__row">
                            <dt>Package</dt>
                            <dd><a href="<?= e(url('/admin/packages/' . $package['id'] . '/edit')) ?>"><?= e((string) $package['title']) ?></a></dd>
                        </div>
                    <?php endif; ?>
                </dl>
            </div>
        </div>

        <!-- ------------------------------------------------- extra fields -->
        <?php
        $extra = array_diff_key($payload, array_flip(['itinerary', 'package_title', 'package_url', 'package_price']));
        ?>
        <?php if ($extra): ?>
            <div class="adm-card">
                <div class="adm-card__head"><h2>What they told the form</h2></div>
                <div class="adm-card__body">
                    <dl class="kv">
                        <?php foreach ($extra as $key => $value): ?>
                            <div class="kv__row">
                                <dt><?= e($labels[$key] ?? ucfirst(str_replace('_', ' ', (string) $key))) ?></dt>
                                <dd><?= e(is_array($value) ? implode(', ', $value) : (string) $value) ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                </div>
            </div>
        <?php endif; ?>

        <!-- ------------------------------------ their own itinerary sketch -->
        <?php if (!empty($payload['itinerary']) && is_array($payload['itinerary'])): ?>
            <div class="adm-card">
                <div class="adm-card__head"><h2>Their day-by-day sketch</h2></div>
                <div class="adm-card__body">
                    <ol class="itin">
                        <?php foreach ($payload['itinerary'] as $i => $day): ?>
                            <li class="itin__item is-open">
                                <span class="itin__num"><?= (int) ($day['day'] ?? $i + 1) ?></span>
                                <div class="itin__head" style="cursor:default">
                                    <span class="itin__title"><?= e((string) ($day['title'] ?? '—')) ?></span>
                                </div>
                                <?php if (!empty($day['note'])): ?>
                                    <div class="itin__body"><div><p><?= e((string) $day['note']) ?></p></div></div>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </div>
        <?php endif; ?>

        <!-- -------------------------------------------------------- reply -->
        <div class="adm-card">
            <div class="adm-card__head"><h2>Reply by email</h2></div>
            <div class="adm-card__body">
                <?php if (!empty($q['admin_reply'])): ?>
                    <div class="alert alert--info">
                        <?= icon('mail') ?>
                        <span><strong>Last reply sent:</strong><br><?= nl2br(e((string) $q['admin_reply'])) ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?= e(url('/admin/inquiries/' . $q['id'] . '/reply')) ?>" method="post" class="stack">
                    <?= csrf_field() ?>
                    <div class="field">
                        <label class="field__label" for="replyBody">Message</label>
                        <textarea class="textarea" id="replyBody" name="reply" rows="8" required
                                  placeholder="Thank you for getting in touch about…"></textarea>
                        <p class="field__hint">Sent from <?= e((string) config('mail.from_address', config('company.email'))) ?>
                           with the reference in the subject line, and saved against this record. Plain text — blank lines become paragraphs.</p>
                    </div>
                    <button class="btn btn--ocean" type="submit"><?= icon('mail') ?> Send reply</button>
                </form>
            </div>
        </div>

        <?php if ($related): ?>
            <div class="adm-card">
                <div class="adm-card__head"><h2>Other inquiries from this person</h2></div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <tbody>
                            <?php foreach ($related as $other): ?>
                                <tr>
                                    <td><code style="font-size:.78rem"><?= e((string) $other['reference']) ?></code></td>
                                    <td class="adm-table__sub"><?= e(Inquiry::typeLabel((string) $other['type'])) ?></td>
                                    <td><span class="pill pill--<?= e(Inquiry::statusTone((string) $other['status'])) ?>"><?= e(Inquiry::statusLabel((string) $other['status'])) ?></span></td>
                                    <td class="adm-table__sub"><?= e(nice_date((string) $other['created_at'])) ?></td>
                                    <td class="adm-table__actions">
                                        <a class="adm-iconbtn" href="<?= e(url('/admin/inquiries/' . $other['id'])) ?>"><?= icon('arrow-right') ?></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- ------------------------------------------------------- side panel -->
    <div class="adm-sticky">
        <form action="<?= e(url('/admin/inquiries/' . $q['id'])) ?>" method="post" class="adm-card adm-fieldset">
            <?= csrf_field() ?>
            <div class="adm-card__head"><h2>Handling</h2></div>
            <div class="adm-card__body adm-gap">
                <div class="field">
                    <label class="field__label" for="inqStatus">Status</label>
                    <select class="select" id="inqStatus" name="status">
                        <?php foreach (Inquiry::STATUSES as $key => $meta): ?>
                            <option value="<?= e($key) ?>" <?= $q['status'] === $key ? 'selected' : '' ?>><?= e((string) $meta['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label class="field__label" for="inqPrio">Priority</label>
                    <select class="select" id="inqPrio" name="priority">
                        <?php foreach (Inquiry::PRIORITIES as $key => $label): ?>
                            <option value="<?= e($key) ?>" <?= $q['priority'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label class="field__label" for="inqAssign">Assigned to</label>
                    <select class="select" id="inqAssign" name="assigned_to">
                        <?php foreach ($staff as $id => $name): ?>
                            <option value="<?= (int) $id ?>" <?= (int) $q['assigned_to'] === (int) $id ? 'selected' : '' ?>><?= e((string) $name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label class="field__label" for="inqQuote">Amount quoted (NPR)</label>
                    <input class="input" type="number" id="inqQuote" name="quoted_amount" step="100" min="0"
                           value="<?= e($q['quoted_amount'] !== null ? (string) (float) $q['quoted_amount'] : '') ?>">
                    <p class="field__hint">Shown to the customer on the tracking page.</p>
                </div>

                <div class="field">
                    <label class="field__label" for="inqNotes">Internal notes</label>
                    <textarea class="textarea" id="inqNotes" name="admin_notes" rows="6"
                              placeholder="Called 2pm, asked for a villa upgrade quote…"><?= e((string) $q['admin_notes']) ?></textarea>
                    <p class="field__hint">Staff only — never shown to the customer.</p>
                </div>

                <button class="btn btn--ocean btn--block" type="submit"><?= icon('check') ?> Save</button>
            </div>
        </form>

        <div class="adm-card adm-fieldset">
            <div class="adm-card__head"><h2>Where it came from</h2></div>
            <div class="adm-card__body">
                <dl class="kv">
                    <div class="kv__row"><dt>Source</dt><dd><?= e((string) ($q['source'] ?: 'website')) ?></dd></div>
                    <div class="kv__row"><dt>Page</dt><dd><code style="font-size:.76rem"><?= e((string) ($q['page'] ?: '—')) ?></code></dd></div>
                    <div class="kv__row"><dt>Language</dt><dd><?= e(strtoupper((string) $q['locale'])) ?></dd></div>
                    <div class="kv__row"><dt>IP</dt><dd><code style="font-size:.76rem"><?= e((string) $q['ip']) ?></code></dd></div>
                    <div class="kv__row"><dt>Last updated</dt><dd><?= e($q['updated_at'] ? time_ago((string) $q['updated_at']) : '—') ?></dd></div>
                </dl>
            </div>
        </div>

        <form action="<?= e(url('/admin/inquiries/' . $q['id'] . '/delete')) ?>" method="post"
              data-confirm="Delete this inquiry permanently? This cannot be undone.">
            <?= csrf_field() ?>
            <button class="btn btn--ghost btn--sm btn--block" type="submit" style="color:var(--danger);border-color:var(--danger)">
                <?= icon('trash') ?> Delete this inquiry
            </button>
        </form>
    </div>
</div>
