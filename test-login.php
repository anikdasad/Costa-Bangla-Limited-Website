<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

echo "<h2>Login Test Diagnostics</h2>";

try {
    $pdo = Database::pdo();
    echo "<div style='background: #e8f5e9; padding: 20px; margin: 10px 0; border-radius: 5px;'>";
    echo "<strong>✓ Database Connected</strong>";
    echo "</div>";
    
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT id, email, name, status, password_hash FROM users WHERE email = 'admin@demo.com' LIMIT 1");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "<div style='background: #e8f5e9; padding: 20px; margin: 10px 0; border-radius: 5px;'>";
        echo "<strong>✓ Admin User Found</strong><br>";
        echo "ID: " . $admin['id'] . "<br>";
        echo "Email: " . $admin['email'] . "<br>";
        echo "Name: " . $admin['name'] . "<br>";
        echo "Status: " . $admin['status'] . "<br>";
        
        // Test password
        $testPass = 'Admin@12345';
        if (password_verify($testPass, $admin['password_hash'])) {
            echo "<strong style='color: green;'>✓ Password Verification: SUCCESS</strong>";
        } else {
            echo "<strong style='color: red;'>✗ Password Verification: FAILED</strong>";
        }
        echo "</div>";
    } else {
        echo "<div style='background: #ffebee; padding: 20px; margin: 10px 0; border-radius: 5px;'>";
        echo "<strong>✗ Admin User NOT Found</strong><br>";
        echo "Email: admin@demo.com not in database";
        echo "</div>";
    }
    
    echo "<hr>";
    echo "<h3>All Users in Database:</h3>";
    $stmt = $pdo->query("SELECT id, email, name, status FROM users ORDER BY id");
    echo "<pre>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: " . $row['id'] . " | Email: " . $row['email'] . " | Name: " . $row['name'] . " | Status: " . $row['status'] . "\n";
    }
    echo "</pre>";
    
    echo "<hr>";
    echo "<h3>Test Login Form:</h3>";
    echo "<form method='post' action='" . route('/login') . "'>";
    echo "<input type='hidden' name='_csrf' value='" . csrf_token() . "'>";
    echo "<div style='margin: 10px 0;'>";
    echo "  <label>Email:</label><br>";
    echo "  <input type='email' name='email' value='admin@demo.com' style='padding: 8px; width: 300px;'>";
    echo "</div>";
    echo "<div style='margin: 10px 0;'>";
    echo "  <label>Password:</label><br>";
    echo "  <input type='password' name='password' value='Admin@12345' style='padding: 8px; width: 300px;'>";
    echo "</div>";
    echo "<button type='submit' style='padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer;'>Test Login</button>";
    echo "</form>";
    
} catch (Exception $e) {
    echo "<div style='background: #ffebee; padding: 20px; margin: 10px 0; border-radius: 5px;'>";
    echo "<strong>✗ Error:</strong><br>";
    echo htmlspecialchars($e->getMessage());
    echo "</div>";
}
?>
