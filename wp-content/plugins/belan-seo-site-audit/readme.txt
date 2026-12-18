=== Belan SEO Site Audit ===
Contributors: jagrutibelan
Donate link: https://wordpress.org/plugins/belan-seo-site-audit/
Tags: seo, belan-seo-site-audit, seo audit, site audit, crawler, sitemap
Requires at least: 5.8
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Belan SEO Site Audit is a simple website-wide SEO auditing tool that scans a domain, automatically discovers pages, checks common SEO factors, calculates SEO scores, and generates downloadable reports.

== Description ==

Belan SEO Site Audit analyzes the public HTML of your website to identify critical search engine optimization issues and provide clear, actionable recommendations.

Unlike basic single-page audit tools, Belan SEO Site Audit requires only your primary website domain URL (e.g. `https://example.com`). It automatically discovers your site's internal pages using XML Sitemaps (`/sitemap.xml`, `/wp-sitemap.xml`), `robots.txt` directives, and DOM internal link crawling.

### Key Features

* **Single Domain Input Flow**: Enter one URL to audit your entire website automatically.
* **Automatic Page Discovery**: Discovers pages via XML Sitemaps, robots.txt, and link crawler.
* **Comprehensive SEO Audit**: Performs 7-category checks including Titles, Meta Descriptions, Headings (H1-H3), Content Depth, Image ALT text, Links, Open Graph social tags, Viewport, HTTPS, and Robots directives.
* **Belan SEO Site Audit Score**: Calculates deterministic page and overall site scores (0-100) with visual status badges.
* **Client PDF & CSV Reports**: Export branded printable PDF audit reports and RFC 4180 CSV data files.
* **Scan History**: Retains past audit history for quick re-scanning and progress comparison.
* **Built-in Security**: Hardened with strict SSRF protection, IP blocklists, nonces, and user capability checks.

== Installation ==

1. Upload the `belan-seo-site-audit` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Navigate to **Dashboard → Belan SEO Site Audit** to run your first website audit.

== Frequently Asked Questions ==

= Does Belan SEO Site Audit modify my website files or database? =
No. Belan SEO Site Audit is strictly a read-only auditing tool. It fetches your public website pages over HTTP/HTTPS, analyzes the HTML output, and generates reports. It never alters your site files, sitemaps, or database content.

= Can I use Belan SEO Site Audit without an XML sitemap? =
Yes. If no XML sitemap or robots.txt file is detected, Belan SEO Site Audit automatically falls back to crawling internal links found on your pages.

= Is the Belan SEO Site Audit Score a Google ranking factor? =
No. The score is calculated based on standard public SEO best practices and recommendations. It provides an actionable quality checklist and is not an official search engine ranking metric.

== Screenshots ==

1. Belan SEO Site Audit initial scan dashboard with single domain input.
2. Live scanning progress bar with pages discovered and current URL.
3. Website SEO score hero overview with SVG radial score meter and category breakdown.
4. Actionable recommendations list with affected page URLs.
5. Page results table with live search, filters, and detailed per-page SEO check cards.
6. Downloadable PDF printable audit report.

== Changelog ==

= 1.0.0 =
* Initial release on WordPress.org Plugin Directory.
