<?php
/**
 * functions.php — DigiBeat theme setup
 */
if (!defined('ABSPATH')) {
    exit; // no direct access
}

/* =========================================================================
 * reCAPTCHA v3 + SMTP SECRETS
 * -------------------------------------------------------------------------
 * Do NOT hard-code keys or passwords in theme files.
 * Add these lines to wp-config.php (above "That's all, stop editing!"):
 *
 *   define('DIGIBEAT_RECAPTCHA_SITE_KEY',   'your-site-key');
 *   define('DIGIBEAT_RECAPTCHA_SECRET_KEY', 'your-secret-key');
 *   define('DIGIBEAT_SMTP_PASS',            'your-new-gmail-app-password');
 * ========================================================================= */

/**
 * Public reCAPTCHA v3 site key (safe to output in HTML).
 */
function digibeat_recaptcha_site_key() {
    return defined('DIGIBEAT_RECAPTCHA_SITE_KEY') ? DIGIBEAT_RECAPTCHA_SITE_KEY : '';
}

/**
 * Verify a reCAPTCHA v3 token with Google.
 *
 * @param string $token           Token from the front end (g-recaptcha-response)
 * @param string $expected_action Action name used on the front end
 * @param float  $min_score       0.0 (bot) to 1.0 (human)
 * @return array [bool $ok, string $message]
 */
function digibeat_verify_recaptcha_v3($token, $expected_action = 'contact', $min_score = 0.5) {
    $secret = defined('DIGIBEAT_RECAPTCHA_SECRET_KEY') ? DIGIBEAT_RECAPTCHA_SECRET_KEY : '';

    if ($secret === '') {
        error_log('[reCAPTCHA] DIGIBEAT_RECAPTCHA_SECRET_KEY is not defined in wp-config.php');
        return array(false, 'Spam protection is not configured. Please email us directly.');
    }

    $is_local = (
        (isset($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) ||
        (isset($_SERVER['REMOTE_ADDR']) && in_array($_SERVER['REMOTE_ADDR'], array('127.0.0.1', '::1'), true))
    );

    if (empty($token)) {
        if ($is_local) {
            return array(true, '');
        }
        return array(false, 'Spam check failed. Please refresh the page and try again.');
    }

    $response = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', array(
        'timeout' => 10,
        'body'    => array(
            'secret'   => $secret,
            'response' => $token,
            'remoteip' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '',
        ),
    ));

    if (is_wp_error($response)) {
        if ($is_local) {
            return array(true, '');
        }
        error_log('[reCAPTCHA] Request failed: ' . $response->get_error_message());
        return array(false, 'Could not reach the spam-check service. Please try again.');
    }

    $data = json_decode(wp_remote_retrieve_body($response), true);

    if (empty($data['success'])) {
        if ($is_local) {
            error_log('[reCAPTCHA] Local test bypass: ' . wp_json_encode(isset($data['error-codes']) ? $data['error-codes'] : array()));
            return array(true, '');
        }
        error_log('[reCAPTCHA] Verification failed: ' . wp_json_encode(isset($data['error-codes']) ? $data['error-codes'] : array()));
        return array(false, 'Spam check failed. Please try again.');
    }

    if (!isset($data['action']) || $data['action'] !== $expected_action) {
        if ($is_local) {
            return array(true, '');
        }
        error_log('[reCAPTCHA] Action mismatch: ' . (isset($data['action']) ? $data['action'] : 'none'));
        return array(false, 'Spam check failed. Please try again.');
    }

    $score = isset($data['score']) ? (float) $data['score'] : 0.0;
    if ($score < $min_score) {
        if ($is_local) {
            return array(true, '');
        }
        error_log('[reCAPTCHA] Low score: ' . $score);
        return array(false, 'Spam check failed. Please try again.');
    }

    return array(true, '');
}

/**
 * Configure WordPress to send all emails via Gmail SMTP using DIGIBEAT_SMTP_PASS.
 * Matches the mail delivery setup in contact.php.
 */
function digibeat_configure_smtp($phpmailer) {
    $password = defined('DIGIBEAT_SMTP_PASS') ? DIGIBEAT_SMTP_PASS : '';
    if (empty($password)) {
        return;
    }

    $phpmailer->isSMTP();
    $phpmailer->Host       = 'smtp.gmail.com';
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Port       = 465;
    $phpmailer->Username   = 'hello@digibeat.in';
    $phpmailer->Password   = str_replace(' ', '', $password);
    $phpmailer->SMTPSecure = 'ssl';
    $phpmailer->Timeout    = 15;
    $phpmailer->SMTPOptions = array(
        'ssl' => array(
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        ),
    );
}
add_action('phpmailer_init', 'digibeat_configure_smtp', 10, 1);

add_filter('wp_mail_from', function($from_email) {
    return 'hello@digibeat.in';
});

add_filter('wp_mail_from_name', function($from_name) {
    return 'Digibeat';
});

/**
 * Theme support
 */
function digibeat_theme_setup() {
    add_theme_support('title-tag');           // lets WordPress manage <title>
    add_theme_support('post-thumbnails');      // featured images
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
}
add_action('after_setup_theme', 'digibeat_theme_setup');

/**
 * Active nav-link helper used by header.php.
 *
 * - "services"     is active on /services/ AND on any of its child pages
 * - "case-studies" is active on the page, the CPT archive and single case studies
 * - everything else falls back to is_page($slug)
 *
 * @param string $slug Page slug
 * @return string ' is-active' or ''
 */
if (!function_exists('db_is_active_wp')) {
    function db_is_active_wp($slug) {
        $active = false;

        switch ($slug) {
            case 'services':
                if (is_page('services')) {
                    $active = true;
                } elseif (is_page()) {
                    $parent = get_page_by_path('services');
                    if ($parent) {
                        $ancestors = get_post_ancestors(get_queried_object_id());
                        $active    = in_array((int) $parent->ID, array_map('intval', $ancestors), true);
                    }
                }
                break;

            case 'healthcare':
                if (is_page('healthcare')) {
                    $active = true;
                } elseif (is_page()) {
                    $parent = get_page_by_path('healthcare');
                    if ($parent) {
                        $ancestors = get_post_ancestors(get_queried_object_id());
                        $active    = in_array((int) $parent->ID, array_map('intval', $ancestors), true);
                    }
                }
                break;

            case 'case-studies':
                $active = is_page('case-studies')
                    || is_post_type_archive('case_study')
                    || is_singular('case_study');
                break;

            default:
                $active = is_page($slug);
                break;
        }

        return $active ? ' is-active' : '';
    }
}

/**
 * Flush rewrite rules once after theme activation or CPT registration.
 * This ensures /blogs/<slug>/ URLs resolve correctly without manually
 * re-saving the Permalinks settings page in wp-admin.
 */
function digibeat_flush_rewrite_rules_maybe() {
    if (get_option('digibeat_flush_rewrite_rules_v3') !== 'done') {
        flush_rewrite_rules();
        update_option('digibeat_flush_rewrite_rules_v3', 'done');
    }
}
add_action('init', 'digibeat_flush_rewrite_rules_maybe', 999);

// Also flush on theme switch
add_action('after_switch_theme', 'flush_rewrite_rules');

/**
 * Automatically publish and sanitize the Privacy Policy page.
 * Replaces default WordPress tutorial boilerplate containing localhost with a clean description.
 */
function digibeat_auto_publish_privacy_policy() {
    $page = get_page_by_path('privacy-policy');
    if (!$page) {
        $page = get_page_by_path('privacy_policy');
    }
    if ($page) {
        $clean_desc = 'Read our Privacy & Cookie Policy to understand how Digibeat Online Solutions collects, uses, and safeguards your personal information and cookie preferences.';
        $updates = array();
        if ($page->post_status !== 'publish') {
            $updates['post_status'] = 'publish';
        }
        if (strpos($page->post_content, 'localhost') !== false || strpos($page->post_content, 'Suggested text:') !== false) {
            $updates['post_content'] = $clean_desc;
        }
        if (!empty($updates)) {
            $updates['ID'] = $page->ID;
            wp_update_post($updates);
        }
        $existing_desc = get_post_meta($page->ID, 'rank_math_description', true);
        if (empty($existing_desc) || strpos($existing_desc, 'localhost') !== false || strpos($existing_desc, 'Suggested text:') !== false) {
            update_post_meta($page->ID, 'rank_math_description', $clean_desc);
        }
        update_option('digibeat_privacy_published', 'done');
    }
}
add_action('init', 'digibeat_auto_publish_privacy_policy', 998);

/**
 * Ensure a "Home" page exists in WordPress Pages list and is set as the Front Page
 */
function digibeat_ensure_front_page_exists() {
    if (get_option('digibeat_front_page_ensured_v2') === 'done') {
        return;
    }

    $home_page = get_page_by_path('home');
    if (!$home_page) {
        $home_page = get_page_by_title('Home');
    }
    if (!$home_page) {
        $home_page = get_page_by_title('Front Page');
    }

    if (!$home_page) {
        $page_id = wp_insert_post(array(
            'post_title'     => 'Home',
            'post_name'      => 'home',
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
        if ($page_id && !is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', 'front-page.php');
            update_option('show_on_front', 'page');
            update_option('page_on_front', $page_id);
        }
    } else {
        if ($home_page->post_status !== 'publish') {
            wp_update_post(array(
                'ID'          => $home_page->ID,
                'post_status' => 'publish',
            ));
        }
        update_post_meta($home_page->ID, '_wp_page_template', 'front-page.php');
        if (get_option('show_on_front') !== 'page' || (int)get_option('page_on_front') !== $home_page->ID) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $home_page->ID);
        }
    }

    update_option('digibeat_front_page_ensured_v2', 'done');
}
add_action('init', 'digibeat_ensure_front_page_exists', 997);

/**
 * Create the new service child pages used by the mega menu
 * (Build / Grow / Run) as children of /services/, once.
 *
 * - Skips any page that already exists, so nothing is overwritten.
 * - Only runs when the parent "services" page exists.
 * - Pages are created as DRAFT so you can add content before they go live;
 *   change 'draft' to 'publish' below if you want them live immediately.
 * - They use services-detail.php automatically (see digibeat_template_include).
 * - Remove this block entirely if you prefer to create the pages by hand.
 */
