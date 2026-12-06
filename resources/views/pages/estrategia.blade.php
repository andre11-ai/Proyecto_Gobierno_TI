@extends('layouts.app')

@section('title', 'Estrategia COBIT 2019 y BSC — AzureCore México')

@section('content')
    <section class="hero-mesh text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-sky-400 font-bold text-xs uppercase tracking-widest mb-3">Alineación Estratégica • COBIT 2019</p>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4">Metas, Cascada y Mapa Estratégico</h1>
            <p class="text-slate-300 max-w-2xl text-base leading-relaxed">
                Trazabilidad completa bajo el Balanced Scorecard: cómo las 4 Metas Corporativas se traducen en Metas de TI, Objetivos de Gobierno y Gestión COBIT 2019 y relaciones causa-efecto.
            </p>
        </div>
    </section>

    <section class="py-20 bg-white" x-data="{ dim: 'TODAS' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 reveal">
                <div>
                    <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">01 • Balanced Scorecard</p>
                    <h2 class="text-3xl font-extrabold text-slate-900">Metas Corporativas vs. Metas de TI</h2>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach (['TODAS' => 'Todas (4)', 'Financiera' => 'Financiera', 'Cliente' => 'Cliente', 'Interna' => 'Interna', 'Aprendizaje' => 'Aprendizaje'] as $k => $lbl)
                        <button @click="dim = '{{ $k }}'"
                            :class="dim === '{{ $k }}' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold transition">{{ $lbl }}</button>
                    @endforeach
                </div>
            </div>

            @php
                $bsc = [
                    [
                        'dim' => 'Financiera', 'color' => 'purple',
                        'mc_id' => 'MC1', 'mc_ref' => 'EG01 / EG05',
                        'mc' => 'Aumentar los ingresos recurrentes en un 20% para el cierre del año fiscal 2027 mediante la comercialización de nuevas licencias de software y servicios de infraestructura en la nube.',
                        'mc_kpi' => 'Crecimiento ARR ≥ 20%',
                        'mti_id' => 'MTI1', 'mti_ref' => 'AG01 / AG04',
                        'mti' => 'Optimizar el gasto operativo en la nube (OPEX) en un 15% y asegurar un Retorno de Inversión (ROI) positivo mediante políticas de autoescalamiento elástico, control de cuotas en Azure AI Services y gestión eficiente de licencias.',
                        'mti_kpi' => 'Ahorro OPEX ≥ 15% • Desv. ≤ 5%',
                    ],
                    [
                        'dim' => 'Cliente', 'color' => 'amber',
                        'mc_id' => 'MC2 ★', 'mc_ref' => 'EG05 / EG06',
                        'mc' => 'Garantizar un Acuerdo de Nivel de Servicio (SLA) del 99.9% de tiempo de actividad (uptime) en todas las aplicaciones web alojadas durante el próximo semestre, asegurando la fiabilidad y disponibilidad para los usuarios finales.',
                        'mc_kpi' => 'Uptime ≥ 99.9% (≤ 43.8 min/mes)',
                        'mti_id' => 'MTI2', 'mti_ref' => 'AG07 / AG08',
                        'mti' => 'Operar la plataforma web en arquitectura de 3 capas sobre Microsoft Azure con balanceo de carga global (Azure Front Door), respaldos automatizados (PITR) y monitoreo continuo 24/7 (Azure Monitor) para cumplir al 100% los SLA y OLA pactados.',
                        'mti_kpi' => 'SLA/OLA ≥ 99.9% • MTTR ≤ 4 h',
                    ],
                    [
                        'dim' => 'Interna', 'color' => 'emerald',
                        'mc_id' => 'MC3', 'mc_ref' => 'EG08 / EG09',
                        'mc' => 'Reducir el tiempo de ciclo en el despliegue de nuevas funcionalidades en un 25% para el tercer trimestre, integrando flujos de automatización para pruebas unitarias y validaciones de seguridad contra vulnerabilidades como la inyección SQL.',
                        'mc_kpi' => 'Lead Time -25% • 0 SQLi',
                        'mti_id' => 'MTI3 ★', 'mti_ref' => 'AG06 / AG10',
                        'mti' => 'Implementar pipelines automatizados de CI/CD en Azure DevOps con pruebas unitarias obligatorias, análisis SAST/DAST, Azure WAF y Microsoft Defender for SQL para acelerar liberaciones en un 25% y bloquear el 100% de intentos de inyección SQL.',
                        'mti_kpi' => '100% CI/CD auditado • 0 SQLi',
                    ],
                    [
                        'dim' => 'Aprendizaje', 'color' => 'sky',
                        'mc_id' => 'MC4', 'mc_ref' => 'EG12 / EG13',
                        'mc' => 'Capacitar y certificar al 40% del equipo de ingeniería en el diseño de arquitecturas de tres capas, herramientas de Procesamiento de Lenguaje Natural (PLN) e integración de Inteligencia Artificial antes de finalizar el cuarto trimestre de 2027.',
                        'mc_kpi' => 'Equipo certificado ≥ 40%',
                        'mti_id' => 'MTI4', 'mti_ref' => 'AG12',
                        'mti' => 'Ejecutar un plan anual de formación y certificación técnica oficial (Microsoft Azure Solutions Architect, DevOps Engineer y AI Engineer) que cubra al menos al 40% del personal de ingeniería y operaciones antes del cierre de 2027.',
                        'mti_kpi' => '≥ 40% Certif. • ≥ 40 hrs/año',
                    ],
                ];
            @endphp

            <div class="space-y-5">
                @foreach ($bsc as $b)
                    <div x-show="dim === 'TODAS' || dim === '{{ $b['dim'] }}'" class="grid grid-cols-1 lg:grid-cols-2 gap-5 reveal">
                        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 card-lift">
                            <div class="flex items-center justify-between mb-3">
                                <span class="px-3 py-1 rounded-full bg-slate-900 text-white text-xs font-bold">{{ $b['mc_id'] }} • {{ $b['dim'] }}</span>
                                <span class="text-xs font-mono text-slate-500">COBIT {{ $b['mc_ref'] }}</span>
                            </div>
                            <p class="text-xs uppercase font-bold text-slate-400 mb-1">Meta Corporativa</p>
                            <p class="text-sm text-slate-700 leading-relaxed mb-4">{{ $b['mc'] }}</p>
                            <div class="inline-flex items-center gap-2 text-xs font-bold text-sky-700 bg-sky-50 px-3 py-1.5 rounded-lg border border-sky-200/70">
                                <i data-lucide="gauge" class="w-3.5 h-3.5"></i> KPI: {{ $b['mc_kpi'] }}
                            </div>
                        </div>

                        <div class="p-6 rounded-2xl bg-white border border-sky-200/80 card-lift">
                            <div class="flex items-center justify-between mb-3">
                                <span class="px-3 py-1 rounded-full bg-sky-600 text-white text-xs font-bold">{{ $b['mti_id'] }} • Alineamiento TI</span>
                                <span class="text-xs font-mono text-sky-700">COBIT {{ $b['mti_ref'] }}</span>
                            </div>
                            <p class="text-xs uppercase font-bold text-sky-500 mb-1">Meta de TI (Microsoft Azure)</p>
                            <p class="text-sm text-slate-700 leading-relaxed mb-4">{{ $b['mti'] }}</p>
                            <div class="inline-flex items-center gap-2 text-xs font-bold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200/70">
                                <i data-lucide="check-square" class="w-3.5 h-3.5"></i> Control: {{ $b['mti_kpi'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50 border-y border-slate-200" x-data="{ selectedMc: null }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10 reveal">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">02 • Cascada de Metas COBIT 2019</p>
                <h2 class="text-3xl font-extrabold text-slate-900">Mapeo de Relaciones Primarias (P) y Secundarias (S)</h2>
                <p class="text-sm text-slate-500 mt-1">Haz clic en cualquier Meta Corporativa (fila) para resaltar su alineación directa.</p>
            </div>

            @php
                $cascada1 = [
                    ['id' => 'MC1', 'nombre' => 'MC1 (Financiera): +20% Ingresos recurrentes 2027', 'rel' => ['P', 'P', 'S', 'S']],
                    ['id' => 'MC2', 'nombre' => 'MC2 (Cliente): SLA 99.9% de Uptime en apps web', 'rel' => ['S', 'P', 'P', 'S']],
                    ['id' => 'MC3', 'nombre' => 'MC3 (Interna): -25% tiempo despliegue y anti-SQLi', 'rel' => ['S', 'S', 'P', 'P']],
                    ['id' => 'MC4', 'nombre' => 'MC4 (Aprendizaje): 40% equipo certificado 3 capas/IA', 'rel' => ['S', 'S', 'P', 'P']],
                ];
                $cascada2 = [
                    ['obj' => 'EDM02 — Asegurar la entrega de beneficios', 'rel' => ['P', 'S', 'S', '—'], 'app' => 'Maximizar el retorno financiero de las inversiones en Azure y licencias.'],
                    ['obj' => 'APO06 — Gestionar el presupuesto y los costos', 'rel' => ['P', 'S', '—', 'S'], 'app' => 'Controlar inversión ($265,000 MXN) y OPEX de suscripciones cloud.'],
                    ['obj' => 'APO07 — Gestionar los recursos humanos', 'rel' => ['—', 'S', 'S', 'P'], 'app' => 'Plan de capacitación y certificación del 40% del equipo en Azure/IA.'],
                    ['obj' => 'APO09 — Gestionar los acuerdos de servicio', 'rel' => ['S', 'P', 'S', '—'], 'app' => 'Definir y monitorear SLA (99.9%) y OLAs de aplicaciones y BD.'],
                    ['obj' => 'APO13 — Gestionar la seguridad', 'rel' => ['S', 'P', 'P', 'S'], 'app' => 'Blindaje contra inyección SQL, Entra ID con MFA/RBAC y WAF.'],
                    ['obj' => 'BAI03 — Gestionar la identificación y construcción', 'rel' => ['S', 'P', 'P', 'P'], 'app' => 'Desarrollo en 3 capas, integración de Azure AI/PLN y pruebas unitarias.'],
                    ['obj' => 'BAI06 — Gestionar los cambios de TI', 'rel' => ['—', 'P', 'P', '—'], 'app' => 'Pipelines CI/CD en Azure DevOps y control formal vía RFC (24 h).'],
                    ['obj' => 'DSS01 — Gestionar las operaciones', 'rel' => ['S', 'P', 'S', '—'], 'app' => 'Operación 24/7/365, Azure Monitor, ventanas de mantenimiento y PITR.'],
                    ['obj' => 'DSS05 — Gestionar los servicios de seguridad', 'rel' => ['—', 'P', 'P', '—'], 'app' => 'Microsoft Defender for SQL, cifrado TLS 1.3/TDE y respuesta ≤ 1 h.'],
                    ['obj' => 'MEA01 — Gestionar el desempeño y conformidad', 'rel' => ['P', 'P', 'P', 'S'], 'app' => 'Auditoría continua de KPIs, uptime, MTTR y cumplimiento de SLAs.'],
                ];
            @endphp

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto mb-10 reveal">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white text-xs uppercase">
                            <th class="py-3.5 px-5">Meta Corporativa (BSC)</th>
                            <th class="py-3.5 px-4 text-center">MTI1 (OPEX/ROI)</th>
                            <th class="py-3.5 px-4 text-center">MTI2 (SLA/3 Capas)</th>
                            <th class="py-3.5 px-4 text-center">MTI3 (CI/CD & Sec)</th>
                            <th class="py-3.5 px-4 text-center">MTI4 (Certif. TI)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($cascada1 as $row)
                            <tr @click="selectedMc = selectedMc === '{{ $row['id'] }}' ? null : '{{ $row['id'] }}'"
                                :class="selectedMc === '{{ $row['id'] }}' ? 'bg-sky-50 ring-1 ring-inset ring-sky-300' : 'hover:bg-slate-50'"
                                class="cursor-pointer transition">
                                <td class="py-4 px-5 font-bold text-slate-900">{{ $row['nombre'] }}</td>
                                @foreach ($row['rel'] as $r)
                                    <td class="py-4 px-4 text-center">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-xs font-extrabold {{ $r === 'P' ? 'bg-sky-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600' }}">{{ $r }}</span>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto reveal">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-bold text-slate-900 text-sm">Mapeo hacia Objetivos de Gobierno y Gestión COBIT 2019</h3>
                    <span class="text-xs text-slate-500"><strong>P</strong> = Primaria • <strong>S</strong> = Secundaria</span>
                </div>
                <table class="w-full text-xs sm:text-sm text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100 text-slate-700 text-xs uppercase">
                            <th class="py-3 px-5">Objetivo COBIT 2019</th>
                            <th class="py-3 px-2.5 text-center">MTI1</th>
                            <th class="py-3 px-2.5 text-center">MTI2</th>
                            <th class="py-3 px-2.5 text-center">MTI3</th>
                            <th class="py-3 px-2.5 text-center">MTI4</th>
                            <th class="py-3 px-5">Aplicación Directa en AzureCore</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($cascada2 as $c)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-5 font-bold text-slate-900">{{ $c['obj'] }}</td>
                                @foreach ($c['rel'] as $val)
                                    <td class="py-3.5 px-2.5 text-center">
                                        @if ($val === 'P')
                                            <span class="inline-flex w-7 h-7 items-center justify-center rounded-md bg-slate-900 text-sky-400 font-extrabold text-xs">P</span>
                                        @elseif ($val === 'S')
                                            <span class="inline-flex w-7 h-7 items-center justify-center rounded-md bg-sky-50 text-sky-700 font-bold text-xs">S</span>
                                        @else
                                            <span class="text-slate-300">—</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="py-3.5 px-5 text-slate-600 text-xs">{{ $c['app'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white" x-data="{ soloRuta: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 reveal">
                <div>
                    <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">03 • Mapa Estratégico (Balanced Scorecard)</p>
                    <h2 class="text-3xl font-extrabold text-slate-900">Relación Causa–Efecto Seleccionada</h2>
                    <p class="text-sm text-slate-500 mt-1">Meta Corporativa elegida: <strong>MC2 (SLA 99.9%)</strong> • Meta de TI elegida: <strong>MTI3 (CI/CD y DevSecOps)</strong>.</p>
                </div>
                <button @click="soloRuta = !soloRuta"
                    :class="soloRuta ? 'bg-amber-500 text-slate-950' : 'bg-slate-900 text-white'"
                    class="px-4 py-2.5 rounded-xl text-xs font-bold transition inline-flex items-center gap-2 self-start">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                    <span x-text="soloRuta ? 'Mostrar Mapa Completo' : 'Destacar Ruta Crítica (MTI3 → MC2 → MC1)'"></span>
                </button>
            </div>

            <div class="space-y-4 reveal">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch p-4 rounded-2xl bg-purple-50/70 border border-purple-200/70">
                    <div class="lg:col-span-2 bg-purple-900 text-white rounded-xl p-4 flex items-center justify-center font-extrabold text-xs uppercase tracking-wider text-center">Financiera</div>
                    <div class="lg:col-span-5 p-5 rounded-xl bg-white border-2 transition" :class="soloRuta ? 'border-amber-500 shadow-lg' : 'border-purple-200'">
                        <p class="text-xs font-extrabold text-purple-800 mb-1">MC1 — Meta Corporativa (Impacto Final)</p>
                        <p class="text-sm text-slate-700">Aumentar ingresos recurrentes +20% al cierre de 2027 mediante licencias y servicios cloud.</p>
                    </div>
                    <div class="lg:col-span-5 p-5 rounded-xl bg-white border border-purple-200 transition" :class="soloRuta ? 'opacity-35' : ''">
                        <p class="text-xs font-extrabold text-purple-700 mb-1">MTI1 — Meta de TI (AG01 / AG04)</p>
                        <p class="text-sm text-slate-700">Optimizar OPEX (-15%) y maximizar ROI con escalamiento elástico en Azure.</p>
                    </div>
                </div>

                <div class="flex justify-center text-amber-500"><i data-lucide="arrow-up" class="w-6 h-6"></i></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80">
                    <div class="lg:col-span-2 bg-amber-700 text-white rounded-xl p-4 flex items-center justify-center font-extrabold text-xs uppercase tracking-wider text-center">Cliente</div>
                    <div class="lg:col-span-5 p-5 rounded-xl bg-amber-50 border-2 border-amber-500 shadow-md">
                        <p class="text-xs font-extrabold text-amber-800 mb-1">★ MC2 — META CORPORATIVA ELEGIDA</p>
                        <p class="text-sm font-medium text-slate-800">Garantizar SLA del 99.9% de uptime en aplicaciones web alojadas durante el próximo semestre.</p>
                    </div>
                    <div class="lg:col-span-5 p-5 rounded-xl bg-white border border-amber-200 transition" :class="soloRuta ? 'opacity-35' : ''">
                        <p class="text-xs font-extrabold text-amber-700 mb-1">MTI2 — Meta de TI (AG07 / AG08)</p>
                        <p class="text-sm text-slate-700">Operar arquitectura de 3 capas con balanceo global (Front Door) y monitoreo 24/7.</p>
                    </div>
                </div>

                <div class="flex justify-center text-amber-500"><i data-lucide="arrow-up-left" class="w-6 h-6"></i></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/80">
                    <div class="lg:col-span-2 bg-emerald-800 text-white rounded-xl p-4 flex items-center justify-center font-extrabold text-xs uppercase tracking-wider text-center">Procesos Internos</div>
                    <div class="lg:col-span-5 p-5 rounded-xl bg-white border border-emerald-200 transition" :class="soloRuta ? 'opacity-35' : ''">
                        <p class="text-xs font-extrabold text-emerald-800 mb-1">MC3 — Meta Corporativa</p>
                        <p class="text-sm text-slate-700">Reducir 25% el tiempo de despliegue integrando pruebas unitarias y controles anti-SQLi.</p>
                    </div>
                    <div class="lg:col-span-5 p-5 rounded-xl bg-sky-50 border-2 border-sky-600 shadow-md">
                        <p class="text-xs font-extrabold text-sky-800 mb-1">★ MTI3 — META DE TI ELEGIDA (AG06 / AG10)</p>
                        <p class="text-sm font-medium text-slate-800">Automatizar CI/CD (Azure DevOps) y DevSecOps (WAF, Defender for SQL) logrando 0 fallos SQLi.</p>
                    </div>
                </div>

                <div class="flex justify-center text-slate-400"><i data-lucide="arrow-up" class="w-6 h-6"></i></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch p-4 rounded-2xl bg-sky-50/70 border border-sky-200/80 transition" :class="soloRuta ? 'opacity-45' : ''">
                    <div class="lg:col-span-2 bg-[#0f2a4a] text-white rounded-xl p-4 flex items-center justify-center font-extrabold text-xs uppercase tracking-wider text-center">Aprendizaje y Crecimiento</div>
                    <div class="lg:col-span-5 p-5 rounded-xl bg-white border border-sky-200">
                        <p class="text-xs font-extrabold text-[#0f2a4a] mb-1">MC4 — Meta Corporativa</p>
                        <p class="text-sm text-slate-700">Capacitar y certificar al 40% del equipo en 3 capas, PLN e IA antes de Q4 2027.</p>
                    </div>
                    <div class="lg:col-span-5 p-5 rounded-xl bg-white border border-sky-200">
                        <p class="text-xs font-extrabold text-sky-800 mb-1">MTI4 — Meta de TI (AG12)</p>
                        <p class="text-sm text-slate-700">Certificar ingenieros en Azure Solutions Architect, DevOps Engineer y AI Engineer.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
