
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
                  <h1 class="tj-page-title">PHP Development</h1>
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
                      <span>PHP Development</span>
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


                  <!-- Hero -->
                  <div class="blog-images wow fadeInUp text-center" data-wow-delay=".1s">
                    <img src="<?php echo base_url() ?>assets/images/service/php.png" alt="Angular Development - modern scalable web app UI" style="width: 50%;">
                  </div>

                  <!-- Title first (different layout from Angular) -->
                  <h2 class="title title-anim">PHP Development Services</h2>

                  <!-- Meta -->
                  <div class="blog-category-two wow fadeInUp" data-wow-delay=".1s">
                    <div class="category-item">
                      <div class="cate-icons"><i class="tji-tag"></i></div>
                      <div class="cate-text">
                        <span class="degination">Category</span>
                        <h6 class="text">Web Development</h6>
                      </div>
                    </div>
                  </div>
                  <div class="blog-text" style="margin-bottom: 25px;">
                    <!-- Intro paragraph -->
                    <p class="wow fadeInUp" data-wow-delay=".2s">
                      Build reliable, secure, and scalable backends with <strong>PHP</strong>. From custom web applications and
                      APIs to high‑traffic e‑commerce and CMS platforms, Techwise engineers ship production‑ready systems that are
                      easy to extend and simple to maintain.
                    </p>

                    <!-- Compact highlight row (visual variety, no bullets) -->
                    <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".28s">
                      <div class="col-md-4">
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-code"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Clean Architecture</h6>
                            <span class="degination">SOLID, layers, service patterns</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-database"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Data & Caching</h6>
                            <span class="degination">MySQL, Redis, queues</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-cloud"></i></div>
                          <div class="cate-text">
                            <h6 class="text">DevOps Ready</h6>
                            <span class="degination">Docker, CI/CD, observability</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="blog-text" style="margin-bottom: 25px;">

                    <!-- Short checklist (keep some bullets) -->
                    <h3 class="wow fadeInUp" data-wow-delay=".35s">Where PHP Shines</h3>
                    <ul class="wow fadeInUp" data-wow-delay=".35s">
                      <li><span><i class="tji-check"></i></span>Custom business portals & CRM/ERP modules</li>
                      <li><span><i class="tji-check"></i></span>Headless & traditional CMS (WordPress, Craft, bespoke)</li>
                      <li><span><i class="tji-check"></i></span>E‑commerce (WooCommerce, custom carts, payment gateways)</li>
                      <li><span><i class="tji-check"></i></span>REST/GraphQL APIs for web & mobile apps</li>
                    </ul>

                    <!-- Narrative section (no bullets here) -->
                    <h3 class="wow fadeInUp" data-wow-delay=".42s">What We Build</h3>
                    <p class="wow fadeInUp" data-wow-delay=".42s">
                      We design PHP applications that balance speed with sustainability. Our teams structure domains, services,
                      and repositories for clarity; automate testing and deployments; and add observability from day one.
                      Whether you’re modernizing a legacy system or launching a greenfield platform, we deliver stable, secure
                      foundations that scale as your product grows.
                    </p>

                    <!-- Two-column “capabilities vs. platforms” (variety using category-item rows) -->
                    <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".48s">
                      <div class="col-md-6">
                        <h4 class="mb-3">Core Capabilities</h4>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-shield-check"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Security & Auth</h6>
                            <span class="degination">OAuth2, JWT, RBAC, audits, rate limiting</span>
                          </div>
                        </div>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-rocket"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Performance</h6>
                            <span class="degination">OPcache, Redis, horizontal scaling</span>
                          </div>
                        </div>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-activity"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Resilience</h6>
                            <span class="degination">Queues, retries, graceful fallbacks</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <h4 class="mb-3">Frameworks & Tools</h4>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-layers"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Frameworks</h6>
                            <span class="degination">Laravel, Symfony, CodeIgniter</span>
                          </div>
                        </div>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-puzzle"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Data & Search</h6>
                            <span class="degination">MySQL/MariaDB, PostgreSQL, Elastic</span>
                          </div>
                        </div>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-terminal"></i></div>
                          <div class="cate-text">
                            <h6 class="text">DevOps</h6>
                            <span class="degination">Docker, NGINX, GitHub Actions</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="blog-text" style="margin-bottom: 25px;">
                    <!-- Numbered “how we work” (different from Angular’s list sizes) -->
                    <h3 class="wow fadeInUp" data-wow-delay=".55s">How We Deliver</h3>
                    <ol class="wow fadeInUp" data-wow-delay=".55s">
                      <li><strong>Discovery & Audit:</strong> map goals, assess current stack, define scope</li>
                      <li><strong>Architecture & Data:</strong> domain model, DB schema, integration plan</li>
                      <li><strong>Implementation:</strong> service layers, APIs, background jobs, caching</li>
                      <li><strong>Quality & Security:</strong> tests, code review, security hardening</li>
                      <li><strong>Deploy & Observe:</strong> CI/CD, logs/metrics, performance budgets</li>
                    </ol>
                  </div>

                  <div class="blog-text" style="margin-bottom: 25px;">
                    <!-- Short FAQ (2) -->
                    <h3 class="wow fadeInUp" data-wow-delay=".62s">FAQs</h3>
                    <p class="wow fadeInUp" data-wow-delay=".62s">
                      <strong>Can you modernize our legacy PHP app?</strong><br>
                      Yes. We incrementally refactor into a layered architecture, add tests, and introduce CI/CD without
                      disrupting operations.
                    </p>
                    <p class="wow fadeInUp" data-wow-delay=".64s">
                      <strong>Do you support headless builds?</strong><br>
                      Absolutely—Laravel/Symfony APIs powering React, Angular, or mobile apps, with secure auth and versioned endpoints.
                    </p>

                    <!-- Quote near the end (varied placement) -->
                    <blockquote class="wow fadeInUp" data-wow-delay=".68s">
                      <p>Stable backends, fast APIs, and clean interfaces—built to evolve with your business.</p>
                      <cite>Techwise Backend Team</cite>
                    </blockquote>

                    <!-- CTA -->
                    <h3 class="wow fadeInUp" data-wow-delay=".72s">Let’s Build Your PHP Backend</h3>
                    <p class="wow fadeInUp" data-wow-delay=".72s">
                      Share your requirements and we’ll propose a pragmatic plan—timeline, milestones, and a clear technical approach.
                    </p>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

      </main>
  <?php include 'includes/footer.php';?>
