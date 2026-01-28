<?php
$checks = $checks ?? [];
$page_title = $page_title ?? 'فحص النظام';
include APP_PATH . '/views/partials/layout_start.php';
?>

<div class="vz-page">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <div class="vz-page-title">فحص النظام</div>
      <div class="vz-subtitle small">تأكد سريع من الاتصال وقابلية رفع المرفقات.</div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-md-6">
      <div class="card vz-card">
        <div class="card-body">
          <div class="fw-bold mb-2">الاتصال بقاعدة البيانات</div>
          <?php if (!empty($checks['db_ok'])): ?>
            <div class="badge bg-success">متصل</div>
          <?php else: ?>
            <div class="badge bg-danger">غير متصل</div>
            <div class="text-muted mt-2 small"><?= h($checks['db_error'] ?? '') ?></div>
          <?php endif; ?>
          <?php if (!empty($checks['missing_tables'])): ?>
            <div class="mt-3">
              <div class="fw-bold">جداول ناقصة</div>
              <ul class="mb-0">
                <?php foreach (($checks['missing_tables'] ?? []) as $t): ?>
                  <li><?= h($t) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card vz-card">
        <div class="card-body">
          <div class="fw-bold mb-2">المرفقات (uploads)</div>
          <div class="text-muted small mb-2"><?= h($checks['uploads_path'] ?? '') ?></div>
          <div class="d-flex gap-2 flex-wrap">
            <span class="badge <?= !empty($checks['uploads_exists']) ? 'bg-success' : 'bg-danger' ?>"><?= !empty($checks['uploads_exists']) ? 'المجلد موجود' : 'غير موجود' ?></span>
            <span class="badge <?= !empty($checks['uploads_writable']) ? 'bg-success' : 'bg-warning text-dark' ?>"><?= !empty($checks['uploads_writable']) ? 'قابل للكتابة' : 'غير قابل للكتابة' ?></span>
            <span class="badge <?= !empty($checks['pdo_mysql']) ? 'bg-success' : 'bg-danger' ?>">PDO MySQL</span>
          </div>
          <?php if (empty($checks['uploads_exists'])): ?>
            <div class="alert alert-info mt-3 mb-0">أنشئ هذا المجلد داخل <code>public/uploads</code> (مهم لرفع صور الحوالات والفواتير).</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include APP_PATH . '/views/partials/layout_end.php'; ?>
