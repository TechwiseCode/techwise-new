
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
                  <h1 class="tj-page-title">React Development</h1>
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
                      <span>React Development</span>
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
            <img src="<?php echo base_url() ?>assets/images/service/react.png" alt="React JS Development - modern interactive web apps" style="width: 50%;">
          </div>

          <!-- Title -->
          <h2 class="title title-anim">React JS Development Services</h2>

          <!-- Category -->
          <div class="blog-category-two wow fadeInUp" data-wow-delay=".05s">
            <div class="category-item">
              <div class="cate-icons"><i class="tji-tag"></i></div>
              <div class="cate-text">
                <span class="degination">Category</span>
                <h6 class="text">Web Development</h6>
              </div>
            </div>
          </div>

          <!-- Content -->
          <div class="blog-text" style="margin-bottom: 25px;">

            <!-- Intro paragraph -->
            <p class="wow fadeInUp" data-wow-delay=".1s">
              Build lightning-fast, interactive, and user-friendly interfaces with <strong>React JS</strong>. At Techwise, we craft 
              reusable components, optimize rendering performance, and integrate seamlessly with APIs to deliver applications 
              that feel smooth and responsive across all devices.
            </p>

            <!-- Three highlights row -->
            <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".15s">
              <div class="col-md-4">
                <div class="category-item">
                  <div class="cate-icons"><i class="tji-zap"></i></div>
                  <div class="cate-text">
                    <h6 class="text">High Performance</h6>
                    <span class="degination">Virtual DOM & optimized renders</span>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="category-item">
                  <div class="cate-icons"><i class="tji-refresh"></i></div>
                  <div class="cate-text">
                    <h6 class="text">Reusable Components</h6>
                    <span class="degination">Maintainable & scalable UI code</span>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="category-item">
                  <div class="cate-icons"><i class="tji-link"></i></div>
                  <div class="cate-text">
                    <h6 class="text">API-Ready</h6>
                    <span class="degination">REST & GraphQL integrations</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="blog-text" style="margin-bottom: 25px;">
            <!-- Short checklist -->
            <h3 class="wow fadeInUp" data-wow-delay=".22s">Ideal Use Cases</h3>
            <ul class="wow fadeInUp" data-wow-delay=".22s">
              <li><span><i class="tji-check"></i></span>Single Page Applications (SPAs)</li>
              <li><span><i class="tji-check"></i></span>Progressive Web Apps (PWAs)</li>
              <li><span><i class="tji-check"></i></span>Real-time dashboards & admin panels</li>
              <li><span><i class="tji-check"></i></span>Cross-platform apps with React Native</li>
            </ul>

            <!-- Narrative section -->
            <h3 class="wow fadeInUp" data-wow-delay=".28s">Our React Approach</h3>
            <p class="wow fadeInUp" data-wow-delay=".28s">
              We design modular architectures with clear state management (Redux, Zustand, or Context API), apply code-splitting 
              for faster loads, and integrate testing tools to ensure stability. Our focus is creating an experience that not 
              only looks great but also performs flawlessly.
            </p>

            <!-- Numbered process -->
            <h3 class="wow fadeInUp" data-wow-delay=".34s">Process We Follow</h3>
            <ol class="wow fadeInUp" data-wow-delay=".34s">
              <li><strong>Discovery:</strong> Goals, audience, and technical scope</li>
              <li><strong>Design:</strong> Component library & style system</li>
              <li><strong>Development:</strong> Component-driven builds with API integration</li>
              <li><strong>Optimization:</strong> Lazy loading, memoization, bundle analysis</li>
              <li><strong>Delivery:</strong> Deployment, monitoring, handover</li>
            </ol>
          </div>

          <div class="blog-text" style="margin-bottom: 25px;">
            <!-- Closing CTA -->
            <h3 class="wow fadeInUp" data-wow-delay=".4s">Ready to Launch with React?</h3>
            <p class="wow fadeInUp" data-wow-delay=".4s">
              Whether it's a new app or modernizing an existing one, we bring the expertise to make it fast, scalable, and 
              delightful to use.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

      </main>
  <?php include 'includes/footer.php';?>
