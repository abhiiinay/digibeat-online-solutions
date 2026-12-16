<?php
/**
 * Template Name: Services - Google Ads Management
 * Slug: google-ads
 * URL: /services/google-ads/
 *
 * Google Ads management in Kerala for hospitals and businesses
 */
$pageTitle   = "Google Ads Management in Kerala for Hospitals and Businesses — Digibeat";
$pageDesc    = "Google Ads management in Kerala for hospitals and businesses. Conversion tracking, high-intent search campaigns, bilingual ads, and transparent enquiry reporting.";
$active_page = 'services';

include get_template_directory() . '/header.php';

$tpl_uri = get_template_directory_uri();

/* What we set up: [title, detail] */
$setup_items = array(
  array(
    'Conversion tracking first.',
    'Calls, form submissions and WhatsApp clicks tracked in Google Ads and Analytics, so we can see which ads bring enquiries.'
  ),
  array(
    'Search campaigns built around high-intent searches',
    'With tight keyword lists and negative keywords to keep out irrelevant clicks.'
  ),
  array(
    'Ad copy written for your services and locations',
    'In English and Malayalam, and in Arabic for Gulf campaigns, with call and location details shown on the ad.'
  ),
  array(
    'Your Google Business Profile is linked to the account',
    'So ads can show your address, distance and directions.'
  ),
  array(
    'Landing pages that match the ad.',
    'Our web design team builds them when your current pages don’t fit.'
  ),
  array(
    'Location and schedule settings',
    'So ads show where you can serve people and when your phones are staffed.'
  ),
);

/* Google Ads questions: [question, answer HTML] */
$faqs = array(
  array(
    'How soon will I see results?',
    'Calls and enquiries often start in the first week. The first month is also about learning which searches bring good enquiries, so cost per enquiry usually drops after that as we cut the searches that don’t convert.'
  ),
  array(
    'What’s the minimum ad budget?',
    'For a local hospital or clinic campaign, we recommend at least ₹10,000 a month in ad spend, paid to Google, on top of our management fee. A smaller budget can work for one service in one town, and we’ll tell you honestly if your budget is too small to be worth running.'
  ),
  array(
    'Do you guarantee a number of enquiries?',
    'No. Anyone who guarantees leads before seeing your market is guessing. We agree on targets for cost per enquiry after the first month, once we have real data, and report against them every month.'
  ),
  array(
    'Who owns the Google Ads account?',
    'You do. The account is in your organisation’s name and billed to your card or bank. We manage it with access you can remove at any time, and all the campaigns, data and history stay with you.'
  ),
  array(
    'We already run Google Ads. Can you take over?',
    'Yes. We start with a review of your current account: tracking, search terms, wasted spend and landing pages. Then we fix what’s needed before changing budgets, so you keep the history and the campaigns that already work.'
  ),
  array(
    'Can you run ads for customers in the Gulf?',
    'Yes. We can target the UAE, Saudi Arabia and other Gulf countries with English and Arabic ads, for example for Ayurveda centres attracting wellness visitors or hospitals with patients travelling from abroad.'
  ),
  array(
    'Do you run Meta (Facebook and Instagram) ads too?',
    'Yes, as part of <a href="' . esc_url(home_url('/services/social-media/')) . '">social media marketing</a>.'
  ),
  array(
    'Can I stop anytime?',
    'Yes, with 30 days’ notice after the first three months.'
  ),
);
?>

