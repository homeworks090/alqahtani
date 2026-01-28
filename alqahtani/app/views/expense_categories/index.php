<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/'); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>تصنيفات المصاريف</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body { background: #f5f7fb; }
    .card-soft { border: 0; box-shadow: 0 2px 18px rgba(0,0,0,.06); border-radius: 14px; }
    .small-muted { color: #6c757d; font-size: .9rem; }
    .badge-pill { border-radius: 999px; padding: .35rem .6rem; }
    .table thead th { white-space: nowrap; }
  </style>

  <!-- Velzon-lite styles (lightweight) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-lite.css" rel="stylesheet">

</head>
<body class="vz-has-sidebar">
<?php @include APP_PATH . '/views/partials/sidebar.php'; ?>
<?php @include APP_PATH . '/views/partials/topbar.php'; ?>

  <div class="container py-4">

    <div class="d-flex align-items-center justify-content-between mb-3">
      <div>
        <h3 class="mb-0">تصنيفات المصاريف</h3>
        <div class="small-muted">إضافة/تعديل عبر مودالات (بدون نموذج ظاهر)</div>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="/alqahtani/public/expenses">رجوع</a>
        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addModal">+ إضافة تصنيف</button>
      </div>
    </div>

    <?php if (!empty($_GET['saved'])): ?>
      <div class="alert alert-success card-soft">تم الحفظ بنجاح.</div>
    <?php elseif (!empty($_GET['deleted'])): ?>
      <div class="alert alert-success card-soft">تم الحذف بنجاح.</div>
    <?php elseif (!empty($_GET['err'])): ?>
      <div class="alert alert-danger card-soft">تأكد من إدخال الاسم بشكل صحيح.</div>
    <?php endif; ?>

    <div class="card card-soft">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th style="width:70px">#</th>
                <th>الاسم</th>
                <th style="width:120px">الترتيب</th>
                <th style="width:120px">مفعل</th>
                <th style="width:220px">إجراءات</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($categories)): ?>
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">لا توجد تصنيفات</td>
                </tr>
              <?php else: ?>
                <?php foreach ($categories as $c): ?>
                  <tr>
                    <td><?= (int)$c['id'] ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($c['name']) ?></td>
                    <td><?= (int)$c['sort_order'] ?></td>
                    <td>
                      <?php if ((int)$c['is_active'] === 1): ?>
                        <span class="badge text-bg-success badge-pill">مفعل</span>
                      <?php else: ?>
                        <span class="badge text-bg-secondary badge-pill">موقوف</span>
                      <?php endif; ?>
                    </td>
                    <td class="d-flex gap-2">
                      <button
                        class="btn btn-outline-primary btn-sm"
                        type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#editModal"
                        data-id="<?= (int)$c['id'] ?>"
                        data-name="<?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>"
                        data-sort="<?= (int)$c['sort_order'] ?>"
                        data-active="<?= (int)$c['is_active'] ?>"
                      >تعديل</button>

                      <button
                        class="btn btn-outline-danger btn-sm"
                        type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteModal"
                        data-id="<?= (int)$c['id'] ?>"
                        data-name="<?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>"
                      >حذف</button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>

  <!-- Add Modal -->
  <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="post" action="/alqahtani/public/expenseCategories/store">
          <div class="modal-header">
            <h5 class="modal-title">إضافة تصنيف</h5>
            <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">الاسم</label>
              <input type="text" class="form-control" name="name" required>
            </div>
            <div class="mb-3">
              <label class="form-label">الترتيب</label>
              <input type="number" class="form-control" name="sort_order" value="0">
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_active" id="addActive" checked>
              <label class="form-check-label" for="addActive">مفعل</label>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">إلغاء</button>
            <button class="btn btn-primary" type="submit">حفظ</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="post" action="/alqahtani/public/expenseCategories/update">
          <input type="hidden" name="id" id="editId">
          <div class="modal-header">
            <h5 class="modal-title">تعديل تصنيف</h5>
            <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">الاسم</label>
              <input type="text" class="form-control" name="name" id="editName" required>
            </div>
            <div class="mb-3">
              <label class="form-label">الترتيب</label>
              <input type="number" class="form-control" name="sort_order" id="editSort" value="0">
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_active" id="editActive">
              <label class="form-check-label" for="editActive">مفعل</label>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">إلغاء</button>
            <button class="btn btn-primary" type="submit">حفظ التعديل</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Delete Modal -->
  <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="post" action="/alqahtani/public/expenseCategories/delete">
          <input type="hidden" name="id" id="deleteId">
          <div class="modal-header">
            <h5 class="modal-title">حذف تصنيف</h5>
            <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            هل أنت متأكد من حذف التصنيف: <span class="fw-bold" id="deleteName"></span> ؟
            <div class="small text-muted mt-2">سيتم حذف التصنيف فقط (لا يتم حذف المصاريف السابقة).</div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">إلغاء</button>
            <button class="btn btn-danger" type="submit">حذف</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    const editModal = document.getElementById('editModal');
    editModal?.addEventListener('show.bs.modal', function (event) {
      const btn = event.relatedTarget;
      document.getElementById('editId').value = btn.getAttribute('data-id');
      document.getElementById('editName').value = btn.getAttribute('data-name');
      document.getElementById('editSort').value = btn.getAttribute('data-sort');
      document.getElementById('editActive').checked = (btn.getAttribute('data-active') === '1');
    });

    const deleteModal = document.getElementById('deleteModal');
    deleteModal?.addEventListener('show.bs.modal', function (event) {
      const btn = event.relatedTarget;
      document.getElementById('deleteId').value = btn.getAttribute('data-id');
      document.getElementById('deleteName').textContent = btn.getAttribute('data-name');
    });
  </script>
</body>
</html>