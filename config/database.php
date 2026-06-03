<?php
define('DB_HOST', '127.0.0.1');  // Use IP instead of 'localhost' to force TCP (avoids socket issues in MAMP)
define('DB_PORT', '8889');        // MAMP default MySQL port
define('DB_NAME', 'employee_ims');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_CHARSET', 'utf8mb4');

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Show a readable error page instead of a blank/invalid response
            http_response_code(500);
            echo '<!DOCTYPE html><html><head><title>DB Error</title>
                  <style>body{font-family:sans-serif;padding:40px;background:#fff5f5;}
                  pre{background:#fee;padding:20px;border-radius:8px;border:1px solid #fca5a5;}</style></head><body>
                  <h2>&#x274C; Database Connection Failed</h2>
                  <pre>' . htmlspecialchars($e->getMessage()) . '</pre>
                  <p><strong>Check:</strong></p><ul>
                  <li>MAMP MySQL is running</li>
                  <li><code>DB_PORT</code> in <code>config/database.php</code> — try <strong>8889</strong> or <strong>3306</strong></li>
                  <li>Database <code>employee_ims</code> exists (run <code>config/setup.sql</code> in phpMyAdmin)</li>
                  </ul></body></html>';
            exit;
        }
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->pdo;
    }
}
