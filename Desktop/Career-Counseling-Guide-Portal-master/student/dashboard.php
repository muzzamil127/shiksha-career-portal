<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireStudent();
$user = currentUser();

// Stats
$resourceCount = db()->query('SELECT COUNT(*) FROM resources WHERE is_active = 1')->fetchColumn();
$quizCount     = db()->query('SELECT COUNT(*) FROM quizzes  WHERE is_active = 1')->fetchColumn();

$welcome = isset($_GET['welcome']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — <?= APP_NAME ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<div class="app-wrapper">
  <?php require __DIR__ . '/../includes/sidebar_student.php'; ?>

  <div class="main-area">
    <!-- Topbar -->
    <header class="topbar">
      <div style="display:flex;align-items:center;gap:12px;">
        <button class="menu-toggle"><i class="bi bi-list"></i></button>
        <span class="topbar-title">Dashboard</span>
      </div>
      <div class="topbar-right">
        <div style="font-size:12px;color:var(--muted);"><?= date('l, M j Y') ?></div>
        <div class="topbar-avatar"><?= e(strtoupper(substr($user['full_name'],0,1))) ?></div>
        <span class="topbar-name"><?= e(explode(' ',$user['full_name'])[0]) ?></span>
      </div>
    </header>

    <div class="page-content">
      <?php if ($welcome): ?>
        <div class="alert alert-success" data-auto-dismiss>
          <i class="bi bi-hand-wave"></i> Welcome to Shiksha, <?= e(explode(' ',$user['full_name'])[0]) ?>! Your account is ready.
        </div>
      <?php endif; ?>

      <!-- Welcome Banner -->
      <div style="background:linear-gradient(135deg,var(--primary-dark),var(--primary-lt));border-radius:var(--radius);padding:28px 32px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
        <div>
          <p style="color:rgba(255,255,255,.7);font-size:13px;margin-bottom:4px;">Good <?= (date('H')<12?'Morning':(date('H')<17?'Afternoon':'Evening')) ?>,</p>
          <h2 style="color:#fff;font-size:22px;font-weight:800;margin-bottom:6px;"><?= e($user['full_name']) ?> 👋</h2>
          <p style="color:rgba(255,255,255,.75);font-size:13.5px;">Ready to explore your career today?</p>
        </div>
        <a href="/student/assessments.php" class="btn-hero btn-hero-white" style="padding:10px 22px;font-size:13px;">
          <i class="bi bi-clipboard-check"></i> Take Assessment
        </a>
      </div>

      <!-- Stats -->
      <div class="stats-grid" style="grid-template-columns:repeat(auto-fill,minmax(160px,1fr));">
        <div class="stat-card">
          <div class="stat-icon purple"><i class="bi bi-book-fill"></i></div>
          <div class="stat-body">
            <div class="stat-value"><?= $resourceCount ?></div>
            <div class="stat-label">Resources Available</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon blue"><i class="bi bi-clipboard-check"></i></div>
          <div class="stat-body">
            <div class="stat-value"><?= $quizCount ?></div>
            <div class="stat-label">Assessments Ready</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="bi bi-building"></i></div>
          <div class="stat-body">
            <div class="stat-value">50+</div>
            <div class="stat-label">Universities Listed</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon amber"><i class="bi bi-briefcase"></i></div>
          <div class="stat-body">
            <div class="stat-value">100+</div>
            <div class="stat-label">Career Paths</div>
          </div>
        </div>
      </div>

      <!-- Quick Access -->
      <div class="card mb-4">
        <div class="card-header">
          <h2><i class="bi bi-grid" style="margin-right:8px;color:var(--primary-lt);"></i>Quick Access</h2>
        </div>
        <div class="card-body">
          <div class="quick-grid">
            <?php
            $shortcuts = [
              ['/student/resources.php',   'bi-book-half',           'Resources',    'PDFs & Study Guides'],
              ['/student/assessments.php', 'bi-clipboard-data',      'Assessments',  'Quizzes & Tests'],
              ['/student/feedback.php',    'bi-chat-dots',           'Feedback',     'Share Your Experience'],
              ['/student/contact.php',     'bi-envelope',            'Contact Us',   'Ask a Question'],
            ];
            foreach ($shortcuts as [$url, $icon, $name, $sub]):
            ?>
            <a href="<?= $url ?>" class="quick-card">
              <div class="icon"><i class="bi <?= $icon ?>"></i></div>
              <div>
                <span style="display:block;font-size:14px;font-weight:700;"><?= $name ?></span>
                <span style="font-size:12px;color:var(--muted);"><?= $sub ?></span>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Recent Resources Preview -->
      <div class="card">
        <div class="card-header">
          <h2><i class="bi bi-clock-history" style="margin-right:8px;color:var(--primary-lt);"></i>Latest Resources</h2>
          <a href="/student/resources.php" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="card-body" style="padding:0;">
          <?php
          $recent = db()->query('SELECT * FROM resources WHERE is_active = 1 ORDER BY created_at DESC LIMIT 4')->fetchAll();
          if ($recent):
          ?>
          <div class="table-wrap">
            <table class="data-table">
              <thead><tr><th>Title</th><th>Category</th><th>Added</th><th></th></tr></thead>
              <tbody>
              <?php foreach ($recent as $r): ?>
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                      <div style="width:34px;height:34px;border-radius:8px;background:linear-gradient(135deg,#EDE9FE,#DBEAFE);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-file-earmark-pdf" style="color:var(--primary-lt);"></i>
                      </div>
                      <span class="fw-600"><?= e($r['title']) ?></span>
                    </div>
                  </td>
                  <td><span class="badge badge-new"><?= e($r['category']) ?></span></td>
                  <td style="color:var(--muted);font-size:12px;"><?= fmtDate($r['created_at']) ?></td>
                  <td>
                    <a href="/student/resources.php" class="btn btn-outline btn-sm">View</a>
                  </td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php else: ?>
            <div class="empty-state"><i class="bi bi-folder-x"></i><p>No resources yet.</p></div>
          <?php endif; ?>
        </div>
      </div>

    </div><!-- /page-content -->
  </div><!-- /main-area -->
</div>

<div id="toast-container"></div>
<script src="/assets/js/main.js"></script>
</body>
</html>