function digibeat_create_service_child_pages() {
    if (get_option('digibeat_service_pages_v1') === 'done') {
        return;
    }

    $parent = get_page_by_path('services');
    if (!$parent) {
        return; // try again on a later request once /services/ exists
    }

    $pages = array(
        'mobile-apps'         => 'Mobile Apps',
        'seo'                 => 'SEO',
        'google-ads'          => 'Google Ads',
        'social-media'        => 'Social Media',
        'branding-design'     => 'Branding & Design',
        'website-maintenance' => 'Website Maintenance (Care Plan)',
        'hosting-email'       => 'Hosting & Email',
    );

    foreach ($pages as $slug => $title) {
        if (get_page_by_path('services/' . $slug)) {
            continue; // already exists
        }
        wp_insert_post(array(
            'post_type'   => 'page',
            'post_status' => 'draft',
            'post_title'  => $title,
            'post_name'   => $slug,
            'post_parent' => $parent->ID,
        ));
    }

    update_option('digibeat_service_pages_v1', 'done');
}
add_action('init', 'digibeat_create_service_child_pages', 997);

/**
 * Enqueue styles and scripts
 * Adjust the file paths below if your assets folder is structured differently.
 */
function digibeat_enqueue_assets() {

    // Theme's own style.css (required by WordPress, mostly empty)
    wp_enqueue_style('digibeat-theme-style', get_stylesheet_uri());

    // Your actual site CSS
    wp_enqueue_style(
        'digibeat-main-css',
        get_template_directory_uri() . '/assets/css/style.css',
        array(),
        '1.0'
    );

    // Your site JS — uncomment and adjust the path if you have a main JS file
    // wp_enqueue_script(
    //     'digibeat-main-js',
    //     get_template_directory_uri() . '/assets/js/script.js',
    //     array(),
    //     '1.0',
    //     true
    // );
}
add_action('wp_enqueue_scripts', 'digibeat_enqueue_assets');

/**
 * Register navigation menu (optional — your header.php currently uses
 * hardcoded links via home_url(), so this isn't required, but it's
 * useful if you later want an editable menu from Appearance → Menus)
 */
function digibeat_register_menus() {
    register_nav_menus(array(
        'primary' => 'Primary Menu',
    ));
}
add_action('init', 'digibeat_register_menus');

/**
 * Custom Post Type: Case Studies
 * Replaces the old case-studies-data.php approach.
 * Manage entries under wp-admin → Case Studies.
 */
function digibeat_register_case_studies() {
    register_post_type('case_study', array(
        'labels' => array(
            'name'          => 'Case Studies',
            'singular_name' => 'Case Study',
            'add_new_item'  => 'Add New Case Study',
            'edit_item'     => 'Edit Case Study',
            'all_items'     => 'All Case Studies',
        ),
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true, // enables block editor
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite'      => array('slug' => 'case-studies'),
        'menu_icon'    => 'dashicons-portfolio',
    ));
}
add_action('init', 'digibeat_register_case_studies');

/**
 * Custom Post Type: Testimonials
 * Replaces manually-coded testimonials.php content.
 */
function digibeat_register_testimonials() {
    register_post_type('testimonial', array(
        'labels' => array(
            'name'          => 'Testimonials',
            'singular_name' => 'Testimonial',
            'add_new_item'  => 'Add New Testimonial',
            'edit_item'     => 'Edit Testimonial',
            'all_items'     => 'All Testimonials',
        ),
        'public'       => true,
        'has_archive'  => false,
        'show_in_rest' => true,
        'supports'     => array('title', 'editor', 'thumbnail'),
        'menu_icon'    => 'dashicons-format-quote',
    ));
}
add_action('init', 'digibeat_register_testimonials');

/**
 * Custom Post Type: Blogs
 * Uses the Classic Editor (not Gutenberg blocks) for a clean, structured
 * editing experience matching the ACF meta box layout.
 */
function digibeat_register_blogs() {
    register_post_type('blog', array(
        'labels' => array(
            'name'               => 'Blogs',
            'singular_name'      => 'Blog',
            'add_new'            => 'Add New Blog Post',
            'add_new_item'       => 'Add New Blog Post',
            'edit_item'          => 'Edit Blog Post',
            'new_item'           => 'New Blog Post',
            'view_item'          => 'View Blog Post',
            'all_items'          => 'All Blogs',
            'search_items'       => 'Search Blogs',
            'not_found'          => 'No blogs found.',
            'not_found_in_trash' => 'No blogs found in Trash.',
        ),
        'public'       => true,
        'has_archive'  => 'blogs',  // archive URL: /blogs/
        'show_in_rest' => false,    // Disable Gutenberg — use Classic Editor
        'supports'     => array('title'),
        'rewrite'      => array('slug' => 'blog', 'with_front' => false), // single: /blog/{slug}/
        'menu_icon'    => 'dashicons-welcome-write-blog',
    ));
}
add_action('init', 'digibeat_register_blogs');

/**
 * Force Classic Editor for the blog post type even if Gutenberg is enabled globally.
 */
function digibeat_use_classic_editor_for_blog($use_block_editor, $post_type) {
    if ($post_type === 'blog') {
        return false; // Disable block editor
    }
    return $use_block_editor;
}
add_filter('use_block_editor_for_post_type', 'digibeat_use_classic_editor_for_blog', 10, 2);

/**
 * Register ACF fields programmatically for the Blog custom post type.
 * Uses LEFT tab placement so each tab renders as a section heading within
 * a single meta box, exactly matching the reference design.
 */
function digibeat_register_blog_acf_fields() {
    if (function_exists('acf_add_local_field_group')) {
        acf_add_local_field_group(array(
            'key'                   => 'group_blog_details',
            'title'                 => 'Blog Content Fields',
            'position'              => 'normal',
            'style'                 => 'default',
            'menu_order'            => 0,
            'label_placement'       => 'left',
            'instruction_placement' => 'label',
            'fields' => array(

                // ── Section Header: Listing Card ──────────────────────────
                array(
                    'key'       => 'field_tab_listing_card',
                    'label'     => 'Listing Card (shown on the /blogs/ page)',
                    'name'      => 'tab_listing_card',
                    'type'      => 'tab',
                    'placement' => 'left',
                    'endpoint'  => 0,
                ),
                array(
                    'key'          => 'field_card_excerpt',
                    'label'        => 'Card Excerpt',
                    'name'         => 'card_excerpt',
                    'type'         => 'textarea',
                    'rows'         => 4,
                    'instructions' => 'Short preview text shown on the blog listing card',
                ),
                array(
                    'key'           => 'field_card_image',
                    'label'         => 'Card Image',
                    'name'          => 'card_image',
                    'type'          => 'image',
                    'return_format' => 'url',
                    'preview_size'  => 'medium',
                    'instructions'  => 'Thumbnail shown on the blog listing card and on the "Recent Blog" slider',
                ),

                // ── Section Header: Single Page Content ───────────────────
                array(
                    'key'       => 'field_tab_single_page',
                    'label'     => 'Single Page Content',
                    'name'      => 'tab_single_page',
                    'type'      => 'tab',
                    'placement' => 'left',
                    'endpoint'  => 0,
                ),
                array(
                    'key'           => 'field_page_banner_image',
                    'label'         => 'Page Banner Image',
                    'name'          => 'page_banner_image',
                    'type'          => 'image',
                    'return_format' => 'url',
                    'preview_size'  => 'large',
                    'instructions'  => 'Background image for the page header banner',
                ),
                array(
                    'key'          => 'field_opening_paragraph',
                    'label'        => 'Opening Paragraph',
                    'name'         => 'opening_paragraph',
                    'type'         => 'textarea',
                    'rows'         => 4,
                    'instructions' => 'Intro text shown right under the heading, before the main image',
                ),
                array(
                    'key'           => 'field_main_content_image',
                    'label'         => 'Main Content Image',
                    'name'          => 'main_content_image',
                    'type'          => 'image',
                    'return_format' => 'url',
                    'preview_size'  => 'large',
                    'instructions'  => 'Large image shown after the opening paragraph',
                ),
                array(
                    'key'          => 'field_paragraphs_after_main_image',
                    'label'        => 'Paragraph(s) After Main Image',
                    'name'         => 'paragraphs_after_main_image',
                    'type'         => 'wysiwyg',
                    'tabs'         => 'all',
                    'toolbar'      => 'full',
                    'media_upload' => 1,
                    'delay'        => 0,
                ),

                // ── Section Header: Blog Info / Metadata ──────────────────
                array(
                    'key'       => 'field_tab_blog_info',
                    'label'     => 'Blog Info',
                    'name'      => 'tab_blog_info',
                    'type'      => 'tab',
                    'placement' => 'left',
                    'endpoint'  => 0,
                ),
                array(
                    'key'           => 'field_blog_category',
                    'label'         => 'Category',
                    'name'          => 'blog_category',
                    'type'          => 'text',
                    'default_value' => 'Blog',
                    'instructions'  => 'Label shown on card and top of detail page (e.g. Blog, Insights)',
                ),
                array(
                    'key'           => 'field_read_time',
                    'label'         => 'Read Time',
                    'name'          => 'read_time',
                    'type'          => 'text',
                    'default_value' => '5 mins read',
                    'instructions'  => 'Estimated read time (e.g. 8 mins read)',
                ),
                array(
                    'key'          => 'field_blog_author',
                    'label'        => 'Author Name',
                    'name'         => 'blog_author',
                    'type'         => 'text',
                    'instructions' => 'Full name of the author',
                ),
                array(
                    'key'          => 'field_blog_author_role',
                    'label'        => 'Author Role',
                    'name'         => 'blog_author_role',
                    'type'         => 'text',
                    'instructions' => 'Job title / role of the author',
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param'    => 'post_type',
                        'operator' => '==',
                        'value'    => 'blog',
                    ),
                ),
            ),
        ));
    }
}
add_action('acf/init', 'digibeat_register_blog_acf_fields');

/**
 * Automatically extracts h2/h3/h4 tags from HTML content, assigns unique IDs,
 * and compiles a Table of Contents (TOC) array.
 *
 * Fix: uses the 's' (DOTALL) regex modifier so headings that contain
 * newlines (as TinyMCE Classic Editor outputs) are correctly matched.
 */
