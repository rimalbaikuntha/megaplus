# Mega Plus Tours and Travels

A complete travel booking and tourism platform — public website plus staff
dashboard — written in plain PHP 8 with no framework, no Composer and no build
step.

It runs two ways from the same code:

- **Vercel**, through the container runtime, with MySQL, database-backed
  sessions and uploads, and SMTP mail — see [Deploy to Vercel](#deploy-to-vercel-github--megapluscomnp).
- **Ordinary PHP hosting** (cPanel, a VPS, XAMPP) — copy the folder up, point
  the domain at `public/`, and it runs with SQLite and no services at all.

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

## Deploy to Vercel (GitHub → megaplus.com.np)

Vercel runs this through its **container runtime**: it finds `Dockerfile.vercel`
in the repository root, builds an image with FrankenPHP (PHP plus the Caddy web
server), and serves it from a function that scales to zero when nobody is
looking. The older community PHP runtime is archived and is not used here.

A container has no disk worth keeping: anything written inside it disappears
when the instance is replaced, and a second instance never sees it. So three
things move out of the filesystem, which is what `SESSION_DRIVER`,
`STORAGE_DRIVER` and `LOG_DRIVER` are for. Get those wrong and the symptoms are
confusing — people get signed out at random, every form says "your session
expired", uploaded photos vanish an hour later.

### 1. A MySQL database

SQLite cannot work here, because the file would live inside the container.
Create a MySQL database with any provider and put it in **Singapore** if you
can — it is the closest region to Nepal that most providers offer, and the
container is pinned to `sin1` in `vercel.json`.

TiDB Cloud Serverless, Aiven and Railway all work; so does a MySQL database on
ordinary Nepali hosting, as long as it accepts connections from outside. Note
the host, port, database name, user and password.

Then load the schema and the starter content **from your own machine**, since
there is no shell on Vercel:

```bash
# .env on your machine, pointing at the remote database
DB_DRIVER=mysql
DB_HOST=gateway01.ap-southeast-1.prod.aws.tidbcloud.com
DB_PORT=4000
DB_DATABASE=megaplus
DB_USERNAME=...
DB_PASSWORD=...
DB_SSL=true

php database/install.php     # creates every table and loads the content
```

If your provider gives you a web console instead, import
`database/schema.mysql.sql` there and then run `php database/install.php
--seed-only` locally.

**Or let the site do it.** If you would rather not put the live credentials on
your own machine, set `AUTO_INSTALL=true` in Vercel and deploy: the first
request creates every table and loads the starter content, then reloads the
page. It only ever runs when the `users` table is absent, so it cannot touch a
database that already holds something, and parallel cold starts take a lock so
only one of them seeds. Set it back to `false` once the site is up — leaving it
on changes nothing, but there is no reason to.

Either way, change the administrator password straight afterwards: the starter
one is published in `database/install.php`.

### 2. Environment variables in Vercel

Project → Settings → Environment Variables. The ones that *must* differ from
the defaults:

| Variable | Value | Why |
|---|---|---|
| `APP_ENV` | `production` | Hides errors, lets search engines in |
| `APP_DEBUG` | `false` | Never show a stack trace to a customer |
| `APP_URL` | `https://megaplus.com.np` | Canonical URLs, sitemap, email links |
| `APP_KEY` | a 64-character random string | Salts the analytics visitor hash |
| `DB_DRIVER` | `mysql` | |
| `DB_HOST` `DB_PORT` `DB_DATABASE` `DB_USERNAME` `DB_PASSWORD` | from your provider | |
| `DB_SSL` | `true` | Managed MySQL refuses plaintext |
| `SESSION_DRIVER` | `database` | Otherwise logins drop between instances |
| `STORAGE_DRIVER` | `database` | Otherwise uploaded images disappear |
| `LOG_DRIVER` | `stderr` | The disk is read-only; stderr reaches the Vercel log |
| `MAIL_ENABLED` | `true` | |
| `MAIL_DRIVER` | `smtp` | There is no `mail()` in a container |
| `SMTP_HOST` `SMTP_PORT` `SMTP_USERNAME` `SMTP_PASSWORD` | from your mail provider | |
| `MAIL_FROM` | an address on megaplus.com.np | Anything else gets marked as spam |
| `MAIL_TO` | where inquiries should land | |
| `AUTO_INSTALL` | `true` for the first deploy only | Creates the tables; see below |

`PORT` is set to 80 by the Dockerfile; leave it alone unless you know why you
are changing it.

### 3. Connect GitHub, so every push publishes itself

This is the whole point of deploying here, and it is set up once:

1. Push this repository to GitHub (it already has a remote).
2. On vercel.com: **Add New → Project → Import Git Repository**, and pick the
   repo. Authorise the Vercel GitHub app for it if asked.
3. Set **Framework Preset** to **Container**, and leave Build Command, Output
   Directory and Install Command empty. Check this even if the screen looks
   right: if Vercel decides the project is a static site and sets Output
   Directory to `public`, it publishes the PHP files as downloads instead of
   running them — the home page then serves the source of `index.php`. The
   file is named `Dockerfile.vercel` precisely so the Container preset wins,
   but confirm the setting anyway.
4. Paste in the environment variables from the table above *before* the first
   deploy, and tick Production, Preview and Development for each.
5. Click **Deploy**.

From then on every push to `main` builds and goes live by itself, and every
push to another branch gets its own preview URL. Nothing in the repository
needs to change for that — no deploy keys, no workflow file. The
`.github/workflows/ci.yml` in here only lints the code; it does not deploy,
and it cannot block a deploy.

The command-line equivalent, if you prefer it:

```bash
npx vercel@latest login
npx vercel@latest link
npx vercel@latest deploy --prod
```

> On the free plan Vercel will not connect a project to a repository owned by
> a GitHub **organisation** — a repository under your own account is fine.
> If you ever move this repo into an org, that link breaks until you upgrade.

### 4. The domain

Project → Settings → Domains → add `megaplus.com.np`, and add `www.megaplus.com.np`
too so one can redirect to the other.

Vercel then shows the exact DNS records for *your* project. **Use the values on
that screen**, not values copied from a guide: the apex IP and the `www` CNAME
target are now assigned per project. Typically it is an `A` record on the apex
and a `CNAME` on `www`.

Those records go in your registrar's DNS panel for the `.com.np` domain. Delete
any `AAAA` record on the apex first, or verification sticks on "Invalid
Configuration". Propagation is usually minutes, occasionally a few hours, and
the HTTPS certificate is issued automatically once the records resolve.

### 5. Check it worked

- `https://megaplus.com.np/health` answers `{"ok":true,...}`. It also reports
  which drivers are in play — `{"using":{"database":"mysql","session":"database",
  "storage":"database",...}}` — which is the quickest way to spot a variable
  that did not take. `"database": false` means the connection details are
  wrong; `"content": false` means it connected but the tables are not there.
- The home page loads with its photographs.
- `/admin` signs in — and you are **still** signed in after clicking through
  four or five screens. If you get bounced to the login page,
  `SESSION_DRIVER` is not set to `database`.
- Admin → Media: upload one image. It should still be there after the next
  deploy. Its URL will look like `/media/4/your-photo.jpg`.
- Send yourself an inquiry from `/contact`. If no mail arrives, Admin →
  Settings has the mail switches, and the failure is recorded in the activity
  log with the exact SMTP error.
- `/robots.txt` invites crawlers in. If it refuses them, `APP_ENV` is not
  `production`.

### If the site shows you PHP code instead of the home page

That means Vercel is publishing the files rather than running them: the
Container preset was not used, and `public/index.php` is being served as a
download. `/assets/css/style.css` still works, every real page gives a 404,
and the browser offers to save `index.php`.

`vercel.json` now pins this, which is the fix:

```json
"framework": "container",
"outputDirectory": null
```

Settings in `vercel.json` override the dashboard, so a push is enough. If you
ever need to change it by hand, it is **Project → Settings → Build and
Deployment → Framework Preset → Container**, with Output Directory cleared,
followed by a redeploy (Deployments → the latest one → Redeploy). On the
command line:

```bash
npx vercel@latest link
npx vercel@latest project update --framework container --yes
npx vercel@latest deploy --prod
```

While it is in that state the PHP source is readable by anyone with the URL.
There are no passwords in the source — every secret comes from the
environment, and `.env` is never uploaded — but fix it before sharing the
address.

### What the free plan gives you, and where it stops

Hobby includes the container runtime (in Beta), 100 GB of data transfer and
10 GB of origin transfer a month, 100 deployments a day, one region — `sin1`
is already set in `vercel.json`, which matters, because the default is
Washington D.C. and Nepal is a long way from there — and up to 50 domains on a
project. Caching does the heavy lifting on transfer: the photographs are served
with week-long cache headers and uploaded images with a year, so the CDN serves
most requests without waking the container.

Three things to know before you rely on it:

- **Runtime logs are kept about an hour on Hobby.** That is why failed emails
  are also written to the activity log in the database, where they keep.
- **Exceed a limit and a Hobby project can be paused** rather than billed, and
  it does not resume by itself. For a business phone number on a landing page,
  that is a real risk — worth watching the usage graph in the first month.
- **Check Vercel's terms before putting a commercial business on Hobby.** Their
  fair-use page lists "blogs, ecommerce, and marketing sites" as fair use and
  the Hobby docs page says nothing about commercial use, but their Terms of
  Service is the authority and widely described as reserving Hobby for
  non-commercial projects. A travel agency selling tours is commercial. If it
  is a problem, Pro is about USD 20 a month — or the same code runs on NPR
  1,500-a-year cPanel hosting with SQLite, as described below.

### Running the container locally

```bash
docker build -f Dockerfile.vercel -t megaplus .
docker run --rm -p 8080:80 --env-file .env megaplus
```

Or, with the Vercel CLI and Docker installed, `npx vercel@latest dev --local`.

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
Dockerfile.vercel         image for Vercel's container runtime and any Docker host
Caddyfile                 the container's web server config — the .htaccess counterpart
vercel.json               selects the container runtime, pins the Singapore region
.vercelignore             what not to upload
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

**When something is not set up yet.** A request that cannot reach the database,
or finds no tables, gets a 503 and a page that says which of the two it is and
what to do — not a blank "something went wrong". `/health` answers the same
question as JSON for a deploy check: `{"ok":true,"checks":{"database":true,"content":true}}`.

**Sessions and uploads.** Both have a second driver for hosts with no durable
disk. `SESSION_DRIVER=database` keeps one row per session, so a signed-in user
survives being bounced between container instances; `STORAGE_DRIVER=database`
stores uploaded images in the `media` table and serves them from `/media/<id>/<name>`
with a one-year cache header, so the CDN fetches each one once. The content is
held as base64 text rather than a binary column — a third more space, and far
fewer differences to handle between SQLite and MySQL.

**Email.** `Mailer` speaks three drivers. `log` writes the message to the log
and sends nothing — the local default, so testing never emails a real customer.
`mail` uses PHP's `mail()`, which is what shared hosting provides. `smtp` opens
a socket to a real mail server, which is the only one of the three that works
inside a container. Whichever is set, a message that cannot be sent is written
to the log with the reason, and the admin screen says plainly that it was saved
rather than sent.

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
- [ ] On Vercel: set `SESSION_DRIVER=database`, `STORAGE_DRIVER=database`,
      `LOG_DRIVER=stderr` and `MAIL_DRIVER=smtp`, then sign in to `/admin` and
      click through four or five screens. Being signed out means the session
      driver did not take.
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
- Vercel's container runtime is in Beta, and the function scales to zero: the
  first visitor after a quiet spell waits roughly a second longer than the
  next one. Everything that follows is warm.
- On Vercel the database is a separate service on a separate bill, and every
  page view costs a round trip to it. Put it in Singapore, not Europe or the
  United States, or the site will feel slow from Kathmandu.
- The container image carries all 304 photographs (~35 MB). That is fine, but
  it means a deploy rebuilds and re-uploads them whenever the image changes.
- Vercel caps a request body at about 4.5 MB, so an upload larger than that is
  refused by the platform before PHP ever sees it — another reason to resize
  photographs to roughly 1600px before uploading them.
