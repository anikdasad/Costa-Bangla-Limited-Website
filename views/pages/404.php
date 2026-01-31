<?php
$meta_title = ($settings['site_name'] ?? 'Website') . ' — ' . ($settings['tagline'] ?? 'Consultancy');
$meta_desc = $settings['tagline'] ?? '';
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/nav.php';
?>

<!-- Hero Section -->
<section class="hero">
  <div class="container py-5">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold mb-3 hero-title"><?= e($settings['tagline'] ?? 'Independent Advisory & Legal Consultancy') ?></h1>
        <p class="lead text-muted hero-sub mb-4"><?= e($settings['description'] ?? 'Tax, VAT, RJSC, licensing, corporate compliance, and strategic advisory — delivered with clarity and speed.') ?></p>
        <div class="d-flex gap-2 hero-cta">
          <a class="btn btn-primary btn-lg" href="<?= e(route('/contact')) ?>">Get Consultation</a>
          <a class="btn btn-outline-secondary btn-lg" href="<?= e(route('/services')) ?>">Explore Services</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card shadow-sm hero-card reveal-scale">
          <div class="card-body">
            <div class="fw-semibold mb-3">Quick Contact</div>
            <div class="text-muted small">We typically reply within 24 hours.</div>
            <hr>
            <div class="small">
              <div><span class="text-muted">Phone:</span> <?= e($settings['phone'] ?? '') ?></div>
              <div><span class="text-muted">Email:</span> <?= e($settings['email'] ?? '') ?></div>
              <div><span class="text-muted">Address:</span> <?= e($settings['address'] ?? '') ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Owner Profile Section -->
<section class="container py-5">
  <div class="row g-5 align-items-center">
    <div class="col-lg-5">
      <div class="reveal-scale">
        <div class="position-relative">
          <div class="ratio ratio-1x1 mb-4" style="overflow: hidden; border-radius: 20px; box-shadow: 0 16px 40px rgba(0,0,0,0.12);">
            <img 
              src="<?= e(asset('assets/owner.jpg')) ?>" 
              alt="<?= e($settings['owner_name'] ?? 'Owner') ?>" 
              class="w-100 h-100 object-cover"
              onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22400%22%3E%3Crect fill=%22%23e9ecef%22 width=%22400%22 height=%22400%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 font-size=%2224%22 fill=%22%236c757d%22 text-anchor=%22middle%22 dy=%22.3em%22%3EProfile Photo%3C/text%3E%3C/svg%3E'"
              style="object-fit: cover;">
          </div>
          <div class="card border-0 position-absolute" style="bottom: -20px; right: -20px; width: 180px;">
            <div class="card-body text-center">
              <div class="display-6 fw-bold text-primary mb-1"><span data-count="20">0</span>+</div>
              <div class="small fw-semibold">Years of Excellence</div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-7">
      <div class="reveal-up">
        <h2 class="h2 fw-bold mb-2"><?= e($settings['owner_name'] ?? 'Owner Name') ?></h2>
        <div class="h5 text-primary fw-bold mb-4"><?= e($settings['owner_title'] ?? 'Tax & Corporate Advisor') ?></div>
        
        <p class="lead text-muted mb-4">
          <?= e($settings['owner_bio'] ?? 'Dedicated professional with extensive experience in tax compliance, corporate law, and business advisory services.') ?>
        </p>

        <div class="mb-4">
          <h5 class="fw-bold mb-3">Professional Highlights</h5>
          <div class="row g-3">
            <div class="col-sm-6">
              <div class="d-flex gap-2">
                <div class="text-primary fw-bold">✓</div>
                <div>
                  <div class="fw-semibold small">Expertise</div>
                  <div class="text-muted small"><?= e($settings['owner_expertise'] ?? 'Tax, VAT, Corporate Compliance') ?></div>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="d-flex gap-2">
                <div class="text-primary fw-bold">✓</div>
                <div>
                  <div class="fw-semibold small">Certifications</div>
                  <div class="text-muted small"><?= e($settings['owner_certs'] ?? 'Professional & Certified') ?></div>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="d-flex gap-2">
                <div class="text-primary fw-bold">✓</div>
                <div>
                  <div class="fw-semibold small">Clients Served</div>
                  <div class="text-muted small"><?= e($settings['owner_clients'] ?? '500+ satisfied clients') ?></div>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="d-flex gap-2">
                <div class="text-primary fw-bold">✓</div>
                <div>
                  <div class="fw-semibold small">Approach</div>
                  <div class="text-muted small"><?= e($settings['owner_approach'] ?? 'Client-centric & transparent') ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="mb-4">
          <h5 class="fw-bold mb-3">Connect With Me</h5>
          <div class="d-flex gap-3 flex-wrap">
            <a href="tel:<?= e(preg_replace('/\D+/', '', $settings['phone'] ?? '')) ?>" class="btn btn-primary">
              Call Now
            </a>
            <a href="mailto:<?= e($settings['email'] ?? '') ?>" class="btn btn-outline-primary">
              Email
            </a>
            <a href="<?= e(route('/contact')) ?>" class="btn btn-outline-secondary">
              Schedule Consultation
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Stats Section -->
<section class="container py-4">
  <div class="row g-3 text-center">
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="display-6 fw-bold"><span data-count="20">0</span>+</div>
        <div class="text-muted small">Years Experience</div>
      </div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="display-6 fw-bold"><span data-count="500">0</span>+</div>
        <div class="text-muted small">Clients Served</div>
      </div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="display-6 fw-bold"><span data-count="1000">0</span>+</div>
        <div class="text-muted small">Cases Resolved</div>
      </div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="display-6 fw-bold"><span data-count="99">0</span>%</div>
        <div class="text-muted small">Client Satisfaction</div>
      </div></div>
    </div>
  </div>