function digibeat_get_toc_from_html($html) {
    $toc = array();
    if (empty($html)) {
        return array('toc' => $toc, 'html' => $html);
    }

    // 1. Pre-process: Normalize pseudo-headings into actual <h3> tags

    // Pattern A: <p><strong>Heading</strong><br />Body...</p>
    $html = preg_replace(
        '/<p>\s*(?:<strong>|<b>)(.*?)(?:<\/strong>|<\/b>)\s*<br\s*\/?>\s*(.*?)\s*<\/p>/is',
        '<h3>$1</h3><p>$2</p>',
        $html
    );

    // Pattern B: <p>Heading<br />Body...</p> (Short text under 80 chars, no HTML tags before <br />)
    $html = preg_replace(
        '/<p>\s*([^<]{1,80}?)\s*<br\s*\/?>\s*(.*?)\s*<\/p>/is',
        '<h3>$1</h3><p>$2</p>',
        $html
    );

    // Pattern C: <p><strong>Heading</strong></p> (Entire paragraph is bold)
    $html = preg_replace(
        '/<p>\s*(?:<strong>|<b>)(.*?)(?:<\/strong>|<\/b>)\s*<\/p>/is',
        '<h3>$1</h3>',
        $html
    );

    // 2. Extract TOC from actual heading tags (h2, h3, h4)
    // 's' flag = DOTALL: makes '.' match newlines too (critical for TinyMCE output)
    // 'i' flag = case-insensitive for <H2> etc.
    $pattern = '/<h([2-4])([^>]*)>(.*?)<\/h\1>/is';

    $used_ids = array(); // track duplicate anchors

    $modified_html = preg_replace_callback($pattern, function($matches) use (&$toc, &$used_ids) {
        $level = $matches[1];
        $attrs = $matches[2];
        $inner = $matches[3];

        // Clean the heading text: strip inner HTML tags, decode entities
        $text = trim(html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        // Skip completely empty headings
        if ($text === '') {
            return $matches[0];
        }

        // Reuse existing id if present, otherwise auto-generate one
        $id = '';
        if (preg_match('/id=["\']([^"\']+)["\']/i', $attrs, $id_match)) {
            $id = $id_match[1];
        } else {
            $base_id = sanitize_title($text);
            $id      = $base_id;
            $counter = 1;
            // Ensure uniqueness
            while (in_array($id, $used_ids, true)) {
                $id = $base_id . '-' . $counter++;
            }
            $used_ids[] = $id;
            // Inject id attribute into the opening tag
            $attrs .= ' id="' . esc_attr($id) . '"';
        }

        $toc[] = array(
            'anchor' => $id,
            'title'  => $text,
            'level'  => (int) $level,
        );

        return "<h{$level}{$attrs}>{$inner}</h{$level}>";
    }, $html);

    return array(
        'toc'  => $toc,
        'html' => $modified_html ?? $html,
    );
}

/**
 * Route custom page templates without renaming files,
 * matching the pattern used in the avp-theme project.
 */
function digibeat_template_include($template) {

    // Always load front-page.php when the front page or blog index is requested as home
    if (is_front_page() || (function_exists('is_home') && is_home())) {
        $fp = get_template_directory() . '/front-page.php';
        if (file_exists($fp)) {
            return $fp;
        }
    }

    if (is_page()) {

        $slug = get_post_field('post_name', get_queried_object_id());

        // Direct check for home / front-page slugs
        if ($slug === 'home' || $slug === 'front-page' || $slug === 'homepage') {
            $fp = get_template_directory() . '/front-page.php';
            if (file_exists($fp)) {
                return $fp;
            }
        }

        // 0. Check privacy-policy / privacy_policy
        if ($slug === 'privacy-policy' || $slug === 'privacy_policy') {
            $pp_file = get_template_directory() . '/privacy-policy.php';
            if (file_exists($pp_file)) {
                return $pp_file;
            }
        }

        // 1. Check root template file (e.g. about.php, contact.php)
        $root_file = get_template_directory() . '/' . $slug . '.php';
        if (file_exists($root_file)) {
            return $root_file;
        }

        // 2. Check services subfolder template file (e.g. services/branding.php)
        $services_file = get_template_directory() . '/services/' . $slug . '.php';
        if (file_exists($services_file)) {
            return $services_file;
        }

        // 2.5 Check healthcare subfolder template file (e.g. healthcare/hospitals.php)
        $healthcare_file = get_template_directory() . '/healthcare/' . $slug . '.php';
        if (file_exists($healthcare_file)) {
            return $healthcare_file;
        }

        // Check if page is /healthcare/ itself -> healthcare/index.php
        if ($slug === 'healthcare') {
            $healthcare_index = get_template_directory() . '/healthcare/index.php';
            if (file_exists($healthcare_index)) {
                return $healthcare_index;
            }
        }

        // 2.6 Check case-studies subfolder template file (e.g. case-studies/baby-memorial-hospital.php)
        $cs_sub_file = get_template_directory() . '/case-studies/' . $slug . '.php';
        if (file_exists($cs_sub_file)) {
            return $cs_sub_file;
        }

        // Check if page is /case-studies/ itself -> case-studies/index.php
        if ($slug === 'case-studies') {
            $cs_index = get_template_directory() . '/case-studies/index.php';
            if (file_exists($cs_index)) {
                return $cs_index;
            }
        }

        // Child pages of 'healthcare' parent
        $post_obj = get_post(get_queried_object_id());
        if ($post_obj && $post_obj->post_parent) {
            $parent_obj = get_post($post_obj->post_parent);
            if ($parent_obj && $parent_obj->post_name === 'healthcare') {
                $hc_child_file = get_template_directory() . '/healthcare/' . $slug . '.php';
                if (file_exists($hc_child_file)) {
                    return $hc_child_file;
                }
            }
        }

        // 3. Special case: web-design, web-design-service, or webdesign maps to services/webdesign.php
        if ($slug === 'web-design') {
            $web_design_file = get_template_directory() . '/services/webdesign.php';
            if (file_exists($web_design_file)) {
                return $web_design_file;
            }
        }

        // 3.1 Special case: custom-web-apps maps to services/custom-web-apps.php
        if ($slug === 'custom-web-apps') {
            $cwa_file = get_template_directory() . '/services/custom-web-apps.php';
            if (file_exists($cwa_file)) {
                return $cwa_file;
            }
        }

        // 3.2 Special case: e-commerce maps to services/e-commerce.php
        if ($slug === 'e-commerce') {
            $ecom_file = get_template_directory() . '/services/e-commerce.php';
            if (file_exists($ecom_file)) {
                return $ecom_file;
            }
        }

        // 3.3 Special case: mobile-apps maps to services/mobile-apps.php
        if ($slug === 'mobile-apps' || $slug === 'mobile-app' || $slug === 'mobile-app-development') {
            $mob_file = get_template_directory() . '/services/mobile-apps.php';
            if (file_exists($mob_file)) {
                return $mob_file;
            }
        }

        // 3.5 Check if page is a child of the 'services' page -> route to services-detail.php
        $post_obj = get_post(get_queried_object_id());
        if ($post_obj && $post_obj->post_parent) {
            $parent_obj = get_post($post_obj->post_parent);
            if ($parent_obj && $parent_obj->post_name === 'services') {
                $services_detail = get_template_directory() . '/services-detail.php';
                if (file_exists($services_detail)) {
                    return $services_detail;
                }
            }
        }

        // 4. Special case: /services/ loads services/index.php
        if ($slug === 'services') {
            $services_index = get_template_directory() . '/services/index.php';
            if (file_exists($services_index)) {
                return $services_index;
            }
        }
    }

    // Custom post type archives and singles
    if (is_post_type_archive('case_study') || is_page('case-studies')) {
        $cs_archive = get_template_directory() . '/case-studies/index.php';
        if (file_exists($cs_archive)) return $cs_archive;
        $root_archive = get_template_directory() . '/case-studies.php';
        if (file_exists($root_archive)) return $root_archive;
    }
    if (is_singular('case_study')) {
        global $post;
        if ($post && file_exists(get_template_directory() . '/case-studies/' . $post->post_name . '.php')) {
            return get_template_directory() . '/case-studies/' . $post->post_name . '.php';
        }
        $root_detail = get_template_directory() . '/case-studies-detail.php';
        if (file_exists($root_detail)) return $root_detail;
    }
    if (is_post_type_archive('blog')) {
        return get_template_directory() . '/blogs.php';
    }
    if (is_singular('blog')) {
        return get_template_directory() . '/blog-detail.php';
    }
    if (is_singular('post') && !is_attachment()) {
        return get_template_directory() . '/blog-detail.php';
    }

    // Direct check for home / front-page / root path
    $raw_req_uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
    $raw_req_path = parse_url($raw_req_uri, PHP_URL_PATH);
    $req_path = (!empty($raw_req_path) && is_string($raw_req_path)) ? trim($raw_req_path, '/') : '';
    $req_clean = preg_replace('#^digibeat/#', '', $req_path);
    $site_home_path = parse_url(home_url(), PHP_URL_PATH);
    $site_subfolder = (!empty($site_home_path) && is_string($site_home_path)) ? trim($site_home_path, '/') : '';
    if (!empty($site_subfolder)) {
        $req_clean = preg_replace('#^' . preg_quote($site_subfolder, '#') . '/#', '', $req_clean);
    }
    $req_clean = preg_replace('#^index\.php/#', '', $req_clean);
    if ($req_clean === '' || $req_clean === 'home' || $req_clean === 'front-page' || (isset($slug) && ($slug === 'home' || $slug === 'front-page'))) {
        $fp = get_template_directory() . '/front-page.php';
        if (file_exists($fp)) {
            status_header(200);
            global $wp_query;
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $wp_query->is_front_page = true;
                $front_id = (int) get_option('page_on_front');
                if (!$front_id) {
                    $home_obj = get_page_by_path('home');
                    if ($home_obj) {
                        $front_id = $home_obj->ID;
                    }
                }
                if ($front_id) {
                    $wp_query->queried_object = get_post($front_id);
                    $wp_query->queried_object_id = $front_id;
                    $wp_query->post = $wp_query->queried_object;
                }
            }
            return $fp;
        }
    }

    // Direct check for package slug / path
    if (
        $req_clean === 'package' || (isset($slug) && $slug === 'package')
    ) {
        $package_file = get_template_directory() . '/package.php';
        if (file_exists($package_file)) {
            status_header(200);
            global $wp_query;
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
            }
            return $package_file;
        }
    }

    // Redirect deprecated / broken service URLs to valid pages (prevents 404s)
    $raw_check_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $req_clean_check = preg_replace('#^digibeat/#', '', $raw_check_path);
    $req_clean_check = preg_replace('#^index\.php/#', '', $req_clean_check);
    if ($req_clean_check === 'services/custom-web-development') {
        wp_safe_redirect(home_url('/services/website-development/'), 301);
        exit;
    }
    if ($req_clean_check === 'services/it-solutions') {
        wp_safe_redirect(home_url('/services/'), 301);
        exit;
    }

    // Direct check for custom-web-apps (handles case where DB hasn't flushed permalinks)
    $raw_cwa_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $req_clean_cwa = preg_replace('#^digibeat/#', '', $raw_cwa_path);
    $req_clean_cwa = preg_replace('#^index\.php/#', '', $req_clean_cwa);
    if (
        $req_clean_cwa === 'services/custom-web-apps' ||
        $req_clean_cwa === 'custom-web-apps' ||
        preg_match('#(?:services/)?custom-web-apps$#i', $req_clean_cwa) ||
        (isset($slug) && $slug === 'custom-web-apps')
    ) {
        $cwa_file = get_template_directory() . '/services/custom-web-apps.php';
        if (!file_exists($cwa_file)) {
            $cwa_file = get_template_directory() . '/custom-web-apps.php';
        }
        if (file_exists($cwa_file)) {
            global $wp_query;
            status_header(200);
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $cwa_post = get_page_by_path('services/custom-web-apps');
                if (!$cwa_post) $cwa_post = get_page_by_path('custom-web-apps');
                if ($cwa_post) {
                    $wp_query->queried_object = $cwa_post;
                    $wp_query->queried_object_id = $cwa_post->ID;
                    $wp_query->post = $cwa_post;
                }
            }
            return $cwa_file;
        }
    }

    // Direct check for e-commerce
    if (
        $req_clean_cwa === 'services/e-commerce' ||
        $req_clean_cwa === 'e-commerce' ||
        preg_match('#(?:services/)?e-commerce$#i', $req_clean_cwa) ||
        (isset($slug) && $slug === 'e-commerce')
    ) {
        $ecom_file = get_template_directory() . '/services/e-commerce.php';
        if (file_exists($ecom_file)) {
            global $wp_query;
            status_header(200);
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $ecom_post = get_page_by_path('services/e-commerce');
                if (!$ecom_post) $ecom_post = get_page_by_path('e-commerce');
                if ($ecom_post) {
                    $wp_query->queried_object = $ecom_post;
                    $wp_query->queried_object_id = $ecom_post->ID;
                    $wp_query->post = $ecom_post;
                }
            }
            return $ecom_file;
        }
    }

    // Direct check for mobile-apps
    if (
        $req_clean_cwa === 'services/mobile-apps' ||
        $req_clean_cwa === 'mobile-apps' ||
        $req_clean_cwa === 'services/mobile-app-development' ||
        $req_clean_cwa === 'mobile-app-development' ||
        preg_match('#(?:services/)?(?:mobile-apps|mobile-app-development)$#i', $req_clean_cwa) ||
        (isset($slug) && ($slug === 'mobile-apps' || $slug === 'mobile-app-development'))
    ) {
        $mob_file = get_template_directory() . '/services/mobile-apps.php';
        if (file_exists($mob_file)) {
            global $wp_query;
            status_header(200);
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $mob_post = get_page_by_path('services/mobile-apps');
                if (!$mob_post) $mob_post = get_page_by_path('mobile-apps');
                if ($mob_post) {
                    $wp_query->queried_object = $mob_post;
                    $wp_query->queried_object_id = $mob_post->ID;
                    $wp_query->post = $mob_post;
                }
            }
            return $mob_file;
        }
    }

    // Direct check for social-media
    if (
        $req_clean_cwa === 'services/social-media' ||
        $req_clean_cwa === 'social-media' ||
        $req_clean_cwa === 'services/social-media-management' ||
        $req_clean_cwa === 'social-media-management' ||
        preg_match('#(?:services/)?(?:social-media|social-media-management)$#i', $req_clean_cwa) ||
        (isset($slug) && ($slug === 'social-media' || $slug === 'social-media-management'))
    ) {
        $smm_file = get_template_directory() . '/services/social-media.php';
        if (file_exists($smm_file)) {
            global $wp_query;
            status_header(200);
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $smm_post = get_page_by_path('services/social-media');
                if (!$smm_post) $smm_post = get_page_by_path('social-media');
                if ($smm_post) {
                    $wp_query->queried_object = $smm_post;
                    $wp_query->queried_object_id = $smm_post->ID;
                    $wp_query->post = $smm_post;
                }
            }
            return $smm_file;
        }
    }

    // Direct check for google-ads
    if (
        $req_clean_cwa === 'services/google-ads' ||
        $req_clean_cwa === 'google-ads' ||
        $req_clean_cwa === 'services/google-ads-management' ||
        $req_clean_cwa === 'google-ads-management' ||
        preg_match('#(?:services/)?(?:google-ads|google-ads-management)$#i', $req_clean_cwa) ||
        (isset($slug) && ($slug === 'google-ads' || $slug === 'google-ads-management'))
    ) {
        $gad_file = get_template_directory() . '/services/google-ads.php';
        if (file_exists($gad_file)) {
            global $wp_query;
            status_header(200);
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $gad_post = get_page_by_path('services/google-ads');
                if (!$gad_post) $gad_post = get_page_by_path('google-ads');
                if ($gad_post) {
                    $wp_query->queried_object = $gad_post;
                    $wp_query->queried_object_id = $gad_post->ID;
                    $wp_query->post = $gad_post;
                }
            }
            return $gad_file;
        }
    }

    // Direct check for branding
    if (
        $req_clean_cwa === 'services/branding' ||
        $req_clean_cwa === 'branding' ||
        preg_match('#(?:services/)?branding$#i', $req_clean_cwa) ||
        (isset($slug) && $slug === 'branding')
    ) {
        $brd_file = get_template_directory() . '/services/branding.php';
        if (file_exists($brd_file)) {
            global $wp_query;
            status_header(200);
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $brd_post = get_page_by_path('services/branding');
                if (!$brd_post) $brd_post = get_page_by_path('branding');
                if ($brd_post) {
                    $wp_query->queried_object = $brd_post;
                    $wp_query->queried_object_id = $brd_post->ID;
                    $wp_query->post = $brd_post;
                }
            }
            return $brd_file;
        }
    }

    // Direct check for website-maintenance
    if (
        $req_clean_cwa === 'services/website-maintenance' ||
        $req_clean_cwa === 'website-maintenance' ||
        preg_match('#(?:services/)?website-maintenance$#i', $req_clean_cwa) ||
        (isset($slug) && $slug === 'website-maintenance')
    ) {
        $wmc_file = get_template_directory() . '/services/website-maintenance.php';
        if (file_exists($wmc_file)) {
            global $wp_query;
            status_header(200);
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $wmc_post = get_page_by_path('services/website-maintenance');
                if (!$wmc_post) $wmc_post = get_page_by_path('website-maintenance');
                if ($wmc_post) {
                    $wp_query->queried_object = $wmc_post;
                    $wp_query->queried_object_id = $wmc_post->ID;
                    $wp_query->post = $wmc_post;
                }
            }
            return $wmc_file;
        }
    }

    // Direct check for hosting-email
    if (
        $req_clean_cwa === 'services/hosting-email' ||
        $req_clean_cwa === 'hosting-email' ||
        preg_match('#(?:services/)?hosting-email$#i', $req_clean_cwa) ||
        (isset($slug) && $slug === 'hosting-email')
    ) {
        $hse_file = get_template_directory() . '/services/hosting-email.php';
        if (file_exists($hse_file)) {
            global $wp_query;
            status_header(200);
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $hse_post = get_page_by_path('services/hosting-email');
                if (!$hse_post) $hse_post = get_page_by_path('hosting-email');
                if ($hse_post) {
                    $wp_query->queried_object = $hse_post;
                    $wp_query->queried_object_id = $hse_post->ID;
                    $wp_query->post = $hse_post;
                }
            }
            return $hse_file;
        }
    }

    // Direct check for case studies (ensures /case-studies and /case-studies/<slug> resolve without DB posts or permalink cache issues)
    if (preg_match('#^case-studies(?:/(.+?))?/?$#', $req_clean, $cs_matches)) {
        global $wp_query;
        $cs_slug = !empty($cs_matches[1]) ? trim($cs_matches[1], '/') : '';
        if (!empty($cs_slug)) {
            // Enforce trailing slash canonical URL for case study details
            $raw_uri_path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
            if (!empty($raw_uri_path) && substr($raw_uri_path, -1) !== '/') {
                wp_safe_redirect(home_url('/case-studies/' . $cs_slug . '/'), 301);
                exit;
            }

            $cs_detail_file = get_template_directory() . '/case-studies/' . $cs_slug . '.php';
            if (file_exists($cs_detail_file)) {
                status_header(200);
                if (isset($wp_query)) {
                    $wp_query->is_404 = false;
                    $wp_query->is_single = true;
                    $wp_query->is_singular = true;

                    // Bind matching case_study post if present so Rank Math / Yoast outputs SEO meta & schema
                    $cs_post = get_page_by_path($cs_slug, OBJECT, 'case_study');
                    if (!$cs_post) {
                        $cs_found = get_posts([
                            'name'        => $cs_slug,
                            'post_type'   => 'case_study',
                            'post_status' => 'any',
                            'numberposts' => 1,
                        ]);
                        if (!empty($cs_found)) {
                            $cs_post = $cs_found[0];
                        }
                    }
                    if ($cs_post) {
                        $wp_query->queried_object = $cs_post;
                        $wp_query->queried_object_id = $cs_post->ID;
                        $wp_query->post = $cs_post;
                    }
                }
                return $cs_detail_file;
            }
            $root_cs_detail = get_template_directory() . '/case-studies-detail.php';
            if (file_exists($root_cs_detail)) {
                $_GET['id'] = $cs_slug;
                status_header(200);
                if (isset($wp_query)) {
                    $wp_query->is_404 = false;
                    $wp_query->is_single = true;
                }
                return $root_cs_detail;
            }
        } else {
            $cs_archive_file = get_template_directory() . '/case-studies/index.php';
            if (file_exists($cs_archive_file)) {
                status_header(200);
                if (isset($wp_query)) {
                    $wp_query->is_404 = false;
                    $wp_query->is_archive = true;
                    $cs_archive_page = get_page_by_path('case-studies');
                    if ($cs_archive_page) {
                        $wp_query->queried_object = $cs_archive_page;
                        $wp_query->queried_object_id = $cs_archive_page->ID;
                        $wp_query->post = $cs_archive_page;
                    }
                }
                return $cs_archive_file;
            }
            $root_cs_archive = get_template_directory() . '/case-studies.php';
            if (file_exists($root_cs_archive)) {
                status_header(200);
                if (isset($wp_query)) {
                    $wp_query->is_404 = false;
                    $wp_query->is_archive = true;
                }
                return $root_cs_archive;
            }
        }
    }

    // Direct check for our-works
    if ($req_clean === 'our-works' || (isset($slug) && $slug === 'our-works')) {
        $works_file = get_template_directory() . '/our-works.php';
        if (file_exists($works_file)) {
            global $wp_query;
            status_header(200);
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
            }
            return $works_file;
        }
    }

    // Direct check for testimonials
    if ($req_clean === 'testimonials' || (isset($slug) && $slug === 'testimonials')) {
        $testi_file = get_template_directory() . '/testimonials.php';
        if (file_exists($testi_file)) {
            global $wp_query;
            status_header(200);
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
            }
            return $testi_file;
        }
    }

    // Direct check for sitemap / site-map
    $raw_sm_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $req_clean_sm = preg_replace('#^digibeat/#', '', $raw_sm_path);
    $req_clean_sm = preg_replace('#^index\.php/#', '', $req_clean_sm);
    if (
        $req_clean_sm === 'sitemap' ||
        $req_clean_sm === 'site-map' ||
        preg_match('#(?:^|/)sitemap/?$#i', $raw_sm_path) ||
        (isset($slug) && ($slug === 'sitemap' || $slug === 'site-map'))
    ) {
        $sm_file = get_template_directory() . '/sitemap.php';
        if (file_exists($sm_file)) {
            global $wp_query;
            status_header(200);
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $sm_post = get_page_by_path('sitemap');
                if (!$sm_post) $sm_post = get_page_by_title('Site Map');
                if ($sm_post) {
                    $wp_query->queried_object = $sm_post;
                    $wp_query->queried_object_id = $sm_post->ID;
                    $wp_query->post = $sm_post;
                }
            }
            return $sm_file;
        }
    }

    // Direct check for terms / terms-and-conditions / terms-and-condition
    $raw_tc_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $req_clean_tc = preg_replace('#^digibeat/#', '', $raw_tc_path);
    $req_clean_tc = preg_replace('#^index\.php/#', '', $req_clean_tc);
    if (
        $req_clean_tc === 'terms-and-conditions' ||
        $req_clean_tc === 'terms-and-condition' ||
        $req_clean_tc === 'terms-conditions' ||
        $req_clean_tc === 'terms' ||
        $req_clean_tc === 'terms-of-service' ||
        preg_match('#(?:^|/)terms(?:-and-conditions|-and-condition|-conditions|-of-service)?/?$#i', $raw_tc_path) ||
        (isset($slug) && in_array($slug, ['terms-and-conditions', 'terms-and-condition', 'terms-conditions', 'terms', 'terms-of-service'], true))
    ) {
        $tc_file = get_template_directory() . '/terms-and-conditions.php';
        if (file_exists($tc_file)) {
            global $wp_query;
            status_header(200);
            if (isset($wp_query)) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $tc_post = get_page_by_path('terms-and-conditions');
                if (!$tc_post) $tc_post = get_page_by_path('terms');
                if (!$tc_post) $tc_post = get_page_by_title('Terms and Conditions');
                if ($tc_post) {
                    $wp_query->queried_object = $tc_post;
                    $wp_query->queried_object_id = $tc_post->ID;
                    $wp_query->post = $tc_post;
                }
            }
            return $tc_file;
        }
    }

    if (is_404()) {
        $file_404 = get_template_directory() . '/404.php';
        if (file_exists($file_404)) {
            return $file_404;
        }
    }

    return $template;
}
add_filter('template_include', 'digibeat_template_include');

