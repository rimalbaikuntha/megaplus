# Mega Plus Travels & Tours — website

A plain HTML, CSS and JavaScript website. No build step, no database, no server code.
Double-click `index.html` and it works. Push it to GitHub and Vercel serves it as-is.

---

## Open it on your computer

Double-click **`index.html`**. Every link, image and page works straight from the folder —
there is nothing to install and nothing to start.

## Put it on Vercel

1. Push this folder to a GitHub repository.
2. On [vercel.com](https://vercel.com) choose **Add New → Project** and pick the repository.
3. Leave every build setting empty — framework **Other**, no build command, no output directory.
4. Deploy.

Vercel serves `index.html` at the root and every other page at its own path, for example
`/packages.html` and `/destinations/pokhara.html`. `404.html` is used automatically for
addresses that do not exist.

Each later `git push` to `main` redeploys the site.

---

## What is in the folder

```
index.html              Home
destinations.html       All 20 destinations, filterable
packages.html           All 25 trips, filterable and sortable
offers.html             Trips with a live discount
experiences.html        The eight travel styles
blog.html               All 10 travel guides
flights.html            Air ticketing
hotels.html             Hotel and resort booking
visa-services.html      Visa and documentation services
plan-your-trip.html     Trip planner with budget estimator
about.html              About the company
contact.html            Office details, map and inquiry form
wishlist.html           Trips the visitor saved (kept in their browser)
privacy-policy.html     Privacy policy
terms.html              Booking terms
404.html                Shown when a page is not found

destinations/           One page per destination        (20 files)
packages/               One page per trip               (25 files)
packages/…-itinerary.html   Printable day-by-day sheet  (25 files)
experiences/            One page per travel style        (8 files)
blog/                   One page per article            (10 files)
visa-services/          One page per service             (5 files)

assets/css/style.css    All of the styling, one file
assets/js/main.js       Menus, sliders, filters, forms, wishlist
assets/img/             Every photograph, as .jpg and .webp
assets/img/brand/       The logo and the app icons (see below)
favicon.svg  favicon.ico  site.webmanifest
```

109 HTML pages in total.

---

## The logo

The wordmark is the company's own artwork, cleaned up: the white background is gone, the
JPEG speckle is gone, and every shape is snapped to the four brand colours — green
`#22C50A`, orange `#FD6C01`, red `#E40C0C` and near-black `#0E1114`.

| File | What it is |
|---|---|
| `assets/img/brand/logo.png` | The wordmark with the black company line — for white and light surfaces |
| `assets/img/brand/logo-light.png` | The same wordmark with a white company line — for the navy surfaces |
| `assets/img/brand/logo-full.png` | The full-resolution master, 1198 px wide, for print and artwork |
| `assets/img/brand/logo-mark.png` | The square mark on its own |
| `assets/img/brand/icon-192.png`, `icon-512.png` | App icons for the manifest |
| `assets/img/brand/icon-maskable-512.png` | Android maskable icon, art kept clear of the crop |
| `assets/img/brand/apple-touch-icon.png` | Home-screen icon for iOS |
| `favicon.svg`, `favicon.ico` | Browser tab icons |

Both tone variants sit in the markup at once and the stylesheet shows whichever the
surface needs, so nothing has to be swapped by hand:

```html
<a class="logo" href="index.html">
    <span class="logo__img">
        <img class="logo__img-on-light" src="assets/img/brand/logo.png" ...>
        <img class="logo__img-on-dark"  src="assets/img/brand/logo-light.png" ...>
    </span>
</a>
```

To resize it, set `--logo-h` on the `.logo` element — the stylesheet already does this for
the header, the mobile menu, the footer and small screens.

---

## Editing the site

Everything is ordinary HTML. Open a file in any editor and change the text.

**Colours, spacing and fonts** live at the top of `assets/css/style.css`, in the `:root`
block — change a value there and it applies everywhere.

**The header, footer and contact details** are repeated in every HTML file. To change one
across the whole site, use your editor's *Find and Replace in Files* and replace it
everywhere at once.

Already set to the real details:

| Value | Where it appears |
|---|---|
| `+977-9709139100` | Phone and WhatsApp, on every page |
| `9779709139100` | The number inside the `wa.me` WhatsApp links |
| `https://www.facebook.com/megaplustravelsandtours/` | The Facebook icon in the footer, and the contact page |
| `Bansidhar Marga`, Kathmandu | Footer, contact page, about page |
| `27.7253088,85.3373429` | The map embed and the "Open in Maps" link on the contact page |
| `Ramesh Bidari`, Founder & Chief Executive Officer | `about.html` and the registration panel on `contact.html` |

Still placeholders — replace these before going live:

| Placeholder in the files | What it is |
|---|---|
| `info@megaplustours.com` | General email, and where every form sends |
| `sales@megaplustours.com` | Sales email |
| `Tourism Licence No. 0000/2024` | Licence number in the footer and on the contact page |
| `600000000` | PAN number in the footer and on the contact page |
| `https://instagram.com/` and the other social links | Social profiles in the footer — Facebook already points at the real page |
| `@megaplustours` | Twitter/X handle in the page metadata |

The testimonials on the site are written samples, not real customer reviews. Replace them
with genuine feedback, or delete those sections, before the site goes live.

---

## How the forms work

There is no server, so nothing can be posted anywhere. Every inquiry form opens the
visitor's email app with the subject and all the filled-in fields ready to send, addressed
to `info@megaplustours.com`. Beside each form is a WhatsApp button that does the same thing
in WhatsApp, and phone and email buttons that need no form at all.

To change the address the forms write to, replace `info@megaplustours.com` everywhere.

If you later want inquiries delivered to an inbox without the visitor's email app opening,
a free form service such as Formspree or Web3Forms works by changing one `action`
attribute per form — but the site needs nothing of the sort to function.

---

## Prices and currency

All prices are in Nepalese rupees and are written directly into the HTML, for example
`Rs. 165,000`. To change a price, edit the page for that trip — it appears on the trip's own
page, on `packages.html`, and on `offers.html` if it is discounted.

Discount end dates on `offers.html` are plain text. Nothing expires by itself any more, so
remove an offer by hand when it ends.

---

## What the JavaScript does

`assets/js/main.js` is one plain file, no libraries and no framework. It runs the mobile
menu, the home-page slideshow, the tabs and accordions on trip pages, the image lightbox,
the filters on the packages, destinations and blog pages, the budget estimator on the
planner, the saved-trips list (stored in the visitor's own browser), and the email and
WhatsApp buttons on the forms.

If a visitor has JavaScript switched off, every page still reads and every link still works.

## Browser support

Current versions of Chrome, Edge, Firefox and Safari, on desktop and mobile. Photographs
are served as WebP with a JPEG fallback, so older browsers still see images.
