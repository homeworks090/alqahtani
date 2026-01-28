<?php
$buildingName = $building['name'] ?? ('#' . ($building['id'] ?? ''));
$unitLabel = '-';
if (!empty($unitId)) {
  foreach (($units ?? []) as $u) { if ((int)$u['id'] === (int)$unitId) { $unitLabel = 'شقة ' . ($u['unit_no'] ?? $u['id']); break; } }
}
$catLabel = $category ?: '-';
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>تقرير مصاريف - <?php echo htmlspecialchars($buildingName); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#fff}
    .mono{font-variant-numeric:tabular-nums}
    @media print {.no-print{display:none!important}}
  </style>
</head>
<body class="p-3 p-md-4">
  <div class="container">
    <div class="d-flex align-items-start justify-content-between mb-3">
      <div>
        <h3 class="mb-1">تقرير المصاريف</h3>
        <div class="text-muted">العمارة: <b><?php echo htmlspecialchars($buildingName); ?></b></div>
        <div class="text-muted">الفترة: <b><?php echo htmlspecialchars($from); ?></b> إلى <b><?php echo htmlspecialchars($to); ?></b></div>
        <div class="text-muted">الشقة: <b><?php echo htmlspecialchars($unitLabel); ?></b> | التصنيف: <b><?php echo htmlspecialchars($catLabel); ?></b></div>
      </div>
      <div class="no-print d-flex gap-2">
        <button class="btn btn-dark" onclick="window.print()">طباعة / حفظ PDF</button>
        <a class="btn btn-outline-secondary" href="/alqahtani/public/expenses?building_id=<?php echo (int)($building['id'] ?? 0); ?>&from=<?php echo urlencode($from); ?>&to=<?php echo urlencode($to); ?>">رجوع</a>
      </div>
    </div>

    <div class="row g-2 mb-3 no-print">
      <form class="col-12" method="get" action="/alqahtani/public/expenses/reportPrint">
        <input type="hidden" name="building_id" value="<?php echo (int)($building['id'] ?? 0); ?>">
        <div class="card p-3">
          <div class="row g-2 align-items-end">
            <div class="col-md-3">
              <label class="form-label">من تاريخ</label>
              <input class="form-control" type="date" name="from" value="<?php echo htmlspecialchars($from); ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">إلى تاريخ</label>
              <input class="form-control" type="date" name="to" value="<?php echo htmlspecialchars($to); ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">الشقة</label>
              <select class="form-select" name="unit_id">
                <option value="0">الكل</option>
                <?php foreach (($units ?? []) as $u): ?>
                  <option value="<?php echo (int)$u['id']; ?>" <?php echo ((int)$unitId===(int)$u['id'])?'selected':''; ?>>
                    شقة <?php echo htmlspecialchars($u['unit_no'] ?? $u['id']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">التصنيف</label>
              <select class="form-select" name="category">
                <option value="">الكل</option>
                <?php foreach (($categories ?? []) as $k=>$lbl): ?>
                  <option value="<?php echo htmlspecialchars($k); ?>" <?php echo ($category===$k)?'selected':''; ?>>
                    <?php echo htmlspecialchars($lbl); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2 mt-2">
              <button class="btn btn-primary">عرض التقرير</button>
            </div>
          </div>
        </div>
      </form>
    </div>

    <div class="card p-3 mb-3">
      <div class="d-flex justify-content-between">
        <div class="text-muted">إجمالي المصاريف: <b class="mono"><?php echo number_format((float)$totals['total_all'],2); ?></b></div>
        <div class="text-muted">مصاريف المكتب: <b class="mono"><?php echo number_format((float)$totals['total_office'],2); ?></b></div>
        <div class="text-muted">مصاريف المالك: <b class="mono"><?php echo number_format((float)$totals['total_owner'],2); ?></b></div>
      </div>
    </div>

    <div class="card p-3">
      <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
          <thead>
            <tr>
              <th>التاريخ</th>
              <th>المبلغ</th>
              <th>من دفع</th>
              <th>الشقة</th>
              <th>التصنيف</th>
              <th>الوصف</th>
              <th>مرفق</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($expenses)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">لا توجد مصاريف.</td></tr>
            <?php else: foreach ($expenses as $e): ?>
              <tr>
                <td><?php echo htmlspecialchars($e['expense_date']); ?></td>
                <td class="mono"><b><?php echo number_format((float)$e['amount'],2); ?></b></td>
                <td><?php echo (($e['paid_by'] ?? '')==='owner')?'المالك':'المكتب'; ?></td>
                <td><?php echo !empty($e['unit_no']) ? ('شقة ' . htmlspecialchars($e['unit_no'])) : '-'; ?></td>
                <td><?php echo !empty($e['category']) ? htmlspecialchars($e['category']) : '-'; ?></td>
                <td><?php echo htmlspecialchars($e['description'] ?? ''); ?></td>
                <td><?php echo !empty($e['attachment_path']) ? 'مرفق' : '-'; ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
      <div class="small text-muted mt-2">يمكن حفظ التقرير PDF من زر (طباعة / حفظ PDF).</div>
    </div>
  </div>
</body>
</html>