</section>

<!-- Happy Clients Section -->
<section class="border-top border-bottom py-5" style="background: var(--bg-primary);">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-3">
      <div>
        <h2 class="h3 fw-bold mb-1" style="color: var(--text-primary);">Happy Clients</h2>
        <div style="color: var(--text-secondary);">Some brands we've worked with.</div>
      </div>
    </div>
    <div class="row g-3">
      <?php foreach ($clients ?? [] as $c): ?>
        <div class="col-6 col-md-4 col-lg-3 reveal-scale">
          <div class="card h-100 text-center overflow-hidden">
            <div class="ratio ratio-1x1" style="background: linear-gradient(135deg, rgba(13,110,253,0.1), rgba(25,135,84,0.1));">
              <img 
                src="<?= e(asset('assets/client-' . preg_replace('/[^a-z0-9]+/i', '-', strtolower($c['name'])) . '.jpg')) ?>" 
                alt="<?= e($c['name']) ?>" 
                class="card-img-top w-100 h-100 object-cover"
                loading="lazy"
                onerror="this.style.display='none'; this.parentElement.style.background='linear-gradient(135deg, #0d6efd15, #19875415)'"
              />
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
              <div class="fw-semibold text-center"><?= e($c['name']) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Photo Gallery & Showcase Section -->
