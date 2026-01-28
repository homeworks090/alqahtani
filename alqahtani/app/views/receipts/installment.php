<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/'); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>سند قبض</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <style>
    body { background: #f6f7fb; }
    .paper { max-width: 920px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 14px; box-shadow: 0 2px 18px rgba(0,0,0,.06); }
    .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
    .brand img { max-height: 70px; max-width: 180px; object-fit: contain; }
    @media print {
      body { background: #fff; }
      .no-print { display:none !important; }
      .paper { box-shadow:none; margin:0; border-radius:0; padding: 14px; }
      a { color: inherit; text-decoration: none; }
    }
  </style>

  <!-- Velzon-lite styles (lightweight) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-lite.css" rel="stylesheet">

</head>
<body class="vz-has-sidebar">
<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

<div class="paper">

  <!-- رأس السند: بيانات المكتب -->
  <div class="d-flex justify-content-between align-items-start gap-3">
    <div class="brand d-flex align-items-start gap-3">
      <?php if (!empty($office['logo_path'])): ?>
        <img src="<?= htmlspecialchars($office['logo_path']) ?>" alt="شعار المكتب">
      <?php endif; ?>
      <div>
        <h4 class="mb-1"><?= htmlspecialchars($office['office_name'] ?? 'مكتب القحطاني للعقارات') ?></h4>
        <?php if (!empty($office['address'])): ?>
          <div class="text-muted small"><?= nl2br(htmlspecialchars($office['address'])) ?></div>
        <?php endif; ?>
        <div class="d-flex flex-wrap gap-3 mt-1 small">
          <?php if (!empty($office['phone'])): ?>
            <div>الهاتف: <span class="mono"><?= htmlspecialchars($office['phone']) ?></span></div>
          <?php endif; ?>
          <?php if (!empty($office['whatsapp'])): ?>
            <div>واتساب: <span class="mono"><?= htmlspecialchars($office['whatsapp']) ?></span></div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="text-start">
      <div class="no-print d-flex gap-2 justify-content-end">
        <button class="btn btn-primary" onclick="window.print()">طباعة</button>
        <button class="btn btn-outline-secondary" onclick="window.close()">إغلاق</button>
      </div>
      <div class="mt-2">
        <div class="badge text-bg-light border">سند قبض</div>
        <div class="text-muted small mt-1">تاريخ الطباعة: <span class="mono"><?= date('Y-m-d') ?></span></div>
      </div>
    </div>
  </div>

  <hr/>

  <?php if (!empty($occ)): ?>
  <div class="row g-3">
    <div class="col-md-6">
      <div class="text-muted small">المستأجر</div>
      <div class="fw-bold"><?= htmlspecialchars($occ['tenant_name'] ?? '') ?></div>
      <div class="text-muted small mono"><?= htmlspecialchars($occ['tenant_phone'] ?? '') ?></div>
    </div>
    <div class="col-md-6">
      <div class="text-muted small">المالك</div>
      <div class="fw-bold"><?= htmlspecialchars($occ['owner_name'] ?? '') ?></div>
      <div class="text-muted small mono"><?= htmlspecialchars($occ['owner_phone'] ?? '') ?></div>
    </div>
  </div>

  <hr/>

  <div class="row g-3">
    <div class="col-md-6">
      <div class="text-muted small">العمارة</div>
      <div class="fw-semibold"><?= htmlspecialchars($occ['building_name'] ?? '') ?></div>
      <div class="text-muted small"><?= htmlspecialchars($occ['building_address'] ?? '') ?></div>
    </div>
    <div class="col-md-6">
      <div class="text-muted small">الشقة</div>
      <div class="fw-semibold mono"><?= htmlspecialchars($occ['unit_no'] ?? '') ?></div>
      <div class="text-muted small">الدور: <span class="mono"><?= htmlspecialchars($occ['floor'] ?? '-') ?></span></div>
    </div>
  </div>
  <?php endif; ?>

  <hr/>

  <!-- بيانات القسط -->
  <div class="row g-3">
    <div class="col-md-3">
      <div class="text-muted small">رقم القسط</div>
      <div class="fw-bold mono"><?= (int)($inst['installment_no'] ?? 0) ?></div>
    </div>
    <div class="col-md-3">
      <div class="text-muted small">تاريخ الاستحقاق</div>
      <div class="fw-semibold mono"><?= htmlspecialchars(($inst['due_date'] ?? '')) ?></div>
    </div>
    <div class="col-md-3">
      <div class="text-muted small">قيمة القسط</div>
      <div class="fw-semibold mono"><?= number_format((float)($inst['amount'] ?? 0),2) ?></div>
    </div>
    <div class="col-md-3">
      <div class="text-muted small">المتبقي</div>
      <div class="fw-semibold mono"><?= number_format((float)($inst['remaining_amount'] ?? 0),2) ?></div>
    </div>
  </div>

  <hr/>

  <!-- آخر تخصيص دفع لهذا القسط -->
  <h6 class="mb-2">آخر مبلغ مستلم لهذا القسط</h6>

  <?php if (!empty($allocation)): ?>
    <?php
      $paidAmount = (float)($allocation['allocated_amount'] ?? $allocation['amount'] ?? 0);
      $payId = (int)($allocation['payment_id'] ?? $allocation['id'] ?? 0);
      $payDate = (string)($allocation['payment_date'] ?? $allocation['created_at'] ?? '');
      $method = (string)($allocation['method'] ?? '');
      $receivedBy = (string)($allocation['received_by'] ?? '');
      $receiverParty = (string)($allocation['receiver_party'] ?? '');
      $notes = (string)($allocation['notes'] ?? $allocation['note'] ?? '');
    ?>
    <div class="row g-3">
      <div class="col-md-3">
        <div class="text-muted small">رقم الدفعة</div>
        <div class="fw-semibold mono">#<?= $payId ?></div>
      </div>
      <div class="col-md-3">
        <div class="text-muted small">تاريخ الدفع</div>
        <div class="fw-semibold mono"><?= htmlspecialchars($payDate) ?></div>
      </div>
      <div class="col-md-3">
        <div class="text-muted small">المبلغ المستلم</div>
        <div class="fw-semibold mono"><?= number_format($paidAmount,2) ?></div>
      </div>
      <div class="col-md-3">
        <div class="text-muted small">طريقة الدفع</div>
        <div class="fw-semibold"><?= htmlspecialchars($method) ?></div>
      </div>
    </div>

    <div class="row g-3 mt-1">
      <div class="col-md-6">
        <div class="text-muted small">جهة الاستلام</div>
        <div class="fw-semibold">
          <?= $receivedBy === 'owner' ? 'تم الاستلام لدى المالك' : 'تم الاستلام لدى المكتب' ?>
          <?php if ($receiverParty !== ''): ?>
            <span class="text-muted small">— <?= htmlspecialchars($receiverParty) ?></span>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-md-6">
        <?php if ($notes !== ''): ?>
          <div class="text-muted small">ملاحظة</div>
          <div class="fw-semibold"><?= htmlspecialchars($notes) ?></div>
        <?php endif; ?>
      </div>
    </div>

  <?php else: ?>
    <div class="alert alert-warning">لا توجد دفعات مسجلة لهذا القسط حتى الآن.</div>
  <?php endif; ?>

  <hr/>
  <div class="text-muted small">تم إصدار هذا السند من نظام إدارة العقارات.</div>

</div>
</body>
</html>
