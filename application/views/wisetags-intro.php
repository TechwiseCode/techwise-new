<?php include 'includes/header.php';?>
<?php include 'includes/menu.php';?>

<style>
  .wt-page .wt-hero-img {
    max-width: 120px;
    width: 100%;
    height: auto;
    margin: 0 auto 16px;
    display: block;
  }
  .wt-page .wt-media {
    border-radius: 12px;
    overflow: hidden;
    background: #f5f7f8;
  }
  .wt-page .wt-media img {
    width: 100%;
    height: auto;
    display: block;
  }
  .wt-page .wt-step {
    background: var(--tj-color-common-white);
    border-radius: 10px;
    padding: 22px 16px 18px;
    height: 100%;
    text-align: left;
  }
  .wt-page .wt-step .number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    font-size: 14px;
    font-family: var(--tj-ff-heading);
    font-weight: var(--tj-fw-sbold);
    color: var(--tj-color-common-white);
    background: var(--tj-color-theme-primary);
    border-radius: 50%;
    margin-bottom: 14px;
  }
  .wt-page .wt-step .title {
    font-size: 16px;
    line-height: 1.35;
    margin-bottom: 10px;
  }
  .wt-page .wt-step .desc {
    margin: 0;
    font-size: 14px;
    line-height: 1.5;
  }
  .wt-page .wt-card {
    background: var(--tj-color-common-white);
    border-radius: 10px;
    padding: 22px 18px;
    height: 100%;
  }
  .wt-page .wt-card h4 {
    margin-bottom: 14px;
  }
  .wt-page .wt-card ul {
    margin-bottom: 0;
  }
  .wt-page .wt-scenario {
    background: var(--tj-color-common-white);
    border-radius: 12px;
    overflow: hidden;
    height: 100%;
  }
  .wt-page .wt-scenario .body {
    padding: 18px 18px 20px;
  }
  .wt-page .wt-scenario h4 {
    margin-bottom: 8px;
  }
  .wt-page .wt-scenario p {
    margin-bottom: 0;
    font-size: 15px;
  }
  .wt-page .wt-scenario .icon-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 120px;
    background: linear-gradient(145deg, #0b1f33 0%, #12324a 55%, #0f6f8f 130%);
    color: #fff;
    font-size: 42px;
  }
  .wt-page .wt-cta-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 18px;
  }
  .wt-page .blog-text { margin-bottom: 40px; }
  .wt-page .blog-text:last-child { margin-bottom: 10px; }
  .wt-page .wt-lead {
    max-width: 820px;
    margin-left: auto;
    margin-right: auto;
  }
</style>

