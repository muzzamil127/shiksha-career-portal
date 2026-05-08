<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireStudent();
$user = currentUser();

$cat = $_GET['cat'] ?? 'all';

$whereClause = $cat === 'all' ? '' : 'AND category = :cat';
$stmt = db()->prepare("SELECT * FROM resources WHERE is_active = 1 $whereClause ORDER BY created_at DESC");
if ($cat !== 'all') $stmt->bindValue(':cat', $cat);
$stmt->execute();
$resources = $stmt->fetchAll();

$cats = db()->query("SELECT DISTINCT category FROM resources WHERE is_active = 1 ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resources — <?= APP_NAME ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<div class="app-wrapper">
  <?php require __DIR__ . '/../includes/sidebar_student.php'; ?>

  <div class="main-area">
    <header class="topbar">
      <div style="display:flex;align-items:center;gap:12px;">
        <button class="menu-toggle"><i class="bi bi-list"></i></button>
        <span class="topbar-title">Learning Resources</span>
      </div>
      <div class="topbar-right">
        <div class="topbar-avatar"><?= e(strtoupper(substr($user['full_name'],0,1))) ?></div>
        <span class="topbar-name"><?= e(explode(' ',$user['full_name'])[0]) ?></span>
      </div>
    </header>

    <div class="page-content">
      <div class="page-header">
        <h1>Learning Resources</h1>
        <p>Browse curated PDFs and guides to help you plan your career.</p>
      </div>

      <!-- Search + Filter -->
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap;">
        <div class="input-icon" style="flex:1;min-width:200px;max-width:340px;">
          <i class="bi bi-search"></i>
          <input type="text" id="table-search" class="form-control" placeholder="Search resources…">
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <a href="/student/resources.php" class="btn <?= $cat === 'all' ? 'btn-primary' : 'btn-outline' ?> btn-sm">All</a>
          <?php foreach ($cats as $c): ?>
            <a href="?cat=<?= urlencode($c) ?>" class="btn <?= $cat === $c ? 'btn-primary' : 'btn-outline' ?> btn-sm"><?= e($c) ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <?php if (empty($resources)): ?>
        <div class="empty-state card" style="padding:60px;">
          <i class="bi bi-folder-x"></i>
          <h3>No resources found</h3>
          <p>Try a different category filter.</p>
        </div>
      <?php else: ?>
      <div class="resource-grid">
        <?php
        $icons = ['Universities'=>'bi-buildings','Courses'=>'bi-book','Exams'=>'bi-pencil-square','Career'=>'bi-briefcase','Industry'=>'bi-bar-chart'];
        foreach ($resources as $r):
          $icon = $icons[$r['category']] ?? 'bi-file-earmark-pdf';
          $filePath = '/uploads/resources/' . rawurlencode($r['file_name']);
        ?>
        <div class="resource-card searchable-row">
          <div class="resource-card-top">
            <i class="bi <?= $icon ?>"></i>
          </div>
          <div class="resource-card-body">
            <div class="category"><?= e($r['category']) ?></div>
            <h3><?= e($r['title']) ?></h3>
            <p><?= e($r['description']) ?></p>
          </div>
          <div class="resource-card-actions">
            <button class="btn btn-primary btn-sm"
                    data-view-pdf="<?= $filePath ?>" data-title="<?= e($r['title']) ?>">
              <i class="bi bi-eye"></i> View
            </button>
            <a href="<?= $filePath ?>" download class="btn btn-outline btn-sm">
              <i class="bi bi-download"></i>
            </a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="/assets/js/main.js"></script>
</body>
</html>
