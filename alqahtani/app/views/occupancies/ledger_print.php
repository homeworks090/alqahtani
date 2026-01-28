<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>طباعة كشف حساب العقد</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <style>
    body { background: #fff; }
    .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
    .badge-pill { border-radius: 999px; padding: .25rem .55rem; }
    @media print {
      .no-print { display: none !important; }
      .card { border: 0 !important; box-shadow: none !important; }
      a[href]:after { content: ""; }
    }
  </style>
</head>
<body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-start mb-3 no-print">
    <div>
      <h4 class="mb-1">كشف حساب العقد (Ledger)</h4>
      <div class="text-muted small">طباعة — العقد رقم: <span class="mono"><?= htmlspecialchars($occ['official_contract_no'] ?? '-') ?></span></div>
    </div>
    <div class="d-flex gap-2">
      <button onclick="window.print()" class="btn btn-primary">طباعة</button>
      <a class="btn btn-outline-secondary" href="/alqahtani/public/occupancies/show?id=<?= (int)$occ['occupancy_id'] ?>&tab=ledger">رجوع</a>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="row g-2 mb-3">
        <div class="col-12 col-md-6">
          <div class="fw-semibold">المستأجر:</div>
          <div><?= htmlspecialchars($occ['tenant_name'] ?? '-') ?> <span class="text-muted small"><?= htmlspecialchars($occ['tenant_phone'] ?? '') ?></span></div>
        </div>
        <div class="col-12 col-md-6">
          <div class="fw-semibold">المالك:</div>
          <div><?= htmlspecialchars($occ['owner_name'] ?? '-') ?> <span class="text-muted small"><?= htmlspecialchars($occ['owner_phone'] ?? '') ?></span></div>
        </div>
        <div class="col-12 col-md-6">
          <div class="fw-semibold">العمارة / الشقة:</div>
          <div><?= htmlspecialchars($occ['building_name'] ?? '-') ?> — شقة <?= htmlspecialchars($occ['unit_no'] ?? '-') ?></div>
        </div>
        <div class="col-12 col-md-6">
          <div class="fw-semibold">الفترة:</div>
          <div class="mono"><?= htmlspecialchars($occ['start_date'] ?? '-') ?> → <?= htmlspecialchars($occ['end_date'] ?? '-') ?></div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead>
            <tr>
              <th>التاريخ</th>
              <th>النوع</th>
              <th>البيان</th>
              <th class="text-end">مدين</th>
              <th class="text-end">دائن</th>
              <th class="text-end">الرصيد</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (($ledger ?? []) as $r): ?>
              <tr>
                <td class="mono"><?= htmlspecialchars($r['date'] ?? '-') ?></td>
                <td>
                  <?php if (($r['type'] ?? '') === 'قسط'): ?>
                    <span class="badge text-bg-secondary badge-pill">قسط</span>
                  <?php else: ?>
                    <span class="badge text-bg-success badge-pill">سداد</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="fw-semibold"><?= htmlspecialchars($r['description'] ?? '') ?></div>
                  <?php if (!empty($r['notes'])): ?>
                    <div class="text-muted small">ملاحظة: <?= htmlspecialchars($r['notes']) ?></div>
                  <?php endif; ?>
                </td>
                <td class="mono text-end"><?= number_format((float)($r['debit'] ?? 0), 2) ?></td>
                <td class="mono text-end"><?= number_format((float)($r['credit'] ?? 0), 2) ?></td>
                <td class="mono text-end fw-bold"><?= number_format((float)($r['balance'] ?? 0), 2) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="text-muted small">ملاحظة: القسط = مدين، والتخصيصات (Allocations) = دائن. الرصيد تراكمي.</div>
    </div>
  </div>
</div>
</body>
</html>
