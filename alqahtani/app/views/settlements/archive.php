<?php
// app/views/settlements/archive.php
// Patch v1.5.2: Settlement Locks Archive

$buildings = $buildings ?? [];
$locks = $locks ?? [];
$buildingId = (int)($buildingId ?? 0);
$status = $status ?? 'locked';

$base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>أرشيف التسويات</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-lite.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <style>
    body{background:#f6f7fb}
    .card{border:0;border-radius:14px;box-shadow:0 6px 20px rgba(0,0,0,.06)}
    .badge{font-weight:600}
  </style>
</head>
<body class="p-3 p-md-4 vz-has-sidebar">

<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

<div class="container">
  <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
    <div>
      <h3 class="mb-1">أرشيف التسويات</h3>
      <div class="text-muted">التسويات التي تم إقفالها (مع حفظ سجل القفل)</div>
    </div>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/settlements"><i class="bi bi-arrow-right"></i> رجوع</a>
    </div>
  </div>

  <div class="card p-3 mb-3">
    <form method="get" class="row g-2 align-items-end" action="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/settlements/archive">
      <div class="col-md-5">
        <label class="form-label">تصفية حسب العمارة</label>
        <select class="form-select" name="building_id">
          <option value="0">كل العمائر</option>
          <?php foreach ($buildings as $b): ?>
            <option value="<?= (int)$b['id'] ?>" <?= ((int)$b['id'] === $buildingId) ? 'selected' : '' ?>>
              <?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">الحالة</label>
        <select class="form-select" name="status">
          <option value="locked" <?= $status==='locked'?'selected':'' ?>>مقفلة فقط</option>
          <option value="all" <?= $status==='all'?'selected':'' ?>>الكل (مقفلة + مفكوكة)</option>
        </select>
      </div>
      <div class="col-md-3 d-grid">
        <button class="btn btn-primary"><i class="bi bi-funnel"></i> تطبيق</button>
      </div>
    </form>
  </div>

  <div class="card p-3">
    <div class="table-responsive">
      <table id="locksTable" class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>العمارة</th>
            <th>الفترة</th>
            <th>الحالة</th>
            <th>تاريخ الإقفال</th>
            <th>ملاحظة</th>
            <th class="text-end">إجراءات</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($locks as $row): ?>
            <?php
              $isLocked = ((int)($row['is_locked'] ?? 0) === 1);
              $periodFrom = $row['period_from'] ?? '';
              $periodTo = $row['period_to'] ?? '';
              $bid = (int)($row['building_id'] ?? 0);
            ?>
            <tr>
              <td><?= (int)$row['id'] ?></td>
              <td>
                <div class="fw-semibold"><?= htmlspecialchars($row['building_name'] ?? ('#'.$bid), ENT_QUOTES, 'UTF-8') ?></div>
                <div class="text-muted small">ID: <?= $bid ?></div>
              </td>
              <td>
                <span class="fw-semibold"><?= htmlspecialchars($periodFrom, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="text-muted">→</span>
                <span class="fw-semibold"><?= htmlspecialchars($periodTo, ENT_QUOTES, 'UTF-8') ?></span>
              </td>
              <td>
                <?php if ($isLocked): ?>
                  <span class="badge text-bg-danger"><i class="bi bi-lock-fill"></i> مقفلة</span>
                <?php else: ?>
                  <span class="badge text-bg-secondary"><i class="bi bi-unlock"></i> مفكوكة</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($row['locked_at'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-muted small"><?= htmlspecialchars($row['note'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/settlements/details?building_id=<?= $bid ?>&from=<?= htmlspecialchars($periodFrom, ENT_QUOTES, 'UTF-8') ?>&to=<?= htmlspecialchars($periodTo, ENT_QUOTES, 'UTF-8') ?>">
                  <i class="bi bi-eye"></i> عرض
                </a>
                <a class="btn btn-sm btn-primary" target="_blank" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/settlements/print?building_id=<?= $bid ?>&from=<?= htmlspecialchars($periodFrom, ENT_QUOTES, 'UTF-8') ?>&to=<?= htmlspecialchars($periodTo, ENT_QUOTES, 'UTF-8') ?>">
                  <i class="bi bi-printer"></i> طباعة
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function(){
    const el = document.getElementById('locksTable');
    if(!el) return;
    $('#locksTable').DataTable({
      pageLength: 25,
      order: [[4,'desc']],
      language: {
        url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/ar.json'
      }
    });
  });
</script>
</body>
</html>
