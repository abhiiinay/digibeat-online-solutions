<?php
/**
 * Template Name: Services - Website Maintenance (Care Plan)
 * Slug: website-maintenance
 * URL: /services/website-maintenance/
 *
 * Website maintenance in Kerala, with a named contact and agreed response times
 */
$pageTitle   = "Website Maintenance in Kerala — Care Plans | Digibeat";
$pageDesc    = "Website maintenance in Kerala for hospitals, clinics and businesses. Monthly Care Plans with a named contact, tested updates, off-server backups, and agreed response times.";
$active_page = 'services';

include get_template_directory() . '/header.php';

$tpl_uri = get_template_directory_uri();

/* What a Care Plan covers: [title, body HTML] */
$covers_items = array(
  array(
    'Content updates.',
    'Doctor profiles, timings, news, job openings, notices and new pages, within the hours your plan includes each month.'
  ),
  array(
    'Software updates.',
    'WordPress core, themes and plugins, tested before they go live.'
  ),
  array(
    'Backups, stored off the server, with a tested restore process.',
    'Weekly or daily, depending on your plan.'
  ),
  array(
    'Security monitoring, and malware clean-up',
    'If anything gets through.'
  ),
  array(
    'Uptime monitoring.',
    'We know when the site goes down, often before you do.'
  ),
  array(
    'Form and WhatsApp checks every month',
    'So enquiries don’t quietly stop.'
  ),
  array(
    'Domain and SSL renewal tracking',
    'So nothing expires without warning. Hosting is available separately: see <a href="' . esc_url(home_url('/services/hosting-email/')) . '">hosting and business email</a>.'
  ),
);

/* Plans and prices table rows */
$plan_rows = array(
  array('Best for', 'Clinics and small business sites', 'Busy business and clinic sites that change often', 'Hospitals with many departments'),
  array('Update hours per month', '1 hour (suggested)', '4 hours (suggested)', '10 hours (suggested)'),
  array('Backups', 'Weekly', 'Daily', 'Daily, kept for 30 days'),
  array('Monthly report', 'What we updated', 'Updates, traffic and enquiries', 'Updates, traffic, enquiries and appointment requests'),
  array('Price per month', '₹1,500 (suggested)', '₹3,500 (suggested)', '₹8,000 (suggested)'),
  array('Price per year (2 months free)', '₹15,000 (suggested)', '₹35,000 (suggested)', '₹80,000 (suggested)'),
);

/* FAQ items: [question, answer] */
$faqs = array(
  array(
    'Is this the same as an AMC?',
    'Yes. Many clients call it an annual maintenance contract. You can pay monthly, or pay yearly and get two months free.'
  ),
  array(
    'What counts as a content update?',
    'Changing doctor profiles, timings, prices, news, job openings, notices and images, or adding a page that follows an existing layout. A new feature or a page with a new design is quoted separately.'
  ),
  array(
    'What if I need more hours one month?',
    'Extra work is billed at ₹300 per hour, and we always confirm the estimate with you before starting.'
  ),
  array(
    'Do unused hours carry over?',
    'Unused hours carry over to the next month only, so a quiet month followed by a busy one is covered.'
  ),
  array(
    'What happens if my website goes down?',
    'Our monitoring alerts us, usually before anyone notices. Your named contact starts on it within your plan’s response time and keeps you updated on WhatsApp. If the cause is a bad update or a hack, we restore the last clean backup. On the Hospital plan, you also get a short note on what caused it and what we changed.'
  ),
  array(
    'Do you maintain websites that aren’t on WordPress?',
    'Yes. We also look after Laravel web applications and Shopify stores. We’ll check yours in the free site review and tell you which plan fits.'
  ),
  array(
    'Can I cancel?',
    'Yes, with 30 days’ notice. Your website, domain, hosting and backups stay yours, and we hand over every login when you leave.'
  ),
  array(
    'Can you add SEO to the plan?',
    'Yes. SEO is a separate monthly service that works well alongside a Care Plan, since the same team updates the site and handles your search rankings.'
  ),
  array(
    'Will my website stay live while you update it?',
    'Yes. We test updates on a staging copy of your site first, then apply them to the live site, usually outside your busiest hours. If an update causes a problem, we restore the last backup straight away.'
  ),
  array(
    'Can I change plans later?',
    'Yes. You can move up or down a plan from the next month, for example moving to the Hospital plan when you add departments, or down to Basic after a busy launch period.'
  ),
);
?>

