<?php
/**
 * Template Name: Healthcare - Hospitals
 * Slug: hospitals
 * URL: /healthcare/hospitals/
 */
$pageTitle   = "Hospital Website Development in Kerala & the Gulf — Digibeat";
$active_page = 'healthcare';

include get_template_directory() . '/header.php';
?>

<style>
  :root {
    --hsp-bg: #FFFFFF;
    --hsp-bg-soft: #F8FAFC;
    --hsp-ink: #0B1324;
    --hsp-body: #475569;
    --hsp-muted: #64748B;
    --hsp-blue: #3B5BF5;
    --hsp-blue-dark: #1D4ED8;
    --hsp-blue-light: #EEF2FF;
    --hsp-green: #00D26A;
    --hsp-green-dark: #059669;
    --hsp-red-soft: #FEF2F2;
    --hsp-red-border: #FEE2E2;
    --hsp-red-text: #DC2626;
    --hsp-card: #FFFFFF;
    --hsp-line: #E2E8F0;
  }
  
  .hsp-page {
    background-color: var(--hsp-bg);
    color: var(--hsp-ink);
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    min-height: 100vh;
    overflow-x: clip;
  }
  .hsp-wrap {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* Breadcrumbs */
  .hsp-crumb {
    font-size: 13px;
    color: var(--hsp-muted);
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .hsp-crumb a {
    color: var(--hsp-blue);
    text-decoration: none;
    font-weight: 500;
  }
  .hsp-crumb a:hover {
    text-decoration: underline;
  }

  /* Hero Section */
  .hsp-hero {
    padding: 72px 0 48px;
    background: radial-gradient(circle at top right, rgba(59, 91, 245, 0.05) 0%, transparent 60%);
  }
  .hsp-hero-inner {
    max-width: 980px;
  }
  .hsp-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    background: var(--hsp-blue-light);
    border: 1px solid #D8E0F7;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    color: var(--hsp-blue);
    margin-bottom: 24px;
    letter-spacing: 0.02em;
  }
  .hsp-badge-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--hsp-green);
    display: inline-block;
  }
  .hsp-hero h1 {
    font-size: clamp(34px, 4.6vw, 58px);
    font-weight: 750;
    line-height: 1.15;
    color: var(--hsp-ink);
    margin: 0 0 22px;
    letter-spacing: -0.025em;
  }
  .hsp-hero p.subtitle {
    font-size: clamp(18px, 2vw, 21px);
    line-height: 1.6;
    color: var(--hsp-body);
    max-width: 840px;
    margin: 0 0 36px;
    font-weight: 400;
  }

  /* Buttons */
  .hsp-ctas {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    align-items: center;
  }
  .hsp-btn-main {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--hsp-blue);
    color: #ffffff !important;
    padding: 16px 30px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 14px rgba(59, 91, 245, 0.28);
  }
  .hsp-btn-main:hover {
    background: var(--hsp-blue-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59, 91, 245, 0.38);
  }
  .hsp-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #ffffff;
    color: var(--hsp-ink) !important;
    border: 1px solid var(--hsp-line);
    padding: 16px 28px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
  }
  .hsp-btn-secondary:hover {
    border-color: var(--hsp-blue);
    color: var(--hsp-blue) !important;
    background: #fafbff;
    transform: translateY(-2px);
  }

  .hsp-btn-note {
    font-size: 14px;
    color: var(--hsp-muted);
    margin-top: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .hsp-btn-note svg {
    color: var(--hsp-green-dark);
    flex-shrink: 0;
  }

  /* Proof Line (Directly under hero) */
  .hsp-proof-bar {
    margin-top: 48px;
    background: #0B1324;
    border-radius: 16px;
    padding: 24px 32px;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
    box-shadow: 0 10px 30px -10px rgba(11, 19, 36, 0.25);
  }
  .hsp-proof-stat {
    display: flex;
    align-items: center;
    gap: 16px;
  }
  .hsp-proof-pill {
    background: rgba(0, 210, 106, 0.16);
    color: #00D26A;
    border: 1px solid rgba(0, 210, 106, 0.3);
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    padding: 4px 10px;
    border-radius: 999px;
    white-space: nowrap;
  }
  .hsp-proof-text {
    font-size: 17px;
    font-weight: 500;
    line-height: 1.5;
    color: #F1F5F9;
  }
  .hsp-proof-text strong {
    color: #ffffff;
    font-weight: 700;
  }
  .hsp-proof-link {
    color: #93C5FD;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
  }
  .hsp-proof-link:hover {
    color: #ffffff;
    text-decoration: underline;
  }

  /* Core Section Structure */
  .hsp-section {
    padding: 88px 0;
  }
  .hsp-section-soft {
    background-color: var(--hsp-bg-soft);
    border-top: 1px solid var(--hsp-line);
    border-bottom: 1px solid var(--hsp-line);
  }
  .hsp-section-head {
    max-width: 760px;
    margin-bottom: 52px;
  }
  .hsp-section-head--center {
    text-align: center;
    margin-left: auto;
    margin-right: auto;
  }
  .hsp-section-tag {
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--hsp-blue);
    margin-bottom: 14px;
    display: inline-block;
  }
  .hsp-section-tag--warning,
  .hsp-section-tag--green {
    color: #059669;
  }
  .hsp-section-head h2 {
    font-size: clamp(28px, 3.6vw, 42px);
    font-weight: 750;
    line-height: 1.2;
    color: var(--hsp-ink);
    margin: 0 0 16px;
    letter-spacing: -0.02em;
  }
  .hsp-section-head p.lead {
    font-size: 17.5px;
    line-height: 1.65;
    color: var(--hsp-body);
    margin: 0;
  }

  /* First Section: Approach & Hospital Cards */
  .hsp-overview-grid {
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    gap: 60px;
    align-items: center;
  }
  .hsp-overview-content h2 {
    font-size: clamp(26px, 3.2vw, 38px);
    font-weight: 750;
    line-height: 1.25;
    color: var(--hsp-ink);
    margin: 0 0 24px;
    letter-spacing: -0.02em;
  }
  .hsp-overview-content p {
    font-size: 17px;
    line-height: 1.7;
    color: var(--hsp-body);
    margin: 0 0 20px;
  }

  .hsp-hospital-cards {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }
  .hsp-hospital-card {
    background: #ffffff;
    border: 1px solid var(--hsp-line);
    border-radius: 16px;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    gap: 20px;
    transition: all 0.25s ease;
  }
  .hsp-hospital-card:hover {
    border-color: #CBD5E1;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -10px rgba(11, 19, 36, 0.08);
  }
  .hsp-hospital-logo {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    background: #F8FAFC;
    border: 1px solid #EEF2F6;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 8px;
    flex-shrink: 0;
  }
  .hsp-hospital-logo img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
  }
  .hsp-hospital-info h4 {
    margin: 0 0 4px;
    font-size: 17px;
    font-weight: 700;
    color: var(--hsp-ink);
  }
  .hsp-hospital-info p {
    margin: 0;
    font-size: 13.5px;
    color: var(--hsp-muted);
    line-height: 1.4;
  }

  /* 2-Column Split Layout: Image on Left, Accordion on Right (matching screenshot) */
  .hsp-split-grid {
    display: grid;
    grid-template-columns: 0.95fr 1.05fr;
    gap: 52px;
    align-items: start;
  }
  .hsp-split-media {
    position: -webkit-sticky;
    position: sticky;
    top: 110px;
    align-self: start;
    z-index: 2;
  }
  .hsp-split-img-card {
    border-radius: 20px;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid var(--hsp-line);
    box-shadow: 0 12px 32px -10px rgba(11, 19, 36, 0.08);
  }
  .hsp-split-img-card img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
  }
  .hsp-split-content {
    min-width: 0;
  }

  @media (max-width: 960px) {
    .hsp-split-grid {
      grid-template-columns: 1fr;
      gap: 36px;
    }
    .hsp-split-media {
      position: static;
      max-width: 560px;
      margin: 0 auto;
    }
  }

  /* Clean Line-Style Accordion / Toggle Format */
  .hsp-line-accordion {
    width: 100%;
    margin: 0;
    border-bottom: 1px solid var(--hsp-line);
  }
  .hsp-line-item {
    border-top: 1px solid var(--hsp-line);
    transition: background-color 0.2s ease;
  }
  .hsp-line-btn {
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
  .hsp-line-title {
    font-size: clamp(17px, 2.2vw, 20px);
    font-weight: 550;
    color: var(--hsp-ink);
    letter-spacing: -0.015em;
    line-height: 1.35;
    transition: color 0.2s ease;
  }
  .hsp-line-icon {
    width: 24px;
    height: 24px;
    min-width: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--hsp-ink);
    transition: color 0.2s ease;
    flex-shrink: 0;
  }
  .hsp-line-icon svg {
    width: 20px;
    height: 20px;
    stroke: currentColor;
    stroke-width: 1.8;
  }
  .hsp-line-icon svg line.v-line {
    transform-origin: center;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
  }
  .hsp-line-item.is-open .hsp-line-icon svg line.v-line {
    transform: scaleY(0);
    opacity: 0;
  }
  
  /* Green theme for Problems section */
  .hsp-line-accordion--green .hsp-line-btn:hover .hsp-line-title,
  .hsp-line-accordion--green .hsp-line-item.is-open .hsp-line-title {
    color: #059669;
  }
  .hsp-line-accordion--green .hsp-line-btn:hover .hsp-line-icon,
  .hsp-line-accordion--green .hsp-line-item.is-open .hsp-line-icon {
    color: #059669;
  }
  
  /* Blue theme for What We Build section */
  .hsp-line-accordion--blue .hsp-line-btn:hover .hsp-line-title,
  .hsp-line-accordion--blue .hsp-line-item.is-open .hsp-line-title {
    color: var(--hsp-blue);
  }
  .hsp-line-accordion--blue .hsp-line-btn:hover .hsp-line-icon,
  .hsp-line-accordion--blue .hsp-line-item.is-open .hsp-line-icon {
    color: var(--hsp-blue);
  }

  .hsp-line-body {
    display: none;
    padding: 0 0 24px 0;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--hsp-body);
    max-width: 860px;
  }
  .hsp-line-body p {
    margin: 0 0 12px;
  }
  .hsp-line-body p:last-child {
    margin-bottom: 0;
  }
  .hsp-line-item.is-open .hsp-line-body {
    display: block;
  }
    margin-bottom: 0;
  }
  .hsp-line-item.is-open .hsp-line-body {
    display: block;
  }

  /* Problems Section (8 Cards) */
  .hsp-problems-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin-bottom: 40px;
  }
  .hsp-problem-card {
    background: #ffffff;
    border: 1px solid #F1F5F9;
    border-top: 3px solid #EF4444;
    border-radius: 16px;
    padding: 28px 26px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    transition: all 0.22s ease;
  }
  .hsp-problem-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px -10px rgba(239, 68, 68, 0.12);
    border-color: #CBD5E1;
    border-top-color: #DC2626;
  }
  .hsp-problem-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #FEF2F2;
    color: #DC2626;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
  }
  .hsp-problem-card h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--hsp-ink);
    margin: 0 0 10px;
    line-height: 1.35;
  }
  .hsp-problem-card p {
    font-size: 14.5px;
    line-height: 1.6;
    color: var(--hsp-body);
    margin: 0;
  }

  .hsp-check-banner {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    border-radius: 16px;
    padding: 28px 36px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    margin-top: 48px;
    max-width: 960px;
    margin-left: auto;
    margin-right: auto;
  }
  .hsp-check-text {
    font-size: 17px;
    font-weight: 600;
    color: var(--hsp-ink);
    line-height: 1.5;
  }

  /* Capabilities Grid (3-column Masonry Layout matching screenshot) */
  .hsp-build-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    align-items: start;
  }
  .hsp-build-col {
    display: flex;
    flex-direction: column;
    gap: 24px;
  }
  .hsp-build-card {
    background: #ffffff;
    border: 1px solid var(--hsp-line);
    border-radius: 20px;
    padding: 28px 26px;
    box-shadow: 0 1px 3px rgba(11, 19, 36, 0.04);
    transition: all 0.22s ease;
  }
  .hsp-build-card:hover {
    border-color: #CBD5E1;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -8px rgba(11, 19, 36, 0.08);
  }
  .hsp-build-card-head {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 18px;
  }
  .hsp-build-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    border-radius: 12px;
    background: var(--hsp-blue-light);
    color: var(--hsp-blue);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .hsp-build-icon svg {
    width: 20px;
    height: 20px;
  }
  .hsp-build-card-head h3 {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--hsp-ink);
    line-height: 1.35;
    margin: 0;
  }
  .hsp-build-card p {
    font-size: 14px;
    line-height: 1.62;
    color: var(--hsp-body);
    margin: 0 0 14px;
  }
  .hsp-build-card p:last-child {
    margin-bottom: 0;
  }
  .hsp-tracking-boxes {
    margin-top: 14px;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .hsp-tracking-item {
    background: #F8FAFC;
    border: 1px solid #EEF2F6;
    border-radius: 12px;
    padding: 13px 16px;
    font-size: 13.5px;
    line-height: 1.55;
    color: var(--hsp-body);
  }
  .hsp-tracking-item strong {
    color: var(--hsp-ink);
    font-weight: 700;
  }

  .hsp-tracking-note {
    background: #ffffff;
    border: 1px solid var(--hsp-line);
    border-left: 4px solid var(--hsp-blue);
    border-radius: 14px;
    padding: 18px 24px;
    margin-top: 36px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 10px rgba(11, 19, 36, 0.03);
  }
  .hsp-tracking-note svg {
    color: var(--hsp-blue);
    flex-shrink: 0;
  }
  .hsp-tracking-note p {
    margin: 0;
    font-size: 15.5px;
    line-height: 1.6;
    color: var(--hsp-ink);
    font-weight: 500;
  }

  /* SNIMS Spotlight */
  .hsp-snims-banner {
    background: #0B1324;
    border-radius: 24px;
    padding: 48px;
    color: #ffffff;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 48px;
    align-items: center;
    margin-top: 0;
    overflow: hidden;
  }
  .hsp-snims-text h3 {
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 700;
    margin: 0 0 16px;
    color: #ffffff;
    letter-spacing: -0.02em;
  }
  .hsp-snims-text p {
    font-size: 16px;
    line-height: 1.65;
    color: #94A3B8;
    margin: 0 0 28px;
  }
  .hsp-snims-tags {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 28px;
  }
  .hsp-snims-tag {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.12);
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 13px;
    color: #E2E8F0;
  }
  .hsp-snims-actions {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
  }
  .hsp-snims-mockup {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.1);
  }
  .hsp-snims-mockup img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
  }

  /* Testimonials Section */
  .hsp-testimonials {
    padding: 88px 0;
  }
  .hsp-testi-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
    align-items: stretch;
  }
  .hsp-testi-card {
    background: #ffffff;
    border: 1px solid var(--hsp-line);
    border-radius: 20px;
    padding: 34px 30px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
    transition: all 0.25s ease;
    box-shadow: 0 2px 12px rgba(11, 19, 36, 0.03);
  }
  .hsp-testi-card--featured {
    border-color: #D8E0F7;
    background: linear-gradient(180deg, #FFFFFF 0%, #FAFBFF 100%);
    box-shadow: 0 12px 32px -10px rgba(59, 91, 245, 0.08);
  }
  .hsp-testi-card--featured .hsp-testi-quote {
    font-size: 15px;
    line-height: 1.7;
    color: var(--hsp-body);
  }
  .hsp-testi-card:hover {
    border-color: #CBD5E1;
    transform: translateY(-3px);
    box-shadow: 0 14px 30px -10px rgba(11, 19, 36, 0.08);
  }
  .hsp-testi-body {
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    margin-bottom: 24px;
  }
  .hsp-testi-meta-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-height: 32px;
    margin-bottom: 22px;
  }
  .hsp-testi-tag {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--hsp-blue);
    background: var(--hsp-blue-light);
    border: 1px solid #D8E0F7;
    padding: 4px 10px;
    border-radius: 6px;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .hsp-testi-logo {
    height: 26px;
    max-width: 105px;
    object-fit: contain;
    flex-shrink: 0;
  }
  .hsp-testi-quote {
    font-size: 15.5px;
    line-height: 1.75;
    color: var(--hsp-body);
    margin: 0;
    font-style: italic;
    flex: 1 1 auto;
  }
  .hsp-testi-quote p {
    margin: 0 0 14px;
    font-style: italic;
  }
  .hsp-testi-quote p:last-child {
    margin-bottom: 0;
  }
  .hsp-testi-author {
    display: flex;
    align-items: center;
    gap: 18px;
    border-top: 1px solid #F1F5F9;
    padding-top: 20px;
    margin-top: auto;
  }
  /* Person photo: larger circle, framed on the face.
     Fine-tune any photo with two settings on its wrapper:
       --face : where the face is in the photo (x y), e.g. 50% 18%
                lower y = higher up in the photo
       --zoom : 1 = whole photo, 1.3 = zoom in 30% on the face            */
  .hsp-testi-avatar {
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
  .hsp-testi-avatar .hsp-testi-photo {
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
  .hsp-testi-card:hover .hsp-testi-avatar .hsp-testi-photo {
    transform: scale(calc(var(--zoom) * 1.06));
  }
  .hsp-testi-card--featured .hsp-testi-avatar {
    width: 88px;
    height: 88px;
  }
  .hsp-testi-details h4 {
    margin: 0 0 3px;
    font-size: 15.5px;
    font-weight: 700;
    color: var(--hsp-ink);
  }
  .hsp-testi-details p {
    margin: 0;
    font-size: 13px;
    color: var(--hsp-muted);
    line-height: 1.45;
  }

  /* Google Reviews in Testimonials */
  .hsp-google-rating-pill {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: #ffffff;
    border: 1px solid var(--hsp-line);
    border-radius: 999px;
    padding: 6px 18px 6px 12px;
    margin-top: 18px;
    box-shadow: 0 2px 10px rgba(11, 19, 36, 0.04);
    text-decoration: none;
    transition: all 0.25s ease;
  }
  .hsp-google-rating-pill:hover {
    border-color: #CBD5E1;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(11, 19, 36, 0.08);
  }
  .hsp-google-rating-pill svg {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
  }
  .hsp-google-stars {
    color: #F59E0B;
    font-size: 14px;
    letter-spacing: 2px;
    line-height: 1;
  }
  .hsp-google-score {
    font-size: 13.5px;
    color: var(--hsp-ink);
  }
  .hsp-google-score strong {
    font-weight: 700;
  }

  .hsp-testi-cta {
    margin-top: 36px;
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .hsp-google-btn {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    background: #ffffff;
    color: var(--hsp-ink);
    border: 1.5px solid var(--hsp-line);
    border-radius: 14px;
    padding: 12px 24px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14.5px;
    box-shadow: 0 4px 16px rgba(11, 19, 36, 0.04);
    transition: all 0.25s ease;
  }
  .hsp-google-btn:hover {
    border-color: #4285F4;
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(66, 133, 244, 0.15);
    color: #1a73e8;
  }
  .hsp-google-btn svg.hsp-google-btn-icon {
    width: 24px;
    height: 24px;
    flex-shrink: 0;
  }
  .hsp-google-btn-text {
    display: flex;
    flex-direction: column;
    text-align: left;
    line-height: 1.25;
  }
  .hsp-google-btn-text strong {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--hsp-ink);
  }
  .hsp-google-btn:hover .hsp-google-btn-text strong {
    color: #1a73e8;
  }
  .hsp-google-btn-text small {
    font-size: 12px;
    color: #D97706;
    font-weight: 600;
    letter-spacing: 0.3px;
  }
  .hsp-google-arrow {
    stroke: var(--hsp-muted);
    transition: transform 0.2s ease, stroke 0.2s ease;
    margin-left: 4px;
  }
  .hsp-google-btn:hover .hsp-google-arrow {
    transform: translateX(4px);
    stroke: #1a73e8;
  }

  /* How We Work (Roadmap) */
  .hsp-steps-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
    margin-bottom: 40px;
  }
  .hsp-step-card {
    background: #ffffff;
    border: 1px solid var(--hsp-line);
    border-radius: 18px;
    padding: 32px 28px;
    position: relative;
    transition: all 0.22s ease;
  }
  .hsp-step-card:hover {
    border-color: var(--hsp-blue);
    transform: translateY(-2px);
    box-shadow: 0 10px 24px -8px rgba(59, 91, 245, 0.12);
  }
  .hsp-step-num {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: var(--hsp-blue);
    color: #ffffff;
    font-size: 15px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
  }
  .hsp-step-card h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--hsp-ink);
    margin: 0 0 12px;
    line-height: 1.35;
  }
  .hsp-step-card p {
    font-size: 14.5px;
    line-height: 1.65;
    color: var(--hsp-body);
    margin: 0;
  }
  .hsp-step-card a {
    color: var(--hsp-blue);
    font-weight: 600;
    text-decoration: underline;
  }
  .hsp-timeline-callout {
    background: var(--hsp-blue-light);
    border: 1px solid #C7D2FE;
    border-radius: 14px;
    padding: 18px 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 15.5px;
    font-weight: 600;
    color: var(--hsp-blue-dark);
  }
  .hsp-timeline-callout svg {
    color: var(--hsp-blue);
    flex-shrink: 0;
  }

  /* Pricing / Costs Section */
  .hsp-pricing-card {
    background: #ffffff;
    border: 1px solid var(--hsp-line);
    border-radius: 24px;
    padding: 48px;
    box-shadow: 0 12px 36px -12px rgba(11, 19, 36, 0.08);
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 48px;
    align-items: center;
  }
  .hsp-pricing-left h3 {
    font-size: clamp(24px, 3vw, 32px);
    font-weight: 750;
    color: var(--hsp-ink);
    margin: 0 0 16px;
    letter-spacing: -0.02em;
  }
  .hsp-pricing-left p {
    font-size: 16.5px;
    line-height: 1.65;
    color: var(--hsp-body);
    margin: 0 0 24px;
  }
  .hsp-pricing-left a {
    color: var(--hsp-blue);
    font-weight: 600;
    text-decoration: underline;
  }
  .hsp-pricing-box {
    background: var(--hsp-bg-soft);
    border: 1px solid var(--hsp-line);
    border-radius: 20px;
    padding: 36px 32px;
    text-align: center;
  }
  .hsp-pricing-label {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--hsp-muted);
    margin-bottom: 8px;
  }
  .hsp-price-val {
    font-size: clamp(36px, 4vw, 46px);
    font-weight: 800;
    color: var(--hsp-ink);
    line-height: 1.1;
    margin-bottom: 6px;
  }
  .hsp-pricing-note {
    font-size: 13px;
    color: var(--hsp-muted);
    margin-bottom: 24px;
  }

  /* Modernized FAQ Accordion */
  .hsp-faq-section {
    padding: 88px 0;
  }
  .hsp-faq-head {
    max-width: 760px;
    margin: 0 auto 48px;
    text-align: center;
  }
  .hsp-faq-eyebrow {
    display: inline-block;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--hsp-blue);
    margin-bottom: 12px;
  }
  .hsp-faq-head h2 {
    font-size: clamp(28px, 3.5vw, 40px);
    font-weight: 750;
    letter-spacing: -0.02em;
    margin: 0 0 14px;
    color: var(--hsp-ink);
  }
  .hsp-faq-head p {
    font-size: 16px;
    color: var(--hsp-body);
    margin: 0;
  }
  .hsp-faq-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
    max-width: 900px;
    margin: 0 auto;
  }
  .hsp-faq-item {
    background: #ffffff;
    border: 1px solid var(--hsp-line);
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.2s ease;
  }
  .hsp-faq-item:hover {
    border-color: #CBD5E1;
  }
  .hsp-faq-item.is-open {
    border-color: var(--hsp-blue);
    box-shadow: 0 6px 20px -8px rgba(59, 91, 245, 0.15);
  }
  .hsp-faq-q {
    width: 100%;
    padding: 22px 26px;
    text-align: left;
    background: none;
    border: none;
    font-family: inherit;
    font-size: 17.5px;
    font-weight: 700;
    color: var(--hsp-ink);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    user-select: none;
    transition: color 0.15s ease;
  }
  .hsp-faq-item.is-open .hsp-faq-q {
    color: var(--hsp-blue);
  }
  .hsp-faq-icon {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #F1F5F9;
    color: var(--hsp-ink);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.2s ease, color 0.2s ease;
  }
  .hsp-faq-item.is-open .hsp-faq-icon {
    transform: rotate(180deg);
    background: var(--hsp-blue);
    color: #ffffff;
  }
  .hsp-faq-icon svg {
    width: 16px;
    height: 16px;
  }
  .hsp-faq-a {
    display: none;
    padding: 0 26px 24px;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--hsp-body);
  }
  .hsp-faq-a a {
    color: var(--hsp-blue);
    font-weight: 600;
    text-decoration: underline;
  }
  .hsp-faq-item.is-open .hsp-faq-a {
    display: block;
  }

  /* High-Impact CTA Section */
  .hsp-cta-wrap {
    padding: 48px 0 88px;
  }
  .hsp-cta-card {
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
  .hsp-cta-card::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(520px 300px at 88% 22%, rgba(61, 90, 254, 0.45), transparent 72%);
    pointer-events: none;
  }
  .hsp-cta-text {
    position: relative;
    z-index: 1;
    max-width: 620px;
  }
  .hsp-cta-text h2 {
    font-size: clamp(24px, 3.2vw, 36px);
    font-weight: 800;
    letter-spacing: -0.025em;
    color: #ffffff;
    margin: 0 0 14px;
    line-height: 1.25;
  }
  .hsp-cta-text p {
    color: #94A3B8;
    font-size: 16px;
    line-height: 1.65;
    margin: 0;
  }
  .hsp-cta-actions {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 14px;
    flex-shrink: 0;
    flex-wrap: wrap;
  }
  .hsp-btn-pill-primary {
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
  .hsp-btn-pill-primary:hover {
    background: #2544e8;
    transform: translateY(-2px);
    box-shadow: 0 8px 26px rgba(59, 91, 245, 0.6);
  }
  .hsp-btn-pill-primary svg {
    width: 17px;
    height: 17px;
    stroke: currentColor;
    flex-shrink: 0;
    transition: transform 0.2s ease;
  }
  .hsp-btn-pill-primary:hover svg {
    transform: translateX(3px);
  }
  .hsp-btn-pill-secondary {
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
  .hsp-btn-pill-secondary:hover {
    background: rgba(255, 255, 255, 0.16);
    border-color: rgba(255, 255, 255, 0.32);
    transform: translateY(-2px);
  }
  .hsp-btn-pill-secondary svg {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
  }

  /* Responsive Rules */
  @media (max-width: 1024px) {
    .hsp-testi-grid,
    .hsp-steps-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .hsp-problems-grid,
    .hsp-build-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 900px) {
    .hsp-overview-grid,
    .hsp-pricing-card {
      grid-template-columns: 1fr;
      gap: 36px;
    }
    .hsp-snims-banner {
      grid-template-columns: 1fr;
      padding: 36px 28px;
      gap: 32px;
    }
    .hsp-cta-card {
      padding: 44px 36px;
      flex-direction: column;
      align-items: flex-start;
      gap: 28px;
    }
    .hsp-cta-actions {
      width: 100%;
    }
  }

  @media (max-width: 768px) {
    .hsp-section {
      padding: 56px 0;
    }
    .hsp-testimonials {
      padding: 56px 0;
    }
    .hsp-section-head {
      margin-bottom: 32px;
    }
    .hsp-section-head h2 {
      font-size: clamp(24px, 5.5vw, 32px);
      margin-bottom: 12px;
    }
    .hsp-section-head p.lead {
      font-size: 15.5px;
      line-height: 1.6;
    }
    .hsp-hero {
      padding: 36px 0 28px;
    }
    .hsp-hero h1 {
      font-size: clamp(26px, 6.5vw, 38px);
      margin-bottom: 16px;
    }
    .hsp-hero p.subtitle {
      font-size: 16px;
      line-height: 1.55;
      margin-bottom: 24px;
    }
    .hsp-ctas {
      flex-direction: column;
      align-items: stretch;
      gap: 12px;
      width: 100%;
    }
    .hsp-btn-main,
    .hsp-btn-secondary {
      justify-content: center;
      width: 100%;
      text-align: center;
      padding: 14px 22px;
      font-size: 15px;
    }
    .hsp-btn-note {
      font-size: 13px;
      align-items: flex-start;
      margin-top: 14px;
    }
    .hsp-proof-bar {
      flex-direction: column;
      align-items: flex-start;
      gap: 14px;
      padding: 20px 18px;
      margin-top: 28px;
      border-radius: 14px;
    }
    .hsp-proof-stat {
      flex-direction: column;
      align-items: flex-start;
      gap: 8px;
    }
    .hsp-proof-text {
      font-size: 15px;
      line-height: 1.5;
    }
    .hsp-proof-link {
      font-size: 13.5px;
    }
    .hsp-overview-content h2 {
      font-size: 24px;
      margin-bottom: 16px;
    }
    .hsp-overview-content p {
      font-size: 15.5px;
      line-height: 1.6;
    }
    .hsp-problems-grid,
    .hsp-build-grid {
      grid-template-columns: 1fr;
      gap: 16px;
      margin-bottom: 28px;
    }
    .hsp-problem-card,
    .hsp-build-card {
      padding: 24px 20px;
      border-radius: 14px;
    }
    .hsp-problem-card h3,
    .hsp-build-card h3 {
      font-size: 17px;
    }
    .hsp-check-banner {
      flex-direction: column;
      align-items: stretch;
      padding: 22px 18px;
      gap: 16px;
      text-align: left;
    }
    .hsp-check-text {
      font-size: 15.5px;
      line-height: 1.5;
    }
    .hsp-check-banner .hsp-btn-main {
      width: 100%;
      justify-content: center;
    }
    .hsp-tracking-note {
      padding: 16px 18px;
      margin-top: 26px;
      margin-bottom: 20px;
      font-size: 14.5px;
      align-items: flex-start;
    }
    .hsp-snims-banner {
      padding: 30px 20px;
      gap: 24px;
      border-radius: 18px;
      margin-top: 0;
    }
    .hsp-snims-text h3 {
      font-size: 22px;
      line-height: 1.3;
      margin-bottom: 12px;
    }
    .hsp-snims-text p {
      font-size: 15px;
      line-height: 1.6;
      margin-bottom: 20px;
    }
    .hsp-snims-tags {
      gap: 8px;
      margin-bottom: 20px;
    }
    .hsp-snims-actions {
      flex-direction: column;
      width: 100%;
      gap: 10px;
    }
    .hsp-snims-actions .hsp-btn-main,
    .hsp-snims-actions .hsp-btn-secondary {
      width: 100%;
      justify-content: center;
      text-align: center;
    }
    .hsp-testi-grid,
    .hsp-steps-grid {
      grid-template-columns: 1fr;
      gap: 18px;
    }
    .hsp-testi-card {
      padding: 26px 20px;
      border-radius: 16px;
    }
    .hsp-testi-meta-top {
      gap: 10px;
      margin-bottom: 18px;
    }
    .hsp-testi-tag {
      font-size: 10.5px;
      padding: 3px 8px;
    }
    .hsp-testi-logo {
      height: 24px;
      max-width: 95px;
    }
    .hsp-testi-quote {
      font-size: 14.5px;
      line-height: 1.65;
    }
    .hsp-testi-author {
      gap: 14px;
    }
    .hsp-testi-avatar,
    .hsp-testi-card--featured .hsp-testi-avatar {
      width: 72px;
      height: 72px;
    }
    .hsp-google-rating-pill {
      font-size: 12.5px;
      padding: 5px 14px 5px 10px;
    }
    .hsp-google-btn {
      width: 100%;
      justify-content: center;
      padding: 12px 18px;
    }
    .hsp-step-card {
      padding: 24px 20px;
      border-radius: 16px;
    }
    .hsp-step-card h3 {
      font-size: 17px;
    }
    .hsp-timeline-callout {
      padding: 16px 18px;
      font-size: 14px;
      line-height: 1.5;
      align-items: flex-start;
    }
    .hsp-pricing-card {
      padding: 28px 20px;
      border-radius: 18px;
      gap: 28px;
    }
    .hsp-pricing-left h3 {
      font-size: 22px;
      line-height: 1.3;
    }
    .hsp-pricing-left p {
      font-size: 15px;
      line-height: 1.6;
      margin-bottom: 18px;
    }
    .hsp-pricing-box {
      padding: 26px 18px;
      border-radius: 16px;
    }
    .hsp-price-val {
      font-size: 32px;
    }
    .hsp-pricing-box .hsp-btn-main {
      width: 100%;
      justify-content: center;
    }
    .hsp-faq-section {
      padding: 56px 0;
    }
    .hsp-faq-head {
      margin: 0 auto 30px;
    }
    .hsp-faq-head h2 {
      font-size: 24px;
    }
    .hsp-faq-q {
      padding: 16px 18px;
      font-size: 15.5px;
      gap: 12px;
    }
    .hsp-faq-a {
      padding: 0 18px 18px;
      font-size: 14px;
      line-height: 1.6;
    }
    .hsp-cta-wrap {
      padding: 28px 0 56px;
    }
    .hsp-cta-card {
      padding: 30px 18px;
      border-radius: 18px;
      gap: 20px;
    }
    .hsp-cta-text h2 {
      font-size: 22px;
      line-height: 1.3;
    }
    .hsp-cta-text p {
      font-size: 14.5px;
      line-height: 1.55;
    }
    .hsp-cta-actions {
      flex-direction: column;
      align-items: stretch;
      width: 100%;
      gap: 10px;
    }
    .hsp-btn-pill-primary,
    .hsp-btn-pill-secondary {
      justify-content: center;
      width: 100%;
      text-align: center;
    }
  }

  @media (max-width: 480px) {
    .hsp-wrap {
      padding: 0 16px;
    }
    .hsp-hospital-card {
      padding: 16px 14px;
      gap: 14px;
    }
    .hsp-hospital-logo {
      width: 48px;
      height: 48px;
    }
    .hsp-hospital-info h4 {
      font-size: 15.5px;
    }
    .hsp-snims-banner {
      padding: 24px 16px;
      border-radius: 16px;
    }
  }
  /* Cards use height:100%, so padding must be inside the height (stops them overlapping the Google button) */
  .hsp-testi-card { box-sizing: border-box; }

</style>

<main class="hsp-page">
  <!-- ═══════════════════════════════════════════════
       HERO SECTION
  ═══════════════════════════════════════════════════ -->
  <section class="hsp-hero">
    <div class="hsp-wrap">
      <!-- Breadcrumb -->
      <nav class="hsp-crumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span>/</span>
        <a href="<?php echo esc_url(home_url('/healthcare/')); ?>">Healthcare</a>
        <span>/</span>
        <span aria-current="page">Hospitals</span>
      </nav>

      <div class="hsp-hero-inner">

        <h1>Hospital website development in Kerala and the Gulf</h1>
        
        <p class="subtitle">
          Websites where patients find the right doctor, check OP timings and book a visit, built for multi-specialty hospitals and medical colleges.
        </p>

        <!-- CTA Buttons -->
        <div class="hsp-ctas">
          <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="hsp-btn-main">
            Get a free website check
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="<?php echo esc_url(home_url('/our-works/')); ?>" class="hsp-btn-secondary">
            See the projects
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17l9.2-9.2M17 17V8H8"/></svg>
          </a>
        </div>

        <!-- Micro-copy Under Buttons -->
        <div class="hsp-btn-note">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          <span>Free review of your current site, sent within 2 working days.</span>
        </div>
      </div>

      <!-- Proof Line Directly Under Hero -->
      <div class="hsp-proof-bar">
        <div class="hsp-proof-stat">
          <div class="hsp-proof-text">
            <strong>150+ appointment bookings a month</strong> through the website we built for SNIMS, Ernakulam. <span style="color:#94A3B8; font-size:13px;"></span>
          </div>
        </div>
        <a href="<?php echo esc_url(home_url('/case-studies/snims-hospital/')); ?>" class="hsp-proof-link">
          Read the SNIMS case study
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       FIRST SECTION (Just below the hero)
  ═══════════════════════════════════════════════════ -->
  <section class="hsp-section">
    <div class="hsp-wrap">
      <div class="hsp-overview-grid">
        <div class="hsp-overview-content">
          <h2>A hospital website has one main job: help a patient reach the right doctor quickly.</h2>
          <p>
            The chairman’s message, the history and the awards still belong on the site, but patients rarely start there. They search for a doctor, check the timing and call. So we build hospital sites around the doctor directory and the appointment request, then make sure Google can find every department.
          </p>
          <p>
            We built the SNIMS website in Ernakulam and have built or supported sites for Elite Mission Hospital and Baby Memorial Hospital. Our team in Kozhikode has been doing this work since 2020.
          </p>
        </div>

        <div class="hsp-overview-testimonial">
          <article class="hsp-testi-card hsp-testi-card--featured">
            <div class="hsp-testi-body">
              <div class="hsp-testi-meta-top">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/bmh-color.png'); ?>" alt="Baby Memorial Hospital" class="hsp-testi-logo" loading="lazy">
              </div>
              <blockquote class="hsp-testi-quote">
                “Digibeat has been providing web hosting and related services for Baby Memorial Hospitals for many years. We are highly satisfied with their professionalism, technical expertise, and commitment to delivering reliable services. Their team is responsive, dependable, and always willing to support our requirements promptly. We appreciate their consistent service quality and look forward to our continued association.”
              </blockquote>
            </div>
            <div class="hsp-testi-author">
              <span class="hsp-testi-avatar" style="--face: 50% 22%; --zoom: 1.18;">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/Saji_Mathew.webp'); ?>" alt="Saji Mathew" class="hsp-testi-photo" width="160" height="160" loading="lazy">
              </span>
              <div class="hsp-testi-details">
                <h4>Saji Mathew</h4>
                <p>Group CTO,<br>Baby Memorial Hospitals</p>
              </div>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       PROBLEMS SECTION
  ═══════════════════════════════════════════════════ -->
  <section class="hsp-section hsp-section-soft" id="problems">
    <div class="hsp-wrap">
      <div class="hsp-section-head">
        <h2>The problems we usually see on hospital websites</h2>
        <p class="lead">
          Before we quote, we go through your current site on a phone, the way a patient would. The same problems come up again and again.
        </p>
      </div>

      <div class="hsp-split-grid">
        <div class="hsp-split-media">
          <div class="hsp-split-img-card">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/bmh-testimonial-banner.webp'); ?>" alt="Hospital Website Usability Audit and Performance Review" width="600" height="500" loading="lazy">
          </div>
        </div>

        <div class="hsp-split-content">
          <div class="hsp-line-accordion hsp-line-accordion--green">
            <!-- 1 -->
            <div class="hsp-line-item is-open">
              <button type="button" class="hsp-line-btn" aria-expanded="true">
                <span class="hsp-line-title">No proper way to book an appointment</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>Booking means calling a number, or filling in a contact form that emails the hospital. Those emails often land in spam or go unanswered, and the patient has no idea whether anyone received the request.</p>
              </div>
            </div>

            <!-- 2 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">Hard to use on a phone</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>On the hospital sites we manage, over 85% of visitors use a phone. Yet many sites are still designed for a desktop screen, so on a phone the text is tiny, menus are hard to tap and finding a doctor or a phone number takes far too long.</p>
              </div>
            </div>

            <!-- 3 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">Thin department and doctor pages</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>Department pages are often a single paragraph, so they rarely appear in Google or AI search results for that speciality. Doctor profiles are missing qualifications, experience, specialisations and consultation timings, which are the details patients use to decide who to see.</p>
              </div>
            </div>

            <!-- 4 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">Outdated information</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>Old announcements, doctors who left months ago, wrong timings and services the hospital no longer offers. Each one makes a patient wonder what else on the site is wrong.</p>
              </div>
            </div>

            <!-- 5 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">Only the agency can update it</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>When every small change needs a call to the developer, updates get delayed and then forgotten. This is usually why the information goes out of date in the first place.</p>
              </div>
            </div>

            <!-- 6 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">No WhatsApp or click-to-call</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>Many patients in Kerala and the Gulf would rather send a WhatsApp message than fill in a form. Without a WhatsApp button and tap-to-call numbers for each department, those patients simply call another hospital.</p>
              </div>
            </div>

            <!-- 7 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">Slow, insecure or broken</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>Pages take too long to load on mobile data. Without an SSL certificate, browsers mark the site “Not secure”, and some show a warning page before it even opens. Broken links and missing images make it worse.</p>
              </div>
            </div>

            <!-- 8 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">No idea what the website brings in</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>Most hospitals can’t tell how many calls, bookings or WhatsApp enquiries came from their website last month, so they can’t judge whether it’s working or worth improving.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Action Banner under problems -->
      <div class="hsp-check-banner">
        <div class="hsp-check-text">
          Our free website check shows which of these apply to your site, and what to fix first.
        </div>
        <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="hsp-btn-main" style="padding:14px 26px;">
          Get a free website check
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>
    </div>
  </section>

   <!-- ═══════════════════════════════════════════════
       TESTIMONIALS SECTION (3 Exact Quotes & Photos)
  ═══════════════════════════════════════════════════ -->
  <section class="hsp-testimonials hsp-section-soft" id="testimonials">
    <div class="hsp-wrap">
      <div class="hsp-section-head hsp-section-head--center">
        <h2>What hospital teams say about working with us</h2>
        <p class="lead">From the people who look after the website day to day at three hospitals we work with.</p>
        <!-- <a href="https://maps.app.goo.gl/jz4cAU5e8r8JKsPFA" target="_blank" rel="noopener noreferrer" class="hsp-google-rating-pill" title="Read DigiBeat Google Reviews">
          <svg class="hsp-google-icon" viewBox="0 0 24 24" width="20" height="20">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
          </svg>
          <span class="hsp-google-stars">★★★★★</span>
          <span class="hsp-google-score"><strong>5.0</strong> on Google Reviews</span>
        </a> -->
      </div>

      <div class="hsp-testi-grid">
        <!-- 1. Kamal Koyambron - Baby Memorial Hospital -->
        <article class="hsp-testi-card">
          <div class="hsp-testi-body">
            <div class="hsp-testi-meta-top">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/bmh-color.png'); ?>" alt="Baby Memorial Hospital" class="hsp-testi-logo" loading="lazy">
            </div>
            <blockquote class="hsp-testi-quote">
              “Efficient and responsive web support provided by DigiBeat for Baby Memorial Hospital for the past many years. Always quick to resolve issues and maintain smooth digital operations.”
            </blockquote>
          </div>
          <div class="hsp-testi-author">
            <span class="hsp-testi-avatar" style="--face: 50% 22%; --zoom: 1.18;">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/testimonials/kamal.webp'); ?>" alt="Kamal Koyambron" class="hsp-testi-photo" width="160" height="160" loading="lazy">
            </span>
            <div class="hsp-testi-details">
              <h4>Kamal Koyambron</h4>
              <p>Senior Manager &amp; Lead - Branding &amp; Communication,<br>Baby Memorial Hospital</p>
            </div>
          </div>
        </article>

        <!-- 2. Ajith HR - SNIMS Ernakulam -->
        <article class="hsp-testi-card">
          <div class="hsp-testi-body">
            <div class="hsp-testi-meta-top">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/snims-color.png'); ?>" alt="SNIMS Hospital" class="hsp-testi-logo" loading="lazy">
            </div>
            <blockquote class="hsp-testi-quote">
              “Very satisfied with the work done by DigiBeat Online Solutions. The team redesigned our website to be faster, mobile-friendly, and more modern. They listened to our requirements, delivered on time, and were very responsive during the process. Highly recommended for reliable web development”
            </blockquote>
          </div>
          <div class="hsp-testi-author">
            <span class="hsp-testi-avatar" style="--face: 50% 22%; --zoom: 1.18;">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/testimonials/ajith.webp'); ?>" alt="Ajith HR" class="hsp-testi-photo" width="160" height="160" loading="lazy">
            </span>
            <div class="hsp-testi-details">
              <h4>Ajith HR</h4>
              <p>Manager - IT,<br>Sree Narayana Institute of Medical Sciences, Ernakulam</p>
            </div>
          </div>
        </article>

        <!-- 3. Dinoop - Elite Mission Hospital -->
        <article class="hsp-testi-card">
          <div class="hsp-testi-body">
            <div class="hsp-testi-meta-top">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/clients/elite-color.png'); ?>" alt="Elite Mission Hospital" class="hsp-testi-logo" loading="lazy">
            </div>
            <blockquote class="hsp-testi-quote">
              <p>“As a representative of Elite Mission Hospital, I am pleased to share my appreciation for the professionalism, commitment, and quality of service demonstrated by the team. Their organised approach, effective coordination, responsiveness, and dedication to maintaining high standards are truly commendable.</p>
              <!-- <p>We value professional relationships built on mutual respect, trust, and a shared commitment to excellence. Wishing the entire team continued success and growth. Looking forward to a positive and productive association.”</p> -->
            </blockquote>
          </div>
          <div class="hsp-testi-author">
            <span class="hsp-testi-avatar" style="--face: 50% 2%; --zoom: 1;">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/testimonials/dinoop-elite.webp'); ?>" alt="Dinoop" class="hsp-testi-photo" width="160" height="160" loading="lazy">
            </span>
            <div class="hsp-testi-details">
              <h4>Dinoop</h4>
              <p>Manager - Operations,<br>Elite Mission Hospital, Thrissur</p>
            </div>
          </div>
        </article>
      </div>

      <!-- Google Review Button below grid -->
      <div class="hsp-testi-cta">
        <a href="https://maps.app.goo.gl/jz4cAU5e8r8JKsPFA" target="_blank" rel="noopener noreferrer" class="hsp-google-btn">
          <svg class="hsp-google-btn-icon" viewBox="0 0 24 24" width="22" height="22">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
          </svg>
          <span class="hsp-google-btn-text">
            <strong>See all Google Reviews</strong>
            <!-- <small>★★★★★ 5.0 Star Rating</small> -->
          </span>
          <svg class="hsp-google-arrow" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       WHAT WE BUILD SECTION
  ═══════════════════════════════════════════════════ -->
  <section class="hsp-section" id="capabilities">
    <div class="hsp-wrap">
      <div class="hsp-section-head">
        <h2>What we build into a hospital website</h2>
        <p class="lead">
          These come with every hospital website we build. Open any of them for the detail.
        </p>
      </div>

      <div class="hsp-split-grid">
        <div class="hsp-split-media">
          <div class="hsp-split-img-card">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/elite-mission-hosp.webp'); ?>" alt="Hospital Website Features and Online OPD Appointment System" width="600" height="500" loading="lazy">
          </div>
        </div>

        <div class="hsp-split-content">
          <div class="hsp-line-accordion hsp-line-accordion--blue">
            <!-- 1 -->
            <div class="hsp-line-item is-open">
              <button type="button" class="hsp-line-btn" aria-expanded="true">
                <span class="hsp-line-title">Online appointment requests that reach the right desk</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>Patients choose a department, doctor and preferred time from any doctor or department page. The request goes to your appointment team’s dashboard and WhatsApp at the same moment, and the patient gets an instant message saying it arrived.</p>
                <p>Your team then confirms the slot by phone or WhatsApp. Requests don’t depend on one email inbox, so they can’t get lost in spam. If your HMS or booking software has an API, requests can go straight into it.</p>
              </div>
            </div>

            <!-- 2 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">Designed for the phone first</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>We design the mobile screens before the desktop ones. Doctor search, booking, call and directions are all reachable with a thumb from the first screen, and the text is readable without zooming.</p>
                <p>We test every site on mid-range Android phones over mobile data, because that’s how most patients will see it.</p>
              </div>
            </div>

            <!-- 3 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">A doctor directory patients can search</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>Patients search by name, department, specialisation or OP day. Each profile shows the doctor’s photo, qualifications, registration number, experience, specialisations, languages spoken and consultation timings, with a booking button underneath.</p>
              </div>
            </div>

            <!-- 4 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">Department pages that show up in Google and AI search</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>Every speciality gets a full page covering conditions treated, procedures, facilities, doctors, timings and common questions.</p>
                <p>We write in plain language, your doctors review it, and we add structured data so Google and AI search tools understand what each department offers.</p>
              </div>
            </div>

            <!-- 5 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">An admin panel your staff will actually use</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>When a doctor joins or leaves, a staff member updates one profile in a few minutes. The change then shows everywhere: the directory, the department page and the booking form.</p>
                <p>Announcements carry an end date, so old notices come down on their own. We train your team and leave a short written guide. If you’d rather not do it yourself, our Care Plan covers updates.</p>
              </div>
            </div>

            <!-- 6 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">SEO basics and tracking, set up from day one</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>Every page launches with its own meta title and description, descriptive alt text on every image, a clear heading structure and an XML sitemap. We connect the site to three free tools registered in your hospital’s name:</p>
                <div class="hsp-tracking-boxes">
                  <div class="hsp-tracking-item">
                    <strong>Google Analytics 4:</strong> Counts booking requests, call taps and WhatsApp clicks, showing which pages they came from.
                  </div>
                  <div class="hsp-tracking-item">
                    <strong>Google Search Console:</strong> Shows the searches that bring patients and flags indexing errors before they cost rankings.
                  </div>
                  <div class="hsp-tracking-item">
                    <strong>Microsoft Clarity:</strong> Records heatmaps and anonymised session replays to see where patients stop or drop off.
                  </div>
                </div>
                <p style="margin-top: 14px;">Each month we review all three, fix what’s holding patients back and send you a one-page report of what changed.</p>
              </div>
            </div>

            <!-- 7 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">Ready for AI search</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>Patients now ask Google’s AI Overviews and assistants like ChatGPT which hospital to visit.</p>
                <p>Clear department pages, accurate doctor profiles, FAQs and structured data help those tools find your hospital and describe it correctly.</p>
              </div>
            </div>

            <!-- 8 -->
            <div class="hsp-line-item">
              <button type="button" class="hsp-line-btn" aria-expanded="false">
                <span class="hsp-line-title">AI chat assistant</span>
                <span class="hsp-line-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="5" y1="12" x2="19" y2="12" stroke-width="1.8"/>
                    <line x1="12" y1="5" x2="12" y2="19" stroke-width="1.8" class="v-line"/>
                  </svg>
                </span>
              </button>
              <div class="hsp-line-body">
                <p>It answers the questions your front desk hears all day (OP timings, which department to visit, directions, parking, visiting hours, insurance accepted), using only your hospital’s own information.</p>
                <p>It replies in English, day or night, and passes anything it can’t answer to your team on WhatsApp.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Monthly Review Note (Before Case Study Spotlight) -->
      <!-- <div class="hsp-tracking-note">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        <p>Each month we review all three, fix what’s holding patients back and send you a one-page report of what changed.</p>
      </div> -->

      <!-- SNIMS Spotlight Banner -->
      <div class="hsp-snims-banner" id="snims-project" style="margin-top: 82px;">
        <div class="hsp-snims-text">
          <h3>SNIMS Hospital &amp; Medical College</h3>
          <p>
            We rebuilt the SNIMS website around two things patients do most: finding a doctor and booking an appointment. One site now covers 25+ departments and links the medical college, nursing college and careers portal.
          </p>
          <div class="hsp-snims-tags">
            <span class="hsp-snims-tag">150+ Monthly Bookings</span>
            <span class="hsp-snims-tag">25+ Departments</span>
            <span class="hsp-snims-tag">Doctor Directory</span>
            <span class="hsp-snims-tag">90+ PageSpeed on mobile</span>
          </div>
          <div class="hsp-snims-actions">
            <a href="<?php echo esc_url(home_url('/case-studies/snims-hospital/')); ?>" class="hsp-btn-main" style="background:#3B5BF5;">
              Read the case study
            </a>
            <a href="https://snims.org" target="_blank" rel="noopener" class="hsp-btn-secondary" style="background:transparent; border-color:rgba(255,255,255,0.25); color:#ffffff !important;">
              Visit the live site
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" x2="21" y1="14" y2="3"/></svg>
            </a>
          </div>
        </div>

        <div class="hsp-snims-mockup">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/snims.webp'); ?>" alt="SNIMS Hospital Website Preview" width="600" height="380" loading="lazy">
        </div>
      </div>
    </div>
  </section>

 

  <!-- ═══════════════════════════════════════════════
       HOW WE WORK WITH HOSPITALS (6 Steps)
  ═══════════════════════════════════════════════ -->
  <section class="hsp-section" id="process">
    <div class="hsp-wrap">
      <div class="hsp-section-head">
        <h2>How we work with hospitals</h2>
        <p class="lead">
          Six steps, planned so your doctors and front office spend as little time on the website as possible.
        </p>
      </div>

      <div class="hsp-steps-grid">
        <!-- Step 1 -->
        <div class="hsp-step-card">
          <div class="hsp-step-num">1</div>
          <h3>Website check and stakeholder call</h3>
          <p>
            We review your current site and talk to the people who use it: the front office, IT and marketing. Start with a <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>">free website check</a>.
          </p>
        </div>

        <!-- Step 2 -->
        <div class="hsp-step-card">
          <div class="hsp-step-num">2</div>
          <h3>Sitemap and fixed quote</h3>
          <p>
            We list every department, doctor and section, then quote one fixed price.
          </p>
        </div>

        <!-- Step 3 -->
        <div class="hsp-step-card">
          <div class="hsp-step-num">3</div>
          <h3>Design approval</h3>
          <p>
            You approve the homepage, department and doctor page designs before we build.
          </p>
        </div>

        <!-- Step 4 -->
        <div class="hsp-step-card">
          <div class="hsp-step-num">4</div>
          <h3>Content collection</h3>
          <p>
            We give you simple templates for doctor and department details. Hospitals often find this is the slowest step, so we start it early.
          </p>
        </div>

        <!-- Step 5 -->
        <div class="hsp-step-card">
          <div class="hsp-step-num">5</div>
          <h3>Build, test and redirect</h3>
          <p>
            We build, test on real phones and set up 301 redirects from your old pages so you keep your Google rankings.
          </p>
        </div>

        <!-- Step 6 -->
        <div class="hsp-step-card">
          <div class="hsp-step-num">6</div>
          <h3>Launch and training</h3>
          <p>
            We train your staff to update doctors and timings, then move you onto a care plan.
          </p>
        </div>
      </div>

      <!-- Timeline Callout -->
      <!-- <div class="hsp-timeline-callout">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        <span><strong>Typical timeline:</strong> 12 weeks for a hospital with up to 30 departments.</span>
      </div> -->
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       WHAT IT COSTS SECTION
  ═══════════════════════════════════════════════ -->
  <section class="hsp-section hsp-section-soft" id="pricing">
    <div class="hsp-wrap">
      <div class="hsp-pricing-card">
        <div class="hsp-pricing-left">
          <h2>What it costs</h2>
          <p>
            Hospital websites start from <strong>₹35,000/-</strong>. The final price depends on the number of departments and doctors, language versions and any software integration.
          </p>
          <p>Typical timeline: 12 weeks for a hospital with up to 30 departments.</p>
                    <p>
            See the <a href="<?php echo esc_url(home_url('/pricing/')); ?>">hospital website package</a> for what's included, or ask for a fixed quote after your free check.
          </p>
          <div style="display:flex; gap:14px; flex-wrap:wrap; margin-top:28px;">
  <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="hsp-btn-main" style="text-decoration:none;">
    Get a free website check
  </a>
  <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="hsp-btn-secondary" style="text-decoration:none;">
    Ask for a fixed quote
  </a>
</div>
        </div>

        <div class="hsp-pricing-box">
          <div class="hsp-pricing-label">Starting from</div>
          <div class="hsp-price-val">₹35,000*</div>
          <div class="hsp-pricing-note">*Final price depends on departments, doctors and integrations</div>
          <ul style="text-align:left; font-size:14px; color:#475569; padding-left:20px; margin:0 0 20px; line-height:1.7;">
            <li>Doctor directory with search &amp; filter</li>
            <li>A search-ready page for every department</li>
            <li>Appointment requests built for phones</li>
            <li>Staff admin panel &amp; training</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       FAQ SECTION (Exact Questions & Answers)
  ═══════════════════════════════════════════════ -->
  <section class="hsp-faq-section" id="faqs">
    <div class="hsp-wrap">
      <div class="hsp-faq-head">
        <h2>Questions hospitals ask about their website</h2>
        <p>Timelines, connecting to your HMS, who updates the site, and keeping your Google rankings.</p>
      </div>

      <div class="hsp-faq-list" itemscope itemtype="https://schema.org/FAQPage">
        <!-- Q1 -->
        <div class="hsp-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="hsp-faq-q" aria-expanded="false">
            <span itemprop="name">How long does a hospital website take?</span>
            <span class="hsp-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="hsp-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Usually 4 to 12 weeks, depending on size. The biggest variable is how quickly doctor and department content comes in. We send templates on day one so your team can start collecting it.</p>
            </div>
          </div>
        </div>

        <!-- Q2 -->
        <div class="hsp-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="hsp-faq-q" aria-expanded="false">
            <span itemprop="name">Can the website connect to our HMS or appointment system?</span>
            <span class="hsp-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="hsp-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Often, yes, if your system offers an API or a booking link. If it doesn't, appointment requests go to your desk by email or WhatsApp and your team confirms them as they do today.</p>
            </div>
          </div>
        </div>

        <!-- Q3 -->
        <div class="hsp-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="hsp-faq-q" aria-expanded="false">
            <span itemprop="name">Who updates doctor schedules?</span>
            <span class="hsp-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="hsp-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Your staff can do it in the admin panel in a few minutes. On our <a href="<?php echo esc_url(home_url('/services/website-maintenance/')); ?>">Care Plan</a>, we do it for you.</p>
            </div>
          </div>
        </div>

        <!-- Q4 -->
        <div class="hsp-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="hsp-faq-q" aria-expanded="false">
            <span itemprop="name">Will we lose our Google rankings when the new site launches?</span>
            <span class="hsp-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="hsp-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Not if redirects are done properly. We map every old URL to a new one before launch and monitor Search Console afterwards.</p>
            </div>
          </div>
        </div>

        <!-- Q5 -->
        <div class="hsp-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <button type="button" class="hsp-faq-q" aria-expanded="false">
            <span itemprop="name">Can you also run our SEO and Google Ads?</span>
            <span class="hsp-faq-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
          </button>
          <div class="hsp-faq-a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              <p>Yes. See <a href="<?php echo esc_url(home_url('/services/seo/')); ?>">SEO for hospitals</a> and <a href="<?php echo esc_url(home_url('/services/google-ads/')); ?>">Google Ads management</a>.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════
       CTA SECTION (Matching Reference)
  ═══════════════════════════════════════════════ -->
  <section class="hsp-cta-wrap">
    <div class="hsp-wrap">
      <div class="hsp-cta-card">
        <div class="hsp-cta-text">
          <h2>Planning a new hospital website, or fixing the one you have?</h2>
          <p>Send us your current site and we'll show you what to fix first, free.</p>
        </div>

        <div class="hsp-cta-actions">
          <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="hsp-btn-pill-primary">
            Get a free website check
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>
          <a href="https://wa.me/919946820000" target="_blank" rel="noopener noreferrer" class="hsp-btn-pill-secondary">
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
    var faqButtons = document.querySelectorAll('.hsp-faq-q');
    faqButtons.forEach(function (button) {
      button.addEventListener('click', function () {
        var item = this.closest('.hsp-faq-item');
        var isOpen = item.classList.contains('is-open');

        // Close other items
        document.querySelectorAll('.hsp-faq-item').forEach(function (other) {
          if (other !== item) {
            other.classList.remove('is-open');
            var otherBtn = other.querySelector('.hsp-faq-q');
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

    // Clean Line Accordion interaction (Problems & What We Build)
    var lineButtons = document.querySelectorAll('.hsp-line-btn');
    lineButtons.forEach(function (button) {
      button.addEventListener('click', function () {
        var item = this.closest('.hsp-line-item');
        var accordion = this.closest('.hsp-line-accordion');
        var isOpen = item.classList.contains('is-open');

        // Close siblings within the same accordion
        if (accordion) {
          accordion.querySelectorAll('.hsp-line-item').forEach(function (sibling) {
            if (sibling !== item) {
              sibling.classList.remove('is-open');
              var sibBtn = sibling.querySelector('.hsp-line-btn');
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