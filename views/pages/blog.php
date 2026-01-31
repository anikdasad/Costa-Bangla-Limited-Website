<?php
$meta_title = "Blog — " . ($settings['site_name'] ?? 'Website');
$meta_desc  = "Guides, updates, and helpful insights.";
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/nav.php';
?>
<div class="container py-5">
  <h1 class="fw-bold mb-3">Blog</h1>
  <div class="row g-3">
    <?php foreach ($posts as $p): ?>
      <div class="col-md-6 col-lg-4">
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
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
