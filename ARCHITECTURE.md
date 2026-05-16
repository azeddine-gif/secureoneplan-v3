# SecureOnePlan.com — Self-Healing Revenue Engine V3

Premium IPTV streaming platform with multi-language SEO domination, programmatic landing pages, and self-healing routing infrastructure.

## Architecture Overview
- **Stack:** Custom PHP 8.3 + inline Critical CSS (no framework, no build step)
- **Domain:** secureoneplan.com
- **Hosting:** Hostinger / LiteSpeed
- **WhatsApp:** +33644650525
- **Languages:** 6 (English, French, Spanish, German, Swedish, Dutch)

---

## Core Engine Components

### 1. Self-Healing Router (`router.php`)
- Intercepts all 404s via `.htaccess`
- Logs unknown slugs to `data/healed_links.json`
- Serves `bridge-template.php` with dynamic content (HTTP 200, bot-safe)
- Geo-targets via `HTTP_CF_IPCOUNTRY` with `GEO_LANGUAGE_MAP` (60+ countries)
- Routes `/xx/s/keyword-slug` → programmatic keyword landing pages
- Routes `/xx/blog/slug` → blog engine articles (120 dynamic articles)

### 2. Blog Engine (`includes/blog-articles.php` + content files)
- Data-driven blog system with 20 articles × 6 languages = **120 articles**
- Articles served via router — no physical PHP files per article
- Content stored in `includes/blog-content/{lang}/{id}.php` (each returns an array)
- Magazine-style listing with featured hero, category pills, responsive grid
- Premium article template: sticky TOC sidebar, reading progress bar, breadcrumbs, related articles, Article schema JSON-LD
- Categories: Tutorial, Guide, Comparison, Troubleshooting

### 3. Programmatic Keyword Engine (`includes/keyword-page.php` + `keywords.php`)
- 273 keyword landing pages across 6 countries
- Routes: `/xx/s/keyword-slug`
- Dynamic content blocks based on tags (sports, devices, VOD, etc.)
- Localized FAQ with FAQPage JSON-LD
- Internal linking via related pages

### 4. Smart Geo-Detection (`includes/config.php`)
- `GEO_LANGUAGE_MAP` maps 60+ countries to correct site directory
- Spanish-speaking countries (MX, AR, CO, etc.) → `/es/`
- French-speaking countries (BE, CH, CA-FR, MA, etc.) → `/fr/`
- German-speaking (AT, CH-DE) → `/de/`
- Nordic countries → `/se/`
- Default for unmatched → `/fr/`

### 5. Comprehensive Schema (`includes/schema.php`)
8 JSON-LD types per home page:
- Organization, WebSite, WebPage, BreadcrumbList
- Product, Service, FAQ, Reviews (AggregateRating 4.8/5)
- Article schema for blog posts

### 6. Sitemap Generator (`sitemap-generator.php`)
- Master sitemap index + 6 regional sitemaps + 1 legacy sitemap
- Indexes: 4 main pages × 6 countries + 120 blog articles + 273 keyword pages + legal pages
- Hreflang alternates with `x-default` → `/`
- Run via: `https://secureoneplan.com/sitemap-generator.php?key=secureoneplan2026`
- Cron: `0 0,6,12,18 * * *`

### 7. Logo Marquees (`includes/logos-marquee.php`)
- Animated infinite-scroll streaming services row (Netflix, HBO, Viaplay, Prime, Shahid, Apple TV+, beIN, TOD, Disney+, DAZN, ESPN+, Canal+, Paramount+, Hulu, Peacock, OSN+, Sky Sports, etc.)
- Animated device marquee (Samsung, LG, Firestick, iPhone, Android, Windows, MAC, MAG, Formuler, Nvidia Shield, Roku, Enigma2, etc.)
- Pauses on hover, fully mobile-responsive

### 8. Multi-Language Footer (`includes/footer.php`)
- Full translations for 6 languages
- Payment provider badges: Visa, Mastercard, PayPal, Stripe (inline SVG)
- Localized quick links, legal, support sections

