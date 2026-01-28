<?php
// Dashboard Velzon-lite (RTL) - Light + Dark ready
$kpi = $kpi ?? $stats ?? [];
$overdue_count = (int)($kpi['overdue_count'] ?? $kpi['overdue'] ?? 0);
$due_today_count = (int)($kpi['due_today_count'] ?? $kpi['due_today'] ?? 0);
$office_outstanding_amount = (float)($kpi['office_outstanding_amount'] ?? $kpi['office_outstanding'] ?? 0);
$transfers_need_allocation_count = (int)($kpi['transfers_need_allocation_count'] ?? $kpi['transfers_need_allocation'] ?? 0);

$overdue_rows = $overdue_rows ?? $overdue_installments ?? [];
$due_today_rows = $due_today_rows ?? $due_today_installments ?? [];
$office_rows = $office_rows ?? $office_outstanding_rows ?? [];
$transfers_rows = $transfers_rows ?? $transfers_need_allocation_rows ?? [];
$base = function_exists('base_url') ? base_url() : rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>لوحة التحكم</title>
  <?php @include APP_PATH . '/views/partials/velzon_lite_head.php'; ?>
</head>
<body class="vz-has-sidebar">
<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

  <div class="container py-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
      <div>
        <div class="vz-page-title h4 mb-0">لوحة التحكم</div>
        <div class="vz-subtitle small">نظرة سريعة على أهم المؤشرات</div>
      </div>

      <div class="d-flex align-items-center gap-2">
        <button type="button" class="vz-theme-toggle" onclick="toggleTheme()" title="تبديل الوضع">
          <i data-theme-icon class="bi bi-sun"></i>
        </button>
        <a class="vz-btn" href="<?= h($base) ?>/test-db"><i class="bi bi-plug me-1"></i> اختبار الاتصال</a>
        <a class="vz-btn vz-btn-primary" href="<?= h($base) ?>/buildings"><i class="bi bi-buildings me-1"></i> العمائر</a>
      </div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-12 col-md-6 col-xl-3">
        <div class="vz-card vz-kpi">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="vz-number"><?php echo number_format($overdue_count); ?></div>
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
              <div class="vz-number"><?php echo number_format($due_today_count); ?></div>
              <div class="vz-label">مستحقة اليوم</div>
            </div>
            <div class="vz-icon"><i class="bi bi-calendar-event"></i></div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-xl-3">
        <div class="vz-card vz-kpi">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="vz-number"><?php echo number_format($office_outstanding_amount, 2); ?></div>
              <div class="vz-label">عند المكتب (غير محوّل)</div>
            </div>
            <div class="vz-icon"><i class="bi bi-wallet2"></i></div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-xl-3">
        <div class="vz-card vz-kpi">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="vz-number"><?php echo number_format($transfers_need_allocation_count); ?></div>
              <div class="vz-label">تحويلات تحتاج توزيع</div>
            </div>
            <div class="vz-icon"><i class="bi bi-arrow-left-right"></i></div>
          </div>
        </div>
      </div>
    </div>

    <ul class="nav nav-pills vz-tabs mb-3" id="dashTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab1" type="button" role="tab">
          <i class="bi bi-clock-history me-1"></i> الأقساط
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab2" type="button" role="tab">
          <i class="bi bi-cash-stack me-1"></i> المكتب
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab3" type="button" role="tab">
          <i class="bi bi-arrow-repeat me-1"></i> التحويلات
        </button>
      </li>
    </ul>

    <div class="tab-content">
      <div class="tab-pane fade show active" id="tab1" role="tabpanel">
        <div class="row g-3">
          <div class="col-12 col-xl-6">
            <div class="vz-table">
              <div class="p-3 d-flex justify-content-between align-items-center">
                <div class="fw-bold">أقساط متأخرة (أحدث)</div>
                <a class="vz-btn" href="<?= h($base) ?>/dashboard/overdue">عرض الكل</a>
              </div>
              <div class="table-responsive">
                <table class="table align-middle">
                  <thead><tr><th>المستأجر</th><th>القسط</th><th>الاستحقاق</th><th>المتبقي</th></tr></thead>
                  <tbody>
                    <?php if(empty($overdue_rows)): ?>
                      <tr><td colspan="4" class="text-center text-muted py-4">لا يوجد</td></tr>
                    <?php else: foreach($overdue_rows as $r): ?>
                      <tr>
                        <td><?php echo h($r['tenant_name'] ?? $r['tenant'] ?? '—'); ?></td>
                        <td><?php echo h($r['installment_no'] ?? $r['no'] ?? '—'); ?></td>
                        <td><?php echo h($r['due_date'] ?? '—'); ?></td>
                        <td><span class="vz-badge danger"><?php echo h($r['remaining'] ?? $r['remaining_amount'] ?? ''); ?></span></td>
                      </tr>
                    <?php endforeach; endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="col-12 col-xl-6">
            <div class="vz-table">
              <div class="p-3 d-flex justify-content-between align-items-center">
                <div class="fw-bold">مستحقة اليوم (أحدث)</div>
                <a class="vz-btn" href="<?= h($base) ?>/dashboard/dueToday">عرض الكل</a>
              </div>
              <div class="table-responsive">
                <table class="table align-middle">
                  <thead><tr><th>المستأجر</th><th>القسط</th><th>المبلغ</th><th>المتبقي</th></tr></thead>
                  <tbody>
                    <?php if(empty($due_today_rows)): ?>
                      <tr><td colspan="4" class="text-center text-muted py-4">لا يوجد</td></tr>
                    <?php else: foreach($due_today_rows as $r): ?>
                      <tr>
                        <td><?php echo h($r['tenant_name'] ?? $r['tenant'] ?? '—'); ?></td>
                        <td><?php echo h($r['installment_no'] ?? $r['no'] ?? '—'); ?></td>
                        <td><?php echo h($r['amount'] ?? '—'); ?></td>
                        <td><span class="vz-badge warning"><?php echo h($r['remaining'] ?? $r['remaining_amount'] ?? ''); ?></span></td>
                      </tr>
                    <?php endforeach; endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
      </div>

      <div class="tab-pane fade" id="tab2" role="tabpanel">
        <div class="vz-table">
          <div class="p-3 d-flex justify-content-between align-items-center">
            <div class="fw-bold">أموال عند المكتب (أحدث)</div>
            <a class="vz-btn" href="<?= h($base) ?>/dashboard/officeOutstanding">عرض الكل</a>
          </div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead><tr><th>الدفعة</th><th>التاريخ</th><th>المبلغ</th><th>الحالة</th></tr></thead>
              <tbody>
                <?php if(empty($office_rows)): ?>
                  <tr><td colspan="4" class="text-center text-muted py-4">لا يوجد</td></tr>
                <?php else: foreach($office_rows as $r): 
                  $st = $r['transfer_status'] ?? $r['status'] ?? 'غير محول';
                  $cls = (str_contains($st,'جزئي') ? 'warning' : (str_contains($st,'محو') && !str_contains($st,'غير') ? 'success' : 'danger'));
                ?>
                  <tr>
                    <td><?php echo h($r['payment_id'] ?? $r['id'] ?? '—'); ?></td>
                    <td><?php echo h($r['payment_date'] ?? $r['date'] ?? '—'); ?></td>
                    <td><?php echo h($r['amount'] ?? '—'); ?></td>
                    <td><span class="vz-badge <?php echo $cls; ?>"><?php echo h($st); ?></span></td>
                  </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="tab-pane fade" id="tab3" role="tabpanel">
        <div class="vz-table">
          <div class="p-3 d-flex justify-content-between align-items-center">
            <div class="fw-bold">تحويلات تحتاج توزيع (أحدث)</div>
            <a class="vz-btn" href="<?= h($base) ?>/dashboard/transfersNeedAllocation">عرض الكل</a>
          </div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead><tr><th>التحويل</th><th>التاريخ</th><th>المبلغ</th><th>المتبقي</th></tr></thead>
              <tbody>
                <?php if(empty($transfers_rows)): ?>
                  <tr><td colspan="4" class="text-center text-muted py-4">لا يوجد</td></tr>
                <?php else: foreach($transfers_rows as $r): ?>
                  <tr>
                    <td><?php echo h($r['id'] ?? '—'); ?></td>
                    <td><?php echo h($r['transfer_date'] ?? $r['date'] ?? '—'); ?></td>
                    <td><?php echo h($r['amount'] ?? '—'); ?></td>
                    <td><span class="vz-badge info"><?php echo h($r['remaining'] ?? $r['remaining_amount'] ?? ''); ?></span></td>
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
