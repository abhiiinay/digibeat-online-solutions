<?php
// ── Clients data ─────────────────────────────────────────────────────────────
$clients = [
    ['name' => 'BMH',                                   'logo' => get_template_directory_uri() . '/assets/clients/bmh.webp'],
    ['name' => 'ALA BMCON',                             'logo' => get_template_directory_uri() . '/assets/clients/bmc.webp'],
    ['name' => 'Sree Narayana Institute of Medical Sciences', 'logo' => get_template_directory_uri() . '/assets/clients/sreen.webp'],
    ['name' => 'Gurudeva Charitable Trust',             'logo' => get_template_directory_uri() . '/assets/clients/guru.webp'],
    ['name' => 'Elite Mission Hospital',                'logo' => get_template_directory_uri() . '/assets/clients/elite.webp'],
    ['name' => 'Edhini Ayurveda',                       'logo' => get_template_directory_uri() . '/assets/clients/edhini.webp'],
    ['name' => 'AVP',                                   'logo' => get_template_directory_uri() . '/assets/clients/avp.webp'],
    ['name' => 'Markaz',                               'logo' => get_template_directory_uri() . '/assets/clients/markaz.webp'],   
    ['name' => 'ZeeQue Preschool',                    'logo' => get_template_directory_uri() . '/assets/clients/zeee.webp'],
    ['name' => 'Utthan',                                'logo' => get_template_directory_uri() . '/assets/clients/utthan.webp'],
    ['name' => 'Dr. Alk',                               'logo' => get_template_directory_uri() . '/assets/clients/dralk.webp'],
    ['name' => 'Prime Ston',                            'logo' => get_template_directory_uri() . '/assets/clients/prime.webp'],
    ['name' => 'Gulf Decorex',                          'logo' => get_template_directory_uri() . '/assets/clients/gulf.webp'],
    ['name' => 'Medichem Disinfectant Industries',      'logo' => get_template_directory_uri() . '/assets/clients/medichem.webp'],
    ['name' => "Dr. Sameeha's Homoeo Home",             'logo' => get_template_directory_uri() . '/assets/clients/drsame1.webp'],
    ['name' => 'Hulul Tech',                            'logo' => get_template_directory_uri() . '/assets/clients/hulul.webp'],
    ['name' => 'Ayyoobi Educity',                       'logo' => get_template_directory_uri() . '/assets/clients/ayoobi.webp'],
    ['name' => 'ph7 Indian Organic Spices',             'logo' => get_template_directory_uri() . '/assets/clients/ph7.webp'],
    ['name' => 'Tree Health Care',                      'logo' => get_template_directory_uri() . '/assets/clients/tree.webp'],
    ['name' => 'Jajini',                                'logo' => get_template_directory_uri() . '/assets/clients/jajini.webp'],
    ['name' => 'rcfi',                                'logo' => get_template_directory_uri() . '/assets/clients/rcfi.webp'],
    ['name' => 'Archibay',                                'logo' => get_template_directory_uri() . '/assets/clients/archibay.webp'],
    ['name' => 'Harvay',                                'logo' => get_template_directory_uri() . '/assets/clients/harvay.webp'],
];

$active_page = 'clients';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if (!current_theme_supports('title-tag')): ?>
  <title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : 'Our Clients – Digibeat Online Solutions'; ?></title>
  <?php endif; ?>

