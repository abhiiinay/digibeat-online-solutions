<?php
/**
 * Template Name: Services - Social Media & Meta Ads
 * Slug: social-media
 * URL: /services/social-media/
 *
 * Social media management and Meta ads in Kozhikode for businesses and hospitals
 */
$pageTitle   = "Social Media Management & Meta Ads in Kozhikode for Businesses and Hospitals — Digibeat";
$pageDesc    = "Social media management and Meta ads in Kozhikode. Monthly content calendars, post designs, reels, captions in English and Malayalam, and high-conversion Meta ads.";
$active_page = 'services';

include get_template_directory() . '/header.php';

$tpl_uri = get_template_directory_uri();
$wa_link = 'https://wa.me/919526157470?text=Hi%20Digibeat%2C%20I%27m%20interested%20in%20Social%20Media%20Management%20and%20Meta%20Ads.';

/* Gallery items: [lightbox image, thumbnail image] */
$gallery = array(
  array('edhini.jpg', 'edhini.jpg'),
  array('edhini-1.jpg', 'edhini-1.jpg'),
  array('edhini-2.jpg', 'edhini-2.jpg'),
  array('edhini-3.jpg', 'edhini-3.jpg'),
  array('edhini-4.jpg', 'edhini-4.jpg'),
  array('edhini-5.jpg', 'edhini-5.jpg'),
  array('edhini-6.jpg', 'edhini-6.jpg'),
  array('ramadan-hours.jpg', 'ramadan-hours.webp'),
  array('tree-1.jpg', 'tree-1.jpg'),
  array('tree-2.jpg', 'tree-2.jpg'),
  array('tree3.jpg', 'tree3.jpg'),
  array('tree-4.jpg', 'tree-4.jpg'),
  array('tree-5.jpg', 'tree-5.jpg'),
  array('tree-6.jpg', 'tree-6.jpg'),
  array('tree-7.jpg', 'tree-7.jpg'),
  array('tree-8.jpg', 'tree-8.jpg'),
);

/* FAQ items: [question, answer HTML] */
$faqs = array(
  array('How many posts a month?',
    'We’d rather post fewer, better posts than fill a quota. Typically 12 to 16 well-crafted posts and reels per month deliver far higher reach, engagement and enquiries than daily low-effort graphics.'),
  array('Do you reply to comments and messages?',
    'Yes, on working days and during working hours. We answer general inquiries with approved responses and immediately route booking leads and serious customer questions directly to your phone or WhatsApp.'),
  array('Which platforms do you manage?',
    'Instagram and Facebook as standard. We also manage and publish content across LinkedIn company pages, YouTube Shorts, and Google Business Profile updates.'),
  array('Who owns the accounts and the designs?',
    'You do. The accounts stay in your name and we work through the partner or admin access you give us in Meta Business Suite. All published designs, footage and creatives belong entirely to you.'),
  array('Is the ad budget included?',
    'No. Ad budget is paid directly to Meta from your own payment card and is separate from our management fee. We agree on the ad amount with you before any campaign goes live.'),
  array('How much should I spend on ads?',
    'We suggest starting small (e.g. ₹300 to ₹500 per day), discovering what each enquiry costs in your specific local area, and raising the budget once the cost per lead is proven and steady.'),
  array('Can I take Meta ads without social media management?',
    'Yes. If you already produce your own organic posts or only need targeted patient and customer acquisition campaigns on Instagram, Facebook and WhatsApp, we can run your Meta ads as a standalone service.'),
  array('Who owns the ad account?',
    'You do. The ad account, the Meta Pixel, and the accumulated audience data sit inside your own Meta Business account. If you ever stop working with us, they stay with you.'),
  array('Do you guarantee leads from ads?',
    'No. Anyone who guarantees an exact number of leads is misleading you. Lead volume depends on your offer, your geographic market and your daily budget. What we guarantee is rigorous testing, reporting the real cost of each enquiry every month, and changing ads when costs rise.'),
  array('How much does it cost?',
    'Social media management starts from ₹10,000 per month depending on posting frequency, custom video shooting, and ad management scope. You can review our full plans on our <a href="' . esc_url(home_url('/package/')) . '">packages page</a>.'),
  array('Is there a minimum contract?',
    'We recommend a 3-month minimum term and a standard 30-day notice period. Building algorithmic momentum, establishing your visual identity, and testing advertising creative takes 60 to 90 days to achieve compounding growth.'),
  array('How soon will we see a difference?',
    'A consistent look and a regular publishing schedule show in the first month. Growth in followers and messages builds over a few months, and builds significantly faster when paired with targeted Meta ads.'),
);
?>

