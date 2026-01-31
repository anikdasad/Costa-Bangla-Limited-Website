<?php
$meta_title = "Services — " . ($settings['site_name'] ?? 'Website');
$meta_desc  = "Explore our advisory and documentation services.";
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/nav.php';
?>
<div class="container py-5">
  <h1 class="fw-bold mb-3">Services</h1>
  <p class="text-muted">Pick a service to see details and requirements.</p>

  <div class="row g-3 mt-2">
    <?php foreach ($services as $s): ?>
      <div class="col-md-6 col-lg-4">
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
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
