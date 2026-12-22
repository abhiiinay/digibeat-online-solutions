md<?php
/**
 * careers.php
 * "Careers at Digibeat" page — v7 (light job cards, consent tick box, mobile fixes).
 *
 * Hero with banner (optional team photo: $cr_hero_image) → open roles as
 * job cards with team tabs → "Why work with us" band → closing banner
 * with "Send your CV". Roles live in the $cr_roles array below.
 *
 * Job applications: "Apply now" opens a pop-up with the job details and an
 * application form (name, email, phone, CV upload, where they saw us,
 * consent tick box). Submissions are checked and emailed with the CV
 * attached. Set the inbox in $cr_jobs_email below.
 */

$active_page = 'careers';

/* =====================================================================
 * JOB APPLICATION FORM — settings
 * ===================================================================== */

// Where applications are emailed. Change this to your careers / HR inbox,
// e.g. 'careers@yourdomain.com'. Defaults to the WordPress admin email.
$cr_jobs_email = 'akabhiinay@gmail.com';

// CV rules (also shown to applicants and checked in the browser)
$cr_cv_max_bytes = 150 * 1024; // 150KB
$cr_cv_exts      = ['pdf', 'doc', 'docx'];

// "Where all have you seen Digibeat?" options
$cr_seen_options = [
    'Google search',
    'LinkedIn',
    'Instagram',
    'Facebook',
    'Job portal (Naukri, Indeed…)',
    'Friend or referral',
    'Our website',
    'Other',
];

/* =====================================================================
 * PAGE CONTENT — teams and open roles
 * Add, remove or edit roles here; the job cards, team tabs, counts and
 * the banner update by themselves.
 * ===================================================================== */

// Photo used as the hero section background (e.g. your team at work).
// Leave empty ('') for a plain white hero.
// $cr_hero_image = get_template_directory_uri() . '/assets/images/careers-team.webp';
$cr_hero_image = ('');

$cr_teams = [
    'Development'  => ['color' => '#5546e8', 'icon' => '<path d="m16 18 6-6-6-6"/><path d="m8 6-6 6 6 6"/>'],
    'Design'       => ['color' => '#db2777', 'icon' => '<path d="m12 19 7-7 3 3-7 7-3-3z"/><path d="m18 13-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="m2 2 7.586 7.586"/><circle cx="11" cy="11" r="2"/>'],
    'Marketing'    => ['color' => '#059669', 'icon' => '<path d="M22 7 13.5 15.5 8.5 10.5 2 17"/><path d="M16 7h6v6"/>'],
    'IT & Support' => ['color' => '#d97706', 'icon' => '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>'],
];

$cr_roles = [
    ['team' => 'Development', 'title' => 'Laravel Developer',   'mode' => 'On-site', 'exp' => '1–3 years experience',
     'desc' => 'Skilled in HTML, CSS, JavaScript, and modern frameworks like React or Vue; strong at turning designs into responsive interfaces.'],
    ['team' => 'Development', 'title' => 'WordPress Developer', 'mode' => 'On-site', 'exp' => '1–2 years experience',
     'desc' => 'Can build, customize, and maintain websites using themes, plugins, and custom code when needed.'],
    // ['team' => 'Design', 'title' => 'UI/UX Designer', 'mode' => 'On-site', 'exp' => '0–2 years experience',
    //  'desc' => 'Strong in Figma/Adobe XD, crafting intuitive interfaces and brand-aligned user experiences.'],
    ['team' => 'Design',      'title' => 'Graphic Designer',    'mode' => 'On-site', 'exp' => '0–3 years experience',
     'desc' => 'Creates brand visuals, social media creatives, banners, and marketing material using Adobe Suite or Canva.'],
    ['team' => 'Marketing',   'title' => 'Digital Marketing Executive', 'mode' => 'On-site', 'exp' => '0–2 years experience',
     'desc' => 'Manages social media, SEO, campaigns, and analytics; data-driven with strong communication and content skills.'],
    ['team' => 'Marketing',   'title' => 'SEO Specialist',      'mode' => 'On-site', 'exp' => '1–3 years experience',
     'desc' => 'Expert in keyword research, on-page and off-page optimization, technical audits, and analytics reporting.'],
    ['team' => 'Marketing',   'title' => 'Content Writer',      'mode' => 'On-site', 'exp' => '0–2 years experience',
     'desc' => 'Crafts engaging content for blogs, websites, ads, and social media with a focus on clarity and creativity.'],
    ['team' => 'IT & Support','title' => 'IT Support Technician','mode' => 'On-site',         'exp' => '0–2 years experience',
     'desc' => 'Handles basic IT troubleshooting, system setup, hosting support, and technical assistance for clients.'],
];

