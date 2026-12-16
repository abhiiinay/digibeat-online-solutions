<?php
/**
 * Template Name: Healthcare - Clinics & Doctors
 * Slug: clinics
 * URL: /healthcare/clinics/
 */
$pageTitle   = "Clinic Website Design for Doctors and Small Practices in Kerala — Digibeat";
$pageDesc    = "Digibeat designs clinic websites for doctors, dental practices, diagnostic centres and homoeopathy clinics across Kerala. Most clinic sites go live within 2 weeks, starting from ₹15,000.";
$active_page = 'healthcare';

include get_template_directory() . '/header.php';
?>

<style>
  :root {
    --cln-bg: #FFFFFF;
    --cln-bg-soft: #F8FAFC;
    --cln-ink: #0B1324;
    --cln-body: #475569;
    --cln-muted: #64748B;
    --cln-blue: #3B5BF5;
    --cln-blue-dark: #1D4ED8;
    --cln-blue-light: #EEF2FF;
    --cln-green: #00D26A;
    --cln-green-dark: #059669;
    --cln-card: #FFFFFF;
    --cln-line: #E2E8F0;
  }

  .cln-page {
    background-color: var(--cln-bg);
    color: var(--cln-ink);
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    min-height: 100vh;
    overflow-x: hidden;
  }
  .cln-page * {
    box-sizing: border-box;
  }
  .cln-wrap {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* Breadcrumbs */
  .cln-crumb {
    font-size: 13px;
    color: var(--cln-muted);
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .cln-crumb a {
    color: var(--cln-blue);
    text-decoration: none;
    font-weight: 500;
  }
  .cln-crumb a:hover {
    text-decoration: underline;
  }

  /* Hero Section */
  .cln-hero {
    padding: 72px 0 56px;
    background: radial-gradient(circle at top right, rgba(59, 91, 245, 0.05) 0%, transparent 60%);
    border-bottom: 1px solid var(--cln-line);
  }
  .cln-hero-inner {
    max-width: 960px;
  }
  .cln-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    background: var(--cln-blue-light);
    border: 1px solid #D8E0F7;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    color: var(--cln-blue);
    margin-bottom: 24px;
    letter-spacing: 0.02em;
  }
  .cln-badge-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--cln-green);
    display: inline-block;
  }
  .cln-hero h1 {
    font-size: clamp(32px, 4.2vw, 54px);
    font-weight: 750;
    line-height: 1.16;
    color: var(--cln-ink);
    margin: 0 0 24px;
    letter-spacing: -0.025em;
  }
  .cln-hero p.lead {
    font-size: clamp(17px, 1.9vw, 20px);
    line-height: 1.65;
    color: var(--cln-body);
    margin: 0 0 18px;
    font-weight: 450;
  }
  .cln-hero p.secondary-lead {
    font-size: 16px;
    line-height: 1.65;
    color: var(--cln-muted);
    margin: 0 0 16px;
  }
  .cln-hero p.secondary-lead:last-of-type {
    margin-bottom: 34px;
  }

  /* CTAs */
  .cln-ctas {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    align-items: center;
  }
  .cln-btn-main {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--cln-blue);
    color: #ffffff !important;
    padding: 16px 30px;
    border-radius: 12px;
    font-size: 15.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 14px rgba(59, 91, 245, 0.28);
  }
  .cln-btn-main:hover {
    background: var(--cln-blue-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59, 91, 245, 0.38);
  }
  .cln-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #ffffff;
    color: var(--cln-ink) !important;
    border: 1px solid var(--cln-line);
    padding: 16px 28px;
    border-radius: 12px;
    font-size: 15.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
  }
  .cln-btn-secondary:hover {
    border-color: #CBD5E1;
    background: #F8FAFC;
    transform: translateY(-1px);
  }

  /* Highlights Banner */
  .cln-highlights-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-top: 48px;
    padding-top: 36px;
    border-top: 1px solid var(--cln-line);
  }
  .cln-hl-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
  }
  .cln-hl-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: var(--cln-blue-light);
    color: var(--cln-blue);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .cln-hl-text strong {
    display: block;
    font-size: 15px;
    font-weight: 700;
    color: var(--cln-ink);
    margin-bottom: 2px;
  }
  .cln-hl-text span {
    font-size: 13px;
    color: var(--cln-muted);
    line-height: 1.4;
  }

  /* Section Common */
  .cln-section {
    padding: 84px 0;
  }
  .cln-section-soft {
    background: var(--cln-bg-soft);
    border-top: 1px solid var(--cln-line);
    border-bottom: 1px solid var(--cln-line);
  }
  .cln-section-head {
    max-width: 820px;
    margin-bottom: 48px;
  }
  .cln-section-tag {
    display: inline-block;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--cln-blue);
    margin-bottom: 12px;
  }
  .cln-section-head h2 {
    font-size: clamp(28px, 3.4vw, 42px);
    font-weight: 750;
    letter-spacing: -0.02em;
    color: var(--cln-ink);
    margin: 0 0 14px;
    line-height: 1.25;
  }
  .cln-section-head p.lead {
    font-size: 17px;
    line-height: 1.65;
    color: var(--cln-body);
    margin: 0;
  }

  /* What every clinic website includes */
  .cln-includes-grid {
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    gap: 32px;
  }
  .cln-group-card {
    background: #ffffff;
    border: 1px solid var(--cln-line);
    border-radius: 20px;
    padding: 40px 36px;
    box-shadow: 0 6px 24px -6px rgba(11, 19, 36, 0.04);
  }
  .cln-group-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 28px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--cln-line);
  }
  .cln-group-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: var(--cln-blue-light);
    color: var(--cln-blue);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .cln-group-header h3 {
    font-size: 24px;
    font-weight: 750;
    color: var(--cln-ink);
    margin: 0;
    letter-spacing: -0.015em;
  }
  .cln-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 18px;
  }
  .cln-list-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
  }
  .cln-check-icon {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #E8FDF3;
    color: var(--cln-green-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 2px;
  }
  .cln-check-icon svg {
    width: 13px;
    height: 13px;
    stroke-width: 2.5;
  }
  .cln-list-item p {
    font-size: 15.5px;
    line-height: 1.6;
    color: var(--cln-body);
    margin: 0;
  }
  .cln-list-item strong {
    color: var(--cln-ink);
    font-weight: 600;
  }

  /* Logos & Social Proof */
  .cln-logos-section {
    padding: 56px 0;
    background: #ffffff;
    border-bottom: 1px solid var(--cln-line);
  }
  .cln-logos-title {
    text-align: center;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--cln-muted);
    margin-bottom: 32px;
  }
  .cln-logos-grid {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 36px 54px;
  }
  .cln-logo-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px 18px;
    border-radius: 12px;
    background: #ffffff;
    border: 1px solid rgba(226, 232, 240, 0.7);
    box-shadow: 0 2px 10px rgba(11, 19, 36, 0.03);
    transition: all 0.25s ease;
  }
  .cln-logo-wrap:hover {
    transform: translateY(-2px);
    border-color: #CBD5E1;
    box-shadow: 0 6px 18px rgba(11, 19, 36, 0.07);
  }
  .cln-logo-wrap img {
    height: 48px;
    max-height: 48px;
    width: auto;
    max-width: 170px;
    object-fit: contain;
    display: block;
    transition: transform 0.25s ease;
  }
  .cln-logo-wrap:hover img {
    transform: scale(1.04);
  }

  /* Testimonials */
  .cln-testimonials-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 32px;
    margin-top: 36px;
  }
  .cln-testi-card {
    background: #ffffff;
    border: 1px solid var(--cln-line);
    border-radius: 20px;
    padding: 38px 36px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 8px 28px -10px rgba(11, 19, 36, 0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    position: relative;
  }
  .cln-testi-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 34px -10px rgba(59, 91, 245, 0.12);
    border-color: #CBD5E1;
  }
  .cln-testi-stars {
    display: flex;
    gap: 4px;
    color: #F59E0B;
    margin-bottom: 18px;
  }
  .cln-testi-quote {
    font-size: 16px;
    line-height: 1.7;
    color: var(--cln-body);
    font-style: normal;
    margin: 0 0 28px;
    position: relative;
  }
  .cln-testi-author {
    display: flex;
    align-items: center;
    gap: 16px;
    padding-top: 20px;
    border-top: 1px solid var(--cln-line);
  }
  .cln-testi-avatar {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #E2E8F0;
    flex-shrink: 0;
  }
  .cln-testi-meta h4 {
    font-size: 16px;
    font-weight: 700;
    color: var(--cln-ink);
    margin: 0 0 3px;
  }
  .cln-testi-meta p {
    font-size: 13.5px;
    color: var(--cln-muted);
    margin: 0 0 4px;
  }
  .cln-testi-link {
    font-size: 12.5px;
    color: var(--cln-blue);
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .cln-testi-link:hover {
    text-decoration: underline;
  }

  /* Packages & Prices Section */
  .cln-pricing-card {
    background: #ffffff;
    border: 1px solid var(--cln-line);
    border-radius: 24px;
    padding: 48px;
    box-shadow: 0 12px 36px -12px rgba(11, 19, 36, 0.08);
    display: grid;
    grid-template-columns: 1.25fr 0.75fr;
    gap: 48px;
    align-items: center;
  }
  .cln-pricing-left h3 {
    font-size: clamp(24px, 2.8vw, 32px);
    font-weight: 750;
    color: var(--cln-ink);
    margin: 0 0 16px;
    letter-spacing: -0.02em;
  }
  .cln-pricing-left p {
    font-size: 16.5px;
    line-height: 1.65;
    color: var(--cln-body);
    margin: 0 0 20px;
  }
  .cln-pricing-left a {
    color: var(--cln-blue);
    font-weight: 600;
    text-decoration: underline;
  }
  .cln-pricing-features {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin-top: 24px;
  }
  .cln-pfeat-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14.5px;
    color: var(--cln-body);
  }
  .cln-pfeat-item svg {
    color: var(--cln-green);
    flex-shrink: 0;
  }
  .cln-pricing-box {
    background: var(--cln-bg-soft);
    border: 1px solid var(--cln-line);
    border-radius: 20px;
    padding: 40px 32px;
    text-align: center;
    position: relative;
  }
  .cln-pricing-badge {
    position: absolute;
    top: -13px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--cln-blue);
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 4px 14px;
    border-radius: 999px;
  }
  .cln-pricing-label {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--cln-muted);
    margin-bottom: 8px;
  }
  .cln-price-val {
    font-size: clamp(38px, 4.2vw, 48px);
    font-weight: 800;
    color: var(--cln-ink);
    line-height: 1.1;
    margin-bottom: 6px;
  }
  .cln-pricing-note {
    font-size: 13.5px;
    color: var(--cln-muted);
    margin-bottom: 24px;
  }

  /* How We Work (Roadmap / Deployment Process) */
  .cln-steps-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
    margin-bottom: 40px;
  }
  .cln-step-card {
    background: #ffffff;
    border: 1px solid var(--cln-line);
    border-radius: 18px;
    padding: 32px 28px;
    position: relative;
    transition: all 0.22s ease;
  }
  .cln-step-card:hover {
    border-color: var(--cln-blue);
    transform: translateY(-2px);
    box-shadow: 0 10px 24px -8px rgba(59, 91, 245, 0.12);
  }
  .cln-step-num {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: var(--cln-blue);
    color: #ffffff;
    font-size: 15px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
  }
  .cln-step-card h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--cln-ink);
    margin: 0 0 12px;
    line-height: 1.35;
  }
  .cln-step-card p {
    font-size: 14.5px;
    line-height: 1.65;
    color: var(--cln-body);
    margin: 0;
  }
  .cln-step-card a {
    color: var(--cln-blue);
    font-weight: 600;
    text-decoration: underline;
  }
  .cln-timeline-callout {
    background: var(--cln-blue-light);
    border: 1px solid #C7D2FE;
    border-radius: 14px;
    padding: 18px 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 15.5px;
    font-weight: 600;
    color: var(--cln-blue-dark);
  }
  .cln-timeline-callout svg {
    color: var(--cln-blue);
    flex-shrink: 0;
  }

  /* FAQ Accordion */
  .cln-faq-section {
    padding: 88px 0;
  }
  .cln-faq-head {
    max-width: 780px;
    margin: 0 auto 48px;
    text-align: center;
  }
  .cln-faq-eyebrow {
    display: inline-block;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--cln-blue);
    margin-bottom: 12px;
  }
  .cln-faq-head h2 {
    font-size: clamp(28px, 3.5vw, 40px);
    font-weight: 750;
    letter-spacing: -0.02em;
    margin: 0 0 14px;
    color: var(--cln-ink);
  }
  .cln-faq-head p {
    font-size: 16px;
    color: var(--cln-body);
    margin: 0;
  }
  .cln-faq-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
    max-width: 900px;
    margin: 0 auto;
  }
  .cln-faq-item {
    background: #ffffff;
    border: 1px solid var(--cln-line);
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.2s ease;
  }
  .cln-faq-item:hover {
    border-color: #CBD5E1;
  }
  .cln-faq-item.is-open {
    border-color: var(--cln-blue);
    box-shadow: 0 6px 20px -8px rgba(59, 91, 245, 0.15);
  }
  .cln-faq-q {
    width: 100%;
    padding: 22px 26px;
    text-align: left;
    background: none;
    border: none;
    font-family: inherit;
    font-size: 17px;
    font-weight: 700;
    color: var(--cln-ink);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    user-select: none;
    transition: color 0.15s ease;
  }
  .cln-faq-item.is-open .cln-faq-q {
    color: var(--cln-blue);
  }
  .cln-faq-icon {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #F1F5F9;
    color: var(--cln-ink);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.2s ease, color 0.2s ease;
  }
  .cln-faq-item.is-open .cln-faq-icon {
    transform: rotate(180deg);
    background: var(--cln-blue);
    color: #ffffff;
  }
  .cln-faq-icon svg {
    width: 16px;
    height: 16px;
  }
  .cln-faq-a {
    display: none;
    padding: 0 26px 24px;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--cln-body);
  }
  .cln-faq-a a {
    color: var(--cln-blue);
    font-weight: 600;
    text-decoration: underline;
  }
  .cln-faq-item.is-open .cln-faq-a {
    display: block;
  }

  /* High-Impact CTA Section */
  .cln-cta-wrap {
    padding: 72px 0 88px;
  }
  .cln-cta-card {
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
  .cln-cta-card::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(520px 300px at 88% 22%, rgba(61, 90, 254, 0.45), transparent 72%);
    pointer-events: none;
  }
  .cln-cta-text {
    position: relative;
    z-index: 1;
    max-width: 640px;
  }
  .cln-cta-text h2 {
    font-size: clamp(24px, 3.2vw, 36px);
    font-weight: 800;
    letter-spacing: -0.025em;
    color: #ffffff;
    margin: 0 0 14px;
    line-height: 1.25;
  }
  .cln-cta-text p {
    color: #94A3B8;
    font-size: 16px;
    line-height: 1.65;
    margin: 0;
  }
  .cln-cta-actions {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 14px;
    flex-shrink: 0;
    flex-wrap: wrap;
  }
  .cln-btn-pill-primary {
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
  .cln-btn-pill-primary:hover {
    background: #2544e8;
    transform: translateY(-2px);
    box-shadow: 0 8px 26px rgba(59, 91, 245, 0.6);
  }
  .cln-btn-pill-primary svg {
    width: 17px;
    height: 17px;
    stroke: currentColor;
    flex-shrink: 0;
  }
  .cln-btn-pill-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 28px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #ffffff !important;
    font-weight: 600;
    font-size: 15px;
    text-decoration: none;
    white-space: nowrap;
    backdrop-filter: blur(10px);
    transition: all 0.2s ease;
  }
  .cln-btn-pill-secondary:hover {
    background: rgba(255, 255, 255, 0.15);
    border-color: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
  }
  .cln-btn-pill-secondary svg {
    width: 18px;
    height: 18px;
    color: var(--cln-green);
    flex-shrink: 0;
  }

  /* ===================================================
     RESPONSIVE BREAKPOINTS (TABLET & MOBILE)
     =================================================== */

  /* Tablet (max-width: 1024px) */
  @media (max-width: 1024px) {
    .cln-highlights-row {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
    .cln-includes-grid {
      grid-template-columns: 1fr;
    }
    .cln-pricing-card {
      grid-template-columns: 1fr;
      gap: 32px;
    }
    .cln-steps-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .cln-cta-card {
      flex-direction: column;
      align-items: flex-start;
      padding: 44px 36px;
      gap: 28px;
    }
    .cln-cta-actions {
      width: 100%;
    }
  }

  /* Mobile Landscape / Tablet Small (max-width: 768px) */
  @media (max-width: 768px) {
    .cln-wrap {
      padding: 0 18px;
    }
    .cln-hero {
      padding: 42px 0 36px;
    }
    .cln-badge {
      font-size: 12px;
      padding: 5px 12px;
      margin-bottom: 16px;
      max-width: 100%;
    }
    .cln-hero h1 {
      font-size: 27px;
      line-height: 1.22;
      margin-bottom: 16px;
      letter-spacing: -0.015em;
    }
    .cln-hero p.lead {
      font-size: 16px;
      line-height: 1.62;
      margin-bottom: 14px;
    }
    .cln-hero p.secondary-lead {
      font-size: 14.5px;
      line-height: 1.6;
      margin-bottom: 12px;
    }
    .cln-hero p.secondary-lead:last-of-type {
      margin-bottom: 24px;
    }
    .cln-ctas {
      flex-direction: column;
      align-items: stretch;
      gap: 12px;
    }
    .cln-btn-main, .cln-btn-secondary {
      width: 100%;
      justify-content: center;
      text-align: center;
      padding: 14px 20px;
      font-size: 15px;
      box-sizing: border-box;
    }

    .cln-highlights-row {
      grid-template-columns: 1fr;
      gap: 14px;
      margin-top: 32px;
      padding-top: 24px;
    }
    .cln-hl-item {
      gap: 12px;
    }
    .cln-hl-icon {
      width: 36px;
      height: 36px;
      border-radius: 9px;
    }
    .cln-hl-text strong {
      font-size: 14.5px;
    }
    .cln-hl-text span {
      font-size: 12.5px;
    }

    .cln-section {
      padding: 52px 0;
    }
    .cln-section-head {
      margin-bottom: 32px;
    }
    .cln-section-head h2 {
      font-size: 25px;
      line-height: 1.25;
      margin-bottom: 12px;
    }
    .cln-section-head p.lead {
      font-size: 15.5px;
      line-height: 1.6;
    }

    /* What every clinic includes */
    .cln-includes-grid {
      gap: 20px;
    }
    .cln-group-card {
      padding: 24px 20px;
      border-radius: 16px;
    }
    .cln-group-header {
      gap: 12px;
      margin-bottom: 20px;
      padding-bottom: 16px;
    }
    .cln-group-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
    }
    .cln-group-header h3 {
      font-size: 20px;
    }
    .cln-list {
      gap: 14px;
    }
    .cln-list-item p {
      font-size: 14.5px;
      line-height: 1.55;
    }

    /* Logos */
    .cln-logos-section {
      padding: 40px 0;
    }
    .cln-logos-grid {
      gap: 16px 20px;
    }
    .cln-logo-wrap {
      padding: 8px 14px;
    }
    .cln-logo-wrap img {
      height: 38px;
      max-height: 38px;
      max-width: 130px;
    }

    /* Testimonials */
    .cln-testimonials-grid {
      grid-template-columns: 1fr;
      gap: 20px;
      margin-top: 24px;
    }
    .cln-testi-card {
      padding: 24px 20px;
      border-radius: 16px;
    }
    .cln-testi-quote {
      font-size: 15px;
      line-height: 1.65;
      margin-bottom: 20px;
    }
    .cln-testi-avatar {
      width: 48px;
      height: 48px;
    }
    .cln-testi-meta h4 {
      font-size: 15px;
    }

    /* Pricing */
    .cln-pricing-card {
      padding: 26px 20px;
      border-radius: 18px;
    }
    .cln-pricing-left h3 {
      font-size: 23px;
      margin-bottom: 12px;
    }
    .cln-pricing-left p {
      font-size: 15px;
      margin-bottom: 16px;
    }
    .cln-pricing-features {
      grid-template-columns: 1fr;
      gap: 10px;
      margin-top: 18px;
    }
    .cln-pricing-box {
      padding: 28px 18px;
      border-radius: 16px;
    }
    .cln-price-val {
      font-size: 38px;
    }

    /* Steps */
    .cln-steps-grid {
      grid-template-columns: 1fr;
      gap: 16px;
      margin-bottom: 24px;
    }
    .cln-step-card {
      padding: 24px 20px;
      border-radius: 14px;
    }
    .cln-step-num {
      width: 32px;
      height: 32px;
      font-size: 13.5px;
      margin-bottom: 14px;
      border-radius: 8px;
    }
    .cln-step-card h3 {
      font-size: 17px;
      margin-bottom: 8px;
    }
    .cln-step-card p {
      font-size: 14px;
    }
    .cln-timeline-callout {
      flex-direction: column;
      text-align: center;
      gap: 8px;
      padding: 14px 18px;
      font-size: 14px;
    }

    /* FAQ */
    .cln-faq-section {
      padding: 52px 0;
    }
    .cln-faq-head {
      margin-bottom: 32px;
    }
    .cln-faq-head h2 {
      font-size: 24px;
      margin-bottom: 10px;
    }
    .cln-faq-q {
      padding: 16px 18px;
      font-size: 15px;
      gap: 12px;
    }
    .cln-faq-icon {
      width: 24px;
      height: 24px;
    }
    .cln-faq-a {
      padding: 0 18px 18px;
      font-size: 14px;
      line-height: 1.6;
    }

    /* High-Impact CTA */
    .cln-cta-wrap {
      padding: 44px 0 60px;
    }
    .cln-cta-card {
      padding: 36px 20px;
      border-radius: 20px;
      flex-direction: column;
      align-items: flex-start;
      gap: 24px;
    }
    .cln-cta-text h2 {
      font-size: 24px;
      line-height: 1.25;
      margin-bottom: 10px;
    }
    .cln-cta-text p {
      font-size: 15px;
    }
    .cln-cta-actions {
      width: 100%;
      flex-direction: column;
      align-items: stretch;
      gap: 12px;
    }
    .cln-btn-pill-primary, .cln-btn-pill-secondary {
      justify-content: center;
      text-align: center;
      width: 100%;
      padding: 14px 20px;
      font-size: 15px;
      white-space: normal;
      box-sizing: border-box;
    }
  }

  /* Extra Small Mobile (max-width: 480px) */
  @media (max-width: 480px) {
    .cln-wrap {
      padding: 0 14px;
    }
    .cln-hero h1 {
      font-size: 24px;
    }
    .cln-hero p.lead {
      font-size: 15px;
    }
    .cln-section-head h2 {
      font-size: 22px;
    }
    .cln-price-val {
      font-size: 32px;
    }
    .cln-cta-card {
      padding: 28px 16px;
      border-radius: 16px;
    }
    .cln-cta-text h2 {
      font-size: 21px;
    }
    .cln-faq-q {
      padding: 14px 14px;
      font-size: 14.5px;
    }
    .cln-faq-a {
      padding: 0 14px 16px;
      font-size: 13.5px;
    }
  }