<style>
  :root {
    --wmc-bg: #FFFFFF;
    --wmc-bg-soft: #F8FAFC;
    --wmc-ink: #0B1324;
    --wmc-body: #475569;
    --wmc-muted: #64748B;
    --wmc-primary: #4F46E5;
    --wmc-primary-hover: #4338CA;
    --wmc-primary-soft: #EEF2FF;
    --wmc-primary-border: rgba(79, 70, 229, 0.18);
    --wmc-health: #059669;
    --wmc-health-soft: #ECFDF5;
    --wmc-health-border: rgba(5, 150, 105, 0.18);
    --wmc-line: #E2E8F0;
    --wmc-card: #FFFFFF;
    --wmc-shadow: 0 4px 20px rgba(11, 19, 36, 0.05);
    --wmc-shadow-lg: 0 18px 40px -12px rgba(11, 19, 36, 0.09);
    --wmc-radius: 20px;
    --wmc-grad: linear-gradient(135deg, #4F46E5 0%, #2563EB 55%, #0EA5E9 100%);
  }

  .wmc-page {
    background-color: var(--wmc-bg);
    color: var(--wmc-ink);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
    overflow-x: clip;
    line-height: 1.6;
  }
  .wmc-page * { box-sizing: border-box; }

  .wmc-wrap { max-width: 1240px; margin: 0 auto; padding: 0 24px; }

  .wmc-sec { padding: 96px 0; position: relative; background-color: #FFFFFF; }
  .wmc-sec.border-top { border-top: 1px solid var(--wmc-line); }

  .wmc-sec-head { max-width: 820px; margin: 0 auto 48px; text-align: center; }
  .wmc-sec-head h2 {
    font-size: clamp(30px, 3.8vw, 44px);
    font-weight: 800;
    line-height: 1.15;
    color: var(--wmc-ink);
    letter-spacing: -0.03em;
    margin: 0 0 16px;
  }
  .wmc-page a:focus-visible, .wmc-page button:focus-visible { outline: 3px solid rgba(79, 70, 229, .4); outline-offset: 3px; }

  .wmc-rv { opacity: 0; transform: translateY(22px); transition: opacity .75s ease, transform .75s cubic-bezier(.2,.8,.2,1); transition-delay: calc(var(--i, 0) * 80ms); }
  .wmc-rv.is-in { opacity: 1; transform: none; }

  /* =========================================================
     1. HERO SECTION (LEFT CONTENT, RIGHT IMAGE)
     ========================================================= */
  .wmc-hero {
    position: relative;
    isolation: isolate;
    padding: 96px 0 92px;
    background: linear-gradient(180deg, #F5F7FF 0%, #FFFFFF 100%);
    border-bottom: 1px solid var(--wmc-line);
    overflow: hidden;
  }
  .wmc-hero .wmc-wrap { max-width: 1360px; }
  .wmc-hero-glow { position: absolute; z-index: -1; border-radius: 50%; filter: blur(80px); pointer-events: none; }
  .wmc-hero-glow--a { width: 520px; height: 520px; left: -180px; top: -200px; background: rgba(99, 102, 241, .22); }
  .wmc-hero-glow--b { width: 480px; height: 480px; right: -140px; bottom: -220px; background: rgba(14, 165, 233, .18); }

  .wmc-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 0.96fr) minmax(0, 1.04fr);
    gap: 48px;
    align-items: center;
  }
  .wmc-hero-content { min-width: 0; }
  .wmc-hero h1 {
    font-size: clamp(32px, 4.2vw, 52px);
    font-weight: 800;
    line-height: 1.12;
    letter-spacing: -0.035em;
    color: var(--wmc-ink);
    margin: 0 0 24px;
  }
  .wmc-hero-lead {
    font-size: clamp(16.5px, 1.45vw, 18.5px);
    line-height: 1.72;
    color: var(--wmc-body);
    margin: 0 0 34px;
    max-width: 620px;
  }
  .wmc-hero-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px 24px;
  }
  .wmc-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--wmc-grad);
    color: #FFFFFF;
    padding: 16px 30px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: transform .24s ease, box-shadow .24s ease;
    box-shadow: 0 12px 28px -10px rgba(79, 70, 229, 0.55);
  }
  .wmc-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 34px -10px rgba(79, 70, 229, 0.65);
    color: #FFFFFF;
  }
  .wmc-btn-primary svg { transition: transform .2s ease; }
  .wmc-btn-primary:hover svg { transform: translateX(3px); }

  .wmc-hero-second {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 15.5px;
    font-weight: 600;
    color: var(--wmc-ink);
    text-decoration: underline;
    text-underline-offset: 4px;
    transition: color .2s ease;
  }
  .wmc-hero-second:hover { color: var(--wmc-primary); }

  .wmc-hero-visual { min-width: 0; width: 100%; }
  .wmc-hero-img-frame {
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid var(--wmc-line);
    box-shadow: 0 18px 44px -14px rgba(11, 19, 36, 0.12);
    background: #FFFFFF;
  }
  .wmc-hero-img-frame img {
    width: 100%;
    height: auto;
    display: block;
    aspect-ratio: 4 / 3;
    object-fit: cover;
  }

  /* =========================================================
     1.5 SAJI S MATHEW TESTIMONIAL
     ========================================================= */
  .wmc-testi-sec {
    padding: 72px 0;
    background: var(--wmc-bg-soft);
  }
  .wmc-testi-card {
    max-width: 980px;
    margin: 0 auto;
    background: #FFFFFF;
    border: 1px solid var(--wmc-line);
    border-radius: 24px;
    padding: 44px 48px;
    box-shadow: var(--wmc-shadow);
    position: relative;
  }
  .wmc-testi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
  }
  .wmc-testi-logo {
    height: 36px;
    width: auto;
    object-fit: contain;
  }
  .wmc-testi-quote {
    margin: 0 0 28px;
    font-size: clamp(16.5px, 1.5vw, 19px);
    line-height: 1.75;
    color: var(--wmc-ink);
    font-weight: 500;
  }
  .wmc-testi-author {
    display: flex;
    align-items: center;
    gap: 16px;
  }
  .wmc-testi-avatar {
    width: 84px;
    height: 84px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid var(--wmc-primary-border);
    flex-shrink: 0;
  }
  .wmc-testi-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: 50% 22%;
    transform: scale(1.15);
    display: block;
  }
  .wmc-testi-details h4 {
    margin: 0 0 2px;
    font-size: 17px;
    font-weight: 700;
    color: var(--wmc-ink);
  }
  .wmc-testi-details p {
    margin: 0;
    font-size: 14.5px;
    color: var(--wmc-muted);
  }

  /* =========================================================
     2. WHO A CARE PLAN IS FOR (CARDS)
     ========================================================= */
  .wmc-for-sec { background: #FFFFFF; }
  .wmc-for-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 24px;
    max-width: 1080px;
    margin: 0 auto;
  }
  .wmc-for-card {
    background: #FFFFFF;
    border: 1px solid var(--wmc-line);
    border-radius: var(--wmc-radius);
    padding: 32px 28px;
    box-shadow: var(--wmc-shadow);
    display: flex;
    align-items: flex-start;
    gap: 18px;
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
  }
  .wmc-for-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--wmc-shadow-lg);
    border-color: var(--wmc-primary-border);
  }
  .wmc-for-icon {
    width: 46px;
    height: 46px;
    border-radius: 13px;
    background: var(--wmc-primary-soft);
    color: var(--wmc-primary);
    border: 1px solid var(--wmc-primary-border);
    display: grid;
    place-items: center;
    flex-shrink: 0;
  }
  .wmc-for-card p {
    margin: 0;
    font-size: 16px;
    line-height: 1.68;
    color: var(--wmc-ink);
    font-weight: 500;
  }

  /* =========================================================
     3. WHAT A CARE PLAN COVERS (TOGGLE)
     ========================================================= */
  .wmc-covers-sec { background: var(--wmc-ink); color: #FFFFFF; overflow: clip; }
  .wmc-covers-sec .wmc-wrap { max-width: 1360px; }
  .wmc-covers-layout {
    display: grid;
    grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
    gap: 56px;
    align-items: start;
  }
  .wmc-covers-visual-col {
    position: sticky;
    top: 100px;
  }
  .wmc-covers-head h2 {
    font-size: clamp(32px, 4vw, 48px);
    font-weight: 800;
    line-height: 1.08;
    letter-spacing: -0.035em;
    margin: 0 0 12px;
    color: #FFFFFF;
  }
  .wmc-covers-lead {
    font-size: 16px;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.72);
    margin: 0 0 28px;
  }
  .wmc-covers-img-frame {
    border-radius: 22px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow: 0 32px 64px -24px rgba(0, 0, 0, 0.65);
    background: #0F172A;
  }
  .wmc-covers-img-frame img {
    width: 100%;
    height: auto;
    display: block;
    aspect-ratio: 4 / 3;
    object-fit: cover;
  }
  .wmc-covers-content-col {
    min-width: 0;
    width: 100%;
  }
  .wmc-toggles-list {
    width: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .wmc-toggle-item {
    border-radius: 18px;
    background: rgba(255,255,255,.04);
    border: 1px solid rgba(255,255,255,.09);
    overflow: hidden;
    transition: background .3s ease, border-color .3s ease;
  }
  .wmc-toggle-item:hover { border-color: rgba(129, 140, 248, .35); }
  .wmc-toggle-item.is-open { background: rgba(255,255,255,.07); border-color: rgba(129, 140, 248, .5); }
  .wmc-toggle-btn {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 18px 20px;
    background: transparent;
    border: none;
    cursor: pointer;
    text-align: left;
    font-family: inherit;
    color: #FFFFFF;
  }
  .wmc-toggle-num {
    flex-shrink: 0;
    width: 44px;
    height: 44px;
    border-radius: 13px;
    display: grid;
    place-items: center;
    background: rgba(129, 140, 248, .14);
    color: #A5B4FC;
    transition: background .3s ease, color .3s ease;
  }
  .wmc-toggle-item.is-open .wmc-toggle-num {
    background: var(--wmc-grad);
    color: #FFFFFF;
  }
  .wmc-toggle-title {
    flex: 1;
    font-size: clamp(16px, 1.45vw, 18px);
    font-weight: 400;
    line-height: 1.35;
    letter-spacing: -0.01em;
    color: #FFFFFF;
  }
  .wmc-toggle-icon {
    flex-shrink: 0;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    border: 1px solid rgba(255,255,255,.22);
    color: #FFFFFF;
    transition: transform .3s cubic-bezier(.4,0,.2,1), background .2s ease, border-color .2s ease;
  }
  .wmc-toggle-item.is-open .wmc-toggle-icon {
    transform: rotate(45deg);
    background: #FFFFFF;
    border-color: #FFFFFF;
    color: var(--wmc-ink);
  }
  .wmc-toggle-body {
    max-height: 0;
    overflow: hidden;
    transition: max-height .32s cubic-bezier(.4,0,.2,1);
  }
  .wmc-toggle-content {
    padding: 0 24px 22px;
    font-size: 15.5px;
    line-height: 1.7;
    color: rgba(255,255,255,.78);
  }
  .wmc-toggle-content a {
    color: #93C5FD;
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
  }
  .wmc-toggle-content a:hover { color: #BFDBFE; }

  /* =========================================================
     4. HOW A CARE PLAN STARTS (CARDS)
     ========================================================= */
  .wmc-start-sec { background: #FFFFFF; }
  .wmc-start-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 22px;
    margin-bottom: 0;
  }
  .wmc-start-card {
    background: #FFFFFF;
    border: 1px solid var(--wmc-line);
    border-radius: var(--wmc-radius);
    padding: 32px 28px;
    box-shadow: var(--wmc-shadow);
    display: flex;
    flex-direction: column;
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
  }
  .wmc-start-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--wmc-shadow-lg);
    border-color: var(--wmc-primary-border);
  }
  .wmc-start-icon {
    width: 46px;
    height: 46px;
    border-radius: 13px;
    background: var(--wmc-primary-soft);
    color: var(--wmc-primary);
    border: 1px solid var(--wmc-primary-border);
    display: grid;
    place-items: center;
    margin-bottom: 20px;
  }
  .wmc-start-card h3 {
    font-size: 20px;
    font-weight: 700;
    color: var(--wmc-ink);
    margin: 0 0 10px;
  }
  .wmc-start-card p {
    font-size: 15.5px;
    line-height: 1.68;
    color: var(--wmc-body);
    margin: 0;
  }
  .wmc-start-note {
    background: var(--wmc-bg-soft);
    border: 1px solid var(--wmc-line);
    border-radius: 16px;
    padding: 22px 28px;
    font-size: 16px;
    line-height: 1.7;
    color: var(--wmc-ink);
    text-align: center;
    font-weight: 500;
  }

  /* =========================================================
     5. PLANS AND PRICES (TABLE)
     ========================================================= */
  .wmc-plans-sec { background: var(--wmc-bg-soft); }
  .wmc-table-wrap {
    max-width: 1120px;
    margin: 0 auto 28px;
    background: #FFFFFF;
    border: 1px solid var(--wmc-line);
    border-radius: 22px;
    overflow: hidden;
    box-shadow: var(--wmc-shadow);
  }
  .wmc-table-scroll {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }
  .wmc-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 720px;
  }
  .wmc-table thead th {
    background: var(--wmc-ink);
    color: #FFFFFF;
    text-align: left;
    padding: 20px 24px;
    font-size: 16px;
    font-weight: 700;
    border-bottom: 1px solid rgba(255,255,255,0.1);
  }
  .wmc-table thead th:first-child {
    width: 24%;
    color: rgba(255,255,255,0.75);
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.06em;
  }
  .wmc-table tbody tr {
    border-bottom: 1px solid var(--wmc-line);
    transition: background 0.15s ease;
  }
  .wmc-table tbody tr:last-child { border-bottom: none; }
  .wmc-table tbody tr:hover { background: #F8FAFC; }
  .wmc-table tbody td {
    padding: 18px 24px;
    font-size: 15px;
    line-height: 1.55;
    color: var(--wmc-body);
    vertical-align: top;
  }
  .wmc-table tbody td:first-child {
    font-weight: 700;
    color: var(--wmc-ink);
  }
  .wmc-table tbody tr:nth-last-child(-n+2) td:not(:first-child) {
    font-weight: 700;
    color: var(--wmc-primary);
  }
  .wmc-plans-link {
    text-align: center;
    font-size: 16px;
  }
  .wmc-plans-link a {
    color: var(--wmc-primary);
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 4px;
  }
  .wmc-plans-link a:hover { color: var(--wmc-primary-hover); }

  /* =========================================================
     6. WE CAN TAKE OVER SITES BUILT BY OTHERS
     ========================================================= */
  .wmc-takeover-sec { background: #FFFFFF; }
  .wmc-takeover-card {
    max-width: 1040px;
    margin: 0 auto;
    background: var(--wmc-bg-soft);
    border: 1px solid var(--wmc-line);
    border-radius: 24px;
    padding: 48px 44px;
    box-shadow: var(--wmc-shadow);
    position: relative;
    overflow: hidden;
  }
  .wmc-takeover-card::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 5px;
    background: var(--wmc-grad);
  }
  .wmc-takeover-card h2 {
    font-size: clamp(26px, 3vw, 36px);
    font-weight: 800;
    line-height: 1.18;
    letter-spacing: -0.025em;
    color: var(--wmc-ink);
    margin: 0 0 18px;
  }
  .wmc-takeover-card p {
    font-size: 16.5px;
    line-height: 1.75;
    color: var(--wmc-body);
    margin: 0;
  }

  /* =========================================================
     7. WEBSITE MAINTENANCE QUESTIONS (FAQ)
     ========================================================= */
  .wmc-faq-sec { background: #FFFFFF; }
  .wmc-faq-list {
    max-width: 880px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }
  .wmc-faq-item {
    background: #FFFFFF;
    border: 1px solid var(--wmc-line);
    border-radius: 16px;
    overflow: hidden;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .wmc-faq-item.is-open {
    border-color: var(--wmc-primary-border);
    box-shadow: 0 10px 28px rgba(11, 19, 36, 0.06);
  }
  .wmc-faq-trigger {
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
  .wmc-faq-question {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--wmc-ink);
    line-height: 1.4;
    transition: color 0.2s ease;
  }
  .wmc-faq-item.is-open .wmc-faq-question { color: var(--wmc-primary); }
  .wmc-faq-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--wmc-bg-soft);
    border: 1px solid var(--wmc-line);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: var(--wmc-ink);
    transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1), background 0.2s, border-color 0.2s;
  }
  .wmc-faq-item.is-open .wmc-faq-icon {
    transform: rotate(45deg);
    background: var(--wmc-primary-soft);
    border-color: var(--wmc-primary-border);
    color: var(--wmc-primary);
  }
  .wmc-faq-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.32s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .wmc-faq-body {
    padding: 0 24px 22px;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--wmc-body);
  }

  /* =========================================================
     8. CLOSING CTA + 3 STEPS UNDER BUTTON
     ========================================================= */
  .wmc-cta-sec { padding: 32px 0 110px; background: #FFFFFF; }
  .wmc-cta-card {
    background: linear-gradient(135deg, #0B1324 0%, #111827 100%);
    border-radius: 28px;
    padding: 72px 48px;
    text-align: center;
    color: #FFFFFF;
    position: relative;
    overflow: hidden;
    box-shadow: 0 24px 60px -12px rgba(11, 19, 36, 0.25);
  }
  .wmc-cta-card::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(79, 70, 229, 0.24) 0%, transparent 70%);
    pointer-events: none;
  }
  .wmc-cta-card::after {
    content: "";
    position: absolute;
    bottom: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(14, 165, 233, 0.18) 0%, transparent 70%);
    pointer-events: none;
  }
  .wmc-cta-content {
    position: relative;
    z-index: 2;
    max-width: 960px;
    margin: 0 auto;
  }
  .wmc-cta-card h2 {
    font-size: clamp(28px, 3.6vw, 42px);
    font-weight: 800;
    line-height: 1.18;
    color: #FFFFFF;
    margin: 0 0 16px;
    letter-spacing: -0.025em;
  }
  .wmc-cta-card > .wmc-cta-content > p {
    font-size: clamp(16px, 1.5vw, 18.5px);
    line-height: 1.65;
    color: #CBD5E1;
    max-width: 680px;
    margin: 0 auto 32px;
  }
  .wmc-btn-cta {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--wmc-grad);
    color: #FFFFFF;
    padding: 16px 32px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: transform 0.24s ease, box-shadow 0.24s ease;
    box-shadow: 0 10px 24px rgba(79, 70, 229, 0.4);
  }
  .wmc-btn-cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(79, 70, 229, 0.5);
    color: #FFFFFF;
  }

  .wmc-next-wrap {
    margin-top: 44px;
    padding-top: 36px;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
    text-align: left;
  }
  .wmc-next-title {
    font-size: 15px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #A5B4FC;
    margin: 0 0 20px;
    text-align: center;
  }
  .wmc-next-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
  }
  .wmc-next-step {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
  }
  .wmc-next-num {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: var(--wmc-grad);
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 700;
    display: grid;
    place-items: center;
    flex-shrink: 0;
  }
  .wmc-next-step p {
    margin: 0;
    font-size: 14.5px;
    line-height: 1.6;
    color: #E2E8F0;
  }

  /* =========================================================
     RESPONSIVE STYLES
     ========================================================= */
  @media (max-width: 1100px) {
    .wmc-hero { padding: 76px 0 80px; }
    .wmc-sec { padding: 80px 0; }
    .wmc-hero-grid { gap: 40px; }
  }

  @media (max-width: 1024px) {
    .wmc-hero-grid { grid-template-columns: minmax(0, 1fr); gap: 40px; }
    .wmc-hero-content { text-align: center; }
    .wmc-hero-lead { margin-left: auto; margin-right: auto; }
    .wmc-hero-actions { justify-content: center; }
    .wmc-hero-visual { max-width: 720px; margin: 0 auto; width: 100%; }

    .wmc-start-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .wmc-next-grid { grid-template-columns: minmax(0, 1fr); gap: 12px; }
  }

  @media (max-width: 768px) {
    .wmc-wrap { padding: 0 20px; }
    .wmc-sec { padding: 56px 0; }
    .wmc-hero { padding: 48px 0 56px; }
    .wmc-hero h1 { font-size: clamp(27px, 7.2vw, 38px); line-height: 1.15; margin-bottom: 16px; }
    .wmc-hero-lead { font-size: 15px; line-height: 1.68; margin-bottom: 26px; }
    .wmc-hero-actions { flex-direction: column; width: 100%; gap: 14px; }
    .wmc-btn-primary { width: 100%; justify-content: center; padding: 15px 22px; font-size: 15.5px; }
    .wmc-hero-second { font-size: 14.5px; }
    .wmc-hero-img-frame { border-radius: 18px; }

    .wmc-testi-sec { padding: 48px 0; }
    .wmc-testi-card { padding: 28px 22px; border-radius: 18px; }
    .wmc-testi-quote { font-size: 15px; line-height: 1.68; margin-bottom: 22px; }
    .wmc-testi-avatar { width: 52px; height: 52px; }

    .wmc-sec-head { margin-bottom: 32px; }
    .wmc-sec-head h2 { font-size: clamp(24px, 6.2vw, 32px); margin-bottom: 12px; }

    .wmc-for-grid { grid-template-columns: minmax(0, 1fr); gap: 14px; }
    .wmc-for-card { padding: 22px 18px; border-radius: 16px; gap: 14px; }
    .wmc-for-icon { width: 40px; height: 40px; border-radius: 11px; }
    .wmc-for-card p { flex: 1; min-width: 0; font-size: 14.8px; }

    .wmc-toggle-btn { padding: 16px; gap: 12px; }
    .wmc-toggle-title { flex: 1; min-width: 0; font-size: 15.5px; word-break: break-word; }
    .wmc-toggle-icon { width: 28px; height: 28px; min-width: 28px; }
    .wmc-toggle-content { padding: 0 16px 18px; font-size: 14.5px; }

    .wmc-start-grid { grid-template-columns: minmax(0, 1fr); gap: 16px; margin-bottom: 0; }
    .wmc-start-card { padding: 24px 20px; border-radius: 16px; }

    .wmc-table-wrap { border-radius: 16px; }
    .wmc-table thead th,
    .wmc-table tbody td { padding: 14px 16px; font-size: 14px; }

    .wmc-takeover-card { padding: 28px 22px 28px 26px; border-radius: 18px; }
    .wmc-takeover-card h2 { font-size: clamp(22px, 5.8vw, 28px); margin-bottom: 12px; }
    .wmc-takeover-card p { font-size: 15px; line-height: 1.68; }

    .wmc-faq-list { gap: 10px; }
    .wmc-faq-item { border-radius: 14px; }
    .wmc-faq-trigger { padding: 15px 16px; gap: 12px; }
    .wmc-faq-question { flex: 1; min-width: 0; font-size: 15px; line-height: 1.4; }
    .wmc-faq-icon { width: 26px; height: 26px; min-width: 26px; }
    .wmc-faq-body { padding: 0 16px 16px; font-size: 14px; line-height: 1.65; }

    .wmc-cta-sec { padding: 24px 0 64px; }
    .wmc-cta-card { padding: 38px 20px; border-radius: 20px; }
    .wmc-cta-card h2 { font-size: clamp(22px, 6vw, 30px); margin-bottom: 12px; }
    .wmc-cta-card > .wmc-cta-content > p { font-size: 14.5px; line-height: 1.6; margin-bottom: 24px; }
    .wmc-btn-cta { width: 100%; justify-content: center; padding: 14px 22px; font-size: 15px; }
    .wmc-next-wrap { margin-top: 32px; padding-top: 26px; }
    .wmc-next-step { padding: 16px; }
  }

  @media (max-width: 480px) {
    .wmc-wrap { padding: 0 16px; }
    .wmc-sec { padding: 48px 0; }
    .wmc-hero { padding: 40px 0 48px; }
    .wmc-hero h1 { font-size: clamp(24px, 7.2vw, 31px); }
    .wmc-hero-lead { font-size: 14.5px; line-height: 1.65; margin-bottom: 22px; }
    .wmc-btn-primary { padding: 14px 18px; font-size: 14.5px; }
    .wmc-hero-img-frame { border-radius: 14px; }
    .wmc-faq-trigger { padding: 14px; }
    .wmc-faq-body { padding: 0 14px 15px; font-size: 13.8px; }
  }

  @media (prefers-reduced-motion: reduce) {
    .wmc-page *, .wmc-page *::before, .wmc-page *::after { animation: none !important; transition: none !important; }
    .wmc-rv { opacity: 1; transform: none; }
  }

  /* =========================================================
     DESIGN REFRESH (motion, depth and colour; content unchanged)
     ========================================================= */
  .wmc-sec-head h2 { letter-spacing: -0.035em; }

  /* ---------- Hero ---------- */
  .wmc-hero { padding: 104px 0 104px; }
  .wmc-hero-glow--a { animation: wmc-drift 16s ease-in-out infinite alternate; }
  .wmc-hero-glow--b { animation: wmc-drift 20s ease-in-out infinite alternate-reverse; }
  @keyframes wmc-drift { to { transform: translate(70px, 50px) scale(1.12); } }
  .wmc-hero h1 { font-size: clamp(34px, 4.3vw, 56px); line-height: 1.07; letter-spacing: -0.04em; }
  .wmc-grad-text {
    background: linear-gradient(90deg, #4F46E5, #2563EB, #0EA5E9, #10B981, #4F46E5);
    background-size: 300% 100%;
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
    animation: wmc-shine 9s linear infinite;
  }
  @keyframes wmc-shine { to { background-position: -300% 0; } }
  .wmc-btn-primary { position: relative; overflow: hidden; }
  .wmc-btn-primary::after {
    content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: skewX(-20deg); transition: left .7s ease;
  }
  .wmc-btn-primary:hover::after { left: 120%; }
  .wmc-hero-second { text-decoration: none; padding: 12px 4px; position: relative; }
  .wmc-hero-second::after {
    content: ""; position: absolute; left: 4px; right: 4px; bottom: 8px; height: 2px; border-radius: 2px;
    background: var(--wmc-grad); transform-origin: left; transition: transform .3s ease;
  }
  .wmc-hero-second:hover::after { transform: scaleX(.4); }

  .wmc-hero-visual { position: relative; padding: 0; }
  .wmc-hero-img-frame {
    position: relative; z-index: 1; border: 0; border-radius: 26px;
    box-shadow: none;
  }

  /* ---------- Testimonial ---------- */
  .wmc-testi-sec { background: linear-gradient(180deg, #F8FAFC, #FFFFFF); }
  .wmc-testi-card {
    overflow: hidden; isolation: isolate; border-radius: 28px; border-color: transparent;
    box-shadow: 0 30px 70px -40px rgba(11, 19, 36, .4);
    padding: 52px 56px;
  }
  .wmc-testi-card::before {
    content: "\201C"; position: absolute; z-index: -1; right: 36px; top: -20px;
    font-family: Georgia, serif; font-size: 220px; line-height: 1; color: rgba(79, 70, 229, .08);
  }
  .wmc-testi-card::after { content: ""; position: absolute; left: 0; top: 0; right: 0; height: 5px; background: linear-gradient(90deg, #4F46E5, #0EA5E9, #10B981); }
  .wmc-testi-avatar { border: 0; padding: 3px; background: var(--wmc-grad); width: 66px; height: 66px; }
  .wmc-testi-avatar img { border-radius: 50%; }

  /* ---------- Who a Care Plan is for ---------- */
  .wmc-for-grid { gap: 20px; }
  .wmc-for-card { position: relative; overflow: hidden; isolation: isolate; border-radius: 22px; padding: 30px 28px; align-items: center; }
  .wmc-for-card::after {
    content: ""; position: absolute; z-index: -1; width: 200px; height: 200px; right: -80px; bottom: -110px; border-radius: 50%;
    background: radial-gradient(circle, rgba(79, 70, 229, .12), transparent 70%);
    transform: scale(.6); opacity: 0; transition: transform .5s ease, opacity .5s ease;
  }
  .wmc-for-card:hover { transform: translateY(-5px); box-shadow: 0 28px 50px -28px rgba(79, 70, 229, .45); }
  .wmc-for-card:hover::after { transform: scale(1); opacity: 1; }
  .wmc-for-icon { width: 54px; height: 54px; border-radius: 16px; border: 0; transition: background .3s ease, color .3s ease, transform .3s ease; }
  .wmc-for-card:hover .wmc-for-icon { background: var(--wmc-grad); color: #fff; transform: rotate(-8deg); }

  /* ---------- What a Care Plan covers (dark) ---------- */
  .wmc-covers-sec { overflow: clip; isolation: isolate; }
  .wmc-covers-sec::before {
    content: ""; position: absolute; z-index: -1; inset: 0;
    background:
      radial-gradient(circle at 10% 10%, rgba(79,70,229,.42), transparent 38%),
      radial-gradient(circle at 90% 90%, rgba(16,185,129,.24), transparent 40%),
      radial-gradient(rgba(255,255,255,.06) 1px, transparent 1.2px) 0 0 / 26px 26px;
    animation: wmc-breathe 12s ease-in-out infinite alternate;
  }
  @keyframes wmc-breathe { to { opacity: .65; transform: scale(1.06); } }
  .wmc-toggle-content { padding: 0 24px 22px 80px; }
  .wmc-toggle-item { position: relative; }

  /* ---------- How a Care Plan starts: connected steps ---------- */
  .wmc-start-grid { position: relative; counter-reset: wmc-step; }
  .wmc-start-grid::before { /* dashed line joining the four steps */
    content: ""; position: absolute; left: 12%; right: 12%; top: 55px; height: 2px;
    background: repeating-linear-gradient(90deg, #C7D2FE 0 8px, transparent 8px 16px);
  }
  .wmc-start-card { position: relative; border-radius: 24px; align-items: center; text-align: center; padding: 34px 28px 32px; }
  .wmc-start-card::before {
    counter-increment: wmc-step; content: counter(wmc-step);
    position: absolute; top: 18px; right: 20px;
    width: 28px; height: 28px; border-radius: 50%;
    display: grid; place-items: center;
    background: var(--wmc-primary-soft); color: var(--wmc-primary); font-size: 13px; font-weight: 800;
  }
  .wmc-start-card:hover { transform: translateY(-6px); box-shadow: 0 30px 56px -30px rgba(79, 70, 229, .45); }
  .wmc-start-icon {
    width: 64px; height: 64px; border-radius: 50%; border: 0;
    background: var(--wmc-grad); color: #fff;
    box-shadow: 0 0 0 8px #FFFFFF, 0 14px 30px -10px rgba(79, 70, 229, .6);
    margin-bottom: 22px;
  }
  .wmc-start-card:hover .wmc-start-icon { animation: wmc-wiggle .6s ease; }
  @keyframes wmc-wiggle { 30% { transform: rotate(-10deg) scale(1.06); } 60% { transform: rotate(8deg); } }
  .wmc-start-note {
    position: relative; display: flex; align-items: center; justify-content: center; gap: 14px;
    background: #ECFDF5; border-color: rgba(16, 185, 129, .25); border-radius: 999px;
    padding: 18px 30px; color: #065F46;
  }
  .wmc-start-note::before {
    content: ""; flex-shrink: 0; width: 36px; height: 36px; border-radius: 50%;
    background: #25D366 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z'/%3E%3C/svg%3E") center/18px no-repeat;
  }

  /* ---------- Plans and prices ---------- */
  .wmc-plans-sec { overflow: hidden; isolation: isolate; }
  .wmc-plans-sec::before {
    content: ""; position: absolute; z-index: -1; width: 700px; height: 700px; left: 50%; top: 40%; transform: translate(-50%, -50%); border-radius: 50%;
    background: radial-gradient(circle, rgba(79, 70, 229, .10), transparent 65%);
  }
  .wmc-table-wrap { border-radius: 26px; border-color: transparent; box-shadow: 0 34px 70px -40px rgba(11, 19, 36, .45); }
  .wmc-table thead th { padding: 24px; font-size: 18px; background: #0B1324; border-bottom: 0; }
  .wmc-table thead th:nth-child(3) { background: var(--wmc-grad); position: relative; }
  .wmc-table tbody td:nth-child(3) { background: rgba(79, 70, 229, .045); }
  .wmc-table tbody tr:hover td { background: #F5F7FF; }
  .wmc-table tbody tr:hover td:nth-child(3) { background: rgba(79, 70, 229, .09); }
  .wmc-table tbody tr:nth-last-child(-n+2) td:not(:first-child) { font-size: 17px; letter-spacing: -0.01em; }
  .wmc-table tbody tr:nth-last-child(-n+2) td:nth-child(3) { color: var(--wmc-primary-hover); }
  .wmc-plans-link a { display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px; border-radius: 999px; background: #fff; border: 1px solid var(--wmc-primary-border); text-decoration: none; transition: background .25s ease, color .25s ease, transform .25s ease; }
  .wmc-plans-link a::after { content: "→"; transition: transform .25s ease; }
  .wmc-plans-link a:hover { background: var(--wmc-primary); color: #fff; transform: translateY(-2px); }
  .wmc-plans-link a:hover::after { transform: translateX(3px); }

  /* ---------- Take over sites ---------- */
  .wmc-takeover-card {
    isolation: isolate; border: 0; border-radius: 28px; padding: 56px 56px 56px 60px;
    background: linear-gradient(135deg, #EEF2FF 0%, #F0F9FF 55%, #ECFDF5 100%);
    box-shadow: 0 30px 60px -40px rgba(79, 70, 229, .45);
  }
  .wmc-takeover-card::before { width: 6px; background: linear-gradient(180deg, #4F46E5, #0EA5E9, #10B981); background-size: 100% 200%; animation: wmc-flow 4s linear infinite; }
  @keyframes wmc-flow { to { background-position: 0 -200%; } }
  .wmc-takeover-card::after { /* large faint handover arrows */
    content: ""; position: absolute; z-index: -1; right: -30px; bottom: -40px; width: 240px; height: 240px; opacity: .08;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%234F46E5' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M17 1l4 4-4 4'/%3E%3Cpath d='M3 11V9a4 4 0 0 1 4-4h14'/%3E%3Cpath d='M7 23l-4-4 4-4'/%3E%3Cpath d='M21 13v2a4 4 0 0 1-4 4H3'/%3E%3C/svg%3E") center/contain no-repeat;
    animation: wmc-spin 40s linear infinite;
  }

  /* ---------- FAQ ---------- */
  .wmc-faq-sec { background: var(--wmc-bg-soft); }
  .wmc-faq-item { border-radius: 18px; transition: border-color .25s ease, box-shadow .25s ease; }
  .wmc-faq-item:hover { border-color: #CBD5E1; }
  .wmc-faq-item.is-open { box-shadow: 0 20px 44px -26px rgba(79, 70, 229, .4); }
  .wmc-faq-item.is-open .wmc-faq-icon { background: var(--wmc-grad); border-color: transparent; color: #fff; }

  /* ---------- CTA ---------- */
  .wmc-cta-sec { background: var(--wmc-bg-soft); padding-top: 0; }
  .wmc-cta-card { isolation: isolate; }
  .wmc-cta-card::before { animation: wmc-drift 14s ease-in-out infinite alternate; }
  .wmc-cta-card::after { animation: wmc-drift 18s ease-in-out infinite alternate-reverse; }
  .wmc-btn-cta { animation: wmc-pulse 2.8s ease-in-out infinite; }
  @keyframes wmc-pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(129, 140, 248, .5); } 50% { box-shadow: 0 0 0 12px rgba(129, 140, 248, 0); } }
  .wmc-next-grid { position: relative; }
  .wmc-next-step { transition: background .3s ease, border-color .3s ease, transform .3s ease; }
  .wmc-next-step:hover { background: rgba(255,255,255,.09); border-color: rgba(165, 180, 252, .45); transform: translateY(-3px); }
  .wmc-next-num { box-shadow: 0 0 0 5px rgba(129, 140, 248, .18); }

  /* ---------- responsive ---------- */
  @media (max-width: 1024px) {
    .wmc-hero-visual { max-width: 640px; }
    .wmc-covers-layout { grid-template-columns: minmax(0, 1fr); gap: 36px; }
    .wmc-covers-visual-col { position: static; max-width: 640px; margin: 0 auto; width: 100%; }
    .wmc-covers-head h2, .wmc-covers-lead { text-align: center; }
    .wmc-start-grid::before { display: none; }
  }
  @media (max-width: 768px) {
    .wmc-hero { padding: 48px 0 60px; }
    .wmc-testi-card { padding: 28px 20px; border-radius: 20px; }
    .wmc-testi-card::before { font-size: 140px; right: 16px; }
    .wmc-testi-avatar { width: 72px; height: 72px; }
    .wmc-for-card { padding: 20px 18px; }
    .wmc-for-icon { width: 44px; height: 44px; border-radius: 13px; }
    .wmc-for-card:hover, .wmc-start-card:hover { transform: none; }
    .wmc-toggle-num { width: 38px; height: 38px; border-radius: 11px; }
    .wmc-toggle-num svg { width: 18px; height: 18px; }
    .wmc-toggle-content { padding: 0 16px 16px 64px; }
    /* steps: compact rows with the icon on the left */
    .wmc-start-card { display: grid; grid-template-columns: 52px minmax(0, 1fr); column-gap: 16px; align-items: start; text-align: left; padding: 22px 20px; }
    .wmc-start-icon { grid-row: span 2; width: 52px; height: 52px; margin: 0; box-shadow: 0 10px 20px -10px rgba(79, 70, 229, .6); }
    .wmc-start-icon svg { width: 20px; height: 20px; }
    .wmc-start-card h3 { font-size: 18px; margin-bottom: 6px; padding-right: 34px; }
    .wmc-start-card p { font-size: 14.5px; grid-column: 2; padding-right: 32px; }
    /* plans table: keep the row names in view while it scrolls sideways */
    .wmc-table-wrap { max-width: 100%; }
    .wmc-table tbody td:first-child, .wmc-table thead th:first-child { position: sticky; left: 0; z-index: 1; }
    .wmc-table tbody td:first-child { background: #FFFFFF; box-shadow: 1px 0 0 var(--wmc-line); }
    .wmc-table thead th:first-child { background: #0B1324; }
    .wmc-table tbody td:first-child, .wmc-table thead th:first-child { width: 128px; min-width: 128px; }
    .wmc-table thead th { font-size: 15px; padding: 16px; }
    .wmc-table tbody tr:nth-last-child(-n+2) td:not(:first-child) { font-size: 15px; }
    .wmc-takeover-card { padding: 28px 20px 28px 24px; border-radius: 20px; }
    .wmc-takeover-card::after { width: 160px; height: 160px; }
  }
  @media (max-width: 480px) {
    .wmc-table tbody td:first-child, .wmc-table thead th:first-child { width: 110px; min-width: 110px; padding: 12px 10px; font-size: 13px; }
    .wmc-table thead th, .wmc-table tbody td { padding: 12px; font-size: 13.5px; }
    .wmc-takeover-card { padding: 24px 18px 24px 22px; }
    .wmc-cta-card { padding: 32px 16px; border-radius: 18px; }
    .wmc-next-step { padding: 14px; gap: 12px; }
    .wmc-next-step p { flex: 1; min-width: 0; font-size: 14px; }
  }
</style>

<div class="wmc-page">

  <!-- =========================================================
       1. HERO SECTION (LEFT CONTENT, RIGHT IMAGE)
       ========================================================= -->
  <section class="wmc-hero">
    <span class="wmc-hero-glow wmc-hero-glow--a" aria-hidden="true"></span>
    <span class="wmc-hero-glow wmc-hero-glow--b" aria-hidden="true"></span>
    <div class="wmc-wrap">
      <div class="wmc-hero-grid">
        <div class="wmc-hero-content">
          <h1 class="wmc-rv"><span class="wmc-grad-text">Website maintenance</span> in Kerala, with a named contact and agreed response times</h1>

          <p class="wmc-hero-lead brd-rv wmc-rv" style="--i:1">
            A website starts going out of date the day it launches. Doctors join and leave, timings change, plugins need updates, and someone has to notice when a form stops sending. Our Care Plans are a monthly arrangement where we take care of all of that, with a named contact and agreed response times. Digibeat looks after websites from Kozhikode for hospitals, clinics and businesses across Kerala and the Gulf.
          </p>

          <div class="wmc-hero-actions wmc-rv" style="--i:2">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="wmc-btn-primary">
              <span>Ask about a Care Plan</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>

            <a href="#plans-prices" class="wmc-hero-second">
              <span>See Care Plan prices &darr;</span>
            </a>
          </div>
        </div>

        <div class="wmc-hero-visual wmc-rv" style="--i:2">
          <div class="wmc-hero-img-frame">
            <img src="<?php echo esc_url($tpl_uri . '/assets/images/harvay-web.webp'); ?>" alt="Website maintenance and Care Plans in Kerala" width="1200" height="900">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       1.5 TESTIMONIAL OF SAJI MATHEW
       ========================================================= -->
  <section class="wmc-sec wmc-testi-sec">
    <div class="wmc-wrap">
      <article class="wmc-testi-card wmc-rv">
        <div class="wmc-testi-top">
          <img src="<?php echo esc_url($tpl_uri . '/assets/clients/bmh-color.png'); ?>" alt="Baby Memorial Hospital" class="wmc-testi-logo" loading="lazy">
        </div>
        <blockquote class="wmc-testi-quote">
          “Digibeat has been providing web hosting and related services for Baby Memorial Hospitals for many years. We are highly satisfied with their professionalism, technical expertise, and commitment to delivering reliable services. Their team is responsive, dependable, and always willing to support our requirements promptly. We appreciate their consistent service quality and look forward to our continued association.”
        </blockquote>
        <div class="wmc-testi-author">
          <span class="wmc-testi-avatar">
            <img src="<?php echo esc_url($tpl_uri . '/assets/images/saji_mathew.webp'); ?>" alt="Saji Mathew" width="160" height="160" loading="lazy">
          </span>
          <div class="wmc-testi-details">
            <h4>Mr. Saji Mathew</h4>
            <p>Group CTO, Baby Memorial Hospitals</p>
          </div>
        </div>
      </article>
    </div>
  </section>

  <!-- =========================================================
       2. WHO A CARE PLAN IS FOR (CARDS)
       ========================================================= -->
  <section class="wmc-sec wmc-for-sec border-top">
    <div class="wmc-wrap">
      <div class="wmc-sec-head wmc-rv">
        <h2>Who a Care Plan is for</h2>
      </div>

      <div class="wmc-for-grid">
        <div class="wmc-for-card wmc-rv" style="--i:0">
          <div class="wmc-for-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>
          </div>
          <p><b>Hospitals and clinics without a web person on staff</b>, where doctor changes and new timings pile up in someone’s inbox.</p>
        </div>

        <div class="wmc-for-card wmc-rv" style="--i:1">
          <div class="wmc-for-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
          </div>
          <p><b>Teams that update the site themselves</b> but want someone to handle updates, backups and the occasional broken page.</p>
        </div>

        <div class="wmc-for-card wmc-rv" style="--i:2">
          <div class="wmc-for-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          </div>
          <p><b>Sites built by another agency</b> that has stopped replying.</p>
        </div>

        <div class="wmc-for-card wmc-rv" style="--i:3">
          <div class="wmc-for-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
          </div>
          <p><b>Businesses running SEO or Google Ads</b>, where a slow page or broken form wastes the money spent bringing visitors in.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       3. WHAT A CARE PLAN COVERS (TOGGLE)
       ========================================================= -->
  <?php
  $covers_icons = array(
    '<path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>',
    '<path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/>',
    '<path d="M20 16.6A5 5 0 0 0 18 7h-1.3A8 8 0 1 0 4 15.3"/><path d="M12 12v9"/><path d="m8 17 4 4 4-4"/>',
    '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
    '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
    '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
    '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
  );
  ?>
  <section class="wmc-sec wmc-covers-sec">
    <div class="wmc-wrap">
      <div class="wmc-covers-layout">
        <!-- Left: Heading + Intro + Sticky Image -->
        <div class="wmc-covers-visual-col">
          <div class="wmc-covers-head wmc-rv">
            <h2>What a Care Plan covers</h2>
            <p class="wmc-covers-lead">
              Every Care Plan includes scheduled updates, off-server backups, security monitoring, and a named contact you can message directly.
            </p>
          </div>
          <div class="wmc-covers-img-frame wmc-rv" style="--i:1">
            <img src="<?php echo esc_url($tpl_uri . '/assets/images/cac-web.webp'); ?>" alt="What a Care Plan covers" loading="lazy" width="1200" height="900">
          </div>
        </div>

        <!-- Right: Toggles -->
        <div class="wmc-covers-content-col">
          <div class="wmc-toggles-list wmc-rv" id="wmcCoversList" style="--i:1">
            <?php foreach ($covers_items as $i => $item) : $is_first = ($i === 0); ?>
              <div class="wmc-toggle-item<?php echo $is_first ? ' is-open' : ''; ?>">
                <button type="button" class="wmc-toggle-btn" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>">
                  <span class="wmc-toggle-num" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><?php echo $covers_icons[$i] ?? ''; ?></svg></span>
                  <span class="wmc-toggle-title"><?php echo esc_html($item[0]); ?></span>
                  <span class="wmc-toggle-icon" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                  </span>
                </button>
                <div class="wmc-toggle-body"<?php echo $is_first ? ' style="max-height: none;"' : ''; ?>>
                  <div class="wmc-toggle-content">
                    <?php echo $item[1]; ?>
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
       4. HOW A CARE PLAN STARTS (CARDS)
       ========================================================= -->
  <section class="wmc-sec wmc-start-sec border-top">
    <div class="wmc-wrap">
      <div class="wmc-sec-head wmc-rv">
        <h2>How a Care Plan starts</h2>
      </div>

      <div class="wmc-start-grid">
        <div class="wmc-start-card wmc-rv" style="--i:0">
          <div class="wmc-start-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </div>
          <h3>Free site review.</h3>
          <p>We check your site’s software, speed, security, backups, forms and hosting, and tell you what condition it’s in.</p>
        </div>

        <div class="wmc-start-card wmc-rv" style="--i:1">
          <div class="wmc-start-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
          </div>
          <h3>Setup.</h3>
          <p>We take a full backup, set up monitoring and note every domain and SSL renewal date.</p>
        </div>

        <div class="wmc-start-card wmc-rv" style="--i:2">
          <div class="wmc-start-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          </div>
          <h3>Every month.</h3>
          <p>Updates, checks and backups run on schedule, and you get a short report.</p>
        </div>

        <div class="wmc-start-card wmc-rv" style="--i:3">
          <div class="wmc-start-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
          </div>
          <p>When you need a change, you message your named contact on WhatsApp or email, and it’s done within your plan’s response time.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       5. PLANS AND PRICES (TABLE)
       ========================================================= -->
  <section class="wmc-sec wmc-plans-sec border-top" id="plans-prices">
    <div class="wmc-wrap">
      <div class="wmc-sec-head wmc-rv">
        <h2>Plans and prices</h2>
      </div>

      <div class="wmc-table-wrap wmc-rv">
        <div class="wmc-table-scroll">
          <table class="wmc-table">
            <thead>
              <tr>
                <th></th>
                <th>Basic</th>
                <th>Standard</th>
                <th>Hospital</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($plan_rows as $row) : ?>
                <tr>
                  <td><?php echo esc_html($row[0]); ?></td>
                  <td><?php echo esc_html($row[1]); ?></td>
                  <td><?php echo esc_html($row[2]); ?></td>
                  <td><?php echo esc_html($row[3]); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="wmc-plans-link wmc-rv">
        <a href="<?php echo esc_url(home_url('/package/')); ?>">See all our packages and prices.</a>
      </div>
    </div>
  </section>

  <!-- =========================================================
       6. WE CAN TAKE OVER SITES BUILT BY OTHERS
       ========================================================= -->
  <section class="wmc-sec wmc-takeover-sec border-top">
    <div class="wmc-wrap">
      <div class="wmc-takeover-card wmc-rv">
        <h2>We can take over sites built by others</h2>
        <p>
          If another agency built your site and you’ve lost touch with them, we’ll review it first and tell you what condition it’s in before you sign up. The review covers the software versions, security, backups, speed and who holds the domain and hosting logins. If something needs fixing before the plan starts, we quote it separately. If you can’t get into your domain or hosting account, we’ll help you recover access
        </p>
      </div>
    </div>
  </section>

  <!-- =========================================================
       7. WEBSITE MAINTENANCE QUESTIONS (FAQ)
       ========================================================= -->
  <section class="wmc-sec wmc-faq-sec border-top">
    <div class="wmc-wrap">
      <div class="wmc-sec-head wmc-rv">
        <h2>Website maintenance questions</h2>
      </div>

      <div class="wmc-faq-list" id="wmcFaqList">
        <?php foreach ($faqs as $i => $faq) : $is_first = ($i === 0); ?>
          <div class="wmc-faq-item<?php echo $is_first ? ' is-open' : ''; ?>">
            <button type="button" class="wmc-faq-trigger" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>">
              <span class="wmc-faq-question"><?php echo esc_html($faq[0]); ?></span>
              <span class="wmc-faq-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
              </span>
            </button>
            <div class="wmc-faq-content"<?php echo $is_first ? ' style="max-height: none;"' : ''; ?>>
              <div class="wmc-faq-body">
                <?php echo esc_html($faq[1]); ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- =========================================================
       8. CLOSING CTA + 3 STEPS UNDER BUTTON
       ========================================================= -->
  <section class="wmc-sec wmc-cta-sec">
    <div class="wmc-wrap">
      <div class="wmc-cta-card wmc-rv">
        <div class="wmc-cta-content">
          <h2>Want someone to look after your website?</h2>
          <p>
            Send us your website address. We’ll review it for free, tell you what condition it’s in, and suggest the plan that fits.
          </p>

          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="wmc-btn-cta">
            <span>Ask about a Care Plan</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>

          <div class="wmc-next-wrap">
            <div class="wmc-next-title">What happens next</div>
            <div class="wmc-next-grid">
              <div class="wmc-next-step">
                <span class="wmc-next-num">1</span>
                <p>A 30-minute call this week to understand your site.</p>
              </div>
              <div class="wmc-next-step">
                <span class="wmc-next-num">2</span>
                <p>A free review of your site, and a recommended plan, within 3 working days.</p>
              </div>
              <div class="wmc-next-step">
                <span class="wmc-next-num">3</span>
                <p>Once you agree, we take a full backup, set up monitoring and start that month.</p>
              </div>
            </div>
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

    function initReveal() {
      var els = document.querySelectorAll('.wmc-page .wmc-rv');
      document.querySelectorAll('.wmc-hero .wmc-rv').forEach(function (el) {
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
      initAccordion('#wmcCoversList', '.wmc-toggle-item', '.wmc-toggle-btn', '.wmc-toggle-body');
      initAccordion('#wmcFaqList', '.wmc-faq-item', '.wmc-faq-trigger', '.wmc-faq-content');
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