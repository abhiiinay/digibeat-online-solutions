<?php
/**
 * Template Name: Our Works
 *
 * our-works.php / case-studies.php
 * "Case Studies" page — v7.
 *
 * Changes from v6:
 *  - HERO BANNER: the hero now ends in a full-width, two-row banner of
 *    project thumbnails that drift continuously in opposite directions
 *    (decorative only: no links, keeps moving on hover). It's
 *    built automatically from each case study's `cardImage`, so there
 *    are no extra images to upload. Motion is disabled for visitors
 *    with "reduce motion" turned on.
 *  - DETAIL SLIDER REDESIGN: the drawer gallery is now a browser-window
 *    frame (traffic-light dots + the project's live domain in an
 *    address bar), a fixed 16:10 viewport so the drawer no longer
 *    jumps in height between slides, an autoplay progress bar, a
 *    "01 / 03" counter, thumbnail strip, looping arrows, swipe/drag
 *    support, and ←/→ keyboard keys while the drawer is open.
 *    Hovering a slide pauses autoplay and slowly scrolls tall
 *    full-page screenshots from top to bottom.
 *  - Gallery entries that are empty or point at a folder (ending in
 *    "/") are skipped, so broken slides no longer appear.
 *
 * CARD IMAGES: cards show at up to ~460px wide, and twice that on
 * high-resolution screens (MacBooks, most phones). Export each
 * `cardImage` at 1536 × 1024 px (3:2, same shape as the card), WebP quality 80–85,
 * or it will look soft no matter what the code does.
 *
 * To add a new case study: duplicate one object inside the
 * `caseStudies` array near the bottom of this file — cards, the hero
 * banner, the Industries filter, and the drawer are all generated from
 * it. Make sure the `industry` value matches one of the entries in
 * `INDUSTRY_OPTIONS` so it shows up under the Industries filter.
 *
 * Fonts: Inter for headings, Helix for body copy. Helix is not a
 * Google/system font, so it's declared first in the body stack with
 * safe fallbacks — if you have licensed Helix font files, add an
 * @font-face block near the top of the <style> and it'll be used
 * automatically; until then it quietly falls back to Inter.
 */

