<?php
$meta_title = ($settings['site_name'] ?? 'Website') . ' — ' . ($settings['tagline'] ?? 'Consultancy');
$meta_desc = $settings['tagline'] ?? '';
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/nav.php';
?>
<header class="hero">
  <div class="container py-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <h1 class="display-5 fw-bold mb-3 hero-title"><?= e($settings['tagline'] ?? 'Independent Advisory & Legal Consultancy') ?></h1>
        <p class="lead text-muted hero-sub">Tax, VAT, RJSC, licensing, corporate compliance, and strategic advisory — delivered with clarity and speed.</p>
        <div class="d-flex gap-2 hero-cta">
          <a class="btn btn-primary btn-lg" href="<?= e(route('/contact')) ?>">Get Consultation</a>
          <a class="btn btn-outline-secondary btn-lg" href="<?= e(route('/services')) ?>">Explore Services</a>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card shadow-sm hero-card">
          <div class="card-body">
            <div class="fw-semibold">Quick Contact</div>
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
</header>

<section class="container py-4">
  <div class="row g-3 text-center">
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="display-6 fw-bold"><span data-count="10">0</span>+</div>
        <div class="text-muted small">Core Services</div>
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
        <div class="display-6 fw-bold"><span data-count="24">0</span>/7</div>
        <div class="text-muted small">Support</div>
      </div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="display-6 fw-bold"><span data-count="99">0</span>%</div>
        <div class="text-muted small">On-time Delivery</div>
      </div></div>
    </div>
  </div>
</section>

<section class="container py-5">
  <div class="d-flex justify-content-between align-items-end mb-3">
    <div>
      <h2 class="h3 fw-bold mb-1">Our Services</h2>
      <div class="text-muted">Popular solutions people ask us for.</div>
    </div>
    <a href="<?= e(route('/services')) ?>" class="btn btn-sm btn-outline-secondary">View all</a>
  </div>
  <div class="row g-3">
    <?php foreach ($services as $s): ?>
      <div class="col-md-6 col-lg-4 reveal-up">
        <a class="card h-100 text-decoration-none overflow-hidden" href="<?= e(route('/service/' . $s['slug'])) ?>">
          <div class="ratio ratio-16x9" style="background: linear-gradient(135deg, rgba(13,110,253,0.1), rgba(25,135,84,0.1));">
            <?php $service_img = $s['image_path'] ?? null; ?>
            <img 
              src="<?= e($service_img ? image_url($service_img) : asset('assets/service-' . $s['slug'] . '.jpg')) ?>" 
              alt="<?= e($s['title']) ?>" 
              class="card-img-top w-100 h-100 object-cover"
              loading="lazy"
              onerror="this.style.display='none'; this.parentElement.style.background='linear-gradient(135deg, #0d6efd15, #19875415)'"
            />
          </div>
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

<section class="border-top border-bottom" style="background: var(--bg-primary);">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
      <div>
        <h2 class="h3 fw-bold mb-1" style="color: var(--text-primary);">Happy Clients</h2>
        <div style="color: var(--text-secondary);">Some brands we've worked with.</div>
      </div>
      <a href="<?= e(route('/clients')) ?>" class="btn btn-sm btn-outline-secondary">All clients</a>
    </div>
    <div class="row g-3">
      <?php foreach ($clients as $c): ?>
        <div class="col-6 col-md-4 col-lg-3 reveal-scale">
          <div class="card h-100 text-center overflow-hidden">
            <div class="ratio ratio-1x1" style="background: linear-gradient(135deg, rgba(13,110,253,0.1), rgba(25,135,84,0.1));">
              <?php $client_img = $c['image_path'] ?? null; ?>
              <img 
                src="<?= e($client_img ? image_url($client_img) : asset('assets/client-' . preg_replace('/[^a-z0-9]+/i', '-', strtolower($c['name'])) . '.jpg')) ?>" 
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

<section class="container py-5">
  <div class="d-flex justify-content-between align-items-end mb-3">
    <div>
      <h2 class="h3 fw-bold mb-1" style="color: var(--text-primary);">Latest Insights</h2>
      <div style="color: var(--text-secondary);">Helpful updates and guides.</div>
    </div>
    <a href="<?= e(route('/blog')) ?>" class="btn btn-sm btn-outline-secondary">Read blog</a>
  </div>
  <div class="row g-3">
    <?php foreach ($posts as $p): ?>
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

<?php require __DIR__ . '/../partials/footer.php'; ?>
