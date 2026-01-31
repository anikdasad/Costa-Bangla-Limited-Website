<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/models.php';

$router = new Router();

$router->get('/', function() {
    $settings = site_settings();
    $services = array_slice(all_services(), 0, 6);
    $clients  = array_slice(all_clients(), 0, 12);
    $posts    = posts_latest(3);
    require __DIR__ . '/views/pages/home.php';
});

$router->get('/login', function() {
    if (!empty($_SESSION['user_id']) || !empty($_SESSION['admin_id'])) {
        if (!empty($_SESSION['admin_id'])) {
            redirect(admin_url('index.php'));
        } else {
            redirect(route('/user/dashboard'));
        }
    }
    require __DIR__ . '/login.php';
});

$router->post('/login', function() {
    if (!verify_csrf()) {
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Invalid CSRF token. Please try again.'];
        redirect(route('/login'));
    }
    
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    
    if (!$email || !$password) {
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Please enter email and password'];
        redirect(route('/login'));
    }
    
    $stmt = Database::pdo()->prepare("SELECT id, email, password_hash FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password_hash'])) {
        if (stripos($email, 'admin') !== false) {
            $_SESSION['admin_id'] = $user['id'];
            redirect(admin_url('index.php'));
        } else {
            $_SESSION['user_id'] = $user['id'];
            redirect(route('/user/dashboard'));
        }
    } else {
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Invalid email or password'];
        redirect(route('/login'));
    }
});

$router->get('/about', function() {
    $settings = site_settings();
    require __DIR__ . '/views/pages/about.php';
});

$router->get('/services', function() {
    $settings = site_settings();
    $services = all_services();
    require __DIR__ . '/views/pages/services.php';
});

$router->get('/service/{slug}', function($params) {
    $settings = site_settings();
    $service = find_service_by_slug($params['slug']);
    if (!$service) { 
        http_response_code(404); 
        $services = array_slice(all_services(), 0, 6);
        $clients  = array_slice(all_clients(), 0, 12);
        $posts    = posts_latest(3);
        require __DIR__ . '/views/pages/404.php'; 
        return; 
    }
    require __DIR__ . '/views/pages/service_detail.php';
});

$router->get('/clients', function() {
    $settings = site_settings();
    $clients = all_clients();
    require __DIR__ . '/views/pages/clients.php';
});

$router->get('/blog', function() {
    $settings = site_settings();
    $posts = posts_latest(12);
    require __DIR__ . '/views/pages/blog.php';
});

$router->get('/post/{slug}', function($params) {
    $settings = site_settings();
    $post = find_post_by_slug($params['slug']);
    if (!$post) { 
        http_response_code(404); 
        $services = array_slice(all_services(), 0, 6);
        $clients  = array_slice(all_clients(), 0, 12);
        $posts    = posts_latest(3);
        require __DIR__ . '/views/pages/404.php'; 
        return; 
    }
    require __DIR__ . '/views/pages/post_detail.php';
});

$router->get('/contact', function() {
    $settings = site_settings();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    require __DIR__ . '/views/pages/contact.php';
});

$router->post('/contact', function() {
    verify_csrf();
    // honeypot
    if (!empty($_POST['company'])) { redirect(route('/contact')); }

    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $subject = trim((string)($_POST['subject'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));

    $errors = [];
    if ($name === '') $errors[] = 'Name is required';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if ($subject === '') $errors[] = 'Subject is required';
    if ($message === '') $errors[] = 'Message is required';

    if ($errors) {
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => implode('. ', $errors)];
        redirect(route('/contact'));
    }

    create_contact([
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => $subject,
        'message' => $message,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
    ]);

    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Thanks! Your message has been received.'];
    redirect(route('/contact'));
});

$router->get('/user/login', function() {
    $settings = site_settings();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    require __DIR__ . '/views/pages/user_login.php';
});

$router->post('/user/login', function() {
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
            $_SESSION['user_name'] = $user['name'];
            redirect(route('/user/dashboard'));
        }
    }
    
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Invalid email or password'];
    redirect(route('/user/login'));
});

$router->get('/user/register', function() {
    $settings = site_settings();
    require __DIR__ . '/views/pages/user_register.php';
});

