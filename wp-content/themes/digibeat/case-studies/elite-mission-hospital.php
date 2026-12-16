<?php
/**
 * Template Name: Case Study - Elite Mission Hospital
 * Slug: elite-mission-hospital
 * URL: /case-studies/elite-mission-hospital/
 */
$active_page = 'case-studies';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!current_theme_supports('title-tag')): ?>
<title><?php echo function_exists("wp_get_document_title") ? wp_get_document_title() : "Elite Mission Hospital — Case Study | Digibeat"; ?></title>
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="preload" as="image" href="<?php echo get_template_directory_uri(); ?>/assets/images/elitee.webp" media="(min-width: 768px)">
<link rel="preload" as="image" href="<?php echo get_template_directory_uri(); ?>/assets/case-studies/elite-mobile.webp" media="(max-width: 767px)">
<script>if ('IntersectionObserver' in window) document.documentElement.classList.add('csd-js');</script>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/case-studies/case-study.css">
<link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.png?v=2">
<?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?><div id="cs-header-wrap"><?php include get_template_directory() . '/header.php'; ?></div>
<div class="csd-progress" aria-hidden="true"><span id="csd-progress"></span></div>

<!-- ============ HERO ============ -->
<section class="csd-hero" style="--focus: center center; --focus-m: center center;">
  <picture class="csd-hero__media" id="csd-hero-media">
    <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/assets/case-studies/elite-mobile.webp">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/elitee.webp" alt="Elite Mission Hospital website preview" fetchpriority="high">
  </picture>
  <div class="csd-hero__shade"></div>

  <div class="csd-wrap csd-hero__inner">
    <!-- <nav class="csd-crumbs" aria-label="Breadcrumb">
      <a href="<?php echo esc_url(home_url('/case-studies/')); ?>">Case study</a>
    </nav>
    <div class="csd-hero__chips">
      <span class="csd-chip">Healthcare · Multi-Specialty Hospital</span>
    </div> -->
    <h1>Elite Mission Hospital</h1>
          <p class="csd-hero__tagline">Organising 30+ specialities and 80+ doctors into a website a patient can navigate in seconds.</p>
        <div class="csd-hero__actions">
              <a href="https://elitemissionhospital.com/" target="_blank" rel="noopener" class="csd-btn csd-btn--primary">Visit live site <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></a>
            <a href="#story" class="csd-btn csd-btn--glass">Read the case study <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg></a>
    </div>
  </div>


</section>

