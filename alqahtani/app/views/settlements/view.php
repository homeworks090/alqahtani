<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/'); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>كشف تسوية العمارة</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <style>
    .card-soft { border: 0; box-shadow: 0 2px 18px rgba(0,0,0,.06); border-radius: 14px; }
    .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
    .table thead th { white-space: nowrap; }
  </style>

  <!-- Velzon-lite styles (lightweight) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-lite.css" rel="stylesheet">

</head>
<body class="bg-light vz-has-sidebar">
<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

  <?php $b = $summary['building']; ?>
  <div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <div>
        <h3 class="mb-0">كشف تسوية العمارة</h3>
        <div class="text-muted">
          العمارة: <span class="fw-semibold"><?= htmlspecialchars($b['name']) ?></span>
          — المالك: <span class="fw-semibold"><?= htmlspecialchars($b['owner_name']) ?></span>
          — الفترة: <?= htmlspecialchars($from) ?> إلى <?= htmlspecialchars($to) ?>
        </div>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="/alqahtani/public/settlements">رجوع</a>
        <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#transferModal">إضافة تحويل للمالك</button>
        <a class="btn btn-primary" target="_blank"
           href="/alqahtani/public/settlements/print?building_id=<?= (int)$b['id'] ?>&from=<?= urlencode($from) ?>&to=<?= urlencode($to) ?>"
        >طباعة</a>
      </div>
    </div>

    <?php if (!empty($_GET['ok'])): ?>
      <div class="alert alert-success">تم تسجيل التحويل بنجاح ✅</div>
    <?php elseif (!empty($_GET['err'])): ?>
      <div class="alert alert-danger">تأكد من إدخال (التاريخ + المبلغ) بشكل صحيح.</div>
    <?php endif; ?>

    <div class="row g-3">
      <div class="col-12 col-lg-4">
        <div class="card card-soft">
          <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
              <div class="text-muted">إجمالي الإيجارات المسددة</div>
              <div class="fw-bold mono"><?= number_format((float)$summary['rent_total'], 2) ?></div>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <div class="text-muted">العمولة (<?= number_format((float)$summary['commission_rate'], 2) ?>%)</div>
              <div class="fw-bold text-danger mono"><?= number_format((float)$summary['commission_amount'], 2) ?></div>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <div class="text-muted">مصاريف دفعها المكتب</div>
              <div class="fw-bold text-warning mono"><?= number_format((float)$summary['office_expenses'], 2) ?></div>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-2">
              <div class="fw-semibold">صافي مستحقات المكتب</div>
              <div class="fw-bold mono"><?= number_format((float)$summary['office_due'], 2) ?></div>
            </div>
            <div class="d-flex justify-content-between">
              <div class="fw-semibold">صافي ربح المالك (محاسبي)</div>
              <div class="fw-bold text-success mono"><?= number_format((float)$summary['owner_profit'], 2) ?></div>
            </div>
          </div>
        </div>

        <div class="card card-soft mt-3">
          <div class="card-body">
            <h6 class="mb-2">حركة مبالغ المكتب</h6>
            <div class="d-flex justify-content-between mb-2">
              <div class="text-muted">استلمها المكتب خلال الفترة</div>
              <div class="fw-bold mono"><?= number_format((float)$summary['office_received'], 2) ?></div>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <div class="text-muted">تحويلات للمالك حتى <?= htmlspecialchars($to) ?></div>
              <div class="fw-bold mono"><?= number_format((float)$summary['transfers_to_owner'], 2) ?></div>
            </div>
            <div class="d-flex justify-content-between">
              <div class="fw-semibold">مبالغ محتجزة للمالك (لم تُحوّل)</div>
              <div class="fw-bold text-primary mono"><?= number_format((float)$summary['office_held_for_owner'], 2) ?></div>
            </div>
            <div class="text-muted small mt-2">هذه تُحسب ضمن مستحق المالك لأنها لم تُحوّل له بعد.</div>
          </div>
        </div>

        <div class="card card-soft mt-3">
          <div class="card-body">
            <h6 class="mb-2">استلام مباشر للمالك</h6>
            <div class="d-flex justify-content-between">
              <div class="text-muted">استلمها المالك خلال الفترة</div>
              <div class="fw-bold mono"><?= number_format((float)$summary['owner_received_direct'], 2) ?></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-8">
        <div class="card card-soft mb-3">
          <div class="card-body">
            <h6 class="mb-2">تفاصيل المدفوعات خلال الفترة</h6>
            <div class="table-responsive">
              <table class="table table-sm table-striped align-middle">
                <thead>
                  <tr>
                    <th>التاريخ</th>
                    <th class="text-center">الشقة</th>
                    <th class="text-center">القسط</th>
                    <th>الاستحقاق</th>
                    <th class="text-end">المبلغ</th>
                    <th class="text-center">الطريقة</th>
                    <th class="text-center">المستلم</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($payments)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">لا توجد بيانات</td></tr>
                  <?php else: ?>
                    <?php foreach ($payments as $p): ?>
                      <tr>
                        <td><?= htmlspecialchars($p['paid_date']) ?></td>
                        <td class="text-center"><?= htmlspecialchars($p['unit_no']) ?></td>
                        <td class="text-center">#<?= (int)$p['installment_no'] ?></td>
                        <td><?= htmlspecialchars($p['due_date']) ?></td>
                        <td class="text-end mono"><?= number_format((float)$p['allocated_amount'], 2) ?></td>
                        <td class="text-center"><?= htmlspecialchars($p['method'] ?? '-') ?></td>
                        <td class="text-center">
                          <?php if (($p['received_by'] ?? '') === 'office'): ?>
                            <span class="badge text-bg-primary">المكتب</span>
                          <?php else: ?>
                            <span class="badge text-bg-secondary">المالك</span>
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="card card-soft mb-3">
          <div class="card-body">
            <h6 class="mb-2">المصاريف (عمارة + شقق)</h6>
            <div class="table-responsive">
              <table class="table table-sm table-striped align-middle">
                <thead>
                  <tr>
                    <th>التاريخ</th>
                    <th>الوصف</th>
                    <th class="text-center">الشقة</th>
                    <th class="text-center">المدفوع بواسطة</th>
                    <th class="text-end">المبلغ</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($expenses)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">لا توجد مصاريف</td></tr>
                  <?php else: ?>
                    <?php foreach ($expenses as $e): ?>
                      <tr>
                        <td><?= htmlspecialchars($e['expense_date']) ?></td>
                        <td><?= htmlspecialchars($e['description'] ?? '-') ?></td>
                        <td class="text-center"><?= htmlspecialchars($e['unit_no'] ?? '-') ?></td>
                        <td class="text-center">
                          <?php if (($e['paid_by'] ?? 'office') === 'office'): ?>
                            <span class="badge text-bg-warning">المكتب</span>
                          <?php else: ?>
                            <span class="badge text-bg-secondary">المالك</span>
                          <?php endif; ?>
                        </td>
                        <td class="text-end mono"><?= number_format((float)$e['amount'], 2) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="card card-soft">
          <div class="card-body">
            <h6 class="mb-2">تحويلات المكتب للمالك (حتى <?= htmlspecialchars($to) ?>)</h6>
            <div class="table-responsive">
              <table class="table table-sm table-striped align-middle">
                <thead>
                  <tr>
                    <th>التاريخ</th>
                    <th class="text-end">المبلغ</th>
                    <th class="text-center">الطريقة</th>
                    <th>ملاحظة</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($transfers)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">لا توجد تحويلات مسجلة</td></tr>
                  <?php else: ?>
                    <?php foreach ($transfers as $t): ?>
                      <tr>
                        <td><?= htmlspecialchars($t['transfer_date']) ?></td>
                        <td class="text-end mono"><?= number_format((float)$t['amount'], 2) ?></td>
                        <td class="text-center"><?= htmlspecialchars($t['method'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($t['note'] ?? '-') ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Modal: إضافة تحويل للمالك -->
  <div class="modal fade" id="transferModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">إضافة تحويل للمالك</h5>
          <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="post" action="/alqahtani/public/settlements/addTransfer">
          <div class="modal-body">
            <input type="hidden" name="building_id" value="<?= (int)$b['id'] ?>">
            <input type="hidden" name="from" value="<?= htmlspecialchars($from) ?>">
            <input type="hidden" name="to" value="<?= htmlspecialchars($to) ?>">

            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">تاريخ التحويل</label>
                <input type="date" name="transfer_date" class="form-control" required value="<?= htmlspecialchars($to) ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">المبلغ</label>
                <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">الطريقة</label>
                <select name="method" class="form-select">
                  <option value="حوالة">حوالة</option>
                  <option value="نقد">نقد</option>
                  <option value="شبكة">شبكة</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">ملاحظة (اختياري)</label>
                <input type="text" name="note" class="form-control" placeholder="مثال: تحويل دفعة يناير">
              </div>
              <div class="col-12">
                <div class="alert alert-light border mb-0">
                  ✅ هذا التحويل يُخصم من “المبالغ المحتجزة للمالك” في التسوية (ولا يدخل ضمن الإيجارات).
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
            <button type="submit" class="btn btn-primary">حفظ التحويل</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
