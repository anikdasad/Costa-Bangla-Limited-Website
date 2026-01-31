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
    $name = trim($_POST['name'] ?? '');
    
    if (!$name) {
        $error = 'Client name is required';
    } else {
        // Handle image upload
        $image_path = null;
        if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image_path = upload_image($_FILES['image'], 'client');
            if (!$image_path) {
                $error = 'Failed to upload image. Make sure it\'s a valid JPG, PNG, GIF, or WebP file (max 50MB; PHP upload limits may apply, and GD extension must be enabled)';
            }
        }
        
        if (!$error) {
            if ($id) {
                // Update
                if ($image_path) {
                    // Delete old image
                    $stmt = Database::pdo()->prepare("SELECT image_path FROM clients WHERE id = ?");
                    $stmt->execute([$id]);
                    $old = $stmt->fetch();
                    if ($old && $old['image_path']) {
                        delete_image($old['image_path']);
                    }
                    
                    $stmt = Database::pdo()->prepare("UPDATE clients SET name=?, image_path=?, updated_at=NOW() WHERE id=?");
                    $stmt->execute([$name, $image_path, $id]);
                } else {
                    $stmt = Database::pdo()->prepare("UPDATE clients SET name=?, updated_at=NOW() WHERE id=?");
                    $stmt->execute([$name, $id]);
                }
                $success = 'Client updated successfully';
            } else {
                // Create
                if (!$image_path) {
                    $error = 'Image is required for new clients';
                } else {
                    $stmt = Database::pdo()->prepare("INSERT INTO clients (name, image_path, status, created_at, updated_at) VALUES (?, ?, 'published', NOW(), NOW())");
                    $stmt->execute([$name, $image_path]);
                    $success = 'Client created successfully';
                }
            }
        }
    }
}

// Get client if editing
$client = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = Database::pdo()->prepare("SELECT * FROM clients WHERE id = ?");
    $stmt->execute([$id]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all clients
$stmt = Database::pdo()->query("SELECT id, name, image_path, status FROM clients ORDER BY sort_order, id");
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Clients - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .thumbnail { width: 100px; height: 100px; object-fit: cover; border-radius: 4px; }
        .card-image { width: 200px; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h1>📸 Manage Clients with Images</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>
    
    <?php if ($action === 'list'): ?>
        <!-- List View -->
        <a href="?action=create" class="btn btn-primary mb-3">+ Add New Client</a>
        
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Logo/Image</th>
                        <th>Client Name</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $c): ?>
                        <tr>
                            <td><img src="<?= e(image_url($c['image_path'])) ?>" alt="<?= e($c['name']) ?>" class="thumbnail"></td>
                            <td><?= e($c['name']) ?></td>
                            <td><?= e($c['status']) ?></td>
                            <td>
                                <a href="?action=edit&id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?action=delete&id=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this client?')">Delete</a>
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
                <h5><?= $action === 'create' ? 'Add Client' : 'Edit Client' ?></h5>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <?php if ($client): ?>
                        <input type="hidden" name="id" value="<?= $client['id'] ?>">
                    <?php endif; ?>
                    
                    <?php if ($client && $client['image_path']): ?>
                        <div class="mb-3">
                            <label class="form-label">Current Image</label><br>
                            <img src="<?= e(image_url($client['image_path'])) ?>" alt="<?= e($client['name']) ?>" class="card-image">
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Client Logo/Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*" <?= !$client ? 'required' : '' ?>>
                        <small class="text-muted">JPG, PNG, GIF, or WebP (Max 50MB; server limits may apply). Logos are auto-cropped into a square for client cards.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Client Name *</label>
                        <input type="text" name="name" class="form-control" value="<?= $client ? e($client['name']) : '' ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Save Client</button>
                    <a href="?" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    <?php endif; ?>
    
    <hr>
    <a href="<?= admin_url('index.php') ?>" class="btn btn-outline-secondary">← Back to Admin</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></script>
</body>
</html>