$active_page = 'case-studies';

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!current_theme_supports('title-tag')): ?>
<title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : 'Our Works — Digibeat'; ?></title>
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; }

  /* If you have licensed Helix font files, uncomment and point at them: */
  /*
  @font-face {
    font-family: 'Helix';
    src: url('/fonts/Helix-Regular.woff2') format('woff2');
    font-weight: 400;
    font-display: swap;
  }
  @font-face {
    font-family: 'Helix';
    src: url('/fonts/Helix-Medium.woff2') format('woff2');
    font-weight: 600;
    font-display: swap;
  }
  */

  :root {
    --cs-bg: #ffffff;
    --cs-panel: #f4f5fa;
    --cs-ink: #14142b;
    --cs-muted: #64687a;
    --cs-line: #e6e8f2;
    --cs-accent: #3d5afe;
    --cs-accent-deep: #1f2a78;
    --cs-accent-soft: rgba(61,90,254,0.08);
    --cs-accent-soft-strong: rgba(61,90,254,0.14);
    --cs-header-h: 76px;
    --cs-drawer-pad: 40px;
    --cs-autoplay: 4.5s;

    --font-heading: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --font-body: 'Helix', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  }

  html { scroll-behavior: smooth; }

  html, body {
    max-width: 100%;
    overflow-x: hidden;
    background: #ffffff !important;
    color: var(--cs-ink);
    font-family: var(--font-body);
  }

  body { padding-top: var(--cs-header-h); }
  body.cs-lock { overflow: hidden; }

  #cs-header-wrap { background: #ffffff; }

  img, svg { max-width: 100%; height: auto; }

  h1, h2, h3, h4, h5 { font-family: var(--font-heading); }

  .cs-wrap { width: 100%; max-width: 1240px; margin: 0 auto; padding: 0 32px; }

  .cs-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 28px;
    border-radius: 999px;
    background: var(--cs-accent);
    color: #ffffff;
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 14.5px;
    border: none;
    white-space: nowrap;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.15s ease, background 0.15s ease;
  }
  .cs-btn-primary:hover { background: var(--cs-accent-deep); transform: translateY(-1px); }
  .cs-btn-primary svg { width: 16px; height: 16px; stroke: currentColor; flex-shrink: 0; }

  .cs-btn-outline {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 30px;
    border-radius: 999px;
    background: transparent;
    color: var(--cs-ink);
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 14.5px;
    border: 1px solid var(--cs-line);
    text-decoration: none;
    cursor: pointer;
    transition: border-color 0.15s ease, color 0.15s ease, gap 0.15s ease;
  }
  .cs-btn-outline svg { width: 16px; height: 16px; stroke: currentColor; transition: transform 0.15s ease; }
  .cs-btn-outline:hover { border-color: var(--cs-accent); color: var(--cs-accent); gap: 14px; }

  /* ================= HERO ================= */
  .cs-hero {
    background:
      radial-gradient(900px 420px at 50% -8%, rgba(61,90,254,0.09), transparent 70%),
      #ffffff;
    min-height: calc(100vh - var(--cs-header-h));
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 80px;              /* space between "Explore our works" and the marquee */
    text-align: center;
    padding: 56px 0 96px;   /* space below the marquee */
    overflow: hidden;
  }
  .cs-hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 999px;
    background: var(--cs-accent-soft);
    color: var(--cs-accent);
    font-family: var(--font-heading);
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.02em;
    text-transform: uppercase;
    margin-bottom: 26px;
  }
  .cs-hero__eyebrow svg { width: 14px; height: 14px; stroke: var(--cs-accent); }

  .cs-hero h1 {
    font-weight: 800;
    font-size: clamp(34px, 5.2vw, 56px);
    line-height: 1.12;
    letter-spacing: -0.02em;
    color: var(--cs-ink);
    margin: 0 0 22px;
  }
  .cs-hero h1 .cs-accent-text { color: var(--cs-accent); }

  .cs-hero p.cs-hero__sub {
    color: var(--cs-muted);
    font-size: 17px;
    line-height: 1.75;
    max-width: 640px;
    margin: 0 auto 40px;
  }

  .cs-stats {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    margin: 0 auto 36px;
  }
  .cs-stats__item { padding: 0 36px; text-align: center; }
  .cs-stats__item + .cs-stats__item { border-left: 1px solid var(--cs-line); }
  .cs-stats__num {
    display: block;
    font-family: var(--font-heading);
    font-size: clamp(26px, 3vw, 34px);
    font-weight: 800;
    color: var(--cs-accent);
    letter-spacing: -0.02em;
    line-height: 1;
    margin-bottom: 8px;
  }
  .cs-stats__label { display: block; font-size: 13px; color: var(--cs-muted); font-weight: 500; }

  /* ---------- Hero banner (moving project showcase) ---------- */
  .cs-hero__banner {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 18px;
    -webkit-mask-image: linear-gradient(90deg, transparent 0, #000 9%, #000 91%, transparent 100%);
            mask-image: linear-gradient(90deg, transparent 0, #000 9%, #000 91%, transparent 100%);
  }
  .cs-marquee { overflow: hidden; width: 100%; }
  .cs-marquee__track {
    display: flex;
    width: max-content;
    animation: cs-marquee 60s linear infinite;
    will-change: transform;
  }
  .cs-marquee--reverse .cs-marquee__track { animation-direction: reverse; }

  @keyframes cs-marquee {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
  }

  .cs-marquee__item {
    position: relative;
    flex: 0 0 auto;
    width: 160px;
    aspect-ratio: 4 / 3;
    margin-right: 18px; /* margin (not gap) keeps the -50% loop seamless */
    padding: 0;
    border: 1px solid var(--cs-line);
    border-radius: 18px;
    overflow: hidden;
    background: #ffffff;
    box-shadow: 0 10px 30px -12px rgba(20,20,40,0.12);
    cursor: default;
    user-select: none;
    transition: transform 0.4s ease, box-shadow 0.4s ease, border-color 0.3s ease;
  }
  .cs-marquee__item:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 36px -12px rgba(20,20,40,0.18);
    border-color: rgba(61,90,254,0.3);
  }
  .cs-marquee__item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.5s ease;
  }
  .cs-marquee__item:hover img { transform: scale(1.04); }

  /* ================= PAGE HEAD (forced white) ================= */
  .cs-page-head-section { background: #ffffff !important; }
  .cs-page-head {
    padding: 24px 0 36px;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
    background: #ffffff;
    scroll-margin-top: calc(var(--cs-header-h) + 20px);
  }
  .cs-page-head__title { display: flex; align-items: baseline; gap: 10px; }
  .cs-page-head h2 {
    font-weight: 800;
    font-size: clamp(30px, 4vw, 40px);
    letter-spacing: -0.02em;
    line-height: 1;
    margin: 0;
    color: var(--cs-ink) !important;
  }
  .cs-page-head__count { font-size: 17px; font-weight: 600; color: var(--cs-accent); }

  .cs-filters { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }

  .cs-search { position: relative; display: inline-flex; align-items: center; }
  .cs-search svg {
    position: absolute;
    left: 14px;
    width: 16px; height: 16px;
    stroke: var(--cs-muted);
    pointer-events: none;
  }
  .cs-search__input {
    width: 220px;
    padding: 11px 14px 11px 38px;
    border-radius: 999px;
    border: 1px solid var(--cs-line);
    background: #fff;
    font-family: var(--font-body);
    font-size: 14px;
    color: var(--cs-ink);
    outline: none;
    transition: border-color 0.15s ease, width 0.2s ease;
  }
  .cs-search__input:focus { border-color: var(--cs-accent); width: 260px; }
  .cs-search__input::placeholder { color: var(--cs-muted); }

  .cs-filter { position: relative; }
  .cs-filter__btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 18px;
    border-radius: 999px;
    border: 1px solid var(--cs-line);
    background: #fff;
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 14px;
    color: var(--cs-ink);
    cursor: pointer;
    transition: border-color 0.15s ease;
  }
  .cs-filter__btn:hover, .cs-filter__btn.is-open { border-color: var(--cs-accent); }
  .cs-filter__btn svg { width: 14px; height: 14px; stroke: currentColor; transition: transform 0.15s ease; }
  .cs-filter__btn.is-open svg.cs-chevron { transform: rotate(180deg); }
  .cs-filter__count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 18px; height: 18px;
    padding: 0 5px;
    border-radius: 999px;
    background: var(--cs-ink);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
  }

  .cs-filter__panel {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    min-width: 260px;
    background: #fff;
    border: 1px solid var(--cs-line);
    border-radius: 16px;
    box-shadow: 0 16px 40px rgba(20,20,40,0.12);
    padding: 14px;
    display: none;
    flex-direction: column;
    gap: 2px;
    z-index: 50;
  }
  .cs-filter__panel.is-open { display: flex; }
  .cs-filter__option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 8px;
    border-radius: 10px;
    cursor: pointer;
    font-size: 14px;
    color: var(--cs-ink);
  }
  .cs-filter__option:hover { background: var(--cs-panel); }
  .cs-filter__option input { accent-color: var(--cs-accent); width: 16px; height: 16px; flex-shrink: 0; }
  .cs-filter__clear {
    margin-top: 6px;
    padding-top: 10px;
    border-top: 1px solid var(--cs-line);
    text-align: left;
    background: none;
    border-left: none; border-right: none; border-bottom: none;
    font-family: var(--font-heading);
    font-size: 13px;
    font-weight: 600;
    color: var(--cs-accent);
    cursor: pointer;
  }

  /* ================= GRID ================= */
  .cs-list { background: #ffffff; padding: 0 0 100px; }
  /* wider area so the cards come out bigger; the "Our Works" heading row uses the same width so it lines up */
  .cs-list .cs-wrap,
  .cs-wrap.cs-page-head-section { max-width: 1540px; }

  .cs-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 72px 48px; /* row gap, column gap */
  }

  /* ---------- Case study cards (simple) ----------
     Rounded screenshot with a cut-out bottom-right corner that holds the arrow,
     then the title and two lines of description. No borders, no shadows. */
  .cs-card {
    --notch: 62px;      /* size of the cut-out corner */
    --curve: 14px;      /* roundness of the cut-out */
    --card-bg: #ffffff; /* must match the page background behind the cards */
    display: flex;
    flex-direction: column;
    text-align: left;
    background: transparent;
    border: none;
    padding: 0;
    cursor: pointer;
    font-family: var(--font-body);
    color: inherit;
    /* "backwards" (not "both"): once the fade-in ends the card drops its animation layer.
       Keeping it made Chrome draw the screenshot on a half-pixel and look blurry. */
    animation: cs-card-in 0.6s cubic-bezier(.16, 1, .3, 1) backwards;
    animation-delay: calc(var(--i, 0) * 60ms);
  }
  @keyframes cs-card-in { from { opacity: 0; transform: translateY(20px); } }
  .cs-card:focus-visible { outline: 3px solid var(--cs-accent); outline-offset: 6px; border-radius: 12px; }

  .cs-card__img {
    position: relative;
    display: block;
    width: 100%;
    aspect-ratio: 3 / 2; /* same shape as the card images (1536 × 1024), so nothing is cropped */
    border-radius: 12px;
    overflow: visible;
    background: var(--cs-panel);
  }
  .cs-card__img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    border-radius: 12px;
    display: block;
    transition: filter 0.4s ease;
  }
  .cs-card:hover .cs-card__img img { filter: brightness(1.04) saturate(1.06); }

  .cs-card__tag {
    position: absolute;
    top: 14px;
    left: 14px;
    z-index: 2;
    max-width: calc(100% - 28px);
    padding: 7px 12px;
    border-radius: 8px;
    background: var(--card-bg);
    font-family: var(--font-heading);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--cs-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  /* The cut-out corner: a page-coloured tab with two curved joins */
  .cs-card__notch {
    position: absolute;
    right: 0;
    bottom: 0;
    z-index: 2;
    width: var(--notch);
    height: var(--notch);
    background: var(--card-bg);
    border-top-left-radius: var(--curve);
  }
  .cs-card__notch::before,
  .cs-card__notch::after {
    content: "";
    position: absolute;
    width: var(--curve);
    height: var(--curve);
    background: radial-gradient(circle at 0 0, transparent calc(var(--curve) - .5px), var(--card-bg) var(--curve));
  }
  .cs-card__notch::before { right: 0; bottom: 100%; }
  .cs-card__notch::after  { right: 100%; bottom: 0; }

  .cs-card__go {
    position: absolute;
    right: 0;
    bottom: 0;
    z-index: 3;
    width: calc(var(--notch) - 12px);
    height: calc(var(--notch) - 12px);
    border-radius: 10px;
    display: grid;
    place-items: center;
    background: var(--cs-ink);
    color: #ffffff;
    transition: background 0.3s ease, transform 0.5s cubic-bezier(.16, 1, .3, 1);
  }
  .cs-card__go svg { width: 18px; height: 18px; stroke: currentColor; }
  .cs-card:hover .cs-card__go { background: var(--cs-accent); transform: rotate(45deg); }

  .cs-card__body {
    display: flex;
    flex-direction: column;
    padding: 20px 2px 0;
  }
  .cs-card__title {
    display: block;
    font-family: var(--font-heading);
    font-size: 21px;
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.3;
    color: var(--cs-ink);
    margin: 0 0 8px 0;
    transition: color 0.2s ease;
  }
  .cs-card:hover .cs-card__title { color: var(--cs-accent); }
  .cs-card__desc,
  .cs-card__tagline {
    font-size: 15px;
    color: var(--cs-muted);
    line-height: 1.6;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-align: left;
  }

  .cs-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    color: var(--cs-muted);
    font-size: 15px;
  }

  /* ================= DRAWER ================= */
  .cs-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 15, 25, 0.45);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease;
    z-index: 1200;
  }
  .cs-overlay.is-open { opacity: 1; pointer-events: auto; }

  .cs-drawer {
    position: fixed;
    top: 0; right: 0;
    height: 100%;
    width: 50%;
    width: round(down, 50%, 1px); /* whole pixels: a half-pixel edge (e.g. 676.5px) blurs every image inside */
    background: #fff;
    z-index: 1201;
    transform: translateX(100%);
    transition: transform 0.35s cubic-bezier(.4,0,.2,1), box-shadow 0.35s ease;
    box-shadow: none; /* shadow only while open, otherwise it shows as a grey haze on the right edge */
    display: flex;
    flex-direction: column;
  }
  /* "none" rather than translateX(0): an element that keeps a transform is drawn as a separate
     bitmap, which made the screenshots inside look soft */
  .cs-drawer.is-open { transform: none; box-shadow: -20px 0 60px rgba(20,20,40,0.18); }

  .cs-drawer__scroll {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
  }

  .cs-drawer__topbar {
    position: sticky;
    top: 0;
    z-index: 6;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-height: 66px;
    padding: 14px var(--cs-drawer-pad);
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--cs-line);
  }
  .cs-drawer__close {
    width: 38px; height: 38px;
    flex-shrink: 0;
    margin-left: auto;
    border-radius: 50%;
    background: #fff;
    border: 1px solid var(--cs-line);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
  }
  .cs-drawer__close svg { width: 17px; height: 17px; stroke: var(--cs-ink); }
  .cs-drawer__close:hover { border-color: var(--cs-accent); }
  .cs-drawer__close:hover svg { stroke: var(--cs-accent); }

  .cs-drawer__visit {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 18px;
    border-radius: 999px;
    background: #ffffff;
    color: var(--cs-accent);
    border: 1.5px solid var(--cs-accent);
    font-family: var(--font-heading);
    font-weight: 700;
    font-size: 15px;
    text-decoration: none;
    white-space: nowrap;
    transition: background 0.15s ease;
  }
  .cs-drawer__visit:hover { background: var(--cs-accent-soft); }
  .cs-drawer__visit svg { width: 14px; height: 14px; stroke: var(--cs-accent); }

  .cs-drawer__progress {
    position: sticky;
    top: 66px;
    z-index: 6;
    height: 3px;
    width: 100%;
    background: var(--cs-line);
  }
  .cs-drawer__progress-bar {
    height: 100%;
    width: 0%;
    background: var(--cs-accent);
    transition: width 0.1s linear;
  }

  .cs-drawer__hero {
    width: 100%;
    background: #f8fafc;
    overflow: hidden;
    position: relative;
    border-bottom: 1px solid var(--cs-line);
    display: block;
  }
  .cs-drawer__hero img {
    width: 100%;
    height: auto;
    display: block;
    opacity: 1;
  }

  .cs-drawer__body { padding: 32px var(--cs-drawer-pad) 40px; }
  .cs-drawer__tag {
    display: inline-block;
    font-size: 15px;
    font-weight: 700;
    color: var(--cs-accent);
    margin-bottom: 10px;
  }
  .cs-drawer__title {
    font-size: clamp(28px, 3.5vw, 34px);
    font-weight: 800;
    letter-spacing: -0.02em;
    line-height: 1.2;
    margin: 0 0 14px;
    color: var(--cs-ink);
  }
  .cs-drawer__tagline {
    font-size: 18px;
    color: var(--cs-muted);
    line-height: 1.7;
    margin: 0 0 30px;
  }

  .cs-drawer__section { margin-bottom: 36px; }
  .cs-drawer__section:last-child { margin-bottom: 0; }
  .cs-drawer__section h4 {
    font-size: 16.5px;
    font-weight: 800;
    color: var(--cs-ink);
    margin: 0 0 12px;
  }
  .cs-drawer__section p {
    font-size: 17px;
    line-height: 1.75;
    color: var(--cs-muted);
    margin: 0;
  }
  .cs-drawer__section ul {
    margin: 0; padding-left: 18px;
    display: flex; flex-direction: column; gap: 8px;
  }
  .cs-drawer__section li { font-size: 17px; line-height: 1.65; color: var(--cs-muted); }
  .cs-drawer__section li b { color: var(--cs-ink); font-weight: 700; }

  /* ---------- Gallery (browser-frame slider) ---------- */
  .cs-gallery__head {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
  }
  .cs-drawer__section .cs-gallery__head h4 { margin: 0; }
  .cs-gallery__counter {
    font-family: var(--font-heading);
    font-size: 14px;
    font-weight: 600;
    color: var(--cs-muted);
    font-variant-numeric: tabular-nums;
    letter-spacing: 0.04em;
  }
  .cs-gallery__counter b { color: var(--cs-ink); font-size: 18px; font-weight: 800; }

  .cs-gallery {
    border-radius: 18px;
    overflow: hidden;
    border: 1px solid var(--cs-line);
    background: #ffffff;
    box-shadow:
      0 28px 50px -24px rgba(20,20,40,0.28),
      0 2px 6px rgba(20,20,40,0.04);
  }
  .cs-gallery__chrome {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 11px 14px;
    background: var(--cs-panel);
    border-bottom: 1px solid var(--cs-line);
  }
  .cs-gallery__lights { display: flex; gap: 6px; flex-shrink: 0; }
  .cs-gallery__lights i {
    width: 10px; height: 10px;
    border-radius: 50%;
    display: block;
  }
  .cs-gallery__lights i:nth-child(1) { background: #ff5f57; }
  .cs-gallery__lights i:nth-child(2) { background: #febc2e; }
  .cs-gallery__lights i:nth-child(3) { background: #28c840; }
  .cs-gallery__url {
    flex: 1 1 auto;
    min-width: 0;
    max-width: 360px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 6px 14px;
    background: #ffffff;
    border: 1px solid var(--cs-line);
    border-radius: 999px;
    font-family: var(--font-heading);
    font-size: 12.5px;
    font-weight: 500;
    color: var(--cs-muted);
    white-space: nowrap;
    overflow: hidden;
  }
  .cs-gallery__url svg { width: 12px; height: 12px; stroke: var(--cs-muted); flex-shrink: 0; }
  .cs-gallery__url span { overflow: hidden; text-overflow: ellipsis; }
  .cs-gallery__chrome-spacer { width: 42px; flex-shrink: 0; }

  .cs-gallery__viewport {
    position: relative;
    overflow: hidden;
    aspect-ratio: 16 / 10;
    background: #f8fafc;
    touch-action: pan-y;
    cursor: grab;
    user-select: none;
  }
  .cs-gallery__viewport.is-dragging { cursor: grabbing; }
  .cs-gallery__track {
    display: flex;
    height: 100%;
    transition: transform 0.6s cubic-bezier(0.65, 0, 0.35, 1);
  }
  .cs-gallery__slide {
    flex: 0 0 100%;
    height: 100%;
    overflow: hidden;
  }
  .cs-gallery__slide img {
    width: 100%;
    height: 100%;
    max-width: none;
    object-fit: cover;
    object-position: 50% 0%;
    display: block;
    -webkit-user-drag: none;
    transition: object-position 6s ease-in-out;
  }
  /* Hover a slide to slowly "scroll" a tall full-page screenshot */
  @media (hover: hover) {
    .cs-gallery__viewport:not(.is-dragging) .cs-gallery__slide:hover img { object-position: 50% 100%; }
  }

  .cs-gallery__autoplay { height: 3px; background: var(--cs-line); }
  .cs-gallery__autoplay span {
    display: block;
    height: 100%;
    width: 0;
    background: var(--cs-accent);
  }
  .cs-gallery__autoplay span.is-running {
    animation: cs-gallery-progress var(--cs-autoplay) linear forwards;
  }
  .cs-gallery:hover .cs-gallery__autoplay span { animation-play-state: paused; }
  @keyframes cs-gallery-progress { from { width: 0; } to { width: 100%; } }

  .cs-gallery__bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-top: 16px;
  }
  .cs-gallery__thumbs {
    position: relative;
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding: 4px;
    margin: -4px;
    scrollbar-width: none;
  }
  .cs-gallery__thumbs::-webkit-scrollbar { display: none; }
  .cs-gallery__thumb {
    flex: 0 0 auto;
    width: 84px;
    aspect-ratio: 16 / 10;
    padding: 0;
    border: 1px solid var(--cs-line);
    border-radius: 10px;
    overflow: hidden;
    background: var(--cs-panel);
    cursor: pointer;
    opacity: 0.5;
    outline: 2px solid transparent;
    outline-offset: 2px;
    transition: opacity 0.2s ease, outline-color 0.2s ease;
  }
  .cs-gallery__thumb img {
    width: 100%; height: 100%;
    object-fit: cover;
    object-position: 50% 0%;
    display: block;
  }
  .cs-gallery__thumb:hover { opacity: 0.85; }
  .cs-gallery__thumb.is-active { opacity: 1; outline-color: var(--cs-accent); }

  .cs-gallery__nav { display: flex; gap: 8px; flex-shrink: 0; margin-left: auto; }
  .cs-gallery__arrow {
    width: 42px; height: 42px;
    border-radius: 50%;
    border: 1px solid var(--cs-line);
    background: #ffffff;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: background 0.15s ease, border-color 0.15s ease;
  }
  .cs-gallery__arrow svg { width: 17px; height: 17px; stroke: var(--cs-ink); transition: stroke 0.15s ease; }
  .cs-gallery__arrow:hover { background: var(--cs-accent); border-color: var(--cs-accent); }
  .cs-gallery__arrow:hover svg { stroke: #ffffff; }

  .cs-gallery-section.is-single .cs-gallery__counter,
  .cs-gallery-section.is-single .cs-gallery__autoplay,
  .cs-gallery-section.is-single .cs-gallery__bar { display: none; }
  .cs-gallery-section.is-single .cs-gallery__viewport { cursor: default; }

  .cs-drawer__services-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--cs-ink);
    margin: 0 0 16px;
    font-family: var(--font-heading);
  }
  .cs-drawer__section h4.cs-drawer__services-title { font-size: 24px; font-weight: 700; }
  .cs-drawer__services-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }
  .cs-drawer__service-pill {
    padding: 8px 18px;
    border: 1px solid var(--cs-ink);
    border-radius: 999px;
    font-size: 15px;
    font-weight: 500;
    color: var(--cs-ink);
    background: transparent;
    font-family: var(--font-body);
  }

  .cs-drawer__contact-text h3 {
    font-size: clamp(24px, 2.8vw, 30px);
    font-weight: 700;
    letter-spacing: -0.01em;
    line-height: 1.3;
    margin: 0 0 14px;
    color: var(--cs-ink);
  }
  .cs-drawer__contact-text p {
    font-size: 17px;
    line-height: 1.75;
    color: var(--cs-muted);
    margin: 0;
  }
  .cs-drawer__contact-text p b { color: var(--cs-ink); }
  .cs-drawer__contact-text p a { color: var(--cs-accent); font-weight: 700; text-decoration: none; }
  .cs-drawer__footer .cs-btn-outline { font-size: 16px; }

  .cs-drawer__footer {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 18px var(--cs-drawer-pad);
    background: #ffffff;
    border-top: 1px solid var(--cs-line);
  }
  .cs-drawer__navgroup {
    display: flex;
    border: 1px solid var(--cs-line);
    border-radius: 999px;
    overflow: hidden;
    flex-shrink: 0;
  }
  .cs-drawer__navicon {
    width: 44px; height: 44px;
    display: flex; align-items: center; justify-content: center;
    background: #fff;
    border: none;
    cursor: pointer;
    transition: background 0.15s ease;
  }
  .cs-drawer__navicon:first-child { border-right: 1px solid var(--cs-line); }
  .cs-drawer__navicon svg { width: 16px; height: 16px; stroke: var(--cs-ink); }
  .cs-drawer__navicon:hover:not(:disabled) { background: var(--cs-panel); }
  .cs-drawer__navicon:disabled { opacity: 0.35; cursor: not-allowed; }

  /* ================= CTA ================= */
  .cs-cta-wrap { background: #ffffff; padding: 40px 0 100px; }
  .cs-cta {
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    max-width: 1240px;
    margin: 0 auto;
    padding: 60px 52px;
    background: #0e0e16;
    border: 1px solid #22222f;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 32px;
    flex-wrap: wrap;
  }
  .cs-cta::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(460px 260px at 88% 12%, rgba(61,90,254,0.4), transparent 70%);
    pointer-events: none;
  }
  .cs-cta__text { position: relative; z-index: 1; max-width: 580px; }
  .cs-cta h2 {
    font-size: clamp(24px, 3.2vw, 34px);
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #ffffff;
    margin: 0 0 12px;
    line-height: 1.2;
  }
  .cs-cta p { color: #b7b9c9; font-size: 15px; line-height: 1.7; margin: 0; font-family: var(--font-body); }
  .cs-cta .cs-btn-primary { position: relative; z-index: 1; flex-shrink: 0; }

  /* ================= Responsive ================= */
  @media (max-width: 980px) {
    .cs-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 56px 32px; }
    .cs-drawer { width: 70%; width: round(down, 70%, 1px); }
    .cs-marquee__item { width: 160px; }
  }

  @media (max-width: 640px) {
    :root { --cs-drawer-pad: 22px; }
    .cs-wrap { padding: 0 20px; }
    .cs-hero { padding: 40px 0 64px; gap: 52px; min-height: 0; }
    .cs-stats__item { padding: 0 18px; }
    .cs-stats__item:nth-child(3) { margin-top: 20px; border-left: none; }
    .cs-hero__banner { gap: 12px; }
    .cs-marquee__item { width: 150px; margin-right: 12px; border-radius: 12px; }
    .cs-page-head { padding: 16px 0 28px; flex-direction: column; align-items: flex-start; }
    .cs-filters { width: 100%; flex-direction: column; align-items: stretch; }
    .cs-search { width: 100%; }
    .cs-search__input { width: 100%; }
    .cs-search__input:focus { width: 100%; }
    .cs-filter, .cs-filter__btn { width: 100%; }
    .cs-filter__btn { justify-content: space-between; }
    .cs-filter__panel { left: 0; right: 0; min-width: 0; }
    .cs-grid { grid-template-columns: minmax(0, 1fr); gap: 48px; }
    .cs-card { --notch: 56px; --curve: 12px; }
    .cs-card__img { border-radius: 10px; }
    .cs-card__body { padding-top: 14px; }
    .cs-card__title { font-size: 18.5px; }
    .cs-drawer { width: 100%; }
    .cs-drawer__visit span { display: none; }
    .cs-drawer__footer .cs-btn-outline span { display: inline; }
    .cs-drawer__footer { flex-wrap: nowrap; }
    .cs-gallery { border-radius: 14px; }
    .cs-gallery__chrome { padding: 9px 12px; gap: 10px; }
    .cs-gallery__chrome-spacer { display: none; }
    .cs-gallery__thumb { width: 64px; }
    .cs-gallery__arrow { width: 38px; height: 38px; }
    .cs-cta-wrap { padding: 24px 0 64px; }
    .cs-cta { margin: 0 18px; padding: 36px 26px; flex-direction: column; align-items: flex-start; text-align: left; }
    .cs-cta .cs-btn-primary { width: 100%; justify-content: center; }
  }

  @media (max-width: 480px) {
    .cs-wrap { padding: 0 16px; }
    .cs-hero h1 { font-size: 30px; }
    .cs-cta { margin: 0 14px; padding: 28px 20px; border-radius: 18px; }
    .cs-drawer__footer .cs-btn-outline { padding: 12px 18px; font-size: 13.5px; }
  }

  @media (prefers-reduced-motion: reduce) {
    .cs-marquee__track { animation: none; }
    .cs-gallery__track { transition: none; }
    .cs-gallery__slide img { transition: none; }
    .cs-gallery__autoplay span.is-running { animation: none; }
    .cs-card { animation: none; }
    .cs-card__img img, .cs-card__go { transition: none; }
    .cs-card:hover .cs-card__go { transform: none; }
  }

  .cs-filter__apply { display: none; }

  /* ================= MOBILE FIXES (phones) ================= */
  @media (max-width: 640px) {
    /* hero: tighter, stats in one row */
    .cs-hero { padding: 28px 0 44px; gap: 34px; }
    .cs-hero__eyebrow { margin-bottom: 18px; }
    .cs-hero h1 { font-size: clamp(32px, 9.8vw, 42px); line-height: 1.1; letter-spacing: -0.03em; margin-bottom: 16px; }
    .cs-hero p.cs-hero__sub { font-size: 15.5px; line-height: 1.65; margin-bottom: 28px; }
    .cs-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); width: 100%; margin-bottom: 28px; }
    .cs-stats__item { padding: 0 6px; }
    .cs-stats__item:nth-child(3) { margin-top: 0; border-left: 1px solid var(--cs-line); }
    .cs-stats__num { font-size: 25px; margin-bottom: 6px; }
    .cs-stats__label { font-size: 11.5px; line-height: 1.3; }
    .cs-marquee__item { width: 124px; margin-right: 10px; }

    /* page head: search + Expertise on one row */
    .cs-page-head { padding: 8px 0 22px; gap: 16px; }
    .cs-filters { flex-direction: row; flex-wrap: nowrap; align-items: stretch; gap: 10px; }
    .cs-search { flex: 1 1 0; min-width: 0; width: auto; }
    .cs-search__input { font-size: 16px; padding-top: 12px; padding-bottom: 12px; } /* 16px stops iPhone zooming in */
    .cs-filter { width: auto; flex: 0 0 auto; position: static; display: flex; }
    .cs-filter__btn { width: auto; padding: 0 16px; gap: 6px; justify-content: center; }

    /* Expertise: bottom sheet with tap-friendly chips */
    .cs-filter__panel {
      position: fixed; left: 0; right: 0; bottom: 0; top: auto;
      z-index: 2147483646; min-width: 0; max-height: 72vh; overflow-y: auto; overscroll-behavior: contain;
      flex-direction: row; flex-wrap: wrap; align-content: flex-start; gap: 8px;
      padding: 30px 18px calc(20px + env(safe-area-inset-bottom));
      border: none; border-radius: 22px 22px 0 0;
      box-shadow: 0 0 0 100vmax rgba(11, 19, 36, 0.5), 0 -10px 40px rgba(11, 19, 36, 0.2);
    }
    .cs-filter__panel.is-open { display: flex; animation: cs-sheet-up 0.32s cubic-bezier(.16, 1, .3, 1); }
    @keyframes cs-sheet-up { from { transform: translateY(100%); } }
    .cs-filter__panel::before {
      content: ""; position: absolute; top: 11px; left: 50%; width: 40px; height: 4px; margin-left: -20px;
      border-radius: 4px; background: var(--cs-line);
    }
    .cs-filter__option {
      flex: 0 0 auto; padding: 10px 14px; gap: 8px; border-radius: 999px;
      border: 1px solid var(--cs-line); background: #fff; font-size: 14px; line-height: 1.2;
      transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }
    .cs-filter__option:hover { background: #fff; }
    .cs-filter__option:has(input:checked) { background: var(--cs-accent-soft, rgba(61,90,254,0.08)); border-color: var(--cs-accent); color: var(--cs-accent); }
    .cs-filter__clear, .cs-filter__apply {
      flex: 1 1 0; margin-top: 14px; padding: 14px 0; border-radius: 999px;
      text-align: center; font-family: var(--font-heading); font-size: 15px; font-weight: 600; cursor: pointer;
    }
    .cs-filter__clear { border: 1px solid var(--cs-line); background: #fff; color: var(--cs-ink); }
    .cs-filter__apply { display: block; border: 1px solid var(--cs-accent); background: var(--cs-accent); color: #fff; }
    .cs-filter__panel::after { content: ""; flex: 0 0 100%; order: 0; height: 0; }
    .cs-filter__clear, .cs-filter__apply { order: 1; }

    /* cards: a little more compact */
    .cs-grid { gap: 36px; }
    .cs-card { --notch: 52px; }
    .cs-card__tag { top: 10px; left: 10px; font-size: 11.5px; padding: 6px 10px; max-width: calc(100% - 20px - var(--notch)); }
    .cs-card__go { border-radius: 9px; }
    .cs-card__body { padding-top: 12px; }
    .cs-card__title { font-size: 17.5px; margin-bottom: 6px; }
    .cs-card__desc, .cs-card__tagline { font-size: 14px; line-height: 1.55; }
  }
  @media (max-width: 360px) {
    .cs-stats__num { font-size: 22px; }
    .cs-stats__label { font-size: 10.5px; }
    .cs-filter__btn { padding: 0 12px; }
  }
</style>
<link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
<?php wp_head(); ?>
</head>
<body>
<?php wp_body_open(); ?>
<div id="cs-header-wrap"><?php include 'header.php'; ?></div>

<!-- ============ HERO ============ -->
<section class="cs-hero">
  <div class="cs-wrap">
    <div class="cs-hero__eyebrow">
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4"/><path d="m16.24 7.76 2.83-2.83"/><path d="M18 12h4"/><path d="m16.24 16.24 2.83 2.83"/><path d="M12 18v4"/><path d="m4.93 19.07 2.83-2.83"/><path d="M2 12h4"/><path d="m4.93 4.93 2.83 2.83"/></svg>
      Our Works
    </div>
    <h1>Websites &amp; Web Apps Built to Perform.<span class="cs-accent-text"> Designed to Last.</span></h1>    <p class="cs-hero__sub">
      At Digibeat, every project is a partnership — and every partnership
      tells a story. Explore how our strategies, designs, and solutions
      help businesses overcome challenges, accelerate growth, and build
      stronger digital experiences.
    </p>

    <div class="cs-stats">
      <div class="cs-stats__item">
        <span class="cs-stats__num">50+</span>
        <span class="cs-stats__label">Projects delivered</span>
      </div>
      <div class="cs-stats__item">
        <span class="cs-stats__num">98%</span>
        <span class="cs-stats__label">Client satisfaction</span>
      </div>
      <div class="cs-stats__item">
        <span class="cs-stats__num">12+</span>
        <span class="cs-stats__label">Industries served</span>
      </div>
    </div>

    <button type="button" class="cs-btn-outline" id="cs-scroll-list">
      Explore our works
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
    </button>
  </div>

  <!-- Hero banner: filled from caseStudies[].cardImage by the script below -->
  <div class="cs-hero__banner" id="cs-hero-banner" aria-hidden="true">
    <div class="cs-marquee"><div class="cs-marquee__track" id="cs-marquee-a"></div></div>
    <div class="cs-marquee cs-marquee--reverse"><div class="cs-marquee__track" id="cs-marquee-b"></div></div>
  </div>
</section>

<!-- ============ PAGE HEAD ============ -->
<section class="cs-wrap cs-page-head-section">
  <div class="cs-page-head" id="cs-list">
    <div class="cs-page-head__title">
      <h2>Our Works</h2>
    </div>

    <div class="cs-filters">
      <div class="cs-search">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="text" class="cs-search__input" id="cs-search-input" placeholder="Search projects…" aria-label="Search case studies">
      </div>

      <div class="cs-filter" id="cs-filter-industry">
        <button type="button" class="cs-filter__btn">
          Expertise
          <span class="cs-filter__count" id="cs-industry-count" style="display:none;">0</span>
          <svg class="cs-chevron" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
        </button>
        <div class="cs-filter__panel" id="cs-industry-panel"></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ GRID ============ -->
<section class="cs-list">
  <div class="cs-wrap">
    <div class="cs-grid" id="cs-grid"></div>
  </div>
</section>

<!-- ============ DRAWER ============ -->
<div class="cs-overlay" id="cs-overlay"></div>
<aside class="cs-drawer" id="cs-drawer" role="dialog" aria-modal="true" aria-hidden="true">

  <div class="cs-drawer__scroll" id="cs-drawer-scroll">
    <div class="cs-drawer__topbar">
      <a href="#" target="_blank" rel="noopener" class="cs-drawer__visit" id="cs-drawer-site">
        <span>Visit site</span>
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
      </a>
      <button type="button" class="cs-drawer__close" id="cs-drawer-close" aria-label="Close">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
      </button>
    </div>
    <div class="cs-drawer__progress"><div class="cs-drawer__progress-bar" id="cs-drawer-progress-bar"></div></div>

    <div class="cs-drawer__hero"><img id="cs-drawer-hero" src="" alt=""></div>

    <div class="cs-drawer__body">
      <span class="cs-drawer__tag" id="cs-drawer-tag"></span>
      <h2 class="cs-drawer__title" id="cs-drawer-title"></h2>
      <p class="cs-drawer__tagline" id="cs-drawer-tagline"></p>

      <!-- Services Provided -->
      <div class="cs-drawer__section" id="cs-drawer-services-section">
        <h4 class="cs-drawer__services-title">Services Provided</h4>
        <div class="cs-drawer__services-list" id="cs-drawer-services"></div>
      </div>

      <!-- Gallery: browser-frame slider -->
      <div class="cs-drawer__section cs-gallery-section" id="cs-drawer-gallery-section" style="display:none;">
        <div class="cs-gallery__head">
          <h4 class="cs-drawer__services-title">Project Gallery</h4>
          <span class="cs-gallery__counter" aria-live="polite"><b id="cs-gallery-current">01</b> / <span id="cs-gallery-total">01</span></span>
        </div>

        <div class="cs-gallery">
          <div class="cs-gallery__chrome">
            <span class="cs-gallery__lights" aria-hidden="true"><i></i><i></i><i></i></span>
            <span class="cs-gallery__url">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
              <span id="cs-gallery-url"></span>
            </span>
            <span class="cs-gallery__chrome-spacer" aria-hidden="true"></span>
          </div>

          <div class="cs-gallery__viewport" id="cs-gallery-viewport">
            <div class="cs-gallery__track" id="cs-drawer-gallery"></div>
          </div>

          <div class="cs-gallery__autoplay"><span id="cs-gallery-autoplay"></span></div>
        </div>

        <div class="cs-gallery__bar">
          <div class="cs-gallery__thumbs" id="cs-gallery-thumbs"></div>
          <div class="cs-gallery__nav">
            <button type="button" class="cs-gallery__arrow" id="cs-slider-prev" aria-label="Previous image">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </button>
            <button type="button" class="cs-gallery__arrow" id="cs-slider-next" aria-label="Next image">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </button>
          </div>
        </div>
      </div>

      <div class="cs-drawer__section cs-drawer__contact-text">
        <h3>Would you like to know more about the project?</h3>
        <p>To find out more about our work or any of our other case studies, get in touch. Mail us on <b>hello@digibeat.com</b> or call <b> +91 9526157470</b>.</p>
      </div>
    </div>
  </div>

  <div class="cs-drawer__footer">
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="cs-btn-outline">
      Let's talk
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
    </a>
    <div class="cs-drawer__navgroup">
      <button type="button" class="cs-drawer__navicon" id="cs-drawer-prev" aria-label="Previous case study">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
      </button>
      <button type="button" class="cs-drawer__navicon" id="cs-drawer-next" aria-label="Next case study">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </button>
    </div>
  </div>
</aside>

<!-- ============ CTA ============ -->
<section class="cs-cta-wrap">
  <div class="cs-cta">
    <div class="cs-cta__text">
      <h2>Your success could be our next case study.</h2>
      <p>
        Whether you need a website, a marketing strategy, or a complete brand
        transformation, we're here to turn your vision into real results.
      </p>
    </div>
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="cs-btn-primary">
      Contact Us
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
    </a>
  </div>
</section>

<script>
(function () {
  /* ---------------------------------------------------------------
     Fixed set of industry categories for the "Industries" filter.
     Keep the `industry` value on each case study in sync with one of
     these strings (exact match, case-sensitive).
  ----------------------------------------------------------------- */
  var INDUSTRY_OPTIONS = [
    'Website Development', 
    'Web Design', 
    'Custom Web App',
    'E-commerce', 
    'Mobile Apps',
    'SEO',
    'Google Ads', 
    'Social Media', 
    'Branding & Design',
    'Website maintenance (care plan)', 
    'Hosting & Email',
  ];

  /* ---------------------------------------------------------------
     CLIENT LOGOS (for hero marquee)
  ----------------------------------------------------------------- */
  <?php
  $client_logo_dir = get_template_directory() . '/assets/clients-logo';
  $client_logo_uri = get_template_directory_uri() . '/assets/clients-logo';
  $client_logo_files = glob($client_logo_dir . '/*.{webp,png,jpg,jpeg,svg}', GLOB_BRACE) ?: [];
  $client_logos = [];
  $seen_logo_keys = [];
  foreach ($client_logo_files as $file) {
      $bn = basename($file);
      $name = ucwords(str_replace(['-card', '-tight', '-color', '-', '_'], ' ', pathinfo($bn, PATHINFO_FILENAME)));
      $key = strtolower(str_replace([' ', '-', '_'], '', pathinfo($bn, PATHINFO_FILENAME)));
      if (isset($seen_logo_keys[$key])) continue;
      $seen_logo_keys[$key] = true;
      $client_logos[] = [
          'name' => $name,
          'src'  => $client_logo_uri . '/' . $bn,
      ];
  }
  ?>
  var clientLogos = <?php echo json_encode($client_logos, JSON_UNESCAPED_SLASHES); ?>;

  /* ---------------------------------------------------------------
     CASE STUDY DATA
     Add a new case study by pushing another object into this array.
  ----------------------------------------------------------------- */
  var caseStudies = [
     {
      id: 'snims academy',
      industry: 'Website Development',
      title: 'SNIMS - Medical College, Ernakulam',
      tag: 'Education & Training',
      tagline: 'The SNIMS Academy website was designed to present the institution\'s academic programs, infrastructure, and educational excellence in a modern format. It offers an organized structure for courses, admissions, campus facilities, and student resources. The responsive interface enhances user engagement while maintaining a professional appearance. This project delivers a reliable digital platform that supports both prospective students and the institution\'s growth.',
      site: 'https://academy.snims.org/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-academy.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-academy.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/academy-front.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/academy-course.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/academy-dept.webp',
      ]
    },
{
      id: 'elite-mission-hospital',
      industry: 'Website Development',
      title: 'Elite Mission Hospital, Thrissur',
      tag: 'Healthcare, Hospitals & Wellness',
      tagline: 'We designed and developed a modern, user-friendly website for Elite Mission Hospital, bringing its healthcare services and expertise to the digital world. The website features intuitive navigation, responsive design, comprehensive specialty listings, doctor profiles, and essential patient information, creating a seamless online experience that reflects the hospital’s commitment to quality healthcare.',
      site: 'https://elitemissionhospital.com',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/elite-mission-hosp.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/elite-mission-hosp.webp',
      language: 'PHP / Laravel / JavaScript',
      system: 'Custom CRM & E-Commerce',
      services: [
        'Web Development',
        'UX Design',
        'Database Optimization'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/images/elite-doc.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/images/elite-spec.webp'
      ]
    },
{
      id: 'snims hospital',
      industry: 'Website Development',
      title: 'SNIMS - Hospital, Ernakulam',
      tag: 'Healthcare, Hospitals & Wellness',
      tagline: 'We partnered with Sree Narayana Institute of Medical Sciences (SNIMS), a premier multi-specialty hospital in Ernakulam, Kerala, to design a patient-first digital platform. The website delivers seamless navigation, fast-loading service directories, and intuitive appointment scheduling to reflect their commitment to compassionate 24/7 care.',
      site: 'https://snims.org/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-homep.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-homep.webp',
      language: 'PHP / CodeIgniter',
      system: 'Custom LMS',
      services: [
        'Web Portal Development',
        'Database Management',
        'LMS Integration',
        'UI/UX Design'
      ],
      gallery: ['<?php echo get_template_directory_uri(); ?>/assets/works/snimsh-page.webp', 
      '<?php echo get_template_directory_uri(); ?>/assets/works/snims-app.webp',
      
    ]
    },

{
      id: 'cac',
      industry: ['Website Development', 'Hosting & Email', 'Branding & Design'],
      title: 'Coimbatore Ayurvedic Centre, Oman',
      tag: 'Healthcare · Clinic',
      tagline: 'This project was created to establish a strong online presence for a leading Ayurvedic healthcare center in Coimbatore. The website highlights treatment programs, wellness services, and the center\'s expertise through a clean and informative interface. Responsive design and user-friendly navigation ensure a smooth experience across all devices. The platform effectively builds trust while making healthcare information easily accessible to visitors.',
      site: 'https://coimbatoreayurvediccentre.com/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/cac-website.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/cac-website.webp',
      language: 'PHP / Javascript',
      system: 'WordPress',
      services: [
        'Web Design',
        'WordPress Development',
        'Appointment Scheduling',
        'SEO Services'
      ],
      gallery: ['<?php echo get_template_directory_uri(); ?>/assets/works/cac-detail.webp', '<?php echo get_template_directory_uri(); ?>/assets/works/cac2.webp']
    },

 {
      id: 'rcfi',
      industry: 'Custom Web App',
      title: 'Relief and Charitable Foundation of India ',
      tag: 'Non-Profit & Social Welfare ',
      tagline: 'A powerful digital solution for the Relief and Charitable Foundation of India (RCFI), built to simplify the management of charitable initiatives. The platform brings applications, projects, staff management, and reporting together in one place. With an intuitive dashboard and real-time impact insights, it helps administrators track beneficiaries, monitor progress, and manage resources efficiently.',
      
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/rcfi.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/report.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/leave.webp',
        
        
      ]
    },

{
      id: 'jajini',
      industry: ['Website Development','SEO'],
      title: 'Dr. Jajini Varghese, London UK',
      tag: 'Healthcare · Clinic',
      tagline: 'We designed and developed a sophisticated, patient-focused website for Ms. Jajini Susan Varghese, a leading consultant breast and plastic surgeon in London. Featuring elegant visuals, intuitive navigation, detailed treatment information, patient testimonials, research publications, and appointment booking options, the website delivers an informative and seamless digital experience while reflecting her expertise and compassionate approach to healthcare.',
      site: 'https://jajini.com/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/jajini.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/jajini.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/jajini-page.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/jajini-team.webp'
      ]
    },

 {
      id: 'markz',
      industry: 'Custom Web App',
      title: 'Markaz Academy of Women for Islamic Studies, Kozhikode',
      tag: 'Education & Training',
      tagline: 'MARKAZ AWIS is a leading educational institution dedicated to empowering women through a holistic blend of Islamic studies, modern education, and life sciences. The client envisioned a professional and informative website to showcase academic programs, highlight institutional achievements, and connect students with affiliated academies. Our collaboration transformed their vision into a modern digital platform that strengthens their online presence, simplifies access to educational information, and reflects their commitment to nurturing knowledgeable, confident, and value-driven women.',      site: 'https://markazawis.in/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/markaz-awis.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/markaz-awis.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/markaz-awis-page.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/markaz2.webp',
      ]
    },

 {
      id: 'edhini',
      industry: ['Website Development', 'Social Media', 'Branding & Design', 'Hosting & Email'],
      title: 'Edhini Ayurveda Hospital, Kozhikde',
      tag: 'Healthcare · Clinic',
      tagline: 'We designed and developed a modern website for Edhini Ayurveda, showcasing its authentic Ayurvedic treatments and holistic healthcare services. The website combines elegant visuals with intuitive navigation to provide visitors with a seamless browsing experience. It features treatment information, appointment booking, and responsive layouts optimized for all devices. The result is a professional digital presence that reflects the institution\'s commitment to traditional healing and patient care.',
      site: 'https://edhiniayurveda.com/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/edhini.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/edhini.webp' ,
      language: 'React / Node.js / React Native',
      system: 'Custom EHR',
      services: [
        'Mobile App Development',
        'EHR Integration',
        'UI/UX Design',
        'Cloud Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/edhini-detail.webp',
      '<?php echo get_template_directory_uri(); ?>/assets/works/edhini-spec.webp',

      ]
    },

{
      id: 'snims nursing',
      industry: 'Web Design',
      title: 'SNIMS - Nursing, Ernakulam ',
      tag: 'Education & Training',
      tagline: 'We developed a professional educational website that showcases the academic excellence and facilities of SNIMS College of Nursing. The platform provides detailed information about courses, admissions, campus life, and institutional achievements. Its responsive design ensures accessibility for students and parents across all devices. The website strengthens the institution\'s digital identity while simplifying access to essential academic information.',
      site: 'https://nursing.snims.org/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-nursing.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-nursing.webp',
      language: 'PHP / CodeIgniter',
      system: 'Custom LMS',
      services: [
        'Web Portal Development',
        'Database Management',
        'LMS Integration',
        'UI/UX Design'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/snimsn6.webp', 
      '<?php echo get_template_directory_uri(); ?>/assets/works/snimsn-news.webp',
      '<?php echo get_template_directory_uri(); ?>/assets/works/snimsn-dept.webp',
    ]
    },

{
      id: 'bmhn',
      industry: 'Website Development',
      title: 'Baby Memorial College of Nursing, Kozhikdoe',
      tag: 'Education & Training',
      tagline: 'We created a modern educational website that reflects the institution\'s commitment to quality nursing education and professional development. The platform presents academic programs, admission details, campus facilities, and student resources in a clear and engaging manner. Responsive layouts ensure a seamless experience across desktops, tablets, and mobile devices. The website strengthens the college\'s online presence while improving communication with prospective students.',
      site: 'https://babymemorialcollegeofnursing.org/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-college.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-college.webp',
      language: 'PHP / Wordpress',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/bmhn-detail.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/bmh-dept.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-n/bmhn-about.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-n/bmhn-add.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-n/bmhn-bsc.webp',
      ]
    },