<main class="csd-body" id="story">

  <!-- Mobile: sticky section chips -->
  <nav class="csd-mnav" aria-label="Case study sections">
    <div class="csd-mnav__track">
              <a href="#overview" data-sec="overview">About the project</a>
              <a href="#website" data-sec="website">Live website</a>
              <a href="#facts" data-sec="facts">Project details</a>
              <a href="#requirements" data-sec="requirements">What the business needed</a>
              <a href="#solution" data-sec="solution">What we built</a>
              <a href="#tech" data-sec="tech">Technologies Used</a>
              <a href="#results" data-sec="results">What changed after launch</a>
              <a href="#gallery" data-sec="gallery">Inside the project</a>
          </div>
  </nav>

  <div class="csd-wrap csd-layout">

    <!-- Sidebar -->
    <aside class="csd-side">
      <div class="csd-side__card">
        <div class="csd-side__thumb"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/elite.webp" alt="" loading="lazy"></div>
        <dl>
          <div><dt>Client</dt><dd>Elite Mission Hospital</dd></div>
          <div><dt>Industry</dt><dd>Healthcare, Hospitals &amp; Wellness</dd></div>
          <div><dt>Location</dt><dd>Thrissur, Kerala</dd></div>          <div><dt>Scope</dt><dd>Website Development</dd></div>
        </dl>
                  <a href="https://elitemissionhospital.com/" target="_blank" rel="noopener" class="csd-btn csd-btn--ink">Visit live site <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></a>
              </div>
      <nav class="csd-toc" aria-label="On this page">
                  <a href="#overview" data-sec="overview"><span>01</span>About the project</a>
                  <a href="#website" data-sec="website"><span>02</span>Live website</a>
                  <a href="#facts" data-sec="facts"><span>03</span>Project details</a>
                  <a href="#requirements" data-sec="requirements"><span>04</span>What the business needed</a>
                  <a href="#solution" data-sec="solution"><span>05</span>What we built</a>
                  <a href="#tech" data-sec="tech"><span>06</span>Technologies Used</a>
                  <a href="#results" data-sec="results"><span>07</span>What changed after launch</a>
                  <a href="#gallery" data-sec="gallery"><span>08</span>Inside the project</a>
              </nav>
    </aside>

    <!-- Article -->
    <div class="csd-article">

    
      <section class="csd-sec csd-reveal" id="overview">
        <p class="csd-eyebrow"><b>01</b>About the project</p>
        <h2 class="csd-h2">About the project</h2>

        <p class="csd-lead">Elite Mission Hospital has been serving Thrissur and central Kerala since 1979 — today running 30+ specialities, 80+ consulting doctors, and NABH-accredited care. A hospital with this much depth needed a website that could organise all of it without overwhelming the patient trying to find one doctor, one department, one answer. DigiBeat built that site from the ground up on WordPress.</p>
                  <div class="csd-story">
                          <article>
                <h3>A Legacy Hospital Needed a Website That Matched Its Scale</h3>
                                  <p>Elite Mission isn&#039;t a single-department clinic — it&#039;s a full-scale multi-specialty hospital with an academy, a nursing college, international patient services, and a hospital-wide accreditation story (NABH, ISO 9001:2015) to tell. The challenge wasn&#039;t just building pages — it was structuring 30+ specialities and 80+ doctor profiles so a first-time visitor could still find what they need in seconds.</p>
                              </article>
                          <article>
                <h3>Structure Over Clutter</h3>
                                  <p>The real engineering problem on a hospital this size isn&#039;t the number of pages — it&#039;s making sure none of them feel buried. We built the navigation and speciality architecture specifically so a patient landing on any page is never more than two clicks from booking an appointment or finding the right doctor.</p>
                              </article>
                      </div>
              </section>
            <section class="csd-sec csd-gallery csd-reveal" id="website">
        <p class="csd-eyebrow"><b>02</b>Live website</p>
        <div class="csd-gallery__head">
          <h2 class="csd-h2">Live website</h2>
        </div>
        <div class="csd-gallery__grid is-single">
          <div class="csd-shot">
            <span class="csd-shot__view"><img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/elite-mission-hosp.webp" alt="Find Your Doctor Portal" loading="lazy"></span>
          </div>
        </div>
      </section>
      
            <section class="csd-sec csd-facts-sec csd-reveal" id="facts">
        <p class="csd-eyebrow"><b>03</b>Project details</p>
        <h2 class="csd-h2">Project details</h2>

        <div class="csd-facts-grid csd-facts-grid--nosince">
          <div class="csd-facts-grid__item csd-facts-grid__item--client">
            <span class="csd-facts-grid__label">Client</span>
            <div class="csd-facts-grid__val">Elite Mission Hospital</div>
          </div>

          
                    <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M10 21v-5h4v5"/><path d="M12 8v4M10 10h4"/></svg></i>About Elite Mission Hospital</span>
            <div class="csd-facts-grid__val csd-facts-grid__val--text">Elite Mission Hospital has been serving Thrissur and central Kerala since 1979 — running 30+ specialities, 80+ consulting doctors, and NABH-accredited care.</div>
          </div>
          
                    <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2 10 5-10 5L2 7l10-5z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg></i>Services</span>
            <div class="csd-facts-grid__val">
              <ul class="csd-facts-tags">
                <li>Website design and development</li><li>Maintenance</li><li>Domain management</li><li>Hosting</li><li>Business email</li>              </ul>
            </div>
          </div>
          
                    <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 6.5h.01M7 17.5h.01"/></svg></i>Platform</span>
            <div class="csd-facts-grid__val">
              <ul class="csd-facts-tags csd-facts-tags--tech">
                <li>WordPress</li><li>cPanel Hosting</li><li>PHP</li><li>Laravel</li>              </ul>
            </div>
          </div>
          
                    <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></i>Live site</span>
            <div class="csd-facts-grid__val">
              <div class="csd-facts-sites-wrap">
                                  <a href="https://elitemissionhospital.com/" target="_blank" rel="noopener" class="csd-facts-site-link">
                    <span>elitemissionhospital.com</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>                  </a>                              </div>
            </div>
          </div>
                  </div>
      </section>
      
      

      
            <section class="csd-sec csd-reveal" id="requirements">
        <p class="csd-eyebrow"><b>04</b>What the business needed</p>
        <h2 class="csd-h2">What the business needed</h2>
        <ul class="csd-reqs">
                      <li><span class="n">01</span><span>Organise 30+ medical specialities and subspecialities into a navigable structure without a cluttered menu</span></li>
                      <li><span class="n">02</span><span>Give every doctor a discoverable, searchable profile — by name and by speciality</span></li>
                      <li><span class="n">03</span><span>Build a dedicated appointment and enquiry flow to reduce dependency on phone bookings</span></li>
                      <li><span class="n">04</span><span>Present accreditation and credibility signals (NABH, ISO, Intertek) prominently for trust-building</span></li>
                      <li><span class="n">05</span><span>Support an active content engine — blog and health guides — for ongoing SEO and patient education</span></li>
                      <li><span class="n">06</span><span>Link satellite services (International Patients, Health Packages, Careers, Elite Academy) under one cohesive experience</span></li>
                  </ul>
      </section>
      
            <section class="csd-sec csd-reveal" id="solution">
        <p class="csd-eyebrow"><b>05</b>What we built</p>
        <h2 class="csd-h2">What we built</h2>
        <ul class="csd-sol">
                      <li>
              <div class="csd-sol__top">
                <span class="csd-sol__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/></svg></span>
                <span class="csd-sol__n">01</span>
              </div>
              A <b>structured speciality architecture</b> covering 30+ departments — from Cardiology and Neurosurgery to Rheumatology and Clinical Psychology — each with its own dedicated page            </li>
                      <li>
              <div class="csd-sol__top">
                <span class="csd-sol__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/></svg></span>
                <span class="csd-sol__n">02</span>
              </div>
              A searchable <b>"Find Your Doctor" system</b> spanning 80+ doctor profiles, filterable by name and speciality            </li>
                      <li>
              <div class="csd-sol__top">
                <span class="csd-sol__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/></svg></span>
                <span class="csd-sol__n">03</span>
              </div>
              A dedicated <b>"Get an Appointment" flow</b> alongside a "Make an Enquiry" path for non-urgent queries            </li>
                      <li>
              <div class="csd-sol__top">
                <span class="csd-sol__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/></svg></span>
                <span class="csd-sol__n">04</span>
              </div>
              A <b>Health Care Packages module</b> for pre-priced checkup bundles — a conversion path most competitor hospital sites skip entirely            </li>
                      <li>
              <div class="csd-sol__top">
                <span class="csd-sol__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/></svg></span>
                <span class="csd-sol__n">05</span>
              </div>
              <b>Accreditation and credibility placement</b> (NABH, ISO 9001:2015, Intertek) built into the homepage and About section            </li>
                      <li>
              <div class="csd-sol__top">
                <span class="csd-sol__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/></svg></span>
                <span class="csd-sol__n">06</span>
              </div>
              A <b>content-ready blog architecture</b> already publishing patient-education articles on a consistent schedule            </li>
                      <li>
              <div class="csd-sol__top">
                <span class="csd-sol__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/></svg></span>
                <span class="csd-sol__n">07</span>
              </div>
              <b>International Patient and Health Insurance sections</b> tailored to two distinct visitor intents            </li>
                      <li>
              <div class="csd-sol__top">
                <span class="csd-sol__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/></svg></span>
                <span class="csd-sol__n">08</span>
              </div>
              <b>WhatsApp click-to-chat, video testimonials, and multi-line contact routing</b> (general enquiry vs. doctor's booking) for faster patient response            </li>
                      <li>
              <div class="csd-sol__top">
                <span class="csd-sol__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/></svg></span>
                <span class="csd-sol__n">09</span>
              </div>
              Integrated satellite links to <b>Elite Academy and the hospital's careers portal</b>, kept visually consistent with the core brand            </li>
                  </ul>
      </section>
      
            <section class="csd-sec csd-reveal" id="tech">
        <p class="csd-eyebrow"><b>06</b>How it's built</p>
        <h2 class="csd-h2">Technologies Used</h2>
        <div class="csd-tech">
          <span class="csd-tech__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 16 4-4-4-4M6 8l-4 4 4 4M14.5 4l-5 16"/></svg></span>
                      <p>Built on WordPress with a custom speciality/doctor content structure, optimised for scale across 30+ department pages and 80+ profiles, with a content architecture designed to support ongoing blog publishing and SEO growth.</p>
                  </div>
      </section>
      
            <section class="csd-sec csd-reveal" id="results">
        <p class="csd-eyebrow"><b>07</b>What changed after launch</p>
        <h2 class="csd-h2">What changed after launch</h2>

                  <div class="csd-stats">
                          <div class="csd-stat">
                <div class="csd-stat__v" data-count="30" data-suffix="+">30+</div>
                <div class="csd-stat__l">Medical specialities &amp; subspecialities, each with a dedicated page</div>
              </div>
                          <div class="csd-stat">
                <div class="csd-stat__v" data-count="80" data-suffix="+">80+</div>
                <div class="csd-stat__l">Doctor profiles, searchable by name and speciality</div>
              </div>
                          <div class="csd-stat">
                <div class="csd-stat__v">1979</div>
                <div class="csd-stat__l">Year established — a legacy hospital with a modern digital presence</div>
              </div>
                      </div>
        
                  <ul class="csd-results">
                          <li><span class="ck" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>A patient can find any doctor or department in <b>two clicks or fewer</b> from any page</span></li>
                          <li><span class="ck" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span><b>30+ speciality pages</b> live at launch — each optimised for search and patient discovery</span></li>
                          <li><span class="ck" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span><b>80+ doctor profiles</b> fully searchable by name and speciality</span></li>
                          <li><span class="ck" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>Appointment and enquiry flows live and generating bookings at launch</span></li>
                          <li><span class="ck" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>NABH, ISO 9001:2015, and Intertek accreditations prominently communicated for instant trust</span></li>
                          <li><span class="ck" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><span>International Patient and Health Package sections serving two high-intent visitor segments</span></li>
                      </ul>
              </section>
      
      
            <section class="csd-sec csd-gallery csd-reveal" id="gallery">
        <p class="csd-eyebrow"><b>08</b>Inside the project</p>
        <div class="csd-gallery__head">
          <h2 class="csd-h2">Inside the project</h2>
        </div>
        <div class="csd-gallery__grid ">
                                  <div class="csd-shot">
              <span class="csd-shot__view"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/elitedr.webp" alt="Speciality &amp; Department Directory — screenshot 2" loading="lazy"></span>
            </div>
                                  <div class="csd-shot">
              <span class="csd-shot__view"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/elitesp.webp" alt="Elite Mission Hospital — screenshot 3" loading="lazy"></span>
            </div>
                  </div>
      </section>
      
    
    </div>
  </div>



  <!-- ============ MORE WORK ============ -->
  <section class="csd-more">
    <div class="csd-wrap">
      <div class="csd-more__head csd-reveal">
        <h2 class="csd-h2">More of our work</h2>
        <div class="csd-more__nav">
          <button type="button" class="csd-slider-btn csd-slider-btn--prev" aria-label="Previous case study">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
          </button>
          <button type="button" class="csd-slider-btn csd-slider-btn--next" aria-label="Next case study">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
          </button>
          <a href="<?php echo esc_url(home_url('/case-studies/')); ?>" class="csd-btn csd-btn--line">View all case studies <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
        </div>
      </div>
      <div class="csd-more__slider">
        <div class="csd-more__track">
          <a class="csd-card csd-reveal" style="--d:0s" href="<?php echo esc_url(home_url('/case-studies/baby-memorial-hospital/')); ?>">
            <span class="csd-card__media">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/bmh-logo.webp" alt="Baby Memorial Hospital" loading="lazy">
              <span class="csd-card__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </span>
            <span class="csd-card__chip">Healthcare · Hospital &amp; Colleges</span>
            <h3 class="csd-card__name">Baby Memorial Hospital</h3>
            <p class="csd-card__role">4 websites, 300+ email accounts and 150+ domains, looked after by one team.</p>
          </a>
          <a class="csd-card csd-reveal" style="--d:0.08s" href="<?php echo esc_url(home_url('/case-studies/snims-hospital/')); ?>">
            <span class="csd-card__media">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sreena.webp" alt="SNIMS Hospital" loading="lazy">
              <span class="csd-card__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </span>
            <span class="csd-card__chip">Healthcare · Medical College Hospital</span>
            <h3 class="csd-card__name">SNIMS Hospital</h3>
            <p class="csd-card__role">Turning a complex multi-specialty institution into a simple, fast digital front door.</p>
          </a>
          <a class="csd-card csd-reveal" style="--d:0.16s" href="<?php echo esc_url(home_url('/case-studies/rcfi/')); ?>">
            <span class="csd-card__media">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/rcfi/logo.webp" alt="Relief and Charitable Foundation of India (RCFI)" loading="lazy">
              <span class="csd-card__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </span>
            <span class="csd-card__chip">Non-Profit · Custom ERP</span>
            <h3 class="csd-card__name">Relief and Charitable Foundation of India (RCFI)</h3>
            <p class="csd-card__role">from Excel sheets to one system for 10,000+ charity applications a year</p>
          </a>
        </div>
      </div>
    </div>
  </section>
  
  <!-- ============ CTA ============ -->
  <section class="csd-cta-wrap">
    <div class="csd-wrap">
      <div class="csd-cta csd-reveal">
        <div>
          <h2>Planning something like Elite Mission Hospital?</h2>
          <p>Tell us what you&#039;re building — we&#039;ll show you how we&#039;d approach it.</p>
        </div>
        <div class="csd-cta__actions">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="csd-btn csd-btn--white">
            Start a project <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>          </a>
                  </div>
      </div>
    </div>
  </section>

</main>

<script>
(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasIO = 'IntersectionObserver' in window;

  /* ---- Header height sync ---- */
  var headerWrap = document.getElementById('cs-header-wrap');
  function syncHeaderHeight() {
    if (!headerWrap) return;
    var h = headerWrap.offsetHeight;
    if (h > 0) document.documentElement.style.setProperty('--cs-header-h', h + 'px');
    if (typeof queueFit === 'function') queueFit();
  }
  syncHeaderHeight();
  window.addEventListener('resize', syncHeaderHeight);
  window.addEventListener('load', syncHeaderHeight);

  /* ---- Auto-fit hero height to the viewport ----
     Shrinks the hero type/spacing (CSS var --fit) only when the bar would
     otherwise sit below the bottom edge of the window. */
  var hero = document.querySelector('.csd-hero');
  var facts = document.querySelector('.csd-hero__facts');
  var heroInner = document.querySelector('.csd-hero__inner');
  function fitHero() {
    if (!hero || (!facts && !heroInner)) return;
    hero.style.setProperty('--fit', '1');

    // 1. The hero fills exactly the space left on screen below wherever it starts
    //    (accounts for the real header height and the WordPress admin bar).
    var heroTop = hero.getBoundingClientRect().top + window.scrollY;
    hero.style.minHeight = Math.max(420, window.innerHeight - heroTop) + 'px';

    // 2. If the content is still taller than that, shrink the type until the bar fits.
    //    Measured from the hero's own edge, which is never animated.
    //    Without the facts bar, the buttons (last item) are what must stay on screen.
    var gap = facts ? (parseFloat(getComputedStyle(facts).marginBottom) || 0)
                    : (parseFloat(getComputedStyle(heroInner).paddingBottom) || 0);
    var limit = window.innerHeight - 8;
    var bottom = function () { return hero.getBoundingClientRect().bottom + window.scrollY - gap; };
    var fit = 1;
    while (bottom() > limit && fit > 0.45) {
      fit = Math.round((fit - 0.05) * 100) / 100;
      hero.style.setProperty('--fit', fit);
    }
  }
  var fitTimer;
  function queueFit() { clearTimeout(fitTimer); fitTimer = setTimeout(fitHero, 80); }
  fitHero();
  // Mobile browsers fire resize when the address bar hides; only refit when the width changes.
  var fitW = window.innerWidth;
  window.addEventListener('resize', function () { if (window.innerWidth !== fitW) { fitW = window.innerWidth; queueFit(); } });
  window.addEventListener('load', fitHero);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitHero);

  /* ---- Scroll reveal ---- */
  var reveals = document.querySelectorAll('.csd-reveal');
  if (hasIO && !reduce) {
    var ro = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); ro.unobserve(e.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach(function (el) { ro.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-in'); });
  }

  /* ---- Reading progress ---- */
  var bar = document.getElementById('csd-progress');
  var ticking = false;
  function onScroll() {
    ticking = false;
    var doc = document.documentElement;
    var max = doc.scrollHeight - window.innerHeight;
    if (bar) bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(window.scrollY / max, 1) : 0) + ')';
  }
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  onScroll();

  /* ---- Active section in sidebar + mobile chips ---- */
  var links = document.querySelectorAll('[data-sec]');
  var mTrack = document.querySelector('.csd-mnav__track');
  function setActive(key) {
    links.forEach(function (a) {
      var on = a.getAttribute('data-sec') === key;
      a.classList.toggle('is-active', on);
      if (on && mTrack && a.parentNode === mTrack) {
        mTrack.scrollTo({ left: a.offsetLeft - 20, behavior: reduce ? 'auto' : 'smooth' });
      }
    });
  }
  if (hasIO && links.length) {
    var current = null;
    var so = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          var key = e.target.id;
          if (key !== current) { current = key; setActive(key); }
        }
      });
    }, { rootMargin: '-35% 0px -60% 0px' });
    var seen = {};
    links.forEach(function (a) {
      var key = a.getAttribute('data-sec');
      if (seen[key]) return; seen[key] = true;
      var sec = document.getElementById(key);
      if (sec) so.observe(sec);
    });
  }

  /* ---- Spotlight on solution cards ---- */
  document.querySelectorAll('.csd-sol li').forEach(function (card) {
    card.addEventListener('pointermove', function (e) {
      var r = card.getBoundingClientRect();
      card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      card.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  });

  /* ---- Count-up stats (numbers with a suffix like +, %) ---- */
  var counters = document.querySelectorAll('.csd-stat__v[data-count]');
  if (counters.length && hasIO && !reduce) {
    var fmt = function (n) { return n.toLocaleString('en-US'); };
    counters.forEach(function (c) { c.textContent = '0' + c.getAttribute('data-suffix'); });
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        co.unobserve(e.target);
        var el = e.target, target = parseInt(el.getAttribute('data-count'), 10), suffix = el.getAttribute('data-suffix'), t0 = null;
        (function step(now) {
          if (!t0) t0 = now;
          var p = Math.min((now - t0) / 1800, 1), eased = 1 - Math.pow(1 - p, 3);
          el.textContent = fmt(Math.floor(eased * target)) + suffix;
          if (p < 1) requestAnimationFrame(step); else el.textContent = fmt(target) + suffix;
        })(performance.now());
      });
    }, { threshold: 0.4 });
    counters.forEach(function (c) { co.observe(c); });
  }

  /* ---- More of our work slider ---- */
  var moreSlider = document.querySelector('.csd-more__slider');
  var prevBtn = document.querySelector('.csd-slider-btn--prev');
  var nextBtn = document.querySelector('.csd-slider-btn--next');

  if (moreSlider) {
    var updateBtnState = function () {
      if (prevBtn) prevBtn.disabled = moreSlider.scrollLeft <= 5;
      if (nextBtn) {
        var maxScroll = moreSlider.scrollWidth - moreSlider.clientWidth - 5;
        nextBtn.disabled = moreSlider.scrollLeft >= maxScroll;
      }
    };

    function getScrollStep() {
      var card = moreSlider.querySelector('.csd-card');
      var track = moreSlider.querySelector('.csd-more__track');
      var gap = track ? (parseInt(window.getComputedStyle(track).gap) || 24) : 24;
      return card ? (card.offsetWidth + gap) : (moreSlider.clientWidth / 3);
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        moreSlider.scrollBy({ left: -getScrollStep(), behavior: 'smooth' });
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        moreSlider.scrollBy({ left: getScrollStep(), behavior: 'smooth' });
      });
    }

    moreSlider.addEventListener('scroll', updateBtnState, { passive: true });
    window.addEventListener('resize', updateBtnState);
    setTimeout(updateBtnState, 200);

    // Mouse drag-to-scroll support
    var isDown = false, startX = 0, scrollLeftVal = 0, hasDragged = false;
    moreSlider.addEventListener('mousedown', function (e) {
      if (e.button !== 0) return;
      isDown = true;
      hasDragged = false;
      startX = e.pageX - moreSlider.offsetLeft;
      scrollLeftVal = moreSlider.scrollLeft;
    });
    window.addEventListener('mouseup', function () { isDown = false; });
    moreSlider.addEventListener('mousemove', function (e) {
      if (!isDown) return;
      var x = e.pageX - moreSlider.offsetLeft;
      var walk = (x - startX);
      if (Math.abs(walk) > 5) hasDragged = true;
      moreSlider.scrollLeft = scrollLeftVal - walk;
    });
    moreSlider.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function (e) {
        if (hasDragged) { e.preventDefault(); hasDragged = false; }
      });
    });
  }
})();
</script>
<?php include get_template_directory() . '/footer.php'; ?>
</body>
</html>