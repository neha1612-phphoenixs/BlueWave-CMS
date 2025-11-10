<?php
/**
 * Global configuration for the CMS application.
 * Update the constants below to match your local database credentials.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'cms_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application-wide settings
define('APP_NAME', 'BlueWave CMS');
define('APP_URL', 'http://localhost/CMS'); // Adjust if deploying in a different directory/environment
define('BASE_PATH', '/CMS'); // Base path for internal links

// File upload settings
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_BASE_URL', APP_URL . '/uploads/');

/**
 * Create and return a PDO instance for database operations.
 *
 * @return PDO
 */
function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        // Try multiple connection methods for XAMPP compatibility
        // Test 1 showed localhost without port works, so try that first
        $connectionMethods = [
            sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET),
            sprintf('mysql:host=%s;port=3307;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET),
            sprintf('mysql:host=127.0.0.1;port=3307;dbname=%s;charset=%s', DB_NAME, DB_CHARSET),
        ];

        // Try socket connection if on Windows XAMPP
        $socketPath = 'C:/xampp/mysql/mysql.sock';
        if (file_exists($socketPath)) {
            $connectionMethods[] = sprintf('mysql:unix_socket=%s;dbname=%s;charset=%s', $socketPath, DB_NAME, DB_CHARSET);
        }

        $lastError = null;
        foreach ($connectionMethods as $dsn) {
            try {
                $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                // Connection successful, break the loop
                break;
            } catch (PDOException $e) {
                $lastError = $e;
                $pdo = null;
                // Continue to next connection method
            }
        }

        if ($pdo === null) {
            die('Database connection failed: ' . ($lastError ? $lastError->getMessage() : 'All connection methods failed. Please run test_db.php to diagnose.'));
        }
    }

    return $pdo;
}

/**
 * Start a PHP session if none has been started.
 *
 * @return void
 */
function startSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

