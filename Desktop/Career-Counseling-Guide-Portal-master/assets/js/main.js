/* ============================================================
   Shiksha Career Portal — main.js
   ============================================================ */

// ── Toast notifications ───────────────────────────────────
const Toast = (() => {
  function show(msg, type = 'info', duration = 3500) {
    let container = document.getElementById('toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-container';
      document.body.appendChild(container);
    }
    const icons = { success: 'bi-check-circle-fill', error: 'bi-x-circle-fill', info: 'bi-info-circle-fill' };
    const el = document.createElement('div');
    el.className = `toast-item ${type}`;
    el.innerHTML = `<i class="bi ${icons[type] || icons.info}"></i><span class="toast-msg">${msg}</span>`;
    container.appendChild(el);
    setTimeout(() => { el.style.opacity = '0'; el.style.transform = 'translateY(8px)'; el.style.transition = '.3s'; setTimeout(() => el.remove(), 300); }, duration);
  }
  return { success: m => show(m,'success'), error: m => show(m,'error'), info: m => show(m,'info') };
})();

// ── Modal helper ──────────────────────────────────────────
function openModal(id) {
  const m = document.getElementById(id);
  if (m) { m.classList.add('show'); document.body.style.overflow = 'hidden'; }
}
function closeModal(id) {
  const m = document.getElementById(id);
  if (m) { m.classList.remove('show'); document.body.style.overflow = ''; }
}
document.addEventListener('click', e => {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.classList.remove('show');
    document.body.style.overflow = '';
  }
  if (e.target.classList.contains('modal-close') || e.target.closest('.modal-close')) {
    const m = e.target.closest('.modal-overlay');
    if (m) { m.classList.remove('show'); document.body.style.overflow = ''; }
  }
});

// ── Tabs ──────────────────────────────────────────────────
document.addEventListener('click', e => {
  if (e.target.matches('[data-tab]')) {
    const tabGroup = e.target.closest('[data-tab-group]');
    const target = e.target.dataset.tab;
    if (!tabGroup) return;
    tabGroup.querySelectorAll('[data-tab]').forEach(t => t.classList.remove('active'));
    e.target.classList.add('active');
    document.querySelectorAll(`[data-tab-pane]`).forEach(p => {
      p.classList.toggle('active', p.dataset.tabPane === target);
    });
  }
});

// ── Sidebar toggle (mobile) ───────────────────────────────
const sidebarEl  = document.querySelector('.sidebar');
const overlayEl  = document.querySelector('.sidebar-overlay');
const toggleBtn  = document.querySelector('.menu-toggle');
if (toggleBtn && sidebarEl) {
  toggleBtn.addEventListener('click', () => {
    sidebarEl.classList.toggle('open');
    overlayEl?.classList.toggle('show');
  });
  overlayEl?.addEventListener('click', () => {
    sidebarEl.classList.remove('open');
    overlayEl.classList.remove('show');
  });
}

// ── Confirm dialog helper ─────────────────────────────────
function confirmAction(msg, onConfirm) {
  const id = 'confirm-modal';
  let m = document.getElementById(id);
  if (!m) {
    m = document.createElement('div');
    m.id = id; m.className = 'modal-overlay';
    m.innerHTML = `
      <div class="modal-box">
        <div class="modal-header"><h3 id="confirm-title">Confirm Action</h3><button class="modal-close"><i class="bi bi-x-lg"></i></button></div>
        <div class="modal-body"><p id="confirm-msg" style="font-size:14px;"></p></div>
        <div class="modal-footer">
          <button class="btn btn-outline modal-close">Cancel</button>
          <button class="btn btn-danger" id="confirm-ok">Confirm</button>
        </div>
      </div>`;
    document.body.appendChild(m);
  }
  document.getElementById('confirm-msg').textContent = msg;
  const ok = document.getElementById('confirm-ok');
  ok.onclick = () => { closeModal(id); onConfirm(); };
  openModal(id);
}

// ── Ajax form submit helper ───────────────────────────────
async function ajaxPost(url, data) {
  const fd = data instanceof FormData ? data : (() => { const f = new FormData(); Object.entries(data).forEach(([k,v]) => f.append(k,v)); return f; })();
  const r = await fetch(url, { method: 'POST', body: fd });
  return r.json();
}

// ── Upload resource ───────────────────────────────────────
const uploadForm = document.getElementById('upload-resource-form');
if (uploadForm) {
  uploadForm.addEventListener('submit', async e => {
    e.preventDefault();
    const btn = uploadForm.querySelector('[type=submit]');
    btn.disabled = true; btn.textContent = 'Uploading…';
    const res = await ajaxPost('/api/upload_resource.php', new FormData(uploadForm));
    btn.disabled = false; btn.textContent = 'Upload Resource';
    if (res.ok) {
      Toast.success('Resource uploaded successfully!');
      closeModal('upload-modal');
      setTimeout(() => location.reload(), 800);
    } else {
      Toast.error(res.msg || 'Upload failed');
    }
  });
}

