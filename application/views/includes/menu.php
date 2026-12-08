<?php $a = isset($a) ? $a : ''; ?>
<body>
  <div class="body-overlay"></div>

  <!-- Preloader Start -->
  <div class="tj-preloader is-loading">
    <div class="tj-preloader-inner">
      <div class="tj-preloader-ball-wrap" style="text-align: center;">
        <!-- <div class="tj-preloader-ball-inner-wrap">
          <div class="tj-preloader-ball-inner">
            <div class="tj-preloader-ball"></div>
          </div>
          <div class="tj-preloader-ball-shadow"></div>
        </div> -->
        <img src="<?= base_url('assets/images/loader.gif')?>" alt="Loading..." style="max-width: 100px;max-height: auto; padding-bottom:15px ;"><br>
        <div class="tj-preloader-text">Loading...</div>
      </div>
    </div>
    <div class="tj-preloader-overlay"></div>
  </div>
  <!-- Preloader end -->
  <!-- back to top start -->
  <div id="tj-back-to-top"><span id="tj-back-to-top-percentage"></span></div>
  <!-- back to top end -->

  <!-- start: Search Popup -->
  <div class="search-popup-overlay"></div>
  <!-- end: Search Popup -->
    <!-- start: Offcanvas Menu -->
    <div class="tj-offcanvas-area d-none d-lg-block">
      <div class="hamburger_bg"></div>
      <div class="hamburger_wrapper">
        <div class="hamburger_inner">
          <div class="hamburger_top d-flex align-items-center justify-content-between">
            <div class="hamburger_logo">
              <a href="<?php echo base_url() ?>" class="mobile_logo">
                <img src="<?php echo base_url('assets/images/logo-bright.webp') ?>" alt="Logo">
              </a>
            </div>
            <div class="hamburger_close">
              <button class="hamburger_close_btn" aria-label="Close menu">
                <i class="fa-thin fa-times" aria-hidden="true"></i>
              </button>
            </div>
          </div>
          <div class="offcanvas-text">
            <p style="text-align: center;"><b>Empowering Digital Innovation</b><br>
                At TechWise, we craft intelligent tech solutions tailored to your business goals. From startups to enterprises, we turn ideas into impactful digital experiences that scale and perform.</p>
          </div>

          <div class="hamburger-infos">
            <h5 class="hamburger-title">Contact Info</h5>
            <div class="contact-info">
              <div class="contact-item">
                <span class="subtitle">Phone</span>
                <a class="contact-link" href="tel:+917016025639">+91 70160 25639</a>
              </div>
              <div class="contact-item">
                <span class="subtitle">Email</span>
                <a class="contact-link" href="mailto:info@techwise.co.in">info@techwise.co.in</a>
              </div>
              <div class="contact-item">
                <span class="subtitle">Location</span>
                <span class="contact-link">C-208 Titanium City Center, <br>Anandnagar, Ahmedabad-380015</span>
              </div>
            </div>
          </div>
        </div>
        <div class="hamburger-socials">
          <h5 class="hamburger-title">Follow Us</h5>
          <div class="social-links style-3">
            <ul>
              <li><a href="https://www.facebook.com/techwiseitservices/" target="_blank" aria-label="Follow us on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
              </li>
              <li><a href="https://www.instagram.com/techwiseitservices/" target="_blank" aria-label="Follow us on Instagram"><i class="fa-brands fa-instagram"></i></a></li>
              <li><a href="https://x.com/" target="_blank" aria-label="Follow us on Twitter"><i class="fa-brands fa-x-twitter"></i></a></li>
              <li><a href="https://www.linkedin.com/company/techwise-i-t" target="_blank" aria-label="Follow us on Linkedin"><i class="fa-brands fa-linkedin-in"></i></a>
              <li><a href="https://github.com/techwisecode" target="_blank" aria-label="Follow us on Github"><i class="fa-brands fa-github-alt"></i></a></li>
              <li><a href="https://www.upwork.com/freelancers/siddharthshah19?mp_source=share" target="_blank" aria-label="Follow us on Upwork"><i class="fa-brands fa-upwork-dark"></i></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- end: Offcanvas Menu -->

    <!-- start: Hamburger Menu -->
    <div class="hamburger-area d-lg-none">
      <div class="hamburger_bg"></div>
      <div class="hamburger_wrapper">
        <div class="hamburger_inner">
          <div class="hamburger_top d-flex align-items-center justify-content-between">
            <div class="hamburger_logo">
              <a href="<?php echo base_url() ?>" class="mobile_logo">
                <img src="<?php echo base_url('assets/images/logo-bright.webp') ?>" alt="Logo">
              </a>
            </div>
            <div class="hamburger_close">
              <button class="hamburger_close_btn" aria-label="Close menu">
                <i class="fa-thin fa-times" aria-hidden="true"></i>
              </button>
            </div>
          </div>
          <div class="hamburger_menu">
            <div class="mobile_menu"></div>
          </div>
          <div class="hamburger-infos">
            <h5 class="hamburger-title">Contact Info</h5>
            <div class="contact-info">
              <div class="contact-item">
                <span class="subtitle">Phone</span>
                <a class="contact-link" href="tel:+917016025639">+91 70160 25639</a>
              </div>
              <div class="contact-item">
                <span class="subtitle">Email</span>
                <a class="contact-link" href="mailto:info@bexon.com">info@techwise.co.in</a>
              </div>
              <div class="contact-item">
                <span class="subtitle">Location</span>
                <span class="contact-link">C-208 Titanium City Center, <br>Anandnagar, Ahmedabad-380015</span>
              </div>
            </div>
          </div>
        </div>
        <div class="hamburger-socials">
          <h5 class="hamburger-title">Follow Us</h5>
          <div class="social-links style-3">
            <ul>
              <li><a href="https://www.facebook.com/techwiseitservices/" target="_blank" aria-label="Follow us on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
              </li>
              <li><a href="https://www.instagram.com/techwiseitservices/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
              </li>
              <li><a href="https://x.com/" target="_blank" aria-label="Follow us on Twitter"><i class="fa-brands fa-x-twitter"></i></a></li>
              <li><a href="https://www.linkedin.com/company/techwise-i-t" target="_blank" aria-label="Follow us on Linkedin"><i class="fa-brands fa-linkedin-in"></i></a>
              <li><a href="https://github.com/techwisecode" target="_blank"><i class="fa-brands fa-github-alt"></i></a></li>
              <li><a href="https://www.upwork.com/freelancers/siddharthshah19?mp_source=share" target="_blank"><i class="fa-brands fa-upwork-dark"></i></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- end: Hamburger Menu -->
    <!-- start: Header Area -->
  <header class="header-area header-1 header-absolute  section-gap-x">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="header-wrapper">
            <!-- site logo -->
            <div class="site_logo">
              <a class="logo" href="https://techwise.co.in/" aria-label="Logo"><img src="<?php echo base_url('assets/images/logo-bright.webp') ?>" alt=""></a>
            </div>

            <!-- navigation -->
            <div class="menu-area d-none d-lg-inline-flex align-items-center">
              <nav id="mobile-menu" class="mainmenu">
                <ul>
                  <li <?php if($a == 'home' || $a == ""){ echo 'class="current-menu-ancestor"'; } ?>><a href="<?php echo base_url() ?>">Home</a></li>
                  
                  <li <?php if($a == 'about'){ echo 'class="current-menu-ancestor"'; } ?>><a href="<?php echo base_url() ?>about">About Us</a></li>
                  
                  <li class="has-dropdown <?php if($a == 'services') { echo 'current-menu-ancestor'; } ?>"><a href="#">Services</a>
                    
                    <ul class="sub-menu header__mega-menu mega-menu mega-menu-pages">
                      <li>
                        <div class="mega-menu-wrapper">

                          <div class="mega-menu-pages-single">
                            <div class="mega-menu-pages-single-inner">
                              <h6 class="mega-menu-title">Web Developments</h6>
                              <div class="mega-menu-list">
                                <a href="<?php echo base_url() ?>services/angular">Angular Development</a>
                                <a href="<?php echo base_url() ?>services/phpdevelopment">PHP Development</a>
                                <a href="<?php echo base_url() ?>services/dotnetdevelopment">Dot Net Development</a>
                                <a href="<?php echo base_url() ?>services/react">React Development</a>
                              </div>
                            </div>
                          </div>

                          <div class="mega-menu-pages-single">
                            <div class="mega-menu-pages-single-inner">
                              <h6 class="mega-menu-title">Mobile App Developments</h6>
                              <div class="mega-menu-list">
                                <a href="<?php echo base_url() ?>services/android">Android Development</a>
                                <a href="<?php echo base_url() ?>services/iOS">iOS Development</a>
                                <a href="<?php echo base_url() ?>services/hybrid">Hybrid Development</a>
                                <a href="<?php echo base_url() ?>services/flutter">Flutter Development</a>
                              </div>
                            </div>
                          </div>

                          <div class="mega-menu-pages-single">
                            <div class="mega-menu-pages-single-inner">
                              <h6 class="mega-menu-title">Other Services</h6>
                              <div class="mega-menu-list">
                                <a href="<?php echo base_url() ?>services/uiux">UI/UX</a>
                                <a href="<?php echo base_url() ?>services/cloud">Cloud Management</a>
                                <a href="<?php echo base_url() ?>services/seoservices">SEO Services</a>
                                <a href="<?php echo base_url() ?>services/brandingandmarketing">Branding And Marketing</a>
                              </div>
                            </div>
                          </div>
                        </div>
                      </li>
                    </ul>
                  </li>
                  
                  <li class="has-dropdown <?php if($a == 'ESLSolution') { echo 'current-menu-ancestor'; } ?>"><a href="#">DPL</a>
                    <ul class="sub-menu">
                      <li><a href="<?php echo base_url() ?>ESLSolution">DPL-C</a></li>
                      <li>
                        <a href="<?php echo base_url() ?>assets/brochures/Techwise-DPL-C.pdf" download="Techwise-DPL-C-Brochure">Brochure</a>
                      </li>
                    </ul>
                  </li>

                  <li <?php if($a == 'WiseTags'){ echo 'class="current-menu-ancestor"'; } ?>>
                    <a href="<?php echo base_url() ?>wisetags">WiseTags</a>
                  </li>

                  <li <?php if($a == 'careers'){ echo 'class="current-menu-ancestor"'; } ?>>
                    <a href="<?php echo base_url() ?>careers">Careers</a>
                  </li>

                  <li <?php if($a == 'blogs'){ echo 'class="current-menu-ancestor"'; } ?>>
                    <a href="<?php echo base_url() ?>blogs">Blogs</a>
                  </li>

                  <li <?php if($a == 'contactus'){ echo 'class="current-menu-ancestor"'; } ?>>
                    <a href="<?php echo base_url() ?>contactus">Contact</a>
                  </li>

                  <li <?php if($a == 'clientlogin'){ echo 'class="current-menu-ancestor"'; } ?>>
                    <a href="<?php echo base_url() ?>clientlogin">Client Login</a>
                  </li>

                </ul>
              </nav>
            </div>

            <!-- header right info -->
            <div class="header-right-item d-none d-lg-inline-flex">
              <!-- <div class="header-search">
                <button class="search">
                  <i class="tji-search"></i>
                </button>
                <button type="button" class="search_close_btn">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17 1L1 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round" />
                    <path d="M1 1L17 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round" />
                  </svg>
                </button>
              </div> -->
              <div class="header-button">
                <a class="tj-primary-btn" href="<?php echo base_url('contactus')?>">
                  <span class="btn-text"><span>Let’s Talk</span></span>
                  <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                </a>
              </div>
              <div class="menu_bar menu_offcanvas d-none d-lg-inline-flex">
                <span></span>
                <span></span>
                <span></span>
              </div>
            </div>

            <!-- menu bar -->
            <div class="menu_bar mobile_menu_bar d-lg-none">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
  <!-- end: Header Area -->

  <!-- start: Header Area -->
  <header class="header-area header-1 header-duplicate header-sticky  section-gap-x">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="header-wrapper">
            <!-- site logo -->
            <div class="site_logo">
              <a class="logo" href="https://techwise.co.in/" aria-label="Logo"><img src="<?php echo base_url('assets/images/logo-bright.webp') ?>" alt=""></a>
            </div>

            <!-- navigation -->
            <div class="menu-area d-none d-lg-inline-flex align-items-center">
              <nav class="mainmenu">
                <ul>
                  <li <?php if($a == 'home' || $a == ""){ echo 'class="current-menu-ancestor"'; } ?>>
                    <a href="<?php echo base_url() ?>">Home</a>
                  </li>
                  
                  <li <?php if($a == 'about'){ echo 'class="current-menu-ancestor"'; } ?>>
                    <a href="<?php echo base_url() ?>about">About Us</a>
                  </li>

                  <li class="has-dropdown <?php if($a == 'angular' || $a == 'phpdevelopment' || $a == 'dotnetdevelopment' || $a == 'mobilehybrid' || $a == 'mobilenative' || $a == 'webdesign' || $a == 'uiux' ||  $a == 'cloud' || $a == 'otherservices' || $a == 'brandingandmarketing') { echo 'current-menu-ancestor'; } ?>"><a href="#">Services</a>
                    
                    <ul class="sub-menu header__mega-menu mega-menu mega-menu-pages">
                      <li>
                        <div class="mega-menu-wrapper">

                          <div class="mega-menu-pages-single">
                            <div class="mega-menu-pages-single-inner">
                              <h6 class="mega-menu-title">Web Developments</h6>
                              <div class="mega-menu-list">
                                <a href="<?php echo base_url() ?>services/angular">Angular Development</a>
                                <a href="<?php echo base_url() ?>services/phpdevelopment">PHP</a>
                                <a href="<?php echo base_url() ?>services/dotnetdevelopment">Dot Net</a>
                                <a href="<?php echo base_url() ?>services/react">React Development</a>
                              </div>
                            </div>
                          </div>

                          <div class="mega-menu-pages-single">
                            <div class="mega-menu-pages-single-inner">
                              <h6 class="mega-menu-title">Mobile App Developments</h6>
                              <div class="mega-menu-list">
                                <a href="<?php echo base_url() ?>services/android">Android Development</a>
                                <a href="<?php echo base_url() ?>services/iOS">iOS Development</a>
                                <a href="<?php echo base_url() ?>services/hybrid">Hybrid Development</a>
                                <a href="<?php echo base_url() ?>services/flutter">Flutter Development</a>
                              </div>
                            </div>
                          </div>

                          <div class="mega-menu-pages-single">
                            <div class="mega-menu-pages-single-inner">
                              <h6 class="mega-menu-title">Other Services</h6>
                              <div class="mega-menu-list">
                                <a href="<?php echo base_url() ?>services/uiux">UI/UX</a>
                                <a href="<?php echo base_url() ?>services/cloud">Cloud Management</a>
                                <a href="<?php echo base_url() ?>services/seoservices">SEO Services</a>
                                <a href="<?php echo base_url() ?>services/brandingandmarketing">Branding And Marketing</a>
                              </div>
                            </div>
                          </div>
                        </div>
                      </li>
                    </ul>
                  </li>

                  <li class="has-dropdown <?php if($a == 'ESLSolution') { echo 'current-menu-ancestor'; } ?>"><a href="#">DPL</a>
                    <ul class="sub-menu">
                      <li><a href="<?php echo base_url() ?>ESLSolution">DPL-C</a></li>
                      <li>
                        <a href="<?php echo base_url() ?>assets/brochures/Techwise-DPL-C.pdf" download="Techwise-DPL-C-Brochure">Brochure</a>
                      </li>
                    </ul>
                  </li>

                  <li <?php if($a == 'WiseTags'){ echo 'class="current-menu-ancestor"'; } ?>>
                    <a href="<?php echo base_url() ?>wisetags">WiseTags</a>
                  </li>

                  <li <?php if($a == 'careers'){ echo 'class="current-menu-ancestor"'; } ?>>
                    <a href="<?php echo base_url() ?>careers">Careers</a>
                  </li>

                  <li <?php if($a == 'blogs'){ echo 'class="current-menu-ancestor"'; } ?>>
                    <a href="<?php echo base_url() ?>blogs">Blogs</a>
                  </li>

                  <li <?php if($a == 'contactus'){ echo 'class="current-menu-ancestor"'; } ?>>
                    <a href="<?php echo base_url() ?>contactus">Contact</a>
                  </li>

                  <li <?php if($a == 'clientlogin'){ echo 'class="current-menu-ancestor"'; } ?>>
                    <a href="<?php echo base_url() ?>clientlogin">Client Login</a>
                  </li>
                </ul>
              </nav>
            </div>

            <!-- header right info -->
            <div class="header-right-item d-none d-lg-inline-flex">
              
              <div class="header-button">
                <a class="tj-primary-btn" href="<?php echo base_url('contactus') ?>">
                  <span class="btn-text"><span>Let’s Talk</span></span>
                  <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                </a>
              </div>
              <div class="menu_bar menu_offcanvas d-none d-lg-inline-flex">
                <span></span>
                <span></span>
                <span></span>
              </div>
            </div>

            <!-- menu bar -->
            <div class="menu_bar mobile_menu_bar d-lg-none">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
  <!-- end: Header Area -->