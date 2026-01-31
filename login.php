<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$settings = site_settings();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - <?= e($settings['site_name'] ?? 'Website') ?></title>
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
        .login-container {
            max-width: 450px;
            width: 100%;
        }
        .login-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .login-header h2 {
            margin-bottom: 0.5rem;
            font-weight: 700;
        }
        .login-header .subtitle {
            opacity: 0.9;
            font-size: 0.95rem;
        }
        .login-body {
            padding: 2rem;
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
        .divider {
            text-align: center;
            position: relative;
            margin: 1.5rem 0;
        }
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #dee2e6;
        }
        .divider span {
            background: white;
            padding: 0 10px;
            position: relative;
            color: #6c757d;
            font-size: 0.9rem;
        }
        .user-type-info {
            background: #f8f9fa;
            border-left: 3px solid #667eea;
            padding: 0.75rem 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            color: #495057;
        }
        .user-type-info strong {
            color: #667eea;
        }
        .signup-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #dee2e6;
        }
        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="card login-card">
            <!-- Header -->
            <div class="login-header">
                <h2>🔐 Login</h2>
                <p class="subtitle mb-0"><?= e($settings['site_name'] ?? 'Website') ?></p>
            </div>

            <!-- Body -->
            <div class="login-body">
                <!-- Flash Messages -->
                <?php if (!empty($flash)): ?>
                    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                        <?= e($flash['msg']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Info Box -->
                <div class="user-type-info">
                    <strong>💡 Tip:</strong> Use <code>admin@demo.com</code> for admin access or any registered email for user account
                </div>

                <!-- Login Form -->
                <form method="post" id="loginForm">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                    <div class="mb-3">
                        <label class="form-label fw-600">📧 Email Address</label>
                        <input 
                            class="form-control form-control-lg" 
                            name="email" 
                            type="email" 
                            placeholder="your@email.com" 
                            required
                            autofocus
                        />
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-600">🔒 Password</label>
                        <input 
                            class="form-control form-control-lg" 
                            name="password" 
                            type="password" 
                            placeholder="Enter your password" 
                            required
                        />
                    </div>

                    <button type="submit" class="btn btn-login btn-lg w-100 text-white">
                        Sign In
                    </button>
                </form>

                <!-- Divider -->
                <div class="divider">
                    <span>Don't have an account?</span>
                </div>

                <!-- Sign Up Link -->
                <div class="signup-link">
                    <p class="mb-0">
                        <a href="<?= e(route('/user/register')) ?>">Create a New Account →</a>
                    </p>
                    <small class="text-muted">Register as a regular user</small>
                </div>

                <!-- Admin Notice -->
                <div class="mt-3 p-2 text-center">
                    <small class="text-muted">
                        <strong>Admin Password:</strong> Admin@12345<br>
                        (For testing only - change after first login)
                    </small>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-4 text-white small">
            <a href="<?= e(route('/')) ?>" class="text-white text-decoration-none">← Back to Home</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
