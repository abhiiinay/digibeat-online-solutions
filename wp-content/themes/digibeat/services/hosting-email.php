<?php
/**
 * Template Name: Services - Hosting & Business Email
 * Slug: hosting-email
 * URL: /services/hosting-email/
 *
 * Business email and web hosting in Kerala, looked after by people you can call
 */
$pageTitle   = "Business Email & Web Hosting in Kerala — Digibeat";
$pageDesc    = "Business email and web hosting in Kerala for hospitals, colleges and businesses. Google Workspace, Microsoft 365, cPanel email, Linux hosting, DigitalOcean, AWS and Hostinger.";
$active_page = 'services';

include get_template_directory() . '/header.php';

$tpl_uri = get_template_directory_uri();

/* Inline brand logo badges */
$logo_gws = '<span class="hse-brand-pill" aria-label="Google Workspace"><svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.5c-.3 1.5-1.1 2.8-2.4 3.6v3h3.9c2.3-2.1 3.5-5.2 3.5-8.8z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1C3.3 21.4 7.3 24 12 24z"/><path fill="#FBBC05" d="M5.3 14.3c-.2-.7-.4-1.5-.4-2.3s.1-1.6.4-2.3V6.6H1.3C.5 8.2 0 10.1 0 12s.5 3.8 1.3 5.4l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4C17.9 1.2 15.2 0 12 0 7.3 0 3.3 2.6 1.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg></span>';

$logo_m365 = '<span class="hse-brand-pill" aria-label="Microsoft 365"><svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><rect x="1" y="1" width="10" height="10" fill="#F25022"/><rect x="13" y="1" width="10" height="10" fill="#7FBA00"/><rect x="1" y="13" width="10" height="10" fill="#00A4EF"/><rect x="13" y="13" width="10" height="10" fill="#FFB900"/></svg></span>';

$logo_cpanel = '<span class="hse-brand-pill"><img class="hse-brand-logo" src="' . esc_url($tpl_uri . '/assets/logo/cpanel.png') . '" alt="cPanel" width="60" height="20"></span>';

$logo_whm = '<span class="hse-brand-pill"><img class="hse-brand-logo" src="' . esc_url($tpl_uri . '/assets/logo/cpanel.png') . '" alt="cPanel / WHM" width="60" height="20"></span>';

$logo_do = '<span class="hse-brand-pill"><img class="hse-brand-logo" src="' . esc_url($tpl_uri . '/assets/logo/digitalocean.svg') . '" alt="DigitalOcean" width="24" height="20"></span>';

$logo_aws = '<span class="hse-brand-pill"><img class="hse-brand-logo" src="' . esc_url($tpl_uri . '/assets/logo/aws.svg') . '" alt="AWS" width="34" height="20"></span>';

$logo_hostinger = '<span class="hse-brand-pill" aria-label="Hostinger"><svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path fill="#673DE6" d="M5 3v18h3.8v-7.2h6.4V21H19V3h-3.8v7.1H8.8V3H5z"/></svg></span>';

/* Email provider headings: [name, icon] */
$email_heads = array(
  array('Google Workspace', $logo_gws),
  array('Microsoft 365',    $logo_m365),
  array('cPanel email',     $logo_cpanel),
);

/* Email comparison rows */
$email_rows = array(
  array('Best for', 'Teams that already use Gmail, Google Drive and Meet', 'Teams that work in Outlook, Word and Excel', 'Small teams that need simple, low-cost email'),
  array('Email app', 'Gmail, on web and phone', 'Outlook, on desktop, web and phone', 'Webmail (Roundcube), or any mail app on phone and laptop'),
  array('Comes with', 'Drive, Docs, Sheets, Meet, Calendar', 'Teams, OneDrive, and the Word and Excel apps on most plans', 'Email only'),
  array('Cost', 'Per user, per month, at Google’s own price', 'Per user, per month, at Microsoft’s own price', 'Included with your website hosting'),
);

/* Hosting comparison rows: [type, icon, best for] */
$hosting_rows = array(
  array('Shared cPanel hosting (Linux)', $logo_cpanel, 'Most clinic, school and business websites'),
  array('Reseller hosting', $logo_whm, 'Organisations running several websites, like a hospital group with separate sites for its college and academy'),
  array('Cloud servers on DigitalOcean', $logo_do, 'Busier websites, online stores and web applications'),
  array('Cloud servers on AWS', $logo_aws, 'Large web applications, heavy traffic, or clients whose IT policy requires AWS'),
  array('Hostinger', $logo_hostinger, 'Budget-friendly managed hosting for smaller sites'),
);

/* Includes sections structured for toggle accordion layout */
$email_includes = array(
  array(
    'title' => 'Department addresses',
    'desc'  => 'Addresses such as appointments@ and careers@, routed to the right people so enquiries never get missed.',
    'icon'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>'
  ),
  array(
    'title' => 'Mailbox migration',
    'desc'  => 'Zero-downtime migration from Gmail, Rediffmail or your old host, including old emails and folders where possible.',
    'icon'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>'
  ),
  array(
    'title' => 'Deliverability settings (SPF, DKIM, DMARC)',
    'desc'  => 'Configured so your emails reach inboxes instead of spam folders, and spammers cannot easily fake your domain name.',
    'icon'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>'
  ),
  array(
    'title' => 'Phone and laptop setup help',
    'desc'  => 'Step-by-step assistance for your staff to configure Outlook, Gmail, Apple Mail or phone apps smoothly.',
    'icon'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>'
  ),
  array(
    'title' => 'Adding and removing users',
    'desc'  => 'Fast turnaround when people join or leave your team, ensuring former staff do not keep access to sensitive company emails.',
    'icon'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>'
  ),
);

$hosting_includes = array(
  array(
    'title' => 'SSL certificate',
    'desc'  => 'Installed and renewed automatically, so your website displays the trusted padlock and secure https protocol.',
    'icon'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>'
  ),
  array(
    'title' => 'Daily backups',
    'desc'  => 'Automated daily backups kept off the live server with a verified restore process (based on package chosen).',
    'icon'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>'
  ),
  array(
    'title' => 'Uptime monitoring',
    'desc'  => '24/7 monitoring alerts us the moment a site becomes unreachable, so we can fix issues often before you notice.',
    'icon'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>'
  ),
  array(
    'title' => 'Domain management',
    'desc'  => 'Domain renewal dates tracked so nothing expires by accident. Domains stay registered under your organisation’s name.',
    'icon'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>'
  ),
);

