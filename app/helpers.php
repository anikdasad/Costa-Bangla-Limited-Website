<?php
declare(strict_types=1);

function load_env(string $path): void {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        if (!str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v);
        $v = trim($v, "\"'");
        $_ENV[$k] = $v;
    }
}

function env(string $key, $default = null) {
    return $_ENV[$key] ?? $default;
}

// Base path of the project inside htdocs (e.g., "/cbl_site"), empty string if at domain root.
function base_path(): string {
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $base = rtrim(str_replace('\\', '/', dirname($script)), '/');
    // Normalize: if called from admin subfolder, strip trailing /admin to keep base consistent
    if (preg_match('#/admin$#', $base)) {
        $base = preg_replace('#/admin$#', '', $base);
    }
    if ($base === '' || $base === '.' || $base === '/') return '';
    return $base;
}

// URL for routes handled by index.php (works without .htaccess rewrite)
function route(string $path = '/'): string {
    $base = base_path();
    $path = '/' . ltrim($path, '/');
    if ($path === '/' || $path === '/index.php') {
        return $base . '/index.php';
    }
    return $base . '/index.php' . $path;
}

// URL for static files (assets, uploads, etc.)
function asset(string $path): string {
    $base = base_path();
    return $base . '/' . ltrim($path, '/');
}

// URL for admin PHP pages
function admin_url(string $path = ''): string {
    $base = base_path();
    $path = ltrim($path, '/');
    if ($path === '') return $base . '/admin/';
    return $base . '/admin/' . $path;
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never {
    header("Location: " . $path);
    exit;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): bool {
    $token = $_POST['_csrf'] ?? '';
    if (!$token || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        return false;
    }
    return true;
}

function current_url(): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $uri  = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    return $scheme . '://' . $host . $uri;
}

function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    return $text ?: 'item';
}

function rate_limit(string $key, int $max, int $windowSeconds): bool {
    // returns true if allowed
    $now = time();
    $_SESSION['rl'] ??= [];
    $bucket = $_SESSION['rl'][$key] ?? ['count' => 0, 'reset' => $now + $windowSeconds];
    if ($now > $bucket['reset']) {
        $bucket = ['count' => 0, 'reset' => $now + $windowSeconds];
    }
    $bucket['count']++;
    $_SESSION['rl'][$key] = $bucket;
    return $bucket['count'] <= $max;
}

// Image Helper Functions

/**
 * Create a cropped thumbnail (center-crop) from source to destination.
 */
function create_cropped_thumbnail(string $src, string $dst, int $dst_w, int $dst_h): bool {
    if (!file_exists($src)) return false;
    [$sw, $sh, $type] = getimagesize($src);
    if (!$sw || !$sh) return false;

    // Create source image
    switch ($type) {
        case IMAGETYPE_JPEG: $src_img = imagecreatefromjpeg($src); break;
        case IMAGETYPE_PNG:  $src_img = imagecreatefrompng($src); break;
        case IMAGETYPE_GIF:  $src_img = imagecreatefromgif($src); break;
        case IMAGETYPE_WEBP: $src_img = imagecreatefromwebp($src); break;
        default:
            // fallback to imagecreatefromstring
            $data = file_get_contents($src);
            $src_img = imagecreatefromstring($data);
    }
    if (!$src_img) return false;

    // Calculate crop box (center-crop to match destination aspect ratio)
    $src_aspect = $sw / $sh;
    $dst_aspect = $dst_w / $dst_h;

    if ($src_aspect > $dst_aspect) {
        // source is wider — crop width
        $crop_h = $sh;
        $crop_w = (int)round($sh * $dst_aspect);
        $src_x = (int)round(($sw - $crop_w) / 2);
        $src_y = 0;
    } else {
        // source is taller — crop height
        $crop_w = $sw;
        $crop_h = (int)round($sw / $dst_aspect);
        $src_x = 0;
        $src_y = (int)round(($sh - $crop_h) / 2);
    }

    $dst_img = imagecreatetruecolor($dst_w, $dst_h);
    // Preserve PNG transparency
    imagealphablending($dst_img, false);
    imagesavealpha($dst_img, true);

    if (!imagecopyresampled($dst_img, $src_img, 0, 0, $src_x, $src_y, $dst_w, $dst_h, $crop_w, $crop_h)) {
        imagedestroy($src_img);
        imagedestroy($dst_img);
        return false;
    }

    // Determine output format from destination extension
    $ext = strtolower(pathinfo($dst, PATHINFO_EXTENSION));
    $ok = false;
    switch ($ext) {
        case 'jpg': case 'jpeg': $ok = imagejpeg($dst_img, $dst, 85); break;
        case 'png': $ok = imagepng($dst_img, $dst); break;
        case 'gif': $ok = imagegif($dst_img, $dst); break;
        case 'webp': $ok = (function_exists('imagewebp') ? imagewebp($dst_img, $dst, 85) : imagejpeg($dst_img, $dst, 85)); break;
        default: $ok = imagejpeg($dst_img, $dst, 85); break;
    }

    imagedestroy($src_img);
    imagedestroy($dst_img);
    return (bool)$ok;
}

