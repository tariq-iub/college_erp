(() => {
    const modal = document.getElementById('menu-search-modal');
    if (!modal) return;

    const input = modal.querySelector('#menu-search-input');
    const empty = modal.querySelector('#menu-search-empty');
    const entries = [...modal.querySelectorAll('[data-menu-search-item]')].map(item => ({
        item,
        text: item.textContent.toLocaleLowerCase().replace(/\s+/g, ' ').trim(),
    }));

    function filterMenus() {
        const terms = input.value.toLocaleLowerCase().trim().split(/\s+/);
        let hasMatches = false;
        for (const {item, text} of entries) {
            const matches = terms.every(term => text.includes(term));
            item.hidden = !matches;
            hasMatches ||= matches;
        }
        empty.hidden = hasMatches;
    }

    input.addEventListener('input', filterMenus);
    modal.addEventListener('shown.bs.modal', () => input.focus());
    modal.addEventListener('hidden.bs.modal', () => {
        input.value = '';
        filterMenus();
    });
})();
