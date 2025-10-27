<!doctype html>
<html class="no-js" lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- ✅ SEO Meta Tags -->
  <title>Blogs & Insights | Techwise IT Services</title>
  <meta name="description" content="Explore insights, trends, and expert tips in software, design, AI, cloud, and business strategy from the Techwise team.">
  <meta name="keywords" content="Techwise blog, software insights, AI trends, cloud computing, SEO, digital transformation, development tips">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://yourdomain.com/blogs">

  <!-- ✅ Open Graph Tags for Social Sharing -->
  <meta property="og:title" content="Blogs & Insights | Techwise IT Services">
  <meta property="og:description" content="Explore insights, trends, and expert tips in software, design, AI, cloud, and business strategy from the Techwise team.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://yourdomain.com/blogs">
  <meta property="og:image" content="https://yourdomain.com/assets/images/og/blogs-og-image.jpg">

  <!-- ✅ Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Blogs & Insights | Techwise IT Services">
  <meta name="twitter:description" content="Explore insights, trends, and expert tips in software, design, AI, cloud, and business strategy from the Techwise team.">
  <!-- Site Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="assets/images/fav.png">

  <!-- CSS Files -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/font-awesome-pro.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/bexon-icons.css">
  <link rel="stylesheet" href="assets/css/nice-select.css">
  <link rel="stylesheet" href="assets/css/swiper.min.css">
  <link rel="stylesheet" href="assets/css/venobox.min.css">
  <link rel="stylesheet" href="assets/css/odometer-theme-default.css">
  <link rel="stylesheet" href="assets/css/meanmenu.css">
  <link rel="stylesheet" href="assets/css/main.css">
</head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-MFST7G4J0S"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-MFST7G4J0S');
</script>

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
                  <h1 class="tj-page-title">Blogs</h1>
                  <div class="tj-page-link">
                    <span><i class="tji-home"></i></span>
                    <span>
                      <a href="<?php echo base_url() ?>">Home</a>
                    </span>
                    <span><i class="tji-arrow-right"></i></span>
                    <span>
                      <span>Blogs</span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Breadcrumb Section -->

        <!-- start: Blog Section -->
        <section class="tj-blog-section section-gap slidebar-stickiy-container">
          <div class="container">
            <div class="row row-gap-5">

              <?php if (!empty($blogs)): ?>
              <?php $delays = ['.1s','.3s','.5s']; $i=0; ?>
              <?php foreach ($blogs as $b): ?>
              <?php
                $url = 'blogs/detail/'.$b->slug;
                $img = !empty($b->image) ? base_url($b->image)
                                         : base_url('assets/images/blog/placeholder.webp');
                $ts  = !empty($b->published_at) ? strtotime($b->published_at) : strtotime($b->created_at);
                $day = $ts ? date('d', $ts) : '';
                $mon = $ts ? date('M', $ts) : '';
                $cat_name = $b->category_name ?: 'General';
                $author   = $b->author_name ?: 'Techwise Team';
                
                $desc = !empty($b->excerpt) ? $b->excerpt : character_limiter(strip_tags($b->content), 180);
              ?>
              <div class="col-lg-4">
                <div class="blog-post-wrapper">
                  <article class="blog-item wow fadeInUp" data-wow-delay="<?php echo $delays[$i % 3]; ?>">
                    <div class="blog-thumb">
                      <a href="<?php echo base_url($url); ?>">
                        <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($b->title); ?>">
                      </a>
                      <div class="blog-date">
                        <span class="date"><?php echo $day; ?></span>
                        <span class="month"><?php echo $mon; ?></span>
                      </div>
                    </div>
                    <div class="blog-content">
                      <div class="blog-meta">
                        <span class="categories">
                          <a href="<?php echo $cat_url; ?>"><?php echo htmlspecialchars($cat_name); ?></a>
                        </span>
                      </div>
                      <h3 class="title">
                        <a href="<?php echo base_url($url) ?>"><?php echo htmlspecialchars($b->title); ?></a>
                      </h3>
                      <p class="desc"><?php echo $desc; ?></p>
                      <a class="text-btn" href="<?php echo base_url($url); ?>">
                        <span class="btn-text"><span>Read More</span></span>
                        <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                      </a>
                    </div>
                  </article>
                </div>
              </div>

              <?php $i++; ?>
              <?php endforeach; ?>
              <?php else: ?>
                <div class="col-12"><p>No blogs found.</p></div>
              <?php endif; ?>

              <?php if (!empty($pagination_links)): ?>
                <?php echo $pagination_links; ?>
              <?php endif; ?>
            </div>
          </div>
        </section>
        <!-- end: Blog Section -->
      </main>
<?php include 'includes/footer.php';?>