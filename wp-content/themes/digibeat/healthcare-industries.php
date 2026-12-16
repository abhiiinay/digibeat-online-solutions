<?php
/**
 * Template Name: Other Industries (Healthcare Context)
 * Slug: healthcare-industries
 * URL: /healthcare-industries/
 */
$pageTitle   = "Non-Healthcare Industries & Multi-Sector Solutions — Digibeat";
$active_page = 'healthcare-industries';

include get_template_directory() . '/header.php';

$sectors = [
  [
    'code' => 'ED', 'num' => '01', 'id' => 'education',
    'name' => 'Education & Training',
    'blurb' => "From elementary academies and preschools to medical colleges and professional training institutes, we engineer platforms for modern academic ecosystems.",
    'groups' => [
      'Institutions & Academies' => ['Ayyoobi Educity', 'Markaz'],
      'Early Childhood Education' => ['Zee Que Preschool'],
      'Medical & Nursing Academies' => ['ALA BMCON (College of Nursing)', 'Sree Narayana Institute of Medical Sciences'],
    ],
  ],
  [
    'code' => 'CN', 'num' => '02', 'id' => 'construction',
    'name' => 'Construction, Real Estate & Interior Design',
    'blurb' => "Digital assets built as reliably as physical foundations — showcasing high-value architectural projects, materials, and turn-key commercial spaces.",
    'groups' => [
      'Building Materials & Stone' => ['Prime Ston'],
      'Contracting & Fit-outs' => ['Gulf Decorex (Trading & Contracting)'],
    ],
  ],
  [
    'code' => 'FA', 'num' => '03', 'id' => 'food',
    'name' => 'Food, Spices & Agriculture',
    'blurb' => "Telling authentic origin stories that build brand provenance and market appetite across international organic and food product lines.",
    'groups' => [
      'Spices & Organics' => ['pH7 Indian Organic Spices'],
    ],
  ],
  [
    'code' => 'HP', 'num' => '04', 'id' => 'hospitality',
    'name' => 'Hospitality & Commercial Equipment',
    'blurb' => "Powering enterprise and restaurant technology across Saudi Arabia and the GCC with structured catalogs and distributor portals.",
    'groups' => [
      'B2B Equipment & Technology' => ['Hulul Tech (Hotel & Restaurant Solutions, KSA)'],
    ],
  ],
  [
    'code' => 'NP', 'num' => '05', 'id' => 'nonprofit',
    'name' => 'Non-Profit & Social Welfare',
    'blurb' => "Amplifying causes that matter with trustworthy contribution portals, transparent social reporting, and community-first outreach sites.",
    'groups' => [
      'Charitable Foundations & NGOs' => ['Gurudeva Charitable Trust', 'Utthan'],
    ],
  ],
];
?>

