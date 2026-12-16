<?php

/**

 * footer.php — WordPress theme footer

 *

 * Converted from the original static footer.php.

 * Closes the <body> and <html> tags opened in header.php, and calls

 * wp_footer() (required by WordPress and most plugins).

 *

 * Expected theme assets:

 *   /assets/images/logo-footer.png

 *   /assets/files/digibeat-brochure.pdf   (update the download link below)

 *

 * Create WordPress Pages with these slugs so the footer links resolve:

 *   about, services, industries, our-works, careers, contact,

 *   case-studies, blogs, testimonials, clients,

 *   privacy-policy, terms, sitemap

 */

?>

<style>

  .ft-footer {

    --ft-bg: #06060c;

    --ft-bg-soft: #0f0f1a;

    --ft-panel: rgba(255,255,255,0.035);

    --ft-panel-border: rgba(255,255,255,0.08);

    --ft-line: rgba(255,255,255,0.09);

    --ft-ink: #f5f6fb;

    --ft-muted: #9799b0;

    --ft-accent: #3d5afe;

    --ft-accent-2: #00d68f;



    position: relative;

    isolation: isolate;

    overflow: hidden;

    background: var(--ft-bg);

    color: var(--ft-muted);

    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;

    padding: 52px 0 0;

  }



  .ft-footer *, .ft-footer *::before, .ft-footer *::after { box-sizing: border-box; }

  .ft-footer img, .ft-footer svg { max-width: 100%; height: auto; display: block; }

  .ft-footer a { color: inherit; text-decoration: none; }



  .ft-overlay {

    position: absolute;

    inset: 0;

    z-index: 0;

    pointer-events: none;

    background:

      radial-gradient(ellipse 900px 500px at 12% -10%, rgba(61,90,254,0.16), transparent 65%),

      radial-gradient(ellipse 700px 500px at 100% 30%, rgba(0,214,143,0.08), transparent 60%),

      linear-gradient(180deg, rgba(6,6,12,0.05) 0%, rgba(6,6,12,0.35) 55%, var(--ft-bg) 88%);

  }



  .ft-wrap {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 1680px;
    margin: 0 auto;
    padding: 0 40px;
  }



  .ft-top {

    position: absolute;

    top: -30px; right: 32px;

    width: 60px; height: 60px;

    border-radius: 50%;

    display: flex; align-items: center; justify-content: center;

    background: var(--ft-bg-soft);

    border: 1px solid var(--ft-panel-border);

    cursor: pointer;

    z-index: 5;

    isolation: isolate;

  }

  .ft-top::before {

    content: "";

    position: absolute;

    inset: -3px;

    border-radius: 50%;

    padding: 3px;

    background: conic-gradient(from 0deg, var(--ft-accent), var(--ft-accent-2), var(--ft-accent));

    -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);

    -webkit-mask-composite: xor;

    mask-composite: exclude;

    animation: ft-spin 4s linear infinite;

    z-index: -1;

  }

  @keyframes ft-spin { to { transform: rotate(360deg); } }

  .ft-top svg { width: 20px; height: 20px; stroke: var(--ft-ink); transition: transform 0.2s ease; }

  .ft-top:hover svg { transform: translateY(-2px); stroke: var(--ft-accent-2); }



  .ft-grid {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: nowrap;
    gap: 48px;
    padding-top: 42px;
    padding-bottom: 40px;
  }

  .ft-links {
    flex: 1 1 auto;
    min-width: 0;
    display: grid;
    grid-template-columns: repeat(4, auto);
    justify-content: space-between;
    gap: 32px clamp(24px, 3vw, 48px);
  }

  .ft-brand {
    padding-top: 8px;
    flex: 0 0 320px;
    max-width: 320px;
  }



  .ft-logo {

    display: inline-flex;

    align-items: center;

    margin-bottom: 24px;

  }

  .ft-logo img {

    width: 76px;

    height: 76px;

    border-radius: 20px;

    box-shadow: 0 14px 40px rgba(61,90,254,0.35);

    transition: transform 0.25s ease;

  }

  .ft-logo:hover img { transform: scale(1.05) rotate(-2deg); }



  .ft-brand__desc {

    font-size: 15px;

    line-height: 1.8;

    max-width: 320px;

    margin: 0 0 26px;

  }



  .ft-socials { display: flex; gap: 10px; margin-bottom: 30px; }

  .ft-socials a {

    width: 42px; height: 42px;

    border-radius: 50%;

    border: 1px solid var(--ft-panel-border);

    display: flex; align-items: center; justify-content: center;

    transition: border-color 0.15s ease, background 0.15s ease, transform 0.15s ease;

  }

  .ft-socials svg { width: 17px; height: 17px; stroke: var(--ft-muted); transition: stroke 0.15s ease; }

  .ft-socials a:hover { border-color: var(--ft-accent); background: rgba(61,90,254,0.14); transform: translateY(-3px); }

  .ft-socials a:hover svg { stroke: var(--ft-ink); }



  .ft-chips { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px; }

  .ft-chip {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    font-size: 13px;

    padding: 9px 14px;

    border-radius: 999px;

    background: var(--ft-panel);

    border: 1px solid var(--ft-panel-border);

    color: var(--ft-muted);

    transition: border-color 0.15s ease, color 0.15s ease;

    white-space: nowrap;

  }

  .ft-chip svg { width: 14px; height: 14px; stroke: var(--ft-accent-2); flex-shrink: 0; }

  .ft-chip:hover { border-color: var(--ft-accent-2); color: var(--ft-ink); }



  .ft-col {
    padding: 12px 0 0;
    min-width: 0;
  }



  .ft-footer .ft-col h4 {

    font-family: 'Inter', sans-serif;

    font-size: 15px;

    font-weight: 700;

    letter-spacing: 0.02em;

    text-transform: uppercase;

    color: #ffffff !important;

    -webkit-text-fill-color: #ffffff;

    opacity: 1 !important;

    margin: 0 0 20px;

    position: relative;

    padding-bottom: 12px;

  }

  .ft-col h4::after {

    content: "";

    position: absolute;

    left: 0; bottom: 0;

    width: 26px; height: 2px;

    background: linear-gradient(90deg, var(--ft-accent), var(--ft-accent-2));

    border-radius: 2px;

  }

  .ft-col ul { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 12px; }

  .ft-col ul a {

    display: inline-flex;

    align-items: flex-start;

    gap: 8px;

    font-size: 14px;

    line-height: 1.45;

    color: var(--ft-muted);

    max-width: 100%;

    overflow-wrap: anywhere;

    transition: color 0.15s ease, gap 0.15s ease;

  }

  .ft-col ul a::before {

    content: "";

    width: 5px; height: 5px;

    border-radius: 50%;

    background: var(--ft-muted);

    flex-shrink: 0;

    margin-top: 0.52em;

    transition: background 0.15s ease, transform 0.15s ease;

  }

  .ft-col ul a:hover { color: var(--ft-ink); gap: 12px; }

  .ft-col ul a:hover::before { background: var(--ft-accent-2); transform: scale(1.4); }



  .ft-address {

    display: flex;

    align-items: flex-start;

    gap: 10px;

    font-style: normal;

    font-size: 14px;

    line-height: 1.7;

    color: var(--ft-muted);

    max-width: 260px;

    overflow-wrap: anywhere;

  }

  .ft-address__icon {

    width: 17px;

    height: 17px;

    stroke: var(--ft-accent-2);

    flex-shrink: 0;

    margin-top: 2px;

  }



  .ft-divider { height: 1px; background: var(--ft-line); }



  .ft-bottom {

    display: flex;

    align-items: center;

    justify-content: space-between;

    flex-wrap: wrap;

    gap: 14px;

    padding: 24px 0 32px;

    font-size: 13.5px;

  }

  .ft-legal { display: flex; gap: 24px; flex-wrap: wrap; }

  .ft-legal a { color: var(--ft-muted); transition: color 0.15s ease; }

  .ft-legal a:hover { color: var(--ft-ink); }



  /* =========================================================
     RESPONSIVE LAYOUT
     ≥1461  brand left, 4 link columns in one row
     1201–1460  brand band on top, 4 link columns in one row
     769–1200   brand band on top, 3 columns + Services full width
     ≤768       centred brand, 2-column link grid
     ≤320       single column
     ========================================================= */
  .ft-logo        { grid-area: logo; }
  .ft-brand__desc { grid-area: desc; }
  .ft-socials     { grid-area: socials; }
  .ft-chips       { grid-area: chips; }

  /* Services: two columns under one heading (gap reduced from 96px) */
  .ft-col ul.ft-services-list {
    display: grid;
    grid-template-rows: repeat(6, auto);
    grid-auto-flow: column;
    grid-template-columns: repeat(2, auto);
    column-gap: clamp(28px, 3.4vw, 56px);
    row-gap: 12px;
  }
  @media (min-width: 769px) {
    .ft-chips { flex-wrap: nowrap; }
  }

  /* ---------- Laptop: 1025–1460 ---------- */
  @media (max-width: 1460px) {
    .ft-grid { flex-direction: column; flex-wrap: nowrap; gap: 44px; padding-top: 36px; }
    .ft-brand {
      flex: none; width: 100%; max-width: none; padding-top: 0;
      display: grid; align-items: center;
      grid-template-columns: auto minmax(0, 1fr) auto;
      grid-template-areas: "logo desc socials" "logo desc chips";
      gap: 14px 36px;
      padding-bottom: 36px; border-bottom: 1px solid var(--ft-line);
    }
    .ft-logo { margin: 0; }
    .ft-brand__desc { margin: 0; max-width: 460px; }
    .ft-socials { margin: 0; justify-self: end; }
    .ft-chips { margin: 0; justify-self: end; }
    .ft-links { width: 100%; }
    .ft-links { grid-template-columns: minmax(0, 1fr) minmax(0, 1.7fr) minmax(0, 0.9fr) minmax(0, 1.2fr); justify-content: stretch; }
    .ft-col { padding-top: 0; }
    .ft-address { max-width: none; }
  }

  /* ---------- Tablet / small laptop: 769–1200 ---------- */
  @media (max-width: 1200px) {
    .ft-wrap { padding: 0 32px; }
    .ft-brand {
      grid-template-columns: auto minmax(0, 1fr);
      grid-template-areas: "logo desc" "socials chips";
      gap: 24px 28px;
    }
    .ft-socials, .ft-chips { justify-self: start; }
    .ft-chips { flex-wrap: wrap; }
    .ft-links {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 40px 28px;
    }
    .ft-col { min-width: 0; }
    /* row 1: Healthcare · Company · Get in touch — row 2: Services (full width) */
    .ft-col--healthcare { order: 1; }
    .ft-col--company    { order: 2; }
    .ft-col--address    { order: 3; }
    .ft-col--services   { order: 4; grid-column: 1 / -1; }
    .ft-col ul.ft-services-list {
      grid-template-rows: repeat(4, auto);
      grid-template-columns: repeat(3, minmax(0, auto));
      justify-content: start;
      column-gap: clamp(24px, 4vw, 48px);
    }
    .ft-address { max-width: none; }
  }

  /* ---------- Phone: ≤768 ---------- */
  @media (max-width: 768px) {
    .ft-footer { padding-top: 56px; }
    .ft-wrap { padding: 0 20px; }
    .ft-top { top: -24px; right: 20px; width: 48px; height: 48px; }
    .ft-grid { gap: 30px; padding-top: 16px; padding-bottom: 32px; }

    .ft-brand {
      display: flex; flex-direction: column; align-items: center; text-align: center;
      padding-bottom: 0; border-bottom: none;
    }
    .ft-logo { margin: 0 auto 18px; justify-content: center; }
    .ft-logo img { width: 60px; height: 60px; border-radius: 16px; }
    .ft-brand__desc { font-size: 14.5px; line-height: 1.7; max-width: 420px; margin: 0 auto 22px; }
    .ft-socials { justify-content: center; margin: 0 auto 20px; }
    .ft-chips { justify-content: center; flex-wrap: wrap; gap: 10px; margin: 0; }

    .ft-links {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 32px 20px;
      padding-top: 30px;
      border-top: 1px solid var(--ft-line);
    }
    .ft-col { width: auto; max-width: none; margin: 0; padding: 0; }
    /* row 1: Healthcare · Company — then Services, then Get in touch (full width) */
    .ft-col--healthcare { order: 1; }
    .ft-col--company    { order: 2; }
    .ft-col--services   { order: 3; grid-column: 1 / -1; }
    .ft-col--address    { order: 4; grid-column: 1 / -1; margin-top: 14px; }

    .ft-footer .ft-col h4 { font-size: 13.5px; letter-spacing: 0.06em; margin: 0 0 16px; padding-bottom: 10px; }
    .ft-col ul { gap: 12px; }
    .ft-col ul a { font-size: 14px; line-height: 1.4; align-items: flex-start; }
    .ft-col ul.ft-services-list {
      grid-auto-flow: row;
      grid-template-rows: none;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      column-gap: 20px;
      row-gap: 12px;
    }
    .ft-address { max-width: none; }

    .ft-bottom {
      flex-direction: column; align-items: center; text-align: center;
      gap: 12px;
      /* room so the floating WhatsApp / chat buttons don't cover the last line */
      padding: 22px 0 96px;
    }
    .ft-bottom p { margin: 0; }
    .ft-legal { justify-content: center; gap: 10px 20px; }
  }

  /* ---------- Small phones: ≤380 ---------- */
  @media (max-width: 380px) {
    .ft-wrap { padding: 0 16px; }
    .ft-top { top: -20px; right: 16px; width: 44px; height: 44px; }
    .ft-links { gap: 28px 14px; }
    .ft-col ul a { font-size: 13.5px; gap: 7px; }
    .ft-col ul.ft-services-list { column-gap: 14px; }
    .ft-chip { font-size: 12.5px; padding: 8px 12px; }
    .ft-chips { gap: 8px; }
    .ft-bottom { font-size: 13px; }
  }

  /* ---------- Very narrow: ≤320 ---------- */
  @media (max-width: 320px) {
    .ft-links, .ft-col ul.ft-services-list { grid-template-columns: 1fr; }
  }

  /* ===== Floating WhatsApp button (Left side) ===== */
  .whatsapp-float {
    position: fixed;
    bottom: 24px;
    left: 24px;
    background-color: #25D366;
    width: 58px;
    height: 58px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    z-index: 9999;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    animation: wa-pulse 2.2s infinite;
  }
  .whatsapp-float:hover {
    transform: scale(1.08);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
  }
  @keyframes wa-pulse {
    0%   { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.5); }
    70%  { box-shadow: 0 0 0 14px rgba(37, 211, 102, 0); }
    100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
  }
  @media (max-width: 480px) {
    .whatsapp-float {
      width: 50px;
      height: 50px;
      bottom: 16px;
      left: 16px;
    }
    .whatsapp-float svg {
      width: 26px;
      height: 26px;
    }
  }