{
      id: 'harvay',
      industry: 'Web Design',
      title: 'Harvay International Medical Supplies LLC, UAE',
      tag: 'Medical Products',
      tagline: 'A reliable digital platform for Harvay International Medical Supplies L.L.C., highlighting its commitment to quality healthcare products. The website presents a diverse range of medical supplies, from surgical essentials to everyday medical consumables. With well-organized product categories, clear information, and easy navigation, it helps healthcare professionals discover the products they need.',
      site: 'https://harvay.ae/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/harvay.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/harvay.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/harvay-home.png',
        '<?php echo get_template_directory_uri(); ?>/assets/works/harvay-products.webp',
      ]
    },
    {
      id: 'professional accounting',
      industry: 'Custom Web App',
      title: 'Professional Accounting, Qatar',
      tag: 'Finance & Accounting',
      tagline: ' The Professional Accounting platform simplifies financial record management by bringing essential business operations together in one organised system. It allows businesses to manage company accounts, track income and expenses, organise financial documents, maintain supplier records, and oversee user access. With structured data tables and easy-to-use management tools, the platform makes everyday accounting tasks more organised, efficient, and accessible.',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/professional.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/professional.webp',
      language: 'PHP / CodeIgniter',
      system: 'Custom LMS',
      services: [
        'Web Portal Development',
        'Database Management',
        'UI/UX Design'
      ],
      gallery: [ 
      '<?php echo get_template_directory_uri(); ?>/assets/works/professional-account.webp',
      '<?php echo get_template_directory_uri(); ?>/assets/works/professional-user.webp',
      '<?php echo get_template_directory_uri(); ?>/assets/works/professional-upload.webp',
    ]
    },

