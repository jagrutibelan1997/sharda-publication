# Publication Theme

An enterprise-grade, high-traffic, Gutenberg-native WordPress theme engineered for major digital publications, newsrooms, and magazines. Designed strictly following **WordPress VIP** coding standards, WCAG 2.1 AA accessibility guidelines, and core web vitals performance benchmarks.

---

## Key Architectural Principles

1. **WordPress-Native & Block-First**: Built from the ground up to embrace modern WordPress with `theme.json` (v3), native block styles, and reusable block patterns. No heavy third-party page builders.
2. **WordPress VIP Compatible**: All output properly escaped (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`), all inputs sanitized, no direct SQL queries, zero server-side sessions, and no environment-specific assumptions.
3. **High-Traffic Performance**:
   - `no_found_rows => true` applied across all non-paginated sub-queries to eradicate costly MySQL `SQL_CALC_FOUND_ROWS` overhead.
   - Global ID deduplication on homepage to prevent redundant post queries and duplicate rendering.
   - Defer-strategy script loading (`strategy => 'defer'`) without jQuery dependency on frontend.
   - Responsive cropped image dimensions (`publication-lead`, `publication-card`, `publication-thumb`, `publication-avatar`) with native `srcset` and lazy loading.
4. **Accessible (WCAG 2.1 AA)**:
   - Visible high-contrast focus rings (`:focus-visible`).
   - Screen-reader-tested skip links, dynamic headings, and ARIA labels.
   - Keyboard accessible mobile drawer and search modal dialog with `Escape` dismissals and focus trapping.
5. **SEO & Social Ready**: Semantic HTML5 markup (`<header>`, `<nav>`, `<main>`, `<article>`, `<figure>`, `<footer>`), structured post time tags with `published` and `updated` schema timestamps, reading time estimates, and author bylines.

---

## Directory Structure

```text
publication-theme/
│
├── style.css                      # Theme metadata & registration
├── functions.php                  # Bootstrap loader (modular architecture)
├── theme.json                     # Design tokens, typography, spacing & layout
├── index.php                      # Core fallback loop
├── front-page.php                 # Magazine publication homepage
├── home.php                       # Continuous reporting blog index
├── single.php                     # Semantic long-form article template
├── page.php                       # Editorial page template (About, Masthead)
├── archive.php                    # Taxonomy & date archive template
├── category.php                   # Editorial beat category landing page
├── author.php                     # Journalist profile & archive template
├── search.php                     # Search results page
├── 404.php                        # Accessible error 404 recovery page
├── comments.php                   # Accessible discussion template
├── header.php                     # Semantic masthead, topbar & search modal
├── footer.php                     # Semantic colophon, widgets & legal nav
│
├── template-parts/
│   ├── header/                    # Site branding, navigation, search modal
│   ├── footer/                    # Multi-column widgets & site copyright
│   ├── article/                   # Single content, author bio, related posts
│   ├── cards/                     # Reusable article card component
│   ├── navigation/                # Accessible pagination & post nav
│   └── sections/                  # Hero lead, latest stories, trending, category
│
├── patterns/                      # Core Gutenberg block patterns
│   ├── key-takeaways.php          # Editorial key takeaways box pattern
│   ├── editorial-quote.php        # Editorial pullquote block pattern
│   └── newsletter-box.php         # In-article newsletter signup pattern
│
├── inc/
│   ├── setup.php                  # Theme supports, image sizes & block styles
│   ├── enqueue.php                # High-efficiency asset loading & cache-busting
│   ├── hooks.php                  # Body classes, excerpts & title separators
│   ├── template-functions.php     # Bylines, reading time & responsive media
│   └── security.php               # Hardening, header sanitation & XML-RPC rules
│
├── assets/
│   ├── css/
│   │   ├── main.css               # Production mobile-first stylesheet
│   │   └── editor-style.css       # Gutenberg block editor stylesheet
│   └── js/
│       └── navigation.js          # Accessible vanilla JS drawer & search modal
│
├── .gitignore
└── README.md
```

---

## Reusable Article Card Component

Articles are rendered via a centralized, reusable card part:

```php
get_template_part(
    'template-parts/cards/article-card',
    null,
    array(
        'show_excerpt' => true,
        'image_size'   => 'publication-card', // 'publication-lead', 'publication-card', etc.
        'card_class'   => 'article-card-lead', // optional styling modifier
        'heading_tag'  => 'h3',
    )
);
```

---

## Gutenberg Editor Support

The theme integrates with the block editor via `theme.json`:
- **Content Max-Width**: `780px` (optimal reading measure)
- **Wide Max-Width**: `1280px`
- **Block Styles**:
  - `p` &rarr; `is-style-editorial-lead` (prominent lead paragraph)
  - `group` &rarr; `is-style-key-takeaways-card` (highlighted summary box)
  - `quote` &rarr; `is-style-editorial-minimal` (minimalist border pullquote)
- **Native Patterns**: Accessible via the "Publication Editorial" pattern category in the block inserter.

---

## Development & VIP Compatibility Notes

- Do not introduce server sessions (`$_SESSION`) or hardcoded filesystem paths.
- All non-paginated queries must retain `'no_found_rows' => true`.
- All user-facing strings must utilize translation functions with the `'publication-theme'` text domain.
- Frontend scripts must remain vanilla JS or leverage modern Web APIs without framework overhead.
