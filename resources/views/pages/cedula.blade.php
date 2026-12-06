@extends('layouts.app')

@section('title', 'Cédula de Servicio ITIL 4 — AzureCore México')

@section('content')
    <section class="hero-mesh text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-3 mb-3">
                <span class="px-3 py-1 rounded-full bg-sky-500/20 border border-sky-400/30 text-sky-300 text-xs font-bold">ITIL 4 • ID: {{ $data['meta']['id_servicio'] }}</span>
                <span class="px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-bold">Tipo: Nuevo</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4">Cédula de Servicio de TI</h1>
            <p class="text-slate-300 max-w-2xl text-base leading-relaxed">
                Especificación operativa completa del servicio en Microsoft Azure: arquitectura interactiva de 3 capas con flujo de datos en vivo, Matriz RACI, requisitos de seguridad, SLAs y OLAs.
            </p>
        </div>
    </section>

    <section class="py-20 bg-white" x-data="{ nodo: 'frontdoor' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10 reveal">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">01 • Componentes de Infraestructura</p>
                <h2 class="text-3xl font-extrabold text-slate-900">Arquitectura Lógica Interactiva en Microsoft Azure</h2>
                <p class="text-sm text-slate-500 mt-1">Haz clic en cualquier servicio para iluminar su flujo de tráfico y consultar sus métricas SLA/OLA.</p>
            </div>

            @php
                $nodos = [
                    'frontdoor' => ['nombre' => 'Azure Front Door + WAF', 'capa' => 'Capa Perimetral y Seguridad', 'ruta' => 'Clientes HTTPS → Front Door + WAF → App Service Web', 'desc' => 'Balanceador de carga global (SLA 99.9%) y Firewall de Aplicaciones Web con reglas OWASP Top 10 y bloqueo de patrones de inyección SQL sobre tráfico HTTPS/TLS 1.3.', 'metricas' => 'SLA ≥ 99.9% • Certificados renovados 15 días antes • Mitigación DDoS'],
                    'devops' => ['nombre' => 'Azure DevOps (CI/CD)', 'capa' => 'Gestión Transversal DevSecOps', 'ruta' => 'Azure DevOps → Pruebas Unitarias + SAST → Capas 1 y 2', 'desc' => 'Pipelines automatizados de integración y despliegue continuo que exigen pruebas unitarias y análisis SAST/DAST obligatorios antes de liberar cambios a producción.', 'metricas' => '-25% tiempo despliegue • 100% cambios con RFC (24 h)'],
                    'monitor' => ['nombre' => 'Azure Monitor & App Insights', 'capa' => 'Gestión Transversal 24/7', 'ruta' => 'Telemetría 24/7 ← Capas 1, 2 y 3 (SLA 99.9%)', 'desc' => 'Supervisión telemétrica continua 24/7, bitácoras de eventos y alertas automáticas para verificar disponibilidad y tiempos de respuesta.', 'metricas' => 'Pruebas de disponibilidad cada 5 min • Alertas críticas ≤ 15 min'],
                    'frontend' => ['nombre' => 'Azure App Service (Web App)', 'capa' => 'Capa 1: Presentación (Frontend)', 'ruta' => 'Front Door + WAF → Web App → API REST', 'desc' => 'Alojamiento PaaS de la interfaz de usuario (UI/UX) con autoescalamiento horizontal automático para absorber picos transaccionales.', 'metricas' => 'Auto-scaling 2 a 10 instancias (CPU > 70% / 5 min) • Respuesta < 2 s'],
                    'backend' => ['nombre' => 'Azure App Service (API REST)', 'capa' => 'Capa 2: Lógica de Negocio (Backend)', 'ruta' => 'Web App → API REST → Azure AI + Azure SQL', 'desc' => 'Ejecución de reglas de negocio, gestión de licencias cloud y orquestación de peticiones hacia los modelos de IA y la base de datos mediante consultas parametrizadas.', 'metricas' => 'MTTR ≤ 4 h • Acceso administrativo solo con Entra ID + MFA/RBAC'],
                    'ai' => ['nombre' => 'Azure AI Services (PLN / IA)', 'capa' => 'Capa 2: Servicios Cognitivos (AIaaS)', 'ruta' => 'API REST ↔ Azure AI Services (PLN / Modelos IA)', 'desc' => 'APIs de Procesamiento de Lenguaje Natural e Inteligencia Artificial consumidas por el backend con cuotas controladas para proteger el OPEX.', 'metricas' => 'Latencia promedio < 1 s • Alerta de consumo al 80%'],
                    'sql' => ['nombre' => 'Azure SQL Database + Defender for SQL', 'capa' => 'Capa 3: Datos (Persistencia Segura)', 'ruta' => 'API REST → Consultas Parametrizadas → Azure SQL + PITR', 'desc' => 'Base de datos relacional administrada de alta disponibilidad con cifrado TDE/TLS, replicación automática, respaldos PITR y detección activa de inyección SQL.', 'metricas' => 'RPO ≤ 10 min • Failover RTO ≤ 1 h • Retención 35 días • 0 SQLi'],
                ];
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start reveal">
                <div class="lg:col-span-8 bg-slate-50 p-6 rounded-3xl border border-slate-200 space-y-3">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <button type="button" @click="nodo = 'frontdoor'"
                            :class="nodo === 'frontdoor' ? 'ring-2 ring-rose-500 bg-rose-50 shadow-lg' : 'bg-white hover:border-rose-300'"
                            class="arch-node-btn text-left p-4 rounded-2xl border border-rose-200">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-bold uppercase text-rose-600">Capa Perimetral</span>
                                <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                            </div>
                            <p class="font-extrabold text-slate-900 mt-0.5">Azure Front Door + WAF</p>
                            <p class="text-xs text-slate-500 mt-1">HTTPS/TLS 1.3 • Balanceo Global • Anti-SQLi</p>
                        </button>

                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" @click="nodo = 'devops'"
                                :class="nodo === 'devops' ? 'ring-2 ring-violet-500 bg-violet-50 shadow-lg' : 'bg-white hover:border-violet-300'"
                                class="arch-node-btn text-left p-4 rounded-2xl border border-violet-200">
                                <span class="text-[11px] font-bold uppercase text-violet-600">DevSecOps</span>
                                <p class="font-bold text-slate-900 text-sm mt-0.5">Azure DevOps</p>
                                <p class="text-[11px] text-slate-500 mt-1">CI/CD (-25%)</p>
                            </button>
                            <button type="button" @click="nodo = 'monitor'"
                                :class="nodo === 'monitor' ? 'ring-2 ring-violet-500 bg-violet-50 shadow-lg' : 'bg-white hover:border-violet-300'"
                                class="arch-node-btn text-left p-4 rounded-2xl border border-violet-200">
                                <span class="text-[11px] font-bold uppercase text-violet-600">24/7</span>
                                <p class="font-bold text-slate-900 text-sm mt-0.5">Azure Monitor</p>
                                <p class="text-[11px] text-slate-500 mt-1">Telemetría SLA</p>
                            </button>
                        </div>
                    </div>

                    <div class="hidden md:block px-4 -my-1">
                        <svg viewBox="0 0 800 54" class="w-full h-12" aria-hidden="true">
                            <path d="M 160 2 L 160 52" class="flow-track"></path>
                            <path d="M 160 2 L 160 52" class="flow-stream" :class="['frontdoor','frontend'].includes(nodo) ? 'flow-active' : ''"></path>

                            <path d="M 520 2 L 520 26 L 400 26 L 400 52" class="flow-track"></path>
                            <path d="M 520 2 L 520 26 L 400 26 L 400 52" class="flow-stream flow-purple" :class="['devops','frontend','backend'].includes(nodo) ? 'flow-active' : ''"></path>

                            <path d="M 695 2 L 695 52" class="flow-track"></path>
                            <path d="M 695 2 L 695 52" class="flow-stream flow-purple" :class="['monitor','sql'].includes(nodo) ? 'flow-active' : ''"></path>
                        </svg>
                    </div>

                    <div class="p-5 rounded-2xl bg-sky-50/70 border-2 border-sky-300/70">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-sky-800 mb-4 text-center">Arquitectura de 3 Capas en Microsoft Azure</p>

                        <div class="grid grid-cols-1 md:grid-cols-11 gap-3 items-center">
                            <button type="button" @click="nodo = 'frontend'"
                                :class="nodo === 'frontend' ? 'ring-2 ring-sky-500 bg-white shadow-lg' : 'bg-white/90 hover:border-sky-400'"
                                class="arch-node-btn md:col-span-3 text-left p-4 rounded-xl border border-sky-200">
                                <span class="text-[11px] font-bold text-sky-600">Capa 1 • Presentación</span>
                                <p class="font-extrabold text-slate-900 text-sm mt-1">Azure App Service (Web App)</p>
                                <p class="text-xs text-slate-500 mt-1">UI/UX • Auto-scaling 2–10 inst.</p>
                            </button>

                            <div class="hidden md:flex md:col-span-1 items-center justify-center">
                                <svg viewBox="0 0 60 24" class="w-full h-6" aria-hidden="true">
                                    <path d="M 2 12 L 54 12" class="flow-track"></path>
                                    <path d="M 2 12 L 54 12" class="flow-stream" :class="['frontdoor','frontend','backend'].includes(nodo) ? 'flow-active' : ''"></path>
                                    <polygon points="50,7 59,12 50,17" fill="#38bdf8"></polygon>
                                </svg>
                            </div>

                            <div class="md:col-span-3 space-y-2.5">
                                <button type="button" @click="nodo = 'backend'"
                                    :class="nodo === 'backend' ? 'ring-2 ring-teal-500 bg-white shadow-lg' : 'bg-white/90 hover:border-teal-400'"
                                    class="arch-node-btn w-full text-left p-3.5 rounded-xl border border-teal-200">
                                    <span class="text-[11px] font-bold text-teal-700">Capa 2 • Backend</span>
                                    <p class="font-extrabold text-slate-900 text-sm mt-0.5">App Service (API REST)</p>
                                </button>

                                <div class="flex justify-center -my-1">
                                    <svg viewBox="0 0 24 26" class="w-5 h-5" aria-hidden="true">
                                        <path d="M 12 2 L 12 22" class="flow-track"></path>
                                        <path d="M 12 2 L 12 22" class="flow-stream" :class="['backend','ai'].includes(nodo) ? 'flow-active' : ''"></path>
                                    </svg>
                                </div>

                                <button type="button" @click="nodo = 'ai'"
                                    :class="nodo === 'ai' ? 'ring-2 ring-indigo-500 bg-white shadow-lg' : 'bg-white/90 hover:border-indigo-400'"
                                    class="arch-node-btn w-full text-left p-3.5 rounded-xl border border-indigo-200">
                                    <span class="text-[11px] font-bold text-indigo-700">Capa 2 • IA / PLN</span>
                                    <p class="font-extrabold text-slate-900 text-sm mt-0.5">Azure AI Services</p>
                                </button>
                            </div>

                            <div class="hidden md:flex md:col-span-1 items-center justify-center">
                                <svg viewBox="0 0 60 24" class="w-full h-6" aria-hidden="true">
                                    <path d="M 2 12 L 54 12" class="flow-track"></path>
                                    <path d="M 2 12 L 54 12" class="flow-stream" :class="['backend','sql'].includes(nodo) ? 'flow-active' : ''"></path>
                                    <polygon points="50,7 59,12 50,17" fill="#38bdf8"></polygon>
                                </svg>
                            </div>

                            <button type="button" @click="nodo = 'sql'"
                                :class="nodo === 'sql' ? 'ring-2 ring-amber-500 bg-white shadow-lg' : 'bg-white/90 hover:border-amber-400'"
                                class="arch-node-btn md:col-span-3 text-left p-4 rounded-xl border border-amber-200">
                                <span class="text-[11px] font-bold text-amber-700">Capa 3 • Datos</span>
                                <p class="font-extrabold text-slate-900 text-sm mt-1">Azure SQL + Defender</p>
                                <p class="text-xs text-slate-500 mt-1">TDE • PITR • Anti-SQLi</p>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 bg-[#061326] text-white p-7 rounded-3xl border border-sky-500/30 shadow-xl sticky top-24">
                    @foreach ($nodos as $key => $info)
                        <div x-show="nodo === '{{ $key }}'"
                             x-transition:enter="transition ease-out duration-250"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-cloak>
                            <span class="inline-block px-3 py-1 rounded-full bg-sky-500/20 text-sky-300 text-xs font-bold mb-3">{{ $info['capa'] }}</span>
                            <h3 class="text-xl font-extrabold mb-2">{{ $info['nombre'] }}</h3>
                            <p class="text-[11px] font-mono text-emerald-300 bg-emerald-500/10 border border-emerald-400/20 rounded-lg px-3 py-1.5 mb-4">{{ $info['ruta'] }}</p>
                            <p class="text-sm text-slate-300 leading-relaxed mb-5">{{ $info['desc'] }}</p>
                            <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                                <p class="text-[11px] uppercase tracking-wider text-sky-400 font-bold mb-1">Métricas y Controles</p>
                                <p class="text-xs text-slate-200 leading-relaxed">{{ $info['metricas'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50 border-y border-slate-200" x-data="{ rolFiltro: 'TODOS' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 reveal">
                <div>
                    <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">02 • Responsables del Servicio</p>
                    <h2 class="text-3xl font-extrabold text-slate-900">Matriz RACI y Directorio</h2>
                </div>
                <div class="flex flex-wrap gap-2 text-xs font-bold">
                    @foreach (['TODOS' => 'Todos', 'ing' => 'Ingeniero', 'jefe' => 'Jefe de Área', 'dis' => 'Diseñador', 'doc' => 'Documentador'] as $rk => $rl)
                        <button type="button" @click="rolFiltro = '{{ $rk }}'" :class="rolFiltro === '{{ $rk }}' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200'" class="px-3.5 py-2 rounded-xl active:scale-95 transition">{{ $rl }}</button>
                    @endforeach
                </div>
            </div>

            @php
                $raci = [
                    ['act' => 'Diseño de arquitectura de 3 capas en Azure', 'ing' => 'C', 'jefe' => 'A', 'dis' => 'R', 'doc' => 'I'],
                    ['act' => 'Aprovisionamiento de suscripciones, dominios y licencias cloud', 'ing' => 'R', 'jefe' => 'A', 'dis' => 'C', 'doc' => 'I'],
                    ['act' => 'Configuración de seguridad y mitigación de Inyección SQL', 'ing' => 'R', 'jefe' => 'A', 'dis' => 'C', 'doc' => 'R'],
                    ['act' => 'Integración de servicios de PLN e Inteligencia Artificial', 'ing' => 'R', 'jefe' => 'A', 'dis' => 'R', 'doc' => 'I'],
                    ['act' => 'Automatización de despliegues (CI/CD) y monitoreo 24/7', 'ing' => 'R', 'jefe' => 'A', 'dis' => 'C', 'doc' => 'R'],
                ];
                $directorio = [
                    ['rol' => 'Ingeniero 1 (Cloud & DevSecOps) / Diseñador', 'nombre' => 'Ayala Sánchez André Eduardo', 'correo' => 'aayalas1900@alumno.ipn.mx', 'tel' => '5561372826', 'horario' => '07:00 a 15:00'],
                    ['rol' => 'Ingeniero 2 (SRE & IA/PLN) / Documentador', 'nombre' => 'Colín García Beatriz Adriana', 'correo' => 'bcoling@azurecore.mx', 'tel' => '5676879809', 'horario' => '15:00 a 22:00'],
                    ['rol' => 'Jefe de Área TI', 'nombre' => 'Hernández Moreno Ángel Axel', 'correo' => 'ahernandez@azurecore.mx', 'tel' => '5676543212', 'horario' => '15:00 a 21:00'],
                ];
            @endphp

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto mb-8 reveal">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white text-xs uppercase">
                            <th class="py-3.5 px-5">Actividad del Servicio</th>
                            <th class="py-3.5 px-4 text-center" x-show="rolFiltro === 'TODOS' || rolFiltro === 'ing'">Ingeniero</th>
                            <th class="py-3.5 px-4 text-center" x-show="rolFiltro === 'TODOS' || rolFiltro === 'jefe'">Jefe de Área</th>
                            <th class="py-3.5 px-4 text-center" x-show="rolFiltro === 'TODOS' || rolFiltro === 'dis'">Diseñador</th>
                            <th class="py-3.5 px-4 text-center" x-show="rolFiltro === 'TODOS' || rolFiltro === 'doc'">Documentador</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($raci as $row)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3.5 px-5 font-semibold text-slate-900">{{ $row['act'] }}</td>
                                @foreach (['ing', 'jefe', 'dis', 'doc'] as $col)
                                    @php
                                        $val = $row[$col];
                                        $cls = match($val) {
                                            'R' => 'bg-sky-600 text-white',
                                            'A' => 'bg-slate-900 text-amber-400',
                                            'C' => 'bg-emerald-100 text-emerald-800',
                                            default => 'bg-slate-100 text-slate-500',
                                        };
                                    @endphp
                                    <td class="py-3.5 px-4 text-center" x-show="rolFiltro === 'TODOS' || rolFiltro === '{{ $col }}'">
                                        <span class="inline-flex w-8 h-8 items-center justify-center rounded-lg text-xs font-extrabold {{ $cls }}">{{ $val }}</span>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 reveal">
                @foreach ($directorio as $d)
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 card-lift">
                        <p class="text-xs font-bold text-sky-600 mb-1">{{ $d['rol'] }}</p>
                        <h3 class="font-bold text-slate-900">{{ $d['nombre'] }}</h3>
                        <p class="text-xs text-slate-500 mt-2">{{ $d['correo'] }}</p>
                        <div class="flex justify-between text-xs text-slate-600 mt-3 pt-3 border-t border-slate-100">
                            <span>Tel: {{ $d['tel'] }}</span>
                            <span class="font-semibold text-slate-800">{{ $d['horario'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20 bg-white" x-data="{ vistaNivel: 'sla', busqueda: '' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 reveal">
                <div>
                    <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">03 • Acuerdos de Nivel de Servicio</p>
                    <h2 class="text-3xl font-extrabold text-slate-900">SLA, OLA y Condiciones Operativas</h2>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="vistaNivel = 'sla'" :class="vistaNivel === 'sla' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600'" class="px-4 py-2 rounded-xl text-xs font-bold active:scale-95 transition">SLA (Usuarios)</button>
                    <button type="button" @click="vistaNivel = 'ola'" :class="vistaNivel === 'ola' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600'" class="px-4 py-2 rounded-xl text-xs font-bold active:scale-95 transition">OLA (Infraestructura)</button>
                    <button type="button" @click="vistaNivel = 'req'" :class="vistaNivel === 'req' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600'" class="px-4 py-2 rounded-xl text-xs font-bold active:scale-95 transition">Requisitos</button>
                </div>
            </div>

            <div x-show="vistaNivel === 'sla'" x-transition class="grid grid-cols-1 md:grid-cols-2 gap-5 reveal">
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 card-lift"><h3 class="font-bold text-slate-900 mb-2">Disponibilidad</h3><p class="text-sm text-slate-600">Servicio continuo 24/7/365 con uptime mensual garantizado ≥ 99.9% (≤ 43.8 min de inactividad al mes).</p></div>
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 card-lift"><h3 class="font-bold text-slate-900 mb-2">Soporte Remoto y Presencial</h3><p class="text-sm text-slate-600">Atención por mesa de servicios (ticket) en turnos de 07:00 a 22:00 hrs y guardia crítica 24/7 según severidad.</p></div>
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 card-lift"><h3 class="font-bold text-slate-900 mb-2">Confidencialidad</h3><p class="text-sm text-slate-600">Protección de datos sensibles con cifrado en tránsito y reposo, sin uso distinto al servicio contratado.</p></div>
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 card-lift"><h3 class="font-bold text-slate-900 mb-2">Seguridad</h3><p class="text-sm text-slate-600">Protección integral contra inyección SQL, accesos no autorizados, robos y fraudes en aplicaciones y bases de datos.</p></div>
            </div>

            <div x-show="vistaNivel === 'ola'" x-transition x-cloak>
                <div class="mb-4">
                    <input type="text" x-model="busqueda" placeholder="Filtrar OLA por palabra clave (ej. SQL, PITR, Auto-scaling, MTTR)..." class="w-full md:w-96 px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-sky-500">
                </div>
                @php
                    $olas = [
                        ['el' => 'Aplicaciones (App Service)', 'cat' => 'Capacidad', 'comp' => 'Auto-scaling horizontal automático.', 'met' => '2 a 10 instancias si CPU > 70% por 5 min; respuesta < 2 s (95%).'],
                        ['el' => 'Aplicaciones (App Service)', 'cat' => 'Disponibilidad', 'comp' => 'Operación 24/7/365 con balanceo global.', 'met' => 'Uptime ≥ 99.9% (≤ 43.8 min/mes); pruebas cada 5 min en Azure Monitor.'],
                        ['el' => 'Aplicaciones (App Service)', 'cat' => 'Seguridad', 'comp' => 'Entra ID (MFA/RBAC), TLS 1.3 y análisis anti-SQLi.', 'met' => '0 vulnerabilidades críticas; 100% despliegues auditados; incidentes ≤ 1 h.'],
                        ['el' => 'Aplicaciones (App Service)', 'cat' => 'Respaldos y Mant.', 'comp' => 'Respaldo diario y ventana dominical 02:00–04:00.', 'met' => 'Retención 30 días; RPO ≤ 24 h, RTO ≤ 4 h; 0 min afectación; 100% RFC.'],
                        ['el' => 'Aplicaciones (App Service)', 'cat' => 'Mantenibilidad y Soporte', 'comp' => 'CI/CD Azure DevOps y mesa de servicios.', 'met' => '-25% despliegue; 100% pruebas unitarias; MTTR ≤ 4 h; resp. crítica ≤ 30 min.'],
                        ['el' => 'BD y Plataformas (SQL / AI)', 'cat' => 'Capacidad y Disp.', 'comp' => 'Escalamiento vCore, cuotas IA y replicación.', 'met' => 'CPU/Disco < 80%; latencia IA/PLN < 1 s; disp. ≥ 99.9%; failover RTO ≤ 1 h.'],
                        ['el' => 'BD y Plataformas (SQL / AI)', 'cat' => 'Seguridad', 'comp' => 'Consultas parametrizadas, TDE/TLS y Defender.', 'met' => '0 incidentes SQLi; alertas atendidas ≤ 1 h; revisión mensual RBAC.'],
                        ['el' => 'BD y Plataformas (SQL / AI)', 'cat' => 'Respaldos (PITR)', 'comp' => 'Respaldos automáticos Azure SQL con PITR.', 'met' => 'Semanal completo, dif. c/12 h, logs c/10 min; 35 días; RPO ≤ 10 min, RTO ≤ 4 h.'],
                        ['el' => 'BD y Plataformas (SQL / AI)', 'cat' => 'Mantenimiento', 'comp' => 'Índices, parches dominicales y pipelines.', 'met' => 'Índices semanales; parches ≤ 30 días; 0 min afectación; alertas 24/7.'],
                    ];
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto shadow-sm">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-900 text-white text-xs uppercase">
                                <th class="py-3.5 px-4">Elemento</th>
                                <th class="py-3.5 px-4">Categoría</th>
                                <th class="py-3.5 px-4">Compromiso Operacional</th>
                                <th class="py-3.5 px-4">Métricas Objetivo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($olas as $o)
                                <tr x-show="busqueda === '' || '{{ strtolower($o['el'].' '.$o['cat'].' '.$o['comp'].' '.$o['met']) }}'.includes(busqueda.toLowerCase())" class="hover:bg-slate-50">
                                    <td class="py-3.5 px-4 font-bold text-slate-900">{{ $o['el'] }}</td>
                                    <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-bold">{{ $o['cat'] }}</span></td>
                                    <td class="py-3.5 px-4 text-slate-600">{{ $o['comp'] }}</td>
                                    <td class="py-3.5 px-4 text-slate-800 font-medium text-xs">{{ $o['met'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div x-show="vistaNivel === 'req'" x-transition x-cloak class="space-y-3">
                @php
                    $reqs = [
                        ['Suscripción y Licenciamiento Activo', 'El cliente o área solicitante debe contar con un plan de suscripción o contrato vigente aprobado por finanzas.'],
                        ['Control de Identidad y Accesos', 'Autenticación obligatoria mediante Microsoft Entra ID (Azure AD) con MFA y permisos basados en roles (RBAC).'],
                        ['Estándares de Arquitectura y Código', 'Apego obligatorio al patrón de 3 capas, pruebas unitarias automatizadas y escaneo anti-inyección SQL en CI/CD.'],
                        ['Solicitudes de Cambio (RFC)', 'Todo escalamiento de recursos, apertura de puertos o integración IA/PLN requiere ticket con al menos 24 horas de anticipación.'],
                        ['Ventanas de Mantenimiento', 'Mantenimiento preventivo programado los domingos de 02:00 a 04:00 hrs sin afectación gracias a la redundancia de nodos.'],
                    ];
                @endphp
                @foreach ($reqs as $r)
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-3 card-lift">
                        <i data-lucide="shield-check" class="w-5 h-5 text-sky-600 shrink-0 mt-0.5"></i>
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm">{{ $r[0] }}</h3>
                            <p class="text-sm text-slate-600 mt-0.5">{{ $r[1] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
