<?php
/**
 * Template: Website Health Check
 * URL: /website-health-check/
 *
 * Routed automatically by digibeat_template_include() because the file name
 * matches the page slug. Fonts are inherited from the theme (nothing new is
 * loaded here).
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$hc_status = isset($_GET['hc']) ? sanitize_key($_GET['hc']) : '';
$hc_error  = isset($_GET['hc_err']) ? sanitize_key($_GET['hc_err']) : '';

$hc_messages = array(
    'invalid' => 'Please fill in all fields with valid details and try again.',
    'spam'    => 'Spam check failed. Please refresh the page and try again.',
    'mail'    => 'We could not send your request right now. Please email hello@digibeat.in or call +91 95261 57470.',
    'nonce'   => 'Your session expired. Please refresh the page and try again.',
);

$site_key = function_exists('digibeat_recaptcha_site_key') ? digibeat_recaptcha_site_key() : '';
?>

<style>
  /* Scoped to this page. No font-family is set anywhere: the theme font is inherited. */
  body { background: #ffffff !important; }
  .whc, .whc * { box-sizing: border-box; }
  .whc {
    --whc-blue: rgb(61, 90, 254);
    --whc-navy: #0f1535;
    --whc-text: #4b5266;
    --whc-line: rgba(61, 90, 254, 0.16);
    --whc-bg-soft: #f6f8ff;
    font-family: inherit;
    color: var(--whc-text);
    background: #ffffff;
  }
  .whc input, .whc button, .whc textarea, .whc select { font-family: inherit; }

  .whc__wrap { max-width: 1180px; margin: 0 auto; padding: 0 24px; }

  /* Hero + form */
  .whc__hero { padding: 72px 0 80px; }
  .whc__grid {
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    gap: 56px;
    align-items: start;
  }
  .whc__tag {
    display: inline-block;
    padding: 6px 12px;
    border: 1px solid var(--whc-line);
    background: var(--whc-bg-soft);
    border-radius: 6px;
    font-size: 11px;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--whc-blue);
    font-weight: 600;
    margin-bottom: 22px;
  }
  .whc__title {
    font-size: clamp(34px, 5vw, 56px);
    line-height: 1.08;
    color: var(--whc-navy);
    font-weight: 700;
    margin: 0 0 20px;
    letter-spacing: -0.02em;
  }
  .whc__title span { color: var(--whc-blue); }
  .whc__lead { font-size: 17px; line-height: 1.7; margin: 0 0 32px; max-width: 520px; }

  .whc__checks { list-style: none; margin: 0; padding: 0; display: grid; gap: 14px; }
  .whc__checks li {
    display: flex; gap: 12px; align-items: flex-start;
    font-size: 15.5px; line-height: 1.55; color: var(--whc-navy);
  }
  .whc__checks li::before {
    content: "";
    flex: 0 0 22px; height: 22px; margin-top: 1px;
    border-radius: 50%;
    background: var(--whc-blue)
      url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 12l5 5 9-10'/%3E%3C/svg%3E")
      center / 12px no-repeat;
  }
  .whc__checks small { display: block; color: var(--whc-text); font-size: 14px; margin-top: 2px; }

  /* Form card */
  .whc__card {
    background: #fff;
    border: 1px solid var(--whc-line);
    border-radius: 20px;
    padding: 36px 32px;
    box-shadow: 0 24px 60px -24px rgba(61, 90, 254, 0.25);
  }
  .whc__card h2 { margin: 0 0 6px; font-size: 24px; color: var(--whc-navy); font-weight: 700; }
  .whc__card > p { margin: 0 0 24px; font-size: 14.5px; line-height: 1.6; }

  .whc__field { margin-bottom: 16px; }
  .whc__field label { display: block; font-size: 13.5px; font-weight: 600; color: var(--whc-navy); margin-bottom: 6px; }
  .whc__field input {
    width: 100%;
    padding: 13px 14px;
    font-size: 15px;
    color: var(--whc-navy);
    background: #fff;
    border: 1px solid #d6dbec;
    border-radius: 10px;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease;
  }
  .whc__field input::placeholder { color: #9aa1b8; }
  .whc__field input:focus { border-color: var(--whc-blue); box-shadow: 0 0 0 3px rgba(61, 90, 254, 0.14); }

  .whc__btn {
    width: 100%;
    margin-top: 8px;
    padding: 15px 20px;
    border: none;
    border-radius: 12px;
    background: var(--whc-blue);
    color: #fff;
    font-size: 15.5px;
    font-weight: 600;
    cursor: pointer;
    transition: opacity .2s ease, transform .2s ease;
  }
  .whc__btn:hover { opacity: .92; transform: translateY(-1px); }
  .whc__btn:disabled { opacity: .6; cursor: not-allowed; transform: none; }
  .whc__note { margin: 14px 0 0; font-size: 12.5px; text-align: center; color: #7b829a; }

  .whc__alert { padding: 14px 16px; border-radius: 10px; font-size: 14.5px; line-height: 1.55; margin-bottom: 20px; }
  .whc__alert--ok  { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
  .whc__alert--err { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

  /* Honeypot: hidden from people, visible to bots */
  .whc__hp { position: absolute !important; left: -9999px !important; width: 1px; height: 1px; overflow: hidden; }

  /* Thank-you state (shown when form is submitted) */
  .whc__thankyou {
    text-align: center;
    padding: 24px 8px 12px;
  }
  .whc__thankyou-icon {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: #ecfdf5;
    border: 2px solid #a7f3d0;
    color: #059669;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
  }
  .whc__thankyou h3 {
    font-size: 24px;
    font-weight: 700;
    color: var(--whc-navy);
    margin: 0 0 8px;
    letter-spacing: -0.01em;
  }
  .whc__thankyou-lead {
    font-size: 15.5px;
    font-weight: 600;
    color: var(--whc-navy);
    margin: 0 0 10px;
    line-height: 1.5;
  }
  .whc__thankyou-text {
    font-size: 14px;
    color: var(--whc-text);
    line-height: 1.65;
    margin: 0 0 24px;
  }
  .whc__thankyou-box {
    background: var(--whc-bg-soft);
    border: 1px solid var(--whc-line);
    border-radius: 14px;
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
  }
  .whc__thankyou-box span {
    font-size: 13px;
    color: #64748b;
  }
  .whc__thankyou-wa {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 22px;
    border-radius: 999px;
    background: #25D366;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: background .2s ease, transform .2s ease;
  }
  .whc__thankyou-wa:hover {
    background: #1eb956;
    transform: translateY(-1px);
    color: #ffffff;
  }

  @media (max-width: 900px) {
    .whc__hero { padding: 40px 0 56px; }
    .whc__grid { grid-template-columns: 1fr; gap: 36px; }
    .whc__card { padding: 28px 20px; }
  }
</style>

<main class="whc">
  <section class="whc__hero">
    <div class="whc__wrap">
      <div class="whc__grid">

        <div class="whc__intro">
          <span class="whc__tag">Free Website Health Check</span>
          <h1 class="whc__title">Is your website <span>working for your patients?</span></h1>
          <p class="whc__lead">
            Tell us about your hospital or clinic website and our team will review it and send you a clear report on what is working and what needs fixing.
          </p>

          <ul class="whc__checks">
            <li><div>Speed and mobile experience<small>How fast the site loads and how it feels on a phone.</small></div></li>
            <li><div>Search visibility<small>Whether patients can find you on Google.</small></div></li>
            <li><div>Appointment and contact journey<small>How easily a visitor can call, WhatsApp or book.</small></div></li>
            <li><div>Security and technical basics<small>HTTPS, broken links and common technical issues.</small></div></li>
          </ul>
        </div>

        <div class="whc__card" id="health-check-form">
          <?php if ($hc_status === 'success') : ?>
            <div class="whc__thankyou" role="status">
              <div class="whc__thankyou-icon" aria-hidden="true">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
              </div>
              <h3>Thank you!</h3>
              <p class="whc__thankyou-lead">We have received your website health check request.</p>
              <p class="whc__thankyou-text">
                Our team will review your hospital or clinic website and contact you shortly with a clear report on what is working and what needs fixing.
              </p>
              <div class="whc__thankyou-box">
                <span>Want to talk to our team sooner?</span>
                <a class="whc__thankyou-wa" href="https://wa.me/919526157470?text=Hi%20Digibeat%2C%20I%20just%20requested%20a%20free%20Website%20Health%20Check." target="_blank" rel="noopener">
                  <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                  WhatsApp us now
                </a>
              </div>
            </div>
          <?php else : ?>
            <h2>Request your free check</h2>
            <p>Fill in the details below and we will get back to you.</p>

            <?php if ($hc_status === 'error') : ?>
              <div class="whc__alert whc__alert--err" role="alert">
                <?php echo esc_html(isset($hc_messages[$hc_error]) ? $hc_messages[$hc_error] : $hc_messages['invalid']); ?>
              </div>
            <?php endif; ?>

            <form id="whc-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" novalidate>
              <input type="hidden" name="action" value="digibeat_health_check">
              <?php wp_nonce_field('digibeat_health_check', 'hc_nonce'); ?>
              <input type="hidden" name="hc_recaptcha" id="hc_recaptcha" value="">

              <div class="whc__hp" aria-hidden="true">
                <label for="hc_company_fax">Leave this field empty</label>
                <input type="text" name="hc_company_fax" id="hc_company_fax" tabindex="-1" autocomplete="off">
              </div>

              <div class="whc__field">
                <label for="hc_name">Your name</label>
                <input type="text" id="hc_name" name="hc_name" placeholder="Full name" autocomplete="name" required>
              </div>

              <div class="whc__field">
                <label for="hc_org">Hospital or clinic</label>
                <input type="text" id="hc_org" name="hc_org" placeholder="Name of your hospital or clinic" autocomplete="organization" required>
              </div>

              <div class="whc__field">
                <label for="hc_site">Website address</label>
                <input type="text" id="hc_site" name="hc_site" placeholder="www.yourhospital.com" inputmode="url" autocomplete="url" required>
              </div>

              <div class="whc__field">
                <label for="hc_phone">Phone / WhatsApp</label>
                <input type="tel" id="hc_phone" name="hc_phone" placeholder="+91 98765 43210" autocomplete="tel" required>
              </div>

              <div class="whc__field">
                <label for="hc_email">Email</label>
                <input type="email" id="hc_email" name="hc_email" placeholder="you@yourhospital.com" autocomplete="email" required>
              </div>

              <button type="submit" class="whc__btn" id="whc-submit">Get my free health check</button>
              <p class="whc__note">We will only use your details to contact you about this check.</p>
            </form>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </section>
</main>

<?php if ($site_key !== '') : ?>
<script src="https://www.google.com/recaptcha/api.js?render=<?php echo esc_attr($site_key); ?>"></script>
<?php endif; ?>
<script>
(function () {
  var form   = document.getElementById('whc-form');
  var btn    = document.getElementById('whc-submit');
  var tokenF = document.getElementById('hc_recaptcha');
  var siteKey = <?php echo wp_json_encode($site_key); ?>;
  if (!form) return;

  // Keep the page position on the form after a redirect with a result message
  if (window.location.search.indexOf('hc=') !== -1) {
    var card = document.getElementById('health-check-form');
    if (card) card.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  form.addEventListener('submit', function (e) {
    if (form.dataset.ready === '1') return;
    e.preventDefault();

    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    btn.disabled = true;
    btn.textContent = 'Sending...';

    var send = function () { form.dataset.ready = '1'; form.submit(); };

    if (siteKey && window.grecaptcha) {
      grecaptcha.ready(function () {
        grecaptcha.execute(siteKey, { action: 'health_check' }).then(function (t) {
          tokenF.value = t;
          send();
        }).catch(send);
      });
    } else {
      send();
    }
  });
})();
</script>

<?php get_footer(); ?>
