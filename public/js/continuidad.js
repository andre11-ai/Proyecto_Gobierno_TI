window.biaTacticoWidget = function () {
    const src = window.AZURECORE_CONTINUIDAD || {};
    return {
        procesos: src.biaTactico || [],
        ventanas: src.ventanas || [],
        activeIdx: 0,
        tiempoIdx: 3,
        playing: false,
        timer: null,

        get current() {
            return this.procesos[this.activeIdx] || {
                id: '', nombre: '', area: '', responsable: '',
                rpo: '', rto: '', mtpod: '', rto_idx: 3, mtpod_idx: 4,
                mbco: '', impactos: [], actividades: [], entradas: [], salidas: []
            };
        },

        selectProceso(idx) {
            this.stopPlay();
            this.activeIdx = idx;
            this.tiempoIdx = this.procesos[idx]?.rto_idx ?? 3;
        },

        togglePlay() {
            if (this.playing) {
                this.stopPlay();
                return;
            }
            this.playing = true;
            if (this.tiempoIdx >= this.ventanas.length - 1) {
                this.tiempoIdx = 0;
            }
            this.timer = setInterval(() => {
                if (this.tiempoIdx < this.ventanas.length - 1) {
                    this.tiempoIdx += 1;
                } else {
                    this.stopPlay();
                }
            }, 900);
        },

        stopPlay() {
            this.playing = false;
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },

        contarAltos() {
            const lista = this.current.impactos || [];
            return lista.filter((imp) => imp.niveles[this.tiempoIdx] === 'A').length;
        },

        estadoTiempo() {
            const rtoIdx = this.current.rto_idx;
            const mtpodIdx = this.current.mtpod_idx;

            if (this.tiempoIdx < rtoIdx) {
                return {
                    texto: 'Dentro de ventana segura (antes de RTO)',
                    clase: 'bg-emerald-50 text-emerald-800 border-emerald-200'
                };
            }
            if (this.tiempoIdx < mtpodIdx) {
                return {
                    texto: 'Alerta: Umbral RTO alcanzado — Recuperar en modo MBCO',
                    clase: 'bg-amber-50 text-amber-800 border-amber-200'
                };
            }
            return {
                texto: 'Crítico: MTPoD superado — Impacto inaceptable para el negocio',
                clase: 'bg-rose-50 text-rose-800 border-rose-200'
            };
        }
    };
};

window.biaOperacionalWidget = function () {
    const src = window.AZURECORE_CONTINUIDAD || {};
    return {
        recursos: (src.biaOperacional && src.biaOperacional.recursos) ? src.biaOperacional.recursos : [],
        filtroPrio: 0,
        filtroCat: 'TODAS',
        busqueda: '',

        filtrados() {
            const q = this.busqueda.trim().toLowerCase();
            return this.recursos.filter((r) => {
                const okPrio = this.filtroPrio === 0 || r.prioridad === this.filtroPrio;
                const okCat = this.filtroCat === 'TODAS' || r.categoria === this.filtroCat;
                const okQuery = q === '' || `${r.nombre} ${r.desc} ${r.categoria}`.toLowerCase().includes(q);
                return okPrio && okCat && okQuery;
            });
        }
    };
};

window.warRoomWidget = function () {
    const src = window.AZURECORE_CONTINUIDAD || {};
    const playbooks = (src.bcpDrp && src.bcpDrp.playbooks) ? src.bcpDrp.playbooks : [];
    const initialDone = {};
    playbooks.forEach((pb) => {
        initialDone[pb.id] = [];
    });

    return {
        playbooks,
        pbIdx: 0,
        severidadActiva: 3,
        completedMap: initialDone,

        get currentPb() {
            return this.playbooks[this.pbIdx] || {
                id: 'esc1', tipo: 'DRP', titulo: '', activos: '',
                criticidad: '', rto: '', rpo: '', severidad: 3, pasos: []
            };
        },

        selectPlaybook(idx) {
            this.pbIdx = idx;
            const pb = this.playbooks[idx];
            if (pb && pb.severidad) {
                this.severidadActiva = pb.severidad;
            }
        },

        toggleStep(sIdx) {
            const id = this.currentPb.id;
            const list = this.completedMap[id] || [];
            if (list.includes(sIdx)) {
                this.completedMap[id] = list.filter((i) => i !== sIdx);
            } else {
                this.completedMap[id] = [...list, sIdx];
            }
        },

        isStepDone(sIdx) {
            const list = this.completedMap[this.currentPb.id] || [];
            return list.includes(sIdx);
        },

        resetSteps() {
            this.completedMap[this.currentPb.id] = [];
        },

        progresoPct() {
            const total = this.currentPb.pasos.length;
            if (!total) return 0;
            const done = (this.completedMap[this.currentPb.id] || []).length;
            return Math.round((done / total) * 100);
        },

        faseAlcanzada(faseIndex) {
            const pct = this.progresoPct();
            if (faseIndex === 0) return true;
            if (faseIndex === 1) return pct >= 25;
            if (faseIndex === 2) return pct >= 50;
            return pct === 100;
        }
    };
};

