<?php
// ============================================
// BASE PATH (auto-detected from document root)
// ============================================
if (!defined('BASE_PATH')) {
    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    $scriptDir = str_replace('\\', '/', dirname(dirname(__FILE__)));
    $base = str_replace($docRoot, '', $scriptDir);
    define('BASE_PATH', rtrim($base, '/'));
}

// ============================================
// DATABASE CONNECTION
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bike_shop');

function getDB() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

// Initialize DB connection
$conn = getDB();
?>
