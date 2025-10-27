<!doctype html>
<html class="no-js" lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">

  <!-- Site Title -->
  <title>Client Login - Techwise IT Services</title>

  <!-- Place favicon.ico in the root directory -->
  <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png">

  <!-- CSS here -->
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
  <link rel="stylesheet" href="assets/css/shop.css" />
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
        <section class="tj-page-header section-gap-x" data-bg-image="assets/images/bg/pheader-bg.webp">
          <div class="container">
            <div class="row">
              <div class="col-lg-12">
                <div class="tj-page-header-content text-center">
                  <h1 class="tj-page-title">Client Login</h1>
                  <div class="tj-page-link">
                    <span><i class="tji-home"></i></span>
                    <span>
                      <a href="<?= base_url() ?>">Home</a>
                    </span>
                    <span><i class="tji-arrow-right"></i></span>
                    <span>
                      <span>Client Login</span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div>
        </section>
        <!-- end: Breadcrumb Section -->

        <!-- start: Login Section -->
        <section class="full-width tj-page__area section-gap">
          <div class="container">
            <div class="row">
              <div class="col-12">
                <div class="tj-page__container">
                  <div class="tj-entry__content">
                    <div class="woocommerce">
                      <div class="woo-login-form">
                        <h3>Login</h3>

                        <form class="woocommerce-form woocommerce-form-login login" method="post" id="loginForm" novalidate="">
                          <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                            <label for="username">Username or email address&nbsp;<span class="required">*</span></label>
                            <input type="text" name="username" id="username" autocomplete="username" required aria-required="true">
                          </p>
                          <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
                            <label for="password">Password&nbsp;<span class="required">*</span></label>
                            <span class="password-input">
                              <input type="password" name="password" id="password" autocomplete="current-password" required aria-required="true">
                            </span>
                          </p>

                          <!-- Bootstrap Alert for Error -->
                          <div id="loginError" class="alert alert-danger" role="alert" style="display:none;">
                            Invalid username/password. Please contact administrator.
                          </div>

                          <div class="row form-row algin-items-center rg-15">
                            <div class="col-6">
                              <label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
                                <input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox"
                                  id="rememberme" value="forever"> <span>Remember me</span>
                              </label>
                            </div>
                            <div class="col-sm-12">
                              <button type="submit" class="woocommerce-button button woocommerce-form-login__submit" name="login" value="Log in">
                                <span class="btn-text"><span>Login</span></span>
                              </button>
                            </div>
                          </div>
                        </form>


                      </div>


                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- end: Login Section -->

      </main>
      <script>
        const loginForm = document.getElementById("loginForm");
        const loginError = document.getElementById("loginError");
        const usernameField = document.getElementById("username");

        // Show error on submit
        loginForm.addEventListener("submit", function (e) {
          e.preventDefault(); // prevent actual submit
          loginError.style.display = "block";
        });

        // Hide error as soon as user types again in username
        usernameField.addEventListener("input", function () {
          loginError.style.display = "none";
        });
      </script>
<?php include 'includes/footer.php';?>
