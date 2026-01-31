<?php
declare(strict_types=1);
require_once __DIR__ . '/_auth.php';
require_admin();
$pdo = Database::pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $title = trim((string)$_POST['title']);
        $excerpt = trim((string)$_POST['excerpt']);
        $slug = slugify($title);
        $content = trim((string)$_POST['content_html']);
        $seo_t = trim((string)($_POST['seo_title'] ?? ''));
        $seo_d = trim((string)($_POST['seo_description'] ?? ''));
        $stmt = $pdo->prepare("INSERT INTO services (title,slug,excerpt,content_html,seo_title,seo_description,status,sort_order,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $now = date('Y-m-d H:i:s');
        $stmt->execute([$title,$slug,$excerpt,$content,$seo_t,$seo_d,'published',0,$now,$now]);
        redirect(admin_url('services.php'));
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare("DELETE FROM services WHERE id=?")->execute([$id]);
        redirect(admin_url('services.php'));
    }
}

$items = $pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();

require __DIR__ . '/_layout_top.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 fw-bold m-0">Services</h1>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form method="post" class="row g-2">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="create">
      <div class="col-md-6">
        <label class="form-label">Title</label>
        <input class="form-control" name="title" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Excerpt</label>
        <input class="form-control" name="excerpt" required>
      </div>
      <div class="col-12">
        <label class="form-label">Content (HTML)</label>
        <textarea class="form-control" name="content_html" rows="5" placeholder="<p>Write service details...</p>" required></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label">SEO Title (optional)</label>
        <input class="form-control" name="seo_title">
      </div>
      <div class="col-md-6">
        <label class="form-label">SEO Description (optional)</label>
        <input class="form-control" name="seo_description">
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Add Service</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="table m-0">
      <thead><tr><th>Title</th><th>Slug</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td class="fw-semibold"><?= e($it['title']) ?></td>
            <td class="text-muted small"><?= e($it['slug']) ?></td>
            <td><span class="badge text-bg-success"><?= e($it['status']) ?></span></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-secondary" href="<?= e(route('/service/' . $it['slug'])) ?>" target="_blank">View</a>
              <form method="post" class="d-inline">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