<section class="container py-5">
  <div class="row g-4">
    <!-- Left Column: Photo Cards -->
    <div class="col-lg-6">
      <div class="row g-3">
        <!-- Large Featured Card -->
        <div class="col-12 reveal-scale">
          <div class="card overflow-hidden h-100 shadow-sm" style="min-height: 300px;">
            <div class="ratio ratio-16x9" style="background: linear-gradient(135deg, rgba(13,110,253,0.15), rgba(25,135,84,0.15));">
              <img 
                src="<?= e(asset('assets/service-tax.jpg')) ?>" 
                alt="Tax Services" 
                class="card-img w-100 h-100 object-cover"
                onerror="this.style.display='none'"
              />
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold">Tax Compliance</h5>
              <p class="text-muted small">Expert guidance on tax filing and returns</p>
              <a href="<?= e(route('/services')) ?>" class="btn btn-sm btn-primary">Learn More</a>
            </div>
          </div>
        </div>
        
        <!-- Two Side Cards -->
        <div class="col-6 reveal-up">
          <div class="card overflow-hidden shadow-sm h-100" style="min-height: 250px;">
            <div class="ratio ratio-1x1" style="background: linear-gradient(135deg, rgba(13,110,253,0.15), rgba(25,135,84,0.15));">
              <img 
                src="<?= e(asset('assets/service-vat.jpg')) ?>" 
                alt="VAT Services"
                class="card-img w-100 h-100 object-cover"
                onerror="this.style.display='none'"
              />
            </div>
            <div class="card-body p-3">
              <h6 class="card-title fw-bold small mb-1">VAT Services</h6>
              <p class="text-muted small mb-2">VAT registration & compliance</p>
            </div>
          </div>
        </div>
        
        <div class="col-6 reveal-up">
          <div class="card overflow-hidden shadow-sm h-100" style="min-height: 250px;">
            <div class="ratio ratio-1x1" style="background: linear-gradient(135deg, rgba(13,110,253,0.15), rgba(25,135,84,0.15));">
              <img 
                src="<?= e(asset('assets/service-corporate.jpg')) ?>" 
                alt="Corporate Services"
                class="card-img w-100 h-100 object-cover"
                onerror="this.style.display='none'"
              />
            </div>
            <div class="card-body p-3">
              <h6 class="card-title fw-bold small mb-1">Corporate Law</h6>
              <p class="text-muted small mb-2">Business formation & compliance</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column: Main Info Card -->
    <div class="col-lg-6 reveal-scale">
      <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, var(--bg-secondary), var(--bg-primary));">
        <div class="card-body p-5">
          <div class="mb-4">
            <div class="display-6 fw-bold text-primary mb-3">💼</div>
            <h3 class="h4 fw-bold" style="color: var(--text-primary);">Why Choose Our Services?</h3>
          </div>
          
          <div class="mb-4">
            <div class="d-flex gap-3 mb-3">
              <div class="flex-shrink-0">
                <div class="display-6 text-primary">✓</div>
              </div>
              <div>
                <h6 class="fw-bold" style="color: var(--text-primary);">20+ Years Experience</h6>
                <p class="text-muted small mb-0">Proven expertise in tax & corporate services</p>
              </div>
            </div>

            <div class="d-flex gap-3 mb-3">
              <div class="flex-shrink-0">
                <div class="display-6 text-primary">✓</div>
              </div>
              <div>
                <h6 class="fw-bold" style="color: var(--text-primary);">500+ Happy Clients</h6>
                <p class="text-muted small mb-0">Trusted by businesses across Bangladesh</p>
              </div>
            </div>

            <div class="d-flex gap-3 mb-3">
              <div class="flex-shrink-0">
                <div class="display-6 text-primary">✓</div>
              </div>
              <div>
                <h6 class="fw-bold" style="color: var(--text-primary);">24/7 Support</h6>
                <p class="text-muted small mb-0">Always available when you need us</p>
              </div>
            </div>

            <div class="d-flex gap-3">
              <div class="flex-shrink-0">
                <div class="display-6 text-primary">✓</div>
              </div>
              <div>
                <h6 class="fw-bold" style="color: var(--text-primary);">Transparent Pricing</h6>
                <p class="text-muted small mb-0">No hidden fees, competitive rates</p>
              </div>
            </div>
          </div>

          <hr style="border-color: var(--border);">

          <div class="mt-4">
            <p class="small mb-3" style="color: var(--text-secondary);">Ready to grow your business?</p>
            <a href="<?= e(route('/contact')) ?>" class="btn btn-primary btn-lg w-100">
              Schedule Consultation
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container py-5">
  <div class="d-flex justify-content-between align-items-end mb-3">
    <div>
      <h2 class="h3 fw-bold mb-1" style="color: var(--text-primary);">Core Services</h2>
      <div style="color: var(--text-secondary);">Specialized expertise across multiple domains.</div>
    </div>
    <a href="<?= e(route('/services')) ?>" class="btn btn-sm btn-outline-secondary">View all</a>
  </div>
  <div class="row g-3">
    <?php foreach ($services ?? [] as $s): ?>
      <div class="col-md-6 col-lg-4 reveal-up">
        <a class="card h-100 text-decoration-none" href="<?= e(route('/service/' . $s['slug'])) ?>">
          <div class="card-body">
            <div class="fw-semibold"><?= e($s['title']) ?></div>
            <div class="text-muted small mt-2"><?= e($s['excerpt']) ?></div>
          </div>
          <div class="card-footer bg-transparent border-0 pt-0 pb-3">
            <span class="btn btn-sm btn-primary">Learn more</span>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Why Choose Us -->
