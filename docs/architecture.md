# Alenkosa Architecture

Planning and build document for the Alenkosa company profile and CMS. The public frontend, database-backed content, admin CRUD, and detail pages are implemented.

## Decisions

| Area | Decision |
|---|---|
| Framework | Laravel 13, PHP 8.3 to 8.5 |
| UI | Livewire 4, Tailwind 4, Vite 8 |
| Admin | Custom Livewire panel. No Filament, no admin starter kit |
| Public structure | Full-width sections plus portfolio and article detail routes |
| Primary color | `#000AA5` |
| Content | Eloquent models in the database. JSON seed fixture for initial copy |
| Languages | Indonesian default, English under `/en` |
| Database | SQLite for dev and tests, MySQL 8 in production |
| Assets | Custom `assets` disk rooted at `public/images`. No `storage:link` |
| Deploy | VPS, nginx, PHP-FPM 8.3, MySQL 8, supervisor queue worker |

## Module map

| Module | Public | Admin |
|---|---|---|
| Company profile | `/` full-width sections | Settings, pillars, values, missions, services |
| Portfolio | `/portofolio`, `/portofolio/{slug}` | Projects, gallery, client, tags, SEO |
| Clients | Home logo wall, `/klien` | Client logos, names, URLs, ordering |
| Insights | `/artikel`, `/artikel/{slug}`, category, author | Articles, Markdown, SEO, FAQs, sources |
| Contact | Livewire form | Message inbox |
| SEO | Meta, schema, sitemap, feed, robots, `llms.txt` | Defaults, redirects, crawler policy, audit |
| Auth | None | Custom login, admin gate, password command |

## Home sections

The home page is a full-width company profile. There are no outer card containers, chapter numbers, or floating dock.

| # | Section | Tone | Anchor ID | Anchor EN |
|---|---|---|---|---|
| 1 | Hero | Gradient wash | none | none |
| 2 | Clients | Paper | none | none |
| 3 | About | Paper | `#tentang` | `#about` |
| 4 | Direction | Paper | `#arah` | `#direction` |
| 5 | Services | Primary soft | `#layanan` | `#services` |
| 6 | Work | Paper | `#karya` | `#work` |
| 7 | Process | Paper | `#proses` | `#process` |
| 8 | Notes | Page | `#catatan` | `#notes` |
| 9 | Contact | Primary | `#kontak` | `#contact` |

Components:

```
resources/views/components/section.blade.php
resources/views/components/icon.blade.php
resources/views/components/icon-tile.blade.php
resources/views/components/signal-field.blade.php
resources/views/components/signal-mesh.blade.php
resources/views/partials/home/{opening,clients,about,direction,services,work,process,notes,contact}.blade.php
```

Rules:

- Each section gets an `id`, `scroll-margin-top`, and a section header.
- Anchor IDs are public URLs. Do not rename them after launch.
- The header and mobile menu are the only navigation. No dock and no keyboard shortcut layer.
- Cards appear only inside services, work, and notes. No outer section cards.
- Work and notes use clearly labeled `Contoh` or `Sample` placeholders with distinct content until real content exists.
- Smooth scrolling is disabled under `prefers-reduced-motion`.

## Frontend behavior

- Header: transparent at the top, white pill after 16px of scroll. The outer header is 80px high; the pill is 64px high inside it, so the layout does not shift.
- Hero: tight top padding, around 16 to 24px below the header.
- About: the left intro column is sticky at `top: 6rem` on desktop. The right narrative and pillar rows scroll past it. The vision block follows below.
- Icons: custom inline SVG set rendered through `x-icon` and `x-icon-tile`. Section headers, service cards, work cards, notes cards, pillars, and capabilities carry topic icons.
- Scroll reveals: `data-reveal` elements toggle `is-revealed` through `IntersectionObserver`. The class is removed when an element leaves the viewport, so the animation runs both in and out.
- Reduced motion: all reveal elements are shown immediately.
- Client strip: a separate compact sheet directly below the hero with a seamless logo marquee, larger logos, pause on hover, and a static wrapped grid under reduced motion.
- Hero highlight: primary text only, no background block.
- Footer: no oversized wordmark.
- No dock and no keyboard shortcut layer.

## Background system

- Page base `#F7F8FC`, paper `#FFFFFF`, soft `#E6E9FF`, sky `#EDF4FB`, primary `#000AA5`.
- The hero uses sky and lavender radial washes.
- The contact band uses `#000AA5` with a white signal mesh.
- A fixed 2 percent noise overlay adds texture across sections.
- No grid, glow, glass, or particle field.
- Mobile keeps the washes and drops the heaviest decoration.

## Scaffold

Already applied. The repository was non-empty because it already contained these docs, so the skeleton was staged in a subfolder and merged. Keep this section for reference only.

```powershell
composer create-project "laravel/laravel:^13.0" _scaffold --no-interaction
robocopy _scaffold . /E /MOVE /XD .git /NFL /NDL /NJH /NJS /NP
Remove-Item _scaffold -Recurse -Force -ErrorAction SilentlyContinue
composer require livewire/livewire:"^4.0" intervention/image:"^3.0"
php artisan livewire:layout
npm i -D @fontsource/raleway @fontsource/open-sans
```

