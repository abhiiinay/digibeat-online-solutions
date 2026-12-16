<?php
/**
 * Digibeat — About Page
 * Fresh layout: intro, heartbeat band, numbers, full-width Vision | Mission,
 * values list, founder band, client logos, closing call to action.
 * Content is data-driven (PHP arrays below) and rendered through
 * simple loops, so copy can be edited in one place.
 */

$pageTitle = "About — Digibeat";

$pillars = [
    [
        "code"   => "SIGNAL_01",
        "label"  => "Vision",
        "title"  => "Our Vision",
        "body"   => "To be the trusted digital partner for healthcare, wellness, and institutional brands — starting in India and the Gulf, built to scale worldwide.",
        "tags"   => ["India", "The Gulf", "Worldwide"],
    ],
    [
        "code"   => "SIGNAL_02",
        "label"  => "Mission",
        "title"  => "Our Mission",
        "body"   => "We help hospitals, clinics, and institutions modernize their digital presence and reach more people — refined in Kerala and the Gulf, built for any market.",
        "tags"   => ["Hospitals", "Clinics", "Institutions"],
    ]
    
];

// Intro — focus chips and the small facts strip under the heading
$focus_areas = ["Hospitals", "Clinics", "Ayurveda & wellness", "Medical colleges"];
// Optional: a wide team/office photo for the hero banner, e.g.
// get_template_directory_uri() . '/assets/images/about-banner.webp'
// Leave empty to show the animated heartbeat banner on its own.
$hero_banner_image = '';

