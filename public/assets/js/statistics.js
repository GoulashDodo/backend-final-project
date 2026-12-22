// PHP supplies the complete series. Tables remain available without JavaScript.
for (const canvas of document.querySelectorAll('canvas[data-series]')) {
    const series = JSON.parse(canvas.dataset.series);
    canvas.parentElement.hidden = false;
    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: series.labels,
            datasets: [{ label: 'Tasks', data: series.values, backgroundColor: '#eaa451', maxBarThickness: 40 }]
        },
        options: {
            animation: false,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: '#d7dfd8' }, grid: { display: false } },
                y: { beginAtZero: true, ticks: { precision: 0, color: '#d7dfd8' }, grid: { color: '#39443e' } }
            }
        }
    });
}
