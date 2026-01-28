<?php
$page_title = $page_title ?? 'التنبيهات';
$dueSoon = $dueSoon ?? [];
$overdue = $overdue ?? [];
$expiring = $expiring ?? [];
include APP_PATH . '/views/partials/layout_start.php';
?>

<div class="vz-page">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <div class="vz-page-title">التنبيهات</div>
      <div class="vz-subtitle small">قائمة جاهزة للتواصل السريع عبر واتساب</div>
    </div>
    <div class="d-flex gap-2">
      <a class="vz-btn" href="<?= h(base_url()) ?>/reports/expiring?days=30"><i class="ri-file-list-3-line me-1"></i> تقرير العقود</a>
      <a class="vz-btn" href="<?= h(base_url()) ?>/system/health"><i class="ri-shield-check-line me-1"></i> فحص النظام</a>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-12 col-xl-6">
      <div class="card vz-card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div class="fw-bold">أقساط متأخرة</div>
          <span class="badge text-bg-danger"><?= count($overdue) ?></span>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
              <thead>
                <tr>
                  <th>المستأجر</th>
                  <th>العمارة/الوحدة</th>
                  <th>الاستحقاق</th>
                  <th>المتبقي</th>
                  <th class="text-center">واتساب</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!count($overdue)): ?>
                  <tr><td colspan="5" class="text-center py-4 text-muted">لا يوجد</td></tr>
                <?php endif; ?>
                <?php foreach ($overdue as $r): ?>
                  <tr>
                    <td><?= h($r['tenant_name']) ?></td>
                    <td class="text-muted"><?= h($r['building_name']) ?> / <?= h($r['unit_no']) ?></td>
                    <td><?= h($r['due_date']) ?></td>
                    <td class="fw-bold text-danger"><?= number_format((float)$r['remaining_amount'],2) ?></td>
                    <td class="text-center">
                      <a class="btn btn-sm btn-success" target="_blank" href="<?= h($r['wa_link']) ?>"><i class="ri-whatsapp-line"></i></a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-xl-6">
      <div class="card vz-card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div class="fw-bold">أقساط مستحقة قريباً (7 أيام)</div>
          <span class="badge text-bg-warning"><?= count($dueSoon) ?></span>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
              <thead>
                <tr>
                  <th>المستأجر</th>
                  <th>العمارة/الوحدة</th>
                  <th>الاستحقاق</th>
                  <th>المتبقي</th>
                  <th class="text-center">واتساب</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!count($dueSoon)): ?>
                  <tr><td colspan="5" class="text-center py-4 text-muted">لا يوجد</td></tr>
                <?php endif; ?>
                <?php foreach ($dueSoon as $r): ?>
                  <tr>
                    <td><?= h($r['tenant_name']) ?></td>
                    <td class="text-muted"><?= h($r['building_name']) ?> / <?= h($r['unit_no']) ?></td>
                    <td><?= h($r['due_date']) ?></td>
                    <td class="fw-bold"><?= number_format((float)$r['remaining_amount'],2) ?></td>
                    <td class="text-center">
                      <a class="btn btn-sm btn-success" target="_blank" href="<?= h($r['wa_link']) ?>"><i class="ri-whatsapp-line"></i></a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card vz-card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div class="fw-bold">عقود قريبة من الانتهاء (30 يوم)</div>
          <span class="badge text-bg-info"><?= count($expiring) ?></span>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
              <thead>
                <tr>
                  <th>#</th>
                  <th>المستأجر</th>
                  <th>العمارة/الوحدة</th>
                  <th>نهاية العقد</th>
                  <th class="text-center">واتساب</th>
                  <th class="text-center">فتح العقد</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!count($expiring)): ?>
                  <tr><td colspan="6" class="text-center py-4 text-muted">لا يوجد</td></tr>
                <?php endif; ?>
                <?php foreach ($expiring as $r): ?>
                  <tr>
                    <td><?= (int)$r['occupancy_id'] ?></td>
                    <td><?= h($r['tenant_name']) ?></td>
                    <td class="text-muted"><?= h($r['building_name']) ?> / <?= h($r['unit_no']) ?></td>
                    <td class="fw-bold"><?= h($r['end_date']) ?></td>
                    <td class="text-center"><a class="btn btn-sm btn-success" target="_blank" href="<?= h($r['wa_link']) ?>"><i class="ri-whatsapp-line"></i></a></td>
                    <td class="text-center"><a class="btn btn-sm btn-primary" href="<?= h(base_url()) ?>/occupancies/show?id=<?= (int)$r['occupancy_id'] ?>"><i class="ri-external-link-line"></i></a></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include APP_PATH . '/views/partials/layout_end.php'; ?>