/**
 * Global Language & Favicon: Automatically ensure lang="en-IN" and favicon for all pages
 */
add_filter('language_attributes', function () {
    return 'lang="en-IN"';
});

function digibeat_favicon_wp_head() {
    echo '<link rel="icon" type="image/png" href="' . esc_url(get_template_directory_uri() . '/assets/images/logo-footer.png?v=2') . '">' . "\n";
}
add_action('wp_head', 'digibeat_favicon_wp_head', 1);

add_action('template_redirect', function () {
    ob_start(function ($html) {
        // 1. Ensure <html lang="en-IN"> on all pages
        if (preg_match('/<html\b[^>]*>/i', $html, $matches)) {
            $tag = $matches[0];
            if (preg_match('/\blang=["\'][^"\']*["\']/i', $tag)) {
                $new_tag = preg_replace('/\blang=["\'][^"\']*["\']/i', 'lang="en-IN"', $tag);
            } else {
                $new_tag = substr_replace($tag, ' lang="en-IN"', 5, 0);
            }
            $html = substr_replace($html, $new_tag, strpos($html, $tag), strlen($tag));
        }

        // 2. Ensure Favicon is in <head>
        $icon = '<link rel="icon" type="image/png" href="' . esc_url(get_template_directory_uri() . '/assets/images/logo-footer.png?v=2') . '">';
        if (stripos($html, '</head>') !== false) {
            $head_end = stripos($html, '</head>');
            $head_content = substr($html, 0, $head_end);
            if (stripos($head_content, 'rel="icon"') === false && stripos($head_content, "rel='icon'") === false) {
                $html = preg_replace('/(<head[^>]*>)/i', "$1\n  " . $icon, $html, 1);
            }
        }
        return $html;
    });
});

