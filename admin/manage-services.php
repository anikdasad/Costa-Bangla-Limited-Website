<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/models.php';

// Check admin
if (empty($_SESSION['admin_id'])) {
    redirect(route('/login'));
}

$action = $_GET['action'] ?? 'list';
$error = '';
$success = '';

// Handle image upload & create/update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    
    if (!$title || !$slug || !$excerpt) {
        $error = 'Title, slug, and excerpt are required';
    } else {
        // Handle image upload
        $image_path = null;
        if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image_path = upload_image($_FILES['image'], 'service');
            if (!$image_path) {
                $error = 'Failed to upload image. Make sure it\'s a valid JPG, PNG, GIF, or WebP file (max 50MB; PHP upload limits may apply, and GD extension must be enabled)';
            }
        }
        
        if (!$error) {
            if ($id) {
                // Update
                if ($image_path) {
                    // Delete old image
                    $stmt = Database::pdo()->prepare("SELECT image_path FROM services WHERE id = ?");
                    $stmt->execute([$id]);
                    $old = $stmt->fetch();
                    if ($old && $old['image_path']) {
                        delete_image($old['image_path']);
                    }
                    
                    $stmt = Database::pdo()->prepare("UPDATE services SET title=?, slug=?, excerpt=?, image_path=?, updated_at=NOW() WHERE id=?");
                    $stmt->execute([$title, $slug, $excerpt, $image_path, $id]);
                } else {
                    $stmt = Database::pdo()->prepare("UPDATE services SET title=?, slug=?, excerpt=?, updated_at=NOW() WHERE id=?");
                    $stmt->execute([$title, $slug, $excerpt, $id]);
                }
                $success = 'Service updated successfully';
            } else {
                // Create
                if (!$image_path) {
                    $error = 'Image is required for new services';
                } else {
                    $stmt = Database::pdo()->prepare("INSERT INTO services (title, slug, excerpt, image_path, content_html, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 'published', NOW(), NOW())");
                    $stmt->execute([$title, $slug, $excerpt, $image_path, '<p>' . htmlspecialchars($excerpt) . '</p>']);
                    $success = 'Service created successfully';
                }
            }
        }
    }
}

// Get service if editing
$service = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = Database::pdo()->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all services
$stmt = Database::pdo()->query("SELECT id, title, slug, image_path, status FROM services ORDER BY sort_order, id");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Services - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .thumbnail { width: 100px; height: 100px; object-fit: cover; border-radius: 4px; }
        .card-image { width: 200px; height: 150px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h1>📸 Manage Services with Images</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>
    
    <?php if ($action === 'list'): ?>
        <!-- List View -->
        <a href="?action=create" class="btn btn-primary mb-3">+ Add New Service</a>
        
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $svc): ?>
                        <tr>
                            <td><img src="<?= e(image_url($svc['image_path'])) ?>" alt="<?= e($svc['title']) ?>" class="thumbnail"></td>
                            <td><?= e($svc['title']) ?></td>
                            <td><?= e($svc['slug']) ?></td>
                            <td><?= e($svc['status']) ?></td>
                            <td>
                                <a href="?action=edit&id=<?= $svc['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?action=delete&id=<?= $svc['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this service?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    
    <?php elseif ($action === 'create' || $action === 'edit'): ?>
        <!-- Form View -->
        <div class="card" style="max-width: 600px;">
            <div class="card-header">
                <h5><?= $action === 'create' ? 'Create Service' : 'Edit Service' ?></h5>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <?php if ($service): ?>
                        <input type="hidden" name="id" value="<?= $service['id'] ?>">
                    <?php endif; ?>
                    
                    <?php if ($service && $service['image_path']): ?>
                        <div class="mb-3">
                            <label class="form-label">Current Image</label><br>
                            <img src="<?= e(image_url($service['image_path'])) ?>" alt="<?= e($service['title']) ?>" class="card-image">
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Service Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*" <?= !$service ? 'required' : '' ?>>
                        <small class="text-muted">JPG, PNG, GIF, or WebP (Max 50MB; server limits may apply). Images are auto-cropped to fit the service card.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" value="<?= $service ? e($service['title']) : '' ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Slug *</label>
                        <input type="text" name="slug" class="form-control" value="<?= $service ? e($service['slug']) : '' ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Excerpt *</label>
                        <textarea name="excerpt" class="form-control" rows="3" required><?= $service ? e($service['excerpt']) : '' ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Save Service</button>
                    <a href="?" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    <?php endif; ?>
    
    <hr>
    <a href="<?= admin_url('index.php') ?>" class="btn btn-outline-secondary">← Back to Admin</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
