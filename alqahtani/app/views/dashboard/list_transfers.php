<?php
// app/views/dashboard/list_transfers.php
$page_title = 'تحويلات تحتاج توثيق/توزيع';
$base = function_exists('base_url') ? base_url() : rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
$breadcrumbs = [
  ['label' => 'لوحة التحكم', 'href' => $base.'/'],
  ['label' => 'تحويلات تحتاج معالجة'],
];

$today = $today ?? date('Y-m-d');
$data = $rows ?? ['count'=>0,'rows'=>[]];
function fmt_money($n): string { return number_format((float)$n, 2); }

include APP_PATH . '/views/partials/layout_start.php';
?>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <div class="fw-bold">تحويلات تحتاج توزيع</div>
    <span class="badge" style="background:#6f42c1;">
      <?= (int)($data['count'] ?? 0) ?>
    </span>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>تاريخ</th>
            <th>العمارة</th>
            <th>المالك</th>
            <th>مبلغ التحويل</th>
            <th>موزع</th>
            <th>متبقي</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($data['rows'])): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">لا توجد تحويلات تحتاج توزيع ✅</td></tr>
        <?php else: foreach ($data['rows'] as $r): ?>
          <tr>
            <td><?= htmlspecialchars((string)($r['transfer_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($r['building_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($r['owner_name'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= fmt_money($r['transfer_amount'] ?? 0) ?></td>
            <td><?= fmt_money($r['allocated_amount'] ?? 0) ?></td>
            <td class="fw-bold" style="color:#6f42c1;">
              <?= fmt_money($r['remaining_amount'] ?? 0) ?>
            </td>
            <td class="text-nowrap">
              <a class="btn btn-sm btn-outline-primary" href="<?= h($base) ?>/settlements/details?building_id=<?= (int)($r['building_id'] ?? 0) ?>&from=<?= htmlspecialchars(date('Y-m-01'), ENT_QUOTES, 'UTF-8') ?>&to=<?= htmlspecialchars($today, ENT_QUOTES, 'UTF-8') ?>#transfers">فتح التسوية</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include APP_PATH . '/views/partials/layout_end.php'; ?>
