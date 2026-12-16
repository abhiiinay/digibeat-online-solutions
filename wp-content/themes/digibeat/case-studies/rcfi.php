<?php
/**
 * Template Name: Case Study - Relief and Charitable Foundation of India (RCFI)
 * Slug: rcfi
 * URL: /case-studies/rcfi/
 */
$active_page = 'case-studies';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!current_theme_supports('title-tag')): ?>
<title><?php echo function_exists("wp_get_document_title") ? wp_get_document_title() : "RCFI: from Excel sheets to one system for 10,000+ charity applications a year — Case Study | Digibeat"; ?></title>
<?php endif; ?>
<?php if (!defined('RANK_MATH_VERSION') && !defined('WPSEO_VERSION')): ?>
<meta name="description" content="Discover how Digibeat built a web-based ERP for the Relief and Charitable Foundation of India (RCFI) to manage 10,000+ charity applications, orphan care, and donor funds.">
<link rel="canonical" href="<?php echo esc_url(home_url('/case-studies/rcfi/')); ?>">
<meta property="og:title" content="RCFI: from Excel sheets to one system for 10,000+ charity applications a year — Case Study | Digibeat">
<meta property="og:description" content="Discover how Digibeat built a web-based ERP for the Relief and Charitable Foundation of India (RCFI) to manage 10,000+ charity applications, orphan care, and donor funds.">
<meta property="og:image" content="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/rcfi/rcfi.webp'); ?>">
<meta property="og:url" content="<?php echo esc_url(home_url('/case-studies/rcfi/')); ?>">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="preload" as="image" href="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/rcfi.webp" media="(min-width: 768px)">
<link rel="preload" as="image" href="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/rcfi-mobile.webp" media="(max-width: 767px)">
<script>if ('IntersectionObserver' in window) document.documentElement.classList.add('csd-js');</script>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/case-studies/case-study.css">
<link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
<?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?><div id="cs-header-wrap"><?php include get_template_directory() . '/header.php'; ?></div>
<div class="csd-progress" aria-hidden="true"><span id="csd-progress"></span></div>

<!-- ============ HERO ============ -->
<section class="csd-hero" style="--focus: center center; --focus-m: center center;">
  <picture class="csd-hero__media" id="csd-hero-media">
    <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/rcfi-mobile.webp">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/rcfi-hero.webp" alt="RCFI ERP Preview" fetchpriority="high">
  </picture>
  <div class="csd-hero__shade"></div>

  <div class="csd-wrap csd-hero__inner">
    <h1>RCFI: from Excel sheets to one system for 10,000+ charity applications a year</h1>
    <div class="csd-hero__actions">
      <a href="#story" class="csd-btn csd-btn--glass">Read the case study <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg></a>
    </div>
  </div>
</section>

