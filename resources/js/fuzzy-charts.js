import Chart from 'chart.js/auto';

const chartInstances = {};

const COLORS = {
    rendah: { border: '#dc2626', fill: 'rgba(220, 38, 38, 0.12)' },
    sedang: { border: '#d97706', fill: 'rgba(217, 119, 6, 0.12)' },
    tinggi: { border: '#059669', fill: 'rgba(5, 150, 105, 0.12)' },
    marker: '#0f172a',
    aggregation: { border: '#047857', fill: 'rgba(16, 185, 129, 0.22)' },
    centroid: '#e11d48',
};

const RULE_PALETTE = [
    '#059669',
    '#0284c7',
    '#d97706',
    '#7c3aed',
    '#dc2626',
    '#0d9488',
    '#db2777',
    '#4f46e5',
];

function destroyChart(id) {
    if (chartInstances[id]) {
        chartInstances[id].destroy();
        delete chartInstances[id];
    }
}

function baseOptions(xTitle = 'Nilai (0–100)', yTitle = 'Derajat Keanggotaan (μ)') {
    return {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    boxWidth: 12,
                    usePointStyle: true,
                    font: { size: 11 },
                },
            },
        },
        scales: {
            x: {
                type: 'linear',
                min: 0,
                max: 100,
                ticks: { stepSize: 25 },
                title: { display: true, text: xTitle, font: { size: 11, weight: '600' } },
                grid: { color: 'rgba(148, 163, 184, 0.15)' },
            },
            y: {
                min: 0,
                max: 1.05,
                ticks: { stepSize: 0.25 },
                title: { display: true, text: yTitle, font: { size: 11, weight: '600' } },
                grid: { color: 'rgba(148, 163, 184, 0.15)' },
            },
        },
    };
}

function toPoints(labels, values) {
    return labels.map((x, idx) => ({ x, y: values[idx] ?? 0 }));
}

function renderMembershipChart(canvasId, labels, curves, seriesLabels, inputValue = null) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    destroyChart(canvasId);

    const datasets = [
        {
            label: seriesLabels[0],
            data: toPoints(labels, curves[0]),
            borderColor: COLORS.rendah.border,
            backgroundColor: COLORS.rendah.fill,
            borderWidth: 2,
            pointRadius: 0,
            fill: true,
        },
        {
            label: seriesLabels[1],
            data: toPoints(labels, curves[1]),
            borderColor: COLORS.sedang.border,
            backgroundColor: COLORS.sedang.fill,
            borderWidth: 2,
            pointRadius: 0,
            fill: true,
        },
        {
            label: seriesLabels[2],
            data: toPoints(labels, curves[2]),
            borderColor: COLORS.tinggi.border,
            backgroundColor: COLORS.tinggi.fill,
            borderWidth: 2,
            pointRadius: 0,
            fill: true,
        },
    ];

    if (inputValue !== null && inputValue !== undefined) {
        datasets.push({
            label: `Input (${inputValue})`,
            data: [
                { x: Number(inputValue), y: 0 },
                { x: Number(inputValue), y: 1 },
            ],
            borderColor: COLORS.marker,
            borderWidth: 2,
            borderDash: [5, 5],
            pointRadius: [0, 4],
            pointBackgroundColor: COLORS.marker,
            fill: false,
        });
    }

    chartInstances[canvasId] = new Chart(canvas, {
        type: 'line',
        data: { datasets },
        options: baseOptions(),
    });
}

function renderImplicationChart(canvasId, labels, implicationCurves) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    destroyChart(canvasId);

    const datasets = implicationCurves.map((curve, idx) => {
        const color = RULE_PALETTE[idx % RULE_PALETTE.length];
        return {
            label: curve.label,
            data: toPoints(labels, curve.data),
            borderColor: color,
            backgroundColor: color + '22',
            borderWidth: 2,
            pointRadius: 0,
            fill: true,
        };
    });

    chartInstances[canvasId] = new Chart(canvas, {
        type: 'line',
        data: { datasets },
        options: baseOptions('Prioritas Pembelian (0–100)'),
    });
}

function renderAggregationChart(canvasId, labels, aggregationCurve, centroid) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    destroyChart(canvasId);

    const centroidX = Number(centroid?.x ?? 0);
    const centroidY = Number(centroid?.y ?? 0);

    const datasets = [
        {
            label: 'Kurva Agregasi (MAX)',
            data: toPoints(labels, aggregationCurve),
            borderColor: COLORS.aggregation.border,
            backgroundColor: COLORS.aggregation.fill,
            borderWidth: 2.5,
            pointRadius: 0,
            fill: true,
        },
        {
            label: `Centroid z* = ${centroidX.toFixed(2)}`,
            data: [
                { x: centroidX, y: 0 },
                { x: centroidX, y: Math.max(centroidY, 0.05) },
            ],
            borderColor: COLORS.centroid,
            borderWidth: 2.5,
            borderDash: [6, 4],
            pointRadius: [0, 6],
            pointBackgroundColor: COLORS.centroid,
            fill: false,
        },
    ];

    chartInstances[canvasId] = new Chart(canvas, {
        type: 'line',
        data: { datasets },
        options: baseOptions('Skor Prioritas Pembelian (0–100)'),
    });
}

export function renderFuzzyCharts(resultData) {
    const chartData = resultData?.chart_data;
    const input = resultData?.input ?? resultData;
    if (!chartData || input?.kebutuhan === undefined) return;

    const labels = chartData.labels || [];
    const inCurves = [
        chartData.input_membership?.rendah || [],
        chartData.input_membership?.sedang || [],
        chartData.input_membership?.tinggi || [],
    ];
    const outCurves = [
        chartData.output_membership?.tunda || [],
        chartData.output_membership?.pertimbangkan || [],
        chartData.output_membership?.beli_sekarang || [],
    ];

    renderMembershipChart(
        'chartKebutuhan',
        labels,
        inCurves,
        ['Rendah', 'Sedang', 'Tinggi'],
        input.kebutuhan
    );

    renderMembershipChart(
        'chartUrgensi',
        labels,
        inCurves,
        ['Rendah', 'Sedang', 'Tinggi'],
        input.urgensi
    );

    renderMembershipChart(
        'chartKeuangan',
        labels,
        inCurves,
        ['Rendah', 'Sedang', 'Tinggi'],
        input.kemampuan_keuangan
    );

    renderMembershipChart(
        'chartOutput',
        labels,
        outCurves,
        ['Tunda', 'Pertimbangkan', 'Beli Sekarang'],
        null
    );

    renderImplicationChart(
        'chartImplication',
        labels,
        chartData.implication_curves || []
    );

    renderAggregationChart(
        'chartAggregation',
        labels,
        chartData.aggregation_curve || [],
        chartData.centroid
    );
}

window.renderFuzzyCharts = renderFuzzyCharts;