<div id="smooth-wrapper">
  <div id="smooth-content">
    <main id="primary" class="site-main">
      <div class="space-for-header"></div>

      <section class="tj-page-header section-gap-x" data-bg-image="assets/images/bg/pheader-bg.webp">
        <div class="container">
          <div class="row">
            <div class="col-lg-12">
              <div class="tj-page-header-content text-center">
                <h1 class="tj-page-title">WiseTags — NFC Store Platform</h1>
                <div class="tj-page-link">
                  <span><i class="tji-home"></i></span>
                  <span><a href="<?= base_url() ?>">Home</a></span>
                  <span><i class="tji-arrow-right"></i></span>
                  <span><span>WiseTags</span></span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div>
      </section>

      <section class="tj-blog-section section-gap slidebar-stickiy-container wt-page">
        <div class="container">
          <div class="row">
            <div class="col-lg-12">
              <div class="post-details-wrapper">

                <div class="blog-images wow fadeInUp text-center" data-wow-delay=".1s">
                  <img class="wt-hero-img" src="<?php echo base_url() ?>assets/images/products/wisetags-mark.png" alt="WiseTags">
                </div>

                <h2 class="title title-anim text-center">Tap. Browse. Engage.</h2>

                <div class="blog-text">
                  <p class="wow fadeInUp text-center wt-lead" data-wow-delay=".12s">
                    <strong>WiseTags</strong> is Techwise’s NFC-powered store platform. Shoppers hold their phone to a sticker and the product opens instantly—
                    no app install required. Store teams manage catalogs, wishlists, and product tags from one clean dashboard.
                  </p>

                  <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".16s" style="margin-top: 10px;">
                    <div class="col-6 col-md-3">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-rocket"></i></div>
                        <div class="cate-text">
                          <h6 class="text">NFC Tap Access</h6>
                          <span class="degination">Instant product pages</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-6 col-md-3">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-user"></i></div>
                        <div class="cate-text">
                          <h6 class="text">Shopper Wishlists</h6>
                          <span class="degination">Save &amp; revisit items</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-6 col-md-3">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-layer"></i></div>
                        <div class="cate-text">
                          <h6 class="text">Live Catalog</h6>
                          <span class="degination">Update products anytime</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-6 col-md-3">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-support"></i></div>
                        <div class="cate-text">
                          <h6 class="text">Simple Dashboard</h6>
                          <span class="degination">Built for store teams</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">How WiseTags Works</h3>
                  <p class="wow fadeInUp" data-wow-delay=".12s">
                    A simple loop for the floor — and a full control panel for the desk.
                  </p>
                  <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".14s">
                    <div class="col-md-6 col-lg-3">
                      <div class="wt-step">
                        <span class="number">01</span>
                        <h4 class="title">Place NFC tags</h4>
                        <p class="desc">Stick tags on products, shelves, or display stands. Each tag opens a unique product link.</p>
                      </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                      <div class="wt-step">
                        <span class="number">02</span>
                        <h4 class="title">Shopper taps phone</h4>
                        <p class="desc">Phone recognizes the tag and opens the product page with photo, price, and details.</p>
                      </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                      <div class="wt-step">
                        <span class="number">03</span>
                        <h4 class="title">Save to wishlist</h4>
                        <p class="desc">Visitors save what they like and return later — useful for exhibitions and showrooms.</p>
                      </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                      <div class="wt-step">
                        <span class="number">04</span>
                        <h4 class="title">Team manages live</h4>
                        <p class="desc">Admins update products, categories, and store settings from the WiseTags dashboard.</p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Built for Every Role</h3>
                  <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".12s">
                    <div class="col-md-6">
                      <div class="wt-card">
                        <h4>Shoppers</h4>
                        <ul>
                          <li><span><i class="tji-check"></i></span>Tap to open product details instantly</li>
                          <li><span><i class="tji-check"></i></span>Browse photos, price, and specs</li>
                          <li><span><i class="tji-check"></i></span>Build a personal wishlist</li>
                          <li><span><i class="tji-check"></i></span>Works on modern NFC phones — no app install</li>
                        </ul>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="wt-card">
                        <h4>Store Teams</h4>
                        <ul>
                          <li><span><i class="tji-check"></i></span>Manage products and categories</li>
                          <li><span><i class="tji-check"></i></span>Link NFC tags to catalog items</li>
                          <li><span><i class="tji-check"></i></span>Track interest via wishlists</li>
                          <li><span><i class="tji-check"></i></span>Update store settings from one dashboard</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Where WiseTags Fits</h3>
                  <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".12s">
                    <div class="col-md-4">
                      <div class="wt-scenario">
                        <div class="icon-wrap"><i class="tji-layer"></i></div>
                        <div class="body">
                          <h4>Retail floors</h4>
                          <p>Let customers explore products on their own phone while staff focus on high-intent conversations.</p>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="wt-scenario">
                        <div class="icon-wrap"><i class="tji-rocket"></i></div>
                        <div class="body">
                          <h4>Exhibitions &amp; stalls</h4>
                          <p>Visitors tap, save favorites, and leave with a shortlist — even when footfall is high.</p>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="wt-scenario">
                        <div class="icon-wrap"><i class="tji-support"></i></div>
                        <div class="body">
                          <h4>Showrooms &amp; galleries</h4>
                          <p>Quiet browsing with rich product detail, without printing new cards every time stock changes.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Platform Highlights</h3>
                  <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".12s">
                    <div class="col-md-6">
                      <div class="wt-card">
                        <h4>Catalog &amp; engagement</h4>
                        <ul>
                          <li><span><i class="tji-check"></i></span>Product catalog with categories and images</li>
                          <li><span><i class="tji-check"></i></span>Token-based NFC product URLs</li>
                          <li><span><i class="tji-check"></i></span>Customer wishlists for each store</li>
                          <li><span><i class="tji-check"></i></span>Mobile-friendly buyer experience</li>
                        </ul>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="wt-card">
                        <h4>Store operations</h4>
                        <ul>
                          <li><span><i class="tji-check"></i></span>Secure desk login for store teams</li>
                          <li><span><i class="tji-check"></i></span>Easy product and category updates</li>
                          <li><span><i class="tji-check"></i></span>NFC tag linking from the dashboard</li>
                          <li><span><i class="tji-check"></i></span>Setup and support handled by Techwise</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <div class="wt-media wow fadeInUp" data-wow-delay=".1s">
                    <img src="<?php echo base_url() ?>assets/images/products/wisetags.png" alt="WiseTags NFC store platform">
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Why Choose WiseTags</h3>
                  <ul class="wow fadeInUp" data-wow-delay=".12s">
                    <li><span><i class="tji-check"></i></span>No shopper app download — tap and go</li>
                    <li><span><i class="tji-check"></i></span>Faster engagement on the floor and at events</li>
                    <li><span><i class="tji-check"></i></span>Simple dashboard for day-to-day store work</li>
                    <li><span><i class="tji-check"></i></span>Designed and built in-house by Techwise</li>
                  </ul>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Ready to Get Started?</h3>
                  <p class="wow fadeInUp" data-wow-delay=".12s">
                    Bring NFC product browsing and an easy store dashboard to your retail or exhibition setup.
                  </p>
                  <ul class="wow fadeInUp" data-wow-delay=".14s">
                    <li><span><i class="tji-check"></i></span>Email: <a href="mailto:info@techwise.co.in">info@techwise.co.in</a></li>
                    <li><span><i class="tji-check"></i></span>Phone: <a href="tel:+917016025639">+91 70160 25639</a></li>
                  </ul>
                  <div class="wt-cta-actions wow fadeInUp" data-wow-delay=".16s">
                    <a class="tj-primary-btn" href="<?= base_url('contactus') ?>">
                      <span class="btn-text"><span>Contact Us</span></span>
                      <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                    </a>
                    <a class="tj-primary-btn" href="<?= base_url() ?>">
                      <span class="btn-text"><span>Back to Home</span></span>
                      <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                    </a>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php include 'includes/footer.php';?>
