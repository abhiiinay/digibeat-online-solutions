<?php
/**
 * Template Name: Package
 *
 * package.php
 * "Packages and Pricing" page.
 */

$active_page = 'package';

$contact_url = home_url('/contact/');
$check_url   = home_url('/website-health-check/');

// Hero image (right-hand side). Upload it to your theme at the path below.
// Until that file exists, the price card is shown in its place.
$pkg_hero_image_path = '/assets/images/packages-hero.webp';
$pkg_hero_image = file_exists(get_template_directory() . $pkg_hero_image_path)
    ? get_template_directory_uri() . $pkg_hero_image_path
    : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!current_theme_supports('title-tag')): ?>
<title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : 'Hospital & Clinic Website Cost in Kerala — Packages & Pricing | Digibeat'; ?></title>
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --pkg-ink: #0b1437;
    --pkg-text: #475467;
    --pkg-muted: #667085;
    --pkg-line: #e4e7ec;
    --pkg-line-strong: #d0d5dd;

    --pkg-accent: #3d5afe;
    --pkg-accent-deep: #2438c8;
    --pkg-violet: #7c4dff;
    --pkg-sky: #2b8cff;
    --pkg-amber: #ffb020;
    --pkg-rose: #f0508a;

    --pkg-tint: #f4f6ff;
    --pkg-tint-sky: #eef5ff;
    --pkg-accent-soft: rgba(61, 90, 254, 0.10);
    --pkg-navy: #0b1437;
    --pkg-navy-2: #14226b;

    --pkg-header-h: 76px;

    --font-heading: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    --font-body: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  }

  html { scroll-behavior: smooth; }

  body {
    background: #ffffff !important;
    color: var(--pkg-text);
    font-family: var(--font-body);
    font-size: 16px;
    line-height: 1.6;
    padding-top: var(--pkg-header-h);
    overflow-x: hidden;
  }

  h1, h2, h3, h4, h5, h6 {
    font-family: var(--font-heading);
    color: var(--pkg-ink);
    line-height: 1.18;
  }

  a { color: var(--pkg-accent); text-decoration: none; }

  .pkg-wrap {
    position: relative;
    width: 100%;
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }

  #pkg-header-wrap {
    position: relative;
    z-index: 1000;
    background: #ffffff;
  }

  /* ---------- Buttons ---------- */
  .pkg-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px 28px;
    border-radius: 14px;
    font-family: var(--font-heading);
    font-size: 15px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease, background 0.25s ease, color 0.25s ease, border-color 0.25s ease;
    white-space: nowrap;
    border: none;
  }
  .pkg-btn svg { width: 18px; height: 18px; stroke: currentColor; transition: transform 0.2s ease; }
  .pkg-btn:hover svg { transform: translateX(4px); }
  .pkg-btn:focus-visible { outline: 3px solid rgba(61, 90, 254, 0.45); outline-offset: 3px; }

  .pkg-btn--primary {
    background: linear-gradient(135deg, var(--pkg-accent) 0%, var(--pkg-violet) 100%);
    color: #ffffff !important;
    box-shadow: 0 10px 26px -8px rgba(61, 90, 254, 0.65);
  }
  .pkg-btn--primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 34px -8px rgba(61, 90, 254, 0.75);
  }

  .pkg-btn--outline {
    background: #ffffff;
    color: var(--pkg-ink) !important;
    border: 1.5px solid var(--pkg-line-strong);
  }
  .pkg-btn--outline:hover {
    border-color: var(--pkg-accent);
    background: var(--pkg-accent);
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow: 0 12px 26px -10px rgba(61, 90, 254, 0.6);
  }

  /* ---------- Hero (split: text left, price summary right) ---------- */
  .pkg-hero {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    padding: 88px 0 120px;
    background: linear-gradient(180deg, #ffffff 0%, var(--pkg-tint) 100%);
    border-bottom: 1px solid var(--pkg-line);
  }
  /* faint grid that fades out towards the edges */
  .pkg-hero::before {
    content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none;
    background-image:
      linear-gradient(rgba(11, 20, 55, 0.05) 1px, transparent 1px),
      linear-gradient(90deg, rgba(11, 20, 55, 0.05) 1px, transparent 1px);
    background-size: 56px 56px;
    -webkit-mask-image: radial-gradient(ellipse 80% 70% at 70% 40%, #000 10%, transparent 75%);
            mask-image: radial-gradient(ellipse 80% 70% at 70% 40%, #000 10%, transparent 75%);
  }
  /* heartbeat line along the bottom: faint line + a pulse that travels along it */
  .pkg-hero__ecg {
    position: absolute; left: 0; right: 0; bottom: 28px; width: 100%; height: 80px;
    z-index: -1; pointer-events: none; overflow: visible;
  }
  .pkg-hero__ecg path { fill: none; stroke-linecap: round; stroke-linejoin: round; vector-effect: non-scaling-stroke; }
  .pkg-hero__ecg-base { stroke: url(#pkg-ecg-fade); stroke-width: 2.5; opacity: .45; }
  .pkg-hero__ecg-run {
    stroke: var(--pkg-accent); stroke-width: 3.5;
    stroke-dasharray: 140 860; stroke-dashoffset: 1000;
    filter: drop-shadow(0 0 6px rgba(61, 90, 254, .55));
    animation: pkg-ecg 4.2s linear infinite;
  }
  @keyframes pkg-ecg { to { stroke-dashoffset: 0; } }

  .pkg-hero__glow { position: absolute; z-index: -1; border-radius: 50%; pointer-events: none; }
  .pkg-hero__glow--a { width: 560px; height: 560px; right: -120px; top: -180px; background: radial-gradient(circle, rgba(61, 90, 254, 0.18), transparent 65%); }
  .pkg-hero__glow--b { width: 420px; height: 420px; left: -160px; bottom: -200px; background: radial-gradient(circle, rgba(43, 140, 255, 0.14), transparent 65%); }

  .pkg-hero__grid {
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
    gap: 64px;
    align-items: center;
  }
  .pkg-hero__text { text-align: left; }

  .pkg-hero__badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 8px 16px 8px 12px;
    background: #ffffff;
    border: 1px solid var(--pkg-line);
    border-radius: 999px;
    color: var(--pkg-ink);
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.02em;
    margin-bottom: 26px;
    box-shadow: 0 8px 20px -14px rgba(11, 20, 55, 0.35);
  }
  .pkg-hero__badge span.dot {
    position: relative;
    width: 8px; height: 8px; border-radius: 50%;
    background: #12b76a;
  }
  .pkg-hero__badge span.dot::after {
    content: ""; position: absolute; inset: 0; border-radius: 50%;
    background: #12b76a;
    animation: pkg-ping 1.9s cubic-bezier(0, 0, 0.2, 1) infinite;
  }
  @keyframes pkg-ping { to { transform: scale(3); opacity: 0; } }

  .pkg-hero h1 {
    font-size: clamp(34px, 4.4vw, 58px);
    font-weight: 800;
    letter-spacing: -0.04em;
    line-height: 1.06;
    max-width: 640px;
    margin: 0 0 24px;
  }
  .pkg-hero h1 .pkg-hero__h1-hl { color: #2563EB; }
  .pkg-hero__lead {
    font-size: clamp(16px, 1.25vw, 18px);
    line-height: 1.75;
    color: var(--pkg-text);
    max-width: 600px;
    margin: 0 0 34px;
  }
  .pkg-hero__actions {
    display: flex; align-items: center; justify-content: flex-start;
    gap: 16px; flex-wrap: wrap; margin-bottom: 22px;
  }
  .pkg-hero__secondary {
    display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap;
    font-size: 15px; color: var(--pkg-muted);
  }
  .pkg-hero__secondary a {
    color: var(--pkg-accent); font-weight: 700;
    display: inline-flex; align-items: center; gap: 4px; transition: gap 0.2s ease;
  }
  .pkg-hero__secondary a:hover { color: var(--pkg-accent-deep); gap: 8px; }

  /* Price summary (repeats the figures from the paragraph, for scanning) */
  .pkg-quote {
    position: relative;
    background: #ffffff;
    border: 1px solid var(--pkg-line);
    border-radius: 24px;
    padding: 28px;
    box-shadow: 0 40px 80px -40px rgba(11, 20, 55, 0.45);
  }
  .pkg-quote__head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
  .pkg-quote__dots { display: flex; gap: 6px; }
  .pkg-quote__dots i { width: 9px; height: 9px; border-radius: 50%; background: var(--pkg-line-strong); }
  .pkg-quote__dots i:nth-child(1) { background: #ff6159; }
  .pkg-quote__dots i:nth-child(2) { background: #ffbd2e; }
  .pkg-quote__dots i:nth-child(3) { background: #28c941; }
  .pkg-quote__logo { width: 34px; height: 34px; border-radius: 10px; background: linear-gradient(135deg, var(--pkg-accent), var(--pkg-violet)); display: grid; place-items: center; }
  .pkg-quote__logo svg { width: 18px; height: 18px; stroke: #fff; }
  .pkg-quote__row {
    display: flex; align-items: center; gap: 14px;
    padding: 16px 0; border-top: 1px dashed var(--pkg-line-strong);
  }
  .pkg-quote__icon { width: 44px; height: 44px; border-radius: 13px; display: grid; place-items: center; flex-shrink: 0; }
  .pkg-quote__icon svg { width: 21px; height: 21px; stroke: currentColor; }
  .pkg-quote__row:nth-child(2) .pkg-quote__icon { background: rgba(61, 90, 254, 0.1); color: var(--pkg-accent); }
  .pkg-quote__row:nth-child(3) .pkg-quote__icon { background: rgba(124, 77, 255, 0.12); color: var(--pkg-violet); }
  .pkg-quote__row:nth-child(4) .pkg-quote__icon { background: rgba(43, 140, 255, 0.12); color: var(--pkg-sky); }
  .pkg-quote__label { flex: 1; min-width: 0; font-family: var(--font-heading); font-size: 15px; font-weight: 700; color: var(--pkg-ink); }
  .pkg-quote__price { text-align: right; font-family: var(--font-heading); font-size: 22px; font-weight: 800; letter-spacing: -0.03em; color: var(--pkg-ink); white-space: nowrap; }
  .pkg-quote__price small { display: block; font-family: var(--font-body); font-size: 12px; font-weight: 500; letter-spacing: 0; color: var(--pkg-muted); }
  .pkg-quote__foot {
    display: flex; align-items: center; gap: 10px; margin-top: 6px; padding: 14px 16px; border-radius: 14px;
    background: #ecfdf3; color: #067647; font-size: 14px; font-weight: 600;
  }
  .pkg-quote__foot svg { width: 18px; height: 18px; stroke: currentColor; flex-shrink: 0; }
  .pkg-quote__chip {
    position: absolute; right: -18px; top: -18px;
    display: inline-flex; align-items: center; gap: 8px; padding: 10px 14px; border-radius: 14px;
    background: var(--pkg-navy); color: #fff; font-family: var(--font-heading); font-size: 13px; font-weight: 700;
    box-shadow: 0 18px 36px -16px rgba(11, 20, 55, 0.6);
    animation: pkg-float 6s ease-in-out infinite;
  }
  .pkg-quote__chip b { color: #ffd166; }
  @keyframes pkg-float { 50% { transform: translateY(-8px); } }

  /* Hero image */
  .pkg-hero__img {
    position: relative;
    border-radius: 28px;
    overflow: hidden;
    aspect-ratio: 4 / 3.4;
    background: var(--pkg-tint);
    box-shadow: 0 40px 80px -40px rgba(11, 20, 55, 0.5);
  }
  .pkg-hero__img img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .pkg-hero__img-wrap { position: relative; }
  .pkg-hero__img-wrap::before {
    content: ""; position: absolute; inset: 22px -22px -22px 22px; z-index: -1; border-radius: 28px;
    background: linear-gradient(135deg, var(--pkg-accent), var(--pkg-sky));
    opacity: .18;
  }
  .pkg-hero__img-wrap .pkg-quote__chip { right: -14px; top: auto; bottom: 28px; }

  /* single page-load reveal for the hero */
  .pkg-hero__text > *, .pkg-hero__visual { animation: pkg-rise .8s cubic-bezier(.16,1,.3,1) both; }
  .pkg-hero__text > *:nth-child(2) { animation-delay: .08s; }
  .pkg-hero__text > *:nth-child(3) { animation-delay: .16s; }
  .pkg-hero__text > *:nth-child(4) { animation-delay: .24s; }
  .pkg-hero__text > *:nth-child(5) { animation-delay: .32s; }
  .pkg-hero__visual { animation-delay: .2s; }
  @keyframes pkg-rise { from { opacity: 0; transform: translateY(18px); } }

  /* ---------- Section headers ---------- */
  .pkg-sec-head { text-align: center; max-width: 800px; margin: 0 auto 56px; }
  .pkg-sec-head h2 {
    font-size: clamp(28px, 3.4vw, 42px);
    font-weight: 800;
    letter-spacing: -0.03em;
    margin-bottom: 20px;
  }
  .pkg-sec-head h2::after {
    content: ""; display: block; width: 64px; height: 5px; border-radius: 5px;
    margin: 18px auto 0;
    background: linear-gradient(90deg, var(--pkg-accent), var(--pkg-sky));
  }
  .pkg-sec-head p { font-size: 16.5px; color: var(--pkg-muted); line-height: 1.7; }

  /* ---------- Healthcare package cards ---------- */
  .pkg-cards-sec {
    position: relative;
    padding: 90px 0 110px;
    background: linear-gradient(180deg, #ffffff 0%, var(--pkg-tint) 22%, var(--pkg-tint) 100%);
  }
  .pkg-cards-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    align-items: stretch;
  }

  .pkg-card {
    --c: var(--pkg-accent);
    --c2: #7f93ff;
    position: relative;
    overflow: hidden;
    isolation: isolate;
    background: #ffffff;
    border: 1px solid var(--pkg-line);
    border-radius: 26px;
    padding: 44px 32px 36px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 18px 40px -26px rgba(11, 20, 55, 0.35);
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, border-color 0.35s ease;
  }
  /* coloured top edge */
  .pkg-card::before {
    content: ""; position: absolute; left: 0; right: 0; top: 0; height: 6px; z-index: 2;
    background: linear-gradient(90deg, var(--c), var(--c2));
  }
  /* corner glow */
  .pkg-card::after {
    content: ""; position: absolute; z-index: -1; top: -90px; right: -90px; width: 260px; height: 260px; border-radius: 50%;
    background: radial-gradient(circle, color-mix(in srgb, var(--c) 22%, transparent) 0%, transparent 70%);
    pointer-events: none;
  }
  .pkg-card:hover {
    transform: translateY(-8px);
    border-color: color-mix(in srgb, var(--c) 45%, #ffffff);
    box-shadow: 0 34px 60px -28px color-mix(in srgb, var(--c) 55%, transparent);
  }
  .pkg-card:nth-child(3) { --c: var(--pkg-sky); --c2: #8cc4ff; }

  /* Featured: the one bold element on the page */
  .pkg-card--featured {
    --c: #8fa0ff;
    --c2: var(--pkg-sky);
    background: linear-gradient(160deg, var(--pkg-navy) 0%, var(--pkg-navy-2) 60%, #2a2f9e 100%) !important;
    border-color: transparent;
    transform: translateY(-14px);
    box-shadow: 0 40px 70px -30px rgba(36, 56, 200, 0.7);
  }
  .pkg-card--featured:hover {
    transform: translateY(-22px);
    border-color: transparent;
    box-shadow: 0 50px 80px -30px rgba(61, 90, 254, 0.85);
  }
  .pkg-card--featured::after {
    background: radial-gradient(circle, rgba(61, 90, 254, 0.55) 0%, transparent 70%);
    width: 340px; height: 340px; top: -120px; right: -120px;
  }
  .pkg-card--featured .pkg-card__title,
  .pkg-card--featured .pkg-card__price-val { color: #ffffff; }
  .pkg-card--featured .pkg-card__audience,
  .pkg-card--featured .pkg-card__price-prefix,
  .pkg-card--featured .pkg-card__price-term { color: rgba(255, 255, 255, 0.72); }
  .pkg-card--featured .pkg-card__header { border-bottom-color: rgba(255, 255, 255, 0.14); }
  .pkg-card--featured .pkg-card__timeline {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.2);
    color: #ffffff;
  }
  .pkg-card--featured .pkg-card__timeline svg { stroke: #8cc4ff; }
  .pkg-card--featured .pkg-card__features li { color: #dfe5ff; }
  .pkg-card--featured .pkg-card__features li .pkg-check { background: linear-gradient(135deg, var(--pkg-sky), #8cc4ff); }
  .pkg-card--featured .pkg-card__features li .pkg-check svg { stroke: #05204a; }
  .pkg-card--featured .pkg-btn--primary {
    background: #ffffff;
    color: var(--pkg-ink) !important;
    box-shadow: 0 14px 30px -10px rgba(0, 0, 0, 0.5);
  }
  .pkg-card--featured .pkg-btn--primary:hover {
    background: #eef1ff;
    box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.6);
  }

  .pkg-card__badge-pill {
    position: absolute;
    top: 22px; right: 22px;
    z-index: 3;
    background: linear-gradient(135deg, var(--pkg-amber), #ff8a3d);
    color: #3b2200;
    font-family: var(--font-heading);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    padding: 6px 14px;
    border-radius: 999px;
    box-shadow: 0 10px 22px -8px rgba(255, 138, 61, 0.8);
  }

  .pkg-card__header {
    margin-bottom: 26px;
    padding-bottom: 26px;
    border-bottom: 1px dashed var(--pkg-line-strong);
  }
  .pkg-card__title {
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 10px;
    letter-spacing: -0.02em;
  }
  .pkg-card__audience {
    font-size: 14.5px;
    color: var(--pkg-muted);
    min-height: 66px;
    line-height: 1.55;
  }

  .pkg-card__pricing {
    margin-top: 20px;
    display: flex;
    align-items: baseline;
    gap: 8px;
    flex-wrap: wrap;
  }
  .pkg-card__price-prefix { font-size: 15px; color: var(--pkg-muted); font-weight: 600; }
  .pkg-card__price-val {
    font-family: var(--font-heading);
    font-size: 42px;
    font-weight: 800;
    color: var(--pkg-ink);
    letter-spacing: -0.04em;
    line-height: 1;
  }
  .pkg-card__price-term { font-size: 14px; font-weight: 600; color: var(--pkg-muted); }

  .pkg-card__timeline {
    margin-top: 18px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    background: color-mix(in srgb, var(--c) 9%, #ffffff);
    border: 1px solid color-mix(in srgb, var(--c) 25%, #ffffff);
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    color: var(--pkg-ink);
  }
  .pkg-card__timeline svg { width: 16px; height: 16px; stroke: var(--c); flex-shrink: 0; }

  .pkg-card__features {
    list-style: none;
    margin: 0 0 34px;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 15px;
    flex: 1 1 auto;
  }
  .pkg-card__features li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 14.5px;
    line-height: 1.55;
    color: #344054;
  }
  .pkg-card__features li .pkg-check {
    flex-shrink: 0;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--c), var(--c2));
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 1px;
    box-shadow: 0 6px 12px -6px color-mix(in srgb, var(--c) 80%, transparent);
  }
  .pkg-card__features li .pkg-check svg { width: 12px; height: 12px; stroke: #ffffff; stroke-width: 3.2; }

  .pkg-card .pkg-btn { width: 100%; margin-top: auto; }
  .pkg-card:nth-child(3) .pkg-btn--outline:hover {
    background: var(--pkg-sky); border-color: var(--pkg-sky);
    box-shadow: 0 12px 26px -10px rgba(43, 140, 255, 0.7);
  }

  /* ---------- Table sections ---------- */
  .pkg-table-sec {
    position: relative;
    padding: 100px 0 100px;
    background: #ffffff !important;
  }
  .pkg-table-sec--alt {
    background: linear-gradient(180deg, var(--pkg-tint-sky) 0%, #ffffff 100%) !important;
    border-top: 1px solid rgba(43, 140, 255, 0.18);
  }

  /* Comparison table */
  .pt-wrap {
    width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;
    border-radius: 22px;
    border: 1px solid var(--pkg-line);
    background: #ffffff;
    box-shadow: 0 30px 60px -36px rgba(11, 20, 55, 0.35);
  }
  .pt-table {
    width: 100%; min-width: 700px; border-collapse: separate; border-spacing: 0;
    font-family: var(--font-body); font-size: 14.5px; color: #1a1a1a;
  }
  .pt-table th, .pt-table td {
    padding: 15px 18px; text-align: left; vertical-align: middle;
    border-bottom: 1px solid #eceff5;
  }
  .pt-table tbody tr:last-child th, .pt-table tbody tr:last-child td { border-bottom: none; }
  .pt-table thead th {
    background: linear-gradient(135deg, var(--pkg-navy) 0%, var(--pkg-navy-2) 100%);
    color: #ffffff; font-family: var(--font-heading); font-weight: 700; font-size: 15.5px; border-bottom: none;
  }
  .pt-table thead th:nth-child(3) {
    background: linear-gradient(135deg, var(--pkg-accent) 0%, var(--pkg-violet) 100%);
  }
  .pt-table tbody th {
    position: sticky; left: 0; z-index: 1;
    font-weight: 700; width: 24%; color: var(--pkg-ink);
    background: #f7f8fc; border-right: 1px solid #eceff5;
  }
  .pt-table tbody tr:nth-child(even) td { background: #fafbff; }
  .pt-table tbody tr:nth-child(even) th { background: #f1f3fb; }
  .pt-table tbody td:nth-child(3) {
    background-image: linear-gradient(rgba(61, 90, 254, 0.06), rgba(61, 90, 254, 0.06));
  }
  .pt-table tbody tr { transition: background .2s ease; }
  .pt-table tbody tr:hover td { background-color: #eef1ff; }
  .pt-table td b { font-weight: 700; color: var(--pkg-ink); }
  .pt-hl {
    display: inline-block; padding: 5px 12px; border-radius: 999px;
    background: linear-gradient(135deg, #ffe58a, #ffc94d);
    color: #5a3a00; font-family: var(--font-heading); font-weight: 800;
    box-shadow: 0 8px 16px -10px rgba(255, 176, 32, 0.9);
  }

  /* Services table */
  .st-wrap {
    width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;
    border-radius: 22px;
    border: 1px solid #d6e4fb;
    background: #ffffff;
    box-shadow: 0 30px 60px -36px rgba(30, 80, 160, 0.4);
  }
  .st-table {
    width: 100%; min-width: 700px; border-collapse: separate; border-spacing: 0;
    font-family: var(--font-body); font-size: 14.5px; line-height: 1.55; color: #2b2f38;
  }
  .st-table th, .st-table td {
    padding: 18px 18px; text-align: left; vertical-align: top;
    border-bottom: 1px solid #e3ebf8;
  }
  .st-table tbody tr:last-child th, .st-table tbody tr:last-child td { border-bottom: none; }
  .st-table thead th {
    background: linear-gradient(135deg, #0b1f4d 0%, #123a8f 100%);
    color: #ffffff; font-family: var(--font-heading); font-weight: 700; font-size: 15.5px; border-bottom: none;
  }
  .st-table tbody tr { transition: background .2s ease; }
  .st-table tbody tr:hover td, .st-table tbody tr:hover th { background: #eef4ff; }
  /* Package column stays fixed on the left while the table scrolls sideways (same as the table above) */
  .st-table tbody th,
  .st-table thead th:first-child {
    position: sticky; left: 0; z-index: 2;
  }
  .st-table thead th:first-child { z-index: 3; background: #0b1f4d; }
  .st-table tbody th { box-shadow: 6px 0 12px -10px rgba(11, 31, 77, 0.35); }
  .pt-table thead th:first-child { position: sticky; left: 0; z-index: 3; background: var(--pkg-navy); }
  .st-table tbody th {
    font-weight: 700; width: 22%; background: #f6f9ff; border-right: 1px solid #e3ebf8;
  }
  .st-table tbody th a {
    display: inline-flex; align-items: center; gap: 8px;
    color: var(--pkg-ink); font-family: var(--font-heading); font-weight: 800; font-size: 16px;
    text-decoration: none; border-bottom: 2px solid var(--pkg-sky); padding-bottom: 2px;
    transition: color .2s ease, border-color .2s ease;
  }
  .st-table tbody th a:hover { color: var(--pkg-sky); border-color: var(--pkg-ink); }
  .st-table .st-price {
    width: 15%; white-space: nowrap; font-family: var(--font-heading);
    font-weight: 800; color: var(--pkg-ink); font-size: 17px;
  }
  .st-table .st-best { width: 24%; color: #475467; font-weight: 500; }

  /* ============================================================
     Care plans, Add-ons & Marketing tables (Styled to match .pt-table & .st-table)
     ============================================================ */
  .cp-wrap,
  .ad-wrap,
  .mk-wrap {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 22px;
    border: 1px solid var(--pkg-line);
    background: #ffffff;
    box-shadow: 0 30px 60px -36px rgba(11, 20, 55, 0.35);
  }

  .cp-table,
  .ad-table,
  .mk-table {
    width: 100%;
    min-width: 700px;
    border-collapse: separate;
    border-spacing: 0;
    font-family: var(--font-body);
    font-size: 14.5px;
    line-height: 1.55;
    color: #2b2f38;
  }

  .cp-table th, .cp-table td,
  .ad-table th, .ad-table td,
  .mk-table th, .mk-table td {
    padding: 16px 18px;
    text-align: left;
    vertical-align: top;
    border-bottom: 1px solid #eceff5;
  }

  .cp-table tbody tr:last-child th, .cp-table tbody tr:last-child td,
  .ad-table tbody tr:last-child th, .ad-table tbody tr:last-child td,
  .mk-table tbody tr:last-child th, .mk-table tbody tr:last-child td {
    border-bottom: none;
  }

  /* Sticky Top Header Row (vertical scroll) */
  .cp-table thead th,
  .ad-table thead th,
  .mk-table thead th {
    background: linear-gradient(135deg, var(--pkg-navy) 0%, var(--pkg-navy-2) 100%);
    color: #ffffff;
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 15.5px;
    border-bottom: none;
    position: sticky;
    top: 0;
    z-index: 4;
  }

  /* Growth column highlight matching comparison table */
  .cp-table thead th:nth-child(3) {
    background: linear-gradient(135deg, var(--pkg-accent) 0%, var(--pkg-violet) 100%);
  }

  /* Top-left & top-right corner radius */
  .cp-table thead tr th:first-child,
  .ad-table thead tr th:first-child,
  .mk-table thead tr th:first-child {
    border-top-left-radius: 21px;
  }
  .cp-table thead tr th:last-child,
  .ad-table thead tr th:last-child,
  .mk-table thead tr th:last-child {
    border-top-right-radius: 21px;
  }

  /* Bottom-left & bottom-right corner radius */
  .cp-table tbody tr:last-child th:first-child,
  .ad-table tbody tr:last-child th:first-child,
  .mk-table tbody tr:last-child th:first-child {
    border-bottom-left-radius: 21px;
  }
  .cp-table tbody tr:last-child td:last-child,
  .ad-table tbody tr:last-child td:last-child,
  .mk-table tbody tr:last-child td:last-child {
    border-bottom-right-radius: 21px;
  }

  /* Sticky First Column on Mobile & Desktop Horizontal Scroll */
  .cp-table tbody th,
  .ad-table tbody th,
  .mk-table tbody th {
    position: sticky;
    left: 0;
    z-index: 3;
    font-weight: 700;
    font-family: var(--font-heading);
    color: var(--pkg-ink);
    background: #f7f8fc;
    border-right: 1px solid #eceff5;
    box-shadow: 6px 0 12px -10px rgba(11, 20, 55, 0.35);
  }

  /* Intersection Cell: Top-Left Header Cell is Sticky in Both Axes */
  .cp-table thead th:first-child,
  .ad-table thead th:first-child,
  .mk-table thead th:first-child {
    position: sticky;
    left: 0;
    top: 0;
    z-index: 10;
    background: var(--pkg-navy) !important;
  }

  /* Alternating Row Backgrounds */
  .cp-table tbody tr:nth-child(even) th,
  .ad-table tbody tr:nth-child(even) th,
  .mk-table tbody tr:nth-child(even) th {
    background: #f1f3fb;
  }

  .cp-table tbody tr:nth-child(even) td,
  .ad-table tbody tr:nth-child(even) td,
  .mk-table tbody tr:nth-child(even) td {
    background: #fafbff;
  }

  .cp-table tbody td,
  .ad-table tbody td,
  .mk-table tbody td {
    background: #ffffff;
  }

  /* Hover rows */
  .cp-table tbody tr,
  .ad-table tbody tr,
  .mk-table tbody tr {
    transition: background .2s ease;
  }
  .cp-table tbody tr:hover td, .cp-table tbody tr:hover th,
  .ad-table tbody tr:hover td, .ad-table tbody tr:hover th,
  .mk-table tbody tr:hover td, .mk-table tbody tr:hover th {
    background-color: #eef1ff;
  }

  /* Growth column soft tint */
  .cp-table tbody td:nth-child(3) {
    background-image: linear-gradient(rgba(61, 90, 254, 0.05), rgba(61, 90, 254, 0.05));
  }

  .cp-table td b { font-weight: 700; color: var(--pkg-ink); }

  /* Add-on table specific styling */
  .ad-table tbody th { width: 28%; font-size: 14.5px; }
  .ad-table td.ad-price {
    width: 22%;
    font-family: var(--font-heading);
    font-weight: 800;
    font-size: 15.5px;
    color: var(--pkg-ink);
    white-space: nowrap;
  }

  /* Marketing services table links & prices matching .st-table */
  .mk-table tbody th { width: 28%; }
  .mk-table tbody th a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--pkg-ink);
    font-family: var(--font-heading);
    font-weight: 800;
    font-size: 15.5px;
    text-decoration: none;
    border-bottom: 2px solid var(--pkg-sky);
    padding-bottom: 2px;
    transition: color .2s ease, border-color .2s ease;
  }
  .mk-table tbody th a:hover {
    color: var(--pkg-sky);
    border-color: var(--pkg-ink);
  }
  .mk-table td.mk-price {
    width: 24%;
    font-family: var(--font-heading);
    font-weight: 800;
    font-size: 16px;
    color: var(--pkg-ink);
    white-space: nowrap;
  }

  /* ---------- Included in every package ---------- */
  .pkg-inclusions-sec {
    position: relative;
    padding: 100px 0 110px;
    background: linear-gradient(180deg, #ffffff 0%, var(--pkg-tint) 100%) !important;
    border-top: 1px solid var(--pkg-line);
  }

  .pkg-notice-box {
    position: relative;
    background: linear-gradient(135deg, #fff9e8 0%, #fff3d1 100%) !important;
    border: 1px solid #ffe08a;
    border-radius: 18px;
    padding: 22px 28px 22px 76px;
    margin-bottom: 44px;
    font-size: 15px;
    line-height: 1.65;
    color: #5c3b00;
    box-shadow: 0 18px 36px -26px rgba(255, 176, 32, 0.8);
  }
  .pkg-notice-box::before {
    content: "!";
    position: absolute; left: 24px; top: 50%; transform: translateY(-50%);
    width: 36px; height: 36px; border-radius: 50%;
    display: grid; place-items: center;
    background: linear-gradient(135deg, var(--pkg-amber), #ff8a3d);
    color: #ffffff; font-family: var(--font-heading); font-weight: 800; font-size: 18px;
    box-shadow: 0 8px 16px -6px rgba(255, 138, 61, 0.8);
  }
  .pkg-notice-box p { margin-bottom: 8px; }
  .pkg-notice-box p:last-child { margin-bottom: 0; }
  .pkg-notice-box strong { font-weight: 700; color: #3b2200; }

  .pkg-inc-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 22px;
  }

  .pkg-inc-item {
    --ic: var(--pkg-accent);
    --ic-soft: rgba(61, 90, 254, 0.12);
    position: relative;
    background: #ffffff;
    border: 1px solid var(--pkg-line);
    border-radius: 20px;
    padding: 26px 24px;
    display: flex;
    align-items: flex-start;
    gap: 18px;
    box-shadow: 0 14px 30px -24px rgba(11, 20, 55, 0.4);
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, border-color 0.3s ease;
    overflow: hidden;
  }
  .pkg-inc-item::before {
    content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 4px;
    background: var(--ic); opacity: 0; transition: opacity .25s ease;
  }
  .pkg-inc-item:hover {
    transform: translateY(-4px);
    border-color: color-mix(in srgb, var(--ic) 40%, #ffffff);
    box-shadow: 0 24px 44px -26px color-mix(in srgb, var(--ic) 60%, transparent);
  }
  .pkg-inc-item:hover::before { opacity: 1; }
  .pkg-inc-item:nth-child(4n+2) { --ic: var(--pkg-sky);  --ic-soft: rgba(43, 140, 255, 0.14); }
  .pkg-inc-item:nth-child(4n+3) { --ic: #f59e0b;          --ic-soft: rgba(245, 158, 11, 0.16); }
  .pkg-inc-item:nth-child(4n+4) { --ic: var(--pkg-rose);  --ic-soft: rgba(240, 80, 138, 0.13); }

  .pkg-inc-icon {
    flex-shrink: 0;
    width: 50px;
    height: 50px;
    border-radius: 15px;
    background: var(--ic-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--ic);
    transition: background .25s ease, color .25s ease, transform .3s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .pkg-inc-item:hover .pkg-inc-icon { background: var(--ic); color: #ffffff; transform: rotate(-6deg) scale(1.06); }
  .pkg-inc-icon svg { width: 23px; height: 23px; stroke: currentColor; stroke-width: 2.1; }
  .pkg-inc-text {
    font-size: 15px;
    font-weight: 600;
    line-height: 1.55;
    color: var(--pkg-ink);
    margin-top: 2px;
  }

  .pkg-inc-text strong { font-family: var(--font-heading); font-weight: 800; }

  /* ---------- Bottom CTA banner ---------- */
  .pkg-cta-sec {
    position: relative;
    padding: 80px 0 80px;
    background: #ffffff !important;
  }
  .pkg-cta-banner {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    border-radius: 32px;
    padding: 70px 56px;
    background: linear-gradient(135deg, var(--pkg-navy) 0%, var(--pkg-navy-2) 55%, #2a2f9e 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 36px;
    flex-wrap: wrap;
    box-shadow: 0 40px 80px -34px rgba(36, 56, 200, 0.75);
  }
  .pkg-cta-banner::before {
    content: ''; position: absolute; z-index: -1; top: -45%; right: -8%;
    width: 560px; height: 560px; border-radius: 50%;
    background: radial-gradient(circle, rgba(61, 90, 254, 0.6) 0%, transparent 68%);
    pointer-events: none;
  }
  .pkg-cta-banner::after {
    content: ''; position: absolute; z-index: -1; left: -6%; bottom: -55%;
    width: 480px; height: 480px; border-radius: 50%;
    background: radial-gradient(circle, rgba(43, 140, 255, 0.4) 0%, transparent 68%);
    pointer-events: none;
  }
  .pkg-cta-banner__content { position: relative; z-index: 2; max-width: 620px; }
  .pkg-cta-banner__content h2 {
    color: #ffffff !important;
    font-size: clamp(26px, 3vw, 38px);
    font-weight: 800;
    margin-bottom: 14px;
    letter-spacing: -0.03em;
  }
  .pkg-cta-banner__content p { color: #c3c9ee; font-size: 16px; line-height: 1.7; }
  .pkg-cta-banner__actions { position: relative; z-index: 2; display: flex; gap: 14px; flex-wrap: wrap; }
  .pkg-cta-banner__actions .pkg-btn--primary {
    background: #ffffff; color: var(--pkg-ink) !important;
    box-shadow: 0 16px 34px -12px rgba(0, 0, 0, 0.55);
  }
  .pkg-cta-banner__actions .pkg-btn--primary:hover { background: #eef1ff; }
  .pkg-cta-banner__actions .pkg-btn--outline {
    background: transparent;
    color: #ffffff !important;
    border-color: rgba(255, 255, 255, 0.4);
    box-shadow: none;
  }
  .pkg-cta-banner__actions .pkg-btn--outline:hover {
    border-color: #ffffff;
    background: rgba(255, 255, 255, 0.14);
    box-shadow: none;
  }

  /* ---------- Responsive ---------- */
  @media (max-width: 992px) {
    .pkg-hero { padding: 64px 0 110px; }
    .pkg-hero__grid { grid-template-columns: minmax(0, 1fr); gap: 48px; }
    .pkg-hero__text { text-align: center; }
    .pkg-hero h1, .pkg-hero__lead { margin-left: auto; margin-right: auto; }
    .pkg-hero__actions, .pkg-hero__secondary { justify-content: center; }
    .pkg-hero__secondary { display: flex; }
    .pkg-hero__visual { max-width: 480px; width: 100%; margin: 0 auto; }
    .pkg-cards-grid { grid-template-columns: 1fr; max-width: 560px; margin: 0 auto; gap: 34px; }
    .pkg-card { padding: 42px 28px 32px; }
    .pkg-card--featured { transform: none; }
    .pkg-card--featured:hover { transform: translateY(-6px); }
    .pkg-card__audience { min-height: 0; }
  }

  @media (max-width: 640px) {
    .pkg-hero { padding: 44px 0 96px; }
    .pkg-hero h1 { font-size: 30px; }
    .pkg-hero__ecg { bottom: 20px; height: 64px; }
    .pkg-hero__img-wrap::before { inset: 14px -10px -14px 10px; }
    .pkg-hero__img-wrap .pkg-quote__chip { right: auto; left: 50%; bottom: -18px; transform: translateX(-50%); }
    .pkg-hero__actions .pkg-btn { width: 100%; }
    .pkg-quote { padding: 20px; border-radius: 20px; }
    .pkg-quote__icon { width: 38px; height: 38px; }
    .pkg-quote__label { font-size: 14px; }
    .pkg-quote__price { font-size: 19px; }
    .pkg-quote__chip { right: auto; left: 50%; top: auto; transform: translateX(-50%); bottom: -18px; animation: none; white-space: nowrap; }
    .pkg-cards-sec, .pkg-table-sec, .pkg-inclusions-sec { padding-top: 64px; padding-bottom: 72px; }
    .pkg-sec-head { margin-bottom: 40px; }
    .pkg-card__title { font-size: 22px; }
    .pkg-card__price-val { font-size: 34px; }
    .pkg-notice-box { padding: 20px 20px 20px 20px; }
    .pkg-notice-box::before { position: static; transform: none; margin-bottom: 12px; }
    .pkg-inc-grid { grid-template-columns: minmax(0, 1fr); }
    /* Business table: slimmer fixed Package column so more of the other columns shows */
    .st-table tbody th, .st-table thead th:first-child,
    .cp-table tbody th, .cp-table thead th:first-child,
    .ad-table tbody th, .ad-table thead th:first-child,
    .mk-table tbody th, .mk-table thead th:first-child {
      width: 125px;
      min-width: 125px;
      max-width: 125px;
      padding: 14px 12px;
      font-size: 13.5px;
      line-height: 1.4;
    }
    .cp-table th, .cp-table td,
    .ad-table th, .ad-table td,
    .mk-table th, .mk-table td {
      padding: 14px 14px;
      font-size: 13.5px;
    }
    .st-table tbody th a,
    .mk-table tbody th a {
      font-size: 14px;
      gap: 4px;
      border-bottom-width: 2px;
    }
    .st-table thead th { font-size: 14.5px; }
    .pkg-cta-sec { padding: 48px 0 48px; }
    .pkg-cta-banner { padding: 44px 24px; text-align: center; border-radius: 26px; }
    .pkg-cta-banner__actions { width: 100%; justify-content: center; }
    .pkg-cta-banner__actions .pkg-btn { width: 100%; }
  }

  @media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    .pkg-hero__text > *, .pkg-hero__visual, .pkg-hero__badge span.dot::after, .pkg-quote__chip, .pkg-hero__ecg-run { animation: none !important; }
    .pkg-hero__ecg-run { stroke-dasharray: none; opacity: 0; }
    .pkg-card, .pkg-inc-item, .pkg-btn { transition: none !important; }
  }
</style>
<?php wp_head(); ?>
</head>
<body>
<?php wp_body_open(); ?>

<div id="pkg-header-wrap">
  <?php include 'header.php'; ?>
</div>

<!-- ================= HERO ================= -->
<section class="pkg-hero">
  <span class="pkg-hero__glow pkg-hero__glow--a" aria-hidden="true"></span>
  <span class="pkg-hero__glow pkg-hero__glow--b" aria-hidden="true"></span>
  <svg class="pkg-hero__ecg" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true">
    <defs>
      <linearGradient id="pkg-ecg-fade" x1="0" x2="1">
        <stop offset="0" stop-color="#3d5afe" stop-opacity="0"/>
        <stop offset=".25" stop-color="#3d5afe"/>
        <stop offset=".75" stop-color="#2b8cff"/>
        <stop offset="1" stop-color="#2b8cff" stop-opacity="0"/>
      </linearGradient>
    </defs>
    <path class="pkg-hero__ecg-base" d="M0 48H430l26-8 20 8h40l22-34 30 70 26-52 18 16h60l22-8 20 8h727"/>
    <path class="pkg-hero__ecg-run" pathLength="1000" d="M0 48H430l26-8 20 8h40l22-34 30 70 26-52 18 16h60l22-8 20 8h727"/>
  </svg>
  <div class="pkg-wrap pkg-hero__grid">
   <div class="pkg-hero__text">
    <div class="pkg-hero__badge">
      <span class="dot"></span>
      Transparent Packages &amp; Pricing
    </div>
    <h1>Hospital and clinic website cost in Kerala: <span class="pkg-hero__h1-hl">Our Packages</span> and  <span class="pkg-hero__h1-hl">Prices</span></h1>
    <p class="pkg-hero__lead">
      Most people want a rough number before they talk to anyone, so here are ours. Digibeat's clinic websites start from ₹15,000 and hospital websites from ₹1,20,000. Care plans to keep a site updated and secure start at ₹1,500 a month. These are starting prices. After a short call, we send one fixed quote within 2 working days, and that's the price you pay.
    </p>
    <div class="pkg-hero__actions">
      <a href="<?php echo esc_url($contact_url); ?>" class="pkg-btn pkg-btn--primary">
        Get a fixed quote
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
    </div>
    <div class="pkg-hero__secondary">
      <span>Already have a website?</span>
      <a href="<?php echo esc_url($check_url); ?>">
        Start with a free website check
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
    </div>
   </div>

    <?php if ($pkg_hero_image): ?>
    <!-- Hero image -->
    <div class="pkg-hero__visual pkg-hero__img-wrap">
      <div class="pkg-hero__img">
        <img src="<?php echo esc_url($pkg_hero_image); ?>" alt="Hospital and clinic websites by Digibeat" width="1200" height="1020" fetchpriority="high">
      </div>
      <!-- <span class="pkg-quote__chip" aria-hidden="true">That's the price you <b>pay</b></span> -->
    </div>
    <?php else: ?>
    <!-- Price summary (shown until the hero image is uploaded): the same figures as the paragraph -->
    <div class="pkg-hero__visual" aria-hidden="true">
      <div class="pkg-quote">
        <div class="pkg-quote__head">
          <span class="pkg-quote__dots"><i></i><i></i><i></i></span>
          <span class="pkg-quote__logo"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l3-8 4 16 3-8h4"/></svg></span>
        </div>
        <div class="pkg-quote__row">
          <span class="pkg-quote__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 2a2 2 0 0 0-2 2v5H4a2 2 0 0 0-2 2v2c0 1.1.9 2 2 2h5v5c0 1.1.9 2 2 2h2a2 2 0 0 0 2-2v-5h5a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-5V4a2 2 0 0 0-2-2h-2z"/></svg></span>
          <span class="pkg-quote__label">Clinic websites</span>
          <span class="pkg-quote__price"><small>from</small>₹15,000</span>
        </div>
        <div class="pkg-quote__row">
          <span class="pkg-quote__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M12 9v4M10 11h4"/><path d="M9 21v-4h6v4"/></svg></span>
          <span class="pkg-quote__label">Hospital websites</span>
          <span class="pkg-quote__price"><small>from</small>₹1,20,000</span>
        </div>
        <div class="pkg-quote__row">
          <span class="pkg-quote__icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg></span>
          <span class="pkg-quote__label">Care plans</span>
          <span class="pkg-quote__price"><small>from</small>₹1,500<small>a month</small></span>
        </div>
        <div class="pkg-quote__foot">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          One fixed quote within 2 working days
        </div>
      </div>
      <span class="pkg-quote__chip">That's the price you <b>pay</b></span>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ================= HEALTHCARE WEBSITE PACKAGES ================= -->
<section class="pkg-cards-sec" id="healthcare-packages">
  <div class="pkg-wrap">
    <div class="pkg-sec-head">
      <h2>Healthcare website packages</h2>
      <p>
        Three packages, sized by how many departments and doctors you have. Ayurveda and homoeopathy centres pick the Clinic or Hospital package by size, and can add treatment programme pages and an Arabic version (see Add-ons).
      </p>
    </div>

    <div class="pkg-cards-grid">
      <!-- 1. Clinic Website -->
      <div class="pkg-card">
        <div class="pkg-card__header">
          <h3 class="pkg-card__title">Clinic website</h3>
          <p class="pkg-card__audience">For doctors, dental clinics, diagnostic centres, polyclinics, and homoeopathy and Ayurveda clinics</p>
          <div class="pkg-card__pricing">
            <span class="pkg-card__price-prefix">From</span>
            <span class="pkg-card__price-val">₹15,000</span>
            <span class="pkg-card__price-term">one-time</span>
          </div>
          <div class="pkg-card__timeline">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Ready in: 2 to 3 weeks after content received
          </div>
        </div>

        <ul class="pkg-card__features">
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Up to 8 pages: home, about, doctors, services, timings, gallery, contact and one more</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Profiles for up to 5 doctors, with qualifications, registration number and OP timings</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Appointment request form that reaches you by email</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>WhatsApp and click-to-call buttons on every page</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Google Business Profile basic set up or cleaned up, so you show in "doctor near me" searches</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>English</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>30 days of free fixes after launch</span>
          </li>
        </ul>

        <a href="<?php echo esc_url($contact_url . '?package=clinic'); ?>" class="pkg-btn pkg-btn--outline">
          Get a quote for my clinic
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
      </div>

      <!-- 2. Hospital Website (Featured) -->
      <div class="pkg-card pkg-card--featured">
        <div class="pkg-card__header">
          <h3 class="pkg-card__title">Hospital website</h3>
          <p class="pkg-card__audience">For hospitals with up to 15 departments</p>
          <div class="pkg-card__pricing">
            <span class="pkg-card__price-prefix">From</span>
            <span class="pkg-card__price-val">₹80,000</span>
            <span class="pkg-card__price-term">one-time</span>
          </div>
          <div class="pkg-card__timeline">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Ready in: 5 to 7 weeks
          </div>
        </div>

        <ul class="pkg-card__features">
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Department pages for up to 15 specialities, each with its doctors, services and timings</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Searchable doctor directory for up to 40 doctors, by name, department or OP day</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Appointment requests by department and doctor, sent to your front desk by WhatsApp and email</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Health check packages, news and events, and careers sections your staff can update</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Google Business Profile set up for the main hospital</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>English (Arabic if required)</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>30 days of free fixes after launch</span>
          </li>
        </ul>

        <a href="<?php echo esc_url($contact_url . '?package=hospital'); ?>" class="pkg-btn pkg-btn--primary">
          Get a quote for my hospital
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
      </div>

      <!-- 3. Multi-specialty / Medical College -->
      <div class="pkg-card">
        <div class="pkg-card__header">
          <h3 class="pkg-card__title">Multi-specialty hospital or medical college</h3>
          <p class="pkg-card__audience">For hospitals with 16 or more departments, several branches, or linked nursing and medical colleges</p>
          <div class="pkg-card__pricing">
            <span class="pkg-card__price-prefix">From</span>
            <span class="pkg-card__price-val">₹1,25,000</span>
            <span class="pkg-card__price-term">one-time, plus GST</span>
          </div>
          <div class="pkg-card__timeline">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Ready in: 8 to 12 weeks
          </div>
        </div>

        <ul class="pkg-card__features">
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Unlimited departments and doctors</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Find-a-doctor search by name, speciality, branch and day</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Separate sections for each branch and linked college, academy or research centre</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Online booking connected to your hospital software (HMS), quoted after we check its API</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>Admin roles, so each department or college can update only its own pages</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>English, with Arabic available as an add-on</span>
          </li>
          <li>
            <span class="pkg-check"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
            <span>90 days of free fixes after launch</span>
          </li>
        </ul>

        <a href="<?php echo esc_url($contact_url . '?package=medical-college'); ?>" class="pkg-btn pkg-btn--outline">
          Talk to us about your hospital
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ================= PRICING COMPARISON TABLE ================= -->
<section class="pkg-table-sec" id="comparison">
  <div class="pkg-wrap">
    <div class="pkg-sec-head">
      <h2>Healthcare package comparison</h2>
      <p>Compare features, timelines, and limits side by side to choose the best fit for your facility.</p>
    </div>

    <div class="pt-wrap">
      <table class="pt-table">
        <thead>
          <tr>
            <th></th>
            <th>Clinic</th>
            <th>Hospital</th>
            <th>Multi-specialty / college</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th scope="row">Starts from</th>
            <td><span class="pt-hl">₹15,000</span></td>
            <td><span class="pt-hl">₹80,000</span></td>
            <td><span class="pt-hl">₹1,25,000</span></td>
          </tr>
          <tr>
            <th scope="row">Pages or departments</th>
            <td>Up to <b>8 pages</b></td>
            <td>Up to <b>15 departments</b></td>
            <td>Unlimited</td>
          </tr>
          <tr>
            <th scope="row">Doctor profiles</th>
            <td>Up to <b>5</b></td>
            <td>Up to <b>40</b>, searchable</td>
            <td>Unlimited, searchable</td>
          </tr>
          <tr>
            <th scope="row">Appointment requests</th>
            <td>Form to WhatsApp and email</td>
            <td>By department and doctor</td>
            <td>Connected to your HMS (quoted)</td>
          </tr>
          <tr>
            <th scope="row">Branches and colleges</th>
            <td>n/a</td>
            <td><b>1 branch</b></td>
            <td>All branches and colleges</td>
          </tr>
          <tr>
            <th scope="row">Languages</th>
            <td>English, &amp; Arabic (Google Translator)</td>
            <td>English, &amp; Arabic (Google Translator)</td>
            <td>English, Malayalam (+ Arabic add-on)</td>
          </tr>
          <tr>
            <th scope="row">Google Business Profile</th>
            <td>Set up</td>
            <td>Main + <b>1 branch</b></td>
            <td>Every branch</td>
          </tr>
          <tr>
            <th scope="row">Free fixes after launch</th>
            <td><b>30 days</b></td>
            <td><b>30 days</b></td>
            <td><b>90 days</b></td>
          </tr>
          <tr>
            <th scope="row">Typical timeline</th>
            <td><b>2 to 3 weeks</b></td>
            <td><b>5 to 7 weeks</b></td>
            <td><b>8 to 12 weeks</b></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ================= BUSINESS & ECOMMERCE WEBSITES ================= -->
<section class="pkg-table-sec pkg-table-sec--alt" id="business-packages">
  <div class="pkg-wrap">
    <div class="pkg-sec-head">
      <h2>Business and ecommerce websites</h2>
      <p>For schools, builders, manufacturers, food brands and service businesses across Kerala and the Gulf.</p>
    </div>

    <div class="st-wrap">
      <table class="st-table">
        <thead>
          <tr>
            <th>Package</th>
            <th>Starts from</th>
            <th>Best for</th>
            <th>What’s included</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th scope="row"><a href="<?php echo esc_url(home_url('/services/website-development/')); ?>">Business website</a></th>
            <td class="st-price">₹20,000</td>
            <td class="st-best">Companies, schools and service businesses</td>
            <td>Up to 10 pages, enquiry forms, WhatsApp, Google Business Profile. Ready in 2 to 3 weeks.</td>
          </tr>
          <tr>
            <th scope="row"><a href="<?php echo esc_url(home_url('/services/e-commerce/')); ?>">Ecommerce store</a></th>
            <td class="st-price">₹50,000</td>
            <td class="st-best">Brands selling online across India and the Gulf</td>
            <td>WooCommerce or Shopify, up to 50 products loaded, payment gateway, shipping and GST settings, order emails, training. Ready in 4 to 6 weeks.</td>
          </tr>
          <tr>
            <th scope="row"><a href="<?php echo esc_url(home_url('/services/custom-web-apps/')); ?>">Custom web application</a></th>
            <td class="st-price">₹1,00,000</td>
            <td class="st-best">Portals, booking systems, ERPs and dashboards</td>
            <td>Fixed quote after a paid or free discovery session. Examples: nursing college admission portal, hospital career portal. ERP, MIS for any kind of institutions</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ================= INCLUDED IN EVERY PACKAGE ================= -->
<section class="pkg-inclusions-sec" id="included">
  <div class="pkg-wrap">
    <div class="pkg-sec-head">
      <h2>Included in every website package</h2>
      <p>Whichever package you choose, these come as standard with zero hidden fees:</p>
    </div>

    <div class="pkg-inc-grid">
       <div class="pkg-inc-item">
        <div class="pkg-inc-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        </div>
        <div class="pkg-inc-text">The above pricing is the starting standard price; the scope, timeline, technology, and cost may vary according to your specific requirements.</div>
      </div>

      <div class="pkg-inc-item">
        <div class="pkg-inc-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l3-2 3 2 3-2 3 2 3-2V2l-3 2-3-2-3 2-3-2z"/><path d="M8 8h8"/><path d="M8 12h8"/></svg>
        </div>
        <div class="pkg-inc-text">The above costs are development charges (one-time) only. Hosting charges and domain registration charges are extra.</div>
      </div>
      <div class="pkg-inc-item">
        <div class="pkg-inc-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
        </div>
        <div class="pkg-inc-text">Page designs you approve before we build anything</div>
      </div>

      <div class="pkg-inc-item">
        <div class="pkg-inc-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
        </div>
        <div class="pkg-inc-text">A site built for phones first and tested on real Android phones and iPhones</div>
      </div>

      <div class="pkg-inc-item">
        <div class="pkg-inc-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </div>
        <div class="pkg-inc-text">On-page SEO basics: page titles, meta descriptions, headings, image alt text, sitemap and schema</div>
      </div>

      <div class="pkg-inc-item">
        <div class="pkg-inc-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
        </div>
        <div class="pkg-inc-text">Google Analytics, Search Console and Microsoft Clarity set up in your name</div>
      </div>

      <div class="pkg-inc-item">
        <div class="pkg-inc-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
        </div>
        <div class="pkg-inc-text">SSL certificate and a speed check before launch</div>
      </div>

      <div class="pkg-inc-item">
        <div class="pkg-inc-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="pkg-inc-text">An admin panel your staff can use, plus training and a short written guide</div>
      </div>

      <div class="pkg-inc-item">
        <div class="pkg-inc-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
        </div>
        <div class="pkg-inc-text">The domain, hosting account and website files in your name (if required), with admin access from day one</div>
      </div>

     
    </div>
  </div>
</section>

<!-- ================= CARE PLANS ================= -->
<section class="pkg-table-sec" id="care-plans">
  <div class="pkg-wrap">
    <div class="pkg-sec-head">
      <h2>Care plans: keeping your website updated and secure</h2>
      <p>A website needs regular updates, backups and small changes after launch. Pay monthly, or pay yearly and get two months free. The plan is optional, and the site stays yours either way. See what's covered on our website maintenance page.</p>
        <!-- <a href="<?php echo esc_url(home_url('/services/website-maintenance/')); ?>" style="color: #1a56db; text-decoration: underline; font-weight: 600;">website maintenance page</a>.</p> -->
    </div>

    <div class="cp-wrap">
      <table class="cp-table">
        <thead>
          <tr>
            <th></th>
            <th>Essential</th>
            <th>Growth</th>
            <th>Hospital Care</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th scope="row">Monthly</th>
            <td>₹1,500</td>
            <td>₹3,500</td>
            <td>₹8,000</td>
          </tr>
          <tr>
            <th scope="row">Yearly (2 months free)</th>
            <td>₹15,000</td>
            <td>₹35,000</td>
            <td>₹80,000</td>
          </tr>
          <tr>
            <th scope="row">Best for</th>
            <td>Clinics and small business sites</td>
            <td>Busy clinics and business sites that change often</td>
            <td>Hospitals and medical colleges</td>
          </tr>
          <tr>
            <th scope="row">WordPress, theme and plugin updates</th>
            <td>Monthly</td>
            <td>Weekly</td>
            <td>Weekly</td>
          </tr>
          <tr>
            <th scope="row">Backups</th>
            <td>Weekly</td>
            <td>Daily</td>
            <td>Daily, kept for 30 days</td>
          </tr>
          <tr>
            <th scope="row">Security and uptime monitoring</th>
            <td>Yes</td>
            <td>Yes</td>
            <td>Yes, with alerts to our team</td>
          </tr>
          <tr>
            <th scope="row">Domain and SSL renewal tracking</th>
            <td>Yes</td>
            <td>Yes</td>
            <td>Yes, for every domain you own</td>
          </tr>
          <tr>
            <th scope="row">Content changes included</th>
            <td>1 hour a month</td>
            <td>4 hours a month</td>
            <td>10 hours a month</td>
          </tr>
          <tr>
            <th scope="row">Doctor and timing updates</th>
            <td>Within 1 working day</td>
            <td>Within 1 working day</td>
            <td>Within 1 working day</td>
          </tr>
          <tr>
            <th scope="row">Monthly report</th>
            <td>n/a</td>
            <td>Traffic and enquiries</td>
            <td>Traffic, enquiries and appointment requests</td>
          </tr>
          <tr>
            <th scope="row">Support</th>
            <td>Email and WhatsApp</td>
            <td>Email and WhatsApp</td>
            <td>Priority phone and WhatsApp, named contact</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ================= ADD-ONS ================= -->
<section class="pkg-table-sec pkg-table-sec--alt" id="addons">
  <div class="pkg-wrap">
    <div class="pkg-sec-head">
      <h2>Add-ons</h2>
      <p>Customise your website with extra language options, integrations, or marketing services as needed.</p>
    </div>

    <div class="ad-wrap">
      <table class="ad-table">
        <thead>
          <tr>
            <th>Add-on</th>
            <th>Price</th>
            <th>Notes</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th scope="row">Arabic version (right-to-left layout)</th>
            <td class="ad-price">From ₹15,000</td>
            <td>For hospitals and Ayurveda centres with Gulf patients. Translation checked by a native speaker.</td>
          </tr>
          <tr>
            <th scope="row">Malayalam pages</th>
            <td class="ad-price">From ₹10,000</td>
            <td>Only if not already included in your package.</td>
          </tr>
          <tr>
            <th scope="row">Content writing</th>
            <td class="ad-price">₹1,500 per page</td>
            <td>If you’d like us to write the page copy.</td>
          </tr>
          <tr>
            <th scope="row">Booking connected to your HMS</th>
            <td class="ad-price">Quoted</td>
            <td>Depends on your software and its API. We check it before quoting.</td>
          </tr>
          <tr>
            <th scope="row">Online payment for consultations</th>
            <td class="ad-price">From ₹10,000</td>
            <td>Razorpay or a similar gateway</td>
          </tr>
          <tr>
            <th scope="row">Hosting</th>
            <td class="ad-price">From ₹6,000 a year</td>
            <td>Fast, secure Linux Shared hosting with SSL. Free if you keep your own good host.</td>
          </tr>
          <tr>
            <th scope="row">Domain name</th>
            <td class="ad-price">At cost</td>
            <td>Registered in your name if required.</td>
          </tr>
          <tr>
            <th scope="row">Business email</th>
            <td class="ad-price">price per mailbox per year depend on thirdparty</td>
            <td>Google Workspace, Microsoft 365 or cPanel email, set up and supported.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ================= MARKETING SERVICES ================= -->
<section class="pkg-table-sec" id="marketing-services">
  <div class="pkg-wrap">
    <div class="pkg-sec-head">
      <h2>Marketing services (monthly)</h2>
      <p>Once the new site is live, these bring more patients and customers to it.</p>
    </div>

    <div class="mk-wrap">
      <table class="mk-table">
        <thead>
          <tr>
            <th>Service</th>
            <th>Starts from</th>
            <th>What it covers</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th scope="row">SEO</a></th>
            <td class="mk-price">₹12,000 a month</td>
            <td>Technical fixes, page content, Google Business Profile, reviews, monthly report</td>
          </tr>
          <tr>
            <th scope="row">Google Ads management</a></th>
            <td class="mk-price">₹10,000 a month + ad spend</td>
            <td>Campaign setup, weekly optimisation, call and enquiry tracking, monthly report. Ad spend is paid to Google directly.</td>
          </tr>
          <tr>
            <th scope="row">Social media marketing</a></th>
            <td class="mk-price">₹15,000 a month</td>
            <td>Content calendar, 12 posts and 4 reels a month, publishing on Instagram and Facebook</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ================= HOW PAYMENT WORKS ================= -->
<section class="pkg-payment-sec" id="payment-terms">
  <div class="pkg-wrap">
    <div class="pkg-sec-head">
      <h2>How payment works</h2>
      <p>Clear quotes, structured milestones, and zero hidden fees.</p>
    </div>

    <style>
      .pkg-payment-sec {
        padding: 90px 0 110px;
        background: #ffffff !important;
        border-top: 1px solid var(--pkg-line);
      }
      .pkg-pay-layout {
        display: grid;
        grid-template-columns: 1fr 1.15fr;
        gap: 48px;
        align-items: start;
        max-width: 1160px;
        margin: 0 auto;
      }
      /* Left Column: Sticky Image Card */
      .pkg-pay-media {
        position: sticky;
        top: calc(var(--pkg-header-h, 80px) + 32px);
        border-radius: 24px;
        overflow: hidden;
        background: linear-gradient(145deg, #f0f4ff 0%, #e8f0fe 100%);
        border: 1px solid #d8e3f8;
        box-shadow: 0 24px 50px -20px rgba(11, 20, 55, 0.22);
      }
      .pkg-pay-media img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
        border-radius: 24px;
        transition: transform 0.4s ease;
      }
      .pkg-pay-media:hover img {
        transform: scale(1.02);
      }
      .pkg-pay-media__badge {
        position: absolute;
        bottom: 20px;
        left: 20px;
        right: 20px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(61, 90, 254, 0.2);
        border-radius: 16px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 12px 28px -10px rgba(11, 20, 55, 0.18);
      }
      .pkg-pay-badge-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(61, 90, 254, 0.12);
        color: #3d5afe;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }
      .pkg-pay-badge-text {
        font-family: var(--font-heading);
        font-size: 13.5px;
        font-weight: 700;
        color: #0b1437;
        line-height: 1.35;
      }
      .pkg-pay-badge-text span {
        display: block;
        font-family: var(--font-body);
        font-size: 12px;
        font-weight: 500;
        color: #667085;
      }

      /* Right Column: Toggles */
      .pkg-pay-toggles {
        display: flex;
        flex-direction: column;
        gap: 18px;
      }
      .pkg-pay-toggle-item {
        background: #ffffff;
        border: 1px solid #e4e7ec;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 6px;
        transition: border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
      }
      .pkg-pay-toggle-item:last-child {
        margin-bottom: 0;
      }
      .pkg-pay-toggle-item.is-open {
        border-color: #3d5afe;
        box-shadow: 0 12px 28px -12px rgba(61, 90, 254, 0.18);
        background: #ffffff;
      }
      .pkg-pay-toggle-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 22px;
        background: transparent;
        border: none;
        cursor: pointer;
        text-align: left;
        gap: 14px;
        font-family: inherit;
      }
      .pkg-pay-toggle-left {
        display: flex;
        align-items: center;
        gap: 12px;
      }
      .pkg-pay-toggle-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(61, 90, 254, 0.08);
        color: #3d5afe;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background 0.25s ease, color 0.25s ease;
      }
      .pkg-pay-toggle-item.is-open .pkg-pay-toggle-icon {
        background: #3d5afe;
        color: #ffffff;
      }
      .pkg-pay-toggle-icon svg {
        width: 18px;
        height: 18px;
      }
      .pkg-pay-toggle-btn h3 {
        margin: 0;
        font-family: var(--font-heading);
        font-size: 16.5px;
        font-weight: 700;
        color: #0b1437;
      }
      .pkg-pay-toggle-chevron {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #f4f6ff;
        color: #3d5afe;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.35s cubic-bezier(0.25, 1, 0.5, 1), background 0.3s ease, color 0.3s ease;
      }
      .pkg-pay-toggle-chevron svg {
        width: 15px;
        height: 15px;
        transition: transform 0.35s cubic-bezier(0.25, 1, 0.5, 1);
      }
      .pkg-pay-toggle-item.is-open .pkg-pay-toggle-chevron {
        background: #3d5afe;
        color: #ffffff;
        transform: rotate(180deg);
      }
      .pkg-pay-toggle-body {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.28s ease;
        opacity: 0;
        padding: 0;
      }
      .pkg-pay-toggle-item.is-open .pkg-pay-toggle-body {
        opacity: 1;
      }
      .pkg-pay-toggle-inner {
        padding: 4px 24px 28px;
      }
      .pkg-pay-toggle-inner p {
        margin: 0;
        font-size: 15px;
        line-height: 1.68;
        color: #475467;
      }

      @media (max-width: 992px) {
        .pkg-pay-layout {
          grid-template-columns: 1fr;
          gap: 36px;
        }
        .pkg-pay-media {
          position: static;
          top: auto;
          max-width: 520px;
          margin: 0 auto;
        }
      }
    </style>

    <div class="pkg-pay-layout">
      <!-- Left side: Suitable Image -->
      <div class="pkg-pay-media">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/rcfi.webp'); ?>" alt="Digibeat website payment milestones and terms" loading="lazy">
        <!-- <div class="pkg-pay-media__badge">
          <div class="pkg-pay-badge-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
          </div>
          <div class="pkg-pay-badge-text">
            100% Transparent Terms
            <span>Fixed quote guarantee · No surprise invoices</span>
          </div>
        </div> -->
      </div>

      <!-- Right side: Toggles -->
      <div class="pkg-pay-toggles">
        <!-- 1. Fixed quote -->
        <div class="pkg-pay-toggle-item is-open">
          <button type="button" class="pkg-pay-toggle-btn" aria-expanded="true">
            <div class="pkg-pay-toggle-left">
              <span class="pkg-pay-toggle-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
              </span>
              <h3>Fixed quote</h3>
            </div>
            <span class="pkg-pay-toggle-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
          </button>
          <div class="pkg-pay-toggle-body">
            <div class="pkg-pay-toggle-inner">
              <p>After a short call, within 2 working days. Anything you add later is quoted before we do it.</p>
            </div>
          </div>
        </div>

        <!-- 2. Payment schedule -->
        <div class="pkg-pay-toggle-item">
          <button type="button" class="pkg-pay-toggle-btn" aria-expanded="false">
            <div class="pkg-pay-toggle-left">
              <span class="pkg-pay-toggle-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><line x1="6" y1="15" x2="10" y2="15"/></svg>
              </span>
              <h3>Payment schedule</h3>
            </div>
            <span class="pkg-pay-toggle-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
          </button>
          <div class="pkg-pay-toggle-body">
            <div class="pkg-pay-toggle-inner">
              <p><b>50%</b> to start, <b>30%</b> when you approve the designs, <b>20%</b> before the site goes live.</p>
            </div>
          </div>
        </div>

        <!-- 3. GST -->
        <div class="pkg-pay-toggle-item">
          <button type="button" class="pkg-pay-toggle-btn" aria-expanded="false">
            <div class="pkg-pay-toggle-left">
              <span class="pkg-pay-toggle-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
              </span>
              <h3>GST</h3>
            </div>
            <span class="pkg-pay-toggle-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
          </button>
          <div class="pkg-pay-toggle-body">
            <div class="pkg-pay-toggle-inner">
              <p>Not Applicable.</p>
            </div>
          </div>
        </div>

        <!-- 4. Gulf clients -->
        <div class="pkg-pay-toggle-item">
          <button type="button" class="pkg-pay-toggle-btn" aria-expanded="false">
            <div class="pkg-pay-toggle-left">
              <span class="pkg-pay-toggle-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1 4-10z"/></svg>
              </span>
              <h3>Gulf clients</h3>
            </div>
            <span class="pkg-pay-toggle-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
          </button>
          <div class="pkg-pay-toggle-body">
            <div class="pkg-pay-toggle-inner">
              <p>Quotes in Indian rupees, payable by international bank transfer. Quotes in AED or SAR on request.</p>
            </div>
          </div>
        </div>

        <!-- 5. Care plans -->
        <div class="pkg-pay-toggle-item">
          <button type="button" class="pkg-pay-toggle-btn" aria-expanded="false">
            <div class="pkg-pay-toggle-left">
              <span class="pkg-pay-toggle-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              </span>
              <h3>Care plans</h3>
            </div>
            <span class="pkg-pay-toggle-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
          </button>
          <div class="pkg-pay-toggle-body">
            <div class="pkg-pay-toggle-inner">
              <p>Billed monthly or yearly in advance. Cancel with 30 days' notice.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ================= PRICING QUESTIONS (FAQ) ================= -->
<section class="pkg-faq-sec" id="faq">
  <div class="pkg-wrap">
    <div class="pkg-sec-head">
      <h2>Pricing questions</h2>
      <p>Common questions about hospital and clinic website costs, timelines, and care plans.</p>
    </div>

    <style>
      .pkg-faq-sec {
        padding: 90px 0 0;
        background: #ffffff !important;
        border-top: 1px solid var(--pkg-line);
      }
      .pkg-faq-list {
        max-width: 900px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 16px;
      }
      .pkg-faq-item {
        background: #ffffff;
        border: 1px solid #e4e7ec;
        border-radius: 16px;
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
      }
      .pkg-faq-item.is-open {
        border-color: #3d5afe;
        box-shadow: 0 10px 30px -10px rgba(61,90,254,0.12);
      }
      .pkg-faq-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 22px 26px;
        background: transparent;
        border: none;
        cursor: pointer;
        text-align: left;
        gap: 16px;
        font-family: inherit;
      }
      .pkg-faq-btn h3 {
        margin: 0;
        font-family: var(--font-heading);
        font-size: 17px;
        font-weight: 700;
        color: #0b1437;
        line-height: 1.4;
      }
      .pkg-faq-chevron {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #f4f6ff;
        color: #3d5afe;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.35s cubic-bezier(0.25, 1, 0.5, 1), background 0.3s ease, color 0.3s ease;
      }
      .pkg-faq-chevron svg {
        width: 16px;
        height: 16px;
        transition: transform 0.35s cubic-bezier(0.25, 1, 0.5, 1);
      }
      .pkg-faq-item.is-open .pkg-faq-chevron {
        background: #3d5afe;
        color: #ffffff;
        transform: rotate(180deg);
      }
      .pkg-faq-body {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.28s ease;
        opacity: 0;
        padding: 0;
      }
      .pkg-faq-item.is-open .pkg-faq-body {
        opacity: 1;
      }
      .pkg-faq-inner {
        padding: 4px 26px 28px;
      }
      .pkg-faq-inner p {
        margin: 0 0 16px 0;
        padding-bottom: 4px;
        font-size: 15px;
        line-height: 1.7;
        color: #475467;
      }
      .pkg-faq-inner p:last-child {
        margin-bottom: 0;
      }
    </style>

    <div class="pkg-faq-list">
      <div class="pkg-faq-item is-open">
        <button type="button" class="pkg-faq-btn" aria-expanded="true">
          <h3>How much does a hospital website cost in Kerala?</h3>
          <span class="pkg-faq-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
        </button>
        <div class="pkg-faq-body">
          <div class="pkg-faq-inner">
            <p>At Digibeat, a hospital website with up to 15 departments starts from ₹80,000, and a multi-specialty hospital or medical college website starts from ₹1,25,000. The final price depends on the number of departments and doctors, booking, languages and linked colleges. We give one fixed quote after a short call.</p>
          </div>
        </div>
      </div>

      <div class="pkg-faq-item">
        <button type="button" class="pkg-faq-btn" aria-expanded="false">
          <h3>How much does a clinic or doctor website cost?</h3>
          <span class="pkg-faq-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
        </button>
        <div class="pkg-faq-body">
          <div class="pkg-faq-inner">
            <p>Digibeat's clinic websites start from ₹15,000. That covers up to 8 pages, up to 5 doctor profiles, an appointment request form, WhatsApp buttons, Google Business Profile setup, and English and Malayalam pages. Most clinic sites are ready in 2 to 3 weeks.</p>
          </div>
        </div>
      </div>

      <div class="pkg-faq-item">
        <button type="button" class="pkg-faq-btn" aria-expanded="false">
          <h3>Are your prices fixed?</h3>
          <span class="pkg-faq-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
        </button>
        <div class="pkg-faq-body">
          <div class="pkg-faq-inner">
            <p>Yes. Once we agree on the scope, the quote is fixed. If you add something later, we quote it separately before doing it.</p>
          </div>
        </div>
      </div>

      <div class="pkg-faq-item">
        <button type="button" class="pkg-faq-btn" aria-expanded="false">
          <h3>Why does a hospital website cost more than a clinic website?</h3>
          <span class="pkg-faq-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
        </button>
        <div class="pkg-faq-body">
          <div class="pkg-faq-inner">
            <p>A hospital site has many more pages, a searchable doctor directory, booking by department, and often branches and colleges. Each department needs its own content, doctors and timings, and that takes more design, data entry and testing.</p>
          </div>
        </div>
      </div>

      <div class="pkg-faq-item">
        <button type="button" class="pkg-faq-btn" aria-expanded="false">
          <h3>Do I have to take a care plan?</h3>
          <span class="pkg-faq-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
        </button>
        <div class="pkg-faq-body">
          <div class="pkg-faq-inner">
            <p>No. The website is yours either way. Most clinics and hospitals take one because doctors, timings and plugins change every month, and a plan keeps the site updated and backed up without extra invoices.</p>
          </div>
        </div>
      </div>

      <div class="pkg-faq-item">
        <button type="button" class="pkg-faq-btn" aria-expanded="false">
          <h3>What isn't included in the price?</h3>
          <span class="pkg-faq-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
        </button>
        <div class="pkg-faq-body">
          <div class="pkg-faq-inner">
            <p>Google Ads spend, paid plugins or themes your site may need, professional photography, and third-party fees such as payment gateway or HMS licence charges. We list any of these in your quote before you agree to it.</p>
          </div>
        </div>
      </div>

      <div class="pkg-faq-item">
        <button type="button" class="pkg-faq-btn" aria-expanded="false">
          <h3>Will I own the website?</h3>
          <span class="pkg-faq-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
        </button>
        <div class="pkg-faq-body">
          <div class="pkg-faq-inner">
            <p>Yes. The domain, hosting account and website files are in your name, and you get admin access from day one. If you ever move to another agency, we hand everything over.</p>
          </div>
        </div>
      </div>

      <div class="pkg-faq-item">
        <button type="button" class="pkg-faq-btn" aria-expanded="false">
          <h3>Do you work with hospitals and clinics in the Gulf?</h3>
          <span class="pkg-faq-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
        </button>
        <div class="pkg-faq-body">
          <div class="pkg-faq-inner">
            <p>Yes. We build for clients in the UAE, Saudi Arabia and other Gulf countries over calls and WhatsApp. Quotes are in rupees, and we can quote in dirhams or riyals on request.</p>
          </div>
        </div>
      </div>

      <div class="pkg-faq-item">
        <button type="button" class="pkg-faq-btn" aria-expanded="false">
          <h3>Why not use a cheaper template website?</h3>
          <span class="pkg-faq-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
        </button>
        <div class="pkg-faq-body">
          <div class="pkg-faq-inner">
            <p>A template can work for a single doctor who needs a basic page. Hospitals usually outgrow them, because templates rarely handle a searchable doctor list, department booking, Malayalam and Arabic pages, or support from a team you can call.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= BOTTOM CTA ================= -->
<section class="pkg-cta-sec">
  <div class="pkg-wrap">
    <div class="pkg-cta-banner">
      <div class="pkg-cta-banner__content">
        <h2>Not sure which package fits?</h2>
        <p>Tell us how many departments and doctors you have, or send us your current website. We'll suggest a package and send a fixed quote</p>
      </div>
      <div class="pkg-cta-banner__actions">
        <a href="<?php echo esc_url($contact_url); ?>" class="pkg-btn pkg-btn--primary">
          Get a fixed quote
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
        <a href="<?php echo esc_url($check_url); ?>" class="pkg-btn pkg-btn--outline">
          Free website check
        </a>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
  /* Keep body padding in sync with the real header height */
  var headerWrap = document.getElementById('pkg-header-wrap');
  function syncHeaderHeight() {
    if (!headerWrap) return;
    var headerEl = headerWrap.querySelector('.db-header') || headerWrap;
    var h = headerEl.offsetHeight;
    if (h > 0) { document.documentElement.style.setProperty('--pkg-header-h', h + 'px'); }
  }
  syncHeaderHeight();
  window.addEventListener('resize', syncHeaderHeight);
  window.addEventListener('load', syncHeaderHeight);

  /* Single-open Accordion Engine for Payment Toggles & FAQ */
  function initAccordionGroup(containerSelector, itemClass, btnClass, bodyClass) {
    var containers = document.querySelectorAll(containerSelector);
    containers.forEach(function (container) {
      var items = container.querySelectorAll('.' + itemClass);

      function refreshHeights() {
        items.forEach(function (item) {
          var body = item.querySelector('.' + bodyClass);
          var btn = item.querySelector('.' + btnClass);
          if (!body) return;
          if (item.classList.contains('is-open')) {
            body.style.maxHeight = body.scrollHeight + 'px';
            if (btn) btn.setAttribute('aria-expanded', 'true');
          } else {
            body.style.maxHeight = '0px';
            if (btn) btn.setAttribute('aria-expanded', 'false');
          }
        });
      }

      refreshHeights();
      window.addEventListener('resize', refreshHeights);

      container.addEventListener('click', function (e) {
        var btn = e.target.closest('.' + btnClass);
        if (!btn) return;
        var item = btn.closest('.' + itemClass);
        if (!item || !container.contains(item)) return;
        var body = item.querySelector('.' + bodyClass);
        if (!body) return;

        var isAlreadyOpen = item.classList.contains('is-open');

        // Close ALL items in this container
        items.forEach(function (otherItem) {
          if (otherItem.classList.contains('is-open')) {
            var otherBody = otherItem.querySelector('.' + bodyClass);
            var otherBtn = otherItem.querySelector('.' + btnClass);
            if (otherBody) {
              otherBody.style.maxHeight = otherBody.scrollHeight + 'px';
              otherBody.offsetHeight; // force reflow
              otherItem.classList.remove('is-open');
              if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
              otherBody.style.maxHeight = '0px';
            }
          }
        });

        // If the clicked item was closed, open it smoothly
        if (!isAlreadyOpen) {
          item.classList.add('is-open');
          btn.setAttribute('aria-expanded', 'true');
          body.style.maxHeight = body.scrollHeight + 'px';
        }
      });
    });
  }

  initAccordionGroup('.pkg-pay-toggles', 'pkg-pay-toggle-item', 'pkg-pay-toggle-btn', 'pkg-pay-toggle-body');
  initAccordionGroup('.pkg-faq-list', 'pkg-faq-item', 'pkg-faq-btn', 'pkg-faq-body');
})();
</script>

<?php include 'footer.php'; ?>