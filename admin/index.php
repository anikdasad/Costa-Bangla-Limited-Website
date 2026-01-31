<?php
declare(strict_types=1);
require_once __DIR__ . '/_auth.php';
require_admin();

$pdo = Database::pdo();
$counts = [
  'services' => (int)$pdo->query("SELECT COUNT(*) c FROM services")->fetch()['c'],
  'clients'  => (int)$pdo->query("SELECT COUNT(*) c FROM clients")->fetch()['c'],
  'posts'    => (int)$pdo->query("SELECT COUNT(*) c FROM posts")->fetch()['c'],
  'contacts' => (int)$pdo->query("SELECT COUNT(*) c FROM contacts")->fetch()['c'],
  'users'    => (int)$pdo->query("SELECT COUNT(*) c FROM users")->fetch()['c'],
];

// Get recent contacts
$recent_contacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll();

require __DIR__ . '/_layout_top.php';
?>
<style>
  .stat-card { transition: all 0.3s ease; }
  .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
  .stat-icon { font-size: 2.5rem; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 fw-bold">Dashboard</h1>
  <div class="text-muted small">Welcome back, Admin! 👋</div>
</div>

<!-- Stats Section -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-2-5">
    <div class="card stat-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-muted small mb-1">Services</div>
            <div class="display-6 fw-bold"><?= e((string)$counts['services']) ?></div>
          </div>
          <div class="stat-icon" style="color: #0d6efd;">📋</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-2-5">
    <div class="card stat-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-muted small mb-1">Clients</div>
            <div class="display-6 fw-bold"><?= e((string)$counts['clients']) ?></div>
          </div>
          <div class="stat-icon" style="color: #198754;">🏢</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-2-5">
    <div class="card stat-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-muted small mb-1">Blog Posts</div>
            <div class="display-6 fw-bold"><?= e((string)$counts['posts']) ?></div>
          </div>
          <div class="stat-icon" style="color: #fd7e14;">📰</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-2-5">
    <div class="card stat-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-muted small mb-1">Messages</div>
            <div class="display-6 fw-bold"><?= e((string)$counts['contacts']) ?></div>
          </div>
          <div class="stat-icon" style="color: #dc3545;">💬</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-2-5">
    <div class="card stat-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-muted small mb-1">Users</div>
            <div class="display-6 fw-bold"><?= e((string)$counts['users']) ?></div>
          </div>
          <div class="stat-icon" style="color: #6f42c1;">👥</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <!-- Management Section -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header bg-light border-bottom">
        <h5 class="mb-0 fw-bold">Content Management</h5>
      </div>
      <div class="card-body">
        <div class="row g-2">
          <div class="col-6 col-md-4">
            <a href="<?= e(admin_url('manage-services.php')) ?>" class="btn btn-primary w-100">
              <span>📋 Services</span>
            </a>
          </div>
          <div class="col-6 col-md-4">
            <a href="<?= e(admin_url('manage-clients.php')) ?>" class="btn btn-success w-100">
              <span>🏢 Clients</span>
            </a>
          </div>
          <div class="col-6 col-md-4">
            <a href="<?= e(admin_url('manage-posts.php')) ?>" class="btn btn-warning w-100">
              <span>📰 Blog Posts</span>
            </a>
          </div>
          <div class="col-6 col-md-4">
            <a href="<?= e(admin_url('contacts.php')) ?>" class="btn btn-danger w-100">
              <span>💬 Messages</span>
            </a>
          </div>
          <div class="col-6 col-md-4">
            <a href="<?= e(admin_url('settings.php')) ?>" class="btn btn-secondary w-100">
              <span>⚙️ Settings</span>
            </a>
          </div>
          <div class="col-6 col-md-4">
            <a href="<?= e(admin_url('users.php')) ?>" class="btn btn-info w-100">
              <span>👥 Users</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header bg-light border-bottom">
        <h5 class="mb-0 fw-bold">Quick Actions</h5>
      </div>
      <div class="card-body">
        <div class="d-grid gap-2">
          <a href="<?= e(admin_url('manage-services.php?action=create')) ?>" class="btn btn-outline-primary btn-sm">Add New Service</a>
          <a href="<?= e(admin_url('manage-clients.php?action=create')) ?>" class="btn btn-outline-success btn-sm">Add New Client</a>
          <a href="<?= e(admin_url('manage-posts.php?action=create')) ?>" class="btn btn-outline-warning btn-sm">Write Blog Post</a>
          <a href="<?= e(admin_url('settings.php')) ?>" class="btn btn-outline-secondary btn-sm">Edit Site Settings</a>
          <a href="<?= e(admin_url('users.php')) ?>" class="btn btn-outline-info btn-sm">Manage Users</a>
          <a href="<?= e(admin_url('logout.php')) ?>" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Recent Messages -->
<?php if (!empty($recent_contacts)): ?>
<div class="card mt-3">
  <div class="card-header bg-light border-bottom">
    <h5 class="mb-0 fw-bold">Recent Contact Messages</h5>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recent_contacts as $c): ?>
            <tr>
              <td><?= e($c['name']) ?></td>
              <td><small class="text-muted"><?= e($c['email']) ?></small></td>
              <td><small><?= e(substr($c['subject'], 0, 30)) ?></small></td>
              <td><small class="text-muted"><?= date('M d, Y', strtotime($c['created_at'])) ?></small></td>
              <td><a href="<?= e(admin_url('contacts.php')) ?>" class="btn btn-xs btn-outline-secondary">View</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="mt-3">
      <a href="<?= e(admin_url('contacts.php')) ?>" class="btn btn-primary btn-sm">View All Messages</a>
    </div>
  </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
