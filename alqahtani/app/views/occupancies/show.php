<?php
// app/views/occupancies/show.php

$page_title = 'تفاصيل العقد / الإشغال';
$base = function_exists('base_url') ? base_url() : rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
$breadcrumbs = [
  ['label' => 'لوحة التحكم', 'href' => $base.'/'],
  ['label' => 'الشقق / الوحدات', 'href' => $base.'/units'],
  ['label' => 'تفاصيل العقد'],
];

$occId = (int)($occ['occupancy_id'] ?? ($_GET['id'] ?? 0));
$tab = $tab ?? ($_GET['tab'] ?? 'installments');

$tenantToken = (string)($occ['tenant_token'] ?? '');
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$absoluteBase = $scheme . '://' . $host . $base;
$portalLinkAbs = $tenantToken ? ($absoluteBase . '/tenant/enter?t=' . $tenantToken) : '';

function fmt_money($n): string { return number_format((float)$n, 2); }

include APP_PATH . '/views/partials/layout_start.php';
?>

<div class="row g-3">
  <div class="col-12">
    <div class="alert alert-light border d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-radius:12px;">
      <div>
        <div class="fw-bold">بوابة المستأجر</div>
        <div class="text-muted small">رابط خاص لهذا العقد (Token). يمكنك تجديده متى ما احتجت.</div>
        <?php if ($portalLinkAbs): ?>
          <div class="d-flex flex-wrap gap-2 align-items-center mt-2">
            <input class="form-control" style="max-width:520px" readonly value="<?= h($portalLinkAbs) ?>">
            <button type="button" class="btn btn-outline-secondary" onclick="navigator.clipboard.writeText('<?= h($portalLinkAbs) ?>')">نسخ</button>
            <a class="btn btn-success" target="_blank" href="https://wa.me/?text=<?= urlencode($portalLinkAbs) ?>">واتساب</a>
          </div>
        <?php else: ?>
          <div class="text-muted small mt-2">لم يتم توليد رابط بعد.</div>
        <?php endif; ?>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-primary" href="<?= h($base) ?>/occupancies/show?id=<?= $occId ?>&regen=1">توليد رابط جديد</a>
        <a class="btn btn-outline-dark" target="_blank" href="<?= h($base) ?>/occupancies/ledgerPrint?id=<?= $occId ?>">طباعة كشف الحساب</a>
      </div>
    </div>
  </div>

  <!-- يمين: بيانات العقد -->
  <div class="col-12 col-xl-4">
    <div class="card border-0 shadow-sm" style="border-radius:14px;">
      <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-3">
          <div class="avatar-sm rounded-circle bg-light d-flex align-items-center justify-content-center fw-bold"><?= h(mb_substr((string)($occ['tenant_name'] ?? 'م'), 0, 1)) ?></div>
          <div>
            <div class="fw-bold"><?= h($occ['tenant_name'] ?? '—') ?></div>
            <div class="text-muted small">المستأجر</div>
          </div>
        </div>

        <div class="row g-2 small">
          <div class="col-6 text-muted">العقد الرسمي</div>
          <div class="col-6 fw-semibold text-end"><?= h($occ['official_contract_no'] ?? '—') ?></div>

          <div class="col-6 text-muted">العمارة</div>
          <div class="col-6 fw-semibold text-end"><?= h($occ['building_name'] ?? '—') ?></div>

          <div class="col-6 text-muted">الشقة</div>
          <div class="col-6 fw-semibold text-end"><?= h($occ['unit_no'] ?? '—') ?></div>

          <div class="col-6 text-muted">المالك</div>
          <div class="col-6 fw-semibold text-end"><?= h($occ['owner_name'] ?? '—') ?></div>

          <div class="col-6 text-muted">بداية</div>
          <div class="col-6 fw-semibold text-end"><?= h($occ['start_date'] ?? '—') ?></div>

          <div class="col-6 text-muted">نهاية</div>
          <div class="col-6 fw-semibold text-end"><?= h($occ['end_date'] ?? '—') ?></div>

          <div class="col-6 text-muted">الإيجار</div>
          <div class="col-6 fw-bold text-end"><?= fmt_money($occ['rent_amount'] ?? 0) ?></div>

          <div class="col-6 text-muted">نسبة العمارة</div>
          <div class="col-6 fw-semibold text-end"><?= fmt_money($occ['commission_percent'] ?? 0) ?>%</div>
        </div>

        <hr>

        <?php if (!empty($occ['tenant_phone'])): ?>
          <a class="btn btn-success w-100" target="_blank" href="https://wa.me/<?= preg_replace('/\D+/', '', (string)$occ['tenant_phone']) ?>">مراسلة المستأجر (واتساب)</a>
        <?php else: ?>
          <div class="text-muted small">رقم المستأجر غير موجود.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- يسار: الأقساط / كشف الحساب -->
  <div class="col-12 col-xl-8">
    <div class="card border-0 shadow-sm" style="border-radius:14px;">
      <div class="card-body">
        <ul class="nav nav-tabs mb-3">
          <li class="nav-item">
            <a class="nav-link <?= $tab==='installments'?'active':'' ?>" href="<?= h($base) ?>/occupancies/show?id=<?= $occId ?>&tab=installments">الأقساط</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $tab==='ledger'?'active':'' ?>" href="<?= h($base) ?>/occupancies/show?id=<?= $occId ?>&tab=ledger">كشف الحساب</a>
          </li>
        </ul>

        <?php if ($tab === 'ledger'): ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>التاريخ</th>
                  <th>النوع</th>
                  <th>الوصف</th>
                  <th class="text-end">مدين</th>
                  <th class="text-end">دائن</th>
                </tr>
              </thead>
              <tbody>
              <?php if (empty($ledger)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">لا يوجد بيانات</td></tr>
              <?php else: foreach ($ledger as $row): ?>
                <tr>
                  <td><?= h($row['date'] ?? '') ?></td>
                  <td><?= h($row['type'] ?? '') ?></td>
                  <td><?= h($row['description'] ?? '') ?></td>
                  <td class="text-end"><?= fmt_money($row['debit'] ?? 0) ?></td>
                  <td class="text-end"><?= fmt_money($row['credit'] ?? 0) ?></td>
                </tr>
              <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>تاريخ الاستحقاق</th>
                  <th class="text-end">المبلغ</th>
                  <th class="text-end">المدفوع</th>
                  <th class="text-end">المتبقي</th>
                  <th>الحالة</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
              <?php if (empty($installments)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">لا يوجد أقساط</td></tr>
              <?php else: foreach ($installments as $r):
                $remaining = (float)($r['remaining_amount'] ?? 0);
                $status = (string)($r['status'] ?? 'unpaid');
                $badge = $status==='paid' ? 'success' : ($remaining>0 && (string)($r['due_date'] ?? '') < date('Y-m-d') ? 'danger':'secondary');
              ?>
                <tr>
                  <td><?= (int)($r['installment_no'] ?? 0) ?></td>
                  <td><?= h($r['due_date'] ?? '') ?></td>
                  <td class="text-end"><?= fmt_money($r['amount'] ?? 0) ?></td>
                  <td class="text-end"><?= fmt_money($r['paid_amount'] ?? 0) ?></td>
                  <td class="text-end fw-semibold"><?= fmt_money($remaining) ?></td>
                  <td><span class="badge text-bg-<?= $badge ?>"><?= h($status==='paid'?'مدفوع':($remaining<=0?'مغلق':'غير مسدد')) ?></span></td>
                  <td class="text-nowrap">
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#payModal" data-installment-id="<?= (int)($r['installment_id'] ?? 0) ?>" data-remaining="<?= fmt_money($remaining) ?>">سداد</button>
                    <a class="btn btn-sm btn-outline-secondary" target="_blank" href="<?= h($base) ?>/receipts/installment?installment_id=<?= (int)($r['installment_id'] ?? 0) ?>">سند</a>
                  </td>
                </tr>
              <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Modal: سداد -->
<div class="modal fade" id="payModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="<?= h($base) ?>/payments/create">
      <div class="modal-header">
        <h5 class="modal-title">سداد قسط</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="occupancy_id" value="<?= $occId ?>">
        <input type="hidden" name="installment_id" id="pay_installment_id" value="">
        <div class="mb-2">
          <label class="form-label">المبلغ</label>
          <input type="number" step="0.01" min="0" class="form-control" name="amount" id="pay_amount" required>
          <div class="text-muted small mt-1">المتبقي: <span id="pay_remaining">0.00</span></div>
        </div>
        <div class="mb-2">
          <label class="form-label">طريقة السداد</label>
          <select class="form-select" name="method">
            <option value="cash">نقداً</option>
            <option value="bank_transfer">حوالة بنكية</option>
            <option value="ejar">منصة إيجار</option>
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label">الجهة المستلمة</label>
          <select class="form-select" name="received_by">
            <option value="office">المكتب</option>
            <option value="owner">المالك</option>
          </select>
        </div>
        <div>
          <label class="form-label">ملاحظات</label>
          <input class="form-control" name="notes" placeholder="اختياري">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
        <button type="submit" class="btn btn-primary">حفظ السداد</button>
      </div>
    </form>
  </div>
</div>

<script>
document.getElementById('payModal')?.addEventListener('show.bs.modal', function (event) {
  const btn = event.relatedTarget;
  if (!btn) return;
  const instId = btn.getAttribute('data-installment-id') || '';
  const remaining = btn.getAttribute('data-remaining') || '0.00';
  document.getElementById('pay_installment_id').value = instId;
  document.getElementById('pay_remaining').textContent = remaining;
  document.getElementById('pay_amount').value = remaining;
});
</script>

<?php include APP_PATH . '/views/partials/layout_end.php'; ?>
