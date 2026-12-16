<?php
global $pageTitle;
$pageTitle = "Insights & Blogs – Digibeat Online Solutions";
$active_page = 'blogs';

// Query WordPress blog CPT posts
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$args = array(
    'post_type'      => 'blog',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'paged'          => $paged,
);
$blog_query = new WP_Query($args);
$posts_list = array();

if ($blog_query->have_posts()) {
    while ($blog_query->have_posts()) {
        $blog_query->the_post();
        $pid = get_the_ID();
        $slug = get_post_field('post_name', $pid);
        
        // Get card image URL
        $card_img = get_field('card_image', $pid);
        $card_img_url = '';
        if (is_array($card_img)) {
            $card_img_url = $card_img['url'];
        } elseif (is_numeric($card_img)) {
            $card_img_url = wp_get_attachment_image_url($card_img, 'large');
        } else {
            $card_img_url = $card_img; // String URL or empty
        }
        
        $posts_list[$slug] = array(
            'id'        => $slug,
            'category'  => get_field('blog_category', $pid) ?: 'Blog',
            'read_time' => get_field('read_time', $pid) ?: '5 mins read',
            'date'      => get_the_date('F j, Y', $pid),
            'title'     => get_the_title($pid),
            'image'     => $card_img_url ?: (get_the_post_thumbnail_url($pid, 'large') ?: (get_template_directory_uri() . '/assets/images/blog-laptop-code.webp')),
            'summary'   => get_field('card_excerpt', $pid) ?: (get_field('blog_summary', $pid) ?: get_the_excerpt($pid)),
            'permalink' => get_permalink($pid),
        );
    }
    wp_reset_postdata();
} else {
    // Fallback to static blog data if database is empty
    if (file_exists(get_template_directory() . '/blog-data.php')) {
        require_once 'blog-data.php';
        foreach ($blogs as $key => $b) {
            $blogs[$key]['permalink'] = home_url('/blog/' . $key);
        }
        $posts_list = $blogs;
    }
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if (!current_theme_supports('title-tag')): ?>
  <title><?php echo !empty($pageTitle) ? htmlspecialchars($pageTitle) : (function_exists('wp_get_document_title') ? wp_get_document_title() : 'Insights & Blogs – Digibeat Online Solutions'); ?></title>
  <?php endif; ?>
  <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">

<style>
  /* ── Root tokens ─────────────────────────────────────────── */
  :root {
    --bg-white: #ffffff;
    --ts-navy: #0B1437;
    --ts-blue-1: #2563EB;
    --ts-blue-2: #4F46FF;
    --ts-badge-bg: #EEF4FF;
    --ts-body: #667085;
    --ts-border: rgba(11, 20, 55, 0.08);
    --ts-display: 'Inter', sans-serif;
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
  .bl-hero {
    height: 300px;
    min-height: 300px;
    background-image:
      linear-gradient(rgba(0,0,0,0.42), rgba(0,0,0,0.58)),
      url('<?php echo get_template_directory_uri(); ?>/assets/services/testimonials-hero.webp');
    background-size: cover;
    background-position: center top;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    padding: 0 80px;
    position: relative;
  }
  @media (max-width: 767.98px) {
    .bl-hero { height: 240px; min-height: 240px; padding: 0 24px; }
  }
  .bl-hero__content { max-width: 700px; }
  .bl-hero__eyebrow {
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
  .bl-hero__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.bl-hero__eyebrow svg {
  width: 14px;
  height: 14px;
  min-width: 14px;
  flex-shrink: 0;
  display: block;
  stroke: #ffffff;
  color: #ffffff;
}

.bl-hero__title {
  max-width: none;
  font-size: clamp(26px, 3.2vw, 46px);
  font-weight: 500;
  line-height: 1.15;
  color: #ffffff;
  letter-spacing: -0.03em;
}

@media (min-width: 992px) {
  .bl-hero__title {
    white-space: nowrap;
  }
}

  /* ── Breadcrumbs ────────────────────────────────────────── */
  .bl-crumbs-bar {
    background: #ffffff;
    border-bottom: 1px solid rgba(11,20,55,0.06);
    padding: 16px 80px;
  }
  @media (max-width: 767.98px) {
    .bl-crumbs-bar { padding: 14px 24px; }
  }
  .bl-crumbs {
    max-width: 1320px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13.5px;
    font-weight: 500;
  }
  .bl-crumbs a {
    color: var(--ts-body);
    text-decoration: none;
    transition: color 0.15s;
  }
  .bl-crumbs a:hover { color: var(--ts-blue-2); }
  .bl-crumbs svg { color: rgba(11,20,55,0.3); }
  .bl-crumbs span { color: var(--ts-navy); font-weight: 500; }

  /* ── Intro block ─────────────────────────────────────────── */
  .bl-intro-wrap {
    background: #ffffff;
    border-bottom: 1px solid rgba(11,20,55,0.06);
  }
  .bl-intro {
    max-width: 1320px;
    margin: 0 auto;
    padding: 72px 24px 56px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 64px;
    align-items: center;
  }
  @media (max-width: 991.98px) {
    .bl-intro { grid-template-columns: 1fr; gap: 24px; padding: 48px 24px 40px; }
  }
  .bl-intro__left { max-width: 480px; }
  .bl-intro__eyebrow {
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
  .bl-intro__eyebrow svg { width: 13px; height: 13px; }
  .bl-intro__heading {
    font-size: clamp(32px, 4vw, 52px);
    font-weight: 700;
    line-height: 1.1;
    letter-spacing: -0.02em;
    color: var(--ts-navy);
  }
  .bl-intro__heading em {
    font-style: normal;
    background: linear-gradient(120deg, var(--ts-blue-1) 0%, var(--ts-blue-2) 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .bl-intro__text {
    font-size: 17px;
    line-height: 1.85;
    color: var(--ts-body);
  }

  /* ── Blogs Grid Section ─────────────────────────────── */
  .bl-grid-section {
    background: #ffffff;
    padding: 80px 0 120px;
    width: 100%;
  }
  .bl-grid-container {
    width: 100%;
    max-width: 1320px;
    margin: 0 auto;
    padding: 0 40px;
    box-sizing: border-box;
  }
  @media (max-width: 767.98px) {
    .bl-grid-container { padding: 0 24px; }
    .bl-grid-section { padding: 50px 0 80px; }
  }

  .bl-logo-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 48px 32px;
  }

  .bl-card {
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: inherit;
    cursor: pointer;
    
    /* Scroll Reveal Initial State */
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s var(--ts-ease), transform 0.6s var(--ts-ease);
  }
  .bl-card.visible {
    opacity: 1;
    transform: translateY(0);
  }

  .bl-card__img-frame {
    width: 100%;
    aspect-ratio: 16 / 10;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 20px;
    background: #f7f8fc;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
  }
  .bl-card__img-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s var(--ts-ease);
  }
  .bl-card:hover .bl-card__img-frame img {
    transform: scale(1.05);
  }

  .bl-card__meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13.5px;
    color: var(--ts-body);
    font-weight: 500;
    margin-bottom: 12px;
    font-family: 'Poppins', sans-serif;
  }
  .bl-card__meta-type {
    font-weight: 600;
  }

  .bl-card__title {
    font-size: 20px;
    font-weight: 700;
    line-height: 1.35;
    color: var(--ts-navy);
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color 0.2s;
  }
  .bl-card:hover .bl-card__title {
    color: var(--ts-blue-2);
  }

  @media (max-width: 980px) {
    .bl-logo-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 40px 24px;
    }
  }
  @media (max-width: 640px) {
    .bl-logo-grid {
      grid-template-columns: 1fr;
      gap: 36px;
    }
  }

  /* ── Contact CTA ─────────────────────────────────────────── */
  .bl-cta-wrap {
    background: #ffffff;
    padding: 0 40px 100px;
  }
  @media (max-width: 767.98px) {
    .bl-cta-wrap { padding: 0 24px 80px; }
  }
  .bl-cta {
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    max-width: 1320px;
    margin: 0 auto;
    padding: 72px 56px;
    background: #0e0e16;
    border: 1px solid #22222f;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    flex-wrap: wrap;
    box-shadow: 0 24px 48px rgba(11,20,55,0.08);
  }
  .bl-cta::before {
    content: "";
    position: absolute;
    top: -60px; right: -60px;
    width: 420px; height: 420px;
    background: radial-gradient(circle, rgba(79,70,255,0.28) 0%, transparent 70%);
    pointer-events: none;
  }
  .bl-cta::after {
    content: "";
    position: absolute;
    bottom: -80px; left: 10%;
    width: 280px; height: 280px;
    background: radial-gradient(circle, rgba(37,99,235,0.18) 0%, transparent 70%);
    pointer-events: none;
  }
  .bl-cta__text {
    position: relative;
    z-index: 1;
    max-width: 540px;
  }
  .bl-cta__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.5);
    margin-bottom: 18px;
  }
  .bl-cta__eyebrow svg { width: 13px; height: 13px; stroke: rgba(255,255,255,0.5); }
  .bl-cta h2 {
    font-size: clamp(24px, 3.2vw, 36px);
    font-weight: 800;
    letter-spacing: -0.025em;
    color: #ffffff;
    margin: 0 0 14px;
    line-height: 1.15;
    font-family: 'Inter', sans-serif !important;
  }
  .bl-cta p {
    color: rgba(255,255,255,0.55);
    font-size: 16px;
    line-height: 1.7;
    margin: 0;
  }
  .bl-cta__actions {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    gap: 12px;
    align-items: flex-start;
    flex-shrink: 0;
  }
  .bl-cta__btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 34px;
    border-radius: 999px;
    background: var(--ts-blue-2);
    color: #ffffff !important;
    font-family: 'Inter', sans-serif;
    font-weight: 700;
    font-size: 15px;
    text-decoration: none;
    white-space: nowrap;
    transition: background 0.18s, transform 0.18s, box-shadow 0.18s;
    box-shadow: 0 8px 24px rgba(79,70,255,0.35);
  }
  .bl-cta__btn-primary:hover {
    background: #3c34e0;
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(79,70,255,0.45);
  }
  .bl-cta__btn-primary svg { width: 16px; height: 16px; stroke: #fff; flex-shrink: 0; transition: transform 0.18s; }
  .bl-cta__btn-primary:hover svg { transform: translateX(3px); }
  .bl-cta__note {
    font-size: 12.5px;
    color: rgba(255,255,255,0.35);
    padding-left: 4px;
  }
  @media (max-width: 767.98px) {
    .bl-cta { padding: 44px 28px; gap: 28px; }
    .bl-cta__actions { width: 100%; }
    .bl-cta__btn-primary { width: 100%; justify-content: center; }
  }
</style>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php include 'header.php'; ?>

<!-- ── Hero ──────────────────────────────────────────────────────────── -->
<section class="bl-hero" aria-label="Blogs hero">
  <div class="bl-hero__content">
    <div class="bl-hero__eyebrow">
  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
  </svg>
  <span>Insights</span>
</div>
<h1 class="bl-hero__title">Hospital & Clinic Website Guides</h1>
</section>

<!-- ── Breadcrumbs ────────────────────────────────────────────────────── -->
<div class="bl-crumbs-bar">
  <nav class="bl-crumbs" aria-label="Breadcrumb">
    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
    <span>Blogs</span>
  </nav>
</div>

<!-- ── Intro ─────────────────────────────────────────────────────────── -->
<div class="bl-intro-wrap">
<section class="bl-intro" aria-label="About our content">
  <div class="bl-intro__left">
    <div class="bl-intro__eyebrow">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
      </svg>
      Stay Informed
    </div>
    <h2 class="bl-intro__heading">Expert opinions,<br><em>industry news.</em></h2>
  </div>
  <div class="bl-intro__right">
    <p class="bl-intro__text">
      Practical guides for hospitals, clinics and Ayurveda centres in Kerala and the Gulf: how to plan a hospital website, get found on Google, take appointment requests online and keep doctor profiles up to date. Written by the Digibeat team in Kozhikode, from the websites we build and look after.
    </p>
  </div>
</section>
</div>

<!-- ── Blogs Grid ─────────────────────────────────────────────────────── -->
<section class="bl-grid-section" id="blogs-section" aria-label="Blogs listing">
  <div class="bl-grid-container">

    <div class="bl-logo-grid" id="blGrid">
      <?php foreach ($posts_list as $id => $post): ?>
        <a href="<?php echo esc_url($post['permalink']); ?>" class="bl-card">
          <div class="bl-card__img-frame">
            <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" loading="lazy">
          </div>
          <div class="bl-card__meta">
            <span class="bl-card__meta-type"><?php echo htmlspecialchars($post['category']); ?> &middot; <?php echo htmlspecialchars($post['read_time']); ?></span>
            <span><?php echo htmlspecialchars($post['date']); ?></span>
          </div>
          <h3 class="bl-card__title"><?php echo htmlspecialchars($post['title']); ?></h3>
        </a>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ── Contact Us CTA ────────────────────────────────────────────────── -->
<section class="bl-cta-wrap" aria-label="Contact Us">
  <div class="bl-cta">
    <div class="bl-cta__text">
      <div class="bl-cta__eyebrow">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
        </svg>
        Work with us
      </div>
      <h2>Ready to turn ideas<br>into real results?</h2>
      <p>Whether you need a website, a marketing strategy, or a complete brand transformation — we're here to make it happen.</p>
    </div>
    <div class="bl-cta__actions">
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="bl-cta__btn-primary">
        Contact Us
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
      </a>
    </div>
  </div>
</section>

<script>
(function () {
  /* ── Scroll-reveal animation ───────────────────────────── */
  var cards = document.querySelectorAll('.bl-card');
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  cards.forEach(function (card, i) {
    // Stagger loading animation
    card.style.transitionDelay = ((i % 3) * 0.08) + 's';
    observer.observe(card);
  });
})();
</script>

<?php include 'footer.php'; ?>
