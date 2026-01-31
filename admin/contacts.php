<?php
declare(strict_types=1);
require_once __DIR__ . '/_auth.php';
require_admin();
$pdo = Database::pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([$id]);
        redirect(admin_url('contacts.php'));
    }
}

$items = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC, id DESC LIMIT 200")->fetchAll();
require __DIR__ . '/_layout_top.php';
?>
<h1 class="h4 fw-bold mb-3">Contact Messages</h1>
<div class="card">
  <div class="card-body p-0">
    <table class="table m-0">
      <thead><tr><th>From</th><th>Subject</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td>
              <div class="fw-semibold"><?= e($it['name']) ?></div>
              <div class="text-muted small"><?= e($it['email']) ?><?= $it['phone'] ? ' • ' . e($it['phone']) : '' ?></div>
            </td>
            <td>
              <div class="fw-semibold"><?= e($it['subject']) ?></div>
              <div class="text-muted small"><?= e(mb_strimwidth($it['message'], 0, 90, '…', 'UTF-8')) ?></div>
            </td>
            <td class="text-muted small"><?= e(date('M d, Y H:i', strtotime($it['created_at']))) ?></td>
            <td class="text-end">
              <form method="post" class="d-inline">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete message?')">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/_layout_bottom.php'; ?>
