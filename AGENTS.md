# AGENTS.md

Alenkosa company profile and CMS. Bilingual: Indonesian by default, English under `/en`. The admin is a custom Livewire panel.

## Read first

1. `resources/content/copy-deck.md`
2. `docs/architecture.md`
3. `docs/seo-ai.md`
4. `DESIGN.md`

`README.md` is stock Laravel. Docs can lag code (for example Vite 8, Intervention Image, a 1600px derivative, or a taxonomy sitemap). Trust `composer.json`, `package.json`, `routes/`, tests, and current code when they conflict.

## Stack

- Laravel 13, PHP 8.3+, Livewire 4, Tailwind 4, Vite 7.
- SQLite locally and in tests, MySQL 8 in production.
- PHPUnit 12 for tests, Pint for formatting.
- Custom Livewire admin. No Filament, Breeze, Jetstream, or admin starter kit.

## Setup and commands

- The Laravel app is already scaffolded. Do not run `composer create-project`.
- Fresh setup: `composer setup`, then `php artisan db:seed --force`. `composer setup` migrates SQLite but does not seed.
- Seed after a fresh migrate: `php artisan db:seed --force`. Do not run it in production unless the seeded sample articles and portfolio projects are intended.
- Local admin default is `admin@alenkosa.test` with password `password`. Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` before seeding shared environments. Without `ADMIN_PASSWORD`, `AdminUserSeeder` skips production.
- Dev server: `php artisan dev` runs server, queue, Pail logs, and Vite. Node 22.13 or newer is required. Pail needs `pcntl_fork`; on Windows read `storage/logs/laravel.log` instead.
- Tests: `composer test`.
- One test: `php artisan test --filter=SomeTest` or `php artisan test tests/Feature/FooTest.php`.
- Format: `vendor/bin/pint --dirty` for changed files, `vendor/bin/pint` for all.
- Assets: `npm run dev`, `npm run build`.
- Verification order: `vendor/bin/pint`, `composer test`, `php artisan copy:lint`, `npm run build`.
- Custom commands: `php artisan admin:create`, `php artisan copy:lint` (`--strict` treats meta warnings as errors).

## Content and seeding

- `DatabaseSeeder` runs `CompanyContentSeeder`, `AdminUserSeeder`, `SampleContentSeeder`, then `ProjectSeeder`.
- `CompanyContentSeeder` provides database-backed settings, services, pillars, core values, missions, clients, and categories.
- `ProjectSeeder` seeds real portfolio projects with `is_sample = false` and deletes existing `is_sample` projects. These projects appear on home, portfolio, sitemap, and both `llms.txt` outputs. Edit `ProjectSeeder` for seeded portfolio data.
- `SampleContentSeeder` seeds sample articles only. Sample articles use `is_sample = true`, render with `noindex,nofollow`, and are excluded from sitemap, feed, and both `llms.txt` outputs. Do not attach real client names, metrics, or outcomes to sample records. Stored sample records render without a `Contoh` badge by product decision.
- Approved copy is `resources/content/copy-deck.md`. Do not retype marketing copy from memory.
- Position Alenkosa as an IT consultant that diagnoses problems and then builds, not a software house that only executes a brief.
- Never publish founder, owner, or CEO details from page 6 of the source deck. Company data only.
- Contact is WhatsApp `+62 812-5807-0694` (`https://wa.me/6281258070694`). Do not invent an email, address, website, client list, founding year, team size, counts, awards, certifications, prices, or timelines.
- Every published record needs Indonesian and English copy. Drafts may be partial.
- Translatable fields use JSON columns with `HasTranslations`. Access them with `$model->t('field')`. UI strings live in `lang/id` and `lang/en`.
- No em dash character in any output. Banned terms and length targets live in the copy deck and `copy:lint`. Keep "Intelligent Systems" and "Intelligent Products" as defined categories.

## Database and models

