(() => {
    'use strict';
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebar-toggle');
    if (!sidebar || !toggle) return;

    const desktop = window.matchMedia('(min-width: 992px)');
    const pane = sidebar.querySelector('.sidebar-inner');
    function revealSelection() {
        const selected = pane.querySelector('a[aria-current="page"]');
        if (!selected || !pane.clientHeight) return;
        const parent = selected.closest('.submenu-open > ul > li')?.firstElementChild || selected;
        const target = desktop.matches && collapsed ? parent : selected;
        if (!target.offsetHeight) return;
        const box = pane.getBoundingClientRect();
        const row = target.getBoundingClientRect();
        const start = parent.getBoundingClientRect().top;
        const fits = row.bottom - start <= pane.clientHeight - 24;
        if (row.bottom <= box.bottom - 12 && (fits ? start : row.top) >= box.top + 12) return;
        const center = (row.top + row.bottom - box.top - box.bottom) / 2;
        pane.scrollTop += fits ? Math.min(center, start - box.top - 12) : center;
    }

    // Wait for the existing jQuery accordion, including closing sibling groups.
    pane.addEventListener('click', event => {
        const header = event.target.closest('a[aria-expanded="true"]');
        if (!header || (desktop.matches && collapsed)) return;
        const list = header.nextElementSibling;
        window.jQuery(header.closest('ul')).find('ul').promise('fx').done(() => {
            if (!list.offsetHeight || header.getAttribute('aria-expanded') !== 'true') return;
            const box = pane.getBoundingClientRect();
            const top = header.getBoundingClientRect().top - box.top - 8;
            const bottom = list.getBoundingClientRect().bottom - box.bottom + 8;
            const delta = Math.min(top, Math.max(0, bottom));
            if (delta) pane.scrollBy({ top: delta, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
        });
    });
    const key = 'college-erp-sidebar';
    let collapsed = document.body.classList.contains('mini-sidebar');
    try { collapsed = localStorage.getItem(key) === 'collapsed'; } catch (_) { /* Storage can be unavailable. */ }
    const flyout = document.createElement('div');
    flyout.className = 'erp-sidebar-flyout';
    flyout.hidden = true;
    flyout.setAttribute('aria-label', 'Navigation Links');
    document.body.append(flyout);
    let active = null, hideTimer;
    const close = () => { clearTimeout(hideTimer); flyout.hidden = true; active = null; };
    const scheduleClose = () => { clearTimeout(hideTimer); hideTimer = setTimeout(close, 180); };
    function sync() {
        document.body.classList.toggle('mini-sidebar', desktop.matches && collapsed);
        document.body.classList.remove('expand-menu');
        toggle.setAttribute('aria-expanded', String(!collapsed));
        toggle.setAttribute('aria-label', collapsed ? 'Expand Navigation Menu' : 'Collapse Navigation Menu');
        close();
        revealSelection();
    }
    function addLinks(list, container) {
        for (const item of list.children) {
            const anchor = item.querySelector(':scope > a');
            if (!anchor) continue;
            const children = item.querySelector(':scope > ul');
            const label = anchor.querySelector(':scope > span:not(.menu-arrow)')?.textContent.trim();
            if (!label) continue;
            if (children) {
                const heading = document.createElement('div');
                heading.className = 'erp-sidebar-flyout-group'; heading.textContent = label;
                container.append(heading); addLinks(children, container);
            } else {
                const link = document.createElement('a');
                link.href = anchor.href; link.textContent = label;
                if (anchor.getAttribute('aria-current')) link.setAttribute('aria-current', 'page');
                container.append(link);
            }
        }
    }
    function show(item) {
        if (!desktop.matches || !collapsed) return;
        clearTimeout(hideTimer);
        const anchor = item.querySelector(':scope > a');
        if (!anchor) return;
        active = item;
        flyout.replaceChildren();
        const title = document.createElement('div');
        title.className = 'erp-sidebar-flyout-title';
        title.textContent = anchor.querySelector(':scope > span:not(.menu-arrow)')?.textContent.trim() || '';
        flyout.append(title);
        const children = item.querySelector(':scope > ul');
        if (children) addLinks(children, flyout);
        else {
            const link = document.createElement('a'); link.href = anchor.href; link.textContent = title.textContent;
            if (anchor.getAttribute('aria-current')) link.setAttribute('aria-current', 'page');
            flyout.append(link);
        }
        flyout.hidden = false;
        const rect = item.getBoundingClientRect();
        flyout.style.left = `${sidebar.getBoundingClientRect().right}px`;
        flyout.style.top = `${Math.max(8, Math.min(rect.top, window.innerHeight - flyout.offsetHeight - 8))}px`;
    }
    toggle.addEventListener('click', () => {
        collapsed = !collapsed;
        try { localStorage.setItem(key, collapsed ? 'collapsed' : 'expanded'); } catch (_) { /* Keep current state. */ }
        sync();
    });
    desktop.addEventListener('change', sync);
    sidebar.querySelectorAll('#sidebar-menu > ul > li.submenu-open > ul > li').forEach(item => {
        item.addEventListener('mouseenter', () => show(item));
        item.addEventListener('mouseleave', scheduleClose);
        item.addEventListener('focusin', () => show(item));
        item.addEventListener('focusout', scheduleClose);
        item.addEventListener('click', event => {
            if (!desktop.matches || !collapsed || !item.querySelector(':scope > ul')) return;
            if (event.target.closest('a') !== item.querySelector(':scope > a')) return;
            event.preventDefault(); event.stopPropagation(); show(item);
            flyout.querySelector('a')?.focus();
        }, true);
    });
    flyout.addEventListener('mouseenter', () => clearTimeout(hideTimer));
    flyout.addEventListener('mouseleave', scheduleClose);
    flyout.addEventListener('focusin', () => clearTimeout(hideTimer));
    flyout.addEventListener('focusout', scheduleClose);
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && !flyout.hidden) { const anchor = active?.querySelector(':scope > a'); anchor?.focus(); close(); } });
    sidebar.querySelector('.sidebar-inner')?.addEventListener('scroll', close, {passive:true});
    window.addEventListener('resize', close);
    sync();
})();
