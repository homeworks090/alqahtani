<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>بوابة المستأجر</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <style>
    .card-soft{border:0;box-shadow:0 2px 18px rgba(0,0,0,.06);border-radius:14px;}
    .mono{font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace;}
  </style>
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h4 class="mb-0">بوابة المستأجر</h4>
      <div class="text-muted small">هذه صفحة مبدئية عبر رابط العقد. سنضيف (الأقساط/المدفوعات/الطلبات) لاحقاً.</div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-12 col-lg-7">
      <div class="card card-soft">
        <div class="card-body">
          <h6 class="mb-3">ملخص العقد</h6>
          <div class="row g-2">
            <div class="col-6">
              <div class="text-muted small">المستأجر</div>
              <div class="fw-semibold"><?php echo htmlspecialchars($occ['tenant_name'] ?? '-'); ?></div>
            </div>
            <div class="col-6">
              <div class="text-muted small">رقم العقد</div>
              <div class="fw-semibold mono"><?php echo htmlspecialchars($occ['official_contract_no'] ?? '-'); ?></div>
            </div>
            <div class="col-6">
              <div class="text-muted small">العمارة</div>
              <div class="fw-semibold"><?php echo htmlspecialchars($occ['building_name'] ?? '-'); ?></div>
            </div>
            <div class="col-6">
              <div class="text-muted small">الشقة</div>
              <div class="fw-semibold mono"><?php echo htmlspecialchars($occ['unit_no'] ?? '-'); ?></div>
            </div>
            <div class="col-6">
              <div class="text-muted small">بداية</div>
              <div class="fw-semibold mono"><?php echo htmlspecialchars($occ['start_date'] ?? '-'); ?></div>
            </div>
            <div class="col-6">
              <div class="text-muted small">نهاية</div>
              <div class="fw-semibold mono"><?php echo htmlspecialchars($occ['end_date'] ?? '-'); ?></div>
            </div>
          </div>

          <hr/>

          <div class="alert alert-warning mb-0">
            <div class="small">هذه نسخة أولية من بوابة المستأجر. القادم: عرض الأقساط والمتأخرات + تقديم طلب صيانة/استفسار + إشعارات.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-lg-5">
      <div class="card card-soft">
        <div class="card-body">
          <h6 class="mb-3">معلومات التواصل</h6>
          <div class="text-muted small">رقم الجوال</div>
          <div class="fw-semibold mono"><?php echo htmlspecialchars($occ['tenant_phone'] ?? '-'); ?></div>

          <div class="mt-3">
            <button class="btn btn-outline-secondary w-100" type="button" disabled>الطلبات (قريباً)</button>
          </div>
          <div class="mt-2">
            <button class="btn btn-outline-secondary w-100" type="button" disabled>الأقساط (قريباً)</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>