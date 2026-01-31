<?php
declare(strict_types=1);

$settings = site_settings();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    
    if (!rate_limit('user_login', 10, 600)) {
        http_response_code(429);
        exit('Too many login attempts. Try again later.');
    }
    
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    
    if ($email && $password) {
        $stmt = Database::pdo()->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            redirect(route('/user/dashboard'));
        }
    }
    
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Invalid email or password'];
    redirect(route('/user/login'));
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Login - <?= e($settings['site_name'] ?? env('APP_NAME','Website')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    .login-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 2rem;
      border-radius: 12px 12px 0 0;
      text-align: center;
    }
    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    .btn-login {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      padding: 0.75rem;
      font-weight: 600;
    }
    .btn-login:hover {
      background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
      color: white;
    }
  </style>
</head>
<body>
  <div class="container" style="max-width:450px;">
    <div class="card login-card">
      <div class="login-header">
        <h2 class="mb-1">👤 User Login</h2>
        <p class="mb-0 small opacity-75"><?= e($settings['site_name'] ?? env('APP_NAME','Website')) ?></p>
      </div>
      <div class="card-body p-4">
        <?php if (!empty($flash)): ?>
          <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
            <?= e($flash['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <form method="post">
          <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
          
          <div class="mb-3">
            <label class="form-label fw-600">Email Address</label>
            <input class="form-control form-control-lg" name="email" type="email" placeholder="your@email.com" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-600">Password</label>
            <input class="form-control form-control-lg" name="password" type="password" placeholder="Enter password" required>
          </div>

          <button type="submit" class="btn btn-login btn-lg w-100 text-white mb-3">Sign In</button>
        </form>

        <hr>
        <div class="text-center text-muted small">
          <p class="mb-0">Need access? Contact the administrator</p>
          <a href="<?= e(route('/contact')) ?>" class="text-decoration-none">Send us a message →</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
