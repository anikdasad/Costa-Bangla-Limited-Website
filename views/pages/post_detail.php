<?php
$meta_title = e($post['seo_title'] ?: $post['title']) . " — " . ($settings['site_name'] ?? 'Website');
$meta_desc  = $post['seo_description'] ?: $post['excerpt'];
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/nav.php';
?>
<div class="container py-5">
  <a class="text-decoration-none" href="<?= e(route('/blog')) ?>">← Back to blog</a>
  <h1 class="fw-bold mt-2"><?= e($post['title']) ?></h1>
  <div class="text-muted small mb-3"><?= e(date('M d, Y', strtotime($post['published_at'] ?? $post['created_at']))) ?></div>

  <?php if (!empty($post['image_path'])): ?>
    <div class="ratio ratio-16x9 mb-3 overflow-hidden" style="border-radius: .5rem;">
      <img src="<?= e(image_url($post['image_path'])) ?>" alt="<?= e($post['title']) ?>" class="w-100 h-100 object-cover" />
    </div>
  <?php endif; ?>

  <div class="card">
    <div class="card-body">
      <?= $post['content_html'] ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
