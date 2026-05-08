<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$user = currentUser();

$resources = db()->query('SELECT * FROM resources ORDER BY created_at DESC')->fetchAll();
$categories = ['Universities','Courses','Exams','Career','Industry','Other'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Resources — <?= APP_NAME ?></title>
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
        <span class="topbar-title">Manage Resources</span>
      </div>
      <div class="topbar-right">
        <button class="btn btn-primary btn-sm" onclick="openModal('upload-modal')">
          <i class="bi bi-plus-lg"></i> Add Resource
        </button>
        <div class="topbar-avatar"><?= e(strtoupper(substr($user['full_name'],0,1))) ?></div>
      </div>
    </header>

    <!-- CSRF for JS calls -->
    <input type="hidden" name="_csrf" value="<?= csrf() ?>">

    <div class="page-content">
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
        <div class="page-header" style="margin:0;">
          <h1>Resources</h1>
          <p><?= count($resources) ?> total resources</p>
        </div>
        <div class="input-icon" style="width:260px;">
          <i class="bi bi-search"></i>
          <input type="text" id="table-search" class="form-control" placeholder="Search resources…">
        </div>
      </div>

      <div class="card">
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Title</th>
                <th>Category</th>
                <th>File</th>
                <th>Status</th>
                <th>Added</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php if (empty($resources)): ?>
              <tr><td colspan="7"><div class="empty-state"><i class="bi bi-folder-x"></i><p>No resources yet. Add one!</p></div></td></tr>
            <?php else: ?>
            <?php foreach ($resources as $i => $r): ?>
              <tr class="searchable-row">
                <td style="color:var(--muted);font-size:12px;"><?= $i+1 ?></td>
                <td>
                  <div style="font-weight:600;font-size:13.5px;"><?= e($r['title']) ?></div>
                  <?php if ($r['description']): ?>
                    <div style="font-size:12px;color:var(--muted);"><?= e(mb_substr($r['description'],0,55)) ?>…</div>
                  <?php endif; ?>
                </td>
                <td><span class="badge badge-new"><?= e($r['category']) ?></span></td>
                <td>
                  <?php if ($r['file_name']): ?>
                    <a href="/uploads/resources/<?= rawurlencode($r['file_name']) ?>" target="_blank"
                       style="font-size:12px;display:flex;align-items:center;gap:4px;">
                      <i class="bi bi-file-earmark-pdf" style="color:var(--danger);"></i>
                      <?= e(mb_substr($r['file_name'],0,28)) ?>
                    </a>
                  <?php else: ?>
                    <span style="color:var(--muted);font-size:12px;">No file</span>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="badge <?= $r['is_active'] ? 'badge-done' : 'badge-secondary' ?>">
                    <?= $r['is_active'] ? 'Active' : 'Hidden' ?>
                  </span>
                </td>
                <td style="font-size:12px;color:var(--muted);"><?= fmtDate($r['created_at']) ?></td>
                <td>
                  <div class="td-actions">
                    <?php if ($r['file_name']): ?>
                      <button class="btn btn-outline btn-sm"
                              data-view-pdf="/uploads/resources/<?= rawurlencode($r['file_name']) ?>"
                              data-title="<?= e($r['title']) ?>">
                        <i class="bi bi-eye"></i>
                      </button>
                    <?php endif; ?>
                    <button class="btn btn-outline btn-sm"
                            data-toggle-resource="<?= $r['id'] ?>">
                      <?= $r['is_active'] ? 'Disable' : 'Enable' ?>
                    </button>
                    <button class="btn btn-danger btn-sm"
                            data-delete-resource="<?= $r['id'] ?>"
                            data-title="<?= e($r['title']) ?>">
                      <i class="bi bi-trash"></i>
                    </button>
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

<!-- Upload Modal -->
<div class="modal-overlay" id="upload-modal">
  <div class="modal-box">
    <div class="modal-header">
      <h3><i class="bi bi-cloud-upload" style="margin-right:8px;color:var(--primary-lt);"></i>Add New Resource</h3>
      <button class="modal-close"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="modal-body">
      <form id="upload-resource-form" enctype="multipart/form-data">
        <input type="hidden" name="_csrf" value="<?= csrf() ?>">

        <div class="form-group">
          <label class="form-label">Title *</label>
          <input type="text" name="title" class="form-control" required placeholder="e.g. University Guide 2024">
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="2" placeholder="Brief description of this resource…"></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Category *</label>
          <select name="category" class="form-control" required>
            <option value="">Select category…</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= $c ?>"><?= $c ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">File (PDF/DOC)</label>
          <div class="upload-zone">
            <i class="bi bi-cloud-arrow-up"></i>
            <p>Drag & drop or <span>click to browse</span></p>
            <input type="file" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx" style="display:none;">
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline modal-close">Cancel</button>
      <button type="submit" form="upload-resource-form" class="btn btn-primary">
        <i class="bi bi-cloud-upload"></i> Upload Resource
      </button>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="/assets/js/main.js"></script>
</body>
</html>
