<?php
$req = $req ?? [];
$flash = $flash ?? null;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>تفاصيل الطلب</title>
  <?php @include APP_PATH . '/views/partials/velzon_lite_head.php'; ?>
</head>
<body class="vz-has-sidebar">
  <?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
  <div class="container py-4">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
      <div>
        <div class="vz-page-title h4 mb-0">طلب رقم #<?php echo (int)($req['id'] ?? 0); ?></div>
        <div class="vz-subtitle small">
          <?php echo h(($req['tenant_name'] ?? '—')); ?> —
          <?php echo h(($req['building_name'] ?? '—') . ' / ' . ($req['unit_no'] ?? '—')); ?>
        </div>
      </div>
      <a class="vz-btn" href="/alqahtani/public/requests"><i class="bi bi-arrow-right me-1"></i> رجوع</a>
    </div>

    <?php if($flash): ?>
      <div class="alert alert-success"><?php echo h($flash); ?></div>
    <?php endif; ?>

    <div class="row g-3">
      <div class="col-12 col-xl-7">
        <div class="vz-card p-3">
          <div class="fw-bold mb-2"><?php echo h($req['title'] ?? '—'); ?></div>
          <div class="text-muted small mb-2">
            التصنيف: <?php echo h($req['category'] ?? '—'); ?> |
            الأولوية: <?php echo h($req['priority'] ?? '—'); ?> |
            الحالة: <?php echo h($req['status'] ?? '—'); ?>
          </div>
          <div class="border-top pt-3">
            <?php echo nl2br(h($req['description'] ?? '')); ?>
          </div>
        </div>
      </div>

      <div class="col-12 col-xl-5">
        <div class="vz-card p-3">
          <div class="fw-bold mb-2">تحديث الحالة</div>
          <form method="post" action="/alqahtani/public/requests/updateStatus">
            <input type="hidden" name="id" value="<?php echo (int)($req['id'] ?? 0); ?>">
            <div class="mb-2">
              <label class="form-label">الحالة</label>
              <select class="form-select" name="status">
                <?php $st = (string)($req['status'] ?? 'new'); ?>
                <option value="new" <?php echo $st==='new'?'selected':''; ?>>جديد</option>
                <option value="in_progress" <?php echo $st==='in_progress'?'selected':''; ?>>قيد المعالجة</option>
                <option value="resolved" <?php echo $st==='resolved'?'selected':''; ?>>تم الحل</option>
                <option value="closed" <?php echo $st==='closed'?'selected':''; ?>>مغلق</option>
              </select>
            </div>
            <div class="mb-2">
              <label class="form-label">ملاحظة للإدارة (اختياري)</label>
              <textarea class="form-control" name="admin_note" rows="4"><?php echo h($req['admin_note'] ?? ''); ?></textarea>
            </div>
            <button class="btn btn-primary w-100">حفظ</button>
          </form>
        </div>

        <div class="vz-card p-3 mt-3">
          <div class="fw-bold mb-2">بيانات التواصل</div>
          <div class="text-muted small">الهاتف: <?php echo h($req['tenant_phone'] ?? '—'); ?></div>
          <div class="text-muted small">تاريخ الإنشاء: <?php echo h($req['created_at'] ?? '—'); ?></div>
        </div>
      </div>
    </div>
  </div>
  <?php @include APP_PATH . '/views/partials/velzon_lite_bottom.php'; ?>
</body>
</html>
