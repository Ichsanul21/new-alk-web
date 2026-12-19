# AGENTS.md

Alenkosa company profile and CMS. The site is bilingual: Indonesian by default, English under `/en`. The admin is built from scratch with Livewire.

## Current state

- The public frontend is implemented: full-width home sections, bilingual pages, contact form, SEO outputs, and tests.
- Company content is database-backed through `CompanyContentSeeder`: settings, services, pillars, core values, missions, clients, and categories.
- Sample projects, articles, and gallery images are seeded through `SampleContentSeeder`, which always runs from `DatabaseSeeder`. Sample records use `is_sample`, are noindex, and are excluded from sitemap, feed, and `llms.txt`. They render publicly without a `Contoh` badge by product decision.
- Project and article detail pages exist at `/portofolio/{slug}` and `/artikel/{slug}`, with English equivalents under `/en`. Category pages exist at `/artikel/kategori/{slug}` and `/en/articles/category/{slug}`. Author pages exist at `/penulis/{slug}` and `/en/authors/{slug}`.
- The custom Livewire admin is implemented for articles, projects, clients, services, categories, company content, messages, redirects, settings, and the current user's author profile. Auth uses `admin:create` and the `admin` middleware.
- Uploads are converted to WebP with 640 and 1280 variants through `App\Support\ImagePipeline`. Contact messages can queue an email notification when `contact_email` is set.
- `llms.txt` lists published content, and `llms-full.txt` exposes the full text. Both exclude sample records.
- Run `php artisan db:seed --force` after a fresh migrate to load company content, the admin account, and sample content. Local default login is `admin@alenkosa.test` with password `password`. Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` before seeding any shared environment. Do not run `db:seed` in production unless sample content is intended.
- Read order before any work:
  1. `resources/content/copy-deck.md`
  2. `docs/architecture.md`
  3. `docs/seo-ai.md`
  4. `DESIGN.md`

## Stack

- Laravel 13, PHP 8.3 to 8.5.
- Livewire 4, Tailwind 4, Vite 8.
- SQLite for local development and tests, MySQL 8 in production.
- Custom Livewire admin. No Filament, no Breeze, no Jetstream, no admin starter kit.
- PHPUnit 12 for tests, Pint for formatting.

## Company context

- Alenkosa, "Tech Development & Intelligence Company". Position it as an IT consultant that also builds: it starts from the client's problems, gaps, and needs, then designs and builds enterprise software, smart infrastructure and IoT, AI/ML products, and digital media strategy. Do not describe it as a software house that only executes a brief.
- Company copy is extracted from `D:\ICHSAN\Legal ALK\Compro Alenkosa v6.2.pdf` into `resources/content/copy-deck.md`.
- Never publish the founder/owner or CEO details from page 6 of the deck. Company data only.
- Contact is WhatsApp `+62 812-5807-0694` (`https://wa.me/6281258070694`). The deck has no email, address, or website. Do not invent them.
- Client logos are in the deck, but names need confirmation before publishing. Do not fabricate a client list.
- Do not invent founding year, team size, client count, project count, awards, certifications, prices, or timelines.

## Content and language

- Indonesian is the default locale. English is US English.
- Every published record needs Indonesian and English copy. Drafts may be partial.
- Translatable fields are JSON columns handled by a `HasTranslations` trait. UI strings live in `lang/id` and `lang/en`.
- Approved copy comes from `resources/content/copy-deck.md`. Do not retype or paraphrase marketing copy from memory.
- No em dash character in any output. Use periods, commas, colons, or parentheses.
- Banned terms are listed in the copy deck. Keep "Intelligent Systems" and "Intelligent Products" as defined categories.
- No fake statistics, testimonials, client quotes, or credentials. If there is no real data, show none.
- `php artisan copy:lint` checks em dashes, banned terms, missing translations, and meta lengths.

## Setup

- The Laravel 13 app is already scaffolded. Do not run `composer create-project` again.
- See `docs/architecture.md` for the original scaffold notes and the pending CMS work.
- Do not install Filament or a starter kit.
- `composer setup` installs PHP and JS dependencies, copies `.env`, generates the key, migrates SQLite, and builds assets.
- Node 22.13 or newer is required by `php artisan dev`.
- `php artisan dev` runs server, queue, and Vite. Pail logs need `pcntl_fork`, so Windows has no log tab. Read `storage/logs/laravel.log` instead.

## Commands

- Test: `composer test`.
- One test: `php artisan test --filter=SomeTest` or `php artisan test tests/Feature/FooTest.php`.
- Format: `vendor/bin/pint --dirty` for changed files, `vendor/bin/pint` for all.
- Assets: `npm run dev` and `npm run build`.
- Custom commands: `php artisan admin:create`, `php artisan copy:lint`.
- Verification order: `vendor/bin/pint`, `composer test`, `php artisan copy:lint`, `npm run build`.

## Database

- Development `.env.example` is already `DB_CONNECTION=sqlite`. Do not change it to MySQL.
- Tests use SQLite `:memory:` with `CACHE_STORE=array`, `QUEUE_CONNECTION=sync`, `SESSION_DRIVER=array`.
- Default session and cache drivers are `database`, so a clone without `php artisan migrate` errors before any page loads.
- Use `core_values`, not `values`, because `VALUES` is a reserved SQL keyword.
- `published_at` encodes state: null is draft, future is scheduled, past is published.
- Migrations must run on both SQLite and MySQL. No raw SQL, MySQL-only functions, full-text indexes, or engine-specific types.
- MySQL's default collation is case-insensitive; SQLite `=` is not. Normalize values in app code.
- Production: MySQL via env, then `php artisan migrate --force` and `php artisan optimize`. Never run `migrate:fresh` there.

