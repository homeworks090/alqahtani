<?php
// Lightweight sidebar (Velzon-inspired) - RTL
// حساب مسار الأساس تلقائياً (يدعم تشغيل المشروع داخل مجلد فرعي مثل /alqahtani/public)
$base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
// لو كان المشروع على جذر الدومين سيصبح $base = "" وهذا صحيح للروابط
$uri  = $_SERVER['REQUEST_URI'] ?? '';

function vz_active_href(string $href, string $uri): bool {
  $path = parse_url($uri, PHP_URL_PATH) ?? '';
  $path = rtrim($path, '/');
  $href = rtrim($href, '/');

  // Dashboard '/' case
  if ($href === $GLOBALS['base'] || $href === $GLOBALS['base'].'/') {
    return ($path === $GLOBALS['base']) || ($path === $GLOBALS['base'].'/') || ($path === $GLOBALS['base'].'/dashboard');
  }

  return (strpos($path, $href) === 0);
}

$items = [
  'MENU' => [
    ['href' => $base.'/',            'icon' => 'ri-dashboard-2-line', 'label' => 'لوحة التحكم'],
    ['href' => $base.'/requests',    'icon' => 'ri-ticket-2-line',    'label' => 'الطلبات (تذاكر)'],
  ],
  'العقار' => [
    ['href' => $base.'/buildings',   'icon' => 'ri-building-4-line',  'label' => 'العمائر'],
    ['href' => $base.'/buildings',   'icon' => 'ri-home-6-line',      'label' => 'الشقق / الوحدات'],
  ],
  'المالية' => [
    ['href' => $base.'/settlements', 'icon' => 'ri-receipt-line',      'label' => 'التسويات'],
    ['href' => $base.'/settlements/archive', 'icon' => 'ri-archive-line', 'label' => 'أرشيف التسويات'],
    ['href' => $base.'/expenses',    'icon' => 'ri-money-dollar-circle-line', 'label' => 'المصاريف'],
  ],
  'التقارير' => [
    ['href' => $base.'/reports/expiring', 'icon' => 'ri-file-chart-line', 'label' => 'عقود تنتهي قريباً'],
    ['href' => $base.'/reminders',        'icon' => 'ri-notification-3-line', 'label' => 'التنبيهات'],
    ['href' => $base.'/message_templates','icon' => 'ri-chat-quote-line', 'label' => 'قوالب واتساب'],
    ['href' => $base.'/system/health',    'icon' => 'ri-shield-check-line', 'label' => 'فحص النظام'],
  ],
  'الإعدادات' => [
    ['href' => $base.'/settings',    'icon' => 'ri-settings-3-line',   'label' => 'إعدادات المكتب'],
  ],
];
?>

<!-- Desktop -->
<aside class="vz-sidebar d-none d-lg-flex">
  <div class="vz-sidebar-header">
    <div class="vz-brand">
      <span class="vz-dot"></span>
      <span class="vz-brand-text">مكتب القحطاني</span>
    </div>
  </div>

  <nav class="vz-sidebar-nav">
    <?php foreach ($items as $section => $links): ?>
      <div class="vz-menu-title"><?= htmlspecialchars($section, ENT_QUOTES, 'UTF-8') ?></div>
      <?php foreach ($links as $it): ?>
        <?php $active = vz_active_href($it['href'], $uri); ?>
        <a class="vz-nav-link <?= $active ? 'active' : '' ?>" href="<?= htmlspecialchars($it['href'], ENT_QUOTES, 'UTF-8') ?>">
          <i class="<?= htmlspecialchars($it['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>
          <span><?= htmlspecialchars($it['label'], ENT_QUOTES, 'UTF-8') ?></span>
        </a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>

  <div class="vz-sidebar-footer">
    <a class="vz-nav-link" href="<?= htmlspecialchars($base.'/settings', ENT_QUOTES, 'UTF-8') ?>">
      <i class="bi bi-sliders"></i>
      <span>إعدادات</span>
    </a>
  </div>
</aside>

<!-- Mobile Offcanvas -->
<div class="offcanvas offcanvas-end vz-offcanvas" tabindex="-1" id="vzSidebar" aria-labelledby="vzSidebarLabel">
  <div class="offcanvas-header">
    <div class="vz-brand">
      <span class="vz-dot"></span>
      <span class="vz-brand-text" id="vzSidebarLabel">مكتب القحطاني</span>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="إغلاق"></button>
  </div>
  <div class="offcanvas-body p-0">
    <nav class="vz-sidebar-nav">
      <?php foreach ($items as $section => $links): ?>
        <div class="vz-menu-title"><?= htmlspecialchars($section, ENT_QUOTES, 'UTF-8') ?></div>
        <?php foreach ($links as $it): ?>
          <?php $active = vz_active_href($it['href'], $uri); ?>
          <a class="vz-nav-link <?= $active ? 'active' : '' ?>" href="<?= htmlspecialchars($it['href'], ENT_QUOTES, 'UTF-8') ?>">
            <i class="<?= htmlspecialchars($it['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>
            <span><?= htmlspecialchars($it['label'], ENT_QUOTES, 'UTF-8') ?></span>
          </a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
  </div>
</div>
