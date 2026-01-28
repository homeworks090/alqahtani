<?php
// Velzon-inspired topbar (RTL) - lightweight
$page_title   = $page_title ?? ($title ?? '');
$breadcrumbs  = $breadcrumbs ?? null; // array: [['label'=>'...','href'=>'...'], ...]
$base = function_exists('base_url') ? base_url() : rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
$notif = function_exists('notifications_summary') ? notifications_summary(30) : ['total'=>0,'overdue'=>0,'expiring'=>0,'new_requests'=>0,'days_to_expire'=>30];
?>
<header class="vz-topbar">
  <div class="vz-topbar-inner">
    <div class="d-flex align-items-center gap-2">
      <button class="btn vz-icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#vzSidebar" aria-controls="vzSidebar">
        <i class="ri-menu-2-line"></i>
      </button>
      <button class="btn vz-icon-btn d-none d-lg-inline-flex" type="button" id="vzSidebarToggle" title="طي القائمة">
        <i class="ri-menu-2-line"></i>
      </button>

      <div class="vz-search d-none d-md-flex">
        <i class="ri-search-line"></i>
        <input type="text" class="form-control" placeholder="بحث سريع..." id="vzQuickSearch" />
      </div>
      <div class="vz-search-dropdown" id="vzSearchDropdown" hidden>
        <div class="vz-search-results" id="vzSearchResults"></div>
        <div class="vz-search-footer text-muted">اكتب حرفين أو أكثر...</div>
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button class="btn vz-icon-btn" type="button" title="اللغة"><i class="ri-global-line"></i></button>
      <button class="btn vz-icon-btn" type="button" title="التطبيقات"><i class="ri-apps-2-line"></i></button>
      <button class="btn vz-icon-btn" type="button" title="ملء الشاشة" id="vzFullscreen"><i class="ri-fullscreen-line"></i></button>
      <button class="btn vz-icon-btn" type="button" id="vzThemeToggle" title="تبديل الوضع">
        <i class="ri-moon-line"></i>
      </button>

      <div class="dropdown">
        <button class="btn vz-icon-btn position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="الإشعارات">
          <i class="ri-notification-3-line"></i>
          <?php if (($notif['total'] ?? 0) > 0): ?>
            <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger"><?= (int)$notif['total'] ?></span>
          <?php endif; ?>
        </button>
        <div class="dropdown-menu dropdown-menu-end vz-notif-menu p-0" style="width: 320px;">
          <div class="p-3 border-bottom">
            <div class="fw-semibold">الإشعارات</div>
            <div class="text-muted small">ملخص سريع لحالة النظام</div>
          </div>
          <div class="p-2">
            <a class="vz-notif-item" href="<?= h($base.'/requests?status=new') ?>">
              <div class="vz-notif-icon bg-warning-subtle text-warning"><i class="ri-ticket-2-line"></i></div>
              <div class="vz-notif-content">
                <div class="fw-semibold">طلبات جديدة</div>
                <div class="small text-muted"><?= (int)$notif['new_requests'] ?> طلب</div>
              </div>
            </a>
            <a class="vz-notif-item" href="<?= h($base.'/') ?>">
              <div class="vz-notif-icon bg-danger-subtle text-danger"><i class="ri-error-warning-line"></i></div>
              <div class="vz-notif-content">
                <div class="fw-semibold">أقساط متأخرة</div>
                <div class="small text-muted"><?= (int)$notif['overdue'] ?> قسط</div>
              </div>
            </a>
            <a class="vz-notif-item" href="#" onclick="window.location.href='<?= h($base.'/') ?>';return false;">
              <div class="vz-notif-icon bg-info-subtle text-info"><i class="ri-calendar-event-line"></i></div>
              <div class="vz-notif-content">
                <div class="fw-semibold">عقود تنتهي خلال <?= (int)$notif['days_to_expire'] ?> يوم</div>
                <div class="small text-muted"><?= (int)$notif['expiring'] ?> عقد</div>
              </div>
            </a>
          </div>
          <div class="p-2 border-top d-flex gap-2">
            <a class="btn btn-sm btn-outline-secondary w-100" href="<?= h($base.'/exports/installments?type=overdue') ?>"><i class="ri-download-2-line"></i> تصدير المتأخر</a>
            <a class="btn btn-sm btn-outline-secondary w-100" href="<?= h($base.'/requests/board') ?>"><i class="ri-layout-masonry-line"></i> كانبان</a>
          </div>
        </div>
      </div>

      <div class="dropdown">
        <button class="btn vz-user-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <div class="vz-avatar">A</div>
          <div class="d-none d-lg-block text-start">
            <div class="vz-user-name">Admin</div>
            <div class="vz-user-role">Founder</div>
          </div>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="<?= htmlspecialchars($base.'/settings', ENT_QUOTES, 'UTF-8') ?>"><i class="ri-settings-3-line me-2"></i> الإعدادات</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="#" onclick="alert('قريباً');return false;"><i class="ri-logout-box-r-line me-2"></i> تسجيل خروج</a></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="vz-topbar-sub">
    <div class="vz-topbar-sub-inner">
      <div class="vz-topbar-title"><?= htmlspecialchars((string)$page_title, ENT_QUOTES, 'UTF-8') ?></div>
      <?php if (is_array($breadcrumbs) && count($breadcrumbs)):
        ?>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <?php foreach ($breadcrumbs as $i => $bc):
              $label = $bc['label'] ?? '';
              $href  = $bc['href'] ?? null;
              $last  = ($i === count($breadcrumbs)-1);
              ?>
              <li class="breadcrumb-item<?= $last ? ' active' : '' ?>"<?= $last ? ' aria-current="page"' : '' ?>>
                <?php if (!$last && $href): ?>
                  <a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a>
                <?php else: ?>
                  <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ol>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</header>
