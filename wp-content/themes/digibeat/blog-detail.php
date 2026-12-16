<?php
$active_page = 'blogs';
$is_wp_post = false;
$post_title = '';
$post_content = '';
$post_category = '';
$post_read_time = '';
$post_date = '';
$post_image = '';
$post_summary = '';
$post_author = '';
$post_author_role = '';
$toc_items = array();
$related_posts = array();

// 1. Check if we are viewing a singular WP blog CPT post
if (is_singular('blog')) {
    global $post;
    if (isset($post)) {
        $is_wp_post = true;
        $wp_id = $post->ID;
        
        $post_title = get_the_title($wp_id);
        
        // Retrieve individual content fields
        $opening_paragraph = get_field('opening_paragraph', $wp_id);
        $paragraphs_after_main_image = get_field('paragraphs_after_main_image', $wp_id);
        
        // If ACF Paragraphs After Main Image is empty, try to get from the main body content
        $raw_content = $paragraphs_after_main_image;
        if (empty($raw_content)) {
            $raw_content = get_the_content(null, false, $wp_id);
        }
        // Apply filters to expand blocks and shortcodes
        $raw_content = apply_filters('the_content', $raw_content);
        
        // Auto-generate Table of Contents from headings
        $toc_data = digibeat_get_toc_from_html($raw_content);
        $toc_items = $toc_data['toc'];
        $post_content = $toc_data['html'];
        
        $post_category = get_field('blog_category', $wp_id) ?: 'Blog';
        $post_read_time = get_field('read_time', $wp_id) ?: '5 mins read';
        $post_date = get_the_date('F j, Y', $wp_id);
        
        // Banner Image
        $page_banner_image_url = get_field('page_banner_image', $wp_id);
        
        // Main Image (displayed under opening paragraph)
        $main_img = get_field('main_content_image', $wp_id);
        $main_img_url = '';
        if (is_array($main_img)) {
            $main_img_url = $main_img['url'];
        } elseif (is_numeric($main_img)) {
            $main_img_url = wp_get_attachment_image_url($main_img, 'large');
        } else {
            $main_img_url = $main_img; // string URL
        }
        $post_image = $main_img_url ?: (get_the_post_thumbnail_url($wp_id, 'large') ?: (get_template_directory_uri() . '/assets/images/blog-laptop-code.webp'));
        
        $post_summary = get_field('card_excerpt', $wp_id) ?: (get_the_excerpt($wp_id));
        $post_author = get_field('blog_author', $wp_id) ?: 'Author';
        $post_author_role = get_field('blog_author_role', $wp_id) ?: 'Contributor';
    }
} else {
    // 2. Fallback check for URL query parameter / slug (compatibility/static mockup)
    $blog_id = isset($_GET['id']) ? trim($_GET['id']) : '';
    if (empty($blog_id)) {
        global $post;
        if (isset($post) && !empty($post->post_name)) {
            $blog_id = $post->post_name;
        }
    }
    
    if (file_exists(get_template_directory() . '/blog-data.php')) {
        require_once 'blog-data.php';
        if ($blog_id && isset($blogs[$blog_id])) {
            $static_post = $blogs[$blog_id];
            $post_title = $static_post['title'];
            $post_content = $static_post['content'];
            $post_category = $static_post['category'];
            $post_read_time = $static_post['read_time'];
            $post_date = $static_post['date'];
            $post_image = $static_post['image'];
            $post_summary = $static_post['summary'];
            $post_author = $static_post['author'];
            $post_author_role = $static_post['author_role'];
            $toc_items = $static_post['toc'];
            $opening_paragraph = '';
            $page_banner_image_url = '';
        }
    }
}