/* FAQ items */
$faqs = array(
  array(
    'Should we choose Google Workspace, Microsoft 365 or cPanel email?',
    'If your staff already use Gmail and Google Drive, choose Google Workspace. If they work in Outlook, Word and Excel, choose Microsoft 365. If you need simple email for a few people at the lowest cost, cPanel email comes free with your hosting. We’ll recommend one after a short call.'
  ),
  array(
    'How much does business email cost?',
    'Google Workspace and Microsoft 365 are charged per user, per month, at Google’s and Microsoft’s own prices, plus a one-time setup fee of ₹2000. cPanel email is included with your hosting. <a href="' . esc_url(home_url('/package/')) . '">See our packages.</a>'
  ),
  array(
    'How much does hosting cost?',
    'Shared hosting starts from ₹3,000 a year. Cloud hosting on DigitalOcean or AWS is quoted based on your traffic and the size of your website or application.'
  ),
  array(
    'Can we keep our old emails when we move?',
    'Yes, in most cases. We move existing emails from Gmail, Rediffmail or your old host into the new mailboxes, and switch over at a quiet time so nothing is lost.'
  ),
  array(
    'Our emails keep going to spam. Can you fix that?',
    'Usually, yes. The most common cause is missing SPF, DKIM or DMARC records on your domain. We check them, fix them, and test that your emails reach Gmail and Outlook inboxes.'
  ),
  array(
    'Can you move our existing website to your hosting?',
    'Yes. We move it, test it on the new server, and switch over with little or no downtime.'
  ),
  array(
    'Who owns the domain and hosting?',
    'You do. Domains are registered in your organisation’s name, and you get the logins for your hosting and email admin panels. If you ever move away, we hand everything over.'
  ),
);
?>

