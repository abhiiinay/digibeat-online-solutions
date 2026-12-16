<?php
/**
 * Template Name: Services - Custom Web Apps
 * Slug: custom-web-apps
 * URL: /services/custom-web-apps/
 *
 * Custom Web Application Development in Kerala for Portals, Dashboards & Booking Systems
 */
$pageTitle   = "Custom Web Application Development in Kerala for Portals, Dashboards & Booking Systems — Digibeat";
$pageDesc    = "Private web applications, dashboards, admission portals, ERPs and booking systems built in Kozhikode on Laravel and React by Digibeat.";
$active_page = 'services';

include get_template_directory() . '/header.php';
?>

<style>
  :root {
    --cwa-bg: #FFFFFF;
    --cwa-bg-soft: #F8FAFC;
    --cwa-bg-alt: #F1F5F9;
    --cwa-ink: #0B1324;
    --cwa-body: #475569;
    --cwa-muted: #64748B;
    --cwa-primary: #3B5BF5;
    --cwa-primary-hover: #2643D0;
    --cwa-primary-soft: #EEF2FF;
    --cwa-primary-border: rgba(59, 91, 245, 0.18);
    --cwa-teal: #0D9488;
    --cwa-teal-soft: #F0FDFA;
    --cwa-line: #E2E8F0;
    --cwa-card: #FFFFFF;
    --cwa-shadow: 0 4px 20px rgba(11, 19, 36, 0.05);
    --cwa-shadow-lg: 0 18px 40px -12px rgba(11, 19, 36, 0.09);
    --cwa-radius: 20px;
  }

  .cwa-page {
    background-color: var(--cwa-bg);
    color: var(--cwa-ink);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
    overflow-x: clip;
    line-height: 1.6;
  }
  .cwa-page * {
    box-sizing: border-box;
  }

  .cwa-wrap {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* Content sections with max-width up to 1440px
     (All other sections: Testimonials, How we approach a custom build, Technologies, FAQ, CTA remain at their normal width) */
  .cwa-hero .cwa-wrap,
  .cwa-build .cwa-wrap,
  .cwa-cases .cwa-wrap {
    max-width: 1440px;
  }

  /* Breadcrumbs */
  .cwa-crumb {
    font-size: 13.5px;
    color: var(--cwa-muted);
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .cwa-crumb a {
    color: var(--cwa-primary);
    text-decoration: none;
    font-weight: 500;
  }
  .cwa-crumb a:hover {
    text-decoration: underline;
  }
  .cwa-crumb span.sep {
    color: #CBD5E1;
  }

  /* Typography */
  .cwa-page h1, .cwa-page h2, .cwa-page h3, .cwa-page h4 {
    color: var(--cwa-ink);
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.25;
  }
  .cwa-page p {
    color: var(--cwa-body);
    font-size: 16px;
    line-height: 1.7;
    margin: 0 0 16px 0;
  }

  /* Badges & Eyebrows */
  .cwa-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--cwa-primary-soft);
    color: var(--cwa-primary);
    border: 1px solid var(--cwa-primary-border);
    padding: 6px 16px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 22px;
  }
  .cwa-eyebrow .pulse-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10B981;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2);
    animation: cwa-pulse 2s infinite;
  }
  @keyframes cwa-pulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.6); }
    70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
  }

  /* Buttons */
  .cwa-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: var(--cwa-primary);
    color: #FFFFFF !important;
    padding: 15px 30px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 15.5px;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 8px 24px rgba(59, 91, 245, 0.25);
    border: none;
  }
  .cwa-btn-primary:hover {
    background: var(--cwa-primary-hover);
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(59, 91, 245, 0.35);
  }
  .cwa-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: #FFFFFF;
    color: var(--cwa-ink) !important;
    padding: 14px 26px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 15px;
    text-decoration: none;
    border: 1px solid var(--cwa-line);
    transition: all 0.2s ease;
  }
  .cwa-btn-outline:hover {
    border-color: var(--cwa-primary);
    color: var(--cwa-primary) !important;
    background: var(--cwa-primary-soft);
    transform: translateY(-2px);
  }

  /* Section Title Block */
  .cwa-sec-head {
    max-width: 760px;
    margin: 0 auto 56px auto;
    text-align: center;
  }
  .cwa-sec-head.align-left {
    text-align: left;
    margin-left: 0;
    margin-right: 0;
  }
  .cwa-sec-head h2 {
    font-size: clamp(28px, 3.4vw, 40px);
    margin: 0 0 16px 0;
  }
  .cwa-sec-head p {
    font-size: 17px;
    color: var(--cwa-body);
    margin: 0;
  }


  /* =========================================================
     1. HERO SECTION
     ========================================================= */
  .cwa-hero {
    padding: 60px 0 84px;
    background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
    border-bottom: 1px solid var(--cwa-line);
    position: relative;
    overflow: hidden;
  }
  .cwa-hero::before {
    content: "";
    position: absolute;
    top: -160px;
    right: -100px;
    width: 600px;
    height: 600px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(59, 91, 245, 0.08) 0%, transparent 70%);
    pointer-events: none;
  }
  .cwa-hero-grid {
    display: grid;
    grid-template-columns: 1.12fr 0.88fr;
    gap: 56px;
    align-items: center;
  }
  .cwa-hero h1 {
    font-size: clamp(32px, 4.2vw, 54px);
    line-height: 1.15;
    margin: 0 0 24px 0;
    color: #0B1324;
  }
  .cwa-hero h1 span.cwa-gradient-text {
    background: linear-gradient(135deg, #2563EB 0%, #4F46E5 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .cwa-hero p.cwa-lead {
    font-size: 18px;
    line-height: 1.75;
    color: #334155;
    margin: 0 0 34px 0;
    max-width: 620px;
  }
  .cwa-hero-actions {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 34px;
  }
  .cwa-hero-trust {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    padding-top: 18px;
    border-top: 1px solid #E2E8F0;
    font-size: 13.5px;
    color: var(--cwa-muted);
  }
  .cwa-hero-trust-item {
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .cwa-hero-trust-item svg {
    color: var(--cwa-teal);
    flex-shrink: 0;
  }

  /* Hero Visual Mockup Console */
  .cwa-console {
    background: #0B1324;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 0 24px 60px -16px rgba(11, 19, 36, 0.35);
    overflow: hidden;
    position: relative;
  }
  .cwa-console-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    background: #080D1A;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  }
  .cwa-console-dots {
    display: flex;
    gap: 7px;
  }
  .cwa-console-dots span {
    width: 10px;
    height: 10px;
    border-radius: 50%;
  }
  .cwa-console-dots span:nth-child(1) { background: #EF4444; }
  .cwa-console-dots span:nth-child(2) { background: #F59E0B; }
  .cwa-console-dots span:nth-child(3) { background: #10B981; }
  .cwa-console-title {
    font-family: monospace;
    font-size: 12px;
    color: #94A3B8;
    letter-spacing: 0.04em;
  }
  .cwa-console-body {
    padding: 24px;
  }
  .cwa-console-metric-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 20px;
  }
  .cwa-console-metric {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    padding: 14px;
  }
  .cwa-console-metric-label {
    font-size: 11px;
    color: #94A3B8;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 4px;
  }
  .cwa-console-metric-value {
    font-size: 20px;
    font-weight: 700;
    color: #FFFFFF;
    font-family: monospace;
  }
  .cwa-console-feed {
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 12px;
    padding: 14px 16px;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .cwa-console-feed-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    color: #CBD5E1;
  }
  .cwa-console-feed-tag {
    font-size: 10.5px;
    font-family: monospace;
    padding: 2px 8px;
    border-radius: 4px;
    font-weight: 600;
  }
  .cwa-tag-green { background: rgba(16, 185, 129, 0.15); color: #34D399; }
  .cwa-tag-blue  { background: rgba(59, 91, 245, 0.15); color: #93C5FD; }
  .cwa-tag-purple{ background: rgba(168, 85, 247, 0.15); color: #D8B4FE; }


  /* =========================================================
     2. WHAT WE BUILD SECTION
     ========================================================= */
  .cwa-build {
    padding: 96px 0;
    background: #FFFFFF;
  }
  .cwa-build-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 26px;
  }
  .cwa-build-card {
    background: #FFFFFF;
    border: 1px solid var(--cwa-line);
    border-radius: var(--cwa-radius);
    padding: 34px 30px;
    transition: all 0.25s ease;
    display: flex;
    flex-direction: column;
    position: relative;
    box-shadow: var(--cwa-shadow);
  }
  .cwa-build-card:hover {
    transform: translateY(-4px);
    border-color: rgba(59, 91, 245, 0.35);
    box-shadow: var(--cwa-shadow-lg);
  }
  .cwa-build-card:nth-child(4) {
    grid-column: span 1;
  }
  .cwa-build-card:nth-child(5) {
    grid-column: span 2;
  }
  .cwa-build-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: var(--cwa-primary-soft);
    color: var(--cwa-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 22px;
  }
  .cwa-build-card h3 {
    font-size: 21px;
    margin: 0 0 12px 0;
    color: var(--cwa-ink);
  }
  .cwa-build-card p {
    font-size: 15px;
    color: var(--cwa-body);
    line-height: 1.65;
    margin: 0 0 20px 0;
    flex-grow: 1;
  }
  .cwa-build-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: auto;
  }
  .cwa-build-pill {
    font-size: 12px;
    font-weight: 500;
    color: var(--cwa-muted);
    background: var(--cwa-bg-alt);
    padding: 4px 10px;
    border-radius: 6px;
  }

  /* =========================================================
     RCFI TESTIMONIAL CARD (Design Specification)
     ========================================================= */
  .cwa-testimonial-section {
    padding: 80px 0 90px;
    background: var(--cwa-bg-soft);
    border-top: 1px solid var(--cwa-line);
    border-bottom: 1px solid var(--cwa-line);
  }
  .cwa-testimonial-card-wrap {
    max-width: 960px;
    margin: 0 auto;
  }
  .cwa-testimonial-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    padding: 48px 52px;
    box-shadow: 0 10px 30px -10px rgba(11, 19, 36, 0.08);
    position: relative;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }
  .cwa-testimonial-card:hover {
    box-shadow: 0 16px 36px -10px rgba(11, 19, 36, 0.12);
  }
  .cwa-testimonial-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
  }
  .cwa-stars {
    display: flex;
    gap: 5px;
  }
  .cwa-stars svg {
    color: #F59E0B;
  }
  .cwa-testimonial-quote-icon {
    color: var(--cwa-primary);
    opacity: 0.25;
    flex-shrink: 0;
  }
  .cwa-testimonial-card-title {
    font-size: clamp(22px, 2.5vw, 28px);
    font-weight: 700;
    color: var(--cwa-ink);
    line-height: 1.25;
    margin: 0 0 24px 0;
    letter-spacing: -0.015em;
  }
  .cwa-testimonial-card-body {
    font-size: 15.5px;
    line-height: 1.76;
    color: #334155;
    font-style: normal;
  }
  .cwa-testimonial-card-body p {
    margin: 0 0 18px 0;
  }
  .cwa-testimonial-card-body p:last-child {
    margin-bottom: 0;
  }
  .cwa-testimonial-card-divider {
    height: 1px;
    background: #E2E8F0;
    margin: 34px 0 28px 0;
    width: 100%;
  }
  .cwa-testimonial-card-author {
    display: flex;
    align-items: center;
    gap: 22px;
    flex-wrap: wrap;
  }
  .cwa-testimonial-avatar {
    width: 86px;
    height: 86px;
    border-radius: 50%;
    object-fit: cover;
    object-position: top center;
    flex-shrink: 0;
    border: 3px solid #F1F5F9;
    box-shadow: 0 6px 18px rgba(11, 19, 36, 0.12);
  }
  .cwa-testimonial-author-details strong {
    display: block;
    font-size: 17.5px;
    font-weight: 700;
    color: var(--cwa-ink);
    margin-bottom: 4px;
    letter-spacing: -0.01em;
  }
  .cwa-testimonial-author-details span {
    font-size: 14px;
    color: var(--cwa-muted);
    display: block;
    margin-bottom: 4px;
  }
  .cwa-testimonial-site-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--cwa-teal);
    text-decoration: none;
    transition: color 0.2s ease;
  }
  .cwa-testimonial-site-link:hover {
    color: var(--cwa-primary);
    text-decoration: underline;
  }
  @media (max-width: 768px) {
    .cwa-testimonial-card {
      padding: 34px 24px;
      border-radius: 16px;
    }
    .cwa-testimonial-avatar {
      width: 76px;
      height: 76px;
    }
    .cwa-testimonial-card-title {
      font-size: 21px;
      margin-bottom: 18px;
    }
    .cwa-testimonial-card-body {
      font-size: 14.5px;
      line-height: 1.7;
    }
    .cwa-testimonial-section {
      padding: 56px 0 64px;
    }
  }


  /* =========================================================
     3. APPLICATIONS WE’VE BUILT (CARDS WITH DASHBOARD COVERS)
     ========================================================= */
  .cwa-cases {
    padding: 96px 0;
    background: var(--cwa-bg-soft);
    border-top: 1px solid var(--cwa-line);
    border-bottom: 1px solid var(--cwa-line);
  }
  /* 2 per row so the screenshots are big enough to read on desktop */
  .cwa-cases-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 32px;
  }
  .cwa-case-card {
    background: #FFFFFF;
    border: 1px solid var(--cwa-line);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: var(--cwa-shadow);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    display: flex;
    flex-direction: column;
  }
  .cwa-case-card:hover {
    box-shadow: 0 24px 48px -14px rgba(11, 19, 36, 0.16);
    border-color: rgba(59, 91, 245, 0.4);
  }
  .cwa-case-cover {
    position: relative;
    width: 100%;
    background: #F8FAFC;
    border-bottom: 1px solid var(--cwa-line);
    overflow: hidden;
    line-height: 0;
    cursor: zoom-in;
  }
  /* "View full size" hint on hover */
  .cwa-case-cover::after {
    content: "";
    position: absolute; right: 14px; bottom: 14px;
    width: 40px; height: 40px; border-radius: 50%;
    background: rgba(11, 19, 36, 0.78) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7'/%3E%3C/svg%3E") center / 18px no-repeat;
    opacity: 0; transform: translateY(6px);
    transition: opacity .2s ease, transform .2s ease;
  }
  .cwa-case-card:hover .cwa-case-cover::after { opacity: 1; transform: none; }
  @media (hover: none) and (max-width: 767px) { .cwa-case-cover::after { display: none; } }


  /* =========================================================
     APPLICATIONS WE'VE BUILT: switcher (list left, large preview right)
     ========================================================= */
  .cwa-apps {
    display: grid;
    grid-template-columns: minmax(0, 0.72fr) minmax(0, 1.6fr);
    gap: 32px;
    align-items: start;
  }
  .cwa-apps__nav { display: flex; flex-direction: column; gap: 8px; position: sticky; top: 110px; }
  .cwa-app-tab {
    position: relative;
    display: grid;
    grid-template-columns: 42px minmax(0, 1fr) auto;
    align-items: center;
    gap: 14px;
    width: 100%;
    padding: 16px 18px;
    border: 1px solid transparent;
    border-radius: 16px;
    background: transparent;
    text-align: left;
    cursor: pointer;
    font-family: inherit;
    transition: background .25s ease, border-color .25s ease, box-shadow .25s ease;
  }
  .cwa-app-tab:hover { background: #FFFFFF; border-color: var(--cwa-line); }
  .cwa-app-tab.is-active {
    background: #FFFFFF;
    border-color: rgba(59, 91, 245, 0.35);
    box-shadow: 0 16px 34px -20px rgba(59, 91, 245, 0.45);
  }
  .cwa-app-tab.is-active::before {
    content: ""; position: absolute; left: -1px; top: 16px; bottom: 16px; width: 3px; border-radius: 3px;
    background: var(--cwa-primary);
  }
  .cwa-app-tab:focus-visible { outline: 3px solid rgba(59, 91, 245, 0.35); outline-offset: 2px; }
  .cwa-app-tab__icon {
    width: 42px; height: 42px; border-radius: 12px;
    display: grid; place-items: center;
    background: #EEF2F7; color: #64748B;
    transition: background .25s ease, color .25s ease;
  }
  .cwa-app-tab__icon svg { width: 20px; height: 20px; }
  .cwa-app-tab.is-active .cwa-app-tab__icon { background: var(--cwa-primary); color: #FFFFFF; }
  .cwa-app-tab__text { display: flex; flex-direction: column; gap: 3px; min-width: 0; }
  .cwa-app-tab__text b { font-size: 15.5px; font-weight: 700; line-height: 1.3; color: var(--cwa-ink); }
  .cwa-app-tab__text small { font-size: 12px; font-weight: 500; color: var(--cwa-muted, #64748B); line-height: 1.35; }
  .cwa-app-tab__num { font-size: 13px; font-weight: 700; color: #CBD5E1; font-variant-numeric: tabular-nums; transition: color .25s ease; }
  .cwa-app-tab.is-active .cwa-app-tab__num { color: var(--cwa-primary); }

  .cwa-apps__stage { min-width: 0; }
  .cwa-app-panel {
    background: #FFFFFF;
    border: 1px solid var(--cwa-line);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 30px 60px -34px rgba(11, 19, 36, 0.35);
  }
  .cwa-app-panel[hidden] { display: none; }
  .cwa-app-panel.is-active { animation: cwa-panel-in .45s cubic-bezier(.16, 1, .3, 1); }
  @keyframes cwa-panel-in { from { opacity: 0; transform: translateY(10px); } }
  .cwa-app-panel__media { position: relative; background: #F1F5F9; line-height: 0; }
  .cwa-app-panel__media img { width: 100%; height: auto; display: block; }
  .cwa-app-panel__body {
    display: grid;
    grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.3fr);
    grid-template-areas: "chip chip" "title text";
    gap: 10px 36px;
    padding: 28px 32px 32px;
    align-items: start;
  }
  .cwa-app-panel__body .cwa-case-chip { grid-area: chip; margin: 0 0 6px; }
  .cwa-app-panel__body h3 { grid-area: title; margin: 0; font-size: 24px; line-height: 1.25; letter-spacing: -0.02em; color: var(--cwa-ink); }
  .cwa-app-panel__body p { grid-area: text; margin: 0; font-size: 15.5px; line-height: 1.7; color: var(--cwa-body); }

  @media (max-width: 1024px) {
    .cwa-apps { grid-template-columns: minmax(0, 1fr); gap: 20px; }
    .cwa-apps__nav {
      position: static; flex-direction: row; gap: 8px;
      overflow-x: auto; scrollbar-width: none; padding: 2px 2px 6px; margin: 0 -2px;
      scroll-snap-type: x proximity;
    }
    .cwa-apps__nav::-webkit-scrollbar { display: none; }
    .cwa-app-tab { flex: 0 0 auto; width: auto; grid-template-columns: 34px auto; gap: 10px; padding: 10px 16px 10px 10px; border-radius: 999px; background: #FFFFFF; border-color: var(--cwa-line); scroll-snap-align: start; }
    .cwa-app-tab.is-active::before { display: none; }
    .cwa-app-tab.is-active { background: var(--cwa-ink); border-color: var(--cwa-ink); }
    .cwa-app-tab.is-active .cwa-app-tab__text b { color: #FFFFFF; }
    .cwa-app-tab__icon { width: 34px; height: 34px; border-radius: 50%; }
    .cwa-app-tab__icon svg { width: 16px; height: 16px; }
    .cwa-app-tab__text small, .cwa-app-tab__num { display: none; }
    .cwa-app-tab__text b { font-size: 14px; white-space: nowrap; }
  }
  /* Phones: back to the original stacked cards, every app shown one after another */
  @media (max-width: 768px) {
    .cwa-apps__nav { display: none; }
    .cwa-apps__stage { display: flex; flex-direction: column; gap: 24px; }
    .cwa-app-panel,
    .cwa-app-panel[hidden] { display: flex !important; flex-direction: column; }
    .cwa-app-panel { border-radius: 20px; box-shadow: var(--cwa-shadow); animation: none; }
    .cwa-app-panel__media { border-bottom: 1px solid var(--cwa-line); }
    .cwa-app-panel__body { display: flex; flex-direction: column; gap: 0; padding: 26px 22px; }
    .cwa-app-panel__body .cwa-case-chip { margin: 0 0 12px; }
    .cwa-app-panel__body h3 { font-size: 20px; line-height: 1.35; margin: 0 0 10px; }
    .cwa-app-panel__body p { font-size: 14.2px; line-height: 1.62; }
  }
  @media (max-width: 480px) {
    .cwa-app-panel__body { padding: 20px 18px; }
    .cwa-app-panel__body .cwa-case-chip { font-size: 10.5px; padding: 4px 10px; margin-bottom: 10px; }
    .cwa-app-panel__body h3 { font-size: 18px; }
  }
  @media (prefers-reduced-motion: reduce) { .cwa-app-panel.is-active { animation: none; } }

  /* Full-size image viewer */
  .cwa-lightbox {
    position: fixed; inset: 0; z-index: 3000;
    display: flex; align-items: center; justify-content: center;
    padding: 32px;
    background: rgba(8, 12, 24, 0.9);
    opacity: 0; visibility: hidden;
    transition: opacity .25s ease, visibility .25s;
  }
  .cwa-lightbox.is-open { opacity: 1; visibility: visible; }
  .cwa-lightbox img {
    max-width: min(1600px, 100%); max-height: calc(100vh - 110px); max-height: calc(100dvh - 110px);
    width: auto; height: auto; border-radius: 14px; box-shadow: 0 30px 80px rgba(0,0,0,.5);
    transform: scale(.97); transition: transform .3s ease;
  }
  .cwa-lightbox.is-open img { transform: none; }
  .cwa-lightbox__cap { position: absolute; left: 0; right: 0; bottom: 22px; text-align: center; color: #E2E8F0; font-size: 14.5px; font-weight: 600; padding: 0 70px; }
  .cwa-lightbox__close {
    position: absolute; top: 20px; right: 20px; width: 44px; height: 44px; border-radius: 50%;
    border: 1px solid rgba(255,255,255,.3); background: rgba(255,255,255,.08); color: #fff; cursor: pointer;
    display: grid; place-items: center;
  }
  .cwa-lightbox__close:hover { background: #fff; color: #0B1324; }
  body.cwa-lb-open { overflow: hidden; }
  .cwa-case-cover img {
    width: 100%;
    height: auto;
    display: block;
    /* normal smooth scaling: "-webkit-optimize-contrast" made Chrome/Edge shrink these
       screenshots with a rough method, which looked blurry on desktop */
    image-rendering: auto;
  }
  .cwa-case-chip {
    display: inline-flex;
    align-items: center;
    align-self: flex-start;
    width: fit-content;
    padding: 4px 10px;
    border-radius: 999px;
    background: var(--cwa-primary-soft);
    color: var(--cwa-primary);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-bottom: 12px;
    border: 1px solid var(--cwa-primary-border);
  }
  .cwa-case-body {
    padding: 24px 22px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
  }
  .cwa-case-body h3 {
    font-size: 18.5px;
    line-height: 1.35;
    margin: 0 0 10px 0;
    color: var(--cwa-ink);
  }
  .cwa-case-body p {
    font-size: 14.2px;
    color: var(--cwa-body);
    line-height: 1.62;
    margin: 0;
  }


  /* =========================================================
     4. HOW WE APPROACH A CUSTOM BUILD (SPLIT IMAGE & LINE ACCORDION)
     ========================================================= */
  .cwa-process {
    padding: 96px 0;
    background: #FFFFFF;
  }
  .cwa-split-grid {
    display: grid;
    grid-template-columns: 0.95fr 1.05fr;
    gap: 52px;
    align-items: start;
  }
  .cwa-split-media {
    position: -webkit-sticky;
    position: sticky;
    top: 110px;
    align-self: start;
    z-index: 2;
  }
  .cwa-split-img-card {
    border-radius: 20px;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid var(--cwa-line);
    box-shadow: 0 12px 32px -10px rgba(11, 19, 36, 0.08);
  }
  .cwa-split-img-card img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
  }
  .cwa-split-content {
    min-width: 0;
  }

  /* Clean Line-Style Accordion / Toggle Format (matching screenshot) */
  .cwa-line-accordion {
    width: 100%;
    margin: 0;
    border-bottom: 1px solid var(--cwa-line);
  }
  .cwa-line-item {
    border-top: 1px solid var(--cwa-line);
    transition: background-color 0.2s ease;
  }
  .cwa-line-btn {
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
  .cwa-line-title {
    font-size: clamp(17px, 2.2vw, 20px);
    font-weight: 600;
    color: var(--cwa-ink);
    letter-spacing: -0.015em;
    line-height: 1.35;
    transition: color 0.2s ease;
  }
  .cwa-line-icon {
    width: 24px;
    height: 24px;
    min-width: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--cwa-ink);
    transition: color 0.2s ease;
    flex-shrink: 0;
  }
  .cwa-line-icon svg {
    width: 20px;
    height: 20px;
    stroke: currentColor;
    stroke-width: 1.8;
  }
  .cwa-line-icon svg line.v-line {
    transform-origin: center;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
  }
  .cwa-line-item.is-open .cwa-line-icon svg line.v-line {
    transform: scaleY(0);
    opacity: 0;
  }

  /* Blue accent for How we approach a custom build */
  .cwa-line-btn:hover .cwa-line-title,
  .cwa-line-item.is-open .cwa-line-title {
    color: var(--cwa-primary, #3B5BF5);
  }
  .cwa-line-btn:hover .cwa-line-icon,
  .cwa-line-item.is-open .cwa-line-icon {
    color: var(--cwa-primary, #3B5BF5);
  }

  .cwa-line-body {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--cwa-body);
    max-width: 860px;
    transition: max-height 0.38s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease;
    will-change: max-height, opacity;
  }
  .cwa-line-item.is-open .cwa-line-body {
    opacity: 1;
  }
  .cwa-line-inner {
    padding: 0 0 30px 0;
  }
  .cwa-line-inner p,
  .cwa-line-body p {
    margin: 0 0 12px;
  }
  .cwa-line-inner p:last-child,
  .cwa-line-body p:last-child {
    margin-bottom: 0;
  }

  @media (max-width: 960px) {
    .cwa-split-grid {
      grid-template-columns: 1fr;
      gap: 36px;
    }
    .cwa-split-media {
      position: static;
      max-width: 560px;
      margin: 0 auto;
    }
  }


  /* =========================================================
     5. TECHNOLOGY LOGOS
     ========================================================= */
  .cwa-stack {
    padding: 84px 0 96px;
    background: var(--cwa-bg-soft);
    border-top: 1px solid var(--cwa-line);
    border-bottom: 1px solid var(--cwa-line);
  }
  .cwa-logos-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 16px;
  }
  .cwa-logo-badge {
    background: #FFFFFF;
    border: 1px solid var(--cwa-line);
    border-radius: 16px;
    padding: 18px 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 10px;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(11, 19, 36, 0.03);
  }
  .cwa-logo-badge:hover {
    transform: translateY(-3px);
    border-color: rgba(59, 91, 245, 0.4);
    box-shadow: 0 8px 20px rgba(59, 91, 245, 0.12);
  }
  .cwa-logo-img-wrap {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .cwa-logo-img-wrap img, .cwa-logo-img-wrap svg {
    max-width: 40px;
    max-height: 40px;
    width: auto;
    height: auto;
    object-fit: contain;
  }
  .cwa-logo-badge span {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--cwa-ink);
    line-height: 1.25;
  }


  /* =========================================================
     6. QUESTIONS & FAQ ACCORDION
     ========================================================= */
  .cwa-faq {
    padding: 96px 0;
    background: #FFFFFF;
  }
  .cwa-faq-wrap {
    max-width: 860px;
    margin: 0 auto;
  }
  .cwa-faq-item {
    border: 1px solid var(--cwa-line);
    border-radius: 16px;
    margin-bottom: 14px;
    background: #FFFFFF;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
    overflow: hidden;
  }
  .cwa-faq-item:hover {
    border-color: rgba(59, 91, 245, 0.35);
  }
  .cwa-faq-item.is-open {
    border-color: rgba(59, 91, 245, 0.45);
    box-shadow: 0 8px 24px -10px rgba(59, 91, 245, 0.12);
  }
  .cwa-faq-btn {
    width: 100%;
    padding: 22px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    text-align: left;
    background: transparent;
    border: none;
    cursor: pointer;
    font-size: 17px;
    font-weight: 600;
    color: var(--cwa-ink);
    font-family: inherit;
    line-height: 1.45;
    transition: color 0.2s ease;
  }
  .cwa-faq-btn:hover {
    color: var(--cwa-primary);
  }
  .cwa-faq-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: var(--cwa-bg-alt);
    color: var(--cwa-ink);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: transform 0.38s cubic-bezier(0.25, 1, 0.5, 1), background 0.25s ease, color 0.25s ease;
  }
  .cwa-faq-item.is-open .cwa-faq-icon {
    transform: rotate(45deg);
    background: var(--cwa-primary);
    color: #FFFFFF;
  }
  .cwa-faq-content {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    transition: max-height 0.38s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.32s ease;
    will-change: max-height, opacity;
  }
  .cwa-faq-item.is-open .cwa-faq-content {
    opacity: 1;
  }
  .cwa-faq-inner {
    padding: 0 24px 24px 24px;
    transform: translateY(-6px);
    transition: transform 0.38s cubic-bezier(0.25, 1, 0.5, 1);
  }
  .cwa-faq-item.is-open .cwa-faq-inner {
    transform: translateY(0);
  }
  .cwa-faq-inner p {
    font-size: 15.5px;
    color: var(--cwa-body);
    line-height: 1.7;
    margin: 0;
  }
  .cwa-faq-inner a {
    color: var(--cwa-primary);
    text-decoration: underline;
    font-weight: 500;
  }


  /* =========================================================
     7. FINAL CTA BANNER
     ========================================================= */
  .cwa-cta-section {
    padding: 80px 0;
    background: #FFFFFF;
  }
  .cwa-cta-box {
    background: linear-gradient(135deg, #0B1324 0%, #161F38 100%);
    border-radius: 30px;
    padding: 70px 56px;
    color: #FFFFFF;
    position: relative;
    overflow: hidden;
    box-shadow: 0 24px 60px -16px rgba(11, 19, 36, 0.4);
    border: 1px solid rgba(255, 255, 255, 0.1);
  }
  .cwa-cta-box::before {
    content: "";
    position: absolute;
    top: -120px;
    right: -100px;
    width: 440px;
    height: 440px;
    background: radial-gradient(circle, rgba(59, 91, 245, 0.35) 0%, transparent 70%);
    pointer-events: none;
  }
  .cwa-cta-box::after {
    content: "";
    position: absolute;
    bottom: -140px;
    left: -100px;
    width: 440px;
    height: 440px;
    background: radial-gradient(circle, rgba(13, 148, 136, 0.25) 0%, transparent 70%);
    pointer-events: none;
  }
  .cwa-cta-inner {
    position: relative;
    z-index: 1;
    max-width: 820px;
    margin: 0 auto;
    text-align: center;
  }
  .cwa-cta-box h2 {
    color: #FFFFFF;
    font-size: clamp(28px, 3.8vw, 44px);
    line-height: 1.22;
    margin: 0 0 20px 0;
    font-weight: 800;
  }
  .cwa-cta-box p {
    color: #CBD5E1;
    font-size: 17.5px;
    line-height: 1.75;
    margin: 0 auto 36px auto;
    max-width: 720px;
  }
  .cwa-cta-buttons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 18px;
    flex-wrap: wrap;
    margin-bottom: 22px;
  }
  .cwa-cta-secondary-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #f3f3f3ff;
    text-decoration: none;
    font-size: 15.5px;
    font-weight: 600;
    transition: color 0.2s ease, transform 0.2s ease;
  }
  .cwa-cta-secondary-link:hover {
    color: #f6f6f7ff;
    transform: translateX(3px);
    text-decoration: underline;
  }


  /* =========================================================
     RESPONSIVE BREAKPOINTS & MOBILE OPTIMIZATIONS
     ========================================================= */
  @media (max-width: 1024px) {
    .cwa-hero-grid { grid-template-columns: 1fr; gap: 44px; }
    .cwa-build-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
    .cwa-build-card:nth-child(4), .cwa-build-card:nth-child(5) { grid-column: span 1; }
    .cwa-cases-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
    .cwa-process-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
    .cwa-logos-grid { grid-template-columns: repeat(4, 1fr); gap: 14px; }
  }

  @media (max-width: 768px) {
    .cwa-wrap { padding: 0 20px; }
    .cwa-hero { padding: 42px 0 54px; }
    .cwa-hero h1 { font-size: clamp(26px, 6.2vw, 40px); margin-bottom: 18px; }
    .cwa-hero p.cwa-lead { font-size: 16px; line-height: 1.68; margin-bottom: 26px; }
    .cwa-hero-actions { flex-direction: column; align-items: stretch; gap: 12px; }
    .cwa-hero-actions .cwa-btn-primary,
    .cwa-hero-actions .cwa-btn-outline { width: 100%; justify-content: center; text-align: center; }
    .cwa-hero-trust { flex-direction: column; align-items: flex-start; gap: 10px; padding-top: 16px; }

    .cwa-sec-head { margin-bottom: 36px; }
    .cwa-sec-head h2 { font-size: clamp(24px, 5.5vw, 32px); }
    .cwa-sec-head p { font-size: 15px; }

    .cwa-build { padding: 60px 0; }
    .cwa-build-grid { grid-template-columns: 1fr; gap: 18px; }
    .cwa-build-card { padding: 26px 22px; border-radius: 18px; }

    .cwa-cases { padding: 60px 0; }
    .cwa-cases-grid { grid-template-columns: 1fr; gap: 24px; }
    .cwa-case-card { border-radius: 20px; }
    .cwa-case-body { padding: 26px 22px; }
    .cwa-case-body h3 { font-size: 20px; }
    .cwa-case-meta { flex-direction: column; align-items: flex-start; gap: 6px; }

    .cwa-process { padding: 60px 0; }
    .cwa-process-accordion { gap: 10px; }
    .cwa-process-toggle { padding: 18px 18px; gap: 12px; }
    .cwa-process-header-left { gap: 12px; }
    .cwa-process-title { font-size: 16px; }
    .cwa-process-num { width: 32px; height: 32px; font-size: 13px; }
    .cwa-process-icon { width: 28px; height: 28px; }
    .cwa-process-body { padding: 0 18px 20px 18px; }
    .cwa-process-body p { font-size: 14.5px; }

    .cwa-stack { padding: 60px 0; }
    .cwa-logos-grid { grid-template-columns: repeat(3, 1fr); gap: 12px; }

    .cwa-faq { padding: 60px 0; }
    .cwa-faq-btn { font-size: 16px; padding: 18px 20px; }
    .cwa-faq-item.is-open .cwa-faq-content { padding: 0 20px 20px 20px; }

    .cwa-cta-section { padding: 48px 0; }
    .cwa-cta-box { padding: 44px 26px; border-radius: 24px; }
    .cwa-cta-box h2 { font-size: clamp(24px, 5.5vw, 34px); margin-bottom: 16px; }
    .cwa-cta-box p { font-size: 15.5px; line-height: 1.68; margin-bottom: 28px; }
    .cwa-cta-buttons { flex-direction: column; width: 100%; }
    .cwa-cta-buttons .cwa-btn-primary { width: 100%; text-align: center; }
  }

  @media (max-width: 480px) {
    .cwa-wrap { padding: 0 16px; }
    .cwa-hero { padding: 34px 0 44px; }
    .cwa-eyebrow { font-size: 11px; padding: 5px 12px; line-height: 1.4; white-space: normal; }
    .cwa-hero h1 { font-size: 25px; line-height: 1.25; }
    .cwa-hero p.cwa-lead { font-size: 14.8px; line-height: 1.62; }

    .cwa-console { border-radius: 16px; margin-top: 10px; }
    .cwa-console-bar { padding: 10px 14px; }
    .cwa-console-title { font-size: 11px; max-width: 170px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cwa-console-body { padding: 16px 14px; }
    .cwa-console-metric-row { grid-template-columns: 1fr; gap: 8px; }
    .cwa-console-metric { padding: 10px 12px; }
    .cwa-console-metric-value { font-size: 18px; }
    .cwa-console-feed { padding: 10px 12px; gap: 8px; }
    .cwa-console-feed-item { font-size: 11.5px; flex-wrap: wrap; gap: 6px; }

    .cwa-build-card { padding: 22px 18px; }
    .cwa-build-card h3 { font-size: 18px; }
    .cwa-build-card p { font-size: 14.2px; }
    .cwa-build-pill { font-size: 11px; padding: 3px 8px; }

    .cwa-case-body { padding: 20px 18px; }
    .cwa-case-chip { font-size: 10.5px; padding: 4px 10px; margin-bottom: 10px; }
    .cwa-case-body h3 { font-size: 18px; }
    .cwa-case-body p { font-size: 14.2px; }
    .cwa-case-meta { font-size: 12px; }

    .cwa-process-card { padding: 22px 18px; }
    .cwa-process-card h3 { font-size: 17px; }
    .cwa-process-card p { font-size: 13.8px; }

    .cwa-logos-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
    .cwa-logo-badge { padding: 12px 8px; gap: 6px; border-radius: 12px; }
    .cwa-logo-img-wrap { width: 34px; height: 34px; }
    .cwa-logo-img-wrap img, .cwa-logo-img-wrap svg { max-width: 28px; max-height: 28px; }
    .cwa-logo-badge span { font-size: 11px; }

    .cwa-faq-btn { font-size: 15px; padding: 16px 18px; gap: 12px; }
    .cwa-faq-icon { width: 26px; height: 26px; }
    .cwa-faq-icon svg { width: 12px; height: 12px; }
    .cwa-faq-inner { padding: 0 18px 18px 18px; }
    .cwa-faq-inner p { font-size: 14px; line-height: 1.65; }

    .cwa-cta-box { padding: 34px 18px; border-radius: 20px; }
    .cwa-cta-box h2 { font-size: 23px; }
    .cwa-cta-box p { font-size: 14.2px; }
    .cwa-cta-secondary-link { font-size: 13.8px; }
  }

  /* =========================================================
     DESIGN REFRESH (motion, depth and colour; content unchanged)
     ========================================================= */
  :root { --cwa-grad: linear-gradient(135deg, #3B5BF5 0%, #6D4AFF 55%, #0EA5E9 100%); }
  .cwa-sec-head h2 { letter-spacing: -0.035em; }
  .cwa-rv { opacity: 0; transform: translateY(24px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1); transition-delay: var(--rv-d, 0ms); }
  .cwa-rv.is-in { opacity: 1; transform: none; }

  /* ---------- Hero ---------- */
  .cwa-hero { position: relative; isolation: isolate; overflow: hidden; }
  .cwa-hero::before, .cwa-hero::after { content: ""; position: absolute; z-index: -1; border-radius: 50%; filter: blur(80px); pointer-events: none; }
  .cwa-hero::before { width: 560px; height: 560px; left: -200px; top: -220px; background: rgba(99, 102, 241, .24); animation: cwa-drift 18s ease-in-out infinite alternate; }
  .cwa-hero::after { width: 520px; height: 520px; right: -160px; bottom: -240px; background: rgba(14, 165, 233, .2); animation: cwa-drift 22s ease-in-out infinite alternate-reverse; }
  @keyframes cwa-drift { to { transform: translate(70px, 50px) scale(1.12); } }
  .cwa-hero h1 { letter-spacing: -0.04em; }
  .cwa-hero .cwa-gradient-text {
    background: linear-gradient(90deg, #3B5BF5, #7C3AED, #0EA5E9, #3B5BF5);
    background-size: 300% 100%;
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
    animation: cwa-shine 8s linear infinite;
  }
  @keyframes cwa-shine { to { background-position: -300% 0; } }
  .cwa-btn-primary { position: relative; overflow: hidden; background: var(--cwa-grad); }
  .cwa-btn-primary::after {
    content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: skewX(-20deg); transition: left .7s ease;
  }
  .cwa-btn-primary:hover { background: var(--cwa-grad); }
  .cwa-btn-primary:hover::after { left: 120%; }

  /* the live console floats and glows */
  .cwa-console { position: relative; animation: cwa-float 7s ease-in-out infinite; box-shadow: 0 50px 90px -40px rgba(59, 91, 245, .7), 0 0 0 1px rgba(255,255,255,.06); }
  .cwa-console::before { /* tilted colour block behind it */
    content: ""; position: absolute; z-index: -1; inset: 26px -22px -26px 26px; border-radius: 24px;
    background: var(--cwa-grad); opacity: .2; transform: rotate(3deg);
  }
  @keyframes cwa-float { 50% { transform: translateY(-12px); } }
  .cwa-console-feed-item { animation: cwa-feed 8s ease-in-out infinite; }
  .cwa-console-feed-item:nth-child(2) { animation-delay: 2s; }
  .cwa-console-feed-item:nth-child(3) { animation-delay: 4s; }
  .cwa-console-feed-item:nth-child(4) { animation-delay: 6s; }
  @keyframes cwa-feed { 0%, 18%, 100% { background-color: transparent; } 6% { background-color: rgba(129, 140, 248, .14); } }
  .cwa-console-metric-value { animation: cwa-glow 3s ease-in-out infinite; }
  @keyframes cwa-glow { 50% { text-shadow: 0 0 12px currentColor; } }
  .cwa-hero-trust-item svg { color: #22C55E; }

  /* ---------- What we build: numbered cards ---------- */
  .cwa-build-grid { counter-reset: cwa-build; }
  .cwa-build-card { overflow: hidden; isolation: isolate; border-radius: 24px; transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
  .cwa-build-card::before { content: ""; position: absolute; left: 0; top: 0; height: 4px; width: 0; background: var(--cwa-grad); transition: width .45s ease; }
  .cwa-build-card::after {
    counter-increment: cwa-build; content: counter(cwa-build, decimal-leading-zero);
    position: absolute; right: 24px; top: 20px; font-size: 52px; font-weight: 800; line-height: 1; letter-spacing: -0.05em;
    color: transparent; -webkit-text-stroke: 1.2px #E2E8F0; transition: -webkit-text-stroke-color .3s ease;
  }
  .cwa-build-card:hover { transform: translateY(-6px); border-color: transparent; box-shadow: 0 30px 56px -30px rgba(59, 91, 245, .45); }
  .cwa-build-card:hover::before { width: 100%; }
  .cwa-build-card:hover::after { -webkit-text-stroke-color: #C7D2FE; }
  .cwa-build-icon { width: 56px; height: 56px; border-radius: 16px; transition: background .3s ease, color .3s ease, transform .3s ease; }
  .cwa-build-card:hover .cwa-build-icon { background: var(--cwa-grad); color: #fff; transform: rotate(-8deg); }
  .cwa-build-card h3 { padding-right: 64px; }
  .cwa-build-pill { border-radius: 999px; padding: 5px 11px; transition: background .25s ease, color .25s ease; }
  .cwa-build-card:hover .cwa-build-pill { background: var(--cwa-primary-soft); color: var(--cwa-primary); }

  /* ---------- Testimonial ---------- */
  .cwa-testimonial-card { position: relative; overflow: hidden; isolation: isolate; border-radius: 28px; border-color: transparent; box-shadow: 0 30px 70px -40px rgba(11, 19, 36, .4); }
  .cwa-testimonial-card::before { content: ""; position: absolute; left: 0; top: 0; right: 0; height: 5px; background: linear-gradient(90deg, #3B5BF5, #6D4AFF, #0EA5E9); }
  .cwa-testimonial-card::after { content: "\201C"; position: absolute; z-index: -1; right: 30px; bottom: -70px; font-family: Georgia, serif; font-size: 260px; line-height: 1; color: rgba(59, 91, 245, .06); }
  .cwa-testimonial-avatar { border: 0; box-shadow: 0 6px 18px rgba(11, 19, 36, 0.12); }

  /* ---------- Applications we've built ---------- */
  .cwa-app-tab { transition: background .25s ease, border-color .25s ease, box-shadow .25s ease, transform .25s ease; }
  .cwa-app-tab:hover { transform: translateX(3px); }

  /* ---------- How we approach a custom build: dark navy ---------- */
  .cwa-process { background: #0B1324; position: relative; overflow-x: clip; isolation: isolate; }
  .cwa-process::before {
    content: ""; position: absolute; z-index: -1; inset: 0; pointer-events: none;
    background:
      radial-gradient(circle at 10% 10%, rgba(79,70,229,.42), transparent 38%),
      radial-gradient(circle at 90% 90%, rgba(14,165,233,.24), transparent 40%),
      radial-gradient(rgba(255,255,255,.06) 1px, transparent 1.2px) 0 0 / 26px 26px;
  }
  .cwa-process .cwa-sec-head h2 { color: #FFFFFF; }
  .cwa-process .cwa-sec-head p { color: rgba(255,255,255,.72); }
  .cwa-process .cwa-split-img-card { border-color: rgba(255,255,255,.12); box-shadow: 0 40px 80px -30px rgba(0,0,0,.7); }
  .cwa-process .cwa-line-accordion { border-bottom-color: rgba(255,255,255,.12); counter-reset: cwa-line; }
  .cwa-process .cwa-line-item { position: relative; border-top-color: rgba(255,255,255,.12); }
  .cwa-process .cwa-line-item::before { content: ""; position: absolute; left: -18px; top: 18px; bottom: 18px; width: 3px; border-radius: 3px; background: var(--cwa-grad); transform: scaleY(0); transition: transform .35s ease; }
  .cwa-process .cwa-line-item.is-open::before { transform: scaleY(1); }
  .cwa-process .cwa-line-title { display: flex; align-items: center; gap: 12px; color: #FFFFFF; }
  .cwa-process .cwa-line-title::before {
    counter-increment: cwa-line; content: counter(cwa-line, decimal-leading-zero);
    flex-shrink: 0; font-size: 13px; font-weight: 700; padding: 3px 9px; border-radius: 6px;
    background: rgba(129, 140, 248, .16); color: #A5B4FC; transition: background .3s ease, color .3s ease;
  }
  .cwa-process .cwa-line-item.is-open .cwa-line-title::before { background: var(--cwa-grad); color: #fff; }
  .cwa-process .cwa-line-icon { color: rgba(255,255,255,.8); }
  .cwa-process .cwa-line-btn:hover .cwa-line-title,
  .cwa-process .cwa-line-item.is-open .cwa-line-title,
  .cwa-process .cwa-line-btn:hover .cwa-line-icon,
  .cwa-process .cwa-line-item.is-open .cwa-line-icon { color: #A5B4FC; }
  .cwa-process .cwa-line-body, .cwa-process .cwa-line-body p, .cwa-process .cwa-line-inner p { color: rgba(255,255,255,.72); }
  .cwa-process .cwa-line-inner { padding-left: 48px; }

  /* ---------- Technologies: endless scrolling ribbon (script adds .is-marquee) ---------- */
  .cwa-logos-grid.is-marquee {
    display: block; position: relative; overflow: hidden; padding: 6px 0;
    -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
            mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
  }
  .cwa-marquee-row { display: flex; gap: 14px; width: max-content; animation: cwa-marquee var(--cwa-mq, 40s) linear infinite; }
  .cwa-marquee-row + .cwa-marquee-row { margin-top: 14px; animation-direction: reverse; }
  .cwa-logos-grid.is-marquee:hover .cwa-marquee-row { animation-play-state: paused; }
  .cwa-logos-grid.is-marquee .cwa-logo-badge { flex: 0 0 auto; width: 150px; }
  @keyframes cwa-marquee { to { transform: translateX(-50%); } }

  /* ---------- FAQ ---------- */
  .cwa-faq-item { transition: border-color .25s ease, box-shadow .25s ease; }
  .cwa-faq-item.is-open { box-shadow: 0 20px 44px -26px rgba(59, 91, 245, .4); }
  .cwa-faq-item.is-open .cwa-faq-icon { background: var(--cwa-grad); color: #fff; border-color: transparent; }

  /* ---------- CTA ---------- */
  .cwa-cta-box { isolation: isolate; }
  .cwa-cta-box::before { animation: cwa-drift 14s ease-in-out infinite alternate; }
  .cwa-cta-box::after { animation: cwa-drift 18s ease-in-out infinite alternate-reverse; }
  .cwa-cta-box .cwa-btn-primary { animation: cwa-pulse 2.8s ease-in-out infinite; }
  @keyframes cwa-pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(129, 140, 248, .5); } 50% { box-shadow: 0 0 0 12px rgba(129, 140, 248, 0); } }

  /* ---------- responsive ---------- */
  @media (max-width: 768px) {
    .cwa-build-card:hover, .cwa-app-tab:hover { transform: none; }
    .cwa-console::before { inset: 14px -8px -14px 12px; }
    /* console stats side by side so the box stays short */
    .cwa-console-metric-row { display: grid !important; grid-template-columns: repeat(3, minmax(0, 1fr)) !important; gap: 8px !important; }
    .cwa-console-metric { padding: 10px 10px !important; min-width: 0; }
    .cwa-console-metric-label { font-size: 9.5px !important; line-height: 1.3; white-space: normal; }
    .cwa-console-metric-value { font-size: 15px !important; }
    /* what we build: compact cards, icon beside the title */
    .cwa-build-grid { gap: 12px !important; }
    .cwa-build-card { display: grid !important; grid-template-columns: 46px minmax(0, 1fr); column-gap: 14px; align-items: center; padding: 20px 18px !important; border-radius: 18px; }
    .cwa-build-icon { width: 46px; height: 46px; border-radius: 13px; margin: 0 !important; }
    .cwa-build-card h3 { margin: 0 !important; font-size: 18px; padding-right: 40px; }
    .cwa-build-card p, .cwa-build-tags { grid-column: 1 / -1; }
    .cwa-build-card p { margin: 12px 0 14px !important; }
    .cwa-build-card::after { font-size: 30px; right: 16px; top: 26px; }
    .cwa-process .cwa-line-item::before { left: -10px; }
    .cwa-process .cwa-line-inner { padding-left: 0; }
    .cwa-logos-grid.is-marquee .cwa-logo-badge { width: 118px; }
    .cwa-marquee-row { gap: 10px; }
    .cwa-marquee-row + .cwa-marquee-row { margin-top: 10px; }
  }
  @media (prefers-reduced-motion: reduce) {
    .cwa-page *, .cwa-page *::before, .cwa-page *::after { animation: none !important; transition: none !important; }
    .cwa-rv { opacity: 1; transform: none; }
  }
</style>

<div class="cwa-page">

  <!-- =========================================================
       1. HERO SECTION
       ========================================================= -->
  <section class="cwa-hero">
    <div class="cwa-wrap">

      <!-- Breadcrumbs -->
      <nav class="cwa-crumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span class="sep">/</span>
        <a href="<?php echo esc_url(home_url('/services/')); ?>">Services</a>
        <span class="sep">/</span>
        <span>Custom Web Apps</span>
      </nav>

      <div class="cwa-hero-grid">
        <div>
          <!-- <div class="cwa-eyebrow">
            <span class="pulse-dot"></span>
            Custom Web Apps &middot; Kozhikode, Kerala
          </div> -->

          <h1>Custom web application development in Kerala for <span class="cwa-gradient-text">portals, dashboards and booking systems</span></h1>

          <p class="cwa-lead">
            When a business outgrows spreadsheets and WhatsApp groups, it usually needs a web application: a private system your staff, students or customers log into to get work done. Digibeat builds these in Kozhikode on Laravel and React. Before we design a single screen, we sit with the people who’ll use the system and map how work moves today, including the workarounds.
          </p>

          <div class="cwa-hero-actions">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="cwa-btn-primary">
              Discuss your project &rarr;
            </a>
            <a href="https://wa.me/919526157470" target="_blank" rel="noopener noreferrer" class="cwa-btn-outline">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:#25D366;"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
              WhatsApp Us
            </a>
          </div>

          <div class="cwa-hero-trust">
            <div class="cwa-hero-trust-item">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
              <span>Laravel + React Architecture</span>
            </div>
            <div class="cwa-hero-trust-item">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
              <span>Staging link every week</span>
            </div>
            <div class="cwa-hero-trust-item">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
              <span>100% Code Ownership</span>
            </div>
          </div>
        </div>

        <!-- Hero Interactive Console Graphic -->
        <div class="cwa-console">
          <div class="cwa-console-bar">
            <div class="cwa-console-dots">
              <span></span><span></span><span></span>
            </div>
            <div class="cwa-console-title">digibeat-app-cluster // v2.4</div>
            <span style="font-size:11px;color:#10B981;font-family:monospace;">LIVE</span>
          </div>
          <div class="cwa-console-body">
            <div class="cwa-console-metric-row">
              <div class="cwa-console-metric">
                <div class="cwa-console-metric-label">Uptime</div>
                <div class="cwa-console-metric-value" style="color:#34D399;">99.98%</div>
              </div>
              <div class="cwa-console-metric">
                <div class="cwa-console-metric-label">Avg Query</div>
                <div class="cwa-console-metric-value" style="color:#60A5FA;">18ms</div>
              </div>
              <div class="cwa-console-metric">
                <div class="cwa-console-metric-label">Daily Backup</div>
                <div class="cwa-console-metric-value" style="color:#FBBF24;">Active</div>
              </div>
            </div>

            <div class="cwa-console-feed">
              <div class="cwa-console-feed-item">
                <span>Admission Portal &middot; SNIMS Nursing</span>
                <span class="cwa-console-feed-tag cwa-tag-green">Verified</span>
              </div>
              <div class="cwa-console-feed-item">
                <span>Reception Queue &middot; Appointments</span>
                <span class="cwa-console-feed-tag cwa-tag-blue">142 Slotted</span>
              </div>
              <div class="cwa-console-feed-item">
                <span>RCFI ERP &middot; Donations Disbursed</span>
                <span class="cwa-console-feed-tag cwa-tag-purple">Synced</span>
              </div>
              <div class="cwa-console-feed-item">
                <span>Hospital Careers &middot; HR Candidate Pipeline</span>
                <span class="cwa-console-feed-tag cwa-tag-green">Encrypted</span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- =========================================================
       2. WHAT WE BUILD
       ========================================================= -->
  <section class="cwa-build">
    <div class="cwa-wrap">
      <div class="cwa-sec-head">
        <h2>What we build</h2>
        <p>Purpose-engineered private systems that replace disjointed spreadsheets and repetitive manual coordination with streamlined digital workflows.</p>
      </div>

      <div class="cwa-build-grid">
        <!-- 1. Portals -->
        <div class="cwa-build-card">
          <div class="cwa-build-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
          </div>
          <h3>Portals</h3>
          <p>Patient, student, member or dealer portals with logins and role-based access, so each person sees only what they need, such as a patient’s lab reports or a dealer’s orders.</p>
          <div class="cwa-build-tags">
            <span class="cwa-build-pill">Patient Portals</span>
            <span class="cwa-build-pill">Student Admissions</span>
            <span class="cwa-build-pill">Dealer Logins</span>
            <span class="cwa-build-pill">Role Security</span>
          </div>
        </div>

        <!-- 2. Dashboards -->
        <div class="cwa-build-card">
          <div class="cwa-build-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
          </div>
          <h3>Dashboards</h3>
          <p>One screen showing the numbers your management checks every morning, updated automatically, so nobody has to pull them together by hand.</p>
          <div class="cwa-build-tags">
            <span class="cwa-build-pill">Management KPIs</span>
            <span class="cwa-build-pill">Real-time Telemetry</span>
            <span class="cwa-build-pill">Automated Reports</span>
          </div>
        </div>

        <!-- 3. CRMs and lead trackers -->
        <div class="cwa-build-card">
          <div class="cwa-build-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <h3>CRMs and lead trackers</h3>
          <p>Simple systems for tracking enquiries, follow-ups and sales, built around the steps your team already follows.</p>
          <div class="cwa-build-tags">
            <span class="cwa-build-pill">Pipeline Stages</span>
            <span class="cwa-build-pill">WhatsApp Follow-ups</span>
            <span class="cwa-build-pill">Sales Conversion</span>
          </div>
        </div>

        <!-- 4. Booking and appointment systems -->
        <div class="cwa-build-card">
          <div class="cwa-build-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
          </div>
          <h3>Booking and appointment systems</h3>
          <p>Slots, confirmations, WhatsApp or SMS reminders, and an admin view for your front desk.</p>
          <div class="cwa-build-tags">
            <span class="cwa-build-pill">Time Slot Availability</span>
            <span class="cwa-build-pill">SMS/WhatsApp Reminders</span>
            <span class="cwa-build-pill">Front-Desk View</span>
          </div>
        </div>

        <!-- 5. Business management tools -->
        <div class="cwa-build-card">
          <div class="cwa-build-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" x2="12" y1="22.08" y2="12"/></svg>
          </div>
          <h3>Business management tools</h3>
          <p>Inventory, staff rosters, approvals and reporting, replacing the spreadsheets that only one person understands.</p>
          <div class="cwa-build-tags">
            <span class="cwa-build-pill">Inventory Tracking</span>
            <span class="cwa-build-pill">Staff Rostering</span>
            <span class="cwa-build-pill">Approval Hierarchies</span>
            <span class="cwa-build-pill">Audit Trails</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       RCFI TESTIMONIAL CARD
       ========================================================= -->
  <section class="cwa-testimonial-section">
    <div class="cwa-wrap">
      <div class="cwa-testimonial-card-wrap">
        
        <div class="cwa-testimonial-card">
          <!-- Top Row: Stars + Quote Glyph -->
          <div class="cwa-testimonial-card-header">
            <div class="cwa-stars" aria-label="5 out of 5 stars">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
              <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
              <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
              <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
              <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            </div>
            <!-- Testimonial Quote Symbol (Preserved) -->
            <svg class="cwa-testimonial-quote-icon" width="46" height="34" viewBox="0 0 52 38" fill="currentColor">
              <path d="M0 38V23.267C0 16.956 1.822 11.6 5.467 7.2 9.111 2.8 14.4.267 21.333 0l2.134 4.267C18.311 5.333 14.711 7.511 12.4 10.8c-2.311 3.289-3.289 6.978-2.933 11.067H20V38H0zm28 0V23.267c0-6.311 1.822-11.667 5.467-16.067C37.111 2.8 42.4.267 49.333 0l2.134 4.267c-5.156 1.066-8.756 3.244-11.067 6.533-2.311 3.289-3.289 6.978-2.933 11.067H48V38H28z"/>
            </svg>
          </div>

          <!-- Bold Heading -->
          

          <!-- Review Body Paragraphs -->
          <div class="cwa-testimonial-card-body">
            <p>Our experience working with DigiBeats for the development and implementation of the Management Information System (MIS) for our organization has been extremely positive and satisfactory.</p>
            <p>As an organization managing multiple projects, programmes, beneficiaries, and operational activities, we required a comprehensive, reliable, and user-friendly MIS solution. DigiBeats has played an important role in streamlining our organizational processes through its customized MIS solutions.</p>
            <p>The team has developed and delivered various modules tailored to our specific organizational requirements, helping us improve project management, data management, monitoring, reporting, and overall operational efficiency. Their ability to understand our complex workflows and translate them into practical digital solutions has been particularly impressive.</p>
            <p>One of the most appreciable aspects of DigiBeats is their professional approach, technical expertise, commitment, and willingness to understand our requirements in detail. The team has been responsive to our feedback and consistently worked towards improving the system to meet our evolving organizational needs.</p>
            <p>Their solutions have significantly enhanced our ability to manage information, monitor project progress, maintain accurate records, and make informed decisions. We particularly appreciate their attention to detail, timely support, and dedication to delivering quality solutions.</p>
            <p>We highly recommend DigiBeats to organizations looking for reliable, customized software development, MIS solutions, and digital transformation services. We look forward to continuing our association with them.</p>
          </div>

          <!-- Divider -->
          <div class="cwa-testimonial-card-divider"></div>

          <!-- Author Block: Larger Avatar + Details + Link -->
          <div class="cwa-testimonial-card-author">
            <img
              class="cwa-testimonial-avatar"
              src="<?php echo esc_url(get_template_directory_uri() . '/assets/testimonials/swadeque.webp'); ?>"
              alt="Swadeque EK, COO, RCFI India"
              width="86"
              height="86"
              loading="lazy"
            >
            <div class="cwa-testimonial-author-details">
              <strong>Swadeque EK</strong>
              <span>Chief Operating Officer (COO),</span>
              <!-- <a href="https://rcfi.in" target="_blank" rel="noopener" class="cwa-testimonial-site-link"> -->
                <span>RCFI India</span>
                <!-- <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg> -->
              </a>
            </div>
          </div>

        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       3. APPLICATIONS WE’VE BUILT (CARDS WITH COVERS)
       ========================================================= -->
  <section class="cwa-cases">
    <div class="cwa-wrap">
      <div class="cwa-sec-head">
        <h2>Applications we’ve built</h2>
        <p>A look at recent custom portals, operational dashboards and ERP systems engineered for real-world business environments in Kerala.</p>
      </div>

      <!-- Application switcher: pick an app on the left, see it large on the right -->
      <div class="cwa-apps" id="cwaApps">
        <div class="cwa-apps__nav" role="tablist" aria-label="Applications we've built">
          <button type="button" class="cwa-app-tab is-active" role="tab" id="cwa-app-tab-0" aria-controls="cwa-app-panel-0" aria-selected="true" tabindex="0">
            <span class="cwa-app-tab__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/></svg></span>
            <span class="cwa-app-tab__text"><b>NGO and charity ERPs</b><small>Non-Profit &middot; Charity &amp; NGO ERP</small></span>
          </button>
          <button type="button" class="cwa-app-tab" role="tab" id="cwa-app-tab-1" aria-controls="cwa-app-panel-1" aria-selected="false" tabindex="-1">
            <span class="cwa-app-tab__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></span>
            <span class="cwa-app-tab__text"><b>Institution management ERPs</b><small>Education &middot; Group Campus ERP</small></span>
          </button>
          <button type="button" class="cwa-app-tab" role="tab" id="cwa-app-tab-2" aria-controls="cwa-app-panel-2" aria-selected="false" tabindex="-1">
            <span class="cwa-app-tab__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4M16 2v4"/><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M3 10h18M9 16l2 2 4-4"/></svg></span>
            <span class="cwa-app-tab__text"><b>Hospital booking and front desk systems</b><small>Healthcare &middot; Booking &amp; Front Desk</small></span>
          </button>
          <button type="button" class="cwa-app-tab" role="tab" id="cwa-app-tab-3" aria-controls="cwa-app-panel-3" aria-selected="false" tabindex="-1">
            <span class="cwa-app-tab__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></span>
            <span class="cwa-app-tab__text"><b>Career portals</b><small>HR &amp; Recruitment &middot; Careers Portal</small></span>
          </button>
          <button type="button" class="cwa-app-tab" role="tab" id="cwa-app-tab-4" aria-controls="cwa-app-panel-4" aria-selected="false" tabindex="-1">
            <span class="cwa-app-tab__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg></span>
            <span class="cwa-app-tab__text"><b>Client file management for accounting firms</b><small>Finance &amp; Corporate &middot; Client File Portal</small></span>
          </button>
          <button type="button" class="cwa-app-tab" role="tab" id="cwa-app-tab-5" aria-controls="cwa-app-panel-5" aria-selected="false" tabindex="-1">
            <span class="cwa-app-tab__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            <span class="cwa-app-tab__text"><b>Matrimonial and membership portals</b><small>Community &middot; Matrimonial &amp; Membership</small></span>
          </button>
        </div>
        <div class="cwa-apps__stage">
          <div class="cwa-app-panel is-active" role="tabpanel" id="cwa-app-panel-0" aria-labelledby="cwa-app-tab-0">
            <div class="cwa-app-panel__media cwa-case-cover">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/rcfi.webp'); ?>" alt="NGO and charity ERPs" loading="eager">
            </div>
            <div class="cwa-app-panel__body">
              <span class="cwa-case-chip">Non-Profit &middot; Charity &amp; NGO ERP</span>
              <h3>NGO and charity ERPs</h3>
              <p>Beneficiary records, projects, funds, staff and donor reports in one system, replacing the spreadsheets that only one person in the office understands. Donor reports come straight from the data your team already enters.</p>
            </div>
          </div>
          <div class="cwa-app-panel" role="tabpanel" id="cwa-app-panel-1" aria-labelledby="cwa-app-tab-1" hidden>
            <div class="cwa-app-panel__media cwa-case-cover">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/awis.webp'); ?>" alt="Institution management ERPs" loading="lazy">
            </div>
            <div class="cwa-app-panel__body">
              <span class="cwa-case-chip">Education &middot; Group Campus ERP</span>
              <h3>Institution management ERPs</h3>
              <p>One system for a group of schools or colleges. Each institution has its own dashboard for students, applications, exams, hall tickets, desk slips, results and book orders, and the head office sees all of them from one admin login. Role-based logins mean each person sees only what they need.</p>
            </div>
          </div>
          <div class="cwa-app-panel" role="tabpanel" id="cwa-app-panel-2" aria-labelledby="cwa-app-tab-2" hidden>
            <div class="cwa-app-panel__media cwa-case-cover">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/snims-appointment.webp'); ?>" alt="Hospital booking and front desk systems" loading="lazy">
            </div>
            <div class="cwa-app-panel__body">
              <span class="cwa-case-chip">Healthcare &middot; Booking &amp; Front Desk</span>
              <h3>Hospital booking and front desk systems</h3>
              <p>Patients book appointments and health check-up packages, send enquiries and leave feedback online. Your front desk sees every request in one dashboard and confirms it, with WhatsApp or SMS updates to the patient.</p>
            </div>
          </div>
          <div class="cwa-app-panel" role="tabpanel" id="cwa-app-panel-3" aria-labelledby="cwa-app-tab-3" hidden>
            <div class="cwa-app-panel__media cwa-case-cover">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/snims-carrers.webp'); ?>" alt="Career portals" loading="lazy">
            </div>
            <div class="cwa-app-panel__body">
              <span class="cwa-case-chip">HR &amp; Recruitment &middot; Careers Portal</span>
              <h3>Career portals</h3>
              <p>Publish openings for each department or institution, collect applications and CVs online, and shortlist candidates from one dashboard instead of an inbox full of attachments.</p>
            </div>
          </div>
          <div class="cwa-app-panel" role="tabpanel" id="cwa-app-panel-4" aria-labelledby="cwa-app-tab-4" hidden>
            <div class="cwa-app-panel__media cwa-case-cover">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/proffesional.webp'); ?>" alt="Client file management for accounting firms" loading="lazy">
            </div>
            <div class="cwa-app-panel__body">
              <span class="cwa-case-chip">Finance &amp; Corporate &middot; Client File Portal</span>
              <h3>Client file management for accounting firms</h3>
              <p>Your clients send bills and documents to one place instead of over WhatsApp and email. Your team can see what has arrived and what’s still pending for each client.</p>
            </div>
          </div>
          <div class="cwa-app-panel" role="tabpanel" id="cwa-app-panel-5" aria-labelledby="cwa-app-tab-5" hidden>
            <div class="cwa-app-panel__media cwa-case-cover">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/ys.webp'); ?>" alt="Matrimonial and membership portals" loading="lazy">
            </div>
            <div class="cwa-app-panel__body">
              <span class="cwa-case-chip">Community &middot; Matrimonial &amp; Membership</span>
              <h3>Matrimonial and membership portals</h3>
              <p>Bride and groom profiles, separate logins for agents, and a profile link you can share on WhatsApp in one tap.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    
  </section>
  <!-- =========================================================
       4. HOW WE APPROACH A CUSTOM BUILD (COLLAPSE TOGGLE)
       ========================================================= -->
  <section class="cwa-process">
    <div class="cwa-wrap">
      <div class="cwa-sec-head">
        <h2>How we approach a custom build</h2>
        <p>No bloated discovery phases or disconnected code drops. We build iteratively, side-by-side with your actual team members.</p>
      </div>

      <div class="cwa-split-grid">
        <div class="cwa-split-media">
          <div class="cwa-split-img-card">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/ys-profile.webp'); ?>" alt="How we approach custom software builds" width="600" height="500" loading="lazy">
          </div>
        </div>

        <div class="cwa-split-content">
          <div class="cwa-line-accordion">
            <!-- 1 -->
            <div class="cwa-line-item is-open">
              <button type="button" class="cwa-line-btn" aria-expanded="true">
                <span class="cwa-line-title">We map your current process first</span>
                <span class="cwa-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="cwa-line-body">
                <div class="cwa-line-inner">
                  <p>We sit with the people who’ll use the system and write down how work moves today, including the workarounds. Most of the requirements come from that conversation.</p>
                </div>
              </div>
            </div>

            <!-- 2 -->
            <div class="cwa-line-item">
              <button type="button" class="cwa-line-btn" aria-expanded="false">
                <span class="cwa-line-title">We build the smallest useful version first</span>
                <span class="cwa-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="cwa-line-body">
                <div class="cwa-line-inner">
                  <p>A first version that handles the core job goes live early, usually within 4 weeks. Features get added once people are using it and we can see what they need.</p>
                </div>
              </div>
            </div>

            <!-- 3 -->
            <div class="cwa-line-item">
              <button type="button" class="cwa-line-btn" aria-expanded="false">
                <span class="cwa-line-title">You see progress every week</span>
                <span class="cwa-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="cwa-line-body">
                <div class="cwa-line-inner">
                  <p>You get a staging link to try the system as it’s built, and a short update every week on WhatsApp or email, so nothing comes as a surprise.</p>
                </div>
              </div>
            </div>

            <!-- 4 -->
            <div class="cwa-line-item">
              <button type="button" class="cwa-line-btn" aria-expanded="false">
                <span class="cwa-line-title">You own the code</span>
                <span class="cwa-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="cwa-line-body">
                <div class="cwa-line-inner">
                  <p>The source code and database are yours, hosted in your own account. We document the system so another developer could take it over if needed.</p>
                </div>
              </div>
            </div>

            <!-- 5 -->
            <div class="cwa-line-item">
              <button type="button" class="cwa-line-btn" aria-expanded="false">
                <span class="cwa-line-title">Your data is protected</span>
                <span class="cwa-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="cwa-line-body">
                <div class="cwa-line-inner">
                  <p>Every user gets their own login with access limited to their role. Passwords are encrypted, the system runs on HTTPS and we back up the database every day.</p>
                </div>
              </div>
            </div>

            <!-- 6 -->
            <div class="cwa-line-item">
              <button type="button" class="cwa-line-btn" aria-expanded="false">
                <span class="cwa-line-title">We stay on after launch</span>
                <span class="cwa-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="cwa-line-body">
                <div class="cwa-line-inner">
                  <p>Once the system is live, we fix bugs, update the software and add features under a support plan, at a monthly fee agreed before launch.</p>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       5. TECHNOLOGY STACK LOGOS
       ========================================================= -->
  <section class="cwa-stack">
    <div class="cwa-wrap">
      <div class="cwa-sec-head">
        <h2>Technologies, Frameworks &amp; Integrations</h2>
        <p>Battle-tested, modern web technologies engineered for speed, long-term stability and effortless maintenance.</p>
      </div>

      <div class="cwa-logos-grid">
        <?php
        $tech_stack = [
            ['name' => 'PHP',                       'file' => 'php.svg'],
            ['name' => 'Laravel',                   'file' => 'laravel.svg'],
            ['name' => 'Node.js',                   'file' => 'nodejs.svg'],
            ['name' => 'React',                     'file' => 'react.svg'],
            ['name' => 'TypeScript',                'file' => 'typescript.svg'],
            ['name' => 'Next.js',                   'file' => 'nextjs.svg'],
            ['name' => 'Tailwind CSS',              'file' => 'tailwindcss.svg'],
            ['name' => 'MySQL',                     'file' => 'mysql.svg'],
            ['name' => 'PostgreSQL',                'file' => 'postgreSQL.png'],
            ['name' => 'REST APIs',                 'file' => 'rest-api.svg'],
            ['name' => 'Razorpay / Payments',       'file' => 'razorpay.png'],
            ['name' => 'WhatsApp Business API',     'file' => 'whatsapp.svg'],
            ['name' => 'SMS Gateways',              'file' => 'sms-gateway.svg'],
            ['name' => 'Tally / Zoho Books',        'file' => 'zoho-books.svg'],
            ['name' => 'Google Maps',               'file' => 'google-maps.svg'],
            ['name' => 'AWS',                       'file' => 'aws.svg'],
            ['name' => 'DigitalOcean',              'file' => 'digitalocean.svg'],
            ['name' => 'Google Cloud',              'file' => 'google-cloud.svg'],
        ];

        $logo_uri = get_template_directory_uri() . '/assets/logo/';

        foreach ($tech_stack as $tech) :
        ?>
          <div class="cwa-logo-badge">
            <div class="cwa-logo-img-wrap">
              <img src="<?php echo esc_url($logo_uri . $tech['file']); ?>" alt="<?php echo esc_attr($tech['name']); ?>" loading="lazy" width="40" height="40">
            </div>
            <span><?php echo esc_html($tech['name']); ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- =========================================================
       6. QUESTIONS & FAQ ACCORDION
       ========================================================= -->
  <section class="cwa-faq">
    <div class="cwa-wrap">
      <div class="cwa-sec-head">
        <h2>Custom web application questions</h2>
        <p>Clear, direct answers to common questions businesses ask before starting a custom development project.</p>
      </div>

      <div class="cwa-faq-wrap">

        <!-- Q1 -->
        <div class="cwa-faq-item is-open">
          <button type="button" class="cwa-faq-btn" aria-expanded="true">
            <span>Do we need custom software, or will ready-made software do?</span>
            <div class="cwa-faq-icon">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            </div>
          </button>
          <div class="cwa-faq-content" style="max-height: 240px; opacity: 1;">
            <div class="cwa-faq-inner">
              <p>If a ready-made tool fits how you work, use it. It’s usually cheaper. Custom software makes sense when your process doesn’t fit off-the-shelf tools, when you’re paying for many tools that don’t talk to each other, or when your team keeps working around the software in spreadsheets. We’ll tell you honestly which applies after the first call.</p>
            </div>
          </div>
        </div>

        <!-- Q2 -->
        <div class="cwa-faq-item">
          <button type="button" class="cwa-faq-btn" aria-expanded="false">
            <span>How much does a custom web application cost?</span>
            <div class="cwa-faq-icon">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            </div>
          </button>
          <div class="cwa-faq-content">
            <div class="cwa-faq-inner">
              <p>It depends on scope: the number of user types, modules and integrations. After a discovery session we give a fixed price for the first version.</p>
            </div>
          </div>
        </div>

        <!-- Q3 -->
        <div class="cwa-faq-item">
          <button type="button" class="cwa-faq-btn" aria-expanded="false">
            <span>How long does it take?</span>
            <div class="cwa-faq-icon">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            </div>
          </button>
          <div class="cwa-faq-content">
            <div class="cwa-faq-inner">
              <p>The first working version usually goes live within 4 weeks. Larger systems, such as a full ERP, are built and released in stages, so your team starts using the core features early.</p>
            </div>
          </div>
        </div>

        <!-- Q4 -->
        <div class="cwa-faq-item">
          <button type="button" class="cwa-faq-btn" aria-expanded="false">
            <span>Can you move our existing data from Excel or an old system?</span>
            <div class="cwa-faq-icon">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            </div>
          </button>
          <div class="cwa-faq-content">
            <div class="cwa-faq-inner">
              <p>Yes. We import records from spreadsheets or your current software, check them with your team, and run the old and new systems side by side for a short period if needed.</p>
            </div>
          </div>
        </div>

        <!-- Q5 -->
        <div class="cwa-faq-item">
          <button type="button" class="cwa-faq-btn" aria-expanded="false">
            <span>Can you take over an application another developer built?</span>
            <div class="cwa-faq-icon">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            </div>
          </button>
          <div class="cwa-faq-content">
            <div class="cwa-faq-inner">
              <p>Usually, yes. We review the code first and tell you honestly whether to maintain it or rebuild.</p>
            </div>
          </div>
        </div>

        <!-- Q6 -->
        <div class="cwa-faq-item">
          <button type="button" class="cwa-faq-btn" aria-expanded="false">
            <span>Will it work on phones?</span>
            <div class="cwa-faq-icon">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            </div>
          </button>
          <div class="cwa-faq-content">
            <div class="cwa-faq-inner">
              <p>Yes. Every screen is designed to work on mobile. If you need a separate app in the Play Store or App Store, see <a href="<?php echo esc_url(home_url('/services/mobile-apps/')); ?>">mobile app development</a>.</p>
            </div>
          </div>
        </div>

        <!-- Q7 -->
        <div class="cwa-faq-item">
          <button type="button" class="cwa-faq-btn" aria-expanded="false">
            <span>Is our data safe, and where is it stored?</span>
            <div class="cwa-faq-icon">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            </div>
          </button>
          <div class="cwa-faq-content">
            <div class="cwa-faq-inner">
              <p>Each user has their own login with role-based access, passwords are encrypted and the system runs on HTTPS with daily backups. Your data is hosted in your own cloud account, in an Indian data centre if you prefer.</p>
            </div>
          </div>
        </div>

        <!-- Q8 -->
        <div class="cwa-faq-item">
          <button type="button" class="cwa-faq-btn" aria-expanded="false">
            <span>What happens after the system goes live?</span>
            <div class="cwa-faq-icon">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            </div>
          </button>
          <div class="cwa-faq-content">
            <div class="cwa-faq-inner">
              <p>We fix bugs, keep the software updated and add new features under a monthly support plan agreed before launch.</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       7. FINAL CTA BANNER
       ========================================================= -->
  <section class="cwa-cta-section">
    <div class="cwa-wrap">
      <div class="cwa-cta-box">
        <div class="cwa-cta-inner">
          <h2>Still running your business on spreadsheets and WhatsApp groups?</h2>
          <p>
            Tell us what your team does today and where it gets stuck. A rough description is enough, and if you have spreadsheets you use now, send those too. We’ll reply within 1 day with questions and next steps, and give you a fixed price for the first version after a discovery session.
          </p>

          <div class="cwa-cta-buttons">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="cwa-btn-primary">
              Tell us what you need to build &rarr;
            </a>
          </div>

          <div>
            <a href="https://wa.me/919526157470" target="_blank" rel="noopener noreferrer" class="cwa-cta-secondary-link">
              Prefer to talk? WhatsApp +91 95261 57470 &rarr;
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<script>
  // Smooth interactive accordion logic for FAQ and Process Collapse
  (function() {
    function initProcessAccordion() {
      var processItems = document.querySelectorAll('.cwa-line-item');
      if (!processItems.length) return;

      // Initialize default open item with its exact scrollHeight
      processItems.forEach(function (item) {
        var body = item.querySelector('.cwa-line-body');
        if (item.classList.contains('is-open') && body) {
          body.style.maxHeight = body.scrollHeight + 'px';
        }
      });

      var lineButtons = document.querySelectorAll('.cwa-line-btn');
      lineButtons.forEach(function (button) {
        button.addEventListener('click', function () {
          var item = this.closest('.cwa-line-item');
          var body = item ? item.querySelector('.cwa-line-body') : null;
          var accordion = this.closest('.cwa-line-accordion');
          var isOpen = item.classList.contains('is-open');

          // Close siblings within the same accordion smoothly
          if (accordion) {
            accordion.querySelectorAll('.cwa-line-item').forEach(function (sibling) {
              if (sibling !== item && sibling.classList.contains('is-open')) {
                sibling.classList.remove('is-open');
                var sibBtn = sibling.querySelector('.cwa-line-btn');
                if (sibBtn) sibBtn.setAttribute('aria-expanded', 'false');
                var sibBody = sibling.querySelector('.cwa-line-body');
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

      // Recalculate open process item height on resize
      window.addEventListener('resize', function () {
        processItems.forEach(function (item) {
          if (item.classList.contains('is-open')) {
            var body = item.querySelector('.cwa-line-body');
            if (body) {
              body.style.maxHeight = body.scrollHeight + 'px';
            }
          }
        });
      });
    }

    function initFaq() {
      var faqItems = document.querySelectorAll('.cwa-faq-item');
      if (!faqItems.length) return;

      // Initialize any default open item
      faqItems.forEach(function(item) {
        var content = item.querySelector('.cwa-faq-content');
        if (item.classList.contains('is-open') && content) {
          content.style.maxHeight = content.scrollHeight + 'px';
        }
      });

      // Handle button clicks
      document.querySelectorAll('.cwa-faq-btn').forEach(function(button) {
        button.addEventListener('click', function() {
          var item = this.closest('.cwa-faq-item');
          var content = item.querySelector('.cwa-faq-content');
          var isOpen = item.classList.contains('is-open');

          // Close other open items smoothly
          faqItems.forEach(function(other) {
            if (other !== item && other.classList.contains('is-open')) {
              other.classList.remove('is-open');
              var otherBtn = other.querySelector('.cwa-faq-btn');
              if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
              var otherContent = other.querySelector('.cwa-faq-content');
              if (otherContent) {
                otherContent.style.maxHeight = '0px';
              }
            }
          });

          // Toggle clicked item with exact scrollHeight
          if (isOpen) {
            item.classList.remove('is-open');
            this.setAttribute('aria-expanded', 'false');
            if (content) {
              // Ensure height is set before setting to 0 to trigger transition cleanly
              content.style.maxHeight = content.scrollHeight + 'px';
              requestAnimationFrame(function() {
                content.style.maxHeight = '0px';
              });
            }
          } else {
            item.classList.add('is-open');
            this.setAttribute('aria-expanded', 'true');
            if (content) {
              content.style.maxHeight = content.scrollHeight + 'px';
            }
          }
        });
      });

      // Recalculate open item height on resize for responsive wrapping
      var resizeTimer;
      window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
          faqItems.forEach(function(item) {
            if (item.classList.contains('is-open')) {
              var content = item.querySelector('.cwa-faq-content');
              if (content) {
                content.style.maxHeight = content.scrollHeight + 'px';
              }
            }
          });
        }, 100);
      });
    }

    function initAll() {
      initProcessAccordion();
      initFaq();
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initAll);
    } else {
      initAll();
    }
  })();
</script>

<script>
/* Applications we've built: switch the large preview */
(function () {
  var root = document.getElementById('cwaApps');
  if (!root) return;
  var tabs = Array.prototype.slice.call(root.querySelectorAll('.cwa-app-tab'));
  var panels = Array.prototype.slice.call(root.querySelectorAll('.cwa-app-panel'));
  function show(i, focus) {
    tabs.forEach(function (t, k) {
      var on = k === i;
      t.classList.toggle('is-active', on);
      t.setAttribute('aria-selected', on ? 'true' : 'false');
      t.tabIndex = on ? 0 : -1;
      panels[k].hidden = !on;
      panels[k].classList.toggle('is-active', on);
    });
    if (focus) tabs[i].focus();
    // keep the chosen pill in view on phones
    if (window.matchMedia('(max-width: 1024px)').matches) tabs[i].scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' });
  }
  tabs.forEach(function (t, i) {
    t.addEventListener('click', function () { show(i); });
    t.addEventListener('keydown', function (e) {
      var k = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
      if (k) { e.preventDefault(); show((i + k + tabs.length) % tabs.length, true); }
    });
  });
})();
</script>

<!-- Full-size viewer for the "Applications we've built" screenshots -->
<div class="cwa-lightbox" id="cwaLightbox" role="dialog" aria-modal="true" aria-label="Screenshot" hidden>
  <button type="button" class="cwa-lightbox__close" aria-label="Close">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
  </button>
  <img src="" alt="">
  <div class="cwa-lightbox__cap"></div>
</div>
<script>
(function () {
  var box = document.getElementById('cwaLightbox');
  if (!box) return;
  var img = box.querySelector('img'), cap = box.querySelector('.cwa-lightbox__cap'), closeBtn = box.querySelector('.cwa-lightbox__close');
  var last = null;
  function open(src, alt, from) {
    img.src = src; img.alt = alt; cap.textContent = alt; last = from;
    box.hidden = false;
    document.body.classList.add('cwa-lb-open');
    requestAnimationFrame(function () { box.classList.add('is-open'); closeBtn.focus({ preventScroll: true }); });
  }
  function close() {
    box.classList.remove('is-open');
    document.body.classList.remove('cwa-lb-open');
    setTimeout(function () { box.hidden = true; img.src = ''; }, 250);
    if (last) last.focus({ preventScroll: true });
  }
  document.querySelectorAll('.cwa-case-cover').forEach(function (cover) {
    var pic = cover.querySelector('img');
    if (!pic) return;
    cover.setAttribute('role', 'button');
    cover.setAttribute('tabindex', '0');
    cover.setAttribute('aria-label', 'View full size: ' + (pic.alt || 'screenshot'));
    cover.addEventListener('click', function () { open(pic.currentSrc || pic.src, pic.alt, cover); });
    cover.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); cover.click(); } });
  });
  closeBtn.addEventListener('click', close);
  box.addEventListener('click', function (e) { if (e.target === box) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !box.hidden) close(); });
})();
</script>

<script>
// ===== Design refresh: scroll reveal + technology ribbon =====
(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function initTechRibbon() {
    var grid = document.querySelector('.cwa-logos-grid');
    if (!grid || reduce) return;
    var badges = Array.prototype.slice.call(grid.querySelectorAll('.cwa-logo-badge'));
    if (badges.length < 6) return;
    var half = Math.ceil(badges.length / 2);
    grid.classList.add('is-marquee');
    [badges.slice(0, half), badges.slice(half)].forEach(function (group) {
      var row = document.createElement('div');
      row.className = 'cwa-marquee-row';
      row.style.setProperty('--cwa-mq', (group.length * 3.6) + 's');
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

  function initReveal() {
    if (!('IntersectionObserver' in window) || reduce) return;
    var groups = ['.cwa-sec-head', '.cwa-build-card', '.cwa-testimonial-card', '.cwa-apps', '.cwa-split-media', '.cwa-line-accordion', '.cwa-logos-grid', '.cwa-faq-item', '.cwa-cta-box'];
    var els = [];
    groups.forEach(function (sel) {
      document.querySelectorAll('.cwa-page ' + sel).forEach(function (el, i) {
        if (el.closest('.cwa-hero')) return;
        el.classList.add('cwa-rv');
        el.style.setProperty('--rv-d', Math.min(i, 5) * 80 + 'ms');
        els.push(el);
      });
    });
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
    els.forEach(function (el) { io.observe(el); });
  }

  function start() { initTechRibbon(); initReveal(); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
})();
</script>

<?php include get_template_directory() . '/footer.php'; ?>