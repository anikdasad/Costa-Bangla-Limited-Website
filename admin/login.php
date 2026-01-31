<?php
declare(strict_types=1);

require_once __DIR__ . '/_auth.php';

if (!rate_limit('admin_login', 20, 600)) {
    http_response_code(429);
    exit('Too many attempts. Try again later.');
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim((string)($_POST['email'] ?? ''));
    $pass  = (string)($_POST['password'] ?? '');

    $stmt = Database::pdo()->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->execute([$email]);
    $u = $stmt->fetch();

    if ($u && password_verify($pass, $u['password_hash'])) {
        $_SESSION['admin_id'] = $u['id'];
        redirect(admin_url('index.php'));
    }

    $_SESSION['flash'] = ['type'=>'danger','msg'=>'Invalid credentials'];
    redirect(admin_url('login.php'));
}

$settings = site_settings();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5" style="max-width:520px;">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 fw-bold mb-1">Admin Login</h1>
        <div class="text-muted small mb-3"><?= e($settings['site_name'] ?? env('APP_NAME','Website')) ?></div>

        <?php if (!empty($flash)): ?>
          <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
        <?php endif; ?>

        <form method="post">
          <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" name="email" type="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input class="form-control" name="password" type="password" required>
          </div>
          <button class="btn btn-primary w-100">Sign in</button>
        </form>
        <div class="text-muted small mt-3">Tip: change default admin password after first login.</div>
      </div>
    </div>
  </div>
</body>
</html>