<style>
  :root {
    --hse-bg: #FFFFFF;
    --hse-bg-soft: #F8FAFC;
    --hse-ink: #0B1324;
    --hse-body: #475569;
    --hse-muted: #64748B;
    --hse-primary: #4F46E5;
    --hse-primary-hover: #4338CA;
    --hse-primary-soft: #EEF2FF;
    --hse-primary-border: rgba(79, 70, 229, 0.18);
    --hse-line: #E2E8F0;
    --hse-shadow: 0 4px 20px rgba(11, 19, 36, 0.05);
    --hse-shadow-lg: 0 18px 40px -12px rgba(11, 19, 36, 0.09);
    --hse-radius: 20px;
    --hse-grad: linear-gradient(135deg, #4F46E5 0%, #2563EB 55%, #0EA5E9 100%);
  }

  .hse-page {
    background-color: var(--hse-bg);
    color: var(--hse-ink);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
    overflow-x: clip;
    line-height: 1.6;
  }
  .hse-page * { box-sizing: border-box; }

  .hse-wrap { max-width: 1240px; margin: 0 auto; padding: 0 24px; }

  .hse-sec { padding: 96px 0; position: relative; background-color: #FFFFFF; }
  .hse-sec.border-top { border-top: 1px solid var(--hse-line); }

  .hse-sec-head { max-width: 820px; margin: 0 auto 44px; text-align: center; }
  .hse-sec-head h2 {
    font-size: clamp(30px, 3.8vw, 44px);
    font-weight: 800;
    line-height: 1.15;
    color: var(--hse-ink);
    letter-spacing: -0.03em;
    margin: 0 0 14px;
  }
  .hse-sec-lead {
    font-size: clamp(16.5px, 1.5vw, 18.5px);
    line-height: 1.65;
    color: var(--hse-body);
    margin: 0 auto;
  }
  .hse-page a:focus-visible, .hse-page button:focus-visible { outline: 3px solid rgba(79, 70, 229, .4); outline-offset: 3px; }

  .hse-rv { opacity: 0; transform: translateY(22px); transition: opacity .75s ease, transform .75s cubic-bezier(.2,.8,.2,1); transition-delay: calc(var(--i, 0) * 80ms); }
  .hse-rv.is-in { opacity: 1; transform: none; }

  /* =========================================================
     1. HERO SECTION (LEFT CONTENT, RIGHT IMAGE)
     ========================================================= */
  .hse-hero {
    position: relative;
    isolation: isolate;
    padding: 96px 0 92px;
    background: linear-gradient(180deg, #F5F7FF 0%, #FFFFFF 100%);
    border-bottom: 1px solid var(--hse-line);
    overflow: hidden;
  }
  .hse-hero .hse-wrap { max-width: 1360px; }
  .hse-hero-glow { position: absolute; z-index: -1; border-radius: 50%; filter: blur(80px); pointer-events: none; }
  .hse-hero-glow--a { width: 520px; height: 520px; left: -180px; top: -200px; background: rgba(99, 102, 241, .22); }
  .hse-hero-glow--b { width: 480px; height: 480px; right: -140px; bottom: -220px; background: rgba(14, 165, 233, .18); }

  .hse-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 0.96fr) minmax(0, 1.04fr);
    gap: 48px;
    align-items: center;
  }
  .hse-hero-content { min-width: 0; }
  .hse-hero h1 {
    font-size: clamp(32px, 4.2vw, 52px);
    font-weight: 800;
    line-height: 1.12;
    letter-spacing: -0.035em;
    color: var(--hse-ink);
    margin: 0 0 24px;
  }
  .hse-hero-lead {
    font-size: clamp(16.5px, 1.45vw, 18.5px);
    line-height: 1.72;
    color: var(--hse-body);
    margin: 0 0 34px;
    max-width: 620px;
  }
  .hse-hero-actions {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    flex-wrap: wrap;
    gap: 18px 24px;
  }
  .hse-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--hse-grad);
    color: #FFFFFF;
    padding: 16px 30px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: transform .24s ease, box-shadow .24s ease;
    box-shadow: 0 12px 28px -10px rgba(79, 70, 229, 0.55);
  }
  .hse-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 34px -10px rgba(79, 70, 229, 0.65);
    color: #FFFFFF;
  }
  .hse-btn-primary svg { transition: transform .2s ease; }
  .hse-btn-primary:hover svg { transform: translateX(3px); }

  .hse-hero-second {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 15.5px;
    font-weight: 600;
    color: var(--hse-ink);
    text-decoration: underline;
    text-underline-offset: 4px;
    transition: color .2s ease;
  }
  .hse-hero-second:hover { color: var(--hse-primary); }

  .hse-hero-visual { min-width: 0; width: 100%; }
  .hse-hero-img-frame {
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid var(--hse-line);
    box-shadow: 0 18px 44px -14px rgba(11, 19, 36, 0.12);
    
  }
  .hse-hero-img-frame img {
    width: 100%;
    height: auto;
    display: block;
    aspect-ratio: 4 / 3;
    object-fit: cover;
  }

  /* =========================================================
     2. BUSINESS EMAIL & 3. WEB HOSTING TABLES + INCLUDES
     ========================================================= */
  .hse-email-sec { background: #FFFFFF; }
  .hse-hosting-sec { background: var(--hse-bg-soft); }

  .hse-table-wrap {
    max-width: 1160px;
    margin: 0 auto 28px;
    background: #FFFFFF;
    border: 1px solid var(--hse-line);
    border-radius: 22px;
    overflow: hidden;
    box-shadow: var(--hse-shadow);
  }
  .hse-table-scroll {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }
  .hse-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 720px;
  }
  .hse-table thead th {
    background: var(--hse-ink);
    color: #FFFFFF;
    text-align: left;
    padding: 20px 24px;
    font-size: 16px;
    font-weight: 700;
  }
  .hse-table thead th:first-child {
    width: 22%;
    color: rgba(255,255,255,0.75);
    font-size: 13.5px;
    text-transform: uppercase;
    letter-spacing: 0.06em;
  }
  .hse-table--hosting thead th:first-child {
    width: 24%;
    color: #FFFFFF;
    font-size: 16px;
    text-transform: none;
    letter-spacing: 0;
  }
  .hse-table--hosting thead th:nth-child(2) {
    width: 140px;
    white-space: nowrap;
  }
  /* slightly tighter gap between hosting type and logo card */
  .hse-table--hosting thead th:first-child,
  .hse-table--hosting tbody td:first-child { padding-right: 12px; }
  .hse-table--hosting thead th:nth-child(2),
  .hse-table--hosting tbody td:nth-child(2) { padding-left: 12px; }
  .hse-table tbody tr {
    border-bottom: 1px solid var(--hse-line);
    transition: background 0.15s ease;
  }
  .hse-table tbody tr:last-child { border-bottom: none; }
  .hse-table tbody tr:hover { background: #F8FAFC; }
  .hse-table tbody td {
    padding: 18px 24px;
    font-size: 15px;
    line-height: 1.58;
    color: var(--hse-body);
    vertical-align: middle;
  }
  .hse-table tbody td:first-child {
    font-weight: 700;
    color: var(--hse-ink);
  }

  .hse-brand-pill {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    border-radius: 12px;
    background: #FFFFFF;
    border: 1px solid var(--hse-line);
    box-shadow: 0 2px 8px rgba(11, 19, 36, 0.04);
    font-size: 14.5px;
    font-weight: 700;
    color: var(--hse-ink);
    white-space: nowrap;
  }

  .hse-rec-note {
    max-width: 1040px;
    margin: 0 auto 40px;
    background: var(--hse-primary-soft);
    border: 1px solid var(--hse-primary-border);
    border-radius: 16px;
    padding: 20px 26px;
    font-size: 16px;
    line-height: 1.68;
    color: var(--hse-ink);
  }

  .hse-includes-box {
    max-width: 1160px;
    margin: 0 auto;
    background: #FFFFFF;
    border: 1px solid var(--hse-line);
    border-radius: 22px;
    padding: 36px 34px;
    box-shadow: var(--hse-shadow);
  }
  .hse-includes-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--hse-ink);
    margin: 0 0 22px;
  }
  .hse-includes-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px 28px;
  }
  .hse-inc-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
  }
  .hse-inc-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #ECFDF5;
    color: #059669;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    margin-top: 2px;
  }
  .hse-inc-item p {
    margin: 0;
    font-size: 15.5px;
    line-height: 1.65;
    color: var(--hse-body);
  }

  /* =========================================================
     INCLUDES TOGGLE LAYOUT (DARK BG MATCHING WEBSITE MAINTENANCE)
     ========================================================= */
  .hse-includes-sec {
    background: var(--hse-ink);
    color: #FFFFFF;
    overflow: clip;
    position: relative;
    isolation: isolate;
  }
  .hse-includes-sec::before {
    content: "";
    position: absolute;
    z-index: -1;
    width: 680px;
    height: 680px;
    border-radius: 50%;
    left: 20%;
    top: 25%;
    background: radial-gradient(circle, rgba(79, 70, 229, 0.18), transparent 70%);
    pointer-events: none;
  }
  .hse-includes-sec .hse-wrap {
    max-width: 1360px;
  }
  .hse-inc-layout {
    display: grid;
    grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
    gap: 56px;
    align-items: start;
  }
  .hse-inc-visual-col {
    position: sticky;
    top: 100px;
  }
  .hse-inc-head {
    max-width: 820px;
    margin: 0 auto 48px;
    text-align: center;
  }
  .hse-inc-head h3 {
    font-size: clamp(32px, 4vw, 48px);
    font-weight: 800;
    line-height: 1.08;
    letter-spacing: -0.035em;
    color: #FFFFFF;
    margin: 0 0 14px;
  }
  .hse-inc-lead {
    font-size: 16.5px;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.72);
    margin: 0 auto;
    max-width: 720px;
  }
  .hse-inc-img-frame {
    border-radius: 22px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow: 0 32px 64px -24px rgba(0, 0, 0, 0.65);
    background: #0F172A;
  }
  .hse-inc-img-frame img {
    width: 100%;
    height: auto;
    display: block;
    aspect-ratio: 4 / 3;
    object-fit: cover;
  }
  .hse-inc-toggles-col {
    min-width: 0;
    width: 100%;
  }
  .hse-inc-toggles-list {
    width: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .hse-inc-toggle-item {
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.09);
    overflow: hidden;
    transition: background .3s ease, border-color .3s ease;
  }
  .hse-inc-toggle-item:hover {
    border-color: rgba(129, 140, 248, 0.35);
  }
  .hse-inc-toggle-item.is-open {
    background: rgba(255, 255, 255, 0.07);
    border-color: rgba(129, 140, 248, 0.5);
  }
  .hse-inc-toggle-btn {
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
  .hse-inc-toggle-icon-box {
    flex-shrink: 0;
    width: 44px;
    height: 44px;
    border-radius: 13px;
    display: grid;
    place-items: center;
    background: rgba(129, 140, 248, 0.14);
    color: #A5B4FC;
    transition: background .3s ease, color .3s ease;
  }
  .hse-inc-toggle-item.is-open .hse-inc-toggle-icon-box {
    background: var(--hse-grad);
    color: #FFFFFF;
  }
  .hse-inc-toggle-title {
    flex: 1;
    font-size: clamp(16px, 1.45vw, 18px);
    font-weight: 400;
    line-height: 1.35;
    letter-spacing: -0.01em;
    color: #FFFFFF;
  }
  .hse-inc-toggle-state-icon {
    flex-shrink: 0;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #FFFFFF;
    transition: transform .3s cubic-bezier(.4,0,.2,1), background .2s ease, border-color .2s ease, color .2s ease;
  }
  .hse-inc-toggle-item.is-open .hse-inc-toggle-state-icon {
    transform: rotate(45deg);
    background: #FFFFFF;
    border-color: #FFFFFF;
    color: var(--hse-ink);
  }
  .hse-inc-toggle-body {
    max-height: 0;
    overflow: hidden;
    transition: max-height .32s cubic-bezier(.4,0,.2,1);
  }
  .hse-inc-toggle-content {
    padding: 0 24px 22px;
    font-size: 15.5px;
    line-height: 1.7;
    color: rgba(255, 255, 255, 0.78);
  }

  /* =========================================================
     4. FAQ
     ========================================================= */
  .hse-faq-sec { background: #FFFFFF; }
  .hse-faq-list {
    max-width: 880px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }
  .hse-faq-item {
    background: #FFFFFF;
    border: 1px solid var(--hse-line);
    border-radius: 16px;
    overflow: hidden;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .hse-faq-item.is-open {
    border-color: var(--hse-primary-border);
    box-shadow: 0 10px 28px rgba(11, 19, 36, 0.06);
  }
  .hse-faq-trigger {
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
  .hse-faq-question {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--hse-ink);
    line-height: 1.4;
    transition: color 0.2s ease;
  }
  .hse-faq-item.is-open .hse-faq-question { color: var(--hse-primary); }
  .hse-faq-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--hse-bg-soft);
    border: 1px solid var(--hse-line);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: var(--hse-ink);
    transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1), background 0.2s, border-color 0.2s;
  }
  .hse-faq-item.is-open .hse-faq-icon {
    transform: rotate(45deg);
    background: var(--hse-primary-soft);
    border-color: var(--hse-primary-border);
    color: var(--hse-primary);
  }
  .hse-faq-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.32s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .hse-faq-body {
    padding: 0 24px 22px;
    font-size: 15.5px;
    line-height: 1.7;
    color: var(--hse-body);
  }
  .hse-faq-body a {
    color: var(--hse-primary);
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
  }
  .hse-faq-body a:hover { color: var(--hse-primary-hover); }

  /* =========================================================
     RESPONSIVE STYLES
     ========================================================= */
  @media (max-width: 1100px) {
    .hse-hero { padding: 76px 0 80px; }
    .hse-sec { padding: 80px 0; }
    .hse-hero-grid { gap: 40px; }
  }

  @media (max-width: 1024px) {
    .hse-hero-grid { grid-template-columns: minmax(0, 1fr); gap: 40px; }
    .hse-hero-content { text-align: center; }
    .hse-hero-lead { margin-left: auto; margin-right: auto; }
    .hse-hero-actions { justify-content: center; }
    .hse-hero-visual { max-width: 720px; margin: 0 auto; width: 100%; }
  }

  @media (max-width: 768px) {
    .hse-wrap { padding: 0 20px; }
    .hse-sec { padding: 56px 0; }
    .hse-hero { padding: 48px 0 56px; }
    .hse-hero h1 { font-size: clamp(27px, 7.2vw, 38px); line-height: 1.15; margin-bottom: 16px; }
    .hse-hero-lead { font-size: 15px; line-height: 1.68; margin-bottom: 26px; }
    .hse-hero-actions { flex-direction: column; width: 100%; gap: 14px; }
    .hse-btn-primary { width: 100%; justify-content: center; padding: 15px 22px; font-size: 15.5px; }
    .hse-hero-second { font-size: 14.5px; }
    .hse-hero-img-frame { border-radius: 18px; }

    .hse-sec-head { margin-bottom: 28px; }
    .hse-sec-head h2 { font-size: clamp(24px, 6.2vw, 32px); margin-bottom: 12px; }
    .hse-sec-lead { font-size: 15px; }

    .hse-table-wrap { border-radius: 16px; max-width: 100%; }
    .hse-table thead th,
    .hse-table tbody td { padding: 14px 14px; font-size: 13.5px; }
    .hse-table tbody td:first-child,
    .hse-table thead th:first-child {
      position: sticky;
      left: 0;
      z-index: 1;
      width: 118px;
      min-width: 118px;
    }
    .hse-table tbody td:first-child { background: #FFFFFF; box-shadow: 1px 0 0 var(--hse-line); }
    .hse-table thead th:first-child { background: var(--hse-ink); }
    .hse-brand-pill { padding: 8px 12px; font-size: 13.5px; }

    .hse-rec-note { padding: 18px; font-size: 14.8px; margin-bottom: 28px; }
    .hse-includes-box { padding: 24px 18px; border-radius: 16px; }
    .hse-includes-title { font-size: 18px; margin-bottom: 16px; }
    .hse-includes-grid { grid-template-columns: minmax(0, 1fr); gap: 14px; }
    .hse-inc-item p { flex: 1; min-width: 0; font-size: 14.5px; }

    .hse-faq-list { gap: 10px; }
    .hse-faq-item { border-radius: 14px; }
    .hse-faq-trigger { padding: 15px 16px; gap: 12px; }
    .hse-faq-question { flex: 1; min-width: 0; font-size: 15px; line-height: 1.4; }
    .hse-faq-icon { width: 26px; height: 26px; min-width: 26px; }
    .hse-faq-body { padding: 0 16px 16px; font-size: 14px; line-height: 1.65; }
  }

  @media (max-width: 480px) {
    .hse-wrap { padding: 0 16px; }
    .hse-sec { padding: 48px 0; }
    .hse-hero { padding: 40px 0 48px; }
    .hse-hero h1 { font-size: clamp(24px, 7.2vw, 31px); }
    .hse-hero-lead { font-size: 14.5px; line-height: 1.65; margin-bottom: 22px; }
    .hse-btn-primary { padding: 14px 18px; font-size: 14.5px; }
    .hse-hero-img-frame { border-radius: 14px; }
    .hse-faq-trigger { padding: 14px; }
    .hse-faq-body { padding: 0 14px 15px; font-size: 13.8px; }
  }

  @media (prefers-reduced-motion: reduce) {
    .hse-page *, .hse-page *::before, .hse-page *::after { animation: none !important; transition: none !important; }
    .hse-rv { opacity: 1; transform: none; }
  }

  /* =========================================================
     DESIGN REFRESH (motion, depth and colour; content unchanged)
     ========================================================= */
  .hse-sec-head h2 { letter-spacing: -0.035em; }
  .hse-brand-logo { display: block; height: 20px; width: auto; max-width: 90px; object-fit: contain; }

  /* Provider icon + name (table headings, mobile card headings, hosting type cells) */
  .hse-th-brand { display: inline-flex; align-items: center; gap: 10px; color: #FFFFFF; }
  .hse-th-brand .hse-brand-pill { padding: 6px 8px; border-radius: 10px; box-shadow: none; }


  /* ---------- Hero ---------- */
  .hse-hero { padding: 104px 0 104px; }
  .hse-hero-glow--a { animation: hse-drift 16s ease-in-out infinite alternate; }
  .hse-hero-glow--b { animation: hse-drift 20s ease-in-out infinite alternate-reverse; }
  @keyframes hse-drift { to { transform: translate(70px, 50px) scale(1.12); } }
  .hse-hero h1 { font-size: clamp(34px, 4.3vw, 56px); line-height: 1.07; letter-spacing: -0.04em; }
  .hse-grad-text {
    background: linear-gradient(90deg, #4F46E5, #2563EB, #0EA5E9, #10B981, #4F46E5);
    background-size: 300% 100%;
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
    animation: hse-shine 9s linear infinite;
  }
  @keyframes hse-shine { to { background-position: -300% 0; } }
  .hse-btn-primary { position: relative; overflow: hidden; }
  .hse-btn-primary::after {
    content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: skewX(-20deg); transition: left .7s ease;
  }
  .hse-btn-primary:hover::after { left: 120%; }
  .hse-hero-second { text-decoration: none; padding: 12px 4px; position: relative; text-align: left; }
  .hse-hero-second::after {
    content: ""; position: absolute; left: 4px; right: 4px; bottom: 8px; height: 2px; border-radius: 2px;
    background: var(--hse-grad); transform-origin: left; transition: transform .3s ease;
  }
  .hse-hero-second:hover::after { transform: scaleX(.4); }

  .hse-hero-visual { position: relative; padding: 0; }
  .hse-hero-img-frame { position: relative; z-index: 1; border: 0; border-radius: 26px; box-shadow: none; }

  /* ---------- Tables ---------- */
  .hse-email-sec, .hse-hosting-sec { overflow: clip; isolation: isolate; }
  .hse-email-sec::before, .hse-hosting-sec::before {
    content: ""; position: absolute; z-index: -1; width: 760px; height: 760px; border-radius: 50%; left: 50%; top: 30%; transform: translateX(-50%);
    background: radial-gradient(circle, rgba(79, 70, 229, .08), transparent 65%);
  }
  .hse-table-wrap { border-radius: 26px; border-color: transparent; box-shadow: 0 34px 70px -40px rgba(11, 19, 36, .45); }
  .hse-table thead th { padding: 24px; font-size: 17px; border-bottom: 0; }
  .hse-table thead tr { background: linear-gradient(90deg, #0B1324, #1E1B4B); }
  .hse-table thead th { background: transparent; }
  .hse-table tbody tr:hover td { background: #F5F7FF; }
  .hse-table tbody td { transition: background .2s ease; }
  .hse-brand-pill { padding: 10px 16px; border-radius: 14px; transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
  .hse-th-brand .hse-brand-pill { padding: 6px 8px; border-radius: 10px; }
  .hse-table tbody tr:hover .hse-brand-pill { transform: translateY(-2px); border-color: var(--hse-primary-border); box-shadow: 0 10px 22px -12px rgba(79, 70, 229, .45); }

  .hse-rec-note { position: relative; display: flex; gap: 16px; align-items: flex-start; border-radius: 20px; padding: 22px 26px; background: linear-gradient(135deg, #EEF2FF, #F0F9FF); }
  .hse-rec-note::before {
    content: ""; flex-shrink: 0; width: 40px; height: 40px; border-radius: 12px;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M9 18h6'/%3E%3Cpath d='M10 22h4'/%3E%3Cpath d='M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.2 1 2V17h6v-.3c0-.8.4-1.5 1-2A7 7 0 0 0 12 2z'/%3E%3C/svg%3E") center/20px no-repeat, var(--hse-grad);
    box-shadow: 0 10px 22px -10px rgba(79, 70, 229, .7);
  }

  .hse-includes-box { border: 0; border-radius: 26px; padding: 40px; background: #FFFFFF; box-shadow: 0 30px 60px -40px rgba(11, 19, 36, .4); position: relative; overflow: hidden; isolation: isolate; }
  .hse-includes-box::before { content: ""; position: absolute; left: 0; top: 0; right: 0; height: 4px; background: linear-gradient(90deg, #4F46E5, #0EA5E9, #10B981); }
  .hse-includes-title { font-size: 22px; letter-spacing: -0.015em; }
  .hse-includes-grid { gap: 12px; }
  .hse-inc-item {
    padding: 16px 18px; border-radius: 16px;
    background: #F8FAFC; border: 1px solid transparent;
    transition: background .25s ease, border-color .25s ease, transform .25s ease;
  }
  .hse-inc-item:hover { background: #FFFFFF; border-color: rgba(16, 185, 129, .3); transform: translateY(-2px); }
  .hse-inc-icon { width: 30px; height: 30px; transition: background .25s ease, color .25s ease, transform .25s ease; }
  .hse-inc-item:hover .hse-inc-icon { background: #10B981; color: #fff; transform: scale(1.1); }

  /* email options as swipeable cards (phones only) */
  .hse-email-cards, .hse-email-dots { display: none; }

  /* ---------- FAQ ---------- */
  .hse-faq-sec { background: var(--hse-bg-soft); }
  .hse-faq-item { border-radius: 18px; transition: border-color .25s ease, box-shadow .25s ease; }
  .hse-faq-item:hover { border-color: #CBD5E1; }
  .hse-faq-item.is-open { box-shadow: 0 20px 44px -26px rgba(79, 70, 229, .4); }
  .hse-faq-item.is-open .hse-faq-icon { background: var(--hse-grad); border-color: transparent; color: #fff; }

  /* ---------- responsive ---------- */
  @media (max-width: 1024px) {
    .hse-hero-visual { max-width: 640px; }
    .hse-hero-second { text-align: center; }
    .hse-inc-layout { grid-template-columns: minmax(0, 1fr); gap: 32px; }
    .hse-inc-visual-col { position: static; max-width: 640px; margin: 0 auto; width: 100%; text-align: center; }
    .hse-inc-head h3, .hse-inc-lead { text-align: center; }
  }
  @media (max-width: 768px) {
    .hse-hero { padding: 48px 0 60px; }
    .hse-hero-second { font-size: 14px; line-height: 1.45; }
    .hse-includes-sec { margin-top: 36px; padding-top: 36px; }
    .hse-inc-toggle-btn { padding: 14px 16px; gap: 12px; }
    .hse-inc-toggle-icon-box { width: 38px; height: 38px; border-radius: 11px; }
    .hse-inc-toggle-icon-box svg { width: 18px; height: 18px; }
    .hse-inc-toggle-content { padding: 0 16px 16px 66px; font-size: 14.5px; }

    /* email: table becomes swipeable cards, one per option */
    #compare-email .hse-table-wrap { display: none; }
    .hse-email-cards {
      display: flex; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory;
      margin: 0 -20px 14px; padding: 6px 20px 18px; scrollbar-width: none;
    }
    .hse-email-cards::-webkit-scrollbar { display: none; }
    .hse-ecard {
      flex: 0 0 84%; scroll-snap-align: center;
      background: #FFFFFF; border-radius: 22px; overflow: hidden;
      box-shadow: 0 20px 44px -28px rgba(11, 19, 36, .45); border: 1px solid var(--hse-line);
    }
    .hse-ecard__head { padding: 18px; background: linear-gradient(90deg, #0B1324, #1E1B4B); }
    .hse-ecard__head .hse-brand-pill { box-shadow: none; }
    .hse-ecard dl { margin: 0; padding: 4px 18px 10px; }
    .hse-ecard dt { margin: 14px 0 3px; font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--hse-muted); }
    .hse-ecard dd { margin: 0 0 12px; padding-bottom: 12px; border-bottom: 1px solid var(--hse-line); font-size: 14.5px; line-height: 1.55; color: var(--hse-ink); }
    .hse-ecard dd:last-child { border-bottom: 0; padding-bottom: 4px; }
    .hse-email-dots { display: flex; justify-content: center; gap: 6px; margin-bottom: 26px; }
    .hse-email-dots button { width: 7px; height: 7px; padding: 0; border: 0; border-radius: 999px; background: #CBD5E1; cursor: pointer; transition: width .3s ease, background .3s ease; }
    .hse-email-dots button.is-on { width: 22px; background: var(--hse-primary); }

    /* hosting: each table row becomes a card */
    .hse-hosting-sec .hse-table-wrap { background: transparent; box-shadow: none; border-radius: 0; overflow: visible; }
    .hse-hosting-sec .hse-table-scroll { overflow: visible; }
    .hse-table--hosting { min-width: 0; display: block; }
    .hse-table--hosting thead { display: none; }
    .hse-table--hosting tbody { display: grid; gap: 12px; }
    .hse-table--hosting tbody tr {
      display: grid; grid-template-columns: minmax(0, 1fr); gap: 10px;
      padding: 18px; border-radius: 18px; border: 1px solid var(--hse-line) !important;
      background: #FFFFFF; box-shadow: 0 14px 30px -24px rgba(11, 19, 36, .4);
    }
    .hse-table--hosting tbody td { padding: 0; font-size: 14.5px; background: transparent !important; position: static !important; width: auto !important; min-width: 0 !important; box-shadow: none !important; }
    .hse-table--hosting tbody td:first-child { order: 2; font-size: 16px; padding: 0; }
    .hse-table--hosting tbody td:nth-child(2) { order: 1; padding: 0; }
    .hse-table--hosting tbody td:nth-child(3) { order: 3; color: var(--hse-body); }

    .hse-rec-note { padding: 16px; gap: 12px; border-radius: 16px; }
    .hse-rec-note::before { width: 34px; height: 34px; border-radius: 10px; background-size: 18px, auto; }
    .hse-includes-box { padding: 24px 16px 16px; border-radius: 20px; }
    .hse-inc-item { padding: 12px 14px; border-radius: 14px; gap: 12px; }
    .hse-inc-item:hover { transform: none; }
  }
  /* ---------- Closing CTA ---------- */
  .hse-cta-sec { padding: 32px 0 110px; background: var(--hse-bg-soft); }
  .hse-cta-card {
    background: linear-gradient(135deg, #0B1324 0%, #111827 100%);
    border-radius: 28px;
    padding: 72px 48px;
    text-align: center;
    color: #FFFFFF;
    position: relative;
    overflow: hidden;
    isolation: isolate;
    box-shadow: 0 24px 60px -12px rgba(11, 19, 36, 0.25);
  }
  .hse-cta-card::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(79, 70, 229, 0.24) 0%, transparent 70%);
    pointer-events: none;
    animation: hse-drift 14s ease-in-out infinite alternate;
  }
  .hse-cta-card::after {
    content: "";
    position: absolute;
    bottom: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(14, 165, 233, 0.18) 0%, transparent 70%);
    pointer-events: none;
    animation: hse-drift 18s ease-in-out infinite alternate-reverse;
  }
  .hse-cta-content {
    position: relative;
    z-index: 2;
    max-width: 960px;
    margin: 0 auto;
  }
  .hse-cta-card h2 {
    font-size: clamp(28px, 3.6vw, 42px);
    font-weight: 800;
    line-height: 1.18;
    color: #FFFFFF;
    margin: 0 0 16px;
    letter-spacing: -0.025em;
  }
  .hse-cta-card > .hse-cta-content > p {
    font-size: clamp(16px, 1.5vw, 18.5px);
    line-height: 1.65;
    color: #CBD5E1;
    max-width: 680px;
    margin: 0 auto 32px;
  }
  .hse-btn-cta {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--hse-grad);
    color: #FFFFFF;
    padding: 16px 32px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: transform 0.24s ease, box-shadow 0.24s ease;
    box-shadow: 0 10px 24px rgba(79, 70, 229, 0.4);
  }
  .hse-btn-cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(79, 70, 229, 0.5);
    color: #FFFFFF;
  }
  .hse-next-wrap {
    margin-top: 44px;
    padding-top: 36px;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
    text-align: left;
  }
  .hse-next-title {
    font-size: 15px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #A5B4FC;
    margin: 0 0 20px;
    text-align: center;
  }
  .hse-next-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
  }
  .hse-next-step {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
  }
  .hse-next-num {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: var(--hse-grad);
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 700;
    display: grid;
    place-items: center;
    flex-shrink: 0;
  }
  .hse-next-step p {
    margin: 0;
    font-size: 14.5px;
    line-height: 1.6;
    color: #E2E8F0;
  }

  @media (max-width: 1024px) {
    .hse-next-grid { grid-template-columns: minmax(0, 1fr); gap: 12px; }
  }
  @media (max-width: 768px) {
    .hse-cta-sec { padding: 24px 0 64px; }
    .hse-cta-card { padding: 38px 20px; border-radius: 20px; }
    .hse-cta-card h2 { font-size: clamp(22px, 6vw, 30px); margin-bottom: 12px; }
    .hse-cta-card > .hse-cta-content > p { font-size: 14.5px; line-height: 1.6; margin-bottom: 24px; }
    .hse-btn-cta { width: 100%; justify-content: center; padding: 14px 22px; font-size: 15px; }
    .hse-next-wrap { margin-top: 32px; padding-top: 24px; }
    .hse-next-step { padding: 14px 16px; }
  }
  @media (max-width: 480px) {
    .hse-email-cards { margin: 0 -16px 14px; padding-left: 16px; padding-right: 16px; }
    .hse-ecard { flex-basis: 88%; }
    .hse-brand-pill { padding: 8px 12px; font-size: 13.5px; gap: 8px; }
    .hse-th-brand .hse-brand-pill { padding: 6px 8px; }
    .hse-cta-card { padding: 32px 16px; border-radius: 18px; }
  }
</style>

<div class="hse-page">

  <!-- =========================================================
       1. HERO SECTION (LEFT CONTENT, RIGHT IMAGE)
       ========================================================= -->
  <section class="hse-hero">
    <span class="hse-hero-glow hse-hero-glow--a" aria-hidden="true"></span>
    <span class="hse-hero-glow hse-hero-glow--b" aria-hidden="true"></span>
    <div class="hse-wrap">
      <div class="hse-hero-grid">
        <div class="hse-hero-content">
          <h1 class="hse-rv"><span class="hse-grad-text">Business email and web hosting</span> in Kerala, looked after by people you can call</h1>

          <p class="hse-hero-lead hse-rv" style="--i:1">
            Email that lands in spam, a website that goes down on a Sunday, a domain nobody remembers renewing. These are small problems until they aren’t. We set up and look after business email and hosting, so someone you can call is responsible for them. Digibeat manages domains, email and hosting from Kozhikode for hospitals, colleges and businesses across Kerala and the Gulf.
          </p>

          <div class="hse-hero-actions hse-rv" style="--i:2">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="hse-btn-primary">
              <span>Get an email and hosting quote</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>

            <a href="#compare-email" class="hse-hero-second">
              <span>Not sure which email to choose? Compare them &darr;</span>
            </a>
          </div>
        </div>

        <div class="hse-hero-visual hse-rv" style="--i:2">
          <div class="hse-hero-img-frame">
            <img src="<?php echo esc_url($tpl_uri . '/assets/images/data-center.webp'); ?>" alt="Data center servers powering business email and web hosting" width="1200" height="900">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       2. BUSINESS EMAIL ON YOUR OWN DOMAIN
       ========================================================= -->
  <section class="hse-sec hse-email-sec" id="compare-email">
    <div class="hse-wrap">
      <div class="hse-sec-head hse-rv">
        <h2>Business email on your own domain</h2>
        <p class="hse-sec-lead">
          Three options, all on your own domain (for example name@yourhospital.com):
        </p>
      </div>

      <div class="hse-table-wrap hse-rv">
        <div class="hse-table-scroll">
          <table class="hse-table">
            <thead>
              <tr>
                <th></th>
                <?php foreach ($email_heads as $h) : ?>
                  <th><span class="hse-th-brand"><?php echo $h[1]; ?><span><?php echo esc_html($h[0]); ?></span></span></th>
                <?php endforeach; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($email_rows as $row) : ?>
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

      <!-- Phones: the same comparison as swipeable cards -->
      <div class="hse-email-cards" id="hseEmailCards">
        <?php for ($c = 1; $c <= 3; $c++) : ?>
          <article class="hse-ecard">
            <div class="hse-ecard__head">
              <span class="hse-th-brand"><?php echo $email_heads[$c-1][1]; ?><span><?php echo esc_html($email_heads[$c-1][0]); ?></span></span>
            </div>
            <dl>
              <?php for ($r = 0; $r < count($email_rows); $r++) : ?>
                <dt><?php echo esc_html($email_rows[$r][0]); ?></dt>
                <dd><?php echo esc_html($email_rows[$r][$c]); ?></dd>
              <?php endfor; ?>
            </dl>
          </article>
        <?php endfor; ?>
      </div>
      <div class="hse-email-dots" id="hseEmailDots" aria-hidden="true"></div>

      <div class="hse-rec-note hse-rv">
        We’ll recommend one based on what your team already uses and how much you want to spend. Many hospitals use Google Workspace or Microsoft 365 for management and departments, and cPanel email for general addresses.
      </div>
    </div>
  </section>

  <!-- Every email setup includes: Dark section matching Care Plan covers -->
  <section class="hse-sec hse-includes-sec">
    <div class="hse-wrap">
      <div class="hse-inc-head hse-rv">
        <h3>Every email setup includes</h3>
        <p class="hse-inc-lead">Standard on every domain email configuration, fully managed for your team.</p>
      </div>

      <div class="hse-inc-layout">
        <div class="hse-inc-visual-col">
          <div class="hse-inc-img-frame hse-rv" style="--i:1">
            <img src="<?php echo esc_url($tpl_uri . '/assets/images/email.webp'); ?>" alt="Business email setup on custom domain in Kerala" width="1200" height="900" loading="lazy">
          </div>
        </div>

        <div class="hse-inc-toggles-col">
          <div class="hse-inc-toggles-list hse-rv" id="hseEmailIncludesList" style="--i:1">
            <?php foreach ($email_includes as $i => $item) : $is_open = ($i === 0); ?>
              <div class="hse-inc-toggle-item<?php echo $is_open ? ' is-open' : ''; ?>">
                <button type="button" class="hse-inc-toggle-btn" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
                  <span class="hse-inc-toggle-icon-box" aria-hidden="true"><?php echo $item['icon']; ?></span>
                  <span class="hse-inc-toggle-title"><?php echo esc_html($item['title']); ?></span>
                  <span class="hse-inc-toggle-state-icon" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                  </span>
                </button>
                <div class="hse-inc-toggle-body"<?php echo $is_open ? ' style="max-height: none;"' : ''; ?>>
                  <div class="hse-inc-toggle-content">
                    <p><?php echo esc_html($item['desc']); ?></p>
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
       3. WEB HOSTING THAT FITS YOUR WEBSITE
       ========================================================= -->
  <section class="hse-sec hse-hosting-sec border-top">
    <div class="hse-wrap">
      <div class="hse-sec-head hse-rv">
        <h2>Web hosting that fits your website</h2>
      </div>

      <div class="hse-table-wrap hse-rv">
        <div class="hse-table-scroll">
          <table class="hse-table hse-table--hosting">
            <thead>
              <tr>
                <th>Hosting type</th>
                <th></th>
                <th>Best for</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($hosting_rows as $row) : ?>
                <tr>
                  <td><?php echo esc_html($row[0]); ?></td>
                  <td><?php echo $row[1]; ?></td>
                  <td><?php echo esc_html($row[2]); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <!-- Every hosting plan includes: Dark section matching Care Plan covers -->
  <section class="hse-sec hse-includes-sec">
    <div class="hse-wrap">
      <div class="hse-inc-head hse-rv">
        <h3>Every hosting plan includes</h3>
        <p class="hse-inc-lead">Essential security, backups and uptime protection that come standard with every site.</p>
      </div>

      <div class="hse-inc-layout">
        <div class="hse-inc-visual-col">
          <div class="hse-inc-img-frame hse-rv" style="--i:1">
            <img src="<?php echo esc_url($tpl_uri . '/assets/images/host.webp'); ?>" alt="Managed web hosting infrastructure in Kerala" width="1200" height="900" loading="lazy">
          </div>
        </div>

        <div class="hse-inc-toggles-col">
          <div class="hse-inc-toggles-list hse-rv" id="hseHostingIncludesList" style="--i:1">
            <?php foreach ($hosting_includes as $i => $item) : $is_open = ($i === 0); ?>
              <div class="hse-inc-toggle-item<?php echo $is_open ? ' is-open' : ''; ?>">
                <button type="button" class="hse-inc-toggle-btn" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
                  <span class="hse-inc-toggle-icon-box" aria-hidden="true"><?php echo $item['icon']; ?></span>
                  <span class="hse-inc-toggle-title"><?php echo esc_html($item['title']); ?></span>
                  <span class="hse-inc-toggle-state-icon" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                  </span>
                </button>
                <div class="hse-inc-toggle-body"<?php echo $is_open ? ' style="max-height: none;"' : ''; ?>>
                  <div class="hse-inc-toggle-content">
                    <p><?php echo esc_html($item['desc']); ?></p>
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
       4. FAQ
       ========================================================= -->
  <section class="hse-sec hse-faq-sec border-top">
    <div class="hse-wrap">
      <div class="hse-sec-head hse-rv">
        <h2>FAQ</h2>
      </div>

      <div class="hse-faq-list" id="hseFaqList">
        <?php foreach ($faqs as $i => $faq) : $is_first = ($i === 0); ?>
          <div class="hse-faq-item<?php echo $is_first ? ' is-open' : ''; ?>">
            <button type="button" class="hse-faq-trigger" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>">
              <span class="hse-faq-question"><?php echo esc_html($faq[0]); ?></span>
              <span class="hse-faq-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
              </span>
            </button>
            <div class="hse-faq-content"<?php echo $is_first ? ' style="max-height: none;"' : ''; ?>>
              <div class="hse-faq-body">
                <?php echo $faq[1]; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- =========================================================
       5. CLOSING CTA
       ========================================================= -->
  <section class="hse-sec hse-cta-sec">
    <div class="hse-wrap">
      <div class="hse-cta-card hse-rv">
        <div class="hse-cta-content">
          <h2>Ready for reliable business email and hosting?</h2>
          <p>
            Tell us how many mailboxes you need and what your website runs on. We’ll recommend the right setup and share a clear quote.
          </p>

          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="hse-btn-cta">
            <span>Get an email and hosting quote</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>

          <div class="hse-next-wrap">
            <div class="hse-next-title">What happens next</div>
            <div class="hse-next-grid">
              <div class="hse-next-step">
                <span class="hse-next-num">1</span>
                <p>A quick call to check your domain, current email setup and website traffic.</p>
              </div>
              <div class="hse-next-step">
                <span class="hse-next-num">2</span>
                <p>A clear quote for Google Workspace, Microsoft 365 or hosting within 24 hours.</p>
              </div>
              <div class="hse-next-step">
                <span class="hse-next-num">3</span>
                <p>Zero-downtime migration, SPF/DKIM/DMARC setup and device configuration for your team.</p>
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
    function initFaq() {
      var list = document.querySelector('#hseFaqList');
      if (!list) return;
      var items = list.querySelectorAll('.hse-faq-item');
      if (!items.length) return;

      items.forEach(function (item) {
        var trigger = item.querySelector('.hse-faq-trigger');
        var content = item.querySelector('.hse-faq-content');
        if (!trigger || !content) return;

        trigger.addEventListener('click', function () {
          var isOpen = item.classList.contains('is-open');

          items.forEach(function (sib) {
            if (sib !== item && sib.classList.contains('is-open')) {
              var sibContent = sib.querySelector('.hse-faq-content');
              var sibTrigger = sib.querySelector('.hse-faq-trigger');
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
      var els = document.querySelectorAll('.hse-page .hse-rv');
      document.querySelectorAll('.hse-hero .hse-rv').forEach(function (el) {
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

    // Phones: dots under the swipeable email cards
    function initEmailDots() {
      var list = document.getElementById('hseEmailCards');
      var dots = document.getElementById('hseEmailDots');
      if (!list || !dots) return;
      var cards = list.querySelectorAll('.hse-ecard');
      cards.forEach(function (card) {
        var b = document.createElement('button');
        b.type = 'button'; b.tabIndex = -1;
        b.addEventListener('click', function () {
          list.scrollTo({ left: card.offsetLeft - list.offsetLeft - (list.clientWidth - card.offsetWidth) / 2, behavior: 'smooth' });
        });
        dots.appendChild(b);
      });
      var btns = dots.querySelectorAll('button');
      function update() {
        var mid = list.scrollLeft + list.clientWidth / 2, best = 0, bestD = Infinity;
        cards.forEach(function (c, i) {
          var d = Math.abs(c.offsetLeft - list.offsetLeft + c.offsetWidth / 2 - mid);
          if (d < bestD) { bestD = d; best = i; }
        });
        btns.forEach(function (b, i) { b.classList.toggle('is-on', i === best); });
      }
      list.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });
      update();
    }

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

    function initAll() {
      initAccordion('#hseEmailIncludesList', '.hse-inc-toggle-item', '.hse-inc-toggle-btn', '.hse-inc-toggle-body');
      initAccordion('#hseHostingIncludesList', '.hse-inc-toggle-item', '.hse-inc-toggle-btn', '.hse-inc-toggle-body');
      initEmailDots();
      initFaq();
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