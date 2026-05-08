<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

startSecureSession();
if (!empty($_SESSION['user_id']))  { header('Location: /student/dashboard.php'); exit; }
if (!empty($_SESSION['admin_id'])) { header('Location: /admin/dashboard.php');   exit; }

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['_csrf'] ?? '')) { $error = 'Invalid request. Please try again.'; }
    else {
        $role     = $_POST['role']     ?? 'student';
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $error = 'Please enter your credentials.';
        } elseif ($role === 'admin') {
            $stmt = db()->prepare('SELECT * FROM admin_users WHERE username = ? OR email = ? LIMIT 1');
            $stmt->execute([$username, $username]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id']   = $admin['id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['_last_activity'] = time();
                header('Location: /admin/dashboard.php'); exit;
            } else { $error = 'Invalid admin credentials.'; }
        } else {
            $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['_last_activity'] = time();
                db()->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$user['id']]);
                header('Location: /student/dashboard.php'); exit;
            } else { $error = 'Invalid email or password.'; }
        }
    }
}

$defaultRole = $_GET['role'] ?? 'student';
$expired     = isset($_GET['expired']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — <?= APP_NAME ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<div class="auth-bg">
  <div class="auth-card">
    <div class="auth-card-top">
      <img src="/assets/images/shikshalogo.jpg" alt="Logo" class="auth-logo">
      <h1>Welcome Back</h1>
      <p>Sign in to continue your journey</p>
    </div>
    <div class="auth-card-body">

      <?php if ($expired): ?>
        <div class="alert alert-warning" data-auto-dismiss>
          <i class="bi bi-clock"></i> Your session expired. Please log in again.
        </div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert alert-error" data-auto-dismiss>
          <i class="bi bi-exclamation-circle"></i> <?= e($error) ?>
        </div>
      <?php endif; ?>

      <!-- Role Tabs -->
      <div class="auth-tabs" id="role-tabs">
        <button class="auth-tab <?= $defaultRole === 'student' ? 'active' : '' ?>" onclick="switchRole('student')">
          <i class="bi bi-mortarboard"></i> Student
        </button>
        <button class="auth-tab <?= $defaultRole === 'admin' ? 'active' : '' ?>" onclick="switchRole('admin')">
          <i class="bi bi-shield-lock"></i> Admin
        </button>
      </div>

      <form method="post" data-validate id="login-form">
        <input type="hidden" name="_csrf" value="<?= csrf() ?>">
        <input type="hidden" name="role" id="role-input" value="<?= e($defaultRole) ?>">

        <div class="form-group">
          <label class="form-label" id="username-label">
            <?= $defaultRole === 'admin' ? 'Username or Email' : 'Email Address' ?>
          </label>
          <div class="input-icon">
            <i class="bi bi-person"></i>
            <input type="text" name="username" class="form-control" required
                   placeholder="<?= $defaultRole === 'admin' ? 'Enter username' : 'you@example.com' ?>"
                   value="<?= e($_POST['username'] ?? '') ?>">
          </div>
          <div class="form-error"></div>
        </div>

        <div class="form-group">
          <label class="form-label">Password</label>
          <div class="input-icon">
            <i class="bi bi-lock"></i>
            <input type="password" name="password" id="pw-field" class="form-control" required placeholder="Enter password">
            <i class="bi bi-eye toggle-pw" onclick="togglePw()" style="left:auto;right:12px;cursor:pointer;"></i>
          </div>
          <div class="form-error"></div>
        </div>

        <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:8px;">
          <i class="bi bi-box-arrow-in-right"></i> Sign In
        </button>
      </form>

      <div class="divider"><span>Don't have an account?</span></div>
      <a href="/register.php" class="btn btn-outline btn-full">
        <i class="bi bi-person-plus"></i> Create Student Account
      </a>

    </div>
  </div>
</div>

<script>
function switchRole(role) {
  document.getElementById('role-input').value = role;
  document.querySelectorAll('.auth-tab').forEach((t, i) => t.classList.toggle('active', (i===0 && role==='student')||(i===1 && role==='admin')));
  const isAdmin = role === 'admin';
  document.getElementById('username-label').textContent = isAdmin ? 'Username or Email' : 'Email Address';
  document.querySelector('[name=username]').placeholder = isAdmin ? 'Enter username' : 'you@example.com';
}
function togglePw() {
  const f = document.getElementById('pw-field');
  f.type = f.type === 'password' ? 'text' : 'password';
}
</script>
<script src="/assets/js/main.js"></script>
</body>
</html>