## Admin

- Use class-based Livewire components. Do not use the `⚡` single-file convention; the filenames are fragile on Windows, git, and CI.
- Auth is custom: login controller, rate-limited login request, `EnsureUserIsAdmin` middleware. No registration route.
- Admin strings ship in Indonesian by default, with English strings available.
- Content forms have ID and EN tabs with a completeness indicator.
- Markdown is rendered with `html_input: strip` and `allow_unsafe_links: false`. Only stored `body_html` may be output unescaped.
- Uploads use the custom `assets` disk rooted at `public/images`. The image pipeline converts covers, gallery images, client logos, and avatars to WebP and generates 640 and 1280 variants. Do not add `storage:link`.
- Slug changes write a 301 redirect. Drafts use signed preview URLs.

## SEO and AI SEO

- Follow `docs/seo-ai.md`.
- Public outputs: `/sitemap.xml`, `/sitemaps/pages.xml`, `/sitemaps/articles.xml`, `/sitemaps/projects.xml`, `/feed.xml`, `/llms.txt`, `/llms-full.txt`, `/robots.txt`.
- Drafts, previews, and `/admin` must never be indexable.
- JSON-LD: `Organization`, `WebSite`, `BreadcrumbList`, `BlogPosting`, `CreativeWork`, `Person`, `FAQPage`, `ItemList`.
- No fake reviews, ratings, awards, or aggregate data in schema.
- `llms.txt` includes published content only and uses canonical URLs.
- AI crawler policy lives in settings and config, not in Blade.

## Frontend

- Follow `DESIGN.md`.
- The home page is a full-width company profile. No outer card containers, no chapter numbers, no floating dock.
- Cards appear only inside services, process, work, and notes. Do not wrap sections in rounded cards.
- Process steps and capabilities use white cards so their text never blends into the tech-line background.
- Use `x-icon` and `x-icon-tile` for topic icons. Keep icons content-specific and geometric. Do not import an icon library.
- Section headers, service cards, work cards, notes cards, pillars, and capabilities carry icons.
- Scroll reveals use `data-reveal` plus the `IntersectionObserver` in `resources/js/app.js`. Keep the in and out toggle, and do not animate `position: sticky` wrappers directly.
- The About section uses a split intro and narrative layout. Keep the visual balance when editing copy.
- The header is full-width Apple-style translucent glass at the top and continuously shrinks into a centered 920px white glass pill as the page scrolls. Keep the outer header height fixed at 80px so the layout does not shift.
- The client marquee is its own compact sheet directly below the hero, with larger logos and a slower loop. It stays in the stacked sheet order after the hero. Keep the duplicate clone `aria-hidden`, pause on hover, and use a static wrapped grid under `prefers-reduced-motion`. Keep at least 32px clear between the logo row and the About sheet on layouts without fit-screen.
- The footer has no oversized wordmark.
- The hero highlighted word uses primary color only, with no background block.
- Keep the hero top spacing tight, around 16 to 24px below the header.
- Section anchors are public URLs: `tentang`, `arah`, `layanan`, `karya`, `proses`, `catatan`, `kontak`. English: `about`, `direction`, `services`, `work`, `process`, `notes`, `contact`. Do not rename them.
- Keep the anchors in `section_anchor()` and the anchor map in `resources/js/app.js` in sync.
- Primary color is `#000AA5`. Use it for buttons, links, section eyebrows, highlight words, and focus rings.
- Background is not plain: gradient section tones, strong sheet stack with rounded tops, hero wash, 2 percent noise, one signal motif per section, interactive tech lines, and a signal mesh in the contact band. No grid or particle field. The Apple-style translucent header is the only glass surface.
- Watermark icons stay subtle: 2 percent opacity on home sections, page headers, and detail pages. Do not raise these without checking the motif against text.
- Home content uses fit-screen layouts at 1440x900 and 1366x768. Keep all copy, compact the spacing, and center the content. Disable fit-screen below 760px viewport height. Each full sticky sheet keeps a 14vh dwell tail so the next sheet does not cover content immediately. The client strip is compact, not fit-screen, and keeps its own sticky slot in the stack.
- Sheet stack and word-by-word headings follow the scroll progress system. Soft snap is a forward-only scroll-end assist within 80px on desktop home and listing pages, using custom easing.
- Interactive tech lines use the nearest one or two paths only for the glow. Keep the layer paused offscreen and reduced to three static paths on mobile.
- Respect `prefers-reduced-motion`. Section slide, word reveal, tech line motion, soft snap, and hero signal drift stop.
- White text is allowed on `#000AA5`. White text on sky or lavender fails contrast.
- Tailwind 4 is CSS-first. There is no `tailwind.config.js`. Theme tokens live in `resources/css/app.css` under `@theme`; content paths use `@source`.
- Self-host Raleway and Open Sans with `@fontsource`.
- Sample work and notes come from `SampleContentSeeder`, use the `is_sample` flag, carry `noindex,nofollow`, and are excluded from sitemap, feed, and `llms.txt`. Do not attach real client names, metrics, or outcomes to sample records. The public UI does not show a `Contoh` badge by product decision.

## Gotchas

- On PHP 8.3, `composer update` can resolve Symfony 8, which needs PHP 8.4. Keep the lockfile generated on 8.3, or pin `symfony/console` and `symfony/error-handler` to `^7.4`.
- Windows has no `pcntl`, so `php artisan dev` skips Pail.
- If routes are cached, verify Livewire's asset route still resolves. Bundle Livewire through Vite or keep the nginx rule that passes `/livewire-*` to Laravel.
- Nginx must deny PHP execution under `/images`.
- Named arguments and internal Laravel APIs are not covered by the BC promise.