<main class="csd-body" id="story">

  <!-- Mobile: sticky section chips -->
  <nav class="csd-mnav" aria-label="Case study sections">
    <div class="csd-mnav__track">
      <a href="#overview" data-sec="overview">About the project</a>
      <a href="#facts" data-sec="facts">Project facts</a>
      <a href="#client" data-sec="client">The client</a>
      <a href="#problem" data-sec="problem">The problem</a>
      <a href="#solution" data-sec="solution">What we built</a>
      <a href="#security" data-sec="security">Keeping sensitive data safe</a>
      <a href="#results" data-sec="results">The results</a>
      <a href="#challenges" data-sec="challenges">What was hard</a>
      <a href="#testimonial" data-sec="testimonial">What RCFI says</a>
      <a href="#tech" data-sec="tech">Built with</a>
      <a href="#gallery" data-sec="gallery">Gallery</a>
    </div>
  </nav>

  <div class="csd-wrap csd-layout">

    <!-- Sidebar -->
    <aside class="csd-side">
      <div class="csd-side__card">
        <div class="csd-side__thumb"><img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/logo.webp" alt="RCFI" loading="lazy"></div>
        <dl>
          <div><dt>Client</dt><dd>Relief and Charitable Foundation of India (RCFI)</dd></div>
          <div><dt>Office</dt><dd>Karanthur, Kozhikode</dd></div>
          <div><dt>Type</dt><dd>Custom web application (ERP)</dd></div>
          <div><dt>Since</dt><dd>2024</dd></div>
        </dl>
      </div>
      <nav class="csd-toc" aria-label="On this page">
        <a href="#overview" data-sec="overview"><span>01</span>About the project</a>
        <a href="#facts" data-sec="facts"><span>02</span>Project facts</a>
        <a href="#client" data-sec="client"><span>03</span>The client</a>
        <a href="#problem" data-sec="problem"><span>04</span>The problem</a>
        <a href="#solution" data-sec="solution"><span>05</span>What we built</a>
        <a href="#security" data-sec="security"><span>06</span>Keeping sensitive data safe</a>
        <a href="#results" data-sec="results"><span>07</span>The results</a>
        <a href="#challenges" data-sec="challenges"><span>08</span>What was hard</a>
        <a href="#testimonial" data-sec="testimonial"><span>09</span>What RCFI says</a>
        <a href="#tech" data-sec="tech"><span>10</span>Built with</a>
        <a href="#gallery" data-sec="gallery"><span>11</span>Inside the system</a>
      </nav>
    </aside>

    <!-- Article -->
    <div class="csd-article">

      <!-- 1. About the project & Result strip -->
      <section class="csd-sec csd-reveal" id="overview">
        <p class="csd-eyebrow"><b>01</b>About the project</p>
        <h2 class="csd-h2">About the project</h2>
        <p class="csd-lead">The Relief and Charitable Foundation of India (RCFI) receives thousands of requests for help every year, from orphan education to new wells and livelihood support, and funds them through donors in India and the Gulf. Until 2024, every application, donor and rupee was tracked in Excel. Digibeat built RCFI a web-based ERP that now runs the whole operation: applications, donors, fund allocation, reporting, orphan care and staff management.</p>
        <div class="csd-stats is-4" style="margin-top: 36px;">
          <div class="csd-stat">
            <div class="csd-stat__v" data-count="10000" data-suffix="+">10,000+</div>
            <div class="csd-stat__l">applications managed each year</div>
          </div>
          <div class="csd-stat">
            <div class="csd-stat__v" data-count="8000" data-suffix="+">8,000+</div>
            <div class="csd-stat__l">orphan records</div>
          </div>
          <div class="csd-stat">
            <div class="csd-stat__v" data-count="100" data-suffix="+">100+</div>
            <div class="csd-stat__l">projects and 100+ staff each year</div>
          </div>
          <div class="csd-stat">
            <div class="csd-stat__v">₹100+ crore</div>
            <div class="csd-stat__l">in project funds tracked each year</div>
          </div>
        </div>
      </section>

      <!-- 2. Project facts -->
      <section class="csd-sec csd-facts-sec csd-reveal" id="facts">
        <style>
          #facts .csd-facts-grid {
            display: grid !important;
            grid-template-columns: repeat(12, minmax(0, 1fr)) !important;
            gap: 16px !important;
          }
          #facts .csd-facts-grid__item--client { grid-column: span 8 !important; }
          #facts .csd-facts-grid__item--since  { grid-column: span 4 !important; }
          #facts .csd-facts-item--about        { grid-column: span 12 !important; }
          #facts .csd-facts-item--office       { grid-column: span 6 !important; }
          #facts .csd-facts-item--type         { grid-column: span 6 !important; }
          #facts .csd-facts-item--built        { grid-column: span 7 !important; }
          #facts .csd-facts-item--tech         { grid-column: span 5 !important; }
          #facts .csd-facts-tags--tech li {
            background: #F5F7FC !important;
            border: 1px solid #E2E8F0 !important;
            color: #0F172A !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            transition: background .2s ease, border-color .2s ease;
          }
          #facts .csd-facts-tags--tech li:hover {
            background: #EEF2FF !important;
            border-color: #CBD5E1 !important;
          }
          @media (max-width: 900px) {
            #facts .csd-facts-grid {
              grid-template-columns: 1fr !important;
            }
            #facts .csd-facts-grid .csd-facts-grid__item {
              grid-column: 1 / -1 !important;
            }
          }
        </style>
        <p class="csd-eyebrow"><b>02</b>Facts</p>
        <h2 class="csd-h2">Project facts</h2>

        <div class="csd-facts-grid">
          <div class="csd-facts-grid__item csd-facts-grid__item--client" style="grid-column: span 8;">
            <span class="csd-facts-grid__label">Client</span>
            <div class="csd-facts-grid__val">Relief and Charitable Foundation of India (RCFI)</div>
          </div>

          <div class="csd-facts-grid__item csd-facts-grid__item--since" style="grid-column: span 4;">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="m9 16 2 2 4-4"/></svg></i>Working together since</span>
            <div class="csd-facts-grid__val"><span class="csd-facts-pill">2024</span></div>
          </div>

          <div class="csd-facts-grid__item csd-facts-item--about csd-facts-grid__item--full csd-facts-grid__item--row" style="grid-column: span 12;">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M10 21v-5h4v5"/><path d="M12 8v4M10 10h4"/></svg></i>About RCFI</span>
            <div class="csd-facts-grid__val csd-facts-grid__val--text">Non-denominational charity founded in 2000, ISO 9001:2015 certified, working in 23 states and 4 Union Territories</div>
          </div>

          <div class="csd-facts-grid__item csd-facts-item--office csd-facts-grid__item--full csd-facts-grid__item--row" style="grid-column: span 6;">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="11" r="3"/><path d="M17.6 16.6A8 8 0 1 0 6.4 16.6L12 22l5.6-5.4z"/></svg></i>Office</span>
            <div class="csd-facts-grid__val csd-facts-grid__val--text">Karanthur, Kozhikode</div>
          </div>

          <div class="csd-facts-grid__item csd-facts-item--type csd-facts-grid__item--full csd-facts-grid__item--row" style="grid-column: span 6;">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg></i>Type</span>
            <div class="csd-facts-grid__val csd-facts-grid__val--text">Custom web application (ERP)</div>
          </div>

          <div class="csd-facts-grid__item csd-facts-item--built csd-facts-grid__item--full csd-facts-grid__item--row" style="grid-column: span 7;">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2 10 5-10 5L2 7l10-5z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg></i>What we built</span>
            <div class="csd-facts-grid__val">
              <ul class="csd-facts-tags">
                <li>Application management</li>
                <li>Donor management</li>
                <li>Fund allocation</li>
                <li>Reporting</li>
                <li>Orphan management</li>
                <li>HR</li>
              </ul>
            </div>
          </div>

          <div class="csd-facts-grid__item csd-facts-item--tech csd-facts-grid__item--full csd-facts-grid__item--row" style="grid-column: span 5;">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 6.5h.01M7 17.5h.01"/></svg></i>Technology</span>
            <div class="csd-facts-grid__val">
              <ul class="csd-facts-tags csd-facts-tags--tech">
                <li><img src="<?php echo get_template_directory_uri(); ?>/assets/logo/react.svg" alt="React" style="width:18px;height:18px;vertical-align:middle;margin-right:6px;">React (front end)</li>
                <li><img src="<?php echo get_template_directory_uri(); ?>/assets/logo/laravel.svg" alt="Laravel" style="width:18px;height:18px;vertical-align:middle;margin-right:6px;">Laravel (back end)</li>
                <li><img src="<?php echo get_template_directory_uri(); ?>/assets/logo/mysql.svg" alt="MySQL" style="width:18px;height:18px;vertical-align:middle;margin-right:6px;">MySQL (database)</li>
              </ul>
            </div>
          </div>
        </div>
      </section>

      <!-- 3. The client -->
      <section class="csd-sec csd-reveal" id="client">
        <p class="csd-eyebrow"><b>03</b>Organisation</p>
        <h2 class="csd-h2">The client</h2>
        <div class="csd-prose-block">
          <p>RCFI was founded in 2000 by Sheikh Aboobacker Ahmed, the Indian Islamic scholar known for representing India in national and international peace and interfaith dialogues. The foundation works with underserved communities at the grassroots, in education, safe water, food security, health, livelihoods, disaster relief, support for people with disabilities, and the environment. Since 2000, its work has reached nearly 4.84 million people across 23 states and 4 Union Territories.</p>
        </div>
        <div class="csd-shot" style="margin-top:24px;">
          <div class="csd-shot__bar">
            <i></i><i></i><i></i>
            <span class="csd-shot__url">rcfi.org/mis</span>
          </div>
          <div class="csd-shot__view">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/overview.webp" alt="RCFI MIS Dashboard Overview" loading="lazy">
          </div>
        </div>
      </section>

      <!-- 4. The problem -->
      <section class="csd-sec csd-reveal" id="problem">
        <p class="csd-eyebrow"><b>04</b>Challenge</p>
        <h2 class="csd-h2">The problem</h2>
        <div class="csd-prose-block">
          <p>RCFI is a registered non-profit, and much of its funding comes from donors in the Gulf under FCRA rules. Every year, thousands of applications arrive from across India: sponsorship for orphans’ education, new masjids and community centres, open wells and borewells, and support to start a livelihood.</p>
          <p style="margin-top:14px;">Each application had to be checked, matched to a suitable donor, allocated funds, followed through to completion and reported back to that donor. All of it lived in Excel sheets. Finding one application’s history meant searching several files. Preparing a donor report meant copying figures by hand. Only the people who built each sheet fully understood it.</p>
        </div>
      </section>

      <!-- 5. What we built -->
      <section class="csd-sec csd-reveal" id="solution">
        <style>
          /* Module showcase interactive toggle + side image */
          .csd-modules-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.25fr) minmax(0, 1.05fr);
            gap: 36px;
            align-items: start;
            margin-top: 28px;
          }
          .csd-modules-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
          }
          .csd-module-item {
            background: #ffffff;
            border: 1.5px solid #E5E9F2;
            border-radius: 16px;
            overflow: hidden;
            transition: border-color .25s ease, box-shadow .25s ease;
          }
          .csd-module-item:hover {
            border-color: #cbd5e1;
          }
          .csd-module-item.is-active {
            border-color: #3d5afe;
            box-shadow: 0 14px 34px -14px rgba(61, 90, 254, 0.22);
          }
          .csd-module-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 20px;
            background: none;
            border: none;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
            color: inherit;
          }
          .csd-module-num {
            flex: 0 0 auto;
            font-family: var(--font-mono);
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            background: #F1F5F9;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-grid;
            place-items: center;
            transition: background .25s ease, color .25s ease;
          }
          .csd-module-item.is-active .csd-module-num {
            background: var(--csd-grad);
            color: #ffffff;
          }
          .csd-module-title {
            flex: 1;
            font-size: 16.5px;
            font-weight: 700;
            color: var(--cs-ink);
            letter-spacing: -0.01em;
            line-height: 1.35;
          }
          .csd-module-arrow {
            flex: 0 0 auto;
            width: 20px;
            height: 20px;
            display: inline-grid;
            place-items: center;
            color: #94a3b8;
            transition: transform .3s ease, color .25s ease;
          }
          .csd-module-arrow svg {
            width: 16px;
            height: 16px;
          }
          .csd-module-item.is-active .csd-module-arrow {
            transform: rotate(180deg);
            color: #3d5afe;
          }
          .csd-module-body {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            padding: 0 20px;
            transition: max-height .35s cubic-bezier(0.4, 0, 0.2, 1), opacity .3s ease, padding .35s ease;
          }
          .csd-module-item.is-active .csd-module-body {
            max-height: 300px;
            opacity: 1;
            padding: 0 20px 20px 66px;
          }
          .csd-module-body p {
            margin: 0;
            font-size: 15px;
            line-height: 1.7;
            color: #4b5565;
          }
          .csd-modules-preview {
            position: sticky;
            top: 96px;
          }
          .csd-modules-shot {
            margin: 0;
            box-shadow: 0 24px 50px -20px rgba(15, 23, 42, 0.2);
          }
          .csd-modules-shot .csd-shot__view {
            background: #f8fafc;
            display: block;
          }
          .csd-modules-shot img {
            width: 100%;
            height: auto;
            display: block;
            transition: opacity .22s ease;
          }
          .csd-modules-shot img.is-fading {
            opacity: 0.2;
          }
          @media (max-width: 900px) {
            .csd-modules-layout {
              grid-template-columns: 1fr;
              gap: 20px;
            }
            .csd-modules-preview {
              position: static;
              order: -1;
              margin-bottom: 8px;
            }
            .csd-module-item.is-active .csd-module-body {
              padding: 0 18px 16px 18px;
            }
          }
        </style>

        <p class="csd-eyebrow"><b>05</b>Modules</p>
        <h2 class="csd-h2">What we built</h2>

        <div class="csd-modules-layout">
          <!-- Sticky Side Image Mockup (Left Side) -->
          <div class="csd-modules-preview">
            <div class="csd-shot csd-modules-shot">
              <div class="csd-shot__bar">
                <i></i><i></i><i></i>
                <span class="csd-shot__url">rcfi.org/erp</span>
              </div>
              <div class="csd-shot__view">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi.webp" alt="RCFI ERP System" loading="lazy">
              </div>
            </div>
          </div>

          <!-- Accordion Toggle List (Right Side) -->
          <div class="csd-modules-list" role="tablist">
            <!-- 01: Application management -->
            <div class="csd-module-item is-active" data-img="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/project.webp" data-url="rcfi.org/applications" data-alt="RCFI Application Management">
              <button class="csd-module-trigger" type="button" aria-expanded="true">
                <span class="csd-module-num">01</span>
                <span class="csd-module-title">Application management</span>
                <span class="csd-module-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
              </button>
              <div class="csd-module-body">
                <p>Every request is logged with its type (orphan sponsorship, masjid, community centre, well, livelihood), location, documents and status. Staff can see where each application stands, from received and verified to approved, funded, in progress and completed.</p>
              </div>
            </div>

            <!-- 02: Donor management -->
            <div class="csd-module-item" data-img="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/overview.webp" data-url="rcfi.org/donors" data-alt="RCFI Donor Management">
              <button class="csd-module-trigger" type="button" aria-expanded="false">
                <span class="csd-module-num">02</span>
                <span class="csd-module-title">Donor management</span>
                <span class="csd-module-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
              </button>
              <div class="csd-module-body">
                <p>One record for each donor, with contact details, country, giving history and the projects they’ve funded. Staff can quickly find a donor who has funded a similar project before.</p>
              </div>
            </div>

            <!-- 03: Fund allocation and tracking -->
            <div class="csd-module-item" data-img="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/map.webp" data-url="rcfi.org/funds-tracking" data-alt="RCFI Fund Allocation and Tracking">
              <button class="csd-module-trigger" type="button" aria-expanded="false">
                <span class="csd-module-num">03</span>
                <span class="csd-module-title">Fund allocation and tracking</span>
                <span class="csd-module-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
              </button>
              <div class="csd-module-body">
                <p>Funds are allocated from donors to approved projects, so RCFI always knows how much each donor has given, where it went, and what’s still unallocated. Foreign contributions are tracked separately from domestic ones, as FCRA requires.</p>
              </div>
            </div>

            <!-- 04: Reporting for donors and management -->
            <div class="csd-module-item" data-img="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/report.webp" data-url="rcfi.org/reports" data-alt="RCFI Reporting for Donors and Management">
              <button class="csd-module-trigger" type="button" aria-expanded="false">
                <span class="csd-module-num">04</span>
                <span class="csd-module-title">Reporting for donors and management</span>
                <span class="csd-module-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
              </button>
              <div class="csd-module-body">
                <p>Reports on each project, donor and region come straight from the data staff already enter, instead of being rebuilt in Excel. [CONFIRM: e.g. donor reports with progress photos and fund use, or year-end summaries]</p>
              </div>
            </div>

            <!-- 05: Orphan management -->
            <div class="csd-module-item" data-img="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/rcfi.webp" data-url="rcfi.org/orphans" data-alt="RCFI Orphan Management">
              <button class="csd-module-trigger" type="button" aria-expanded="false">
                <span class="csd-module-num">05</span>
                <span class="csd-module-title">Orphan management</span>
                <span class="csd-module-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
              </button>
              <div class="csd-module-body">
                <p>A module for more than 8,000 sponsored children: profiles, education progress, sponsor links and support history, with access limited to authorised staff.</p>
              </div>
            </div>

            <!-- 06: Staff management -->
            <div class="csd-module-item" data-img="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/leave.webp" data-url="rcfi.org/staff-hr" data-alt="RCFI Staff Management">
              <button class="csd-module-trigger" type="button" aria-expanded="false">
                <span class="csd-module-num">06</span>
                <span class="csd-module-title">Staff management</span>
                <span class="csd-module-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
              </button>
              <div class="csd-module-body">
                <p>An HR module for more than 100 staff: records, roles,: attendance, leave, payroll or field assignments.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 6. Keeping sensitive data safe -->
      <section class="csd-sec csd-reveal" id="security">
        <p class="csd-eyebrow"><b>06</b>Security</p>
        <h2 class="csd-h2">Keeping sensitive data safe</h2>
        <div class="csd-prose-block">
          <p>The system holds personal details of donors, applicants and more than 8,000 children, so data protection was part of the design:</p>
          <ul class="csd-reqs" style="margin-top: 18px;">
            <li><span class="ck"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>Role-based logins, so each staff member sees only the records their work needs</span></li>
            <li><span class="ck"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>activity logs showing who changed what and when</span></li>
            <li><span class="ck"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>daily encrypted backups</span></li>
            <li><span class="ck"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>Hosted on secure servers with SSL</span></li>
          </ul>
        </div>
      </section>

      <!-- 7. The results -->
      <section class="csd-sec csd-reveal" id="results">
        <p class="csd-eyebrow"><b>07</b>Impact</p>
        <h2 class="csd-h2">The results</h2>
        <div class="csd-prose-block">
          <p class="csd-lead">RCFI now runs its whole operation from one system: more than 10,000 applications, 100+ projects, 8,000+ orphan records and 100+ staff each year, with ₹100+ crore in project funds tracked from donor to project.</p>
        </div>

        <!-- Before / Now Comparison Table -->
        <div class="csd-comp-table">
          <div class="csd-comp-table__head">
            <div class="csd-comp-table__th csd-comp-table__th--before">
              <span class="csd-comp-badge csd-comp-badge--before">Before</span>
            </div>
            <div class="csd-comp-table__th csd-comp-table__th--after">
              <span class="csd-comp-badge csd-comp-badge--after">Now, with the system</span>
            </div>
          </div>
          <div class="csd-comp-table__body">
            <div class="csd-comp-row">
              <div class="csd-comp-col csd-comp-col--before">
                Preparing a donor report meant filtering Excel data by hand, which took 1 to 2 days
              </div>
              <div class="csd-comp-col csd-comp-col--after">
                The same report is ready in a few clicks, using filters for donor, project type, region or period
              </div>
            </div>
            <div class="csd-comp-row">
              <div class="csd-comp-col csd-comp-col--before">
                Applications arrived as paper forms kept in files. Finding one meant searching through the files by hand
              </div>
              <div class="csd-comp-col csd-comp-col--after">
                Reception enters each application into the system when it arrives, so anyone on the team can find any application by name, place or type in seconds
              </div>
            </div>
            <div class="csd-comp-row">
              <div class="csd-comp-col csd-comp-col--before">
                To find deserving applicants for a donor, staff had to read through every application in detail
              </div>
              <div class="csd-comp-col csd-comp-col--after">
                Staff filter applications by the donor’s requirements (project type, location, need) and see every matching applicant’s full details on one screen
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 8. What was hard -->
      <section class="csd-sec csd-reveal" id="challenges">
        <p class="csd-eyebrow"><b>08</b>Engineering Challenges</p>
        <h2 class="csd-h2">What was hard</h2>
        <div class="csd-prose-block">
          <p>Each type of project needed different information. A borewell application has nothing in common with an orphan sponsorship, yet both had to flow through the same approval, funding and reporting steps. We designed one shared workflow with fields specific to each project type, and moved years of existing Excel data into the new system without losing records.</p>
        </div>
      </section>

      <!-- 9. What RCFI says -->
      <section class="csd-sec csd-reveal" id="testimonial">
        <p class="csd-eyebrow"><b>09</b>Client feedback</p>
        <h2 class="csd-h2">What RCFI says</h2>
        <div class="csd-challenge">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9.6 5C6 6.6 3.5 9.9 3.5 14v5h6.6v-6.6H6.8c0-2.4 1.4-4.4 3.8-5.6L9.6 5zm10 0C16 6.6 13.5 9.9 13.5 14v5h6.6v-6.6h-3.3c0-2.4 1.4-4.4 3.8-5.6L19.6 5z"/></svg>
          <div class="csd-testimonial-body">
            <style>
              #testimonial .csd-testimonial-body p {
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
                font-size: 15.5px !important;
                line-height: 1.75 !important;
                font-weight: 400 !important;
                color: #334155 !important;
                margin-bottom: 14px;
              }
            </style>
            <p>Our experience working with DigiBeats for the development and implementation of the Management Information System (MIS) for our organization has been extremely positive and satisfactory.</p>
            <p>As an organization managing multiple projects, programmes, beneficiaries, and operational activities, we required a comprehensive, reliable, and user-friendly MIS solution. DigiBeats has played an important role in streamlining our organizational processes through its customized MIS solutions.</p>
            <p>The team has developed and delivered various modules tailored to our specific organizational requirements, helping us improve project management, data management, monitoring, reporting, and overall operational efficiency. Their ability to understand our complex workflows and translate them into practical digital solutions has been particularly impressive.</p>
            <p>One of the most appreciable aspects of DigiBeats is their professional approach, technical expertise, commitment, and willingness to understand our requirements in detail. The team has been responsive to our feedback and consistently worked towards improving the system to meet our evolving organizational needs.</p>
            <p>Their solutions have significantly enhanced our ability to manage information, monitor project progress, maintain accurate records, and make informed decisions. We particularly appreciate their attention to detail, timely support, and dedication to delivering quality solutions.</p>
            <p>We highly recommend DigiBeats to organizations looking for reliable, customized software development, MIS solutions, and digital transformation services. We look forward to continuing our association with them.</p>
            <div class="csd-testimonial-author" style="margin-top: 24px; display: flex; align-items: center; gap: 16px;">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/testimonials/swadeque.webp" alt="Swadeque EK" style="width: 58px; height: 58px; border-radius: 50%; object-fit: cover; box-shadow: 0 4px 14px rgba(11, 20, 55, 0.12); border: 2px solid #ffffff; flex-shrink: 0;">
              <div>
                <div style="font-weight: 700; font-size: 16px; color: var(--cs-ink); line-height: 1.3;">Swadeque EK</div>
                <div style="font-weight: 400; font-size: 14px; color: var(--cs-muted); margin-top: 3px; line-height: 1.4;">Chief Operating Officer (COO),<br>Relief and Charitable Foundation of India</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 10. Built with -->
      <section class="csd-sec csd-reveal" id="tech">
        <p class="csd-eyebrow"><b>10</b>Stack</p>
        <h2 class="csd-h2">Built with</h2>
        <div class="csd-prose-block">
          <p style="font-size: 16px; margin-bottom: 16px;">React · Laravel · MySQL · Role-based access ·</p>
          <div class="csd-tech-logos">
            <span class="csd-tech-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/logo/react.svg" alt="React">React</span>
            <span class="csd-tech-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/logo/laravel.svg" alt="Laravel">Laravel</span>
            <span class="csd-tech-item"><img src="<?php echo get_template_directory_uri(); ?>/assets/logo/mysql.svg" alt="MySQL">MySQL</span>
            <span class="csd-tech-item"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>Role-based access</span>
          </div>
        </div>
      </section>

      <!-- 11. Inside the system / Gallery -->
      <section class="csd-sec csd-gallery csd-reveal" id="gallery">
        <p class="csd-eyebrow"><b>11</b>Gallery</p>
        <div class="csd-gallery__head">
          <h2 class="csd-h2">Inside the system</h2>
        </div>
        <div class="csd-gallery__grid is-many">
          <div class="csd-shot">
            <div class="csd-shot__bar"><i></i><i></i><i></i><span class="csd-shot__url">rcfi.org</span></div>
            <div class="csd-shot__view">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/project.webp" alt="RCFI Application &amp; Project Management" loading="lazy">
            </div>
          </div>
          <div class="csd-shot">
            <div class="csd-shot__bar"><i></i><i></i><i></i><span class="csd-shot__url">rcfi.org</span></div>
            <div class="csd-shot__view">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/report.webp" alt="RCFI Donor &amp; Management Reports" loading="lazy">
            </div>
          </div>
          <div class="csd-shot">
            <div class="csd-shot__bar"><i></i><i></i><i></i><span class="csd-shot__url">rcfi.org</span></div>
            <div class="csd-shot__view">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/map.webp" alt="RCFI Regional Project &amp; Fund Tracking" loading="lazy">
            </div>
          </div>
          <div class="csd-shot">
            <div class="csd-shot__bar"><i></i><i></i><i></i><span class="csd-shot__url">rcfi.org</span></div>
            <div class="csd-shot__view">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/overview.webp" alt="RCFI MIS Dashboard Overview" loading="lazy">
            </div>
          </div>
          <div class="csd-shot">
            <div class="csd-shot__bar"><i></i><i></i><i></i><span class="csd-shot__url">rcfi.org</span></div>
            <div class="csd-shot__view">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/leave.webp" alt="RCFI Staff HR &amp; Leave Management" loading="lazy">
            </div>
          </div>
        </div>
      </section>

    </div>
  </div>

  <!-- ============ MORE WORK ============ -->
  <section class="csd-more">
    <div class="csd-wrap">
      <div class="csd-more__head csd-reveal">
        <h2 class="csd-h2">More of our work</h2>
        <div class="csd-more__nav">
          <button type="button" class="csd-slider-btn csd-slider-btn--prev" aria-label="Previous case study">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
          </button>
          <button type="button" class="csd-slider-btn csd-slider-btn--next" aria-label="Next case study">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
          </button>
          <a href="<?php echo esc_url(home_url('/case-studies/')); ?>" class="csd-btn csd-btn--line">View all case studies <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
        </div>
      </div>
      <div class="csd-more__slider">
        <div class="csd-more__track">
          <a class="csd-card csd-reveal" style="--d:0s" href="<?php echo esc_url(home_url('/case-studies/baby-memorial-hospital/')); ?>">
            <span class="csd-card__media">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/bmh-logo.webp" alt="Baby Memorial Hospital" loading="lazy">
              <span class="csd-card__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </span>
            <span class="csd-card__chip">Healthcare · Hospital &amp; Colleges</span>
            <h3 class="csd-card__name">Baby Memorial Hospital</h3>
            <p class="csd-card__role">4 websites, 300+ email accounts and 150+ domains, looked after by one team.</p>
          </a>
          <a class="csd-card csd-reveal" style="--d:0.08s" href="<?php echo esc_url(home_url('/case-studies/snims-hospital/')); ?>">
            <span class="csd-card__media">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sreena.webp" alt="SNIMS Hospital" loading="lazy">
              <span class="csd-card__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </span>
            <span class="csd-card__chip">Healthcare · Medical College Hospital</span>
            <h3 class="csd-card__name">SNIMS Hospital</h3>
            <p class="csd-card__role">Turning a complex multi-specialty institution into a simple, fast digital front door.</p>
          </a>
          <a class="csd-card csd-reveal" style="--d:0.16s" href="<?php echo esc_url(home_url('/case-studies/elite-mission-hospital/')); ?>">
            <span class="csd-card__media">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/elite.webp" alt="Elite Mission Hospital" loading="lazy">
              <span class="csd-card__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </span>
            <span class="csd-card__chip">Healthcare · Multi-Specialty Hospital</span>
            <h3 class="csd-card__name">Elite Mission Hospital</h3>
            <p class="csd-card__role">Organising 30+ specialities and 80+ doctors into a website a patient can navigate in seconds.</p>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ CTA ============ -->
  <section class="csd-cta-wrap">
    <div class="csd-wrap">
      <div class="csd-cta csd-reveal">
        <div>
          <h2>Running a charity, trust or NGO or business on spreadsheets?</h2>
          <p>Tell us how your applications, donors and funds move today. We’ll show you what a system built around your workflow could look like, and send a fixed quote.</p>
        </div>
        <div class="csd-cta__actions">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="csd-btn csd-btn--white">
            Talk to us about your system <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>
        </div>
      </div>
    </div>
  </section>