<style>
  /* ── Root tokens ─────────────────────────────────────────── */
  :root {
    --ts-bg: #ffffff;
    --ts-navy: #0B1437;
    --ts-blue-1: #2563EB;
    --ts-blue-2: #4F46FF;
    --ts-badge-bg: #EEF4FF;
    --ts-body: #667085;
    --ts-border: rgba(11, 20, 55, 0.08);
    --ts-display: 'Inter', sans-serif;
    --ts-script: 'Sora', cursive;
    --ts-label: 'Poppins', sans-serif;
    --ts-ease: cubic-bezier(.16,.84,.44,1);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: #ffffff;
    color: var(--ts-navy);
    font-family: 'Hellix', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  }
  h1, h2, h3, h4, h5, h6 {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
  }

  /* ── Hero ─────────────────────────────────────────────────── */
  .cl-hero {
    height: 300px;
    min-height: 300px;
    background-image:
      linear-gradient(rgba(0,0,0,0.42), rgba(0,0,0,0.58)),
      url('<?php echo get_template_directory_uri(); ?>/assets/services/client-hero.webp');
    background-size: cover;
    background-position: center top;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    padding: 0 80px;
    position: relative;
  }
  @media (max-width: 767.98px) {
    .cl-hero { height: 240px; min-height: 240px; padding: 0 24px; }
  }
  .cl-hero__content { max-width: 700px; }
  .cl-hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.22);
    backdrop-filter: blur(8px);
    border-radius: 999px;
    padding: 6px 16px 6px 12px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #ffffff;
    margin-bottom: 18px;
  }
  .cl-hero__eyebrow svg { width: 14px; height: 14px; flex-shrink: 0; stroke: #ffffff; }
  .cl-hero__title {
  max-width: none;
  font-size: clamp(26px, 3.2vw, 46px);
  font-weight: 500;
  line-height: 1.15;
  color: #ffffff;
  letter-spacing: -0.03em;
}

@media (min-width: 992px) {
  .cl-hero__title {
    white-space: nowrap;
  }
}

  /* ── Breadcrumbs ────────────────────────────────────────── */
  .cl-crumbs-bar {
    background: #ffffff;
    border-bottom: 1px solid rgba(11,20,55,0.06);
    padding: 16px 80px;
  }
  @media (max-width: 767.98px) {
    .cl-crumbs-bar { padding: 14px 24px; }
  }
  .cl-crumbs {
    max-width: 1320px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13.5px;
    font-weight: 500;
  }
  .cl-crumbs a {
    color: var(--ts-body);
    text-decoration: none;
    transition: color 0.15s;
  }
  .cl-crumbs a:hover { color: var(--ts-blue-2); }
  .cl-crumbs svg { color: rgba(11,20,55,0.3); }
  .cl-crumbs span { color: var(--ts-navy); font-weight: 500; }

  /* ── Intro block ─────────────────────────────────────────── */
  .cl-intro-wrap {
    background: #ffffff;
    border-bottom: 1px solid rgba(11,20,55,0.06);
  }
  .cl-intro {
    max-width: 1320px;
    margin: 0 auto;
    padding: 72px 24px 56px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 64px;
    align-items: center;
  }
  @media (max-width: 991.98px) {
    .cl-intro { grid-template-columns: 1fr; gap: 24px; padding: 48px 24px 40px; }
  }
  .cl-intro__left { max-width: 480px; }
  .cl-intro__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--ts-blue-2);
    margin-bottom: 16px;
  }
  .cl-intro__eyebrow svg { width: 13px; height: 13px; }
  .cl-intro__heading {
    font-size: clamp(32px, 4vw, 52px);
    font-weight: 700;
    line-height: 1.1;
    letter-spacing: -0.02em;
    color: var(--ts-navy);
  }
  .cl-intro__heading em {
    font-style: normal;
    background: linear-gradient(120deg, var(--ts-blue-1) 0%, var(--ts-blue-2) 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .cl-intro__text {
    font-size: 17px;
    line-height: 1.85;
    color: var(--ts-body);
  }

  /* ── Clients Section (White Background) ────────────────── */
  .cl-grid-section {
    background: #ffffff !important;
    padding: 100px 0 !important;
    color: var(--ts-navy) !important;
    position: relative;
    z-index: 10;
    width: 100%;
    overflow: hidden;
  }
  .cl-grid-container {
    width: 100%;
    max-width: 1320px;
    margin: 0 auto;
    padding: 0 40px;
    box-sizing: border-box;
  }
  @media (max-width: 767.98px) {
    .cl-grid-container { padding: 0 24px; }
    .cl-grid-section { padding: 70px 0 !important; }
  }

  .cl-grid-header {
    margin-bottom: 60px;
    text-align: center;
  }
  .cl-grid-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--ts-badge-bg);
    border: 1px solid rgba(11,20,55,0.06);
    border-radius: 999px;
    padding: 6px 16px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--ts-blue-2);
    margin-bottom: 20px;
  }
  .cl-grid-badge svg { width: 14px; height: 14px; stroke: var(--ts-blue-2); }
  .cl-grid-header h2 {
    font-size: clamp(28px, 3.5vw, 42px);
    font-weight: 500;
    line-height: 1.2;
    color: var(--ts-navy);
    margin-bottom: 16px;
  }
  .cl-grid-header p {
    font-size: 16px;
    color: var(--ts-body);
    max-width: 600px;
    margin: 0 auto;
  }

  /* 4-column Grid layout with card spacing gap */
  .cl-logo-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
  }

  .cl-logo-card {
    background: #000000;
    aspect-ratio: 16 / 10 !important;
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 16px;
    overflow: hidden;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 24px !important;
    box-sizing: border-box !important;
    position: relative;
    transition: background 0.4s var(--ts-ease), border-color 0.4s var(--ts-ease);
    
    /* Scroll Reveal Initial State */
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s var(--ts-ease), transform 0.6s var(--ts-ease), background 0.4s var(--ts-ease), border-color 0.4s var(--ts-ease);
  }
  .cl-logo-card.visible {
    opacity: 1;
    transform: translateY(0);
  }

  .cl-logo-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at var(--mx, 50%) var(--my, 50%), rgba(255,255,255,0.06) 0%, transparent 60%);
    opacity: 0;
    transition: opacity 0.3s;
    pointer-events: none;
  }
  .cl-logo-card:hover::before {
    opacity: 1;
  }

  .cl-logo-card:hover {
    background: #111111;
    border-color: rgba(255,255,255,0.3);
  }

  .cl-logo-card img {
    width: auto !important;
    height: auto !important;
    max-width: 85% !important;
    max-height: 85% !important;
    object-fit: contain !important;
    object-position: center center !important;
    display: block !important;
    margin: 0 auto !important;
    filter: brightness(0.9) contrast(1.1);
    transition: transform 0.4s var(--ts-ease), filter 0.4s var(--ts-ease);
  }

  .cl-logo-card:hover img {
    filter: brightness(1) contrast(1);
    transform: var(--base-scale) scale(1.08) !important;
  }

  /* ================= CTA banner ================= */
  .cs-cta-wrap {
    background: #ffffff;
    padding: 20px 0 100px;
  }
  .cs-cta {
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    max-width: 1320px;
    margin: 0 auto;
    padding: 60px 52px;
    background: #0e0e16;
    border: 1px solid #22222f;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 32px;
    flex-wrap: wrap;
    box-shadow: 0 20px 40px rgba(11,20,55,0.06);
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
    font-family: 'Inter', sans-serif !important;
  }
  .cs-cta p {
    color: #b7b9c9;
    font-size: 15.5px;
    line-height: 1.7;
    margin: 0;
    font-family: 'Hellix', sans-serif !important;
  }
  .cs-cta .cs-btn-primary {
    position: relative;
    z-index: 1;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 28px;
    border-radius: 999px;
    background: var(--ts-blue-2);
    color: #ffffff !important;
    font-family: 'Inter', sans-serif;
    font-weight: 700;
    font-size: 14.5px;
    border: none;
    white-space: nowrap;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.15s ease, background 0.15s ease;
  }
  .cs-cta .cs-btn-primary:hover {
    background: #3c34e0;
    transform: translateY(-1px);
  }
  .cs-cta .cs-btn-primary svg {
    width: 16px;
    height: 16px;
    stroke: currentColor;
    flex-shrink: 0;
  }

  @media (max-width: 1024px) {
    .cl-logo-grid {
      grid-template-columns: repeat(3, 1fr);
    }
  }
  @media (max-width: 640px) {
    .cl-logo-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .cl-logo-card {
      padding: 16px !important;
    }
  }
