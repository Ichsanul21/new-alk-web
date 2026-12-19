# SEO and AI SEO Specification

This document defines how the site is rendered for search engines and AI answer engines. Copy lives in `resources/content/copy-deck.md`.

## Goals

- Every public page is crawlable as server-rendered HTML.
- Every indexable page has one canonical URL, one H1, and a clear description.
- Structured data describes the company, its work, its articles, and its authors.
- AI crawlers can read a clean index at `/llms.txt` and full pages without JavaScript.
- Drafts, previews, and the admin panel never enter the index.

## Public outputs

| Output | Route | Notes |
|---|---|---|
| Sitemap index | `/sitemap.xml` | Links to child sitemaps |
| Page sitemap | `/sitemaps/pages.xml` | Home, work, insights, clients, privacy |
| Article sitemap | `/sitemaps/articles.xml` | Published only, `lastmod` from `updated_at` |
| Project sitemap | `/sitemaps/projects.xml` | Published only |
| Taxonomy sitemap | `/sitemaps/taxonomy.xml` | Categories and authors. Tags are `noindex` |
| RSS | `/feed.xml` and `/en/feed.xml` | Latest published articles |
| AI index | `/llms.txt` | English summary with Indonesian and English links |
| Full AI index | `/llms-full.txt` | Optional. Full text of published articles and projects |
| Robots | `/robots.txt` | Generated from settings, includes sitemap |
| Redirects | fallback route | Reads `redirects` table, returns 301 |

Static files must not shadow these routes. If `public/robots.txt` exists, remove it or generate it at deploy.

Section anchors on the home page (`#layanan`, `#karya`, `#kontak`, and the rest) are fragments of the home URL. They share the home canonical and do not appear as separate sitemap entries.

## Meta component

A single Blade component renders the head tags for every page.

```
<x-seo
    :title="$title"
    :description="$description"
    :canonical="$canonical"
    :image="$image"
    :robots="$robots"
    :locale="$locale"
    :alternates="$alternates"
    :schema="$schemaGraph"
/>
```

Required output:

- `<title>`, `<meta name="description">`, `<link rel="canonical">`.
- `<meta name="robots">` with `max-image-preview:large` for indexable pages.
- Open Graph: `og:type`, `og:title`, `og:description`, `og:url`, `og:image`, `og:locale`, `og:locale:alternate`.
- Twitter card: `summary_large_image`.
- `hreflang` links for `id`, `en`, and `x-default`.
- One `<script type="application/ld+json">` containing an `@graph`.

## Schema map

| Page | Types |
|---|---|
| Home | `Organization`, `WebSite` |
| Portfolio index | `CollectionPage`, `ItemList`, `BreadcrumbList` |
| Project detail | `CreativeWork`, `BreadcrumbList`, `ImageObject` |
| Insights index | `CollectionPage`, `ItemList`, `BreadcrumbList` |
| Article detail | `BlogPosting`, `Person`, `BreadcrumbList`, optional `FAQPage` |
| Author page | `ProfilePage`, `Person`, `BreadcrumbList` |
| Category page | `CollectionPage`, `BreadcrumbList` |
| Contact | `ContactPage`, `Organization` |
| Privacy | `WebPage` |

Rules:

- `Organization` includes name, URL, logo, description, `sameAs` when social URLs exist, and `contactPoint` for WhatsApp. No founder or employee data.
- `BlogPosting` includes headline, description, image, `datePublished`, `dateModified`, author URL, publisher, and `mainEntityOfPage`.
- `CreativeWork` includes name, description, creator, dateCreated, image, and URL.
- `FAQPage` is rendered only when real FAQs exist for that record.
- `BreadcrumbList` matches the visible breadcrumb.
- No aggregate ratings, reviews, prices, or awards unless real data exists.

## llms.txt

The file is generated, not hand-written on every publish.

Structure:

```markdown
# Alenkosa

> Tech Development & Intelligence Company

Two to three sentences describing the company, its services, and its audience.

## Company
- [About]({base_url}/en#about): one line
- [Services]({base_url}/en#services): one line
- [Contact]({base_url}/en#contact): one line

## Indonesian
- [Beranda]({base_url}/)
- [Portofolio]({base_url}/portofolio)
- [Artikel]({base_url}/artikel)

## English
- [Home]({base_url}/en)
- [Work]({base_url}/en/work)
- [Insights]({base_url}/en/articles)

## Work
- [Project title]({base_url}/portofolio/slug): summary

## Insights
- [Article title]({base_url}/artikel/slug): summary, published date
```

Rules:

- Include published content only.
- Keep each line under 200 characters.
- Use the canonical URL.
- Do not include drafts, previews, or admin routes.
- `llms-full.txt` is optional. Generate it only if page count stays manageable.

## Crawler policy

`site_settings.ai_crawler_policy` controls `/robots.txt`.

| Value | Behavior |
|---|---|
| `allow_all` | Allow all crawlers, disallow `/admin` and `/preview` |
| `search_only` | Allow search crawlers, disallow training crawlers |
| `block_all` | Disallow all AI crawlers, keep search engines allowed |

Default: `allow_all`.

Keep user agent lists in `config/seo.php`, not in Blade. User agents change over time.

Optional `Content-Signal` response header:

```
Content-Signal: search=yes, ai-input=yes, ai-train=no
```

Only send it if the client approves the policy. It is not a replacement for `robots.txt`.

## Redirects

- Changing a slug writes `from_path` and `to_path` with status 301.
- The fallback route looks up `from_path`, increments `hits`, and redirects.
- The admin redirect manager can add, edit, and delete rules.
- Never redirect to an external domain without review.

## Content rules for AI readability

- One H1 per page. Section headings in order.
- Answer-first summary at the top of every article and project.
- Explicit published and updated dates.
- Named author with a bio and author page.
- Short paragraphs and descriptive link text.
- Tables and lists where they clarify, not as decoration.
- Citations for factual claims.
- Descriptive alt text for every image.
- No content hidden behind JavaScript-only interactions.
- Related links between services, projects, and articles.

## AI-assisted authoring

Optional, behind `AI_SEO_ENABLED`.

- Laravel AI SDK, isolated in `AiSeoAssistant`.
- Admin actions: generate meta title, meta description, AI summary, and FAQ suggestions.
- Input is the current record body and company summary. Do not send contact messages or personal data.
- Output fills fields for human review. Never auto-publish.
- Validate length and banned terms before applying.
- Hide the actions when no provider key is configured.
- Log usage counts, not message bodies.

## Testing

- `sitemap.xml` returns 200 and excludes drafts and `noindex` records.
- `llms.txt` includes published articles and projects, and excludes drafts.
- `feed.xml` has valid RSS and uses canonical URLs.
- Article pages contain `BlogPosting` with author and dates.
- Project pages contain `CreativeWork`.
- FAQ pages contain `FAQPage` only when FAQs exist.
- Canonical URLs match the current locale.
- `hreflang` includes `id`, `en`, and `x-default`.
- Slug changes return 301.
- `robots.txt` reflects each crawler policy.
- Copy lint flags em dashes, banned terms, missing translations, and meta fields outside the target length.

## Limits

- `llms.txt` is an emerging convention, not a ranking guarantee.
- Structured data helps machines read the page. It does not replace clear writing.
- AI crawler user agents change. Keep the policy configurable.
- No fake reviews, ratings, awards, or statistics in schema or copy.
