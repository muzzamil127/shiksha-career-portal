<?php
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function flash(string $type, string $msg): void {
    startSecureSession();
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): ?array {
    startSecureSession();
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function redirect(string $url): never {
    header("Location: $url"); exit;
}

function fmtDate(string $d): string {
    return date('M j, Y', strtotime($d));
}

function timeAgo(string $dt): string {
    $diff = time() - strtotime($dt);
    if ($diff < 60)   return 'just now';
    if ($diff < 3600) return floor($diff / 60) . 'm ago';
    if ($diff < 86400)return floor($diff / 3600) . 'h ago';
    return floor($diff / 86400) . 'd ago';
}

function uploadResource(array $file): array {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'msg' => 'Upload failed (error code ' . $file['error'] . ')'];
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['ok' => false, 'msg' => 'File too large. Maximum size is 20 MB.'];
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_EXT, true)) {
        return ['ok' => false, 'msg' => 'Invalid file type. Allowed: ' . implode(', ', ALLOWED_EXT)];
    }
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    $safe = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($file['name']));
    $name = uniqid() . '_' . $safe;
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $name)) {
        return ['ok' => false, 'msg' => 'Could not save file.'];
    }
    return ['ok' => true, 'filename' => $name];
}

function jsonResponse(array $data, int $code = 200): never {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function badgeClass(string $status): string {
    return match($status) {
        'new'         => 'badge-new',
        'read'        => 'badge-read',
        'in_progress' => 'badge-progress',
        'responded',
        'resolved'    => 'badge-done',
        default       => 'badge-secondary',
    };
}
