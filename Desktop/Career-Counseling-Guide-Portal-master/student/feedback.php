<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireStudent();
$user = currentUser();

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['_csrf'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $rating  = (int)($_POST['rating'] ?? 5);
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (empty($message)) {
            $error = 'Message is required.';
        } elseif ($rating < 1 || $rating > 5) {
            $error = 'Please select a rating.';
        } else {
            $stmt = db()->prepare(
                'INSERT INTO feedback (user_id, name, email, rating, subject, message) VALUES (?,?,?,?,?,?)'
            );
            $stmt->execute([
                $_SESSION['user_id'],
                $user['full_name'],
                $user['email'],
                $rating,
                $subject,
                $message,
            ]);
            $success = 'Thank you for your feedback! We really appreciate it.';
        }
    }
}

// Past feedback by this user
$past = db()->prepare('SELECT * FROM feedback WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
$past->execute([$_SESSION['user_id']]);
$pastFeedback = $past->fetchAll();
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
  <?php require __DIR__ . '/../includes/sidebar_student.php'; ?>

  <div class="main-area">
    <header class="topbar">
      <div style="display:flex;align-items:center;gap:12px;">
        <button class="menu-toggle"><i class="bi bi-list"></i></button>
        <span class="topbar-title">Feedback</span>
      </div>
      <div class="topbar-right">
        <div class="topbar-avatar"><?= e(strtoupper(substr($user['full_name'],0,1))) ?></div>
        <span class="topbar-name"><?= e(explode(' ',$user['full_name'])[0]) ?></span>
      </div>
    </header>

    <div class="page-content">
      <div class="page-header">
        <h1>Share Your Feedback</h1>
        <p>Your feedback helps us improve the platform for everyone.</p>
      </div>

      <div style="display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start;">

        <!-- Feedback Form -->
        <div class="card">
          <div class="card-header">
            <h2><i class="bi bi-chat-heart-fill" style="color:var(--primary-lt);margin-right:8px;"></i>Submit Feedback</h2>
          </div>
          <div class="card-body">
            <?php if ($success): ?>
              <div class="alert alert-success" data-auto-dismiss>
                <i class="bi bi-check-circle-fill"></i> <?= e($success) ?>
              </div>
            <?php endif; ?>
            <?php if ($error): ?>
              <div class="alert alert-error" data-auto-dismiss>
                <i class="bi bi-x-circle"></i> <?= e($error) ?>
              </div>
            <?php endif; ?>

            <form method="post" data-validate>
              <input type="hidden" name="_csrf" value="<?= csrf() ?>">

              <!-- Star Rating -->
              <div class="form-group">
                <label class="form-label">Overall Rating *</label>
                <div class="star-rating" id="star-wrap">
                  <?php for ($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>"
                           <?= (($_POST['rating'] ?? 5) == $i) ? 'checked' : '' ?>>
                    <label for="star<?= $i ?>" title="<?= $i ?> star<?= $i>1?'s':'' ?>">&#9733;</label>
                  <?php endfor; ?>
                </div>
                <div class="form-hint" id="rating-hint">Select your rating</div>
              </div>

              <div class="form-group">
                <label class="form-label">Subject</label>
                <input type="text" name="subject" class="form-control"
                       placeholder="e.g. Platform experience, Resource quality…"
                       value="<?= e($_POST['subject'] ?? '') ?>">
              </div>

              <div class="form-group">
                <label class="form-label">Your Message *</label>
                <textarea name="message" class="form-control" required
                          placeholder="Tell us what you liked or what could be improved…"><?= e($_POST['message'] ?? '') ?></textarea>
                <div class="form-error"></div>
              </div>

              <button type="submit" class="btn btn-primary btn-full">
                <i class="bi bi-send-fill"></i> Submit Feedback
              </button>
            </form>
          </div>
        </div>

        <!-- Sidebar info -->
        <div style="display:flex;flex-direction:column;gap:18px;">
          <div class="card">
            <div class="card-header"><h2>Why Your Feedback Matters</h2></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
              <?php
              $points = [
                ['bi-arrow-up-circle','Improve Resources','Your input helps us add better guides and PDFs.'],
                ['bi-tools','Fix Issues','Report bugs or problems so we can fix them quickly.'],
                ['bi-people','Help Others','Better platform benefits all students who use it.'],
              ];
              foreach ($points as [$icon, $title, $desc]):
              ?>
              <div style="display:flex;gap:12px;align-items:flex-start;">
                <div style="width:34px;height:34px;border-radius:9px;background:#EDE9FE;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  <i class="bi <?= $icon ?>" style="color:var(--primary-lt);font-size:15px;"></i>
                </div>
                <div>
                  <strong style="font-size:13px;display:block;"><?= $title ?></strong>
                  <span style="font-size:12px;color:var(--muted);"><?= $desc ?></span>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <?php if (!empty($pastFeedback)): ?>
          <div class="card">
            <div class="card-header"><h2>Your Past Feedback</h2></div>
            <div class="card-body" style="padding:0;">
              <?php foreach ($pastFeedback as $f): ?>
              <div style="padding:14px 18px;border-bottom:1px solid var(--border);">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:5px;">
                  <span style="font-size:12px;color:var(--muted);"><?= fmtDate($f['created_at']) ?></span>
                  <span style="color:var(--warning);font-size:14px;"><?= str_repeat('★', $f['rating']) . str_repeat('☆', 5 - $f['rating']) ?></span>
                </div>
                <?php if ($f['subject']): ?>
                  <div style="font-size:13px;font-weight:600;margin-bottom:3px;"><?= e($f['subject']) ?></div>
                <?php endif; ?>
                <div style="font-size:12.5px;color:var(--muted);"><?= e(mb_substr($f['message'], 0, 80)) . (mb_strlen($f['message']) > 80 ? '…' : '') ?></div>
                <div style="margin-top:5px;">
                  <span class="badge <?= badgeClass($f['status']) ?>"><?= e($f['status']) ?></span>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="/assets/js/main.js"></script>
<script>
const hints = ['','Terrible','Poor','Okay','Good','Excellent'];
document.querySelectorAll('.star-rating input').forEach(input => {
  input.addEventListener('change', () => {
    document.getElementById('rating-hint').textContent = hints[input.value] || '';
  });
});
</script>
</body>
</html>
