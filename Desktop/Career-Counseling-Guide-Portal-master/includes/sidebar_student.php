<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$user = currentUser();
$initials = strtoupper(substr($user['full_name'] ?? 'S', 0, 1));
?>
<div class="sidebar-overlay"></div>
<aside class="sidebar">
  <div class="sidebar-brand">
    <img src="/assets/images/shikshalogo.jpg" alt="Logo">
    <span><?= APP_NAME ?></span>
  </div>

  <div class="sidebar-section">
    <div class="sidebar-section-label">Main Menu</div>
    <nav>
      <ul>
        <li><a href="/student/dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
          <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a></li>
        <li><a href="/student/resources.php" class="<?= $currentPage === 'resources.php' ? 'active' : '' ?>">
          <i class="bi bi-book-fill"></i><span>Resources</span></a></li>
        <li><a href="/student/assessments.php" class="<?= $currentPage === 'assessments.php' ? 'active' : '' ?>">
          <i class="bi bi-clipboard-check-fill"></i><span>Assessments</span></a></li>
      </ul>
    </nav>
  </div>

  <div class="sidebar-section">
    <div class="sidebar-section-label">Support</div>
    <nav>
      <ul>
        <li><a href="/student/feedback.php" class="<?= $currentPage === 'feedback.php' ? 'active' : '' ?>">
          <i class="bi bi-chat-dots-fill"></i><span>Feedback</span></a></li>
        <li><a href="/student/contact.php" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">
          <i class="bi bi-envelope-fill"></i><span>Contact Us</span></a></li>
      </ul>
    </nav>
  </div>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="avatar"><?= e($initials) ?></div>
      <div class="info">
        <div class="name"><?= e($user['full_name'] ?? 'Student') ?></div>
        <div class="role">Student</div>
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