</main>

<script>
(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasIO = 'IntersectionObserver' in window;

  /* ---- Header height sync ---- */
  var headerWrap = document.getElementById('cs-header-wrap');
  function syncHeaderHeight() {
    if (!headerWrap) return;
    var h = headerWrap.offsetHeight;
    if (h > 0) document.documentElement.style.setProperty('--cs-header-h', h + 'px');
    if (typeof queueFit === 'function') queueFit();
  }
  syncHeaderHeight();
  window.addEventListener('resize', syncHeaderHeight);
  window.addEventListener('load', syncHeaderHeight);

  /* ---- Auto-fit hero height to the viewport ---- */
  var hero = document.querySelector('.csd-hero');
  var heroInner = document.querySelector('.csd-hero__inner');
  function fitHero() {
    if (!hero || !heroInner) return;
    hero.style.setProperty('--fit', '1');
    var heroTop = hero.getBoundingClientRect().top + window.scrollY;
    hero.style.minHeight = Math.max(420, window.innerHeight - heroTop) + 'px';
    var gap = parseFloat(getComputedStyle(heroInner).paddingBottom) || 0;
    var limit = window.innerHeight - 8;
    var bottom = function () { return hero.getBoundingClientRect().bottom + window.scrollY - gap; };
    var fit = 1;
    while (bottom() > limit && fit > 0.45) {
      fit = Math.round((fit - 0.05) * 100) / 100;
      hero.style.setProperty('--fit', fit);
    }
  }
  var fitTimer;
  function queueFit() { clearTimeout(fitTimer); fitTimer = setTimeout(fitHero, 80); }
  fitHero();
  var fitW = window.innerWidth;
  window.addEventListener('resize', function () { if (window.innerWidth !== fitW) { fitW = window.innerWidth; queueFit(); } });
  window.addEventListener('load', fitHero);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitHero);

  /* ---- Scroll reveal ---- */
  var reveals = document.querySelectorAll('.csd-reveal');
  if (hasIO && !reduce) {
    var ro = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); ro.unobserve(e.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach(function (el) { ro.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-in'); });
  }

  /* ---- Reading progress ---- */
  var bar = document.getElementById('csd-progress');
  var ticking = false;
  function onScroll() {
    ticking = false;
    var doc = document.documentElement;
    var max = doc.scrollHeight - window.innerHeight;
    if (bar) bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(window.scrollY / max, 1) : 0) + ')';
  }
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  onScroll();

  /* ---- Active section in sidebar + mobile chips ---- */
  var links = document.querySelectorAll('[data-sec]');
  var mTrack = document.querySelector('.csd-mnav__track');
  function setActive(key) {
    links.forEach(function (a) {
      var on = a.getAttribute('data-sec') === key;
      a.classList.toggle('is-active', on);
      if (on && mTrack && a.parentNode === mTrack) {
        mTrack.scrollTo({ left: a.offsetLeft - 20, behavior: reduce ? 'auto' : 'smooth' });
      }
    });
  }
  if (hasIO && links.length) {
    var current = null;
    var so = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          var key = e.target.id;
          if (key !== current) { current = key; setActive(key); }
        }
      });
    }, { rootMargin: '-35% 0px -60% 0px' });
    var seen = {};
    links.forEach(function (a) {
      var key = a.getAttribute('data-sec');
      if (seen[key]) return; seen[key] = true;
      var sec = document.getElementById(key);
      if (sec) so.observe(sec);
    });
  }

  /* ---- Spotlight on solution cards ---- */
  document.querySelectorAll('.csd-sol li').forEach(function (card) {
    card.addEventListener('pointermove', function (e) {
      var r = card.getBoundingClientRect();
      card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      card.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  });

  /* ---- Count-up stats ---- */
  var counters = document.querySelectorAll('.csd-stat__v[data-count]');
  if (counters.length && hasIO && !reduce) {
    var fmt = function (n) { return n.toLocaleString('en-US'); };
    counters.forEach(function (c) { c.textContent = '0' + c.getAttribute('data-suffix'); });
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        co.unobserve(e.target);
        var el = e.target, target = parseInt(el.getAttribute('data-count'), 10), suffix = el.getAttribute('data-suffix'), t0 = null;
        (function step(now) {
          if (!t0) t0 = now;
          var p = Math.min((now - t0) / 1800, 1), eased = 1 - Math.pow(1 - p, 3);
          el.textContent = fmt(Math.floor(eased * target)) + suffix;
          if (p < 1) requestAnimationFrame(step); else el.textContent = fmt(target) + suffix;
        })(performance.now());
      });
    }, { threshold: 0.4 });
    counters.forEach(function (c) { co.observe(c); });
  }

  /* ---- Module showcase interactive toggle ---- */
  var moduleItems = document.querySelectorAll('.csd-module-item');
  if (moduleItems.length) {
    moduleItems.forEach(function (item) {
      var trigger = item.querySelector('.csd-module-trigger');
      if (!trigger) return;

      trigger.addEventListener('click', function () {
        var isOpen = item.classList.contains('is-active');

        moduleItems.forEach(function (other) {
          other.classList.remove('is-active');
          var btn = other.querySelector('.csd-module-trigger');
          if (btn) btn.setAttribute('aria-expanded', 'false');
        });

        if (!isOpen) {
          item.classList.add('is-active');
          trigger.setAttribute('aria-expanded', 'true');
        }
      });
    });
  }
  /* ---- More of our work slider ---- */
  var moreSlider = document.querySelector('.csd-more__slider');
  var prevBtn = document.querySelector('.csd-slider-btn--prev');
  var nextBtn = document.querySelector('.csd-slider-btn--next');

  if (moreSlider) {
    var updateBtnState = function () {
      if (prevBtn) prevBtn.disabled = moreSlider.scrollLeft <= 5;
      if (nextBtn) {
        var maxScroll = moreSlider.scrollWidth - moreSlider.clientWidth - 5;
        nextBtn.disabled = moreSlider.scrollLeft >= maxScroll;
      }
    };

    function getScrollStep() {
      var card = moreSlider.querySelector('.csd-card');
      var track = moreSlider.querySelector('.csd-more__track');
      var gap = track ? (parseInt(window.getComputedStyle(track).gap) || 24) : 24;
      return card ? (card.offsetWidth + gap) : (moreSlider.clientWidth / 3);
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        moreSlider.scrollBy({ left: -getScrollStep(), behavior: 'smooth' });
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        moreSlider.scrollBy({ left: getScrollStep(), behavior: 'smooth' });
      });
    }

    moreSlider.addEventListener('scroll', updateBtnState, { passive: true });
    window.addEventListener('resize', updateBtnState);
    setTimeout(updateBtnState, 200);

    // Mouse drag-to-scroll support
    var isDown = false, startX = 0, scrollLeftVal = 0, hasDragged = false;
    moreSlider.addEventListener('mousedown', function (e) {
      if (e.button !== 0) return;
      isDown = true;
      hasDragged = false;
      startX = e.pageX - moreSlider.offsetLeft;
      scrollLeftVal = moreSlider.scrollLeft;
    });
    window.addEventListener('mouseup', function () { isDown = false; });
    moreSlider.addEventListener('mousemove', function (e) {
      if (!isDown) return;
      var x = e.pageX - moreSlider.offsetLeft;
      var walk = (x - startX);
      if (Math.abs(walk) > 5) hasDragged = true;
      moreSlider.scrollLeft = scrollLeftVal - walk;
    });
    moreSlider.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function (e) {
        if (hasDragged) { e.preventDefault(); hasDragged = false; }
      });
    });
  }
})();
</script>
<?php include get_template_directory() . '/footer.php'; ?>
</body>
</html>
