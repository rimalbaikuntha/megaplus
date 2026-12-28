<div class="page-head">
    <div class="shell">
        <?= partial('partials/breadcrumbs') ?>
        <h1>Booking terms &amp; conditions</h1>
        <p class="lead">Deposits, balances, cancellations, changes and the limits of what we can be responsible for.
           Last reviewed <?= e(date('F Y')) ?>.</p>
    </div>
</div>

<section class="section">
    <div class="shell shell--narrow">
        <div class="alert alert--warn">
            <?= icon('alert') ?>
            <span><strong>These are template terms.</strong> They describe how we intend to work, but the terms that
            bind a booking are the ones issued with your confirmation invoice. Where the two differ, the invoice
            governs. Read it before you pay a deposit.</span>
        </div>

        <div class="prose mt-lg">
            <h2>1. Making a booking</h2>
            <p>Nothing on this website is a booking. Sending an inquiry starts a conversation; a booking exists only
               when we have issued a written confirmation and received the deposit. Prices quoted before
               confirmation are indicative and can move with airfares, exchange rates and hotel availability.</p>

            <h2>2. Deposit and balance</h2>
            <p>A deposit of 25% of the trip cost confirms a booking, unless the confirmation says otherwise. The
               balance is due 21 days before departure. For trips involving issued air tickets, non-refundable hotel
               rates or permits, a larger deposit may be required and will be stated before you pay anything.</p>

            <h2>3. What the price includes</h2>
            <p>Exactly what the inclusions list on your confirmation says, and nothing beyond it. The exclusions list
               is equally binding. Prices are per person on twin-sharing occupancy unless stated; single occupancy
               carries a supplement that we will quote before you book.</p>

            <h2>4. Changes you make</h2>
            <p>We will always try to accommodate a change. Where suppliers charge us a fee, we pass it on at cost
               and tell you the amount before applying it. We do not add our own change fee.</p>

            <h2>5. Cancellation by you</h2>
            <p>Cancellation charges reflect what we have already committed on your behalf. As a guide: more than 45
               days before departure, the deposit is forfeited; 45 to 22 days, 50% of the trip cost; 21 to 8 days,
               75%; 7 days or fewer, 100%. Issued air tickets, permits and non-refundable hotel rates follow their
               own supplier rules and are usually not recoverable at any notice.</p>
            <p>Where we recover money from a supplier after you cancel, we refund it to you. We do not keep it.</p>

            <h2>6. Changes or cancellation by us</h2>
            <p>Occasionally we must change an itinerary — a road closes, a flight is cancelled, a hotel fails an
               inspection, the weather makes a route unsafe. We will offer a comparable alternative. If we cancel a
               trip outright for a reason within our control, you receive a full refund.</p>
            <p>If a change materially reduces what you are getting, we will tell you plainly and offer either the
               alternative, a credit, or a refund of the affected portion.</p>

            <h2>7. Force majeure</h2>
            <p>Earthquake, flood, landslide, strike, political disruption, epidemic, airspace closure and similar
               events outside anyone's control are not grounds for a refund of money already paid to suppliers.
               We will work to recover what can be recovered and to re-book you where possible, and we will be
               transparent about what each supplier will and will not return.</p>

            <h2>8. Insurance</h2>
            <p>Comprehensive travel insurance is a condition of travelling with us on trekking, climbing and
               adventure itineraries, and strongly recommended on every other trip. For high-altitude trekking the
               policy must explicitly cover your maximum altitude and helicopter evacuation. We will check your
               certificate; we are not your insurer and cannot pay a claim on an insurer's behalf.</p>

            <h2>9. Passports, visas and health</h2>
            <p>Valid travel documents are your responsibility. We will advise, prepare files and tell you honestly
               how an application reads, but visa decisions rest entirely with the issuing mission. A refused visa
               does not cancel supplier charges already incurred, which is why we do not buy non-refundable tickets
               before a decision.</p>

            <h2>10. Behaviour and safety</h2>
            <p>Guides and trip leaders may require a traveller to descend, withdraw or leave a trip where there is a
               genuine safety or medical concern, or where behaviour puts others at risk. That decision is final and
               is made for safety, not convenience. No refund is due in those circumstances, though we will help with
               onward arrangements.</p>

            <h2>11. Liability</h2>
            <p>We act as an agent for the airlines, hotels and ground operators who deliver your trip, and we select
               them with care. We are responsible for the arrangements we make and for our own negligence. We are not
               liable for loss, injury or delay caused by a supplier's own act or by events outside our reasonable
               control. Nothing here limits any liability that Nepali law does not allow us to limit.</p>

            <h2>12. Complaints</h2>
            <p>Tell your guide or our 24-hour line while you are travelling — most problems can be fixed on the spot
               and almost none can be fixed afterwards. If something is still unresolved when you return, write to
               <a href="mailto:<?= e(config('company.email')) ?>"><?= e(config('company.email')) ?></a> within 28 days
               and we will reply within 14 working days.</p>

            <h2>13. Governing law</h2>
            <p>These terms are governed by the laws of Nepal, and the courts of Kathmandu have jurisdiction.</p>

            <h2>14. Company details</h2>
            <p><?= e(config('company.legal_name')) ?><br>
               <?= e(config('company.license_no')) ?> · PAN <?= e(config('company.pan_no')) ?><br>
               <?= e(config('company.address')) ?>, <?= e(config('company.city')) ?>, <?= e(config('company.country')) ?></p>
        </div>
    </div>
</section>
