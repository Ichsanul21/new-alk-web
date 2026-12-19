# Alenkosa Design Direction

Direction for the Alenkosa company profile. It uses the full-width section layout from the supplied portfolio reference, with the brand atmosphere from `Compro Alenkosa v6.2.pdf`.

`AGENTS.md` routes agents here before UI work.

## Design read

Reading this as a B2B company profile for enterprise and public-sector buyers, in a bold editorial technology style, with dial ENERGY 3 / RHYTHM 2 / MOTION 3.

## Identity

- Character: calm, precise, ambitious, with a bolder editorial frame.
- Audience: decision makers in enterprises, ministries, and public institutions.
- Structure: full-width sections with generous whitespace. No outer card containers. Section sheets may use a rounded top edge, overlap, and a top shadow.
- Cards appear inside the services, process, work, and notes sections.
- Background: a quiet technical field. Soft washes, paper grain, a signal field in the hero, and a signal mesh in the contact band.
- Main color: `#000AA5`.
- Feeling: a studio that asks good questions and ships durable systems. Not a hype-driven startup.

## Dials

| Dial | Value | Reason |
|---|---|---|
| ENERGY | 3 | Oversized type, a strong blue, and a bold opening section |
| RHYTHM | 2 | Section tones and content layouts vary, but the container and spacing stay consistent |
| MOTION | 3 | Soft section slide transitions, interactive signal lines, hero signal drift, reversible reveals, and hover feedback |

## Palette

| Token | Hex | Use |
|---|---|---|
| `primary` | `#000AA5` | Primary buttons, links, section eyebrows, highlight word, focus rings |
| `primary-dark` | `#00077A` | Hover and active states |
| `primary-soft` | `#E6E9FF` | Services section background, tints, badges |
| `ink` | `#0B0B0B` | Headlines and body text |
| `sky` | `#BFD9EF` | Hero wash, tints |
| `lavender` | `#E2D4E2` | Gradient partner, small accents |
| `mist` | `#D3E5F4` | Dividers and secondary surfaces |
| `slate` | `#4A5560` | Secondary text on light surfaces |
| `paper` | `#FFFFFF` | Cards and form surfaces |
| `page` | `#F7F8FC` | Page and light section background |

Rules:

- Core palette: primary, sky, lavender. Ink and paper are neutral. No additional accent.
- White on `#000AA5` passes contrast. `#000AA5` on white and on sky passes for text.
- White text is not allowed on sky or lavender. Use ink.
- The highlighted word in the headline is `#000AA5`, with no background block.
- The contact band is the only large blue surface. The hero disc is the only other solid blue shape.
- No neon, no second accent, no gradient text.

## Background system

Each section may use a soft tone gradient, the fixed 2 percent noise overlay, and one signal motif. Do not stack more than one motif per section.

- Hero: sky and lavender radial washes, one signal arc, and the signal field.
- Light sections: gradient tones from paper, `#F7F8FC`, or `#E6E9FF`, with a fixed 2 percent noise overlay.
- Motifs: oversized section icon watermark at 2 percent or one signal arc or line at 10 percent. Place them at section edges, never behind body text. Page headers and detail pages also use 2 percent watermarks.
- Sheet stack: full-width sections use a 56px top radius, a strong top shadow, and a hairline edge. Each home section is sticky at 80px, and the next sheet rises over the previous one. The previous sheet stays behind and recedes 12px with a 0.95 scale as the next approaches. Each full sheet keeps a 14vh dwell tail so the next sheet does not cover content immediately. The hero is exactly 100svh. The client strip is a compact sheet right after the hero and has its own sticky slot. No junction line.
- Fit screen: on desktop at 1440x900 and 1366x768, home content fits `calc(100svh - 80px)`. About, Direction, Services, Work, Process, Notes, and Contact use compact spacing and layouts. All copy stays visible. The client strip is compact by design and is not fit-screen.
- Scroll snap: use a custom forward-only scroll-end assist rather than CSS scroll snap. It pulls softly to the next sheet start only when within 80px, using custom easing. Active on desktop home and listing pages, never on long reading pages.
- Contact band: `#000AA5` with a white signal mesh and one white arc at low opacity.
- Services and notes use tinted bands to create rhythm.
- No full-page grid, blueprint, dot matrix, particle field, or glassmorphism.
- Interactive signal lines may animate across sections. They are decorative, low opacity, and paused when offscreen. Glow is limited to the one or two lines nearest the cursor.
- Motif layers use `pointer-events-none`, `aria-hidden`, and `overflow-hidden` on the layer.

## Page sections

