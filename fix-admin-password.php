<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

echo "<h1>🔧 Admin Password Fix</h1>";

try {
    $pdo = Database::pdo();
    
    // Generate correct bcrypt hash for 'Admin@12345'
    $password = 'Admin@12345';
    $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
    
    echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>Generating new password hash...</strong><br>";
    echo "Password: " . htmlspecialchars($password) . "<br>";
    echo "New Hash: " . substr($passwordHash, 0, 30) . "...<br>";
    echo "</div>";
    
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = 'admin@demo.com'");
    $stmt->execute();
    $existingAdmin = $stmt->fetch();
    
    if ($existingAdmin) {
        echo "<div style='background: #fff3e0; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "Admin user found. Updating password...";
        echo "</div>";
        
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, name = ?, status = ?, updated_at = NOW() WHERE email = 'admin@demo.com'");
        $stmt->execute([$passwordHash, 'Administrator', 'active']);
        
        echo "<div style='background: #e8f5e9; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "✓ Admin password updated successfully!";
        echo "</div>";
    } else {
        echo "<div style='background: #fff3e0; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "Admin user not found. Creating new admin...";
        echo "</div>";
        
        $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, name, status, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
        $stmt->execute(['admin@demo.com', $passwordHash, 'Administrator', 'active']);
        
        echo "<div style='background: #e8f5e9; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "✓ Admin user created successfully!";
        echo "</div>";
    }
    
    // Verify the password
    echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>Verifying password...</strong><br>";
    
    if (password_verify($password, $passwordHash)) {
        echo "✓ Password verification: <strong style='color: green;'>SUCCESS</strong>";
    } else {
        echo "✗ Password verification: <strong style='color: red;'>FAILED</strong>";
    }
    echo "</div>";
    
    // Show final admin details
    echo "<h2>Updated Admin Account Details</h2>";
    $stmt = $pdo->prepare("SELECT id, email, name, status, password_hash FROM users WHERE email = 'admin@demo.com'");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "<div style='background: #f5f5f5; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<strong>ID:</strong> " . $admin['id'] . "<br>";
        echo "<strong>Email:</strong> " . $admin['email'] . "<br>";
        echo "<strong>Name:</strong> " . $admin['name'] . "<br>";
        echo "<strong>Status:</strong> " . $admin['status'] . "<br>";
        echo "<strong>Password Hash:</strong> " . substr($admin['password_hash'], 0, 30) . "..." . "<br>";
        echo "</div>";
    }
    
    echo "<hr>";
    echo "<h2>✅ Setup Complete!</h2>";
    echo "<div style='background: #e8f5e9; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<p><strong>Admin Login Credentials:</strong></p>";
    echo "<p style='font-family: monospace; background: #f0f0f0; padding: 10px; border-radius: 4px;'>";
    echo "Email: <strong>admin@demo.com</strong><br>";
    echo "Password: <strong>Admin@12345</strong>";
    echo "</p>";
    echo "<p><a href='" . e(route('/login')) . "' style='display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 4px; margin-top: 10px;'>Go to Login Page →</a></p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #ffebee; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>❌ Error:</strong><br>";
    echo htmlspecialchars($e->getMessage());
    echo "</div>";
}
?>
