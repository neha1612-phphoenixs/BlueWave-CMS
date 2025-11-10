<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

startSession();

echo "<h2>Session Test</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Status: " . (session_status() === PHP_SESSION_ACTIVE ? "Active" : "Not Active") . "\n";
echo "\nSession Data:\n";
print_r($_SESSION);
echo "\n\nIs Authenticated: " . (isAuthenticated() ? "YES" : "NO") . "\n";
echo "Current User: ";
print_r(currentUser());
echo "</pre>";

if (isset($_GET['set'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['test'] = 'Session is working!';
    echo "<p style='color: green;'>Session variables set! Refresh the page.</p>";
}

echo "<p><a href='?set=1'>Set Test Session Variables</a></p>";
echo "<p><a href='login.php'>Go to Login</a></p>";
echo "<p><a href='index.php'>Go to Admin Dashboard</a></p>";
?>

