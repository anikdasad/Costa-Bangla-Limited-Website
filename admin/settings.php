<?php
declare(strict_types=1);
require_once __DIR__ . '/_auth.php';
require_admin();
$pdo = Database::pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = [
      'site_name' => trim((string)$_POST['site_name']),
      'tagline' => trim((string)$_POST['tagline']),
      'phone' => trim((string)$_POST['phone']),
      'email' => trim((string)$_POST['email']),
      'address' => trim((string)$_POST['address']),
      'whatsapp' => trim((string)$_POST['whatsapp']),
      'facebook' => trim((string)$_POST['facebook']),
      'linkedin' => trim((string)$_POST['linkedin']),
    ];
    $stmt = $pdo->prepare("UPDATE settings SET site_name=?,tagline=?,phone=?,email=?,address=?,whatsapp=?,facebook=?,linkedin=?,updated_at=? WHERE id=1");
    $stmt->execute([$data['site_name'],$data['tagline'],$data['phone'],$data['email'],$data['address'],$data['whatsapp'],$data['facebook'],$data['linkedin'],date('Y-m-d H:i:s')]);
    redirect(admin_url('settings.php'));
}

$settings = site_settings();
require __DIR__ . '/_layout_top.php';
?>
<h1 class="h4 fw-bold mb-3">Site Settings</h1>
<div class="card">
  <div class="card-body">
    <form method="post" class="row g-3">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <div class="col-md-6">
        <label class="form-label">Site Name</label>
        <input class="form-control" name="site_name" value="<?= e($settings['site_name'] ?? '') ?>" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Tagline</label>
        <input class="form-control" name="tagline" value="<?= e($settings['tagline'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input class="form-control" name="phone" value="<?= e($settings['phone'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input class="form-control" name="email" value="<?= e($settings['email'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Address</label>
        <input class="form-control" name="address" value="<?= e($settings['address'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">WhatsApp</label>
        <input class="form-control" name="whatsapp" value="<?= e($settings['whatsapp'] ?? '') ?>" placeholder="+8801XXXXXXXXX">
      </div>
      <div class="col-md-4">
        <label class="form-label">Facebook</label>
        <input class="form-control" name="facebook" value="<?= e($settings['facebook'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">LinkedIn</label>
        <input class="form-control" name="linkedin" value="<?= e($settings['linkedin'] ?? '') ?>">
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/_layout_bottom.php'; ?>