<style>
  :root {
    --smm-bg: #FFFFFF;
    --smm-bg-soft: #FFFFFF;
    --smm-bg-alt: #FFFFFF;
    --smm-ink: #0B1324;
    --smm-body: #475569;
    --smm-muted: #64748B;
    --smm-primary: #4F46E5;
    --smm-primary-hover: #4338CA;
    --smm-primary-soft: #EEF2FF;
    --smm-primary-border: rgba(79, 70, 229, 0.18);
    --smm-meta: #0081FB;
    --smm-meta-soft: #EBF5FF;
    --smm-insta: #E1306C;
    --smm-wa: #25D366;
    --smm-wa-soft: #E8FBF0;
    --smm-line: #E2E8F0;
    --smm-card: #FFFFFF;
    --smm-shadow: 0 4px 20px rgba(11, 19, 36, 0.05);
    --smm-shadow-lg: 0 18px 40px -12px rgba(11, 19, 36, 0.09);
    --smm-radius: 20px;
  }

  .smm-page {
    background-color: var(--smm-bg);
    color: var(--smm-ink);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
    overflow-x: clip;
    line-height: 1.6;
  }
  .smm-page * {
    box-sizing: border-box;
  }

  .smm-wrap {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }

  .smm-hero .smm-wrap,
  .smm-marquee-sec .smm-wrap,
  .smm-included-sec .smm-wrap,
  .smm-ads-sec .smm-wrap,
  .smm-process-sec .smm-wrap,
  .smm-hospital-sec .smm-wrap,
  .smm-report-sec .smm-wrap,
  .smm-faq-sec .smm-wrap,
  .smm-cta-sec .smm-wrap {
    max-width: 1440px;
  }

  .smm-sec {
    padding: 96px 0;
    position: relative;
    background-color: #FFFFFF;
  }
  .smm-sec.alt {
    background-color: #FFFFFF;
  }
  .smm-hospital-sec {
    background-color: #FFFFFF;
  }
  .smm-sec.border-top {
    border-top: 1px solid var(--smm-line);
  }
  .smm-sec.border-bottom {
    border-bottom: 1px solid var(--smm-line);
  }

  .smm-sec-head {
    max-width: 820px;
    margin: 0 auto 52px;
    text-align: center;
  }
  .smm-sec-head.align-left {
    text-align: left;
    margin-left: 0;
    margin-right: 0;
  }
  .smm-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: var(--smm-primary);
    background: var(--smm-primary-soft);
    padding: 6px 14px;
    border-radius: 999px;
    margin-bottom: 18px;
    border: 1px solid var(--smm-primary-border);
  }
  .smm-eyebrow.meta {
    color: var(--smm-meta);
    background: var(--smm-meta-soft);
    border-color: rgba(0, 129, 251, 0.2);
  }
  .smm-eyebrow.health {
    color: #059669;
    background: #ECFDF5;
    border-color: rgba(5, 150, 105, 0.2);
  }
  .smm-sec-head h2 {
    font-size: clamp(30px, 3.8vw, 44px);
    font-weight: 800;
    line-height: 1.18;
    color: var(--smm-ink);
    letter-spacing: -0.025em;
    margin: 0 0 16px;
  }
  .smm-sec-lead {
    font-size: clamp(16px, 1.4vw, 18.5px);
    line-height: 1.62;
    color: var(--smm-body);
    margin: 0;
  }

  /* =========================================================
     1. HERO SECTION
     ========================================================= */
  .smm-hero {
    padding: 120px 0 84px;
    background: radial-gradient(circle at 80% 20%, rgba(79, 70, 229, 0.06) 0%, transparent 60%),
                radial-gradient(circle at 10% 80%, rgba(225, 48, 108, 0.04) 0%, transparent 50%),
                #FFFFFF;
    border-bottom: 1px solid var(--smm-line);
    position: relative;
  }
  .smm-hero-inner {
    max-width: 1360px;
    margin: 0 auto;
    text-align: left;
  }
  .smm-hero-grid {
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    gap: 48px;
    align-items: center;
  }
  .smm-hero-copy {
    min-width: 0;
  }
  .smm-hero-visual {
    position: relative;
    min-width: 0;
    width: 100%;
  }
  .smm-hero-visual img {
    position: relative;
    z-index: 1;
    display: block;
    width: 100%;
    height: auto;
    border-radius: 24px;
    border: 1px solid var(--smm-line);
    box-shadow: 0 24px 56px -16px rgba(11, 19, 36, 0.22);
  }
  .smm-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 8px 18px;
    border-radius: 999px;
    background: #FFFFFF;
    border: 1px solid var(--smm-line);
    box-shadow: 0 2px 8px rgba(11, 19, 36, 0.04);
    font-size: 13px;
    font-weight: 600;
    color: var(--smm-ink);
    margin-bottom: 26px;
  }
  .smm-hero-badge .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #E1306C;
    box-shadow: 0 0 0 3px rgba(225, 48, 108, 0.2);
  }
  .smm-hero h1 {
    font-size: clamp(32px, 4vw, 52px);
    font-weight: 800;
    line-height: 1.14;
    letter-spacing: -0.03em;
    color: var(--smm-ink);
    margin: 0 0 24px;
  }
  .smm-gradient-text,
  .smm-hero h1 .smm-gradient-text {
    background: linear-gradient(135deg, #1E293B 0%, #4F46E5 50%, #E1306C 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    color: transparent;
    display: inline;
  }
  .smm-hero-lead {
    font-size: clamp(17px, 1.5vw, 19.5px);
    line-height: 1.68;
    color: var(--smm-body);
    margin: 0 0 36px;
    max-width: 620px;
  }

  /* Hero Actions */
  .smm-hero-actions {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 0;
  }
  .smm-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--smm-primary);
    color: #FFFFFF;
    padding: 16px 28px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.24s ease;
    box-shadow: 0 8px 24px rgba(79, 70, 229, 0.25);
  }
  .smm-btn-primary:hover {
    background: var(--smm-primary-hover);
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(79, 70, 229, 0.32);
    color: #FFFFFF;
  }
  .smm-btn-primary svg {
    transition: transform 0.2s ease;
  }
  .smm-btn-primary:hover svg {
    transform: translateX(3px);
  }
  .smm-hero-second {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    font-size: 15.5px;
    color: var(--smm-body);
  }
  .smm-hero-second a {
    color: var(--smm-ink);
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
    transition: color 0.2s;
  }
  .smm-hero-second a:hover {
    color: var(--smm-primary);
  }

  /* Stats / Numbers Counter Strip (3 in 1 row on mobile) */
  .smm-numbers-strip {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 32px;
    max-width: 860px;
    margin: 56px auto 0;
    padding-top: 36px;
    border-top: 1px solid var(--smm-line);
    text-align: center;
    width: 100%;
  }
  .smm-num-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    min-width: 0;
  }
  .smm-num-item:not(:last-child)::after {
    content: "";
    position: absolute;
    right: -16px;
    top: 20%;
    height: 60%;
    width: 1px;
    background: var(--smm-line);
  }
  .smm-num-value {
    font-size: clamp(38px, 4.2vw, 56px);
    font-weight: 800;
    line-height: 1;
    letter-spacing: -0.035em;
    color: var(--smm-ink);
    font-variant-numeric: tabular-nums;
    margin-bottom: 8px;
    white-space: nowrap;
  }
  .smm-num-label {
    font-size: 14.5px;
    font-weight: 600;
    color: var(--smm-muted);
    letter-spacing: -0.01em;
  }

  /* =========================================================
     2. FULL-LENGTH SCROLLING BAND (ALL SOCIAL MEDIA ICONS)
     ========================================================= */
  .smm-marquee-sec {
    padding: 34px 0;
    background: #0B1324;
    overflow: hidden;
    position: relative;
  }
  .smm-marquee-sec::before,
  .smm-marquee-sec::after {
    content: "";
    position: absolute;
    top: 0;
    bottom: 0;
    width: 100px;
    z-index: 2;
    pointer-events: none;
  }
  .smm-marquee-sec::before {
    left: 0;
    background: linear-gradient(90deg, #0B1324 0%, transparent 100%);
  }
  .smm-marquee-sec::after {
    right: 0;
    background: linear-gradient(270deg, #0B1324 0%, transparent 100%);
  }
  .smm-marquee-track {
    display: flex;
    width: max-content;
    animation: smmMarqueeScroll 32s linear infinite;
  }
  .smm-marquee-track:hover {
    animation-play-state: paused;
  }
  @keyframes smmMarqueeScroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
  }
  .smm-marquee-list {
    display: flex;
    align-items: center;
    gap: 40px;
    padding-right: 40px;
  }
  .smm-marquee-item {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 10px 20px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 999px;
    color: #FFFFFF;
    font-size: 14.5px;
    font-weight: 600;
    white-space: nowrap;
    transition: all 0.2s ease;
  }
  .smm-marquee-item:hover {
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
  }
  .smm-icon-wrap {
    width: 26px;
    height: 26px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  /* =========================================================
     3. WHAT'S INCLUDED (BENTO TILE GRID)
     ========================================================= */
  .smm-inc-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    max-width: 1240px;
    margin: 0 auto;
  }
  .smm-inc-tile {
    --c: #94A3B8;
    --cs: #F1F5F9;
    position: relative;
    background: #FFFFFF;
    border: 1px solid var(--smm-line);
    border-radius: 20px;
    padding: 28px;
    overflow: hidden;
    box-shadow: var(--smm-shadow);
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
  }
  .smm-inc-tile::after {
    content: "";
    position: absolute;
    left: 0; right: 0; bottom: 0;
    height: 3px;
    background: var(--c);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform .35s ease;
  }
  .smm-inc-tile:hover {
    transform: translateY(-4px);
    box-shadow: var(--smm-shadow-lg);
    border-color: var(--c);
  }
  .smm-inc-tile:hover::after { transform: scaleX(1); }
  .smm-inc-num {
    position: absolute;
    top: 14px; right: 22px;
    font-size: 54px;
    font-weight: 800;
    letter-spacing: -.04em;
    line-height: 1;
    color: #E8ECF1;
    user-select: none;
  }
  .smm-inc-icon {
    position: relative;
    width: 48px; height: 48px;
    border-radius: 14px;
    background: var(--cs);
    color: var(--c);
    display: grid;
    place-items: center;
    margin-bottom: 20px;
    transition: background .2s, color .2s;
  }
  .smm-inc-tile:hover .smm-inc-icon { background: var(--c); color: #fff; }
  .smm-inc-tile h3 {
    position: relative;
    font-size: 18.5px;
    font-weight: 800;
    line-height: 1.3;
    color: var(--smm-ink);
    margin: 0 0 8px;
    letter-spacing: -.01em;
  }
  .smm-inc-tile p {
    position: relative;
    font-size: 14.5px;
    line-height: 1.62;
    color: var(--smm-body);
    margin: 0;
  }

  /* Featured Meta Ads tile */
  .smm-inc-tile.featured {
    grid-column: span 2;
    background: linear-gradient(135deg, #0B1324 0%, #0F1D3D 100%);
    border-color: transparent;
    --c: #94A3B8;
    --cs: rgba(255,255,255,.08);
  }
  .smm-inc-tile.featured h3 { color: #fff; font-size: 22px; }
  .smm-inc-tile.featured p  { color: #CBD5E1; max-width: 520px; }
  .smm-inc-tile.featured .smm-inc-num { color: rgba(255,255,255,.07); }
  .smm-inc-tile.featured .smm-inc-icon { color: #CBD5E1; }
  .smm-inc-tile.featured::before {
    content: "";
    position: absolute;
    right: -80px; bottom: -100px;
    width: 320px; height: 320px;
    background: radial-gradient(circle, rgba(0,129,251,.4) 0%, transparent 70%);
  }
  .smm-inc-chips {
    position: relative;
    display: flex; gap: 8px; flex-wrap: wrap;
    margin-top: 18px;
  }
  .smm-inc-chips span {
    font-size: 12.5px; font-weight: 600;
    padding: 5px 12px;
    border-radius: 999px;
    color: #fff;
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.16);
  }

  /* Wide report strip */
  .smm-inc-tile.wide {
    grid-column: span 3;
    display: flex;
    align-items: center;
    gap: 24px;
  }
  .smm-inc-tile.wide .smm-inc-icon { margin-bottom: 0; flex-shrink: 0; }
  .smm-inc-tile.wide .smm-inc-num { display: none; }

  /* =========================================================
     4. META ADS (HALF BACKGROUND + CARDS + CALLOUTS)
     ========================================================= */
  .smm-ads-sec {
    position: relative;
    background: #FFFFFF;
    overflow: hidden;
  }
  .smm-ads-sec::before {
    content: "";
    position: absolute;
    left: 0; right: 0; top: 0;
    height: 560px;
    background:
      radial-gradient(circle at 88% 0%, rgba(0,129,251,.38) 0%, transparent 55%),
      radial-gradient(circle at 4% 100%, rgba(225,48,108,.20) 0%, transparent 50%),
      linear-gradient(135deg, #0B1324 0%, #0F1D3D 100%);
  }
  .smm-ads-sec .smm-wrap { position: relative; z-index: 1; }
  .smm-ads-sec .smm-sec-head h2 { color: #FFFFFF; }
  .smm-ads-sec .smm-sec-lead { color: #CBD5E1; }
  .smm-ads-sec .smm-eyebrow.meta {
    color: #7CC0FF;
    background: rgba(255,255,255,.08);
    border-color: rgba(255,255,255,.2);
  }
  .smm-ads-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    max-width: 1240px;
    margin: 0 auto 36px;
  }
  .smm-ad-card {
    background: #FFFFFF;
    border: 1px solid var(--smm-line);
    border-radius: 18px;
    padding: 28px;
    box-shadow: 0 18px 40px -14px rgba(11, 19, 36, 0.28);
    display: flex;
    flex-direction: column;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
  }
  .smm-ad-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--smm-shadow-lg);
    border-color: rgba(0, 129, 251, 0.25);
  }
  .smm-ad-card h3 {
    font-size: 19px;
    font-weight: 800;
    color: var(--smm-ink);
    margin: 0 0 10px;
    line-height: 1.3;
  }
  .smm-ad-card p {
    font-size: 14.5px;
    line-height: 1.62;
    color: var(--smm-body);
    margin: 0;
  }

  /* 2 Meta Ads Highlight Callouts */
  .smm-ads-callouts {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
    max-width: 1240px;
    margin: 0 auto;
  }
  .smm-callout-box {
    background: #FFFFFF;
    border: 1px solid var(--smm-line);
    border-left: 4px solid var(--smm-meta);
    border-radius: 16px;
    padding: 26px 28px;
    box-shadow: var(--smm-shadow);
  }
  .smm-callout-box.honesty {
    border-left-color: var(--smm-primary);
  }
  .smm-callout-box p {
    font-size: 14.5px;
    line-height: 1.6;
    color: var(--smm-body);
    margin: 0;
  }

  /* =========================================================
     5. HOW A MONTH RUNS (STEPS CARDS GRID)
     ========================================================= */
  .smm-process-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    max-width: 1240px;
    margin: 0 auto;
  }
  .smm-process-card {
    background: transparent;
    border: none;
    border-radius: 0;
    padding: 8px 28px 0 0;
    display: flex;
    flex-direction: column;
    box-shadow: none;
  }
  .smm-process-card-icon {
    width: 44px;
    height: 44px;
    color: var(--smm-ink);
    display: flex;
    align-items: center;
    justify-content: flex-start;
    margin-bottom: 26px;
    flex-shrink: 0;
  }
  .smm-process-card-icon svg {
    width: 44px;
    height: 44px;
    stroke-width: 1.6;
    stroke-linecap: square;
    stroke-linejoin: miter;
  }
  .smm-process-card h3 {
    font-size: 22px;
    font-weight: 700;
    color: var(--smm-ink);
    margin: 0 0 14px;
    line-height: 1.3;
    letter-spacing: -0.01em;
  }
  .smm-process-card p {
    font-size: 16px;
    line-height: 1.65;
    color: #1F2937;
    margin: 0;
    flex: 1;
  }
  .smm-process-card::after {
    content: "";
    display: block;
    height: 2px;
    background: var(--smm-ink);
    margin-top: 30px;
  }

  /* =========================================================
     5.5 SOCIAL MEDIA POSTS GALLERY
     ========================================================= */
  .smm-gallery-sec {
    padding: 96px 0;
    background: #FFFFFF;
  }
  .smm-gallery-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    max-width: 1240px;
    margin: 0 auto;
  }
  .smm-gallery-item {
    position: relative;
    border-radius: 18px;
    overflow: hidden;
    background: #0B1324;
    aspect-ratio: 1 / 1;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(11, 19, 36, 0.06);
    border: 1px solid var(--smm-line);
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease, border-color 0.3s ease;
  }
  .smm-gallery-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 36px rgba(11, 19, 36, 0.16);
    border-color: var(--smm-primary-border);
  }
  .smm-gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
  }
  .smm-gallery-item:hover img {
    transform: scale(1.06);
  }
  .smm-gallery-overlay {
    position: absolute;
    inset: 0;
    background: rgba(11, 19, 36, 0.45);
    opacity: 0;
    transition: opacity 0.25s ease;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .smm-gallery-item:hover .smm-gallery-overlay {
    opacity: 1;
  }
  .smm-gallery-zoom {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #FFFFFF;
    color: var(--smm-ink);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    transform: scale(0.85);
    transition: transform 0.25s ease;
  }
  .smm-gallery-item:hover .smm-gallery-zoom {
    transform: scale(1);
  }

  /* Gallery Lightbox Modal */
  .smm-modal {
    position: fixed;
    inset: 0;
    background: rgba(11, 19, 36, 0.88);
    backdrop-filter: blur(8px);
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 24px;
    opacity: 0;
    transition: opacity 0.25s ease;
  }
  .smm-modal.is-active {
    display: flex;
    opacity: 1;
  }
  .smm-modal-dialog {
    position: relative;
    max-width: 640px;
    max-height: 90vh;
    border-radius: 20px;
    overflow: hidden;
    background: #0B1324;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.5);
    animation: smmModalPop 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  }
  @keyframes smmModalPop {
    0% { transform: scale(0.92); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
  }
  .smm-modal-dialog img {
    width: 100%;
    height: auto;
    max-height: 85vh;
    object-fit: contain;
    display: block;
    background: #050B16;
  }
  .smm-modal-close {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(11, 19, 36, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.2s;
    z-index: 10;
  }
  .smm-modal-close:hover {
    background: #0B1324;
  }

  /* =========================================================
     6. SOCIAL MEDIA FOR HOSPITALS & CLINICS
     ========================================================= */
  .smm-hospital-card {
    display: grid;
    grid-template-columns: 0.82fr 1.18fr;
    background: #FFFFFF;
    border: 1px solid var(--smm-line);
    border-radius: 28px;
    max-width: 1120px;
    margin: 0 auto;
    box-shadow: 0 24px 60px -20px rgba(11, 19, 36, 0.18);
    position: relative;
    overflow: hidden;
  }
  /* Left dark panel */
  .smm-hospital-side {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 56px 44px;
    background: linear-gradient(135deg, #0B1324 0%, #111827 100%);
    overflow: hidden;
  }
  .smm-hospital-side::before {
    content: "";
    position: absolute;
    top: -30%;
    left: -30%;
    width: 380px;
    height: 380px;
    background: radial-gradient(circle, rgba(16, 185, 129, 0.28) 0%, transparent 70%);
    pointer-events: none;
  }
  .smm-hospital-side::after {
    content: "";
    position: absolute;
    bottom: -30%;
    right: -30%;
    width: 380px;
    height: 380px;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.24) 0%, transparent 70%);
    pointer-events: none;
  }
  .smm-hospital-icon {
    position: relative;
    z-index: 1;
    width: 68px;
    height: 68px;
    border-radius: 20px;
    display: grid;
    place-items: center;
    color: #6EE7B7;
    background: rgba(16, 185, 129, 0.12);
    border: 1px solid rgba(110, 231, 183, 0.3);
    margin-bottom: 28px;
  }
  .smm-hospital-side h3 {
    position: relative;
    z-index: 1;
    font-size: clamp(24px, 2.5vw, 32px);
    font-weight: 800;
    color: #FFFFFF;
    margin: 0;
    line-height: 1.25;
    letter-spacing: -0.02em;
  }
  .smm-hospital-side h3::after {
    content: "";
    display: block;
    width: 56px;
    height: 4px;
    border-radius: 4px;
    margin-top: 22px;
    background: linear-gradient(90deg, #10B981 0%, #3B82F6 100%);
  }
  /* Right content panel */
  .smm-hospital-content {
    position: relative;
    display: flex;
    align-items: center;
    padding: 56px 52px;
    background-image: radial-gradient(#E2E8F0 1.2px, transparent 1.2px);
    background-size: 20px 20px;
    background-position: top right;
    background-repeat: no-repeat;
  }
  .smm-hospital-content p {
    position: relative;
    font-size: 16.5px;
    line-height: 1.85;
    color: var(--smm-body);
    margin: 0;
  }
  .smm-hospital-content p::first-line {
    color: var(--smm-ink);
    font-weight: 600;
  }
  .smm-hospital-content a {
    color: var(--smm-primary);
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
  }

  /* =========================================================
     7. WHAT YOU SEE EVERY MONTH
     ========================================================= */
  .smm-report-sec {
    position: relative;
    background-color: #FFFFFF;
  }
  .smm-report-layout {
    display: grid;
    grid-template-columns: 1fr 1.22fr;
    gap: 48px;
    align-items: start;
    max-width: 1240px;
    margin: 0 auto;
  }
  .smm-report-visual-col {
    position: sticky;
    top: 96px;
  }
  .smm-report-img-frame {
    background: transparent;
    border: none;
    border-radius: 20px;
    overflow: hidden;
  }
  .smm-report-img-frame img {
    width: 100%;
    height: auto;
    display: block;
    border-radius: 20px;
    object-fit: cover;
    box-shadow: 0 12px 32px rgba(11, 19, 36, 0.07);
    border: 1px solid var(--smm-line);
  }
  .smm-report-content-col {
    width: 100%;
    min-width: 0;
  }
  .smm-report-toggles {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 12px;
    width: 100%;
    margin: 0 0 24px;
    padding: 0;
  }
  .smm-report-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 20px 16px 16px;
    background: #FFFFFF;
    border: 1px solid var(--smm-line);
    border-radius: 14px;
    transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
  }
  .smm-report-item:hover {
    border-color: rgba(79, 70, 229, 0.35);
    transform: translateX(4px);
    box-shadow: 0 10px 24px -16px rgba(11, 19, 36, 0.3);
  }
  .smm-report-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    background: rgba(79, 70, 229, 0.08);
    color: var(--smm-primary);
    transition: background 0.2s ease, color 0.2s ease;
  }
  .smm-report-item:hover .smm-report-icon {
    background: var(--smm-primary);
    color: #FFFFFF;
  }
  .smm-report-title {
    font-size: clamp(16px, 1.4vw, 18px);
    font-weight: 600;
    line-height: 1.4;
    color: var(--smm-ink);
    letter-spacing: -0.01em;
  }
  .smm-report-footer-card {
    background: #FFFFFF;
    border: 1px solid var(--smm-line);
    border-radius: 14px;
    padding: 18px 24px;
    font-size: 14.5px;
    line-height: 1.6;
    color: var(--smm-body);
    box-shadow: var(--smm-shadow);
  }
  .smm-report-footer-card strong {
    color: var(--smm-ink);
  }

  /* =========================================================
     8. FAQ SECTION (SMOOTH ACCORDION TOGGLE)
     ========================================================= */
  .smm-faq-sec {
    padding: 96px 0;
    background: #FFFFFF;
  }
  .smm-faq-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-width: 980px;
    margin: 0 auto;
  }
  .smm-faq-item {
    background: #FFFFFF;
    border: 1px solid var(--smm-line);
    border-radius: 14px;
    overflow: hidden;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
  }
  .smm-faq-item.is-open {
    border-color: var(--smm-primary);
    box-shadow: 0 6px 20px rgba(79, 70, 229, 0.08);
  }
  .smm-faq-trigger {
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
  .smm-faq-trigger:hover {
    background: rgba(248, 250, 252, 0.7);
  }
  .smm-faq-question {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--smm-ink);
    margin: 0;
    line-height: 1.4;
    transition: color 0.2s ease;
  }
  .smm-faq-item.is-open .smm-faq-question {
    color: var(--smm-primary);
  }
  .smm-faq-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--smm-bg-soft);
    border: 1px solid var(--smm-line);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: var(--smm-ink);
    transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1), background 0.2s, border-color 0.2s;
  }
  .smm-faq-item.is-open .smm-faq-icon {
    transform: rotate(45deg);
    background: var(--smm-primary-soft);
    border-color: var(--smm-primary-border);
    color: var(--smm-primary);
  }
  .smm-faq-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.32s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .smm-faq-body {
    padding: 0 24px 22px;
    font-size: 15px;
    line-height: 1.68;
    color: var(--smm-body);
  }
  .smm-faq-body a {
    color: var(--smm-primary);
    font-weight: 600;
    text-decoration: underline;
  }

  /* =========================================================
     9. BOTTOM CTA SECTION
     ========================================================= */
  .smm-cta-sec {
    padding: 96px 0 110px;
    background: #FFFFFF;
  }
  .smm-cta-card {
    background: linear-gradient(135deg, #0B1324 0%, #111827 100%);
    border-radius: 24px;
    padding: 72px 48px;
    text-align: center;
    color: #FFFFFF;
    position: relative;
    overflow: hidden;
    box-shadow: 0 24px 60px -12px rgba(11, 19, 36, 0.25);
  }
  .smm-cta-card::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(79, 70, 229, 0.22) 0%, transparent 70%);
    pointer-events: none;
  }
  .smm-cta-card::after {
    content: "";
    position: absolute;
    bottom: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(225, 48, 108, 0.18) 0%, transparent 70%);
    pointer-events: none;
  }
  .smm-cta-content {
    position: relative;
    z-index: 2;
    max-width: 1000px;
    margin: 0 auto;
  }
  .smm-cta-card h2 {
    font-size: clamp(32px, 3.8vw, 46px);
    font-weight: 600;
    line-height: 1.18;
    color: #FFFFFF;
    margin: 0 0 20px;
    letter-spacing: -0.025em;
  }
  .smm-cta-card p {
    font-size: clamp(16.5px, 1.5vw, 19px);
    line-height: 1.65;
    color: #CBD5E1;
    margin: 0 auto 38px;
  }
  .smm-cta-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 26px;
  }
  .smm-btn-cta {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--smm-primary);
    color: #FFFFFF;
    padding: 16px 32px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.24s ease;
    box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35);
  }
  .smm-btn-cta:hover {
    background: #4338CA;
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(79, 70, 229, 0.45);
    color: #FFFFFF;
  }
  .smm-cta-phone {
    font-size: 15px;
    color: #94A3B8;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 6px 12px;
  }
  .smm-cta-phone a,
  .smm-phone-nowrap {
    color: #FFFFFF;
    font-weight: 600;
    text-decoration: underline;
    white-space: nowrap !important;
    display: inline-block;
  }
  .smm-cta-wa {
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
  }
  .smm-cta-call {
    display: inline-flex;
    align-items: center;
    white-space: nowrap !important;
  }
  .smm-cta-sep {
    display: inline;
  }

  /* =========================================================
     RESPONSIVE STYLES
     ========================================================= */
  @media (max-width: 1024px) {
    .smm-hero-inner { text-align: center; }
    .smm-hero-grid {
      grid-template-columns: 1fr;
      gap: 40px;
    }
    .smm-hero-lead { margin-left: auto; margin-right: auto; }
    .smm-hero-actions { justify-content: center; }
    .smm-hero-visual {
      max-width: 720px;
      margin: 0 auto;
      width: 100%;
    }
    .smm-process-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .smm-report-layout {
      grid-template-columns: 1fr;
      gap: 36px;
    }
    .smm-report-visual-col {
      position: static;
      max-width: 540px;
      margin: 0 auto;
      width: 100%;
    }
    .smm-gallery-grid {
      grid-template-columns: repeat(3, 1fr);
    }
    .smm-ads-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .smm-ads-sec::before { height: 520px; }
    .smm-inc-grid { grid-template-columns: repeat(2, 1fr); }
    .smm-inc-tile.featured, .smm-inc-tile.wide { grid-column: span 2; }
  }

  @media (max-width: 768px) {
    .smm-wrap {
      padding: 0 20px;
    }
    .smm-sec {
      padding: 56px 0;
    }
    .smm-sec-head {
      margin-bottom: 32px;
    }
    .smm-sec-head h2 {
      font-size: clamp(23px, 6vw, 30px);
      margin-bottom: 10px;
    }
    .smm-sec-lead {
      font-size: 15px;
      line-height: 1.6;
    }
    .smm-eyebrow {
      font-size: 11px;
      padding: 5px 12px;
      margin-bottom: 12px;
    }

    /* Hero */
    .smm-hero {
      padding: 68px 0 44px;
    }
    .smm-hero-badge {
      font-size: 11.5px;
      padding: 6px 14px;
      margin-bottom: 18px;
      line-height: 1.35;
      display: inline-flex;
      text-align: left;
      max-width: 100%;
    }
    .smm-hero h1 {
      font-size: clamp(25px, 6.4vw, 36px);
      line-height: 1.2;
      margin-bottom: 16px;
    }
    .smm-hero-lead {
      font-size: 15px;
      line-height: 1.65;
      margin-bottom: 26px;
    }
    .smm-hero-grid { gap: 30px; }
    .smm-hero-visual img { border-radius: 16px; }
    .smm-hero-actions {
      flex-direction: column;
      width: 100%;
      gap: 14px;
      margin-bottom: 0;
    }
    .smm-numbers-strip { margin-top: 36px !important; }
    .smm-btn-primary {
      width: 100%;
      justify-content: center;
      padding: 14px 22px;
      font-size: 15px;
    }
    .smm-hero-second {
      flex-direction: column;
      gap: 8px;
      text-align: center;
      font-size: 13.5px;
      width: 100%;
    }
    .smm-hero-second .sep {
      display: none;
    }

    /* 3 numbers in 1 line on mobile */
    .smm-numbers-strip {
      display: grid !important;
      grid-template-columns: repeat(3, 1fr) !important;
      gap: 8px !important;
      padding-top: 22px;
      margin-top: 24px;
      width: 100%;
    }
    .smm-num-item {
      padding: 0 4px;
      min-width: 0;
    }
    .smm-num-item:not(:last-child)::after {
      display: block;
      right: -4px;
      top: 15%;
      height: 70%;
      width: 1px;
      background: var(--smm-line);
    }
    .smm-num-value {
      font-size: clamp(20px, 6vw, 30px) !important;
      margin-bottom: 4px;
      white-space: nowrap;
    }
    .smm-num-label {
      font-size: clamp(10px, 2.7vw, 12px) !important;
      line-height: 1.25;
      text-align: center;
      word-break: normal;
    }

    /* Marquee Band on Mobile */
    .smm-marquee-sec {
      padding: 22px 0;
    }
    .smm-marquee-sec::before,
    .smm-marquee-sec::after {
      width: 32px;
    }
    .smm-marquee-list {
      gap: 20px;
      padding-right: 20px;
    }
    .smm-marquee-item {
      padding: 8px 14px;
      font-size: 13px;
      gap: 8px;
    }
    .smm-icon-wrap {
      width: 20px;
      height: 20px;
    }
    .smm-icon-wrap svg {
      width: 18px;
      height: 18px;
    }

    /* What's included tiles */
    .smm-inc-grid { grid-template-columns: 1fr; gap: 14px; }
    .smm-inc-tile, .smm-inc-tile.featured, .smm-inc-tile.wide { grid-column: span 1; padding: 20px 18px; border-radius: 16px; }
    .smm-inc-tile.wide { align-items: flex-start; gap: 14px; }
    .smm-inc-tile h3 { font-size: 17px; }
    .smm-inc-tile.featured h3 { font-size: 19px; }
    .smm-inc-tile p { font-size: 14px; }
    .smm-inc-num { font-size: 40px; }

    /* Meta ads */
    .smm-ads-sec::before { height: 430px; }
    .smm-ads-grid,
    .smm-ads-callouts {
      grid-template-columns: 1fr;
      gap: 14px;
    }
    .smm-ad-card {
      padding: 20px 18px;
      border-radius: 14px;
    }
    .smm-ad-card h3 {
      font-size: 17px;
      margin-bottom: 8px;
    }
    .smm-ad-card p {
      font-size: 14px;
      line-height: 1.55;
    }
    .smm-callout-box {
      padding: 20px 18px;
      border-radius: 14px;
    }
    .smm-callout-box p {
      font-size: 13.5px;
      line-height: 1.55;
    }

    /* How a month runs (Cards Grid) */
    .smm-process-grid {
      grid-template-columns: 1fr;
      gap: 14px;
    }
    .smm-process-card {
      padding: 4px 0 0;
    }
    .smm-process-card[style] {
      grid-column: span 1 !important;
    }
    .smm-process-card-icon,
    .smm-process-card-icon svg {
      width: 36px;
      height: 36px;
    }
    .smm-process-card-icon {
      margin-bottom: 18px;
    }
    .smm-process-card h3 {
      font-size: 19px;
      margin-bottom: 10px;
    }
    .smm-process-card p {
      font-size: 14.5px;
      line-height: 1.6;
    }
    .smm-process-card::after {
      margin-top: 22px;
    }

    /* Gallery */
    .smm-gallery-sec {
      padding: 56px 0;
    }
    .smm-gallery-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
    }
    .smm-modal {
      padding: 12px;
    }
    .smm-modal-dialog {
      border-radius: 14px;
      max-width: 100%;
    }
    .smm-modal-close {
      top: 10px;
      right: 10px;
      width: 34px;
      height: 34px;
    }

    /* Hospital */
    .smm-hospital-card {
      grid-template-columns: 1fr;
      border-radius: 18px;
    }
    .smm-hospital-side {
      padding: 28px 22px;
    }
    .smm-hospital-icon {
      width: 54px;
      height: 54px;
      border-radius: 16px;
      margin-bottom: 18px;
    }
    .smm-hospital-side h3 {
      font-size: 22px;
    }
    .smm-hospital-side h3::after {
      margin-top: 16px;
      width: 44px;
    }
    .smm-hospital-content {
      padding: 24px 22px 28px;
    }
    .smm-hospital-content p {
      font-size: 14.5px;
      line-height: 1.75;
    }

    /* What you see every month */
    .smm-report-layout {
      grid-template-columns: 1fr;
      gap: 28px;
    }
    .smm-report-visual-col {
      position: static;
      max-width: 100%;
      margin: 0 auto;
      width: 100%;
    }
    .smm-report-img-frame img {
      border-radius: 14px;
    }
    .smm-report-toggles {
      gap: 10px;
      margin-bottom: 20px;
    }
    .smm-report-item {
      gap: 12px;
      padding: 12px 14px 12px 12px;
      border-radius: 12px;
    }
    .smm-report-item:hover {
      transform: none;
    }
    .smm-report-icon {
      width: 38px;
      height: 38px;
      border-radius: 10px;
    }
    .smm-report-title {
      font-size: 15px;
      line-height: 1.4;
    }
    .smm-report-footer-card {
      padding: 16px 18px;
      border-radius: 12px;
      font-size: 13.5px;
      line-height: 1.55;
    }

    /* FAQ */
    .smm-faq-sec {
      padding: 56px 0;
    }
    .smm-faq-list {
      gap: 10px;
    }
    .smm-faq-item {
      border-radius: 12px;
    }
    .smm-faq-trigger {
      padding: 15px 16px;
      gap: 12px;
    }
    .smm-faq-question {
      font-size: 14.5px;
      line-height: 1.4;
    }
    .smm-faq-icon {
      width: 26px;
      height: 26px;
      min-width: 26px;
      flex-shrink: 0;
    }
    .smm-faq-body {
      padding: 0 16px 15px;
      font-size: 13.5px;
      line-height: 1.6;
    }

    /* CTA */
    .smm-cta-sec {
      padding: 56px 0 72px;
    }
    .smm-cta-card {
      padding: 36px 18px;
      border-radius: 18px;
    }
    .smm-cta-card h2 {
      font-size: clamp(22px, 6vw, 30px);
      margin-bottom: 12px;
    }
    .smm-cta-card p {
      font-size: 14px;
      line-height: 1.6;
      margin-bottom: 24px;
    }
    .smm-cta-actions {
      flex-direction: column;
      width: 100%;
      margin-bottom: 20px;
      gap: 12px;
    }
    .smm-btn-cta {
      width: 100%;
      justify-content: center;
      padding: 14px 22px;
      font-size: 15px;
    }
    .smm-cta-phone {
      font-size: 13.5px;
      line-height: 1.6;
      display: flex !important;
      flex-direction: column !important;
      align-items: center !important;
      gap: 6px !important;
      text-align: center !important;
      width: 100%;
    }
    .smm-cta-sep {
      display: none !important;
    }
    .smm-cta-wa {
      display: block !important;
      width: 100%;
      text-align: center;
      white-space: normal;
    }
    .smm-cta-call {
      display: block !important;
      width: 100%;
      text-align: center;
      white-space: nowrap !important;
    }
  }

  @media (max-width: 480px) {
    .smm-sec {
      padding: 48px 0;
    }
    .smm-wrap {
      padding: 0 16px;
    }
    .smm-hero {
      padding: 52px 0 32px;
    }
    .smm-numbers-strip {
      gap: 4px !important;
      padding-top: 18px;
      margin-top: 20px;
    }
    .smm-num-item:not(:last-child)::after {
      right: -2px;
    }
    .smm-num-value {
      font-size: clamp(18px, 5.5vw, 24px) !important;
    }
    .smm-num-label {
      font-size: clamp(9px, 2.5vw, 11px) !important;
      line-height: 1.2;
    }
    .smm-gallery-grid {
      gap: 8px;
    }
  }
