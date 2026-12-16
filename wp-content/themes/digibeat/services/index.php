<?php
/**
 * Template Name: Services Index
 * Slug: services
 * URL: /services/
 *
 * Full services overview page structured around Digibeat's 3 core pillars:
 * 1. Build (Website Development, Web Design, Custom Web Apps, E-commerce, Mobile Apps)
 * 2. Grow (SEO, Google Ads, Social Media, Branding & Design)
 * 3. Run (Website Maintenance / Care Plan, Hosting & Email)
 */
$pageTitle   = "Digital Capabilities & Services — Digibeat";
$active_page = 'services';

get_header();
?>

<style>
  :root {
    --sv-bg:         #FFFFFF;
    --sv-ink:        #0B1324;
    --sv-ink-soft:   #475569;
    --sv-muted:      #64748B;
    --sv-panel:      #F8FAFC;
    --sv-line:       #E2E8F0;
    --sv-blue:       #3B5BF5;
    --sv-blue-dark:  #1D4ED8;
    --sv-blue-light: #EEF2FF;
    --sv-green:      #00D26A;
    --sv-watermark:  rgba(11, 19, 36, 0.03);
  }

  .sv-page-wrap {
    background: var(--sv-bg);
    color: var(--sv-ink);
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    overflow-x: hidden;
    min-height: 100vh;
  }
  .sv-container {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* ── Hero Section ── */
  .sv-hero {
    padding: 80px 0 60px;
    background: radial-gradient(circle at 80% 20%, rgba(59, 91, 245, 0.05) 0%, transparent 60%);
    border-bottom: 1px solid var(--sv-line);
  }
  .sv-hero-header {
    max-width: 860px;
    margin-bottom: 56px;
  }
  .sv-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    background: var(--sv-blue-light);
    border: 1px solid #D8E0F7;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--sv-blue);
    margin-bottom: 24px;
  }
  .sv-eyebrow-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--sv-green);
    display: inline-block;
  }
  .sv-hero h1 {
    font-size: clamp(34px, 4.8vw, 60px);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.025em;
    color: var(--sv-ink);
    margin: 0 0 22px;
  }
  .sv-hero h1 span {
    color: var(--sv-blue);
  }
  .sv-hero p.lead {
    font-size: clamp(17px, 2vw, 20px);
    line-height: 1.65;
    color: var(--sv-ink-soft);
    margin: 0 0 32px;
    max-width: 720px;
  }

  /* ── Hero 2-Column Layout ── */
  .sv-hero-grid {
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    gap: 56px;
    align-items: center;
  }
  .sv-hero-content {
    max-width: 640px;
  }
  .sv-hero-pillars-nav {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 30px;
  }
  .sv-pillar-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 999px;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--sv-ink);
    text-decoration: none;
    transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .sv-pillar-pill:hover {
    background: #EEF2FF;
    border-color: #C7D2FE;
    color: var(--sv-blue);
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(59, 91, 245, 0.12);
  }
  .sv-pill-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
  }
  .sv-pill-dot--blue   { background: #3B5BF5; }
  .sv-pill-dot--green  { background: #00D26A; }
  .sv-pill-dot--purple { background: #8B5CF6; }
  .sv-pill-num {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.05em;
    color: var(--sv-muted);
  }
  .sv-pillar-pill svg {
    transition: transform 0.2s ease;
  }
  .sv-pillar-pill:hover svg {
    transform: translateY(2px);
  }
  .sv-hero-actions {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
  }
  .sv-btn-pill-wa {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 24px;
    border-radius: 999px;
    background: #25D366;
    color: #ffffff !important;
    font-weight: 700;
    font-size: 14.5px;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 4px 16px rgba(37, 211, 102, 0.3);
  }
  .sv-btn-pill-wa:hover {
    background: #1EBE5D;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.45);
  }

  /* ── Right-Side Hero Banner ── */
  .sv-hero-banner-col {
    position: relative;
    width: 100%;
  }
  .sv-hero-banner-card {
    position: relative;
    border-radius: 26px;
    overflow: hidden;
    background: #080C16;
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 0 30px 70px -15px rgba(8, 12, 22, 0.45), 0 0 0 1px rgba(59, 91, 245, 0.2);
    transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease;
  }
  .sv-hero-banner-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 40px 90px -20px rgba(8, 12, 22, 0.6), 0 0 0 1px rgba(59, 91, 245, 0.4);
  }
  .sv-hero-banner-glow {
    position: absolute;
    inset: 0;
    background: radial-gradient(500px 350px at 80% 20%, rgba(61, 90, 254, 0.35), transparent 70%);
    pointer-events: none;
    z-index: 1;
  }
  .sv-hero-banner-img {
    width: 100%;
    height: auto;
    display: block;
    position: relative;
    z-index: 0;
    transition: transform 0.5s ease;
  }
  .sv-hero-banner-card:hover .sv-hero-banner-img {
    transform: scale(1.025);
  }
  .sv-hero-floating-chip {
    position: absolute;
    z-index: 3;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: rgba(8, 12, 22, 0.88);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    color: #ffffff;
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.4);
    pointer-events: none;
  }
  .sv-chip--top-right {
    top: 18px;
    right: 18px;
  }
  .sv-chip--bottom-left {
    bottom: 18px;
    left: 18px;
  }
  .sv-badge-pulse {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #00D26A;
    box-shadow: 0 0 10px #00D26A;
  }

  /* ── Capability Category Sections ── */
  .sv-section {
    padding: 100px 0 110px;
    border-top: 1px solid var(--sv-line);
    position: relative;
    overflow: hidden;
  }
  .sv-section--tint {
    background: var(--sv-panel);
  }
  .sv-watermark {
    position: absolute;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    font-size: clamp(80px, 14vw, 190px);
    font-weight: 900;
    letter-spacing: -0.04em;
    color: var(--sv-watermark);
    pointer-events: none;
    z-index: 0;
    user-select: none;
    text-transform: uppercase;
  }

  /* Category Visual Banner */
  .sv-cat-banner {
    position: relative;
    z-index: 1;
    border-radius: 24px;
    overflow: hidden;
    min-height: 420px;
    display: flex;
    align-items: flex-end;
    margin-bottom: 56px;
    box-shadow: 0 16px 40px -10px rgba(11, 19, 36, 0.12);
  }
  .sv-cat-banner img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .sv-cat-scrim {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(8, 12, 22, 0.1) 20%, rgba(8, 12, 22, 0.92) 100%);
  }
  .sv-cat-content {
    position: relative;
    z-index: 2;
    padding: 44px 52px;
    max-width: 680px;
  }
  .sv-cat-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 5px 12px;
    border-radius: 6px;
    background: var(--sv-blue);
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 16px;
  }
  .sv-cat-content h2 {
    font-size: clamp(32px, 4vw, 46px);
    font-weight: 800;
    color: #ffffff;
    letter-spacing: -0.02em;
    margin: 0 0 14px;
    line-height: 1.15;
  }
  .sv-cat-content p {
    font-size: 16.5px;
    line-height: 1.65;
    color: #CBD5E1;
    margin: 0;
  }

  /* Services List Stack */
  .sv-services-list {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
  }
  .sv-service-row {
    display: grid;
    grid-template-columns: 4px 1fr auto;
    align-items: center;
    gap: 32px;
    padding: 32px 16px;
    border-bottom: 1px solid var(--sv-line);
    text-decoration: none;
    transition: all 0.25s ease;
    border-radius: 12px;
  }
  .sv-service-row:first-child {
    padding-top: 20px;
  }
  .sv-service-row:last-child {
    border-bottom: none;
  }
  .sv-service-row:hover {
    background: rgba(255, 255, 255, 0.7);
    padding-left: 24px;
  }
  .sv-section--tint .sv-service-row:hover {
    background: #ffffff;
    box-shadow: 0 4px 20px rgba(11, 19, 36, 0.04);
  }
  .sv-service-rule {
    align-self: stretch;
    background: transparent;
    border-radius: 999px;
    transition: background 0.25s ease;
  }
  .sv-service-row:hover .sv-service-rule {
    background: var(--sv-blue);
  }
  .sv-service-body {
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 32px;
    align-items: baseline;
  }
  .sv-service-body h3 {
    font-size: 20px;
    font-weight: 750;
    color: var(--sv-ink);
    margin: 0;
    letter-spacing: -0.01em;
    transition: color 0.2s ease;
  }
  .sv-service-row:hover .sv-service-body h3 {
    color: var(--sv-blue);
  }
  .sv-service-body p {
    font-size: 15.5px;
    line-height: 1.65;
    color: var(--sv-ink-soft);
    margin: 0;
  }
  .sv-service-arrow {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #ffffff;
    border: 1px solid var(--sv-line);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--sv-ink);
    flex-shrink: 0;
    transition: all 0.25s ease;
  }
  .sv-service-row:hover .sv-service-arrow {
    background: var(--sv-blue);
    border-color: var(--sv-blue);
    color: #ffffff;
    transform: translateX(4px);
  }

  /* ── Floating CTA Section (Matching Hospitals & Case Studies) ── */
  .sv-cta-wrap {
    background: #ffffff;
    padding: 60px 0 100px;
  }
  .sv-cta-card {
    position: relative;
    overflow: hidden;
    border-radius: 28px;
    max-width: 1240px;
    margin: 0 auto;
    padding: 60px 56px;
    background: #080c16;
    border: 1px solid #1a2234;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    box-shadow: 0 24px 60px -15px rgba(8, 12, 22, 0.45);
  }
  .sv-cta-card::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(520px 300px at 88% 22%, rgba(61, 90, 254, 0.45), transparent 72%);
    pointer-events: none;
  }
  .sv-cta-text {
    position: relative;
    z-index: 1;
    max-width: 620px;
  }
  .sv-cta-text h2 {
    font-size: clamp(26px, 3.2vw, 38px);
    font-weight: 800;
    letter-spacing: -0.025em;
    color: #ffffff;
    margin: 0 0 14px;
    line-height: 1.25;
  }
  .sv-cta-text p {
    color: #94A3B8;
    font-size: 16px;
    line-height: 1.65;
    margin: 0;
  }
  .sv-cta-actions {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 14px;
    flex-shrink: 0;
    flex-wrap: wrap;
  }
  .sv-btn-pill-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 30px;
    border-radius: 999px;
    background: #3B5BF5;
    color: #ffffff !important;
    font-weight: 700;
    font-size: 15px;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 18px rgba(59, 91, 245, 0.45);
    border: none;
  }
  .sv-btn-pill-primary:hover {
    background: #2544e8;
    transform: translateY(-2px);
    box-shadow: 0 8px 26px rgba(59, 91, 245, 0.6);
  }
  .sv-btn-pill-primary svg {
    width: 17px;
    height: 17px;
    stroke: currentColor;
    flex-shrink: 0;
    transition: transform 0.2s ease;
  }
  .sv-btn-pill-primary:hover svg {
    transform: translateX(3px);
  }
  .sv-btn-pill-secondary {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 15px 26px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff !important;
    font-weight: 600;
    font-size: 15px;
    border: 1px solid rgba(255, 255, 255, 0.16);
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.2s ease;
  }
  .sv-btn-pill-secondary:hover {
    background: rgba(255, 255, 255, 0.16);
    border-color: rgba(255, 255, 255, 0.32);
    transform: translateY(-2px);
  }
  .sv-btn-pill-secondary svg {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
  }

  /* ── Responsive Rules ── */
  @media (max-width: 960px) {
    .sv-hero {
      padding: 60px 0 50px;
    }
    .sv-hero-grid {
      grid-template-columns: 1fr;
      gap: 36px;
    }
    .sv-hero-content {
      max-width: 100%;
    }
    .sv-hero-banner-col {
      max-width: 580px;
      margin: 0 auto;
    }
    .sv-cat-banner {
      min-height: 320px;
      margin-bottom: 36px;
      border-radius: 20px;
    }
    .sv-cat-content {
      padding: 30px 28px;
    }
    .sv-service-body {
      grid-template-columns: 1fr;
      gap: 8px;
    }
    .sv-cta-card {
      padding: 44px 32px;
      flex-direction: column;
      align-items: flex-start;
      gap: 28px;
    }
    .sv-cta-actions {
      width: 100%;
    }
  }

  @media (max-width: 768px) {
    .sv-section {
      padding: 60px 0 70px;
    }
    .sv-service-row {
      grid-template-columns: 3px 1fr;
      padding: 24px 8px;
      gap: 16px;
    }
    .sv-service-arrow {
      display: none;
    }
    .sv-cta-wrap {
      padding: 36px 0 64px;
    }
    .sv-cta-card {
      padding: 32px 20px;
      border-radius: 20px;
      gap: 22px;
    }
    .sv-cta-text h2 {
      font-size: clamp(22px, 5.5vw, 28px);
      margin-bottom: 10px;
    }
    .sv-cta-text p {
      font-size: 15px;
      line-height: 1.6;
    }
    .sv-cta-actions {
      flex-direction: column;
      align-items: stretch;
      width: 100%;
      gap: 12px;
    }
    .sv-btn-pill-primary,
    .sv-btn-pill-secondary {
      justify-content: center;
      width: 100%;
      text-align: center;
    }
  }

  @media (max-width: 480px) {
    .sv-container {
      padding: 0 16px;
    }
    .sv-hero-pillars-nav {
      gap: 8px;
    }
    .sv-pillar-pill {
      padding: 8px 14px;
      font-size: 12.5px;
    }
    .sv-hero-banner-card {
      border-radius: 18px;
    }
    .sv-hero-floating-chip {
      font-size: 11px;
      padding: 6px 12px;
    }
    .sv-chip--top-right {
      top: 12px;
      right: 12px;
    }
    .sv-chip--bottom-left {
      bottom: 12px;
      left: 12px;
    }
    .sv-cat-banner {
      min-height: 280px;
      border-radius: 16px;
    }
    .sv-cat-content {
      padding: 24px 20px;
    }
    .sv-cat-content h2 {
      font-size: 26px;
    }
  }
