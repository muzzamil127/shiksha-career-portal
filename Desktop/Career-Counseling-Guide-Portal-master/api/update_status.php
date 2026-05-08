<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['ok'=>false,'msg'=>'Method not allowed'],405);
if (!verifyCsrf($_POST['_csrf'] ?? ''))    jsonResponse(['ok'=>false,'msg'=>'Invalid CSRF token'],403);

$id     = (int)($_POST['id']     ?? 0);
$type   = $_POST['type']   ?? '';
$status = $_POST['status'] ?? '';

if (!$id) jsonResponse(['ok'=>false,'msg'=>'Invalid ID']);

if ($type === 'feedback') {
    $allowed = ['new','read','responded'];
    if (!in_array($status, $allowed, true)) jsonResponse(['ok'=>false,'msg'=>'Invalid status']);
    db()->prepare('UPDATE feedback SET status = ? WHERE id = ?')->execute([$status, $id]);
} elseif ($type === 'contact') {
    $allowed = ['new','in_progress','resolved'];
    if (!in_array($status, $allowed, true)) jsonResponse(['ok'=>false,'msg'=>'Invalid status']);
    db()->prepare('UPDATE contact_requests SET status = ? WHERE id = ?')->execute([$status, $id]);
} else {
    jsonResponse(['ok'=>false,'msg'=>'Invalid type']);
}

jsonResponse(['ok'=>true,'msg'=>'Status updated.']);
