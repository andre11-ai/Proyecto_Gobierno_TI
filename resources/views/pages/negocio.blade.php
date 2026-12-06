@extends('layouts.app')

@section('title', 'Caso de Negocio y ROI — AzureCore México')

@section('content')
    <section class="hero-mesh text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-sky-400 font-bold text-xs uppercase tracking-widest mb-3">Factibilidad Operativa, Tecnológica y Económica</p>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4">Caso de Negocio</h1>
            <p class="text-slate-300 max-w-2xl text-base leading-relaxed">
                Evaluación financiera y operativa del despliegue en Microsoft Azure: inversión inicial conciliada de <strong>$265,000.00 MXN</strong>, ROI estimado superior al <strong>63%</strong> en el Año 1 y recuperación en 4.5 meses.
            </p>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10 reveal">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">01 • Evaluación de Escenarios</p>
                <h2 class="text-3xl font-extrabold text-slate-900">Análisis de Alternativas</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 reveal">
                <div class="p-7 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between card-lift">
                    <div>
                        <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-bold">No recomendada</span>
                        <h3 class="text-lg font-bold text-slate-900 mt-4 mb-2">1. Infraestructura On-Premise</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Alta inversión inicial (CAPEX &gt; $450,000 MXN), mantenimiento físico complejo, escalamiento lento y dificultad para garantizar SLA de 99.9% sin doble centro de datos.</p>
                    </div>
                </div>

                <div class="p-7 rounded-2xl hero-mesh text-white border-2 border-sky-400 shadow-xl flex flex-col justify-between card-lift">
                    <div>
                        <span class="px-3 py-1 rounded-full bg-emerald-400 text-slate-950 text-xs font-extrabold">OPCIÓN RECOMENDADA</span>
                        <h3 class="text-lg font-extrabold mt-4 mb-2">2. Nube Microsoft Azure (PaaS / DBaaS / AIaaS)</h3>
                        <p class="text-sm text-slate-200 leading-relaxed">Modelo OPEX flexible ($265,000 MXN en 5 meses), autoescalamiento nativo, SLA 99.9% con Front Door, seguridad anti-SQLi integrada y acceso inmediato a Azure AI Services.</p>
                    </div>
                </div>

                <div class="p-7 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between card-lift">
                    <div>
                        <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-bold">Descartada</span>
                        <h3 class="text-lg font-bold text-slate-900 mt-4 mb-2">3. Mantener Status Quo</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Cero inversión inicial, pero incumplimiento de metas corporativas 2027, riesgo alto de pérdida de clientes por caídas y rezago frente a competidores con IA/PLN.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50 border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10 reveal">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">02 • Presupuesto Conciliado ($265,000 MXN)</p>
                <h2 class="text-3xl font-extrabold text-slate-900">Desglose de Inversión y Gráficas Financieras</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-10 reveal">
                <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm card-lift">
                    <h3 class="font-bold text-slate-900 mb-1">Inversión por Concepto (MXN)</h3>
                    <p class="text-xs text-slate-500 mb-4">Horizonte inicial de implementación: 5 meses</p>
                    <div class="h-72">
                        <canvas id="budgetBarChart"></canvas>
                    </div>
                </div>
                <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm card-lift">
                    <h3 class="font-bold text-slate-900 mb-1">Distribución por Rubro</h3>
                    <p class="text-xs text-slate-500 mb-4">Operativa ($175,000) vs. Tecnológica ($90,000)</p>
                    <div class="h-72">
                        <canvas id="budgetDonutChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto reveal">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white text-xs uppercase">
                            <th class="py-3.5 px-5">Rubro</th>
                            <th class="py-3.5 px-3 text-center">Cant.</th>
                            <th class="py-3.5 px-5">Concepto y Especificación</th>
                            <th class="py-3.5 px-5 text-right">Monto (MXN)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr class="hover:bg-slate-50 transition"><td class="py-3.5 px-5 font-bold text-slate-900">Operativa</td><td class="py-3.5 px-3 text-center">1</td><td class="py-3.5 px-5 text-slate-600">Arquitecto Cloud Azure / SRE ($20,000/mes × 5 meses)</td><td class="py-3.5 px-5 text-right font-bold">$100,000.00</td></tr>
                        <tr class="hover:bg-slate-50 transition"><td class="py-3.5 px-5 font-bold text-slate-900">Operativa</td><td class="py-3.5 px-3 text-center">1</td><td class="py-3.5 px-5 text-slate-600">Desarrollador Backend / IA &amp; DevSecOps ($15,000/mes × 5 meses)</td><td class="py-3.5 px-5 text-right font-bold">$75,000.00</td></tr>
                        <tr class="hover:bg-slate-50 transition"><td class="py-3.5 px-5 font-bold text-sky-700">Hardware</td><td class="py-3.5 px-3 text-center">2</td><td class="py-3.5 px-5 text-slate-600">Estaciones Core i7 / Ryzen 7, 16 GB RAM, 512 GB SSD NVMe</td><td class="py-3.5 px-5 text-right font-bold">$20,000.00</td></tr>
                        <tr class="hover:bg-slate-50 transition"><td class="py-3.5 px-5 font-bold text-sky-700">Software</td><td class="py-3.5 px-3 text-center">2</td><td class="py-3.5 px-5 text-slate-600">Licencias IDE y Herramientas CI/CD (GitHub Enterprise / Azure DevOps)</td><td class="py-3.5 px-5 text-right font-bold">$15,000.00</td></tr>
                        <tr class="hover:bg-slate-50 transition"><td class="py-3.5 px-5 font-bold text-sky-700">Software</td><td class="py-3.5 px-3 text-center">1</td><td class="py-3.5 px-5 text-slate-600">Suite de Pruebas de carga, Auditoría estática (SAST) y Validación APIs</td><td class="py-3.5 px-5 text-right font-bold">$10,000.00</td></tr>
                        <tr class="hover:bg-slate-50 transition"><td class="py-3.5 px-5 font-bold text-emerald-700">Servicios Azure</td><td class="py-3.5 px-3 text-center">1</td><td class="py-3.5 px-5 text-slate-600">Azure App Service + Azure Front Door (SLA 99.9%) — 5 meses</td><td class="py-3.5 px-5 text-right font-bold">$18,000.00</td></tr>
                        <tr class="hover:bg-slate-50 transition"><td class="py-3.5 px-5 font-bold text-emerald-700">Servicios Azure</td><td class="py-3.5 px-3 text-center">1</td><td class="py-3.5 px-5 text-slate-600">Azure SQL Database + Microsoft Defender for SQL — 5 meses</td><td class="py-3.5 px-5 text-right font-bold">$12,000.00</td></tr>
                        <tr class="hover:bg-slate-50 transition"><td class="py-3.5 px-5 font-bold text-emerald-700">Servicios Azure</td><td class="py-3.5 px-3 text-center">1</td><td class="py-3.5 px-5 text-slate-600">Azure AI Services (Language / PLN) + Azure Monitor 24/7 — 5 meses</td><td class="py-3.5 px-5 text-right font-bold">$15,000.00</td></tr>
                        <tr class="bg-slate-900 text-white font-extrabold">
                            <td colspan="3" class="py-4 px-5">INVERSIÓN TOTAL CONCILIADA (Operativa $175,000 + Tecnológica $90,000)</td>
                            <td class="py-4 px-5 text-right text-sky-400 text-base">$265,000.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 reveal">
                <p class="text-sky-600 font-bold text-xs uppercase tracking-widest mb-2">03 • Calendario Operativo (IPN)</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-6">Plan de Ejecución: 76 Días / 380 Horas</h2>
                <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto shadow-sm">
                    <table class="w-full text-xs sm:text-sm text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 text-slate-700 text-xs uppercase">
                                <th class="py-3 px-4">Mes</th>
                                <th class="py-3 px-2 text-center">Días</th>
                                <th class="py-3 px-2 text-center">Fin Sem.</th>
                                <th class="py-3 px-2 text-center">Inháb.</th>
                                <th class="py-3 px-2 text-center">Lab.</th>
                                <th class="py-3 px-2 text-center">Hrs Tot.</th>
                                <th class="py-3 px-3 text-center">Jorn. (8h)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr class="hover:bg-slate-50 transition"><td class="py-3 px-4 font-bold">Agosto (24 al 31)</td><td class="text-center">8</td><td class="text-center">2</td><td class="text-center">0</td><td class="text-center font-bold">6</td><td class="text-center">30</td><td class="text-center">3.75</td></tr>
                            <tr class="hover:bg-slate-50 transition"><td class="py-3 px-4 font-bold">Septiembre</td><td class="text-center">30</td><td class="text-center">8</td><td class="text-center">1</td><td class="text-center font-bold">21</td><td class="text-center">105</td><td class="text-center">13.125</td></tr>
                            <tr class="hover:bg-slate-50 transition"><td class="py-3 px-4 font-bold">Octubre</td><td class="text-center">31</td><td class="text-center">9</td><td class="text-center">0</td><td class="text-center font-bold">22</td><td class="text-center">110</td><td class="text-center">13.75</td></tr>
                            <tr class="hover:bg-slate-50 transition"><td class="py-3 px-4 font-bold">Noviembre</td><td class="text-center">30</td><td class="text-center">9</td><td class="text-center">2</td><td class="text-center font-bold">19</td><td class="text-center">95</td><td class="text-center">11.875</td></tr>
                            <tr class="hover:bg-slate-50 transition"><td class="py-3 px-4 font-bold">Diciembre (1 al 10)</td><td class="text-center">10</td><td class="text-center">2</td><td class="text-center">0</td><td class="text-center font-bold">8</td><td class="text-center">40</td><td class="text-center">5.00</td></tr>
                            <tr class="bg-sky-50 font-extrabold text-slate-900"><td class="py-3.5 px-4">TOTAL</td><td class="text-center">109</td><td class="text-center">30</td><td class="text-center">3</td><td class="text-center">76</td><td class="text-center text-sky-700">380</td><td class="text-center">47.50</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-5 reveal reveal-delay-1"
                 x-data="{
                     clientes: 12,
                     cuota: 6500,
                     inversionInicial: 265000,
                     opexRestante: 308000,
                     notificar() {
                         window.dispatchEvent(new CustomEvent('roi-sim-update', {
                             detail: { clientes: this.clientes, cuota: this.cuota }
                         }));
                     }
                 }">
                <div class="p-7 rounded-3xl hero-mesh text-white border border-sky-500/30 shadow-xl">
                    <p class="text-xs font-bold uppercase tracking-widest text-sky-400 mb-2">Simulador Interactivo Año 1</p>
                    <h3 class="text-2xl font-extrabold mb-4">Retorno de Inversión y Punto de Equilibrio</h3>

                    <div class="space-y-4 mb-5">
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-300">Clientes empresariales activos</span>
                                <span class="font-bold text-sky-300" x-text="clientes + ' clientes'"></span>
                            </div>
                            <input type="range" min="6" max="25" x-model.number="clientes" @input="notificar()" class="w-full accent-sky-400 cursor-pointer">
                        </div>
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-300">Suscripción mensual promedio (MXN)</span>
                                <span class="font-bold text-sky-300" x-text="'$' + cuota.toLocaleString('es-MX')"></span>
                            </div>
                            <input type="range" min="4500" max="10000" step="500" x-model.number="cuota" @input="notificar()" class="w-full accent-sky-400 cursor-pointer">
                        </div>
                    </div>

                    <div class="h-44 mb-5">
                        <canvas id="roiLineChart"></canvas>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-4 border-t border-white/10">
                        <div class="bg-white/5 p-3.5 rounded-xl">
                            <p class="text-[11px] text-slate-400">Ingresos Brutos Año 1</p>
                            <p class="text-base font-extrabold text-white mt-0.5" x-text="'$' + (clientes * cuota * 12).toLocaleString('es-MX')"></p>
                        </div>
                        <div class="bg-white/5 p-3.5 rounded-xl">
                            <p class="text-[11px] text-slate-400">Beneficio Neto Año 1</p>
                            <p class="text-base font-extrabold text-emerald-400 mt-0.5" x-text="'$' + ((clientes * cuota * 12) - inversionInicial - opexRestante).toLocaleString('es-MX')"></p>
                        </div>
                        <div class="bg-white/5 p-3.5 rounded-xl">
                            <p class="text-[11px] text-slate-400">ROI Proyectado Año 1</p>
                            <p class="text-xl font-extrabold text-sky-400 mt-0.5" x-text="Math.round((((clientes * cuota * 12) - inversionInicial - opexRestante) / (inversionInicial + opexRestante)) * 100) + '%'"></p>
                        </div>
                        <div class="bg-white/5 p-3.5 rounded-xl">
                            <p class="text-[11px] text-slate-400">Payback Estimado</p>
                            <p class="text-xl font-extrabold text-amber-300 mt-0.5" x-text="(inversionInicial / (clientes * cuota)).toFixed(1) + ' m'"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/negocio.js') }}"></script>
@endpush