---

## Directory Structure
```
/
├── .htaccess                    # Routes all 404s to router.php, HSTS, trailing slash enforcement
├── router.php                   # Self-healing route engine + blog + keyword routing
├── bridge-template.php          # Dynamic 404-rescue landing page
├── sitemap-generator.php        # Auto sitemap builder (CLI + cron)
├── sitemap-index.xml            # Master sitemap index
├── sitemap-{country}.xml        # 6 regional sitemaps
├── sitemap-legal.xml            # Legal pages sitemap
├── legacy-sitemap.xml           # Auto-grown from healed URLs
├── data/healed_links.json       # Discovered legacy URL log
│
├── includes/
│   ├── config.php               # Global config, GEO_CONFIG, GEO_LANGUAGE_MAP
│   ├── geo.php                  # Country detection & resolution
│   ├── pricing.php              # Pricing tiers per currency
│   ├── head.php                 # <head> + all inline CSS (blog, marquee, hero, etc.)
│   ├── header.php               # Localized nav component
│   ├── footer.php               # Multi-language footer + payment badges
│   ├── whatsapp.php             # WhatsApp deep-link generator
│   ├── schema.php               # 8 JSON-LD schema generators
│   ├── logos-marquee.php        # Streaming services + device logo marquees
│   ├── blog-articles.php        # Blog engine registry (20 articles × 6 lang slugs)
│   ├── blog-template.php        # Premium article page renderer
│   ├── blog-listing.php         # Magazine-style listing page renderer
│   ├── blog-links.php           # Home page blog cards (engine-aware)
│   ├── keywords.php             # 273 programmatic keyword definitions
│   ├── keyword-page.php         # Keyword landing page template engine
│   ├── sports-rss.php           # Sports news RSS feed component
│   └── blog-content/            # Article translations
│       ├── en/1.php … 20.php    # English content
│       ├── fr/1.php … 20.php    # French content
│       ├── es/1.php … 20.php    # Spanish content
│       ├── de/1.php … 20.php    # German content
│       ├── sv/1.php … 20.php    # Swedish content
│       └── nl/1.php … 20.php    # Dutch content
│
├── assets/
│   ├── css/style.css            # Supplemental styles
│   └── img/
│       └── slide-sports-streaming.webp  # Hero TV image
│
├── us/  fr/  es/  de/  se/  nl/  # 6 country directories
│   ├── index.php                # Home page (streaming marquee, device marquee, blog links)
│   ├── offers.php               # Pricing/offers page
│   ├── iptv-for-resellers.php   # Reseller landing
│   ├── blog.php                 # Blog listing (uses blog engine)
│   └── blog/                    # Legacy blog files (still routed)
│
└── legal/
    ├── dmca.php, refund-policy.php, terms-of-service.php
    ├── privacy-policy.php, installation-guide.php, faqs.php
```

---

## 20 Blog Articles (× 6 languages = 120 total)

SEO keyword-first titles, all targeting "how to install IPTV" intent:

| # | Topic |
|---|-------|
| 1 | TiviMate Firestick Installation Guide |
| 2 | IPTV Smarters Pro Setup Guide |
| 3 | IBO Player Pro Installation (Samsung/LG) |
| 4 | Install IPTV on Samsung Smart TV |
| 5 | Install IPTV on LG Smart TV |
| 6 | Setup IPTV on Android Box |
| 7 | Watch IPTV on iPhone & iPad |
| 8 | IPTV on Windows PC |
| 9 | Setup IPTV on MAG Box |
| 10 | Formuler Z11 Pro IPTV Setup |
| 11 | M3U Playlist IPTV Setup Guide |
| 12 | Xtream Codes IPTV Setup Guide |
| 13 | Best IPTV Apps 2026 Comparison |
| 14 | Fix IPTV Buffering Issues |
| 15 | IPTV EPG Guide Setup Tutorial |
| 16 | Best VPN for IPTV Setup Guide |
| 17 | IPTV vs Cable TV Comparison 2026 |
| 18 | Watch Live Sports with IPTV Guide |
| 19 | IPTV Parental Controls Setup Guide |
| 20 | Record IPTV Streams Guide |

