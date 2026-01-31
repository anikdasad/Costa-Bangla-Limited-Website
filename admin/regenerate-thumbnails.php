<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/helpers.php';

// Admin check
if (empty($_SESSION['admin_id'])) {
    redirect(route('/login'));
}

$types = [
    'service' => [640, 360],
    'client'  => [400, 400],
    'post'    => [1200, 628],
];

$errors = [];
$results = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        if (!function_exists('imagecreatetruecolor')) {
            $errors[] = 'GD extension is not available. Enable PHP GD to regenerate thumbnails.';
        } else {
            foreach ($types as $type => [$w, $h]) {
                $dir = __DIR__ . '/../uploads/' . $type;
                if (!is_dir($dir)) {
                    $results[$type] = ['skipped' => 'directory missing'];
                    continue;
                }

                $files = scandir($dir);
                $ok = 0; $failed = 0; $processed = 0;

                foreach ($files as $file) {
                    if ($file === '.' || $file === '..') continue;
                    $full = $dir . '/' . $file;
                    if (!is_file($full)) continue;

                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    if (!in_array($ext, ['jpg','jpeg','png','gif','webp'])) continue;

                    // If this is an original (contains _orig), create thumb by removing _orig
                    if (preg_match('/_orig\./', $file)) {
                        $thumb_name = preg_replace('/_orig\./', '.', $file);
                        $thumb_path = $dir . '/' . $thumb_name;
                        $processed++;
                        $s = $full; $d = $thumb_path;
                        if (create_cropped_thumbnail($s, $d, $w, $h)) { $ok++; } else { $failed++; }
                        continue;
                    }

                    // Otherwise, treat this file as potential original; create backup _orig if not exists and regenerate into current filename
                    $orig_candidate = $dir . '/' . preg_replace('/\.[^.]+$/', '_orig$0', $file);
                    if (!file_exists($orig_candidate)) {
                        // copy current file to backup original
                        if (!copy($full, $orig_candidate)) {
                            $failed++; $processed++; continue;
                        }
                    }
                    $processed++;
                    $s = $orig_candidate; $d = $full;
                    if (create_cropped_thumbnail($s, $d, $w, $h)) { $ok++; } else { $failed++; }
                }

                $results[$type] = ['processed' => $processed, 'ok' => $ok, 'failed' => $failed];
            }
        }
    }
}

// Page output
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Regenerate Thumbnails - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>🔁 Regenerate Thumbnails</h1>
    <p class="text-muted">This will scan the <code>/uploads/{service,client,post}</code> folders and recreate cropped thumbnails for card sizes. Originals will be preserved as <code>*_orig.ext</code> backups.</p>

    <?php if ($errors): ?>
        <?php foreach ($errors as $err): ?>
            <div class="alert alert-danger"><?= e($err) ?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="card mb-3" style="max-width: 720px;">
        <div class="card-body">
            <form method="post">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <p>Server checks:</p>
                <ul>
                    <li>PHP GD: <strong><?= function_exists('imagecreatetruecolor') ? 'Available' : 'Not available' ?></strong></li>
                    <li>upload_max_filesize: <strong><?= e(ini_get('upload_max_filesize')) ?></strong></li>
                    <li>post_max_size: <strong><?= e(ini_get('post_max_size')) ?></strong></li>
                    <li>Memory limit: <strong><?= e(ini_get('memory_limit')) ?></strong></li>
                </ul>
                <button class="btn btn-danger" type="submit" onclick="return confirm('Are you sure? This will regenerate thumbnails and may overwrite current thumbnails.')">Run Regeneration</button>
                <a href="<?= admin_url('index.php') ?>" class="btn btn-secondary ms-2">Cancel</a>
            </form>
        </div>
    </div>

    <?php if ($results): ?>
        <h4>Results</h4>
        <table class="table table-sm">
            <thead><tr><th>Type</th><th>Processed</th><th>OK</th><th>Failed</th></tr></thead>
            <tbody>
                <?php foreach ($results as $type => $r): ?>
                    <tr>
                        <td><?= e($type) ?></td>
                        <td><?= e($r['processed'] ?? '0') ?></td>
                        <td><?= e($r['ok'] ?? '0') ?></td>
                        <td><?= e($r['failed'] ?? '0') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <hr>
    <a href="<?= admin_url('manage-services.php') ?>" class="btn btn-outline-secondary">← Back to Manage Services</a>
</div>
</body>
</html>
