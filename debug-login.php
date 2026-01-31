<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

echo "<h1>🔍 Login Debug Information</h1>";
echo "<hr>";

// Step 1: Database Connection
echo "<h2>Step 1: Database Connection</h2>";
try {
    $pdo = Database::pdo();
    echo "<div style='background: #e8f5e9; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "✓ Database connected successfully";
    echo "</div>";
} catch (Exception $e) {
    echo "<div style='background: #ffebee; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "✗ Database Error: " . htmlspecialchars($e->getMessage());
    echo "</div>";
    exit;
}

// Step 2: Check Admin User
echo "<h2>Step 2: Admin User in Database</h2>";
$stmt = $pdo->prepare("SELECT id, email, name, status, password_hash FROM users WHERE email = 'admin@demo.com'");
$stmt->execute();
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin) {
    echo "<div style='background: #e8f5e9; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "✓ Admin user found<br>";
    echo "<pre>";
    echo "ID: " . $admin['id'] . "\n";
    echo "Email: " . $admin['email'] . "\n";
    echo "Name: " . $admin['name'] . "\n";
    echo "Status: " . $admin['status'] . "\n";
    echo "Password Hash: " . substr($admin['password_hash'], 0, 20) . "...\n";
    echo "</pre>";
} else {
    echo "<div style='background: #ffebee; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "✗ Admin user NOT found in database";
    echo "</div>";
}

// Step 3: Test Password Verification
echo "<h2>Step 3: Password Verification</h2>";
if ($admin) {
    $testPassword = 'Admin@12345';
    $verified = password_verify($testPassword, $admin['password_hash']);
    
    if ($verified) {
        echo "<div style='background: #e8f5e9; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "✓ Password verification: SUCCESS<br>";
        echo "Password 'Admin@12345' matches the hash";
        echo "</div>";
    } else {
        echo "<div style='background: #ffebee; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "✗ Password verification: FAILED<br>";
        echo "Password 'Admin@12345' does NOT match the hash";
        echo "</div>";
    }
}

// Step 4: Session Check
echo "<h2>Step 4: Session Information</h2>";
echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "Session ID: " . session_id() . "<br>";
echo "CSRF Token exists: " . (isset($_SESSION['csrf']) ? "Yes (" . substr($_SESSION['csrf'], 0, 10) . "...)" : "No") . "<br>";
echo "Admin ID in session: " . (isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : "Not set") . "<br>";
echo "User ID in session: " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "Not set") . "<br>";
echo "</div>";

// Step 5: Test Login Form
echo "<h2>Step 5: Test Login Form</h2>";
echo "<form method='post' action='" . e(route('/login')) . "' style='background: #f5f5f5; padding: 20px; border-radius: 5px;'>";
echo "<p style='color: #666; font-size: 14px;'><strong>This form posts to: " . e(route('/login')) . "</strong></p>";
echo "<input type='hidden' name='_csrf' value='" . e(csrf_token()) . "'>";
echo "<div style='margin: 15px 0;'>";
echo "  <label style='display: block; margin-bottom: 5px;'><strong>Email:</strong></label>";
echo "  <input type='email' name='email' value='admin@demo.com' style='padding: 10px; width: 100%; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;' required>";
echo "</div>";
echo "<div style='margin: 15px 0;'>";
echo "  <label style='display: block; margin-bottom: 5px;'><strong>Password:</strong></label>";
echo "  <input type='password' name='password' value='Admin@12345' style='padding: 10px; width: 100%; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;' required>";
echo "</div>";
echo "<button type='submit' style='padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;'>Test Login</button>";
echo "</form>";

// Step 6: Router Check
echo "<h2>Step 6: Router Configuration</h2>";
echo "<div style='background: #fff3e0; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<strong>Route Info:</strong><br>";
echo "base_path(): " . base_path() . "<br>";
echo "route('/login'): " . route('/login') . "<br>";
echo "route('/user/dashboard'): " . route('/user/dashboard') . "<br>";
echo "admin_url('index.php'): " . admin_url('index.php') . "<br>";
echo "</div>";

// Step 7: All Users in Database
echo "<h2>Step 7: All Users in Database</h2>";
echo "<div style='background: #f5f5f5; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
$stmt = $pdo->query("SELECT id, email, name, status FROM users ORDER BY id");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($rows) > 0) {
    echo "Total users: " . count($rows) . "<br>";
    echo "<table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>";
    echo "<tr style='background: #ddd;'><th style='padding: 8px; text-align: left;'>ID</th><th style='padding: 8px; text-align: left;'>Email</th><th style='padding: 8px; text-align: left;'>Name</th><th style='padding: 8px; text-align: left;'>Status</th></tr>";
    foreach ($rows as $row) {
        echo "<tr style='border-bottom: 1px solid #ccc;'>";
        echo "<td style='padding: 8px;'>" . $row['id'] . "</td>";
        echo "<td style='padding: 8px;'>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td style='padding: 8px;'>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td style='padding: 8px;'>" . $row['status'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "✗ No users found in database";
}
echo "</div>";

?>