// ── Delete resource ───────────────────────────────────────
document.addEventListener('click', e => {
  const btn = e.target.closest('[data-delete-resource]');
  if (!btn) return;
  const id = btn.dataset.deleteResource;
  const title = btn.dataset.title || 'this resource';
  confirmAction(`Delete "${title}"? This cannot be undone.`, async () => {
    const res = await ajaxPost('/api/delete_resource.php', { id, _csrf: document.querySelector('[name=_csrf]')?.value });
    if (res.ok) { Toast.success('Deleted.'); btn.closest('tr')?.remove(); }
    else Toast.error(res.msg || 'Delete failed');
  });
});

// ── Toggle resource active state ──────────────────────────
document.addEventListener('click', e => {
  const btn = e.target.closest('[data-toggle-resource]');
  if (!btn) return;
  const id = btn.dataset.toggleResource;
  ajaxPost('/api/toggle_resource.php', { id, _csrf: document.querySelector('[name=_csrf]')?.value })
    .then(res => { if (res.ok) { Toast.info(res.msg); btn.textContent = res.active ? 'Disable' : 'Enable'; } else Toast.error(res.msg); });
});

// ── Update status (feedback / contact) ───────────────────
document.addEventListener('change', e => {
  const sel = e.target.closest('[data-status-id]');
  if (!sel) return;
  const { statusId, statusType } = sel.dataset;
  ajaxPost('/api/update_status.php', { id: statusId, type: statusType, status: sel.value, _csrf: document.querySelector('[name=_csrf]')?.value })
    .then(res => { if (res.ok) Toast.success('Status updated.'); else Toast.error(res.msg); });
});

// ── Search/filter table rows ──────────────────────────────
const searchInput = document.getElementById('table-search');
if (searchInput) {
  searchInput.addEventListener('input', () => {
    const q = searchInput.value.toLowerCase();
    document.querySelectorAll('.searchable-row').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
}

// ── Inline form validation ────────────────────────────────
document.querySelectorAll('form[data-validate]').forEach(form => {
  form.addEventListener('submit', e => {
    let valid = true;
    form.querySelectorAll('[required]').forEach(field => {
      const err = field.parentElement.querySelector('.form-error');
      if (!field.value.trim()) {
        field.classList.add('error');
        if (err) err.textContent = 'This field is required.';
        valid = false;
      } else {
        field.classList.remove('error');
        if (err) err.textContent = '';
      }
    });
    if (!valid) e.preventDefault();
  });
  form.querySelectorAll('[required]').forEach(field => {
    field.addEventListener('input', () => {
      const err = field.parentElement.querySelector('.form-error');
      if (field.value.trim()) {
        field.classList.remove('error');
        if (err) err.textContent = '';
      }
    });
  });
});

// ── PDF viewer modal ──────────────────────────────────────
document.addEventListener('click', e => {
  const btn = e.target.closest('[data-view-pdf]');
  if (!btn) return;
  const url   = btn.dataset.viewPdf;
  const title = btn.dataset.title || 'Document';
  let m = document.getElementById('pdf-modal');
  if (!m) {
    m = document.createElement('div');
    m.id = 'pdf-modal'; m.className = 'modal-overlay';
    m.innerHTML = `
      <div class="modal-box" style="width:min(900px,95vw);">
        <div class="modal-header">
          <h3 id="pdf-modal-title"></h3>
          <button class="modal-close"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="modal-body" style="padding:0;">
          <div class="pdf-viewer-wrap"><iframe id="pdf-frame" src="" allowfullscreen></iframe></div>
        </div>
      </div>`;
    document.body.appendChild(m);
  }
  document.getElementById('pdf-modal-title').textContent = title;
  document.getElementById('pdf-frame').src = url;
  openModal('pdf-modal');
});

// ── Drag-and-drop upload zone ─────────────────────────────
document.querySelectorAll('.upload-zone').forEach(zone => {
  const input = zone.querySelector('input[type=file]');
  zone.addEventListener('click', () => input?.click());
  zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('drag-over'); });
  zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
  zone.addEventListener('drop', e => {
    e.preventDefault(); zone.classList.remove('drag-over');
    if (e.dataTransfer.files[0] && input) {
      const dt = new DataTransfer(); dt.items.add(e.dataTransfer.files[0]);
      input.files = dt.files;
      zone.querySelector('p').innerHTML = `Selected: <strong>${e.dataTransfer.files[0].name}</strong>`;
    }
  });
  input?.addEventListener('change', () => {
    if (input.files[0]) zone.querySelector('p').innerHTML = `Selected: <strong>${input.files[0].name}</strong>`;
  });
});

// ── Flash message auto-dismiss ────────────────────────────
document.querySelectorAll('.alert[data-auto-dismiss]').forEach(el => {
  setTimeout(() => { el.style.transition = '.4s'; el.style.opacity = '0'; setTimeout(() => el.remove(), 400); }, 4000);
});