<script>
  // ربط زر الثيم مع velzon-theme.js (لو موجود)
  (function(){
    const btn = document.getElementById('vzThemeToggle');
    if(!btn) return;
    btn.addEventListener('click', function(){
      if (window.VelzonTheme && typeof window.VelzonTheme.toggle === 'function') {
        window.VelzonTheme.toggle();
      } else {
        // fallback بسيط
        document.documentElement.dataset.theme =
          (document.documentElement.dataset.theme === 'dark') ? 'light' : 'dark';
      }
    });
  })();

  // Sidebar collapse (desktop)
  (function(){
    const t = document.getElementById('vzSidebarToggle');
    if (!t) return;
    t.addEventListener('click', function(){
      document.documentElement.classList.toggle('vz-sidebar-collapsed');
      localStorage.setItem('vz_sidebar_collapsed', document.documentElement.classList.contains('vz-sidebar-collapsed') ? '1' : '0');
    });
    if (localStorage.getItem('vz_sidebar_collapsed') === '1') {
      document.documentElement.classList.add('vz-sidebar-collapsed');
    }
  })();

  // Fullscreen
  (function(){
    const btn = document.getElementById('vzFullscreen');
    if (!btn) return;
    btn.addEventListener('click', async function(){
      try {
        if (!document.fullscreenElement) await document.documentElement.requestFullscreen();
        else await document.exitFullscreen();
      } catch(e){}
    });
  })();

  // Global Search (AJAX)
  (function(){
    const input = document.getElementById('vzQuickSearch');
    const dd = document.getElementById('vzSearchDropdown');
    const list = document.getElementById('vzSearchResults');
    if(!input || !dd || !list) return;

    const base = <?= json_encode($base, JSON_UNESCAPED_UNICODE) ?>;
    let t = null;

    function hide(){ dd.hidden = true; }
    function show(){ dd.hidden = false; }

    function render(items){
      if(!items || !items.length){
        list.innerHTML = '<div class="p-3 text-muted small">لا توجد نتائج.</div>';
        return;
      }
      list.innerHTML = items.map(it => {
        const badge = it.badge ? `<span class="badge bg-light text-muted border">${it.badge}</span>` : '';
        return `
          <a class="vz-search-item" href="${it.url}">
            <div class="vz-search-item-main">
              <div class="vz-search-item-title">${it.title}</div>
              <div class="vz-search-item-sub">${it.subtitle || ''}</div>
            </div>
            ${badge}
          </a>`;
      }).join('');
    }

    async function fetchSuggest(q){
      const res = await fetch(`${base}/search?q=${encodeURIComponent(q)}`);
      const js = await res.json();
      return js.items || [];
    }

    input.addEventListener('input', function(){
      const q = input.value.trim();
      clearTimeout(t);
      if(q.length < 2){ hide(); return; }
      t = setTimeout(async () => {
        try {
          const items = await fetchSuggest(q);
          render(items);
          show();
        } catch(e){
          render([]);
          show();
        }
      }, 250);
    });

    document.addEventListener('click', function(e){
      if(e.target === input) return;
      if(dd.contains(e.target)) return;
      hide();
    });
  })();
</script>
