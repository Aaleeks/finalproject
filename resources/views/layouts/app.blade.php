<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-Sports Hub') | Plataforma de Torneos Competitivos y Comunidad Gamer</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Rajdhani:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-gaming { font-family: 'Orbitron', sans-serif; }
        .font-tech { font-family: 'Rajdhani', sans-serif; }
    </style>
</head>
<body class="bg-[#090d16] text-slate-200 min-h-screen flex flex-col antialiased selection:bg-cyan-500 selection:text-black">

    <!-- Top Announcement / Sponsor Bar -->
    @if(isset($headerBanner) && $headerBanner)
        <div class="bg-gradient-to-r from-cyan-950 via-slate-900 to-purple-950 border-b border-cyan-900/40 py-1.5 px-4 text-center text-xs">
            <span class="text-cyan-400 font-semibold uppercase tracking-wider mr-2">Patrocinador:</span>
            <a href="{{ $headerBanner->target_url ?? '#' }}" target="_blank" class="text-slate-300 hover:text-white underline decoration-cyan-500/50">
                {{ $headerBanner->title }}
            </a>
        </div>
    @endif

    <!-- Main Navigation Bar -->
    <header class="sticky top-0 z-50 bg-[#090d16]/90 backdrop-blur-md border-b border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18">
                <!-- Brand / Logo -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2.5 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-cyan-500/20 group-hover:shadow-cyan-500/40 transition-all duration-300">
                            <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <span class="font-gaming text-xl font-bold tracking-wider bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 via-sky-300 to-indigo-400">E-SPORTS</span>
                            <span class="font-gaming text-xl font-bold text-white tracking-widest ml-1">HUB</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1 lg:space-x-2">
                    <a href="{{ route('tournaments.index') }}" class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('tournaments.*') ? 'text-cyan-400 bg-cyan-950/40 border border-cyan-800/50' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Torneos
                    </a>
                    <a href="{{ route('forum.index') }}" class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('forum.*') ? 'text-cyan-400 bg-cyan-950/40 border border-cyan-800/50' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Comunidad / Foro
                    </a>
                    <a href="{{ route('chat.room') }}" class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors flex items-center space-x-1.5 {{ request()->routeIs('chat.*') ? 'text-cyan-400 bg-cyan-950/40 border border-cyan-800/50' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Chat en Vivo</span>
                    </a>
                    <a href="{{ route('shop.index') }}" class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('shop.*') ? 'text-cyan-400 bg-cyan-950/40 border border-cyan-800/50' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Tienda Oficial
                    </a>
                </nav>

                <!-- Right Side: Cart & User Actions -->
                <div class="flex items-center space-x-3">
                    <!-- Shopping Cart Icon -->
                    @php $cartCount = array_sum(array_column(session('cart', []), 'quantity')); @endphp
                    <a href="{{ route('shop.cart') }}" class="relative p-2.5 rounded-xl bg-slate-800/60 hover:bg-slate-800 text-slate-300 hover:text-white border border-slate-700/60 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-gradient-to-r from-pink-500 to-rose-600 text-white text-[11px] font-bold w-5 h-5 rounded-full flex items-center justify-center shadow-md">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <!-- User Menu Dropdown -->
                        <div class="relative group" id="userMenuDropdown">
                            <button class="flex items-center space-x-2.5 p-1.5 pr-3 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/70 transition-all focus:outline-none">
                                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-lg object-cover border border-cyan-500/40">
                                <span class="hidden sm:inline text-sm font-semibold text-slate-200">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div class="hidden group-hover:block absolute right-0 mt-2 w-56 rounded-xl bg-[#131b2e] border border-slate-700/80 shadow-2xl py-2 z-50">
                                <div class="px-4 py-2 border-b border-slate-800 text-xs">
                                    <div class="font-bold text-white">{{ Auth::user()->name }}</div>
                                    <div class="text-slate-400 truncate">{{ Auth::user()->email }}</div>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ Auth::user()->role === 'admin' ? 'bg-red-950 text-red-400 border border-red-800' : (Auth::user()->role === 'moderator' ? 'bg-purple-950 text-purple-400 border border-purple-800' : 'bg-cyan-950 text-cyan-400 border border-cyan-800') }}">
                                        Rol: {{ Auth::user()->role }}
                                    </span>
                                </div>

                                @if(Auth::user()->canModerate())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 px-4 py-2.5 text-sm font-semibold text-amber-400 hover:bg-amber-950/30 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>Panel de Administración</span>
                                    </a>
                                @endif

                                <a href="{{ route('profile.show', Auth::user()->name) }}" class="flex items-center space-x-2 px-4 py-2 text-sm text-slate-300 hover:text-white hover:bg-slate-800/60">
                                    <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span>Mi Perfil Público</span>
                                </a>

                                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2 px-4 py-2 text-sm text-slate-300 hover:text-white hover:bg-slate-800/60">
                                    <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    <span>Editar Perfil & Game IDs</span>
                                </a>

                                <a href="{{ route('orders.index') }}" class="flex items-center space-x-2 px-4 py-2 text-sm text-slate-300 hover:text-white hover:bg-slate-800/60">
                                    <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    <span>Mis Pedidos</span>
                                </a>

                                <div class="border-t border-slate-800 mt-1 pt-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left flex items-center space-x-2 px-4 py-2 text-sm text-rose-400 hover:bg-rose-950/20">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                            <span>Cerrar Sesión</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Guest Buttons -->
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white rounded-xl hover:bg-slate-800/60 transition-all">
                                Entrar
                            </a>
                            <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold text-black bg-gradient-to-r from-cyan-400 to-indigo-400 hover:from-cyan-300 hover:to-indigo-300 rounded-xl shadow-lg shadow-cyan-500/20 transition-all">
                                Registrarse
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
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

        @if(session('warning'))
            <div class="p-4 rounded-xl bg-amber-950/80 border border-amber-500/40 text-amber-200 flex items-center space-x-3 shadow-lg">
                <svg class="w-5 h-5 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span class="text-sm font-medium">{{ session('warning') }}</span>
            </div>
        @endif

        @if(session('info'))
            <div class="p-4 rounded-xl bg-sky-950/80 border border-sky-500/40 text-sky-200 flex items-center space-x-3 shadow-lg">
                <svg class="w-5 h-5 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-medium">{{ session('info') }}</span>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Global Footer -->
    <footer class="mt-20 border-t border-slate-800 bg-[#070b12] text-slate-400">
        <!-- Sponsor / AdSense Slot Footer -->
        <div class="border-b border-slate-800/80 py-4 px-4 text-center bg-slate-950/40">
            <div class="max-w-4xl mx-auto flex flex-wrap items-center justify-center gap-6 text-xs text-slate-400 uppercase tracking-widest font-semibold">
                <span>Partners Oficiales:</span>
                <span class="text-slate-300 font-gaming">HYPERX</span>
                <span class="text-slate-300 font-gaming">RED BULL ESPORTS</span>
                <span class="text-slate-300 font-gaming">LOGITECH G</span>
                <span class="text-slate-300 font-gaming">TWITCH</span>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Col 1: Brand Info -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 rounded-lg bg-cyan-500 flex items-center justify-center text-black font-bold">
                            EH
                        </div>
                        <span class="font-gaming text-lg font-bold text-white">E-SPORTS HUB</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        La mayor plataforma competitiva para jugadores de esports. Torneos con premios en metálico, brackets en tiempo real, chat privado de partidas y comunidad activa.
                    </p>
                </div>

                <!-- Col 2: Torneos & Plataforma -->
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4 font-tech">Competición</h3>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('tournaments.index') }}" class="hover:text-cyan-400 transition-colors">Todos los Torneos</a></li>
                        <li><a href="{{ route('tournaments.index', ['game' => 'Valorant']) }}" class="hover:text-cyan-400 transition-colors">Torneos de Valorant</a></li>
                        <li><a href="{{ route('tournaments.index', ['game' => 'Counter-Strike 2']) }}" class="hover:text-cyan-400 transition-colors">Torneos CS2</a></li>
                        <li><a href="{{ route('tournaments.index', ['game' => 'Rocket League']) }}" class="hover:text-cyan-400 transition-colors">Rocket League Cups</a></li>
                    </ul>
                </div>

                <!-- Col 3: Comunidad & Tienda -->
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4 font-tech">Comunidad</h3>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('forum.index') }}" class="hover:text-cyan-400 transition-colors">Foros de Discusión</a></li>
                        <li><a href="{{ route('chat.room') }}" class="hover:text-cyan-400 transition-colors">Sala de Chat General</a></li>
                        <li><a href="{{ route('shop.index') }}" class="hover:text-cyan-400 transition-colors">Tienda Oficial & Pases VIP</a></li>
                        <li><a href="{{ route('shop.cart') }}" class="hover:text-cyan-400 transition-colors">Cesta de Compra</a></li>
                    </ul>
                </div>

                <!-- Col 4: Legal & RGPD -->
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4 font-tech">Legal & Privacidad</h3>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('legal.privacy') }}" class="hover:text-cyan-400 transition-colors">Política de Privacidad (RGPD)</a></li>
                        <li><a href="{{ route('legal.terms') }}" class="hover:text-cyan-400 transition-colors">Términos de Servicio & Fair Play</a></li>
                        <li><a href="{{ route('profile.edit') }}" class="hover:text-cyan-400 transition-colors">Gestión y Borrado de Datos</a></li>
                        <li><span class="text-slate-400">Protección RGPD (UE) 2016/679</span></li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-slate-800 text-center text-xs text-slate-400 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p>&copy; 2026 E-Sports Hub. Proyecto Final de Desarrollo Web. Todos los derechos reservados.</p>
                <div class="flex items-center space-x-4 text-xs">
                    <span class="inline-flex items-center space-x-1.5 text-emerald-400">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Servidores 100% Operativos</span>
                    </span>
                </div>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>

