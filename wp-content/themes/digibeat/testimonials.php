<?php
// ── Testimonials data ─────────────────────────────────────────────────────────
require_once __DIR__ . '/testimonials-data.php';

$active_page = 'testimonials';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if (!current_theme_supports('title-tag')): ?>
  <title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : 'Testimonials – Digibeat Online Solutions'; ?></title>
  <?php endif; ?>

<style>
  /* ── Root tokens ─────────────────────────────────────────── */
  :root {
    --ts-bg: #ffffff;
    --ts-navy: #0B1437;
    --ts-blue-1: #2563EB;
    --ts-blue-2: #4F46FF;
    --ts-badge-bg: #EEF4FF;
    --ts-body: #667085;
    --ts-border: rgba(11, 20, 55, 0.08);
    --ts-display: 'Inter', sans-serif;
    --ts-script: 'Sora', cursive;
    --ts-label: 'Poppins', sans-serif;
    --ts-ease: cubic-bezier(.16,.84,.44,1);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: #ffffff;
    color: var(--ts-navy);
    font-family: 'Hellix', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  }
  h1, h2, h3, h4, h5, h6 {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
  }
  body.ts-lock { overflow: hidden; }

  /* ── Hero ─────────────────────────────────────────────────── */
  .tm-hero {
    height: 300px;
    min-height: 300px;
    background-image:
      linear-gradient(rgba(0,0,0,0.42), rgba(0,0,0,0.58)),
      url('<?php echo get_template_directory_uri(); ?>/assets/images/testimonails-bannerr.webp');
    background-size: cover;
    background-position: center top;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    padding: 0 80px;
    position: relative;
  }
  @media (max-width: 767.98px) {
    .tm-hero { height: 240px; min-height: 240px; padding: 0 24px; }
  }
  .tm-hero__content { max-width: 700px; }
  .tm-hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.22);
    backdrop-filter: blur(8px);
    border-radius: 999px;
    padding: 6px 16px 6px 12px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #ffffff;
    margin-bottom: 18px;
  }
  .tm-hero__eyebrow svg { width: 14px; height: 14px; flex-shrink: 0; stroke: #ffffff; }
  .tm-hero__title {
    font-size: clamp(34px, 5.5vw, 58px);
    font-weight: 500;
    line-height: 1.15;
    color: #ffffff;
    letter-spacing: -0.03em;
    text-shadow: 0 2px 12px rgba(0,0,0,0.18);
    font-family: 'Inter', sans-serif !important;
  }

  /* ── Breadcrumbs ─────────────────────────────────────────── */
  .tm-crumbs-bar {
    border-bottom: 1px solid rgba(11,20,55,0.07);
    background: #fff;
  }
  .tm-crumbs {
    max-width: 1320px;
    margin: 0 auto;
    padding: 14px 24px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #64748b;
    font-family: 'Inter', sans-serif;
  }
  .tm-crumbs a { color: #64748b; text-decoration: none; transition: color .2s; }
  .tm-crumbs a:hover { color: var(--ts-blue-2); }
  .tm-crumbs span { color: var(--ts-navy); font-weight: 500; }

  /* ── Intro block ─────────────────────────────────────────── */
  .tm-intro-wrap {
    background: #ffffff;
    border-bottom: 1px solid rgba(11,20,55,0.06);
  }
  .tm-intro {
    max-width: 1320px;
    margin: 0 auto;
    padding: 72px 24px 56px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 64px;
    align-items: center;
  }
  @media (max-width: 767.98px) {
    .tm-intro { grid-template-columns: 1fr; gap: 32px; padding: 48px 24px 40px; }
  }
  .tm-intro__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--ts-badge-bg);
    padding: 8px 16px 8px 12px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--ts-blue-1);
    margin-bottom: 22px;
  }
  .tm-intro__eyebrow svg { width: 13px; height: 13px; }
  .tm-intro__heading {
    font-size: clamp(32px, 4vw, 52px);
    font-weight: 700;
    line-height: 1.1;
    letter-spacing: -0.02em;
    color: var(--ts-navy);
  }
  .tm-intro__heading em {
    font-style: normal;
    background: linear-gradient(120deg, var(--ts-blue-1) 0%, var(--ts-blue-2) 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .tm-intro__text {
    font-size: 17px;
    line-height: 1.85;
    color: var(--ts-body);
    margin-bottom: 22px;
  }
  .tm-intro__text:last-child { margin-bottom: 0; }

  /* ── Stats row ───────────────────────────────────────────── */
  .tm-stats {
    background: #ffffff;
    border-top: 1px solid rgba(11,20,55,0.07);
    border-bottom: 1px solid rgba(11,20,55,0.07);
    padding: 52px 24px;
  }
  .tm-stats__inner {
    max-width: 1320px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    text-align: center;
  }
  @media (max-width: 640px) {
    .tm-stats__inner { grid-template-columns: 1fr; gap: 32px; }
  }
  .tm-stats__num {
    font-size: clamp(38px, 5vw, 56px);
    font-weight: 800;
    color: var(--ts-navy);
    line-height: 1;
    margin-bottom: 8px;
    letter-spacing: -0.03em;
  }
  .tm-stats__num span { color: var(--ts-blue-2); }
  .tm-stats__label {
    font-size: 14.5px;
    color: var(--ts-body);
    font-weight: 500;
  }

  /* ── Cards section ───────────────────────────────────────── */
  .tm-cards-section {
    padding: 96px 0 120px;
    background: #ffffff;
  }
  .tm-section-header {
    text-align: center;
    max-width: 640px;
    margin: 0 auto 64px;
    padding: 0 24px;
  }
  .tm-section-header .ts-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px 9px 14px;
    border-radius: 999px;
    background: var(--ts-badge-bg);
    font-weight: 600;
    font-size: 12px;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--ts-blue-1);
    margin-bottom: 22px;
  }
  .tm-section-header .ts-badge svg { width: 14px; height: 14px; }
  .tm-section-header h2 {
    font-size: clamp(30px, 4vw, 48px);
    font-weight: 700;
    color: var(--ts-navy);
    line-height: 1.1;
    letter-spacing: -0.02em;
    margin-bottom: 16px;
  }
  .tm-section-header p {
    font-size: 17px;
    color: var(--ts-body);
    line-height: 1.8;
  }

  .tm-grid-wrap {
    max-width: 1320px;
    margin: 0 auto;
    padding: 0 24px;
  }
  .tm-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 32px;
  }
  @media (max-width: 900px) { .tm-grid { grid-template-columns: repeat(2, 1fr); } }
  @media (max-width: 560px) { .tm-grid { grid-template-columns: 1fr; } }

  /* ── Cards (mirror of index.php ts-card) ─────────────────── */
  .ts-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 24px -10px rgba(11,20,55,0.15);
    cursor: pointer;
    opacity: 0;
    transform: translateY(32px);
    transition: opacity .6s ease, transform .6s ease, box-shadow .4s var(--ts-ease);
  }
  .ts-card.visible { opacity: 1; transform: translateY(0); }
  .ts-card:hover { transform: translateY(-6px); box-shadow: 0 16px 32px -10px rgba(11,20,55,0.22); }

  .ts-card__media {
    position: relative;
    aspect-ratio: 4/3;
    overflow: hidden;
    background: #0b1437;
  }
  .ts-card__media img {
    width: 100%; height: 100%;
    object-fit: cover; display: block;
    transition: transform .5s var(--ts-ease);
  }
  .ts-card:hover .ts-card__media img { transform: scale(1.05); }

  /* ── Card Arrow Mark to open drawer ─────────────────────── */
  .ts-card__arrow {
    position: absolute;
    right: 14px;
    bottom: 14px;
    z-index: 3;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(11, 20, 55, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--ts-navy);
    box-shadow: 0 4px 14px rgba(11, 20, 55, 0.16);
    transition: all 0.3s cubic-bezier(.16,.84,.44,1);
    pointer-events: none;
  }
  .ts-card__arrow svg {
    width: 17px;
    height: 17px;
    stroke: currentColor;
    transition: transform 0.3s cubic-bezier(.16,.84,.44,1);
  }
  .ts-card:hover .ts-card__arrow {
    background: var(--ts-blue-2);
    border-color: var(--ts-blue-2);
    color: #ffffff;
    transform: scale(1.08);
    box-shadow: 0 8px 22px rgba(79, 70, 255, 0.36);
  }
  .ts-card:hover .ts-card__arrow svg {
    transform: translate(2px, -2px);
  }

  /* "Read Story": black text, stays black on hover */
  .ts-card__cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px solid rgba(11, 20, 55, 0.06);
    font-size: 13.5px;
    font-weight: 600;
    color: #000000;
    transition: gap 0.25s ease, color 0.25s ease;
  }
  .ts-card__cta svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    transition: transform 0.25s ease;
  }
  .ts-card:hover .ts-card__cta {
    color: #000000;
    gap: 12px;
  }
  .ts-card:hover .ts-card__cta svg {
    transform: translateX(3px);
  }

  .ts-card__body { padding: 26px 28px 30px; }
  .ts-card__tag {
    display: block;
    font-size: 12px; font-weight: 700; letter-spacing: .08em;
    text-transform: uppercase; color: var(--ts-blue-1); margin-bottom: 10px;
  }
  .ts-card__name { font-size: 20px; font-weight: 400; color: var(--ts-navy); margin-bottom: 4px; }
  /* Designation: #2563EB */
  .ts-card__role { font-size: 13.5px; font-weight: 500; color: #2563EB; margin-bottom: 14px; }
  .ts-card__desc {
    font-size: 14.5px; line-height: 1.7; color: var(--ts-body);
    display: -webkit-box; -webkit-line-clamp: 2;
    -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis;
  }

  /* ── Drawer overlay ──────────────────────────────────────── */
  .ts-overlay {
    position: fixed; inset: 0;
    background: rgba(11,20,55,0.45);
    opacity: 0; pointer-events: none;
    transition: opacity 0.3s ease; z-index: 1200;
  }
  .ts-overlay.is-open { opacity: 1; pointer-events: auto; }

  .ts-drawer {
    position: fixed; top: 0; right: 0;
    height: 100%; width: 50%;
    background: #fff; z-index: 1201;
    transform: translateX(100%);
    transition: transform 0.35s cubic-bezier(.4,0,.2,1);
    box-shadow: -20px 0 60px rgba(11,20,55,0.18);
    display: flex; flex-direction: column;
  }
  .ts-drawer.is-open { transform: translateX(0); }

  .ts-drawer__scroll { flex: 1 1 auto; min-height: 0; overflow-y: auto; background: #fff; }

  .ts-drawer__topbar {
    position: sticky; top: 0; z-index: 6;
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 14px 40px;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(11,20,55,0.08);
  }
  .ts-drawer__close {
    margin-left: auto;
    width: 38px; height: 38px; border-radius: 50%;
    background: #fff; border: 1px solid rgba(11,20,55,0.1);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; flex-shrink: 0;
    transition: background .3s, border-color .3s, transform .3s;
  }
  .ts-drawer__close svg { width: 17px; height: 17px; stroke: var(--ts-navy); }
  .ts-drawer__close:hover { background: #f4f5fa; border-color: var(--ts-blue-2); transform: scale(1.05); }
  .ts-drawer__close:hover svg { stroke: var(--ts-blue-2); }

  .ts-drawer__progress {
    position: sticky; top: 66px; z-index: 6;
    height: 3px; width: 100%;
    background: rgba(11,20,55,0.04);
  }
  .ts-drawer__progress-bar {
    height: 100%; width: 0%;
    background: var(--ts-blue-2);
    transition: width .1s linear;
    box-shadow: 0 0 8px rgba(61,90,254,0.5);
  }

  .ts-drawer__hero {
    width: 100%; aspect-ratio: 16/10;
    background: #09090e; overflow: hidden;
  }
  .ts-drawer__hero img { width: 100%; height: 100%; object-fit: cover; object-position: center top; display: block; }

  .ts-drawer__body { padding: 32px 40px 40px; }

  .ts-drawer__tag {
    display: inline-block; font-size: 13px; font-weight: 700;
    color: var(--ts-blue-2); margin-bottom: 12px;
  }
  .ts-drawer__title {
    font-size: clamp(24px, 3vw, 32px); font-weight: 500;
    letter-spacing: -0.02em; line-height: 1.15;
    margin: 0 0 4px; color: var(--ts-navy);
  }
  /* Designation in drawer: #2563EB */
  .ts-drawer__subtitle {
    font-size: 15px; font-weight: 500;
    color: #2563EB; margin-bottom: 16px;
  }
  .ts-drawer__tagline {
    font-size: 16px; color: var(--ts-body);
    line-height: 1.7; margin: 0 0 30px;
  }

  .ts-drawer__quote-block {
    background: #f8fafc;
    border-left: 4px solid var(--ts-blue-2);
    padding: 22px 26px;
    border-radius: 0 16px 16px 0;
    margin-bottom: 34px;
  }
  .ts-drawer__quote-text {
    font-size: 16.5px; line-height: 1.75;
    color: var(--ts-navy); font-style: italic; margin-bottom: 14px;
  }
  .ts-drawer__quote-author { font-size: 14.5px; font-weight: 700; color: var(--ts-navy); }

  .ts-drawer__visit {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 10px 18px; border-radius: 999px;
    background: #fff; color: var(--ts-blue-2);
    border: 1.5px solid var(--ts-blue-2);
    font-weight: 700; font-size: 13.5px;
    text-decoration: none; white-space: nowrap;
    transition: background .15s;
  }
  .ts-drawer__visit:hover { background: rgba(79,70,255,0.05); }
  .ts-drawer__visit svg { width: 14px; height: 14px; stroke: var(--ts-blue-2); }

  .ts-drawer__footer {
    flex: 0 0 auto;
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
    padding: 18px 40px; background: #fff;
    border-top: 1px solid rgba(11,20,55,0.08);
  }
  .ts-drawer__footer-btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 12px 26px; background: var(--ts-blue-2);
    color: #fff !important; border: 1.5px solid var(--ts-blue-2);
    border-radius: 999px; font-weight: 700; font-size: 14px;
    text-decoration: none; transition: background .15s, transform .15s;
  }
  .ts-drawer__footer-btn:hover { background: #2a4be5; transform: translateY(-1px); }

  .ts-drawer__navgroup {
    display: flex; border: 1px solid rgba(11,20,55,0.08);
    border-radius: 999px; overflow: hidden; flex-shrink: 0;
  }
  .ts-drawer__navicon {
    width: 44px; height: 44px;
    display: flex; align-items: center; justify-content: center;
    background: #fff; border: none; cursor: pointer; transition: background .15s;
  }
  .ts-drawer__navicon:first-child { border-right: 1px solid rgba(11,20,55,0.08); }
  .ts-drawer__navicon svg { width: 16px; height: 16px; stroke: var(--ts-blue-2); }
  .ts-drawer__navicon:hover:not(:disabled) { background: #f4f5fa; }
  .ts-drawer__navicon:disabled { opacity: 0.35; cursor: not-allowed; }
  #ts-drawer-next { background: var(--ts-blue-2); }
  #ts-drawer-next svg { stroke: #ffffff; }
  #ts-drawer-next:hover:not(:disabled) { background: #2a4be5; }

  @media (max-width: 991.98px) { .ts-drawer { width: 70%; } }
  @media (max-width: 767.98px) {
    .ts-drawer { width: 100%; }
    .ts-drawer__topbar, .ts-drawer__body, .ts-drawer__footer { padding-left: 22px; padding-right: 22px; }
  }

  /* ── Contact CTA ─────────────────────────────────────────── */
  .tm-cta-wrap {
    background: #ffffff;
    padding: 0 40px 100px;
  }
  @media (max-width: 767.98px) {
    .tm-cta-wrap { padding: 0 24px 80px; }
  }
  .tm-cta {
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    max-width: 1320px;
    margin: 0 auto;
    padding: 72px 56px;
    background: #0e0e16;
    border: 1px solid #22222f;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    flex-wrap: wrap;
    box-shadow: 0 24px 48px rgba(11,20,55,0.08);
  }
  .tm-cta::before {
    content: "";
    position: absolute;
    top: -60px; right: -60px;
    width: 420px; height: 420px;
    background: radial-gradient(circle, rgba(79,70,255,0.28) 0%, transparent 70%);
    pointer-events: none;
  }
  .tm-cta::after {
    content: "";
    position: absolute;
    bottom: -80px; left: 10%;
    width: 280px; height: 280px;
    background: radial-gradient(circle, rgba(37,99,235,0.18) 0%, transparent 70%);
    pointer-events: none;
  }
  .tm-cta__text {
    position: relative;
    z-index: 1;
    max-width: 540px;
  }
  .tm-cta__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.5);
    margin-bottom: 18px;
  }
  .tm-cta__eyebrow svg { width: 13px; height: 13px; stroke: rgba(255,255,255,0.5); }
  .tm-cta h2 {
    font-size: clamp(24px, 3.2vw, 36px);
    font-weight: 800;
    letter-spacing: -0.025em;
    color: #ffffff;
    margin: 0 0 14px;
    line-height: 1.15;
    font-family: 'Inter', sans-serif !important;
  }
  .tm-cta p {
    color: rgba(255,255,255,0.55);
    font-size: 16px;
    line-height: 1.7;
    margin: 0;
  }
  .tm-cta__actions {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    gap: 12px;
    align-items: flex-start;
    flex-shrink: 0;
  }
  .tm-cta__btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 34px;
    border-radius: 999px;
    background: var(--ts-blue-2);
    color: #ffffff !important;
    font-family: 'Inter', sans-serif;
    font-weight: 700;
    font-size: 15px;
    text-decoration: none;
    white-space: nowrap;
    transition: background 0.18s, transform 0.18s, box-shadow 0.18s;
    box-shadow: 0 8px 24px rgba(79,70,255,0.35);
  }
  .tm-cta__btn-primary:hover {
    background: #3c34e0;
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(79,70,255,0.45);
  }
  .tm-cta__btn-primary svg { width: 16px; height: 16px; stroke: #fff; flex-shrink: 0; transition: transform 0.18s; }
  .tm-cta__btn-primary:hover svg { transform: translateX(3px); }
  .tm-cta__note {
    font-size: 12.5px;
    color: rgba(255,255,255,0.35);
    padding-left: 4px;
  }
  @media (max-width: 767.98px) {
    .tm-cta { padding: 44px 28px; gap: 28px; }
    .tm-cta__actions { width: 100%; }
    .tm-cta__btn-primary { width: 100%; justify-content: center; }
  }
</style>
<link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php include 'header.php'; ?>

<!-- ── Hero ──────────────────────────────────────────────────────────── -->
<section class="tm-hero" aria-label="Testimonials hero">
  <div class="tm-hero__content">
    <div class="tm-hero__eyebrow">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
      </svg>
      Testimonials
    </div>
    <h1 class="tm-hero__title">What Our Clients Say</h1>
  </div>
</section>

<!-- ── Breadcrumbs ────────────────────────────────────────────────────── -->
<div class="tm-crumbs-bar">
  <nav class="tm-crumbs" aria-label="Breadcrumb">
    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
    <span>Testimonials</span>
  </nav>
</div>

<!-- ── Intro ─────────────────────────────────────────────────────────── -->
<div class="tm-intro-wrap">
<section class="tm-intro" aria-label="About our client feedback">
  <div class="tm-intro__left">
    <div class="tm-intro__eyebrow">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
      </svg>
      Client Stories
    </div>
    <h2 class="tm-intro__heading">Built on real results,<br><em>proven by people.</em></h2>
  </div>
  <div class="tm-intro__right">
    <p class="tm-intro__text">
      Every project we take on is a commitment — not just to a deadline, but to the people behind it. These are the voices of founders, hospital managers, and practitioners who trusted us with their digital presence.
    </p>
    <p class="tm-intro__text">
      We don't believe in polished marketing copy. The words below belong entirely to our clients — unedited, honest, and earned. Click any card to read the full story.
    </p>
  </div>
</section>
</div>

<!-- ── Stats ─────────────────────────────────────────────────────────── -->
<div class="tm-stats" aria-label="Impact numbers">
  <div class="tm-stats__inner">
    <div class="tm-stats__item">
      <div class="tm-stats__num" data-target="50" data-suffix="+">0<span>+</span></div>
      <div class="tm-stats__label">Projects Delivered</div>
    </div>
    <div class="tm-stats__item">
      <div class="tm-stats__num" data-target="100" data-suffix="%">0<span>%</span></div>
      <div class="tm-stats__label">Client Satisfaction Rate</div>
    </div>
    <div class="tm-stats__item">
      <div class="tm-stats__num" data-target="8" data-suffix="+">0<span>+</span></div>
      <div class="tm-stats__label">Years in Business</div>
    </div>
  </div>
</div>

<!-- ── Cards Grid ─────────────────────────────────────────────────────── -->
<section class="tm-cards-section" id="tm-cards" aria-label="Client testimonials">
  <div class="tm-section-header">
    <span class="ts-badge">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
      </svg>
      All Testimonials
    </span>
    <h2>Real feedback from<br>real projects</h2>
    <p>Click on any card to read the full testimonial and discover the story behind each project.</p>
  </div>

  <div class="tm-grid-wrap">
    <div class="tm-grid" id="tmGrid">
      <?php foreach ($testimonials as $i => $t):
        $ytId = youtube_id_t($t['video']);
        // Card preview: strip <br> / HTML so tags never show as text
        $cardQuote = trim(strip_tags(preg_replace('/<br\s*\/?>/i', ' ', $t['quote'])));
      ?>
      <div class="ts-card" data-index="<?php echo $i; ?>">
        <div class="ts-card__media">
          <?php if ($ytId): ?>
            <img src="https://img.youtube.com/vi/<?php echo htmlspecialchars($ytId); ?>/hqdefault.jpg"
                 alt="<?php echo htmlspecialchars($t['name']); ?>" loading="lazy">
          <?php else: ?>
            <img src="<?php echo htmlspecialchars($t['photo']); ?>"
                 alt="<?php echo htmlspecialchars($t['name']); ?>" loading="lazy">
          <?php endif; ?>
          <!-- <span class="ts-card__arrow" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M7 17 17 7"/><path d="M7 7h10v10"/>
            </svg>
          </span> -->
        </div>
        <div class="ts-card__body">
          <span class="ts-card__tag"><?php echo htmlspecialchars($t['tag']); ?></span>
          <div class="ts-card__name"><?php echo htmlspecialchars($t['name']); ?></div>
          <div class="ts-card__role"><?php echo htmlspecialchars($t['title']); ?></div>
          <div class="ts-card__desc"><?php echo htmlspecialchars($cardQuote); ?></div>
          <div class="ts-card__cta">
            <span>Read Story </span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Overlay ────────────────────────────────────────────────────────── -->
<div class="ts-overlay" id="ts-overlay"></div>

<!-- ── Drawer ────────────────────────────────────────────────────────── -->
<aside class="ts-drawer" id="ts-drawer" role="dialog" aria-modal="true" aria-hidden="true" aria-label="Testimonial detail">

  <div class="ts-drawer__scroll" id="ts-drawer-scroll">

    <div class="ts-drawer__topbar">
      <a href="#" class="ts-drawer__visit" id="ts-drawer-site" target="_blank" rel="noopener noreferrer">
        <span>Visit Site</span>
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M7 17 17 7"/><path d="M7 7h10v10"/>
        </svg>
      </a>
      <button type="button" class="ts-drawer__close" id="ts-drawer-close" aria-label="Close drawer">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
        </svg>
      </button>
    </div>

    <div class="ts-drawer__progress">
      <div class="ts-drawer__progress-bar" id="ts-drawer-progress-bar"></div>
    </div>

    <div class="ts-drawer__hero">
      <img id="ts-drawer-image" src="" alt="">
    </div>

    <div class="ts-drawer__body">
      <span class="ts-drawer__tag" id="ts-drawer-tag"></span>
      <h2 class="ts-drawer__title" id="ts-drawer-title"></h2>
      <div class="ts-drawer__subtitle" id="ts-drawer-subtitle"></div>
      <p class="ts-drawer__tagline" id="ts-drawer-tagline"></p>

      <div class="ts-drawer__quote-block">
        <p class="ts-drawer__quote-text" id="ts-drawer-quote"></p>
        <div class="ts-drawer__quote-author" id="ts-drawer-author"></div>
      </div>
    </div>

  </div><!-- /.ts-drawer__scroll -->

  <div class="ts-drawer__footer">
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="ts-drawer__footer-btn">
      Let's talk
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px;margin-left:6px;">
        <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
      </svg>
    </a>
    <div class="ts-drawer__navgroup">
      <button type="button" class="ts-drawer__navicon" id="ts-drawer-prev" aria-label="Previous testimonial">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>
        </svg>
      </button>
      <button type="button" class="ts-drawer__navicon" id="ts-drawer-next" aria-label="Next testimonial">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
        </svg>
      </button>
    </div>
  </div>

</aside><!-- /.ts-drawer -->

<!-- ── Contact Us CTA ────────────────────────────────────────────────── -->
  <section class="tm-cta-wrap" aria-label="Contact Us">
    <div class="tm-cta">
      <div class="tm-cta__text">
        <div class="tm-cta__eyebrow">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
          </svg>
          Work with us
        </div>
        <h2>Ready to become<br>our next success story?</h2>
        <p>Join the growing list of founders, hospitals, and professionals who trust Digibeat to build their digital presence — on time, on budget, and beyond expectations.</p>
      </div>
      <div class="tm-cta__actions">
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="tm-cta__btn-primary">
          Contact Us
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
      </div>
    </div>
  </section>

<?php include 'footer.php'; ?>

<script>
(function () {
  var testimonialsData = <?php echo json_encode($testimonials); ?>;

  /* ── Stats counter animation ───────────────────────────── */
  (function initStatsCounters() {
    var statsSection = document.querySelector('.tm-stats');
    if (!statsSection) return;

    var counters = statsSection.querySelectorAll('.tm-stats__num');
    
    counters.forEach(function (counter) {
      var suffix = counter.getAttribute('data-suffix') || '';
      counter.innerHTML = '0<span>' + suffix + '</span>';
    });

    var observerOptions = {
      root: null,
      threshold: 0.1
    };

    var startCounting = function () {
      counters.forEach(function (counter) {
        var target = parseInt(counter.getAttribute('data-target'), 10);
        var suffix = counter.getAttribute('data-suffix') || '';
        var duration = 1800;
        var startTime = null;

        function animate(currentTime) {
          if (!startTime) startTime = currentTime;
          var progress = Math.min((currentTime - startTime) / duration, 1);
          var easeProgress = progress * (2 - progress); // easeOutQuad
          var currentValue = Math.floor(easeProgress * target);
          counter.innerHTML = currentValue + '<span>' + suffix + '</span>';

          if (progress < 1) {
            requestAnimationFrame(animate);
          } else {
            counter.innerHTML = target + '<span>' + suffix + '</span>';
          }
        }
        requestAnimationFrame(animate);
      });
    };

    var observer = new IntersectionObserver(function (entries, observer) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          startCounting();
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);

    observer.observe(statsSection);
  })();

  /* ── Scroll-reveal for cards ───────────────────────────── */
  var cards = document.querySelectorAll('#tmGrid .ts-card');
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  cards.forEach(function (card, i) {
    card.style.transitionDelay = (i * 0.1) + 's';
    observer.observe(card);
    card.addEventListener('click', function () { openDrawer(i); });
  });

  /* ── Drawer elements ───────────────────────────────────── */
  var overlay        = document.getElementById('ts-overlay');
  var drawer         = document.getElementById('ts-drawer');
  var drawerScroll   = document.getElementById('ts-drawer-scroll');
  var progressBar    = document.getElementById('ts-drawer-progress-bar');
  var drawerTag      = document.getElementById('ts-drawer-tag');
  var drawerTitle    = document.getElementById('ts-drawer-title');
  var drawerSubtitle = document.getElementById('ts-drawer-subtitle');
  var drawerTagline  = document.getElementById('ts-drawer-tagline');
  var drawerQuote    = document.getElementById('ts-drawer-quote');
  var drawerAuthor   = document.getElementById('ts-drawer-author');
  var drawerSite     = document.getElementById('ts-drawer-site');
  var drawerImage    = document.getElementById('ts-drawer-image');
  var drawerPrev     = document.getElementById('ts-drawer-prev');
  var drawerNext     = document.getElementById('ts-drawer-next');

  var activeIndex = -1;

  function openDrawer(index) {
    if (index < 0 || index >= testimonialsData.length) return;
    activeIndex = index;
    populateDrawer(testimonialsData[index]);
    drawerPrev.disabled = index === 0;
    drawerNext.disabled = index === testimonialsData.length - 1;
    overlay.classList.add('is-open');
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    document.body.classList.add('ts-lock');
  }

  function populateDrawer(data) {
    drawerScroll.scrollTop = 0;
    progressBar.style.width = '0%';

    var drawerHeroImg = data.hero_image || data.hero || data.photo || '';
    drawerImage.src  = drawerHeroImg;
    drawerImage.alt  = data.name  || '';

    drawerTag.textContent      = data.tag     || '';
    drawerTitle.textContent    = data.name    || '';
    drawerSubtitle.textContent = data.title   || '';
    drawerTagline.textContent  = data.tagline || '';

    drawerQuote.innerHTML      = '\u201C' + (data.quote || '') + '\u201D';
    drawerAuthor.textContent   = '\u2014 ' + (data.name || '');

    if (data.site) {
      drawerSite.href         = data.site;
      drawerSite.style.display = '';
    } else {
      drawerSite.href         = '#';
      drawerSite.style.display = 'none';
    }
  }

  function closeDrawer() {
    overlay.classList.remove('is-open');
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('ts-lock');
  }

  document.getElementById('ts-drawer-close').addEventListener('click', closeDrawer);
  overlay.addEventListener('click', closeDrawer);
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && drawer.classList.contains('is-open')) closeDrawer();
  });

  drawerScroll.addEventListener('scroll', function () {
    var max = drawerScroll.scrollHeight - drawerScroll.clientHeight;
    var pct = max > 0 ? (drawerScroll.scrollTop / max) * 100 : 0;
    progressBar.style.width = pct + '%';
  });

  drawerPrev.addEventListener('click', function () {
    if (activeIndex <= 0) return;
    activeIndex -= 1;
    populateDrawer(testimonialsData[activeIndex]);
    drawerPrev.disabled = activeIndex === 0;
    drawerNext.disabled = activeIndex === testimonialsData.length - 1;
  });

  drawerNext.addEventListener('click', function () {
    if (activeIndex >= testimonialsData.length - 1) return;
    activeIndex += 1;
    populateDrawer(testimonialsData[activeIndex]);
    drawerPrev.disabled = activeIndex === 0;
    drawerNext.disabled = activeIndex === testimonialsData.length - 1;
  });

})();
</script>

</body>
</html>