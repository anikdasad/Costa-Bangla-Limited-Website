<?php
$meta_title = $meta_title ?? ($settings['site_name'] ?? env('APP_NAME','Website'));
$meta_desc  = $meta_desc ?? ($settings['tagline'] ?? '');
$meta_img   = $meta_img ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($meta_title) ?></title>
  <meta name="description" content="<?= e($meta_desc) ?>">
  <meta property="og:title" content="<?= e($meta_title) ?>">
  <meta property="og:description" content="<?= e($meta_desc) ?>">
  <meta property="og:url" content="<?= e(current_url()) ?>">
  <?php if ($meta_img): ?><meta property="og:image" content="<?= e($meta_img) ?>"><?php endif; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="<?= e(asset('assets/favicon.svg')) ?>">
  <link rel="stylesheet" href="<?= e(asset('assets/app.css')) ?>">
</head>
<body>
