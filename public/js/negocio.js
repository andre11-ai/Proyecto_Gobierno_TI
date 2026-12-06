document.addEventListener('DOMContentLoaded', () => {
    const isDarkMode = () => document.documentElement.classList.contains('dark');

    const getPalette = () => {
        const dark = isDarkMode();
        return {
            text: dark ? '#cbd5e1' : '#334155',
            muted: dark ? '#94a3b8' : '#64748b',
            grid: dark ? 'rgba(148, 163, 184, 0.12)' : '#f1f5f9',
            border: dark ? '#0d182b' : '#ffffff',
            tooltipBg: dark ? '#020617' : '#0f172a',
        };
    };

    const initOnScroll = (id, fn) => {
        if (window.observeChartInit) {
            window.observeChartInit(id, fn);
        } else {
            const el = document.getElementById(id);
            if (el) fn(el);
        }
    };

    let barChart = null;
    let donutChart = null;
    let roiChart = null;
    let lastSim = { clientes: 12, cuota: 6500 };

    const calcSeries = (clientes, cuota) => {
        const rev = [];
        const cost = [];
        for (let m = 1; m <= 12; m++) {
            rev.push(clientes * cuota * m);
            cost.push(265000 + (m > 5 ? 44000 * (m - 5) : 0));
        }
        return { rev, cost };
    };

    initOnScroll('budgetBarChart', (barCtx) => {
        const p = getPalette();
        const ctx2d = barCtx.getContext('2d');
        const gradBlue = ctx2d.createLinearGradient(0, 0, 420, 0);
        gradBlue.addColorStop(0, '#0284c7');
        gradBlue.addColorStop(1, '#38bdf8');

        const amounts = [100000, 75000, 45000, 25000, 20000];
        const total = 265000;

        barChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: [
                    'Arquitecto Cloud / SRE',
                    'Dev Backend / IA & Sec',
                    'Servicios Cloud Azure',
                    'Software CI/CD y SAST',
                    'Hardware (2 Equipos)'
                ],
                datasets: [{
                    label: 'Inversión (MXN)',
                    data: amounts,
                    backgroundColor: ['#0f2a4a', '#1d4ed8', gradBlue, '#06b6d4', '#64748b'],
                    hoverBackgroundColor: '#38bdf8',
                    borderRadius: 10,
                    barPercentage: 0.68
                }]
            },
            options: {
                indexAxis: 'y',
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
                            label: (ctx) => {
                                const val = ctx.raw;
                                const pct = ((val / total) * 100).toFixed(1);
                                return ` $${val.toLocaleString('es-MX')} MXN (${pct}%)`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: p.grid },
                        ticks: { color: p.muted, callback: (v) => `$${v / 1000}k` }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { color: p.text, font: { weight: '600', size: 11 } }
                    }
                }
            }
        });
    });

    initOnScroll('budgetDonutChart', (donutCtx) => {
        const p = getPalette();
        const centerTextPlugin = {
            id: 'centerText',
            afterDraw(chart) {
                const { ctx, chartArea: { left, right, top, bottom } } = chart;
                const cx = (left + right) / 2;
                const cy = (top + bottom) / 2;
                ctx.save();
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillStyle = isDarkMode() ? '#94a3b8' : '#64748b';
                ctx.font = '600 11px Plus Jakarta Sans, sans-serif';
                ctx.fillText('INVERSIÓN TOTAL', cx, cy - 12);
                ctx.fillStyle = isDarkMode() ? '#f8fafc' : '#0f172a';
                ctx.font = '800 18px Plus Jakarta Sans, sans-serif';
                ctx.fillText('$265,000', cx, cy + 8);
                ctx.fillStyle = '#38bdf8';
                ctx.font = '700 11px Plus Jakarta Sans, sans-serif';
                ctx.fillText('MXN', cx, cy + 25);
                ctx.restore();
            }
        };

        donutChart = new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Factibilidad Operativa ($175,000)', 'Factibilidad Tecnológica ($90,000)'],
                datasets: [{
                    data: [175000, 90000],
                    backgroundColor: ['#0f2a4a', '#0078d4'],
                    hoverOffset: 10,
                    borderWidth: 4,
                    borderColor: p.border
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                animation: { duration: 1050, easing: 'easeOutBack' },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: p.text, padding: 16, usePointStyle: true, pointStyle: 'circle', font: { size: 12, weight: '600' } }
                    },
                    tooltip: {
                        backgroundColor: p.tooltipBg,
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: (ctx) => {
                                const pct = ((ctx.raw / 265000) * 100).toFixed(1);
                                return ` $${ctx.raw.toLocaleString('es-MX')} MXN (${pct}%)`;
                            }
                        }
                    }
                }
            },
            plugins: [centerTextPlugin]
        });
    });

    initOnScroll('roiLineChart', (roiCtx) => {
        const months = Array.from({ length: 12 }, (_, i) => `Mes ${i + 1}`);
        const initial = calcSeries(lastSim.clientes, lastSim.cuota);
        const ctx2d = roiCtx.getContext('2d');
        const fillRev = ctx2d.createLinearGradient(0, 0, 0, 220);
        fillRev.addColorStop(0, 'rgba(56, 189, 248, 0.38)');
        fillRev.addColorStop(1, 'rgba(56, 189, 248, 0.0)');

        roiChart = new Chart(roiCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Ingresos Acumulados',
                        data: initial.rev,
                        borderColor: '#38bdf8',
                        backgroundColor: fillRev,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        borderWidth: 2.5
                    },
                    {
                        label: 'Costos Acumulados',
                        data: initial.cost,
                        borderColor: '#f59e0b',
                        borderDash: [6, 4],
                        fill: false,
                        tension: 0.2,
                        pointRadius: 2.5,
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 950, easing: 'easeOutQuart' },
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { color: '#cbd5e1', usePointStyle: true, font: { size: 11 } }
                    },
                    tooltip: {
                        backgroundColor: '#020617',
                        padding: 10,
                        cornerRadius: 10,
                        callbacks: {
                            label: (ctx) => ` ${ctx.dataset.label}: $${ctx.raw.toLocaleString('es-MX')}`
                        }
                    }
                },
                scales: {
                    x: { grid: { color: 'rgba(255,255,255,0.06)' }, ticks: { color: '#94a3b8', font: { size: 10 } } },
                    y: {
                        grid: { color: 'rgba(255,255,255,0.08)' },
                        ticks: { color: '#94a3b8', font: { size: 10 }, callback: (v) => `$${v / 1000}k` }
                    }
                }
            }
        });
    });

    window.addEventListener('roi-sim-update', (e) => {
        lastSim = e.detail;
        if (!roiChart) return;
        const updated = calcSeries(lastSim.clientes, lastSim.cuota);
        roiChart.data.datasets[0].data = updated.rev;
        roiChart.data.datasets[1].data = updated.cost;
        roiChart.update('none');
    });

    window.addEventListener('azurecore-theme-changed', () => {
        const p = getPalette();
        if (barChart) {
            barChart.options.scales.x.grid.color = p.grid;
            barChart.options.scales.x.ticks.color = p.muted;
            barChart.options.scales.y.ticks.color = p.text;
            barChart.options.plugins.tooltip.backgroundColor = p.tooltipBg;
            barChart.update();
        }
        if (donutChart) {
            donutChart.data.datasets[0].borderColor = p.border;
            donutChart.options.plugins.legend.labels.color = p.text;
            donutChart.options.plugins.tooltip.backgroundColor = p.tooltipBg;
            donutChart.update();
        }
    });
});
