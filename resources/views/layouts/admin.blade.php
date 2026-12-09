<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel de Control') | Admin E-Sports Hub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-gaming { font-family: 'Orbitron', sans-serif; }
        .font-tech { font-family: 'Rajdhani', sans-serif; }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-200 min-h-screen flex flex-col md:flex-row antialiased">

    <!-- Admin Sidebar -->
    <aside class="w-full md:w-64 bg-[#080c14] border-r border-slate-800 flex-shrink-0 flex flex-col">
        <!-- Logo & Admin Badge -->
        <div class="p-5 border-b border-slate-800 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-500 to-rose-600 flex items-center justify-center font-bold text-black text-sm shadow-lg shadow-amber-500/20">
                    AD
                </div>
                <div>
                    <span class="font-gaming text-sm font-bold tracking-wider text-white">ADMIN</span>
                    <span class="font-gaming text-sm font-bold text-amber-400">PANEL</span>
                </div>
            </a>
            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-950 text-amber-400 border border-amber-800">
                v2.0
            </span>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-grow p-4 space-y-1 overflow-y-auto">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2 font-tech">Principal</div>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                <span>Dashboard General</span>
            </a>

            <a href="{{ route('admin.users') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.users*') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Usuarios & Roles</span>
            </a>

            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mt-5 mb-2 font-tech">Competición</div>

            <a href="{{ route('admin.tournaments') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.tournaments*') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span>Torneos & Brackets</span>
            </a>

            <a href="{{ route('admin.matches') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.matches*') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Partidas & Resultados</span>
            </a>

            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mt-5 mb-2 font-tech">E-Commerce & Tienda</div>

            <a href="{{ route('admin.orders') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.orders*') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span>Pedidos Recibidos</span>
            </a>

            <a href="{{ route('admin.products') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.products*') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span>Catálogo de Productos</span>
            </a>

            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mt-5 mb-2 font-tech">Seguridad & Ajustes</div>

            <a href="{{ route('admin.reports') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.reports*') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Moderación & Reportes</span>
                </div>
                @php $pendingCnt = \App\Models\Report::where('status', 'pending')->count(); @endphp
                @if($pendingCnt > 0)
                    <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-rose-600 text-white">{{ $pendingCnt }}</span>
                @endif
            </a>

            <a href="{{ route('admin.banners') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.banners*') ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30 font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                <span>Banners & Google Ads</span>
            </a>
        </nav>

        <!-- Back to Website Footer -->
        <div class="p-4 border-t border-slate-800">
            <a href="{{ route('home') }}" class="flex items-center space-x-2 px-3 py-2 rounded-xl text-xs font-semibold text-cyan-400 hover:text-cyan-300 hover:bg-cyan-950/30 border border-cyan-800/40 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Volver a la Web Pública</span>
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-grow flex flex-col min-w-0">
        <!-- Top Bar -->
        <header class="h-16 bg-[#0a0e1a] border-b border-slate-800 flex items-center justify-between px-6">
            <div class="flex items-center space-x-2">
                <h1 class="text-lg font-bold text-white font-gaming">@yield('page_title', 'Administración')</h1>
            </div>

            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2 text-xs text-slate-400">
                    <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-7 h-7 rounded-lg border border-amber-500/40 object-cover">
                    <span class="text-slate-200 font-semibold">{{ Auth::user()->name }}</span>
                    <span class="px-2 py-0.5 rounded bg-amber-950/80 text-amber-400 font-bold uppercase text-[10px]">{{ Auth::user()->role }}</span>
                </div>
            </div>
        </header>

        <!-- Flash messages inside admin -->
        <div class="p-6 pb-0">
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-950/80 border border-emerald-500/40 text-emerald-200 flex items-center space-x-3 shadow-lg">
                    <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-xl bg-rose-950/80 border border-rose-500/40 text-rose-200 flex items-center space-x-3 shadow-lg">
                    <svg class="w-5 h-5 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @if(session('info'))
                <div class="p-4 rounded-xl bg-sky-950/80 border border-sky-500/40 text-sky-200 flex items-center space-x-3 shadow-lg">
                    <svg class="w-5 h-5 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-medium">{{ session('info') }}</span>
                </div>
            @endif
        </div>

        <!-- Content -->
        <main class="p-6 flex-grow">
            @yield('content')
        </main>
    </div>

    @yield('scripts')
</body>
</html>

