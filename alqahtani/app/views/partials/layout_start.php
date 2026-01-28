<?php
// Velzon-lite Layout (RTL) - Light + Dark ready
// Usage:
//   $page_title = '...';
//   include APP_PATH . '/views/partials/layout_start.php';
//   ... page content ...
//   include APP_PATH . '/views/partials/layout_end.php';

$page_title = $page_title ?? ($title ?? 'إدارة الأملاك');

if (!function_exists('vz_active')) {
  function vz_active(string $needle): bool {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    return (strpos($uri, $needle) !== false);
  }
}

$base = function_exists('base_url') ? base_url() : rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= h($page_title) ?></title>
  <?php @include APP_PATH . '/views/partials/velzon_lite_head.php'; ?>
</head>
<body class="vz-has-sidebar">

<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

<main class="vz-main">
  <div class="vz-container">
