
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
                  <h1 class="tj-page-title">.Net Development</h1>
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
                      <span>.Net Development</span>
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

                  <!-- Meta FIRST to vary layout -->

                  <!-- Hero -->
                  <div class="blog-images wow fadeInUp text-center" data-wow-delay=".1s">
                    <img src="<?php echo base_url() ?>assets/images/service/dotnet.webp" alt=".NET Development - cloud-native APIs and enterprise apps" style="width: 50%;">
                  </div>

                  <!-- Title AFTER image (varies from PHP) -->
                  <h2 class="title title-anim">.NET Development Services</h2>
                  <div class="blog-category-two wow fadeInUp" data-wow-delay=".05s">
                    <div class="category-item">
                        <div class="cate-icons"><i class="tji-tag"></i></div>
                        <div class="cate-text">
                          <span class="degination">Category</span>
                          <h6 class="text">Web Development</h6>
                        </div>
                    </div>
                  </div>
                  <div class="blog-text" style="margin-bottom: 25px;">

                    <!-- Opening Quote up top (different rhythm) -->
                    <blockquote class="wow fadeInUp" data-wow-delay=".15s">
                      <p>Cloud‑ready backends, secure APIs, and enterprise‑grade performance with ASP.NET Core.</p>
                      <cite>Techwise .NET Team</cite>
                    </blockquote>

                    <!-- Intro -->
                    <p class="wow fadeInUp" data-wow-delay=".2s">
                      Build dependable, high‑performance systems with <strong>.NET</strong>. We deliver ASP.NET Core applications,
                      microservices, and secure APIs that integrate cleanly with Azure, SQL Server, and your existing enterprise stack.
                      Our focus: maintainable code, predictable delivery, and measurable outcomes.
                    </p>

                    <!-- 3 Feature Tiles (visual variety using category-item) -->
                    <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".28s">
                      <div class="col-md-4">
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-cloud"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Cloud‑Native</h6>
                            <span class="degination">Azure App Service, Containers, AKS</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-lock"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Security First</h6>
                            <span class="degination">OAuth2, OpenID Connect, RBAC</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-speed"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Performance</h6>
                            <span class="degination">Kestrel, caching, async pipelines</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="blog-text" style="margin-bottom: 25px;">
                    <!-- Short checklist (keep some bullets) -->
                    <h3 class="wow fadeInUp" data-wow-delay=".35s">Where .NET Excels</h3>
                    <ul class="wow fadeInUp" data-wow-delay=".35s">
                      <li><span><i class="tji-check"></i></span>Enterprise web apps & secure portals (ASP.NET Core MVC/Razor)</li>
                      <li><span><i class="tji-check"></i></span>REST/GraphQL APIs for web & mobile</li>
                      <li><span><i class="tji-check"></i></span>Microservices with containers & message queues</li>
                      <li><span><i class="tji-check"></i></span>Legacy .NET Framework modernization to .NET 8+</li>
                    </ul>

                    <!-- Narrative section -->
                    <h3 class="wow fadeInUp" data-wow-delay=".42s">What We Build</h3>
                    <p class="wow fadeInUp" data-wow-delay=".42s">
                      From greenfield platforms to complex migrations, we design layered architectures with clear domains,
                      clean boundaries, and robust testing. We integrate with identity providers, ERPs/CRMs, and payment gateways,
                      and we add observability and performance budgets so your platform scales confidently.
                    </p>

                    <!-- Two-column “Capabilities vs. Stack” -->
                    <div class="row row-gap-4 wow fadeInUp" data-wow-delay=".48s">
                      <div class="col-md-6">
                        <h4 class="mb-3">Core Capabilities</h4>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-shield-check"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Identity & Access</h6>
                            <span class="degination">Azure AD, IdentityServer, MFA, SSO</span>
                          </div>
                        </div>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-activity"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Resilience</h6>
                            <span class="degination">Polly, retries, circuit breakers</span>
                          </div>
                        </div>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-rocket"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Data & Caching</h6>
                            <span class="degination">EF Core, Dapper, Redis, CQRS</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <h4 class="mb-3">Frameworks & Tools</h4>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-layers"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Runtime</h6>
                            <span class="degination">.NET 8+, ASP.NET Core, Kestrel</span>
                          </div>
                        </div>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-database"></i></div>
                          <div class="cate-text">
                            <h6 class="text">Data</h6>
                            <span class="degination">SQL Server, PostgreSQL, Cosmos DB</span>
                          </div>
                        </div>
                        <div class="category-item">
                          <div class="cate-icons"><i class="tji-cloud"></i></div>
                          <div class="cate-text">
                            <h6 class="text">DevOps</h6>
                            <span class="degination">Docker, Azure DevOps/GitHub Actions</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="blog-text" style="margin-bottom: 25px;">
                    <!-- Numbered “Engagement Flow” (varied from PHP) -->
                    <h3 class="wow fadeInUp" data-wow-delay=".55s">How We Engage</h3>
                    <ol class="wow fadeInUp" data-wow-delay=".55s">
                      <li><strong>Assessment:</strong> architecture review, risk map, modernization plan</li>
                      <li><strong>Blueprint:</strong> domain model, integration matrix, security posture</li>
                      <li><strong>Build:</strong> APIs, services, background jobs, telemetry</li>
                      <li><strong>Harden:</strong> security audits, load tests, failover drills</li>
                      <li><strong>Ship & Operate:</strong> CI/CD, dashboards, SLOs and alerts</li>
                    </ol>
                  </div>
                  <div class="blog-text" style="margin-bottom: 25px;">
                    <!-- Short FAQ -->
                    <h3 class="wow fadeInUp" data-wow-delay=".62s">FAQs</h3>
                    <p class="wow fadeInUp" data-wow-delay=".62s">
                      <strong>Can you move us from .NET Framework to .NET 8?</strong><br>
                      Yes. We plan incremental upgrades, containerize where it helps, and keep business‑critical paths stable.
                    </p>
                    <p class="wow fadeInUp" data-wow-delay=".64s">
                      <strong>Do you deploy on Azure?</strong><br>
                      Frequently—App Service, Functions, AKS, Azure SQL, Key Vault, and Application Insights are part of our toolkit.
                    </p>

                    <!-- CTA -->
                    <h3 class="wow fadeInUp" data-wow-delay=".7s">Build on .NET with Confidence</h3>
                    <p class="wow fadeInUp" data-wow-delay=".7s">
                      Tell us what you need—new platform, migration, or performance overhaul—and we’ll propose a clear,
                      pragmatic path to production.
                    </p>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

      </main>
  <?php include 'includes/footer.php';?>
