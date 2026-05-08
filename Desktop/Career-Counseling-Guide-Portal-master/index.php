<?php
require_once __DIR__ . '/includes/auth.php';
startSecureSession();
if (!empty($_SESSION['user_id']))  { header('Location: /student/dashboard.php'); exit; }
if (!empty($_SESSION['admin_id'])) { header('Location: /admin/dashboard.php');   exit; }
require_once __DIR__ . '/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Shiksha Career Portal — Your guide to universities, courses, assessments, and career planning in Pakistan.">
  <title><?= APP_NAME ?> — Discover Your Path</title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body { background: var(--surface); }
    .nav-top {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      padding: 16px 40px;
      display: flex; align-items: center; justify-content: space-between;
      background: rgba(59,7,100,.85);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(255,255,255,.1);
    }
    .nav-logo { display: flex; align-items: center; gap: 10px; }
    .nav-logo img { width: 34px; height: 34px; border-radius: 8px; }
    .nav-logo span { font-size: 15px; font-weight: 700; color: #fff; }
    .nav-actions { display: flex; gap: 10px; }
    .how-section { background: var(--bg); padding: 80px 28px; }
    .steps-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 24px; margin-top: 48px; }
    .step-card { text-align: center; padding: 32px 20px; }
    .step-num {
      width: 52px; height: 52px; border-radius: 50%;
      background: linear-gradient(135deg, var(--primary-lt), var(--accent));
      color: #fff; font-size: 20px; font-weight: 800;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 16px;
      box-shadow: 0 4px 16px rgba(124,58,237,.3);
    }
    .step-card h3 { font-size: 15px; font-weight: 700; margin-bottom: 8px; }
    .step-card p  { font-size: 13px; color: var(--muted); }
    .cta-section {
      background: linear-gradient(135deg, var(--primary-dark), var(--primary-lt));
      padding: 80px 28px; text-align: center;
    }
    .cta-section h2 { font-size: clamp(26px,4vw,40px); font-weight: 800; color: #fff; margin-bottom: 14px; }
    .cta-section p  { color: rgba(255,255,255,.8); font-size: 16px; margin-bottom: 32px; }
    .footer { background: var(--primary-dark); color: rgba(255,255,255,.6); padding: 40px 28px; text-align: center; font-size: 13px; }
    .footer strong { color: #fff; }
    @media(max-width:600px){ .nav-top { padding: 12px 18px; } .hero-content { padding: 100px 18px 60px; } }
  </style>
</head>
<body>

<!-- Navigation -->
<nav class="nav-top">
  <div class="nav-logo">
    <img src="/assets/images/shikshalogo.jpg" alt="Shiksha">
    <span><?= APP_NAME ?></span>
  </div>
  <div class="nav-actions">
    <a href="/login.php" class="btn-hero btn-hero-outline" style="padding:9px 20px;font-size:13px;">Sign In</a>
    <a href="/register.php" class="btn-hero btn-hero-white" style="padding:9px 20px;font-size:13px;">Get Started</a>
  </div>
</nav>

<!-- Hero -->
<section class="landing-hero" style="padding-top:64px;">
  <div class="hero-content">
    <div class="hero-text">
      <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.15);backdrop-filter:blur(8px);padding:6px 14px;border-radius:99px;margin-bottom:20px;">
        <i class="bi bi-stars" style="color:#FDE68A;"></i>
        <span style="font-size:12px;font-weight:600;color:rgba(255,255,255,.9);">Pakistan's Career Guide Platform</span>
      </div>
      <h1>Shape Your<br><span style="color:#C4B5FD;">Future Career</span><br>With Confidence</h1>
      <p>Access curated resources, take psychometric assessments, explore universities, and discover your ideal career path — all in one place.</p>
      <div class="hero-actions">
        <a href="/register.php" class="btn-hero btn-hero-white">
          <i class="bi bi-rocket-takeoff"></i> Start For Free
        </a>
        <a href="/login.php" class="btn-hero btn-hero-outline">
          <i class="bi bi-box-arrow-in-right"></i> Sign In
        </a>
      </div>
      <div style="margin-top:32px;display:flex;gap:24px;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:8px;color:rgba(255,255,255,.8);font-size:13px;">
          <i class="bi bi-check-circle-fill" style="color:#6EE7B7;"></i> Free to join
        </div>
        <div style="display:flex;align-items:center;gap:8px;color:rgba(255,255,255,.8);font-size:13px;">
          <i class="bi bi-check-circle-fill" style="color:#6EE7B7;"></i> Curated resources
        </div>
        <div style="display:flex;align-items:center;gap:8px;color:rgba(255,255,255,.8);font-size:13px;">
          <i class="bi bi-check-circle-fill" style="color:#6EE7B7;"></i> Expert assessments
        </div>
      </div>
    </div>

    <div class="hero-card">
      <h2><i class="bi bi-compass" style="margin-right:8px;"></i>What You Get</h2>
      <?php
      $features = [
        ['bi-book-half',          'Learning Resources',    'PDFs on universities, courses, exams & industry'],
        ['bi-clipboard-data',     'Career Assessments',    'Psychometric & skills evaluation quizzes'],
        ['bi-building-check',     'University Explorer',   'Detailed guides to top Pakistani universities'],
        ['bi-briefcase-fill',     'Internship Guide',      'Find internships and professional certifications'],
        ['bi-graph-up-arrow',     'Industry Insights',     'Stay updated on job market trends'],
      ];
      foreach ($features as [$icon, $name, $desc]):
      ?>
      <div class="feature-item">
        <div class="ficon"><i class="bi <?= $icon ?>"></i></div>
        <div class="ftext"><strong><?= $name ?></strong><span><?= $desc ?></span></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Features Section -->
<section>
  <div class="landing-section">
    <div class="section-label">Why Shiksha</div>
    <h2 class="section-title">Everything You Need to Decide</h2>
    <p class="section-sub">From choosing a university to acing competitive exams — we have the tools and resources to guide every step.</p>

    <div class="features-grid">
      <?php
      $cards = [
        ['bi-mortarboard-fill',   'University Guidance',   'Explore comprehensive guides to universities across Pakistan, their programs, eligibility, and admission processes.', 'purple'],
        ['bi-clipboard-check',    'Psychometric Tests',    'Scientifically designed assessments that help you identify your personality type, aptitude, and ideal career path.', 'blue'],
        ['bi-file-earmark-richtext', 'Rich Resources',    'Curated PDFs on courses, exam prep, internships, and industry insights — always kept up to date by our team.', 'green'],
        ['bi-chat-dots',          'Direct Support',        'Submit feedback or contact our career counselors directly. We respond to every query personally.', 'amber'],
        ['bi-shield-check',       'Trusted & Secure',      'Your data is protected. We use industry-standard encryption and follow best practices in data security.', 'cyan'],
        ['bi-phone',              'Mobile Friendly',       'Access everything from your phone or tablet. Our responsive design ensures a great experience on any device.', 'purple'],
      ];
      foreach ($cards as [$icon, $title, $desc, $color]):
      ?>
      <div class="feature-card">
        <div class="icon"><i class="bi <?= $icon ?>"></i></div>
        <h3><?= $title ?></h3>
        <p><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- How It Works -->
<section class="how-section">
  <div style="max-width:1200px;margin:0 auto;">
    <div class="section-label">Getting Started</div>
    <h2 class="section-title">Up and Running in Minutes</h2>
    <p class="section-sub">Four simple steps to unlock your personalized career guide.</p>
    <div class="steps-grid">
      <?php
      $steps = [
        ['Create Account', 'Sign up with your email in under 60 seconds. Completely free.'],
        ['Explore Resources', 'Browse PDFs on universities, courses, exams, and careers.'],
        ['Take Assessments', 'Complete psychometric and skills tests to know yourself better.'],
        ['Plan Your Path', 'Use insights from resources and tests to choose your career.'],
      ];
      foreach ($steps as $i => [$title, $desc]):
      ?>
      <div class="step-card">
        <div class="step-num"><?= $i+1 ?></div>
        <h3><?= $title ?></h3>
        <p><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <h2>Ready to Find Your Path?</h2>
  <p>Join students across Pakistan who use Shiksha to plan their careers.</p>
  <a href="/register.php" class="btn-hero btn-hero-white">
    <i class="bi bi-rocket-takeoff"></i> Create Free Account
  </a>
</section>

<!-- Footer -->
<footer class="footer">
  <p>&copy; <?= date('Y') ?> <strong><?= APP_NAME ?></strong> — Bahria University Karachi Campus. All rights reserved.</p>
  <p style="margin-top:6px;">
    <a href="/login.php" style="color:rgba(255,255,255,.5);margin:0 8px;">Login</a> ·
    <a href="/register.php" style="color:rgba(255,255,255,.5);margin:0 8px;">Register</a>
  </p>
</footer>

<script src="/assets/js/main.js"></script>
</body>
</html>
