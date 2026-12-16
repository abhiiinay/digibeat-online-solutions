<?php
/**
 * Template Name: Case Study - Baby Memorial Hospital
 * Slug: baby-memorial-hospital
 * URL: /case-studies/baby-memorial-hospital/
 */
$active_page = 'case-studies';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!current_theme_supports('title-tag')): ?>
<title><?php echo function_exists("wp_get_document_title") ? wp_get_document_title() : "Baby Memorial Hospital — Case Study | Digibeat"; ?></title>
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="preload" as="image" href="<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmhn1.webp" media="(min-width: 768px)">
<link rel="preload" as="image" href="<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-mobile.webp" media="(max-width: 767px)">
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
    <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-mobile.webp">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmhn1.webp" alt="Baby Memorial Hospital website preview" fetchpriority="high">
  </picture>
  <div class="csd-hero__shade"></div>

  <div class="csd-wrap csd-hero__inner">
    <!-- <nav class="csd-crumbs" aria-label="Breadcrumb">
      <a href="<?php echo esc_url(home_url('/case-studies/')); ?>">Case study</a>
    </nav>
    <div class="csd-hero__chips">
      <span class="csd-chip">Healthcare · Hospital &amp; Colleges</span>
    </div> -->
    <h1>Baby Memorial Hospital</h1>
          <p class="csd-hero__tagline">4 websites, 300+ email accounts and 150+ domains, looked after by one team.</p>
        <div class="csd-hero__actions">
              <a href="https://babymemorialcollegeofnursing.org" target="_blank" rel="noopener" class="csd-btn csd-btn--primary">Visit live site <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></a>
            <a href="#story" class="csd-btn csd-btn--glass">Read the case study <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg></a>
    </div>
  </div>


</section>

