<?php $base = function_exists('base_url') ? base_url() : rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.52.0/dist/apexcharts.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@2.0.8/js/dataTables.bootstrap5.min.js"></script>
<script src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/velzon-theme.js"></script>
<script>
  // DataTables auto-init (مع defaultContent لتقليل أخطاء الأعمدة)
  document.addEventListener('DOMContentLoaded', function(){
    if (window.jQuery && jQuery.fn && jQuery.fn.DataTable) {
      document.querySelectorAll('table.vz-datatable').forEach(function(tbl){
        if (tbl.dataset.dtInited) return;
        tbl.dataset.dtInited = '1';
        jQuery(tbl).DataTable({
          paging: true,
          pageLength: 10,
          lengthChange: false,
          searching: true,
          ordering: true,
          info: true,
          columnDefs: [
            { targets: '_all', defaultContent: '' }
          ],
          language: {
            search: 'بحث:',
            paginate: { previous: 'السابق', next: 'التالي' },
            info: 'عرض _START_ إلى _END_ من _TOTAL_ سجل',
            infoEmpty: 'لا توجد سجلات',
            zeroRecords: 'لا توجد نتائج'
          }
        });
      });
    }
  });

  // Quick Search (Topbar) - API
  (function(){
    const input = document.getElementById('vzQuickSearch');
    if (!input) return;

    const wrapper = input.closest('.vz-search') || input.parentElement;
    const dd = document.createElement('div');
    dd.className = 'vz-search-dd';
    dd.style.display = 'none';
    wrapper.appendChild(dd);

    let t = null;
    async function run(q){
      const base = <?= json_encode($base, JSON_UNESCAPED_UNICODE) ?>;
      const url = base + '/api/search?q=' + encodeURIComponent(q);
      const res = await fetch(url, { headers: { 'Accept': 'application/json' }});
      if (!res.ok) return {results:[]};
      return await res.json();
    }

    function hide(){ dd.style.display='none'; dd.innerHTML=''; }

    input.addEventListener('input', function(){
      const q = input.value.trim();
      if (t) clearTimeout(t);
      if (q.length < 2){ hide(); return; }
      t = setTimeout(async () => {
        try{
          const data = await run(q);
          const items = (data.results || []).slice(0, 12);
          if (!items.length){ hide(); return; }
          dd.innerHTML = items.map(it => (
            `<a class="vz-search-item" href="${it.href}">
                <span class="vz-search-type">${it.type}</span>
                <span class="vz-search-label">${it.label}</span>
             </a>`
          )).join('');
          dd.style.display='block';
        }catch(e){ hide(); }
      }, 180);
    });

    document.addEventListener('click', function(e){
      if (e.target === input || dd.contains(e.target)) return;
      hide();
    });
  })();
</script>