</style>

<div class="smm-page">

  <!-- =========================================================
       1. HERO SECTION
       ========================================================= -->
  <section class="smm-hero">
    <div class="smm-wrap">
      <div class="smm-hero-inner">
        <div class="smm-hero-grid">
        <div class="smm-hero-copy">
        

        <h1>Social media management and Meta ads in Kozhikode <span class="smm-gradient-text">for businesses and hospitals</span></h1>

        <p class="smm-hero-lead">
          Most organisations know they should post regularly. The hard part is coming up with something useful to say every week and making it look good. We plan a monthly calendar with you, design the posts, edit short videos and handle publishing on Instagram and Facebook. We also run your Meta ads, so people in your area who don't follow you yet see you and send an enquiry.
        </p>

        <div class="smm-hero-actions">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="smm-btn-primary">
            <span>Talk to us</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>

          <div class="smm-hero-second">
            <span>WhatsApp us &rarr; <span class="smm-phone-nowrap"><a href="<?php echo esc_url($wa_link); ?>" target="_blank" rel="noopener">+91&nbsp;95261&nbsp;57470</a></span></span>
          </div>
        </div>

        </div><!-- /.smm-hero-copy -->

        <div class="smm-hero-visual">
          <img src="<?php echo esc_url($tpl_uri . '/assets/images/meta-ads.webp'); ?>" alt="Meta ads and social media management for businesses and hospitals in Kozhikode" fetchpriority="high" decoding="async">
        </div>
        </div><!-- /.smm-hero-grid -->

        <!-- 3 Stats Counters in 1 row on mobile -->
        <div class="smm-numbers-strip">
          <div class="smm-num-item">
            <div class="smm-num-value" data-target="5" data-suffix="+">5+</div>
            <div class="smm-num-label">Years of Experience</div>
          </div>
          <div class="smm-num-item">
            <div class="smm-num-value" data-target="50" data-suffix="+">50+</div>
            <div class="smm-num-label">Clients Worldwide</div>
          </div>
          <div class="smm-num-item">
            <div class="smm-num-value" data-target="100" data-suffix="+">100+</div>
            <div class="smm-num-label">Projects Delivered</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       2. FULL LENGTH BAND WITH SCROLLING SOCIAL MEDIA ICONS
       ========================================================= -->
  <?php ob_start(); ?>
  <!-- Instagram -->
  <div class="smm-marquee-item">
    <span class="smm-icon-wrap" style="color: #E1306C;">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
    </span>
    <span>Instagram Management &amp; Reels</span>
  </div>

  <!-- Facebook -->
  <div class="smm-marquee-item">
    <span class="smm-icon-wrap" style="color: #1877F2;">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
    </span>
    <span>Facebook Business &amp; Pages</span>
  </div>

  <!-- Meta Ads -->
  <div class="smm-marquee-item">
    <span class="smm-icon-wrap" style="color: #0081FB;">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M2.035 13.42c.26-6.058 5.405-11.598 10.229-5.27c4.326-6.307 9.45-.643 9.679 4.959a7 7 0 0 1-.706 4.066a3.33 3.33 0 0 1-4.42 1.038c-1.43-.84-2.25-2.386-3.111-3.756c-.57-.944-1.141-1.877-1.701-2.832c-1.256 2.003-2.822 5.727-4.97 6.733a3.485 3.485 0 0 1-4.211-1.183a6.22 6.22 0 0 1-.789-3.755m18.02.623c-.083-2.563-.747-6.422-3.756-6.961c-1.41 0-2.272 1.317-2.998 2.344v.166c.789 1.162 1.473 2.396 2.21 3.59c.602.87 1.587 2.81 2.531 3.184c1.577.498 2.064-1.058 2.013-2.303zm-15.883-.25v.54a2.48 2.48 0 0 0 .56 1.701a1.46 1.46 0 0 0 1.691.27a5.5 5.5 0 0 0 1.608-1.712c1.038-1.473 1.92-3.008 2.915-4.502c0-.104-.176-.28-.217-.384c-.851-1.14-2.075-2.635-3.694-2.075c-2.074 1.245-2.79 3.932-2.863 6.163"/></svg>
    </span>
    <span>Meta Ads (Instagram &amp; Facebook)</span>
  </div>

  <!-- WhatsApp -->
  <div class="smm-marquee-item">
    <span class="smm-icon-wrap" style="color: #25D366;">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967c-.273-.099-.471-.148-.67.15c-.197.297-.767.966-.94 1.164c-.173.199-.347.223-.644.075c-.297-.15-1.255-.463-2.39-1.475c-.883-.788-1.48-1.761-1.653-2.059c-.173-.297-.018-.458.13-.606c.134-.133.298-.347.446-.52s.198-.298.298-.497c.099-.198.05-.371-.025-.52s-.669-1.612-.916-2.207c-.242-.579-.487-.5-.669-.51a13 13 0 0 0-.57-.01c-.198 0-.52.074-.792.372c-.272.297-1.04 1.016-1.04 2.479c0 1.462 1.065 2.875 1.213 3.074s2.096 3.2 5.077 4.487c.709.306 1.262.489 1.694.625c.712.227 1.36.195 1.871.118c.571-.085 1.758-.719 2.006-1.413s.248-1.289.173-1.413c-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214l-3.741.982l.998-3.648l-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884c2.64 0 5.122 1.03 6.988 2.898a9.82 9.82 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.82 11.82 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.9 11.9 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.82 11.82 0 0 0-3.48-8.413z"/></svg>
    </span>
    <span>Click-to-WhatsApp Campaigns</span>
  </div>

  <!-- LinkedIn -->
  <div class="smm-marquee-item">
    <span class="smm-icon-wrap" style="color: #0A66C2;">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
    </span>
    <span>LinkedIn Company Profiles</span>
  </div>

  <!-- YouTube -->
  <div class="smm-marquee-item">
    <span class="smm-icon-wrap" style="color: #FF0000;">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
    </span>
    <span>YouTube Shorts &amp; Videos</span>
  </div>

  <!-- Google Business Profile -->
  <div class="smm-marquee-item">
    <span class="smm-icon-wrap" style="color: #4285F4;">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
    </span>
    <span>Google Business Profile Posts</span>
  </div>

  <!-- Threads -->
  <div class="smm-marquee-item">
    <span class="smm-icon-wrap" style="color: #FFFFFF;">
      <img src="<?php echo esc_url($tpl_uri . '/assets/images/threads.png'); ?>" alt="Threads Icon" width="22" height="22">
    </span>
    <span>Threads</span>
  </div>

  <!-- X / Twitter -->
  <div class="smm-marquee-item">
    <span class="smm-icon-wrap" style="color: #FFFFFF;">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
    </span>
    <span>X / Twitter</span>
  </div>
  <?php $marquee_items = ob_get_clean(); ?>

  <section class="smm-marquee-sec" aria-label="Social Media Platforms Covered">
    <div class="smm-marquee-track">
      <!-- Track 1 -->
      <div class="smm-marquee-list">
        <?php echo $marquee_items; ?>
      </div>
      <!-- Track 2 (duplicate for seamless continuous loop) -->
      <div class="smm-marquee-list" aria-hidden="true">
        <?php echo $marquee_items; ?>
      </div>
    </div>
  </section>

  <!-- =========================================================
       3. WHAT'S INCLUDED (BENTO TILE GRID)
       ========================================================= -->
  <section class="smm-sec smm-included-sec border-bottom">
    <div class="smm-wrap">
      <div class="smm-sec-head">
        <h2>What's included</h2>
        <p class="smm-sec-lead">
          A full-service monthly partnership covering creative production, brand strategy, publishing, community management and paid growth.
        </p>
      </div>

      <div class="smm-inc-grid">

        <div class="smm-inc-tile">
          <span class="smm-inc-num">01</span>
          <div class="smm-inc-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <h3>Profile setup</h3>
          <p>Bio, contact buttons, highlights and links put right on each account.</p>
        </div>

        <div class="smm-inc-tile">
          <span class="smm-inc-num">02</span>
          <div class="smm-inc-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
          <h3>A monthly content calendar</h3>
          <p>Agreed with you before the month starts.</p>
        </div>

        <div class="smm-inc-tile">
          <span class="smm-inc-num">03</span>
          <div class="smm-inc-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg></div>
          <h3>Post and story designs</h3>
          <p>Post and story designs in your brand style.</p>
        </div>

        <div class="smm-inc-tile">
          <span class="smm-inc-num">04</span>
          <div class="smm-inc-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg></div>
          <h3>Short videos and reels</h3>
          <p>Short videos and reels edited from footage you shoot or we shoot.</p>
        </div>

        <div class="smm-inc-tile">
          <span class="smm-inc-num">05</span>
          <div class="smm-inc-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7V4h16v3"/><path d="M9 20h6"/><path d="M12 4v16"/></svg></div>
          <h3>Captions in English and Malayalam</h3>
          <p>Captions written natively in English and Malayalam to connect with local audiences.</p>
        </div>

        <div class="smm-inc-tile">
          <span class="smm-inc-num">06</span>
          <div class="smm-inc-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
          <h3>Scheduling and publishing</h3>
          <p>Scheduling and publishing on the agreed dates.</p>
        </div>

        <div class="smm-inc-tile">
          <span class="smm-inc-num">07</span>
          <div class="smm-inc-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
          <h3>Replies to comments and messages</h3>
          <p>Replies to comments and messages on working days and during working hours.</p>
        </div>

        <!-- Featured: Meta Ads -->
        <div class="smm-inc-tile featured">
          <span class="smm-inc-num">08</span>
          <div class="smm-inc-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg></div>
          <h3>Meta ads on Instagram, Facebook and WhatsApp</h3>
          <p>Planned and managed by us. The details are in the next section.</p>
          <div class="smm-inc-chips"><span>Instagram</span><span>Facebook</span><span>WhatsApp</span></div>
        </div>

        <!-- Wide: Report -->
        <div class="smm-inc-tile wide">
          <div class="smm-inc-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></div>
          <div>
            <h3>09 · A monthly report</h3>
            <p>A monthly report on reach, engagement and messages received.</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       4. META ADS ON INSTAGRAM, FACEBOOK AND WHATSAPP
       (dark half background, cards overlap into the white half)
       ========================================================= -->
  <section class="smm-sec smm-ads-sec">
    <div class="smm-wrap">
      <div class="smm-sec-head">
        <h2>Meta ads on Instagram, Facebook and WhatsApp</h2>
        <p class="smm-sec-lead">
          Posts mostly reach people who already follow you. Ads reach the people who don't, in the towns and age groups you choose. We plan, build and manage your campaigns, and the same team that makes your posts makes the ads.
        </p>
      </div>

      <div class="smm-ads-grid" id="smmAdsGrid">

        <div class="smm-ad-card">
          <h3>Set-up</h3>
          <p>
            We set up your ad account, verify your business domain, configure the Meta Pixel and install the Conversions API (CAPI) on your website so enquiries, phone clicks and bookings are reliably counted.
          </p>
        </div>

        <div class="smm-ad-card">
          <h3>Campaign Types</h3>
          <p>
            Built for tangible business outcomes: native lead generation forms, Click-to-WhatsApp direct chats, direct call campaigns, website appointment bookings, and high-impact promotions for special events or health packages.
          </p>
        </div>

        <div class="smm-ad-card">
          <h3>Targeting</h3>
          <p>
            Target by precise geographical location down to a kilometer radius around your branch, plus relevant age brackets and interests. We also build custom audiences to reach website visitors and people who messaged you previously.
          </p>
        </div>

        <div class="smm-ad-card">
          <h3>Ad Creative</h3>
          <p>
            High-converting single images, swipeable carousels and fast-paced vertical reel ads. Every ad is written and designed natively in English and Malayalam with clear call-to-actions that drive immediate responses.
          </p>
        </div>

        <div class="smm-ad-card">
          <h3>Testing</h3>
          <p>
            We run more than one version of each ad to test hooks, visuals and headlines. We promptly pause ads that cost too much per enquiry and shift your budget into the specific creatives delivering the lowest cost leads.
          </p>
        </div>

        <div class="smm-ad-card">
          <h3>Reporting</h3>
          <p>
            Every single month you see the exact ad spend paid to Meta, the verified count of enquiries generated, the exact cost of each enquiry, and which specific creative brought them in.
          </p>
        </div>

      </div>

      <div class="smm-ads-callouts">
        <div class="smm-callout-box">
          <p>You set the budget. It is paid to Meta from your own ad account and is separate from our management fee.</p>
        </div>

        <div class="smm-callout-box honesty">
          <p>We don't promise a number of leads. You see the cost of each enquiry every month, so you can judge whether the ads are worth it.</p>
        </div>
      </div>

    </div>
  </section>

  <!-- =========================================================
       5. HOW A MONTH RUNS
       ========================================================= -->
  <section class="smm-sec smm-process-sec border-top border-bottom">
    <div class="smm-wrap">
      <div class="smm-sec-head">
        <h2>How a month runs</h2>
        <p class="smm-sec-lead">
          A calm, organised monthly rhythm where you maintain total editorial control without having to chase post ideas or write copy yourself.
        </p>
      </div>

      <div class="smm-process-grid">

        <!-- 1. Plan -->
        <div class="smm-process-card">
          <div class="smm-process-card-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          </div>
          <h3>Plan</h3>
          <p>
            Before the month starts, we send you the complete calendar: topics, publishing dates, content themes and formats. You review it, request any changes you want, and approve the plan.
          </p>
        </div>

        <!-- 2. Make -->
        <div class="smm-process-card">
          <div class="smm-process-card-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          </div>
          <h3>Make</h3>
          <p>
            Our creative team writes the bilingual captions in English and Malayalam, designs the graphic post layouts, and edits the video reels from footage you shoot or we capture.
          </p>
        </div>

        <!-- 3. Check -->
        <div class="smm-process-card">
          <div class="smm-process-card-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          </div>
          <h3>Check</h3>
          <p>
            We confirm whether you want to review each finished post before it goes out. For our healthcare and hospital clients, a designated doctor or specialist checks every medical post for clinical accuracy.
          </p>
        </div>

        <!-- 4. Publish -->
        <div class="smm-process-card">
          <div class="smm-process-card-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          </div>
          <h3>Publish</h3>
          <p>
            Posts go live on the agreed dates and optimal times. We monitor early engagement, respond to questions, and run the matching paid campaigns to amplify best-performing content.
          </p>
        </div>

        <!-- 5. Report -->
        <div class="smm-process-card" style="grid-column: span 2;">
          <div class="smm-process-card-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
          </div>
          <h3>Report</h3>
          <p>
            At the end of the month, you receive a concise performance review: reach numbers, inquiries logged, ad spend efficiency, and our strategic plan of improvements for the next month.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       5.5 SOCIAL MEDIA CREATIVE & POSTS GALLERY
       ========================================================= -->
  <section class="smm-sec smm-gallery-sec border-bottom" id="smmGallerySection">
    <div class="smm-wrap">
      <div class="smm-sec-head">
        <h2>Recent social media designs &amp; campaigns</h2>
        <p class="smm-sec-lead">
          A look at recent post designs, carousel creatives, seasonal campaigns and awareness graphics crafted by our team for clients in Kozhikode and beyond.
        </p>
      </div>

      <div class="smm-gallery-grid" id="smmGalleryGrid">
        <?php foreach ($gallery as $g) : ?>
        <div class="smm-gallery-item" data-src="<?php echo esc_url($tpl_uri . '/assets/social-media/' . $g[0]); ?>">
          <img src="<?php echo esc_url($tpl_uri . '/assets/social-media/' . $g[1]); ?>" alt="Social Media Creative Post" loading="lazy" width="600" height="600">
          <div class="smm-gallery-overlay">
            <span class="smm-gallery-zoom">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
            </span>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Lightbox Modal for Post Previews -->
  <div class="smm-modal" id="smmGalleryModal" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="smm-modal-dialog">
      <button type="button" class="smm-modal-close" id="smmModalClose" aria-label="Close Preview">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
      <img id="smmModalImg" src="" alt="Social Media Creative Preview">
    </div>
  </div>

  <!-- =========================================================
       6. SOCIAL MEDIA FOR HOSPITALS AND CLINICS
       ========================================================= -->
  <section class="smm-sec smm-hospital-sec">
    <div class="smm-wrap">
      <div class="smm-hospital-card">
        <div class="smm-hospital-side">
          <div class="smm-hospital-icon" aria-hidden="true">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l2-5 4 10 2-5h6"/></svg>
          </div>
          <h3>Social media for hospitals and clinics</h3>
        </div>
        <div class="smm-hospital-content">
          <p>
            Health awareness days, doctor introductions, health camp announcements, patient education and behind-the-scenes posts work well. We take care with patient privacy: no patient photos or stories without written consent, and medical content is checked by your doctors before posting. Posts never promise a cure. Meta has stricter rules for health advertisers: an ad cannot suggest we know someone's medical condition, and Meta limits which website actions a health site can use to steer its ads. We write hospital ads within those rules and rely on lead forms and click-to-WhatsApp where website tracking is limited. Each post points people to your doctor and department pages (<a href="<?php echo esc_url(home_url('/healthcare/hospitals/')); ?>">hospitals</a>) so they can book.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       7. WHAT YOU SEE EVERY MONTH
       ========================================================= -->
  <section class="smm-sec smm-report-sec border-top">
    <div class="smm-wrap">
      <div class="smm-sec-head">
        <h2>What you see every month</h2>
        <p class="smm-sec-lead">
          A short, transparent report focused on actual enquiries, spend efficiency, and what content drove results.
        </p>
      </div>

      <div class="smm-report-layout">

        <div class="smm-report-visual-col">
          <div class="smm-report-img-frame">
            <img src="<?php echo esc_url($tpl_uri . '/assets/images/plan.webp'); ?>" alt="Digibeat Monthly Social Media Reporting" loading="lazy" width="600" height="520">
          </div>
        </div>

        <div class="smm-report-content-col">
          <ul class="smm-report-toggles" id="smmReportList">
            <li class="smm-report-item">
              <span class="smm-report-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/></svg></span>
              <span class="smm-report-title">Reach and engagement on each platform</span>
            </li>
            <li class="smm-report-item">
              <span class="smm-report-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
              <span class="smm-report-title">Messages and enquiries received</span>
            </li>
            <li class="smm-report-item">
              <span class="smm-report-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg></span>
              <span class="smm-report-title">Ads: spend, enquiries, cost of each enquiry and the ads that brought them</span>
            </li>
            <li class="smm-report-item">
              <span class="smm-report-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></span>
              <span class="smm-report-title">The three posts that did best, and what we learned from them</span>
            </li>
            <li class="smm-report-item">
              <span class="smm-report-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg></span>
              <span class="smm-report-title">What we plan to change next month</span>
            </li>
          </ul>

          <div class="smm-report-footer-card">
            Follower counts are included in your report too, but <strong>we judge each month by the real messages and qualified enquiries it brought to your business.</strong>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       8. FAQ SECTION (12 Q&As IN SMOOTH ACCORDION)
       ========================================================= -->
  <section class="smm-sec smm-faq-sec">
    <div class="smm-wrap">
      <div class="smm-sec-head">
        <h2>Frequently asked questions</h2>
        <p class="smm-sec-lead">
          Everything you need to know about our social media management and Meta ads workflow.
        </p>
      </div>

      <div class="smm-faq-list" id="smmFaqList">
        <?php foreach ($faqs as $i => $faq) : $open = ($i === 0); ?>
        <div class="smm-faq-item<?php echo $open ? ' is-open' : ''; ?>">
          <button type="button" class="smm-faq-trigger" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>">
            <span class="smm-faq-question"><?php echo esc_html($faq[0]); ?></span>
            <span class="smm-faq-icon" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="smm-faq-content"<?php echo $open ? ' style="max-height: none;"' : ''; ?>>
            <div class="smm-faq-body"><?php echo $faq[1]; ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- =========================================================
       9. BOTTOM CTA SECTION
       ========================================================= -->
  <section class="smm-sec smm-cta-sec">
    <div class="smm-wrap">
      <div class="smm-cta-card">
        <div class="smm-cta-content">
          <h2>Ready to hand over your social media?</h2>
          <p>
            Tell us about your organisation and which accounts you have. We'll reply with a suggested plan and price.
          </p>

          <div class="smm-cta-actions">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="smm-btn-cta">
              <span>Talk to us about social media</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>

          <div class="smm-cta-phone">
            <span class="smm-cta-wa">WhatsApp us directly &rarr; <span class="smm-phone-nowrap"><a href="<?php echo esc_url($wa_link); ?>" target="_blank" rel="noopener">+91&nbsp;95261&nbsp;57470</a></span></span>
            <span class="smm-cta-sep">&nbsp;&bull;&nbsp;</span>
            <span class="smm-cta-call"><span class="smm-phone-nowrap">Call <a href="tel:+919526157470">+91&nbsp;95261&nbsp;57470</a></span></span>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<script>
  (function () {
    // 1. Stats Counter Strip Animation
    function initSmmCounters() {
      var numbers = document.querySelectorAll('.smm-num-value[data-target]');
      if (!numbers.length) return;

      var run = function () {
        numbers.forEach(function (counter) {
          var target = parseInt(counter.getAttribute('data-target'), 10) || 0;
          var suffix = counter.getAttribute('data-suffix') || '';
          var start = 0;
          var duration = 1400;
          var startTime = null;

          function tick(now) {
            if (!startTime) startTime = now;
            var progress = Math.min((now - startTime) / duration, 1);
            var ease = 1 - Math.pow(1 - progress, 3);
            var current = Math.floor(ease * (target - start) + start);
            counter.textContent = current + suffix;
            if (progress < 1) {
              requestAnimationFrame(tick);
            } else {
              counter.textContent = target + suffix;
            }
          }
          requestAnimationFrame(tick);
        });
      };

      if ('IntersectionObserver' in window) {
        var strip = document.querySelector('.smm-numbers-strip');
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

    // 2. Accordion for FAQ
    function initSmmFaq() {
      var items = document.querySelectorAll('#smmFaqList .smm-faq-item');
      if (!items.length) return;

      items.forEach(function (item) {
        var trigger = item.querySelector('.smm-faq-trigger');
        var content = item.querySelector('.smm-faq-content');
        if (!trigger || !content) return;

        trigger.addEventListener('click', function () {
          var container = this.closest('#smmFaqList');
          var isOpen = item.classList.contains('is-open');

          if (container) {
            container.querySelectorAll('.smm-faq-item').forEach(function (sibling) {
              if (sibling !== item && sibling.classList.contains('is-open')) {
                var sibContent = sibling.querySelector('.smm-faq-content');
                if (sibContent) {
                  sibContent.style.maxHeight = sibContent.scrollHeight + 'px';
                  sibContent.offsetHeight;
                  sibling.classList.remove('is-open');
                  var sibTrigger = sibling.querySelector('.smm-faq-trigger');
                  if (sibTrigger) sibTrigger.setAttribute('aria-expanded', 'false');
                  requestAnimationFrame(function () {
                    sibContent.style.maxHeight = '0px';
                  });
                }
              }
            });
          }

          if (isOpen) {
            content.style.maxHeight = content.scrollHeight + 'px';
            content.offsetHeight;
            item.classList.remove('is-open');
            this.setAttribute('aria-expanded', 'false');
            requestAnimationFrame(function () {
              content.style.maxHeight = '0px';
            });
          } else {
            item.classList.add('is-open');
            this.setAttribute('aria-expanded', 'true');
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

    // 3. Social Media Posts Gallery Lightbox Preview
    function initSmmGallery() {
      var items = document.querySelectorAll('#smmGalleryGrid .smm-gallery-item');
      var modal = document.getElementById('smmGalleryModal');
      var modalImg = document.getElementById('smmModalImg');
      var closeBtn = document.getElementById('smmModalClose');

      if (!modal || !modalImg || !items.length) return;

      function closeModal() {
        modal.classList.remove('is-active');
        modal.setAttribute('aria-hidden', 'true');
        modalImg.src = '';
        document.body.style.overflow = '';
      }

      items.forEach(function (item) {
        item.addEventListener('click', function () {
          var src = this.getAttribute('data-src');
          if (src) {
            modalImg.src = src;
            modal.classList.add('is-active');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
          }
        });
      });

      if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
      }

      modal.addEventListener('click', function (e) {
        if (e.target === modal) {
          closeModal();
        }
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-active')) {
          closeModal();
        }
      });
    }

    function initAll() {
      initSmmCounters();
      initSmmFaq();
      initSmmGallery();
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initAll);
    } else {
      initAll();
    }
  })();
</script>

<?php include get_template_directory() . '/footer.php'; ?>