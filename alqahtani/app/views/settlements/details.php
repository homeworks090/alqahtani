<?php
// app/views/settlements/details.php
// Patch v1.5.1: Settlement Lock UI (قفل يمنع التعديل إلا بفك القفل) + إصلاح جدول دفعات المكتب

$summary = $summary ?? null;
$expenseTotals = $expenseTotals ?? ['total_all'=>0,'total_office'=>0,'total_owner'=>0];
$expenses = $expenses ?? [];
$transfers = $transfers ?? [];
$transferSum = (float)($transferSum ?? 0);
$ownerNet = $ownerNet ?? null;
$officePayments = $officePayments ?? [];
$isLocked = (bool)($isLocked ?? false);
$lock = $lock ?? null;

$base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');

$officeExpenses = (float)($expenseTotals['total_office'] ?? 0);
$ownerExpenses  = (float)($expenseTotals['total_owner'] ?? 0);

$commission = 0.0;
if (is_array($summary)) {
  if (isset($summary['commission_amount'])) $commission = (float)$summary['commission_amount'];
  elseif (isset($summary['commission'])) $commission = (float)$summary['commission'];
}
$officeDue = $commission + $officeExpenses;

$paidToOwner = (float)($ownerNet['paid_to_owner'] ?? 0);
$officeOutstanding = (float)($ownerNet['office_outstanding'] ?? 0);
$ownerNetProfit = (float)($ownerNet['owner_net_profit'] ?? 0);

