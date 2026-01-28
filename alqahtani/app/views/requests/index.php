<?php
$rows = $rows ?? [];
$status = $status ?? '';
$base = function_exists('base_url') ? base_url() : rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>الطلبات</title>
  <?php @include APP_PATH . '/views/partials/velzon_lite_head.php'; ?>
</head>
<body class="vz-has-sidebar">
  <?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
  <?php $page_title='الطلبات'; $breadcrumbs=[['label'=>'لوحة التحكم','href'=>$base.'/'],['label'=>'الطلبات']]; @include APP_PATH . '/views/partials/topbar.php'; ?>
  <div class="container py-4">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
      <div>
        <div class="vz-page-title h4 mb-0">طلبات المستأجرين</div>
        <div class="vz-subtitle small">متابعة طلبات الصيانة والاستفسارات</div>
      </div>
      <form class="d-flex gap-2" method="get" action="<?= h($base) ?>/requests">
        <select class="form-select" name="status" style="max-width:220px">
          <option value="" <?php echo $status===''?'selected':''; ?>>الكل</option>
          <option value="new" <?php echo $status==='new'?'selected':''; ?>>جديد</option>
          <option value="in_progress" <?php echo $status==='in_progress'?'selected':''; ?>>قيد المعالجة</option>
          <option value="resolved" <?php echo $status==='resolved'?'selected':''; ?>>تم الحل</option>
          <option value="closed" <?php echo $status==='closed'?'selected':''; ?>>مغلق</option>
        </select>
        <button class="btn btn-primary">تصفية</button>
      </form>
    </div>

    <div class="vz-table">
      <div class="table-responsive">
        <table class="table align-middle vz-datatable">
          <thead><tr><th>#</th><th>المستأجر</th><th>العمارة/الوحدة</th><th>التصنيف</th><th>الأولوية</th><th>الحالة</th><th>التاريخ</th><th></th></tr></thead>
          <tbody>
            <?php if(empty($rows)): ?>
              <tr><td colspan="8" class="text-center text-muted py-4">لا يوجد</td></tr>
            <?php else: foreach($rows as $r): ?>
              <tr>
                <td><?php echo (int)($r['id'] ?? 0); ?></td>
                <td><?php echo h($r['tenant_name'] ?? '—'); ?></td>
                <td><?php echo h(($r['building_name'] ?? '—') . ' / ' . ($r['unit_no'] ?? '—')); ?></td>
                <td><?php echo h($r['category'] ?? '—'); ?></td>
                <td><?php echo h($r['priority'] ?? '—'); ?></td>
                <td><?php echo h($r['status'] ?? '—'); ?></td>
                <td><?php echo h($r['created_at'] ?? '—'); ?></td>
                <td><a class="btn btn-sm btn-outline-primary" href="<?= h($base) ?>/requests/show?id=<?php echo (int)$r['id']; ?>">فتح</a></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <?php @include APP_PATH . '/views/partials/velzon_lite_bottom.php'; ?>
</body>
</html>
