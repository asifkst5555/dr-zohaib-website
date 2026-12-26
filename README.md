# Dr. Zohaib Nadeem Sial — Website

Laravel 13 · PHP 8.4 · MySQL 8 · Blade · Tailwind CSS 4 · Alpine.js · Vite.

## URL structure

| URL | Page |
|---|---|
| `/` | Homepage (copy editable in Admin → Pages & homepage) |
| `/treatments` | Treatments index |
| `/treatments/{category}` | Service category page (e.g. `/treatments/joint-replacement`) |
| `/treatments/{category}/{procedure}` | Procedure page (e.g. `/treatments/joint-replacement/knee-replacement`) |
| `/blog`, `/blog/{post}` | Patient education |
| `/about`, `/contact`, `/international-patients`, `/patient-guide` | Static pages (slugs editable) |
| `/sitemap.xml`, `/robots.txt` | Generated automatically |
| `/admin` | Admin dashboard (login at `/admin/login`) |

Slugs are constrained to `a-z0-9-`; procedure slugs are scoped to their category; reserved words are blocked.
Changing any slug (or moving a procedure to another category) creates a **301 redirect** automatically (Admin → Redirects).

## Requirements

PHP 8.3 or newer (8.4 recommended) with `gd` (WebP), `pdo_mysql`, `mbstring`, `intl` and `opcache`; MySQL 8; Composer 2; Node.js 22 or newer.

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# In .env set DB_* to an empty MySQL database, and choose ADMIN_EMAIL and ADMIN_PASSWORD
php artisan migrate --seed       # creates the tables, all page content and the admin user
php artisan storage:link
npm ci
npm run build                    # or: npm run dev
php artisan serve                # http://localhost:8000, admin at /admin
```

`npm run build` needs an internet connection: it downloads the fonts once and serves them from our own domain.

## Production deployment

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate
# Set APP_ENV=production, APP_DEBUG=false, APP_URL=https://your-domain, DB_*, MAIL_*, ADMIN_EMAIL, ADMIN_PASSWORD
php artisan migrate --force
php artisan db:seed --force      # FIRST INSTALL ONLY
php artisan storage:link
npm ci && npm run build
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

- Point the web root at `public/`. Use HTTPS with HSTS.
- `robots.txt` blocks all crawlers unless `APP_ENV=production`, so staging copies are never indexed.
- After launch, submit `/sitemap.xml` in Google Search Console.

## Updating a copy that is already installed

Page text is stored in the database, so new code alone does not change it. The seeder holds the latest approved text.

- Copy with no admin edits or inquiries to keep: `php artisan migrate:fresh --seed` (**this deletes all data**).
- Live site: back up the database, run `php artisan migrate --force` and `npm run build`, then make text changes in the admin.

## Tests

```bash
php artisan test
```

Feature tests cover every public page (single H1, unique titles/descriptions, canonical, Open Graph, valid JSON-LD,
breadcrumbs), drafts/404s, sitemap, robots, 301 redirects, inquiry validation/spam protection/rate limiting,
and every admin screen and workflow.

## Before launch: waiting for Dr. Zohaib

- Confirm his title. This site says Head of Orthopedics; shifa.com.pk lists him as Associate Consultant.
- Proof for "first in the region" to introduce robotic-assisted joint replacement, and for Shifa Faisalabad's JCI accreditation.
- Medical review of the treatment pages and cards, including the shoulder, joint preservation and PRP text. Then set "Medically reviewed on" for each page.
- Time in Pakistan after hip replacement: the International Patients page says about 3 weeks, the hip FAQ says 2–3 weeks.
- **Risks & limitations** for each procedure page.
- A check of the Urdu text by a fluent Urdu reader.
- The assistant's email for inquiry notifications (Admin → Settings), plus `MAIL_*` in `.env`.
- Two draft blog articles: review, then publish. The blog stays out of search engines until one is published.
- Intro video link, professional photos, and genuine testimonials with written consent.

Draft procedure pages (ACL reconstruction, meniscus, shoulder arthroscopy, infection after replacement, fractures, septic joint, children's hip) stay hidden until their content is supplied.
