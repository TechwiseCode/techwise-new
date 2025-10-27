<head>
  <!-- Basics -->
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?= isset($page_title) ? $page_title : 'Techwise IT Services' ?></title>
  <meta name="description" content="<?= isset($meta_description) ? $meta_description : 'Default site description here' ?>">
  <link rel="canonical" href="<?= isset($canonical_url) ? $canonical_url : base_url() ?>">

  <!-- Open Graph -->
  <meta property="og:title" content="<?= isset($og_title) ? $og_title : $page_title ?>">
  <meta property="og:description" content="<?= isset($og_description) ? $og_description : $meta_description ?>">
  <meta property="og:image" content="<?= isset($og_image) ? $og_image : base_url('assets/images/logo.png') ?>">
  <meta property="og:url" content="<?= isset($canonical_url) ? $canonical_url : base_url() ?>">
  <meta property="og:type" content="website">

  <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('assets/images/favicon.ico') ?>">

  <!-- Fonts (faster) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <!-- If you use Google Fonts CSS, append &display=swap in its href -->

  <!-- 1) Inline *critical* CSS (above-the-fold) -->
  <style>
    /* Extract only the minimal styling needed for header/nav/hero to render.
       Keep this small (<10–15 KB). Example placeholders: */
    /* .header{...} .nav{...} .hero{...} */
  </style>

  <!-- 2) Preload primary CSS, then swap to stylesheet (non-blocking) -->
  <link rel="preload" href="<?= base_url('assets/css/bootstrap.min.css') ?>" as="style" onload="this.rel='stylesheet'">
  <link rel="preload" href="<?= base_url('assets/css/main.css') ?>" as="style" onload="this.rel='stylesheet'">
  <noscript>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
  </noscript>

  <!-- 3) Lazy-load non-critical CSS (slider, lightbox, effects, icons) -->
  <link rel="stylesheet"
        href="<?= base_url('assets/css/swiper.min.css') ?>"
        media="print" onload="this.media='all'">
  <link rel="stylesheet"
        href="<?= base_url('assets/css/venobox.min.css') ?>"
        media="print" onload="this.media='all'">
  <link rel="stylesheet"
        href="<?= base_url('assets/css/nice-select.css') ?>"
        media="print" onload="this.media='all'">
  <link rel="stylesheet"
        href="<?= base_url('assets/css/odometer-theme-default.css') ?>"
        media="print" onload="this.media='all'">
  <link rel="stylesheet"
        href="<?= base_url('assets/css/animate.min.css') ?>"
        media="print" onload="this.media='all'">
  <link rel="stylesheet"
        href="<?= base_url('assets/css/meanmenu.css') ?>"
        media="print" onload="this.media='all'">
  <link rel="stylesheet"
        href="<?= base_url('assets/css/bexon-icons.css') ?>"
        media="print" onload="this.media='all'">

  <!-- Font Awesome (consider subsetting) -->
  <link rel="stylesheet"
        href="<?= base_url('assets/css/font-awesome-pro.min.css') ?>"
        media="print" onload="this.media='all'">
  <noscript>
    <!-- Fallbacks for users with JS disabled -->
    <link rel="stylesheet" href="<?= base_url('assets/css/swiper.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/venobox.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/nice-select.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/odometer-theme-default.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/animate.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/meanmenu.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/bexon-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/font-awesome-pro.min.css') ?>">
  </noscript>

  <?php if (!empty($structured_data)) echo $structured_data; ?>
</head>
