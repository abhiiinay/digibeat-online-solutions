<?php
/**
 * Template Name: Services - E-commerce
 * Slug: e-commerce
 * URL: /services/e-commerce/
 *
 * Ecommerce website development in Kerala on WooCommerce and Shopify
 */
$pageTitle   = "Ecommerce website development in Kerala on WooCommerce and Shopify — Digibeat";
$pageDesc    = "We set up online stores for Kerala brands that want to sell directly to customers across India and the Gulf. Digibeat builds these stores from Kozhikode on WooCommerce or Shopify.";
$active_page = 'services';

include get_template_directory() . '/header.php';
?>

<style>
  :root {
    --ecom-bg: #FFFFFF;
    --ecom-bg-soft: #F8FAFC;
    --ecom-bg-alt: #F1F5F9;
    --ecom-ink: #0B1324;
    --ecom-body: #475569;
    --ecom-muted: #64748B;
    --ecom-primary: #3B5BF5;
    --ecom-primary-hover: #2643D0;
    --ecom-primary-soft: #EEF2FF;
    --ecom-primary-border: rgba(59, 91, 245, 0.18);
    --ecom-shopify: #008060;
    --ecom-shopify-soft: #EBF8F5;
    --ecom-woo: #7F54B3;
    --ecom-woo-soft: #F5EFFE;
    --ecom-line: #E2E8F0;
    --ecom-card: #FFFFFF;
    --ecom-shadow: 0 4px 20px rgba(11, 19, 36, 0.05);
    --ecom-shadow-lg: 0 18px 40px -12px rgba(11, 19, 36, 0.09);
    --ecom-radius: 20px;
  }

  .ecom-page {
    background-color: var(--ecom-bg);
    color: var(--ecom-ink);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
    overflow-x: clip;
    line-height: 1.6;
  }
  .ecom-page * {
    box-sizing: border-box;
  }

  .ecom-wrap {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* Content sections with max-width up to 1440px */
  .ecom-hero .ecom-wrap,
  .ecom-compare-sec .ecom-wrap,
  .ecom-included-sec .ecom-wrap,
  .ecom-stonelac-sec .ecom-wrap,
  .ecom-growth-sec .ecom-wrap,
  .ecom-faq-sec .ecom-wrap {
    max-width: 1440px;
  }

  /* Breadcrumbs */
  .ecom-crumb {
    font-size: 13.5px;
    color: var(--ecom-muted);
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .ecom-crumb a {
    color: var(--ecom-primary);
    text-decoration: none;
    font-weight: 500;
  }
  .ecom-crumb a:hover {
    text-decoration: underline;
  }
  .ecom-crumb span.sep {
    color: #CBD5E1;
  }

  /* Typography */
  .ecom-page h1, .ecom-page h2, .ecom-page h3, .ecom-page h4 {
    color: var(--ecom-ink);
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.25;
  }
  .ecom-page p {
    color: var(--ecom-body);
    font-size: 16px;
    line-height: 1.7;
    margin: 0 0 16px 0;
  }

  /* Eyebrow Badge */
  .ecom-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--ecom-primary-soft);
    color: var(--ecom-primary);
    border: 1px solid var(--ecom-primary-border);
    padding: 6px 16px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 22px;
  }
  .ecom-eyebrow .pulse-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10B981;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2);
  }

  /* Section Headers */
  .ecom-sec-head {
    max-width: 840px;
    margin-bottom: 48px;
  }
  .ecom-sec-head h2 {
    font-size: clamp(28px, 3.4vw, 42px);
    margin-bottom: 14px;
    color: var(--ecom-ink);
  }
  .ecom-sec-head p {
    font-size: 17px;
    color: var(--ecom-body);
    line-height: 1.7;
    margin: 0;
  }

  /* Buttons */
  .ecom-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--ecom-primary);
    color: #FFFFFF !important;
    font-weight: 600;
    font-size: 15.5px;
    padding: 14px 28px;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 8px 20px -4px rgba(59, 91, 245, 0.35);
  }
  .ecom-btn-primary:hover {
    background: var(--ecom-primary-hover);
    transform: translateY(-1px);
    box-shadow: 0 12px 24px -4px rgba(59, 91, 245, 0.45);
    color: #FFFFFF !important;
  }
  .ecom-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #FFFFFF;
    color: var(--ecom-ink) !important;
    font-weight: 600;
    font-size: 15px;
    padding: 14px 24px;
    border-radius: 12px;
    border: 1px solid var(--ecom-line);
    text-decoration: none;
    transition: all 0.2s ease;
  }
  .ecom-btn-secondary:hover {
    background: var(--ecom-bg-soft);
    border-color: #CBD5E1;
    color: var(--ecom-primary) !important;
  }

  /* =========================================================
     1. HERO SECTION (MODERN ECOMMERCE SHOWCASE)
     ========================================================= */
  .ecom-hero {
    padding: 68px 0 84px 0;
    background:
      radial-gradient(circle at 85% 15%, rgba(59, 91, 245, 0.08) 0%, transparent 45%),
      radial-gradient(circle at 10% 85%, rgba(0, 128, 96, 0.05) 0%, transparent 50%),
      linear-gradient(180deg, #FFFFFF 0%, #F8FAFC 100%);
    border-bottom: 1px solid var(--ecom-line);
    position: relative;
    overflow: hidden;
  }
  .ecom-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(15, 23, 42, 0.05) 1px, transparent 1px);
    background-size: 24px 24px;
    pointer-events: none;
    mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.7) 0%, transparent 85%);
    -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.7) 0%, transparent 85%);
  }
  .ecom-hero-grid {
    display: grid;
    grid-template-columns: 1.12fr 0.88fr;
    gap: 52px;
    align-items: center;
    position: relative;
    z-index: 1;
  }
  .ecom-hero-content h1 {
    font-size: clamp(32px, 3.8vw, 48px);
    line-height: 1.16;
    letter-spacing: -0.025em;
    margin: 0 0 20px 0;
    color: var(--ecom-ink);
    font-weight: 800;
  }
  .ecom-hero-content h1 .ecom-gradient-text {
    background: linear-gradient(135deg, #1E293B 0%, #2563EB 50%, #7C3AED 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .ecom-hero-lead {
    font-size: clamp(16px, 1.6vw, 17.5px);
    color: #475569;
    line-height: 1.75;
    margin-bottom: 32px;
    max-width: 640px;
  }
  .ecom-hero-actions {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 34px;
  }
  .ecom-hero-badges {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    padding-top: 22px;
    border-top: 1px solid var(--ecom-line);
  }
  .ecom-hero-badges-label {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--ecom-muted);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-right: 4px;
  }
  .ecom-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 14px;
    border-radius: 999px;
    background: #FFFFFF;
    border: 1px solid var(--ecom-line);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--ecom-ink);
    box-shadow: 0 2px 6px rgba(11, 19, 36, 0.04);
  }
  .ecom-pill.shopify {
    color: #008060;
    border-color: rgba(0, 128, 96, 0.25);
    background: #F0FDF4;
  }
  .ecom-pill.woo {
    color: #7F54B3;
    border-color: rgba(127, 84, 179, 0.25);
    background: #FAF5FF;
  }
  .ecom-pill.razorpay {
    color: #0C2340;
    border-color: rgba(12, 35, 64, 0.2);
    background: #F8FAFC;
  }
  .ecom-pill.whatsapp {
    color: #059669;
    border-color: rgba(16, 185, 129, 0.25);
    background: #ECFDF5;
  }

  /* Hero Media Card */
  .ecom-hero-media {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .ecom-hero-card {
    position: relative;
    width: 100%;
    max-width: 580px;
    background: transparent;
    border: none;
    border-radius: 20px;
    padding: 0;
    overflow: hidden;
    box-shadow: 0 24px 60px -15px rgba(15, 23, 42, 0.14);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .ecom-hero-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 32px 70px -15px rgba(15, 23, 42, 0.2);
  }

  .ecom-hero-card img {
    width: 100%;
    height: auto;
    border-radius: inherit;
    display: block;
    object-fit: cover;
  }
  /* =========================================================
     2. WOOCOMMERCE OR SHOPIFY SECTION
     ========================================================= */
  .ecom-compare-sec {
    padding: 90px 0;
    background: #FFFFFF;
  }
  .ecom-compare-intro {
    max-width: 920px;
    margin-bottom: 36px;
  }
  .ecom-compare-intro p {
    font-size: 16.5px;
    line-height: 1.75;
    color: var(--ecom-body);
    margin-bottom: 18px;
  }

  /* Mobile scroll hint */
  .ecom-table-hint {
    display: none;
  }

  /* Modern Responsive Comparison Table with Fixed Left Column (like packages.php) */
  .ecom-table-card {
    background: #FFFFFF;
    border: 1px solid var(--ecom-line);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(11, 19, 36, 0.04);
    margin-bottom: 32px;
  }
  .ecom-table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    position: relative;
  }
  .ecom-table {
    width: 100%;
    min-width: 680px;
    border-collapse: separate;
    border-spacing: 0;
    text-align: left;
  }
  .ecom-table th,
  .ecom-table td {
    padding: 20px 24px;
    vertical-align: top;
    border-bottom: 1px solid var(--ecom-line);
  }
  .ecom-table thead th {
    background: var(--ecom-bg-soft);
    font-size: 15px;
    font-weight: 700;
    color: var(--ecom-ink);
    border-bottom: 2px solid var(--ecom-line);
  }

  /* Feature / Detail column stays fixed on the left while table scrolls horizontally */
  .ecom-table thead th.col-feature,
  .ecom-table tbody td.cell-label {
    position: sticky;
    left: 0;
    z-index: 2;
    background: #FFFFFF;
    border-right: 1px solid var(--ecom-line);
    box-shadow: 6px 0 12px -8px rgba(11, 19, 36, 0.22);
  }
  .ecom-table thead th.col-feature {
    z-index: 3;
    background: var(--ecom-bg-soft);
    width: 25%;
    color: var(--ecom-muted);
    text-transform: uppercase;
    font-size: 12.5px;
    letter-spacing: 0.05em;
  }
  .ecom-table thead th.col-shopify {
    width: 37.5%;
    background: #F4FAF8;
  }
  .ecom-table thead th.col-woo {
    width: 37.5%;
    background: #FBF8FF;
  }
  .ecom-th-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 18px;
    font-weight: 700;
  }
  .ecom-th-badge.shopify {
    color: var(--ecom-shopify);
  }
  .ecom-th-badge.woo {
    color: var(--ecom-woo);
  }
  .ecom-table tbody tr:last-child td {
    border-bottom: none;
  }
  .ecom-table tbody tr:hover td {
    background: #FAFCFE;
  }
  .ecom-table tbody tr:hover td.cell-label {
    background: #F1F5F9;
  }
  .ecom-table td.cell-label {
    font-weight: 600;
    color: var(--ecom-ink);
    font-size: 15px;
    background: #F8FAFC;
  }
  .ecom-table td.cell-shopify {
    color: var(--ecom-body);
    font-size: 15px;
    line-height: 1.6;
    border-right: 1px solid var(--ecom-line);
  }
  .ecom-table td.cell-woo {
    color: var(--ecom-body);
    font-size: 15px;
    line-height: 1.6;
  }

  .ecom-compare-note {
    font-size: 15.5px;
    font-weight: 500;
    color: var(--ecom-ink);
    background: var(--ecom-primary-soft);
    border: 1px solid var(--ecom-primary-border);
    padding: 16px 26px;
    border-radius: 14px;
    margin: 32px auto 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: left;
    gap: 16px;
    max-width: 900px;
    width: 100%;
    line-height: 1.55;
    box-sizing: border-box;
  }
  .ecom-compare-note svg {
    flex-shrink: 0;
    width: 38px;
    height: 38px;
    min-width: 38px;
    min-height: 38px;
    color: var(--ecom-primary);
  }
  .ecom-compare-note span {
    text-align: left;
    line-height: 1.55;
  }

  /* =========================================================
     3. WHAT'S INCLUDED SECTION (SPLIT STICKY + TOGGLE ACCORDION)
     ========================================================= */
  .ecom-included-sec {
    padding: 90px 0;
    background: var(--ecom-bg-soft);
    border-top: 1px solid var(--ecom-line);
    border-bottom: 1px solid var(--ecom-line);
  }
  .ecom-split-grid {
    display: grid;
    grid-template-columns: 0.95fr 1.05fr;
    gap: 52px;
    align-items: start;
  }
  .ecom-split-media {
    position: sticky;
    top: 100px;
  }
  .ecom-split-img-card {
  background: transparent;
  border: none;
  border-radius: 20px;
  padding: 0;
  overflow: hidden;
  box-shadow: 0 16px 36px rgba(11, 19, 36, 0.08);
}