- The lockfile is generated on PHP 8.3, so Symfony stays on 7.4. Do not run `composer update` on PHP 8.4.
- `robocopy /MOVE` merges into the existing `resources/` folder and keeps hidden files.
- No Filament, no Breeze, no Jetstream, no sitemap package.

## Data model

### Company content

| Table | Columns |
|---|---|
| `site_settings` | `name`, `tagline`, `intro`, `vision`, `whatsapp`, `whatsapp_url`, `email`, `address`, `default_meta_title`, `default_meta_description`, `og_image`, `ai_crawler_policy`, social URLs |
| `core_values` | `label` JSON, `definition` JSON, `sort_order` |
| `missions` | `body` JSON, `sort_order` |
| `pillars` | `title` JSON, `lead` JSON, `body` JSON, `sort_order` |
| `services` | `title` JSON, `lead` JSON, `body` JSON, `bullets` JSON, `best_for` JSON, `icon`, `sort_order` |
| `clients` | `name`, `logo_path`, `logo_alt`, `url`, `description` JSON, `sort_order`, `is_active` |

Use `core_values`, not `values`, because `VALUES` is a reserved SQL keyword.

### Publishing

| Table | Columns |
|---|---|
| `articles` | `category_id`, `author_id`, `slug`, `slug_en`, `title` JSON, `excerpt` JSON, `body` JSON, `body_html` JSON, `ai_summary` JSON, `cover_path`, `cover_alt`, `cover_width`, `cover_height`, `published_at`, `is_featured`, `is_sample`, `search_text` |
| `projects` | `client_id`, `slug`, `slug_en`, `title` JSON, `summary` JSON, `body` JSON, `body_html` JSON, `ai_summary` JSON, `cover_path`, `cover_alt`, `project_url`, `completed_at`, `published_at`, `is_featured`, `is_sample`, `sort_order`, `search_text` |
| `project_images` | `project_id`, `path`, `alt` JSON, `caption` JSON, `sort_order` |
| `categories` | `slug`, `slug_en`, `name` JSON, `description` JSON, `sort_order` |
| `tags` | `slug`, `name` JSON |
| `taggables` | `tag_id`, `taggable_type`, `taggable_id` |
| `faqs` | `faqable_type`, `faqable_id`, `question` JSON, `answer` JSON, `sort_order` |
| `citations` | `citable_type`, `citable_id`, `label`, `url`, `sort_order` |
| `seo_metas` | `seoable_type`, `seoable_id`, `locale`, `meta_title`, `meta_description`, `canonical_url`, `og_image`, `robots`, `schema_type` |
| `redirects` | `from_path` unique, `to_path`, `status_code`, `hits` |

`published_at` encodes state: null is draft, future is scheduled, past is published. No separate status column.

### Contact and users

| Table | Columns |
|---|---|
| `contact_messages` | `name`, `email`, `phone`, `message`, `ip`, `user_agent`, `read_at`, timestamps |
| `users` | `name`, `email`, `password`, `is_admin`, `slug`, `job_title`, `bio` JSON, `avatar_path`, `linkedin_url`, `is_active` |

## Localization

- Indonesian routes at `/`, `/artikel`, `/portofolio`, `/penulis`, `/klien`.
- English routes under `/en`: `/en/articles`, `/en/work`, `/en/authors`, `/en/clients`.
- Models use a `HasTranslations` trait over JSON columns. Access with `$model->t('title')`.
- `body_html` is rendered per locale on save and stored.
- `seo_metas` has one row per locale.
- UI strings live in `lang/id/ui.php`, `lang/en/ui.php`, `lang/id/seo.php`, `lang/en/seo.php`.
- Validation strings live in `lang/id/validation.php` and `lang/en/validation.php`.
- Publishing requires both languages. Drafts may be partial.
- `hreflang` for `id`, `en`, and `x-default` (Indonesian).
- The language switcher maps the current route and anchor to the other locale.
- `search_text` stores lowercased ID and EN titles and excerpts so admin search works on both SQLite and MySQL.

## Public routes

```
GET  /                                  Home
GET  /portofolio                        Project index
GET  /portofolio/{project:slug}         Project detail
GET  /artikel                           Article index
GET  /artikel/kategori/{slug}            Category
GET  /artikel/{article:slug}            Article detail
GET  /penulis/{slug}                     Author
GET  /klien                             Client index
GET  /en, /en/work, /en/articles, ...   English equivalents
GET  /sitemap.xml                       Sitemap index
GET  /sitemaps/pages.xml                 Static pages
GET  /sitemaps/articles.xml              Published articles
GET  /sitemaps/projects.xml              Published projects
GET  /feed.xml                          RSS, per locale
GET  /llms.txt                          AI index
GET  /llms-full.txt                     Full published content index
GET  /robots.txt                        Generated from settings
GET  /preview/{type}/{id}               Signed draft preview
```

Route order matters: `/artikel/kategori/{slug}` must be declared before `/artikel/{slug}`.

## Admin

