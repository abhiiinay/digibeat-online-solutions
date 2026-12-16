<?php
/**
 * Template Name: Case Studies Archive
 * Slug: case-studies
 * URL: /case-studies/
 */
$active_page = 'case-studies';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!current_theme_supports('title-tag')): ?>
<title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : 'Case Studies — Digibeat'; ?></title>
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; }

  /* If you have licensed Helix font files, uncomment and point at them: */
  /*
  @font-face {
    font-family: 'Helix';
    src: url('/fonts/Helix-Regular.woff2') format('woff2');
    font-weight: 400;
    font-display: swap;
  }
  @font-face {
    font-family: 'Helix';
    src: url('/fonts/Helix-Medium.woff2') format('woff2');
    font-weight: 600;
    font-display: swap;
  }
  */

  :root {
    --cs-bg: #ffffff;
    --cs-panel: #f4f5fa;
    --cs-ink: #14142b;
    --cs-muted: #64687a;
    --cs-line: #e6e8f2;
    --cs-accent: #3d5afe;
    --cs-accent-deep: #1f2a78;
    --cs-accent-soft: rgba(61,90,254,0.08);
    --cs-accent-soft-strong: rgba(61,90,254,0.14);
    --cs-header-h: 76px;
    --cs-drawer-pad: 40px;

    --font-heading: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --font-body: 'Helix', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  }

  html { scroll-behavior: smooth; }

  html, body {
    max-width: 100%;
    overflow-x: hidden;
    background: #ffffff !important;
    color: var(--cs-ink);
    font-family: var(--font-body);
  }

  body { padding-top: var(--cs-header-h); }
  body.cs-lock { overflow: hidden; }

  #cs-header-wrap {
    position: fixed;
    top: 0; left: 0; width: 100%;
    z-index: 1000;
    background: #ffffff;
    border-bottom: 1px solid var(--cs-line);
  }

  img, svg { max-width: 100%; height: auto; }

  h1, h2, h3, h4, h5 { font-family: var(--font-heading); }

  .cs-wrap { width: 100%; max-width: 1400px; margin: 0 auto; padding: 0 32px; }

  .cs-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 28px;
    border-radius: 999px;
    background: var(--cs-accent);
    color: #ffffff;
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 14.5px;
    border: none;
    white-space: nowrap;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.15s ease, background 0.15s ease;
  }
  .cs-btn-primary:hover { background: var(--cs-accent-deep); transform: translateY(-1px); }
  .cs-btn-primary svg {
    width: 16px;
    height: 16px;
    stroke: currentColor;
    flex-shrink: 0;
    transition: transform 0.15s ease;
  }
  .cs-btn-primary:hover svg {
    transform: translateX(4px);
  }

  .cs-btn-outline {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 30px;
    border-radius: 999px;
    background: transparent;
    color: var(--cs-ink);
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 14.5px;
    border: 1px solid var(--cs-line);
    text-decoration: none;
    cursor: pointer;
    transition: border-color 0.15s ease, color 0.15s ease, gap 0.15s ease;
  }
  .cs-btn-outline svg { width: 16px; height: 16px; stroke: currentColor; transition: transform 0.15s ease; }
  .cs-btn-outline:hover { border-color: var(--cs-accent); color: var(--cs-accent); gap: 14px; }

  /* ================= HERO — About-page intro layout ================= */
  .cs-hero { background: #ffffff; padding-top: 96px; padding-bottom: 72px; }
  .cs-hero__label {
    display: block; margin: 0 0 18px;
    font-family: var(--font-heading); font-size: 14px; font-weight: 600;
    color: var(--cs-accent); letter-spacing: 0;
  }
  .cs-hero h1 {
    font-size: clamp(44px, 7.6vw, 112px); font-weight: 700; line-height: .98;
    letter-spacing: -.05em; color: #0b0b0e; margin: 0 0 64px; max-width: 13ch;
  }
  .cs-hero h1 span.blue-text { color: var(--cs-accent); }
  .cs-hero__row {
    display: grid; grid-template-columns: 1fr 1.2fr; gap: 64px;
    padding-top: 32px; border-top: 1px solid var(--cs-line);
  }
  .cs-hero p.cs-hero__sub { margin: 0 0 28px; font-size: 19px; line-height: 1.6; color: #0b0b0e; max-width: 40ch; }
  .cs-hero__actions { display: flex; align-items: center; gap: 16px; }
  .cs-hero__metrics { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; align-self: start; }
  .cs-metric { padding-top: 22px; border-top: 2px solid #0b0b0e; }
  .cs-metric:nth-child(2) { border-top-color: var(--cs-accent); }
  .cs-metric:nth-child(3) { border-top-color: #00b57a; }
  .cs-metric__value {
    font-family: var(--font-heading); font-size: clamp(44px, 4.6vw, 72px); font-weight: 700;
    line-height: 1; letter-spacing: -.05em; color: #0b0b0e; font-variant-numeric: tabular-nums;
  }
  .cs-metric__label { margin-top: 12px; font-size: 15px; color: #4a4a52; }

  /* load-in, same easing as the About page reveal */
  .cs-hero .cs-rv { animation: cs-rv .8s cubic-bezier(.16,1,.3,1) both; animation-delay: var(--d, 0s); }
  @keyframes cs-rv { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: none; } }
  @media (prefers-reduced-motion: reduce) { .cs-hero .cs-rv { animation: none; } }

  /* ================= PAGE HEAD (forced white) ================= */
  .cs-page-head-section { background: #ffffff !important; position: relative; z-index: 10; }
  .cs-page-head {
    padding: 8px 0 36px;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
    background: #ffffff;
    scroll-margin-top: calc(var(--cs-header-h) + 20px);

    /* Scroll reveal initial state */
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.8s cubic-bezier(0.25, 1, 0.5, 1), 
                transform 0.8s cubic-bezier(0.25, 1, 0.5, 1);
  }
  .cs-page-head.is-visible {
    opacity: 1;
    transform: translateY(0);
  }
  .cs-page-head__title { display: flex; align-items: baseline; gap: 10px; }
  .cs-page-head h2 {
    font-weight: 800;
    font-size: clamp(30px, 4vw, 40px);
    letter-spacing: -0.02em;
    line-height: 1;
    margin: 0;
    color: var(--cs-ink) !important;
  }
  .cs-page-head__count { font-size: 17px; font-weight: 600; color: var(--cs-accent); }

  .cs-filters { display: flex; gap: 12px; flex-wrap: wrap; }
  .cs-filter { position: relative; }
  .cs-filter__btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 18px;
    border-radius: 999px;
    border: 1px solid var(--cs-line);
    background: #fff;
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 14px;
    color: var(--cs-ink);
    cursor: pointer;
    transition: border-color 0.15s ease;
  }
  .cs-filter__btn:hover, .cs-filter__btn.is-open { border-color: var(--cs-accent); }
  .cs-filter__btn svg { width: 14px; height: 14px; stroke: currentColor; transition: transform 0.15s ease; }
  .cs-filter__btn.is-open svg.cs-chevron { transform: rotate(180deg); }
  .cs-filter__count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 18px; height: 18px;
    padding: 0 5px;
    border-radius: 999px;
    background: var(--cs-ink);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
  }

  .cs-filter__panel {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    min-width: 220px;
    background: #fff;
    border: 1px solid var(--cs-line);
    border-radius: 16px;
    box-shadow: 0 16px 40px rgba(20,20,40,0.12);
    padding: 14px;
    display: none;
    flex-direction: column;
    gap: 2px;
    z-index: 50;
  }
  .cs-filter__panel.is-open { display: flex; }
  .cs-filter__option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 8px;
    border-radius: 10px;
    cursor: pointer;
    font-size: 14px;
    color: var(--cs-ink);
  }
  .cs-filter__option:hover { background: var(--cs-panel); }
  .cs-filter__option input { accent-color: var(--cs-accent); width: 16px; height: 16px; }
  .cs-filter__clear {
    margin-top: 6px;
    padding-top: 10px;
    border-top: 1px solid var(--cs-line);
    text-align: left;
    background: none;
    border-left: none; border-right: none; border-bottom: none;
    font-family: var(--font-heading);
    font-size: 13px;
    font-weight: 600;
    color: var(--cs-accent);
    cursor: pointer;
  }

  /* ================= GRID ================= */
  .cs-list { background: #ffffff; padding: 0 0 100px; }

  .cs-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px 32px;
  }

  /* Card — matches index.php case study card style */
  .cs-card {
    background: #ffffff;
    border: 1px solid rgba(61, 90, 254, 0.12);
    border-radius: 20px;
    overflow: hidden;
    position: relative;
    cursor: pointer;
    box-shadow: 0 8px 30px rgba(61, 90, 254, 0.04);
    display: flex;
    flex-direction: column;
    text-align: left;
    font-family: var(--font-body);
    color: inherit;
    padding: 0;
    text-decoration: none;

    /* Scroll reveal initial state */
    opacity: 0;
    transform: translateY(40px);
    transition: opacity 0.8s cubic-bezier(0.25, 1, 0.5, 1), 
                transform 0.8s cubic-bezier(0.25, 1, 0.5, 1),
                border-color 0.4s ease, 
                box-shadow 0.4s ease;
  }
  .cs-card.is-visible {
    opacity: 1;
    transform: translateY(0);
  }
  .cs-card.is-visible:hover {
    border-color: rgba(61, 90, 254, 0.4);
    box-shadow: 0 20px 40px rgba(61, 90, 254, 0.12);
    transform: translateY(-6px);
  }

  /* Corner tech brackets */
  .cs-card__bracket {
    position: absolute;
    width: 10px;
    height: 10px;
    border: 1.5px solid rgba(61, 90, 254, 0.3);
    pointer-events: none;
    z-index: 10;
    opacity: 0.7;
    transition: all 0.3s ease;
  }
  .cs-card:hover .cs-card__bracket { border-color: rgba(61, 90, 254, 1); opacity: 1; }
  .cs-card__bracket-tl { top: 12px; left: 12px; border-right: none; border-bottom: none; }
  .cs-card__bracket-tr { top: 12px; right: 12px; border-left: none; border-bottom: none; }
  .cs-card__bracket-bl { bottom: 12px; left: 12px; border-right: none; border-top: none; }
  .cs-card__bracket-br { bottom: 12px; right: 12px; border-left: none; border-top: none; }

  /* Laser sweep on hover */
  .cs-card::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, transparent, #3d5afe, transparent);
    box-shadow: 0 0 12px #3d5afe;
    opacity: 0;
    pointer-events: none;
    z-index: 11;
  }
  .cs-card:hover::after {
    animation: cs-card-laser-pg 1.5s ease-in-out infinite;
  }
  @keyframes cs-card-laser-pg {
    0% { top: 0%; opacity: 0; }
    10% { opacity: 1; }
    90% { opacity: 1; }
    100% { top: 100%; opacity: 0; }
  }

  .cs-card__media {
  position: relative;
  aspect-ratio:  16 / 9;
  overflow: hidden;
  background: #f1f5f9;
  border-bottom: 1px solid rgba(61, 90, 254, 0.08);
  margin-bottom: 0;
}
  .cs-card__media img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
    opacity: 0.95;
    transition: transform 0.5s ease, opacity 0.5s ease;
  }
  .cs-card:hover .cs-card__media img { transform: scale(1.05); opacity: 1; }

  .cs-card__body {
    padding: 24px 26px 28px;
    position: relative;
  }

  .cs-card__chip {
    display: inline-flex;
    align-items: center;
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(61, 90, 254, 0.08);
    font-size: 11px;
    font-weight: 700;
    color: #3d5afe;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-bottom: 12px;
  }

  .cs-card__name {
    font-family: 'Inter', sans-serif;
    font-size: 19px;
    font-weight: 700;
    letter-spacing: -0.01em;
    line-height: 1.35;
    color: #0b1437;
    margin: 0 0 8px;
  }

  .cs-card__role {
    font-size: 14px;
    color: #64748b;
    line-height: 1.55;
    margin: 0;
  }

  .cs-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    color: var(--cs-muted);
    font-size: 15px;
  }



  /* ================= CTA ================= */
  .cs-cta-wrap { background: #ffffff; padding: 40px 0 100px; }
  .cs-cta {
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    max-width: 1336px;
    margin: 0 auto;
    padding: 60px 52px;
    background: #0e0e16;
    border: 1px solid #22222f;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 32px;
    flex-wrap: wrap;
  }
  .cs-cta::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(460px 260px at 88% 12%, rgba(61,90,254,0.4), transparent 70%);
    pointer-events: none;
  }
  .cs-cta__text { position: relative; z-index: 1; max-width: 580px; }
  .cs-cta h2 {
    font-size: clamp(24px, 3.2vw, 34px);
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #ffffff;
    margin: 0 0 12px;
    line-height: 1.2;
  }
  .cs-cta p { color: #b7b9c9; font-size: 15px; line-height: 1.7; margin: 0; font-family: var(--font-body); }
  .cs-cta .cs-btn-primary { position: relative; z-index: 1; flex-shrink: 0; }

  /* ================= Responsive ================= */
  @media (max-width: 1024px) {
    .cs-hero { padding-top: 80px; }
    .cs-hero h1 { margin-bottom: 48px; }
    .cs-hero__row { grid-template-columns: 1fr; gap: 44px; }
  }

  @media (max-width: 980px) {
    .cs-grid { grid-template-columns: 1fr 1fr; }
    .cs-drawer { width: 70%; }
  }

  @media (max-width: 640px) {
    :root { --cs-drawer-pad: 22px; }
    .cs-hero { padding-top: 52px; padding-bottom: 48px; }
    .cs-hero h1 { font-size: clamp(38px, 11vw, 56px); margin-bottom: 32px; letter-spacing: -.045em; }
    .cs-hero__row { grid-template-columns: 1fr; gap: 24px; padding-top: 24px; }
    .cs-hero p.cs-hero__sub { font-size: 17px; }
    .cs-hero__metrics { grid-template-columns: 1fr; gap: 0; }
    .cs-metric { display: flex; align-items: baseline; justify-content: space-between; gap: 16px; padding: 16px 0; border-top-width: 1px; }
    .cs-metric:last-child { border-bottom: 1px solid var(--cs-line); }
    .cs-metric__value { font-size: clamp(44px, 13vw, 56px); }
    .cs-metric__label { margin-top: 0; text-align: right; font-size: 14px; }
    .cs-wrap { padding: 0 20px; }
    .cs-page-head { padding: 4px 0 28px; flex-direction: column; align-items: flex-start; }
    .cs-grid { grid-template-columns: 1fr; gap: 32px; }
    .cs-drawer { width: 100%; }
    .cs-drawer__visit span { display: none; }
    .cs-drawer__footer .cs-btn-outline span { display: inline; }
    .cs-drawer__footer { flex-wrap: nowrap; }
    .cs-cta-wrap { padding: 24px 0 64px; }
    .cs-cta { margin: 0 18px; padding: 36px 26px; flex-direction: column; align-items: flex-start; text-align: left; }
    .cs-cta .cs-btn-primary { width: 100%; justify-content: center; }
  }

  @media (max-width: 480px) {
    .cs-wrap { padding: 0 16px; }
    .cs-cta { margin: 0 14px; padding: 28px 20px; border-radius: 18px; }
    .cs-drawer__footer .cs-btn-outline { padding: 12px 18px; font-size: 13.5px; }
  }


</style>
  <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
<?php wp_head(); ?>
</head>
<body>
<?php wp_body_open(); ?>
<div id="cs-header-wrap"><?php include get_template_directory() . '/header.php'; ?></div>

<!-- ============ HERO ============ -->
<section class="cs-hero">
  <div class="cs-wrap">
    <!-- <p class="cs-hero__label cs-rv">DATA STREAM // ACTIVE STATE</p> -->
<h1 class="cs-rv" style="--d:.05s">
  Websites &amp; Digital Systems Built <br>
   for <span class="blue-text">Proven Performance</span>
</h1>    <div class="cs-hero__row cs-rv" style="--d:.15s">
      <div>
        <p class="cs-hero__sub">
          At Digibeat, every project is a partnership. Explore how our strategies, designs, and solutions help businesses overcome challenges, accelerate growth, and build elite digital experiences.
        </p>
        <div class="cs-hero__actions">
          <button type="button" class="cs-btn-outline" id="cs-scroll-list" style="border-color: #3d5afe; color: #3d5afe;">
            Explore Case Studies
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </button>
        </div>
      </div>
      <div class="cs-hero__metrics">
        <div class="cs-metric"><div class="cs-metric__value" data-target="50" data-suffix="+">50+</div><div class="cs-metric__label">Projects Delivered</div></div>
        <div class="cs-metric"><div class="cs-metric__value" data-target="98" data-suffix="%">98%</div><div class="cs-metric__label">Client Satisfaction</div></div>
        <div class="cs-metric"><div class="cs-metric__value" data-target="12" data-suffix="+">12+</div><div class="cs-metric__label">Industries Served</div></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ PAGE HEAD ============ -->
<section class="cs-wrap cs-page-head-section">
  <div class="cs-page-head" id="cs-list">
    <div class="cs-page-head__title">
      <h2>Case Studies</h2>
    </div>

    <div class="cs-filters">
      <div class="cs-filter" id="cs-filter-industry">
        <button type="button" class="cs-filter__btn">
          Industries
          <span class="cs-filter__count" id="cs-industry-count" style="display:none;">0</span>
          <svg class="cs-chevron" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
        </button>
        <div class="cs-filter__panel" id="cs-industry-panel"></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ GRID ============ -->
<section class="cs-list">
  <div class="cs-wrap">
    <div class="cs-grid" id="cs-grid"></div>
  </div>
</section>

<!-- ============ DRAWER ============ -->
<!-- Slider drawer removed completely -->

<!-- ============ CTA ============ -->
<section class="cs-cta-wrap">
  <div class="cs-cta">
    <div class="cs-cta__text">
      <h2>Your success could be our next case study.</h2>
      <p>
        Whether you need a website, a marketing strategy, or a complete brand
        transformation, we're here to turn your vision into real results.
      </p>
    </div>
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="cs-btn-primary">
      Contact Us
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
    </a>
  </div>
</section>

<script>
(function () {
  var INDUSTRY_OPTIONS = [
    'Healthcare, Hospitals & Wellness',
    'Education & Training',
    'Construction, Real Estate & Interior Design',
    'Food & Agriculture',
    'Hospitality & Commercial Equipment',
    'Non-Profit & Social Welfare',
    'Finance & Accounting',
    'Careers & Employment',
    'Matrimonial Services'
  ];

  var caseStudies = [
    {
        "id": "baby-memorial-hospital",
        "industry": "Healthcare, Hospitals & Wellness",
        "title": "Baby Memorial Hospital",
        "tag": "Healthcare \u00b7 Hospital & Colleges",
        "tagline": "4 websites, 300+ email accounts and 150+ domains, looked after by one team.",
        "cardImage": "<?php echo get_template_directory_uri(); ?>/assets/images/bmh-logo.webp"
    },
    {
        "id": "snims-hospital",
        "industry": "Healthcare, Hospitals & Wellness",
        "title": "SNIMS Hospital",
        "tag": "Healthcare \u00b7 Medical College Hospital",
        "tagline": "Turning a complex multi-specialty institution into a simple, fast digital front door.",
        "cardImage": "<?php echo get_template_directory_uri(); ?>/assets/images/sreena.webp"
    },
    {
        "id": "elite-mission-hospital",
        "industry": "Healthcare, Hospitals & Wellness",
        "title": "Elite Mission Hospital",
        "tag": "Healthcare \u00b7 Multi-Specialty Hospital",
        "tagline": "Organising 30+ specialities and 80+ doctors into a website a patient can navigate in seconds.",
        "cardImage": "<?php echo get_template_directory_uri(); ?>/assets/images/elite.webp"
    },
    {
        "id": "rcfi",
        "industry": "Non-Profit & Social Welfare",
        "title": "Relief and Charitable Foundation of India (RCFI)",
        "tag": "Non-Profit \u00b7 Custom ERP",
        "tagline": "from Excel sheets to one system for 10,000+ charity applications a year",
        "cardImage": "<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/logo.webp"
    }
];

  var state = { industries: new Set(), current: [] };

  var grid = document.getElementById('cs-grid');
  var countEl = document.getElementById('cs-count');

  function buildFilterPanel(panelId, selectedSet, countId, values) {
    var panel = document.getElementById(panelId);
    panel.innerHTML = values.map(function (v, i) {
      var id = panelId + '-opt-' + i;
      return '<label class="cs-filter__option" for="' + id + '">' +
             '<input type="checkbox" id="' + id + '" value="' + v + '"> ' + v +
             '</label>';
    }).join('') + (values.length ? '<button type="button" class="cs-filter__clear" data-clear="' + panelId + '">Clear</button>' : '<div style="padding:8px;color:var(--cs-muted);font-size:13.5px;">No options yet</div>');

    panel.querySelectorAll('input[type=checkbox]').forEach(function (box) {
      box.addEventListener('change', function () {
        if (box.checked) { selectedSet.add(box.value); } else { selectedSet.delete(box.value); }
        document.getElementById(countId).style.display = selectedSet.size ? 'inline-flex' : 'none';
        document.getElementById(countId).textContent = selectedSet.size;
        render();
      });
    });
    var clearBtn = panel.querySelector('[data-clear]');
    if (clearBtn) {
      clearBtn.addEventListener('click', function () {
        selectedSet.clear();
        panel.querySelectorAll('input[type=checkbox]').forEach(function (b) { b.checked = false; });
        document.getElementById(countId).style.display = 'none';
        render();
      });
    }
  }

  function matchesFilters(cs) {
    return state.industries.size === 0 || state.industries.has(cs.industry);
  }

  function render() {
    var filtered = caseStudies.filter(matchesFilters);
    state.current = filtered;
    if (countEl) countEl.textContent = '(' + filtered.length + ')';

    if (!filtered.length) {
      grid.innerHTML = '<p class="cs-empty">No case studies match those filters yet.</p>';
      return;
    }

    grid.innerHTML = filtered.map(function (cs) {
      return '<a href="<?php echo esc_url(home_url('/case-studies/')); ?>' + cs.id + '/" class="cs-card" aria-label="View ' + cs.title + ' details">' +
        '<div class="cs-card__bracket cs-card__bracket-tl"></div>' +
        '<div class="cs-card__bracket cs-card__bracket-tr"></div>' +
        '<div class="cs-card__bracket cs-card__bracket-bl"></div>' +
        '<div class="cs-card__bracket cs-card__bracket-br"></div>' +
        '<div class="cs-card__media">' +
          '<img src="' + cs.cardImage + '" alt="' + cs.title + '" loading="lazy">' +
        '</div>' +
        '<div class="cs-card__body">' +
          '<span class="cs-card__chip">' + cs.tag + '</span>' +
          '<h3 class="cs-card__name">' + cs.title + '</h3>' +
          '<p class="cs-card__role">' + cs.tagline + '</p>' +
        '</div>' +
      '</a>';
    }).join('');

    var cards = grid.querySelectorAll('.cs-card');
    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    cards.forEach(function (card) {
      revealObserver.observe(card);
    });
  }

  /* -------------------- filter dropdown open/close -------------------- */
  function wireDropdown(filterId) {
    var wrap = document.getElementById(filterId);
    var btn = wrap.querySelector('.cs-filter__btn');
    var panel = wrap.querySelector('.cs-filter__panel');
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var willOpen = !panel.classList.contains('is-open');
      document.querySelectorAll('.cs-filter__panel').forEach(function (p) { p.classList.remove('is-open'); });
      document.querySelectorAll('.cs-filter__btn').forEach(function (b) { b.classList.remove('is-open'); });
      if (willOpen) { panel.classList.add('is-open'); btn.classList.add('is-open'); }
    });
  }
  document.addEventListener('click', function () {
    document.querySelectorAll('.cs-filter__panel').forEach(function (p) { p.classList.remove('is-open'); });
    document.querySelectorAll('.cs-filter__btn').forEach(function (b) { b.classList.remove('is-open'); });
  });

  /* -------------------- hero scroll button -------------------- */
  var scrollBtn = document.getElementById('cs-scroll-list');
  var listAnchor = document.getElementById('cs-list');
  if (scrollBtn && listAnchor) {
    scrollBtn.addEventListener('click', function () {
      listAnchor.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }

  /* -------------------- init -------------------- */
  buildFilterPanel('cs-industry-panel', state.industries, 'cs-industry-count', INDUSTRY_OPTIONS);
  wireDropdown('cs-filter-industry');
  render();

  // Scroll reveal for page head
  var pageHead = document.getElementById('cs-list');
  if (pageHead) {
    var headObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          headObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -20px 0px' });
    headObserver.observe(pageHead);
  }

  /* -------------------- hero metrics count up -------------------- */
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var metrics = document.querySelectorAll('.cs-metric__value');
  if (metrics.length && !reduceMotion) {
    metrics.forEach(function (m) { m.textContent = '0' + m.getAttribute('data-suffix'); });
    setTimeout(function () {
      metrics.forEach(function (m) {
        var target = parseInt(m.getAttribute('data-target'), 10), suffix = m.getAttribute('data-suffix'), start = null;
        function tick(now) {
          if (!start) start = now;
          var p = Math.min((now - start) / 1600, 1);
          m.textContent = Math.floor((1 - Math.pow(1 - p, 3)) * target) + suffix;
          if (p < 1) requestAnimationFrame(tick); else m.textContent = target + suffix;
        }
        requestAnimationFrame(tick);
      });
    }, 400);
  }

  /* -------------------- header height sync -------------------- */
  var headerWrap = document.getElementById('cs-header-wrap');
  function syncHeaderHeight() {
    if (!headerWrap) return;
    var h = headerWrap.offsetHeight;
    if (h > 0) { document.documentElement.style.setProperty('--cs-header-h', h + 'px'); }
  }
  syncHeaderHeight();
  window.addEventListener('resize', syncHeaderHeight);
  window.addEventListener('load', syncHeaderHeight);
})();
</script>
</body>
<?php include get_template_directory() . '/footer.php'; ?>
</html>