<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['ok'=>false,'msg'=>'Method not allowed'],405);
if (!verifyCsrf($_POST['_csrf'] ?? ''))    jsonResponse(['ok'=>false,'msg'=>'Invalid CSRF token'],403);

$id = (int)($_POST['id'] ?? 0);
if (!$id) jsonResponse(['ok'=>false,'msg'=>'Invalid ID']);

$stmt = db()->prepare('UPDATE resources SET is_active = NOT is_active WHERE id = ?');
$stmt->execute([$id]);

$active = (bool)db()->prepare('SELECT is_active FROM resources WHERE id = ?')
    ->execute([$id]) && db()->prepare('SELECT is_active FROM resources WHERE id = ?')
    ->execute([$id]);

$row = db()->prepare('SELECT is_active FROM resources WHERE id = ?');
$row->execute([$id]);
$is_active = (bool)$row->fetchColumn();

jsonResponse(['ok'=>true, 'active'=>$is_active, 'msg'=>$is_active?'Resource enabled.':'Resource disabled.']);
