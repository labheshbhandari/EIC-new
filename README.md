# Exim Integrated Club — Refined

A full-stack modernization of the original **Exim Integrated Club** website, rebuilt from scratch as a self-contained **PHP 8.2 MVC application**.

The original site was a flat collection of PHP scripts with inline queries, plaintext passwords, and global state. This rewrite preserves all original data (it talks to the same MySQL database) while replacing the foundation with a hand-rolled MVC framework, secure auth, CSRF-protected forms, a modern responsive UI, an admin panel, and a fully-featured event registration system (the Pune June 2026 event) with QR-based attendance, Razorpay payments, and SendPulse transactional emails.

The entire app runs on a default XAMPP install with no Composer, no Node, no build step.

---

## Table of contents

1. [What this project does](#what-this-project-does)
2. [Tech stack](#tech-stack)
3. [How everything is implemented](#how-everything-is-implemented)
   - [Request lifecycle](#request-lifecycle)
   - [Routing](#routing)
   - [Configuration & environment](#configuration--environment)
   - [Database layer](#database-layer)
   - [Sessions, CSRF & flash](#sessions-csrf--flash)
   - [Authentication](#authentication)
   - [Validation](#validation)
   - [Views & layouts](#views--layouts)
   - [File uploads](#file-uploads)
   - [Legacy image bridge](#legacy-image-bridge)
   - [Pune Event subsystem](#pune-event-subsystem)
   - [Razorpay payments](#razorpay-payments)
   - [QR codes & attendance](#qr-codes--attendance)
   - [SendPulse transactional emails](#sendpulse-transactional-emails)
   - [Rate limiting](#rate-limiting)
   - [Helpers](#helpers)
   - [Frontend & theming](#frontend--theming)
   - [Security model](#security-model)
4. [Directory layout](#directory-layout)
5. [Setup guide](#setup-guide)
6. [Key URLs](#key-urls)
7. [Database schema additions](#database-schema-additions)
8. [Cron / scheduled tasks](#cron--scheduled-tasks)
9. [Troubleshooting](#troubleshooting)
10. [What can be improved](#what-can-be-improved)

---

## What this project does

The site is the public face and back-office for the Exim Integrated Club — an industry body for India's logistics, freight forwarding, customs, and EXIM trade community. It supports:

| Capability | Public | Member | Admin |
|---|---|---|---|
| Browse events, gallery, news, press | ✓ | ✓ | ✓ |
| Submit contact / stall booking / hazmat / candidate / donor enquiries | ✓ | ✓ | ✓ |
| Subscribe to the newsletter | ✓ | ✓ | ✓ |
| Register / log in / reset password | ✓ | ✓ | — |
| View profile, registrations, certificates | — | ✓ | — |
| Pune June 2026 Event — exhibition (free) / dinner (paid) / stall booking | ✓ | ✓ | ✓ |
| QR-based attendance marking | — | — | ✓ |
| CRUD on events, gallery, news, press, sliders | — | — | ✓ |
| Manage members, contacts, event registrations | — | — | ✓ |

Roughly 50+ public routes, a member dashboard, and a feature-complete admin panel.

---

## Tech stack

| Layer | Choice | Why |
|---|---|---|
| Language | **PHP 8.2+** with `declare(strict_types=1)` | XAMPP default, broad host support |
| Framework | **Hand-rolled MVC** (no Laravel/Symfony) | Zero install footprint, fits in `htdocs/` |
| Database | **MySQL / MariaDB** via PDO | Existing `exim_14_07_25` DB is preserved |
| Sessions | PHP file-based, `HttpOnly` + `SameSite=Lax` | Simple, secure-by-default |
| Frontend CSS | **Tailwind CSS** via Play CDN | No build step |
| Frontend JS | **Alpine.js**, **AOS**, **Lucide Icons** | All CDN, ~50 KB total |
| Fonts | **Inter**, **Plus Jakarta Sans** | Google Fonts CDN |
| Payments | **Razorpay** REST API (direct cURL) | Avoids needing the official SDK |
| Email | **SendPulse SMTP API** (direct cURL) | Free tier covers transactional volume |
| QR codes | **qrserver.com** API (cached locally) | No PHP imagick / GD dependency |
| Autoloader | Custom **PSR-4** `spl_autoload_register` | No Composer required |

No Node.js, no npm, no Webpack, no Composer. The whole repo is ready to run on a bare XAMPP install.

---

## How everything is implemented

### Request lifecycle

Every request hits the root `.htaccess`, which:
1. Blocks direct access to `.env`, `app/`, `config/`, `storage/`, `vendor/`, dotfiles.
2. Rewrites everything else into `public/index.php` — the **single front controller**.

`public/index.php` then:
1. Defines `BASE_PATH` and registers the PSR-4 autoloader for the `App\` namespace.
2. Loads `app/Helpers/functions.php` (global functions: `env()`, `config()`, `e()`, `url()`, `csrf_field()`, `old()`, `image_url()` …).
3. Loads `.env` via `App\Core\Env::load()`.
4. Sets timezone, error reporting (verbose in `APP_DEBUG=true`, silent + logged to `storage/logs/php-error.log` otherwise).
5. Initialises `Database`, starts the `Session`.
6. Builds the `Router`, registers all routes, and dispatches.
7. Catches any uncaught `Throwable`: shows a pretty stack trace in dev, a 500 page in production (logged).

### Routing

`App\Core\Router` is a small regex-based router supporting:

- `get($path, $action, $middleware)` / `post(...)` / `any(...)`
- `group($prefix, $callback, $middleware)` — nested prefixes & middleware stacks
- Path placeholders: `/events/{id}`, `/qr/{regNo}` — extracted by regex named-capture
- Middleware: `AuthMiddleware`, `AdminMiddleware`, `GuestMiddleware`, `CsrfMiddleware`

Each route stores `['method', 'path', 'action', 'middleware']`. On dispatch the router strips the `/exim_integrated_club_refined[/public]` base path, walks the routes, runs middleware, then either calls a `[Controller::class, 'method']` array or a closure. Unmatched → renders `errors/404`.

> Caveat: routes are matched in declaration order, so specific routes must be declared **before** generic ones — that's why the Pune event routes are declared before `/events/{id}`.

### Configuration & environment

- `.env` is parsed by **`App\Core\Env`** — a small loader that handles `KEY=value`, quoted strings, and comments. Values are stored in `$_ENV`/`$_SERVER` and read via the global `env()` helper.
- `env('KEY', default)` additionally coerces the strings `"true"`, `"false"`, `"null"` to their PHP equivalents, and returns the default for empty values.
- `config('app.session.lifetime')` reads from `config/*.php` files using dot-notation, with an internal static cache. Config files use `env()` so all secrets stay in `.env`.

Files in `config/`:
- `app.php` — name, env, debug, url, timezone, session, mail, recaptcha, razorpay, rate_limit
- `database.php` — PDO connection settings
- `sectors.php` — taxonomy used by the Pune event registration forms

### Database layer

`App\Core\Database` wraps a single PDO connection (lazy-initialised in `connection()`). Configured with:
- `ATTR_ERRMODE = ERRMODE_EXCEPTION` — every DB error throws
- `ATTR_EMULATE_PREPARES = false` — true prepared statements (proper int/bool typing)
- `ATTR_DEFAULT_FETCH_MODE = FETCH_ASSOC`

It exposes:
- `query(sql, params)` — runs a prepared statement
- `fetch(sql, params)` — one row or `null`
- `fetchAll(sql, params)` — all rows
- `fetchColumn(sql, params)` — single column value
- `insert(table, data)` — builds `INSERT ... VALUES`, returns `lastInsertId()`
- `update(table, data, where, whereParams)` — uses `:set_*` aliases to avoid collisions
- `delete(table, where, whereParams)` — soft helper, returns row count

**All SQL is parameterised.** There are no string-concatenated queries anywhere in the project.

Models in `app/Models/` are thin classes that wrap table queries (`ClubMember`, `Event`, `News`, `Gallery`, `PressRelease`, `JuneEvent`, etc.). `Model.php` is the abstract base with shared paginate/find/find-by helpers.

### Sessions, CSRF & flash

`App\Core\Session` configures the PHP session cookie before `session_start()`:
- `lifetime` from `SESSION_LIFETIME` (minutes → seconds)
- `secure` flag in production (controlled by `SESSION_SECURE`)
- `httponly = true`
- `samesite = Lax`
- Custom session name: `EICSESSID`
- **First-visit ID regeneration** — anti-fixation
- Helpers: `set/get/has/forget/flush/regenerate`, plus `flash()` (one-request key/value), `flashOld()` (repopulate form fields), `flashErrors()` (validation errors)

`App\Core\Csrf` issues a per-session 64-char token kept in `$_SESSION['_csrf']`. The helper `csrf_field()` outputs a hidden `<input>`. `CsrfMiddleware` runs on every POST route and aborts with 419 if the token is missing or doesn't match. All POST forms in the codebase include `<?= csrf_field() ?>`.

### Authentication

Two parallel auth paths share the same flow:

| | Members | Admins |
|---|---|---|
| Table | `club_member` (existing) | `user_details` (existing) |
| Legacy plaintext column | `pass` | `password` |
| New hash column | `password_hash` | `password_hash` |
| Login identifier | `p_email` | `username` OR `email` |

**Flow** (in `App\Core\Auth`):

1. Fetch by identifier. If not found → log failed attempt, return false.
2. If `locked_until` is in the future → reject.
3. If `status != 1` → reject.
4. **Hybrid verification:**
   - If `password_hash` is set → `password_verify()`.
   - Else if the legacy plaintext column matches → mark verified **and rehash with Argon2id**, write back to `password_hash`.
5. On failure → increment `failed_login_count`; if it crosses 5, set `locked_until = NOW() + 15 min`.
6. On success → `Session::regenerate()` (fixation), set session keys (`member_id` / `admin_id`, `user_type`), reset counters, log attempt to `login_attempts`.

Result: existing members can log in with their original passwords (e.g. `Promice@01`); every login silently upgrades that password to Argon2id. The plaintext column stays only for first-time migration.

`AuthMiddleware` / `AdminMiddleware` short-circuit to `/login` or `/admin/login` if the session doesn't carry the right `user_type`. `GuestMiddleware` does the reverse — redirects already-logged-in users away from `/login` and `/register`.

Password reset uses tokens persisted to the `password_resets` table (token is hashed; lookup uses an indexed email column). Expiry is one hour.

### Validation

`App\Core\Validator` is a Laravel-style rule engine. Rules are pipe-separated (`'required|email|max:120'`) or arrays. Built-in rules:

`required, email, min, max, numeric, integer, mobile, matches, unique, in, url, date, regex, confirmed, accepted`

`unique:table,column[,exceptId,exceptColumn]` runs a parameterised `COUNT(*)`. Errors are an array keyed by field, with the first error available via `firstError()`. Controllers do:

```php
$validator = Validator::make($data, $rules);
if ($validator->fails()) {
    Session::flashErrors($validator->errors());
    Session::flashOld($data);
    Response::back();
}
```

In views, `error_for('email')` returns the first error and `old('email')` repopulates the field.

### Views & layouts

`App\Core\View::render('events/show', $data)` includes `app/Views/events/show.php` with `$data` extracted into scope. A view can call:

```php
<?php View::extend('layouts.app') ?>
<?php View::section('content') ?>
  <!-- page HTML -->
<?php View::endSection() ?>
```

The layout (`layouts/app.php`) is then rendered with the captured sections accessible via `View::yield('content')`. After rendering, `Session::consumeFlash()` clears one-shot flash data.

Layouts include shared partials (`partials/navbar.php`, `partials/footer.php`, `partials/password_input.php`, `partials/sector_multiselect.php`).

### File uploads

`App\Core\FileUpload::image($_FILES['photo'], 'gallery')` performs **five** layers of defence:

1. Is it really an uploaded file? (`is_uploaded_file`)
2. Did the upload error out? (`UPLOAD_ERR_OK`)
3. Size check vs configurable max (default 10 MB)
4. Extension allowlist: `jpg/jpeg/png/gif/webp/avif`
5. MIME sniff via `finfo_open` matches the extension
6. Parseability via `getimagesize()` — rejects script-disguised-as-image
7. Filename is randomised to 12 hex bytes — no overwrite, no enumeration

Files land in `public/uploads/{subdir}/{rand}.{ext}`. `FileUpload::images()` handles multi-file fields (`name="images[]"`), `FileUpload::delete()` removes a previously uploaded file safely (with `..` traversal guard), and the `.htaccess` in `public/uploads/` denies any PHP/script execution under that tree.

### Legacy image bridge

The old site (`htdocs/exim_integrated_club/`) had ~hundreds of uploaded images referenced by relative paths in the database (`upload/news_all_images/img.jpg`, etc.). Rather than migrate them, the helper `image_url($path, $fallback)`:

1. Returns an inline SVG placeholder for empty / malicious paths (catches `2.php<?.jpg` style legacy malware).
2. Re-encodes path segments (legacy filenames have spaces and parens).
3. If the path starts with `upload/` or `assets/`, prefixes with `LEGACY_ASSET_URL` (which points at `public/legacy/`).
4. Otherwise treats it as an admin-uploaded path under `public/uploads/`.

A symlinked or copied `public/legacy/` directory holds the old images. The `public/legacy/` path is **gitignored** — it's content, not code.

### Pune Event subsystem

`JuneEventController` is the largest controller (~470 LoC). It handles three flows for the 2nd June 2026 Pune event:

1. **Exhibition cum Training** (free, `/events/pune-june-2026/exhibition-registration`)
2. **Networking Dinner** (paid via Razorpay, member ₹1,500 / non-member ₹5,000)
3. **Stall Booking** (offline enquiry — admin team follows up)

Each completed registration:
- Generates a unique `reg_no` like `L7804` — first letter of name + incrementing counter starting at 7777 (table `event_reg_counter`)
- Generates a QR code pointing to `/mark-attendance/{regNo}` (`storage/uploads/qr/{regNo}.png`)
- Fires a confirmation email via SendPulse with the QR inline + downloadable
- Sets `reminder_status = 'Active'` so the cron job can email follow-ups

The shared `eventConfig()` static returns name/date/venue/maps/fees pulled from `.env` (`PUNE_EVENT_*` keys) so updating the event is a `.env` edit.

Models live in `app/Models/JuneEvent.php` and write to:
- `exhibition_registrations`
- `dinner_registrations`
- `stall_bookings`
- `event_reg_counter` (single-row counter)

### Razorpay payments

`App\Core\Razorpay` is a 90-line cURL wrapper:

1. `Razorpay::createOrder($amountInr, $receipt)` — POSTs to `/v1/orders` with HTTP basic auth (`key:secret`). Amount is converted to paise inside. Returns `['id' => 'order_xxx', 'amount' => ..., 'currency' => 'INR']` or `null`.
2. **Frontend flow** (in `views/june_event/dinner.php`): the Razorpay JS checkout opens, user pays, the JS callback POSTs `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature` back to `/events/pune-june-2026/dinner-registration`.
3. `Razorpay::verifySignature($orderId, $paymentId, $signature)` — recomputes `HMAC-SHA256(orderId + '|' + paymentId, key_secret)` and compares with `hash_equals`. If verification fails, the registration is rejected.
4. `Razorpay::verifyWebhook($rawPayload, $signature)` — same idea for webhooks (when wired).

> Note: `CURLOPT_SSL_VERIFYPEER` is disabled because XAMPP's bundled cURL CA bundle is often missing locally. **Re-enable it in production.**

### QR codes & attendance

`App\Core\QrCode::save($data, $filename)` fetches a PNG from `api.qrserver.com` and writes it to `storage/uploads/qr/{regNo}.png`. The file is then served via two endpoints:

- `/qr/{regNo}` — inline PNG (used by `<img src>` in confirmation emails)
- `/qr/{regNo}/download` — `Content-Disposition: attachment` for the user's phone

Attendance flow:
1. Attendee shows QR at the venue
2. Staff scans → opens `/mark-attendance/{regNo}` in their phone browser
3. Controller looks up the registration in `exhibition_registrations` or `dinner_registrations`, flips `attendance = 1`, returns a success/already-marked/invalid page

No staff login is gated on this URL (intentional — gate scanner is a venue staff phone, not authenticated). For better security in future, this should sit behind an admin login or a one-time scanner token.

### SendPulse transactional emails

`App\Core\SendPulse::send($email, $name, $subject, $html, $text='')`:
1. Looks up the SendPulse OAuth token in `storage/cache/sendpulse_token.json` (refreshes if expired).
2. POSTs the email payload (base64-encoded HTML) to `https://api.sendpulse.com/smtp/emails`.
3. Logs failures via `App\Core\Logger`.

The OAuth credentials live in `.env` (`SENDPULSE_USER_ID`, `SENDPULSE_SECRET`); the cached token file is gitignored.

Email templates live in `app/Views/emails/` (exhibition_confirmation, dinner_confirmation, stall_confirmation, reminder).

### Rate limiting

`App\Core\RateLimit::tooManyAttempts($ip, $maxAttempts, $windowSeconds)` is a tiny session-backed counter — sufficient for per-session abuse but **not** distributed. Used to throttle the Pune event registration submissions (6 per 10 minutes per IP). For real abuse protection, swap this for a DB- or Redis-backed counter with proper TTL.

The login flow does its own DB-level rate limiting via `login_attempts` + `failed_login_count` + `locked_until`.

### Helpers

`app/Helpers/functions.php` defines:

| Helper | Purpose |
|---|---|
| `env(key, def)` | Read & coerce `.env` value |
| `config(path, def)` | Dot-path read from `config/*.php` |
| `e(value)` | `htmlspecialchars` for output |
| `url(path)`, `asset(path)`, `upload_url(path)` | Build URLs from `APP_URL` |
| `legacy_asset(path)`, `image_url(path, fallback)` | Resolve image paths from legacy DB rows |
| `image_placeholder(kind)` | Inline-SVG fallback when images are missing |
| `csrf_field()`, `csrf_token()` | CSRF helpers |
| `old(key, def)`, `errors()`, `error_for(field)`, `flash(key)` | Session flash helpers |
| `current_url()`, `is_active(segment)` | Navigation helpers |
| `format_date(date, format)`, `str_excerpt(text, length)`, `initials(name)` | Misc formatting |

### Frontend & theming

The frontend is a `<link>`-and-`<script>`-only setup:

- Tailwind CSS via Play CDN — a `tailwind.config` is inlined in the head so utility classes work with no build
- Alpine.js — used for dropdowns, modals, tabs, toggle buttons
- AOS — scroll-triggered animations
- Lucide — icon set (rendered via `<i data-lucide="...">`)

**Theme system:**
- CSS custom properties drive *all* colours (`--bg`, `--text`, `--surface`, `--accent`, `--highlight`)
- A toggle in the navbar swaps the `data-theme` attribute on `<html>` between `light` and `dark`
- Preference persists in `localStorage` under key `eic-theme`
- First visit honours `prefers-color-scheme`

Colour tokens:

| Token | Light | Dark |
|---|---|---|
| Background | `#FAFAF7` (ivory) | `#0A0E1A` (charcoal) |
| Surface | `#FFFFFF` | `#141A2B` |
| Text | `#0B1F3A` (navy) | `#F2F5FA` |
| Accent (teal) | `#00C8A8` | `#1FE0BF` |
| Highlight (amber) | `#F5A623` | `#FFB94B` |

The custom CSS lives in `public/assets/css/app.css` and the small amount of vanilla JS (theme toggle, AOS init, Lucide init) in `public/assets/js/app.js`.

### Security model

| Threat | Mitigation |
|---|---|
| SQL injection | PDO prepared statements everywhere, `ATTR_EMULATE_PREPARES=false` |
| XSS | `e()` (htmlspecialchars with `ENT_QUOTES|ENT_SUBSTITUTE`) on every echo of user data |
| CSRF | Per-session token, synchronizer pattern, `CsrfMiddleware` on all POST routes |
| Session fixation | ID regenerated on first visit, on login, and on logout |
| Brute-force login | 5 failed → 15-min lockout; all attempts logged with IP and UA |
| Password leakage | Argon2id hashing; legacy plaintext columns auto-upgraded on first login |
| Direct file access | Root `.htaccess` blocks `app/`, `config/`, `storage/`, `vendor/`, `.env`, dotfiles |
| Script upload | Extension allowlist + MIME sniff + `getimagesize()` parse + random filename |
| Script execution in `uploads/` | `.htaccess` `Require all denied` on `*.php/phtml/phar/...` |
| Clickjacking | `X-Frame-Options: SAMEORIGIN` |
| MIME-sniff | `X-Content-Type-Options: nosniff` |
| Referrer leak | `Referrer-Policy: strict-origin-when-cross-origin` |
| Cross-origin window leak | `Cross-Origin-Opener-Policy: same-origin` |
| Permissions abuse | `Permissions-Policy: geolocation=(), microphone=(), camera=()` |
| Spam form submissions | Honeypot fields + rate limiting + (optional) reCAPTCHA v3 hooks |

---

## Directory layout

```
exim_integrated_club_refined/
├── .env                     # secrets — gitignored
├── .env.example             # safe template — tracked
├── .gitignore               # excludes secrets, uploads, vendor, OS junk
├── .htaccess                # root rewrites + sensitive-path blocks + headers
├── README.md
│
├── app/
│   ├── .htaccess            # "Require all denied"
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── AboutController.php, ContactController.php, PolicyController.php
│   │   ├── EventsController.php, NewsController.php, GalleryController.php, PressController.php
│   │   ├── JuneEventController.php       # Pune event flows (470 LoC)
│   │   ├── StallBookingController.php, HazmatController.php
│   │   ├── CandidateController.php, DonorController.php
│   │   ├── NewsletterController.php
│   │   ├── Admin/
│   │   │   ├── AuthController.php, DashboardController.php
│   │   │   ├── MembersController.php, ContactsController.php
│   │   │   ├── EventsController.php, GalleryController.php, NewsController.php, PressController.php
│   │   │   ├── SliderController.php, PuneEventController.php
│   │   │   ├── SettingsController.php, StallBookingsController.php
│   │   └── Member/
│   │       ├── DashboardController.php, ProfileController.php
│   │       ├── RegistrationsController.php, CertificatesController.php
│   ├── Core/
│   │   ├── Router.php, Request.php, Response.php
│   │   ├── Database.php, Session.php, Env.php
│   │   ├── Auth.php, Csrf.php, Validator.php, RateLimit.php
│   │   ├── View.php, FileUpload.php, Logger.php
│   │   ├── Razorpay.php, SendPulse.php, QrCode.php
│   ├── Middleware/
│   │   ├── AuthMiddleware.php, AdminMiddleware.php
│   │   ├── GuestMiddleware.php, CsrfMiddleware.php
│   ├── Models/
│   │   ├── Model.php (base)
│   │   ├── ClubMember.php, Event.php, News.php, Gallery.php
│   │   ├── PressRelease.php, Testimonial.php, JuneEvent.php
│   ├── Helpers/functions.php
│   └── Views/
│       ├── layouts/app.php
│       ├── partials/navbar.php, footer.php, password_input.php, sector_multiselect.php
│       ├── home/, about/, contact/, events/, gallery/, news/, press/
│       ├── june_event/, stall_booking/, hazmat/, candidate/, donor/, newsletter/
│       ├── auth/, member/, admin/, emails/, errors/, policies/
│
├── config/
│   ├── .htaccess
│   ├── app.php              # session/mail/recaptcha/razorpay/rate-limit
│   ├── database.php
│   └── sectors.php          # taxonomy for Pune event forms
│
├── public/                  # WEB ROOT
│   ├── .htaccess            # front-controller rewrites + headers + caching
│   ├── index.php            # ENTRY POINT
│   ├── assets/css/app.css, assets/js/app.js
│   ├── uploads/             # admin-uploaded media (gitignored)
│   │   ├── events/, gallery/, news/, press/, sliders/{promotions,moments}
│   ├── legacy/              # mirrored old-site uploads (gitignored)
│   └── opcache-reset.php    # dev convenience, remove in prod
│
└── storage/                 # NOT web-accessible
    ├── .htaccess            # "Require all denied"
    ├── logs/                # php-error.log + app logs
    ├── cache/               # SendPulse OAuth token cache, etc.
    ├── sessions/            # (reserved — currently uses default PHP session dir)
    └── uploads/qr/          # QR PNGs for event attendees
```

---

## Setup guide

### Prerequisites

- **XAMPP** (or any LAMP/WAMP stack) with **PHP 8.2+**, **Apache** (with `mod_rewrite`, `mod_headers`), and **MySQL/MariaDB**
- The existing `exim_14_07_25` MySQL database (the original site's dump)
- Optional: Composer (only if you ever add libraries — none required out of the box)

### 1. Drop the code into XAMPP

```
c:\xampp\htdocs\exim_integrated_club_refined\
```

If you cloned from GitHub, that's the natural location.

### 2. Import / verify the database

The app talks to the original `exim_14_07_25` database **and** adds new tables/columns documented in [Database schema additions](#database-schema-additions). If you're setting up fresh:

1. Import the legacy dump into MySQL (`exim_14_07_25.sql`).
2. Run the additional migrations (the new tables — see the migrations note in the original project doc or apply the schema from the section below).

### 3. Create your `.env`

```bash
cp .env.example .env
```

Then fill in at minimum:

```ini
APP_URL=http://localhost/exim_integrated_club_refined
APP_KEY=<generate a random 64-char string>
APP_ENV=development
APP_DEBUG=true

DB_HOST=localhost
DB_PORT=3307          # XAMPP-on-Windows often uses 3307, not 3306
DB_DATABASE=exim_14_07_25
DB_USERNAME=root
DB_PASSWORD=

LEGACY_ASSET_URL=http://localhost/exim_integrated_club_refined/legacy
```

To generate an `APP_KEY` on Windows:

```powershell
[Convert]::ToBase64String([System.Text.Encoding]::UTF8.GetBytes([guid]::NewGuid().ToString() + [guid]::NewGuid().ToString()))
```

For the Pune event, also set:

```ini
RAZORPAY_KEY_ID=rzp_test_xxxxxxxxxxxxxxxx
RAZORPAY_KEY_SECRET=xxxxxxxxxxxxxxxxxxxxxxxx
SENDPULSE_USER_ID=xxxxxxxxxxxxxxxxxxxxxx
SENDPULSE_SECRET=xxxxxxxxxxxxxxxxxxxxxx
```

### 4. Mirror legacy images (optional, only if you want images on dev)

```
public/legacy/
├── upload/        # ← copy from c:\xampp\htdocs\exim_integrated_club\upload\
└── assets/        # ← copy from c:\xampp\htdocs\exim_integrated_club\assets\
```

The `legacy/` folder is gitignored on purpose — keep it out of the repo.

### 5. Start XAMPP & visit the site

Start Apache and MySQL from the XAMPP control panel, then open:

```
http://localhost/exim_integrated_club_refined/
```

The `.htaccess` does the rewriting; nothing else needs configuring.

### 6. First login

- **Members** — log in at `/login` with any existing email + their **original plaintext** password from the legacy dump (the system will silently upgrade to Argon2id on success).
- **Admin** — log in at `/admin/login` with credentials in `user_details`.

---

## Key URLs

### Public
| URL | Purpose |
|---|---|
| `/` | Home |
| `/about` | About |
| `/events`, `/events/{id}` | Events list & detail |
| `/events/pune-june-2026` | Pune event hub |
| `/events/pune-june-2026/exhibition-registration` | Free registration form |
| `/events/pune-june-2026/dinner-registration` | Paid registration form |
| `/events/pune-june-2026/stall-booking` | Stall booking enquiry |
| `/gallery`, `/gallery/{id}` | Photo gallery |
| `/news`, `/news/{id}` | News |
| `/press`, `/press/{id}` | Press releases |
| `/contact` | Contact form |
| `/stall-booking`, `/hazmat` | Generic enquiry forms |
| `/candidate-registration`, `/donor-registration` | Job seeker / blood donor forms |
| `/newsletter/subscribe` | Newsletter signup |
| `/privacy`, `/terms`, `/refunds` | Legal pages |
| `/qr/{regNo}`, `/qr/{regNo}/download` | QR code PNG (inline / download) |
| `/mark-attendance/{regNo}` | Event attendance scanner endpoint |
| `/cron/send-event-reminders` | Pune event reminder cron (GET or POST) |

### Member
| URL | Purpose |
|---|---|
| `/login`, `/register` | Member auth |
| `/forgot-password`, `/reset-password/{token}` | Password reset |
| `/member/dashboard` | Member home |
| `/member/profile` | Edit profile |
| `/member/registrations` | Past event registrations |
| `/member/certificates` | Issued certificates |

### Admin
| URL | Purpose |
|---|---|
| `/admin/login`, `/admin/logout` | Admin auth |
| `/admin/dashboard` | Overview with charts |
| `/admin/members`, `/admin/members/{id}` | Member directory |
| `/admin/contact-enquiries` | Contact form submissions |
| `/admin/events`, `…/create`, `…/{id}/edit`, `…/{id}/delete` | Events CRUD |
| `/admin/news`, `/admin/gallery`, `/admin/press` | CRUD (same shape) |
| `/admin/sliders`, `/admin/sliders/{type}` | Home page sliders (Promotions / Moments) |
| `/admin/pune-event` | Pune event hub |
| `/admin/pune-event/exhibition-registrations` | Exhibition registrants |
| `/admin/pune-event/dinner-registrations` | Dinner registrants |
| `/admin/pune-event/stall-bookings` | Stall booking enquiries |
| `/admin/pune-event/exhibition-attendance`, `/admin/pune-event/dinner-attendance` | Attendance views |
| `/admin/settings` | Editable site settings |

---

## Database schema additions

The app reuses the existing `exim_14_07_25` database. On top of the legacy tables, it expects:

**New tables**
- `password_resets` — `email`, `token` (hashed), `created_at`
- `email_verifications` — token-based email verification flow
- `sessions` — reserved for future DB-backed sessions
- `login_attempts` — `email`, `ip_address`, `user_type` (`member`/`admin`), `success`, `user_agent`, `created_at`
- `audit_log` — admin action audit trail
- `newsletter_subscribers` — email + double opt-in status
- `site_settings` — admin-editable key/value site config
- `exhibition_registrations` — Pune event exhibition (free) registrations
- `dinner_registrations` — Pune event dinner (paid) registrations
- `stall_bookings` — stall booking enquiries (used by both `/stall-booking` and Pune event)
- `event_reg_counter` — single-row counter for `reg_no` generation (starts at 7777)

**New columns on `club_member` and `user_details`** (same security set on both):

`password_hash`, `email_verified_at`, `last_login_at`, `last_login_ip`, `failed_login_count`, `locked_until`, `remember_token`, `profile_image`, `two_factor_secret`, `two_factor_enabled`

**New columns on `stall_bookings`:** `stall_number`, `amount`, `payment_status`, `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature`

**New columns on `contact_form`:** `is_spam`, `is_read`

**Pune event registration tables** (`exhibition_registrations`, `dinner_registrations`) carry: `name`, `email`, `company`, `mobile`, `category`, `sector`, `reg_no` (unique), `attendance` (0/1), `amount_paid` (dinner only), `razorpay_transaction_id` (dinner only), `reminder_status` (`Active`/`Stopped`), `last_reminder_sent`, `created_at`.

---

## Cron / scheduled tasks

The endpoint `/cron/send-event-reminders` (both GET and POST) walks the exhibition + dinner registration tables and sends reminder emails:
- More than 2 days before the event → one email per week per registrant
- 2 days or fewer → one email per day

On Windows / XAMPP, schedule it via **Task Scheduler** to hit the URL once a day:

```
schtasks /create /tn "EIC Pune Reminders" /tr "powershell -Command \"Invoke-WebRequest http://localhost/exim_integrated_club_refined/cron/send-event-reminders\"" /sc daily /st 09:00
```

On Linux production, use `cron`:

```
0 9 * * * /usr/bin/curl -fsS https://yourdomain.com/cron/send-event-reminders > /dev/null
```

> The endpoint is publicly callable for simplicity. Before exposing it on the public internet, gate it behind a shared-secret query param or an IP allowlist.

---

## Troubleshooting

| Symptom | Fix |
|---|---|
| `Database connection failed` | Check `DB_PORT` — XAMPP-on-Windows is often `3307`, not `3306`. Confirm `exim_14_07_25` exists. |
| `View not found: errors/404` | Apache's `mod_rewrite` is disabled — turn it on so the front controller is reachable. |
| Theme toggle doesn't switch | Clear `localStorage`'s `eic-theme` key, then hard-refresh (`Ctrl+Shift+R`). |
| Images not loading | Either the legacy folder isn't mirrored under `public/legacy/`, or `LEGACY_ASSET_URL` is wrong. The `<img onerror>` handler hides broken images so you'll see SVG placeholders instead. |
| `419 Session expired` | CSRF token aged out. Refresh and resubmit. Long idle sessions are the usual cause. |
| Razorpay test payments hang | Test keys (`rzp_test_…`) work only with the test JS bundle and test cards (4111 1111 1111 1111). Make sure `CURLOPT_SSL_VERIFYPEER` issues aren't blocking the order call — check `storage/logs/`. |
| SendPulse emails don't arrive | Check `storage/cache/sendpulse_token.json` exists and is fresh; check `storage/logs/` for HTTP errors; verify the `from` address is whitelisted in your SendPulse account. |

---

## What can be improved

These are open work items — most are stubbed but not finished:

### Functionality
- **Email verification flow** — table exists, controller route does not.
- **2FA TOTP** — `two_factor_secret`/`two_factor_enabled` columns exist; no flow yet.
- **CSV / Excel exports** from admin lists (members, registrations, contacts).
- **reCAPTCHA v3** — env vars and config slots are present; JS not wired into forms yet.
- **PHPMailer fallback** for SendPulse — useful when SendPulse credits run out.
- **PWA / service worker** — for offline event registration confirmation pages.
- **Member self-serve refunds** for paid dinner registrations.

### Architecture
- **Composer**: even without external libraries, switching to Composer for autoloading (and PHPUnit/Pest) would unlock testing and IDE introspection.
- **DB migrations**: schema changes are documented in this README rather than as versioned migration files. A simple `database/migrations/*.sql` directory with a runner would make rebuilds reproducible.
- **Caching layer**: `App\Core\Database` doesn't cache anything. Page-level caching for the homepage / events listing (where data changes rarely) would cut DB load significantly.
- **Rate limit storage**: `RateLimit` is session-backed; multiple Apache workers won't share state. Move to DB or Redis for production-grade abuse control.
- **Replace qrserver.com** with a local PHP QR library (e.g. `bacon/bacon-qr-code`) to remove the external dependency and the latency of the cURL call.
- **Re-enable `CURLOPT_SSL_VERIFYPEER`** in production after pointing it at the proper CA bundle.

### Security
- **CSP**: A real Content-Security-Policy header would prevent the most common XSS payloads, but Tailwind Play CDN + Alpine inline directives require some careful policy work (nonces or hashes).
- **Encrypt session storage** — currently file-based with default permissions. Move to DB-backed (the `sessions` table is already there) for production.
- **Password reset token hashing** — confirm tokens are stored as hashes, not in plaintext.
- **Audit log coverage** — the `audit_log` table exists but admin actions don't all write to it yet.
- **`/mark-attendance/{regNo}` is unauthenticated** — for venue convenience. Add a short-lived scanner token in production so a leaked URL can't be replayed.
- **Webhook gating** — `/cron/send-event-reminders` should require a shared secret in production.

### Frontend
- **Replace Tailwind Play CDN** with a built Tailwind output before going to production — Play CDN warns against use in production and the bundle is much larger than a purged build.
- **Lazy-load** image-heavy pages (gallery, press) with native `loading="lazy"` (most do; double-check).
- **A11y audit** — colour-contrast in the amber-on-ivory combinations, focus rings on the dark theme, ARIA labels on icon-only buttons.
- **Image optimisation pipeline** — auto-WebP/AVIF on upload, multiple sizes for `<picture>` srcsets.

### Code quality
- **Tests** — there are none. A minimum viable suite: `Validator`, `Auth::attemptMember/Admin`, `Razorpay::verifySignature`, `FileUpload::image`, `Router` regex compilation.
- **Static analysis** — drop in PHPStan/Psalm at level 4 and resolve the obvious issues.
- **PSR-12 formatter** — codebase is largely consistent but a PHP-CS-Fixer pass would normalise.

---

## License

Internal project — © Exim Integrated Club. All rights reserved.
