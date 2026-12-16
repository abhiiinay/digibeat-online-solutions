<?php
/**
 * Template Name: Services - Branding & Logo Design
 * Slug: branding
 * URL: /services/branding/
 *
 * Branding and logo design in Kozhikode for hospitals and businesses
 */
$pageTitle   = "Branding & Logo Design in Kozhikode for Hospitals and Businesses — Digibeat";
$pageDesc    = "Branding and logo design in Kozhikode for hospitals and businesses. Brand consulting, logos in English, Malayalam and Arabic, brand guidelines, collateral, and packaging.";
$active_page = 'services';

include get_template_directory() . '/header.php';

$tpl_uri = get_template_directory_uri();

/* Brands we've designed grouped by category tab */
$brand_tabs = array(
  'logo' => array(
    'label' => 'Logo',
    'cols'  => '2',
    'items' => array(
      array('jajini.webp', 'Logo', 'Jajini'),
      array('tc-wheels.webp', 'Logo', 'TC Wheels'),
    ),
  ),
  'billboard' => array(
    'label' => 'Billboard',
    'cols'  => '2-wide',
    'items' => array(
      array('edhini-billboard.webp', 'Billboard', 'Edhini Ayurveda'),
      array('cac-billboard.webp', 'Billboard', 'CAC'),
    ),
  ),
  'social-media' => array(
    'label' => 'Social Media Creative',
    'cols'  => '2',
    'items' => array(
      array('tree-socialmedia.jpg', 'Social Media Creative', 'Tree'),
      array('edhini-socialmedia.jpg', 'Social Media Creative', 'Edhini Ayurveda'),
    ),
  ),
  'brochure' => array(
    'label' => 'Brochure',
    'cols'  => '3',
    'items' => array(
      array('edhini-brochure.webp', 'Brochure', 'Edhini Ayurveda'),
      array('medugare-brochure.webp', 'Brochure', 'Meducare'),
      array('qualix-brochure.webp', 'Brochure', 'Qualix'),
    ),
  ),
);

/* Deliverables: [Deliverable, Formats] */
$deliverables = array(
  array('Final logo, with colour, black and white versions', 'AI, SVG, PDF, PNG'),
  array('Logo versions for app icons and social media profile pictures', 'PNG, SVG'),
  array('Brand guidelines', 'PDF'),
  array('Collateral designs', 'Print-ready PDF'),
  array('Font and colour details', 'In the guidelines, with links to buy or download any licensed fonts'),
);

/* FAQ: [Question, Answer] */
$faqs = array(
  array(
    'How much does logo design cost?',
    'Logo design starts from ₹5000, and a full brand identity with guidelines and collateral from ₹5000. The price depends on how many directions you want, the languages, and how much collateral you need. We send a fixed quote after a short call.'
  ),
  array(
    'How long does a logo take?',
    'Usually 1 week, including two rounds of changes. A full brand identity with guidelines and collateral takes about 3-4 weeks.'
  ),
  array(
    'Do I get the source files?',
    'Yes. You get AI, SVG, PDF and PNG files, and the full rights to the final logo once the project is paid for.'
  ),
  array(
    'Can you refresh our existing logo instead of starting again?',
    'Yes. If people already know your logo, a refresh often works better than a new one. We keep what people recognise, such as the colour or symbol, and fix what doesn’t work, like poor legibility on signboards.'
  ),
  array(
    'Can you design a logo in Malayalam or Arabic?',
    'Yes. Many Kerala hospitals and businesses use an English and a Malayalam version, and clients serving the Gulf often need an Arabic version too. We design them to work together.'
  ),
  array(
    'Will my logo be trademarked?',
    'We design original logos and use only properly licensed fonts. Trademark registration is a legal process with IP India, so we recommend a trademark attorney for it, and we can share the files they need.'
  ),
);
?>

