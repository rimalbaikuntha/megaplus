# Mega Plus Tours and Travels

A complete travel booking and tourism platform — public website plus staff
dashboard — written in plain PHP 8 with no framework, no Composer and no build
step. Copy the folder onto a cPanel account, point the domain at `public/`, and
it runs.

---

## What is in the box

**Public site**

| Area | Pages |
|---|---|
| Home | Hero, search widget, featured destinations and packages, experiences, offers, testimonials, blog teasers |
| Destinations | Index with region/category filters, detail page per destination |
| Packages | Marketplace with category, price, duration and difficulty filters; detail page with itinerary, inclusions, exclusions, gallery, FAQs; printable itinerary |
| Experiences | Eight themed collections with their own landing pages |
| Services | Flight inquiry, hotel inquiry, visa and travel assistance (five sub-pages) |
| Planning | Build Your Own Trip, budget estimator, wishlist, inquiry tracking |
| Content | Travel blog with categories and search, about, contact, privacy, terms |
| Machine-readable | `sitemap.xml`, `robots.txt`, JSON-LD on every page type |

**Admin dashboard** (`/admin`)

Overview with the inquiry pipeline and 30-day traffic; inquiries (filter,
assign, quote, reply by email, export to CSV); destinations, packages,
experiences, testimonials, blog posts and banners (full CRUD from one
declarative field map); media library; newsletter subscribers; analytics; staff
accounts with four roles; settings.

**Content that ships with it**

20 destinations, 25 packages with full itineraries, 8 experiences, 12
testimonials, 10 blog posts, 7 banners, 6 sample inquiries, and 304 image files
— 73 photographs, each saved as JPG and WebP at two widths, plus the brand
marks, favicon and social-sharing card.

