/* Draws the role dashboard charts and handles period buttons, month links, tooltips, and the notice preview. */
(() => {
    'use strict';
    const root = document.querySelector('.dash');
    if (!root) return;

    const charts = new Map();
    const token = name => getComputedStyle(document.documentElement).getPropertyValue('--erp-' + name).trim();
    const compact = new Intl.NumberFormat('en', { notation: 'compact', maximumFractionDigits: 1 });
    const whole = new Intl.NumberFormat('en', { maximumFractionDigits: 2 });

    function formatter(canvas) {
        const { currency, currencySide } = canvas.dataset;
        if ('percent' in canvas.dataset) return value => value + '%';
        if (!currency) return value => whole.format(value);
        return value => currencySide === 'right' ? whole.format(value) + ' ' + currency : currency + ' ' + whole.format(value);
    }

    function dataset(series, mini) {
        const color = token('chart-' + series.color);
        const base = { label: series.name, data: series.data, backgroundColor: color, borderColor: color };
        if (series.kind === 'bar') return { ...base, type: 'bar', borderRadius: 4, borderSkipped: 'start', maxBarThickness: 24, categoryPercentage: .72, barPercentage: .9, order: 2 };
        return {
            ...base, type: 'line', order: 1, borderWidth: 2, borderJoinStyle: 'round', cubicInterpolationMode: 'monotone', spanGaps: true,
            fill: series.kind === 'area', backgroundColor: series.kind === 'area' ? color + '1f' : color,
            pointRadius: series.data.filter(value => value !== null).length < 2 || (!mini && series.data.length < 8) ? 4 : 0,
            pointHoverRadius: 5, pointBackgroundColor: color, pointBorderColor: token('surface'), pointBorderWidth: 2,
        };
    }

    function draw(canvas) {
        charts.get(canvas)?.destroy();
        const all = JSON.parse(canvas.dataset.dashChart);
        const data = all[canvas.dataset.period] ?? Object.values(all)[0];
        const format = formatter(canvas);
        const mini = 'mini' in canvas.dataset;
        const donut = canvas.dataset.kind === 'donut';
        const text = { color: token('muted'), font: { family: token('font'), size: 11 } };
        const options = {
            responsive: true, maintainAspectRatio: false, animation: false,
            interaction: donut ? { mode: 'nearest', intersect: true } : { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: token('navy'), titleColor: token('on-primary'), bodyColor: token('on-primary'), padding: 10, cornerRadius: 8, boxPadding: 4, usePointStyle: true,
                    callbacks: { label: item => (donut ? item.label : item.dataset.label) + ': ' + (item.raw === null ? '—' : format(item.raw)) },
                },
            },
        };
        if (donut) {
            charts.set(canvas, new Chart(canvas, {
                type: 'doughnut',
                data: { labels: data.map(part => part.name), datasets: [{ data: data.map(part => part.count), backgroundColor: data.map(part => token('chart-' + part.color)), borderColor: token('surface'), borderWidth: 2, hoverOffset: 0 }] },
                options: { ...options, cutout: '72%' },
            }));
            return;
        }
        options.scales = {
            x: { grid: { display: false }, border: { color: token('border') }, ticks: { ...text, maxRotation: 0, autoSkip: true, autoSkipPadding: 14, maxTicksLimit: mini ? 6 : undefined } },
            y: {
                beginAtZero: !mini, border: { display: false }, grid: { color: token('border') },
                suggestedMax: mini ? 100 : undefined, max: mini ? 100 : undefined,
                ticks: { ...text, precision: 0, maxTicksLimit: mini ? 3 : 6, callback: value => 'percent' in canvas.dataset ? value + '%' : compact.format(value) },
            },
        };
        charts.set(canvas, new Chart(canvas, { data: { labels: data.labels, datasets: data.series.map(series => dataset(series, mini)) }, options }));
    }

    function start(scope) {
        if (window.Chart) scope.querySelectorAll('canvas[data-dash-chart]').forEach(draw);
        scope.querySelectorAll('[data-dash-tip]').forEach(cell => new bootstrap.Tooltip(cell, { title: cell.dataset.dashTip, container: 'body', animation: false }));
    }
    function stop(scope) {
        scope.querySelectorAll('canvas[data-dash-chart]').forEach(canvas => { charts.get(canvas)?.destroy(); charts.delete(canvas); });
        scope.querySelectorAll('[data-dash-tip]').forEach(cell => bootstrap.Tooltip.getInstance(cell)?.dispose());
    }

    // Load another month and replace only its widget. The link itself still works if this fails.
    async function change(link) {
        const { dashMonth: month, dashWidget: widget } = link.dataset;
        const current = document.getElementById('dash-' + widget);
        const url = new URL(location.href);
        url.searchParams.set(widget, month);
        url.hash = '';
        const forward = link.getAttribute('aria-label');
        current.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(url, { headers: { Accept: 'text/html' }, credentials: 'same-origin' });
            if (!response.ok || response.redirected) throw new Error('Unable to load the month.');
            const next = new DOMParser().parseFromString(await response.text(), 'text/html').getElementById('dash-' + widget);
            if (!next) throw new Error('The month is missing.');
            stop(current);
            current.replaceWith(next);
            start(next);
            history.replaceState(null, '', url);
            (next.querySelector('[data-dash-month][aria-label="' + forward + '"]') ?? next.querySelector('[data-dash-month]')).focus();
        } catch (_) {
            location.assign(link.href);
        }
    }

    root.addEventListener('click', event => {
        const button = event.target.closest('[data-dash-period]');
        if (button) {
            const card = button.closest('[data-dash-periods]');
            button.parentElement.querySelectorAll('button').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
            card.querySelectorAll('[data-dash-panel]').forEach(panel => { panel.hidden = panel.dataset.dashPanel !== button.dataset.dashPeriod; });
            card.querySelectorAll('canvas[data-dash-chart]').forEach(canvas => { canvas.dataset.period = button.dataset.dashPeriod; draw(canvas); });
            return;
        }
        const link = event.target.closest('[data-dash-month]');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        if (link.closest('[aria-busy="true"]')) return;
        change(link);
    });

    document.getElementById('dash-notice')?.addEventListener('show.bs.modal', event => {
        const { title, category, date, body, url } = event.relatedTarget.dataset;
        const modal = event.target;
        const part = name => modal.querySelector('[data-notice="' + name + '"]');
        modal.querySelector('.modal-title').textContent = title;
        part('meta').textContent = category + ' · ' + date;
        part('body').textContent = body;
        part('url').hidden = !url;
        if (url) part('url').href = url;
    });

    start(root);
    new MutationObserver(() => charts.forEach((_, canvas) => draw(canvas))).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
})();
