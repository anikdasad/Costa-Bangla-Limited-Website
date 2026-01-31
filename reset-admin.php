<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

try {
    $pdo = Database::pdo();
    
    // Create a fresh bcrypt hash for Admin@12345
    $password = 'Admin@12345';
    $newHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
    
    // Update admin user with new password hash
    $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, updated_at = NOW() WHERE email = 'admin@demo.com'");
    $stmt->execute([$newHash]);
    
    echo "<h1>✅ Admin Password Reset Complete!</h1>";
    echo "<div style='background: #e8f5e9; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<p><strong>Email:</strong> admin@demo.com</p>";
    echo "<p><strong>Password:</strong> Admin@12345</p>";
    echo "</div>";
    
    echo "<p><a href='" . route('/login') . "' style='display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 4px;'>Go to Login →</a></p>";
    
    // Verify password works
    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE email = 'admin@demo.com'");
    $stmt->execute();
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password_hash'])) {
        echo "<div style='background: #e3f2fd; padding: 10px; border-radius: 4px; margin-top: 20px;'>";
        echo "✓ Password verification: <strong>SUCCESS</strong>";
        echo "</div>";
    } else {
        echo "<div style='background: #ffebee; padding: 10px; border-radius: 4px; margin-top: 20px;'>";
        echo "✗ Password verification: <strong>FAILED</strong>";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background: #ffebee; padding: 20px; border-radius: 8px;'>";
    echo "<strong>Error:</strong> " . htmlspecialchars($e->getMessage());
    echo "</div>";
}
?>
