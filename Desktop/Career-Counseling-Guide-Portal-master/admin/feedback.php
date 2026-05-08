<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$user = currentUser();

$filter = $_GET['status'] ?? 'all';
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;

$where = $filter !== 'all' ? 'WHERE f.status = :status' : '';
$countQ = db()->prepare("SELECT COUNT(*) FROM feedback f $where");
if ($filter !== 'all') $countQ->bindValue(':status', $filter);
$countQ->execute();
$total = (int)$countQ->fetchColumn();
$offset = ($page - 1) * $perPage;
$totalPages = max(1, ceil($total / $perPage));

$q = db()->prepare("SELECT f.*, u.city, u.province FROM feedback f LEFT JOIN users u ON f.user_id = u.id $where ORDER BY f.created_at DESC LIMIT $perPage OFFSET $offset");
if ($filter !== 'all') $q->bindValue(':status', $filter);
$q->execute();
$rows = $q->fetchAll();

$counts = db()->query("SELECT status, COUNT(*) as cnt FROM feedback GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Feedback — <?= APP_NAME ?></title>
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
        <span class="topbar-title">Feedback</span>
      </div>
      <div class="topbar-right">
        <div class="topbar-avatar"><?= e(strtoupper(substr($user['full_name'],0,1))) ?></div>
      </div>
    </header>
    <!-- CSRF for JS -->
    <input type="hidden" name="_csrf" value="<?= csrf() ?>">

    <div class="page-content">
      <!-- Stats row -->
      <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
        <?php foreach (['new'=>'New','read'=>'Read','responded'=>'Responded'] as $s => $label): ?>
          <a href="?status=<?= $s ?>" class="stat-card" style="flex:1;min-width:140px;text-decoration:none;<?= $filter===$s?'border-color:var(--primary-lt);':'' ?>">
            <div class="stat-icon <?= ['new'=>'amber','read'=>'blue','responded'=>'green'][$s] ?>">
              <i class="bi <?= ['new'=>'bi-envelope','read'=>'bi-envelope-open','responded'=>'bi-check2-all'][$s] ?>"></i>
            </div>
            <div class="stat-body">
              <div class="stat-value"><?= $counts[$s] ?? 0 ?></div>
              <div class="stat-label"><?= $label ?></div>
            </div>
          </a>
        <?php endforeach; ?>
        <a href="?status=all" class="stat-card" style="flex:1;min-width:140px;text-decoration:none;<?= $filter==='all'?'border-color:var(--primary-lt);':'' ?>">
          <div class="stat-icon purple"><i class="bi bi-collection"></i></div>
          <div class="stat-body">
            <div class="stat-value"><?= array_sum($counts) ?></div>
            <div class="stat-label">Total</div>
          </div>
        </a>
      </div>

      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px;flex-wrap:wrap;">
        <div class="tab-nav" style="margin:0;border:none;">
          <?php foreach (['all'=>'All','new'=>'New','read'=>'Read','responded'=>'Responded'] as $s=>$l): ?>
            <a href="?status=<?= $s ?>" style="padding:6px 14px;border-radius:6px;font-size:13px;font-weight:600;color:<?= $filter===$s?'var(--primary-lt)':'var(--muted)' ?>;background:<?= $filter===$s?'#EDE9FE':'transparent' ?>;text-decoration:none;"><?= $l ?></a>
          <?php endforeach; ?>
        </div>
        <div class="input-icon" style="width:240px;">
          <i class="bi bi-search"></i>
          <input type="text" id="table-search" class="form-control" placeholder="Search…">
        </div>
      </div>

      <div class="card">
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr><th>#</th><th>Student</th><th>Rating</th><th>Subject</th><th>Message</th><th>Date</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php if (empty($rows)): ?>
              <tr><td colspan="7"><div class="empty-state"><i class="bi bi-chat-x"></i><p>No feedback found.</p></div></td></tr>
            <?php else: ?>
            <?php foreach ($rows as $i => $f): ?>
              <tr class="searchable-row">
                <td style="color:var(--muted);font-size:12px;"><?= $offset+$i+1 ?></td>
                <td>
                  <div style="font-weight:600;font-size:13.5px;"><?= e($f['name']) ?></div>
                  <div style="font-size:12px;color:var(--muted);"><?= e($f['email']) ?></div>
                </td>
                <td>
                  <span style="color:var(--warning);font-size:13px;"><?= str_repeat('★',$f['rating']) ?></span>
                </td>
                <td style="font-size:13px;"><?= e($f['subject'] ?: '—') ?></td>
                <td style="font-size:12.5px;max-width:260px;">
                  <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?= e($f['message']) ?>">
                    <?= e(mb_substr($f['message'],0,70)) ?>
                  </div>
                </td>
                <td style="font-size:12px;color:var(--muted);white-space:nowrap;"><?= fmtDate($f['created_at']) ?></td>
                <td>
                  <select class="form-control" style="width:130px;padding:5px 8px;font-size:12px;"
                          data-status-id="<?= $f['id'] ?>" data-status-type="feedback">
                    <?php foreach (['new','read','responded'] as $s): ?>
                      <option value="<?= $s ?>" <?= $f['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                  </select>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Pagination -->
      <?php if ($totalPages > 1): ?>
      <div style="display:flex;justify-content:center;gap:6px;margin-top:20px;">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <a href="?status=<?= $filter ?>&page=<?= $p ?>" class="btn <?= $p===$page?'btn-primary':'btn-outline' ?> btn-sm"><?= $p ?></a>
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
