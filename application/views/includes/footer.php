<!-- start: Footer Section -->
      <footer class="tj-footer-section footer-1 section-gap-x">
        <div class="footer-main-area">
          <div class="container">
            <div class="row justify-content-between">
              <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="footer-widget wow fadeInUp" data-wow-delay=".1s">
                  <div class="footer-logo">
                    <a href="<?= base_url() ?> ">
                      <img src="<?= base_url('assets/images/logo-bright.webp') ?>" alt="Logos">
                    </a>
                  </div>
                  <div class="footer-text">
                    <p>
                      Developing personalze our customer journeys to increase satisfaction & loyalty of our expansion.
                    </p>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="footer-widget widget-nav-menu wow fadeInUp" data-wow-delay=".3s">
                  <h5 class="title">Services</h5>
                  <ul>
                    <li><a href="<?php echo base_url('services/dotnetdevelopment')?>">Dot Net Development</a></li>
                    <li><a href="<?php echo base_url('services/phpdevelopment')?>">PHP Development</a></li>
                    <li><a href="<?php echo base_url('services/android')?>">Android Development</a></li>
                    <li><a href="<?php echo base_url('services/react')?>">React Development <span class="badge">New</span></a></li>
                  </ul>
                </div>
              </div>
              <div class="col-xl-2 col-lg-4 col-md-6">
                <div class="footer-widget widget-nav-menu wow fadeInUp" data-wow-delay=".5s">
                  <h5 class="title">Other Links</h5>
                  <ul>
                    <li><a href="<?php echo base_url('lifeattechwise')?>">Life @ Techwise</a></li>
                    <li><a href="<?php echo base_url('news')?>">Latest News</a></li>
                    <li><a href="<?php echo base_url('terms/privacy')?>" target="_blank">Privacy Policy</a></li>
                    <li><a href="<?php echo base_url('contactus')?>">Contact us</a></li>
                  </ul>
                </div>
              </div>
              <div class="col-xl-4 col-lg-5 col-md-6">
                <div class="footer-widget widget-nav-menu wow fadeInUp" data-wow-delay=".7s">
                  <h5 class="title">Request A Callback.</h5>
                    <div class="subscribe-form">
                      <!-- 👇 inline alerts will appear here -->
                      <div id="callback-alert-host"></div>

                      <form id="callback-form"
                            class="ajax-form"
                            action="<?= base_url('contactus/request_callback'); ?>"
                            method="post"
                            data-alert-host="callback-alert-host">
                        <input type="email" name="email" placeholder="Enter email" required>
                        &nbsp;
                        <div class="cf-turnstile" data-sitekey="0x4AAAAAABsziyZpRa1r4YwK"></div>

                        <button type="submit" class="callback-btn btn-icon-only" aria-label="Send">
                          <i class="tji-plane" aria-hidden="true"></i>
                          <!-- hidden spinner, shown only while loading -->
                          <span class="tw-spinner" aria-hidden="true" style="display:none"></span>
                        </button>

                        <label for="agree">
                          <input id="agree" type="checkbox" required>
                          Agree to our <a href="<?= base_url('terms'); ?>" target="_blank">Terms & Conditions</a>
                        </label>
                      </form>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tj-copyright-area">
          <div class="container">
            <div class="row">
              <div class="col-12">
                <div class="copyright-content-area">
                  <div class="footer-contact">
                    <ul>
                      <li>
                        <a href="tel:+917016025639">
                          <span class="icon"><i class="tji-phone-2"></i></span>
                          <span class="text">+91 70160 25639</span>
                        </a>
                      </li>
                      <li>
                        <a href="mailto:info@techwise.co.in">
                          <span class="icon"><i class="tji-envelop-2"></i></span>
                          <span class="text">info@techwise.co.in</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                  <div class="social-links">
                    <ul>
                      <li>
                        <a href="https://www.facebook.com/techwiseitservices/" target="_blank" aria-label="Follow us on Facebook">
                          <i class="fa-brands fa-facebook-f"></i>
                        </a>
                      </li>
                      <li>
                        <a href="https://www.instagram.com/techwiseitservices/" target="_blank" aria-label="Follow us on Instagram">
                          <i class="fa-brands fa-instagram"></i>
                        </a>
                      </li>
                      <li>
                        <a href="https://x.com/" target="_blank" aria-label="Follow us on Twitter">
                          <i class="fa-brands fa-x-twitter"></i>
                        </a>
                      </li>
                      <li>
                        <a href="https://www.linkedin.com/company/techwise-i-t" target="_blank" aria-label="Follow us on Linkedin">
                          <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                      </li>
                      <li>
                        <a href="https://github.com/techwisecode" target="_blank"  aria-label="Follow us on Github">
                          <i class="fa-brands fa-github-alt"></i>
                        </a>
                      </li>
                      <li>
                        <a href="https://www.upwork.com/freelancers/siddharthshah19?mp_source=share" target="_blank" aria-label="Follow us on Upwork">
                          <i class="fa-brands fa-upwork"></i>
                        </a>
                      </li>
                    </ul>
                  </div>
                  <div class="copyright-text">
                    <p>&copy; 2025 <a href="https://themeforest.net/user/theme-junction/portfolio"
                        target="_blank">Techwise IT Services</a>
                     </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="bg-shape-1">
          <img src="<?= base_url('assets/images/shape/pattern-2.svg') ?>" alt="">
        </div>
        <div class="bg-shape-2">
          <img src="<?= base_url('assets/images/shape/pattern-3.svg') ?>" alt="">
        </div>
      </footer>
      <!-- end: Footer Section -->
    </div>
  </div>
  <!-- JS here -->
  <script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/gsap.min.js') ?>"></script>
