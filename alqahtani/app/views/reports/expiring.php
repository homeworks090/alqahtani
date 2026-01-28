<?php
$days = (int)($days ?? 30);
$rows = $rows ?? [];
$page_title = $page_title ?? 'العقود القريبة من الانتهاء';
include APP_PATH . '/views/partials/layout_start.php';
?>

<div class="vz-page">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <div class="vz-page-title">العقود القريبة من الانتهاء</div>
      <div class="vz-subtitle small">قائمة العقود النشطة التي ستنتهي خلال <?= h($days) ?> يوم</div>
    </div>

    <form class="d-flex align-items-center gap-2" method="get" action="">
      <label class="small text-muted">الأيام</label>
      <input type="number" class="form-control" name="days" value="<?= h($days) ?>" style="width:110px" min="1" max="365" />
      <button class="btn btn-primary" type="submit"><i class="ri-filter-3-line me-1"></i>تحديث</button>
    </form>
  </div>

  <div class="card vz-card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle vz-datatable">
          <thead>
            <tr>
              <th>#</th>
              <th>نهاية العقد</th>
              <th>المستأجر</th>
              <th>العمارة</th>
              <th>الوحدة</th>
              <th>رقم العقد</th>
              <th>المالك</th>
              <th>إجراءات</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= h($r['occupancy_id'] ?? '') ?></td>
                <td><?= h($r['end_date'] ?? '') ?></td>
                <td><?= h($r['tenant_name'] ?? '') ?></td>
                <td><?= h($r['building_name'] ?? '') ?></td>
                <td><?= h($r['unit_no'] ?? '') ?></td>
                <td><?= h($r['official_contract_no'] ?? '') ?></td>
                <td><?= h($r['owner_name'] ?? '') ?></td>
                <td class="text-nowrap">
                  <a class="btn btn-sm btn-soft-secondary" href="<?= h(base_url()) ?>/occupancies/show?id=<?= (int)$r['occupancy_id'] ?>"><i class="ri-eye-line"></i></a>
                  <?php if (!empty($r['wa_url'])): ?>
                    <a class="btn btn-sm btn-success" target="_blank" href="<?= h($r['wa_url']) ?>"><i class="ri-whatsapp-line"></i> واتساب</a>
                  <?php else: ?>
                    <span class="badge text-bg-secondary">لا يوجد رقم</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php if (!count($rows)): ?>
        <div class="text-center text-muted py-4">لا توجد عقود قريبة من الانتهاء ضمن هذه الفترة.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include APP_PATH . '/views/partials/layout_end.php'; ?>