// 3. Retrieve Related Posts dynamically
if ($is_wp_post && isset($wp_id)) {
    $related_args = array(
        'post_type'      => 'blog',
        'posts_per_page' => 3,
        'post__not_in'   => array($wp_id),
        'post_status'    => 'publish',
        'orderby'        => 'rand'
    );
    $related_query = new WP_Query($related_args);
    if ($related_query->have_posts()) {
        while ($related_query->have_posts()) {
            $related_query->the_post();
            $r_id = get_the_ID();
            $r_slug = get_post_field('post_name', $r_id);
            
            // Get card image URL from ACF field
            $r_card_img = get_field('card_image', $r_id);
            $r_card_img_url = '';
            if (is_array($r_card_img)) {
                $r_card_img_url = $r_card_img['url'];
            } elseif (is_numeric($r_card_img)) {
                $r_card_img_url = wp_get_attachment_image_url($r_card_img, 'large');
            } else {
                $r_card_img_url = $r_card_img; // String URL or empty
            }

            $related_posts[$r_slug] = array(
                'title'     => get_the_title($r_id),
                'permalink' => get_permalink($r_id),
                'category'  => get_field('blog_category', $r_id) ?: 'Blog',
                'read_time' => get_field('read_time', $r_id) ?: '5 mins read',
                'date'      => get_the_date('F j, Y', $r_id),
                'image'     => $r_card_img_url ?: (get_the_post_thumbnail_url($r_id, 'large') ?: (get_template_directory_uri() . '/assets/images/blog-laptop-code.webp')),
            );
        }
        wp_reset_postdata();
    }
}