$hero_features = [
    ["title" => "Doctor search",     "text" => "Find the right specialist fast", "icon" => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>'],
    ["title" => "Online booking",    "text" => "Appointments in a few taps",    "icon" => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>'],
    ["title" => "Google visibility", "text" => "Found by patients nearby",      "icon" => '<path d="M23 6 13.5 15.5 8.5 10.5 1 18"/><path d="M17 6h6v6"/>'],
];

// Heartbeat line drawn across the dark band
$ecg_path = "M0 100 L60 100 C70 100 72 86 80 86 C88 86 90 100 98 100 L108 100 L114 118 L124 22 L134 170 L142 100 L156 100 C166 100 168 80 178 80 C188 80 190 100 200 100 L260 100 C270 100 272 86 280 86 C288 86 290 100 298 100 L308 100 L314 118 L324 22 L334 170 L342 100 L356 100 C366 100 368 80 378 80 C388 80 390 100 400 100 L460 100 C470 100 472 86 480 86 C488 86 490 100 498 100 L508 100 L514 118 L524 22 L534 170 L542 100 L556 100 C566 100 568 80 578 80 C588 80 590 100 600 100 L660 100 C670 100 672 86 680 86 C688 86 690 100 698 100 L708 100 L714 118 L724 22 L734 170 L742 100 L756 100 C766 100 768 80 778 80 C788 80 790 100 800 100 L860 100 C870 100 872 86 880 86 C888 86 890 100 898 100 L908 100 L914 118 L924 22 L934 170 L942 100 L956 100 C966 100 968 80 978 80 C988 80 990 100 1000 100 L1060 100 C1070 100 1072 86 1080 86 C1088 86 1090 100 1098 100 L1108 100 L1114 118 L1124 22 L1134 170 L1142 100 L1156 100 C1166 100 1168 80 1178 80 C1188 80 1190 100 1200 100";

$hero_meta = [
    ["label" => "Est.",  "value" => "2020"],
    ["label" => "Based", "value" => "Kozhikode, Kerala"],
    ["label" => "Serving", "value" => "India & the Gulf"],
];

$values = [
    [
        "title" => "Client Before Code",
        "body" => "We build trust before we build technology.",
        "svg" => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" /></svg>'
    ],
    [
        "title" => "Own the Outcome",
        "body" => "If it’s ours to do, we make sure it gets done — and done right.",
        "svg" => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10" /><circle cx="12" cy="12" r="6" /><circle cx="12" cy="12" r="2" /></svg>'
    ],
    [
        "title" => "Clarity Builds Confidence",
        "body" => "Transparency isn’t optional; it’s how we work.",
        "svg" => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" /><circle cx="12" cy="12" r="3" /></svg>'
    ],
    [
        "title" => "Grow, Learn, Repeat",
        "body" => "We evolve so our clients can grow too.",
        "svg" => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18" /><polyline points="17 6 23 6 23 12" /></svg>'
    ],
    [
        "title" => "Integrity in Every Pixel",
        "body" => "We deliver what we promise — and only promise what we can deliver.",
        "svg" => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /></svg>'
    ]
];



$stats = [
    ["value" => "5+",   "label" => "Years of Expertise"],
    ["value" => "50+",  "label" => "Clients Globally"],
    ["value" => "100+", "label" => "Successful Projects"],
];

$about_clients = [
    ['name' => 'ZeeQue Preschool',                    'logo' => get_template_directory_uri() . '/assets/clients/zeee.webp', 'class' => 'logo-sm'],
    ['name' => 'Markaz',                               'logo' => get_template_directory_uri() . '/assets/clients/markaz.webp'],
    ['name' => 'Utthan',                                'logo' => get_template_directory_uri() . '/assets/clients/utthan.webp'],
    ['name' => 'BMH',                                   'logo' => get_template_directory_uri() . '/assets/clients/bmh.webp'],
    ['name' => 'Edhini Ayurveda',                       'logo' => get_template_directory_uri() . '/assets/clients/edhini.webp'],
    ['name' => 'ALA BMCON',                             'logo' => get_template_directory_uri() . '/assets/clients/bmc.webp'],
    ['name' => 'Dr. Alk',                               'logo' => get_template_directory_uri() . '/assets/clients/alk.webp'],
    ['name' => 'Prime Ston',                            'logo' => get_template_directory_uri() . '/assets/clients/prime.webp'],
    ['name' => 'Gulf Decorex',                          'logo' => get_template_directory_uri() . '/assets/clients/gulf.webp'],
    ['name' => 'Medichem Disinfectant Industries',      'logo' => get_template_directory_uri() . '/assets/clients/medichem.webp'],
    ['name' => "Dr. Sameeha's Homoeo Home",             'logo' => get_template_directory_uri() . '/assets/clients/drsame.webp'],
    ['name' => 'Gurudeva Charitable Trust',             'logo' => get_template_directory_uri() . '/assets/clients/guru.webp'],
    ['name' => 'Sree Narayana Institute of Medical Sciences', 'logo' => get_template_directory_uri() . '/assets/clients/sreen.webp', 'class' => 'logo-xl'],
    ['name' => 'Hulul Tech',                            'logo' => get_template_directory_uri() . '/assets/clients/hulul.webp'],
    ['name' => 'Ayyoobi Educity',                       'logo' => get_template_directory_uri() . '/assets/clients/ayoobi.webp'],
    ['name' => 'Elite Mission Hospital',                'logo' => get_template_directory_uri() . '/assets/clients/elite.webp'],
    ['name' => 'ph7 Indian Organic Spices',             'logo' => get_template_directory_uri() . '/assets/clients/ph7.webp'],
    ['name' => 'AVP',                                   'logo' => get_template_directory_uri() . '/assets/clients/avp.webp'],
    ['name' => 'Tree Health Care',                      'logo' => get_template_directory_uri() . '/assets/clients/tree.webp'],
    ['name' => 'Jajini',                                'logo' => get_template_directory_uri() . '/assets/clients/jajini.webp'],
];

$founder = [
    "name"  => "Rashid U",
    "role"  => "Founder, Digibeat Online Solutions",
    "photo" => get_template_directory_uri() . '/assets/images/rashid1.webp',
    "alt"   => "Rashid U, founder of Digibeat, in a suit looking to the side",
    "quote" => "",
];

$founder_timeline = [
    ["year" => "",  "title" => "", "body" => "Rashid started out in 2015 as a Junior PHP Developer — writing code, not strategy. Over the next five years, he worked across IT companies in India and Qatar, learning how software gets built for industries that can't afford to get it wrong."],
    ["year" => "",  "title" => "", "body" => "In 2020, he came home to Kerala and founded DigiBeat Online Solutions — with one belief: businesses that carry real responsibility, like hospitals and healthcare institutions, deserve digital partners who understand what's actually at stake, not just agencies chasing every industry at once."],
    ["year" => "", "title" => "", "body" => "That focus paid off. Today, DigiBeat is trusted by some of Kerala's leading multi-specialty hospitals and healthcare institutions — including Baby Memorial Hospital, Sree Narayana Medical College, Elite Mission Hospital, Edhini Ayurveda Hospital, and Coimbatore Ayurvedic Centre — building websites, applications, and digital strategies where accuracy, trust, and patient experience aren't optional."],
    ["year" => "",  "title" => "", "body" => "DigiBeat isn't trying to be everything to everyone. It's built to be the go-to digital partner for institutions where getting it right actually matters."],

    ];

$founder_social = [
    ["name" => "Facebook",  "url" => "https://www.facebook.com/rashidukdr", "path" => "M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.4v7A10 10 0 0 0 22 12"],
    ["name" => "Instagram", "url" => "https://www.instagram.com/rashidukodiyathur/", "path" => "M12 2.2c2.7 0 3 0 4 .1 1 0 1.7.2 2.1.4.5.2.9.5 1.3.9.4.4.7.8.9 1.3.2.4.3 1.1.4 2.1.1 1 .1 1.3.1 4s0 3-.1 4c0 1-.2 1.7-.4 2.1-.2.5-.5.9-.9 1.3-.4.4-.8.7-1.3.9-.4.2-1.1.3-2.1.4-1 .1-1.3.1-4 .1s-3 0-4-.1c-1 0-1.7-.2-2.1-.4-.5-.2-.9-.5-1.3-.9-.4-.4-.7-.8-.9-1.3-.2-.4-.3-1.1-.4-2.1-.1-1-.1-1.3-.1-4s0-3 .1-4c0-1 .2-1.7.4-2.1.2-.5.5-.9.9-1.3.4-.4.8-.7 1.3-.9.4-.2 1.1-.3 2.1-.4 1-.1 1.3-.1 4-.1M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10m0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4M17.4 5.6a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4"],
    ["name" => "LinkedIn",  "url" => "https://www.linkedin.com/in/rashidukdr", "path" => "M6.9 8.4H3.6V20h3.3zM5.3 3.4a1.9 1.9 0 1 0 0 3.8 1.9 1.9 0 0 0 0-3.8M20.4 20h-3.3v-6c0-1.4 0-3.3-2-3.3s-2.3 1.6-2.3 3.2V20H9.5V8.4h3.2v1.6h.1c.4-.8 1.5-1.7 3.2-1.7 3.4 0 4.4 2.2 4.4 5.2z"],
    [
    "name" => "Website",
    "url"  => "https://www.rashidu.com/",
    "path" => "M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm6.93 9h-3.05a15.7 15.7 0 0 0-1.38-5.03A8.03 8.03 0 0 1 18.93 11zM12 4c.83 1.2 1.8 3.39 2.03 7H9.97C10.2 7.39 11.17 5.2 12 4zM4.07 13h3.05c.14 1.79.61 3.53 1.38 5.03A8.03 8.03 0 0 1 4.07 13zm3.05-2H4.07a8.03 8.03 0 0 1 4.43-5.03A15.7 15.7 0 0 0 7.12 11zm4.88 9c-.83-1.2-1.8-3.39-2.03-7h4.06c-.23 3.61-1.2 5.8-2.03 7zm2.5-1.97A15.7 15.7 0 0 0 15.88 13h3.05a8.03 8.03 0 0 1-4.43 5.03z"
]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!current_theme_supports('title-tag')): ?>
<title><?php echo function_exists('wp_get_document_title') ? wp_get_document_title() : 'About Us – Digibeat Online Solutions'; ?></title>
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  /*
   * Hellix is a commercial font (not hosted on Google Fonts), so it's
   * loaded via @font-face. Drop your licensed font files into an
   * "assets/fonts/" folder next to this page (or update the src paths
   * below) — filenames/weights are just examples, adjust to match what
   * you were given. Until those files are in place, the browser will
   * fall back to the sans-serif stack for body copy.
   */
  @font-face {
    font-family: 'Hellix';
    src: url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-Regular.woff2') format('woff2'),
         url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-Regular.woff') format('woff');
    font-weight: 400;
    font-style: normal;
    font-display: swap;
  }
  @font-face {
    font-family: 'Hellix';
    src: url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-Medium.woff2') format('woff2'),
         url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-Medium.woff') format('woff');
    font-weight: 500;
    font-style: normal;
    font-display: swap;
  }
  @font-face {
    font-family: 'Hellix';
    src: url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-SemiBold.woff2') format('woff2'),
         url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-SemiBold.woff') format('woff');
    font-weight: 600;
    font-style: normal;
    font-display: swap;
  }
  @font-face {
    font-family: 'Hellix';
    src: url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-Bold.woff2') format('woff2'),
         url('<?php echo get_template_directory_uri(); ?>/assets/fonts/Hellix-Bold.woff') format('woff');
    font-weight: 700;
    font-style: normal;
    font-display: swap;
  }

  :root{
    --ink:#0b0b0e;
    --ink-soft:#4a4a52;
    --paper:#ffffff;
    --paper-soft:#ffffff;
    --line:#e6e6ec;
    --blue:#5546e8;
    --blue-deep:#3d32b0;
    --pass:#00b57a;
    --pass-soft:#e5f8f1;
    --radius:14px;
    --display: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --body: 'Hellix', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --mono: 'IBM Plex Mono', monospace;
  }
  html, body {
    background: #ffffff !important;
  }
  /* hidden on both html and body stops the founder photo staying in place while you scroll */
  html { overflow-x: hidden; }
  body { overflow-x: clip !important; }
  *{box-sizing:border-box;}
  html{scroll-behavior:smooth;}
  body{
    margin:0;
    background:var(--paper);
    color:var(--ink);
    font-family:var(--body);
    line-height:1.5;
    -webkit-font-smoothing:antialiased;
  }
  a{color:inherit;}
  img{display:block;max-width:100%;}
  .wrap{max-width:1180px;margin:0 auto;padding-left:32px;padding-right:32px;}

  :focus-visible{outline:2px solid var(--blue);outline-offset:3px;}

  /* Headings across the page use Inter */
  h1, h2, h3, h4, h5, h6 {
    font-family: var(--display);
    color: #0b0b0e !important;
  }

  /* =================================================================
     ABOUT PAGE — fresh layout
     Rhythm: white intro → dark heartbeat band → numbers → full-width
     Vision | Mission → values list → founder band → client logos → close
     ================================================================= */
  :root{ --navy:#0d0c1d; --tint:#f5f4ff; --mint:#eafaf3; }

  /* Reveal on scroll (content stays visible if JS is off) */
  .ab-js .ax-reveal{opacity:0;transform:translateY(24px);transition:opacity .8s cubic-bezier(.16,1,.3,1),transform .8s cubic-bezier(.16,1,.3,1);transition-delay:var(--d,0s);}
  .ab-js .ax-reveal.is-in{opacity:1;transform:none;}

  .ax-label{display:block;margin:0 0 18px;font-family:var(--display);font-size:14px;font-weight:600;color:var(--blue);letter-spacing:0;}
  .ax-h2{font-size:clamp(32px,4vw,54px);font-weight:700;line-height:1.04;letter-spacing:-.035em;margin:0;}

  /* ---------- 1. INTRO ---------- */
  .ax-hero{padding-top:96px;padding-bottom:72px;}
  .ax-hero h1{
    font-size:clamp(44px,7.6vw,112px);font-weight:700;line-height:.98;letter-spacing:-.05em;
    margin:0 0 64px;max-width:13ch;
  }
  .ax-hero h1 em{font-style:normal;color:var(--blue);}
  .ax-hero__row{
    display:grid;grid-template-columns:1.5fr 1fr 1fr;gap:48px;
    padding-top:32px;border-top:1px solid var(--line);
  }
  .ax-lead{margin:0;font-size:19px;line-height:1.6;color:var(--ink);max-width:40ch;}
  .ax-chips{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px;}
  .ax-chips li{display:flex;align-items:center;gap:12px;font-size:16px;font-weight:500;color:var(--ink);}
  .ax-chips li::before{content:"";width:8px;height:8px;border-radius:50%;background:var(--pass);flex-shrink:0;}
  .ax-facts{margin:0;display:flex;flex-direction:column;gap:14px;}
  .ax-facts div{display:flex;flex-direction:column;gap:2px;}
  .ax-facts dt{font-size:13px;color:var(--ink-soft);}
  .ax-facts dd{margin:0;font-family:var(--display);font-size:17px;font-weight:600;color:var(--ink);}

  /* ---------- 2. HEARTBEAT BAND (full width) ---------- */
  .ax-band{position:relative;overflow:hidden;isolation:isolate;background:var(--navy);color:#fff;padding:150px 0 72px;}
  .ax-band__photo{position:absolute;inset:0;z-index:-3;width:100%;height:100%;object-fit:cover;}
  .ax-band--photo::before{content:"";position:absolute;inset:0;z-index:-2;background:linear-gradient(90deg,rgba(13,12,29,.94),rgba(13,12,29,.7) 60%,rgba(13,12,29,.45));}
  .ax-band__ecg{position:absolute;left:0;top:28px;width:100%;height:120px;z-index:-1;overflow:visible;}
  .ax-ecg-base{fill:none;stroke:rgba(255,255,255,.12);stroke-width:1.5;vector-effect:non-scaling-stroke;}
  .ax-ecg-run{
    fill:none;stroke:var(--pass);stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round;
    vector-effect:non-scaling-stroke;stroke-dasharray:160 840;stroke-dashoffset:1000;
    animation:ax-ecg 4.5s linear infinite;
  }
  @keyframes ax-ecg{to{stroke-dashoffset:0;}}
  .ax-band__inner{display:grid;grid-template-columns:1fr 1.25fr;gap:64px;align-items:end;}
  .ax-live{display:inline-flex;align-items:center;gap:10px;font-size:14px;font-weight:500;color:rgba(255,255,255,.7);margin-bottom:18px;}
  .ax-live i{position:relative;width:8px;height:8px;border-radius:50%;background:var(--pass);}
  .ax-live i::after{content:"";position:absolute;inset:0;border-radius:50%;background:var(--pass);animation:ax-ping 1.8s cubic-bezier(0,0,.2,1) infinite;}
  @keyframes ax-ping{to{transform:scale(2.8);opacity:0;}}
  .ax-band h2{color:#fff !important;font-size:clamp(28px,3.2vw,44px);font-weight:700;line-height:1.1;letter-spacing:-.03em;margin:0;}
  .ax-features{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(3,1fr);}
  .ax-features li{padding:4px 24px 4px 24px;border-left:1px solid rgba(255,255,255,.14);}
  .ax-features__ico{display:grid;place-items:center;width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.08);color:var(--pass);margin-bottom:18px;}
  .ax-features li:nth-child(2) .ax-features__ico{color:#9d93ff;}
  .ax-features__ico svg{width:20px;height:20px;}
  .ax-features b{display:block;font-family:var(--display);font-size:17px;font-weight:600;color:#fff;margin-bottom:4px;}
  .ax-features span{font-size:14.5px;line-height:1.5;color:rgba(255,255,255,.62);}

  /* ---------- 3. NUMBERS ---------- */
  .ax-numbers{padding-top:110px;padding-bottom:110px;display:grid;grid-template-columns:1fr 1.5fr;gap:64px;align-items:start;}
  .ax-numbers__intro p{margin:20px 0 0;font-size:16.5px;line-height:1.7;color:var(--ink-soft);max-width:38ch;}
  .ax-numbers__grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px;}
  .ax-num{padding-top:22px;border-top:2px solid var(--ink);}
  .ax-num:nth-child(2){border-top-color:var(--blue);}
  .ax-num:nth-child(3){border-top-color:var(--pass);}
  .ax-num__value{font-family:var(--display);font-size:clamp(52px,6vw,88px);font-weight:700;line-height:1;letter-spacing:-.05em;color:var(--ink);font-variant-numeric:tabular-nums;}
  .ax-num__label{margin-top:12px;font-size:15px;color:var(--ink-soft);}

  /* ---------- 4. VISION | MISSION (full width) ---------- */
  .ax-vm{display:grid;grid-template-columns:1fr 1fr;}
  .ax-vm__half{position:relative;overflow:hidden;isolation:isolate;display:flex;flex-direction:column;min-height:440px;}
  .ax-vm__half--vision{background:var(--navy);color:#fff;padding:88px 64px 88px max(32px, calc(100% - 558px));}
  .ax-vm__half--mission{background:var(--mint);padding:88px max(32px, calc(100% - 558px)) 88px 64px;}
  .ax-vm__half--vision::before{content:"";position:absolute;z-index:-1;width:520px;height:520px;right:-220px;top:-260px;border-radius:50%;background:radial-gradient(circle,rgba(85,70,232,.55),transparent 65%);}
  .ax-vm__icon{display:grid;place-items:center;width:52px;height:52px;border-radius:14px;margin-bottom:auto;}
  .ax-vm__icon svg{width:24px;height:24px;}
  .ax-vm__half--vision .ax-vm__icon{background:rgba(255,255,255,.08);color:#9d93ff;}
  .ax-vm__half--mission .ax-vm__icon{background:var(--pass);color:#fff;}
  .ax-vm h3{margin:56px 0 16px;font-size:15px;font-weight:600;letter-spacing:0;}
  .ax-vm__half--vision h3{color:#9d93ff !important;}
  .ax-vm__half--mission h3{color:#047857 !important;}
  .ax-vm__text{margin:0 0 28px;font-family:var(--display);font-size:clamp(22px,2.2vw,30px);font-weight:500;line-height:1.3;letter-spacing:-.02em;}
  .ax-vm__half--vision .ax-vm__text{color:#fff;}
  .ax-vm__half--mission .ax-vm__text{color:var(--ink);}
  .ax-vm__tags{display:flex;flex-wrap:wrap;gap:8px;}
  .ax-vm__tags span{font-size:13.5px;font-weight:500;padding:7px 14px;border-radius:999px;}
  .ax-vm__half--vision .ax-vm__tags span{background:rgba(255,255,255,.08);color:rgba(255,255,255,.82);}
  .ax-vm__half--mission .ax-vm__tags span{background:#fff;color:#047857;}

  /* ---------- 5. VALUES (numbered list, no cards) ---------- */
  .ax-values{padding-top:120px;padding-bottom:100px;display:grid;grid-template-columns:1fr 1.45fr;gap:72px;align-items:start;}
  .ax-values__intro{position:sticky;top:110px;}
  .ax-values__intro p{margin:20px 0 0;font-size:16.5px;line-height:1.7;color:var(--ink-soft);max-width:36ch;}
  .ax-vlist{list-style:none;margin:0;padding:0;border-top:1px solid var(--line);}
  .ax-val{
    display:grid;grid-template-columns:56px 1fr 48px;gap:20px;align-items:start;
    padding:30px 20px 30px 8px;border-bottom:1px solid var(--line);
    transition:background .3s ease,padding .3s ease;
  }
  .ax-val__num{font-family:var(--display);font-size:15px;font-weight:600;color:#a0a0ab;padding-top:6px;transition:color .3s ease;}
  .ax-val h3{margin:0 0 6px;font-size:clamp(21px,2vw,26px);font-weight:700;letter-spacing:-.02em;line-height:1.2;}
  .ax-val p{margin:0;font-size:16px;line-height:1.6;color:var(--ink-soft);}
  .ax-val__note{display:inline-block;margin-top:12px;font-size:13px;font-weight:600;color:var(--blue);background:var(--tint);padding:5px 12px;border-radius:999px;}
  .ax-val__icon{display:grid;place-items:center;width:48px;height:48px;border-radius:14px;background:var(--tint);color:var(--blue);transition:background .3s ease,color .3s ease,transform .4s cubic-bezier(.16,1,.3,1);}
  .ax-val__icon svg{width:22px;height:22px;}
  .ax-val:hover{background:var(--tint);padding-left:20px;}
  .ax-val:hover .ax-val__num{color:var(--blue);}
  .ax-val:hover .ax-val__icon{background:var(--blue);color:#fff;transform:rotate(-8deg);}

  /* ---------- 6. FOUNDER (full-width tinted band) ---------- */
  .ax-founder{background:#fff;padding:0 0 110px;}
  .ax-founder__grid{display:grid;grid-template-columns:.9fr 1.1fr;gap:72px;align-items:start;padding-top:100px;}
  /* thin line between the values list and this section, inside the page margins */
  .ax-founder .wrap.ax-founder__grid{position:relative;}
  .ax-founder .wrap.ax-founder__grid::before{content:"";position:absolute;top:0;left:32px;right:32px;height:1px;background:var(--line);}
  .ax-founder__side{position:sticky;top:100px;}
  .ax-founder__photo{position:relative;border-radius:20px;overflow:hidden;aspect-ratio:4/5;background:var(--tint);}
  .ax-founder__photo > img{width:100%;height:100%;object-fit:cover;}
  .ax-founder__badge{position:absolute;left:0;bottom:0;background:#fff;border-radius:0 16px 0 0;padding:14px 20px 12px 16px;display:flex;align-items:center;box-shadow:0 -8px 24px rgba(11,11,14,.08);}
  .ax-founder__badge img{height:24px;width:auto;max-width:120px;display:block;}
  .ax-social{display:flex;gap:10px;margin-top:20px;flex-wrap:wrap;}
  .ax-social a{width:40px;height:40px;border-radius:50%;background:#fff;border:1px solid var(--line);display:flex;align-items:center;justify-content:center;color:var(--blue);transition:background .15s ease,color .15s ease;}
  .ax-social a:hover{background:var(--blue);border-color:var(--blue);color:#fff;}
  .ax-social svg{width:16px;height:16px;fill:currentColor;}
  .ax-founder__label{display:flex;align-items:center;gap:12px;margin:0 0 20px;font-family:var(--display);font-size:15px;font-weight:600;color:var(--blue) !important;opacity:1;visibility:visible;}
  .ax-founder__label::before{content:"";width:28px;height:2px;background:var(--blue);}
  .ax-founder__name{font-size:clamp(36px,4vw,56px);font-weight:700;letter-spacing:-.04em;line-height:1;margin:0 0 10px;}
  .ax-founder__role{margin:0 0 36px;font-size:16px;color:var(--ink-soft);}
  .ax-story p{margin:0 0 20px;font-size:16px;line-height:1.75;color:var(--ink-soft);max-width:62ch;}
  .ax-story p:first-child{font-family:var(--display);font-size:clamp(19px,1.6vw,22px);line-height:1.5;font-weight:500;color:var(--ink);letter-spacing:-.01em;}
  .ax-story p:last-child{margin-bottom:0;padding-left:18px;border-left:3px solid var(--pass);color:var(--ink);font-weight:500;}
  .ax-founder__btn{
    display:inline-flex;align-items:center;gap:10px;margin-top:36px;
    padding:15px 28px;border-radius:999px;background:var(--ink);color:#fff !important;text-decoration:none !important;
    font-weight:600;font-size:15px;line-height:1;transition:background .15s ease,transform .15s ease;
  }
  .ax-founder__btn svg{width:16px;height:16px;stroke:currentColor;transition:transform .15s ease;}
  .ax-founder__btn:hover{background:var(--blue);transform:translateY(-2px);}
  .ax-founder__btn:hover svg{transform:translate(2px,-2px);}

  /* ---------- 7. CLIENT LOGOS (full-width dark band) ---------- */
  .ax-clients{background:var(--ink);color:#fff;padding:90px 0 70px;overflow:hidden;}
  .ax-clients__head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px 48px;flex-wrap:wrap;margin-bottom:28px;}
  .ax-clients__head h2{color:#fff !important;font-size:clamp(30px,3.4vw,46px);font-weight:700;letter-spacing:-.035em;line-height:1.05;margin:0;}
  .ax-clients__head p{margin:0;font-size:16px;color:rgba(255,255,255,.62);max-width:40ch;}
  .marquee-container{overflow:hidden;position:relative;width:100%;padding:10px 0;
    mask-image:linear-gradient(to right,transparent,#000 8%,#000 92%,transparent);
    -webkit-mask-image:linear-gradient(to right,transparent,#000 8%,#000 92%,transparent);}
  .marquee-track{display:flex;width:max-content;animation:marquee-scroll 40s linear infinite;gap:60px;will-change:transform;}
  .client-logo-item{height:200px;width:220px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
  .client-logo-item img{width:100%;height:140px;object-fit:contain;display:block;opacity:.9;}
  .client-logo-item.logo-xl img{height:190px;width:auto;max-width:100%;}
  .client-logo-item.logo-sm img{height:90px;width:auto;max-width:100%;}
  @keyframes marquee-scroll{0%{transform:translate3d(0,0,0);}100%{transform:translate3d(-50%,0,0);}}

  /* ---------- 8. CLOSING ---------- */
  .ax-close{padding-top:110px;padding-bottom:120px;}
  .ax-close__inner{display:flex;align-items:flex-end;justify-content:space-between;gap:32px 64px;flex-wrap:wrap;}
  .ax-close h2{font-size:clamp(36px,5vw,72px);font-weight:700;line-height:1;letter-spacing:-.045em;margin:0;max-width:17ch;}
  .ax-close h2 em{font-style:normal;color:var(--blue);}
  .ax-close__side{max-width:340px;}
  .ax-close__side p{margin:0 0 24px;font-size:17px;line-height:1.6;color:var(--ink-soft);}
  .ax-close__btn{
    display:inline-flex;align-items:center;gap:10px;padding:17px 32px;border-radius:999px;
    background:var(--blue);color:#fff !important;text-decoration:none !important;font-weight:600;font-size:15.5px;
    transition:background .15s ease,transform .15s ease,box-shadow .15s ease;
  }
  .ax-close__btn svg{width:16px;height:16px;stroke:currentColor;flex-shrink:0;transition:transform .15s ease;}
  .ax-close__btn:hover{background:var(--ink);transform:translateY(-2px);box-shadow:0 14px 30px -12px rgba(11,11,14,.4);}
  .ax-close__btn:hover svg{transform:translateX(3px);}

  /* ---------- RESPONSIVE ----------
     1200+ desktop · 1025–1199 small laptop · 901–1024 tablet landscape
     641–900 tablet portrait · ≤640 phones · ≤380 small phones */
  @media (max-width:1199px){
    .ax-values{gap:56px;}
    .ax-founder__grid{gap:56px;}
  }
  @media (max-width:1024px){
    .ax-hero{padding-top:80px;}
    .ax-hero h1{margin-bottom:48px;}
    .ax-hero__row{grid-template-columns:1fr 1fr;gap:36px 40px;}
    .ax-lead{grid-column:1 / -1;max-width:none;}
    .ax-band{padding:130px 0 64px;}
    .ax-band__inner{grid-template-columns:1fr;gap:44px;}
    .ax-band h2{max-width:22ch;}
    .ax-numbers{grid-template-columns:1fr;gap:44px;padding-top:90px;padding-bottom:90px;}
    .ax-numbers__intro p{max-width:56ch;}
    .ax-vm__half{min-height:400px;}
    .ax-vm__half--vision{padding:72px 40px 72px max(32px, calc(100% - 558px));}
    .ax-vm__half--mission{padding:72px max(32px, calc(100% - 558px)) 72px 40px;}
    .ax-values{grid-template-columns:1fr;gap:40px;padding-top:90px;padding-bottom:80px;}
    .ax-values__intro{position:static;}
    .ax-values__intro p{max-width:56ch;}
    .ax-founder{padding-bottom:90px;}
    .ax-founder__grid{gap:44px;padding-top:80px;}
    .ax-founder__side{top:96px;}
    .ax-clients{padding:76px 0 60px;}
    .ax-close{padding-top:90px;padding-bottom:100px;}
  }
  @media (max-width:960px){
    .wrap{padding-left:24px;padding-right:24px;}
    .ax-founder .wrap.ax-founder__grid::before{left:24px;right:24px;}
  }
  @media (max-width:900px){
    .ax-vm{grid-template-columns:1fr;}
    .ax-vm__half{min-height:0;}
    .ax-vm__half--vision,.ax-vm__half--mission{padding:64px 24px;}
    .ax-vm h3{margin-top:40px;}
    .ax-vm__text{max-width:36ch;}
    /* photo stays beside the text on tablets, just narrower */
    .ax-founder__grid{grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr);gap:36px;}
    .ax-founder__name{font-size:clamp(32px,5vw,44px);}
    .ax-features li{padding:4px 18px;}
  }
  @media (max-width:640px){
    .wrap{padding-left:20px;padding-right:20px;}
    .ax-founder .wrap.ax-founder__grid::before{left:20px;right:20px;}

    .ax-hero{padding-top:52px;padding-bottom:48px;}
    .ax-hero h1{font-size:clamp(38px,11vw,56px);margin-bottom:32px;letter-spacing:-.045em;}
    .ax-hero__row{grid-template-columns:1fr;gap:24px;padding-top:24px;}
    .ax-lead{font-size:17px;}
    .ax-chips{flex-direction:row;flex-wrap:wrap;gap:8px;}
    .ax-chips li{font-size:14px;padding:7px 13px;border:1px solid var(--line);border-radius:999px;gap:8px;}
    .ax-chips li::before{width:6px;height:6px;}
    .ax-facts{flex-direction:row;flex-wrap:wrap;gap:14px 28px;padding-top:20px;border-top:1px solid var(--line);}
    .ax-facts dd{font-size:15.5px;}

    .ax-band{padding:110px 0 48px;}
    .ax-band__ecg{top:18px;height:84px;}
    .ax-band__inner{gap:28px;}
    .ax-band h2{font-size:clamp(26px,7.4vw,34px);}
    .ax-features{grid-template-columns:1fr;}
    .ax-features li{display:grid;grid-template-columns:44px 1fr;column-gap:16px;align-items:center;padding:16px 0;border-left:none;border-top:1px solid rgba(255,255,255,.12);}
    .ax-features__ico{grid-row:span 2;margin-bottom:0;}
    .ax-features b{margin-bottom:0;}

    .ax-numbers{padding-top:64px;padding-bottom:64px;gap:28px;}
    .ax-numbers__grid{grid-template-columns:1fr;gap:0;}
    .ax-num{display:flex;align-items:baseline;justify-content:space-between;gap:16px;padding:16px 0;border-top-width:1px;}
    .ax-num:last-child{border-bottom:1px solid var(--line);}
    .ax-num__value{font-size:clamp(44px,13vw,56px);}
    .ax-num__label{margin-top:0;text-align:right;font-size:14px;}

    .ax-vm__half--vision,.ax-vm__half--mission{padding:48px 20px;}
    .ax-vm__icon{width:46px;height:46px;}
    .ax-vm h3{margin-top:32px;margin-bottom:12px;}
    .ax-vm__text{font-size:21px;margin-bottom:22px;}

    .ax-h2{font-size:clamp(28px,8.4vw,38px);}
    .ax-values{padding-top:64px;padding-bottom:56px;gap:28px;}
    .ax-val{grid-template-columns:34px 1fr;gap:10px;padding:22px 0;}
    .ax-val:hover{padding-left:0;background:transparent;}
    .ax-val__num{padding-top:4px;}
    .ax-val h3{font-size:20px;}
    .ax-val p{font-size:15px;}
    .ax-val__icon{display:none;}

    .ax-founder{padding-bottom:64px;}
    .ax-founder__grid{grid-template-columns:1fr;gap:32px;padding-top:56px;}
    .ax-founder__side{position:static;width:100%;max-width:420px;}
    .ax-founder__name{font-size:clamp(32px,9vw,40px);}
    .ax-founder__role{margin-bottom:26px;}
    .ax-story p{font-size:15.5px;}
    .ax-story p:first-child{font-size:18.5px;}
    .ax-founder__btn{width:100%;justify-content:center;margin-top:28px;}

    .ax-clients{padding:56px 0 36px;}
    .ax-clients__head{margin-bottom:12px;}
    .ax-clients__head h2{font-size:clamp(26px,7.6vw,34px);}
    .ax-clients__head p{font-size:15px;}
    .marquee-track{gap:36px;}
    .client-logo-item{height:120px;width:150px;}
    .client-logo-item img{height:90px;max-height:90px;}

    .ax-close{padding-top:64px;padding-bottom:72px;}
    .ax-close h2{font-size:clamp(32px,9.4vw,44px);}
    .ax-close__side{max-width:none;width:100%;}
    .ax-close__side p{font-size:16px;}
    .ax-close__btn{width:100%;justify-content:center;}
  }
  @media (max-width:380px){
    .wrap{padding-left:16px;padding-right:16px;}
    .ax-founder .wrap.ax-founder__grid::before{left:16px;right:16px;}
    .ax-vm__half--vision,.ax-vm__half--mission{padding:44px 16px;}
    .ax-num__label{font-size:13px;}
    .ax-founder__badge{padding:10px 14px 9px 12px;}
    .ax-founder__badge img{height:20px;}
  }
  @media (prefers-reduced-motion:reduce){
    .ab-js .ax-reveal{opacity:1;transform:none;transition:none;}
    .ax-ecg-run,.ax-live i::after,.marquee-track{animation:none;}
    .ax-ecg-run{stroke-dasharray:none;}
  }
</style>
  <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
<script>if ('IntersectionObserver' in window) document.documentElement.classList.add('ab-js');</script>
<?php wp_head(); ?>
</head>
<body style="background:#ffffff !important;">
<?php wp_body_open(); ?>
<?php include 'header.php'; ?>
<main style="background:#ffffff;">
  <!-- ============ 1. INTRO ============ -->
  <section class="ax-hero wrap">
    <p class="ax-label ax-reveal">What Digibeat stands for</p>
    <h1 class="ax-reveal" style="--d:.05s">Your digital partner in healthcare, <em>by design.</em></h1>
    <div class="ax-hero__row ax-reveal" style="--d:.15s">
      <p class="ax-lead">We help hospitals and healthcare institutions build a digital presence patients actually trust — websites, applications, and marketing that understand the weight of what you do.</p>
      <ul class="ax-chips" aria-label="Who we work with">
        <?php foreach ($focus_areas as $f): ?>
          <li><?php echo htmlspecialchars($f); ?></li>
        <?php endforeach; ?>
      </ul>
      <dl class="ax-facts">
        <?php foreach ($hero_meta as $m): ?>
          <div><dt><?php echo htmlspecialchars($m['label']); ?></dt><dd><?php echo htmlspecialchars($m['value']); ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>
  </section>

  <!-- ============ 2. HEARTBEAT BAND ============
       To use a team photo behind it, set $hero_banner_image at the top of this file. -->
  <section class="ax-band<?php echo $hero_banner_image ? ' ax-band--photo' : ''; ?>">
    <?php if ($hero_banner_image): ?>
      <img class="ax-band__photo" src="<?php echo htmlspecialchars($hero_banner_image); ?>" alt="" loading="lazy">
    <?php endif; ?>
    <svg class="ax-band__ecg" viewBox="0 0 1200 200" preserveAspectRatio="none" aria-hidden="true">
      <path class="ax-ecg-base" d="<?php echo $ecg_path; ?>"/>
      <path class="ax-ecg-run" pathLength="1000" d="<?php echo $ecg_path; ?>"/>
    </svg>
    <div class="wrap ax-band__inner">
      <div class="ax-reveal">
        <span class="ax-live"><i></i>Healthcare web studio</span>
        <h2>Websites, apps and marketing built around patient trust.</h2>
      </div>
      <ul class="ax-features ax-reveal" style="--d:.12s" aria-label="What we build">
        <?php foreach ($hero_features as $f): ?>
          <li>
            <span class="ax-features__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?php echo $f['icon']; ?></svg></span>
            <b><?php echo htmlspecialchars($f['title']); ?></b>
            <span><?php echo htmlspecialchars($f['text']); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- ============ 3. NUMBERS ============ -->
  <section class="ax-numbers wrap">
    <div class="ax-numbers__intro ax-reveal">
      <span class="ax-label">By the numbers</span>
      <h2 class="ax-h2">Trusted where getting it right matters.</h2>
      <p>Since 2020 we've stayed close to one kind of client — institutions where getting it right actually matters.</p>
    </div>
    <div class="ax-numbers__grid">
      <?php foreach ($stats as $i => $s):
        preg_match('/^(\d+)(.*)$/', $s['value'], $matches);
        $number = isset($matches[1]) ? $matches[1] : '0';
        $suffix = isset($matches[2]) ? $matches[2] : '';
      ?>
      <div class="ax-num ax-reveal" style="--d:<?php echo $i * 0.1; ?>s">
        <div class="ax-num__value" data-target="<?php echo htmlspecialchars($number); ?>" data-suffix="<?php echo htmlspecialchars($suffix); ?>"><?php echo htmlspecialchars($s['value']); ?></div>
        <div class="ax-num__label"><?php echo htmlspecialchars($s['label']); ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ============ 4. VISION | MISSION (full width) ============ -->
  <section class="ax-vm">
    <?php foreach ($pillars as $i => $p):
      $isVision = ($i === 0);
    ?>
    <article class="ax-vm__half <?php echo $isVision ? 'ax-vm__half--vision' : 'ax-vm__half--mission'; ?>">
      <span class="ax-vm__icon" aria-hidden="true">
        <?php if ($isVision): ?>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
        <?php else: ?>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
        <?php endif; ?>
      </span>
      <div class="ax-reveal" style="--d:<?php echo $i * 0.1; ?>s">
        <h3><?php echo htmlspecialchars($p['title']); ?></h3>
        <p class="ax-vm__text"><?php echo htmlspecialchars($p['body']); ?></p>
        <div class="ax-vm__tags">
          <?php foreach ($p['tags'] as $t): ?><span><?php echo htmlspecialchars($t); ?></span><?php endforeach; ?>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </section>

  <!-- ============ 5. VALUES ============ -->
  <section class="ax-values wrap">
    <div class="ax-values__intro ax-reveal">
      <span class="ax-label">Our values</span>
      <h2 class="ax-h2">Five principles behind every project.</h2>
      <p>They decide how we scope, build and support the work — and they're the standard you can hold us to.</p>
    </div>
    <ol class="ax-vlist">
      <?php foreach ($values as $idx => $v): ?>
      <li class="ax-val ax-reveal" style="--d:<?php echo $idx * 0.06; ?>s">
        <span class="ax-val__num"><?php echo str_pad($idx + 1, 2, '0', STR_PAD_LEFT); ?></span>
        <div>
          <h3><?php echo htmlspecialchars($v['title']); ?></h3>
          <p><?php echo htmlspecialchars($v['body']); ?></p>
          <?php if ($idx === 0): ?><span class="ax-val__note">Where every project starts</span><?php endif; ?>
        </div>
        <span class="ax-val__icon" aria-hidden="true"><?php echo $v['svg']; ?></span>
      </li>
      <?php endforeach; ?>
    </ol>
  </section>

  <!-- ============ 6. FOUNDER ============ -->
  <section class="ax-founder">
    <div class="wrap ax-founder__grid">
      <div class="ax-founder__side ax-reveal">
        <div class="ax-founder__photo">
          <img src="<?php echo htmlspecialchars($founder['photo']); ?>" alt="<?php echo htmlspecialchars($founder['alt']); ?>" loading="lazy">
          <div class="ax-founder__badge">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/DigiBeat-logo.png" alt="Digibeat — Online Solutions">
          </div>
        </div>
        <div class="ax-social">
          <?php foreach ($founder_social as $s): ?>
          <a href="<?php echo htmlspecialchars($s['url']); ?>" aria-label="<?php echo htmlspecialchars($s['name']); ?>" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24"><path d="<?php echo htmlspecialchars($s['path']); ?>"/></svg>
          </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="ax-reveal" style="--d:.1s">
        <p class="ax-founder__label">The beat behind Digibeat</p>
        <h2 class="ax-founder__name"><?php echo htmlspecialchars($founder['name']); ?></h2>
        <p class="ax-founder__role"><?php echo htmlspecialchars($founder['role']); ?></p>
        <div class="ax-story">
          <?php foreach ($founder_timeline as $t): ?>
            <p><?php echo htmlspecialchars($t['body']); ?></p>
          <?php endforeach; ?>
        </div>
        <a href="https://rashidu.com/" class="ax-founder__btn" target="_blank" rel="noopener">
          More about Rashid
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
        </a>
      </div>
    </div>
  </section>

  <!-- ============ 7. CLIENT LOGOS ============ -->
  <section class="ax-clients">
    <div class="wrap ax-clients__head">
      <h2>Brands That Trust Us</h2>
      <p>50+ clients across healthcare, education, and business — and growing.</p>
    </div>
    <div class="marquee-container">
      <div class="marquee-track">
        <?php for ($k = 0; $k < 2; $k++): foreach ($about_clients as $c): ?>
          <div class="client-logo-item <?php echo htmlspecialchars($c['class'] ?? ''); ?>" title="<?php echo htmlspecialchars($c['name']); ?>"<?php echo $k ? ' aria-hidden="true"' : ''; ?>>
            <img src="<?php echo htmlspecialchars($c['logo']); ?>" alt="<?php echo $k ? '' : htmlspecialchars($c['name']); ?>">
          </div>
        <?php endforeach; endfor; ?>
      </div>
    </div>
  </section>

  <!-- ============ 8. CLOSING ============ -->
  <section class="ax-close wrap">
    <div class="ax-close__inner ax-reveal">
      <h2>Let's Build Something <em>Exceptional</em> Together</h2>
      <div class="ax-close__side">
        <p>Tell us what you're building — we'll show you how we'd approach it.</p>
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="ax-close__btn">
          Start a conversation
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
      </div>
    </div>
  </section>
</main>
<?php include 'footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasIO = 'IntersectionObserver' in window;

  /* ---- Reveal on scroll ---- */
  var reveals = document.querySelectorAll('.ax-reveal');
  if (hasIO && !reduce) {
    var revealObs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-in');
          revealObs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach(function (el) { revealObs.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-in'); });
  }

  /* ---- Numbers count up once they come into view ---- */
  var numbers = document.querySelector('.ax-numbers');
  if (!numbers || !hasIO || reduce) return; // numbers are already printed in full by PHP
  var counters = numbers.querySelectorAll('.ax-num__value');
  counters.forEach(function (c) { c.textContent = '0' + (c.getAttribute('data-suffix') || ''); });

  var run = function () {
    counters.forEach(function (counter) {
      var target = parseInt(counter.getAttribute('data-target'), 10);
      var suffix = counter.getAttribute('data-suffix') || '';
      var duration = 1600, start = null;
      function tick(now) {
        if (!start) start = now;
        var p = Math.min((now - start) / duration, 1);
        var eased = 1 - Math.pow(1 - p, 3);
        counter.textContent = Math.floor(eased * target) + suffix;
        if (p < 1) requestAnimationFrame(tick); else counter.textContent = target + suffix;
      }
      requestAnimationFrame(tick);
    });
  };
  var numObs = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) { run(); numObs.unobserve(entry.target); }
    });
  }, { threshold: 0.3 });
  numObs.observe(numbers.querySelector('.ax-numbers__grid'));
});
</script>
</body>
</html>