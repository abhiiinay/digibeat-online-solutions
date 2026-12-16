<?php
/**
 * Template Name: Healthcare - Ayurveda & Homoeopathy
 * Slug: ayurveda
 * URL: /healthcare/ayurveda/
 */
$pageTitle   = "Ayurveda and homoeopathy website design for Kerala centres — Digibeat";
$pageDesc    = "Digibeat designs websites for Ayurveda hospitals, wellness centres and homoeopathy clinics in Kerala, with treatment programme pages, doctor profiles and enquiry forms built for patients travelling from abroad.";
$active_page = 'healthcare';

include get_template_directory() . '/header.php';
?>

<style>
  :root {
    --ay-bg: #FFFFFF;
    --ay-bg-soft: #F8FAFC;
    --ay-ink: #0B1324;
    --ay-body: #475569;
    --ay-muted: #64748B;
    --ay-teal: #0D9488;
    --ay-teal-dark: #0F766E;
    --ay-teal-light: #F0FDFA;
    --ay-teal-border: #CCFBF1;
    --ay-accent: #3B5BF5;
    --ay-card: #FFFFFF;
    --ay-line: #E2E8F0;
  }

  .ay-page {
    background-color: var(--ay-bg);
    color: var(--ay-ink);
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    min-height: 100vh;
    overflow-x: clip;
  }
  .ay-page * {
    box-sizing: border-box;
  }
  .ay-wrap {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* Breadcrumbs */
  .ay-crumb {
    font-size: 13px;
    color: var(--ay-muted);
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .ay-crumb a {
    color: var(--ay-teal);
    text-decoration: none;
    font-weight: 500;
  }
  .ay-crumb a:hover {
    text-decoration: underline;
  }

  /* Hero Section */
  .ay-hero {
    padding: 72px 0 56px;
    background: radial-gradient(circle at top right, rgba(13, 148, 136, 0.06) 0%, transparent 60%);
    border-bottom: 1px solid var(--ay-line);
  }
  .ay-hero-inner {
    max-width: 980px;
  }
  .ay-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    background: var(--ay-teal-light);
    border: 1px solid var(--ay-teal-border);
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    color: var(--ay-teal-dark);
    margin-bottom: 24px;
    letter-spacing: 0.02em;
  }
  .ay-badge-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--ay-teal);
    display: inline-block;
  }
  .ay-hero h1 {
    font-size: clamp(32px, 4.2vw, 54px);
    font-weight: 750;
    line-height: 1.16;
    color: var(--ay-ink);
    margin: 0 0 24px;
    letter-spacing: -0.025em;
  }
  .ay-hero p.lead {
    font-size: clamp(17px, 1.9vw, 20px);
    line-height: 1.65;
    color: var(--ay-body);
    margin: 0 0 18px;
    font-weight: 450;
  }
  .ay-hero p.secondary-lead {
    font-size: 16px;
    line-height: 1.65;
    color: var(--ay-muted);
    margin: 0 0 16px;
  }
  .ay-hero p.clients-note {
    font-size: 15px;
    line-height: 1.6;
    color: var(--ay-ink);
    font-weight: 500;
    padding: 12px 18px;
    background: #F8FAFC;
    border-left: 3px solid var(--ay-teal);
    border-radius: 0 8px 8px 0;
    margin: 22px 0 32px;
  }
  .ay-hero p.clients-note strong {
    color: var(--ay-teal-dark);
  }

  /* CTAs */
  .ay-ctas {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    align-items: center;
  }
  .ay-btn-main {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--ay-teal);
    color: #ffffff !important;
    padding: 16px 30px;
    border-radius: 12px;
    font-size: 15.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 14px rgba(13, 148, 136, 0.28);
  }
  .ay-btn-main:hover {
    background: var(--ay-teal-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(13, 148, 136, 0.38);
  }
  .ay-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #ffffff;
    color: var(--ay-ink) !important;
    border: 1px solid var(--ay-line);
    padding: 16px 28px;
    border-radius: 12px;
    font-size: 15.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
  }
  .ay-btn-secondary:hover {
    border-color: #CBD5E1;
    background: #F8FAFC;
    transform: translateY(-1px);
  }
  .ay-btn-whatsapp {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #25D366;
    color: #ffffff !important;
    padding: 16px 28px;
    border-radius: 12px;
    font-size: 15.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 4px 14px rgba(37, 211, 102, 0.25);
  }
  .ay-btn-whatsapp:hover {
    background: #20bd5a;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.35);
  }

  /* Highlights Banner */
  .ay-highlights-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-top: 48px;
    padding-top: 36px;
    border-top: 1px solid var(--ay-line);
  }
  .ay-hl-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
  }
  .ay-hl-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: var(--ay-teal-light);
    color: var(--ay-teal);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .ay-hl-text strong {
    display: block;
    font-size: 14.5px;
    color: var(--ay-ink);
    margin-bottom: 2px;
  }
  .ay-hl-text span {
    font-size: 12.5px;
    color: var(--ay-muted);
    line-height: 1.4;
  }

  /* Client Logos Bar */
  .ay-logos-section {
    padding: 44px 0 48px;
    background: #ffffff;
    border-bottom: 1px solid var(--ay-line);
  }
  .ay-logos-title {
    text-align: center;
    font-size: 13.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--ay-muted);
    margin-bottom: 28px;
  }
  .ay-logos-grid {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 32px;
    flex-wrap: wrap;
  }
  .ay-logo-wrap {
    padding: 24px 44px;
    background: #ffffff;
    border: 1px solid var(--ay-line);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 125px;
    width: 320px;
    max-width: 100%;
    box-shadow: 0 4px 16px -4px rgba(11, 19, 36, 0.05);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .ay-logo-wrap:hover {
    border-color: var(--ay-teal);
    transform: translateY(-3px);
    box-shadow: 0 12px 28px -8px rgba(13, 148, 136, 0.16);
  }
  .ay-logo-wrap img {
    width: auto;
    display: block;
    object-fit: contain;
    transition: transform 0.25s ease;
  }
  .ay-logo-wrap:hover img {
    transform: scale(1.06);
  }
  .ay-logo-wrap img.logo-edhini {
    height: 64px;
    max-height: 68px;
    max-width: 220px;
  }
  .ay-logo-wrap img.logo-avp {
    height: 92px;
    max-height: 96px;
    max-width: 200px;
  }
  .ay-logo-wrap img.logo-sameeha {
    height: 72px;
    max-height: 76px;
    max-width: 210px;
  }

  /* General Section Styles */
  .ay-section {
    padding: 88px 0;
  }
  .ay-section-soft {
    background-color: var(--ay-bg-soft);
  }
  .ay-section-head {
    max-width: 840px;
    margin-bottom: 48px;
  }
  .ay-section-head.text-center {
    margin-left: auto;
    margin-right: auto;
    text-align: center;
  }
  .ay-section-tag {
    display: inline-block;
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--ay-teal);
    margin-bottom: 12px;
  }
  .ay-section-head h2 {
    font-size: clamp(28px, 3.4vw, 42px);
    font-weight: 750;
    line-height: 1.22;
    letter-spacing: -0.02em;
    color: var(--ay-ink);
    margin: 0 0 16px;
  }
  .ay-section-head p.lead {
    font-size: clamp(16px, 1.8vw, 18.5px);
    line-height: 1.65;
    color: var(--ay-body);
    margin: 0;
  }

  /* Testimonial Section */
  .ay-testi-wrap {
    max-width: 980px;
    margin: 0 auto;
    background: #ffffff;
    border: 1px solid var(--ay-line);
    border-radius: 24px;
    padding: 48px;
    box-shadow: 0 16px 40px -15px rgba(13, 148, 136, 0.1);
    position: relative;
  }
  .ay-testi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 12px;
  }
  .ay-testi-stars {
    display: flex;
    gap: 4px;
    color: #F59E0B;
  }
  .ay-testi-badge {
    background: #FEF3C7;
    color: #92400E;
    font-size: 12.5px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 999px;
  }
  .ay-testi-heading {
    font-size: clamp(22px, 2.5vw, 28px);
    font-weight: 750;
    color: var(--ay-ink);
    margin: 0 0 20px;
    letter-spacing: -0.015em;
  }
  .ay-testi-content {
    font-size: 16px;
    line-height: 1.8;
    color: var(--ay-body);
  }
  .ay-testi-content p {
    margin: 0 0 16px;
  }
  .ay-testi-content p:last-child {
    margin-bottom: 0;
  }
  .ay-testi-author-row {
    margin-top: 32px;
    padding-top: 24px;
    border-top: 1px solid var(--ay-line);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
  }
  .ay-testi-author-info {
    display: flex;
    align-items: center;
    gap: 18px;
  }
  .ay-testi-avatar {
    width: 84px;
    height: 84px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #E2E8F0;
    flex-shrink: 0;
    box-shadow: 0 6px 16px rgba(11, 19, 36, 0.1);
  }
  .ay-testi-author-text h4 {
    font-size: 18px;
    font-weight: 750;
    color: var(--ay-ink);
    margin: 0 0 4px;
  }
  .ay-testi-author-text p {
    font-size: 14px;
    color: var(--ay-muted);
    margin: 0 0 6px;
  }
  .ay-testi-site-link {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--ay-teal);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .ay-testi-site-link:hover {
    text-decoration: underline;
  }

  /* 2-Column Split Layout: Image on Left, Accordion on Right (matching hospital.php) */
  .ay-split-grid {
    display: grid;
    grid-template-columns: 0.95fr 1.05fr;
    gap: 52px;
    align-items: start;
  }
  .ay-split-media {
    position: -webkit-sticky;
    position: sticky;
    top: 110px;
    align-self: start;
    z-index: 2;
  }
  .ay-split-img-card {
    border-radius: 20px;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid var(--ay-line);
    box-shadow: 0 16px 36px -12px rgba(11, 19, 36, 0.1);
  }
  .ay-split-img-card img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
  }
  .ay-split-content {
    min-width: 0;
  }

  @media (max-width: 960px) {
    .ay-split-grid {
      grid-template-columns: 1fr;
      gap: 36px;
    }
    .ay-split-media {
      position: static;
      max-width: 560px;
      margin: 0 auto;
    }
  }

  /* Clean Line-Style Accordion / Toggle Format */
  .ay-line-accordion {
    width: 100%;
    margin: 0;
    border-bottom: 1px solid var(--ay-line);
  }
  .ay-line-item {
    border-top: 1px solid var(--ay-line);
    transition: background-color 0.2s ease;
  }
  .ay-line-btn {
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
  .ay-line-title {
    font-size: clamp(17px, 2.2vw, 20px);
    font-weight: 600;
    color: var(--ay-ink);
    letter-spacing: -0.015em;
    line-height: 1.35;
    transition: color 0.2s ease;
  }
  .ay-line-icon {
    width: 24px;
    height: 24px;
    min-width: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--ay-ink);
    transition: color 0.2s ease;
    flex-shrink: 0;
  }
  .ay-line-icon svg {
    width: 20px;
    height: 20px;
    stroke: currentColor;
    stroke-width: 1.8;
  }
  .ay-line-icon svg line.v-line {
    transform-origin: center;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
  }
  .ay-line-item.is-open .ay-line-icon svg line.v-line {
    transform: scaleY(0);
    opacity: 0;
  }

  /* Teal theme for What We Build */
  .ay-line-accordion--teal .ay-line-btn:hover .ay-line-title,
  .ay-line-accordion--teal .ay-line-item.is-open .ay-line-title {
    color: var(--ay-teal);
  }
  .ay-line-accordion--teal .ay-line-btn:hover .ay-line-icon,
  .ay-line-accordion--teal .ay-line-item.is-open .ay-line-icon {
    color: var(--ay-teal);
  }

  /* Blue / Accent theme for Process section */
  .ay-line-accordion--blue .ay-line-btn:hover .ay-line-title,
  .ay-line-accordion--blue .ay-line-item.is-open .ay-line-title {
    color: var(--ay-accent);
  }
  .ay-line-accordion--blue .ay-line-btn:hover .ay-line-icon,
  .ay-line-accordion--blue .ay-line-item.is-open .ay-line-icon {
    color: var(--ay-accent);
  }

  .ay-line-body {
    display: none;
    padding: 0 0 24px 0;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--ay-body);
    max-width: 860px;
  }
  .ay-line-item.is-open .ay-line-body {
    display: block;
  }
  .ay-line-body p {
    margin: 0 0 12px;
  }
  .ay-line-body p:last-child {
    margin-bottom: 0;
  }

  /* What we build - Feature Cards */
  .ay-build-section {
    padding: 88px 0;
  }
  .ay-build-category {
    margin-bottom: 56px;
  }
  .ay-build-category:last-child {
    margin-bottom: 0;
  }
  .ay-cat-head {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 2px solid var(--ay-line);
  }
  .ay-cat-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: var(--ay-teal-light);
    color: var(--ay-teal);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .ay-cat-head h3 {
    font-size: 24px;
    font-weight: 750;
    color: var(--ay-ink);
    margin: 0;
    letter-spacing: -0.015em;
  }
  .ay-features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
  }
  .ay-feat-card {
    background: #ffffff;
    border: 1px solid var(--ay-line);
    border-radius: 16px;
    padding: 28px;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
  }
  .ay-feat-card:hover {
    border-color: #CBD5E1;
    transform: translateY(-2px);
    box-shadow: 0 10px 24px -10px rgba(11, 19, 36, 0.08);
  }
  .ay-feat-card h4 {
    font-size: 17.5px;
    font-weight: 700;
    color: var(--ay-ink);
    margin: 0 0 10px;
    line-height: 1.35;
  }
  .ay-feat-card p {
    font-size: 14.5px;
    line-height: 1.65;
    color: var(--ay-body);
    margin: 0;
  }
  .ay-feat-card p strong {
    color: var(--ay-ink);
  }

  /* SEO Banner */
  .ay-seo-callout {
    background: linear-gradient(135deg, #064E3B 0%, #0F766E 100%);
    border-radius: 18px;
    padding: 28px 36px;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    margin-top: 32px;
    flex-wrap: wrap;
  }
  .ay-seo-callout-text h4 {
    font-size: 19px;
    font-weight: 700;
    margin: 0 0 6px;
    color: #ffffff;
  }
  .ay-seo-callout-text p {
    font-size: 14.5px;
    color: #E6FFFA;
    margin: 0;
  }
  .ay-seo-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ffffff;
    color: #064E3B !important;
    padding: 12px 24px;
    border-radius: 10px;
    font-size: 14.5px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s ease;
    white-space: nowrap;
  }
  .ay-seo-btn:hover {
    background: #F0FDFA;
    transform: translateY(-1px);
  }

  /* Website Screenshot Showcase */
  .ay-showcase-section {
    padding: 88px 0;
    background: #F8FAFC;
    border-top: 1px solid var(--ay-line);
    border-bottom: 1px solid var(--ay-line);
  }
  .ay-showcase-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
  }
  .ay-showcase-card {
    background: #ffffff;
    border: 1px solid var(--ay-line);
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: all 0.25s ease;
    box-shadow: 0 6px 20px -8px rgba(11, 19, 36, 0.05);
  }
  .ay-showcase-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 36px -12px rgba(13, 148, 136, 0.15);
    border-color: #CBD5E1;
  }
  .ay-showcase-img-wrap {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: #E2E8F0;
  }
  .ay-showcase-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    image-rendering: -webkit-optimize-contrast;
    image-rendering: high-quality;
    display: block;
    transition: transform 0.35s ease;
  }
  .ay-showcase-card:hover .ay-showcase-img-wrap img {
    transform: scale(1.03);
  }
  .ay-showcase-body {
    padding: 20px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ffffff;
  }
  .ay-showcase-body h3 {
    font-size: 18px;
    font-weight: 750;
    color: var(--ay-ink);
    margin: 0;
    width: 100%;
  }
  .ay-showcase-body h3 a {
    color: var(--ay-ink);
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    gap: 12px;
    transition: color 0.2s ease;
  }
  .ay-showcase-card:hover .ay-showcase-body h3 a {
    color: var(--ay-teal);
  }
  .ay-showcase-body h3 a svg {
    color: var(--ay-teal);
    flex-shrink: 0;
    transition: transform 0.2s ease;
  }
  .ay-showcase-card:hover .ay-showcase-body h3 a svg {
    transform: translate(2px, -2px);
  }

  /* Deployment Process (How we work with hospitals) */
  .ay-process-section {
    padding: 88px 0;
  }
  .ay-steps-grid {
    list-style: none;
    padding: 0;
    counter-reset: none;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
    margin-bottom: 36px;
  }
  .ay-step-card {
    background: #ffffff;
    border: 1px solid var(--ay-line);
    border-radius: 18px;
    padding: 32px 28px;
    position: relative;
    transition: all 0.2s ease;
  }
  .ay-step-card:hover {
    border-color: var(--ay-teal);
    transform: translateY(-2px);
    box-shadow: 0 10px 24px -8px rgba(13, 148, 136, 0.12);
  }
  .ay-step-num {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: var(--ay-teal);
    color: #ffffff;
    font-size: 15px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
  }
  .ay-step-card h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--ay-ink);
    margin: 0 0 12px;
    line-height: 1.35;
  }
  .ay-step-card p {
    font-size: 14.5px;
    line-height: 1.65;
    color: var(--ay-body);
    margin: 0;
  }
  .ay-step-card a {
    color: var(--ay-teal);
    font-weight: 600;
    text-decoration: underline;
  }
  /* How we work: intro left, toggles right */
  .ay-proc-intro .ay-section-head { margin-bottom: 28px; }
  .ay-proc-grid .ay-line-title { display: flex; align-items: baseline; text-align: left; }
  .ay-proc-n {
    flex: 0 0 auto;
    min-width: 36px;
    margin-right: 6px;
    font-variant-numeric: tabular-nums;
    color: var(--ay-teal);
  }
  .ay-line-body p a {
    color: var(--ay-teal-dark);
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
  }
  .ay-hero-alt {
    margin: 18px 0 0;
    font-size: 14.5px;
    color: var(--ay-muted);
  }
  .ay-hero-alt a {
    color: var(--ay-teal-dark);
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
  }
  .ay-hero-alt a:hover { color: var(--ay-teal); }
  .ay-timeline-callout {
    background: var(--ay-teal-light);
    border: 1px solid var(--ay-teal-border);
    border-radius: 14px;
    padding: 18px 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 15.5px;
    font-weight: 600;
    color: var(--ay-teal-dark);
  }
  .ay-timeline-callout svg {
    color: var(--ay-teal);
    flex-shrink: 0;
  }

  /* FAQ Accordion */
  .ay-faq-section {
    padding: 88px 0;
    background: var(--ay-bg-soft);
    border-top: 1px solid var(--ay-line);
  }
  .ay-faq-head {
    max-width: 800px;
    margin: 0 auto 48px;
    text-align: center;
  }
  .ay-faq-eyebrow {
    display: inline-block;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--ay-teal);
    margin-bottom: 12px;
  }
  .ay-faq-head h2 {
    font-size: clamp(28px, 3.5vw, 40px);
    font-weight: 750;
    letter-spacing: -0.02em;
    margin: 0 0 14px;
    color: var(--ay-ink);
  }
  .ay-faq-head p {
    font-size: 16px;
    color: var(--ay-body);
    margin: 0;
  }
  .ay-faq-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
    max-width: 900px;
    margin: 0 auto;
  }
  .ay-faq-item {
    background: #ffffff;
    border: 1px solid var(--ay-line);
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.2s ease;
  }
  .ay-faq-item:hover {
    border-color: #CBD5E1;
  }
  .ay-faq-item.is-open {
    border-color: var(--ay-teal);
    box-shadow: 0 6px 20px -8px rgba(13, 148, 136, 0.15);
  }
  .ay-faq-q {
    width: 100%;
    padding: 22px 26px;
    text-align: left;
    background: none;
    border: none;
    font-family: inherit;
    font-size: 17px;
    font-weight: 700;
    color: var(--ay-ink);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    user-select: none;
    transition: color 0.15s ease;
  }
  .ay-faq-item.is-open .ay-faq-q {
    color: var(--ay-teal);
  }
  .ay-faq-icon {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #F1F5F9;
    color: var(--ay-ink);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.2s ease, color 0.2s ease;
  }
  .ay-faq-item.is-open .ay-faq-icon {
    transform: rotate(180deg);
    background: var(--ay-teal);
    color: #ffffff;
  }
  .ay-faq-icon svg {
    width: 16px;
    height: 16px;
  }
  .ay-faq-a {
    display: none;
    padding: 0 26px 24px;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--ay-body);
  }
  .ay-faq-a a {
    color: var(--ay-teal);
    font-weight: 600;
    text-decoration: underline;
  }
  .ay-faq-item.is-open .ay-faq-a {
    display: block;
  }

  /* High-Impact CTA Section */
  .ay-cta-wrap {
    padding: 72px 0 88px;
  }
  .ay-cta-card {
    position: relative;
    overflow: hidden;
    border-radius: 28px;
    max-width: 1240px;
    margin: 0 auto;
    padding: 60px 56px;
    background: #042f2e;
    border: 1px solid #134e4a;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    box-shadow: 0 24px 60px -15px rgba(4, 47, 46, 0.45);
  }
  .ay-cta-card::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(520px 300px at 88% 22%, rgba(13, 148, 136, 0.45), transparent 72%);
    pointer-events: none;
  }
  .ay-cta-text {
    position: relative;
    z-index: 1;
    max-width: 640px;
  }
  .ay-cta-text h2 {
    font-size: clamp(24px, 3.2vw, 36px);
    font-weight: 800;
    letter-spacing: -0.025em;
    color: #ffffff;
    margin: 0 0 14px;
    line-height: 1.25;
  }
  .ay-cta-text p {
    font-size: 16.5px;
    line-height: 1.6;
    color: #99f6e4;
    margin: 0;
  }
  .ay-cta-actions {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    gap: 14px;
    flex-shrink: 0;
  }
  .ay-btn-pill-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: #ffffff;
    color: #042f2e !important;
    padding: 16px 32px;
    border-radius: 999px;
    font-size: 15.5px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
  }
  .ay-btn-pill-primary:hover {
    background: #f0fdfa;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
  }
  .ay-btn-pill-whatsapp {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: #25D366;
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 16px 32px;
    border-radius: 999px;
    font-size: 15.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
  }
  .ay-btn-pill-whatsapp:hover {
    background: #20bd5a;
    transform: translateY(-2px);
  }

  /* ===================================================
     RESPONSIVE BREAKPOINTS (TABLET & MOBILE)
     =================================================== */

  /* Tablet (max-width: 1024px) */
  @media (max-width: 1024px) {
    .ay-highlights-row {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
    .ay-steps-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .ay-showcase-grid {
      grid-template-columns: 1fr;
      max-width: 600px;
      margin: 0 auto;
    }
    .ay-cta-card {
      flex-direction: column;
      align-items: flex-start;
      padding: 44px 32px;
    }
    .ay-cta-actions {
      width: 100%;
    }
    .ay-cta-actions a {
      width: 100%;
      text-align: center;
    }
  }

  /* Mobile Landscape / Tablet Small (max-width: 768px) */
  @media (max-width: 768px) {
    .ay-wrap {
      padding: 0 18px;
    }
    .ay-hero {
      padding: 42px 0 36px;
    }
    .ay-badge {
      font-size: 12px;
      padding: 5px 12px;
      margin-bottom: 16px;
      max-width: 100%;
    }
    .ay-hero h1 {
      font-size: 27px;
      line-height: 1.22;
      margin-bottom: 16px;
      letter-spacing: -0.015em;
    }
    .ay-hero p.lead {
      font-size: 16px;
      line-height: 1.62;
      margin-bottom: 14px;
    }
    .ay-hero p.secondary-lead {
      font-size: 14.5px;
      line-height: 1.6;
      margin-bottom: 12px;
    }
    .ay-hero p.clients-note {
      font-size: 13.5px;
      padding: 10px 14px;
      margin: 16px 0 24px;
    }
    .ay-ctas {
      flex-direction: column;
      align-items: stretch;
      gap: 12px;
    }
    .ay-btn-main, .ay-btn-secondary {
      width: 100%;
      justify-content: center;
      text-align: center;
      padding: 14px 20px;
      font-size: 15px;
      box-sizing: border-box;
    }

    .ay-highlights-row {
      grid-template-columns: 1fr;
      gap: 14px;
      margin-top: 32px;
      padding-top: 24px;
    }
    .ay-hl-item {
      gap: 12px;
    }
    .ay-hl-icon {
      width: 36px;
      height: 36px;
      border-radius: 9px;
    }
    .ay-hl-text strong {
      font-size: 14.5px;
    }
    .ay-hl-text span {
      font-size: 12.5px;
    }

    .ay-section, .ay-build-section, .ay-showcase-section, .ay-process-section, .ay-faq-section {
      padding: 52px 0;
    }
    .ay-section-head {
      margin-bottom: 32px;
    }
    .ay-section-head h2 {
      font-size: 25px;
      line-height: 1.25;
      margin-bottom: 12px;
    }
    .ay-section-head p.lead {
      font-size: 15.5px;
      line-height: 1.6;
    }

    /* Logos */
    .ay-logos-section {
      padding: 40px 0;
    }
    .ay-logos-grid {
      gap: 16px 20px;
    }
    .ay-logo-wrap {
      padding: 8px 14px;
    }
    .ay-logo-wrap img {
      height: 38px;
      max-height: 38px;
      max-width: 130px;
    }

    /* Testimonial */
    .ay-testi-wrap {
      padding: 26px 20px;
      border-radius: 18px;
    }
    .ay-testi-heading {
      font-size: 20px;
      margin-bottom: 14px;
    }
    .ay-testi-content {
      font-size: 14.5px;
      line-height: 1.7;
    }
    .ay-testi-author-row {
      flex-direction: column;
      align-items: flex-start;
      gap: 16px;
      margin-top: 24px;
      padding-top: 18px;
    }
    .ay-testi-avatar {
      width: 64px;
      height: 64px;
    }
    .ay-testi-author-text h4 {
      font-size: 16px;
    }

    /* What we build */
    .ay-cat-head {
      gap: 12px;
      margin-bottom: 18px;
      padding-bottom: 12px;
    }
    .ay-cat-head h3 {
      font-size: 20px;
    }
    .ay-features-grid {
      grid-template-columns: 1fr;
      gap: 16px;
    }
    .ay-feat-card {
      padding: 22px 18px;
      border-radius: 14px;
    }
    .ay-feat-card h4 {
      font-size: 16.5px;
      margin-bottom: 8px;
    }
    .ay-feat-card p {
      font-size: 14px;
    }

    /* SEO Callout */
    .ay-seo-callout {
      flex-direction: column;
      align-items: stretch;
      text-align: center;
      padding: 24px 20px;
      border-radius: 16px;
      gap: 16px;
    }
    .ay-seo-callout-text h4 {
      font-size: 18px;
      margin-bottom: 6px;
    }
    .ay-seo-callout-text p {
      font-size: 14px;
    }
    .ay-seo-btn {
      width: 100%;
      justify-content: center;
      text-align: center;
      box-sizing: border-box;
      padding: 13px 20px;
    }

    /* Showcase */
    .ay-showcase-grid {
      grid-template-columns: 1fr;
      gap: 20px;
    }
    .ay-showcase-card {
      border-radius: 16px;
    }
    .ay-showcase-body {
      padding: 16px 18px;
    }
    .ay-showcase-body h3 {
      font-size: 16.5px;
    }

    /* Steps */
    .ay-steps-grid {
      grid-template-columns: 1fr;
      gap: 16px;
      margin-bottom: 24px;
    }
    .ay-step-card {
      padding: 24px 20px;
      border-radius: 14px;
    }
    .ay-step-num {
      width: 32px;
      height: 32px;
      font-size: 13.5px;
      margin-bottom: 14px;
      border-radius: 8px;
    }
    .ay-step-card h3 {
      font-size: 17px;
      margin-bottom: 8px;
    }
    .ay-step-card p {
      font-size: 14px;
    }
    .ay-timeline-callout {
      flex-direction: column;
      text-align: center;
      gap: 8px;
      padding: 14px 18px;
      font-size: 14px;
    }

    /* FAQ */
    .ay-faq-head {
      margin-bottom: 32px;
    }
    .ay-faq-head h2 {
      font-size: 24px;
      margin-bottom: 10px;
    }
    .ay-faq-q {
      padding: 16px 18px;
      font-size: 15px;
      gap: 12px;
    }
    .ay-faq-icon {
      width: 24px;
      height: 24px;
    }
    .ay-faq-a {
      padding: 0 18px 18px;
      font-size: 14px;
      line-height: 1.6;
    }

    /* High-Impact CTA */
    .ay-cta-wrap {
      padding: 44px 0 60px;
    }
    .ay-cta-card {
      padding: 36px 20px;
      border-radius: 20px;
      gap: 24px;
    }
    .ay-cta-text h2 {
      font-size: 24px;
      line-height: 1.25;
      margin-bottom: 10px;
    }
    .ay-cta-text p {
      font-size: 15px;
    }
    .ay-cta-actions {
      width: 100%;
      gap: 12px;
    }
    .ay-btn-pill-primary, .ay-btn-pill-whatsapp {
      width: 100%;
      justify-content: center;
      text-align: center;
      padding: 14px 20px;
      font-size: 15px;
      box-sizing: border-box;
    }
  }

  /* Extra Small Mobile (max-width: 480px) */
  @media (max-width: 480px) {
    .ay-wrap {
      padding: 0 14px;
    }
    .ay-hero h1 {
      font-size: 24px;
    }
    .ay-hero p.lead {
      font-size: 15px;
    }
    .ay-section-head h2 {
      font-size: 22px;
    }
    .ay-testi-wrap {
      padding: 22px 16px;
    }
    .ay-testi-avatar {
      width: 54px;
      height: 54px;
    }
    .ay-cta-card {
      padding: 28px 16px;
      border-radius: 16px;
    }
    .ay-cta-text h2 {
      font-size: 21px;
    }
    .ay-faq-q {
      padding: 14px 14px;
      font-size: 14.5px;
    }
    .ay-faq-a {
      padding: 0 14px 16px;
      font-size: 13.5px;
    }
  }
</style>

<main class="ay-page">
  <!-- ═══════════════════════════════════════════════
       HERO SECTION
  ═══════════════════════════════════════════════ -->
  <section class="ay-hero">
    <div class="ay-wrap">
      <div class="ay-crumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span>/</span>
        <a href="<?php echo esc_url(home_url('/healthcare/')); ?>">Healthcare</a>
        <span>/</span>
        <span>Ayurveda &amp; Homoeopathy</span>
      </div>

      <div class="ay-hero-inner">
        <h1>Ayurveda and homoeopathy website design for Kerala centres</h1>

        <p class="lead">
          Digibeat designs websites for Ayurveda hospitals, wellness centres and homoeopathy clinics in Kerala, with treatment programme pages, doctor profiles and enquiry forms built for patients travelling from abroad.
        </p>

        <p class="secondary-lead">
          An Ayurveda centre’s website often has two audiences. Local patients want timings, doctors and directions. Patients from the Gulf, Europe and other parts of India want to understand a treatment programme: how long it takes, where they’ll stay and how to plan a trip that may last several weeks. We put the local essentials in the first screen and give overseas visitors a page for each programme, with an enquiry form and a WhatsApp button that reaches your team directly.
        </p>

        <div class="ay-ctas">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="ay-btn-main">
            Talk to us about your centre
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
          <a href="https://wa.me/919526157470" target="_blank" rel="noopener noreferrer" class="ay-btn-whatsapp">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            WhatsApp us
          </a>
        </div>
        <p class="ay-hero-alt">
          Already have a site? <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>">Get a free website check</a> and we'll tell you what's costing you enquiries.
        </p>
      </div>

      <!-- Quick Trust Indicators -->
      <div class="ay-highlights-row">
        <div class="ay-hl-item">
          <div class="ay-hl-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          </div>
          <div class="ay-hl-text">
            <strong>Enquiries on WhatsApp and email</strong>
            <span>Straight to your front desk</span>
          </div>
        </div>

        <div class="ay-hl-item">
          <div class="ay-hl-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
          </div>
          <div class="ay-hl-text">
            <strong>A page for every programme</strong>
            <span>Panchakarma, rejuvenation, retreats</span>
          </div>
        </div>

        <div class="ay-hl-item">
          <div class="ay-hl-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 8 6 6M4 14l6-6 2-3M2 5h12M7 2h1M22 22l-5-10-5 10M14 18h6"/></svg>
          </div>
          <div class="ay-hl-text">
            <strong>Arabic for Gulf patients</strong>
            <span>Right-to-left, checked by a native speaker</span>
          </div>
        </div>

        <div class="ay-hl-item">
          <div class="ay-hl-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </div>
          <div class="ay-hl-text">
            <strong>Found on Google and Maps</strong>
            <span>Set up from the first day</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       CLIENT LOGOS BAR
  ═══════════════════════════════════════════════ -->
  <section class="ay-logos-section">
    <div class="ay-wrap">
      <div class="ay-logos-title">Ayurveda and homoeopathy centres we've built for</div>
      <div class="ay-logos-grid">
        <div class="ay-logo-wrap" title="Edhini Ayurveda">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/edhini-logo-1.png'); ?>" alt="Edhini Ayurveda Logo" class="logo-edhini" width="185" height="64" loading="lazy">
        </div>
        <div class="ay-logo-wrap" title="Coimbatore Ayurvedic Centre (The Arya Vaidya Pharmacy - AVP)">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/cac-logo.png'); ?>" alt="Coimbatore Ayurvedic Centre - The Arya Vaidya Pharmacy (AVP) Logo" class="logo-avp" width="135" height="92" loading="lazy">
        </div>
        <div class="ay-logo-wrap" title="Dr. Sameeha's Homoeo Home">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/dr-sameesha-logo.webp'); ?>" alt="Dr. Sameeha's Homoeo Home Logo" class="logo-sameeha" width="165" height="72" loading="lazy">
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       TESTIMONIAL SECTION
  ═══════════════════════════════════════════════ -->
  <section class="ay-section" id="testimonial">
    <div class="ay-wrap">
      <div class="ay-section-head text-center">
        <h2>Why an Ayurveda centre in Oman came back to us</h2>
        <p class="lead">
          We built Coimbatore Ayurvedic Centre's first website, and they asked us again for the redesign. Here's what their chief consultant wrote.
        </p>
      </div>

      <div class="ay-testi-wrap">
        <div class="ay-testi-top">
          <div class="ay-testi-stars">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
          </div>
        </div>

        <h3 class="ay-testi-heading">A Truly Well-Deserved Five Stars!</h3>

        <div class="ay-testi-content">
          <p>
            We have had a wonderful experience working with Digibeat Solutions. Our very first website for Coimbatore Ayurvedic Centre was developed by their team, and we once again trusted them with its recent redesign and relaunch.
          </p>
          <p>
            A special appreciation to Mr. Rashid, who led the team with great dedication and professionalism. They patiently understood our requirements, ideas, and suggestions while also contributing their own valuable recommendations to bring out the best possible result.
          </p>
          <p>
            Although we are based in Oman and their team operates from India, distance was never a barrier. Their prompt communication, round-the-clock availability, and continuous support made us feel as though they were right here with us. This is exactly why we chose to work with them again, despite having options closer to home.
          </p>
          <p>
            They also extended valuable technical support for our web application, showing the same commitment and willingness to help. What we appreciate most is that their responsibility doesn't end with project delivery. They genuinely care about their work and their clients.
          </p>
          <p>
            Highly recommended without hesitation! A dedicated, trustworthy, and hardworking team that truly deserves five stars. Special thanks to Mr. Rashid and the entire Digibeat Solutions team for their excellent work and continued support!
          </p>
        </div>

        <div class="ay-testi-author-row">
          <div class="ay-testi-author-info">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/dr-balagopal.webp'); ?>" alt="Dr. Balagopal Venugopal" class="ay-testi-avatar" width="84" height="84" loading="lazy">
            <div class="ay-testi-author-text">
              <h4>Dr. Balagopal Venugopal</h4>
              <p>Chief Consultant — Coimbatore Ayurvedic Centre, Oman</p>
              <a href="https://coimbatoreayurvediccentre.com/" target="_blank" rel="noopener noreferrer" class="ay-testi-site-link">
                coimbatoreayurvediccentre.com
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
              </a>
            </div>
          </div>
          <!-- <div>
            <a href="https://coimbatoreayurvediccentre.com/" target="_blank" rel="noopener noreferrer" class="ay-btn-secondary" style="font-size: 14px; padding: 12px 20px;">
              Visit Website
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
            </a>
          </div> -->
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       WHAT WE BUILD INTO AN AYURVEDA CENTRE WEBSITE
  ═══════════════════════════════════════════════ -->
  <section class="ay-build-section ay-section-soft" id="features">
    <div class="ay-wrap">
      <div class="ay-section-head">
        <h2>What goes into an Ayurveda centre website</h2>
        <p class="lead">
          We start with the pages every centre needs, then add what overseas patients look for before they book a trip.
        </p>
      </div>

      <div class="ay-split-grid">
        <!-- Left: Sticky Showcase Mockup -->
        <div class="ay-split-media">
          <div class="ay-split-img-card">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/works/cac2.webp'); ?>" alt="Treatment programme page on the Coimbatore Ayurvedic Centre website" width="1581" height="995" loading="lazy">
          </div>
        </div>

        <!-- Right: Clean Line Accordion Toggles -->
        <div class="ay-split-content">
          <div class="ay-line-accordion ay-line-accordion--teal">
            <!-- 1 -->
            <div class="ay-line-item is-open">
              <button type="button" class="ay-line-btn" aria-expanded="true">
                <span class="ay-line-title">Dedicated treatment programme pages</span>
                <span class="ay-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="ay-line-body">
                <p>Each programme, such as Panchakarma, rejuvenation, stress relief or weight management, gets its own page. It explains what happens during treatment, typical stay duration, who it suits, the doctor in charge and how to enquire. Your medical team reviews every page before it goes live.</p>
              </div>
            </div>

            <!-- 2 -->
            <div class="ay-line-item">
              <button type="button" class="ay-line-btn" aria-expanded="false">
                <span class="ay-line-title">Enquiry forms built for overseas patients</span>
                <span class="ay-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="ay-line-body">
                <p>The form asks for preferred travel dates, length of stay, accommodation preference, country and the best time to call. Enquiries reach your team by email and WhatsApp at the same time, so a request from Dubai, London or Germany never sits unread. Visitors from the Gulf can also message your team on WhatsApp straight from the page.</p>
              </div>
            </div>

            <!-- 3 -->
            <div class="ay-line-item">
              <button type="button" class="ay-line-btn" aria-expanded="false">
                <span class="ay-line-title">Ayurvedic doctor &amp; Vaidya profiles</span>
                <span class="ay-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="ay-line-body">
                <p>A profile for each doctor with their photo, qualifications (BAMS, BHMS or MD Ayurveda), council registration, years in practice, languages spoken and consultation days. Patients travelling from abroad usually want to know who will treat them before they book a flight.</p>
              </div>
            </div>

            <!-- 4 -->
            <div class="ay-line-item">
              <button type="button" class="ay-line-btn" aria-expanded="false">
                <span class="ay-line-title">Accommodation &amp; healing environment details</span>
                <span class="ay-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="ay-line-body">
                <p>Room types, treatment cottages, yoga space, gardens and the food you serve, with photos. We compress every image so these pages still load quickly on a phone abroad.</p>
              </div>
            </div>

            <!-- 5 -->
            <div class="ay-line-item">
              <button type="button" class="ay-line-btn" aria-expanded="false">
                <span class="ay-line-title">Multilingual content for international guests</span>
                <span class="ay-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="ay-line-body">
                <p>English comes as standard. We can add Arabic for patients from the Gulf, laid out right-to-left and checked by a native speaker, and German or French if you get visitors from Europe. Each language has its own pages, so Google shows the right one in each country.</p>
              </div>
            </div>

            <!-- 6 -->
            <div class="ay-line-item">
              <button type="button" class="ay-line-btn" aria-expanded="false">
                <span class="ay-line-title">Search set up from the first day</span>
                <span class="ay-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="ay-line-body">
                <p>Each programme page is written around what people actually type, like “Panchakarma treatment in Kerala” or “Ayurveda rejuvenation centre”. We also add structured data, so Google and assistants like ChatGPT can tell who your doctors are and what each programme involves.</p>
              </div>
            </div>

            <!-- 7 -->
            <div class="ay-line-item">
              <button type="button" class="ay-line-btn" aria-expanded="false">
                <span class="ay-line-title">Analytics in your own name</span>
                <span class="ay-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="ay-line-body">
                <p>We set up Google Analytics 4, Search Console and Microsoft Clarity under your centre’s own account, so the data stays yours. You can see which programmes overseas visitors read and where your enquiries come from.</p>
              </div>
            </div>
          </div>

          <!-- SEO Callout -->
          <div class="ay-seo-callout" style="margin-top: 36px;">
            <div class="ay-seo-callout-text">
              <h4>Want ongoing work after launch, such as new content and review growth?</h4>
              <p>Our SEO team can keep adding programme content and help you collect more reviews once the site is live.</p>
            </div>
            <a href="<?php echo esc_url(home_url('/services/seo/')); ?>" class="ay-seo-btn">
              See our SEO service
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       WEBSITE SCREENSHOTS SHOWCASE
  ═══════════════════════════════════════════════ -->
  <section class="ay-showcase-section" id="works">
    <div class="ay-wrap">
      <div class="ay-section-head">
        <h2>Ayurveda and homoeopathy websites we've built</h2>
        <p class="lead">
          All three are live. Open any of them to see the programme pages and enquiry forms working.
        </p>
      </div>

      <div class="ay-showcase-grid">
        <!-- 1. Coimbatore Ayurvedic Centre -->
        <article class="ay-showcase-card">
          <a href="https://coimbatoreayurvediccentre.com/" target="_blank" rel="noopener noreferrer" class="ay-showcase-img-wrap">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/works/cac-detail.webp'); ?>" alt="Coimbatore Ayurvedic Centre Website Design" width="1581" height="995" loading="lazy">
          </a>
          <div class="ay-showcase-body">
            <h3>
              <a href="https://coimbatoreayurvediccentre.com/" target="_blank" rel="noopener noreferrer">
                Coimbatore Ayurvedic Centre
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
              </a>
            </h3>
          </div>
        </article>

        <!-- 2. Edhini Ayurveda -->
        <article class="ay-showcase-card">
          <a href="https://edhiniayurveda.com/" target="_blank" rel="noopener noreferrer" class="ay-showcase-img-wrap">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/works/edhini-home.webp'); ?>" alt="Edhini Ayurveda Website Design" width="1581" height="995" loading="lazy">
          </a>
          <div class="ay-showcase-body">
            <h3>
              <a href="https://edhiniayurveda.com/" target="_blank" rel="noopener noreferrer">
                Edhini Ayurveda
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
              </a>
            </h3>
          </div>
        </article>

        <!-- 3. Dr. Sameeha's Homoeo Home -->
        <article class="ay-showcase-card">
          <a href="https://drsameeha.com/" target="_blank" rel="noopener noreferrer" class="ay-showcase-img-wrap">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/works/drsameesha-detail.webp'); ?>" alt="Dr Sameeha's Homoeo Home Website Design" width="1902" height="904" loading="lazy">
          </a>
          <div class="ay-showcase-body">
            <h3>
              <a href="https://drsameeha.com/" target="_blank" rel="noopener noreferrer">
                Dr. Sameeha’s Homoeo Home
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
              </a>
            </h3>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       HOW WE WORK (6 steps)
  ═══════════════════════════════════════════════ -->
  <section class="ay-process-section" id="process">
    <div class="ay-wrap">
      <div class="ay-split-grid ay-proc-grid">
        <!-- Left: intro + timeline (stays in view on desktop) -->
        <div class="ay-split-media ay-proc-intro">
          <div class="ay-section-head">
            <h2>How we work with Ayurveda centres</h2>
            <p class="lead">
              Six steps, planned so your doctors and front desk spend as little time on the website as possible.
            </p>
          </div>
          <div class="ay-timeline-callout">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span><strong>Typical timeline:</strong> most Ayurveda and homoeopathy centre websites go live within 2–4 weeks.</span>
          </div>
        </div>

        <!-- Right: the six steps as toggles -->
        <div class="ay-split-content">
          <div class="ay-line-accordion ay-line-accordion--teal">
            <div class="ay-line-item is-open">
              <button type="button" class="ay-line-btn" aria-expanded="true">
                <span class="ay-line-title"><span class="ay-proc-n">01</span>Website check and a call with your team</span>
                <span class="ay-line-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                  <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                </svg>
              </span>
              </button>
              <div class="ay-line-body">
                <p>We look at your current site and talk to the people who use it every day: front office, doctors, administration and marketing. We find where visitors drop off before enquiring, how the site works on a phone, and what overseas visitors can't find. You can start with a <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>">free website check</a>.</p>
              </div>
            </div>
            <div class="ay-line-item">
              <button type="button" class="ay-line-btn" aria-expanded="false">
                <span class="ay-line-title"><span class="ay-proc-n">02</span>Page list and a fixed price</span>
                <span class="ay-line-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                  <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                </svg>
              </span>
              </button>
              <div class="ay-line-body">
                <p>We list every programme, doctor profile, room type and language you need, and give you one fixed price. If the scope doesn't change, the price doesn't either.</p>
              </div>
            </div>
            <div class="ay-line-item">
              <button type="button" class="ay-line-btn" aria-expanded="false">
                <span class="ay-line-title"><span class="ay-proc-n">03</span>Design you approve first</span>
                <span class="ay-line-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                  <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                </svg>
              </span>
              </button>
              <div class="ay-line-body">
                <p>You see the homepage, a programme page and the enquiry form on phone and desktop, and approve them before we build anything.</p>
              </div>
            </div>
            <div class="ay-line-item">
              <button type="button" class="ay-line-btn" aria-expanded="false">
                <span class="ay-line-title"><span class="ay-proc-n">04</span>Collecting content and medical details</span>
                <span class="ay-line-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                  <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                </svg>
              </span>
              </button>
              <div class="ay-line-body">
                <p>We send simple templates for doctor details, treatments and package inclusions. This is usually the slowest step for a busy centre, so we start it early and follow up.</p>
              </div>
            </div>
            <div class="ay-line-item">
              <button type="button" class="ay-line-btn" aria-expanded="false">
                <span class="ay-line-title"><span class="ay-proc-n">05</span>Build, phone testing and redirects</span>
                <span class="ay-line-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                  <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                </svg>
              </span>
              </button>
              <div class="ay-line-body">
                <p>We build the site, test it on budget and high-end phones over mobile data, and point every old page address to its new one, so you keep your Google rankings.</p>
              </div>
            </div>
            <div class="ay-line-item">
              <button type="button" class="ay-line-btn" aria-expanded="false">
                <span class="ay-line-title"><span class="ay-proc-n">06</span>Launch, training and Care Plan</span>
                <span class="ay-line-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                  <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                </svg>
              </span>
              </button>
              <div class="ay-line-body">
                <p>We go live, show your front desk how to handle enquiries and update doctor timings, then look after updates and security on our Care Plan.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       QUESTIONS AYURVEDA CENTRES ASK ABOUT THEIR WEBSITE (FAQ)
  ═══════════════════════════════════════════════ -->
  <section class="ay-faq-section" id="faq">
    <div class="ay-wrap">
      <div class="ay-faq-head">
        <h2>Questions Ayurveda centres ask about their website</h2>
        <p>Pricing, stay bookings, payments from abroad and the advertising rules for treatment pages.</p>
      </div>

      <div class="ay-faq-list" itemscope itemtype="https://schema.org/FAQPage">
        <!-- Q1 -->
        <div class="ay-faq-item is-open" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="ay-faq-q" aria-expanded="true">
            <span itemprop="name">Can you show treatment prices on the website?</span>
            <span class="ay-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="ay-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Yes, if you want to. Many Ayurveda centres show a starting price for each programme and give a full quote on enquiry. Overseas visitors often compare several centres before they write to any, so a visible starting price brings in fewer but more serious enquiries.</p>
            </div>
          </div>
        </div>

        <!-- Q2 -->
        <div class="ay-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="ay-faq-q" aria-expanded="false">
            <span itemprop="name">Can you handle bookings for stays?</span>
            <span class="ay-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="ay-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Yes. We can add an enquiry or booking request form that your team confirms by email or WhatsApp. For full room booking with dates, availability and advance payment, we can connect a hotel-style booking system or build an online payment flow.</p>
            </div>
          </div>
        </div>

        <!-- Q3 -->
        <div class="ay-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="ay-faq-q" aria-expanded="false">
            <span itemprop="name">Can overseas patients pay in their own currency?</span>
            <span class="ay-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="ay-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Yes, with the right payment gateway. We’ll recommend a gateway based on where most of your guests come from.</p>
            </div>
          </div>
        </div>

        <!-- Q4 -->
        <div class="ay-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="ay-faq-q" aria-expanded="false">
            <span itemprop="name">Can you build the website in Arabic?</span>
            <span class="ay-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="ay-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Yes. Arabic pages use a right-to-left layout, and the text is checked by a native speaker before it goes live. Each language gets its own set of pages, so Google shows the right version to patients in each country.</p>
            </div>
          </div>
        </div>

        <!-- Q5 -->
        <div class="ay-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="ay-faq-q" aria-expanded="false">
            <span itemprop="name">How do you write about treatments without breaking advertising rules?</span>
            <span class="ay-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="ay-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>We describe what each programme involves and who it may suit, without claiming it cures any condition. That keeps the copy within the Drugs and Magic Remedies (Objectionable Advertisements) Act. Your doctors review every treatment page before it goes live.</p>
            </div>
          </div>
        </div>

        <!-- Q6 -->
        <div class="ay-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="ay-faq-q" aria-expanded="false">
            <span itemprop="name">How much does an Ayurveda centre website cost?</span>
            <span class="ay-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="ay-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Websites for Ayurveda centres start from ₹20,000. The final price depends on the number of programme pages, languages and whether you need online booking with payments. See <a href="<?php echo esc_url(home_url('/pricing/')); ?>">packages and prices</a>.</p>
            </div>
          </div>
        </div>

        <!-- Q7 -->
        <div class="ay-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="ay-faq-q" aria-expanded="false">
            <span itemprop="name">Can we update programmes and prices ourselves?</span>
            <span class="ay-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="ay-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Yes. Your team can edit programmes, prices, doctors and photos from a simple admin panel. If you’d rather not, our <a href="<?php echo esc_url(home_url('/services/website-maintenance/')); ?>">Care Plan</a> covers updates.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       CTA SECTION
  ═══════════════════════════════════════════════ -->
  <section class="ay-cta-wrap">
    <div class="ay-wrap">
      <div class="ay-cta-card">
        <div class="ay-cta-text">
          <h2>Still have questions about a website for your Ayurveda centre?</h2>
          <p>Tell us about your centre and the patients you want to reach. We’ll reply on WhatsApp or by phone within a day.</p>
        </div>

        <div class="ay-cta-actions">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="ay-btn-pill-primary">
            Talk to us about your centre
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
          <a href="https://wa.me/919526157470" target="_blank" rel="noopener noreferrer" class="ay-btn-pill-whatsapp">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            WhatsApp us
          </a>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    // FAQ Accordion interaction
    var faqButtons = document.querySelectorAll('.ay-faq-q');
    faqButtons.forEach(function (button) {
      button.addEventListener('click', function () {
        var item = this.closest('.ay-faq-item');
        var isOpen = item.classList.contains('is-open');

        // Close other items
        document.querySelectorAll('.ay-faq-item').forEach(function (other) {
          if (other !== item) {
            other.classList.remove('is-open');
            var otherBtn = other.querySelector('.ay-faq-q');
            if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
          }
        });

        if (isOpen) {
          item.classList.remove('is-open');
          this.setAttribute('aria-expanded', 'false');
        } else {
          item.classList.add('is-open');
          this.setAttribute('aria-expanded', 'true');
        }
      });
    });

    // Clean Line Accordion interaction (What We Build & How We Work)
    var lineButtons = document.querySelectorAll('.ay-line-btn');
    lineButtons.forEach(function (button) {
      button.addEventListener('click', function () {
        var item = this.closest('.ay-line-item');
        var accordion = this.closest('.ay-line-accordion');
        var isOpen = item.classList.contains('is-open');

        // Close siblings within the same accordion
        if (accordion) {
          accordion.querySelectorAll('.ay-line-item').forEach(function (sibling) {
            if (sibling !== item) {
              sibling.classList.remove('is-open');
              var sibBtn = sibling.querySelector('.ay-line-btn');
              if (sibBtn) sibBtn.setAttribute('aria-expanded', 'false');
            }
          });
        }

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

<?php include get_template_directory() . '/footer.php'; ?>