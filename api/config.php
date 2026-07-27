<?php
// =====================================================
// MYCTTL API - Database Configuration
// Edit these values to match your hosting MySQL details
// =====================================================

define('DB_HOST', 'localhost');          // usually localhost
define('DB_NAME', 'mycttl_db');          // your database name
define('DB_USER', 'your_db_username');   // change this
define('DB_PASS', 'your_db_password');   // change this
define('DB_CHARSET', 'utf8mb4');

// Simple admin credentials (change these!)
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'mycttl2026');      // CHANGE THIS PASSWORD

// CORS - allow your domain
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . $e->getMessage()]);
            exit;
        }
    }
    return $pdo;
}

function jsonResponse($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function requireAuth() {
    // Simple token check (for demo). In production use JWT or sessions.
    $headers = getallheaders();
    $auth = $headers['Authorization'] ?? $headers['authorization'] ?? '';
    
    // Expect: Bearer base64(username:password)
    if (strpos($auth, 'Bearer ') === 0) {
        $token = substr($auth, 7);
        $decoded = base64_decode($token);
        if ($decoded === ADMIN_USER . ':' . ADMIN_PASS) {
            return true;
        }
    }
    jsonResponse(['success' => false, 'error' => 'Unauthorized'], 401);
}

function getInput() {
    $json = file_get_contents('php://input');
    return json_decode($json, true) ?: [];
}
