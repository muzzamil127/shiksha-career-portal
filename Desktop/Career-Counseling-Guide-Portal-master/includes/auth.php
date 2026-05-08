<?php
require_once __DIR__ . '/db.php';

function startSecureSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', '1');
        ini_set('session.cookie_samesite', 'Strict');
        session_start();
    }
    // Rotate session ID every 5 minutes
    if (!isset($_SESSION['_last_regen']) || time() - $_SESSION['_last_regen'] > 300) {
        session_regenerate_id(true);
        $_SESSION['_last_regen'] = time();
    }
}

function requireStudent(): void {
    startSecureSession();
    if (empty($_SESSION['user_id'])) {
        header('Location: /login.php'); exit;
    }
    if (isset($_SESSION['_last_activity']) && time() - $_SESSION['_last_activity'] > SESSION_LIFETIME) {
        session_unset(); session_destroy();
        header('Location: /login.php?expired=1'); exit;
    }
    $_SESSION['_last_activity'] = time();
}

function requireAdmin(): void {
    startSecureSession();
    if (empty($_SESSION['admin_id'])) {
        header('Location: /login.php'); exit;
    }
    if (isset($_SESSION['_last_activity']) && time() - $_SESSION['_last_activity'] > SESSION_LIFETIME) {
        session_unset(); session_destroy();
        header('Location: /login.php?expired=1'); exit;
    }
    $_SESSION['_last_activity'] = time();
}

function currentUser(): ?array {
    startSecureSession();
    if (!empty($_SESSION['admin_id'])) {
        $s = db()->prepare('SELECT * FROM admin_users WHERE id = ?');
        $s->execute([$_SESSION['admin_id']]);
        return $s->fetch() ?: null;
    }
    if (!empty($_SESSION['user_id'])) {
        $s = db()->prepare('SELECT * FROM users WHERE id = ?');
        $s->execute([$_SESSION['user_id']]);
        return $s->fetch() ?: null;
    }
    return null;
}

function isAdmin(): bool {
    startSecureSession();
    return !empty($_SESSION['admin_id']);
}

function csrf(): string {
    startSecureSession();
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function verifyCsrf(string $token): bool {
    return !empty($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
}