---

## Design System

- **Background:** `#0a0a0a` (near-black)
- **Accent:** `#007AFF` (electric blue)
- **Font:** SF Pro / system-ui fallback
- **Cards:** Glassmorphism (`backdrop-filter: blur(20px)`)
- **Images:** WebP only, lazy-loaded
- **Radius:** `--radius: 16px` (large), `--radius-sm: 8px` (small)

### TV Hero Showcase
- Single static full-sized image of friends watching football (no slider animation)
- TV frame with stand and base, mobile-optimized

### Blog Design
- **Listing page:** Magazine-style with featured hero card + category filter pills + responsive grid
- **Article page:** Sticky sidebar TOC (desktop), reading progress bar at top, breadcrumbs, related articles, WhatsApp CTA
- **Mobile:** Single column, horizontal-scroll pills, collapsible TOC

---

## Pricing Tiers

| Category | Currency | 1 Month | 3 Months | 6 Months | 12 Months |
|----------|----------|---------|----------|----------|-----------|
| CAT 1    | EUR      | 9.99    | 24.99    | 44.99    | 59.99     |
| CAT 2    | SEK      | 109     | 279      | 499      | 659       |
| CAT 3    | USD      | 10.99   | 27.99    | 49.99    | 64.99     |

## Geo-Targeting

| Country | Directory | Currency | Language | Locale |
|---------|-----------|----------|----------|--------|
| FR      | /fr/      | EUR      | French   | fr_FR  |
| ES      | /es/      | EUR      | Spanish  | es_ES  |
| SE      | /se/      | SEK      | Swedish  | sv_SE  |
| US      | /us/      | USD      | English  | en_US  |
| NL      | /nl/      | EUR      | Dutch    | nl_NL  |
| DE      | /de/      | EUR      | German   | de_DE  |

`GEO_LANGUAGE_MAP` routes additional countries to the right language site:
- MX, AR, CO, CL, PE, VE → `/es/`
- BE, CH, CA-FR, MA, DZ, TN, SN, CI → `/fr/`
- AT → `/de/`
- NO, DK, FI, IS → `/se/`
- GB, IE, AU, NZ, CA-EN → `/us/`

---

## SEO Strategy

**Per home page:**
- 10 hyper-specific country keywords in meta tags
- Title tag keyword-first, under 60 chars
- 8 JSON-LD schema types for maximum SERP coverage
- Hreflang matrix for all 6 languages + `x-default`
- WebP images with country-specific alt tags
- Reviews schema with AggregateRating 4.8/5 (7,246 reviews)

**Programmatic SEO:**
- 273 keyword landing pages (`/xx/s/keyword-slug`)
- 120 blog articles (`/xx/blog/slug`)
- All auto-indexed in sitemap
- Internal linking via related articles + related keyword pages

**Technical SEO:**
- HSTS preload, www→non-www 301
- Trailing slash consistency (country dirs WITH, all others WITHOUT)
- `max-image-preview:large`, `max-snippet:-1`, `max-video-preview:-1`
- Core Web Vitals optimized (replaces AMP)
- DNS prefetch for unsplash.com, wa.me
- Critical CSS inlined in `<head>`

---

## Deployment

1. Upload all files via SFTP/Hostinger File Manager
2. Run sitemap generator: `https://secureoneplan.com/sitemap-generator.php?key=secureoneplan2026`
3. Submit sitemap to Google Search Console: `https://secureoneplan.com/sitemap-index.xml`
4. Set cron for sitemap refresh: `0 0,6,12,18 * * * php /path/to/sitemap-generator.php`

---

## File Counts

- **6** country directories (us, fr, es, de, se, nl)
- **20** blog articles × **6** languages = **120** content files
- **273** programmatic keyword landing pages
- **8** JSON-LD schema types per page
- **18** streaming service logos in marquee
- **14** device types in marquee
- **4** payment provider badges in footer
