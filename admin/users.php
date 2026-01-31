<?php
declare(strict_types=1);
require_once __DIR__ . '/_auth.php';
require_admin();
$pdo = Database::pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $email = trim((string)$_POST['email']);
        $pass = (string)$_POST['password'];
        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (email,password_hash,created_at) VALUES (?,?,?)");
        $stmt->execute([$email,$hash,date('Y-m-d H:i:s')]);
        redirect(admin_url('users.php'));
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)($_SESSION['admin_id'] ?? 0)) {
            redirect(admin_url('users.php'));
        }
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
        redirect(admin_url('users.php'));
    }
}

$items = $pdo->query("SELECT id,email,created_at FROM users ORDER BY id DESC")->fetchAll();
require __DIR__ . '/_layout_top.php';
?>
<h1 class="h4 fw-bold mb-3">Users</h1>

<div class="card mb-3">
  <div class="card-body">
    <form method="post" class="row g-2">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="create">
      <div class="col-md-5">
        <label class="form-label">Email</label>
        <input class="form-control" name="email" type="email" required>
      </div>
      <div class="col-md-5">
        <label class="form-label">Password</label>
        <input class="form-control" name="password" type="password" minlength="8" required>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100">Add</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="table m-0">
      <thead><tr><th>Email</th><th>Created</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td class="fw-semibold"><?= e($it['email']) ?></td>
            <td class="text-muted small"><?= e(date('M d, Y', strtotime($it['created_at']))) ?></td>
            <td class="text-end">
              <?php if ((int)$it['id'] !== (int)($_SESSION['admin_id'] ?? 0)): ?>
                <form method="post" class="d-inline">
                  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete user?')">Delete</button>
                </form>
              <?php else: ?>
                <span class="text-muted small">Current</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
