
 <?php include 'includes/header.php';?>
 
 <?php include 'includes/menu.php';?>

  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
        <div class="space-for-header"></div>
        <!-- start: Breadcrumb Section -->
        <section class="tj-page-header section-gap-x">
          <div class="container">
            <div class="row">
              <div class="col-lg-12">
                <div class="tj-page-header-content text-center">
                  <h1 class="tj-page-title">Contact Us</h1>
                  <div class="tj-page-link">
                    <span><i class="tji-home"></i></span>
                    <span>
                      <a href="<?php echo base_url() ?>">Home</a>
                    </span>
                    <span><i class="tji-arrow-right"></i></span>
                    <span>
                      <span>Contact Us</span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Breadcrumb Section -->

        <!-- start: Contact Top Section -->
        <div class="tj-contact-area section-gap">
          <div class="container">
            <div class="row">
              <div class="col-12">
                <div class="sec-heading text-center">
                  <img src="assets/images/favicon.png" style="width: 20px;" alt="favicon">&nbsp;&nbsp;
                  <span class="sub-title wow fadeInUp" data-wow-delay=".1s">Contact info</span>
                  <h2 class="sec-title title-anim"><span>Reach</span> Out to Us</h2>
                </div>
              </div>
            </div>
            <div class="row row-gap-4">
              <div class="col-xl-3 col-lg-6 col-sm-6">
                <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".3s">
                  <div class="contact-icon">
                    <i class="tji-location-3"></i>
                  </div>
                  <h3 class="contact-title">Our Location</h3>
                  <p>C - 208 Titanium City Center, Ahmedabad - 380015</p>
                </div>
              </div>
              <div class="col-xl-3 col-lg-6 col-sm-6">
                <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".5s">
                  <div class="contact-icon">
                    <i class="tji-envelop"></i>
                  </div>
                  <h3 class="contact-title">Email us</h3>
                  <ul class="contact-list">
                    <li><a href="mailto:info@techwise.co.in">info@techwise.co.in</a></li>
                    <li><a href="mailto:hr@techwise.co.in">hr@techwise.co.in</a></li>
                  </ul>
                </div>
              </div>
              <div class="col-xl-3 col-lg-6 col-sm-6">
                <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".7s">
                  <div class="contact-icon">
                    <i class="tji-phone"></i>
                  </div>
                  <h3 class="contact-title">Call us</h3>
                  <ul class="contact-list">
                    <li><a href="tel:10095447818">+91 94299 42743</a></li>
                    <li><a href="tel:10098801810">+91 88661 60522</a></li>
                  </ul>
                </div>
              </div>
              <div class="col-xl-3 col-lg-6 col-sm-6">
                <div class="contact-item style-2 wow fadeInUp" data-wow-delay=".9s">
                  <div class="contact-icon">
                    <i class="tji-chat"></i>
                  </div>
                  <h3 class="contact-title">Socials</h3>
                  <div class="social-links">
                    <ul style="display: -webkit-inline-box;">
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
                        <a href="https://github.com/techwisecode" target="_blank" aria-label="Follow us on Github">
                          <i class="fa-brands fa-github-alt"></i>
                        </a>
                      </li>
                      <li>
                        <a href="https://www.upwork.com/freelancers/siddharthshah19?mp_source=share" target="_blank" aria-label="Follow us on Upworks">
                          <i class="fa-brands fa-upwork"></i>
                        </a>
                      </li>
                    </ul>
                    &nbsp;
                    <p>&nbsp;</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- end: Contact Top Section -->

        <!-- start: Contact Section -->
        <section class="tj-contact-section-2 section-bottom-gap">
          <div class="container">
            <div class="row">
              <div class="col-lg-6">
                <div class="contact-form wow fadeInUp" data-wow-delay=".1s">
                  <h3 class="title">Feel Free to Get in Touch or Visit our Location.</h3>
                  <form id="contact-form" method="post" action="contactus/contact_form">
                    <div class="row">
                      <div class="col-sm-6">
                        <div class="form-input">
                          <input type="text" name="name" required placeholder="Full Name*">
                        </div>
                      </div>
                      <div class="col-sm-6">
                        <div class="form-input">
                          <input type="email" name="email" required placeholder="Email Address*">
                        </div>
                      </div>
                      <div class="col-sm-6">
                        <div class="form-input">
                          <input type="tel" name="phone" required placeholder="Phone No.*">
                        </div>
                      </div>
                      <div class="col-sm-6">
                        <div class="form-input">
                          <input type="text" name="subject" required placeholder="Subject*">
                        </div>
                      </div>
                      <div class="col-sm-12">
                        <div class="form-input message-input">
                          <textarea name="message" id="message" required placeholder="Message*"></textarea>
                        </div>
                      </div>

                      <!-- 👇 Turnstile widget goes here -->
                      <div class="col-sm-12">
                        <div class="form-input message-input">
                        <div class="cf-turnstile" data-sitekey="0x4AAAAAABsziyZpRa1r4YwK"></div>
                      </div>
                      </div>

                      <div class="submit-btn">
                        <button class="tj-primary-btn" type="submit">
                          <span class="btn-text"><span>Submit Now</span></span>
                          <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="map-area wow fadeInUp" data-wow-delay=".3s">
                  <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d58757.147369917635!2d72.523159!3d23.0119571!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e84d61cb3ffff%3A0x701b944f6ec06081!2sTechWise%20IT%20Services!5e0!3m2!1sen!2sin!4v1754905581272!5m2!1sen!2sin"></iframe>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Contact Section -->
      </main>

