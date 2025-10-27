<?php include 'includes/header.php'; ?>
<?php include 'includes/menu.php'; ?>

<div id="smooth-wrapper">
  <div id="smooth-content">
    <main id="primary" class="site-main">
      <div class="space-for-header"></div>
      <section class="tj-page-header section-gap-x">
          <div class="container">
            <div class="row">
              <div class="col-lg-12">
                <div class="tj-page-header-content text-center">
                  <h1 class="tj-page-title">Blog Deatils</h1>
                  <div class="tj-page-link">
                    <span><i class="tji-home"></i></span>
                    <span>
                      <a href="<?php echo base_url() ?>">Home</a>
                    </span>
                    <span><i class="tji-arrow-right"></i></span>
                    <span>
                      <span><a href="<?php echo base_url('blogs') ?>">Blogs</a></span>
                    </span>
                    <span><i class="tji-arrow-right"></i></span>
                    <span>
                      <span><?= $blog->title ?></span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

      <!-- start: Breadcrumb Section -->
      <!-- end: Breadcrumb Section -->

      <!-- start: Blog Section -->
      <section class="tj-blog-section section-gap slidebar-stickiy-container">
        <div class="container">
          <div class="row row-gap-5">
            <div class="col-lg-10 offset-lg-1">
              <div class="post-details-wrapper">
                <div class="blog-images wow fadeInUp text-center" data-wow-delay=".1s">
                  <img src="<?= base_url($blog->image) ?>" alt="<?= $blog->title ?>">
                </div>

                <h2 class="title title-anim"><?= $blog->title ?></h2>

                <?php if (!empty($blog->published_at)): ?>
                <div class="blog-category-two wow fadeInUp" data-wow-delay=".3s">
                  <div class="category-item">
                    <div class="cate-icons"><i class="tji-calendar"></i></div>
                    <div class="cate-text">
                      <span class="degination">Date Released</span>
                      <h6 class="text"><?= date('d F, Y', strtotime($blog->published_at)) ?></h6>
                    </div>
                  </div>
                </div>
                <?php endif; ?>

                <div class="blog-text">
                  <?= $blog->content ?>
                </div>

              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- end: Blog Section -->
    </main>

<?php include 'includes/footer.php'; ?>
<style type="text/css">
  ul {
    columns : 1 !important;
  }
</style>