<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 2rem; }
        .setup-box { max-width: 700px; margin: 0 auto; }
        pre { background: #f5f5f5; padding: 1rem; border-radius: 8px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="setup-box">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">🔧 Admin Account Setup</h4>
            </div>
            <div class="card-body">
                <?php
                try {
                    $pdo = Database::pdo();
                    
                    echo "<h5 class='mb-3'>Database Diagnostics</h5>";
                    echo "<div class='alert alert-info'>";
                    
                    // Check existing columns
                    echo "<strong>1. Checking database structure...</strong><br>";
                    $stmt = $pdo->query("DESCRIBE users");
                    $columns = [];
                    $columnInfo = [];
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $columns[] = $row['Field'];
                        $columnInfo[$row['Field']] = $row;
                    }
                    
                    echo "Current columns: " . implode(", ", $columns) . "<br><br>";
                    
                    // Add missing columns
                    echo "<strong>2. Adding missing columns...</strong><br>";
                    
                    if (!in_array('name', $columns)) {
                        $pdo->exec("ALTER TABLE users ADD COLUMN name VARCHAR(190) DEFAULT NULL AFTER password_hash");
                        echo "✓ Added 'name' column<br>";
                    } else {
                        echo "✓ 'name' column already exists<br>";
                    }
                    
                    if (!in_array('status', $columns)) {
                        $pdo->exec("ALTER TABLE users ADD COLUMN status ENUM('active','inactive') NOT NULL DEFAULT 'active' AFTER name");
                        echo "✓ Added 'status' column<br>";
                    } else {
                        echo "✓ 'status' column already exists<br>";
                    }
                    
                    if (!in_array('updated_at', $columns)) {
                        $pdo->exec("ALTER TABLE users ADD COLUMN updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER created_at");
                        echo "✓ Added 'updated_at' column<br>";
                    } else {
                        echo "✓ 'updated_at' column already exists<br>";
                    }
                    
                    echo "<br><strong>3. Setting up admin user...</strong><br>";
                    
                    // Check if admin exists
                    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = 'admin@demo.com'");
                    $stmt->execute();
                    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($admin) {
                        echo "Admin user found (ID: " . $admin['id'] . ")<br>";
                    } else {
                        echo "Admin user NOT found. Creating...<br>";
                        $passwordHash = '$2y$10$T6YiwueUFVQLPO6QFq4d8eE4ciA3qjLxQGzdGjo3rJ1VfJymkVlQm';
                        $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, name, status, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
                        $stmt->execute(['admin@demo.com', $passwordHash, 'Administrator', 'active']);
                        echo "✓ Admin user created<br>";
                    }
                    
                    // Update admin details
                    $stmt = $pdo->prepare("UPDATE users SET name = ?, status = ?, updated_at = NOW() WHERE email = 'admin@demo.com'");
                    $stmt->execute(['Administrator', 'active']);
                    echo "✓ Admin details updated<br>";
                    
                    echo "<br><strong>4. Verifying admin account...</strong><br>";
                    $stmt = $pdo->prepare("SELECT id, email, name, status, password_hash FROM users WHERE email = 'admin@demo.com'");
                    $stmt->execute();
                    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($admin) {
                        echo "<pre>";
                        echo "✓ Email: " . $admin['email'] . "\n";
                        echo "✓ Name: " . $admin['name'] . "\n";
                        echo "✓ Status: " . $admin['status'] . "\n";
                        echo "✓ ID: " . $admin['id'] . "\n";
                        echo "✓ Password Hash: " . substr($admin['password_hash'], 0, 20) . "...\n";
                        echo "</pre>";
                        
                        // Test password verification
                        echo "<br><strong>5. Testing password...</strong><br>";
                        $testPassword = 'Admin@12345';
                        if (password_verify($testPassword, $admin['password_hash'])) {
                            echo "<div class='alert alert-success'>✓ Password verification WORKS!</div>";
                        } else {
                            echo "<div class='alert alert-danger'>✗ Password verification FAILED</div>";
                        }
                    } else {
                        echo "<div class='alert alert-danger'>✗ Admin user not found after setup!</div>";
                    }
                    
                    echo "</div>";
                    
                    echo "<div class='alert alert-success mt-3'>";
                    echo "<strong>✅ Setup Complete!</strong><br>";
                    echo "Login credentials:<br>";
                    echo "<code>Email: admin@demo.com</code><br>";
                    echo "<code>Password: Admin@12345</code><br>";
                    echo "</div>";
                    
                    echo "<div class='mt-4'>";
                    echo "<a href='" . route('/login') . "' class='btn btn-primary'>Go to Login</a> ";
                    echo "<a href='" . route('/') . "' class='btn btn-secondary'>Go to Home</a>";
                    echo "</div>";
                    
                } catch (Exception $e) {
                    echo "<div class='alert alert-danger'>";
                    echo "<strong>❌ Error:</strong><br>";
                    echo htmlspecialchars($e->getMessage());
                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>
