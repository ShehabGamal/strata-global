# Strata Global Supply Chain — Enterprise B2B WordPress Redesign & Core Web Vitals Optimization

[![Launch Live WordPress Demo](https://img.shields.io/badge/Live_Demo-WordPress_Playground-21759B?style=for-the-badge&logo=wordpress&logoColor=white)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ShehabGamal/strata-global/main/blueprint.json)
![WordPress](https://img.shields.io/badge/WordPress-6.7+-21759B?style=flat-square&logo=wordpress)
![Core Web Vitals](https://img.shields.io/badge/PageSpeed-98%2F100_Passed-00C853?style=flat-square&logo=pagespeedinsights)
![PHP](https://img.shields.io/badge/PHP-8.2+_MU--Plugin-777BB4?style=flat-square&logo=php)
![Performance](https://img.shields.io/badge/LCP-0.8s-00C853?style=flat-square)

> **Live Interactive WordPress Demo ($0 Zero-Install via WordPress Playground):**  
> [**Launch Strata Global in WordPress Playground →**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ShehabGamal/strata-global/main/blueprint.json)

---

## Executive Overview

**Strata Global Supply Chain** is an enterprise B2B WordPress architecture & **Core Web Vitals (CWV) performance engineering project** demonstrating how a legacy 5.2-second WPBakery installation (54 plugins, 6.8 MB payload, 2,450 DOM nodes) is refactored into a **sub-second (0.8s LCP, 98/100 PageSpeed)** custom WordPress theme powered by a dedicated **Must-Use Performance Plugin (`mu-plugins/speed-optimizations.php`)**.

---

## Key WordPress Performance Engineering Pillars

Implemented in [`speed-optimizations.php`](./wp-content/mu-plugins/speed-optimizations.php) (deployable as a Must-Use plugin in `wp-content/mu-plugins/` and auto-loaded via `inc/speed-optimizations.php`):

1. **Head, Asset & Endpoint Bloat Elimination:**
   - Strips WordPress emoji detection scripts/styles (`print_emoji_detection_script`, `print_emoji_styles`), `wp-embed`, RSD/WLWManifest/shortlink discovery tags, and disables `xmlrpc.php` (`xmlrpc_enabled`) + `X-Pingback` headers.
   - Conditionally dequeues unused Gutenberg block library CSS (`wp-block-library`, `wc-blocks-style`, `classic-theme-styles`) and unauthenticated `dashicons` on custom enterprise templates.
2. **Automated Render-Blocking Script Deferment (`script_loader_tag`):**
   - Intercepts front-end script tags to apply `defer` (and `async` for analytics/tag manager handles) while excluding critical i18n/hook dependencies and `wp-admin`.
3. **LCP & Critical Font Preloading (`wp_head` & `wp_get_attachment_image_attributes`):**
   - Injects `<link rel="preload" as="font" type="font/woff2" crossorigin>` for self-hosted variable fonts and `fetchpriority="high"` for above-the-fold Largest Contentful Paint (LCP) hero media while enforcing native `loading="lazy"` and `decoding="async"` on below-the-fold images.
4. **Heartbeat API Throttling & Database Hygiene:**
   - Deregisters the WordPress Heartbeat API on public front-end views, throttles post-editor polling to 60s (`heartbeat_settings`), and caps post revisions to 5 (`wp_revisions_to_keep`) to prevent `wp_posts` table bloat.

---

## Interactive Case Study Features

- **Before / After Visual & DOM Comparison Slider:** Interactive split-screen comparator contrasting the legacy WPBakery waterfall against the refactored semantic architecture.
- **Core Web Vitals Telemetry Matrix:** Filterable breakdown of LCP (`5.2s → 0.8s`), INP (`340ms → 42ms`), CLS (`0.28 → 0.01`), TTFB (`1.4s → 180ms`), and Total Blocking Time.
- **Interactive CWV Domain Diagnostic Simulator:** Front-end audit simulator generating actionable WordPress remediation roadmaps.

---

## Tech Stack

| Layer | Technologies |
| :--- | :--- |
| **CMS & Runtime** | WordPress 6.7+, PHP 8.2+ |
| **Performance Engineering** | WordPress Must-Use Plugin (`mu-plugins`), `script_loader_tag`, Resource Hints (`preload`, `fetchpriority`), Heartbeat API |
| **Frontend Architecture** | Lean Semantic HTML5 (<450 DOM nodes), Zero-Framework CSS3, Deferred Vanilla ES6+ JavaScript |
| **Page Builder Support** | Elementor Theme Builder Locations API & `template-elementor.php` canvas |
| **Cloud / Demo Runtime** | WordPress Playground Blueprint (`git:directory` sparse checkout) |

---

## Repository Structure

```text
strata-global/
├── blueprint.json                                     # WordPress Playground automated provisioning blueprint
├── README.md                                          # Project documentation
├── wp-content/
│   ├── mu-plugins/
│   │   └── speed-optimizations.php                    # Must-Use Core Web Vitals & bloat-removal module
│   └── themes/
│       └── strata-global/
│           ├── style.css                              # WordPress theme header & metadata
│           ├── functions.php                          # Theme setup, asset enqueue & CWV module loader
│           ├── header.php                             # Global header
│           ├── footer.php                             # Global footer
│           ├── front-page.php                         # Enterprise B2B CWV turnaround case study template
│           ├── page.php                               # Standard WordPress page template
│           ├── template-elementor.php                 # Elementor Full Width page template
│           ├── index.php                              # Fallback template
│           ├── inc/
│           │   └── speed-optimizations.php            # Bundled CWV optimization module (guarded by STRATA_SPEED_LOADED)
│           └── assets/
│               ├── styles.css                         # High-contrast B2B industrial design system
│               └── app.js                             # Interactive Before/After slider, CWV filter & domain audit simulator
└── zips/
    └── strata-global-theme.zip                        # Ready-to-upload installable WordPress theme package
```

---

## Installation & Deployment

### 1. Instant Browser Demo (WordPress Playground)
Click the live blueprint link to boot WordPress 6.7 + PHP 8.2 + the `strata-global` theme and Core Web Vitals optimization module in your browser:
- [**Launch Live Demo**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ShehabGamal/strata-global/main/blueprint.json)

### 2. Standard WordPress / LocalWP / Production Host
1. *(Optional)* Copy `wp-content/mu-plugins/speed-optimizations.php` into your server's `/wp-content/mu-plugins/` directory.
2. Upload and activate `zips/strata-global-theme.zip` via **Appearance → Themes → Add New → Upload Theme**.