</style>



<footer class="ft-footer" id="site-footer">

  <div class="ft-overlay"></div>



  <div class="ft-wrap">



    <button type="button" class="ft-top" id="ft-top-btn" aria-label="Back to top">

      <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg>

    </button>



    <div class="ft-grid">



      <div class="ft-brand">

        <a href="<?php echo esc_url(home_url('/')); ?>" class="ft-logo" aria-label="Digibeat home">

          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo-footer.png'); ?>" alt="Digibeat">

        </a>

        <p class="ft-brand__desc">

          We build digital experiences that turn first-time visitors into

          long-term customers — strategy, design, and engineering under

          one roof.

        </p>

        <div class="ft-socials">

          <a href="https://www.linkedin.com/company/digibeatonline/" aria-label="LinkedIn" target="_blank" rel="noopener">

            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>

          </a>

          <a href="https://www.instagram.com/digibeat.in?igsh=b2ljNnhsMDFpNTZw" aria-label="Instagram" target="_blank" rel="noopener">

            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37a4 4 0 1 1-7.914 1.174A4 4 0 0 1 16 11.37z"/><path d="M17.5 6.5h.01"/></svg>

          </a>

          <a href="#" aria-label="X (Twitter)" target="_blank" rel="noopener">

            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4l16 16"/><path d="M20 4 4 20"/></svg>

          </a>

          <a href="https://www.facebook.com/share/1DJYsXE5Qi/" aria-label="Facebook" target="_blank" rel="noopener">

            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>

          </a>

        </div>



        <div class="ft-chips">

          <a class="ft-chip" href="mailto:hello@digibeat.in">

            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg>

            hello@digibeat.in

          </a>

          <a class="ft-chip" href="tel:+919526157470">

            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>

            +91 9526157470

          </a>

        </div>

      </div>



      <div class="ft-links">

      <!-- 1. Healthcare -->
      <div class="ft-col ft-col--healthcare">
        <h4>Healthcare</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/healthcare/hospitals/')); ?>">Hospitals</a></li>
          <li><a href="<?php echo esc_url(home_url('/healthcare/clinics/')); ?>">Clinics &amp; Doctors</a></li>
          <li><a href="<?php echo esc_url(home_url('/healthcare/ayurveda/')); ?>">Ayurveda &amp; Homoeopathy</a></li>
          <li><a href="<?php echo esc_url(home_url('/healthcare-industries/')); ?>">Other Industries</a></li>
        </ul>
      </div>

      <!-- 2. Services (2 columns on desktop under 1 heading, 1 continuous column on mobile) -->
      <div class="ft-col ft-col--services">
        <h4>Services</h4>
        <ul class="ft-services-list">
          <li><a href="<?php echo esc_url(home_url('/services/website-development/')); ?>">Website Development</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/web-design/')); ?>">Web Design</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/custom-web-apps/')); ?>">Custom Web Apps</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/e-commerce/')); ?>">E-commerce</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/mobile-apps/')); ?>">Mobile Apps</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/seo/')); ?>">SEO</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/google-ads/')); ?>">Google Ads</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/social-media/')); ?>">Social Media</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/branding-design/')); ?>">Branding &amp; Design</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/website-maintenance/')); ?>">Website Maintenance</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/hosting-email/')); ?>">Hosting &amp; Email</a></li>
        </ul>
      </div>

      <!-- 4. Company -->
      <div class="ft-col ft-col--company">
        <h4>Company</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a></li>
          <li><a href="<?php echo esc_url(home_url('/careers/')); ?>">Careers</a></li>
          <li><a href="<?php echo esc_url(home_url('/blogs/')); ?>">Blog</a></li>
          <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
          <li><a href="<?php echo esc_url(home_url('/case-studies/')); ?>">Case Studies</a></li>
          <li><a href="<?php echo esc_url(home_url('/clients/')); ?>">Clients</a></li>
          <li><a href="<?php echo esc_url(home_url('/testimonials/')); ?>">Testimonials</a></li>
        </ul>
      </div>



      <div class="ft-col ft-col--address">

        <h4>Get In Touch</h4>

        <address class="ft-address">

          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ft-address__icon"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>

          <span class="ft-address__text">

            NK Tower, <br>

            North Karassery Jn <br>

            Mukkam – Areekode Road,<br>

            Mukkam, <span style="white-space:nowrap">Kozhikode – 673602,</span><br>

            India

          </span>

        </address>

      </div>

      </div>



    </div>



    <div class="ft-divider"></div>



    <div class="ft-bottom">

      <p>&copy; <span id="ft-year"><?php echo date('Y'); ?></span> Digibeat. All rights reserved.</p>

      <div class="ft-legal">

        <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a>

        <a href="<?php echo esc_url(home_url('/terms-and-conditions/')); ?>">Terms and Conditions</a>

        <a href="<?php echo esc_url(home_url('/sitemap/')); ?>">Sitemap</a>

      </div>

    </div>



  </div>

