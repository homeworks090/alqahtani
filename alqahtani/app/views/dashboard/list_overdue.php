<?php
// app/views/dashboard/list_overdue.php
$page_title = 'أقساط متأخرة';
$base = function_exists('base_url') ? base_url() : rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
$breadcrumbs = [
  ['label' => 'لوحة التحكم', 'href' => $base.'/'],
  ['label' => 'أقساط متأخرة'],
];

$data = $rows ?? ['count'=>0,'rows'=>[]];
function fmt_money($n): string { return number_format((float)$n, 2); }

include APP_PATH . '/views/partials/layout_start.php';
?>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <div class="fw-bold">أقساط متأخرة</div>
    <span class="badge text-bg-danger"><?= (int)($data['count'] ?? 0) ?></span>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>القسط</th>
            <th>الاستحقاق</th>
            <th>المستأجر</th>
            <th>العقار</th>
            <th>المتبقي</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($data['rows'])): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">لا توجد أقساط متأخرة ✅</td></tr>
        <?php else: foreach ($data['rows'] as $r): ?>
          <tr>
            <td>#<?= (int)($r['installment_no'] ?? 0) ?></td>
            <td><?= htmlspecialchars((string)($r['due_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)($r['tenant_name'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <div class="fw-semibold"><?= htmlspecialchars((string)($r['building_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
              <div class="muted-sm">شقة: <?= htmlspecialchars((string)($r['unit_no'] ?? ''), ENT_QUOTES, 'UTF-8') ?> — المالك: <?= htmlspecialchars((string)($r['owner_name'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></div>
            </td>
            <td class="fw-bold text-danger"><?= fmt_money($r['remaining_amount'] ?? 0) ?></td>
            <td class="text-nowrap">
              <a class="btn btn-sm btn-outline-primary" href="<?= h($base) ?>/occupancies/show?id=<?= (int)($r['occupancy_id'] ?? 0) ?>">فتح العقد</a>
              <a class="btn btn-sm btn-outline-secondary" href="<?= h($base) ?>/receipts/installment?installment_id=<?= (int)($r['installment_id'] ?? 0) ?>">سند</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include APP_PATH . '/views/partials/layout_end.php'; ?>
