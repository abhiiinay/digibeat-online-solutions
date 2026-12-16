<?php
/**
 * 404 Template — Page Not Found
 * Theme: Digibeat
 */
$pageTitle   = "Page Not Found (404) — Digibeat";
$active_page = '404';

get_header();
?>

<style>
  :root {
    --err-bg: #FFFFFF;
    --err-ink: #0B1324;
    --err-body: #475569;
    --err-muted: #64748B;
    --err-blue: #3B5BF5;
    --err-blue-dark: #1D4ED8;
    --err-blue-soft: #EEF2FF;
    --err-cyan: #06B6D4;
    --err-green: #00D26A;
    --err-line: #E2E8F0;
  }

  .err-page {
    background-color: var(--err-bg);
    color: var(--err-ink);
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    min-height: calc(100vh - var(--hdr-h, 72px));
    padding: 60px 0 100px;
    position: relative;
    overflow: hidden;
  }

  /* Subtle background ambiance */
  .err-page::before {
    content: "";
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    max-width: 1200px;
    height: 480px;
    background: radial-gradient(50% 50% at 50% 20%, rgba(59, 91, 245, 0.08) 0%, transparent 80%);
    pointer-events: none;
    z-index: 0;
  }

  .err-wrap {
    max-width: 1120px;
    margin: 0 auto;
    padding: 0 24px;
    position: relative;
    z-index: 1;
    text-align: center;
  }

  /* Eyebrow Badge */
  .err-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 16px;
    background: var(--err-blue-soft);
    border: 1px solid #D8E0F7;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--err-blue);
    margin-bottom: 24px;
  }
  .err-badge-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--err-green);
    display: inline-block;
    box-shadow: 0 0 8px rgba(0, 210, 106, 0.6);
    animation: err-pulse 2s infinite ease-in-out;
  }
  @keyframes err-pulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.3); opacity: 0.6; }
  }

  /* Large 404 Display */
  .err-num {
    font-size: clamp(80px, 14vw, 150px);
    font-weight: 900;
    line-height: 1;
    letter-spacing: -0.05em;
    margin: 0 0 16px;
    background: linear-gradient(135deg, #0B1324 0%, #3B5BF5 60%, #06B6D4 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    user-select: none;
  }

  /* Title & Subtitle */
  .err-title {
    font-size: clamp(26px, 3.5vw, 42px);
    font-weight: 800;
    letter-spacing: -0.025em;
    line-height: 1.2;
    color: var(--err-ink);
    margin: 0 0 16px;
  }
  .err-desc {
    font-size: clamp(16px, 1.8vw, 18px);
    line-height: 1.65;
    color: var(--err-body);
    max-width: 620px;
    margin: 0 auto 36px;
  }

  /* Action Buttons */
  .err-actions {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
    align-items: center;
    margin-bottom: 64px;
  }
  .err-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 32px;
    border-radius: 999px;
    background: var(--err-blue);
    color: #ffffff !important;
    font-weight: 700;
    font-size: 15px;
    text-decoration: none;
    box-shadow: 0 4px 18px rgba(59, 91, 245, 0.4);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .err-btn-primary:hover {
    background: var(--err-blue-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(59, 91, 245, 0.55);
  }
  .err-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 28px;
    border-radius: 999px;
    background: #ffffff;
    color: var(--err-ink) !important;
    font-weight: 600;
    font-size: 15px;
    border: 1px solid var(--err-line);
    text-decoration: none;
    transition: all 0.2s ease;
  }
  .err-btn-secondary:hover {
    border-color: var(--err-blue);
    color: var(--err-blue) !important;
    background: #FAFBFF;
    transform: translateY(-2px);
  }
  .err-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--err-muted);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    background: none;
    border: none;
    padding: 8px 12px;
    text-decoration: none;
    transition: color 0.2s ease;
  }
  .err-btn-back:hover {
    color: var(--err-ink);
  }

  /* Quick Destinations Section */
  .err-quick {
    background: #F8FAFC;
    border: 1px solid var(--err-line);
    border-radius: 24px;
    padding: 44px 36px;
    text-align: left;
    box-shadow: 0 10px 30px -10px rgba(11, 19, 36, 0.04);
  }
  .err-quick-header {
    margin-bottom: 28px;
    text-align: center;
  }
  .err-quick-header h3 {
    font-size: 20px;
    font-weight: 750;
    color: var(--err-ink);
    margin: 0 0 6px;
  }
  .err-quick-header p {
    font-size: 14.5px;
    color: var(--err-muted);
    margin: 0;
  }

  .err-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
  }
  .err-card {
    background: #ffffff;
    border: 1px solid var(--err-line);
    border-radius: 16px;
    padding: 24px;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .err-card:hover {
    border-color: var(--err-blue);
    transform: translateY(-3px);
    box-shadow: 0 12px 28px -8px rgba(59, 91, 245, 0.12);
  }
  .err-card-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: var(--err-blue-soft);
    color: var(--err-blue);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
    transition: all 0.2s ease;
  }
  .err-card:hover .err-card-icon {
    background: var(--err-blue);
    color: #ffffff;
  }
  .err-card h4 {
    font-size: 16.5px;
    font-weight: 700;
    color: var(--err-ink);
    margin: 0 0 6px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .err-card h4 svg {
    opacity: 0;
    transform: translateX(-4px);
    transition: all 0.2s ease;
  }
  .err-card:hover h4 svg {
    opacity: 1;
    transform: translateX(0);
    color: var(--err-blue);
  }
  .err-card p {
    font-size: 13.5px;
    line-height: 1.55;
    color: var(--err-muted);
    margin: 0;
  }

  @media (max-width: 768px) {
    .err-page {
      padding: 40px 0 60px;
    }
    .err-quick {
      padding: 30px 20px;
      border-radius: 20px;
    }
    .err-actions {
      flex-direction: column;
      align-items: stretch;
      gap: 12px;
    }
    .err-btn-primary,
    .err-btn-secondary {
      justify-content: center;
      width: 100%;
    }
  }
</style>

<main class="err-page">
  <div class="err-wrap">
    <!-- Eyebrow Tag -->
    <div class="err-badge">
      <span class="err-badge-dot"></span>
      Error 404 · Page Not Found
    </div>

    <!-- Big 404 Graphic -->
    <div class="err-num" aria-hidden="true">404</div>

    <!-- Title & Description -->
    <h1 class="err-title">We couldn't find the page you're looking for.</h1>
    <p class="err-desc">
      The link might be outdated, the page may have been relocated, or the URL might have been mistyped. Let's get you back on track.
    </p>

    <!-- Call to Actions -->
    <div class="err-actions">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="err-btn-primary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        Back to Homepage
      </a>
      <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="err-btn-secondary">
        Get a Free Website Check
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
      </a>
      <button type="button" class="err-btn-back" onclick="if (history.length > 1) { history.back(); } else { window.location.href = '<?php echo esc_url(home_url('/')); ?>'; }">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        Go back
      </button>
    </div>

    <!-- Quick Navigation Hub -->
    <div class="err-quick">
      <div class="err-quick-header">
        <h3>Looking for something specific?</h3>
        <p>Explore our most popular sections across healthcare, case studies, and digital services:</p>
      </div>

      <div class="err-grid">
        <!-- Card 1: Healthcare & Hospitals -->
        <a href="<?php echo esc_url(home_url('/healthcare/hospitals/')); ?>" class="err-card">
          <div>
            <div class="err-card-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
            </div>
            <h4>
              Hospital Websites
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </h4>
            <p>Doctor directories, real-time OP timings, and frictionless booking portals built for multi-specialty hospitals.</p>
          </div>
        </a>

        <!-- Card 2: Our Works & Case Studies -->
        <a href="<?php echo esc_url(home_url('/our-works/')); ?>" class="err-card">
          <div>
            <div class="err-card-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg>
            </div>
            <h4>
              Our Works
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </h4>
            <p>Explore real projects we built for SNIMS, Baby Memorial Hospitals, Elite Mission Hospital, and GCC brands.</p>
          </div>
        </a>

        <!-- Card 3: Digital Services -->
        <a href="<?php echo esc_url(home_url('/services/')); ?>" class="err-card">
          <div>
            <div class="err-card-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
            </div>
            <h4>
              Digital Services
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </h4>
            <p>High-speed web development, healthcare SEO, Google Ads management, and long-term website care plans.</p>
          </div>
        </a>

        <!-- Card 4: Contact & WhatsApp -->
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="err-card">
          <div>
            <div class="err-card-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            </div>
            <h4>
              Contact &amp; WhatsApp
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </h4>
            <p>Speak directly with our team in Kozhikode or message us on WhatsApp for rapid assistance with your site.</p>
          </div>
        </a>
      </div>
    </div>
  </div>
</main>

<?php
get_footer();
