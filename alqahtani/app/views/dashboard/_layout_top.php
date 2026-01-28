<?php
// app/views/dashboard/_layout_top.php
$today = $today ?? date('Y-m-d');
$title = $title ?? 'لوحة التحكم';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <style>
        /* Dashboard only: hide Velzon-lite topbar if injected */
    .vz-topbar, .vz-topbar-inner { display: none !important; height: 0 !important; }
body { background: #f6f7fb; }
    .table thead th { white-space: nowrap; }
    .muted-sm { font-size: .85rem; color: #6c757d; }
  </style>
</head>
<body class="vz-no-topbar">
  <div class="container py-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
      <div>
        <h4 class="mb-0"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h4>
        <div class="muted-sm">تاريخ اليوم: <?= htmlspecialchars($today, ENT_QUOTES, 'UTF-8') ?></div>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="/alqahtani/public/dashboard">الرجوع للوحة التحكم</a>
        <a class="btn btn-primary" href="/alqahtani/public/buildings">العمائر</a>
        <a class="btn btn-outline-primary" href="/alqahtani/public/settlements">التسويات</a>
      </div>
    </div>
