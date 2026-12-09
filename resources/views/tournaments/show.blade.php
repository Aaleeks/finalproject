@extends('layouts.app')

@section('title', $tournament->title)

@section('content')
<!-- Hero Header -->
<div class="relative bg-slate-950 border-b border-slate-800">
    <div class="h-64 sm:h-80 w-full overflow-hidden relative">
        <img src="{{ $tournament->banner ?? 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=1600' }}" alt="{{ $tournament->title }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-[#090d16] via-[#090d16]/70 to-transparent"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative -mt-32 pb-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider bg-black/80 backdrop-blur-md text-cyan-400 border border-cyan-500/40">
                        {{ $tournament->game }}
                    </span>
                    <span class="px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider {{ $tournament->status === 'open' ? 'bg-emerald-950/80 text-emerald-400 border border-emerald-500/40' : ($tournament->status === 'in_progress' ? 'bg-amber-950/80 text-amber-400 border border-amber-500/40' : 'bg-slate-800 text-slate-300 border border-slate-700') }}">
                        Estado: {{ $tournament->status === 'open' ? 'Abierto' : ($tournament->status === 'in_progress' ? 'En Curso' : 'Finalizado') }}
                    </span>
                    @if($tournament->is_vip)
                        <span class="px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider bg-amber-950/80 text-amber-300 border border-amber-500/40">
                            VIP • Cuota: {{ number_format($tournament->entry_fee, 2) }} €
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider bg-slate-900/80 text-slate-300 border border-slate-700">
                            Inscripción Gratuita
                        </span>
                    @endif
                </div>

                <h1 class="font-gaming text-3xl sm:text-5xl font-extrabold text-white tracking-wide">
                    {{ $tournament->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-4 text-xs text-slate-300">
                    <span class="flex items-center space-x-1">
                        <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Fecha Inicio: <strong>{{ $tournament->start_date->format('d/m/Y H:i') }}</strong></span>
                    </span>
                    <span>•</span>
                    <span class="flex items-center space-x-1">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Premio: <strong class="text-emerald-400 font-gaming">{{ $tournament->prize_pool }}</strong></span>
                    </span>
                    <span>•</span>
                    <span class="flex items-center space-x-1">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Participantes: <strong>{{ $tournament->participants->count() }} / {{ $tournament->max_participants }}</strong></span>
                    </span>
                </div>
            </div>

            <!-- Registration CTA Card -->
            <div class="bg-[#111827] border border-slate-700/80 p-5 rounded-2xl shadow-xl min-w-[260px] text-center space-y-3">
                @if($tournament->status === 'completed')
                    <div class="p-3 rounded-xl bg-amber-950/60 border border-amber-600/40 text-amber-300 text-xs">
                        <span class="font-bold font-gaming block mb-1">🏆 CAMPEÓN DEL TORNEO</span>
                        <span class="text-white font-bold text-sm">{{ $tournament->winner ? $tournament->winner->name : 'Finalizado' }}</span>
                    </div>
                @elseif($isUserRegistered)
                    <div class="p-3 rounded-xl bg-emerald-950/60 border border-emerald-500/40 text-emerald-300 text-xs space-y-2">
                        <span class="font-bold flex items-center justify-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>¡ESTÁS INSCRITO!</span>
                        </span>
                        <p class="text-[11px] text-slate-300">Revisa la pestaña de Brackets para ver tus emparejamientos.</p>
                    </div>

                    @if($tournament->status === 'open')
                        <form action="{{ route('tournaments.leave', $tournament->slug) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-semibold text-rose-400 hover:text-rose-300 hover:bg-rose-950/40 border border-rose-900/60 transition-all">
                                Cancelar Inscripción
                            </button>
                        </form>
                    @endif
                @elseif($tournament->isFull())
                    <button disabled class="w-full py-3 px-4 rounded-xl text-xs font-gaming font-bold bg-slate-800 text-slate-500 border border-slate-700 cursor-not-allowed">
                        TORNEO COMPLETO (CUPO LLENO)
                    </button>
                @elseif($tournament->status === 'open')
                    @auth
                        <form action="{{ route('tournaments.join', $tournament->slug) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-3 px-4 rounded-xl text-sm font-gaming font-bold text-black bg-gradient-to-r from-cyan-400 to-indigo-400 hover:from-cyan-300 shadow-lg shadow-cyan-500/25 transition-all">
                                INSCRIBIRSE AHORA
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block w-full py-3 px-4 rounded-xl text-xs font-gaming font-bold text-black bg-cyan-400 hover:bg-cyan-300 shadow-md">
                            INICIA SESIÓN PARA INSCRIBIRTE
                        </a>
                    @endauth
                @else
                    <div class="text-xs text-amber-400 font-semibold p-2 rounded-lg bg-amber-950/40 border border-amber-800">
                        Inscripciones cerradas (Torneo en disputa)
                    </div>
                @endif

                <a href="{{ route('tournaments.brackets', $tournament->slug) }}" class="block w-full py-2.5 px-4 rounded-xl text-xs font-tech font-bold tracking-wider uppercase text-cyan-300 hover:text-white bg-slate-900 hover:bg-slate-800 border border-slate-700 transition-all">
                    Ver Cuadro de Brackets 📊
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Body -->
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left: Description, Rules & Matches List -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Description -->
            <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 space-y-4">
                <h3 class="font-gaming text-lg font-bold text-white tracking-wide">INFORMACIÓN GENERAL</h3>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed whitespace-pre-line">
                    {{ $tournament->description }}
                </p>
            </div>

            <!-- Rules -->
            <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 space-y-4">
                <h3 class="font-gaming text-lg font-bold text-white tracking-wide">REGLAMENTO OFICIAL</h3>
                <div class="text-xs sm:text-sm text-slate-300 leading-relaxed whitespace-pre-line p-4 rounded-xl bg-slate-900/80 border border-slate-800">
                    {{ $tournament->rules ?? "1. Comportamiento deportivo obligatorio.\n2. Todo jugador debe reportar el resultado con captura de pantalla en la sala de partida.\n3. En caso de desconexión o incidencia técnica, notificar al moderador mediante el botón de reporte." }}
                </div>
            </div>

            <!-- Matches List in this Tournament -->
            <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-gaming text-lg font-bold text-white tracking-wide">PARTIDAS & SALAS DE JUEGO</h3>
                    <a href="{{ route('tournaments.brackets', $tournament->slug) }}" class="text-xs font-semibold text-cyan-400 hover:underline">Ver vista árbol →</a>
                </div>

                @if($tournament->matches->isEmpty())
                    <p class="text-xs text-slate-500 py-4 text-center">
                        Los emparejamientos se generarán automáticamente cuando se complete el cupo de participantes o comience la competición.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach($tournament->matches as $match)
                            <div class="p-4 rounded-xl bg-slate-900/90 border border-slate-800 hover:border-slate-700 flex flex-col sm:flex-row items-center justify-between gap-4 transition-all">
                                <div class="space-y-1 text-center sm:text-left">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-800 text-cyan-400">
                                        {{ $match->round_name }} • Match #{{ $match->match_number }}
                                    </span>
                                    <div class="flex items-center space-x-3 text-sm font-semibold text-white pt-1">
                                        <span class="{{ $match->winner_id === $match->player1_id ? 'text-emerald-400 font-bold' : '' }}">
                                            {{ $match->player1 ? $match->player1->name : 'Pendiente' }}
                                        </span>
                                        <span class="text-xs font-gaming px-2 py-0.5 rounded bg-slate-950 text-slate-300">
                                            {{ $match->player1_score }} - {{ $match->player2_score }}
                                        </span>
                                        <span class="{{ $match->winner_id === $match->player2_id ? 'text-emerald-400 font-bold' : '' }}">
                                            {{ $match->player2 ? $match->player2->name : 'Pendiente' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-3">
                                    <span class="px-2.5 py-1 rounded text-xs font-semibold uppercase {{ $match->status === 'finished' ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' : ($match->status === 'ongoing' ? 'bg-amber-950 text-amber-400 border border-amber-800 animate-pulse' : ($match->status === 'dispute' ? 'bg-rose-950 text-rose-400 border border-rose-800' : 'bg-slate-800 text-slate-400')) }}">
                                        {{ $match->status === 'finished' ? 'Finalizada' : ($match->status === 'ongoing' ? 'En Juego' : ($match->status === 'dispute' ? 'Disputa' : 'Pendiente')) }}
                                    </span>

                                    <a href="{{ route('matches.show', $match->id) }}" class="px-3 py-1.5 rounded-lg bg-cyan-950 hover:bg-cyan-900 border border-cyan-800 text-cyan-300 text-xs font-bold transition-all">
                                        Sala Privada →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Registered Participants Sidebar -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-[#111827] border border-slate-800 rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                    <h3 class="font-gaming text-base font-bold text-white tracking-wide">PARTICIPANTES</h3>
                    <span class="text-xs font-bold font-gaming text-cyan-400">
                        {{ $tournament->participants->count() }} / {{ $tournament->max_participants }}
                    </span>
                </div>

                <div class="space-y-2.5 max-h-96 overflow-y-auto pr-1">
                    @forelse($tournament->participants as $participant)
                        <div class="p-2.5 rounded-xl bg-slate-900/60 border border-slate-800/80 flex items-center justify-between">
                            <div class="flex items-center space-x-2.5">
                                <img src="{{ $participant->user->avatar_url }}" alt="{{ $participant->user->name }}" class="w-8 h-8 rounded-lg object-cover border border-slate-700">
                                <div>
                                    <a href="{{ route('profile.show', $participant->user->name) }}" class="text-xs font-bold text-slate-200 hover:text-cyan-400 transition-colors">
                                        {{ $participant->user->name }}
                                    </a>
                                    <div class="text-[10px] text-slate-400">
                                        {{ $participant->user->riot_id ?? ($participant->user->steam_id ?? 'Jugador') }}
                                    </div>
                                </div>
                            </div>
                            <span class="text-[11px] font-bold font-gaming px-2 py-0.5 rounded bg-slate-800 text-slate-400">
                                Seed #{{ $participant->seed ?? $loop->iteration }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 text-center py-4">Aún no hay participantes inscritos. ¡Sé el primero!</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

