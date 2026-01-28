<?php
$occ = $occ ?? [];
$installments = $installments ?? [];
?>
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h3 class="mb-0">الأقساط</h3>
      <div class="text-muted">العقد رقم: <?php echo htmlspecialchars($occ['official_contract_no'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="/alqahtani/public/tenant/dashboard">العودة</a>
      <a class="btn btn-outline-secondary" href="/alqahtani/public/tenant/ledger">كشف الحساب</a>
    </div>
  </div>

  <div class="vz-card p-3">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>رقم</th>
            <th>تاريخ الاستحقاق</th>
            <th>المبلغ</th>
            <th>المدفوع</th>
            <th>المتبقي</th>
            <th>الحالة</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!$installments): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">لا يوجد أقساط</td></tr>
          <?php endif; ?>
          <?php foreach($installments as $ins): 
              $rem = (float)($ins['remaining_amount'] ?? 0);
              $status = (string)($ins['status_code'] ?? '');
          ?>
            <tr>
              <td><?php echo htmlspecialchars($ins['installment_no'] ?? $ins['installment_id'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($ins['due_date'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo number_format((float)($ins['amount'] ?? 0), 2); ?></td>
              <td><?php echo number_format((float)($ins['paid_amount'] ?? 0), 2); ?></td>
              <td><?php echo number_format($rem, 2); ?></td>
              <td>
                <?php if($rem <= 0): ?>
                  <span class="badge bg-success">مدفوع</span>
                <?php else: ?>
                  <span class="badge bg-secondary"><?php echo htmlspecialchars($status ?: 'غير مسدد', ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