{
      id: 'tree-healthcare',
      industry: ['Web Design', 'Social Media'],
      title: 'Tree Health Care, Kozhikode',
      tag: 'Healthcare · Clinic',
      tagline: 'Bringing a fresh digital presence to Tree Health Care, we created a modern, responsive website that highlights its comprehensive healthcare services and medical expertise. Featuring dedicated service sections, doctor profiles, patient testimonials, and branch information, the website offers intuitive navigation and engaging visuals, delivering a seamless online experience that reflects the brand’s commitment to quality healthcare.',
      site: 'https://www.treehealthcentre.com/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/tree-health-care.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/tree-health-care.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/tree-home.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/tree-health-about.webp',
      ]
    },
    {
      id: 'archibay',
      industry: 'Web Design',
      title: 'Archibay Atelier, Mukkam',
      tag: 'Architecture · Interior Design ',
      tagline: 'Crafted a premium website for Archibay Architects, showcasing its architectural expertise and innovative design approach. Featuring elegant visuals, immersive project galleries, detailed service sections, and intuitive navigation, the website highlights the firm’s residential projects and creative vision, delivering a seamless digital experience that reflects its commitment to exceptional architecture.',
      site: 'https://archibayarchitects.com/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/archibay.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/archibay.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/archibay-home.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/archibay-projects.webp',
      ]
    },

