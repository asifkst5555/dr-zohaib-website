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

## Local development (this machine)

```powershell
# 1. Start MySQL (local data folder, only listens on 127.0.0.1)
& "C:\Program Files\MySQL\MySQL Server 8.4\bin\mysqld.exe" --datadir="$env:LOCALAPPDATA\mysql-dev\data" --port=3306 --bind-address=127.0.0.1
# 2. In another terminal, from this folder:
php artisan serve
npm run dev        # or: npm run build
```

Admin login: the `ADMIN_EMAIL` / `ADMIN_PASSWORD` values in `.env` (created by `php artisan db:seed`).

## Fresh install / deployment

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate
# set APP_ENV=production, APP_DEBUG=false, APP_URL=https://your-domain, DB_* (MySQL), MAIL_*, ADMIN_EMAIL, ADMIN_PASSWORD
php artisan migrate --force
php artisan db:seed --force          # first install only
php artisan storage:link
npm ci && npm run build
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

Server: PHP 8.4 with `opcache`, `gd` (WebP), `pdo_mysql`, `mbstring`, `intl`; HTTPS with HSTS; point the web root at `public/`.
`robots.txt` blocks all crawlers unless `APP_ENV=production`, so staging copies are never indexed.

## Tests

```bash
php artisan test
```

Feature tests cover every public page (single H1, unique titles/descriptions, canonical, Open Graph, valid JSON-LD,
breadcrumbs), drafts/404s, sitemap, robots, 301 redirects, inquiry validation/spam protection/rate limiting,
and every admin screen and workflow.

## Content still needed from Dr. Zohaib (nothing is auto-generated)

- Confirm: title (Associate Consultant vs Consultant), Shifa address (Sheikhupura vs Jaranwala Road), OPD days, fellowship details, robotic surgery.
- WhatsApp number and the assistant's email for inquiry notifications (Admin → Settings).
- Medical review of procedure pages → set "Medically reviewed on" for each.
- **Risks & limitations** for each procedure page.
- Draft procedure pages: ACL reconstruction, meniscus, shoulder arthroscopy, infection after replacement, fractures, septic joint, children's hip.
- Two draft blog articles (written in his voice) — review, then publish.
- Personal message (Admin → Pages → About), intro video (Admin → Settings), professional photos, genuine testimonials with written consent.
