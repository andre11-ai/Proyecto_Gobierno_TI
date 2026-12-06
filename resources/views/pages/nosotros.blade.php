@extends('layouts.app')

@section('title', 'Nosotros y el Servicio — AzureCore México')

@section('content')
    <section class="hero-mesh text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-sky-400 font-bold text-xs uppercase tracking-widest mb-3">Identidad Corporativa y Propuesta Cloud</p>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4">Quiénes Somos y Qué Ofrecemos</h1>
            <p class="text-slate-300 max-w-2xl text-base leading-relaxed">
                Propósito organizacional, principios de gobierno y arquitectura del servicio <strong>{{ $data['meta']['id_servicio'] }}</strong> de {{ $data['meta']['empresa'] }} sobre Microsoft Azure.
            </p>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="p-8 sm:p-10 rounded-3xl bg-slate-50 border border-slate-200 card-lift reveal">
                    <div class="w-12 h-12 rounded-2xl bg-sky-600 text-white flex items-center justify-center mb-6 shadow-lg shadow-sky-600/20">
                        <i data-lucide="compass" class="w-6 h-6"></i>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-sky-600 mb-2">Propósito Organizacional</p>
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-4">Misión</h2>
                    <p class="text-slate-600 leading-relaxed text-justify">
                        Proveer soluciones integrales de infraestructura en la nube, licenciamiento de software y servicios cognitivos de Inteligencia Artificial sobre Microsoft Azure, garantizando máxima disponibilidad, seguridad robusta y agilidad en el despliegue tecnológico para impulsar la transformación digital y la rentabilidad sostenible de nuestros clientes.
                    </p>
                </div>

                <div class="p-8 sm:p-10 rounded-3xl hero-mesh text-white border border-sky-500/20 card-lift reveal reveal-delay-1">
                    <div class="w-12 h-12 rounded-2xl bg-sky-500/20 border border-sky-400/30 text-sky-300 flex items-center justify-center mb-6">
                        <i data-lucide="telescope" class="w-6 h-6"></i>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-sky-400 mb-2">Horizonte 2027 – 2030</p>
                    <h2 class="text-2xl font-extrabold mb-4">Visión</h2>
                    <p class="text-slate-300 leading-relaxed text-justify">
                        Consolidarnos hacia 2030 como la empresa referente en México y Latinoamérica en servicios administrados de arquitectura cloud y soluciones de Procesamiento de Lenguaje Natural, reconocida por su excelencia operativa bajo marcos internacionales de Gobierno de TI (COBIT 2019, ITIL 4 e ISO 27001), su cultura DevSecOps y su capacidad para generar crecimiento sostenido y confianza digital.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50 border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12 reveal">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">Cultura y Ética Corporativa</p>
                <h2 class="text-3xl font-extrabold text-slate-900">Nuestros 6 Valores Corporativos</h2>
            </div>

            @php
                $valores = [
                    ['icon' => 'activity', 'titulo' => 'Confiabilidad y Disponibilidad', 'desc' => 'Cumplimos rigurosamente nuestros compromisos de nivel de servicio (SLA 99.9%), diseñando infraestructuras resilientes que respaldan la operación ininterrumpida del cliente.'],
                    ['icon' => 'lock', 'titulo' => 'Seguridad por Diseño', 'desc' => 'Protegemos la confidencialidad, integridad y disponibilidad de los datos desde la primera línea de código hasta la capa perimetral en la nube.'],
                    ['icon' => 'sparkles', 'titulo' => 'Innovación Continua', 'desc' => 'Integramos tecnologías emergentes de Inteligencia Artificial, PLN y automatización CI/CD para transformar retos operativos en ventajas competitivas.'],
                    ['icon' => 'scale', 'titulo' => 'Transparencia y Rendición de Cuentas', 'desc' => 'Actuamos con apego estricto al Gobierno Corporativo y de TI, reportando métricas reales, costos claros y resultados auditables a todas las partes interesadas.'],
                    ['icon' => 'graduation-cap', 'titulo' => 'Excelencia y Aprendizaje', 'desc' => 'Invertimos constantemente en la certificación y desarrollo técnico de nuestro talento en arquitecturas cloud y buenas prácticas de ingeniería.'],
                    ['icon' => 'heart-handshake', 'titulo' => 'Orientación al Cliente', 'desc' => 'Cada decisión técnica y de arquitectura se evalúa en función del valor tangible, la experiencia y la satisfacción que entrega al usuario final.'],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($valores as $idx => $v)
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 card-lift reveal reveal-delay-{{ ($idx % 3) + 1 }}">
                        <span class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-4">
                            <i data-lucide="{{ $v['icon'] }}" class="w-5 h-5"></i>
                        </span>
                        <h3 class="font-bold text-slate-900 mb-2">{{ $v['titulo'] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $v['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-sky-50 to-white border border-sky-200 rounded-3xl p-8 sm:p-10 mb-14 reveal">
                <p class="text-sky-700 font-bold text-xs uppercase tracking-widest mb-2">Objetivo General del Servicio de TI</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-4">Infraestructura Cloud Segura, Escalable y Rentable</h2>
                <p class="text-slate-700 leading-relaxed text-base mb-8 text-justify">
                    Garantizar una infraestructura en la nube segura, escalable y de alta disponibilidad sobre Microsoft Azure que cumpla con un nivel de actividad (uptime) mínimo del <strong>99.9%</strong> en las aplicaciones web alojadas, reduciendo en un <strong>25%</strong> el tiempo de despliegue de nuevas funcionalidades mediante automatización CI/CD y pruebas unitarias, protegiendo proactivamente los datos contra vulnerabilidades como la inyección SQL e impulsando la rentabilidad recurrente a través de herramientas de Inteligencia Artificial y Procesamiento de Lenguaje Natural (PLN).
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200">
                        <h3 class="font-bold text-slate-900 text-sm mb-1.5">Alta Disponibilidad</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Operación 24/7/365 con balanceo global (Azure Front Door) y autoescalamiento de 2 a 10 instancias.</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200">
                        <h3 class="font-bold text-slate-900 text-sm mb-1.5">Agilidad DevSecOps</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Pipelines de entrega continua en Azure DevOps con pruebas unitarias y auditoría SAST/DAST obligatorias.</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200">
                        <h3 class="font-bold text-slate-900 text-sm mb-1.5">Seguridad por Diseño</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Cero vulnerabilidades críticas SQLi mediante Azure WAF, consultas parametrizadas, TDE/TLS 1.3 y Defender for SQL.</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200">
                        <h3 class="font-bold text-slate-900 text-sm mb-1.5">Innovación IA / PLN</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Consumo controlado de Azure AI Services con latencia menor a 1 segundo para diferenciar la oferta cloud.</p>
                    </div>
                </div>
            </div>

            <div class="reveal" x-data="{ tab: 0 }">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                    <div>
                        <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">Descripción del Servicio (3 Capas)</p>
                        <h2 class="text-3xl font-extrabold text-slate-900">Catálogo de 4 Sub-servicios en Microsoft Azure</h2>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button @click="tab = 0" :class="tab === 0 ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-4 py-2 rounded-xl text-xs font-bold transition">1. PaaS (3 Capas)</button>
                        <button @click="tab = 1" :class="tab === 1 ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-4 py-2 rounded-xl text-xs font-bold transition">2. DBaaS SQL</button>
                        <button @click="tab = 2" :class="tab === 2 ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-4 py-2 rounded-xl text-xs font-bold transition">3. AIaaS (IA/PLN)</button>
                        <button @click="tab = 3" :class="tab === 3 ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-4 py-2 rounded-xl text-xs font-bold transition">4. CI/CD y 24/7</button>
                    </div>
                </div>

                @php
                    $subservicios = [
                        [
                            'badge' => 'PaaS • Capa 1 y 2',
                            'titulo' => 'Alojamiento Web en Arquitectura de 3 Capas',
                            'desc' => 'Despliegue y operación administrada de aplicaciones web (Frontend UI/UX y API REST de reglas de negocio) en Azure App Service con balanceo de carga global a través de Azure Front Door.',
                            'specs' => ['Autoescalamiento horizontal de 2 a 10 instancias si CPU > 70% por 5 min.', 'Tiempo de respuesta inferior a 2 segundos en el 95% de las solicitudes.', 'Enrutamiento perimetral cifrado HTTPS/TLS 1.3 con filtrado Azure WAF.'],
                            'metrica' => '99.9% Uptime',
                        ],
                        [
                            'badge' => 'DBaaS • Capa 3',
                            'titulo' => 'Base de Datos Administrada y Segura',
                            'desc' => 'Gestión de persistencia relacional en Azure SQL Database para datos transaccionales, suscripciones y licencias con replicación de alta disponibilidad y blindaje activo contra inyección SQL.',
                            'specs' => ['Cifrado en reposo (TDE) y en tránsito, consultas parametrizadas y Microsoft Defender for SQL.', 'Respaldos automáticos PITR: completo semanal, diferencial c/12 h y logs c/10 min.', 'Retención de 35 días con RPO ≤ 10 min y conmutación automática (failover) ≤ 1 hora.'],
                            'metrica' => '0 Incidentes SQLi',
                        ],
                        [
                            'badge' => 'AIaaS • Capa 2',
                            'titulo' => 'Servicios Cognitivos e Inteligencia Artificial',
                            'desc' => 'Integración segura y consumo controlado mediante cuotas de APIs de Procesamiento de Lenguaje Natural (PLN) y modelos de Inteligencia Artificial en Azure AI Services.',
                            'specs' => ['Latencia promedio de consumo de modelos IA/PLN inferior a 1 segundo.', 'Control de cuotas y alertas de gasto al 80% para optimizar OPEX.', 'Integración directa desde el backend API REST con trazabilidad en Azure Monitor.'],
                            'metrica' => '< 1s Latencia IA',
                        ],
                        [
                            'badge' => 'DevSecOps • Transversal',
                            'titulo' => 'Automatización CI/CD y Monitoreo 24/7',
                            'desc' => 'Flujos automatizados de integración y despliegue continuo en Azure DevOps con pruebas unitarias y escaneo SAST obligatorios, complementados con telemetría continua en Azure Monitor y Application Insights.',
                            'specs' => ['Reducción del 25% en el tiempo de ciclo de despliegue hacia producción.', '100% de liberaciones auditadas vía pipeline y registro formal de cambios (RFC).', 'Pruebas automáticas de disponibilidad cada 5 minutos con alertas 24/7.'],
                            'metrica' => '-25% Despliegue',
                        ],
                    ];
                @endphp

                @foreach ($subservicios as $i => $s)
                    <div x-show="tab === {{ $i }}" x-cloak class="bg-slate-50 rounded-3xl p-8 border border-slate-200 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-8">
                            <span class="inline-block px-3 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-bold mb-3">{{ $s['badge'] }}</span>
                            <h3 class="text-2xl font-extrabold text-slate-900 mb-3">{{ $s['titulo'] }}</h3>
                            <p class="text-slate-600 leading-relaxed mb-5">{{ $s['desc'] }}</p>
                            <ul class="space-y-2.5">
                                @foreach ($s['specs'] as $sp)
                                    <li class="flex items-start gap-2.5 text-sm text-slate-700">
                                        <i data-lucide="check-circle-2" class="w-4 h-4 text-sky-600 shrink-0 mt-0.5"></i>
                                        <span>{{ $sp }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="lg:col-span-4 bg-[#061326] text-white rounded-2xl p-6 text-center">
                            <p class="text-xs uppercase tracking-widest text-sky-400 font-bold mb-2">Indicador Objetivo</p>
                            <p class="text-3xl font-extrabold mb-3">{{ $s['metrica'] }}</p>
                            <p class="text-xs text-slate-400 mb-5">Operación 24/7/365 con soporte interno y externo</p>
                            <a href="{{ route('cedula') }}" class="inline-flex items-center gap-2 text-xs font-bold text-sky-300 hover:text-white transition">
                                Ver arquitectura técnica <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
