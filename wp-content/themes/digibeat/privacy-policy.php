<?php
/**
 * Template Name: Privacy Policy
 *
 * Privacy & Cookie Policy — Digibeat Online Solutions
 */
$active_page = 'privacy-policy';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if (!current_theme_supports('title-tag')): ?>
  <title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : 'Privacy &amp; Cookie Policy — Digibeat Online Solutions'; ?></title>
  <?php endif; ?>
  <meta name="description" content="Read our Privacy & Cookie Policy to understand how Digibeat collects, uses, and safeguards your personal information and cookie preferences.">
  <link rel="canonical" href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* ── CSS Reset & Design Tokens ────────────────────────────────────────── */
    :root {
      --pp-bg: #ffffff;
      --pp-bg-subtle: #f8fafc;
      --pp-bg-card: #ffffff;
      --pp-navy: #0B1437;
      --pp-navy-dark: #070d24;
      --pp-blue: #3d5afe;
      --pp-blue-hover: #2a45e6;
      --pp-blue-soft: rgba(61, 90, 254, 0.08);
      --pp-blue-border: rgba(61, 90, 254, 0.16);
      --pp-accent-green: #00c853;
      --pp-body: #475467;
      --pp-body-dark: #1d2939;
      --pp-muted: #667085;
      --pp-line: #e2e8f0;
      --pp-line-light: #f1f5f9;
      --pp-radius-lg: 20px;
      --pp-radius-md: 14px;
      --pp-radius-sm: 8px;
      --pp-shadow-sm: 0 1px 3px rgba(11, 20, 55, 0.04);
      --pp-shadow-md: 0 8px 30px rgba(11, 20, 55, 0.06);
      --pp-shadow-card: 0 12px 36px -8px rgba(11, 20, 55, 0.08);
      --pp-font-sans: Inter, "Segoe UI", sans-serif;
      --pp-font-display: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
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

    body {
      background: #ffffff;
      color: var(--pp-body);
      font-family: Inter, "Segoe UI", sans-serif;
      font-size: 16px;
      line-height: 1.75;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    h1, h2, h3, h4, h5, h6 {
      font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif !important;
    }

    /* ── Hero Section ─────────────────────────────────────────────────────── */
    .pp-hero {
      position: relative;
      background: radial-gradient(circle at 85% 15%, rgba(61, 90, 254, 0.12) 0%, transparent 50%),
                  radial-gradient(circle at 10% 90%, rgba(0, 200, 83, 0.07) 0%, transparent 40%),
                  linear-gradient(180deg, #070d24 0%, #0B1437 100%);
      color: #ffffff;
      padding: 70px 24px 60px;
      overflow: hidden;
    }

    .pp-hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
      background-size: 28px 28px;
      pointer-events: none;
      opacity: 0.6;
    }

    .pp-hero__inner {
      position: relative;
      z-index: 2;
      max-width: 1680px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 290px 1fr;
      gap: 48px;
      align-items: start;
    }

    .pp-hero__content {
      grid-column: 2;
      min-width: 0;
    }

    .pp-breadcrumbs {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 24px;
    }

    .pp-breadcrumbs a {
      color: rgba(255, 255, 255, 0.75);
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .pp-breadcrumbs a:hover {
      color: #ffffff;
    }

    .pp-breadcrumbs svg {
      width: 12px;
      height: 12px;
      stroke: currentColor;
      opacity: 0.5;
    }

    .pp-hero__badge {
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

    .pp-hero__badge svg {
      width: 14px;
      height: 14px;
      stroke: currentColor;
    }

    .pp-hero__title {
      font-family: var(--pp-font-display);
      font-size: clamp(32px, 4.5vw, 54px);
      font-weight: 700;
      line-height: 1.15;
      letter-spacing: -0.025em;
      color: #ffffff;
      margin-bottom: 24px;
      max-width: none;
    }

    .pp-hero__meta {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 16px 28px;
      font-size: 13.5px;
      color: rgba(255, 255, 255, 0.8);
      padding-top: 8px;
      border-top: 1px solid rgba(255, 255, 255, 0.12);
    }

    .pp-hero__meta-item {
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .pp-hero__meta-item svg {
      width: 16px;
      height: 16px;
      stroke: #7994ff;
      flex-shrink: 0;
    }

    .pp-hero__meta-item strong {
      color: #ffffff;
      font-weight: 600;
    }

    /* ── Main Layout (Content + Sticky Sidebar) ────────────────────────────── */
    .pp-body-wrap {
      background: var(--pp-bg-subtle);
      padding: 60px 48px 100px;
    }

    .pp-container {
      max-width: 1680px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 290px 1fr;
      gap: 48px;
      align-items: start;
    }

    @media (max-width: 1120px) {
      .pp-hero {
        padding: 50px 24px 40px;
      }
      .pp-hero__inner {
        display: block;
      }
      .pp-hero__content {
        grid-column: 1;
      }
      .pp-body-wrap {
        padding: 40px 20px 70px;
      }
      .pp-container {
        grid-template-columns: 1fr;
        gap: 32px;
      }
    }

    /* ── Sticky Sidebar ───────────────────────────────────────────────────── */
    .pp-sidebar {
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
      .pp-sidebar {
        position: relative;
        top: 0;
        max-height: none;
        overflow-y: visible;
        padding-right: 0;
      }
    }

    .pp-toc-card {
      background: #ffffff;
      border: 1px solid var(--pp-line);
      border-radius: var(--pp-radius-md);
      padding: 24px;
      box-shadow: var(--pp-shadow-sm);
    }

    .pp-toc-header {
      display: flex;
      align-items: center;
      gap: 10px;
      font-family: var(--pp-font-display);
      font-size: 15px;
      font-weight: 700;
      color: var(--pp-navy);
      text-transform: uppercase;
      letter-spacing: 0.05em;
      margin-bottom: 16px;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--pp-line);
    }

    .pp-toc-header svg {
      width: 18px;
      height: 18px;
      stroke: var(--pp-blue);
    }

    .pp-toc-nav {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .pp-toc-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px 12px;
      font-size: 13.5px;
      font-weight: 500;
      color: var(--pp-muted);
      text-decoration: none;
      border-radius: var(--pp-radius-sm);
      transition: all 0.2s ease;
      line-height: 1.4;
    }

    .pp-toc-num {
      font-family: var(--pp-font-display);
      font-size: 11px;
      font-weight: 600;
      color: #94a3b8;
      width: 18px;
      flex-shrink: 0;
      transition: color 0.2s ease;
    }

    .pp-toc-link:hover {
      color: var(--pp-blue);
      background: var(--pp-blue-soft);
    }

    .pp-toc-link:hover .pp-toc-num {
      color: var(--pp-blue);
    }

    .pp-toc-link.is-active {
      color: var(--pp-blue);
      background: var(--pp-blue-soft);
      font-weight: 600;
    }

    .pp-toc-link.is-active .pp-toc-num {
      color: var(--pp-blue);
    }

    /* ── Quick Contact Card in Sidebar ───────────────────────────────────── */
    .pp-contact-card {
      background: linear-gradient(135deg, #070d24 0%, #0f1d4a 100%);
      border-radius: var(--pp-radius-md);
      padding: 24px;
      color: #ffffff;
      box-shadow: var(--pp-shadow-md);
      border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .pp-contact-card h4 {
      font-family: var(--pp-font-display);
      font-size: 16px;
      font-weight: 700;
      margin-bottom: 8px;
      color: #ffffff;
    }

    .pp-contact-card p {
      font-size: 13px;
      line-height: 1.6;
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 18px;
    }

    .pp-contact-card__items {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .pp-contact-card__item {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 12.5px;
      color: rgba(255, 255, 255, 0.9);
      text-decoration: none;
      padding: 8px 12px;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: var(--pp-radius-sm);
      transition: all 0.2s ease;
      word-break: break-all;
    }

    .pp-contact-card__item:hover {
      background: rgba(255, 255, 255, 0.12);
      border-color: rgba(255, 255, 255, 0.2);
      color: #ffffff;
    }

    .pp-contact-card__item svg {
      width: 15px;
      height: 15px;
      stroke: #7994ff;
      flex-shrink: 0;
    }

    /* ── Content Articles & Sections ─────────────────────────────────────── */
    .pp-content {
      grid-column: 2;
      display: flex;
      flex-direction: column;
      gap: 32px;
      min-width: 0;
    }

    @media (max-width: 1120px) {
      .pp-content {
        grid-column: 1;
      }
    }

    .pp-section-card {
      background: #ffffff;
      border: 1px solid var(--pp-line);
      border-radius: var(--pp-radius-lg);
      padding: 42px 48px;
      box-shadow: var(--pp-shadow-card);
      scroll-margin-top: 110px;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    @media (max-width: 640px) {
      .pp-section-card {
        padding: 26px 20px;
        border-radius: var(--pp-radius-md);
      }
    }

    .pp-section-card:hover {
      border-color: rgba(61, 90, 254, 0.25);
    }

    .pp-section-card__header {
      display: flex;
      align-items: center;
      gap: 16px;
      margin-bottom: 20px;
      padding-bottom: 18px;
      border-bottom: 1px solid var(--pp-line-light);
    }

    .pp-section-card__num {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: var(--pp-blue-soft);
      border: 1px solid var(--pp-blue-border);
      color: var(--pp-blue);
      font-family: var(--pp-font-display);
      font-size: 14px;
      font-weight: 700;
      flex-shrink: 0;
    }

    .pp-section-card__title {
      font-family: var(--pp-font-display);
      font-size: clamp(20px, 2.5vw, 24px);
      font-weight: 700;
      color: var(--pp-navy);
      letter-spacing: -0.015em;
      line-height: 1.25;
    }

    .pp-section-card__body {
      font-size: 15.5px;
      line-height: 1.8;
      color: var(--pp-body);
    }

    .pp-section-card__body p {
      margin-bottom: 16px;
    }

    .pp-section-card__body p:last-child {
      margin-bottom: 0;
    }

    /* ── Special Highlights in Sections ──────────────────────────────────── */
    .pp-feature-chips {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 20px;
      padding-top: 18px;
      border-top: 1px dashed var(--pp-line);
    }

    .pp-chip {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 12.5px;
      font-weight: 500;
      background: #f1f5f9;
      color: #334155;
      border: 1px solid #e2e8f0;
    }

    .pp-chip svg {
      width: 14px;
      height: 14px;
      stroke: var(--pp-blue);
      flex-shrink: 0;
    }

    .pp-callout {
      margin-top: 22px;
      padding: 18px 22px;
      border-radius: var(--pp-radius-md);
      background: #f8faff;
      border-left: 4px solid var(--pp-blue);
      display: flex;
      align-items: flex-start;
      gap: 14px;
      font-size: 14px;
      line-height: 1.6;
      color: #1e293b;
    }

    .pp-callout svg {
      width: 20px;
      height: 20px;
      stroke: var(--pp-blue);
      flex-shrink: 0;
      margin-top: 2px;
    }

    /* ── Contact Details Interactive Grid ────────────────────────────────── */
    .pp-contact-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 16px;
      margin-top: 24px;
    }

    .pp-contact-box {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 18px 20px;
      border-radius: var(--pp-radius-md);
      background: #f8fafc;
      border: 1px solid var(--pp-line);
      text-decoration: none;
      color: inherit;
      transition: all 0.2s ease;
    }

    .pp-contact-box:hover {
      background: #ffffff;
      border-color: var(--pp-blue);
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(61, 90, 254, 0.1);
    }

    .pp-contact-box__icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      background: var(--pp-blue-soft);
      border: 1px solid var(--pp-blue-border);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--pp-blue);
      flex-shrink: 0;
    }

    .pp-contact-box__icon svg {
      width: 20px;
      height: 20px;
      stroke: currentColor;
    }

    .pp-contact-box__info small {
      display: block;
      font-size: 11.5px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: var(--pp-muted);
      margin-bottom: 2px;
    }

    .pp-contact-box__info strong {
      display: block;
      font-size: 14.5px;
      color: var(--pp-navy);
      font-weight: 600;
    }

    /* ── Footer Navigation / Top Button ──────────────────────────────────── */
    .pp-back-to-top {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      font-weight: 600;
      color: var(--pp-blue);
      background: #ffffff;
      border: 1px solid var(--pp-line);
      border-radius: 999px;
      padding: 8px 18px;
      text-decoration: none;
      cursor: pointer;
      box-shadow: var(--pp-shadow-sm);
      transition: all 0.2s ease;
      margin-top: 12px;
      align-self: flex-start;
    }

    .pp-back-to-top:hover {
      background: var(--pp-blue-soft);
      border-color: var(--pp-blue-border);
      transform: translateY(-1px);
    }

    .pp-back-to-top svg {
      width: 14px;
      height: 14px;
      stroke: currentColor;
    }

    /* Print styling */
    @media print {
      .db-header, .pp-sidebar, .ft-footer, .pp-hero::before {
        display: none !important;
      }
      .pp-container {
        grid-template-columns: 1fr !important;
      }
      .pp-section-card {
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

<!-- ── Hero Banner ───────────────────────────────────────────────────────── -->
<header class="pp-hero" role="banner">
  <div class="pp-hero__inner">
    <div class="pp-hero__content">
      <nav class="pp-breadcrumbs" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        <span>Privacy &amp; Cookie Policy</span>
      </nav>

      <div class="pp-hero__badge">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
        </svg>
        Legal &amp; Data Transparency
      </div>

      <h1 class="pp-hero__title">Privacy &amp; Cookie Policy</h1>

      <div class="pp-hero__meta">
        <div class="pp-hero__meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
          </svg>
          <span>Last Updated: <strong>7 September 2026</strong></span>
        </div>

        <div class="pp-hero__meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
          </svg>
          <span>Estimated Read Time: <strong>~4 minutes</strong></span>
        </div>

        <div class="pp-hero__meta-item">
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
<main class="pp-body-wrap" id="main-content">
  <div class="pp-container">

    <!-- ── Sticky Navigation Sidebar ──────────────────────────────────────── -->
    <aside class="pp-sidebar" aria-label="Table of contents and support">
      <div class="pp-toc-card">
        <div class="pp-toc-header">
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
        <ul class="pp-toc-nav" id="pp-toc-nav">
          <li><a href="#introduction" class="pp-toc-link"><span class="pp-toc-num">01</span> Introduction</a></li>
          <li><a href="#information-we-collect" class="pp-toc-link"><span class="pp-toc-num">02</span> Information We Collect</a></li>
          <li><a href="#how-we-use" class="pp-toc-link"><span class="pp-toc-num">03</span> How We Use Information</a></li>
          <li><a href="#cookies-tracking" class="pp-toc-link"><span class="pp-toc-num">04</span> Cookies &amp; Tracking</a></li>
          <li><a href="#data-security" class="pp-toc-link"><span class="pp-toc-num">05</span> Data Security</a></li>
          <li><a href="#recaptcha" class="pp-toc-link"><span class="pp-toc-num">06</span> Google reCAPTCHA</a></li>
          <li><a href="#sharing-information" class="pp-toc-link"><span class="pp-toc-num">07</span> Sharing Information</a></li>
          <li><a href="#policy-changes" class="pp-toc-link"><span class="pp-toc-num">08</span> Policy Changes</a></li>
          <li><a href="#contact-us" class="pp-toc-link"><span class="pp-toc-num">09</span> Contact Us</a></li>
        </ul>
      </div>

      <!-- Quick Contact Box in Sidebar -->
      <div class="pp-contact-card">
        <h4>Questions Regarding Privacy?</h4>
        <p>Our team is available to assist with any data protection or privacy questions.</p>
        <div class="pp-contact-card__items">
          <a href="mailto:hello@digibeat.com" class="pp-contact-card__item">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
              <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
            <span>hello@digibeat.com</span>
          </a>
          <a href="tel:+919526157470" class="pp-contact-card__item">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
            </svg>
            <span>+91 9526157470</span>
          </a>
        </div>
      </div>
    </aside>

    <!-- ── Content Articles ──────────────────────────────────────────────── -->
    <article class="pp-content">

      <!-- 01 Introduction -->
      <section class="pp-section-card" id="introduction" aria-labelledby="heading-introduction">
        <div class="pp-section-card__header">
          <span class="pp-section-card__num">01</span>
          <h2 class="pp-section-card__title" id="heading-introduction">Introduction</h2>
        </div>
        <div class="pp-section-card__body">
          <p>
            Welcome to digibeat.in. We value your privacy and are committed to protecting the personal information you share with us. This Privacy &amp; Cookie Policy explains how we collect, use, store, and protect your information when you visit our website, interact with our services, or communicate with us. By accessing our website and using our services, you agree to the practices described in this policy.
          </p>
        </div>
      </section>

      <!-- 02 Information We Collect -->
      <section class="pp-section-card" id="information-we-collect" aria-labelledby="heading-information-we-collect">
        <div class="pp-section-card__header">
          <span class="pp-section-card__num">02</span>
          <h2 class="pp-section-card__title" id="heading-information-we-collect">Information We Collect</h2>
        </div>
        <div class="pp-section-card__body">
          <p>
            When you interact with digibeat.in, we may collect certain personal and non-personal information. This may include details such as your name, email address, phone number, company name, and any information you voluntarily provide through contact forms, consultation requests, newsletters, or other communication channels. We may also automatically collect information about your visit, including your IP address, browser type, device information, operating system, pages viewed, referral sources, and other usage data. This information helps us understand how visitors use our website and enables us to improve our services and user experience.
          </p>
          <div class="pp-feature-chips">
            <span class="pp-chip">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
              Contact Details (Name, Email, Phone)
            </span>
            <span class="pp-chip">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
              Company &amp; Consultation Requests
            </span>
            <span class="pp-chip">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
              Device &amp; Usage Analytics
            </span>
          </div>
        </div>
      </section>

      <!-- 03 How We Use Your Information -->
      <section class="pp-section-card" id="how-we-use" aria-labelledby="heading-how-we-use">
        <div class="pp-section-card__header">
          <span class="pp-section-card__num">03</span>
          <h2 class="pp-section-card__title" id="heading-how-we-use">How We Use Your Information</h2>
        </div>
        <div class="pp-section-card__body">
          <p>
            The information we collect is used to provide and improve our services, respond to inquiries, process requests, and deliver customer support. We may use your information to communicate with you regarding our products, services, updates, industry insights, promotional offers, and company announcements. In addition, we may analyze website usage and visitor behavior to enhance website functionality, optimize performance, and develop new solutions that better meet the needs of our clients. We may also use your information to comply with legal obligations and protect the security and integrity of our business operations.
          </p>
        </div>
      </section>

      <!-- 04 Cookies and Tracking Technologies -->
      <section class="pp-section-card" id="cookies-tracking" aria-labelledby="heading-cookies-tracking">
        <div class="pp-section-card__header">
          <span class="pp-section-card__num">04</span>
          <h2 class="pp-section-card__title" id="heading-cookies-tracking">Cookies and Tracking Technologies</h2>
        </div>
        <div class="pp-section-card__body">
          <p>
            Our website uses cookies and similar tracking technologies to improve website performance and enhance user experience. Cookies help us understand visitor preferences, analyze website traffic, remember user settings, and provide relevant content. These technologies allow us to better understand how users interact with our website and help us improve its functionality. You may choose to disable cookies through your browser settings; however, doing so may affect certain features and functionality of the website.
          </p>
          <div class="pp-callout">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <line x1="12" y1="16" x2="12" y2="12"></line>
              <line x1="12" y1="8" x2="12.01" y2="8"></line>
            </svg>
            <div>
              <strong>Managing Cookies:</strong> You can manage or disable cookie preferences at any time via your browser settings. Note that disabling essential cookies may impact specific interactive components of the website.
            </div>
          </div>
        </div>
      </section>

      <!-- 05 Data Security -->
      <section class="pp-section-card" id="data-security" aria-labelledby="heading-data-security">
        <div class="pp-section-card__header">
          <span class="pp-section-card__num">05</span>
          <h2 class="pp-section-card__title" id="heading-data-security">Data Security</h2>
        </div>
        <div class="pp-section-card__body">
          <p>
            We take appropriate technical and organizational measures to protect your personal information from unauthorized access, misuse, disclosure, alteration, or destruction. We continuously review and update our security practices to ensure the safety of the information entrusted to us. While we strive to use commercially acceptable means to protect your data, no method of transmission over the internet or electronic storage can be guaranteed to be completely secure. Therefore, we cannot guarantee absolute security of your information.
          </p>
        </div>
      </section>

      <!-- 06 Use of Google reCAPTCHA -->
      <section class="pp-section-card" id="recaptcha" aria-labelledby="heading-recaptcha">
        <div class="pp-section-card__header">
          <span class="pp-section-card__num">06</span>
          <h2 class="pp-section-card__title" id="heading-recaptcha">Use of Google reCAPTCHA</h2>
        </div>
        <div class="pp-section-card__body">
          <p>
            Our website uses Google reCAPTCHA, a service provided by Google LLC, to protect our forms and online services from spam, abuse, and automated attacks. Google reCAPTCHA may collect information such as your IP address, browser characteristics, device information, and user interactions to determine whether a visitor is a human user or an automated program. By using our website, you acknowledge that this information may be processed by Google in accordance with Google's Privacy Policy and Terms of Service. The use of Google reCAPTCHA helps us maintain the security and reliability of our website and services.
          </p>
        </div>
      </section>

      <!-- 07 Sharing Your Information -->
      <section class="pp-section-card" id="sharing-information" aria-labelledby="heading-sharing-information">
        <div class="pp-section-card__header">
          <span class="pp-section-card__num">07</span>
          <h2 class="pp-section-card__title" id="heading-sharing-information">Sharing Your Information</h2>
        </div>
        <div class="pp-section-card__body">
          <p>
            digibeat.in does not sell, rent, or trade your personal information to third parties. We may share information with trusted service providers and business partners who assist us in operating our website, delivering services, conducting analytics, or supporting our business operations. These parties are required to maintain the confidentiality and security of the information they receive. We may also disclose information when required by law, legal process, regulatory authorities, or when necessary to protect our rights, property, customers, or business interests.
          </p>
        </div>
      </section>

      <!-- 08 Changes to This Privacy Policy -->
      <section class="pp-section-card" id="policy-changes" aria-labelledby="heading-policy-changes">
        <div class="pp-section-card__header">
          <span class="pp-section-card__num">08</span>
          <h2 class="pp-section-card__title" id="heading-policy-changes">Changes to This Privacy Policy</h2>
        </div>
        <div class="pp-section-card__body">
          <p>
            We may update this Privacy &amp; Cookie Policy from time to time to reflect changes in our business practices, technologies, legal requirements, or service offerings. Any updates will be posted on this page along with the revised effective date. We encourage visitors to review this policy periodically to stay informed about how we collect, use, and protect personal information.
          </p>
        </div>
      </section>

      <!-- 09 Contact Us -->
      <section class="pp-section-card" id="contact-us" aria-labelledby="heading-contact-us">
        <div class="pp-section-card__header">
          <span class="pp-section-card__num">09</span>
          <h2 class="pp-section-card__title" id="heading-contact-us">Contact Us</h2>
        </div>
        <div class="pp-section-card__body">
          <p>
            If you have any questions, concerns, or requests regarding this Privacy &amp; Cookie Policy or the handling of your personal information, please contact us at hello@digibeat.com or call us at +91 9526157470. We will make reasonable efforts to respond to your inquiries in a timely manner.
          </p>

          <div class="pp-contact-grid">
            <a href="mailto:hello@digibeat.com" class="pp-contact-box">
              <div class="pp-contact-box__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                  <polyline points="22,6 12,13 2,6"></polyline>
                </svg>
              </div>
              <div class="pp-contact-box__info">
                <small>Email Inquiries</small>
                <strong>hello@digibeat.com</strong>
              </div>
            </a>

            <a href="tel:+919526157470" class="pp-contact-box">
              <div class="pp-contact-box__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
              </div>
              <div class="pp-contact-box__info">
                <small>Phone Support</small>
                <strong>+91 9526157470</strong>
              </div>
            </a>
          </div>
        </div>
      </section>

      <button type="button" class="pp-back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'});">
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
  const sections = document.querySelectorAll('.pp-section-card');
  const tocLinks = document.querySelectorAll('.pp-toc-link');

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
