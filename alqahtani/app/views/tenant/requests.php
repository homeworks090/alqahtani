<?php
$occ = $occ ?? [];
$requests = $requests ?? [];
$flash = $flash ?? null;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>طلبات المستأجر</title>
  <?php @include APP_PATH . '/views/partials/velzon_lite_head.php'; ?>
</head>
<body>
  <div class="container py-4">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
      <div>
        <div class="vz-page-title h4 mb-0">طلباتي</div>
        <div class="vz-subtitle small"><?php echo h(($occ['building_name'] ?? '')); ?> / <?php echo h(($occ['unit_no'] ?? '')); ?></div>
      </div>
      <div class="d-flex gap-2">
        <a class="vz-btn" href="/alqahtani/public/alqahtani/public/tenant/dashboard"><i class="bi bi-house me-1"></i> الرئيسية</a>
        <a class="vz-btn" href="/alqahtani/public/tenant/logout"><i class="bi bi-box-arrow-right me-1"></i> خروج</a>
      </div>
    </div>

    <?php if($flash): ?>
      <div class="alert alert-info"><?php echo h($flash); ?></div>
    <?php endif; ?>

    <div class="row g-3">
      <div class="col-12 col-xl-5">
        <div class="vz-card p-3">
          <div class="fw-bold mb-2">إرسال طلب جديد</div>
          <form method="post" action="/alqahtani/public/alqahtani/public/tenant/createRequest">
            <div class="mb-2">
              <label class="form-label">التصنيف</label>
              <select name="category" class="form-select">
                <option value="maintenance">صيانة</option>
                <option value="payment">استفسار دفعات</option>
                <option value="contract">العقد</option>
                <option value="general" selected>عام</option>
              </select>
            </div>
            <div class="mb-2">
              <label class="form-label">الأولوية</label>
              <select name="priority" class="form-select">
                <option value="low">منخفضة</option>
                <option value="normal" selected>عادية</option>
                <option value="high">عالية</option>
              </select>
            </div>
            <div class="mb-2">
              <label class="form-label">العنوان</label>
              <input name="title" class="form-control" required />
            </div>
            <div class="mb-2">
              <label class="form-label">الوصف</label>
              <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>
            <button class="btn btn-primary w-100">إرسال الطلب</button>
          </form>
        </div>
      </div>

      <div class="col-12 col-xl-7">
        <div class="vz-table">
          <div class="p-3 fw-bold">سجل الطلبات</div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead><tr><th>#</th><th>التصنيف</th><th>العنوان</th><th>الحالة</th><th>التاريخ</th></tr></thead>
              <tbody>
              <?php if(empty($requests)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">لا يوجد</td></tr>
              <?php else: foreach($requests as $r): ?>
                <tr>
                  <td><?php echo (int)($r['id'] ?? 0); ?></td>
                  <td><?php echo h($r['category'] ?? '—'); ?></td>
                  <td><?php echo h($r['title'] ?? '—'); ?></td>
                  <td><?php echo h($r['status'] ?? '—'); ?></td>
                  <td><?php echo h($r['created_at'] ?? '—'); ?></td>
                </tr>
              <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php @include APP_PATH . '/views/partials/velzon_lite_bottom.php'; ?>
</body>
</html>