{
      id: 'ayyoobieducity',
      industry: 'Web Design',
      title: 'Ayyoobi Educity, Malappuram',
      tag: 'Education & Training',
      tagline: 'Ayyoobi Educity is a comprehensive educational platform designed to make quality learning accessible and engaging. The client envisioned a user-friendly website to showcase courses, simplify student enrollment, and enhance the digital learning experience. Our collaboration transformed their vision into a modern educational platform, strengthening their online presence and connecting students with valuable learning opportunities.',
      site: 'https://www.ayyoobieducity.in/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/ayyoobi.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/ayyoobi.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/ayyoobi-page.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/ayy2.webp',
      ]
    },
    {
      id: 'ph7',
      industry: 'Web Design',
      title: 'pH7, Ecommerce Store',
      tag: 'Food & Agriculture',
      tagline: 'pH7 is a premium organic spice brand based in Wayanad, Kerala, dedicated to bringing authentic Indian spices to the global market. The client envisioned a modern and visually appealing website to showcase their organic spice collections, highlight their commitment to sustainable farming, and strengthen their global brand presence. Our collaboration transformed their vision into a professional digital platform that reflects their brand values, showcases product quality, and connects them with customers worldwide.',      
      site: 'https://ph7.co.in/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/ph7.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/ph7.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/ph7-detail.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/ph72.webp'
      ]
    },
    {
      id: 'primestone',
      industry: 'Web Design',
      title: 'Prime Ston, Kozhikode',
      tag: 'Construction & Interior Design',
      tagline: 'Prime Stone is a premium stone and construction materials brand focused on delivering quality products and reliable solutions for modern architectural and infrastructure projects. The client envisioned a professional, visually engaging website to showcase their product range, highlight their industry expertise, and strengthen their corporate presence. Our collaboration transformed their vision into a modern digital platform featuring an elegant product showcase, project galleries, and seamless enquiry options, helping connect the brand with architects, builders, and developers.',
      site: 'https://primestone.co.in/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/primeston.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/primeston.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/primeston-page.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/prime3.webp'
      ]
    },

 {
      id: 'brightluxury',
      industry: 'Web Design',
      title: 'Bright Luxury Art, Saudi Arabia',
      tag: 'Commercial Equipment',
      tagline: 'Tailored for the high-end Saudi Arabian market, this elegant e-commerce platform reflects sophisticated luxury and premium retail standards. The user interface features a sleek layout, crisp high-definition image containers, and smooth interactive animations that elevate product presentation. We implemented an intuitive shopping cart experience, secure payment touchpoints, and smooth navigation to maximize conversion rates. The digital design speaks fluently to affluent shoppers, making it an excellent example of immersive premium brand storytelling.',
      site: 'https://brightluxury.sa/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/luxury.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/luxury.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/lux-detail.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/lux1.webp'
      ]
    },
    {
      id: 'dralk',
      industry: 'Web Design',
      title: 'Dr Alk - Corporate Trainer & Speaker in India',
      tag: 'Education & Training',
      tagline: 'Dr. Alk is a finance educator and corporate training professional dedicated to empowering individuals, entrepreneurs, and business leaders with essential financial knowledge. The website is designed to highlight his expertise in financial management, showcase specialized training programs such as FinSmart Enterprises, FinSmart Leaders, and Finance Fundamentals, and provide valuable learning resources. With a clean, professional design and engaging content, the platform creates a strong digital presence while making financial education and training opportunities easily accessible to a wider audience.',      
      site: 'https://dralk.com/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/dr-alk-website.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/dr-alk-website.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        
        '<?php echo get_template_directory_uri(); ?>/assets/works/dra1.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/dralk-r.webp',
      ]
    },
    {
      id: 'drsameeha',
      industry: 'Web Design',
      title: "Dr.Sameeha's Homoeo Home, Mukkam",
      tag: 'Healthcare, Hospitals & Wellness',
      tagline: 'Dr. Sameeha’s Homoeo Home is a dedicated holistic healthcare platform offering personalized homoeopathic treatments and wellness support. The client envisioned a professional and informative website to showcase medical expertise, specialized treatment areas, and consultation services while making healthcare more accessible to patients. Our collaboration transformed their vision into a user-friendly digital platform featuring comprehensive service information, online consultation options, and valuable health resources, strengthening their online presence and connecting patients with trusted homoeopathic care.',      
      site: 'https://drsameeha.com/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/drsameeha.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/drsameeha.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/drsame1.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/drsameesha-service.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/drsamesha-spec.webp'
      ]
    },

 {
      id: 'hulul-kitchen',
      industry: ['Web Design', 'Hosting & Email'],
      title: 'Hulul Kitchen, Saudi Arabia',
      tag: 'Commercial Equipments',
      tagline: 'Hulul Tech is a commercial kitchen equipment and solutions provider specializing in high-quality appliances, professional kitchen installations, and customized fabrication. The website presents an extensive range of products, including hotel kitchen equipment, food preparation machinery, and essential spare parts. Featuring dedicated product showcases, service highlights, and customer-focused information, the platform establishes a strong digital storefront that helps restaurants, hotels, and food businesses discover reliable kitchen solutions tailored to their operational needs.',
      site: 'https://www.hululkitchen.sa',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/hulul-tech.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/hulul-tech.webp',
      language: 'PHP / Laravel / JavaScript',
      system: 'Custom CRM & E-Commerce',
      services: [
        'Web Development',
        'E-commerce Solutions',
        'UX Design',
        'Database Optimization'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/hul3.webp',
        
        '<?php echo get_template_directory_uri(); ?>/assets/works/hul5.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/hul4.webp'
      ]
    },

