<?php
$occ = $occ ?? [];
$ledger = $ledger ?? [];
?>
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h3 class="mb-0">كشف الحساب</h3>
      <div class="text-muted">العقد رقم: <?php echo htmlspecialchars($occ['official_contract_no'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="/alqahtani/public/tenant/dashboard">العودة</a>
      <a class="btn btn-outline-secondary" href="/alqahtani/public/tenant/installments">الأقساط</a>
    </div>
  </div>

  <div class="vz-card p-3">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>التاريخ</th>
            <th>البيان</th>
            <th>مدين</th>
            <th>دائن</th>
            <th>الرصيد</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!$ledger): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">لا يوجد حركات</td></tr>
          <?php endif; ?>
          <?php foreach($ledger as $row): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['txn_date'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($row['description'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo number_format((float)($row['debit'] ?? 0), 2); ?></td>
              <td><?php echo number_format((float)($row['credit'] ?? 0), 2); ?></td>
              <td><strong><?php echo number_format((float)($row['balance'] ?? 0), 2); ?></strong></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
