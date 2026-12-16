<?php

/**
 * pricing.php
 * "Pricing" page — v1.
 *
 * Three pricing cards (Essential / Professional / Enterprise), plus
 * "included in every plan", "what changes the price", FAQ and a CTA.
 * Visual style matches the "What it costs" block and case-studies.php
 * (Inter headings, #3d5afe accent, soft white cards).
 *
 * TO EDIT PRICES OR FEATURES: change the $plans array just below.
 * The cards are generated from it, so nothing else needs touching.
 * NOTE: the Professional and Enterprise prices are placeholders —
 * set them to your real figures before publishing.
 */

$active_page = 'pricing';

$contact_url = home_url('/contact/');
$check_url   = home_url('/contact/?enquiry=free-website-check');
$package_url = home_url('/hospital-website-package/');

$plans = array(
  array(
    'name'     => 'Essential',
    'audience' => 'Clinics & small hospitals',
    'prefix'   => 'Starts at',
    'price'    => '₹35,000',
    'note'     => 'For up to 5 departments & 15 doctors',
    'featured' => false,
    'intro'    => '',
    'features' => array(
      'Up to 15 pages',
      'Doctor profiles with photos & timings',
      'Department & specialty pages',
      'Appointment request form (email + WhatsApp)',
      'Mobile-first, fast-loading design',
      'On-page SEO & Google Maps setup',
      'Staff admin panel & training',
    ),
    'cta_label' => 'Get started',
    'cta_url'   => $contact_url . '?plan=essential',
  ),
  array(
    'name'     => 'Professional',
    'audience' => 'Multi-specialty hospitals',
    'prefix'   => 'Starts at',
    'price'    => '₹65,000',
    'note'     => 'For up to 15 departments & 60 doctors',
    'featured' => true,
    'intro'    => 'Everything in Essential, plus:',
    'features' => array(
      'Doctor directory with search & filter',
      'Department-level SEO architecture',
      'Mobile-first appointment request workflow',
      'Two language versions',
      'Health packages & check-up pages',
      'News, events & health blog',
      'Analytics & Search Console setup',
      '3 months of priority support',
    ),
    'cta_label' => 'Choose Professional',
    'cta_url'   => $contact_url . '?plan=professional',
  ),
  array(
    'name'     => 'Enterprise',
    'audience' => 'Hospital groups & medical colleges',
    'prefix'   => 'Starts at',
    'price'    => '₹1,20,000',
    'note'     => 'Unlimited departments, doctors & branches',
    'featured' => false,
    'intro'    => 'Everything in Professional, plus:',
    'features' => array(
      'HIS / HMS & third-party API integration',
      'Online booking with live slot availability',
      'Patient portal & report downloads',
      'Multi-branch / multi-location setup',
      'Three or more language versions',
      'Security hardening & uptime monitoring',
      'Dedicated project manager & SLA',
    ),
    'cta_label' => 'Request fixed quote',
    'cta_url'   => $contact_url . '?plan=enterprise',
  ),
);

$included = array(
  array('title' => 'SSL & secure hosting setup', 'icon' => 'shield'),
  array('title' => 'Speed & Core Web Vitals tuning', 'icon' => 'bolt'),
  array('title' => 'Responsive on every device', 'icon' => 'phone'),
  array('title' => 'Handover, training & docs', 'icon' => 'book'),
);

$factors = array(
  array(
    'title' => 'Departments & doctors',
    'text'  => 'Each department gets its own SEO-ready page, and every doctor needs a profile, so size is the biggest driver.',
  ),
  array(
    'title' => 'Language versions',
    'text'  => 'Malayalam, Arabic, Hindi or any other version adds translation-ready layouts and separate SEO for each language.',
  ),
  array(
    'title' => 'Software integration',
    'text'  => 'Connecting to your HIS / HMS, lab reports or booking system depends on the APIs your vendor provides.',
  ),
  array(
    'title' => 'Content & photography',
    'text'  => 'We can work with the content you have, or write copy and arrange a shoot of your facility and doctors.',
  ),
);

