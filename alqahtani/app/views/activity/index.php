<?php
$title = 'سجل النشاط';
$breadcrumbs = [
  ['label' => 'لوحة التحكم', 'href' => base_url().'/'],
  ['label' => 'سجل النشاط', 'href' => null],
];
include BASE_PATH . '/app/views/partials/header.php';
include BASE_PATH . '/app/views/partials/sidebar.php';
include BASE_PATH . '/app/views/partials/topbar.php';

$base = base_url();
?>

<div class="vz-page">
  <div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <div>
        <h4 class="mb-0">سجل النشاط</h4>
        <div class="text-muted small">متابعة آخر العمليات داخل النظام.</div>
      </div>
      <a class="btn btn-outline-secondary" href="<?= h($base.'/activity') ?>"><i class="ri-refresh-line"></i> تحديث</a>
    </div>

    <div class="card">
      <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
          <div class="col-12 col-md-5">
            <label class="form-label">بحث</label>
            <input type="text" class="form-control" name="q" value="<?= h($q ?? '') ?>" placeholder="اسم المستخدم / رسالة / نوع" />
          </div>
          <div class="col-12 col-md-4">
            <label class="form-label">الحدث</label>
            <select class="form-select" name="action">
              <option value="">الكل</option>
              <?php foreach (($actions ?? []) as $aRow):
                $a = $aRow['action'] ?? '';
                $c = (int)($aRow['c'] ?? 0);
              ?>
                <option value="<?= h($a) ?>" <?= ($action ?? '') === $a ? 'selected' : '' ?>><?= h($a) ?> (<?= $c ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12 col-md-3 d-flex gap-2">
            <button class="btn btn-primary w-100" type="submit"><i class="ri-search-line"></i> تطبيق</button>
            <a class="btn btn-light w-100" href="<?= h($base.'/activity') ?>">إلغاء</a>
          </div>
        </form>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="width:80px">#</th>
              <th>المستخدم</th>
              <th>الحدث</th>
              <th>الكيان</th>
              <th>الرسالة</th>
              <th>IP</th>
              <th style="width:180px">الوقت</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">لا يوجد سجلات.</td></tr>
            <?php else: foreach ($rows as $r): ?>
              <tr>
                <td class="text-muted">#<?= (int)$r['id'] ?></td>
                <td><?= h($r['actor'] ?? '') ?></td>
                <td><span class="badge bg-primary-subtle text-primary"><?= h($r['action'] ?? '') ?></span></td>
                <td class="text-muted"><?= h(($r['entity_type'] ?? '').($r['entity_id'] ? ' #'.$r['entity_id'] : '')) ?></td>
                <td class="text-muted"><?= h($r['message'] ?? '') ?></td>
                <td class="text-muted"><?= h($r['ip'] ?? '') ?></td>
                <td class="text-muted"><?= h($r['created_at'] ?? '') ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>

      <div class="card-footer d-flex justify-content-between align-items-center">
        <div class="text-muted small">الصفحة: <?= (int)($page ?? 1) ?></div>
        <div class="d-flex gap-2">
          <?php $prev = max(1, (int)($page ?? 1) - 1); $next = (int)($page ?? 1) + 1; ?>
          <a class="btn btn-sm btn-outline-secondary" href="<?= h($base.'/activity?q='.urlencode($q ?? '').'&action='.urlencode($action ?? '').'&p='.$prev) ?>">السابق</a>
          <a class="btn btn-sm btn-outline-secondary" href="<?= h($base.'/activity?q='.urlencode($q ?? '').'&action='.urlencode($action ?? '').'&p='.$next) ?>">التالي</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include BASE_PATH . '/app/views/partials/footer.php'; ?>
