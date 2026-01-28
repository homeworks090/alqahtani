<?php
// app/views/settlements/index.php
$buildings = $buildings ?? [];
$base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<title>التسويات</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f6f7fb}
.card{border:0;border-radius:14px;box-shadow:0 6px 20px rgba(0,0,0,.06)}
</style>

  <!-- Velzon-lite styles (lightweight) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-lite.css" rel="stylesheet">

</head>
<body class="p-4 vz-has-sidebar">
<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

<div class="container">
  <div class="card p-4">
    <h4 class="mb-3">التسويات</h4>
    <form method="get" action="/alqahtani/public/settlements/details">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">العمارة</label>
          <select name="building_id" class="form-select" required>
            <option value="">اختر العمارة</option>
            <?php foreach($buildings as $b): ?>
              <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">من تاريخ</label>
          <input type="date" name="from" class="form-control" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">إلى تاريخ</label>
          <input type="date" name="to" class="form-control" required>
        </div>
        <div class="col-md-2 d-flex align-items-end">
          <button class="btn btn-primary w-100">عرض التسوية</button>
        </div>
      </div>
    </form>
  </div>
</div>
</body>
</html>