</style>
<link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php include 'header.php'; ?>

<!-- ── Hero ──────────────────────────────────────────────────────────── -->
<section class="cl-hero" aria-label="Clients hero">
  <div class="cl-hero__content">
    <div class="cl-hero__eyebrow">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
        <circle cx="9" cy="7" r="4"/>
        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
      </svg>
      Clients
    </div>
    <h1 class="cl-hero__title">Hospitals, Institutions &amp; Brands We Work With</h1>
  </div>
</section>

<!-- ── Breadcrumbs ────────────────────────────────────────────────────── -->
<div class="cl-crumbs-bar">
  <nav class="cl-crumbs" aria-label="Breadcrumb">
    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
    <span>Clients</span>
  </nav>
</div>

<!-- ── Intro ─────────────────────────────────────────────────────────── -->
<div class="cl-intro-wrap">
<section class="cl-intro" aria-label="About our partners">
  <div class="cl-intro__left">
    <div class="cl-intro__eyebrow">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
      </svg>
      Trusted Partnerships
    </div>
    <h2 class="cl-intro__heading">Partnering with the best,<br><em>driven by their success.</em></h2>
  </div>
  <div class="cl-intro__right">
    <p class="cl-intro__text">
      From established healthcare providers and academic centers to pioneering startups and local enterprises, we collaborate with teams that value high-caliber design, sturdy engineering, and digital growth. 
    </p>
  </div>
