<?php
$buildingName = $building['name'] ?? ('#' . ($building['id'] ?? ''));
$cats = $categories ?? [];
$base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>مصاريف العمارة - <?php echo htmlspecialchars($buildingName); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#f6f7fb}
    .card{border:0;border-radius:14px;box-shadow:0 6px 20px rgba(0,0,0,.06)}
    .badge{font-weight:600}
    .mono{font-variant-numeric:tabular-nums}
  </style>

  <!-- Velzon-lite styles (lightweight) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-lite.css" rel="stylesheet">

</head>
<body class="p-3 p-md-4 vz-has-sidebar">
<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

  <div class="container">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <div>
        <h3 class="mb-1">مصاريف العمارة</h3>
        <div class="text-muted">العمارة: <b><?php echo htmlspecialchars($buildingName); ?></b></div>
      </div>
      <div class="d-flex gap-2">
  <a class="btn btn-outline-secondary" href="/alqahtani/public/buildings">الرجوع للعمائر</a>
  <a class="btn btn-outline-primary" href="/alqahtani/public/expenseCategories">تصنيفات المصاريف</a>
  <a class="btn btn-outline-dark" target="_blank" href="/alqahtani/public/expenses/reportPrint?building_id=<?php echo (int)($building['id'] ?? 0); ?>&from=<?php echo urlencode($from); ?>&to=<?php echo urlencode($to); ?>">تقرير PDF</a>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#expenseModal">+ إضافة مصروف</button>
</div>

    </div>

    <?php if (!empty($_GET['ok'])): ?>
      <div class="alert alert-success">تم حفظ المصروف.</div>
    <?php elseif (!empty($_GET['err'])): ?>
      <div class="alert alert-danger">تأكد من البيانات (التاريخ والمبلغ مطلوبان).</div>
    <?php endif; ?>

    <div class="card p-3 mb-3">
      <form class="row g-2 align-items-end" method="get" action="/alqahtani/public/expenses">
        <input type="hidden" name="building_id" value="<?php echo (int)($building['id'] ?? 0); ?>">
        <div class="col-md-3">
          <label class="form-label">من تاريخ</label>
          <input class="form-control" type="date" name="from" value="<?php echo htmlspecialchars($from); ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label">إلى تاريخ</label>
          <input class="form-control" type="date" name="to" value="<?php echo htmlspecialchars($to); ?>">
        </div>
        <div class="col-md-6 d-flex gap-2">
          <button class="btn btn-dark">تحديث</button>
          <div class="ms-auto text-end">
            <div class="small text-muted">إجمالي المصاريف: <b class="mono"><?php echo number_format((float)$totals['total_all'],2); ?></b></div>
            <div class="small text-muted">مصاريف المكتب (على حساب المالك): <b class="mono"><?php echo number_format((float)$totals['total_office'],2); ?></b></div>
            <div class="small text-muted">مصاريف دفعها المالك: <b class="mono"><?php echo number_format((float)$totals['total_owner'],2); ?></b></div>
          </div>
        </div>
      </form>
    </div>

    <div class="card p-3">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr class="text-muted">
              <th>التاريخ</th>
              <th>المبلغ</th>
              <th>من دفع</th>
              <th>الشقة</th>
              <th>التصنيف</th>
              <th>الوصف</th>
              <th>مرفق</th>
              <th class="text-end">إجراء</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($expenses)): ?>
              <tr><td colspan="8" class="text-center text-muted py-4">لا توجد مصاريف في هذه الفترة.</td></tr>
            <?php else: foreach ($expenses as $e): ?>
              <tr>
                <td><?php echo htmlspecialchars($e['expense_date']); ?></td>
                <td><b class="mono"><?php echo number_format((float)$e['amount'],2); ?></b></td>
                <td>
                  <?php if (($e['paid_by'] ?? '') === 'owner'): ?>
                    <span class="badge text-bg-success">المالك</span>
                  <?php else: ?>
                    <span class="badge text-bg-warning">المكتب</span>
                  <?php endif; ?>
                </td>
                <td><?php echo !empty($e['unit_no']) ? ('شقة ' . htmlspecialchars($e['unit_no'])) : '-'; ?></td>
                <td>
                  <?php if (!empty($e['category'])): ?>
                    <span class="badge text-bg-info"><?php echo htmlspecialchars($e['category']); ?></span>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($e['description'] ?? ''); ?></td>
                <td>
                  <?php if (!empty($e['attachment_path'])): ?>
                    <a class="btn btn-sm btn-outline-primary" target="_blank" href="<?php echo htmlspecialchars($e['attachment_path']); ?>">فتح</a>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td class="text-end">
                  <form method="post" action="/alqahtani/public/expenses/delete" onsubmit="return confirm('حذف المصروف؟');">
                    <input type="hidden" name="id" value="<?php echo (int)$e['id']; ?>">
                    <input type="hidden" name="building_id" value="<?php echo (int)($building['id'] ?? 0); ?>">
                    <input type="hidden" name="from" value="<?php echo htmlspecialchars($from); ?>">
                    <input type="hidden" name="to" value="<?php echo htmlspecialchars($to); ?>">
                    <button class="btn btn-sm btn-outline-danger">حذف</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
      <div class="small text-muted mt-2">ملاحظة: المرفقات تسمح بـ PDF أو صور (JPG/PNG/WEBP).</div>
    </div>
  </div>

  <div class="modal fade" id="expenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="post" action="/alqahtani/public/expenses/create" enctype="multipart/form-data" class="p-3 p-md-4">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0">إضافة مصروف</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <input type="hidden" name="building_id" value="<?php echo (int)($building['id'] ?? 0); ?>">
          <input type="hidden" name="from" value="<?php echo htmlspecialchars($from); ?>">
          <input type="hidden" name="to" value="<?php echo htmlspecialchars($to); ?>">

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">تاريخ المصروف</label>
              <input type="date" name="expense_date" class="form-control" value="<?php echo htmlspecialchars(date('Y-m-d')); ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">المبلغ</label>
              <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">من دفع؟</label>
              <select name="paid_by" class="form-select">
                <option value="office">المكتب (على حساب المالك)</option>
                <option value="owner">المالك</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">تخصيص لشقة (اختياري)</label>
              <select name="unit_id" class="form-select">
                <option value="0">بدون (على مستوى العمارة)</option>
                <?php foreach (($units ?? []) as $u): ?>
                  <option value="<?php echo (int)$u['id']; ?>">
                    شقة <?php echo htmlspecialchars($u['unit_no'] ?? $u['id']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">التصنيف</label>
              <select name="category" class="form-select">
                <option value="">بدون</option>
                <?php foreach ($cats as $k => $label): ?>
                  <option value="<?php echo htmlspecialchars($k); ?>"><?php echo htmlspecialchars($label); ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">الوصف</label>
              <input type="text" name="description" class="form-control" placeholder="مثال: صيانة سباكة / كهرباء / تنظيف...">
            </div>

            <div class="col-md-6">
              <label class="form-label">مرفق (اختياري)</label>
              <input type="file" name="attachment" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.webp">
              <div class="small text-muted mt-1">PDF أو صور فقط.</div>
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
            <button class="btn btn-primary">حفظ المصروف</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
