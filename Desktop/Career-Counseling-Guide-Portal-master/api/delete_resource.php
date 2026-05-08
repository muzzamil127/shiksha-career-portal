<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['ok'=>false,'msg'=>'Method not allowed'],405);
if (!verifyCsrf($_POST['_csrf'] ?? ''))    jsonResponse(['ok'=>false,'msg'=>'Invalid CSRF token'],403);

$id = (int)($_POST['id'] ?? 0);
if (!$id) jsonResponse(['ok'=>false,'msg'=>'Invalid ID']);

$row = db()->prepare('SELECT file_name FROM resources WHERE id = ?');
$row->execute([$id]);
$r = $row->fetch();
if (!$r) jsonResponse(['ok'=>false,'msg'=>'Resource not found']);

// Delete physical file if present
if ($r['file_name']) {
    $path = UPLOAD_DIR . $r['file_name'];
    if (file_exists($path)) @unlink($path);
}

db()->prepare('DELETE FROM resources WHERE id = ?')->execute([$id]);
jsonResponse(['ok'=>true,'msg'=>'Resource deleted.']);