$officePaymentsSum = 0.0;
foreach ($officePayments as $row) {
  $officePaymentsSum += (float)($row['allocated_amount'] ?? 0);
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>تسوية العمارة</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-lite.css" rel="stylesheet">
</head>
<body class="p-3 p-md-4 vz-has-sidebar">
<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

<div class="container">
  <div class="d-flex align-items-start justify-content-between mb-3 flex-wrap gap-2">
    <div>
      <h3 class="mb-1">تسوية العمارة</h3>
      <div class="text-muted">الفترة: <b><?= htmlspecialchars($from ?? '') ?></b> إلى <b><?= htmlspecialchars($to ?? '') ?></b></div>
      <div class="mt-2">
        <?php if ($isLocked): ?>
          <span class="badge text-bg-danger"><i class="bi bi-lock-fill"></i> مقفلة</span>
          <span class="text-muted small ms-2">تم الإقفال: <?= htmlspecialchars($lock['locked_at'] ?? '') ?></span>
          <?php if (!empty($lock['note'])): ?>
            <span class="text-muted small ms-2">— <?= htmlspecialchars($lock['note']) ?></span>
          <?php endif; ?>
        <?php else: ?>
          <span class="badge text-bg-success"><i class="bi bi-unlock"></i> غير مقفلة</span>
        <?php endif; ?>
      </div>
    </div>

    <div class="d-flex gap-2 flex-wrap">
      <a class="btn btn-outline-secondary" href="/alqahtani/public/settlements">رجوع</a>
      <a class="btn btn-outline-secondary" href="/alqahtani/public/settlements/archive"><i class="bi bi-archive"></i> أرشيف التسويات</a>

      <?php if ($isLocked): ?>
        <form method="post" action="/alqahtani/public/settlements/unlock" onsubmit="return confirm('فك القفل سيسمح بالتعديل على التحويلات/المصاريف/المسح. هل أنت متأكد؟');" class="d-inline">
          <input type="hidden" name="building_id" value="<?= (int)($buildingId ?? 0) ?>">
          <input type="hidden" name="from" value="<?= htmlspecialchars($from ?? '') ?>">
          <input type="hidden" name="to" value="<?= htmlspecialchars($to ?? '') ?>">
          <button class="btn btn-warning" type="submit"><i class="bi bi-unlock-fill"></i> فك القفل</button>
        </form>
      <?php else: ?>
        <button class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#lockModal"><i class="bi bi-lock"></i> إقفال التسوية</button>
        <form method="post" action="/alqahtani/public/settlements/reset" onsubmit="return confirm('سيتم مسح التحويلات + المصاريف لهذه الفترة فقط. هل أنت متأكد؟');" class="d-inline">
          <input type="hidden" name="building_id" value="<?= (int)($buildingId ?? 0) ?>">
          <input type="hidden" name="from" value="<?= htmlspecialchars($from ?? '') ?>">
          <input type="hidden" name="to" value="<?= htmlspecialchars($to ?? '') ?>">
          <button class="btn btn-outline-danger" type="submit"><i class="bi bi-trash3"></i> مسح تسوية الفترة</button>
        </form>
      <?php endif; ?>

      <a class="btn btn-primary" href="/alqahtani/public/settlements/print?building_id=<?= (int)($buildingId ?? 0) ?>&from=<?= htmlspecialchars($from ?? '') ?>&to=<?= htmlspecialchars($to ?? '') ?>" target="_blank"><i class="bi bi-printer"></i> طباعة</a>
    </div>
  </div>

  <?php if (!empty($_GET['locked'])): ?>
    <div class="alert alert-danger">هذه التسوية <b>مقفلة</b>. يجب فك القفل قبل أي تعديل.</div>
  <?php elseif (!empty($_GET['locked_now'])): ?>
    <div class="alert alert-success">تم إقفال التسوية بنجاح.</div>
  <?php elseif (!empty($_GET['unlocked_now'])): ?>
    <div class="alert alert-warning">تم فك القفل. يمكنك الآن التعديل.</div>
  <?php elseif (!empty($_GET['t_ok'])): ?>
    <div class="alert alert-success">تم تسجيل التحويل للمالك.</div>
  <?php elseif (!empty($_GET['reset'])): ?>
    <div class="alert alert-warning">تم مسح تحويلات ومصاريف هذه الفترة (يمكنك إدخالها من جديد).</div>
  <?php elseif (!empty($_GET['t_err'])): ?>
    <div class="alert alert-danger">تأكد من تاريخ التحويل والمبلغ.</div>
  <?php endif; ?>

  <div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card p-3 vz-card"><div class="text-muted">مصاريف المكتب (على حساب المالك)</div><div class="fs-4"><b><?= number_format($officeExpenses,2) ?></b></div></div></div>
    <div class="col-md-3"><div class="card p-3 vz-card"><div class="text-muted">مصاريف دفعها المالك</div><div class="fs-4"><b><?= number_format($ownerExpenses,2) ?></b></div></div></div>
    <div class="col-md-3"><div class="card p-3 vz-card"><div class="text-muted">صافي مستحقات المكتب (عمولة + مصاريف المكتب)</div><div class="fs-4"><b><?= number_format($officeDue,2) ?></b></div></div></div>
    <div class="col-md-3"><div class="card p-3 vz-card"><div class="text-muted">صافي ربح المالك</div><div class="fs-4"><b><?= number_format($ownerNetProfit,2) ?></b></div><div class="small text-muted mt-1">= إيجارات وصلت للمالك (<?= number_format($paidToOwner,2) ?>) + رصيد مكتب غير محوّل (<?= number_format($officeOutstanding,2) ?>)</div></div></div>
  </div>

  <div class="card p-3 mb-3 vz-card">
    <div class="d-flex align-items-center justify-content-between mb-2">
      <h5 class="mb-0">دفعات المكتب (تفصيلي) خلال الفترة</h5>
      <div class="small text-muted">الإجمالي: <b><?= number_format($officePaymentsSum,2) ?></b></div>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr class="text-muted">
            <th>التاريخ</th><th>الدفعة</th><th>المستأجر</th><th>الشقة</th><th>القسط</th><th>مخصص للقسط</th><th>طريقة</th><th>ملاحظة</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($officePayments)): ?>
          <tr><td colspan="8" class="text-center text-muted py-4">لا توجد دفعات مكتب في هذه الفترة.</td></tr>
        <?php else: foreach ($officePayments as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['paid_date'] ?? '') ?></td>
            <td class="mono">#<?= (int)($p['payment_id'] ?? 0) ?></td>
            <td><?= htmlspecialchars($p['tenant_name'] ?? '') ?></td>
            <td><?= !empty($p['unit_no']) ? ('شقة ' . htmlspecialchars($p['unit_no'])) : '-' ?></td>
            <td class="mono">#<?= (int)($p['installment_id'] ?? 0) ?></td>
            <td><b><?= number_format((float)($p['allocated_amount'] ?? 0),2) ?></b></td>
            <td><?= htmlspecialchars($p['method'] ?? '') ?></td>
            <td><?= htmlspecialchars($p['note'] ?? '') ?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card p-3 mb-3 vz-card">
    <div class="d-flex align-items-center justify-content-between mb-2">
      <h5 class="mb-0">تحويلات المكتب للمالك خلال الفترة</h5>
      <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#transferModal" <?= $isLocked ? 'disabled' : '' ?>>+ تسجيل تحويل</button>
    </div>
    <div class="small text-muted mb-2">إجمالي التحويلات: <b><?= number_format($transferSum,2) ?></b></div>
    <?php if ($isLocked): ?><div class="alert alert-light border small mb-2"><i class="bi bi-lock-fill"></i> التسوية مقفلة: تم تعطيل إضافة/حذف التحويلات.</div><?php endif; ?>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr class="text-muted"><th>التاريخ</th><th>المبلغ</th><th>ملاحظة</th><th class="text-end">حذف</th></tr></thead>
        <tbody>
        <?php if (empty($transfers)): ?>
          <tr><td colspan="4" class="text-center text-muted py-4">لا توجد تحويلات.</td></tr>
        <?php else: foreach ($transfers as $t): ?>
          <tr>
            <td><?= htmlspecialchars($t['transfer_date'] ?? '') ?></td>
            <td><b><?= number_format((float)($t['amount'] ?? 0),2) ?></b></td>
            <td><?= htmlspecialchars($t['note'] ?? '') ?></td>
            <td class="text-end">
              <form method="post" action="/alqahtani/public/settlements/deleteTransfer" onsubmit="return confirm('حذف هذا التحويل؟');">
                <input type="hidden" name="id" value="<?= (int)($t['id'] ?? 0) ?>">
                <input type="hidden" name="building_id" value="<?= (int)($buildingId ?? 0) ?>">
                <input type="hidden" name="from" value="<?= htmlspecialchars($from ?? '') ?>">
                <input type="hidden" name="to" value="<?= htmlspecialchars($to ?? '') ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit" <?= $isLocked ? 'disabled' : '' ?>><i class="bi bi-x"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card p-3 vz-card">
    <div class="d-flex align-items-center justify-content-between mb-2">
      <h5 class="mb-0">المصاريف خلال الفترة</h5>
      <a class="btn btn-sm btn-outline-primary <?= $isLocked ? 'disabled' : '' ?>" href="/alqahtani/public/expenses?building_id=<?= (int)($buildingId ?? 0) ?>&from=<?= htmlspecialchars($from ?? '') ?>&to=<?= htmlspecialchars($to ?? '') ?>">إدارة المصاريف</a>
    </div>
    <?php if ($isLocked): ?><div class="alert alert-light border small mb-2"><i class="bi bi-lock-fill"></i> التسوية مقفلة: تم تعطيل حذف المصاريف من هنا.</div><?php endif; ?>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr class="text-muted"><th>التاريخ</th><th>المبلغ</th><th>من دفع</th><th>الشقة</th><th>التصنيف</th><th>الوصف</th><th>مرفق</th><th class="text-end">حذف</th></tr></thead>
        <tbody>
        <?php if (empty($expenses)): ?>
          <tr><td colspan="8" class="text-center text-muted py-4">لا توجد مصاريف.</td></tr>
        <?php else: foreach ($expenses as $e): ?>
          <tr>
            <td><?= htmlspecialchars($e['expense_date'] ?? '') ?></td>
            <td><b><?= number_format((float)($e['amount'] ?? 0),2) ?></b></td>
            <td><?= ($e['paid_by'] ?? '') === 'owner' ? '<span class="badge text-bg-success">المالك</span>' : '<span class="badge text-bg-warning">المكتب</span>' ?></td>
            <td><?= !empty($e['unit_no']) ? ('شقة ' . htmlspecialchars($e['unit_no'])) : '-' ?></td>
            <td><?= htmlspecialchars($e['category'] ?? '') ?></td>
            <td><?= htmlspecialchars($e['description'] ?? '') ?></td>
            <td>
              <?php if (!empty($e['attachment_path'])): ?>
                <a class="btn btn-sm btn-outline-secondary" href="<?= htmlspecialchars($base) ?>/uploads/<?= htmlspecialchars($e['attachment_path']) ?>" target="_blank">عرض</a>
              <?php else: ?><span class="text-muted">-</span><?php endif; ?>
            </td>
            <td class="text-end">
              <form method="post" action="/alqahtani/public/settlements/deleteExpense" onsubmit="return confirm('حذف هذا المصروف؟');">
                <input type="hidden" name="id" value="<?= (int)($e['id'] ?? 0) ?>">
                <input type="hidden" name="building_id" value="<?= (int)($buildingId ?? 0) ?>">
                <input type="hidden" name="from" value="<?= htmlspecialchars($from ?? '') ?>">
                <input type="hidden" name="to" value="<?= htmlspecialchars($to ?? '') ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit" <?= $isLocked ? 'disabled' : '' ?>><i class="bi bi-x"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal: Lock -->