<main class="csd-body" id="story">

  <!-- Mobile: sticky section chips -->
  <nav class="csd-mnav" aria-label="Case study sections">
    <div class="csd-mnav__track">
              <a href="#overview" data-sec="overview">About the project</a>
              <a href="#websites" data-sec="websites">The BMH Institutions</a>
              <a href="#facts" data-sec="facts">Project details</a>
              <a href="#relationship" data-sec="relationship">How it started</a>
              <a href="#group" data-sec="group">Group expansion</a>
              <a href="#infrastructure" data-sec="infrastructure">Domains &amp; email</a>
          </div>
  </nav>

  <div class="csd-wrap csd-layout">

    <!-- Sidebar -->
    <aside class="csd-side">
      <div class="csd-side__card">
        <div class="csd-side__thumb"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/bmh-logo.webp" alt="" loading="lazy"></div>
        <dl>
          <div><dt>Client</dt><dd>Baby Memorial Hospital</dd></div>
          <div><dt>Industry</dt><dd>Healthcare, Hospitals &amp; Wellness</dd></div>
          <div><dt>Location</dt><dd>Kozhikode, Kerala</dd></div>          <div><dt>Scope</dt><dd>Website Design, Hosting &amp; Infrastructure</dd></div>
        </dl>
                  <a href="https://babymemorialcollegeofnursing.org" target="_blank" rel="noopener" class="csd-btn csd-btn--ink">Visit live site <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></a>
              </div>
      <nav class="csd-toc" aria-label="On this page">
                  <a href="#overview" data-sec="overview"><span>01</span>About the project</a>
                  <a href="#websites" data-sec="websites"><span>02</span>The BMH Institutions</a>
                  <a href="#facts" data-sec="facts"><span>03</span>Project details</a>
                  <a href="#relationship" data-sec="relationship"><span>04</span>How it started</a>
                  <a href="#group" data-sec="group"><span>05</span>Group expansion</a>
                  <a href="#infrastructure" data-sec="infrastructure"><span>06</span>Domains &amp; email</a>
              </nav>
    </aside>

    <!-- Article -->
    <div class="csd-article">

    
      <!-- 1. Result strip (4 tiles) + Intro paragraph -->
      <section class="csd-sec csd-reveal" id="overview">
        <p class="csd-eyebrow"><b>01</b>About the project</p>
        <h2 class="csd-h2">About the project</h2>

                  <div class="csd-stats is-4" style="margin-top: 28px; margin-bottom: 32px;">
                          <div class="csd-stat">
                <div class="csd-stat__v" data-count="4" data-suffix="">4</div>
                <div class="csd-stat__l">websites built and maintained</div>
              </div>
                          <div class="csd-stat">
                <div class="csd-stat__v" data-count="300" data-suffix="+">300+</div>
                <div class="csd-stat__l">email accounts hosted on our servers</div>
              </div>
                          <div class="csd-stat">
                <div class="csd-stat__v" data-count="150" data-suffix="+">150+</div>
                <div class="csd-stat__l">domains bought, renewed and managed</div>
              </div>
                          <div class="csd-stat">
                <div class="csd-stat__v is-text">Since 2015</div>
                <div class="csd-stat__l">working with BMH (as Digibeat since 2020)</div>
              </div>
                      </div>
        
        <p class="csd-lead">Digibeat builds and looks after websites for Baby Memorial Hospital’s institutions in Kozhikode: the College of Nursing, BMH Academy, the nursing alumni association and the doctors’ journal portal. We also manage the domains, hosting and business email for every BMH institution. Our founder, Rashid U, first worked on BMH’s websites in 2015, and Digibeat has looked after the group since 2020</p>
      </section>

      <!-- Live Websites Showcase right after Result Strip -->
            <section class="csd-sec csd-gallery csd-reveal" id="websites">
        <p class="csd-eyebrow"><b>02</b>Live websites</p>
        <div class="csd-gallery__head">
          <h2 class="csd-h2">The BMH Institution Websites</h2>
          <p class="csd-lead">What we look after today across Baby Memorial Hospital’s group institutions in Kozhikode.</p>
        </div>
        <div class="csd-web-rows">
                      <div class="csd-web-row" style="--row-order: 1;">
              <div class="csd-web-row__media">
                <div class="csd-shot">
                  <span class="csd-shot__bar">
                    <i></i><i></i><i></i>
                    <span class="csd-shot__url">babymemorialcollegeofnursing.org</span>
                  </span>
                  <span class="csd-shot__view">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-college.webp" alt="Baby Memorial College of Nursing" loading="lazy">
                  </span>
                </div>
              </div>
              <div class="csd-web-row__content">
                <h3>Baby Memorial College of Nursing</h3>
                                  <div class="csd-web-row__desc">
                                          <p>The college offers B.Sc., M.Sc., Post Basic B.Sc. and PhD Nursing, and its website is where students and parents come for admissions. It carries the prospectus, rank and allotment lists, news and events, faculty pages and issues of the college’s Pulse newsletter. College staff post news and allotment lists themselves.</p>
                                      </div>
                                                  <a href="https://babymemorialcollegeofnursing.org/" target="_blank" rel="noopener" class="csd-inst-link">
                    <span>Visit the site</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>                  </a>
                              </div>
            </div>
                      <div class="csd-web-row csd-web-row--reverse" style="--row-order: 2;">
              <div class="csd-web-row__media">
                <div class="csd-shot">
                  <span class="csd-shot__bar">
                    <i></i><i></i><i></i>
                    <span class="csd-shot__url">babymhospital.org/BMH_MJ/</span>
                  </span>
                  <span class="csd-shot__view">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-journal.webp" alt="BMH Medical Journal (ISSN 2348–392X)" loading="lazy">
                  </span>
                </div>
              </div>
              <div class="csd-web-row__content">
                <h3>BMH Medical Journal (ISSN 2348–392X)</h3>
                                  <div class="csd-web-row__desc">
                                          <p>BMH Medical Journal is Baby Memorial Hospital’s quarterly medical journal, now in its 13th volume. Doctors publish original articles, case reports and reviews in it, on topics such as liver transplantation, perioperative anaphylaxis and cerebral venous thrombosis. The journal is listed in the NLM Catalog of the US National Library of Medicine.</p>
                                          <p>We built and maintain the journal portal on Open Journal Systems, the open-source publishing platform used by academic journals worldwide. Authors register and submit articles online, the editorial team manages review and publication from the same system, and readers can open every article in HTML or PDF and browse the full archive of past issues.</p>
                                      </div>
                                                  <a href="https://babymhospital.org/BMH_MJ/index.php/BMHMJ" target="_blank" rel="noopener" class="csd-inst-link">
                    <span>Visit the journal</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>                  </a>
                              </div>
            </div>
                      <div class="csd-web-row" style="--row-order: 3;">
              <div class="csd-web-row__media">
                <div class="csd-shot">
                  <span class="csd-shot__bar">
                    <i></i><i></i><i></i>
                    <span class="csd-shot__url">bmhacademy.org</span>
                  </span>
                  <span class="csd-shot__view">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-academy.webp" alt="BMH Academy" loading="lazy">
                  </span>
                </div>
              </div>
              <div class="csd-web-row__content">
                <h3>BMH Academy</h3>
                                  <div class="csd-web-row__desc">
                                          <p>We built and maintained the academy’s website. It has a page for each programme, an online application for Basic Surgical Training, a downloadable prospectus, and contact details for every part of the academy.</p>
                                      </div>
                                                  <a href="http://bmhacademy.org" target="_blank" rel="noopener" class="csd-inst-link">
                    <span>Visit the site</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>                  </a>
                              </div>
            </div>
                      <div class="csd-web-row csd-web-row--reverse" style="--row-order: 4;">
              <div class="csd-web-row__media">
                <div class="csd-shot">
                  <span class="csd-shot__bar">
                    <i></i><i></i><i></i>
                    <span class="csd-shot__url">alabmcon.org</span>
                  </span>
                  <span class="csd-shot__view">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh-alumni.webp" alt="ALABMCON, the nursing alumni association" loading="lazy">
                  </span>
                </div>
              </div>
              <div class="csd-web-row__content">
                <h3>ALABMCON, the nursing alumni association</h3>
                                  <div class="csd-web-row__desc">
                                          <p>ALABMCON, the Alumni Association of Baby Memorial College of Nursing, was formed in December 2018 to keep graduates connected to the college and to each other. We built and maintain its website, where nurses apply for membership online, download research grant and scholarship applications, and follow the association’s newsletter, announcements and gallery.</p>
                                      </div>
                                                  <a href="https://alabmcon.org/" target="_blank" rel="noopener" class="csd-inst-link">
                    <span>Visit the site</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>                  </a>
                              </div>
            </div>
                  </div>
      </section>
      
      <!-- 2. Project facts -->
            <section class="csd-sec csd-facts-sec csd-reveal" id="facts">
        <p class="csd-eyebrow"><b>03</b>Project details</p>
        <h2 class="csd-h2">Project details</h2>

        <div class="csd-facts-grid">
          <div class="csd-facts-grid__item csd-facts-grid__item--client">
            <span class="csd-facts-grid__label">Client</span>
            <div class="csd-facts-grid__val">Baby Memorial Hospital (BMH), Kozhikode</div>
          </div>

                    <div class="csd-facts-grid__item csd-facts-grid__item--since">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="m9 16 2 2 4-4"/></svg></i>Working together since</span>
            <div class="csd-facts-grid__val"><span class="csd-facts-pill">2015</span></div>
          </div>
          
                    <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M10 21v-5h4v5"/><path d="M12 8v4M10 10h4"/></svg></i>About BMH</span>
            <div class="csd-facts-grid__val csd-facts-grid__val--text">Multi-specialty hospital founded in 1987, with about 500 beds, 40+ departments, and nursing and allied health colleges</div>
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
                <li>WordPress</li><li>Cpanel Linux Hosting</li><li>Laravel</li>              </ul>
            </div>
          </div>
          
                    <div class="csd-facts-grid__item csd-facts-grid__item--full csd-facts-grid__item--row">
            <span class="csd-facts-grid__label"><i class="csd-facts-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></i>Live sites</span>
            <div class="csd-facts-grid__val">
              <div class="csd-facts-sites-wrap">
                                  <a href="https://babymemorialcollegeofnursing.org/" target="_blank" rel="noopener" class="csd-facts-site-link">
                    <span>babymemorialcollegeofnursing.org</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>                  </a><span class="csd-facts-site-sep">·</span>                                  <a href="https://alabmcon.org/" target="_blank" rel="noopener" class="csd-facts-site-link">
                    <span>alabmcon.org</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>                  </a><span class="csd-facts-site-sep">·</span>                                  <a href="http://bmhacademy.org" target="_blank" rel="noopener" class="csd-facts-site-link">
                    <span>bmhacademy.org</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>                  </a><span class="csd-facts-site-sep">·</span>                                  <a href="https://babymhospital.org/BMH_MJ/" target="_blank" rel="noopener" class="csd-facts-site-link">
                    <span>babymhospital.org/BMH_MJ/</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>                  </a>                              </div>
            </div>
          </div>
                  </div>
      </section>
      
      <!-- 3. How the relationship started -->
            <section class="csd-sec csd-reveal" id="relationship">
        <p class="csd-eyebrow"><b>04</b>Background</p>
        <h2 class="csd-h2">How the relationship started</h2>
        <div class="csd-prose-block">
          <p>Rashid U, Digibeat’s founder, started his career in 2015 working with BMH on its web projects as an outside developer. He kept working with the BMH team through later roles at other organisations. When he set up Digibeat in Kozhikode in 2020, BMH brought its websites, domains and email to the new company. Because of that history, we know how each institution works and whose approval each change needs.</p>
        </div>
      </section>
      
      <!-- 4. When BMH joined a larger group -->
            <section class="csd-sec csd-reveal" id="group">
        <p class="csd-eyebrow"><b>05</b>Transition</p>
        <h2 class="csd-h2">When BMH joined a larger group</h2>
        <div class="csd-prose-block">
          <p>In late 2024, Baby Memorial Hospital became part of a larger healthcare group, which has since grown to many hospitals in Kerala and more in Tamil Nadu. The group moved the main hospital website to its own agency, and we handed over the files, logins and DNS settings within 5 days. BMH kept Digibeat for everything else: the college, academy, alumni and journal websites, the hosting, every domain and all the email.</p>
        </div>
      </section>
      
      <!-- 5. What we look after today (standalone fallback if no gallery present) -->
      
      <!-- 6. 150+ domains and 300+ email accounts -->
            <section class="csd-sec csd-reveal" id="infrastructure">
        <p class="csd-eyebrow"><b>06</b>Infrastructure</p>
        <h2 class="csd-h2">150+ domains and 300+ email accounts</h2>
        <div class="csd-prose-block">
                      <p><strong>Domains.</strong> We buy, renew and manage more than 150 domains for the BMH institutions. Every renewal date sits in one calendar, and we renew well before expiry, so no site or email address goes down because a domain lapsed. All domains stay registered in BMH’s name.</p>
                                <p><strong>Email.</strong> More than 300 BMH email accounts run on our servers, for doctors, nurses, faculty and office staffl. We also keep the domain’s SPF, DKIM and DMARC records in order, so BMH emails reach inboxes and nobody can easily fake a BMH address.</p>
                                <p>
              <a href="<?php echo esc_url(home_url('/services/hosting-email/')); ?>" class="csd-cta-textlink">
                <span>Learn more about our business email and hosting service.</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>              </a>
            </p>
                  </div>

                              <div class="csd-compare-group">
                              <h3 class="csd-compare-group__title"><span>Hospital</span></h3>
              
              <div class="csd-compare-stage">
                <div class="csd-compare-row csd-compare-row--before">
                  <div class="csd-compare-mockup csd-compare-mockup--before">
                    <div class="csd-compare-card">
                      <div class="csd-compare-card__bar">
                        <i></i><i></i><i></i>
                      </div>
                      <div class="csd-compare-card__view">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh/babymhospitalorg-2014.webp" alt="Hospital — Before" loading="lazy">
                      </div>
                    </div>
                  </div>
                  <div class="csd-compare-tag csd-compare-tag--before">
                    <span class="csd-compare-tag__bar" aria-hidden="true"></span>
                    <span class="csd-compare-tag__title">Before</span>
                  </div>
                </div>

                <div class="csd-compare-row csd-compare-row--after">
                  <div class="csd-compare-tag csd-compare-tag--after">
                    <span class="csd-compare-tag__title">After</span>
                    <span class="csd-compare-tag__bar" aria-hidden="true"></span>
                  </div>
                  <div class="csd-compare-mockup csd-compare-mockup--after">
                    <div class="csd-compare-card">
                      <div class="csd-compare-card__bar">
                        <i></i><i></i><i></i>
                      </div>
                      <div class="csd-compare-card__view">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh/babymhospital-old.webp" alt="Hospital — After" loading="lazy">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
                      <div class="csd-compare-group">
                              <h3 class="csd-compare-group__title"><span>Nursing College</span></h3>
              
              <div class="csd-compare-stage">
                <div class="csd-compare-row csd-compare-row--before">
                  <div class="csd-compare-mockup csd-compare-mockup--before">
                    <div class="csd-compare-card">
                      <div class="csd-compare-card__bar">
                        <i></i><i></i><i></i>
                      </div>
                      <div class="csd-compare-card__view">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh/babymemorialcollegeofnursing-org-old.webp" alt="Nursing College — Before" loading="lazy">
                      </div>
                    </div>
                  </div>
                  <div class="csd-compare-tag csd-compare-tag--before">
                    <span class="csd-compare-tag__bar" aria-hidden="true"></span>
                    <span class="csd-compare-tag__title">Before</span>
                  </div>
                </div>

                <div class="csd-compare-row csd-compare-row--after">
                  <div class="csd-compare-tag csd-compare-tag--after">
                    <span class="csd-compare-tag__title">After</span>
                    <span class="csd-compare-tag__bar" aria-hidden="true"></span>
                  </div>
                  <div class="csd-compare-mockup csd-compare-mockup--after">
                    <div class="csd-compare-card">
                      <div class="csd-compare-card__bar">
                        <i></i><i></i><i></i>
                      </div>
                      <div class="csd-compare-card__view">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/case-studies/bmh/babymemorialcollegeofnursing-org-now.webp" alt="Nursing College — After" loading="lazy">
                      </div>
                    </div>
                  </div>
                </div>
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
          <a class="csd-card csd-reveal" style="--d:0s" href="<?php echo esc_url(home_url('/case-studies/snims-hospital/')); ?>">
            <span class="csd-card__media">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sreena.webp" alt="SNIMS Hospital" loading="lazy">
              <span class="csd-card__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </span>
            <span class="csd-card__chip">Healthcare · Medical College Hospital</span>
            <h3 class="csd-card__name">SNIMS Hospital</h3>
            <p class="csd-card__role">Turning a complex multi-specialty institution into a simple, fast digital front door.</p>
          </a>
          <a class="csd-card csd-reveal" style="--d:0.08s" href="<?php echo esc_url(home_url('/case-studies/elite-mission-hospital/')); ?>">
            <span class="csd-card__media">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/elite.webp" alt="Elite Mission Hospital" loading="lazy">
              <span class="csd-card__go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </span>
            <span class="csd-card__chip">Healthcare · Multi-Specialty Hospital</span>
            <h3 class="csd-card__name">Elite Mission Hospital</h3>
            <p class="csd-card__role">Organising 30+ specialities and 80+ doctors into a website a patient can navigate in seconds.</p>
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
          <h2>Running websites, email and domains for more than one institution?</h2>
          <p>Hospital groups with colleges, academies and branches often have a different vendor for each site, and nobody tracking when the domains expire. We can look after all of it, starting with a free check of every site and domain you run.</p>
        </div>
        <div class="csd-cta__actions">
          <a href="<?php echo esc_url(home_url('/website-health-check/')); ?>" class="csd-btn csd-btn--white">
            Get a free website check <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>          </a>
                      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="csd-btn csd-btn--glass">
              Talk to us about your hospital group <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>            </a>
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