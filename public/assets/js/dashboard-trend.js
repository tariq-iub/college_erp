(() => {
    const canvas = document.querySelector('[data-collection-trend]');
    if (!canvas || !window.Chart) return;

    const rows = JSON.parse(canvas.dataset.collectionTrend);
    const tokens = getComputedStyle(document.documentElement);
    const color = name => tokens.getPropertyValue('--erp-' + name).trim();
    const currency = canvas.dataset.currency;
    const amount = value => {
        const digits = Number(value).toLocaleString('en-PK', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        return canvas.dataset.position === 'right' ? digits + ' ' + currency : currency + ' ' + digits;
    };

    const chart = new Chart(canvas, {
        type: 'bar',
        data: {
            labels: rows.map(row => row[0]),
            datasets: [
                { label: 'Collected', data: rows.map(row => row[1]), backgroundColor: color('success-text'), borderRadius: 4 },
                { label: 'Receivable', data: rows.map(row => row[2]), backgroundColor: color('primary-text'), borderRadius: 4 }
            ]
        },
        options: {
            responsive: true,
            animation: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: item => item.dataset.label + ' · ' + amount(item.raw) } }
            },
            scales: {
                x: { ticks: { color: color('heading') }, grid: { display: false } },
                y: { beginAtZero: true, ticks: { color: color('heading') }, grid: { color: color('border') } }
            }
        }
    });
    canvas.parentElement.nextElementSibling.classList.add('visually-hidden');
    new MutationObserver(() => {
        chart.data.datasets[0].backgroundColor = color('success-text');
        chart.data.datasets[1].backgroundColor = color('primary-text');
        chart.options.scales.x.ticks.color = chart.options.scales.y.ticks.color = color('heading');
        chart.options.scales.y.grid.color = color('border');
        chart.update('none');
    }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
})();
