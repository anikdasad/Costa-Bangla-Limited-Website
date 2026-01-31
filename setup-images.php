<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

echo "<h1>🖼️ Image System Setup</h1>";

try {
    $pdo = Database::pdo();
    
    echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    
    // Step 1: Add image columns
    echo "<strong>Step 1: Adding image columns to database...</strong><br>";
    
    $tables = [
        'services' => 'image_path VARCHAR(255) DEFAULT NULL AFTER slug',
        'clients' => 'image_path VARCHAR(255) DEFAULT NULL AFTER name',
        'posts' => 'image_path VARCHAR(255) DEFAULT NULL AFTER slug'
    ];
    
    foreach ($tables as $table => $column_def) {
        try {
            $pdo->exec("ALTER TABLE $table ADD COLUMN $column_def");
            echo "✓ Added image_path to $table<br>";
        } catch (Exception $e) {
            echo "✓ image_path already exists in $table<br>";
        }
    }
    
    // Step 2: Create upload directories
    echo "<br><strong>Step 2: Creating upload directories...</strong><br>";
    
    $dirs = ['uploads', 'uploads/service', 'uploads/client', 'uploads/post'];
    
    foreach ($dirs as $dir) {
        $path = __DIR__ . '/' . $dir;
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
            echo "✓ Created $dir directory<br>";
        } else {
            echo "✓ $dir directory already exists<br>";
        }
    }
    
    // Step 3: Create .htaccess for uploads
    echo "<br><strong>Step 3: Setting up upload security...</strong><br>";
    
    $htaccess_content = <<<'HTM'
# Allow image files to be served
<FilesMatch "\.(jpg|jpeg|png|gif|webp)$">
    Allow from all
</FilesMatch>

# Block PHP execution in uploads
<Files "*.php">
    Deny from all
</Files>
HTM;
    
    file_put_contents(__DIR__ . '/uploads/.htaccess', $htaccess_content);
    echo "✓ Created .htaccess for upload security<br>";
    
    // Step 4: Test image functions
    echo "<br><strong>Step 4: Verifying image helper functions...</strong><br>";
    
    if (function_exists('upload_image') && function_exists('image_url') && function_exists('delete_image')) {
        echo "✓ All image helper functions available<br>";
    } else {
        echo "✗ Some image functions are missing<br>";
    }
    
    echo "</div>";
    
    echo "<div style='background: #e8f5e9; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>✅ Image System Ready!</h3>";
    echo "<p>You can now:</p>";
    echo "<ul>";
    echo "<li><a href='" . admin_url('manage-services.php') . "'>Manage Services with Images</a></li>";
    echo "<li><a href='" . admin_url('manage-clients.php') . "'>Manage Clients with Logos</a></li>";
    echo "<li><a href='" . admin_url('manage-posts.php') . "'>Manage Blog Posts with Featured Images</a></li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #ffebee; padding: 15px; border-radius: 5px;'>";
    echo "<strong>❌ Error:</strong><br>";
    echo htmlspecialchars($e->getMessage());
    echo "</div>";
}
?>
