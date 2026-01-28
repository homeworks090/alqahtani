<?php
// app/views/whatsapp/message.php
$msg = $msg ?? '';
$base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>رسالة واتساب</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#f6f7fb}
    .card{border:0;border-radius:14px;box-shadow:0 6px 20px rgba(0,0,0,.06)}
    textarea{direction:rtl}
  </style>

  <!-- Velzon-lite styles (lightweight) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-lite.css" rel="stylesheet">

</head>
<body class="p-3 p-md-4 vz-has-sidebar">
<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

<div class="container">
  <div class="card p-3 p-md-4">
    <h5 class="mb-3">لا يوجد رقم واتساب للمستأجر</h5>
    <p class="text-muted mb-2">انسخ الرسالة أدناه وأرسلها يدويًا:</p>
    <textarea class="form-control" rows="10" readonly><?php echo htmlspecialchars($msg); ?></textarea>
    <div class="d-flex justify-content-end gap-2 mt-3">
      <a class="btn btn-outline-secondary" href="javascript:history.back()">رجوع</a>
      <button class="btn btn-primary" onclick="navigator.clipboard.writeText(document.querySelector('textarea').value)">نسخ</button>
    </div>
  </div>
</div>
</body>
</html>