<script src="<?= base_url('assets/js/ScrollSmoother.js') ?>"></script>
<script src="<?= base_url('assets/js/gsap-scroll-to-plugin.min.js') ?>"></script>
<script src="<?= base_url('assets/js/gsap-scroll-trigger.min.js') ?>"></script>
<script src="<?= base_url('assets/js/gsap-split-text.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.nice-select.min.js') ?>"></script>
<script src="<?= base_url('assets/js/swiper.min.js') ?>"></script>
<script src="<?= base_url('assets/js/odometer.min.js') ?>"></script>
<script src="<?= base_url('assets/js/venobox.min.js') ?>"></script>
<script src="<?= base_url('assets/js/appear.min.js') ?>"></script>
<script src="<?= base_url('assets/js/wow.min.js') ?>"></script>
<script src="<?= base_url('assets/js/meanmenu.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<!-- 👇 Load Cloudflare Turnstile script -->
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<style>
/* Lightweight spinner (used if Bootstrap's spinner isn't present) */
.tw-spinner{display:inline-block;width:1rem;height:1rem;border:.15rem solid currentColor;border-right-color:transparent;border-radius:50%;animation:tw-spin .6s linear infinite;vertical-align:text-bottom;margin-right:.5rem}
@keyframes tw-spin{to{transform:rotate(360deg)}}

/* Keep button visible when disabled */
.tj-primary-btn:disabled{opacity:.8 !important;cursor:not-allowed}

/* Hide text/icon while loading, keep button size */
.tj-btn-loading .btn-text,.tj-btn-loading .btn-icon{visibility:hidden}
.tj-btn-loading .tw-spinner,.tj-btn-loading .spinner-border{display:inline-block !important}

/* icon-only circular button sizing */
.btn-icon-only{
  width: 46px; height: 46px; border-radius: 9999px;
  display: inline-flex; align-items: center; justify-content: center;
}

/* fallback spinner (works even without Bootstrap) */
.tw-spinner{ display:inline-block; width:1rem; height:1rem;
  border:.15rem solid currentColor; border-right-color:transparent;
  border-radius:50%; animation: tw-spin .6s linear infinite;
}
@keyframes tw-spin{ to{ transform: rotate(360deg);} }

