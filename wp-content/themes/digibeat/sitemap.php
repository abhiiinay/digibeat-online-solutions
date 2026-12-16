<?php
/**
 * Template Name: Sitemap
 *
 * Digibeat Site Map Page – lists only real pages that exist on this site.
 */

$active_page = 'sitemap';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if (!current_theme_supports('title-tag')): ?>
  <title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : 'Site Map &#8212; Digibeat Online Solutions'; ?></title>
  <?php endif; ?>
  <meta name="description" content="A complete map of all pages on the Digibeat website – services, healthcare, industries, company pages and more.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">

  <?php wp_head(); ?>

  <style>
    :root {
      --sm-ink:    #0a0e1a;
      --sm-blue:   #2563eb;
      --sm-muted:  #64748b;
      --sm-border: #e2e8f0;
      --sm-max-w:  1440px;
    }

    *, *::before, *::after { box-sizing: border-box; }

    body.sitemap-body {
      background: #fff !important;
      color: var(--sm-ink);
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      margin: 0;
      padding: 0;
      -webkit-font-smoothing: antialiased;
    }

    .sm-wrap {
      max-width: var(--sm-max-w);
      margin: 0 auto;
      padding: 56px 32px 120px;
    }

    /* ── Hero Section (Privacy Policy Style) ───────────────── */
    .sm-hero {
      position: relative;
      background: radial-gradient(circle at 85% 15%, rgba(61, 90, 254, 0.12) 0%, transparent 50%),
                  radial-gradient(circle at 10% 90%, rgba(0, 200, 83, 0.07) 0%, transparent 40%),
                  linear-gradient(180deg, #070d24 0%, #0B1437 100%);
      color: #ffffff;
      padding: 72px 24px 60px;
      overflow: hidden;
    }

    .sm-hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
      background-size: 28px 28px;
      pointer-events: none;
      opacity: 0.6;
    }

    .sm-hero__inner {
      position: relative;
      z-index: 2;
      max-width: var(--sm-max-w);
      margin: 0 auto;
      padding: 0 8px;
    }

    .sm-hero__content {
      min-width: 0;
    }

    .sm-breadcrumbs {
      margin-top: 40px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 24px;
    }

    .sm-breadcrumbs a {
      color: rgba(255, 255, 255, 0.75);
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .sm-breadcrumbs a:hover {
      color: #ffffff;
    }

    .sm-breadcrumbs svg {
      width: 12px;
      height: 12px;
      stroke: currentColor;
      opacity: 0.5;
    }

    .sm-hero__badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.18);
      backdrop-filter: blur(10px);
      border-radius: 999px;
      padding: 6px 14px;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #7994ff;
      margin-bottom: 20px;
    }

    .sm-hero__badge svg {
      width: 14px;
      height: 14px;
      stroke: currentColor;
    }

    .sm-hero__title {
      font-family: 'Space Grotesk', 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      font-size: clamp(34px, 4.8vw, 56px);
      font-weight: 700;
      line-height: 1.15;
      letter-spacing: -0.025em;
      color: #ffffff;
      margin: 0 0 24px;
    }

    .sm-hero__meta {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 16px 28px;
      font-size: 13.5px;
      color: rgba(255, 255, 255, 0.85);
      padding-top: 14px;
      border-top: 1px solid rgba(255, 255, 255, 0.12);
    }

    .sm-hero__meta-item {
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .sm-hero__meta-item svg {
      width: 16px;
      height: 16px;
      stroke: #7994ff;
      flex-shrink: 0;
    }

    .sm-hero__meta-item strong {
      color: #ffffff;
    }

    @media (max-width: 768px) {
      .sm-hero {
        padding: 48px 20px 40px;
      }
      .sm-hero__meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
    }

    /* ── Section ─────────────────────────────────────── */
    .sm-section { margin-bottom: 56px; }

    .sm-category-heading {
      font-size: clamp(18px, 2vw, 22px);
      font-weight: 700;
      letter-spacing: -0.015em;
      margin: 0 0 24px;
    }

    .sm-category-link {
      color: var(--sm-ink);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      transition: color .18s;
    }
    .sm-category-link:hover { color: var(--sm-blue); }

    .sm-category-arrow { transition: transform .2s; }
    .sm-category-link:hover .sm-category-arrow { transform: translateX(4px); }

    /* ── 4-col grid ──────────────────────────────────── */
    .sm-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      column-gap: 36px;
      row-gap: 18px;
    }

    .sm-item-link {
      color: var(--sm-blue);
      font-size: 15.5px;
      line-height: 1.4;
      text-decoration: none;
      transition: color .15s;
    }
    .sm-item-link:hover {
      color: #1d4ed8;
      text-decoration: underline;
      text-underline-offset: 3px;
    }
    .sm-item-link:focus-visible {
      outline: 2px solid var(--sm-blue);
      outline-offset: 2px;
      border-radius: 2px;
    }

    hr.sm-divider {
      height: 1px;
      background: var(--sm-border);
      border: 0;
      margin: 48px 0;
    }

    /* ── Responsive ──────────────────────────────────── */
    @media (max-width: 1080px) {
      .sm-grid { grid-template-columns: repeat(3, minmax(0,1fr)); }
    }
    @media (max-width: 768px) {
      .sm-grid { grid-template-columns: repeat(2, minmax(0,1fr)); column-gap: 24px; }
      .sm-wrap { padding: 44px 20px 80px; }
    }
    @media (max-width: 480px) {
      .sm-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body <?php body_class('sitemap-body'); ?>>
<?php wp_body_open(); ?>
<?php include 'header.php'; ?>

<!-- ── Hero Banner (Privacy Policy Style) ─────────────────────── -->
<header class="sm-hero" role="banner">
  <div class="sm-hero__inner">
    <div class="sm-hero__content">
      <nav class="sm-breadcrumbs" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        <span>Site Map</span>
      </nav>

     

      <h1 class="sm-hero__title">Site Map</h1>

      <div class="sm-hero__meta">
        <div class="sm-hero__meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7"></rect>
            <rect x="14" y="3" width="7" height="7"></rect>
            <rect x="14" y="14" width="7" height="7"></rect>
            <rect x="3" y="14" width="7" height="7"></rect>
          </svg>
          <span>Directory Sections: <strong>Services, Healthcare, Industries, Company, Case Studies, Blogs, Legal</strong></span>
        </div>

        <div class="sm-hero__meta-item">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
          </svg>
          <span>Applies To: <strong>digibeat.in &amp; all associated pages</strong></span>
        </div>
      </div>
    </div>
  </div>
</header>

<main id="main-content" role="main">
  <div class="sm-wrap">

    <!-- ═══════════════════════════
         SERVICES (12 real pages)
         ═══════════════════════════ -->
    <section class="sm-section">
      <h2 class="sm-category-heading">
        <a href="<?php echo esc_url(home_url('/services/')); ?>" class="sm-category-link">
          Services <span class="sm-category-arrow" aria-hidden="true">&rarr;</span>
        </a>
      </h2>
      <div class="sm-grid">
        <div><a href="<?php echo esc_url(home_url('/services/website-development/')); ?>" class="sm-item-link">Website Development</a></div>
        <div><a href="<?php echo esc_url(home_url('/services/web-design/')); ?>" class="sm-item-link">Web Design</a></div>
        <div><a href="<?php echo esc_url(home_url('/services/custom-web-apps/')); ?>" class="sm-item-link">Custom Web Apps</a></div>
        <div><a href="<?php echo esc_url(home_url('/services/e-commerce/')); ?>" class="sm-item-link">E-commerce</a></div>
        <div><a href="<?php echo esc_url(home_url('/services/mobile-apps/')); ?>" class="sm-item-link">Mobile Apps</a></div>
        <div><a href="<?php echo esc_url(home_url('/services/seo/')); ?>" class="sm-item-link">SEO</a></div>
        <div><a href="<?php echo esc_url(home_url('/services/google-ads/')); ?>" class="sm-item-link">Google Ads</a></div>
        <div><a href="<?php echo esc_url(home_url('/services/social-media/')); ?>" class="sm-item-link">Social Media Marketing</a></div>
        <div><a href="<?php echo esc_url(home_url('/services/branding/')); ?>" class="sm-item-link">Branding &amp; Design</a></div>
        <div><a href="<?php echo esc_url(home_url('/services/website-maintenance/')); ?>" class="sm-item-link">Website Maintenance</a></div>
        <div><a href="<?php echo esc_url(home_url('/services/hosting-email/')); ?>" class="sm-item-link">Hosting &amp; Email</a></div>
      </div>
    </section>

    <hr class="sm-divider" aria-hidden="true">

    <!-- ═══════════════════════════
         HEALTHCARE (4 real pages)
         ═══════════════════════════ -->
    <section class="sm-section">
      <h2 class="sm-category-heading">
        <a href="<?php echo esc_url(home_url('/healthcare/hospitals/')); ?>" class="sm-category-link">
          Healthcare <span class="sm-category-arrow" aria-hidden="true">&rarr;</span>
        </a>
      </h2>
      <div class="sm-grid">
        <div><a href="<?php echo esc_url(home_url('/healthcare/hospitals/')); ?>" class="sm-item-link">Hospitals</a></div>
        <div><a href="<?php echo esc_url(home_url('/healthcare/clinics/')); ?>" class="sm-item-link">Clinics &amp; Doctors</a></div>
        <div><a href="<?php echo esc_url(home_url('/healthcare/ayurveda/')); ?>" class="sm-item-link">Ayurveda &amp; Homoeopathy</a></div>
      </div>
    </section>

    <hr class="sm-divider" aria-hidden="true">

    <!-- ═══════════════════════════
         INDUSTRIES (1 real page)
         ═══════════════════════════ -->
    <section class="sm-section">
      <h2 class="sm-category-heading">
        <a href="<?php echo esc_url(home_url('/industries/')); ?>" class="sm-category-link">
          Industries <span class="sm-category-arrow" aria-hidden="true">&rarr;</span>
        </a>
      </h2>
      
    </section>

    <hr class="sm-divider" aria-hidden="true">

    <!-- ═══════════════════════════
         COMPANY (11 real pages)
         ═══════════════════════════ -->
    <section class="sm-section">
      <h2 class="sm-category-heading">
        <a href="<?php echo esc_url(home_url('/about/')); ?>" class="sm-category-link">
          Company <span class="sm-category-arrow" aria-hidden="true">&rarr;</span>
        </a>
      </h2>
      <div class="sm-grid">
        <div><a href="<?php echo esc_url(home_url('/about/')); ?>" class="sm-item-link">About Us</a></div>
        <div><a href="<?php echo esc_url(home_url('/our-works/')); ?>" class="sm-item-link">Our Works</a></div>
        <div><a href="<?php echo esc_url(home_url('/case-studies/')); ?>" class="sm-item-link">Case Studies</a></div>
        <div><a href="<?php echo esc_url(home_url('/clients/')); ?>" class="sm-item-link">Clients</a></div>
        <div><a href="<?php echo esc_url(home_url('/testimonials/')); ?>" class="sm-item-link">Testimonials</a></div>
        <div><a href="<?php echo esc_url(home_url('/careers/')); ?>" class="sm-item-link">Careers</a></div>
        <div><a href="<?php echo esc_url(home_url('/blogs/')); ?>" class="sm-item-link">Blogs</a></div>
        <div><a href="<?php echo esc_url(home_url('/package/')); ?>" class="sm-item-link">Packages</a></div>
        <div><a href="<?php echo esc_url(home_url('/contact/')); ?>" class="sm-item-link">Contact Us</a></div>
        <div><a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="sm-item-link">Website Health Check</a></div>
      </div>
    </section>

    <hr class="sm-divider" aria-hidden="true">

    <!-- ═══════════════════════════
         CASE STUDIES (Automatically Loaded)
         ═══════════════════════════ -->
    <?php
    $cs_items = [];
    $cs_query = new WP_Query([
        'post_type'      => 'case_study',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ]);
    if ($cs_query->have_posts()) {
        while ($cs_query->have_posts()) {
            $cs_query->the_post();
            $slug = get_post_field('post_name', get_the_ID());
            $cs_items[$slug] = [
                'title' => get_the_title(),
                'url'   => get_permalink(),
            ];
        }
        wp_reset_postdata();
    } else {
        // Fallback to static case study files only if database has none
        $cs_dir = get_template_directory() . '/case-studies';
        if (is_dir($cs_dir)) {
            $cs_files = glob($cs_dir . '/*.php');
            if (!empty($cs_files)) {
                $cs_titles = [
                    'baby-memorial-hospital' => 'Baby Memorial Hospital',
                    'snims-hospital'         => 'SNIMS Hospital',
                    'elite-mission-hospital' => 'Elite Mission Hospital',
                    'rcfi'                   => 'Relief and Charitable Foundation of India (RCFI)',
                ];
                foreach ($cs_files as $cs_file) {
                    $slug = basename($cs_file, '.php');
                    if ($slug === 'index') continue;
                    $cs_items[$slug] = [
                        'title' => isset($cs_titles[$slug]) ? $cs_titles[$slug] : ucfirst(str_replace('-', ' ', $slug)),
                        'url'   => home_url('/case-studies/' . $slug . '/'),
                    ];
                }
            }
        }
    }
    ?>
    <?php if (!empty($cs_items)): ?>
    <section class="sm-section">
      <h2 class="sm-category-heading">
        <a href="<?php echo esc_url(home_url('/case-studies/')); ?>" class="sm-category-link">
          Case Studies <span class="sm-category-arrow" aria-hidden="true">&rarr;</span>
        </a>
      </h2>
      <div class="sm-grid">
        <?php foreach ($cs_items as $item): ?>
          <div><a href="<?php echo esc_url($item['url']); ?>" class="sm-item-link"><?php echo esc_html($item['title']); ?></a></div>
        <?php endforeach; ?>
      </div>
    </section>

    <hr class="sm-divider" aria-hidden="true">
    <?php endif; ?>

    <!-- ═══════════════════════════
         BLOGS (Automatically Loaded)
         ═══════════════════════════ -->
    <?php
    $blog_items = [];
    $b_query = new WP_Query([
        'post_type'      => 'blog',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);
    if ($b_query->have_posts()) {
        while ($b_query->have_posts()) {
            $b_query->the_post();
            $slug = get_post_field('post_name', get_the_ID());
            $blog_items[$slug] = [
                'title' => get_the_title(),
                'url'   => get_permalink(),
            ];
        }
        wp_reset_postdata();
    } else {
        // Fallback to static blog data only if database is empty
        $b_data_file = get_template_directory() . '/blog-data.php';
        if (file_exists($b_data_file)) {
            require_once $b_data_file;
            if (!empty($blogs) && is_array($blogs)) {
                foreach ($blogs as $k => $b) {
                    $b_id = !empty($b['id']) ? $b['id'] : $k;
                    $blog_items[$b_id] = [
                        'title' => !empty($b['title']) ? $b['title'] : ucfirst(str_replace('-', ' ', $b_id)),
                        'url'   => home_url('/blog/' . $b_id . '/'),
                    ];
                }
            }
        }
    }
    ?>
    <?php if (!empty($blog_items)): ?>
    <section class="sm-section">
      <h2 class="sm-category-heading">
        <a href="<?php echo esc_url(home_url('/blogs/')); ?>" class="sm-category-link">
          Blogs <span class="sm-category-arrow" aria-hidden="true">&rarr;</span>
        </a>
      </h2>
      <div class="sm-grid">
        <?php foreach ($blog_items as $item): ?>
          <div><a href="<?php echo esc_url($item['url']); ?>" class="sm-item-link"><?php echo esc_html($item['title']); ?></a></div>
        <?php endforeach; ?>
      </div>
    </section>

    <hr class="sm-divider" aria-hidden="true">
    <?php endif; ?>

    <!-- ═══════════════════════════
         LEGAL
         ═══════════════════════════ -->
    <section class="sm-section">
      <h2 class="sm-category-heading">Legal</h2>
      <div class="sm-grid">
        <div><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" class="sm-item-link">Privacy Policy</a></div>
        <div><a href="<?php echo esc_url(home_url('/terms-and-conditions/')); ?>" class="sm-item-link">Terms and Conditions</a></div>
        <div><a href="<?php echo esc_url(home_url('/sitemap/')); ?>" class="sm-item-link">Site Map</a></div>
      </div>
    </section>

  </div>
</main>

<?php include 'footer.php'; ?>
