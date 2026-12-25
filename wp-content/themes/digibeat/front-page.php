<?php
/**
 * Template Name: Front Page
 *
 * front-page.php
 * Main home / front page template.
 */

require_once 'blog-data.php';
// --- Data ---
$navLinks = [
    ['label' => 'Services', 'href' => '#', 'active' => true],
    ['label' => 'Solutions', 'href' => '#', 'active' => false],
    ['label' => 'Industries', 'href' => '#', 'active' => false],
    ['label' => 'Works', 'href' => '#', 'active' => false],
    ['label' => 'About', 'href' => 'about', 'active' => false],
    ['label' => 'Careers', 'href' => '#', 'active' => false],
    ['label' => 'Contact', 'href' => 'contact', 'active' => false],
];

// Add this here 👇
if (!function_exists('youtube_id')) {
    function youtube_id($url) {
        if ($url && preg_match('/(?:youtube\.com\/embed\/|youtu\.be\/|v=)([A-Za-z0-9_-]{11})/', $url, $m)) {
            return $m[1];
        }
        return null;
    }
}

// Services — ported from STRATA (orbit navigator + capability cards).
// Trimmed to Digibeat's 4 core service lines.
$services = [
    [
        'key'   => 'web-dev',
        'title' => 'Web Development',
        'desc'  => 'Performance-first builds on modern frameworks, engineered to scale from launch day to a million sessions.',
        'icon'  => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.5 3.8 5.5 3.8 9s-1.3 6.5-3.8 9c-2.5-2.5-3.8-5.5-3.8-9s1.3-6.5 3.8-9z"/>',
    ],
    [
        'key'   => 'it-solutions',
        'title' => 'IT Solutions',
        'desc'  => 'Infrastructure, systems, and support engineered to keep operations running without friction, day or night.',
        'icon'  => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 00.34 1.87l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.7 1.7 0 00-1.87-.34 1.7 1.7 0 00-1.04 1.56V21a2 2 0 11-4 0v-.09A1.7 1.7 0 008.4 19.4a1.7 1.7 0 00-1.87.34l-.06.06a2 2 0 11-2.83-2.83l.06-.06A1.7 1.7 0 004.6 15a1.7 1.7 0 00-1.56-1.04H3a2 2 0 110-4h.09A1.7 1.7 0 004.6 8.6a1.7 1.7 0 00-.34-1.87l-.06-.06a2 2 0 112.83-2.83l.06.06A1.7 1.7 0 008.6 4.6a1.7 1.7 0 001.04-1.56V3a2 2 0 114 0v.09A1.7 1.7 0 0015.4 4.6a1.7 1.7 0 001.87-.34l.06-.06a2 2 0 112.83 2.83l-.06.06A1.7 1.7 0 0019.4 8.6a1.7 1.7 0 001.56 1.04H21a2 2 0 110 4h-.09A1.7 1.7 0 0019.4 15z"/>',
    ],
    [
        'key'   => 'digital-marketing',
        'title' => 'Digital Marketing',
        'desc'  => 'Full-funnel campaigns backed by data, run by people who read the numbers past the dashboard.',
        'icon'  => '<path d="M4 19V9M10 19V4M16 19v-7M22 19H2"/>',
    ],
    [
        'key'   => 'branding',
        'title' => 'Branding',
        'desc'  => 'Identity systems — mark, type, voice — built to hold up across a hundred touchpoints.',
        'icon'  => '<path d="M12 3l3 6 6 1-4.5 4.5L17.5 21 12 17.8 6.5 21l1-6.5L3 10l6-1 3-6z"/>',
    ],
];

// Services Grid content — matches the canonical service templates in /services/
$services_grid = [
    [
        'title' => 'Website Development',
        'desc'  => 'Fast, scalable websites engineered with clean PHP, Gutenberg, and modern frontend stacks.',
        'icon'  => '<path d="m18 16 4-4-4-4M6 8l-4 4 4 4M14.5 4l-5 16"/>',
        'link'  => home_url('/services/website-development/'),
    ],
    [
        'title' => 'Web Design (UI/UX)',
        'desc'  => 'High-converting UI/UX design, interactive Figma prototypes, and cohesive design systems.',
        'icon'  => '<path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
        'link'  => home_url('/services/web-design/'),
    ],
    [
        'title' => 'Custom Web Apps',
        'desc'  => 'Tailored portals, dashboards, and automated workflows built with React, Laravel, and robust APIs.',
        'icon'  => '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18M9 21V9"/>',
        'link'  => home_url('/services/custom-web-apps/'),
    ],
    [
        'title' => 'E-commerce Solutions',
        'desc'  => 'High-converting online stores built on WooCommerce and Shopify with seamless checkout flows.',
        'icon'  => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18M16 10a4 4 0 0 1-8 0"/>',
        'link'  => home_url('/services/e-commerce/'),
    ],
    [
        'title' => 'Mobile App Development',
        'desc'  => 'Cross-platform iOS and Android apps developed with Flutter and React Native for peak performance.',
        'icon'  => '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/>',
        'link'  => home_url('/services/mobile-apps/'),
    ],
    [
        'title' => 'SEO & GEO Services',
        'desc'  => 'Technical SEO, local ranking, and Generative Engine Optimization to lead search and AI discovery.',
        'icon'  => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/>',
        'link'  => home_url('/services/seo/'),
    ],
    [
        'title' => 'Google Ads Management',
        'desc'  => 'High-intent PPC campaigns, negative keyword filtering, and precise conversion rate optimization.',
        'icon'  => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'link'  => home_url('/services/google-ads/'),
    ],
    [
        'title' => 'Social Media Marketing',
        'desc'  => 'Engaging brand feeds, visual asset production, video reels, and high-ROI Meta ad campaigns.',
        'icon'  => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>',
        'link'  => home_url('/services/social-media/'),
    ],
    [
        'title' => 'Branding & Design',
        'desc'  => 'Distinctive brand identities, memorable logos, typography guidelines, and corporate collateral.',
        'icon'  => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        'link'  => home_url('/services/branding/'),
    ],
    [
        'title' => 'Website Maintenance',
        'desc'  => 'Proactive core updates, automated daily backups, security monitoring, and priority technical care.',
        'icon'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
        'link'  => home_url('/services/website-maintenance/'),
    ],
    [
        'title' => 'Hosting & Business Email',
        'desc'  => 'Enterprise cloud hosting, Google Workspace setup, SSL security, and guaranteed 99.9% uptime.',
        'icon'  => '<path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/>',
        'link'  => home_url('/services/hosting-email/'),
    ],
   
];

$siteName    = 'DigiBeat';
$pageTitle   = 'DigiBeat';
$year        = date('Y');
$badgeText   = '';
$heroHeading = 'Ideas. Engineered.<br/>Growth. Delivered.';
$heroSub     = 'We architect premium digital experiences that scale. From neural-driven strategies to high-end aesthetic engineering.';
$ctaLabel    = '';

// About Company section — data only, markup lives inline below (near
// the Capabilities section) so the whole page stays a single file.
$aboutEyebrow      = 'Who We Are';
$aboutHeadingLead  = 'About Our';
$aboutHeadingWord  = 'Company'; // rendered with the blue gradient
$aboutDescription  = "Digibeat was built by engineers and designers who got tired of hand-offs. "
                    . "We keep strategy, build, and growth under one roof, so the people who design "
                    . "your product are the same people accountable for how it performs after launch. "
                    . "No relay race between agencies — one team, one brief, start to finish.";
$aboutStats = [
    ['value' => '120+', 'label' => 'Products shipped'],
    ['value' => '9',    'label' => 'Years in operation'],
    ['value' => '34',   'label' => 'Engineers &amp; strategists'],
];
$aboutCtaLabel = 'Our Story';
$aboutCtaHref  = '#story';
$aboutImage    = get_template_directory_uri() . '/assets/images/home-about.png';
$aboutImageAlt = 'The DigiBeat team at work';


$caseStudiesEyebrow = 'CASE STUDIES';
$caseStudiesHeadingLead   = 'Case';
$caseStudiesHeadingScript = 'Studies';
$caseStudiesSubtitle = 'Real results, real stories, real impact. Explore how we help businesses solve challenges and accelerate growth.';

// Case studies list for front page
$caseStudies = [
    [
        'id'        => 'baby-memorial-hospital',
        'title'     => 'Baby Memorial Hospital',
        'tagline'   => '4 websites, 300+ email accounts and 150+ domains, looked after by one team.',
        'photo'     => get_template_directory_uri() . '/assets/images/bmh-logo.webp',
        'cardImage' => get_template_directory_uri() . '/assets/images/bmh-logo.webp',
    ],
    [
        'id'        => 'snims-hospital',
        'title'     => 'SNIMS Hospital',
        'tagline'   => 'Turning a complex multi-specialty institution into a simple, fast digital front door.',
        'photo'     => get_template_directory_uri() . '/assets/images/sreena.webp',
        'cardImage' => get_template_directory_uri() . '/assets/images/sreena.webp',
    ],
    [
        'id'        => 'elite-mission-hospital',
        'title'     => 'Elite Mission Hospital',
        'tagline'   => 'Organising 30+ specialities and 80+ doctors into a website a patient can navigate in seconds.',
        'photo'     => get_template_directory_uri() . '/assets/images/elite.webp',
        'cardImage' => get_template_directory_uri() . '/assets/images/elite.webp',
    ],
    [
        'id'        => 'rcfi',
        'title'     => 'Relief and Charitable Foundation of India (RCFI)',
        'tagline'   => 'from Excel sheets to one system for 10,000+ charity applications a year',
        'photo'     => get_template_directory_uri() . '/assets/case-studies/rcfi/logo.webp',
        'cardImage' => get_template_directory_uri() . '/assets/case-studies/rcfi/logo.webp',
    ],
];

$testimonialsEyebrow = 'TESTIMONIALS';
$testimonialsHeadingLead   = 'What People';
$testimonialsHeadingScript = 'Say';
$testimonialsSubtitle = 'Real feedback from teams we\'ve shipped products with — on the work, the process, and what it\'s like to build together.';


require_once __DIR__ . '/testimonials-data.php';

$clients = [
    ['name' => 'ZeeQue Preschool',                    'logo' => get_template_directory_uri() . '/assets/clients/zeee.webp'],
    ['name' => 'Markaz',                               'logo' => get_template_directory_uri() . '/assets/clients/markaz.webp'],
    ['name' => 'Utthan',                                'logo' => get_template_directory_uri() . '/assets/clients/utthan.webp'],
    ['name' => 'BMH',                                   'logo' => get_template_directory_uri() . '/assets/clients/bmh.webp'],
    ['name' => 'Edhini Ayurveda',                       'logo' => get_template_directory_uri() . '/assets/clients/edhini.webp'],
    ['name' => 'ALA BMCON',                             'logo' => get_template_directory_uri() . '/assets/clients/bmc.webp'],
    ['name' => 'Dr. Alk',                               'logo' => get_template_directory_uri() . '/assets/clients/dralk.webp'],
    ['name' => 'Prime Ston',                            'logo' => get_template_directory_uri() . '/assets/clients/prime.webp'],
    ['name' => 'Gulf Decorex',                          'logo' => get_template_directory_uri() . '/assets/clients/gulf.webp'],
    ['name' => 'Medichem Disinfectant Industries',      'logo' => get_template_directory_uri() . '/assets/clients/medichem.webp'],
    ['name' => "Dr. Sameeha's Homoeo Home",             'logo' => get_template_directory_uri() . '/assets/clients/drsame.webp'],
    ['name' => 'Gurudeva Charitable Trust',             'logo' => get_template_directory_uri() . '/assets/clients/guru.webp'],
    ['name' => 'Sree Narayana Institute of Medical Sciences', 'logo' => get_template_directory_uri() . '/assets/clients/sreen.webp'],
    ['name' => 'Hulul Tech',                            'logo' => get_template_directory_uri() . '/assets/clients/hulul.webp'],
    ['name' => 'Ayyoobi Educity',                       'logo' => get_template_directory_uri() . '/assets/clients/ayoobi.webp'],
    ['name' => 'Elite Mission Hospital',                'logo' => get_template_directory_uri() . '/assets/clients/elite.webp'],
    ['name' => 'ph7 Indian Organic Spices',             'logo' => get_template_directory_uri() . '/assets/clients/ph7.webp'],
    ['name' => 'AVP',                                   'logo' => get_template_directory_uri() . '/assets/clients/avp.webp'],
    ['name' => 'Tree Health Care',                      'logo' => get_template_directory_uri() . '/assets/clients/tree.webp'],
    ['name' => 'Jajini',                      'logo' => get_template_directory_uri() . '/assets/clients/jajini.webp'],
];

 
// Change this to your real "view all" page.
$view_all_url = home_url('/clients/');



