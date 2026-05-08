<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireStudent();
$user = currentUser();

$quizzes = db()->query("SELECT * FROM quizzes WHERE is_active = 1 ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assessments — <?= APP_NAME ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    .quiz-card {
      background: var(--surface); border: 1px solid var(--border);
      border-radius: var(--radius); overflow: hidden;
      transition: all var(--transition);
    }
    .quiz-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-2px); }
    .quiz-card-header {
      padding: 20px 22px 16px;
      border-bottom: 1px solid var(--border);
      display: flex; align-items: flex-start; gap: 14px;
    }
    .quiz-icon {
      width: 48px; height: 48px; border-radius: 12px; flex-shrink: 0;
      display: flex; align-items: center; justify-content: center;
      font-size: 22px;
    }
    .quiz-card-body { padding: 16px 22px 20px; }
    .quiz-frame-wrap {
      border-radius: var(--radius); overflow: hidden;
      border: 1px solid var(--border); margin-top: 20px;
    }
    .quiz-frame-wrap iframe { display: block; width: 100%; height: 600px; border: none; }
  </style>
</head>
<body>
<div class="app-wrapper">
  <?php require __DIR__ . '/../includes/sidebar_student.php'; ?>

  <div class="main-area">
    <header class="topbar">
      <div style="display:flex;align-items:center;gap:12px;">
        <button class="menu-toggle"><i class="bi bi-list"></i></button>
        <span class="topbar-title">Assessments</span>
      </div>
      <div class="topbar-right">
        <div class="topbar-avatar"><?= e(strtoupper(substr($user['full_name'],0,1))) ?></div>
        <span class="topbar-name"><?= e(explode(' ',$user['full_name'])[0]) ?></span>
      </div>
    </header>

    <div class="page-content">
      <div class="page-header">
        <h1>Assessments & Quizzes</h1>
        <p>Complete psychometric tests and skills surveys to identify your ideal career path.</p>
      </div>

      <!-- Info Banner -->
      <div class="alert alert-info mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <span>These assessments are designed to help you understand your strengths and interests. Take your time and answer honestly for best results.</span>
      </div>

      <?php if (empty($quizzes)): ?>
        <div class="empty-state card" style="padding:60px;">
          <i class="bi bi-clipboard-x"></i>
          <h3>No assessments available yet</h3>
          <p>Check back soon — new assessments are added regularly.</p>
        </div>
      <?php else: ?>

      <!-- Assessment Cards -->
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;margin-bottom:32px;">
        <?php foreach ($quizzes as $i => $q):
          $colors = [['#EDE9FE','var(--primary-lt)'],['#DBEAFE','var(--info)'],['#D1FAE5','var(--success)'],['#FEF3C7','var(--warning)']];
          [$bg,$fg] = $colors[$i % count($colors)];
        ?>
        <div class="quiz-card">
          <div class="quiz-card-header">
            <div class="quiz-icon" style="background:<?= $bg ?>;color:<?= $fg ?>;">
              <i class="bi <?= $q['type'] === 'google_form' ? 'bi-card-checklist' : 'bi-file-earmark-pdf' ?>"></i>
            </div>
            <div>
              <h3 style="font-size:15px;font-weight:700;margin-bottom:4px;"><?= e($q['title']) ?></h3>
              <span class="badge <?= $q['type'] === 'google_form' ? 'badge-new' : 'badge-read' ?>">
                <?= $q['type'] === 'google_form' ? 'Online Form' : 'PDF Quiz' ?>
              </span>
            </div>
          </div>
          <div class="quiz-card-body">
            <p style="font-size:13px;color:var(--muted);margin-bottom:14px;"><?= e($q['description']) ?></p>
            <?php if ($q['type'] === 'google_form'): ?>
              <button class="btn btn-primary btn-sm" onclick="openQuiz(<?= $q['id'] ?>, '<?= e($q['url']) ?>', '<?= e($q['title']) ?>')">
                <i class="bi bi-play-circle"></i> Start Assessment
              </button>
              <a href="<?= e($q['url']) ?>" target="_blank" class="btn btn-outline btn-sm">
                <i class="bi bi-box-arrow-up-right"></i> Open in New Tab
              </a>
            <?php else: ?>
              <button class="btn btn-primary btn-sm"
                      data-view-pdf="/uploads/resources/<?= rawurlencode($q['url']) ?>"
                      data-title="<?= e($q['title']) ?>">
                <i class="bi bi-eye"></i> View PDF
              </button>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Inline Quiz Viewer -->
      <div id="quiz-viewer" class="hidden">
        <div class="card">
          <div class="card-header">
            <h2 id="quiz-frame-title" style="font-size:15px;"></h2>
            <button class="btn btn-outline btn-sm" onclick="closeQuiz()">
              <i class="bi bi-x-lg"></i> Close
            </button>
          </div>
          <div class="quiz-frame-wrap">
            <iframe id="quiz-frame" src="" allowfullscreen></iframe>
          </div>
        </div>
      </div>

      <?php endif; ?>

      <!-- Tips Section -->
      <div class="card mt-4">
        <div class="card-header"><h2><i class="bi bi-lightbulb-fill" style="color:var(--warning);margin-right:8px;"></i>Tips for Best Results</h2></div>
        <div class="card-body">
          <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;">
            <?php
            $tips = [
              ['bi-clock','Take Your Time','Don\'t rush. Read each question carefully before answering.'],
              ['bi-person-check','Be Honest','Answer based on how you actually feel, not how you want to appear.'],
              ['bi-wifi','Stable Connection','Ensure you have a stable internet connection before starting.'],
              ['bi-moon','Choose Right Moment','Take assessments when you are relaxed and focused.'],
            ];
            foreach ($tips as [$icon, $title, $desc]):
            ?>
            <div style="display:flex;gap:12px;align-items:flex-start;">
              <div style="width:36px;height:36px;border-radius:10px;background:#FEF3C7;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi <?= $icon ?>" style="color:var(--warning);font-size:16px;"></i>
              </div>
              <div>
                <strong style="font-size:13px;display:block;margin-bottom:3px;"><?= $title ?></strong>
                <span style="font-size:12px;color:var(--muted);"><?= $desc ?></span>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="/assets/js/main.js"></script>
<script>
function openQuiz(id, url, title) {
  document.getElementById('quiz-frame-title').textContent = title;
  document.getElementById('quiz-frame').src = url;
  const viewer = document.getElementById('quiz-viewer');
  viewer.classList.remove('hidden');
  viewer.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
function closeQuiz() {
  document.getElementById('quiz-viewer').classList.add('hidden');
  document.getElementById('quiz-frame').src = '';
}
</script>
</body>
</html>
