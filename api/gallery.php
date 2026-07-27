<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$pdo = getDB();

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT * FROM gallery WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
    jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);
}

requireAuth();

if ($method === 'POST') {
    $input = getInput();
    $stmt = $pdo->prepare('INSERT INTO gallery (image_url, title, alt_text, sort_order) VALUES (?, ?, ?, ?)');
    $stmt->execute([
        $input['image_url'] ?? '',
        $input['title'] ?? null,
        $input['alt_text'] ?? null,
        $input['sort_order'] ?? 0
    ]);
    jsonResponse(['success' => true, 'id' => $pdo->lastInsertId()], 201);
}

if ($method === 'PUT') {
    $input = getInput();
    $id = $input['id'] ?? null;
    if (!$id) jsonResponse(['success' => false, 'error' => 'ID required'], 400);
    
    $stmt = $pdo->prepare('UPDATE gallery SET image_url=?, title=?, alt_text=?, sort_order=? WHERE id=?');
    $stmt->execute([
        $input['image_url'] ?? '',
        $input['title'] ?? null,
        $input['alt_text'] ?? null,
        $input['sort_order'] ?? 0,
        $id
    ]);
    jsonResponse(['success' => true]);
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? (getInput()['id'] ?? null);
    if (!$id) jsonResponse(['success' => false, 'error' => 'ID required'], 400);
    
    $stmt = $pdo->prepare('UPDATE gallery SET is_active = 0 WHERE id = ?');
    $stmt->execute([$id]);
    jsonResponse(['success' => true]);
}

jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
