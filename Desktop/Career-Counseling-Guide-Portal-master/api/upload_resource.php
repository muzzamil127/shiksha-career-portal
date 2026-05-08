<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'msg' => 'Method not allowed'], 405);
}
if (!verifyCsrf($_POST['_csrf'] ?? '')) {
    jsonResponse(['ok' => false, 'msg' => 'Invalid CSRF token'], 403);
}

$title    = trim($_POST['title']       ?? '');
$desc     = trim($_POST['description'] ?? '');
$category = trim($_POST['category']    ?? '');

if (empty($title) || empty($category)) {
    jsonResponse(['ok' => false, 'msg' => 'Title and category are required.']);
}

$fileName = null;
if (!empty($_FILES['file']['name'])) {
    $result = uploadResource($_FILES['file']);
    if (!$result['ok']) {
        jsonResponse(['ok' => false, 'msg' => $result['msg']]);
    }
    $fileName = $result['filename'];
}

db()->prepare('INSERT INTO resources (title, description, category, file_name) VALUES (?,?,?,?)')
    ->execute([$title, $desc, $category, $fileName]);

jsonResponse(['ok' => true, 'msg' => 'Resource added successfully.']);
