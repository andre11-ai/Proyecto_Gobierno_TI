<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="view-transition" content="same-origin">
    <title>@yield('title', 'AzureCore México — Gobierno de TI')</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2338bdf8'%3E%3Cpath d='M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z'/%3E%3C/svg%3E">

    <script>
        (function () {
            const saved = localStorage.getItem('azurecore-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <link rel="stylesheet" href="{{ asset('css/azurecore.css') }}">
    @stack('styles')
</head>
<body class="antialiased bg-white text-slate-900">
    <div id="scroll-progress"></div>

    <header id="main-header" class="fixed top-0 inset-x-0 z-50 glass-nav">
        <div class="nav-inner max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <a href="{{ route('inicio') }}" class="flex items-center gap-2.5 group shrink-0">
                <div class="w-9 h-9 rounded-xl bg-sky-500/20 border border-sky-400/40 flex items-center justify-center text-sky-400 group-hover:bg-sky-500 group-hover:text-white group-hover:scale-105 transition duration-200">
                    <i data-lucide="cloud" class="w-5 h-5"></i>
                </div>
                <div class="leading-tight">
                    <span class="block text-white font-bold text-sm tracking-tight">AzureCore México</span>
                    <span class="block text-[11px] text-sky-400 font-medium">IPN • ESCOM • 7CV4</span>
                </div>
            </a>

            <nav class="hidden xl:flex items-center gap-1 text-sm font-medium text-slate-300">
                <a href="{{ route('inicio') }}" class="px-3 py-2 rounded-lg hover:text-white hover:bg-white/5 active:scale-95 transition {{ request()->routeIs('inicio') ? 'nav-pill-active font-semibold' : '' }}">Inicio</a>
                <a href="{{ route('nosotros') }}" class="px-3 py-2 rounded-lg hover:text-white hover:bg-white/5 active:scale-95 transition {{ request()->routeIs('nosotros') ? 'nav-pill-active font-semibold' : '' }}">Nosotros</a>
                <a href="{{ route('estrategia') }}" class="px-3 py-2 rounded-lg hover:text-white hover:bg-white/5 active:scale-95 transition {{ request()->routeIs('estrategia') ? 'nav-pill-active font-semibold' : '' }}">Estrategia</a>
                <a href="{{ route('negocio') }}" class="px-3 py-2 rounded-lg hover:text-white hover:bg-white/5 active:scale-95 transition {{ request()->routeIs('negocio') ? 'nav-pill-active font-semibold' : '' }}">Caso de Negocio</a>
                <a href="{{ route('cedula') }}" class="px-3 py-2 rounded-lg hover:text-white hover:bg-white/5 active:scale-95 transition {{ request()->routeIs('cedula') ? 'nav-pill-active font-semibold' : '' }}">Cédula ITIL</a>
                <a href="{{ route('seguridad') }}" class="px-3 py-2 rounded-lg hover:text-white hover:bg-white/5 active:scale-95 transition {{ request()->routeIs('seguridad') ? 'nav-pill-active font-semibold' : '' }}">Seguridad ISO</a>
                <a href="{{ route('continuidad') }}" class="px-3 py-2 rounded-lg hover:text-white hover:bg-white/5 active:scale-95 transition {{ request()->routeIs('continuidad') ? 'nav-pill-active font-semibold' : '' }}">Continuidad</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <button id="theme-toggle-btn" type="button" aria-label="Cambiar tema"
                    class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-sky-300 flex items-center justify-center transition duration-200 hover:scale-105 active:scale-95">
                    <i data-lucide="sun" class="w-4 h-4 theme-icon-sun hidden"></i>
                    <i data-lucide="moon" class="w-4 h-4 theme-icon-moon"></i>
                </button>

                <a href="{{ route('descargar-pdf') }}"
                   class="btn-shimmer hidden sm:inline-flex items-center gap-2 bg-sky-500 hover:bg-sky-400 text-slate-950 font-bold text-xs px-4 py-2 rounded-lg active:scale-95 transition shadow-lg shadow-sky-500/20">
                    <i data-lucide="file-down" class="w-4 h-4"></i>
                    <span>Descargar PDF</span>
                </a>
                <button id="mobile-menu-btn" type="button" class="xl:hidden p-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 active:scale-95 transition">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden xl:hidden bg-[#061326] border-t border-slate-800 px-4 py-4 space-y-1 text-sm">
            <a href="{{ route('inicio') }}" class="block px-3 py-2 rounded-lg text-slate-200 hover:bg-white/5">Inicio</a>
            <a href="{{ route('nosotros') }}" class="block px-3 py-2 rounded-lg text-slate-200 hover:bg-white/5">Nosotros</a>
            <a href="{{ route('estrategia') }}" class="block px-3 py-2 rounded-lg text-slate-200 hover:bg-white/5">Estrategia COBIT</a>
            <a href="{{ route('negocio') }}" class="block px-3 py-2 rounded-lg text-slate-200 hover:bg-white/5">Caso de Negocio</a>
            <a href="{{ route('cedula') }}" class="block px-3 py-2 rounded-lg text-slate-200 hover:bg-white/5">Cédula ITIL</a>
            <a href="{{ route('seguridad') }}" class="block px-3 py-2 rounded-lg text-slate-200 hover:bg-white/5">Seguridad ISO 27001</a>
            <a href="{{ route('continuidad') }}" class="block px-3 py-2 rounded-lg text-sky-300 font-semibold hover:bg-white/5">Continuidad (ISO 22301)</a>
            <a href="{{ route('descargar-pdf') }}" class="btn-shimmer block mt-2 text-center bg-sky-500 text-slate-950 font-bold py-2 rounded-lg">Descargar PDF</a>
        </div>
    </header>

    @if (session('error'))
        <div class="fixed bottom-5 left-5 z-50 max-w-md bg-slate-900 text-white border border-amber-400/50 rounded-2xl p-4 shadow-2xl flex items-start gap-3 text-sm" x-data="{ show: true }" x-show="show" x-transition>
            <i data-lucide="info" class="w-5 h-5 text-amber-400 shrink-0 mt-0.5"></i>
            <div class="flex-1">{{ session('error') }}</div>
            <button @click="show = false" class="text-slate-400 hover:text-white"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif

    <main class="pt-16">
        @yield('content')
    </main>

    <button id="back-to-top" type="button" aria-label="Volver arriba"
        class="fixed bottom-6 right-6 z-40 w-11 h-11 rounded-2xl bg-sky-500 hover:bg-sky-400 text-slate-950 shadow-xl shadow-sky-500/30 flex items-center justify-center opacity-0 pointer-events-none translate-y-4 active:scale-95 transition-all duration-300">
        <i data-lucide="arrow-up" class="w-5 h-5"></i>
    </button>

    <footer class="bg-[#061326] text-slate-400 border-t border-slate-800 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <div class="flex items-center gap-2 text-white font-bold text-base mb-3">
                    <i data-lucide="cloud" class="w-5 h-5 text-sky-400"></i> AzureCore México
                </div>
                <p class="leading-relaxed text-xs text-slate-400">
                    Proyecto Final de Gobierno de TI — {{ $data['meta']['institucion'] }}, {{ $data['meta']['escuela'] }}. Servicio {{ $data['meta']['id_servicio'] }} ({{ $data['meta']['fecha'] }}).
                </p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3 text-xs uppercase tracking-wider">Mapa del Sitio</h4>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <a href="{{ route('inicio') }}" class="hover:text-sky-400 transition">Inicio</a>
                    <a href="{{ route('nosotros') }}" class="hover:text-sky-400 transition">Nosotros</a>
                    <a href="{{ route('estrategia') }}" class="hover:text-sky-400 transition">Estrategia COBIT</a>
                    <a href="{{ route('negocio') }}" class="hover:text-sky-400 transition">Caso de Negocio</a>
                    <a href="{{ route('cedula') }}" class="hover:text-sky-400 transition">Cédula ITIL</a>
                    <a href="{{ route('seguridad') }}" class="hover:text-sky-400 transition">Seguridad ISO 27001</a>
                    <a href="{{ route('continuidad') }}" class="hover:text-sky-400 transition">Continuidad ISO 22301</a>
                </div>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3 text-xs uppercase tracking-wider">Autoría • Grupo {{ $data['meta']['grupo'] }}</h4>
                <p class="text-white font-semibold text-xs">{{ $data['meta']['autor']['nombre'] }}</p>
                <p class="text-xs text-sky-400 mt-0.5">{{ $data['meta']['autor']['rol'] }}</p>
                <p class="text-[11px] text-slate-500 mt-3">Docente: {{ $data['meta']['docente'] }}</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/azurecore.js') }}"></script>
    @stack('scripts')
</body>
</html>
