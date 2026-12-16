<?php
/**
 * case-studies-detail.php — v2 (modern redesign)
 *
 * Layout, top to bottom:
 *   1. Immersive hero  — full-bleed image, breadcrumb, title, CTAs, glass facts bar.
 *                        Separate MOBILE banner supported (see below).
 *   2. Story           — sticky project sidebar + section index (desktop),
 *                        sticky chip nav (mobile), numbered sections:
 *                        Overview · Challenge · Requirements · Solution ·
 *                        Under the hood · Results (with count-up stats)
 *   3. Gallery         — browser-frame screenshots, hover-scroll, lightbox
 *   4. Next project    — big link to the next case study
 *   5. More work + CTA
 *
 * MOBILE HERO BANNER (optional, per case study in case-studies-data.php):
 *   'heroImageMobile' => URL of a portrait image (recommended 1080 x 1350, webp).
 *                        Shown on screens up to 767px wide. Falls back to 'heroImage'.
 *   'heroFocus'       => CSS object-position for the desktop image, e.g. 'center 30%'.
 *   'heroFocusMobile' => object-position for the mobile image, e.g. '65% center'.
 *                        Useful when you reuse the desktop image and need to keep
 *                        the important part (e.g. the laptop screen) in frame.
 *
 * Every section only renders when its data exists, so short case studies
 * (like Hulul Kitchen) and long ones (SNIMS, Elite) both look complete.
 */
include 'case-studies-data.php';

// Get the case study ID from rewrite query parameter or current WordPress post slug
$id = isset($_GET['id']) ? trim($_GET['id']) : '';
if (empty($id)) {
    global $post;
    if (isset($post) && !empty($post->post_name)) {
        $id = $post->post_name;
    }
}

if (empty($id) || !isset($caseStudies[$id])) {
    wp_safe_redirect(home_url('/case-studies/'));
    exit;
}

$cs = $caseStudies[$id];
$active_page = 'case-studies';

if (!function_exists('csd_e')) {
    function csd_e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
}

if (!function_exists('csd_inst_icon')) {
    function csd_inst_icon($idx) {
        switch ($idx) {
            case 1:
                return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>';
            case 2:
                return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>';
            case 3:
                return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>';
            case 4:
                return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';
            default:
                return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 15h10"/><path d="M7 9h10"/></svg>';
        }
    }
}

/* ---------- Derived values ---------- */
$heroDesktop     = $cs['heroImage'];
$heroMobile      = !empty($cs['heroImageMobile']) ? $cs['heroImageMobile'] : $cs['heroImage'];
$heroFocus       = !empty($cs['heroFocus']) ? $cs['heroFocus'] : 'center center';
$heroFocusMobile = !empty($cs['heroFocusMobile']) ? $cs['heroFocusMobile'] : $heroFocus;

$subParts    = !empty($cs['subtitle']) ? array_map('trim', explode('|', $cs['subtitle'])) : [];
$projectType = !empty($subParts[0]) ? $subParts[0] : 'Website Design & Development';
$location    = !empty($subParts[1]) ? $subParts[1] : '';

$siteHost = '';
if (!empty($cs['site'])) {
    $siteHost = preg_replace('/^www\./', '', (string) parse_url($cs['site'], PHP_URL_HOST));
}

// Project Facts values
$client     = !empty($cs['client']) ? $cs['client'] : $cs['title'];
$about      = !empty($cs['about']) ? $cs['about'] : '';
$aboutLabel = !empty($cs['aboutLabel']) ? $cs['aboutLabel'] : ('About ' . (!empty($cs['shortName']) ? $cs['shortName'] : $cs['title']));
$since      = !empty($cs['since']) ? $cs['since'] : '';
$services   = !empty($cs['services']) ? $cs['services'] : $projectType;
$platform   = !empty($cs['platform']) ? $cs['platform'] : (!empty($cs['technologies']) ? $cs['technologies'] : '');

$liveSitesList = [];
if (!empty($cs['liveSites']) && is_array($cs['liveSites'])) {
    $liveSitesList = $cs['liveSites'];
} elseif (!empty($cs['site'])) {
    $liveSitesList = [
        [
            'title'  => $cs['title'],
            'url'    => $cs['site'],
            'domain' => $siteHost ? $siteHost : $cs['site']
        ]
    ];
}

$overview  = !empty($cs['intro']) ? $cs['intro'] : '';
$challenge = !empty($cs['challenge']) ? $cs['challenge'] : '';

// Technologies: a comma list becomes pills, a sentence stays a paragraph
$techPills = [];
$techText  = '';
if (!empty($cs['technologies'])) {
    $t = trim($cs['technologies']);
    if (strpos($t, '.') === false && strpos($t, ',') !== false) {
        $techPills = array_filter(array_map('trim', explode(',', $t)));
    } else {
        $techText = $t;
    }
}

$gallery = !empty($cs['gallery']) ? array_values(array_filter($cs['gallery'])) : [];
$featuredShot = !empty($gallery[0]) ? $gallery[0] : '';
$galleryRest  = count($gallery) > 1 ? array_slice($gallery, 1) : [];

$galleryUrls   = !empty($cs['galleryUrls']) ? $cs['galleryUrls'] : [];
$galleryTitles = !empty($cs['galleryTitles']) ? $cs['galleryTitles'] : [];

$featuredUrl   = !empty($galleryUrls[0]) ? $galleryUrls[0] : ($siteHost ? $siteHost : $cs['title']);
$featuredTitle = !empty($galleryTitles[0]) ? $galleryTitles[0] : '';

// Section index (only sections that have content)
$toc = [];
if (!empty($cs['storySections'])) {
    $toc['overview'] = 'About the project';
    if (!empty($cs['gallery']))                                                $toc['websites']       = 'The BMH Institutions';
    if (!empty($client) || !empty($services))                                  $toc['facts']          = 'Project details';
    if (!empty($cs['storySections']['relationship']))                          $toc['relationship']   = 'How it started';
    if (!empty($cs['storySections']['group']))                                 $toc['group']          = 'Group expansion';
    if (!empty($cs['storySections']['institutions']) && empty($cs['gallery']))  $toc['institutions']   = 'What we look after';
    if (!empty($cs['storySections']['infrastructure']))                        $toc['infrastructure'] = 'Domains & email';
} else {
    $toc['overview'] = 'About the project';
    if (!empty($featuredShot))                           $toc['website']      = 'Live website';
    if (!empty($client) || !empty($services))           $toc['facts']        = 'Project details';
    if ($challenge)                                      $toc['challenge']    = 'The Challenge';
    if (!empty($cs['requirements']))                     $toc['requirements'] = 'What the business needed';
    if (!empty($cs['solution']))                         $toc['solution']     = 'What we built';
    if ($techText || $techPills)                         $toc['tech']         = 'Technologies Used';
    if (!empty($cs['results']) || !empty($cs['stats']))  $toc['results']      = 'What changed after launch';
    if (!empty($galleryRest))                            $toc['gallery']      = 'Inside the project';
}
$tocNum = array_flip(array_keys($toc));
if (!function_exists('csd_num')) {
    function csd_num($key, $tocNum) { return str_pad($tocNum[$key] + 1, 2, '0', STR_PAD_LEFT); }
}

// Next project + other projects
$ids    = array_keys($caseStudies);
$pos    = array_search($id, $ids, true);
$next   = count($ids) > 1 ? $caseStudies[$ids[($pos + 1) % count($ids)]] : null;
$others = array_filter($caseStudies, function ($c) use ($id) { return $c['id'] !== $id; });

$caseUrl = function ($caseId) { return esc_url(home_url('/case-studies/')) . csd_e($caseId); };

/* Project details: show a comma list as separate tags (presentation only). */
$csd_tags = function ($v) {
    $parts = is_array($v) ? $v : explode(',', (string) $v);
    $out = [];
    foreach ($parts as $p) {
        $p = trim(is_array($p) ? (isset($p['name']) ? $p['name'] : '') : (string) $p);
        if ($p === '') { continue; }
        $w = strtok($p, ' ');
        if ($w === strtolower($w)) { $p = ucfirst($p); } // "maintenance" -> "Maintenance"; leaves "cPanel" alone
        $out[] = $p;
    }
    return $out;
};

