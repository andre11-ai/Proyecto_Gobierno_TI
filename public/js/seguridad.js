document.addEventListener('DOMContentLoaded', () => {
    const activos = window.AZURECORE_ACTIVOS || [];
    if (!activos.length) return;

    const isDark = () => document.documentElement.classList.contains('dark');
    const getPalette = () => ({
        text: isDark() ? '#cbd5e1' : '#334155',
        muted: isDark() ? '#94a3b8' : '#64748b',
        grid: isDark() ? 'rgba(148, 163, 184, 0.14)' : '#e2e8f0',
        tooltipBg: isDark() ? '#020617' : '#0f172a',
    });

    const initOnScroll = (id, fn) => {
        if (window.observeChartInit) {
            window.observeChartInit(id, fn);
        } else {
            const el = document.getElementById(id);
            if (el) fn(el);
        }
    };

    const avgLinePlugin = {
        id: 'avgLine',
        afterDraw(chart) {
            const { ctx, chartArea: { left, right }, scales: { y } } = chart;
            const yPos = y.getPixelForValue(328.44);
            ctx.save();
            ctx.beginPath();
            ctx.setLineDash([6, 4]);
            ctx.lineWidth = 1.6;
            ctx.strokeStyle = isDark() ? '#38bdf8' : '#0f2a4a';
            ctx.moveTo(left, yPos);
            ctx.lineTo(right, yPos);
            ctx.stroke();
            ctx.setLineDash([]);
            ctx.fillStyle = isDark() ? '#38bdf8' : '#0f2a4a';
            ctx.font = '700 11px Plus Jakarta Sans, sans-serif';
            ctx.textAlign = 'right';
            ctx.fillText('Promedio: 328.44', right - 6, yPos - 6);
            ctx.restore();
        }
    };

    let riskBarChart = null;
    let cidRadarChart = null;

    initOnScroll('riskChart', (barCanvas) => {
        const p = getPalette();
        riskBarChart = new Chart(barCanvas, {
            type: 'bar',
            data: {
                labels: activos.map((a) => a.id),
                datasets: [{
                    label: 'Riesgo Total',
                    data: activos.map((a) => a.riesgo),
                    backgroundColor: activos.map((a) =>
                        a.riesgo >= 400 ? 'rgba(225, 29, 72, 0.88)' :
                        a.riesgo >= 200 ? 'rgba(249, 115, 22, 0.88)' :
                        a.riesgo >= 100 ? 'rgba(234, 179, 8, 0.88)' : 'rgba(16, 185, 129, 0.88)'
                    ),
                    hoverBackgroundColor: activos.map((a) =>
                        a.riesgo >= 400 ? '#f43f5e' :
                        a.riesgo >= 200 ? '#fb923c' :
                        a.riesgo >= 100 ? '#facc15' : '#34d399'
                    ),
                    borderRadius: 10,
                    barPercentage: 0.7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 1000, easing: 'easeOutQuart' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: p.tooltipBg,
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            title: (items) => {
                                const a = activos[items[0].dataIndex];
                                return `${a.id} — ${a.nombre}`;
                            },
                            label: (item) => {
                                const a = activos[item.dataIndex];
                                return [
                                    ` Riesgo Total: ${a.riesgo} (${a.nivel_riesgo})`,
                                    ` Valoración CID: ${a.c}/${a.i}/${a.d} (Total ${a.total_cid})`,
                                    ` Vuln. V3=${a.v3} • Amen. V4=${a.v4} • Prob.=${a.prob}`,
                                    ` Criticidad IC: Grado ${a.grado_ic} (${a.es_ic ? 'Infraestructura Crítica' : 'No Crítica'})`
                                ];
                            }
                        }
                    }
                },
                scales: {
                    y: { beginAtZero: true, suggestedMax: 760, grid: { color: p.grid }, ticks: { color: p.muted } },
                    x: { grid: { display: false }, ticks: { color: p.text, font: { weight: '600', size: 10 } } }
                }
            },
            plugins: [avgLinePlugin]
        });
    });

    const radarCanvas = document.getElementById('cidRadarChart');
    if (radarCanvas) {
        const p = getPalette();
        cidRadarChart = new Chart(radarCanvas, {
            type: 'radar',
            data: {
                labels: activos.map((a) => a.id),
                datasets: [
                    {
                        label: 'Confidencialidad (C)',
                        data: activos.map((a) => a.c),
                        borderColor: '#38bdf8',
                        backgroundColor: 'rgba(56, 189, 248, 0.16)',
                        pointBackgroundColor: '#38bdf8',
                        borderWidth: 2
                    },
                    {
                        label: 'Integridad (I)',
                        data: activos.map((a) => a.i),
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.14)',
                        pointBackgroundColor: '#10b981',
                        borderWidth: 2
                    },
                    {
                        label: 'Disponibilidad (D)',
                        data: activos.map((a) => a.d),
                        borderColor: '#f43f5e',
                        backgroundColor: 'rgba(244, 63, 94, 0.14)',
                        pointBackgroundColor: '#f43f5e',
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 900, easing: 'easeOutQuart' },
                plugins: {
                    legend: { position: 'bottom', labels: { color: p.text, usePointStyle: true, font: { size: 11 } } },
                    tooltip: { backgroundColor: p.tooltipBg, padding: 10, cornerRadius: 10 }
                },
                scales: {
                    r: {
                        min: 0,
                        max: 5,
                        ticks: { stepSize: 1, backdropColor: 'transparent', color: p.muted },
                        grid: { color: p.grid },
                        angleLines: { color: p.grid },
                        pointLabels: { color: p.text, font: { size: 10, weight: '700' } }
                    }
                }
            }
        });
    }

    window.addEventListener('azurecore-theme-changed', () => {
        const p = getPalette();
        if (riskBarChart) {
            riskBarChart.options.scales.y.grid.color = p.grid;
            riskBarChart.options.scales.y.ticks.color = p.muted;
            riskBarChart.options.scales.x.ticks.color = p.text;
            riskBarChart.options.plugins.tooltip.backgroundColor = p.tooltipBg;
            riskBarChart.update();
        }
        if (cidRadarChart) {
            cidRadarChart.options.plugins.legend.labels.color = p.text;
            cidRadarChart.options.scales.r.grid.color = p.grid;
            cidRadarChart.options.scales.r.angleLines.color = p.grid;
            cidRadarChart.options.scales.r.ticks.color = p.muted;
            cidRadarChart.options.scales.r.pointLabels.color = p.text;
            cidRadarChart.update();
        }
    });
});
