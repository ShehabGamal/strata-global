<?php
/**
 * Front Page Template for Strata Global Supply Chain
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<!-- =====================================================================
       0. GLOBAL HEADER: Logo | Back to Case Studies | Client Industry Tag | Primary CTA: "Audit Your Site"
       ===================================================================== -->
  <header class="site-header">
    <div class="container navbar">
      <a href="#" class="brand-logo">
        <span class="logo-mark">S</span>
        <span class="logo-text-col">
          <span class="logo-title">STRATA GLOBAL</span>
          <span class="logo-sub">CWV &amp; B2B ARCHITECTURE CASE STUDY</span>
        </span>
      </a>

      <div class="header-meta">
        <a href="#audit-matrix" class="back-link">← Back to Case Studies</a>
        <span class="industry-tag">Enterprise B2B • Global Supply Chain &amp; Freight</span>
      </div>

      <a href="#audit-cta-footer" class="btn-primary-cta">Audit Your Site →</a>
    </div>
  </header>

  <main>
    <!-- ===================================================================
         1. CASE STUDY HERO (Executive Summary + Impact Metric Bar + Before/After Slider)
         =================================================================== -->
    <section class="hero-section">
      <div class="container">
        <div class="hero-header">
          <span class="eyebrow-pill">
            ● STRATA GLOBAL LOGISTICS • ENTERPRISE B2B • REDESIGN &amp; SPEED OPTIMIZATION
          </span>
          <h1 class="hero-title">
            Turning a 5.2s Bottleneck into a Sub-Second Enterprise Conversion Engine
          </h1>
          <p class="hero-subtitle">
            How we replaced an 8-year-old WPBakery legacy install (54 active plugins, 6.8MB payload, 2,450 DOM nodes) with a lean semantic WordPress architecture—slashing load times by 85% and lifting qualified B2B demo conversions by +42%.
          </p>
        </div>

        <!-- Impact Metric Bar -->
        <div class="impact-metric-bar">
          <article class="impact-card">
            <div class="impact-card-top">
              <span class="impact-number">98 / 100</span>
              <span class="cwv-pill good">+250% Score</span>
            </div>
            <p style="font-size:13px;color:var(--text-secondary);">Mobile PageSpeed (100/100 Desktop)</p>
          </article>

          <article class="impact-card">
            <div class="impact-card-top">
              <span class="impact-number">-84.6%</span>
              <span class="cwv-pill good">5.2s → 0.8s</span>
            </div>
            <p style="font-size:13px;color:var(--text-secondary);">Largest Contentful Paint (LCP)</p>
          </article>

          <article class="impact-card">
            <div class="impact-card-top">
              <span class="impact-number">+42%</span>
              <span class="cwv-pill good">ROI Verified</span>
            </div>
            <p style="font-size:13px;color:var(--text-secondary);">Qualified B2B Inbound Demo Leads</p>
          </article>

          <article class="impact-card">
            <div class="impact-card-top">
              <span class="impact-number">-91.3%</span>
              <span class="cwv-pill good">6.8MB → 590KB</span>
            </div>
            <p style="font-size:13px;color:var(--text-secondary);">Total Page Weight &amp; Asset Payload</p>
          </article>
        </div>

        <!-- DELIVERABLE #1: Interactive Before/After Split Slider Component -->
        <div class="split-slider-card">
          <div class="slider-toolbar">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
              <span class="cwv-pill poor">Legacy Architecture (2018)</span>
              <span style="font-family:var(--font-mono);font-size:11px;color:var(--text-secondary);">vs.</span>
              <span class="cwv-pill good">Modern Optimized Redesign (2026)</span>
            </div>

            <div class="slider-presets" role="group" aria-label="Comparison Presets">
              <button type="button" class="preset-btn" data-split="85">Show Legacy (2018)</button>
              <button type="button" class="preset-btn" data-split="50">50 / 50 Split</button>
              <button type="button" class="preset-btn" data-split="15">Show Modern (2026)</button>
            </div>
          </div>

          <div class="comparison-stage" id="comparison-stage" aria-label="Before and After Architecture Comparison">
            <!-- Base Layer: Modern Optimized Redesign (2026) -->
            <div class="layer-after-modern">
              <div style="display:flex;justify-content:space-between;align-items:center;">
                <span class="cwv-pill good">✓ MODERN OPTIMIZED REDESIGN (2026) • 98/100 MOBILE • 0.8s LCP</span>
                <span style="font-family:var(--font-mono);font-size:11px;color:var(--cwv-good);">410 DOM Nodes • 17 HTTP Requests • 590 KB</span>
              </div>

              <div class="ui-mockup-grid">
                <div class="mockup-panel" style="border-color:rgba(16,185,129,0.4);">
                  <span style="font-family:var(--font-mono);font-size:10px;color:var(--cwv-good);">NEW SEMANTIC HERO &amp; BENTO ROUTING ENGINE</span>
                  <h3 style="font-family:var(--font-display);font-size:22px;margin:6px 0;">Autonomous Global Freight &amp; Customs Telemetry</h3>
                  <ul class="mockup-list" style="color:#D1FAE5;">
                    <li>✓ 14KB Inlined Critical CSS + Deferred ES6 Modules (Zero jQuery)</li>
                    <li>✓ AVIF Hero Preloaded with fetchpriority="high" (0.001 CLS)</li>
                    <li>✓ Redis Object Cache + Cloudflare Edge APO (140ms TTFB)</li>
                  </ul>
                </div>

                <div class="mockup-panel" style="border-color:rgba(56,189,248,0.4);">
                  <span style="font-family:var(--font-mono);font-size:10px;color:var(--brand-sky);">2-STEP QUOTE ESTIMATOR (+42% LEADS)</span>
                  <div style="margin-top:8px;padding:10px;background:#0F172A;border-radius:8px;font-family:var(--font-mono);font-size:11px;">
                    Route: CNSHA → NLRTM (40' HC)<br/>
                    Est. Transit: 21 Days Direct<br/>
                    <strong style="color:var(--cwv-good);">Instant Rate Locked • 38ms INP</strong>
                  </div>
                </div>
              </div>

              <div style="display:flex;justify-content:space-between;font-family:var(--font-mono);font-size:11px;color:var(--text-secondary);">
                <span>Stack: Custom Semantic HTML5 + Tailwind + Redis + Cloudflare APO</span>
                <span>Drag divider left to reveal full modern UI →</span>
              </div>
            </div>

            <!-- Top Clipped Layer: Legacy Architecture (2018) -->
            <div class="layer-before-legacy" id="layer-before-legacy">
              <div style="display:flex;justify-content:space-between;align-items:center;">
                <span class="cwv-pill poor">✕ LEGACY ARCHITECTURE (2018) • 28/100 PAGESPEED • 5.2s LCP</span>
                <span style="font-family:var(--font-mono);font-size:11px;color:var(--cwv-fail);">2,450 DOM Nodes • 146 Requests • 6.8 MB</span>
              </div>

              <div class="ui-mockup-grid">
                <div class="mockup-panel" style="border-color:rgba(239,68,68,0.45);">
                  <span style="font-family:var(--font-mono);font-size:10px;color:var(--cwv-fail);">LEGACY WPBAKERY / DIVI SHORTCODE SOUP (32 NESTED DIVS)</span>
                  <h3 style="font-family:var(--font-display);font-size:22px;margin:6px 0;color:#FECACA;">Unoptimized 4.1MB PNG Carousel &amp; Dense Text Wall</h3>
                  <ul class="mockup-list" style="color:#FCA5A5;">
                    <li>✕ 54 Active Plugins Loading 3 Duplicate jQuery Versions</li>
                    <li>✕ Render-Blocking FontAwesome + External Google Fonts DNS Delay</li>
                    <li>✕ Unindexed wp_options Autoload (1,420ms TTFB) &amp; 0.384 CLS Jumps</li>
                  </ul>
                </div>

                <div class="mockup-panel" style="border-color:rgba(239,68,68,0.45);">
                  <span style="font-family:var(--font-mono);font-size:10px;color:var(--cwv-fail);">HIGH-FRICTION 14-FIELD FORM</span>
                  <div style="margin-top:8px;padding:10px;background:#1A0B0E;border-radius:8px;font-family:var(--font-mono);font-size:11px;color:#FCA5A5;">
                    440ms Input Lag (Poor INP)<br/>
                    Synchronous HubSpot + Hotjar Scripts<br/>
                    <strong>68% Mobile Bounce Rate</strong>
                  </div>
                </div>
              </div>

              <div style="display:flex;justify-content:space-between;font-family:var(--font-mono);font-size:11px;color:#FCA5A5;">
                <span>Legacy Stack: Bloated Page Builder + 54 Plugins + Shared Hosting</span>
                <span>← Drag center handle or press Left/Right Arrow keys</span>
              </div>
            </div>

            <!-- Draggable Handle (Mouse, Touch & Keyboard Accessible) -->
            <div
              class="slider-divider-handle"
              id="slider-handle"
              role="slider"
              tabindex="0"
              aria-label="Comparison Slider Divider"
              aria-valuemin="5"
              aria-valuemax="95"
              aria-valuenow="50"
            >
              <div class="handle-knob">↔</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         2. THE INITIAL DIAGNOSTIC AUDIT & ANIMATED CWV METRIC DASHBOARD
         =================================================================== -->
    <section class="section-block alt-bg" id="diagnostic-audit">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow-pill">02 • ANIMATED CORE WEB VITALS TELEMETRY</span>
          <h2 class="section-title">The Initial Diagnostic Audit vs. Refactored Production State</h2>
          <p style="color:var(--text-secondary);">
            Scroll-triggered telemetry counters comparing the legacy 2018 audit against our post-deployment Google Lighthouse verification.
          </p>
        </div>

        <!-- DELIVERABLE #2: 4 Animated Core Web Vitals Metric Cards with SVG Circular Gauges -->
        <div class="cwv-dashboard-grid" id="cwv-dashboard">
          <!-- Card 1: Mobile PageSpeed (28 -> 98) -->
          <article class="cwv-gauge-card">
            <div class="gauge-ring-wrap">
              <svg class="gauge-svg" viewBox="0 0 100 100">
                <circle class="gauge-track" cx="50" cy="50" r="46"></circle>
                <circle class="gauge-progress" data-target-pct="98" cx="50" cy="50" r="46"></circle>
              </svg>
              <span class="gauge-center-value" data-count-to="98" data-suffix="/100">28/100</span>
            </div>
            <strong>Mobile PageSpeed</strong>
            <span style="font-size:12px;color:var(--text-secondary);">Legacy: 28/100 (Red) → Now: 98/100</span>
            <span class="cwv-pill good">PASSED • +250% LIFT</span>
          </article>

          <!-- Card 2: Largest Contentful Paint (5.2s -> 0.8s) -->
          <article class="cwv-gauge-card">
            <div class="gauge-ring-wrap">
              <svg class="gauge-svg" viewBox="0 0 100 100">
                <circle class="gauge-track" cx="50" cy="50" r="46"></circle>
                <circle class="gauge-progress" data-target-pct="92" cx="50" cy="50" r="46"></circle>
              </svg>
              <span class="gauge-center-value" data-count-decimal="0.8" data-suffix="s">5.2s</span>
            </div>
            <strong>Largest Contentful Paint</strong>
            <span style="font-size:12px;color:var(--text-secondary);">Legacy: 5.2s (Poor) → Now: 0.8s</span>
            <span class="cwv-pill good">GOOD • -84.6% FASTER</span>
          </article>

          <!-- Card 3: Total Page Weight (6.8MB -> 590KB) -->
          <article class="cwv-gauge-card">
            <div class="gauge-ring-wrap">
              <svg class="gauge-svg" viewBox="0 0 100 100">
                <circle class="gauge-track" cx="50" cy="50" r="46"></circle>
                <circle class="gauge-progress" data-target-pct="91" cx="50" cy="50" r="46"></circle>
              </svg>
              <span class="gauge-center-value" data-count-to="590" data-suffix="KB">6.8MB</span>
            </div>
            <strong>Total Page Weight</strong>
            <span style="font-size:12px;color:var(--text-secondary);">Legacy: 6.8 MB → Now: 590 KB</span>
            <span class="cwv-pill good">LEAN • -91.3% PAYLOAD</span>
          </article>

          <!-- Card 4: Total HTTP Requests (146 -> 17) -->
          <article class="cwv-gauge-card">
            <div class="gauge-ring-wrap">
              <svg class="gauge-svg" viewBox="0 0 100 100">
                <circle class="gauge-track" cx="50" cy="50" r="46"></circle>
                <circle class="gauge-progress" data-target-pct="88" cx="50" cy="50" r="46"></circle>
              </svg>
              <span class="gauge-center-value" data-count-to="17" data-suffix=" req">146</span>
            </div>
            <strong>Total HTTP Requests</strong>
            <span style="font-size:12px;color:var(--text-secondary);">Legacy: 146 reqs → Now: 17 reqs</span>
            <span class="cwv-pill good">OPTIMIZED • -88.3%</span>
          </article>
        </div>

        <!-- 4 Root-Cause Pathology Cards -->
        <div class="pathology-grid">
          <article class="pathology-card">
            <span class="cwv-pill poor" style="align-self:flex-start;">PATHOLOGY 01 • DOM BLOAT</span>
            <h3>2,450 → 410 DOM Nodes</h3>
            <p style="font-size:13px;color:var(--text-secondary);">
              Replaced 32-layer nested visual builder `<div>` wrappers with clean semantic HTML5 sections and native CSS Grid.
            </p>
          </article>

          <article class="pathology-card">
            <span class="cwv-pill poor" style="align-self:flex-start;">PATHOLOGY 02 • ASSET CONTENTION</span>
            <h3>54 → 18 Active Plugins</h3>
            <p style="font-size:13px;color:var(--text-secondary);">
              Decommissioned 36 redundant plugins, eliminated jQuery, and delayed GTM/HubSpot tracking until first user interaction.
            </p>
          </article>

          <article class="pathology-card">
            <span class="cwv-pill poor" style="align-self:flex-start;">PATHOLOGY 03 • MEDIA PAYLOAD</span>
            <h3>AVIF + Explicit Dimensions</h3>
            <p style="font-size:13px;color:var(--text-secondary);">
              Converted uncompressed PNGs to AVIF/WebP with `fetchpriority="high"` on LCP imagery and zero layout shifts (`0.001` CLS).
            </p>
          </article>

          <article class="pathology-card">
            <span class="cwv-pill poor" style="align-self:flex-start;">PATHOLOGY 04 • SQL &amp; TTFB</span>
            <h3>1,420ms → 140ms Edge TTFB</h3>
            <p style="font-size:13px;color:var(--text-secondary);">
              Indexed autoloaded `wp_options`, purged expired transients, and deployed Redis Object Cache + Cloudflare Edge APO.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         3. COMPREHENSIVE PERFORMANCE METRICS MATRIX (Deliverable #3)
         =================================================================== -->
    <section class="section-block" id="audit-matrix">
      <div class="container">
        <div class="matrix-toolbar">
          <div>
            <span class="eyebrow-pill">03 • VERIFIED BENCHMARK TABLE</span>
            <h2 class="section-title">Comprehensive Performance Metrics Matrix</h2>
          </div>

          <div class="tab-btn-group" id="matrix-tabs" role="tablist" aria-label="Filter Performance Metrics">
            <button type="button" class="matrix-tab-btn active" data-filter="all">All Metrics (9)</button>
            <button type="button" class="matrix-tab-btn" data-filter="overview">Overview (CWV &amp; ROI)</button>
            <button type="button" class="matrix-tab-btn" data-filter="technical">Technical Deep Dive</button>
          </div>
        </div>

        <div class="audit-table-wrap">
          <table class="audit-table">
            <thead>
              <tr>
                <th>Metric</th>
                <th>Legacy Site (Before)</th>
                <th>Refactored Site (After)</th>
                <th>Performance Delta</th>
                <th>Business &amp; Engineering Impact</th>
              </tr>
            </thead>
            <tbody id="audit-table-body">
              <tr data-cat="overview">
                <td><strong>Mobile Google PageSpeed</strong></td>
                <td class="before-col">28 / 100 (Failing)</td>
                <td class="after-col">98 / 100 (Passed)</td>
                <td><span class="cwv-pill good">+250% Score</span></td>
                <td>Unlocks top-tier mobile SEO indexing</td>
              </tr>
              <tr data-cat="overview">
                <td><strong>Desktop Google PageSpeed</strong></td>
                <td class="before-col">46 / 100 (Failing)</td>
                <td class="after-col">100 / 100 (Passed)</td>
                <td><span class="cwv-pill good">+117% Score</span></td>
                <td>Near-instant desktop workstation load</td>
              </tr>
              <tr data-cat="overview">
                <td><strong>Largest Contentful Paint (LCP)</strong></td>
                <td class="before-col">5.2 seconds</td>
                <td class="after-col">0.8 seconds</td>
                <td><span class="cwv-pill good">-84.6% Reduction</span></td>
                <td>Hero image and H1 appear almost instantly</td>
              </tr>
              <tr data-cat="overview">
                <td><strong>Interaction to Next Paint (INP)</strong></td>
                <td class="before-col">440 ms (Poor)</td>
                <td class="after-col">38 ms (Good)</td>
                <td><span class="cwv-pill good">-91.3% Reduction</span></td>
                <td>Buttons and menus respond with zero lag</td>
              </tr>
              <tr data-cat="overview">
                <td><strong>Cumulative Layout Shift (CLS)</strong></td>
                <td class="before-col">0.384 (Erratic)</td>
                <td class="after-col">0.001 (Rock solid)</td>
                <td><span class="cwv-pill good">-99.7% Reduction</span></td>
                <td>Eliminates visual jumps and misclicks</td>
              </tr>
              <tr data-cat="technical">
                <td><strong>Time to First Byte (TTFB)</strong></td>
                <td class="before-col">1,420 ms</td>
                <td class="after-col">140 ms</td>
                <td><span class="cwv-pill good">-90.1% Reduction</span></td>
                <td>Edge cache hits directly at Cloudflare/Varnish</td>
              </tr>
              <tr data-cat="technical">
                <td><strong>Total Page Weight</strong></td>
                <td class="before-col">6.8 MB</td>
                <td class="after-col">590 KB</td>
                <td><span class="cwv-pill good">-91.3% Reduction</span></td>
                <td>Dramatic bandwidth and mobile data savings</td>
              </tr>
              <tr data-cat="technical">
                <td><strong>Total HTTP Requests</strong></td>
                <td class="before-col">146 requests</td>
                <td class="after-col">17 requests</td>
                <td><span class="cwv-pill good">-88.3% Reduction</span></td>
                <td>Eliminates browser connection queuing</td>
              </tr>
              <tr data-cat="overview">
                <td><strong>B2B Demo Conversion Rate</strong></td>
                <td class="before-col">1.42% Baseline</td>
                <td class="after-col">2.02% Verified</td>
                <td><span class="cwv-pill good">+42.2% Conversion Lift</span></td>
                <td>Frictionless 2-step freight quote estimator</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         4. THE UI/UX MODERNIZATION BREAKDOWN + LIVE 2-STEP QUOTE ESTIMATOR
         =================================================================== -->
    <section class="section-block alt-bg" id="ux-modernization">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow-pill">04 • FIGMA UI/UX EVOLUTION</span>
          <h2 class="section-title">How Modern UX Architecture Drove a +42% Lift in B2B Demos</h2>
        </div>

        <div class="ux-bento-grid">
          <article class="ux-card">
            <span class="cwv-pill good" style="align-self:flex-start;">NAVIGATION REFACTOR</span>
            <h3>Cluttered Nav → Streamlined Mega-Menu</h3>
            <p style="font-size:13.5px;color:var(--text-secondary);">
              Replaced 14 nested dropdown menus with 4 clear supply-chain pillars and an instant port/corridor search bar.
            </p>
          </article>

          <article class="ux-card">
            <span class="cwv-pill good" style="align-self:flex-start;">CONTENT ARCHITECTURE</span>
            <h3>Dense Text Walls → Scannable Bento Grid</h3>
            <p style="font-size:13.5px;color:var(--text-secondary);">
              Transformed static PDF-style text blocks into interactive Bento cards with live TEU container &amp; transit-time calculators.
            </p>
          </article>

          <article class="ux-card">
            <span class="cwv-pill good" style="align-self:flex-start;">LEAD CAPTURE</span>
            <h3>Low-Contrast Form → 2-Step Estimator</h3>
            <p style="font-size:13.5px;color:var(--text-secondary);">
              Split a daunting 14-field enterprise RFP form into an interactive 2-step route estimator that pre-qualifies freight volume.
            </p>
          </article>
        </div>

        <!-- Interactive 2-Step Freight Quote Estimator Preview -->
        <div class="estimator-showcase-box">
          <div>
            <span class="cwv-pill good">LIVE REDESIGNED COMPONENT PREVIEW</span>
            <h3 style="font-family:var(--font-display);font-size:22px;margin:8px 0;">
              Interactive 2-Step Freight Route &amp; Savings Estimator
            </h3>
            <p style="font-size:13.5px;color:var(--text-secondary);margin-bottom:16px;">
              Adjust the trade corridor or monthly TEU container volume below to test the zero-jQuery calculator we built for Strata Global:
            </p>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
              <div>
                <label style="font-size:11px;color:var(--text-secondary);display:block;margin-bottom:4px;">Trade Corridor</label>
                <select id="corridor-select" class="form-control-dark">
                  <option value="1850" data-days="21">Shanghai (CNSHA) → Rotterdam (NLRTM)</option>
                  <option value="2240" data-days="14">Shenzhen (CNSZX) → Los Angeles (USLAX)</option>
                  <option value="1420" data-days="11">Hamburg (DEHAM) → New York (USNYC)</option>
                </select>
              </div>
              <div>
                <label style="font-size:11px;color:var(--text-secondary);display:block;margin-bottom:4px;">
                  Monthly Volume: <strong id="teu-label" style="color:var(--brand-sky);">24 TEU</strong>
                </label>
                <input type="range" id="teu-slider" min="4" max="120" step="4" value="24" style="width:100%;accent-color:var(--cwv-good);margin-top:8px;" />
              </div>
            </div>
          </div>

          <div style="background:var(--bg-surface);padding:24px;border-radius:14px;border:1px solid rgba(16,185,129,0.35);text-align:center;">
            <span style="font-family:var(--font-mono);font-size:11px;color:var(--cwv-good);">ESTIMATED ANNUAL SUPPLY CHAIN SAVINGS</span>
            <div style="font-family:var(--font-display);font-size:34px;font-weight:800;margin:6px 0;" id="savings-output">$44,400 / yr</div>
            <span style="font-family:var(--font-mono);font-size:12px;color:var(--text-secondary);display:block;margin-bottom:14px;" id="transit-output">
              Direct Express Vessel • 21 Days Transit
            </span>
            <button type="button" class="btn-primary-cta" id="lock-rate-btn" style="width:100%;">
              Lock Corridor Rate &amp; Book Demo →
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         5. DEEP-DIVE TECHNICAL ENGINEERING ROADMAP & PHP CODE VIEWER
         =================================================================== -->
    <section class="section-block" id="engineering-roadmap">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow-pill">05 • 4-PILLAR REMEDIATION ROADMAP</span>
          <h2 class="section-title">Deep-Dive Technical Engineering Roadmap</h2>
        </div>

        <div class="roadmap-grid">
          <article class="roadmap-card">
            <span class="cwv-pill good" style="align-self:flex-start;">STEP 01 • DATABASE</span>
            <h3>SQL &amp; Autoload Cleanup</h3>
            <p style="font-size:13px;color:var(--text-secondary);">
              Purged expired transients, indexed `wp_options` autoload keys, and enabled Redis persistent object caching.
            </p>
          </article>

          <article class="roadmap-card">
            <span class="cwv-pill good" style="align-self:flex-start;">STEP 02 • ASSET PIPELINE</span>
            <h3>Plugin Purge &amp; Defer</h3>
            <p style="font-size:13px;color:var(--text-secondary);">
              Removed 36 redundant plugins, stripped `wp-emoji` &amp; `wp-embed`, and deferred non-critical JS via `script_loader_tag`.
            </p>
          </article>

          <article class="roadmap-card">
            <span class="cwv-pill good" style="align-self:flex-start;">STEP 03 • FRONT-END</span>
            <h3>Semantic HTML5 Rebuild</h3>
            <p style="font-size:13px;color:var(--text-secondary);">
              Inlined `&lt;14KB` critical CSS, self-hosted WOFF2 variable fonts with `font-display: swap`, and cut DOM size by 83%.
            </p>
          </article>

          <article class="roadmap-card">
            <span class="cwv-pill good" style="align-self:flex-start;">STEP 04 • EDGE CACHE</span>
            <h3>Cloudflare APO &amp; AVIF</h3>
            <p style="font-size:13px;color:var(--text-secondary);">
              Served static HTML from Cloudflare Edge PoPs (`140ms` TTFB) with `fetchpriority="high"` AVIF hero preloads.
            </p>
          </article>
        </div>

        <div class="code-preview-block">
          <div style="display:flex;justify-content:space-between;color:var(--brand-sky);margin-bottom:10px;">
            <span>// Deliverable #4: speed-optimizations.php (Production WordPress CWV Hook Layer)</span>
            <span>Included in Project Folder</span>
          </div>
<pre>add_action( 'init', 'strata_disable_wp_head_bloat' ); // Strips emojis, wp-embed, XML-RPC &amp; unused block CSS
add_filter( 'script_loader_tag', 'strata_defer_non_critical_scripts', 10, 3 ); // Adds defer/async attributes
add_action( 'wp_head', 'strata_preload_lcp_and_fonts', 1 ); // Injects fetchpriority="high" AVIF &amp; WOFF2 preloads
add_action( 'init', 'strata_optimize_heartbeat_and_revisions', 1 ); // Throttles Heartbeat API &amp; caps revisions</pre>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         6. VERIFIED CLIENT ROI & 7. INTERACTIVE AUDIT CTA FOOTER
         =================================================================== -->
    <section class="section-block alt-bg" id="audit-cta-footer">
      <div class="container">
        <div class="roi-quote-card">
          <span class="cwv-pill good">★★★★★ VERIFIED CLIENT EXECUTIVE OUTCOME</span>
          <blockquote style="font-family:var(--font-display);font-size:21px;font-weight:700;margin:14px 0;line-height:1.45;">
            “Our legacy WordPress site was costing us enterprise freight contracts because mobile pages took 5.2 seconds to load. The refactored architecture loads in 0.8 seconds, hit 98/100 on Google PageSpeed immediately, cut our Google Ads CPA by 38%, and lifted qualified B2B demo requests by 42%.”
          </blockquote>
          <cite style="font-family:var(--font-mono);font-size:12px;color:var(--brand-sky);font-style:normal;">
            — Marcus Vance, VP of Growth &amp; Digital Infrastructure, Strata Global Logistics
          </cite>
        </div>

        <div class="audit-cta-banner">
          <span class="eyebrow-pill">FREE TECHNICAL CORE WEB VITALS DIAGNOSTIC</span>
          <h2 class="section-title">Ready to bring your WordPress site into the 99th percentile?</h2>
          <p style="color:var(--text-secondary);max-width:620px;margin:0 auto;">
            Enter your domain below to simulate a Core Web Vitals &amp; DOM bloat audit and receive a custom remediation roadmap.
          </p>
          <form class="audit-input-row" id="audit-domain-form">
            <input type="url" class="form-control-dark" id="audit-domain-input" placeholder="https://your-enterprise-site.com" required />
            <button type="submit" class="btn-primary-cta" style="white-space:nowrap;">Run Instant Audit →</button>
          </form>
          <p id="audit-feedback" style="margin-top:12px;font-family:var(--font-mono);font-size:12px;color:var(--cwv-good);display:none;"></p>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>© 2026 Strata Global Supply Chain Case Study • WordPress Core Web Vitals Turnaround &amp; Enterprise B2B Redesign</p>
    </div>
  </footer>
<?php
get_footer();
