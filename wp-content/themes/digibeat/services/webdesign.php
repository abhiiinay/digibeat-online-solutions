<?php
/**
 * Template Name: Services - Web Design
 * Slug: web-design
 * URL:  /services/web-design/ 
 */
$pageTitle   = "Web Design and UI/UX in Kozhikode — Digibeat";
$pageDesc    = "Digibeat’s web design and UI/UX team in Kozhikode designs websites, online stores, web apps and landing pages that look sharp and are easy to use on a phone.";
$active_page = 'services';

// Featured case study links: set these two before publishing
$jajini_live_url  = '#'; // TODO: live site URL of Ms Jajini Varghese's website
$jajini_case_url  = home_url('/case-studies/jajini/'); // TODO: confirm the case study page URL

include get_template_directory() . '/header.php';
?>

<style>
  :root {
    --wds-bg: #FFFFFF;
    --wds-bg-soft: #F8FAFC;
    --wds-bg-alt: #F1F5F9;
    --wds-ink: #0B1324;
    --wds-body: #475569;
    --wds-muted: #64748B;
    --wds-primary: #3B5BF5;
    --wds-primary-hover: #2643D0;
    --wds-primary-soft: #EEF2FF;
    --wds-primary-border: rgba(59, 91, 245, 0.15);
    --wds-teal: #0D9488;
    --wds-teal-soft: #F0FDFA;
    --wds-green: #10B981;
    --wds-line: #E2E8F0;
    --wds-card: #FFFFFF;
    --wds-shadow: 0 4px 20px rgba(11, 19, 36, 0.05);
    --wds-shadow-lg: 0 16px 36px rgba(11, 19, 36, 0.08);
  }

  .wds-page {
    background-color: var(--wds-bg);
    color: var(--wds-ink);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
    overflow-x: hidden;
    overflow-x: clip; /* "hidden" here would stop the case study image from staying in place while scrolling */
    line-height: 1.6;
  }
  .wds-page * {
    box-sizing: border-box;
  }

  .wds-wrap {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }
  /* hero, highlight cards, What we design, How we design and the case study */
  .wds-wrap.wds-wrap--wide { max-width: 1440px; }

  /* Breadcrumbs */
  .wds-crumb {
    font-size: 13.5px;
    color: var(--wds-muted);
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .wds-crumb a {
    color: var(--wds-primary);
    text-decoration: none;
    font-weight: 500;
  }
  .wds-crumb a:hover {
    text-decoration: underline;
  }
  .wds-crumb span.sep {
    color: #CBD5E1;
  }

  /* Typography */
  .wds-page h1, .wds-page h2, .wds-page h3, .wds-page h4 {
    color: var(--wds-ink);
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.25;
  }
  .wds-page p {
    color: var(--wds-body);
    font-size: 16px;
    line-height: 1.7;
    margin: 0 0 16px 0;
  }
  .wds-page a.wds-inline-link {
    color: var(--wds-primary);
    text-decoration: underline;
    font-weight: 500;
    text-underline-offset: 3px;
  }
  .wds-page a.wds-inline-link:hover {
    color: var(--wds-primary-hover);
  }

  /* Hero Section */
  .wds-hero {
    padding: 60px 0 70px;
    background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
    border-bottom: 1px solid var(--wds-line);
    position: relative;
  }
  .wds-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--wds-primary-soft);
    color: var(--wds-primary);
    font-size: 13px;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 999px;
    margin-bottom: 20px;
    border: 1px solid var(--wds-primary-border);
  }
  .wds-hero-badge span.dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--wds-primary);
  }
  .wds-hero h1 {
    font-size: clamp(32px, 4.2vw, 48px);
    line-height: 1.18;
    max-width: 980px;
    margin-bottom: 24px;
  }
  .wds-hero-lead {
    font-size: clamp(17px, 1.8vw, 20px);
    line-height: 1.65;
    color: #334155;
    max-width: 860px;
    margin-bottom: 36px;
  }
  .wds-hero-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 16px;
    margin-bottom: 36px;
  }
  .wds-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--wds-primary);
    color: #FFFFFF !important;
    font-weight: 600;
    font-size: 15px;
    padding: 14px 28px;
    border-radius: 10px;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(59, 91, 245, 0.3);
    transition: all 0.2s ease;
  }
  .wds-btn-primary:hover {
    background: var(--wds-primary-hover);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(59, 91, 245, 0.38);
  }
  .wds-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #FFFFFF;
    color: var(--wds-ink) !important;
    font-weight: 600;
    font-size: 15px;
    padding: 14px 24px;
    border-radius: 10px;
    text-decoration: none;
    border: 1px solid var(--wds-line);
    transition: all 0.2s ease;
  }
  .wds-btn-secondary:hover {
    background: var(--wds-bg-soft);
    border-color: #CBD5E1;
    transform: translateY(-1px);
  }
  .wds-talk-direct {
    font-size: 14px;
    color: var(--wds-muted);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .wds-talk-direct a {
    color: var(--wds-ink);
    font-weight: 600;
    text-decoration: none;
  }
  .wds-talk-direct a:hover {
    color: var(--wds-primary);
    text-decoration: underline;
  }

  /* Hero Showcase: "project deck"
     Left: numbered project list with a progress bar on the active one.
     Right: a stack of browser-framed screenshots; the front card flicks away
     and the next one moves forward. */
  .wds-hero-slider-wrap {
    margin-top: 40px;
    margin-bottom: 24px;
  }
  .wds-deck { position: relative; max-width: 1040px; margin: 0 auto; }

  .wds-deck__controls { display: flex; align-items: center; justify-content: center; gap: 18px; margin-top: 26px; }
  .wds-slider-arrow {
    width: 42px; height: 42px; border-radius: 50%;
    display: grid; place-items: center; cursor: pointer;
    background: #FFFFFF; color: var(--wds-ink); border: 1px solid var(--wds-line);
    box-shadow: 0 6px 16px -10px rgba(15, 23, 42, 0.4);
    transition: background .2s ease, color .2s ease, border-color .2s ease;
  }
  .wds-slider-arrow:hover { background: var(--wds-primary); border-color: var(--wds-primary); color: #FFFFFF; }
  .wds-deck__dots { display: flex; align-items: center; gap: 8px; }
  .wds-deck__dot { position: relative; width: 10px; height: 10px; padding: 0; border: none; border-radius: 999px; background: #CBD5E1; cursor: pointer; overflow: hidden; transition: width .35s ease, background .3s ease; }
  .wds-deck__dot.is-active { width: 44px; background: #DBE3FF; }
  .wds-deck__dot i { position: absolute; inset: 0; background: var(--wds-primary); transform: scaleX(0); transform-origin: left; }
  .wds-deck__dot.is-active i { animation: wds-progress var(--wds-dur, 5s) linear forwards; }
  .wds-deck.is-paused .wds-deck__dot.is-active i { animation-play-state: paused; }
  @keyframes wds-progress { to { transform: scaleX(1); } }

  /* --- Right: the stack --- */
  .wds-slider-viewport {
    position: relative;
    min-width: 0;
    padding: 52px 40px 0; /* room for the cards peeking out behind */
    touch-action: pan-y;
    user-select: none;
    -webkit-user-select: none;
    cursor: grab;
  }
  .wds-slider-viewport:active { cursor: grabbing; }
  .wds-slider-track { position: relative; width: 100%; aspect-ratio: 16 / 10.6; }
  .wds-slide {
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
  .wds-slide[data-pos="0"]  { transform: none; opacity: 1; z-index: 5; pointer-events: auto; }
  .wds-slide[data-pos="1"]  { transform: translate(56px, -24px) scale(.95); opacity: .85; z-index: 4; filter: brightness(.9) saturate(.85); }
  .wds-slide[data-pos="2"]  { transform: translate(106px, -46px) scale(.9); opacity: .5; z-index: 3; filter: brightness(.85) saturate(.7); }
  .wds-slide[data-pos="far"]{ transform: translate(146px, -64px) scale(.86); opacity: 0; z-index: 2; }
  .wds-slide[data-pos="out"]{ transform: translate(-115%, 40px) rotate(-8deg); opacity: 0; z-index: 6; }
  .wds-slide[data-pos="in"] { transform: translate(-115%, 40px) rotate(-8deg); opacity: 0; z-index: 6; transition: none; }
  .wds-slide[hidden] { display: none; }

  .wds-slide__shot { position: relative; flex: 1; min-height: 0; overflow: hidden; background: #0B1324; }
  .wds-slide img {
    width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block;
    transition: object-position 6s ease;
  }
  .wds-slide[data-pos="0"]:hover img { object-position: bottom center; } /* slow scroll down the page on hover */

  /* Key Highlights Row */
  .wds-hero-highlights {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 40px;
    padding-top: 36px;
    border-top: 1px solid var(--wds-line);
  }
  .wds-pill-card {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #FFFFFF;
    padding: 16px 20px;
    border-radius: 12px;
    border: 1px solid var(--wds-line);
    box-shadow: var(--wds-shadow);
  }
  .wds-pill-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .wds-pill-icon.blue { background: var(--wds-primary-soft); color: var(--wds-primary); }
  .wds-pill-icon.green { background: #ECFDF5; color: #059669; }
  .wds-pill-icon.teal { background: var(--wds-teal-soft); color: var(--wds-teal); }
  .wds-pill-text strong {
    display: block;
    font-size: 14.5px;
    color: var(--wds-ink);
  }
  .wds-pill-text span {
    font-size: 12.5px;
    color: var(--wds-muted);
  }

  /* Section Spacing */
  .wds-section {
    padding: 80px 0;
  }
  .wds-section.alt {
    background-color: var(--wds-bg-soft);
    border-top: 1px solid var(--wds-line);
    border-bottom: 1px solid var(--wds-line);
  }
  .wds-section-head {
    max-width: 860px;
    margin-bottom: 44px;
  }
  .wds-tag {
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--wds-primary);
    margin-bottom: 12px;
    display: block;
  }
  .wds-section h2 {
    font-size: clamp(26px, 3.2vw, 36px);
    margin-bottom: 16px;
  }
  .wds-section-lead {
    font-size: 17px;
    color: #475569;
    line-height: 1.7;
    margin: 0;
  }

  /* What We Design - Card Grid */
  .wds-offer-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }
  .wds-offer-card {
    background: #FFFFFF;
    border: 1px solid var(--wds-line);
    border-radius: 16px;
    padding: 32px 28px;
    box-shadow: var(--wds-shadow);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.25s ease;
  }
  .wds-offer-card:hover {
    border-color: var(--wds-primary);
    transform: translateY(-3px);
    box-shadow: var(--wds-shadow-lg);
  }
  .wds-offer-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: var(--wds-primary-soft);
    color: var(--wds-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
  }
  .wds-offer-card h3 {
    font-size: 19px;
    margin-bottom: 12px;
  }
  .wds-offer-card p {
    font-size: 15px;
    color: #475569;
    margin: 0 0 16px 0;
    line-height: 1.65;
  }

  /* How We Design - Minimalist Process Cards (Matching user specification) */
  .wds-process-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 36px 32px;
  }
  .wds-process-step {
    background: transparent;
    border: none;
    box-shadow: none;
    border-radius: 0;
    padding: 12px 4px 24px 4px;
    display: flex;
    flex-direction: column;
    position: relative;
    transition: transform 0.2s ease;
  }
  .wds-process-step:hover {
    transform: translateY(-2px);
    border: none;
    box-shadow: none;
  }
  .wds-step-icon {
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    color: #000000;
  }
  .wds-step-icon svg {
    stroke: #000000;
  }
  .wds-process-step h3 {
    font-size: 21px;
    font-weight: 700;
    color: #050C1A;
    margin: 0 0 16px 0;
    line-height: 1.32;
    letter-spacing: -0.01em;
  }
  .wds-process-step p {
    font-size: 15px;
    color: #2D3748;
    line-height: 1.68;
    margin: 0 0 32px 0;
  }
  .wds-step-line {
    display: block;
    width: 100%;
    height: 2px;
    background-color: #000000;
    margin-top: auto;
  }

  /* Featured Case Study: dark card (Jajini) */
  .wds-cs-card {
    background: #0B1324;
    border-radius: 28px;
    padding: 56px;
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.08fr);
    grid-template-areas:
      "intro media"
      "details details";
    gap: 44px 56px;
    align-items: center;
    box-shadow: 0 24px 56px rgba(11, 19, 36, 0.28);
  }
  .wds-cs-content {
    min-width: 0;
  }
  .wds-cs-client-tag {
    font-size: 13.5px;
    font-weight: 600;
    color: #8EA2FF;
    margin-bottom: 10px;
  }
  .wds-cs-content h3 {
    color: #FFFFFF;
    font-size: clamp(28px, 3.4vw, 40px);
    line-height: 1.15;
    letter-spacing: -0.025em;
    margin: 0 0 18px 0;
  }
  .wds-cs-content p {
    font-size: 15.5px;
    color: #94A3B8;
    line-height: 1.7;
    margin: 0 0 14px 0;
  }
  .wds-cs-label {
    display: block;
    color: #FFFFFF;
    font-size: 15px;
    font-weight: 700;
    margin: 22px 0 12px;
  }
  .wds-cs-highlights {
    list-style: none;
    padding: 0;
    margin: 0 0 30px 0;
  }
  .wds-cs-highlights li {
    font-size: 14.5px;
    color: #CBD5E1;
    margin-bottom: 10px;
    position: relative;
    padding-left: 26px;
    line-height: 1.6;
  }
  .wds-cs-highlights li::before {
    content: "✓";
    position: absolute;
    left: 0;
    top: 0;
    color: #34D399;
    font-weight: 700;
  }
  .wds-cs-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
  }
  .wds-cs-card .wds-btn-secondary {
    background: transparent;
    color: #FFFFFF !important;
    border-color: rgba(255, 255, 255, 0.25);
  }
  .wds-cs-card .wds-btn-secondary:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: #FFFFFF;
  }
  .wds-cs-intro { grid-area: intro; min-width: 0; }
  .wds-cs-intro p:last-child { margin-bottom: 0; }
  .wds-cs-media { grid-area: media; min-width: 0; }
  /* "What we designed" + buttons run full width under the intro and image */
  .wds-cs-details {
    grid-area: details;
    min-width: 0;
    padding-top: 36px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    gap: 24px 48px;
    align-items: end;
  }
  .wds-cs-details .wds-cs-label { margin-top: 0; }
  .wds-cs-details .wds-cs-highlights {
    margin-bottom: 0;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px 36px;
  }
  .wds-cs-details .wds-cs-highlights li { margin-bottom: 0; }
  .wds-cs-media img {
    display: block;
    width: 100%;
    height: auto;
    border-radius: 20px;
    box-shadow: 0 20px 44px rgba(0, 0, 0, 0.4);
  }

  /* FAQ Accordion */
  .wds-faq-list {
    max-width: 920px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }
  .wds-faq-item {
    background: #FFFFFF;
    border: 1px solid var(--wds-line);
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.2s ease;
  }
  .wds-faq-item.is-open {
    border-color: var(--wds-primary);
    box-shadow: 0 4px 16px rgba(59, 91, 245, 0.08);
  }
  .wds-faq-trigger {
    width: 100%;
    padding: 20px 24px;
    background: none;
    border: none;
    text-align: left;
    font-size: 16.5px;
    font-weight: 600;
    color: var(--wds-ink);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    font-family: inherit;
  }
  .wds-faq-trigger:hover {
    color: var(--wds-primary);
  }
  .wds-faq-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--wds-bg-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: var(--wds-muted);
    flex-shrink: 0;
    transition: transform 0.2s ease, background 0.2s ease;
  }
  .wds-faq-item.is-open .wds-faq-icon {
    transform: rotate(45deg);
    background: var(--wds-primary-soft);
    color: var(--wds-primary);
  }
  .wds-faq-content {
    display: none;
    padding: 0 24px 22px 24px;
    font-size: 15px;
    color: #475569;
    line-height: 1.7;
    border-top: 1px solid transparent;
  }
  .wds-faq-item.is-open .wds-faq-content {
    display: block;
    border-top-color: #F1F5F9;
  }

  /* Bottom CTA: same space above and below (padding, so it never merges with the footer's spacing) */
  .wds-bottom-cta-sec { padding-top: 80px; padding-bottom: 80px; }
  .wds-bottom-cta {
    background: linear-gradient(180deg, #0B1324 0%, #0F172A 100%);
    color: #FFFFFF;
    border-radius: 24px;
    padding: 60px 48px;
    text-align: center;
    margin: 0 auto;
    max-width: 1040px;
    box-shadow: 0 20px 48px rgba(11, 19, 36, 0.35);
  }
  .wds-bottom-cta h2 {
    color: #FFFFFF;
    font-size: clamp(28px, 3.6vw, 40px);
    margin-bottom: 18px;
  }
  .wds-bottom-cta p.cta-lead {
    font-size: 18px;
    color: #94A3B8;
    max-width: 680px;
    margin: 0 auto 36px;
    line-height: 1.7;
  }
  .wds-bottom-actions {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
  }
  .wds-bottom-cta .wds-btn-primary {
    font-size: 16px;
    padding: 16px 32px;
  }
  .wds-bottom-cta .wds-btn-secondary {
    font-size: 16px;
    padding: 16px 28px;
    background: transparent;
    border-color: rgba(255, 255, 255, 0.2);
    color: #FFFFFF !important;
  }
  .wds-bottom-cta .wds-btn-secondary:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: #FFFFFF;
  }
  .wds-cta-phone {
    font-size: 15px;
    color: #94A3B8;
  }
  .wds-cta-phone a {
    color: #FFFFFF;
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
  }
  .wds-cta-phone a:hover {
    color: var(--wds-primary-soft);
  }

  /* ===================================================
     RESPONSIVE BREAKPOINTS (TABLET & MOBILE)
     =================================================== */

  /* Tablet (max-width: 1024px) */
  @media (max-width: 1024px) {
    .wds-offer-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
    .wds-process-list {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
    .wds-cs-card {
      grid-template-columns: 1fr;
      padding: 40px 36px;
      gap: 36px;
    }
    .wds-cs-card { grid-template-areas: "media" "intro" "details"; }
    .wds-cs-details { grid-template-columns: minmax(0, 1fr); padding-top: 28px; }
    .wds-hero-highlights {
      grid-template-columns: 1fr;
      gap: 16px;
    }
  }

  /* Mobile Landscape / Tablet Small (max-width: 768px) */
  @media (max-width: 768px) {
    .wds-wrap {
      padding: 0 18px;
    }
    .wds-hero {
      padding: 42px 0 46px;
    }
    .wds-hero-badge {
      font-size: 12px;
      padding: 5px 12px;
      margin-bottom: 16px;
      line-height: 1.4;
      white-space: normal;
      text-align: left;
    }
    .wds-hero h1 {
      font-size: 28px;
      line-height: 1.22;
      margin-bottom: 16px;
      letter-spacing: -0.015em;
    }
    .wds-hero-lead {
      font-size: 16px;
      line-height: 1.62;
      margin-bottom: 26px;
    }
    .wds-hero-actions {
      flex-direction: column;
      align-items: stretch;
      gap: 12px;
      margin-bottom: 28px;
    }
    .wds-hero-actions .wds-btn-primary,
    .wds-hero-actions .wds-btn-secondary {
      width: 100%;
      justify-content: center;
      text-align: center;
      padding: 14px 20px;
      font-size: 15px;
      box-sizing: border-box;
    }
    .wds-talk-direct {
      font-size: 13.5px;
      flex-direction: column;
      text-align: center;
      gap: 3px;
      justify-content: center;
      padding-top: 4px;
    }
    .wds-talk-lead { display: block; }
    .wds-talk-action { display: block; white-space: nowrap; }

    .wds-hero-highlights {
      grid-template-columns: 1fr;
      gap: 12px;
      margin-top: 28px;
      padding-top: 24px;
    }
    .wds-pill-card {
      padding: 14px 16px;
      gap: 14px;
      border-radius: 12px;
    }
    .wds-pill-icon {
      width: 40px;
      height: 40px;
      border-radius: 9px;
    }
    .wds-pill-text strong {
      font-size: 14px;
      line-height: 1.35;
    }
    .wds-pill-text span {
      font-size: 12px;
      line-height: 1.35;
    }

    .wds-section {
      padding: 52px 0;
    }
    .wds-section-head {
      margin-bottom: 32px;
    }
    .wds-section h2 {
      font-size: 25px;
      line-height: 1.25;
      margin-bottom: 12px;
    }
    .wds-section-lead {
      font-size: 15.5px;
      line-height: 1.6;
    }

    /* What we design grid */
    .wds-offer-grid {
      grid-template-columns: 1fr;
      gap: 16px;
    }
    .wds-offer-card {
      padding: 24px 20px;
      border-radius: 14px;
    }
    .wds-offer-icon {
      width: 44px;
      height: 44px;
      margin-bottom: 16px;
      border-radius: 10px;
    }
    .wds-offer-card h3 {
      font-size: 18px;
      margin-bottom: 8px;
    }
    .wds-offer-card p {
      font-size: 14.5px;
      line-height: 1.6;
      margin-bottom: 16px;
    }

    /* How we design process */
    .wds-process-list {
      grid-template-columns: 1fr;
      gap: 28px;
    }
    .wds-process-step {
      padding: 8px 0 20px 0;
      border: none;
      box-shadow: none;
      background: transparent;
    }
    .wds-step-icon {
      margin-bottom: 18px;
    }
    .wds-process-step h3 {
      font-size: 19px;
      line-height: 1.35;
      margin-bottom: 12px;
    }
    .wds-process-step p {
      font-size: 14.5px;
      line-height: 1.65;
      margin-bottom: 24px;
    }

    /* Case study */
    .wds-cs-card {
      border-radius: 20px;
      padding: 24px 20px 28px;
      gap: 26px;
    }
    .wds-cs-media img {
      border-radius: 14px;
    }
    .wds-cs-client-tag {
      font-size: 12.5px;
      margin-bottom: 8px;
    }
    .wds-cs-content h3 {
      font-size: 26px;
      margin-bottom: 12px;
    }
    .wds-cs-content p {
      font-size: 14.5px;
      line-height: 1.65;
      margin-bottom: 12px;
    }
    .wds-cs-label {
      margin: 18px 0 10px;
      font-size: 14.5px;
    }
    .wds-cs-highlights {
      margin-bottom: 24px;
    }
    .wds-cs-highlights li {
      font-size: 13.5px;
      line-height: 1.55;
      margin-bottom: 8px;
      padding-left: 22px;
    }
    .wds-cs-actions {
      flex-direction: column;
      gap: 12px;
    }
    .wds-cs-details .wds-cs-highlights { grid-template-columns: minmax(0, 1fr); gap: 8px; }
    .wds-cs-actions .wds-btn-primary,
    .wds-cs-actions .wds-btn-secondary {
      width: 100%;
      justify-content: center;
      text-align: center;
      padding: 14px 20px;
      font-size: 15px;
    }

    /* FAQ accordion */
    .wds-faq-trigger {
      padding: 16px 18px;
      font-size: 15px;
      line-height: 1.45;
      gap: 12px;
    }
    .wds-faq-icon {
      width: 26px;
      height: 26px;
      font-size: 16px;
    }
    .wds-faq-content {
      padding: 0 18px 18px 18px;
      font-size: 14px;
      line-height: 1.65;
    }

    /* Bottom CTA */
    .wds-bottom-cta-sec { padding-top: 48px; padding-bottom: 48px; }
    .wds-bottom-cta {
      padding: 38px 20px;
      margin: 0 auto;
      border-radius: 18px;
    }
    .wds-bottom-cta h2 {
      font-size: 24px;
      line-height: 1.25;
      margin-bottom: 12px;
    }
    .wds-bottom-cta p.cta-lead {
      font-size: 15px;
      line-height: 1.6;
      margin-bottom: 24px;
    }
    .wds-bottom-actions {
      flex-direction: column;
      align-items: stretch;
      gap: 12px;
      margin-bottom: 20px;
    }
    .wds-bottom-cta .wds-btn-primary,
    .wds-bottom-cta .wds-btn-secondary {
      width: 100%;
      justify-content: center;
      text-align: center;
      padding: 14px 20px;
      font-size: 15px;
      box-sizing: border-box;
    }
    .wds-cta-phone {
      font-size: 13.5px;
      line-height: 1.5;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 3px;
      text-align: center;
    }
    .wds-cta-phone__lead { display: block; }
    .wds-cta-phone__action { display: block; white-space: nowrap; }
  }

  /* Extra Small Mobile (max-width: 480px) */
  @media (max-width: 480px) {
    .wds-wrap {
      padding: 0 14px;
    }
    .wds-crumb {
      font-size: 12.5px;
      margin-bottom: 16px;
      gap: 6px;
    }
    .wds-hero h1 {
      font-size: 24px;
      line-height: 1.25;
    }
    .wds-hero-lead {
      font-size: 15px;
      line-height: 1.6;
    }
    .wds-section {
      padding: 44px 0;
    }
    .wds-section h2 {
      font-size: 22px;
    }
    .wds-section-lead {
      font-size: 14.5px;
    }
    .wds-cs-card {
      padding: 18px 16px 24px;
    }
    .wds-cs-content h3 {
      font-size: 23px;
    }
    .wds-bottom-cta-sec { padding-top: 40px; padding-bottom: 40px; }
    .wds-bottom-cta {
      padding: 32px 16px;
      margin: 0 auto;
      border-radius: 16px;
    }
    .wds-bottom-cta h2 {
      font-size: 22px;
    }
    .wds-faq-trigger {
      padding: 14px 14px;
      font-size: 14.5px;
    }
    .wds-faq-content {
      padding: 0 14px 16px 14px;
      font-size: 13.5px;
    }
  }

  /* Hero project deck: tablets and phones */
  @media (max-width: 1024px) {
    .wds-slider-viewport { padding: 46px 32px 0; }
  }
  @media (max-width: 640px) {
    .wds-slider-viewport { padding: 24px 16px 0 10px; }
    .wds-slide { border-radius: 12px; }
    .wds-slide[data-pos="1"] { transform: translate(22px, -12px) scale(.95); }
    .wds-slide[data-pos="2"] { transform: translate(42px, -23px) scale(.9); }
    .wds-slide[data-pos="far"] { transform: translate(56px, -32px) scale(.86); }
    .wds-deck__controls { margin-top: 20px; gap: 14px; }
    .wds-slider-arrow { width: 38px; height: 38px; }
    .wds-deck__dot.is-active { width: 34px; }
  }
  @media (prefers-reduced-motion: reduce) {
    .wds-slide, .wds-slide img { transition: none !important; animation: none !important; }
    .wds-deck__dot.is-active i { animation: none; transform: scaleX(1); }
  }

  /* ===================================================
     RESPONSIVE REFINEMENTS — any screen size
     1025+ desktop · 901–1024 small laptop / tablet landscape
     641–900 tablet portrait · ≤640 phones · ≤360 small phones
     =================================================== */

  /* Small laptops & tablets in landscape: keep things side by side */
  @media (min-width: 901px) and (max-width: 1024px) {
    .wds-hero-highlights { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
    .wds-pill-card { padding: 14px 16px; }
    .wds-process-list { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 28px 24px; }
    .wds-cs-card {
      grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
      grid-template-areas: "intro media" "details details";
      padding: 40px 36px; gap: 32px 36px;
    }
    .wds-cs-details { grid-template-columns: minmax(0, 1fr); }
  }

  /* Tablets in portrait */
  @media (min-width: 641px) and (max-width: 900px) {
    .wds-hero-highlights { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    .wds-pill-card { flex-direction: column; align-items: flex-start; gap: 10px; padding: 16px; }
    .wds-offer-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    .wds-process-list { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px 24px; }
    .wds-cs-media { max-width: 640px; width: 100%; margin: 0 auto; }
  }

  /* Larger phones in landscape / small tablets: buttons can sit in a row */
  @media (min-width: 601px) and (max-width: 768px) {
    .wds-hero-actions { flex-direction: row; flex-wrap: wrap; align-items: center; }
    .wds-hero-actions .wds-btn-primary,
    .wds-hero-actions .wds-btn-secondary { width: auto; }
    .wds-talk-direct { flex-direction: row; text-align: left; flex-basis: 100%; justify-content: flex-start; gap: 6px; }
    .wds-cs-actions { flex-direction: row; }
    .wds-cs-actions .wds-btn-primary, .wds-cs-actions .wds-btn-secondary { width: auto; }
    .wds-bottom-actions { flex-direction: row; justify-content: center; }
    .wds-bottom-cta .wds-btn-primary, .wds-bottom-cta .wds-btn-secondary { width: auto; }
  }

  /* Phones */
  @media (max-width: 640px) {
    .wds-hero-highlights { grid-template-columns: minmax(0, 1fr); }
    .wds-offer-grid { grid-template-columns: minmax(0, 1fr); }
    .wds-process-list { grid-template-columns: minmax(0, 1fr); }
    .wds-step-icon svg { width: 34px; height: 34px; }
    .wds-cs-card { gap: 24px; }
    .wds-cs-details { padding-top: 22px; gap: 20px; }
    .wds-talk-direct a { font-size: 15px; }
  }

  /* Small phones (iPhone SE, older Androids) */
  @media (max-width: 360px) {
    .wds-wrap { padding: 0 12px; }
    .wds-hero h1 { font-size: 22px; }
    .wds-hero-badge { font-size: 11.5px; }
    .wds-section h2 { font-size: 21px; }
    .wds-offer-card { padding: 20px 16px; }
    .wds-cs-card { padding: 16px 14px 22px; border-radius: 16px; }
    .wds-cs-content h3 { font-size: 21px; }
    .wds-bottom-cta { padding: 28px 14px; }
    .wds-bottom-cta h2 { font-size: 20px; }
    .wds-faq-trigger { padding: 13px 12px; font-size: 14px; }
  }

  /* Phone numbers never break across lines */
  .wds-cta-phone a, .wds-talk-direct a { white-space: nowrap; }

  /* Very large screens: a touch more breathing room */
  @media (min-width: 1600px) {
    .wds-hero { padding: 72px 0 84px; }
    .wds-section { padding: 96px 0; }
  }

  /* =========================================================
     DESIGN REFRESH (motion, depth and colour; content unchanged)
     ========================================================= */
  :root { --wds-grad: linear-gradient(135deg, #3B5BF5 0%, #6D4AFF 55%, #0EA5E9 100%); }
  .wds-section h2 { letter-spacing: -0.035em; }
  .wds-tag { display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px; border-radius: 999px; background: var(--wds-primary-soft); }
  .wds-tag::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: var(--wds-primary); }

  .wds-rv { opacity: 0; transform: translateY(24px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1); transition-delay: var(--rv-d, 0ms); }
  .wds-rv.is-in { opacity: 1; transform: none; }

  /* ---------- Hero ---------- */
  .wds-hero { position: relative; isolation: isolate; overflow: hidden; background: linear-gradient(180deg, #F4F6FF 0%, #FFFFFF 70%); }
  .wds-hero::before, .wds-hero::after { content: ""; position: absolute; z-index: -1; border-radius: 50%; filter: blur(80px); pointer-events: none; }
  .wds-hero::before { width: 560px; height: 560px; left: -200px; top: -220px; background: rgba(99, 102, 241, .24); animation: wds-drift 18s ease-in-out infinite alternate; }
  .wds-hero::after { width: 520px; height: 520px; right: -180px; top: 32%; background: rgba(14, 165, 233, .18); animation: wds-drift 22s ease-in-out infinite alternate-reverse; }
  @keyframes wds-drift { to { transform: translate(70px, 50px) scale(1.12); } }
  .wds-hero h1 { letter-spacing: -0.04em; }
  .wds-hero h1 > span:first-child {
    background: linear-gradient(90deg, #3B5BF5, #7C3AED, #0EA5E9, #3B5BF5);
    background-size: 300% 100%;
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: wds-shine 8s linear infinite;
  }
  @keyframes wds-shine { to { background-position: -300% 0; } }
  .wds-btn-primary { position: relative; overflow: hidden; background: var(--wds-grad); }
  .wds-btn-primary::after {
    content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: skewX(-20deg); transition: left .7s ease;
  }
  .wds-btn-primary:hover { background: var(--wds-grad); }
  .wds-btn-primary:hover::after { left: 120%; }
  .wds-talk-direct a::before { content: ""; display: inline-block; width: 8px; height: 8px; margin-right: 6px; border-radius: 50%; background: #22C55E; animation: wds-live 2s ease-out infinite; vertical-align: 1px; }
  @keyframes wds-live { 0% { box-shadow: 0 0 0 0 rgba(34,197,94,.6); } 100% { box-shadow: 0 0 0 8px rgba(34,197,94,0); } }
  .wds-hero-slider-wrap { position: relative; }
  .wds-hero-slider-wrap::before {
    content: ""; position: absolute; z-index: -1; left: 50%; top: 50%; width: min(820px, 92%); height: 72%;
    transform: translate(-50%, -50%) rotate(-3deg); border-radius: 36px;
    background: var(--wds-grad); opacity: .14;
  }
  .wds-pill-card { transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
  .wds-pill-card:hover { transform: translateY(-4px); border-color: transparent; box-shadow: 0 24px 46px -26px rgba(59, 91, 245, .5); }
  .wds-pill-icon { transition: transform .3s ease; }
  .wds-pill-card:hover .wds-pill-icon { transform: rotate(-8deg) scale(1.06); }

  /* ---------- What we design: 3 + 2 bento ---------- */
  .wds-offer-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 22px; counter-reset: wds-offer; }
  .wds-offer-card {
    grid-column: span 2;
    position: relative; overflow: hidden; isolation: isolate;
    border-radius: 24px; padding: 34px 30px 30px;
    transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
  }
  .wds-offer-card:nth-child(4), .wds-offer-card:nth-child(5) { grid-column: span 3; }
  .wds-offer-card::before { content: ""; position: absolute; left: 0; top: 0; height: 4px; width: 0; background: var(--wds-grad); transition: width .45s ease; }
  .wds-offer-card::after {
    counter-increment: wds-offer; content: counter(wds-offer, decimal-leading-zero);
    position: absolute; right: 24px; top: 20px; font-size: 52px; font-weight: 800; line-height: 1; letter-spacing: -0.05em;
    color: transparent; -webkit-text-stroke: 1.2px #E2E8F0; transition: -webkit-text-stroke-color .3s ease;
  }
  .wds-offer-card:hover { transform: translateY(-6px); border-color: transparent; box-shadow: 0 30px 56px -30px rgba(59, 91, 245, .45); }
  .wds-offer-card:hover::before { width: 100%; }
  .wds-offer-card:hover::after { -webkit-text-stroke-color: #C7D2FE; }
  .wds-offer-icon { width: 54px; height: 54px; border-radius: 16px; transition: background .3s ease, color .3s ease, transform .3s ease; }
  .wds-offer-card:hover .wds-offer-icon { background: var(--wds-grad); color: #fff; transform: rotate(-8deg); }
  .wds-offer-card h3 { font-size: 20px; padding-right: 64px; }

  /* ---------- How we design: dark section, glass step cards ---------- */
  .wds-section.alt.wds-process-sec { background: #0B1324; position: relative; overflow-x: clip; isolation: isolate; }
  .wds-process-sec::before {
    content: ""; position: absolute; z-index: -1; inset: 0; pointer-events: none;
    background:
      radial-gradient(circle at 10% 10%, rgba(79,70,229,.42), transparent 38%),
      radial-gradient(circle at 90% 90%, rgba(14,165,233,.24), transparent 40%),
      radial-gradient(rgba(255,255,255,.06) 1px, transparent 1.2px) 0 0 / 26px 26px;
    animation: wds-breathe 12s ease-in-out infinite alternate;
  }
  @keyframes wds-breathe { to { opacity: .65; } }
  .wds-process-sec h2 { color: #FFFFFF; }
  .wds-process-sec .wds-section-lead { color: rgba(255,255,255,.7); }
  .wds-process-sec .wds-tag { background: rgba(129, 140, 248, .16); color: #A5B4FC; }
  .wds-process-sec .wds-tag::before { background: #A5B4FC; }
  .wds-process-list { counter-reset: wds-step; gap: 20px; }
  .wds-process-step {
    padding: 30px 28px 26px; border-radius: 22px;
    background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.09);
    transition: background .3s ease, border-color .3s ease, transform .3s ease;
  }
  .wds-process-step:hover { background: rgba(255,255,255,.07); border: 1px solid rgba(165, 180, 252, .45); transform: translateY(-4px); }
  .wds-process-step::after {
    counter-increment: wds-step; content: counter(wds-step, decimal-leading-zero);
    position: absolute; right: 24px; top: 26px; font-size: 13px; font-weight: 800; letter-spacing: .06em; color: rgba(255,255,255,.35);
  }
  .wds-step-icon {
    width: 58px; height: 58px; border-radius: 17px; margin-bottom: 22px;
    justify-content: center; background: rgba(129, 140, 248, .14);
    transition: background .3s ease, transform .3s ease;
  }
  .wds-step-icon svg { width: 28px; height: 28px; stroke: #A5B4FC; transition: stroke .3s ease; }
  .wds-process-step:hover .wds-step-icon { background: var(--wds-grad); transform: rotate(-6deg); }
  .wds-process-step:hover .wds-step-icon svg { stroke: #FFFFFF; }
  .wds-process-step h3 { color: #FFFFFF; font-size: 19px; }
  .wds-process-step p { color: rgba(255,255,255,.66); margin-bottom: 22px; }
  .wds-step-line { height: 3px; border-radius: 3px; background: rgba(255,255,255,.1); position: relative; overflow: hidden; }
  .wds-step-line::after { content: ""; position: absolute; inset: 0; background: var(--wds-grad); transform: scaleX(.15); transform-origin: left; transition: transform .6s cubic-bezier(.2,.8,.2,1); }
  .wds-process-step:hover .wds-step-line::after { transform: scaleX(1); }

  /* ---------- Case study ---------- */
  .wds-cs-card { position: relative; isolation: isolate; }
  .wds-cs-card::before {
    content: ""; position: absolute; z-index: -1; inset: 0; border-radius: inherit; pointer-events: none;
    background: radial-gradient(circle at 85% 0%, rgba(109, 74, 255, .4), transparent 45%), radial-gradient(circle at 0% 100%, rgba(14, 165, 233, .25), transparent 40%);
  }
  .wds-cs-media img { transition: transform .6s cubic-bezier(.2,.8,.2,1); }
  .wds-cs-card:hover .wds-cs-media img { transform: scale(1.03); }
  .wds-cs-client-tag { display: inline-flex; align-items: center; gap: 8px; }
  .wds-cs-client-tag::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: #22C55E; animation: wds-live 2s ease-out infinite; }

  /* ---------- FAQ ---------- */
  .wds-faq-item { transition: border-color .25s ease, box-shadow .25s ease; }
  .wds-faq-item.is-open { box-shadow: 0 20px 44px -26px rgba(59, 91, 245, .4); }
  .wds-faq-item.is-open .wds-faq-icon { background: var(--wds-grad); color: #fff; border-color: transparent; }

  /* ---------- Bottom CTA ---------- */
  .wds-bottom-cta { position: relative; overflow: hidden; isolation: isolate; }
  .wds-bottom-cta::before, .wds-bottom-cta::after { content: ""; position: absolute; z-index: -1; border-radius: 50%; pointer-events: none; }
  .wds-bottom-cta::before { width: 520px; height: 520px; left: -160px; top: -260px; background: radial-gradient(circle, rgba(109, 74, 255, .45), transparent 65%); animation: wds-drift 14s ease-in-out infinite alternate; }
  .wds-bottom-cta::after { width: 520px; height: 520px; right: -160px; bottom: -280px; background: radial-gradient(circle, rgba(14, 165, 233, .35), transparent 65%); animation: wds-drift 18s ease-in-out infinite alternate-reverse; }
  .wds-bottom-cta .wds-btn-primary { animation: wds-pulse 2.8s ease-in-out infinite; }
  @keyframes wds-pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(129, 140, 248, .5); } 50% { box-shadow: 0 0 0 12px rgba(129, 140, 248, 0); } }

  /* ---------- responsive ---------- */
  @media (max-width: 1100px) {
    .wds-offer-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
    .wds-offer-card, .wds-offer-card:nth-child(4) { grid-column: span 1; }
    .wds-offer-card:nth-child(5) { grid-column: 1 / -1; }
  }
  @media (max-width: 768px) {
    .wds-pill-card:hover, .wds-offer-card:hover, .wds-process-step:hover { transform: none; }
    /* what we design: compact rows, icon beside the title */
    .wds-offer-grid { grid-template-columns: minmax(0, 1fr) !important; gap: 12px; }
    .wds-offer-card, .wds-offer-card:nth-child(4), .wds-offer-card:nth-child(5) { grid-column: auto; }
    .wds-offer-card { padding: 20px 18px !important; border-radius: 18px; }
    .wds-offer-card > div:first-child { display: grid; grid-template-columns: 44px minmax(0, 1fr); column-gap: 14px; align-items: center; }
    .wds-offer-icon { width: 44px; height: 44px; border-radius: 13px; margin: 0; }
    .wds-offer-card h3 { margin: 0; padding-right: 40px; font-size: 17px; }
    .wds-offer-card p { grid-column: 1 / -1; margin: 12px 0 0 !important; }
    .wds-offer-card::after { font-size: 30px; right: 16px; top: 50%; transform: translateY(-50%); }
    .wds-offer-card > div:first-child { position: relative; }
    .wds-offer-card::after { top: 28px; transform: none; }
    /* how we design: swipe sideways through the six steps */
    .wds-process-list {
      display: flex !important; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory;
      margin-left: -20px; margin-right: -20px; padding: 4px 20px 14px; scrollbar-width: none;
    }
    .wds-process-list::-webkit-scrollbar { display: none; }
    .wds-process-step { flex: 0 0 82%; scroll-snap-align: center; padding: 24px 20px 20px; }
    .wds-process-step h3 { font-size: 18px; margin-bottom: 10px; }
    .wds-process-step p { margin-bottom: 18px; }
    .wds-step-icon { width: 50px; height: 50px; border-radius: 14px; margin-bottom: 18px; }
    .wds-step-icon svg { width: 24px; height: 24px; }
    .wds-process-dots { display: flex; justify-content: center; gap: 6px; margin-top: 10px; }
    .wds-process-dots button { width: 7px; height: 7px; padding: 0; border: 0; border-radius: 999px; background: rgba(255,255,255,.25); cursor: pointer; transition: width .3s ease, background .3s ease; }
    .wds-process-dots button.is-on { width: 22px; background: #A5B4FC; }
  }
  @media (min-width: 769px) { .wds-process-dots { display: none; } }
  @media (max-width: 480px) {
    .wds-process-list { margin-left: -16px; margin-right: -16px; padding-left: 16px; padding-right: 16px; }
    .wds-process-step { flex-basis: 86%; }
  }
  @media (prefers-reduced-motion: reduce) {
    .wds-page *, .wds-page *::before, .wds-page *::after { animation: none !important; transition: none !important; }
    .wds-rv { opacity: 1; transform: none; }
  }
</style>

<div class="wds-page">

  <!-- ============ HERO SECTION ============ -->
  <section class="wds-hero">
    <div class="wds-wrap wds-wrap--wide">

      <div class="wds-crumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span class="sep">/</span>
        <a href="<?php echo esc_url(home_url('/services/')); ?>">Services</a>
        <span class="sep">/</span>
        <span>Web Design &amp; UI/UX</span>
      </div>

      <div class="wds-hero-badge">
        <span class="dot"></span>
        <span>Web Design &amp; UI/UX &bull; Kozhikode, Kerala</span>
      </div>

      <h1>
        <span style="color: #3B5BF5;">Web design and UI/UX in Kozhikode</span>
        that makes the next step obvious
      </h1>

      <p class="wds-hero-lead">
        Good web design is mostly about decisions: what goes on the first screen, what a visitor should do next and what can be cut. Digibeat’s design team in Kozhikode makes those decisions with you, then designs pages that look sharp and are easy to use on a phone.
      </p>

      <div class="wds-hero-actions">
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="wds-btn-primary">
          <span>Talk to us about a redesign</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="wds-btn-secondary">
          <span>Free website check</span>
        </a>
        <div class="wds-talk-direct">
          <span class="wds-talk-lead">Prefer to talk now?</span>
          <span class="wds-talk-action">Call or WhatsApp <a href="https://wa.me/919526157470" target="_blank" rel="noopener">+91&nbsp;95261&nbsp;57470</a></span>
        </div>
      </div>

      <!-- ============ HERO PROJECT DECK (DASHBOARDS & WEBSITES) ============ -->
      <div class="wds-hero-slider-wrap">
        <div class="wds-deck" id="wdsDeck" role="region" aria-roledescription="carousel" aria-label="Recent design work">

          <div class="wds-slider-viewport" id="wdsSliderViewport">
            <div class="wds-slider-track" id="wdsSliderTrack">
              <div class="wds-slide" data-slide="2" data-type="website" data-url="digibeat.in/portfolio/bmh-college-of-nursing" data-title="Baby Memorial College of Nursing" data-desc="Clean academic layout, course directories, campus life &amp; prospectus download flows">
              <div class="wds-slide__shot">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/bmh-college.webp'); ?>" alt="Baby Memorial College of Nursing Website Design" loading="eager" width="1200" height="675">
              </div>
            </div>
            <div class="wds-slide" data-slide="3" data-type="dashboard" data-url="digibeat.in/portfolio/nursing-admission-erp" data-title="Nursing College Admissions &amp; Student ERP" data-desc="End-to-end applicant management, merit rank generation &amp; payment verification system">
              <div class="wds-slide__shot">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/snims-nursing.webp'); ?>" alt="Nursing Admission and Student ERP Portal" loading="lazy" width="1200" height="675">
              </div>
            </div>
            <div class="wds-slide" data-slide="0" data-type="website" data-url="digibeat.in/portfolio/hulul-commercial-kitchens" data-title="Hulul Commercial Kitchens" data-desc="Modern B2B equipment catalogue, custom quote builder &amp; responsive UX">
              <div class="wds-slide__shot">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/hulul-tech.webp'); ?>" alt="Hulul Commercial Kitchens Website Design" loading="eager" width="1200" height="675">
              </div>
            </div>
            <div class="wds-slide" data-slide="1" data-type="dashboard" data-url="digibeat.in/portfolio/snims-doctor-portal" data-title="SNIMS Doctor Consultation &amp; OPD Dashboard" data-desc="Interactive outpatient scheduling, patient records &amp; clinical appointment UI">
              <div class="wds-slide__shot">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/snims-academy.webp'); ?>" alt="SNIMS Doctor OPD Consultation Dashboard UI" loading="eager" width="1200" height="675">
              </div>
            </div>
            
            
            <div class="wds-slide" data-slide="4" data-type="website" data-url="digibeat.in/portfolio/elite-mission-hospital" data-title="Elite Mission Multi-Speciality Hospital" data-desc="High-conversion healthcare design with quick doctor discovery &amp; appointment booking">
              <div class="wds-slide__shot">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/elite-mission-hosp.webp'); ?>" alt="Elite Mission Hospital Website Design" loading="lazy" width="1200" height="675">
              </div>
            </div>
            <div class="wds-slide" data-slide="5" data-type="dashboard" data-url="digibeat.in/portfolio/snims-careers-portal" data-title="SNIMS Careers &amp; Recruitment Management" data-desc="Candidate applicant tracking system with resume review &amp; department hiring pipelines">
              <div class="wds-slide__shot">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/harvay.webp'); ?>" alt="SNIMS Hospital Careers Recruitment Portal" loading="lazy" width="1200" height="675">
              </div>
            </div>
            <div class="wds-slide" data-slide="6" data-type="website" data-url="digibeat.in/portfolio/archibay-architecture" data-title="Archibay Luxury Architecture &amp; Interior Studio" data-desc="Minimalist editorial design showcasing residential projects and spatial architecture">
              <div class="wds-slide__shot">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/archibay.webp'); ?>" alt="Archibay Architecture Website Design" loading="lazy" width="1200" height="675">
              </div>
            </div>
            <div class="wds-slide" data-slide="7" data-type="dashboard" data-url="digibeat.in/portfolio/rcfi-operations-erp" data-title="RCFI Multi-Branch Management ERP" data-desc="Custom enterprise web application managing nationwide welfare and relief operations">
              <div class="wds-slide__shot">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/rcfi.webp'); ?>" alt="RCFI Operations ERP Dashboard UI" loading="lazy" width="1200" height="675">
              </div>
            </div>
            </div>
          </div>

          <div class="wds-deck__controls">
            <button type="button" class="wds-slider-arrow prev" id="wdsSliderPrev" aria-label="Previous project">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <div class="wds-deck__dots" id="wdsDeckDots"></div>
            <button type="button" class="wds-slider-arrow next" id="wdsSliderNext" aria-label="Next project">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
            </button>
          </div>

        </div>
      </div>

      <div class="wds-hero-highlights">
        <div class="wds-pill-card">
          <div class="wds-pill-icon blue">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
          </div>
          <div class="wds-pill-text">
            <strong>Wireframes Before Colours</strong>
            <span>Structure and task flows agreed early</span>
          </div>
        </div>

        <div class="wds-pill-card">
          <div class="wds-pill-icon teal">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg>
          </div>
          <div class="wds-pill-text">
            <strong>Mobile-First Execution</strong>
            <span>Designed for touch and small screens first</span>
          </div>
        </div>

        <div class="wds-pill-card">
          <div class="wds-pill-icon green">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          </div>
          <div class="wds-pill-text">
            <strong>Interactive Figma Reviews</strong>
            <span>Click and leave feedback directly on designs</span>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ============ WHAT WE DESIGN ============ -->
  <section class="wds-section">
    <div class="wds-wrap wds-wrap--wide">
      <div class="wds-section-head">
        <span class="wds-tag">Our Scope</span>
        <h2>What we design</h2>
        <p class="wds-section-lead">
          From full website transformations to complex web app interfaces and high-conversion landing pages.
        </p>
      </div>

      <div class="wds-offer-grid">
        
        <!-- 1. Website redesigns -->
        <div class="wds-offer-card">
          <div>
            <div class="wds-offer-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
            </div>
            <h3>Website redesigns</h3>
            <p>We keep what works on your current site and fix what doesn’t.</p>
          </div>
          <!-- <div>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="wds-inline-link">Request a redesign audit &rarr;</a>
          </div> -->
        </div>

        <!-- 2. New websites -->
        <div class="wds-offer-card">
          <div>
            <div class="wds-offer-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
            </div>
            <h3>New websites</h3>
            <p>From sitemap to final page designs, ready for development.</p>
          </div>
          <!-- <div>
            <a href="<?php echo esc_url(home_url('/services/website-development/')); ?>" class="wds-inline-link">See website development &rarr;</a>
          </div> -->
        </div>

        <!-- 3. Online store designs -->
        <div class="wds-offer-card">
          <div>
            <div class="wds-offer-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18M16 10a4 4 0 0 1-8 0"/></svg>
            </div>
            <h3>Online store designs</h3>
            <p>Product, category and checkout pages that make buying easy on a phone, built as <a href="<?php echo esc_url(home_url('/services/e-commerce/')); ?>" class="wds-inline-link">e-commerce websites</a>.</p>
          </div>
          <!-- <div>
            <a href="<?php echo esc_url(home_url('/services/e-commerce/')); ?>" class="wds-inline-link">Explore E-commerce &rarr;</a>
          </div> -->
        </div>

        <!-- 4. Web app and dashboard interfaces -->
        <div class="wds-offer-card">
          <div>
            <div class="wds-offer-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
            </div>
            <h3>Web app and dashboard interfaces</h3>
            <p>Screens for portals and internal tools we build as <a href="<?php echo esc_url(home_url('/services/custom-web-apps/')); ?>" class="wds-inline-link">custom web apps</a>.</p>
          </div>
          <!-- <div>
            <a href="<?php echo esc_url(home_url('/services/custom-web-apps/')); ?>" class="wds-inline-link">Custom web apps &rarr;</a>
          </div> -->
        </div>

        <!-- 5. Landing pages -->
        <div class="wds-offer-card">
          <div>
            <div class="wds-offer-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="12 8 8 12 12 16 12 8"/><line x1="16" y1="12" x2="8" y2="12"/></svg>
            </div>
            <h3>Landing pages</h3>
            <p>Single pages for campaigns, health camps or Google Ads.</p>
          </div>
          <!-- <div>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="wds-inline-link">Launch campaign page &rarr;</a>
          </div> -->
        </div>

        <!-- 6. Brand Guidelines & Assets -->
        <!-- <div class="wds-offer-card" style="background: linear-gradient(135deg, #F8FAFC 0%, #EEF2FF 100%);">
          <div>
            <div class="wds-offer-icon" style="background:#FFFFFF;">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>
            </div>
            <h3>Design systems &amp; tokens</h3>
            <p>Consistent typography, button styles, colour palettes and component libraries delivered straight into Figma.</p>
          </div>
          <div>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="wds-inline-link">Get your design system &rarr;</a>
          </div>
        </div> -->

      </div>
    </div>
  </section>

  <!-- ============ HOW WE DESIGN ============ -->
  <section class="wds-section alt wds-process-sec">
    <div class="wds-wrap wds-wrap--wide">
      <div class="wds-section-head">
        <span class="wds-tag">Our Design Process</span>
        <h2>How we design</h2>
        <p class="wds-section-lead">
          Our human-centred workflow combines visitor task analysis, iterative Figma prototyping, and thorough real-device validation.
        </p>
      </div>

      <div class="wds-process-list">
        
        <!-- 1 -->
        <div class="wds-process-step">
          <div class="wds-step-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="9" width="5" height="12"/>
              <rect x="8" y="3" width="8" height="18"/>
              <rect x="16" y="9" width="5" height="12"/>
              <path d="M12 17v4"/>
              <path d="M2 21h20"/>
            </svg>
          </div>
          <h3>We start with what visitors are trying to do</h3>
          <p>
            Before any visuals, we list the top tasks people come to your site for. For a hospital that’s finding a doctor and booking. For a school it’s admissions. The homepage and navigation are built around those tasks.
          </p>
          <div class="wds-step-line"></div>
        </div>

        <!-- 2 -->
        <div class="wds-process-step">
          <div class="wds-step-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="18" height="18" rx="2"/>
              <path d="M3 9h18"/>
              <path d="M9 21V9"/>
            </svg>
          </div>
          <h3>Wireframes before colours</h3>
          <p>
            We sketch page layouts in grey boxes first, so we agree on structure before arguing about colours.
          </p>
          <div class="wds-step-line"></div>
        </div>

        <!-- 3 -->
        <div class="wds-process-step">
          <div class="wds-step-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 4h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/>
              <circle cx="12" cy="11" r="2.5"/>
              <path d="M7 21h10"/>
              <path d="M12 18v3"/>
            </svg>
          </div>
          <h3>Designs in Figma you can comment on</h3>
          <p>
            You get a link, click on any part of the design and leave a comment. We usually go through two rounds of changes.
          </p>
          <div class="wds-step-line"></div>
        </div>

        <!-- 4 -->
        <div class="wds-process-step">
          <div class="wds-step-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="6" y="2" width="12" height="20" rx="2"/>
              <path d="M12 18h.01"/>
              <path d="M9 5h6"/>
            </svg>
          </div>
          <h3>Mobile first</h3>
          <p>
            Most of our clients’ visitors use phones, so we design the mobile layout first and scale up to desktop.
          </p>
          <div class="wds-step-line"></div>
        </div>

        <!-- 5 -->
        <div class="wds-process-step">
          <div class="wds-step-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/>
              <circle cx="12" cy="12" r="3"/>
              <path d="M12 2v3m0 14v3"/>
            </svg>
          </div>
          <h3>Built for everyone</h3>
          <p>
            Readable text sizes, strong colour contrast and buttons big enough to tap. This helps older patients and anyone reading on a small screen in bright sunlight.
          </p>
          <div class="wds-step-line"></div>
        </div>

        <!-- 6 -->
        <div class="wds-process-step">
          <div class="wds-step-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="3" width="20" height="14" rx="2"/>
              <path d="M8 21h8"/>
              <path d="M12 17v4"/>
              <path d="M7 10l3 3 7-7"/>
            </svg>
          </div>
          <h3>Handover and a final check</h3>
          <p>
            Our developers build from the approved designs. Before launch, the designer checks the live pages against the designs on real phones, so what you approved is what goes live.
          </p>
          <div class="wds-step-line"></div>
        </div>

      </div>
      <div class="wds-process-dots" id="wdsProcessDots" aria-hidden="true"></div>
    </div>
  </section>

  <!-- ============ FEATURED CASE STUDY: JAJINI ============ -->
  <section class="wds-section">
    <div class="wds-wrap wds-wrap--wide">
      <div class="wds-section-head">
        <span class="wds-tag">Featured Case Study</span>
        <h2>Our Website Design Case Studies</h2>
        <p class="wds-section-lead">
          How a calm, private site helps patients research breast surgery and book a consultation with confidence.
        </p>
      </div>

      <div class="wds-cs-card">

        <div class="wds-cs-content wds-cs-intro">
          <div class="wds-cs-client-tag">Healthcare &bull; London, UK</div>
          <h3>Ms Jajini Susan Varghese</h3>

          <p>
            Ms Jajini Susan Varghese is a Consultant Plastic and Oncoplastic Breast Surgeon in London. She is Clinical Lead for Breast Surgery Services at the Royal Free London NHS Trust and an Associate Professor at UCL.
          </p>
          <p>
            Women considering breast surgery read a lot before they book. We designed her site so everything they look for sits in one calm, private place: her training and memberships, a page for each procedure, before-and-after results, her 5.0 patient ratings, and her media features and research.
          </p>
        </div>

        <div class="wds-cs-media">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/case-studies/jajini.webp'); ?>" alt="Website design for Ms Jajini Susan Varghese, Consultant Plastic and Oncoplastic Breast Surgeon in London" loading="lazy" width="1200" height="800">
        </div>

        <div class="wds-cs-content wds-cs-details">
         <div>
          <span class="wds-cs-label">What we designed</span>
          <ul class="wds-cs-highlights">
            <li>An 18+ notice before any surgical images, so patients choose when to see them</li>
            <li>Pages for 10 procedures, and before-and-after galleries for 8 of them</li>
            <li>Patient reviews from Google, Doctify, Top Doctors and myhealthspecialist, plus features on FRANCE 24 and Malayala Manorama</li>
            <li>“Book a consultation” on every page, with all three London clinic addresses</li>
            <li>A custom WordPress theme her team can update</li>
          </ul>
         </div>

          <div class="wds-cs-actions">
            <a href="<?php echo esc_url($jajini_case_url); ?>" class="wds-btn-primary">
              <span>Read the case study</span>
            </a>
            <a href="https://jajini.com/" target="_blank" rel="noopener" class="wds-btn-secondary">
              <span>Visit live website</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </a>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- ============ WEB DESIGN QUESTIONS (FAQ) ============ -->
  <section class="wds-section alt">
    <div class="wds-wrap">
      <div class="wds-section-head" style="text-align: center; margin: 0 auto 48px;">
        <span class="wds-tag">FAQ</span>
        <h2>Web design questions</h2>
        <p class="wds-section-lead">
          Clear answers to common questions about design revisions, templates, costs, and project timelines.
        </p>
      </div>

      <div class="wds-faq-list">

        <!-- Q1 -->
        <div class="wds-faq-item is-open">
          <button class="wds-faq-trigger" type="button" aria-expanded="true">
            <span>Can you redesign only the look and keep our current website platform?</span>
            <span class="wds-faq-icon">+</span>
          </button>
          <div class="wds-faq-content">
            Often yes, especially on WordPress. Our <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="wds-inline-link">free website check</a> will show whether a new look is enough or a rebuild makes more sense.
          </div>
        </div>

        <!-- Q2 -->
        <div class="wds-faq-item">
          <button class="wds-faq-trigger" type="button" aria-expanded="false">
            <span>Do you use templates?</span>
            <span class="wds-faq-icon">+</span>
          </button>
          <div class="wds-faq-content">
            We design custom layouts for every client. We do reuse proven patterns, such as how a doctor directory or booking form works, because patients already know how to use them.
          </div>
        </div>

        <!-- Q3 -->
        <div class="wds-faq-item">
          <button class="wds-faq-trigger" type="button" aria-expanded="false">
            <span>How much does web design cost?</span>
            <span class="wds-faq-icon">+</span>
          </button>
          <div class="wds-faq-content">
            Design is included in our website packages, which start from ₹15,000. Design-only projects for an existing developer to build are quoted after a short call. <a href="<?php echo esc_url(home_url('/package/')); ?>" class="wds-inline-link">See packages and prices</a>.
          </div>
        </div>

        <!-- Q4 -->
        <div class="wds-faq-item">
          <button class="wds-faq-trigger" type="button" aria-expanded="false">
            <span>How long does the design stage take?</span>
            <span class="wds-faq-icon">+</span>
          </button>
          <div class="wds-faq-content">
            Usually 4 weeks for a clinic or business site, including two rounds of changes. Larger sites take longer, and we agree on the timeline before we start.
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ============ BOTTOM CTA ============ -->
  <section class="wds-wrap wds-bottom-cta-sec">
    <div class="wds-bottom-cta">
      <h2>Ready to make your next step obvious?</h2>
      <p class="cta-lead">
        Let's talk through your goals, your visitors, and what your next website should look like. We reply on WhatsApp or by phone with next steps.
      </p>

      <div class="wds-bottom-actions">
        <!-- Button: Talk to us about a redesign → /contact/ -->
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="wds-btn-primary">
          <span>Talk to us about a redesign</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="wds-btn-secondary">
          <span>Get a free website check</span>
        </a>
      </div>

      <div class="wds-cta-phone">
        <span class="wds-cta-phone__lead">Prefer to talk now?</span>
        <span class="wds-cta-phone__action">Call or WhatsApp <a href="https://wa.me/919526157470" target="_blank" rel="noopener">+91&nbsp;95261&nbsp;57470</a>.</span>
      </div>
    </div>
  </section>

</div>

<script>
// ===== Design refresh: scroll reveal + step dots on phones =====
(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function initReveal() {
    if (!('IntersectionObserver' in window) || reduce) return;
    var groups = ['.wds-section-head', '.wds-pill-card', '.wds-offer-card', '.wds-process-step', '.wds-cs-card', '.wds-faq-item', '.wds-bottom-cta'];
    var els = [];
    groups.forEach(function (sel) {
      document.querySelectorAll('.wds-page ' + sel).forEach(function (el, i) {
        el.classList.add('wds-rv');
        el.style.setProperty('--rv-d', Math.min(i, 5) * 80 + 'ms');
        els.push(el);
      });
    });
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
    els.forEach(function (el) { io.observe(el); });
  }

  // Phones: "How we design" swipes sideways; dots show where you are
  function initStepDots() {
    var list = document.querySelector('.wds-process-list');
    var dots = document.getElementById('wdsProcessDots');
    if (!list || !dots) return;
    var steps = list.querySelectorAll('.wds-process-step');
    steps.forEach(function (s) {
      var b = document.createElement('button');
      b.type = 'button'; b.tabIndex = -1;
      b.addEventListener('click', function () {
        list.scrollTo({ left: s.offsetLeft - list.offsetLeft - (list.clientWidth - s.offsetWidth) / 2, behavior: 'smooth' });
      });
      dots.appendChild(b);
    });
    var btns = dots.querySelectorAll('button');
    function update() {
      var mid = list.scrollLeft + list.clientWidth / 2, best = 0, bestD = Infinity;
      steps.forEach(function (s, i) {
        var d = Math.abs(s.offsetLeft - list.offsetLeft + s.offsetWidth / 2 - mid);
        if (d < bestD) { bestD = d; best = i; }
      });
      btns.forEach(function (b, i) { b.classList.toggle('is-on', i === best); });
    }
    list.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });
    update();
  }

  function start() { initReveal(); initStepDots(); }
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
      "name": "Can you redesign only the look and keep our current website platform?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Often yes, especially on WordPress. Our free website check will show whether a new look is enough or a rebuild makes more sense."
      }
    },
    {
      "@type": "Question",
      "name": "Do you use templates?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We design custom layouts for every client. We do reuse proven patterns, such as how a doctor directory or booking form works, because patients already know how to use them."
      }
    },
    {
      "@type": "Question",
      "name": "How much does web design cost?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Design is included in our website packages, which start from ₹15,000. Design-only projects for an existing developer to build are quoted after a short call. See packages and prices."
      }
    },
    {
      "@type": "Question",
      "name": "How long does the design stage take?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Usually 4 weeks for a clinic or business site, including two rounds of changes. Larger sites take longer, and we agree on the timeline before we start."
      }
    }
  ]
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // HERO SHOWCASE: image deck
  (function initHeroSlider() {
    var deck = document.getElementById('wdsDeck');
    var viewport = document.getElementById('wdsSliderViewport');
    var track = document.getElementById('wdsSliderTrack');
    if (!deck || !viewport || !track) return;

    var prevBtn = document.getElementById('wdsSliderPrev');
    var nextBtn = document.getElementById('wdsSliderNext');
    var dotsBox = document.getElementById('wdsDeckDots');
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var DURATION = 5000;
    deck.style.setProperty('--wds-dur', DURATION + 'ms');

    var slides = Array.from(track.querySelectorAll('.wds-slide'));
    var n = slides.length;
    var current = 0;
    var timer = null;
    var paused = false;

    // dots, one per image; the active one fills up until the next image
    slides.forEach(function (s, i) {
      var d = document.createElement('button');
      d.type = 'button';
      d.className = 'wds-deck__dot';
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

  // FAQ Accordion
  var faqTriggers = document.querySelectorAll('.wds-faq-trigger');
  faqTriggers.forEach(function(trigger) {
    trigger.addEventListener('click', function() {
      var item = this.closest('.wds-faq-item');
      var isOpen = item.classList.contains('is-open');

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