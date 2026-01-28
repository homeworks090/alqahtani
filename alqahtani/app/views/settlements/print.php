<?php
// app/views/settlements/print.php
$officeName = $office['office_name'] ?? 'بيانات المكتب';
$logoPath = $office['logo_path'] ?? '';
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>تقرير تسوية العمارة</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <style>
    @media print {
      .no-print { display:none !important; }
      body { background: #fff !important; }
      .card { box-shadow:none !important; border: 1px solid #ddd !important; }
    }
  </style>
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="javascript:history.back()">رجوع</a>
      <button class="btn btn-primary" onclick="window.print()">تصدير PDF / طباعة</button>
    </div>
    <div class="text-muted small">يمكنك اختيار حفظ كـ PDF من نافذة الطباعة</div>
  </div>

  <div class="card mb-3">
    <div class="card-body d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-3">
        <?php if (!empty($logoPath)) : ?>
          <img src="<?= htmlspecialchars($logoPath) ?>" alt="شعار" style="height:64px; width:auto;">
        <?php endif; ?>
        <div>
          <div class="fw-bold fs-5"><?= htmlspecialchars($officeName) ?></div>
          <?php if (!empty($office['address'])) : ?><div class="text-muted"><?= nl2br(htmlspecialchars($office['address'])) ?></div><?php endif; ?>
          <div class="text-muted">
            <?php if (!empty($office['phone'])) : ?> هاتف: <?= htmlspecialchars($office['phone']) ?><?php endif; ?>
            <?php if (!empty($office['whatsapp'])) : ?> — واتساب: <?= htmlspecialchars($office['whatsapp']) ?><?php endif; ?>
          </div>
        </div>
      </div>
      <div class="text-end">
        <div class="fw-bold">تقرير تسوية العمارة</div>
        <div class="text-muted">من <?= htmlspecialchars($from) ?> إلى <?= htmlspecialchars($to) ?></div>
      </div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-lg-4">
      <div class="card h-100">
        <div class="card-header fw-bold">ملخص</div>
        <div class="card-body">
          <div class="d-flex justify-content-between"><span>إجمالي مصاريف العمارة</span><span><?= number_format((float)($summary['building_expenses_total'] ?? 0),2) ?></span></div>
          <div class="d-flex justify-content-between"><span>إجمالي مصاريف الشقق</span><span><?= number_format((float)($summary['unit_expenses_total'] ?? 0),2) ?></span></div>
          <hr>
          <div class="d-flex justify-content-between"><span>صافي مستحقات المكتب</span><span class="fw-bold"><?= number_format((float)($summary['office_net_due'] ?? 0),2) ?></span></div>
          <div class="d-flex justify-content-between"><span>صافي ربح المالك</span><span class="fw-bold"><?= number_format((float)($summary['owner_net_profit'] ?? 0),2) ?></span></div>
        </div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="card h-100">
        <div class="card-header fw-bold">دفعات المكتب (تفصيل)</div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-sm table-striped mb-0">
              <thead class="table-light">
                <tr>
                  <th>التاريخ</th>
                  <th>المستأجر</th>
                  <th>العقار</th>
                  <th>القسط</th>
                  <th class="text-end">المبلغ</th>
                  <th>محول</th>
                </tr>
              </thead>
              <tbody>
              <?php foreach (($paymentsDetails['office_allocations'] ?? []) as $row): ?>
                <tr>
                  <td><?= htmlspecialchars($row['payment_date'] ?? '') ?></td>
                  <td><?= htmlspecialchars($row['tenant_name'] ?? '') ?></td>
                  <td><?= htmlspecialchars(($row['building_name'] ?? '').' / '.($row['unit_label'] ?? '')) ?></td>
                  <td>#<?= htmlspecialchars($row['installment_no'] ?? '') ?> (<?= htmlspecialchars($row['due_date'] ?? '') ?>)</td>
                  <td class="text-end"><?= number_format((float)($row['allocated_amount'] ?? 0),2) ?></td>
                  <td><?= !empty($row['is_transferred']) ? 'نعم' : 'لا' ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($paymentsDetails['office_allocations'])): ?>
                <tr><td colspan="6" class="text-center text-muted py-3">لا توجد دفعات مكتب في هذه الفترة</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card">
        <div class="card-header fw-bold">المصاريف</div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-sm mb-0">
              <thead class="table-light">
                <tr>
                  <th>التاريخ</th>
                  <th>المستوى</th>
                  <th>الوصف</th>
                  <th class="text-end">المبلغ</th>
                  <th>مدفوع بواسطة</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (($expensesDetails['rows'] ?? []) as $e): ?>
                  <tr>
                    <td><?= htmlspecialchars($e['expense_date'] ?? '') ?></td>
                    <td><?= htmlspecialchars($e['scope'] ?? '') ?></td>
                    <td><?= htmlspecialchars($e['description'] ?? '') ?></td>
                    <td class="text-end"><?= number_format((float)($e['amount'] ?? 0),2) ?></td>
                    <td><?= htmlspecialchars($e['paid_by'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
                <?php if (empty($expensesDetails['rows'])): ?>
                  <tr><td colspan="5" class="text-center text-muted py-3">لا توجد مصاريف</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card">
        <div class="card-header fw-bold">تحويلات المكتب للمالك</div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-sm mb-0">
              <thead class="table-light">
                <tr>
                  <th>التاريخ</th>
                  <th class="text-end">المبلغ</th>
                  <th>ملاحظة</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (($transfers['rows'] ?? []) as $t): ?>
                  <tr>
                    <td><?= htmlspecialchars($t['transfer_date'] ?? '') ?></td>
                    <td class="text-end"><?= number_format((float)($t['amount'] ?? 0),2) ?></td>
                    <td><?= htmlspecialchars($t['note'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
                <?php if (empty($transfers['rows'])): ?>
                  <tr><td colspan="3" class="text-center text-muted py-3">لا توجد تحويلات</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
</body>
</html>
