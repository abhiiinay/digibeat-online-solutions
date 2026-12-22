<?php
/**
 * Contact Page
 * -------------------------------------------------
 * Handles the contact form submission (validation + reCAPTCHA v3 + mail)
 * and renders a light, modern contact page.
 *
 * Secrets (reCAPTCHA keys, SMTP password) live in wp-config.php:
 *   define('DIGIBEAT_RECAPTCHA_SITE_KEY',   '...');
 *   define('DIGIBEAT_RECAPTCHA_SECRET_KEY', '...');
 *   define('DIGIBEAT_SMTP_PASS',            '...');
 */

// ===================== CONFIG =====================
global $pageTitle;
$pageTitle = "Contact — Digibeat";
$RECIPIENT_EMAIL = "akabhiinay@gmail.com";
$COMPANY_NAME    = "Digibeat";
$SITE_NAME       = "digibeat.in";

// ---- reCAPTCHA v3 ----
$RECAPTCHA_ACTION    = "contact";
$RECAPTCHA_MIN_SCORE = 0.5; // 0.0 = bot, 1.0 = human. Lower to 0.3 if real users get blocked.

// ---- Mail sending method ----
// "smtp" = send via Gmail SMTP using WordPress's wp_mail()
// "mail" = WordPress default (PHP mail())
$MAIL_METHOD = "smtp";

// ---- SMTP settings (used when $MAIL_METHOD = "smtp") ----
$SMTP_HOST     = "smtp.gmail.com";
$SMTP_PORT     = 465;
$SMTP_SECURE   = "ssl";
$SMTP_USERNAME = "hello@digibeat.in";
$SMTP_PASSWORD = defined('DIGIBEAT_SMTP_PASS') ? DIGIBEAT_SMTP_PASS : ''; // set in wp-config.php
// ====================================================

$errors  = [];
$success = false;

$RECAPTCHA_SITE_KEY = function_exists('digibeat_recaptcha_site_key') ? digibeat_recaptcha_site_key() : '';

/**
 * Strip anything that could be used for header injection
 * (newlines, carriage returns) from a value before it's placed
 * inside an email header such as Reply-To / From.
 */
function clean_header_value($value) {
    return trim(preg_replace('/[\r\n]+/', ' ', (string) $value));
}

/** Escape a value for the HTML emails. */
function contact_mail_esc($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Build an HTML email in the same style as the job application email:
 * a heading, an optional intro, a label / value table and a closing note.
 * A value of ['mailto' => 'x@y.com'] is shown as an email link.
 */
function contact_mail_html($title, array $rows, $intro_html = '', $note_html = '') {
    $html = '<div style="font-family:Arial,sans-serif;color:#131318;font-size:14px;line-height:1.5;">'
          . '<h2 style="font-family:Arial,sans-serif;margin:0 0 16px;">' . contact_mail_esc($title) . '</h2>'
          . $intro_html
          . '<table cellpadding="8" style="font-family:Arial,sans-serif;font-size:14px;border-collapse:collapse;">';
    foreach ($rows as $label => $value) {
        if (is_array($value) && isset($value['mailto'])) {
            $addr = contact_mail_esc($value['mailto']);
            $cell = '<a href="mailto:' . $addr . '" style="color:#2563EB;">' . $addr . '</a>';
        } else {
            $cell = nl2br(contact_mail_esc($value));
        }
        $html .= '<tr><td style="color:#5b6172;border-bottom:1px solid #e5e7f0;vertical-align:top;white-space:nowrap;">' . contact_mail_esc($label) . '</td>'
               . '<td style="border-bottom:1px solid #e5e7f0;"><strong>' . $cell . '</strong></td></tr>';
    }
    $html .= '</table>';
    if ($note_html !== '') {
        $html .= '<p style="font-family:Arial,sans-serif;font-size:13px;color:#5b6172;">' . $note_html . '</p>';
    }
    return $html . '</div>';
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $first_name   = trim($_POST["first_name"] ?? "");
    $last_name    = trim($_POST["last_name"] ?? "");
    $org          = trim($_POST["hospital_org"] ?? "");
    $country_code = trim($_POST["country_code"] ?? "+91");
    $phone_num    = trim($_POST["phone"] ?? "");
    $phone        = trim($country_code . " " . $phone_num);
    $email        = trim($_POST["email"] ?? "");
    $need         = trim($_POST["service_need"] ?? "");
    $budget       = trim($_POST["budget"] ?? "");
    $message      = trim($_POST["message"] ?? "");

    // ---- Anti-spam: honeypot + minimum fill time ----
    // Humans never see the "website" field; bots fill it. A missing or
    // too-recent timestamp means the form was posted directly or instantly.
    $isBot    = !empty($_POST["website"]);
    $formTime = (int) ($_POST["form_ts"] ?? 0);
    if ($formTime <= 0 || (time() - $formTime) < 3) {
        $isBot = true;
    }

    // ---- Validation ----
    if ($first_name === "") $errors[] = "First name is required.";
    if ($last_name === "")  $errors[] = "Last name is required.";
    if ($org === "")        $errors[] = "Hospital or organisation is required.";
    if ($phone_num === "")  $errors[] = "Phone / WhatsApp number is required.";
    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid email address is required.";
    }
    if ($need === "")       $errors[] = "Please select what you need.";

    // ---- Anti-spam: too many links ----
    if (preg_match_all('/https?:\/\/|www\./i', $message) > 2) {
        $errors[] = "Please remove links from your message.";
    }

    // ---- reCAPTCHA v3 ----
    if ($isBot) {
        // Skip: bot submissions are silently dropped below.
    } elseif (function_exists('digibeat_verify_recaptcha_v3')) {
        list($captchaOk, $captchaMsg) = digibeat_verify_recaptcha_v3(
            $_POST['g-recaptcha-response'] ?? '',
            $RECAPTCHA_ACTION,
            $RECAPTCHA_MIN_SCORE
        );
        if (!$captchaOk) $errors[] = $captchaMsg;
    } else {
        error_log('[Contact Form] digibeat_verify_recaptcha_v3() not found. Is the updated functions.php active?');
        $errors[] = "Spam protection is unavailable. Please email us directly.";
    }

    // ---- Bots: pretend success, send nothing ----
    if ($isBot) {
        error_log('[Contact Form] Bot submission dropped (honeypot/timing).');
        $errors  = [];
        $success = true;
        $_POST   = [];
    }

    // ---- Send mail if valid ----
    if (empty($errors) && !$isBot) {
        $subject = "New contact form submission from $first_name $last_name" . ($org ? " ($org)" : "");
        $submitted = (function_exists('wp_date')
            ? wp_date('j M Y, g:i a', null, new DateTimeZone('Asia/Kolkata'))
            : (new DateTime('now', new DateTimeZone('Asia/Kolkata')))->format('j M Y, g:i a')) . ' IST';

        $body = contact_mail_html('New contact form submission', [
            'Name'                     => "$first_name $last_name",
            'Hospital or organisation' => $org,
            'Phone / WhatsApp'         => $phone,
            'Email'                    => ['mailto' => $email],
            'What do you need?'        => $need,
            'Rough budget'             => $budget !== "" ? $budget : "Not specified / Not sure yet",
            'Anything else'            => $message !== "" ? $message : '—',
            'Submitted'                => $submitted,
        ], '', 'Reply to this email to contact the sender.');

        if ($MAIL_METHOD === "smtp") {
            // Configure SMTP on the fly using WordPress hooks
            add_action('phpmailer_init', function($phpmailer) use ($SMTP_HOST, $SMTP_PORT, $SMTP_SECURE, $SMTP_USERNAME, $SMTP_PASSWORD) {
                $phpmailer->isSMTP();
                $phpmailer->Host       = $SMTP_HOST;
                $phpmailer->SMTPAuth   = true;
                $phpmailer->Port       = $SMTP_PORT;
                $phpmailer->Username   = $SMTP_USERNAME;
                $phpmailer->Password   = str_replace(' ', '', $SMTP_PASSWORD);
                $phpmailer->SMTPSecure = $SMTP_SECURE;
            });

            // Set valid From address to prevent wordpress@localhost validation error
            add_filter('wp_mail_from', function($from_email) use ($SMTP_USERNAME) {
                return $SMTP_USERNAME;
            });
        }

        $reply_name = trim(preg_replace('/[\r\n<>",]+/', ' ', "$first_name $last_name"));
        $headers = [
            'Content-Type: text/html; charset=UTF-8',
            'Reply-To: ' . ($reply_name !== '' ? $reply_name . ' <' . clean_header_value($email) . '>' : clean_header_value($email)),
        ];

        $contact_from_name = function() {
            return 'Contact Enquiry';
        };
        add_filter('wp_mail_from_name', $contact_from_name, 20);

        // Send notification to admin using WordPress's native wp_mail function
        $sent = wp_mail($RECIPIENT_EMAIL, $subject, $body, $headers);
        remove_filter('wp_mail_from_name', $contact_from_name, 20);
        $mailError = $sent ? "" : "wp_mail returned false";

        if ($sent) {
            // Also send a confirmation email to the visitor / sender
            $visitor_subject = "Thank you for contacting Digibeat";
            $visitor_rows = [
                'Name'                    => "$first_name $last_name",
                'Hospital / Organisation' => $org,
                'Phone / WhatsApp'        => $phone,
                'Service requirement'     => $need,
            ];
            if ($budget !== "")  $visitor_rows['Budget'] = $budget;
            if ($message !== "") $visitor_rows['Details provided'] = $message;

            $visitor_body = contact_mail_html(
                'Thank you for contacting Digibeat',
                $visitor_rows,
                '<p style="margin:0 0 12px;">Hi ' . contact_mail_esc($first_name ?: "there") . ',</p>'
                . '<p style="margin:0 0 12px;">Thank you for reaching out to Digibeat! We have received your project enquiry.</p>'
                . '<p style="margin:0 0 4px;">Here is a summary of what you shared:</p>',
                'A member of our team will review your details and contact you on WhatsApp or by phone within 24 hours.<br><br>'
                . 'Want to talk sooner? Feel free to WhatsApp us at +91 95261 57470 or reply directly to this email.<br><br>'
                . 'Warm regards,<br><strong style="color:#131318;">Team Digibeat</strong><br>'
                . '<a href="mailto:hello@digibeat.in" style="color:#2563EB;">hello@digibeat.in</a> | <a href="https://digibeat.in" style="color:#2563EB;">https://digibeat.in</a>'
            );
            $visitor_headers = [
                'Content-Type: text/html; charset=UTF-8',
                'Reply-To: Digibeat <hello@digibeat.in>',
            ];
            wp_mail($email, $visitor_subject, $visitor_body, $visitor_headers);

            $success = true;
            $first_name = $last_name = $org = $phone = $phone_num = $email = $need = $budget = $message = "";
            $_POST = []; // clear the form after success
        } else {
            // Show a friendly message to the visitor...
            $errors[] = "Something went wrong sending your message. Please try again, or email us directly.";
            // ...but log the real reason so you (the site owner) can fix it.
            error_log("[Contact Form] Mail send failed via '$MAIL_METHOD': $mailError");
        }
    }
}

