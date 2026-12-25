<?php
/**
 * header.php — WordPress theme header
 *
 * Active nav-link highlighting uses db_is_active_wp(), which is now defined
 * in functions.php (it also highlights "Services" on service child pages and
 * "Case-Studies" on the case study archive/single pages).
 *
 * IMPORTANT: for the nav links below to highlight and work correctly,
 * create WordPress Pages with these exact slugs:
 *   services, our-works, healthcare, about, case-studies, contact
 */

// Safety net in case functions.php is ever swapped out.
if (!function_exists('db_is_active_wp')) {
    function db_is_active_wp($slug) {
        return is_page($slug) ? ' is-active' : '';
    }
}
?>
<?php if (!did_action('wp_head')): ?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="https://gmpg.org/xfn/11">
<link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php endif; ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/style.css'); ?>">

<style>
  /* ═══════════════════════════════════════════════
     BASE OVERRIDES (all viewports)
  ═══════════════════════════════════════════════ */
  :root {
    --hdr-accent:   #46e0c9;
    --hdr-accent2:  #5b7bff;
    --hdr-dark:     #0a0e17;
    --hdr-blue:     rgb(61, 90, 254);
    --hdr-h:        72px;
  }

  body { padding-top: var(--hdr-h); }

  /* Logo */
  .db-header .db-logo {
    position: relative !important;
    display: inline-flex !important;
    align-items: center !important;
    padding-top: 11px !important;
    overflow: visible !important;
  }
  .db-header .db-logo__img {
    height: 46px !important;
    width: auto !important;
  }
  .db-header .db-logo__xmas-cap {
    position: absolute;
    top: -6px;
    left: -11px;
    width: 40px;
    height: 32px;
    transform: rotate(-10deg);
    transform-origin: center center;
    pointer-events: none;
    z-index: 2;
    filter: drop-shadow(0 2px 3px rgba(15, 23, 42, 0.22));
  }

  /* Fixed header */
  .db-header {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    height: var(--hdr-h) !important;
    z-index: 1000 !important;
    background: #ffffff !important;
    box-shadow: none !important;
  }
  /* Header content width (logo, nav, button) */
  .db-header .db-header__inner {
    width: 100% !important;
    max-width: 1680px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    box-sizing: border-box !important;
  }
  .db-header::after, .db-header::before,
  .db-header__inner::after, .db-header__inner::before {
    display: none !important;
    content: none !important;
  }

  /* Desktop nav links */
  .db-header .db-nav__link {
    font-size: 15.5px;
    font-weight: 600;
    color: #1a1a2e !important;
    text-decoration: none !important;
    background: transparent !important;
    box-shadow: none !important;
    background-image: none !important;
  }
  .db-header .db-nav__link::after,
  .db-header .db-nav__link::before { display: none !important; content: none !important; }

  .db-header .db-nav__caret {
    color: #1a1a2e !important;
    transition: transform 0.25s ease !important;
  }

  /* Desktop nav ul — horizontal row (extra breathing room between items) */
  .db-header .db-nav__scroll > ul {
    display: flex;
    align-items: center;
    gap: 32px;
    list-style: none;
    margin: 0;
    padding: 0;
  }

  /* Mega menu desktop colours */
  .db-header .db-mega { z-index: 60 !important; }
  .db-header .db-mega__intro h3   { color: #f2f4f9 !important; }
  .db-header .db-mega__col h4     { color: #f2f4f9 !important; }
  .db-header .db-mega__col ul li a,
  .db-header .db-mega__intro a    { color: #8992a8 !important; }
  .db-header .db-mega__col ul li a:hover,
  .db-header .db-mega__intro a:hover { color: #f2f4f9 !important; }

  /* Desktop burger hidden */
  .db-burger { display: none !important; }

  /* Desktop: ensure nav shows as horizontal flex row */
  @media (min-width: 1200px) and (hover: hover), (min-width: 1401px) {
    .db-nav {
      display: flex !important;
      position: static !important;
      flex: 1 !important;
      align-items: center !important;
      justify-content: center !important;
      opacity: 1 !important;
      visibility: visible !important;
      transform: none !important;
      pointer-events: auto !important;
      background: transparent !important;
      height: auto !important;
      width: auto !important;
      overflow: visible !important;
      padding: 0 !important;
    }
    .db-mobile-contact { display: none !important; }
    .db-call-btn { display: none !important; }
    .db-header .db-nav__item--mobile-only { display: none !important; }

    /* Services dropdown: centered panel (max 1680px, same as the header row) */
    .db-header .db-mega {
      left: 0 !important;
      right: 0 !important;
      margin-left: auto !important;
      margin-right: auto !important;
      width: 100% !important;
      max-width: 1680px !important;
      box-sizing: border-box !important;
      padding: 72px 40px !important;
      gap: 32px !important;
      grid-template-columns: 1.3fr 1fr 1fr 1.2fr !important;
      border-radius: 0 0 16px 16px !important;
    }
    .db-header .db-mega__intro h3 {
      font-size: 26px !important;
      line-height: 1.25 !important;
    }
  }

  /* ═══════════════════════════════════════════════
     PHONES + ALL TABLETS (burger menu)
     Any screen under 1200px, plus touch screens up to 1400px
     (iPad Pro 13" is 1032px portrait / 1376px landscape)
  ═══════════════════════════════════════════════ */
  @media (max-width: 1199px), (hover: none) and (max-width: 1400px) {

    .db-burger {
      display: flex !important;
      flex-direction: column !important;
      justify-content: center !important;
      align-items: flex-end !important;
      gap: 6px !important;
      width: 40px !important;
      height: 40px !important;
      padding: 0 4px !important;
      border: none !important;
      border-radius: 8px !important;
      background: transparent !important;
      cursor: pointer !important;
      z-index: 1100 !important;
      position: relative !important;
      flex-shrink: 0 !important;
    }

    .db-burger .burger-bar {
      height: 3px;
      border-radius: 3px;
      transform-origin: center;
      transition: width 0.3s ease, transform 0.3s cubic-bezier(0.23,1,0.32,1), opacity 0.2s ease, background 0.2s ease;
      display: block;
    }
    .db-burger .burger-bar.line-1 { width: 10px; background: var(--hdr-blue); }
    .db-burger .burger-bar.line-2 { width: 20px; background: var(--hdr-accent); }
    .db-burger .burger-bar.line-3 { width: 30px; background: var(--hdr-blue); }

    .db-header.menu-open .burger-bar.line-1,
    .db-header.menu-open .burger-bar.line-2,
    .db-header.menu-open .burger-bar.line-3 {
      width: 24px;
    }
    .db-header.menu-open .burger-bar.line-1 {
      transform: translateY(9px) rotate(45deg);
      background: var(--hdr-blue);
    }
    .db-header.menu-open .burger-bar.line-2 {
      opacity: 0;
      transform: scaleX(0);
    }
    .db-header.menu-open .burger-bar.line-3 {
      transform: translateY(-9px) rotate(-45deg);
      background: var(--hdr-blue);
    }

    .db-actions .db-cta { display: none !important; }

    .db-call-btn {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      width: 40px !important;
      height: 40px !important;
      border-radius: 8px !important;
      background: transparent !important;
      color: var(--hdr-blue) !important;
      margin-right: 2px !important;
    }
    .db-call-btn svg { stroke: var(--hdr-blue) !important;width: 22px !important; height: 22px !important; }

    .db-nav {
      display: block !important;
      position: fixed !important;
      top: var(--hdr-h) !important;
      left: 0 !important;
      right: 0 !important;
      bottom: 0 !important;
      width: 100% !important;
      height: calc(100vh - var(--hdr-h)) !important;
      height: calc(100dvh - var(--hdr-h)) !important;
      overflow: hidden !important;
      z-index: 1000 !important;
      padding: 0 !important;
      margin: 0 !important;
      background: #ffffff !important;
      opacity: 0 !important;
      transform: translateX(100%) !important;
      transition: opacity 0.32s ease, transform 0.32s cubic-bezier(0.23,1,0.32,1) !important;
      pointer-events: none !important;
      visibility: hidden !important;
    }
    .db-nav.is-open {
      opacity: 1 !important;
      transform: translateX(0) !important;
      pointer-events: auto !important;
      visibility: visible !important;
    }

    .db-nav__scroll {
      height: 100% !important;
      overflow-y: auto !important;
      overflow-x: hidden !important;
      -webkit-overflow-scrolling: touch !important;
    }

    .db-nav > .db-nav__scroll > ul {
      display: flex !important;
      flex-direction: column !important;
      gap: 0 !important;
      list-style: none !important;
      margin: 0 !important;
      padding: 8px 0 150px !important;
      width: 100% !important;
    }

    .db-nav .db-nav__item {
      display: block !important;
      width: 100% !important;
      opacity: 1 !important;
      transform: none !important;
      border-bottom: 1px solid rgba(61,90,254,0.12) !important;
      position: relative !important;
    }

    .db-nav .db-nav__link {
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      width: 100% !important;
      padding: 16px 20px !important;
      font-size: 17px !important;
      font-weight: 600 !important;
      text-transform: none !important;
      letter-spacing: -0.005em !important;
      font-family: 'Inter', sans-serif !important;
      color: #0b1324 !important;
      text-decoration: none !important;
      border: none !important;
      background: transparent !important;
      transition: background 0.2s ease !important;
      line-height: 1.1 !important;
    }
    .db-nav .db-nav__link:hover,
    .db-nav .db-nav__link:focus {
      color: #000000 !important;
      background: rgba(61,90,254,0.06) !important;
    }
    .db-nav .db-nav__link.is-active {
      color: var(--hdr-blue) !important;
      font-weight: 600 !important;
    }
    .db-nav .db-nav__link.is-active::before,
    .db-nav .db-nav__link.is-active::after { display: none !important; }

    .db-nav .db-nav__caret {
      width: 12px !important;
      height: 12px !important;
      color: #000000 !important;
      flex-shrink: 0 !important;
      transition: transform 0.3s ease !important;
    }
    .db-nav .db-nav__item.is-open > .db-nav__link .db-nav__caret {
      transform: rotate(180deg) !important;
      color: #000000 !important;
    }
    .db-nav .db-nav__item.is-open > .db-nav__link {
      color: var(--hdr-blue) !important;
    }
    .db-nav .db-nav__item.is-open > .db-nav__link .db-nav__caret { color: var(--hdr-blue) !important; }
    .db-nav .db-nav__item.is-open { background: rgba(61,90,254,0.03) !important; }

    /* Keep everything inside the screen width, whatever the theme stylesheet does */
    .db-nav, .db-nav *, .db-mobile-contact, .db-mobile-contact * { box-sizing: border-box !important; }
    .db-nav a, .db-nav h4, .db-mobile-cta { text-decoration: none !important; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important; }

    /* One Contact on phones: the big "Contact Us" button at the bottom stays */
    .db-header .db-nav__item--desktop-only { display: none !important; }

    .db-nav .db-mega {
      display: block !important;
      position: static !important;
      top: auto !important;
      left: auto !important;
      width: 100% !important;
      height: auto !important;
      background: rgba(61,90,254,0.04) !important;
      border: none !important;
      border-radius: 0 !important;
      padding: 0 !important;
      box-shadow: none !important;
      transform: none !important;
      opacity: 1 !important;
      visibility: visible !important;
      max-height: 0 !important;
      overflow: hidden !important;
      transition: max-height 0.38s cubic-bezier(0.4,0,0.2,1) !important;
    }
    /* --sub-h is the sub-menu's exact height, measured by the script below,
       so opening and closing run at the same even speed */
    .db-nav .db-nav__item.is-open .db-mega {
      max-height: var(--sub-h, 1200px) !important;
      box-shadow: inset 0 1px 0 rgba(61,90,254,0.12) !important;
    }
    .db-nav .db-mega .db-mega__col:last-child { padding-bottom: 14px !important; }
    .db-mega__intro { display: none !important; }

    .db-nav .db-mega__col {
      display: block !important;
      width: 100% !important;
      padding: 6px 20px 4px 32px !important;
      margin: 0 !important;
      border-bottom: none !important;
    }
    .db-nav .db-mega__col:last-child { border-bottom: none !important; }

    .db-nav .db-mega__col h4 {
      font-size: 11px !important;
      font-weight: 700 !important;
      text-transform: uppercase !important;
      letter-spacing: 0.1em !important;
      color: #64748b !important;
      margin: 10px 0 4px !important;
      padding: 0 !important;
      display: flex !important;
      align-items: center !important;
      gap: 6px !important;
    }
    .db-nav .db-mega__col h4 svg { display: none !important; }
    .db-nav .db-mega__col h4[style] { margin-top: 16px !important; }

    .db-nav .db-mega__col ul {
      list-style: none !important;
      margin: 0 0 8px !important;
      padding: 0 !important;
      display: flex !important;
      flex-direction: column !important;
      gap: 0 !important;
    }
    .db-nav .db-mega__col ul li { display: block !important; margin: 0 !important; padding: 0 !important; }
    .db-nav .db-mega__col ul li a {
      display: block !important;
      padding: 8px 0 !important;
      font-size: 15px !important;
      font-weight: 500 !important;
      color: #1f2937 !important;
      transition: padding-left 0.2s ease !important;
    }
    .db-nav .db-mega__col ul li a:hover {
      color: var(--hdr-blue) !important;
      padding-left: 6px !important;
    }

    .db-mobile-contact {
      display: block !important;
      position: absolute !important;
      left: 0 !important;
      right: 0 !important;
      bottom: 0 !important;
      padding: 14px 20px calc(14px + env(safe-area-inset-bottom)) !important;
      margin: 0 !important;
      background: #ffffff !important;
      border-top: 1px solid rgba(61,90,254,0.15) !important;
      z-index: 1001 !important;
    }
    .db-mobile-cta {
      display: block !important;
      width: 100% !important;
      padding: 14px 20px !important;
      text-align: center !important;
      border-radius: 12px !important;
      background: var(--hdr-blue) !important;
      color: #fff !important;
      font-size: 15px !important;
      font-weight: 600 !important;
      letter-spacing: 0.01em !important;
      transition: opacity 0.2s ease, transform 0.2s ease !important;
    }
    .db-mobile-cta:hover { opacity: 0.9 !important; transform: translateY(-1px) !important; }
    .db-mobile-cta:active { transform: scale(0.98) !important; }

    .db-mobile-socials {
      display: flex !important;
      gap: 12px !important;
      margin-top: 12px !important;
      justify-content: center !important;
    }
    .db-mobile-socials a {
      width: 38px !important; height: 38px !important;
      border-radius: 10px !important;
      border: 1px solid rgba(61,90,254,0.25) !important;
      display: flex !important; align-items: center !important; justify-content: center !important;
      color: var(--hdr-blue) !important;
      transition: all 0.2s ease !important;
    }
    .db-mobile-socials a svg { width: 16px !important; height: 16px !important; }
    .db-mobile-socials a:hover { color: var(--hdr-blue) !important; border-color: var(--hdr-blue) !important; background: rgba(61,90,254,0.08) !important; }
  }

  @media (min-width: 1200px) and (hover: hover), (min-width: 1401px) {
    .db-mobile-contact { display: none !important; }
    .db-burger { display: none !important; }
    .db-call-btn { display: none !important; }
  }

  /* Healthcare & standard dropdown menu */
  .db-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    min-width: 260px;
    background: #ffffff !important;
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-radius: 12px;
    box-shadow: 0 16px 36px -12px rgba(11, 19, 36, 0.14);
    padding: 10px 0;
    list-style: none;
    margin: 8px 0 0;
    opacity: 0;
    visibility: hidden;
    transform: translateY(8px);
    transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
    z-index: 100;
  }
  .db-nav__item.is-open .db-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
  }
  .db-dropdown li {
    margin: 0;
    padding: 0;
  }
  .db-dropdown li a {
    display: flex;
    align-items: center;
    padding: 11px 20px;
    font-size: 14.5px;
    font-weight: 500;
    color: #1a1a2e !important;
    text-decoration: none;
    transition: background 0.15s ease, color 0.15s ease;
  }
  .db-dropdown li a:hover {
    background: #f1f5f9;
    color: var(--hdr-blue) !important;
  }

  @media (max-width: 1199px), (hover: none) and (max-width: 1400px) {
    .db-nav .db-dropdown {
      position: static !important;
      top: auto !important;
      left: auto !important;
      width: 100% !important;
      border: none !important;
      border-radius: 0 !important;
      box-shadow: none !important;
      background: rgba(61,90,254,0.04) !important;
      padding: 0 !important;
      margin: 0 !important;
      max-height: 0 !important;
      overflow: hidden !important;
      transition: max-height 0.38s cubic-bezier(0.4,0,0.2,1) !important;
    }
    .db-nav .db-nav__item.is-open .db-dropdown {
      max-height: var(--sub-h, 600px) !important;
      box-shadow: inset 0 1px 0 rgba(61,90,254,0.12) !important;
    }
    .db-nav .db-dropdown li:first-child { padding-top: 4px !important; }
    .db-nav .db-dropdown li:last-child  { padding-bottom: 10px !important; }
    .db-nav .db-dropdown li a {
      font-size: 15px !important;
      padding: 10px 20px 10px 32px !important;
      font-weight: 500 !important;
      color: #1f2937 !important;
      border-bottom: none !important;
    }
    .db-nav .db-dropdown li a:hover { color: var(--hdr-blue) !important; background: transparent !important; }

    /* Sub-menu links fade in just behind the opening panel */
    .db-nav .db-mega__col,
    .db-nav .db-dropdown li {
      opacity: 0;
      transform: translateY(-6px);
      transition: opacity 0.2s ease, transform 0.3s ease;
    }
    .db-nav .db-nav__item.is-open .db-mega__col,
    .db-nav .db-nav__item.is-open .db-dropdown li {
      opacity: 1;
      transform: none;
      transition: opacity 0.3s ease 0.08s, transform 0.35s cubic-bezier(0.23,1,0.32,1) 0.08s;
    }
    .db-nav .db-nav__item { transition: background 0.3s ease !important; }
  }

  /* ═══════════════════════════════════════════════
     TABLETS  601px and up (portrait and landscape)
     Menu slides in as a side panel with a dimmed page behind it,
     and the "Website Checker" button stays in the header bar.
  ═══════════════════════════════════════════════ */
  .db-scrim { display: none; }
  @media (min-width: 601px) and (max-width: 1199px), (min-width: 601px) and (hover: none) and (max-width: 1400px) {
    .db-nav {
      left: auto !important;
      width: min(440px, 100%) !important;
      box-shadow: -24px 0 48px -16px rgba(11,19,36,0.22) !important;
    }
    .db-scrim {
      display: block;
      position: fixed;
      top: var(--hdr-h);
      left: 0; right: 0; bottom: 0;
      background: rgba(11,19,36,0.38);
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.32s ease, visibility 0.32s;
      z-index: 999;
    }
    .db-scrim.is-on { opacity: 1; visibility: visible; }

    .db-header .db-actions .db-cta { display: inline-flex !important; align-items: center !important; white-space: nowrap !important; }
    .db-header .db-nav__item--mobile-only { display: none !important; }
    .db-header .db-actions { gap: 10px !important; }
  }

  /* ═══════════════════════════════════════════════
     SMALL LAPTOPS  1200px – 1279px (mouse / trackpad)
     Full menu still shows, with slightly tighter spacing.
  ═══════════════════════════════════════════════ */
  @media (min-width: 1200px) and (max-width: 1279px) and (hover: hover) {
    .db-header .db-header__inner { padding-left: 24px !important; padding-right: 24px !important; }
    .db-header .db-nav__scroll > ul { gap: 24px; }
    .db-header .db-nav__link { white-space: nowrap; }
    .db-header .db-cta { white-space: nowrap !important; }
    .db-header .db-mega {
      padding: 48px 28px !important;
      gap: 24px !important;
      grid-template-columns: 1.1fr 1fr 1fr 1fr !important;
    }
    .db-header .db-mega__intro h3 { font-size: 22px !important; }
  }

  @media (prefers-reduced-motion: reduce) {
    .db-nav, .db-nav *, .db-scrim, .db-burger .burger-bar { transition: none !important; }
  }

</style>

<header class="db-header">
  <div class="db-header__inner">

    <a href="<?php echo esc_url(home_url('/')); ?>" class="db-logo" aria-label="Digibeat home">
      <svg class="db-logo__xmas-cap" viewBox="0 0 64 58" fill="none" aria-hidden="true">
        <defs>
          <linearGradient id="dbXmasRed" x1="18" y1="8" x2="50" y2="38" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#EF4444"/>
            <stop offset="55%" stop-color="#DC2626"/>
            <stop offset="100%" stop-color="#991B1B"/>
          </linearGradient>
          <linearGradient id="dbXmasFur" x1="16" y1="30" x2="56" y2="44" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#FFFFFF"/>
            <stop offset="100%" stop-color="#E2E8F0"/>
          </linearGradient>
        </defs>
        <!-- Red hat curving slightly to the left (shorter drape) -->
        <path d="M53 33C50 16 38 7 24 9C16 10 11 15 10 22L18 24C20 19 23 17 26 17C22 21 20 27 20 33H53Z" fill="url(#dbXmasRed)"/>
        <!-- Fluffy white brim tilted along top-left corner of D -->
        <rect x="17" y="31" width="39" height="11" rx="5.5" fill="url(#dbXmasFur)" stroke="#CBD5E1" stroke-width="1"/>
        <!-- White pom-pom higher on the left -->
        <circle cx="11" cy="23" r="6" fill="url(#dbXmasFur)" stroke="#CBD5E1" stroke-width="1"/>
      </svg>
      <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/DigiBeat-logo.png'); ?>" alt="Digibeat" class="db-logo__img">
    </a>

    <!-- Primary nav -->
    <nav class="db-nav" aria-label="Primary" id="db-nav">
      <div class="db-nav__scroll">
      <ul>
        <li class="db-nav__item" data-menu="healthcare">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="db-nav__link<?php echo db_is_active_wp('healthcare'); ?>">
            Healthcare
            <svg class="db-nav__caret" viewBox="0 0 10 6"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <ul class="db-dropdown">
            <li><a href="<?php echo esc_url(home_url('/healthcare/hospitals/')); ?>">Hospitals</a></li>
            <li><a href="<?php echo esc_url(home_url('/healthcare/clinics/')); ?>">Clinics &amp; Doctors</a></li>
            <li><a href="<?php echo esc_url(home_url('/healthcare/ayurveda/')); ?>">Ayurveda &amp; Homoeopathy</a></li>
            <!-- <li><a href="<?php echo esc_url(home_url('/healthcare-industries/')); ?>">Other Industries</a></li> -->
          </ul>
        </li>

        <li class="db-nav__item" data-menu="services">
          <a href="<?php echo esc_url(home_url('/services/')); ?>" class="db-nav__link<?php echo db_is_active_wp('services'); ?>">
            Services
            <svg class="db-nav__caret" viewBox="0 0 10 6"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>

          <div class="db-mega">
            <div class="db-mega__intro">
              <h3>Engineering<br>Innovative Solutions<br>for Tomorrow's<br>Businesses</h3>
              <a href="<?php echo esc_url(home_url('/services/')); ?>">Discover More →</a>
            </div>

            <!-- BUILD -->
            <div class="db-mega__col">
              <h4>Build <svg width="14" height="14" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10"/></svg></h4>
              <ul>
                <li><a href="<?php echo esc_url(home_url('/services/website-development/')); ?>">Website Development</a></li>
                <li><a href="<?php echo esc_url(home_url('/services/web-design/')); ?>">Web Design</a></li>
                <li><a href="<?php echo esc_url(home_url('/services/custom-web-apps/')); ?>">Custom Web Apps</a></li>
                <li><a href="<?php echo esc_url(home_url('/services/e-commerce/')); ?>">E-commerce</a></li>
                <li><a href="<?php echo esc_url(home_url('/services/mobile-apps/')); ?>">Mobile Apps</a></li>
              </ul>
            </div>

            <!-- GROW -->
            <div class="db-mega__col">
              <h4>Grow <svg width="14" height="14" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10"/></svg></h4>
              <ul>
                <li><a href="<?php echo esc_url(home_url('/services/seo/')); ?>">SEO</a></li>
                <li><a href="<?php echo esc_url(home_url('/services/google-ads/')); ?>">Google Ads</a></li>
                <li><a href="<?php echo esc_url(home_url('/services/social-media/')); ?>">Social Media Marketing</a></li>
                <li><a href="<?php echo esc_url(home_url('/services/branding/')); ?>">Branding &amp; Design</a></li>
              </ul>
            </div>

            <!-- RUN -->
            <div class="db-mega__col">
              <h4>Run <svg width="14" height="14" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10"/></svg></h4>
              <ul>
                <li><a href="<?php echo esc_url(home_url('/services/website-maintenance/')); ?>">Website Maintenance (Care Plan)</a></li>
                <li><a href="<?php echo esc_url(home_url('/services/hosting-email/')); ?>">Hosting &amp; Email</a></li>
              </ul>
            </div>

          </div>
        </li>

      

        <li class="db-nav__item">
          <a href="<?php echo esc_url(home_url('/our-works/')); ?>" class="db-nav__link<?php echo db_is_active_wp('our-works'); ?>">Our Works</a>
        </li>
        <li class="db-nav__item">
          <a href="<?php echo esc_url(home_url('/package/')); ?>" class="db-nav__link<?php echo (isset($active_page) && ($active_page === 'package' || $active_page === 'pricing')) || db_is_active_wp('package') || db_is_active_wp('pricing') ? ' is-active' : ''; ?>">Packages</a>
        </li>
        

        <li class="db-nav__item" data-menu="about ">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="db-nav__link<?php echo db_is_active_wp(''); ?>">
            About
            <svg class="db-nav__caret" viewBox="0 0 10 6"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <ul class="db-dropdown">
            <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About Us</a></li>
             <li><a href="<?php echo esc_url(home_url('/case-studies/')); ?>">Case Studies</a></li>
            <li><a href="<?php echo esc_url(home_url('/clients/')); ?>">Our Clients</a></li>
            <li><a href="<?php echo esc_url(home_url('/testimonials/')); ?>">Testimonials</a></li>
             <li><a href="<?php echo esc_url(home_url('/careers/')); ?>">Careers</a></li>
            <li><a href="<?php echo esc_url(home_url('/blogs/')); ?>">Blogs</a></li>
          </ul>
        </li>
        
        <li class="db-nav__item db-nav__item--desktop-only">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="db-nav__link<?php echo db_is_active_wp('contact'); ?>">Contact</a>
        </li>
        <li class="db-nav__item db-nav__item--mobile-only">
          <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="db-nav__link<?php echo db_is_active_wp('website-health-check'); ?>">Website Checker</a>
        </li>
      </ul>
      </div>

      <!-- Mobile-only bottom fixed CTA -->
      <div class="db-mobile-contact">
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="db-mobile-cta">Contact Us</a>
        <div class="db-mobile-socials">
          <a href="https://www.linkedin.com/company/digibeatonline/" aria-label="LinkedIn">
            <svg viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
          </a>
          <a href="https://www.instagram.com/digibeat.in?igsh=b2ljNnhsMDFpNTZw" aria-label="Instagram">
            <svg viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
          <a href="https://www.facebook.com/share/1DJYsXE5Qi/" aria-label="Facebook" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.5 9.87v-6.98H7.9V12h2.6V9.8c0-2.56 1.53-3.97 3.87-3.97 1.12 0 2.29.2 2.29.2v2.52h-1.29c-1.27 0-1.67.79-1.67 1.6V12h2.84l-.45 2.89h-2.39v6.98A10 10 0 0 0 22 12z"/></svg>
          </a>
        </div>
      </div>
    </nav>

    <!-- Desktop / right actions -->
    <div class="db-actions">
      <a href="tel:+919526157470" class="db-icon-btn db-call-btn" aria-label="Call us">
        <svg viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.7a2 2 0 0 1-.4 2.1L8.1 9.7a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.4c.9.3 1.8.5 2.7.6a2 2 0 0 1 1.9 2.2Z"/></svg>
      </a>
      <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="db-cta<?php echo db_is_active_wp('website-health-check'); ?>">Website Checker</a>
      <button class="db-icon-btn db-burger" aria-label="Open menu" id="db-burger-btn">
        <span class="burger-bar line-1"></span>
        <span class="burger-bar line-2"></span>
        <span class="burger-bar line-3"></span>
      </button>
    </div>

  </div>
</header>

<script>
(function () {
  var header    = document.querySelector('.db-header');
  var nav       = document.getElementById('db-nav');
  var burgerBtn = document.getElementById('db-burger-btn');
  var scroller  = nav ? nav.querySelector('.db-nav__scroll') : null;
  /* Same rule as the CSS: under 1200px, or a touch screen up to 1400px */
  var burgerMQ  = window.matchMedia('(max-width: 1199px), (hover: none) and (max-width: 1400px)');

  var isBurger  = function () { return burgerMQ.matches; };
  var noHover   = window.matchMedia ? window.matchMedia('(hover: none)') : { matches: false };
  var reduce    = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Dimmed page behind the tablet side panel (tap it to close) */
  var scrim = document.createElement('div');
  scrim.className = 'db-scrim';
  scrim.setAttribute('aria-hidden', 'true');
  document.body.appendChild(scrim);

  var menuItems = document.querySelectorAll('.db-nav__item[data-menu]');

  /* Measure the sub-menu so it opens to its exact height */
  function measure(item) {
    var sub = item.querySelector('.db-mega, .db-dropdown');
    if (sub) item.style.setProperty('--sub-h', sub.scrollHeight + 'px');
  }

  /* After a sub-menu opens in the burger menu, bring it into view if it ran off the bottom */
  function revealItem(item) {
    if (!scroller) return;
    setTimeout(function () {
      if (!item.classList.contains('is-open')) return;
      var box = scroller.getBoundingClientRect();
      var bar = nav.querySelector('.db-mobile-contact');
      var visibleBottom = box.bottom - (bar ? bar.offsetHeight : 0) - 12;
      var r = item.getBoundingClientRect();
      if (r.bottom > visibleBottom) {
        var by = Math.min(r.bottom - visibleBottom, r.top - box.top - 8);
        if (by > 0) scroller.scrollBy({ top: by, behavior: reduce ? 'auto' : 'smooth' });
      }
    }, 400);
  }

  function closeAll(except) {
    menuItems.forEach(function (i) {
      if (i !== except) {
        i.classList.remove('is-open');
        var l = i.querySelector('.db-nav__link');
        if (l) l.setAttribute('aria-expanded', 'false');
      }
    });
  }

  menuItems.forEach(function (item) {
    var link  = item.querySelector('.db-nav__link');
    link.setAttribute('aria-haspopup', 'true');
    link.setAttribute('aria-expanded', 'false');

    var open  = function () {
      if (isBurger()) measure(item);
      item.classList.add('is-open');
      link.setAttribute('aria-expanded', 'true');
    };
    var close = function () {
      item.classList.remove('is-open');
      link.setAttribute('aria-expanded', 'false');
    };

    item.addEventListener('mouseenter', function () {
      if (!isBurger() && !noHover.matches) open();
    });
    item.addEventListener('mouseleave', function () {
      if (!isBurger() && !noHover.matches) close();
    });

    link.addEventListener('click', function (e) {
      if (isBurger()) {
        /* Burger menu: tap toggles the sub-menu */
        e.preventDefault();
        if (item.classList.contains('is-open')) {
          close();
        } else {
          closeAll(item);
          open();
          revealItem(item);
        }
      } else if (noHover.matches && !item.classList.contains('is-open')) {
        /* Large touch screens (iPad Pro etc.) with the full menu:
           first tap opens the dropdown, second tap follows the link */
        e.preventDefault();
        closeAll(item);
        open();
      }
    });
  });

  /* Tap outside an open dropdown (full menu on touch screens) closes it */
  document.addEventListener('click', function (e) {
    if (!isBurger() && !e.target.closest('.db-nav__item[data-menu]')) closeAll();
  });

  function openMenu() {
    nav.classList.add('is-open');
    header.classList.add('menu-open');
    scrim.classList.add('is-on');
    burgerBtn.setAttribute('aria-label', 'Close menu');
    burgerBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }
  function closeMenu() {
    nav.classList.remove('is-open');
    header.classList.remove('menu-open');
    scrim.classList.remove('is-on');
    burgerBtn.setAttribute('aria-label', 'Open menu');
    burgerBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    closeAll();
  }

  if (burgerBtn && nav) {
    burgerBtn.setAttribute('aria-controls', 'db-nav');
    burgerBtn.setAttribute('aria-expanded', 'false');
    burgerBtn.addEventListener('click', function () {
      nav.classList.contains('is-open') ? closeMenu() : openMenu();
    });
  }
  scrim.addEventListener('click', closeMenu);

  /* Rotating a tablet or resizing: re-measure open sub-menus, close the burger menu once the full menu shows */
  var resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      if (!isBurger()) {
        if (nav.classList.contains('is-open')) closeMenu();
      } else {
        menuItems.forEach(function (i) { if (i.classList.contains('is-open')) measure(i); });
      }
    }, 120);
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeAll(); if (nav.classList.contains('is-open')) closeMenu(); }
  });
})();
</script>