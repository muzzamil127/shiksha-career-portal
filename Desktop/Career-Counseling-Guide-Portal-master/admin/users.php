<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$user = currentUser();

$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$search  = trim($_GET['q'] ?? '');

$where = '';
$params = [];
if ($search) {
    $where = 'WHERE full_name LIKE :q OR email LIKE :q OR city LIKE :q';
    $params[':q'] = "%$search%";
}

$countQ = db()->prepare("SELECT COUNT(*) FROM users $where");
$countQ->execute($params);
$total      = (int)$countQ->fetchColumn();
$offset     = ($page - 1) * $perPage;
$totalPages = max(1, ceil($total / $perPage));

$q = db()->prepare("SELECT * FROM users $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$q->execute($params);
$students = $q->fetchAll();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (verifyCsrf($_POST['_csrf'] ?? '')) {
        db()->prepare('DELETE FROM users WHERE id = ?')->execute([(int)$_POST['delete_id']]);
        redirect('/admin/users.php?deleted=1');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students — <?= APP_NAME ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<div class="app-wrapper">
  <?php require __DIR__ . '/../includes/sidebar_admin.php'; ?>

  <div class="main-area">
    <header class="topbar">
      <div style="display:flex;align-items:center;gap:12px;">
        <button class="menu-toggle"><i class="bi bi-list"></i></button>
        <span class="topbar-title">Students</span>
      </div>
      <div class="topbar-right">
        <div class="topbar-avatar"><?= e(strtoupper(substr($user['full_name'],0,1))) ?></div>
      </div>
    </header>

    <div class="page-content">
      <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success" data-auto-dismiss><i class="bi bi-check-circle"></i> Student deleted.</div>
      <?php endif; ?>

      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:20px;flex-wrap:wrap;">
        <div class="page-header" style="margin:0;">
          <h1>Registered Students</h1>
          <p><?= $total ?> total students<?= $search ? ' matching "' . e($search) . '"' : '' ?></p>
        </div>
        <form method="get" style="display:flex;gap:8px;">
          <div class="input-icon">
            <i class="bi bi-search"></i>
            <input type="text" name="q" class="form-control" placeholder="Search by name, email, city…"
                   value="<?= e($search) ?>" style="width:260px;">
          </div>
          <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search"></i></button>
          <?php if ($search): ?><a href="/admin/users.php" class="btn btn-outline btn-sm">Clear</a><?php endif; ?>
        </form>
      </div>

      <div class="card">
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr><th>#</th><th>Name</th><th>Email</th><th>Gender</th><th>Province</th><th>Registered</th><th>Last Login</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php if (empty($students)): ?>
              <tr><td colspan="8"><div class="empty-state"><i class="bi bi-person-x"></i><p>No students found.</p></div></td></tr>
            <?php else: ?>
            <?php foreach ($students as $i => $s): ?>
              <tr>
                <td style="color:var(--muted);font-size:12px;"><?= $offset+$i+1 ?></td>
                <td>
                  <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--primary-lt),var(--accent));display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff;flex-shrink:0;">
                      <?= strtoupper(substr($s['full_name'],0,1)) ?>
                    </div>
                    <span style="font-weight:600;font-size:13.5px;"><?= e($s['full_name']) ?></span>
                  </div>
                </td>
                <td style="font-size:13px;"><?= e($s['email']) ?></td>
                <td><span class="badge badge-secondary"><?= e($s['gender'] ?: '—') ?></span></td>
                <td style="font-size:13px;"><?= e($s['province'] ?: '—') ?></td>
                <td style="font-size:12px;color:var(--muted);"><?= fmtDate($s['created_at']) ?></td>
                <td style="font-size:12px;color:var(--muted);"><?= $s['last_login'] ? timeAgo($s['last_login']) : 'Never' ?></td>
                <td>
                  <form method="post" onsubmit="return confirm('Delete <?= addslashes(e($s['full_name'])) ?>?');">
                    <input type="hidden" name="_csrf" value="<?= csrf() ?>">
                    <input type="hidden" name="delete_id" value="<?= $s['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php if ($totalPages > 1): ?>
      <div style="display:flex;justify-content:center;gap:6px;margin-top:20px;">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <a href="?q=<?= urlencode($search) ?>&page=<?= $p ?>" class="btn <?= $p===$page?'btn-primary':'btn-outline' ?> btn-sm"><?= $p ?></a>
        <?php endfor; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="/assets/js/main.js"></script>
</body>
</html>
