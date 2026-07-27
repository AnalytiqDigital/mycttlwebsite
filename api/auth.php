<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'error' => 'POST only'], 405);
}

$input = getInput();
$user = $input['username'] ?? '';
$pass = $input['password'] ?? '';

if ($user === ADMIN_USER && $pass === ADMIN_PASS) {
    $token = base64_encode(ADMIN_USER . ':' . ADMIN_PASS);
    jsonResponse([
        'success' => true,
        'token' => $token,
        'message' => 'Login successful'
    ]);
}

jsonResponse(['success' => false, 'error' => 'Invalid credentials'], 401);
