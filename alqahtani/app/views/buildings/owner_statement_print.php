<?php
// app/views/buildings/owner_statement_print.php
$base = '/alqahtani/public';
$logo = $officeSettings['logo_path'] ?? '';
$officeName = $officeSettings['office_name'] ?? 'مكتب العقار';
$phone = $officeSettings['phone'] ?? '';
$whatsapp = $officeSettings['whatsapp'] ?? '';
$address = $officeSettings['address'] ?? '';

function fmt($n){ return number_format((float)$n, 2); }

function transfer_text(float $total, float $transferred): string {
  $total = (float)$total;
  $transferred = (float)$transferred;
  if ($total <= 0) return '-';
  if ($transferred <= 0.00001) return 'غير محول';
  if ($transferred + 0.01 >= $total) return 'محول';
  return 'محول جزئي';
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>كشف حساب المالك - طباعة</title>
  <style>
    body{font-family:Tahoma,Arial; margin:20px;}
    .hdr{display:flex; align-items:center; justify-content:space-between; gap:12px;}
    .hdr .info{line-height:1.9}
    .box{border:1px solid #e5e7eb; border-radius:12px; padding:14px; margin-top:12px;}
    table{width:100%; border-collapse:collapse; margin-top:10px;}
    th,td{border:1px solid #e5e7eb; padding:8px; font-size:13px;}
    th{background:#f8fafc;}
    .summary{display:grid; grid-template-columns:repeat(5, 1fr); gap:10px;}
    .card{border:1px solid #e5e7eb; border-radius:12px; padding:12px;}
    .muted{color:#6b7280}
    .actions{margin-top:12px; display:flex; gap:8px; justify-content:flex-start}
    @media print{ .actions{display:none} body{margin:0} }
  </style>
</head>
<body>

<div class="actions">
  <button onclick="window.print()">طباعة / حفظ PDF</button>
  <a href="<?= $base ?>/buildings/ownerStatement?id=<?= (int)$building['id'] ?>&from=<?= htmlspecialchars($from) ?>&to=<?= htmlspecialchars($to) ?><?= $unit_id? '&unit_id='.(int)$unit_id:'' ?>">رجوع</a>
</div>

<div class="hdr">
  <div class="info">
    <div style="font-size:18px;font-weight:700;"><?= htmlspecialchars($officeName) ?></div>
    <?php if($address): ?><div class="muted"><?= nl2br(htmlspecialchars($address)) ?></div><?php endif; ?>
    <?php if($phone || $whatsapp): ?>
      <div class="muted">
        <?php if($phone): ?>هاتف: <?= htmlspecialchars($phone) ?><?php endif; ?>
        <?php if($phone && $whatsapp): ?> | <?php endif; ?>
        <?php if($whatsapp): ?>واتساب: <?= htmlspecialchars($whatsapp) ?><?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
  <div>
    <?php if($logo): ?>
      <img src="<?= $base . '/' . ltrim($logo,'/') ?>" alt="logo" style="height:70px;object-fit:contain;">
    <?php endif; ?>
  </div>
</div>

<div class="box">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
    <div>
      <div style="font-weight:700; font-size:16px;">كشف حساب المالك</div>
      <div class="muted">المالك: <?= htmlspecialchars($owner['full_name'] ?? '') ?> | العمارة: <?= htmlspecialchars($building['name'] ?? '') ?></div>
      <div class="muted">الفترة: <?= htmlspecialchars($from) ?> إلى <?= htmlspecialchars($to) ?><?= $unitLabel ? ' | '.$unitLabel : '' ?></div>
    </div>
  </div>
</div>

<div class="summary">
  <div class="card"><div class="muted">إجمالي الإيجارات (للفترة)</div><div style="font-size:18px;font-weight:700;"><?= fmt($totals['total_rent']) ?></div></div>
  <div class="card"><div class="muted">عمولة المكتب</div><div style="font-size:18px;font-weight:700;"><?= fmt($totals['commission']) ?></div></div>
  <div class="card"><div class="muted">إجمالي المصاريف</div><div style="font-size:18px;font-weight:700;"><?= fmt($totals['expenses_total']) ?></div></div>
  <div class="card"><div class="muted">صافي المالك (نظري)</div><div style="font-size:18px;font-weight:700;"><?= fmt($totals['owner_net']) ?></div></div>
  <div class="card"><div class="muted">رصيد عند المكتب غير محوّل (حتى <?= htmlspecialchars($to) ?>)</div><div style="font-size:18px;font-weight:700;"><?= fmt($totals['office_outstanding_until_to']) ?></div></div>
</div>

<div class="box">
  <div style="font-weight:700; margin-bottom:6px;">دفعات المكتب (تفصيلي)</div>
  <table>
    <thead>
      <tr>
        <th>تاريخ</th><th>المستأجر</th><th>الشقة</th><th>القسط</th><th>مبلغ مخصص</th><th>حالة التحويل</th><th>محول/متبقي</th><th>طريقة</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($officeRows)): ?>
        <tr><td colspan="8" class="muted" style="text-align:center">لا يوجد</td></tr>
      <?php else: foreach($officeRows as $r): ?>
        <?php
          $pid = (int)($r['payment_id'] ?? 0);
          $pTotal = (float)($officePaymentTotals[$pid] ?? 0);
          $pTransferred = (float)($transferredByPayment[$pid] ?? 0);
          $pRemaining = max($pTotal - $pTransferred, 0);
        ?>
        <tr>
          <td><?= htmlspecialchars($r['payment_date']) ?></td>
          <td><?= htmlspecialchars($r['tenant_name'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['unit_no'] ?? '') ?></td>
          <td>#<?= htmlspecialchars($r['installment_no'] ?? '') ?> - <?= htmlspecialchars($r['due_date'] ?? '') ?></td>
          <td><?= fmt($r['allocated_amount'] ?? 0) ?></td>
          <td><?= htmlspecialchars(transfer_text($pTotal, $pTransferred)) ?></td>
          <td class="muted"><?= fmt($pTransferred) ?> / <?= fmt($pRemaining) ?></td>
          <td><?= htmlspecialchars($r['method'] ?? '') ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<div class="box">
  <div style="font-weight:700; margin-bottom:6px;">دفعات استلمها المالك مباشرة</div>
  <table>
    <thead>
      <tr>
        <th>تاريخ</th><th>المستأجر</th><th>الشقة</th><th>القسط</th><th>مبلغ مخصص</th><th>طريقة</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($ownerRows)): ?>
        <tr><td colspan="6" class="muted" style="text-align:center">لا يوجد</td></tr>
      <?php else: foreach($ownerRows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['payment_date']) ?></td>
          <td><?= htmlspecialchars($r['tenant_name'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['unit_no'] ?? '') ?></td>
          <td>#<?= htmlspecialchars($r['installment_no'] ?? '') ?> - <?= htmlspecialchars($r['due_date'] ?? '') ?></td>
          <td><?= fmt($r['allocated_amount'] ?? 0) ?></td>
          <td><?= htmlspecialchars($r['method'] ?? '') ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<div class="box">
  <div style="font-weight:700; margin-bottom:6px;">التحويلات للمالك</div>
  <table>
    <thead>
      <tr><th>التاريخ</th><th>المبلغ</th><th>ملاحظة</th></tr>
    </thead>
    <tbody>
      <?php if (empty($transfers)): ?>
        <tr><td colspan="3" class="muted" style="text-align:center">لا يوجد</td></tr>
      <?php else: foreach($transfers as $t): ?>
        <tr>
          <td><?= htmlspecialchars($t['transfer_date'] ?? '') ?></td>
          <td><?= fmt($t['amount'] ?? 0) ?></td>
          <td><?= htmlspecialchars($t['note'] ?? '') ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<div class="box">
  <div style="font-weight:700; margin-bottom:6px;">المصاريف</div>
  <table>
    <thead>
      <tr><th>التاريخ</th><th>الشقة</th><th>المبلغ</th><th>مدفوع بواسطة</th><th>الوصف</th></tr>
    </thead>
    <tbody>
      <?php if (empty($expenses)): ?>
        <tr><td colspan="5" class="muted" style="text-align:center">لا يوجد</td></tr>
      <?php else: foreach($expenses as $e): ?>
        <tr>
          <td><?= htmlspecialchars($e['expense_date'] ?? '') ?></td>
          <td><?= htmlspecialchars($e['unit_no'] ?? '-') ?></td>
          <td><?= fmt($e['amount'] ?? 0) ?></td>
          <td><?= ($e['paid_by'] ?? '') === 'office' ? 'المكتب' : 'المالك' ?></td>
          <td><?= htmlspecialchars($e['description'] ?? '') ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

</body>
</html>
