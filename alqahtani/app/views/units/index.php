<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/'); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>الشقق</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .card-soft { border: 0; box-shadow: 0 2px 18px rgba(0,0,0,.06); border-radius: 14px; }
    .small-muted { color: #6c757d; font-size: .9rem; }
    .badge-pill { border-radius: 999px; padding: .35rem .6rem; }
    .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
  </style>

  <!-- Velzon-lite styles (lightweight) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-lite.css" rel="stylesheet">

</head>
<body class="bg-light vz-has-sidebar">
<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

  <div class="container py-4">

    <?php if (!$building): ?>
      <div class="alert alert-danger">العمارة غير موجودة</div>
      <a class="btn btn-outline-secondary" href="/alqahtani/public/buildings">رجوع للعمائر</a>
      </div></body></html>
      <?php exit; ?>
    <?php endif; ?>

    <div class="d-flex align-items-center justify-content-between mb-3">
      <div>
        <h3 class="mb-0">الشقق</h3>
        <div class="small-muted">
          العمارة: <span class="fw-semibold"><?= htmlspecialchars($building['name']) ?></span>
          — المالك: <span class="fw-semibold"><?= htmlspecialchars($building['owner_name']) ?></span>
        </div>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="/alqahtani/public/buildings">العمائر</a>
        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#unitModal">+ إضافة شقة</button>
      </div>
    </div>

    <?php if (empty($units)): ?>
      <div class="alert alert-warning">لا توجد شقق مضافة لهذه العمارة.</div>
    <?php endif; ?>

    <div class="row g-3">
      <?php foreach ($units as $u): ?>
        <div class="col-12 col-md-6 col-xl-3">
          <div class="card card-soft">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                  <div class="fw-bold">شقة رقم <?= htmlspecialchars($u['unit_no']) ?></div>
                  <div class="small-muted"><?= htmlspecialchars($u['subtitle']) ?></div>
                </div>
                <span class="badge text-bg-<?= htmlspecialchars($u['status_class']) ?> badge-pill">
                  <?= htmlspecialchars($u['status_text']) ?>
                </span>
              </div>

              <div class="small d-flex justify-content-between mb-1">
                <div>الدور:</div>
                <div class="fw-semibold"><?= htmlspecialchars($u['floor'] ?? '-') ?></div>
              </div>
              <div class="small d-flex justify-content-between mb-1">
                <div>النوع:</div>
                <div class="fw-semibold"><?= htmlspecialchars($u['unit_type'] ?? '-') ?></div>
              </div>
              <div class="small d-flex justify-content-between mb-2">
                <div>الإيجار:</div>
                <div class="fw-semibold mono"><?= number_format((float)$u['rent_amount'], 2) ?></div>
              </div>

              <hr class="my-3"/>

              <div class="d-flex justify-content-between">
                <?php if (!empty($u['occupancy_id'])): ?>
                  <a class="btn btn-sm btn-outline-primary" href="/alqahtani/public/occupancies/show?id=<?= (int)$u['occupancy_id'] ?>">فتح العقد</a>
                <?php else: ?>
                  <button
                    class="btn btn-sm btn-outline-primary"
                    type="button"
                    data-bs-toggle="modal"
                    data-bs-target="#contractModal"
                    data-unit-id="<?= (int)$u['id'] ?>"
                    data-unit-no="<?= htmlspecialchars($u['unit_no']) ?>"
                    data-rent="<?= htmlspecialchars($u['rent_amount']) ?>"
                  >إنشاء عقد</button>
                <?php endif; ?>
                <button class="btn btn-sm btn-outline-secondary" type="button" disabled>تعديل (قريبًا)</button>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>

<!-- Modal: إضافة شقة -->
<div class="modal fade" id="unitModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="/alqahtani/public/units/create">
        <div class="modal-header">
          <h5 class="modal-title">إضافة شقة</h5>
          <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="building_id" value="<?= (int)$building_id ?>">
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label">رقم الشقة</label>
              <input class="form-control" name="unit_no" required>
            </div>
            <div class="col-6">
              <label class="form-label">الدور</label>
              <input class="form-control" name="floor">
            </div>
          </div>
          <div class="row g-2 mt-1">
            <div class="col-6">
              <label class="form-label">النوع</label>
              <input class="form-control" name="unit_type" placeholder="شقة/ملحق/..." >
            </div>
            <div class="col-6">
              <label class="form-label">الحالة</label>
              <select class="form-select" name="status">
                <option value="available">شاغرة</option>
                <option value="occupied">مؤجرة</option>
                <option value="maintenance">صيانة</option>
              </select>
            </div>
          </div>
          <div class="mt-2">
            <label class="form-label">الإيجار (افتراضي)</label>
            <input class="form-control mono" type="number" step="0.01" name="rent_amount" value="0">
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

<!-- Modal: إنشاء عقد + توليد أقساط -->
<div class="modal fade" id="contractModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="/alqahtani/public/occupancies/create">
        <div class="modal-header">
          <h5 class="modal-title">إنشاء عقد</h5>
          <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="building_id" value="<?= (int)$building_id ?>">
          <input type="hidden" name="unit_id" id="c_unit_id" value="">

          <div class="mb-2 small text-muted">
            الشقة رقم: <span class="fw-semibold" id="c_unit_no">-</span>
          </div>

          <div class="row g-2">
            <div class="col-md-6">
              <label class="form-label">رقم العقد الرسمي</label>
              <input class="form-control" name="official_contract_no" placeholder="اختياري">
            </div>
            <div class="col-md-6">
              <label class="form-label">الإيجار</label>
              <input class="form-control mono" type="number" step="0.01" name="rent_amount" id="c_rent" value="0" required>
            </div>
          </div>

          <hr class="my-3"/>

          <h6 class="mb-2">بيانات المستأجر</h6>
          <div class="row g-2">
            <div class="col-md-6">
              <label class="form-label">اسم المستأجر</label>
              <input class="form-control" name="tenant_full_name" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">الجوال</label>
              <input class="form-control" name="tenant_phone">
            </div>
            <div class="col-md-3">
              <label class="form-label">الإيميل</label>
              <input class="form-control" name="tenant_email">
            </div>
          </div>

          <hr class="my-3"/>

          <h6 class="mb-2">المدة والأقساط</h6>
          <div class="row g-2">
            <div class="col-md-3">
              <label class="form-label">بداية العقد</label>
              <input class="form-control" type="date" name="start_date" id="c_start" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">نهاية العقد</label>
              <input class="form-control" type="date" name="end_date">
            </div>
            <div class="col-md-3">
              <label class="form-label">أول استحقاق</label>
              <input class="form-control" type="date" name="first_due_date" id="c_first_due" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">عدد الأقساط</label>
              <input class="form-control" type="number" min="1" name="installments_count" value="12" required>
            </div>
          </div>

          <div class="row g-2 mt-1">
            <div class="col-md-3">
              <label class="form-label">قيمة القسط</label>
              <input class="form-control mono" type="number" step="0.01" name="installment_amount" id="c_inst_amount" value="0" required>
            </div>
            <div class="col-md-9">
              <div class="form-text mt-4">سيتم توليد الأقساط شهريًا تلقائيًا من تاريخ "أول استحقاق".</div>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
          <button type="submit" class="btn btn-primary">حفظ العقد</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  const contractModal = document.getElementById('contractModal');
  contractModal.addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;
    const unitId = btn.getAttribute('data-unit-id');
    const unitNo = btn.getAttribute('data-unit-no');
    const rent = btn.getAttribute('data-rent');

    document.getElementById('c_unit_id').value = unitId;
    document.getElementById('c_unit_no').textContent = unitNo;

    document.getElementById('c_rent').value = rent || 0;

    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth()+1).padStart(2,'0');
    const dd = String(today.getDate()).padStart(2,'0');
    const dstr = `${yyyy}-${mm}-${dd}`;

    document.getElementById('c_start').value = dstr;
    document.getElementById('c_first_due').value = dstr;
    document.getElementById('c_inst_amount').value = rent || 0;
  });
</script>

</body>
</html>