/**
 * Upload an image, generate a center-cropped thumbnail sized for the card type,
 * and return the public path to the thumbnail (store that in DB).
 *
 * Note: PHP's upload_max_filesize/post_max_size still limit the max accepted file size.
 */
function upload_image(array $file, string $type = 'general', ?int $targetW = null, ?int $targetH = null): ?string {
    // $type: 'service', 'client', 'post', 'general'
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    // Allowed extensions
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) {
        return null;
    }

    // Max file size: 50MB (note: server php.ini may still limit uploads)
    if ($file['size'] > 50 * 1024 * 1024) {
        return null;
    }

    // Create uploads directory
    $uploads_dir = __DIR__ . '/../uploads/' . $type;
    if (!is_dir($uploads_dir)) {
        mkdir($uploads_dir, 0755, true);
    }

    // Generate unique filename for original
    $basename = uniqid('img_', true);
    $orig_name = $basename . '_orig.' . $ext;
    $orig_path = $uploads_dir . '/' . $orig_name;

    // Move uploaded file to originals
    if (!move_uploaded_file($file['tmp_name'], $orig_path)) {
        return null;
    }

    // Choose target dimensions by type if not explicitly provided
    $defaults = [
        'service' => [640, 360], // 16:9 card
        'client'  => [400, 400], // 1:1 logo square
        'post'    => [1200, 628], // typical social share
        'general' => [800, 600]
    ];
    [$w, $h] = $defaults[$type] ?? $defaults['general'];
    if (is_int($targetW) && is_int($targetH)) {
        $w = $targetW; $h = $targetH;
    }

    // Create thumbnail file
    $thumb_name = $basename . '.' . $ext; // thumb keeps normal name
    $thumb_path = $uploads_dir . '/' . $thumb_name;

    $created = create_cropped_thumbnail($orig_path, $thumb_path, $w, $h);

    // If thumbnail failed, fallback to original
    if (!$created) {
        // Use original (public path)
        return 'uploads/' . $type . '/' . $orig_name;
    }

    // Set permissions
    @chmod($thumb_path, 0644);

    // Return the public path to thumbnail (store in DB)
    return 'uploads/' . $type . '/' . $thumb_name;
}

function image_url(?string $path = null): string {
    if (!$path) {
        return asset('assets/placeholder.png');
    }
    
    // Check if file exists
    $full_path = __DIR__ . '/../' . $path;
    if (file_exists($full_path)) {
        return asset($path);
    }
    
    // If path points to a thumb name but the file doesn't exist, try replacing thumb prefix with orig
    $dir = dirname($full_path);
    $name = basename($full_path);
    $orig_candidate = $dir . '/' . preg_replace('/^(thumb_|)/', '', $name);
    if (file_exists($orig_candidate)) {
        return asset(substr($orig_candidate, strlen(__DIR__ . '/..') + 1));
    }

    // Return placeholder if image doesn't exist
    return asset('assets/placeholder.png');
}

function delete_image(?string $path = null): bool {
    if (!$path) {
        return false;
    }

    $full_path = __DIR__ . '/../' . $path;
    $deleted = false;

    if (file_exists($full_path)) {
        $deleted = unlink($full_path) || $deleted;
    }

    // Also attempt to delete original and thumb variants using naming conventions
    $dir = dirname($full_path);
    $name = basename($full_path);

    // original may be with _orig suffix
    $orig = $dir . '/' . preg_replace('/\.[^.]+$/', '_orig$0', $name);
    if (file_exists($orig)) {
        $deleted = unlink($orig) || $deleted;
    }

    // If deleting an original, also try removing the generated thumb
    if (str_ends_with($name, '_orig.' . pathinfo($orig, PATHINFO_EXTENSION))) {
        $thumb_candidate = $dir . '/' . preg_replace('/_orig\./', '.', $name);
        if (file_exists($thumb_candidate)) {
            $deleted = unlink($thumb_candidate) || $deleted;
        }
    }

    return $deleted;
}
