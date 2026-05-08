<?php $ADMIN_TITLE = 'Exams';
require_once __DIR__ . '/../includes/helpers.php'; $me = require_login('admin');
ensure_softdelete_and_permissions();
// ensure exam_code column exists
ensure_exam_code_column();
if ($_SERVER['REQUEST_METHOD']==='POST') { csrf_check();
  $a = $_POST['action'] ?? '';
  if ($a === 'save') {
    $id = (int)($_POST['id'] ?? 0);
    // Ownership / permission check on edit
    if ($id) {
      // Owner OR super OR admin with edit/full grant on this exam can edit basic details + proctor settings
      $accLvl = exam_access_for($id, $me);
      if ($accLvl !== 'full' && $accLvl !== 'edit') {
        flash('You do not have edit permission on this exam.','error'); redirect(url('admin/exams.php'));
      }
      if (!$me['is_super'] && !can('exams','edit',$me)) { flash('Permission denied: edit exams.','error'); redirect(url('admin/exams.php')); }
    } else {
      if (!can('exams','create',$me)) { flash('Permission denied: create exams.','error'); redirect(url('admin/exams.php')); }
    <script>
      window.ADMIN_EXAMS = { apiExamGrants: "<?= url('api/exam-grants.php') ?>", csrf: "<?= h(csrf()) ?>" };
    </script>
    <script src="<?= url('assets/js/admin-exams-extra.js') ?>"></script>
    <script src="<?= url('assets/js/admin-exams.js') ?>"></script>
      <?php endif; ?>
      <a href="<?= url('admin/monitor-exam.php?exam_id='.$e['id']) ?>" class="btn btn-sm btn-outline-primary btn-animated"><i class="fas fa-satellite-dish me-1"></i>Monitor</a>
      <?php
        // Determine effective access level for this admin on the exam
        $accLvl = $mineOrSuper ? 'full' : exam_access_for((int)$e['id'], $me);
        // Require the action-level checkbox (exams.edit) for non-super admins
        if (!empty($me['is_super']) || (can('exams','edit',$me) && in_array($accLvl, ['edit','full'], true))): ?>
        <button class="btn btn-sm btn-outline-secondary btn-animated" data-can-proctor="1" onclick='fillForm(<?= json_encode($e) ?>)' data-bs-toggle="modal" data-bs-target="#ef" data-perm-section="exams" data-perm-action="edit">Edit</button>
      <?php endif; ?>
      <?php
        $accLvl = $mineOrSuper ? 'full' : exam_access_for((int)$e['id'], $me);
        $canDuplicateExam = $mineOrSuper || in_array($accLvl, ['view','edit','full'], true);
      ?>
      <?php if ($canDuplicateExam): ?>
        <form method="post" class="d-inline"><?= csrf_input() ?><input type="hidden" name="action" value="dup"><input type="hidden" name="id" value="<?= $e['id'] ?><"><button class="btn btn-sm btn-outline-secondary btn-animated" data-perm-section="exams" data-perm-action="create">Duplicate</button></form>
      <?php endif; ?>
      <?php if ($mineOrSuper && can('exams','delete',$me)): ?>
        <form method="post" class="d-inline" onsubmit="event.preventDefault(); appConfirm('Move this exam to Trash? Super admin can restore later.').then(ok=>{ if(ok) this.submit(); });"><?= csrf_input() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $e['id'] ?><"><button class="btn btn-sm btn-outline-danger btn-animated" data-perm-section="exams" data-perm-action="delete">Delete</button></form>
      <?php endif; ?>
    </div>
  </div></div>
<?php endforeach; ?>
<?php if (!$rows): ?><div class="col-12"><div class="exam-card text-center text-muted py-5">No exams yet. Create one.</div></div><?php endif; ?>
</div>

<div class="modal fade" id="ef"><div class="modal-dialog modal-lg"><div class="modal-content"><form method="post" id="ef-form"><?= csrf_input() ?>
  <input type="hidden" name="action" value="save"><input type="hidden" name="id" id="ef-id" value="">
  <div class="modal-header" style="background: linear-gradient(135deg, #0E2A47 0%, #00A9E0 50%, #FF9933 100%); background-size: 200% 200%; animation: gradient-shift 6s ease-in-out infinite; border-bottom: 2px solid rgba(255,255,255,0.1); padding: 24px 28px;">
    <div>
      <h5 class="modal-title mb-0" id="ef-title" style="font-size: 1.35rem; font-weight: 900; letter-spacing: -0.01em; text-shadow: 0 2px 8px rgba(0,0,0,0.15);"><i class="fas fa-book me-2"></i>Create Exam</h5>
      <div class="small text-white" style="margin-top:4px; opacity:0.9;">Setup exam details, timing, and proctoring controls</div>
    </div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
  </div>
  <div class="modal-body" style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%); padding: 32px;">
    <div id="ef-warn" class="alert alert-danger py-2 small d-none" style="border-radius:10px; border:1px solid rgba(239,68,68,0.2);"></div>
    <ul class="nav nav-tabs mb-3" role="tablist" style="border-bottom: 2px solid rgba(0,169,224,0.15);">
      <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-basic" style="border: none; padding: 12px 16px; font-weight: 700; color: #0f172a; border-bottom: 3px solid transparent; transition: all 0.3s ease;"><i class="fas fa-calendar-days me-2" style="color:#0E2A47;"></i>Exam Details</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-proctor" style="border: none; padding: 12px 16px; font-weight: 700; color: #64748b; border-bottom: 3px solid transparent; transition: all 0.3s ease;"><i class="fas fa-shield-halved me-1" style="color:#7c3aed;"></i>Proctor Controls</a></li>
    </ul>
    <div class="tab-content">
      <div class="tab-pane fade show active" id="tab-basic">
        <div class="p-3 rounded mb-4" style="background: linear-gradient(135deg, rgba(14,42,71,0.04), rgba(0,169,224,0.04)); border:1px solid rgba(0,169,224,0.15);">
          <label class="form-label-xs mb-2"><i class="fas fa-pencil me-2" style="color:#0E2A47;"></i>Exam Name <span class="text-danger">*</span></label>
          <input id="ef-name" name="exam_name" class="form-control" required placeholder="e.g. Java Programming Advanced" style="border: 2px solid rgba(0,169,224,0.15); padding: 10px 14px; transition: all 0.3s ease;">
        </div>
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <div class="p-3 rounded" style="background: linear-gradient(135deg, rgba(0,169,224,0.04), rgba(19,136,8,0.04)); border:1px solid rgba(0,169,224,0.15);">
              <label class="form-label-xs mb-2"><i class="fas fa-barcode me-2" style="color:#00A9E0;"></i>Exam Code <span class="text-danger">*</span><span class="text-muted small" style="font-weight:400; text-transform:none;"> — unique identifier</span></label>
              <input id="ef-code" name="exam_code" class="form-control" placeholder="e.g. EXAM2026_A" required style="border: 2px solid rgba(0,169,224,0.15); padding: 10px 14px; transition: all 0.3s ease;">
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-3 rounded" style="background: linear-gradient(135deg, rgba(255,153,51,0.04), rgba(245,158,11,0.04)); border:1px solid rgba(255,153,51,0.15);">
              <label class="form-label-xs mb-2"><i class="fas fa-star me-2" style="color:#FF9933;"></i>Total Marks <span class="text-muted small" style="font-weight:400; text-transform:none;"> — optional</span></label>
              <input id="ef-tot" name="total_marks" type="number" class="form-control" placeholder="e.g. 100" style="border: 2px solid rgba(255,153,51,0.15); padding: 10px 14px; transition: all 0.3s ease;">
            </div>
          </div>
        </div>
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <div class="p-3 rounded" style="background: linear-gradient(135deg, rgba(124,58,237,0.04), rgba(168,85,247,0.04)); border:1px solid rgba(124,58,237,0.15);">
              <label class="form-label-xs mb-2"><i class="fas fa-hourglass-end me-2" style="color:#7c3aed;"></i>Duration (minutes) <span class="text-danger">*</span></label>
              <input id="ef-dur" name="duration_minutes" type="number" min="1" class="form-control" required style="border: 2px solid rgba(124,58,237,0.15); padding: 10px 14px; transition: all 0.3s ease;">
              <div class="small text-muted mt-2">The exam will run for this many minutes after it starts.</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-3 rounded" style="background: linear-gradient(135deg, rgba(14,165,233,0.04), rgba(96,165,250,0.04)); border:1px solid rgba(59,130,246,0.15);">
              <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" id="ef-join-enabled" checked>
                <label class="form-check-label fw-bold" for="ef-join-enabled"><i class="fas fa-door-open me-2" style="color:#2563eb;"></i>Open join window</label>
              </div>
              <div id="ef-join-wrap">
                <label class="form-label-xs mb-2">Join window before start <span class="text-muted small" style="font-weight:400; text-transform:none;">— optional</span></label>
                <input id="ef-join" name="join_window_minutes" type="number" min="0" value="10" class="form-control" style="border: 2px solid rgba(59,130,246,0.15); padding: 10px 14px; transition: all 0.3s ease;">
                <div class="small text-muted mt-2">Allow students to join up to this many minutes before the scheduled start.</div>
              </div>
              <div id="ef-end-wrap" class="d-none">
                <label class="form-label-xs mb-2">Exam end date</label>
                <input id="ef-en" name="end_time" type="datetime-local" class="form-control" style="border: 2px solid rgba(59,130,246,0.15); padding: 10px 14px; background:#fff;">
                <div id="ef-end-hint" class="small text-muted mt-2">This is auto-calculated from the selected start time and duration.</div>
              </div>
            </div>
          </div>
        </div>
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <div class="p-3 rounded" style="background: linear-gradient(135deg, rgba(16,185,129,0.04), rgba(34,197,94,0.04)); border:1px solid rgba(16,185,129,0.15);">
              <label class="form-label-xs mb-2"><i class="fas fa-redo me-2" style="color:#10b981;"></i>Max Attempts <span class="text-danger">*</span></label>
              <input id="ef-att" name="max_attempts" type="number" min="1" value="1" class="form-control" required style="border: 2px solid rgba(16,185,129,0.15); padding: 10px 14px; transition: all 0.3s ease;">
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-3 rounded" style="background: linear-gradient(135deg, rgba(239,68,68,0.04), rgba(220,38,38,0.04)); border:1px solid rgba(239,68,68,0.15);">
              <label class="form-label-xs mb-2"><i class="fas fa-play-circle me-2" style="color:#ef4444;"></i>Start Time <span class="text-danger">*</span></label>
              <input id="ef-st" name="start_time" type="datetime-local" class="form-control" required style="border: 2px solid rgba(239,68,68,0.15); padding: 10px 14px; transition: all 0.3s ease;">
            </div>
          </div>
        </div>
        <div class="p-3 rounded" style="background: linear-gradient(135deg, rgba(59,130,246,0.04), rgba(59,130,246,0.02)); border:1px solid rgba(59,130,246,0.15);">
          <label class="form-label-xs mb-2"><i class="fas fa-align-left me-2" style="color:#2563eb;"></i>Instructions (for students)</label>
          <textarea id="ef-ins" name="instructions" class="form-control" rows="4" placeholder="e.g. Read all questions carefully. Negative marking applies. Time limit is 60 minutes..." style="border: 2px solid rgba(59,130,246,0.15); padding: 10px 14px; transition: all 0.3s ease;"></textarea>
        </div>
      </div>
      <div class="tab-pane fade" id="tab-proctor">
        <div id="proctor-readonly-banner" class="alert alert-warning small py-2 mb-3 d-none" style="border-radius:10px; border:1px solid rgba(245,158,11,0.2);">
          <i class="fas fa-lock me-1"></i>You have view-only access on this exam. Settings below are visible but cannot be changed.
        </div>
        <fieldset id="proctor-fieldset" class="border rounded p-4" style="border:2px solid rgba(124,58,237,0.2); background: linear-gradient(135deg, rgba(124,58,237,0.04), rgba(168,85,247,0.02));">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="ef-ffs" name="force_fullscreen" value="1"><label class="form-check-label fw-bold" for="ef-ffs"><i class="fas fa-expand me-1"></i>Force Fullscreen</label><div class="small text-muted">Block exam until fullscreen is active; auto-return on exit.</div></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-camera" name="viol_camera" value="1"><label class="form-check-label fw-bold" for="viol-camera"><i class="fas fa-video me-1"></i>Camera / Webcam proctoring</label></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-tab_switch" name="viol_tab_switch" value="1"><label class="form-check-label fw-bold" for="viol-tab_switch"><i class="fas fa-window-restore me-1"></i>Tab / window switch detection</label></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-window_blur" name="viol_window_blur" value="1"><label class="form-check-label fw-bold" for="viol-window_blur"><i class="fas fa-eye-slash me-1"></i>Window blur / focus loss</label></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-right_click" name="viol_right_click" value="1"><label class="form-check-label fw-bold" for="viol-right_click"><i class="fas fa-computer-mouse me-1"></i>Right-click block</label></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-copy_paste" name="viol_copy_paste" value="1"><label class="form-check-label fw-bold" for="viol-copy_paste"><i class="fas fa-copy me-1"></i>Copy / Paste block</label></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-copy_text_select" name="viol_copy_text_select" value="1"><label class="form-check-label" for="viol-copy_text_select"><i class="fas fa-i-cursor me-1"></i>Disable text selection</label></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-keyboard_shortcuts" name="viol_keyboard_shortcuts" value="1"><label class="form-check-label fw-bold" for="viol-keyboard_shortcuts"><i class="fas fa-keyboard me-1"></i>Keyboard shortcuts block</label><div class="small text-muted">(Ctrl+U/P/S/R, Ctrl+W, F11, Esc)</div></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-escape_f11_block" name="viol_escape_f11_block" value="1"><label class="form-check-label fw-bold" for="viol-escape_f11_block"><i class="fas fa-square-xmark me-1"></i>Block Escape &amp; F11</label></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-devtools_block" name="viol_devtools_block" value="1"><label class="form-check-label fw-bold" for="viol-devtools_block"><i class="fas fa-code me-1"></i>Dev Tools block (F12 / Ctrl+Shift+I)</label></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-fullscreen_force" name="viol_fullscreen_force" value="1"><label class="form-check-label fw-bold" for="viol-fullscreen_force"><i class="fas fa-up-right-and-down-left-from-center me-1"></i>Auto re-enter fullscreen on exit</label></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-fullscreen_overlay" name="viol_fullscreen_overlay" value="1"><label class="form-check-label fw-bold" for="viol-fullscreen_overlay"><i class="fas fa-shield-halved me-1"></i>Blocking overlay on fullscreen exit</label><div class="small text-muted">Full-screen lock overlay while returning.</div></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-windows_key_block" name="viol_windows_key_block" value="1"><label class="form-check-label fw-bold" for="viol-windows_key_block"><i class="fas fa-square me-1"></i>Block Windows key</label><div class="small text-muted">Prevent Windows/Super key presses.</div></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-second_display" name="viol_second_display" value="1"><label class="form-check-label" for="viol-second_display"><i class="fas fa-desktop me-1"></i>Second display detection</label></div>
            </div>
            <div class="col-md-6">
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-screenshot_block" name="viol_screenshot_block" value="1"><label class="form-check-label fw-bold" for="viol-screenshot_block"><i class="fas fa-camera me-1"></i>Block screenshot keys</label><div class="small text-muted">Print Screen, Shift+PrtScr, Mac Cmd+Shift+3/4/5.</div></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-mac_shortcuts_block" name="viol_mac_shortcuts_block" value="1"><label class="form-check-label fw-bold" for="viol-mac_shortcuts_block"><i class="fab fa-apple me-1"></i>Block macOS shortcuts</label><div class="small text-muted">Cmd+Tab, Cmd+Q, Cmd+H, Cmd+M, Cmd+Space, Cmd+W.</div></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-alt_shortcuts_block" name="viol_alt_shortcuts_block" value="1"><label class="form-check-label fw-bold" for="viol-alt_shortcuts_block"><i class="fas fa-keyboard me-1"></i>Block Alt-key shortcuts</label><div class="small text-muted">Alt+Tab, Alt+F4, Alt+Space, Alt+Left/Right.</div></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-all_function_keys_block" name="viol_all_function_keys_block" value="1"><label class="form-check-label fw-bold" for="viol-all_function_keys_block"><i class="fas fa-grip me-1"></i>Block all function keys (F1–F12)</label><div class="small text-muted">Hard-blocks every F-key regardless of modifier.</div></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-extension_overlay_block" name="viol_extension_overlay_block" value="1"><label class="form-check-label fw-bold" for="viol-extension_overlay_block"><i class="fas fa-puzzle-piece me-1"></i>Block browser extension / AI overlays</label><div class="small text-muted">Removes injected iframes & extension UI overlays.</div></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-clipboard_api_block" name="viol_clipboard_api_block" value="1"><label class="form-check-label fw-bold" for="viol-clipboard_api_block"><i class="fas fa-clipboard me-1"></i>Block clipboard API &amp; drag-drop</label><div class="small text-muted">Disables navigator.clipboard and cut events.</div></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-screen_sharing_block" name="viol_screen_sharing_block" value="1"><label class="form-check-label fw-bold" for="viol-screen_sharing_block"><i class="fas fa-share-from-square me-1"></i>Screen sharing detection</label><div class="small text-muted">Detects getDisplayMedia & mirrored displays.</div></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-remote_access_block" name="viol_remote_access_block" value="1"><label class="form-check-label fw-bold" for="viol-remote_access_block"><i class="fas fa-network-wired me-1"></i>Remote access detection</label><div class="small text-muted">Heuristics for RDP, AnyDesk, TeamViewer.</div></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-screen_recording" name="viol_screen_recording" value="1"><label class="form-check-label" for="viol-screen_recording"><i class="fas fa-record-vinyl me-1"></i>Screen-recording detection</label></div>
              <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="viol-virtual_machine" name="viol_virtual_machine" value="1"><label class="form-check-label" for="viol-virtual_machine"><i class="fas fa-cube me-1"></i>Virtual machine heuristic</label></div>
            </div>
          <hr class="my-3" style="border-color:rgba(124,58,237,0.1);">
          <div class="p-3 rounded" style="background: linear-gradient(135deg, rgba(220,38,38,0.04), rgba(185,28,28,0.02)); border-left:4px solid #dc2626;">
            <label class="form-label-xs mb-2"><i class="fas fa-alert-triangle me-2" style="color:#dc2626;"></i>Auto-Submit Threshold</label>
            <input id="ef-maxv" name="max_violations" type="number" min="1" max="100" value="5" class="form-control" style="max-width:160px; border: 2px solid rgba(220,38,38,0.15);">
            <small class="text-muted mt-2 d-block">Student is automatically submitted once they cross this violation threshold.</small>
          </div>
        </fieldset>
      </div>
    </div>
  </div>
  <div class="modal-footer" style="background: #f1f5f9; border-top: 1px solid rgba(2,6,23,0.06); padding: 20px 28px; gap: 12px;">
    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="font-weight: 700;"><i class="fas fa-times me-2"></i>Cancel</button>
    <button type="submit" class="btn btn-navy" style="font-weight: 700; box-shadow: 0 8px 20px rgba(0,169,224,0.2);"><i class="fas fa-save me-2"></i>Save Exam</button>
</form></div></div></div>

<?php if (!empty($me['is_super'])): ?>
<div class="modal fade" id="grantModal"><div class="modal-dialog modal-lg"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title"><i class="fas fa-key me-1 text-warning"></i>Grant Exam Access — <span id="g-exam-name"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <div class="alert alert-info small py-2"><i class="fas fa-circle-info me-1"></i>Granting access lets the chosen admin view/edit this exam and <b>see the students registered for it</b>, without giving them access to every exam.</div>
    <form method="post" class="row g-2 align-items-end"><?= csrf_input() ?>
      <input type="hidden" name="action" value="grant_access">
      <input type="hidden" name="exam_id" id="g-exam-id">
      <div class="col-md-5">
        <label class="form-label-xs">Admin</label>
        <select name="admin_id" class="form-select" required>
          <option value="">Select admin…</option>
          <?php foreach ($adminsList as $ad): ?>
            <option value="<?= $ad['id'] ?>"><?= h($ad['name']) ?> (<?= h($ad['email']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label-xs">Access Level</label>
        <select name="access_level" class="form-select" required>
          <option value="view">i. View-only</option>
          <option value="edit">ii. View + Edit + Monitor + Students</option>
          <option value="full">iii. Full control (edit, delete, monitor, results)</option>
        </select>
      </div>
      <div class="col-md-3"><button class="btn btn-warning w-100"><i class="fas fa-plus me-1"></i>Grant</button></div>
    </form>
    <hr>
    <h6 class="fw-bold mb-2"><i class="fas fa-users me-1"></i>Current grants for this exam</h6>
    <div id="g-grants-list"><div class="text-muted small">Loading…</div></div>
  </div>
</div></div></div>
<?php endif; ?>

<script>
function openCreateExamModal() {
  // Reset the form for new exam
  document.getElementById('ef-id').value = '';
  document.getElementById('ef-name').value = '';
  document.getElementById('ef-code').value = '';
  document.getElementById('ef-dur').value = 30;
  document.getElementById('ef-join').value = 10;
  document.getElementById('ef-join-enabled').checked = true;
  document.getElementById('ef-att').value = 1;
  document.getElementById('ef-tot').value = '';
  document.getElementById('ef-ins').value = '';
  document.getElementById('ef-st').value = new Date(Date.now() + 3600000).toISOString().slice(0,16); // 1 hour from now
  document.getElementById('ef-title').textContent = 'Create Exam';
  updateExamTimingPreview();
  
  // Show the modal
  if (typeof bootstrap !== 'undefined') {
    const modalEl = document.getElementById('ef');
    if (modalEl) {
      const modal = new bootstrap.Modal(modalEl);
      modal.show();
    } else {
      alert('Modal element not found. Please refresh the page.');
    }
  } else {
    alert('Bootstrap library not loaded. Please refresh the page.');
  }
}

function fillForm(e){ e=e||{}; document.getElementById('ef-id').value=e.id||'';
  document.getElementById('ef-name').value=e.exam_name||''; document.getElementById('ef-dur').value=e.duration_minutes||30;
  const joinEnabled = (typeof e.join_window_minutes !== 'undefined' && e.join_window_minutes !== null) ? parseInt(e.join_window_minutes) > 0 : true;
  document.getElementById('ef-join-enabled').checked = joinEnabled;
  document.getElementById('ef-join').value = joinEnabled ? ((typeof e.join_window_minutes !== 'undefined' && e.join_window_minutes !== null) ? e.join_window_minutes : 10) : 0;
  document.getElementById('ef-code').value=e.exam_code||'';
  document.getElementById('ef-att').value=e.max_attempts||1; document.getElementById('ef-tot').value=e.total_marks||'';
  document.getElementById('ef-ins').value=e.instructions||''; document.getElementById('ef-title').textContent=e.id?'Edit Exam':'Create Exam';
  document.getElementById('ef-st').value=e.start_time?e.start_time.replace(' ','T').slice(0,16):'';
  const endInput = document.getElementById('ef-en');
  if (endInput) endInput.value = e.end_time ? e.end_time.replace(' ','T').slice(0,16) : '';
  // Proctor defaults — all-ON for new, or whatever was stored for existing exam
  document.getElementById('ef-ffs').checked = (e.force_fullscreen === undefined || e.force_fullscreen === null) ? true : !!parseInt(e.force_fullscreen);
  document.getElementById('ef-maxv').value = e.max_violations || 5;
  let cfg = {};
  try { cfg = e.violation_config ? JSON.parse(e.violation_config) : {}; } catch(err) { cfg = {}; }
  const defaults = { camera:1, tab_switch:1, window_blur:1, right_click:1, copy_paste:1, fullscreen_force:1, fullscreen_overlay:1, keyboard_shortcuts:1, escape_f11_block:1, devtools_block:1, windows_key_block:1, screenshot_block:1, mac_shortcuts_block:1, alt_shortcuts_block:1, all_function_keys_block:1, extension_overlay_block:1, clipboard_api_block:1, screen_sharing_block:1, remote_access_block:1, copy_text_select:0, second_display:0, screen_recording:0, virtual_machine:0 };
  Object.keys(defaults).forEach(k => {
    const el = document.getElementById('viol-'+k); if (!el) return;
    const v = (cfg[k] !== undefined) ? cfg[k] : (e.id ? 0 : defaults[k]);  // existing row → use stored; new row → use defaults
    el.checked = !!parseInt(v);
  });
  // Decide whether the proctor fieldset is editable.
  // Always-enabled for new exam (creator owns it). For existing rows, use the
  // data-can-proctor attribute of the trigger button (set by PHP based on access level).
  const triggerBtn = (window.event && (window.event.target.closest('button'))) || null;
  const canProctor = !e.id || (triggerBtn && triggerBtn.getAttribute('data-can-proctor') === '1');
  const fieldset = document.getElementById('proctor-fieldset');
  const banner = document.getElementById('proctor-readonly-banner');
  if (fieldset) fieldset.disabled = !canProctor;
  if (banner) banner.classList.toggle('d-none', canProctor);
  const warn = document.getElementById('ef-warn'); warn.classList.add('d-none'); warn.textContent = '';
  updateExamTimingPreview();
}

function formatLocalDateTime(value) {
  if (!value) return '—';
  const dt = value instanceof Date ? value : new Date(value);
  if (Number.isNaN(dt.getTime())) return '—';
  const pad = n => String(n).padStart(2, '0');
  return `${pad(dt.getDate())}-${pad(dt.getMonth()+1)}-${dt.getFullYear()} ${pad(dt.getHours())}:${pad(dt.getMinutes())}`;
}

function updateExamTimingPreview() {
  const startInput = document.getElementById('ef-st');
  const durInput = document.getElementById('ef-dur');
  const joinToggle = document.getElementById('ef-join-enabled');
  const joinWrap = document.getElementById('ef-join-wrap');
  const endWrap = document.getElementById('ef-end-wrap');
  const endInput = document.getElementById('ef-en');
  const endHint = document.getElementById('ef-end-hint');
  const joinInput = document.getElementById('ef-join');
  if (!startInput || !durInput || !joinToggle || !joinWrap || !endWrap || !endInput || !joinInput) return;

  const joinOn = !!joinToggle.checked;
  joinWrap.classList.toggle('d-none', !joinOn);
  endWrap.classList.toggle('d-none', joinOn);
  if (endHint) {
    endHint.textContent = joinOn
      ? 'This is auto-calculated from the selected start time and duration.'
      : 'Enter the exact exam end date and time manually.';
  }
  endInput.readOnly = joinOn;
  endInput.disabled = false;
  if (!joinOn) joinInput.value = 0;

  const startVal = startInput.value;
  const durMin = parseInt(durInput.value || '0', 10);
  if (!startVal || !durMin) {
    if (joinOn) endInput.value = '';
    return;
  }
  const end = new Date(startVal);
  end.setMinutes(end.getMinutes() + durMin);
  if (joinOn) {
    endInput.value = end.toISOString().slice(0,16);
  }
}

function showExamWarn(msg) {
  const warn = document.getElementById('ef-warn');
  warn.textContent = msg;
  warn.classList.remove('d-none');
}

function codeExists(code, currentId) {
  const normalized = (code || '').trim().toLowerCase();
  if (!normalized) return false;
  return Array.from(document.querySelectorAll('.exam-card')).some(card => {
    const cardId = String(card.dataset.examId || '');
    const cardCode = String(card.dataset.examCode || '').trim().toLowerCase();
    return cardCode === normalized && cardId !== String(currentId || '');
  });
}

// Safely attach event listeners after DOM is loaded
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', attachEventListeners);
} else {
  attachEventListeners();
}

function attachEventListeners() {
  try {
    const form = document.getElementById('ef-form');
    if (form) {
      form.addEventListener('submit', (e) => {
        const joinToggle = document.getElementById('ef-join-enabled');
        const joinInput = document.getElementById('ef-join');
        const endInput = document.getElementById('ef-en');
        if (joinToggle && joinInput && !joinToggle.checked) joinInput.value = 0;
        if (joinToggle && joinToggle.checked && endInput) {
          updateExamTimingPreview();
        }
        const code = document.getElementById('ef-code').value.trim();
        const id = document.getElementById('ef-id').value;
        if (!code) {
          e.preventDefault();
          showExamWarn('Exam code is required. Please assign a new code before saving.');
          document.getElementById('ef-code').focus();
          return;
        }
        if (codeExists(code, id)) {
          e.preventDefault();
          showExamWarn('This exam code already assigned to another exam. Please give another code.');
          document.getElementById('ef-code').focus();
        }
      });
    }
  } catch(err) { console.error('Error attaching form listener:', err); }

  // Grant Access modal wiring (super-admin only)
  try {
    document.querySelectorAll('.grant-btn').forEach(btn => {
      btn.addEventListener('click', async () => {
        const eid = btn.dataset.examId;
        document.getElementById('g-exam-id').value = eid;
        document.getElementById('g-exam-name').textContent = btn.dataset.examName;
        const listEl = document.getElementById('g-grants-list');
        listEl.innerHTML = '<div class="text-muted small">Loading…</div>';
        try {
          const r = await fetch('<?= url('api/exam-grants.php') ?>?exam_id=' + eid, {credentials:'same-origin'});
          const d = await r.json();
          if (!d.ok || !d.grants.length) {
            listEl.innerHTML = '<div class="text-muted small py-2"><i class="fas fa-inbox me-1"></i>No access grants yet — this exam is visible only to its creator and super admin.</div>';
          } else {
            const csrf = '<?= csrf() ?>';
            listEl.innerHTML = '<table class="table table-sm align-middle mb-0"><thead><tr><th>Admin</th><th>Level</th><th>Granted</th><th></th></tr></thead><tbody>' +
              d.grants.map(g => `<tr>
                <td><b>${g.admin_name}</b><br><small class="text-muted">${g.admin_email}</small></td>
                <td><span class="badge bg-${g.access_level==='full'?'success':(g.access_level==='edit'?'info':'secondary')}">${g.access_level}</span></td>
                <td class="small text-muted">${g.granted_at}</td>
                <td class="text-end"><form method="post" onsubmit="event.preventDefault(); appConfirm('Revoke this access?').then(ok=>{ if(ok) this.submit(); });" style="display:inline"><input type="hidden" name="_csrf" value="${csrf}"><input type="hidden" name="action" value="revoke_access"><input type="hidden" name="grant_id" value="${g.id}"><button class="btn btn-sm btn-outline-danger">Revoke</button></form></td>
              </tr>`).join('') + '</tbody></table>';
          }
        } catch(err) { listEl.innerHTML = '<div class="alert alert-danger small py-2">Failed to load grants</div>'; }
        new bootstrap.Modal(document.getElementById('grantModal')).show();
      });
    });
  } catch(err) { console.error('Error attaching grant buttons:', err); }

  try {
    const codeInput = document.getElementById('ef-code');
    if (codeInput) {
      codeInput.addEventListener('input', () => {
        const code = document.getElementById('ef-code').value.trim();
        const id = document.getElementById('ef-id').value;
        const warn = document.getElementById('ef-warn');
        if (!code) {
          showExamWarn('Exam code is required. Please assign a new code before saving.');
          return;
        }
        if (codeExists(code, id)) {
          showExamWarn('This exam code already assigned to another exam. Please give another code.');
          return;
        }
        warn.classList.add('d-none');
        warn.textContent = '';
      });
    }
  } catch(err) { console.error('Error attaching code input listener:', err); }

  try {
    ['ef-join-enabled','ef-st','ef-dur'].forEach(id => {
      const el = document.getElementById(id);
      if (el) el.addEventListener('input', updateExamTimingPreview);
      if (el) el.addEventListener('change', updateExamTimingPreview);
    });
  } catch(err) { console.error('Error attaching timing listener:', err); }
}
</script>
<script src="<?= url('assets/js/admin-exams.js') ?>"></script>
<?php require __DIR__ . '/_shell_bottom.php'; ?>
