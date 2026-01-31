<?php
declare(strict_types=1);

$settings = site_settings();
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $password_confirm = (string)($_POST['password_confirm'] ?? '');
    
    // Validation
    if ($name === '') $errors[] = 'Name is required';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if ($password === '') $errors[] = 'Password is required';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters';
    if ($password !== $password_confirm) $errors[] = 'Passwords do not match';
    
    // Check if email exists
    if (!$errors) {
        $stmt = Database::pdo()->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already registered';
        }
    }
    
    if (!$errors) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        try {
            $stmt = Database::pdo()->prepare(
                "INSERT INTO users (email, password_hash, name, status, created_at, updated_at) 
                 VALUES (?, ?, ?, 'active', NOW(), NOW())"
            );
            $stmt->execute([$email, $hashedPassword, $name]);
            $success = true;
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Registration successful! You can now log in.'];
            redirect(route('/user/login'));
        } catch (Exception $e) {
            $errors[] = 'Registration failed. Please try again.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Registration - <?= e($settings['site_name'] ?? env('APP_NAME','Website')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .register-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.2);
      max-width: 500px;
    }
    .register-header {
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
    .btn-register {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      padding: 0.75rem;
      font-weight: 600;
    }
    .btn-register:hover {
      background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
      color: white;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="card register-card">
      <div class="register-header">
        <h2 class="mb-1">📝 Create Account</h2>
        <p class="mb-0 small opacity-75"><?= e($settings['site_name'] ?? env('APP_NAME','Website')) ?></p>
      </div>
      <div class="card-body p-4">
        <?php if ($errors): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Registration Error:</strong>
            <ul class="mb-0 mt-2">
              <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
              <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <form method="post">
          <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
          
          <div class="mb-3">
            <label class="form-label fw-600">Full Name</label>
            <input class="form-control form-control-lg" name="name" type="text" placeholder="John Doe" required value="<?= e($_POST['name'] ?? '') ?>">
          </div>

          <div class="mb-3">
            <label class="form-label fw-600">Email Address</label>
            <input class="form-control form-control-lg" name="email" type="email" placeholder="your@email.com" required value="<?= e($_POST['email'] ?? '') ?>">
          </div>

          <div class="mb-3">
            <label class="form-label fw-600">Password</label>
            <input class="form-control form-control-lg" name="password" type="password" placeholder="Min 6 characters" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-600">Confirm Password</label>
            <input class="form-control form-control-lg" name="password_confirm" type="password" placeholder="Re-enter password" required>
          </div>

          <button type="submit" class="btn btn-register btn-lg w-100 text-white mb-3">Create Account</button>
        </form>

        <hr>
        <div class="text-center text-muted small">
          <p class="mb-0">Already have an account?</p>
          <a href="<?= e(route('/user/login')) ?>" class="text-decoration-none fw-600">Sign In →</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
