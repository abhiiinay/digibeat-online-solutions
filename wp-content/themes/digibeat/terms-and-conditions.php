<?php
/**
 * Template Name: Terms and Conditions
 *
 * Terms & Conditions — Digibeat Online Solutions
 */
$active_page = 'terms';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if (!current_theme_supports('title-tag')): ?>
  <title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : 'Terms and Conditions &#8212; Digibeat Online Solutions'; ?></title>
  <?php endif; ?>
  <meta name="description" content="Read the Terms and Conditions for using Digibeat's website, services, and digital solutions.">
  <link rel="canonical" href="<?php echo esc_url(home_url('/terms-and-conditions/')); ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

  <style>
    /* ── CSS Reset & Design Tokens ─────────────────────────────────────────── */
    :root {
      --tc-bg: #ffffff;
      --tc-bg-subtle: #f8fafc;
      --tc-bg-card: #ffffff;
      --tc-navy: #0B1437;
      --tc-navy-dark: #070d24;
      --tc-blue: #3d5afe;
      --tc-blue-hover: #2a45e6;
      --tc-blue-soft: rgba(61, 90, 254, 0.08);
      --tc-blue-border: rgba(61, 90, 254, 0.16);
      --tc-accent-green: #00c853;
      --tc-body: #475467;
      --tc-body-dark: #1d2939;
      --tc-muted: #667085;
      --tc-line: #e2e8f0;
      --tc-line-light: #f1f5f9;
      --tc-radius-lg: 20px;
      --tc-radius-md: 14px;
      --tc-radius-sm: 8px;
      --tc-shadow-sm: 0 1px 3px rgba(11, 20, 55, 0.04);
      --tc-shadow-md: 0 8px 30px rgba(11, 20, 55, 0.06);
      --tc-shadow-card: 0 12px 36px -8px rgba(11, 20, 55, 0.08);
      --tc-font-sans: Inter, "Segoe UI", sans-serif;
      --tc-font-display: 'Space Grotesk', Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
      color-scheme: light only;
    }

    a {
      text-decoration: none;
    }

    body {
      background: #ffffff;
      color: var(--tc-body);
      font-family: Inter, "Segoe UI", sans-serif;
      font-size: 16px;
      line-height: 1.75;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    h1, h2, h3, h4, h5, h6 {
      font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif !important;
    }

    /* ── Hero Section (Privacy Policy Style) ───────────────────────────────── */
    .tc-hero {
      position: relative;
      background: radial-gradient(circle at 85% 15%, rgba(61, 90, 254, 0.12) 0%, transparent 50%),
                  radial-gradient(circle at 10% 90%, rgba(0, 200, 83, 0.07) 0%, transparent 40%),
                  linear-gradient(180deg, #070d24 0%, #0B1437 100%);
      color: #ffffff;
      padding: 70px 24px 60px;
      overflow: hidden;
    }

    .tc-hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
      background-size: 28px 28px;
      pointer-events: none;
      opacity: 0.6;
    }

    .tc-hero__inner {
      position: relative;
      z-index: 2;
      max-width: 1680px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 290px 1fr;
      gap: 48px;
      align-items: start;
    }

    .tc-hero__content {
      grid-column: 2;
      min-width: 0;
    }

    .tc-breadcrumbs {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 24px;
    }

    .tc-breadcrumbs a {
      color: rgba(255, 255, 255, 0.75);
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .tc-breadcrumbs a:hover {
      color: #ffffff;
    }

    .tc-breadcrumbs svg {
      width: 12px;
      height: 12px;
      stroke: currentColor;
      opacity: 0.5;
    }

    .tc-hero__badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.18);
      backdrop-filter: blur(10px);
      border-radius: 999px;
      padding: 6px 14px;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #7994ff;
      margin-bottom: 20px;
    }

    .tc-hero__badge svg {
      width: 14px;
      height: 14px;
      stroke: currentColor;
    }

    .tc-hero__title {
      font-family: var(--tc-font-display);
      font-size: clamp(32px, 4.5vw, 54px);
      font-weight: 700;
      line-height: 1.15;
      letter-spacing: -0.025em;
      color: #ffffff;
      margin-bottom: 24px;
    }

    .tc-hero__meta {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 16px 28px;
      font-size: 13.5px;
      color: rgba(255, 255, 255, 0.8);
      padding-top: 8px;
      border-top: 1px solid rgba(255, 255, 255, 0.12);
    }

    .tc-hero__meta-item {
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .tc-hero__meta-item svg {
      width: 16px;
      height: 16px;
      stroke: #7994ff;
      flex-shrink: 0;
    }

    .tc-hero__meta-item strong {
      color: #ffffff;
    }

    /* ── Main Layout & Container ───────────────────────────────────────────── */
    .tc-body-wrap {
      background: var(--tc-bg-subtle);
      padding: 60px 48px 100px;
    }

    .tc-container {
      max-width: 1680px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 290px 1fr;
      gap: 48px;
      align-items: start;
    }

    @media (max-width: 1120px) {
      .tc-hero {
        padding: 50px 24px 40px;
      }
      .tc-hero__inner {
        display: block;
      }
      .tc-hero__content {
        grid-column: 1;
      }
      .tc-body-wrap {
        padding: 40px 20px 70px;
      }
      .tc-container {
        grid-template-columns: 1fr;
        gap: 32px;
      }
    }

    /* ── Sticky Sidebar ────────────────────────────────────────────────────── */
    .tc-sidebar {
      grid-column: 1;
      position: sticky;
      top: 96px;
      display: flex;
      flex-direction: column;
      gap: 24px;
      max-height: calc(100vh - 120px);
      overflow-y: auto;
      scrollbar-width: thin;
      scrollbar-color: rgba(61, 90, 254, 0.2) transparent;
      padding-right: 4px;
    }

    @media (max-width: 1120px) {
      .tc-sidebar {
        position: relative;
        top: 0;
        max-height: none;
        overflow-y: visible;
        padding-right: 0;
      }
    }

    .tc-toc-card {
      background: #ffffff;
      border: 1px solid var(--tc-line);
      border-radius: var(--tc-radius-md);
      padding: 24px;
      box-shadow: var(--tc-shadow-sm);
    }

    .tc-toc-header {
      display: flex;
      align-items: center;
      gap: 10px;
      font-family: var(--tc-font-display);
      font-size: 15px;
      font-weight: 700;
      color: var(--tc-navy);
      text-transform: uppercase;
      letter-spacing: 0.05em;
      margin-bottom: 16px;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--tc-line);
    }

    .tc-toc-header svg {
      width: 18px;
      height: 18px;
      stroke: var(--tc-blue);
    }

    .tc-toc-nav {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .tc-toc-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px 12px;
      font-size: 13.5px;
      font-weight: 500;
      color: var(--tc-muted);
      text-decoration: none;
      border-radius: var(--tc-radius-sm);
      transition: all 0.2s ease;
      line-height: 1.4;
    }

    .tc-toc-num {
      font-family: var(--tc-font-display);
      font-size: 11px;
      font-weight: 600;
      color: #94a3b8;
      width: 18px;
      flex-shrink: 0;
      transition: color 0.2s ease;
    }

    .tc-toc-link:hover {
      color: var(--tc-blue);
      background: var(--tc-blue-soft);
    }

    .tc-toc-link:hover .tc-toc-num {
      color: var(--tc-blue);
    }

    .tc-toc-link.is-active {
      color: var(--tc-blue);
      background: var(--tc-blue-soft);
      font-weight: 600;
    }

    .tc-toc-link.is-active .tc-toc-num {
      color: var(--tc-blue);
    }

    /* ── Quick Contact Card in Sidebar ─────────────────────────────────────── */
    .tc-contact-card {
      background: linear-gradient(135deg, #070d24 0%, #0f1d4a 100%);
      border-radius: var(--tc-radius-md);
      padding: 24px;
      color: #ffffff;
      box-shadow: var(--tc-shadow-md);
      border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .tc-contact-card h4 {
      font-family: var(--tc-font-display);
      font-size: 16px;
      font-weight: 700;
      margin-bottom: 8px;
      color: #ffffff;
    }

    .tc-contact-card p {
      font-size: 13px;
      line-height: 1.6;
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 18px;
    }

    .tc-contact-card__items {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .tc-contact-card__item {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 12.5px;
      color: rgba(255, 255, 255, 0.9);
      text-decoration: none;
      padding: 8px 12px;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: var(--tc-radius-sm);
      transition: all 0.2s ease;
      word-break: break-all;
    }

    .tc-contact-card__item:hover {
      background: rgba(255, 255, 255, 0.12);
      border-color: rgba(255, 255, 255, 0.2);
      color: #ffffff;
    }

    .tc-contact-card__item svg {
      width: 15px;
      height: 15px;
      stroke: #7994ff;
      flex-shrink: 0;
    }

    /* ── Content Articles & Sections ───────────────────────────────────────── */
    .tc-content {
      grid-column: 2;
      display: flex;
      flex-direction: column;
      gap: 32px;
      min-width: 0;
    }

    @media (max-width: 1120px) {
      .tc-content {
        grid-column: 1;
      }
    }

    .tc-section-card {
      background: #ffffff;
      border: 1px solid var(--tc-line);
      border-radius: var(--tc-radius-lg);
      padding: 40px;
      box-shadow: var(--tc-shadow-card);
      scroll-margin-top: 100px;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    @media (max-width: 640px) {
      .tc-section-card {
        padding: 26px 20px;
        border-radius: var(--tc-radius-md);
      }
    }

    .tc-section-card:hover {
      border-color: rgba(61, 90, 254, 0.25);
    }

    .tc-section-card__header {
      display: flex;
      align-items: center;
      gap: 16px;
      margin-bottom: 20px;
      padding-bottom: 18px;
      border-bottom: 1px solid var(--tc-line-light);
    }

    .tc-section-card__num {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: var(--tc-blue-soft);
      border: 1px solid var(--tc-blue-border);
      color: var(--tc-blue);
      font-family: var(--tc-font-display);
      font-size: 14px;
      font-weight: 700;
      flex-shrink: 0;
    }

    .tc-section-card__title {
      font-family: var(--tc-font-display);
      font-size: clamp(20px, 2.5vw, 24px);
      font-weight: 700;
      color: var(--tc-navy);
      letter-spacing: -0.015em;
      line-height: 1.25;
    }

    .tc-section-card__body {
      font-size: 15.5px;
      line-height: 1.8;
      color: var(--tc-body);
    }

    .tc-section-card__body p {
      margin-bottom: 16px;
    }

    .tc-section-card__body p:last-child {
      margin-bottom: 0;
    }

    .tc-section-card__body a {
      color: var(--tc-blue);
      text-decoration: none;
      font-weight: 500;
      transition: color 0.15s ease;
    }

    .tc-section-card__body a:hover {
      color: var(--tc-blue-hover);
      text-decoration: none;
    }

    /* Subsections / Numbered Sub-lists */
    .tc-subblock {
      margin-top: 18px;
      padding: 16px 20px;
      background: #f8fafc;
      border-radius: 12px;
      border: 1px solid var(--tc-line-light);
    }

    .tc-subblock h4 {
      font-size: 15.5px;
      font-weight: 700;
      color: var(--tc-navy);
      margin-bottom: 8px;
    }

    .tc-subblock p {
      margin: 0;
    }

    .tc-bullet-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-top: 12px;
    }

    .tc-bullet-list li {
      position: relative;
      padding-left: 24px;
      font-size: 15px;
      line-height: 1.6;
      color: var(--tc-body-dark);
    }

    .tc-bullet-list li::before {
      content: "";
      position: absolute;
      left: 6px;
      top: 10px;
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--tc-blue);
    }

    /* ── Quick Contact Boxes in Section 09 ─────────────────────────────────── */
    .tc-contact-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 16px;
      margin-top: 24px;
    }

    .tc-contact-box {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 18px 20px;
      background: #f8fafc;
      border: 1px solid var(--tc-line);
      border-radius: var(--tc-radius-md);
      text-decoration: none;
      color: inherit;
      transition: all 0.2s ease;
    }

    .tc-contact-box:hover {
      background: #ffffff;
      border-color: var(--tc-blue);
      box-shadow: 0 6px 20px rgba(61, 90, 254, 0.08);
      transform: translateY(-2px);
    }

    .tc-contact-box__icon {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      background: var(--tc-blue-soft);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .tc-contact-box__icon svg {
      width: 20px;
      height: 20px;
      stroke: var(--tc-blue);
    }

    .tc-contact-box__info small {
      display: block;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: var(--tc-muted);
      font-weight: 600;
      margin-bottom: 2px;
    }

    .tc-contact-box__info strong {
      font-size: 14.5px;
      color: var(--tc-navy);
      font-weight: 600;
      word-break: break-all;
    }

    /* ── Back to Top Button ────────────────────────────────────────────────── */
    .tc-back-to-top {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      margin: 10px auto 0;
      padding: 12px 24px;
      background: #ffffff;
      border: 1px solid var(--tc-line);
      border-radius: 999px;
      font-size: 13.5px;
      font-weight: 600;
      color: var(--tc-muted);
      cursor: pointer;
      box-shadow: var(--tc-shadow-sm);
      transition: all 0.2s ease;
    }

    .tc-back-to-top:hover {
      color: var(--tc-blue);
      border-color: var(--tc-blue);
      transform: translateY(-2px);
      box-shadow: var(--tc-shadow-md);
    }

    .tc-back-to-top svg {
      width: 14px;
      height: 14px;
      stroke: currentColor;
    }

    @media print {
      .db-header, .tc-sidebar, .ft-footer, .tc-hero::before {
        display: none !important;
      }
      .tc-container {
        grid-template-columns: 1fr !important;
      }
      .tc-section-card {
        box-shadow: none !important;
        border: 1px solid #ccc !important;
        page-break-inside: avoid;
      }
    }
  </style>
  <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php include 'header.php'; ?>

<!-- ── Hero Banner (Privacy Policy Style) ─────────────────────────────────── -->
<header class="tc-hero" role="banner">
  <div class="tc-hero__inner">
    <div class="tc-hero__content">
      <nav class="tc-breadcrumbs" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        <span>Terms and Conditions</span>
      </nav>

     

      <h1 class="tc-hero__title">Terms and Conditions</h1>

      <div class="tc-hero__meta">
        <div class="tc-hero__meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
          </svg>
          <span>Effective Date: <strong>November 2026</strong></span>
        </div>

        <div class="tc-hero__meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
          </svg>
          <span>Read Time: <strong>~3 minutes</strong></span>
        </div>

        <div class="tc-hero__meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
          </svg>
          <span>Applies To: <strong>digibeat.in &amp; all associated services</strong></span>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- ── Main Content Area ─────────────────────────────────────────────────── -->
<main class="tc-body-wrap" id="main-content">
  <div class="tc-container">

    <!-- ── Sticky Navigation Sidebar ──────────────────────────────────────── -->
    <aside class="tc-sidebar" aria-label="Table of contents">
      <div class="tc-toc-card">
        <div class="tc-toc-header">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="8" y1="6" x2="21" y2="6"></line>
            <line x1="8" y1="12" x2="21" y2="12"></line>
            <line x1="8" y1="18" x2="21" y2="18"></line>
            <line x1="3" y1="6" x2="3.01" y2="6"></line>
            <line x1="3" y1="12" x2="3.01" y2="12"></line>
            <line x1="3" y1="18" x2="3.01" y2="18"></line>
          </svg>
          Table of Contents
        </div>
        <ul class="tc-toc-nav" id="tc-toc-nav">
          <li><a href="#acceptance-of-terms" class="tc-toc-link"><span class="tc-toc-num">01</span> Acceptance of Terms</a></li>
          <li><a href="#use-of-website" class="tc-toc-link"><span class="tc-toc-num">02</span> Use of the Website</a></li>
          <li><a href="#intellectual-property" class="tc-toc-link"><span class="tc-toc-num">03</span> Intellectual Property</a></li>
          <li><a href="#privacy-policy" class="tc-toc-link"><span class="tc-toc-num">04</span> Privacy Policy</a></li>
          <li><a href="#third-party-links" class="tc-toc-link"><span class="tc-toc-num">05</span> Links to Third-Party Websites</a></li>
          <li><a href="#disclaimer-warranties" class="tc-toc-link"><span class="tc-toc-num">06</span> Disclaimer of Warranties</a></li>
          <li><a href="#limitation-liability" class="tc-toc-link"><span class="tc-toc-num">07</span> Limitation of Liability</a></li>
          <li><a href="#changes-to-terms" class="tc-toc-link"><span class="tc-toc-num">08</span> Changes to Terms &amp; Conditions</a></li>
          <li><a href="#contact-information" class="tc-toc-link"><span class="tc-toc-num">09</span> Contact Information</a></li>
        </ul>
      </div>

      <div class="tc-contact-card">
        <h4>Need Legal Assistance?</h4>
        <p>If you have any questions regarding these terms, reach our legal and operations team directly:</p>
        <div class="tc-contact-card__items">
          <a href="mailto:hello@digibeat.in" class="tc-contact-card__item">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
              <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
            hello@digibeat.in
          </a>
          <a href="tel:+919526157470" class="tc-contact-card__item">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
            </svg>
            +91 9526157470
          </a>
        </div>
      </div>
    </aside>

    <!-- ── Content Sections ───────────────────────────────────────────────── -->
    <article class="tc-content">

      <!-- 01. Acceptance of Terms -->
      <section class="tc-section-card" id="acceptance-of-terms" aria-labelledby="heading-acceptance">
        <div class="tc-section-card__header">
          <span class="tc-section-card__num">01</span>
          <h2 class="tc-section-card__title" id="heading-acceptance">1. Acceptance of Terms</h2>
        </div>
        <div class="tc-section-card__body">
          <p>By accessing and using our website (<a href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener">digibeat.in</a>), you agree to comply with and be bound by these Terms and Conditions. If you do not agree to these terms, please do not use the Website.</p>
        </div>
      </section>

      <!-- 02. Use of the Website -->
      <section class="tc-section-card" id="use-of-website" aria-labelledby="heading-use-website">
        <div class="tc-section-card__header">
          <span class="tc-section-card__num">02</span>
          <h2 class="tc-section-card__title" id="heading-use-website">2. Use of the Website</h2>
        </div>
        <div class="tc-section-card__body">
          <div class="tc-subblock">
            <h4>2.1. License</h4>
            <p>Digibeat grants you a limited, non-exclusive, and revocable license to access and use the Website for informational and non-commercial purposes.</p>
          </div>

          <div class="tc-subblock" style="margin-top: 14px;">
            <h4>2.2. Prohibited Activities</h4>
            <p>You agree not to engage in any of the following activities:</p>
            <ul class="tc-bullet-list">
              <li>Violating any applicable laws or regulations.</li>
              <li>Attempting to gain unauthorised access to the Website or its servers.</li>
              <li>Using the Website for any illegal or unethical purposes.</li>
              <li>Transmitting harmful code or malware.</li>
            </ul>
          </div>
        </div>
      </section>

      <!-- 03. Intellectual Property -->
      <section class="tc-section-card" id="intellectual-property" aria-labelledby="heading-intellectual-property">
        <div class="tc-section-card__header">
          <span class="tc-section-card__num">03</span>
          <h2 class="tc-section-card__title" id="heading-intellectual-property">3. Intellectual Property</h2>
        </div>
        <div class="tc-section-card__body">
          <div class="tc-subblock">
            <h4>3.1. Copyright</h4>
            <p>All content on the Website, including text, graphics, logos, and software, is the property of Digibeat and is protected by copyright laws.</p>
          </div>

          <div class="tc-subblock" style="margin-top: 14px;">
            <h4>3.2. Trademarks</h4>
            <p>Any trademarks or logos used on the Website are the property of Digibeat or their respective owners.</p>
          </div>
        </div>
      </section>

      <!-- 04. Privacy Policy -->
      <section class="tc-section-card" id="privacy-policy" aria-labelledby="heading-privacy-policy">
        <div class="tc-section-card__header">
          <span class="tc-section-card__num">04</span>
          <h2 class="tc-section-card__title" id="heading-privacy-policy">4. Privacy Policy</h2>
        </div>
        <div class="tc-section-card__body">
          <p>Your use of the Website is also governed by our <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a>.</p>
        </div>
      </section>

      <!-- 05. Links to Third-Party Websites -->
      <section class="tc-section-card" id="third-party-links" aria-labelledby="heading-third-party-links">
        <div class="tc-section-card__header">
          <span class="tc-section-card__num">05</span>
          <h2 class="tc-section-card__title" id="heading-third-party-links">5. Links to Third-Party Websites</h2>
        </div>
        <div class="tc-section-card__body">
          <p>The Website may contain links to third-party websites. Digibeat is not responsible for the content or practices of these websites. You access them at your own risk.</p>
        </div>
      </section>

      <!-- 06. Disclaimer of Warranties -->
      <section class="tc-section-card" id="disclaimer-warranties" aria-labelledby="heading-disclaimer-warranties">
        <div class="tc-section-card__header">
          <span class="tc-section-card__num">06</span>
          <h2 class="tc-section-card__title" id="heading-disclaimer-warranties">6. Disclaimer of Warranties</h2>
        </div>
        <div class="tc-section-card__body">
          <div class="tc-subblock">
            <h4>6.1. "As Is" and "As Available"</h4>
            <p>The Website is provided "as is" and "as available" without warranties of any kind, including, but not limited to, the implied warranties of merchantability, fitness for a particular purpose, or non-infringement.</p>
          </div>

          <div class="tc-subblock" style="margin-top: 14px;">
            <h4>6.2. Accuracy &amp; Completeness</h4>
            <p>Digibeat does not guarantee the accuracy, completeness, or reliability of any information on the Website.</p>
          </div>
        </div>
      </section>

      <!-- 07. Limitation of Liability -->
      <section class="tc-section-card" id="limitation-liability" aria-labelledby="heading-limitation-liability">
        <div class="tc-section-card__header">
          <span class="tc-section-card__num">07</span>
          <h2 class="tc-section-card__title" id="heading-limitation-liability">7. Limitation of Liability</h2>
        </div>
        <div class="tc-section-card__body">
          <p>In no event shall Digibeat be liable for any direct, indirect, special, incidental, or consequential damages arising out of or in connection with your use or inability to use the Website.</p>
        </div>
      </section>

      <!-- 08. Changes to Terms and Conditions -->
      <section class="tc-section-card" id="changes-to-terms" aria-labelledby="heading-changes-terms">
        <div class="tc-section-card__header">
          <span class="tc-section-card__num">08</span>
          <h2 class="tc-section-card__title" id="heading-changes-terms">8. Changes to Terms and Conditions</h2>
        </div>
        <div class="tc-section-card__body">
          <p>Digibeat reserves the right to modify these Terms and Conditions at any time. It is your responsibility to check for updates periodically.</p>
        </div>
      </section>

      <!-- 09. Contact Information -->
      <section class="tc-section-card" id="contact-information" aria-labelledby="heading-contact-info">
        <div class="tc-section-card__header">
          <span class="tc-section-card__num">09</span>
          <h2 class="tc-section-card__title" id="heading-contact-info">9. Contact Information</h2>
        </div>
        <div class="tc-section-card__body">
          <p>If you have any questions or concerns about these Terms and Conditions, please contact us at <a href="mailto:hello@digibeat.in">hello@digibeat.in</a>.</p>

          <div class="tc-contact-grid">
            <a href="mailto:hello@digibeat.in" class="tc-contact-box">
              <div class="tc-contact-box__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                  <polyline points="22,6 12,13 2,6"></polyline>
                </svg>
              </div>
              <div class="tc-contact-box__info">
                <small>Email Inquiries</small>
                <strong>hello@digibeat.in</strong>
              </div>
            </a>

            <a href="<?php echo esc_url(home_url('/')); ?>" class="tc-contact-box">
              <div class="tc-contact-box__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"></circle>
                  <line x1="2" y1="12" x2="22" y2="12"></line>
                  <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                </svg>
              </div>
              <div class="tc-contact-box__info">
                <small>Official Website</small>
                <strong>digibeat.in</strong>
              </div>
            </a>

            <a href="tel:+919526157470" class="tc-contact-box">
              <div class="tc-contact-box__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
              </div>
              <div class="tc-contact-box__info">
                <small>Phone Support</small>
                <strong>+91 9526157470</strong>
              </div>
            </a>
          </div>
        </div>
      </section>

      <button type="button" class="tc-back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'});">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="12" y1="19" x2="12" y2="5"></line>
          <polyline points="5 12 12 5 19 12"></polyline>
        </svg>
        Back to top
      </button>

    </article>

  </div>
</main>

<script>
(function() {
  // Intersection Observer for highlighting current active section in TOC
  const sections = document.querySelectorAll('.tc-section-card');
  const tocLinks = document.querySelectorAll('.tc-toc-link');

  if (!sections.length || !tocLinks.length) return;

  const observerOptions = {
    root: null,
    rootMargin: '-120px 0px -60% 0px',
    threshold: 0
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const id = entry.target.getAttribute('id');
        tocLinks.forEach(link => {
          if (link.getAttribute('href') === '#' + id) {
            link.classList.add('is-active');
          } else {
            link.classList.remove('is-active');
          }
        });
      }
    });
  }, observerOptions);

  sections.forEach(section => observer.observe(section));
})();
</script>

<?php include 'footer.php'; ?>

