<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getPDO();

echo "<h2>Database User Check</h2>";

// Check all users
$users = $pdo->query('SELECT id, username, email, role, password FROM users')->fetchAll();

echo "<h3>Users in Database:</h3>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Password Hash (first 20 chars)</th></tr>";

foreach ($users as $user) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($user['id']) . "</td>";
    echo "<td>" . htmlspecialchars($user['username']) . "</td>";
    echo "<td>" . htmlspecialchars($user['email']) . "</td>";
    echo "<td>" . htmlspecialchars($user['role']) . "</td>";
    echo "<td>" . htmlspecialchars(substr($user['password'], 0, 20)) . "...</td>";
    echo "</tr>";
}
echo "</table>";

// Test password verification
echo "<h3>Password Verification Test:</h3>";
$testPasswords = ['Admin@123', 'admin@123', 'Admin123', 'admin123'];

foreach ($users as $user) {
    echo "<p><strong>Testing for user: " . htmlspecialchars($user['email']) . "</strong></p>";
    foreach ($testPasswords as $testPwd) {
        $result = password_verify($testPwd, $user['password']);
        $status = $result ? "✅ MATCH" : "❌ No match";
        echo "<p>Password: '<strong>$testPwd</strong>' - $status</p>";
    }
    echo "<hr>";
}

// Create a new admin user if needed
echo "<h3>Create New Admin User:</h3>";
echo "<form method='post'>";
echo "<p>Email: <input type='email' name='new_email' value='admin@example.com' required></p>";
echo "<p>Password: <input type='password' name='new_password' value='Admin@123' required></p>";
echo "<p>Username: <input type='text' name='new_username' value='admin' required></p>";
echo "<p><button type='submit' name='create_user'>Create/Update User</button></p>";
echo "</form>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_user'])) {
    $email = trim($_POST['new_email']);
    $password = trim($_POST['new_password']);
    $username = trim($_POST['new_username']);
    
    if ($email && $password && $username) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Check if user exists
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update existing user
            $stmt = $pdo->prepare('UPDATE users SET username = :username, password = :password, role = "Super Admin" WHERE email = :email');
            $stmt->execute([
                ':username' => $username,
                ':password' => $hashedPassword,
                ':email' => $email
            ]);
            echo "<p style='color: green;'>✅ User updated successfully!</p>";
        } else {
            // Create new user
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, "Super Admin")');
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $hashedPassword
            ]);
            echo "<p style='color: green;'>✅ User created successfully!</p>";
        }
        
        echo "<p><strong>New password hash:</strong> " . htmlspecialchars($hashedPassword) . "</p>";
        echo "<p><strong>Test verification:</strong> " . (password_verify($password, $hashedPassword) ? "✅ Works!" : "❌ Failed") . "</p>";
    }
}
?>

