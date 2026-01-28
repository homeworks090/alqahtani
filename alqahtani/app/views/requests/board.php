<?php
// app/views/requests/board.php

$page_title = 'لوحة الطلبات (كانبان)';
$base = function_exists('base_url') ? base_url() : rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
$breadcrumbs = [
  ['label' => 'لوحة التحكم', 'href' => $base.'/'],
  ['label' => 'الطلبات', 'href' => $base.'/requests'],
  ['label' => 'كانبان'],
];

include APP_PATH . '/views/partials/layout_start.php';

function badge_type(string $type): array {
  if ($type === 'payment') return ['label'=>'سداد', 'class'=>'bg-info-subtle text-info'];
  return ['label'=>'صيانة', 'class'=>'bg-warning-subtle text-warning'];
}

$labels = [
  'new' => 'جديد',
  'in_progress' => 'قيد التنفيذ',
  'resolved' => 'تم التنفيذ',
  'closed' => 'مغلق',
];

$colColors = [
  'new' => 'bg-primary-subtle',
  'in_progress' => 'bg-info-subtle',
  'resolved' => 'bg-success-subtle',
  'closed' => 'bg-secondary-subtle',
];

?>

<style>
  .vz-kanban-col{ min-height: 420px; }
  .vz-kanban-card{ cursor: grab; }
  .vz-kanban-card.vz-dragging{ opacity:.6; }
  .vz-kanban-col.vz-dropzone{ outline: 2px dashed rgba(13,110,253,.35); outline-offset: 6px; border-radius: 12px; }
  .line-clamp-2{ display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
</style>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <div class="vz-page-title h4 mb-0">لوحة الطلبات (كانبان)</div>
    <div class="vz-subtitle small">اسحب الكروت بين الأعمدة لتغيير الحالة.</div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= h($base.'/requests') ?>"><i class="ri-list-check-2"></i> عرض كقائمة</a>
    <a class="btn btn-primary" href="<?= h($base.'/requests?status=new') ?>"><i class="ri-filter-2-line"></i> الجديد فقط</a>
  </div>
</div>

<div class="row g-3 vz-kanban" data-update-url="<?= h($base.'/requests/updateStatus') ?>">
  <?php foreach ($labels as $status => $label): ?>
    <div class="col-12 col-md-6 col-xl-3">
      <div class="card h-100">
        <div class="card-header d-flex align-items-center justify-content-between <?= h($colColors[$status] ?? '') ?>">
          <div class="fw-semibold">
            <?= h($label) ?>
            <span class="badge bg-dark-subtle text-dark ms-2"><?= isset($cols[$status]) ? count($cols[$status]) : 0 ?></span>
          </div>
          <i class="ri-drag-move-2-line text-muted"></i>
        </div>
        <div class="card-body p-2">
          <div class="vz-kanban-col" data-status="<?= h($status) ?>">
            <?php foreach (($cols[$status] ?? []) as $r):
              $id = (int)($r['id'] ?? 0);
              $type = (string)($r['type'] ?? 'maintenance');
              $b = badge_type($type);
            ?>
              <div class="card mb-2 vz-kanban-card" draggable="true" data-id="<?= $id ?>">
                <div class="card-body p-2">
                  <div class="d-flex align-items-center justify-content-between">
                    <div class="small fw-semibold">#<?= $id ?></div>
                    <span class="badge <?= h($b['class']) ?>"><?= h($b['label']) ?></span>
                  </div>
                  <div class="mt-1 small text-muted line-clamp-2"><?= h($r['subject'] ?? $r['description'] ?? '') ?></div>
                  <div class="mt-2 d-flex align-items-center justify-content-between">
                    <a class="btn btn-sm btn-outline-primary" href="<?= h($base.'/requests/show?id='.$id) ?>">فتح</a>
                    <span class="small text-muted"><?= h($r['created_at'] ?? '') ?></span>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<script>
(function(){
  const board = document.querySelector('.vz-kanban');
  if(!board) return;
  const updateUrl = board.getAttribute('data-update-url');
  let dragCard = null;

  document.querySelectorAll('.vz-kanban-card').forEach(card => {
    card.addEventListener('dragstart', e => {
      dragCard = card;
      card.classList.add('vz-dragging');
      e.dataTransfer.effectAllowed = 'move';
    });
    card.addEventListener('dragend', () => {
      card.classList.remove('vz-dragging');
      dragCard = null;
    });
  });

  document.querySelectorAll('.vz-kanban-col').forEach(col => {
    col.addEventListener('dragover', e => {
      e.preventDefault();
      e.dataTransfer.dropEffect = 'move';
      col.classList.add('vz-dropzone');
    });
    col.addEventListener('dragleave', () => col.classList.remove('vz-dropzone'));
    col.addEventListener('drop', async e => {
      e.preventDefault();
      col.classList.remove('vz-dropzone');
      if(!dragCard) return;

      col.appendChild(dragCard);

      const id = dragCard.getAttribute('data-id');
      const status = col.getAttribute('data-status');
      try {
        const fd = new FormData();
        fd.append('id', id);
        fd.append('status', status);
        const res = await fetch(updateUrl, {
          method: 'POST',
          headers: {'X-Requested-With':'XMLHttpRequest'},
          body: fd
        });
        const js = await res.json();
        if(!js || !js.ok){ throw new Error('failed'); }
      } catch(err){
        alert('تعذر تحديث الحالة.');
        location.reload();
      }
    });
  });
})();
</script>

<?php include APP_PATH . '/views/partials/layout_end.php'; ?>
