<nav class="navbar navbar-expand-lg border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(route('/')) ?>">
      <svg id="logo" class="logo-mark" width="40" height="40" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
        <circle class="logo-ring" cx="24" cy="24" r="20" fill="none" stroke="currentColor" stroke-width="2" />
        <circle class="logo-core" cx="24" cy="24" r="8" fill="currentColor" />
      </svg>
      <span class="brand-text fw-bold"><?= e($settings['site_name'] ?? env('APP_NAME','CBL')) ?></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto gap-2 align-items-center">
        <li class="nav-item"><a class="nav-link" href="<?= e(route('/about')) ?>">About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(route('/services')) ?>">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(route('/clients')) ?>">Clients</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(route('/blog')) ?>">Blog</a></li>
        <li class="nav-item"><a class="btn btn-primary" href="<?= e(route('/contact')) ?>">Contact</a></li>
        <?php if (!empty($_SESSION['user_id'])): ?>
          <!-- User is logged in -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              👤 <?= e(substr($_SESSION['user_name'] ?? 'User', 0, 10)) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= e(route('/user/dashboard')) ?>">Dashboard</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= e(route('/user/logout')) ?>">Logout</a></li>
            </ul>
          </li>
        <?php elseif (!empty($_SESSION['admin_id'])): ?>
          <!-- Admin is logged in -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              👨‍💼 Admin
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= e(admin_url('index.php')) ?>">Dashboard</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= e(admin_url('logout.php')) ?>">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <!-- User is NOT logged in -->
          <li class="nav-item">
            <a class="btn btn-primary btn-sm" href="<?= e(route('/login')) ?>">
              🔐 Login
            </a>
          </li>
        <?php endif; ?>
        <li class="nav-item">
          <button class="theme-toggle" id="themeToggle" title="Toggle dark mode" aria-label="Toggle dark mode">
            <span id="themeIcon">🌙</span>
          </button>
        </li>
      </ul>
    </div>
  </div>
</nav>
