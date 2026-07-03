(function () {
  function toast(icon, title) {
    if (window.Swal) Swal.fire({toast:true, position:'top-end', icon:icon, title:title, showConfirmButton:false, timer:2400, background:'#111a2e', color:'#e6edf7'});
  }

  document.querySelectorAll('table.sortable').forEach(function (table) {
    table.querySelectorAll('thead th').forEach(function (th, index) {
      th.classList.add('th-sort');
      th.setAttribute('tabindex', '0');
      th.addEventListener('click', function () { sortTable(table, th, index); });
      th.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); sortTable(table, th, index); } });
    });
  });

  function sortTable(table, th, index) {
    var tbody = table.tBodies[0]; if (!tbody) return;
    var type = th.dataset.type || 'text';
    var dir = th.dataset.dir === 'asc' ? 'desc' : 'asc';
    table.querySelectorAll('th').forEach(function (h) { h.classList.remove('sorted-asc','sorted-desc'); h.removeAttribute('data-dir'); });
    th.dataset.dir = dir; th.classList.add(dir === 'asc' ? 'sorted-asc' : 'sorted-desc');
    var rows = Array.from(tbody.rows);
    rows.sort(function (a, b) {
      var av = cellValue(a.cells[index], type), bv = cellValue(b.cells[index], type);
      if (av < bv) return dir === 'asc' ? -1 : 1;
      if (av > bv) return dir === 'asc' ? 1 : -1;
      return 0;
    });
    rows.forEach(function (r) { tbody.appendChild(r); });
  }
  function cellValue(td, type) {
    if (!td) return '';
    var v = td.dataset.sort != null ? td.dataset.sort : td.textContent.trim();
    if (type === 'num' || type === 'status') return parseFloat(v) || 0;
    if (type === 'date') return Date.parse(v.replace(' ', 'T')) || Date.parse(v) || 0;
    return v.toLowerCase();
  }

  function tick() {
    document.querySelectorAll('[data-until]').forEach(function (el) {
      var target = new Date(String(el.dataset.until).replace(' ', 'T')).getTime();
      var diff = Math.max(0, target - Date.now());
      if (!target || diff <= 0) { el.textContent = 'Ditutup'; return; }
      var h = Math.floor(diff / 3600000), m = Math.floor(diff % 3600000 / 60000), s = Math.floor(diff % 60000 / 1000);
      el.textContent = [h,m,s].map(function (n) { return String(n).padStart(2,'0'); }).join(':');
    });
  }
  tick(); setInterval(tick, 1000);

  document.querySelectorAll('[data-filter-group]').forEach(function (group) {
    var table = document.querySelector(group.dataset.filterTarget); if (!table) return;
    group.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-filter-value]'); if (!btn) return;
      group.querySelectorAll('[data-filter-value]').forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      var val = btn.dataset.filterValue;
      table.querySelectorAll('tbody tr').forEach(function (tr) { tr.hidden = val !== 'all' && tr.dataset.mk !== val; });
    });
  });

  document.querySelectorAll('[data-share]').forEach(function (btn) {
    btn.addEventListener('click', async function () {
      var data = {title: btn.dataset.shareTitle || document.title, text: btn.dataset.shareText || '', url: btn.dataset.shareUrl || location.href};
      try {
        if (navigator.share) { await navigator.share(data); return; }
        if (navigator.clipboard) { await navigator.clipboard.writeText(data.text + '\n' + data.url); toast('success', 'Profil disalin ke clipboard.'); return; }
      } catch (e) { return; }
      window.prompt('Salin profil:', data.text + '\n' + data.url);
    });
  });
})();

/* MyLMS: dropdown (Cetak KTM) + calendar filter */
(function () {
  // Dropdown menus
  document.querySelectorAll('[data-dropdown]').forEach(function (dd) {
    var toggle = dd.querySelector('[data-dropdown-toggle]');
    if (!toggle) return;
    toggle.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = dd.classList.contains('open');
      document.querySelectorAll('[data-dropdown].open').forEach(function (o) { o.classList.remove('open'); });
      if (!open) dd.classList.add('open');
    });
  });
  document.addEventListener('click', function () {
    document.querySelectorAll('[data-dropdown].open').forEach(function (o) { o.classList.remove('open'); });
  });

  // Clickable calendar -> filter riwayat table by date
  document.querySelectorAll('[data-calendar]').forEach(function (cal) {
    var table = document.querySelector(cal.dataset.calendarTarget);
    if (!table) return;
    function apply(date) {
      table.querySelectorAll('tbody tr').forEach(function (tr) {
        tr.hidden = date != null && tr.dataset.date !== date;
      });
    }
    function reset() {
      cal.querySelectorAll('.cg-d.sel').forEach(function (d) { d.classList.remove('sel'); });
      apply(null);
    }
    cal.addEventListener('click', function (e) {
      if (e.target.closest('[data-calendar-reset]')) { reset(); return; }
      var day = e.target.closest('.cg-d[data-date]');
      if (!day) return;
      if (day.classList.contains('sel')) { reset(); return; }
      cal.querySelectorAll('.cg-d.sel').forEach(function (d) { d.classList.remove('sel'); });
      day.classList.add('sel');
      apply(day.dataset.date);
    });
    cal.addEventListener('keydown', function (e) {
      if ((e.key === 'Enter' || e.key === ' ') && e.target.closest('.cg-d[data-date]')) {
        e.preventDefault(); e.target.click();
      }
    });
  });
})();

/* MyLMS: type-card radio selection (fallback for browsers without :has) */
(function () {
  document.querySelectorAll('.type-cards').forEach(function (group) {
    var cards = group.querySelectorAll('.type-card');
    function sync() {
      cards.forEach(function (c) {
        var input = c.querySelector('input');
        c.classList.toggle('selected', !!(input && input.checked));
      });
    }
    cards.forEach(function (c) {
      var input = c.querySelector('input');
      if (input) input.addEventListener('change', sync);
    });
    sync();
  });

  // Reflect chosen file name in the drop area
  document.querySelectorAll('.file-drop input[type=file]').forEach(function (input) {
    input.addEventListener('change', function () {
      var label = input.closest('.file-drop');
      if (!label) return;
      var span = label.querySelector('span');
      if (span && input.files && input.files.length) span.textContent = input.files[0].name;
    });
  });
})();