/* =========================================================================
 * WEBSITE HEALTH CHECK  (/website-health-check/)
 * Template: website-health-check.php
 * ========================================================================= */

/**
 * Create the /website-health-check/ page once (published) so the template
 * is picked up by digibeat_template_include() via the matching slug.
 */
function digibeat_create_health_check_page() {
    if (get_option('digibeat_health_check_page_v1') === 'done') {
        return;
    }
    if (!get_page_by_path('website-health-check')) {
        wp_insert_post(array(
            'post_type'   => 'page',
            'post_status' => 'publish',
            'post_title'  => 'Website Health Check',
            'post_name'   => 'website-health-check',
        ));
    }
    update_option('digibeat_health_check_page_v1', 'done');
}
add_action('init', 'digibeat_create_health_check_page', 996);

/**
 * Create Healthcare & Child Pages automatically if they do not exist
 */
function digibeat_create_healthcare_pages() {
    if (get_option('digibeat_healthcare_pages_v1') === 'done') {
        return;
    }

    // 1. Parent page: Healthcare
    $parent = get_page_by_path('healthcare');
    $parent_id = $parent ? $parent->ID : 0;

    if (!$parent_id) {
        $parent_id = wp_insert_post(array(
            'post_type'   => 'page',
            'post_status' => 'publish',
            'post_title'  => 'Healthcare',
            'post_name'   => 'healthcare',
        ));
    }

    // 2. Child pages under Healthcare
    if ($parent_id && !is_wp_error($parent_id)) {
        $children = array(
            'hospitals' => 'Hospitals',
            'clinics'   => 'Clinics & Doctors',
            'ayurveda'  => 'Ayurveda & Homoeopathy',
        );

        foreach ($children as $slug => $title) {
            if (!get_page_by_path('healthcare/' . $slug)) {
                wp_insert_post(array(
                    'post_type'   => 'page',
                    'post_status' => 'publish',
                    'post_title'  => $title,
                    'post_name'   => $slug,
                    'post_parent' => $parent_id,
                ));
            }
        }
    }

    // 3. Other industries page
    if (!get_page_by_path('healthcare-industries')) {
        wp_insert_post(array(
            'post_type'   => 'page',
            'post_status' => 'publish',
            'post_title'  => 'Other Industries',
            'post_name'   => 'healthcare-industries',
        ));
    }

    update_option('digibeat_healthcare_pages_v1', 'done');
}
add_action('init', 'digibeat_create_healthcare_pages', 997);

/**
 * Handle the Website Health Check form submission.
 */
