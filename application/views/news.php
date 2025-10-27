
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
                  <h1 class="tj-page-title">Latest News</h1>
                  <div class="tj-page-link">
                    <span><i class="tji-home"></i></span>
                    <span>
                      <a href="<?= base_url('dashboard') ?>">Home</a>
                    </span>
                    <span><i class="tji-arrow-right"></i></span>
                    <span>
                      <span>News</span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Breadcrumb Section -->

        <section style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding:60px 20px;">

          <div style="max-width:600px; text-align:center; background:#141922; border-radius:24px;
              padding:48px 32px; box-shadow:0 20px 80px rgba(0,0,0,0.4); border:1px solid rgba(255,255,255,0.05);">

            <div style="display:inline-block; background:linear-gradient(90deg, #f1c40f, #ffe57f); color:#111;
                font-weight:700; font-size:12px; letter-spacing:0.15em; padding:8px 16px; border-radius:999px;
                text-transform:uppercase; margin-bottom:20px;">
              Techwise
            </div>

            <h1 style="font-size:32px; font-weight:800; margin:0 0 10px;">This page is coming soon 🚧</h1>
            <p style="color:#9fb0bd; font-size:15px; margin:0 0 28px;">We’re still designing this section. Check back shortly!</p>

            <a href="<?= base_url('dashboard') ?>" style="display:inline-block; background:linear-gradient(90deg,#f1c40f,#ffe57f); color:#111;
                font-weight:700; text-decoration:none; padding:12px 24px; border-radius:999px; font-size:14px;">
              ← Back to Home
            </a>

          </div>

        </section>
      </main>
  <?php include 'includes/footer.php';?>
