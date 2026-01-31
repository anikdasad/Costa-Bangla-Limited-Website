<?php
declare(strict_types=1);

// Check if user is logged in
if (empty($_SESSION['user_id'])) {
    redirect(route('/user/login'));
}

$user_id = (int)$_SESSION['user_id'];
$stmt = Database::pdo()->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    unset($_SESSION['user_id']);
    redirect(route('/user/login'));
}

$settings = site_settings();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    
    if ($action === 'change_password') {
        $current_pass = $_POST['current_password'] ?? '';
        $new_pass = $_POST['new_password'] ?? '';
        $confirm_pass = $_POST['confirm_password'] ?? '';
        
        if (!password_verify($current_pass, $user['password_hash'])) {
            $message = '<div class="alert alert-danger">Current password is incorrect</div>';
        } elseif (strlen($new_pass) < 6) {
            $message = '<div class="alert alert-danger">Password must be at least 6 characters</div>';
        } elseif ($new_pass !== $confirm_pass) {
            $message = '<div class="alert alert-danger">New passwords do not match</div>';
        } else {
            $hashed = password_hash($new_pass, PASSWORD_BCRYPT);
            $stmt = Database::pdo()->prepare("UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$hashed, $user_id]);
            $message = '<div class="alert alert-success">Password changed successfully</div>';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Dashboard - <?= e($settings['site_name'] ?? env('APP_NAME','Website')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
    }
    .sidebar {
      background: white;
      border-radius: 8px;
      padding: 2rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      margin-bottom: 2rem;
    }
    .sidebar h5 {
      color: #667eea;
      margin-bottom: 1.5rem;
      font-weight: 700;
    }
    .sidebar .nav-link {
      color: #666;
      padding: 0.75rem 0;
      border-left: 3px solid transparent;
      padding-left: 1rem;
    }
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      color: #667eea;
      border-left-color: #667eea;
      background: transparent;
    }
    .main-content {
      background: white;
      border-radius: 8px;
      padding: 2rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .profile-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 2rem;
      border-radius: 8px;
      margin-bottom: 2rem;
    }
    .profile-header h3 {
      margin-bottom: 0.5rem;
    }
    .btn-logout {
      background: #dc3545;
      color: white;
    }
    .btn-logout:hover {
      background: #c82333;
      color: white;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg border-bottom sticky-top">
    <div class="container">
      <a class="navbar-brand" href="<?= e(route('/')) ?>">
        <strong><?= e($settings['site_name'] ?? env('APP_NAME','CBL')) ?></strong>
      </a>
      <div class="ms-auto">
        <span class="me-3">Welcome, <strong><?= e($user['name']) ?></strong></span>
        <a href="<?= e(route('/user/logout')) ?>" class="btn btn-sm btn-danger">Logout</a>
      </div>
    </div>
  </nav>

  <div class="container mt-5 mb-5">
    <div class="row gap-4">
      <!-- Sidebar -->
      <div class="col-lg-3">
        <div class="sidebar">
          <h5>📋 Menu</h5>
          <nav class="nav flex-column">
            <a class="nav-link active" href="#profile">👤 Profile</a>
            <a class="nav-link" href="#security">🔒 Security</a>
            <a class="nav-link" href="<?= e(route('/')) ?>">🏠 Home</a>
          </nav>
        </div>
      </div>

      <!-- Main Content -->
      <div class="col-lg-9">
        <!-- Profile Section -->
        <div class="main-content">
          <div class="profile-header">
            <h3>👤 Your Profile</h3>
            <p class="mb-0">Manage your account information</p>
          </div>

          <div class="mb-4">
            <h6 class="fw-700 text-muted mb-3">ACCOUNT INFORMATION</h6>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label text-muted">Full Name</label>
                <div class="form-control-plaintext">
                  <strong><?= e($user['name']) ?></strong>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label text-muted">Email Address</label>
                <div class="form-control-plaintext">
                  <strong><?= e($user['email']) ?></strong>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label text-muted">Status</label>
                <div class="form-control-plaintext">
                  <span class="badge bg-success"><?= e(ucfirst($user['status'])) ?></span>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label text-muted">Member Since</label>
                <div class="form-control-plaintext">
                  <strong><?= date('M d, Y', strtotime($user['created_at'])) ?></strong>
                </div>
              </div>
            </div>
          </div>

          <hr>

          <!-- Security Section -->
          <div id="security" class="mt-4">
            <h6 class="fw-700 text-muted mb-3">CHANGE PASSWORD</h6>
            
            <?php if ($message): ?>
              <?= $message ?>
            <?php endif; ?>

            <form method="post">
              <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="action" value="change_password">
              
              <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input class="form-control" name="current_password" type="password" required>
              </div>

              <div class="mb-3">
                <label class="form-label">New Password</label>
                <input class="form-control" name="new_password" type="password" placeholder="Min 6 characters" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input class="form-control" name="confirm_password" type="password" required>
              </div>

              <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
          </div>

          <hr class="my-4">

          <div class="d-flex gap-2">
            <a href="<?= e(route('/')) ?>" class="btn btn-secondary">← Back to Website</a>
            <a href="<?= e(route('/user/logout')) ?>" class="btn btn-logout">Logout</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