<style>
  :root {
    --brd-bg: #FFFFFF;
    --brd-bg-soft: #F8FAFC;
    --brd-ink: #0B1324;
    --brd-body: #475569;
    --brd-muted: #64748B;
    --brd-primary: #4F46E5;
    --brd-primary-hover: #4338CA;
    --brd-primary-soft: #EEF2FF;
    --brd-primary-border: rgba(79, 70, 229, 0.18);
    --brd-health: #059669;
    --brd-health-soft: #ECFDF5;
    --brd-health-border: rgba(5, 150, 105, 0.18);
    --brd-line: #E2E8F0;
    --brd-card: #FFFFFF;
    --brd-shadow: 0 4px 20px rgba(11, 19, 36, 0.05);
    --brd-shadow-lg: 0 18px 40px -12px rgba(11, 19, 36, 0.09);
    --brd-radius: 20px;
    --brd-grad: linear-gradient(135deg, #4F46E5 0%, #2563EB 55%, #0EA5E9 100%);
  }

  .brd-page {
    background-color: var(--brd-bg);
    color: var(--brd-ink);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
    overflow-x: clip;
    line-height: 1.6;
  }
  .brd-page * { box-sizing: border-box; }

  .brd-wrap { max-width: 1240px; margin: 0 auto; padding: 0 24px; }

  .brd-sec { padding: 96px 0; position: relative; background-color: #FFFFFF; }
  .brd-sec.border-top { border-top: 1px solid var(--brd-line); }

  .brd-sec-head { max-width: 820px; margin: 0 auto 48px; text-align: center; }
  .brd-sec-head h2 {
    font-size: clamp(30px, 3.8vw, 44px);
    font-weight: 800;
    line-height: 1.15;
    color: var(--brd-ink);
    letter-spacing: -0.03em;
    margin: 0 0 16px;
  }
  .brd-page a:focus-visible, .brd-page button:focus-visible { outline: 3px solid rgba(79, 70, 229, .4); outline-offset: 3px; }

  .brd-rv { opacity: 0; transform: translateY(22px); transition: opacity .75s ease, transform .75s cubic-bezier(.2,.8,.2,1); transition-delay: calc(var(--i, 0) * 80ms); }
  .brd-rv.is-in { opacity: 1; transform: none; }

  /* =========================================================
     1. HERO SECTION (LEFT CONTENT, RIGHT IMAGE)
     ========================================================= */
  .brd-hero {
    position: relative;
    isolation: isolate;
    padding: 96px 0 92px;
    background: linear-gradient(180deg, #F5F7FF 0%, #FFFFFF 100%);
    border-bottom: 1px solid var(--brd-line);
    overflow: hidden;
  }
  .brd-hero .brd-wrap { max-width: 1360px; }
  .brd-hero-glow { position: absolute; z-index: -1; border-radius: 50%; filter: blur(80px); pointer-events: none; }
  .brd-hero-glow--a { width: 520px; height: 520px; left: -180px; top: -200px; background: rgba(99, 102, 241, .22); }
  .brd-hero-glow--b { width: 480px; height: 480px; right: -140px; bottom: -220px; background: rgba(14, 165, 233, .18); }

  .brd-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr);
    gap: 48px;
    align-items: center;
  }
  .brd-hero-content { min-width: 0; }
  .brd-hero h1 {
    font-size: clamp(34px, 4.4vw, 54px);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.035em;
    color: var(--brd-ink);
    margin: 0 0 24px;
  }
  .brd-hero-lead {
    font-size: clamp(16.5px, 1.45vw, 18.5px);
    line-height: 1.72;
    color: var(--brd-body);
    margin: 0 0 34px;
    max-width: 620px;
  }
  .brd-hero-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px 24px;
  }
  .brd-btn-primary {
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--brd-grad);
    color: #FFFFFF;
    padding: 16px 30px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: transform .24s ease, box-shadow .24s ease;
    box-shadow: 0 12px 28px -10px rgba(79, 70, 229, 0.55);
  }
  .brd-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 34px -10px rgba(79, 70, 229, 0.65);
    color: #FFFFFF;
  }
  .brd-btn-primary svg { transition: transform .2s ease; }
  .brd-btn-primary:hover svg { transform: translateX(3px); }

  .brd-hero-second {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 15.5px;
    font-weight: 600;
    color: var(--brd-ink);
    text-decoration: underline;
    text-underline-offset: 4px;
    transition: color .2s ease;
  }
  .brd-hero-second:hover { color: var(--brd-primary); }

  .brd-hero-visual { min-width: 0; width: 100%; }
  .brd-hero-img-frame {
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid var(--brd-line);
    box-shadow: 0 18px 44px -14px rgba(11, 19, 36, 0.12);
    background: #FFFFFF;
  }
  .brd-hero-img-frame img {
    width: 100%;
    height: auto;
    display: block;
    aspect-ratio: 4 / 3;
    object-fit: cover;
  }

  /* =========================================================
     2. BRANDING SERVICES (CARDS)
     ========================================================= */
  .brd-services-sec { background: #FFFFFF; }
  .brd-services-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
  }
  .brd-service-card {
    background: #FFFFFF;
    border: 1px solid var(--brd-line);
    border-radius: var(--brd-radius);
    padding: 32px 28px;
    box-shadow: var(--brd-shadow);
    display: flex;
    flex-direction: column;
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
  }
  .brd-service-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--brd-shadow-lg);
    border-color: var(--brd-primary-border);
  }
  .brd-service-card--wide {
    grid-column: span 1;
  }
  .brd-service-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: var(--brd-primary-soft);
    color: var(--brd-primary);
    border: 1px solid var(--brd-primary-border);
    display: grid;
    place-items: center;
    margin-bottom: 20px;
    flex-shrink: 0;
  }
  .brd-service-card h3 {
    font-size: 20px;
    font-weight: 700;
    color: var(--brd-ink);
    margin: 0 0 12px;
    letter-spacing: -0.015em;
  }
  .brd-service-card p {
    font-size: 15.5px;
    line-height: 1.68;
    color: var(--brd-body);
    margin: 0;
  }

  /* =========================================================
     3. BRANDING FOR HOSPITALS AND CLINICS
     ========================================================= */
  .brd-hospital-sec { background: var(--brd-bg-soft); }
  .brd-hospital-card {
    background: #FFFFFF;
    border: 1px solid var(--brd-line);
    border-radius: 24px;
    padding: 52px 48px;
    box-shadow: var(--brd-shadow);
    display: grid;
    grid-template-columns: minmax(0, 0.8fr) minmax(0, 1.2fr);
    gap: 44px;
    align-items: center;
    position: relative;
    overflow: hidden;
  }
  .brd-hospital-card::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 5px;
    background: linear-gradient(180deg, #059669, #3B82F6);
  }
  .brd-hospital-left h2 {
    font-size: clamp(28px, 3.2vw, 38px);
    font-weight: 800;
    line-height: 1.18;
    letter-spacing: -0.025em;
    color: var(--brd-ink);
    margin: 0;
  }
  .brd-hospital-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: var(--brd-health-soft);
    color: var(--brd-health);
    border: 1px solid var(--brd-health-border);
    display: grid;
    place-items: center;
    margin-bottom: 20px;
  }
  .brd-hospital-right p {
    font-size: 16.5px;
    line-height: 1.75;
    color: var(--brd-body);
    margin: 0;
  }

  /* =========================================================
     3.5 BRANDS WE'VE DESIGNED (LEFT TABS + RIGHT DESIGN CARDS)
     ========================================================= */
  .brd-brands-sec { background: #FFFFFF; }
  .brd-brands-layout {
    display: grid;
    grid-template-columns: 280px minmax(0, 1fr);
    gap: 36px;
    align-items: start;
  }
  .brd-tabs-bar {
    display: flex;
    flex-direction: column;
    gap: 10px;
    position: sticky;
    top: 96px;
  }
  .brd-tab-btn {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 20px;
    border-radius: 14px;
    background: var(--brd-bg-soft);
    border: 1px solid var(--brd-line);
    color: var(--brd-ink);
    font-family: inherit;
    font-size: 15.5px;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
    transition: all 0.22s ease;
  }
  .brd-tab-btn svg {
    flex-shrink: 0;
    opacity: 0.45;
    transition: transform 0.2s ease, opacity 0.2s ease;
  }
  .brd-tab-btn:hover {
    border-color: var(--brd-primary-border);
    color: var(--brd-primary);
    background: var(--brd-primary-soft);
  }
  .brd-tab-btn:hover svg {
    opacity: 0.85;
    transform: translateX(2px);
  }
  .brd-tab-btn.is-active {
    background: var(--brd-grad);
    border-color: transparent;
    color: #FFFFFF;
    box-shadow: 0 12px 24px -8px rgba(79, 70, 229, 0.5);
  }
  .brd-tab-btn.is-active svg {
    opacity: 1;
    transform: translateX(2px);
  }
  .brd-brands-panels {
    min-width: 0;
    width: 100%;
  }
  .brd-tab-panel {
    display: none;
    animation: brd-fade 0.35s ease;
  }
  .brd-tab-panel.is-active {
    display: block;
  }
  @keyframes brd-fade {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: none; }
  }
  .brd-tab-grid {
    display: grid;
    gap: 24px;
    width: 100%;
  }
  .brd-tab-grid--2,
  .brd-tab-grid--2-wide {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .brd-tab-grid--3 {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
  [data-panel="logo"] .brd-tab-grid {
    max-width: 560px;
    gap: 20px;
  }
  [data-panel="brochure"] .brd-tab-grid {
    align-items: start;
  }
  .brd-brand-item {
    display: flex;
    flex-direction: column;
    gap: 10px;
    cursor: pointer;
  }
  .brd-brand-card {
    position: relative;
    background: #FFFFFF;
    border: 1px solid var(--brd-line);
    border-radius: 18px;
    overflow: hidden;
    aspect-ratio: 1 / 1;
    box-shadow: 0 4px 16px rgba(11, 19, 36, 0.06);
    transition: transform .3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow .3s ease, border-color .3s ease;
  }
  .brd-tab-grid--2-wide .brd-brand-card {
    aspect-ratio: 16 / 10;
  }
  [data-panel="brochure"] .brd-brand-card {
    aspect-ratio: auto;
    height: auto;
  }
  .brd-brand-item:hover .brd-brand-card {
    transform: translateY(-5px);
    box-shadow: 0 16px 36px rgba(11, 19, 36, 0.16);
    border-color: var(--brd-primary-border);
  }
  .brd-brand-card img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    transition: transform .4s ease;
  }
  [data-panel="brochure"] .brd-brand-card img {
    width: 100%;
    height: auto;
    object-fit: contain;
  }
  .brd-brand-item:hover .brd-brand-card img { transform: scale(1.06); }
  .brd-brand-card--logo {
    background: #FFFFFF;
    aspect-ratio: 4 / 3;
  }
  .brd-brand-card--logo img {
    object-fit: contain;
    padding: 24px;
  }
  .brd-brand-overlay {
    position: absolute;
    inset: 0;
    background: rgba(11, 19, 36, 0.45);
    opacity: 0;
    transition: opacity 0.25s ease;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .brd-brand-item:hover .brd-brand-overlay {
    opacity: 1;
  }
  .brd-brand-zoom {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #FFFFFF;
    color: var(--brd-ink);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    transform: scale(0.85);
    transition: transform 0.25s ease;
  }
  .brd-brand-item:hover .brd-brand-zoom {
    transform: scale(1);
  }

  /* Lightbox Modal */
  .brd-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(11, 19, 36, 0.85);
    backdrop-filter: blur(6px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.25s ease;
  }
  .brd-modal.is-open {
    opacity: 1;
    pointer-events: auto;
  }
  .brd-modal-dialog {
    position: relative;
    max-width: min(920px, 100%);
    width: fit-content;
    background: transparent;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 28px 60px rgba(0, 0, 0, 0.45);
  }
  .brd-modal-dialog img {
    width: auto;
    max-width: 100%;
    max-height: 82vh;
    height: auto;
    display: block;
  }
  .brd-modal-close {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #FFFFFF;
    border: 1px solid var(--brd-line);
    color: var(--brd-ink);
    display: grid;
    place-items: center;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }

  /* =========================================================
     4. WHAT YOU GET IN LOGO DESIGN (DELIVERABLES TABLE)
     ========================================================= */
  .brd-deliverables-sec { background: #FFFFFF; }
  .brd-table-card {
    max-width: 980px;
    margin: 0 auto;
    background: #FFFFFF;
    border: 1px solid var(--brd-line);
    border-radius: 22px;
    overflow: hidden;
    box-shadow: var(--brd-shadow);
  }
  .brd-table-head {
    display: grid;
    grid-template-columns: 1.35fr 1fr;
    gap: 24px;
    padding: 18px 32px;
    background: var(--brd-ink);
    color: #FFFFFF;
    font-size: 13.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
  }
  .brd-table-row {
    display: grid;
    grid-template-columns: 1.35fr 1fr;
    gap: 24px;
    padding: 20px 32px;
    border-bottom: 1px solid var(--brd-line);
    align-items: center;
    transition: background .2s ease;
  }
  .brd-table-row:last-child { border-bottom: none; }
  .brd-table-row:hover { background: var(--brd-bg-soft); }
  .brd-deliv-name {
    font-size: 16px;
    font-weight: 600;
    color: var(--brd-ink);
    line-height: 1.5;
  }
  .brd-deliv-format {
    font-size: 15px;
    font-weight: 600;
    color: var(--brd-primary);
    line-height: 1.55;
  }

  /* =========================================================
     5. FAQ
     ========================================================= */
  .brd-faq-sec { background: #FFFFFF; }
  .brd-faq-list {
    max-width: 880px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }
  .brd-faq-item {
    background: #FFFFFF;
    border: 1px solid var(--brd-line);
    border-radius: 16px;
    overflow: hidden;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .brd-faq-item.is-open {
    border-color: var(--brd-primary-border);
    box-shadow: 0 10px 28px rgba(11, 19, 36, 0.06);
  }
  .brd-faq-trigger {
    width: 100%;
    padding: 20px 24px;
    background: transparent;
    border: none;
    cursor: pointer;
    text-align: left;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    font-family: inherit;
  }
  .brd-faq-question {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--brd-ink);
    line-height: 1.4;
    transition: color 0.2s ease;
  }
  .brd-faq-item.is-open .brd-faq-question { color: var(--brd-primary); }
  .brd-faq-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--brd-bg-soft);
    border: 1px solid var(--brd-line);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: var(--brd-ink);
    transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1), background 0.2s, border-color 0.2s;
  }
  .brd-faq-item.is-open .brd-faq-icon {
    transform: rotate(45deg);
    background: var(--brd-primary-soft);
    border-color: var(--brd-primary-border);
    color: var(--brd-primary);
  }
  .brd-faq-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.32s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .brd-faq-body {
    padding: 0 24px 22px;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--brd-body);
  }

  /* =========================================================
     6. CLOSING CTA
     ========================================================= */
  .brd-cta-sec { padding: 32px 0 110px; background: #FFFFFF; }
  .brd-cta-card {
    background: linear-gradient(135deg, #0B1324 0%, #111827 100%);
    border-radius: 28px;
    padding: 72px 48px;
    text-align: center;
    color: #FFFFFF;
    position: relative;
    overflow: hidden;
    box-shadow: 0 24px 60px -12px rgba(11, 19, 36, 0.25);
  }
  .brd-cta-card::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(79, 70, 229, 0.24) 0%, transparent 70%);
    pointer-events: none;
  }
  .brd-cta-card::after {
    content: "";
    position: absolute;
    bottom: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(14, 165, 233, 0.18) 0%, transparent 70%);
    pointer-events: none;
  }
  .brd-cta-content {
    position: relative;
    z-index: 2;
    max-width: 900px;
    margin: 0 auto;
  }
  .brd-cta-card h2 {
    font-size: clamp(28px, 3.6vw, 42px);
    font-weight: 800;
    line-height: 1.18;
    color: #FFFFFF;
    margin: 0 0 18px;
    letter-spacing: -0.025em;
  }
  .brd-cta-card p {
    font-size: clamp(16px, 1.5vw, 18.5px);
    line-height: 1.65;
    color: #CBD5E1;
    max-width: 680px;
    margin: 0 auto 34px;
  }
  .brd-btn-cta {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--brd-grad);
    color: #FFFFFF;
    padding: 16px 32px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: transform 0.24s ease, box-shadow 0.24s ease;
    box-shadow: 0 10px 24px rgba(79, 70, 229, 0.4);
  }
  .brd-btn-cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(79, 70, 229, 0.5);
    color: #FFFFFF;
  }

  /* =========================================================
     RESPONSIVE STYLES
     ========================================================= */
  @media (max-width: 1100px) {
    .brd-hero { padding: 76px 0 80px; }
    .brd-sec { padding: 80px 0; }
    .brd-hero-grid { gap: 40px; }
  }

  @media (max-width: 1024px) {
    .brd-hero-grid { grid-template-columns: minmax(0, 1fr); gap: 40px; }
    .brd-hero-content { text-align: center; }
    .brd-hero-lead { margin-left: auto; margin-right: auto; }
    .brd-hero-actions { justify-content: center; }
    .brd-hero-visual { max-width: 720px; margin: 0 auto; width: 100%; }

    .brd-services-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
    .brd-service-card:last-child { grid-column: 1 / -1; }

    .brd-hospital-card { grid-template-columns: minmax(0, 1fr); gap: 24px; padding: 36px 32px; }
    .brd-brands-layout { grid-template-columns: 240px minmax(0, 1fr); gap: 28px; }
    .brd-tab-grid--3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }

  @media (max-width: 900px) {
    .brd-brands-layout { grid-template-columns: minmax(0, 1fr); gap: 24px; }
    .brd-tabs-bar { position: static; }
  }

  @media (max-width: 768px) {
    .brd-wrap { padding: 0 20px; }
    .brd-sec { padding: 56px 0; }
    .brd-hero { padding: 48px 0 56px; }
    .brd-hero h1 { font-size: clamp(27px, 7.2vw, 38px); line-height: 1.15; margin-bottom: 16px; }
    .brd-hero-lead { font-size: 15px; line-height: 1.68; margin-bottom: 26px; }
    .brd-hero-actions { flex-direction: column; width: 100%; gap: 14px; }
    .brd-btn-primary { width: 100%; justify-content: center; padding: 15px 22px; font-size: 15.5px; }
    .brd-hero-second { font-size: 14.5px; }
    .brd-hero-img-frame { border-radius: 18px; }

    .brd-sec-head { margin-bottom: 32px; }
    .brd-sec-head h2 { font-size: clamp(24px, 6.2vw, 32px); margin-bottom: 12px; }

    .brd-services-grid { grid-template-columns: minmax(0, 1fr); gap: 16px; }
    .brd-service-card:last-child { grid-column: auto; }
    .brd-service-card { padding: 24px 20px; border-radius: 16px; }
    .brd-service-icon { width: 42px; height: 42px; margin-bottom: 16px; }
    .brd-service-card h3 { font-size: 18px; margin-bottom: 8px; }
    .brd-service-card p { font-size: 14.5px; }

    .brd-hospital-card { padding: 28px 22px 28px 26px; border-radius: 18px; gap: 18px; }
    .brd-hospital-icon { width: 44px; height: 44px; margin-bottom: 14px; }
    .brd-hospital-left h2 { font-size: clamp(22px, 5.8vw, 28px); }
    .brd-hospital-right p { font-size: 15px; line-height: 1.68; }

    .brd-tabs-bar { gap: 8px; }
    .brd-tab-btn { padding: 13px 16px; font-size: 14.5px; border-radius: 12px; }
    .brd-tab-grid--2,
    .brd-tab-grid--2-wide,
    .brd-tab-grid--3 { grid-template-columns: minmax(0, 1fr); gap: 16px; }
    [data-panel="logo"] .brd-tab-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); max-width: 100%; gap: 12px; }
    .brd-brand-card { border-radius: 14px; }
    .brd-brand-card--logo img { padding: 18px; }

    .brd-table-card { border-radius: 16px; }
    .brd-table-head { display: none; }
    .brd-table-row {
      grid-template-columns: minmax(0, 1fr);
      gap: 6px;
      padding: 18px 20px;
    }
    .brd-deliv-name { font-size: 15px; }
    .brd-deliv-format { font-size: 14px; }

    .brd-faq-list { gap: 10px; }
    .brd-faq-item { border-radius: 14px; }
    .brd-faq-trigger { padding: 15px 16px; gap: 12px; }
    .brd-faq-question { flex: 1; min-width: 0; font-size: 15px; line-height: 1.4; }
    .brd-faq-icon { width: 26px; height: 26px; min-width: 26px; }
    .brd-faq-body { padding: 0 16px 16px; font-size: 14px; line-height: 1.65; }

    .brd-cta-sec { padding: 24px 0 64px; }
    .brd-cta-card { padding: 40px 20px; border-radius: 20px; }
    .brd-cta-card h2 { font-size: clamp(22px, 6vw, 30px); margin-bottom: 12px; }
    .brd-cta-card p { font-size: 14.5px; line-height: 1.6; margin-bottom: 24px; }
    .brd-btn-cta { width: 100%; justify-content: center; padding: 14px 22px; font-size: 15px; }
  }

  @media (max-width: 480px) {
    .brd-wrap { padding: 0 16px; }
    .brd-sec { padding: 48px 0; }
    .brd-hero { padding: 40px 0 48px; }
    .brd-hero h1 { font-size: clamp(24px, 7.2vw, 31px); }
    .brd-hero-lead { font-size: 14.5px; line-height: 1.65; margin-bottom: 22px; }
    .brd-btn-primary { padding: 14px 18px; font-size: 14.5px; }
    .brd-hero-img-frame { border-radius: 14px; }
    .brd-table-row { padding: 16px; }
    .brd-faq-trigger { padding: 14px 14px; }
    .brd-faq-body { padding: 0 14px 15px; font-size: 13.8px; }
  }

  @media (prefers-reduced-motion: reduce) {
    .brd-page *, .brd-page *::before, .brd-page *::after { animation: none !important; transition: none !important; }
    .brd-rv { opacity: 1; transform: none; }
  }

  /* =========================================================
     DESIGN REFRESH (motion, depth and colour; content unchanged)
     ========================================================= */
  .brd-sec-head h2 { letter-spacing: -0.035em; }

  /* ---------- Hero ---------- */
  .brd-hero { padding: 104px 0 104px; }
  .brd-hero::before { /* slow-turning colour wheel far in the background */
    content: ""; position: absolute; z-index: -2; width: 900px; height: 900px; right: -320px; top: -360px; border-radius: 50%;
    background: conic-gradient(from 0deg, rgba(79,70,229,.10), rgba(236,72,153,.08), rgba(245,158,11,.08), rgba(14,165,233,.10), rgba(79,70,229,.10));
    filter: blur(40px);
    animation: brd-turn 30s linear infinite;
  }
  @keyframes brd-turn { to { transform: rotate(360deg); } }
  .brd-hero-glow--a { animation: brd-drift 16s ease-in-out infinite alternate; }
  .brd-hero-glow--b { animation: brd-drift 20s ease-in-out infinite alternate-reverse; }
  @keyframes brd-drift { to { transform: translate(70px, 50px) scale(1.12); } }

  .brd-hero h1 { font-size: clamp(36px, 4.6vw, 60px); line-height: 1.05; letter-spacing: -0.045em; }
  .brd-grad-text {
    background: linear-gradient(90deg, #4F46E5, #DB2777, #F59E0B, #0EA5E9, #4F46E5);
    background-size: 300% 100%;
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
    animation: brd-shine 9s linear infinite;
  }
  @keyframes brd-shine { to { background-position: -300% 0; } }
  .brd-btn-primary::after {
    content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: skewX(-20deg); transition: left .7s ease;
  }
  .brd-btn-primary:hover::after { left: 120%; }
  .brd-hero-second { text-decoration: none; padding: 12px 4px; position: relative; }
  .brd-hero-second::after {
    content: ""; position: absolute; left: 4px; right: 4px; bottom: 8px; height: 2px; border-radius: 2px;
    background: var(--brd-grad); transform-origin: left; transition: transform .3s ease;
  }
  .brd-hero-second:hover::after { transform: scaleX(.4); }

  .brd-hero-visual { position: relative; padding: 0; }
  .brd-hero-img-frame {
    position: relative; z-index: 1;
    border-radius: 26px; border: 0;
    box-shadow: 0 34px 70px -34px rgba(11, 19, 36, .45);
  }

  /* ---------- Branding services: bento (3 + 2) ---------- */
  .brd-services-sec {
    overflow: hidden; isolation: isolate;
    background: linear-gradient(180deg, #0B1324 0%, #0B1324 50%, #FFFFFF 50%);
  }
  .brd-services-sec::before { /* soft glow + dots on the blue half */
    content: ""; position: absolute; z-index: -1; left: 0; right: 0; top: 0; height: 50%;
    background:
      radial-gradient(circle at 12% 10%, rgba(79,70,229,.45), transparent 38%),
      radial-gradient(circle at 92% 85%, rgba(219,39,119,.28), transparent 40%),
      radial-gradient(circle at 70% 0%, rgba(14,165,233,.22), transparent 35%),
      radial-gradient(rgba(255,255,255,.07) 1px, transparent 1.2px) 0 0 / 26px 26px;
    animation: brd-breathe 12s ease-in-out infinite alternate;
  }
  .brd-services-sec .brd-sec-head h2 { color: #FFFFFF; }
  .brd-services-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 22px; counter-reset: brd-svc; }
  .brd-service-card { grid-column: span 2; position: relative; overflow: hidden; isolation: isolate; border-radius: 24px; padding: 34px 30px; border-color: transparent; box-shadow: 0 24px 50px -30px rgba(11, 19, 36, .45); }
  .brd-service-card:nth-child(4), .brd-service-card:nth-child(5) { grid-column: span 3; }
  .brd-service-card::before { /* colour line that grows on hover */
    content: ""; position: absolute; left: 0; top: 0; height: 4px; width: 0;
    background: var(--brd-grad); transition: width .45s ease;
  }
  .brd-service-card::after {
    counter-increment: brd-svc; content: counter(brd-svc, decimal-leading-zero);
    position: absolute; right: 24px; top: 20px;
    font-size: 52px; font-weight: 800; line-height: 1; letter-spacing: -0.05em;
    color: transparent; -webkit-text-stroke: 1.2px #E2E8F0;
    transition: -webkit-text-stroke-color .3s ease;
  }
  .brd-service-card:hover { transform: translateY(-6px); box-shadow: 0 30px 56px -30px rgba(79, 70, 229, .45); border-color: transparent; }
  .brd-service-card:hover::before { width: 100%; }
  .brd-service-card:hover::after { -webkit-text-stroke-color: #C7D2FE; }
  .brd-service-icon { width: 54px; height: 54px; border-radius: 16px; border: 0; background: #F1F5F9; color: #334155; transition: background .3s ease, color .3s ease, transform .3s ease; }
  .brd-service-card:hover .brd-service-icon { background: var(--brd-grad); color: #fff; transform: rotate(-8deg); }
  .brd-service-card h3 { font-size: 21px; padding-right: 60px; }

  /* ---------- Hospitals: dark card with glow ---------- */
  .brd-hospital-card {
    background: #0B1324; border: 0; isolation: isolate;
    padding: 60px 56px;
    box-shadow: 0 40px 80px -40px rgba(11, 19, 36, .55);
  }
  .brd-hospital-card::before { width: 100%; height: 100%; z-index: -1; background: radial-gradient(circle at 85% 0%, rgba(79,70,229,.45), transparent 50%), radial-gradient(circle at 0% 100%, rgba(5,150,105,.35), transparent 45%); }
  .brd-hospital-card::after {
    content: ""; position: absolute; z-index: -1; inset: 0;
    background-image: radial-gradient(rgba(255,255,255,.08) 1px, transparent 1.2px); background-size: 24px 24px;
    -webkit-mask-image: linear-gradient(90deg, transparent, #000); mask-image: linear-gradient(90deg, transparent, #000);
  }
  .brd-hospital-left h2 { color: #FFFFFF; font-size: clamp(28px, 3.4vw, 42px); }
  .brd-hospital-icon { width: 60px; height: 60px; border-radius: 18px; border: 0; background: linear-gradient(135deg, #059669, #34D399); color: #fff; box-shadow: 0 0 0 8px rgba(52, 211, 153, .12); animation: brd-beat 2.6s ease-in-out infinite; }
  @keyframes brd-beat { 50% { box-shadow: 0 0 0 14px rgba(52, 211, 153, 0); } }
  .brd-hospital-right p { color: rgba(255,255,255,.78); font-size: 17px; }

  /* ---------- Brands we've designed ---------- */
  .brd-brands-sec { background: #FFFFFF; }
  @keyframes brd-breathe { to { opacity: .6; transform: scale(1.08); } }

  .brd-tab-btn {
    position: relative; overflow: hidden;
    padding: 17px 20px; border-radius: 16px;
    background: #FFFFFF; border: 1px solid var(--brd-line);
    color: var(--brd-ink);
  }
  .brd-tab-btn:hover { background: var(--brd-primary-soft); border-color: var(--brd-primary-border); color: var(--brd-primary); }
  .brd-tab-btn.is-active { background: var(--brd-grad); color: #FFFFFF; border-color: transparent; box-shadow: 0 16px 30px -14px rgba(79, 70, 229, .6); }
  .brd-tab-btn::after { /* gradient edge on the active tab */
    content: ""; position: absolute; left: 0; top: 18%; bottom: 18%; width: 4px; border-radius: 0 4px 4px 0;
    background: #FFFFFF; transform: scaleY(0); transition: transform .3s ease;
  }
  .brd-tab-btn.is-active::after { transform: scaleY(1); }

  .brd-brand-card {
    border-radius: 20px; border: 1px solid var(--brd-line);
    box-shadow: 0 14px 34px -22px rgba(11, 19, 36, .35);
  }
  .brd-brand-card::after { /* light that follows the mouse */
    content: ""; position: absolute; inset: 0; pointer-events: none; opacity: 0; transition: opacity .3s ease;
    background: radial-gradient(240px circle at var(--mx, 50%) var(--my, 50%), rgba(255,255,255,.28), transparent 60%);
  }
  .brd-brand-item:hover .brd-brand-card::after { opacity: 1; }
  .brd-brand-item:hover .brd-brand-card {
    transform: translateY(-8px);
    border-color: var(--brd-primary-border);
    box-shadow: 0 30px 56px -26px rgba(79, 70, 229, .45);
  }
  .brd-brand-overlay { background: linear-gradient(160deg, rgba(79,70,229,.45), rgba(11,19,36,.55)); }
  .brd-tab-panel.is-active .brd-brand-item { animation: brd-card-in .55s cubic-bezier(.2,.8,.2,1) both; }
  .brd-tab-panel.is-active .brd-brand-item:nth-child(2) { animation-delay: .08s; }
  .brd-tab-panel.is-active .brd-brand-item:nth-child(3) { animation-delay: .16s; }
  @keyframes brd-card-in { from { opacity: 0; transform: translateY(18px) scale(.97); } }
  .brd-modal-dialog { transform: scale(.94); transition: transform .3s cubic-bezier(.2,.8,.2,1); }
  .brd-modal.is-open .brd-modal-dialog { transform: none; }

  /* ---------- Deliverables ---------- */
  .brd-table-card { border-radius: 26px; box-shadow: 0 30px 60px -36px rgba(11, 19, 36, .35); }
  .brd-table-head { background: linear-gradient(90deg, #0B1324, #1E1B4B); padding: 20px 32px; }
  .brd-table-row { padding: 20px 32px; }
  .brd-deliv-name { display: flex; align-items: center; gap: 14px; }
  .brd-deliv-name::before {
    content: ""; flex-shrink: 0; width: 26px; height: 26px; border-radius: 50%;
    background: var(--brd-primary-soft) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%234F46E5' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E") center/13px no-repeat;
    transition: background-color .25s ease, transform .25s ease;
  }
  .brd-table-row:hover .brd-deliv-name::before { background-color: #C7D2FE; transform: scale(1.1); }
  .brd-deliv-format { display: flex; flex-wrap: wrap; gap: 6px; }
  .brd-fmt {
    display: inline-flex; align-items: center;
    padding: 4px 11px; border-radius: 8px;
    background: var(--brd-primary-soft); border: 1px solid var(--brd-primary-border);
    font-size: 13px; font-weight: 700; letter-spacing: .02em; color: var(--brd-primary);
    transition: transform .2s ease, background .2s ease, color .2s ease;
  }
  .brd-table-row:hover .brd-fmt { background: var(--brd-primary); color: #fff; }
  .brd-fmt-text { font-size: 15px; font-weight: 600; color: var(--brd-primary); line-height: 1.55; }

  /* ---------- FAQ ---------- */
  .brd-faq-sec { background: var(--brd-bg-soft); }
  .brd-faq-item { border-radius: 18px; transition: border-color .25s ease, box-shadow .25s ease; }
  .brd-faq-item:hover { border-color: #CBD5E1; }
  .brd-faq-item.is-open { box-shadow: 0 20px 44px -26px rgba(79, 70, 229, .4); }
  .brd-faq-item.is-open .brd-faq-icon { background: var(--brd-grad); border-color: transparent; color: #fff; }

  /* ---------- CTA ---------- */
  .brd-cta-sec { background: var(--brd-bg-soft); padding-top: 0; }
  .brd-cta-card { isolation: isolate; }
  .brd-cta-card::before { animation: brd-drift 14s ease-in-out infinite alternate; }
  .brd-cta-card::after { animation: brd-drift 18s ease-in-out infinite alternate-reverse; }
  .brd-cta-card h2 .brd-grad-text { background: linear-gradient(90deg, #A5B4FC, #F9A8D4, #FCD34D, #7DD3FC, #A5B4FC); background-size: 300% 100%; -webkit-background-clip: text; background-clip: text; }
  .brd-btn-cta { position: relative; animation: brd-pulse 2.8s ease-in-out infinite; }
  @keyframes brd-pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(129, 140, 248, .5); } 50% { box-shadow: 0 0 0 12px rgba(129, 140, 248, 0); } }

  /* ---------- responsive ---------- */
  @media (max-width: 1024px) {
    .brd-services-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .brd-service-card, .brd-service-card:nth-child(4) { grid-column: span 1; }
    .brd-service-card:nth-child(5) { grid-column: 1 / -1; }
    .brd-hero-visual { max-width: 640px; }
    .brd-hospital-card { padding: 40px 34px; }
  }
  @media (max-width: 768px) {
    .brd-hero { padding: 48px 0 60px; }
    .brd-services-grid { grid-template-columns: minmax(0, 1fr); }
    .brd-services-sec { background: linear-gradient(180deg, #0B1324 0%, #0B1324 24%, #FFFFFF 24%); }
    .brd-services-sec::before { height: 24%; }
    .brd-service-card, .brd-service-card:nth-child(4), .brd-service-card:nth-child(5) { grid-column: auto; }
    .brd-service-card { padding: 20px 18px; display: grid; grid-template-columns: 44px minmax(0, 1fr); column-gap: 14px; align-items: center; }
    .brd-service-icon { width: 44px; height: 44px; margin: 0; border-radius: 13px; }
    .brd-service-card h3 { margin: 0; padding-right: 44px; }
    .brd-service-card p { grid-column: 1 / -1; margin-top: 12px; }
    .brd-tab-btn.is-active { box-shadow: none; }
    .brd-service-card::after { font-size: 32px; right: 16px; top: 18px; }
    .brd-service-card h3 { font-size: 18px; }
    .brd-service-card:hover { transform: none; }
    .brd-hospital-card { padding: 30px 22px; }
    .brd-hospital-icon { width: 48px; height: 48px; border-radius: 14px; }
    .brd-hospital-right p { font-size: 15px; }
    /* tabs become a sideways-scrolling row */
    .brd-tabs-bar { flex-direction: row; overflow-x: auto; gap: 8px; margin: 0 -20px; padding: 2px 20px 6px; scrollbar-width: none; }
    .brd-tabs-bar::-webkit-scrollbar { display: none; }
    .brd-tab-btn { width: auto; flex-shrink: 0; padding: 10px 18px; border-radius: 999px; white-space: nowrap; }
    .brd-tab-btn::after { display: none; }
    .brd-tab-btn > svg { display: none; }
    .brd-table-row { padding: 16px 18px; }
    .brd-deliv-format { padding-left: 40px; }
    .brd-brand-item:hover .brd-brand-card { transform: none; }
    /* billboard, social and brochure designs swipe sideways instead of stacking */
    .brd-tab-panel:not([data-panel="logo"]) .brd-tab-grid {
      display: flex; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory; width: auto;
      margin: 0 -20px; padding: 4px 20px 10px; scrollbar-width: none;
    }
    .brd-tab-panel:not([data-panel="logo"]) .brd-tab-grid::-webkit-scrollbar { display: none; }
    .brd-tab-panel:not([data-panel="logo"]) .brd-brand-item { flex: 0 0 80%; scroll-snap-align: center; }
    [data-panel="brochure"] .brd-brand-item { flex-basis: 68% !important; }
  }
  @media (max-width: 480px) {
    .brd-tabs-bar { margin: 0 -16px; padding-left: 16px; padding-right: 16px; }
    .brd-tab-panel:not([data-panel="logo"]) .brd-tab-grid { margin: 0 -16px; padding-left: 16px; padding-right: 16px; }
  }
</style>

<div class="brd-page">

  <!-- =========================================================
       1. HERO SECTION (LEFT CONTENT, RIGHT IMAGE)
       ========================================================= -->
  <section class="brd-hero">
    <span class="brd-hero-glow brd-hero-glow--a" aria-hidden="true"></span>
    <span class="brd-hero-glow brd-hero-glow--b" aria-hidden="true"></span>
    <div class="brd-wrap">
      <div class="brd-hero-grid">
        <div class="brd-hero-content">
          <h1 class="brd-rv"><span class="brd-grad-text">Branding and logo design</span> in Kozhikode for hospitals and businesses</h1>

          <p class="brd-hero-lead brd-rv" style="--i:1">
            A logo is the smallest piece of a brand, and the one people ask for first. We design logos, and we also help with the decisions around them: what you stand for, how you describe yourself, and how everything from signboards to Instagram posts should look. Digibeat’s design team works from Kozhikode for clients across Kerala and the Gulf.
          </p>

          <div class="brd-hero-actions brd-rv" style="--i:2">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="brd-btn-primary">
              <span>Talk to us about your brand</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>

            <a href="#brands-designed" class="brd-hero-second">
              <span>See brands we’ve designed &darr;</span>
            </a>
          </div>
        </div>

        <div class="brd-hero-visual brd-rv" style="--i:2">
          <div class="brd-hero-img-frame">
            <img src="<?php echo esc_url($tpl_uri . '/assets/images/jajini-logo.webp'); ?>" alt="Branding and logo design in Kozhikode for hospitals and businesses" width="1200" height="900">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       2. BRANDING SERVICES (CARDS)
       ========================================================= -->
  <section class="brd-sec brd-services-sec" id="branding-services">
    <div class="brd-wrap">
      <div class="brd-sec-head brd-rv">
        <h2>Branding services</h2>
      </div>

      <div class="brd-services-grid">
        <!-- 1. Brand consulting -->
        <div class="brd-service-card brd-rv" style="--i:0">
          <div class="brd-service-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
          </div>
          <h3>Brand consulting</h3>
          <p>
            A short workshop to agree on who you serve, what makes you different and how you want to sound.
          </p>
        </div>

        <!-- 2. Logo design -->
        <div class="brd-service-card brd-rv" style="--i:1">
          <div class="brd-service-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>
          </div>
          <h3>Logo design</h3>
          <p>
            Two or three directions, refined into a final logo with versions for print, web, signboards and app icons, plus Malayalam or Arabic versions where you need them.
          </p>
        </div>

        <!-- 3. Brand guidelines -->
        <div class="brd-service-card brd-rv" style="--i:2">
          <div class="brd-service-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          </div>
          <h3>Brand guidelines</h3>
          <p>
            Colours, fonts, logo use and examples, in a PDF your printers and staff can follow.
          </p>
        </div>

        <!-- 4. Collateral -->
        <div class="brd-service-card brd-rv" style="--i:3">
          <div class="brd-service-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="9" x2="17" y2="9"/><line x1="7" y1="13" x2="14" y2="13"/></svg>
          </div>
          <h3>Collateral</h3>
          <p>
            Visiting cards, letterheads, brochures, prescription pads, signage and social media templates.
          </p>
        </div>

        <!-- 5. Product and packaging design -->
        <div class="brd-service-card brd-rv" style="--i:4">
          <div class="brd-service-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
          </div>
          <h3>Product and packaging design</h3>
          <p>
            We design labels, boxes and pouches for food, spice and wellness products, with print-ready files for print ready.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       3. BRANDING FOR HOSPITALS AND CLINICS
       ========================================================= -->
  <section class="brd-sec brd-hospital-sec border-top">
    <div class="brd-wrap">
      <div class="brd-hospital-card brd-rv">
        <div class="brd-hospital-left">
          <div class="brd-hospital-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>
          </div>
          <h2>Branding for hospitals and clinics</h2>
        </div>

        <div class="brd-hospital-right">
          <p>
            Hospitals and clinics need a look that feels calm and trustworthy, and works in many places at once: signboards, direction signs, ID cards, wristbands, report covers, prescription pads and the website. We design with all of those in mind, test the logo at the size of a wristband and a building sign, and choose colours that print the same on a report cover as they look on screen.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       3.5 BRANDS WE'VE DESIGNED (TABBED DESIGN SHOWCASE)
       ========================================================= -->
  <section class="brd-sec brd-brands-sec border-top" id="brands-designed">
    <div class="brd-wrap">
      <div class="brd-sec-head brd-rv">
        <h2>Brands we’ve designed</h2>
      </div>

      <div class="brd-brands-layout brd-rv">
        <div class="brd-tabs-bar" role="tablist" aria-label="Brand design categories">
          <?php $first_tab = true; foreach ($brand_tabs as $tab_key => $tab) : ?>
            <button type="button"
                    class="brd-tab-btn<?php echo $first_tab ? ' is-active' : ''; ?>"
                    role="tab"
                    aria-selected="<?php echo $first_tab ? 'true' : 'false'; ?>"
                    data-tab="<?php echo esc_attr($tab_key); ?>">
              <span><?php echo esc_html($tab['label']); ?></span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
          <?php $first_tab = false; endforeach; ?>
        </div>

        <div class="brd-brands-panels">
          <?php $first_panel = true; foreach ($brand_tabs as $tab_key => $tab) : ?>
            <div class="brd-tab-panel<?php echo $first_panel ? ' is-active' : ''; ?>" role="tabpanel" data-panel="<?php echo esc_attr($tab_key); ?>">
              <div class="brd-tab-grid brd-tab-grid--<?php echo esc_attr($tab['cols']); ?>">
                <?php foreach ($tab['items'] as $item) : $is_logo = ($tab_key === 'logo'); ?>
                  <div class="brd-brand-item" data-src="<?php echo esc_url($tpl_uri . '/assets/branding/' . $item[0]); ?>">
                    <div class="brd-brand-card<?php echo $is_logo ? ' brd-brand-card--logo' : ''; ?>">
                      <img src="<?php echo esc_url($tpl_uri . '/assets/branding/' . $item[0]); ?>" alt="<?php echo esc_attr($item[2]); ?>" loading="lazy" width="600" height="600">
                      <div class="brd-brand-overlay">
                        <span class="brd-brand-zoom">
                          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                        </span>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php $first_panel = false; endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Lightbox Modal -->
  <div class="brd-modal" id="brdModal" aria-hidden="true">
    <div class="brd-modal-dialog">
      <button type="button" class="brd-modal-close" id="brdModalClose" aria-label="Close preview">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M18 6L6 18M6 6l12 12"/></svg>
      </button>
      <img src="" alt="Brand design preview" id="brdModalImg">
    </div>
  </div>

  <!-- =========================================================
       4. WHAT YOU GET IN LOGO DESIGN
       ========================================================= -->
  <section class="brd-sec brd-deliverables-sec border-top">
    <div class="brd-wrap">
      <div class="brd-sec-head brd-rv">
        <h2>What you get in Logo Design</h2>
      </div>

      <div class="brd-table-card brd-rv">
        <div class="brd-table-head">
          <div>Deliverable</div>
          <div>Formats</div>
        </div>
        <?php foreach ($deliverables as $row) : ?>
          <div class="brd-table-row">
            <div class="brd-deliv-name"><?php echo esc_html($row[0]); ?></div>
            <div class="brd-deliv-format">
              <?php if (strlen($row[1]) <= 24) : ?>
                <?php foreach (explode(', ', $row[1]) as $fmt) : ?><span class="brd-fmt"><?php echo esc_html($fmt); ?></span><?php endforeach; ?>
              <?php else : ?>
                <span class="brd-fmt-text"><?php echo esc_html($row[1]); ?></span>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- =========================================================
       5. FAQ
       ========================================================= -->
  <section class="brd-sec brd-faq-sec border-top">
    <div class="brd-wrap">
      <div class="brd-sec-head brd-rv">
        <h2>FAQ</h2>
      </div>

      <div class="brd-faq-list" id="brdFaqList">
        <?php foreach ($faqs as $i => $faq) : $is_first = ($i === 0); ?>
          <div class="brd-faq-item<?php echo $is_first ? ' is-open' : ''; ?>">
            <button type="button" class="brd-faq-trigger" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>">
              <span class="brd-faq-question"><?php echo esc_html($faq[0]); ?></span>
              <span class="brd-faq-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
              </span>
            </button>
            <div class="brd-faq-content"<?php echo $is_first ? ' style="max-height: none;"' : ''; ?>>
              <div class="brd-faq-body">
                <?php echo esc_html($faq[1]); ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- =========================================================
       6. CLOSING CTA
       ========================================================= -->
  <section class="brd-sec brd-cta-sec">
    <div class="brd-wrap">
      <div class="brd-cta-card brd-rv">
        <div class="brd-cta-content">
          <h2>Starting <span class="brd-grad-text">a new brand</span>, or refreshing an old one?</h2>
          <p>
            Tell us about your business and where the brand needs to appear. We’ll suggest what you need and send a fixed quote.
          </p>
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="brd-btn-cta">
            <span>Talk to us about your brand</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>
    </div>
  </section>

</div>

<script>
  (function () {
    function initFaq() {
      var list = document.querySelector('#brdFaqList');
      if (!list) return;
      var items = list.querySelectorAll('.brd-faq-item');
      if (!items.length) return;

      items.forEach(function (item) {
        var trigger = item.querySelector('.brd-faq-trigger');
        var content = item.querySelector('.brd-faq-content');
        if (!trigger || !content) return;

        trigger.addEventListener('click', function () {
          var isOpen = item.classList.contains('is-open');

          items.forEach(function (sib) {
            if (sib !== item && sib.classList.contains('is-open')) {
              var sibContent = sib.querySelector('.brd-faq-content');
              var sibTrigger = sib.querySelector('.brd-faq-trigger');
              if (sibContent) {
                sibContent.style.maxHeight = sibContent.scrollHeight + 'px';
                sibContent.offsetHeight;
                sib.classList.remove('is-open');
                if (sibTrigger) sibTrigger.setAttribute('aria-expanded', 'false');
                requestAnimationFrame(function () {
                  sibContent.style.maxHeight = '0px';
                });
              }
            }
          });

          if (isOpen) {
            content.style.maxHeight = content.scrollHeight + 'px';
            content.offsetHeight;
            item.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            requestAnimationFrame(function () {
              content.style.maxHeight = '0px';
            });
          } else {
            item.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            content.style.maxHeight = content.scrollHeight + 'px';
            var onEnd = function () {
              if (item.classList.contains('is-open')) {
                content.style.maxHeight = 'none';
              }
              content.removeEventListener('transitionend', onEnd);
            };
            content.addEventListener('transitionend', onEnd);
          }
        });
      });
    }

    function initReveal() {
      var els = document.querySelectorAll('.brd-page .brd-rv');
      document.querySelectorAll('.brd-hero .brd-rv').forEach(function (el) {
        el.classList.add('is-in');
      });
      if (!('IntersectionObserver' in window)) {
        els.forEach(function (el) { el.classList.add('is-in'); });
        return;
      }
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
        });
      }, { threshold: 0.04, rootMargin: '0px 0px -10px 0px' });
      els.forEach(function (el) {
        if (!el.classList.contains('is-in')) {
          io.observe(el);
        }
      });
    }

    function initBrandTabs() {
      var btns = document.querySelectorAll('.brd-tab-btn');
      var panels = document.querySelectorAll('.brd-tab-panel');
      if (!btns.length || !panels.length) return;

      btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var key = this.getAttribute('data-tab');
          btns.forEach(function (b) {
            b.classList.remove('is-active');
            b.setAttribute('aria-selected', 'false');
          });
          this.classList.add('is-active');
          this.setAttribute('aria-selected', 'true');

          panels.forEach(function (p) {
            if (p.getAttribute('data-panel') === key) {
              p.classList.add('is-active');
            } else {
              p.classList.remove('is-active');
            }
          });
        });
      });

      var modal = document.getElementById('brdModal');
      var modalImg = document.getElementById('brdModalImg');
      var closeBtn = document.getElementById('brdModalClose');
      var cards = document.querySelectorAll('.brd-brand-item[data-src]');

      if (modal && modalImg && cards.length) {
        function closeModal() {
          modal.classList.remove('is-open');
          modal.setAttribute('aria-hidden', 'true');
          modalImg.src = '';
          document.body.style.overflow = '';
        }

        cards.forEach(function (card) {
          card.addEventListener('click', function () {
            var src = this.getAttribute('data-src');
            if (src) {
              modalImg.src = src;
              modal.classList.add('is-open');
              modal.setAttribute('aria-hidden', 'false');
              document.body.style.overflow = 'hidden';
            }
          });
        });

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function (e) {
          if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
        });
      }
    }

    // Light that follows the mouse over each design card
    function initSpotlight() {
      document.querySelectorAll('.brd-brand-card').forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
          var r = card.getBoundingClientRect();
          card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
          card.style.setProperty('--my', (e.clientY - r.top) + 'px');
        });
      });
    }

    function initAll() {
      initSpotlight();
      initFaq();
      initBrandTabs();
      initReveal();
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initAll);
    } else {
      initAll();
    }
  })();
</script>

<?php include get_template_directory() . '/footer.php'; ?>