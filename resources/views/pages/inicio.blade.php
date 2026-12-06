@extends('layouts.app')

@section('title', 'AzureCore México — Gobierno de TI en Microsoft Azure')

@section('content')
    <section class="hero-mesh text-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-sky-500/15 border border-sky-400/30 text-sky-300 text-xs font-semibold mb-6">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ $data['meta']['institucion'] }} • {{ $data['meta']['escuela'] }} • {{ $data['meta']['grupo'] }}
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.08] mb-6">
                    Infraestructura Cloud en <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-cyan-200">Microsoft Azure</span> bajo Gobierno de TI
                </h1>

                <p class="text-slate-300 text-base sm:text-lg leading-relaxed mb-8 max-w-2xl">
                    Proyecto integral de <strong>19 componentes</strong> para {{ $data['meta']['empresa'] }}: arquitectura de tres capas, automatización DevSecOps, Inteligencia Artificial y resiliencia bajo <strong>COBIT 2019</strong>, <strong>ITIL 4</strong>, <strong>ISO 27001</strong> e <strong>ISO 22301</strong>.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="#introduccion" class="btn-shimmer inline-flex items-center gap-2 bg-sky-500 hover:bg-sky-400 text-slate-950 font-bold px-6 py-3.5 rounded-xl text-sm active:scale-95 transition shadow-lg shadow-sky-500/25">
                        Comenzar recorrido <i data-lucide="arrow-down" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('continuidad') }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/15 text-white font-semibold px-6 py-3.5 rounded-xl text-sm border border-white/15 active:scale-95 transition">
                        Explorar Continuidad BCP/DRP <i data-lucide="shield-check" class="w-4 h-4 text-emerald-400"></i>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-16 pt-10 border-t border-white/10">
                @foreach ($data['kpis'] as $kpi)
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-5 backdrop-blur-sm">
                        <p class="text-xs font-medium text-slate-400">{{ $kpi['label'] }}</p>
                        <p class="text-3xl sm:text-4xl font-extrabold text-white mt-1">{{ $kpi['valor'] }}</p>
                        <p class="text-xs text-sky-400 mt-1">{{ $kpi['detalle'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="introduccion" class="py-20 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl reveal">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">01 • Contexto del Proyecto</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">
                    El puente entre la estrategia de negocio y la nube
                </h2>
                <p class="text-slate-600 text-base">
                    Desliza para recorrer cómo el Gobierno de TI transforma la infraestructura en Microsoft Azure en valor medible, seguro y continuo.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 mt-12 items-start">
                <div class="lg:col-span-7 space-y-5 text-slate-600 leading-relaxed text-justify reveal reveal-delay-1">
                    <p>
                        En el entorno empresarial contemporáneo, la tecnología de la información ha dejado de ser un área meramente operativa de soporte para convertirse en el habilitador central de la competitividad, la continuidad del negocio y la generación de valor sostenible. Adoptar plataformas en la nube, inteligencia artificial o flujos de automatización sin un marco formal de dirección conlleva sobrecostos operativos, brechas de ciberseguridad y caídas que erosionan la confianza del cliente.
                    </p>
                    <p>
                        Mientras que el <strong class="text-slate-900">Gobierno Corporativo</strong> establece las normas, estructuras y mecanismos de rendición de cuentas que guían a la organización en su conjunto, el <strong class="text-slate-900">Gobierno de TI</strong> traduce dichas directrices en políticas, marcos de control y decisiones de inversión bajo estándares internacionales como <strong class="text-slate-900">COBIT 2019</strong>, <strong class="text-slate-900">ITIL 4</strong>, <strong class="text-slate-900">ISO/IEC 27001</strong> e <strong class="text-slate-900">ISO 22301:2012</strong>.
                    </p>
                    <p>
                        Este proyecto desarrolla el diseño integral de gobierno, planeación estratégica, justificación económica, operación de servicio, gestión de riesgos y continuidad del negocio del <strong class="text-slate-900">{{ $data['meta']['servicio'] }}</strong> ({{ $data['meta']['id_servicio'] }}) de <strong class="text-slate-900">{{ $data['meta']['empresa'] }}</strong>, sustentado en una arquitectura de tres capas con capacidades PaaS, DBaaS, AIaaS (PLN/IA) y CI/CD con telemetría 24/7.
                    </p>
                    <p>
                        La solución consolida los <strong class="text-slate-900">19 componentes completos</strong>: desde la identidad organizacional y el Balanced Scorecard hasta el Caso de Negocio conciliado por <strong class="text-slate-900">$265,000.00 MXN</strong>, la Cédula de Servicio ITIL, el Inventario de Activos y Matriz de Riesgos (5 Infraestructuras Críticas), los 3 BIAs Tácticos, el BIA Operacional (35 recursos priorizados) y el Plan de Continuidad BCP/DRP.
                    </p>
                </div>

                <div class="lg:col-span-5 space-y-4 reveal reveal-delay-2">
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 card-lift">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="w-9 h-9 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center"><i data-lucide="compass" class="w-5 h-5"></i></span>
                            <h3 class="font-bold text-slate-900">Alineación COBIT 2019</h3>
                        </div>
                        <p class="text-sm text-slate-600">Cascada de metas que vincula la automatización DevSecOps (MTI3) con el SLA de 99.9% (MC2) y el crecimiento de +20% en ingresos (MC1).</p>
                    </div>
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 card-lift">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center"><i data-lucide="layers" class="w-5 h-5"></i></span>
                            <h3 class="font-bold text-slate-900">Operación ITIL 4 en Azure</h3>
                        </div>
                        <p class="text-sm text-slate-600">Cédula completa, Matriz RACI, SLAs/OLAs medibles y arquitectura redundante con Front Door, App Service, SQL Database y AI Services.</p>
                    </div>
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 card-lift">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="w-9 h-9 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center"><i data-lucide="shield-alert" class="w-5 h-5"></i></span>
                            <h3 class="font-bold text-slate-900">Seguridad ISO 27001 y Continuidad ISO 22301</h3>
                        </div>
                        <p class="text-sm text-slate-600">9 activos inventariados, 5 Infraestructuras Críticas, 3 BIAs Tácticos, 1 BIA Operacional (35 recursos) y 4 Playbooks BCP/DRP ejecutables.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50 border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12 reveal">
                <div>
                    <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">02 • Índice Interactivo</p>
                    <h2 class="text-3xl font-extrabold text-slate-900">Los 6 módulos completos del proyecto</h2>
                </div>
                <p class="text-sm text-slate-500 max-w-md">19 de 19 componentes integrados y navegables de principio a fin, con descarga directa del documento consolidado.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $modulos = [
                        ['route' => 'nosotros', 'icon' => 'building-2', 'titulo' => 'Nosotros y el Servicio', 'desc' => 'Misión, Visión, 6 Valores Corporativos, Objetivo General y los 4 Sub-servicios Cloud.', 'tag' => 'Identidad'],
                        ['route' => 'estrategia', 'icon' => 'target', 'titulo' => 'Estrategia COBIT 2019', 'desc' => 'Metas Corporativas, Metas de TI, Cascada de Metas interactiva y Mapa Estratégico BSC.', 'tag' => 'Gobierno'],
                        ['route' => 'negocio', 'icon' => 'bar-chart-3', 'titulo' => 'Caso de Negocio', 'desc' => 'Alternativas, cronograma (380 h), presupuesto conciliado ($265,000 MXN) y simulador ROI.', 'tag' => 'Finanzas'],
                        ['route' => 'cedula', 'icon' => 'server', 'titulo' => 'Cédula de Servicio ITIL', 'desc' => 'Ficha técnica, Matriz RACI filtrable, arquitectura SVG animada de 3 capas, SLAs y OLAs.', 'tag' => 'Operación'],
                        ['route' => 'seguridad', 'icon' => 'shield-check', 'titulo' => 'Activos y Riesgos ISO 27001', 'desc' => 'Inventario de 3 procesos (9 activos), Matriz CID con Radar y 5 Infraestructuras Críticas.', 'tag' => 'ISO 27001'],
                        ['route' => 'continuidad', 'icon' => 'life-buoy', 'titulo' => 'Continuidad: BIAs y BCP/DRP', 'desc' => '3 BIAs Tácticos con Heatmap temporal, BIA Operacional (35 recursos) y Simulador BCP/DRP.', 'tag' => 'Nuevo • ISO 22301'],
                    ];
                @endphp

                @foreach ($modulos as $idx => $m)
                    <a href="{{ route($m['route']) }}" class="group bg-white rounded-2xl p-7 border border-slate-200 card-lift flex flex-col justify-between reveal reveal-delay-{{ ($idx % 3) + 1 }}">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <span class="w-11 h-11 rounded-xl bg-slate-900 text-sky-400 flex items-center justify-center group-hover:bg-sky-600 group-hover:text-white transition">
                                    <i data-lucide="{{ $m['icon'] }}" class="w-5 h-5"></i>
                                </span>
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ str_contains($m['tag'], 'Nuevo') ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $m['tag'] }}
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-sky-600 transition mb-2">{{ $m['titulo'] }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $m['desc'] }}</p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-sky-600">
                            <span>Abrir sección</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8 reveal">
                <a href="{{ route('descargar-pdf') }}" class="btn-shimmer group hero-mesh text-white rounded-2xl p-6 sm:p-7 border border-sky-500/30 card-lift flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-sky-500/20 text-sky-300 flex items-center justify-center shrink-0">
                            <i data-lucide="file-down" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold">Centro de Descarga — Proyecto Consolidado (19/19)</h3>
                            <p class="text-sm text-slate-300">Descarga el documento oficial completo en PDF con todos los entregables, diagramas y anexos.</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-2 bg-sky-500 text-slate-950 font-bold text-xs px-5 py-3 rounded-xl shrink-0 self-start sm:self-center">
                        Descargar PDF <i data-lucide="download" class="w-4 h-4"></i>
                    </span>
                </a>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <div class="text-center max-w-xl mx-auto mb-10">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">03 • Autoría y Ficha Académica</p>
                <h2 class="text-3xl font-extrabold text-slate-900">Responsable del Proyecto</h2>
            </div>

            <div class="bg-slate-50 rounded-3xl border border-slate-200 p-8 sm:p-10 grid grid-cols-1 md:grid-cols-12 gap-8 items-center card-lift">
                <div class="md:col-span-5 flex flex-col items-center md:items-start text-center md:text-left md:border-r md:border-slate-200 md:pr-8">
                    <div class="w-16 h-16 rounded-2xl bg-[#061326] text-sky-400 font-extrabold text-2xl flex items-center justify-center mb-4 shadow-lg shadow-sky-900/20">
                        AE
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900">{{ $data['meta']['autor']['nombre'] }}</h3>
                    <p class="text-xs font-bold text-sky-700 mt-1">{{ $data['meta']['autor']['rol'] }}</p>
                    <p class="text-xs text-slate-500 mt-2">{{ $data['meta']['autor']['correo'] }}</p>
                </div>

                <div class="md:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-bold text-slate-400">Institución</p>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $data['meta']['institucion'] }}</p>
                        <p class="text-xs text-slate-500">{{ $data['meta']['escuela'] }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-bold text-slate-400">Programa y Grupo</p>
                        <p class="font-bold text-slate-900 mt-0.5">Grupo {{ $data['meta']['grupo'] }}</p>
                        <p class="text-xs text-slate-500">{{ $data['meta']['carrera'] }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-bold text-slate-400">Docente</p>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $data['meta']['docente'] }}</p>
                        <p class="text-xs text-slate-500">{{ $data['meta']['materia'] }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-bold text-slate-400">Fecha y Alcance</p>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $data['meta']['fecha'] }}</p>
                        <p class="text-xs text-emerald-700 font-semibold">19 de 19 puntos integrados</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