function old($field, $data) {
    return htmlspecialchars($data[$field] ?? "", ENT_QUOTES);
}

// ---- Locations data (edit / extend as needed) ----
$locations = [
    [
        "country"   => "Kozhikode, India",
        "flag"      => "🇮🇳",
        "image"     => "https://media.istockphoto.com/id/917807264/photo/silhouettes-of-sea-piers-during-sunset-in-calicut.webp?a=1&b=1&s=612x612&w=0&k=20&c=PYi7y5a2IiRmukDAA59JEtivX0Pk7xbeWQmsCcki_cQ=",
        "company"   => "Digibeat Online Solutions",
        "address"   => "NK Tower, North Karassery Jn.\n Mukkam – Areekode Road, Mukkam,\n Calicut - 673602.",
        "map_url"   => "https://maps.app.goo.gl/jz4cAU5e8r8JKsPFA",
        "enquiry"   => [
            "label" => "General Enquiry",
            "phone" => "+91 9526157470",
            "email" => "hello@digibeat.in",
        ],
    ],
];

function render_icon($name) {
    $icons = [
        "chat" => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>',
        "mail" => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m22 6-10 7L2 6"></path><rect x="2" y="4" width="20" height="16" rx="2"></rect></svg>',
        "phone" => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.36 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>',
        "arrow" => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10"></path></svg>',
        "clock" => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 3"></path></svg>',
        "shield" => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>',
        "users" => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
        "pin" => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>',
    ];
    return $icons[$name] ?? "";
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!current_theme_supports('title-tag')): ?>
<title><?php echo !empty($pageTitle) ? htmlspecialchars($pageTitle) : (function_exists('wp_get_document_title') ? wp_get_document_title() : 'Contact — ' . htmlspecialchars($COMPANY_NAME)); ?></title>
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:            #ffffff;
    --panel:         #f7f7f9;
    --panel-border:  #e7e7ec;
    --text-primary:  #131318;
    --text-muted:    #6c6c78;
    --accent:        #2563EB;
    --accent-2:      #5546e8;
    --accent-soft:   rgba(37,99,235,0.10);
    --navy:          #0B1324;
    --error:         #d6403f;
    --success:       #1f9d55;

    --font-display:  'Inter', sans-serif;
    --font-body:    'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --font-mono:    'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  }

  *{ box-sizing: border-box; }

  html,body{
    margin:0; padding:0;
    background: var(--bg) !important;
    color: var(--text-primary) !important;
    font-family: var(--font-body);
    min-height:100vh;
  }

  .grecaptcha-badge{ visibility: hidden; }

  /* =========================================================
     CONTACT PAGE (all styles scoped to .ct-*)
     ========================================================= */
  .ct-page{ position: relative; overflow-x: clip; background:#fff; }
  .ct-page a{ color: inherit; }
  .ct-wrap{ max-width: 1240px; margin: 0 auto; padding: 0 40px; }

  /* ---------- 1. Intro + details ---------- */
  .ct-top{ position: relative; isolation:isolate; padding: 80px 0 72px; }
  .ct-top::before{ /* faint lines that fade out to the right */
    content:""; position:absolute; inset:0; z-index:-1; pointer-events:none;
    background-image: linear-gradient(rgba(15,23,42,.05) 1px, transparent 1px), linear-gradient(90deg, rgba(15,23,42,.05) 1px, transparent 1px);
    background-size: 56px 56px;
    -webkit-mask-image: linear-gradient(180deg, #000, transparent 85%);
            mask-image: linear-gradient(180deg, #000, transparent 85%);
  }
  .ct-top__grid{
    display:grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
    gap: 64px;
    align-items: end;
  }

  .ct-eyebrow{
    display:inline-flex; align-items:center; gap:10px;
    font-size: 12.5px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 22px;
  }
  .ct-live{ position:relative; width:8px; height:8px; border-radius:50%; background:#22C55E; }
  .ct-live::after{
    content:""; position:absolute; inset:-4px; border-radius:50%;
    border: 2px solid #22C55E; opacity:.6;
    animation: ct-ping 1.8s cubic-bezier(0,0,.2,1) infinite;
  }
  @keyframes ct-ping{ to{ transform: scale(2); opacity:0; } }

  .ct-title{
    font-family: var(--font-display);
    font-size: clamp(38px, 5.2vw, 68px);
    line-height: 1.02;
    letter-spacing: -0.04em;
    font-weight: 700;
    margin: 0 0 24px;
    color: var(--text-primary);
  }
  .ct-title em{ font-style: normal; color: var(--accent); position: relative; white-space: nowrap; }
  .ct-title em::after{ /* hand-drawn underline that draws itself in */
    content:""; position:absolute; left:0; right:0; bottom:-.06em; height:.14em;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 300 12' preserveAspectRatio='none'%3E%3Cpath d='M2 9C60 3 150 1 298 6' fill='none' stroke='%2393B4F8' stroke-width='4' stroke-linecap='round'/%3E%3C/svg%3E") center/100% 100% no-repeat;
    transform-origin:left; transform: scaleX(0);
    animation: ct-draw .9s .6s cubic-bezier(.2,.8,.2,1) forwards;
    z-index:-1;
  }
  @keyframes ct-draw{ to{ transform: scaleX(1); } }

  .ct-lede{ font-size: 17px; line-height: 1.7; color: var(--text-muted); max-width: 540px; margin: 0; }

  /* details list on the right */
  .ct-details{
    display:flex; flex-direction:column;
    border-top: 1px solid var(--panel-border);
  }
  .ct-detail{
    display:grid; grid-template-columns: 46px minmax(0,1fr) auto; align-items:center; gap: 16px;
    padding: 18px 4px;
    border-bottom: 1px solid var(--panel-border);
    text-decoration:none;
    transition: padding .3s ease, background .3s ease;
  }
  a.ct-detail:hover{ padding-left: 12px; padding-right: 12px; background: #F8FAFF; }
  .ct-detail__icon{
    width:46px; height:46px; border-radius:50%; display:grid; place-items:center;
    background: var(--accent-soft); color: var(--accent);
    transition: background .3s ease, color .3s ease;
  }
  a.ct-detail:hover .ct-detail__icon{ background: var(--accent); color:#fff; }
  .ct-detail small{ display:block; font-size: 12px; font-weight: 600; letter-spacing:.06em; text-transform: uppercase; color: #94A3B8; margin-bottom: 3px; }
  .ct-detail strong{ display:block; font-size: 17px; font-weight: 600; overflow-wrap:anywhere; }
  .ct-detail p{ margin:0; font-size: 14.5px; line-height:1.6; color: var(--text-muted); }
  .ct-detail .ct-hours{ display:block; margin-top:6px; font-size: 13.5px; font-weight:600; color: var(--text-primary); }
  .ct-detail__go{ color:#94A3B8; transition: transform .3s ease, color .3s ease; }
  a.ct-detail:hover .ct-detail__go{ color: var(--accent); transform: translate(3px,-3px); }
  .ct-detail--office{ align-items:start; }
  .ct-detail--office h4{ margin:0 0 4px; font-size: 12px; font-weight: 600; letter-spacing:.06em; text-transform: uppercase; color:#94A3B8; display:flex; align-items:center; gap:8px; flex-wrap:wrap; }

  .ct-status{
    display:inline-flex; align-items:center; gap:6px;
    padding: 3px 10px; border-radius:999px;
    font-size: 11px; font-weight: 600; letter-spacing:0; text-transform:none;
    background: #F1F5F9; color: #64748B;
  }
  .ct-status i{ width:6px; height:6px; border-radius:50%; background: currentColor; }
  .ct-status.is-open{ background:#DCFCE7; color:#15803D; }
  .ct-status[hidden]{ display:none; }

  /* ---------- 2. Banner ---------- */
  .ct-banner{
    position: relative; isolation:isolate; overflow:hidden;
    border-radius: 28px;
    background: var(--navy);
    color:#fff;
    padding: 56px 56px 150px; /* bottom room: the form card overlaps it */
    display:block;
  }
  .ct-banner::before{
    content:""; position:absolute; z-index:-1; width:640px; height:640px; right:-180px; top:-320px; border-radius:50%;
    background: radial-gradient(circle, rgba(59,91,245,.6), transparent 62%);
    animation: ct-glow 9s ease-in-out infinite alternate;
  }
  .ct-banner::after{
    content:""; position:absolute; z-index:-1; inset:0;
    background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1.2px);
    background-size: 24px 24px;
    -webkit-mask-image: linear-gradient(90deg, transparent, #000 60%);
            mask-image: linear-gradient(90deg, transparent, #000 60%);
  }
  @keyframes ct-glow{ to{ transform: translate(-80px, 60px) scale(1.15); } }
  .ct-pulse{ position:absolute; z-index:-1; left:0; right:0; bottom:96px; height:60px; width:100%; opacity:.5; }
  .ct-pulse path{
    fill:none; stroke: url(#ctPulseGrad); stroke-width:2; stroke-linecap:round; stroke-linejoin:round;
    stroke-dasharray: 1400; stroke-dashoffset: 1400;
    animation: ct-beat 5s linear infinite;
  }
  @keyframes ct-beat{ to{ stroke-dashoffset: -1400; } }

  .ct-banner__kicker{
    display:inline-flex; align-items:center; gap:8px;
    padding: 6px 12px; border-radius:999px;
    background: rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.14);
    font-size: 12.5px; font-weight:600; color:#C7D4FF; margin-bottom: 18px;
  }
  .ct-banner h2{ margin: 0 0 14px; font-size: clamp(26px, 3.2vw, 40px); line-height:1.15; letter-spacing:-0.03em; font-weight:700; max-width: 760px; }
  .ct-banner__meta{ display:flex; flex-wrap:wrap; gap: 10px; }
  .ct-banner__meta span{
    display:inline-flex; align-items:center; gap:7px;
    font-size: 13.5px; font-weight: 500; color: rgba(255,255,255,.78);
  }
  .ct-banner__meta span + span::before{ content:""; width:4px; height:4px; border-radius:50%; background: rgba(255,255,255,.3); margin-right: 3px; }
  .ct-banner__meta svg{ color:#7C93FF; }


  /* ---------- 3. Wide form card ---------- */
  .ct-formsec{ position:relative; z-index:1; margin-top: -110px; padding: 0 28px; }
  .ct-card{
    position: relative;
    border-radius: 24px;
    background: #FFFFFF;
    border: 1px solid #E3E8F2;
    box-shadow: 0 40px 80px -36px rgba(15,23,42,.30), 0 2px 6px rgba(15,23,42,.04);
    padding: 36px 40px 30px;
  }
  .ct-card__top{ display:flex; align-items:center; justify-content:space-between; gap: 24px; margin-bottom: 26px; }
  .ct-card__top h3{ margin:0; font-size: 18px; font-weight:700; letter-spacing:-.01em; display:flex; align-items:center; gap:10px; }
  .ct-card__top h3 span{ width:34px; height:34px; border-radius:10px; display:grid; place-items:center; color:#fff; background: linear-gradient(135deg, var(--accent), var(--accent-2)); }
  .ct-progress{ display:flex; align-items:center; gap: 12px; flex: 0 1 340px; min-width: 0; }
  .ct-progress__bar{ flex:1; height:6px; border-radius:999px; background:#EEF2F7; overflow:hidden; }
  .ct-progress__bar i{
    display:block; height:100%; width:100%; border-radius:999px;
    background: linear-gradient(90deg, var(--accent), var(--accent-2));
    transform-origin: left; transform: scaleX(0);
    transition: transform .45s cubic-bezier(.2,.8,.2,1);
  }
  .ct-progress__txt{ font-size: 12px; font-weight: 600; color: var(--text-muted); white-space: nowrap; font-variant-numeric: tabular-nums; }
  .ct-progress.is-done .ct-progress__txt{ color: var(--success); }

  /* six-column grid: wide rather than tall */
  .ct-form .ct-fields{ display:grid; grid-template-columns: repeat(6, minmax(0,1fr)); gap: 28px 24px; }
  .ct-span-2{ grid-column: span 2; }
  .ct-span-3{ grid-column: span 3; }
  .ct-span-6{ grid-column: 1 / -1; }
  .ct-field{ min-width:0; }
  .ct-label{
    display:flex; align-items:center; justify-content:space-between; gap:8px;
    font-size: 13.5px; font-weight: 600; color: var(--text-primary);
    margin-bottom: 7px;
  }
  .ct-label .ct-opt{ font-weight: 500; font-size: 12px; color: #94A3B8; }
  .ct-label .ct-req{ color: var(--accent); }

  .ct-input{ position: relative; }
  .ct-input > svg{
    position:absolute; left:14px; top:50%; transform: translateY(-50%);
    color:#94A3B8; pointer-events:none; transition: color .2s ease;
  }
  .ct-input:focus-within > svg{ color: var(--accent); }
  .ct-form input[type="text"],
  .ct-form input[type="email"],
  .ct-form input[type="tel"],
  .ct-form select,
  .ct-form textarea{
    width: 100%;
    font: inherit; font-size: 15px; color: var(--text-primary);
    background: #F8FAFC;
    border: 1.5px solid #E2E8F0;
    border-radius: 12px;
    padding: 13px 14px 13px 42px;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    -webkit-appearance: none; appearance: none;
  }
  .ct-form textarea{ padding: 13px 14px; height: 100%; min-height: 120px; resize: vertical; line-height: 1.6; }
  .ct-form input::placeholder, .ct-form textarea::placeholder{ color:#A3ADBD; }
  .ct-form input:hover, .ct-form select:hover, .ct-form textarea:hover{ border-color: #CBD5E1; }
  .ct-form input:focus, .ct-form select:focus, .ct-form textarea:focus{
    background:#FFFFFF; border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(37,99,235,.12);
  }
  .ct-form input:user-invalid, .ct-form textarea:user-invalid{ border-color: var(--error); box-shadow: 0 0 0 4px rgba(214,64,63,.10); }
  .ct-input.is-ok::after{
    content:""; position:absolute; right:14px; top:50%; width:18px; height:18px; margin-top:-9px; border-radius:50%;
    background: var(--success) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E") center/11px no-repeat;
    animation: ct-pop .3s ease both;
  }
  .ct-input.is-ok input{ padding-right: 40px; }
  @keyframes ct-pop{ from{ transform: scale(.4); opacity:0; } }

  /* phone: country code + number in one box */
  .ct-phone{
    display:flex; align-items:stretch;
    background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:12px;
    transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
  }
  .ct-phone:hover{ border-color:#CBD5E1; }
  .ct-phone:focus-within{ background:#fff; border-color: var(--accent); box-shadow: 0 0 0 4px rgba(37,99,235,.12); }
  .ct-phone .ct-cc{ position:relative; flex-shrink:0; }
  .ct-form .ct-phone select{
    width: auto; height:100%;
    border:0; background:transparent; box-shadow:none;
    padding: 13px 30px 13px 14px; font-weight:600; font-size:14px; cursor:pointer;
  }
  .ct-phone .ct-cc::after{
    content:""; position:absolute; right:12px; top:50%; width:7px; height:7px; margin-top:-6px;
    border-right:2px solid #64748B; border-bottom:2px solid #64748B; transform: rotate(45deg); pointer-events:none;
  }
  .ct-phone .ct-cc::before{ content:""; position:absolute; right:0; top:10px; bottom:10px; width:1px; background:#E2E8F0; }
  .ct-phone .ct-input{ flex:1; min-width:0; }
  .ct-form .ct-phone input[type="tel"]{ border:0; background:transparent; box-shadow:none; padding-left: 40px; }

  /* choice pills */
  .ct-pills{ display:flex; flex-wrap:wrap; gap: 8px; }
  .ct-pill{ position: relative; cursor:pointer; }
  .ct-pill input{ position:absolute; opacity:0; width:1px; height:1px; pointer-events:none; }
  .ct-pill span{
    display:inline-flex; align-items:center; gap:8px;
    padding: 10px 14px;
    border-radius: 999px;
    border: 1.5px solid #E2E8F0;
    background: #F8FAFC;
    font-size: 14px; font-weight: 500; color: #334155;
    transition: border-color .2s ease, background .2s ease, color .2s ease, transform .2s ease, box-shadow .2s ease;
    user-select: none;
  }
  .ct-pill span svg{ color:#94A3B8; transition: color .2s ease; flex-shrink:0; }
  .ct-pill:hover span{ border-color:#BFD0F7; background:#fff; transform: translateY(-1px); }
  .ct-pill input:checked + span{
    border-color: var(--accent); background: var(--accent); color: #fff; font-weight: 600;
    box-shadow: 0 8px 18px -10px rgba(37,99,235,.9);
  }
  .ct-pill input:checked + span svg{ color: #fff; }
  .ct-pill input:focus-visible + span{ outline: 2px solid var(--accent); outline-offset: 2px; }
  .ct-pills--budget .ct-pill span{ font-variant-numeric: tabular-nums; }
  .ct-pills--budget .ct-pill input:checked + span{ background:#EEF4FF; color:#1E40AF; }
  .ct-pills--budget .ct-pill span::before{
    content:""; width:14px; height:14px; border-radius:50%; border:1.5px solid #CBD5E1; background:#fff; flex-shrink:0;
    transition: border .2s ease;
  }
  .ct-pills--budget .ct-pill input:checked + span::before{ border: 4px solid var(--accent); }
  .ct-field--msg{ display:flex; flex-direction:column; }
  .ct-field--msg textarea{ flex:1; }

  .ct-count{ font-size: 11.5px; font-weight: 500; color:#94A3B8; font-variant-numeric: tabular-nums; }

  /* footer row of the card: note on the left, button on the right */
  .ct-card__foot{
    display:flex; align-items:center; justify-content:space-between; gap: 20px;
    margin-top: 26px; padding-top: 22px; border-top: 1px solid #EEF2F7;
  }
  .ct-disclaimer{ display:flex; align-items:center; gap:8px; margin: 0; font-size: 13px; color: var(--text-muted); }
  .ct-disclaimer svg{ color: var(--success); flex-shrink:0; }

  .ct-form .submit-btn{
    position: relative; overflow:hidden; flex-shrink:0;
    display:inline-flex; align-items:center; justify-content:center; gap:10px;
    padding: 16px 30px;
    border: 0; border-radius: 999px;
    font: inherit; font-size: 16px; font-weight: 600; color:#fff;
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    box-shadow: 0 16px 30px -14px rgba(37,99,235,.75);
    cursor:pointer;
    transition: transform .2s ease, box-shadow .2s ease;
  }
  .ct-form .submit-btn::after{
    content:""; position:absolute; top:0; bottom:0; left:-60%; width:40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent);
    transform: skewX(-20deg);
    transition: left .7s ease;
  }
  .ct-form .submit-btn:hover{ transform: translateY(-2px); box-shadow: 0 20px 36px -14px rgba(37,99,235,.85); }
  .ct-form .submit-btn:hover::after{ left: 120%; }
  .ct-form .submit-btn:active{ transform: translateY(0); }
  .ct-form .submit-btn:focus-visible{ outline: 3px solid rgba(37,99,235,.35); outline-offset: 3px; }
  .ct-form .submit-btn svg{ transition: transform .25s ease; }
  .ct-form .submit-btn:hover svg{ transform: translateX(4px); }
  .ct-form .submit-btn:disabled{ opacity:.8; cursor: progress; transform:none; }
  .ct-form .submit-btn .ct-spin{
    display:none; width:18px; height:18px; border-radius:50%;
    border:2.5px solid rgba(255,255,255,.4); border-top-color:#fff;
    animation: ct-rot .8s linear infinite;
  }
  .ct-form .submit-btn.is-loading .ct-spin{ display:block; }
  .ct-form .submit-btn.is-loading .ct-arrow{ display:none; }
  @keyframes ct-rot{ to{ transform: rotate(360deg); } }

  .ct-alert{
    padding: 14px 16px; border-radius: 12px; margin-bottom: 20px;
    font-size: 14px; line-height:1.5;
    background: #FEF2F2; border:1px solid #FECACA; color: #991B1B;
  }
  .ct-alert ul{ margin:6px 0 0; padding-left: 18px; }

  /* thank-you state, laid out across the card */
  .ct-thanks{ display:grid; grid-template-columns: auto minmax(0,1fr) auto; align-items:center; gap: 28px; padding: 10px 0; }
  .ct-thanks__icon{
    position:relative; width:76px; height:76px; border-radius:50%;
    display:grid; place-items:center; color:#fff;
    background: linear-gradient(135deg, #22C55E, #16A34A);
    box-shadow: 0 16px 30px -12px rgba(22,163,74,.6);
    animation: ct-pop .5s cubic-bezier(.2,1.4,.4,1) both;
  }
  .ct-thanks__icon::before, .ct-thanks__icon::after{
    content:""; position:absolute; inset:-10px; border-radius:50%; border:2px solid rgba(34,197,94,.35);
    animation: ct-ring 2.4s ease-out infinite;
  }
  .ct-thanks__icon::after{ animation-delay: 1.2s; }
  @keyframes ct-ring{ from{ transform: scale(.8); opacity:1; } to{ transform: scale(1.5); opacity:0; } }
  .ct-thanks h3{ margin: 0 0 6px; font-size: 24px; letter-spacing:-0.015em; }
  .ct-thanks p{ margin: 0; font-size: 15px; line-height: 1.7; color: var(--text-muted); }
  .ct-thanks__actions{ display:flex; flex-wrap:wrap; gap: 10px; }
  .ct-btn{
    display:inline-flex; align-items:center; gap:8px;
    padding: 13px 20px; border-radius: 999px;
    font-size: 14.5px; font-weight: 600; text-decoration:none;
    transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease, color .2s ease;
  }
  .ct-page .ct-btn--wa{ background:#25D366; color:#fff; box-shadow: 0 12px 24px -12px rgba(37,211,102,.8); }
  .ct-btn--wa:hover{ transform: translateY(-2px); }
  .ct-page .ct-btn--ghost{ background:#fff; color: var(--text-primary); border:1.5px solid var(--panel-border); }
  .ct-page .ct-btn--ghost:hover{ border-color: var(--accent); color: var(--accent); transform: translateY(-2px); }

  /* ---------- 4. Social proof ---------- */
  .ct-proof{ padding: 84px 0 20px; }
  .ct-proof__grid{
    display:grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 48px; align-items:center;
  }
  .ct-quote{ position: relative; padding-left: 28px; border-left: 3px solid var(--accent); }
  .ct-quote__mark{ position:absolute; right:0; top:-40px; font-size: 120px; line-height: 1; font-family: Georgia, serif; color: rgba(37,99,235,.10); pointer-events:none; }
  .ct-stars{ position:relative; display:flex; gap:3px; color:#F59E0B; margin-bottom: 14px; }
  .ct-quote blockquote{ position:relative; margin: 0 0 22px; font-size: clamp(17px, 1.7vw, 21px); line-height: 1.6; font-weight: 500; letter-spacing:-.01em; color: var(--text-primary); }
  .ct-author{ position:relative; display:flex; align-items:center; gap:12px; }
  .ct-avatar{
    position:relative; width:46px; height:46px; border-radius:50%; overflow:hidden; flex-shrink:0;
    background: linear-gradient(135deg, var(--accent), var(--accent-2)); color:#fff;
    display:grid; place-items:center; font-weight:700; font-size:15px;
  }
  .ct-author .ct-avatar span{ color:#fff; font-size:15px; }
  .ct-avatar img{ width:100%; height:100%; object-fit:cover; display:block; }
  .ct-author strong{ display:block; font-size: 15px; }
  .ct-author span{ font-size: 13.5px; color: var(--text-muted); }

  .ct-logos-box{ padding: 26px; border-radius: 20px; background: #F8FAFC; border:1px solid #EEF2F7; }
  .ct-logos-label{ margin: 0 0 16px; font-size: 12px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--text-muted); }
  .ct-logos{ display:grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 20px; align-items:center; }
  .ct-logo{
    display:flex; align-items:center; justify-content:center;
    height: 48px;
    background: transparent;
    border: none;
    padding: 0;
  }
  .ct-logo img{ max-height: 44px; max-width: 100%; object-fit: contain; display: block; }

  /* ---------- Social strip ---------- */
  .ct-social{ display:flex; flex-direction:column; align-items:center; gap: 14px; padding: 56px 20px 64px; }
  .ct-social__label{ font-size: 12px; font-weight: 600; letter-spacing:.12em; text-transform: uppercase; color: var(--text-muted); }
  .ct-social__icons{ display:flex; gap: 14px; flex-wrap:wrap; justify-content:center; }
  .ct-social__icons a{
    width:48px; height:48px; border-radius:50%;
    display:inline-grid; place-items:center;
    background:#fff; border:1px solid var(--panel-border); color: var(--text-muted);
    text-decoration:none;
    transition: transform .25s ease, color .25s ease, background .25s ease, border-color .25s ease, box-shadow .25s ease;
  }
  .ct-social__icons svg{ width:20px; height:20px; }
  .ct-social__icons a:hover{
    color:#fff; border-color: transparent;
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    transform: translateY(-4px); box-shadow: 0 12px 22px -10px rgba(37,99,235,.7);
  }

  /* ---------- Entrance + scroll reveal ---------- */
  .ct-in{ opacity:0; transform: translateY(18px); animation: ct-up .7s cubic-bezier(.2,.8,.2,1) forwards; animation-delay: calc(var(--d, 0) * 90ms); }
  @keyframes ct-up{ to{ opacity:1; transform:none; } }
  .ct-reveal{ opacity:0; transform: translateY(26px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1); }
  .ct-reveal.is-in{ opacity:1; transform:none; }

  /* ---------- Responsive ---------- */
  @media (max-width: 1100px){
    .ct-top__grid{ gap: 44px; }
    .ct-banner{ padding: 48px 44px 140px; }
    .ct-card{ padding: 32px 30px 26px; }
    .ct-formsec{ padding: 0 18px; }
  }
  @media (max-width: 960px){
    .ct-wrap{ padding: 0 28px; }
    .ct-top{ padding: 60px 0 52px; }
    .ct-top__grid{ grid-template-columns: minmax(0,1fr); gap: 36px; }
    .ct-lede{ max-width: none; }
    .ct-form .ct-fields{ grid-template-columns: repeat(2, minmax(0,1fr)); }
    .ct-span-2{ grid-column: span 1; }
    .ct-span-2.ct-wide-md, .ct-span-3, .ct-span-6{ grid-column: 1 / -1; }
    .ct-field--msg textarea{ min-height: 120px; }
    .ct-proof__grid{ grid-template-columns: minmax(0,1fr); gap: 36px; }
    .ct-proof{ padding-top: 64px; }
    .ct-thanks{ grid-template-columns: auto minmax(0,1fr); }
    .ct-thanks__actions{ grid-column: 1 / -1; }
  }
  @media (max-width: 720px){
    .ct-banner{ padding: 40px 28px 128px; border-radius: 22px; }
    .ct-banner__meta{ flex-direction:column; gap:8px; }
    .ct-banner__meta span + span::before{ display:none; }
    .ct-card__top{ flex-direction:column; align-items:stretch; gap: 16px; }
    .ct-progress{ flex-basis:auto; }
    .ct-card__foot{ flex-direction: column-reverse; align-items:stretch; }
    .ct-form .submit-btn{ width:100%; border-radius: 14px; }
    .ct-disclaimer{ align-items:flex-start; }
  }
  @media (max-width: 640px){
    .ct-wrap{ padding: 0 16px; }
    .ct-top{ padding: 44px 0 40px; }
    .ct-lede{ font-size: 16px; }
    .ct-detail{ grid-template-columns: 42px minmax(0,1fr) auto; gap: 14px; }
    .ct-detail__icon{ width:42px; height:42px; }
    .ct-detail strong{ font-size: 16px; }
    .ct-banner{ padding: 34px 22px 120px; }
    .ct-formsec{ padding: 0 8px; margin-top: -96px; }
    .ct-card{ padding: 24px 18px 20px; border-radius: 20px; }
    .ct-form .ct-fields{ grid-template-columns: minmax(0,1fr); gap: 22px; }
    .ct-span-2, .ct-span-3, .ct-span-6{ grid-column: 1 / -1; }
    .ct-pill span{ padding: 9px 12px; font-size: 13.5px; }
    .ct-quote{ padding-left: 20px; }
    .ct-logos-box{ padding: 18px; }
    .ct-logos{ gap: 14px; }
    .ct-logo{ height: 38px; padding: 0; }
    .ct-logo img{ max-height: 36px; }
    .ct-thanks{ grid-template-columns: minmax(0,1fr); text-align:center; justify-items:center; gap: 20px; }
    .ct-thanks__actions{ width:100%; }
    .ct-thanks__actions .ct-btn{ width:100%; justify-content:center; }
  }
  @media (max-width: 380px){
    .ct-form .ct-phone select{ padding-left: 10px; padding-right: 24px; font-size: 13px; }
    .ct-phone .ct-cc::after{ right: 9px; }
    .ct-form .ct-phone input[type="tel"]{ padding-left: 36px; }
    .ct-form .ct-phone .ct-input > svg{ left: 12px; }
  }

  @media (prefers-reduced-motion: reduce){
    .ct-page *, .ct-page *::before, .ct-page *::after{ animation: none !important; transition: none !important; }
    .ct-in, .ct-reveal{ opacity:1; transform:none; }
    .ct-title em::after{ transform:none; }
    .ct-pulse path{ stroke-dashoffset: 0; }
  }
</style>
<link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php include 'header.php'; ?>
<main class="ct-page">

  <!-- ============ INTRO + DETAILS ============ -->
  <section class="ct-top">
    <div class="ct-wrap ct-top__grid">
      <div class="ct-intro">
        <div class="ct-eyebrow ct-in" style="--d:0"><span class="ct-live" aria-hidden="true"></span>Get in touch</div>

        <h1 class="ct-title ct-in" style="--d:1">Let's talk about<br><em>your next project.</em></h1>
        <p class="ct-lede ct-in" style="--d:2">
          Tell us a bit about what you're building. A real person from our team
          will get back to you within one business day — no forms disappearing
          into a queue, no automated hand-offs.
        </p>
      </div>

      <div class="ct-details ct-in" style="--d:3">
        <a class="ct-detail" href="mailto:hello@<?php echo htmlspecialchars($SITE_NAME); ?>">
          <span class="ct-detail__icon"><?php echo render_icon('mail'); ?></span>
          <span><small>Email us</small><strong>hello@<?php echo htmlspecialchars($SITE_NAME); ?></strong></span>
          <span class="ct-detail__go" aria-hidden="true"><?php echo render_icon('arrow'); ?></span>
        </a>
        <a class="ct-detail" href="tel:+919526157470">
          <span class="ct-detail__icon"><?php echo render_icon('phone'); ?></span>
          <span><small>Call or WhatsApp</small><strong>+91 9526157470</strong></span>
          <span class="ct-detail__go" aria-hidden="true"><?php echo render_icon('arrow'); ?></span>
        </a>
        <div class="ct-detail ct-detail--office">
          <span class="ct-detail__icon" aria-hidden="true"><?php echo render_icon('pin'); ?></span>
          <div>
            <h4>Office</h4>
            <p>NK Tower, North Karassery Jn.</p>
            <p>Mukkam – Areekode Road, Mukkam,</p>
            <p>Kozhikode, Kerala, India</p>
            <span class="ct-hours">Monday – Friday: 9:00 AM – 6:00 PM (IST)</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ BANNER ============ -->
  <section class="ct-banner-sec">
    <div class="ct-wrap">
      <div class="ct-banner ct-in" style="--d:4">
        <svg class="ct-pulse" viewBox="0 0 1200 60" preserveAspectRatio="none" aria-hidden="true">
          <defs><linearGradient id="ctPulseGrad" x1="0" x2="1"><stop offset="0" stop-color="#3B5BF5" stop-opacity="0"/><stop offset=".5" stop-color="#7C93FF"/><stop offset="1" stop-color="#38BDF8" stop-opacity="0"/></linearGradient></defs>
          <path d="M0 30 H360 L380 30 L395 8 L412 52 L428 18 L440 30 H760 L780 30 L795 8 L812 52 L828 18 L840 30 H1200"/>
        </svg>
        <div>
          <span class="ct-banner__kicker"><?php echo render_icon('chat'); ?> Project enquiry</span>
          <h2>Tell us about your hospital or clinic</h2>
          <div class="ct-banner__meta">
            <span><?php echo render_icon('clock'); ?>Takes about 2 minutes</span>
            <span><?php echo render_icon('users'); ?>Reply within 24 hrs</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ FORM (wide card) ============ -->
  <section class="ct-formsec" id="ct-form">
    <div class="ct-wrap">
      <div class="ct-card ct-in" style="--d:3">
          <?php if ($success): ?>
            <div class="ct-thanks">
              <div class="ct-thanks__icon">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
              </div>
              <div class="ct-thanks__text">
              <h3>Thanks, we've got your details.</h3>
              <p>
                Employee from our team will contact you on WhatsApp or by phone within 24&nbsp;hrs.<br>
                Want to talk sooner?
              </p>
              </div>
              <div class="ct-thanks__actions">
                <a class="ct-btn ct-btn--wa" href="https://wa.me/919526157470?text=Hi%20Digibeat%2C%20I%20just%20submitted%20my%20hospital%2Fclinic%20project%20details." target="_blank" rel="noopener">
                  <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                  WhatsApp us now
                </a>
                <!-- <a class="ct-btn ct-btn--ghost" href="https://calendly.com/digibeat" target="_blank" rel="noopener">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                  Book a 20-minute call
                </a> -->
              </div>
            </div>
          <?php else: ?>
            <div class="ct-card__top">
              <h3><span aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h5"/></svg></span>Your project details</h3>
              <div class="ct-progress" id="ctProgress" aria-hidden="true">
                <div class="ct-progress__bar"><i></i></div>
                <span class="ct-progress__txt">0% complete</span>
              </div>
            </div>

            <?php if (!empty($errors)): ?>
              <div class="ct-alert" role="alert">
                Please fix the following:
                <ul>
                  <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>

            <form method="POST" action="" id="contactForm" class="ct-form">
            <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
            <input type="hidden" name="form_ts" value="<?php echo time(); ?>">

            <!-- Honeypot: hidden from humans, bots fill it -->
            <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
              <label for="website">Leave this field empty</label>
              <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="ct-fields">
              <div class="ct-field ct-span-2">
                <label class="ct-label" for="first_name"><span>First Name <b class="ct-req">*</b></span></label>
                <div class="ct-input">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  <input type="text" id="first_name" name="first_name" placeholder="Your name" autocomplete="given-name"
                         value="<?php echo old('first_name', $_POST ?? []); ?>" required>
                </div>
              </div>

              <div class="ct-field ct-span-2">
                <label class="ct-label" for="last_name"><span>Last Name <b class="ct-req">*</b></span></label>
                <div class="ct-input">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  <input type="text" id="last_name" name="last_name" placeholder="Last name" autocomplete="family-name"
                         value="<?php echo old('last_name', $_POST ?? []); ?>" required>
                </div>
              </div>

            <!-- Hospital or organisation -->
            <div class="ct-field ct-span-2 ct-wide-md">
              <label class="ct-label" for="hospital_org"><span>Hospital or organisation <b class="ct-req">*</b></span></label>
              <div class="ct-input">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M12 9v6M9 12h6"/></svg>
                <input type="text" id="hospital_org" name="hospital_org" placeholder="e.g. City Care Clinic" autocomplete="organization"
                       value="<?php echo old('hospital_org', $_POST ?? []); ?>" required>
              </div>
            </div>

            <!-- Phone / WhatsApp -->
            <div class="ct-field ct-span-3">
              <label class="ct-label" for="phone"><span>Phone / WhatsApp <b class="ct-req">*</b></span></label>
              <div class="ct-phone">
                <div class="ct-cc">
                  <select name="country_code" id="country_code" aria-label="Country Code">
                    <?php $sel_cc = old('country_code', $_POST ?? []) ?: '+91'; ?>
                    <option value="+91" <?php echo $sel_cc === '+91' ? 'selected' : ''; ?>>+91 (India)</option>
                    <option value="+971" <?php echo $sel_cc === '+971' ? 'selected' : ''; ?>>+971 (UAE)</option>
                    <option value="+966" <?php echo $sel_cc === '+966' ? 'selected' : ''; ?>>+966 (KSA)</option>
                    <option value="+974" <?php echo $sel_cc === '+974' ? 'selected' : ''; ?>>+974 (Qatar)</option>
                    <option value="+968" <?php echo $sel_cc === '+968' ? 'selected' : ''; ?>>+968 (Oman)</option>
                    <option value="+965" <?php echo $sel_cc === '+965' ? 'selected' : ''; ?>>+965 (Kuwait)</option>
                    <option value="+973" <?php echo $sel_cc === '+973' ? 'selected' : ''; ?>>+973 (Bahrain)</option>
                    <option value="+44" <?php echo $sel_cc === '+44' ? 'selected' : ''; ?>>+44 (UK)</option>
                    <option value="+1" <?php echo $sel_cc === '+1' ? 'selected' : ''; ?>>+1 (US)</option>
                  </select>
                </div>
                <div class="ct-input">
                  <?php echo render_icon('phone'); ?>
                  <input type="tel" id="phone" name="phone" placeholder="We'll WhatsApp or call you on this number" autocomplete="tel-national"
                         value="<?php echo old('phone', $_POST ?? []); ?>" required>
                </div>
              </div>
            </div>

            <!-- Email -->
            <div class="ct-field ct-span-3">
              <label class="ct-label" for="email"><span>Email <b class="ct-req">*</b></span></label>
              <div class="ct-input">
                <?php echo render_icon('mail'); ?>
                <input type="email" id="email" name="email" placeholder="name@hospital.com" autocomplete="email"
                       value="<?php echo old('email', $_POST ?? []); ?>" required>
              </div>
            </div>

            <!-- What do you need? (pick one) -->
            <div class="ct-field ct-span-6" role="radiogroup" aria-labelledby="ct-need-label">
              <div class="ct-label" id="ct-need-label"><span>What do you need? <b class="ct-req">*</b></span></div>
              <div class="ct-pills">
                <?php
                $needs = [
                  'New website',
                  'Redesign',
                  'More patients from Google & ads',
                  'Website maintenance',
                  'Something else'
                ];
                $need_icons = [
                  'New website'                     => '<path d="M12 5v14M5 12h14"/>',
                  'Redesign'                        => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
                  'More patients from Google & ads' => '<path d="m22 7-8.5 8.5-5-5L2 17"/><path d="M16 7h6v6"/>',
                  'Website maintenance'             => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
                  'Something else'                  => '<circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>',
                ];
                $selected_need = old('service_need', $_POST ?? []);
                foreach ($needs as $need_opt):
                  $is_checked = ($selected_need === htmlspecialchars($need_opt, ENT_QUOTES)) ? 'checked' : '';
                ?>
                  <label class="ct-pill">
                    <input type="radio" name="service_need" value="<?php echo htmlspecialchars($need_opt); ?>" <?php echo $is_checked; ?> required>
                    <span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $need_icons[$need_opt] ?? ''; ?></svg><?php echo htmlspecialchars($need_opt); ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Rough budget (pick one, optional) -->
            <div class="ct-field ct-span-6" role="radiogroup" aria-labelledby="ct-budget-label">
              <div class="ct-label" id="ct-budget-label"><span>Rough budget <span class="ct-opt">(Optional)</span></span></div>
              <?php
              $selected_budget = old('budget', $_POST ?? []);
              $budget_alias = [
                'Less than ₹50,000'    => 'Less than 50,000',
                '₹50,000 – ₹1,00,000'  => '50,000 - 100,000',
                '₹1,00,000 and above'  => '100,000 and above',
              ];
              if (isset($budget_alias[$selected_budget])) $selected_budget = $budget_alias[$selected_budget];
              $budgets = ['Not sure yet', 'Less than 50,000', '50,000 - 100,000', '100,000 and above'];
              ?>
              <div class="ct-pills ct-pills--budget">
                <?php foreach ($budgets as $b): ?>
                  <label class="ct-pill">
                    <input type="radio" name="budget" value="<?php echo htmlspecialchars($b); ?>" <?php echo $selected_budget === $b ? 'checked' : ''; ?>>
                    <span><?php echo htmlspecialchars($b); ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Anything else? -->
            <div class="ct-field ct-span-6 ct-field--msg">
              <label class="ct-label" for="message"><span>Anything else? <span class="ct-opt">(Optional)</span></span><span class="ct-count" id="ctCount" aria-live="polite"></span></label>
              <textarea id="message" name="message" placeholder="Your current website link helps"><?php echo old('message', $_POST ?? []); ?></textarea>
            </div>
            </div>

            <div class="ct-card__foot">
              <p class="ct-disclaimer">
                <?php echo render_icon('shield'); ?>
                 Your information is kept confidential and used only to connect you with the right experts
              </p>
              <button type="submit" class="submit-btn">
                <span class="submit-label">Send my project details</span>
                <svg class="ct-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                <span class="ct-spin" aria-hidden="true"></span>
              </button>
            </div>
          </form>
          <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ============ SOCIAL PROOF ============ -->
  <section class="ct-proof">
    <div class="ct-wrap ct-proof__grid">
      <div class="ct-reveal">
        <div class="ct-quote">
          <span class="ct-quote__mark" aria-hidden="true">&rdquo;</span>
          <div class="ct-stars" aria-label="5 out of 5 stars">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          </div>
          <blockquote>
            &ldquo;Efficient and responsive web support provided by DigiBeat for Baby Memorial Hospital for past many years. Always quick to resolve issues and maintain smooth digital operations.&rdquo;
          </blockquote>
          <div class="ct-author">
            <div class="ct-avatar">
              <span>K</span>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/testimonials/kamal.webp" alt="Mr. Kamal K" width="46" height="46" onload="this.previousElementSibling.remove()" onerror="this.remove()" style="position:absolute;inset:0">
            </div>
            <div>
              <strong>Mr. Kamal K</strong>
              <span>Senior Manager, Baby Memorial Hospitals</span>
            </div>
          </div>
        </div>
      </div>
      <div class="ct-logos-box ct-reveal">
        <div class="ct-logos-label">Trusted by leading hospitals</div>
        <div class="ct-logos">
          <div class="ct-logo">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/clients/bmh-color.png" alt="Baby Memorial Hospital" loading="lazy">
          </div>
          <div class="ct-logo">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/clients/elite-color.png" alt="Elite Mission Hospital" loading="lazy">
          </div>
          <div class="ct-logo">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/clients/snims-color.png" alt="SNIMS Hospital" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ SOCIAL MEDIA ICONS ============ -->
  <div class="ct-social">
    <span class="ct-social__label">Follow along</span>
    <div class="ct-social__icons">
      <!-- LinkedIn -->
      <a href="https://www.linkedin.com/company/digibeatonline/" target="_blank" rel="noopener" aria-label="LinkedIn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
      </a>
      <!-- Instagram -->
      <a href="https://www.instagram.com/digibeat.in?igsh=b2ljNnhsMDFpNTZw" target="_blank" rel="noopener" aria-label="Instagram">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37a4 4 0 1 1-7.914 1.174A4 4 0 0 1 16 11.37z"/><path d="M17.5 6.5h.01"/></svg>
      </a>
      <!-- Facebook -->
      <a href="https://www.facebook.com/share/1DJYsXE5Qi/" target="_blank" rel="noopener" aria-label="Facebook">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
      </a>
      <!-- X / Twitter -->
      <a href="https://x.com/" target="_blank" rel="noopener" aria-label="X (Twitter)">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4l16 16"/><path d="M20 4 4 20"/></svg>
      </a>
    </div>
  </div>
</main>

<script>
(function () {
  /* "Open now" badge, worked out in India time */
  var st = document.getElementById('ctStatus');
  if (st && window.Intl) {
    try {
      var parts = new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Kolkata', weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' }).formatToParts(new Date());
      var get = function (t) { var p = parts.find(function (x) { return x.type === t; }); return p ? p.value : ''; };
      var day = get('weekday'), mins = (+get('hour')) * 60 + (+get('minute'));
      var open = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'].indexOf(day) !== -1 && mins >= 540 && mins < 1080;
      st.classList.toggle('is-open', open);
      st.querySelector('b').textContent = open ? 'Open now' : 'Closed now';
      st.hidden = false;
    } catch (e) {}
  }

  /* Reveal sections as they scroll into view */
  var rv = document.querySelectorAll('.ct-reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { threshold: 0.15 });
    rv.forEach(function (el) { io.observe(el); });
  } else { rv.forEach(function (el) { el.classList.add('is-in'); }); }

  var form = document.getElementById('contactForm');
  if (!form) return;

  /* Progress bar: fills as the required fields are completed */
  var bar = document.querySelector('#ctProgress .ct-progress__bar i');
  var txt = document.querySelector('#ctProgress .ct-progress__txt');
  var wrapP = document.getElementById('ctProgress');
  var req = ['first_name', 'last_name', 'hospital_org', 'phone', 'email'];
  function update() {
    var done = 0, total = req.length + 1;
    req.forEach(function (id) {
      var el = document.getElementById(id);
      var ok = el && el.value.trim() !== '' && el.checkValidity();
      if (ok) done++;
      var box = el && el.closest('.ct-input');
      if (box) box.classList.toggle('is-ok', !!ok);
    });
    if (form.querySelector('input[name="service_need"]:checked')) done++;
    var pct = Math.round(done / total * 100);
    if (bar) bar.style.transform = 'scaleX(' + (pct / 100) + ')';
    if (txt) txt.textContent = pct === 100 ? 'Ready to send' : pct + '% complete';
    if (wrapP) wrapP.classList.toggle('is-done', pct === 100);
  }
  form.addEventListener('input', update);
  form.addEventListener('change', update);
  update();

  /* Character count for the message box */
  var msg = document.getElementById('message'), cnt = document.getElementById('ctCount');
  function count() { if (cnt && msg) cnt.textContent = msg.value.length ? msg.value.length + ' characters' : ''; }
  if (msg) { msg.addEventListener('input', count); count(); }
})();
</script>

<!-- ============ OUR LOCATIONS ============ -->
<!-- <section class="locations">
  <div class="loc-wrap">
    <div class="loc-head">
      <div class="loc-eyebrow">Where we work</div>
      <h2>Our Location</h2>
      <p>We work with clients across the globe. Find the office nearest you.</p>
    </div>

    <?php foreach ($locations as $loc): ?>
      <div class="loc-body">
        <div class="loc-card">
          <img class="loc-photo" src="<?php echo htmlspecialchars($loc['image']); ?>" alt="<?php echo htmlspecialchars($loc['country']); ?> office">
          <div class="loc-country">
            <span class="loc-flag"><?php echo $loc['flag']; ?></span>
            <span><?php echo htmlspecialchars(strtoupper($loc['country'])); ?></span>
          </div>
          <p class="loc-address"><?php echo htmlspecialchars($loc['company']) . "\n" . htmlspecialchars($loc['address']); ?></p>
          <a class="loc-map" href="<?php echo htmlspecialchars($loc['map_url']); ?>" target="_blank" rel="noopener"><?php echo render_icon('pin'); ?> Google Map</a>
        </div>

        <div class="enquiry-card">
          <div class="enquiry-top">
            <div class="enquiry-icon"><?php echo render_icon('chat'); ?></div>
            <div class="enquiry-label"><?php echo htmlspecialchars($loc['enquiry']['label']); ?></div>
            <h3>Reach out — we usually reply the same day.</h3>
          </div>

          <div class="enquiry-links">
            <a class="enquiry-link" href="tel:<?php echo htmlspecialchars(preg_replace('/\s+/', '', $loc['enquiry']['phone'])); ?>">
              <span class="left">
                <span class="icon"><?php echo render_icon('phone'); ?></span>
                <span class="text">
                  <small>Call us</small>
                  <strong><?php echo htmlspecialchars($loc['enquiry']['phone']); ?></strong>
                </span>
              </span>
              <span class="arrow"><?php echo render_icon('arrow'); ?></span>
            </a>

            <a class="enquiry-link" href="mailto:<?php echo htmlspecialchars($loc['enquiry']['email']); ?>">
              <span class="left">
                <span class="icon"><?php echo render_icon('mail'); ?></span>
                <span class="text">
                  <small>Email us</small>
                  <strong><?php echo htmlspecialchars($loc['enquiry']['email']); ?></strong>
                </span>
              </span>
              <span class="arrow"><?php echo render_icon('arrow'); ?></span>
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section> -->

<?php if ($RECAPTCHA_SITE_KEY !== ''): ?>
<!-- reCAPTCHA v3 -->
<script src="https://www.google.com/recaptcha/api.js?render=<?php echo esc_attr($RECAPTCHA_SITE_KEY); ?>"></script>
<script>
(function () {
  var form = document.getElementById('contactForm');
  if (!form) return;
  var btn  = form.querySelector('.submit-btn');
  var label = btn.querySelector('.submit-label');
  var siteKey = '<?php echo esc_js($RECAPTCHA_SITE_KEY); ?>';
  var action  = '<?php echo esc_js($RECAPTCHA_ACTION); ?>';

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!form.reportValidity()) return;
    btn.disabled = true;
    btn.classList.add('is-loading');
    if (label) label.textContent = 'Sending…';

    grecaptcha.ready(function () {
      grecaptcha.execute(siteKey, { action: action })
        .then(function (token) {
          document.getElementById('g-recaptcha-response').value = token;
          form.submit();
        })
        .catch(function () {
          btn.disabled = false;
          btn.classList.remove('is-loading');
          if (label) label.textContent = 'Send my project details';
          alert('Spam check failed to load. Please refresh the page and try again.');
        });
    });
  });
})();
</script>
<?php endif; ?>

<?php include 'footer.php'; ?>
</body>

</html>