function digibeat_handle_health_check() {
    $back = home_url('/website-health-check/');

    $redirect = function ($status, $err = '') use ($back) {
        $args = array('hc' => $status);
        if ($err !== '') {
            $args['hc_err'] = $err;
        }
        wp_safe_redirect(add_query_arg($args, $back) . '#health-check-form');
        exit;
    };

    // 1. Nonce
    if (!isset($_POST['hc_nonce']) || !wp_verify_nonce($_POST['hc_nonce'], 'digibeat_health_check')) {
        $redirect('error', 'nonce');
    }

    // 2. Honeypot: bots fill this in, people never see it
    if (!empty($_POST['hc_company_fax'])) {
        $redirect('success'); // pretend success, send nothing
    }

    // 3. reCAPTCHA v3 (only enforced when a site key is configured in wp-config.php)
    if (function_exists('digibeat_recaptcha_site_key') && digibeat_recaptcha_site_key() !== '') {
        $token = isset($_POST['hc_recaptcha']) ? sanitize_text_field(wp_unslash($_POST['hc_recaptcha'])) : '';
        list($ok) = digibeat_verify_recaptcha_v3($token, 'health_check', 0.5);
        if (!$ok) {
            $redirect('error', 'spam');
        }
    }

    // 4. Sanitise
    $name  = isset($_POST['hc_name'])  ? sanitize_text_field(wp_unslash($_POST['hc_name']))  : '';
    $org   = isset($_POST['hc_org'])   ? sanitize_text_field(wp_unslash($_POST['hc_org']))   : '';
    $site  = isset($_POST['hc_site'])  ? trim(sanitize_text_field(wp_unslash($_POST['hc_site']))) : '';
    $phone = isset($_POST['hc_phone']) ? sanitize_text_field(wp_unslash($_POST['hc_phone'])) : '';
    $email = isset($_POST['hc_email']) ? sanitize_email(wp_unslash($_POST['hc_email']))      : '';

    // Add a scheme if the visitor typed "www.example.com"
    if ($site !== '' && !preg_match('#^https?://#i', $site)) {
        $site = 'https://' . $site;
    }
    $site = esc_url_raw($site);

    // 5. Validate
    $phone_digits = preg_replace('/\D+/', '', $phone);
    $site_host    = $site ? wp_parse_url($site, PHP_URL_HOST) : '';

    if (
        $name === '' || $org === '' || $site === '' || $phone === '' || $email === '' ||
        !is_email($email) ||
        strlen($phone_digits) < 7 || strlen($phone_digits) > 15 ||
        !$site_host || strpos($site_host, '.') === false
    ) {
        $redirect('error', 'invalid');
    }

    // 6. Send via Gmail SMTP
    $to      = array('hello@digibeat.in', 'akabhiinay@gmail.com');
    $subject = 'Website Health Check request: ' . $org;
    $body    = "New Website Health Check request\n\n"
             . "Name: {$name}\n"
             . "Hospital / Clinic: {$org}\n"
             . "Website: {$site}\n"
             . "Phone / WhatsApp: {$phone}\n"
             . "Email: {$email}\n";

    $clean_name  = trim(preg_replace('/[\r\n]+/', ' ', $name));
    $clean_email = trim(preg_replace('/[\r\n]+/', ' ', $email));
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $clean_name . ' <' . $clean_email . '>',
    );

    $hc_from_name = function() {
        return 'Website Health Check';
    };
    add_filter('wp_mail_from_name', $hc_from_name, 20);
    $sent = wp_mail($to, $subject, $body, $headers);
    remove_filter('wp_mail_from_name', $hc_from_name, 20);

    if (!$sent) {
        error_log('[Health Check] wp_mail failed for ' . $email);
        $redirect('error', 'mail');
    }

    // Also send confirmation auto-reply to the visitor / sender
    $visitor_subject = 'We have received your Website Health Check request - Digibeat';
    $visitor_body    = "Hi {$clean_name},\n\n"
                     . "Thank you for requesting a free Website Health Check with Digibeat!\n\n"
                     . "We have received your request for:\n"
                     . "• Hospital / Clinic: {$org}\n"
                     . "• Website: {$site}\n"
                     . "• Phone / WhatsApp: {$phone}\n\n"
                     . "Our team is currently reviewing your website across:\n"
                     . "✓ Speed and mobile responsiveness\n"
                     . "✓ Google search visibility (SEO)\n"
                     . "✓ Appointment & contact journey\n"
                     . "✓ Security and technical health\n\n"
                     . "We will prepare your clear audit report and contact you shortly.\n\n"
                     . "Need to talk to us right away? Feel free to WhatsApp us at +91 95261 57470 or reply directly to this email.\n\n"
                     . "Warm regards,\n"
                     . "Team Digibeat\n"
                     . "hello@digibeat.in | https://digibeat.in\n";
    $visitor_headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: Digibeat <hello@digibeat.in>',
    );
    wp_mail($clean_email, $visitor_subject, $visitor_body, $visitor_headers);

    $redirect('success');
}
add_action('admin_post_nopriv_digibeat_health_check', 'digibeat_handle_health_check');
add_action('admin_post_digibeat_health_check',        'digibeat_handle_health_check');

/**
 * Ensure Rank Math SEO title & description on Front Page are loaded accurately
 */
/**
 * Helper to identify if viewing the /blogs/ listing page
 */
function digibeat_is_blogs_page() {
    if (is_page('blogs') || is_post_type_archive('blog')) {
        return true;
    }
    $req_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $req_clean = preg_replace('#^digibeat/#', '', $req_path);
    return ($req_clean === 'blogs' || $req_clean === 'blog');
}

function digibeat_get_blogs_seo_title() {
    $blogs_page = get_page_by_path('blogs');
    if ($blogs_page) {
        $rm_title = get_post_meta($blogs_page->ID, 'rank_math_title', true);
        if (!empty($rm_title)) {
            return $rm_title;
        }
    }
    $rm_titles = get_option('rank_math_titles');
    if (is_array($rm_titles) && !empty($rm_titles['pt_blog_archive_title'])) {
        return $rm_titles['pt_blog_archive_title'];
    }
    return '';
}

/**
 * Universal Rank Math title resolver across all custom pages & templates
 */
function digibeat_resolve_rank_math_title($default_title = '') {
    // 1. Front page check
    if (is_front_page() || (function_exists('is_home') && is_home())) {
        $front_id = (int) get_option('page_on_front');
        if (!$front_id) {
            $p = get_page_by_path('home');
            if ($p) $front_id = $p->ID;
        }
        if ($front_id) {
            $rm = get_post_meta($front_id, 'rank_math_title', true);
            if (!empty($rm)) return $rm;
        }
    }

    // 2. Queried object (Page, Post, CPT)
    $obj_id = get_queried_object_id();
    if ($obj_id) {
        $rm = get_post_meta($obj_id, 'rank_math_title', true);
        if (!empty($rm)) return $rm;
    }

    // 3. Fallback by URL slug for virtual/template routes (contact, careers, about, clients, testimonials, case-studies, blogs, etc.)
    $req_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $slug = preg_replace('#^digibeat/#', '', $req_path);
    $slug = preg_replace('#^index\.php/#', '', $slug);
    $parts = explode('/', $slug);
    $main_slug = $parts[0] ?? '';

    if (!empty($main_slug)) {
        $page = get_page_by_path($main_slug);
        if ($page) {
            $rm = get_post_meta($page->ID, 'rank_math_title', true);
            if (!empty($rm)) return $rm;
        }
    }

    // 4. Custom post type archive titles from Rank Math settings
    if (is_post_type_archive()) {
        $pt = get_query_var('post_type');
        if ($pt) {
            $rm_titles = get_option('rank_math_titles');
            if (is_array($rm_titles) && !empty($rm_titles['pt_' . $pt . '_archive_title'])) {
                return $rm_titles['pt_' . $pt . '_archive_title'];
            }
        }
    }

    return $default_title;
}

/**
 * Universal Rank Math description resolver across all custom pages & templates
 */
function digibeat_resolve_rank_math_description($default_desc = '') {
    // 1. Front page check
    if (is_front_page() || (function_exists('is_home') && is_home())) {
        $front_id = (int) get_option('page_on_front');
        if (!$front_id) {
            $p = get_page_by_path('home');
            if ($p) $front_id = $p->ID;
        }
        if ($front_id) {
            $rm = get_post_meta($front_id, 'rank_math_description', true);
            if (!empty($rm)) return $rm;
        }
    }

    // 2. Queried object (Page, Post, CPT)
    $obj_id = get_queried_object_id();
    if ($obj_id) {
        $rm = get_post_meta($obj_id, 'rank_math_description', true);
        if (!empty($rm)) return $rm;
    }

    // 3. Fallback by URL slug
    $req_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $slug = preg_replace('#^digibeat/#', '', $req_path);
    $slug = preg_replace('#^index\.php/#', '', $slug);
    $parts = explode('/', $slug);
    $main_slug = $parts[0] ?? '';

    if (!empty($main_slug)) {
        $page = get_page_by_path($main_slug);
        if ($page) {
            $rm = get_post_meta($page->ID, 'rank_math_description', true);
            if (!empty($rm)) return $rm;
        }
    }

    // 4. Custom post type archive description
    if (is_post_type_archive()) {
        $pt = get_query_var('post_type');
        if ($pt) {
            $rm_titles = get_option('rank_math_titles');
            if (is_array($rm_titles) && !empty($rm_titles['pt_' . $pt . '_archive_description'])) {
                return $rm_titles['pt_' . $pt . '_archive_description'];
            }
        }
    }

    return $default_desc;
}

/**
 * Ensure Rank Math SEO title & description on all pages are accurately served
 */
add_filter('pre_get_document_title', function($title) {
    $rm = digibeat_resolve_rank_math_title($title);
    return !empty($rm) ? $rm : $title;
}, 20);

add_filter('rank_math/frontend/title', function($title) {
    $rm = digibeat_resolve_rank_math_title($title);
    return !empty($rm) ? $rm : $title;
}, 20);

add_filter('rank_math/frontend/description', function($desc) {
    $rm = digibeat_resolve_rank_math_description($desc);
    return !empty($rm) ? $rm : $desc;
}, 20);

/**
 * Filter Rank Math meta description & OpenGraph description to eliminate boilerplate localhost text
 */
function digibeat_sanitize_seo_description($desc) {
    if (empty($desc) || strpos($desc, 'localhost') !== false || strpos($desc, 'Suggested text:') !== false) {
        $req = $_SERVER['REQUEST_URI'] ?? '';
        if (is_page('privacy-policy') || is_page('privacy_policy') || preg_match('#privacy[-_]policy#i', $req)) {
            return 'Read our Privacy & Cookie Policy to understand how Digibeat Online Solutions collects, uses, and safeguards your personal information and cookie preferences.';
        }
    }
    return $desc;
}
add_filter('rank_math/frontend/description', 'digibeat_sanitize_seo_description', 25);
add_filter('rank_math/opengraph/facebook/description', 'digibeat_sanitize_seo_description', 25);
add_filter('rank_math/opengraph/twitter/description', 'digibeat_sanitize_seo_description', 25);

/**
 * Preempt 404 for Custom Web Apps before WordPress finalizes 404
 */
add_filter('pre_handle_404', function($preempt, $wp_query) {
    $raw_path  = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $req_clean = preg_replace('#^digibeat/#', '', $raw_path);
    $req_clean = preg_replace('#^index\.php/#', '', $req_clean);

    if (
        $req_clean === 'services/custom-web-apps' ||
        $req_clean === 'custom-web-apps' ||
        preg_match('#(?:services/)?custom-web-apps$#i', $req_clean) ||
        $req_clean === 'services/e-commerce' ||
        $req_clean === 'e-commerce' ||
        preg_match('#(?:services/)?e-commerce$#i', $req_clean) ||
        $req_clean === 'services/mobile-apps' ||
        $req_clean === 'mobile-apps' ||
        $req_clean === 'services/mobile-app-development' ||
        $req_clean === 'mobile-app-development' ||
        preg_match('#(?:services/)?(?:mobile-apps|mobile-app-development)$#i', $req_clean)
    ) {
        $wp_query->is_404 = false;
        $wp_query->is_page = true;
        status_header(200);
        return true;
    }
    return $preempt;
}, 10, 2);

