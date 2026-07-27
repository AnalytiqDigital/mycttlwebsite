<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$pdo = getDB();

// Public GET - no auth needed
if ($method === 'GET') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare('SELECT * FROM team_members WHERE id = ? AND is_active = 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        jsonResponse(['success' => true, 'data' => $row ?: null]);
    }
    $stmt = $pdo->query('SELECT * FROM team_members WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
    jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);
}

// Protected routes
requireAuth();

if ($method === 'POST') {
    $input = getInput();
    $stmt = $pdo->prepare('INSERT INTO team_members (name, role, bio, full_bio, image_url, linkedin, twitter, email, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $input['name'] ?? '',
        $input['role'] ?? '',
        $input['bio'] ?? '',
        $input['full_bio'] ?? $input['bio'] ?? '',
        $input['image_url'] ?? 'assets/images/placeholder.jpg',
        $input['linkedin'] ?? null,
        $input['twitter'] ?? null,
        $input['email'] ?? null,
        $input['sort_order'] ?? 0
    ]);
    jsonResponse(['success' => true, 'id' => $pdo->lastInsertId()], 201);
}

if ($method === 'PUT') {
    $input = getInput();
    $id = $input['id'] ?? null;
    if (!$id) jsonResponse(['success' => false, 'error' => 'ID required'], 400);
    
    $stmt = $pdo->prepare('UPDATE team_members SET name=?, role=?, bio=?, full_bio=?, image_url=?, linkedin=?, twitter=?, email=?, sort_order=? WHERE id=?');
    $stmt->execute([
        $input['name'] ?? '',
        $input['role'] ?? '',
        $input['bio'] ?? '',
        $input['full_bio'] ?? $input['bio'] ?? '',
        $input['image_url'] ?? '',
        $input['linkedin'] ?? null,
        $input['twitter'] ?? null,
        $input['email'] ?? null,
        $input['sort_order'] ?? 0,
        $id
    ]);
    jsonResponse(['success' => true]);
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? (getInput()['id'] ?? null);
    if (!$id) jsonResponse(['success' => false, 'error' => 'ID required'], 400);
    
    // Soft delete
    $stmt = $pdo->prepare('UPDATE team_members SET is_active = 0 WHERE id = ?');
    $stmt->execute([$id]);
    jsonResponse(['success' => true]);
}

jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
