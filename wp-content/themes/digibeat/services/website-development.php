<?php
/**
 * Template Name: Services - Website Development
 * Slug: website-development
 * URL: /services/website-development/
 */
$pageTitle   = "Website Development in Kozhikode for Hospitals, Clinics & Businesses — Digibeat";
$pageDesc    = "Digibeat provides website development in Kozhikode for hospitals, clinics, schools and businesses across Kerala and the Gulf. Fast loading, SEO-ready and easy to update.";
$active_page = 'services';

include get_template_directory() . '/header.php';
?>

<style>
  :root {
    --wdv-bg: #FFFFFF;
    --wdv-bg-soft: #F8FAFC;
    --wdv-bg-alt: #F1F5F9;
    --wdv-ink: #0B1324;
    --wdv-body: #475569;
    --wdv-muted: #64748B;
    --wdv-primary: #3B5BF5;
    --wdv-primary-hover: #2643D0;
    --wdv-primary-soft: #EEF2FF;
    --wdv-teal: #0D9488;
    --wdv-teal-soft: #F0FDFA;
    --wdv-green: #10B981;
    --wdv-card: #FFFFFF;
    --wdv-line: #E2E8F0;
    --wdv-shadow: 0 4px 20px rgba(11, 19, 36, 0.05);
    --wdv-shadow-lg: 0 16px 36px rgba(11, 19, 36, 0.08);
  }

  .wdv-page {
    background-color: var(--wdv-bg);
    color: var(--wdv-ink);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
    overflow-x: clip;
    line-height: 1.6;
  }
  .wdv-page * {
    box-sizing: border-box;
  }

  .wdv-wrap {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* Content sections with max-width up to 1440px
     - The hero
     - Who our website development service is for
     - What's included in every website development project
     - Recent hospital websites we've built */
  .wdv-hero .wdv-wrap,
  .wdv-audience-sec .wdv-wrap,
  .wdv-included-sec .wdv-wrap,
  .wdv-hospitals-sec .wdv-wrap {
    max-width: 1440px;
  }

  /* Breadcrumbs */
  .wdv-crumb {
    font-size: 13.5px;
    color: var(--wdv-muted);
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .wdv-crumb a {
    color: var(--wdv-primary);
    text-decoration: none;
    font-weight: 500;
  }
  .wdv-crumb a:hover {
    text-decoration: underline;
  }
  .wdv-crumb span.sep {
    color: #CBD5E1;
  }

  /* Typography */
  .wdv-page h1, .wdv-page h2, .wdv-page h3, .wdv-page h4 {
    color: var(--wdv-ink);
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.25;
  }
  .wdv-page p {
    color: var(--wdv-body);
    font-size: 16px;
    line-height: 1.7;
    margin: 0 0 16px 0;
  }
  .wdv-page a.wdv-inline-link {
    color: var(--wdv-primary);
    text-decoration: underline;
    font-weight: 500;
    text-underline-offset: 3px;
  }
  .wdv-page a.wdv-inline-link:hover {
    color: var(--wdv-primary-hover);
  }

  /* Hero Section */
  .wdv-hero {
    padding: 60px 0 70px;
    background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
    border-bottom: 1px solid var(--wdv-line);
    position: relative;
  }
  .wdv-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--wdv-primary-soft);
    color: var(--wdv-primary);
    font-size: 13px;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 999px;
    margin-bottom: 20px;
    border: 1px solid rgba(59, 91, 245, 0.15);
  }
  .wdv-hero-badge span.dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--wdv-primary);
  }
  .wdv-hero h1 {
    font-size: clamp(32px, 4.2vw, 48px);
    line-height: 1.18;
    max-width: 980px;
    margin-bottom: 24px;
  }
  .wdv-hero-lead {
    font-size: clamp(17px, 1.8vw, 20px);
    line-height: 1.65;
    color: #334155;
    max-width: 860px;
    margin-bottom: 36px;
  }
  .wdv-hero-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 16px;
    margin-bottom: 36px;
  }
  .wdv-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--wdv-primary);
    color: #FFFFFF !important;
    font-weight: 600;
    font-size: 15px;
    padding: 14px 28px;
    border-radius: 10px;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(59, 91, 245, 0.3);
    transition: all 0.2s ease;
  }
  .wdv-btn-primary:hover {
    background: var(--wdv-primary-hover);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(59, 91, 245, 0.38);
  }
  .wdv-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #FFFFFF;
    color: var(--wdv-ink) !important;
    font-weight: 600;
    font-size: 15px;
    padding: 14px 24px;
    border-radius: 10px;
    text-decoration: none;
    border: 1px solid var(--wdv-line);
    transition: all 0.2s ease;
  }
  .wdv-btn-secondary:hover {
    background: var(--wdv-bg-soft);
    border-color: #CBD5E1;
    transform: translateY(-1px);
  }
  .wdv-talk-direct {
    font-size: 14px;
    color: var(--wdv-muted);
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .wdv-talk-direct a {
    color: var(--wdv-ink);
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
  }
  .wdv-talk-direct a:hover {
    color: var(--wdv-primary);
    text-decoration: underline;
  }
  .wdv-talk-action {
    white-space: nowrap;
  }

  /* Hero Showcase: Website Works Project Deck */
  .wdv-hero-slider-wrap {
    margin-top: 40px;
    margin-bottom: 24px;
  }
  .wdv-deck { position: relative; max-width: 1040px; margin: 0 auto; }

  .wdv-deck__controls { display: flex; align-items: center; justify-content: center; gap: 18px; margin-top: 26px; }
  .wdv-slider-arrow {
    width: 42px; height: 42px; border-radius: 50%;
    display: grid; place-items: center; cursor: pointer;
    background: #FFFFFF; color: var(--wdv-ink); border: 1px solid var(--wdv-line);
    box-shadow: 0 6px 16px -10px rgba(15, 23, 42, 0.4);
    transition: background .2s ease, color .2s ease, border-color .2s ease;
  }
  .wdv-slider-arrow:hover { background: var(--wdv-primary); border-color: var(--wdv-primary); color: #FFFFFF; }
  .wdv-deck__dots { display: flex; align-items: center; gap: 8px; }
  .wdv-deck__dot { position: relative; width: 10px; height: 10px; padding: 0; border: none; border-radius: 999px; background: #CBD5E1; cursor: pointer; overflow: hidden; transition: width .35s ease, background .3s ease; }
  .wdv-deck__dot.is-active { width: 44px; background: #DBE3FF; }
  .wdv-deck__dot i { position: absolute; inset: 0; background: var(--wdv-primary); transform: scaleX(0); transform-origin: left; }
  .wdv-deck__dot.is-active i { animation: wdv-progress var(--wdv-dur, 5s) linear forwards; }
  .wdv-deck.is-paused .wdv-deck__dot.is-active i { animation-play-state: paused; }
  @keyframes wdv-progress { to { transform: scaleX(1); } }

  /* Stack */
  .wdv-slider-viewport {
    position: relative;
    min-width: 0;
    padding: 52px 40px 0;
    touch-action: pan-y;
    user-select: none;
    -webkit-user-select: none;
    cursor: grab;
  }
  .wdv-slider-viewport:active { cursor: grabbing; }
  .wdv-slider-track { position: relative; width: 100%; aspect-ratio: 16 / 10.6; }
  .wdv-slide {
    position: absolute; inset: 0;
    display: flex; flex-direction: column;
    background: #FFFFFF;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 30px 60px -28px rgba(15, 23, 42, 0.45), 0 0 0 1px rgba(15, 23, 42, 0.06);
    transform-origin: 0% 0%;
    transition: transform .75s cubic-bezier(.2, .8, .2, 1), opacity .5s ease, filter .5s ease;
    will-change: transform;
    opacity: 0;
    pointer-events: none;
  }
  .wdv-slide[data-pos="0"]  { transform: none; opacity: 1; z-index: 5; pointer-events: auto; }
  .wdv-slide[data-pos="1"]  { transform: translate(56px, -24px) scale(.95); opacity: .85; z-index: 4; filter: brightness(.9) saturate(.85); }
  .wdv-slide[data-pos="2"]  { transform: translate(106px, -46px) scale(.9); opacity: .5; z-index: 3; filter: brightness(.85) saturate(.7); }
  .wdv-slide[data-pos="far"]{ transform: translate(146px, -64px) scale(.86); opacity: 0; z-index: 2; }
  .wdv-slide[data-pos="out"]{ transform: translate(-115%, 40px) rotate(-8deg); opacity: 0; z-index: 6; }
  .wdv-slide[data-pos="in"] { transform: translate(-115%, 40px) rotate(-8deg); opacity: 0; z-index: 6; transition: none; }
  .wdv-slide[hidden] { display: none; }
  .wdv-slide__shot { position: relative; flex: 1; min-height: 0; overflow: hidden; background: #0B1324; }
  .wdv-slide img {
    width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block;
    transition: object-position 6s ease;
  }
  .wdv-slide[data-pos="0"]:hover img { object-position: bottom center; }

  @media (max-width: 1024px) {
    .wdv-slider-viewport { padding: 46px 32px 0; }
  }
  @media (max-width: 640px) {
    .wdv-slider-viewport { padding: 24px 16px 0 10px; }
    .wdv-slide { border-radius: 12px; }
    .wdv-slide[data-pos="1"] { transform: translate(22px, -12px) scale(.95); }
    .wdv-slide[data-pos="2"] { transform: translate(42px, -23px) scale(.9); }
    .wdv-slide[data-pos="far"] { transform: translate(56px, -32px) scale(.86); }
    .wdv-deck__controls { margin-top: 20px; gap: 14px; }
    .wdv-slider-arrow { width: 38px; height: 38px; }
    .wdv-deck__dot.is-active { width: 34px; }
  }
  @media (prefers-reduced-motion: reduce) {
    .wdv-slide, .wdv-slide img { transition: none !important; animation: none !important; }
    .wdv-deck__dot.is-active i { animation: none; transform: scaleX(1); }
  }
  .wdv-hero-highlights {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 40px;
    padding-top: 36px;
    border-top: 1px solid var(--wdv-line);
  }
  .wdv-pill-card {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #FFFFFF;
    padding: 16px 20px;
    border-radius: 12px;
    border: 1px solid var(--wdv-line);
    box-shadow: var(--wdv-shadow);
  }
  .wdv-pill-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .wdv-pill-icon.blue { background: var(--wdv-primary-soft); color: var(--wdv-primary); }
  .wdv-pill-icon.green { background: #ECFDF5; color: #059669; }
  .wdv-pill-icon.teal { background: var(--wdv-teal-soft); color: var(--wdv-teal); }
  .wdv-pill-text strong {
    display: block;
    font-size: 14.5px;
    color: var(--wdv-ink);
  }
  .wdv-pill-text span {
    font-size: 12.5px;
    color: var(--wdv-muted);
  }

  /* Section Spacing */
  .wdv-section {
    padding: 80px 0;
  }
  .wdv-section.alt {
    background-color: var(--wdv-bg-soft);
    border-top: 1px solid var(--wdv-line);
    border-bottom: 1px solid var(--wdv-line);
  }
  .wdv-section-head {
    max-width: 860px;
    margin-bottom: 44px;
  }
  .wdv-tag {
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--wdv-primary);
    margin-bottom: 12px;
    display: block;
  }
  .wdv-section h2 {
    font-size: clamp(26px, 3.2vw, 36px);
    margin-bottom: 16px;
  }
  .wdv-section-lead {
    font-size: 17px;
    color: #475569;
    line-height: 1.7;
    margin: 0;
  }

  /* Who It Is For Box */
  .wdv-audience-box {
    background: #FFFFFF;
    border: 1px solid var(--wdv-line);
    border-radius: 16px;
    padding: 40px;
    box-shadow: var(--wdv-shadow);
  }
  .wdv-audience-text {
    font-size: 18px;
    line-height: 1.8;
    color: #1E293B;
    margin-bottom: 28px;
  }
  .wdv-routes-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-top: 24px;
  }
  .wdv-route-card {
    background: var(--wdv-bg-soft);
    border: 1px solid var(--wdv-line);
    border-radius: 12px;
    padding: 24px;
    transition: all 0.2s ease;
  }
  .wdv-route-card:hover {
    border-color: #CBD5E1;
    transform: translateY(-2px);
    box-shadow: var(--wdv-shadow);
  }
  .wdv-route-card h4 {
    font-size: 16px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .wdv-route-card p {
    font-size: 14px;
    color: var(--wdv-muted);
    margin: 0 0 12px 0;
    line-height: 1.6;
  }
  .wdv-route-card a {
    color: var(--wdv-primary);
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .wdv-route-card a:hover {
    text-decoration: underline;
  }

  /* =========================================================
     What's Included: Split Media & Line-Style Accordion Toggle
     ========================================================= */
  .wdv-split-grid {
    display: grid;
    grid-template-columns: 0.95fr 1.05fr;
    gap: 52px;
    align-items: start;
  }
  .wdv-split-media {
    position: -webkit-sticky;
    position: sticky;
    top: 110px;
    align-self: start;
    z-index: 2;
  }
  .wdv-split-img-card {
    border-radius: 20px;
    overflow: hidden;
    background: #FFFFFF;
    border: 1px solid var(--wdv-line);
    box-shadow: 0 12px 32px -10px rgba(11, 19, 36, 0.08);
  }
  .wdv-split-img-card img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
  }
  .wdv-split-content {
    min-width: 0;
  }

  /* Clean Line-Style Accordion / Toggle Format */
  .wdv-line-accordion {
    width: 100%;
    margin: 0;
    border-bottom: 1px solid var(--wdv-line);
  }
  .wdv-line-item {
    border-top: 1px solid var(--wdv-line);
    transition: background-color 0.2s ease;
  }
  .wdv-line-btn {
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
  .wdv-line-title {
    font-size: clamp(17px, 2.2vw, 20px);
    font-weight: 600;
    color: var(--wdv-ink);
    letter-spacing: -0.015em;
    line-height: 1.35;
    transition: color 0.2s ease;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .wdv-line-num {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--wdv-primary);
    background: var(--wdv-primary-soft);
    padding: 3px 9px;
    border-radius: 6px;
    letter-spacing: 0;
  }
  .wdv-line-icon {
    width: 24px;
    height: 24px;
    min-width: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--wdv-ink);
    transition: color 0.2s ease;
    flex-shrink: 0;
  }
  .wdv-line-icon svg {
    width: 20px;
    height: 20px;
    stroke: currentColor;
    stroke-width: 1.8;
  }
  .wdv-line-icon svg line.v-line {
    transform-origin: center;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
  }
  .wdv-line-item.is-open .wdv-line-icon svg line.v-line {
    transform: scaleY(0);
    opacity: 0;
  }

  .wdv-line-btn:hover .wdv-line-title,
  .wdv-line-item.is-open .wdv-line-title {
    color: var(--wdv-primary);
  }
  .wdv-line-btn:hover .wdv-line-icon,
  .wdv-line-item.is-open .wdv-line-icon {
    color: var(--wdv-primary);
  }

  .wdv-line-body {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--wdv-body);
    max-width: 860px;
    transition: max-height 0.38s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease;
    will-change: max-height, opacity;
  }
  .wdv-line-item.is-open .wdv-line-body {
    opacity: 1;
  }
  .wdv-line-inner {
    padding: 0 0 30px 0;
  }
  .wdv-line-list {
    list-style: none;
    padding: 0;
    margin: 0 0 16px 0;
  }
  .wdv-line-list li {
    position: relative;
    padding-left: 24px;
    margin-bottom: 12px;
    font-size: 15px;
    line-height: 1.65;
    color: var(--wdv-body);
  }
  .wdv-line-list li:last-child {
    margin-bottom: 0;
  }
  .wdv-line-list li::before {
    content: "✓";
    position: absolute;
    left: 0;
    top: 0;
    color: var(--wdv-green);
    font-weight: 700;
    font-size: 15px;
  }
  .wdv-line-footer {
    display: inline-block;
    font-size: 13px;
    font-weight: 600;
    color: var(--wdv-ink);
    background: #FFFFFF;
    border: 1px solid var(--wdv-line);
    padding: 7px 14px;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(11, 19, 36, 0.04);
  }

  /* Pricing Banner Box */
  .wdv-pricing-callout {
    background: linear-gradient(135deg, #1E293B 0%, #0F172A 100%);
    color: #FFFFFF;
    border-radius: 16px;
    padding: 36px 40px;
    margin-top: 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.25);
  }
  .wdv-pricing-callout h3 {
    color: #FFFFFF;
    font-size: 22px;
    margin-bottom: 8px;
  }
  .wdv-pricing-callout p {
    color: #94A3B8;
    margin: 0;
    font-size: 15px;
    max-width: 640px;
  }
  .wdv-pricing-btn {
    background: var(--wdv-primary);
    color: #FFFFFF !important;
    font-weight: 600;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.2s;
  }
  .wdv-pricing-btn:hover {
    background: var(--wdv-primary-hover);
    transform: translateY(-1px);
  }

  /* Tech Stack Section */
  .wdv-tech-desc-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-bottom: 50px;
  }
  .wdv-tech-desc-card {
    background: #FFFFFF;
    border: 1px solid var(--wdv-line);
    border-radius: 14px;
    padding: 28px;
    box-shadow: var(--wdv-shadow);
  }
  .wdv-tech-desc-card h4 {
    font-size: 18px;
    margin-bottom: 12px;
    color: var(--wdv-ink);
  }
  .wdv-tech-desc-card p {
    font-size: 14.5px;
    color: #475569;
    margin: 0;
    line-height: 1.65;
  }

  /* Logos Display Grid */
  .wdv-logos-wrapper {
    background: #FFFFFF;
    border: 1px solid var(--wdv-line);
    border-radius: 18px;
    padding: 40px;
    box-shadow: var(--wdv-shadow);
  }
  .wdv-logos-title {
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--wdv-muted);
    margin-bottom: 28px;
    text-align: center;
  }
  .wdv-logos-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    gap: 16px;
  }
  .wdv-logo-badge {
    background: #FFFFFF;
    border: 1px solid var(--wdv-line);
    border-radius: 14px;
    padding: 18px 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 12px;
    box-shadow: 0 2px 8px rgba(11, 19, 36, 0.03);
    transition: all 0.25s ease;
  }
  .wdv-logo-badge:hover {
    border-color: var(--wdv-primary);
    transform: translateY(-4px);
    box-shadow: 0 10px 24px rgba(59, 91, 245, 0.12);
  }
  .wdv-logo-img-wrap {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .wdv-logo-img-wrap img {
    max-width: 40px;
    max-height: 40px;
    width: auto;
    height: auto;
    object-fit: contain;
    transition: transform 0.25s ease;
  }
  .wdv-logo-badge:hover .wdv-logo-img-wrap img {
    transform: scale(1.1);
  }
  .wdv-logo-badge span {
    font-size: 13.5px;
    font-weight: 600;
    color: #1E293B;
    line-height: 1.3;
  }

  /* Two Box Row Hospital Showcase */
  .wdv-hospitals-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 32px;
  }
  .wdv-hospital-box {
    background: #FFFFFF;
    border: 1px solid var(--wdv-line);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: var(--wdv-shadow);
    display: flex;
    flex-direction: column;
    transition: all 0.25s ease;
  }
  .wdv-hospital-box:hover {
    border-color: #CBD5E1;
    transform: translateY(-4px);
    box-shadow: var(--wdv-shadow-lg);
  }
  .wdv-hosp-img-wrap {
    position: relative;
    background: #F8FAFC;
    overflow: hidden;
    border-bottom: 1px solid var(--wdv-line);
  }
  .wdv-hosp-img-wrap img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: contain;
    transition: transform 0.4s ease;
  }
  .wdv-hospital-box:hover .wdv-hosp-img-wrap img {
    transform: scale(1.02);
  }
  .wdv-hosp-badge {
    position: absolute;
    top: 16px;
    left: 16px;
    background: rgba(11, 19, 36, 0.85);
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 6px;
    backdrop-filter: blur(8px);
    letter-spacing: 0.02em;
  }
  .wdv-hosp-content {
    padding: 32px;
    display: flex;
    flex-direction: column;
    flex: 1;
    justify-content: space-between;
  }
  .wdv-hosp-content h3 {
    font-size: 22px;
    margin-bottom: 12px;
  }
  .wdv-hosp-content p {
    font-size: 15px;
    color: #475569;
    line-height: 1.7;
    margin-bottom: 24px;
  }
  .wdv-hosp-stats {
    display: flex;
    gap: 16px;
    margin-bottom: 24px;
    padding: 14px 18px;
    background: var(--wdv-bg-soft);
    border-radius: 10px;
    border: 1px solid var(--wdv-line);
  }
  .wdv-stat-item strong {
    display: block;
    font-size: 18px;
    color: var(--wdv-primary);
    font-weight: 700;
  }
  .wdv-stat-item span {
    font-size: 12px;
    color: var(--wdv-muted);
  }
  .wdv-hosp-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    font-size: 15px;
    color: var(--wdv-primary);
    text-decoration: none;
    margin-top: auto;
  }
  .wdv-hosp-link:hover {
    color: var(--wdv-primary-hover);
    text-decoration: underline;
  }

  /* Pricing Section */
  .wdv-pricing-cards {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 28px;
  }
  .wdv-price-card {
    background: #FFFFFF;
    border: 1px solid var(--wdv-line);
    border-radius: 16px;
    padding: 36px;
    box-shadow: var(--wdv-shadow);
    position: relative;
    transition: all 0.2s ease;
  }
  .wdv-price-card:hover {
    border-color: #CBD5E1;
    transform: translateY(-2px);
    box-shadow: var(--wdv-shadow-lg);
  }
  .wdv-price-card.featured {
    border-color: var(--wdv-primary);
    background: linear-gradient(180deg, #FFFFFF 0%, #F8FAFC 100%);
  }
  .wdv-price-type {
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--wdv-muted);
    letter-spacing: 0.05em;
    margin-bottom: 8px;
  }
  .wdv-price-amt {
    font-size: 36px;
    font-weight: 800;
    color: var(--wdv-ink);
    margin-bottom: 12px;
  }
  .wdv-price-amt span {
    font-size: 18px;
    font-weight: 500;
    color: var(--wdv-muted);
  }
  .wdv-price-card p {
    font-size: 15px;
    color: #475569;
    margin-bottom: 24px;
  }
  .wdv-price-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--wdv-primary);
    font-weight: 600;
    font-size: 14.5px;
    text-decoration: none;
  }
  .wdv-price-link:hover {
    text-decoration: underline;
  }

  /* FAQ Accordion */
  .wdv-faq-list {
    max-width: 920px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }
  .wdv-faq-item {
    background: #FFFFFF;
    border: 1px solid var(--wdv-line);
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.2s ease;
  }
  .wdv-faq-item.is-open {
    border-color: var(--wdv-primary);
    box-shadow: 0 4px 16px rgba(59, 91, 245, 0.08);
  }
  .wdv-faq-trigger {
    width: 100%;
    padding: 20px 24px;
    background: none;
    border: none;
    text-align: left;
    font-size: 16.5px;
    font-weight: 600;
    color: var(--wdv-ink);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    font-family: inherit;
  }
  .wdv-faq-trigger:hover {
    color: var(--wdv-primary);
  }
  .wdv-faq-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--wdv-bg-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: var(--wdv-muted);
    flex-shrink: 0;
    transition: transform 0.2s ease, background 0.2s ease;
  }
  .wdv-faq-item.is-open .wdv-faq-icon {
    transform: rotate(45deg);
    background: var(--wdv-primary-soft);
    color: var(--wdv-primary);
  }
  .wdv-faq-content {
    display: none;
    padding: 0 24px 22px 24px;
    font-size: 15px;
    color: #475569;
    line-height: 1.7;
    border-top: 1px solid transparent;
  }
  .wdv-faq-item.is-open .wdv-faq-content {
    display: block;
    border-top-color: #F1F5F9;
  }

  /* Final Bottom CTA: equal spacing above and below */
  .wdv-bottom-cta-sec {
    padding-top: 80px;
    padding-bottom: 80px;
  }
  .wdv-bottom-cta {
    background: linear-gradient(180deg, #0B1324 0%, #0F172A 100%);
    color: #FFFFFF;
    border-radius: 24px;
    padding: 60px 48px;
    text-align: center;
    margin: 0 auto;
    max-width: 1040px;
    box-shadow: 0 20px 48px rgba(11, 19, 36, 0.35);
  }
  .wdv-bottom-cta h2 {
    color: #FFFFFF;
    font-size: clamp(28px, 3.6vw, 40px);
    margin-bottom: 18px;
  }
  .wdv-bottom-cta p.cta-lead {
    font-size: 18px;
    color: #94A3B8;
    max-width: 680px;
    margin: 0 auto 36px;
    line-height: 1.7;
  }
  .wdv-bottom-actions {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
  }
  .wdv-bottom-cta .wdv-btn-primary {
    font-size: 16px;
    padding: 16px 32px;
  }
  .wdv-bottom-cta .wdv-btn-secondary {
    font-size: 16px;
    padding: 16px 28px;
    background: transparent;
    border-color: rgba(255, 255, 255, 0.2);
    color: #FFFFFF !important;
  }
  .wdv-bottom-cta .wdv-btn-secondary:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: #FFFFFF;
  }
  .wdv-cta-phone {
    font-size: 15px;
    color: #94A3B8;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    flex-wrap: wrap;
    text-align: center;
  }
  .wdv-cta-phone a {
    color: #FFFFFF;
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
    white-space: nowrap;
  }
  .wdv-cta-phone a:hover {
    color: var(--wdv-primary-soft);
  }
  .wdv-cta-phone__action {
    white-space: nowrap;
  }

  /* ===================================================
     RESPONSIVE BREAKPOINTS (TABLET & MOBILE)
     =================================================== */

  /* Tablet (max-width: 1024px) */
  @media (max-width: 1024px) {
    .wdv-hero-highlights {
      grid-template-columns: 1fr;
      gap: 16px;
    }
    .wdv-tech-desc-grid {
      grid-template-columns: 1fr;
      gap: 20px;
    }
    .wdv-split-grid {
      grid-template-columns: 1fr;
      gap: 36px;
    }
    .wdv-split-media {
      position: static;
      max-width: 560px;
      margin: 0 auto;
    }
    .wdv-routes-grid,
    .wdv-hospitals-grid,
    .wdv-pricing-cards {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
  }

  /* Mobile Landscape / Tablet Small (max-width: 768px) */
  @media (max-width: 768px) {
    .wdv-wrap {
      padding: 0 18px;
    }
    .wdv-hero {
      padding: 42px 0 46px;
    }
    .wdv-hero-badge {
      font-size: 12px;
      padding: 5px 12px;
      margin-bottom: 16px;
      line-height: 1.4;
      white-space: normal;
      text-align: left;
    }
    .wdv-hero h1 {
      font-size: 27px;
      line-height: 1.22;
      margin-bottom: 16px;
      letter-spacing: -0.015em;
    }
    .wdv-hero-lead {
      font-size: 16px;
      line-height: 1.62;
      margin-bottom: 26px;
    }
    .wdv-hero-actions {
      flex-direction: column;
      align-items: stretch;
      gap: 12px;
      margin-bottom: 28px;
    }
    .wdv-hero-actions .wdv-btn-primary,
    .wdv-hero-actions .wdv-btn-secondary {
      width: 100%;
      justify-content: center;
      text-align: center;
      padding: 14px 20px;
      font-size: 15px;
      box-sizing: border-box;
    }
    .wdv-talk-direct {
      font-size: 13.5px;
      flex-direction: column;
      text-align: center;
      gap: 3px;
      justify-content: center;
      padding-top: 4px;
    }
    .wdv-talk-lead {
      display: block;
    }
    .wdv-talk-action {
      display: block;
      white-space: nowrap;
    }

    .wdv-hero-highlights {
      grid-template-columns: 1fr;
      gap: 12px;
      margin-top: 28px;
      padding-top: 24px;
    }
    .wdv-pill-card {
      padding: 14px 16px;
      gap: 14px;
      border-radius: 12px;
    }
    .wdv-pill-icon {
      width: 40px;
      height: 40px;
      border-radius: 9px;
    }
    .wdv-pill-text strong {
      font-size: 14px;
      line-height: 1.35;
    }
    .wdv-pill-text span {
      font-size: 12px;
      line-height: 1.35;
    }

    .wdv-section {
      padding: 52px 0;
    }
    .wdv-section-head {
      margin-bottom: 32px;
    }
    .wdv-section-head h2 {
      font-size: 25px;
      line-height: 1.25;
      margin-bottom: 12px;
    }
    .wdv-section-lead {
      font-size: 15.5px;
      line-height: 1.6;
    }

    /* Audience Box */
    .wdv-audience-box {
      padding: 22px 18px;
      border-radius: 14px;
    }

    /* Grids to 1 col */
    .wdv-included-grid,
    .wdv-routes-grid,
    .wdv-hospitals-grid,
    .wdv-pricing-cards {
      grid-template-columns: 1fr;
      gap: 16px;
    }
    .wdv-included-card,
    .wdv-routes-card,
    .wdv-pricing-card {
      padding: 24px 20px;
      border-radius: 14px;
    }
    .wdv-included-icon {
      width: 44px;
      height: 44px;
      margin-bottom: 16px;
      border-radius: 10px;
    }

    /* Logos */
    .wdv-logos-wrapper {
      padding: 24px 16px;
      border-radius: 16px;
    }
    .wdv-logos-grid {
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
    }
    .wdv-logo-badge {
      padding: 14px 8px;
      gap: 8px;
    }
    .wdv-logo-badge span {
      font-size: 12px;
    }

    /* Hospital boxes */
    .wdv-hospital-box {
      border-radius: 16px;
    }
    .wdv-hosp-content {
      padding: 24px 20px;
    }
    .wdv-hosp-content h3 {
      font-size: 20px;
    }
    .wdv-hosp-badge {
      top: 12px;
      left: 12px;
      font-size: 11px;
      padding: 4px 10px;
    }

    /* Pricing callout */
    .wdv-pricing-callout {
      flex-direction: column;
      align-items: stretch;
      padding: 22px 18px;
      border-radius: 14px;
      text-align: center;
      gap: 16px;
    }

    /* FAQ */
    .wdv-faq-trigger {
      padding: 16px 18px;
      font-size: 15px;
      line-height: 1.45;
      gap: 12px;
    }
    .wdv-faq-icon {
      width: 26px;
      height: 26px;
    }
    .wdv-faq-content {
      padding: 0 18px 18px;
      font-size: 14px;
      line-height: 1.6;
    }

    /* Bottom CTA: equal spacing above and below */
    .wdv-bottom-cta-sec {
      padding-top: 48px;
      padding-bottom: 48px;
    }
    .wdv-bottom-cta {
      padding: 38px 20px;
      margin: 0 auto;
      border-radius: 18px;
    }
    .wdv-bottom-cta h2 {
      font-size: 24px;
      line-height: 1.25;
      margin-bottom: 12px;
    }
    .wdv-bottom-cta p.cta-lead {
      font-size: 15px;
      line-height: 1.6;
      margin-bottom: 24px;
    }
    .wdv-bottom-actions {
      flex-direction: column;
      align-items: stretch;
      gap: 12px;
      margin-bottom: 20px;
    }
    .wdv-bottom-cta .wdv-btn-primary,
    .wdv-bottom-cta .wdv-btn-secondary {
      width: 100%;
      justify-content: center;
      text-align: center;
      padding: 14px 20px;
      font-size: 15px;
      box-sizing: border-box;
    }
    .wdv-cta-phone {
      font-size: 13.5px;
      line-height: 1.5;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 3px;
      text-align: center;
    }
    .wdv-cta-phone__lead {
      display: block;
    }
    .wdv-cta-phone__action {
      display: block;
      white-space: nowrap;
    }
  }

  /* Extra Small Mobile (max-width: 480px) */
  @media (max-width: 480px) {
    .wdv-wrap {
      padding: 0 14px;
    }
    .wdv-hero h1 {
      font-size: 24px;
    }
    .wdv-hero-lead {
      font-size: 15px;
    }
    .wdv-section-head h2 {
      font-size: 22px;
    }
    .wdv-logos-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 8px;
    }
    .wdv-hosp-content {
      padding: 20px 16px;
    }
    .wdv-hosp-stats {
      flex-direction: column;
      gap: 8px;
    }
    .wdv-bottom-cta-sec {
      padding-top: 40px;
      padding-bottom: 40px;
    }
    .wdv-bottom-cta {
      padding: 32px 16px;
      margin: 0 auto;
      border-radius: 16px;
    }
    .wdv-bottom-cta h2 {
      font-size: 22px;
    }
    .wdv-faq-trigger {
      padding: 14px 14px;
      font-size: 14.5px;
    }
    .wdv-faq-content {
      padding: 0 14px 16px;
      font-size: 13.5px;
    }
  }

  /* =========================================================
     DESIGN REFRESH (motion, depth and colour; content unchanged)
     ========================================================= */
  :root { --wdv-grad: linear-gradient(135deg, #3B5BF5 0%, #6D4AFF 55%, #0EA5E9 100%); }
  .wdv-section-head h2 { letter-spacing: -0.035em; }

  /* reveal on scroll (class added by script) */
  .wdv-rv { opacity: 0; transform: translateY(24px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1); transition-delay: var(--rv-d, 0ms); }
  .wdv-rv.is-in { opacity: 1; transform: none; }

  /* ---------- Hero ---------- */
  .wdv-hero { position: relative; isolation: isolate; overflow: hidden; background: linear-gradient(180deg, #F4F6FF 0%, #FFFFFF 70%); }
  .wdv-hero::before, .wdv-hero::after { content: ""; position: absolute; z-index: -1; border-radius: 50%; filter: blur(80px); pointer-events: none; }
  .wdv-hero::before { width: 560px; height: 560px; left: -200px; top: -220px; background: rgba(99, 102, 241, .24); animation: wdv-drift 18s ease-in-out infinite alternate; }
  .wdv-hero::after { width: 520px; height: 520px; right: -180px; top: 30%; background: rgba(14, 165, 233, .18); animation: wdv-drift 22s ease-in-out infinite alternate-reverse; }
  @keyframes wdv-drift { to { transform: translate(70px, 50px) scale(1.12); } }
  .wdv-hero h1 { letter-spacing: -0.04em; }
  .wdv-grad-text {
    background: linear-gradient(90deg, #3B5BF5, #7C3AED, #0EA5E9, #3B5BF5);
    background-size: 300% 100%;
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
    animation: wdv-shine 8s linear infinite;
  }
  @keyframes wdv-shine { to { background-position: -300% 0; } }
  .wdv-btn-primary { position: relative; overflow: hidden; background: var(--wdv-grad); }
  .wdv-btn-primary::after {
    content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: skewX(-20deg); transition: left .7s ease;
  }
  .wdv-btn-primary:hover { background: var(--wdv-grad); }
  .wdv-btn-primary:hover::after { left: 120%; }
  .wdv-talk-direct a { position: relative; }
  .wdv-talk-direct a::before { content: ""; display: inline-block; width: 8px; height: 8px; margin-right: 6px; border-radius: 50%; background: #22C55E; box-shadow: 0 0 0 0 rgba(34,197,94,.6); animation: wdv-live 2s ease-out infinite; vertical-align: 1px; }
  @keyframes wdv-live { to { box-shadow: 0 0 0 8px rgba(34,197,94,0); } }

  .wdv-hero-slider-wrap { position: relative; }
  .wdv-hero-slider-wrap::before { /* soft colour block behind the project deck */
    content: ""; position: absolute; z-index: -1; left: 50%; top: 52%; width: min(780px, 90%); height: 70%;
    transform: translate(-50%, -50%) rotate(-3deg); border-radius: 36px;
    background: var(--wdv-grad); opacity: .14; filter: blur(2px);
  }
  .wdv-pill-card { transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
  .wdv-pill-card:hover { transform: translateY(-4px); border-color: transparent; box-shadow: 0 24px 46px -26px rgba(59, 91, 245, .5); }
  .wdv-pill-icon { transition: transform .3s ease; }
  .wdv-pill-card:hover .wdv-pill-icon { transform: rotate(-8deg) scale(1.06); }

  /* ---------- Who it's for ---------- */
  .wdv-audience-box { position: relative; overflow: hidden; isolation: isolate; border-radius: 26px; }
  .wdv-audience-box::before {
    content: ""; position: absolute; z-index: -1; width: 420px; height: 420px; right: -160px; top: -200px; border-radius: 50%;
    background: radial-gradient(circle, rgba(59, 91, 245, .12), transparent 65%);
  }
  .wdv-route-card { position: relative; overflow: hidden; border-radius: 20px; transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease, background .3s ease; }
  .wdv-route-card::before { content: ""; position: absolute; left: 0; top: 0; height: 3px; width: 0; background: var(--wdv-grad); transition: width .45s ease; }
  .wdv-route-card:hover { transform: translateY(-4px); background: #FFFFFF; box-shadow: 0 26px 50px -30px rgba(59, 91, 245, .5); }
  .wdv-route-card:hover::before { width: 100%; }
  .wdv-route-card h4 svg { transition: transform .3s ease, color .3s ease; }
  .wdv-route-card:hover h4 svg { transform: translate(3px, -3px); color: var(--wdv-primary); }

  /* ---------- What's included ---------- */
  /* dark navy section, same as the toggle sections on the other service pages */
  .wdv-section.alt.wdv-included-sec { background: #0B1324; color: #FFFFFF; position: relative; overflow-x: clip; isolation: isolate; border-color: transparent; }
  .wdv-included-sec::before {
    content: ""; position: absolute; z-index: -1; inset: 0; pointer-events: none;
    background:
      radial-gradient(circle at 10% 10%, rgba(79,70,229,.42), transparent 38%),
      radial-gradient(circle at 90% 90%, rgba(14,165,233,.24), transparent 40%),
      radial-gradient(rgba(255,255,255,.06) 1px, transparent 1.2px) 0 0 / 26px 26px;
  }
  .wdv-included-sec .wdv-section-head h2 { color: #FFFFFF; }
  .wdv-included-sec .wdv-section-lead { color: rgba(255,255,255,.72); }
  .wdv-included-sec .wdv-split-img-card { border-color: rgba(255,255,255,.12); box-shadow: 0 40px 80px -30px rgba(0,0,0,.7); }
  .wdv-included-sec .wdv-line-accordion { border-bottom-color: rgba(255,255,255,.12); }
  .wdv-included-sec .wdv-line-item { border-top-color: rgba(255,255,255,.12); }
  .wdv-included-sec .wdv-line-title { color: #FFFFFF; }
  .wdv-included-sec .wdv-line-icon { color: rgba(255,255,255,.8); }
  .wdv-included-sec .wdv-line-btn:hover .wdv-line-title,
  .wdv-included-sec .wdv-line-item.is-open .wdv-line-title,
  .wdv-included-sec .wdv-line-btn:hover .wdv-line-icon,
  .wdv-included-sec .wdv-line-item.is-open .wdv-line-icon { color: #A5B4FC; }
  .wdv-included-sec .wdv-line-num { background: rgba(129, 140, 248, .16); color: #A5B4FC; }
  .wdv-included-sec .wdv-line-list li { color: rgba(255,255,255,.75); }
  .wdv-included-sec .wdv-line-list li::before { color: #34D399; }
  .wdv-included-sec .wdv-line-footer { background: rgba(255,255,255,.06); border-color: rgba(255,255,255,.14); color: #E2E8F0; box-shadow: none; }
  .wdv-page .wdv-included-sec a.wdv-inline-link { color: #93C5FD; text-decoration-color: rgba(147,197,253,.5); }
  .wdv-page .wdv-included-sec a.wdv-inline-link:hover { color: #BFDBFE; }
  .wdv-line-item { position: relative; transition: background .3s ease; }
  .wdv-line-item::before { content: ""; position: absolute; left: -18px; top: 18px; bottom: 18px; width: 3px; border-radius: 3px; background: var(--wdv-grad); transform: scaleY(0); transition: transform .35s ease; }
  .wdv-line-item.is-open::before { transform: scaleY(1); }
  .wdv-line-item.is-open .wdv-line-num { background: var(--wdv-grad); color: #fff; }
  .wdv-line-num { transition: background .3s ease, color .3s ease; }

  /* ---------- Technology ---------- */
  .wdv-tech-desc-grid { counter-reset: wdv-tech; }
  .wdv-tech-desc-card { position: relative; overflow: hidden; isolation: isolate; border-radius: 22px; transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
  .wdv-tech-desc-card::before { content: ""; position: absolute; left: 0; top: 0; right: 0; height: 4px; background: var(--wdv-grad); transform: scaleX(.18); transform-origin: left; transition: transform .45s ease; }
  .wdv-tech-desc-card::after {
    counter-increment: wdv-tech; content: counter(wdv-tech, decimal-leading-zero);
    position: absolute; right: 20px; top: 16px; font-size: 44px; font-weight: 800; line-height: 1; letter-spacing: -0.05em;
    color: transparent; -webkit-text-stroke: 1.2px #E2E8F0;
  }
  .wdv-tech-desc-card:hover { transform: translateY(-5px); border-color: transparent; box-shadow: 0 28px 54px -30px rgba(59, 91, 245, .5); }
  .wdv-tech-desc-card:hover::before { transform: scaleX(1); }
  .wdv-tech-note {
    display: flex; align-items: center; gap: 12px;
    padding: 16px 20px; border-radius: 16px;
    background: linear-gradient(135deg, #EEF2FF, #F0F9FF); border: 1px solid rgba(59, 91, 245, .16);
  }
  .wdv-tech-note::before {
    content: ""; flex-shrink: 0; width: 34px; height: 34px; border-radius: 10px;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E") center/16px no-repeat, var(--wdv-grad);
  }

  /* tools: endless scrolling ribbon (script adds .is-marquee) */
  .wdv-logos-wrapper { overflow: hidden; }
  .wdv-logos-grid.is-marquee {
    display: block; position: relative; overflow: hidden; padding: 6px 0;
    -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
            mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
  }
  .wdv-marquee-row { display: flex; gap: 14px; width: max-content; animation: wdv-marquee var(--wdv-mq, 60s) linear infinite; }
  .wdv-marquee-row + .wdv-marquee-row { margin-top: 14px; animation-direction: reverse; }
  .wdv-logos-grid.is-marquee:hover .wdv-marquee-row { animation-play-state: paused; }
  .wdv-logos-grid.is-marquee .wdv-logo-badge { flex: 0 0 auto; width: 138px; }
  @keyframes wdv-marquee { to { transform: translateX(-50%); } }

  /* ---------- Hospital websites: wide alternating showcase ---------- */
  .wdv-hospitals-sec { overflow-x: clip; }
  .wdv-hospitals-grid { grid-template-columns: minmax(0, 1fr) !important; gap: 28px; }
  .wdv-hospital-box {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
    border-radius: 28px; border: 1px solid var(--wdv-line); overflow: hidden;
    background: #FFFFFF; box-shadow: 0 24px 60px -40px rgba(11, 19, 36, .35);
    transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
  }
  .wdv-hospital-box:hover { transform: translateY(-4px); border-color: transparent; box-shadow: 0 40px 70px -36px rgba(59, 91, 245, .4); }
  .wdv-hospital-box:nth-child(even) .wdv-hosp-img-wrap { order: 2; }

  .wdv-hosp-img-wrap {
    position: relative; isolation: isolate;
    display: flex; align-items: center; justify-content: center;
    padding: 28px; border: 0;
    background: linear-gradient(140deg, #EEF2FF 0%, #E0F2FE 100%);
    overflow: hidden;
  }
  .wdv-hospital-box:nth-child(even) .wdv-hosp-img-wrap { background: linear-gradient(140deg, #ECFDF5 0%, #E0F2FE 100%); }
  .wdv-hosp-img-wrap::before { /* dotted texture + glow */
    content: ""; position: absolute; z-index: -1; inset: 0;
    background:
      radial-gradient(circle at 80% 15%, rgba(255,255,255,.9), transparent 40%),
      radial-gradient(rgba(59, 91, 245, .14) 1px, transparent 1.2px) 0 0 / 20px 20px;
  }
  .wdv-hosp-img-wrap::after { display: none; }
  .wdv-hosp-img-wrap img {
    width: 100%; height: 100%; max-height: 340px; aspect-ratio: 16 / 9; object-fit: cover;
    border-radius: 16px;
    filter: drop-shadow(0 20px 35px rgba(11, 19, 36, .18));
    transition: transform .6s cubic-bezier(.2,.8,.2,1);
  }
  .wdv-hospital-box:hover .wdv-hosp-img-wrap img { transform: translateY(-6px) scale(1.02); }
  .wdv-hosp-badge {
    top: 22px; left: 22px; z-index: 1;
    display: inline-flex; align-items: center; gap: 7px;
    padding: 7px 14px; border-radius: 999px;
    background: #FFFFFF; color: var(--wdv-ink);
    font-size: 12.5px; font-weight: 600; letter-spacing: 0;
    box-shadow: 0 8px 20px -10px rgba(11, 19, 36, .3);
    -webkit-backdrop-filter: none; backdrop-filter: none;
  }
  .wdv-hosp-badge::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: #22C55E; }

  .wdv-hosp-content { padding: 48px 48px 44px; gap: 8px; }
  .wdv-hosp-content h3 { font-size: clamp(22px, 2.1vw, 28px); font-weight: 800; letter-spacing: -0.025em; line-height: 1.2; margin: 0 0 14px; color: var(--wdv-ink); }
  .wdv-hosp-content p { font-size: 15.5px; line-height: 1.75; margin: 0 0 28px; }
  .wdv-hosp-stats {
    display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0;
    padding: 0; margin: 0 0 30px; background: none; border: 0; border-radius: 0;
    border-top: 1px solid var(--wdv-line); border-bottom: 1px solid var(--wdv-line);
  }
  .wdv-stat-item { padding: 18px 16px; min-width: 0; }
  .wdv-stat-item:first-child { padding-left: 0; }
  .wdv-stat-item + .wdv-stat-item { border-left: 1px solid var(--wdv-line); }
  .wdv-stat-item strong {
    display: block; font-size: clamp(22px, 2.2vw, 30px); font-weight: 800; letter-spacing: -0.03em; line-height: 1.1; margin-bottom: 4px;
    background: var(--wdv-grad);
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
  }
  .wdv-hospital-box:nth-child(even) .wdv-stat-item strong { background: linear-gradient(135deg, #059669, #0EA5E9); -webkit-background-clip: text; background-clip: text; }
  .wdv-stat-item span { font-size: 12.5px; color: var(--wdv-muted); font-weight: 500; }
  .wdv-hosp-link {
    width: fit-content; padding: 13px 22px; border-radius: 999px;
    background: var(--wdv-ink); color: #FFFFFF; text-decoration: none !important;
    transition: background .25s ease, transform .25s ease;
  }
  .wdv-hosp-link:hover { color: #FFFFFF; }
  .wdv-hospital-box:hover .wdv-hosp-link { background: var(--wdv-primary); }
  .wdv-hosp-link svg { transition: transform .25s ease; }
  .wdv-hospital-box:hover .wdv-hosp-link svg { transform: translateX(4px); }

  /* ---------- Pricing ---------- */
  .wdv-price-card { position: relative; overflow: hidden; isolation: isolate; border-radius: 26px; transition: transform .3s ease, box-shadow .3s ease; }
  .wdv-price-card:hover { transform: translateY(-5px); box-shadow: 0 30px 56px -30px rgba(59, 91, 245, .45); }
  .wdv-price-card.featured { background: #0B1324; border-color: #0B1324; color: #fff; }
  .wdv-price-card.featured::before {
    content: ""; position: absolute; z-index: -1; inset: 0;
    background: radial-gradient(circle at 90% 0%, rgba(109, 74, 255, .5), transparent 50%), radial-gradient(circle at 0% 100%, rgba(14, 165, 233, .3), transparent 45%);
  }
  .wdv-price-card.featured .wdv-price-type { color: #A5B4FC; }
  .wdv-price-card.featured .wdv-price-amt { color: #fff; }
  .wdv-price-card.featured .wdv-price-amt span { color: rgba(255,255,255,.6); }
  .wdv-price-card.featured p { color: rgba(255,255,255,.75); }
  .wdv-price-card.featured .wdv-price-link { color: #fff; }

  /* ---------- FAQ ---------- */
  .wdv-faq-item { transition: border-color .25s ease, box-shadow .25s ease; }
  .wdv-faq-item.is-open { box-shadow: 0 20px 44px -26px rgba(59, 91, 245, .4); }
  .wdv-faq-item.is-open .wdv-faq-icon { background: var(--wdv-grad); color: #fff; border-color: transparent; }

  /* ---------- Bottom CTA ---------- */
  .wdv-bottom-cta { position: relative; overflow: hidden; isolation: isolate; }
  .wdv-bottom-cta::before, .wdv-bottom-cta::after { content: ""; position: absolute; z-index: -1; border-radius: 50%; pointer-events: none; }
  .wdv-bottom-cta::before { width: 520px; height: 520px; left: -160px; top: -260px; background: radial-gradient(circle, rgba(109, 74, 255, .45), transparent 65%); animation: wdv-drift 14s ease-in-out infinite alternate; }
  .wdv-bottom-cta::after { width: 520px; height: 520px; right: -160px; bottom: -280px; background: radial-gradient(circle, rgba(14, 165, 233, .35), transparent 65%); animation: wdv-drift 18s ease-in-out infinite alternate-reverse; }
  .wdv-bottom-cta .wdv-btn-primary { animation: wdv-pulse 2.8s ease-in-out infinite; }
  @keyframes wdv-pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(129, 140, 248, .5); } 50% { box-shadow: 0 0 0 12px rgba(129, 140, 248, 0); } }

  /* ---------- responsive ---------- */
  @media (max-width: 1024px) {
    .wdv-hospital-box { grid-template-columns: minmax(0, 1fr); }
    .wdv-hospital-box:nth-child(even) .wdv-hosp-img-wrap { order: 0; }
    .wdv-hosp-content { padding: 32px 30px 34px; }
  }
  @media (max-width: 768px) {
    .wdv-pill-card:hover, .wdv-route-card:hover, .wdv-tech-desc-card:hover, .wdv-hospital-box:hover, .wdv-price-card:hover { transform: none; }
    .wdv-logos-grid.is-marquee .wdv-logo-badge { width: 112px; }
    .wdv-marquee-row { gap: 10px; }
    .wdv-marquee-row + .wdv-marquee-row { margin-top: 10px; }
    .wdv-line-item::before { left: -10px; }
    .wdv-tech-desc-card::after { font-size: 34px; }
    .wdv-tech-note { align-items: flex-start; padding: 14px 16px; }
    .wdv-hero::after { top: 55%; }
    /* hospital showcase: image on top, stats side by side */
    .wdv-hosp-img-wrap { padding: 20px 16px; }
    .wdv-hosp-img-wrap img { max-height: 240px; aspect-ratio: 16 / 9; object-fit: cover; }
    .wdv-hosp-badge { top: 14px; left: 14px; font-size: 11.5px; padding: 6px 12px; }
    .wdv-hosp-content { padding: 24px 20px 26px; }
    .wdv-hosp-content p { font-size: 14.5px; margin-bottom: 20px; }
    .wdv-hosp-stats { display: grid !important; grid-template-columns: repeat(3, minmax(0, 1fr)); margin-bottom: 22px; }
    .wdv-stat-item { padding: 14px 8px; }
    .wdv-stat-item strong { font-size: 20px; }
    .wdv-stat-item span { font-size: 11.5px; line-height: 1.3; display: block; }
    .wdv-hosp-link { width: 100%; justify-content: center; }
    /* technology cards swipe sideways */
    .wdv-tech-desc-grid {
      display: flex !important; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory;
      margin-left: -20px; margin-right: -20px; padding: 4px 20px 14px; scrollbar-width: none;
    }
    .wdv-tech-desc-grid::-webkit-scrollbar { display: none; }
    .wdv-tech-desc-card { flex: 0 0 82%; scroll-snap-align: center; }
    .wdv-price-amt { font-size: clamp(30px, 8.6vw, 38px) !important; }
    .wdv-price-amt span { white-space: nowrap; }
  }
  @media (prefers-reduced-motion: reduce) {
    .wdv-page *, .wdv-page *::before, .wdv-page *::after { animation: none !important; transition: none !important; }
    .wdv-rv { opacity: 1; transform: none; }
  }
</style>

<div class="wdv-page">

  <!-- ============ HERO SECTION ============ -->
  <section class="wdv-hero">
    <div class="wdv-wrap">
      
      <div class="wdv-crumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span class="sep">/</span>
        <a href="<?php echo esc_url(home_url('/services/')); ?>">Services</a>
        <span class="sep">/</span>
        <span>Website Development</span>
      </div>

      <h1><span class="wdv-grad-text">Website development</span> in Kozhikode for hospitals, clinics and growing businesses</h1>

      <p class="wdv-hero-lead">
        Digibeat provides website development in Kozhikode for hospitals, clinics, schools and businesses across Kerala and the Gulf. We build websites that load fast on a phone, show up on Google and can be updated by your own staff without calling us every time.
      </p>

      <div class="wdv-hero-actions">
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="wdv-btn-primary">
          <span>Get a quote for a new website</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="wdv-btn-secondary">
          <span>Free website check</span>
        </a>
        <div class="wdv-talk-direct">
          <span class="wdv-talk-lead">Prefer to talk now?</span>
          <span class="wdv-talk-action">Call or WhatsApp <a href="https://wa.me/919526157470" target="_blank" rel="noopener">+91&nbsp;95261&nbsp;57470</a></span>
        </div>
      </div>

      <!-- ============ HERO PROJECT DECK (WEBSITE DEVELOPMENT WORKS) ============ -->
      <div class="wdv-hero-slider-wrap">
        <div class="wdv-deck" id="wdvDeck" role="region" aria-roledescription="carousel" aria-label="Website development works">

          <div class="wdv-slider-viewport" id="wdvSliderViewport">
            <div class="wdv-slider-track" id="wdvSliderTrack">
              <div class="wdv-slide" data-slide="0" data-url="babymemorialcollegeofnursing.org" data-title="Baby Memorial College of Nursing" data-desc="Academic portal with course directories, campus life &amp; prospectus download flows">
                <div class="wdv-slide__shot">
                  <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/bmh-college.webp'); ?>" alt="Baby Memorial College of Nursing Website Development" loading="eager" width="1200" height="675">
                </div>
              </div>
              <div class="wdv-slide" data-slide="1" data-url="snims.org" data-title="SNIMS Hospital &amp; Medical Institute" data-desc="Super-speciality hospital portal with fast doctor discovery, departments &amp; appointment enquiry flows">
                <div class="wdv-slide__shot">
                  <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/snims-homep.webp'); ?>" alt="SNIMS Hospital Website Development" loading="eager" width="1200" height="675">
                </div>
              </div>
              <div class="wdv-slide" data-slide="2" data-url="hululkitchen.sa" data-title="Hulul Commercial Kitchens" data-desc="B2B equipment catalogue, custom quote builder &amp; responsive UX across Saudi Arabia">
                <div class="wdv-slide__shot">
                  <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/hulul-tech.webp'); ?>" alt="Hulul Commercial Kitchens Website Development" loading="eager" width="1200" height="675">
                </div>
              </div>
              <div class="wdv-slide" data-slide="3" data-url="elitemissionhospital.com" data-title="Elite Mission Multi-Speciality Hospital" data-desc="High-conversion healthcare website with doctor schedules &amp; direct appointment booking">
                <div class="wdv-slide__shot">
                  <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/elite-mission-hosp.webp'); ?>" alt="Elite Mission Hospital Website Development" loading="lazy" width="1200" height="675">
                </div>
              </div>
              <div class="wdv-slide" data-slide="4" data-url="archibay.com" data-title="Archibay Luxury Architecture &amp; Interior Studio" data-desc="Minimalist editorial design showcasing luxury residential projects and architectural portfolios">
                <div class="wdv-slide__shot">
                  <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/archibay.webp'); ?>" alt="Archibay Architecture Website Development" loading="lazy" width="1200" height="675">
                </div>
              </div>
              <div class="wdv-slide" data-slide="5" data-url="coimbatoreayurvediccentre.com" data-title="Coimbatore Ayurvedic Centre, Oman" data-desc="International Ayurveda clinic portal with treatment packages, consultation booking &amp; doctor profiles">
                <div class="wdv-slide__shot">
                  <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/cac-website.webp'); ?>" alt="Coimbatore Ayurvedic Centre Website Development" loading="lazy" width="1200" height="675">
                </div>
              </div>
              <div class="wdv-slide" data-slide="6" data-url="edhiniayurveda.com" data-title="Edhini Ayurveda &amp; Wellness" data-desc="Holistic wellness portal featuring authentic treatments, wellness packages &amp; appointment booking">
                <div class="wdv-slide__shot">
                  <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/edhini.webp'); ?>" alt="Edhini Ayurveda Website Development" loading="lazy" width="1200" height="675">
                </div>
              </div>
              <div class="wdv-slide" data-slide="7" data-url="drjajinisusanvarghese.com" data-title="Dr. Jajini Susan Varghese — Oncoplastic Breast Surgeon, London" data-desc="World-renowned breast surgeon portfolio with clinical expertise, research publications &amp; consultation booking">
                <div class="wdv-slide__shot">
                  <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/jajini.webp'); ?>" alt="Dr. Jajini Susan Varghese Website Development" loading="lazy" width="1200" height="675">
                </div>
              </div>
            </div>
          </div>

          <div class="wdv-deck__controls">
            <button type="button" class="wdv-slider-arrow prev" id="wdvSliderPrev" aria-label="Previous project">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <div class="wdv-deck__dots" id="wdvDeckDots"></div>
            <button type="button" class="wdv-slider-arrow next" id="wdvSliderNext" aria-label="Next project">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
            </button>
          </div>

        </div>
      </div>

      <div class="wdv-hero-highlights">
        <div class="wdv-pill-card">
          <div class="wdv-pill-icon blue">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg>
          </div>
          <div class="wdv-pill-text">
            <strong>Built for phones first</strong>
            <span>Tested on real Android phones and iPhones</span>
          </div>
        </div>

        <div class="wdv-pill-card">
          <div class="wdv-pill-icon green">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="m8 11 2 2 4-4"/></svg>
          </div>
          <div class="wdv-pill-text">
            <strong>Set up for Google from day one</strong>
            <span>Page titles, sitemap and structured data</span>
          </div>
        </div>

        <div class="wdv-pill-card">
          <div class="wdv-pill-icon teal">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
          <div class="wdv-pill-text">
            <strong>Everything in your name</strong>
            <span>Domain, hosting and website files</span>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ============ WHO OUR SERVICE IS FOR ============ -->
  <section class="wdv-section wdv-audience-sec">
    <div class="wdv-wrap">
      <div class="wdv-section-head">
        <h2>Who our website development service is for</h2>
      </div>

      <div class="wdv-audience-box">
        <p class="wdv-audience-text">
          This service suits organisations that need a proper website: either a first site, or a replacement for one that’s slow, outdated or hard to update. If your project is closer to one of these, we have a separate service for it.
        </p>

        <div class="wdv-routes-grid">
          <div class="wdv-route-card">
            <h4>
              <span>Need logins, workflows or a portal?</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </h4>
            <p>Member logins, approval workflows, custom dashboards, or a connection to your back-office software.</p>
            <a href="<?php echo esc_url(home_url('/services/custom-web-apps/')); ?>">
              See custom web apps &rarr;
            </a>
          </div>

          <div class="wdv-route-card">
            <h4>
              <span>Selling products online?</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </h4>
            <p>An online store with stock, shipping rules, tax and a payment gateway.</p>
            <a href="<?php echo esc_url(home_url('/services/e-commerce/')); ?>">
              See e-commerce websites &rarr;
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ WHAT'S INCLUDED ============ -->
  <section class="wdv-section alt wdv-included-sec">
    <div class="wdv-wrap">
      <div class="wdv-section-head">
        <h2>What’s included in every website development project</h2>
        <p class="wdv-section-lead">
          Every website we build includes the following, from planning to handover. You own the domain, hosting account and website files from day one.
        </p>
      </div>

      <div class="wdv-split-grid">
        <div class="wdv-split-media">
          <div class="wdv-split-img-card">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/bmh-testimonial-banner.webp'); ?>" alt="What’s included in every website development project" width="600" height="500" loading="lazy">
          </div>
        </div>

        <div class="wdv-split-content">
          <div class="wdv-line-accordion">

            <!-- 1 -->
            <div class="wdv-line-item is-open">
              <button type="button" class="wdv-line-btn" aria-expanded="true">
                <span class="wdv-line-title"><span class="wdv-line-num">01</span> Planning and design</span>
                <span class="wdv-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="wdv-line-body">
                <div class="wdv-line-inner">
                  <ul class="wdv-line-list">
                    <li>A sitemap planned around what your visitors are trying to do, such as booking, enquiring or finding a product.</li>
                    <li>Page designs you approve before we write any code. Our <a href="<?php echo esc_url(home_url('/services/web-design/')); ?>" class="wdv-inline-link">web design and UI/UX</a> team handles this.</li>
                  </ul>
                  <div class="wdv-line-footer">
                    Wireframes and clickable Figma prototypes.
                  </div>
                </div>
              </div>
            </div>

            <!-- 2 -->
            <div class="wdv-line-item">
              <button type="button" class="wdv-line-btn" aria-expanded="false">
                <span class="wdv-line-title"><span class="wdv-line-num">02</span> Build</span>
                <span class="wdv-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="wdv-line-body">
                <div class="wdv-line-inner">
                  <ul class="wdv-line-list">
                    <li>A responsive build, designed for phones first and tested on real Android phones and iPhones.</li>
                    <li>Fast loading on mobile data, with SSL on every page.</li>
                    <li>An admin panel your team can use to edit pages, add news and update people or products.</li>
                    <li>Contact forms, click-to-call and WhatsApp buttons on every page.</li>
                  </ul>
                  <div class="wdv-line-footer">
                    Custom-built sections instead of heavy page builders.
                  </div>
                </div>
              </div>
            </div>

            <!-- 3 -->
            <div class="wdv-line-item">
              <button type="button" class="wdv-line-btn" aria-expanded="false">
                <span class="wdv-line-title"><span class="wdv-line-num">03</span> SEO and tracking</span>
                <span class="wdv-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="wdv-line-body">
                <div class="wdv-line-inner">
                  <ul class="wdv-line-list">
                    <li>On-page SEO basics: page titles, meta descriptions, headings, image alt text, an XML sitemap and structured data (schema) so Google and AI search tools understand your pages.</li>
                    <li>Google Analytics, Search Console and Microsoft Clarity, set up and registered in your name, with every form, call and WhatsApp click tracked.</li>
                    <li>If you’re replacing an old site, every old page address is redirected to its new page, so you keep the Google rankings you already have.</li>
                  </ul>
                  <div class="wdv-line-footer">
                    Every account stays in your name.
                  </div>
                </div>
              </div>
            </div>

            <!-- 4 -->
            <div class="wdv-line-item">
              <button type="button" class="wdv-line-btn" aria-expanded="false">
                <span class="wdv-line-title"><span class="wdv-line-num">04</span> Launch and handover</span>
                <span class="wdv-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="wdv-line-body">
                <div class="wdv-line-inner">
                  <ul class="wdv-line-list">
                    <li>Training for your staff, with a short guide written for your site.</li>
                    <li>30 days of free fixes after launch. After that, you can move to our <a href="<?php echo esc_url(home_url('/services/website-maintenance/')); ?>" class="wdv-inline-link">Care Plan</a> for updates, hosting and backups.</li>
                  </ul>
                  <div class="wdv-line-footer">
                    No lock-in. The site is yours, even if you later move to another developer.
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ============ THE TECHNOLOGY WE USE, AND WHY ============ -->
  <section class="wdv-section">
    <div class="wdv-wrap">
      <div class="wdv-section-head">
        <h2>The technology we use, and why</h2>
        <p class="wdv-section-lead">
          We build most websites on WordPress or Laravel, and we choose the stack based on what your site needs to do and who will update it.
        </p>
      </div>

      <div class="wdv-tech-desc-grid">
        <div class="wdv-tech-desc-card">
          <h4>WordPress</h4>
          <p>
            WordPress suits most business, clinic and hospital websites. It’s easy for staff to update, and we build custom sections (doctors, departments, courses, projects) instead of relying on heavy page builders, so it stays fast.
          </p>
        </div>

        <div class="wdv-tech-desc-card">
          <h4>Laravel</h4>
          <p>
            Laravel is our choice when a site needs custom logic: member logins, approval workflows or a connection to other software.
          </p>
        </div>

        <div class="wdv-tech-desc-card">
          <h4>React &amp; Node.js</h4>
          <p>
            React and Node.js power interactive front ends and web apps that need them, such as dashboards and booking screens.
          </p>
        </div>
      </div>

      <p class="wdv-tech-note" style="margin-bottom: 36px; font-weight: 500; color: #1E293B;">
        We’ll recommend one stack and explain why. If WordPress will do the job, we won’t sell you a custom build.
      </p>

      <!-- { Display the Logos of following } -->
      <div class="wdv-logos-wrapper">
        <div class="wdv-logos-title">Tools we work with</div>

        <div class="wdv-logos-grid">
          <?php
          $tech_logos = [
              ['name' => 'Figma',                  'file' => 'figma.svg'],
              ['name' => 'Adobe XD',               'file' => 'adobe-xd.svg'],
              ['name' => 'HTML5',                  'file' => 'html5.svg'],
              ['name' => 'CSS3',                   'file' => 'css3.svg'],
              ['name' => 'JavaScript',             'file' => 'javascript.svg'],
              ['name' => 'Bootstrap',              'file' => 'bootstrap.svg'],
              ['name' => 'React',                  'file' => 'react.svg'],
              ['name' => 'PHP',                    'file' => 'php.svg'],
              ['name' => 'Python',                 'file' => 'python.svg'],
              ['name' => 'Laravel',                'file' => 'laravel.svg'],
              ['name' => 'Node.js',                'file' => 'nodejs.svg'],
              ['name' => 'WordPress',              'file' => 'wordpress.svg'],
              ['name' => 'WooCommerce',            'file' => 'woocommerce.svg'],
              ['name' => 'Shopify',                'file' => 'shopify.svg'],
              ['name' => 'MySQL',                  'file' => 'mysql.svg'],
              ['name' => 'cPanel',                 'file' => 'cpanel.png'],
              ['name' => 'Cloud Hosting',          'file' => 'cloud-hosting.svg'],
              ['name' => 'AWS',                    'file' => 'aws.svg'],
              ['name' => 'Google Cloud',           'file' => 'google-cloud.svg'],
              ['name' => 'DigitalOcean',           'file' => 'digitalocean.svg'],
              ['name' => 'Google Workspace',       'file' => 'google-workspace.svg'],
              ['name' => 'Microsoft 365',          'file' => 'microsoft-365.svg'],
              ['name' => 'Google Analytics',       'file' => 'google-analytics.svg'],
              ['name' => 'Search Console',         'file' => 'google-search-console.svg'],
              ['name' => 'Microsoft Clarity',      'file' => 'microsoft-clarity.svg'],
          ];

          $logo_base_uri = get_template_directory_uri() . '/assets/logo/';

          foreach ($tech_logos as $tech) :
          ?>
            <div class="wdv-logo-badge">
              <div class="wdv-logo-img-wrap">
                <img src="<?php echo esc_url($logo_base_uri . $tech['file']); ?>" alt="<?php echo esc_attr($tech['name']); ?>" loading="lazy" width="40" height="40">
              </div>
              <span><?php echo esc_html($tech['name']); ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </section>

  <!-- ============ RECENT HOSPITAL WEBSITES WE'VE BUILT ============ -->
  <!-- { Use two box in a row and design following } -->
  <section class="wdv-section alt wdv-hospitals-sec">
    <div class="wdv-wrap">
      <div class="wdv-section-head">
        <h2>Recent hospital websites we’ve built</h2>
        <p class="wdv-section-lead">
          Two hospital websites we built, and the numbers they see today.
        </p>
      </div>

      <div class="wdv-hospitals-grid">
        
        <!-- Box 1: Elite Mission Hospital, Thrissur -->
        <div class="wdv-hospital-box">
          <div class="wdv-hosp-img-wrap">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/elitee.webp" alt="Elite Mission Hospital Thrissur Website Redesign" loading="lazy">
          </div>
          <div class="wdv-hosp-content">
            <div>
              <h3>Elite Mission Hospital, Thrissur</h3>
              <p>
                Elite Mission Hospital has more than 30 specialities. We designed and built its website, then ran SEO so patients searching for those specialities could find it. The site now averages 30,000+ visitors and 300+ appointment bookings a month.
              </p>
              
              <div class="wdv-hosp-stats">
                <div class="wdv-stat-item">
                  <strong>30,000+</strong>
                  <span>Visitors a month</span>
                </div>
                <div class="wdv-stat-item">
                  <strong>300+</strong>
                  <span>Bookings a month</span>
                </div>
                <div class="wdv-stat-item">
                  <strong>30+</strong>
                  <span>Specialities</span>
                </div>
              </div>
            </div>

            <a href="<?php echo esc_url(home_url('/case-studies/elite-mission-hospital/')); ?>" class="wdv-hosp-link">
              <span>Read the Elite Mission Hospital case study</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>

        <!-- Box 2: SNIMS Hospital, Ernakulam -->
        <div class="wdv-hospital-box">
          <div class="wdv-hosp-img-wrap">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/snims.webp" alt="SNIMS Hospital &amp; Medical College Website" loading="lazy">
          </div>
          <div class="wdv-hosp-content">
            <div>
              <h3>SNIMS Hospital, Ernakulam</h3>
              <p>
                SNIMS needed a website for 25+ departments, 150+ doctors and its linked medical and nursing colleges. We built it on WordPress with custom doctor and department sections, a find-a-doctor search and online appointment booking. It now takes 150+ bookings a month.
              </p>

              <div class="wdv-hosp-stats">
                <div class="wdv-stat-item">
                  <strong>150+</strong>
                  <span>Doctor profiles</span>
                </div>
                <div class="wdv-stat-item">
                  <strong>25+</strong>
                  <span>Departments</span>
                </div>
                <div class="wdv-stat-item">
                  <strong>150+</strong>
                  <span>Bookings a month</span>
                </div>
              </div>
            </div>

            <a href="<?php echo esc_url(home_url('/case-studies/snims-hospital/')); ?>" class="wdv-hosp-link">
              <span>Read the SNIMS case study</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ============ WHAT A WEBSITE COSTS ============ -->
  <section class="wdv-section">
    <div class="wdv-wrap">
      <div class="wdv-section-head">
        <h2>What a website costs</h2>
        <p class="wdv-section-lead">
          Business and clinic websites start from ₹15,000. Hospital websites start from ₹25,000. See <a href="<?php echo esc_url(home_url('/package/')); ?>" class="wdv-inline-link">packages and prices</a> for what each includes. We give one fixed price after the discovery call.
        </p>
      </div>

      <div class="wdv-pricing-cards">
        
        <div class="wdv-price-card">
          <div class="wdv-price-type">Clinics, Practices &amp; Small Businesses</div>
          <div class="wdv-price-amt">From ₹15,000 <span>/ fixed</span></div>
          <p>
            For clinics, doctors, schools and local businesses that need a clear website people find on Google and then call, visit or message.
          </p>
          <a href="<?php echo esc_url(home_url('/package/')); ?>" class="wdv-price-link">
            <span>View clinic &amp; business packages</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>

        <div class="wdv-price-card featured">
          <div class="wdv-price-type">Multi-Speciality Hospitals &amp; Institutes</div>
          <div class="wdv-price-amt">From ₹25,000 <span>/ fixed</span></div>
          <p>
            For hospitals, diagnostic chains and medical centres that need department pages, a searchable doctor directory and online appointment requests.
          </p>
          <a href="<?php echo esc_url(home_url('/package/')); ?>" class="wdv-price-link">
            <span>View hospital packages</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>

      </div>
    </div>
  </section>

  <!-- ============ WEBSITE DEVELOPMENT QUESTIONS (FAQ) ============ -->
  <section class="wdv-section alt">
    <div class="wdv-wrap">
      <div class="wdv-section-head" style="text-align: center; margin: 0 auto 48px;">
        <h2>Website development questions</h2>
        <p class="wdv-section-lead">
          Timelines, ownership, keeping your Google rankings, and what happens after launch.
        </p>
      </div>

      <div class="wdv-faq-list">

        <!-- Q1 -->
        <div class="wdv-faq-item is-open">
          <button class="wdv-faq-trigger" type="button" aria-expanded="true">
            <span>How long does a website take?</span>
            <span class="wdv-faq-icon">+</span>
          </button>
          <div class="wdv-faq-content">
            A clinic or small business website usually takes 3 weeks. A larger site with many sections takes 12 weeks. Most delays come from content, so we ask for it early and send you a simple checklist on day one.
          </div>
        </div>

        <!-- Q2 -->
        <div class="wdv-faq-item">
          <button class="wdv-faq-trigger" type="button" aria-expanded="false">
            <span>Will I own the website?</span>
            <span class="wdv-faq-icon">+</span>
          </button>
          <div class="wdv-faq-content">
            Yes. The domain, hosting account and website files are in your name, and you get admin access from day one.
          </div>
        </div>

        <!-- Q3 -->
        <div class="wdv-faq-item">
          <button class="wdv-faq-trigger" type="button" aria-expanded="false">
            <span>Can you redesign my existing site without losing Google rankings?</span>
            <span class="wdv-faq-icon">+</span>
          </button>
          <div class="wdv-faq-content">
            Yes. We list every existing page, keep the URLs where we can and redirect the rest. After launch, we check Google Search Console for errors and fix anything that comes up.
          </div>
        </div>

        <!-- Q4 -->
        <div class="wdv-faq-item">
          <button class="wdv-faq-trigger" type="button" aria-expanded="false">
            <span>Do you write the content?</span>
            <span class="wdv-faq-icon">+</span>
          </button>
          <div class="wdv-faq-content">
            We can. We write page copy based on a call with you, and you approve every page. For specialist content, such as medical pages, your experts review it before it goes live.
          </div>
        </div>

        <!-- Q5 -->
        <div class="wdv-faq-item">
          <button class="wdv-faq-trigger" type="button" aria-expanded="false">
            <span>Do you provide hosting?</span>
            <span class="wdv-faq-icon">+</span>
          </button>
          <div class="wdv-faq-content">
            Yes, or we can use your existing host. See <a href="<?php echo esc_url(home_url('/services/hosting-email/')); ?>" class="wdv-inline-link">hosting and business email</a>.
          </div>
        </div>

        <!-- Q6 -->
        <div class="wdv-faq-item">
          <button class="wdv-faq-trigger" type="button" aria-expanded="false">
            <span>How much does website development cost?</span>
            <span class="wdv-faq-icon">+</span>
          </button>
          <div class="wdv-faq-content">
            Business and clinic websites start from ₹15,000, and hospital websites from ₹25,000. After a short call we give you one fixed price, and anything extra is quoted before we start it. <a href="<?php echo esc_url(home_url('/package/')); ?>" class="wdv-inline-link">See packages and prices</a>.
          </div>
        </div>

        <!-- Q7 -->
        <div class="wdv-faq-item">
          <button class="wdv-faq-trigger" type="button" aria-expanded="false">
            <span>What happens after the website goes live?</span>
            <span class="wdv-faq-icon">+</span>
          </button>
          <div class="wdv-faq-content">
            You get 30 days of free fixes after launch. After that, you can update the site yourself or move to our Care Plan, which covers updates, hosting, backups and a monthly report.
          </div>
        </div>

        <!-- Q8 -->
        <div class="wdv-faq-item">
          <button class="wdv-faq-trigger" type="button" aria-expanded="false">
            <span>How do payments work?</span>
            <span class="wdv-faq-icon">+</span>
          </button>
          <div class="wdv-faq-content">
            Usually 50% to start and the remaining 50% at launch.
          </div>
        </div>

        <!-- Q9 -->
        <div class="wdv-faq-item">
          <button class="wdv-faq-trigger" type="button" aria-expanded="false">
            <span>Do you work with clients outside Kozhikode?</span>
            <span class="wdv-faq-icon">+</span>
          </button>
          <div class="wdv-faq-content">
            Yes. We work with hospitals and businesses across Kerala and the Gulf. Most of the work happens over calls and WhatsApp, and we visit for the kick-off when it helps.
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ============ BOTTOM CTA ============ -->
  <section class="wdv-wrap wdv-bottom-cta-sec">
    <div class="wdv-bottom-cta">
      <h2>Planning a new website or replacing an old one?</h2>
      <p class="cta-lead">
        Tell us what your website needs to do and who it’s for. We’ll reply on WhatsApp or by phone within 1 hour with next steps and a fixed quote.
      </p>

      <div class="wdv-bottom-actions">
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="wdv-btn-primary">
          <span>Get a quote for a new website</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="wdv-btn-secondary">
          <span>Already have a site? Get a free website check</span>
        </a>
      </div>

      <div class="wdv-cta-phone">
        <span class="wdv-cta-phone__lead">Prefer to talk now?</span>
        <span class="wdv-cta-phone__action">Call or WhatsApp <a href="https://wa.me/919526157470" target="_blank" rel="noopener">+91&nbsp;95261&nbsp;57470</a>.</span>
      </div>
    </div>
  </section>

</div>

<script>
// ===== Design refresh: scroll reveal + tools ribbon =====
(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Tools we work with: turn the grid into two endless rows that drift in
  // opposite directions (the copies are hidden from screen readers)
  function initToolsRibbon() {
    var grid = document.querySelector('.wdv-logos-grid');
    if (!grid || reduce) return;
    var badges = Array.prototype.slice.call(grid.querySelectorAll('.wdv-logo-badge'));
    if (badges.length < 6) return;
    var half = Math.ceil(badges.length / 2);
    var groups = [badges.slice(0, half), badges.slice(half)];
    grid.classList.add('is-marquee');
    groups.forEach(function (group, gi) {
      var row = document.createElement('div');
      row.className = 'wdv-marquee-row';
      row.style.setProperty('--wdv-mq', (group.length * 3.6) + 's');
      group.forEach(function (b) { row.appendChild(b); });
      group.forEach(function (b) {
        var c = b.cloneNode(true);
        c.setAttribute('aria-hidden', 'true');
        var img = c.querySelector('img'); if (img) img.alt = '';
        row.appendChild(c);
      });
      grid.appendChild(row);
    });
  }

  // Fade blocks in as they scroll into view
  function initReveal() {
    if (!('IntersectionObserver' in window) || reduce) return;
    var groups = [
      '.wdv-section-head', '.wdv-pill-card', '.wdv-audience-box', '.wdv-split-media', '.wdv-line-accordion',
      '.wdv-tech-desc-card', '.wdv-tech-note', '.wdv-logos-wrapper', '.wdv-hospital-box', '.wdv-price-card',
      '.wdv-faq-item', '.wdv-bottom-cta'
    ];
    var els = [];
    groups.forEach(function (sel) {
      document.querySelectorAll('.wdv-page ' + sel).forEach(function (el, i) {
        if (el.closest('.wdv-hero') && sel === '.wdv-section-head') return;
        el.classList.add('wdv-rv');
        el.style.setProperty('--rv-d', Math.min(i, 5) * 80 + 'ms');
        els.push(el);
      });
    });
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
    els.forEach(function (el) { io.observe(el); });
  }

  function start() { initToolsRibbon(); initReveal(); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
})();
</script>

<!-- FAQ Schema JSON-LD -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How long does a website take?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A clinic or small business website usually takes 3 weeks. A larger site with many sections takes 12 weeks. Most delays come from content, so we ask for it early and send you a simple checklist on day one."
      }
    },
    {
      "@type": "Question",
      "name": "Will I own the website?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. The domain, hosting account and website files are in your name, and you get admin access from day one."
      }
    },
    {
      "@type": "Question",
      "name": "Can you redesign my existing site without losing Google rankings?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We list every existing page, keep the URLs where we can and redirect the rest. After launch, we check Google Search Console for errors and fix anything that comes up."
      }
    },
    {
      "@type": "Question",
      "name": "Do you write the content?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We can. We write page copy based on a call with you, and you approve every page. For specialist content, such as medical pages, your experts review it before it goes live."
      }
    },
    {
      "@type": "Question",
      "name": "Do you provide hosting?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, or we can use your existing host. See hosting and business email."
      }
    },
    {
      "@type": "Question",
      "name": "How much does website development cost?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Business and clinic websites start from ₹15,000, and hospital websites from ₹25,000. After a short call we give you one fixed price, and anything extra is quoted before we start it. See packages and prices."
      }
    },
    {
      "@type": "Question",
      "name": "What happens after the website goes live?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "You get 30 days of free fixes after launch. After that, you can update the site yourself or move to our Care Plan, which covers updates, hosting, backups and a monthly report."
      }
    },
    {
      "@type": "Question",
      "name": "How do payments work?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Usually 50% to start and the remaining 50% at launch."
      }
    },
    {
      "@type": "Question",
      "name": "Do you work with clients outside Kozhikode?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We work with hospitals and businesses across Kerala and the Gulf. Most of the work happens over calls and WhatsApp, and we visit for the kick-off when it helps."
      }
    }
  ]
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // HERO SHOWCASE: website development works deck
  (function initWdvHeroSlider() {
    var deck = document.getElementById('wdvDeck');
    var viewport = document.getElementById('wdvSliderViewport');
    var track = document.getElementById('wdvSliderTrack');
    if (!deck || !viewport || !track) return;

    var prevBtn = document.getElementById('wdvSliderPrev');
    var nextBtn = document.getElementById('wdvSliderNext');
    var dotsBox = document.getElementById('wdvDeckDots');
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var DURATION = 5000;
    deck.style.setProperty('--wdv-dur', DURATION + 'ms');

    var slides = Array.from(track.querySelectorAll('.wdv-slide'));
    var n = slides.length;
    var current = 0;
    var timer = null;
    var paused = false;

    // dots, one per image; the active one fills up until the next image
    slides.forEach(function (s, i) {
      var d = document.createElement('button');
      d.type = 'button';
      d.className = 'wdv-deck__dot';
      d.setAttribute('aria-label', 'Show ' + (s.getAttribute('data-title') || 'project ' + (i + 1)));
      d.innerHTML = '<i></i>';
      d.addEventListener('click', function () { if (i !== current) go(i, i > current ? 'next' : 'prev'); });
      if (dotsBox) dotsBox.appendChild(d);
    });

    function render(direction) {
      if (!n) return;
      current = (current % n + n) % n;
      var leaving = direction === 'next' ? slides[(current - 1 + n) % n] : null;

      slides.forEach(function (s, i) {
        var pos = (i - current + n) % n;
        var val = pos === 0 ? '0' : pos === 1 ? '1' : pos === 2 ? '2' : 'far';
        s.setAttribute('data-rest', val);
        s.setAttribute('data-pos', (s === leaving && n > 1) ? 'out' : val);
        s.setAttribute('aria-hidden', pos === 0 ? 'false' : 'true');
      });
      if (direction === 'prev') { // previous image flies back in from the left
        var back = slides[current];
        back.setAttribute('data-pos', 'in');
        void back.offsetWidth;
        back.setAttribute('data-pos', '0');
      }
      if (leaving) { // the old front image slips to the back of the stack after flying off
        setTimeout(function () {
          if (leaving.getAttribute('data-pos') === 'out') leaving.setAttribute('data-pos', leaving.getAttribute('data-rest'));
        }, 650);
      }

      if (dotsBox) {
        Array.prototype.forEach.call(dotsBox.children, function (d, i) {
          var on = i === current;
          d.classList.toggle('is-active', on);
          d.setAttribute('aria-current', on ? 'true' : 'false');
          if (on) { var bar = d.querySelector('i'); bar.style.animation = 'none'; void bar.offsetWidth; bar.style.animation = ''; }
        });
      }
      restart();
    }

    function go(idx, dir) { current = idx; render(dir); }
    function next() { go(current + 1, 'next'); }
    function prev() { go(current - 1, 'prev'); }

    function restart() {
      clearTimeout(timer);
      if (reduce || paused || n < 2) return;
      timer = setTimeout(next, DURATION);
    }
    function setPaused(p) {
      paused = p;
      deck.classList.toggle('is-paused', p);
      if (p) clearTimeout(timer); else restart();
    }

    if (nextBtn) nextBtn.addEventListener('click', next);
    if (prevBtn) prevBtn.addEventListener('click', prev);

    // pause while the mouse is over it or keyboard focus is inside it
    deck.addEventListener('mouseenter', function () { setPaused(true); });
    deck.addEventListener('mouseleave', function () { setPaused(false); });
    deck.addEventListener('focusin', function () { setPaused(true); });
    deck.addEventListener('focusout', function (e) { if (!deck.contains(e.relatedTarget)) setPaused(false); });
    deck.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); next(); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); prev(); }
    });

    // swipe / drag
    var startX = null;
    viewport.addEventListener('pointerdown', function (e) { startX = e.clientX; });
    window.addEventListener('pointerup', function (e) {
      if (startX === null) return;
      var dx = e.clientX - startX;
      startX = null;
      if (Math.abs(dx) > 40) { dx < 0 ? next() : prev(); }
    });

    // only run while on screen
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        entries.forEach(function (en) { en.isIntersecting ? (paused || restart()) : clearTimeout(timer); });
      }, { threshold: 0.25 }).observe(deck);
    }

    render();
  })();

  // Toggle Accordion for What's Included (line-style)
  var lineItems = document.querySelectorAll('.wdv-line-item');
  lineItems.forEach(function (item) {
    var body = item.querySelector('.wdv-line-body');
    if (item.classList.contains('is-open') && body) {
      body.style.maxHeight = body.scrollHeight + 'px';
    }
  });

  var lineButtons = document.querySelectorAll('.wdv-line-btn');
  lineButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      var item = this.closest('.wdv-line-item');
      var body = item ? item.querySelector('.wdv-line-body') : null;
      var accordion = this.closest('.wdv-line-accordion');
      var isOpen = item.classList.contains('is-open');

      if (accordion) {
        accordion.querySelectorAll('.wdv-line-item').forEach(function (sibling) {
          if (sibling !== item && sibling.classList.contains('is-open')) {
            sibling.classList.remove('is-open');
            var sibBtn = sibling.querySelector('.wdv-line-btn');
            if (sibBtn) sibBtn.setAttribute('aria-expanded', 'false');
            var sibBody = sibling.querySelector('.wdv-line-body');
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

  window.addEventListener('resize', function () {
    lineItems.forEach(function (item) {
      if (item.classList.contains('is-open')) {
        var body = item.querySelector('.wdv-line-body');
        if (body) {
          body.style.maxHeight = body.scrollHeight + 'px';
        }
      }
    });
  });

  var faqTriggers = document.querySelectorAll('.wdv-faq-trigger');
  faqTriggers.forEach(function(trigger) {
    trigger.addEventListener('click', function() {
      var item = this.closest('.wdv-faq-item');
      var isOpen = item.classList.contains('is-open');

      // Toggle current item
      if (isOpen) {
        item.classList.remove('is-open');
        this.setAttribute('aria-expanded', 'false');
      } else {
        item.classList.add('is-open');
        this.setAttribute('aria-expanded', 'true');
      }
    });
  });
});
</script>

<?php
include get_template_directory() . '/footer.php';
?>