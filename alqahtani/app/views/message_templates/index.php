<?php
$templates = $templates ?? [];
$page_title = $page_title ?? 'قوالب رسائل واتساب';
include APP_PATH . '/views/partials/layout_start.php';
?>

<div class="vz-page">
  <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
    <div>
      <div class="vz-page-title">قوالب رسائل واتساب</div>
      <div class="vz-subtitle small">قوالب جاهزة للرسائل. يمكن تعديلها عبر SQL حالياً (سنعمل صفحة تعديل لاحقاً).</div>
    </div>
    <a class="btn btn-outline-secondary" href="<?= h(base_url()) ?>/system/health"><i class="ri-shield-check-line me-1"></i> فحص النظام</a>
  </div>

  <div class="row g-3">
    <?php foreach ($templates as $t): ?>
      <div class="col-12 col-lg-6">
        <div class="card vz-card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="fw-bold mb-1"><?= h($t['title'] ?? '') ?></div>
                <div class="text-muted small">المفتاح: <code><?= h($t['template_key'] ?? '') ?></code></div>
              </div>
            </div>
            <hr />
            <pre class="mb-0" style="white-space:pre-wrap; font-family:inherit;"><?= h($t['body'] ?? '') ?></pre>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <?php if (!count($templates)): ?>
      <div class="col-12">
        <div class="alert alert-warning">لا توجد قوالب. نفّذ ملف sql_patch_v1.5.0.sql لإضافتها.</div>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include APP_PATH . '/views/partials/layout_end.php'; ?>