</footer>

<!-- ===== Floating WhatsApp Button ===== -->
<a href="https://wa.me/919526157470?text=Hi%2C%20I%27m%20interested%20in%20Digibeat%20services" 
   class="whatsapp-float" 
   target="_blank" 
   rel="noopener noreferrer"
   aria-label="Chat on WhatsApp">
  <svg viewBox="0 0 32 32" width="32" height="32" fill="#fff">
    <path d="M16.001 3C9.373 3 4 8.373 4 15c0 2.362.687 4.564 1.874 6.418L4 29l7.762-1.837A11.94 11.94 0 0 0 16.001 27C22.629 27 28 21.627 28 15S22.629 3 16.001 3zm0 21.75c-1.92 0-3.71-.55-5.226-1.5l-.375-.225-4.605 1.09 1.117-4.49-.246-.387A9.72 9.72 0 0 1 5.25 15c0-5.937 4.813-10.75 10.751-10.75S26.75 9.063 26.75 15 21.938 24.75 16.001 24.75zm5.898-8.14c-.323-.161-1.91-.943-2.207-1.05-.297-.108-.513-.161-.729.161-.216.323-.836 1.05-1.025 1.267-.188.216-.377.243-.7.081-.323-.161-1.363-.502-2.596-1.6-.96-.856-1.608-1.913-1.797-2.236-.188-.323-.02-.498.141-.658.145-.144.323-.377.485-.566.161-.188.215-.323.323-.539.108-.216.054-.404-.027-.566-.081-.161-.729-1.756-.999-2.406-.263-.633-.53-.547-.729-.557-.188-.009-.404-.011-.62-.011-.216 0-.566.081-.862.404-.297.323-1.132 1.106-1.132 2.696s1.159 3.128 1.32 3.344c.161.216 2.281 3.482 5.528 4.883.773.334 1.375.534 1.845.683.775.246 1.481.211 2.038.128.622-.093 1.91-.781 2.18-1.535.27-.754.27-1.4.188-1.535-.081-.136-.297-.216-.62-.377z"/>
  </svg>
</a>



<script>

(function () {

  var backToTop = document.getElementById('ft-top-btn');

  if (backToTop) {

    backToTop.addEventListener('click', function () {

      window.scrollTo({ top: 0, behavior: 'smooth' });

    });

  }

})();

</script>



<?php wp_footer(); ?>

</body>

</html>