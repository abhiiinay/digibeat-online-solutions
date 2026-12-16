<?php
/**
 * Template Name: Case Study - SNIMS Hospital
 * Slug: snims-hospital
 * URL: /case-studies/snims-hospital/
 */
$active_page = 'case-studies';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!current_theme_supports('title-tag')): ?>
<title><?php echo function_exists("wp_get_document_title") ? wp_get_document_title() : "SNIMS: from one basic website to a digital campus for a hospital, two colleges and a trust — Case Study | Digibeat"; ?></title>
<?php endif; ?>
<?php if (!defined('RANK_MATH_VERSION') && !defined('WPSEO_VERSION')): ?>
<meta name="description" content="In 2015, Sree Narayana Institute of Medical Sciences had a single, basic website. Today it has four websites and three portals built and managed by Digibeat.">
<link rel="canonical" href="<?php echo esc_url(home_url('/case-studies/snims-hospital/')); ?>">
<meta property="og:title" content="SNIMS: from one basic website to a digital campus for a hospital, two colleges and a trust — Case Study | Digibeat">
<meta property="og:description" content="In 2015, Sree Narayana Institute of Medical Sciences had a single, basic website. Today it has four websites and three portals built and managed by Digibeat.">
<meta property="og:image" content="<?php echo esc_url(get_template_directory_uri() . '/assets/images/snims.webp'); ?>">
<meta property="og:url" content="<?php echo esc_url(home_url('/case-studies/snims-hospital/')); ?>">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="preload" as="image" href="<?php echo get_template_directory_uri(); ?>/assets/images/snims.webp" media="(min-width: 768px)">
<link rel="preload" as="image" href="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-mobile.webp" media="(max-width: 767px)">
<script>if ('IntersectionObserver' in window) document.documentElement.classList.add('csd-js');</script>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/case-studies/case-study.css">
<style>
  .csd-hero__inner { padding-bottom: clamp(32px, 5vh, 52px) !important; }
  @media (max-width: 767px) {
    .csd-hero__inner { padding-bottom: calc(32px + env(safe-area-inset-bottom, 0px)) !important; }
  }
</style>
<link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
<?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?><div id="cs-header-wrap"><?php include get_template_directory() . '/header.php'; ?></div>
<div class="csd-progress" aria-hidden="true"><span id="csd-progress"></span></div>

<!-- ============ HERO ============ -->
<section class="csd-hero" style="--focus: center center; --focus-m: center center;">
  <picture class="csd-hero__media" id="csd-hero-media">
    <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-mobile.webp">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-hero.webp" alt="SNIMS hospital and medical college websites, designed and maintained by Digibeat" fetchpriority="high">
  </picture>
  <div class="csd-hero__shade"></div>

  <div class="csd-wrap csd-hero__inner">
    <div class="csd-hero__chips">
      <span class="csd-chip">Case study · Healthcare and medical education · Ernakulam</span>
    </div>
    <h1>SNIMS: from one basic website to a digital campus for a hospital, two colleges and a trust</h1>
    <div class="csd-hero__actions">
      <a href="https://snims.org/" target="_blank" rel="noopener" class="csd-btn csd-btn--primary">Visit live site <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></a>
      <a href="#story" class="csd-btn csd-btn--glass">Read the case study <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg></a>
    </div>
  </div>
</section>