</style>

<div class="sv-page-wrap">
  <!-- ═══════════════════════════════════════════════
       HERO & RIGHT-SIDE SERVICES BANNER
  ═══════════════════════════════════════════════════ -->
  <section class="sv-hero">
    <div class="sv-container sv-hero-grid">
      <!-- Left Column: Content & Quick Pillar Jump -->
      <div class="sv-hero-content">
        <div class="sv-eyebrow">
          <span class="sv-eyebrow-dot"></span>
          Capabilities &amp; Services
        </div>
<h1>
  <span style="white-space: nowrap;">We <span>Build</span>, <span>Grow</span> &amp; <span>Run</span></span><br>
  Websites, Apps &amp;<br>
  Digital Marketing.
</h1>          Digibeat brings strategy, design, engineering, and continuous operations together under one connected roof — so nothing gets lost in handoffs between agencies.
        </p>

        <!-- Quick Jump Pillar Nav -->
        <div class="sv-hero-pillars-nav">
          <a href="#build" class="sv-pillar-pill">
            <span class="sv-pill-dot sv-pill-dot--blue"></span>
            <span class="sv-pill-num">01</span>
            <span class="sv-pill-name">Build</span>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
          </a>
          <a href="#grow" class="sv-pillar-pill">
            <span class="sv-pill-dot sv-pill-dot--green"></span>
            <span class="sv-pill-num">02</span>
            <span class="sv-pill-name">Grow</span>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
          </a>
          <a href="#run" class="sv-pillar-pill">
            <span class="sv-pill-dot sv-pill-dot--purple"></span>
            <span class="sv-pill-num">03</span>
            <span class="sv-pill-name">Run</span>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
          </a>
        </div>

        <!-- CTA Buttons -->
        <div class="sv-hero-actions">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="sv-btn-pill-primary">
            Schedule a Consultation
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="https://wa.me/919946820000" target="_blank" rel="noopener noreferrer" class="sv-btn-pill-wa">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2z"/></svg>
            Chat on WhatsApp
          </a>
        </div>
      </div>

      <!-- Right Column: Bespoke 3D Glassmorphism Capability Banner -->
      <div class="sv-hero-banner-col">
        <div class="sv-hero-banner-card">
          <div class="sv-hero-banner-glow"></div>

          <!-- Top-Right Floating Metric Chip -->
          <div class="sv-hero-floating-chip sv-chip--top-right">
            <span class="sv-badge-pulse"></span>
            100% Core Web Vitals
          </div>

          <!-- Banner Visual -->
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services-hero-banner.webp'); ?>" alt="Digibeat Digital Services Architecture — Build, Grow & Run" class="sv-hero-banner-img" loading="eager">

          <!-- Bottom-Left Floating Pillar Chip -->
          <div class="sv-hero-floating-chip sv-chip--bottom-left">
            <span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:#3B5BF5;"></span>
            Build · Grow · Run
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       PILLAR 01: BUILD
  ═══════════════════════════════════════════════════ -->
  <section class="sv-section" id="build">
    <span class="sv-watermark">Build</span>

    <div class="sv-container">
      <div class="sv-cat-banner">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/web.webp'); ?>" alt="Build: Website development and digital engineering" loading="lazy">
        <div class="sv-cat-scrim"></div>
        <div class="sv-cat-content">
          <span class="sv-cat-badge">Pillar 01 / Build</span>
          <h2>Build</h2>
          <p>Modern websites, web applications, and digital storefronts engineered for sub-second speeds, flawless conversions, and long-term scale.</p>
        </div>
      </div>

      <div class="sv-services-list">
        <!-- 1. Website Development -->
        <a href="<?php echo esc_url(home_url('/services/website-development/')); ?>" class="sv-service-row">
          <span class="sv-service-rule"></span>
          <div class="sv-service-body">
            <h3>Website Development</h3>
            <p>Fast, maintainable websites built on WordPress Gutenberg, clean PHP, and responsive architectures that scale with your organization.</p>
          </div>
          <span class="sv-service-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </span>
        </a>

        <!-- 2. Web Design -->
        <a href="<?php echo esc_url(home_url('/services/web-design/')); ?>" class="sv-service-row">
          <span class="sv-service-rule"></span>
          <div class="sv-service-body">
            <h3>Web Design</h3>
            <p>High-fidelity UI/UX design, interactive Figma prototypes, and structured design systems that turn visitors into loyal clients.</p>
          </div>
          <span class="sv-service-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </span>
        </a>

        <!-- 3. Custom Web Apps -->
        <a href="<?php echo esc_url(home_url('/services/custom-web-apps/')); ?>" class="sv-service-row">
          <span class="sv-service-rule"></span>
          <div class="sv-service-body">
            <h3>Custom Web Apps</h3>
            <p>Tailored web applications, internal tools, and client portals built with React, Laravel, and robust API integrations.</p>
          </div>
          <span class="sv-service-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </span>
        </a>

        <!-- 4. E-commerce -->
        <a href="<?php echo esc_url(home_url('/services/e-commerce/')); ?>" class="sv-service-row">
          <span class="sv-service-rule"></span>
          <div class="sv-service-body">
            <h3>E-commerce</h3>
            <p>High-conversion storefronts on WooCommerce &amp; Shopify with secure payment gateways and frictionless checkout flows.</p>
          </div>
          <span class="sv-service-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </span>
        </a>

        <!-- 5. Mobile Apps -->
        <a href="<?php echo esc_url(home_url('/services/mobile-apps/')); ?>" class="sv-service-row">
          <span class="sv-service-rule"></span>
          <div class="sv-service-body">
            <h3>Mobile Apps</h3>
            <p>Cross-platform iOS and Android mobile applications built with Flutter and React Native with native feel and hardware features.</p>
          </div>
          <span class="sv-service-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </span>
        </a>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       PILLAR 02: GROW
  ═══════════════════════════════════════════════════ -->
  <section class="sv-section sv-section--tint" id="grow">
    <span class="sv-watermark">Grow</span>

    <div class="sv-container">
      <div class="sv-cat-banner">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/digital.webp'); ?>" alt="Grow: SEO, Google Ads and brand performance" loading="lazy">
        <div class="sv-cat-scrim"></div>
        <div class="sv-cat-content">
          <span class="sv-cat-badge">Pillar 02 / Grow</span>
          <h2>Grow</h2>
          <p>Search ranking, targeted paid acquisition, and brand storytelling that turn visitors into qualified leads and loyal customers.</p>
        </div>
      </div>

      <div class="sv-services-list">
        <!-- 1. SEO -->
        <a href="<?php echo esc_url(home_url('#')); ?>" class="sv-service-row">
          <span class="sv-service-rule"></span>
          <div class="sv-service-body">
            <h3>SEO</h3>
            <p>Technical site speed optimization, schema architecture, and local keyword ranking so qualified prospects find you first.</p>
          </div>
          <span class="sv-service-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </span>
        </a>

        <!-- 2. Google Ads -->
        <a href="<?php echo esc_url(home_url('#')); ?>" class="sv-service-row">
          <span class="sv-service-rule"></span>
          <div class="sv-service-body">
            <h3>Google Ads</h3>
            <p>High-intent search campaigns, negative keyword filtering, and conversion-tracking setup to maximize return on ad spend.</p>
          </div>
          <span class="sv-service-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </span>
        </a>

        <!-- 3. Social Media -->
        <a href="<?php echo esc_url(home_url('#')); ?>" class="sv-service-row">
          <span class="sv-service-rule"></span>
          <div class="sv-service-body">
            <h3>Social Media</h3>
            <p>Curated brand feeds, visual graphic assets, video reels, and editorial calendars that give your company an authoritative voice.</p>
          </div>
          <span class="sv-service-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </span>
        </a>

        <!-- 4. Branding & Design -->
        <a href="<?php echo esc_url(home_url('#')); ?>" class="sv-service-row">
          <span class="sv-service-rule"></span>
          <div class="sv-service-body">
            <h3>Branding &amp; Design</h3>
            <p>Comprehensive brand identity, logo design, typography systems, and print collateral that make your business unforgettable.</p>
          </div>
          <span class="sv-service-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </span>
        </a>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       PILLAR 03: RUN
  ═══════════════════════════════════════════════════ -->
  <section class="sv-section" id="run">
    <span class="sv-watermark">Run</span>

    <div class="sv-container">
      <div class="sv-cat-banner">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/it.webp'); ?>" alt="Run: Website maintenance, hosting, and digital infrastructure" loading="lazy">
        <div class="sv-cat-scrim"></div>
        <div class="sv-cat-content">
          <span class="sv-cat-badge">Pillar 03 / Run</span>
          <h2>Run</h2>
          <p>Continuous support, server uptime, security patches, and email infrastructure so you never face downtime or lost opportunities.</p>
        </div>
      </div>

      <div class="sv-services-list">
        <!-- 1. Website Maintenance (Care Plan) -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="sv-service-row">
          <span class="sv-service-rule"></span>
          <div class="sv-service-body">
            <h3>Website Maintenance (Care Plan)</h3>
            <p>Proactive weekly core and plugin updates, automated security checks, schedule updates, and emergency technical troubleshooting.</p>
          </div>
          <span class="sv-service-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </span>
        </a>

        <!-- 2. Hosting & Email -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="sv-service-row">
          <span class="sv-service-rule"></span>
          <div class="sv-service-body">
            <h3>Hosting &amp; Email</h3>
            <p>Managed high-speed cloud server hosting, automated daily backups, SSL security, and corporate Google Workspace email setups.</p>
          </div>
          <span class="sv-service-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </span>
        </a>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       CTA SECTION
  ═══════════════════════════════════════════════════ -->
  <section class="sv-cta-wrap">
    <div class="sv-container">
      <div class="sv-cta-card">
        <div class="sv-cta-text">
          <h2>Planning a new project or looking to upgrade your digital operations?</h2>
          <p>Send us your current site or project details and we'll show you what to fix first, free.</p>
        </div>

        <div class="sv-cta-actions">
          <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="sv-btn-pill-primary">
            Get a free website check
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="sv-btn-pill-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            Talk to us on WhatsApp
          </a>
        </div>
      </div>
    </div>
  </section>
</div>

<?php
get_footer();