$faqs = array(
  array(
    'q' => 'Is this a one-time payment?',
    'a' => 'Yes. The website build is a one-time fee. Domain, hosting and an optional annual maintenance plan are billed separately, and we will give you those figures in the quote.',
  ),
  array(
    'q' => 'Why does the price say "starts at"?',
    'a' => 'Every hospital is different. After a free website check we send a fixed quote based on your departments, doctors, languages and integrations, so there are no surprises later.',
  ),
  array(
    'q' => 'How long does a hospital website take?',
    'a' => 'Essential sites usually go live in 3–4 weeks, Professional in 5–7 weeks, and Enterprise timelines depend on the integrations involved.',
  ),
  array(
    'q' => 'Can we update the website ourselves?',
    'a' => 'Yes. Every plan includes a staff admin panel and training, so your team can add doctors, update timings and publish news without calling us.',
  ),
  array(
    'q' => 'Can we move up a plan later?',
    'a' => 'Absolutely. Sites are built to grow, so adding departments, a language or an integration later only costs the difference in work.',
  ),
);

function pr_icon($name) {
  $icons = array(
    'check'  => '<path d="M20 6 9 17l-5-5"/>',
    'arrow'  => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
    'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
    'bolt'   => '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/>',
    'phone'  => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
    'book'   => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
    'star'   => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
    'plus'   => '<path d="M12 5v14"/><path d="M5 12h14"/>',
  );
  $paths = isset($icons[$name]) ? $icons[$name] : '';
  return '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths . '</svg>';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pricing — Digibeat</title>
<meta name="description" content="Transparent pricing for hospital and clinic websites. Plans start from ₹35,000 with doctor directories, department SEO and appointment workflows.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; }

  :root {
    --pr-bg: #ffffff;
    --pr-card: #ffffff;
    --pr-panel: #f6f7fb;
    --pr-ink: #14142b;
    --pr-text: #4a4f63;
    --pr-muted: #6b7084;
    --pr-line: #e6e8f2;
    --pr-accent: #3d5afe;
    --pr-accent-deep: #1f2a78;
    --pr-accent-soft: rgba(61,90,254,0.08);
    --pr-header-h: 76px;

    --font-heading: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --font-body: 'Helix', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  }

  html { scroll-behavior: smooth; }
  html, body {
    max-width: 100%;
    overflow-x: hidden;
    margin: 0;
    background: #ffffff !important;
    color: var(--pr-ink);
    font-family: var(--font-body);
    -webkit-font-smoothing: antialiased;
  }
  body { padding-top: var(--pr-header-h); }
  #pr-header-wrap { background: #ffffff; }
  img, svg { max-width: 100%; }
  h1, h2, h3, h4 { font-family: var(--font-heading); color: #000000; }

  .pr-wrap { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 32px; }

  .pr-eyebrow {
    display: inline-block;
    font-family: var(--font-heading);
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--pr-accent);
    margin-bottom: 16px;
  }

  /* ---------- Buttons ---------- */
  .pr-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 15px 26px;
    border-radius: 12px;
    font-family: var(--font-heading);
    font-size: 15px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    white-space: nowrap;
  }
  .pr-btn svg { width: 16px; height: 16px; stroke: currentColor; }
  .pr-btn--primary {
    background: var(--pr-accent);
    color: #ffffff;
    border: 1px solid var(--pr-accent);
    box-shadow: 0 10px 24px -10px rgba(61,90,254,0.6);
  }
  .pr-btn--primary:hover { background: var(--pr-accent-deep); border-color: var(--pr-accent-deep); transform: translateY(-1px); }
  .pr-btn--ghost {
    background: #ffffff;
    color: var(--pr-ink);
    border: 1px solid var(--pr-line);
  }
  .pr-btn--ghost:hover { border-color: var(--pr-accent); color: var(--pr-accent); }

  /* ---------- Hero ---------- */
  .pr-hero { padding: 80px 0 56px; text-align: center; }
  .pr-hero h1 {
    font-size: clamp(34px, 5vw, 52px);
    font-weight: 800;
    letter-spacing: -0.025em;
    line-height: 1.12;
    margin: 0 auto 18px;
    max-width: 760px;
    color: #000000 !important;
  }
  .pr-hero h1 span { color: #000000 !important; }
  .pr-hero p {
    font-size: 17px;
    line-height: 1.75;
    color: var(--pr-text);
    max-width: 620px;
    margin: 0 auto;
  }
  .pr-hero p b { color: var(--pr-ink); }

  /* ---------- Plans ---------- */
  .pr-plans { padding: 0 0 72px; }
  .pr-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    align-items: stretch;
  }

  .pr-card {
    position: relative;
    display: flex;
    flex-direction: column;
    background: var(--pr-card);
    border: 1px solid var(--pr-line);
    border-radius: 24px;
    padding: 36px 32px 32px;
    box-shadow: 0 20px 50px -30px rgba(20,20,43,0.18);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .pr-card:hover { transform: translateY(-4px); box-shadow: 0 28px 60px -30px rgba(20,20,43,0.25); }

  .pr-card--featured {
    border: 2px solid var(--pr-accent);
    padding: 35px 31px 31px;
    box-shadow: 0 30px 60px -28px rgba(61,90,254,0.45);
  }

  .pr-badge {
    position: absolute;
    top: -14px;
    left: 50%;
    transform: translateX(-50%);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    background: var(--pr-accent);
    color: #ffffff;
    font-family: var(--font-heading);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    white-space: nowrap;
  }
  .pr-badge svg { width: 13px; height: 13px; stroke: #ffffff; fill: #ffffff; }

  .pr-card__name {
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--pr-muted);
    margin: 0 0 6px;
  }
  .pr-card--featured .pr-card__name { color: var(--pr-accent); }
  .pr-card__audience {
    font-family: var(--font-heading);
    font-size: 20px;
    font-weight: 700;
    letter-spacing: -0.01em;
    color: var(--pr-ink);
    margin: 0 0 24px;
  }

  .pr-card__pricebox {
    background: var(--pr-panel);
    border: 1px solid var(--pr-line);
    border-radius: 16px;
    padding: 20px;
    text-align: center;
    margin-bottom: 26px;
  }
  .pr-card--featured .pr-card__pricebox { background: var(--pr-accent-soft); border-color: rgba(61,90,254,0.18); }
  .pr-card__prefix {
    display: block;
    font-family: var(--font-heading);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--pr-muted);
    margin-bottom: 6px;
  }
  .pr-card__price {
    display: block;
    font-family: var(--font-heading);
    font-size: clamp(34px, 3.4vw, 42px);
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.1;
    color: var(--pr-ink);
  }
  .pr-card__price sup { font-size: 0.55em; color: var(--pr-accent); margin-left: 2px; }
  .pr-card__note {
    display: block;
    font-size: 13px;
    color: var(--pr-muted);
    margin-top: 8px;
  }

  .pr-card__intro {
    font-family: var(--font-heading);
    font-size: 14px;
    font-weight: 700;
    color: var(--pr-ink);
    margin: 0 0 14px;
  }
  .pr-card__list {
    list-style: none;
    margin: 0 0 30px;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
    flex: 1 1 auto;
  }
  .pr-card__list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 15px;
    line-height: 1.5;
    color: var(--pr-text);
  }
  .pr-card__list li .pr-tick {
    flex-shrink: 0;
    width: 20px; height: 20px;
    margin-top: 1px;
    border-radius: 50%;
    background: var(--pr-accent-soft);
    display: flex; align-items: center; justify-content: center;
  }
  .pr-card__list li .pr-tick svg { width: 12px; height: 12px; stroke: var(--pr-accent); stroke-width: 3; }
  .pr-card--featured .pr-card__list li .pr-tick { background: var(--pr-accent); }
  .pr-card--featured .pr-card__list li .pr-tick svg { stroke: #ffffff; }

  .pr-card .pr-btn { width: 100%; }

  .pr-plans__foot {
    margin: 28px 0 0;
    text-align: center;
    font-size: 14px;
    color: var(--pr-muted);
  }
  .pr-plans__foot a { color: var(--pr-accent); font-weight: 700; }

  /* ---------- Included in every plan ---------- */
  .pr-included { padding: 0 0 80px; }
  .pr-included__box {
    background: #ffffff;
    border: 1px solid var(--pr-line);
    border-radius: 24px;
    padding: 28px 32px;
    display: grid;
    grid-template-columns: 220px 1fr;
    gap: 24px;
    align-items: center;
  }
  .pr-included__title {
    font-size: 18px;
    font-weight: 800;
    letter-spacing: -0.01em;
    margin: 0;
  }
  .pr-included__list {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    list-style: none;
    margin: 0;
    padding: 0;
  }
  .pr-included__list li {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14.5px;
    font-weight: 500;
    color: var(--pr-text);
    line-height: 1.4;
  }
  .pr-included__icon {
    flex-shrink: 0;
    width: 40px; height: 40px;
    border-radius: 12px;
    background: var(--pr-accent-soft);
    display: flex; align-items: center; justify-content: center;
  }
  .pr-included__icon svg { width: 19px; height: 19px; stroke: var(--pr-accent); }

  /* ---------- Factors ---------- */
  .pr-factors { padding: 0 0 80px; }
  .pr-section-head { text-align: center; margin: 0 auto 40px; max-width: 640px; }
  .pr-section-head h2 {
    font-size: clamp(28px, 3.6vw, 38px);
    font-weight: 800;
    letter-spacing: -0.02em;
    line-height: 1.15;
    margin: 0 0 14px;
    color: #000000 !important;
  }
  .pr-section-head p { font-size: 16px; line-height: 1.7; color: var(--pr-text); margin: 0; }

  .pr-factors__grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
  }
  .pr-factor {
    background: #ffffff;
    border: 1px solid var(--pr-line);
    border-radius: 20px;
    padding: 26px 24px;
  }
  .pr-factor__num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px; height: 34px;
    border-radius: 10px;
    background: var(--pr-ink);
    color: #ffffff;
    font-family: var(--font-heading);
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 18px;
  }
  .pr-factor h3 { font-size: 17px; font-weight: 700; margin: 0 0 8px; letter-spacing: -0.01em; }
  .pr-factor p { font-size: 14.5px; line-height: 1.65; color: var(--pr-text); margin: 0; }

  /* ---------- FAQ ---------- */
  .pr-faq { padding: 0 0 80px; }
  .pr-faq__list { max-width: 820px; margin: 0 auto; display: flex; flex-direction: column; gap: 12px; }
  .pr-faq__item {
    background: #ffffff;
    border: 1px solid var(--pr-line);
    border-radius: 16px;
    overflow: hidden;
    transition: border-color 0.15s ease;
  }
  .pr-faq__item[open] { border-color: rgba(61,90,254,0.35); }
  .pr-faq__item summary {
    list-style: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 20px 24px;
    font-family: var(--font-heading);
    font-size: 16px;
    font-weight: 700;
    color: var(--pr-ink);
  }
  .pr-faq__item summary::-webkit-details-marker { display: none; }
  .pr-faq__toggle {
    flex-shrink: 0;
    width: 30px; height: 30px;
    border-radius: 50%;
    background: var(--pr-panel);
    display: flex; align-items: center; justify-content: center;
    transition: transform 0.2s ease, background 0.2s ease;
  }
  .pr-faq__toggle svg { width: 15px; height: 15px; stroke: var(--pr-ink); }
  .pr-faq__item[open] .pr-faq__toggle { transform: rotate(45deg); background: var(--pr-accent); }
  .pr-faq__item[open] .pr-faq__toggle svg { stroke: #ffffff; }
  .pr-faq__item p {
    margin: 0;
    padding: 0 24px 22px;
    font-size: 15.5px;
    line-height: 1.75;
    color: var(--pr-text);
  }

  /* ---------- CTA ---------- */
  .pr-cta-wrap { padding: 0 0 100px; }
  .pr-cta {
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    padding: 56px 52px;
    background: #0e0e16;
    border: 1px solid #22222f;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 32px;
    flex-wrap: wrap;
  }
  .pr-cta::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(460px 260px at 88% 12%, rgba(61,90,254,0.4), transparent 70%);
    pointer-events: none;
  }
  .pr-cta__text { position: relative; z-index: 1; max-width: 600px; }
  .pr-cta h2 {
    font-size: clamp(24px, 3.2vw, 34px);
    font-weight: 800;
    letter-spacing: -0.02em;
    line-height: 1.2;
    color: #ffffff;
    margin: 0 0 12px;
  }
  .pr-cta p { color: #b7b9c9; font-size: 15.5px; line-height: 1.7; margin: 0; }
  .pr-cta__actions { position: relative; z-index: 1; display: flex; gap: 12px; flex-wrap: wrap; }
  .pr-cta .pr-btn--ghost { background: transparent; color: #ffffff; border-color: #3a3a4d; }
  .pr-cta .pr-btn--ghost:hover { border-color: #ffffff; color: #ffffff; }

  /* ---------- Responsive ---------- */
  @media (max-width: 1080px) {
    .pr-included__box { grid-template-columns: 1fr; }
    .pr-included__list { grid-template-columns: repeat(2, 1fr); }
    .pr-factors__grid { grid-template-columns: repeat(2, 1fr); }
  }

  @media (max-width: 980px) {
    .pr-grid { grid-template-columns: 1fr; max-width: 520px; margin: 0 auto; gap: 32px; }
    .pr-card--featured { order: -1; }
  }

  @media (max-width: 640px) {
    .pr-wrap { padding: 0 20px; }
    .pr-hero { padding: 56px 0 40px; }
    .pr-card { padding: 30px 22px 24px; border-radius: 20px; }
    .pr-card--featured { padding: 29px 21px 23px; }
    .pr-included__box { padding: 24px 20px; }
    .pr-included__list { grid-template-columns: 1fr; }
    .pr-factors__grid { grid-template-columns: 1fr; }
    .pr-faq__item summary { padding: 18px 18px; font-size: 15px; }
    .pr-faq__item p { padding: 0 18px 20px; font-size: 15px; }
    .pr-cta { padding: 36px 24px; flex-direction: column; align-items: flex-start; }
    .pr-cta__actions { width: 100%; flex-direction: column; }
    .pr-cta__actions .pr-btn { width: 100%; }
  }

  @media (prefers-reduced-motion: reduce) {
    .pr-card, .pr-btn, .pr-faq__toggle { transition: none; }
    .pr-card:hover { transform: none; }
  }
</style>
<link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
</head>
<body>
<div id="pr-header-wrap"><?php include 'header.php'; ?></div>

<!-- ============ HERO ============ -->
<section class="pr-hero">
  <div class="pr-wrap">
    <span class="pr-eyebrow">Transparent investment</span>
    <h1>Simple, honest pricing for <span>hospital websites</span></h1>
    <p>
      Hospital websites start from <b>₹35,000/-</b>. Pick the plan closest to
      your size, then get a fixed quote after your free website check —
      no hidden costs, no surprises.
    </p>
  </div>
</section>

<!-- ============ PLANS ============ -->
<section class="pr-plans">
  <div class="pr-wrap">
    <div class="pr-grid">
      <?php foreach ($plans as $plan) : ?>
        <article class="pr-card<?php echo $plan['featured'] ? ' pr-card--featured' : ''; ?>">
          <?php if ($plan['featured']) : ?>
            <span class="pr-badge"><?php echo pr_icon('star'); ?> Most popular</span>
          <?php endif; ?>

          <p class="pr-card__name"><?php echo esc_html($plan['name']); ?></p>
          <h2 class="pr-card__audience"><?php echo esc_html($plan['audience']); ?></h2>

          <div class="pr-card__pricebox">
            <span class="pr-card__prefix"><?php echo esc_html($plan['prefix']); ?></span>
            <span class="pr-card__price"><?php echo esc_html($plan['price']); ?><sup>*</sup></span>
            <span class="pr-card__note"><?php echo esc_html($plan['note']); ?></span>
          </div>

          <?php if (!empty($plan['intro'])) : ?>
            <p class="pr-card__intro"><?php echo esc_html($plan['intro']); ?></p>
          <?php endif; ?>

          <ul class="pr-card__list">
            <?php foreach ($plan['features'] as $feature) : ?>
              <li><span class="pr-tick"><?php echo pr_icon('check'); ?></span><?php echo esc_html($feature); ?></li>
            <?php endforeach; ?>
          </ul>

          <a href="<?php echo esc_url($plan['cta_url']); ?>" class="pr-btn <?php echo $plan['featured'] ? 'pr-btn--primary' : 'pr-btn--ghost'; ?>">
            <?php echo esc_html($plan['cta_label']); ?>
            <?php echo pr_icon('arrow'); ?>
          </a>
        </article>
      <?php endforeach; ?>
    </div>

    <p class="pr-plans__foot">
      *One-time build fee. Final price is tailored to department count, languages &amp; API requirements.
      See the <a href="<?php echo esc_url($package_url); ?>">hospital website package</a> for full details.
    </p>
  </div>
</section>

<!-- ============ INCLUDED IN EVERY PLAN ============ -->
<section class="pr-included">
  <div class="pr-wrap">
    <div class="pr-included__box">
      <h2 class="pr-included__title" style="color:black">Included in every plan</h2>
      <ul class="pr-included__list">
        <?php foreach ($included as $item) : ?>
          <li>
            <span class="pr-included__icon"><?php echo pr_icon($item['icon']); ?></span>
            <?php echo esc_html($item['title']); ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<!-- ============ WHAT CHANGES THE PRICE ============ -->
<section class="pr-factors">
  <div class="pr-wrap">
    <div class="pr-section-head">
      <span class="pr-eyebrow">How we quote</span>
      <h2>What changes the price</h2>
      <p>Your fixed quote comes down to four things. We look at each one during your free website check.</p>
    </div>
    <div class="pr-factors__grid">
      <?php foreach ($factors as $i => $factor) : ?>
        <div class="pr-factor">
          <span class="pr-factor__num"><?php echo str_pad($i + 1, 2, '0', STR_PAD_LEFT); ?></span>
          <h3><?php echo esc_html($factor['title']); ?></h3>
          <p><?php echo esc_html($factor['text']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="pr-faq">
  <div class="pr-wrap">
    <div class="pr-section-head">
      <span class="pr-eyebrow">Questions</span>
      <h2>Pricing FAQ</h2>
    </div>
    <div class="pr-faq__list">
      <?php foreach ($faqs as $i => $faq) : ?>
        <details class="pr-faq__item"<?php echo $i === 0 ? ' open' : ''; ?>>
          <summary>
            <?php echo esc_html($faq['q']); ?>
            <span class="pr-faq__toggle"><?php echo pr_icon('plus'); ?></span>
          </summary>
          <p><?php echo esc_html($faq['a']); ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ CTA ============ -->
<section class="pr-cta-wrap">
  <div class="pr-wrap">
    <div class="pr-cta">
      <div class="pr-cta__text">
        <h2>Not sure which plan fits?</h2>
        <p>Get a free website check. We'll review your current site, map your departments and send a fixed quote — usually within two working days.</p>
      </div>
      <div class="pr-cta__actions">
        <a href="<?php echo esc_url($check_url); ?>" class="pr-btn pr-btn--primary">Get a free website check</a>
        <a href="<?php echo esc_url($contact_url); ?>" class="pr-btn pr-btn--ghost">Request fixed quote</a>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
  /* Keep body padding in sync with the real header height */
  var headerWrap = document.getElementById('pr-header-wrap');
  function syncHeaderHeight() {
    if (!headerWrap) return;
    var headerEl = headerWrap.querySelector('.db-header') || headerWrap;
    var h = headerEl.offsetHeight;
    if (h > 0) { document.documentElement.style.setProperty('--pr-header-h', h + 'px'); }
  }
  syncHeaderHeight();
  window.addEventListener('resize', syncHeaderHeight);
  window.addEventListener('load', syncHeaderHeight);
})();
</script>

<?php include 'footer.php'; ?>
</body>
</html>