
<?php include 'includes/header.php';?>

<?php include 'includes/menu.php';?>

  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main id="primary" class="site-main">
        <div class="space-for-header"></div>
        <!-- start: Breadcrumb Section -->
        <section class="tj-page-header section-gap-x" data-bg-image="assets/images/bg/pheader-bg.webp">
          <div class="container">
            <div class="row">
              <div class="col-lg-12">
                <div class="tj-page-header-content text-center">
                  <h1 class="tj-page-title">Flutter Development</h1>
                  <div class="tj-page-link">
                    <span><i class="tji-home"></i></span>
                    <span>
                      <a href="<?= base_url('dashboard') ?>">Home</a>
                    </span>
                    <span><i class="tji-arrow-right"></i></span>
                    <span>
                      <span>Services</span>
                    </span>
                    <span><i class="tji-arrow-right"></i></span>
                    <span>
                      <span>Flutter Development</span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Breadcrumb Section -->


        <section class="tj-blog-section section-gap slidebar-stickiy-container">
          <div class="container">
            <div class="row row-gap-5">
              <div class="col-lg-10 offset-lg-1">
                <div class="post-details-wrapper">

                  <!-- Hero (fixed layout) -->
                  <div class="blog-images wow fadeInUp text-center" data-wow-delay=".1s">
                    <img src="<?php echo base_url() ?>assets/images/service/flutter.webp" alt="Flutter App Development - single codebase for Android, iOS, and web" style="width: 50%;">
                  </div>

                  <!-- Title (fixed layout) -->
                  <h2 class="title title-anim">Flutter App Development Services</h2>

                  <!-- Category (fixed layout) -->
                  <div class="blog-category-two wow fadeInUp" data-wow-delay=".05s">
                    <div class="category-item">
                      <div class="cate-icons"><i class="tji-tag"></i></div>
                      <div class="cate-text">
                        <span class="degination">Category</span>
                        <h6 class="text">Mobile Development</h6>
                      </div>
                    </div>
                  </div>

                  <!-- Body (varied layout) -->
                  <div class="blog-text" style="margin-bottom: 25px">

                    <!-- Lead paragraph -->
                    <p class="wow fadeInUp" data-wow-delay=".12s">
                      Build beautiful, high‑performance apps for <strong>Android</strong>, <strong>iOS</strong>, and the <strong>web</strong> from a single codebase. 
                      With Flutter’s expressive UI and native‑compiled speed, we ship polished products faster—without compromising quality.
                    </p>

                    <!-- Highlight band (3 tiles, different icons/labels) -->
                    <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".16s">
                      <div class="col-md-4">
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-layout"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Pixel‑Perfect UI</h6>
                            <span class="degination">Custom widgets, smooth motion</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-zap"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Native Performance</h6>
                            <span class="degination">Skia rendering, 60/120 FPS</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-rocket"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Faster Delivery</h6>
                            <span class="degination">One codebase, multi‑platform</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="blog-text" style="margin-bottom: 25px;">
                    <!-- Short checklist (kept some bullets) -->
                    <h3 class="wow fadeInUp" data-wow-delay=".22s">Best for</h3>
                    <ul class="wow fadeInUp" data-wow-delay=".22s">
                      <li><span><i class="tji-check"></i></span>MVPs needing rapid multi‑platform launch</li>
                      <li><span><i class="tji-check"></i></span>Consumer apps with rich UI and animations</li>
                      <li><span><i class="tji-check"></i></span>Business apps with forms, workflows, offline</li>
                      <li><span><i class="tji-check"></i></span>Apps sharing UI and logic across mobile & web</li>
                    </ul>

                    <!-- Narrative capability -->
                    <h3 class="wow fadeInUp" data-wow-delay=".28s">What We Deliver</h3>
                    <p class="wow fadeInUp" data-wow-delay=".28s">
                      We design system‑driven Flutter apps with a modular architecture, strong state management, and robust testing. 
                      Our builds integrate secure authentication, analytics, payments, and push notifications, while CI/CD pipelines 
                      automate quality checks and releases for App Store, Play Store, and web.
                    </p>

                    <!-- Two-column: Capabilities vs. Stack -->
                    <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".34s">
                      <div class="col-md-6">
                        <h4 class="mb-3">Core Capabilities</h4>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-link"></i></div>
                          <div class="cate-text">
                            <h6 class="text">APIs & Data</h6>
                            <span class="degination">REST/GraphQL, offline sync, caching</span>
                          </div>
                        </div>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-bell"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Engagement</h6>
                            <span class="degination">Push, deep links, in‑app messages</span>
                          </div>
                        </div>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-shield-check"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Security</h6>
                            <span class="degination">OAuth2, biometrics, secure storage</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <h4 class="mb-3">Tech Stack</h4>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-layers"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Core</h6>
                            <span class="degination">Dart, Flutter, Navigator 2.0</span>
                          </div>
                        </div>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-activity"></i></div>
                          <div class="cate-text">
                            <h6 class="text">State</h6>
                            <span class="degination">Bloc/Riverpod/Provider</span>
                          </div>
                        </div>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-terminal"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Quality & DevOps</h6>
                            <span class="degination">Widget tests, Firebase, GitHub Actions</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="blog-text" style="margin-bottom: 25px;">
                    <!-- Numbered process (concise) -->
                    <h3 class="wow fadeInUp" data-wow-delay=".4s">Our Process</h3>
                    <ol class="wow fadeInUp" data-wow-delay=".4s">
                      <li><strong>Scope & UX:</strong> user flows, design system, widget plan</li>
                      <li><strong>Architecture:</strong> state strategy, navigation, services</li>
                      <li><strong>Build:</strong> feature sprints with weekly demos</li>
                      <li><strong>Quality:</strong> device matrix, performance passes</li>
                      <li><strong>Release:</strong> store assets, review prep, monitoring</li>
                    </ol>
                  </div>

                  <div class="blog-text" style="margin-bottom: 25px;">
                    <!-- Tiny FAQ -->
                    <h3 class="wow fadeInUp" data-wow-delay=".46s">FAQs</h3>
                    <p class="wow fadeInUp" data-wow-delay=".46s">
                      <strong>Is Flutter good for web too?</strong><br>
                      Yes—for dashboards, internal tools, and content‑centric apps. We’ll advise when native web frameworks are a better fit.
                    </p>
                    <p class="wow fadeInUp" data-wow-delay=".48s">
                      <strong>Can we integrate native modules?</strong><br>
                      Absolutely. We add platform channels for features like camera, payments, and biometrics as needed.
                    </p>

                    <!-- CTA -->
                    <h3 class="wow fadeInUp" data-wow-delay=".54s">One Codebase. Many Platforms.</h3>
                    <p class="wow fadeInUp" data-wow-delay=".54s">
                      Tell us your goals and we’ll plan a Flutter build that looks great, performs fast, and ships on time.
                    </p>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>


        
      </main>
  <?php include 'includes/footer.php';?>
