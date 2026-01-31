<?php
declare(strict_types=1);
require_once __DIR__ . '/_auth.php';
require_admin();
$pdo = Database::pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $name = trim((string)$_POST['name']);
        $stmt = $pdo->prepare("INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES (?,?,?,?,?)");
        $now = date('Y-m-d H:i:s');
        $stmt->execute([$name,'published',0,$now,$now]);
        redirect(admin_url('clients.php'));
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare("DELETE FROM clients WHERE id=?")->execute([$id]);
        redirect(admin_url('clients.php'));
    }
}

$items = $pdo->query("SELECT * FROM clients ORDER BY id DESC")->fetchAll();

require __DIR__ . '/_layout_top.php';
?>
<h1 class="h4 fw-bold mb-3">Clients</h1>

<div class="card mb-3">
  <div class="card-body">
    <form method="post" class="row g-2">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="create">
      <div class="col-md-8">
        <label class="form-label">Client Name</label>
        <input class="form-control" name="name" required>
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <button class="btn btn-primary w-100">Add Client</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <table class="table m-0">
      <thead><tr><th>Name</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td class="fw-semibold"><?= e($it['name']) ?></td>
            <td class="text-end">
              <form method="post" class="d-inline">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/_layout_bottom.php'; ?>