$cr_why = [
    ['text' => 'A supportive and growth-oriented work culture', 'icon' => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/>'],
    ['text' => 'Opportunities to work on real projects that make a difference', 'icon' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4 12 14.01l-3-3"/>'],
    ['text' => 'Exposure to modern tools, technologies, and creative processes', 'icon' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/>'],
    ['text' => 'A flexible work environment with continuous learning', 'icon' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'],
    ['text' => 'A chance to be part of a passionate, friendly team', 'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
    ['text' => 'Room to experiment, take ownership, and grow your career', 'icon' => '<path d="M12 2v4"/><path d="m16.24 7.76 2.83-2.83"/><path d="M18 12h4"/><path d="m16.24 16.24 2.83 2.83"/><path d="M12 18v4"/><path d="m4.93 19.07 2.83-2.83"/><path d="M2 12h4"/><path d="m4.93 4.93 2.83 2.83"/>'],
];

// Counts used in the banner and tabs
$cr_team_counts = [];
foreach ($cr_roles as $r) { $cr_team_counts[$r['team']] = ($cr_team_counts[$r['team']] ?? 0) + 1; }
$cr_open_count = count($cr_roles);

// One role from each of the first three teams, shown as tickets on the banner
$cr_banner_roles = [];
foreach ($cr_roles as $r) {
    if (!isset($cr_banner_roles[$r['team']])) $cr_banner_roles[$r['team']] = $r;
    if (count($cr_banner_roles) === 3) break;
}

/* =====================================================================
 * JOB APPLICATION FORM — handles the submission
 * Runs before any HTML is sent. Field names start with "cr_" because
 * WordPress treats plain names like "name" as its own query variables
 * (posting a field called "name" to a page gives a 404).
 * ===================================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cr_apply'])) {

    $cr_is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

    $cr_reply = function ($ok, $message, $errors = []) use ($cr_is_ajax) {
        if ($cr_is_ajax) {
            if ($ok) {
                wp_send_json_success(['message' => $message]);
            }
            wp_send_json_error(['message' => $message, 'errors' => $errors], 400);
        }
        // Browser without JavaScript: back to the page with a notice
        wp_safe_redirect(add_query_arg('cr_applied', $ok ? '1' : '0', get_permalink()) . '#cr-openings');
        exit;
    };

    // 1. Security check (stops forged submissions)
    $cr_nonce = isset($_POST['cr_nonce']) ? sanitize_text_field(wp_unslash($_POST['cr_nonce'])) : '';
    if (!wp_verify_nonce($cr_nonce, 'cr_apply')) {
        $cr_reply(false, 'This form has expired. Please refresh the page and try again.');
    }

    // 2. Spam trap: real people never fill this hidden field
    if (!empty($_POST['cr_website'])) {
        $cr_reply(true, 'Thank you. Your application has been sent.');
    }

    // 3. Read and clean the fields
    $cr_name  = sanitize_text_field(wp_unslash($_POST['cr_name']  ?? ''));
    $cr_email = sanitize_email(wp_unslash($_POST['cr_email'] ?? ''));
    $cr_phone = sanitize_text_field(wp_unslash($_POST['cr_phone'] ?? ''));
    $cr_role  = mb_substr(sanitize_text_field(wp_unslash($_POST['cr_role'] ?? '')), 0, 120);
    $cr_team  = mb_substr(sanitize_text_field(wp_unslash($_POST['cr_team'] ?? '')), 0, 80);
    $cr_seen  = isset($_POST['cr_seen']) && is_array($_POST['cr_seen'])
        ? array_values(array_intersect(array_map('sanitize_text_field', wp_unslash($_POST['cr_seen'])), $cr_seen_options))
        : [];

    $cr_errors = [];
    if ($cr_name === '' || mb_strlen($cr_name) < 2) {
        $cr_errors['cr_name'] = 'Please enter your full name.';
    }
    if (!is_email($cr_email)) {
        $cr_errors['cr_email'] = 'Please enter a valid email address.';
    }
    $cr_phone_digits = preg_replace('/\D+/', '', $cr_phone);
    if (strlen($cr_phone_digits) < 7 || strlen($cr_phone_digits) > 15) {
        $cr_errors['cr_phone'] = 'Please enter a valid phone number.';
    }
    if ($cr_role === '') {
        $cr_errors['cr_role'] = 'Please choose a role from the list.';
    }
    if (empty($_POST['cr_consent'])) {
        $cr_errors['cr_consent'] = 'Please tick the box to continue.';
    }

    // 4. Check the CV
    $cr_file = $_FILES['cr_cv'] ?? null;
    $cr_cv_ext = '';
    if (!$cr_file || !isset($cr_file['error']) || $cr_file['error'] === UPLOAD_ERR_NO_FILE) {
        $cr_errors['cr_cv'] = 'Please upload your CV.';
    } elseif ($cr_file['error'] === UPLOAD_ERR_INI_SIZE || $cr_file['error'] === UPLOAD_ERR_FORM_SIZE || $cr_file['size'] > $cr_cv_max_bytes) {
        $cr_errors['cr_cv'] = 'Your CV is larger than 150KB. Please upload a smaller file.';
    } elseif ($cr_file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($cr_file['tmp_name'])) {
        $cr_errors['cr_cv'] = 'The upload failed. Please try again.';
    } else {
        // Checks the real file contents, not just the name
        $cr_check  = wp_check_filetype_and_ext($cr_file['tmp_name'], $cr_file['name']);
        $cr_cv_ext = strtolower((string) ($cr_check['ext'] ?? ''));
        if (!in_array($cr_cv_ext, $cr_cv_exts, true)) {
            $cr_errors['cr_cv'] = 'Please upload a PDF, DOC or DOCX file.';
        }
    }

    if ($cr_errors) {
        $cr_reply(false, 'Please check the highlighted fields.', $cr_errors);
    }

    // 5. Keep a temporary copy inside wp-content/uploads/cr-tmp (avoids /tmp open_basedir issues)
    $cr_upload  = wp_upload_dir();
    $cr_tmp_dir = (!empty($cr_upload['basedir']) && wp_mkdir_p(trailingslashit($cr_upload['basedir']) . 'cr-tmp'))
        ? trailingslashit($cr_upload['basedir']) . 'cr-tmp'
        : get_temp_dir();
    $cr_tmp_name = wp_unique_filename($cr_tmp_dir, sanitize_file_name('CV-' . $cr_name . '.' . $cr_cv_ext));
    $cr_tmp_path = trailingslashit($cr_tmp_dir) . $cr_tmp_name;
    if (!move_uploaded_file($cr_file['tmp_name'], $cr_tmp_path) || !is_readable($cr_tmp_path)) {
        $cr_reply(false, 'We couldn’t process your CV. Please try again.');
    }

    // 6. Email it
    $cr_subject = 'Job application: ' . $cr_role . ' — ' . $cr_name;
    $cr_rows = [
        'Role'                 => $cr_role . ($cr_team ? ' (' . $cr_team . ')' : ''),
        'Full name'            => $cr_name,
        'Email'                => $cr_email,
        'Phone'                => $cr_phone,
        'Where they saw us'    => $cr_seen ? implode(', ', $cr_seen) : '—',
        'Consent given'        => 'Yes',
        // Always Indian time (IST), even if WordPress's own timezone setting is left on UTC
        'Submitted'            => wp_date('j M Y, g:i a', null, new DateTimeZone('Asia/Kolkata')) . ' IST',
    ];
    $cr_body = '<h2 style="font-family:Arial,sans-serif;margin:0 0 16px;">New job application</h2>'
        . '<table cellpadding="8" style="font-family:Arial,sans-serif;font-size:14px;border-collapse:collapse;">';
    foreach ($cr_rows as $cr_label => $cr_value) {
        $cr_body .= '<tr><td style="color:#5b6172;border-bottom:1px solid #e5e7f0;">' . esc_html($cr_label) . '</td>'
            . '<td style="border-bottom:1px solid #e5e7f0;"><strong>' . esc_html($cr_value) . '</strong></td></tr>';
    }
    $cr_body .= '</table><p style="font-family:Arial,sans-serif;font-size:13px;color:#5b6172;">The CV is attached. Reply to this email to contact the applicant.</p>';

    $cr_reply_name = trim(preg_replace('/[\r\n<>",]+/', ' ', $cr_name));
    $cr_headers = [
        'Content-Type: text/html; charset=UTF-8',
        'Reply-To: ' . $cr_reply_name . ' <' . $cr_email . '>',
    ];

    $cr_from_name = function () {
        return 'Job Application';
    };
    add_filter('wp_mail_from_name', $cr_from_name, 20);

    $cr_mail_err = '';
    $cr_on_mail_fail = function ($wp_error) use (&$cr_mail_err) {
        if (is_wp_error($wp_error)) {
            $cr_mail_err = $wp_error->get_error_message();
        }
    };
    add_action('wp_mail_failed', $cr_on_mail_fail);
    $cr_sent = wp_mail($cr_jobs_email, $cr_subject, $cr_body, $cr_headers, [$cr_tmp_path]);
    remove_action('wp_mail_failed', $cr_on_mail_fail);
    remove_filter('wp_mail_from_name', $cr_from_name, 20);
    @unlink($cr_tmp_path);

    if (!$cr_sent) {
        $cr_log_line = '[' . gmdate('Y-m-d H:i:s') . ' UTC] [Careers Apply] wp_mail failed for ' . $cr_email . ' | SMTP_PASS defined: ' . (defined('DIGIBEAT_SMTP_PASS') && DIGIBEAT_SMTP_PASS !== '' ? 'yes' : 'no') . ' | Error: ' . $cr_mail_err;
        error_log($cr_log_line);
        @file_put_contents(WP_CONTENT_DIR . '/careers-error.log', $cr_log_line . PHP_EOL, FILE_APPEND);
        $cr_reply(false, 'We couldn’t send your application just now. Please try again in a few minutes, or reach us through the contact page.');
    }
    $cr_reply(true, 'Thank you. Your application has been sent.');
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<?php if (!current_theme_supports('title-tag')): ?>
<title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : 'Careers at Digibeat'; ?></title>
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  /*
   * Hellix is a commercial font (not hosted on Google Fonts), so it's
   * loaded via @font-face. Drop your licensed font files into an
   * "assets/fonts/" folder next to this page (or update the src paths
   * below). Until those files are in place, the browser silently falls
   * back to the sans-serif stack for body copy.
   */
  @font-face {
    font-family: 'Hellix';
    src: url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-Regular.woff2') format('woff2'),
         url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-Regular.woff') format('woff');
    font-weight: 400; font-style: normal; font-display: swap;
  }
  @font-face {
    font-family: 'Hellix';
    src: url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-Medium.woff2') format('woff2'),
         url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-Medium.woff') format('woff');
    font-weight: 500; font-style: normal; font-display: swap;
  }
  @font-face {
    font-family: 'Hellix';
    src: url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-SemiBold.woff2') format('woff2'),
         url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-SemiBold.woff') format('woff');
    font-weight: 600; font-style: normal; font-display: swap;
  }
  @font-face {
    font-family: 'Hellix';
    src: url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-Bold.woff2') format('woff2'),
         url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-Bold.woff') format('woff');
    font-weight: 700; font-style: normal; font-display: swap;
  }

  *, *::before, *::after { box-sizing: border-box; }

  :root {
    --cr-bg: #ffffff;
    --cr-panel: #f7f7fb;
    --cr-ink: #1a1a2e;
    --cr-muted: #5b6172;
    --cr-line: #e5e7f0;
    --cr-accent: #5546e8;
    --cr-accent-soft: rgba(85,70,232,0.08);
    --cr-accent-soft-strong: rgba(85,70,232,0.14);
    --cr-header-h: 76px;
    --cr-font-heading: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --cr-font-body: 'Hellix', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  }

  html { scroll-behavior: smooth; }

  html, body {
    max-width: 100%;
    overflow-x: hidden;
    background: var(--cr-bg);
    color: var(--cr-ink);
    font-family: var(--cr-font-body);
  }

  body { margin: 0; padding-top: var(--cr-header-h); }

  /* Headings across the page use Inter */
  h1, h2, h3, h4, h5, h6 { font-family: var(--cr-font-heading); }

  /* Fixed navbar wrapper (contains header.php output) */
  #cr-header-wrap {
    position: fixed; top: 0; left: 0; width: 100%; z-index: 1000;
    background: var(--cr-bg); border-bottom: 1px solid var(--cr-line);
  }

  img, svg { max-width: 100%; height: auto; }

  .cr-section { width: 100%; max-width: 1000px; margin: 0 auto; padding: 0 32px; }

  /* =================================================================
     CAREERS — modern layout
     ================================================================= */
  .cr-wrap { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 32px; }

  /* Safety net: wrap long/unbroken strings on narrow screens */
  .cr-hero2 h1, .cr-hero2 p, .cr-role__info h4, .cr-role__meta, .cr-role__desc,
  .cr-why2 h2, .cr-why2 p, .cr-cta2 h2, .cr-cta2 p { overflow-wrap: break-word; }

  /* Buttons */
  .cr-btn-primary,
  .cr-btn-primary2 {
    display: inline-flex; align-items: center; justify-content: center; gap: 10px;
    padding: 16px 28px; border-radius: 999px; border: none; cursor: pointer;
    background: var(--cr-accent); color: #ffffff !important; text-decoration: none !important;
    font-family: var(--cr-font-heading); font-weight: 600; font-size: 15px; line-height: 1;
    transition: background .15s ease, transform .15s ease, box-shadow .15s ease;
    max-width: 100%;
  }
  .cr-btn-primary2 svg { width: 16px; height: 16px; stroke: currentColor; transition: transform .15s ease; }
  .cr-btn-primary:hover, .cr-btn-primary2:hover { background: #4738c9; transform: translateY(-2px); box-shadow: 0 14px 30px -14px rgba(85,70,232,.7); }
  .cr-btn-primary2:hover svg { transform: translateX(3px); }

  .cr-btn-outline {
    display: inline-flex; align-items: center; justify-content: center; gap: 10px;
    padding: 15px 28px; border-radius: 999px; background: transparent; cursor: pointer;
    color: var(--cr-ink); border: 1px solid var(--cr-line); text-decoration: none;
    font-family: var(--cr-font-heading); font-weight: 600; font-size: 14.5px;
    transition: border-color .15s ease, color .15s ease;
    max-width: 100%;
  }
  .cr-btn-outline svg { width: 16px; height: 16px; stroke: currentColor; flex-shrink: 0; }
  .cr-btn-outline:hover { border-color: var(--cr-accent); color: var(--cr-accent); }

  /* ---------- 1. HERO (centered, minimal) ---------- */
  .cr-hero2 { position: relative; overflow: hidden; padding: 104px 0 112px; background-color: #ffffff !important; text-align: center; }
  .cr-hero2::before {
    content: ""; position: absolute; inset: 0; pointer-events: none;
    background-image: radial-gradient(#d5d9e8 1px, transparent 1.3px); background-size: 26px 26px;
    -webkit-mask-image: radial-gradient(ellipse 60% 55% at 50% 38%, #000 0%, transparent 100%);
            mask-image: radial-gradient(ellipse 60% 55% at 50% 38%, #000 0%, transparent 100%);
  }
  /* With a photo: image fills the section, a white wash keeps the text readable.
     (Placed after the dotted-pattern rule above and made more specific, so it wins.) */
  .cr-hero2.cr-hero2--bg { background-size: cover; background-position: center; background-repeat: no-repeat; }
  .cr-hero2.cr-hero2--bg::before {
    background-image:
      radial-gradient(ellipse 60% 55% at 50% 42%, rgba(255,255,255,.7), transparent 75%),
      linear-gradient(180deg, rgba(255,255,255,.62) 0%, rgba(255,255,255,.5) 45%, rgba(255,255,255,.7) 100%);
    background-size: auto; -webkit-mask-image: none; mask-image: none;
  }
  .cr-hero2.cr-hero2--bg h1 { color: var(--cr-ink); text-shadow: 0 2px 20px rgba(255,255,255,.8); }
  .cr-hero2.cr-hero2--bg h1 em { color: #2563EB; }
  .cr-hero2.cr-hero2--bg .cr-hero2__lead { color: #2f3447; }
  .cr-hero2.cr-hero2--bg .cr-link { color: var(--cr-ink); border-bottom-color: rgba(26,26,46,.3); }
  .cr-hero2.cr-hero2--bg .cr-link:hover { color: #2563EB; border-bottom-color: #2563EB; }
  .cr-hero2.cr-hero2--bg .cr-hero2__teams > small { color: #5b6172; }
  .cr-hero2.cr-hero2--bg .cr-hiring { border-color: var(--cr-line); }

  .cr-hero2__inner { position: relative; max-width: 880px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; }

  .cr-hiring {
    display: inline-flex; align-items: center; gap: 10px; margin-bottom: 28px;
    padding: 8px 16px 8px 12px; border-radius: 999px; background: #ffffff;
    border: 1px solid var(--cr-line); box-shadow: 0 6px 18px -12px rgba(26,26,46,.25);
    font-family: var(--cr-font-heading); font-size: 13.5px; font-weight: 600; color: var(--cr-ink);
  }
  .cr-hiring i { position: relative; width: 8px; height: 8px; border-radius: 50%; background: #12b76a; }
  .cr-hiring i::after { content: ""; position: absolute; inset: 0; border-radius: 50%; background: #12b76a; animation: cr-ping 1.8s cubic-bezier(0,0,.2,1) infinite; }
  @keyframes cr-ping { to { transform: scale(2.8); opacity: 0; } }

  .cr-hero2 h1 {
    font-size: clamp(42px, 7.2vw, 84px); font-weight: 800; line-height: 1.02; letter-spacing: -0.045em;
    color: var(--cr-ink); margin: 0 0 26px;
  }
  .cr-hero2 h1 em { font-style: normal; color: #2563EB; }
  .cr-hero2__lead { font-size: 18px; line-height: 1.7; color: var(--cr-muted); max-width: 600px; margin: 0 0 38px; }
  .cr-hero2__actions { display: flex; align-items: center; justify-content: center; gap: 14px 26px; flex-wrap: wrap; }
  .cr-link {
    display: inline-flex; align-items: center; gap: 8px; font-family: var(--cr-font-heading);
    font-weight: 600; font-size: 15px; color: var(--cr-ink); text-decoration: none;
    border-bottom: 2px solid var(--cr-line); padding-bottom: 3px; transition: border-color .15s ease, color .15s ease;
  }
  .cr-link:hover { color: var(--cr-accent); border-color: var(--cr-accent); }

  /* Team chips (click to filter the openings) */
  .cr-hero2__teams { margin-top: 64px; display: flex; flex-direction: column; align-items: center; gap: 16px; }
  .cr-hero2__teams > small { font-family: var(--cr-font-heading); font-size: 12.5px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: #8b90a3; }
  .cr-hero2__chips { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; }
  .cr-chip2 {
    display: inline-flex; align-items: center; gap: 10px; padding: 10px 18px 10px 10px; border-radius: 999px;
    background: #ffffff; border: 1px solid var(--cr-line); color: var(--cr-ink); text-decoration: none !important;
    font-family: var(--cr-font-heading); font-size: 14.5px; font-weight: 600;
    box-shadow: 0 8px 20px -16px rgba(26,26,46,.35);
    transition: transform .25s cubic-bezier(.16,1,.3,1), border-color .2s ease, box-shadow .25s ease;
  }
  .cr-chip2 i { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; background: color-mix(in srgb, var(--team) 14%, #ffffff); color: var(--team); }
  .cr-chip2 svg { width: 16px; height: 16px; stroke: currentColor; }
  .cr-chip2:hover { transform: translateY(-3px); border-color: var(--team); box-shadow: 0 16px 28px -18px color-mix(in srgb, var(--team) 70%, transparent); }


  /* ---------- 2. OPEN ROLES ---------- */
  .cr-openings2 { padding: 100px 0 110px; background: #ffffff; border-top: 1px solid var(--cr-line); scroll-margin-top: var(--cr-header-h); }
  .cr-openings2__head { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px 48px; flex-wrap: wrap; margin-bottom: 36px; }
  .cr-openings2__head h2 { font-size: clamp(32px, 4.4vw, 52px); font-weight: 800; line-height: 1.05; letter-spacing: -0.035em; color: var(--cr-ink); margin: 0 0 12px; }
  .cr-openings2__head p { margin: 0; font-size: 16.5px; color: var(--cr-muted); }

  .cr-tabs { display: flex; flex-wrap: wrap; gap: 8px; }
  .cr-tab {
    display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; border-radius: 999px; cursor: pointer;
    background: #ffffff; border: 1px solid var(--cr-line); color: var(--cr-ink);
    font-family: var(--cr-font-heading); font-size: 14px; font-weight: 600;
    transition: background .15s ease, border-color .15s ease, color .15s ease;
  }
  .cr-tab span { display: inline-grid; place-items: center; min-width: 22px; height: 22px; padding: 0 6px; border-radius: 999px; background: var(--cr-panel); font-size: 12px; color: var(--cr-muted); }
  .cr-tab:hover { border-color: var(--cr-accent); }
  .cr-tab.is-active { background: var(--cr-ink); border-color: var(--cr-ink); color: #fff; }
  .cr-tab.is-active span { background: rgba(255,255,255,.16); color: #fff; }

  /* Job rows (one per role) — light cards with a team-coloured accent bar */
  .cr-jobs { display: flex; flex-direction: column; gap: 14px; }
  .cr-role {
    position: relative; display: grid; grid-template-columns: minmax(0, 1fr) auto;
    grid-template-areas: "top top" "info action"; gap: 14px 28px; align-items: end;
    padding: 26px 30px; border-radius: 18px; color: var(--cr-ink);
    background: #ffffff;
    border: 1px solid var(--cr-line);
    box-shadow: 0 10px 26px -22px rgba(26,26,46,.25);
    transition: border-color .25s ease, transform .35s cubic-bezier(.16,1,.3,1), box-shadow .35s cubic-bezier(.16,1,.3,1);
  }
  .cr-role:hover { border-color: color-mix(in srgb, var(--team) 55%, #ffffff); transform: translateY(-3px); box-shadow: 0 24px 44px -26px color-mix(in srgb, var(--team) 55%, transparent); }
  .cr-role.is-hidden, .cr-role[hidden] { display: none !important; }
  .cr-role.is-in { animation: cr-card-in .45s cubic-bezier(.16,1,.3,1) both; }
  @keyframes cr-card-in { from { opacity: 0; transform: translateY(12px); } }
  .cr-role__top { grid-area: top; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
  .cr-role__team {
    display: inline-block; padding: 5px 12px; border-radius: 999px;
    font-family: var(--cr-font-heading); font-size: 12.5px; font-weight: 600;
    color: var(--team); background: color-mix(in srgb, var(--team) 12%, #ffffff);
  }
  .cr-role__date { font-size: 15px; color: var(--cr-muted); white-space: nowrap; }
  .cr-role__info { grid-area: info; min-width: 0; }
  .cr-role__info h4 { font-family: var(--cr-font-heading); font-size: 24px; font-weight: 700; letter-spacing: -0.015em; color: var(--cr-ink); margin: 0 0 14px; }
  .cr-role__meta { display: flex; flex-wrap: wrap; align-items: center; gap: 4px 10px; margin: 0; font-size: 15px; color: var(--cr-ink); }
  .cr-role__meta b { font-weight: 500; color: inherit; background: none; padding: 0; }
  .cr-role__desc { font-size: 14px; color: var(--cr-muted); margin: 10px 0 0; line-height: 1.65; max-width: 72ch; }
  .cr-role__foot { grid-area: action; display: flex; align-items: flex-end; }
  .cr-role__apply {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 13px 26px; border-radius: 12px;
    background: var(--cr-accent); color: #fff !important; text-decoration: none !important;
    font-family: var(--cr-font-heading); font-size: 15px; font-weight: 600; white-space: nowrap;
    transition: background .2s ease, transform .15s ease;
  }
  .cr-role__apply svg { width: 14px; height: 14px; stroke: currentColor; transition: transform .15s ease; }
  .cr-role__apply:hover { background: #4738c9; }
  .cr-role__apply:hover svg { transform: translateX(3px); }
  .cr-openings__head { display: none; } /* old heading styles no longer used */

  /* ---------- 3. WHY WORK WITH US ---------- */
  .cr-why2 { position: relative; overflow: hidden; background: #ffffff !important; color: var(--cr-ink); padding: 110px 0; border-top: 1px solid var(--cr-line); }
  .cr-why2__grid-wrap { display: grid; grid-template-columns: minmax(0, .9fr) minmax(0, 1.4fr); gap: 64px; align-items: start; }
  .cr-why2__head { position: sticky; top: calc(var(--cr-header-h) + 30px); }
  .cr-why2__badge { display: inline-grid; place-items: center; width: 52px; height: 52px; border-radius: 14px; background: var(--cr-accent-soft-strong); margin-bottom: 22px; }
  .cr-why2__badge svg { width: 24px; height: 24px; stroke: var(--cr-accent); }
  .cr-why2 h2 { font-size: clamp(32px, 4vw, 50px); font-weight: 800; letter-spacing: -0.035em; line-height: 1.05; color: var(--cr-ink); margin: 0 0 18px; }
  .cr-why2__head p { font-size: 16.5px; line-height: 1.75; color: var(--cr-muted); margin: 0; max-width: 42ch; }
  .cr-why2__grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
  .cr-perk {
    display: flex; flex-direction: column; gap: 26px; padding: 24px; border-radius: 18px;
    background: var(--cr-panel); border: 1px solid var(--cr-line);
    transition: background .3s ease, border-color .3s ease, transform .35s cubic-bezier(.16,1,.3,1), box-shadow .35s ease;
  }
  .cr-perk:hover { background: #ffffff; border-color: rgba(85,70,232,.35); transform: translateY(-3px); box-shadow: 0 20px 40px -28px rgba(85,70,232,.5); }
  .cr-perk__top { display: flex; align-items: center; justify-content: space-between; }
  .cr-perk__icon { width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; background: var(--cr-accent-soft-strong); }
  .cr-perk__icon svg { width: 21px; height: 21px; stroke: var(--cr-accent); }
  .cr-perk__num { font-family: var(--cr-font-heading); font-size: 13px; font-weight: 600; color: #a3a8bb; }
  .cr-perk p { margin: 0; font-family: var(--cr-font-heading); font-size: 17px; font-weight: 600; line-height: 1.4; color: var(--cr-ink); }

  /* ---------- 4. CLOSING BANNER ---------- */
  .cr-cta2 { padding: 100px 0 110px; background: #ffffff !important; }
  .cr-cta2__card {
    position: relative; overflow: hidden; isolation: isolate; border-radius: 28px; padding: 64px 56px;
    background: #ffffff; color: var(--cr-ink); border: 1px solid var(--cr-line);
    box-shadow: 0 30px 60px -40px rgba(26,26,46,.25);
    display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr); gap: 40px; align-items: center;
  }
  .cr-cta2 h2 { font-size: clamp(28px, 3.4vw, 42px); font-weight: 800; letter-spacing: -0.03em; line-height: 1.1; color: var(--cr-ink); margin: 0 0 14px; }
  .cr-cta2 p { font-size: 16.5px; line-height: 1.7; color: var(--cr-muted); margin: 0 0 30px; max-width: 46ch; }
  .cr-cta2__actions { display: flex; flex-wrap: wrap; gap: 12px; }
  .cr-cta2 .cr-btn-ghost {
    display: inline-flex; align-items: center; justify-content: center; padding: 16px 26px; border-radius: 999px; border: 1px solid var(--cr-line);
    color: var(--cr-ink) !important; text-decoration: none !important; font-family: var(--cr-font-heading); font-weight: 600; font-size: 15px; line-height: 1;
    transition: border-color .15s ease, color .15s ease;
  }
  .cr-cta2 .cr-btn-ghost:hover { border-color: var(--cr-accent); color: var(--cr-accent) !important; }
  /* CV paper illustration */
  .cr-cv-art { position: relative; height: 230px; }
  .cr-cv-art__sheet {
    position: absolute; width: 170px; height: 220px; border-radius: 14px; background: #fff;
    box-shadow: 0 24px 44px -22px rgba(85,70,232,.45); border: 1px solid var(--cr-line); padding: 22px 18px;
    display: flex; flex-direction: column; gap: 10px;
  }
  .cr-cv-art__sheet:nth-child(1) { right: 120px; top: 10px; transform: rotate(-8deg); opacity: .55; }
  .cr-cv-art__sheet:nth-child(2) { right: 30px; top: 0; transform: rotate(5deg); animation: cr-float 6s ease-in-out infinite; }
  .cr-cv-art__sheet i { display: block; height: 8px; border-radius: 4px; background: #e8e6fb; }
  .cr-cv-art__sheet i:nth-child(1) { width: 44px; height: 44px; border-radius: 50%; background: #d9d5ff; margin-bottom: 6px; }
  .cr-cv-art__sheet i:nth-child(2) { width: 75%; background: #c9c3ff; }
  .cr-cv-art__sheet i:nth-child(3) { width: 55%; }
  .cr-cv-art__sheet i:nth-child(5) { width: 85%; }
  .cr-cv-art__sheet i:nth-child(6) { width: 65%; }
  .cr-cv-art__tick { position: absolute; right: 12px; bottom: 6px; width: 54px; height: 54px; border-radius: 50%; background: #12b76a; display: grid; place-items: center; box-shadow: 0 12px 24px -10px rgba(0,0,0,.4); }
  .cr-cv-art__tick svg { width: 26px; height: 26px; stroke: #fff; }

  /* ---------- Responsive ---------- */
  @media (max-width: 1100px) {
    .cr-why2__grid-wrap { gap: 44px; }
  }
  @media (max-width: 960px) {
    .cr-wrap { padding: 0 24px; }
    .cr-openings2 { padding: 80px 0 90px; }
    .cr-why2 { padding: 84px 0; }
    .cr-why2__grid-wrap { grid-template-columns: minmax(0, 1fr); }
    .cr-why2__head { position: static; }
    .cr-cta2 { padding: 80px 0 90px; }
    .cr-cta2__card { grid-template-columns: minmax(0, 1fr); padding: 52px 40px; }
    .cr-cv-art { display: none; }
  }
  @media (max-width: 760px) {
    .cr-jobs { grid-template-columns: minmax(0, 1fr); }
  }
  @media (max-width: 640px) {
    .cr-wrap { padding: 0 20px; }
    .cr-hero2 { padding: 56px 0 64px; }
    .cr-hiring { margin-bottom: 22px; }
    .cr-hero2 h1 { font-size: clamp(38px, 11vw, 52px); margin-bottom: 20px; }
    .cr-hero2__lead { font-size: 16px; margin-bottom: 30px; }
    .cr-hero2__actions { flex-direction: column; width: 100%; }
    .cr-hero2__actions .cr-btn-primary2 { width: 100%; }
    .cr-hero2__teams { margin-top: 44px; }
    .cr-hero2__chips { gap: 8px; }
    .cr-chip2 { padding: 8px 14px 8px 8px; font-size: 13.5px; }
    .cr-chip2 i { width: 28px; height: 28px; }
    .cr-openings2 { padding: 64px 0 72px; }
    .cr-openings2__head { margin-bottom: 26px; }
    .cr-tabs { flex-wrap: nowrap; overflow-x: auto; margin: 0 -20px; padding: 2px 20px 6px; scrollbar-width: none; width: calc(100% + 40px); }
    .cr-tabs::-webkit-scrollbar { display: none; }
    .cr-tab { flex-shrink: 0; }
    .cr-role { grid-template-columns: minmax(0, 1fr); grid-template-areas: "top" "info" "action"; gap: 12px; padding: 22px 20px; border-radius: 16px; }
    .cr-role__team { font-size: 12px; }
    .cr-role__date { font-size: 14px; }
    .cr-role__info h4 { font-size: 20px; margin-bottom: 10px; }
    .cr-role__meta { font-size: 14px; }
    .cr-role__foot { display: block; margin-top: 6px; }
    .cr-role__apply { width: 100%; padding: 14px 18px; }
    .cr-why2 { padding: 64px 0; }
    .cr-why2__grid { grid-template-columns: minmax(0, 1fr); gap: 12px; }
    .cr-perk { flex-direction: row; align-items: center; gap: 16px; padding: 18px; }
    .cr-perk__top { flex-shrink: 0; }
    .cr-perk__num { display: none; }
    .cr-perk p { font-size: 15.5px; }
    .cr-cta2 { padding: 60px 0 72px; }
    .cr-cta2__card { padding: 40px 24px; border-radius: 22px; }
    .cr-cta2__actions > * { width: 100%; justify-content: center; }
  }
  @media (max-width: 380px) {
    .cr-wrap { padding: 0 16px; }
    .cr-tabs { margin: 0 -16px; padding: 2px 16px 6px; width: calc(100% + 32px); }
  }

  /* Respect reduced-motion preferences */
  @media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    .cr-role, .cr-perk, .cr-btn-primary2, .cr-btn-outline { transition: none !important; }
  }

  /* ---------- Apply: notice shown after a no-JavaScript submit ---------- */
  .cr-notice { max-width: 1000px; margin: 0 auto 28px; padding: 14px 18px; border-radius: 12px; font-size: 14.5px; text-align: center; }
  .cr-notice--ok { background: #ecfdf3; color: #067647; border: 1px solid #abefc6; }
  .cr-notice--err { background: #fef3f2; color: #b42318; border: 1px solid #fecdca; }

  /* ---------- Apply: pop-up with job details + form ---------- */
  .cr-modal { position: fixed; inset: 0; z-index: 2000; display: flex; align-items: center; justify-content: center; padding: 24px; }
  .cr-modal[hidden] { display: none; }
  .cr-modal__backdrop {
    position: absolute; inset: 0; background: rgba(14,14,22,0.55);
    -webkit-backdrop-filter: blur(3px); backdrop-filter: blur(3px);
    opacity: 0; transition: opacity 0.25s ease;
  }
  .cr-modal__panel {
    position: relative; width: 100%; max-width: 660px; max-height: calc(100vh - 48px); max-height: calc(100dvh - 48px);
    background: #ffffff; border-radius: 22px; overflow: hidden;
    display: flex; flex-direction: column;
    box-shadow: 0 40px 80px -30px rgba(14,14,22,0.45);
    opacity: 0; transform: translateY(18px) scale(0.98);
    transition: opacity 0.28s ease, transform 0.35s cubic-bezier(.16,1,.3,1);
  }
  .cr-modal.is-open .cr-modal__backdrop { opacity: 1; }
  .cr-modal.is-open .cr-modal__panel { opacity: 1; transform: none; }
  .cr-modal__scroll { flex: 1 1 auto; min-height: 0; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch; }
  .cr-modal__close {
    position: absolute; top: 16px; right: 16px; z-index: 4;
    width: 40px; height: 40px; border-radius: 50%;
    display: grid; place-items: center; cursor: pointer;
    background: #ffffff; border: 1px solid var(--cr-line); color: var(--cr-ink);
    transition: border-color .15s ease, color .15s ease;
  }
  .cr-modal__close:hover { border-color: var(--cr-accent); color: var(--cr-accent); }
  .cr-modal__close svg { width: 18px; height: 18px; stroke: currentColor; }

  /* Job details */
  .cr-job { padding: 34px 36px 28px; background: var(--cr-panel); border-bottom: 1px solid var(--cr-line); }
  .cr-job__team {
    display: inline-block; padding: 6px 12px; border-radius: 999px;
    background: var(--cr-accent-soft-strong); color: var(--cr-accent);
    font-family: var(--cr-font-heading); font-size: 12.5px; font-weight: 600; margin-bottom: 14px;
  }
  .cr-job h2 {
    font-size: clamp(24px, 4vw, 30px); font-weight: 800; letter-spacing: -0.02em; line-height: 1.15;
    color: var(--cr-ink); margin: 0 48px 14px 0; overflow-wrap: break-word;
  }
  .cr-job__facts { list-style: none; margin: 0 0 16px; padding: 0; display: flex; flex-wrap: wrap; gap: 8px 18px; }
  .cr-job__facts li { display: inline-flex; align-items: center; gap: 7px; font-size: 14px; color: var(--cr-ink); font-weight: 500; }
  .cr-job__facts svg { width: 16px; height: 16px; stroke: var(--cr-accent); flex-shrink: 0; }
  .cr-job__desc { margin: 0; font-size: 15px; line-height: 1.7; color: var(--cr-muted); }

  /* Form */
  .cr-form { padding: 28px 36px 32px; }
  .cr-form h3 { font-size: 18px; font-weight: 700; color: var(--cr-ink); margin: 0 0 20px; }
  .cr-form__grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px 16px; }
  .cr-field { display: flex; flex-direction: column; gap: 7px; min-width: 0; }
  .cr-field--full { grid-column: 1 / -1; }
  .cr-field label, .cr-field legend { font-family: var(--cr-font-heading); font-size: 14px; font-weight: 600; color: var(--cr-ink); padding: 0; }
  .cr-field label i, .cr-field legend i { font-style: normal; color: #d92d20; }
  .cr-field input[type="text"],
  .cr-field input[type="email"],
  .cr-field input[type="tel"] {
    width: 100%; height: 50px; padding: 0 16px; border-radius: 12px;
    border: 1px solid var(--cr-line); background: #ffffff;
    font-family: var(--cr-font-body); font-size: 15px; color: var(--cr-ink);
    transition: border-color .15s ease, box-shadow .15s ease;
  }
  .cr-field input::placeholder { color: #9aa0b1; }
  .cr-field input:focus { outline: none; border-color: var(--cr-accent); box-shadow: 0 0 0 4px var(--cr-accent-soft-strong); }
  .cr-field__error { display: none; font-size: 13px; color: #d92d20; }
  .cr-field.is-invalid input[type="text"],
  .cr-field.is-invalid input[type="email"],
  .cr-field.is-invalid input[type="tel"],
  .cr-field.is-invalid .cr-file { border-color: #f04438; }
  .cr-field.is-invalid .cr-field__error { display: block; }

  /* CV upload */
  .cr-file {
    position: relative; display: flex; align-items: center; gap: 14px;
    padding: 16px; border: 1.5px dashed #c9cde0; border-radius: 14px; background: #fbfbfe;
    cursor: pointer; transition: border-color .15s ease, background .15s ease;
  }
  .cr-field .cr-file { padding: 16px; font-weight: 400; } /* beats the generic ".cr-field label" rule */
  .cr-file:hover, .cr-file.is-drag { border-color: var(--cr-accent); background: var(--cr-accent-soft); }
  .cr-file input { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
  .cr-file:focus-within { border-color: var(--cr-accent); box-shadow: 0 0 0 4px var(--cr-accent-soft-strong); }
  .cr-file__icon { width: 44px; height: 44px; border-radius: 12px; background: var(--cr-accent-soft-strong); display: grid; place-items: center; flex-shrink: 0; }
  .cr-file__icon svg { width: 20px; height: 20px; stroke: var(--cr-accent); }
  .cr-file__text { display: flex; flex-direction: column; gap: 3px; min-width: 0; flex: 1; }
  .cr-file__main { font-size: 14.5px; font-weight: 600; color: var(--cr-ink); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .cr-file__main u { color: var(--cr-accent); text-decoration: none; }
  .cr-file__hint { font-size: 12.5px; color: var(--cr-muted); }
  .cr-file__remove {
    display: none; flex-shrink: 0; width: 34px; height: 34px; border-radius: 50%;
    border: 1px solid var(--cr-line); background: #fff; cursor: pointer; place-items: center; color: var(--cr-muted);
  }
  .cr-file__remove svg { width: 15px; height: 15px; stroke: currentColor; }
  .cr-file.has-file { border-style: solid; border-color: #abefc6; background: #f6fef9; }
  .cr-file.has-file .cr-file__icon { background: #dcfae6; }
  .cr-file.has-file .cr-file__icon svg { stroke: #067647; }
  .cr-file.has-file .cr-file__remove { display: grid; }

  /* Where have you seen us */
  .cr-seen { border: none; margin: 0; padding: 0; min-width: 0; }
  .cr-seen legend { margin-bottom: 10px; }
  .cr-seen__opts { display: flex; flex-wrap: wrap; gap: 8px; }
  .cr-chip { position: relative; }
  .cr-chip input { position: absolute; opacity: 0; width: 1px; height: 1px; }
  .cr-chip span {
    display: inline-flex; align-items: center; gap: 7px; padding: 9px 14px; border-radius: 999px;
    border: 1px solid var(--cr-line); background: #fff; font-size: 13.5px; font-weight: 500; color: var(--cr-ink);
    cursor: pointer; user-select: none; transition: border-color .15s ease, background .15s ease, color .15s ease;
  }
  .cr-chip span::before {
    content: ""; width: 14px; height: 14px; border-radius: 4px; border: 1.5px solid #c9cde0; flex-shrink: 0;
    background: #fff center / 10px no-repeat; transition: background-color .15s ease, border-color .15s ease;
  }
  .cr-chip:hover span { border-color: var(--cr-accent); }
  .cr-chip input:checked + span { border-color: var(--cr-accent); background: var(--cr-accent-soft); color: var(--cr-accent); }
  .cr-chip input:checked + span::before {
    border-color: var(--cr-accent); background-color: var(--cr-accent);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E");
  }
  .cr-chip input:focus-visible + span { box-shadow: 0 0 0 4px var(--cr-accent-soft-strong); }

  /* Consent tick box */
  .cr-consent-field { margin-top: 22px; }
  .cr-field .cr-consent {
    position: relative; display: flex; align-items: center; gap: 14px;
    padding: 14px 16px; border-radius: 14px; cursor: pointer;
    border: 1px solid var(--cr-line); background: var(--cr-panel);
    font-weight: 500; transition: border-color .15s ease, background .15s ease, box-shadow .15s ease;
  }
  .cr-consent:hover { border-color: var(--cr-accent); }
  .cr-consent input { position: absolute; opacity: 0; width: 1px; height: 1px; pointer-events: none; }
  .cr-consent__box {
    width: 24px; height: 24px; border-radius: 8px; flex-shrink: 0; display: grid; place-items: center;
    border: 1.5px solid #c9cde0; background: #fff; transition: background .15s ease, border-color .15s ease, transform .15s ease;
  }
  .cr-consent__box svg { width: 14px; height: 14px; stroke: #fff; opacity: 0; transform: scale(.5); transition: opacity .15s ease, transform .2s cubic-bezier(.16,1,.3,1); }
  .cr-consent input:checked ~ .cr-consent__box { background: var(--cr-accent); border-color: var(--cr-accent); }
  .cr-consent input:checked ~ .cr-consent__box svg { opacity: 1; transform: none; }
  .cr-consent:has(input:checked) { border-color: var(--cr-accent); background: var(--cr-accent-soft); }
  .cr-consent input:focus-visible ~ .cr-consent__box { box-shadow: 0 0 0 4px var(--cr-accent-soft-strong); }
  .cr-consent__text { font-size: 13.5px; line-height: 1.5; color: var(--cr-ink); font-weight: 500; }
  .cr-consent__text i { font-style: normal; color: #d92d20; }
  .cr-field.is-invalid .cr-consent { border-color: #f04438; background: #fef3f2; }

  .cr-form__alert { display: none; margin: 18px 0 0; padding: 12px 14px; border-radius: 10px; background: #fef3f2; color: #b42318; font-size: 14px; }
  .cr-form__alert.is-on { display: block; }
  .cr-form__actions { display: flex; align-items: center; gap: 14px; margin-top: 22px; flex-wrap: wrap; }
  .cr-form__submit {
    display: inline-flex; align-items: center; justify-content: center; gap: 10px;
    min-width: 210px; padding: 15px 28px; border: none; border-radius: 999px; cursor: pointer;
    background: var(--cr-accent); color: #fff; font-family: var(--cr-font-heading); font-size: 15px; font-weight: 600;
    transition: background .15s ease, transform .15s ease;
  }
  .cr-form__submit:hover { background: #4738c9; transform: translateY(-1px); }
  .cr-form__submit:disabled { opacity: .7; cursor: wait; transform: none; }
  .cr-form__submit svg { width: 16px; height: 16px; stroke: currentColor; }
  .cr-spinner { display: none; width: 16px; height: 16px; border-radius: 50%; border: 2px solid rgba(255,255,255,.45); border-top-color: #fff; animation: cr-spin .7s linear infinite; }
  .cr-form.is-sending .cr-spinner { display: inline-block; }
  .cr-form.is-sending .cr-form__submit svg { display: none; }
  @keyframes cr-spin { to { transform: rotate(360deg); } }
  .cr-hp { position: absolute !important; left: -9999px !important; width: 1px; height: 1px; overflow: hidden; }

  /* Sent */
  .cr-done { padding: 56px 36px 48px; text-align: center; }
  .cr-done[hidden] { display: none; }
  .cr-done__icon { width: 64px; height: 64px; border-radius: 50%; background: #dcfae6; display: grid; place-items: center; margin: 0 auto 20px; }
  .cr-done__icon svg { width: 30px; height: 30px; stroke: #067647; }
  .cr-done h3 { font-size: 24px; font-weight: 800; letter-spacing: -0.01em; color: var(--cr-ink); margin: 0 0 10px; }
  .cr-done p { font-size: 15px; line-height: 1.7; color: var(--cr-muted); margin: 0 auto 26px; max-width: 420px; }

  body.cr-modal-open { overflow: hidden; }
  html:has(body.cr-modal-open) { overflow: hidden; }
  /* floating chat / WhatsApp buttons hidden while the pop-up is open */
  .cr-wa-hidden { display: none !important; }
  body.cr-modal-open [class*="whatsapp" i]:not(.cr-modal *),
  body.cr-modal-open [id*="whatsapp" i]:not(.cr-modal *),
  body.cr-modal-open a[href*="wa.me"]:not(.cr-modal *),
  body.cr-modal-open .joinchat,
  body.cr-modal-open #ht-ctc-chat,
  body.cr-modal-open .wa__btn_popup { z-index: 0 !important; }

  /* ---------- Apply pop-up: mobile (bottom sheet) ---------- */
  @media (max-width: 640px) {
    .cr-modal { padding: 0 12px; align-items: flex-end; }
    .cr-modal__panel {
      max-width: none; max-height: 92vh; max-height: 92dvh;
      border-radius: 22px 22px 0 0; transform: translateY(40px);
    }
    /* little grab handle on the sheet */
    .cr-modal__panel::before {
      content: ""; position: absolute; top: 8px; left: 50%; width: 40px; height: 4px;
      margin-left: -20px; border-radius: 4px; background: #d5d8e6; z-index: 3;
    }
    .cr-modal__close { top: 14px; right: 14px; width: 38px; height: 38px; }

    .cr-job { padding: 30px 20px 18px; }
    .cr-job h2 { font-size: 22px; margin: 0 48px 12px 0; }
    .cr-job__facts { gap: 6px 14px; margin-bottom: 12px; }
    .cr-job__facts li { font-size: 13.5px; }
    .cr-job__desc {
      font-size: 14px; line-height: 1.6;
      display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
    }

    .cr-form { padding: 22px 20px calc(24px + env(safe-area-inset-bottom)); }
    .cr-form h3 { font-size: 17px; margin-bottom: 16px; }
    .cr-form__grid { grid-template-columns: minmax(0, 1fr); gap: 16px; }

    /* 16px stops iOS Safari from zooming the page when a field is focused */
    .cr-field input[type="text"],
    .cr-field input[type="email"],
    .cr-field input[type="tel"] { height: 52px; font-size: 16px; }

    .cr-file { gap: 12px; padding: 14px; }
    .cr-file__main { white-space: normal; word-break: break-all; font-size: 14px; }
    .cr-file__hint { font-size: 12px; }

    .cr-seen__opts { gap: 8px; }
    .cr-chip span { padding: 10px 14px; font-size: 14px; }   /* bigger tap targets */

    .cr-field .cr-consent { padding: 14px; gap: 12px; align-items: flex-start; }
    .cr-consent__text { font-size: 13px; }

    /* submit button stays pinned to the bottom of the sheet while the form scrolls */
    .cr-form { padding-bottom: 0; }
    .cr-form__actions {
      position: sticky; bottom: 0; z-index: 2;
      margin: 18px -20px 0; padding: 14px 20px calc(14px + env(safe-area-inset-bottom));
      background: #ffffff; border-top: 1px solid var(--cr-line);
      flex-wrap: nowrap;
    }
    .cr-form__submit { width: 100%; min-width: 0; }
    .cr-done { padding: 52px 20px calc(40px + env(safe-area-inset-bottom)); }
  }
  @media (max-width: 380px) {
    .cr-job h2 { font-size: 20px; }
    .cr-file__icon { width: 38px; height: 38px; }
    .cr-chip span { padding: 9px 12px; font-size: 13px; }
  }
  @media (prefers-reduced-motion: reduce) {
    .cr-modal__backdrop, .cr-modal__panel { transition: none; }
  }
</style>
<link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="cr-header-wrap"><?php include 'header.php'; ?></div>

<!-- ============ 1. HERO + BANNER ============ -->
<section class="cr-hero2<?php echo $cr_hero_image ? ' cr-hero2--bg' : ''; ?>"<?php if ($cr_hero_image): ?> style="background-image:url('<?php echo esc_url($cr_hero_image); ?>')"<?php endif; ?>>
  <div class="cr-wrap">
    <div class="cr-hero2__inner">
      <span class="cr-hiring"><i></i>We're hiring</span>
      <h1>Build what's next <em>with Digibeat</em></h1>
      <p class="cr-hero2__lead">
        We're a team of builders, designers, and strategists who believe
        great work happens when talented people are trusted, challenged,
        and given room to grow.
      </p>
      <div class="cr-hero2__actions">
        <button type="button" class="cr-btn-primary2" id="cr-scroll-openings">
          View current openings
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </button>
        <a href="#cr-why" class="cr-link">Why work with us</a>
      </div>

      <div class="cr-hero2__teams">
        <small>Find your team</small>
        <div class="cr-hero2__chips">
          <?php foreach ($cr_team_counts as $team => $n): $t = $cr_teams[$team] ?? ['color' => '#5546e8', 'icon' => '']; ?>
            <a href="#cr-openings" class="cr-chip2" style="--team:<?php echo esc_attr($t['color']); ?>" data-cr-team="<?php echo esc_attr($team); ?>">
              <i aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?php echo $t['icon']; ?></svg></i>
              <?php echo esc_html($team); ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ============ 2. CURRENT OPENINGS ============ -->
<section class="cr-openings2" id="cr-openings">
  <div class="cr-wrap">
    <div class="cr-openings2__head">
      <div>
        <h2>Current Openings</h2>
        <p>Become part of a high-performing &amp; collaborative team</p>
      </div>
      <div class="cr-tabs" role="tablist" aria-label="Filter roles by team">
        <button type="button" class="cr-tab is-active" role="tab" aria-selected="true" data-team="all">All <span><?php echo (int) $cr_open_count; ?></span></button>
        <?php foreach ($cr_team_counts as $team => $n): ?>
          <button type="button" class="cr-tab" role="tab" aria-selected="false" data-team="<?php echo esc_attr($team); ?>"><?php echo esc_html($team); ?> <span><?php echo (int) $n; ?></span></button>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if (isset($_GET['cr_applied'])): ?>
      <?php if ($_GET['cr_applied'] === '1'): ?>
        <p class="cr-notice cr-notice--ok" role="status">Thank you. Your application has been sent.</p>
      <?php else: ?>
        <p class="cr-notice cr-notice--err" role="alert">Your application couldn’t be sent. Please check the details and try again.</p>
      <?php endif; ?>
    <?php endif; ?>

    <div class="cr-jobs" id="cr-jobs">
      <?php foreach ($cr_roles as $r): $t = $cr_teams[$r['team']] ?? ['color' => '#5546e8', 'icon' => '']; ?>
        <article class="cr-role" data-team="<?php echo esc_attr($r['team']); ?>" style="--team:<?php echo esc_attr($t['color']); ?>">
          <div class="cr-role__top">
            <span class="cr-role__team"><?php echo esc_html($r['team']); ?></span>
            <?php if (!empty($r['posted'])): ?><span class="cr-role__date"><?php echo esc_html($r['posted']); ?></span><?php endif; ?>
          </div>
          <div class="cr-role__info">
            <h4><?php echo esc_html($r['title']); ?></h4>
            <p class="cr-role__meta"><b><?php echo esc_html($r['mode']); ?></b> · <?php echo esc_html($r['exp']); ?></p>
            <p class="cr-role__desc"><?php echo esc_html($r['desc']); ?></p>
          </div>
          <div class="cr-role__foot">
            <a href="#cr-apply" class="cr-role__apply" aria-haspopup="dialog">
              Apply now
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ 3. WHY WORK WITH US ============ -->
<section class="cr-why2" id="cr-why">
  <div class="cr-wrap cr-why2__grid-wrap">
    <div class="cr-why2__head">
      <span class="cr-why2__badge" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 20v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="10" cy="8" r="4"/><path d="M22 20v-2a4 4 0 0 0-3-3.87"/><path d="M16 4.13a4 4 0 0 1 0 7.75"/></svg>
      </span>
      <h2>Why work with us</h2>
      <p>
        We believe in a workspace where ideas thrive, growth is encouraged, and
        every voice matters — because the best work comes from people who feel
        genuinely invested in it.
      </p>
    </div>
    <div class="cr-why2__grid">
      <?php foreach ($cr_why as $i => $w): ?>
        <div class="cr-perk">
          <div class="cr-perk__top">
            <span class="cr-perk__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?php echo $w['icon']; ?></svg></span>
            <span class="cr-perk__num"><?php echo str_pad($i + 1, 2, '0', STR_PAD_LEFT); ?></span>
          </div>
          <p><?php echo esc_html($w['text']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ 4. CLOSING BANNER ============ -->
<section class="cr-cta2">
  <div class="cr-wrap">
    <div class="cr-cta2__card">
      <div>
        <h2>Don't see a role that fits?</h2>
        <p>
          We're always happy to hear from talented people. Send us your resume and
          we'll reach out when something matches.
        </p>
        <div class="cr-cta2__actions">
          <button type="button" class="cr-btn-primary2" id="cr-general-apply">
            Send your CV
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </button>
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="cr-btn-ghost">Get in Touch</a>
        </div>
      </div>
      <div class="cr-cv-art" aria-hidden="true">
        <div class="cr-cv-art__sheet"><i></i><i></i><i></i><i></i><i></i><i></i></div>
        <div class="cr-cv-art__sheet"><i></i><i></i><i></i><i></i><i></i><i></i></div>
        <span class="cr-cv-art__tick"><svg viewBox="0 0 24 24" fill="none" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
      </div>
    </div>
  </div>
</section>

<!-- Details used when someone applies from "Send your CV" (not shown on the page) -->
<div class="cr-role cr-role--general" data-team="Any team" hidden>
  <h4>General application</h4>
  <p class="cr-role__meta"><b>On-site</b></p>
  <p class="cr-role__desc">We're always happy to hear from talented people. Send us your resume and we'll reach out when something matches.</p>
</div>

<script>
(function () {
  /* Team tabs */
  var tabs = document.querySelectorAll('.cr-tab');
  var cards = document.querySelectorAll('#cr-jobs .cr-role');
  function filter(team) {
    tabs.forEach(function (t) {
      var on = t.getAttribute('data-team') === team;
      t.classList.toggle('is-active', on);
      t.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    var n = 0;
    cards.forEach(function (c) {
      var show = team === 'all' || c.getAttribute('data-team') === team;
      c.classList.toggle('is-hidden', !show);
      c.classList.remove('is-in');
      if (show) { void c.offsetWidth; c.style.animationDelay = (n++ * 50) + 'ms'; c.classList.add('is-in'); }
    });
  }
  tabs.forEach(function (t) {
    t.addEventListener('click', function () { filter(t.getAttribute('data-team')); });
  });

  /* Hero team tiles: filter by team and jump to the openings */
  document.querySelectorAll('[data-cr-team]').forEach(function (tile) {
    tile.addEventListener('click', function (e) {
      e.preventDefault();
      filter(tile.getAttribute('data-cr-team'));
      var sec = document.getElementById('cr-openings');
      if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  /* Scroll to openings */
  var scrollBtn = document.getElementById('cr-scroll-openings');
  var openingsSection = document.getElementById('cr-openings');
  if (scrollBtn && openingsSection) {
    scrollBtn.addEventListener('click', function () {
      openingsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }

  /* Keep the page offset in step with the real header height */
  var headerWrap = document.getElementById('cr-header-wrap');
  function syncHeaderHeight() {
    if (!headerWrap) return;
    var h = headerWrap.offsetHeight;
    if (h > 0) document.documentElement.style.setProperty('--cr-header-h', h + 'px');
  }
  syncHeaderHeight();
  window.addEventListener('resize', syncHeaderHeight);
  window.addEventListener('load', syncHeaderHeight);
})();
</script>

<!-- ============ APPLY POP-UP (job details + application form) ============ -->
<div class="cr-modal" id="cr-apply" role="dialog" aria-modal="true" aria-labelledby="cr-job-title" hidden>
  <div class="cr-modal__backdrop" data-cr-close></div>
  <div class="cr-modal__panel">
    <button type="button" class="cr-modal__close" data-cr-close aria-label="Close">
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>

    <div class="cr-modal__scroll">
      <header class="cr-job">
        <span class="cr-job__team" id="cr-job-team"></span>
        <h2 id="cr-job-title"></h2>
        <ul class="cr-job__facts">
          <li id="cr-job-mode-wrap"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg><span id="cr-job-mode"></span></li>
          <li id="cr-job-exp-wrap"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg><span id="cr-job-exp"></span></li>
        </ul>
        <p class="cr-job__desc" id="cr-job-desc"></p>
      </header>

      <form class="cr-form" id="cr-form" method="post" enctype="multipart/form-data" action="<?php echo esc_url(get_permalink()); ?>" novalidate>
        <h3>Apply for this role</h3>

        <input type="hidden" name="cr_apply" value="1">
        <input type="hidden" name="cr_role" id="cr-role-input" value="">
        <input type="hidden" name="cr_team" id="cr-team-input" value="">
        <input type="hidden" name="cr_nonce" value="<?php echo esc_attr(wp_create_nonce('cr_apply')); ?>">
        <input type="hidden" name="MAX_FILE_SIZE" value="<?php echo (int) $cr_cv_max_bytes; ?>">
        <div class="cr-hp" aria-hidden="true">
          <label for="cr-website">Leave this empty</label>
          <input type="text" name="cr_website" id="cr-website" tabindex="-1" autocomplete="off">
        </div>

        <div class="cr-form__grid">
          <div class="cr-field cr-field--full" data-field="cr_name">
            <label for="cr-name">Full Name <i>*</i></label>
            <input type="text" id="cr-name" name="cr_name" autocomplete="name" placeholder="Your full name" required>
            <span class="cr-field__error">Please enter your full name.</span>
          </div>

          <div class="cr-field" data-field="cr_email">
            <label for="cr-email">Email <i>*</i></label>
            <input type="email" id="cr-email" name="cr_email" autocomplete="email" placeholder="you@example.com" required>
            <span class="cr-field__error">Please enter a valid email address.</span>
          </div>

          <div class="cr-field" data-field="cr_phone">
            <label for="cr-phone">Phone <i>*</i></label>
            <input type="tel" id="cr-phone" name="cr_phone" autocomplete="tel" inputmode="tel" placeholder="+91 98765 43210" required>
            <span class="cr-field__error">Please enter a valid phone number.</span>
          </div>

          <div class="cr-field cr-field--full" data-field="cr_cv">
            <label for="cr-cv">Upload CV/Resume <i>*</i></label>
            <label class="cr-file" id="cr-file">
              <input type="file" id="cr-cv" name="cr_cv" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required>
              <span class="cr-file__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M12 18v-6"/><path d="m9 15 3-3 3 3"/></svg>
              </span>
              <span class="cr-file__text">
                <span class="cr-file__main" id="cr-file-main"><u>Choose a file</u> or drag it here</span>
                <span class="cr-file__hint" id="cr-file-hint">Allowed types: .pdf, .doc, .docx (max size: 150KB)</span>
              </span>
              <button type="button" class="cr-file__remove" id="cr-file-remove" aria-label="Remove file">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
              </button>
            </label>
            <span class="cr-field__error" id="cr-cv-error">Please upload your CV.</span>
          </div>

          <fieldset class="cr-field cr-field--full cr-seen">
            <legend>Where all have you seen Digibeat?</legend>
            <div class="cr-seen__opts">
              <?php foreach ($cr_seen_options as $cr_opt): ?>
                <label class="cr-chip"><input type="checkbox" name="cr_seen[]" value="<?php echo esc_attr($cr_opt); ?>"><span><?php echo esc_html($cr_opt); ?></span></label>
              <?php endforeach; ?>
            </div>
          </fieldset>
        </div>

        <div class="cr-field cr-consent-field" data-field="cr_consent">
          <label class="cr-consent" for="cr-consent">
            <input type="checkbox" id="cr-consent" name="cr_consent" value="1" required>
            <span class="cr-consent__box" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            </span>
            <span class="cr-consent__text">I agree to the storage and handling of my data by this website. <i>*</i></span>
          </label>
          <span class="cr-field__error">Please tick the box to continue.</span>
        </div>

        <div class="cr-form__alert" id="cr-form-alert" role="alert"></div>

        <div class="cr-form__actions">
          <button type="submit" class="cr-form__submit" id="cr-submit">
            <span class="cr-spinner" aria-hidden="true"></span>
            <span id="cr-submit-label">Submit application</span>
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </button>
        </div>
      </form>

      <div class="cr-done" id="cr-done" hidden>
        <div class="cr-done__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
        </div>
        <h3>Application sent</h3>
        <p id="cr-done-text">Thank you for applying. We'll be in touch if your profile is a good fit.</p>
        <button type="button" class="cr-btn-outline" data-cr-close>Close</button>
      </div>
    </div>
  </div>
</div>

<script>
/* ---------- Apply now: pop-up with job details + application form ---------- */
(function () {
  var modal = document.getElementById('cr-apply');
  var form  = document.getElementById('cr-form');
  if (!modal || !form) return;

  var MAX_BYTES = <?php echo (int) $cr_cv_max_bytes; ?>;
  var EXTS = <?php echo wp_json_encode($cr_cv_exts); ?>;

  var panel    = modal.querySelector('.cr-modal__panel');
  var scroller = modal.querySelector('.cr-modal__scroll');
  var done     = document.getElementById('cr-done');
  var alertBox = document.getElementById('cr-form-alert');
  var submit   = document.getElementById('cr-submit');
  var fileBox  = document.getElementById('cr-file');
  var fileIn   = document.getElementById('cr-cv');
  var fileMain = document.getElementById('cr-file-main');
  var fileHint = document.getElementById('cr-file-hint');
  var fileErr  = document.getElementById('cr-cv-error');
  var fileRm   = document.getElementById('cr-file-remove');
  var lastTrigger = null;
  var defaultFileMain = fileMain.innerHTML;
  var defaultFileHint = fileHint.textContent;

  function text(el) { return el ? el.textContent.replace(/\s+/g, ' ').trim() : ''; }

  /* --- Hide floating WhatsApp / chat buttons while the pop-up is open --- */
  var FLOAT_SEL = '[class*="whatsapp" i], [id*="whatsapp" i], a[href*="wa.me"], a[href*="whatsapp.com"], .joinchat, #ht-ctc-chat, .wa__btn_popup, .floating-wa, .elfsight-app-whatsapp';
  var hiddenFloats = [];
  function fixedRoot(el) {
    while (el && el !== document.body && el !== document.documentElement) {
      if (window.getComputedStyle(el).position === 'fixed') return el;
      el = el.parentElement;
    }
    return null;
  }
  function hideFloating() {
    document.querySelectorAll(FLOAT_SEL).forEach(function (el) {
      if (modal.contains(el)) return;
      var root = fixedRoot(el);
      if (root && !modal.contains(root) && hiddenFloats.indexOf(root) === -1) {
        root.classList.add('cr-wa-hidden');
        hiddenFloats.push(root);
      }
    });
  }
  function showFloating() {
    hiddenFloats.forEach(function (el) { el.classList.remove('cr-wa-hidden'); });
    hiddenFloats = [];
  }

  /* --- Open with the chosen job's details --- */
  function openFor(roleEl, trigger) {
    var team  = roleEl.getAttribute('data-team') || '';
    var title = text(roleEl.querySelector('h4'));
    var metaEl = roleEl.querySelector('.cr-role__meta');
    var mode  = metaEl && metaEl.querySelector('b') ? text(metaEl.querySelector('b')) : '';
    var exp   = metaEl ? text(metaEl).replace(mode, '').replace(/^\s*·\s*/, '') : '';
    var desc  = text(roleEl.querySelector('.cr-role__desc'));

    document.getElementById('cr-job-team').textContent  = team;
    document.getElementById('cr-job-team').style.display = team ? '' : 'none';
    document.getElementById('cr-job-title').textContent = title;
    document.getElementById('cr-job-mode').textContent  = mode;
    document.getElementById('cr-job-mode-wrap').style.display = mode ? '' : 'none';
    document.getElementById('cr-job-exp').textContent   = exp;
    document.getElementById('cr-job-exp-wrap').style.display = exp ? '' : 'none';
    document.getElementById('cr-job-desc').textContent  = desc;
    document.getElementById('cr-role-input').value = title;
    document.getElementById('cr-team-input').value = team;

    resetForm();
    lastTrigger = trigger || null;
    modal.hidden = false;
    document.body.classList.add('cr-modal-open');
    hideFloating();
    scroller.scrollTop = 0;
    requestAnimationFrame(function () {
      modal.classList.add('is-open');
      var first = document.getElementById('cr-name');
      if (first && window.matchMedia('(min-width: 641px)').matches) first.focus({ preventScroll: true });
      else panel.querySelector('.cr-modal__close').focus({ preventScroll: true });
    });
  }

  function closeModal() {
    if (modal.hidden) return;
    modal.classList.remove('is-open');
    document.body.classList.remove('cr-modal-open');
    showFloating();
    setTimeout(function () { modal.hidden = true; }, 280);
    if (lastTrigger) lastTrigger.focus({ preventScroll: true });
  }

  document.querySelectorAll('.cr-role__apply').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      openFor(btn.closest('.cr-role'), btn);
    });
  });
  // "Send your CV" in the closing banner: same form, as a general application
  var general = document.getElementById('cr-general-apply');
  var generalRole = document.querySelector('.cr-role--general');
  if (general && generalRole) {
    general.addEventListener('click', function () { openFor(generalRole, general); });
  }
  modal.querySelectorAll('[data-cr-close]').forEach(function (el) {
    el.addEventListener('click', closeModal);
  });
  document.addEventListener('keydown', function (e) {
    if (modal.hidden) return;
    if (e.key === 'Escape') { closeModal(); return; }
    if (e.key === 'Tab') { // keep keyboard focus inside the pop-up
      var f = Array.prototype.filter.call(
        panel.querySelectorAll('button, [href], input:not([type="hidden"]):not([tabindex="-1"]), select, textarea'),
        function (el) { return !el.disabled && el.offsetParent !== null; }
      );
      if (!f.length) return;
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  /* --- Field checks --- */
  function setError(name, msg) {
    var field = form.querySelector('[data-field="' + name + '"]');
    if (!field) return;
    var err = field.querySelector('.cr-field__error');
    if (msg) { if (err) err.textContent = msg; field.classList.add('is-invalid'); }
    else field.classList.remove('is-invalid');
  }
  function checkFile(file) {
    if (!file) return 'Please upload your CV.';
    var ext = (file.name.split('.').pop() || '').toLowerCase();
    if (EXTS.indexOf(ext) === -1) return 'Please upload a PDF, DOC or DOCX file.';
    if (file.size > MAX_BYTES) return 'This file is ' + Math.ceil(file.size / 1024) + 'KB. The maximum is 150KB.';
    return '';
  }
  function validate() {
    var ok = true, firstBad = null;
    var name  = form.cr_name.value.trim();
    var email = form.cr_email.value.trim();
    var phoneDigits = form.cr_phone.value.replace(/\D+/g, '');
    var checks = [
      ['cr_name',  name.length >= 2 ? '' : 'Please enter your full name.'],
      ['cr_email', /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email) ? '' : 'Please enter a valid email address.'],
      ['cr_phone', phoneDigits.length >= 7 && phoneDigits.length <= 15 ? '' : 'Please enter a valid phone number.'],
      ['cr_cv',    checkFile(fileIn.files[0])],
      ['cr_consent', form.cr_consent.checked ? '' : 'Please tick the box to continue.']
    ];
    checks.forEach(function (c) {
      setError(c[0], c[1]);
      if (c[1]) { ok = false; if (!firstBad) firstBad = form.querySelector('[data-field="' + c[0] + '"]'); }
    });
    if (firstBad) {
      var input = firstBad.querySelector('input:not([type="hidden"])');
      if (input) input.focus({ preventScroll: true });
      firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    return ok;
  }
  ['cr_name', 'cr_email', 'cr_phone'].forEach(function (n) {
    form[n].addEventListener('input', function () { setError(n, ''); alertBox.classList.remove('is-on'); });
  });
  form.cr_consent.addEventListener('change', function () { setError('cr_consent', ''); alertBox.classList.remove('is-on'); });

  /* --- CV picker --- */
  function showFile(file) {
    var msg = checkFile(file);
    if (file && !msg) {
      fileBox.classList.add('has-file');
      fileMain.textContent = file.name;
      fileHint.textContent = Math.max(1, Math.round(file.size / 1024)) + 'KB · ready to send';
      setError('cr_cv', '');
      alertBox.classList.remove('is-on');
    } else {
      fileBox.classList.remove('has-file');
      fileMain.innerHTML = defaultFileMain;
      fileHint.textContent = defaultFileHint;
      if (file) { setError('cr_cv', msg); fileIn.value = ''; }
    }
  }
  fileIn.addEventListener('change', function () { showFile(fileIn.files[0]); });
  fileRm.addEventListener('click', function (e) {
    e.preventDefault(); e.stopPropagation();
    fileIn.value = '';
    showFile(null);
  });
  ['dragenter', 'dragover'].forEach(function (ev) {
    fileBox.addEventListener(ev, function (e) { e.preventDefault(); fileBox.classList.add('is-drag'); });
  });
  ['dragleave', 'drop'].forEach(function (ev) {
    fileBox.addEventListener(ev, function (e) { e.preventDefault(); fileBox.classList.remove('is-drag'); });
  });
  fileBox.addEventListener('drop', function (e) {
    var files = e.dataTransfer && e.dataTransfer.files;
    if (!files || !files.length) return;
    try { fileIn.files = files; } catch (err) { /* very old browsers: fall back to the picker */ }
    showFile(fileIn.files[0] || files[0]);
  });

  function resetForm() {
    form.reset();
    form.hidden = false;
    done.hidden = true;
    form.classList.remove('is-sending');
    submit.disabled = false;
    alertBox.classList.remove('is-on');
    alertBox.textContent = '';
    form.querySelectorAll('.is-invalid').forEach(function (f) { f.classList.remove('is-invalid'); });
    showFile(null);
  }

  /* --- Send --- */
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    alertBox.classList.remove('is-on');
    if (!validate()) return;

    form.classList.add('is-sending');
    submit.disabled = true;
    document.getElementById('cr-submit-label').textContent = 'Sending…';

    fetch(form.action || window.location.href, {
      method: 'POST',
      body: new FormData(form),
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(function (r) { return r.json().catch(function () { return { success: false, data: {} }; }); })
      .then(function (res) {
        if (res && res.success) {
          var first = form.cr_name.value.trim().split(/\s+/)[0];
          var role  = document.getElementById('cr-role-input').value;
          document.getElementById('cr-done-text').textContent = role === 'General application'
            ? 'Thank you, ' + first + '. Your CV has been sent. We’ll reach out when a role matches your profile.'
            : 'Thank you, ' + first + '. Your application for ' + role + ' has been sent. We’ll be in touch if your profile is a good fit.';
          form.hidden = true;
          done.hidden = false;
          scroller.scrollTop = 0;
          var closeBtn = done.querySelector('[data-cr-close]');
          if (closeBtn) closeBtn.focus({ preventScroll: true });
          return;
        }
        var data = (res && res.data) || {};
        if (data.errors) Object.keys(data.errors).forEach(function (k) { setError(k, data.errors[k]); });
        alertBox.textContent = data.message || 'Something went wrong. Please try again.';
        alertBox.classList.add('is-on');
      })
      .catch(function () {
        alertBox.textContent = 'We couldn’t reach the server. Please check your connection and try again.';
        alertBox.classList.add('is-on');
      })
      .then(function () {
        form.classList.remove('is-sending');
        submit.disabled = false;
        document.getElementById('cr-submit-label').textContent = 'Submit application';
      });
  });
})();
</script>

<?php include 'footer.php'; ?>

</body>
</html>