document.addEventListener('DOMContentLoaded', () => {
    const src = window.AZURECORE_CONTINUIDAD;
    if (!src) return;

    const isDark = () => document.documentElement.classList.contains('dark');
    const getPalette = () => ({
        text: isDark() ? '#cbd5e1' : '#334155',
        muted: isDark() ? '#94a3b8' : '#64748b',
        grid: isDark() ? 'rgba(148, 163, 184, 0.14)' : '#e2e8f0',
        border: isDark() ? '#0d182b' : '#ffffff',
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

    let contBarChart = null;
    let recDonutChart = null;

    initOnScroll('continuidadBarChart', (barCanvas) => {
        const p = getPalette();
        const procesos = src.biaTactico || [];

        contBarChart = new Chart(barCanvas, {
            type: 'bar',
            data: {
                labels: procesos.map((pr) => pr.id),
                datasets: [
                    {
                        label: 'MTPoD / MAO (Máx. Tolerable)',
                        data: procesos.map((pr) => pr.mtpod_horas),
                        backgroundColor: 'rgba(190, 18, 60, 0.88)',
                        hoverBackgroundColor: '#e11d48',
                        borderRadius: 6,
                        barPercentage: 0.78
                    },
                    {
                        label: 'RTO (Recuperación Objetivo)',
                        data: procesos.map((pr) => pr.rto_horas),
                        backgroundColor: 'rgba(0, 120, 212, 0.9)',
                        hoverBackgroundColor: '#38bdf8',
                        borderRadius: 6,
                        barPercentage: 0.78
                    },
                    {
                        label: 'RPO (Pérdida Máx. Datos)',
                        data: procesos.map((pr) => pr.rpo_horas),
                        backgroundColor: 'rgba(15, 42, 74, 0.9)',
                        hoverBackgroundColor: '#10b981',
                        borderRadius: 6,
                        barPercentage: 0.78
                    }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 1000, easing: 'easeOutQuart' },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: p.text, usePointStyle: true, padding: 14, font: { size: 11, weight: '600' } }
                    },
                    tooltip: {
                        backgroundColor: p.tooltipBg,
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: (ctx) => {
                                const val = ctx.raw;
                                if (val < 1) {
                                    return ` ${ctx.dataset.label}: ${Math.round(val * 60)} min`;
                                }
                                return ` ${ctx.dataset.label}: ${val} h`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        suggestedMax: 26,
                        grid: { color: p.grid },
                        ticks: { color: p.muted, callback: (v) => `${v}h` }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { color: p.text, font: { weight: '700', size: 11 } }
                    }
                }
            }
        });
    });

    initOnScroll('recursosDonutChart', (donutCanvas) => {
        const p = getPalette();
        const res = src.biaOperacional.resumen;

        const centerPlugin = {
            id: 'recursosCenterText',
            afterDraw(chart) {
                const { ctx, chartArea: { left, right, top, bottom } } = chart;
                const cx = (left + right) / 2;
                const cy = (top + bottom) / 2;
                ctx.save();
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillStyle = isDark() ? '#f8fafc' : '#0f172a';
                ctx.font = '800 24px Plus Jakarta Sans, sans-serif';
                ctx.fillText(String(res.total), cx, cy - 10);
                ctx.fillStyle = isDark() ? '#94a3b8' : '#64748b';
                ctx.font = '600 11px Plus Jakarta Sans, sans-serif';
                ctx.fillText('Recursos', cx, cy + 10);
                ctx.fillStyle = '#38bdf8';
                ctx.font = '700 10px Plus Jakarta Sans, sans-serif';
                ctx.fillText('8 CATEGORÍAS', cx, cy + 25);
                ctx.restore();
            }
        };

        recDonutChart = new Chart(donutCanvas, {
            type: 'doughnut',
            data: {
                labels: [
                    `Prioridad 1 — Crítica (${res.p1})`,
                    `Prioridad 2 — Media (${res.p2})`,
                    `Prioridad 3 — Diferida (${res.p3})`
                ],
                datasets: [{
                    data: [res.p1, res.p2, res.p3],
                    backgroundColor: ['#be123c', '#d97706', '#475569'],
                    hoverOffset: 10,
                    borderWidth: 4,
                    borderColor: p.border
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                animation: { duration: 1050, easing: 'easeOutBack' },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: p.text, usePointStyle: true, padding: 14, font: { size: 11, weight: '600' } }
                    },
                    tooltip: {
                        backgroundColor: p.tooltipBg,
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: (ctx) => {
                                const pct = ((ctx.raw / res.total) * 100).toFixed(1);
                                return ` ${ctx.raw} recursos (${pct}%)`;
                            }
                        }
                    }
                }
            },
            plugins: [centerPlugin]
        });
    });

    window.addEventListener('azurecore-theme-changed', () => {
        const p = getPalette();
        if (contBarChart) {
            contBarChart.options.scales.x.grid.color = p.grid;
            contBarChart.options.scales.x.ticks.color = p.muted;
            contBarChart.options.scales.y.ticks.color = p.text;
            contBarChart.options.plugins.legend.labels.color = p.text;
            contBarChart.options.plugins.tooltip.backgroundColor = p.tooltipBg;
            contBarChart.update();
        }
        if (recDonutChart) {
            recDonutChart.data.datasets[0].borderColor = p.border;
            recDonutChart.options.plugins.legend.labels.color = p.text;
            recDonutChart.options.plugins.tooltip.backgroundColor = p.tooltipBg;
            recDonutChart.update();
        }
    });
});
