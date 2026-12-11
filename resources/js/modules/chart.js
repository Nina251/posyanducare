import { Chart, BarController, BarElement, CategoryScale, LinearScale, Tooltip } from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip);

/** Grafik batang horizontal "Jumlah Posyandu per kecamatan" (dashboard Admin). */
export function initDistrictChart() {
    const style = getComputedStyle(document.documentElement);
    const track = style.getPropertyValue('--pc-track').trim() || '#F1F0EA';
    const ink = style.getPropertyValue('--pc-ink').trim() || '#161616';
    const font = style.getPropertyValue('--pc-font-sans').trim() || 'sans-serif';

    document.querySelectorAll('[data-district-chart]').forEach((canvas) => {
        const { labels, values, color, max } = JSON.parse(canvas.dataset.districtChart);
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { data: values, backgroundColor: color, borderRadius: 3, barThickness: 20, maxBarThickness: 20, grouped: false, order: 1, label: 'Posyandu aktif' },
                    { data: labels.map(() => max), backgroundColor: track, borderRadius: 3, barThickness: 20, grouped: false, order: 2, label: '' },
                ],
            },
            options: {
                indexAxis: 'y',
                maintainAspectRatio: false,
                animation: reduceMotion ? false : { duration: 500 },
                layout: { padding: { right: 28 } },
                scales: {
                    x: { display: false, max, beginAtZero: true },
                    y: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: ink, font: { family: font, size: 14, weight: 600 }, padding: 14, crossAlign: 'far' },
                        afterFit: (scale) => { scale.width = 132; },
                    },
                },
                plugins: {
                    legend: { display: false },
                    tooltip: { filter: (item) => item.datasetIndex === 0, callbacks: { label: (c) => ` ${c.raw} Posyandu aktif` } },
                },
            },
            plugins: [{
                id: 'valueLabels',
                afterDatasetsDraw(chart) {
                    const { ctx, chartArea } = chart;
                    const meta = chart.getDatasetMeta(0);
                    ctx.save();
                    ctx.fillStyle = ink;
                    ctx.font = `600 14px ${font}`;
                    ctx.textBaseline = 'middle';
                    ctx.textAlign = 'right';
                    meta.data.forEach((bar, i) => ctx.fillText(String(values[i]), chartArea.right + 26, bar.y));
                    ctx.restore();
                },
            }],
        });
    });
}
