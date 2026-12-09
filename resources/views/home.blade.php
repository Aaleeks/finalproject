@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden py-20 lg:py-28 border-b border-slate-800/80">
    <!-- Ambient glowing backgrounds -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-500/15 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 -right-40 w-96 h-96 bg-purple-500/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-cyan-950/60 border border-cyan-800/60 text-xs font-semibold text-cyan-300">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                    <span>TEMPORADA COMPETITIVA 2026 ABIERTA</span>
                </div>

                <h1 class="font-gaming text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                    COMPITE. VENCE. <br>
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 via-sky-300 to-indigo-400">
                        DOMINA EL CIRCUITO.
                    </span>
                </h1>

                <p class="text-slate-300 text-base sm:text-lg max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    La plataforma definitiva para torneos de esports. Inscríbete en competiciones con premios en metálico, sigue brackets interactivos en directo, chatea en salas privadas con tus rivales y forma equipo en nuestra comunidad.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                    <a href="{{ route('tournaments.index') }}" class="w-full sm:w-auto px-8 py-4 rounded-xl font-gaming text-sm font-bold tracking-wider text-black bg-gradient-to-r from-cyan-400 via-sky-300 to-indigo-400 hover:from-cyan-300 hover:to-indigo-300 shadow-xl shadow-cyan-500/25 transition-all transform hover:-translate-y-0.5 text-center">
                        EXPLORAR TORNEOS
                    </a>
                    <a href="{{ route('chat.room') }}" class="w-full sm:w-auto px-8 py-4 rounded-xl font-gaming text-sm font-bold tracking-wider text-white bg-slate-900/90 hover:bg-slate-800 border border-slate-700/80 transition-all text-center flex items-center justify-center space-x-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>SALA DE CHAT EN VIVO</span>
                    </a>
                </div>

                <!-- Platform Highlights Metrics -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-8 border-t border-slate-800/80">
                    <div>
                        <div class="font-gaming text-2xl font-bold text-white">{{ $stats['users'] }}+</div>
                        <div class="text-xs text-slate-400 font-medium">Jugadores Registrados</div>
                    </div>
                    <div>
                        <div class="font-gaming text-2xl font-bold text-cyan-400">{{ $stats['tournaments'] }}</div>
                        <div class="text-xs text-slate-400 font-medium">Torneos Activos</div>
                    </div>
                    <div>
                        <div class="font-gaming text-2xl font-bold text-emerald-400">{{ $stats['prize_money'] }}</div>
                        <div class="text-xs text-slate-400 font-medium">Bolsa de Premios</div>
                    </div>
                    <div>
                        <div class="font-gaming text-2xl font-bold text-indigo-400">{{ $stats['matches'] }}</div>
                        <div class="text-xs text-slate-400 font-medium">Partidas Jugadas</div>
                    </div>
                </div>
            </div>

            <!-- Hero Live Match Spotlight Card -->
            <div class="lg:col-span-5">
                <div class="relative bg-gradient-to-b from-slate-900 to-[#0e1526] border border-cyan-500/30 rounded-2xl p-6 shadow-2xl shadow-cyan-950/50">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-800 text-xs">
                        <span class="flex items-center space-x-1.5 text-rose-400 font-bold uppercase tracking-wider">
                            <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                            <span>PARTIDA DESTACADA EN DIRECTO</span>
                        </span>
                        <span class="text-slate-400 font-tech uppercase text-xs">CS2 Pro Circuit</span>
                    </div>

                    <div class="py-6 flex items-center justify-between text-center">
                        <div class="space-y-2">
                            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&auto=format&fit=crop&q=80" class="w-16 h-16 rounded-2xl mx-auto border-2 border-cyan-400 object-cover shadow-lg shadow-cyan-500/30">
                            <div class="font-bold text-sm text-white">Pablo ProGamer</div>
                            <span class="px-2 py-0.5 rounded text-[10px] bg-cyan-950 text-cyan-400 border border-cyan-800">Seed #1</span>
                        </div>

                        <div class="space-y-1">
                            <div class="font-gaming text-3xl font-extrabold text-white">2 - 1</div>
                            <div class="text-[11px] font-bold text-amber-400 uppercase tracking-widest">MAPA FINAL</div>
                        </div>

                        <div class="space-y-2">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80" class="w-16 h-16 rounded-2xl mx-auto border-2 border-slate-600 object-cover">
                            <div class="font-bold text-sm text-white">S1mple Aim</div>
                            <span class="px-2 py-0.5 rounded text-[10px] bg-slate-800 text-slate-400">Seed #2</span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-800 flex items-center justify-between text-xs">
                        <span class="text-slate-400">Árbitro: <strong class="text-slate-300">Mod Valkyrie</strong></span>
                        <a href="{{ route('matches.show', 1) }}" class="px-3.5 py-1.5 rounded-lg bg-cyan-500/20 hover:bg-cyan-500/30 text-cyan-300 font-semibold border border-cyan-500/40 transition-colors">
                            Entrar a Sala de Partida →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Tournaments Section -->