<style>
/* Fallback spinner if Bootstrap isn't present */
.tw-spinner {
  display: inline-block;
  width: 1rem; height: 1rem;
  border: .15rem solid currentColor;
  border-right-color: transparent;
  border-radius: 50%;
  animation: tw-spin .6s linear infinite;
  vertical-align: text-bottom;
  margin-right: .5rem;
}
@keyframes tw-spin { to { transform: rotate(360deg); } }

/* Keep button visible when disabled */
.tj-primary-btn:disabled {
  opacity: 0.8 !important;
  cursor: not-allowed;
}

/* Hide text/icon when loading, preserve button size */
.tj-btn-loading .btn-text,
.tj-btn-loading .btn-icon { visibility: hidden; }
.tj-btn-loading .tw-spinner,
.tj-btn-loading .spinner-border { display: inline-block !important; }
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById('contact-form');
  if (!form) return;

  // Insert an alert host right above the form
  let alertHost = document.getElementById('contact-alert-host');
  if (!alertHost) {
    alertHost = document.createElement('div');
    alertHost.id = 'contact-alert-host';
    form.parentNode.insertBefore(alertHost, form);
  }

  function showAlert(type, msg) {
    alertHost.innerHTML = `
      <div class="alert alert-${type} alert-dismissible fade show" role="alert" id="contact-alert">
        ${msg}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>`;
    alertHost.scrollIntoView({ behavior: 'smooth', block: 'start' });
    setTimeout(() => {
      const el = document.getElementById('contact-alert');
      if (el) {
        if (window.bootstrap && bootstrap.Alert) {
          bootstrap.Alert.getOrCreateInstance(el).close();
        } else {
          el.style.display = 'none';
        }
      }
    }, 6000);
  }

  // Ensure the button has a spinner element we can toggle
  const submitBtn = form.querySelector('button[type="submit"]');
  let spinnerEl = submitBtn ? submitBtn.querySelector('.tw-spinner, .spinner-border') : null;

  if (submitBtn && !spinnerEl) {
    // Use Bootstrap spinner if available, else fallback
    if (window.bootstrap) {
      spinnerEl = document.createElement('span');
      spinnerEl.className = 'spinner-border spinner-border-sm';
      spinnerEl.setAttribute('role', 'status');
      spinnerEl.setAttribute('aria-hidden', 'true');
      spinnerEl.style.display = 'none';
      spinnerEl.style.marginRight = '.5rem';
      submitBtn.prepend(spinnerEl);
    } else {
      spinnerEl = document.createElement('span');
      spinnerEl.className = 'tw-spinner';
      spinnerEl.style.display = 'none';
      submitBtn.prepend(spinnerEl);
    }
  }

  function setLoading(loading) {
    if (!submitBtn || !spinnerEl) return;
    if (loading) {
      submitBtn.classList.add('tj-btn-loading');
      submitBtn.disabled = true;
      spinnerEl.style.display = 'inline-block';
    } else {
      submitBtn.classList.remove('tj-btn-loading');
      submitBtn.disabled = false;
      spinnerEl.style.display = 'none';
    }
  }

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    setLoading(true);

    try {
      const res = await fetch(form.getAttribute('action'), {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(form)
      });

      let data = null;
      try { data = await res.json(); } catch(_) {}

      if (res.ok && data && data.success) {
        showAlert('success', data.message || 'Your message has been sent successfully.');
        form.reset();
      } else {
        const msg = (data && data.message) ? data.message : 'Something went wrong. Please try again.';
        showAlert('danger', msg);
      }
    } catch (err) {
      showAlert('danger', 'Network error. Please check your connection and try again.');
    } finally {
      try { window.turnstile && window.turnstile.reset(); } catch(_) {}
      setLoading(false);
    }
  });
});
</script>




 <?php include 'includes/footer.php';?>
