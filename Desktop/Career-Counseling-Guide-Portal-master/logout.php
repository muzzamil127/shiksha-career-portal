<?php
require_once __DIR__ . '/includes/auth.php';
startSecureSession();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['_csrf'] ?? '')) {
    session_unset();
    session_destroy();
}
header('Location: /login.php');
exit;