<style>
  :root {
    --gad-bg: #FFFFFF;
    --gad-bg-soft: #F8FAFC;
    --gad-ink: #0B1324;
    --gad-body: #475569;
    --gad-muted: #64748B;
    --gad-primary: #4F46E5;
    --gad-primary-hover: #4338CA;
    --gad-primary-soft: #EEF2FF;
    --gad-primary-border: rgba(79, 70, 229, 0.18);
    --gad-health: #059669;
    --gad-health-soft: #ECFDF5;
    --gad-health-border: rgba(5, 150, 105, 0.18);
    --gad-line: #E2E8F0;
    --gad-card: #FFFFFF;
    --gad-shadow: 0 4px 20px rgba(11, 19, 36, 0.05);
    --gad-shadow-lg: 0 18px 40px -12px rgba(11, 19, 36, 0.09);
    --gad-radius: 20px;
    --gad-grad: linear-gradient(135deg, #4F46E5 0%, #2563EB 55%, #0EA5E9 100%);
  }

  .gad-page {
    background-color: var(--gad-bg);
    color: var(--gad-ink);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
    overflow-x: clip;
    line-height: 1.6;
  }
  .gad-page * { box-sizing: border-box; }

  .gad-wrap { max-width: 1240px; margin: 0 auto; padding: 0 24px; }

  .gad-sec { padding: 104px 0; position: relative; background-color: #FFFFFF; }
  .gad-sec.border-top { border-top: 1px solid var(--gad-line); }

  .gad-sec-head { max-width: 820px; margin: 0 auto 56px; text-align: center; }
  .gad-sec-head h2 {
    font-size: clamp(30px, 3.8vw, 46px);
    font-weight: 800;
    line-height: 1.14;
    color: var(--gad-ink);
    letter-spacing: -0.03em;
    margin: 0 0 16px;
  }
  .gad-sec-lead {
    font-size: clamp(16.5px, 1.5vw, 18.5px);
    line-height: 1.65;
    color: var(--gad-body);
    margin: 0 auto;
  }
  .gad-page a:focus-visible, .gad-page button:focus-visible { outline: 3px solid rgba(79, 70, 229, .4); outline-offset: 3px; }

  /* reveal on scroll */
  .gad-rv { opacity: 0; transform: translateY(24px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1); transition-delay: calc(var(--i, 0) * 90ms); }
  .gad-rv.is-in { opacity: 1; transform: none; }

  /* =========================================================
     1. HERO
     ========================================================= */
  .gad-hero {
    position: relative;
    isolation: isolate;
    padding: 96px 0 104px;
    background: linear-gradient(180deg, #F5F7FF 0%, #FFFFFF 100%);
    overflow: hidden;
  }
  .gad-hero-glow { position: absolute; z-index: -1; border-radius: 50%; filter: blur(80px); pointer-events: none; }
  .gad-hero-glow--a { width: 520px; height: 520px; left: -180px; top: -200px; background: rgba(99, 102, 241, .28); animation: gad-drift 16s ease-in-out infinite alternate; }
  .gad-hero-glow--b { width: 480px; height: 480px; right: -140px; bottom: -220px; background: rgba(14, 165, 233, .22); animation: gad-drift 20s ease-in-out infinite alternate-reverse; }
  @keyframes gad-drift { to { transform: translate(70px, 50px) scale(1.12); } }

  .gad-hero .gad-wrap { max-width: 1360px; }

  .gad-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr);
    gap: 48px;
    align-items: center;
  }
  .gad-hero-content { min-width: 0; }
  .gad-hero h1 {
    font-size: clamp(36px, 4.6vw, 58px);
    font-weight: 800;
    line-height: 1.06;
    letter-spacing: -0.04em;
    color: var(--gad-ink);
    margin: 0 0 26px;
  }
  .gad-hero h1 .gad-grad-text {
    background: var(--gad-grad);
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
  }
  .gad-hero-lead {
    font-size: clamp(16.5px, 1.4vw, 18px);
    line-height: 1.75;
    color: var(--gad-body);
    margin: 0 0 36px;
    max-width: 620px;
  }
  .gad-hero-actions { display: flex; flex-direction: column; align-items: flex-start; gap: 18px; }
  .gad-btn-row { display: flex; align-items: center; flex-wrap: wrap; gap: 14px; }
  .gad-btn-primary {
    position: relative; overflow: hidden;
    display: inline-flex; align-items: center; gap: 10px;
    background: var(--gad-grad);
    color: #FFFFFF;
    padding: 17px 30px;
    border-radius: 999px;
    font-weight: 600; font-size: 16px;
    text-decoration: none;
    transition: transform .24s ease, box-shadow .24s ease;
    box-shadow: 0 14px 30px -10px rgba(79, 70, 229, 0.6);
  }
  .gad-btn-primary::after {
    content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: skewX(-20deg); transition: left .7s ease;
  }
  .gad-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 18px 36px -10px rgba(79, 70, 229, 0.7); color: #FFFFFF; }
  .gad-btn-primary:hover::after { left: 120%; }
  .gad-btn-primary svg { transition: transform .2s ease; }
  .gad-btn-primary:hover svg { transform: translateX(3px); }
  .gad-btn-note { font-size: 14px; color: var(--gad-muted); font-weight: 500; }
  .gad-hero-second {
    display: inline-flex; flex-wrap: wrap; align-items: center; gap: 6px 10px;
    padding: 10px 18px 10px 10px;
    border-radius: 999px;
    background: rgba(255,255,255,.8);
    border: 1px solid var(--gad-line);
    font-size: 15px; color: var(--gad-body); line-height: 1.4;
  }
  .gad-hero-second span {
    padding: 5px 12px; border-radius: 999px;
    background: var(--gad-primary-soft); color: var(--gad-primary);
    font-weight: 600; font-size: 13.5px;
  }
  .gad-hero-second a { color: var(--gad-ink); font-weight: 600; text-decoration: none; transition: color .2s ease; }
  .gad-hero-second a:hover { color: var(--gad-primary); }

  .gad-hero-visual { position: relative; min-width: 0; }
  .gad-hero-img-frame {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    background: transparent;
    border: 1px solid var(--gad-line);
    box-shadow: 0 18px 40px -14px rgba(11, 19, 36, 0.1);
  }
  .gad-hero-img-frame img { width: 100%; height: auto; display: block; aspect-ratio: 4 / 3; object-fit: cover; }

  /* =========================================================
     2. WHAT WE SET UP: dark section, image + numbered steps
     ========================================================= */
  .gad-setup-sec {
    background: var(--gad-ink);
    color: #FFFFFF;
    overflow: hidden;
    isolation: isolate;
  }
  .gad-setup-sec::before {
    content: ""; position: absolute; z-index: -1; width: 720px; height: 720px; right: -260px; top: -320px; border-radius: 50%;
    background: radial-gradient(circle, rgba(79, 70, 229, .5), transparent 62%);
  }
  .gad-setup-sec::after {
    content: ""; position: absolute; z-index: -1; inset: 0;
    background-image: radial-gradient(rgba(255,255,255,.07) 1px, transparent 1.2px);
    background-size: 26px 26px;
    -webkit-mask-image: linear-gradient(180deg, #000, transparent 70%);
            mask-image: linear-gradient(180deg, #000, transparent 70%);
  }
  .gad-setup-layout {
    display: grid;
    grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
    gap: 64px;
    align-items: start;
  }
  .gad-setup-visual-col { position: sticky; top: 100px; }
  .gad-setup-head h2 {
    font-size: clamp(32px, 4vw, 50px);
    font-weight: 800; line-height: 1.08; letter-spacing: -0.035em;
    margin: 0 0 12px; color: #FFFFFF;
  }
  .gad-setup-lead {
    font-size: 16px;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.72);
    margin: 0 0 28px;
  }
  .gad-setup-img-frame {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.12);
    box-shadow: 0 40px 80px -30px rgba(0, 0, 0, .7);
  }
  .gad-setup-img-frame img { width: 100%; height: auto; display: block; aspect-ratio: 4 / 3; object-fit: cover; }
  .gad-setup-img-frame::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 55%, rgba(11,19,36,.45)); }

  .gad-toggles-list { display: flex; flex-direction: column; gap: 12px; }
  .gad-toggle-item {
    border-radius: 18px;
    background: rgba(255,255,255,.04);
    border: 1px solid rgba(255,255,255,.09);
    overflow: hidden;
    transition: background .3s ease, border-color .3s ease;
  }
  .gad-toggle-item:hover { border-color: rgba(129, 140, 248, .35); }
  .gad-toggle-item.is-open { background: rgba(255,255,255,.07); border-color: rgba(129, 140, 248, .5); }
  .gad-toggle-btn {
    width: 100%;
    display: flex; align-items: center; gap: 16px;
    padding: 18px 20px;
    background: transparent; border: none; cursor: pointer;
    text-align: left; font-family: inherit; color: #FFFFFF;
  }
  .gad-toggle-num {
    flex-shrink: 0; width: 44px; height: 44px; border-radius: 13px;
    display: grid; place-items: center;
    background: rgba(129, 140, 248, .14); color: #A5B4FC;
    transition: background .3s ease, color .3s ease;
  }
  .gad-toggle-item.is-open .gad-toggle-num { background: var(--gad-grad); color: #FFFFFF; }
  .gad-toggle-title { flex: 1; font-size: clamp(16px, 1.45vw, 18px); font-weight: 400; line-height: 1.35; letter-spacing: -0.01em; color: #FFFFFF; }
  .gad-toggle-icon {
    flex-shrink: 0; width: 32px; height: 32px; border-radius: 50%;
    display: grid; place-items: center;
    border: 1px solid rgba(255,255,255,.2); color: #FFFFFF;
    transition: transform .3s cubic-bezier(.4,0,.2,1), background .2s ease, border-color .2s ease;
  }
  .gad-toggle-item.is-open .gad-toggle-icon { transform: rotate(45deg); background: #FFFFFF; border-color: #FFFFFF; color: var(--gad-ink); }
  .gad-toggle-body { max-height: 0; overflow: hidden; transition: max-height .32s cubic-bezier(.4,0,.2,1); }
  .gad-toggle-content { padding: 0 24px 22px 80px; font-size: 15.5px; line-height: 1.7; color: rgba(255,255,255,.7); }

  /* =========================================================
     3. GOOGLE ADS FOR HOSPITALS AND CLINICS
     ========================================================= */
  .gad-hospital-sec { background: linear-gradient(180deg, #FFFFFF, #F5F8FF); }
  .gad-hospital-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
    margin: 0 0 24px;
    counter-reset: rule;
  }
  .gad-hospital-card {
    position: relative;
    background: #FFFFFF;
    border: 1px solid var(--gad-line);
    border-radius: 22px;
    padding: 30px 28px 30px;
    overflow: hidden;
    transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
  }
  .gad-hospital-card::before { /* green top edge that grows on hover */
    content: ""; position: absolute; left: 0; top: 0; height: 4px; width: 36%;
    background: linear-gradient(90deg, #2563EB, #60A5FA);
    transition: width .4s ease;
  }
  .gad-hospital-card::after {
    counter-increment: rule; content: counter(rule, decimal-leading-zero);
    position: absolute; right: 22px; top: 18px;
    font-size: 46px; font-weight: 800; line-height: 1; letter-spacing: -0.04em;
    color: transparent; -webkit-text-stroke: 1.2px #DBE5FB;
  }
  .gad-hospital-card:hover { transform: translateY(-5px); box-shadow: 0 26px 50px -24px rgba(37, 99, 235, .35); border-color: rgba(37, 99, 235, .25); }
  .gad-hospital-card:hover::before { width: 100%; }
  .gad-hospital-icon {
    width: 50px; height: 50px; border-radius: 15px;
    background: #EFF4FF; color: #2563EB;
    display: grid; place-items: center;
    margin-bottom: 22px;
    transition: background .3s ease, color .3s ease;
  }
  .gad-hospital-card:hover .gad-hospital-icon { background: #2563EB; color: #fff; }
  .gad-hospital-card p { margin: 0; font-size: 16px; line-height: 1.68; color: var(--gad-ink); font-weight: 500; }
  .gad-hospital-footer {
    display: flex; align-items: center; gap: 18px;
    background: var(--gad-ink);
    border-radius: 20px;
    padding: 24px 28px;
    font-size: 16px; line-height: 1.7;
    color: rgba(255,255,255,.8);
  }
  .gad-hospital-footer__icon {
    flex-shrink: 0; width: 50px; height: 50px; border-radius: 50%;
    display: grid; place-items: center;
    background: linear-gradient(135deg, #2563EB, #60A5FA); color: #fff;
    box-shadow: 0 0 0 6px rgba(96, 165, 250, .16);
  }
  .gad-hospital-footer a { color: #93C5FD; font-weight: 600; text-decoration: underline; text-underline-offset: 3px; }
  .gad-hospital-footer a:hover { color: #BFDBFE; }

  /* =========================================================
     4. RUNNING THE ACCOUNT | BUDGET AND FEES
     ========================================================= */
  .gad-split-sec { padding-top: 24px; }
  .gad-split-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
  .gad-split-card {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    border-radius: 28px;
    padding: 44px 40px;
    display: flex; flex-direction: column;
    transition: transform .3s ease, box-shadow .3s ease;
  }
  .gad-split-card:hover { transform: translateY(-4px); }
  .gad-split-card--run { background: var(--gad-primary-soft); border: 1px solid var(--gad-primary-border); }
  .gad-split-card--run:hover { box-shadow: 0 30px 60px -30px rgba(79, 70, 229, .45); }
  .gad-split-card--fee { background: var(--gad-grad); color: #FFFFFF; }
  .gad-split-card--fee:hover { box-shadow: 0 30px 60px -26px rgba(37, 99, 235, .7); }
  .gad-split-card::after { /* big faint icon in the corner */
    content: ""; position: absolute; z-index: -1; width: 260px; height: 260px; right: -70px; bottom: -90px; border-radius: 50%;
    border: 36px solid currentColor; opacity: .05;
  }
  .gad-split-card--run::after { color: var(--gad-primary); }
  .gad-split-icon {
    width: 56px; height: 56px; border-radius: 17px;
    display: grid; place-items: center;
    margin-bottom: 26px;
  }
  .gad-split-card--run .gad-split-icon { background: #FFFFFF; color: var(--gad-primary); box-shadow: 0 10px 24px -12px rgba(79, 70, 229, .5); }
  .gad-split-card--fee .gad-split-icon { background: rgba(255,255,255,.16); color: #FFFFFF; border: 1px solid rgba(255,255,255,.25); }
  .gad-split-card h2 { font-size: clamp(26px, 2.6vw, 34px); font-weight: 800; line-height: 1.15; letter-spacing: -0.025em; margin: 0 0 16px; }
  .gad-split-card--run h2 { color: var(--gad-ink); }
  .gad-split-card--fee h2 { color: #FFFFFF; }
  .gad-split-card p { margin: 0; font-size: 16.5px; line-height: 1.75; }
  .gad-split-card--run p { color: var(--gad-body); }
  .gad-split-card--fee p { color: rgba(255,255,255,.88); }
  .gad-split-card a { font-weight: 600; text-decoration: underline; text-underline-offset: 3px; }
  .gad-split-card--run a { color: var(--gad-primary); }
  .gad-split-card--fee a { color: #FFFFFF; }
  .gad-pulse { display: block; width: 100%; max-width: 260px; height: 36px; margin-top: 28px; }
  .gad-pulse path { fill: none; stroke: var(--gad-primary); stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 420; stroke-dashoffset: 420; animation: gad-line 3.6s ease-in-out infinite; }
  @keyframes gad-line { 60%, 100% { stroke-dashoffset: 0; } }

  /* =========================================================
     5. GOOGLE ADS QUESTIONS (FAQ ACCORDION)
     ========================================================= */
  .gad-faq-list {
    max-width: 880px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }
  .gad-faq-item {
    background: #FFFFFF;
    border: 1px solid var(--gad-line);
    border-radius: 16px;
    overflow: hidden;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .gad-faq-item.is-open {
    border-color: var(--gad-primary-border);
    box-shadow: 0 10px 28px rgba(11, 19, 36, 0.06);
  }
  .gad-faq-trigger {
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
  .gad-faq-question {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--gad-ink);
    line-height: 1.4;
    transition: color 0.2s ease;
  }
  .gad-faq-item.is-open .gad-faq-question {
    color: var(--gad-primary);
  }
  .gad-faq-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--gad-bg-soft);
    border: 1px solid var(--gad-line);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: var(--gad-ink);
    transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1), background 0.2s, border-color 0.2s;
  }
  .gad-faq-item.is-open .gad-faq-icon {
    transform: rotate(45deg);
    background: var(--gad-primary-soft);
    border-color: var(--gad-primary-border);
    color: var(--gad-primary);
  }
  .gad-faq-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.32s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .gad-faq-body {
    padding: 0 24px 22px;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--gad-body);
  }
  .gad-faq-body a {
    color: var(--gad-primary);
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
  }
  .gad-faq-body a:hover {
    color: var(--gad-primary-hover);
  }

  /* =========================================================
     6. BOTTOM CTA SECTION
     ========================================================= */
  .gad-cta-sec {
    padding: 40px 0 110px;
    background: #FFFFFF;
  }
  .gad-cta-card {
    background: linear-gradient(135deg, #0B1324 0%, #111827 100%);
    border-radius: 28px;
    padding: 72px 48px;
    text-align: center;
    color: #FFFFFF;
    position: relative;
    overflow: hidden;
    box-shadow: 0 24px 60px -12px rgba(11, 19, 36, 0.25);
  }
  .gad-cta-card::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(79, 70, 229, 0.24) 0%, transparent 70%);
    pointer-events: none;
  }
  .gad-cta-card::after {
    content: "";
    position: absolute;
    bottom: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(14, 165, 233, 0.18) 0%, transparent 70%);
    pointer-events: none;
  }
  .gad-cta-content {
    position: relative;
    z-index: 2;
    max-width: 1000px;
    margin: 0 auto;
  }
  .gad-cta-card h2 {
    font-size: clamp(24px, 3vw, 40px);
    font-weight: 800;
    line-height: 1.18;
    color: #FFFFFF;
    margin: 0 0 18px;
    letter-spacing: -0.025em;
    white-space: nowrap;
  }
  .gad-cta-card p {
    font-size: clamp(16px, 1.5vw, 18.5px);
    line-height: 1.65;
    color: #CBD5E1;
    max-width: 720px;
    margin: 0 auto 34px;
  }
  .gad-cta-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
  }
  .gad-btn-cta {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--gad-grad);
    color: #FFFFFF;
    padding: 16px 32px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: transform 0.24s ease, box-shadow 0.24s ease;
    box-shadow: 0 10px 24px rgba(79, 70, 229, 0.4);
  }
  .gad-btn-cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(79, 70, 229, 0.5);
    color: #FFFFFF;
  }
  .gad-cta-phone {
    font-size: 15px;
    color: #94A3B8;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 6px 12px;
  }
  .gad-cta-phone a,
  .gad-phone-nowrap {
    color: #FFFFFF;
    font-weight: 600;
    text-decoration: underline;
    white-space: nowrap !important;
    display: inline-block;
  }
  .gad-cta-wa {
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
  }
  .gad-cta-call {
    display: inline-flex;
    align-items: center;
    white-space: nowrap !important;
  }
  .gad-cta-sep {
    display: inline;
  }

  /* =========================================================
     RESPONSIVE
     ========================================================= */
  @media (max-width: 1200px) {
    .gad-hero { padding: 80px 0 84px; }
    .gad-sec { padding: 84px 0; }
    .gad-hero-grid { gap: 44px; }
    .gad-setup-layout { gap: 44px; }
  }

  @media (max-width: 1024px) {
    .gad-hero { padding: 72px 0 76px; }
    .gad-sec { padding: 76px 0; }
    .gad-hero-grid { grid-template-columns: minmax(0, 1fr); gap: 40px; }
    .gad-hero-content { text-align: center; }
    .gad-hero-lead { margin-left: auto; margin-right: auto; }
    .gad-hero-actions { align-items: center; }
    .gad-btn-row { justify-content: center; }
    .gad-hero-second { justify-content: center; }
    .gad-hero-visual { max-width: 720px; margin: 0 auto; width: 100%; }

    .gad-setup-layout { grid-template-columns: minmax(0, 1fr); gap: 36px; }
    .gad-setup-visual-col { position: static; width: 100%; }
    .gad-setup-content-col { width: 100%; min-width: 0; }
    .gad-setup-head h2 { text-align: center; margin-bottom: 12px; }
    .gad-setup-lead { text-align: center; max-width: 600px; margin: 0 auto 24px; }
    .gad-setup-img-frame { max-width: 620px; margin: 0 auto; width: 100%; }

    .gad-hospital-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
    .gad-hospital-card { padding: 26px 22px; }
    .gad-hospital-card:nth-child(3) { grid-column: 1 / -1; }
    .gad-split-sec { padding-top: 20px; }
  }

  @media (max-width: 900px) {
    .gad-split-grid { grid-template-columns: minmax(0, 1fr); gap: 18px; }
  }

  @media (max-width: 768px) {
    .gad-wrap { padding: 0 20px; }
    .gad-sec { padding: 56px 0; }
    .gad-hero { padding: 48px 0 56px; }
    .gad-hero h1 { font-size: clamp(27px, 7.2vw, 38px); line-height: 1.14; margin-bottom: 16px; }
    .gad-hero-lead { font-size: 15px; line-height: 1.68; margin-bottom: 26px; }
    .gad-hero-actions { gap: 14px; width: 100%; }
    .gad-btn-row { flex-direction: column; width: 100%; gap: 10px; }
    .gad-btn-primary { width: 100%; justify-content: center; padding: 15px 22px; font-size: 15.5px; }
    .gad-btn-note { font-size: 13.5px; text-align: center; }
    .gad-hero-second {
      width: 100%;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      font-size: 14px;
      border-radius: 16px;
      padding: 14px 16px;
      gap: 8px;
    }
    .gad-hero-img-frame { border-radius: 18px; }

    .gad-sec-head { margin-bottom: 30px; }
    .gad-sec-head h2 { font-size: clamp(24px, 6.2vw, 32px); margin-bottom: 12px; }
    .gad-sec-lead { font-size: 15px; line-height: 1.6; }

    .gad-setup-layout { gap: 28px; }
    .gad-setup-head h2 { font-size: clamp(24px, 6.2vw, 32px); margin-bottom: 20px; }
    .gad-setup-img-frame { border-radius: 18px; }
    .gad-toggles-list { gap: 10px; }
    .gad-toggle-item { border-radius: 15px; }
    .gad-toggle-btn { padding: 15px 14px; gap: 12px; }
    .gad-toggle-num { width: 38px; height: 38px; border-radius: 11px; }
    .gad-toggle-num svg { width: 18px; height: 18px; }
    .gad-toggle-title { font-size: 15px; line-height: 1.4; min-width: 0; overflow-wrap: break-word; }
    .gad-toggle-icon { width: 28px; height: 28px; min-width: 28px; }
    .gad-toggle-content { padding: 0 16px 16px 64px; font-size: 14.5px; line-height: 1.65; }

    /* hospital rules: compact rows */
    .gad-hospital-grid { grid-template-columns: minmax(0, 1fr); gap: 12px; margin-bottom: 18px; }
    .gad-hospital-card:nth-child(3) { grid-column: auto; }
    .gad-hospital-card { display: flex; flex-direction: row; gap: 14px; align-items: flex-start; padding: 18px 16px 18px 20px; border-radius: 16px; }
    .gad-hospital-card::after { display: none; }
    .gad-hospital-card::before { width: 4px; height: 100%; background: linear-gradient(180deg, #2563EB, #60A5FA); }
    .gad-hospital-card:hover { transform: none; }
    .gad-hospital-card:hover::before { width: 4px; }
    .gad-hospital-icon { width: 40px; height: 40px; border-radius: 12px; margin: 0; flex-shrink: 0; }
    .gad-hospital-icon svg { width: 19px; height: 19px; }
    .gad-hospital-card p { flex: 1; min-width: 0; font-size: 14.5px; line-height: 1.62; }
    .gad-hospital-footer { align-items: flex-start; gap: 14px; padding: 18px 16px; border-radius: 16px; font-size: 14.5px; line-height: 1.62; }
    .gad-hospital-footer > div { flex: 1; min-width: 0; }
    .gad-hospital-footer__icon { width: 40px; height: 40px; }

    .gad-split-sec { padding: 12px 0 56px; }
    .gad-split-grid { gap: 14px; }
    .gad-split-card { padding: 26px 20px; border-radius: 20px; }
    .gad-split-icon { width: 46px; height: 46px; border-radius: 14px; margin-bottom: 16px; }
    .gad-split-card h2 { font-size: clamp(21px, 5.5vw, 26px); margin-bottom: 10px; }
    .gad-split-card p { font-size: 15px; line-height: 1.68; overflow-wrap: break-word; }
    .gad-pulse { margin-top: 18px; height: 28px; }

    .gad-faq-list { gap: 10px; }
    .gad-faq-item { border-radius: 14px; }
    .gad-faq-trigger { padding: 15px 16px; gap: 12px; }
    .gad-faq-question { flex: 1; min-width: 0; font-size: 15px; line-height: 1.4; }
    .gad-faq-icon { width: 26px; height: 26px; min-width: 26px; }
    .gad-faq-body { padding: 0 16px 16px; font-size: 14px; line-height: 1.65; }

    .gad-cta-sec { padding: 24px 0 64px; }
    .gad-cta-card { padding: 40px 20px; border-radius: 20px; }
    .gad-cta-card h2 { font-size: clamp(14.5px, 3.85vw, 24px); margin-bottom: 12px; white-space: nowrap; }
    .gad-cta-card p { font-size: 14.5px; line-height: 1.6; margin-bottom: 24px; }
    .gad-cta-actions { flex-direction: column; width: 100%; margin-bottom: 20px; }
    .gad-btn-cta { width: 100%; justify-content: center; padding: 14px 22px; font-size: 15px; }
    .gad-cta-phone {
      font-size: 13.5px;
      line-height: 1.6;
      display: flex !important;
      flex-direction: column !important;
      align-items: center !important;
      gap: 6px !important;
      text-align: center !important;
      width: 100%;
    }
    .gad-cta-sep { display: none !important; }
    .gad-cta-wa { display: block !important; width: 100%; text-align: center; white-space: normal; }
    .gad-cta-call { display: block !important; width: 100%; text-align: center; white-space: nowrap !important; }
  }

  @media (max-width: 480px) {
    .gad-wrap { padding: 0 16px; }
    .gad-sec { padding: 48px 0; }
    .gad-hero { padding: 40px 0 48px; }
    .gad-hero h1 { font-size: clamp(24px, 7.2vw, 31px); }
    .gad-hero-lead { font-size: 14.5px; line-height: 1.65; margin-bottom: 22px; }
    .gad-btn-primary { padding: 14px 18px; font-size: 14.5px; }
    .gad-hero-second { padding: 12px 12px; font-size: 13.5px; gap: 6px; }
    .gad-hero-second span { font-size: 12.5px; padding: 4px 10px; }
    .gad-hero-img-frame { border-radius: 14px; }

    .gad-setup-img-frame { border-radius: 14px; }
    .gad-toggle-btn { padding: 13px 12px; gap: 10px; }
    .gad-toggle-num { width: 34px; height: 34px; border-radius: 10px; }
    .gad-toggle-num svg { width: 16px; height: 16px; }
    .gad-toggle-title { font-size: 14.5px; }
    .gad-toggle-content { padding: 0 14px 15px 14px; font-size: 14px; line-height: 1.62; }

    .gad-hospital-card { padding: 16px 14px 16px 18px; gap: 12px; }
    .gad-hospital-icon { width: 36px; height: 36px; border-radius: 10px; }
    .gad-hospital-card p { font-size: 14px; }
    .gad-hospital-footer { flex-direction: column; align-items: flex-start; gap: 12px; padding: 16px 14px; font-size: 14px; }

    .gad-split-sec { padding: 8px 0 48px; }
    .gad-split-card { padding: 24px 18px; border-radius: 18px; }
    .gad-split-card h2 { font-size: 21px; }
    .gad-split-card p { font-size: 14.5px; line-height: 1.65; }

    .gad-faq-trigger { padding: 14px 14px; gap: 10px; }
    .gad-faq-question { font-size: 14.5px; }
    .gad-faq-body { padding: 0 14px 15px; font-size: 13.8px; }
  }

  @media (prefers-reduced-motion: reduce) {
    .gad-page *, .gad-page *::before, .gad-page *::after { animation: none !important; transition: none !important; }
    .gad-rv { opacity: 1; transform: none; }
    .gad-pulse path { stroke-dashoffset: 0; }
  }
</style>

<div class="gad-page">

  <!-- =========================================================
       1. HERO
       ========================================================= -->
  <section class="gad-hero">
    <span class="gad-hero-glow gad-hero-glow--a" aria-hidden="true"></span>
    <span class="gad-hero-glow gad-hero-glow--b" aria-hidden="true"></span>
    <div class="gad-wrap">
      <div class="gad-hero-grid">
        <div class="gad-hero-content">
          <h1 class="gad-rv"><span class="gad-grad-text">Google Ads management</span> in Kerala for hospitals and businesses</h1>

          <p class="gad-hero-lead gad-rv" style="--i:1">
            Google Ads can bring enquiries the same week a campaign goes live. It can also waste a lot of money on clicks that never turn into anything. We set up and run campaigns around the actions that matter to your business, like a call to your appointment desk or a filled-in enquiry form, and we report on those numbers rather than on clicks. Digibeat manages these campaigns from Kozhikode for clients across Kerala and the Gulf.
          </p>

          <div class="gad-hero-actions gad-rv" style="--i:2">
            <div class="gad-btn-row">
              <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="gad-btn-primary">
                <span>Get a free Google Ads review</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>
              <span class="gad-btn-note">(for accounts already running ads)</span>
            </div>

            <div class="gad-hero-second">
              <span>Starting from scratch?</span>
              <a href="<?php echo esc_url(home_url('/contact/')); ?>">Plan your first campaign with us &rarr;</a>
            </div>
          </div>
        </div>

        <div class="gad-hero-visual gad-rv" style="--i:2">
          <div class="gad-hero-img-frame">
            <img src="<?php echo esc_url($tpl_uri . '/assets/images/google-ads.webp'); ?>" alt="Google Ads management in Kerala for hospitals and businesses" width="1200" height="900">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       2. WHAT WE SET UP
       ========================================================= -->
  <?php
  $setup_icons = array(
    '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/>',
    '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
    '<path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/>',
    '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
    '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/>',
    '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
  );
  ?>
  <section class="gad-sec gad-setup-sec">
    <div class="gad-wrap">
      <div class="gad-setup-layout">
        <div class="gad-setup-visual-col">
          <div class="gad-setup-head gad-rv">
            <h2>What we set up</h2>
            <p class="gad-setup-lead">
              Every campaign starts with clean tracking, targeted keywords, and ad copy built to turn local searches into real enquiries.
            </p>
          </div>
          <div class="gad-setup-img-frame gad-rv" style="--i:1">
            <img src="<?php echo esc_url($tpl_uri . '/assets/images/ads.webp'); ?>" alt="Google Ads campaign setup and conversion tracking" loading="lazy" width="1200" height="900">
          </div>
        </div>

        <div class="gad-setup-content-col">
          <div class="gad-toggles-list gad-rv" id="gadSetupList" style="--i:1">
            <?php foreach ($setup_items as $i => $item) : $is_first = ($i === 0); ?>
              <div class="gad-toggle-item<?php echo $is_first ? ' is-open' : ''; ?>">
                <button type="button" class="gad-toggle-btn" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>">
                  <span class="gad-toggle-num" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><?php echo $setup_icons[$i] ?? ''; ?></svg></span>
                  <span class="gad-toggle-title"><?php echo esc_html($item[0]); ?></span>
                  <span class="gad-toggle-icon" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                  </span>
                </button>
                <div class="gad-toggle-body"<?php echo $is_first ? ' style="max-height: none;"' : ''; ?>>
                  <div class="gad-toggle-content">
                    <?php echo esc_html($item[1]); ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       3. GOOGLE ADS FOR HOSPITALS AND CLINICS
       ========================================================= -->
  <section class="gad-sec gad-hospital-sec">
    <div class="gad-wrap">
      <div class="gad-sec-head gad-rv">
        <h2>Google Ads for hospitals and clinics</h2>
        <p class="gad-sec-lead">
          Hospitals use Google Ads for health camps, new departments, specialities they want to grow, and master health check-up packages. Healthcare ads have extra rules:
        </p>
      </div>

      <div class="gad-hospital-grid">
        <div class="gad-hospital-card gad-rv" style="--i:0">
          <div class="gad-hospital-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
          </div>
          <p>Online pharmacies in India need LegitScript certification before Google allows their ads (since April 2026).</p>
        </div>

        <div class="gad-hospital-card gad-rv" style="--i:1">
          <div class="gad-hospital-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
          </div>
          <p>Ads can’t promote prescription medicines.</p>
        </div>

        <div class="gad-hospital-card gad-rv" style="--i:2">
          <div class="gad-hospital-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
          </div>
          <p>Indian law, under the Drugs and Magic Remedies Act, restricts claims about curing certain conditions. This matters most for Ayurveda and wellness ads.</p>
        </div>
      </div>

      <div class="gad-hospital-footer gad-rv">
        <span class="gad-hospital-footer__icon" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
        <div>We check eligibility and wording before launch, so campaigns don’t get disapproved halfway through. For long-term visibility, we pair Google Ads with <a href="<?php echo esc_url(home_url('/services/seo/')); ?>">SEO for hospitals</a>.</div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       4. RUNNING THE ACCOUNT | BUDGET AND FEES
       ========================================================= -->
  <section class="gad-sec gad-split-sec">
    <div class="gad-wrap">
      <div class="gad-split-grid">

        <div class="gad-split-card gad-split-card--run gad-rv" style="--i:0">
          <div class="gad-split-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
          </div>
          <h2>Running the account</h2>
          <p>
            Each week we check search terms, add negative keywords, adjust bids and pause ads that aren’t working. Each month you get a report with spend, calls, enquiries, cost per enquiry and what we’re changing next, plus a short call to go through it.
          </p>
          <svg class="gad-pulse" viewBox="0 0 260 36" aria-hidden="true"><path d="M2 18 H70 L82 18 L92 4 L104 32 L114 12 L122 18 H170 L180 18 L190 6 L200 30 L208 18 H258"/></svg>
        </div>

        <div class="gad-split-card gad-split-card--fee gad-rv" style="--i:1">
          <div class="gad-split-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
          </div>
          <h2>Budget and fees</h2>
          <p>
            Your ad spend is paid directly to Google from your own account, which stays in your name, and you can log in and see everything at any time. Our management fee starts from ₹10,000 a month. For a local hospital or clinic campaign, we usually recommend an ad budget of at least ₹15,000 to 30,000 a month, so there’s enough data to learn from in the first few weeks. <a href="<?php echo esc_url(home_url('/package/')); ?>">See our packages.</a>
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       5. GOOGLE ADS QUESTIONS
       ========================================================= -->
  <section class="gad-sec gad-faq-sec border-top">
    <div class="gad-wrap">
      <div class="gad-sec-head">
        <h2>Google Ads questions</h2>
      </div>

      <div class="gad-faq-list" id="gadFaqList">
        <?php foreach ($faqs as $i => $faq) : $is_first = ($i === 0); ?>
          <div class="gad-faq-item<?php echo $is_first ? ' is-open' : ''; ?>">
            <button type="button" class="gad-faq-trigger" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>">
              <span class="gad-faq-question"><?php echo esc_html($faq[0]); ?></span>
              <span class="gad-faq-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
              </span>
            </button>
            <div class="gad-faq-content"<?php echo $is_first ? ' style="max-height: none;"' : ''; ?>>
              <div class="gad-faq-body">
                <?php echo $faq[1]; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- =========================================================
       6. BOTTOM CTA SECTION
       ========================================================= -->
  <section class="gad-sec gad-cta-sec">
    <div class="gad-wrap">
      <div class="gad-cta-card gad-rv">
        <div class="gad-cta-content">
          <h2>Ready to get enquiries from Google Ads?</h2>
          <p>
            Tell us about your hospital or business and whether you already run ads. We'll review your account or suggest a starting plan.
          </p>

          <div class="gad-cta-actions">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="gad-btn-cta">
              <span>Get a free Google Ads review</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>

          <div class="gad-cta-phone">
            <span class="gad-cta-wa">WhatsApp us directly &rarr; <span class="gad-phone-nowrap"><a href="https://wa.me/919526157470?text=Hi%20Digibeat%2C%20I%27m%20interested%20in%20Google%20Ads%20management." target="_blank" rel="noopener">+91&nbsp;95261&nbsp;57470</a></span></span>
            <span class="gad-cta-sep">&nbsp;&bull;&nbsp;</span>
            <span class="gad-cta-call"><span class="gad-phone-nowrap">Call <a href="tel:+919526157470">+91&nbsp;95261&nbsp;57470</a></span></span>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<script>
  (function () {
    function initAccordion(listSelector, itemSelector, btnSelector, bodySelector) {
      var list = document.querySelector(listSelector);
      if (!list) return;
      var items = list.querySelectorAll(itemSelector);
      if (!items.length) return;

      items.forEach(function (item) {
        var btn = item.querySelector(btnSelector);
        var body = item.querySelector(bodySelector);
        if (!btn || !body) return;

        btn.addEventListener('click', function () {
          var isOpen = item.classList.contains('is-open');

          items.forEach(function (sib) {
            if (sib !== item && sib.classList.contains('is-open')) {
              var sibBody = sib.querySelector(bodySelector);
              var sibBtn = sib.querySelector(btnSelector);
              if (sibBody) {
                sibBody.style.maxHeight = sibBody.scrollHeight + 'px';
                sibBody.offsetHeight;
                sib.classList.remove('is-open');
                if (sibBtn) sibBtn.setAttribute('aria-expanded', 'false');
                requestAnimationFrame(function () {
                  sibBody.style.maxHeight = '0px';
                });
              }
            }
          });

          if (isOpen) {
            body.style.maxHeight = body.scrollHeight + 'px';
            body.offsetHeight;
            item.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
            requestAnimationFrame(function () {
              body.style.maxHeight = '0px';
            });
          } else {
            item.classList.add('is-open');
            btn.setAttribute('aria-expanded', 'true');
            body.style.maxHeight = body.scrollHeight + 'px';
            var onEnd = function () {
              if (item.classList.contains('is-open')) {
                body.style.maxHeight = 'none';
              }
              body.removeEventListener('transitionend', onEnd);
            };
            body.addEventListener('transitionend', onEnd);
          }
        });
      });
    }

    // Fade sections in as they scroll into view
    function initReveal() {
      var els = document.querySelectorAll('.gad-page .gad-rv');
      document.querySelectorAll('.gad-hero .gad-rv').forEach(function (el) {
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

    function initAll() {
      initAccordion('#gadSetupList', '.gad-toggle-item', '.gad-toggle-btn', '.gad-toggle-body');
      initAccordion('#gadFaqList', '.gad-faq-item', '.gad-faq-trigger', '.gad-faq-content');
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