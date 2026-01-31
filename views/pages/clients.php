<?php
$meta_title = "Happy Clients — " . ($settings['site_name'] ?? 'Website');
$meta_desc  = "A selection of clients we've served.";
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/nav.php';
?>
<div class="container py-5">
  <h1 class="fw-bold mb-3">Happy Clients</h1>
  <p class="text-muted mb-4">Brands and businesses we've had the privilege to work with.</p>
  <div class="row g-3">
    <?php foreach ($clients as $c): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100 text-center overflow-hidden reveal-scale">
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
<?php require __DIR__ . '/../partials/footer.php'; ?>
