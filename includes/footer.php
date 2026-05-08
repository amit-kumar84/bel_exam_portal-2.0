<?php $PUBLIC = $PUBLIC ?? false; ?>
<?php if ($PUBLIC): ?>
<footer class="site-footer">
  <div class="tricolor"><span></span><span></span><span></span></div>
  <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2 py-1">
    <div class="d-flex align-items-center gap-3">
      <img src="<?= url('assets/icons/BEL-Logo-Trnsprent.png') ?>" class="footer-logo" alt="BEL">
      <div>
        <div class="fw-bold text-white"><?= t('brand') ?></div>
        <div class="small text-secondary">© <?= date('Y') ?> · <?= t('footer_enterprise') ?></div>
      </div>
    </div>
    <small class="text-secondary"><?= t('footer_auth') ?></small>
  </div>
</footer>
<?php endif; ?>
<!-- Bootstrap 5.3.2 JS - Local Offline Copy -->
<script src="<?= url('assets/lib/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script>
  (() => {
    const defaultDelay = 5000;
    document.querySelectorAll('.flash-message').forEach((message) => {
      const delay = parseInt(message.dataset.autoDismiss || defaultDelay, 10);
      window.setTimeout(() => {
        message.classList.remove('show');
        window.setTimeout(() => message.remove(), 350);
      }, delay);
    });
  })();
</script>
  <script>
    (function(){
      try {
        var _user = <?= json_encode($_SESSION['user'] ?? null, JSON_UNESCAPED_UNICODE) ?>;
        if (_user && _user.role === 'admin') {
          var _perms = <?= json_encode(load_admin_perms((int)($_SESSION['user']['id'] ?? 0))['perms'] ?? [], JSON_UNESCAPED_UNICODE) ?>;
          window.currentAdminPerms = _perms || {};
          window.hasPerm = function(section, action) {
            if (!_user) return false;
            if (!!_user.is_super) return true;
            try { return !!(window.currentAdminPerms && window.currentAdminPerms[section] && window.currentAdminPerms[section][action]); } catch(e) { return false; }
          };
          document.addEventListener('DOMContentLoaded', function(){
            document.querySelectorAll('[data-perm-section]').forEach(function(el){
              var sec = el.getAttribute('data-perm-section');
              var act = el.getAttribute('data-perm-action') || 'view';
              if (!window.hasPerm(sec, act)) el.style.display = 'none';
            });
          });
        }
      } catch(e) {}
    })();
  </script>
