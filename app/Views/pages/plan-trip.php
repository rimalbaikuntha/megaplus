<?php
/**
 * Build Your Own Trip — brief, budget estimator and itinerary builder,
 * all submitting as one custom-trip inquiry.
 *
 * @var array $destinations
 * @var array $experiences
 * @var array $regions
 * @var array $range
 * @var array $steps
 */
?>
<section class="page-hero">
    <?= picture('/assets/img/pages/plan-trip.jpg', '', '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= icon('route') ?> Build your own trip</span>
        <h1 class="page-hero__title">Tell us the trip you actually want</h1>
        <p class="page-hero__sub">
            Not a package. Your dates, your pace, your budget. Fill in as much as you know — a consultant turns it
            into a costed day-by-day plan within one working day, at no charge and with nothing to pay now.
        </p>
    </div>
</section>

<section class="section section--tight">
    <div class="shell">
        <ol class="step-list grid grid--4" style="gap:var(--gap-md)">
            <?php foreach ($steps as $step): ?>
                <li>
                    <div>
                        <h4><?= e((string) $step['title']) ?></h4>
                        <p><?= e((string) $step['text']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div id="planResult" class="hide"></div>

        <form id="planForm" action="<?= e(url('/inquiry')) ?>" method="post"
              data-ajax data-success-target="#planResult">
            <?= csrf_field() ?>
            <input type="hidden" name="type" value="custom_trip">
            <input type="hidden" name="page" value="<?= attr($GLOBALS['mp_path'] ?? '/plan-your-trip') ?>">
            <input type="hidden" name="subject" value="Build Your Own Trip request">
            <div style="position:absolute;left:-9999px" aria-hidden="true">
                <label>Company website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>

            <div class="article-layout">
                <div class="stack">

                    <!-- ------------------------------------- 1. the shape -->
                    <div class="panel">
                        <h2 class="panel__title"><?= icon('compass') ?> 1 &middot; The shape of the trip</h2>

                        <div class="grid grid--2">
                            <div class="field">
                                <label class="field__label" for="planDest">Where do you want to go?</label>
                                <input class="input" type="text" id="planDest" name="destination" list="planDestList"
                                       placeholder="One place, or several — Nepal then Thailand…" data-wa-field="Destination">
                                <datalist id="planDestList">
                                    <?php foreach ($destinations as $value => $label): ?>
                                        <option value="<?= attr($label) ?>"></option>
                                    <?php endforeach; ?>
                                </datalist>
                                <span class="field__hint">Not sure yet? Leave it blank and tell us the feeling instead, below.</span>
                            </div>
                            <div class="field">
                                <label class="field__label" for="planFrom">Departing from</label>
                                <input class="input" type="text" id="planFrom" name="departure_city" value="Kathmandu" data-wa-field="From">
                            </div>
                        </div>

                        <div class="grid grid--2 mt-md" data-date-pair>
                            <div class="field">
                                <label class="field__label" for="planStart">Travel date</label>
                                <input class="input" type="date" id="planStart" name="travel_date"
                                       min="<?= e(date('Y-m-d')) ?>" data-date-from data-wa-field="Start">
                            </div>
                            <div class="field">
                                <label class="field__label" for="planEnd">Return date</label>
                                <input class="input" type="date" id="planEnd" name="return_date"
                                       min="<?= e(date('Y-m-d')) ?>" data-date-to data-wa-field="End">
                            </div>
                        </div>

                        <label class="check mt-md">
                            <input type="checkbox" name="flexible_dates" value="1">
                            <span>My dates are flexible by a few days — tell me if moving them saves money</span>
                        </label>

                        <div class="field mt-md">
                            <label class="field__label">Who is travelling</label>
                            <div class="grid grid--2" style="gap:.6rem">
                                <div class="counter" data-counter data-min="1" data-max="60">
                                    <span class="counter__label"><?= e(__('form.adults')) ?></span>
                                    <input type="hidden" name="travellers_adults" value="2" data-wa-field="Adults">
                                    <span class="counter__controls">
                                        <button class="counter__btn" type="button" data-counter-minus aria-label="Fewer adults">&minus;</button>
                                        <span class="counter__value" data-counter-value>2</span>
                                        <button class="counter__btn" type="button" data-counter-plus aria-label="More adults">+</button>
                                    </span>
                                </div>
                                <div class="counter" data-counter data-min="0" data-max="40">
                                    <span class="counter__label"><?= e(__('form.children')) ?></span>
                                    <input type="hidden" name="travellers_children" value="0" data-wa-field="Children">
                                    <span class="counter__controls">
                                        <button class="counter__btn" type="button" data-counter-minus aria-label="Fewer children">&minus;</button>
                                        <span class="counter__value" data-counter-value>0</span>
                                        <button class="counter__btn" type="button" data-counter-plus aria-label="More children">+</button>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="field mt-md">
                            <label class="field__label">What kind of trip is this?</label>
                            <div class="pills">
                                <?php foreach (['Holiday', 'Honeymoon', 'Family', 'Group of friends', 'Corporate', 'Pilgrimage', 'Solo'] as $i => $occasion): ?>
                                    <label class="pill-radio">
                                        <input type="radio" name="occasion" value="<?= attr($occasion) ?>" <?= $i === 0 ? 'checked' : '' ?>>
                                        <span><?= e($occasion) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="field mt-md">
                            <label class="field__label">What are you actually after?</label>
                            <div class="pills">
                                <?php foreach ($experiences as $experience): ?>
                                    <label class="pill-radio">
                                        <input type="checkbox" name="interests[]" value="<?= attr($experience['title']) ?>">
                                        <span><?= e((string) $experience['title']) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <span class="field__hint">Pick as many as apply. Two is usually the sweet spot for one trip.</span>
                        </div>

                        <div class="grid grid--2 mt-md">
                            <div class="field">
                                <label class="field__label" for="planPace">Pace</label>
                                <select class="select" id="planPace" name="pace" data-wa-field="Pace">
                                    <option value="relaxed">Relaxed — fewer places, longer in each</option>
                                    <option value="balanced" selected>Balanced — a mix of moving and resting</option>
                                    <option value="packed">Packed — see as much as possible</option>
                                </select>
                            </div>
                            <div class="field">
                                <label class="field__label" for="planStay">Accommodation</label>
                                <select class="select" id="planStay" name="accommodation" data-wa-field="Accommodation">
                                    <option value="">No strong preference</option>
                                    <option value="budget">Clean and cheap</option>
                                    <option value="3-star">Comfortable 3 star</option>
                                    <option value="4-star">4 star</option>
                                    <option value="5-star">5 star</option>
                                    <option value="boutique">Boutique or heritage</option>
                                    <option value="mixed">Mix — splash out on some nights</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- ------------------------------ 2. itinerary builder -->
                    <div class="panel" data-builder>
                        <h2 class="panel__title"><?= icon('list') ?> 2 &middot; Sketch the days <span class="muted" style="font-weight:400;font-size:.85rem">(optional)</span></h2>
                        <p class="mb-md">Already have a shape in mind? Rough notes are plenty — &ldquo;arrive, rest&rdquo;,
                           &ldquo;day trip somewhere green&rdquo;, &ldquo;nothing booked, beach&rdquo;. We will fill in the
                           logistics and tell you what does not fit.</p>

                        <input type="hidden" name="trip_days" value="0">
                        <div class="stack" data-builder-list style="gap:.6rem"></div>

                        <button class="btn btn--ghost btn--sm mt-md" type="button" data-builder-add>
                            <?= icon('plus') ?> Add another day
                        </button>
                    </div>

                    <!-- ---------------------------------- 3. your details -->
                    <div class="panel">
                        <h2 class="panel__title"><?= icon('user') ?> 3 &middot; How we reach you</h2>

                        <div class="grid grid--2">
                            <div class="field">
                                <label class="field__label" for="planName"><?= e(__('form.name')) ?> <span class="req">*</span></label>
                                <input class="input" type="text" id="planName" name="name" required autocomplete="name" data-wa-field="Name">
                            </div>
                            <div class="field">
                                <label class="field__label" for="planPhone"><?= e(__('form.phone')) ?> <span class="req">*</span></label>
                                <input class="input" type="tel" id="planPhone" name="phone" required autocomplete="tel" placeholder="+977 98…" data-wa-field="Phone">
                            </div>
                        </div>

                        <div class="grid grid--2 mt-md">
                            <div class="field">
                                <label class="field__label" for="planEmail"><?= e(__('form.email')) ?> <span class="req">*</span></label>
                                <input class="input" type="email" id="planEmail" name="email" required autocomplete="email" data-wa-field="Email">
                            </div>
                            <div class="field">
                                <label class="field__label" for="planContact">Best way to reach you</label>
                                <select class="select" id="planContact" name="preferred_contact">
                                    <option value="whatsapp">WhatsApp</option>
                                    <option value="phone">Phone call</option>
                                    <option value="email">Email</option>
                                </select>
                            </div>
                        </div>

                        <div class="field mt-md">
                            <label class="field__label" for="planNotes">Anything else <span class="req">*</span></label>
                            <textarea class="textarea" id="planNotes" name="message" required data-wa-field="Notes"
                                      placeholder="Dietary needs, mobility considerations, an anniversary we should know about, a place you have always wanted to see, a budget ceiling you cannot go past…"></textarea>
                        </div>

                        <label class="check mt-md">
                            <input type="checkbox" name="consent" value="1" required>
                            <span>I agree to be contacted about this request. See our <a href="<?= e(url('/privacy-policy')) ?>">privacy policy</a>.</span>
                        </label>
                        <label class="check mt-sm">
                            <input type="checkbox" name="newsletter" value="1">
                            <span>Send me the monthly newsletter — seasonal advice and genuine offers, one click to leave.</span>
                        </label>

                        <div class="cluster mt-md">
                            <button class="btn btn--gold btn--lg" type="submit" data-busy="<?= e(__('form.submitting')) ?>">
                                <?= icon('mail') ?> Send my brief
                            </button>
                            <button class="btn btn--whatsapp btn--lg" type="button" data-wa-compose="#planForm">
                                <?= icon('whatsapp') ?> Send on WhatsApp
                            </button>
                        </div>
                        <p class="form-note mt-sm">No payment, no obligation, and no one will phone you repeatedly.</p>
                    </div>
                </div>

                <!-- --------------------------------- budget estimator -->
                <aside class="pkg-sticky">
                    <div class="panel" data-estimator>
                        <h2 class="panel__title"><?= icon('wallet') ?> Budget estimator</h2>
                        <p class="mb-md" style="font-size:.88rem">A planning figure, not a quote — and it travels with
                           your brief so we know the ballpark you are working to.</p>

                        <div class="field">
                            <label class="field__label" for="estRegion">Where</label>
                            <select class="select" id="estRegion" name="region">
                                <option value="nepal">Nepal</option>
                                <option value="india">India</option>
                                <option value="thailand">Thailand</option>
                                <option value="malaysia">Malaysia</option>
                                <option value="singapore">Singapore</option>
                                <option value="dubai">Dubai / UAE</option>
                                <option value="maldives">Maldives</option>
                                <option value="bali">Bali</option>
                                <option value="europe">Europe</option>
                            </select>
                        </div>

                        <div class="grid grid--2 mt-md" style="gap:.6rem">
                            <div class="field">
                                <label class="field__label" for="estDays">Days</label>
                                <input class="input" type="number" id="estDays" name="days" value="7" min="1" max="60">
                            </div>
                            <div class="field">
                                <label class="field__label" for="estPeople">Travellers</label>
                                <input class="input" type="number" id="estPeople" name="people" value="2" min="1" max="40">
                            </div>
                        </div>

                        <div class="field mt-md">
                            <label class="field__label">Comfort level</label>
                            <div class="pills">
                                <label class="pill-radio"><input type="radio" name="style" value="budget"><span>Budget</span></label>
                                <label class="pill-radio"><input type="radio" name="style" value="standard" checked><span>Standard</span></label>
                                <label class="pill-radio"><input type="radio" name="style" value="premium"><span>Premium</span></label>
                            </div>
                        </div>

                        <input type="hidden" name="estimated_budget" value="">

                        <div class="estimate mt-md">
                            <div class="estimate__value" data-est-total>—</div>
                            <p class="estimate__range" data-est-range></p>
                            <div class="estimate__break" data-est-lines></div>
                            <p class="estimate__note">
                                Per-person daily costs for accommodation, meals, transport and entry fees, plus an
                                indicative return airfare from Kathmandu, visa fee and insurance. It excludes shopping,
                                tips and anything unusual. Real quotes routinely come in 15% under or 20% over this.
                            </p>
                        </div>
                    </div>

                    <div class="panel panel--navy">
                        <h3 class="panel__title"><?= icon('headset') ?> Rather just talk?</h3>
                        <p>A consultant will go through it on the phone and fill the form in for you.</p>
                        <a class="btn btn--gold btn--block" href="<?= e(tel_link()) ?>"><?= e(config('company.phone')) ?></a>
                        <a class="btn btn--ghost btn--block mt-sm" href="<?= e(whatsapp_link('Hi, I would like help planning a custom trip.')) ?>" target="_blank" rel="noopener">
                            <?= icon('whatsapp') ?> WhatsApp
                        </a>
                    </div>
                </aside>
            </div>
        </form>
    </div>
</section>
