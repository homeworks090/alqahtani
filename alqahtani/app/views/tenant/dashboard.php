<?php
$kpi = $kpi ?? [];
$occ = $occ ?? [];
$installments = $installments ?? [];
$ledger = $ledger ?? [];
$requests = $requests ?? [];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>بوابة المستأجر</title>
  <?php @include APP_PATH . '/views/partials/velzon_lite_head.php'; ?>
</head>
<body>
  <div class="container py-4">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
      <div>
        <div class="vz-page-title h4 mb-0">بوابة المستأجر</div>
        <div class="vz-subtitle small">
          <?php echo h(($occ['tenant_name'] ?? '')); ?> —
          <?php echo h(($occ['building_name'] ?? '')); ?> / <?php echo h(($occ['unit_no'] ?? '')); ?>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a class="vz-btn" href="/alqahtani/public/alqahtani/public/tenant/requests"><i class="bi bi-life-preserver me-1"></i> طلباتي</a>
        <a class="vz-btn" href="/alqahtani/public/tenant/logout"><i class="bi bi-box-arrow-right me-1"></i> خروج</a>
      </div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-12 col-md-6 col-xl-3">
        <div class="vz-card vz-kpi">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="vz-number"><?php echo number_format((float)($kpi['remaining_total'] ?? 0), 2); ?></div>
              <div class="vz-label">إجمالي المتبقي</div>
            </div>
            <div class="vz-icon"><i class="bi bi-cash-coin"></i></div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-xl-3">
        <div class="vz-card vz-kpi">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="vz-number"><?php echo number_format((int)($kpi['overdue_count'] ?? 0)); ?></div>
              <div class="vz-label">أقساط متأخرة</div>
            </div>
            <div class="vz-icon"><i class="bi bi-exclamation-triangle"></i></div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-xl-3">
        <div class="vz-card vz-kpi">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="vz-number"><?php echo h($occ['start_date'] ?? '—'); ?></div>
              <div class="vz-label">بداية العقد</div>
            </div>
            <div class="vz-icon"><i class="bi bi-calendar-check"></i></div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-xl-3">
        <div class="vz-card vz-kpi">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="vz-number"><?php echo h($occ['end_date'] ?? '—'); ?></div>
              <div class="vz-label">نهاية العقد</div>
            </div>
            <div class="vz-icon"><i class="bi bi-calendar-x"></i></div>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-12 col-xl-7">
        <div class="vz-table">
          <div class="p-3 fw-bold">أقساطي (آخر 8)</div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead><tr><th>#</th><th>الاستحقاق</th><th>المبلغ</th><th>المتبقي</th><th>الحالة</th></tr></thead>
              <tbody>
                <?php if(empty($installments)): ?>
                  <tr><td colspan="5" class="text-center text-muted py-4">لا يوجد</td></tr>
                <?php else: foreach($installments as $r):
                  $rem = (float)($r['remaining_amount'] ?? 0);
                  $st = $rem <= 0 ? 'مدفوع' : 'غير مدفوع';
                  $cls = $rem <= 0 ? 'success' : 'warning';
                ?>
                  <tr>
                    <td><?php echo h($r['installment_no'] ?? $r['no'] ?? '—'); ?></td>
                    <td><?php echo h($r['due_date'] ?? '—'); ?></td>
                    <td><?php echo h($r['amount'] ?? '—'); ?></td>
                    <td><span class="vz-badge <?php echo $rem<=0?'success':'danger'; ?>"><?php echo number_format($rem,2); ?></span></td>
                    <td><span class="vz-badge <?php echo $cls; ?>"><?php echo h($st); ?></span></td>
                  </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-12 col-xl-5">
        <div class="vz-table mb-3">
          <div class="p-3 fw-bold">آخر العمليات (Ledger)</div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead><tr><th>التاريخ</th><th>الوصف</th><th>مدين</th><th>دائن</th></tr></thead>
              <tbody>
                <?php if(empty($ledger)): ?>
                  <tr><td colspan="4" class="text-center text-muted py-4">لا يوجد</td></tr>
                <?php else: foreach($ledger as $r): ?>
                  <tr>
                    <td><?php echo h($r['date'] ?? $r['created_at'] ?? '—'); ?></td>
                    <td><?php echo h($r['label'] ?? $r['description'] ?? '—'); ?></td>
                    <td><?php echo h($r['debit'] ?? ''); ?></td>
                    <td><?php echo h($r['credit'] ?? ''); ?></td>
                  </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="vz-table">
          <div class="p-3 d-flex justify-content-between align-items-center">
            <div class="fw-bold">طلباتي (آخر 10)</div>
            <a class="vz-btn" href="/alqahtani/public/alqahtani/public/tenant/requests">فتح</a>
          </div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead><tr><th>#</th><th>التصنيف</th><th>الحالة</th></tr></thead>
              <tbody>
                <?php if(empty($requests)): ?>
                  <tr><td colspan="3" class="text-center text-muted py-4">لا يوجد</td></tr>
                <?php else: foreach($requests as $r): ?>
                  <tr>
                    <td><?php echo (int)($r['id'] ?? 0); ?></td>
                    <td><?php echo h($r['category'] ?? '—'); ?></td>
                    <td><?php echo h($r['status'] ?? '—'); ?></td>
                  </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>

  <?php @include APP_PATH . '/views/partials/velzon_lite_bottom.php'; ?>
</body>
</html>
