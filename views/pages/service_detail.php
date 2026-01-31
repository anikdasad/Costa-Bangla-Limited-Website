<?php
$meta_title = e($service['seo_title'] ?: $service['title']) . " — " . ($settings['site_name'] ?? 'Website');
$meta_desc  = $service['seo_description'] ?: $service['excerpt'];
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/nav.php';
?>
<div class="container py-5">
  <a class="text-decoration-none" href="<?= e(route('/services')) ?>">← Back to services</a>
  <h1 class="fw-bold mt-2"><?= e($service['title']) ?></h1>
  <p class="text-muted"><?= e($service['excerpt']) ?></p>

  <?php if (!empty($service['image_path'])): ?>
    <div class="ratio ratio-16x9 mb-3 overflow-hidden" style="border-radius: .5rem;">
      <img src="<?= e(image_url($service['image_path'])) ?>" alt="<?= e($service['title']) ?>" class="w-100 h-100 object-cover" />
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">
          <?= $service['content_html'] ?>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="fw-semibold">Need this service?</div>
          <div class="text-muted small">Send a message and we’ll guide you.</div>
          <a class="btn btn-primary w-100 mt-3" href="<?= e(route('/contact')) ?>">Contact Now</a>
          <?php if (!empty($settings['whatsapp'])): ?>
            <a class="btn btn-outline-success w-100 mt-2" href="https://wa.me/<?= e(preg_replace('/\D+/', '', $settings['whatsapp'])) ?>" target="_blank" rel="noopener">WhatsApp</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
