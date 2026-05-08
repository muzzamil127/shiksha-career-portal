<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$user = currentUser();

$db = db();
$totalStudents  = $db->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalResources = $db->query('SELECT COUNT(*) FROM resources WHERE is_active = 1')->fetchColumn();
$newFeedback    = $db->query("SELECT COUNT(*) FROM feedback WHERE status = 'new'")->fetchColumn();
$newContacts    = $db->query("SELECT COUNT(*) FROM contact_requests WHERE status = 'new'")->fetchColumn();
$totalQuizzes   = $db->query('SELECT COUNT(*) FROM quizzes WHERE is_active = 1')->fetchColumn();

$recentStudents = $db->query('SELECT * FROM users ORDER BY created_at DESC LIMIT 6')->fetchAll();
$recentFeedback = $db->query("SELECT * FROM feedback ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Monthly registrations for chart (last 6 months)
$chartData = $db->query("
    SELECT DATE_FORMAT(created_at,'%b') AS month, COUNT(*) AS cnt
    FROM users
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY MONTH(created_at), DATE_FORMAT(created_at,'%b')
    ORDER BY MIN(created_at)
")->fetchAll();
$chartLabels = json_encode(array_column($chartData, 'month'));
$chartValues = json_encode(array_column($chartData, 'cnt'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — <?= APP_NAME ?></title>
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
        <span class="topbar-title">Admin Dashboard</span>
      </div>
      <div class="topbar-right">
        <span style="font-size:12px;color:var(--muted);"><?= date('l, M j Y') ?></span>
        <div class="topbar-avatar"><?= e(strtoupper(substr($user['full_name'],0,1))) ?></div>
        <span class="topbar-name"><?= e(explode(' ',$user['full_name'])[0]) ?></span>
      </div>
    </header>

    <div class="page-content">
      <div class="page-header">
        <h1>Overview</h1>
        <p>Welcome back, <?= e($user['full_name']) ?>. Here's what's happening on the platform.</p>
      </div>

      <!-- Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon blue"><i class="bi bi-people-fill"></i></div>
          <div class="stat-body">
            <div class="stat-value"><?= $totalStudents ?></div>
            <div class="stat-label">Total Students</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon purple"><i class="bi bi-file-earmark-pdf"></i></div>
          <div class="stat-body">
            <div class="stat-value"><?= $totalResources ?></div>
            <div class="stat-label">Active Resources</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon amber"><i class="bi bi-chat-dots-fill"></i></div>
          <div class="stat-body">
            <div class="stat-value"><?= $newFeedback ?></div>
            <div class="stat-label">New Feedback</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="bi bi-inbox-fill"></i></div>
          <div class="stat-body">
            <div class="stat-value"><?= $newContacts ?></div>
            <div class="stat-label">New Contact Requests</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon cyan"><i class="bi bi-patch-question-fill"></i></div>
          <div class="stat-body">
            <div class="stat-value"><?= $totalQuizzes ?></div>
            <div class="stat-label">Active Quizzes</div>
          </div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1.6fr 1fr;gap:24px;margin-bottom:24px;">

        <!-- Chart -->
        <div class="card">
          <div class="card-header">
            <h2><i class="bi bi-bar-chart-fill" style="color:var(--primary-lt);margin-right:8px;"></i>Student Registrations</h2>
            <span style="font-size:12px;color:var(--muted);">Last 6 months</span>
          </div>
          <div class="card-body">
            <canvas id="regChart" height="90"></canvas>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
          <div class="card-header"><h2>Quick Actions</h2></div>
          <div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
            <a href="/admin/resources.php" class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Add Resource
            </a>
            <a href="/admin/quizzes.php" class="btn btn-outline">
              <i class="bi bi-plus-circle"></i> Add Quiz
            </a>
            <a href="/admin/feedback.php" class="btn btn-outline">
              <i class="bi bi-chat-dots"></i> View Feedback
              <?php if ($newFeedback > 0): ?>
                <span class="badge badge-new" style="margin-left:auto;"><?= $newFeedback ?></span>
              <?php endif; ?>
            </a>
            <a href="/admin/contacts.php" class="btn btn-outline">
              <i class="bi bi-inbox"></i> Contact Requests
              <?php if ($newContacts > 0): ?>
                <span class="badge badge-new" style="margin-left:auto;"><?= $newContacts ?></span>
              <?php endif; ?>
            </a>
            <a href="/admin/users.php" class="btn btn-outline">
              <i class="bi bi-people"></i> Manage Students
            </a>
          </div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

        <!-- Recent Students -->
        <div class="card">
          <div class="card-header">
            <h2>Recent Registrations</h2>
            <a href="/admin/users.php" class="btn btn-outline btn-sm">View All</a>
          </div>
          <div class="card-body" style="padding:0;">
            <?php if (empty($recentStudents)): ?>
              <div class="empty-state" style="padding:40px;"><i class="bi bi-person-x"></i><p>No students yet.</p></div>
            <?php else: ?>
            <?php foreach ($recentStudents as $s): ?>
            <div style="display:flex;align-items:center;gap:12px;padding:12px 18px;border-bottom:1px solid var(--border);">
              <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--primary-lt),var(--accent));display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;flex-shrink:0;">
                <?= strtoupper(substr($s['full_name'],0,1)) ?>
              </div>
              <div style="flex:1;overflow:hidden;">
                <div style="font-size:13.5px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($s['full_name']) ?></div>
                <div style="font-size:12px;color:var(--muted);"><?= e($s['email']) ?></div>
              </div>
              <div style="font-size:11.5px;color:var(--muted);white-space:nowrap;"><?= timeAgo($s['created_at']) ?></div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <!-- Recent Feedback -->
        <div class="card">
          <div class="card-header">
            <h2>Recent Feedback</h2>
            <a href="/admin/feedback.php" class="btn btn-outline btn-sm">View All</a>
          </div>
          <div class="card-body" style="padding:0;">
            <?php if (empty($recentFeedback)): ?>
              <div class="empty-state" style="padding:40px;"><i class="bi bi-chat-x"></i><p>No feedback yet.</p></div>
            <?php else: ?>
            <?php foreach ($recentFeedback as $f): ?>
            <div style="padding:12px 18px;border-bottom:1px solid var(--border);">
              <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;">
                <div>
                  <div style="font-size:13px;font-weight:600;"><?= e($f['name']) ?></div>
                  <div style="font-size:12px;color:var(--muted);margin-top:2px;"><?= e(mb_substr($f['message'],0,65)) ?>…</div>
                </div>
                <div style="text-align:right;flex-shrink:0;">
                  <div style="color:var(--warning);font-size:12px;"><?= str_repeat('★',$f['rating']) ?></div>
                  <span class="badge <?= badgeClass($f['status']) ?>" style="margin-top:3px;"><?= e($f['status']) ?></span>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="/assets/js/main.js"></script>
<script>
const ctx = document.getElementById('regChart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= $chartLabels ?>,
    datasets: [{
      label: 'Registrations',
      data: <?= $chartValues ?>,
      backgroundColor: 'rgba(124,58,237,0.15)',
      borderColor: 'rgba(124,58,237,0.8)',
      borderWidth: 2,
      borderRadius: 6,
    }]
  },
  options: {
    responsive: true, plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
  }
});
</script>
</body>
</html>