.ecom-split-img-card img {
  width: 100%;
  height: auto;
  border-radius: inherit;
  display: block;
  object-fit: cover;
}

  /* Plain Line Accordion / Toggle Format (No card wrapper) */
  .ecom-line-accordion {
    width: 100%;
    margin: 0;
    border-bottom: 1px solid var(--ecom-line);
    background: transparent;
    border-radius: 0;
    padding: 0;
    box-shadow: none;
  }
  .ecom-line-item {
    border-top: 1px solid var(--ecom-line);
    transition: background-color 0.2s ease;
  }
  .ecom-line-btn {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 22px 0;
    background: transparent;
    border: none;
    cursor: pointer;
    text-align: left;
    font-family: inherit;
    user-select: none;
    transition: color 0.2s ease;
  }
  .ecom-line-title {
    font-size: clamp(17px, 2.2vw, 20px);
    font-weight: 600;
    color: var(--ecom-ink);
    letter-spacing: -0.015em;
    line-height: 1.35;
    transition: color 0.2s ease;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .ecom-line-num {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--ecom-primary);
    background: var(--ecom-primary-soft);
    padding: 3px 9px;
    border-radius: 6px;
    letter-spacing: 0;
  }
  .ecom-line-icon {
    width: 24px;
    height: 24px;
    min-width: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--ecom-ink);
    transition: color 0.2s ease;
    flex-shrink: 0;
  }
  .ecom-line-icon svg {
    width: 20px;
    height: 20px;
    stroke: currentColor;
    stroke-width: 1.8;
  }
  .ecom-line-icon svg line.v-line {
    transform-origin: center;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
  }
  .ecom-line-item.is-open .ecom-line-icon svg line.v-line {
    transform: scaleY(0);
    opacity: 0;
  }

  .ecom-line-btn:hover .ecom-line-title,
  .ecom-line-item.is-open .ecom-line-title {
    color: var(--ecom-primary);
  }
  .ecom-line-btn:hover .ecom-line-icon,
  .ecom-line-item.is-open .ecom-line-icon {
    color: var(--ecom-primary);
  }

  .ecom-line-body {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--ecom-body);
    transition: max-height 0.38s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease;
    will-change: max-height, opacity;
  }
  .ecom-line-item.is-open .ecom-line-body {
    opacity: 1;
  }
  .ecom-line-inner {
    padding: 0 0 28px 0;
  }
  .ecom-line-list {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .ecom-line-list li {
    position: relative;
    padding-left: 26px;
    margin-bottom: 14px;
    font-size: 15px;
    line-height: 1.65;
    color: var(--ecom-body);
  }
  .ecom-line-list li:last-child {
    margin-bottom: 0;
  }
  .ecom-line-list li::before {
    content: "✓";
    position: absolute;
    left: 0;
    top: 0;
    font-weight: 700;
    color: var(--ecom-primary);
    font-size: 14px;
  }

  /* =========================================================
     4. STONELAC SHOWCASE & TESTIMONIAL IN ONE BIG CARD
     ========================================================= */
  .ecom-stonelac-sec {
    padding: 90px 0;
    background: #FFFFFF;
  }
  .ecom-stonelac-card {
    background: #FFFFFF;
    border: 1px solid var(--ecom-line);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 16px 44px -12px rgba(11, 19, 36, 0.08);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }
  .ecom-stonelac-grid {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 48px;
    padding: 48px 48px 40px;
    align-items: center;
  }
  .ecom-stonelac-media {
    position: relative;
  }
  .ecom-browser-frame {
    background: #1A1211;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.12);
    box-shadow: 0 18px 40px -10px rgba(22, 13, 12, 0.35);
    width: 100%;
    max-width: 100%;
  }
  .ecom-browser-topbar {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    background: #241A19;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  }
  .ecom-browser-dots {
    display: flex;
    gap: 6px;
    flex-shrink: 0;
  }
  .ecom-browser-dots span {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
  }
  .ecom-browser-dots span:nth-child(1) { background: #EF4444; }
  .ecom-browser-dots span:nth-child(2) { background: #F59E0B; }
  .ecom-browser-dots span:nth-child(3) { background: #10B981; }
  .ecom-browser-url {
    background: rgba(0, 0, 0, 0.3);
    color: #E2E8F0;
    font-size: 12px;
    padding: 3px 14px;
    border-radius: 6px;
    font-family: monospace;
    letter-spacing: 0.02em;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: calc(100% - 60px);
  }
  .ecom-browser-frame img,
  .ecom-browser-frame video {
    width: 100%;
    max-width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
  }

  .ecom-stonelac-content {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
  }
  .ecom-stonelac-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--ecom-primary);
    background: var(--ecom-primary-soft);
    border: 1px solid var(--ecom-primary-border);
    padding: 4px 12px;
    border-radius: 999px;
    margin-bottom: 14px;
  }
  .ecom-stonelac-content h3 {
    font-size: clamp(24px, 2.8vw, 34px);
    margin: 0 0 16px 0;
    color: var(--ecom-ink);
    line-height: 1.25;
  }
  .ecom-stonelac-lead {
    font-size: 15.5px;
    color: var(--ecom-body);
    line-height: 1.7;
    margin: 0 0 24px 0;
  }
  .ecom-built-box {
    width: 100%;
    background: var(--ecom-bg-soft);
    border: 1px solid var(--ecom-line);
    border-radius: 14px;
    padding: 20px 22px;
    margin-bottom: 28px;
  }
  .ecom-built-box h4 {
    font-size: 14.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--ecom-ink);
    margin: 0 0 12px 0;
  }
  .ecom-built-list {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .ecom-built-list li {
    position: relative;
    padding-left: 22px;
    margin-bottom: 10px;
    font-size: 14px;
    color: var(--ecom-body);
    line-height: 1.6;
  }
  .ecom-built-list li:last-child {
    margin-bottom: 0;
  }
  .ecom-built-list li::before {
    content: "✓";
    position: absolute;
    left: 0;
    top: 0;
    font-weight: 700;
    color: var(--ecom-primary);
    font-size: 13.5px;
  }
  .ecom-stonelac-actions {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
  }

  /* Testimonial Panel inside the same card */
  .ecom-stonelac-review {
    background: #F8FAFC;
    border-top: 1px solid var(--ecom-line);
    padding: 40px 48px;
  }
  .ecom-review-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
    gap: 12px;
  }
  .ecom-review-title {
    font-size: clamp(19px, 2.2vw, 22px);
    font-weight: 700;
    color: var(--ecom-ink);
    margin: 0;
    line-height: 1.3;
    letter-spacing: -0.01em;
  }
  .ecom-quote-mark svg {
    display: block;
  }
  .ecom-review-quote {
    font-size: clamp(16px, 1.8vw, 18px);
    line-height: 1.7;
    color: var(--ecom-ink);
    font-style: italic;
    margin: 0 0 24px 0;
    position: relative;
  }
  .ecom-review-author {
    display: flex;
    align-items: center;
    gap: 18px;
  }
  .ecom-author-avatar {
    width: 84px;
    height: 84px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
    border: 3px solid #FFFFFF;
    box-shadow: 0 6px 16px rgba(11, 19, 36, 0.12);
  }
  .ecom-author-meta strong {
    display: block;
    font-size: 16.5px;
    font-weight: 700;
    color: var(--ecom-ink);
    line-height: 1.35;
    margin-bottom: 2px;
  }
  .ecom-author-meta span {
    font-size: 14px;
    color: var(--ecom-muted);
  }

  /* =========================================================
     5. GROWING SALES AFTER LAUNCH
     ========================================================= */
  .ecom-growth-sec {
    padding: 80px 0;
    background: var(--ecom-bg-soft);
    border-top: 1px solid var(--ecom-line);
    border-bottom: 1px solid var(--ecom-line);
  }
  .ecom-growth-card {
    background: #FFFFFF;
    border: 1px solid var(--ecom-line);
    border-radius: 20px;
    padding: 44px 44px;
    box-shadow: 0 8px 24px rgba(11, 19, 36, 0.04);
  }
  .ecom-growth-card h2 {
    font-size: clamp(26px, 3.2vw, 36px);
    margin: 0 0 14px 0;
    color: var(--ecom-ink);
  }
  .ecom-growth-lead {
    font-size: 16.5px;
    color: var(--ecom-body);
    line-height: 1.7;
    max-width: 880px;
    margin: 0 0 32px 0;
  }
  .ecom-inline-link {
    color: var(--ecom-primary);
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
  }
  .ecom-inline-link:hover {
    color: var(--ecom-primary-hover);
  }
  .ecom-growth-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
  }
  .ecom-growth-item {
    display: flex;
    gap: 16px;
    align-items: flex-start;
    padding: 22px 20px;
    background: var(--ecom-bg-soft);
    border: 1px solid var(--ecom-line);
    border-radius: 14px;
    text-decoration: none;
    transition: all 0.2s ease;
  }
  .ecom-growth-item:hover {
    background: #FFFFFF;
    border-color: var(--ecom-primary);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(59, 91, 245, 0.08);
  }
  .ecom-growth-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: var(--ecom-primary-soft);
    color: var(--ecom-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .ecom-growth-text h4 {
    font-size: 15.5px;
    font-weight: 700;
    color: var(--ecom-ink);
    margin: 0 0 6px 0;
  }
  .ecom-growth-text span {
    font-size: 13px;
    color: var(--ecom-muted);
    line-height: 1.5;
    display: block;
  }

  /* =========================================================
     6. FAQ SECTION (SMOOTH ANIMATED ACCORDION)
     ========================================================= */
  .ecom-faq-sec {
    padding: 90px 0;
    background: #FFFFFF;
  }
  .ecom-faq-sec .ecom-sec-head {
    text-align: center;
    max-width: 760px;
    margin-left: auto;
    margin-right: auto;
    margin-bottom: 52px;
  }
  .ecom-faq-category {
    margin-bottom: 36px;
  }
  .ecom-faq-category:last-child {
    margin-bottom: 0;
  }
  .ecom-faq-category-title {
    font-size: 13.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--ecom-primary);
    margin: 0 0 16px 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .ecom-faq-category-title::after {
    content: "";
    flex: 1;
    height: 1px;
    background: var(--ecom-line);
  }
  .ecom-faq-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .ecom-faq-item {
    background: #FFFFFF;
    border: 1px solid var(--ecom-line);
    border-radius: 14px;
    overflow: hidden;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
  }
  .ecom-faq-item.is-open {
    border-color: var(--ecom-primary);
    box-shadow: 0 6px 20px rgba(59, 91, 245, 0.08);
  }
  .ecom-faq-trigger {
    width: 100%;
    padding: 20px 24px;
    background: none;
    border: none;
    text-align: left;
    font-size: 16px;
    font-weight: 600;
    color: var(--ecom-ink);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    font-family: inherit;
    user-select: none;
    transition: color 0.2s ease;
  }
  .ecom-faq-trigger:hover,
  .ecom-faq-item.is-open .ecom-faq-trigger {
    color: var(--ecom-primary);
  }
  .ecom-faq-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--ecom-bg-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: 400;
    line-height: 1;
    color: var(--ecom-muted);
    flex-shrink: 0;
    transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), background 0.2s ease, color 0.2s ease;
  }
  .ecom-faq-item.is-open .ecom-faq-icon {
    transform: rotate(45deg);
    background: var(--ecom-primary-soft);
    color: var(--ecom-primary);
  }
  .ecom-faq-content {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    font-size: 15px;
    color: var(--ecom-body);
    line-height: 1.7;
    transition: max-height 0.38s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease;
    will-change: max-height, opacity;
  }
  .ecom-faq-item.is-open .ecom-faq-content {
    opacity: 1;
  }
  .ecom-faq-inner {
    padding: 16px 24px 26px 24px;
    border-top: 1px solid #F1F5F9;
  }
  .ecom-faq-content a {
    color: var(--ecom-primary);
    text-decoration: underline;
    font-weight: 600;
  }

  /* =========================================================
     7. BOTTOM CTA SECTION (EQUAL SPACING ABOVE & BELOW: 80px)
     ========================================================= */
  .ecom-cta-sec {
    padding: 80px 0;
    background: #FFFFFF;
  }
  .ecom-cta-sec .ecom-wrap {
    padding-left: 24px;
    padding-right: 24px;
  }
  .ecom-cta-card {
    background: linear-gradient(180deg, #0B1324 0%, #0F172A 100%);
    color: #FFFFFF;
    border-radius: 24px;
    padding: 60px 48px;
    text-align: center;
    margin: 0 auto;
    max-width: 1040px;
    box-sizing: border-box;
    box-shadow: 0 20px 48px rgba(11, 19, 36, 0.25);
  }
  .ecom-cta-card h2 {
    color: #FFFFFF;
    font-size: clamp(28px, 3.6vw, 40px);
    margin: 0 0 16px 0;
  }
  .ecom-cta-card p.cta-lead {
    font-size: 17.5px;
    color: #94A3B8;
    max-width: 680px;
    margin: 0 auto 36px;
    line-height: 1.7;
  }
  .ecom-cta-actions {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 28px;
  }
  .ecom-cta-card .ecom-btn-primary {
    font-size: 16px;
    padding: 16px 32px;
  }
  .ecom-cta-card .ecom-btn-secondary {
    font-size: 16px;
    padding: 16px 28px;
    background: transparent;
    border-color: rgba(255, 255, 255, 0.2);
    color: #FFFFFF !important;
  }
  .ecom-cta-card .ecom-btn-secondary:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: #FFFFFF;
  }
  .ecom-cta-phone {
    font-size: 15px;
    color: #94A3B8;
  }
  .ecom-cta-phone a,
  .ecom-phone-nowrap {
    color: #FFFFFF;
    font-weight: 600;
    text-decoration: underline;
    white-space: nowrap !important;
    display: inline-block;
  }

  /* =========================================================
     RESPONSIVE ADJUSTMENTS & MOBILE VIEW OPTIMIZATIONS
     ========================================================= */
  @media (max-width: 1024px) {
    .ecom-hero-grid {
      grid-template-columns: 1fr;
      gap: 36px;
    }
    .ecom-split-grid {
      grid-template-columns: 1fr;
      gap: 36px;
    }
    .ecom-split-media {
      position: static;
    }
    .ecom-hero-card {
      max-width: 100%;
    }
    .ecom-stonelac-grid {
      display: flex;
      flex-direction: column;
      gap: 28px;
      padding: 36px 32px 30px;
    }
    .ecom-stonelac-content {
      display: contents;
    }
    .ecom-stonelac-tag {
      order: 1;
      margin-bottom: 8px;
    }
    .ecom-stonelac-content h3 {
      order: 2;
      margin-bottom: 16px;
      font-size: clamp(22px, 3.5vw, 30px);
    }
    .ecom-stonelac-media {
      order: 3;
      width: 100%;
      margin-bottom: 8px;
    }
    .ecom-stonelac-lead {
      order: 4;
      margin-bottom: 20px;
      font-size: 15px;
      line-height: 1.65;
    }
    .ecom-built-box {
      order: 5;
      margin-bottom: 24px;
      padding: 20px 20px;
      width: 100%;
      box-sizing: border-box;
    }
    .ecom-stonelac-actions {
      order: 6;
      width: 100%;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .ecom-stonelac-actions a {
      width: 100%;
      justify-content: center;
      text-align: center;
      box-sizing: border-box;
    }
    .ecom-growth-grid {
      grid-template-columns: 1fr;
      gap: 16px;
    }
  }

  @media (max-width: 768px) {
    .ecom-hero {
      padding: 40px 0 50px 0;
    }
    .ecom-compare-sec,
    .ecom-included-sec,
    .ecom-stonelac-sec,
    .ecom-growth-sec,
    .ecom-faq-sec {
      padding: 60px 0;
    }
    .ecom-cta-sec {
      padding: 48px 0;
    }
    .ecom-cta-sec .ecom-wrap {
      padding-left: 20px;
      padding-right: 20px;
    }
    .ecom-cta-card {
      padding: 40px 24px;
      border-radius: 20px;
    }
    .ecom-line-accordion {
      padding: 0;
    }
    .ecom-stonelac-sec {
      padding: 56px 0;
    }
    .ecom-stonelac-card {
      border-radius: 20px;
    }
    .ecom-stonelac-grid {
      padding: 24px 18px 24px;
      gap: 20px;
    }
    .ecom-built-box {
      padding: 16px 16px;
      border-radius: 12px;
      margin-bottom: 20px;
    }
    .ecom-built-list li {
      font-size: 13.5px;
      line-height: 1.55;
    }
    .ecom-stonelac-review {
      padding: 26px 18px;
    }
    .ecom-review-header {
      margin-bottom: 14px;
    }
    .ecom-review-title {
      font-size: 17px;
    }
    .ecom-quote-mark svg {
      width: 38px;
      height: 28px;
    }
    .ecom-review-quote {
      font-size: 15px;
      line-height: 1.65;
      margin-bottom: 20px;
    }
    .ecom-review-author {
      gap: 14px;
    }
    .ecom-author-avatar {
      width: 64px;
      height: 64px;
    }
    .ecom-author-meta strong {
      font-size: 15px;
    }
    .ecom-author-meta span {
      font-size: 13px;
    }
    .ecom-compare-note {
      padding: 16px 20px;
      font-size: 14.5px;
      line-height: 1.5;
      margin: 24px auto 0 auto;
      gap: 15px;
      text-align: left;
      justify-content: flex-start;
      align-items: center;
      max-width: 100%;
      box-sizing: border-box;
    }
    .ecom-compare-note svg {
      width: 38px;
      height: 38px;
      min-width: 38px;
      min-height: 38px;
      flex-shrink: 0;
    }
    .ecom-compare-note span {
      text-align: left;
      flex: 1;
    }
    .ecom-growth-card {
      padding: 32px 20px;
    }

    /* Fixed Feature / Detail column on mobile view (like packages.php tables) */
    .ecom-table-hint {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 12px;
      font-weight: 600;
      color: var(--ecom-muted);
      margin-bottom: 12px;
      background: var(--ecom-bg-soft);
      padding: 6px 12px;
      border-radius: 8px;
      border: 1px solid var(--ecom-line);
    }
    .ecom-table {
      min-width: 560px;
    }
    .ecom-table th,
    .ecom-table td {
      padding: 14px 14px;
    }
    .ecom-table thead th.col-feature,
    .ecom-table tbody td.cell-label {
      position: sticky;
      left: 0;
      z-index: 2;
      width: 135px;
      min-width: 135px;
      max-width: 140px;
      padding: 14px 12px;
      font-size: 13px;
      line-height: 1.35;
      background: #FFFFFF;
      border-right: 1px solid var(--ecom-line);
      box-shadow: 5px 0 12px -4px rgba(11, 19, 36, 0.22);
    }
    .ecom-table thead th.col-feature {
      z-index: 3;
      background: #F1F5F9;
      font-size: 11px;
    }
    .ecom-table thead th.col-shopify,
    .ecom-table thead th.col-woo,
    .ecom-table td.cell-shopify,
    .ecom-table td.cell-woo {
      min-width: 210px;
      max-width: 250px;
      font-size: 13px;
      line-height: 1.55;
    }
    .ecom-th-badge {
      font-size: 15px;
    }

    /* FAQ mobile styling */
    .ecom-faq-trigger {
      padding: 16px 18px;
      font-size: 15px;
    }
    .ecom-faq-inner {
      padding: 14px 18px 22px 18px;
      font-size: 14px;
    }
  }

  @media (max-width: 480px) {
    .ecom-wrap {
      padding: 0 16px;
    }
    .ecom-cta-sec {
      padding: 40px 0;
    }
    .ecom-cta-sec .ecom-wrap {
      padding-left: 16px;
      padding-right: 16px;
    }
    .ecom-cta-card {
      padding: 34px 20px;
      border-radius: 18px;
      width: 100%;
      box-sizing: border-box;
    }
    .ecom-hero-actions {
      flex-direction: column;
      align-items: stretch;
    }
    .ecom-hero-actions a {
      justify-content: center;
      text-align: center;
    }
    .ecom-compare-note {
      padding: 14px 16px;
      font-size: 13.5px;
      line-height: 1.5;
      gap: 14px;
      margin: 20px auto 0 auto;
      text-align: left;
      align-items: center;
      justify-content: flex-start;
      border-radius: 14px;
      width: 100%;
      box-sizing: border-box;
    }
    .ecom-compare-note svg {
      width: 38px;
      height: 38px;
      min-width: 38px;
      min-height: 38px;
      flex-shrink: 0;
    }
    .ecom-compare-note span {
      text-align: left;
      flex: 1;
      font-size: 13.5px;
      line-height: 1.5;
    }
    .ecom-stonelac-grid {
      padding: 20px 14px 20px;
      gap: 16px;
    }
    .ecom-stonelac-review {
      padding: 22px 14px;
    }
    .ecom-browser-frame {
      border-radius: 12px;
    }
    .ecom-browser-topbar {
      padding: 8px 10px;
      gap: 8px;
    }
    .ecom-browser-dots span {
      width: 7px;
      height: 7px;
    }
    .ecom-browser-url {
      font-size: 10.5px;
      padding: 2px 8px;
    }
    .ecom-stonelac-content h3 {
      font-size: 21px;
      line-height: 1.25;
    }
    .ecom-stonelac-lead {
      font-size: 14px;
      line-height: 1.6;
    }
    .ecom-stonelac-actions {
      flex-direction: column;
      align-items: stretch;
      width: 100%;
    }
    .ecom-stonelac-actions a {
      justify-content: center;
      text-align: center;
      width: 100%;
    }
    .ecom-cta-actions {
      flex-direction: column;
      align-items: stretch;
    }
    .ecom-cta-actions a {
      justify-content: center;
      text-align: center;
    }
    .ecom-cta-phone {
      font-size: 14.5px;
      line-height: 1.6;
      margin-top: 4px;
    }
    .ecom-cta-phone a,
    .ecom-phone-nowrap {
      white-space: nowrap !important;
      display: inline-block;
    }
  }

  /* =========================================================
     DESIGN REFRESH (motion, depth and colour; content unchanged)
     ========================================================= */
  :root { --ecom-grad: linear-gradient(135deg, #3B5BF5 0%, #6D4AFF 55%, #0EA5E9 100%); }
  .ecom-sec-head h2, .ecom-compare-intro h2 { letter-spacing: -0.035em; }
  .ecom-rv { opacity: 0; transform: translateY(24px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1); transition-delay: var(--rv-d, 0ms); }
  .ecom-rv.is-in { opacity: 1; transform: none; }

  /* ---------- Hero ---------- */
  .ecom-hero { position: relative; isolation: isolate; overflow: hidden; }
  .ecom-hero::before, .ecom-hero::after { content: ""; position: absolute; z-index: -1; border-radius: 50%; filter: blur(80px); pointer-events: none; }
  .ecom-hero::before { width: 560px; height: 560px; left: -200px; top: -220px; background: rgba(99, 102, 241, .24); animation: ecom-drift 18s ease-in-out infinite alternate; }
  .ecom-hero::after { width: 520px; height: 520px; right: -160px; bottom: -240px; background: rgba(14, 165, 233, .2); animation: ecom-drift 22s ease-in-out infinite alternate-reverse; }
  @keyframes ecom-drift { to { transform: translate(70px, 50px) scale(1.12); } }
  .ecom-hero-content h1 { letter-spacing: -0.04em; }
  .ecom-hero-content h1 .ecom-gradient-text {
    background: linear-gradient(90deg, #3B5BF5, #7C3AED, #0EA5E9, #3B5BF5);
    background-size: 300% 100%;
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
    animation: ecom-shine 8s linear infinite;
  }
  @keyframes ecom-shine { to { background-position: -300% 0; } }
  .ecom-btn-primary { position: relative; overflow: hidden; background: var(--ecom-grad); }
  .ecom-btn-primary::after {
    content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: skewX(-20deg); transition: left .7s ease;
  }
  .ecom-btn-primary:hover { background: var(--ecom-grad); }
  .ecom-btn-primary:hover::after { left: 120%; }
  .ecom-pill { transition: transform .25s ease, box-shadow .25s ease; }
  .ecom-pill:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -12px rgba(11, 19, 36, .35); }

  /* ---------- WooCommerce or Shopify ---------- */
  .ecom-compare-sec { position: relative; overflow-x: clip; isolation: isolate; }
  .ecom-compare-sec::before {
    content: ""; position: absolute; z-index: -1; width: 760px; height: 760px; right: -260px; top: 10%; border-radius: 50%;
    background: radial-gradient(circle, rgba(109, 74, 255, .08), transparent 65%); pointer-events: none;
  }
  .ecom-table-card { border-radius: 26px; border-color: transparent; box-shadow: 0 34px 70px -40px rgba(11, 19, 36, .45); }
  .ecom-table thead th.col-shopify { background: linear-gradient(135deg, #ECFDF5, #F0FDF4); }
  .ecom-table thead th.col-woo { background: linear-gradient(135deg, #F5F3FF, #FAF5FF); }
  .ecom-table thead th { font-size: 17px; padding-top: 22px; padding-bottom: 22px; }
  .ecom-table tbody td { transition: background .2s ease; }
  .ecom-compare-note { border-radius: 999px; background: linear-gradient(135deg, #EEF2FF, #F0F9FF); }

  /* ---------- What's included: dark navy ---------- */
  .ecom-included-sec { background: #0B1324; border-color: transparent; position: relative; overflow-x: clip; isolation: isolate; }
  .ecom-included-sec::before {
    content: ""; position: absolute; z-index: -1; inset: 0; pointer-events: none;
    background:
      radial-gradient(circle at 10% 10%, rgba(79,70,229,.42), transparent 38%),
      radial-gradient(circle at 90% 90%, rgba(14,165,233,.24), transparent 40%),
      radial-gradient(rgba(255,255,255,.06) 1px, transparent 1.2px) 0 0 / 26px 26px;
  }
  .ecom-included-sec .ecom-sec-head h2 { color: #FFFFFF; }
  .ecom-included-sec .ecom-sec-head p { color: rgba(255,255,255,.72); }
  .ecom-included-sec .ecom-split-img-card { box-shadow: 0 40px 80px -30px rgba(0,0,0,.7); border: 1px solid rgba(255,255,255,.12); }
  .ecom-included-sec .ecom-line-accordion { border-bottom-color: rgba(255,255,255,.12); counter-reset: ecom-line; }
  .ecom-included-sec .ecom-line-item { position: relative; border-top-color: rgba(255,255,255,.12); }
  .ecom-included-sec .ecom-line-item::before { content: ""; position: absolute; left: -18px; top: 18px; bottom: 18px; width: 3px; border-radius: 3px; background: var(--ecom-grad); transform: scaleY(0); transition: transform .35s ease; }
  .ecom-included-sec .ecom-line-item.is-open::before { transform: scaleY(1); }
  .ecom-included-sec .ecom-line-title { color: #FFFFFF; }
  .ecom-included-sec .ecom-line-title::before {
    counter-increment: ecom-line; content: counter(ecom-line, decimal-leading-zero);
    flex-shrink: 0; font-size: 13px; font-weight: 700; padding: 3px 9px; border-radius: 6px;
    background: rgba(129, 140, 248, .16); color: #A5B4FC; transition: background .3s ease, color .3s ease;
  }
  .ecom-included-sec .ecom-line-item.is-open .ecom-line-title::before { background: var(--ecom-grad); color: #fff; }
  .ecom-included-sec .ecom-line-icon { color: rgba(255,255,255,.8); }
  .ecom-included-sec .ecom-line-btn:hover .ecom-line-title,
  .ecom-included-sec .ecom-line-item.is-open .ecom-line-title,
  .ecom-included-sec .ecom-line-btn:hover .ecom-line-icon,
  .ecom-included-sec .ecom-line-item.is-open .ecom-line-icon { color: #A5B4FC; }
  .ecom-included-sec .ecom-line-body, .ecom-included-sec .ecom-line-list li { color: rgba(255,255,255,.75); }
  .ecom-included-sec .ecom-line-list li::before { color: #34D399; }
  .ecom-included-sec .ecom-line-inner { padding-left: 48px; }

  /* ---------- Stonelac showcase ---------- */
  .ecom-stonelac-card { position: relative; overflow: hidden; isolation: isolate; border-radius: 28px; border-color: transparent; box-shadow: 0 40px 80px -46px rgba(11, 19, 36, .45); }
  .ecom-stonelac-card::before { content: ""; position: absolute; left: 0; top: 0; right: 0; height: 5px; background: linear-gradient(90deg, #3B5BF5, #6D4AFF, #0EA5E9); z-index: 1; }
  .ecom-stonelac-media { position: relative; }
  .ecom-browser-frame { transition: transform .5s cubic-bezier(.2,.8,.2,1), box-shadow .5s ease; }
  .ecom-stonelac-card:hover .ecom-browser-frame { transform: translateY(-6px); box-shadow: 0 40px 70px -30px rgba(11, 19, 36, .5); }
  .ecom-stonelac-tag { display: inline-flex; align-items: center; gap: 7px; }
  .ecom-stonelac-tag::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: #22C55E; animation: ecom-live 2s ease-out infinite; }
  @keyframes ecom-live { 0% { box-shadow: 0 0 0 0 rgba(34,197,94,.6); } 100% { box-shadow: 0 0 0 7px rgba(34,197,94,0); } }
  .ecom-built-list li { transition: transform .25s ease; }
  .ecom-built-list li:hover { transform: translateX(4px); }
  .ecom-stonelac-review { position: relative; }
  .ecom-quote-mark svg { animation: ecom-bob 6s ease-in-out infinite; }

  /* ---------- Growing sales after launch ---------- */
  .ecom-growth-card { position: relative; overflow: hidden; isolation: isolate; border-radius: 28px; }
  .ecom-growth-card::after {
    content: ""; position: absolute; z-index: -1; width: 420px; height: 420px; right: -160px; top: -200px; border-radius: 50%;
    background: radial-gradient(circle, rgba(59, 91, 245, .10), transparent 65%);
  }
  .ecom-growth-item { position: relative; overflow: hidden; transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
  .ecom-growth-item::before { content: ""; position: absolute; left: 0; top: 0; height: 3px; width: 0; background: var(--ecom-grad); transition: width .45s ease; }
  .ecom-growth-item:hover { transform: translateY(-4px); border-color: transparent; box-shadow: 0 24px 46px -26px rgba(59, 91, 245, .5); }
  .ecom-growth-item:hover::before { width: 100%; }
  .ecom-growth-icon { transition: background .3s ease, color .3s ease, transform .3s ease; }
  .ecom-growth-item:hover .ecom-growth-icon { background: var(--ecom-grad); color: #fff; transform: rotate(-8deg); }

  /* ---------- FAQ ---------- */
  .ecom-faq-category-title { display: flex; align-items: center; gap: 8px; }
  .ecom-faq-category-title::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--ecom-grad); flex-shrink: 0; }
  .ecom-faq-item { transition: border-color .25s ease, box-shadow .25s ease; }
  .ecom-faq-item.is-open { box-shadow: 0 20px 44px -26px rgba(59, 91, 245, .4); }
  .ecom-faq-item.is-open .ecom-faq-icon { background: var(--ecom-grad); color: #fff; border-color: transparent; }

  /* ---------- CTA ---------- */
  .ecom-cta-card { position: relative; overflow: hidden; isolation: isolate; }
  .ecom-cta-card::before, .ecom-cta-card::after { content: ""; position: absolute; z-index: -1; border-radius: 50%; pointer-events: none; }
  .ecom-cta-card::before { width: 520px; height: 520px; left: -160px; top: -260px; background: radial-gradient(circle, rgba(109, 74, 255, .45), transparent 65%); animation: ecom-drift 14s ease-in-out infinite alternate; }
  .ecom-cta-card::after { width: 520px; height: 520px; right: -160px; bottom: -280px; background: radial-gradient(circle, rgba(14, 165, 233, .35), transparent 65%); animation: ecom-drift 18s ease-in-out infinite alternate-reverse; }
  .ecom-cta-card .ecom-btn-primary { animation: ecom-pulse 2.8s ease-in-out infinite; }
  @keyframes ecom-pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(129, 140, 248, .5); } 50% { box-shadow: 0 0 0 12px rgba(129, 140, 248, 0); } }

  /* ---------- responsive ---------- */
  @media (max-width: 1024px) {
  }
  @media (max-width: 768px) {
    .ecom-compare-note { border-radius: 16px; }
    .ecom-included-sec .ecom-line-item::before { left: -10px; }
    .ecom-included-sec .ecom-line-inner { padding-left: 0; }
    .ecom-growth-item:hover, .ecom-built-list li:hover { transform: none; }
  }
  @media (prefers-reduced-motion: reduce) {
    .ecom-page *, .ecom-page *::before, .ecom-page *::after { animation: none !important; transition: none !important; }
    .ecom-rv { opacity: 1; transform: none; }
  }
</style>

<div class="ecom-page">

  <!-- =========================================================
       1. HERO SECTION
       ========================================================= -->
  <section class="ecom-hero">
    <div class="ecom-wrap">
      
      <!-- Breadcrumb -->
      <nav class="ecom-crumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span class="sep">/</span>
        <a href="<?php echo esc_url(home_url('/services/')); ?>">Services</a>
        <span class="sep">/</span>
        <span>E-commerce</span>
      </nav>

      <div class="ecom-hero-grid">
        <div class="ecom-hero-content">
          <!-- <div class="ecom-eyebrow">
            <span class="pulse-dot"></span>
            Ecommerce Website Development · Kerala &amp; Gulf
          </div> -->

          <h1>Ecommerce website development in Kerala on <span class="ecom-gradient-text">WooCommerce and Shopify</span></h1>

          <p class="ecom-hero-lead">
            We set up online stores for Kerala brands that want to sell directly to customers across India and the Gulf. That covers the product catalogue, payments, shipping, order emails and the admin you’ll use every day to pack and ship orders. Digibeat builds these stores from Kozhikode on WooCommerce or Shopify, and hands every account over in your name.
          </p>

          <div class="ecom-hero-actions">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="ecom-btn-primary">
              <span>Get a quote for your store</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="ecom-btn-secondary">
              <span>Already selling online? Get a free store check</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
            </a>
          </div>

          <div class="ecom-hero-badges">
            <span class="ecom-hero-badges-label">Platforms &amp; Integrations:</span>
            <span class="ecom-pill shopify">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19.64 6.79c-.06-.44-.45-.63-.77-.66-.31-.03-2.12-.13-2.12-.13s-1.42-1.42-1.57-1.57c-.16-.15-.47-.1-.61-.06l-.88.29c-.27-.78-.71-1.48-1.39-1.94-.88-.58-2.01-.63-2.91-.12-.11.06-.2.13-.29.21l-1.04-.34c-.31-.1-.63.07-.72.37l-4.22 13.56c-.09.3.08.62.38.71l9.44 2.92c.3.09.62-.08.71-.38l5.35-13.06z"/></svg>
              Shopify Partner
            </span>
            <span class="ecom-pill woo">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M2.2 6.5C1 8.4.3 10.7.3 13.2c0 6.6 5.4 12 12 12s12-5.4 12-12-5.4-12-12-12c-2.4 0-4.6.7-6.5 1.9l2.8 8.1c.3.9.7 1.3 1.4 1.3.8 0 1.2-.6 1.4-1.5l1.6-6.1h3l-2.4 9.1c-.6 2.3-2.3 3.6-4.6 3.6-2.1 0-3.5-1.2-4.1-3.2L4.6 9.6l-2.4-3.1z"/></svg>
              WooCommerce
            </span>
            <span class="ecom-pill razorpay">
              <span class="pill-dot" style="width:7px;height:7px;background:#0C2340;border-radius:50%;display:inline-block;"></span>
              Razorpay &amp; UPI
            </span>
            <span class="ecom-pill whatsapp">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2z"/></svg>
              WhatsApp API
            </span>
          </div>
        </div>

        <!-- Right Side: E-Commerce Store Showcase Image -->
        <div class="ecom-hero-media">
          <div class="ecom-hero-card">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/wooden.webp'); ?>" alt="Ecommerce website development on WooCommerce and Shopify" width="1546" height="1017" loading="eager">
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- =========================================================
       2. WOOCOMMERCE OR SHOPIFY SECTION
       ========================================================= -->
  <section class="ecom-compare-sec">
    <div class="ecom-wrap">
      <div class="ecom-sec-head">
        <h2>WooCommerce or Shopify?</h2>
        <div class="ecom-compare-intro">
          <p>
            Shopify is the quicker option if you want to start selling soon and don’t mind a monthly subscription. Hosting and security are handled by Shopify. In India, Shopify also adds a fee of 0.6% to 2% on every order, depending on your plan, because its own payment system isn’t available here and stores use gateways like Razorpay instead.
          </p>
          <p>
            WooCommerce runs on WordPress and suits brands that want full control, lots of content alongside products, or no monthly platform fee. It needs good hosting and regular updates, which our maintenance plan covers.
          </p>
        </div>
      </div>

      <!-- Mobile Scroll Cue -->
      <div class="ecom-table-hint">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7M12 19l-7-7 7-7"/></svg>
        <span>Swipe sideways to compare Shopify &amp; WooCommerce</span>
      </div>

      <!-- Comparison Table with Fixed Left Column -->
      <div class="ecom-table-card">
        <div class="ecom-table-responsive">
          <table class="ecom-table" aria-label="Comparison between Shopify and WooCommerce">
            <thead>
              <tr>
                <th class="col-feature" scope="col">Feature / Detail</th>
                <th class="col-shopify" scope="col">
                  <div class="ecom-th-badge shopify">
                    <span>Shopify</span>
                  </div>
                </th>
                <th class="col-woo" scope="col">
                  <div class="ecom-th-badge woo">
                    <span>WooCommerce</span>
                  </div>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="cell-label">Monthly cost</td>
                <td class="cell-shopify">Shopify plan fee, plus any paid apps</td>
                <td class="cell-woo">No platform fee. You pay for hosting and any paid plugins</td>
              </tr>
              <tr>
                <td class="cell-label">Fee per order in India</td>
                <td class="cell-shopify">2% (Basic), 1% (Grow) or 0.6% (Advanced), on top of your gateway’s charges</td>
                <td class="cell-woo">None from WooCommerce. Only your gateway’s charges</td>
              </tr>
              <tr>
                <td class="cell-label">Hosting and security</td>
                <td class="cell-shopify">Handled by Shopify</td>
                <td class="cell-woo">Your own hosting, which we set up and maintain</td>
              </tr>
              <tr>
                <td class="cell-label">Time to launch</td>
                <td class="cell-shopify">Usually quicker</td>
                <td class="cell-woo">A little longer</td>
              </tr>
              <tr>
                <td class="cell-label">Content next to products</td>
                <td class="cell-shopify">Basic blog and pages</td>
                <td class="cell-woo">Full WordPress, so recipes, guides and articles sit next to products</td>
              </tr>
              <tr>
                <td class="cell-label">Best for</td>
                <td class="cell-shopify">Brands that want to start selling soon, with little upkeep</td>
                <td class="cell-woo">Brands that want full control, lots of content, or have enough orders that per-order fees add up</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="ecom-compare-note">
        <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
        <span>We’ll recommend one after hearing how many products you have, how you ship and who will run the store.</span>
      </div>

    </div>
  </section>

  <!-- =========================================================
       3. WHAT’S INCLUDED IN AN ECOMMERCE WEBSITE (TOGGLE ACCORDION)
       ========================================================= -->
  <section class="ecom-included-sec">
    <div class="ecom-wrap">
      <div class="ecom-sec-head">
        <h2>What’s included in an ecommerce website</h2>
        <p>From initial design to payment gateways, automated WhatsApp notifications and Google setup — here is everything included in our build.</p>
      </div>

      <div class="ecom-split-grid">
        <div class="ecom-split-media">
          <div class="ecom-split-img-card">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/stonlac.webp'); ?>" alt="What’s included in an ecommerce website" width="600" height="520" loading="lazy">
          </div>
        </div>

        <div class="ecom-split-content">
          <div class="ecom-line-accordion">

            <!-- 1: Store and products -->
            <div class="ecom-line-item is-open">
              <button type="button" class="ecom-line-btn" aria-expanded="true">
                <span class="ecom-line-title"> Store and products</span>
                <span class="ecom-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="ecom-line-body">
                <div class="ecom-line-inner">
                  <ul class="ecom-line-list">
                    <li>A store design that matches your brand, built for phones first.</li>
                    <li>Product setup: categories, variants (size, weight, pack), photos and descriptions. We load your first some products, and your team adds the rest after training.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- 2: Payments, shipping and GST -->
            <div class="ecom-line-item">
              <button type="button" class="ecom-line-btn" aria-expanded="false">
                <span class="ecom-line-title"> Payments, shipping and GST</span>
                <span class="ecom-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="ecom-line-body">
                <div class="ecom-line-inner">
                  <ul class="ecom-line-list">
                    <li>Payment gateway setup for UPI, cards and net banking gateways, e.g. Razorpay, PayU, CCAvenue.</li>
                    <li>Cash on delivery rules, shipping zones and courier setup couriers, e.g. Shiprocket, Delhivery.</li>
                    <li>GST settings and invoice templates.</li>
                    <li>The policy pages payment gateways check before approving your account: shipping, returns and refunds, privacy and terms, with the grievance officer details required by the Consumer Protection (E-Commerce) Rules, 2020.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- 3: Orders and customers -->
            <div class="ecom-line-item">
              <button type="button" class="ecom-line-btn" aria-expanded="false">
                <span class="ecom-line-title"> Orders and customers</span>
                <span class="ecom-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="ecom-line-body">
                <div class="ecom-line-inner">
                  <ul class="ecom-line-list">
                    <li>Order confirmation emails.</li>
                    <li><b>WhatsApp order updates</b> through the WhatsApp Business API: order confirmed, shipped, out for delivery. Customers in Kerala and the Gulf read WhatsApp far more often than email.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- 4: Found on Google, and measured -->
            <div class="ecom-line-item">
              <button type="button" class="ecom-line-btn" aria-expanded="false">
                <span class="ecom-line-title"> Found on Google, and measured</span>
                <span class="ecom-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="ecom-line-body">
                <div class="ecom-line-inner">
                  <ul class="ecom-line-list">
                    <li>Product SEO basics: page titles, meta descriptions, image alt text, and Product schema so price and stock can show in Google results.</li>
                    <li>Google Merchant Center setup, so your products can appear in free Shopping listings and Shopping ads.</li>
                    <li>GA4 with ecommerce tracking, Google Search Console and Microsoft Clarity, so you can see which products sell and where shoppers leave the checkout.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- 5: Handover -->
            <div class="ecom-line-item">
              <button type="button" class="ecom-line-btn" aria-expanded="false">
                <span class="ecom-line-title"> Handover</span>
                <span class="ecom-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="ecom-line-body">
                <div class="ecom-line-inner">
                  <ul class="ecom-line-list">
                    <li>SSL certificate, and speed tested on real phones.</li>
                    <li>Domain, store and gateway accounts in your name.</li>
                    <li>Training on adding products, processing orders and handling returns.</li>
                  </ul>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- =========================================================
       4. STONELAC SHOWCASE & TESTIMONIAL IN ONE BIG CARD
       ========================================================= -->
  <section class="ecom-stonelac-sec">
    <div class="ecom-wrap">
      
      <div class="ecom-stonelac-card">
        
        <!-- Store Content Showcase -->
        <div class="ecom-stonelac-grid">
          
          <div class="ecom-stonelac-content">
            <span class="ecom-stonelac-tag">Featured Store </span>
            <h3>Stonelac</h3>
            
            <p class="ecom-stonelac-lead">
              Stonelac makes stone polish that protects natural stone and architectural surfaces and brings out their finish. We built them a compact online store with a dark, earthy design that suits the product, so customers can read what each polish does, choose a size and pay in a few taps.
            </p>

            <div class="ecom-built-box">
              <h4>What we built:</h4>
              <ul class="ecom-built-list">
                <li>A Razorpay checkout that takes UPI, cards and net banking</li>
                <li>Product pages with quantity, surfaces it suits, how to apply</li>
                <li>A layout built for phones first, since most buyers will order from one</li>
                <li>Order confirmation emails, plus an admin where Stonelac’s team sees and ships every order</li>
              </ul>
            </div>

            <div class="ecom-stonelac-actions">
              <a href="https://stonelac.com/" target="_blank" rel="noopener" class="ecom-btn-primary">
                <span>Visit the live store</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
              </a>
              <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="ecom-btn-secondary">
                <span>Plan a store like this</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
            </div>
          </div>

          <div class="ecom-stonelac-media">
            <div class="ecom-browser-frame">
              <div class="ecom-browser-topbar">
                <div class="ecom-browser-dots">
                  <span></span><span></span><span></span>
                </div>
                <div class="ecom-browser-url">https://stonelac.com/</div>
              </div>
              <!-- <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/stonelac-ecommerce.png'); ?>" alt="Stonelac Online Store Screenshot" width="700" height="420" loading="lazy"> -->
               <video 
                autoplay 
                loop 
                muted 
                playsinline 
                width="700" 
                height="420" 
                poster="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/stonelac-ecommerce.png'); ?>"
                aria-label="Stonelac Online Store Walkthrough Video">
                <source src="<?php echo esc_url(get_template_directory_uri() . '/assets/videos/stonelac-1.mp4'); ?>" type="video/webm">
                <source src="<?php echo esc_url(get_template_directory_uri() . '/assets/videos/stonelac-1.mp4'); ?>" type="video/mp4">
                Your browser does not support the video tag.
              </video>
            </div>
          </div>

        </div>

        <!-- The Client Review in the same card -->
        <div class="ecom-stonelac-review">
          <div class="ecom-review-header">
            
            <div class="ecom-quote-mark" aria-hidden="true">
              <svg width="48" height="36" viewBox="0 0 32 24" fill="none">
                <path d="M0 24V14.695C0 10.709 1.15 7.326 3.452 4.547C5.754 1.768 9.095.168 13.473 0l1.35 2.695C11.564 3.368 9.29 4.743 7.842 6.821 6.381 8.899 5.764 11.23 5.989 13.816H12.63V24H0zm17.684 0V14.695c0-3.986 1.15-7.369 3.453-10.148C23.44 1.768 26.78.168 31.158 0l1.35 2.695c-3.26 0.673-5.533 2.048-6.982 4.126-1.46 2.078-2.078 4.409-1.853 6.995H30.315V24H17.684z" fill="#3B82F6" fill-opacity="0.3"/>
              </svg>
            </div>
          </div>

          <blockquote class="ecom-review-quote">
            &ldquo;Digibeat has been providing online services to us at Prime Ston since 2022, and we’re very happy with their excellent service and continued support. We truly appreciate their dedication and value our association with them. Highly recommended!&rdquo;
          </blockquote>

          <div class="ecom-review-author">
            <img class="ecom-author-avatar" src="<?php echo esc_url(get_template_directory_uri() . '/assets/testimonials/vijeesh.jpg'); ?>" alt="Vijeesh Sasidharan — Prime Ston" width="84" height="84" loading="lazy">
            <div class="ecom-author-meta">
              <strong>Vijeesh Sasidharan</strong>
              <span>Managing Partner &mdash; Prime Ston</span>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- =========================================================
       5. GROWING SALES AFTER LAUNCH
       ========================================================= -->
  <section class="ecom-growth-sec">
    <div class="ecom-wrap">
      <div class="ecom-growth-card">
        <!-- <div class="ecom-eyebrow" style="margin-bottom: 16px;">
          <span class="pulse-dot"></span>
          Post-Launch Traffic &amp; Revenue
        </div> -->
        <h2>Growing sales after launch</h2>
        <p class="ecom-growth-lead">
          A store needs traffic. Most of our e-commerce clients add <a href="<?php echo esc_url(home_url('/services/google-ads/')); ?>" class="ecom-inline-link">Google Ads</a> (including Shopping campaigns),<br> <a href="<?php echo esc_url(home_url('/services/social-media/')); ?>" class="ecom-inline-link">social media marketing</a> or <a href="<?php echo esc_url(home_url('/services/seo/')); ?>" class="ecom-inline-link">SEO</a> once the store is live.
        </p>

        <div class="ecom-growth-grid">
          <a href="<?php echo esc_url(home_url('/services/google-ads/')); ?>" class="ecom-growth-item">
            <div class="ecom-growth-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <div class="ecom-growth-text">
              <h4>Google Ads &amp; Shopping</h4>
              <span>Put products in front of buyers searching on Google with high purchase intent &rarr;</span>
            </div>
          </a>

          <a href="<?php echo esc_url(home_url('/services/social-media/')); ?>" class="ecom-growth-item">
            <div class="ecom-growth-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </div>
            <div class="ecom-growth-text">
              <h4>Social Media Marketing</h4>
              <span>Catalog integration and high-performing ads across Instagram and Facebook &rarr;</span>
            </div>
          </a>

          <a href="<?php echo esc_url(home_url('/services/seo/')); ?>" class="ecom-growth-item">
            <div class="ecom-growth-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <div class="ecom-growth-text">
              <h4>Ecommerce SEO</h4>
              <span>Product schemas, technical audits and category rankings that drive organic sales &rarr;</span>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       6. FREQUENTLY ASKED QUESTIONS (FAQ - SMOOTH ANIMATED ACCORDION)
       ========================================================= -->
  <section class="ecom-faq-sec">
    <div class="ecom-wrap">
      
      <div class="ecom-sec-head">
        <h2>Frequently Asked Questions</h2>
        <p>Clear answers to common questions about pricing, Shopify vs WooCommerce, payment gateways, and shipping.</p>
      </div>

      <div style="max-width: 960px; margin: 0 auto;">
        
        <!-- Category 1: Costs & Timelines -->
        <div class="ecom-faq-category">
          <div class="ecom-faq-category-title">Costs &amp; Timelines</div>
          <div class="ecom-faq-list">
            
            <div class="ecom-faq-item is-open">
              <button class="ecom-faq-trigger" type="button" aria-expanded="true">
                <span>How much does an ecommerce website cost in Kerala?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content" style="max-height: none; opacity: 1;">
                <div class="ecom-faq-inner">
                  Digibeat’s online stores start from ₹50,000. The price depends on the platform, how many products we load, extra channels such as Amazon or Flipkart, and integrations like couriers or billing software. We send one fixed quote after a short call. <a href="<?php echo esc_url(home_url('/package/')); ?>">See our packages</a>.
                </div>
              </div>
            </div>

            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>What are the running costs after launch?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  On Shopify, you pay Shopify’s monthly plan, plus a fee of 0.6% to 2% per order in India. On WooCommerce, you pay for hosting instead. Either way, your payment gateway charges a small fee per transaction. An optional care plan for updates, backups and small changes starts from ₹1,500 a month.
                </div>
              </div>
            </div>

            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>How long does it take to build an online store?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  Most stores take 3 to 4 weeks from approved design to launch. A small store with a few products, like Stonelac’s, is quicker. Product photos and descriptions cause most delays, so it helps to start gathering them early.
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Category 2: Platform and security -->
        <div class="ecom-faq-category">
          <div class="ecom-faq-category-title">Platform and security</div>
          <div class="ecom-faq-list">
            
            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>How do you choose the right platform for my store?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  We look at how many products you have, where you sell, how much content you want next to your products, who will run the store and your budget. For most Kerala brands, that points to Shopify or WooCommerce. If you need something bigger, such as an ERP connection or several warehouses, we’ll quote it separately.
                </div>
              </div>
            </div>

            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>How do you keep my store and my customers’ payments secure?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  Every store gets an SSL certificate, and customers enter card details through the payment gateway’s secure checkout, so they aren’t stored on your website. We keep the store’s software updated, take regular backups, and give each staff member their own admin login with only the access they need.
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Category 3: Payments, shipping and selling -->
        <div class="ecom-faq-category">
          <div class="ecom-faq-category-title">Payments, shipping and selling</div>
          <div class="ecom-faq-list">
            
            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>Which payment gateways do you set up?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  We’ve set up Razorpay, which takes UPI, cards and net banking, on stores like Stonelac, plus CCAvenue and PayU. For Gulf customers, we add Tabby and Tamara. Gateways check your business documents and policy pages before approving you, so we write the pages and help with the KYC.
                </div>
              </div>
            </div>

            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>Can I offer cash on delivery?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  Yes. You can switch cash on delivery on or off, limit it to certain PIN codes or order values, and add a small COD charge if you want. Many Kerala shoppers still prefer to pay on delivery, especially on a first order.
                </div>
              </div>
            </div>

            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>Can I sell to customers in the UAE and Saudi Arabia?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  Yes. Your store can accept international cards, show prices in AED or SAR, and offer pay-later options like Tabby and Tamara. Shipping to the Gulf needs an international courier, and some food products have customs limits. If your business is registered in the UAE, we can set up a local gateway instead.
                </div>
              </div>
            </div>

            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>Can you list my products on Amazon and Flipkart too?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  Yes. We set up your listings and connect them to your store, so you can manage orders from all channels without updating each one by hand. We can also connect your catalogue to Instagram, Facebook and Google Shopping.
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Category 4: Ownership and support -->
        <div class="ecom-faq-category">
          <div class="ecom-faq-category-title">Ownership and support</div>
          <div class="ecom-faq-list">
            
            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>Can my team add products and manage orders?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  Yes. We train your staff on adding products, changing prices and stock, processing orders and handling returns, and we leave a short written guide for your store. Most teams are comfortable running it on their own after one session.
                </div>
              </div>
            </div>

            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>Will I own the store?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  Yes. The domain, the store or hosting account, the payment gateways and all your customer data are in your name from day one. If you ever move to another agency, we hand everything over.
                </div>
              </div>
            </div>

            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>What support do I get after launch?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  We fix any problems free for the first 30 days after launch. After that, you can call us when you need help, or take a care plan that covers updates, backups and a set number of hours of changes each month.
                </div>
              </div>
            </div>

            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>Who will work on my project?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  A small team from our office in Kozhikode: a designer, a developer and a project lead, with one person as your contact from the first call to launch. You’ll talk to the people building your store, usually on WhatsApp.
                </div>
              </div>
            </div>

            <div class="ecom-faq-item">
              <button class="ecom-faq-trigger" type="button" aria-expanded="false">
                <span>Can you migrate my existing store?</span>
                <span class="ecom-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="ecom-faq-content">
                <div class="ecom-faq-inner">
                  Yes, including from Shopify to WooCommerce or the other way. We move products, customers and order history where the platforms allow it, and redirect old product URLs so you keep your Google rankings.
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- =========================================================
       7. BOTTOM CTA SECTION (EQUAL SPACING: 80px)
       ========================================================= -->
  <section class="ecom-cta-sec">
    <div class="ecom-wrap">
      <div class="ecom-cta-card">
        <h2>Ready to launch or upgrade your online store?</h2>
        <p class="cta-lead">
          Tell us about your products, your target buyers and your shipping plans. We’ll help you choose between Shopify and WooCommerce and provide a fixed quote.
        </p>

        <div class="ecom-cta-actions">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="ecom-btn-primary">
            <span>Get a quote for your store</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="ecom-btn-secondary">
            <span>Already selling online? Get a free store check</span>
          </a>
        </div>

        <div class="ecom-cta-phone">
          Prefer to talk directly? Call or WhatsApp <span class="ecom-phone-nowrap"><a href="https://wa.me/919526157470" target="_blank" rel="noopener">+91&nbsp;95261&nbsp;57470</a></span>.
        </div>
      </div>
    </div>
  </section>

</div>

<!-- FAQ Schema JSON-LD -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How much does an ecommerce website cost in Kerala?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Digibeat’s online stores start from ₹50,000. The price depends on the platform, how many products we load, extra channels such as Amazon or Flipkart, and integrations like couriers or billing software."
      }
    },
    {
      "@type": "Question",
      "name": "What are the running costs after launch?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "On Shopify, you pay Shopify’s monthly plan, plus a fee of 0.6% to 2% per order in India. On WooCommerce, you pay for hosting instead. Either way, your payment gateway charges a small fee per transaction."
      }
    },
    {
      "@type": "Question",
      "name": "How long does it take to build an online store?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Most stores take 3 to 4 weeks from approved design to launch. A small store with a few products, like Stonelac’s, is quicker."
      }
    },
    {
      "@type": "Question",
      "name": "How do you choose the right platform for my store?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We look at how many products you have, where you sell, how much content you want next to your products, who will run the store and your budget. For most Kerala brands, that points to Shopify or WooCommerce."
      }
    },
    {
      "@type": "Question",
      "name": "How do you keep my store and my customers’ payments secure?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Every store gets an SSL certificate, and customers enter card details through the payment gateway’s secure checkout, so they aren’t stored on your website."
      }
    },
    {
      "@type": "Question",
      "name": "Which payment gateways do you set up?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We’ve set up Razorpay, which takes UPI, cards and net banking, on stores like Stonelac, plus CCAvenue and PayU. For Gulf customers, we add Tabby and Tamara."
      }
    },
    {
      "@type": "Question",
      "name": "Can I offer cash on delivery?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. You can switch cash on delivery on or off, limit it to certain PIN codes or order values, and add a small COD charge if you want."
      }
    },
    {
      "@type": "Question",
      "name": "Can I sell to customers in the UAE and Saudi Arabia?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Your store can accept international cards, show prices in AED or SAR, and offer pay-later options like Tabby and Tamara."
      }
    },
    {
      "@type": "Question",
      "name": "Can you list my products on Amazon and Flipkart too?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We set up your listings and connect them to your store, so you can manage orders from all channels without updating each one by hand."
      }
    },
    {
      "@type": "Question",
      "name": "Can my team add products and manage orders?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We train your staff on adding products, changing prices and stock, processing orders and handling returns, and we leave a short written guide for your store."
      }
    },
    {
      "@type": "Question",
      "name": "Will I own the store?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. The domain, the store or hosting account, the payment gateways and all your customer data are in your name from day one."
      }
    },
    {
      "@type": "Question",
      "name": "What support do I get after launch?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We fix any problems free for the first 30 days after launch. After that, you can call us when you need help, or take a care plan that covers updates, backups and changes."
      }
    },
    {
      "@type": "Question",
      "name": "Who will work on my project?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A small team from our office in Kozhikode: a designer, a developer and a project lead, with one person as your contact from the first call to launch."
      }
    },
    {
      "@type": "Question",
      "name": "Can you migrate my existing store?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, including from Shopify to WooCommerce or the other way. We move products, customers and order history where the platforms allow it, and redirect old product URLs."
      }
    }
  ]
}
</script>

