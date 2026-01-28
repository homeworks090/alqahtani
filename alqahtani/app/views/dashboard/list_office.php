<?php
// app/views/dashboard/list_office.php
$page_title = 'تحصيلات عند المكتب (غير محوّلة)';
$base = function_exists('base_url') ? base_url() : rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
$breadcrumbs = [
  ['label' => 'لوحة التحكم', 'href' => $base.'/'],
  ['label' => 'تحصيلات عند المكتب'],
];

$today = $today ?? date('Y-m-d');

$data = $rows ?? ['outstanding_total'=>0,'rows'=>[]];
function fmt_money($n): string { return number_format((float)$n, 2); }

include APP_PATH . '/views/partials/layout_start.php';
?>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div class="fw-bold">أموال عند المكتب (غير محولة)</div>
    <span class="badge text-bg-primary"><?= fmt_money($data['outstanding_total'] ?? 0) ?> ريال</span>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>تاريخ</th>
            <th>المستأجر</th>
            <th>العقار</th>
            <th>إجمالي الدفعة (مخصص)</th>
            <th>محول</th>
            <th>المتبقي</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($data['rows'])): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">لا توجد أموال غير محولة ✅</td></tr>
        <?php else: foreach ($data['rows'] as $r): ?>
          <tr>
            <td><?= htmlspecialchars((string)($r['payment_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($r['tenant_name'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <div class="fw-semibold"><?= htmlspecialchars((string)($r['building_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
              <div class="muted-sm">شقة: <?= htmlspecialchars((string)($r['unit_no'] ?? ''), ENT_QUOTES, 'UTF-8') ?> — المالك: <?= htmlspecialchars((string)($r['owner_name'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></div>
            </td>
            <td><?= fmt_money($r['total_allocated'] ?? 0) ?></td>
            <td><?= fmt_money($r['transferred_amount'] ?? 0) ?></td>
            <td class="fw-bold text-primary"><?= fmt_money($r['outstanding_amount'] ?? 0) ?></td>
            <td class="text-nowrap">
              <a class="btn btn-sm btn-outline-primary" href="<?= h($base) ?>/occupancies/show?id=<?= (int)($r['occupancy_id'] ?? 0) ?>">فتح العقد</a>
              <a class="btn btn-sm btn-outline-secondary" href="<?= h($base) ?>/settlements/details?building_id=<?= (int)($r['building_id'] ?? 0) ?>&from=<?= htmlspecialchars(date('Y-m-01'), ENT_QUOTES, 'UTF-8') ?>&to=<?= htmlspecialchars($today, ENT_QUOTES, 'UTF-8') ?>">تسوية العمارة</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include APP_PATH . '/views/partials/layout_end.php'; ?>