<style>
  :root {
    --ind-bg: #FFFFFF;
    --ind-ink: #0B1324;
    --ind-body: #475569;
    --ind-muted: #64748B;
    --ind-blue: #3B5BF5;
    --ind-card: #F8FAFC;
    --ind-line: #E2E8F0;
  }

  .ind-page {
    background: var(--ind-bg);
    color: var(--ind-ink);
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    min-height: 100vh;
  }
  .ind-wrap {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 24px;
  }

  /* Hero */
  .ind-hero {
    padding: 80px 0 60px;
    border-bottom: 1px solid var(--ind-line);
    background: #FFFFFF;
  }
  .ind-crumb {
    font-size: 13px;
    color: var(--ind-muted);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .ind-crumb a {
    color: var(--ind-blue);
    text-decoration: none;
  }
  .ind-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    background: #EEF2FF;
    border: 1px solid #D8E0F7;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    color: var(--ind-blue);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 24px;
  }

  .ind-hero h1 {
    font-family: 'Inter', sans-serif;
    font-size: clamp(34px, 4.5vw, 58px);
    font-weight: 700;
    line-height: 1.1;
    color: var(--ind-ink);
    margin: 0 0 20px;
    letter-spacing: -0.025em;
  }
  .ind-hero h1 span {
    color: var(--ind-blue);
  }
  .ind-hero p.lead {
    font-size: 19px;
    line-height: 1.65;
    color: var(--ind-body);
    max-width: 720px;
    margin: 0 0 32px;
  }

  .ind-ctas {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
  }
  .ind-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--ind-blue);
    color: #fff !important;
    padding: 15px 28px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s ease;
  }
  .ind-btn-primary:hover {
    background: #1D4ED8;
    transform: translateY(-2px);
  }
  .ind-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    color: var(--ind-ink) !important;
    border: 1px solid var(--ind-line);
    padding: 15px 28px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s ease;
  }

  /* Sector list */
  .ind-sectors {
    padding: 80px 0 100px;
  }
  .ind-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
    gap: 32px;
  }
  .ind-card {
    background: #FFFFFF;
    border: 1px solid var(--ind-line);
    border-radius: 20px;
    padding: 40px 32px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 4px 20px -8px rgba(11, 19, 36, 0.04);
    transition: all 0.3s ease;
  }
  .ind-card:hover {
    transform: translateY(-4px);
    border-color: rgba(59, 91, 245, 0.3);
    box-shadow: 0 16px 36px -12px rgba(59, 91, 245, 0.12);
  }
  .ind-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }
  .ind-card-code {
    font-family: monospace;
    font-size: 13px;
    font-weight: 700;
    color: var(--ind-blue);
    background: #EEF2FF;
    padding: 4px 10px;
    border-radius: 6px;
  }
  .ind-card-num {
    font-size: 14px;
    color: var(--ind-muted);
    font-weight: 600;
  }
  .ind-card h2 {
    font-size: 24px;
    font-weight: 700;
    color: var(--ind-ink);
    margin: 0 0 12px;
    letter-spacing: -0.015em;
  }
  .ind-card p {
    font-size: 15px;
    line-height: 1.65;
    color: var(--ind-body);
    margin: 0 0 28px;
  }
  .ind-roster {
    border-top: 1px dashed var(--ind-line);
    padding-top: 20px;
  }
  .ind-roster-group {
    margin-bottom: 16px;
  }
  .ind-roster-group:last-child {
    margin-bottom: 0;
  }
  .ind-roster-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--ind-muted);
    margin-bottom: 8px;
  }
  .ind-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }
  .ind-chip {
    font-size: 13px;
    font-weight: 500;
    background: #F1F5F9;
    color: #1E293B;
    padding: 6px 12px;
    border-radius: 8px;
    border: 1px solid #E2E8F0;
  }
  @media (max-width: 768px) {
  }

  @media (max-width: 768px) {
    .ind-hero { padding: 40px 0; }
    .ind-sectors { padding: 48px 0; }
    .ind-grid { grid-template-columns: 1fr; }
  }
</style>

<main class="ind-page">
  <section class="ind-hero">
    <div class="ind-wrap">
      <div class="ind-crumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <span>/</span>
        <a href="<?php echo esc_url(home_url('/healthcare/')); ?>">Healthcare</a>
        <span>/</span>
        <span>Other Industries</span>
      </div>

      <div class="ind-badge">Cross-Sector Digital Engineering</div>
      <h1>Beyond Healthcare: <span>Sectors Engineered by Digibeat</span></h1>
      <p class="lead">
        While healthcare is our core vertical, our engineering disciplines power ambitious organizations across Education, Construction, Food &amp; Spices, B2B Commercial Equipment, and Non-Profit initiatives.
      </p>

      <div class="ind-ctas">
        <a href="<?php echo esc_url(home_url('/case-studies/')); ?>" class="ind-btn-primary">
          Explore Case Studies
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a href="<?php echo esc_url(home_url('/healthcare/')); ?>" class="ind-btn-secondary">
          &larr; Back to Healthcare Solutions
        </a>
      </div>
      </div>
  </section>

  <section class="ind-sectors">
    <div class="ind-wrap">
      <div class="ind-grid">
        <?php foreach ($sectors as $sec) : ?>
          <div class="ind-card" id="<?php echo esc_attr($sec['id']); ?>">
            <div>
              <div class="ind-card-top">
                <span class="ind-card-code"><?php echo esc_html($sec['code']); ?></span>
                <span class="ind-card-num">Sector <?php echo esc_html($sec['num']); ?></span>
              </div>
              <h2><?php echo esc_html($sec['name']); ?></h2>
              <p><?php echo esc_html($sec['blurb']); ?></p>
            </div>

            <div class="ind-roster">
              <?php foreach ($sec['groups'] as $groupName => $clients) : ?>
                <div class="ind-roster-group">
                  <div class="ind-roster-label"><?php echo esc_html($groupName); ?></div>
                  <div class="ind-chips">
                    <?php foreach ($clients as $c) : ?>
                      <span class="ind-chip"><?php echo esc_html($c); ?></span>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      </div>
  </section>
</main>

<?php include get_template_directory() . '/footer.php'; ?>

