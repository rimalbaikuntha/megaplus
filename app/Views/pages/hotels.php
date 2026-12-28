<?php
/** @var array $destinations */
?>
<section class="page-hero">
    <?= picture('/assets/img/pages/hotels.jpg', '', '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= icon('bed') ?> Accommodation</span>
        <h1 class="page-hero__title">Hotels booked by someone who has seen the rooms</h1>
        <p class="page-hero__sub">
            Contracted rates in Nepal and across Asia, the Gulf, the Indian Ocean and Europe. Tell us the destination,
            dates and budget, and we come back with three options you can actually compare.
        </p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="article-layout">
            <div>
                <div class="panel">
                    <h2 class="panel__title"><?= icon('bed') ?> Hotel inquiry</h2>
                    <p class="lead mb-lg">No payment now. We hold the room on a refundable basis until you confirm.</p>

                    <div id="hotelFormResult" class="hide"></div>

                    <form id="hotelForm" class="stack" action="<?= e(url('/inquiry')) ?>" method="post"
                          data-ajax data-success-target="#hotelFormResult">
                        <?= csrf_field() ?>
                        <input type="hidden" name="type" value="hotel">
                        <input type="hidden" name="page" value="<?= attr($GLOBALS['mp_path'] ?? '/hotels') ?>">
                        <div style="position:absolute;left:-9999px" aria-hidden="true">
                            <label>Company website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                        </div>

                        <div class="field">
                            <label class="field__label" for="hotelDest">Destination <span class="req">*</span></label>
                            <input class="input" type="text" id="hotelDest" name="destination" required list="hotelDestList"
                                   placeholder="Pokhara, Bangkok, Dubai…" data-wa-field="Destination">
                            <datalist id="hotelDestList">
                                <?php foreach ($destinations as $destination): ?>
                                    <option value="<?= attr($destination['name']) ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>

                        <div class="grid grid--2" data-date-pair>
                            <div class="field">
                                <label class="field__label" for="hotelIn">Check in <span class="req">*</span></label>
                                <input class="input" type="date" id="hotelIn" name="travel_date"
                                       min="<?= e(date('Y-m-d')) ?>" required data-date-from data-wa-field="Check in">
                            </div>
                            <div class="field">
                                <label class="field__label" for="hotelOut">Check out</label>
                                <input class="input" type="date" id="hotelOut" name="return_date"
                                       min="<?= e(date('Y-m-d')) ?>" data-date-to data-wa-field="Check out">
                            </div>
                        </div>

                        <div class="grid grid--2">
                            <div class="field">
                                <label class="field__label">Guests</label>
                                <div class="grid grid--2" style="gap:.6rem">
                                    <div class="counter" data-counter data-min="1" data-max="30">
                                        <span class="counter__label"><?= e(__('form.adults')) ?></span>
                                        <input type="hidden" name="travellers_adults" value="2" data-wa-field="Adults">
                                        <span class="counter__controls">
                                            <button class="counter__btn" type="button" data-counter-minus aria-label="Fewer adults">&minus;</button>
                                            <span class="counter__value" data-counter-value>2</span>
                                            <button class="counter__btn" type="button" data-counter-plus aria-label="More adults">+</button>
                                        </span>
                                    </div>
                                    <div class="counter" data-counter data-min="0" data-max="20">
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
                            <div class="field">
                                <label class="field__label">Rooms</label>
                                <div class="counter" data-counter data-min="1" data-max="20">
                                    <span class="counter__label">Rooms needed</span>
                                    <input type="hidden" name="rooms" value="1" data-wa-field="Rooms">
                                    <span class="counter__controls">
                                        <button class="counter__btn" type="button" data-counter-minus aria-label="Fewer rooms">&minus;</button>
                                        <span class="counter__value" data-counter-value>1</span>
                                        <button class="counter__btn" type="button" data-counter-plus aria-label="More rooms">+</button>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid--2">
                            <div class="field">
                                <label class="field__label" for="hotelCat">Hotel category</label>
                                <select class="select" id="hotelCat" name="hotel_category" data-wa-field="Category">
                                    <option value="">No preference</option>
                                    <option value="budget">Budget / guesthouse</option>
                                    <option value="3-star">3 star</option>
                                    <option value="4-star">4 star</option>
                                    <option value="5-star">5 star</option>
                                    <option value="resort">Resort or villa</option>
                                    <option value="boutique">Boutique or heritage</option>
                                </select>
                            </div>
                            <div class="field">
                                <label class="field__label" for="hotelMeal">Meal plan</label>
                                <select class="select" id="hotelMeal" name="meal_plan" data-wa-field="Meals">
                                    <option value="">No preference</option>
                                    <option value="room-only">Room only</option>
                                    <option value="breakfast">Breakfast included</option>
                                    <option value="half-board">Half board</option>
                                    <option value="full-board">Full board</option>
                                    <option value="all-inclusive">All inclusive</option>
                                </select>
                            </div>
                        </div>

                        <div class="field">
                            <label class="field__label" for="hotelBudget">Budget per room, per night</label>
                            <select class="select" id="hotelBudget" name="budget_band" data-wa-field="Budget">
                                <option value="">Tell us later</option>
                                <option value="0-4000">Under NPR 4,000</option>
                                <option value="4000-9000">NPR 4,000 – 9,000</option>
                                <option value="9000-18000">NPR 9,000 – 18,000</option>
                                <option value="18000-35000">NPR 18,000 – 35,000</option>
                                <option value="35000+">NPR 35,000+</option>
                            </select>
                        </div>

                        <div class="grid grid--2">
                            <div class="field">
                                <label class="field__label" for="hotelName"><?= e(__('form.name')) ?> <span class="req">*</span></label>
                                <input class="input" type="text" id="hotelName" name="name" required autocomplete="name" data-wa-field="Name">
                            </div>
                            <div class="field">
                                <label class="field__label" for="hotelPhone"><?= e(__('form.phone')) ?> <span class="req">*</span></label>
                                <input class="input" type="tel" id="hotelPhone" name="phone" required autocomplete="tel" placeholder="+977 98…" data-wa-field="Phone">
                            </div>
                        </div>

                        <div class="field">
                            <label class="field__label" for="hotelEmail"><?= e(__('form.email')) ?> <span class="req">*</span></label>
                            <input class="input" type="email" id="hotelEmail" name="email" required autocomplete="email" data-wa-field="Email">
                        </div>

                        <div class="field">
                            <label class="field__label" for="hotelNotes">Preferences</label>
                            <textarea class="textarea" id="hotelNotes" name="message" data-wa-field="Notes"
                                      placeholder="Lake-facing room, quiet floor, connecting rooms, late check-out, walking distance to the old town…"></textarea>
                        </div>

                        <label class="check">
                            <input type="checkbox" name="consent" value="1" required>
                            <span>I agree to be contacted about this inquiry. See our <a href="<?= e(url('/privacy-policy')) ?>">privacy policy</a>.</span>
                        </label>

                        <div class="cluster">
                            <button class="btn btn--ocean btn--lg" type="submit" data-busy="<?= e(__('form.submitting')) ?>">
                                <?= icon('bed') ?> Request options
                            </button>
                            <button class="btn btn--whatsapp btn--lg" type="button" data-wa-compose="#hotelForm">
                                <?= icon('whatsapp') ?> Send on WhatsApp
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <aside class="pkg-sticky">
                <div class="panel">
                    <h3 class="panel__title"><?= icon('check-circle') ?> What you get back</h3>
                    <ul class="ticklist">
                        <li>Three options at different price points, not a list of twenty</li>
                        <li>The actual room category, with what the view is</li>
                        <li>Total for the whole stay, taxes and city levies included</li>
                        <li>The cancellation deadline, in writing</li>
                    </ul>
                </div>

                <div class="panel panel--navy">
                    <h3 class="panel__title"><?= icon('headset') ?> Part of a bigger trip?</h3>
                    <p>Hotels booked as part of a package usually land cheaper than booking them separately, because our contracted rates apply.</p>
                    <a class="btn btn--gold btn--block" href="<?= e(url('/plan-your-trip')) ?>"><?= icon('route') ?> Plan the whole trip</a>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="section section--mist">
    <div class="shell">
        <div class="section-head section-head--split">
            <div>
                <span class="eyebrow">Where we book most</span>
                <h2>Destinations with contracted rates</h2>
            </div>
            <a class="btn btn--ghost" href="<?= e(url('/destinations')) ?>"><?= e(__('common.view_all')) ?> <?= icon('arrow-right') ?></a>
        </div>
        <div class="grid grid--4">
            <?php foreach ($destinations as $destination): ?>
                <?= partial('partials/destination-card', ['destination' => $destination]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