{
      id: 'snims-careers',
      industry: 'Custom Web App',
      title: 'SNIMS - Career Portal, Ernakulam',
      tag: 'Careers & Employment',
      tagline: 'A dedicated careers platform for Sree Narayana Institute of Medical Sciences (SNIMS), making it easier for healthcare professionals to explore job opportunities and apply online. The website features current openings, job details, and application options, alongside an administrative dashboard for managing vacancies, reviewing applications, and keeping the recruitment process organized.',
      site: 'https://careers.snims.org/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-careers-web.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-careers-web.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting',
        'Custom Web Development'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/snims-jobs.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/snims-applications.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/snims-current-openings.png',
        
      ]
    },

    {
      id: 'snims gct',
      industry: 'Web Design',
      title: 'Gurudeva Charitable Trust, Ernakulam ',
      tag: 'Non-Profit & Social Welfare',
      tagline: ' We designed and developed a professional website for Gurudeva Charitable Trust, showcasing its philanthropic initiatives and commitment to social welfare. The website highlights the trust’s vision, mission, projects, leadership, and community activities through an engaging interface. With intuitive navigation and responsive design, we created a digital platform that connects people with its charitable mission.',
      site: 'https://gct.snims.org/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-gct.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/snims-gct.webp',
      language: 'PHP / CodeIgniter',
      system: 'Custom LMS',
      services: [
        'Web Portal Development',
        'Database Management',
        'UI/UX Design'
      ],
      gallery: [ 
      '<?php echo get_template_directory_uri(); ?>/assets/works/gct-home.webp',
      '<?php echo get_template_directory_uri(); ?>/assets/works/gct-page.webp',
    ]
    },


 {
      id: 'Baby Memorial Hospital Academy',
      industry: 'Web Design',
      title: 'BMH Academy, Kozhikode',
      tag: 'Education & Training',
      tagline: 'We designed a dynamic educational website for BMH Academy to showcase its academic offerings and training opportunities. The platform features a modern interface with easy navigation, responsive design, and structured content presentation. Visitors can quickly explore courses, admissions, and institutional information with ease. The project reflects professionalism while enhancing the academy\'s online visibility.',
      site: 'https://bmhacademy.org/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-academy.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-academy.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        '<?php echo get_template_directory_uri(); ?>/assets/works/bmha-detail.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/bmha1.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/bmh-prg.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh/bmha-about.webp',
      ]
    },
    {
      id: 'alabmcon',
      industry: 'Web Design',
      title: 'Alumni Association of BMH Nursing College',
      tag: 'Education & Training',
      tagline: 'This website was developed to provide a professional digital platform for a leading nursing institution. It showcases academic programs, faculty, campus facilities, and admission procedures through a clean and organized interface. The responsive design enhances accessibility and user experience across all devices. The final solution effectively supports the institution\'s educational mission and digital outreach.',
      site: 'https://alabmcon.org/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-alumni.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-alumni.webp',
      language: 'PHP / Swift / Kotlin',
      system: 'Magento',
      services: [
        'UI/UX Design',
        'Web Development',
        'Web Hosting'
      ],
      gallery: [
        
        '<?php echo get_template_directory_uri(); ?>/assets/works/ala1.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/works/alabmcon-contact.webp',
        '<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh/alabmcon.webp',
      ]
    },

 {
      id: 'ys matrimonial',
      industry: 'Custom Web App',
      title: 'YS Matrimonial, Kozhikode',
      tag: 'Matrimonial Services',
      tagline: 'YS Matrimonial is a professional matrimonial agency portal designed to simplify the matchmaking process. It helps manage candidate profiles, personal and family information, education, career details, and preferences in one place. The platform also provides agent management, profile tracking, and an organised database to make matrimonial services more efficient and reliable.',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/ys-web.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/ys-web.webp',
      language: 'PHP / CodeIgniter',
      system: 'Custom LMS',
      services: [
        'Web Portal Development',
        'Database Management',
        'UI/UX Design',
        'Custom Web Development'
      ],
      gallery: [ 
      '<?php echo get_template_directory_uri(); ?>/assets/works/ys-profiles.webp',
      '<?php echo get_template_directory_uri(); ?>/assets/works/ys-add.webp',
      '<?php echo get_template_directory_uri(); ?>/assets/works/ys-login.webp',
    ]
    },
    {
      id: 'stonelac',
      industry: 'Web Design',
      title: 'Stonelac Ecommerce, Kozhikode',
      tag: 'Interior Design',
      tagline: 'Stonelac is a premium stone care and surface protection brand offering high-quality solutions for preserving and enhancing natural stone surfaces. The website showcases its product range, architectural applications, surface transformations, and expert care solutions through an elegant, visually rich design. Built to deliver a seamless browsing experience, it helps customers explore products, discover applications, and connect with the team for professional guidance.',
       site: 'https://stonelac.com/',
      cardImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/stonlac.webp',
      heroImage: '<?php echo get_template_directory_uri(); ?>/assets/case-studies/stonlac.webp',
      language: 'PHP / CodeIgniter',
      system: 'Custom LMS',
      services: [
        'Web Portal Development',
        'Database Management',
        'UI/UX Design',
        
      ],
      gallery: [ 
      '<?php echo get_template_directory_uri(); ?>/assets/works/stonelac-products.webp',
      '<?php echo get_template_directory_uri(); ?>/assets/works/stonelac-page.webp',
      '<?php echo get_template_directory_uri(); ?>/assets/works/stonelac-contact.webp',
    ]
    },
    
    
  ];

  var state = { industries: new Set(), search: '', current: [] };

  var grid = document.getElementById('cs-grid');
  var countEl = document.getElementById('cs-count');
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function esc(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function pad2(n) { return n < 10 ? '0' + n : String(n); }

  function hostOf(url) {
    try { return new URL(url).hostname.replace(/^www\./, ''); }
    catch (e) { return ''; }
  }

  /* -------------------- filters -------------------- */
  function buildFilterPanel(panelId, selectedSet, countId, values) {
    var panel = document.getElementById(panelId);
    panel.innerHTML = values.map(function (v, i) {
      var id = panelId + '-opt-' + i;
      return '<label class="cs-filter__option" for="' + id + '">' +
             '<input type="checkbox" id="' + id + '" value="' + esc(v) + '"> ' + esc(v) +
             '</label>';
    }).join('') + (values.length ? '<button type="button" class="cs-filter__clear" data-clear="' + panelId + '">Clear</button>' : '<div style="padding:8px;color:var(--cs-muted);font-size:13.5px;">No options yet</div>');

    panel.querySelectorAll('input[type=checkbox]').forEach(function (box) {
      box.addEventListener('change', function () {
        if (box.checked) { selectedSet.add(box.value); } else { selectedSet.delete(box.value); }
        document.getElementById(countId).style.display = selectedSet.size ? 'inline-flex' : 'none';
        document.getElementById(countId).textContent = selectedSet.size;
        render();
      });
    });
    var clearBtn = panel.querySelector('[data-clear]');
    if (clearBtn) {
      clearBtn.addEventListener('click', function () {
        selectedSet.clear();
        panel.querySelectorAll('input[type=checkbox]').forEach(function (b) { b.checked = false; });
        document.getElementById(countId).style.display = 'none';
        render();
      });
    }
  }

  function matchesFilters(cs) {
    var industryMatch = false;
    if (state.industries.size === 0) {
      industryMatch = true;
    } else if (Array.isArray(cs.industry)) {
      industryMatch = cs.industry.some(function (ind) { return state.industries.has(ind); });
    } else if (typeof cs.industry === 'string') {
      var indList = cs.industry.split(',').map(function (s) { return s.trim(); });
      industryMatch = indList.some(function (ind) { return state.industries.has(ind); });
    }
    if (!industryMatch) return false;

    if (!state.search) return true;
    var indStr = Array.isArray(cs.industry) ? cs.industry.join(' ') : (cs.industry || '');
    var haystack = (cs.title + ' ' + cs.tagline + ' ' + cs.tag + ' ' + indStr).toLowerCase();
    return haystack.indexOf(state.search) !== -1;
  }

  function render() {
    var filtered = caseStudies.filter(matchesFilters);
    state.current = filtered;
    if (countEl) countEl.textContent = '(' + filtered.length + ')';

    if (!filtered.length) {
      grid.innerHTML = '<p class="cs-empty">No case studies match your search or filters yet.</p>';
      return;
    }

    grid.innerHTML = filtered.map(function (cs, i) {
      return '<button type="button" class="cs-card" data-id="' + esc(cs.id) + '" style="--i:' + Math.min(i, 8) + '">' +
        '<span class="cs-card__img">' +
          '<img src="' + esc(cs.cardImage) + '" alt="' + esc(cs.title) + '" loading="lazy">' +
          '<span class="cs-card__tag">' + esc(cs.tag) + '</span>' +
          '<span class="cs-card__notch" aria-hidden="true"><span class="cs-card__go"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span></span>' +
        '</span>' +
        '<span class="cs-card__body">' +
          '<span class="cs-card__title">' + esc(cs.title) + '</span>' +
          (cs.tagline ? '<span class="cs-card__desc">' + esc(cs.tagline) + '</span>' : '') +
        '</span>' +
        '</button>';
    }).join('');

    grid.querySelectorAll('.cs-card').forEach(function (card) {
      card.addEventListener('click', function () { openDrawer(card.getAttribute('data-id')); });
    });
  }

  /* -------------------- hero banner -------------------- */
  function buildHeroBanner() {
    var banner = document.getElementById('cs-hero-banner');
    var rowA = document.getElementById('cs-marquee-a');
    var rowB = document.getElementById('cs-marquee-b');
    if (!banner || !rowA || !rowB) return;

    var items = Array.isArray(clientLogos) ? clientLogos.slice() : [];
    if (!items.length) { banner.style.display = 'none'; return; }

    // Make sure each row is long enough to cover wide screens
    var base = items.slice();
    while (base.length < 12) base = base.concat(items);
    var reversed = base.slice().reverse();

    function rowHtml(list) {
      return list.map(function (c) {
        return '<div class="cs-marquee__item" title="' + esc(c.name || '') + '">' +
          '<img src="' + esc(c.src) + '" alt="' + esc(c.name || 'Client Logo') + '" loading="lazy" decoding="async" draggable="false">' +
          '</div>';
      }).join('');
    }

    // Two identical copies per row so translateX(-50%) loops seamlessly
    rowA.innerHTML = rowHtml(base) + rowHtml(base);
    rowB.innerHTML = rowHtml(reversed) + rowHtml(reversed);

    // Keep the drift speed smooth
    rowA.style.animationDuration = Math.max(30, base.length * 3.5) + 's';
    rowB.style.animationDuration = Math.max(34, base.length * 4.0) + 's';
  }

  /* -------------------- search bar -------------------- */
  var searchInput = document.getElementById('cs-search-input');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      state.search = searchInput.value.trim().toLowerCase();
      render();
    });
  }

  /* -------------------- filter dropdown open/close -------------------- */
  function wireDropdown(filterId) {
    var wrap = document.getElementById(filterId);
    var btn = wrap.querySelector('.cs-filter__btn');
    var panel = wrap.querySelector('.cs-filter__panel');
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var willOpen = !panel.classList.contains('is-open');
      document.querySelectorAll('.cs-filter__panel').forEach(function (p) { p.classList.remove('is-open'); });
      document.querySelectorAll('.cs-filter__btn').forEach(function (b) { b.classList.remove('is-open'); });
      if (willOpen) { panel.classList.add('is-open'); btn.classList.add('is-open'); }
    });
    panel.addEventListener('click', function (e) { e.stopPropagation(); });
  }
  document.addEventListener('click', function () {
    document.querySelectorAll('.cs-filter__panel').forEach(function (p) { p.classList.remove('is-open'); });
    document.querySelectorAll('.cs-filter__btn').forEach(function (b) { b.classList.remove('is-open'); });
  });

  /* -------------------- hero scroll button -------------------- */
  var scrollBtn = document.getElementById('cs-scroll-list');
  var listAnchor = document.getElementById('cs-list');
  if (scrollBtn && listAnchor) {
    scrollBtn.addEventListener('click', function () {
      listAnchor.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }

  /* -------------------- drawer -------------------- */
  var overlay = document.getElementById('cs-overlay');
  var drawer = document.getElementById('cs-drawer');
  var drawerScroll = document.getElementById('cs-drawer-scroll');
  var drawerHero = document.getElementById('cs-drawer-hero');
  var drawerTag = document.getElementById('cs-drawer-tag');
  var drawerTitle = document.getElementById('cs-drawer-title');
  var drawerTagline = document.getElementById('cs-drawer-tagline');
  var drawerSite = document.getElementById('cs-drawer-site');
  var drawerPrev = document.getElementById('cs-drawer-prev');
  var drawerNext = document.getElementById('cs-drawer-next');
  var progressBar = document.getElementById('cs-drawer-progress-bar');
  var drawerServicesSection = document.getElementById('cs-drawer-services-section');
  var drawerServices = document.getElementById('cs-drawer-services');

  /* -------------------- gallery slider -------------------- */
  var gallerySection = document.getElementById('cs-drawer-gallery-section');
  var galleryViewport = document.getElementById('cs-gallery-viewport');
  var galleryTrack = document.getElementById('cs-drawer-gallery');
  var galleryThumbs = document.getElementById('cs-gallery-thumbs');
  var galleryUrl = document.getElementById('cs-gallery-url');
  var galleryCurrent = document.getElementById('cs-gallery-current');
  var galleryTotal = document.getElementById('cs-gallery-total');
  var galleryAutoplay = document.getElementById('cs-gallery-autoplay');
  var sliderPrev = document.getElementById('cs-slider-prev');
  var sliderNext = document.getElementById('cs-slider-next');

  var activeIndex = -1;
  var currentSlidesCount = 0;
  var sliderIndex = 0;

  function restartAutoPlay() {
    galleryAutoplay.classList.remove('is-running');
    void galleryAutoplay.offsetWidth; // reflow so the CSS animation restarts
    if (currentSlidesCount > 1 && !reduceMotion && drawer.classList.contains('is-open')) {
      galleryAutoplay.classList.add('is-running');
    }
  }

  function stopAutoPlay() {
    galleryAutoplay.classList.remove('is-running');
  }

  // When the progress bar fills up, move to the next slide
  galleryAutoplay.addEventListener('animationend', function () {
    goToSlide(sliderIndex + 1);
  });

  function updateSlider() {
    galleryTrack.style.transform = 'translateX(-' + (sliderIndex * 100) + '%)';
    galleryCurrent.textContent = pad2(sliderIndex + 1);

    var thumbs = galleryThumbs.querySelectorAll('.cs-gallery__thumb');
    thumbs.forEach(function (t, i) {
      var on = i === sliderIndex;
      t.classList.toggle('is-active', on);
      t.setAttribute('aria-current', on ? 'true' : 'false');
    });

    // Keep the active thumbnail visible without scrolling the drawer itself
    var active = thumbs[sliderIndex];
    if (active && galleryThumbs.scrollWidth > galleryThumbs.clientWidth) {
      galleryThumbs.scrollTo({
        left: active.offsetLeft - (galleryThumbs.clientWidth - active.offsetWidth) / 2,
        behavior: reduceMotion ? 'auto' : 'smooth'
      });
    }
  }

  function goToSlide(i) {
    if (!currentSlidesCount) return;
    sliderIndex = (i + currentSlidesCount) % currentSlidesCount; // loops both ways
    updateSlider();
    restartAutoPlay();
  }

  sliderPrev.addEventListener('click', function () { goToSlide(sliderIndex - 1); });
  sliderNext.addEventListener('click', function () { goToSlide(sliderIndex + 1); });

  // Swipe / drag
  var dragStartX = null;
  var dragDx = 0;
  galleryViewport.addEventListener('pointerdown', function (e) {
    if (currentSlidesCount < 2) return;
    if (e.pointerType === 'mouse' && e.button !== 0) return;
    dragStartX = e.clientX;
    dragDx = 0;
    galleryTrack.style.transition = 'none';
    galleryViewport.classList.add('is-dragging');
    galleryViewport.setPointerCapture(e.pointerId);
  });
  galleryViewport.addEventListener('pointermove', function (e) {
    if (dragStartX === null) return;
    dragDx = e.clientX - dragStartX;
    galleryTrack.style.transform = 'translateX(calc(-' + (sliderIndex * 100) + '% + ' + dragDx + 'px))';
  });
  function endDrag() {
    if (dragStartX === null) return;
    galleryTrack.style.transition = '';
    galleryViewport.classList.remove('is-dragging');
    var threshold = Math.min(80, galleryViewport.clientWidth * 0.15);
    if (Math.abs(dragDx) > threshold) {
      goToSlide(sliderIndex + (dragDx < 0 ? 1 : -1));
    } else {
      updateSlider();
    }
    dragStartX = null;
    dragDx = 0;
  }
  galleryViewport.addEventListener('pointerup', endDrag);
  galleryViewport.addEventListener('pointercancel', endDrag);

  function buildGallery(cs) {
    // Skip empty entries and paths that point at a folder (e.g. ".../works/")
    var images = (cs.gallery || []).filter(function (src) {
      return src && !/\/$/.test(src);
    });

    stopAutoPlay();

    if (!images.length) {
      gallerySection.style.display = 'none';
      currentSlidesCount = 0;
      return;
    }

    currentSlidesCount = images.length;
    sliderIndex = 0;

    galleryTrack.style.transition = 'none';
    galleryTrack.style.transform = 'translateX(0)';

    galleryTrack.innerHTML = images.map(function (src, i) {
      return '<div class="cs-gallery__slide" role="group" aria-roledescription="slide" aria-label="' + (i + 1) + ' of ' + images.length + '">' +
        '<img src="' + esc(src) + '" alt="' + esc(cs.title) + ' — screenshot ' + (i + 1) + '" draggable="false">' +
        '</div>';
    }).join('');

    galleryThumbs.innerHTML = images.map(function (src, i) {
      return '<button type="button" class="cs-gallery__thumb" data-slide="' + i + '" aria-label="Show screenshot ' + (i + 1) + '">' +
        '<img src="' + esc(src) + '" alt="" draggable="false">' +
        '</button>';
    }).join('');
    galleryThumbs.querySelectorAll('.cs-gallery__thumb').forEach(function (t) {
      t.addEventListener('click', function () { goToSlide(parseInt(t.getAttribute('data-slide'), 10)); });
    });

    galleryUrl.textContent = hostOf(cs.site) || cs.title;
    galleryTotal.textContent = pad2(images.length);
    gallerySection.classList.toggle('is-single', images.length === 1);
    gallerySection.style.display = 'block';

    void galleryTrack.offsetWidth;
    galleryTrack.style.transition = '';
    galleryThumbs.scrollLeft = 0;

    updateSlider();
    restartAutoPlay();
  }

  function openDrawer(id) {
    var list = state.current.length ? state.current : caseStudies;
    var idx = list.findIndex(function (cs) { return cs.id === id; });
    if (idx === -1) return;
    activeIndex = idx;

    overlay.classList.add('is-open');
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    document.body.classList.add('cs-lock');

    populateDrawer(list[idx]);
    drawerPrev.disabled = idx === 0;
    drawerNext.disabled = idx === list.length - 1;
  }

  function populateDrawer(cs) {
    drawerScroll.scrollTop = 0;
    progressBar.style.width = '0%';
    drawerHero.src = cs.heroImage;
    drawerHero.alt = cs.title;
    drawerTag.textContent = cs.tag;
    drawerTitle.textContent = cs.title;
    drawerTagline.textContent = cs.tagline;
    drawerSite.href = cs.site || '#';
    drawerSite.style.display = cs.site ? 'inline-flex' : 'none';

    if (cs.services && cs.services.length) {
      drawerServices.innerHTML = cs.services.map(function (s) {
        return '<span class="cs-drawer__service-pill">' + esc(s) + '</span>';
      }).join('');
      drawerServicesSection.style.display = 'block';
    } else {
      drawerServicesSection.style.display = 'none';
    }

    buildGallery(cs);
  }

  function closeDrawer() {
    overlay.classList.remove('is-open');
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('cs-lock');
    stopAutoPlay();
  }

  document.getElementById('cs-drawer-close').addEventListener('click', closeDrawer);
  overlay.addEventListener('click', closeDrawer);
  document.addEventListener('keydown', function (e) {
    if (!drawer.classList.contains('is-open')) return;
    if (e.key === 'Escape') { closeDrawer(); return; }
    var tag = (e.target && e.target.tagName) || '';
    if (tag === 'INPUT' || tag === 'TEXTAREA') return;
    if (currentSlidesCount > 1 && e.key === 'ArrowLeft') { e.preventDefault(); goToSlide(sliderIndex - 1); }
    if (currentSlidesCount > 1 && e.key === 'ArrowRight') { e.preventDefault(); goToSlide(sliderIndex + 1); }
  });

  drawerScroll.addEventListener('scroll', function () {
    var max = drawerScroll.scrollHeight - drawerScroll.clientHeight;
    var pct = max > 0 ? (drawerScroll.scrollTop / max) * 100 : 0;
    progressBar.style.width = pct + '%';
  });

  drawerPrev.addEventListener('click', function () {
    var list = state.current.length ? state.current : caseStudies;
    if (activeIndex <= 0) return;
    activeIndex -= 1;
    populateDrawer(list[activeIndex]);
    drawerPrev.disabled = activeIndex === 0;
    drawerNext.disabled = activeIndex === list.length - 1;
  });
  drawerNext.addEventListener('click', function () {
    var list = state.current.length ? state.current : caseStudies;
    if (activeIndex >= list.length - 1) return;
    activeIndex += 1;
    populateDrawer(list[activeIndex]);
    drawerPrev.disabled = activeIndex === 0;
    drawerNext.disabled = activeIndex === list.length - 1;
  });

  /* -------------------- init -------------------- */
  buildFilterPanel('cs-industry-panel', state.industries, 'cs-industry-count', INDUSTRY_OPTIONS);
  wireDropdown('cs-filter-industry');
  buildHeroBanner();
  render();

  /* -------------------- header height sync -------------------- */
  var headerWrap = document.getElementById('cs-header-wrap');
  function syncHeaderHeight() {
    if (!headerWrap) return;
    var headerEl = headerWrap.querySelector('.db-header') || headerWrap;
    var h = headerEl.offsetHeight;
    if (h > 0) { document.documentElement.style.setProperty('--cs-header-h', h + 'px'); }
  }
  syncHeaderHeight();
  window.addEventListener('resize', syncHeaderHeight);
  window.addEventListener('load', syncHeaderHeight);
})();
</script>
<script>
/* Phones: stop the page scrolling behind the Expertise sheet */
(function () {
  var panel = document.getElementById('cs-industry-panel');
  if (!panel || !('MutationObserver' in window) || !window.matchMedia) return;
  var mq = window.matchMedia('(max-width: 640px)');

  /* Apply button beside Clear: closes the sheet and shows the results */
  var clear = panel.querySelector('.cs-filter__clear');
  if (clear) {
    var apply = document.createElement('button');
    apply.type = 'button';
    apply.className = 'cs-filter__apply';
    apply.textContent = 'Apply';
    clear.insertAdjacentElement('afterend', apply);
    apply.addEventListener('click', function () {
      panel.classList.remove('is-open');
      var btn = document.querySelector('#cs-filter-industry .cs-filter__btn');
      if (btn) btn.classList.remove('is-open');
      var list = document.getElementById('cs-list');
      if (list) list.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }
  new MutationObserver(function () {
    document.documentElement.style.overflow = (mq.matches && panel.classList.contains('is-open')) ? 'hidden' : '';
  }).observe(panel, { attributes: true, attributeFilter: ['class'] });
})();
</script>


<?php include 'footer.php'; ?>
</body>
</html>