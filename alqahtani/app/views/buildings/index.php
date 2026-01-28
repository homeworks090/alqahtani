<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/'); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>العمائر</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .card-soft { border: 0; box-shadow: 0 2px 18px rgba(0,0,0,.06); border-radius: 14px; }
    .small-muted { color: #6c757d; font-size: .9rem; }
    .progress { height: 8px; border-radius: 999px; }
    .badge-pill { border-radius: 999px; padding: .35rem .6rem; }
  </style>

  <!-- Velzon-lite styles (lightweight) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-lite.css" rel="stylesheet">

</head>
<body class="bg-light vz-has-sidebar">
<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

  <div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <div>
        <h3 class="mb-0">العمائر</h3>
        <div class="small-muted">Cards + مودالات (لا يظهر أي نموذج إلا عند الضغط)</div>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="/alqahtani/public/">لوحة التحكم</a>
        <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#ownerModal">+ إضافة مالك</button>
        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#buildingModal">+ إضافة عمارة</button>
      </div>
    </div>

    <?php if (empty($buildings)): ?>
      <div class="alert alert-warning">لا توجد عمائر حتى الآن. أضف مالك ثم عمارة ثم شقق.</div>
    <?php endif; ?>

    <div class="row g-3">
      <?php foreach ($buildings as $b): ?>
        <div class="col-12 col-md-6 col-xl-3">
          <div class="card card-soft">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                  <div class="fw-bold"><?= htmlspecialchars($b['name']) ?></div>
                  <div class="small-muted"><?= htmlspecialchars($b['owner_name']) ?></div>
                </div>
                <span class="badge text-bg-<?= htmlspecialchars($b['status_class']) ?> badge-pill">
                  <?= htmlspecialchars($b['status_text']) ?>
                </span>
              </div>

              <div class="d-flex justify-content-between mb-2">
                <div class="small-muted">نسبة الإشغال</div>
                <div class="fw-semibold"><?= (int)$b['occupancy_percent'] ?>%</div>
              </div>
              <div class="progress mb-3">
                <div class="progress-bar" style="width: <?= (int)$b['occupancy_percent'] ?>%"></div>
              </div>

              <div class="d-flex justify-content-between small mb-2">
                <div>الشقق: <span class="fw-semibold"><?= (int)$b['total_units'] ?></span></div>
                <div>العمولة: <span class="fw-semibold"><?= number_format((float)$b['commission_rate'], 2) ?>%</span></div>
              </div>
              <div class="d-flex justify-content-between small">
                <div>شاغر: <span class="fw-semibold"><?= (int)$b['available_units'] ?></span></div>
                <div>مؤجر: <span class="fw-semibold"><?= (int)$b['occupied_units'] ?></span></div>
                <div>صيانة: <span class="fw-semibold"><?= (int)$b['maintenance_units'] ?></span></div>
              </div>

              <hr class="my-3"/>

              <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-sm btn-outline-primary" href="/alqahtani/public/units?building_id=<?= (int)$b['id'] ?>">عرض الشقق</a>
                <a class="btn btn-sm btn-outline-dark" href="/alqahtani/public/buildings/ownerStatement?id=<?= (int)$b['id'] ?>">كشف حساب المالك</a>
                <button class="btn btn-sm btn-outline-secondary" type="button" disabled>تعديل (قريبًا)</button>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

<!-- Modal: إضافة مالك -->
<div class="modal fade" id="ownerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="/alqahtani/public/owners/create">
        <div class="modal-header">
          <h5 class="modal-title">إضافة مالك</h5>
          <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">اسم المالك</label>
            <input class="form-control" name="full_name" required>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label">الجوال</label>
              <input class="form-control" name="phone">
            </div>
            <div class="col-6">
              <label class="form-label">الإيميل</label>
              <input class="form-control" name="email">
            </div>
          </div>
          <div class="mt-2">
            <label class="form-label">العنوان</label>
            <input class="form-control" name="address">
          </div>
          <div class="mt-2">
            <label class="form-label">ملاحظات</label>
            <textarea class="form-control" name="notes" rows="2"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
          <button type="submit" class="btn btn-primary">حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal: إضافة عمارة -->
<div class="modal fade" id="buildingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="/alqahtani/public/buildings/create">
        <div class="modal-header">
          <h5 class="modal-title">إضافة عمارة</h5>
          <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">المالك</label>
            <select class="form-select" name="owner_id" required>
              <option value="">اختر المالك</option>
              <?php foreach (($owners ?? []) as $o): ?>
                <option value="<?= (int)$o['id'] ?>"><?= htmlspecialchars($o['full_name']) ?><?= !empty($o['phone']) ? (' — ' . htmlspecialchars($o['phone'])) : '' ?></option>
              <?php endforeach; ?>
            </select>
            <div class="form-text">إذا القائمة فاضية: أضف مالك أولًا.</div>
          </div>

          <div class="mb-2">
            <label class="form-label">اسم العمارة</label>
            <input class="form-control" name="name" required>
          </div>

          <div class="mb-2">
            <label class="form-label">العنوان</label>
            <input class="form-control" name="address">
          </div>

          <div class="mb-2">
            <label class="form-label">نسبة العمولة (لكل عمارة مستقلة)</label>
            <input class="form-control" name="commission_rate" type="number" step="0.01" value="5" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
          <button type="submit" class="btn btn-primary">حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
