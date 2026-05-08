<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

startSecureSession();
if (!empty($_SESSION['user_id'])) { header('Location: /student/dashboard.php'); exit; }

$errors = [];
$vals   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['_csrf'] ?? '')) {
        $errors['general'] = 'Invalid request.';
    } else {
        $vals = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email'     => strtolower(trim($_POST['email'] ?? '')),
            'gender'    => $_POST['gender'] ?? '',
            'phone'     => trim($_POST['phone'] ?? ''),
            'province'  => trim($_POST['province'] ?? ''),
            'city'      => trim($_POST['city'] ?? ''),
        ];
        $password  = $_POST['password']  ?? '';
        $password2 = $_POST['password2'] ?? '';

        if (empty($vals['full_name']))   $errors['full_name'] = 'Full name is required.';
        if (!filter_var($vals['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Valid email required.';
        if (strlen($password) < 8)       $errors['password']  = 'Password must be at least 8 characters.';
        if ($password !== $password2)    $errors['password2'] = 'Passwords do not match.';

        if (empty($errors)) {
            $check = db()->prepare('SELECT id FROM users WHERE email = ?');
            $check->execute([$vals['email']]);
            if ($check->fetch()) {
                $errors['email'] = 'This email is already registered.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                $ins  = db()->prepare('INSERT INTO users (full_name, email, password, gender, phone, province, city) VALUES (?,?,?,?,?,?,?)');
                $ins->execute([$vals['full_name'], $vals['email'], $hash, $vals['gender'], $vals['phone'], $vals['province'], $vals['city']]);
                session_regenerate_id(true);
                $_SESSION['user_id']   = db()->lastInsertId();
                $_SESSION['user_name'] = $vals['full_name'];
                $_SESSION['_last_activity'] = time();
                header('Location: /student/dashboard.php?welcome=1'); exit;
            }
        }
    }
}

$provinces = ['Punjab','Sindh','Khyber Pakhtunkhwa','Balochistan','Islamabad Capital Territory','Azad Kashmir','Gilgit-Baltistan'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — <?= APP_NAME ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    .auth-card { width: min(560px, 100%); }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    @media(max-width:480px){ .form-row { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
<div class="auth-bg">
  <div class="auth-card">
    <div class="auth-card-top">
      <img src="/assets/images/shikshalogo.jpg" alt="Logo" class="auth-logo">
      <h1>Create Account</h1>
      <p>Start your career journey today</p>
    </div>
    <div class="auth-card-body">

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-error"><i class="bi bi-x-circle"></i> <?= e($errors['general']) ?></div>
      <?php endif; ?>

      <form method="post" data-validate>
        <input type="hidden" name="_csrf" value="<?= csrf() ?>">

        <div class="form-group">
          <label class="form-label">Full Name *</label>
          <div class="input-icon">
            <i class="bi bi-person"></i>
            <input type="text" name="full_name" class="form-control <?= isset($errors['full_name']) ? 'error' : '' ?>"
                   required placeholder="Muhammad Ali" value="<?= e($vals['full_name'] ?? '') ?>">
          </div>
          <?php if (!empty($errors['full_name'])): ?><div class="form-error"><?= e($errors['full_name']) ?></div><?php endif; ?>
        </div>

        <div class="form-group">
          <label class="form-label">Email Address *</label>
          <div class="input-icon">
            <i class="bi bi-envelope"></i>
            <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'error' : '' ?>"
                   required placeholder="you@example.com" value="<?= e($vals['email'] ?? '') ?>">
          </div>
          <?php if (!empty($errors['email'])): ?><div class="form-error"><?= e($errors['email']) ?></div><?php endif; ?>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Password *</label>
            <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'error' : '' ?>"
                   required placeholder="Min 8 characters">
            <?php if (!empty($errors['password'])): ?><div class="form-error"><?= e($errors['password']) ?></div><?php endif; ?>
          </div>
          <div class="form-group">
            <label class="form-label">Confirm Password *</label>
            <input type="password" name="password2" class="form-control <?= isset($errors['password2']) ? 'error' : '' ?>"
                   required placeholder="Repeat password">
            <?php if (!empty($errors['password2'])): ?><div class="form-error"><?= e($errors['password2']) ?></div><?php endif; ?>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-control">
              <option value="">Select…</option>
              <?php foreach (['Male','Female','Other'] as $g): ?>
                <option value="<?= $g ?>" <?= ($vals['gender'] ?? '') === $g ? 'selected' : '' ?>><?= $g ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" placeholder="+92 300 0000000"
                   value="<?= e($vals['phone'] ?? '') ?>">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Province</label>
            <select name="province" class="form-control">
              <option value="">Select…</option>
              <?php foreach ($provinces as $p): ?>
                <option value="<?= $p ?>" <?= ($vals['province'] ?? '') === $p ? 'selected' : '' ?>><?= $p ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" placeholder="Karachi"
                   value="<?= e($vals['city'] ?? '') ?>">
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full btn-lg">
          <i class="bi bi-person-check"></i> Create Account
        </button>
      </form>

      <div class="divider"><span>Already have an account?</span></div>
      <a href="/login.php" class="btn btn-outline btn-full">
        <i class="bi bi-box-arrow-in-right"></i> Sign In
      </a>
    </div>
  </div>
</div>
<script src="/assets/js/main.js"></script>
</body>
</html>