</style>

<main class="cln-page">
  <!-- ═══════════════════════════════════════════════
       HERO SECTION
  ═══════════════════════════════════════════════ -->
  <section class="cln-hero">
    <div class="cln-wrap">
      <div class="cln-crumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span>/</span>
        <a href="<?php echo esc_url(home_url('/healthcare/')); ?>">Healthcare</a>
        <span>/</span>
        <span>Clinics &amp; Doctors</span>
      </div>

      <div class="cln-hero-inner">
        <h1>Clinic website design for doctors and small practices in Kerala</h1>

        <p class="lead">
          Digibeat designs clinic websites for doctors, dental practices, diagnostic centres and homoeopathy clinics across Kerala. Each site answers the four things patients check before they book: who the doctor is, what the clinic treats, when it’s open and how to book. Most clinic sites go live within 2 weeks, starting from ₹15,000.
        </p>

        <p class="secondary-lead">
          Patients usually find a clinic in one of two places: Google Maps, or a friend’s WhatsApp message with your name in it. Either way, the next thing they do is look you up. A clear website and an accurate Google profile decide whether they call you or the next clinic on the list.
        </p>

        <p class="secondary-lead">
          Google’s Maps results and AI answers draw on the same details, so we set up your website and Google Business Profile together, with matching timings, address and phone number on both.
        </p>

        <div class="cln-ctas">
          <a href="<?php echo esc_url(home_url('/package/')); ?>" class="cln-btn-main">
            See the Clinic Starter package
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
          <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="cln-btn-secondary">
            Get a free website check
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
          </a>
        </div>
      </div>

      <!-- Quick Trust Indicators -->
      <div class="cln-highlights-row">
        <div class="cln-hl-item">
          <div class="cln-hl-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
          <div class="cln-hl-text">
            <strong>Live in about 2 weeks</strong>
            <span>We send a checklist on day one</span>
          </div>
        </div>

        <div class="cln-hl-item">
          <div class="cln-hl-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
          </div>
          <div class="cln-hl-text">
            <strong>From ₹15,000, fixed</strong>
            <span>Agreed before we start</span>
          </div>
        </div>

        <div class="cln-hl-item">
          <div class="cln-hl-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </div>
          <div class="cln-hl-text">
            <strong>Google profile set up</strong>
            <span>Same timings and phone everywhere</span>
          </div>
        </div>

        <div class="cln-hl-item">
          <div class="cln-hl-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
          </div>
          <div class="cln-hl-text">
            <strong>WhatsApp and call buttons</strong>
            <span>Patients reach you in one tap</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       CLIENT LOGOS (Dr. Sameeha, Dr. Jajini & Clinicians)
  ═══════════════════════════════════════════════ -->
  <!-- <section class="cln-logos-section">
    <div class="cln-wrap">
      <div class="cln-logos-title">Trusted by doctors, homoeopaths &amp; healthcare clinics across Kerala</div>
      <div class="cln-logos-grid">
        <div class="cln-logo-wrap" title="Dr. Sameeha's Homoeo Care">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/homoeo-home.png'); ?>" alt="Dr. Sameeha's Homoeo Care Logo" width="160" height="48" loading="lazy">
        </div>
        <div class="cln-logo-wrap" title="Dr. Jajini">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/jajini.png'); ?>" alt="Dr. Jajini Logo" width="140" height="48" loading="lazy">
        </div>
        <div class="cln-logo-wrap" title="Dr. Alk">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/dr-alk.png'); ?>" alt="Dr. Alk Logo" width="130" height="42" loading="lazy">
        </div>
       
        <div class="cln-logo-wrap" title="Tree Health Care">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/tree-healthcare.png'); ?>" alt="Tree Health Care Logo" width="140" height="48" loading="lazy">
        </div>
      </div>
    </div>
  </section> -->

  <!-- ═══════════════════════════════════════════════
       WHAT EVERY CLINIC WEBSITE INCLUDES
  ═══════════════════════════════════════════════ -->
  <section class="cln-section cln-section-soft" id="features">
    <div class="cln-wrap">
      <div class="cln-section-head">
        <h2>What every clinic website includes</h2>
        <p class="lead">
          Every clinic website we build includes the following, whichever package you choose.
        </p>
      </div>

      <div class="cln-includes-grid">
        <!-- On your website -->
        <div class="cln-group-card">
          <div class="cln-group-header">
            <div class="cln-group-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
            </div>
            <h3>On your website</h3>
          </div>

          <ul class="cln-list">
            <li class="cln-list-item">
              <span class="cln-check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
              <p><strong>Homepage:</strong> A homepage that says who you are, what you treat, where you are and when you’re open, all in the first screen.</p>
            </li>
            <li class="cln-list-item">
              <span class="cln-check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
              <p><strong>Doctor profiles:</strong> Each doctor's qualifications, registration number, experience, specialisations and consultation days.</p>
            </li>
            <li class="cln-list-item">
              <span class="cln-check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
              <p><strong>Treatments page:</strong> What you treat, written in plain language patients understand.</p>
            </li>
            <li class="cln-list-item">
              <span class="cln-check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
              <p><strong>Appointment form:</strong> A request form that sends straight to your phone by WhatsApp or email, and tells the patient their request has arrived.</p>
            </li>
            <li class="cln-list-item">
              <span class="cln-check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
              <p><strong>Call and WhatsApp buttons:</strong> On every page, so patients can reach you in one tap.</p>
            </li>
            <li class="cln-list-item">
              <span class="cln-check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
              <p><strong>Directions:</strong> Google Maps, plus parking and landmark details so first-time patients find you easily.</p>
            </li>
            <li class="cln-list-item">
              <span class="cln-check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
              <p><strong>Built for phones:</strong> Designed for phones first, quick on mobile data, and secured with SSL (the padlock in the address bar).</p>
            </li>
            <li class="cln-list-item">
              <span class="cln-check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
              <p><strong>Easy updates:</strong> A simple admin panel, so you can change timings or add a notice yourself in a couple of minutes.</p>
            </li>
          </ul>
        </div>

        <!-- On Google -->
        <div class="cln-group-card">
          <div class="cln-group-header">
            <div class="cln-group-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <h3>On Google</h3>
          </div>

          <ul class="cln-list">
            <li class="cln-list-item">
              <span class="cln-check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
              <p><strong>Local search basics:</strong> On-page SEO (meta titles, descriptions and image alt text) so you show up for searches like “dental clinic in Mukkam” or “paediatrician near me”.</p>
            </li>
            <li class="cln-list-item">
              <span class="cln-check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
              <p><strong>Google Business Profile:</strong> We set it up or tidy it, so your photos, opening hours, categories and map pin match your website.</p>
            </li>
            <li class="cln-list-item">
              <span class="cln-check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
              <p><strong>Analytics in your name:</strong> Google Analytics, Search Console and Microsoft Clarity, set up under your clinic’s own account, so you can see how many patients find you and tap to call.</p>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       DOCTOR TESTIMONIALS SECTION
  ═══════════════════════════════════════════════ -->
  <section class="cln-section" id="testimonials">
    <div class="cln-wrap">
      <div class="cln-section-head">
        <h2>What doctors say about working with us</h2>
        <p class="lead">
          Two doctors whose websites we built, in their own words.
        </p>
      </div>

      <div class="cln-testimonials-grid">
        <!-- Dr. Sameeha N -->
        <div class="cln-testi-card">
          <div class="cln-testi-top">
            <div class="cln-testi-stars">
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            </div>
            <p class="cln-testi-quote">
              “I'm truly impressed by the outstanding work done by Digibeat Online Solutions in creating my website. Their team was highly professional, creative, and responsive to every detail I envisioned.”
            </p>
          </div>
          <div class="cln-testi-author">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/testimonials/drs.webp'); ?>" alt="Dr. Sameeha N" class="cln-testi-avatar" width="54" height="54" loading="lazy">
            <div class="cln-testi-meta">
              <h4>Dr. Sameeha N</h4>
              <p>Chief Consultant, Dr. Sameeha's Homoeo Home</p>
              <a href="https://drsameeha.com" target="_blank" rel="noopener noreferrer" class="cln-testi-link">
                Visit drsameeha.com
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
              </a>
            </div>
          </div>
        </div>

        <!-- Dr. Abdul Latheef Kiliyanni -->
        <div class="cln-testi-card">
          <div class="cln-testi-top">
            <div class="cln-testi-stars">
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            </div>
            <p class="cln-testi-quote">
              “We used the services of Digibeat for website development and I'm really glad with the outcome. They clearly understood what I needed, gave cutting edge suggestions, and delivered high quality service, certainly in time and within our budget. I highly recommend Digibeat Online Solutions to anyone looking for web development services.”
            </p>
          </div>
          <div class="cln-testi-author">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/dra.webp'); ?>" alt="Dr. Abdul Latheef Kiliyanni" class="cln-testi-avatar" width="54" height="54" loading="lazy">
            <div class="cln-testi-meta">
              <h4>Dr. Abdul Latheef Kiliyanni</h4>
              <p>General Practitioner &amp; Founder, DrAlk.com</p>
              <a href="https://dralk.com" target="_blank" rel="noopener noreferrer" class="cln-testi-link">
                Visit dralk.com
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       CLINIC WEBSITE PACKAGES AND PRICES
  ═══════════════════════════════════════════════ -->
  <section class="cln-section cln-section-soft" id="pricing">
    <div class="cln-wrap">
      <div class="cln-section-head">
        <h2>Clinic website packages and prices</h2>
        <p class="lead">
          Every clinic website comes with a fixed price, agreed before we start.
        </p>
      </div>

      <div class="cln-pricing-card">
        <div class="cln-pricing-left">
          <h3>The Clinic Starter Package</h3>
          <p>
            The Clinic Starter package starts from ₹15,000 and is usually live in 2 weeks. Add a <a href="<?php echo esc_url(home_url('/services/website-maintenance/')); ?>">monthly care plan</a> if you'd rather we handled updates, hosting and backups. Full details are on the <a href="<?php echo esc_url(home_url('/package/')); ?>">packages page</a>.
          </p>

          <div class="cln-pricing-features">
            <div class="cln-pfeat-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
              <span>Homepage &amp; doctor profiles</span>
            </div>
            <div class="cln-pfeat-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
              <span>WhatsApp &amp; call buttons</span>
            </div>
            <div class="cln-pfeat-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
              <span>Google Business Profile sync</span>
            </div>
            <div class="cln-pfeat-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
              <span>On-page local SEO setup</span>
            </div>
            <div class="cln-pfeat-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
              <span>Simple timing admin panel</span>
            </div>
            <div class="cln-pfeat-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
              <span>Full ownership &amp; admin rights</span>
            </div>
          </div>
        </div>

        <div class="cln-pricing-box">
          <div class="cln-pricing-label">Fixed price, from</div>
          <div class="cln-price-val">₹15,000</div>
          <div class="cln-pricing-note">One-time fixed price · Live in ~2 weeks</div>

          <a href="<?php echo esc_url(home_url('/package/')); ?>" class="cln-btn-main" style="width: 100%; justify-content: center; margin-bottom: 12px;">
            See all packages &amp; details
          </a>
          <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="cln-btn-secondary" style="width: 100%; justify-content: center;">
            Get a free website check
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       HOW WE WORK WITH CLINICS (6 steps)
  ═══════════════════════════════════════════════ -->
  <section class="cln-section" id="process">
    <div class="cln-wrap">
      <div class="cln-section-head">
        <h2>How we work with clinics</h2>
        <p class="lead">
          Six steps, kept short so you can carry on seeing patients while we build.
        </p>
      </div>

      <div class="cln-steps-grid">
        <!-- Step 1 -->
        <div class="cln-step-card">
          <div class="cln-step-num">1</div>
          <h3>Website check and a quick call</h3>
          <p>
            We look at your current website and Google listing, and talk to you or your front desk about how patients book today. Start with a <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>">free website check</a>.
          </p>
        </div>

        <!-- Step 2 -->
        <div class="cln-step-card">
          <div class="cln-step-num">2</div>
          <h3>Page list and fixed price</h3>
          <p>
            We agree the pages you need, usually the homepage, doctor profiles, treatments and contact, and one fixed price.
          </p>
        </div>

        <!-- Step 3 -->
        <div class="cln-step-card">
          <div class="cln-step-num">3</div>
          <h3>Design approval</h3>
          <p>
            You approve the homepage and doctor page designs before we build.
          </p>
        </div>

        <!-- Step 4 -->
        <div class="cln-step-card">
          <div class="cln-step-num">4</div>
          <h3>Your details and photos</h3>
          <p>
            We send a short checklist for qualifications, timings, treatments and photos. Clinics that send this early go live fastest.
          </p>
        </div>

        <!-- Step 5 -->
        <div class="cln-step-card">
          <div class="cln-step-num">5</div>
          <h3>Build, test and redirect</h3>
          <p>
            We build, test on real phones and set up 301 redirects from any old pages so you keep your Google rankings.
          </p>
        </div>

        <!-- Step 6 -->
        <div class="cln-step-card">
          <div class="cln-step-num">6</div>
          <h3>Launch and training</h3>
          <p>
            We go live, match your Google Business Profile to the site, and show you how to update timings. The Care Plan is optional.
          </p>
        </div>
      </div>

      <!-- Timeline Callout -->
      <div class="cln-timeline-callout">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        <span><strong>Typical timeline:</strong> Most clinic websites go live within 2 weeks.</span>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       QUESTIONS DOCTORS ASK (FAQ)
  ═══════════════════════════════════════════════ -->
  <section class="cln-faq-section cln-section-soft" id="faq">
    <div class="cln-wrap">
      <div class="cln-faq-head">
        <h2>Questions doctors ask about clinic websites</h2>
        <p>Pricing, timelines, showing up on Google, and how bookings work.</p>
      </div>

      <div class="cln-faq-list" itemscope itemtype="https://schema.org/FAQPage">
        <!-- Q1 -->
        <div class="cln-faq-item is-open" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="cln-faq-q" aria-expanded="true">
            <span itemprop="name">I already have a Practo or Justdial listing. Do I still need a website?</span>
            <span class="cln-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="cln-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Usually, yes. A Practo or Justdial listing helps people find you inside that app. Your own website gives Google a page to show for your name and speciality, and gives you a link to share on WhatsApp, prescriptions and visiting cards. Most clinics do best with both.</p>
            </div>
          </div>
        </div>

        <!-- Q2 -->
        <div class="cln-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="cln-faq-q" aria-expanded="false">
            <span itemprop="name">Can patients book a specific time slot?</span>
            <span class="cln-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="cln-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Yes. Patients choose a date and preferred time on the request form, and your clinic confirms the slot by WhatsApp or phone. If you’d rather patients pick from live available slots, we can embed the online booking tool you already use.</p>
            </div>
          </div>
        </div>

        <!-- Q3 -->
        <div class="cln-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="cln-faq-q" aria-expanded="false">
            <span itemprop="name">Can I update my own timings?</span>
            <span class="cln-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="cln-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Yes. You log in to a simple admin panel from your phone or computer and change timings, leave days or notices in a couple of minutes. If you’d rather not, our Care Plan covers updates.</p>
            </div>
          </div>
        </div>

        <!-- Q4 -->
        <div class="cln-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="cln-faq-q" aria-expanded="false">
            <span itemprop="name">Do you build dental and diagnostic centre websites too?</span>
            <span class="cln-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="cln-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Yes. The same package works, with pages for each procedure or test and its preparation instructions. For Ayurveda and homoeopathy practices, see our <a href="<?php echo esc_url(home_url('/healthcare/ayurveda/')); ?>">Ayurveda and homoeopathy websites</a>.</p>
            </div>
          </div>
        </div>

        <!-- Q5 -->
        <div class="cln-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="cln-faq-q" aria-expanded="false">
            <span itemprop="name">How much does a clinic website cost?</span>
            <span class="cln-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="cln-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Clinic websites start from ₹15,000 as a fixed price agreed before work begins. The optional Care Plan for updates, hosting and backups starts from ₹1,500 a month. See all <a href="<?php echo esc_url(home_url('/package/')); ?>">clinic website packages and prices</a>.</p>
            </div>
          </div>
        </div>

        <!-- Q6 -->
        <div class="cln-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="cln-faq-q" aria-expanded="false">
            <span itemprop="name">How long does it take to build a clinic website?</span>
            <span class="cln-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="cln-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Most clinic websites go live within 2 weeks. The quickest projects are the ones where the doctor’s details, photos and treatment list are ready early, so we send you a simple checklist on day one.</p>
            </div>
          </div>
        </div>

        <!-- Q7 -->
        <div class="cln-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="cln-faq-q" aria-expanded="false">
            <span itemprop="name">Can patients book on WhatsApp?</span>
            <span class="cln-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="cln-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Yes. Every page has a WhatsApp button with a pre-filled message, and appointment requests from the website can arrive on your WhatsApp too. Many patients in Kerala and the Gulf prefer this to calling.</p>
            </div>
          </div>
        </div>

        <!-- Q8 -->
        <div class="cln-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="cln-faq-q" aria-expanded="false">
            <span itemprop="name">Who owns the website?</span>
            <span class="cln-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="cln-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>You do. The domain, hosting account and website files are registered in your clinic’s name, and you get admin access from the first day.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       CTA SECTION
  ═══════════════════════════════════════════════ -->
  <section class="cln-cta-wrap">
    <div class="cln-wrap">
      <div class="cln-cta-card">
        <div class="cln-cta-text">
          <h2>Planning a new clinic website or looking to upgrade your existing one?</h2>
          <p>Send us your current site or clinic details and we'll show you what to fix first, free.</p>
        </div>

        <div class="cln-cta-actions">
          <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="cln-btn-pill-primary">
            Get a free website check
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>
          <a href="https://wa.me/919946820000" target="_blank" rel="noopener noreferrer" class="cln-btn-pill-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            Talk to us on WhatsApp
          </a>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
  // FAQ Accordion interaction
  document.addEventListener('DOMContentLoaded', function () {
    var faqButtons = document.querySelectorAll('.cln-faq-q');
    faqButtons.forEach(function (button) {
      button.addEventListener('click', function () {
        var item = this.closest('.cln-faq-item');
        var isOpen = item.classList.contains('is-open');

        // Close other items
        document.querySelectorAll('.cln-faq-item').forEach(function (other) {
          if (other !== item) {
            other.classList.remove('is-open');
            var otherBtn = other.querySelector('.cln-faq-q');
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
  });
</script>

<?php include get_template_directory() . '/footer.php'; ?>