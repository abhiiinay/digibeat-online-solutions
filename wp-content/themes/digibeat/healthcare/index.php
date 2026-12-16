<?php
/**
 * Template Name: Healthcare Main Page
 * Slug: healthcare
 * URL: /healthcare/
 */
$pageTitle   = "Healthcare Web Studio & Digital Solutions — Digibeat";
$active_page = 'healthcare';

include get_template_directory() . '/header.php';
?>

<style>
  :root {
    --hc-bg: #FFFFFF;
    --hc-ink: #0B1324;
    --hc-body: #475569;
    --hc-muted: #64748B;
    --hc-blue: #3B5BF5;
    --hc-blue-dark: #1D4ED8;
    --hc-green: #00D26A;
    --hc-cyan: #06B6D4;
    --hc-card: #FFFFFF;
    --hc-line: #E2E8F0;
  }
  
  .hc-page {
    background-color: var(--hc-bg);
    color: var(--hc-ink);
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    min-height: 100vh;
  }

  .hc-wrap {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* Hero */
  .hc-hero {
    padding: 80px 0 60px;
    text-align: center;
    position: relative;
    background-image: radial-gradient(rgba(59, 91, 245, 0.08) 1px, transparent 1px);
    background-size: 32px 32px;
    border-bottom: 1px solid var(--hc-line);
  }

  .hc-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: #EEF2FF;
    border: 1px solid #D8E0F7;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    color: var(--hc-blue);
    margin-bottom: 24px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .hc-eyebrow span.dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--hc-green);
    display: inline-block;
  }

  .hc-hero h1 {
    font-family: 'Inter', sans-serif;
    font-size: clamp(38px, 5.5vw, 68px);
    font-weight: 700;
    line-height: 1.05;
    letter-spacing: -0.03em;
    color: var(--hc-ink);
    max-width: 900px;
    margin: 0 auto 24px;
  }

  .hc-hero h1 span {
    background: linear-gradient(135deg, var(--hc-blue) 0%, var(--hc-cyan) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .hc-hero p {
    font-size: clamp(17px, 2vw, 20px);
    line-height: 1.6;
    color: var(--hc-body);
    max-width: 680px;
    margin: 0 auto 36px;
  }

  .hc-hero-ctas {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
  }

  .hc-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--hc-blue);
    color: #fff !important;
    padding: 16px 28px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    box-shadow: 0 10px 25px -8px rgba(59, 91, 245, 0.4);
    transition: all 0.25s ease;
  }
  .hc-btn-primary:hover {
    background: var(--hc-blue-dark);
    transform: translateY(-2px);
    box-shadow: 0 14px 30px -8px rgba(59, 91, 245, 0.5);
  }

  .hc-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    color: var(--hc-ink) !important;
    border: 1.5px solid var(--hc-line);
    padding: 16px 28px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.25s ease;
  }
  .hc-btn-secondary:hover {
    border-color: var(--hc-blue);
    background: #fff;
    transform: translateY(-2px);
  }

  /* Grid of Sectors */
  .hc-sectors {
    padding: 80px 0;
  }

  .hc-sectors-head {
    text-align: center;
    margin-bottom: 56px;
  }
  .hc-sectors-head h2 {
    font-size: clamp(28px, 3.5vw, 42px);
    font-weight: 700;
    color: var(--hc-ink);
    margin-bottom: 12px;
    letter-spacing: -0.02em;
  }
  .hc-sectors-head p {
    font-size: 17px;
    color: var(--hc-body);
    max-width: 600px;
    margin: 0 auto;
  }

  .hc-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
    gap: 32px;
  }

  .hc-card {
    background: var(--hc-card);
    border: 1px solid var(--hc-line);
    border-radius: 20px;
    padding: 40px 32px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 20px -6px rgba(11, 19, 36, 0.05);
    text-decoration: none;
    color: inherit;
  }

  .hc-card:hover {
    transform: translateY(-6px);
    border-color: rgba(59, 91, 245, 0.4);
    box-shadow: 0 20px 40px -15px rgba(59, 91, 245, 0.15);
  }

  .hc-card-badge {
    align-self: flex-start;
    padding: 6px 12px;
    background: #EEF2FF;
    color: var(--hc-blue);
    font-size: 12px;
    font-weight: 600;
    border-radius: 8px;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .hc-card-icon {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    background: #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 24px;
    color: var(--hc-blue);
    transition: all 0.3s ease;
  }

  .hc-card:hover .hc-card-icon {
    background: var(--hc-blue);
    color: #fff;
  }

  .hc-card h3 {
    font-size: 24px;
    font-weight: 700;
    color: var(--hc-ink);
    margin: 0 0 12px;
  }

  .hc-card p {
    font-size: 15px;
    line-height: 1.65;
    color: var(--hc-body);
    margin: 0 0 24px;
  }

  .hc-card-features {
    list-style: none;
    padding: 0;
    margin: 0 0 28px;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .hc-card-features li {
    font-size: 14px;
    color: var(--hc-muted);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .hc-card-features li svg {
    color: var(--hc-green);
    flex-shrink: 0;
  }

  .hc-card-action {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    font-size: 15px;
    color: var(--hc-blue);
    margin-top: auto;
  }
  .hc-card-action svg {
    transition: transform 0.2s ease;
  }
  .hc-card:hover .hc-card-action svg {
    transform: translateX(4px);
  }

  /* Bottom banner */
  .hc-banner {
    background: #0B1324;
    border-radius: 24px;
    padding: 60px 48px;
    color: #fff;
    margin: 40px auto 100px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 32px;
    flex-wrap: wrap;
  }
  .hc-banner h3 {
    font-size: clamp(24px, 3vw, 36px);
    font-weight: 700;
    margin: 0 0 10px;
  }
  .hc-banner p {
    font-size: 16px;
    color: #94A3B8;
    margin: 0;
    max-width: 580px;
  }
  @media (max-width: 768px) {
  }

  @media (max-width: 768px) {
    .hc-hero { padding: 50px 0 40px; }
    .hc-sectors { padding: 50px 0; }
    .hc-grid { grid-template-columns: 1fr; }
    .hc-banner { padding: 40px 24px; }
  }
</style>

<main class="hc-page">
  <!-- Hero Section -->
  <section class="hc-hero">
    <div class="hc-wrap">
      <div class="hc-eyebrow">
        <span class="dot"></span>
        Digital Healthcare Practice
      </div>
      <h1>Hospital &amp; Healthcare Websites Engineered for <span>High Patient Trust</span></h1>
      <p>
        From NABH-accredited tertiary hospitals to specialized clinics, Ayurveda resorts, and homeopathy practitioners across Kerala and the Gulf — we build digital front doors that turn visitor searches into confirmed appointments.
      </p>
      <div class="hc-hero-ctas">
        <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="hc-btn-primary">
          Get Free Website Health Check
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        
      </div>
    </div>
  </section>

  <!-- Sectors Section -->
  <section class="hc-sectors">
    <div class="hc-wrap">
      <div class="hc-sectors-head">
        <h2>Specialized Healthcare Web Solutions</h2>
        <p>Choose your healthcare domain to see how our engineering architecture aligns with your patient journey and institutional goals.</p>
      </div>

      <div class="hc-grid">
        <!-- 1. Hospitals -->
        <a href="<?php echo esc_url(home_url('/healthcare/hospitals/')); ?>" class="hc-card">
          <div>
            <div class="hc-card-badge">Tertiary &amp; Multi-Specialty</div>
            <div class="hc-card-icon">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M12 5v14M5 12h14"/></svg>
            </div>
            <h3>Hospitals &amp; Medical Centers</h3>
            <p>Comprehensive digital ecosystems for multi-specialty hospitals, medical colleges, and trust hospitals with high patient load.</p>
            <ul class="hc-card-features">
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg> 150+ Doctor Directory with dynamic search</li>
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg> Multi-specialty &amp; super-specialty architecture</li>
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg> Medical college, nursing &amp; careers sub-portals</li>
            </ul>
          </div>
          <span class="hc-card-action">
            Learn about Hospital Websites
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </span>
        </a>

        <!-- 2. Clinics & Doctors -->
        <a href="<?php echo esc_url(home_url('/healthcare/clinics/')); ?>" class="hc-card">
          <div>
            <div class="hc-card-badge">Practices &amp; Specialists</div>
            <div class="hc-card-icon">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01"/></svg>
            </div>
            <h3>Clinics &amp; Doctors</h3>
            <p>Conversion-focused websites for private clinics, dental centers, diagnostic labs, and individual consultant practices.</p>
            <ul class="hc-card-features">
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg> Fast 1-tap WhatsApp &amp; phone booking flows</li>
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg> Local Google Maps &amp; SEO visibility</li>
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg> Patient reviews &amp; clinic procedure showcase</li>
            </ul>
          </div>
          <span class="hc-card-action">
            Learn about Clinic Websites
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </span>
        </a>

        <!-- 3. Ayurveda & Homoeopathy -->
        <a href="<?php echo esc_url(home_url('/healthcare/ayurveda/')); ?>" class="hc-card">
          <div>
            <div class="hc-card-badge">Holistic &amp; Alternative</div>
            <div class="hc-card-icon">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <h3>Ayurveda &amp; Homoeopathy</h3>
            <p>Trust-building websites for authentic Ayurvedic hospitals, wellness retreat centers, and homoeopathic clinics with international patients.</p>
            <ul class="hc-card-features">
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg> Treatment package breakdowns (Panchakarma, etc.)</li>
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg> Gulf &amp; overseas patient consultation workflows</li>
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg> Herbal product e-commerce &amp; inquiries</li>
            </ul>
          </div>
          <span class="hc-card-action">
            Learn about Ayurveda Solutions
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </span>
        </a>

        <!-- 4. Other Industries -->
        <!-- <a href="<?php echo esc_url(home_url('/healthcare-industries/')); ?>" class="hc-card">
          <div>
            <div class="hc-card-badge">Cross-Sector Portfolio</div>
            <div class="hc-card-icon">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
            </div>
            <h3>Other Industries</h3>
            <p>Explore our engineering work across Education, Construction, Real Estate, Food &amp; Spices, B2B Equipment, and Non-Profit organizations.</p>
            <ul class="hc-card-features">
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg> Enterprise portal builds &amp; school management</li>
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg> High-converting industrial product catalogs</li>
              <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg> Trust &amp; NGO donation flow integrations</li>
            </ul>
          </div>
          <span class="hc-card-action">
            View All Other Industries
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </span>
        </a> -->
      </div>

      <!-- Banner -->
      <div class="hc-banner">
        <div>
          <h3>Ready to upgrade your hospital or clinic's web presence?</h3>
          <p>Request a 48-hour complimentary audit covering PageSpeed, mobile ergonomics, online appointment friction, and search rankings.</p>
        </div>
        <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="hc-btn-primary" style="background:#00D26A;color:#052E16 !important;">
          Request Free Audit
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>
    </div>
  </section>
</main>

<?php include get_template_directory() . '/footer.php'; ?>

