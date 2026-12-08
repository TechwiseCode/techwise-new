<?php include 'includes/header.php';?>
<?php include 'includes/menu.php';?>

<style>
  .dplc-page .dplc-hero-img { max-width: 220px; margin: 0 auto 10px; }
  .dplc-page .dplc-media {
    border-radius: 12px;
    overflow: hidden;
    background: #f5f7f8;
  }
  .dplc-page .dplc-media img {
    width: 100%;
    height: auto;
    display: block;
  }
  .dplc-page .dplc-step {
    background: var(--tj-color-common-white);
    border-radius: 10px;
    padding: 22px 16px 18px;
    height: 100%;
    text-align: left;
  }
  .dplc-page .dplc-step .number {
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
  .dplc-page .dplc-step .title {
    font-size: 16px;
    line-height: 1.35;
    margin-bottom: 10px;
  }
  .dplc-page .dplc-step .desc {
    margin: 0;
    font-size: 14px;
    line-height: 1.5;
  }
  .dplc-page .dplc-card {
    background: var(--tj-color-common-white);
    border-radius: 10px;
    padding: 22px 18px;
    height: 100%;
  }
  .dplc-page .dplc-card h4 {
    margin-bottom: 14px;
  }
  .dplc-page .dplc-card ul {
    margin-bottom: 0;
  }
  .dplc-page .dplc-scenario {
    background: var(--tj-color-common-white);
    border-radius: 12px;
    overflow: hidden;
    height: 100%;
  }
  .dplc-page .dplc-scenario .dplc-media {
    border-radius: 0;
    aspect-ratio: 4 / 3;
  }
  .dplc-page .dplc-scenario .dplc-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .dplc-page .dplc-scenario .body {
    padding: 18px 18px 20px;
  }
  .dplc-page .dplc-scenario h4 {
    margin-bottom: 8px;
  }
  .dplc-page .dplc-scenario p {
    margin-bottom: 0;
    font-size: 15px;
  }
  .dplc-page .dplc-size-table {
    margin-top: 18px;
  }
  .dplc-page .dplc-cta-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 18px;
  }
  .dplc-page .blog-text { margin-bottom: 40px; }
  .dplc-page .blog-text:last-child { margin-bottom: 10px; }
  @media (max-width: 991px) {
    .dplc-page .dplc-step { text-align: left; }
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
                <h1 class="tj-page-title">DPL-C — Digital Paper Labels</h1>
                <div class="tj-page-link">
                  <span><i class="tji-home"></i></span>
                  <span><a href="<?= base_url() ?>">Home</a></span>
                  <span><i class="tji-arrow-right"></i></span>
                  <span>DPL</span>
                  <span><i class="tji-arrow-right"></i></span>
                  <span><span>Cloud Version</span></span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div>
      </section>

      <section class="tj-blog-section section-gap slidebar-stickiy-container dplc-page">
        <div class="container">
          <div class="row">
            <div class="col-lg-12">
              <div class="post-details-wrapper">

                <div class="blog-images wow fadeInUp text-center" data-wow-delay=".1s">
                  <img class="dplc-hero-img" src="<?php echo base_url() ?>assets/images/ESL/dplc/p1-img2.png" alt="DPL-C Digital Paper Labels">
                </div>

                <h2 class="title title-anim text-center">Smart. Scalable. Centralized.</h2>

                <div class="blog-text">
                  <p class="wow fadeInUp text-center" data-wow-delay=".12s" style="max-width: 820px; margin-left: auto; margin-right: auto;">
                    <strong>DPL-C</strong> is Techwise’s cloud-based Digital Paper Label solution for centralized control across multiple stores.
                    Update pricing, promotions, and product information in real time — without printing or manual label changes.
                  </p>

                  <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".16s" style="margin-top: 10px;">
                    <div class="col-6 col-md-3">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-rocket"></i></div>
                        <div class="cate-text">
                          <h6 class="text">Instant Updates</h6>
                          <span class="degination">All stores, one system</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-6 col-md-3">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-shield-check"></i></div>
                        <div class="cate-text">
                          <h6 class="text">Price Accuracy</h6>
                          <span class="degination">System & shelf in sync</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-6 col-md-3">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-cloud"></i></div>
                        <div class="cate-text">
                          <h6 class="text">Centralized</h6>
                          <span class="degination">Multi-store dashboard</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-6 col-md-3">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-layers"></i></div>
                        <div class="cate-text">
                          <h6 class="text">Scalable</h6>
                          <span class="degination">Store to retail chain</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Why Traditional Paper Falls Short</h3>
                  <div class="row row-gap-4 align-items-center">
                    <div class="col-lg-5 wow fadeInUp" data-wow-delay=".12s">
                      <div class="dplc-media">
                        <img src="<?php echo base_url() ?>assets/images/ESL/dplc/p2-img2.png" alt="Challenges with traditional paper labels">
                      </div>
                    </div>
                    <div class="col-lg-7 wow fadeInUp" data-wow-delay=".14s">
                      <ul>
                        <li><span><i class="tji-check"></i></span>Time-consuming updates across every shelf</li>
                        <li><span><i class="tji-check"></i></span>Mismatched prices between system and display</li>
                        <li><span><i class="tji-check"></i></span>High printing and reprinting costs</li>
                        <li><span><i class="tji-check"></i></span>No centralized multi-store control</li>
                        <li><span><i class="tji-check"></i></span>Hard to launch promotions instantly</li>
                        <li><span><i class="tji-check"></i></span>Staff time lost on manual label changes</li>
                      </ul>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">How DPL-C Works</h3>
                  <div class="dplc-media wow fadeInUp" data-wow-delay=".12s" style="margin-bottom: 22px;">
                    <img src="<?php echo base_url() ?>assets/images/ESL/dplc/p4-img2.png" alt="How DPL-C cloud system works">
                  </div>
                  <div class="row g-3">
                    <div class="col-6 col-lg-3 wow fadeInUp" data-wow-delay=".14s">
                      <div class="dplc-step">
                        <span class="number">01</span>
                        <h6 class="title">Manage Data</h6>
                        <p class="desc">Central product & pricing from head office / ERP.</p>
                      </div>
                    </div>
                    <div class="col-6 col-lg-3 wow fadeInUp" data-wow-delay=".18s">
                      <div class="dplc-step">
                        <span class="number">02</span>
                        <h6 class="title">Push to Cloud</h6>
                        <p class="desc">Updates go to the cloud server for distribution.</p>
                      </div>
                    </div>
                    <div class="col-6 col-lg-3 wow fadeInUp" data-wow-delay=".22s">
                      <div class="dplc-step">
                        <span class="number">03</span>
                        <h6 class="title">Base Station</h6>
                        <p class="desc">In-store gateway transmits over 2.4 GHz wireless.</p>
                      </div>
                    </div>
                    <div class="col-6 col-lg-3 wow fadeInUp" data-wow-delay=".26s">
                      <div class="dplc-step">
                        <span class="number">04</span>
                        <h6 class="title">Instant Refresh</h6>
                        <p class="desc">Labels update across shelves in seconds.</p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Product Configuration</h3>
                  <div class="row g-3">
                    <div class="col-md-4 wow fadeInUp" data-wow-delay=".12s">
                      <div class="dplc-card">
                        <div class="category-item" style="margin-bottom: 12px;">
                          <div class="cate-icons"><i class="tji-activity"></i></div>
                          <div class="cate-text"><h6 class="text">Hardware</h6></div>
                        </div>
                        <ul>
                          <li><span><i class="tji-check"></i></span>Ultra-low power E-Ink display</li>
                          <li><span><i class="tji-check"></i></span>Battery life of 2–5 years</li>
                          <li><span><i class="tji-check"></i></span>Durable, lightweight design</li>
                          <li><span><i class="tji-check"></i></span>Multiple display sizes</li>
                        </ul>
                      </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-delay=".16s">
                      <div class="dplc-card">
                        <div class="category-item" style="margin-bottom: 12px;">
                          <div class="cate-icons"><i class="tji-server"></i></div>
                          <div class="cate-text"><h6 class="text">Network</h6></div>
                        </div>
                        <ul>
                          <li><span><i class="tji-check"></i></span>Base station / gateway</li>
                          <li><span><i class="tji-check"></i></span>Large store area coverage</li>
                          <li><span><i class="tji-check"></i></span>Stable 2.4 GHz communication</li>
                          <li><span><i class="tji-check"></i></span>Bulk updates at scale</li>
                        </ul>
                      </div>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-delay=".2s">
                      <div class="dplc-card">
                        <div class="category-item" style="margin-bottom: 12px;">
                          <div class="cate-icons"><i class="tji-cloud"></i></div>
                          <div class="cate-text"><h6 class="text">Software</h6></div>
                        </div>
                        <ul>
                          <li><span><i class="tji-check"></i></span>Cloud management system</li>
                          <li><span><i class="tji-check"></i></span>Multi-store centralized control</li>
                          <li><span><i class="tji-check"></i></span>Real-time price & content updates</li>
                          <li><span><i class="tji-check"></i></span>ERP / POS API integration</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Wide Range of Display Sizes</h3>
                  <p class="wow fadeInUp" data-wow-delay=".12s">From dense shelving to warehouse zones — pick the size that fits the job.</p>
                  <div class="dplc-media wow fadeInUp" data-wow-delay=".14s">
                    <img src="<?php echo base_url() ?>assets/images/ESL/dplc/p7-img1.png" alt="DPL-C display size lineup">
                  </div>
                  <div class="table-responsive dplc-size-table wow fadeInUp" data-wow-delay=".16s">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>Size</th>
                          <th>Dimensions</th>
                          <th>Best For</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr><td>1.54"</td><td>49.4 × 38 mm</td><td>Ultra-compact · dense shelving</td></tr>
                        <tr><td>2.13"</td><td>74.2 × 36.2 mm</td><td>Most popular · general retail</td></tr>
                        <tr><td>2.66"</td><td>85.75 × 43 mm</td><td>Better readability · more details</td></tr>
                        <tr><td>2.90"</td><td>92.95 × 43.65 mm</td><td>Pricing + QR · promotions</td></tr>
                        <tr><td>4.20"</td><td>99.77 × 90.37 mm</td><td>Large format · highlight products</td></tr>
                        <tr><td>7.50"</td><td>179.28 × 124.78 mm</td><td>Warehouses & bulk zones</td></tr>
                      </tbody>
                    </table>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Why Choose DPL-C</h3>
                  <div class="row row-gap-4">
                    <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay=".12s">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-rocket"></i></div>
                        <div class="cate-text">
                          <h6 class="text">Instant Updates</h6>
                          <span class="degination">Thousands of labels in seconds</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay=".14s">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-shield-check"></i></div>
                        <div class="cate-text">
                          <h6 class="text">100% Price Accuracy</h6>
                          <span class="degination">System and shelf stay aligned</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay=".16s">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-wallet"></i></div>
                        <div class="cate-text">
                          <h6 class="text">Cost Savings</h6>
                          <span class="degination">No printing, less labor</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay=".18s">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-cloud"></i></div>
                        <div class="cate-text">
                          <h6 class="text">Centralized Control</h6>
                          <span class="degination">All stores, one dashboard</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay=".2s">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-graph"></i></div>
                        <div class="cate-text">
                          <h6 class="text">Scalable Solution</h6>
                          <span class="degination">Single store to retail chains</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6 col-lg-4 wow fadeInUp" data-wow-delay=".22s">
                      <div class="category-item">
                        <div class="cate-icons"><i class="tji-innovative"></i></div>
                        <div class="cate-text">
                          <h6 class="text">Eco-Friendly</h6>
                          <span class="degination">Paperless & lower waste</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Centralized Management Dashboard</h3>
                  <div class="row row-gap-4 align-items-center">
                    <div class="col-lg-7 wow fadeInUp" data-wow-delay=".12s">
                      <div class="dplc-media">
                        <img src="<?php echo base_url() ?>assets/images/ESL/dplc/p9-img1.png" alt="DPL-C device management dashboard">
                      </div>
                    </div>
                    <div class="col-lg-5 wow fadeInUp" data-wow-delay=".14s">
                      <ul>
                        <li><span><i class="tji-check"></i></span>Monitor devices in real time</li>
                        <li><span><i class="tji-check"></i></span>Update pricing & templates instantly</li>
                        <li><span><i class="tji-check"></i></span>Track battery and connectivity</li>
                        <li><span><i class="tji-check"></i></span>Manage multiple stores in one place</li>
                        <li><span><i class="tji-check"></i></span>Deploy with ready-made templates</li>
                      </ul>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Flexible System Connectivity</h3>
                  <div class="row row-gap-4 align-items-center">
                    <div class="col-lg-5 wow fadeInUp" data-wow-delay=".12s">
                      <ul>
                        <li><span><i class="tji-check"></i></span>Bulk upload product & pricing data</li>
                        <li><span><i class="tji-check"></i></span>Update thousands of labels in a few clicks</li>
                        <li><span><i class="tji-check"></i></span>Keep pricing consistent across locations</li>
                        <li><span><i class="tji-check"></i></span>Ready for advanced ERP / POS integration</li>
                      </ul>
                    </div>
                    <div class="col-lg-7 wow fadeInUp" data-wow-delay=".14s">
                      <div class="dplc-media">
                        <img src="<?php echo base_url() ?>assets/images/ESL/dplc/p10-img1.png" alt="Bulk updates and system connectivity">
                      </div>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Application Scenarios</h3>
                  <div class="row g-3">
                    <div class="col-md-6 col-xl-4 wow fadeInUp" data-wow-delay=".12s">
                      <div class="dplc-scenario">
                        <div class="dplc-media">
                          <img src="<?php echo base_url() ?>assets/images/ESL/dplc/p11-img2.png" alt="Local stores">
                        </div>
                        <div class="body">
                          <h4>Local Stores</h4>
                          <p>Kirana shops, bakeries, and small retail — update prices from one dashboard with no reprinting.</p>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 col-xl-4 wow fadeInUp" data-wow-delay=".14s">
                      <div class="dplc-scenario">
                        <div class="dplc-media">
                          <img src="<?php echo base_url() ?>assets/images/ESL/dplc/p11-img3.png" alt="Premium outlets">
                        </div>
                        <div class="body">
                          <h4>Premium Outlets</h4>
                          <p>Fashion and lifestyle stores get a sleek label look that matches premium interiors.</p>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 col-xl-4 wow fadeInUp" data-wow-delay=".16s">
                      <div class="dplc-scenario">
                        <div class="dplc-media">
                          <img src="<?php echo base_url() ?>assets/images/ESL/dplc/p12-img2.png" alt="Exhibitions">
                        </div>
                        <div class="body">
                          <h4>Exhibitions</h4>
                          <p>Quick setup with on-the-go updates — displays also available on rental for events.</p>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 col-xl-4 wow fadeInUp" data-wow-delay=".18s">
                      <div class="dplc-scenario">
                        <div class="dplc-media">
                          <img src="<?php echo base_url() ?>assets/images/ESL/dplc/p13-img2.png" alt="Hospitals">
                        </div>
                        <div class="body">
                          <h4>Hospitals</h4>
                          <p>Hygienic labeling for beds, wards, equipment, and pharmacy shelves with instant updates.</p>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 col-xl-4 wow fadeInUp" data-wow-delay=".2s">
                      <div class="dplc-scenario">
                        <div class="dplc-media">
                          <img src="<?php echo base_url() ?>assets/images/ESL/dplc/p13-img3.png" alt="Warehouses">
                        </div>
                        <div class="body">
                          <h4>Warehouses & Industry</h4>
                          <p>Centralized stock, logistics, and safety labels for smoother facility operations.</p>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 col-xl-4 wow fadeInUp" data-wow-delay=".22s">
                      <div class="dplc-scenario">
                        <div class="dplc-media">
                          <img src="<?php echo base_url() ?>assets/images/ESL/dplc/p3-img2.png" alt="Cloud retail shelves">
                        </div>
                        <div class="body">
                          <h4>Multi-Store Retail</h4>
                          <p>Keep every location synced from one cloud system as your business grows.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Accessories & Add-Ons</h3>
                  <p class="wow fadeInUp" data-wow-delay=".12s">
                    Mounting brackets, stands, clips, holders, rails, and magnetic docks for shelves, counters, and walls.
                  </p>
                  <div class="dplc-media wow fadeInUp" data-wow-delay=".14s">
                    <img src="<?php echo base_url() ?>assets/images/ESL/dplc/p14-img1.png" alt="DPL-C accessories and mounts">
                  </div>
                </div>

                <div class="blog-text">
                  <h3 class="wow fadeInUp" data-wow-delay=".1s">Ready to Get Started?</h3>
                  <p class="wow fadeInUp" data-wow-delay=".12s">
                    We’re available to help you transform shelves with smarter, eco-friendly display technology.
                  </p>
                  <ul class="wow fadeInUp" data-wow-delay=".14s">
                    <li><span><i class="tji-check"></i></span>Email: <a href="mailto:dpl@techwise.co.in">dpl@techwise.co.in</a></li>
                    <li><span><i class="tji-check"></i></span>Phone: <a href="tel:+917016025639">+91 70160 25639</a> / <a href="tel:+919429942743">+91 94299 42743</a></li>
                  </ul>
                  <div class="dplc-cta-actions wow fadeInUp" data-wow-delay=".16s">
                    <a class="tj-primary-btn" href="<?= base_url('contactus') ?>">
                      <span class="btn-text"><span>Contact Us</span></span>
                      <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                    </a>
                    <a class="tj-primary-btn" href="<?php echo base_url() ?>assets/brochures/Techwise-DPL-C.pdf" download="Techwise-DPL-C-Brochure">
                      <span class="btn-text"><span>Download Brochure</span></span>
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
