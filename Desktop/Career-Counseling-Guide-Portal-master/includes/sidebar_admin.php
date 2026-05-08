<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$user = currentUser();
$initials = strtoupper(substr($user['full_name'] ?? 'A', 0, 1));
?>
<div class="sidebar-overlay"></div>
<aside class="sidebar">
  <div class="sidebar-brand">
    <img src="/assets/images/shikshalogo.jpg" alt="Logo">
    <span><?= APP_NAME ?> Admin</span>
  </div>

  <div class="sidebar-section">
    <div class="sidebar-section-label">Overview</div>
    <nav>
      <ul>
        <li><a href="/admin/dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
          <i class="bi bi-speedometer2"></i><span>Dashboard</span></a></li>
      </ul>
    </nav>
  </div>

  <div class="sidebar-section">
    <div class="sidebar-section-label">Content</div>
    <nav>
      <ul>
        <li><a href="/admin/resources.php" class="<?= $currentPage === 'resources.php' ? 'active' : '' ?>">
          <i class="bi bi-file-earmark-pdf-fill"></i><span>Resources</span></a></li>
        <li><a href="/admin/quizzes.php" class="<?= $currentPage === 'quizzes.php' ? 'active' : '' ?>">
          <i class="bi bi-patch-question-fill"></i><span>Quizzes</span></a></li>
      </ul>
    </nav>
  </div>

  <div class="sidebar-section">
    <div class="sidebar-section-label">Students</div>
    <nav>
      <ul>
        <li><a href="/admin/users.php" class="<?= $currentPage === 'users.php' ? 'active' : '' ?>">
          <i class="bi bi-people-fill"></i><span>Students</span></a></li>
        <li><a href="/admin/feedback.php" class="<?= $currentPage === 'feedback.php' ? 'active' : '' ?>">
          <i class="bi bi-chat-square-dots-fill"></i><span>Feedback</span></a></li>
        <li><a href="/admin/contacts.php" class="<?= $currentPage === 'contacts.php' ? 'active' : '' ?>">
          <i class="bi bi-inbox-fill"></i><span>Contact Requests</span></a></li>
      </ul>
    </nav>
  </div>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="avatar"><?= e($initials) ?></div>
      <div class="info">
        <div class="name"><?= e($user['full_name'] ?? 'Admin') ?></div>
        <div class="role">Administrator</div>
      </div>
    </div>
    <form action="/logout.php" method="post">
      <input type="hidden" name="_csrf" value="<?= csrf() ?>">
      <button type="submit" class="btn-logout">
        <i class="bi bi-box-arrow-left"></i><span>Logout</span>
      </button>
    </form>
  </div>
</aside>
