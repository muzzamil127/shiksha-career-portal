<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$user = currentUser();

$filter = $_GET['status'] ?? 'all';
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;

$where = $filter !== 'all' ? 'WHERE status = :status' : '';
$countQ = db()->prepare("SELECT COUNT(*) FROM contact_requests $where");
if ($filter !== 'all') $countQ->bindValue(':status', $filter);
$countQ->execute();
$total = (int)$countQ->fetchColumn();
$offset = ($page - 1) * $perPage;
$totalPages = max(1, ceil($total / $perPage));

$q = db()->prepare("SELECT * FROM contact_requests $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
if ($filter !== 'all') $q->bindValue(':status', $filter);
$q->execute();
$rows = $q->fetchAll();

$counts = db()->query("SELECT status, COUNT(*) as cnt FROM contact_requests GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Requests — <?= APP_NAME ?></title>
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
        <span class="topbar-title">Contact Requests</span>
      </div>
      <div class="topbar-right">
        <div class="topbar-avatar"><?= e(strtoupper(substr($user['full_name'],0,1))) ?></div>
      </div>
    </header>
    <input type="hidden" name="_csrf" value="<?= csrf() ?>">

    <div class="page-content">
      <!-- Stats -->
      <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
        <?php foreach (['new'=>'New','in_progress'=>'In Progress','resolved'=>'Resolved'] as $s=>$l): ?>
          <a href="?status=<?= $s ?>" class="stat-card" style="flex:1;min-width:140px;text-decoration:none;<?= $filter===$s?'border-color:var(--primary-lt);':'' ?>">
            <div class="stat-icon <?= ['new'=>'amber','in_progress'=>'blue','resolved'=>'green'][$s] ?>">
              <i class="bi <?= ['new'=>'bi-inbox','in_progress'=>'bi-gear','resolved'=>'bi-check-all'][$s] ?>"></i>
            </div>
            <div class="stat-body">
              <div class="stat-value"><?= $counts[$s] ?? 0 ?></div>
              <div class="stat-label"><?= $l ?></div>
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
        <div style="display:flex;gap:6px;">
          <?php foreach (['all'=>'All','new'=>'New','in_progress'=>'In Progress','resolved'=>'Resolved'] as $s=>$l): ?>
            <a href="?status=<?= $s ?>" style="padding:6px 14px;border-radius:6px;font-size:13px;font-weight:600;color:<?= $filter===$s?'var(--primary-lt)':'var(--muted)' ?>;background:<?= $filter===$s?'#EDE9FE':'transparent' ?>;text-decoration:none;"><?= $l ?></a>
          <?php endforeach; ?>
        </div>
        <div class="input-icon" style="width:240px;">
          <i class="bi bi-search"></i>
          <input type="text" id="table-search" class="form-control" placeholder="Search requests…">
        </div>
      </div>

      <div class="card">
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr><th>#</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php if (empty($rows)): ?>
              <tr><td colspan="7"><div class="empty-state"><i class="bi bi-inbox"></i><p>No contact requests.</p></div></td></tr>
            <?php else: ?>
            <?php foreach ($rows as $i => $r): ?>
              <tr class="searchable-row">
                <td style="color:var(--muted);font-size:12px;"><?= $offset+$i+1 ?></td>
                <td>
                  <div style="font-weight:600;"><?= e($r['name']) ?></div>
                  <?php if ($r['phone']): ?>
                    <div style="font-size:12px;color:var(--muted);"><?= e($r['phone']) ?></div>
                  <?php endif; ?>
                </td>
                <td style="font-size:13px;"><?= e($r['email']) ?></td>
                <td><span class="badge badge-new" style="font-size:11px;"><?= e($r['subject']) ?></span></td>
                <td style="font-size:12.5px;max-width:240px;">
                  <span title="<?= e($r['message']) ?>"><?= e(mb_substr($r['message'],0,65)) ?>…</span>
                  <button class="btn btn-outline btn-sm" style="margin-top:4px;"
                          onclick="showMsg('<?= addslashes(e($r['name'])) ?>','<?= addslashes(e($r['message'])) ?>')">
                    Full
                  </button>
                </td>
                <td style="font-size:12px;color:var(--muted);white-space:nowrap;"><?= fmtDate($r['created_at']) ?></td>
                <td>
                  <select class="form-control" style="width:140px;padding:5px 8px;font-size:12px;"
                          data-status-id="<?= $r['id'] ?>" data-status-type="contact">
                    <?php foreach (['new','in_progress','resolved'] as $s): ?>
                      <option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= ucwords(str_replace('_',' ',$s)) ?></option>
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

<!-- Full message modal -->
<div class="modal-overlay" id="msg-modal">
  <div class="modal-box">
    <div class="modal-header">
      <h3 id="msg-modal-name"></h3>
      <button class="modal-close"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="modal-body">
      <p id="msg-modal-body" style="font-size:14px;line-height:1.7;white-space:pre-wrap;"></p>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="/assets/js/main.js"></script>
<script>
function showMsg(name, msg) {
  document.getElementById('msg-modal-name').textContent = 'Message from ' + name;
  document.getElementById('msg-modal-body').textContent = msg;
  openModal('msg-modal');
}
</script>
</body>
</html>
