<?php
/** @var array $routes */
?>
<section class="page-hero">
    <?= picture('/assets/img/pages/flights.jpg', '', '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= icon('plane') ?> Air ticketing</span>
        <h1 class="page-hero__title">Flights, quoted properly</h1>
        <p class="page-hero__sub">
            Send us the route and dates. You get live fares with the baggage allowance, the change and cancellation
            rules, and the all-in figure — not a headline price that grows at checkout.
        </p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="article-layout">
            <div>
                <div class="panel">
                    <h2 class="panel__title"><?= icon('plane-takeoff') ?> Flight inquiry</h2>
                    <p class="lead mb-lg">One-way, return or multi-city. A ticketing consultant replies with options within a few working hours.</p>

                    <div id="flightFormResult" class="hide"></div>

                    <form id="flightForm" class="stack" action="<?= e(url('/inquiry')) ?>" method="post"
                          data-ajax data-success-target="#flightFormResult">
                        <?= csrf_field() ?>
                        <input type="hidden" name="type" value="flight">
                        <input type="hidden" name="page" value="<?= attr($GLOBALS['mp_path'] ?? '/flights') ?>">
                        <div style="position:absolute;left:-9999px" aria-hidden="true">
                            <label>Company website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                        </div>

                        <div class="pills" data-trip-type>
                            <label class="pill-radio">
                                <input type="radio" name="trip_type" value="return" checked>
                                <span>Return</span>
                            </label>
                            <label class="pill-radio">
                                <input type="radio" name="trip_type" value="one-way">
                                <span>One way</span>
                            </label>
                            <label class="pill-radio">
                                <input type="radio" name="trip_type" value="multi-city">
                                <span>Multi-city</span>
                            </label>
                        </div>

                        <div class="grid grid--2">
                            <div class="field">
                                <label class="field__label" for="flightFrom">From <span class="req">*</span></label>
                                <input class="input" type="text" id="flightFrom" name="flight_from" value="Kathmandu (KTM)" required data-wa-field="From">
                            </div>
                            <div class="field">
                                <label class="field__label" for="flightTo">To <span class="req">*</span></label>
                                <input class="input" type="text" id="flightTo" name="flight_to" required
                                       placeholder="Bangkok, Dubai, London…" data-wa-field="To">
                            </div>
                        </div>

                        <div class="grid grid--2" data-date-pair>
                            <div class="field">
                                <label class="field__label" for="flightDepart">Departure <span class="req">*</span></label>
                                <input class="input" type="date" id="flightDepart" name="travel_date"
                                       min="<?= e(date('Y-m-d')) ?>" required data-date-from data-wa-field="Departure">
                            </div>
                            <div class="field" data-return-field>
                                <label class="field__label" for="flightReturn">Return</label>
                                <input class="input" type="date" id="flightReturn" name="return_date"
                                       min="<?= e(date('Y-m-d')) ?>" data-date-to data-wa-field="Return">
                            </div>
                        </div>

                        <div class="grid grid--2">
                            <div class="field">
                                <label class="field__label"><?= e(__('search.travellers')) ?></label>
                                <div class="counter" data-counter data-min="1" data-max="40">
                                    <span class="counter__label"><?= e(__('form.adults')) ?></span>
                                    <input type="hidden" name="travellers_adults" value="1" data-wa-field="Adults">
                                    <span class="counter__controls">
                                        <button class="counter__btn" type="button" data-counter-minus aria-label="Fewer adults">&minus;</button>
                                        <span class="counter__value" data-counter-value>1</span>
                                        <button class="counter__btn" type="button" data-counter-plus aria-label="More adults">+</button>
                                    </span>
                                </div>
                            </div>
                            <div class="field">
                                <label class="field__label" for="flightClass">Cabin</label>
                                <select class="select" id="flightClass" name="cabin_class" data-wa-field="Cabin">
                                    <option value="economy">Economy</option>
                                    <option value="premium-economy">Premium economy</option>
                                    <option value="business">Business</option>
                                    <option value="first">First</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid--2">
                            <div class="field">
                                <label class="field__label" for="flightName"><?= e(__('form.name')) ?> <span class="req">*</span></label>
                                <input class="input" type="text" id="flightName" name="name" required autocomplete="name" data-wa-field="Name">
                            </div>
                            <div class="field">
                                <label class="field__label" for="flightPhone"><?= e(__('form.phone')) ?> <span class="req">*</span></label>
                                <input class="input" type="tel" id="flightPhone" name="phone" required autocomplete="tel" placeholder="+977 98…" data-wa-field="Phone">
                            </div>
                        </div>

                        <div class="field">
                            <label class="field__label" for="flightEmail"><?= e(__('form.email')) ?> <span class="req">*</span></label>
                            <input class="input" type="email" id="flightEmail" name="email" required autocomplete="email" data-wa-field="Email">
                        </div>

                        <div class="field">
                            <label class="field__label" for="flightNotes">Anything we should know?</label>
                            <textarea class="textarea" id="flightNotes" name="message" data-wa-field="Notes"
                                      placeholder="Flexible by a day either side, prefer a daytime arrival, travelling with a baby, need extra baggage…"></textarea>
                        </div>

                        <label class="check">
                            <input type="checkbox" name="consent" value="1" required>
                            <span>I agree to be contacted about this inquiry. See our <a href="<?= e(url('/privacy-policy')) ?>">privacy policy</a>.</span>
                        </label>

                        <div class="cluster">
                            <button class="btn btn--ocean btn--lg" type="submit" data-busy="<?= e(__('form.submitting')) ?>">
                                <?= icon('plane') ?> Get fare options
                            </button>
                            <button class="btn btn--whatsapp btn--lg" type="button" data-wa-compose="#flightForm">
                                <?= icon('whatsapp') ?> Send on WhatsApp
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <aside class="pkg-sticky">
                <div class="panel panel--navy">
                    <h3 class="panel__title"><?= icon('phone') ?> Need it today?</h3>
                    <p>Same-day and emergency ticketing is handled by phone, not by form.</p>
                    <a class="btn btn--gold btn--block" href="<?= e(tel_link()) ?>"><?= e(config('company.phone')) ?></a>
                    <a class="btn btn--ghost btn--block mt-sm" href="<?= e(whatsapp_link('Hi, I need a flight ticket urgently.')) ?>" target="_blank" rel="noopener">
                        <?= icon('whatsapp') ?> WhatsApp
                    </a>
                </div>

                <div class="panel">
                    <h3 class="panel__title"><?= icon('info') ?> What we will ask for</h3>
                    <ul class="ticklist">
                        <li>Passport name exactly as printed — airlines charge to correct it</li>
                        <li>Passport number and expiry</li>
                        <li>Date of birth for each traveller</li>
                        <li>Frequent flyer numbers, if any</li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="section section--mist">
    <div class="shell">
        <div class="section-head">
            <span class="eyebrow">Routes from Kathmandu</span>
            <h2>Typical return fares</h2>
            <p>Indicative economy return fares per person, booked three to six weeks ahead in normal season. They move
               with demand, festivals and fuel — treat them as a planning figure, not a quote.</p>
        </div>

        <div class="table-wrap panel" style="padding:0;overflow:hidden">
            <table class="table">
                <thead>
                    <tr>
                        <th>Destination</th>
                        <th>Code</th>
                        <th>Flight time</th>
                        <th>Service</th>
                        <th class="num">Return from</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($routes as $route): ?>
                        <tr>
                            <td><b><?= e((string) $route['city']) ?></b></td>
                            <td><?= e((string) $route['code']) ?></td>
                            <td><?= e((string) $route['time']) ?></td>
                            <td><?= e((string) $route['note']) ?></td>
                            <td class="num" data-npr="<?= price_attr((float) $route['from']) ?>"><?= e(money((float) $route['from'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p class="notice mt-md">
            <?= icon('info') ?>
            <span>Fares are indicative, exclude checked-baggage charges on low-cost carriers, and were last reviewed
            for the current season. Ask us for a live quote before you budget around them.</span>
        </p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="section-head section-head--center">
            <span class="eyebrow">Worth knowing</span>
            <h2>Three things that cost travellers money</h2>
        </div>
        <div class="grid grid--3">
            <div class="info-tile">
                <span class="usp__icon"><?= icon('clock') ?></span>
                <h4 class="mt-sm">Connection times that are too tight</h4>
                <p>A 60-minute connection in Delhi or Doha is legal but not realistic with checked bags. We quote the
                   sensible connection even when it is not the cheapest one, and tell you what the difference buys.</p>
            </div>
            <div class="info-tile">
                <span class="usp__icon"><?= icon('briefcase') ?></span>
                <h4 class="mt-sm">Baggage bought at the airport</h4>
                <p>An extra 20 kg costs a fraction as much when added at booking. On Gulf and South-East Asian routes
                   this is routinely the biggest avoidable cost of the trip.</p>
            </div>
            <div class="info-tile">
                <span class="usp__icon"><?= icon('passport') ?></span>
                <h4 class="mt-sm">Passport validity at check-in</h4>
                <p>Six months beyond your entry date, counted from the travel date and not from today. Airlines enforce
                   it at the desk and will deny boarding. We check it before issuing.</p>
            </div>
        </div>
    </div>
</section>