/**
 * Ensure /services/ and /services/custom-web-apps/ pages exist in WordPress DB
 */
function digibeat_ensure_custom_web_apps_page_exists() {
    if (get_option('digibeat_custom_web_apps_page_ensured_v3') === 'done') {
        return;
    }

    // 1. Ensure parent /services/ page exists
    $parent = get_page_by_path('services');
    if (!$parent) {
        $parent = get_page_by_title('Services');
    }
    if (!$parent) {
        $parent_id = wp_insert_post(array(
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_title'     => 'Services',
            'post_name'      => 'services',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
    } else {
        $parent_id = $parent->ID;
        if ($parent->post_status !== 'publish') {
            wp_update_post(array(
                'ID'          => $parent_id,
                'post_status' => 'publish',
            ));
        }
    }

    // 2. Ensure /services/custom-web-apps/ child page exists
    $cwa_page = get_page_by_path('services/custom-web-apps');
    if (!$cwa_page) {
        $cwa_page = get_page_by_path('custom-web-apps');
    }
    if (!$cwa_page) {
        $cwa_page = get_page_by_title('Custom Web Apps');
    }

    if (!$cwa_page) {
        $cwa_id = wp_insert_post(array(
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_title'     => 'Custom Web Apps',
            'post_name'      => 'custom-web-apps',
            'post_parent'    => $parent_id,
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
        if ($cwa_id && !is_wp_error($cwa_id)) {
            update_post_meta($cwa_id, '_wp_page_template', 'services/custom-web-apps.php');
        }
    } else {
        $cwa_id = $cwa_page->ID;
        $updates = array('ID' => $cwa_id);
        $needs_update = false;
        if ($cwa_page->post_status !== 'publish') {
            $updates['post_status'] = 'publish';
            $needs_update = true;
        }
        if ($parent_id && (int)$cwa_page->post_parent !== (int)$parent_id) {
            $updates['post_parent'] = $parent_id;
            $needs_update = true;
        }
        if ($needs_update) {
            wp_update_post($updates);
        }
        update_post_meta($cwa_id, '_wp_page_template', 'services/custom-web-apps.php');
    }

    // Flush rewrite rules so /services/custom-web-apps/ resolves immediately without 404
    flush_rewrite_rules(false);

    update_option('digibeat_custom_web_apps_page_ensured_v3', 'done');
}
add_action('init', 'digibeat_ensure_custom_web_apps_page_exists', 995);

/**
 * Ensure /services/e-commerce/ page exists in WordPress DB
 */
function digibeat_ensure_ecommerce_page_exists() {
    if (get_option('digibeat_ecommerce_page_ensured_v1') === 'done') {
        return;
    }

    $parent = get_page_by_path('services');
    if (!$parent) {
        $parent = get_page_by_title('Services');
    }
    $parent_id = $parent ? $parent->ID : 0;

    $ecom_page = get_page_by_path('services/e-commerce');
    if (!$ecom_page) {
        $ecom_page = get_page_by_path('e-commerce');
    }
    if (!$ecom_page) {
        $ecom_page = get_page_by_title('E-commerce');
    }

    if (!$ecom_page) {
        $ecom_id = wp_insert_post(array(
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_title'     => 'E-commerce',
            'post_name'      => 'e-commerce',
            'post_parent'    => $parent_id,
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
        if ($ecom_id && !is_wp_error($ecom_id)) {
            update_post_meta($ecom_id, '_wp_page_template', 'services/e-commerce.php');
        }
    } else {
        $ecom_id = $ecom_page->ID;
        $updates = array('ID' => $ecom_id);
        $needs_update = false;
        if ($ecom_page->post_status !== 'publish') {
            $updates['post_status'] = 'publish';
            $needs_update = true;
        }
        if ($parent_id && (int)$ecom_page->post_parent !== (int)$parent_id) {
            $updates['post_parent'] = $parent_id;
            $needs_update = true;
        }
        if ($needs_update) {
            wp_update_post($updates);
        }
        update_post_meta($ecom_id, '_wp_page_template', 'services/e-commerce.php');
    }

    flush_rewrite_rules(false);
    update_option('digibeat_ecommerce_page_ensured_v1', 'done');
}
add_action('init', 'digibeat_ensure_ecommerce_page_exists', 996);

/**
 * Ensure /services/mobile-apps/ page exists in WordPress DB
 */
function digibeat_ensure_mobile_apps_page_exists() {
    if (get_option('digibeat_mobile_apps_page_ensured_v1')) {
        return;
    }

    $parent = get_page_by_path('services');
    if (!$parent) {
        $parent = get_page_by_title('Services');
    }
    $parent_id = $parent ? $parent->ID : 0;

    $mob_page = get_page_by_path('services/mobile-apps');
    if (!$mob_page) {
        $mob_page = get_page_by_path('mobile-apps');
    }
    if (!$mob_page) {
        $mob_page = get_page_by_title('Mobile Apps');
    }

    if (!$mob_page) {
        $mob_id = wp_insert_post(array(
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_title'     => 'Mobile Apps',
            'post_name'      => 'mobile-apps',
            'post_parent'    => $parent_id,
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
        if ($mob_id && !is_wp_error($mob_id)) {
            update_post_meta($mob_id, '_wp_page_template', 'services/mobile-apps.php');
        }
    } else {
        $mob_id = $mob_page->ID;
        $updates = array('ID' => $mob_id);
        $needs_update = false;
        if ($mob_page->post_status !== 'publish') {
            $updates['post_status'] = 'publish';
            $needs_update = true;
        }
        if ($parent_id && (int)$mob_page->post_parent !== (int)$parent_id) {
            $updates['post_parent'] = $parent_id;
            $needs_update = true;
        }
        if ($needs_update) {
            wp_update_post($updates);
        }
        update_post_meta($mob_id, '_wp_page_template', 'services/mobile-apps.php');
    }

    flush_rewrite_rules(false);
    update_option('digibeat_mobile_apps_page_ensured_v1', 'done');
}
add_action('init', 'digibeat_ensure_mobile_apps_page_exists', 997);

/**
 * Ensure /services/seo/ page exists in WordPress DB
 */
function digibeat_ensure_seo_page_exists() {
    if (get_option('digibeat_seo_page_ensured_v1')) {
        return;
    }

    $parent = get_page_by_path('services');
    if (!$parent) {
        $parent = get_page_by_title('Services');
    }
    $parent_id = $parent ? $parent->ID : 0;

    $seo_page = get_page_by_path('services/seo');
    if (!$seo_page) {
        $seo_page = get_page_by_path('seo');
    }
    if (!$seo_page) {
        $seo_page = get_page_by_title('SEO');
    }

    if (!$seo_page) {
        $seo_id = wp_insert_post(array(
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_title'     => 'SEO & GEO',
            'post_name'      => 'seo',
            'post_parent'    => $parent_id,
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
        if ($seo_id && !is_wp_error($seo_id)) {
            update_post_meta($seo_id, '_wp_page_template', 'services/seo.php');
        }
    } else {
        $seo_id = $seo_page->ID;
        $updates = array('ID' => $seo_id);
        $needs_update = false;
        if ($seo_page->post_status !== 'publish') {
            $updates['post_status'] = 'publish';
            $needs_update = true;
        }
        if ($parent_id && (int)$seo_page->post_parent !== (int)$parent_id) {
            $updates['post_parent'] = $parent_id;
            $needs_update = true;
        }
        if ($needs_update) {
            wp_update_post($updates);
        }
        update_post_meta($seo_id, '_wp_page_template', 'services/seo.php');
    }

    flush_rewrite_rules(false);
    update_option('digibeat_seo_page_ensured_v1', 'done');
}
add_action('init', 'digibeat_ensure_seo_page_exists', 996);

/**
 * Ensure /services/social-media/ page exists in WordPress DB
 */
function digibeat_ensure_social_media_page_exists() {
    if (get_option('digibeat_smm_page_ensured_v1')) {
        return;
    }

    $parent = get_page_by_path('services');
    if (!$parent) {
        $parent = get_page_by_title('Services');
    }
    $parent_id = $parent ? $parent->ID : 0;

    $smm_page = get_page_by_path('services/social-media');
    if (!$smm_page) {
        $smm_page = get_page_by_path('social-media');
    }
    if (!$smm_page) {
        $smm_page = get_page_by_title('Social Media');
    }

    if (!$smm_page) {
        $smm_id = wp_insert_post(array(
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_title'     => 'Social Media Management & Meta Ads',
            'post_name'      => 'social-media',
            'post_parent'    => $parent_id,
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
        if ($smm_id && !is_wp_error($smm_id)) {
            update_post_meta($smm_id, '_wp_page_template', 'services/social-media.php');
        }
    } else {
        $smm_id = $smm_page->ID;
        $updates = array('ID' => $smm_id);
        $needs_update = false;
        if ($smm_page->post_status !== 'publish') {
            $updates['post_status'] = 'publish';
            $needs_update = true;
        }
        if ($parent_id && (int)$smm_page->post_parent !== (int)$parent_id) {
            $updates['post_parent'] = $parent_id;
            $needs_update = true;
        }
        if ($needs_update) {
            wp_update_post($updates);
        }
        update_post_meta($smm_id, '_wp_page_template', 'services/social-media.php');
    }

    flush_rewrite_rules(false);
    update_option('digibeat_smm_page_ensured_v1', 'done');
}
add_action('init', 'digibeat_ensure_social_media_page_exists', 995);

/**
 * Ensure /services/google-ads/ page exists in WordPress DB
 */
function digibeat_ensure_google_ads_page_exists() {
    if (get_option('digibeat_gad_page_ensured_v1')) {
        return;
    }

    $parent = get_page_by_path('services');
    if (!$parent) {
        $parent = get_page_by_title('Services');
    }
    $parent_id = $parent ? $parent->ID : 0;

    $gad_page = get_page_by_path('services/google-ads');
    if (!$gad_page) {
        $gad_page = get_page_by_path('google-ads');
    }
    if (!$gad_page) {
        $gad_page = get_page_by_title('Google Ads');
    }

    if (!$gad_page) {
        $gad_id = wp_insert_post(array(
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_title'     => 'Google Ads Management',
            'post_name'      => 'google-ads',
            'post_parent'    => $parent_id,
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
        if ($gad_id && !is_wp_error($gad_id)) {
            update_post_meta($gad_id, '_wp_page_template', 'services/google-ads.php');
        }
    } else {
        $gad_id = $gad_page->ID;
        $updates = array('ID' => $gad_id);
        $needs_update = false;
        if ($gad_page->post_status !== 'publish') {
            $updates['post_status'] = 'publish';
            $needs_update = true;
        }
        if ($parent_id && (int)$gad_page->post_parent !== (int)$parent_id) {
            $updates['post_parent'] = $parent_id;
            $needs_update = true;
        }
        if ($needs_update) {
            wp_update_post($updates);
        }
        update_post_meta($gad_id, '_wp_page_template', 'services/google-ads.php');
    }

    flush_rewrite_rules(false);
    update_option('digibeat_gad_page_ensured_v1', 'done');
}
add_action('init', 'digibeat_ensure_google_ads_page_exists', 994);

/**
 * Ensure /services/branding/ page exists in WordPress DB
 */
function digibeat_ensure_branding_page_exists() {
    if (get_option('digibeat_brd_page_ensured_v1')) {
        return;
    }

    $parent = get_page_by_path('services');
    if (!$parent) {
        $parent = get_page_by_title('Services');
    }
    $parent_id = $parent ? $parent->ID : 0;

    $brd_page = get_page_by_path('services/branding');
    if (!$brd_page) {
        $brd_page = get_page_by_path('branding');
    }
    if (!$brd_page) {
        $brd_page = get_page_by_title('Branding');
    }

    if (!$brd_page) {
        $brd_id = wp_insert_post(array(
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_title'     => 'Branding & Logo Design',
            'post_name'      => 'branding',
            'post_parent'    => $parent_id,
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
        if ($brd_id && !is_wp_error($brd_id)) {
            update_post_meta($brd_id, '_wp_page_template', 'services/branding.php');
        }
    } else {
        $brd_id = $brd_page->ID;
        $updates = array('ID' => $brd_id);
        $needs_update = false;
        if ($brd_page->post_status !== 'publish') {
            $updates['post_status'] = 'publish';
            $needs_update = true;
        }
        if ($parent_id && (int)$brd_page->post_parent !== (int)$parent_id) {
            $updates['post_parent'] = $parent_id;
            $needs_update = true;
        }
        if ($needs_update) {
            wp_update_post($updates);
        }
        update_post_meta($brd_id, '_wp_page_template', 'services/branding.php');
    }

    flush_rewrite_rules(false);
    update_option('digibeat_brd_page_ensured_v1', 'done');
}
add_action('init', 'digibeat_ensure_branding_page_exists', 993);

/**
 * Ensure /services/website-maintenance/ page exists in WordPress DB
 */
function digibeat_ensure_website_maintenance_page_exists() {
    if (get_option('digibeat_wmc_page_ensured_v1')) {
        return;
    }

    $parent = get_page_by_path('services');
    if (!$parent) {
        $parent = get_page_by_title('Services');
    }
    $parent_id = $parent ? $parent->ID : 0;

    $wmc_page = get_page_by_path('services/website-maintenance');
    if (!$wmc_page) {
        $wmc_page = get_page_by_path('website-maintenance');
    }
    if (!$wmc_page) {
        $wmc_page = get_page_by_title('Website Maintenance');
    }

    if (!$wmc_page) {
        $wmc_id = wp_insert_post(array(
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_title'     => 'Website Maintenance (Care Plan)',
            'post_name'      => 'website-maintenance',
            'post_parent'    => $parent_id,
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
        if ($wmc_id && !is_wp_error($wmc_id)) {
            update_post_meta($wmc_id, '_wp_page_template', 'services/website-maintenance.php');
        }
    } else {
        $wmc_id = $wmc_page->ID;
        $updates = array('ID' => $wmc_id);
        $needs_update = false;
        if ($wmc_page->post_status !== 'publish') {
            $updates['post_status'] = 'publish';
            $needs_update = true;
        }
        if ($parent_id && (int)$wmc_page->post_parent !== (int)$parent_id) {
            $updates['post_parent'] = $parent_id;
            $needs_update = true;
        }
        if ($needs_update) {
            wp_update_post($updates);
        }
        update_post_meta($wmc_id, '_wp_page_template', 'services/website-maintenance.php');
    }

    flush_rewrite_rules(false);
    update_option('digibeat_wmc_page_ensured_v1', 'done');
}
add_action('init', 'digibeat_ensure_website_maintenance_page_exists', 992);

/**
 * Ensure /services/hosting-email/ page exists in WordPress DB
 */
function digibeat_ensure_hosting_email_page_exists() {
    if (get_option('digibeat_hse_page_ensured_v1')) {
        return;
    }

    $parent = get_page_by_path('services');
    if (!$parent) {
        $parent = get_page_by_title('Services');
    }
    $parent_id = $parent ? $parent->ID : 0;

    $hse_page = get_page_by_path('services/hosting-email');
    if (!$hse_page) {
        $hse_page = get_page_by_path('hosting-email');
    }
    if (!$hse_page) {
        $hse_page = get_page_by_title('Hosting & Email');
    }

    if (!$hse_page) {
        $hse_id = wp_insert_post(array(
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_title'     => 'Hosting & Email',
            'post_name'      => 'hosting-email',
            'post_parent'    => $parent_id,
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
        if ($hse_id && !is_wp_error($hse_id)) {
            update_post_meta($hse_id, '_wp_page_template', 'services/hosting-email.php');
        }
    } else {
        $hse_id = $hse_page->ID;
        $updates = array('ID' => $hse_id);
        $needs_update = false;
        if ($hse_page->post_status !== 'publish') {
            $updates['post_status'] = 'publish';
            $needs_update = true;
        }
        if ($parent_id && (int)$hse_page->post_parent !== (int)$parent_id) {
            $updates['post_parent'] = $parent_id;
            $needs_update = true;
        }
        if ($needs_update) {
            wp_update_post($updates);
        }
        update_post_meta($hse_id, '_wp_page_template', 'services/hosting-email.php');
    }

    flush_rewrite_rules(false);
    update_option('digibeat_hse_page_ensured_v1', 'done');
}
add_action('init', 'digibeat_ensure_hosting_email_page_exists', 991);

/**
 * Ensure /sitemap/ page exists in WordPress DB
 */
function digibeat_ensure_sitemap_page_exists() {
    if (get_option('digibeat_sitemap_page_ensured_v1')) {
        return;
    }

    $sm_page = get_page_by_path('sitemap');
    if (!$sm_page) {
        $sm_page = get_page_by_title('Site Map');
    }
    if (!$sm_page) {
        $sm_page = get_page_by_title('Sitemap');
    }

    if (!$sm_page) {
        $sm_id = wp_insert_post(array(
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_title'     => 'Site Map',
            'post_name'      => 'sitemap',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
        if ($sm_id && !is_wp_error($sm_id)) {
            update_post_meta($sm_id, '_wp_page_template', 'sitemap.php');
        }
    } else {
        $sm_id = $sm_page->ID;
        if ($sm_page->post_status !== 'publish') {
            wp_update_post(array(
                'ID'          => $sm_id,
                'post_status' => 'publish',
            ));
        }
        update_post_meta($sm_id, '_wp_page_template', 'sitemap.php');
    }

    flush_rewrite_rules(false);
    update_option('digibeat_sitemap_page_ensured_v1', 'done');
}
add_action('init', 'digibeat_ensure_sitemap_page_exists', 992);

/**
 * Ensure /terms-and-conditions/ page exists in WordPress DB
 */
function digibeat_ensure_terms_page_exists() {
    if (get_option('digibeat_terms_page_ensured_v1')) {
        return;
    }

    $tc_page = get_page_by_path('terms-and-conditions');
    if (!$tc_page) {
        $tc_page = get_page_by_path('terms');
    }
    if (!$tc_page) {
        $tc_page = get_page_by_title('Terms and Conditions');
    }

    if (!$tc_page) {
        $tc_id = wp_insert_post(array(
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'post_title'     => 'Terms and Conditions',
            'post_name'      => 'terms-and-conditions',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        ));
        if ($tc_id && !is_wp_error($tc_id)) {
            update_post_meta($tc_id, '_wp_page_template', 'terms-and-conditions.php');
        }
    } else {
        $tc_id = $tc_page->ID;
        if ($tc_page->post_status !== 'publish') {
            wp_update_post(array(
                'ID'          => $tc_id,
                'post_status' => 'publish',
            ));
        }
        update_post_meta($tc_id, '_wp_page_template', 'terms-and-conditions.php');
    }

    flush_rewrite_rules(false);
    update_option('digibeat_terms_page_ensured_v1', 'done');
}
add_action('init', 'digibeat_ensure_terms_page_exists', 993);


/**
 * ─── Security HTTP Headers ───────────────────────────────────────────
 * 1. X-Content-Type-Options / X-Frame-Options / Referrer-Policy  (no risk)
 * 2. HSTS  max-age=300 (5 min) — raise to 31536000 after a day of testing
 * 3. CSP   Report-Only — fix violations, then switch to enforcing later
 */
function digibeat_security_headers() {
    header_remove('X-Powered-By');

    // ── Low-risk headers ──
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');

    // ── HSTS — only on HTTPS ──
    if (is_ssl() || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')) {
        header('Strict-Transport-Security: max-age=300; includeSubDomains');
    }

    // ── Content-Security-Policy (Report-Only) ──
    $csp  = "default-src 'self'; ";
    $csp .= "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://unpkg.com https://www.google.com https://www.gstatic.com; ";
    $csp .= "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; ";
    $csp .= "font-src 'self' https://fonts.gstatic.com data:; ";
    $csp .= "img-src 'self' data: https:; ";
    $csp .= "connect-src 'self' https://www.google.com https://fonts.googleapis.com https://fonts.gstatic.com; ";
    $csp .= "frame-src 'self' https://www.google.com; ";
    $csp .= "object-src 'none'; ";
    $csp .= "base-uri 'self'; ";
    $csp .= "form-action 'self';";
    header('Content-Security-Policy-Report-Only: ' . $csp);
}
add_action('send_headers', 'digibeat_security_headers');