- Local `.env.example` uses SQLite. Do not switch it to MySQL.
- Tests use SQLite `:memory:` with array cache and session, and sync queue.
- Default session and cache drivers are `database`; migrate before loading pages on a fresh clone.
- `published_at` encodes state: null is draft, future is scheduled, past is published.
- Use `core_values`, never `values`, because `VALUES` is reserved.
- Migrations must run on both SQLite and MySQL. No raw SQL, MySQL-only functions, full-text indexes, or engine-specific types.
- MySQL collation is case-insensitive; SQLite `=` is not. Normalize values in app code.
- `search_text` stores lowercased Indonesian and English titles and excerpts for admin search on both databases.
- Route order matters: `/artikel/kategori/{slug}` before `/artikel/{slug}`, and the English equivalent. Keep the `RedirectController` fallback last. Never run `migrate:fresh` in production.

## Admin, uploads, and rendering

- Use class-based Livewire components. Do not use the `⚡` single-file convention.
- Auth is custom: login controller, rate-limited login request, `EnsureUserIsAdmin` middleware, and the `admin` route middleware. No registration route.
- Admin strings are Indonesian by default, with English available. Content forms use ID and EN tabs with a completeness indicator.
- Bodies are edited as Markdown through Tiptap and saved as Markdown. Render with `html_input: strip` and `allow_unsafe_links: false`. Only stored `body_html` may be output unescaped.
- Slug changes write a 301 redirect. Drafts use signed preview URLs.
- Uploads use the `assets` disk rooted at `public/images`. `ImagePipeline` uses PHP GD, converts to WebP with the longest side capped at 1600px, and writes `-640` and `-1280` files only when the source is larger. Do not add `storage:link`.
- Nginx must deny PHP execution under `/images`.
- Contact messages can queue an email notification when `contact_email` is set.

## SEO and AI SEO

- Follow `docs/seo-ai.md`.
- Public outputs: `/sitemap.xml`, `/sitemaps/pages.xml`, `/sitemaps/articles.xml`, `/sitemaps/projects.xml`, `/feed.xml`, `/en/feed.xml`, `/llms.txt`, `/llms-full.txt`, `/robots.txt`.
- Drafts, signed previews, and `/admin` must never be indexable. Published sample articles are noindex and excluded from sitemap, feed, and AI outputs.
- Head metadata and JSON-LD render through the shared `<x-seo>` component. No fake reviews, ratings, awards, aggregate data, or founder details in schema.
- `llms.txt` entries use canonical URLs and stay under 200 characters per line.
- AI crawler policy lives in settings; crawler user-agent lists live in `config/seo.php`, not Blade.

## Frontend

- Follow `DESIGN.md` for visual and motion specifications.
- Cards appear only inside services, process, work, and notes. Never wrap sections in cards.
- Use `x-icon` and `x-icon-tile`. Keep icons content-specific. Do not add an icon library.
- Scroll reveals use `data-reveal` and the `IntersectionObserver` in `resources/js/app.js`. Keep the in and out toggle, and do not animate `position: sticky` wrappers directly.
- Section anchors are public URLs and must not be renamed. Keep `section_anchor()` and `anchorMap` in `resources/js/app.js` in sync. Indonesian anchors: `tentang`, `arah`, `layanan`, `karya`, `proses`, `catatan`, `kontak`. English: `about`, `direction`, `services`, `work`, `process`, `notes`, `contact`.
- Primary color is `#000AA5`. White text is allowed on primary, not on sky or lavender.
- Tailwind 4 is CSS-first. There is no `tailwind.config.js`; theme tokens live in `resources/css/app.css` under `@theme`, with content paths via `@source`. Fonts are self-hosted with `@fontsource`.
- Respect `prefers-reduced-motion` for scroll reveals, section slides, word reveals, tech lines, soft snap, and hero signal drift.

## Gotchas

- `composer.lock` currently pins Symfony 7.4 for PHP 8.3. Do not run `composer update` on PHP 8.4 or newer without checking for a Symfony 8 jump if PHP 8.3 must stay supported.
- If routes are cached, verify Livewire's asset route still resolves. Bundle Livewire through Vite or keep the nginx rule that passes `/livewire-*` to Laravel.
- Locale links use `lroute()`, which selects `en.*` route names for English. Admin and public routes must use the existing route names.
- `composer test` clears config before running tests. Copy lint also runs in tests against seeded content.
