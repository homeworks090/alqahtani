<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/'); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>إعدادات المكتب</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <style>
    body{background:#f6f7fb;}
    .wrap{max-width:1100px;margin:24px auto;padding:0 12px;}
    .card{border:0;border-radius:14px;box-shadow:0 2px 18px rgba(0,0,0,.06);}
  </style>

  <!-- Velzon-lite styles (lightweight) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-lite.css" rel="stylesheet">

</head>
<body class="vz-has-sidebar">
<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

<?php
  // دعم تشغيل المشروع داخل مجلد مثل /alqahtani/public
  $BASE_URL = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
?>
<div class="wrap">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="mb-1">إعدادات المكتب</h4>
      <div class="text-muted small">بيانات تظهر في سند القبض والتقارير</div>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#officeModal">تعديل بيانات المكتب</button>
  </div>

  <?php if (!empty($saved)): ?>
    <div class="alert alert-success">تم حفظ الإعدادات بنجاح.</div>
  <?php endif; ?>

  <div class="card">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="text-muted small">اسم المكتب</div>
          <div class="fw-semibold"><?= htmlspecialchars($office['office_name'] ?? '') ?></div>
        </div>
        <div class="col-md-3">
          <div class="text-muted small">الهاتف</div>
          <div class="fw-semibold"><?= htmlspecialchars($office['phone'] ?? '') ?></div>
        </div>
        <div class="col-md-3">
          <div class="text-muted small">الواتساب</div>
          <div class="fw-semibold"><?= htmlspecialchars($office['whatsapp'] ?? '') ?></div>
        </div>
        <div class="col-md-8">
          <div class="text-muted small">العنوان</div>
          <div class="fw-semibold"><?= nl2br(htmlspecialchars($office['address'] ?? '')) ?></div>
        </div>
        <div class="col-md-4">
          <div class="text-muted small">الشعار</div>
          <?php if (!empty($office['logo_path'])): ?>
            <img src="<?= htmlspecialchars($office['logo_path']) ?>" alt="الشعار" style="max-height:70px;max-width:200px;object-fit:contain;">
          <?php else: ?>
            <div class="text-muted">لا يوجد شعار</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="officeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" dir="rtl">
      <form method="post" action="<?= htmlspecialchars($BASE_URL) ?>/settings/save" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">تعديل بيانات المكتب</h5>
          <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
        </div>

        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">اسم المكتب</label>
              <input type="text" name="office_name" class="form-control" value="<?= htmlspecialchars($office['office_name'] ?? '') ?>" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">الهاتف</label>
              <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($office['phone'] ?? '') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">الواتساب</label>
              <input type="text" name="whatsapp" class="form-control" value="<?= htmlspecialchars($office['whatsapp'] ?? '') ?>">
            </div>
            <div class="col-md-12">
              <label class="form-label">العنوان</label>
              <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($office['address'] ?? '') ?></textarea>
            </div>

            <div class="col-md-12">
              <label class="form-label">الشعار (اختياري)</label>
              <input type="file" name="logo" class="form-control" accept=".png,.jpg,.jpeg,.webp">
              <input type="hidden" name="logo_path" value="<?= htmlspecialchars($office['logo_path'] ?? '') ?>">
              <div class="form-text">إذا لم ترفع شعار جديد سيبقى الشعار الحالي.</div>
            </div>
          </div>

          <div class="alert alert-warning mt-3 mb-0">
            ملاحظة: يجب إنشاء جدول <span class="mono">office_settings</span> في قاعدة البيانات لتفعيل الحفظ.
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
          <button type="submit" class="btn btn-primary">حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (!empty($saved)): ?>
<script>
// افتح المودال تلقائيًا إذا احتجت (حاليًا لا)
</script>
<?php endif; ?>
</body>
</html>