| # | Section | Tone | Motif | Layout |
|---|---|---|---|---|
| 1 | Hero | Gradient wash | Signal arc plus field | Headline, system field, CTAs, capability tags |
| 2 | Clients | Paper gradient | None | Trusted-by line, CTA, running logo marquee |
| 3 | About | Paper gradient | About icon plus lavender wash | Split intro and narrative, pillar rows |
| 4 | Direction | Paper gradient | About icon | Vision, mission, and values in three columns |
| 5 | Services | Primary soft gradient | Services icon plus arc | Four service cards |
| 6 | Work | Paper gradient | Work icon | Three project cards |
| 7 | Process | Paper gradient | Signal line | Four step cards plus capability cards |
| 8 | Notes | Page gradient | Notes icon | Three article cards |
| 9 | Contact | Primary | White arc plus mesh | WhatsApp, QR, and form surface |

Section rules:

- Full-width background, inner content in `.site-shell`.
- Vertical padding 80px mobile, 96px tablet, 128px desktop.
- Section header: eyebrow left, large title left, intro right on desktop.
- Sheet sections may use a rounded top edge, overlap, and a top shadow. No card border or inner container around a section.
- Section anchors are public URLs. Do not rename them after launch.

## Cards

Cards are used only where the reference uses them.

Services:

- Four equal cards in a row.
- White on the soft blue band.
- 1px border, 16px radius, no heavy shadow.
- Number, title, lead, body, bullets, best-for line, text CTA.
- 4 columns desktop, 2 tablet, 1 mobile.

Process:

- Four step cards in a row, white on the paper band.
- 1px border, 16px radius, no heavy shadow.
- Number chip, title, and body. No timeline dots or top rules.
- Six capability cards below the steps, lighter padding, icon tile on the left.

Work:

- Three cards in a row.
- 4:3 media area, number, `Contoh` badge, title, description, tags.
- Placeholder cards use a `Contoh` or `Sample` badge and distinct content.
- No invented project names or outcomes.

Notes:

- Three cards with a topic, `Contoh` badge, title, and short note.
- Replace with real articles when the CMS is ready.

## Icons

- Custom inline SVG set, 24px grid, 1.6px stroke, primary color.
- Rounded line caps, geometric shapes, no icon library.
- Section headers: 28px tile with `bg-primary/10`, icon inside.
- Service cards: 40px tile top left, number top right.
- Work cards: 28px tile next to the title.
- Notes cards: 28px tile next to the category.
- Pillars and capabilities: 28 to 40px tiles.
- Contact: white/15 tile on the blue band.
- Icons must relate to the content. No sparkles, robots, or generic AI glyphs.

## Typography

| Role | Family | Weights | Notes |
|---|---|---|---|
| Display | Raleway | 500, 600, 700 | Headlines, card titles, large numbers |
| Body | Open Sans | 400, 500, 600 | Paragraphs, labels, forms, UI |

- Self-host with `@fontsource/raleway` and `@fontsource/open-sans`.
- `font-display: swap`. Preload the files used above the fold.
- Type scale: 12, 14, 16, 18, 22, 28, 36, 48, 64, 80.
- Body line height 1.6. Display line height 1.05 to 1.15.
- Formatting: `H1` at 82px desktop and 42px mobile.
- Maximum paragraph width 68 characters.
- No monospace headings.

## Layout

- Outer max width 1320px. Inner content max 1200px.
- 12-column grid, 24px gutters.
- Hero: 58/42 split. Headline left, system field right.
- Hero top spacing is tight: 16 to 24px under the header.
- Header: transparent at the top, pill surface after 16px of scroll. The pill is 64px high inside an 80px header, max width 1320px, white, rounded, soft shadow.
- Section header: two columns on desktop, stacked on mobile.
- Footer: three columns plus a copyright row.
- No alternating card widths. Full-width sections provide the rhythm.

## Components

- Buttons: primary `#000AA5` fill with white text. Secondary transparent with ink border. Radius 8px. Minimum height 48px.
- Header CTA: pill radius, because it is the persistent navigation action.
- Inputs: paper fill, 1px mist border, 8px radius, primary focus ring.
- Cards: 16px radius, 1px border, no heavy shadow.
- Media panels: 16px radius, no heavy shadow.
- Rules: 1px mist lines. No colored left stripes.
- Icons: custom inline SVG set with primary color. Use `x-icon` and `x-icon-tile`.
- Images: real project imagery or none. No stock illustrations, no 3D blobs.

## Motion

