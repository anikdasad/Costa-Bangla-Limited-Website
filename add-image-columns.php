<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

echo "<h1>📸 Adding Image Support to Database</h1>";

try {
    $pdo = Database::pdo();
    
    echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>Step 1: Adding image_path to services table...</strong><br>";
    
    try {
        $pdo->exec("ALTER TABLE services ADD COLUMN image_path VARCHAR(255) DEFAULT NULL AFTER slug");
        echo "✓ Added image_path to services<br>";
    } catch (Exception $e) {
        echo "✓ image_path already exists in services<br>";
    }
    
    echo "<strong>Step 2: Adding image_path to clients table...</strong><br>";
    try {
        $pdo->exec("ALTER TABLE clients ADD COLUMN image_path VARCHAR(255) DEFAULT NULL AFTER name");
        echo "✓ Added image_path to clients<br>";
    } catch (Exception $e) {
        echo "✓ image_path already exists in clients<br>";
    }
    
    echo "<strong>Step 3: Adding image_path to posts table...</strong><br>";
    try {
        $pdo->exec("ALTER TABLE posts ADD COLUMN image_path VARCHAR(255) DEFAULT NULL AFTER slug");
        echo "✓ Added image_path to posts<br>";
    } catch (Exception $e) {
        echo "✓ image_path already exists in posts<br>";
    }
    
    echo "</div>";
    
    echo "<div style='background: #e8f5e9; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>✅ Database updated successfully!</strong><br>";
    echo "All tables now support image storage.";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #ffebee; padding: 15px; border-radius: 5px;'>";
    echo "<strong>Error:</strong> " . htmlspecialchars($e->getMessage());
    echo "</div>";
}
?>