<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="font-gaming text-2xl sm:text-3xl font-bold text-white tracking-wide">TORNEOS DESTACADOS</h2>
            <p class="text-xs text-slate-400 mt-1">Inscripciones abiertas por orden de llegada con premios garantizados</p>
        </div>
        <a href="{{ route('tournaments.index') }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 flex items-center space-x-1">
            <span>Ver todos los torneos</span>
            <span>→</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($featuredTournaments as $tournament)
            <div class="bg-[#111827] border border-slate-800 hover:border-cyan-500/40 rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1 group flex flex-col justify-between shadow-xl">
                <div>
                    <!-- Banner -->
                    <div class="relative h-44 overflow-hidden bg-slate-900">
                        <img src="{{ $tournament->banner ?? 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=800' }}" alt="{{ $tournament->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#111827] via-transparent to-transparent"></div>

                        <!-- Game Badge -->
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider bg-black/70 backdrop-blur-md text-cyan-400 border border-cyan-500/40">
                            {{ $tournament->game }}
                        </span>

                        <!-- Prize Pool Badge -->
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-xs font-bold font-gaming bg-emerald-950/80 backdrop-blur-md text-emerald-400 border border-emerald-500/40">
                            {{ $tournament->prize_pool }}
                        </span>
                    </div>

                    <!-- Details -->
                    <div class="p-5 space-y-3">
                        <h3 class="font-gaming text-base font-bold text-white group-hover:text-cyan-400 transition-colors">
                            {{ $tournament->title }}
                        </h3>

                        <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed">
                            {{ $tournament->description }}
                        </p>

                        <!-- Progress Bar Participants -->
                        <div class="space-y-1.5 pt-2">
                            <div class="flex items-center justify-between text-xs text-slate-400">
                                <span>Inscritos:</span>
                                <span class="font-semibold text-slate-200">{{ $tournament->participants_count }} / {{ $tournament->max_participants }}</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                                @php $pct = min(100, round(($tournament->participants_count / $tournament->max_participants) * 100)); @endphp
                                <div class="h-full bg-gradient-to-r from-cyan-500 to-indigo-500 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer action -->
                <div class="p-5 pt-0">
                    <a href="{{ route('tournaments.show', $tournament->slug) }}" class="w-full py-2.5 px-4 rounded-xl text-center block font-tech text-sm font-bold tracking-wider uppercase text-cyan-300 bg-cyan-950/60 hover:bg-cyan-900/80 border border-cyan-800/50 transition-all">
                        Detalles & Brackets
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Community & Shop Split Section -->
<section class="py-12 bg-[#080c14] border-y border-slate-800/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- Left: Community Forum Discussions Preview -->
            <div class="lg:col-span-7 space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-gaming text-2xl font-bold text-white tracking-wide">FORO DE LA COMUNIDAD</h2>
                        <p class="text-xs text-slate-400 mt-1">Debates, reclutamiento de equipos LFG y tácticas</p>
                    </div>
                    <a href="{{ route('forum.index') }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300">Ver foro completo →</a>
                </div>

                <div class="space-y-3">
                    @foreach($recentThreads as $thread)
                        <a href="{{ route('forum.thread', $thread->slug) }}" class="block p-4 rounded-xl bg-[#111827] border border-slate-800 hover:border-slate-700 transition-all group">
                            <div class="flex items-start justify-between gap-3">
                                <div class="space-y-1">
                                    <div class="flex items-center space-x-2">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-800 text-slate-300">
                                            {{ $thread->category->name }}
                                        </span>
                                        @if($thread->is_pinned)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-950 text-amber-400 border border-amber-800">Fijado</span>
                                        @endif
                                    </div>
                                    <h4 class="font-semibold text-sm text-slate-200 group-hover:text-cyan-400 transition-colors">
                                        {{ $thread->title }}
                                    </h4>
                                    <div class="flex items-center space-x-3 text-xs text-slate-400 pt-1">
                                        <span>Por: <strong class="text-slate-300">{{ $thread->author->name }}</strong></span>
                                        <span>•</span>
                                        <span>{{ $thread->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-800 text-xs text-slate-300 font-semibold flex items-center space-x-1">
                                        <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                        <span>{{ $thread->posts_count }}</span>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Right: Shop Highlights & Merch -->
            <div class="lg:col-span-5 space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-gaming text-2xl font-bold text-white tracking-wide">TIENDA PRO</h2>
                        <p class="text-xs text-slate-400 mt-1">Equipamiento gamer oficial y pases de temporada</p>
                    </div>
                    <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300">Ir a la tienda →</a>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    @foreach($featuredProducts as $product)
                        <div class="bg-[#111827] border border-slate-800 rounded-xl overflow-hidden p-3 flex flex-col justify-between hover:border-cyan-500/30 transition-all">
                            <div>
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-32 object-cover rounded-lg mb-2">
                                <h4 class="text-xs font-bold text-slate-200 line-clamp-1">{{ $product->name }}</h4>
                                <div class="text-xs text-cyan-400 font-bold font-gaming mt-1">{{ $product->formatted_price }}</div>
                            </div>
                            <form action="{{ route('shop.cart.add', $product) }}" method="POST" class="mt-3">
                                @csrf
                                <button type="submit" class="w-full py-1.5 rounded-lg bg-slate-800 hover:bg-cyan-500 hover:text-black text-slate-300 text-xs font-semibold transition-all">
                                    + Añadir
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

