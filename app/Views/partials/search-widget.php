<?php
/**
 * The homepage search widget: three tabs over one card.
 * Trips searches the catalogue; Flights and Hotels raise inquiries.
 *
 * @var bool|null $float
 */
use App\Models\Destination;
use App\Models\Package;

$destinations = Destination::published();
$float = $float ?? true;
$today = date('Y-m-d');
$soon  = date('Y-m-d', strtotime('+21 days'));
?>
<div class="searchbox <?= $float ? 'searchbox--float' : '' ?>" data-searchbox data-tabs>

    <div class="searchbox__tabs" role="tablist" aria-label="<?= e(__('search.title')) ?>">
        <button class="searchbox__tab is-active" type="button" role="tab" aria-selected="true" data-tab="trips">
            <?= icon('compass') ?> Tours &amp; Packages
        </button>
        <button class="searchbox__tab" type="button" role="tab" aria-selected="false" data-tab="flights">
            <?= icon('plane-takeoff') ?> <?= e(__('nav.flights')) ?>
        </button>
        <button class="searchbox__tab" type="button" role="tab" aria-selected="false" data-tab="hotels">
            <?= icon('bed') ?> <?= e(__('nav.hotels')) ?>
        </button>
    </div>

    <!-- ----------------------------------------------------------- trips -->
    <div class="searchbox__panel is-active" data-panel="trips" role="tabpanel">
        <form action="<?= e(url('/packages')) ?>" method="get" class="searchgrid">

            <div class="field field--icon">
                <label class="field__label" for="s-destination"><?= e(__('search.destination')) ?></label>
                <?= icon('map-pin') ?>
                <input class="input" type="text" id="s-destination" name="q" list="destinationList"
                       placeholder="<?= e(__('search.destination.ph')) ?>" autocomplete="off">
                <datalist id="destinationList">
                    <?php foreach ($destinations as $d): ?>
                        <option value="<?= attr($d['name']) ?>"><?= e((string) $d['country']) ?></option>
                    <?php endforeach; ?>
                </datalist>
            </div>

            <div class="field field--icon">
                <label class="field__label" for="s-from"><?= e(__('search.from')) ?></label>
                <?= icon('plane-takeoff') ?>
                <input class="input" type="text" id="s-from" name="from" value="Kathmandu"
                       placeholder="<?= e(__('search.from.ph')) ?>">
            </div>

            <div class="field">
                <label class="field__label" for="s-date"><?= e(__('search.date')) ?></label>
                <input class="input" type="date" id="s-date" name="date" min="<?= e($today) ?>">
            </div>

            <div class="field">
                <label class="field__label" for="s-travellers"><?= e(__('search.travellers')) ?></label>
                <div class="counter" data-counter data-min="1" data-max="30">
                    <span class="counter__label"><?= e(__('search.travellers_p')) ?></span>
                    <input type="hidden" name="travellers" value="2">
                    <span class="counter__controls">
                        <button class="counter__btn" type="button" data-counter-minus aria-label="Fewer travellers">&minus;</button>
                        <span class="counter__value" data-counter-value>2</span>
                        <button class="counter__btn" type="button" data-counter-plus aria-label="More travellers">+</button>
                    </span>
                </div>
            </div>

            <div class="field">
                <label class="field__label" for="s-category"><?= e(__('search.category')) ?></label>
                <select class="select" id="s-category" name="category">
                    <option value=""><?= e(__('search.any')) ?></option>
                    <?php foreach (Package::CATEGORIES as $key => $meta): ?>
                        <option value="<?= e($key) ?>"><?= e($meta['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field field--submit">
                <button class="btn btn--gold btn--block btn--lg" type="submit">
                    <?= icon('search') ?> <?= e(__('search.submit')) ?>
                </button>
            </div>
        </form>
    </div>

    <!-- --------------------------------------------------------- flights -->
    <div class="searchbox__panel" data-panel="flights" role="tabpanel">
        <form action="<?= e(url('/inquiry')) ?>" method="post" data-ajax data-success-target="#searchFlightResult" class="stack">
            <?= csrf_field() ?>
            <input type="hidden" name="type" value="flight">
            <input type="hidden" name="source" value="home_search">

            <div class="pills mb-md">
                <label class="pill-radio">
                    <input type="radio" name="trip_type" value="round_trip" checked data-trip-type>
                    <span>Round trip</span>
                </label>
                <label class="pill-radio">
                    <input type="radio" name="trip_type" value="one_way" data-trip-type>
                    <span>One way</span>
                </label>
            </div>

            <div class="searchgrid" data-date-pair>
                <div class="field field--icon">
                    <label class="field__label" for="f-from">From</label>
                    <?= icon('plane-takeoff') ?>
                    <input class="input" type="text" id="f-from" name="departure_city" value="Kathmandu (KTM)" required>
                </div>
                <div class="field field--icon">
                    <label class="field__label" for="f-to">To</label>
                    <?= icon('map-pin') ?>
                    <input class="input" type="text" id="f-to" name="destination" placeholder="Bangkok, Dubai, Delhi…" required>
                </div>
                <div class="field">
                    <label class="field__label" for="f-depart">Departure</label>
                    <input class="input" type="date" id="f-depart" name="travel_date" min="<?= e($today) ?>" data-date-from required>
                </div>
                <div class="field" data-return-field>
                    <label class="field__label" for="f-return">Return</label>
                    <input class="input" type="date" id="f-return" name="return_date" min="<?= e($today) ?>" data-date-to>
                </div>
                <div class="field">
                    <label class="field__label" for="f-class">Class</label>
                    <select class="select" id="f-class" name="travel_class">
                        <option value="economy">Economy</option>
                        <option value="premium_economy">Premium economy</option>
                        <option value="business">Business</option>
                        <option value="first">First</option>
                    </select>
                </div>
                <div class="field">
                    <label class="field__label" for="f-adults">Passengers</label>
                    <div class="counter" data-counter data-min="1" data-max="20">
                        <span class="counter__label">Adults</span>
                        <input type="hidden" name="travellers_adults" value="1">
                        <span class="counter__controls">
                            <button class="counter__btn" type="button" data-counter-minus aria-label="Fewer adults">&minus;</button>
                            <span class="counter__value" data-counter-value>1</span>
                            <button class="counter__btn" type="button" data-counter-plus aria-label="More adults">+</button>
                        </span>
                    </div>
                </div>
            </div>

            <div class="searchgrid">
                <div class="field field--icon">
                    <label class="field__label" for="f-name"><?= e(__('form.name')) ?></label>
                    <?= icon('user') ?>
                    <input class="input" type="text" id="f-name" name="name" required>
                </div>
                <div class="field field--icon">
                    <label class="field__label" for="f-phone"><?= e(__('form.phone')) ?></label>
                    <?= icon('phone') ?>
                    <input class="input" type="tel" id="f-phone" name="phone" required>
                </div>
                <div class="field field--icon">
                    <label class="field__label" for="f-email"><?= e(__('form.email')) ?></label>
                    <?= icon('mail') ?>
                    <input class="input" type="email" id="f-email" name="email" required>
                </div>
                <div class="field field--submit">
                    <button class="btn btn--ocean btn--block btn--lg" type="submit" data-busy="<?= e(__('form.submitting')) ?>">
                        <?= icon('plane') ?> Get fare options
                    </button>
                </div>
            </div>
            <p class="form-note">We reply with live fares from our GDS and consolidator contracts. No payment at this stage.</p>
            <div id="searchFlightResult" class="hide"></div>
        </form>
    </div>

    <!-- ---------------------------------------------------------- hotels -->
    <div class="searchbox__panel" data-panel="hotels" role="tabpanel">
        <form action="<?= e(url('/inquiry')) ?>" method="post" data-ajax data-success-target="#searchHotelResult" class="stack">
            <?= csrf_field() ?>
            <input type="hidden" name="type" value="hotel">
            <input type="hidden" name="source" value="home_search">

            <div class="searchgrid" data-date-pair>
                <div class="field field--icon">
                    <label class="field__label" for="h-dest">Destination</label>
                    <?= icon('map-pin') ?>
                    <input class="input" type="text" id="h-dest" name="destination" placeholder="City, area or hotel name" required>
                </div>
                <div class="field">
                    <label class="field__label" for="h-in">Check in</label>
                    <input class="input" type="date" id="h-in" name="travel_date" min="<?= e($today) ?>" data-date-from required>
                </div>
                <div class="field">
                    <label class="field__label" for="h-out">Check out</label>
                    <input class="input" type="date" id="h-out" name="return_date" min="<?= e($today) ?>" data-date-to required>
                </div>
                <div class="field">
                    <label class="field__label" for="h-rooms">Rooms</label>
                    <div class="counter" data-counter data-min="1" data-max="20">
                        <span class="counter__label">Rooms</span>
                        <input type="hidden" name="rooms" value="1">
                        <span class="counter__controls">
                            <button class="counter__btn" type="button" data-counter-minus aria-label="Fewer rooms">&minus;</button>
                            <span class="counter__value" data-counter-value>1</span>
                            <button class="counter__btn" type="button" data-counter-plus aria-label="More rooms">+</button>
                        </span>
                    </div>
                </div>
                <div class="field">
                    <label class="field__label" for="h-guests">Guests</label>
                    <div class="counter" data-counter data-min="1" data-max="40">
                        <span class="counter__label">Guests</span>
                        <input type="hidden" name="travellers_adults" value="2">
                        <span class="counter__controls">
                            <button class="counter__btn" type="button" data-counter-minus aria-label="Fewer guests">&minus;</button>
                            <span class="counter__value" data-counter-value>2</span>
                            <button class="counter__btn" type="button" data-counter-plus aria-label="More guests">+</button>
                        </span>
                    </div>
                </div>
                <div class="field">
                    <label class="field__label" for="h-cat">Hotel category</label>
                    <select class="select" id="h-cat" name="hotel_category">
                        <option value="">Any</option>
                        <option value="3">3 star</option>
                        <option value="4">4 star</option>
                        <option value="5">5 star</option>
                        <option value="resort">Resort</option>
                        <option value="boutique">Boutique / heritage</option>
                        <option value="apartment">Apartment / villa</option>
                    </select>
                </div>
            </div>

            <div class="searchgrid">
                <div class="field">
                    <label class="field__label" for="h-budget">Budget per night</label>
                    <select class="select" id="h-budget" name="budget_band">
                        <option value="">No preference</option>
                        <option value="0-6000">Under NPR 6,000</option>
                        <option value="6000-12000">NPR 6,000 – 12,000</option>
                        <option value="12000-25000">NPR 12,000 – 25,000</option>
                        <option value="25000-50000">NPR 25,000 – 50,000</option>
                        <option value="50000+">NPR 50,000+</option>
                    </select>
                </div>
                <div class="field field--icon">
                    <label class="field__label" for="h-name"><?= e(__('form.name')) ?></label>
                    <?= icon('user') ?>
                    <input class="input" type="text" id="h-name" name="name" required>
                </div>
                <div class="field field--icon">
                    <label class="field__label" for="h-phone"><?= e(__('form.phone')) ?></label>
                    <?= icon('phone') ?>
                    <input class="input" type="tel" id="h-phone" name="phone" required>
                </div>
                <div class="field field--submit">
                    <button class="btn btn--ocean btn--block btn--lg" type="submit" data-busy="<?= e(__('form.submitting')) ?>">
                        <?= icon('bed') ?> Check availability
                    </button>
                </div>
            </div>
            <p class="form-note">We hold rooms with our contracted hotels and come back with options and real rates.</p>
            <div id="searchHotelResult" class="hide"></div>
        </form>
    </div>
</div>