<div class="modal fade" id="lockModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="/alqahtani/public/settlements/lock">
      <div class="modal-header">
        <h5 class="modal-title">إقفال التسوية</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-2">بعد الإقفال لن تستطيع تعديل (تحويلات/مصاريف/مسح) إلا بعد فك القفل.</p>
        <label class="form-label">ملاحظة (اختياري)</label>
        <input type="text" class="form-control" name="note" placeholder="مثال: تم اعتمادها من المالك" />
        <input type="hidden" name="building_id" value="<?= (int)($buildingId ?? 0) ?>">
        <input type="hidden" name="from" value="<?= htmlspecialchars($from ?? '') ?>">
        <input type="hidden" name="to" value="<?= htmlspecialchars($to ?? '') ?>">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
        <button type="submit" class="btn btn-dark"><i class="bi bi-lock-fill"></i> إقفال</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Transfer -->
<div class="modal fade" id="transferModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="/alqahtani/public/settlements/addTransfer">
      <div class="modal-header">
        <h5 class="modal-title">تسجيل تحويل للمالك</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label class="form-label">تاريخ التحويل</label>
          <input type="date" name="transfer_date" class="form-control" value="<?= date('Y-m-d') ?>" required <?= $isLocked ? 'disabled' : '' ?> />
        </div>
        <div class="mb-2">
          <label class="form-label">المبلغ</label>
          <input type="number" step="0.01" name="amount" class="form-control" required <?= $isLocked ? 'disabled' : '' ?> />
        </div>
        <div class="mb-2">
          <label class="form-label">ملاحظة</label>
          <input type="text" name="note" class="form-control" <?= $isLocked ? 'disabled' : '' ?> />
        </div>
        <input type="hidden" name="building_id" value="<?= (int)($buildingId ?? 0) ?>" />
        <input type="hidden" name="from" value="<?= htmlspecialchars($from ?? '') ?>" />
        <input type="hidden" name="to" value="<?= htmlspecialchars($to ?? '') ?>" />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
        <button type="submit" class="btn btn-primary" <?= $isLocked ? 'disabled' : '' ?>><i class="bi bi-check2"></i> حفظ</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
