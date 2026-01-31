<?php require_admin(); $settings = site_settings(); ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin — <?= e($settings['site_name'] ?? 'Website') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= e(admin_url('index.php')) ?>">Admin</a>
    <div class="ms-auto d-flex gap-2">
      <a class="btn btn-sm btn-outline-secondary" href="<?= e(route('/')) ?>" target="_blank">View Site</a>
      <a class="btn btn-sm btn-outline-danger" href="<?= e(admin_url('logout.php')) ?>">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">
