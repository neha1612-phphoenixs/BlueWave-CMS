<?php
/**
 * Database Connection Test Script
 * This will help diagnose the connection issue
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Connection Test</h2>";

// Test 1: Try localhost
echo "<h3>Test 1: Connecting to localhost...</h3>";
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=cms_db", "root", "");    echo "✅ SUCCESS: Connected to localhost<br>";
    $pdo = null;
} catch (PDOException $e) {
    echo "❌ FAILED: " . $e->getMessage() . "<br>";
}

// Test 2: Try 127.0.0.1
echo "<h3>Test 2: Connecting to 127.0.0.1...</h3>";
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=cms_db;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo "✅ SUCCESS: Connected to 127.0.0.1<br>";
    $pdo = null;
} catch (PDOException $e) {
    echo "❌ FAILED: " . $e->getMessage() . "<br>";
}

// Test 3: Try with port 3306
echo "<h3>Test 3: Connecting to localhost:3306...</h3>";
try {
    $pdo = new PDO('mysql:host=localhost;port=3306;dbname=cms_db;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo "✅ SUCCESS: Connected to localhost:3306<br>";
    $pdo = null;
} catch (PDOException $e) {
    echo "❌ FAILED: " . $e->getMessage() . "<br>";
}

// Test 4: Try with socket (XAMPP default)
echo "<h3>Test 4: Connecting with socket...</h3>";
$socket = 'C:/xampp/mysql/mysql.sock';
if (file_exists($socket)) {
    try {
        $pdo = new PDO('mysql:unix_socket=' . $socket . ';dbname=cms_db;charset=utf8mb4', 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        echo "✅ SUCCESS: Connected with socket<br>";
        $pdo = null;
    } catch (PDOException $e) {
        echo "❌ FAILED: " . $e->getMessage() . "<br>";
    }
} else {
    echo "⚠️ Socket file not found at: $socket<br>";
}

// Test 5: Check if MySQL extension is loaded
echo "<h3>Test 5: PHP Extensions...</h3>";
if (extension_loaded('pdo_mysql')) {
    echo "✅ PDO MySQL extension is loaded<br>";
} else {
    echo "❌ PDO MySQL extension is NOT loaded<br>";
}

if (extension_loaded('mysqli')) {
    echo "✅ MySQLi extension is loaded<br>";
} else {
    echo "❌ MySQLi extension is NOT loaded<br>";
}

// Test 6: Try without database name (just test connection)
echo "<h3>Test 6: Testing connection without database...</h3>";
try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo "✅ SUCCESS: Can connect to MySQL server<br>";
    
    // List databases
    $stmt = $pdo->query('SHOW DATABASES');
    $databases = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Available databases: " . implode(', ', $databases) . "<br>";
    
    if (in_array('cms_db', $databases)) {
        echo "✅ cms_db database exists<br>";
    } else {
        echo "❌ cms_db database does NOT exist<br>";
    }
    
    $pdo = null;
} catch (PDOException $e) {
    echo "❌ FAILED: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<p><strong>Please share the results above so we can fix the connection issue.</strong></p>";
?>

