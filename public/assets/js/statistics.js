// PHP prepares the series and the text alternatives. Chart.js only draws them.
for (const canvas of document.querySelectorAll('canvas[data-series]')) {
    const { type, labels, values, colors } = JSON.parse(canvas.dataset.series);
    const horizontal = type === 'bar';
    const line = type === 'line';
    const counts = { beginAtZero: true, ticks: { precision: 0, color: '#d7dfd8' }, grid: { color: '#39443e' } };
    const names = { ticks: { color: '#d7dfd8' }, grid: { display: false } };
    const options = {
        animation: false,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } }
    };
    if (horizontal) {
        options.indexAxis = 'y';
        options.scales = { x: counts, y: names };
    } else if (line) {
        options.scales = { x: names, y: counts };
    }

    canvas.closest('.chart').hidden = false;
    new Chart(canvas, {
        type,
        options,
        data: {
            labels,
            datasets: [{
                label: 'Tasks',
                data: values,
                backgroundColor: colors,
                borderColor: line ? colors[0] : horizontal ? '#b0bfb4' : '#1c2320',
                borderWidth: horizontal ? 1 : 2,
                maxBarThickness: 24,
                pointRadius: 4
            }]
        }
    });
}
