<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$user = currentUser();

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['_csrf'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'add') {
            $title = trim($_POST['title'] ?? '');
            $desc  = trim($_POST['description'] ?? '');
            $type  = $_POST['type'] ?? 'google_form';
            $url   = trim($_POST['url'] ?? '');
            if (empty($title) || empty($url)) {
                $error = 'Title and URL are required.';
            } else {
                db()->prepare('INSERT INTO quizzes (title, description, type, url) VALUES (?,?,?,?)')
                    ->execute([$title, $desc, $type, $url]);
                $success = 'Quiz added successfully!';
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            db()->prepare('DELETE FROM quizzes WHERE id = ?')->execute([$id]);
            $success = 'Quiz deleted.';
        } elseif ($action === 'toggle') {
            $id = (int)($_POST['id'] ?? 0);
            db()->prepare('UPDATE quizzes SET is_active = NOT is_active WHERE id = ?')->execute([$id]);
            $success = 'Quiz status updated.';
        }
    }
}

$quizzes = db()->query('SELECT * FROM quizzes ORDER BY created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Quizzes — <?= APP_NAME ?></title>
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
        <span class="topbar-title">Manage Quizzes</span>
      </div>
      <div class="topbar-right">
        <button class="btn btn-primary btn-sm" onclick="openModal('add-quiz-modal')">
          <i class="bi bi-plus-lg"></i> Add Quiz
        </button>
        <div class="topbar-avatar"><?= e(strtoupper(substr($user['full_name'],0,1))) ?></div>
      </div>
    </header>

    <div class="page-content">
      <?php if ($success): ?>
        <div class="alert alert-success" data-auto-dismiss><i class="bi bi-check-circle"></i> <?= e($success) ?></div>
      <?php elseif ($error): ?>
        <div class="alert alert-error" data-auto-dismiss><i class="bi bi-x-circle"></i> <?= e($error) ?></div>
      <?php endif; ?>

      <div class="page-header">
        <h1>Quizzes & Assessments</h1>
        <p><?= count($quizzes) ?> total quizzes</p>
      </div>

      <div class="card">
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr><th>#</th><th>Title</th><th>Type</th><th>URL</th><th>Status</th><th>Created</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($quizzes)): ?>
              <tr><td colspan="7"><div class="empty-state"><i class="bi bi-clipboard-x"></i><p>No quizzes yet.</p></div></td></tr>
            <?php else: ?>
            <?php foreach ($quizzes as $i => $q): ?>
              <tr>
                <td style="color:var(--muted);font-size:12px;"><?= $i+1 ?></td>
                <td>
                  <div style="font-weight:600;"><?= e($q['title']) ?></div>
                  <?php if ($q['description']): ?>
                    <div style="font-size:12px;color:var(--muted);"><?= e(mb_substr($q['description'],0,55)) ?></div>
                  <?php endif; ?>
                </td>
                <td><span class="badge <?= $q['type'] === 'google_form' ? 'badge-new' : 'badge-read' ?>"><?= $q['type'] === 'google_form' ? 'Google Form' : 'PDF' ?></span></td>
                <td>
                  <a href="<?= e($q['url']) ?>" target="_blank" style="font-size:12px;max-width:200px;display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    <?= e($q['url']) ?>
                  </a>
                </td>
                <td><span class="badge <?= $q['is_active'] ? 'badge-done' : 'badge-secondary' ?>"><?= $q['is_active'] ? 'Active' : 'Hidden' ?></span></td>
                <td style="font-size:12px;color:var(--muted);"><?= fmtDate($q['created_at']) ?></td>
                <td>
                  <div class="td-actions">
                    <form method="post" style="display:inline;">
                      <input type="hidden" name="_csrf" value="<?= csrf() ?>">
                      <input type="hidden" name="action" value="toggle">
                      <input type="hidden" name="id" value="<?= $q['id'] ?>">
                      <button type="submit" class="btn btn-outline btn-sm">
                        <?= $q['is_active'] ? 'Disable' : 'Enable' ?>
                      </button>
                    </form>
                    <form method="post" style="display:inline;" onsubmit="return confirm('Delete this quiz?');">
                      <input type="hidden" name="_csrf" value="<?= csrf() ?>">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= $q['id'] ?>">
                      <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Add Quiz Modal -->
<div class="modal-overlay" id="add-quiz-modal">
  <div class="modal-box">
    <div class="modal-header">
      <h3><i class="bi bi-plus-circle" style="margin-right:8px;color:var(--primary-lt);"></i>Add New Quiz</h3>
      <button class="modal-close"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="modal-body">
      <form method="post" data-validate id="add-quiz-form">
        <input type="hidden" name="_csrf" value="<?= csrf() ?>">
        <input type="hidden" name="action" value="add">
        <div class="form-group">
          <label class="form-label">Title *</label>
          <input type="text" name="title" class="form-control" required placeholder="e.g. Psychometric Evaluation">
          <div class="form-error"></div>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="2" placeholder="What is this quiz about?"></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Type</label>
          <select name="type" class="form-control">
            <option value="google_form">Google Form</option>
            <option value="pdf">PDF Document</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">URL / Link *</label>
          <input type="url" name="url" class="form-control" required placeholder="https://forms.gle/…">
          <div class="form-hint">Paste the full Google Form URL or file path.</div>
          <div class="form-error"></div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline modal-close">Cancel</button>
      <button type="submit" form="add-quiz-form" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Quiz
      </button>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="/assets/js/main.js"></script>
</body>
</html>
