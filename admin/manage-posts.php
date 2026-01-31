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
    $content = trim($_POST['content'] ?? '');
    
    if (!$title || !$slug || !$excerpt) {
        $error = 'Title, slug, and excerpt are required';
    } else {
        // Handle image upload
        $image_path = null;
        if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image_path = upload_image($_FILES['image'], 'post');
            if (!$image_path) {
                $error = 'Failed to upload image. Make sure it\'s a valid JPG, PNG, GIF, or WebP file (max 50MB; PHP upload limits may apply, and GD extension must be enabled)';
            }
        }
        
        if (!$error) {
            $content_html = !empty($content) ? $content : '<p>' . htmlspecialchars($excerpt) . '</p>';
            
            if ($id) {
                // Update
                if ($image_path) {
                    // Delete old image
                    $stmt = Database::pdo()->prepare("SELECT image_path FROM posts WHERE id = ?");
                    $stmt->execute([$id]);
                    $old = $stmt->fetch();
                    if ($old && $old['image_path']) {
                        delete_image($old['image_path']);
                    }
                    
                    $stmt = Database::pdo()->prepare("UPDATE posts SET title=?, slug=?, excerpt=?, content_html=?, image_path=?, updated_at=NOW() WHERE id=?");
                    $stmt->execute([$title, $slug, $excerpt, $content_html, $image_path, $id]);
                } else {
                    $stmt = Database::pdo()->prepare("UPDATE posts SET title=?, slug=?, excerpt=?, content_html=?, updated_at=NOW() WHERE id=?");
                    $stmt->execute([$title, $slug, $excerpt, $content_html, $id]);
                }
                $success = 'Post updated successfully';
            } else {
                // Create
                if (!$image_path) {
                    $error = 'Featured image is required for new posts';
                } else {
                    $stmt = Database::pdo()->prepare("INSERT INTO posts (title, slug, excerpt, content_html, image_path, status, published_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 'published', NOW(), NOW(), NOW())");
                    $stmt->execute([$title, $slug, $excerpt, $content_html, $image_path]);
                    $success = 'Post created successfully';
                }
            }
        }
    }
}

// Get post if editing
$post = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = Database::pdo()->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all posts
$stmt = Database::pdo()->query("SELECT id, title, slug, image_path, status, published_at FROM posts ORDER BY published_at DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Posts - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .thumbnail { width: 100px; height: 100px; object-fit: cover; border-radius: 4px; }
        .card-image { width: 300px; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h1>📸 Manage Blog Posts with Featured Images</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>
    
    <?php if ($action === 'list'): ?>
        <!-- List View -->
        <a href="?action=create" class="btn btn-primary mb-3">+ Write New Post</a>
        
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Featured Image</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Published</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $p): ?>
                        <tr>
                            <td><img src="<?= e(image_url($p['image_path'])) ?>" alt="<?= e($p['title']) ?>" class="thumbnail"></td>
                            <td><?= e($p['title']) ?></td>
                            <td><?= e($p['slug']) ?></td>
                            <td><?= $p['published_at'] ? date('M d, Y', strtotime($p['published_at'])) : 'Not published' ?></td>
                            <td><?= e($p['status']) ?></td>
                            <td>
                                <a href="?action=edit&id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?action=delete&id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    
    <?php elseif ($action === 'create' || $action === 'edit'): ?>
        <!-- Form View -->
        <div class="card">
            <div class="card-header">
                <h5><?= $action === 'create' ? 'Write New Post' : 'Edit Post' ?></h5>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <?php if ($post): ?>
                        <input type="hidden" name="id" value="<?= $post['id'] ?>">
                    <?php endif; ?>
                    
                    <?php if ($post && $post['image_path']): ?>
                        <div class="mb-3">
                            <label class="form-label">Current Featured Image</label><br>
                            <img src="<?= e(image_url($post['image_path'])) ?>" alt="<?= e($post['title']) ?>" class="card-image">
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*" <?= !$post ? 'required' : '' ?>>
                        <small class="text-muted">JPG, PNG, GIF, or WebP (Max 50MB; server limits may apply). Featured images are auto-cropped for blog cards.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Post Title *</label>
                        <input type="text" name="title" class="form-control" value="<?= $post ? e($post['title']) : '' ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Slug *</label>
                        <input type="text" name="slug" class="form-control" value="<?= $post ? e($post['slug']) : '' ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Excerpt (Short description) *</label>
                        <textarea name="excerpt" class="form-control" rows="2" required><?= $post ? e($post['excerpt']) : '' ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Full Content</label>
                        <textarea name="content" class="form-control" rows="8"><?= $post ? e($post['content_html']) : '' ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Save Post</button>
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