</section>
</div>

<!-- ── Clients Grid ─────────────────────────────────────────────────────── -->
<section class="cl-grid-section" id="clients-section" aria-label="Brands that trust us">
  <div class="cl-grid-container">
    
    <div class="cl-grid-header">
      <span class="cl-grid-badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <polygon points="12 2 2 7 12 12 22 7 12 2"/>
          <polyline points="2 17 12 22 22 17"/>
          <polyline points="2 12 12 17 22 12"/>
        </svg>
        Client Roster
      </span>
      <h2>Brands we've shipped with</h2>
      <p>We work as an extension of our client teams, engineering experiences that solve real challenges.</p>
    </div>

    <div class="cl-logo-grid" id="clLogoGrid">
      <?php foreach ($clients as $c): ?>
        <?php
          $filename = basename($c['logo']);
          $img_style = '';
          $base_scale = 1.0;
          if ($filename === 'zee.webp') {
              // Scale up ZeeQue Preschool a bit to be larger than standard natural size
              $base_scale = 1.45;
          } elseif ($filename === 'sreen.webp') {
              $base_scale = 2.1;
          } elseif ($filename === 'guru.webp') {
              $base_scale = 2.0;
          } else {
              // Scale up standard logos visually
              $base_scale = 1.7;
          }
          $img_style = ' style="--base-scale: scale(' . $base_scale . '); transform: scale(' . $base_scale . ');"';
        ?>
        <div class="cl-logo-card" title="<?php echo htmlspecialchars($c['name']); ?>">
          <img src="<?php echo htmlspecialchars($c['logo']); ?>" alt="<?php echo htmlspecialchars($c['name']); ?>" loading="lazy"<?php echo $img_style; ?>>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ── Discuss Project CTA ───────────────────────────────────────────── -->
<section class="cs-cta-wrap">
  <div class="cs-cta">
    <div class="cs-cta__text">
      <h2>Your success could be our next case study.</h2>
      <p>
        Whether you need a website, a marketing strategy, or a complete brand transformation, we're here to turn your vision into real results.
      </p>
    </div>
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="cs-btn-primary">
      Contact Us
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M5 12h14M12 5l7 7-7 7"/>
      </svg>
    </a>
  </div>
</section>

<?php include 'footer.php'; ?>

<script>
(function () {
  /* ── Interactive hover kinetic glow ─────────────────────── */
  var cards = document.querySelectorAll('.cl-logo-card');
  cards.forEach(function (card) {
    card.addEventListener('mousemove', function (e) {
      var rect = card.getBoundingClientRect();
      var x = e.clientX - rect.left;
      var y = e.clientY - rect.top;
      card.style.setProperty('--mx', x + 'px');
      card.style.setProperty('--my', y + 'px');
    });
  });

  /* ── Scroll-reveal animation ───────────────────────────── */
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  cards.forEach(function (card, i) {
    // Stagger client cards loading on view
    card.style.transitionDelay = ((i % 4) * 0.08) + 's';
    observer.observe(card);
  });
})();
</script>

</body>
</html>
