<?php
/**
 * Template Name: Services - Mobile Apps
 * Slug: mobile-apps
 * URL: /services/mobile-apps/
 *
 * Mobile app development in Kerala for Android and iOS
 */
$pageTitle   = "Mobile App Development in Kerala for Android and iOS — Digibeat";
$pageDesc    = "We plan, design and manage Android and iOS apps for hospitals and businesses in Kerala and the Gulf. Flutter, React Native, and native development with Digibeat.";
$active_page = 'services';

include get_template_directory() . '/header.php';
?>

<style>
  :root {
    --mob-bg: #FFFFFF;
    --mob-bg-soft: #F8FAFC;
    --mob-bg-alt: #F1F5F9;
    --mob-ink: #0B1324;
    --mob-body: #475569;
    --mob-muted: #64748B;
    --mob-primary: #2563EB;
    --mob-primary-hover: #1D4ED8;
    --mob-primary-soft: #EEF2FF;
    --mob-primary-border: rgba(37, 99, 235, 0.2);
    --mob-green: #059669;
    --mob-green-soft: #ECFDF5;
    --mob-line: #E2E8F0;
    --mob-card: #FFFFFF;
    --mob-shadow-sm: 0 2px 8px rgba(11, 19, 36, 0.04);
    --mob-shadow: 0 8px 24px -4px rgba(11, 19, 36, 0.06);
    --mob-shadow-lg: 0 20px 45px -12px rgba(11, 19, 36, 0.12);
    --mob-radius: 18px;
  }

  .mob-page {
    background-color: var(--mob-bg);
    color: var(--mob-ink);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
    overflow-x: clip;
    line-height: 1.6;
  }
  .mob-page * {
    box-sizing: border-box;
  }

  .mob-wrap {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* Content sections with max-width up to 1440px
     - Hero section
     - Do you need an app or a better website?
     - The technology we build apps with */
  .mob-hero-sec .mob-wrap,
  .mob-choice-sec .mob-wrap,
  .mob-tech-sec .mob-wrap {
    max-width: 1440px;
  }

  /* Headings & Typography */
  .mob-sec-head {
    max-width: 760px;
    margin: 0 auto 52px auto;
    text-align: center;
  }
  .mob-sec-head.align-left {
    text-align: left;
    margin-left: 0;
  }
  .mob-sec-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--mob-primary);
    background: var(--mob-primary-soft);
    border: 1px solid var(--mob-primary-border);
    padding: 6px 14px;
    border-radius: 999px;
    margin-bottom: 16px;
  }
  .mob-sec-head h2 {
    font-size: clamp(28px, 3.2vw, 40px);
    font-weight: 800;
    color: var(--mob-ink);
    line-height: 1.22;
    letter-spacing: -0.025em;
    margin: 0 0 16px 0;
  }
  .mob-sec-head p {
    font-size: clamp(15.5px, 1.4vw, 17px);
    color: var(--mob-body);
    line-height: 1.7;
    margin: 0;
  }

  /* Buttons */
  .mob-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 28px;
    font-size: 15px;
    font-weight: 600;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.22s ease;
    cursor: pointer;
    border: none;
  }
  .mob-btn-primary {
    background: var(--mob-primary);
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
  }
  .mob-btn-primary:hover {
    background: var(--mob-primary-hover);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    color: #FFFFFF !important;
  }
  .mob-btn-secondary {
    background: #FFFFFF;
    color: var(--mob-ink) !important;
    border: 1px solid var(--mob-line);
    box-shadow: 0 2px 6px rgba(11, 19, 36, 0.04);
  }
  .mob-btn-secondary:hover {
    background: var(--mob-bg-soft);
    border-color: #CBD5E1;
    transform: translateY(-2px);
  }
  .mob-btn-wa {
    background: #25D366;
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(37, 211, 102, 0.3);
  }
  .mob-btn-wa:hover {
    background: #20BD5A;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
    color: #FFFFFF !important;
  }

  /* =========================================================
     1. HERO SECTION
     ========================================================= */
  .mob-hero-sec {
    position: relative;
    padding: 80px 0 90px;
    background: linear-gradient(180deg, #FFFFFF 0%, #F8FAFC 100%);
    border-bottom: 1px solid var(--mob-line);
    overflow: hidden;
  }
  .mob-hero-sec::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(15, 23, 42, 0.05) 1px, transparent 1px);
    background-size: 24px 24px;
    pointer-events: none;
    mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.6) 0%, transparent 85%);
    -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.6) 0%, transparent 85%);
  }
  .mob-hero-grid {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 56px;
    align-items: center;
    position: relative;
    z-index: 1;
  }
  .mob-hero-content h1 .mob-gradient-text {
    background: linear-gradient(135deg, #1E293B 0%, #2563EB 50%, #7C3AED 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .mob-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--mob-primary);
    background: var(--mob-primary-soft);
    border: 1px solid var(--mob-primary-border);
    padding: 6px 14px;
    border-radius: 999px;
    margin-bottom: 22px;
  }
  .mob-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--mob-primary);
    animation: mobPulse 2s infinite;
  }
  @keyframes mobPulse {
    0% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.5); }
    70% { box-shadow: 0 0 0 8px rgba(37, 99, 235, 0); }
    100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
  }
  .mob-hero-content h1 {
    font-size: clamp(34px, 4vw, 50px);
    line-height: 1.15;
    letter-spacing: -0.03em;
    margin: 0 0 22px 0;
    color: var(--mob-ink);
    font-weight: 800;
  }
  .mob-hero-lead {
    font-size: clamp(16px, 1.5vw, 17.5px);
    color: var(--mob-body);
    line-height: 1.75;
    margin: 0 0 32px 0;
  }
  .mob-hero-actions {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 36px;
  }
  .mob-hero-pills {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: nowrap;
    white-space: nowrap;
    padding-top: 22px;
    border-top: 1px solid var(--mob-line);
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
  }
  .mob-hero-pills::-webkit-scrollbar {
    display: none;
  }
  .mob-hero-pills-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--mob-muted);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-right: 2px;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .mob-label-short {
    display: none;
  }
  .mob-label-full {
    display: inline;
  }
  .mob-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    background: #FFFFFF;
    border: 1px solid var(--mob-line);
    font-size: 12px;
    font-weight: 600;
    color: var(--mob-ink);
    box-shadow: 0 1px 4px rgba(11, 19, 36, 0.03);
    white-space: nowrap;
    flex-shrink: 0;
  }
  .mob-pill.apple { color: #000000; }
  .mob-pill.android { color: #059669; }
  .mob-pill.flutter { color: #02569B; }
  .mob-pill.react { color: #087EA4; }
  .mob-pill-sub {
    font-weight: 500;
    color: var(--mob-body);
  }

  /* Hero App Showcase Image Card */
  .mob-hero-media {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
  }
  .mob-hero-card {
  position: relative;
  width: 100%;
  max-width: 440px;
  background: transparent;
  border: none;
  border-radius: 26px;
  padding: 0;
  overflow: hidden;
  box-shadow: 0 24px 60px -15px rgba(15, 23, 42, 0.16);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
  .mob-hero-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 32px 70px -15px rgba(15, 23, 42, 0.22);
  }
.mob-hero-card img {
  display: block;
  width: 100%;
  height: auto;
  border-radius: inherit;
}


  /* =========================================================
     2. APP VS WEBSITE SECTION
     ========================================================= */
  .mob-choice-sec {
    padding: 96px 0;
    background: #FFFFFF;
  }
  .mob-criteria-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
    margin-bottom: 40px;
  }
  .mob-criteria-card {
    background: #FFFFFF;
    border: 1px solid var(--mob-line);
    border-radius: var(--mob-radius);
    padding: 32px 28px;
    box-shadow: var(--mob-shadow-sm);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    display: flex;
    flex-direction: column;
    position: relative;
  }
  .mob-criteria-card:hover {
    transform: translateY(-4px);
    border-color: #CBD5E1;
    box-shadow: var(--mob-shadow);
  }
  .mob-criteria-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: var(--mob-primary-soft);
    color: var(--mob-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
  }
  .mob-criteria-card h3 {
    font-size: 19px;
    font-weight: 700;
    color: var(--mob-ink);
    margin: 0 0 10px 0;
    line-height: 1.35;
  }
  .mob-criteria-card p {
    font-size: 15px;
    color: var(--mob-body);
    line-height: 1.65;
    margin: 0;
  }

  /* Honest Advice Callout Note */
  .mob-callout-note {
    font-size: 16px;
    font-weight: 500;
    color: var(--mob-ink);
    background: var(--mob-primary-soft);
    border: 1px solid var(--mob-primary-border);
    padding: 18px 28px;
    border-radius: 14px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 14px;
    max-width: 900px;
  }
  .mob-callout-note svg {
    flex-shrink: 0;
    width: 36px;
    height: 36px;
    min-width: 36px;
    min-height: 36px;
    color: var(--mob-primary);
  }

  /* =========================================================
     3. HOW AN APP PROJECT RUNS (SPLIT STICKY + TOGGLE ACCORDION)
     ========================================================= */
  .mob-process-sec {
    padding: 90px 0;
    background: var(--mob-bg-soft);
    border-top: 1px solid var(--mob-line);
    border-bottom: 1px solid var(--mob-line);
  }
  .mob-split-grid {
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    gap: 52px;
    align-items: start;
  }
  .mob-split-media {
    position: sticky;
    top: 100px;
  }
  .mob-split-img-card {
  background: transparent;
  border: none;
  border-radius: 24px;
  padding: 0;
  box-shadow: 0 20px 50px -12px rgba(15, 23, 42, 0.12);
  position: relative;
  overflow: hidden;
}

.mob-split-img-card img {
  display: block;
  width: 100%;
  height: auto;
  border-radius: inherit;
}
  .mob-split-media-badge {
    position: absolute;
    bottom: 26px;
    left: 26px;
    right: 26px;
    background: rgba(15, 23, 42, 0.92);
    backdrop-filter: blur(10px);
    color: #FFFFFF;
    border-radius: 12px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
  }
  .mob-split-media-badge .badge-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10B981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.3);
    flex-shrink: 0;
  }
  .mob-split-media-badge span {
    font-size: 12.5px;
    font-weight: 600;
    line-height: 1.35;
  }

  /* Plain Line Accordion / Toggle Format */
  .mob-line-accordion {
    width: 100%;
    margin: 0;
    border-bottom: 1px solid var(--mob-line);
    background: transparent;
  }
  .mob-line-item {
    border-top: 1px solid var(--mob-line);
    transition: background-color 0.2s ease;
  }
  .mob-line-btn {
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
  .mob-line-title {
    font-size: clamp(17px, 2.2vw, 20px);
    font-weight: 700;
    color: var(--mob-ink);
    letter-spacing: -0.015em;
    line-height: 1.35;
    transition: color 0.2s ease;
    display: flex;
    align-items: center;
    gap: 14px;
  }
  .mob-line-num {
    font-size: 13px;
    font-weight: 800;
    color: var(--mob-primary);
    background: var(--mob-primary-soft);
    padding: 3px 9px;
    border-radius: 6px;
    letter-spacing: 0;
  }
  .mob-line-icon {
    width: 24px;
    height: 24px;
    min-width: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--mob-ink);
    transition: color 0.2s ease;
    flex-shrink: 0;
  }
  .mob-line-icon svg {
    width: 20px;
    height: 20px;
    stroke: currentColor;
    stroke-width: 1.8;
  }
  .mob-line-icon svg line.v-line {
    transform-origin: center;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
  }
  .mob-line-item.is-open .mob-line-icon svg line.v-line {
    transform: scaleY(0);
    opacity: 0;
  }
  .mob-line-btn:hover .mob-line-title,
  .mob-line-item.is-open .mob-line-title {
    color: var(--mob-primary);
  }
  .mob-line-btn:hover .mob-line-icon,
  .mob-line-item.is-open .mob-line-icon {
    color: var(--mob-primary);
  }
  .mob-line-body {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--mob-body);
    transition: max-height 0.38s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease;
    will-change: max-height, opacity;
  }
  .mob-line-item.is-open .mob-line-body {
    opacity: 1;
  }
  .mob-line-inner {
    padding: 0 0 24px 0;
  }
  .mob-line-inner p {
    margin: 0;
  }

  /* Timeline Banner */
  .mob-timeline-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FFFFFF;
    border: 1px solid var(--mob-line);
    border-radius: 16px;
    padding: 18px 22px;
    box-shadow: var(--mob-shadow-sm);
    gap: 16px;
    margin-top: 28px;
  }
  .mob-timeline-info {
    display: flex;
    align-items: center;
    gap: 14px;
  }
  .mob-timeline-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: #ECFDF5;
    color: #059669;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .mob-timeline-text strong {
    display: block;
    font-size: 15px;
    color: var(--mob-ink);
    font-weight: 700;
    margin-bottom: 2px;
  }
  .mob-timeline-text span {
    font-size: 14px;
    color: var(--mob-body);
    line-height: 1.45;
  }
  .mob-timeline-badge {
    background: #F1F5F9;
    border: 1px solid var(--mob-line);
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 600;
    color: #0F172A;
    white-space: nowrap;
  }

  /* =========================================================
     4. TECHNOLOGY GRID SECTION (LOGO CARDS + HOVER/TAP WHY LINE)
     ========================================================= */
  .mob-tech-sec {
    padding: 96px 0;
    background: #FFFFFF;
  }
  .mob-tech-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }
  .mob-tech-card {
    background: #FFFFFF;
    border: 1px solid var(--mob-line);
    border-radius: var(--mob-radius);
    padding: 26px 24px;
    box-shadow: var(--mob-shadow-sm);
    position: relative;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.28s ease;
    display: flex;
    flex-direction: column;
    min-height: 200px;
  }
  .mob-tech-card:hover,
  .mob-tech-card.is-active {
    border-color: var(--mob-primary);
    box-shadow: var(--mob-shadow-lg);
    transform: translateY(-4px);
  }
  .mob-tech-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
  }
  .mob-tech-logo-wrap {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #FFFFFF;
    border: 1px solid var(--mob-line);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.25s ease;
    box-shadow: 0 1px 3px rgba(11, 19, 36, 0.04);
  }
  .mob-tech-card:hover .mob-tech-logo-wrap,
  .mob-tech-card.is-active .mob-tech-logo-wrap {
    transform: scale(1.08);
  }
  .mob-tech-job {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 4px 10px;
    border-radius: 6px;
    background: #F1F5F9;
    color: #475569;
  }
  .mob-tech-card h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--mob-ink);
    margin: 0 0 10px 0;
    line-height: 1.3;
  }
  
  /* "Why we use it" reveal on hover or tap */
  .mob-tech-why {
    margin-top: auto;
    padding-top: 14px;
    border-top: 1px dashed var(--mob-line);
    font-size: 13.5px;
    color: var(--mob-body);
    line-height: 1.55;
    transition: color 0.25s ease;
  }
  .mob-tech-why-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--mob-primary);
    margin-bottom: 4px;
  }
  .mob-tech-card:hover .mob-tech-why,
  .mob-tech-card.is-active .mob-tech-why {
    color: var(--mob-ink);
  }

  /* =========================================================
     5. WHAT IT COSTS TO RUN AN APP
     ========================================================= */
  .mob-costs-sec {
    padding: 96px 0;
    background: var(--mob-bg-soft);
    border-top: 1px solid var(--mob-line);
    border-bottom: 1px solid var(--mob-line);
  }
  .mob-costs-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
  }
  .mob-cost-card {
    background: #FFFFFF;
    border: 1px solid var(--mob-line);
    border-radius: var(--mob-radius);
    padding: 34px 28px;
    box-shadow: var(--mob-shadow-sm);
    display: flex;
    flex-direction: column;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }
  .mob-cost-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--mob-shadow);
  }
  .mob-cost-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 22px;
  }
  .mob-cost-icon.accounts { background: #FEF3C7; color: #D97706; }
  .mob-cost-icon.server { background: #EEF2FF; color: var(--mob-primary); }
  .mob-cost-icon.updates { background: #ECFDF5; color: #059669; }
  .mob-cost-card h3 {
    font-size: 20px;
    font-weight: 700;
    color: var(--mob-ink);
    margin: 0 0 12px 0;
    line-height: 1.35;
  }
  .mob-cost-card p {
    font-size: 15px;
    color: var(--mob-body);
    line-height: 1.68;
    margin: 0;
  }

  /* =========================================================
     6. FREQUENTLY ASKED QUESTIONS (SMOOTH ANIMATED ACCORDION CARDS)
     ========================================================= */
  .mob-faq-sec {
    padding: 96px 0;
    background: #FFFFFF;
  }
  .mob-faq-sec .mob-sec-head {
    text-align: center;
    max-width: 760px;
    margin-left: auto;
    margin-right: auto;
    margin-bottom: 52px;
  }
  .mob-faq-category {
    margin-bottom: 36px;
  }
  .mob-faq-category:last-child {
    margin-bottom: 0;
  }
  .mob-faq-category-title {
    font-size: 13.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--mob-primary);
    margin: 0 0 16px 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .mob-faq-category-title::after {
    content: "";
    flex: 1;
    height: 1px;
    background: var(--mob-line);
  }
  .mob-faq-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .mob-faq-item {
    background: #FFFFFF;
    border: 1px solid var(--mob-line);
    border-radius: 14px;
    overflow: hidden;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
  }
  .mob-faq-item.is-open {
    border-color: var(--mob-primary);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.08);
  }
  .mob-faq-trigger {
    width: 100%;
    padding: 20px 24px;
    background: none;
    border: none;
    text-align: left;
    font-size: 16px;
    font-weight: 600;
    color: var(--mob-ink);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    font-family: inherit;
    user-select: none;
    transition: color 0.2s ease;
  }
  .mob-faq-trigger:hover,
  .mob-faq-item.is-open .mob-faq-trigger {
    color: var(--mob-primary);
  }
  .mob-faq-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--mob-bg-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: 400;
    line-height: 1;
    color: var(--mob-muted);
    flex-shrink: 0;
    border: none;
    transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), background 0.2s ease, color 0.2s ease;
  }
  .mob-faq-item.is-open .mob-faq-icon {
    transform: rotate(45deg);
    background: var(--mob-primary-soft);
    color: var(--mob-primary);
  }
  .mob-faq-content {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    font-size: 15px;
    color: var(--mob-body);
    line-height: 1.7;
    transition: max-height 0.38s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease;
    will-change: max-height, opacity;
  }
  .mob-faq-item.is-open .mob-faq-content {
    opacity: 1;
  }
  .mob-faq-inner {
    padding: 16px 24px 26px 24px;
    border-top: 1px solid #F1F5F9;
  }
  .mob-faq-inner p {
    font-size: 15px;
    color: var(--mob-body);
    line-height: 1.7;
    margin: 0;
  }
  .mob-faq-content a {
    color: var(--mob-primary);
    text-decoration: underline;
    font-weight: 600;
  }

  /* =========================================================
     7. BOTTOM CALL TO ACTION
     ========================================================= */
  .mob-cta-sec {
    padding: 80px 0 100px;
    background: #FFFFFF;
  }
  .mob-cta-card {
    background: linear-gradient(135deg, #0B1324 0%, #1E293B 100%);
    border-radius: 24px;
    padding: 64px 48px;
    text-align: center;
    color: #FFFFFF;
    position: relative;
    overflow: hidden;
    box-shadow: 0 24px 60px -15px rgba(11, 19, 36, 0.3);
  }
  .mob-cta-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
    background-size: 20px 20px;
    pointer-events: none;
    opacity: 0.4;
  }
  .mob-cta-inner {
    position: relative;
    z-index: 1;
    max-width: 680px;
    margin: 0 auto;
  }
  .mob-cta-card h2 {
    font-size: clamp(30px, 3.4vw, 42px);
    font-weight: 800;
    margin: 0 0 16px 0;
    color: #FFFFFF;
    letter-spacing: -0.02em;
    line-height: 1.2;
  }
  .mob-cta-card p {
    font-size: 17px;
    color: #CBD5E1;
    line-height: 1.65;
    margin: 0 0 34px 0;
  }
  .mob-cta-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
  }

  /* =========================================================
     RESPONSIVE STYLES & MOBILE OPTIMIZATIONS
     ========================================================= */
  @media (max-width: 1024px) {
    .mob-hero-grid {
      grid-template-columns: 1fr;
      gap: 40px;
    }
    .mob-hero-media {
      order: 2;
    }
    .mob-hero-card {
      max-width: 380px;
      margin: 0 auto;
      padding: 0;
      border: none;
      background: transparent;
    }
    .mob-criteria-grid {
      grid-template-columns: 1fr;
      gap: 20px;
    }
    .mob-split-grid {
      grid-template-columns: 1fr;
      gap: 36px;
    }
    .mob-split-media {
      position: static;
    }
    .mob-split-img-card {
      max-width: 420px;
      margin: 0 auto;
    }
    .mob-tech-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
    .mob-costs-grid {
      grid-template-columns: 1fr;
      gap: 20px;
    }
  }

  @media (max-width: 768px) {
    .mob-hero-sec {
      padding: 38px 0 46px;
    }
    .mob-choice-sec,
    .mob-process-sec,
    .mob-tech-sec,
    .mob-costs-sec,
    .mob-faq-sec {
      padding: 56px 0;
    }
    .mob-sec-head {
      margin-bottom: 32px;
    }
    .mob-sec-head h2 {
      font-size: clamp(24px, 5.5vw, 32px);
      line-height: 1.25;
      margin-bottom: 10px;
    }
    .mob-sec-head p {
      font-size: 14.5px;
      line-height: 1.6;
    }
    .mob-hero-content h1 {
      font-size: clamp(26px, 6vw, 34px);
      line-height: 1.22;
      margin-bottom: 14px;
    }
    .mob-hero-lead {
      font-size: 15px;
      line-height: 1.65;
      margin-bottom: 22px;
    }
    .mob-hero-actions {
      flex-direction: column;
      width: 100%;
      gap: 12px;
      margin-bottom: 22px;
    }
    .mob-btn {
      width: 100%;
      justify-content: center;
      text-align: center;
      padding: 14px 22px;
      font-size: 15px;
    }
    .mob-hero-pills {
      gap: 6px;
      padding-top: 16px;
      flex-wrap: nowrap;
      white-space: nowrap;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: none;
      width: 100%;
    }
    .mob-hero-pills::-webkit-scrollbar {
      display: none;
    }
    .mob-label-full {
      display: none;
    }
    .mob-label-short {
      display: inline;
    }
    .mob-hero-pills-label {
      width: auto;
      margin-bottom: 0;
      font-size: 11px;
      flex-shrink: 0;
      white-space: nowrap;
    }
    .mob-pill {
      font-size: 11px;
      padding: 4px 9px;
      gap: 5px;
      flex-shrink: 0;
      white-space: nowrap;
    }
    .mob-pill-sub {
      display: none;
    }
    .mob-hero-card {
      max-width: 300px;
      margin: 0 auto;
      border-radius: 20px;
      padding: 0;
      border: none;
      background: transparent;
      box-shadow: 0 16px 40px -10px rgba(15, 23, 42, 0.16);
    }
    .mob-hero-card img {
      border-radius: 20px;
      width: 100%;
      height: auto;
      display: block;
    }
    .mob-criteria-card {
      padding: 24px 20px;
      border-radius: 16px;
    }
    .mob-criteria-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      margin-bottom: 16px;
    }
    .mob-criteria-card h3 {
      font-size: 18px;
      margin-bottom: 8px;
    }
    .mob-criteria-card p {
      font-size: 14.5px;
      line-height: 1.6;
    }
    .mob-callout-note {
      flex-direction: row;
      text-align: left;
      justify-content: flex-start;
      align-items: center;
      padding: 16px 20px;
      font-size: 14.5px;
      line-height: 1.5;
      gap: 15px;
      border-radius: 14px;
      box-sizing: border-box;
    }
    .mob-callout-note svg {
      width: 36px;
      height: 36px;
      min-width: 36px;
      min-height: 36px;
      flex-shrink: 0;
    }
    .mob-callout-note span {
      text-align: left;
      flex: 1;
    }
    .mob-split-grid {
      gap: 28px;
    }
    .mob-split-img-card {
      max-width: 360px;
      margin: 0 auto;
      border-radius: 20px;
      padding: 10px;
    }
    .mob-split-img-card img {
      border-radius: 14px;
    }
    .mob-split-media-badge {
      bottom: 18px;
      left: 18px;
      right: 18px;
      padding: 8px 12px;
      border-radius: 10px;
    }
    .mob-split-media-badge span {
      font-size: 11.5px;
    }
    .mob-line-btn {
      padding: 18px 0;
      gap: 14px;
    }
    .mob-line-title {
      font-size: 16px;
      gap: 10px;
    }
    .mob-line-num {
      font-size: 12px;
      padding: 2px 7px;
      border-radius: 5px;
    }
    .mob-line-inner p {
      font-size: 14.5px;
      line-height: 1.65;
    }
    .mob-tech-grid {
      grid-template-columns: 1fr;
      gap: 16px;
    }
    .mob-tech-card {
      padding: 22px 20px;
      min-height: auto;
      border-radius: 16px;
    }
    .mob-tech-top {
      margin-bottom: 14px;
    }
    .mob-tech-logo-wrap {
      width: 44px;
      height: 44px;
      border-radius: 10px;
    }
    .mob-tech-card h3 {
      font-size: 17px;
      margin-bottom: 8px;
    }
    .mob-tech-why {
      padding-top: 12px;
      font-size: 13.5px;
      line-height: 1.55;
    }
    .mob-costs-grid {
      gap: 16px;
    }
    .mob-cost-card {
      padding: 24px 20px;
      border-radius: 16px;
    }
    .mob-cost-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      margin-bottom: 16px;
    }
    .mob-cost-card h3 {
      font-size: 18px;
      margin-bottom: 8px;
    }
    .mob-cost-card p {
      font-size: 14px;
      line-height: 1.65;
    }
    /* FAQ mobile styling */
    .mob-faq-trigger {
      padding: 16px 18px;
      font-size: 15px;
    }
    .mob-faq-inner {
      padding: 14px 18px 22px 18px;
    }
    .mob-faq-inner p {
      font-size: 14px;
      line-height: 1.65;
    }
    .mob-timeline-banner {
      flex-direction: column;
      align-items: flex-start;
      padding: 16px 18px;
      margin-top: 22px;
      border-radius: 14px;
      gap: 12px;
    }
    .mob-timeline-info {
      flex-direction: column;
      align-items: flex-start;
      gap: 4px;
    }
    .mob-timeline-info strong {
      font-size: 14.5px;
    }
    .mob-timeline-info span {
      font-size: 13px;
      line-height: 1.45;
    }
    .mob-timeline-badge {
      align-self: flex-start;
      font-size: 12px;
      padding: 4px 10px;
    }
    .mob-cta-sec {
      padding: 36px 0 60px;
    }
    .mob-cta-card {
      padding: 38px 22px;
      border-radius: 20px;
    }
    .mob-cta-card h2 {
      font-size: clamp(24px, 5.5vw, 32px);
      line-height: 1.25;
      margin-bottom: 12px;
    }
    .mob-cta-card p {
      font-size: 14.5px;
      line-height: 1.6;
      margin-bottom: 24px;
    }
    .mob-cta-actions {
      flex-direction: column;
      width: 100%;
      gap: 10px;
    }
    .mob-cta-actions .mob-btn {
      width: 100%;
    }
  }

  @media (max-width: 480px) {
    .mob-wrap {
      padding: 0 16px;
    }
    .mob-hero-sec {
      padding: 30px 0 38px;
    }
    .mob-choice-sec,
    .mob-process-sec,
    .mob-tech-sec,
    .mob-costs-sec,
    .mob-faq-sec {
      padding: 48px 0;
    }
    .mob-hero-grid {
      gap: 24px;
    }
    .mob-hero-content h1 {
      font-size: 25px;
      line-height: 1.25;
      margin-bottom: 12px;
    }
    .mob-hero-lead {
      font-size: 14px;
      line-height: 1.6;
      margin-bottom: 18px;
    }
    .mob-hero-actions {
      margin-bottom: 18px;
    }
    .mob-btn {
      padding: 13px 18px;
      font-size: 14.5px;
    }
    .mob-hero-pills {
      gap: 5px;
      padding-top: 14px;
    }
    .mob-hero-pills-label {
      font-size: 10.5px;
    }
    .mob-pill {
      font-size: 10.5px;
      padding: 4px 8px;
      gap: 4px;
    }
    .mob-hero-card {
      max-width: 275px;
      margin: 0 auto;
      border-radius: 18px;
      padding: 0;
      border: none;
      background: transparent;
      box-shadow: 0 14px 34px -8px rgba(15, 23, 42, 0.18);
    }
    .mob-hero-card img {
      border-radius: 18px;
    }
    .mob-split-img-card {
      max-width: 100%;
      border-radius: 16px;
      padding: 8px;
    }
    .mob-cta-card {
      padding: 30px 18px;
      border-radius: 18px;
    }
  }

  /* =========================================================
     DESIGN REFRESH (motion, depth and colour; content unchanged)
     ========================================================= */
  :root { --mob-grad: linear-gradient(135deg, #3B5BF5 0%, #6D4AFF 55%, #0EA5E9 100%); }
  .mob-sec-head h2 { letter-spacing: -0.035em; }
  .mob-rv { opacity: 0; transform: translateY(24px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1); transition-delay: var(--rv-d, 0ms); }
  .mob-rv.is-in { opacity: 1; transform: none; }

  /* ---------- Hero ---------- */
  .mob-hero-sec { position: relative; isolation: isolate; overflow: hidden; }
  .mob-hero-orb { position: absolute; z-index: -1; border-radius: 50%; filter: blur(80px); pointer-events: none; }
  .mob-hero-orb--a { width: 560px; height: 560px; left: -200px; top: -220px; background: rgba(99, 102, 241, .24); animation: mob-drift 18s ease-in-out infinite alternate; }
  .mob-hero-orb--b { width: 520px; height: 520px; right: -160px; bottom: -240px; background: rgba(14, 165, 233, .2); animation: mob-drift 22s ease-in-out infinite alternate-reverse; }
  @keyframes mob-drift { to { transform: translate(70px, 50px) scale(1.12); } }
  .mob-hero-content h1 { letter-spacing: -0.04em; }
  .mob-hero-content h1 .mob-gradient-text {
    background: linear-gradient(90deg, #3B5BF5, #7C3AED, #0EA5E9, #3B5BF5);
    background-size: 300% 100%;
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
    animation: mob-shine 8s linear infinite;
  }
  @keyframes mob-shine { to { background-position: -300% 0; } }
  .mob-btn-primary { position: relative; overflow: hidden; background: var(--mob-grad); }
  .mob-btn-primary::after {
    content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: skewX(-20deg); transition: left .7s ease;
  }
  .mob-btn-primary:hover { background: var(--mob-grad); }
  .mob-btn-primary:hover::after { left: 120%; }
  .mob-pill { transition: transform .25s ease, box-shadow .25s ease; }
  .mob-pill:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -12px rgba(11, 19, 36, .35); }

  /* ---------- Do you need an app ---------- */
  .mob-criteria-grid { counter-reset: mob-crit; }
  .mob-criteria-card { position: relative; overflow: hidden; isolation: isolate; border-radius: 22px; transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
  .mob-criteria-card::before { content: ""; position: absolute; left: 0; top: 0; height: 4px; width: 0; background: var(--mob-grad); transition: width .45s ease; }
  .mob-criteria-card::after {
    counter-increment: mob-crit; content: counter(mob-crit, decimal-leading-zero);
    position: absolute; right: 22px; top: 18px; font-size: 46px; font-weight: 800; line-height: 1; letter-spacing: -0.05em;
    color: transparent; -webkit-text-stroke: 1.2px #E2E8F0; transition: -webkit-text-stroke-color .3s ease;
  }
  .mob-criteria-card:hover { transform: translateY(-6px); border-color: transparent; box-shadow: 0 30px 56px -30px rgba(59, 91, 245, .45); }
  .mob-criteria-card:hover::before { width: 100%; }
  .mob-criteria-card:hover::after { -webkit-text-stroke-color: #C7D2FE; }
  .mob-criteria-icon { transition: background .3s ease, color .3s ease, transform .3s ease; }
  .mob-criteria-card:hover .mob-criteria-icon { background: var(--mob-grad); color: #fff; transform: rotate(-8deg); }
  .mob-callout-note { border-radius: 999px; background: linear-gradient(135deg, #EEF2FF, #F0F9FF); }

  /* ---------- How an app project runs: dark navy ---------- */
  .mob-process-sec { background: #0B1324; border-color: transparent; position: relative; overflow-x: clip; isolation: isolate; }
  .mob-process-sec::before {
    content: ""; position: absolute; z-index: -1; inset: 0; pointer-events: none;
    background:
      radial-gradient(circle at 10% 10%, rgba(79,70,229,.42), transparent 38%),
      radial-gradient(circle at 90% 90%, rgba(14,165,233,.24), transparent 40%),
      radial-gradient(rgba(255,255,255,.06) 1px, transparent 1.2px) 0 0 / 26px 26px;
  }
  .mob-process-sec .mob-sec-head h2 { color: #FFFFFF; }
  .mob-process-sec .mob-split-img-card { box-shadow: 0 40px 80px -30px rgba(0,0,0,.7); }
  .mob-process-sec .mob-line-accordion { border-bottom-color: rgba(255,255,255,.12); }
  .mob-process-sec .mob-line-item { position: relative; border-top-color: rgba(255,255,255,.12); }
  .mob-process-sec .mob-line-item::before { content: ""; position: absolute; left: -18px; top: 18px; bottom: 18px; width: 3px; border-radius: 3px; background: var(--mob-grad); transform: scaleY(0); transition: transform .35s ease; }
  .mob-process-sec .mob-line-item.is-open::before { transform: scaleY(1); }
  .mob-process-sec .mob-line-title { color: #FFFFFF; }
  .mob-process-sec .mob-line-num { background: rgba(129, 140, 248, .16); color: #A5B4FC; transition: background .3s ease, color .3s ease; }
  .mob-process-sec .mob-line-item.is-open .mob-line-num { background: var(--mob-grad); color: #fff; }
  .mob-process-sec .mob-line-icon { color: rgba(255,255,255,.8); }
  .mob-process-sec .mob-line-btn:hover .mob-line-title,
  .mob-process-sec .mob-line-item.is-open .mob-line-title,
  .mob-process-sec .mob-line-btn:hover .mob-line-icon,
  .mob-process-sec .mob-line-item.is-open .mob-line-icon { color: #A5B4FC; }
  .mob-process-sec .mob-line-body, .mob-process-sec .mob-line-inner p { color: rgba(255,255,255,.75); }
  .mob-process-sec .mob-timeline-banner { background: rgba(255,255,255,.06); border-color: rgba(255,255,255,.14); box-shadow: none; }
  .mob-process-sec .mob-timeline-icon { background: rgba(52, 211, 153, .16); color: #34D399; }
  .mob-process-sec .mob-timeline-text strong { color: #FFFFFF; }
  .mob-process-sec .mob-timeline-text span { color: rgba(255,255,255,.72); }
  .mob-process-sec .mob-timeline-badge { background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.18); color: #FFFFFF; }

  /* ---------- Technology ---------- */
  .mob-tech-card { position: relative; overflow: hidden; isolation: isolate; border-radius: 22px; }
  .mob-tech-card::before { content: ""; position: absolute; left: 0; top: 0; right: 0; height: 3px; background: var(--mob-grad); transform: scaleX(0); transform-origin: left; transition: transform .45s ease; }
  .mob-tech-card:hover::before { transform: scaleX(1); }
  .mob-tech-card:hover { box-shadow: 0 28px 54px -30px rgba(59, 91, 245, .5); }
  .mob-tech-logo-wrap { transition: transform .4s cubic-bezier(.2,.8,.2,1), box-shadow .3s ease; }
  .mob-tech-card:hover .mob-tech-logo-wrap { transform: rotate(-8deg) scale(1.08); }

  /* ---------- What it costs ---------- */
  .mob-costs-sec { background: #0B1324; border-color: transparent; position: relative; overflow-x: clip; isolation: isolate; }
  .mob-costs-sec::before {
    content: ""; position: absolute; z-index: -1; inset: 0; pointer-events: none;
    background:
      radial-gradient(circle at 10% 10%, rgba(79,70,229,.42), transparent 38%),
      radial-gradient(circle at 90% 90%, rgba(14,165,233,.24), transparent 40%),
      radial-gradient(rgba(255,255,255,.06) 1px, transparent 1.2px) 0 0 / 26px 26px;
  }
  .mob-costs-sec .mob-sec-head h2 { color: #FFFFFF; }
  .mob-costs-sec .mob-sec-head p { color: rgba(255,255,255,.72); }
  .mob-costs-sec .mob-cost-card { border-color: transparent; box-shadow: 0 30px 60px -36px rgba(0, 0, 0, .7); }
  .mob-costs-sec .mob-cost-card:hover { box-shadow: 0 36px 70px -30px rgba(79, 70, 229, .7); }
  .mob-cost-card { position: relative; overflow: hidden; isolation: isolate; border-radius: 22px; transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
  .mob-cost-card::after {
    content: ""; position: absolute; z-index: -1; width: 200px; height: 200px; right: -80px; bottom: -110px; border-radius: 50%;
    background: radial-gradient(circle, rgba(79, 70, 229, .12), transparent 70%);
    transform: scale(.6); opacity: 0; transition: transform .5s ease, opacity .5s ease;
  }
  .mob-cost-card:hover { transform: translateY(-6px); border-color: transparent; box-shadow: 0 30px 56px -30px rgba(59, 91, 245, .45); }
  .mob-cost-card:hover::after { transform: scale(1); opacity: 1; }
  .mob-cost-icon { transition: transform .3s ease; }
  .mob-cost-card:hover .mob-cost-icon { transform: rotate(-8deg) scale(1.08); }

  /* ---------- FAQ ---------- */
  .mob-faq-item { transition: border-color .25s ease, box-shadow .25s ease; }
  .mob-faq-item.is-open { box-shadow: 0 20px 44px -26px rgba(59, 91, 245, .4); }
  .mob-faq-item.is-open .mob-faq-icon { background: var(--mob-grad); color: #fff; border-color: transparent; }

  /* ---------- CTA ---------- */
  .mob-cta-card { isolation: isolate; }
  .mob-cta-inner { z-index: 1; }
  .mob-cta-card::after {
    content: ""; position: absolute; z-index: 0; inset: 0; pointer-events: none;
    background: radial-gradient(circle at 10% 0%, rgba(109, 74, 255, .45), transparent 45%), radial-gradient(circle at 95% 100%, rgba(14, 165, 233, .35), transparent 45%);
    animation: mob-breathe 8s ease-in-out infinite alternate;
  }
  @keyframes mob-breathe { to { opacity: .55; } }
  .mob-cta-card .mob-btn-primary { animation: mob-pulse 2.8s ease-in-out infinite; }
  @keyframes mob-pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(129, 140, 248, .5); } 50% { box-shadow: 0 0 0 12px rgba(129, 140, 248, 0); } }

  /* ---------- responsive ---------- */
  @media (max-width: 768px) {
    .mob-criteria-card:hover, .mob-cost-card:hover { transform: none; }
    .mob-criteria-card::after { font-size: 32px; right: 16px; top: 16px; }
    .mob-callout-note { border-radius: 16px; }
    .mob-process-sec .mob-line-item::before { left: -10px; }
  }
  @media (prefers-reduced-motion: reduce) {
    .mob-page *, .mob-page *::before, .mob-page *::after { animation: none !important; transition: none !important; }
    .mob-rv { opacity: 1; transform: none; }
  }
</style>

<div class="mob-page">

  <!-- =========================================================
       1. HERO SECTION
       ========================================================= -->
  <section class="mob-hero-sec">
    <span class="mob-hero-orb mob-hero-orb--a" aria-hidden="true"></span>
    <span class="mob-hero-orb mob-hero-orb--b" aria-hidden="true"></span>
    <div class="mob-wrap">
      <div class="mob-hero-grid">
        
        <!-- Left: Hero Text & Call to Action -->
        <div class="mob-hero-content">
          <!-- <div class="mob-eyebrow">
            <span class="mob-eyebrow-dot"></span>
            <span>Mobile App Development &middot; Kerala &amp; Gulf</span>
          </div> -->

          <h1>Mobile app development in <span class="mob-gradient-text"> Kerala for Android and iOS</span></h1>

          <p class="mob-hero-lead">
            We plan, design and manage Android and iOS apps for hospitals and businesses in Kerala and the Gulf. The coding itself is done by a partner development team we work with closely, and Digibeat stays your single point of contact from planning to store launch and after. We’d rather tell you that up front than hide it.
          </p>

          <div class="mob-hero-actions">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="mob-btn mob-btn-primary">
              <span>Discuss your app idea &rarr;</span>
            </a>
            
          </div>

          <div class="mob-hero-pills">
            <span class="mob-hero-pills-label">
              <span class="mob-label-full">Supported Ecosystems:</span>
              <span class="mob-label-short">Ecosystems:</span>
            </span>
            <span class="mob-pill apple">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.97 6.47c.61-.75 1.04-1.8 0.92-2.85-.9.04-1.99.6-2.64 1.35-.56.64-1.06 1.71-0.92 2.74 1 .08 2.03-.51 2.64-1.24z"/></svg>
              iOS <span class="mob-pill-sub">&middot; App Store</span>
            </span>
            <span class="mob-pill android">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M17.523 15.3414c-.5511 0-.9993-.4486-.9993-.9997s.4482-.9993.9993-.9993c.551 0 .9993.4482.9993.9993.0001.5511-.4483.9997-.9993.9997m-11.046 0c-.5511 0-.9993-.4486-.9993-.9997s.4482-.9993.9993-.9993c.5511 0 .9993.4482.9993.9993 0 .5511-.4482.9997-.9993.9997m11.4045-6.02l1.9973-3.4592a.416.416 0 00-.1521-.5676.416.416 0 00-.5676.1521l-2.0223 3.503C15.5902 8.4116 13.8533 8.125 12 8.125c-1.8533 0-3.5902.2866-5.1368.8247L4.8409 5.4467a.4161.4161 0 00-.5677-.1521.4157.4157 0 00-.1521.5676l1.9973 3.4592C2.6889 11.1867.3432 14.6589 0 18.761h24c-.3432-4.1021-2.6889-7.5743-6.1185-9.4396"/></svg>
              Android <span class="mob-pill-sub">&middot; Play Store</span>
            </span>
            <span class="mob-pill flutter">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                <path d="M14.314 0L2.3 12l3.7 3.7L21.684.013h-7.37zm0 11.072L7.857 17.53l6.47 6.47H21.7l-6.46-6.468 6.46-6.46h-7.386z"/>
              </svg>
              Flutter <span class="mob-pill-sub">&middot; One Codebase</span>
            </span>
          </div>
        </div>

        <!-- Right: Mobile App Showcase Image -->
        <div class="mob-hero-media">
          <div class="mob-hero-card">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/elite-app.webp'); ?>" alt="Mobile app development in Kerala for Android and iOS" width="1055" height="1491" loading="eager">
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       2. APP VS BETTER WEBSITE SECTION
       ========================================================= -->
  <section class="mob-choice-sec">
    <div class="mob-wrap">
      
      <div class="mob-sec-head">
        <!-- <span class="mob-sec-badge">Honest Guidance</span> -->
        <h2>Do you need an app or a better website?</h2>
        <p>
          Many businesses that ask for an app need a fast mobile website first. A website works for everyone who searches for you, while an app only works for people who install it.
        </p><br>
        <p>An app makes sense when:</p>
      </div>

      <div class="mob-criteria-grid">
        <!-- Criteria 1 -->
        <div class="mob-criteria-card">
          <div class="mob-criteria-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
          <h3>People use it often</h3>
          <p>
            Patients checking reports, customers reordering, staff logging work.
          </p>
        </div>

        <!-- Criteria 2 -->
        <div class="mob-criteria-card">
          <div class="mob-criteria-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/></svg>
          </div>
          <h3>It needs phone features</h3>
          <p>
            Notifications, the camera, location or offline use.
          </p>
        </div>

        <!-- Criteria 3 -->
        <div class="mob-criteria-card">
          <div class="mob-criteria-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <h3>You already have the users</h3>
          <p>
            Patients, students or members who will install it because they deal with you regularly.
          </p>
        </div>
      </div>

      <!-- Honest Advice Banner (36px icon) -->
      <div class="mob-callout-note">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
        <span>We’ll give you an honest view in the first call. If a better website will do the job for less, we’ll say so.</span>
      </div>

    </div>
  </section>

  <!-- =========================================================
       3. HOW AN APP PROJECT RUNS
       ========================================================= -->
  <section class="mob-process-sec">
    <div class="mob-wrap">
      
      <div class="mob-sec-head">
        <!-- <span class="mob-sec-badge">Delivery Process</span> -->
        <h2>How an app project runs</h2>
        
      </div>

      <div class="mob-split-grid">
        
        <!-- Left Side: Mobile App Project Mockup Image -->
        <div class="mob-split-media">
          <div class="mob-split-img-card">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/snims-app.webp'); ?>" alt="Mobile app development process and test builds" width="1086" height="1448" loading="lazy">
            
          </div>
        </div>

        <!-- Right Side: Step-by-Step Toggle Accordion -->
        <div class="mob-split-content">
          <div class="mob-line-accordion">

            <!-- Step 1: Scoping -->
            <div class="mob-line-item is-open">
              <button type="button" class="mob-line-btn" aria-expanded="true">
                <span class="mob-line-title">
                  <span class="mob-line-num">01</span>
                  <span>Scoping</span>
                </span>
                <span class="mob-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none"><line x1="5" y1="12" x2="19" y2="12"/><line class="v-line" x1="12" y1="5" x2="12" y2="19"/></svg>
                </span>
              </button>
              <div class="mob-line-body" style="max-height: none; opacity: 1;">
                <div class="mob-line-inner">
                  <p>We define the features, screens and integrations with you, and fix the price.</p>
                </div>
              </div>
            </div>

            <!-- Step 2: Design -->
            <div class="mob-line-item">
              <button type="button" class="mob-line-btn" aria-expanded="false">
                <span class="mob-line-title">
                  <span class="mob-line-num">02</span>
                  <span>Design</span>
                </span>
                <span class="mob-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none"><line x1="5" y1="12" x2="19" y2="12"/><line class="v-line" x1="12" y1="5" x2="12" y2="19"/></svg>
                </span>
              </button>
              <div class="mob-line-body">
                <div class="mob-line-inner">
                  <p>Our design team designs every screen in Figma for your approval before any code is written.</p>
                </div>
              </div>
            </div>

            <!-- Step 3: Development -->
            <div class="mob-line-item">
              <button type="button" class="mob-line-btn" aria-expanded="false">
                <span class="mob-line-title">
                  <span class="mob-line-num">03</span>
                  <span>Development</span>
                </span>
                <span class="mob-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none"><line x1="5" y1="12" x2="19" y2="12"/><line class="v-line" x1="12" y1="5" x2="12" y2="19"/></svg>
                </span>
              </button>
              <div class="mob-line-body">
                <div class="mob-line-inner">
                  <p>One codebase for Android and iOS, built in Flutter, React Native or native. You get a test version on your own phone every week or two, so you see progress as it happens.</p>
                </div>
              </div>
            </div>

            <!-- Step 4: Store launch -->
            <div class="mob-line-item">
              <button type="button" class="mob-line-btn" aria-expanded="false">
                <span class="mob-line-title">
                  <span class="mob-line-num">04</span>
                  <span>Store launch</span>
                </span>
                <span class="mob-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none"><line x1="5" y1="12" x2="19" y2="12"/><line class="v-line" x1="12" y1="5" x2="12" y2="19"/></svg>
                </span>
              </button>
              <div class="mob-line-body">
                <div class="mob-line-inner">
                  <p>We prepare your Play Store and App Store listings, screenshots and descriptions, and handle submission and review.</p>
                </div>
              </div>
            </div>

            <!-- Step 5: Support -->
            <div class="mob-line-item">
              <button type="button" class="mob-line-btn" aria-expanded="false">
                <span class="mob-line-title">
                  <span class="mob-line-num">05</span>
                  <span>Support</span>
                </span>
                <span class="mob-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none"><line x1="5" y1="12" x2="19" y2="12"/><line class="v-line" x1="12" y1="5" x2="12" y2="19"/></svg>
                </span>
              </button>
              <div class="mob-line-body">
                <div class="mob-line-inner">
                  <p>Bug fixes, updates for new Android and iOS versions, and new features on a support plan.</p>
                </div>
              </div>
            </div>

          </div>

          <!-- Timeline Banner -->
          <div class="mob-timeline-banner">
            <div class="mob-timeline-info">
              <div class="mob-timeline-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              </div>
              <div class="mob-timeline-text">
                <strong>Typical Timeline:</strong>
                <span>4 weeks for a simple app, 5+ weeks for one connected to your existing systems.</span>
              </div>
            </div>
            
          </div>

        </div>

      </div>

    </div>
  </section>

  <!-- =========================================================
       4. THE TECHNOLOGY WE BUILD APPS WITH
       ========================================================= -->
  <section class="mob-tech-sec">
    <div class="mob-wrap">
      
      <div class="mob-sec-head">
        <!-- <span class="mob-sec-badge">Engineering &amp; Tools</span> -->
        <h2>The technology we build apps with</h2>
        <p>
          We build most apps with one codebase for Android and iOS, so you pay for one app instead of two and updates reach both stores at the same time. Here’s what we use and why.
        </p>
      </div>

      <div class="mob-tech-grid">
        
        <!-- 1. Flutter -->
        <div class="mob-tech-card" tabindex="0" role="button" aria-label="Flutter technology details">
          <div class="mob-tech-top">
            <div class="mob-tech-logo-wrap">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo/flutter.png'); ?>" alt="Flutter Logo" width="24" height="24" loading="lazy">
          </div>
            <span class="mob-tech-job">App (Android &amp; iOS)</span>
          </div>
          <h3>Flutter, React Native</h3>
          <div class="mob-tech-why">
            <div class="mob-tech-why-label">Why we use it</div>
            One codebase for both platforms, with smooth screens on low-cost Android phones
          </div>
        </div>

        <!-- 2. Kotlin & Swift -->
        <div class="mob-tech-card" tabindex="0" role="button" aria-label="Kotlin and Swift technology details">
          <div class="mob-tech-top">
            <div class="mob-tech-logo-wrap">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="#F05138"><path d="M21.94 13.11c-.04.09-.79 1.57-2.18 3.03C17.38 18.66 14.37 20 11.23 20c-4.48 0-8.24-2.82-9.67-6.84-.04-.12-.06-.24-.06-.37 0-.32.14-.63.38-.83.37-.32.93-.28 1.25.1 1.15 1.34 2.89 2.19 4.87 2.19 1.17 0 2.27-.3 3.22-.85-1.57-.42-2.92-1.35-3.83-2.61-1.39-1.92-1.63-4.48-.63-6.61.16-.34.45-.6.82-.7.37-.1.76-.02 1.05.21 1.75 1.38 3.96 2.21 6.37 2.21 1.1 0 2.15-.17 3.13-.5.12-.04.25-.06.37-.06.35 0 .68.16.89.44.3.39.26.96-.11 1.3-.96.88-2.15 1.48-3.46 1.75 1.35.31 2.8.31 4.19-.01.48-.11.96.19 1.07.67.12.49-.18.97-.67 1.08z"/></svg>
            </div>
            <span class="mob-tech-job">Native Features</span>
          </div>
          <h3>Kotlin (Android), Swift (iOS)</h3>
          <div class="mob-tech-why">
            <div class="mob-tech-why-label">Why we use it</div>
            For apps that need deep access to the phone’s hardware
          </div>
        </div>

        <!-- 3. Laravel (PHP) -->
        <div class="mob-tech-card" tabindex="0" role="button" aria-label="Laravel technology details">
          <div class="mob-tech-top">
             <div class="mob-tech-logo-wrap">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo/laravel.svg'); ?>" alt="Laravel Logo" width="24" height="24" loading="lazy">
          </div>
            <span class="mob-tech-job">Server &amp; Admin Panel</span>
          </div>
          <h3>Laravel (PHP)</h3>
          <div class="mob-tech-why">
            <div class="mob-tech-why-label">Why we use it</div>
            The same stack as our web applications, so the app and website can share one system
          </div>
        </div>

        <!-- 4. MySQL & Firebase -->
        <div class="mob-tech-card" tabindex="0" role="button" aria-label="Database technology details">
          <div class="mob-tech-top">
             <div class="mob-tech-logo-wrap">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo/mysql.svg'); ?>" alt="Database Logo" width="24" height="24" loading="lazy">
          </div>
            <span class="mob-tech-job">Database</span>
          </div>
          <h3>MySQL, Firebase</h3>
          <div class="mob-tech-why">
            <div class="mob-tech-why-label">Why we use it</div>
            Reliable storage for bookings, users and records
          </div>
        </div>

        <!-- 5. Firebase Cloud Messaging -->
        <div class="mob-tech-card" tabindex="0" role="button" aria-label="Firebase Cloud Messaging technology details">
          <div class="mob-tech-top">
             <div class="mob-tech-logo-wrap">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo/firebase.png'); ?>" alt="Flutter Logo" width="24" height="24" loading="lazy">
          </div>
            <span class="mob-tech-job">Notifications</span>
          </div>
          <h3>Firebase Cloud Messaging</h3>
          <div class="mob-tech-why">
            <div class="mob-tech-why-label">Why we use it</div>
            Appointment reminders and order updates on both Android and iOS
          </div>
        </div>

        <!-- 6. Razorpay -->
        <div class="mob-tech-card" tabindex="0" role="button" aria-label="Razorpay technology details">
          <div class="mob-tech-top">
            <div class="mob-tech-logo-wrap">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo/razorpay.png'); ?>" alt="Flutter Logo" width="24" height="24" loading="lazy">
          </div>
            <span class="mob-tech-job">Payments</span>
          </div>
          <h3>Razorpay</h3>
          <div class="mob-tech-why">
            <div class="mob-tech-why-label">Why we use it</div>
            UPI, cards and net banking inside the app
          </div>
        </div>

        <!-- 7. Google Maps -->
        <div class="mob-tech-card" tabindex="0" role="button" aria-label="Google Maps technology details">
          <div class="mob-tech-top">
            <div class="mob-tech-logo-wrap">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="#EA4335"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
            </div>
            <span class="mob-tech-job">Maps &amp; Location</span>
          </div>
          <h3>Google Maps</h3>
          <div class="mob-tech-why">
            <div class="mob-tech-why-label">Why we use it</div>
            Directions to your hospital or tracking for field staff
          </div>
        </div>

        <!-- 8. Figma -->
        <div class="mob-tech-card" tabindex="0" role="button" aria-label="Figma technology details">
          <div class="mob-tech-top">
            <div class="mob-tech-logo-wrap">
              <svg width="24" height="24" viewBox="0 0 24 24"><path d="M8 24c2.2 0 4-1.8 4-4v-4H8c-2.2 0-4 1.8-4 4s1.8 4 4 4z" fill="#0ACF83"/><path d="M4 12c0-2.2 1.8-4 4-4h4v8H8c-2.2 0-4-1.8-4-4z" fill="#A259FF"/><path d="M4 4c0-2.2 1.8-4 4-4h4v8H8C5.8 8 4 6.2 4 4z" fill="#F24E1E"/><path d="M12 0h4c2.2 0 4 1.8 4 4s-1.8 4-4 4h-4V0z" fill="#FF7262"/><path d="M20 12c0 2.2-1.8 4-4 4s-4-1.8-4-4 1.8-4 4-4 4 1.8 4 4z" fill="#1ABCFE"/></svg>
            </div>
            <span class="mob-tech-job">Design</span>
          </div>
          <h3>Figma</h3>
          <div class="mob-tech-why">
            <div class="mob-tech-why-label">Why we use it</div>
            You see and approve every screen before coding starts
          </div>
        </div>

        <!-- 9. TestFlight & Google Play Console -->
        <div class="mob-tech-card" tabindex="0" role="button" aria-label="Testing and Release technology details">
          <div class="mob-tech-top">
             <div class="mob-tech-logo-wrap">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo/testflight.jpg'); ?>" alt="Flutter Logo" width="24" height="24" loading="lazy">
          </div>
            <span class="mob-tech-job">Testing &amp; Release</span>
          </div>
          <h3>TestFlight, Google Play Console</h3>
          <div class="mob-tech-why">
            <div class="mob-tech-why-label">Why we use it</div>
            Test versions on your own phone, then store submission
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- =========================================================
       5. WHAT IT COSTS TO RUN AN APP
       ========================================================= -->
  <section class="mob-costs-sec">
    <div class="mob-wrap">
      
      <div class="mob-sec-head">
        <!-- <span class="mob-sec-badge">Annual Ownership</span> -->
        <h2>What it costs to run an app</h2>
        <p>Beyond the build, three costs come up every year:</p>
      </div>

      <div class="mob-costs-grid">
        <!-- Cost 1 -->
        <div class="mob-cost-card">
          <div class="mob-cost-icon accounts">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          </div>
          <h3>Store accounts</h3>
          <p>
            Apple charges USD 99 a year for a developer account. Google Play charges a one-time USD 25. Both are in your organisation’s name.
          </p>
        </div>

        <!-- Cost 2 -->
        <div class="mob-cost-card">
          <div class="mob-cost-icon server">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>
          </div>
          <h3>Server and notifications</h3>
          <p>
            If the app stores data or sends notifications, it needs a server or a service like Firebase.
          </p>
        </div>

        <!-- Cost 3 -->
        <div class="mob-cost-card">
          <div class="mob-cost-icon updates">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
          </div>
          <h3>Yearly updates</h3>
          <p>
            Google and Apple ask apps to support newer phone software every year. An app that isn’t updated can be hidden from new phones, so we cover this on the support plan.
          </p>
        </div>
      </div>

    </div>
  </section>

  <!-- =========================================================
       6. FREQUENTLY ASKED QUESTIONS
       ========================================================= -->
  <section class="mob-faq-sec">
    <div class="mob-wrap">
      
      <div class="mob-sec-head">
        <!-- <span class="mob-sec-badge">Got Questions?</span> -->
        <h2>Frequently Asked Questions</h2>
        <p>Everything you need to know about pricing, timelines, code ownership and ongoing maintenance.</p>
      </div>

      <div class="mob-faq-container" style="max-width: 960px; margin: 0 auto;">
        
        <!-- Category 1: Costs & Timelines -->
        <div class="mob-faq-category">
          
          <div class="mob-faq-list">
            
            <!-- FAQ 1 -->
            <div class="mob-faq-item is-open">
              <button class="mob-faq-trigger" type="button" aria-expanded="true">
                <span>How much does a mobile app cost?</span>
                <span class="mob-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="mob-faq-content" style="max-height: none; opacity: 1;">
                <div class="mob-faq-inner">
                  Digibeat’s apps start from ₹75,000. The cost depends on the number of screens, the types of user (for example patients, doctors and admin), and whether the app connects to systems you already use. We fix the price after scoping, before design starts.
                </div>
              </div>
            </div>

            <!-- FAQ 2 -->
            <div class="mob-faq-item">
              <button class="mob-faq-trigger" type="button" aria-expanded="false">
                <span>How long does it take to build an app?</span>
                <span class="mob-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="mob-faq-content">
                <div class="mob-faq-inner">
                  A simple app usually takes 4 weeks from approved designs to store launch. Apps that connect to hospital software or an existing web application take longer, and we give you a timeline with the quote.
                </div>
              </div>
            </div>

            <!-- FAQ 3 -->
            <div class="mob-faq-item">
              <button class="mob-faq-trigger" type="button" aria-expanded="false">
                <span>Who builds the app, and who do I deal with?</span>
                <span class="mob-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="mob-faq-content">
                <div class="mob-faq-inner">
                  Digibeat handles all the process from scoping, design, coding, project management, testing, store launch and support, so you deal with one team in Kozhikode from start to finish.
                </div>
              </div>
            </div>

            <!-- FAQ 4 -->
            <div class="mob-faq-item">
              <button class="mob-faq-trigger" type="button" aria-expanded="false">
                <span>Who owns the app and its code?</span>
                <span class="mob-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="mob-faq-content">
                <div class="mob-faq-inner">
                  You do. The Play Store and App Store accounts are set up in your organisation’s name, and the source code is handed over to you in your own code repository (if required) when the project is paid for.
                </div>
              </div>
            </div>

            <!-- FAQ 5 -->
            <div class="mob-faq-item">
              <button class="mob-faq-trigger" type="button" aria-expanded="false">
                <span>Should my app be native or cross-platform?</span>
                <span class="mob-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="mob-faq-content">
                <div class="mob-faq-inner">
                  For most business and hospital apps, a cross-platform app (one codebase for Android and iOS) costs less and is quicker to build and update. Native apps make sense when the app relies heavily on phone hardware or needs top performance. We’ll recommend one during scoping.
                </div>
              </div>
            </div>

            <!-- FAQ 6 -->
            <div class="mob-faq-item">
              <button class="mob-faq-trigger" type="button" aria-expanded="false">
                <span>Can the app connect to our hospital software or website?</span>
                <span class="mob-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="mob-faq-content">
                <div class="mob-faq-inner">
                  Usually, yes, if your hospital software (HMS) or website offers an API. We check this during scoping and include the connection in the quote.
                </div>
              </div>
            </div>

            <!-- FAQ 7 -->
            <div class="mob-faq-item">
              <button class="mob-faq-trigger" type="button" aria-expanded="false">
                <span>What happens after the app is launched?</span>
                <span class="mob-faq-icon" aria-hidden="true">+</span>
              </button>
              <div class="mob-faq-content">
                <div class="mob-faq-inner">
                  We fix bugs free for the first 30 days. After that, a support plan covers updates for new Android and iOS versions, small changes and new features.
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- =========================================================
       7. BOTTOM CALL TO ACTION
       ========================================================= -->
  <section class="mob-cta-sec">
    <div class="mob-wrap">
      <div class="mob-cta-card">
        <div class="mob-cta-inner">
          <h2>Have an app idea in mind?</h2>
          <p>
            Tell us about your app idea, who will use it, and the key features you need. We’ll give you an honest view in the first call and provide a fixed quote.
          </p>
          <div class="mob-cta-actions">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="mob-btn mob-btn-primary">
              <span>Discuss your app idea &rarr;</span>
            </a>
            <a href="https://wa.me/919744888874?text=Hi%20Digibeat,%20I%20want%20to%20discuss%20a%20mobile%20app%20project" target="_blank" rel="noopener" class="mob-btn mob-btn-wa">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2z"/></svg>
              <span>Chat on WhatsApp</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<script>
(function() {
  // 1. Interactive Tech Grid: tap on mobile or click to toggle active highlight
  var techCards = document.querySelectorAll('.mob-tech-card');
  techCards.forEach(function(card) {
    card.addEventListener('click', function() {
      var isCurrentlyActive = card.classList.contains('is-active');
      techCards.forEach(function(c) { c.classList.remove('is-active'); });
      if (!isCurrentlyActive) {
        card.classList.add('is-active');
      }
    });
    card.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        card.click();
      }
    });
  });

  // 2. Process Line Accordion Toggle (How an app project runs)
  var lineButtons = document.querySelectorAll('.mob-line-btn');
  var defaultLineOpen = document.querySelector('.mob-line-item.is-open .mob-line-body');
  if (defaultLineOpen) {
    defaultLineOpen.style.maxHeight = defaultLineOpen.scrollHeight + 'px';
  }

  lineButtons.forEach(function(button) {
    button.addEventListener('click', function() {
      var item = this.closest('.mob-line-item');
      var body = item ? item.querySelector('.mob-line-body') : null;
      var accordion = this.closest('.mob-line-accordion');
      var isOpen = item.classList.contains('is-open');

      if (accordion) {
        accordion.querySelectorAll('.mob-line-item').forEach(function(other) {
          if (other !== item && other.classList.contains('is-open')) {
            other.classList.remove('is-open');
            var otherBtn = other.querySelector('.mob-line-btn');
            var otherBody = other.querySelector('.mob-line-body');
            if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
            if (otherBody) otherBody.style.maxHeight = '0px';
          }
        });
      }

      if (isOpen) {
        item.classList.remove('is-open');
        this.setAttribute('aria-expanded', 'false');
        if (body) body.style.maxHeight = '0px';
      } else {
        item.classList.add('is-open');
        this.setAttribute('aria-expanded', 'true');
        if (body) body.style.maxHeight = body.scrollHeight + 'px';
      }
    });
  });

  // 3. Smooth Animated Accordion for Frequently Asked Questions (FAQ)
  function initMobFaq() {
    var faqItems = document.querySelectorAll('.mob-faq-item');
    if (!faqItems.length) return;

    // Set initial height on open FAQ items to none so content & bottom padding are never clipped
    faqItems.forEach(function (item) {
      var content = item.querySelector('.mob-faq-content');
      if (item.classList.contains('is-open') && content) {
        content.style.maxHeight = 'none';
      }
    });

    var faqTriggers = document.querySelectorAll('.mob-faq-trigger');
    faqTriggers.forEach(function (trigger) {
      trigger.addEventListener('click', function () {
        var item = this.closest('.mob-faq-item');
        var content = item ? item.querySelector('.mob-faq-content') : null;
        var category = this.closest('.mob-faq-list');
        var isOpen = item.classList.contains('is-open');

        // Close other open items in the same category smoothly
        if (category) {
          category.querySelectorAll('.mob-faq-item').forEach(function (sib) {
            if (sib !== item && sib.classList.contains('is-open')) {
              var sibContent = sib.querySelector('.mob-faq-content');
              if (sibContent) {
                sibContent.style.maxHeight = sibContent.scrollHeight + 'px';
                sibContent.offsetHeight; // force reflow
                sib.classList.remove('is-open');
                var sibBtn = sib.querySelector('.mob-faq-trigger');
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
            var content = item.querySelector('.mob-faq-content');
            if (content) {
              content.style.maxHeight = 'none';
            }
          }
        });
      }, 150);
    });
  }
  initMobFaq();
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
      "name": "How much does a mobile app cost?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Digibeat’s apps start from ₹75,000. The cost depends on the number of screens, the types of user (for example patients, doctors and admin), and whether the app connects to systems you already use. We fix the price after scoping, before design starts."
      }
    },
    {
      "@type": "Question",
      "name": "How long does it take to build an app?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A simple app usually takes 4 weeks from approved designs to store launch. Apps that connect to hospital software or an existing web application take longer, and we give you a timeline with the quote."
      }
    },
    {
      "@type": "Question",
      "name": "Who builds the app, and who do I deal with?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Digibeat handles all the process from scoping, design, coding, project management, testing, store launch and support, so you deal with one team in Kozhikode from start to finish."
      }
    },
    {
      "@type": "Question",
      "name": "Who owns the app and its code?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "You do. The Play Store and App Store accounts are set up in your organisation’s name, and the source code is handed over to you in your own code repository (if required) when the project is paid for."
      }
    },
    {
      "@type": "Question",
      "name": "Should my app be native or cross-platform?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "For most business and hospital apps, a cross-platform app (one codebase for Android and iOS) costs less and is quicker to build and update. Native apps make sense when the app relies heavily on phone hardware or needs top performance. We’ll recommend one during scoping."
      }
    },
    {
      "@type": "Question",
      "name": "Can the app connect to our hospital software or website?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Usually, yes, if your hospital software (HMS) or website offers an API. We check this during scoping and include the connection in the quote."
      }
    },
    {
      "@type": "Question",
      "name": "What happens after the app is launched?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We fix bugs free for the first 30 days. After that, a support plan covers updates for new Android and iOS versions, small changes and new features."
      }
    }
  ]
}
</script>

<script>
// ===== Design refresh: scroll reveal =====
(function () {
  if (!('IntersectionObserver' in window)) return;
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var groups = ['.mob-sec-head', '.mob-criteria-card', '.mob-callout-note', '.mob-split-media', '.mob-line-accordion', '.mob-timeline-banner', '.mob-tech-card', '.mob-cost-card', '.mob-faq-category', '.mob-cta-card'];
  var els = [];
  groups.forEach(function (sel) {
    document.querySelectorAll('.mob-page ' + sel).forEach(function (el, i) {
      if (el.closest('.mob-hero-sec')) return;
      el.classList.add('mob-rv');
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