<script>
  (function () {
    // 1. Smooth Accordion for "What's included in an ecommerce website"
    function initEcomAccordion() {
      var items = document.querySelectorAll('.ecom-line-item');
      if (!items.length) return;

      items.forEach(function (item) {
        var body = item.querySelector('.ecom-line-body');
        if (item.classList.contains('is-open') && body) {
          body.style.maxHeight = body.scrollHeight + 'px';
        }
      });

      var buttons = document.querySelectorAll('.ecom-line-btn');
      buttons.forEach(function (button) {
        button.addEventListener('click', function () {
          var item = this.closest('.ecom-line-item');
          var body = item ? item.querySelector('.ecom-line-body') : null;
          var accordion = this.closest('.ecom-line-accordion');
          var isOpen = item.classList.contains('is-open');

          if (accordion) {
            accordion.querySelectorAll('.ecom-line-item').forEach(function (sibling) {
              if (sibling !== item && sibling.classList.contains('is-open')) {
                sibling.classList.remove('is-open');
                var sibBtn = sibling.querySelector('.ecom-line-btn');
                if (sibBtn) sibBtn.setAttribute('aria-expanded', 'false');
                var sibBody = sibling.querySelector('.ecom-line-body');
                if (sibBody) {
                  sibBody.style.maxHeight = sibBody.scrollHeight + 'px';
                  requestAnimationFrame(function () {
                    sibBody.style.maxHeight = '0px';
                  });
                }
              }
            });
          }

          if (isOpen) {
            item.classList.remove('is-open');
            this.setAttribute('aria-expanded', 'false');
            if (body) {
              body.style.maxHeight = body.scrollHeight + 'px';
              requestAnimationFrame(function () {
                body.style.maxHeight = '0px';
              });
            }
          } else {
            item.classList.add('is-open');
            this.setAttribute('aria-expanded', 'true');
            if (body) {
              body.style.maxHeight = body.scrollHeight + 'px';
            }
          }
        });
      });
    }

    // 2. Smooth Animated Accordion for Frequently Asked Questions (FAQ)
    function initEcomFaq() {
      var faqItems = document.querySelectorAll('.ecom-faq-item');
      if (!faqItems.length) return;

      // Set initial height on open FAQ items to none so content & bottom padding are never clipped
      faqItems.forEach(function (item) {
        var content = item.querySelector('.ecom-faq-content');
        if (item.classList.contains('is-open') && content) {
          content.style.maxHeight = 'none';
        }
      });

      var faqTriggers = document.querySelectorAll('.ecom-faq-trigger');
      faqTriggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
          var item = this.closest('.ecom-faq-item');
          var content = item ? item.querySelector('.ecom-faq-content') : null;
          var category = this.closest('.ecom-faq-list');
          var isOpen = item.classList.contains('is-open');

          // Close other open items in the same category smoothly
          if (category) {
            category.querySelectorAll('.ecom-faq-item').forEach(function (sib) {
              if (sib !== item && sib.classList.contains('is-open')) {
                var sibContent = sib.querySelector('.ecom-faq-content');
                if (sibContent) {
                  sibContent.style.maxHeight = sibContent.scrollHeight + 'px';
                  sibContent.offsetHeight; // force reflow
                  sib.classList.remove('is-open');
                  var sibBtn = sib.querySelector('.ecom-faq-trigger');
                  if (sibBtn) sibBtn.setAttribute('aria-expanded', 'false');
                  requestAnimationFrame(function () {
                    sibContent.style.maxHeight = '0px';
                  });
                }
              }
            });
          }

          if (isOpen) {
            if (content) {
              content.style.maxHeight = content.scrollHeight + 'px';
              content.offsetHeight; // force reflow
              item.classList.remove('is-open');
              this.setAttribute('aria-expanded', 'false');
              requestAnimationFrame(function () {
                content.style.maxHeight = '0px';
              });
            }
          } else {
            item.classList.add('is-open');
            this.setAttribute('aria-expanded', 'true');
            if (content) {
              content.style.maxHeight = content.scrollHeight + 'px';
              var onEnd = function (e) {
                if (e.target === content && item.classList.contains('is-open')) {
                  content.style.maxHeight = 'none';
                  content.removeEventListener('transitionend', onEnd);
                }
              };
              content.addEventListener('transitionend', onEnd);
            }
          }
        });
      });

      // Recalculate heights on resize for open items
      var resizeTimer;
      window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
          faqItems.forEach(function (item) {
            if (item.classList.contains('is-open')) {
              var content = item.querySelector('.ecom-faq-content');
              if (content) {
                content.style.maxHeight = 'none';
              }
            }
          });
        }, 150);
      });
    }

    function initAll() {
      initEcomAccordion();
      initEcomFaq();
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initAll);
    } else {
      initAll();
    }
  })();
</script>

<script>
// ===== Design refresh: scroll reveal =====
(function () {
  if (!('IntersectionObserver' in window)) return;
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var groups = ['.ecom-sec-head', '.ecom-compare-intro', '.ecom-table-card', '.ecom-compare-note', '.ecom-split-media', '.ecom-line-accordion', '.ecom-stonelac-card', '.ecom-growth-card', '.ecom-growth-item', '.ecom-faq-category', '.ecom-cta-card'];
  var els = [];
  groups.forEach(function (sel) {
    document.querySelectorAll('.ecom-page ' + sel).forEach(function (el, i) {
      if (el.closest('.ecom-hero')) return;
      el.classList.add('ecom-rv');
      el.style.setProperty('--rv-d', Math.min(i, 5) * 80 + 'ms');
      els.push(el);
    });
  });
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
  }, { threshold: 0.06, rootMargin: '0px 0px -30px 0px' });
  els.forEach(function (el) { io.observe(el); });
})();
</script>

<?php include get_template_directory() . '/footer.php'; ?>