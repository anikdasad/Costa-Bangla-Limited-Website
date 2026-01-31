<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

header('Content-Type: application/json');

try {
    $pdo = Database::pdo();
    
    $results = [];
    
    // Check existing columns
    $stmt = $pdo->query("DESCRIBE users");
    $columns = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $columns[] = $row['Field'];
    }
    
    // Add name column if missing
    if (!in_array('name', $columns)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN name VARCHAR(190) DEFAULT NULL AFTER password_hash");
        $results[] = "✓ Added 'name' column";
    } else {
        $results[] = "ℹ 'name' column already exists";
    }
    
    // Add status column if missing
    if (!in_array('status', $columns)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN status ENUM('active','inactive') NOT NULL DEFAULT 'active' AFTER name");
        $results[] = "✓ Added 'status' column";
    } else {
        $results[] = "ℹ 'status' column already exists";
    }
    
    // Add updated_at column if missing
    if (!in_array('updated_at', $columns)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER created_at");
        $results[] = "✓ Added 'updated_at' column";
    } else {
        $results[] = "ℹ 'updated_at' column already exists";
    }
    
    // Update admin user
    $stmt = $pdo->prepare("UPDATE users SET name = ?, status = ?, updated_at = NOW() WHERE email = ?");
    $stmt->execute(['Administrator', 'active', 'admin@demo.com']);
    $results[] = "✓ Admin user updated";
    
    // Verify
    $stmt = $pdo->prepare("SELECT id, email, name, status FROM users WHERE email = 'admin@demo.com'");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        $results[] = "✓ Admin verified: " . $admin['email'] . " (" . $admin['name'] . ")";
    }
    
    echo json_encode([
        'success' => true,
        'message' => implode("\n", $results)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
