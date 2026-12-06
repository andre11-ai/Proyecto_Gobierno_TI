@extends('layouts.app')

@section('title', 'Seguridad ISO 27001 — Activos y Riesgos | AzureCore México')

@section('content')
    <section class="hero-mesh text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-sky-400 font-bold text-xs uppercase tracking-widest mb-3">NCh-ISO 27001:2013 • Anexo A.8.1</p>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4">Inventario de Activos y Análisis de Riesgos</h1>
            <p class="text-slate-300 max-w-2xl text-base leading-relaxed">
                Identificación de 9 activos únicos en 3 procesos críticos, valoración cuantitativa CID, evaluación de vulnerabilidades/amenazas y clasificación de Infraestructuras Críticas (Grados IV y V).
            </p>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-10">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 backdrop-blur-sm">
                    <p class="text-xs text-slate-400">Activos Únicos</p>
                    <p class="text-3xl font-extrabold mt-1">{{ $data['resumen_iso']['total_activos'] }}</p>
                    <p class="text-xs text-sky-400 mt-1">3 procesos clave</p>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 backdrop-blur-sm">
                    <p class="text-xs text-slate-400">Valoración CID Alta</p>
                    <p class="text-3xl font-extrabold mt-1">{{ $data['resumen_iso']['cid_alta'] }} / 9</p>
                    <p class="text-xs text-amber-400 mt-1">Rango 11–15 pts</p>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 backdrop-blur-sm">
                    <p class="text-xs text-slate-400">Infraestructuras Críticas</p>
                    <p class="text-3xl font-extrabold mt-1">{{ $data['resumen_iso']['total_ic'] }}</p>
                    <p class="text-xs text-rose-400 mt-1">{{ $data['resumen_iso']['ic_grado_v'] }} Grado V • {{ $data['resumen_iso']['ic_grado_iv'] }} Grado IV</p>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 backdrop-blur-sm">
                    <p class="text-xs text-slate-400">Riesgo Máx / Promedio</p>
                    <p class="text-3xl font-extrabold mt-1">{{ $data['resumen_iso']['riesgo_maximo'] }}</p>
                    <p class="text-xs text-emerald-400 mt-1">Promedio: {{ $data['resumen_iso']['riesgo_promedio'] }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal mb-10">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">01 • Relación de Procesos</p>
                <h2 class="text-3xl font-extrabold text-slate-900">Los 3 Procesos Críticos del Servicio Azure</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                @foreach ($data['procesos'] as $idx => $proc)
                    <div class="bg-slate-50 rounded-2xl p-7 border border-slate-200 card-lift reveal reveal-delay-{{ $idx + 1 }}">
                        <span class="inline-block px-3 py-1 rounded-full bg-slate-900 text-sky-400 text-xs font-bold mb-4">{{ $proc['id'] }}</span>
                        <h3 class="text-lg font-bold text-slate-900 mb-3">{{ $proc['nombre'] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed mb-5">{{ $proc['descripcion'] }}</p>

                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Actividades Críticas</h4>
                        <ul class="space-y-1.5 text-xs text-slate-700 mb-5">
                            @foreach ($proc['actividades'] as $act)
                                <li class="flex gap-2"><span class="text-sky-600 font-bold">•</span><span>{{ $act }}</span></li>
                            @endforeach
                        </ul>

                        <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">Factores de Éxito</h4>
                        <ul class="space-y-1.5 text-xs text-emerald-900 bg-emerald-50 p-3.5 rounded-xl border border-emerald-200/70">
                            @foreach ($proc['exito'] as $ex)
                                <li class="flex gap-2"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-600 shrink-0 mt-0.5"></i><span>{{ $ex }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50 border-y border-slate-200" x-data="{ filtroProceso: 'TODOS', activoDetalle: null }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 reveal">
                <div>
                    <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">02 • Inventario y Matriz CID (ISO 27001)</p>
                    <h2 class="text-3xl font-extrabold text-slate-900">9 Activos de Información y Evaluación de Riesgo</h2>
                    <p class="text-sm text-slate-500 mt-1">Haz clic en cualquier fila para desplegar vulnerabilidades, amenazas y controles del Anexo A.</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach (['TODOS' => 'Todos (9)', 'AZR_INF_01' => 'AZR_INF_01', 'AZR_SEG_02' => 'AZR_SEG_02', 'AZR_DEV_03' => 'AZR_DEV_03'] as $key => $label)
                        <button type="button" @click="filtroProceso = '{{ $key }}'"
                            :class="filtroProceso === '{{ $key }}' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-sky-400'"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold active:scale-95 transition">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto reveal">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-900 text-white text-xs uppercase tracking-wider">
                            <th class="py-3.5 px-4">ID / Activo</th>
                            <th class="py-3.5 px-3 text-center">C / I / D</th>
                            <th class="py-3.5 px-3 text-center">Total CID</th>
                            <th class="py-3.5 px-3 text-center">Riesgo Total</th>
                            <th class="py-3.5 px-3 text-center">Grado IC</th>
                            <th class="py-3.5 px-4">Responsable</th>
                            <th class="py-3.5 px-4 text-right">Detalle</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($data['activos_riesgos'] as $idx => $a)
                            <tr x-show="filtroProceso === 'TODOS' || filtroProceso === '{{ $a['proceso'] }}'"
                                @click="activoDetalle = activoDetalle === {{ $idx }} ? null : {{ $idx }}"
                                class="hover:bg-sky-50/60 cursor-pointer transition">
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded">{{ $a['id'] }}</span>
                                        <span class="text-[11px] text-slate-400">{{ $a['proceso'] }}</span>
                                    </div>
                                    <p class="font-bold text-slate-900 mt-1">{{ $a['nombre'] }}</p>
                                </td>
                                <td class="py-4 px-3 text-center font-mono text-xs text-slate-600">{{ $a['c'] }} / {{ $a['i'] }} / {{ $a['d'] }}</td>
                                <td class="py-4 px-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $a['nivel_cid'] === 'Alto' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $a['total_cid'] }} ({{ $a['nivel_cid'] }})
                                    </span>
                                </td>
                                <td class="py-4 px-3 text-center">
                                    @php
                                        $badge = match($a['nivel_riesgo']) {
                                            'Crítico' => 'bg-rose-100 text-rose-800',
                                            'Alto' => 'bg-orange-100 text-orange-800',
                                            'Medio' => 'bg-amber-100 text-amber-800',
                                            default => 'bg-emerald-100 text-emerald-800',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $badge }}">
                                        {{ $a['riesgo'] }} • {{ $a['nivel_riesgo'] }}
                                    </span>
                                </td>
                                <td class="py-4 px-3 text-center">
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold {{ $a['es_ic'] ? 'bg-slate-900 text-rose-400' : 'bg-slate-100 text-slate-500' }}">
                                        Grado {{ $a['grado_ic'] }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-xs text-slate-600">{{ $a['responsable'] }}</td>
                                <td class="py-4 px-4 text-right text-sky-600 font-bold text-xs">
                                    <span x-text="activoDetalle === {{ $idx }} ? 'Ocultar ▲' : 'Ver ▼'"></span>
                                </td>
                            </tr>
                            <tr x-show="activoDetalle === {{ $idx }}" x-cloak class="bg-slate-50/90">
                                <td colspan="7" class="p-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                                            <p class="font-bold text-slate-900 mb-1">Descripción y Relaciones</p>
                                            <p class="text-slate-600 mb-2">{{ $a['descripcion'] }}</p>
                                            <p class="text-sky-700 font-semibold">Relacionado con: {{ $a['relaciones'] }}</p>
                                        </div>
                                        <div class="bg-white p-4 rounded-xl border border-amber-200">
                                            <p class="font-bold text-amber-900 mb-1">Vulnerabilidad (V3 = {{ $a['v3'] }})</p>
                                            <p class="text-slate-600">{{ $a['vulnerabilidad'] }}</p>
                                        </div>
                                        <div class="bg-white p-4 rounded-xl border border-rose-200">
                                            <p class="font-bold text-rose-900 mb-1">Amenaza (V4 = {{ $a['v4'] }}) y Evento</p>
                                            <p class="text-slate-600 mb-1"><strong>Amenaza:</strong> {{ $a['amenaza'] }}</p>
                                            <p class="text-rose-700"><strong>Riesgo:</strong> {{ $a['evento'] }}</p>
                                        </div>
                                        <div class="bg-white p-4 rounded-xl border border-emerald-200">
                                            <p class="font-bold text-emerald-900 mb-1">Controles ISO 27001 (Anexo A)</p>
                                            <p class="text-slate-600">{{ $a['controles'] }}</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-10 reveal">
                <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm card-lift" x-data="{ chartTab: 'barras' }">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div>
                            <h3 class="font-bold text-slate-900">Análisis Visual de Riesgos (ISO 27001)</h3>
                            <p class="text-xs text-slate-500">Alterna entre Riesgo Cuantitativo Total y Perfil C–I–D por activo</p>
                        </div>
                        <div class="flex gap-1.5 bg-slate-100 p-1 rounded-xl text-xs font-bold">
                            <button type="button"
                                @click="chartTab = 'barras'; $nextTick(() => window.dispatchEvent(new Event('resize')))"
                                :class="chartTab === 'barras' ? 'bg-slate-900 text-white' : 'text-slate-600'"
                                class="px-3 py-1.5 rounded-lg transition">
                                Barras de Riesgo
                            </button>
                            <button type="button"
                                @click="chartTab = 'radar'; $nextTick(() => window.dispatchEvent(new Event('resize')))"
                                :class="chartTab === 'radar' ? 'bg-slate-900 text-white' : 'text-slate-600'"
                                class="px-3 py-1.5 rounded-lg transition">
                                Radar C–I–D
                            </button>
                        </div>
                    </div>
                    <div class="h-80" x-show="chartTab === 'barras'">
                        <canvas id="riskChart"></canvas>
                    </div>
                    <div class="h-80" x-show="chartTab === 'radar'" x-cloak>
                        <canvas id="cidRadarChart"></canvas>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm card-lift">
                    <h3 class="font-bold text-slate-900 mb-1">5 Infraestructuras Críticas Detectadas</h3>
                    <p class="text-xs text-slate-500 mb-4">Criterio: Grados IV (Alta) y V (Máxima) según Impacto × Interdependencia</p>
                    <div class="space-y-3">
                        @foreach (collect($data['activos_riesgos'])->where('es_ic', true) as $ic)
                            <div class="p-3.5 rounded-xl border {{ $ic['grado_ic'] === 'V' ? 'bg-rose-50/70 border-rose-200' : 'bg-amber-50/70 border-amber-200' }} flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-bold text-slate-900">{{ $ic['id'] }} — {{ $ic['nombre'] }}</p>
                                    <p class="text-[11px] text-slate-600 mt-0.5">Impacto: {{ $ic['impacto_ic'] }} • Interdependencia: {{ $ic['interdep_ic'] }} • Riesgo: {{ $ic['riesgo'] }}</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold shrink-0 {{ $ic['grado_ic'] === 'V' ? 'bg-rose-600 text-white' : 'bg-amber-500 text-white' }}">
                                    Grado {{ $ic['grado_ic'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <div class="hero-mesh text-white rounded-3xl p-8 sm:p-10 border border-sky-500/30 flex flex-col lg:flex-row lg:items-center justify-between gap-6 card-lift">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-bold mb-3">
                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i> Continuidad Integrada • ISO 22301:2012
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold mb-2">Siguiente paso: BIAs y Plan de Continuidad (BCP / DRP)</h2>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Las 5 Infraestructuras Críticas y sus riesgos cuantitativos alimentan directamente los 3 BIAs Tácticos, el BIA Operacional (35 recursos priorizados) y los 4 Playbooks de recuperación ante desastres en Microsoft Azure.
                    </p>
                </div>
                <a href="{{ route('continuidad') }}" class="btn-shimmer inline-flex items-center gap-2 bg-sky-500 hover:bg-sky-400 text-slate-950 font-extrabold text-sm px-6 py-3.5 rounded-xl shrink-0 self-start lg:self-center active:scale-95 transition">
                    Abrir Continuidad BCP/DRP <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        window.AZURECORE_ACTIVOS = @json($data['activos_riesgos']);
    </script>
    <script src="{{ asset('js/seguridad.js') }}"></script>
@endpush