<main class="csd-body" id="story">

  <!-- Mobile: sticky section chips -->
  <nav class="csd-mnav" aria-label="Case study sections">
    <div class="csd-mnav__track">
      <a href="#overview" data-sec="overview">Overview</a>
      <a href="#facts" data-sec="facts">Project facts</a>
      <a href="#chapter-1" data-sec="chapter-1">2015: One website</a>
      <a href="#chapter-2" data-sec="chapter-2">2020: Two websites</a>
      <a href="#chapter-3" data-sec="chapter-3">The trust</a>
      <a href="#chapter-4" data-sec="chapter-4">Nursing &amp; admissions</a>
      <a href="#chapter-5" data-sec="chapter-5">Behind the scenes</a>
      <a href="#results" data-sec="results">The results</a>
      <a href="#challenges" data-sec="challenges">What was hard</a>
      <a href="#testimonial" data-sec="testimonial">What SNIMS says</a>
      <a href="#tech" data-sec="tech">Built with</a>
    </div>
  </nav>

  <div class="csd-wrap csd-layout">

    <!-- Sidebar -->
    <aside class="csd-side">
      <div class="csd-side__card">
        <div class="csd-side__thumb"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/sreena.webp" alt="Sree Narayana Institute of Medical Sciences (SNIMS)" loading="lazy"></div>
        <dl>
          <div><dt>Client</dt><dd>Sree Narayana Institute of Medical Sciences (SNIMS)</dd></div>
          <div><dt>Location</dt><dd>Chalakka, Ernakulam, Kerala</dd></div>
          <div><dt>Industry</dt><dd>Healthcare and medical education</dd></div>
          <div><dt>Working together since</dt><dd>2015 (our founder, Rashid U). As Digibeat since 2020</dd></div>
        </dl>
        <a href="https://snims.org/" target="_blank" rel="noopener" class="csd-btn csd-btn--ink">Visit live site <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></a>
      </div>
      <nav class="csd-toc" aria-label="On this page">
        <a href="#overview" data-sec="overview"><span>01</span>Overview</a>
        <a href="#facts" data-sec="facts"><span>02</span>Project facts</a>
        <a href="#chapter-1" data-sec="chapter-1"><span>03</span>Chapter 1, 2015</a>
        <a href="#chapter-2" data-sec="chapter-2"><span>04</span>Chapter 2, 2020</a>
        <a href="#chapter-3" data-sec="chapter-3"><span>05</span>Chapter 3, trust</a>
        <a href="#chapter-4" data-sec="chapter-4"><span>06</span>Chapter 4, nursing</a>
        <a href="#chapter-5" data-sec="chapter-5"><span>07</span>Chapter 5, ongoing</a>
        <a href="#results" data-sec="results"><span>08</span>The results</a>
        <a href="#challenges" data-sec="challenges"><span>09</span>What was hard</a>
        <a href="#testimonial" data-sec="testimonial"><span>10</span>What SNIMS says</a>
        <a href="#tech" data-sec="tech"><span>11</span>Built with</a>
      </nav>
    </aside>

    <!-- Article -->
    <div class="csd-article">

      <style>
        .csd-chapter-sub {
          font-size: 19px;
          font-weight: 700;
          letter-spacing: -0.015em;
          color: var(--cs-ink);
          margin: 34px 0 12px;
        }
        .csd-fig {
          margin: 24px 0 0;
        }
        .csd-fig__cap {
          margin-top: 12px;
          font-size: 14px;
          line-height: 1.55;
          color: var(--cs-muted);
        }
        .csd-shot-placeholder {
          padding: 56px 28px;
          text-align: center;
          background: #f8fafc;
          border: 1.5px dashed #cbd5e1;
          color: var(--cs-muted);
          font-size: 14.5px;
          line-height: 1.6;
        }
        .csd-cta-link-light {
          color: #ffffff;
          font-weight: 600;
          font-size: 15px;
          text-decoration: none;
          display: inline-flex;
          align-items: center;
          gap: 8px;
          padding: 15px 18px;
          border-radius: 999px;
          border: 1px solid rgba(255, 255, 255, 0.28);
          transition: background .2s ease, border-color .2s ease;
        }
        .csd-cta-link-light:hover {
          background: rgba(255, 255, 255, 0.12);
          border-color: rgba(255, 255, 255, 0.5);
        }
        .csd-cta-link-light svg {
          width: 16px;
          height: 16px;
          flex-shrink: 0;
        }
        /* Featured 3-image showcase for Hospital Website card */
        .csd-web-row--featured {
          display: flex !important;
          flex-direction: column;
          gap: 22px !important;
        }
        .csd-web-row--featured__top {
          display: grid;
          grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
          gap: 32px;
          align-items: center;
        }
        .csd-web-row--featured__top--reverse .csd-web-row__media { order: 2; }
        .csd-web-row--featured__top--reverse .csd-web-row__content { order: 1; }
        .csd-web-row--featured__bottom {
          display: grid;
          grid-template-columns: repeat(2, minmax(0, 1fr));
          gap: 18px;
          padding-top: 22px;
          border-top: 1px solid var(--cs-line);
        }
        .csd-subshot {
          display: flex;
          flex-direction: column;
          background: #f8fafc;
          border: 1px solid #e2e8f0;
          border-radius: 16px;
          overflow: hidden;
          transition: transform .3s var(--ease), box-shadow .3s ease;
        }
        .csd-subshot:hover {
          transform: translateY(-3px);
          box-shadow: 0 18px 36px -20px rgba(15, 23, 42, 0.25);
        }
        .csd-subshot__media {
          height: 260px;
          overflow: hidden;
          background: #eef2f6;
        }
        .csd-subshot__media img {
          width: 100%;
          height: 100%;
          object-fit: cover;
          display: block;
        }
        .csd-subshot__cap {
          padding: 10px 14px;
          font-size: 13px;
          font-weight: 600;
          color: var(--cs-muted);
          background: #ffffff;
          border-top: 1px solid #e2e8f0;
        }
        @media (max-width: 900px) {
          .csd-web-row--featured__top,
          .csd-web-row--featured__bottom {
            grid-template-columns: 1fr;
            gap: 16px;
          }
          .csd-web-row--featured__top--reverse .csd-web-row__media,
          .csd-web-row--featured__top--reverse .csd-web-row__content {
            order: initial;
          }
          .csd-subshot__media {
            height: 220px;
          }
        }
      </style>

      <!-- 1. Overview & Result strip -->
      <section class="csd-sec csd-reveal" id="overview">
        <p class="csd-eyebrow"><b>01</b>Overview</p>
        <p class="csd-lead">In 2015, Sree Narayana Institute of Medical Sciences had a single, basic website. Today it has a hospital website that draws more than 10,000 visitors a month, separate sites for its medical and nursing colleges, an online nursing admission portal, a portal for its trust, and a team behind the scenes keeping all of it running. This is how it grew, one step at a time.</p>

        <div class="csd-stats is-4" style="margin-top: 36px;">
          <div class="csd-stat">
            <div class="csd-stat__v" data-count="10000" data-suffix="+">10,000+</div>
            <div class="csd-stat__l">monthly visitors to the hospital website [VERIFY period]</div>
          </div>
          <div class="csd-stat">
            <div class="csd-stat__v" data-count="4" data-suffix="">4</div>
            <div class="csd-stat__l">websites: hospital, medical college, nursing college, trust</div>
          </div>
          <div class="csd-stat">
            <div class="csd-stat__v" data-count="3" data-suffix="">3</div>
            <div class="csd-stat__l">portals: nursing admissions, careers, trust members</div>
          </div>
          <div class="csd-stat">
            <div class="csd-stat__v">Since 2015</div>
            <div class="csd-stat__l">working with SNIMS (as Digibeat since 2020)</div>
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
          #facts .csd-facts-item--location     { grid-column: span 6 !important; }
          #facts .csd-facts-item--industry     { grid-column: span 6 !important; }
          #facts .csd-facts-item--built        { grid-column: span 12 !important; }
          #facts .csd-facts-item--care         { grid-column: span 12 !important; }
          #facts .csd-facts-item--platform     { grid-column: span 12 !important; }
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
            <div class="csd-facts-grid__val">Sree Narayana Institute of Medical Sciences (SNIMS)</div>
          </div>

          <div class="csd-facts-grid__item csd-facts-grid__item--since" style="grid-column: span 4;">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="m9 16 2 2 4-4"/></svg></i>Working together since</span>
            <div class="csd-facts-grid__val csd-facts-grid__val--text">2015 (our founder, Rashid U). As Digibeat since 2020</div>
          </div>

          <div class="csd-facts-grid__item csd-facts-item--location csd-facts-grid__item--full csd-facts-grid__item--row" style="grid-column: span 6;">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="11" r="3"/><path d="M17.6 16.6A8 8 0 1 0 6.4 16.6L12 22l5.6-5.4z"/></svg></i>Location</span>
            <div class="csd-facts-grid__val csd-facts-grid__val--text">Chalakka, Ernakulam, Kerala</div>
          </div>

          <div class="csd-facts-grid__item csd-facts-item--industry csd-facts-grid__item--full csd-facts-grid__item--row" style="grid-column: span 6;">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M10 21v-5h4v5"/><path d="M12 8v4M10 10h4"/></svg></i>Industry</span>
            <div class="csd-facts-grid__val csd-facts-grid__val--text">Healthcare and medical education</div>
          </div>

          <div class="csd-facts-grid__item csd-facts-item--built csd-facts-grid__item--full csd-facts-grid__item--row" style="grid-column: span 12;">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2 10 5-10 5L2 7l10-5z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg></i>What we built</span>
            <div class="csd-facts-grid__val">
              <ul class="csd-facts-tags">
                <li>Hospital website</li>
                <li>Medical college website</li>
                <li>Trust website and member portal</li>
                <li>Nursing college website</li>
                <li>Nursing admission portal</li>
                <li>Career portal</li>
              </ul>
            </div>
          </div>

          <div class="csd-facts-grid__item csd-facts-item--care csd-facts-grid__item--full csd-facts-grid__item--row" style="grid-column: span 12;">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></i>What we look after</span>
            <div class="csd-facts-grid__val">
              <ul class="csd-facts-tags">
                <li>All websites</li>
                <li>Hosting</li>
                <li>Domains</li>
                <li>Secure subdomains for in-house applications</li>
                <li>HIS mobile app deployment</li>
              </ul>
            </div>
          </div>

          <div class="csd-facts-grid__item csd-facts-item--platform csd-facts-grid__item--full csd-facts-grid__item--row" style="grid-column: span 12;">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 6.5h.01M7 17.5h.01"/></svg></i>Platform</span>
            <div class="csd-facts-grid__val">
              <ul class="csd-facts-tags csd-facts-tags--tech">
                <li><img src="<?php echo get_template_directory_uri(); ?>/assets/logo/php.svg" alt="PHP" style="width:18px;height:18px;vertical-align:middle;margin-right:6px;">PHP</li>
                <li><img src="<?php echo get_template_directory_uri(); ?>/assets/logo/mysql.svg" alt="MySQL" style="width:18px;height:18px;vertical-align:middle;margin-right:6px;">MySQL</li>
                <li><svg viewBox="0 0 256 255" width="18" height="18" style="vertical-align:middle;margin-right:6px;flex-shrink:0;" fill="#21759B" aria-hidden="true"><path d="M18.124 127.5c0 43.296 25.16 80.711 61.646 98.442L27.594 82.986C21.525 96.589 18.124 111.643 18.124 127.5Zm183.221-5.52c0-13.517-4.856-22.879-9.02-30.166-5.545-9.01-10.742-16.64-10.742-25.65 0-10.054 7.626-19.414 18.368-19.414.485 0 .945.06 1.417.087C181.908 29.009 155.981 18.124 127.505 18.124c-38.213 0-71.832 19.606-91.39 49.302 2.566.077 4.985.131 7.039.131 11.44 0 29.15-1.388 29.15-1.388 5.897-.348 6.592 8.313.702 9.01 0 0-5.925.697-12.519 1.043l39.832 118.478 23.937-71.79-17.042-46.692c-5.89-.346-11.47-1.043-11.47-1.043-5.894-.345-5.203-9.357.691-9.01 0 0 18.064 1.388 28.811 1.388 11.44 0 29.15-1.388 29.15-1.388 5.901-.348 6.594 8.313.702 9.01 0 0-5.938.697-12.519 1.043l39.528 117.581 10.91-36.458c4.729-15.129 8.327-25.995 8.327-35.359ZM129.424 137.068 96.606 232.431c9.798 2.881 20.161 4.456 30.899 4.456 12.737 0 24.952-2.202 36.323-6.2-.294-.468-.56-.966-.779-1.507l-33.625-92.112Zm94.058-62.045c.47 3.484.737 7.224.737 11.247 0 11.1-2.073 23.577-8.317 39.178l-33.411 96.6c32.518-18.963 54.39-54.193 54.39-94.545.002-19.017-4.856-36.9-13.4-52.48ZM127.505 0C57.2 0 0 57.196 0 127.5c0 70.313 57.2 127.507 127.505 127.507 70.302 0 127.51-57.194 127.51-127.507C255.013 57.196 197.807 0 127.505 0Zm0 249.163c-67.08 0-121.658-54.578-121.658-121.662 0-67.08 54.576-121.654 121.658-121.654 67.078 0 121.652 54.574 121.652 121.654 0 67.084-54.574 121.662-121.652 121.662Z"/></svg>WordPress</li>
                <li><img src="<?php echo get_template_directory_uri(); ?>/assets/logo/laravel.svg" alt="Laravel" style="width:18px;height:18px;vertical-align:middle;margin-right:6px;">Laravel</li>
              </ul>
            </div>
          </div>
        </div>
      </section>

      <!-- 3. Chapter 1, 2015 -->
      <section class="csd-sec csd-reveal" id="chapter-1">
        <p class="csd-eyebrow"><b>03</b>2015</p>
        <h2 class="csd-h2">Chapter 1, 2015: one website, doing everything</h2>
        <div class="csd-prose-block">
          <p>When our founder, Rashid U, first started working with SNIMS in 2015, the institution had one website. It was a basic HTML site built in core PHP. It told visitors that SNIMS existed, and not much more.</p>
          <p>Patients looking for a doctor, students checking admissions and parents asking about fees all landed on the same few pages. There was no way to book an appointment, no clear place for admission details, and every update needed a developer.</p>
        </div>
        <figure class="csd-fig">
          <div class="csd-shot">
            <div class="csd-shot__bar">
              <i></i><i></i><i></i>
              <span class="csd-shot__url">snims.org (2015–2016)</span>
            </div>
            <div class="csd-shot__view">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-old-website.png" alt="The SNIMS website in 2015–2016: one site for the hospital and the college" loading="lazy">
            </div>
          </div>
          <figcaption class="csd-fig__cap">The SNIMS website in [2015–2016]: one site for the hospital and the college.</figcaption>
        </figure>
      </section>

      <!-- 4. Chapter 2, 2020 -->
      <section class="csd-sec csd-reveal" id="chapter-2">
        <p class="csd-eyebrow"><b>04</b>2020</p>
        <h2 class="csd-h2">Chapter 2, 2020: two audiences, two websites</h2>
        <div class="csd-prose-block">
          <p>When Rashid set up Digibeat in 2020, SNIMS was one of our first clients. The first big decision was to stop asking one website to serve two very different groups of people.</p>
          <p>A patient wants a doctor, a timing and a way to book. A medical student wants admission details, fees and accreditation. So we split the site in two.</p>
        </div>

        <div class="csd-web-rows" style="margin-top: 28px;">
          <div class="csd-web-row csd-web-row--featured" style="--row-order: 1;">
            <div class="csd-web-row--featured__top">
              <div class="csd-web-row__media">
                <div class="csd-shot">
                  <span class="csd-shot__bar">
                    <i></i><i></i><i></i>
                    <span class="csd-shot__url">snims.org</span>
                  </span>
                  <span class="csd-shot__view">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-homep.webp" alt="The SNIMS hospital website homepage" loading="lazy">
                  </span>
                </div>
              </div>
              <div class="csd-web-row__content">
                <h3>The hospital website</h3>
                <div class="csd-web-row__desc">
                  <p>Built around what patients do: find a doctor by department, book an appointment online, choose a health check-up package and pay for it, and reach the hospital by phone or WhatsApp. The site now draws more than 10,000 visitors a month, and online bookings come in every day.</p>
                </div>
                <a href="https://snims.org/" target="_blank" rel="noopener" class="csd-inst-link">
                  <span>Visit the site</span>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                </a>
              </div>
            </div>
            <div class="csd-web-row--featured__bottom">
              <div class="csd-subshot">
                <div class="csd-subshot__media">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-appointments.webp" alt="SNIMS online appointment booking page" loading="lazy">
                </div>
                <div class="csd-subshot__cap">Online appointment &amp; check-up booking</div>
              </div>
              <div class="csd-subshot">
                <div class="csd-subshot__media">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-mobile%20-appointment.webp" alt="SNIMS appointment booking page on a phone" loading="lazy">
                </div>
                <div class="csd-subshot__cap">Booking &amp; WhatsApp on mobile</div>
              </div>
            </div>
          </div>

          <div class="csd-web-row csd-web-row--featured" style="--row-order: 2;">
            <div class="csd-web-row--featured__top csd-web-row--featured__top--reverse">
              <div class="csd-web-row__media">
                <div class="csd-shot">
                  <span class="csd-shot__bar">
                    <i></i><i></i><i></i>
                    <span class="csd-shot__url">academy.snims.org</span>
                  </span>
                  <span class="csd-shot__view">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-academy.webp" alt="The SNIMS medical college website: admissions, fees and NMC disclosures in one place for students and parents" loading="lazy">
                  </span>
                </div>
              </div>
              <div class="csd-web-row__content">
                <h3>The medical college website</h3>
                <div class="csd-web-row__desc">
                  <p>Built as the information centre for students and parents: admission details, fee structure, courses, faculty, and the mandatory disclosures the National Medical Commission requires every medical college to publish.</p>
                </div>
                <a href="https://academy.snims.org/" target="_blank" rel="noopener" class="csd-inst-link">
                  <span>Visit the site</span>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                </a>
              </div>
            </div>
            <div class="csd-web-row--featured__bottom">
              <div class="csd-subshot">
                <div class="csd-subshot__media">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-mc-admission.webp" alt="SNIMS medical college admissions page" loading="lazy">
                </div>
                <div class="csd-subshot__cap">Admissions &amp; fee structure</div>
              </div>
              <div class="csd-subshot">
                <div class="csd-subshot__media">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-mc-hostel.webp" alt="SNIMS medical college hostel &amp; campus facilities" loading="lazy">
                </div>
                <div class="csd-subshot__cap">Hostel &amp; campus facilities</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 5. Chapter 3, trust -->
      <section class="csd-sec csd-reveal" id="chapter-3">
        <p class="csd-eyebrow"><b>05</b>The trust</p>
        <h2 class="csd-h2">Chapter 3, a home for the trust</h2>
        <div class="csd-web-rows" style="margin-top: 24px;">
          <div class="csd-web-row" style="--row-order: 1;">
            <div class="csd-web-row__media">
              <div class="csd-shot">
                <span class="csd-shot__bar">
                  <i></i><i></i><i></i>
                  <span class="csd-shot__url">gct.snims.org</span>
                </span>
                <span class="csd-shot__view">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-gct.webp" alt="The trust website: present and past committee members on public record, and a private portal for members" loading="lazy">
                </span>
              </div>
            </div>
            <div class="csd-web-row__content">
              <h3>The trust website</h3>
              <div class="csd-web-row__desc">
                <p>SNIMS is run by the Gurudeva Charitable Trust. The trust needed its own space, separate from the hospital and the college.</p>
                <p>We built a website that publishes the trust committee, its current and past members, and announcements about committee elections, so anyone can see who has led the organisation and when. Behind a login, each member has an account and can communicate with other members through an official platform, instead of scattered phone calls and messages.</p>
              </div>
              <a href="https://gct.snims.org/" target="_blank" rel="noopener" class="csd-inst-link">
                <span>Visit the site</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- 6. Chapter 4, nursing -->
      <section class="csd-sec csd-reveal" id="chapter-4">
        <p class="csd-eyebrow"><b>06</b>Nursing &amp; admissions</p>
        <h2 class="csd-h2">Chapter 4, a new college, and admissions that moved online</h2>
        <div class="csd-web-rows" style="margin-top: 24px;">
          <div class="csd-web-row" style="--row-order: 1;">
            <div class="csd-web-row__media">
              <div class="csd-shot">
                <span class="csd-shot__bar">
                  <i></i><i></i><i></i>
                  <span class="csd-shot__url">nursing.snims.org</span>
                </span>
                <span class="csd-shot__view">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-nursing.webp" alt="SNIMS College of Nursing : a separate website for the new college" loading="lazy">
                </span>
              </div>
            </div>
            <div class="csd-web-row__content">
              <h3>SNIMS College of Nursing</h3>
              <div class="csd-web-row__desc">
                <p>When SNIMS started a nursing college, the trust came back to Digibeat. We built the nursing college a website of its own, and with it an online admission portal.</p>
              </div>
              <a href="https://nursing.snims.org/" target="_blank" rel="noopener" class="csd-inst-link">
                <span>Visit the site</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
              </a>
            </div>
          </div>

          <div class="csd-web-row csd-web-row--reverse" style="--row-order: 2;">
            <div class="csd-web-row__media">
              <div class="csd-shot">
                <span class="csd-shot__bar">
                  <i></i><i></i><i></i>
                  <span class="csd-shot__url">nursing.snims.org/admissions</span>
                </span>
                <span class="csd-shot__view">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims_nursing_admission.webp" alt="The nursing admission portal: online applications for students, one dashboard for the admissions office" loading="lazy">
                </span>
              </div>
            </div>
            <div class="csd-web-row__content">
              <h3>The nursing admission portal</h3>
              <div class="csd-web-row__desc">
                <p>Applicants now apply online, upload documents, and follow the status of their application, and the college office manages every application from one dashboard. The process is clearer for students and parents, and easier for the staff who run it.</p>
              </div>
              <a href="https://nursing.snims.org/" target="_blank" rel="noopener" class="csd-inst-link">
                <span>Visit the site</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- 7. Chapter 5, behind the scenes -->
      <section class="csd-sec csd-reveal" id="chapter-5">
        <p class="csd-eyebrow"><b>07</b>Behind the scenes</p>
        <h2 class="csd-h2">Chapter 5, the work nobody sees</h2>
        <div class="csd-prose-block">
          <p>Today, Digibeat looks after every SNIMS website, plus the career portal where the hospital publishes job openings and receives applications. We host the sites and manage all the domains.</p>
          <p>A hospital also needs technical work that never appears on a website. We set up secure subdomains so staff can reach applications installed on the hospital's own servers, and we help deploy the Android and iOS apps of the hospital's information system (HIS). New requests arrive every month, and the work continues.</p>
        </div>
      </section>

      <!-- 8. The results -->
      <section class="csd-sec csd-reveal" id="results">
        <p class="csd-eyebrow"><b>08</b>Impact</p>
        <h2 class="csd-h2">The results</h2>
        <div class="csd-prose-block">
          <p class="csd-lead">One basic website has become four websites and three portals, each built for the people who use it.</p>
        </div>
        <ul class="csd-results">
          <li><span class="ck" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>The hospital website draws 10,000+ visitors a month and takes online appointment and health package bookings.</span></li>
          <li><span class="ck" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>Students and parents find admissions, fees and NMC disclosures without calling the college.</span></li>
          <li><span class="ck" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>Nursing admissions run online from application to decision.</span></li>
          <li><span class="ck" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>One team in Kozhikode looks after all of it: websites, hosting, domains and in-house systems.</span></li>
        </ul>
      </section>

      <!-- 9. What was hard -->
      <section class="csd-sec csd-reveal" id="challenges">
        <p class="csd-eyebrow"><b>09</b>Challenge</p>
        <h2 class="csd-h2">What was hard</h2>
        <div class="csd-prose-block">
          <p>Each SNIMS institution has its own audience, staff and approvals, but they share one name. The challenge was keeping every site clearly separate in purpose, while making them feel like one family, linked to each other, with no information repeated or out of step.</p>
        </div>
      </section>

      <!-- 10. What SNIMS says -->
      <section class="csd-sec csd-reveal" id="testimonial">
        <p class="csd-eyebrow"><b>10</b>Client feedback</p>
        <h2 class="csd-h2">What SNIMS says</h2>
        <div class="csd-challenge">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9.6 5C6 6.6 3.5 9.9 3.5 14v5h6.6v-6.6H6.8c0-2.4 1.4-4.4 3.8-5.6L9.6 5zm10 0C16 6.6 13.5 9.9 13.5 14v5h6.6v-6.6h-3.3c0-2.4 1.4-4.4 3.8-5.6L19.6 5z"/></svg>
          <div class="csd-testimonial-body">
            <p>“Very satisfied with the work done by DigiBeat Online Solutions. The team redesigned our website to be faster, mobile-friendly, and more modern. They listened to our requirements, delivered on time, and were very responsive during the process. Highly recommended for reliable web development.”</p>
            <div class="csd-testimonial-author" style="margin-top: 24px; display: flex; align-items: center; gap: 16px;">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/testimonials/ajith.webp" alt="Mr. Ajith" style="width: 58px; height: 58px; border-radius: 50%; object-fit: cover; box-shadow: 0 4px 14px rgba(11, 20, 55, 0.12); border: 2px solid #ffffff; flex-shrink: 0;">
              <div>
                <div style="font-weight: 700; font-size: 16px; color: var(--cs-ink); line-height: 1.3;">Mr. Ajith</div>
                <div style="font-weight: 400; font-size: 14px; color: var(--cs-muted); margin-top: 3px; line-height: 1.4;">Head, IT Department, SNIMS Ernakulam</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 11. Built with -->
      <section class="csd-sec csd-reveal" id="tech">
        <p class="csd-eyebrow"><b>11</b>Stack</p>
        <h2 class="csd-h2">Built with</h2>
        <div class="csd-tech">
          <span class="csd-tech__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 16 4-4-4-4M6 8l-4 4 4 4M14.5 4l-5 16"/></svg></span>
          <div class="csd-tech__pills">
            <span style="display:inline-flex;align-items:center;gap:8px;"><svg viewBox="0 0 256 255" width="16" height="16" style="flex-shrink:0;" fill="#ffffff" aria-hidden="true"><path d="M18.124 127.5c0 43.296 25.16 80.711 61.646 98.442L27.594 82.986C21.525 96.589 18.124 111.643 18.124 127.5Zm183.221-5.52c0-13.517-4.856-22.879-9.02-30.166-5.545-9.01-10.742-16.64-10.742-25.65 0-10.054 7.626-19.414 18.368-19.414.485 0 .945.06 1.417.087C181.908 29.009 155.981 18.124 127.505 18.124c-38.213 0-71.832 19.606-91.39 49.302 2.566.077 4.985.131 7.039.131 11.44 0 29.15-1.388 29.15-1.388 5.897-.348 6.592 8.313.702 9.01 0 0-5.925.697-12.519 1.043l39.832 118.478 23.937-71.79-17.042-46.692c-5.89-.346-11.47-1.043-11.47-1.043-5.894-.345-5.203-9.357.691-9.01 0 0 18.064 1.388 28.811 1.388 11.44 0 29.15-1.388 29.15-1.388 5.901-.348 6.594 8.313.702 9.01 0 0-5.938.697-12.519 1.043l39.528 117.581 10.91-36.458c4.729-15.129 8.327-25.995 8.327-35.359ZM129.424 137.068 96.606 232.431c9.798 2.881 20.161 4.456 30.899 4.456 12.737 0 24.952-2.202 36.323-6.2-.294-.468-.56-.966-.779-1.507l-33.625-92.112Zm94.058-62.045c.47 3.484.737 7.224.737 11.247 0 11.1-2.073 23.577-8.317 39.178l-33.411 96.6c32.518-18.963 54.39-54.193 54.39-94.545.002-19.017-4.856-36.9-13.4-52.48ZM127.505 0C57.2 0 0 57.196 0 127.5c0 70.313 57.2 127.507 127.505 127.507 70.302 0 127.51-57.194 127.51-127.507C255.013 57.196 197.807 0 127.505 0Zm0 249.163c-67.08 0-121.658-54.578-121.658-121.662 0-67.08 54.576-121.654 121.658-121.654 67.078 0 121.652 54.574 121.652 121.654 0 67.084-54.574 121.662-121.652 121.662Z"/></svg>WordPress</span>
            <span style="display:inline-flex;align-items:center;gap:8px;"><img src="<?php echo get_template_directory_uri(); ?>/assets/logo/laravel.svg" alt="Laravel" style="width:16px;height:16px;object-fit:contain;">Laravel</span>
            <span style="display:inline-flex;align-items:center;gap:8px;"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>Online payments</span>
            <span style="display:inline-flex;align-items:center;gap:8px;"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>Member login</span>
            <span style="display:inline-flex;align-items:center;gap:8px;"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>Admission portal</span>
            <span style="display:inline-flex;align-items:center;gap:8px;"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>Career portal</span>
            <span style="display:inline-flex;align-items:center;gap:8px;"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>Hosting and domain management</span>
            <span style="display:inline-flex;align-items:center;gap:8px;"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>DNS and subdomains</span>
            <span style="display:inline-flex;align-items:center;gap:8px;"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>App store deployment</span>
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
          <a class="csd-card csd-reveal" style="--d:0.08s" href="<?php echo esc_url(home_url('/case-studies/elite-mission-hospital/')); ?>">
            <span class="csd-card__media">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/elite.webp" alt="Elite Mission Hospital" loading="lazy">
              <span class="csd-card__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </span>
            <span class="csd-card__chip">Healthcare · Multi-Specialty Hospital</span>
            <h3 class="csd-card__name">Elite Mission Hospital</h3>
            <p class="csd-card__role">Organising 30+ specialities and 80+ doctors into a website a patient can navigate in seconds.</p>
          </a>
          <a class="csd-card csd-reveal" style="--d:0.16s" href="<?php echo esc_url(home_url('/case-studies/rcfi/')); ?>">
            <span class="csd-card__media">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/logo.webp" alt="Relief and Charitable Foundation of India (RCFI)" loading="lazy">
              <span class="csd-card__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </span>
            <span class="csd-card__chip">Non-Profit · Custom ERP</span>
            <h3 class="csd-card__name">Relief and Charitable Foundation of India (RCFI)</h3>
            <p class="csd-card__role">from Excel sheets to one system for 10,000+ charity applications a year</p>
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
          <h2>Running a hospital with a college or trust behind it?</h2>
          <p>We can plan how each part of your organisation should appear online, and look after every site, domain and system from one place. Start with a free check of your current websites.</p>
        </div>
        <div class="csd-cta__actions">
          <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="csd-btn csd-btn--white">
            Get a free website check <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="csd-cta-link-light">
            Talk to us about your institution <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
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
  var facts = document.querySelector('.csd-hero__facts');
  var heroInner = document.querySelector('.csd-hero__inner');
  function fitHero() {
    if (!hero || (!facts && !heroInner)) return;
    hero.style.setProperty('--fit', '1');

    var heroTop = hero.getBoundingClientRect().top + window.scrollY;
    hero.style.minHeight = Math.max(420, window.innerHeight - heroTop) + 'px';

    var gap = facts ? (parseFloat(getComputedStyle(facts).marginBottom) || 0)
                    : (parseFloat(getComputedStyle(heroInner).paddingBottom) || 0);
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