> The sample inquiries, the testimonials and every contact detail are
> placeholders. Replace or delete them before launch — see
> [Before you go live](#before-you-go-live).

---

## Requirements

- PHP 8.1 or newer (built and tested on 8.3) with `pdo`, `pdo_sqlite` or `pdo_mysql`, `mbstring`,
  `fileinfo`, `json` and `openssl`. No GD or Imagick needed.
- Apache with `mod_rewrite` (the shipped `.htaccess`), or Nginx with an
  equivalent front-controller rule.
- MySQL 5.7+ / MariaDB 10.3+ if you choose MySQL. SQLite needs nothing.

No Node.js, no npm, no Composer. The CSS and JavaScript are hand-written and
served as they are.

---

## Install locally (XAMPP, MAMP, or the built-in server)

```bash
cp .env.example .env
# edit .env: set APP_URL, and generate APP_KEY with
#   php -r "echo bin2hex(random_bytes(32));"

php database/install.php          # creates the schema and loads the content
php -S 127.0.0.1:8000 -t public public/router.php
```

Open <http://127.0.0.1:8000>. The dashboard is at `/admin`; the installer
prints the starter login.

`router.php` exists only for PHP's built-in server — Apache uses
`public/.htaccess` instead.

---

## Deploy to cPanel shared hosting

1. **Upload.** Put the whole project *above* `public_html`, for example in
   `/home/USER/megaplus`. Only `public/` should be reachable from the web.
2. **Point the domain at `public/`.** In cPanel → *Domains*, set the document
   root of the domain or subdomain to `/home/USER/megaplus/public`.
   If your host will not let you move the document root, upload the contents of
   `public/` into `public_html` and the rest into a sibling folder, then edit
   the two `require` paths at the top of `public/index.php`.
3. **Create `.env`** from `.env.example` and set:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com
   APP_KEY=<the random string you generated>
   ```
4. **Choose the database.**
   - *SQLite* — nothing to do. Make sure `storage/` is writable (755) and that
     it is not inside the document root. It is not, by default.
   - *MySQL* — create the database and user in cPanel, put the credentials in
     `.env`, set `DB_DRIVER=mysql`, import `database/schema.mysql.sql` through
     phpMyAdmin, then run `php database/install.php --seed-only` from the
     Terminal (or delete the sample rows by hand if your host has no shell).
5. **Permissions.** `storage/`, `storage/logs/`, `storage/cache/` and
   `public/uploads/` must be writable by the web user (755 is usually right on
   cPanel; 777 is never necessary and is a security risk).
6. **Sign in at `/admin`**, change the administrator password immediately, and
   work through the checklist below.

### Nginx

```nginx
root /home/USER/megaplus/public;
index index.php;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ /\.(env|git) { deny all; }
location ~ \.(sqlite|sql|log|md)$ { deny all; }
```

---

## Layout

```
app/
  Admin/resources.php     field map that generates six CRUD screens
  Controllers/            public controllers, plus Controllers/Admin
  Core/                   Router, View, Database, Auth, Csrf, Validator,
                          Seo, Lang, Money, Upload, Mailer, Analytics, Icon
  Lang/                   en.php, ne.php
  Models/                 one class per table, on a small PDO base model
  Views/
    layouts/              main, admin, print
    pages/                public pages
    partials/             header, footer, cards, forms, dock
    admin/                dashboard, resource index/form, inquiries, settings…
  config.php              every tunable value, including the contact block
  bootstrap.php           autoloader, session, error handling, helpers
database/
  schema.sqlite.sql       schema for SQLite
  schema.mysql.sql        the same schema for MySQL/MariaDB
  install.php             creates the schema and loads the starter content
  seeds/                  the starter content itself
public/
  index.php               front controller — every request lands here
  .htaccess               rewrites, caching, security headers
  router.php              only for `php -S`
  assets/css|js|img       hand-written CSS and JS, optimised photographs
  uploads/                images staff upload (created on first upload)
storage/
  megaplus.sqlite         the database, when running on SQLite
  logs/                   error.log, mail.log
```

---

## How a few things work

**Routing.** `public/index.php` lists every route against a controller method.
Admin routes sit in a group behind the `auth` middleware; each admin controller
also checks a named permission, so a URL typed directly is still refused.

**Inquiries.** Every public form — contact, package, flight, hotel, visa,
custom trip, callback — posts to one endpoint and lands in one `inquiries`
table with a `type` column and a JSON `payload` for the fields unique to that
form. That is why one pipeline screen and one CSV export cover all of them.

**Email.** `Mailer` uses PHP's `mail()`. With `MAIL_ENABLED=false` nothing is
sent and every message is appended to `storage/logs/mail.log` instead, which is
how you test locally. If your host's `mail()` is unreliable, point the site at
an SMTP relay by replacing the body of `App\Core\Mailer::send()`.

**Images.** The shipped photographs were resized offline; each exists as
`name.jpg`, `name.webp`, `name-sm.jpg` and `name-sm.webp`, and the `picture()`
helper emits the right `<picture>` element. Uploads are *not* resized — the
server has no GD — so resize to about 1600px before uploading. The media screen
says so too.

**Currency and language.** Prices are stored in NPR and converted for display
only, using rates you edit in Settings. English and Nepali ship; `?lang=ne`
switches and the choice is remembered in a cookie.

**Analytics.** Page views are counted on this server, with bots filtered and
visitors reduced to a salted daily hash — no cookies, nothing that identifies a
person. Add a Google Analytics ID in Settings if you want the full product too.

---

## Before you go live

- [ ] Change the `admin@megaplustours.com` password. It is published in this
      repository, so the account is public knowledge until you do.
- [ ] Delete the other three starter staff accounts, or rename them to real
      colleagues with new passwords.
- [ ] Replace **every** value in the `company` block of `app/config.php` —
      phone, WhatsApp, email, address, map links, licence and PAN numbers,
      social profiles, memberships. They are placeholders.
- [ ] Delete the six sample inquiries (Inquiries → each one → Delete).
- [ ] Replace the twelve sample testimonials with feedback real customers
      actually gave you. Inventing reviews is dishonest and, in most markets,
      unlawful.
- [ ] Check every package price, inclusion and exclusion against what you
      actually sell, and every discount's end date.
- [ ] Set `APP_ENV=production` and `APP_DEBUG=false`, then confirm
      `/robots.txt` allows crawling and `/sitemap.xml` lists your pages.
- [ ] Turn on `MAIL_ENABLED` and send yourself a test inquiry.
- [ ] Install an SSL certificate and uncomment the HTTPS redirect block at the
      top of `public/.htaccess`.
- [ ] Submit the sitemap in Google Search Console and add the verification code
      in Settings.
- [ ] Back up `storage/megaplus.sqlite` (or take a MySQL dump) on a schedule.
      Nothing here does that for you.

---

## Staff roles

| Role | Can reach |
|---|---|
| Administrator | Everything, including staff accounts and settings |
| Travel Manager | All content, packages, pricing, inquiries, subscribers, analytics |
| Travel Consultant | The inquiry pipeline and their own account |
| Content Editor | Blog, testimonials, banners, media |

Give the narrowest role that still lets the person do their job. Roles are
defined in `App\Core\Auth::ROLES` if you need a different split.

---

## Known limits

- The hero uses a Ken Burns photo slideshow. A real video background works too:
  paste an MP4 URL into Settings → Homepage.
- "Download the itinerary" opens a print-ready page and relies on the browser's
  *Save as PDF*. No PDF library is bundled.
- "Export to Excel" writes CSV with a UTF-8 BOM, which Excel opens directly.
- Uploaded images are stored at their original size; resize before uploading.
- Bookings are *inquiries*, not transactions. There is no payment gateway and
  no live seat or room inventory — by design, since both need contracts with
  suppliers rather than code.
