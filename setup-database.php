<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

echo "================================\n";
echo "Database Schema Update Script\n";
echo "================================\n\n";

try {
    $pdo = Database::pdo();
    
    echo "1. Adding missing columns to users table...\n";
    
    // Add name column
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN name VARCHAR(190) DEFAULT NULL AFTER password_hash");
        echo "   ✓ Added 'name' column\n";
    } catch (Exception $e) {
        echo "   ℹ 'name' column may already exist\n";
    }
    
    // Add status column
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN status ENUM('active','inactive') NOT NULL DEFAULT 'active' AFTER name");
        echo "   ✓ Added 'status' column\n";
    } catch (Exception $e) {
        echo "   ℹ 'status' column may already exist\n";
    }
    
    // Add updated_at column
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER created_at");
        echo "   ✓ Added 'updated_at' column\n";
    } catch (Exception $e) {
        echo "   ℹ 'updated_at' column may already exist\n";
    }
    
    echo "\n2. Updating admin user data...\n";
    $stmt = $pdo->prepare("UPDATE users SET name = ?, status = ?, updated_at = NOW() WHERE email = ?");
    $stmt->execute(['Administrator', 'active', 'admin@demo.com']);
    echo "   ✓ Admin user updated\n";
    
    echo "\n3. Verifying admin user...\n";
    $stmt = $pdo->prepare("SELECT id, email, name, status FROM users WHERE email = 'admin@demo.com'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "   ✓ Admin account found!\n";
        echo "   - Email: " . $admin['email'] . "\n";
        echo "   - Name: " . $admin['name'] . "\n";
        echo "   - Status: " . $admin['status'] . "\n";
    } else {
        echo "   ✗ Admin account not found\n";
    }
    
    echo "\n================================\n";
    echo "✅ Database update completed!\n";
    echo "================================\n\n";
    echo "You can now log in with:\n";
    echo "  Email: admin@demo.com\n";
    echo "  Password: Admin@12345\n\n";
    echo "Location: http://localhost/cbl_site/admin/login.php\n";
    
} catch (Exception $e) {
    echo "\n❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