?>
<!DOCTYPE html>
<html class="dark" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<?php if (!current_theme_supports('title-tag')): ?>
<title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : htmlspecialchars($pageTitle); ?></title>
<?php endif; ?>
<link 	href="<?php echo get_template_directory_uri(); ?>/assets/tailwind.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&amp;family=Space+Mono:wght@400;700&amp;family=Inter:wght@400;500&amp;family=Space+Grotesk:wght@500;600;700&amp;family=JetBrains+Mono:wght@400;500&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&amp;display=swap" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<style>
  @font-face {
    font-family: 'Hellix';
    src: url('<?php echo get_template_directory_uri(); ?>/assets/images/Rashid_files/Hellix-Regular.woff2') format('woff2');
    font-weight: 400;
    font-style: normal;
    font-display: swap;
  }
  @font-face {
    font-family: 'Hellix';
    src: url('<?php echo get_template_directory_uri(); ?>/assets/images/Rashid_files/Hellix-Medium.woff2') format('woff2');
    font-weight: 500;
    font-style: normal;
    font-display: swap;
  }
  @font-face {
    font-family: 'Hellix';
    src: url('<?php echo get_template_directory_uri(); ?>/assets/images/Rashid_files/Hellix-SemiBold.woff2') format('woff2');
    font-weight: 600;
    font-style: normal;
    font-display: swap;
  }
  @font-face {
    font-family: 'Hellix';
    src: url('<?php echo get_template_directory_uri(); ?>/assets/images/Rashid_files/Hellix-Bold.woff2') format('woff2');
    font-weight: 700;
    font-style: normal;
    font-display: swap;
  }

    :root {
      --font-body: 'Hellix', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    body {
      background-color: #ececf0;
      color: #e4e1ea;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
      font-family: var(--font-body);
    }

    .gradient-text {
      background: linear-gradient(135deg, #4cd6ff 0%, #ffffff 50%, #ecb2ff 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .glass-card {
      background: rgba(31, 31, 38, 0.4);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.05);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .glass-card:hover {
      background: rgba(31, 31, 38, 0.6);
      border-color: rgba(76, 214, 255, 0.3);
      transform: translateX(8px);
    }

    @media (max-width: 767px) {
      .glass-card:hover {
        transform: none;
      }
    }

    .nav-link {
      @apply text-sm font-medium text-white/70 hover:text-white transition-colors;
    }

    .nav-link.active {
      @apply text-sm font-semibold text-white;
    }

    .nav-icon {
      @apply text-white text-[1.15rem] leading-none;
    }

    .nav-action {
      @apply inline-flex items-center justify-center w-10 h-10 rounded-full bg-transparent text-white/90 transition-all hover:text-white hover:bg-white/5;
    }

    .nav-action:hover .nav-icon {
      color: #ffffff;
    }

    .icon-container {
      background: rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .vertical-text {
      writing-mode: vertical-rl;
      text-transform: uppercase;
      letter-spacing: 0.2em;
      transform: rotate(180deg);
      color: #666;
      font-size: 0.75rem;
      font-weight: 600;
    }

    .animate-float {
      animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    .logo-chip {
      padding: 2px;
      border-radius: 12px;
      background: conic-gradient(from 180deg, #ff5f6d, #ffc371, #4cd6ff, #a855f7, #ec4899, #ff5f6d);
      box-shadow: 0 0 18px rgba(168,85,247,0.45), 0 0 30px rgba(76,214,255,0.3);
      flex-shrink: 0;
    }
    .logo-chip-inner {
      border-radius: 10px;
      background: #ffffff;
      padding: 3px 10px;
    }
    .hero-block {
      min-height: 100svh;
      margin-bottom: 60px;
      background-color: #ececf0;
    }
    .hero-gradient-text {
      background: linear-gradient(135deg, #0f172a 0%, #312e81 50%, #4f46e5 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    #hero-fade-wrap {
      will-change: opacity, transform;
    }

    /* ============================================================
       Hero visual — Neural Signal: gradient blobs + fine grid +
       canvas particle constellation, replacing the stock video.
       ============================================================ */
   .hero-visual { overflow: hidden; }

    .hero-visual__canvas {
      position: absolute; inset: 0;
      width: 100%; height: 100%;
      display: block;
    }
    @media (min-width: 768px) {
      .hero-block {
        margin-bottom: 100px;
      }
    }

    /* ============================================================
       STRATA services block — ported from STRATA (orbit navigator +
       capability cards), scoped under .strata-services so nothing
       here leaks into the rest of the Digibeat page.
       ============================================================ */
    .strata-services{
      --st-black:#000000;
      --st-line:rgba(255,255,255,0.09);
      --st-line-strong:rgba(255,255,255,0.22);
      --st-gray:#bfbfbf;
      --st-gray-dim:#7a7a7a;
      --st-accent:#4d7fff;
      --st-accent-soft:rgba(77,127,255,0.14);
      --st-display:'Inter', sans-serif;
      --st-body:var(--font-body);
      --st-mono:'Inter', sans-serif;
      --st-ease:cubic-bezier(.16,.84,.44,1);
      position:relative;
      padding:180px 0 120px;
      background:#000000;
    }
    /* Orbit ("What we do") and Capabilities are now two separate
       <section> elements — tune their own top/bottom spacing so
       there's real, deliberate space between them (the orbit-count
       label also hangs 40px below the orbit stage, so the next
       section needs enough top padding to clear it). */
    .strata-services#services{
      padding:180px 0 80px;
      background:#000000;
    }
    .strata-services#services-grid{
      padding:100px 0 140px;
      background:#ffffff;
    }
    .strata-services#services-grid h2.big{
      color:#111827;
    }
    .strata-services#services-grid .svc-grid{
      background:rgba(0,0,0,0.08);
      border-color:rgba(0,0,0,0.08);
    }
    .strata-services .wrap{
      max-width:1450px;
      margin:0 auto;
      padding:0 24px;
    }
    .strata-services .reveal{opacity:0;transform:translateY(40px);}
    .strata-services .section-head{margin-bottom:70px;}
    .strata-services .tag{
      font-family:var(--st-mono);font-size:12px;letter-spacing:.2em;text-transform:uppercase;color:var(--st-accent);
      display:flex;align-items:center;gap:10px;margin-bottom:20px;
    }
    .strata-services .tag::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--st-accent);}
    .strata-services h2.big{
      font-family:var(--st-display);font-weight:600;font-size:clamp(32px,4.4vw,56px);line-height:1.05;letter-spacing:-0.01em;
      color:#fff;
    }

    .strata-services .orbit-section-inner{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;}
    .strata-services .orbit-copy p{color:var(--st-gray);font-size:16px;line-height:1.8;max-width:440px;margin-top:22px;font-family:var(--st-body);}
    .strata-services .orbit-list{margin-top:40px;display:flex;flex-direction:column;gap:0;}
    .strata-services .orbit-list button{
      width:100%;text-align:left;padding:16px 0;border-top:1px solid var(--st-line);
      font-family:var(--st-mono);font-size:13px;letter-spacing:.06em;text-transform:uppercase;color:var(--st-gray-dim);
      display:flex;justify-content:space-between;align-items:center;transition:color .3s;background:none;border-left:none;border-right:none;border-bottom:none;cursor:pointer;
    }
    .strata-services .orbit-list button:last-child{border-bottom:1px solid var(--st-line);}
    .strata-services .orbit-list button.active{color:#fff;}
    .strata-services .orbit-list button .idx{font-size:11px;opacity:.6;}

    .strata-services .orbit-stage{
      position:relative;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;
      user-select:none;touch-action:none;
    }
    .strata-services .orbit-stage svg{width:100%;height:100%;overflow:visible;cursor:grab;}
    .strata-services .orbit-stage svg:active{cursor:grabbing;}
    .strata-services .orbit-ring-static{fill:none;stroke:var(--st-line);stroke-width:1;}
    .strata-services .orbit-ring-progress{fill:none;stroke:#fff;stroke-width:1;stroke-linecap:round;transition:stroke-dashoffset .1s linear;}
    .strata-services .orbit-dot{fill:#fff;transition:fill .3s,r .3s;cursor:pointer;}
    .strata-services .orbit-dot.active{fill:var(--st-accent);}
    .strata-services .orbit-center{
      position:absolute;text-align:center;pointer-events:none;
      width:60%;
    }
    .strata-services .orbit-icon{width:52px;height:52px;margin:0 auto 22px;display:flex;align-items:center;justify-content:center;}
    .strata-services .orbit-icon svg{width:100%;height:100%;stroke:#fff;fill:none;stroke-width:1.2;}
    .strata-services .orbit-title{font-family:var(--st-display);font-size:24px;font-weight:600;margin-bottom:10px;color:#fff;}
    .strata-services .orbit-desc{font-family:var(--st-body);font-size:13px;color:var(--st-gray-dim);line-height:1.6;}
    .strata-services .orbit-count{position:absolute;bottom:-40px;left:0;font-family:var(--st-mono);font-size:12px;color:var(--st-gray-dim);letter-spacing:.1em;}

    @media (max-width:900px){
      .strata-services .orbit-section-inner{grid-template-columns:1fr;}
      .strata-services .orbit-stage{max-width:340px;margin:60px auto 0;}
    }

    .strata-services .svc-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:var(--st-line);border:1px solid var(--st-line);margin-top:60px;}
    .strata-services .svc-card{
      background:#000;padding:44px 30px;position:relative;overflow:hidden;
      transition:transform .5s var(--st-ease),background .5s var(--st-ease);
      display: flex;
      flex-direction: column;
      height: 100%;
    }
    .strata-services .svc-card::before{
      content:'';position:absolute;inset:0;
      background:radial-gradient(circle at var(--mx,50%) var(--my,50%), var(--st-accent-soft), transparent 60%);
      opacity:0;transition:opacity .4s ease;pointer-events:none;
    }
    .strata-services .svc-card:hover::before{opacity:1;}
    .strata-services .svc-card:hover{transform:translateY(-6px);background:#050505;}
    .strata-services .svc-num{font-family:var(--st-mono);font-size:12px;color:var(--st-gray-dim);}
    .strata-services .svc-icon{width:36px;height:36px;margin:24px 0;stroke:#fff;fill:none;stroke-width:1.1;}
    .strata-services .svc-card h3{font-family:var(--st-display);font-size:20px;font-weight:600;margin-bottom:12px;color:#fff;}
    .strata-services .svc-card p{
      color:var(--st-gray-dim);font-size:14px;line-height:1.7;font-family:var(--st-body);
      flex-grow: 1;
      margin-bottom: 24px;
    }
    .strata-services .svc-card-btn{
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: var(--st-mono);
      font-size: 11px;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: .05em;
      color: var(--st-gray);
      border: 1px solid rgba(255, 255, 255, 0.15);
      padding: 10px 18px;
      border-radius: 8px;
      width: max-content;
      transition: all 0.3s var(--st-ease);
      text-decoration: none;
      z-index: 10;
    }
    .strata-services .svc-card-btn svg{
      width: 14px;
      height: 14px;
      stroke: currentColor;
      stroke-width: 2.2;
      fill: none;
      transition: transform 0.3s var(--st-ease);
    }
    .strata-services .svc-card:hover .svc-card-btn{
      color: #ffffff;
      border-color: var(--st-accent);
      background: rgba(77, 127, 255, 0.08);
      box-shadow: 0 0 15px rgba(77, 127, 255, 0.15);
    }
    .strata-services .svc-card-btn:hover svg{
      transform: translateX(4px);
    }
    @media (max-width:900px){.strata-services .svc-grid{grid-template-columns:1fr;}}

    /* ============================================================
       About Company section — inline, namespaced under .about-section
       so it can't clash with Tailwind or the strata-services styles
       above it. Uses plain CSS grid (no Bootstrap dependency).
       ============================================================ */
    .about-section {
      --about-bg: #000000;
      --about-white: #ffffff;
      --about-text-secondary: #a0aec0;
      --about-accent: #3d5afe;
      --about-accent-soft: rgba(61, 90, 254, 0.12);
      --about-border: rgba(255, 255, 255, 0.08);
      --about-display: 'Inter', sans-serif;
      --about-body: 'Hellix', sans-serif;
      --about-mono: 'Inter', sans-serif;
      --about-ease: cubic-bezier(.16, .84, .44, 1);

      position: relative;
      isolation: isolate;
      overflow: hidden;
      background: var(--about-bg);
      background-image: 
        radial-gradient(circle at 80% 50%, rgba(61, 90, 254, 0.12) 0%, transparent 60%),
        linear-gradient(rgba(255, 255, 255, 0.015) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.015) 1px, transparent 1px);
      background-size: 100% 100%, 32px 32px, 32px 32px;
      padding: 150px 0;
      color: var(--about-white);
      font-family: var(--about-body);
    }

    .about-container {
      position: relative;
      z-index: 2;
      max-width: 1450px;
      margin: 0 auto;
      padding: 0 24px;
    }

    .about-bento-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      margin-bottom: 80px;
    }
    
    .bento-card {
      background: rgba(255, 255, 255, 0.015);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid var(--about-border);
      border-radius: 24px;
      overflow: hidden;
      position: relative;
      transition: background 0.4s var(--about-ease), border-color 0.4s var(--about-ease), transform 0.4s var(--about-ease), box-shadow 0.4s var(--about-ease);
    }
    
    .bento-card-inner {
      padding: 40px;
      display: flex;
      flex-direction: column;
      height: 100%;
      justify-content: space-between;
      position: relative;
      z-index: 2;
    }
    
    .bento-card::before {
      content: '';
      position: absolute;
      inset: -1px;
      border-radius: 24px;
      background: linear-gradient(135deg, rgba(61, 90, 254, 0.25), transparent 45%);
      z-index: 1;
      opacity: 0;
      transition: opacity 0.4s var(--about-ease);
    }
    
    .bento-card:hover {
      background: rgba(255, 255, 255, 0.025);
      border-color: rgba(61, 90, 254, 0.35);
      transform: translateY(-4px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 20px rgba(61, 90, 254, 0.08);
    }
    
    .bento-card:hover::before {
      opacity: 1;
    }
    
    /* Card specific sizes */
    .bento-full {
      grid-column: span 3;
    }
    
    /* Main Content Bento Card */
    .bento-main .bento-card-inner {
      justify-content: flex-start;
      gap: 16px;
    }
    .bento-heading {
      font-family: var(--about-display);
      font-size: clamp(28px, 3.5vw, 42px);
      font-weight: 700;
      line-height: 1.15;
      letter-spacing: -0.02em;
      color: var(--about-white);
      margin: 8px 0 0;
    }
    .bento-heading span {
      background: linear-gradient(135deg, #a5b4fc 0%, var(--about-accent) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .bento-desc {
      font-size: 16px;
      line-height: 1.7;
      color: var(--about-text-secondary);
      margin: 0 0 24px;
      max-width: 95%;
    }
    .bento-main .about-cta {
      margin-top: auto;
    }
    
    /* Status Bento Card */
    .bento-status .bento-card-inner {
      gap: 20px;
    }
    .status-header {
      display: flex;
      align-items: center;
      gap: 8px;
      font-family: var(--about-mono);
      font-size: 12px;
      letter-spacing: 0.1em;
      color: var(--about-accent);
      font-weight: 600;
    }
    .status-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #34d399;
      box-shadow: 0 0 10px #34d399;
      animation: status-pulse 1.5s infinite;
    }
    @keyframes status-pulse {
      0%, 100% { opacity: 0.5; }
      50% { opacity: 1; }
    }
    .status-indicators {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .indicator-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      padding-bottom: 8px;
    }
    .indicator-row:last-child {
      border: none;
      padding-bottom: 0;
    }
    .ind-label {
      font-size: 13px;
      color: var(--about-text-secondary);
    }
    .ind-val {
      font-family: var(--about-mono);
      font-size: 12px;
      font-weight: 600;
    }
    .ind-val.text-green { color: #34d399; }
    .ind-val.text-blue { color: #60a5fa; }
    .ind-val.text-purple { color: #c084fc; }
    
    .status-terminal-sim {
      background: rgba(0, 0, 0, 0.3);
      border-radius: 8px;
      padding: 12px 16px;
      font-family: var(--about-mono);
      font-size: 11px;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }
    .term-green { color: #34d399; }
    
    /* Feature Bento Card */
    .bento-feature .bento-card-inner {
      gap: 16px;
      justify-content: flex-start;
      padding: 36px;
    }
    .feature-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background: rgba(61, 90, 254, 0.08);
      border: 1px solid rgba(61, 90, 254, 0.2);
      color: var(--about-accent);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.3s ease, color 0.3s ease, transform 0.3s ease;
    }
    .bento-card:hover .feature-icon {
      background: var(--about-accent);
      color: var(--about-white);
      transform: scale(1.05);
      box-shadow: 0 0 15px rgba(61, 90, 254, 0.3);
    }
    .feature-icon svg {
      width: 22px;
      height: 22px;
    }
    .bento-feature h4 {
      font-family: var(--about-display);
      font-size: 18px;
      font-weight: 600;
      color: var(--about-white);
      margin: 0;
    }
    .bento-feature p {
      font-size: 14px;
      line-height: 1.6;
      color: var(--about-text-secondary);
      margin: 0;
    }

    .about-cta {
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 12px;
      padding: 16px 32px;
      background: var(--about-accent);
      border: 1px solid var(--about-accent);
      border-radius: 12px;
      color: var(--about-white);
      font-family: var(--about-body);
      font-weight: 600;
      font-size: 15px;
      text-decoration: none;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(61, 90, 254, 0.25);
      transition: background .3s var(--about-ease), border-color .3s var(--about-ease), box-shadow .3s var(--about-ease), transform .3s var(--about-ease);
      align-self: flex-start;
    }
    .about-cta:hover {
      background: #2a4be5;
      border-color: #2a4be5;
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(61, 90, 254, 0.4);
      color: var(--about-white);
    }
    .about-cta__icon {
      width: 16px;
      height: 16px;
      transition: transform .3s var(--about-ease);
    }
    .about-cta:hover .about-cta__icon {
      transform: translate(3px, -3px);
    }

    .about-eyebrow {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 8px;
    }
    .about-eyebrow__dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--about-accent);
      box-shadow: 0 0 10px var(--about-accent);
      animation: about-pulse 2s infinite;
    }
    @keyframes about-pulse {
      0%, 100% { opacity: 0.5; transform: scale(1); }
      50% { opacity: 1; transform: scale(1.3); }
    }
    .about-eyebrow__text {
      font-family: var(--about-mono);
      font-size: 12px;
      letter-spacing: .25em;
      text-transform: uppercase;
      color: var(--about-accent);
      font-weight: 600;
    }

    /* Responsive adjustments */
    @media (max-width: 991.98px) {
      .about-bento-grid {
        grid-template-columns: 1fr;
        gap: 20px;
        margin-bottom: 56px;
      }
      .bento-full,
      .bento-wide {
        grid-column: span 1;
      }
      .bento-card-inner {
        padding: 32px;
      }
      .bento-feature .bento-card-inner {
        padding: 32px;
      }
      .about-cta {
        width: 100%;
        justify-content: center;
      }
    }

    /* Stats Section under About Row */
    .about-stats-container {
      margin-top: 80px;
      border-top: 1px solid var(--about-border);
      padding-top: 48px;
    }
    .about-stats-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 40px;
    }
    .about-stat-col {
      text-align: center;
      position: relative;
    }
    .about-stat-col:not(:last-child)::after {
      content: "";
      position: absolute;
      right: -20px;
      top: 15%;
      height: 70%;
      width: 1px;
      background: var(--about-border);
    }
    .about-stat-value {
      font-family: var(--about-display);
      font-size: clamp(40px, 5.5vw, 64px);
      font-weight: 700;
      line-height: 1;
      color: var(--about-accent);
      margin-bottom: 12px;
      letter-spacing: -0.02em;
    }
    .about-stat-label {
      font-family: var(--about-mono);
      font-size: 13px;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: var(--about-text-secondary);
    }
    @media (max-width: 768px) {
      .about-stats-container {
        margin-top: 48px;
        padding-top: 36px;
      }
      .about-stats-row {
        grid-template-columns: 1fr;
        gap: 36px;
      }
      .about-stat-col:not(:last-child)::after {
        display: none;
      }
    }

  /* ── CLIENTS SECTION — Clean Minimal Logo Layout ── */
  .cl {
    background: #000000;
    color: #fff;
    font-family: 'Inter', sans-serif;
    padding: 100px 0 80px;
    position: relative;
    overflow: hidden;
  }

  .cl-container {
    position: relative;
    z-index: 2;
    max-width: 1450px;
    margin: 0 auto;
    padding: 0 60px;
  }

  /* Two-column header */
  .cl-head {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 48px;
    margin-bottom: 80px;
  }
  .cl-title {
    font-size: clamp(52px, 7vw, 90px);
    font-weight: 800;
    letter-spacing: -0.04em;
    line-height: 1.0;
    margin: 0;
    color: #ffffff;
  }
  .cl-sub {
    font-size: clamp(16px, 1.8vw, 20px);
    font-weight: 400;
    line-height: 1.7;
    color: rgba(255, 255, 255, 0.85);
    margin: 0;
    max-width: 420px;
  }

  /* Logo Grid — full-width logos, no column gap */
  .cl-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    row-gap: 52px;
    column-gap: 0;
  }

  .cl-card {
    background: transparent;
    border: none;
    height: 140px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 16px;
    cursor: default;
    transition: opacity 0.3s ease, transform 0.3s ease;
  }

  .cl-card img {
    width: 100%;
    height: 100%;
    max-height: 110px;
    object-fit: contain;
    opacity: 0.9;
    mix-blend-mode: screen;
    filter: brightness(1.2);
    transition: opacity 0.3s ease, transform 0.3s ease;
    display: block;
  }

  .cl-card:hover img {
    opacity: 1;
    filter: brightness(1.4);
    transform: scale(1.04);
  }

  /* CTA Button */
  .cl-cta {
    display: flex;
    justify-content: center;
    margin-top: 64px;
  }
  .cl-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 16px 36px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 4px;
    color: rgba(255, 255, 255, 0.9);
    font-size: 15px;
    font-weight: 500;
    text-decoration: none;
    letter-spacing: 0.01em;
    transition: border-color 0.25s ease, background 0.25s ease, color 0.25s ease;
    background: transparent;
  }
  .cl-cta-btn:hover {
    border-color: rgba(255, 255, 255, 0.8);
    color: #fff;
    background: rgba(255, 255, 255, 0.06);
  }
  .cl-cta-btn svg {
    width: 16px;
    height: 16px;
    stroke: currentColor;
    transition: transform 0.2s ease;
  }
  .cl-cta-btn:hover svg {
    transform: translateX(5px);
  }

  @media (max-width: 1024px) {
    .cl-grid { grid-template-columns: repeat(4, 1fr); gap: 36px 48px; }
  }
  @media (max-width: 768px) {
    .cl-head { grid-template-columns: 1fr; gap: 24px; }
    .cl-grid { grid-template-columns: repeat(3, 1fr); gap: 32px 36px; }
    .cl-container { padding: 0 28px; }
  }
  @media (max-width: 480px) {
    .cl-grid { grid-template-columns: repeat(2, 1fr); gap: 28px 24px; }
  }

  </style>
  <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
  <?php wp_head(); ?>
</head>

<body class="min-h-screen flex flex-col relative overflow-x-hidden" style="background:#ffffff;">
  <?php wp_body_open(); ?>
  <div id="cr-header-wrap"><?php include 'header.php'; ?></div>

<!-- =========================================================
     HERO SECTION — HEALTHCARE · THREE.JS GLOBE
     (services ticker / marquee kept unchanged at the bottom)
========================================================= -->
<?php
$dbh = [
    'eyebrow'        => '// Healthcare web studio · Kozhikode',
    'title_lead'     => 'Hospital and clinic websites design in',
    'title_accent'   => 'Kerala that turns searches into appointments',
    'subheadline'    => 'We design, build and look after websites for hospitals, clinics and Ayurveda centres across Kerala and the Gulf. Doctor search, online booking, WhatsApp and Google visibility, handled by one team in Kozhikode.',
    'primary_text'   => 'Get a free website check',
    'primary_url'    => home_url('/website-health-check/'),
    'secondary_text' => 'See hospital projects',
    'secondary_url'  => home_url('/case-studies/'),
    'note'           => 'Free review of your current site, sent within 2 working days.',
    'features'       => ['Doctor search', 'Online booking', 'WhatsApp', 'Google visibility'],
];

// Hero slide 2 — website development for businesses.
$dbh2 = [
    'title_lead'     => 'Business websites built in Kerala',
    'title_accent'   => 'to turn visitors into customers',
    'subheadline'    => 'We design, build and host websites for companies across Kerala, the Gulf and the UK. You approve every design, and we test every page on real phones before launch.',
    'primary_text'   => 'Get a website quote',
    'primary_url'    => home_url('/contact/'),
    'secondary_text' => 'See our websites',
    'secondary_url'  => home_url('/our-works/'),
    'note'           => 'Websites start from ₹35,000.',
    'features'       => ['Custom design', 'Mobile friendly', 'SEO ready', 'Hosting and care'],
];

if (!function_exists('dbh_e')) {
    function dbh_e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
}

// Globe map dots (lat,lon pairs) — upload globe-land.json to /assets/data/ in the theme.
$dbh_land_file = get_template_directory() . '/assets/data/globe-land.json';
$dbh_land_json = is_readable($dbh_land_file) ? trim(file_get_contents($dbh_land_file)) : '[]';
if (json_decode($dbh_land_json) === null) { $dbh_land_json = '[]'; }

$dbh_icons = [
    'Doctor search'     => '<path d="M6 3v6a6 6 0 0 0 12 0V3"/><path d="M12 15v2a4 4 0 0 0 8 0v-1"/><circle cx="20" cy="14" r="2"/>',
    'Online booking'    => '<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 15l2 2 4-4"/>',
    'WhatsApp'          => '<path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 21l2.1-5.4A8.4 8.4 0 1 1 21 11.5z"/>',
    'Google visibility' => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3M8 11.5l2 2 4-4"/>',
    'Custom design'     => '<path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
    'Mobile friendly'   => '<rect x="6" y="2" width="12" height="20" rx="2.5"/><path d="M11 18h2"/>',
    'SEO ready'         => '<path d="M3 17l6-6 4 4 8-8M15 7h6v6"/>',
    'Hosting and care'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
];
$dbh_ecg = 'M0 44 H260 l14 -6 l12 6 h14 l6 8 l9 -38 l9 36 l6 -6 h18 q12 -12 24 0 H720 l14 -6 l12 6 h14 l6 8 l9 -38 l9 36 l6 -6 h18 q12 -12 24 0 H1150 l14 -6 l12 6 h14 l6 8 l9 -38 l9 36 l6 -6 h18 q12 -12 24 0 H1440';
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@300..800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap">
<style>
  /* ── Hero root ── */
  .dbh-hero{--dbh-ink:#0B1324;--dbh-body:#475569;--dbh-muted:#556377;--dbh-blue:#3B5BF5;--dbh-blue-d:#1D4ED8;--dbh-cyan:#0891B2;--dbh-green:#00D26A;--dbh-green-h:#00BF60;--dbh-line:#E2E8F0;
    position:relative;overflow:hidden;
    min-height:calc(100vh - var(--hdr-h, 72px));
    display:flex;flex-direction:column;justify-content:center;
    padding-bottom:52px; /* room for the ticker bar */
    background-color:#ffff;
    background-image:linear-gradient(rgba(15,23,42,.035) 1px,transparent 1px),linear-gradient(90deg,rgba(15,23,42,.035) 1px,transparent 1px);
    background-size:56px 56px;font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--dbh-ink);-webkit-font-smoothing:antialiased}
  .dbh-hero *,.dbh-hero *::before,.dbh-hero *::after{box-sizing:border-box}
  .dbh-wrap{width:100%;max-width:1450px;margin:0 auto;padding:40px 32px 24px;position:relative;z-index:2}
  .dbh-grid{display:grid;grid-template-columns:minmax(0,1.04fr) minmax(0,1fr);gap:32px;align-items:center}
  .dbh-copy{display:flex;flex-direction:column;align-items:flex-start;gap:26px;padding:24px 0;text-align:left}
  .dbh-mono{font-family:"JetBrains Mono",ui-monospace,SFMono-Regular,Menlo,monospace}

  .dbh-eyebrow{display:inline-flex;align-items:center;gap:10px;padding:8px 14px;border:1px solid #D8E0F7;background:#EEF2FF;border-radius:999px;font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#3346C9;margin:0}
  .dbh-dot{position:relative;display:inline-flex;width:8px;height:8px}
  .dbh-dot::before,.dbh-dot::after{content:"";position:absolute;inset:0;border-radius:999px;background:#00A854}
  .dbh-dot::before{background:#00C262;animation:dbh-ping 1.8s cubic-bezier(0,0,.2,1) infinite}

  .dbh-title{margin:0;font-family:"Inter Tight",Inter,sans-serif;font-weight:800;font-size:clamp(40px,4.7vw,68px);line-height:1.02;letter-spacing:-.035em;color:var(--dbh-ink);max-width:680px}
  .dbh-title span{background:linear-gradient(90deg,var(--dbh-blue) 0%,var(--dbh-cyan) 100%);-webkit-background-clip:text;background-clip:text;color:transparent}
  .dbh-sub{margin:0;font-size:19px;line-height:1.6;color:var(--dbh-body);max-width:580px}

  .dbh-ctas{display:flex;flex-direction:column;gap:14px;width:100%}
  .dbh-btns{display:flex;flex-wrap:wrap;gap:12px}
  .dbh-btn{display:inline-flex;align-items:center;gap:10px;font-weight:600;font-size:16px;line-height:1;padding:16px 24px;border-radius:10px;min-height:52px;text-decoration:none;transition:background .2s,transform .2s,box-shadow .2s,border-color .2s}
  .dbh-btn:focus-visible{outline:3px solid var(--dbh-blue);outline-offset:3px}
  .dbh-btn--primary{background:var(--dbh-green);color:#052E16;box-shadow:0 10px 24px -12px rgba(0,160,80,.5)}
  .dbh-btn--primary:hover{background:var(--dbh-green-h);color:#052E16;transform:translateY(-1px);box-shadow:0 12px 28px -10px rgba(0,160,80,.55)}
  .dbh-btn--primary svg{transition:transform .2s}
  .dbh-btn--primary:hover svg{transform:translateX(3px)}
  .dbh-btn--ghost{background:rgba(255,255,255,.7);color:var(--dbh-ink);border:1.5px solid #CBD5E1}
  .dbh-btn--ghost:hover{border-color:var(--dbh-blue-d);background:#fff;color:var(--dbh-ink)}
  .dbh-note{margin:0;display:flex;align-items:center;gap:8px;font-size:14px;color:var(--dbh-muted)}

  .dbh-features{list-style:none;margin:6px 0 0;padding:22px 0 0;border-top:1px solid var(--dbh-line);display:flex;flex-wrap:wrap;gap:10px 22px;width:100%;max-width:600px}
  .dbh-features li{display:inline-flex;align-items:center;gap:8px;font-size:14px;font-weight:500;color:#334155;margin:0}

  /* ── Globe stage ── */
  .dbh-stage{position:relative;height:640px;width:100%}
  .dbh-canvas{position:absolute;inset:0;width:100%;height:100%;display:block}
  .dbh-hub{position:absolute;left:0;top:0;opacity:0;pointer-events:none;will-change:transform;z-index:2}
  .dbh-hub span{transform:translate(12px,-50%);display:inline-flex;align-items:center;gap:6px;padding:5px 10px;background:var(--dbh-ink);color:#fff;border-radius:999px;font-size:11px;letter-spacing:.06em;white-space:nowrap;box-shadow:0 6px 16px -6px rgba(11,19,36,.5)}
  .dbh-hub span::before{content:"";width:6px;height:6px;border-radius:999px;background:var(--dbh-green)}

  .dbh-card-pos{position:absolute;z-index:3}
  .dbh-card-pos--a{top:5%;left:-2%}
  .dbh-card-pos--b{top:42%;right:-1%}
  .dbh-card-pos--c{bottom:9%;left:4%}
  .dbh-card{width:280px;background:rgba(255,255,255,.95);border:1px solid var(--dbh-line);border-radius:16px;padding:14px 16px 16px;box-shadow:0 18px 40px -18px rgba(15,23,42,.28);display:flex;flex-direction:column;gap:10px;text-align:left;-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px)}
  .dbh-card-pos--b .dbh-card{gap:12px}
  .dbh-card-pos--c .dbh-card{width:270px}
  .dbh-step{display:flex;align-items:center;gap:8px;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:var(--dbh-muted)}
  .dbh-step b{color:#3346C9;font-weight:500}
  .dbh-search{display:flex;align-items:center;gap:8px;padding:9px 12px;border:1px solid #DCE3EE;border-radius:999px;background:#fff}
  .dbh-search-q{font-size:12px;color:var(--dbh-ink);white-space:nowrap;overflow:hidden}
  .dbh-typing{display:inline-block;overflow:hidden;white-space:nowrap;vertical-align:bottom;width:0;animation:dbh-type 7s steps(29) 1.4s infinite}
  .dbh-caret{display:inline-block;width:2px;height:16px;background:var(--dbh-blue-d);margin-left:1px;vertical-align:middle;animation:dbh-blink 1s step-end infinite}
  .dbh-result{display:flex;flex-direction:column;gap:2px;padding:0 4px}
  .dbh-result small{font-size:12px;color:#15803D}
  .dbh-result strong{font-size:14px;font-weight:600;color:var(--dbh-blue-d);line-height:1.35}
  .dbh-confirm{display:flex;align-items:center;gap:12px}
  .dbh-confirm-ic{flex:0 0 auto;width:40px;height:40px;border-radius:999px;background:#DCFCE7;display:inline-flex;align-items:center;justify-content:center}
  .dbh-confirm div{display:flex;flex-direction:column;gap:2px}
  .dbh-confirm strong{font-size:15px;font-weight:600;color:var(--dbh-ink)}
  .dbh-confirm small{font-size:13px;color:var(--dbh-muted)}
  .dbh-reminder{display:flex;align-items:center;gap:8px;padding-top:10px;border-top:1px dashed var(--dbh-line);font-size:12px;color:var(--dbh-body)}
  .dbh-bubble{align-self:flex-start;max-width:92%;background:#F1F5F9;color:var(--dbh-ink);font-size:13px;line-height:1.45;padding:9px 12px;border-radius:4px 14px 14px 14px;margin:0}
  .dbh-reply{align-self:flex-end;display:inline-flex;align-items:center;gap:6px;background:#DCFCE7;color:#14532D;font-size:12px;font-weight:600;padding:7px 11px;border-radius:14px 4px 14px 14px}

  .dbh-legend{position:absolute;right:2%;bottom:3%;z-index:3;display:flex;align-items:center;gap:14px;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:var(--dbh-muted)}
  .dbh-legend span{display:inline-flex;align-items:center;gap:6px}
  .dbh-legend i{width:8px;height:8px;border-radius:999px;display:inline-block}

  .dbh-ecg{position:relative;z-index:1;width:100%;height:72px;margin-top:-8px}
  .dbh-ecg svg{display:block;width:100%;height:72px}
  .dbh-ecg-run{animation:dbh-ecg 5.5s linear infinite}

  /* ── Motion ── */
  .dbh-appear{animation:dbh-appear .9s cubic-bezier(.2,.7,.2,1) both}
  .dbh-d1{animation-delay:.1s}.dbh-d2{animation-delay:.25s}.dbh-d3{animation-delay:.4s}.dbh-d4{animation-delay:.55s}.dbh-d5{animation-delay:.7s}.dbh-d6{animation-delay:.9s}.dbh-d7{animation-delay:1.1s}.dbh-d8{animation-delay:1.3s}
  .dbh-float-1{animation:dbh-float 7s ease-in-out infinite}
  .dbh-float-2{animation:dbh-float 8s ease-in-out 1.2s infinite}
  .dbh-float-3{animation:dbh-float 6.5s ease-in-out .6s infinite}
  @keyframes dbh-float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
  @keyframes dbh-appear{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
  @keyframes dbh-type{0%{width:0}40%{width:29ch}85%{width:29ch}100%{width:0}}
  @keyframes dbh-blink{50%{opacity:0}}
  @keyframes dbh-ping{0%{transform:scale(1);opacity:.7}100%{transform:scale(2.6);opacity:0}}
  @keyframes dbh-ecg{from{stroke-dashoffset:1100}to{stroke-dashoffset:0}}
  @media (prefers-reduced-motion:reduce){
    .dbh-appear,.dbh-float-1,.dbh-float-2,.dbh-float-3,.dbh-typing,.dbh-caret,.dbh-dot::before,.dbh-ecg-run{animation:none !important}
    .dbh-typing{width:29ch}
  }

  /* ── Responsive ── */
  @media (max-width:1080px){
    .dbh-grid{grid-template-columns:minmax(0,1fr);gap:8px}
    .dbh-stage{height:540px}
  }
  @media (max-width:640px){
    .dbh-wrap{padding:24px 16px 16px}
    .dbh-sub{font-size:17px}
    .dbh-stage{height:440px}
    .dbh-card-pos--c,.dbh-legend{display:none}
    .dbh-card-pos--a{left:0;top:2%}
    .dbh-card-pos--b{right:0;top:auto;bottom:8%}
    .dbh-card{width:236px}
    .dbh-btns .dbh-btn{flex:1 1 100%;justify-content:center}
  }

  /* ── Hero slider ── */
  .dbh-slides{display:grid;width:100%;position:relative;z-index:2;touch-action:pan-y}
  /* the waiting slide stays painted (almost invisible) so it is ready to move without a hitch */
  .dbh-slide{grid-area:1/1;min-width:0;display:flex;align-items:center;opacity:.001;pointer-events:none;will-change:transform,opacity;backface-visibility:hidden}
  .dbh-slide.is-active{opacity:1;pointer-events:auto}
  .dbh-slide:not(.is-active) *{animation-play-state:paused !important}
  .dbh-slide + .dbh-slide .dbh-appear{animation:none}
  .dbh-slides .dbh-card{-webkit-backdrop-filter:none;backdrop-filter:none;background:#fff}

  /* ── Slide 2: 3D laptop ── */
  .dbh-build::before{content:"";position:absolute;inset:4% 3%;background:radial-gradient(closest-side,rgba(91,123,247,.26),rgba(91,123,247,.1) 62%,transparent);pointer-events:none}
  @media (min-width:1081px){.dbh-copy h2.dbh-title{max-width:620px}}
  .dbh-build .dbh-card,.dbh-build .dbh-card-pos--c .dbh-card{width:248px}
  .dbh-build .dbh-card-pos--a{top:0;left:-4%}
  .dbh-build .dbh-card-pos--b{top:auto;bottom:1%;right:-2%}
  .dbh-build .dbh-card-pos--c{bottom:1%;left:-4%}
  .dbh-url{display:flex;align-items:center;gap:8px;padding:9px 12px;border:1px solid #DCE3EE;border-radius:999px;background:#fff;font-size:13px;color:var(--dbh-ink)}
  @media (min-width:641px) and (max-width:1080px){
    .dbh-build .dbh-card-pos--a,.dbh-build .dbh-card-pos--c{left:0}
    .dbh-build .dbh-card-pos--b{right:0}
  }
  @media (max-width:640px){
    .dbh-slide{align-items:flex-start}
  }
  @media (prefers-reduced-motion:reduce){
  }

  /* ── Infinite Ticker Bar Styles ── */
  .dh-ticker-bar {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    background: #1041b3ff; /* Electric blue from reference */
    height: 52px;
    display: flex;
    align-items: center;
    overflow: hidden;
    white-space: nowrap;
    z-index: 20;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
  }

  .dh-ticker-track {
    display: flex;
    width: max-content;
    animation: dh-ticker-scroll 25s linear infinite;
  }

  .dh-ticker-content {
    display: flex;
    align-items: center;
    gap: 32px;
    padding-right: 32px;
  }

  .dh-ticker-content span {
    font-family: var(--font-body), sans-serif;
    font-size: 13px;
    font-weight: 800;
    text-transform: uppercase;
    color: #ffffff;
    letter-spacing: 0.12em;
  }

  .dh-ticker-sep {
    color: rgba(255, 255, 255, 0.4) !important;
  }

  @keyframes dh-ticker-scroll {
    0% { transform: translate3d(0, 0, 0); }
    100% { transform: translate3d(-50%, 0, 0); }
  }
</style>
<section class="dbh-hero" id="home" aria-labelledby="dbh-title" aria-roledescription="carousel">
  <div class="dbh-slides" id="dbhSlides">

  <!-- SLIDE 1 · Healthcare -->
  <div class="dbh-slide is-active" role="group" aria-roledescription="slide" aria-label="1 of 2">
  <div class="dbh-wrap">
    <div class="dbh-grid">

      <div class="dbh-copy">
        <h1 class="dbh-title dbh-appear dbh-d2" id="dbh-title"><?php echo dbh_e($dbh['title_lead']); ?> <span><?php echo dbh_e($dbh['title_accent']); ?></span></h1>

        <p class="dbh-sub dbh-appear dbh-d3 hidden md:block"><?php echo dbh_e($dbh['subheadline']); ?></p>

        <div class="dbh-ctas dbh-appear dbh-d4">
          <div class="dbh-btns">
            <a class="dbh-btn dbh-btn--primary" href="<?php echo esc_url($dbh['primary_url']); ?>"><?php echo dbh_e($dbh['primary_text']); ?>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
            <a class="dbh-btn dbh-btn--ghost" href="<?php echo esc_url($dbh['secondary_url']); ?>"><?php echo dbh_e($dbh['secondary_text']); ?></a>
          </div>
          <p class="dbh-note">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#00A854" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            <?php echo dbh_e($dbh['note']); ?>
          </p>
        </div>

        <ul class="dbh-features dbh-appear dbh-d5">
          <?php foreach ($dbh['features'] as $dbh_f): ?>
          <li>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3B5BF5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo isset($dbh_icons[$dbh_f]) ? $dbh_icons[$dbh_f] : '<circle cx="12" cy="12" r="4"/>'; ?></svg>
            <?php echo dbh_e($dbh_f); ?>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="dbh-stage" data-dbh-stage>
        <canvas class="dbh-canvas" aria-hidden="true"></canvas>
        <div class="dbh-hub dbh-mono" aria-hidden="true"><span>Kozhikode</span></div>

        <!-- 01 · Search -->
        <div class="dbh-card-pos dbh-card-pos--a dbh-appear dbh-d6">
          <div class="dbh-card dbh-float-1">
            <div class="dbh-step dbh-mono"><b>01</b>Patient searches</div>
            <div class="dbh-search">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#556377" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
              <span class="dbh-search-q dbh-mono"><span class="dbh-typing">ortho hospital near kozhikode</span><span class="dbh-caret" aria-hidden="true"></span></span>
            </div>
            <div class="dbh-result">
              <small>yourhospital.in › doctors</small>
              <strong>Book an orthopaedics appointment online</strong>
            </div>
          </div>
        </div>

        <!-- 03 · Booked -->
        <div class="dbh-card-pos dbh-card-pos--b dbh-appear dbh-d7">
          <div class="dbh-card dbh-float-2">
            <div class="dbh-step dbh-mono"><b>03</b>Appointment booked</div>
            <div class="dbh-confirm">
              <span class="dbh-confirm-ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#15803D" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span>
              <div>
                <strong>Appointment confirmed</strong>
                <small>Orthopaedics OPD · Tue, 10:30 AM</small>
              </div>
            </div>
            <div class="dbh-reminder">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3B5BF5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.9 1.9 0 0 0 3.4 0"/></svg>
              Reminder sent on WhatsApp
            </div>
          </div>
        </div>

        <!-- 02 · WhatsApp -->
        <div class="dbh-card-pos dbh-card-pos--c dbh-appear dbh-d8">
          <div class="dbh-card dbh-float-3">
            <div class="dbh-step dbh-mono"><b>02</b>Asks on WhatsApp</div>
            <p class="dbh-bubble">Is the panchakarma package available in December?</p>
            <span class="dbh-reply">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 14 21 3M21 3l-7 18-4-7-7-4z"/></svg>
              Booking link sent
            </span>
          </div>
        </div>

        <div class="dbh-legend dbh-mono" aria-hidden="true">
          <span><i style="background:#00B85C"></i>Kozhikode HQ</span>
          <span><i style="background:#3B5BF5"></i>Kerala &amp; the Gulf</span>
        </div>
      </div>

    </div>
  </div>
  </div>

  <!-- SLIDE 2 · Website development -->
  <div class="dbh-slide" role="group" aria-roledescription="slide" aria-label="2 of 2" inert>
  <div class="dbh-wrap">
    <div class="dbh-grid">

      <div class="dbh-copy">
        <h2 class="dbh-title dbh-appear dbh-d1"><?php echo dbh_e($dbh2['title_lead']); ?> <span><?php echo dbh_e($dbh2['title_accent']); ?></span></h2>

        <p class="dbh-sub dbh-appear dbh-d2 hidden md:block"><?php echo dbh_e($dbh2['subheadline']); ?></p>

        <div class="dbh-ctas dbh-appear dbh-d3">
          <div class="dbh-btns">
            <a class="dbh-btn dbh-btn--primary" href="<?php echo esc_url($dbh2['primary_url']); ?>"><?php echo dbh_e($dbh2['primary_text']); ?>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
            <a class="dbh-btn dbh-btn--ghost" href="<?php echo esc_url($dbh2['secondary_url']); ?>"><?php echo dbh_e($dbh2['secondary_text']); ?></a>
          </div>
          <p class="dbh-note">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#00A854" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            <?php echo dbh_e($dbh2['note']); ?>
          </p>
        </div>

        <ul class="dbh-features dbh-appear dbh-d4">
          <?php foreach ($dbh2['features'] as $dbh_f): ?>
          <li>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3B5BF5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo isset($dbh_icons[$dbh_f]) ? $dbh_icons[$dbh_f] : '<circle cx="12" cy="12" r="4"/>'; ?></svg>
            <?php echo dbh_e($dbh_f); ?>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="dbh-stage dbh-build" data-dbh-build>
        <canvas class="dbh-canvas" aria-hidden="true"></canvas>

        <!-- 01 · Design -->
        <div class="dbh-card-pos dbh-card-pos--a dbh-appear dbh-d3">
          <div class="dbh-card dbh-float-1">
            <div class="dbh-step dbh-mono"><b>01</b>You see the design</div>
            <p class="dbh-bubble">Home page design is ready. Shall we build it?</p>
            <span class="dbh-reply">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
              Approved
            </span>
          </div>
        </div>

        <!-- 03 · Live -->
        <div class="dbh-card-pos dbh-card-pos--b dbh-appear dbh-d5">
          <div class="dbh-card dbh-float-2">
            <div class="dbh-step dbh-mono"><b>03</b>Website goes live</div>
            <div class="dbh-url dbh-mono">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#15803D" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
              yourbusiness.in
            </div>
            <div class="dbh-reminder">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3B5BF5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
              New enquiry from your website
            </div>
          </div>
        </div>

        <!-- 02 · Test -->
        <div class="dbh-card-pos dbh-card-pos--c dbh-appear dbh-d4">
          <div class="dbh-card dbh-float-3">
            <div class="dbh-step dbh-mono"><b>02</b>We build and test</div>
            <div class="dbh-confirm">
              <span class="dbh-confirm-ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#15803D" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2.5"/><path d="M11 18h2"/></svg></span>
              <div>
                <strong>Tested on real phones</strong>
                <small>Every page, before launch</small>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
  </div>

  </div><!-- /.dbh-slides -->

  <div class="dbh-ecg" aria-hidden="true">
    <svg viewBox="0 0 1440 72" preserveAspectRatio="none" fill="none">
      <path d="<?php echo $dbh_ecg; ?>" stroke="#C7D2EE" stroke-width="1.5" pathLength="1000" vector-effect="non-scaling-stroke"/>
      <path class="dbh-ecg-run" d="<?php echo $dbh_ecg; ?>" stroke="#0891B2" stroke-width="2" stroke-linecap="round" stroke-dasharray="100 1000" pathLength="1000" vector-effect="non-scaling-stroke"/>
    </svg>
  </div>

  <!-- Moving Infinite Ticker containing Digibeat services -->
  <div class="dh-ticker-bar">
    <div class="dh-ticker-track">
      <div class="dh-ticker-content">
         <span>Web Development</span> <span class="dh-ticker-sep">•</span>
        <span>Web Design</span> <span class="dh-ticker-sep">•</span>
        <span>Custom Web Apps</span> <span class="dh-ticker-sep">•</span>
        <span>E-commerce</span> <span class="dh-ticker-sep">•</span>
        <span>Mobile Apps</span> <span class="dh-ticker-sep">•</span>
        <span>SEO</span> <span class="dh-ticker-sep">•</span>
        <span>Google Ads</span> <span class="dh-ticker-sep">•</span>
        <span>Social Media</span> <span class="dh-ticker-sep">•</span>
        <span>Branding & Design</span> <span class="dh-ticker-sep">•</span>
        <span>Website Maintenance (Care Plan)</span> <span class="dh-ticker-sep">•</span>
        <span>Hosting & Email</span> <span class="dh-ticker-sep">•</span>
        <span>Web Design</span> <span class="dh-ticker-sep">•</span>
        <span>Custom Web Apps</span> <span class="dh-ticker-sep">•</span>
        <span>E-commerce</span> <span class="dh-ticker-sep">•</span>
        <span>Mobile Apps</span> <span class="dh-ticker-sep">•</span>
        <span>SEO</span> <span class="dh-ticker-sep">•</span>
        <span>Google Ads</span> <span class="dh-ticker-sep">•</span>
        <span>Social Media</span> <span class="dh-ticker-sep">•</span>
        <span>Branding & Design</span> <span class="dh-ticker-sep">•</span>
        <span>Website Maintenance (Care Plan)</span> <span class="dh-ticker-sep">•</span>
        <span>Hosting & Email</span> <span class="dh-ticker-sep">•</span>
      </div>
    </div>
  </div>
</section>
<script type="application/json" id="dbh-land-data"><?php echo $dbh_land_json; ?></script>
<script>
(function () {
  'use strict';
  // Uses the page's existing Three.js if present; otherwise loads it.
  var THREE_SRC = 'https://unpkg.com/three@0.158.0/build/three.min.js';

  function loadThree(cb) {
    if (window.THREE) return cb();
    var tries = 0;
    (function wait() {
      if (window.THREE) return cb();
      var tag = document.querySelector('script[src*="three"][src$="three.min.js"]');
      if (!tag && tries === 0) {
        var s = document.createElement('script');
        s.src = THREE_SRC; s.async = true; s.onload = cb;
        s.onerror = function () { console.warn('Digibeat hero: Three.js failed to load'); };
        document.head.appendChild(s);
        return;
      }
      if (tries++ < 100) setTimeout(wait, 100);
    })();
  }

  function hasWebGL() {
    try { var c = document.createElement('canvas'); return !!(window.WebGLRenderingContext && (c.getContext('webgl') || c.getContext('experimental-webgl'))); }
    catch (e) { return false; }
  }

  function initGlobe(stage) {
    var T = window.THREE;
    var canvas = stage.querySelector('.dbh-canvas');
    var hubEl = stage.querySelector('.dbh-hub');
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var D = Math.PI / 180, R = 1.35;
    var dpr = Math.min(window.devicePixelRatio || 1, 2);

    // Raw sRGB colour for custom shaders (independent of Three.js colour management)
    function rgb(hex) { return new T.Vector3(((hex >> 16) & 255) / 255, ((hex >> 8) & 255) / 255, (hex & 255) / 255); }

    var renderer = new T.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true, powerPreference: 'low-power' });
    renderer.setPixelRatio(dpr);
    renderer.setClearColor(0x000000, 0);

    var scene = new T.Scene();
    var camera = new T.PerspectiveCamera(32, 1, 0.1, 100);

    var tilt = new T.Group(), baseTilt = 15 * D;
    tilt.rotation.x = baseTilt; scene.add(tilt);
    var spin = new T.Group(), baseSpin = (-90 - 63) * D; // face ~63°E (India + Gulf)
    spin.rotation.y = baseSpin; tilt.add(spin);

    function ll(lat, lon, r) {
      var p = (90 - lat) * D, t = (lon + 180) * D;
      return new T.Vector3(-r * Math.sin(p) * Math.cos(t), r * Math.cos(p), r * Math.sin(p) * Math.sin(t));
    }

    var vShade = 'varying vec3 vN; varying vec3 vV; void main(){ vec4 mv = modelViewMatrix * vec4(position, 1.0); vN = normalize(normalMatrix * normal); vV = normalize(-mv.xyz); gl_Position = projectionMatrix * mv; }';

    // Globe body
    spin.add(new T.Mesh(new T.SphereGeometry(R, 72, 72), new T.ShaderMaterial({
      uniforms: { cIn: { value: rgb(0xFFFFFF) }, cRim: { value: rgb(0xD6DFFA) } },
      vertexShader: vShade,
      fragmentShader: 'uniform vec3 cIn; uniform vec3 cRim; varying vec3 vN; varying vec3 vV; void main(){ float f = pow(1.0 - max(dot(vN, vV), 0.0), 2.0); gl_FragColor = vec4(mix(cIn, cRim, f), 1.0); }'
    })));

    // Atmosphere
    tilt.add(new T.Mesh(new T.SphereGeometry(R * 1.13, 64, 64), new T.ShaderMaterial({
      uniforms: { c: { value: rgb(0x5B7BF7) } },
      vertexShader: vShade,
      fragmentShader: 'uniform vec3 c; varying vec3 vN; varying vec3 vV; void main(){ float i = pow(clamp(-dot(vN, vV) * 2.1, 0.0, 1.0), 2.2); gl_FragColor = vec4(c, i * 0.32); }',
      side: T.BackSide, transparent: true, depthWrite: false
    })));

    // Land dots
    var land = [];
    try { land = JSON.parse(document.getElementById('dbh-land-data').textContent || '[]'); } catch (e) {}
    if (land.length) {
      var n = land.length / 2, pos = new Float32Array(n * 3), col = new Float32Array(n * 3);
      var cLo = rgb(0xAEBBDD), cHi = rgb(0x3B5BF5), cKl = rgb(0x00B85C);
      for (var i = 0; i < n; i++) {
        var lat = land[i * 2], lon = land[i * 2 + 1], v = ll(lat, lon, R * 1.003);
        pos[i * 3] = v.x; pos[i * 3 + 1] = v.y; pos[i * 3 + 2] = v.z;
        var c = (lat > 7.5 && lat < 13 && lon > 74.5 && lon < 77.6) ? cKl : ((lat > 4 && lat < 33 && lon > 34 && lon < 80) ? cHi : cLo);
        col[i * 3] = c.x; col[i * 3 + 1] = c.y; col[i * 3 + 2] = c.z;
      }
      var lg = new T.BufferGeometry();
      lg.setAttribute('position', new T.BufferAttribute(pos, 3));
      lg.setAttribute('aColor', new T.BufferAttribute(col, 3));
      spin.add(new T.Points(lg, new T.ShaderMaterial({
        uniforms: { uSize: { value: 2.6 * dpr } },
        vertexShader: 'attribute vec3 aColor; uniform float uSize; varying vec3 vC; varying float vF; void main(){ vec4 mv = modelViewMatrix * vec4(position, 1.0); vec3 n = normalize(normalMatrix * normalize(position)); vF = clamp(dot(n, normalize(-mv.xyz)) * 1.6, 0.0, 1.0); vC = aColor; gl_PointSize = uSize * (0.5 + 0.5 * vF); gl_Position = projectionMatrix * mv; }',
        fragmentShader: 'varying vec3 vC; varying float vF; void main(){ vec2 d = gl_PointCoord - 0.5; if (length(d) > 0.5) discard; gl_FragColor = vec4(vC, 0.3 + 0.7 * vF); }',
        transparent: true, depthWrite: false
      })));
    }

    // Markers
    var hubLL = [11.25, 75.78];
    var hubPos = ll(hubLL[0], hubLL[1], R * 1.004);
    var hubObj = new T.Object3D(); hubObj.position.copy(hubPos); spin.add(hubObj);
    var gulf = [[25.20, 55.27], [24.45, 54.38], [25.29, 51.53], [24.71, 46.68], [23.59, 58.38], [29.37, 47.98], [26.23, 50.59], [21.49, 39.19]];
    var kerala = [[9.93, 76.27], [8.52, 76.94], [11.87, 75.37], [10.52, 76.21], [11.07, 76.07]];

    function markerMat(size, hex) {
      return new T.ShaderMaterial({
        uniforms: { uSize: { value: size * dpr }, c: { value: rgb(hex) } },
        vertexShader: 'attribute float aA; uniform float uSize; varying float vA; void main(){ vA = aA; gl_PointSize = uSize; gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0); }',
        fragmentShader: 'uniform vec3 c; varying float vA; void main(){ float d = length(gl_PointCoord - 0.5); if (d > 0.5) discard; float core = smoothstep(0.5, 0.28, d); float glow = smoothstep(0.5, 0.0, d) * 0.5; gl_FragColor = vec4(c, max(core, glow) * vA); }',
        transparent: true, depthWrite: false
      });
    }
    function points(vecs, mat) {
      var p = new Float32Array(vecs.length * 3), a = new Float32Array(vecs.length);
      vecs.forEach(function (v, i) { p[i * 3] = v.x; p[i * 3 + 1] = v.y; p[i * 3 + 2] = v.z; a[i] = 1; });
      var g = new T.BufferGeometry();
      g.setAttribute('position', new T.BufferAttribute(p, 3));
      g.setAttribute('aA', new T.BufferAttribute(a, 1));
      var pts = new T.Points(g, mat); spin.add(pts); return pts;
    }
    points(gulf.map(function (c) { return ll(c[0], c[1], R * 1.006); }), markerMat(9, 0x3B5BF5));
    points(kerala.map(function (c) { return ll(c[0], c[1], R * 1.006); }), markerMat(7, 0x00B85C));
    points([hubPos.clone().multiplyScalar(1.002)], markerMat(14, 0x00B85C));

    // Pulse rings at Kozhikode
    var normal = hubPos.clone().normalize();
    var rings = [0, 1].map(function () {
      var m = new T.Mesh(new T.RingGeometry(0.034, 0.042, 48), new T.MeshBasicMaterial({ color: 0x00B85C, transparent: true, side: T.DoubleSide, depthWrite: false }));
      m.position.copy(hubPos.clone().multiplyScalar(1.002));
      m.quaternion.setFromUnitVectors(new T.Vector3(0, 0, 1), normal);
      spin.add(m); return m;
    });

    // Arcs Kozhikode → Gulf
    var SEG = 72, TRAIL = 18;
    var arcs = gulf.map(function (c, i) {
      var a = ll(hubLL[0], hubLL[1], R), b = ll(c[0], c[1], R);
      var lift = 0.05 + a.angleTo(b) * 0.42, pts = [];
      for (var s = 0; s <= SEG; s++) {
        var t = s / SEG;
        pts.push(a.clone().lerp(b, t).normalize().multiplyScalar(R * (1 + lift * Math.sin(Math.PI * t))));
      }
      var g = new T.BufferGeometry().setFromPoints(pts);
      spin.add(new T.Line(g, new T.LineBasicMaterial({ color: 0x8FA3F3, transparent: true, opacity: 0.55 })));
      var trail = new T.Line(g, new T.LineBasicMaterial({ color: 0x0891B2, transparent: true, opacity: 0.95 }));
      spin.add(trail);
      return { pts: pts, trail: trail, phase: i * 0.83, speed: 2.6 + (i % 3) * 0.45 };
    });
    var headPos = new Float32Array(arcs.length * 3), headA = new Float32Array(arcs.length);
    var headGeo = new T.BufferGeometry();
    headGeo.setAttribute('position', new T.BufferAttribute(headPos, 3));
    headGeo.setAttribute('aA', new T.BufferAttribute(headA, 1));
    spin.add(new T.Points(headGeo, markerMat(10, 0x06B6D4)));

    // Sizing
    var dims = { w: 0, h: 0 };
    function fit() {
      var w = stage.clientWidth, h = stage.clientHeight;
      if (!w || !h) return;
      renderer.setSize(w, h, false);
      camera.aspect = w / h;
      var base = (R * 1.32) / Math.tan(camera.fov * D / 2);
      camera.position.set(0, 0, camera.aspect < 1 ? base / camera.aspect : base);
      camera.updateProjectionMatrix();
      dims.w = w; dims.h = h;
      if (reduce) render();
    }

    // Pointer parallax
    var tx = 0, ty = 0, mx = 0, my = 0;
    stage.addEventListener('pointermove', function (e) {
      var r = stage.getBoundingClientRect();
      tx = ((e.clientX - r.left) / r.width) * 2 - 1;
      ty = ((e.clientY - r.top) / r.height) * 2 - 1;
    });
    stage.addEventListener('pointerleave', function () { tx = 0; ty = 0; });

    var clock = new T.Clock(), wp = new T.Vector3(), time = 3.0, raf = 0, visible = true;

    function render() {
      mx += (tx - mx) * 0.04; my += (ty - my) * 0.04;
      spin.rotation.y = baseSpin + Math.sin(time * 0.11) * 0.3 + mx * 0.22;
      tilt.rotation.x = baseTilt + my * 0.1;

      for (var i = 0; i < arcs.length; i++) {
        var a = arcs[i];
        var p = ((time + a.phase) / a.speed) % 1.25;
        var head = Math.floor(p * SEG);
        var end = Math.min(SEG, head), start = Math.max(0, head - TRAIL);
        a.trail.geometry.setDrawRange(start, Math.max(0, end - start + 1));
        var v = a.pts[Math.min(SEG, Math.max(0, head))];
        headPos[i * 3] = v.x; headPos[i * 3 + 1] = v.y; headPos[i * 3 + 2] = v.z;
        headA[i] = head <= SEG ? 1 : 0;
      }
      headGeo.attributes.position.needsUpdate = true;
      headGeo.attributes.aA.needsUpdate = true;

      rings.forEach(function (m, k) {
        var f = (time * 0.55 + k * 0.5) % 1, s = 1 + f * 3.2;
        m.scale.set(s, s, s);
        m.material.opacity = (1 - f) * 0.85;
      });

      renderer.render(scene, camera);

      if (hubEl && dims.w) {
        hubObj.getWorldPosition(wp);
        var facing = wp.clone().normalize().z;
        wp.project(camera);
        hubEl.style.transform = 'translate(' + ((wp.x * 0.5 + 0.5) * dims.w).toFixed(1) + 'px,' + ((-wp.y * 0.5 + 0.5) * dims.h).toFixed(1) + 'px)';
        hubEl.style.opacity = String(Math.max(0, Math.min(1, (facing - 0.2) * 4)));
      }
    }

    function loop() {
      raf = 0;
      if (!visible || document.hidden || stage.__dbhRest) return;
      time += Math.min(clock.getDelta(), 0.05);
      render();
      raf = requestAnimationFrame(loop);
    }
    function start() {
      if (reduce) { render(); return; }
      if (!raf && visible && !document.hidden && !stage.__dbhRest) { clock.getDelta(); raf = requestAnimationFrame(loop); }
    }

    fit();
    if (window.ResizeObserver) new ResizeObserver(fit).observe(stage);
    else window.addEventListener('resize', fit);

    // Pause when scrolled away or the tab is hidden
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting;
        if (visible) start();
      }, { threshold: 0.01 }).observe(stage);
    }
    document.addEventListener('visibilitychange', function () { if (!document.hidden) start(); });
    stage.addEventListener('dbh:wake', start);
    start();
  }

  function boot() {
    var stage = document.querySelector('[data-dbh-stage]');
    if (!stage || stage.__dbhInit) return;
    stage.__dbhInit = true;
    if (!hasWebGL()) { stage.querySelector('.dbh-canvas').style.display = 'none'; return; }
    loadThree(function () {
      try { initGlobe(stage); } catch (e) { console.warn('Digibeat hero: globe failed to start', e); }
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
  else boot();
})();
</script>
<script>
/* Hero slider: moves on every 3s (waits while the mouse is over it), swipe on phones */
(function () {
  'use strict';
  var EVERY = 4000;  // time per slide, in milliseconds
  var MOVE = 2000;    // length of the slide movement
  var hero = document.getElementById('home'), box = document.getElementById('dbhSlides');
  if (!hero || !box) return;
  var slides = Array.prototype.slice.call(box.querySelectorAll('.dbh-slide'));
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var cur = 0, moving = false, spent = 0, hold = { hover: false, focus: false, away: false };

  // 3D graphics rest while the slides move, so the movement gets the whole frame
  function stages(slide, type) {
    Array.prototype.forEach.call(slide.querySelectorAll('.dbh-stage'), function (st) {
      if (type === 'rest') st.__dbhRest = true;
      if (type === 'wake') st.__dbhRest = false;
      st.dispatchEvent(new Event('dbh:' + type));
    });
  }

  function go(i, dir) {
    i = (i + slides.length) % slides.length;
    if (i === cur || moving) return;
    var from = slides[cur], to = slides[i];
    cur = i; spent = 0;
    stages(from, 'rest');
    function done() {
      moving = false; spent = 0;
      stages(from, 'reset'); stages(to, 'wake');
    }
    from.classList.remove('is-active'); from.inert = true;
    to.classList.add('is-active'); to.inert = false;
    if (reduce || !to.animate) return done();
    moving = true;
    var opt = { duration: MOVE, easing: 'cubic-bezier(.65,0,.25,1)', fill: 'both' };
    var a = from.animate([{ opacity: 1, transform: 'translate3d(0,0,0)' }, { opacity: 1, transform: 'translate3d(' + (-100 * dir) + '%,0,0)' }], opt);
    var b = to.animate([{ opacity: 1, transform: 'translate3d(' + (100 * dir) + '%,0,0)' }, { opacity: 1, transform: 'translate3d(0,0,0)' }], opt);
    b.onfinish = function () { a.cancel(); b.cancel(); done(); };
  }

  var tick = performance.now();
  if (!reduce) setInterval(function () {
    var now = performance.now(), dt = Math.min(1000, now - tick); tick = now;
    if (moving || document.hidden || hold.hover || hold.focus || hold.away) return;
    spent += dt;
    if (spent >= EVERY - MOVE) go(cur + 1, 1);
  }, 50);

  box.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') hold.hover = true; });
  box.addEventListener('pointerleave', function () { hold.hover = false; });
  box.addEventListener('focusin', function (e) { hold.focus = e.target.matches(':focus-visible'); });
  box.addEventListener('focusout', function () { hold.focus = false; });
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (en) { hold.away = !en[en.length - 1].isIntersecting; }, { threshold: 0.01 }).observe(hero);
  }

  // swipe on touch screens; the row of story cards keeps its own sideways scroll
  var sx = 0, sy = 0, track = false;
  box.addEventListener('touchstart', function (e) {
    track = e.touches.length === 1 && !e.target.closest('.hp-hcards');
    sx = e.touches[0].clientX; sy = e.touches[0].clientY;
  }, { passive: true });
  box.addEventListener('touchend', function (e) {
    if (!track) return;
    track = false;
    var dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy;
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) { var d = dx < 0 ? 1 : -1; go(cur + d, d); }
  }, { passive: true });
})();
</script>
<script>
/* Hero slide 2: a 3D laptop. Website code types itself, then the site goes live. */
(function () {
  'use strict';
  var stage = document.querySelector('[data-dbh-build]');
  if (!stage) return;
  var slide = stage.closest('.dbh-slide');

  function init() {
    var T = window.THREE, canvas = stage.querySelector('.dbh-canvas');
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var renderer = new T.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true, powerPreference: 'low-power' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setClearColor(0x000000, 0);
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = T.PCFSoftShadowMap;

    var scene = new T.Scene(), camera = new T.PerspectiveCamera(24, 1, 0.1, 60);
    scene.add(new T.HemisphereLight(0xffffff, 0xd9e2ff, 2.3));
    var sun = new T.DirectionalLight(0xffffff, 1.9);
    sun.position.set(-3.4, 6, 4.6); sun.castShadow = true;
    sun.shadow.mapSize.set(1024, 1024); sun.shadow.radius = 5; sun.shadow.bias = -0.0005; sun.shadow.normalBias = 0.02;
    var sc = sun.shadow.camera; sc.left = -3; sc.right = 3; sc.top = 3; sc.bottom = -3; sc.near = 1; sc.far = 16;
    scene.add(sun);

    var rig = new T.Group(); scene.add(rig);
    var mats = {};
    function mat(hex) { return mats[hex] || (mats[hex] = new T.MeshStandardMaterial({ color: hex, roughness: 0.6, metalness: 0 })); }
    var WHITE = 0xffffff, INK = 0x16213D, PALE = 0xDCE5FF, BLUE = 0x3B5BF5, SKY = 0x9FB2F8, CYAN = 0x52D6EC, GREEN = 0x00D26A, LEAF = 0x19B66B;
    function add(parent, geo, hex, x, y, z) {
      var m = new T.Mesh(geo, mat(hex)); m.position.set(x, y, z); m.castShadow = m.receiveShadow = true; parent.add(m); return m;
    }
    // rounded box, front face looking at +z; x,y,z = centre
    function box(parent, x, y, z, w, h, d, r, hex) {
      var b = Math.min(0.02, d / 4), W = w / 2 - b, H = h / 2 - b; r = Math.min(r, W - 0.001, H - 0.001);
      var s = new T.Shape();
      s.moveTo(-W, -H + r); s.lineTo(-W, H - r); s.quadraticCurveTo(-W, H, -W + r, H);
      s.lineTo(W - r, H); s.quadraticCurveTo(W, H, W, H - r); s.lineTo(W, -H + r); s.quadraticCurveTo(W, -H, W - r, -H);
      s.lineTo(-W + r, -H); s.quadraticCurveTo(-W, -H, -W, -H + r);
      var g = new T.ExtrudeGeometry(s, { depth: d - 2 * b, bevelEnabled: true, bevelSize: b, bevelThickness: b, bevelSegments: 3, curveSegments: 10 });
      g.translate(0, 0, -(d - 2 * b) / 2);
      return add(parent, g, hex, x, y, z);
    }

    // ---- round base (echoes the globe) with a dotted edge
    add(rig, new T.CylinderGeometry(2.14, 2.14, 0.12, 96), SKY, 0, -0.17, 0);
    add(rig, new T.CylinderGeometry(2.1, 2.1, 0.12, 96), 0xF4F7FF, 0, -0.06, 0);
    var dotPos = [];
    for (var ring = 0; ring < 9; ring++) {
      var rr = 0.36 + ring * 0.2, cnt = Math.round(rr * 32);
      for (var q = 0; q < cnt; q++) { var an = q / cnt * Math.PI * 2; dotPos.push(Math.cos(an) * rr, 0.004, Math.sin(an) * rr); }
    }
    var dg = new T.BufferGeometry(); dg.setAttribute('position', new T.Float32BufferAttribute(dotPos, 3));
    rig.add(new T.Points(dg, new T.PointsMaterial({ color: 0x7F96EE, size: 0.034, sizeAttenuation: true })));

    // ---- laptop
    var lap = new T.Group(); lap.position.set(0, 0.02, 0.28); lap.scale.setScalar(1.06); rig.add(lap);
    function flat(parent, x, y, z, w, h, d, r, hex) { var m = box(parent, x, y, z, w, d, h, r, hex); m.rotation.x = -Math.PI / 2; return m; }
    flat(lap, 0, 0.06, 0, 2.62, 0.12, 1.66, 0.12, 0xE9EEFC);
    flat(lap, 0, 0.122, -0.16, 2.36, 0.012, 0.84, 0.05, 0xC9D4F2);
    var keyG = new T.BoxGeometry(0.135, 0.026, 0.115), keys = new T.InstancedMesh(keyG, mat(INK), 70), M = new T.Matrix4(), kn = 0;
    for (var kr = 0; kr < 5; kr++) for (var kc = 0; kc < 14; kc++) { M.setPosition(-1.066 + kc * 0.164, 0.14, -0.46 + kr * 0.15); keys.setMatrixAt(kn++, M); }
    lap.add(keys);
    flat(lap, 0, 0.123, 0.54, 0.76, 0.01, 0.38, 0.04, 0xD3DCF5);

    var lid = new T.Group(); lid.position.set(0, 0.1, -0.8); lid.rotation.x = -0.2; lap.add(lid);
    box(lid, 0, 0.87, 0, 2.62, 1.7, 0.08, 0.1, INK);

    // screen: a small code editor drawn on a canvas
    var SW = 1200, SH = 760, cv = document.createElement('canvas'); cv.width = SW; cv.height = SH;
    var cx = cv.getContext('2d'), tex = new T.CanvasTexture(cv);
    tex.colorSpace = T.SRGBColorSpace; tex.anisotropy = renderer.capabilities.getMaxAnisotropy();
    var screen = new T.Mesh(new T.PlaneGeometry(2.46, 1.558), new T.MeshBasicMaterial({ map: tex, toneMapped: false }));
    screen.position.set(0, 0.87, 0.045); lid.add(screen);

    var cT = '#8EA2FF', cA = '#52D6EC', cS = '#4ADE93', cW = '#FFFFFF', cP = '#8794B8';
    var CODE = [
      [['<!doctype html>', cP]],
      [['<html ', cT], ['lang', cA], ['=', cP], ['"en"', cS], ['>', cT]],
      [['  <title>', cT], ['Your Business', cW], ['</title>', cT]],
      [['  <body>', cT]],
      [['    <h1>', cT], ['Welcome', cW], ['</h1>', cT]],
      [['    <a ', cT], ['href', cA], ['=', cP], ['"/contact"', cS], ['>', cT]],
      [['      Get a quote', cW]],
      [['    </a>', cT]],
      [['  </body>', cT]],
      [['</html>', cT]]
    ];
    var TOTAL = CODE.reduce(function (n, l) { return n + l.reduce(function (m, t) { return m + t[0].length; }, 0); }, 0);
    var MONO = '"JetBrains Mono", ui-monospace, Menlo, Consolas, monospace', shown = '';
    function editor(n, caret) {
      cx.fillStyle = '#111B36'; cx.fillRect(0, 0, SW, SH);
      cx.fillStyle = '#1B2850'; cx.fillRect(0, 0, SW, 74);
      ['#F2708A', '#F5B94A', '#00D26A'].forEach(function (c, i) { cx.fillStyle = c; cx.beginPath(); cx.arc(44 + i * 38, 37, 11, 0, 7); cx.fill(); });
      cx.textBaseline = 'middle'; cx.textAlign = 'left';
      cx.fillStyle = '#C7D2F2'; cx.font = '500 28px ' + MONO; cx.fillText('index.html', 180, 39);
      cx.font = '500 41px ' + MONO;
      var cw = cx.measureText('0').width, left = n;
      for (var l = 0; l < CODE.length; l++) {
        var y = 126 + l * 63, x = 112;
        cx.fillStyle = '#4C5B86'; cx.fillText(String(l + 1), l > 8 ? 24 : 48, y);
        if (left <= 0) continue;
        for (var k = 0; k < CODE[l].length && left > 0; k++) {
          var t = CODE[l][k][0].slice(0, left); left -= t.length;
          cx.fillStyle = CODE[l][k][1]; cx.fillText(t, x, y); x += t.length * cw;
        }
        if (left <= 0 && caret) { cx.fillStyle = '#00D26A'; cx.fillRect(x + 4, y - 24, 5, 48); }
      }
      tex.needsUpdate = true;
    }
    function live2(p) {
      editor(TOTAL, false);
      // green circle opens from the centre, then the tick and address appear
      cx.save(); cx.beginPath(); cx.arc(SW / 2, SH / 2, p * 760, 0, 7); cx.clip();
      cx.fillStyle = '#3B5BF5'; cx.fillRect(0, 0, SW, SH);
      cx.fillStyle = '#FFFFFF'; cx.beginPath(); cx.arc(SW / 2, 250, 98, 0, 7); cx.fill();
      cx.strokeStyle = '#00B85C'; cx.lineWidth = 24; cx.lineCap = cx.lineJoin = 'round';
      cx.beginPath(); cx.moveTo(SW / 2 - 44, 254); cx.lineTo(SW / 2 - 12, 286); cx.lineTo(SW / 2 + 46, 218); cx.stroke();
      cx.textAlign = 'center'; cx.fillStyle = '#FFFFFF';
      cx.font = '800 84px "Inter Tight", Inter, sans-serif'; cx.fillText('Your website is live', SW / 2, 432);
      cx.font = '500 46px ' + MONO; cx.fillStyle = '#DDE5FF'; cx.fillText('www.yourbusiness.in', SW / 2, 530);
      cx.restore(); tex.needsUpdate = true;
    }
    // type · live (fits the 3s slide; repeats every 7s if the visitor stays)
    function screenAt(time) {
      if (reduce) { if (shown !== 'r') { shown = 'r'; editor(TOTAL, false); } return; }
      var t = time % 7, key;
      if (t < 1.15) { var n = Math.min(TOTAL, Math.floor(Math.max(0, t - 0.05) / 0.95 * TOTAL / 4) * 4), c = n < TOTAL || Math.floor(time * 2) % 2 === 0; key = n + (c ? 'c' : ''); if (key !== shown) { shown = key; editor(n, c); } }
      else { var p = Math.min(1, (t - 1.15) / 0.4); p = 1 - Math.pow(1 - p, 3); key = 'l' + p.toFixed(3); if (key !== shown) { shown = key; live2(p); } }
    }
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { shown = ''; if (!raf) render(); });

    // ---- mouse pointer in front of the screen
    function solid(parent, pts, d, hex) {
      var sh = new T.Shape(); pts.forEach(function (p, i) { if (i) sh.lineTo(p[0], p[1]); else sh.moveTo(p[0], p[1]); }); sh.closePath();
      var g = new T.ExtrudeGeometry(sh, { depth: d, bevelEnabled: true, bevelSize: 0.03, bevelThickness: 0.03, bevelSegments: 4 }); g.translate(0, 0, -d / 2);
      return add(parent, g, hex, 0, 0, 0);
    }
    var ptr = new T.Group(); ptr.scale.setScalar(0.66); rig.add(ptr);
    var pm = solid(ptr, [[0, 0], [0, -0.72], [0.17, -0.565], [0.29, -0.83], [0.42, -0.77], [0.305, -0.515], [0.53, -0.5]], 0.07, WHITE); pm.position.set(-0.2, 0.4, 0);

    function fit() {
      var w = stage.clientWidth, h = stage.clientHeight;
      if (!w || !h) return;
      renderer.setSize(w, h, false);
      camera.aspect = w / h;
      var need = 2.24 / Math.tan(camera.fov * Math.PI / 360);
      camera.position.set(0, 0, camera.aspect < 1.08 ? need * 1.08 / camera.aspect : need);
      camera.updateProjectionMatrix();
      if (reduce) render();
    }

    var tx = 0, ty = 0, mx = 0, my = 0;
    stage.addEventListener('pointermove', function (e) {
      var r = stage.getBoundingClientRect();
      tx = ((e.clientX - r.left) / r.width) * 2 - 1; ty = ((e.clientY - r.top) / r.height) * 2 - 1;
    });
    stage.addEventListener('pointerleave', function () { tx = 0; ty = 0; });

    var time = 0, raf = 0, seen = true, last = 0, awake = false;
    function render() {
      mx += (tx - mx) * 0.05; my += (ty - my) * 0.05;
      rig.rotation.set(0.36 + my * 0.07, -0.34 + Math.sin(time * 0.35) * 0.12 + mx * 0.2, 0);
      rig.position.set(0, -0.56, 0);
      ptr.position.set(1.12 + Math.sin(time * 0.9) * 0.06, 0.6 + Math.sin(time * 1.4) * 0.05, 0.1); ptr.rotation.y = 0.35;
      screenAt(time);
      renderer.render(scene, camera);
    }
    function live() { return seen && !document.hidden && !stage.__dbhRest && awake; }
    function loop(now) {
      raf = 0;
      if (!live()) return;
      time += Math.min((now - last) / 1000, 0.05); last = now;
      render();
      raf = requestAnimationFrame(loop);
    }
    function start() {
      if (reduce) return render();
      if (!raf && live()) { last = performance.now(); raf = requestAnimationFrame(loop); }
    }
    fit(); render();
    if (window.ResizeObserver) new ResizeObserver(function () { fit(); if (!raf) render(); }).observe(stage);
    else window.addEventListener('resize', fit);
    if ('IntersectionObserver' in window) new IntersectionObserver(function (en) { seen = en[en.length - 1].isIntersecting; start(); }, { threshold: 0.01 }).observe(stage);
    document.addEventListener('visibilitychange', start);
    stage.addEventListener('dbh:wake', function () { awake = true; start(); });
    stage.addEventListener('dbh:reset', function () { awake = false; time = 0; shown = ''; render(); });
    if (slide.classList.contains('is-active')) awake = true;
    start();
  }

  // Three.js is already loaded for the globe; wait for it
  var tries = 0;
  (function wait() {
    if (window.THREE) { try { init(); } catch (e) { console.warn('Digibeat hero: 3D laptop failed to start', e); } return; }
    if (tries++ < 150) setTimeout(wait, 100);
  })();
})();
</script>
<!-- END HERO -->

<style>
/* =====================================================================
   DIGIBEAT HOME — v2 design system
   Dark navy feature bands alternate with clean white / soft sections.
   Everything is scoped to .hp-* classes so the theme header/footer
   keep their own styles.
   ===================================================================== */
:root {
  --hp-ink: #0B1020;
  --hp-ink2: #1E2640;
  --hp-muted: #5A6378;
  --hp-line: #E6E9F2;
  --hp-soft: #F5F7FB;
  --hp-navy: #0B1324;
  --hp-navy2: #111A33;
  --hp-accent: #3D5AFE;
  --hp-indigo: #6D5BFF;
  --hp-sky: #0EA5E9;
  --hp-green: #00D26A;
  --hp-grad: linear-gradient(135deg, #6D5BFF 0%, #3D5AFE 50%, #0EA5E9 100%);
  --hp-grad-text: linear-gradient(90deg, #A5B4FC 0%, #7DD3FC 50%, #A5B4FC 100%);
  --hp-ease: cubic-bezier(.16, 1, .3, 1);
  /* same type as the hero: Inter Tight for headings, Inter for text */
  --hp-font: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
  --hp-head: 'Inter Tight', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
  --hp-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
}
html { scroll-behavior: smooth; }
body { margin: 0; }
body { overflow-x: clip !important; }
.hp, .hp *, .hp *::before, .hp *::after { box-sizing: border-box; }
.hp { font-family: var(--hp-font); color: var(--hp-ink); -webkit-font-smoothing: antialiased; position: relative; }
:where(.hp) :where(h1, h2, h3, h4, p) { margin: 0; font-family: var(--hp-font); }
.hp img { max-width: 100%; display: block; }
.hp a { text-decoration: none; }
.hp-wrap { width: 100%; max-width: 1450px; margin: 0 auto; padding: 0 32px; position: relative; }
.hp-mono { font-family: var(--hp-mono); }

/* section rhythm + themes */
.hp-sec { position: relative; padding: clamp(80px, 10vw, 136px) 0; isolation: isolate; }
.hp-sec--soft { background: var(--hp-soft); }
.hp-sec--white { background: #FFFFFF; }
.hp-sec--dark { background: var(--hp-navy); color: #FFFFFF; overflow: hidden; }
.hp-sec--dark::before {
  content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none;
  background:
    radial-gradient(circle at 8% 0%, rgba(109, 91, 255, .38), transparent 38%),
    radial-gradient(circle at 96% 100%, rgba(14, 165, 233, .24), transparent 42%),
    radial-gradient(rgba(255,255,255,.06) 1px, transparent 1.3px) 0 0 / 26px 26px;
}

/* section heading */
.hp-head { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, .8fr); gap: 32px 64px; align-items: end; margin-bottom: clamp(40px, 5vw, 64px); }
.hp-head--center { grid-template-columns: minmax(0, 1fr); text-align: center; justify-items: center; }
.hp-tag {
  display: inline-flex; align-items: center; gap: 10px; margin-bottom: 18px;
  padding: 7px 14px 7px 10px; border-radius: 999px; background: #EEF2FF; border: 1px solid #DCE3FF;
  font-family: var(--hp-mono); font-size: 11.5px; font-weight: 500; letter-spacing: .14em; text-transform: uppercase; color: #3346C9;
}
.hp-tag::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--hp-grad); box-shadow: 0 0 0 3px rgba(61, 90, 254, .15); }
.hp-sec--dark .hp-tag { background: rgba(255,255,255,.07); border-color: rgba(255,255,255,.16); color: #C7D2FE; }
.hp-h2 { font-size: clamp(30px, 3.4vw, 50px); font-weight: 700; line-height: 1.02; letter-spacing: -.04em; color: var(--hp-ink); max-width: 16ch; }
.hp-sec--dark .hp-h2 { color: #FFFFFF; }
.hp-h2 em, .hp-h2 span { font-style: normal; background: var(--hp-grad); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent; }
.hp-sec--dark .hp-h2 em, .hp-sec--dark .hp-h2 span { background: var(--hp-grad-text); background-size: 200% 100%; -webkit-background-clip: text; background-clip: text; animation: hp-shine 7s linear infinite; }
@keyframes hp-shine { to { background-position: -200% 0; } }
.hp-lede { font-size: clamp(16px, 1.3vw, 19px); line-height: 1.7; color: var(--hp-muted); max-width: 52ch; }
.hp-sec--dark .hp-lede { color: rgba(255,255,255,.72); }

/* buttons */
.hp-btn {
  position: relative; isolation: isolate; overflow: hidden;
  display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 52px;
  padding: 15px 26px; border-radius: 999px; border: 1px solid transparent;
  font-family: var(--hp-font); font-size: 16px; font-weight: 600; line-height: 1; white-space: nowrap; cursor: pointer;
  transition: transform .35s var(--hp-ease), box-shadow .35s ease, background .3s ease, border-color .3s ease, color .3s ease;
}
.hp-btn svg { width: 17px; height: 17px; flex: 0 0 auto; transition: transform .35s var(--hp-ease); }
.hp-btn::after {
  content: ""; position: absolute; z-index: -1; top: 0; bottom: 0; left: -60%; width: 40%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,.45), transparent); transform: skewX(-20deg); transition: left .75s ease;
}
.hp-btn:hover::after { left: 120%; }
.hp-btn:hover svg { transform: translateX(4px); }
.hp-btn--green { background: linear-gradient(135deg, #00E07A, #00B85C); color: #03240F; box-shadow: 0 18px 40px -18px rgba(0, 210, 106, .9); }
.hp-btn--green:hover { color: #03240F; box-shadow: 0 22px 46px -16px rgba(0, 210, 106, 1); }
.hp-btn--grad { background: var(--hp-grad); color: #FFFFFF; box-shadow: 0 18px 40px -18px rgba(61, 90, 254, .9); }
.hp-btn--grad:hover { color: #FFFFFF; box-shadow: 0 22px 46px -16px rgba(61, 90, 254, 1); }
.hp-btn--glass { background: rgba(255,255,255,.07); color: #FFFFFF; border-color: rgba(255,255,255,.22); -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px); }
.hp-btn--glass:hover { color: #FFFFFF; background: rgba(255,255,255,.14); border-color: rgba(255,255,255,.4); }
.hp-btn--ink { background: var(--hp-navy); color: #FFFFFF; }
.hp-btn--ink:hover { color: #FFFFFF; background: #1A2547; box-shadow: 0 18px 36px -18px rgba(11,19,36,.8); }
.hp-btn--line { background: #FFFFFF; color: var(--hp-ink); border-color: var(--hp-line); }
.hp-btn--line:hover { color: var(--hp-accent); border-color: var(--hp-accent); }
.hp-btn:focus-visible { outline: 3px solid #818CF8; outline-offset: 3px; }

/* reveal (GSAP drives it; CSS fallback keeps content visible) */
.hp-js .hp-rv { opacity: 0; transform: translateY(36px); }
.hp-js .hp-rv.is-in { opacity: 1; transform: none; transition: opacity 1s var(--hp-ease), transform 1s var(--hp-ease); transition-delay: var(--d, 0s); }

.hp-google {
  display: inline-flex; align-items: center; gap: 14px; padding: 14px 20px 14px 14px; border-radius: 20px;
  background: #FFFFFF; border: 1px solid var(--hp-line); color: var(--hp-ink); box-shadow: 0 20px 40px -30px rgba(30,41,110,.4);
  transition: transform .4s var(--hp-ease), box-shadow .4s ease;
}
.hp-google:hover { transform: translateY(-3px); box-shadow: 0 26px 50px -28px rgba(30,41,110,.55); color: var(--hp-ink); }
.hp-google__icon { display: grid; place-items: center; width: 48px; height: 48px; border-radius: 14px; background: var(--hp-soft); }
.hp-google__icon svg { width: 26px; height: 26px; }
.hp-google b { display: block; font-size: 16px; font-weight: 700; }
.hp-google__stars { display: flex; gap: 2px; margin: 3px 0; color: #FBBC05; }
.hp-google__stars svg { width: 14px; height: 14px; fill: currentColor; }
.hp-google span.s { display: inline-flex; align-items: center; gap: 5px; font-size: 13px; color: var(--hp-muted); }
.hp-google span.s svg { width: 13px; height: 13px; }


@keyframes hp-marquee { to { transform: translateX(-50%); } }

/* ---------- type: headings match the hero title (Inter Tight / Inter) ---------- */
.hp-h2, .hp-ab__statement, .hp-ab__list h4, .hp-ab__stat .v, .hp-px__body h3, .hp-px__vt, .hp-tw__name, .hp-cs__name, .hp-cs__more-t, .hp-in__title, .hp-fq__q .t, .hp-fq__panel h3, .hp-google b, .ts-drawer__title, .hp-wk__bigword {
  font-family: var(--hp-head);
}
.hp-h2 { font-weight: 800; letter-spacing: -.035em; }
.hp-center { display: flex; justify-content: center; margin-top: clamp(36px, 4vw, 56px); }
.hp-round { display: grid; place-items: center; width: 54px; height: 54px; border-radius: 50%; border: 1px solid var(--hp-line); background: #FFFFFF; color: var(--hp-ink); cursor: pointer; transition: background .3s ease, color .3s ease, border-color .3s ease, transform .4s var(--hp-ease); }
.hp-round svg { width: 20px; height: 20px; }
.hp-round:hover { transform: scale(1.06); border-color: var(--hp-ink); }
.hp-round--dark { background: var(--hp-navy); border-color: var(--hp-navy); color: #FFFFFF; }
.hp-round--dark:hover { background: var(--hp-accent); border-color: var(--hp-accent); }
.hp-round:focus-visible { outline: 3px solid #818CF8; outline-offset: 3px; }

/* ===================================================================
   1. OUR WORKS — 3D coverflow slider
   =================================================================== */
.hp-wk { overflow: hidden; }
.hp-wk__bigword {
  position: absolute; left: 50%; top: clamp(60px, 7vw, 100px); transform: translateX(-50%); z-index: -1; pointer-events: none; white-space: nowrap;
  font-size: clamp(100px, 16vw, 240px); font-weight: 800; line-height: .8; letter-spacing: -.06em;
  color: transparent; -webkit-text-stroke: 1.5px #E7EAF3;
}
.hp-wk__head { text-align: center; display: flex; flex-direction: column; align-items: center; margin-bottom: clamp(28px, 4vw, 48px); }
.hp-wk__head .hp-h2 { max-width: none; }
.hp-wk__viewport { --wk-w: clamp(290px, 31vw, 450px); position: relative; height: calc(var(--wk-w) * 655 / 572 + 40px); perspective: 1800px; touch-action: pan-y; user-select: none; -webkit-user-select: none; cursor: grab; }
.hp-wk__viewport.is-drag { cursor: grabbing; }
.hp-wk__track { position: absolute; inset: 0; transform-style: preserve-3d; }
.hp-wk__card {
  --wk-w: clamp(290px, 31vw, 450px);
  position: absolute; left: 50%; top: 20px; width: var(--wk-w); aspect-ratio: 572 / 655; margin-left: calc(var(--wk-w) / -2);
  border-radius: 30px; overflow: hidden; background: #EEF1F7; display: block;
  box-shadow: 0 50px 90px -50px rgba(20, 30, 80, .6), 0 0 0 1px rgba(11, 19, 36, .06);
  transition: transform .9s var(--hp-ease), opacity .7s ease, filter .7s ease, box-shadow .6s ease;
  will-change: transform;
}
.hp-wk__card img { width: 100%; height: 100%; object-fit: cover; pointer-events: none; }
.hp-wk__card.is-active { box-shadow: 0 60px 110px -50px rgba(61, 90, 254, .6), 0 0 0 1px rgba(61, 90, 254, .2); }
.hp-wk__shine { position: absolute; inset: 0; background: linear-gradient(115deg, transparent 30%, rgba(255,255,255,.35) 45%, transparent 60%); transform: translateX(-120%); pointer-events: none; }
.hp-wk__card.is-active .hp-wk__shine { animation: hp-sweep 1.4s .3s var(--hp-ease) both; }
@keyframes hp-sweep { to { transform: translateX(120%); } }
.hp-wk__go { position: absolute; right: 18px; bottom: 18px; display: grid; place-items: center; width: 56px; height: 56px; border-radius: 50%; background: #FFFFFF; color: var(--hp-ink); box-shadow: 0 14px 30px -12px rgba(0,0,0,.45); opacity: 0; transform: scale(.5) rotate(-45deg); transition: opacity .4s ease, transform .6s var(--hp-ease); }
.hp-wk__go svg { width: 20px; height: 20px; }
.hp-wk__card.is-active .hp-wk__go { opacity: 1; transform: none; }
.hp-wk__card.is-active:hover .hp-wk__go { background: var(--hp-accent); color: #FFFFFF; }
.hp-wk__card:focus-visible { outline: 3px solid #818CF8; outline-offset: 4px; }
.hp-wk__bar { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 24px; margin-top: 8px; }
.hp-wk__count { display: flex; align-items: center; gap: 12px; font-size: 13px; color: var(--hp-muted); }
.hp-wk__count b { font-size: 28px; font-weight: 500; color: var(--hp-ink); }
.hp-wk__count i { width: 36px; height: 1px; background: #C9D0E2; }
.hp-wk__dots { display: flex; gap: 10px; }
.hp-wk__dots button { position: relative; width: 44px; height: 4px; padding: 0; border: 0; border-radius: 4px; background: #DDE2EE; cursor: pointer; overflow: hidden; }
.hp-wk__dots button span { position: absolute; inset: 0; background: var(--hp-grad); transform: scaleX(0); transform-origin: left; }
.hp-wk__dots button.is-done span { transform: scaleX(1); }
.hp-wk__dots button.is-active span { animation: hp-fill var(--wk-dur, 4.5s) linear forwards; }
.hp-wk.is-paused .hp-wk__dots button.is-active span { animation-play-state: paused; }
@keyframes hp-fill { to { transform: scaleX(1); } }
.hp-wk__ctrl { display: flex; gap: 10px; justify-content: flex-end; }

/* ===================================================================
   2. WHO WE ARE — simple layout
   =================================================================== */
.hp-ab2__grid { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr); gap: clamp(40px, 6vw, 96px); align-items: center; }
.hp-ab2__intro .hp-h2 { max-width: 18ch; }
.hp-ab2__desc { font-size: clamp(16px, 1.2vw, 18px); line-height: 1.75; color: rgba(255,255,255,.72); max-width: 54ch; margin: 22px 0 32px; }
.hp-ab2__list { list-style: none; margin: 0; padding: 0; display: grid; gap: 14px; }
.hp-ab2__list li { display: flex; gap: 18px; align-items: flex-start; padding: 22px 24px; border-radius: 20px; background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1); transition: background .35s ease, border-color .35s ease, transform .45s var(--hp-ease); }
.hp-ab2__list li:hover { background: rgba(255,255,255,.07); border-color: rgba(165,180,252,.4); transform: translateX(6px); }
.hp-ab2__list .ic { flex: 0 0 auto; display: grid; place-items: center; width: 46px; height: 46px; border-radius: 14px; background: var(--hp-grad); color: #FFFFFF; }
.hp-ab2__list .ic svg { width: 21px; height: 21px; }
.hp-ab2__list h4 { font-family: var(--hp-head); font-size: 18px; font-weight: 700; letter-spacing: -.015em; color: #FFFFFF; margin: 2px 0 6px; }
.hp-ab2__list p { font-size: 14.5px; line-height: 1.65; color: rgba(255,255,255,.64); }
.hp-ab2__stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-top: clamp(48px, 5vw, 72px); }
.hp-ab2__stat { display: flex; flex-direction: column; align-items: flex-start; gap: 6px; padding: 24px 26px; border-radius: 20px; border: 1px solid rgba(255,255,255,.1); background: rgba(255,255,255,.03); }
.hp-ab2__stat .v { font-family: var(--hp-head); font-size: clamp(32px, 3vw, 44px); font-weight: 600; line-height: 1.05; letter-spacing: -.03em; color: #FFFFFF; font-variant-numeric: tabular-nums; }
.hp-ab2__stat .l { font-size: 14px; color: rgba(255,255,255,.62); }

/* ===================================================================
   4. TESTIMONIALS — spotlight
   =================================================================== */
.hp-tx__head { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 24px 64px; align-items: end; margin-bottom: clamp(40px, 5vw, 64px); }
.hp-tx__head-r { display: flex; flex-direction: column; align-items: flex-start; gap: 20px; }
.hp-google { display: inline-flex; align-items: center; gap: 14px; padding: 12px 18px 12px 12px; border-radius: 18px; background: #FFFFFF; border: 1px solid var(--hp-line); color: var(--hp-ink); box-shadow: 0 20px 40px -30px rgba(30,41,110,.4); transition: transform .4s var(--hp-ease), box-shadow .4s ease; }
@keyframes hp-up { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
@keyframes hp-ring { from { transform: scale(.85); opacity: 1; } to { transform: scale(1.5); opacity: 0; } }

/* ===================================================================
   6. CLIENTS — black band, moving rows
   =================================================================== */
.hp-cl { background: #000000; color: #FFFFFF; overflow: hidden; }
.hp-cl::before { content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none; background: radial-gradient(50% 60% at 50% 0%, rgba(109, 91, 255, .18), transparent 70%), radial-gradient(rgba(255,255,255,.05) 1px, transparent 1.3px) 0 0 / 26px 26px; }
.hp-cl__head { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 18px; margin-bottom: clamp(40px, 5vw, 64px); }
.hp-cl__head .hp-h2 { color: #FFFFFF; max-width: none; }
.hp-cl__head .hp-lede { color: rgba(255,255,255,.7); text-align: center; }
.hp-cl__rows { display: grid; gap: 16px; -webkit-mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent); mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent); }
.hp-cl__row { display: flex; gap: 16px; width: max-content; animation: hp-marquee 50s linear infinite; }
.hp-cl__row--rev { animation-direction: reverse; animation-duration: 56s; }
.hp-cl__rows:hover .hp-cl__row { animation-play-state: paused; }
.hp-cl__tile { flex: 0 0 auto; display: grid; place-items: center; width: clamp(180px, 16vw, 240px); aspect-ratio: 16 / 9; padding: 12px 16px; border-radius: 22px; background: #111111; border: 1px solid rgba(255,255,255,.08); transition: border-color .4s ease, background .4s ease, transform .5s var(--hp-ease); }
.hp-cl__tile:hover { background: #17171C; border-color: rgba(165,180,252,.45); transform: translateY(-4px); }
.hp-cl__tile img { width: auto; height: auto; max-width: 92%; max-height: 82%; object-fit: contain; }

/* ===================================================================
   8. FAQ — 2-column Accordion (5 left, 5 right)
   =================================================================== */
.hp-fq__head { display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: clamp(40px, 5vw, 64px); }
.hp-fq__head .hp-h2 { max-width: none; color: var(--hp-ink); }
.hp-fq__head .hp-lede { margin-top: 18px; text-align: center; color: var(--hp-muted); }
.hp-fq__grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px 28px; align-items: start; }
.hp-fq__col { display: flex; flex-direction: column; gap: 16px; }
.hp-fq__item { background: #FFFFFF; border: 1px solid var(--hp-line); border-radius: 18px; overflow: hidden; box-shadow: 0 4px 14px -6px rgba(11,20,55,0.05); transition: border-color .25s ease, box-shadow .25s ease; }
.hp-fq__item:hover { border-color: #C7D2FE; box-shadow: 0 8px 20px -6px rgba(61,90,254,0.12); }
.hp-fq__item.is-open { border-color: var(--hp-accent); box-shadow: 0 10px 26px -6px rgba(61,90,254,0.16); }
.hp-fq__trigger { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 20px 22px; background: transparent; border: none; cursor: pointer; text-align: left; font-family: var(--hp-head); font-size: clamp(16px, 1.15vw, 17.5px); font-weight: 600; color: var(--hp-ink); line-height: 1.4; letter-spacing: -.01em; transition: color .2s ease; }
.hp-fq__trigger:hover { color: var(--hp-accent); }
.hp-fq__item.is-open .hp-fq__trigger { color: var(--hp-accent); }
.hp-fq__icon { display: grid; place-items: center; width: 34px; height: 34px; border-radius: 50%; border: 1px solid var(--hp-line); background: var(--hp-soft); color: var(--hp-ink); flex-shrink: 0; transition: transform .35s cubic-bezier(0.16, 1, 0.3, 1), background .25s ease, border-color .25s ease, color .25s ease; }
.hp-fq__icon svg { width: 16px; height: 16px; stroke: currentColor; }
.hp-fq__item.is-open .hp-fq__icon { transform: rotate(45deg); background: var(--hp-grad); border-color: transparent; color: #FFFFFF; }
.hp-fq__ans { display: grid; grid-template-rows: 0fr; transition: grid-template-rows 0.35s cubic-bezier(0.16, 1, 0.3, 1); }
.hp-fq__item.is-open .hp-fq__ans { grid-template-rows: 1fr; }
.hp-fq__ans-in { min-height: 0; overflow: hidden; opacity: 0; transform: translateY(-6px); transition: opacity 0.25s ease, transform 0.35s cubic-bezier(0.16, 1, 0.3, 1); }
.hp-fq__item.is-open .hp-fq__ans-in { opacity: 1; transform: translateY(0); transition: opacity 0.3s ease 0.08s, transform 0.35s cubic-bezier(0.16, 1, 0.3, 1); }
.hp-fq__ans-in p { font-size: 15px; line-height: 1.7; color: #475569; margin: 0; padding: 12px 22px 22px; border-top: 1px solid #F1F5F9; }
.hp-fq__aside { display: flex; justify-content: center; margin-top: 36px; }

/* ===================================================================
   RESPONSIVE
   =================================================================== */
@media (max-width: 1100px) {
}
@media (max-width: 1024px) {
  .hp-wrap { padding: 0 28px; }
  .hp-ab2__grid { grid-template-columns: minmax(0, 1fr); }
  .hp-tx__head, .hp-st__head { grid-template-columns: minmax(0, 1fr); }
}
@media (max-width: 900px) {
  .hp-fq__grid { grid-template-columns: minmax(0, 1fr); gap: 14px; }
}
@media (max-width: 767px) {
  .hp-wrap { padding: 0 20px; }
  .hp-sec { padding: 72px 0; }
  .hp-h2 { font-size: clamp(32px, 9vw, 42px); }

  .hp-wk__card { --wk-w: 76vw; border-radius: 24px; }
  .hp-wk__viewport { --wk-w: 76vw; height: calc(76vw * 655 / 572 + 30px); }
  .hp-wk__bar { grid-template-columns: auto 1fr; }
  .hp-wk__dots { display: none; }
  .hp-round { width: 48px; height: 48px; }





  .hp-cl__tile { width: 150px; border-radius: 14px; padding: 8px 10px; }
  .hp-cl__rows { gap: 12px; }
  .hp-cl__row { gap: 12px; }


  .hp-ab2__list li { padding: 18px; gap: 14px; }
  .hp-ab2__list li:hover { transform: none; }
  .hp-ab2__stats { gap: 8px; }
  .hp-ab2__stat { padding: 16px 12px; align-items: center; text-align: center; }
  .hp-ab2__stat .v { font-size: 28px; }
  .hp-ab2__stat .l { font-size: 12px; }
  .ts-drawer__body { padding: 22px 20px 32px; }
  .ts-drawer__title { font-size: 24px; }
}
@media (prefers-reduced-motion: reduce) {
  .hp *, .hp *::before, .hp *::after { animation: none !important; transition: none !important; }
  .hp-js .hp-rv { opacity: 1; transform: none; }
}


/* ===================================================================
   SERVICES — dark navy theme matching "Who We Are"
   =================================================================== */
.hp-sg {
  background: var(--hp-navy);
  color: #FFFFFF;
  overflow: hidden;
}
.hp-sg::before {
  content: "";
  position: absolute;
  inset: 0;
  z-index: -1;
  pointer-events: none;
  background:
    radial-gradient(circle at 8% 0%, rgba(109, 91, 255, .38), transparent 38%),
    radial-gradient(circle at 96% 100%, rgba(14, 165, 233, .24), transparent 42%),
    radial-gradient(rgba(255, 255, 255, .06) 1px, transparent 1.3px) 0 0 / 26px 26px;
}
.hp-sg .hp-tag {
  background: rgba(255, 255, 255, .07);
  border-color: rgba(255, 255, 255, .16);
  color: #C7D2FE;
}
.hp-sg .hp-h2 {
  color: #FFFFFF;
}
.hp-sg__head {
  display: grid;
  grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.9fr);
  gap: 32px 56px;
  align-items: end;
  justify-content: space-between;
  margin-bottom: clamp(36px, 4vw, 56px);
}
.hp-sg__head > div:last-child {
  display: flex;
  justify-content: flex-end;
  width: 100%;
}
.hp-sg__head .hp-sg__lede {
  margin: 0;
  max-width: 580px;
  text-align: left;
  color: var(--hp-muted);
  font-size: clamp(15.5px, 1.15vw, 17.5px);
  line-height: 1.65;
}
@media (max-width: 900px) {
  .hp-sg__head {
    grid-template-columns: minmax(0, 1fr);
    gap: 16px;
  }
  .hp-sg__head > div:last-child {
    justify-content: flex-start;
  }
  .hp-sg__head .hp-sg__lede {
    text-align: left;
    max-width: 100%;
  }
  .hp-sg-br {
    display: none;
  }
}
.hp-sg__grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}
.hp-sg__card {
  position: relative;
  display: flex;
  flex-direction: column;
  gap: 10px;
  padding: 28px 28px 26px;
  border-radius: 20px;
  background: rgba(30, 58, 138, 0.22);
  border: 1px solid rgba(96, 165, 250, 0.22);
  color: #FFFFFF;
  transition: transform .45s var(--hp-ease), background .35s ease, border-color .35s ease, box-shadow .45s ease;
}
.hp-sg__card::after {
  content: "";
  position: absolute;
  left: 28px;
  right: 28px;
  top: 0;
  height: 2px;
  border-radius: 0 0 2px 2px;
  background: var(--hp-grad);
  transform: scaleX(0);
  transition: transform .5s var(--hp-ease);
}
.hp-sg__card:hover {
  color: #FFFFFF;
  transform: translateY(-4px);
  background: rgba(37, 99, 235, 0.2);
  border-color: rgba(147, 197, 253, 0.5);
  box-shadow: 0 26px 50px -24px rgba(14, 165, 233, .35);
}
.hp-sg__card:hover::after {
  transform: scaleX(1);
}

/* Even cards: vibrant royal blue card styling */
.hp-sg__card:nth-child(even) {
  background: linear-gradient(145deg, #1D4ED8 0%, #2563EB 55%, #3B82F6 100%);
  border: 1px solid rgba(191, 219, 254, 0.45);
  box-shadow: 0 16px 36px -10px rgba(37, 99, 235, 0.45);
}
.hp-sg__card:nth-child(even)::after {
  background: #FFFFFF;
}
.hp-sg__card:nth-child(even):hover {
  background: linear-gradient(145deg, #1E40AF 0%, #1D4ED8 55%, #2563EB 100%);
  border-color: rgba(255, 255, 255, 0.7);
  box-shadow: 0 24px 50px -10px rgba(37, 99, 235, 0.65);
  transform: translateY(-4px);
}
.hp-sg__card:nth-child(even) h3 {
  color: #FFFFFF;
}
.hp-sg__card:nth-child(even) p {
  color: rgba(255, 255, 255, 0.9);
}
.hp-sg__card:nth-child(even) .hp-sg__ic {
  background: rgba(255, 255, 255, 0.22);
  border-color: rgba(255, 255, 255, 0.38);
  color: #FFFFFF;
}
.hp-sg__card:nth-child(even):hover .hp-sg__ic {
  background: #FFFFFF;
  color: #1D4ED8;
  border-color: #FFFFFF;
}
.hp-sg__card:nth-child(even) .hp-sg__go {
  color: #FFFFFF;
}

.hp-sg__ic {
  display: grid;
  place-items: center;
  width: 46px;
  height: 46px;
  border-radius: 14px;
  background: rgba(61, 90, 254, .18);
  border: 1px solid rgba(165, 180, 252, .22);
  color: #A5B4FC;
  margin-bottom: 8px;
  transition: background .3s ease, color .3s ease, border-color .3s ease;
}
.hp-sg__ic svg {
  width: 22px;
  height: 22px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
}
.hp-sg__card:hover .hp-sg__ic {
  background: var(--hp-grad);
  border-color: transparent;
  color: #FFFFFF;
}
.hp-sg__card h3 {
  font-family: var(--hp-head);
  font-size: 18px;
  font-weight: 700;
  letter-spacing: -.015em;
  line-height: 1.3;
  color: #FFFFFF;
}
.hp-sg__card p {
  font-size: 14.5px;
  line-height: 1.65;
  color: rgba(255, 255, 255, .64);
}
.hp-sg__go {
  margin-top: auto;
  padding-top: 8px;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 14px;
  font-weight: 600;
  color: #7DD3FC;
  transition: color .3s ease;
}
.hp-sg__card:hover .hp-sg__go {
  color: #FFFFFF;
}
.hp-sg__go svg {
  width: 15px;
  height: 15px;
  transition: transform .35s var(--hp-ease);
}
.hp-sg__card:hover .hp-sg__go svg {
  transform: translateX(4px);
}

@media (max-width: 1024px) {
  .hp-sg__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 640px) {
  .hp-sg__grid { grid-template-columns: minmax(0, 1fr); gap: 10px; }
  .hp-sg__card {
    display: grid;
    grid-template-columns: 44px minmax(0, 1fr);
    column-gap: 14px;
    row-gap: 4px;
    padding: 18px;
    border-radius: 16px;
  }
  .hp-sg__card:hover { transform: none; }
  .hp-sg__ic { grid-row: span 3; width: 44px; height: 44px; margin: 0; }
  .hp-sg__card h3 { font-size: 16.5px; }
  .hp-sg__card p { font-size: 13.5px; }
  .hp-sg__go { padding-top: 4px; font-size: 13.5px; }
}

/* ===================================================================
   5. CASE STUDIES (horizontal scroll)
   =================================================================== */
.hp-cs { overflow: hidden; padding-top: 48px; padding-bottom: 64px; }
.hp-cs__pin { position: relative; }
.hp-cs__head { display: flex; align-items: flex-end; justify-content: space-between; gap: 32px; margin-bottom: 32px; }
.hp-cs__progress { flex: 0 0 auto; display: flex; align-items: center; gap: 14px; font-family: var(--hp-mono); font-size: 12px; color: var(--hp-muted); }
.hp-cs__progress i { position: relative; display: block; width: 160px; height: 3px; border-radius: 3px; background: var(--hp-line); overflow: hidden; }
.hp-cs__progress i b { position: absolute; inset: 0; background: var(--hp-grad); transform-origin: left; transform: scaleX(0); }
.hp-cs__track { display: flex; gap: 24px; width: max-content; padding: 12px 32px 28px max(32px, calc((100vw - 1450px) / 2 + 32px)); will-change: transform; }
.hp-cs__card {
  position: relative; flex: 0 0 auto; width: clamp(280px, 27vw, 400px); display: flex; flex-direction: column;
  border-radius: 28px; overflow: hidden; background: #FFFFFF; border: 1px solid var(--hp-line); color: var(--hp-ink);
  transition: transform .5s var(--hp-ease), box-shadow .5s ease, border-color .4s ease;
}
.hp-cs__card:hover { transform: translateY(-8px); border-color: transparent; box-shadow: 0 44px 80px -44px rgba(30, 41, 110, .6); }
.hp-cs__media { position: relative; aspect-ratio: 16 / 10; overflow: hidden; background: var(--hp-soft); }
.hp-cs__media img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.1s var(--hp-ease); }
.hp-cs__card:hover .hp-cs__media img { transform: scale(1.07); }
.hp-cs__media::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 55%, rgba(11,19,36,.55)); opacity: 0; transition: opacity .5s ease; }
.hp-cs__card:hover .hp-cs__media::after { opacity: 1; }
.hp-cs__go { position: absolute; z-index: 2; right: 18px; top: 18px; display: grid; place-items: center; width: 46px; height: 46px; border-radius: 50%; background: #FFFFFF; color: var(--hp-ink); transform: scale(.4) rotate(-45deg); opacity: 0; transition: transform .5s var(--hp-ease), opacity .4s ease; }
.hp-cs__go svg { width: 18px; height: 18px; }
.hp-cs__card:hover .hp-cs__go { transform: none; opacity: 1; }
.hp-cs__body { padding: 24px 26px 28px; }
.hp-cs__n { font-family: var(--hp-mono); font-size: 11.5px; letter-spacing: .12em; color: var(--hp-accent); margin-bottom: 10px; }
.hp-cs__name { font-size: 23px; font-weight: 600; letter-spacing: -.025em; line-height: 1.2; margin-bottom: 8px; color: var(--hp-ink); }
.hp-cs__role { font-size: 15px; line-height: 1.6; color: var(--hp-muted); }
.hp-cs__card--more { justify-content: space-between; padding: 32px; background: var(--hp-navy); border: 0; color: #FFFFFF; min-height: 100%; isolation: isolate; }
.hp-cs__card--more::before { content: ""; position: absolute; inset: 0; z-index: -1; background: radial-gradient(circle at 0% 0%, rgba(109,91,255,.6), transparent 50%), radial-gradient(circle at 100% 100%, rgba(14,165,233,.45), transparent 50%), radial-gradient(rgba(255,255,255,.08) 1px, transparent 1.3px) 0 0 / 22px 22px; }
.hp-cs__more-l { font-family: var(--hp-mono); font-size: 12px; letter-spacing: .14em; text-transform: uppercase; color: #A5B4FC; }
.hp-cs__more-t { font-size: clamp(32px, 3vw, 44px); font-weight: 700; line-height: 1.05; letter-spacing: -.035em; color: #FFFFFF; }
.hp-cs__more-a { display: grid; place-items: center; width: 64px; height: 64px; border-radius: 50%; background: #FFFFFF; color: var(--hp-navy); transition: transform .5s var(--hp-ease); }
.hp-cs__more-a svg { width: 24px; height: 24px; stroke: currentColor; }
.hp-cs__card--more:hover .hp-cs__more-a { transform: rotate(-45deg) scale(1.08); }
.hp-cs__all { display: flex; justify-content: center; margin-top: 48px; }


/* INSIGHTS — as before, shorter cards */
/* ===================================================================
   9. INSIGHTS
   =================================================================== */
.hp-in__head { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; margin-bottom: 44px; }
.hp-in__grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 32px; }
.hp-in__card { display: flex; flex-direction: column; text-decoration: none; color: var(--hp-ink); transition: transform .4s var(--hp-ease); background: transparent; border: none; border-radius: 0; box-shadow: none; }
.hp-in__card:hover { transform: translateY(-4px); color: var(--hp-ink); }
.hp-in__img { position: relative; aspect-ratio: 16 / 10; border-radius: 12px; overflow: hidden; background: var(--hp-soft); }
.hp-in__img img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .6s var(--hp-ease); }
.hp-in__card:hover .hp-in__img img { transform: scale(1.04); }
.hp-in__body { display: flex; flex-direction: column; padding: 14px 0 0; }
.hp-in__meta { display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 13.5px; line-height: 1.4; color: #64748B; margin-bottom: 10px; font-weight: 500; }
.hp-in__meta-left { display: inline-flex; align-items: center; gap: 4px; }
.hp-in__meta-date { color: #64748B; white-space: nowrap; }
.hp-in__title { font-family: var(--hp-head); font-size: clamp(18px, 1.4vw, 21px); font-weight: 450; line-height: 1.35; letter-spacing: -.02em; color: var(--hp-ink); margin: 0; transition: color .25s ease; }
.hp-in__card:hover .hp-in__title { color: var(--hp-accent); }

@keyframes hp-marquee { to { transform: translateX(-50%); } }


@media (max-width: 1024px) {
  .hp-in__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .hp-in__grid > :nth-child(3) { display: none; }
}
@media (max-width: 900px) {
  /* services: stacked accordion */
}
@media (max-width: 1024px) {
  .hp-cs__progress { display: none; }
  .hp-cs__viewport { overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; }
  .hp-cs__viewport::-webkit-scrollbar { display: none; }
  .hp-cs__track { padding: 6px 28px 18px; gap: 18px; }
  .hp-cs__card { width: 42vw; scroll-snap-align: start; scroll-margin-left: 28px; }
}
@media (max-width: 767px) {
  .hp-cs__head { flex-direction: column; align-items: flex-start; margin-bottom: 28px; }
  .hp-cs__track { padding: 6px 20px 18px; gap: 14px; }
  .hp-cs__card { width: 80vw; scroll-margin-left: 20px; border-radius: 22px; }
  .hp-cs__card:hover { transform: none; }
  .hp-cs__all { margin-top: 28px; }
  .hp-in__head { flex-direction: column; align-items: flex-start; margin-bottom: 28px; }
  .hp-in__grid { display: flex; gap: 14px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; margin: 0 -20px; padding: 6px 20px 18px; scroll-padding: 0 20px; }
  .hp-in__grid::-webkit-scrollbar { display: none; }
  .hp-in__grid > * { flex: 0 0 82%; scroll-snap-align: start; }
  .hp-in__grid > :nth-child(3) { display: flex; }
  .hp-in__card:hover { transform: none; }
}
@media (prefers-reduced-motion: reduce) {
}


/* ---------- dragging (mouse) ---------- */
.hp-drag { cursor: grab; }
.hp-drag.is-drag { cursor: grabbing; scroll-snap-type: none !important; scroll-behavior: auto !important; }
.hp-drag.is-drag a, .hp-drag.is-drag img { pointer-events: none; }
.hp-cs__track img, .hp-cl__tile img, .hp-in__card img { -webkit-user-drag: none; user-select: none; }
.hp-cl__rows { touch-action: pan-y; cursor: grab; }
.hp-cl__rows.is-drag { cursor: grabbing; }
.hp-cl__row { animation: none !important; will-change: transform; }

/* ---------- tablet: insights show all three as a swipe row ---------- */
@media (min-width: 768px) and (max-width: 1024px) {
  .hp-in__grid { display: flex; gap: 18px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; margin: 0 -28px; padding: 6px 28px 18px; scroll-padding: 0 28px; }
  .hp-in__grid::-webkit-scrollbar { display: none; }
  .hp-in__grid > * { flex: 0 0 44%; scroll-snap-align: start; }
  .hp-in__grid > :nth-child(3) { display: flex; }
}

/* ---------- hero fixes for tablet and phone ---------- */
@media (min-width: 641px) and (max-width: 1080px) {
  .dbh-card-pos--a { left: 0; }
  .dbh-card-pos--b { right: 0; }
}
.hp-hcards { display: none; }
@media (max-width: 640px) {
  .dbh-stage { height: min(360px, 92vw); }
  .hp-hcards { display: flex; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; margin: -8px -16px 0; padding: 4px 16px 18px; scroll-padding: 0 16px; position: relative; z-index: 3; }
  .hp-hcards::-webkit-scrollbar { display: none; }
  .hp-hcards .dbh-card-pos { position: static; display: block !important; flex: 0 0 80%; scroll-snap-align: start; }
  .hp-hcards .dbh-card { width: auto !important; height: 100%; animation: none; }
}

/* ---------- hero slider on tablets: both slides share one layout, sized to fit the screen ---------- */
@media (min-width: 641px) and (max-width: 1240px) {
  .dbh-hero .dbh-slide { align-items: stretch; }
  .dbh-hero .dbh-wrap { display: flex; padding: 28px 32px 12px; }
  .dbh-hero .dbh-grid { width: 100%; }
  .dbh-hero .dbh-copy { padding: 0; }
  .dbh-hero .dbh-title { text-wrap: balance; }
  .dbh-hero .dbh-btn { font-size: 15px; padding: 14px 20px; min-height: 48px; }
  .dbh-hero .dbh-features { margin-top: 0; padding-top: 16px; gap: 8px 18px; }
  .dbh-hero .dbh-card-pos--a .dbh-card { transform-origin: 0 0; }
  .dbh-hero .dbh-card-pos--b .dbh-card { transform-origin: 100% 0; }
  .dbh-hero .dbh-card-pos--c .dbh-card { transform-origin: 0 100%; }
  .dbh-hero .dbh-build .dbh-card-pos--b .dbh-card { transform-origin: 100% 100%; }
  .dbh-hero .dbh-ecg, .dbh-hero .dbh-ecg svg { height: 56px; }
}
/* portrait: centred text, graphic below */
@media (min-width: 641px) and (max-width: 899px), (min-width: 900px) and (max-width: 1100px) and (orientation: portrait) {
  .dbh-hero .dbh-grid { grid-template-columns: minmax(0, 1fr); grid-template-rows: auto 1fr; gap: 20px; align-items: end; }
  .dbh-hero .dbh-copy { align-items: center; align-self: start; text-align: center; gap: 18px; }
  .dbh-hero .dbh-title, .dbh-hero .dbh-copy h2.dbh-title { font-size: clamp(38px, 5.7vw, 58px); line-height: 1.05; max-width: 820px; }
  .dbh-hero .dbh-sub { font-size: 17px; line-height: 1.55; max-width: 620px; }
  .dbh-hero .dbh-ctas { align-items: center; gap: 12px; }
  .dbh-hero .dbh-btns, .dbh-hero .dbh-features { justify-content: center; }
  .dbh-hero .dbh-stage { height: clamp(400px, 52vw, 580px); }
  .dbh-hero .dbh-card { scale: .84; }
  .dbh-hero .dbh-card-pos--a { top: 2%; left: 0; }
  .dbh-hero .dbh-card-pos--b { right: 0; }
  .dbh-hero .dbh-card-pos--c { left: 0; bottom: 3%; }
}
/* landscape: text and graphic side by side */
@media (min-width: 900px) and (max-width: 1240px) and (orientation: landscape), (min-width: 1101px) and (max-width: 1240px) {
  .dbh-hero .dbh-grid { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 20px; align-items: center; }
  .dbh-hero .dbh-copy { align-self: start; gap: 18px; padding-top: 12px; }
  .dbh-hero .dbh-title, .dbh-hero .dbh-copy h2.dbh-title { font-size: clamp(38px, 4.1vw, 50px); line-height: 1.04; }
  .dbh-hero .dbh-sub { font-size: 16.5px; line-height: 1.55; }
  .dbh-hero .dbh-stage { height: clamp(480px, 47vw, 560px); }
  .dbh-hero .dbh-card { scale: .78; }
  .dbh-hero .dbh-legend { bottom: 0; right: 0; gap: 10px; font-size: 10px; }
  .dbh-hero .dbh-card-pos--a { top: 0; left: 0; }
  .dbh-hero .dbh-card-pos--b { right: 0; }
  .dbh-hero .dbh-card-pos--c { left: 0; bottom: 4%; }
}
</style>

<style>
    :root {
      --ts-bg: #F5F7FB;
      --ts-navy: #0B1437;
      --ts-navy-deep: #0B1538;
      --ts-blue-1: #2563EB;
      --ts-blue-2: #4F46FF;
      --ts-badge-bg: #EEF4FF;
      --ts-body: #667085;
      --ts-border: rgba(11, 20, 55, 0.08);
      --ts-purple: #7C6FFF;
      --ts-purple-soft: rgba(124, 111, 255, 0.16);
      --ts-mint: #34D399;
      --ts-mint-soft: rgba(52, 211, 153, 0.16);
      --ts-gold: #F5B301;
      --ts-display: 'Inter', sans-serif;
      --ts-script: 'Sora', cursive;
      --ts-body-font: var(--font-body);
      --ts-label: 'Poppins', sans-serif;
      --ts-ease: cubic-bezier(.16,.84,.44,1);
    }
    .testimonials-section {
      position: relative;
      isolation: isolate;
      overflow: hidden;
      background: var(--ts-bg);
      padding: 120px 0;
      color: var(--ts-navy);
      font-family: var(--ts-body-font);
    }
 
    .ts-wrap {
      position: relative;
      z-index: 2;
      max-width: 1450px;
      margin: 0 auto;
      padding: 0 24px;
    }
 
    /* ---------------- Background decoration ---------------- */
    .ts-bg { position: absolute; inset: 0; z-index: 1; pointer-events: none; }
 
    .ts-bg__rings {
      position: absolute; width: 420px; height: 420px; border-radius: 50%;
      border: 1px solid rgba(11,20,55,0.05);
    }
    .ts-bg__rings::before { content:''; position:absolute; inset: 46px; border-radius:50%; border:1px solid rgba(11,20,55,0.05); }
    .ts-bg__rings::after  { content:''; position:absolute; inset: 92px; border-radius:50%; border:1px solid rgba(11,20,55,0.05); }
    .ts-bg__rings--tr { top: -140px; right: -140px; }
    .ts-bg__rings--br { bottom: -180px; right: -60px; opacity: .7; }
 
    .ts-bg__dotgrid {
      position: absolute; display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px;
    }
    .ts-bg__dotgrid span { width: 3px; height: 3px; border-radius: 50%; background: rgba(37,99,235,0.35); }
    .ts-bg__dotgrid--tl { top: 8%; left: 4%; }
    .ts-bg__dotgrid--br { bottom: 10%; right: 6%; }
 
    .ts-bg__wave {
      position: absolute; top: 42%; left: -5%; width: 220px; opacity: .5;
    }
 
    .ts-bg__curve {
      position: absolute; bottom: 6%; left: 2%; width: 180px; opacity: .6;
    }
 
    /* ---------------- Header ---------------- */
    .ts-header {
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto;
      align-items: center;
      column-gap: 48px;
      text-align: left;
      margin-bottom: 28px;
    }

    /* Google reviews link, right side of the heading */
    .ts-google {
      display: inline-flex; align-items: center; gap: 14px;
      padding: 14px 22px 14px 14px; margin-bottom: 52px;
      background: #fff; border: 1px solid #E4E7EC; border-radius: 16px;
      box-shadow: 0 10px 24px -14px rgba(11,20,55,0.18);
      text-decoration: none !important; color: var(--ts-navy);
      transition: transform .3s var(--ts-ease), box-shadow .3s var(--ts-ease), border-color .3s ease;
    }
    .ts-google:hover { transform: translateY(-3px); border-color: #c9d7fb; box-shadow: 0 16px 32px -14px rgba(37,99,235,0.3); }
    .ts-google__icon {
      width: 48px; height: 48px; border-radius: 12px; background: #F4F6FB;
      display: grid; place-items: center; flex-shrink: 0;
    }
    .ts-google__icon svg { width: 26px; height: 26px; }
    .ts-google__text { display: flex; flex-direction: column; gap: 2px; line-height: 1.25; }
    .ts-google__text b { font-family: var(--ts-display); font-size: 16px; font-weight: 700; color: var(--ts-navy); }
    .ts-google__text span { display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; font-weight: 500; color: #2563EB; }
    .ts-google__text span svg { width: 13px; height: 13px; transition: transform .2s ease; }
    .ts-google:hover .ts-google__text span svg { transform: translate(2px, -2px); }
 
    .ts-badge {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 9px 18px 9px 14px; border-radius: 999px;
      background: var(--ts-badge-bg);
      font-family: var(--ts-label); font-weight: 600; font-size: 12px;
      letter-spacing: .16em; text-transform: uppercase; color: var(--ts-blue-1);
      margin-bottom: 28px;
    }
    .ts-badge svg { width: 15px; height: 15px; flex-shrink: 0; }
 
    .ts-heading {
      font-family: var(--ts-display); font-weight: 700;
      font-size: clamp(38px, 5.2vw, 72px); line-height: 1.08; letter-spacing: -0.01em;
      color: var(--ts-navy); margin-bottom: 22px;
    }
    .ts-heading__script {
      font-family: var(--ts-script); font-style: italic; font-weight: 700;
      background: linear-gradient(120deg, var(--ts-blue-1) 0%, var(--ts-blue-2) 100%);
      -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;
      margin-left: 14px;
      /* italic letters lean past their box; without this room the gradient cuts off the end of "y" */
      padding: 0 .16em .08em 0;
      margin-right: -.16em;
      -webkit-box-decoration-break: clone; box-decoration-break: clone;
    }
 
    .ts-subtitle {
      max-width: 650px; margin: 0 0 32px; color: var(--ts-body);
      font-size: 17px; line-height: 1.8;
    }
 
    .ts-pagination { display: flex; align-items: center; justify-content: flex-start; gap: 8px; margin-bottom: 52px; }
    .ts-pagination span { display: block; height: 4px; width: 20px; border-radius: 999px; background: #E4E7EC; transition: all .3s var(--ts-ease); }
    .ts-pagination span.active { width: 34px; background: var(--ts-blue-1); }
 
    /* ---------------- Cards ---------------- */
.ts-cards-viewport {
  overflow: hidden;
  /* clip only left/right (the slider); top and bottom stay open so the
     card shadows and the hover lift are no longer cut off */
  overflow: clip visible;
  padding: 10px 0 24px;
  margin: -10px 0 40px;
  background: transparent;
}
.ts-cards {
  display: flex;
  gap: 32px;
  transition: transform .5s var(--ts-ease);
  background: transparent;
}
.ts-card {
  flex: 0 0 calc((100% - 64px) / 3);
  background: #fff;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 10px 24px -10px rgba(11,20,55,0.15);
  cursor: pointer;
  display: flex;
  flex-direction: column;
  transition: transform .4s var(--ts-ease), box-shadow .4s var(--ts-ease);
}
.ts-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 16px 32px -10px rgba(11,20,55,0.2);
}
@media (max-width: 1024px) {
  .ts-cards { gap: 20px; }
  .ts-card { flex: 0 0 calc((100% - 20px) / 2); }
}
@media (max-width: 640px) {
  .ts-card { flex: 0 0 100%; }
}
.ts-cards-viewport { touch-action: pan-y; cursor: grab; }
.ts-cards-viewport.is-drag { cursor: grabbing; }
.ts-cards-viewport.is-drag .ts-card { pointer-events: none; }
@media (max-width: 900px) {
  .ts-header { grid-template-columns: minmax(0, 1fr); }
  .ts-google { justify-self: start; margin: -28px 0 40px; }
}
@media (max-width: 480px) {
  .ts-heading__script { margin-left: 10px; }
  .ts-google { width: 100%; padding: 12px 16px 12px 12px; }
}

.ts-card__media {
  position: relative;
  aspect-ratio: 4 / 3;
  overflow: hidden;
  background: #0b1437;
}
.ts-card__media video {
  width: 100%; height: 100%;
  object-fit: cover;
  display: block;
  transition: transform .5s var(--ts-ease);
}

.ts-card:hover .ts-card__media video { transform: scale(1.05); }

.ts-card__media img {
  width: 100%; height: 100%;
  object-fit: cover;
  display: block;
  transition: transform .5s var(--ts-ease);
}
.ts-card:hover .ts-card__media img { transform: scale(1.05); }

.ts-card__play {
  position: absolute; left: 18px; bottom: 18px;
  width: 44px; height: 44px; border-radius: 50%;
  background: rgba(255,255,255,0.92);
  display: flex; align-items: center; justify-content: center;
  box-shadow: 0 6px 18px rgba(0,0,0,0.25);
}
.ts-card__play svg { width: 16px; height: 16px; fill: var(--ts-navy); margin-left: 2px; }

.ts-card__body { padding: 26px 28px 26px; display: flex; flex-direction: column; flex: 1; }

/* "Read Story" link at the foot of each card */
.ts-card__cta {
  display: inline-flex;
  align-self: flex-start;
  align-items: center;
  gap: 8px;
  margin-top: auto;
  padding-top: 16px;
  border-top: 1px solid rgba(11, 20, 55, 0.08);
  font-size: 14px;
  font-weight: 600;
  color: var(--ts-navy);
  transition: gap .25s ease, color .25s ease;
}
.ts-card__desc + .ts-card__cta { margin-top: 20px; }
.ts-card__cta svg { width: 15px; height: 15px; stroke: currentColor; transition: transform .25s ease; }
.ts-card:hover .ts-card__cta { color: #2563EB; gap: 12px; }

.ts-card__tag {
  display: block;
  font-family: var(--ts-label);
  font-size: 12px; font-weight: 700; letter-spacing: .08em;
  text-transform: uppercase;
  color: var(--ts-blue-1);
  margin-bottom: 12px;
}

.ts-card__name {
  font-family: var(--ts-display);
  font-size: 20px; font-weight: 300;
  color: var(--ts-navy);
  margin-bottom: 4px;
}

.ts-card__role {
  font-size: 14px;
  font-weight: 500;
  color: #2563EB;
  margin-bottom: 14px;
}

.ts-card__desc {
  font-size: 14.5px;
  line-height: 1.7;
  color: var(--ts-body);
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
}
    .ts-card--center .ts-card__role { color: rgba(255,255,255,0.55); }
 
   
 
    /* ---------------- View all link ---------------- */
    .ts-nav { display: flex; align-items: center; justify-content: center; }
    .ts-nav__viewall {
      display: inline-flex; align-items: center; gap: 10px;
      padding: 14px 32px;
      background: var(--ts-blue-1);
      color: #fff;
      border-radius: 999px;
      font-family: 'Inter', sans-serif;
      font-size: 15px; font-weight: 600;
      text-decoration: none;
      letter-spacing: 0.01em;
      box-shadow: 0 8px 24px rgba(37,99,235,0.28);
      transition: background .25s var(--ts-ease), transform .25s var(--ts-ease), box-shadow .25s var(--ts-ease);
    }
    .ts-nav__viewall svg { width: 17px; height: 17px; flex-shrink: 0; transition: transform .25s var(--ts-ease); }
    .ts-nav__viewall:hover {
      background: var(--ts-blue-2);
      transform: translateY(-3px);
      box-shadow: 0 14px 32px rgba(37,99,235,0.38);
    }
    .ts-nav__viewall:hover svg { transform: translateX(4px); }
 
    .ts-reveal { opacity: 0; transform: translateY(30px); }

    /* ================= TESTIMONIAL DRAWER (SLIDER) ================= */
    body.ts-lock { overflow: hidden; }

    .ts-overlay {
      position: fixed;
      inset: 0;
      background: rgba(11, 20, 55, 0.45);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease;
      z-index: 1200;
    }
    .ts-overlay.is-open { opacity: 1; pointer-events: auto; }
.ts-drawer {
  position: fixed;
  top: 0; right: 0;
  height: 100%;
  width: 50%;
  background: #fff;
  z-index: 1201;
  transform: translateX(100%);
  transition: transform 0.35s cubic-bezier(.4,0,.2,1);
  box-shadow: -20px 0 60px rgba(11, 20, 55, 0.18);
  display: flex;
  flex-direction: column;
}
.ts-drawer.is-open { transform: translateX(0); }

.ts-drawer__scroll {
  flex: 1 1 auto;
  min-height: 0;
  overflow-y: auto;
  background: #ffffff;
}

.ts-drawer__topbar {
  position: sticky;
  top: 0;
  z-index: 6;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 14px var(--ts-drawer-pad, 40px);
  background: rgba(255,255,255,0.9);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid rgba(11, 20, 55, 0.08);
}

.ts-drawer__close {
  width: 38px; height: 38px;
  flex-shrink: 0;
  margin-left: auto;
  border-radius: 50%;
  background: #ffffff;
  border: 1px solid rgba(11, 20, 55, 0.1);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background 0.3s ease, border-color 0.3s ease, transform 0.3s ease;
}
.ts-drawer__close svg { width: 17px; height: 17px; stroke: var(--ts-navy); }
.ts-drawer__close:hover {
  background: #f4f5fa;
  border-color: var(--ts-blue-2);
  transform: scale(1.05);
}
.ts-drawer__close:hover svg { stroke: var(--ts-blue-2); }

.ts-drawer__progress {
  position: sticky;
  top: 66px;
  z-index: 6;
  height: 3px;
  width: 100%;
  background: rgba(11, 20, 55, 0.04);
}
.ts-drawer__progress-bar {
  height: 100%;
  width: 0%;
  background: var(--ts-blue-2);
  transition: width 0.1s linear;
  box-shadow: 0 0 8px rgba(61, 90, 254, 0.5);
}

/* Hero media now sits inline at the top of the scroll column,
   like the case-study drawer, instead of a fixed left panel */
.ts-drawer__hero {
  width: 100%;
  aspect-ratio: 16 / 10;
  background: #09090e;
  overflow: hidden;
  position: relative;
}
.ts-drawer__hero video,
.ts-drawer__hero img,
.ts-drawer__hero iframe {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center top;
  display: block;
  border: 0;
}

.ts-drawer__body {
  padding: 32px var(--ts-drawer-pad, 40px) 40px;
}

.ts-drawer__footer {
  flex: 0 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 18px var(--ts-drawer-pad, 40px);
  background: #ffffff;
  border-top: 1px solid rgba(11, 20, 55, 0.08);
}
.ts-drawer__tag {
  display: inline-block;
  font-size: 13px;
  font-weight: 700;
  color: var(--ts-blue-2);
  margin-bottom: 12px;
  font-family: 'Inter', sans-serif !important;
}
.ts-drawer__title {
  font-size: clamp(24px, 3vw, 32px);
  font-weight: 500;
  letter-spacing: -0.02em;
  line-height: 1.15;
  margin: 0 0 4px;
  color: var(--ts-navy);
  font-family: 'Inter', sans-serif !important;
}
.ts-drawer__subtitle {
  font-size: 15px;
  font-weight: 400;
  color: var(--ts-blue-2);
  margin-bottom: 24px;
  font-family: 'Inter', sans-serif !important;
}
.ts-drawer__tagline {
  font-size: 16px;
  color: var(--ts-body);
  line-height: 1.7;
  margin: 0 0 30px;
  font-family: 'Inter', sans-serif !important;
}

.ts-drawer__metrics {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
  margin-bottom: 34px;
}
.ts-drawer__metric-card {
  background: rgba(61, 90, 254, 0.03);
  border: 1px solid rgba(61, 90, 254, 0.08);
  border-radius: 12px;
  padding: 16px 10px;
  text-align: center;
  transition: transform 0.3s ease, border-color 0.3s ease;
}
.ts-drawer__metric-card:hover {
  transform: translateY(-2px);
  border-color: rgba(61, 90, 254, 0.25);
  background: rgba(61, 90, 254, 0.05);
}
.ts-drawer__metric-val {
  font-family: 'Inter', sans-serif !important;
  font-size: 20px;
  font-weight: 800;
  color: var(--ts-blue-2);
  display: block;
  margin-bottom: 4px;
}
.ts-drawer__metric-lbl {
  font-family: 'Inter', sans-serif !important;
  font-size: 11px;
  color: var(--ts-body);
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.02em;
}

.ts-drawer__quote-block {
  background: #f8fafc;
  border-left: 4px solid var(--ts-blue-2);
  padding: 22px 26px;
  border-radius: 0 16px 16px 0;
  margin-bottom: 34px;
}
.ts-drawer__quote-text {
  font-size: 16.5px;
  line-height: 1.75;
  color: var(--ts-navy);
  font-style: italic;
  margin-bottom: 14px;
  font-family: 'Inter', sans-serif !important;
}
.ts-drawer__quote-author {
  font-size: 14.5px;
  font-weight: 700;
  color: var(--ts-navy);
  font-family: 'Inter', sans-serif !important;
}

.ts-drawer__section { margin-bottom: 32px; }
.ts-drawer__section:last-child { margin-bottom: 0; }
.ts-drawer__section h4 {
  font-size: 14px;
  font-weight: 800;
  color: var(--ts-navy);
  margin: 0 0 14px;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  font-family: 'Inter', sans-serif !important;
}
.ts-drawer__section p {
  font-size: 15.5px;
  line-height: 1.75;
  color: var(--ts-body);
  margin: 0;
  font-family: 'Inter', sans-serif !important;
}
.ts-drawer__section ul {
  margin: 0; padding-left: 0;
  display: flex; flex-direction: column; gap: 10px;
}
.ts-drawer__section li {
  font-size: 15.5px;
  line-height: 1.7;
  color: var(--ts-body);
  font-family: 'Inter', sans-serif !important;
  position: relative;
  padding-left: 18px;
  list-style: none;
}
.ts-drawer__section li::before {
  content: '';
  position: absolute;
  left: 0;
  top: 9px;
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: var(--ts-blue-2);
}
.ts-drawer__section li b { color: var(--ts-navy); font-weight: 700; }

.ts-drawer__visit {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 10px 18px;
  border-radius: 999px;
  background: #ffffff;
  color: var(--ts-blue-2);
  border: 1.5px solid var(--ts-blue-2);
  font-weight: 700;
  font-size: 13.5px;
  text-decoration: none;
  white-space: nowrap;
  transition: background 0.15s ease;
  font-family: 'Inter', sans-serif !important;
}
.ts-drawer__visit:hover { background: rgba(79, 70, 255, 0.05); }
.ts-drawer__visit svg { width: 14px; height: 14px; stroke: var(--ts-blue-2); }

.ts-drawer__navgroup {
  display: flex;
  border: 1px solid rgba(11, 20, 55, 0.08);
  border-radius: 999px;
  overflow: hidden;
  flex-shrink: 0;
}
.ts-drawer__navicon {
  width: 44px; height: 44px;
  display: flex; align-items: center; justify-content: center;
  background: #fff;
  border: none;
  cursor: pointer;
  transition: background 0.15s ease;
}
.ts-drawer__navicon:first-child { border-right: 1px solid rgba(11, 20, 55, 0.08); }
.ts-drawer__navicon svg { width: 16px; height: 16px; stroke: var(--ts-blue-2); }
.ts-drawer__navicon:hover:not(:disabled) { background: #f4f5fa; }
.ts-drawer__navicon:disabled { opacity: 0.35; cursor: not-allowed; }
#ts-drawer-next { background: var(--ts-blue-2); }
#ts-drawer-next svg { stroke: #ffffff; }
#ts-drawer-next:hover:not(:disabled) { background: #2a4be5; }

.ts-drawer__footer-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 26px;
  background: var(--ts-blue-2);
  color: #fff !important;
  border: 1.5px solid var(--ts-blue-2);
  border-radius: 999px;
  font-weight: 700;
  font-size: 14px;
  text-decoration: none;
  transition: background 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
  font-family: 'Inter', sans-serif !important;
}
.ts-drawer__footer-btn:hover {
  background: #2a4be5;
  border-color: #2a4be5;
  transform: translateY(-1px);
}

@media (max-width: 991.98px) {
  .ts-drawer { width: 70%; }
}
@media (max-width: 767.98px) {
  .ts-drawer { width: 100%; --ts-drawer-pad: 22px; }
}
    @media (max-width: 767.98px) {
      .ts-drawer { --ts-drawer-pad: 20px; }
      .ts-drawer__footer { flex-wrap: nowrap; }
    }

</style>

<style>
/* =====================================================================
   SERVICES — white section, dark navy cards
   ===================================================================== */
.hp-sg { background: #FFFFFF !important; color: var(--hp-ink); }
.hp-sg::before { display: none !important; }
.hp-sg .hp-h2 { color: var(--hp-ink) !important; }
.hp-sg .hp-sg__lede { color: var(--hp-muted) !important; }
/* odd cards: white */
.hp-sg__card {
  position: relative; isolation: isolate; overflow: hidden;
  background: #FFFFFF !important; border: 1px solid var(--hp-line) !important; color: var(--hp-ink) !important;
  box-shadow: 0 18px 40px -34px rgba(11, 19, 36, .35) !important;
}
.hp-sg__card::after { background: var(--hp-grad) !important; }
.hp-sg__card:hover { background: #FFFFFF !important; border-color: #C7D2FE !important; box-shadow: 0 26px 50px -30px rgba(30, 41, 110, .45) !important; transform: translateY(-4px); }
.hp-sg__card h3 { color: var(--hp-ink) !important; }
.hp-sg__card p { color: var(--hp-muted) !important; }
.hp-sg__ic { background: #EEF2FF !important; border: 1px solid #DCE3FF !important; color: var(--hp-accent) !important; }
.hp-sg__card:hover .hp-sg__ic { background: var(--hp-grad) !important; border-color: transparent !important; color: #FFFFFF !important; }
.hp-sg__go { color: var(--hp-accent) !important; }
.hp-sg__card:hover .hp-sg__go { color: var(--hp-accent) !important; }

/* even cards: dark navy */
.hp-sg__card:nth-child(even) {
  background: #0B1324 !important; border-color: #0B1324 !important; color: #FFFFFF !important;
  box-shadow: 0 24px 50px -34px rgba(11, 19, 36, .7) !important;
}
.hp-sg__card:nth-child(even)::before {
  content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none;
  background:
    radial-gradient(circle at 100% 0%, rgba(109, 91, 255, .32), transparent 50%),
    radial-gradient(circle at 0% 100%, rgba(14, 165, 233, .18), transparent 55%),
    radial-gradient(rgba(255,255,255,.05) 1px, transparent 1.3px) 0 0 / 22px 22px;
}
.hp-sg__card:nth-child(even):hover { background: #0F1A33 !important; border-color: rgba(129, 140, 248, .55) !important; box-shadow: 0 34px 60px -30px rgba(61, 90, 254, .55) !important; }
.hp-sg__card:nth-child(even) h3 { color: #FFFFFF !important; }
.hp-sg__card:nth-child(even) p { color: rgba(255, 255, 255, .68) !important; }
.hp-sg__card:nth-child(even) .hp-sg__ic { background: rgba(61, 90, 254, .2) !important; border-color: rgba(165, 180, 252, .25) !important; color: #A5B4FC !important; }
.hp-sg__card:nth-child(even):hover .hp-sg__ic { background: var(--hp-grad) !important; border-color: transparent !important; color: #FFFFFF !important; }
.hp-sg__card:nth-child(even) .hp-sg__go { color: #7DD3FC !important; }
.hp-sg__card:nth-child(even):hover .hp-sg__go { color: #FFFFFF !important; }

/* =====================================================================
   TYPE SCALE — one size for every section heading, intro text and card title
   ===================================================================== */
.hp-h2:not(#about-heading), .ts-heading {
  font-family: var(--hp-head) !important;
  font-size: clamp(30px, 3.4vw, 50px) !important;
  font-weight: 800 !important;
  line-height: 1.08 !important;
  letter-spacing: -.035em !important;
}
.ts-heading { color: var(--hp-ink); margin-bottom: 20px; }
.ts-heading__script {
  font-family: inherit !important; font-style: normal !important; font-weight: inherit !important;
  background: var(--hp-grad) !important; -webkit-background-clip: text !important; background-clip: text !important;
  -webkit-text-fill-color: transparent !important;
  margin-left: .25em !important; padding: 0 !important; margin-right: 0 !important;
}
.hp-lede, .ts-subtitle, .hp-ab2__desc, .hp-fq__head .hp-lede {
  font-size: clamp(16px, 1.25vw, 18px) !important; line-height: 1.7 !important;
}
.hp-ab2__list h4, .hp-sg__card h3 {
  font-family: var(--hp-head) !important;
  font-size: clamp(18px, 1.4vw, 20px) !important;
  font-weight: 500 !important;
  letter-spacing: -.015em !important;
  line-height: 1.3 !important;
}
.hp-cs__name {
  font-family: var(--hp-head) !important;
  font-size: clamp(18px, 1.4vw, 20px) !important;
  font-weight: 600 !important;
  letter-spacing: -.015em !important;
  line-height: 1.3 !important;
}
.hp-in__title {
  font-family: var(--hp-head) !important;
  font-size: clamp(18px, 1.4vw, 20px) !important;
  font-weight: 400 !important;
  letter-spacing: -.015em !important;
  line-height: 1.35 !important;
}
.ts-card__name {
  font-family: var(--hp-head) !important;
  font-size: clamp(18px, 1.4vw, 20px) !important;
  font-weight: 350 !important;
  letter-spacing: -.015em !important;
  line-height: 1.3 !important;
}
.hp-ab2__list p, .hp-sg__card p, .ts-card__desc, .hp-cs__role, .hp-in__desc {
  font-size: 15px !important; line-height: 1.65 !important;
}
.hp-fq__q .t { font-size: clamp(15.5px, 1.2vw, 17px) !important; }
@media (max-width: 640px) {
  .hp-ab2__list p, .hp-sg__card p, .ts-card__desc, .hp-cs__role, .hp-in__desc { font-size: 14px !important; }
}
.testimonials-section, #testi, #insights {
  background-color: var(--hp-soft) !important;
}
@media (min-width: 1025px) {
  .hp-cs__all { display: none !important; }
}
</style>

<div class="hp">

<?php
/* =========================================================
   OUR WORKS — slider cards. Add or remove projects here.
   ========================================================= */
$hp_works = [
    ['img' => 'bmh.webp',         'label' => 'Gobyplan — adventure trips and activities', 'alt' => 'Gobyplan — adventure trips and activities, booked in a few taps.'],
    ['img' => 'snims-works.webp', 'label' => 'Civilianz — interactive learning platform',  'alt' => 'Civilianz — interactive learning that makes education engaging.'],
    ['img' => 'cacoman.webp',       'label' => 'Fresh meat and seafood delivery',            'alt' => 'Delivers fresh meat and seafood straight to your doorstep.'],
    ['img' => 'elite.webp',     'label' => 'Fresh meat and seafood delivery',            'alt' => 'Delivers fresh meat and seafood straight to your doorstep.'],
    ['img' => 'edhini.webp',  'label' => 'Fresh meat and seafood delivery',            'alt' => 'Delivers fresh meat and seafood straight to your doorstep.'],
];
$hp_works_total = str_pad(count($hp_works), 2, '0', STR_PAD_LEFT);
?>
<!-- =========================================================
     1. OUR WORKS — 3D coverflow slider
     ========================================================= -->
<section class="hp-sec hp-sec--white hp-wk" id="our-works" aria-labelledby="ow-heading" data-purpose="our-works-showcase">
  <span class="hp-wk__bigword" aria-hidden="true">WORKS</span>
  <div class="hp-wrap">
    <div class="hp-wk__head">
      <h2 class="hp-h2 hp-rv" style="--d:.06s" id="ow-heading">Our <span>Works</span></h2>
    </div>
  </div>

  <div class="hp-wk__viewport hp-rv" style="--d:.1s" id="hpWk" role="region" aria-roledescription="carousel" aria-label="Our Works">
    <div class="hp-wk__track">
      <?php foreach ($hp_works as $wi => $w): ?>
      <a href="<?php echo esc_url(home_url('/our-works/')); ?>" class="hp-wk__card" data-i="<?php echo $wi; ?>" aria-label="<?php echo esc_attr($w['label']); ?>" aria-roledescription="slide">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/works/' . $w['img']); ?>" alt="<?php echo esc_attr($w['alt']); ?>" loading="lazy" draggable="false">
        <span class="hp-wk__shine" aria-hidden="true"></span>
        <span class="hp-wk__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10"/></svg></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="hp-wrap">
    <div class="hp-wk__bar">
      <span></span>
      <div class="hp-wk__dots" id="hpWkDots" aria-hidden="true">
        <?php foreach ($hp_works as $wi => $w): ?><button type="button" data-i="<?php echo $wi; ?>"><span></span></button><?php endforeach; ?>
      </div>
      <div class="hp-wk__ctrl">
        <button type="button" class="hp-round" id="hpWkPrev" aria-label="Previous project"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg></button>
        <button type="button" class="hp-round hp-round--dark" id="hpWkNext" aria-label="Next project"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></button>
      </div>
    </div>
    <div class="hp-center">
      <a href="<?php echo esc_url(home_url('/our-works/')); ?>" class="hp-btn hp-btn--ink">
        <span>View all works</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
    </div>
  </div>
</section>


<!-- =========================================================
     2. WHO WE ARE — simple two-column layout
     ========================================================= -->
<section class="hp-sec hp-sec--dark hp-ab2" id="about" aria-labelledby="about-heading" data-purpose="about-company">
  <div class="hp-wrap">
    <div class="hp-ab2__grid">
      <div class="hp-ab2__intro">
        <h2 class="hp-h2 hp-rv" style="--d:.06s" id="about-heading">Websites, apps and marketing for <span>growing businesses, built faster with AI agents.</span></h2>
        <p class="hp-ab2__desc hp-rv" style="--d:.12s">
          Digibeat is a web design and digital marketing company in Kozhikode, Kerala, building for businesses across Kerala, the Gulf and the UK since 2020. AI agents handle the groundwork, and our team reviews and launches every project, so you get your site in weeks, at a fair price. 
        </p>
        <a class="hp-btn hp-btn--glass hp-rv" style="--d:.18s" href="<?php echo htmlspecialchars($aboutCtaHref); ?>">
          <?php echo htmlspecialchars($aboutCtaLabel); ?>
          <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 17L17 7M7 7h10v10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
      </div>

      <ul class="hp-ab2__list">
        <li class="hp-rv" style="--d:.08s">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
          <div><h4>One team, start to finish</h4><p> Design, development, SEO, ads and hosting from one office in Kozhikode.</p></div>
        </li>
        <li class="hp-rv" style="--d:.14s">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5"/></svg></span>
          <div><h4>Faster, at a fair price</h4><p>AI agents save days of routine work. Websites start from ₹35,000.</p></div>
        </li>
        <li class="hp-rv" style="--d:.2s">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></span>
          <div><h4>Checked by people</h4><p>You approve every design, and we test every page on real phones before launch.</p></div>
        </li>
      </ul>
    </div>

    <div class="hp-ab2__stats">
      <div class="hp-ab2__stat hp-rv"><span class="v about-stat-value" data-target="6" data-suffix="+">6+</span><span class="l">Years building websites</span></div>
      <div class="hp-ab2__stat hp-rv" style="--d:.08s"><span class="v about-stat-value" data-target="60" data-suffix="+">60+</span><span class="l">Clients in Kerala, the Gulf and the UK </span></div>
      <div class="hp-ab2__stat hp-rv" style="--d:.16s"><span class="v about-stat-value" data-target="100" data-suffix="+">100+</span><span class="l">Projects delivered </span></div>
    </div>
  </div>
</section>


<!-- =========================================================
     3. SERVICES — simple clean grid
     ========================================================= -->
<section class="hp-sec hp-sec--soft hp-sg" id="services-grid" data-purpose="services-grid">
  <div class="hp-wrap">
    <div class="hp-sg__head">
      <div>
        <h2 class="hp-h2 hp-rv" style="--d:.06s">Performance-Driven <span>Digital Solutions</span></h2>
      </div>
      <div>
        <p class="hp-sg__lede hp-rv" style="--d:.12s">End-to-end web engineering, digital marketing, and reliable<br class="hp-sg-br">cloud solutions designed to turn visits into measurable growth.</p>
      </div>
    </div>
    <div class="hp-sg__grid">
      <?php foreach ($services_grid as $i => $c): ?>
      <a href="<?php echo htmlspecialchars($c['link']); ?>" class="hp-sg__card hp-rv" style="--d:<?php echo ($i % 3) * 0.06; ?>s">
        <span class="hp-sg__ic" aria-hidden="true"><svg viewBox="0 0 24 24"><?php echo $c['icon']; ?></svg></span>
        <h3><?php echo htmlspecialchars($c['title']); ?></h3>
        <p><?php echo htmlspecialchars($c['desc']); ?></p>
        <span class="hp-sg__go">View Details <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- TESTIMONIALS (original design) -->
<section class="testimonials-section" id="testi" aria-labelledby="testimonials-heading" data-purpose="testimonials">
 
  <div class="ts-bg" aria-hidden="true">
    <span class="ts-bg__rings ts-bg__rings--tr"></span>
    <span class="ts-bg__rings ts-bg__rings--br"></span>
    <div class="ts-bg__dotgrid ts-bg__dotgrid--tl">
      <span></span><span></span><span></span><span></span>
      <span></span><span></span><span></span><span></span>
    </div>
    <div class="ts-bg__dotgrid ts-bg__dotgrid--br">
      <span></span><span></span><span></span><span></span>
      <span></span><span></span><span></span><span></span>
    </div>
    <svg class="ts-bg__wave" viewBox="0 0 220 60" fill="none">
      <path d="M2 30c18-24 36-24 54 0s36 24 54 0 36-24 54 0 36 24 54 0" stroke="#2563EB" stroke-opacity=".18" stroke-width="1.5"/>
    </svg>
    <svg class="ts-bg__curve" viewBox="0 0 180 100" fill="none">
      <path d="M4 4c40 40 40 60 90 92" stroke="#0B1437" stroke-opacity=".06" stroke-width="1.5"/>
    </svg>
  </div>
 
  <div class="ts-wrap">
 
    <div class="ts-header ts-reveal" id="tsHeader">
     <div class="ts-header__text">
      <h2 class="ts-heading" id="testimonials-heading">
        <?php echo htmlspecialchars($testimonialsHeadingLead); ?><span class="ts-heading__script"><?php echo htmlspecialchars($testimonialsHeadingScript); ?></span>
      </h2>
 
      <p class="ts-subtitle"><?php echo htmlspecialchars($testimonialsSubtitle); ?></p>
 
      <div class="ts-pagination" aria-hidden="true">
        <span class="active"></span><span></span><span></span>
      </div>
     </div>

      <a href="https://maps.app.goo.gl/jz4cAU5e8r8JKsPFA" class="ts-google" target="_blank" rel="noopener noreferrer">
        <span class="ts-google__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
          </svg>
        </span>
        <span class="ts-google__text">
          <b>Google Reviews</b>
          <span>Read them on Google
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
          </span>
        </span>
      </a>
    </div>
 
    <div class="ts-cards-viewport">
    <div class="ts-cards" id="tsCardsTrack">
   <?php foreach ($testimonials as $i => $t):
  $hasVideo = !empty($t['video']);
  $ytId     = $hasVideo ? youtube_id($t['video']) : null;
?>
<div class="ts-card ts-reveal" data-index="<?php echo $i; ?>">
  <div class="ts-card__media">
    <?php if ($ytId): ?>
      <img src="https://img.youtube.com/vi/<?php echo htmlspecialchars($ytId); ?>/hqdefault.jpg"
           alt="<?php echo htmlspecialchars($t['name']); ?>" loading="lazy">
      <span class="ts-card__play" aria-hidden="true">
        <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7L8 5z"/></svg>
      </span>
    <?php elseif ($hasVideo): ?>
      <video muted playsinline preload="metadata">
        <source src="<?php echo htmlspecialchars($t['video']); ?>#t=0.5" type="video/mp4">
      </video>
      <span class="ts-card__play" aria-hidden="true">
        <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7L8 5z"/></svg>
      </span>
    <?php else: ?>
      <img src="<?php echo htmlspecialchars($t['photo']); ?>" alt="<?php echo htmlspecialchars($t['name']); ?>" loading="lazy">
    <?php endif; ?>
  </div>
  <div class="ts-card__body">
    <div class="ts-card__name"><?php echo htmlspecialchars($t['name']); ?></div>
    <div class="ts-card__role"><?php echo htmlspecialchars($t['title']); ?></div>
    <div class="ts-card__desc"><?php echo htmlspecialchars($t['quote']); ?></div>
    <div class="ts-card__cta">
      <span>Read Story</span>
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
    </div>
  </div>
</div>
<?php endforeach; ?>
    </div>
    </div>
 
   
 
    <div class="ts-nav">
      <a href="<?php echo esc_url(home_url('/testimonials/')); ?>" class="ts-nav__viewall">
        View All Testimonials
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
        </svg>
      </a>
    </div>
 
  </div>
</section>


<!-- =========================================================
     5. CASE STUDIES — horizontal scroll (pinned on desktop)
     ========================================================= -->
<section class="hp-sec hp-sec--white hp-cs" id="case-studies" aria-labelledby="case-studies-heading" data-purpose="case-studies">
  <div class="hp-cs__pin">
    <div class="hp-wrap">
      <div class="hp-cs__head">
        <div>
          <h2 class="hp-h2 hp-rv" style="--d:.06s" id="case-studies-heading"><?php echo htmlspecialchars($caseStudiesHeadingLead); ?> <span><?php echo htmlspecialchars($caseStudiesHeadingScript); ?></span></h2>
          <p class="hp-lede hp-rv" style="--d:.12s; margin-top: 18px;"><?php echo htmlspecialchars($caseStudiesSubtitle); ?></p>
        </div>
      </div>
    </div>

    <div class="hp-cs__viewport">
      <div class="hp-cs__track" id="csCardsTrack">
        <?php foreach ($caseStudies as $i => $cs):
          $card_id = !empty($cs['id']) ? $cs['id'] : '';
          $card_title = !empty($cs['title']) ? $cs['title'] : '';
          $card_img = !empty($cs['photo']) ? $cs['photo'] : (!empty($cs['cardImage']) ? $cs['cardImage'] : (!empty($cs['heroImage']) ? $cs['heroImage'] : ''));
          $card_tagline = !empty($cs['tagline']) ? $cs['tagline'] : (!empty($cs['subtitle']) ? $cs['subtitle'] : (!empty($cs['tag']) ? $cs['tag'] : ''));
        ?>
          <a href="<?php echo esc_url(home_url('/case-studies/' . $card_id . '/')); ?>" class="hp-cs__card" data-index="<?php echo $i; ?>" aria-label="Open <?php echo htmlspecialchars($card_title); ?> details">
            <div class="hp-cs__media">
              <img src="<?php echo htmlspecialchars($card_img); ?>" alt="<?php echo htmlspecialchars($card_title); ?>" loading="lazy">
              <span class="hp-cs__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10"/></svg></span>
            </div>
            <div class="hp-cs__body">
              <h3 class="hp-cs__name"><?php echo htmlspecialchars($card_title); ?></h3>
              <p class="hp-cs__role"><?php echo htmlspecialchars($card_tagline); ?></p>
            </div>
          </a>
        <?php endforeach; ?>

        <a href="<?php echo esc_url(home_url('/case-studies/')); ?>" class="hp-cs__card hp-cs__card--more" aria-label="View more case studies">
          <span class="hp-cs__more-l">More work</span>
          <h3 class="hp-cs__more-t">View more<br>case studies</h3>
          <span class="hp-cs__more-a" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </span>
        </a>
      </div>
    </div>
  </div>

  <div class="hp-cs__all">
    <a href="<?php echo esc_url(home_url('/case-studies/')); ?>" class="hp-btn hp-btn--ink">
      View All Case Studies
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
    </a>
  </div>
</section>


<!-- =========================================================
     6. CLIENTS — black band, moving logo rows
     ========================================================= -->
<?php
$hp_logo_style = function ($logo) {
    $filename = basename($logo);
    if ($filename === 'sreen.webp') return ' style="transform: scale(1.4);"';
    if ($filename === 'guru.webp')  return ' style="transform: scale(1.3);"';
    return '';
};
?>
<section class="hp-sec hp-cl" id="clients" aria-labelledby="cl-title">
  <div class="hp-wrap">
    <div class="hp-cl__head">
      <h2 class="hp-h2 hp-rv" id="cl-title">Clients</h2>
      <p class="hp-lede hp-rv" style="--d:.08s">Brands that trust us to build, grow, and transform their digital presence.</p>
    </div>
  </div>

  <div class="hp-cl__rows">
    <?php $halves = array_chunk($clients, (int) ceil(count($clients) / 2)); foreach ($halves as $hi => $half): ?>
    <div class="hp-cl__row<?php echo $hi ? ' hp-cl__row--rev' : ''; ?>">
      <?php for ($copy = 0; $copy < 2; $copy++): foreach ($half as $c): ?>
        <div class="hp-cl__tile"<?php echo $copy ? ' aria-hidden="true"' : ''; ?> title="<?php echo htmlspecialchars($c['name']); ?>">
          <img src="<?php echo htmlspecialchars($c['logo']); ?>" alt="<?php echo $copy ? '' : htmlspecialchars($c['name']); ?>" loading="lazy"<?php echo $hp_logo_style($c['logo']); ?>>
        </div>
      <?php endforeach; endfor; ?>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="hp-wrap">
    <div class="hp-center">
      <a href="<?php echo htmlspecialchars($view_all_url); ?>" class="hp-btn hp-btn--glass">
        <span>View all clients</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
  </div>
</section>


<!-- =========================================================
     9. INSIGHTS (blog)
     ========================================================= -->
<section class="hp-sec hp-sec--soft" id="insights" aria-labelledby="in-title">
  <div class="hp-wrap">
    <div class="hp-in__head">
      <div>
        <h2 class="hp-h2 hp-rv" style="--d:.06s" id="in-title">Insights</h2>
      </div>
      <a href="<?php echo esc_url(home_url('/blogs/')); ?>" class="hp-btn hp-btn--ink hp-rv" style="--d:.12s">
        <span>Explore all insights</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>

    <div class="hp-in__grid" id="in-track">
      <?php
        // Query 3 most recent published blog CPT posts
        $args = array(
            'post_type'      => 'blog',
            'posts_per_page' => 3,
            'post_status'    => 'publish',
        );
        $insights_query = new WP_Query($args);
        $insights_list = array();

        if ($insights_query->have_posts()) {
            while ($insights_query->have_posts()) {
                $insights_query->the_post();
                $pid = get_the_ID();

                // Get card image URL from ACF field
                $card_img = get_field('card_image', $pid);
                $card_img_url = '';
                if (is_array($card_img)) {
                    $card_img_url = $card_img['url'];
                } elseif (is_numeric($card_img)) {
                    $card_img_url = wp_get_attachment_image_url($card_img, 'large');
                } else {
                    $card_img_url = $card_img; // String URL or empty
                }

                $raw_excerpt = get_field('card_excerpt', $pid);
                if (empty($raw_excerpt)) { $raw_excerpt = get_field('opening_paragraph', $pid); }
                if (empty($raw_excerpt)) { $raw_excerpt = get_field('paragraphs_after_main_image', $pid); }
                if (empty($raw_excerpt)) { $raw_excerpt = get_field('blog_summary', $pid); }
                if (empty($raw_excerpt)) { $raw_excerpt = get_the_excerpt($pid); }
                if (empty($raw_excerpt)) { $raw_excerpt = get_the_content(null, false, $pid); }
                $clean_excerpt = !empty($raw_excerpt) ? wp_trim_words(strip_shortcodes(strip_tags($raw_excerpt)), 24, '...') : '';

                $insights_list[] = array(
                    'permalink' => get_permalink($pid),
                    'category'  => get_field('blog_category', $pid) ?: 'Blog',
                    'read_time' => get_field('read_time', $pid) ?: '5 mins read',
                    'date'      => get_the_date('F j, Y', $pid),
                    'title'     => get_the_title($pid),
                    'excerpt'   => $clean_excerpt,
                    'image'     => $card_img_url ?: (get_the_post_thumbnail_url($pid, 'large') ?: (get_template_directory_uri() . '/assets/images/blog-laptop-code.webp')),
                );
            }
            wp_reset_postdata();
        } else {
            // Fallback to static blog data if database has no blogs published yet
            if (file_exists(get_template_directory() . '/blog-data.php')) {
                require_once 'blog-data.php';
                $displayed_static = array_slice($blogs, 0, 3, true);
                foreach ($displayed_static as $key => $b) {
                    $static_excerpt = !empty($b['summary']) ? $b['summary'] : '';
                    if (empty($static_excerpt) && !empty($b['content'])) {
                        $static_excerpt = wp_trim_words(strip_shortcodes(strip_tags($b['content'])), 24, '...');
                    }
                    $insights_list[] = array(
                        'permalink' => home_url('/blog/' . $key),
                        'category'  => $b['category'],
                        'read_time' => $b['read_time'],
                        'date'      => $b['date'],
                        'title'     => $b['title'],
                        'excerpt'   => $static_excerpt,
                        'image'     => $b['image'],
                    );
                }
            }
        }

        foreach ($insights_list as $ii => $post):
      ?>
        <a href="<?php echo esc_url($post['permalink']); ?>" class="hp-in__card hp-rv" style="--d:<?php echo $ii * 0.08; ?>s">
          <div class="hp-in__img">
            <img src="<?php echo esc_url($post['image']); ?>" alt="<?php echo esc_attr($post['title']); ?>" loading="lazy">
          </div>
          <div class="hp-in__body">
            <div class="hp-in__meta">
              <span class="hp-in__meta-left">
                <?php echo htmlspecialchars(!empty($post['category']) ? $post['category'] : 'Blog'); ?><?php if (!empty($post['read_time'])): ?> &middot; <?php echo htmlspecialchars($post['read_time']); ?><?php endif; ?>
              </span>
              <?php if (!empty($post['date'])): ?>
                <span class="hp-in__meta-date"><?php echo htmlspecialchars($post['date']); ?></span>
              <?php endif; ?>
            </div>
            <h3 class="hp-in__title"><?php echo htmlspecialchars($post['title']); ?></h3>
          </div>
        </a>
        <?php endforeach; ?>
    </div>
  </div>
</section>


<?php
$hp_faq = [
    [
        'q' => 'How much does a hospital or clinic website cost?',
        'a' => 'Digibeat’s clinic websites start from ₹35,000 and hospital websites from ₹1,20,000. The final price depends on the number of departments and doctors, online booking, languages, and whether we write the content. We send one fixed quote after a short call. See all packages and prices.'
    ],
    [
        'q' => 'How long does it take to build a website?',
        'a' => 'Most clinic websites are ready in 2 to 3 weeks and hospital websites in 5 to 7 weeks, counted from when we receive your content. Doctor photos, profiles and department details cause most delays, so we send you a checklist on day one.'
    ],
    [
        'q' => 'Can our staff update doctors, timings and news themselves?',
        'a' => 'Yes. Every site comes with an admin panel and a training session, so your team can add doctors, change OP timings, post news and publish job openings without calling us. If you’d rather we did it, a Care Plan covers regular updates.'
    ],
    [
        'q' => 'Do you support the website after launch?',
        'a' => 'Yes. We fix any problems free for the first 30 days. After that, our Care Plans cover updates, backups, security checks and content changes, with a named contact and agreed response times. Plans start from ₹1,500 a month.'
    ],
    [
        'q' => 'Do I have to host my website with you?',
        'a' => 'No. If your current hosting is fast and secure, you can keep it. If not, we offer cPanel and cloud hosting, plus business email on Google Workspace, Microsoft 365 or your own server. See hosting and business email.'
    ],
    [
        'q' => 'Will my website show up on Google?',
        'a' => 'Every site we build includes the SEO basics: page titles, descriptions, headings, image alt text, a sitemap and schema, plus Google Search Console and Analytics set up in your name. Ranking for competitive searches takes months of steady work, which our SEO service covers. No one can honestly guarantee a ranking position.'
    ],
    [
        'q' => 'Can you redesign our website without losing our Google rankings?',
        'a' => 'Yes. Before launch, we list every page Google already shows for you and redirect each old address to its new page, so visitors and rankings carry over. You can see hospital redesigns we’ve done in our case studies.'
    ],
    [
        'q' => 'Do you design each site from scratch, or use templates?',
        'a' => 'We design every site for your organisation and you approve the page designs before we build. Most sites are built on WordPress, so your staff can update them easily. Web applications such as booking systems and ERPs are built on Laravel.'
    ],
    [
        'q' => 'Who owns the website?',
        'a' => 'You do. The domain, hosting account and website files are in your name, with admin access from day one. If you ever move to another agency, we hand everything over.'
    ],
    [
        'q' => 'Do you work with clients outside Kozhikode?',
        'a' => 'Yes. We work with hospitals and businesses across Kerala in person, and with clients in the Gulf and the UK over calls and WhatsApp. One recent project is the website for a consultant surgeon in London.'
    ],
];
$hp_faq_left = array_slice($hp_faq, 0, 5);
$hp_faq_right = array_slice($hp_faq, 5, 5);
?>
<!-- =========================================================
     8. FAQ — 2-column accordion (5 left, 5 right)
     ========================================================= -->
<section class="hp-sec hp-sec--white hp-fq" id="faq" aria-labelledby="hp-faq-title" data-purpose="faq">
  <div class="hp-wrap">
    <div class="hp-fq__head">
      <h2 class="hp-h2 hp-rv" style="--d:.06s" id="hp-faq-title">Frequently Asked <span>Questions</span></h2>
      <p class="hp-lede hp-rv" style="--d:.12s">Everything you need to know about our workflow, development standards, and ongoing support.</p>
    </div>

    <div class="hp-fq__grid" id="hpFq">
      <!-- Left Column: 5 Questions -->
      <div class="hp-fq__col">
        <?php foreach ($hp_faq_left as $fi => $f): ?>
        <div class="hp-fq__item hp-rv" style="--d:<?php echo $fi * 0.05; ?>s">
          <button type="button" class="hp-fq__trigger" aria-expanded="false">
            <span class="hp-fq__q-text"><?php echo htmlspecialchars($f['q']); ?></span>
            <span class="hp-fq__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="hp-fq__ans">
            <div class="hp-fq__ans-in">
              <p><?php echo nl2br(htmlspecialchars($f['a'])); ?></p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Right Column: 5 Questions -->
      <div class="hp-fq__col">
        <?php foreach ($hp_faq_right as $fi => $f): ?>
        <div class="hp-fq__item hp-rv" style="--d:<?php echo ($fi + 5) * 0.05; ?>s">
          <button type="button" class="hp-fq__trigger" aria-expanded="false">
            <span class="hp-fq__q-text"><?php echo htmlspecialchars($f['q']); ?></span>
            <span class="hp-fq__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
          </button>
          <div class="hp-fq__ans">
            <div class="hp-fq__ans-in">
              <p><?php echo nl2br(htmlspecialchars($f['a'])); ?></p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="hp-fq__aside">
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="hp-btn hp-btn--grad">
        <span>Ask us directly</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
  </div>
</section>

</div>

  <!-- ============ TESTIMONIAL VIDEO DRAWER (SLIDER) ============ -->
  <div class="ts-overlay" id="ts-overlay"></div>
  <aside class="ts-drawer" id="ts-drawer" role="dialog" aria-modal="true" aria-hidden="true">

  <div class="ts-drawer__scroll" id="ts-drawer-scroll">
    <div class="ts-drawer__topbar">
      <a href="#" class="ts-drawer__visit" id="ts-drawer-site" target="_blank" rel="noopener noreferrer">
        <span>Visit Site</span>
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
      </a>
      <button type="button" class="ts-drawer__close" id="ts-drawer-close" aria-label="Close">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
      </button>
    </div>
    <div class="ts-drawer__progress"><div class="ts-drawer__progress-bar" id="ts-drawer-progress-bar"></div></div>

    <div class="ts-drawer__hero">
      <video id="ts-drawer-video" controls playsinline loop muted>
        <source src="" type="video/mp4">
      </video>
      <img id="ts-drawer-image" src="" alt="" style="display:none;">
      <iframe id="ts-drawer-yt" style="display:none;"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        allowfullscreen></iframe>
    </div>

    <div class="ts-drawer__body">
      <span class="ts-drawer__tag" id="ts-drawer-tag"></span>
      <h2 class="ts-drawer__title" id="ts-drawer-title"></h2>
      <div class="ts-drawer__subtitle" id="ts-drawer-subtitle"></div>
      <p class="ts-drawer__tagline" id="ts-drawer-tagline"></p>

      

      <div class="ts-drawer__quote-block">
        <p class="ts-drawer__quote-text" id="ts-drawer-quote"></p>
        <div class="ts-drawer__quote-author" id="ts-drawer-author"></div>
      </div>



    
      </div>
    </div>
  </div>

  <div class="ts-drawer__footer">
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="ts-drawer__footer-btn">
      Let's talk
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 14px; height: 14px; margin-left: 6px;"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
    </a>
    <div class="ts-drawer__navgroup">
      <button type="button" class="ts-drawer__navicon" id="ts-drawer-prev" aria-label="Previous testimonial">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
      </button>
      <button type="button" class="ts-drawer__navicon" id="ts-drawer-next" aria-label="Next testimonial">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </button>
    </div>
  </div>

</aside>



<!-- Bootstrap JS (grid/utilities only) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/three@0.158.0/build/three.min.js"></script>
<script>
/* =====================================================================
   DIGIBEAT HOME — interactions
   Three.js: about wave (the hero keeps its own globe script) · GSAP: entrance + scroll scenes
   Everything degrades: no WebGL → static glow, no GSAP → CSS reveals,
   reduced motion → still frames.
   ===================================================================== */
(function () {
  'use strict';
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var hasGsap = typeof window.gsap !== 'undefined';
  var hasST = hasGsap && typeof window.ScrollTrigger !== 'undefined';
  if (hasST) gsap.registerPlugin(ScrollTrigger);
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* ---------- header height → hero fills the first screen ---------- */
  var hdr = document.getElementById('cr-header-wrap');
  function syncHdr() {
    if (!hdr) return;
    var h = hdr.getBoundingClientRect().height;
    if (h > 0) document.documentElement.style.setProperty('--hp-hdr', Math.round(h) + 'px');
  }
  syncHdr();
  window.addEventListener('load', syncHdr);
  window.addEventListener('resize', syncHdr);

  function hasWebGL() {
    try { var c = document.createElement('canvas'); return !!(window.WebGLRenderingContext && (c.getContext('webgl') || c.getContext('experimental-webgl'))); }
    catch (e) { return false; }
  }
  var GL = hasWebGL() && !!window.THREE;


  /* =================================================================
     2. ABOUT — flowing particle wave (Three.js)
     ================================================================= */
  function initWave(canvas) {
    var T = window.THREE, host = canvas;
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    var renderer = new T.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true });
    renderer.setPixelRatio(dpr); renderer.setClearColor(0x000000, 0);
    var scene = new T.Scene(), camera = new T.PerspectiveCamera(50, 1, 0.1, 100);
    camera.position.set(0, 2.4, 6.5); camera.lookAt(0, 0, 0);
    var X = 90, Z = 44, n = X * Z, p = new Float32Array(n * 3), i = 0;
    for (var x = 0; x < X; x++) for (var z = 0; z < Z; z++) { p[i++] = (x / (X - 1) - 0.5) * 14; p[i++] = 0; p[i++] = (z / (Z - 1) - 0.5) * 7; }
    var g = new T.BufferGeometry(); g.setAttribute('position', new T.BufferAttribute(p, 3));
    var mat = new T.ShaderMaterial({
      uniforms: { uTime: { value: 0 }, uSize: { value: 2.6 * dpr } },
      vertexShader: 'uniform float uTime; uniform float uSize; varying float vH; varying float vX; void main(){ vec3 q = position; q.y = sin(q.x * 0.7 + uTime * 0.8) * 0.35 + cos(q.z * 0.9 + uTime * 0.6) * 0.3 + sin((q.x + q.z) * 0.4 + uTime) * 0.2; vH = q.y; vX = position.x; vec4 mv = modelViewMatrix * vec4(q, 1.0); gl_PointSize = uSize * (3.0 / -mv.z); gl_Position = projectionMatrix * mv; }',
      fragmentShader: 'varying float vH; varying float vX; void main(){ if (length(gl_PointCoord - 0.5) > 0.5) discard; vec3 a = vec3(0.43, 0.36, 1.0); vec3 b = vec3(0.05, 0.65, 0.91); vec3 c = mix(a, b, clamp(vX / 14.0 + 0.5, 0.0, 1.0)); gl_FragColor = vec4(c, 0.55 + vH * 0.7); }',
      transparent: true, depthWrite: false, blending: T.AdditiveBlending
    });
    var pts = new T.Points(g, mat); pts.position.y = -0.7; scene.add(pts);
    function fit() { var w = host.clientWidth, h = host.clientHeight; if (!w || !h) return; renderer.setSize(w, h, false); camera.aspect = w / h; camera.updateProjectionMatrix(); }
    fit(); if (window.ResizeObserver) new ResizeObserver(fit).observe(host);
    var running = false, raf = 0, t0 = performance.now();
    function frame(now) { mat.uniforms.uTime.value = (now - t0) / 1000; renderer.render(scene, camera); if (running) raf = requestAnimationFrame(frame); }
    frame(performance.now());
    if (!reduce && 'IntersectionObserver' in window) {
      new IntersectionObserver(function (en) {
        if (en[0].isIntersecting && !running) { running = true; raf = requestAnimationFrame(frame); }
        else if (!en[0].isIntersecting) { running = false; cancelAnimationFrame(raf); }
      }).observe(host);
    }
  }


  if (GL) {
    var wc = document.getElementById('hpAboutCanvas'); if (wc) { try { initWave(wc); } catch (e) { console.warn('About wave:', e); } }
  }

  /* ---------- scroll reveal ---------- */
  var rvs = $$('.hp-rv');
  if ('IntersectionObserver' in window && !reduce) {
    var ro = new IntersectionObserver(function (en) {
      en.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); ro.unobserve(e.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });
    rvs.forEach(function (el) { ro.observe(el); });
  } else { rvs.forEach(function (el) { el.classList.add('is-in'); }); }

  /* =================================================================
     1. OUR WORKS — 3D coverflow slider (autoplay, drag, arrows, keys)
     ================================================================= */
  (function worksSlider() {
    var root = document.getElementById('hpWk');
    if (!root) return;
    var section = root.closest('.hp-wk');
    var cards = $$('.hp-wk__card', root), n = cards.length;
    var dots = $$('#hpWkDots button'), now = document.getElementById('hpWkNow'); /* counter removed; kept optional */
    var DUR = 4500, active = 0, timer = null, paused = false, inView = false;
    section.style.setProperty('--wk-dur', DUR / 1000 + 's');
    function rel(i) { var d = i - active; if (d > n / 2) d -= n; if (d < -n / 2) d += n; return d; }
    function layout() {
      var mobile = window.innerWidth < 768;
      var step = mobile ? 74 : 64, depth = mobile ? 160 : 260, rot = mobile ? 22 : 30;
      cards.forEach(function (c, i) {
        var d = rel(i), a = Math.abs(d);
        c.style.transform = 'translateX(' + (d * step) + '%) translateZ(' + (-a * depth) + 'px) rotateY(' + (-Math.sign(d) * Math.min(a, 2) * rot) + 'deg) scale(' + (1 - Math.min(a, 3) * 0.04) + ')';
        c.style.opacity = a > 2 ? 0 : (a === 2 ? .45 : 1);
        c.style.filter = a === 0 ? 'none' : 'brightness(' + (1 - a * 0.12) + ') saturate(' + (1 - a * 0.15) + ')';
        c.style.zIndex = 10 - a;
        c.style.pointerEvents = a > 2 ? 'none' : '';
        c.classList.toggle('is-active', d === 0);
        c.setAttribute('aria-hidden', d === 0 ? 'false' : 'true');
        c.tabIndex = d === 0 ? 0 : -1;
      });
      dots.forEach(function (b, i) {
        b.classList.toggle('is-active', i === active);
        b.classList.toggle('is-done', i < active);
        var s = b.querySelector('span'); if (i === active) { s.style.animation = 'none'; void s.offsetWidth; s.style.animation = ''; }
      });
      if (now) now.textContent = String(active + 1).padStart(2, '0');
    }
    function go(i) { active = ((i % n) + n) % n; layout(); restart(); }
    function restart() { clearInterval(timer); if (!reduce && inView && !paused) timer = setInterval(function () { active = (active + 1) % n; layout(); }, DUR); }
    document.getElementById('hpWkPrev').addEventListener('click', function () { go(active - 1); });
    document.getElementById('hpWkNext').addEventListener('click', function () { go(active + 1); });
    dots.forEach(function (b) { b.addEventListener('click', function () { go(+b.dataset.i); }); });
    // side cards bring themselves to the front instead of following the link
    var moved = false;
    cards.forEach(function (c, i) {
      c.addEventListener('click', function (e) {
        if (moved) { e.preventDefault(); return; }
        if (rel(i) !== 0) { e.preventDefault(); go(i); }
      });
    });
    root.addEventListener('mouseenter', function () { paused = true; section.classList.add('is-paused'); clearInterval(timer); });
    root.addEventListener('mouseleave', function () { paused = false; section.classList.remove('is-paused'); restart(); });
    root.addEventListener('dragstart', function (e) { e.preventDefault(); });
    root.addEventListener('keydown', function (e) { if (e.key === 'ArrowLeft') go(active - 1); if (e.key === 'ArrowRight') go(active + 1); });
    // drag / swipe
    var x0 = null, dx = 0;
    root.addEventListener('pointerdown', function (e) { x0 = e.clientX; dx = 0; moved = false; root.classList.add('is-drag'); });
    window.addEventListener('pointermove', function (e) { if (x0 === null) return; dx = e.clientX - x0; if (Math.abs(dx) > 8) moved = true; });
    window.addEventListener('pointerup', function () {
      if (x0 === null) return; root.classList.remove('is-drag');
      if (Math.abs(dx) > 50) go(active + (dx < 0 ? 1 : -1));
      x0 = null; setTimeout(function () { moved = false; }, 30);
    });
    if ('IntersectionObserver' in window) new IntersectionObserver(function (en) { inView = en[0].isIntersecting; if (inView) restart(); else clearInterval(timer); }, { threshold: .3 }).observe(root);
    window.addEventListener('resize', layout);
    layout();
    // first entrance: the deck fans out from the centre
    if (hasGsap && !reduce) gsap.from(root.querySelector('.hp-wk__track'), { scale: .8, y: 60, opacity: 0, duration: 1.3, ease: 'expo.out', scrollTrigger: hasST ? { trigger: root, start: 'top 85%', once: true } : undefined, clearProps: 'transform,opacity' });
  })();

  /* =================================================================
     2. ABOUT — statement lights up word by word while scrolling
     ================================================================= */
  (function statement() {
    var h = document.querySelector('[data-lit]');
    if (!h) return;
    (function split(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (ch) {
        if (ch.nodeType === 3) {
          var frag = document.createDocumentFragment();
          ch.textContent.split(/(\s+)/).forEach(function (w) {
            if (!w) return;
            if (/^\s+$/.test(w)) { frag.appendChild(document.createTextNode(w)); return; }
            var s = document.createElement('span'); s.className = 'hp-word'; s.textContent = w; frag.appendChild(s);
          });
          node.replaceChild(frag, ch);
        } else if (ch.nodeType === 1) { split(ch); }
      });
    })(h);
    var words = $$('.hp-word', h);
    if (!hasST || reduce) { words.forEach(function (w) { w.style.opacity = 1; }); return; }
    ScrollTrigger.create({
      trigger: h, start: 'top 85%', end: 'bottom 45%', scrub: true,
      onUpdate: function (self) {
        var lit = self.progress * words.length;
        words.forEach(function (w, i) { w.style.opacity = Math.max(.18, Math.min(1, lit - i + .18)); });
      }
    });
  })();
  (function counters() {
    var els = $$('.about-stat-value');
    if (!els.length || reduce || !('IntersectionObserver' in window)) return;
    els.forEach(function (el) { el.textContent = '0' + (el.dataset.suffix || ''); });
    var io = new IntersectionObserver(function (en) {
      en.forEach(function (e) {
        if (!e.isIntersecting) return; io.unobserve(e.target);
        var el = e.target, to = parseInt(el.dataset.target, 10) || 0, suf = el.dataset.suffix || '', t0 = null;
        (function step(now) {
          if (!t0) t0 = now; var p = Math.min((now - t0) / 1800, 1), v = Math.round((1 - Math.pow(1 - p, 3)) * to);
          el.textContent = v + suf; if (p < 1) requestAnimationFrame(step);
        })(performance.now());
      });
    }, { threshold: .5 });
    els.forEach(function (el) { io.observe(el); });
  })();


  /* =================================================================
     5. CASE STUDIES — pinned horizontal scroll on desktop
     ================================================================= */
  (function caseStudies() {
    var section = document.getElementById('case-studies'), track = document.getElementById('csCardsTrack');
    if (!section || !track || !hasST) return;
    var bar = document.getElementById('hpCsBar'), now = document.getElementById('hpCsNow');
    var cards = track.children.length;

    function alignCsTrack() {
      if (window.innerWidth > 1024) {
        var head = section.querySelector('.hp-cs__head');
        if (head && track) {
          var left = head.getBoundingClientRect().left;
          if (left > 0) {
            track.style.paddingLeft = left + 'px';
          }
        }
      } else {
        track.style.paddingLeft = '';
      }
    }

    ScrollTrigger.matchMedia({
      '(min-width: 1025px)': function () {
        alignCsTrack();
        window.addEventListener('resize', alignCsTrack);
        var dist = function () { return Math.max(0, track.scrollWidth - window.innerWidth); };
        var getHeaderOffset = function () {
          var h = document.querySelector('.db-header');
          return (h ? h.offsetHeight : 72) + 24;
        };
        var tw = gsap.to(track, {
          x: function () { return -dist(); }, ease: 'none',
          scrollTrigger: {
            trigger: section.querySelector('.hp-cs__pin'),
            start: function () { return 'top top+=' + getHeaderOffset(); },
            end: function () { return '+=' + dist(); },
            pin: true, scrub: 0.8, invalidateOnRefresh: true, anticipatePin: 1,
            onUpdate: function (self) {
              if (bar) bar.style.transform = 'scaleX(' + self.progress + ')';
              if (now) now.textContent = String(Math.min(cards, 1 + Math.round(self.progress * (cards - 1)))).padStart(2, '0');
            }
          }
        });
        // cards drift in depth as they pass
        $$('.hp-cs__card', track).forEach(function (c) {
          gsap.fromTo(c, { rotateY: -8, z: -40 }, { rotateY: 0, z: 0, ease: 'none', scrollTrigger: { trigger: c, containerAnimation: tw, start: 'left right', end: 'left 55%', scrub: true } });
        });
        // drag the cards with the mouse: moves the page by the same distance
        var dx0 = null, lastX = 0, dragged = false, pinEl = section.querySelector('.hp-cs__pin');
        function down(e) { if (e.pointerType !== 'mouse' || e.button !== 0) return; dx0 = e.clientX; lastX = e.clientX; dragged = false; }
        function move(e) {
          if (dx0 === null) return;
          var d = e.clientX - lastX; lastX = e.clientX;
          if (!dragged && Math.abs(e.clientX - dx0) > 6) { dragged = true; pinEl.classList.add('is-drag'); }
          if (dragged) window.scrollTo({ top: window.scrollY - d, behavior: 'instant' });
        }
        function up() { dx0 = null; setTimeout(function () { dragged = false; pinEl.classList.remove('is-drag'); }, 0); }
        function stopClick(e) { if (dragged) { e.preventDefault(); e.stopPropagation(); } }
        track.addEventListener('pointerdown', down); window.addEventListener('pointermove', move); window.addEventListener('pointerup', up);
        track.addEventListener('click', stopClick, true);
        track.addEventListener('dragstart', function (e) { e.preventDefault(); });
        return function () {
          gsap.set(track, { clearProps: 'transform' });
          track.style.paddingLeft = '';
          window.removeEventListener('resize', alignCsTrack);
          track.removeEventListener('pointerdown', down); window.removeEventListener('pointermove', move); window.removeEventListener('pointerup', up);
          track.removeEventListener('click', stopClick, true);
        };
      }
    });
    window.addEventListener('load', function () { alignCsTrack(); ScrollTrigger.refresh(); });
  })();



  /* =================================================================
     DRAG TO SLIDE — every sideways row can be moved with the mouse
     (touch already swipes natively)
     ================================================================= */
  function dragScroll(el) {
    if (!el || el.dataset.drag) return; el.dataset.drag = '1'; el.classList.add('hp-drag');
    var x0 = null, s0 = 0, moved = false;
    el.addEventListener('pointerdown', function (e) {
      if (e.pointerType !== 'mouse' || e.button !== 0 || el.scrollWidth <= el.clientWidth + 2) return;
      x0 = e.clientX; s0 = el.scrollLeft; moved = false;
    });
    window.addEventListener('pointermove', function (e) {
      if (x0 === null) return;
      var d = e.clientX - x0;
      if (!moved && Math.abs(d) > 6) { moved = true; el.classList.add('is-drag'); }
      if (moved) el.scrollLeft = s0 - d;
    });
    window.addEventListener('pointerup', function () {
      if (x0 === null) return; x0 = null;
      if (moved) {
        el.classList.remove('is-drag');
        // settle on the nearest card
        var kids = Array.prototype.slice.call(el.children.length === 1 ? el.children[0].children : el.children), best = 0, bestD = 1e9, pad = parseFloat(getComputedStyle(el).paddingLeft) || 0;
        var er = el.getBoundingClientRect().left;
        kids.forEach(function (k) { var pos = k.getBoundingClientRect().left - er + el.scrollLeft - pad; var dd = Math.abs(pos - el.scrollLeft); if (dd < bestD) { bestD = dd; best = pos; } });
        el.scrollTo({ left: best, behavior: 'smooth' });
        setTimeout(function () { moved = false; }, 0);
      }
    });
    el.addEventListener('click', function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); } }, true);
    el.addEventListener('dragstart', function (e) { e.preventDefault(); });
  }

  /* hero (phones): the three story cards move into a swipe row under the globe */
  (function heroCards() {
    $$('.dbh-stage').forEach(function (stage) {
    var cards = Array.prototype.slice.call(stage.querySelectorAll('.dbh-card-pos'));
    if (!cards.length) return;
    var row = document.createElement('div'); row.className = 'hp-hcards';
    stage.parentNode.insertBefore(row, stage.nextSibling);
    var mq = window.matchMedia('(max-width: 640px)');
    function place() {
      if (mq.matches) {
        // order: search → WhatsApp → booked
        ['--a', '--c', '--b'].forEach(function (s) { var c = stage.parentNode.querySelector('.dbh-card-pos' + s); if (c) row.appendChild(c); });
      } else {
        cards.forEach(function (c) { if (c.parentNode !== stage) stage.appendChild(c); });
      }
    }
    place();
    if (mq.addEventListener) mq.addEventListener('change', place); else mq.addListener(place);
    dragScroll(row);
    });
  })();

  ['.hp-cs__viewport', '.hp-in__grid'].forEach(function (s) { dragScroll(document.querySelector(s)); });

  /* =================================================================
     CLIENTS — moving logo rows you can grab and throw
     ================================================================= */
  (function clients() {
    var box = document.querySelector('.hp-cl__rows');
    if (!box) return;
    var rows = $$('.hp-cl__row', box).map(function (r, i) { return { el: r, x: 0, dir: i % 2 ? 1 : -1, speed: i % 2 ? 34 : 40 }; });
    var drag = null, hover = false, vel = 0, last = performance.now(), visible = true;
    rows.forEach(function (r) { if (r.dir > 0) r.x = -r.el.scrollWidth / 2; });
    function wrap(r) { var half = r.el.scrollWidth / 2; if (!half) return; while (r.x <= -half) r.x += half; while (r.x > 0) r.x -= half; }
    function tick(now) {
      var dt = Math.min(64, now - last) / 1000; last = now;
      rows.forEach(function (r) {
        if (!drag) r.x += (reduce || hover ? 0 : r.dir * r.speed * dt) + vel * dt * (r.dir < 0 ? 1 : 1);
        wrap(r); r.el.style.transform = 'translate3d(' + r.x + 'px,0,0)';
      });
      if (!drag) vel *= 0.92;
      if (visible) requestAnimationFrame(tick);
    }
    box.addEventListener('mouseenter', function () { hover = true; });
    box.addEventListener('mouseleave', function () { hover = false; });
    box.addEventListener('pointerdown', function (e) { drag = { x: e.clientX, t: performance.now() }; vel = 0; box.classList.add('is-drag'); if (box.setPointerCapture) box.setPointerCapture(e.pointerId); });
    box.addEventListener('pointermove', function (e) {
      if (!drag) return;
      var d = e.clientX - drag.x, now = performance.now();
      rows.forEach(function (r) { r.x += d; wrap(r); r.el.style.transform = 'translate3d(' + r.x + 'px,0,0)'; });
      vel = d / Math.max(1, now - drag.t) * 1000; drag.x = e.clientX; drag.t = now;
    });
    function end() { if (!drag) return; drag = null; box.classList.remove('is-drag'); vel = Math.max(-2500, Math.min(2500, vel)); }
    box.addEventListener('pointerup', end); box.addEventListener('pointercancel', end);
    box.addEventListener('dragstart', function (e) { e.preventDefault(); });
    if ('IntersectionObserver' in window) new IntersectionObserver(function (en) { var v = en[0].isIntersecting; if (v && !visible) { visible = true; last = performance.now(); requestAnimationFrame(tick); } visible = v; }).observe(box);
    requestAnimationFrame(tick);
  })();

  /* =================================================================
     6. FAQ — 2-column accordion
     ================================================================= */
  (function faq() {
    var box = document.getElementById('hpFq');
    if (!box) return;
    var items = box.querySelectorAll('.hp-fq__item');
    items.forEach(function (item) {
      var trigger = item.querySelector('.hp-fq__trigger');
      if (!trigger) return;
      trigger.addEventListener('click', function () {
        var isOpen = item.classList.contains('is-open');
        items.forEach(function (other) {
          other.classList.remove('is-open');
          var otherTrigger = other.querySelector('.hp-fq__trigger');
          if (otherTrigger) otherTrigger.setAttribute('aria-expanded', 'false');
        });
        if (!isOpen) {
          item.classList.add('is-open');
          trigger.setAttribute('aria-expanded', 'true');
        }
      });
    });
  })();

  /* ---------- insights: thumbnails glide ---------- */
  if (hasST && !reduce) {
    $$('.hp-in__img img').forEach(function (im) {
      gsap.fromTo(im, { scale: 1.15, yPercent: -5 }, { yPercent: 5, ease: 'none', scrollTrigger: { trigger: im, start: 'top bottom', end: 'bottom top', scrub: true } });
    });
  }

  /* ---------- magnetic buttons (desktop) ---------- */
  if (fine && hasGsap && !reduce) {
    $$('.hp .hp-btn').forEach(function (b) {
      var xs = gsap.quickTo(b, 'x', { duration: .4, ease: 'power3' }), ys = gsap.quickTo(b, 'y', { duration: .4, ease: 'power3' });
      b.addEventListener('mousemove', function (e) { var r = b.getBoundingClientRect(); xs((e.clientX - r.left - r.width / 2) * .22); ys((e.clientY - r.top - r.height / 2) * .32); });
      b.addEventListener('mouseleave', function () { xs(0); ys(0); });
    });
  }
})();
</script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var section = document.getElementById('testi');
      if (!section) return;

      var testimonialsData = <?php echo json_encode($testimonials); ?>;
      var cards = section.querySelectorAll('.ts-card');

      if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        var header = document.getElementById('tsHeader');

        gsap.to(header, {
          opacity: 1, y: 0, duration: .9, ease: 'power3.out',
          scrollTrigger: { trigger: header, start: 'top 85%' }
        });

        cards.forEach(function (card, i) {
  gsap.fromTo(card,
    { opacity: 0, y: 40 },
    {
      opacity: 1, y: 0, duration: 1, delay: i * .12, ease: 'power3.out',
      scrollTrigger: { trigger: section, start: 'top 75%' }
    }
  );
  card.addEventListener('click', function () { openDrawer(i); });
});
      } else {
        section.querySelectorAll('.ts-reveal').forEach(function (el) { el.style.opacity = 1; });
        cards.forEach(function (card, i) {
          card.addEventListener('click', function () {
            openDrawer(i);
          });
        });
      }

(function initCardSlider() {
  var track = document.getElementById('tsCardsTrack');
  var viewport = track ? track.parentElement : null;
  var prevBtn = document.getElementById('tsPrev');
  var nextBtn = document.getElementById('tsNext');
  var dots = section.querySelectorAll('.ts-pagination span');
  if (!track || !viewport) return;

  var realCards = Array.prototype.slice.call(track.children);
  var total = realCards.length;
  if (total === 0) return;

  function visibleCount() {
    return window.innerWidth <= 640 ? 1 : (window.innerWidth <= 1024 ? 2 : 3);
  }
  var visible = visibleCount();

  // Clone helper — strips the reveal-hidden state so clones render immediately.
  function makeClone(card) {
    var clone = card.cloneNode(true);
    clone.classList.remove('ts-reveal');
    clone.style.opacity = '1';
    clone.style.transform = 'none';
    clone.setAttribute('aria-hidden', 'true');
    // copies used for the endless loop open the same story as the original card
    clone.addEventListener('click', function () { openDrawer(parseInt(card.getAttribute('data-index'), 10)); });
    return clone;
  }

  var clonesEnd = realCards.slice(0, visible).map(makeClone);
  var clonesStart = realCards.slice(-visible).map(makeClone);
  clonesStart.forEach(function (c) { track.insertBefore(c, track.firstChild); });
  clonesEnd.forEach(function (c) { track.appendChild(c); });

  var index = visible;
  var animating = false;

  function cardStep() {
    var card = track.children[0];
    var style = getComputedStyle(track);
    var gap = parseFloat(style.gap || style.columnGap || 0);
    return card.getBoundingClientRect().width + gap;
  }

  function setPosition(withTransition) {
    var step = cardStep();
    track.style.transition = withTransition ? 'transform .5s var(--ts-ease)' : 'none';
    track.style.transform = 'translateX(-' + (index * step) + 'px)';
  }

  function updateDots() {
    var realIndex = ((index - visible) % total + total) % total;
    dots.forEach(function (d, i) { d.classList.toggle('active', i === (realIndex % dots.length)); });
  }

  function goTo(newIndex) {
    if (animating) return;
    animating = true;
    index = newIndex;
    setPosition(true);
    updateDots();
  }

  track.addEventListener('transitionend', function () {
    animating = false;
    if (index >= total + visible) {
      index -= total;
      setPosition(false);
    } else if (index < visible) {
      index += total;
      setPosition(false);
    }
  });

  if (prevBtn) prevBtn.addEventListener('click', function () { goTo(index - 1); resetAuto(); });
  if (nextBtn) nextBtn.addEventListener('click', function () { goTo(index + 1); resetAuto(); });

  var autoTimer;
  function resetAuto() {
    clearInterval(autoTimer);
    autoTimer = setInterval(function () { goTo(index + 1); }, 4000);
  }
  resetAuto();

  window.addEventListener('resize', function () {
    setPosition(false);
  });

  /* drag / swipe the cards with mouse or finger */
  var dragX = null, dragDx = 0, dragMoved = false, base = 0;
  viewport.addEventListener('pointerdown', function (e) {
    if (animating) return;
    dragX = e.clientX; dragDx = 0; dragMoved = false; base = index * cardStep();
    clearInterval(autoTimer);
  });
  window.addEventListener('pointermove', function (e) {
    if (dragX === null) return;
    dragDx = e.clientX - dragX;
    if (!dragMoved && Math.abs(dragDx) > 6) { dragMoved = true; viewport.classList.add('is-drag'); }
    if (dragMoved) { track.style.transition = 'none'; track.style.transform = 'translateX(' + (-base + dragDx) + 'px)'; }
  });
  window.addEventListener('pointerup', function () {
    if (dragX === null) return;
    dragX = null; viewport.classList.remove('is-drag');
    if (dragMoved) {
      var steps = Math.round(-dragDx / cardStep());
      if (steps === 0 && Math.abs(dragDx) > 50) steps = dragDx < 0 ? 1 : -1;
      if (steps) { goTo(index + steps); } else { setPosition(true); }
    }
    resetAuto();
  });
  // a drag must not also open the story drawer
  viewport.addEventListener('click', function (e) { if (dragMoved) { e.stopPropagation(); e.preventDefault(); dragMoved = false; } }, true);

  setPosition(false);
  updateDots();
})();
      var overlay = document.getElementById('ts-overlay');
      var drawer = document.getElementById('ts-drawer');
      var drawerScroll = document.getElementById('ts-drawer-scroll');
      var drawerVideo = document.getElementById('ts-drawer-video');
      var drawerTag = document.getElementById('ts-drawer-tag');
      var drawerTitle = document.getElementById('ts-drawer-title');
      var drawerTagline = document.getElementById('ts-drawer-tagline');
      var drawerQuote = document.getElementById('ts-drawer-quote');
      var drawerAuthor = document.getElementById('ts-drawer-author');

      var drawerSite = document.getElementById('ts-drawer-site');
     
      var drawerPrev = document.getElementById('ts-drawer-prev');
      var drawerNext = document.getElementById('ts-drawer-next');
      var progressBar = document.getElementById('ts-drawer-progress-bar');

      var activeIndex = -1;

      function openDrawer(index) {
        if (index < 0 || index >= testimonialsData.length) return;
        activeIndex = index;
        populateDrawer(testimonialsData[index]);

        drawerPrev.disabled = index === 0;
        drawerNext.disabled = index === testimonialsData.length - 1;

        overlay.classList.add('is-open');
        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        document.body.classList.add('ts-lock');
      }

function populateDrawer(data) {
  drawerScroll.scrollTop = 0;
  progressBar.style.width = '0%';

  var drawerImage = document.getElementById('ts-drawer-image');
  var drawerYt = document.getElementById('ts-drawer-yt');
  var ytMatch = data.video && data.video.match(/(?:youtube\.com\/embed\/|youtu\.be\/|v=)([A-Za-z0-9_-]{11})/);

  drawerVideo.pause();
  drawerVideo.style.display = 'none';
  drawerImage.style.display = 'none';
  drawerYt.style.display = 'none';
  drawerYt.src = '';

  if (ytMatch) {
    drawerYt.style.display = '';
    drawerYt.src = 'https://www.youtube.com/embed/' + ytMatch[1] + '?autoplay=1&mute=1';
  } else if (data.video) {
    drawerVideo.style.display = '';
    var videoSource = drawerVideo.querySelector('source');
    videoSource.src = data.video;
    drawerVideo.load();
    var p = drawerVideo.play();
    if (p !== undefined) p.catch(function () {});
  } else {
    drawerImage.style.display = '';
    var drawerHeroImg = data.hero_image || data.hero || data.photo || '';
    drawerImage.src = drawerHeroImg;
    drawerImage.alt = data.name;
  }

  drawerTag.textContent = data.tag;
  drawerTitle.textContent = data.name;
  var drawerSubtitle = document.getElementById('ts-drawer-subtitle');
  if (drawerSubtitle) {
    drawerSubtitle.textContent = data.title;
  }
  drawerTagline.textContent = data.tagline;

  if (data.site) {
    drawerSite.href = data.site;
    drawerSite.style.display = '';
  } else {
    drawerSite.href = '#';
    drawerSite.style.display = 'none';
  }

 
  drawerQuote.innerHTML = '&ldquo;' + data.quote + '&rdquo;';
  drawerAuthor.textContent = '— ' + data.name;



}

      function closeDrawer() {
  overlay.classList.remove('is-open');
  drawer.classList.remove('is-open');
  drawer.setAttribute('aria-hidden', 'true');
  document.body.classList.remove('ts-lock');
  if (drawerVideo) drawerVideo.pause();
  var drawerYt = document.getElementById('ts-drawer-yt');
  if (drawerYt) drawerYt.src = '';
}

      var drawerCloseBtn = document.getElementById('ts-drawer-close');
      if (drawerCloseBtn) drawerCloseBtn.addEventListener('click', closeDrawer);
      if (overlay) overlay.addEventListener('click', closeDrawer);

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && drawer.classList.contains('is-open')) closeDrawer();
      });

      if (drawerScroll && progressBar) {
        drawerScroll.addEventListener('scroll', function () {
          var max = drawerScroll.scrollHeight - drawerScroll.clientHeight;
          var pct = max > 0 ? (drawerScroll.scrollTop / max) * 100 : 0;
          progressBar.style.width = pct + '%';
        });
      }

      if (drawerPrev) {
        drawerPrev.addEventListener('click', function () {
          if (activeIndex <= 0) return;
          activeIndex -= 1;
          populateDrawer(testimonialsData[activeIndex]);
          drawerPrev.disabled = activeIndex === 0;
          drawerNext.disabled = activeIndex === testimonialsData.length - 1;
        });
      }

      if (drawerNext) {
        drawerNext.addEventListener('click', function () {
          if (activeIndex >= testimonialsData.length - 1) return;
          activeIndex += 1;
          populateDrawer(testimonialsData[activeIndex]);
          drawerPrev.disabled = activeIndex === 0;
          drawerNext.disabled = activeIndex === testimonialsData.length - 1;
        });
      }

      // Smooth scroll to testimonials and clean URL query parameter
      document.querySelectorAll('.ft-testimonials-link').forEach(function(link) {
        link.addEventListener('click', function(e) {
          var target = document.getElementById('testi');
          if (target) {
            var isHomepage = window.location.pathname.indexOf('index.php') !== -1 || 
                             window.location.pathname === '/' || 
                             window.location.pathname === '/';
            if (isHomepage) {
              e.preventDefault();
              target.scrollIntoView({ behavior: 'smooth' });
            }
          }
        });
      });

      var urlParams = new URLSearchParams(window.location.search);
      if (urlParams.get('scroll') === 'testi') {
        var target = document.getElementById('testi');
        if (target) {
          setTimeout(function() {
            target.scrollIntoView({ behavior: 'smooth' });
            // Clean the URL bar parameter without reloading
            history.replaceState(null, '', window.location.pathname);
          }, 300);
        }
      }

    });
  </script>

<?php include 'footer.php'; ?>
</body>
</html>