- Hero signal drift: 12-second loop, paused under `prefers-reduced-motion`.
- Section slide: sheet sections rise over the previous sheet. Content moves up 90px, fades in, and settles at scale 1. The previous sheet translates down 14px, scales to 0.97, and dims slightly. Scroll is never locked.
- Fit-screen sections are vertically centered inside `calc(100svh - 80px)` on desktop. Below 760px viewport height, fit-screen is disabled and sections flow normally.
- Soft snap: after scroll stops, the page eases to the next sheet start only if it is within 80px. No wheel hijacking, no mandatory snap, no backward pull.
- Stacked sections: home sections stick at 80px. The next section covers the previous one. No junction line or progress line.
- Per-section reveal: About splits left and right, Services scales, Work clips from below, Process slides from the left, Notes fades, and Contact splits text and form.
- Tech lines: up to 10 decorative paths per section. Lines draw in with a dash offset, two or three pulses travel along active paths, and the nearest one or two paths to the cursor brighten and gain a limited halo. The layer follows scroll progress and pauses offscreen.
- Split headings: section titles reveal word by word with a mask and 55ms stagger. The heading keeps an accessible label.
- Mobile: tech lines reduce to three static paths, soft snap is disabled, stacking is disabled, and sheet overlap is reduced.
- Scroll reveals: 650ms, translateY 28px or scale 0.98, opacity 0 to 1.
- Stagger: 60 to 90ms per card or list item.
- Reveals reverse when the element leaves the viewport.
- Split section reveals: About uses left and right, Services scales, Work clips, Process slides from the left, Notes fades, and Contact splits text and form.
- Stacked home sections reveal once and do not reverse when covered by the next sheet. Other pages keep the reversible reveal.
- Home Work cards clip in from the section state, not from a per-card observer. A card that starts fully clipped can never satisfy its own IntersectionObserver, so it would stay invisible.
- Navbar shrink is continuous with scroll progress, not a one-time class switch.
- Client marquee: a separate compact sheet directly below the hero. Logos render at 40px mobile and 48px desktop, capped at 180px and 220px wide. The loop runs 110 seconds linearly, pauses on hover, and becomes a static wrapped grid under `prefers-reduced-motion`.
- Client strip clearance: leave at least 32px between the logo row and the next sheet when fit-screen is off. The About sheet uses a 48px negative overlap there, so the marquee needs a 72px bottom padding to keep its logos clear. Under 768px the overlap is 20px, so 60px is enough. Inside fit-screen, 48px keeps the same visual gap.
- Reduced motion: all content visible immediately.
- Hover: 150ms color and transform changes.
- Focus: immediate and visible.
- Smooth anchor scrolling, disabled under `prefers-reduced-motion`.
- No scroll-triggered fade-ups on every section beyond the reveal system.
- No parallax, no cursor-follow effects.

## Accessibility

- WCAG AA minimum: 4.5:1 for body text, 3:1 for large text.
- Keyboard reachable in visual order.
- Visible focus ring in `#000AA5` on every interactive element.
- Tap targets at least 44px.
- Form errors tied to fields with `aria-describedby`.
- Images have descriptive alt text. Decorative images use empty alt.
- Language attribute matches the page locale.

## Identity motif

The blue disc and the section icon tiles are the repeating brand gestures. The signal field represents connected systems: software, IoT, AI, and data. The contact mesh repeats that language at the end of the page.

## Do and do not

Do:

- Use full-width sections with generous whitespace.
- Vary section background tones.
- Use cards only inside services, process, work, and notes.
- Use `#000AA5` as the single accent.
- Use real logos and real work.
- Write headings that name the outcome.

Do not:

- Wrap sections in rounded cards.
- Add chapter numbers, chapter labels, or next-chapter links.
- Add a floating dock or keyboard shortcut layer.
- Use a full-page grid, glow, glass, or particle field.
- Nest cards inside cards.
- Put white text on sky or lavender.
- Use fake stats, portraits, timelines, or client names.

## Decision reasons

- `#000AA5`: requested by the client as the main color. It replaces the reference lime and gives the brand a stronger corporate presence.
- Full-width sections: the supplied reference uses editorial bands, not floating cards. This keeps the page closer to that design and gives each section room to breathe.
- Four service cards: the reference uses an equal four-card row. The four service lines carry equal importance.
- Three work cards: the reference uses a three-card project row. Placeholder cards keep the layout honest until real projects exist.
- Signal mesh: the company builds connected software, IoT, and data systems. The mesh expresses that idea without a generic grid.
- Icons: content-specific technical glyphs make the dense sections scannable and match the reference's icon tiles.
- Scroll reveals: reversible motion signals section changes without hiding content permanently, and it is disabled under reduced motion.
- Split section reveals: give each section a different entrance direction so the stacked sheets do not feel repetitive.
- Pill header: adds depth after scroll while keeping the hero clean at the top.
- Tight hero: the reference starts high, so the top padding is reduced to bring the headline into the first viewport.
- No dock: the header and mobile menu already cover navigation, and the page is shorter without chapter containers.