<!-- Global in-app confirmation modal and helper -->
<div class="modal fade app-confirm-fade" id="appConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered app-confirm-dialog">
    <div class="modal-content border-0 shadow app-confirm-card">
      <div class="app-confirm-header"></div>
      <div class="modal-body p-5 text-center">
        <div class="app-confirm-icon-wrapper mb-4" id="appConfirmIconWrapper">
          <div class="app-confirm-icon" id="appConfirmIcon"></div>
        </div>
        <h5 class="modal-title mb-3 app-confirm-title" id="appConfirmTitle">Please confirm</h5>
        <p id="appConfirmMessage" class="mb-4 app-confirm-message"></p>
        <div class="d-flex justify-content-center gap-3 app-confirm-buttons">
          <button type="button" class="btn btn-outline-secondary app-confirm-cancel px-5" data-bs-dismiss="modal" id="appConfirmCancel">Cancel</button>
          <button type="button" class="btn btn-primary app-confirm-ok px-5" id="appConfirmOk">OK</button>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  function ensureAppConfirmDom() {
    const modalEl = document.getElementById('appConfirmModal');
    if (!modalEl) return null;

    let msgEl = document.getElementById('appConfirmMessage');
    let titleEl = document.getElementById('appConfirmTitle');
    let iconEl = document.getElementById('appConfirmIcon');
    let iconWrapperEl = document.getElementById('appConfirmIconWrapper');
    let okBtn = document.getElementById('appConfirmOk');
    let cancelBtn = document.getElementById('appConfirmCancel');

    if (!msgEl || !titleEl || !iconEl || !okBtn || !cancelBtn || !iconWrapperEl) {
      const content = modalEl.querySelector('.modal-content');
      if (!content) return null;
      content.innerHTML = '' +
        '<div class="app-confirm-header"></div>' +
        '<div class="modal-body p-5 text-center">' +
          '<div class="app-confirm-icon-wrapper mb-4" id="appConfirmIconWrapper">' +
            '<div class="app-confirm-icon" id="appConfirmIcon"></div>' +
          '</div>' +
          '<h5 class="modal-title mb-3 app-confirm-title" id="appConfirmTitle">Please confirm</h5>' +
          '<p id="appConfirmMessage" class="mb-4 app-confirm-message"></p>' +
          '<div class="d-flex justify-content-center gap-3 app-confirm-buttons">' +
            '<button type="button" class="btn btn-outline-secondary app-confirm-cancel px-5" data-bs-dismiss="modal" id="appConfirmCancel">Cancel</button>' +
            '<button type="button" class="btn btn-primary app-confirm-ok px-5" id="appConfirmOk">OK</button>' +
          '</div>' +
        '</div>';

      msgEl = document.getElementById('appConfirmMessage');
      titleEl = document.getElementById('appConfirmTitle');
      iconEl = document.getElementById('appConfirmIcon');
      iconWrapperEl = document.getElementById('appConfirmIconWrapper');
      okBtn = document.getElementById('appConfirmOk');
      cancelBtn = document.getElementById('appConfirmCancel');
    }

    if (!msgEl || !titleEl || !iconEl || !okBtn || !cancelBtn || !iconWrapperEl) return null;
    return { modalEl, msgEl, titleEl, iconEl, iconWrapperEl, okBtn, cancelBtn };
  }

  // appConfirm: returns Promise<boolean>
  window.appConfirm = function(message, opts = {}) {
    return new Promise((resolve) => {
      const title = opts.title || 'Please confirm';
      const icon = opts.icon || 'info'; // 'info'|'warn'|'danger'|'success'
      const okText = opts.okText || 'OK';
      const cancelText = opts.cancelText || 'Cancel';
      const refs = ensureAppConfirmDom();
      if (!refs) { resolve(false); return; }
      const { modalEl, msgEl, titleEl, iconEl, iconWrapperEl, okBtn, cancelBtn } = refs;
      titleEl.textContent = title;
      msgEl.textContent = message || '';
      okBtn.textContent = okText; cancelBtn.textContent = cancelText;

      // Remove previous icon classes and set new ones
      iconEl.className = 'app-confirm-icon';
      
      // set icon color/state with better animations
      iconEl.innerHTML = '';
      if (icon === 'danger' || icon === 'warn') {
        iconEl.classList.add('danger');
        iconEl.innerHTML = '<svg width="56" height="56" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="11" stroke="#e11d48" stroke-width="2" fill="#ffe9e9" opacity="0.8"/><path d="M12 8v4" stroke="#e11d48" stroke-width="2.2" stroke-linecap="round"/><circle cx="12" cy="17" r="0.8" fill="#e11d48"/></svg>';
        okBtn.classList.remove('btn-primary', 'btn-success'); 
        okBtn.classList.add('btn-danger');
      } else if (icon === 'success') {
        iconEl.classList.add('success');
        iconEl.innerHTML = '<svg width="56" height="56" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="11" stroke="#059669" stroke-width="2" fill="#e9f9ee" opacity="0.8"/><path d="M8 12l3 3 5-5" stroke="#059669" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        okBtn.classList.remove('btn-primary', 'btn-danger'); 
        okBtn.classList.add('btn-success');
      } else {
        iconEl.classList.add('info');
        iconEl.innerHTML = '<svg width="56" height="56" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="11" stroke="#0b74de" stroke-width="2" fill="#e9edf5" opacity="0.8"/><path d="M12 8v4" stroke="#0b74de" stroke-width="2.2" stroke-linecap="round"/><circle cx="12" cy="17" r="0.8" fill="#0b74de"/></svg>';
        okBtn.classList.remove('btn-danger', 'btn-success'); 
        okBtn.classList.add('btn-primary');
      }

      const modal = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false });

      function cleanup(result) {
        okBtn.removeEventListener('click', onOk);
        cancelBtn.removeEventListener('click', onCancel);
        modal.hide();
        // reset ok button styles
        okBtn.classList.remove('btn-danger', 'btn-success'); 
        okBtn.classList.add('btn-primary');
        iconEl.className = 'app-confirm-icon';
        resolve(result);
      }
      function onOk(e) { e && e.preventDefault(); cleanup(true); }
      function onCancel(e) { e && e.preventDefault(); cleanup(false); }
      okBtn.addEventListener('click', onOk);
      cancelBtn.addEventListener('click', onCancel);
      modal.show();
    });
  };

  // appAlert: simple informational modal (returns Promise<void>)
  window.appAlert = function(message, opts = {}) {
    return new Promise((resolve) => {
      const title = opts.title || '';
      const okText = opts.okText || 'OK';
      const refs = ensureAppConfirmDom();
      if (!refs) { resolve(); return; }
      const { modalEl, msgEl, titleEl, iconEl, iconWrapperEl, okBtn, cancelBtn } = refs;

      titleEl.textContent = title;
      msgEl.textContent = message || '';
      okBtn.textContent = okText;
      // hide cancel for alert
      cancelBtn.style.display = 'none';

      // Set info icon
      iconEl.className = 'app-confirm-icon info';
      iconEl.innerHTML = '<svg width="56" height="56" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="11" stroke="#0b74de" stroke-width="2" fill="#e9edf5" opacity="0.8"/><path d="M12 8v4" stroke="#0b74de" stroke-width="2.2" stroke-linecap="round"/><circle cx="12" cy="17" r="0.8" fill="#0b74de"/></svg>';
      okBtn.classList.remove('btn-danger', 'btn-success'); 
      okBtn.classList.add('btn-primary');

      const modal = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false });

      function cleanup() {
        okBtn.removeEventListener('click', onOk);
        // restore cancel visibility
        cancelBtn.style.display = '';
        modal.hide();
        iconEl.className = 'app-confirm-icon';
        resolve();
      }
      function onOk(e) { e && e.preventDefault(); cleanup(); }
      okBtn.addEventListener('click', onOk);
      modal.show();
    });
  };
</script>
  <!-- Notification System -->
  <script src="<?= url('assets/js/notifications.js') ?>"></script>
</body></html>
