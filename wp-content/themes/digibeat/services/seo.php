<?php
/**
 * Template Name: Services - SEO & GEO
 * Slug: seo
 * URL: /services/seo/
 *
 * SEO and GEO services in Kozhikode for businesses and hospitals
 */
$pageTitle   = "SEO & GEO Services in Kozhikode for Businesses and Hospitals — Digibeat";
$pageDesc    = "SEO and GEO (Generative Engine Optimisation) services in Kozhikode. Technical SEO, local search, Google Business Profile, and rankings in Google AI Overviews, ChatGPT, Claude and Gemini.";
$active_page = 'services';

include get_template_directory() . '/header.php';
?>

<style>
  :root {
    --seo-bg: #FFFFFF;
    --seo-bg-soft: #F8FAFC;
    --seo-bg-alt: #F1F5F9;
    --seo-ink: #0B1324;
    --seo-body: #475569;
    --seo-muted: #64748B;
    --seo-primary: #3B5BF5;
    --seo-primary-hover: #2643D0;
    --seo-primary-soft: #EEF2FF;
    --seo-primary-border: rgba(59, 91, 245, 0.18);
    --seo-geo: #059669;
    --seo-geo-soft: #ECFDF5;
    --seo-geo-border: rgba(5, 150, 105, 0.2);
    --seo-line: #E2E8F0;
    --seo-card: #FFFFFF;
    --seo-shadow: 0 4px 20px rgba(11, 19, 36, 0.05);
    --seo-shadow-lg: 0 18px 40px -12px rgba(11, 19, 36, 0.09);
    --seo-radius: 20px;
  }

  .seo-page {
    background-color: var(--seo-bg);
    color: var(--seo-ink);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
    overflow-x: clip;
    line-height: 1.6;
  }
  .seo-page * {
    box-sizing: border-box;
  }

  .seo-wrap {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* Wide sections up to 1440px */
  .seo-hero .seo-wrap,
  .seo-cases-sec .seo-wrap,
  .seo-toggles-sec .seo-wrap,
  .seo-geo-sec .seo-wrap,
  .seo-report-sec .seo-wrap,
  .seo-team-sec .seo-wrap,
  .seo-faq-sec .seo-wrap,
  .seo-cta-sec .seo-wrap {
    max-width: 1440px;
  }

  /* Section utility */
  .seo-sec {
    padding: 96px 0;
    position: relative;
  }
  .seo-sec.alt {
    background-color: var(--seo-bg-soft);
  }
  .seo-sec.border-top {
    border-top: 1px solid var(--seo-line);
  }

  .seo-sec-head {
    max-width: 820px;
    margin: 0 auto 52px;
    text-align: center;
  }
  .seo-sec-head.align-left {
    text-align: left;
    margin-left: 0;
    margin-right: 0;
  }
  .seo-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: var(--seo-primary);
    background: var(--seo-primary-soft);
    padding: 6px 14px;
    border-radius: 999px;
    margin-bottom: 18px;
  }
  .seo-eyebrow.geo {
    color: var(--seo-geo);
    background: var(--seo-geo-soft);
    border: 1px solid var(--seo-geo-border);
  }
  .seo-sec-head h2 {
    font-size: clamp(30px, 3.8vw, 44px);
    font-weight: 800;
    line-height: 1.18;
    color: var(--seo-ink);
    letter-spacing: -0.025em;
    margin: 0 0 16px;
  }
  .seo-sec-lead {
    font-size: clamp(16px, 1.4vw, 18.5px);
    line-height: 1.62;
    color: var(--seo-body);
    margin: 0;
  }

  /* =========================================================
     1. HERO SECTION
     ========================================================= */
  .seo-hero {
    padding: 120px 0 84px;
    background: radial-gradient(circle at 80% 20%, rgba(59, 91, 245, 0.05) 0%, transparent 60%),
                radial-gradient(circle at 10% 80%, rgba(5, 150, 105, 0.04) 0%, transparent 50%),
                #FFFFFF;
    border-bottom: 1px solid var(--seo-line);
    position: relative;
  }
  .seo-hero-inner {
    max-width: 980px;
    margin: 0 auto;
    text-align: center;
  }
  .seo-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 18px;
    border-radius: 999px;
    background: #FFFFFF;
    border: 1px solid var(--seo-line);
    box-shadow: 0 2px 8px rgba(11, 19, 36, 0.04);
    font-size: 13px;
    font-weight: 600;
    color: var(--seo-ink);
    margin-bottom: 26px;
  }
  .seo-gradient-text,
  .seo-hero h1 .seo-gradient-text {
    background: linear-gradient(135deg, #1E293B 0%, #2563EB 50%, #7C3AED 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    color: transparent;
    display: inline;
  }
  .seo-hero-badge .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--seo-geo);
    box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.2);
  }
  .seo-hero h1 {
    font-size: clamp(34px, 4.8vw, 56px);
    font-weight: 800;
    line-height: 1.14;
    letter-spacing: -0.03em;
    color: var(--seo-ink);
    margin: 0 0 24px;
  }
  .seo-hero-lead {
    font-size: clamp(17px, 1.5vw, 19.5px);
    line-height: 1.68;
    color: var(--seo-body);
    margin: 0 auto 36px;
    max-width: 860px;
  }

  /* Hero Actions */
  .seo-hero-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 48px;
  }
  .seo-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--seo-primary);
    color: #FFFFFF;
    padding: 16px 28px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.24s ease;
    box-shadow: 0 8px 24px rgba(59, 91, 245, 0.25);
  }
  .seo-btn-primary:hover {
    background: var(--seo-primary-hover);
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(59, 91, 245, 0.32);
    color: #FFFFFF;
  }
  .seo-btn-primary svg {
    transition: transform 0.2s ease;
  }
  .seo-btn-primary:hover svg {
    transform: translateX(3px);
  }
  .seo-hero-second {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    font-size: 15.5px;
    color: var(--seo-body);
  }
  .seo-hero-second a {
    color: var(--seo-ink);
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
    transition: color 0.2s;
  }
  .seo-hero-second a:hover {
    color: var(--seo-primary);
  }

  /* Stats / Numbers Counter Strip (like about.php) */
  .seo-numbers-strip {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 32px;
    max-width: 860px;
    margin: 40px auto 0;
    padding-top: 36px;
    border-top: 1px solid var(--seo-line);
    text-align: center;
    width: 100%;
  }
  .seo-num-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    min-width: 0;
  }
  .seo-num-item:not(:last-child)::after {
    content: "";
    position: absolute;
    right: -16px;
    top: 20%;
    height: 60%;
    width: 1px;
    background: var(--seo-line);
  }
  .seo-num-value {
    font-size: clamp(38px, 4.2vw, 56px);
    font-weight: 800;
    line-height: 1;
    letter-spacing: -0.035em;
    color: var(--seo-ink);
    font-variant-numeric: tabular-nums;
    margin-bottom: 8px;
    white-space: nowrap;
  }
  .seo-num-label {
    font-size: 14.5px;
    font-weight: 600;
    color: var(--seo-muted);
    letter-spacing: -0.01em;
  }

  /* =========================================================
     2. CASE STUDIES (2 CARDS)
     ========================================================= */
  .seo-cases-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
    max-width: 1040px;
    margin: 0 auto;
  }
  .seo-case-card {
    background: #FFFFFF;
    border: 1px solid var(--seo-line);
    border-radius: var(--seo-radius);
    overflow: hidden;
    box-shadow: var(--seo-shadow);
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
  }
  .seo-case-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--seo-shadow-lg);
    border-color: var(--seo-primary-border);
  }
  .seo-case-thumb {
    position: relative;
    aspect-ratio: 16 / 9;
    max-height: 250px;
    overflow: hidden;
    background: #0B1324;
  }
  .seo-case-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
  }
  .seo-case-card:hover .seo-case-thumb img {
    transform: scale(1.03);
  }
  .seo-case-badge {
    position: absolute;
    top: 14px;
    left: 14px;
    background: rgba(11, 19, 36, 0.85);
    backdrop-filter: blur(8px);
    color: #FFFFFF;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.04em;
    padding: 5px 12px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.15);
  }
  .seo-case-body {
    padding: 24px 26px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
  }
  .seo-case-client {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--seo-primary);
    margin-bottom: 6px;
  }
  .seo-case-card h3 {
    font-size: clamp(18px, 1.6vw, 21px);
    font-weight: 800;
    line-height: 1.3;
    color: var(--seo-ink);
    margin: 0 0 12px;
    letter-spacing: -0.015em;
  }
  .seo-case-text {
    font-size: 14.5px;
    line-height: 1.6;
    color: var(--seo-body);
    margin: 0 0 20px;
    flex-grow: 1;
  }
  .seo-case-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    color: var(--seo-primary);
    text-decoration: none;
    transition: gap 0.2s ease;
    margin-top: auto;
  }
  .seo-case-link:hover {
    gap: 12px;
    text-decoration: underline;
  }

  /* =========================================================
     3. CLIENT LOGOS & TESTIMONIALS SLIDER
     ========================================================= */
  .seo-social-proof {
    padding: 70px 0 90px;
    background: #FFFFFF;
    border-top: 1px solid var(--seo-line);
    border-bottom: 1px solid var(--seo-line);
  }
  .seo-logos-header {
    text-align: center;
    font-size: 13.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--seo-muted);
    margin-bottom: 30px;
  }
  .seo-logos-strip {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 36px 48px;
    flex-wrap: wrap;
    margin-bottom: 64px;
  }
  .seo-logo-item {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 64px;
    padding: 6px 12px;
    transition: transform 0.25s ease;
  }
  .seo-logo-item:hover {
    transform: translateY(-2px);
  }
  .seo-logo-item img {
    height: 48px;
    max-height: 56px;
    max-width: 160px;
    width: auto;
    object-fit: contain;
    display: block;
  }

  /* Testimonials slider deck */
  .seo-testi-wrap {
    max-width: 1080px;
    margin: 0 auto;
    position: relative;
  }
  .seo-testi-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 28px;
  }
  .seo-testi-card {
    background: #FFFFFF;
    border: 1px solid var(--seo-line);
    border-radius: 20px;
    padding: 34px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.25s ease;
    box-shadow: 0 4px 18px rgba(11, 19, 36, 0.04);
  }
  .seo-testi-card:hover {
    border-color: var(--seo-primary-border);
    box-shadow: 0 12px 32px -10px rgba(59, 91, 245, 0.1);
    transform: translateY(-3px);
  }
  .seo-testi-meta-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 22px;
  }
  .seo-testi-logo {
    height: 32px;
    max-width: 130px;
    object-fit: contain;
    flex-shrink: 0;
  }
  .seo-testi-quote {
    font-size: 15.5px;
    line-height: 1.75;
    color: var(--seo-body);
    margin: 0 0 26px;
    font-style: italic;
    flex-grow: 1;
  }
  .seo-testi-author {
    display: flex;
    align-items: center;
    gap: 18px;
    border-top: 1px solid #F1F5F9;
    padding-top: 20px;
    margin-top: auto;
  }
  /* Large avatar matching hospitals.php */
  .seo-testi-avatar {
    --face: 50% 22%;
    --zoom: 1;
    position: relative;
    flex-shrink: 0;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    overflow: hidden;
    background: #EEF2F6;
    box-shadow: 0 0 0 3px #ffffff, 0 0 0 5px #E2E8F7, 0 10px 24px -10px rgba(11, 19, 36, 0.35);
  }
  .seo-testi-avatar .seo-testi-photo {
    display: block;
    width: 100%;
    height: 100%;
    max-width: none;
    object-fit: cover;
    object-position: var(--face);
    transform: scale(var(--zoom));
    transform-origin: var(--face);
    image-rendering: auto;
    transition: transform 0.4s ease;
  }
  .seo-testi-card:hover .seo-testi-avatar .seo-testi-photo {
    transform: scale(calc(var(--zoom) * 1.06));
  }
  .seo-testi-meta strong {
    display: block;
    font-size: 16px;
    font-weight: 700;
    color: var(--seo-ink);
    margin-bottom: 2px;
  }
  .seo-testi-meta span {
    display: block;
    font-size: 13.5px;
    color: var(--seo-muted);
    line-height: 1.45;
  }

  /* =========================================================
     4. WHAT WE DO EACH MONTH (TOGGLES / ACCORDION)
     ========================================================= */
  .seo-toggles-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
    max-width: 980px;
    margin: 0 auto;
  }
  .seo-toggle-item {
    background: #FFFFFF;
    border: 1px solid var(--seo-line);
    border-radius: 16px;
    overflow: hidden;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
  }
  .seo-toggle-item.is-open {
    border-color: var(--seo-primary);
    box-shadow: 0 8px 24px rgba(59, 91, 245, 0.08);
  }
  .seo-toggle-btn {
    width: 100%;
    padding: 24px 28px;
    background: none;
    border: none;
    cursor: pointer;
    text-align: left;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    font-family: inherit;
    transition: background 0.2s;
  }
  .seo-toggle-btn:hover {
    background: rgba(248, 250, 252, 0.8);
  }
  .seo-toggle-title-wrap {
    display: flex;
    align-items: center;
    gap: 16px;
  }
  .seo-toggle-title {
    font-size: clamp(18px, 1.8vw, 21px);
    font-weight: 700;
    color: var(--seo-ink);
    margin: 0;
    letter-spacing: -0.01em;
  }
  .seo-toggle-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--seo-bg-soft);
    border: 1px solid var(--seo-line);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: var(--seo-ink);
    transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1), background 0.2s, border-color 0.2s;
  }
  .seo-toggle-item.is-open .seo-toggle-icon {
    transform: rotate(45deg);
    background: var(--seo-primary-soft);
    border-color: var(--seo-primary-border);
    color: var(--seo-primary);
  }
  .seo-toggle-body {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.32s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .seo-toggle-content {
    padding: 0 28px 24px 28px;
    font-size: 16px;
    line-height: 1.7;
    color: var(--seo-body);
  }

  /* =========================================================
     5. GEO (GENERATIVE ENGINE OPTIMISATION) SECTION
     ========================================================= */
  .seo-geo-layout {
    display: grid;
    grid-template-columns: 1fr 1.22fr;
    gap: 48px;
    align-items: start;
    max-width: 1240px;
    margin: 0 auto;
  }
  .seo-geo-visual-col {
    position: sticky;
    top: 96px;
  }
  .seo-geo-img-frame {
    background: transparent;
    border: none;
    border-radius: 18px;
    overflow: hidden;
    padding: 0;
    box-shadow: none;
  }
  .seo-geo-img-frame img {
    width: 100%;
    height: auto;
    display: block;
    border-radius: 18px;
    object-fit: cover;
  }
  .seo-geo-text {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }
  .seo-geo-intro {
    font-size: 16.5px;
    line-height: 1.7;
    color: var(--seo-body);
    margin: 0;
  }
  .seo-geo-steps-head {
    font-size: 19px;
    font-weight: 800;
    color: var(--seo-ink);
    margin: 6px 0 2px;
  }
  /* GEO Toggles (no card boxes, clean accordion list) */
  .seo-geo-toggles {
    display: flex;
    flex-direction: column;
    border-top: 1px solid var(--seo-line);
    border-bottom: 1px solid var(--seo-line);
    margin: 8px 0 16px;
  }
  .seo-geo-toggle {
    border-bottom: 1px solid var(--seo-line);
    background: transparent;
  }
  .seo-geo-toggle:last-child {
    border-bottom: none;
  }
  .seo-geo-toggle-btn {
    width: 100%;
    padding: 18px 8px;
    background: transparent;
    border: none;
    cursor: pointer;
    text-align: left;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    font-family: inherit;
    border-radius: 8px;
    transition: background 0.2s ease, color 0.2s ease;
  }
  .seo-geo-toggle-btn:hover {
    background: rgba(5, 150, 105, 0.05);
  }
  .seo-geo-toggle-btn:hover .seo-geo-toggle-title {
    color: var(--seo-geo);
  }
  .seo-geo-toggle-title {
    font-size: 17.5px;
    font-weight: 700;
    color: var(--seo-ink);
    margin: 0;
    line-height: 1.35;
    letter-spacing: -0.01em;
    transition: color 0.2s ease;
  }
  .seo-geo-toggle.is-open .seo-geo-toggle-title {
    color: var(--seo-geo);
  }
  .seo-geo-toggle-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--seo-geo-soft);
    border: 1px solid var(--seo-geo-border);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: var(--seo-geo);
    transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1), background 0.2s, color 0.2s;
  }
  .seo-geo-toggle.is-open .seo-geo-toggle-icon {
    transform: rotate(45deg);
    background: var(--seo-geo);
    color: #FFFFFF;
  }
  .seo-geo-toggle-body {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.32s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .seo-geo-toggle-content {
    padding: 0 8px 18px 8px;
    font-size: 15px;
    line-height: 1.65;
    color: var(--seo-body);
  }
  .seo-geo-disclaimer {
    font-size: 14px;
    line-height: 1.6;
    color: var(--seo-muted);
    background: var(--seo-bg-alt);
    padding: 14px 20px;
    border-radius: 12px;
    border-left: 3px solid var(--seo-geo);
    margin-top: 6px;
  }

  /* =========================================================
     6. WHAT YOU SEE EVERY MONTH (REPORT DASHBOARD CARDS)
     ========================================================= */
  .seo-report-sec {
    position: relative;
    background-color: #FFFFFF;
    overflow: hidden;
  }
  .seo-report-sec::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 50%;
    background-color: #0B1324;
    z-index: 0;
  }
  .seo-report-sec .seo-wrap {
    position: relative;
    z-index: 1;
  }
  .seo-report-sec .seo-sec-head h2 {
    color: #FFFFFF;
  }
  .seo-report-sec .seo-sec-lead {
    color: #94A3B8;
  }
  .seo-report-sec .seo-eyebrow {
    background: rgba(59, 91, 245, 0.2);
    color: #93C5FD;
    border-color: rgba(147, 197, 253, 0.35);
  }
  .seo-report-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }
  .seo-report-card {
    background: #FFFFFF;
    border: 1px solid var(--seo-line);
    border-radius: 18px;
    padding: 28px;
    display: flex;
    flex-direction: column;
    box-shadow: var(--seo-shadow);
    transition: all 0.25s ease;
  }
  .seo-report-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--seo-shadow-lg);
    border-color: var(--seo-primary-border);
  }
  .seo-report-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: var(--seo-primary-soft);
    color: var(--seo-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
  }
  .seo-report-card h3 {
    font-size: 19px;
    font-weight: 800;
    color: var(--seo-ink);
    margin: 0 0 10px;
    line-height: 1.3;
  }
  .seo-report-card p {
    font-size: 14.5px;
    line-height: 1.6;
    color: var(--seo-body);
    margin: 0;
  }

  /* =========================================================
     7. HOW LONG SEO TAKES & WHO DOES THE WORK
     ========================================================= */
  .seo-duo-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 32px;
  }
  .seo-duo-card {
    background: #FFFFFF;
    border: 1px solid var(--seo-line);
    border-radius: var(--seo-radius);
    padding: 44px;
    box-shadow: var(--seo-shadow);
  }
  .seo-duo-card.accent {
    background: linear-gradient(135deg, rgba(59, 91, 245, 0.03) 0%, rgba(248, 250, 252, 0.8) 100%);
    border-color: var(--seo-primary-border);
  }
  .seo-duo-card h2 {
    font-size: clamp(24px, 2.2vw, 30px);
    font-weight: 800;
    line-height: 1.25;
    color: var(--seo-ink);
    margin: 0 0 16px;
    letter-spacing: -0.02em;
  }
  .seo-duo-card p {
    font-size: 16px;
    line-height: 1.68;
    color: var(--seo-body);
    margin: 0 0 20px;
  }
  .seo-duo-card p:last-child {
    margin-bottom: 0;
  }
  .seo-duo-meta {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid var(--seo-line);
  }
  .seo-duo-meta .badge {
    padding: 6px 14px;
    border-radius: 999px;
    background: var(--seo-primary-soft);
    color: var(--seo-primary);
    font-weight: 700;
    font-size: 13px;
  }

  /* =========================================================
     8. FAQ SECTION (SMOOTH ACCORDION — MATCHING E-COMMERCE DESIGN)
     ========================================================= */
  .seo-faq-sec {
    padding: 96px 0;
    background: #FFFFFF;
  }
  .seo-faq-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-width: 980px;
    margin: 0 auto;
  }
  .seo-faq-item {
    background: #FFFFFF;
    border: 1px solid var(--seo-line);
    border-radius: 14px;
    overflow: hidden;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
  }
  .seo-faq-item.is-open {
    border-color: var(--seo-primary);
    box-shadow: 0 6px 20px rgba(59, 91, 245, 0.08);
  }
  .seo-faq-trigger {
    width: 100%;
    padding: 20px 24px;
    background: none;
    border: none;
    cursor: pointer;
    text-align: left;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    font-family: inherit;
    transition: background 0.2s;
  }
  .seo-faq-trigger:hover {
    background: rgba(248, 250, 252, 0.7);
  }
  .seo-faq-question {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--seo-ink);
    margin: 0;
    line-height: 1.4;
    transition: color 0.2s ease;
  }
  .seo-faq-item.is-open .seo-faq-question {
    color: var(--seo-primary);
  }
  .seo-faq-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--seo-bg-soft);
    border: 1px solid var(--seo-line);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: var(--seo-ink);
    transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1), background 0.2s, border-color 0.2s;
  }
  .seo-faq-item.is-open .seo-faq-icon {
    transform: rotate(45deg);
    background: var(--seo-primary-soft);
    border-color: var(--seo-primary-border);
    color: var(--seo-primary);
  }
  .seo-faq-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.32s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .seo-faq-body {
    padding: 0 24px 22px;
    font-size: 15px;
    line-height: 1.68;
    color: var(--seo-body);
  }
  .seo-faq-body a {
    color: var(--seo-primary);
    font-weight: 600;
    text-decoration: underline;
  }

  /* =========================================================
     9. BOTTOM CTA SECTION
     ========================================================= */
  .seo-cta-sec {
    padding: 96px 0 110px;
    background: #FFFFFF;
  }
  .seo-cta-card {
    background: linear-gradient(135deg, #0B1324 0%, #0F172A 100%);
    border-radius: 24px;
    padding: 72px 48px;
    text-align: center;
    color: #FFFFFF;
    position: relative;
    overflow: hidden;
    box-shadow: 0 24px 60px -12px rgba(11, 19, 36, 0.25);
  }
  .seo-cta-card::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(59, 91, 245, 0.18) 0%, transparent 70%);
    pointer-events: none;
  }
  .seo-cta-card::after {
    content: "";
    position: absolute;
    bottom: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(5, 150, 105, 0.15) 0%, transparent 70%);
    pointer-events: none;
  }
  .seo-cta-content {
    position: relative;
    z-index: 2;
    max-width: 760px;
    margin: 0 auto;
  }
  .seo-cta-card h2 {
    font-size: clamp(32px, 3.8vw, 46px);
    font-weight: 800;
    line-height: 1.18;
    color: #FFFFFF;
    margin: 0 0 20px;
    letter-spacing: -0.025em;
  }
  .seo-cta-card p {
    font-size: clamp(16.5px, 1.5vw, 19px);
    line-height: 1.65;
    color: #CBD5E1;
    margin: 0 auto 38px;
  }
  .seo-cta-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 26px;
  }
  .seo-btn-cta {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--seo-primary);
    color: #FFFFFF;
    padding: 16px 32px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.24s ease;
    box-shadow: 0 8px 20px rgba(59, 91, 245, 0.35);
  }
  .seo-btn-cta:hover {
    background: #4E6DF7;
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(59, 91, 245, 0.45);
    color: #FFFFFF;
  }
  .seo-cta-phone {
    font-size: 15px;
    color: #94A3B8;
  }
  .seo-cta-phone a,
  .seo-phone-nowrap {
    color: #FFFFFF;
    font-weight: 600;
    text-decoration: underline;
    white-space: nowrap !important;
    display: inline-block;
  }

  /* =========================================================
     RESPONSIVE STYLES & MOBILE VIEW OPTIMIZATIONS
     ========================================================= */
  @media (max-width: 1024px) {
    .seo-cases-grid,
    .seo-duo-grid,
    .seo-geo-layout {
      grid-template-columns: 1fr;
    }
    .seo-geo-visual-col {
      position: static;
      max-width: 580px;
      margin: 0 auto;
      width: 100%;
    }
    .seo-report-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 768px) {
    .seo-wrap {
      padding: 0 20px;
    }
    .seo-sec {
      padding: 56px 0;
    }
    .seo-sec-head {
      margin-bottom: 32px;
    }
    .seo-sec-head h2 {
      font-size: clamp(23px, 6vw, 30px);
      margin-bottom: 10px;
    }
    .seo-sec-lead {
      font-size: 15px;
      line-height: 1.6;
    }
    .seo-eyebrow {
      font-size: 11px;
      padding: 5px 12px;
      margin-bottom: 12px;
    }

    /* Hero */
    .seo-hero {
      padding: 68px 0 44px;
    }
    .seo-hero-badge {
      font-size: 11.5px;
      padding: 6px 14px;
      margin-bottom: 18px;
      line-height: 1.35;
      display: inline-flex;
      max-width: 100%;
    }
    .seo-hero h1 {
      font-size: clamp(25px, 6.4vw, 36px);
      line-height: 1.2;
      margin-bottom: 16px;
    }
    .seo-hero-lead {
      font-size: 15px;
      line-height: 1.65;
      margin-bottom: 26px;
    }
    .seo-hero-actions {
      flex-direction: column;
      width: 100%;
      gap: 14px;
      margin-bottom: 32px;
    }
    .seo-btn-primary {
      width: 100%;
      justify-content: center;
      padding: 14px 22px;
      font-size: 15px;
    }
    .seo-hero-second {
      flex-direction: column;
      gap: 8px;
      text-align: center;
      font-size: 13.5px;
      width: 100%;
    }
    .seo-hero-second .sep {
      display: none;
    }
    .seo-numbers-strip {
      display: grid !important;
      grid-template-columns: repeat(3, 1fr) !important;
      gap: 8px !important;
      padding-top: 22px;
      margin-top: 24px;
      width: 100%;
    }
    .seo-num-item {
      padding: 0 4px;
      min-width: 0;
    }
    .seo-num-item:not(:last-child)::after {
      display: block;
      right: -4px;
      top: 15%;
      height: 70%;
      width: 1px;
      background: var(--seo-line);
    }
    .seo-num-value {
      font-size: clamp(20px, 6vw, 30px) !important;
      margin-bottom: 4px;
      white-space: nowrap;
    }
    .seo-num-label {
      font-size: clamp(10px, 2.7vw, 12px) !important;
      line-height: 1.25;
      text-align: center;
      word-break: normal;
    }

    /* Case Studies */
    .seo-cases-grid {
      grid-template-columns: 1fr;
      gap: 18px;
    }
    .seo-case-thumb {
      aspect-ratio: 16 / 9;
      max-height: 220px;
    }
    .seo-case-body {
      padding: 20px 18px;
    }
    .seo-case-client {
      font-size: 12px;
    }
    .seo-case-card h3 {
      font-size: 17.5px;
      line-height: 1.35;
      margin-bottom: 8px;
    }
    .seo-case-text {
      font-size: 14px;
      line-height: 1.55;
      margin-bottom: 16px;
    }
    .seo-case-link {
      font-size: 13.5px;
    }

    /* Client Logos & Testimonials */
    .seo-social-proof {
      padding: 48px 0 54px;
    }
    .seo-logos-header {
      font-size: 11.5px;
      margin-bottom: 20px;
      letter-spacing: 0.08em;
      padding: 0 10px;
      line-height: 1.5;
    }
    .seo-logos-strip {
      gap: 16px 20px;
      margin-bottom: 36px;
    }
    .seo-logo-item {
      height: 44px;
      padding: 4px 6px;
    }
    .seo-logo-item img {
      max-height: 34px;
      max-width: 110px;
    }
    .seo-testi-grid {
      grid-template-columns: 1fr;
      gap: 16px;
    }
    .seo-testi-card {
      padding: 22px 18px;
      border-radius: 16px;
    }
    .seo-testi-meta-top {
      margin-bottom: 16px;
    }
    .seo-testi-logo {
      height: 26px;
      max-width: 110px;
    }
    .seo-testi-quote {
      font-size: 14px;
      line-height: 1.65;
      margin-bottom: 18px;
    }
    .seo-testi-author {
      gap: 14px;
      padding-top: 16px;
    }
    .seo-testi-avatar {
      width: 64px;
      height: 64px;
    }
    .seo-testi-meta strong {
      font-size: 14.5px;
    }
    .seo-testi-meta span {
      font-size: 12.5px;
      line-height: 1.4;
    }

    /* Monthly Scope Toggles */
    .seo-toggles-grid {
      gap: 10px;
    }
    .seo-toggle-item {
      border-radius: 12px;
    }
    .seo-toggle-btn {
      padding: 16px 16px;
      gap: 12px;
    }
    .seo-toggle-title {
      font-size: 15.5px;
    }
    .seo-toggle-icon {
      width: 28px;
      height: 28px;
    }
    .seo-toggle-content {
      padding: 0 16px 16px;
      font-size: 13.5px;
      line-height: 1.6;
    }

    /* GEO Section */
    .seo-geo-layout {
      gap: 24px;
    }
    .seo-geo-visual-col {
      max-width: 100%;
    }
    .seo-geo-img-frame {
      padding: 0;
      border: none;
      background: transparent;
      box-shadow: none;
    }
    .seo-geo-intro {
      font-size: 14.5px;
      line-height: 1.65;
    }
    .seo-geo-steps-head {
      font-size: 17px;
    }
    .seo-geo-toggle-btn {
      padding: 14px 0;
    }
    .seo-geo-toggle-title {
      font-size: 15.5px;
    }
    .seo-geo-toggle-content {
      padding: 0 0 16px 0;
      font-size: 13.5px;
    }
    .seo-geo-disclaimer {
      padding: 12px 14px;
      font-size: 13px;
      border-radius: 10px;
    }

    /* Clear Reporting Cards */
    .seo-report-sec::before {
      height: 340px;
    }
    .seo-report-grid {
      grid-template-columns: 1fr;
      gap: 14px;
    }
    .seo-report-card {
      padding: 20px 18px;
      border-radius: 14px;
    }
    .seo-report-card[style] {
      grid-column: span 1 !important;
    }
    .seo-report-icon {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      margin-bottom: 12px;
    }
    .seo-report-card h3 {
      font-size: 16px;
      margin-bottom: 6px;
    }
    .seo-report-card p {
      font-size: 13.5px;
    }

    /* Duo Cards */
    .seo-duo-grid {
      grid-template-columns: 1fr;
      gap: 16px;
    }
    .seo-duo-card {
      padding: 24px 18px;
      border-radius: 16px;
    }
    .seo-duo-card h2 {
      font-size: 19px;
      margin-bottom: 10px;
    }
    .seo-duo-card p {
      font-size: 14px;
      line-height: 1.6;
      margin-bottom: 14px;
    }
    .seo-duo-meta {
      margin-top: 16px;
      padding-top: 16px;
      flex-wrap: wrap;
      gap: 10px;
    }

    /* FAQ Section */
    .seo-faq-sec {
      padding: 56px 0;
    }
    .seo-faq-list {
      gap: 10px;
    }
    .seo-faq-item {
      border-radius: 12px;
    }
    .seo-faq-trigger {
      padding: 15px 16px;
      gap: 12px;
    }
    .seo-faq-question {
      font-size: 14.5px;
      line-height: 1.4;
    }
    .seo-faq-icon {
      width: 26px;
      height: 26px;
    }
    .seo-faq-body {
      padding: 0 16px 15px;
      font-size: 13.5px;
      line-height: 1.6;
    }

    /* Bottom CTA */
    .seo-cta-sec {
      padding: 56px 0 72px;
    }
    .seo-cta-card {
      padding: 40px 18px;
      border-radius: 18px;
    }
    .seo-cta-card h2 {
      font-size: clamp(22px, 6vw, 30px);
      margin-bottom: 12px;
    }
    .seo-cta-card p {
      font-size: 14.5px;
      line-height: 1.6;
      margin-bottom: 26px;
    }
    .seo-cta-actions {
      flex-direction: column;
      width: 100%;
      margin-bottom: 20px;
      gap: 12px;
    }
    .seo-btn-cta {
      width: 100%;
      justify-content: center;
      padding: 14px 22px;
      font-size: 15px;
    }
    .seo-cta-phone {
      font-size: 13.5px;
      line-height: 1.6;
      text-align: center;
    }
  }

  @media (max-width: 480px) {
    .seo-wrap {
      padding: 0 16px;
    }
    .seo-hero {
      padding: 56px 0 36px;
    }
    .seo-hero h1 {
      font-size: clamp(23px, 6.8vw, 28px);
    }
    .seo-hero-badge {
      font-size: 11px;
      padding: 5px 12px;
    }
    .seo-numbers-strip {
      display: grid !important;
      grid-template-columns: repeat(3, 1fr) !important;
      gap: 4px !important;
      padding-top: 18px;
      margin-top: 20px;
      width: 100%;
    }
    .seo-num-item:not(:last-child)::after {
      right: -2px;
    }
    .seo-num-value {
      font-size: clamp(18px, 5.5vw, 24px) !important;
      white-space: nowrap;
    }
    .seo-num-label {
      font-size: clamp(9px, 2.5vw, 11px) !important;
      line-height: 1.2;
    }
    .seo-report-sec::before {
      height: 360px;
    }
    .seo-case-body {
      padding: 18px 16px;
    }
    .seo-testi-card {
      padding: 20px 16px;
    }
    .seo-testi-author {
      gap: 12px;
    }
    .seo-testi-avatar {
      width: 58px;
      height: 58px;
    }
    .seo-cta-card {
      padding: 34px 16px;
    }
  }

  /* =========================================================
     DESIGN REFRESH (adds motion, depth and colour; content unchanged)
     ========================================================= */
  :root {
    --seo-grad: linear-gradient(135deg, #3B5BF5 0%, #6D4AFF 55%, #0EA5E9 100%);
  }

  /* reveal on scroll (class is added by script, so nothing hides without JS) */
  .seo-rv { opacity: 0; transform: translateY(26px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1); transition-delay: var(--rv-d, 0ms); }
  .seo-rv.is-in { opacity: 1; transform: none; }

  .seo-sec-head h2 { letter-spacing: -0.035em; }

  /* ---------- 1. Hero: text left, video right ---------- */
  .seo-hero {
    padding: 96px 0 96px;
    overflow: hidden;
    isolation: isolate;
    background: linear-gradient(180deg, #F4F6FF 0%, #FFFFFF 100%);
  }
  .seo-hero-orb { position: absolute; z-index: -1; border-radius: 50%; filter: blur(80px); pointer-events: none; }
  .seo-hero-orb--a { width: 560px; height: 560px; left: -200px; top: -220px; background: rgba(99, 102, 241, .26); animation: seo-drift 18s ease-in-out infinite alternate; }
  .seo-hero-orb--b { width: 520px; height: 520px; right: -160px; bottom: -240px; background: rgba(14, 165, 233, .22); animation: seo-drift 22s ease-in-out infinite alternate-reverse; }
  @keyframes seo-drift { to { transform: translate(70px, 50px) scale(1.12); } }

  .seo-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
    gap: 64px;
    align-items: center;
    max-width: 1320px;
    margin: 0 auto;
  }
  .seo-hero-inner { max-width: none; margin: 0; text-align: left; min-width: 0; }
  .seo-hero h1 { font-size: clamp(36px, 4.4vw, 58px); line-height: 1.06; letter-spacing: -0.04em; }
  .seo-gradient-text,
  .seo-hero h1 .seo-gradient-text {
    background: linear-gradient(90deg, #3B5BF5, #7C3AED, #0EA5E9, #3B5BF5);
    background-size: 300% 100%;
    -webkit-background-clip: text; background-clip: text;
    animation: seo-shine 8s linear infinite;
  }
  @keyframes seo-shine { to { background-position: -300% 0; } }
  .seo-hero-lead { margin: 0 0 34px; max-width: 640px; font-size: clamp(16.5px, 1.35vw, 18px); line-height: 1.75; }
  .seo-hero-actions { justify-content: flex-start; margin-bottom: 0; }
  .seo-btn-primary {
    position: relative; overflow: hidden;
    background: var(--seo-grad);
    padding: 17px 30px;
    box-shadow: 0 16px 32px -12px rgba(59, 91, 245, .65);
  }
  .seo-btn-primary::after {
    content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: skewX(-20deg); transition: left .7s ease;
  }
  .seo-btn-primary:hover { background: var(--seo-grad); }
  .seo-btn-primary:hover::after { left: 120%; }

  .seo-numbers-strip {
    max-width: 620px;
    margin: 40px 0 0;
    padding-top: 0;
    border-top: 0;
    gap: 12px;
    text-align: left;
  }
  .seo-num-item {
    align-items: flex-start;
    padding: 18px 18px 16px;
    border-radius: 18px;
    background: rgba(255,255,255,.75);
    border: 1px solid var(--seo-line);
    box-shadow: 0 10px 26px -18px rgba(11, 19, 36, .25);
    transition: transform .3s ease, border-color .3s ease;
  }
  .seo-num-item:hover { transform: translateY(-3px); border-color: var(--seo-primary-border); }
  .seo-num-item:not(:last-child)::after { display: none; }
  .seo-num-value {
    font-size: clamp(30px, 3vw, 42px);
    background: var(--seo-grad);
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
  }
  .seo-num-label { font-size: 13.5px; }

  /* hero visual */
  .seo-hero-visual { position: relative; min-width: 0; padding: 0; }
  .seo-hero-visual::before {
    content: ""; position: absolute; z-index: -1; inset: 10px 0 18px 40px; border-radius: 34px;
    background: var(--seo-grad); opacity: .14; transform: rotate(-4deg);
  }

  /* hero video (replaces the old photo) */
  .seo-hv-video {
    position: relative;
    border-radius: 28px;
    overflow: hidden;
    background: #0B1324;
    aspect-ratio: 6 / 5;
    box-shadow: 0 40px 80px -36px rgba(11, 19, 36, .35);
  }
  .seo-hv-video video {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .seo-hv-browser {
    border-radius: 24px;
    background: #FFFFFF;
    border: 1px solid #E3E8F2;
    box-shadow: 0 40px 80px -36px rgba(11, 19, 36, .35);
    overflow: hidden;
  }
  .seo-hv-bar { display: flex; align-items: center; gap: 7px; padding: 14px 18px; background: #F4F6FB; border-bottom: 1px solid #E8ECF4; }
  .seo-hv-bar i { width: 10px; height: 10px; border-radius: 50%; background: #FF5F56; }
  .seo-hv-bar i:nth-child(2) { background: #FFBD2E; }
  .seo-hv-bar i:nth-child(3) { background: #27C93F; }
  .seo-hv-bar span { flex: 1; height: 22px; margin-left: 10px; border-radius: 8px; background: #FFFFFF; border: 1px solid #E8ECF4; }
  .seo-hv-search {
    display: flex; align-items: center; gap: 10px;
    margin: 22px 22px 18px; padding: 13px 18px;
    border-radius: 999px; border: 1.5px solid #E2E8F0;
    color: #94A3B8; font-size: 15px; font-weight: 500;
    box-shadow: 0 6px 18px -12px rgba(11,19,36,.25);
  }
  .seo-hv-typed {
    color: var(--seo-ink); white-space: nowrap; overflow: hidden;
    border-right: 2px solid var(--seo-primary);
    width: 0; max-width: 100%;
    animation: seo-type 7s steps(30, end) infinite, seo-caret .8s step-end infinite;
  }
  @keyframes seo-type { 0% { width: 0; } 35%, 85% { width: 30ch; } 100% { width: 0; } }
  @keyframes seo-caret { 50% { border-color: transparent; } }
  .seo-hv-results { display: flex; flex-direction: column; gap: 10px; padding: 0 22px 24px; }
  .seo-hv-result {
    display: flex; align-items: center; gap: 14px;
    padding: 14px 16px; border-radius: 16px; border: 1px solid #EEF1F6;
  }
  .seo-hv-rank {
    flex-shrink: 0; width: 30px; height: 30px; border-radius: 10px;
    display: grid; place-items: center;
    background: #F1F5F9; color: #94A3B8; font-size: 13px; font-weight: 800;
  }
  .seo-hv-lines { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 7px; }
  .seo-hv-lines b, .seo-hv-lines i { display: block; height: 8px; border-radius: 6px; background: #E9EEF5; }
  .seo-hv-lines b { height: 10px; width: 62%; background: #CBD5E1; }
  .seo-hv-lines i { width: 88%; }
  .seo-hv-lines i.s { width: 54%; }
  .seo-hv-result.is-top {
    border-color: rgba(59, 91, 245, .35);
    background: linear-gradient(90deg, #EEF2FF, #FFFFFF);
    animation: seo-glow 3.2s ease-in-out infinite;
  }
  .seo-hv-result.is-top .seo-hv-rank { background: var(--seo-grad); color: #fff; }
  .seo-hv-result.is-top .seo-hv-lines b { background: var(--seo-primary); opacity: .75; }
  .seo-hv-stars { flex-shrink: 0; color: #F59E0B; font-size: 12px; letter-spacing: 1px; }
  @keyframes seo-glow { 50% { box-shadow: 0 0 0 6px rgba(59, 91, 245, .10); } }

  /* ---------- 2. Case studies ---------- */
  .seo-cases-sec { background: linear-gradient(180deg, #F8FAFC, #FFFFFF); }
  .seo-cases-grid { gap: 28px; max-width: 1120px; }
  .seo-case-card { border-radius: 26px; }
  .seo-case-card:hover { transform: translateY(-6px); box-shadow: 0 34px 60px -30px rgba(59, 91, 245, .45); }
  .seo-case-thumb { max-height: 280px; }
  .seo-case-thumb::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 50%, rgba(11,19,36,.35)); pointer-events: none; }
  .seo-case-card:hover .seo-case-thumb img { transform: scale(1.06); }
  .seo-case-client {
    display: inline-flex; width: fit-content; align-items: center; gap: 6px;
    padding: 5px 12px; border-radius: 999px; background: var(--seo-primary-soft);
  }
  .seo-case-card h3 { letter-spacing: -0.02em; }
  .seo-case-link {
    width: fit-content;
    padding: 10px 16px; border-radius: 999px;
    background: var(--seo-bg-soft); border: 1px solid var(--seo-line);
    transition: background .25s ease, color .25s ease, border-color .25s ease;
  }
  .seo-case-card:hover .seo-case-link { background: var(--seo-primary); border-color: var(--seo-primary); color: #fff; }
  .seo-case-link svg { transition: transform .25s ease; }
  .seo-case-card:hover .seo-case-link svg { transform: translateX(3px); }

  /* ---------- 3. Logos & testimonials ---------- */
  .seo-logo-item { opacity: .85; transition: opacity .3s ease, transform .3s ease; }
  .seo-logo-item:hover { opacity: 1; transform: translateY(-3px); }
  .seo-testi-card { position: relative; border-radius: 26px; overflow: hidden; isolation: isolate; }
  .seo-testi-card::before {
    content: "\201C"; position: absolute; z-index: -1; right: 22px; top: -10px;
    font-family: Georgia, serif; font-size: 160px; line-height: 1; color: rgba(59, 91, 245, .08);
  }
  .seo-testi-card::after { content: ""; position: absolute; left: 0; top: 0; height: 4px; width: 0; background: var(--seo-grad); transition: width .5s ease; }
  .seo-testi-card:hover::after { width: 100%; }

  /* ---------- 4. What we do each month: numbered, two columns ---------- */
  .seo-toggles-grid { counter-reset: seo-month; }
  .seo-toggle-item { border-radius: 18px; transition: border-color .25s ease, box-shadow .25s ease, transform .25s ease; }
  .seo-toggle-item:hover { transform: translateY(-2px); }
  .seo-toggle-item.is-open { box-shadow: 0 22px 44px -26px rgba(59, 91, 245, .45); }
  .seo-toggle-title-wrap { display: flex; align-items: center; gap: 14px; }
  .seo-toggle-title-wrap::before {
    counter-increment: seo-month; content: counter(seo-month, decimal-leading-zero);
    flex-shrink: 0; width: 40px; height: 40px; border-radius: 12px;
    display: grid; place-items: center;
    background: var(--seo-bg-alt); color: var(--seo-muted);
    font-size: 13px; font-weight: 800;
    transition: background .25s ease, color .25s ease;
  }
  .seo-toggle-item.is-open .seo-toggle-title-wrap::before { background: var(--seo-grad); color: #fff; }
  .seo-toggle-content { padding-left: 82px; }

  /* ---------- 5. GEO ---------- */
  .seo-geo-sec { overflow: hidden; isolation: isolate; }
  .seo-geo-sec::before {
    content: ""; position: absolute; z-index: -1; width: 600px; height: 600px; left: -220px; top: 20%; border-radius: 50%;
    background: radial-gradient(circle, rgba(5, 150, 105, .14), transparent 65%);
  }
  .seo-geo-img-frame { position: relative; border-radius: 26px; overflow: visible; }
  .seo-geo-img-frame img { border-radius: 26px; }
  .seo-geo-toggles { counter-reset: seo-geo; }
  .seo-geo-toggle-btn { gap: 14px; }
  .seo-geo-toggle-title { display: flex; align-items: center; gap: 12px; }
  .seo-geo-toggle-title::before {
    counter-increment: seo-geo; content: counter(seo-geo);
    flex-shrink: 0; width: 30px; height: 30px; border-radius: 50%;
    display: grid; place-items: center;
    border: 1.5px solid var(--seo-geo-border); color: var(--seo-geo);
    font-size: 13px; font-weight: 800; background: #fff;
    transition: background .25s ease, color .25s ease, border-color .25s ease;
  }
  .seo-geo-toggle.is-open .seo-geo-toggle-title::before { background: var(--seo-geo); border-color: var(--seo-geo); color: #fff; }
  .seo-geo-toggle-content { padding-left: 50px; }

  /* ---------- 6. Report cards ---------- */
  .seo-report-sec::after {
    content: ""; position: absolute; z-index: 0; width: 640px; height: 640px; right: -200px; top: -300px; border-radius: 50%;
    background: radial-gradient(circle, rgba(109, 74, 255, .45), transparent 62%); pointer-events: none;
  }
  .seo-report-sec .seo-wrap { z-index: 1; }
  .seo-report-card { border-radius: 22px; transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
  .seo-report-card:hover { transform: translateY(-5px); box-shadow: 0 30px 56px -28px rgba(11, 19, 36, .45); }
  .seo-report-icon { transition: background .3s ease, color .3s ease, transform .3s ease; }
  .seo-report-card:hover .seo-report-icon { background: var(--seo-grad); color: #fff; transform: rotate(-6deg); }
  .seo-report-card.featured { background: linear-gradient(160deg, #ECFDF5, #FFFFFF 60%); border-color: var(--seo-geo-border); }
  .seo-report-card.featured .seo-report-icon { background: var(--seo-geo); color: #fff; }

  /* ---------- 7. How long / who ---------- */
  .seo-duo-card { position: relative; overflow: hidden; isolation: isolate; border-radius: 26px; transition: transform .3s ease, box-shadow .3s ease; }
  .seo-duo-card:hover { transform: translateY(-4px); box-shadow: 0 30px 56px -30px rgba(59, 91, 245, .4); }
  .seo-duo-card::after {
    content: ""; position: absolute; z-index: -1; width: 220px; height: 220px; right: -60px; bottom: -80px; border-radius: 50%;
    border: 30px solid var(--seo-primary); opacity: .06;
  }
  .seo-duo-card.accent { background: var(--seo-grad); border-color: transparent; color: #fff; }
  .seo-duo-card.accent::after { border-color: #fff; opacity: .1; }
  .seo-duo-card.accent h2 { color: #fff; }
  .seo-duo-card.accent p { color: rgba(255,255,255,.88); }
  .seo-duo-card.accent .seo-eyebrow { background: rgba(255,255,255,.16); color: #fff; }

  /* ---------- 8. FAQ ---------- */
  .seo-faq-item { transition: border-color .25s ease, box-shadow .25s ease, transform .25s ease; }
  .seo-faq-item:hover { border-color: #CBD5E1; }
  .seo-faq-item.is-open { box-shadow: 0 20px 44px -26px rgba(59, 91, 245, .4); }

  /* ---------- 9. CTA ---------- */
  .seo-cta-card { isolation: isolate; }
  .seo-btn-cta { position: relative; overflow: hidden; animation: seo-pulse 2.8s ease-in-out infinite; }
  @keyframes seo-pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, .45); } 50% { box-shadow: 0 0 0 12px rgba(99, 102, 241, 0); } }

  /* ---------- responsive ---------- */
  @media (min-width: 1025px) {
    .seo-toggles-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; align-items: start; max-width: 1180px; }
  }
  @media (max-width: 1100px) {
    .seo-hero-grid { gap: 40px; }
  }
  @media (max-width: 1024px) {
    .seo-hero-grid { grid-template-columns: minmax(0, 1fr); gap: 48px; }
    .seo-hero-inner { text-align: center; }
    .seo-hero-lead { margin-left: auto; margin-right: auto; }
    .seo-hero-actions { justify-content: center; }
    .seo-numbers-strip { margin-left: auto; margin-right: auto; text-align: center; }
    .seo-num-item { align-items: center; }
    .seo-hero-visual { max-width: 560px; width: 100%; margin: 0 auto; }
  }
  @media (max-width: 768px) {
    .seo-hero { padding: 56px 0 64px; }
    .seo-numbers-strip { gap: 8px; margin-top: 30px; }
    .seo-num-item { padding: 14px 8px 12px; border-radius: 14px; }
    .seo-hero-visual { padding: 0; }
    .seo-hv-video { border-radius: 20px; }
    .seo-hv-search { margin: 16px 14px 12px; padding: 11px 14px; font-size: 13.5px; }
    .seo-hv-results { padding: 0 14px 16px; gap: 8px; }
    .seo-hv-result { padding: 11px 12px; gap: 10px; border-radius: 13px; }
    .seo-hv-stars { display: none; }
    .seo-toggle-title-wrap { gap: 12px; }
    .seo-toggle-title-wrap::before { width: 34px; height: 34px; border-radius: 10px; font-size: 12px; }
    .seo-toggle-content { padding-left: 16px; }
    .seo-geo-toggle-content { padding-left: 42px; }
    .seo-case-card:hover, .seo-report-card:hover, .seo-duo-card:hover, .seo-toggle-item:hover { transform: none; }
  }
  @media (max-width: 480px) {
    .seo-num-value { font-size: 28px; }
    .seo-num-label { font-size: 12px; }
  }
  @media (prefers-reduced-motion: reduce) {
    .seo-page *, .seo-page *::before, .seo-page *::after { animation: none !important; transition: none !important; }
    .seo-rv { opacity: 1; transform: none; }
    .seo-hv-typed { width: auto; border-right: 0; }
  }

  /* =========================================================
     DESIGN REFRESH 2 (more life; content unchanged)
     ========================================================= */
  /* hero stat cards: gradient edge on hover */
  .seo-num-item { position: relative; overflow: hidden; }
  .seo-num-item::after { content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 3px; background: var(--seo-grad); transform: scaleX(0); transform-origin: left; transition: transform .45s ease; }
  .seo-num-item:hover::after { transform: scaleX(1); }
  .seo-hv-video { transition: transform .6s ease; }
  .seo-hero-visual:hover .seo-hv-video { transform: translateY(-4px); }

  /* testimonials lift */
  .seo-testi-card:hover { transform: translateY(-5px); box-shadow: 0 30px 56px -30px rgba(59, 91, 245, .4); }

  /* What we do each month: dark navy like the other toggle sections */
  .seo-sec.seo-toggles-sec { background: #0B1324; position: relative; overflow-x: clip; isolation: isolate; }
  .seo-toggles-sec::before {
    content: ""; position: absolute; z-index: -1; inset: 0; pointer-events: none;
    background:
      radial-gradient(circle at 10% 10%, rgba(79,70,229,.42), transparent 38%),
      radial-gradient(circle at 90% 90%, rgba(14,165,233,.24), transparent 40%),
      radial-gradient(rgba(255,255,255,.06) 1px, transparent 1.2px) 0 0 / 26px 26px;
    animation: seo-breathe 12s ease-in-out infinite alternate;
  }
  @keyframes seo-breathe { to { opacity: .65; } }
  .seo-toggles-sec .seo-sec-head h2 { color: #FFFFFF; }
  .seo-toggles-sec .seo-sec-lead { color: rgba(255,255,255,.72); }
  .seo-toggles-sec .seo-toggle-item { background: rgba(255,255,255,.04); border-color: rgba(255,255,255,.1); box-shadow: none; }
  .seo-toggles-sec .seo-toggle-item:hover { border-color: rgba(129, 140, 248, .38); }
  .seo-toggles-sec .seo-toggle-item.is-open { background: rgba(255,255,255,.07); border-color: rgba(129, 140, 248, .55); box-shadow: 0 22px 44px -26px rgba(0,0,0,.6); }
  .seo-toggles-sec .seo-toggle-btn:hover { background: transparent; }
  .seo-toggles-sec .seo-toggle-title { color: #FFFFFF; }
  .seo-toggles-sec .seo-toggle-item.is-open .seo-toggle-title { color: #C7D2FE; }
  .seo-toggles-sec .seo-toggle-title-wrap::before { background: rgba(129, 140, 248, .14); color: #A5B4FC; }
  .seo-toggles-sec .seo-toggle-item.is-open .seo-toggle-title-wrap::before { background: var(--seo-grad); color: #fff; }
  .seo-toggles-sec .seo-toggle-icon { background: transparent; border-color: rgba(255,255,255,.22); color: #FFFFFF; }
  .seo-toggles-sec .seo-toggle-item.is-open .seo-toggle-icon { background: #FFFFFF; border-color: #FFFFFF; color: #0B1324; }
  .seo-toggles-sec .seo-toggle-content { color: rgba(255,255,255,.75); }
  .seo-toggles-sec .seo-toggle-content a { color: #93C5FD; }

  /* GEO steps: line joining the numbered circles */
  .seo-geo-toggle { position: relative; }
  .seo-geo-toggle:not(:last-child)::after {
    content: ""; position: absolute; left: 22px; top: 46px; bottom: -14px; width: 2px; pointer-events: none;
    background: linear-gradient(var(--seo-geo-border), transparent);
  }
  .seo-geo-toggle.is-open .seo-geo-toggle-title::before { box-shadow: 0 0 0 6px rgba(5, 150, 105, .14); }
  .seo-geo-disclaimer { position: relative; overflow: hidden; }
  .seo-geo-disclaimer::after { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: linear-gradient(#059669, #34D399); }

  @media (max-width: 768px) {
    .seo-testi-card:hover { transform: none; }
    .seo-geo-toggle:not(:last-child)::after { left: 22px; }
  }
</style>

<div class="seo-page">

  <!-- =========================================================
       1. HERO SECTION
       ========================================================= -->
  <section class="seo-hero">
    <span class="seo-hero-orb seo-hero-orb--a" aria-hidden="true"></span>
    <span class="seo-hero-orb seo-hero-orb--b" aria-hidden="true"></span>
    <div class="seo-wrap">
      <div class="seo-hero-grid">
      <div class="seo-hero-inner">


        <h1>SEO and GEO services in Kozhikode <span class="seo-gradient-text">for businesses and hospitals</span></h1>

        <p class="seo-hero-lead">
          SEO is slow, steady work: fixing the technical problems that stop Google reading your site, writing pages that answer what people search for, and making sure your business shows up properly on Google Maps. We also specialise in GEO (generative engine optimisation), the work of getting your business named in Google's AI Overviews and in answers from ChatGPT, Claude and Gemini. We do this work every month from our office in Kozhikode and send you a report of the enquiries it brought in.
        </p>

        <div class="seo-hero-actions">
          <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="seo-btn-primary">
            <span>Get a free website check</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>

          <div class="seo-hero-second">
            <span>WhatsApp us &rarr; <span class="seo-phone-nowrap"><a href="https://wa.me/919526157470?text=Hi%20Digibeat%2C%20I%27m%20interested%20in%20SEO%20and%20GEO%20services." target="_blank" rel="noopener">+91&nbsp;95261&nbsp;57470</a></span></span>
            <span class="sep">&bull;</span>
            <span>Call <span class="seo-phone-nowrap"><a href="tel:+919526157470">+91&nbsp;95261&nbsp;57470</a></span></span>
          </div>
        </div>

        <div class="seo-numbers-strip">
          <div class="seo-num-item">
            <div class="seo-num-value" data-target="5" data-suffix="+">5+</div>
            <div class="seo-num-label">Years of Experience</div>
          </div>
          <div class="seo-num-item">
            <div class="seo-num-value" data-target="50" data-suffix="+">50+</div>
            <div class="seo-num-label">Clients Worldwide</div>
          </div>
          <div class="seo-num-item">
            <div class="seo-num-value" data-target="100" data-suffix="+">100+</div>
            <div class="seo-num-label">Projects Delivered</div>
          </div>
        </div>
      </div>

      <!-- Right: hero video. Upload these to  <theme>/assets/videos/ :
             seo-hero-data-poster.webp, seo-hero-data.mp4, seo-hero-data.webm
           Until at least one video file exists, the illustrated search / AI answer scene is shown. -->
      <?php
      $seo_vid_dir    = get_template_directory() . '/assets/videos/';
      $seo_vid_uri    = get_template_directory_uri() . '/assets/videos/';
      $seo_vid_mp4    = file_exists($seo_vid_dir . 'seo-hero-data.mp4');
      $seo_vid_webm   = file_exists($seo_vid_dir . 'seo-hero-data.webm');
      $seo_vid_poster = file_exists($seo_vid_dir . 'seo-hero-data-poster.webp');
      $seo_hero_has   = ($seo_vid_mp4 || $seo_vid_webm);
      ?>
      <div class="seo-hero-visual<?php echo $seo_hero_has ? ' has-video' : ''; ?>" aria-hidden="true">
        <?php if ($seo_hero_has) : ?>
          <div class="seo-hv-video">
            <video autoplay muted loop playsinline preload="metadata" tabindex="-1"
                   <?php if ($seo_vid_poster) : ?>poster="<?php echo esc_url($seo_vid_uri . 'seo-hero-data-poster.webp'); ?>"<?php endif; ?>>
              <?php if ($seo_vid_webm) : ?>
                <source src="<?php echo esc_url($seo_vid_uri . 'seo-hero-data.webm'); ?>" type="video/webm">
              <?php endif; ?>
              <?php if ($seo_vid_mp4) : ?>
                <source src="<?php echo esc_url($seo_vid_uri . 'seo-hero-data.mp4'); ?>" type="video/mp4">
              <?php endif; ?>
            </video>
          </div>
        <?php else : ?>
          <div class="seo-hv-browser">
            <div class="seo-hv-bar"><i></i><i></i><i></i><span></span></div>
            <div class="seo-hv-search">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
              <span class="seo-hv-typed">best ENT hospital in Kozhikode</span>
            </div>
            <div class="seo-hv-results">
              <div class="seo-hv-result is-top">
                <span class="seo-hv-rank">1</span>
                <div class="seo-hv-lines"><b></b><i></i><i class="s"></i></div>
                <span class="seo-hv-stars">★★★★★</span>
              </div>
              <div class="seo-hv-result"><span class="seo-hv-rank">2</span><div class="seo-hv-lines"><b></b><i></i></div></div>
              <div class="seo-hv-result"><span class="seo-hv-rank">3</span><div class="seo-hv-lines"><b></b><i class="s"></i></div></div>
            </div>
          </div>
        <?php endif; ?>
      </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       2. CASE STUDIES (2 CARDS)
       ========================================================= -->
  <section class="seo-sec seo-cases-sec alt">
    <div class="seo-wrap">
      <div class="seo-sec-head">
        <h2>Proven SEO growth for leading Kerala hospitals</h2>
        <p class="seo-sec-lead">
          Real traffic numbers and patient bookings achieved through systematic technical fixes, local search optimisation and search-intent pages.
        </p>
      </div>

      <div class="seo-cases-grid">

        <!-- CARD 1: Elite Mission Hospital -->
        <article class="seo-case-card">
          <div class="seo-case-thumb">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/elite-mission-hosp.webp'); ?>" alt="Elite Mission Hospital Website SEO Case Study" width="700" height="438" loading="lazy">
            <!-- <span class="seo-case-badge">Thrissur &bull; 30+ Specialities</span> -->
          </div>
          <div class="seo-case-body">
            <div class="seo-case-client">Elite Mission Hospital</div>
            <h3>Three times the website visitors in three months</h3>
            <p class="seo-case-text">
              Monthly visitors grew from 4,000 to 12,000. The website now brings in more than 300 online bookings a month.
            </p>

            <a href="<?php echo esc_url(home_url('/case-studies/elite-mission-hospital/')); ?>" class="seo-case-link">
              <span>Read the Elite Mission Hospital case study</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </article>

        <!-- CARD 2: SNIMS -->
        <article class="seo-case-card">
          <div class="seo-case-thumb">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/snims-homep.webp'); ?>" alt="SNIMS Hospital and Medical College SEO Case Study" width="700" height="438" loading="lazy">
            <!-- <span class="seo-case-badge">Ernakulam &bull; 150+ Doctors</span> -->
          </div>
          <div class="seo-case-body">
            <div class="seo-case-client">SNIMS Hospital</div>
            <h3>From 1,500 to 7,000 visitors a month</h3>
            <p class="seo-case-text">
              Monthly visitors grew more than four times over 4 months. The website now brings in more than 150 online bookings a month.
            </p>

            <a href="<?php echo esc_url(home_url('/case-studies/snims-hospital/')); ?>" class="seo-case-link">
              <span>Read the SNIMS Hospital case study</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- =========================================================
       3. CLIENT LOGOS & TESTIMONIALS SLIDER
       ========================================================= -->
  <section class="seo-social-proof">
    <div class="seo-wrap">
      <div class="seo-logos-header">Trusted by healthcare institutions &amp; growing brands across Kerala</div>

      <div class="seo-logos-strip">
        <?php
        $trusted_logos = [
            ['name' => 'Baby Memorial Hospital', 'file' => 'bmh-color.png'],
            ['name' => 'Elite Mission Hospital', 'file' => 'elite-color.png'],
            ['name' => 'SNIMS Hospital', 'file' => 'snims-color.png'],
            ['name' => 'Edhini Ayurveda', 'file' => 'edhini-tight.png'],
            ['name' => 'Markaz', 'file' => 'markaz.png'],
        ];
        foreach ($trusted_logos as $brand) :
        ?>
          <div class="seo-logo-item" title="<?php echo esc_attr($brand['name']); ?>">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/' . $brand['file']); ?>" alt="<?php echo esc_attr($brand['name']); ?>" loading="lazy">
          </div>
        <?php endforeach; ?>
      </div>

      <div class="seo-testi-wrap">
        <div class="seo-testi-grid">

          <!-- Testimonial 1: Elite Mission Hospital -->
          <article class="seo-testi-card">
            <div class="seo-testi-meta-top">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/elite-color.png'); ?>" alt="Elite Mission Hospital" class="seo-testi-logo" loading="lazy">
            </div>
            <blockquote class="seo-testi-quote">
              “As a representative of Elite Mission Hospital, I am pleased to share my appreciation for the professionalism, commitment, and quality of service demonstrated by the team. Their organised approach, responsiveness, and dedication to maintaining high standards are truly commendable.”
            </blockquote>
            <div class="seo-testi-author">
              <span class="seo-testi-avatar" style="--face: 50% 2%; --zoom: 1;">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/dinoop.jpeg'); ?>" alt="Dinoop" class="seo-testi-photo" width="160" height="160" loading="lazy">
              </span>
              <div class="seo-testi-meta">
                <strong>Mr. Dinoop</strong>
                <span>Manager &ndash; Operations,<br>Elite Mission Hospital, Thrissur</span>
              </div>
            </div>
          </article>

          <!-- Testimonial 2: SNIMS -->
          <article class="seo-testi-card">
            <div class="seo-testi-meta-top">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/snims-color.png'); ?>" alt="SNIMS Hospital" class="seo-testi-logo" loading="lazy">
            </div>
            <blockquote class="seo-testi-quote">
              “Very satisfied with the work done by DigiBeat Online Solutions. The team redesigned our website to be faster, mobile-friendly, and more modern. They listened to our requirements, delivered on time, and were very responsive during the process.”
            </blockquote>
            <div class="seo-testi-author">
              <span class="seo-testi-avatar" style="--face: 50% 22%; --zoom: 1.18;">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/testimonials/ajith.webp'); ?>" alt="Ajith HR" class="seo-testi-photo" width="160" height="160" loading="lazy">
              </span>
              <div class="seo-testi-meta">
                <strong>Mr. Ajith HR</strong>
                <span>Manager &ndash; IT,<br>Sree Narayana Institute of Medical Sciences, Ernakulam</span>
              </div>
            </div>
          </article>

        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       4. WHAT WE DO EACH MONTH (TOGGLES / ACCORDION)
       ========================================================= -->
  <section class="seo-sec seo-toggles-sec">
    <div class="seo-wrap">
      <div class="seo-sec-head">
        <h2>What we do each month</h2>
        <p class="seo-sec-lead">
          Systematic, transparent work on technical foundations, search intent content, local visibility and next-generation AI engine optimisation.
        </p>
      </div>

      <div class="seo-toggles-grid" id="seoMonthToggles">

        <!-- 1. Technical SEO -->
        <div class="seo-toggle-item is-open">
          <button type="button" class="seo-toggle-btn" aria-expanded="true">
            <div class="seo-toggle-title-wrap">
              <h3 class="seo-toggle-title">Technical SEO</h3>
            </div>
            <span class="seo-toggle-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-toggle-body">
            <div class="seo-toggle-content">
              Page speed, mobile issues, broken links, redirects, indexing errors in Search Console, XML sitemaps and schema markup. We fix these first because they hold everything else back.
            </div>
          </div>
        </div>

        <!-- 2. Page content and keywords -->
        <div class="seo-toggle-item">
          <button type="button" class="seo-toggle-btn" aria-expanded="false">
            <div class="seo-toggle-title-wrap">
              <h3 class="seo-toggle-title">Page content and keywords</h3>
            </div>
            <span class="seo-toggle-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-toggle-body">
            <div class="seo-toggle-content">
              We find the searches your customers make, map each one to a page, and write or improve that page. Where a search needs a longer answer, we write an article for it.
            </div>
          </div>
        </div>

        <!-- 3. Local SEO and Google Business Profile -->
        <div class="seo-toggle-item">
          <button type="button" class="seo-toggle-btn" aria-expanded="false">
            <div class="seo-toggle-title-wrap">
              <h3 class="seo-toggle-title">Local SEO and Google Business Profile</h3>
            </div>
            <span class="seo-toggle-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-toggle-body">
            <div class="seo-toggle-content">
              Categories, services, photos, opening hours and posts on your Google profile, plus the same name, address and phone number on every directory that lists you. If you have several branches, each one gets its own profile and location page.
            </div>
          </div>
        </div>

        <!-- 4. Reviews -->
        <div class="seo-toggle-item">
          <button type="button" class="seo-toggle-btn" aria-expanded="false">
            <div class="seo-toggle-title-wrap">
              <h3 class="seo-toggle-title">Reviews</h3>
            </div>
            <span class="seo-toggle-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-toggle-body">
            <div class="seo-toggle-content">
              A simple process to ask every customer for a Google review, and a reply to every review, good or bad.
            </div>
          </div>
        </div>

        <!-- 5. Links and mentions -->
        <div class="seo-toggle-item">
          <button type="button" class="seo-toggle-btn" aria-expanded="false">
            <div class="seo-toggle-title-wrap">
              <h3 class="seo-toggle-title">Links and mentions</h3>
            </div>
            <span class="seo-toggle-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-toggle-body">
            <div class="seo-toggle-content">
              Local news coverage of your events, links from partners and suppliers, and listings on sites specific to your industry. We don't buy links. Paid link schemes can get a site penalised.
            </div>
          </div>
        </div>

        <!-- 6. GEO and AI search -->
        <div class="seo-toggle-item">
          <button type="button" class="seo-toggle-btn" aria-expanded="false">
            <div class="seo-toggle-title-wrap">
              <h3 class="seo-toggle-title">GEO and AI search</h3>
            </div>
            <span class="seo-toggle-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-toggle-body">
            <div class="seo-toggle-content">
              We run the questions your customers ask through Google's AI Overviews, ChatGPT, Claude and Gemini, record which businesses get named, and work on the pages and outside sources those answers draw from. The full method is in the GEO section below.
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       5. GEO FOR GOOGLE AI OVERVIEWS, CHATGPT, CLAUDE AND GEMINI
       ========================================================= -->
  <section class="seo-sec seo-geo-sec alt border-top">
    <div class="seo-wrap">
      <div class="seo-sec-head">
        <h2>GEO for Google AI Overviews, ChatGPT, Claude and Gemini</h2>
        <p class="seo-sec-lead">
          Many people now ask an AI assistant instead of scrolling through search results, and the assistant names only a few businesses in its answer. GEO, short for generative engine optimisation (some call it AEO or AI SEO), is the work of becoming one of the businesses it names. We specialise in it, and it is part of every monthly plan.
        </p>
      </div>

      <div class="seo-geo-layout">

        <!-- Left: Related Image -->
        <div class="seo-geo-visual-col">
          <div class="seo-geo-img-frame">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/geo.webp'); ?>" alt="Generative Engine Optimisation and AI Search" width="1200" height="896" loading="lazy">
          </div>
        </div>

        <!-- Right: Explanation & Toggles -->
        <div class="seo-geo-text">

          <h3 class="seo-geo-steps-head">What the work covers:</h3>

          <div class="seo-geo-toggles" id="seoGeoToggles">

            <!-- 1. Find the questions -->
            <div class="seo-geo-toggle is-open">
              <button type="button" class="seo-geo-toggle-btn" aria-expanded="true">
                <span class="seo-geo-toggle-title">Find the questions</span>
                <span class="seo-geo-toggle-icon" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                </span>
              </button>
              <div class="seo-geo-toggle-body" style="max-height: none;">
                <div class="seo-geo-toggle-content">
                  We list what your customers ask, such as “best ENT hospital in Kozhikode”, and run each question in Google AI Overviews, ChatGPT, Claude and Gemini.
                </div>
              </div>
            </div>

            <!-- 2. Write answers an AI can quote -->
            <div class="seo-geo-toggle">
              <button type="button" class="seo-geo-toggle-btn" aria-expanded="false">
                <span class="seo-geo-toggle-title">Write answers an AI can quote</span>
                <span class="seo-geo-toggle-icon" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                </span>
              </button>
              <div class="seo-geo-toggle-body">
                <div class="seo-geo-toggle-content">
                  Each key page opens with a direct answer, followed by facts, figures and FAQs in plain language.
                </div>
              </div>
            </div>

            <!-- 3. Make the site readable to AI crawlers -->
            <div class="seo-geo-toggle">
              <button type="button" class="seo-geo-toggle-btn" aria-expanded="false">
                <span class="seo-geo-toggle-title">Make the site readable to AI crawlers</span>
                <span class="seo-geo-toggle-icon" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                </span>
              </button>
              <div class="seo-geo-toggle-body">
                <div class="seo-geo-toggle-content">
                  We add schema markup, tidy the page structure, and check that your site isn’t blocking the crawlers these assistants use.
                </div>
              </div>
            </div>

            <!-- 4. Build mentions on the sources AI trusts -->
            <div class="seo-geo-toggle">
              <button type="button" class="seo-geo-toggle-btn" aria-expanded="false">
                <span class="seo-geo-toggle-title">Build mentions on the sources AI trusts</span>
                <span class="seo-geo-toggle-icon" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                </span>
              </button>
              <div class="seo-geo-toggle-body">
                <div class="seo-geo-toggle-content">
                  Assistants rely on what other sites say about you, so we keep your Google reviews, directory listings, news coverage and industry listings accurate and growing.
                </div>
              </div>
            </div>

            <!-- 5. Track it -->
            <div class="seo-geo-toggle">
              <button type="button" class="seo-geo-toggle-btn" aria-expanded="false">
                <span class="seo-geo-toggle-title">Track it</span>
                <span class="seo-geo-toggle-icon" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                </span>
              </button>
              <div class="seo-geo-toggle-body">
                <div class="seo-geo-toggle-content">
                  Every month we run the same questions again and report where you were named, where a competitor was, and what we changed.
                </div>
              </div>
            </div>

          </div>

          <div class="seo-geo-disclaimer">
            No one can guarantee a place in an AI answer, and the answers change from day to day. What we can show you is how often you are named, month by month.
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       6. WHAT YOU SEE EVERY MONTH
       ========================================================= -->
  <section class="seo-sec seo-report-sec">
    <div class="seo-wrap">
      <div class="seo-sec-head">
        <h2>What you see every month</h2>
        <p class="seo-sec-lead">
          A short, honest report delivered to your inbox and WhatsApp every month, focused on phone calls, bookings and enquiries.
        </p>
      </div>

      <div class="seo-report-grid">

        <!-- 1. Enquiries -->
        <div class="seo-report-card">
          <div class="seo-report-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          </div>
          <h3>Enquiries from organic search</h3>
          <p>
            Form submissions, direct phone calls, and WhatsApp click-to-chat numbers tracked from organic visitors.
          </p>
        </div>

        <!-- 2. Keywords -->
        <div class="seo-report-card">
          <div class="seo-report-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
          </div>
          <h3>Keywords that moved</h3>
          <p>
            Which priority keywords moved up or down in rankings, what caused the change, and our next steps.
          </p>
        </div>

        <!-- 3. AI Answers -->
        <div class="seo-report-card featured">
          <div class="seo-report-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
          </div>
          <h3>AI answers tracking</h3>
          <p>
            How often your business was named in Google AI Overviews, ChatGPT, Claude and Gemini for the questions we track.
          </p>
        </div>

        <!-- 4. Google Business Profile -->
        <div class="seo-report-card">
          <div class="seo-report-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </div>
          <h3>Google Business Profile</h3>
          <p>
            Direct phone calls initiated, driving direction requests on Google Maps, and monthly search profile impressions.
          </p>
        </div>

        <!-- 5. What was done & planned -->
        <div class="seo-report-card" style="grid-column: span 2;">
          <div class="seo-report-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
          </div>
          <h3>What we did &amp; what's planned next</h3>
          <p>
            A plain-language breakdown of technical fixes deployed, pages published or revised this month, and priority action items scheduled for the coming month.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       7. HOW LONG SEO TAKES & WHO DOES THE WORK
       ========================================================= -->
  <section class="seo-sec seo-team-sec alt border-top">
    <div class="seo-wrap">
      <div class="seo-duo-grid">

        <!-- Card 1: How long SEO takes -->
        <div class="seo-duo-card">
          <div class="seo-eyebrow">Timeline &amp; Expectations</div>
          <h2>How long SEO takes</h2>
          <p>
            Technical fixes can show results within weeks. New pages usually take three to six months to settle in the rankings, depending on competition in your area. We'll set realistic targets after the first audit
          </p>
        </div>

        <!-- Card 2: Who does the work -->
        <div class="seo-duo-card accent">
          <div class="seo-eyebrow">In-House Expertise</div>
          <h2>Who does the work</h2>
          <p>
            Our own team in Kozhikode does the work led by the professional SEO expert with 16 years of experience. We don't outsource it. You get one person to contact and a monthly call, a WhatsApp group, or both.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       8. FAQ SECTION (SMOOTH ACCORDION — MATCHING E-COMMERCE DESIGN)
       ========================================================= -->
  <section class="seo-sec seo-faq-sec">
    <div class="seo-wrap">
      <div class="seo-sec-head">
        <h2>Frequently asked questions</h2>
        <p class="seo-sec-lead">
          Honest answers about rankings, timelines, costs and how GEO works alongside traditional SEO.
        </p>
      </div>

      <div class="seo-faq-list" id="seoFaqAccordion">

        <!-- Q1 -->
        <div class="seo-faq-item is-open">
          <button type="button" class="seo-faq-trigger" aria-expanded="true">
            <span class="seo-faq-question">Can you guarantee a first-page ranking?</span>
            <span class="seo-faq-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-faq-content">
            <div class="seo-faq-body">
              No one can, and agencies that do are usually guaranteeing a keyword nobody searches. We commit to the work and report the results honestly.
            </div>
          </div>
        </div>

        <!-- Q2 -->
        <div class="seo-faq-item">
          <button type="button" class="seo-faq-trigger" aria-expanded="false">
            <span class="seo-faq-question">What is the difference between SEO and GEO?</span>
            <span class="seo-faq-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-faq-content">
            <div class="seo-faq-body">
              SEO gets your page ranked in the list of search results. GEO gets your business named inside the answer an AI writes. They share most of the groundwork, and GEO adds answer-first writing, mentions on other sites and monthly tracking of AI answers.
            </div>
          </div>
        </div>

        <!-- Q3 -->
        <div class="seo-faq-item">
          <button type="button" class="seo-faq-trigger" aria-expanded="false">
            <span class="seo-faq-question">Can you get my business into ChatGPT or Google's AI Overview?</span>
            <span class="seo-faq-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-faq-content">
            <div class="seo-faq-body">
              We can improve your chances and show you the result. Each month we test a set of questions in AI Overviews, ChatGPT, Claude and Gemini and report how often you are named. No agency controls those answers, so we don't guarantee a place.
            </div>
          </div>
        </div>

        <!-- Q4 -->
        <div class="seo-faq-item">
          <button type="button" class="seo-faq-trigger" aria-expanded="false">
            <span class="seo-faq-question">How much does SEO cost?</span>
            <span class="seo-faq-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-faq-content">
            <div class="seo-faq-body">
              Monthly SEO starts from ₹12,000 per month. The price depends on how many pages and locations we work on. See <a href="<?php echo esc_url(home_url('/package/')); ?>">packages and prices</a>.
            </div>
          </div>
        </div>

        <!-- Q5 -->
        <div class="seo-faq-item">
          <button type="button" class="seo-faq-trigger" aria-expanded="false">
            <span class="seo-faq-question">What do I get each month for that?</span>
            <span class="seo-faq-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-faq-content">
            <div class="seo-faq-body">
              For our starting plan, we improve 5 to 8 key pages, write and publish 2 new search-targeted articles or pages, manage weekly updates and posts on your Google Business Profile, and track your visibility in AI Overviews and ChatGPT.
            </div>
          </div>
        </div>

        <!-- Q6 -->
        <div class="seo-faq-item">
          <button type="button" class="seo-faq-trigger" aria-expanded="false">
            <span class="seo-faq-question">Is there a minimum contract?</span>
            <span class="seo-faq-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-faq-content">
            <div class="seo-faq-body">
              Yes, 6 Months minimum term and notice period.
            </div>
          </div>
        </div>

        <!-- Q7 -->
        <div class="seo-faq-item">
          <button type="button" class="seo-faq-trigger" aria-expanded="false">
            <span class="seo-faq-question">Do you need to rebuild my website first?</span>
            <span class="seo-faq-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-faq-content">
            <div class="seo-faq-body">
              Not always. If the site is slow or hard to update, we may recommend a <a href="<?php echo esc_url(home_url('/services/website-development/')); ?>">website redesign</a> before spending on SEO.
            </div>
          </div>
        </div>

        <!-- Q8 -->
        <div class="seo-faq-item">
          <button type="button" class="seo-faq-trigger" aria-expanded="false">
            <span class="seo-faq-question">Should I run Google Ads as well?</span>
            <span class="seo-faq-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-faq-content">
            <div class="seo-faq-body">
              Ads bring enquiries straight away while SEO builds up. Many clients run <a href="<?php echo esc_url(home_url('/services/google-ads/')); ?>">Google Ads</a> for the first few months, then reduce spend as organic traffic grows.
            </div>
          </div>
        </div>

        <!-- Q9 -->
        <div class="seo-faq-item">
          <button type="button" class="seo-faq-trigger" aria-expanded="false">
            <span class="seo-faq-question">Who writes the medical content for a hospital?</span>
            <span class="seo-faq-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-faq-content">
            <div class="seo-faq-body">
              Our writers draft it and one of your doctors reviews it before it goes live. The reviewing doctor's name appears on the page.
            </div>
          </div>
        </div>

        <!-- Q10 -->
        <div class="seo-faq-item">
          <button type="button" class="seo-faq-trigger" aria-expanded="false">
            <span class="seo-faq-question">Do you work with businesses outside Kozhikode?</span>
            <span class="seo-faq-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="seo-faq-content">
            <div class="seo-faq-body">
              Yes, across Kerala. We meet Kozhikode clients in person and others by video call.
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       9. BOTTOM CTA SECTION
       ========================================================= -->
  <section class="seo-cta-sec">
    <div class="seo-wrap">
      <div class="seo-cta-card">
        <div class="seo-cta-content">
          <h2>Find out what's holding your site back</h2>
          <p>
            The free website check covers speed, mobile issues, indexing errors and your Google profile. You get the results by email/Whatsapp within two working days.
          </p>

          <div class="seo-cta-actions">
            <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="seo-btn-cta">
              <span>Get a free website check</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>

          <div class="seo-cta-phone">
            Prefer to talk directly? WhatsApp us at <span class="seo-phone-nowrap"><a href="https://wa.me/919526157470?text=Hi%20Digibeat%2C%20I%27d%20like%20a%20free%20website%20health%20check." target="_blank" rel="noopener">+91&nbsp;95261&nbsp;57470</a></span> or Call <span class="seo-phone-nowrap"><a href="tel:+919526157470">+91&nbsp;95261&nbsp;57470</a></span>.
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<!-- Structured Schema JSON-LD for SEO & FAQ -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Service",
      "name": "SEO and GEO Services in Kozhikode",
      "serviceType": "Search Engine Optimisation & Generative Engine Optimisation",
      "provider": {
        "@type": "LocalBusiness",
        "name": "Digibeat",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Kozhikode",
          "addressRegion": "Kerala",
          "addressCountry": "IN"
        },
        "telephone": "+919526157470"
      },
      "description": "Technical SEO, local Google Business Profile management, and Generative Engine Optimisation (GEO) for Google AI Overviews, ChatGPT, Claude and Gemini.",
      "areaServed": {
        "@type": "State",
        "name": "Kerala"
      }
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Can you guarantee a first-page ranking?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No one can, and agencies that do are usually guaranteeing a keyword nobody searches. We commit to the work and report the results honestly."
          }
        },
        {
          "@type": "Question",
          "name": "What is the difference between SEO and GEO?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "SEO gets your page ranked in the list of search results. GEO gets your business named inside the answer an AI writes. They share most of the groundwork, and GEO adds answer-first writing, mentions on other sites and monthly tracking of AI answers."
          }
        },
        {
          "@type": "Question",
          "name": "Can you get my business into ChatGPT or Google's AI Overview?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "We can improve your chances and show you the result. Each month we test a set of questions in AI Overviews, ChatGPT, Claude and Gemini and report how often you are named. No agency controls those answers, so we don't guarantee a place."
          }
        },
        {
          "@type": "Question",
          "name": "How much does SEO cost?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Monthly SEO starts from ₹12,000 per month. The price depends on how many pages and locations we work on."
          }
        },
        {
          "@type": "Question",
          "name": "What do I get each month for that?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "For our starting plan, we improve 5 to 8 key pages, write and publish 2 new search-targeted articles or pages, manage weekly updates and posts on your Google Business Profile, and track your visibility in AI Overviews and ChatGPT."
          }
        },
        {
          "@type": "Question",
          "name": "Is there a minimum contract?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, 6 Months minimum term and notice period."
          }
        },
        {
          "@type": "Question",
          "name": "Do you need to rebuild my website first?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Not always. If the site is slow or hard to update, we may recommend a website redesign before spending on SEO."
          }
        },
        {
          "@type": "Question",
          "name": "Should I run Google Ads as well?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ads bring enquiries straight away while SEO builds up. Many clients run Google Ads for the first few months, then reduce spend as organic traffic grows."
          }
        },
        {
          "@type": "Question",
          "name": "Who writes the medical content for a hospital?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our writers draft it and one of your doctors reviews it before it goes live. The reviewing doctor's name appears on the page."
          }
        },
        {
          "@type": "Question",
          "name": "Do you work with businesses outside Kozhikode?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, across Kerala. We meet Kozhikode clients in person and others by video call."
          }
        }
      ]
    }
  ]
}
</script>

<script>
  (function () {
    // 1. Accordion for "What we do each month"
    function initSeoToggles() {
      var items = document.querySelectorAll('#seoMonthToggles .seo-toggle-item');
      if (!items.length) return;

      // Initialize heights
      items.forEach(function (item) {
        var body = item.querySelector('.seo-toggle-body');
        if (item.classList.contains('is-open') && body) {
          body.style.maxHeight = 'none';
        }
      });

      var buttons = document.querySelectorAll('#seoMonthToggles .seo-toggle-btn');
      buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var item = this.closest('.seo-toggle-item');
          var body = item ? item.querySelector('.seo-toggle-body') : null;
          var container = this.closest('#seoMonthToggles');
          var isOpen = item.classList.contains('is-open');

          // Close other open items smoothly
          if (container) {
            container.querySelectorAll('.seo-toggle-item').forEach(function (sib) {
              if (sib !== item && sib.classList.contains('is-open')) {
                var sibBody = sib.querySelector('.seo-toggle-body');
                if (sibBody) {
                  sibBody.style.maxHeight = sibBody.scrollHeight + 'px';
                  sibBody.offsetHeight; // reflow
                  sib.classList.remove('is-open');
                  var sibBtn = sib.querySelector('.seo-toggle-btn');
                  if (sibBtn) sibBtn.setAttribute('aria-expanded', 'false');
                  requestAnimationFrame(function () {
                    sibBody.style.maxHeight = '0px';
                  });
                }
              }
            });
          }

          if (isOpen) {
            if (body) {
              body.style.maxHeight = body.scrollHeight + 'px';
              body.offsetHeight; // reflow
              item.classList.remove('is-open');
              this.setAttribute('aria-expanded', 'false');
              requestAnimationFrame(function () {
                body.style.maxHeight = '0px';
              });
            }
          } else {
            item.classList.add('is-open');
            this.setAttribute('aria-expanded', 'true');
            if (body) {
              body.style.maxHeight = body.scrollHeight + 'px';
              var onEnd = function () {
                if (item.classList.contains('is-open')) {
                  body.style.maxHeight = 'none';
                }
                body.removeEventListener('transitionend', onEnd);
              };
              body.addEventListener('transitionend', onEnd);
            }
          }
        });
      });
    }

    // 2. Smooth FAQ Accordion (matches e-commerce behavior)
    function initSeoFaq() {
      var faqItems = document.querySelectorAll('#seoFaqAccordion .seo-faq-item');
      if (!faqItems.length) return;

      faqItems.forEach(function (item) {
        var content = item.querySelector('.seo-faq-content');
        if (item.classList.contains('is-open') && content) {
          content.style.maxHeight = 'none';
        }
      });

      var triggers = document.querySelectorAll('#seoFaqAccordion .seo-faq-trigger');
      triggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
          var item = this.closest('.seo-faq-item');
          var content = item ? item.querySelector('.seo-faq-content') : null;
          var container = this.closest('#seoFaqAccordion');
          var isOpen = item.classList.contains('is-open');

          if (container) {
            container.querySelectorAll('.seo-faq-item').forEach(function (sib) {
              if (sib !== item && sib.classList.contains('is-open')) {
                var sibContent = sib.querySelector('.seo-faq-content');
                if (sibContent) {
                  sibContent.style.maxHeight = sibContent.scrollHeight + 'px';
                  sibContent.offsetHeight;
                  sib.classList.remove('is-open');
                  var sibBtn = sib.querySelector('.seo-faq-trigger');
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
              content.offsetHeight;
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
              var onEnd = function () {
                if (item.classList.contains('is-open')) {
                  content.style.maxHeight = 'none';
                }
                content.removeEventListener('transitionend', onEnd);
              };
              content.addEventListener('transitionend', onEnd);
            }
          }
        });
      });

      // Recalculate heights on resize
      var resizeTimer;
      window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
          faqItems.forEach(function (item) {
            if (item.classList.contains('is-open')) {
              var content = item.querySelector('.seo-faq-content');
              if (content) {
                content.style.maxHeight = 'none';
              }
            }
          });
        }, 150);
      });
    }

    // 3. Animated Number Counters (matches about.php)
    function initSeoCounters() {
      var counters = document.querySelectorAll('.seo-num-value[data-target]');
      if (!counters.length) return;
      var hasRun = false;

      // Set initial value to 0+
      counters.forEach(function (c) {
        c.textContent = '0' + (c.getAttribute('data-suffix') || '');
      });

      var run = function () {
        if (hasRun) return;
        hasRun = true;
        counters.forEach(function (counter) {
          var target = parseInt(counter.getAttribute('data-target'), 10);
          var suffix = counter.getAttribute('data-suffix') || '';
          var duration = 1600;
          var start = null;
          function tick(now) {
            if (!start) start = now;
            var p = Math.min((now - start) / duration, 1);
            var eased = 1 - Math.pow(1 - p, 3);
            counter.textContent = Math.floor(eased * target) + suffix;
            if (p < 1) {
              requestAnimationFrame(tick);
            } else {
              counter.textContent = target + suffix;
            }
          }
          requestAnimationFrame(tick);
        });
      };

      if ('IntersectionObserver' in window) {
        var strip = document.querySelector('.seo-numbers-strip');
        if (strip) {
          var observer = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) {
              run();
              observer.disconnect();
            }
          }, { threshold: 0.2 });
          observer.observe(strip);
        } else {
          run();
        }
      } else {
        run();
      }
    }

    // 4. Accordion for GEO Toggles ("What the work covers")
    function initSeoGeoToggles() {
      var items = document.querySelectorAll('#seoGeoToggles .seo-geo-toggle');
      if (!items.length) return;

      // Initialize heights
      items.forEach(function (item) {
        var body = item.querySelector('.seo-geo-toggle-body');
        if (item.classList.contains('is-open') && body) {
          body.style.maxHeight = 'none';
        }
      });

      var buttons = document.querySelectorAll('#seoGeoToggles .seo-geo-toggle-btn');
      buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var item = this.closest('.seo-geo-toggle');
          var body = item ? item.querySelector('.seo-geo-toggle-body') : null;
          var container = this.closest('#seoGeoToggles');
          var isOpen = item.classList.contains('is-open');

          // Close other open items smoothly
          if (container) {
            container.querySelectorAll('.seo-geo-toggle').forEach(function (sib) {
              if (sib !== item && sib.classList.contains('is-open')) {
                var sibBody = sib.querySelector('.seo-geo-toggle-body');
                if (sibBody) {
                  sibBody.style.maxHeight = sibBody.scrollHeight + 'px';
                  sibBody.offsetHeight;
                  sib.classList.remove('is-open');
                  var sibBtn = sib.querySelector('.seo-geo-toggle-btn');
                  if (sibBtn) sibBtn.setAttribute('aria-expanded', 'false');
                  requestAnimationFrame(function () {
                    sibBody.style.maxHeight = '0px';
                  });
                }
              }
            });
          }

          if (isOpen) {
            if (body) {
              body.style.maxHeight = body.scrollHeight + 'px';
              body.offsetHeight;
              item.classList.remove('is-open');
              this.setAttribute('aria-expanded', 'false');
              requestAnimationFrame(function () {
                body.style.maxHeight = '0px';
              });
            }
          } else {
            item.classList.add('is-open');
            this.setAttribute('aria-expanded', 'true');
            if (body) {
              body.style.maxHeight = body.scrollHeight + 'px';
              var onEnd = function () {
                if (item.classList.contains('is-open')) {
                  body.style.maxHeight = 'none';
                }
                body.removeEventListener('transitionend', onEnd);
              };
              body.addEventListener('transitionend', onEnd);
            }
          }
        });
      });
    }

    // 5. Hero video: respect reduced-motion preference
    function initSeoHeroVideo() {
      var v = document.querySelector('.seo-hv-video video');
      if (!v) return;
      if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        v.removeAttribute('autoplay');
        v.pause();
      }
    }

    // Fade blocks in as they scroll into view (added by script, so the page
    // still shows everything if scripts are off)
    function initSeoReveal() {
      if (!('IntersectionObserver' in window)) return;
      if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      var groups = [
        '.seo-hero-inner > *', '.seo-hero-visual',
        '.seo-sec-head', '.seo-case-card', '.seo-logos-strip', '.seo-testi-card',
        '.seo-toggle-item', '.seo-geo-img-frame', '.seo-geo-text', '.seo-report-card',
        '.seo-duo-card', '.seo-faq-item', '.seo-cta-card'
      ];
      var els = [];
      groups.forEach(function (sel) {
        var list = document.querySelectorAll('.seo-page ' + sel);
        list.forEach(function (el, i) {
          el.classList.add('seo-rv');
          el.style.setProperty('--rv-d', Math.min(i, 6) * 80 + 'ms');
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

    function initAll() {
      initSeoReveal();
      initSeoCounters();
      initSeoToggles();
      initSeoGeoToggles();
      initSeoFaq();
      initSeoHeroVideo();
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initAll);
    } else {
      initAll();
    }
  })();
</script>

<?php include get_template_directory() . '/footer.php'; ?>