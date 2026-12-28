<div class="page-head">
    <div class="shell">
        <?= partial('partials/breadcrumbs') ?>
        <h1>Privacy policy</h1>
        <p class="lead">What we collect, why, how long we keep it, and how to have it removed. Last reviewed <?= e(date('F Y')) ?>.</p>
    </div>
</div>

<section class="section">
    <div class="shell shell--narrow">
        <div class="prose">
            <p><strong><?= e(config('company.legal_name')) ?></strong> (&ldquo;we&rdquo;) operates this website.
               This page explains what happens to the information you give us. It is written to be read, not to
               protect us — if anything here is unclear, ask and we will explain it plainly.</p>

            <h2>What we collect</h2>
            <p>When you send an inquiry through any form on this site, we collect the name, email address, phone
               number and trip details you type into it, together with the page you sent it from, your IP address,
               your browser's user-agent string and the language you were viewing the site in. Nothing is collected
               that you did not either type or send automatically as part of the request.</p>
            <p>If you subscribe to the newsletter we store your email address, your name if you gave one, and where
               you subscribed from.</p>
            <p>We record anonymous page-view counts to understand which pages are useful. Visitors are counted using
               a one-way hash that changes daily and cannot be traced back to you or linked across days.</p>

            <h2>What we do not collect</h2>
            <p>We do not take payments on this website, so no card or bank details pass through it. We do not buy
               contact lists, and we do not sell, rent or trade yours. Your wishlist is stored in your own browser
               and never reaches our servers.</p>

            <h2>Why we hold it</h2>
            <p>To answer your inquiry, to arrange and operate the travel you book, to meet the record-keeping rules
               that apply to a licensed travel agency in Nepal, and — only if you asked for it — to send you the
               newsletter.</p>

            <h2>Who else sees it</h2>
            <p>Only the people who need to in order to deliver your trip: airlines, hotels, ground operators,
               insurers and, where a visa application is involved, the relevant embassy or visa centre. We pass on
               the minimum each one needs. Where your trip is abroad, that necessarily means your details leave
               Nepal.</p>
            <p>If this site is configured to use Google Analytics, Google receives anonymised usage data subject to
               its own policies. IP anonymisation is enabled. You can block it with any standard content blocker and
               the site will work exactly as before.</p>

            <h2>How long we keep it</h2>
            <p>Inquiries that do not lead to a booking: two years, then deleted. Bookings: seven years, which is what
               Nepali tax and tourism record-keeping requires. Newsletter subscriptions: until you unsubscribe.
               Analytics: 14 months.</p>

            <h2>Your choices</h2>
            <p>You can ask us at any time to show you what we hold about you, correct it, or delete it. Email
               <a href="mailto:<?= e(config('company.email')) ?>"><?= e(config('company.email')) ?></a> and we will
               respond within seven working days. The only thing we may be unable to delete immediately is the record
               of a completed booking, where the law requires us to keep it for the period above.</p>
            <p>Every newsletter has a one-click unsubscribe link. It works, and it takes effect immediately.</p>

            <h2>Cookies</h2>
            <p>This site sets a session cookie so forms work securely, and remembers your chosen language and display
               currency. Those are the only cookies we set ourselves. If analytics is enabled, Google sets its own —
               you can refuse them without losing any functionality here.</p>

            <h2>Security</h2>
            <p>Form submissions are protected against cross-site request forgery, passwords in our staff system are
               hashed and never stored in readable form, and the database is accessible only to staff accounts with a
               business reason. No system is perfect; if we ever discover a breach affecting your data, we will tell
               you.</p>

            <h2>Contact</h2>
            <p><?= e(config('company.legal_name')) ?><br>
               <?= e(config('company.address')) ?>, <?= e(config('company.city')) ?>, <?= e(config('company.country')) ?><br>
               <a href="mailto:<?= e(config('company.email')) ?>"><?= e(config('company.email')) ?></a> ·
               <a href="<?= e(tel_link()) ?>"><?= e(config('company.phone')) ?></a></p>
        </div>
    </div>
</section>
