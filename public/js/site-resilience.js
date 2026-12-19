(() => {
  // Large data tables scroll within their own region instead of widening the page.
  document.querySelectorAll('table').forEach(table => {
    if (table.closest('.ws-table,.resilience-table,.table-responsive,.overflow-x-auto,[data-no-table-wrap]')) return;
    const wrap = document.createElement('div');
    wrap.className = 'resilience-table';
    wrap.tabIndex = 0;
    wrap.setAttribute('role','region');
    wrap.setAttribute('aria-label','Scrollable table');
    table.before(wrap);
    wrap.append(table);
  });
})();