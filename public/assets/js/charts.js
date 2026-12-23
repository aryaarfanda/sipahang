window.SiPahangCharts = (function () {
    const rupiahFmt = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    });

    function baseOptions(unit) {
        return {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    labels: {
                        color: '#CBD5E1',
                        font: { family: 'Inter, sans-serif', size: 12 },
                        usePointStyle: true,
                        boxWidth: 8,
                    },
                },
                tooltip: {
                    backgroundColor: '#0F172A',
                    titleColor: '#F8FAFC',
                    bodyColor: '#CBD5E1',
                    borderColor: '#334155',
                    borderWidth: 1,
                    padding: 12,
                    callbacks: {
                        label: function (ctx) {
                            const v = ctx.parsed.y;
                            if (v === null || v === undefined) return ctx.dataset.label + ': -';
                            if (unit === 'percent') return ctx.dataset.label + ': ' + v.toFixed(2).replace('.', ',') + '%';
                            return ctx.dataset.label + ': ' + rupiahFmt.format(v);
                        },
                    },
                },
            },
            scales: {
                x: {
                    ticks: { color: '#94A3B8', font: { size: 11 } },
                    grid: { color: 'rgba(148, 163, 184, 0.08)' },
                },
                y: {
                    ticks: {
                        color: '#94A3B8',
                        font: { size: 11 },
                        callback: function (value) {
                            if (unit === 'percent') return value + '%';
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        },
                    },
                    grid: { color: 'rgba(148, 163, 184, 0.10)' },
                },
            },
        };
    }

    function renderLine(canvasId, labels, datasets, unit) {
        const el = document.getElementById(canvasId);
        if (!el || typeof Chart === 'undefined') return null;
        return new Chart(el.getContext('2d'), {
            type: 'line',
            data: { labels, datasets },
            options: baseOptions(unit || 'rupiah'),
        });
    }

    function renderBar(canvasId, labels, datasets, unit) {
        const el = document.getElementById(canvasId);
        if (!el || typeof Chart === 'undefined') return null;
        return new Chart(el.getContext('2d'), {
            type: 'bar',
            data: { labels, datasets },
            options: baseOptions(unit || 'percent'),
        });
    }

    return { renderLine, renderBar, rupiahFmt };
})();