$ico = [
    'arrow'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
    'out'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>',
    'down'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>',
    'check'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>',
    'spark'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/></svg>',
    'code'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 16 4-4-4-4M6 8l-4 4 4 4M14.5 4l-5 16"/></svg>',
    'quote'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M9.6 5C6 6.6 3.5 9.9 3.5 14v5h6.6v-6.6H6.8c0-2.4 1.4-4.4 3.8-5.6L9.6 5zm10 0C16 6.6 13.5 9.9 13.5 14v5h6.6v-6.6h-3.3c0-2.4 1.4-4.4 3.8-5.6L19.6 5z"/></svg>',
    'zoom'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>',
    'close'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>',
    'f_info'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M10 21v-5h4v5"/><path d="M12 8v4M10 10h4"/></svg>',
    'f_layers' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2 10 5-10 5L2 7l10-5z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>',
    'f_stack'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 6.5h.01M7 17.5h.01"/></svg>',
    'f_globe'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
    'f_cal'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="m9 16 2 2 4-4"/></svg>',
];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!current_theme_supports('title-tag')): ?>
<title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : (csd_e($cs['title']) . ' — Case Study | Digibeat'); ?></title>
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="preload" as="image" href="<?php echo esc_url($heroDesktop); ?>" media="(min-width: 768px)">
<link rel="preload" as="image" href="<?php echo esc_url($heroMobile); ?>" media="(max-width: 767px)">
<script>if ('IntersectionObserver' in window) document.documentElement.classList.add('csd-js');</script>
<style>
  *, *::before, *::after { box-sizing: border-box; }

  :root {
    --cs-panel: #f6f7fb;
    --cs-ink: #0b1020;
    --cs-muted: #586178;
    --cs-line: #e6e8f0;
    --cs-accent: #3d5afe;
    --cs-accent-2: #7a6dff;
    --cs-accent-deep: #2337c9;
    --cs-accent-soft: rgba(61,90,254,0.07);
    --cs-mint: #00b57a;
    --cs-dark: #0b0c1a;
    --cs-header-h: 76px;
    --ease: cubic-bezier(.16,1,.3,1);

    --font-heading: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    --font-body: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    --font-mono: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
  }

  html { scroll-behavior: smooth; }
  html, body {
    max-width: 100%;
    background: #ffffff !important;
    color: var(--cs-ink);
    font-family: var(--font-body);
    margin: 0; padding: 0;
    -webkit-font-smoothing: antialiased;
  }
  /* Stops sideways scroll WITHOUT breaking sticky elements.
     (overflow-x:hidden on <body> turns it into a scroll box, which is what
     stopped the section index from staying pinned.) */
  html { overflow-x: hidden; }
  body { overflow-x: clip !important; overflow-y: visible !important; }
  body.csd-lock { overflow: hidden !important; }

  #cs-header-wrap {
    position: fixed; top: 0; left: 0; width: 100%;
    z-index: 1000; background: #ffffff;
    border-bottom: 1px solid var(--cs-line);
  }

  img, svg { max-width: 100%; height: auto; }
  h1, h2, h3, h4, h5 { font-family: var(--font-heading); margin: 0; }

  .csd-wrap { width: 100%; max-width: 1400px; margin: 0 auto; padding: 0 32px; }

  /* Reveal on scroll */
  .csd-js .csd-reveal { opacity: 0; transform: translateY(26px); transition: opacity .9s var(--ease), transform .9s var(--ease); transition-delay: var(--d, 0s); }
  .csd-js .csd-reveal.is-in { opacity: 1; transform: none; }

  /* Reading progress */
  .csd-progress { position: fixed; left: 0; right: 0; top: var(--cs-header-h); height: 3px; z-index: 999; pointer-events: none; }
  .csd-progress span { display: block; height: 100%; transform: scaleX(0); transform-origin: left; background: linear-gradient(90deg, var(--cs-accent-2), var(--cs-accent), var(--cs-mint)); }

  /* Buttons */
  .csd-btn {
    display: inline-flex; align-items: center; gap: 10px;
    padding: 15px 26px; border-radius: 999px;
    font-family: var(--font-heading); font-weight: 700; font-size: 15px;
    text-decoration: none; white-space: nowrap; cursor: pointer; border: 1px solid transparent;
    transition: transform .25s var(--ease), background .2s ease, border-color .2s ease, color .2s ease, box-shadow .25s ease;
  }
  .csd-btn svg { width: 17px; height: 17px; flex-shrink: 0; transition: transform .25s var(--ease); }
  .csd-btn:hover { transform: translateY(-2px); }
  .csd-btn:hover svg { transform: translateX(3px); }
  .csd-btn--primary { background: var(--cs-accent); color: #fff; box-shadow: 0 14px 30px -12px rgba(61,90,254,.7); }
  .csd-btn--primary:hover { background: var(--cs-accent-deep); }
  .csd-btn--glass { background: rgba(255,255,255,.1); color: #fff; border-color: rgba(255,255,255,.28); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); }
  .csd-btn--glass:hover { background: rgba(255,255,255,.18); }
  .csd-btn--glass:hover svg { transform: translateY(3px); }
  .csd-btn--ink { background: var(--cs-ink); color: #fff; }
  .csd-btn--ink:hover { background: var(--cs-accent); }
  .csd-btn--line { background: #fff; color: var(--cs-ink); border-color: var(--cs-line); }
  .csd-btn--line:hover { border-color: var(--cs-accent); color: var(--cs-accent); }
  .csd-btn--white { background: #fff; color: var(--cs-ink); }
  .csd-btn--white:hover { background: #eef1ff; }

  /* ================= HERO ================= */
  .csd-hero {
    position: relative; isolation: isolate; overflow: hidden;
    margin-top: var(--cs-header-h);
    min-height: calc(100vh - var(--cs-header-h));
    min-height: calc(100svh - var(--cs-header-h));
    display: flex; flex-direction: column; justify-content: flex-end;
    background: var(--cs-dark); color: #fff;
  }
  .csd-hero__media { position: absolute; inset: 0; z-index: -2; display: block; }
  .csd-hero__media img {
    width: 100%; height: 100%; max-width: none; display: block;
    object-fit: cover; object-position: center center;
    filter: brightness(0.70);
  }
  .csd-hero__shade {
    position: absolute; inset: 0; z-index: -1;
    background: linear-gradient(180deg, rgba(8,10,26,.30) 0%, rgba(8,10,26,.60) 100%);
  }
  /* Sizes scale with screen height so the facts bar is always visible on load */
  .csd-hero { --fit: 1; }
  .csd-hero__inner { padding-top: calc(clamp(24px, 7vh, 120px) * var(--fit)); padding-bottom: clamp(48px, 8vh, 84px); }
  .csd-hero__inner > * { animation: csd-up 1s var(--ease) both; }
  .csd-hero__inner > *:nth-child(2) { animation-delay: .1s; }
  .csd-hero__inner > *:nth-child(3) { animation-delay: .2s; }
  .csd-hero__inner > *:nth-child(4) { animation-delay: .3s; }
  .csd-hero__inner > *:nth-child(5) { animation-delay: .4s; }
  @keyframes csd-up { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: none; } }

  .csd-crumbs {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    font-family: var(--font-mono); font-size: 12px; letter-spacing: .12em; text-transform: uppercase;
    color: rgba(255,255,255,.65); margin-bottom: calc(clamp(10px, 2.6vh, 26px) * var(--fit));
  }
  .csd-crumbs a { color: inherit; text-decoration: none; transition: color .2s ease; }
  .csd-crumbs a:hover { color: #fff; }
  .csd-crumbs i { width: 18px; height: 1px; background: rgba(255,255,255,.4); display: inline-block; }
  .csd-crumbs span { color: #fff; }

  .csd-hero__chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: calc(clamp(10px, 2.2vh, 22px) * var(--fit)); }
  .csd-chip {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 7px 14px; border-radius: 999px;
    font-size: 12.5px; font-weight: 600; color: #fff;
    background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
    -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
  }
  .csd-chip--live::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--cs-mint); box-shadow: 0 0 0 4px rgba(0,181,122,.25); }

  .csd-hero h1 {
    font-size: calc(clamp(32px, min(6vw, 8.5vh), 80px) * var(--fit)); font-weight: 500;
    letter-spacing: -.03em; line-height: 1.15; padding-bottom: 0.12em;
    margin: 0 0 calc(clamp(10px, 2.4vh, 24px) * var(--fit)); color: #fff !important;
  }
  .csd-hero__tagline {
    font-size: max(14px, calc(clamp(15.5px, min(1.9vw, 2.7vh), 23px) * var(--fit))); line-height: 1.5;
    color: rgba(255,255,255,.82); max-width: 50ch; margin: 0 0 calc(clamp(14px, 3.4vh, 34px) * var(--fit));
  }
  .csd-hero__actions { display: flex; flex-wrap: wrap; gap: 12px; }
  .csd-hero__actions .csd-btn { padding: clamp(11px, 1.9vh, 15px) clamp(18px, 2vw, 26px); }


  .csd-hero__facts {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    margin-bottom: calc(clamp(12px, 2.8vh, 28px) * var(--fit)); border-radius: 20px; overflow: hidden;
    background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.16);
    -webkit-backdrop-filter: blur(16px); backdrop-filter: blur(16px);
    animation: csd-up .9s var(--ease) .25s both;
  }
  .csd-fact { padding: clamp(10px, 2vh, 18px) 22px; min-width: 0; box-shadow: -1px 0 0 rgba(255,255,255,.12), 0 -1px 0 rgba(255,255,255,.12); }
  .csd-fact span { display: block; font-family: var(--font-mono); font-size: 11px; letter-spacing: .13em; text-transform: uppercase; color: rgba(255,255,255,.55); margin-bottom: 6px; }
  .csd-fact b { display: block; font-family: var(--font-heading); font-size: 15px; font-weight: 600; color: #fff; line-height: 1.35; overflow-wrap: anywhere; }
  .csd-fact a { color: #fff; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
  .csd-fact a svg { width: 14px; height: 14px; }
  .csd-fact a:hover { color: #b3c0ff; }

  /* ================= MOBILE SECTION NAV ================= */
  .csd-mnav {
    display: none; position: sticky; top: var(--cs-header-h); z-index: 50;
    background: rgba(255,255,255,.92); -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--cs-line);
  }
  .csd-mnav__track { display: flex; gap: 8px; overflow-x: auto; padding: 12px 20px; scrollbar-width: none; }
  .csd-mnav__track::-webkit-scrollbar { display: none; }
  .csd-mnav a {
    flex: 0 0 auto; padding: 8px 14px; border-radius: 999px;
    font-size: 13.5px; font-weight: 600; color: var(--cs-muted); text-decoration: none;
    border: 1px solid var(--cs-line); background: #fff; transition: all .2s ease;
  }
  .csd-mnav a.is-active { background: var(--cs-ink); border-color: var(--cs-ink); color: #fff; }

  /* ================= STORY LAYOUT ================= */
  .csd-layout {
    display: grid; grid-template-columns: 290px minmax(0, 1fr); gap: 72px;
    padding-top: 100px; padding-bottom: 110px; align-items: start;
  }
  .csd-side {
    align-self: stretch;
    display: flex;
    flex-direction: column;
    gap: 24px;
  }
  .csd-side__card { border: 1px solid var(--cs-line); border-radius: 22px; padding: 18px 18px 22px; background: linear-gradient(180deg, #fafbff, #fff); }
  .csd-side__thumb { border-radius: 14px; overflow: hidden; background: var(--cs-panel); margin-bottom: 18px; border: 1px solid var(--cs-line); }
  .csd-side__thumb img { width: 100%; height: auto; display: block; }
  .csd-side dl { margin: 0; padding: 0 4px; display: grid; gap: 14px; }
  .csd-side dt { font-family: var(--font-mono); font-size: 11px; letter-spacing: .13em; text-transform: uppercase; color: #8a91a5; }
  .csd-side dd { margin: 3px 0 0; font-size: 14.5px; font-weight: 600; color: var(--cs-ink); line-height: 1.45; }
  .csd-side .csd-btn { width: 100%; justify-content: center; margin-top: 20px; padding: 13px 20px; font-size: 14.5px; }

  .csd-toc {
    position: sticky;
    top: calc(var(--cs-header-h) + 32px);
    display: flex;
    flex-direction: column;
    border-left: 1px solid var(--cs-line);
  }
  .csd-toc a {
    position: relative; display: flex; align-items: center; gap: 12px;
    padding: 9px 16px; margin-left: -1px;
    font-size: 14px; font-weight: 500; color: var(--cs-muted); text-decoration: none;
    border-left: 2px solid transparent; transition: color .2s ease, border-color .2s ease, background .2s ease;
  }
  .csd-toc a span { font-family: var(--font-mono); font-size: 11.5px; color: #a3a9ba; transition: color .2s ease; }
  .csd-toc a:hover { color: var(--cs-ink); }
  .csd-toc a.is-active { color: var(--cs-ink); font-weight: 600; border-left-color: var(--cs-accent); background: linear-gradient(90deg, var(--cs-accent-soft), transparent); }
  .csd-toc a.is-active span { color: var(--cs-accent); }

  /* Short screens: trim the project card so the whole section list stays visible */
  .csd-article { min-width: 0; display: flex; flex-direction: column; gap: 104px; }
  .csd-sec { scroll-margin-top: calc(var(--cs-header-h) + 72px); }

  .csd-eyebrow {
    display: flex; align-items: center; gap: 10px; margin: 0 0 12px;
    font-family: var(--font-mono); font-size: 11.5px; letter-spacing: .12em; text-transform: uppercase; color: var(--cs-accent);
  }
  .csd-eyebrow b {
    display: grid; place-items: center; width: 26px; height: 26px; border-radius: 8px;
    background: var(--cs-accent); color: #fff; font-weight: 600; letter-spacing: 0; font-size: 10.5px;
  }
  .csd-h2 { font-size: clamp(20px, 2.1vw, 26px); font-weight: 700; letter-spacing: -.02em; line-height: 1.25; margin: 0 0 18px; color: var(--cs-ink); }
  .csd-details {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    margin: 0 0 32px; border: 1px solid var(--cs-line); border-radius: 18px; overflow: hidden; background: #fff;
  }
  .csd-details > div { padding: 16px 18px; min-width: 0; border-right: 1px solid var(--cs-line); border-bottom: 1px solid var(--cs-line); margin: 0 -1px -1px 0; }
  .csd-details span { display: block; font-family: var(--font-mono); font-size: 11px; letter-spacing: .13em; text-transform: uppercase; color: #8a91a5; margin-bottom: 5px; }
  .csd-details b { display: block; font-family: var(--font-heading); font-size: 14.5px; font-weight: 600; color: var(--cs-ink); line-height: 1.4; }
  .csd-details a { color: var(--cs-accent); text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
  .csd-details a svg { width: 13px; height: 13px; }
  .csd-details a:hover { text-decoration: underline; }
  .csd-lead { font-family: var(--font-heading); font-size: clamp(16px, 1.35vw, 18.5px); line-height: 1.6; font-weight: 500; letter-spacing: -.01em; color: var(--cs-ink); margin: 0; }

  /* Overview story cards */
  .csd-story { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-top: 40px; }
  .csd-story article {
    padding: 28px; border-radius: 22px; background: var(--cs-panel); border: 1px solid var(--cs-line);
    transition: transform .5s var(--ease), box-shadow .5s var(--ease), background .3s ease;
  }
  .csd-story article:hover { transform: translateY(-4px); background: #fff; box-shadow: 0 30px 60px -40px rgba(15,23,42,.4); }
  .csd-story h3 { font-size: 16.5px; font-weight: 700; letter-spacing: -.01em; line-height: 1.35; margin: 0 0 10px; color: var(--cs-ink); }
  .csd-story p { margin: 0; font-size: 15.5px; line-height: 1.75; color: var(--cs-muted); }

  /* Challenge */
  .csd-challenge {
    position: relative; overflow: hidden; isolation: isolate;
    padding: 44px 48px; border-radius: 26px;
    background: linear-gradient(135deg, #f2f3ff 0%, #f6fbff 55%, #f1fcf7 100%);
    border: 1px solid #e2e6ff;
  }
  .csd-challenge > svg { position: absolute; z-index: -1; right: 28px; top: 20px; width: 120px; height: 120px; color: rgba(61,90,254,.1); }
  .csd-challenge p { margin: 0; font-family: var(--font-heading); font-size: clamp(18px, 1.7vw, 22px); line-height: 1.65; font-weight: 500; color: var(--cs-ink); }

  /* Requirements */
  .csd-reqs { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .csd-reqs li {
    display: flex; gap: 14px; align-items: flex-start;
    padding: 20px; border: 1px solid var(--cs-line); border-radius: 18px; background: #fff;
    font-size: 15px; line-height: 1.6; color: var(--cs-muted);
    transition: border-color .25s ease, transform .4s var(--ease);
  }
  .csd-reqs li:hover { border-color: rgba(61,90,254,.4); transform: translateY(-3px); }
  .csd-reqs li:last-child:nth-child(odd) { grid-column: 1 / -1; }
  .csd-reqs .n { flex-shrink: 0; display: grid; place-items: center; width: 32px; height: 32px; border-radius: 10px; background: #eef0ff; color: var(--cs-accent); font-family: var(--font-mono); font-size: 12px; font-weight: 600; }

  /* Solution */
  .csd-sol { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .csd-sol li {
    position: relative; overflow: hidden; isolation: isolate;
    padding: 26px 24px 24px; border-radius: 22px; background: #fff; border: 1px solid var(--cs-line);
    font-size: 15.5px; line-height: 1.65; color: var(--cs-muted);
    transition: transform .5s var(--ease), box-shadow .5s var(--ease), border-color .3s ease;
  }
  .csd-sol li::before {
    content: ""; position: absolute; inset: 0; z-index: -1; opacity: 0; transition: opacity .3s ease;
    background: radial-gradient(340px circle at var(--mx, 50%) var(--my, 0%), rgba(61,90,254,.09), transparent 60%);
  }
  .csd-sol li:hover::before { opacity: 1; }
  .csd-sol li:hover { transform: translateY(-4px); border-color: rgba(61,90,254,.35); box-shadow: 0 30px 60px -40px rgba(30,40,120,.45); }
  .csd-sol li b { color: var(--cs-ink); font-weight: 700; }
  .csd-sol li:last-child:nth-child(odd) { grid-column: 1 / -1; }
  .csd-sol__top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
  .csd-sol__ic {
    display: grid; place-items: center; width: 42px; height: 42px; border-radius: 13px; color: #fff;
    background: linear-gradient(135deg, var(--cs-accent-2), var(--cs-accent));
    box-shadow: 0 12px 24px -12px rgba(61,90,254,.8); transition: transform .5s var(--ease);
  }
  .csd-sol__ic svg { width: 20px; height: 20px; }
  .csd-sol li:hover .csd-sol__ic { transform: rotate(-10deg) scale(1.08); }
  .csd-sol__n { font-family: var(--font-mono); font-size: 12px; color: #a3a9ba; letter-spacing: .08em; }

  /* Under the hood */
  .csd-tech {
    position: relative; overflow: hidden; isolation: isolate;
    display: flex; gap: 22px; align-items: flex-start;
    padding: 32px; border-radius: 24px; background: var(--cs-dark); color: #fff;
  }
  .csd-tech::before { content: ""; position: absolute; z-index: -1; width: 420px; height: 420px; right: -160px; top: -220px; border-radius: 50%; background: radial-gradient(circle, rgba(122,109,255,.55), transparent 65%); }
  .csd-tech__ic { flex-shrink: 0; display: grid; place-items: center; width: 50px; height: 50px; border-radius: 15px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.15); color: #b3abff; }
  .csd-tech__ic svg { width: 22px; height: 22px; }
  .csd-tech p { margin: 0; font-size: 16px; line-height: 1.75; color: rgba(255,255,255,.8); }
  .csd-tech__pills { display: flex; flex-wrap: wrap; gap: 8px; }
  .csd-tech__pills span { padding: 7px 14px; border-radius: 999px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); font-size: 13.5px; font-weight: 500; }

  /* Results: stats + list */
  .csd-stats {
    position: relative; overflow: hidden; isolation: isolate;
    display: grid; grid-template-columns: repeat(3, 1fr);
    border-radius: 26px; background: var(--cs-dark); margin-bottom: 22px;
  }
  .csd-stats::before { content: ""; position: absolute; z-index: -1; width: 560px; height: 560px; left: -200px; bottom: -360px; border-radius: 50%; background: radial-gradient(circle, rgba(61,90,254,.7), transparent 65%); }
  .csd-stats::after { content: ""; position: absolute; z-index: -1; width: 380px; height: 380px; right: -120px; top: -220px; border-radius: 50%; background: radial-gradient(circle, rgba(0,181,122,.35), transparent 65%); }
  .csd-stat { padding: 34px 28px; border-left: 1px solid rgba(255,255,255,.1); }
  .csd-stat:first-child { border-left: none; }
  .csd-stat__v {
    font-family: var(--font-heading); font-size: clamp(32px, 4vw, 52px); font-weight: 600;
    letter-spacing: -.045em; line-height: 1; font-variant-numeric: tabular-nums;
    background: linear-gradient(180deg, #fff 40%, #b3abff 100%);
    -webkit-background-clip: text; background-clip: text; color: transparent; -webkit-text-fill-color: transparent;
  }
  .csd-stat__l { margin-top: 12px; font-size: 14px; line-height: 1.5; color: rgba(255,255,255,.66); }

  .csd-stats.is-4 { grid-template-columns: repeat(4, 1fr); }
  .csd-stat__v.is-text { font-size: clamp(24px, 2.4vw, 36px); line-height: 1.15; }
  @media (max-width: 991px) {
    .csd-stats.is-4 { grid-template-columns: repeat(2, 1fr); }
    .csd-stats.is-4 .csd-stat:nth-child(3) { border-left: none; border-top: 1px solid rgba(255,255,255,.1); }
    .csd-stats.is-4 .csd-stat:nth-child(4) { border-top: 1px solid rgba(255,255,255,.1); }
  }
  @media (max-width: 600px) {
    .csd-stats.is-4 { grid-template-columns: 1fr; }
    .csd-stats.is-4 .csd-stat { border-left: none; border-top: 1px solid rgba(255,255,255,.1); }
    .csd-stats.is-4 .csd-stat:first-child { border-top: none; }
  }

  /* Prose block for story sections */
  .csd-prose-block { font-size: 16.5px; line-height: 1.8; color: #374151; }
  .csd-prose-block p { margin: 0 0 16px; }
  .csd-prose-block p:last-child { margin-bottom: 0; }
  .csd-prose-block strong { color: var(--cs-ink); font-weight: 700; }

  .csd-cta-textlink {
    display: inline-flex; align-items: center; gap: 8px; margin-top: 12px;
    font-size: 15.5px; font-weight: 700; color: var(--cs-accent); text-decoration: none;
    transition: gap .2s ease, color .2s ease;
  }
  .csd-cta-textlink:hover { color: var(--cs-accent-deep); gap: 12px; text-decoration: underline; }
  .csd-cta-textlink svg { width: 16px; height: 16px; flex-shrink: 0; }

  /* Institutions: Collage / Masonry Grid (tight, zero empty space) */
  .csd-inst-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
    align-items: start;
    margin-top: 28px;
  }
  .csd-inst-col {
    display: flex;
    flex-direction: column;
    gap: 22px;
  }
  .csd-inst-card {
    position: relative; overflow: hidden; isolation: isolate;
    padding: 28px 26px 24px; border-radius: 22px;
    background: #FFFFFF; border: 1px solid rgba(226, 232, 240, 0.9);
    box-shadow: 0 16px 36px -14px rgba(11, 19, 36, .1), 0 2px 6px -2px rgba(11, 19, 36, .04);
    display: flex; flex-direction: column;
    height: fit-content;
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
  }
  .csd-inst-card::before {
    content: ""; position: absolute; left: 0; top: 0; right: 0; height: 3.5px;
    background: linear-gradient(90deg, #3d5afe 0%, #00b4d8 100%);
    opacity: 0;
    transition: opacity .3s ease;
  }
  .csd-inst-card--featured::before,
  .csd-inst-card:hover::before {
    opacity: 1;
  }
  .csd-inst-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 24px 48px -18px rgba(61, 90, 254, .25), 0 4px 12px -2px rgba(11, 19, 36, .06);
    border-color: rgba(61, 90, 254, .3);
  }

  .csd-inst-card__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
  }
  .csd-inst-icon {
    width: 44px; height: 44px; border-radius: 12px;
    background: #F1F5F9; color: #334155;
    display: grid; place-items: center;
    flex-shrink: 0;
    transition: background .3s ease, color .3s ease, transform .3s ease;
  }
  .csd-inst-card:hover .csd-inst-icon {
    background: var(--csd-grad); color: #fff; transform: rotate(-8deg);
  }
  .csd-inst-card__num {
    font-family: var(--font-heading);
    font-size: 46px; font-weight: 700; line-height: 1; letter-spacing: -0.04em;
    color: transparent; -webkit-text-stroke: 1.5px #CBD5E1;
    transition: -webkit-text-stroke-color .3s ease;
    user-select: none;
  }
  .csd-inst-card:hover .csd-inst-card__num {
    -webkit-text-stroke-color: #818CF8;
  }

  .csd-inst-card h3 {
    font-size: 19px; font-weight: 700; color: var(--cs-ink);
    margin: 0 0 10px; letter-spacing: -0.015em;
    line-height: 1.35;
  }
  .csd-inst-card p {
    font-size: 14.5px; line-height: 1.68; color: var(--cs-muted);
    margin: 0 0 12px;
  }
  .csd-inst-card p:last-of-type {
    margin-bottom: 0;
  }
  .csd-inst-link {
    display: inline-flex; align-items: center; gap: 7px;
    margin-top: 16px; align-self: flex-start;
    padding: 8px 18px; border-radius: 999px;
    background: #ffffff; border: 1.5px solid #E2E8F0;
    color: var(--cs-accent); font-family: var(--font-heading);
    font-size: 13px; font-weight: 600; text-decoration: none;
    box-shadow: 0 1px 3px rgba(0,0,0,.03);
    transition: all .25s ease;
  }
  .csd-inst-card:hover .csd-inst-link {
    background: var(--cs-accent); color: #fff; border-color: var(--cs-accent);
    transform: translateY(-2px);
  }
  .csd-inst-link svg { width: 14px; height: 14px; flex-shrink: 0; }

  @media (max-width: 767px) {
    .csd-inst-grid { display: flex; flex-direction: column; gap: 16px; }
    .csd-inst-col { display: contents; }
    .csd-inst-card { order: var(--card-order); padding: 22px 18px 20px; }
    .csd-inst-card__num { font-size: 36px; }
    .csd-inst-icon { width: 40px; height: 40px; }
  }

  /* Live Websites Showcase: Alternating Zigzag Layout */
  .csd-web-rows {
    display: flex;
    flex-direction: column;
    gap: 36px;
    margin-top: 32px;
  }
  .csd-web-row {
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
    gap: 44px;
    align-items: center;
    background: #FFFFFF;
    border: 1px solid rgba(226, 232, 240, 0.95);
    border-radius: 24px;
    padding: 32px 36px;
    box-shadow: 0 16px 36px -16px rgba(11, 19, 36, .08), 0 2px 6px -2px rgba(11, 19, 36, .04);
    transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
  }
  .csd-web-row:hover {
    transform: translateY(-3px);
    box-shadow: 0 24px 48px -18px rgba(61, 90, 254, .2), 0 6px 16px -4px rgba(11, 19, 36, .06);
    border-color: rgba(61, 90, 254, .3);
  }
  .csd-web-row--reverse {
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
  }
  .csd-web-row--reverse .csd-web-row__media {
    order: 2;
  }
  .csd-web-row--reverse .csd-web-row__content {
    order: 1;
  }

  .csd-web-row__media .csd-shot {
    margin: 0;
    border-radius: 14px;
    overflow: hidden;
    background: #FFFFFF;
    border: 1px solid rgba(226, 232, 240, 0.9);
    box-shadow: 0 12px 28px -12px rgba(11, 19, 36, .12);
    transition: transform .3s ease;
  }
  .csd-web-row:hover .csd-web-row__media .csd-shot {
    transform: translateY(-2px);
  }
  .csd-web-row__media .csd-shot__view img {
    width: 100%;
    height: auto;
    display: block;
    aspect-ratio: 16 / 10;
    object-fit: cover;
    object-position: top center;
  }

  .csd-web-row__content {
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .csd-web-row__content h3 {
    font-size: 21px;
    font-weight: 700;
    color: var(--cs-ink);
    margin: 0 0 12px;
    line-height: 1.35;
    letter-spacing: -0.015em;
  }
  .csd-web-row__desc p {
    font-size: 15px;
    line-height: 1.7;
    color: var(--cs-muted);
    margin: 0 0 14px;
  }
  .csd-web-row__desc p:last-child {
    margin-bottom: 0;
  }

  @media (max-width: 900px) {
    .csd-web-rows {
      gap: 24px;
    }
    .csd-web-row,
    .csd-web-row--reverse {
      grid-template-columns: 1fr;
      gap: 22px;
      padding: 24px 20px;
    }
    .csd-web-row--reverse .csd-web-row__media {
      order: 1;
    }
    .csd-web-row--reverse .csd-web-row__content {
      order: 2;
    }
  }

  /* ================= BEFORE & AFTER STAGE (OVERLAPPING SHOWCASE) ================= */
  .csd-compare-group { margin-top: 48px; }
  .csd-compare-group:first-of-type { margin-top: 28px; }
  .csd-compare-group__title {
    font-size: 24px;
    font-weight: 700;
    color: var(--cs-ink);
    margin: 0 0 16px;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .csd-compare-group__title span {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 16px;
    background: #F1F5F9;
    border: 1px solid var(--cs-line);
    border-radius: 999px;
    font-size: 21px;
    font-weight: 600;
    color: #334155;
  }

  .csd-compare-stage {
    position: relative;
    border-radius: 0;
    overflow: visible;
    background: transparent;
    border: none;
    padding: 24px 0 36px;
    box-shadow: none;
  }

  .csd-compare-row {
    position: relative;
    display: grid;
    align-items: center;
  }

  /* Top: Before mockup on left, "| Before" on right */
  .csd-compare-row--before {
    grid-template-columns: minmax(0, 1.35fr) minmax(130px, 0.85fr);
    gap: 36px;
    z-index: 1;
  }

  /* Bottom: "After |" on left, After mockup on right with overlap */
  .csd-compare-row--after {
    grid-template-columns: minmax(130px, 0.85fr) minmax(0, 1.35fr);
    gap: 36px;
    z-index: 2;
    margin-top: -68px; /* Staggered overlap like the reference image */
  }

  /* Mockup Frame */
  .csd-compare-mockup {
    position: relative;
  }
  .csd-compare-card {
    position: relative;
    border-radius: 14px;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, 0.08);
    transition: transform .35s var(--ease), box-shadow .35s ease;
  }
  .csd-compare-card:hover {
    transform: translateY(-4px);
  }

  .csd-compare-mockup--before .csd-compare-card {
    box-shadow: 0 20px 42px -16px rgba(15, 23, 42, 0.2), 0 4px 12px -4px rgba(15, 23, 42, 0.08);
  }
  .csd-compare-mockup--after .csd-compare-card {
    box-shadow: 0 32px 64px -20px rgba(15, 23, 42, 0.28), 0 12px 24px -10px rgba(15, 23, 42, 0.14);
  }

  .csd-compare-card__bar {
    display: none;
  }

  .csd-compare-card__view {
    display: block;
    background: #f8fafc;
    overflow: hidden;
  }
  .csd-compare-card__view img {
    width: 100%;
    height: auto;
    display: block;
    aspect-ratio: 16 / 10;
    object-fit: cover;
    object-position: top center;
  }

  /* Tags / Labels */
  .csd-compare-tag {
    display: inline-flex;
    align-items: center;
    gap: 16px;
    user-select: none;
  }
  .csd-compare-tag--before {
    justify-content: flex-start;
    padding-left: 12px;
  }
  .csd-compare-tag--after {
    justify-content: flex-end;
    padding-right: 12px;
  }
  .csd-compare-tag__bar {
    width: 3.5px;
    height: 42px;
    border-radius: 3px;
    background: #00b4d8; /* Cyan accent from reference image */
    flex-shrink: 0;
  }
  .csd-compare-tag__title {
    font-family: var(--font-heading);
    font-size: clamp(30px, 3.2vw, 42px);
    font-weight: 300;
    letter-spacing: -0.015em;
    color: #475569;
    line-height: 1;
  }

  @media (max-width: 900px) {
    .csd-compare-stage {
      padding: 36px 20px 40px;
      border-radius: 20px;
      background: #edf0f4;
    }
    .csd-compare-row--before,
    .csd-compare-row--after {
      grid-template-columns: 1fr;
      gap: 16px;
      margin-top: 0;
    }
    .csd-compare-row--after {
      margin-top: 36px;
    }
    .csd-compare-tag--before {
      order: -1;
      padding-left: 0;
    }
    .csd-compare-tag--after {
      order: -1;
      justify-content: flex-start;
      padding-right: 0;
    }
    .csd-compare-tag--after .csd-compare-tag__bar {
      order: -1;
    }
    .csd-compare-tag__bar {
      height: 32px;
      width: 3px;
    }
    .csd-compare-tag__title {
      font-size: 26px;
    }
  }

  /* Browser frame topbar on screenshots */
  .csd-shot__bar {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 10px 14px;
    background: #f8fafc;
    border-bottom: 1px solid var(--cs-line);
  }
  .csd-shot__bar i { width: 9px; height: 9px; border-radius: 50%; display: block; flex-shrink: 0; }
  .csd-shot__bar i:nth-child(1) { background: #ff5f57; }
  .csd-shot__bar i:nth-child(2) { background: #febc2e; }
  .csd-shot__bar i:nth-child(3) { background: #28c840; }
  .csd-shot__url {
    margin-left: 8px;
    padding: 4px 12px;
    border-radius: 999px;
    background: #ffffff;
    border: 1px solid var(--cs-line);
    font-family: var(--font-mono);
    font-size: 11.5px;
    font-weight: 500;
    color: var(--cs-muted);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: 260px;
  }

  .csd-results { list-style: none; margin: 0; padding: 0; display: grid; gap: 12px; }
  .csd-results li {
    display: flex; gap: 14px; align-items: flex-start;
    padding: 18px 20px; border-radius: 16px;
    background: linear-gradient(90deg, #effbf6, #ffffff 75%); border: 1px solid #d5f0e4;
    font-size: 15.5px; line-height: 1.6; color: #273142;
    transition: transform .4s var(--ease), border-color .25s ease;
  }
  .csd-results li:hover { transform: translateX(4px); border-color: #9fdfc3; }
  .csd-results li b { color: var(--cs-ink); }
  .csd-results .ck { flex-shrink: 0; display: grid; place-items: center; width: 26px; height: 26px; margin-top: 1px; border-radius: 50%; background: var(--cs-mint); color: #fff; box-shadow: 0 6px 14px -6px rgba(0,181,122,.8); }
  .csd-results .ck svg { width: 13px; height: 13px; }

  /* ================= GALLERY ================= */
  .csd-gallery { padding: 0; }
  .csd-gallery__head { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 34px; flex-wrap: wrap; }
  .csd-gallery__head .csd-h2 { margin: 0; }
  .csd-gallery__hint { font-size: 14.5px; color: var(--cs-muted); margin: 0; }
  .csd-gallery__grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start; }
  .csd-gallery__grid.is-single { grid-template-columns: 1fr; }
  .csd-gallery__grid.is-many .csd-shot:first-child { grid-column: 1 / -1; }
  .csd-shot {
    position: relative;
    display: block; width: 100%; padding: 0; margin: 0; text-align: left; font: inherit;
    border: 1px solid var(--cs-line); border-radius: 20px; overflow: hidden; background: #fff; cursor: default;
    box-shadow: 0 20px 40px -28px rgba(15,23,42,.35);
  }
  .csd-shot__zoom-badge { display: none !important; }
  .csd-shot__view { display: block; background: #f8fafc; }
  .csd-shot__view img { width: 100%; height: auto; display: block; }

  /* ================= PROJECT FACTS ================= */
  .csd-facts-sec { }
  .csd-facts-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px 28px;
    background: linear-gradient(180deg, #ffffff 0%, #f9faff 100%);
    border: 1px solid var(--cs-line);
    border-radius: 24px;
    padding: 34px 36px;
    box-shadow: 0 20px 40px -28px rgba(24,32,79,.12);
  }
  .csd-facts-grid__item {
    display: flex;
    flex-direction: column;
    gap: 7px;
    min-width: 0;
  }
  .csd-facts-grid__item--full {
    grid-column: 1 / -1;
  }
  .csd-facts-grid__label {
    font-family: var(--font-mono);
    font-size: 11.5px;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: #7b849b;
    font-weight: 600;
  }
  .csd-facts-grid__val {
    font-size: 16px;
    font-weight: 600;
    color: var(--cs-ink);
    line-height: 1.55;
  }
  .csd-facts-grid__val--text {
    font-size: 15px;
    font-weight: 400;
    color: #4b5565;
    line-height: 1.7;
  }
  .csd-facts-pill {
    display: inline-flex;
    align-items: center;
    padding: 4px 14px;
    border-radius: 999px;
    background: #eef2ff;
    color: var(--cs-accent);
    font-family: var(--font-mono);
    font-size: 14px;
    font-weight: 700;
  }
  .csd-facts-sites-wrap {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px 12px;
    margin-top: 3px;
  }
  .csd-facts-site-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 14.5px;
    font-weight: 600;
    color: var(--cs-accent);
    text-decoration: none;
    transition: color .2s ease;
  }
  .csd-facts-site-link:hover {
    color: var(--cs-accent-deep);
    text-decoration: underline;
  }
  .csd-facts-site-link svg {
    width: 13px;
    height: 13px;
    flex-shrink: 0;
  }
  .csd-facts-site-sep {
    color: #a3a9ba;
    font-weight: bold;
    user-select: none;
  }

  /* ================= NEXT PROJECT ================= */
  .csd-next-wrap { padding-bottom: 90px; }
  .csd-next {
    position: relative; overflow: hidden; isolation: isolate;
    display: grid; grid-template-columns: 1fr 1.05fr; align-items: center; gap: 48px;
    padding: 52px; border-radius: 32px; background: var(--cs-dark); color: #fff; text-decoration: none;
  }
  .csd-next::before { content: ""; position: absolute; z-index: -1; width: 640px; height: 640px; left: -240px; bottom: -420px; border-radius: 50%; background: radial-gradient(circle, rgba(61,90,254,.75), transparent 65%); transition: transform 1.2s var(--ease); }
  .csd-next:hover::before { transform: translate(60px, -40px); }
  .csd-next__label { display: inline-flex; align-items: center; gap: 10px; font-family: var(--font-mono); font-size: 12px; letter-spacing: .14em; text-transform: uppercase; color: #b3abff; margin-bottom: 18px; }
  .csd-next__label::before { content: ""; width: 24px; height: 1px; background: #b3abff; }
  .csd-next h2 { font-size: clamp(24px, 3vw, 36px); font-weight: 800; letter-spacing: -.03em; line-height: 1.15; color: #fff !important; margin: 0 0 14px; }
  .csd-next p { margin: 0 0 30px; font-size: 16.5px; line-height: 1.6; color: rgba(255,255,255,.68); max-width: 40ch; }
  .csd-next__go { display: inline-grid; place-items: center; width: 60px; height: 60px; border-radius: 50%; background: #fff; color: var(--cs-ink); transition: transform .5s var(--ease), background .2s ease, color .2s ease; }
  .csd-next__go svg { width: 22px; height: 22px; }
  .csd-next:hover .csd-next__go { transform: translateX(10px); background: var(--cs-accent); color: #fff; }
  .csd-next__img { border-radius: 20px; overflow: hidden; background: #1a1b2e; border: 1px solid rgba(255,255,255,.12); transform: rotate(-2.5deg) translateY(8px); box-shadow: 0 40px 80px -30px rgba(0,0,0,.6); transition: transform .8s var(--ease); }
  .csd-next:hover .csd-next__img { transform: rotate(0deg) translateY(0) scale(1.02); }
  .csd-next__img img { width: 100%; height: auto; display: block; }

  /* ================= MORE WORK ================= */
  .csd-more { padding-bottom: 100px; }
  .csd-more__head { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; flex-wrap: wrap; margin-bottom: 32px; }
  .csd-more__head .csd-h2 { margin: 0; }
  .csd-more__grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; align-items: stretch; }
  .csd-card { display: flex; flex-direction: column; text-decoration: none; color: inherit; height: 100%; }
  .csd-card__media {
    display: block; position: relative; border-radius: 20px; overflow: hidden;
    background: var(--cs-panel); border: 1px solid var(--cs-line); margin-bottom: 16px;
    width: 100%; aspect-ratio: 4 / 3; flex-shrink: 0;
  }
  .csd-card__media img {
    width: 100%; height: 100%; object-fit: cover; object-position: center; display: block;
    transition: transform .7s var(--ease);
  }
  .csd-card:hover .csd-card__media img { transform: scale(1.05); }
  .csd-card__go { position: absolute; right: 14px; bottom: 14px; display: grid; place-items: center; width: 42px; height: 42px; border-radius: 50%; background: var(--cs-accent); color: #fff; opacity: 0; transform: translateY(8px); transition: all .35s var(--ease); }
  .csd-card__go svg { width: 17px; height: 17px; }
  .csd-card:hover .csd-card__go { opacity: 1; transform: none; }
  .csd-card__chip { display: block; font-family: var(--font-mono); font-size: 11.5px; letter-spacing: .1em; text-transform: uppercase; color: var(--cs-accent); margin-bottom: 8px; }
  .csd-card__name { font-size: 16.5px; font-weight: 700; letter-spacing: -.015em; color: var(--cs-ink); margin: 0 0 6px; transition: color .2s ease; }
  .csd-card:hover .csd-card__name { color: var(--cs-accent); }
  .csd-card__role { margin: 0; font-size: 14.5px; line-height: 1.55; color: var(--cs-muted); flex-grow: 1; }

  /* ================= CTA ================= */
  .csd-cta-wrap { padding-bottom: 110px; }
  .csd-cta {
    position: relative; overflow: hidden; isolation: isolate;
    display: flex; align-items: center; justify-content: space-between; gap: 32px; flex-wrap: wrap;
    padding: 56px; border-radius: 32px;
    background: linear-gradient(135deg, #5a4cff 0%, var(--cs-accent) 50%, #1f2fb8 100%); color: #fff;
  }
  .csd-cta::before { content: ""; position: absolute; inset: 0; z-index: -1; background-image: radial-gradient(rgba(255,255,255,.18) 1px, transparent 1.2px); background-size: 22px 22px; -webkit-mask-image: linear-gradient(90deg, transparent, #000 70%); mask-image: linear-gradient(90deg, transparent, #000 70%); }
  .csd-cta h2 { font-size: clamp(21px, 2.3vw, 30px); font-weight: 800; letter-spacing: -.025em; line-height: 1.2; color: #fff !important; margin: 0 0 10px; max-width: 22ch; }
  .csd-cta p { margin: 0; font-size: 16px; color: rgba(255,255,255,.8); }
  .csd-cta__actions { display: flex; gap: 12px; flex-wrap: wrap; }

  /* ================= RESPONSIVE ================= */
  @media (max-width: 1100px) {
    .csd-layout { grid-template-columns: 250px minmax(0, 1fr); gap: 48px; }
  }

  @media (max-width: 1024px) {
    .csd-mnav { display: block; }
    .csd-layout { grid-template-columns: 1fr; gap: 56px; padding-top: 56px; }
    .csd-side { align-self: auto; }
    .csd-toc { display: none; }
    .csd-side__card { display: grid; grid-template-columns: minmax(0, 300px) 1fr; gap: 24px; align-items: center; padding: 18px; }
    .csd-side__thumb { margin: 0; }
    .csd-side dl { grid-template-columns: 1fr 1fr; }
    .csd-side .csd-btn { grid-column: 1 / -1; margin-top: 0; }
    .csd-hero__facts { grid-template-columns: 1fr 1fr; }
    .csd-fact:nth-child(3) { border-left: none; }
    .csd-fact:nth-child(n+3) { border-top: 1px solid rgba(255,255,255,.12); }
    .csd-next { grid-template-columns: 1fr; padding: 40px; }
    .csd-more { margin-top: 60px; }
    .csd-more__grid { grid-template-columns: 1fr 1fr; }
  }

  /* Mobile hero: separate banner image + its own focus point */
  @media (max-width: 767px) {
    .csd-wrap { padding: 0 20px; }
    .csd-hero { min-height: calc(100vh - var(--cs-header-h)); min-height: calc(100svh - var(--cs-header-h)); }
    .csd-hero__media img { object-position: var(--focus-m); }
    .csd-hero__shade {
      background: linear-gradient(180deg, rgba(8,10,26,.30) 0%, rgba(8,10,26,.64) 100%);
    }
    .csd-hero__inner { padding-top: calc(clamp(20px, 6vh, 90px) * var(--fit)); padding-bottom: 14px; }
    .csd-crumbs { margin-bottom: 12px; font-size: 10.5px; }
    .csd-hero__chips { margin-bottom: 12px; }
    .csd-chip { padding: 6px 12px; font-size: 12px; }
    .csd-hero h1 { font-size: calc(clamp(34px, min(11vw, 7.2vh), 58px) * var(--fit)); line-height: 1.15; padding-bottom: 0.1em; margin-bottom: 10px; }
    .csd-hero__tagline { font-size: 15px; margin-bottom: 16px; }
    .csd-hero__actions { gap: 10px; }
    .csd-hero__actions .csd-btn { flex: 1 1 auto; justify-content: center; padding: 12px 14px; font-size: 14px; gap: 8px; }
    .csd-hero__facts { margin-bottom: 14px; border-radius: 16px; }
    .csd-fact { padding: 10px 14px; }
    .csd-fact span { font-size: 10px; margin-bottom: 3px; }
    .csd-fact b { font-size: 13px; line-height: 1.3; }

    .csd-article { gap: 72px; }
    .csd-side__card { grid-template-columns: 1fr; }
    .csd-side dl { grid-template-columns: 1fr 1fr; }
    .csd-story, .csd-reqs, .csd-sol { grid-template-columns: 1fr; }
    .csd-sol li:last-child:nth-child(odd), .csd-reqs li:last-child:nth-child(odd) { grid-column: auto; }
    .csd-challenge { padding: 30px 24px; border-radius: 22px; }
    .csd-challenge > svg { width: 80px; height: 80px; right: 16px; top: 12px; }
    .csd-tech { flex-direction: column; padding: 26px 22px; }
    .csd-stats { grid-template-columns: 1fr; }
    .csd-stat { border-left: none; border-top: 1px solid rgba(255,255,255,.1); padding: 24px 22px; }
    .csd-stat:first-child { border-top: none; }
    .csd-gallery__grid { grid-template-columns: 1fr; gap: 18px; }
    .csd-facts-grid { grid-template-columns: 1fr; padding: 24px 20px; gap: 18px; }
    .csd-next { padding: 30px 24px; border-radius: 24px; gap: 30px; }
    .csd-next__img { transform: none; }
    .csd-next-wrap { padding-bottom: 72px; }
    .csd-more { margin-top: 84px; }
    .csd-more__grid { grid-template-columns: 1fr; }
    .csd-cta { padding: 36px 24px; border-radius: 24px; }
    .csd-cta__actions, .csd-cta__actions .csd-btn { width: 100%; justify-content: center; }
  }

  @media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    .csd-hero__media img, .csd-hero__inner > *, .csd-hero__facts { animation: none !important; }
    .csd-js .csd-reveal { opacity: 1; transform: none; transition: none; }
    .csd-shot__view img { transition: none; }
  }

  /* =========================================================
     DESIGN REFRESH (motion, depth and colour; content unchanged)
     ========================================================= */
  :root { --csd-grad: linear-gradient(135deg, #5a4cff 0%, #3d5afe 50%, #0ea5e9 100%); }

  /* ---------- Hero (single clean background, no effects) ---------- */
  .csd-hero__media img { animation: none !important; transform: none !important; }
  .csd-hero__shade::before, .csd-hero__shade::after { display: none !important; }
  .csd-hero h1 {
    background: none !important;
    -webkit-background-clip: unset !important;
    background-clip: unset !important;
    -webkit-text-fill-color: #ffffff !important;
    color: #ffffff !important;
    animation: none !important;
  }
  .csd-btn--primary { position: relative; overflow: hidden; background: var(--csd-grad); }
  .csd-btn--primary::after, .csd-btn--white::after {
    content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.4), transparent);
    transform: skewX(-20deg); transition: left .7s ease; pointer-events: none;
  }
  .csd-btn--white { position: relative; overflow: hidden; }
  .csd-btn--primary:hover::after, .csd-btn--white:hover::after { left: 120%; }

  /* ---------- Story body ---------- */
  .csd-body { position: relative; isolation: isolate; }
  .csd-body::before {
    content: ""; position: absolute; z-index: -1; left: 0; right: 0; top: 0; height: 900px; pointer-events: none;
    background: radial-gradient(ellipse 60% 70% at 85% 0%, rgba(61, 90, 254, .07), transparent 70%);
  }
  .csd-eyebrow b { background: var(--csd-grad); box-shadow: 0 8px 18px -8px rgba(61, 90, 254, .7); }
  .csd-h2 { position: relative; }
  .csd-sec > .csd-h2::after, .csd-gallery__head .csd-h2::after {
    content: ""; display: block; width: 42px; height: 3px; margin-top: 12px; border-radius: 3px;
    background: var(--csd-grad); transform-origin: left; transform: scaleX(0);
    transition: transform .9s var(--ease) .25s;
  }
  .csd-reveal.is-in .csd-h2::after, html:not(.csd-js) .csd-h2::after { transform: scaleX(1); }
  .csd-side__card { transition: box-shadow .3s ease; }
  .csd-side__card:hover { box-shadow: 0 30px 56px -30px rgba(61, 90, 254, .35); }
  .csd-toc a { position: relative; }

  /* story paragraphs (relationship / group) as soft cards */
  #relationship .csd-prose-block, #group .csd-prose-block {
    position: relative; overflow: hidden; isolation: isolate;
    padding: 30px 32px 30px 36px; border-radius: 22px;
    background: linear-gradient(135deg, #F5F7FF 0%, #FFFFFF 70%); border: 1px solid var(--cs-line);
  }
  #relationship .csd-prose-block::before, #group .csd-prose-block::before {
    content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background: var(--csd-grad);
  }
  #relationship .csd-prose-block::after, #group .csd-prose-block::after {
    content: ""; position: absolute; z-index: -1; right: -20px; bottom: -30px; width: 150px; height: 150px; opacity: .06;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%233d5afe' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2'/%3E%3Ccircle cx='9' cy='7' r='4'/%3E%3Cpath d='M23 21v-2a4 4 0 0 0-3-3.87'/%3E%3Cpath d='M16 3.13a4 4 0 0 1 0 7.75'/%3E%3C/svg%3E") center/contain no-repeat;
  }
  #group .csd-prose-block::after {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%233d5afe' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M17 1l4 4-4 4'/%3E%3Cpath d='M3 11V9a4 4 0 0 1 4-4h14'/%3E%3Cpath d='M7 23l-4-4 4-4'/%3E%3Cpath d='M21 13v2a4 4 0 0 1-4 4H3'/%3E%3C/svg%3E");
  }

  /* project details card */
  .csd-facts-grid { position: relative; overflow: hidden; }
  .csd-facts-grid::before { content: ""; position: absolute; left: 0; top: 0; right: 0; height: 4px; background: var(--csd-grad); }

  /* infrastructure: domains and email as two tiles */
  #infrastructure .csd-prose-block { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
  #infrastructure .csd-prose-block p { margin: 0; }
  #infrastructure .csd-prose-block p:has(strong) {
    position: relative; padding: 76px 24px 24px; border-radius: 20px;
    background: #FFFFFF; border: 1px solid var(--cs-line); font-size: 15.5px; line-height: 1.72;
    transition: transform .3s var(--ease), box-shadow .3s ease, border-color .3s ease;
  }
  #infrastructure .csd-prose-block p:has(strong):hover { transform: translateY(-4px); border-color: transparent; box-shadow: 0 26px 50px -30px rgba(61, 90, 254, .45); }
  #infrastructure .csd-prose-block p:has(strong)::before {
    content: ""; position: absolute; left: 24px; top: 22px; width: 40px; height: 40px; border-radius: 12px;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'/%3E%3Cpath d='M2 12h20'/%3E%3Cpath d='M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z'/%3E%3C/svg%3E") center/20px no-repeat, var(--csd-grad);
    box-shadow: 0 10px 22px -10px rgba(61, 90, 254, .7);
  }
  #infrastructure .csd-prose-block p:has(strong):nth-child(2)::before {
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='2' y='4' width='20' height='16' rx='2'/%3E%3Cpath d='m22 7-10 6L2 7'/%3E%3C/svg%3E") center/20px no-repeat, linear-gradient(135deg, #059669, #34D399);
    box-shadow: 0 10px 22px -10px rgba(5, 150, 105, .7);
  }
  #infrastructure .csd-prose-block p:not(:has(strong)) { grid-column: 1 / -1; }

  /* screenshots */
  .csd-shot { transition: transform .4s var(--ease), box-shadow .4s ease; }
  .csd-shot:hover { transform: translateY(-6px); }

  /* lists used on the other case studies */
  .csd-reqs li, .csd-results li { transition: transform .3s var(--ease), box-shadow .3s ease, border-color .3s ease; }
  .csd-reqs li:hover, .csd-results li:hover { transform: translateY(-3px); }

  /* more work */
  .csd-card { transition: transform .35s var(--ease); }
  .csd-card:hover { transform: translateY(-6px); }
  .csd-card__media { position: relative; }
  .csd-card__media::after { content: ""; position: absolute; inset: 0; border-radius: inherit; background: linear-gradient(180deg, transparent 55%, rgba(11,16,32,.35)); opacity: 0; transition: opacity .35s ease; pointer-events: none; }
  .csd-card:hover .csd-card__media::after { opacity: 1; }

  /* CTA */
  .csd-cta::after {
    content: ""; position: absolute; z-index: -1; width: 520px; height: 520px; right: -140px; top: -240px; border-radius: 50%;
    background: radial-gradient(circle, rgba(14, 165, 233, .5), transparent 65%); animation: csd-glow 14s ease-in-out infinite alternate; pointer-events: none;
  }
  .csd-cta .csd-btn--white { animation: csd-pulse 2.8s ease-in-out infinite; }
  @keyframes csd-pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(255,255,255,.5); } 50% { box-shadow: 0 0 0 12px rgba(255,255,255,0); } }

  @media (max-width: 767px) {
    #relationship .csd-prose-block, #group .csd-prose-block { padding: 22px 20px 22px 24px; border-radius: 18px; }
    #infrastructure .csd-prose-block { grid-template-columns: minmax(0, 1fr); gap: 12px; }
    #infrastructure .csd-prose-block p:has(strong) { padding: 70px 20px 20px; }
    .csd-inst-card::after { font-size: 36px; right: 16px; }
    .csd-inst-card:hover, .csd-shot:hover, .csd-card:hover, #infrastructure .csd-prose-block p:has(strong):hover { transform: none; }
  }
  @media (prefers-reduced-motion: reduce) {
    .csd-hero__media img, .csd-hero h1, .csd-hero__shade::before, .csd-hero__shade::after, .csd-cta::after, .csd-cta .csd-btn--white, .csd-compare__badge--accent::before { animation: none !important; }
    .csd-h2::after { transform: scaleX(1) !important; transition: none !important; }
  }

  /* =========================================================
     PROJECT DETAILS: bento tiles (content unchanged)
     ========================================================= */
  .csd-facts-grid {
    display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); grid-auto-flow: row dense; gap: 16px;
    padding: 0; background: none; border: 0; border-radius: 0; box-shadow: none; overflow: visible;
  }
  .csd-facts-grid::before { display: none; }

  .csd-facts-grid__item {
    position: relative; isolation: isolate; overflow: hidden; gap: 0;
    padding: 26px 28px 28px; border-radius: 22px; background: #FFFFFF; border: 1px solid var(--cs-line);
    box-shadow: 0 18px 40px -32px rgba(30, 41, 110, .35);
    transition: transform .35s var(--ease), box-shadow .35s ease, border-color .35s ease;
  }
  .csd-facts-grid__item:hover { transform: translateY(-4px); border-color: #D5DCF5; box-shadow: 0 30px 56px -34px rgba(61, 90, 254, .45); }
  .csd-facts-grid__item--full { grid-column: auto; }

  /* spans */
  .csd-facts-grid__item--client { grid-column: span 8; }
  .csd-facts-grid__item--since  { grid-column: span 4; }
  .csd-facts-grid--nosince .csd-facts-grid__item--client { grid-column: 1 / -1; }
  .csd-facts-grid__item--row:nth-child(3) { grid-column: span 7; }
  .csd-facts-grid__item--row:nth-child(4) { grid-column: span 5; }
  .csd-facts-grid__item--row:nth-child(5) { grid-column: span 5; }
  .csd-facts-grid__item--row:nth-child(6) { grid-column: span 7; }
  .csd-facts-grid--nosince .csd-facts-grid__item--row:nth-child(2) { grid-column: span 7; }
  .csd-facts-grid--nosince .csd-facts-grid__item--row:nth-child(3) { grid-column: span 5; }
  .csd-facts-grid--nosince .csd-facts-grid__item--row:nth-child(4) { grid-column: span 5; }
  .csd-facts-grid--nosince .csd-facts-grid__item--row:nth-child(5) { grid-column: span 7; }

  /* client tile: gradient hero */
  .csd-facts-grid__item--client {
    justify-content: flex-end; min-height: 190px; padding: 30px 32px; border: 0; color: #fff;
    background:
      radial-gradient(circle at 100% 0%, rgba(255,255,255,.22), transparent 45%),
      radial-gradient(rgba(255,255,255,.14) 1px, transparent 1.3px) 0 0 / 20px 20px,
      var(--csd-grad);
    box-shadow: 0 30px 60px -32px rgba(61, 90, 254, .7);
  }
  .csd-facts-grid__item--client::after {
    content: ""; position: absolute; z-index: -1; right: -26px; bottom: -40px; width: 200px; height: 200px; opacity: .14;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 21h18'/%3E%3Cpath d='M5 21V7l7-4 7 4v14'/%3E%3Cpath d='M10 21v-5h4v5'/%3E%3Cpath d='M12 8v4M10 10h4'/%3E%3C/svg%3E") center/contain no-repeat;
    transition: transform .6s var(--ease);
  }
  .csd-facts-grid__item--client:hover { box-shadow: 0 36px 70px -32px rgba(61, 90, 254, .8); }
  .csd-facts-grid__item--client:hover::after { transform: rotate(-6deg) scale(1.06); }
  .csd-facts-grid__item--client .csd-facts-grid__label {
    align-self: flex-start; padding: 5px 12px; border-radius: 999px; color: #fff;
    background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.28); backdrop-filter: blur(6px);
  }
  .csd-facts-grid__item--client .csd-facts-grid__val {
    margin-top: 14px; max-width: 30ch; color: #fff; font-size: clamp(22px, 2.4vw, 32px); font-weight: 800; line-height: 1.18; letter-spacing: -0.03em;
  }

  /* since tile */
  .csd-facts-grid__item--since {
    justify-content: space-between; gap: 18px;
    background: radial-gradient(circle at 100% 100%, rgba(14,165,233,.12), transparent 55%), linear-gradient(180deg, #FFFFFF, #F6F8FF);
  }
  .csd-facts-grid__item--since .csd-facts-grid__label { display: flex; flex-direction: column; align-items: flex-start; gap: 14px; }
  .csd-facts-pill {
    padding: 0; border-radius: 0; font-family: inherit;
    font-size: clamp(48px, 5vw, 68px); font-weight: 800; line-height: .9; letter-spacing: -0.05em;
    background: var(--csd-grad); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent;
  }

  /* labels + icons */
  .csd-facts-grid__label { font-size: 11.5px; letter-spacing: .12em; color: #5B6478; line-height: 1.35; }
  .csd-facts-grid__item--row .csd-facts-grid__label { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; color: var(--cs-ink); }
  .csd-facts-ic {
    flex: 0 0 auto; display: inline-grid; place-items: center; width: 40px; height: 40px; border-radius: 12px;
    background: #EEF2FF; color: var(--cs-accent); font-style: normal;
    transition: background .3s ease, color .3s ease, transform .35s var(--ease);
  }
  .csd-facts-ic svg { width: 18px; height: 18px; }
  .csd-facts-grid__item:hover .csd-facts-ic { background: var(--csd-grad); color: #fff; transform: rotate(-8deg); }
  .csd-facts-grid__val { min-width: 0; }
  .csd-facts-grid__val--text { font-size: 15.5px; line-height: 1.75; color: #4B5565; }

  /* tags */
  .csd-facts-tags { list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; gap: 8px; }
  .csd-facts-tags li {
    display: inline-flex; align-items: center; padding: 7px 13px; border-radius: 10px;
    background: #F5F7FC; border: 1px solid #E6E9F2; color: var(--cs-ink); font-size: 14px; font-weight: 600; line-height: 1.3;
  }
  .csd-facts-tags--tech li { background: #0B1324; border-color: #0B1324; color: #E0E7FF; font-size: 13.5px; }

  /* live sites: link list */
  .csd-facts-sites-wrap { display: flex; flex-direction: column; align-items: stretch; gap: 0; margin: -6px 0 0; }
  .csd-facts-site-sep { display: none; }
  .csd-facts-site-link {
    display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 11px 2px;
    border-bottom: 1px dashed #E2E6F0; color: var(--cs-ink); font-size: 14.5px; font-weight: 600;
    transition: color .25s ease, padding .25s ease;
  }
  .csd-facts-site-link:last-child { border-bottom: 0; padding-bottom: 0; }
  .csd-facts-site-link span { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .csd-facts-site-link svg { flex: 0 0 auto; width: 26px; height: 26px; padding: 6px; border-radius: 50%; background: #EEF2FF; color: var(--cs-accent); transition: background .25s ease, color .25s ease, transform .25s ease; }
  .csd-facts-site-link:hover { color: var(--cs-accent); text-decoration: none; padding-left: 8px; }
  .csd-facts-site-link:hover svg { background: var(--csd-grad); color: #fff; transform: rotate(45deg); }

  /* entrance */
  .csd-js .csd-facts-sec .csd-facts-grid__item { opacity: 0; transform: translateY(18px) scale(.98); transition: opacity .6s ease, transform .6s var(--ease), box-shadow .35s ease, border-color .35s ease; }
  .csd-js .csd-facts-sec.is-in .csd-facts-grid__item { opacity: 1; transform: none; }
  .csd-js .csd-facts-sec.is-in .csd-facts-grid__item:hover { transform: translateY(-4px); transition-delay: 0s; }
  .csd-js .csd-facts-sec.is-in .csd-facts-grid__item:nth-child(2) { transition-delay: .08s; }
  .csd-js .csd-facts-sec.is-in .csd-facts-grid__item:nth-child(3) { transition-delay: .16s; }
  .csd-js .csd-facts-sec.is-in .csd-facts-grid__item:nth-child(4) { transition-delay: .24s; }
  .csd-js .csd-facts-sec.is-in .csd-facts-grid__item:nth-child(5) { transition-delay: .32s; }
  .csd-js .csd-facts-sec.is-in .csd-facts-grid__item:nth-child(6) { transition-delay: .40s; }

  @media (max-width: 1024px) {
    .csd-facts-grid { gap: 14px; }
    .csd-facts-grid .csd-facts-grid__item--row { grid-column: span 6 !important; }
    .csd-facts-grid .csd-facts-grid__item--row:has(.csd-facts-grid__val--text),
    .csd-facts-grid .csd-facts-grid__item--row:has(.csd-facts-sites-wrap) { grid-column: 1 / -1 !important; }
    .csd-facts-sites-wrap { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: 28px; }
    .csd-facts-site-link:last-child { border-bottom: 1px dashed #E2E6F0; padding-bottom: 11px; }
  }
  @media (max-width: 767px) {
    .csd-facts-grid { grid-template-columns: minmax(0, 1fr); gap: 12px; padding: 0; }
    .csd-facts-grid .csd-facts-grid__item { grid-column: 1 / -1 !important; padding: 20px; border-radius: 18px; }
    .csd-facts-sites-wrap { grid-template-columns: minmax(0, 1fr); }
    .csd-facts-site-link:last-child { border-bottom: 0; padding-bottom: 0; }
    .csd-facts-grid__item--client { min-height: 0; padding: 24px 20px !important; }
    .csd-facts-grid__item--client::after { width: 130px; height: 130px; right: -20px; bottom: -26px; }
    .csd-facts-grid__item--client .csd-facts-grid__val { font-size: 21px; }
    .csd-facts-grid__item--since { flex-direction: row; align-items: center; }
    .csd-facts-grid__item--since .csd-facts-grid__label { flex-direction: row; align-items: center; gap: 10px; max-width: 150px; }
    .csd-facts-pill { font-size: 40px; }
    .csd-facts-ic { width: 34px; height: 34px; border-radius: 10px; }
    .csd-facts-grid__item--row .csd-facts-grid__label { margin-bottom: 14px; }
    .csd-facts-tags li { font-size: 13px; padding: 6px 11px; }
    .csd-facts-grid__item:hover, .csd-js .csd-facts-sec.is-in .csd-facts-grid__item:hover { transform: none; }
  }
  @media (prefers-reduced-motion: reduce) {
    .csd-js .csd-facts-sec .csd-facts-grid__item { opacity: 1; transform: none; transition: none; }
  }
  .csd-facts-grid__item--row:has(.csd-facts-tags--tech)::after {
    content: ""; position: absolute; z-index: -1; right: -18px; bottom: -22px; width: 150px; height: 150px; opacity: .07;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%233d5afe' stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m18 16 4-4-4-4M6 8l-4 4 4 4M14.5 4l-5 16'/%3E%3C/svg%3E") center/contain no-repeat;
  }


  /* =========================================================
     Hero spacing, websites showcase fit, before/after stage
     ========================================================= */
  /* Hero: more room under the buttons (also keeps them clear of the
     floating WhatsApp / chat buttons in the bottom corners) */
  .csd-hero__inner { padding-bottom: clamp(104px, 14vh, 150px); }

  /* The BMH Institution Websites: show each screenshot whole, no crop */
  .csd-web-row__media .csd-shot__view { overflow: visible; }
  .csd-web-row__media .csd-shot__view img { aspect-ratio: auto; height: auto; object-fit: initial; object-position: initial; }

  @media (max-width: 767px) {
    /* Phones: hero fills the screen; content sits higher so the bottom strip
       stays free for the WhatsApp / Tawk chat buttons */
    .csd-hero__inner { padding-bottom: calc(min(108px, 17svh) + env(safe-area-inset-bottom, 0px)); }
  }
</style>
<link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="cs-header-wrap"><?php include 'header.php'; ?></div>
<div class="csd-progress" aria-hidden="true"><span id="csd-progress"></span></div>

<!-- ============ HERO ============ -->
<section class="csd-hero" style="--focus: <?php echo csd_e($heroFocus); ?>; --focus-m: <?php echo csd_e($heroFocusMobile); ?>;">
  <picture class="csd-hero__media" id="csd-hero-media">
    <source media="(max-width: 767px)" srcset="<?php echo esc_url($heroMobile); ?>">
    <img src="<?php echo esc_url($heroDesktop); ?>" alt="<?php echo csd_e($cs['title']); ?> website preview" fetchpriority="high">
  </picture>
  <div class="csd-hero__shade"></div>

  <div class="csd-wrap csd-hero__inner">
    <!-- <nav class="csd-crumbs" aria-label="Breadcrumb">
      <a href="<?php echo esc_url(home_url('/case-studies/')); ?>">Case study</a>
    </nav>
    <div class="csd-hero__chips">
      <span class="csd-chip"><?php echo csd_e($cs['tag']); ?></span>
    </div> -->
    <h1><?php echo csd_e($cs['title']); ?></h1>
    <?php if (!empty($cs['tagline'])): ?>
      <p class="csd-hero__tagline"><?php echo csd_e($cs['tagline']); ?></p>
    <?php endif; ?>
    <div class="csd-hero__actions">
      <?php if (!empty($cs['site'])): ?>
        <a href="<?php echo esc_url($cs['site']); ?>" target="_blank" rel="noopener" class="csd-btn csd-btn--primary">Visit live site <?php echo $ico['out']; ?></a>
      <?php endif; ?>
      <a href="#story" class="csd-btn csd-btn--glass">Read the case study <?php echo $ico['down']; ?></a>
    </div>
  </div>


</section>

<main class="csd-body" id="story">

  <!-- Mobile: sticky section chips -->
  <nav class="csd-mnav" aria-label="Case study sections">
    <div class="csd-mnav__track">
      <?php foreach ($toc as $key => $label): ?>
        <a href="#<?php echo $key; ?>" data-sec="<?php echo $key; ?>"><?php echo csd_e($label); ?></a>
      <?php endforeach; ?>
    </div>
  </nav>

  <div class="csd-wrap csd-layout">

    <!-- Sidebar -->
    <aside class="csd-side">
      <div class="csd-side__card">
        <div class="csd-side__thumb"><img src="<?php echo esc_url($cs['cardImage']); ?>" alt="" loading="lazy"></div>
        <dl>
          <div><dt>Client</dt><dd><?php echo csd_e($cs['title']); ?></dd></div>
          <div><dt>Industry</dt><dd><?php echo csd_e($cs['industry']); ?></dd></div>
          <?php if ($location): ?><div><dt>Location</dt><dd><?php echo csd_e($location); ?></dd></div><?php endif; ?>
          <div><dt>Scope</dt><dd><?php echo csd_e($projectType); ?></dd></div>
        </dl>
        <?php if (!empty($cs['site'])): ?>
          <a href="<?php echo esc_url($cs['site']); ?>" target="_blank" rel="noopener" class="csd-btn csd-btn--ink">Visit live site <?php echo $ico['out']; ?></a>
        <?php endif; ?>
      </div>
      <nav class="csd-toc" aria-label="On this page">
        <?php foreach ($toc as $key => $label): ?>
          <a href="#<?php echo $key; ?>" data-sec="<?php echo $key; ?>"><span><?php echo csd_num($key, $tocNum); ?></span><?php echo csd_e($label); ?></a>
        <?php endforeach; ?>
      </nav>
    </aside>

    <!-- Article -->
    <div class="csd-article">

    <?php if (!empty($cs['storySections'])): ?>

      <!-- 1. Result strip (4 tiles) + Intro paragraph -->
      <section class="csd-sec csd-reveal" id="overview">
        <p class="csd-eyebrow"><b><?php echo csd_num('overview', $tocNum); ?></b>About the project</p>
        <h2 class="csd-h2">About the project</h2>

        <?php if (!empty($cs['stats'])): ?>
          <div class="csd-stats is-4" style="margin-top: 28px; margin-bottom: 32px;">
            <?php foreach ($cs['stats'] as $st):
              $num = ''; $suffix = '';
              $isText = false;
              if (preg_match('/^([\d,]+)(\D.*)$/u', $st['value'], $m)) {
                  $num = str_replace(',', '', $m[1]);
                  $suffix = $m[2];
              } elseif (preg_match('/^\d+$/', $st['value'])) {
                  $num = $st['value'];
                  $suffix = '';
              } else {
                  $isText = true;
              }
            ?>
              <div class="csd-stat">
                <div class="csd-stat__v<?php if ($isText): ?> is-text<?php endif; ?>"<?php if ($num !== ''): ?> data-count="<?php echo csd_e($num); ?>" data-suffix="<?php echo csd_e($suffix); ?>"<?php endif; ?>><?php echo csd_e($st['value']); ?></div>
                <div class="csd-stat__l"><?php echo csd_e($st['label']); ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <p class="csd-lead"><?php echo csd_e($overview ? $overview : $cs['tagline']); ?></p>
      </section>

      <!-- Live Websites Showcase right after Result Strip -->
      <?php if (!empty($cs['gallery'])):
        $instItems = !empty($cs['storySections']['institutions']['items']) ? $cs['storySections']['institutions']['items'] : [];

        $showcase = [];
        foreach ($cs['gallery'] as $i => $imgSrc) {
          $shotTitle = !empty($cs['galleryTitles'][$i]) ? $cs['galleryTitles'][$i] : '';
          $shotUrl   = !empty($cs['galleryUrls'][$i]) ? $cs['galleryUrls'][$i] : '';

          $matchedItem = null;
          $matchedIdx  = $i + 1;

          foreach ($instItems as $k => $it) {
            $n1 = strtolower($it['name']);
            $n2 = strtolower($shotTitle);
            $imgLower = strtolower($imgSrc);
            if (
              (strpos($n1, 'college') !== false || strpos($n1, 'nursing') !== false) && (strpos($n2, 'college') !== false || strpos($imgLower, 'college') !== false) ||
              strpos($n1, 'journal') !== false && (strpos($n2, 'journal') !== false || strpos($imgLower, 'journal') !== false) ||
              strpos($n1, 'academy') !== false && (strpos($n2, 'academy') !== false || strpos($imgLower, 'academy') !== false) ||
              (strpos($n1, 'alumni') !== false || strpos($n1, 'alabmcon') !== false) && (strpos($n2, 'alumni') !== false || strpos($n2, 'alabmcon') !== false || strpos($imgLower, 'alumni') !== false)
            ) {
              $matchedItem = $it;
              $matchedIdx  = $k + 1;
              break;
            }
          }

          if (!$matchedItem && isset($instItems[$i])) {
            $matchedItem = $instItems[$i];
            $matchedIdx  = $i + 1;
          }

          $showcase[] = [
            'img'     => $imgSrc,
            'url'     => !empty($matchedItem['url']) ? $matchedItem['url'] : ($shotUrl ? 'https://' . preg_replace('#^https?://#', '', $shotUrl) : ''),
            'domain'  => $shotUrl ? $shotUrl : (!empty($matchedItem['url']) ? preg_replace('#^https?://([^/]+).*$#', '$1', $matchedItem['url']) : ''),
            'title'   => !empty($matchedItem['name']) ? $matchedItem['name'] : ($shotTitle ? $shotTitle : $cs['title']),
            'desc'    => !empty($matchedItem['desc']) ? $matchedItem['desc'] : '',
            'btnText' => !empty($matchedItem['btnText']) ? $matchedItem['btnText'] : 'Visit the site',
            'idx'     => $matchedIdx
          ];
        }

        usort($showcase, function($a, $b) {
          return $a['idx'] <=> $b['idx'];
        });
      ?>
      <section class="csd-sec csd-gallery csd-reveal" id="websites">
        <p class="csd-eyebrow"><b><?php echo csd_num('websites', $tocNum); ?></b>Live websites</p>
        <div class="csd-gallery__head">
          <h2 class="csd-h2">The BMH Institution Websites</h2>
          <p class="csd-lead">What we look after today across Baby Memorial Hospital’s group institutions in Kozhikode.</p>
        </div>
        <div class="csd-web-rows">
          <?php foreach ($showcase as $k => $item):
            $isReverse = ($k % 2 !== 0);
          ?>
            <div class="csd-web-row<?php echo $isReverse ? ' csd-web-row--reverse' : ''; ?>" style="--row-order: <?php echo $item['idx']; ?>;">
              <div class="csd-web-row__media">
                <div class="csd-shot">
                  <span class="csd-shot__bar">
                    <i></i><i></i><i></i>
                    <span class="csd-shot__url"><?php echo csd_e($item['domain']); ?></span>
                  </span>
                  <span class="csd-shot__view">
                    <img src="<?php echo esc_url($item['img']); ?>" alt="<?php echo csd_e($item['title']); ?>" loading="lazy">
                  </span>
                </div>
              </div>
              <div class="csd-web-row__content">
                <h3><?php echo csd_e($item['title']); ?></h3>
                <?php if (!empty($item['desc'])): ?>
                  <div class="csd-web-row__desc">
                    <?php foreach (explode("\n\n", $item['desc']) as $p): ?>
                      <p><?php echo nl2br(csd_e(trim($p))); ?></p>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
                <?php if (!empty($item['url'])): ?>
                  <a href="<?php echo esc_url($item['url']); ?>" target="_blank" rel="noopener" class="csd-inst-link">
                    <span><?php echo csd_e($item['btnText']); ?></span>
                    <?php echo $ico['out']; ?>
                  </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

      <!-- 2. Project facts -->
      <?php if (!empty($client) || !empty($services)): ?>
      <section class="csd-sec csd-facts-sec csd-reveal" id="facts">
        <p class="csd-eyebrow"><b><?php echo csd_num('facts', $tocNum); ?></b>Project details</p>
        <h2 class="csd-h2">Project details</h2>

        <div class="csd-facts-grid<?php echo empty($since) ? ' csd-facts-grid--nosince' : ''; ?>">
          <div class="csd-facts-grid__item csd-facts-grid__item--client">
            <span class="csd-facts-grid__label">Client</span>
            <div class="csd-facts-grid__val"><?php echo csd_e($client); ?></div>
          </div>

          <?php if (!empty($since)): ?>
          <div class="csd-facts-grid__item csd-facts-grid__item--since">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><?php echo $ico['f_cal']; ?></i>Working together since</span>
            <div class="csd-facts-grid__val"><span class="csd-facts-pill"><?php echo csd_e($since); ?></span></div>
          </div>
          <?php endif; ?>

          <?php if (!empty($about)): ?>
          <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><?php echo $ico['f_info']; ?></i><?php echo csd_e($aboutLabel); ?></span>
            <div class="csd-facts-grid__val csd-facts-grid__val--text"><?php echo csd_e($about); ?></div>
          </div>
          <?php endif; ?>

          <?php if (!empty($services)): ?>
          <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><?php echo $ico['f_layers']; ?></i>Services</span>
            <div class="csd-facts-grid__val">
              <ul class="csd-facts-tags">
                <?php foreach ($csd_tags($services) as $t): ?><li><?php echo csd_e($t); ?></li><?php endforeach; ?>
              </ul>
            </div>
          </div>
          <?php endif; ?>

          <?php if (!empty($platform)): ?>
          <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><?php echo $ico['f_stack']; ?></i>Platform</span>
            <div class="csd-facts-grid__val">
              <ul class="csd-facts-tags csd-facts-tags--tech">
                <?php foreach ($csd_tags($platform) as $t): ?><li><?php echo csd_e($t); ?></li><?php endforeach; ?>
              </ul>
            </div>
          </div>
          <?php endif; ?>

          <?php if (!empty($liveSitesList)): ?>
          <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><?php echo $ico['f_globe']; ?></i><?php echo count($liveSitesList) > 1 ? 'Live sites' : 'Live site'; ?></span>
            <div class="csd-facts-grid__val">
              <div class="csd-facts-sites-wrap">
                <?php $siteCount = count($liveSitesList); foreach ($liveSitesList as $idx => $s): ?>
                  <a href="<?php echo esc_url($s['url']); ?>" target="_blank" rel="noopener" class="csd-facts-site-link">
                    <span><?php echo csd_e(!empty($s['domain']) ? $s['domain'] : $s['url']); ?></span>
                    <?php echo $ico['out']; ?>
                  </a><?php if ($idx < $siteCount - 1): ?><span class="csd-facts-site-sep">·</span><?php endif; ?>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </section>
      <?php endif; ?>

      <!-- 3. How the relationship started -->
      <?php if (!empty($cs['storySections']['relationship'])):
        $rel = $cs['storySections']['relationship'];
      ?>
      <section class="csd-sec csd-reveal" id="relationship">
        <p class="csd-eyebrow"><b><?php echo csd_num('relationship', $tocNum); ?></b>Background</p>
        <h2 class="csd-h2"><?php echo csd_e($rel['heading']); ?></h2>
        <div class="csd-prose-block">
          <p><?php echo csd_e($rel['body']); ?></p>
        </div>
      </section>
      <?php endif; ?>

      <!-- 4. When BMH joined a larger group -->
      <?php if (!empty($cs['storySections']['group'])):
        $grp = $cs['storySections']['group'];
      ?>
      <section class="csd-sec csd-reveal" id="group">
        <p class="csd-eyebrow"><b><?php echo csd_num('group', $tocNum); ?></b>Transition</p>
        <h2 class="csd-h2"><?php echo csd_e($grp['heading']); ?></h2>
        <div class="csd-prose-block">
          <p><?php echo csd_e($grp['body']); ?></p>
        </div>
      </section>
      <?php endif; ?>

      <!-- 5. What we look after today (standalone fallback if no gallery present) -->
      <?php if (!empty($cs['storySections']['institutions']) && empty($cs['gallery'])):
        $inst = $cs['storySections']['institutions'];
        $items = $inst['items'];
        $col1 = [];
        $col2 = [];
        if (count($items) === 4) {
          // Perfectly balanced collage matching reference image:
          // Left column: 01 and 04 (328 + 542 = 870 chars)
          // Right column: 02 and 03 (712 + 235 = 947 chars)
          $col1[] = ['idx' => 1, 'item' => $items[0]];
          $col1[] = ['idx' => 4, 'item' => $items[3]];
          $col2[] = ['idx' => 2, 'item' => $items[1]];
          $col2[] = ['idx' => 3, 'item' => $items[2]];
        } else {
          foreach ($items as $idx => $item) {
            if ($idx % 2 === 0) {
              $col1[] = ['idx' => $idx + 1, 'item' => $item];
            } else {
              $col2[] = ['idx' => $idx + 1, 'item' => $item];
            }
          }
        }
      ?>
      <section class="csd-sec csd-reveal" id="institutions">
        <p class="csd-eyebrow"><b><?php echo csd_num('institutions', $tocNum); ?></b>Institutions</p>
        <h2 class="csd-h2"><?php echo csd_e($inst['heading']); ?></h2>
        <div class="csd-inst-grid">
          <div class="csd-inst-col">
            <?php foreach ($col1 as $entry): $idx = $entry['idx']; $item = $entry['item']; ?>
              <div class="csd-inst-card<?php echo $idx === 1 ? ' csd-inst-card--featured' : ''; ?>" data-num="<?php echo str_pad((string)$idx, 2, '0', STR_PAD_LEFT); ?>" style="--card-order: <?php echo $idx; ?>;">
                <div class="csd-inst-icon"><?php echo csd_inst_icon($idx); ?></div>
                <h3><?php echo csd_e($item['name']); ?></h3>
                <?php foreach (explode("\n\n", $item['desc']) as $p): ?>
                  <p><?php echo nl2br(csd_e(trim($p))); ?></p>
                <?php endforeach; ?>
                <?php if (!empty($item['url'])): ?>
                  <a href="<?php echo esc_url($item['url']); ?>" target="_blank" rel="noopener" class="csd-inst-link">
                    <span><?php echo csd_e(!empty($item['btnText']) ? $item['btnText'] : 'Visit the site'); ?></span>
                    <?php echo $ico['out']; ?>
                  </a>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="csd-inst-col">
            <?php foreach ($col2 as $entry): $idx = $entry['idx']; $item = $entry['item']; ?>
              <div class="csd-inst-card<?php echo $idx === 1 ? ' csd-inst-card--featured' : ''; ?>" data-num="<?php echo str_pad((string)$idx, 2, '0', STR_PAD_LEFT); ?>" style="--card-order: <?php echo $idx; ?>;">
                <div class="csd-inst-icon"><?php echo csd_inst_icon($idx); ?></div>
                <h3><?php echo csd_e($item['name']); ?></h3>
                <?php foreach (explode("\n\n", $item['desc']) as $p): ?>
                  <p><?php echo nl2br(csd_e(trim($p))); ?></p>
                <?php endforeach; ?>
                <?php if (!empty($item['url'])): ?>
                  <a href="<?php echo esc_url($item['url']); ?>" target="_blank" rel="noopener" class="csd-inst-link">
                    <span><?php echo csd_e(!empty($item['btnText']) ? $item['btnText'] : 'Visit the site'); ?></span>
                    <?php echo $ico['out']; ?>
                  </a>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
      <?php endif; ?>

      <!-- 6. 150+ domains and 300+ email accounts -->
      <?php if (!empty($cs['storySections']['infrastructure'])):
        $infra = $cs['storySections']['infrastructure'];
      ?>
      <section class="csd-sec csd-reveal" id="infrastructure">
        <p class="csd-eyebrow"><b><?php echo csd_num('infrastructure', $tocNum); ?></b>Infrastructure</p>
        <h2 class="csd-h2"><?php echo csd_e($infra['heading']); ?></h2>
        <div class="csd-prose-block">
          <?php if (!empty($infra['domains'])): ?>
            <p><strong>Domains.</strong> <?php echo csd_e(preg_replace('/^Domains\.\s*/i', '', $infra['domains'])); ?></p>
          <?php endif; ?>
          <?php if (!empty($infra['email'])): ?>
            <p><strong>Email.</strong> <?php echo csd_e(preg_replace('/^Email\.\s*/i', '', $infra['email'])); ?></p>
          <?php endif; ?>
          <?php if (!empty($infra['ctaLinkText'])): ?>
            <p>
              <a href="<?php echo esc_url(home_url(!empty($infra['ctaLinkUrl']) ? $infra['ctaLinkUrl'] : '/services/hosting-email/')); ?>" class="csd-cta-textlink">
                <span><?php echo csd_e($infra['ctaLinkText']); ?></span>
                <?php echo $ico['arrow']; ?>
              </a>
            </p>
          <?php endif; ?>
        </div>

        <?php if (!empty($infra['comparisons'])): ?>
          <?php foreach ($infra['comparisons'] as $cmpKey => $cmp): ?>
            <div class="csd-compare-group">
              <?php if (!empty($cmp['title'])): ?>
                <h3 class="csd-compare-group__title"><span><?php echo csd_e($cmp['title']); ?></span></h3>
              <?php endif; ?>

              <div class="csd-compare-stage">
                <div class="csd-compare-row csd-compare-row--before">
                  <div class="csd-compare-mockup csd-compare-mockup--before">
                    <div class="csd-compare-card">
                      <div class="csd-compare-card__bar">
                        <i></i><i></i><i></i>
                      </div>
                      <div class="csd-compare-card__view">
                        <img src="<?php echo esc_url($cmp['before']['image']); ?>" alt="<?php echo csd_e(!empty($cmp['title']) ? $cmp['title'] . ' — Before' : 'Before'); ?>" loading="lazy">
                      </div>
                    </div>
                  </div>
                  <div class="csd-compare-tag csd-compare-tag--before">
                    <span class="csd-compare-tag__bar" aria-hidden="true"></span>
                    <span class="csd-compare-tag__title">Before</span>
                  </div>
                </div>

                <div class="csd-compare-row csd-compare-row--after">
                  <div class="csd-compare-tag csd-compare-tag--after">
                    <span class="csd-compare-tag__title">After</span>
                    <span class="csd-compare-tag__bar" aria-hidden="true"></span>
                  </div>
                  <div class="csd-compare-mockup csd-compare-mockup--after">
                    <div class="csd-compare-card">
                      <div class="csd-compare-card__bar">
                        <i></i><i></i><i></i>
                      </div>
                      <div class="csd-compare-card__view">
                        <img src="<?php echo esc_url($cmp['after']['image']); ?>" alt="<?php echo csd_e(!empty($cmp['title']) ? $cmp['title'] . ' — After' : 'After'); ?>" loading="lazy">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php elseif (!empty($infra['comparison'])):
          $cmp = $infra['comparison'];
        ?>
          <div class="csd-compare-stage">
            <div class="csd-compare-row csd-compare-row--before">
              <div class="csd-compare-mockup csd-compare-mockup--before">
                <div class="csd-compare-card">
                  <div class="csd-compare-card__bar">
                    <i></i><i></i><i></i>
                  </div>
                  <div class="csd-compare-card__view">
                    <img src="<?php echo esc_url($cmp['before']['image']); ?>" alt="<?php echo csd_e(!empty($cmp['title']) ? $cmp['title'] . ' — Before' : 'Before'); ?>" loading="lazy">
                  </div>
                </div>
              </div>
              <div class="csd-compare-tag csd-compare-tag--before">
                <span class="csd-compare-tag__bar" aria-hidden="true"></span>
                <span class="csd-compare-tag__title">Before</span>
              </div>
            </div>

            <div class="csd-compare-row csd-compare-row--after">
              <div class="csd-compare-tag csd-compare-tag--after">
                <span class="csd-compare-tag__title">After</span>
                <span class="csd-compare-tag__bar" aria-hidden="true"></span>
              </div>
              <div class="csd-compare-mockup csd-compare-mockup--after">
                <div class="csd-compare-card">
                  <div class="csd-compare-card__bar">
                    <i></i><i></i><i></i>
                  </div>
                  <div class="csd-compare-card__view">
                    <img src="<?php echo esc_url($cmp['after']['image']); ?>" alt="<?php echo csd_e(!empty($cmp['title']) ? $cmp['title'] . ' — After' : 'After'); ?>" loading="lazy">
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </section>
      <?php endif; ?>

    <?php else: ?>

      <section class="csd-sec csd-reveal" id="overview">
        <p class="csd-eyebrow"><b><?php echo csd_num('overview', $tocNum); ?></b>About the project</p>
        <h2 class="csd-h2">About the project</h2>

        <p class="csd-lead"><?php echo csd_e($overview ? $overview : $cs['tagline']); ?></p>
        <?php if (!empty($cs['sections'])): ?>
          <div class="csd-story">
            <?php foreach ($cs['sections'] as $sec): ?>
              <article>
                <h3><?php echo csd_e($sec['heading']); ?></h3>
                <p><?php echo csd_e($sec['body']); ?></p>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
      <?php if (!empty($featuredShot)): ?>
      <section class="csd-sec csd-gallery csd-reveal" id="website">
        <p class="csd-eyebrow"><b><?php echo csd_num('website', $tocNum); ?></b>Live website</p>
        <div class="csd-gallery__head">
          <h2 class="csd-h2">Live website</h2>
        </div>
        <div class="csd-gallery__grid is-single">
          <div class="csd-shot">
            <span class="csd-shot__view"><img src="<?php echo esc_url($featuredShot); ?>" alt="<?php echo csd_e($featuredTitle ? $featuredTitle : $cs['title']); ?>" loading="lazy"></span>
          </div>
        </div>
      </section>
      <?php endif; ?>

      <?php if (!empty($client) || !empty($services)): ?>
      <section class="csd-sec csd-facts-sec csd-reveal" id="facts">
        <p class="csd-eyebrow"><b><?php echo csd_num('facts', $tocNum); ?></b>Project details</p>
        <h2 class="csd-h2">Project details</h2>

        <div class="csd-facts-grid<?php echo empty($since) ? ' csd-facts-grid--nosince' : ''; ?>">
          <div class="csd-facts-grid__item csd-facts-grid__item--client">
            <span class="csd-facts-grid__label">Client</span>
            <div class="csd-facts-grid__val"><?php echo csd_e($client); ?></div>
          </div>

          <?php if (!empty($since)): ?>
          <div class="csd-facts-grid__item csd-facts-grid__item--since">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><?php echo $ico['f_cal']; ?></i>Working together since</span>
            <div class="csd-facts-grid__val"><span class="csd-facts-pill"><?php echo csd_e($since); ?></span></div>
          </div>
          <?php endif; ?>

          <?php if (!empty($about)): ?>
          <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><?php echo $ico['f_info']; ?></i><?php echo csd_e($aboutLabel); ?></span>
            <div class="csd-facts-grid__val csd-facts-grid__val--text"><?php echo csd_e($about); ?></div>
          </div>
          <?php endif; ?>

          <?php if (!empty($services)): ?>
          <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><?php echo $ico['f_layers']; ?></i>Services</span>
            <div class="csd-facts-grid__val">
              <ul class="csd-facts-tags">
                <?php foreach ($csd_tags($services) as $t): ?><li><?php echo csd_e($t); ?></li><?php endforeach; ?>
              </ul>
            </div>
          </div>
          <?php endif; ?>

          <?php if (!empty($platform)): ?>
          <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><?php echo $ico['f_stack']; ?></i>Platform</span>
            <div class="csd-facts-grid__val">
              <ul class="csd-facts-tags csd-facts-tags--tech">
                <?php foreach ($csd_tags($platform) as $t): ?><li><?php echo csd_e($t); ?></li><?php endforeach; ?>
              </ul>
            </div>
          </div>
          <?php endif; ?>

          <?php if (!empty($liveSitesList)): ?>
          <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><?php echo $ico['f_globe']; ?></i><?php echo count($liveSitesList) > 1 ? 'Live sites' : 'Live site'; ?></span>
            <div class="csd-facts-grid__val">
              <div class="csd-facts-sites-wrap">
                <?php $siteCount = count($liveSitesList); foreach ($liveSitesList as $idx => $s): ?>
                  <a href="<?php echo esc_url($s['url']); ?>" target="_blank" rel="noopener" class="csd-facts-site-link">
                    <span><?php echo csd_e(!empty($s['domain']) ? $s['domain'] : $s['url']); ?></span>
                    <?php echo $ico['out']; ?>
                  </a><?php if ($idx < $siteCount - 1): ?><span class="csd-facts-site-sep">·</span><?php endif; ?>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </section>
      <?php endif; ?>

      

      <?php if ($challenge): ?>
      <section class="csd-sec csd-reveal" id="challenge">
        <p class="csd-eyebrow"><b><?php echo csd_num('challenge', $tocNum); ?></b>What needed to change</p>
        <h2 class="csd-h2">The Challenge</h2>
        <div class="csd-challenge">
          <?php echo $ico['quote']; ?>
          <p><?php echo csd_e($challenge); ?></p>
        </div>
      </section>
      <?php endif; ?>

      <?php if (!empty($cs['requirements'])): ?>
      <section class="csd-sec csd-reveal" id="requirements">
        <p class="csd-eyebrow"><b><?php echo csd_num('requirements', $tocNum); ?></b>What the business needed</p>
        <h2 class="csd-h2">What the business needed</h2>
        <ul class="csd-reqs">
          <?php foreach ($cs['requirements'] as $i => $req): ?>
            <li><span class="n"><?php echo str_pad($i + 1, 2, '0', STR_PAD_LEFT); ?></span><span><?php echo $req; ?></span></li>
          <?php endforeach; ?>
        </ul>
      </section>
      <?php endif; ?>

      <?php if (!empty($cs['solution'])): ?>
      <section class="csd-sec csd-reveal" id="solution">
        <p class="csd-eyebrow"><b><?php echo csd_num('solution', $tocNum); ?></b>What we built</p>
        <h2 class="csd-h2">What we built</h2>
        <ul class="csd-sol">
          <?php foreach ($cs['solution'] as $i => $sol): ?>
            <li>
              <div class="csd-sol__top">
                <span class="csd-sol__ic" aria-hidden="true"><?php echo $ico['spark']; ?></span>
                <span class="csd-sol__n"><?php echo str_pad($i + 1, 2, '0', STR_PAD_LEFT); ?></span>
              </div>
              <?php echo $sol; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
      <?php endif; ?>

      <?php if ($techText || $techPills): ?>
      <section class="csd-sec csd-reveal" id="tech">
        <p class="csd-eyebrow"><b><?php echo csd_num('tech', $tocNum); ?></b>How it's built</p>
        <h2 class="csd-h2">Technologies Used</h2>
        <div class="csd-tech">
          <span class="csd-tech__ic" aria-hidden="true"><?php echo $ico['code']; ?></span>
          <?php if ($techPills): ?>
            <div class="csd-tech__pills"><?php foreach ($techPills as $t): ?><span><?php echo csd_e($t); ?></span><?php endforeach; ?></div>
          <?php else: ?>
            <p><?php echo csd_e($techText); ?></p>
          <?php endif; ?>
        </div>
      </section>
      <?php endif; ?>

      <?php if (isset($toc['results'])): ?>
      <section class="csd-sec csd-reveal" id="results">
        <p class="csd-eyebrow"><b><?php echo csd_num('results', $tocNum); ?></b>What changed after launch</p>
        <h2 class="csd-h2">What changed after launch</h2>

        <?php if (!empty($cs['stats'])): ?>
          <div class="csd-stats">
            <?php foreach ($cs['stats'] as $st):
              $num = ''; $suffix = '';
              if (preg_match('/^([\d,]+)(\D.*)$/u', $st['value'], $m)) { $num = str_replace(',', '', $m[1]); $suffix = $m[2]; }
            ?>
              <div class="csd-stat">
                <div class="csd-stat__v"<?php if ($num !== ''): ?> data-count="<?php echo csd_e($num); ?>" data-suffix="<?php echo csd_e($suffix); ?>"<?php endif; ?>><?php echo csd_e($st['value']); ?></div>
                <div class="csd-stat__l"><?php echo csd_e($st['label']); ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($cs['results'])): ?>
          <ul class="csd-results">
            <?php foreach ($cs['results'] as $res): ?>
              <li><span class="ck" aria-hidden="true"><?php echo $ico['check']; ?></span><span><?php echo $res; ?></span></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
      <?php endif; ?>

      <?php if (!empty($galleryRest)): ?>
      <section class="csd-sec csd-gallery csd-reveal" id="gallery">
        <p class="csd-eyebrow"><b><?php echo csd_num('gallery', $tocNum); ?></b>Inside the project</p>
        <div class="csd-gallery__head">
          <h2 class="csd-h2">Inside the project</h2>
        </div>
        <div class="csd-gallery__grid <?php echo count($galleryRest) === 1 ? 'is-single' : ''; ?>">
          <?php foreach ($galleryRest as $i => $imgSrc): ?>
            <?php
              $origIdx   = $i + 1;
              $shotTitle = !empty($cs['galleryTitles'][$origIdx]) ? $cs['galleryTitles'][$origIdx] : '';
            ?>
            <div class="csd-shot">
              <span class="csd-shot__view"><img src="<?php echo esc_url($imgSrc); ?>" alt="<?php echo csd_e($shotTitle ? $shotTitle : $cs['title']); ?> — screenshot <?php echo $origIdx + 1; ?>" loading="lazy"></span>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

    <?php endif; ?>

    </div>
  </div>



  <!-- ============ MORE WORK ============ -->
  <?php if (count($others) > 1): ?>
  <section class="csd-more">
    <div class="csd-wrap">
      <div class="csd-more__head csd-reveal">
        <h2 class="csd-h2">More of our work</h2>
        <a href="<?php echo esc_url(home_url('/case-studies/')); ?>" class="csd-btn csd-btn--line">View all case studies <?php echo $ico['arrow']; ?></a>
      </div>
      <div class="csd-more__grid">
        <?php $k = 0; foreach ($others as $item): ?>
          <a class="csd-card csd-reveal" style="--d:<?php echo ($k++ % 3) * 0.08; ?>s" href="<?php echo $caseUrl($item['id']); ?>">
            <span class="csd-card__media">
              <img src="<?php echo esc_url($item['cardImage']); ?>" alt="<?php echo csd_e($item['title']); ?>" loading="lazy">
              <span class="csd-card__go" aria-hidden="true"><?php echo $ico['out']; ?></span>
            </span>
            <span class="csd-card__chip"><?php echo csd_e($item['tag']); ?></span>
            <h3 class="csd-card__name"><?php echo csd_e($item['title']); ?></h3>
            <p class="csd-card__role"><?php echo csd_e($item['tagline']); ?></p>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ============ CTA ============ -->
  <section class="csd-cta-wrap">
    <div class="csd-wrap">
      <div class="csd-cta csd-reveal">
        <div>
          <h2><?php echo csd_e(!empty($cs['cta']['heading']) ? $cs['cta']['heading'] : ('Planning something like ' . $cs['title'] . '?')); ?></h2>
          <p><?php echo csd_e(!empty($cs['cta']['body']) ? $cs['cta']['body'] : ("Tell us what you're building — we'll show you how we'd approach it.")); ?></p>
        </div>
        <div class="csd-cta__actions">
          <a href="<?php echo esc_url(!empty($cs['cta']['btnUrl']) ? home_url($cs['cta']['btnUrl']) : home_url('/contact/')); ?>" class="csd-btn csd-btn--white">
            <?php echo csd_e(!empty($cs['cta']['btnText']) ? $cs['cta']['btnText'] : 'Start a project'); ?> <?php echo $ico['arrow']; ?>
          </a>
          <?php if (!empty($cs['cta']['secText'])): ?>
            <a href="<?php echo esc_url(!empty($cs['cta']['secUrl']) ? home_url($cs['cta']['secUrl']) : home_url('/contact/')); ?>" class="csd-btn csd-btn--glass">
              <?php echo csd_e($cs['cta']['secText']); ?> <?php echo $ico['arrow']; ?>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

</main>

<script>
(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasIO = 'IntersectionObserver' in window;

  /* ---- Header height sync ---- */
  var headerWrap = document.getElementById('cs-header-wrap');
  function syncHeaderHeight() {
    if (!headerWrap) return;
    var h = headerWrap.offsetHeight;
    if (h > 0) document.documentElement.style.setProperty('--cs-header-h', h + 'px');
    if (typeof queueFit === 'function') queueFit();
  }
  syncHeaderHeight();
  window.addEventListener('resize', syncHeaderHeight);
  window.addEventListener('load', syncHeaderHeight);

  /* ---- Auto-fit hero height to the viewport ----
     Shrinks the hero type/spacing (CSS var --fit) only when the bar would
     otherwise sit below the bottom edge of the window. */
  var hero = document.querySelector('.csd-hero');
  var facts = document.querySelector('.csd-hero__facts');
  var heroInner = document.querySelector('.csd-hero__inner');
  function fitHero() {
    if (!hero || (!facts && !heroInner)) return;
    hero.style.setProperty('--fit', '1');

    // 1. The hero fills exactly the space left on screen below wherever it starts
    //    (accounts for the real header height and the WordPress admin bar).
    var heroTop = hero.getBoundingClientRect().top + window.scrollY;
    hero.style.minHeight = Math.max(420, window.innerHeight - heroTop) + 'px';

    // 2. If the content is still taller than that, shrink the type until the bar fits.
    //    Measured from the hero's own edge, which is never animated.
    //    Without the facts bar, the buttons (last item) are what must stay on screen.
    var gap = facts ? (parseFloat(getComputedStyle(facts).marginBottom) || 0)
                    : (parseFloat(getComputedStyle(heroInner).paddingBottom) || 0);
    var limit = window.innerHeight - 8;
    var bottom = function () { return hero.getBoundingClientRect().bottom + window.scrollY - gap; };
    var fit = 1;
    while (bottom() > limit && fit > 0.45) {
      fit = Math.round((fit - 0.05) * 100) / 100;
      hero.style.setProperty('--fit', fit);
    }
  }
  var fitTimer;
  function queueFit() { clearTimeout(fitTimer); fitTimer = setTimeout(fitHero, 80); }
  fitHero();
  // Mobile browsers fire resize when the address bar hides; only refit when the width changes.
  var fitW = window.innerWidth;
  window.addEventListener('resize', function () { if (window.innerWidth !== fitW) { fitW = window.innerWidth; queueFit(); } });
  window.addEventListener('load', fitHero);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitHero);

  /* ---- Scroll reveal ---- */
  var reveals = document.querySelectorAll('.csd-reveal');
  if (hasIO && !reduce) {
    var ro = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); ro.unobserve(e.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach(function (el) { ro.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-in'); });
  }

  /* ---- Reading progress ---- */
  var bar = document.getElementById('csd-progress');
  var ticking = false;
  function onScroll() {
    ticking = false;
    var doc = document.documentElement;
    var max = doc.scrollHeight - window.innerHeight;
    if (bar) bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(window.scrollY / max, 1) : 0) + ')';
  }
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  onScroll();

  /* ---- Active section in sidebar + mobile chips ---- */
  var links = document.querySelectorAll('[data-sec]');
  var mTrack = document.querySelector('.csd-mnav__track');
  function setActive(key) {
    links.forEach(function (a) {
      var on = a.getAttribute('data-sec') === key;
      a.classList.toggle('is-active', on);
      if (on && mTrack && a.parentNode === mTrack) {
        mTrack.scrollTo({ left: a.offsetLeft - 20, behavior: reduce ? 'auto' : 'smooth' });
      }
    });
  }
  if (hasIO && links.length) {
    var current = null;
    var so = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          var key = e.target.id;
          if (key !== current) { current = key; setActive(key); }
        }
      });
    }, { rootMargin: '-35% 0px -60% 0px' });
    var seen = {};
    links.forEach(function (a) {
      var key = a.getAttribute('data-sec');
      if (seen[key]) return; seen[key] = true;
      var sec = document.getElementById(key);
      if (sec) so.observe(sec);
    });
  }

  /* ---- Spotlight on solution cards ---- */
  document.querySelectorAll('.csd-sol li').forEach(function (card) {
    card.addEventListener('pointermove', function (e) {
      var r = card.getBoundingClientRect();
      card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      card.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  });

  /* ---- Count-up stats (numbers with a suffix like +, %) ---- */
  var counters = document.querySelectorAll('.csd-stat__v[data-count]');
  if (counters.length && hasIO && !reduce) {
    var fmt = function (n) { return n.toLocaleString('en-US'); };
    counters.forEach(function (c) { c.textContent = '0' + c.getAttribute('data-suffix'); });
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        co.unobserve(e.target);
        var el = e.target, target = parseInt(el.getAttribute('data-count'), 10), suffix = el.getAttribute('data-suffix'), t0 = null;
        (function step(now) {
          if (!t0) t0 = now;
          var p = Math.min((now - t0) / 1800, 1), eased = 1 - Math.pow(1 - p, 3);
          el.textContent = fmt(Math.floor(eased * target)) + suffix;
          if (p < 1) requestAnimationFrame(step); else el.textContent = fmt(target) + suffix;
        })(performance.now());
      });
    }, { threshold: 0.4 });
    counters.forEach(function (c) { co.observe(c); });
  }
})();
</script>
<?php include 'footer.php'; ?>
</body>
</html>