<section class="border-top border-bottom py-5" style="background: var(--bg-primary);">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6">
        <h2 class="h4 fw-bold mb-3 reveal-up" style="color: var(--text-primary);">Why Choose Us?</h2>
        <div class="row g-3">
          <div class="col-sm-6">
            <div class="card border-0 reveal-up">
              <div class="card-body">
                <div class="display-6 fw-bold text-primary mb-2">✓</div>
                <div class="fw-semibold small">Expert Knowledge</div>
                <div class="text-muted small">Years of industry expertise</div>
              </div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="card border-0 reveal-up">
              <div class="card-body">
                <div class="display-6 fw-bold text-primary mb-2">✓</div>
                <div class="fw-semibold small">Fast Turnaround</div>
                <div class="text-muted small">Quick, efficient solutions</div>
              </div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="card border-0 reveal-up">
              <div class="card-body">
                <div class="display-6 fw-bold text-primary mb-2">✓</div>
                <div class="fw-semibold small">Personalized Service</div>
                <div class="text-muted small">Tailored to your needs</div>
              </div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="card border-0 reveal-up">
              <div class="card-body">
                <div class="display-6 fw-bold text-primary mb-2">✓</div>
                <div class="fw-semibold small">24/7 Support</div>
                <div class="text-muted small">Always available for you</div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card h-100 shadow-sm reveal-scale">
          <div class="card-body">
            <h3 class="h5 fw-bold mb-4">Get Started Today</h3>
            <div class="mb-3">
              <label class="small fw-semibold mb-2">What can we help with?</label>
              <select class="form-select form-select-sm">
                <option selected>Select a service...</option>
                <?php foreach ($services ?? [] as $s): ?>
                  <option value="<?= e($s['slug']) ?>"><?= e($s['title']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <p class="text-muted small mb-3">Contact us today for a free initial consultation. We respond within 24 hours.</p>
            <a href="<?= e(route('/contact')) ?>" class="btn btn-primary w-100">Schedule Consultation</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Recent Insights -->
<section class="container py-5">
  <div class="d-flex justify-content-between align-items-end mb-3">
    <div>
      <h2 class="h3 fw-bold mb-1" style="color: var(--text-primary);">Latest Insights</h2>
      <div style="color: var(--text-secondary);">Helpful updates and guides.</div>
    </div>
    <a href="<?= e(route('/blog')) ?>" class="btn btn-sm btn-outline-secondary">Read blog</a>
  </div>
  <div class="row g-3">
    <?php foreach ($posts ?? [] as $p): ?>
      <div class="col-md-6 col-lg-4 reveal-up">
        <a class="card h-100 text-decoration-none" href="<?= e(route('/post/' . $p['slug'])) ?>">
          <div class="card-body">
            <div class="fw-semibold"><?= e($p['title']) ?></div>
            <div class="text-muted small mt-2"><?= e($p['excerpt']) ?></div>
          </div>
          <div class="card-footer bg-transparent border-0 pt-0 pb-3">
            <span class="text-muted small"><?= e(date('M d, Y', strtotime($p['published_at'] ?? $p['created_at']))) ?></span>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- CTA Section -->
<section class="bg-primary text-white py-5">
  <div class="container text-center">
    <h2 class="h3 fw-bold mb-3">Ready to Get Started?</h2>
    <p class="lead mb-4">Let's discuss how we can help your business grow and succeed.</p>
    <div class="d-flex gap-2 justify-content-center flex-wrap">
      <a class="btn btn-light" href="<?= e(route('/contact')) ?>">Contact Us Now</a>
      <a class="btn btn-outline-light" href="<?= e(route('/services')) ?>">View Services</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>