$router->post('/user/register', function() {
    verify_csrf();
    
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $password_confirm = (string)($_POST['password_confirm'] ?? '');
    
    $errors = [];
    if ($name === '') $errors[] = 'Name is required';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if ($password === '') $errors[] = 'Password is required';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters';
    if ($password !== $password_confirm) $errors[] = 'Passwords do not match';
    
    if (!$errors) {
        $stmt = Database::pdo()->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already registered';
        }
    }
    
    if ($errors) {
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => implode('. ', $errors)];
        redirect(route('/user/register'));
    }
    
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    try {
        $stmt = Database::pdo()->prepare(
            "INSERT INTO users (email, password_hash, name, status, created_at, updated_at) 
             VALUES (?, ?, ?, 'active', NOW(), NOW())"
        );
        $stmt->execute([$email, $hashedPassword, $name]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Registration successful! You can now log in.'];
        redirect(route('/user/login'));
    } catch (Exception $e) {
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Registration failed. Please try again.'];
        redirect(route('/user/register'));
    }
});

$router->get('/user/dashboard', function() {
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
    require __DIR__ . '/views/pages/user_dashboard.php';
});

$router->post('/user/dashboard', function() {
    if (empty($_SESSION['user_id'])) {
        redirect(route('/user/login'));
    }
    
    verify_csrf();
    
    $user_id = (int)$_SESSION['user_id'];
    $stmt = Database::pdo()->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        unset($_SESSION['user_id']);
        redirect(route('/user/login'));
    }
    
    $action = $_POST['action'] ?? '';
    
    if ($action === 'change_password') {
        $current_pass = $_POST['current_password'] ?? '';
        $new_pass = $_POST['new_password'] ?? '';
        $confirm_pass = $_POST['confirm_password'] ?? '';
        
        if (!password_verify($current_pass, $user['password_hash'])) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Current password is incorrect'];
        } elseif (strlen($new_pass) < 6) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Password must be at least 6 characters'];
        } elseif ($new_pass !== $confirm_pass) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'New passwords do not match'];
        } else {
            $hashed = password_hash($new_pass, PASSWORD_BCRYPT);
            $stmt = Database::pdo()->prepare("UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$hashed, $user_id]);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Password changed successfully'];
        }
    }
    
    redirect(route('/user/dashboard'));
});

$router->get('/user/logout', function() {
    unset($_SESSION['user_id']);
    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'You have been logged out'];
    redirect(route('/'));
});

$router->get('/sitemap.xml', function() {
    header('Content-Type: application/xml; charset=utf-8');
    $settings = site_settings();
    $base = rtrim(env('APP_URL', ''), '/');
    if ($base === '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $base = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    }

    // Without .htaccess rewrite, pages are served via /index.php/...
    $baseIndex = rtrim($base, '/') . '/index.php';

    $urls = [
        $baseIndex,
        $baseIndex . '/about',
        $baseIndex . '/services',
        $baseIndex . '/clients',
        $baseIndex . '/blog',
        $baseIndex . '/contact',
    ];

    foreach (all_services() as $s) $urls[] = $baseIndex . '/service/' . $s['slug'];
    foreach (posts_latest(100) as $p) $urls[] = $baseIndex . '/post/' . $p['slug'];

    echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\\n";
    echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\\n";
    foreach ($urls as $u) {
        echo "  <url><loc>" . htmlspecialchars($u, ENT_XML1) . "</loc></url>\n";
    }
    echo "</urlset>";
});

// Resolve the requested path in a way that works both with and without .htaccess rewrite.
// Examples supported:
//   /cbl_site/index.php/about
//   /cbl_site/index.php
//   /cbl_site/   (if rewrite enabled)
$path = $_SERVER['PATH_INFO'] ?? '';
if ($path === '') {
    $req = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $base = base_path();
    if ($base !== '' && str_starts_with($req, $base)) {
        $req = substr($req, strlen($base));
        if ($req === '') $req = '/';
    }
    if (str_starts_with($req, '/index.php')) {
        $req = substr($req, strlen('/index.php'));
        if ($req === '') $req = '/';
    }
    $path = $req;
}

$uri = $path ?: '/';
$router->dispatch($uri, $_SERVER['REQUEST_METHOD'] ?? 'GET');