// Fallback to static related posts if database query is empty or we are on static fallback
if (empty($related_posts)) {
    if (file_exists(get_template_directory() . '/blog-data.php')) {
        require_once 'blog-data.php';
        $current_slug = $is_wp_post && isset($post) ? get_post_field('post_name', $post->ID) : ($blog_id ?? '');
        $static_related = array_filter($blogs, function($key) use ($current_slug) {
            return $key !== $current_slug;
        }, ARRAY_FILTER_USE_KEY);
        
        foreach ($static_related as $key => $b) {
            $related_posts[$key] = array(
                'title'     => $b['title'],
                'permalink' => home_url('/blogs/' . $key),
                'category'  => $b['category'],
                'read_time' => $b['read_time'],
                'date'      => $b['date'],
                'image'     => $b['image'],
            );
        }
    }
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if (!current_theme_supports('title-tag')): ?>
  <title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : (!empty($post_title) ? htmlspecialchars($post_title) . ' – Digibeat' : 'Article Not Found – Digibeat'); ?></title>
  <?php endif; ?>

  <style>
    /* ── Root tokens ─────────────────────────────────────────── */
    :root {
      --bd-bg: #ffffff;
      --bd-navy: #0B1437;
      --bd-blue-1: #2563EB;
      --bd-blue-2: #4F46FF;
      --bd-badge-bg: #EEF4FF;
      --bd-body: #4A5568;
      --bd-border: rgba(11, 20, 55, 0.08);
      --bd-ease: cubic-bezier(.16,.84,.44,1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background: #ffffff !important;
      color: var(--bd-navy);
      font-family: 'Hellix', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }
    h1, h2, h3, h4, h5, h6 {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
      color: var(--bd-navy);
    }

    /* ── Breadcrumbs ────────────────────────────────────────── */
    .bd-crumbs-bar {
      background: #ffffff !important;
      border-bottom: 1px solid rgba(11,20,55,0.06);
      padding: 16px 0;
    }
    .bd-crumbs {
      max-width: 1440px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13.5px;
      font-weight: 500;
      padding: 0 32px;
    }
    .bd-crumbs a {
      color: #667085;
      text-decoration: none;
      transition: color 0.15s;
    }
    .bd-crumbs a:hover { color: var(--bd-blue-2); }
    .bd-crumbs svg { color: rgba(11,20,55,0.3); }
    .bd-crumbs span {
      color: var(--bd-navy);
      font-weight: 500;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 250px;
    }

    /* ── Article Layout ───────────────────────────────────────── */
    .bd-container {
      max-width: 1440px;
      margin: 0 auto;
      padding: 60px 32px 100px;
    }
    @media (max-width: 767.98px) {
      .bd-container { padding: 40px 18px 70px; }
    }

    .bd-meta-top {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 24px;
      font-size: 14px;
      font-weight: 600;
    }
    .bd-badge {
      background: var(--bd-badge-bg);
      color: var(--bd-blue-2);
      padding: 4px 12px;
      border-radius: 999px;
      text-transform: uppercase;
      font-size: 12px;
      letter-spacing: 0.05em;
    }
    .bd-readtime {
      color: #667085;
    }

    .bd-title {
      font-size: clamp(28px, 4.5vw, 48px);
      font-weight: 700;
      line-height: 1.15;
      letter-spacing: -0.02em;
      margin-bottom: 30px;
      color: var(--bd-navy);
    }

    /* Author Bar */
    .bd-author-bar {
      display: flex;
      align-items: center;
      gap: 16px;
      border-top: 1px solid var(--bd-border);
      border-bottom: 1px solid var(--bd-border);
      padding: 20px 0;
      margin-bottom: 40px;
    }
    .bd-author-avatar {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: #f0f2f5;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      color: var(--bd-blue-2);
      border: 1px solid var(--bd-border);
    }
    .bd-author-info h4 {
      font-size: 15.5px;
      font-weight: 700;
      margin-bottom: 2px;
    }
    .bd-author-info p {
      font-size: 13.5px;
      color: #667085;
    }
    .bd-date {
      margin-left: auto;
      font-size: 14px;
      color: #667085;
      font-weight: 500;
    }
    @media (max-width: 640px) {
      .bd-author-bar { flex-wrap: wrap; gap: 12px; }
      .bd-date { margin-left: 0; width: 100%; margin-top: 4px; }
    }

    /* Wide Banner Image */
    .bd-banner {
      width: 100%;
      max-width: 1160px;
      margin-left: auto;
      margin-right: auto;
      aspect-ratio: 16 / 9;
      border-radius: 20px;
      overflow: hidden;
      margin-bottom: 50px;
      box-shadow: 0 10px 30px rgba(11,20,55,0.05);
    }
    .bd-banner img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* Content Body Typography */
    .bd-content {
      font-size: 17.5px;
      line-height: 1.85;
      color: var(--bd-body);
    }
    .bd-content p {
      margin-bottom: 28px;
    }
    .bd-content p.lede {
      font-size: 21px;
      line-height: 1.7;
      color: var(--bd-navy);
      font-weight: 500;
      margin-bottom: 32px;
    }
    .bd-content h3 {
      font-size: 24px;
      font-weight: 700;
      margin: 48px 0 18px;
      color: var(--bd-navy);
    }
    .bd-content blockquote {
      border-left: 4px solid var(--bd-blue-2);
      padding: 8px 0 8px 24px;
      margin: 36px 0;
      font-style: italic;
      color: var(--bd-navy);
      font-size: 20px;
      line-height: 1.6;
    }

    /* Back CTA Button */
    .bd-footer-nav {
      margin-top: 60px;
      padding-top: 40px;
      border-top: 1px solid var(--bd-border);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .bd-back-btn {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      color: var(--bd-navy);
      font-weight: 700;
      font-size: 15px;
      transition: color 0.2s;
    }
    .bd-back-btn:hover {
      color: var(--bd-blue-2);
    }
    .bd-back-btn svg {
      width: 16px;
      height: 16px;
      transition: transform 0.2s;
    }
    .bd-back-btn:hover svg {
      transform: translateX(-4px);
    }

    /* ── 3-Column Layout ──────────────────────────────────────── */
    .bd-main-layout {
      display: grid;
      grid-template-columns: 240px 1fr 280px;
      gap: 0;
      align-items: start;
      margin-top: 40px;
    }
    
    @media (max-width: 1024px) {
      .bd-main-layout {
        grid-template-columns: 1fr;
        gap: 40px;
      }
    }

    /* Left Column: TOC */
    .bd-toc-column {
      align-self: stretch;
      padding-right: 40px;
      border-right: 1px solid var(--bd-border);
    }
    .bd-toc-inner {
      position: sticky;
      top: 100px;
    }
    /* Center Column: Content */
    .bd-content-column {
      padding: 0 48px;
    }
    .bd-toc-title {
      font-size: 14.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--bd-navy);
      margin-bottom: 20px;
      font-family: 'Inter', sans-serif !important;
    }
    .bd-toc-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }
    .bd-toc-list a {
      color: #667085;
      text-decoration: none;
      font-size: 14px;
      line-height: 1.45;
      font-weight: 500;
      transition: color 0.2s;
    }
    .bd-toc-list a:hover {
      color: var(--bd-blue-2);
    }
    /* Active / highlighted TOC link */
    .bd-toc-list a.toc-active {
      color: var(--bd-blue-2);
      font-weight: 700;
      padding-left: 10px;
      border-left: 2px solid var(--bd-blue-2);
      transition: color 0.2s, padding-left 0.2s, border-color 0.2s;
    }
    @media (max-width: 1024px) {
      .bd-toc-column {
        padding-right: 0;
        border-right: none;
        padding-bottom: 0;
        position: sticky;
        top: 72px;
        z-index: 100;
        background: #fff;
      }
      .bd-content-column {
        padding: 0;
      }
      .bd-toc-inner {
        position: static;
        border: 1px solid var(--bd-border);
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 2px 12px rgba(11,20,55,0.06);
      }
      /* Toggle header row */
      .bd-toc-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        cursor: pointer;
        user-select: none;
        background: #fff;
        border-radius: 10px;
      }
      .bd-toc-inner.is-open .bd-toc-toggle {
        border-radius: 10px 10px 0 0;
      }
      .bd-toc-title {
        margin-bottom: 0;
        font-size: 15px;
      }
      .bd-toc-icon {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1.5px solid var(--bd-border);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background 0.2s, border-color 0.2s;
      }
      .bd-toc-icon svg {
        width: 14px;
        height: 14px;
        stroke: var(--bd-navy);
        transition: transform 0.3s;
      }
      .bd-toc-inner.is-open .bd-toc-icon {
        background: var(--bd-blue-2);
        border-color: var(--bd-blue-2);
      }
      .bd-toc-inner.is-open .bd-toc-icon svg {
        stroke: #fff;
        transform: rotate(45deg);
      }
      /* Collapsible body */
      .bd-toc-body {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s ease;
        background: #fafafa;
      }
      .bd-toc-inner.is-open .bd-toc-body {
        max-height: 600px;
        padding: 16px 20px 20px;
        border-top: 1px solid var(--bd-border);
      }
      /* Push scroll target below the sticky navbar + sticky TOC */
      .bd-content-column [id] {
        scroll-margin-top: 145px;
      }
    }
    /* Desktop: keep the icon hidden */
    @media (min-width: 1025px) {
      .bd-toc-toggle { cursor: default; }
      .bd-toc-icon { display: none; }
      .bd-toc-body { display: contents; }
    }

    /* Right Column: You May Also Like */
    .bd-sidebar-column {
      align-self: stretch;
      padding-left: 40px;
      border-left: 1px solid var(--bd-border);
    }
    .bd-sidebar-inner {
      position: sticky;
      top: 100px;
    }
    .bd-sidebar-title {
      font-size: 24px;
      font-weight: 700;
      color: var(--bd-blue-2);
      margin-bottom: 30px;
      font-family: 'Inter', sans-serif !important;
      letter-spacing: -0.02em;
    }
    .bd-sidebar-list {
      list-style: none;
      display: flex;
      flex-direction: column;
    }
    .bd-sidebar-list li {
      display: flex;
      gap: 16px;
      padding: 16px 0;
      border-top: 1px solid var(--bd-blue-2);
      align-items: flex-start;
    }
    .bd-sidebar-list li:last-child {
      border-bottom: 1px solid rgba(79,70,255,0.22);
    }
    .bd-sidebar-num {
      font-family: 'Inter', sans-serif;
      font-size: 16px;
      font-weight: 700;
      color: var(--bd-blue-2);
      width: 16px;
      flex-shrink: 0;
      line-height: 1.3;
    }
    .bd-sidebar-info {
      flex: 1;
    }
    .bd-sidebar-link {
      font-family: 'Inter', sans-serif;
      font-size: 13.5px;
      font-weight: 700;
      line-height: 1.45;
      color: var(--bd-navy);
      text-decoration: none;
      transition: color 0.15s;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .bd-sidebar-link:hover {
      color: var(--bd-blue-2);
    }
    @media (max-width: 1024px) {
      .bd-sidebar-column {
        padding-left: 0;
        border-left: none;
        border-top: 1px solid var(--bd-border);
        padding-top: 32px;
        margin-top: 16px;
      }
      .bd-sidebar-inner {
        position: static;
      }
    }

    /* ── 404 block ───────────────────────────────────────────── */
    .bd-notfound {
      text-align: center;
      padding: 100px 24px;
      max-width: 500px;
      margin: 0 auto;
    }
    .bd-notfound h1 {
      font-size: 80px;
      font-weight: 800;
      color: var(--bd-blue-2);
      margin-bottom: 20px;
    }
    .bd-notfound p {
      font-size: 18px;
      color: #667085;
      margin-bottom: 36px;
      line-height: 1.6;
    }
    .bd-notfound-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 14px 32px;
      background: var(--bd-blue-2);
      color: #ffffff !important;
      font-weight: 700;
      font-size: 15px;
      text-decoration: none;
      border-radius: 999px;
      box-shadow: 0 10px 20px rgba(79,70,255,0.15);
      transition: background 0.2s, transform 0.2s;
    }
    .bd-notfound-btn:hover {
      background: #3c34e0;
      transform: translateY(-1px);
    }

    /* ── Related Blogs Slider ─────────────────────────────────── */
    .bl-related-section {
      background: #ffffff !important;
      padding: 80px 0 100px;
      border-top: 1px solid var(--bd-border);
    }
    .bl-related-container {
      max-width: 1240px;
      margin: 0 auto;
      padding: 0 40px;
      box-sizing: border-box;
    }
    @media (max-width: 767.98px) {
      .bl-related-container { padding: 0 24px; }
    }
    .bl-related-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
    }
    .bl-related-title {
      font-size: 28px;
      font-weight: 700;
      letter-spacing: -0.02em;
      margin: 0;
    }

    .bl-related-slider {
      overflow: visible;
      width: 100%;
      position: relative;
    }
    @media (max-width: 991.98px) {
      .bl-related-slider {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scroll-snap-type: x mandatory;
        padding-bottom: 12px;
      }
      .bl-related-slider::-webkit-scrollbar {
        display: none;
      }
      .bl-related-slider {
        -ms-overflow-style: none;
        scrollbar-width: none;
      }
    }
    .bl-related-track {
      display: flex;
      gap: 32px;
    }
    .bl-related-card {
      flex: 0 0 calc((100% - 64px) / 3);
      text-decoration: none;
      color: inherit;
      display: flex;
      flex-direction: column;
      scroll-snap-align: start;
    }
    @media (max-width: 991.98px) {
      .bl-related-card {
        flex: 0 0 calc((100% - 32px) / 2);
      }
    }
    @media (max-width: 767.98px) {
      .bl-related-track {
        gap: 16px;
      }
      .bl-related-card {
        flex: 0 0 100% !important;
      }
    }
    .bl-related-card__img {
      width: 100%;
      aspect-ratio: 16 / 10;
      border-radius: 12px;
      overflow: hidden;
      margin-bottom: 16px;
      background: #f7f8fc;
      box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }
    .bl-related-card__img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s var(--bd-ease);
    }
    .bl-related-card:hover .bl-related-card__img img {
      transform: scale(1.04);
    }
    .bl-related-card__meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 13px;
      color: #667085;
      font-weight: 500;
      margin-bottom: 10px;
      font-family: 'Poppins', sans-serif;
    }
    .bl-related-card__title {
      font-size: 18px;
      font-weight: 700;
      line-height: 1.35;
      color: var(--bd-navy);
      margin: 0;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      transition: color 0.2s;
    }
    .bl-related-card:hover .bl-related-card__title {
      color: var(--bd-blue-2);
    }

    /* ── Discuss Project CTA ── */
    .cs-cta-wrap {
      background: #ffffff;
      padding: 0 40px 100px;
    }
    @media (max-width: 767.98px) {
      .cs-cta-wrap {
        padding: 0 24px 80px;
      }
    }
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
      box-shadow: 0 20px 40px rgba(11,20,55,0.06);
    }
    .cs-cta::after {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(460px 260px at 88% 12%, rgba(61,90,254,0.4), transparent 70%);
      pointer-events: none;
    }
    .cs-cta__text { position: relative; z-index: 1; max-width: 520px; }
    .cs-cta h2 {
      font-size: clamp(22px, 3vw, 30px);
      font-weight: 800;
      letter-spacing: -0.02em;
      color: #ffffff;
      margin: 0 0 12px;
      line-height: 1.2;
      font-family: 'Inter', sans-serif !important;
    }
    .cs-cta p {
      color: #b7b9c9;
      font-size: 15px;
      line-height: 1.65;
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
      background: var(--bd-blue-2);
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
    @media (max-width: 767.98px) {
      .cs-cta { padding: 36px 28px; gap: 24px; }
    }
  </style>
  <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php include 'header.php'; ?>

<?php if (!empty($post_title)): ?>
  <?php if (!empty($page_banner_image_url)): ?>
    <!-- ── Page Banner Hero ── -->
    <section class="bl-hero" style="background-image: linear-gradient(rgba(0,0,0,0.42), rgba(0,0,0,0.58)), url('<?php echo esc_url($page_banner_image_url); ?>');" aria-label="Blog banner">
      <div class="bl-hero__content">
        <div class="bl-hero__eyebrow">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
          </svg>
          <?php echo htmlspecialchars($post_category); ?>
        </div>
        <h1 class="bl-hero__title" style="font-size: clamp(24px, 4vw, 42px);"><?php echo htmlspecialchars($post_title); ?></h1>
      </div>
    </section>
  <?php endif; ?>

  <!-- ── Breadcrumbs ────────────────────────────────────────────────────── -->
  <div class="bd-crumbs-bar">
    <nav class="bd-crumbs" aria-label="Breadcrumb">
      <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
      <a href="<?php echo esc_url(home_url('/blogs/')); ?>">Blogs</a>
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
      <span><?php echo htmlspecialchars($post_title); ?></span>
    </nav>
  </div>

  <!-- ── Article Container ─────────────────────────────────────────────── -->
  <article class="bd-container">
    <div class="bd-meta-top">
      <span class="bd-badge"><?php echo htmlspecialchars($post_category); ?></span>
      <span class="bd-readtime"><?php echo htmlspecialchars($post_read_time); ?></span>
    </div>

    <?php if (empty($page_banner_image_url)): ?>
      <h1 class="bd-title"><?php echo htmlspecialchars($post_title); ?></h1>
    <?php endif; ?>

    <div class="bd-author-bar">
      <div class="bd-author-avatar">
        <?php 
          $initials = '';
          if (!empty($post_author)) {
              $parts = explode(' ', $post_author);
              foreach ($parts as $p) {
                  $initials .= strtoupper(substr($p, 0, 1));
              }
          }
          echo htmlspecialchars(substr($initials, 0, 2) ?: 'AU');
        ?>
      </div>
      <div class="bd-author-info">
        <h4><?php echo htmlspecialchars($post_author); ?></h4>
        <p><?php echo htmlspecialchars($post_author_role); ?></p>
      </div>
      <div class="bd-date"><?php echo htmlspecialchars($post_date); ?></div>
    </div>

    <!-- Opening Paragraph -->
    <?php if (!empty($opening_paragraph)): ?>
      <div class="bd-content-opening" style="margin-bottom: 30px;">
        <p class="lede" style="font-size: 21px; line-height: 1.7; color: var(--bd-navy); font-weight: 500;"><?php echo wp_kses_post($opening_paragraph); ?></p>
      </div>
    <?php endif; ?>

    <div class="bd-banner">
      <img src="<?php echo htmlspecialchars($post_image); ?>" alt="<?php echo htmlspecialchars($post_title); ?>">
    </div>

    <!-- ── 3-Column Grid Layout ── -->
    <div class="bd-main-layout">
      
      <!-- Left Column: Table of Contents -->
      <aside class="bd-toc-column" aria-label="Table of Contents">
        <div class="bd-toc-inner" id="bd-toc-inner">
          <!-- Toggle row (mobile only) -->
          <div class="bd-toc-toggle" id="bd-toc-toggle" role="button" aria-expanded="false">
            <h3 class="bd-toc-title">Table of Contents</h3>
            <span class="bd-toc-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14"/>
              </svg>
            </span>
          </div>
          <!-- List body (collapses on mobile) -->
          <div class="bd-toc-body" id="bd-toc-body">
            <ul class="bd-toc-list">
              <?php if (!empty($toc_items) && is_array($toc_items)): ?>
                <?php foreach ($toc_items as $item): ?>
                  <li>
                    <a href="#<?php echo htmlspecialchars($item['anchor']); ?>">
                      <?php echo htmlspecialchars($item['title']); ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </aside>

      <!-- Center Column: Article Body -->
      <div class="bd-content-column">
        <div class="bd-content">
          <?php echo $post_content; ?>
        </div>
      </div>

      <!-- Right Column: You May Also Like -->
      <aside class="bd-sidebar-column" aria-label="You May Also Like">
        <div class="bd-sidebar-inner">
          <h3 class="bd-sidebar-title">You May Also Like</h3>
          <ul class="bd-sidebar-list">
            <?php 
              $count = 1;
              foreach ($related_posts as $id => $rel_post): 
            ?>
              <li>
                <div class="bd-sidebar-num"><?php echo str_pad($count++, 2, '0', STR_PAD_LEFT); ?></div>
                <div class="bd-sidebar-info">
                  <a href="<?php echo esc_url($rel_post['permalink']); ?>" class="bd-sidebar-link">
                    <?php echo htmlspecialchars($rel_post['title']); ?>
                  </a>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </aside>

    </div>

    <div class="bd-footer-nav">
      <a href="<?php echo esc_url(home_url('/blogs/')); ?>" class="bd-back-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        Back to insights
      </a>
    </div>
  </article>

  <!-- ── Read Next Blog Slider ── -->
  <section class="bl-related-section">
    <div class="bl-related-container">
      <div class="bl-related-header">
        <h2 class="bl-related-title">Read Next</h2>
      </div>

      <div class="bl-related-slider">
        <div class="bl-related-track" id="bl-track">
          <?php foreach ($related_posts as $id => $rel_post): ?>
            <a href="<?php echo esc_url($rel_post['permalink']); ?>" class="bl-related-card">
              <div class="bl-related-card__img">
                <img src="<?php echo htmlspecialchars($rel_post['image']); ?>" alt="<?php echo htmlspecialchars($rel_post['title']); ?>" loading="lazy">
              </div>
              <div class="bl-related-card__meta">
                <span class="bl-related-card__meta-type"><?php echo htmlspecialchars($rel_post['category']); ?> &middot; <?php echo htmlspecialchars($rel_post['read_time']); ?></span>
                <span><?php echo htmlspecialchars($rel_post['date']); ?></span>
              </div>
              <h3 class="bl-related-card__title"><?php echo htmlspecialchars($rel_post['title']); ?></h3>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ── Discuss Project CTA ── -->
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

<?php else: ?>
  <!-- ── 404 Block ────────────────────────────────────────────────────── -->
  <div class="bd-notfound">
    <h1>404</h1>
    <h2>Article Not Found</h2>
    <p>Sorry, the blog article you are looking for does not exist, has been removed, or has a modified link address.</p>
    <a href="<?php echo esc_url(home_url('/blogs/')); ?>" class="bd-notfound-btn">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      Browse All Blogs
    </a>
  </div>
<?php endif; ?>

<script>
(function () {
  /* ── CLIENT-SIDE TOC BUILDER (robust fallback) ───────────────────────
   * Scans all h2/h3/h4 inside the article content column, auto-assigns
   * id attributes, and builds the TOC list — this works even if the PHP
   * regex missed headings due to encoding or whitespace differences.
   * -------------------------------------------------------------------- */
  var contentCol  = document.querySelector('.bd-content');
  var tocList     = document.querySelector('.bd-toc-list');
  var tocInner    = document.getElementById('bd-toc-inner');

  if (contentCol && tocList) {
    var headings = Array.from(contentCol.querySelectorAll('h2, h3, h4'));

    if (headings.length > 0) {
      // Count existing PHP-generated items
      var phpItems = tocList.querySelectorAll('li').length;

      // If PHP produced nothing, build the list from scratch in JS
      if (phpItems === 0) {
        tocList.innerHTML = ''; // clear any empty placeholder

        headings.forEach(function (heading, idx) {
          // Ensure the heading has an id anchor
          if (!heading.id) {
            var slugText = (heading.textContent || heading.innerText || '')
              .trim()
              .toLowerCase()
              .replace(/[^\w\s-]/g, '')   // strip special chars
              .replace(/\s+/g, '-')        // spaces → dashes
              .replace(/-+/g, '-');        // collapse multiple dashes
            heading.id = slugText || ('heading-' + (idx + 1));
          }

          var li = document.createElement('li');
          // Indent h3 and h4 slightly
          if (heading.tagName === 'H3') li.style.paddingLeft = '12px';
          if (heading.tagName === 'H4') li.style.paddingLeft = '24px';

          var a = document.createElement('a');
          a.href = '#' + heading.id;
          a.textContent = (heading.textContent || heading.innerText || '').trim();
          li.appendChild(a);
          tocList.appendChild(li);
        });

        // Show the TOC panel (it may be hidden if empty)
        if (tocInner) tocInner.style.display = '';
      }
    } else {
      // No headings found — hide the TOC column to avoid empty panel
      var tocCol = document.querySelector('.bd-toc-column');
      if (tocCol) tocCol.style.display = 'none';
    }
  }

  /* ── SCROLL-SPY: highlight active TOC item ──────────────────────────── */
  var tocLinks = Array.from(document.querySelectorAll('.bd-toc-list a[href^="#"]'));
  if (!tocLinks.length) return;

  var linkMap = {};
  tocLinks.forEach(function(link) {
    var id = link.getAttribute('href').slice(1);
    linkMap[id] = link;
  });

  var targets = Object.keys(linkMap)
    .map(function(id) { return document.getElementById(id); })
    .filter(Boolean);

  if (!targets.length) return;

  var activeId = null;

  function setActive(id) {
    if (id === activeId) return;
    activeId = id;
    tocLinks.forEach(function(a) { a.classList.remove('toc-active'); });
    if (id && linkMap[id]) {
      linkMap[id].classList.add('toc-active');
    }
  }

  var observer = new IntersectionObserver(
    function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          setActive(entry.target.id);
        }
      });
    },
    {
      rootMargin: '-10% 0px -80% 0px',
      threshold: 0
    }
  );

  targets.forEach(function(el) { observer.observe(el); });

  window.addEventListener('scroll', function() {
    var mid = window.innerHeight * 0.35;
    var best = null;
    var bestDist = Infinity;
    targets.forEach(function(el) {
      var top = el.getBoundingClientRect().top;
      if (top <= mid) {
        var dist = mid - top;
        if (dist < bestDist) { bestDist = dist; best = el.id; }
      }
    });
    if (best) setActive(best);
  }, { passive: true });
})();

/* ── Mobile TOC accordion ───────────────────────────────────────── */
(function () {
  var toggle = document.getElementById('bd-toc-toggle');
  var inner  = document.getElementById('bd-toc-inner');
  if (!toggle || !inner) return;

  function isMobile() { return window.innerWidth <= 1024; }

  toggle.addEventListener('click', function () {
    if (!isMobile()) return;
    var open = inner.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(open));
  });

  inner.querySelectorAll('.bd-toc-list a').forEach(function (link) {
    link.addEventListener('click', function () {
      if (!isMobile()) return;
      inner.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    });
  });

  window.addEventListener('resize', function () {
    if (!isMobile()) {
      inner.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    }
  });
})();
</script>

<?php include 'footer.php'; ?>