Custom Livewire components, class-based only. Do not use the `⚡` single-file convention because the filenames are fragile on Windows, git, and CI.

```
app/Livewire/Admin/Dashboard.php
app/Livewire/Admin/Articles/{ArticlesIndex,ArticleForm}.php
app/Livewire/Admin/Projects/{ProjectsIndex,ProjectForm}.php
app/Livewire/Admin/Clients/ClientsIndex.php
app/Livewire/Admin/Services/ServicesIndex.php
app/Livewire/Admin/Content/ContentIndex.php
app/Livewire/Admin/Messages/MessagesIndex.php
app/Livewire/Admin/Settings.php
```

Implemented scope: create, edit, delete, bulk publish and unpublish, bilingual tabs, image upload, SEO fields, company content, categories, redirects, signed draft previews, and the message inbox. AI-assisted authoring is planned.

Admin behavior:

- Search, sort, pagination, and bulk publish/unpublish/delete.
- ID and EN tabs with a completeness indicator.
- Markdown editor with server-side preview.
- Slug auto-generation with manual override. A slug change writes a 301 redirect.
- Draft, scheduled, and published states. Signed preview for drafts.
- Image upload with alt text required.
- SEO panel with character counters.
- Message inbox with unread badge.
- Dashboard with counts, recent messages, and SEO health.

## Auth

- `LoginController`, `LoginRequest`, and `EnsureUserIsAdmin` middleware.
- Rate limit: five attempts per email and IP, then a one-minute lockout.
- No registration route.
- `php artisan admin:create` for a new account. `AdminUserSeeder` also creates a local admin, and requires `ADMIN_PASSWORD` outside local.
- Session regeneration on login, invalidation on logout.

## Images

- Custom `assets` disk rooted at `public/images`, URL `/images`.
- No `storage:link`, which avoids the Windows symlink privilege problem.
- On upload: validate as an image, convert to WebP, produce 640, 1280, and 1600 pixel variants.
- Store width and height for layout stability.
- Rendered with `srcset` and explicit dimensions.
- Nginx must deny PHP execution under `/images`.

## SEO and AI SEO

See `docs/seo-ai.md` for the full specification.

- Meta and JSON-LD rendered by a shared `<x-seo>` component.
- Sitemap index with child sitemaps and `lastmod`.
- RSS feed per locale.
- `llms.txt` generated from settings and published content.
- Redirects served by a fallback controller.
- Copy lint checks em dashes, banned terms, missing translations, and meta lengths.

## Testing

- Home renders all sections and section anchors.
- All section anchors exist and match the expected IDs.
- Header and mobile menu links resolve to the correct anchors.
- Section headers and cards render their topic icons.
- Reveal elements toggle `is-revealed` on entry and exit.
- The About left column sticks on desktop and stacks normally on mobile.
- The header pill appears after scroll without causing layout shift.
- No dock or keyboard shortcut layer exists.
- No horizontal overflow at 390px and 1440px.
- Drafts return 404, scheduled content stays hidden until `published_at`.
- Slug changes create 301 redirects.
- Contact validation, persistence, honeypot, and throttle.
- Admin auth gate: guest redirect, non-admin forbidden, admin allowed.
- CRUD persistence and validation for each module.
- Sitemap, feed, and `llms.txt` include published content only.
- JSON-LD parses and contains the expected types.
- Seeder is idempotent.
- Copy lint runs in tests.

## Deployment

- nginx `root /public`, PHP-FPM 8.3, MySQL 8.
- `composer install --no-dev --optimize-autoloader`.
- `npm ci && npm run build`.
- `php artisan migrate --force`.
- `php artisan optimize`.
- `php artisan admin:create` on first deploy.
- Supervisor runs `php artisan queue:work --tries=3`.
- Cron runs `php artisan schedule:run` if scheduled tasks are added.
- Back up the database and `public/images`.
- Set `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, and MySQL credentials.

## Build phases

Phases 1 to 10 are implemented: public frontend, database content, auth, admin CRUD, detail pages, categories, author pages, redirects, signed previews, sitemap index and child sitemaps, feed, robots, `llms.txt`, `llms-full.txt`, schema, copy lint, WebP image variants, and contact email notifications. Remaining optional work: AI-assisted authoring.

1. Baseline and git.
2. Copy deck approval.
3. Scaffold Laravel 13 and Livewire 4.
4. Schema, models, factories, seeders, copy lint.
5. Design system, full-width sections, and public home.
6. Portfolio, article, client routes with SEO.
7. Auth and admin shell.
8. Admin CRUD with ID and EN tabs.
9. Sitemap, feed, robots, `llms.txt`, schema, redirects.
10. Tests, deployment, and `AGENTS.md` reconciliation.

## Inputs still needed

- Production domain for `APP_URL`, canonical URLs, and `llms.txt`.
- Admin email and contact notification recipient.
- Client name confirmation and permission to publish logos.
- Original logo files if available.
- AI provider choice and key, if AI-assisted authoring is enabled.
- Real project and article copy to replace the seeded sample records when available. Sample records are flagged with `is_sample` and excluded from sitemap, feed, and `llms.txt`.
