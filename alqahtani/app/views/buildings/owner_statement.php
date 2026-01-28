<?php
// app/views/buildings/owner_statement.php
// صفحة: كشف حساب المالك (ستايل Cards + Tables مثل بقية النظام)

$buildingName = $building['name'] ?? ($building['building_name'] ?? '');
$ownerName = $owner['name'] ?? ($owner['owner_name'] ?? '');
$buildingId = (int)($building['id'] ?? ($_GET['id'] ?? 0));

// وحدات (للـ فلترة) قد تكون باسم $units أو $unitOptions حسب الكنترولر
$unitsList = $units ?? ($unitOptions ?? []);
$selectedUnit = $unit_id ?? ($unitId ?? ($_GET['unit_id'] ?? ''));

$sum = $summary ?? ($totals ?? []);

function nf($v) { return number_format((float)$v, 2); }
?>
<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/'); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>كشف حساب المالك</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .card-soft { border: 0; box-shadow: 0 2px 18px rgba(0,0,0,.06); border-radius: 14px; }
    .badge-pill { border-radius: 999px; padding: .35rem .6rem; }
    .table thead th { white-space: nowrap; }
    .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
    .stat { min-height: 92px; }
    .stat .label { font-size: .85rem; color: #6c757d; }
    .stat .value { font-weight: 800; font-size: 1.1rem; }
  </style>

  <!-- Velzon-lite styles (lightweight) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-lite.css" rel="stylesheet">

</head>
<body class="bg-light vz-has-sidebar">
<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

<div class="container-fluid py-4">

  <div class="d-flex align-items-center justify-content-between mb-3 px-2">
    <div>
      <h4 class="mb-0">كشف حساب المالك</h4>
      <small class="text-muted">العمارة: <b><?= htmlspecialchars($buildingName) ?></b> — المالك: <b><?= htmlspecialchars($ownerName) ?></b></small>
    </div>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="/alqahtani/public/buildings">رجوع</a>
    </div>
  </div>

  <!-- فلاتر -->
  <div class="card card-soft mb-3">
    <div class="card-body">
      <form class="row g-2 align-items-end" method="get" action="/alqahtani/public/buildings/ownerStatement">
        <input type="hidden" name="id" value="<?= $buildingId ?>">

        <div class="col-12 col-md-2">
          <label class="form-label mb-1">من</label>
          <input class="form-control mono" type="date" name="from" value="<?= htmlspecialchars($from ?? '') ?>">
        </div>

        <div class="col-12 col-md-2">
          <label class="form-label mb-1">إلى</label>
          <input class="form-control mono" type="date" name="to" value="<?= htmlspecialchars($to ?? '') ?>">
        </div>

        <div class="col-12 col-md-3">
          <label class="form-label mb-1">الشقة (اختياري)</label>
          <select class="form-select" name="unit_id">
            <option value="">كل الشقق</option>
            <?php foreach ($unitsList as $u):
              $uid = $u['id'] ?? $u['unit_id'] ?? null;
              $uno = $u['unit_no'] ?? $u['no'] ?? $u['number'] ?? '';
              if ($uid === null) continue;
            ?>
              <option value="<?= (int)$uid ?>" <?= ((string)$selectedUnit === (string)$uid) ? 'selected' : '' ?>>شقة <?= htmlspecialchars($uno) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-12 col-md-5 d-flex gap-2">
          <button class="btn btn-primary" type="submit">تطبيق</button>
          <a class="btn btn-outline-secondary" target="_blank" href="/alqahtani/public/buildings/ownerStatementPrint?id=<?= $buildingId ?>&from=<?= urlencode($from ?? '') ?>&to=<?= urlencode($to ?? '') ?>&unit_id=<?= urlencode((string)$selectedUnit) ?>">طباعة / PDF</a>
        </div>
      </form>
    </div>
  </div>

  <!-- إحصائيات -->
  <div class="row g-3 mb-3">
    <div class="col-12 col-md-3">
      <div class="card card-soft stat">
        <div class="card-body">
          <div class="label">إجمالي الدخل</div>
          <div class="value mono"><?= nf($sum['total_income'] ?? $sum['income_total'] ?? 0) ?></div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-3">
      <div class="card card-soft stat">
        <div class="card-body">
          <div class="label">عمولة المكتب</div>
          <div class="value mono"><?= nf($sum['office_commission'] ?? $sum['commission_total'] ?? 0) ?></div>
          <div class="text-muted small">(<?= nf($sum['commission_rate'] ?? 0) ?>%)</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-3">
      <div class="card card-soft stat">
        <div class="card-body">
          <div class="label">المصاريف</div>
          <div class="value mono"><?= nf($sum['expenses_total'] ?? 0) ?></div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-3">
      <div class="card card-soft stat">
        <div class="card-body">
          <div class="label">صافي المالك</div>
          <div class="value mono"><?= nf($sum['owner_net'] ?? $sum['net_owner'] ?? 0) ?></div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="card card-soft stat">
        <div class="card-body">
          <div class="label">دخل مباشر للمالك</div>
          <div class="value mono"><?= nf($sum['direct_to_owner'] ?? 0) ?></div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card card-soft stat">
        <div class="card-body">
          <div class="label">دخل المكتب (دفعات مستلمة بالمكتب)</div>
          <div class="value mono"><?= nf($sum['office_received'] ?? 0) ?></div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card card-soft stat">
        <div class="card-body">
          <div class="label">رصيد عند المكتب غير محول</div>
          <div class="value mono"><?= nf($sum['office_outstanding'] ?? $sum['outstanding_office'] ?? 0) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3">
    <!-- يمين: دفعات المكتب + التحويلات -->
    <div class="col-12 col-lg-8">
      <div class="card card-soft mb-3">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="fw-bold">دفعات المكتب (مع حالة التحويل)</div>
            <div class="text-muted small">محول / جزئي / غير محول</div>
          </div>

          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th>التاريخ</th>
                  <th>المستأجر</th>
                  <th>الشقة</th>
                  <th>المبلغ</th>
                  <th>محوّل</th>
                  <th>متبقي</th>
                  <th>الحالة</th>
                  <th>الطريقة</th>
                  <th>ملاحظة</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (($officePayments ?? $office_rows ?? []) as $r):
                  $status = $r['transfer_status'] ?? $r['status'] ?? '';
                  $badge = 'secondary';
                  $text = 'غير محول';
                  if ($status === 'transferred') { $badge='success'; $text='محول'; }
                  elseif ($status === 'partial') { $badge='warning'; $text='محول جزئي'; }

                  $date = $r['payment_date'] ?? $r['date'] ?? '';
                  $tenant = $r['tenant_name'] ?? $r['tenant'] ?? '';
                  $unitNo = $r['unit_no'] ?? $r['unit'] ?? '';
                  $amount = $r['amount'] ?? $r['received_amount'] ?? 0;
                  $tr = $r['transferred_amount'] ?? $r['transferred'] ?? 0;
                  $rem = $r['remaining_amount'] ?? $r['remaining'] ?? 0;
                  $method = $r['method'] ?? '';
                  $note = $r['notes'] ?? $r['note'] ?? '';
                ?>
                <tr>
                  <td class="mono"><?= htmlspecialchars($date) ?></td>
                  <td><?= htmlspecialchars($tenant) ?></td>
                  <td class="mono"><?= htmlspecialchars($unitNo) ?></td>
                  <td class="mono"><?= nf($amount) ?></td>
                  <td class="mono"><?= nf($tr) ?></td>
                  <td class="mono"><?= nf($rem) ?></td>
                  <td><span class="badge text-bg-<?= $badge ?> badge-pill"><?= $text ?></span></td>
                  <td class="mono"><?= htmlspecialchars($method) ?></td>
                  <td><?= htmlspecialchars($note) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($officePayments ?? $office_rows ?? [])): ?>
                  <tr><td colspan="9" class="text-center text-muted">لا توجد دفعات مكتب ضمن الفترة المحددة.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="card card-soft">
        <div class="card-body">
          <div class="fw-bold mb-2">تحويلات المكتب للمالك</div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th>التاريخ</th>
                  <th>المبلغ</th>
                  <th>ملاحظة</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (($transfers ?? []) as $t): ?>
                  <tr>
                    <td class="mono"><?= htmlspecialchars($t['transfer_date'] ?? $t['date'] ?? '') ?></td>
                    <td class="mono"><?= nf($t['amount'] ?? 0) ?></td>
                    <td><?= htmlspecialchars($t['note'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
                <?php if (empty($transfers ?? [])): ?>
                  <tr><td colspan="3" class="text-center text-muted">لا توجد تحويلات ضمن الفترة المحددة.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>

    <!-- يسار: دخل مباشر + مصاريف -->
    <div class="col-12 col-lg-4">
      <div class="card card-soft mb-3">
        <div class="card-body">
          <div class="fw-bold mb-2">دفعات مستلمة للمالك مباشرة</div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th>التاريخ</th>
                  <th>المستأجر</th>
                  <th>المبلغ</th>
                  <th>الطريقة</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (($ownerDirectPayments ?? $owner_direct_rows ?? []) as $r): ?>
                  <tr>
                    <td class="mono"><?= htmlspecialchars($r['payment_date'] ?? $r['date'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['tenant_name'] ?? '') ?></td>
                    <td class="mono"><?= nf($r['amount'] ?? 0) ?></td>
                    <td class="mono"><?= htmlspecialchars($r['method'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
                <?php if (empty($ownerDirectPayments ?? $owner_direct_rows ?? [])): ?>
                  <tr><td colspan="4" class="text-center text-muted">لا توجد دفعات مباشرة للمالك ضمن الفترة.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="card card-soft">
        <div class="card-body">
          <div class="fw-bold mb-2">المصاريف</div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th>التاريخ</th>
                  <th>المبلغ</th>
                  <th>دافعها</th>
                  <th>البيان</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (($expenses ?? []) as $e): ?>
                  <tr>
                    <td class="mono"><?= htmlspecialchars($e['expense_date'] ?? '') ?></td>
                    <td class="mono"><?= nf($e['amount'] ?? 0) ?></td>
                    <td class="mono"><?= htmlspecialchars($e['paid_by'] ?? '') ?></td>
                    <td><?= htmlspecialchars($e['description'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
                <?php if (empty($expenses ?? [])): ?>
                  <tr><td colspan="4" class="text-center text-muted">لا توجد مصاريف ضمن الفترة.</td></tr>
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
