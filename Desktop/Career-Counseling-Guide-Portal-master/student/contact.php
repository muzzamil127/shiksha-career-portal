<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireStudent();
$user = currentUser();

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['_csrf'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $subject = trim($_POST['subject'] ?? '');
        $phone   = trim($_POST['phone']   ?? '');
        $message = trim($_POST['message'] ?? '');

        if (empty($subject) || empty($message)) {
            $error = 'Subject and message are required.';
        } else {
            $stmt = db()->prepare(
                'INSERT INTO contact_requests (user_id, name, email, phone, subject, message) VALUES (?,?,?,?,?,?)'
            );
            $stmt->execute([
                $_SESSION['user_id'],
                $user['full_name'],
                $user['email'],
                $phone ?: $user['phone'],
                $subject,
                $message,
            ]);
            $success = 'Your message has been sent! Our team will respond within 24–48 hours.';
        }
    }
}

$myRequests = db()->prepare('SELECT * FROM contact_requests WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
$myRequests->execute([$_SESSION['user_id']]);
$myRequests = $myRequests->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us — <?= APP_NAME ?></title>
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
        <span class="topbar-title">Contact Us</span>
      </div>
      <div class="topbar-right">
        <div class="topbar-avatar"><?= e(strtoupper(substr($user['full_name'],0,1))) ?></div>
        <span class="topbar-name"><?= e(explode(' ',$user['full_name'])[0]) ?></span>
      </div>
    </header>

    <div class="page-content">
      <div class="page-header">
        <h1>Contact Support</h1>
        <p>Have a question or need help? Our team is here for you.</p>
      </div>

      <div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start;">

        <div class="card">
          <div class="card-header">
            <h2><i class="bi bi-envelope-paper-fill" style="color:var(--primary-lt);margin-right:8px;"></i>Send a Message</h2>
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

              <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="form-group">
                  <label class="form-label">Your Name</label>
                  <input type="text" class="form-control" value="<?= e($user['full_name']) ?>" readonly style="background:var(--bg);">
                </div>
                <div class="form-group">
                  <label class="form-label">Email</label>
                  <input type="email" class="form-control" value="<?= e($user['email']) ?>" readonly style="background:var(--bg);">
                </div>
              </div>

              <div class="form-group">
                <label class="form-label">Phone (optional)</label>
                <input type="text" name="phone" class="form-control"
                       placeholder="+92 300 0000000"
                       value="<?= e($_POST['phone'] ?? $user['phone'] ?? '') ?>">
              </div>

              <div class="form-group">
                <label class="form-label">Subject *</label>
                <select name="subject" class="form-control" required>
                  <option value="">Select a topic…</option>
                  <?php
                  $subjects = ['General Inquiry','Career Counseling','University Admission Help','Resource Request','Technical Issue','Other'];
                  foreach ($subjects as $s):
                  ?>
                    <option value="<?= $s ?>" <?= ($_POST['subject'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                  <?php endforeach; ?>
                </select>
                <div class="form-error"></div>
              </div>

              <div class="form-group">
                <label class="form-label">Message *</label>
                <textarea name="message" class="form-control" required
                          placeholder="Describe your question or issue in detail…"><?= e($_POST['message'] ?? '') ?></textarea>
                <div class="form-error"></div>
              </div>

              <button type="submit" class="btn btn-primary btn-full">
                <i class="bi bi-send-fill"></i> Send Message
              </button>
            </form>
          </div>
        </div>

        <!-- Info sidebar -->
        <div style="display:flex;flex-direction:column;gap:18px;">
          <div class="card">
            <div class="card-header"><h2>Contact Information</h2></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:16px;">
              <?php
              $contacts = [
                ['bi-envelope-fill','Email','support@shiksha.edu.pk'],
                ['bi-telephone-fill','Phone','+92 21 0000000'],
                ['bi-geo-alt-fill','Location','Bahria University, Karachi Campus'],
                ['bi-clock-fill','Hours','Mon–Fri, 9:00 AM – 5:00 PM'],
              ];
              foreach ($contacts as [$icon, $label, $val]):
              ?>
              <div style="display:flex;gap:12px;align-items:flex-start;">
                <div style="width:34px;height:34px;border-radius:9px;background:#EDE9FE;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  <i class="bi <?= $icon ?>" style="color:var(--primary-lt);font-size:15px;"></i>
                </div>
                <div>
                  <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);"><?= $label ?></div>
                  <div style="font-size:13.5px;font-weight:500;"><?= e($val) ?></div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <?php if (!empty($myRequests)): ?>
          <div class="card">
            <div class="card-header"><h2>Your Recent Requests</h2></div>
            <div class="card-body" style="padding:0;">
              <?php foreach ($myRequests as $req): ?>
              <div style="padding:13px 18px;border-bottom:1px solid var(--border);">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                  <span style="font-size:13px;font-weight:600;"><?= e($req['subject']) ?></span>
                  <span class="badge <?= badgeClass($req['status']) ?>"><?= e($req['status']) ?></span>
                </div>
                <div style="font-size:12px;color:var(--muted);"><?= fmtDate($req['created_at']) ?></div>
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
</body>
</html>