/* toggle icon vs spinner while loading */
.btn-icon-only.is-loading i{ visibility: hidden; }
.btn-icon-only.is-loading .tw-spinner{ display: inline-block !important; }

/* keep disabled button visible */
.btn-icon-only:disabled{ opacity:.8; cursor:not-allowed; }
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
  function attachAjaxToForm(form){
    if (!form || form.dataset.bound === '1') return;
    form.dataset.bound = '1';

    // Find or create alert host
    const hostId   = form.getAttribute('data-alert-host');
    let alertHost  = hostId ? document.getElementById(hostId) : null;
    if (!alertHost){
      alertHost = document.createElement('div');
      if (hostId) alertHost.id = hostId;
      form.prepend(alertHost);
    }

    function showAlert(type, msg){
      alertHost.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
          ${msg}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>`;
      alertHost.scrollIntoView({behavior:'smooth', block:'nearest'});
      setTimeout(()=>{
        const el = alertHost.querySelector('.alert');
        if (el){
          if (window.bootstrap && bootstrap.Alert) bootstrap.Alert.getOrCreateInstance(el).close();
          else el.style.display='none';
        }
      }, 6000);
    }

    // Prepare button spinner (don’t replace innerHTML)
    const submitBtn = form.querySelector('button[type="submit"]');
    let spinnerEl   = submitBtn ? submitBtn.querySelector('.tw-spinner, .spinner-border') : null;

    if (submitBtn && !spinnerEl){
      if (window.bootstrap){
        spinnerEl = document.createElement('span');
        spinnerEl.className = 'spinner-border spinner-border-sm';
        spinnerEl.setAttribute('role','status');
        spinnerEl.setAttribute('aria-hidden','true');
        spinnerEl.style.display='none';
        spinnerEl.style.marginRight='.5rem';
        submitBtn.prepend(spinnerEl);
      } else {
        spinnerEl = document.createElement('span');
        spinnerEl.className = 'tw-spinner';
        spinnerEl.style.display='none';
        submitBtn.prepend(spinnerEl);
      }
    }

    function setLoading(v){
      if (!submitBtn) return;

      const isIconOnly = submitBtn.classList.contains('btn-icon-only');
      const spinnerInside = submitBtn.querySelector('.tw-spinner, .spinner-border');

      if (v){
        submitBtn.disabled = true;
        if (isIconOnly){
          submitBtn.classList.add('is-loading');
          if (spinnerInside) spinnerInside.style.display = 'inline-block';
        }else{
          submitBtn.classList.add('tj-btn-loading');
          if (spinnerInside) spinnerInside.style.display = 'inline-block';
        }
      }else{
        submitBtn.disabled = false;
        if (isIconOnly){
          submitBtn.classList.remove('is-loading');
          if (spinnerInside) spinnerInside.style.display = 'none';
        }else{
          submitBtn.classList.remove('tj-btn-loading');
          if (spinnerInside) spinnerInside.style.display = 'none';
        }
      }
    }

    form.addEventListener('submit', async function(e){
      e.preventDefault();
      setLoading(true);
      try{
        const res  = await fetch(form.getAttribute('action'), {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: new FormData(form)
        });
        let data = null;
        try { data = await res.json(); } catch(_) {}

        if (res.ok && data && data.success){
          showAlert('success', data.message || 'Done.');
          form.reset();
        } else {
          showAlert('danger', (data && data.message) ? data.message : 'Something went wrong. Please try again.');
        }
      } catch(err){
        showAlert('danger', 'Network error. Please try again.');
      } finally {
        try { window.turnstile && window.turnstile.reset(); } catch(_){}
        setLoading(false);
      }
    });
  }

  // Attach to footer callback form and any other .ajax-form (e.g., main contact form)
  document.querySelectorAll('form.ajax-form, #callback-form, #contact-form').forEach(attachAjaxToForm);
});
</script>
</body>

</html>