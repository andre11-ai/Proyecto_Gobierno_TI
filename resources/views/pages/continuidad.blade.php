@extends('layouts.app')

@section('title', 'Continuidad ISO 22301 — BIAs y Plan BCP/DRP | AzureCore México')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/continuidad.css') }}">
@endpush

@section('content')
    <section class="hero-mesh text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-3 mb-3">
                <span class="px-3 py-1 rounded-full bg-sky-500/20 border border-sky-400/30 text-sky-300 text-xs font-bold">ISO 22301:2012 • Cláusula 8.2.2 y 8.5</span>
                <span class="px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-bold">19 / 19 Componentes Completos</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4">Continuidad del Negocio y Recuperación (BIAs • BCP/DRP)</h1>
            <p class="text-slate-300 max-w-2xl text-base leading-relaxed">
                Análisis de Impacto al Negocio Táctico (3 procesos), BIA Operacional (35 recursos en 8 categorías) y Plan de Continuidad y Recuperación ante Desastres protegiendo el SLA del <strong>99.9%</strong> en Microsoft Azure.
            </p>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-10">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 backdrop-blur-sm">
                    <p class="text-xs text-slate-400">RPO Base de Datos</p>
                    <p class="text-3xl font-extrabold mt-1">10m</p>
                    <p class="text-xs text-sky-400 mt-1">Azure SQL PITR (35 días)</p>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 backdrop-blur-sm">
                    <p class="text-xs text-slate-400">RTO Proceso Crítico</p>
                    <p class="text-3xl font-extrabold mt-1">1h</p>
                    <p class="text-xs text-emerald-400 mt-1">43.8 min SLA • MTPoD &lt; 2 h</p>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 backdrop-blur-sm">
                    <p class="text-xs text-slate-400">Recursos Priorizados</p>
                    <p class="text-3xl font-extrabold mt-1">{{ $data['bia_operacional']['resumen']['total'] }}</p>
                    <p class="text-xs text-rose-400 mt-1">{{ $data['bia_operacional']['resumen']['p1'] }} Críticos (Prioridad 1)</p>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 backdrop-blur-sm">
                    <p class="text-xs text-slate-400">Playbooks BCP / DRP</p>
                    <p class="text-3xl font-extrabold mt-1">4</p>
                    <p class="text-xs text-amber-400 mt-1">Escenarios ejecutables</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-slate-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 reveal">
                <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm card-lift">
                    <h2 class="font-bold text-slate-900 mb-1">Parámetros de Continuidad por Proceso (Horas)</h2>
                    <p class="text-xs text-slate-500 mb-4">Comparativa entre Pérdida Máxima (RPO), Recuperación Objetivo (RTO) y Tolerancia Máxima (MTPoD)</p>
                    <div class="h-72">
                        <canvas id="continuidadBarChart"></canvas>
                    </div>
                </div>
                <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm card-lift">
                    <h2 class="font-bold text-slate-900 mb-1">Priorización de Recursos (BIA Operacional)</h2>
                    <p class="text-xs text-slate-500 mb-4">Distribución de 35 recursos críticos en 8 categorías ISO 22301</p>
                    <div class="h-72">
                        <canvas id="recursosDonutChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="bia-tactico" class="py-20 bg-white" x-data="biaTacticoWidget()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-10 reveal">
                <div>
                    <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">01 • BIA Táctico Interactivo (3 Procesos)</p>
                    <h2 class="text-3xl font-extrabold text-slate-900">Impacto Progresivo en el Tiempo y Mapa de Calor</h2>
                    <p class="text-sm text-slate-500 mt-1">Selecciona un proceso y mueve la línea de tiempo (o pulsa Simular) para ver cómo escala el impacto al cruzar RTO y MTPoD.</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <template x-for="(proc, idx) in procesos" :key="proc.id">
                        <button type="button" @click="selectProceso(idx)"
                            :class="activeIdx === idx ? 'bg-slate-900 text-white shadow-md' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            class="px-4 py-2.5 rounded-xl text-xs font-bold active:scale-95 transition">
                            <span x-text="proc.id"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="bg-slate-50 rounded-3xl border border-slate-200 p-6 sm:p-8 mb-8 reveal">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-slate-200">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="font-mono text-xs font-extrabold px-2.5 py-1 rounded-lg bg-sky-600 text-white" x-text="current.id"></span>
                            <span class="text-xs font-semibold text-slate-500" x-text="current.area"></span>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900" x-text="current.nombre"></h3>
                        <p class="text-xs text-slate-500 mt-1">Responsable: <strong class="text-slate-800" x-text="current.responsable"></strong></p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <div class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-center">
                            <p class="text-[10px] uppercase font-bold text-slate-400">RPO</p>
                            <p class="text-sm font-extrabold text-slate-900" x-text="current.rpo"></p>
                        </div>
                        <div class="px-4 py-2.5 rounded-xl bg-sky-50 border border-sky-200 text-center">
                            <p class="text-[10px] uppercase font-bold text-sky-600">RTO Objetivo</p>
                            <p class="text-sm font-extrabold text-sky-800" x-text="current.rto"></p>
                        </div>
                        <div class="px-4 py-2.5 rounded-xl bg-rose-50 border border-rose-200 text-center">
                            <p class="text-[10px] uppercase font-bold text-rose-600">MTPoD / MAO</p>
                            <p class="text-sm font-extrabold text-rose-800" x-text="current.mtpod"></p>
                        </div>
                    </div>
                </div>

                <div class="py-6 border-b border-slate-200">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-3">
                        <div class="flex items-center gap-3">
                            <button type="button" @click="togglePlay()"
                                class="btn-shimmer inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-500 hover:bg-sky-400 text-slate-950 font-bold text-xs active:scale-95 transition">
                                <span x-text="playing ? '⏸ Pausar simulación' : '▶ Simular caída progresiva'"></span>
                            </button>
                            <span class="text-xs font-semibold text-slate-600">
                                Ventana evaluada: <strong class="text-sky-700 font-mono text-sm" x-text="ventanas[tiempoIdx]"></strong>
                            </span>
                        </div>

                        <div class="px-3.5 py-2 rounded-xl text-xs font-bold border transition"
                             :class="estadoTiempo().clase">
                            <span x-text="estadoTiempo().texto"></span>
                        </div>
                    </div>

                    <input type="range" min="0" max="10" step="1" x-model.number="tiempoIdx" @input="stopPlay()"
                           class="w-full accent-sky-500 cursor-pointer">
                    <div class="flex justify-between text-[10px] font-mono text-slate-400 mt-1 px-0.5">
                        <template x-for="(v, i) in ventanas" :key="i">
                            <span :class="tiempoIdx === i ? 'text-sky-600 font-extrabold' : ''" x-text="v"></span>
                        </template>
                    </div>
                </div>

                <div class="mt-6 overflow-x-auto bg-white rounded-2xl border border-slate-200">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-900 text-white uppercase text-[10px]">
                                <th class="py-3 px-4 min-w-[180px]">Tipo de Impacto (N / B / M / A)</th>
                                <template x-for="(v, i) in ventanas" :key="i">
                                    <th class="py-3 px-1.5 text-center font-mono"
                                        :class="tiempoIdx === i ? 'bg-sky-600 text-white' : ''"
                                        x-text="v"></th>
                                </template>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="imp in current.impactos" :key="imp.tipo">
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-2.5 px-4 font-bold text-slate-800" x-text="imp.tipo"></td>
                                    <template x-for="(lvl, ci) in imp.niveles" :key="ci">
                                        <td class="py-2 px-1 text-center transition"
                                            :class="{
                                                'hm-col-active': tiempoIdx === ci && ci < current.mtpod_idx,
                                                'hm-col-mtpod': tiempoIdx === ci && ci >= current.mtpod_idx
                                            }">
                                            <span class="hm-cell" :class="'hm-' + lvl" x-text="lvl"></span>
                                        </td>
                                    </template>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 mt-4 text-[11px] text-slate-500">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center gap-1.5"><span class="hm-cell hm-N">N</span> No aplica</span>
                        <span class="inline-flex items-center gap-1.5"><span class="hm-cell hm-B">B</span> Bajo</span>
                        <span class="inline-flex items-center gap-1.5"><span class="hm-cell hm-M">M</span> Medio</span>
                        <span class="inline-flex items-center gap-1.5"><span class="hm-cell hm-A">A</span> Alto / Crítico</span>
                    </div>
                    <span class="font-semibold text-sky-700" x-text="'Impactos Altos en ' + ventanas[tiempoIdx] + ': ' + contarAltos() + ' de 9'"></span>
                </div>

                <div class="mt-7 p-5 rounded-2xl hero-mesh text-white border border-sky-500/30">
                    <p class="text-[11px] uppercase tracking-widest font-bold text-sky-400 mb-1">Objetivo Mínimo de Continuidad del Negocio (MBCO)</p>
                    <p class="text-sm text-slate-200 leading-relaxed" x-text="current.mbco"></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                    <template x-for="act in current.actividades" :key="act.id">
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 card-lift">
                            <span class="font-mono text-[11px] font-bold px-2.5 py-0.5 rounded bg-sky-50 text-sky-700" x-text="act.id"></span>
                            <h4 class="font-bold text-slate-900 text-sm mt-2 mb-1" x-text="act.nombre"></h4>
                            <p class="text-xs text-slate-600 leading-relaxed" x-text="act.mecanismo"></p>
                        </div>
                    </template>
                </div>

                <div class="mt-8 pt-8 border-t border-slate-200">
                    <p class="text-xs font-bold uppercase tracking-widest text-sky-600 mb-4 text-center">Flujo de Interdependencias Operativas</p>
                    <div class="grid grid-cols-1 lg:grid-cols-11 gap-4 items-center">
                        <div class="lg:col-span-4 space-y-3">
                            <p class="text-[11px] font-bold uppercase text-slate-400 text-center lg:text-left">Recibe información de:</p>
                            <template x-for="ent in current.entradas" :key="ent.origen">
                                <div class="bg-white p-3.5 rounded-xl border border-sky-200 text-xs">
                                    <p class="font-bold text-sky-700" x-text="ent.origen"></p>
                                    <p class="text-slate-600 mt-0.5" x-text="ent.detalle"></p>
                                </div>
                            </template>
                        </div>

                        <div class="hidden lg:flex lg:col-span-1 justify-center">
                            <svg viewBox="0 0 60 120" class="w-14 h-28" aria-hidden="true">
                                <path d="M 2 20 C 30 20, 30 60, 56 60" class="interdep-line"></path>
                                <path d="M 2 60 L 56 60" class="interdep-line"></path>
                                <path d="M 2 100 C 30 100, 30 60, 56 60" class="interdep-line"></path>
                                <polygon points="50,55 59,60 50,65" fill="#38bdf8"></polygon>
                            </svg>
                        </div>

                        <div class="lg:col-span-1 flex justify-center">
                            <div class="w-full py-5 px-3 rounded-2xl bg-[#061326] text-white text-center border-2 border-sky-400 shadow-lg">
                                <p class="font-mono text-xs font-extrabold text-sky-300" x-text="current.id"></p>
                                <p class="text-[10px] text-slate-400 mt-1">Proceso Activo</p>
                            </div>
                        </div>

                        <div class="hidden lg:flex lg:col-span-1 justify-center">
                            <svg viewBox="0 0 60 120" class="w-14 h-28" aria-hidden="true">
                                <path d="M 2 60 C 30 60, 30 20, 56 20" class="interdep-line-out"></path>
                                <path d="M 2 60 L 56 60" class="interdep-line-out"></path>
                                <path d="M 2 60 C 30 60, 30 100, 56 100" class="interdep-line-out"></path>
                                <polygon points="50,55 59,60 50,65" fill="#34d399"></polygon>
                            </svg>
                        </div>

                        <div class="lg:col-span-4 space-y-3">
                            <p class="text-[11px] font-bold uppercase text-slate-400 text-center lg:text-left">Envía información hacia:</p>
                            <template x-for="sal in current.salidas" :key="sal.destino">
                                <div class="bg-white p-3.5 rounded-xl border border-emerald-200 text-xs">
                                    <p class="font-bold text-emerald-700" x-text="sal.destino"></p>
                                    <p class="text-slate-600 mt-0.5" x-text="sal.detalle"></p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="bia-operacional" class="py-20 bg-slate-50 border-y border-slate-200" x-data="biaOperacionalWidget()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10 reveal">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">02 • BIA Operacional (SRV-AZR-001)</p>
                <h2 class="text-3xl font-extrabold text-slate-900">Matriz de RPO y 35 Recursos Críticos Priorizados</h2>
                <p class="text-sm text-slate-500 mt-1">Responsable general: Hernández Moreno Ángel Axel (Jefe de Área TI) • Escala ISO 22301 del 1 (Crítica) al 3 (Diferida).</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-12 reveal">
                @foreach ($data['bia_operacional']['rpo'] as $rpo)
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 card-lift flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-sky-600">RPO Objetivo</span>
                                <span class="px-2.5 py-1 rounded-full bg-sky-50 text-sky-800 font-extrabold text-xs">{{ $rpo['rpo'] }}</span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-sm mb-1">{{ $rpo['activo'] }}</h3>
                            <p class="text-xs text-slate-500 mb-3">{{ $rpo['tipo'] }}</p>
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">{{ $rpo['estrategia'] }}</p>
                        </div>
                        <div>
                            <div class="rpo-bar-track">
                                <div class="rpo-bar-fill" style="width: {{ $rpo['nivel'] }}%"></div>
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1.5 text-right">Frecuencia / resiliencia de respaldo</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm reveal">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="filtroPrio = 0" :class="filtroPrio === 0 ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600'" class="px-3.5 py-2 rounded-xl text-xs font-bold active:scale-95 transition">Todas (35)</button>
                        <button type="button" @click="filtroPrio = 1" :class="filtroPrio === 1 ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-700'" class="px-3.5 py-2 rounded-xl text-xs font-bold active:scale-95 transition">P1 Crítica (22)</button>
                        <button type="button" @click="filtroPrio = 2" :class="filtroPrio === 2 ? 'bg-amber-500 text-white' : 'bg-amber-50 text-amber-800'" class="px-3.5 py-2 rounded-xl text-xs font-bold active:scale-95 transition">P2 Media (9)</button>
                        <button type="button" @click="filtroPrio = 3" :class="filtroPrio === 3 ? 'bg-slate-700 text-white' : 'bg-slate-100 text-slate-600'" class="px-3.5 py-2 rounded-xl text-xs font-bold active:scale-95 transition">P3 Diferida (4)</button>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <select x-model="filtroCat" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 focus:outline-none focus:border-sky-500">
                            <option value="TODAS">Todas las categorías (8)</option>
                            @foreach ($data['bia_operacional']['categorias'] as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                        <input type="text" x-model="busqueda" placeholder="Buscar recurso (ej. UPS, SQL, MFA)..."
                               class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:outline-none focus:border-sky-500 sm:w-56">
                    </div>
                </div>

                <p class="text-xs text-slate-500 mb-4">
                    Mostrando <strong class="text-slate-900" x-text="filtrados().length"></strong> de 35 recursos críticos.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <template x-for="(r, idx) in filtrados()" :key="r.categoria + '-' + r.nombre">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 card-lift flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-sky-700" x-text="r.categoria"></span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold"
                                          :class="r.prioridad === 1 ? 'bg-rose-100 text-rose-800' : (r.prioridad === 2 ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-700')"
                                          x-text="r.prioridad === 1 ? 'P1 • Alta' : (r.prioridad === 2 ? 'P2 • Media' : 'P3 • Baja')"></span>
                                </div>
                                <h4 class="font-bold text-slate-900 text-sm mb-1" x-text="r.nombre"></h4>
                                <p class="text-xs text-slate-600 leading-relaxed" x-text="r.desc"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <section id="bcp-drp" class="py-20 bg-white" x-data="warRoomWidget()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10 reveal">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">03 • Plan de Continuidad (BCP / DRP — ISO 22301)</p>
                <h2 class="text-3xl font-extrabold text-slate-900">War Room: Activación, Fases y Playbooks Ejecutables</h2>
                <p class="text-sm text-slate-500 mt-1">Simula un nivel de severidad, selecciona un escenario crítico y marca cada paso del Playbook para recorrer el ciclo hasta el Failback.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-12 reveal">
                @foreach ($data['bcp_drp']['severidades'] as $sev)
                    <button type="button" @click="severidadActiva = {{ $sev['nivel'] }}"
                        :class="severidadActiva === {{ $sev['nivel'] }} ? 'ring-2 ring-{{ $sev['color'] }}-500 bg-{{ $sev['color'] }}-50/70 shadow-lg' : 'bg-slate-50 hover:border-slate-300'"
                        class="text-left p-6 rounded-2xl border border-slate-200 transition card-lift">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-{{ $sev['color'] }}-100 text-{{ $sev['color'] }}-800">{{ $sev['badge'] }}</span>
                            <span class="w-2.5 h-2.5 rounded-full text-{{ $sev['color'] }}-500 bg-{{ $sev['color'] }}-500"
                                  :class="severidadActiva === {{ $sev['nivel'] }} ? 'crisis-beacon' : ''"></span>
                        </div>
                        <h3 class="font-extrabold text-slate-900 text-base">{{ $sev['titulo'] }}</h3>
                        <p class="text-xs font-semibold text-slate-500 mb-3">{{ $sev['subtitulo'] }} • {{ $sev['tiempo_accion'] }}</p>
                        <p class="text-xs text-slate-600 leading-relaxed mb-2"><strong>Disparadores:</strong> {{ $sev['disparadores'] }}</p>
                        <p class="text-xs text-slate-700 leading-relaxed"><strong>Acción:</strong> {{ $sev['respuesta'] }}</p>
                    </button>
                @endforeach
            </div>

            <div class="mb-12 reveal">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                    <h3 class="text-xl font-extrabold text-slate-900">Ciclo Operativo en 4 Fases (BCP / DRP)</h3>
                    <span class="text-xs font-bold text-sky-700" x-text="'Progreso de recuperación en Playbook: ' + progresoPct() + '%'"></span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($data['bcp_drp']['fases'] as $fi => $fase)
                        <div class="phase-card p-5 rounded-2xl bg-slate-50 border border-slate-200"
                             :class="faseAlcanzada({{ $fi }}) ? 'phase-reached' : 'opacity-75'">
                            <div class="flex items-center justify-between mb-3">
                                <span class="font-mono text-xs font-extrabold px-2.5 py-1 rounded-lg bg-slate-900 text-sky-400">FASE {{ $fase['num'] }}</span>
                                <span class="text-[11px] font-bold text-slate-500">{{ $fase['tiempo'] }}</span>
                            </div>
                            <h4 class="font-bold text-slate-900 text-sm mb-2">{{ $fase['titulo'] }}</h4>
                            <ul class="space-y-1.5 text-xs text-slate-600 mb-4">
                                @foreach ($fase['items'] as $it)
                                    <li class="flex gap-1.5"><span class="text-sky-600 font-bold">•</span><span>{{ $it }}</span></li>
                                @endforeach
                            </ul>
                            <div class="pt-3 border-t border-slate-200 text-[11px] font-bold text-sky-700">
                                Resp.: {{ $fase['resp'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="hero-mesh text-white rounded-3xl p-6 sm:p-8 border border-sky-500/30 shadow-xl mb-14 reveal">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-white/10">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-sky-400 mb-1">Simulador Interactivo de Playbooks</p>
                        <h3 class="text-2xl font-extrabold">4 Escenarios Críticos de Recuperación</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="(pb, idx) in playbooks" :key="pb.id">
                            <button type="button" @click="selectPlaybook(idx)"
                                :class="pbIdx === idx ? 'bg-sky-500 text-slate-950 font-extrabold shadow-lg shadow-sky-500/25' : 'bg-white/10 text-slate-200 hover:bg-white/15'"
                                class="px-3.5 py-2 rounded-xl text-xs font-bold active:scale-95 transition">
                                <span x-text="'Esc. ' + (idx + 1) + ' (' + pb.tipo + ')'"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-6 items-start">
                    <div class="lg:col-span-5 space-y-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-1 rounded-full bg-rose-500/25 border border-rose-400/40 text-rose-200 text-xs font-extrabold" x-text="currentPb.tipo"></span>
                            <span class="font-mono text-xs text-sky-300" x-text="currentPb.activos"></span>
                        </div>
                        <h4 class="text-xl font-extrabold leading-snug" x-text="currentPb.titulo"></h4>
                        <p class="text-xs text-amber-300 font-semibold" x-text="currentPb.criticidad"></p>

                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                                <p class="text-[11px] text-slate-400">Meta RTO</p>
                                <p class="text-lg font-extrabold text-sky-300 mt-0.5" x-text="currentPb.rto"></p>
                            </div>
                            <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                                <p class="text-[11px] text-slate-400">Meta RPO / Contención</p>
                                <p class="text-lg font-extrabold text-emerald-300 mt-0.5" x-text="currentPb.rpo"></p>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                            <div class="flex justify-between text-xs mb-2">
                                <span class="text-slate-300 font-semibold">Avance del Playbook</span>
                                <span class="font-extrabold text-emerald-300" x-text="progresoPct() + '%'"></span>
                            </div>
                            <div class="h-2.5 rounded-full bg-white/10 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-sky-400 to-emerald-400 transition-all duration-300"
                                     :style="'width:' + progresoPct() + '%'"></div>
                            </div>
                            <div class="mt-3 flex items-center justify-between">
                                <span class="text-[11px]"
                                      :class="progresoPct() === 100 ? 'text-emerald-300 font-bold' : 'text-slate-400'"
                                      x-text="progresoPct() === 100 ? '✓ Servicio recuperado en modo MBCO — Listo para Failback' : 'Haz clic en cada paso para simular ejecución'"></span>
                                <button type="button" @click="resetSteps()" class="text-[11px] text-sky-300 hover:text-white underline">Reiniciar</button>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7 space-y-3">
                        <template x-for="(paso, sIdx) in currentPb.pasos" :key="currentPb.id + '-' + sIdx">
                            <button type="button" @click="toggleStep(sIdx)"
                                :class="isStepDone(sIdx) ? 'step-done' : 'bg-white/5 border-white/10 hover:bg-white/10'"
                                class="playbook-step w-full text-left p-4 rounded-2xl border flex items-start gap-3.5">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-extrabold shrink-0 mt-0.5 transition"
                                      :class="isStepDone(sIdx) ? 'bg-emerald-500 text-slate-950' : 'bg-sky-500/20 text-sky-300'"
                                      x-text="isStepDone(sIdx) ? '✓' : (sIdx + 1)"></span>
                                <span class="text-sm leading-relaxed"
                                      :class="isStepDone(sIdx) ? 'text-emerald-200 line-through opacity-85' : 'text-slate-100'"
                                      x-text="paso"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            <div class="mb-14 reveal">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">04 • Retorno a la Normalidad</p>
                <h3 class="text-2xl font-extrabold text-slate-900 mb-6">Protocolo de Failback y Lecciones Aprendidas</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($data['bcp_drp']['failback'] as $fb)
                        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 card-lift">
                            <span class="inline-flex w-8 h-8 rounded-xl bg-emerald-600 text-white font-extrabold text-sm items-center justify-center mb-3">{{ $fb['paso'] }}</span>
                            <h4 class="font-bold text-slate-900 text-sm mb-2">{{ $fb['titulo'] }}</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">{{ $fb['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mb-14 reveal">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">05 • Respuesta a Crisis</p>
                <h3 class="text-2xl font-extrabold text-slate-900 mb-6">Comité BCP / DRP y Canales de Escalamiento</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach ($data['bcp_drp']['comite'] as $c)
                        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm card-lift">
                            <p class="text-xs font-bold text-sky-600 uppercase tracking-wider mb-1">{{ $c['rol'] }}</p>
                            <h4 class="text-base font-extrabold text-slate-900">{{ $c['titular'] }} <span class="text-xs font-medium text-slate-500">({{ $c['cargo'] }})</span></h4>
                            <p class="text-xs font-mono text-emerald-700 mt-1.5 mb-3">{{ $c['contacto'] }}</p>
                            <p class="text-xs text-slate-600 leading-relaxed">{{ $c['funcion'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="reveal">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">06 • Cláusula 8.5 ISO 22301</p>
                <h3 class="text-2xl font-extrabold text-slate-900 mb-6">Calendario de Pruebas, Simulacros y Mantenimiento</h3>
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-900 text-white text-xs uppercase">
                                <th class="py-3.5 px-5">Actividad de Prueba / Revisión</th>
                                <th class="py-3.5 px-4 text-center">Frecuencia</th>
                                <th class="py-3.5 px-5">Objetivo de Validación</th>
                                <th class="py-3.5 px-5">Responsable</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($data['bcp_drp']['pruebas'] as $pr)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-4 px-5 font-bold text-slate-900">{{ $pr['actividad'] }}</td>
                                    <td class="py-4 px-4 text-center">
                                        <span class="px-3 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-extrabold">{{ $pr['frecuencia'] }}</span>
                                    </td>
                                    <td class="py-4 px-5 text-xs text-slate-600">{{ $pr['validacion'] }}</td>
                                    <td class="py-4 px-5 text-xs font-semibold text-slate-800">{{ $pr['responsable'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        window.AZURECORE_CONTINUIDAD = {
            ventanas: @json($data['ventanas_tiempo']),
            biaTactico: @json($data['bia_tactico']),
            biaOperacional: @json($data['bia_operacional']),
            bcpDrp: @json($data['bcp_drp'])
        };
    </script>
    <script src="{{ asset('js/continuidad.js') }}"></script>
@endpush
